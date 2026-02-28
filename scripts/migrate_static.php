<?php
/**
 * Simple converter: backup_static/*.html -> resources/views/pages/{slug}.blade.php
 * - extracts content between </nav> and <footer
 * - replaces local src/href paths with Laravel asset() helper
 * - rewrites links to other .html pages to /pages/{slug}
 */

$srcDir = __DIR__ . '/../backup_static';
$outDir = __DIR__ . '/../resources/views/pages';
if (!is_dir($outDir)) {
    mkdir($outDir, 0755, true);
}

$files = glob($srcDir . '/*.html');
foreach ($files as $file) {
    $name = pathinfo($file, PATHINFO_FILENAME);
    $html = file_get_contents($file);

    $navEnd = stripos($html, '</nav>');
    if ($navEnd !== false) {
        $startPos = $navEnd + strlen('</nav>');
    } else {
        $bpos = stripos($html, '<body');
        if ($bpos !== false) {
            $startPos = stripos($html, '>', $bpos) + 1;
        } else {
            $startPos = 0;
        }
    }

    $footerPos = stripos($html, '<footer');
    if ($footerPos !== false) {
        $endPos = $footerPos;
    } else {
        $bend = stripos($html, '</body>');
        $endPos = $bend !== false ? $bend : strlen($html);
    }

    $inner = substr($html, $startPos, $endPos - $startPos);

    // Replace local src/href (not starting with http or // or {{ ) to asset()
    $inner = preg_replace_callback('#(src|href)=("|\')((?!https?:|//|\{\{)([^"\']+))("|\')#i', function($m){
        $attr = $m[1];
        $path = $m[3];
        // If it's an anchor to a .html page, convert to pages route
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if ($ext === 'html') {
            $slug = pathinfo($path, PATHINFO_FILENAME);
            return $attr . "=\"{{ url('/pages/{$slug}') }}\"";
        }
        $p = str_replace(array('"', "'"), '', $path);
        return $attr . "=\"{{ asset('{$p}') }}\"";
    }, $inner);

    // Wrap with layout and section
    $blade = "@extends('layouts.app')\n\n@section('content')\n" . $inner . "\n@endsection\n";

    $outFile = $outDir . '/' . $name . '.blade.php';
    file_put_contents($outFile, $blade);
    echo "Generated: $outFile\n";
}

echo "Done.\n";
