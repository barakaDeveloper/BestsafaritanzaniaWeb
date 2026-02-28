<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class ImportStaticContent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:static';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import HTML content from backup_static into destinations and packages tables';

    public function handle()
    {
        $this->info('Scanning backup_static for HTML files...');
        $dir = base_path('backup_static');
        if (!File::isDirectory($dir)) {
            $this->error('backup_static directory not found');
            return 1;
        }

        $files = [];
        foreach (File::allFiles($dir) as $f) {
            $ext = strtolower($f->getExtension());
            if (!in_array($ext, ['html', 'htm'])) {
                continue; // ignore non-HTML files (images, etc.)
            }
            $files[strtolower($f->getFilename())] = $f->getPathname();
        }

        // Update destinations
        $this->info('Updating destinations...');
        $dests = DB::table('destinations')->get();
        foreach ($dests as $d) {
            $slug = strtolower($d->slug);
            $matched = null;
            foreach ($files as $name => $path) {
                if (strpos($name, $slug) !== false) { $matched = $path; break; }
            }
            if (!$matched) { continue; }
            $html = File::get($matched);
            $inner = $this->extractMain($html);
            $img = $this->extractFirstImage($inner);
            DB::table('destinations')->where('id', $d->id)->update([
                'description' => $inner ?: $d->description,
                'image' => $img ?: $d->image,
            ]);
            $this->line("Updated destination: {$d->name}");
        }

        // Update packages
        $this->info('Updating packages...');
        $pkgs = DB::table('packages')->get();
        foreach ($pkgs as $p) {
            $slug = strtolower($p->slug);
            $matched = null;
            foreach ($files as $name => $path) {
                if (strpos($name, $slug) !== false) { $matched = $path; break; }
            }
            if (!$matched) { continue; }
            $html = File::get($matched);
            $inner = $this->extractMain($html);
            $img = $this->extractFirstImage($inner);
            DB::table('packages')->where('id', $p->id)->update([
                'description' => $inner ?: $p->description,
                'image' => $img ?: $p->image,
            ]);
            $this->line("Updated package: {$p->title}");
        }

        $this->info('Import complete.');
        return 0;
    }

    protected function extractMain($html)
    {
        $navEnd = stripos($html, '</nav>');
        if ($navEnd !== false) {
            $start = $navEnd + strlen('</nav>');
        } else {
            $bpos = stripos($html, '<body');
            $start = $bpos !== false ? stripos($html, '>', $bpos) + 1 : 0;
        }
        $footerPos = stripos($html, '<footer');
        $end = $footerPos !== false ? $footerPos : (stripos($html,'</body>') ?: strlen($html));
        $inner = substr($html, $start, $end - $start);
        // Clean up stray absolute linking to local files - leave as-is so Blade asset() will render
        return trim($inner);
    }

    protected function extractFirstImage($html)
    {
        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $html, $m)) {
            return $m[1];
        }
        // fallback to background-image in style
        if (preg_match('/background-image:\s*url\(([^)]+)\)/i', $html, $m)) {
            return trim($m[1], "'\" ");
        }
        return null;
    }
}
