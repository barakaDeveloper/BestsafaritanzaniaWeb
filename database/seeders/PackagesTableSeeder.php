<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PackagesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $files = glob(base_path('backup_static/package-*.html')) ?: [];
        foreach ($files as $file) {
            $name = pathinfo($file, PATHINFO_FILENAME);
            DB::table('packages')->insert([
                'title' => str_replace('-', ' ', ucfirst($name)),
                'slug' => Str::slug($name),
                'price' => null,
                'duration' => null,
                'description' => null,
                'image' => null,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
