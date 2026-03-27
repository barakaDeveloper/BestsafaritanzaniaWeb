<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            \Database\Seeders\DestinationsTableSeeder::class,
            \Database\Seeders\PackagesTableSeeder::class,
            \Database\Seeders\HikingPageSettingsSeeder::class,
            \Database\Seeders\HikingToursSeeder::class,
        ]);
    }
}
