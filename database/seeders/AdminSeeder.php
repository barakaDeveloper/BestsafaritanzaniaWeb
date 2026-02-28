<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@bestsafari.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'),
            ]
        );

        // Create destination categories
        $destinationCategories = [
            ['name' => 'National Parks', 'slug' => 'national-parks', 'type' => 'destination'],
            ['name' => 'Mountains', 'slug' => 'mountains', 'type' => 'destination'],
            ['name' => 'Beaches & Lakes', 'slug' => 'beaches-lakes', 'type' => 'destination'],
            ['name' => 'Game Reserves', 'slug' => 'game-reserves', 'type' => 'destination'],
            ['name' => 'Day Trips', 'slug' => 'day-trips', 'type' => 'destination'],
        ];

        foreach ($destinationCategories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // Create package categories
        $packageCategories = [
            ['name' => 'Budget Safaris', 'slug' => 'budget-safaris', 'type' => 'package'],
            ['name' => 'Luxury Safaris', 'slug' => 'luxury-safaris', 'type' => 'package'],
            ['name' => 'Family Packages', 'slug' => 'family-packages', 'type' => 'package'],
            ['name' => 'Adventure Tours', 'slug' => 'adventure-tours', 'type' => 'package'],
            ['name' => 'Honeymoon Packages', 'slug' => 'honeymoon-packages', 'type' => 'package'],
        ];

        foreach ($packageCategories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // Create post categories
        $postCategories = [
            ['name' => 'Travel Tips', 'slug' => 'travel-tips', 'type' => 'post'],
            ['name' => 'Wildlife', 'slug' => 'wildlife', 'type' => 'post'],
            ['name' => 'Culture', 'slug' => 'culture', 'type' => 'post'],
            ['name' => 'Destination Guides', 'slug' => 'destination-guides', 'type' => 'post'],
        ];

        foreach ($postCategories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
