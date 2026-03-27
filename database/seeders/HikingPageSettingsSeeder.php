<?php

namespace Database\Seeders;

use App\Models\HikingPageSettings;
use Illuminate\Database\Seeder;

class HikingPageSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'page_key' => 'kilimanjaro_index',
                'hero_title' => 'Mount Kilimanjaro Climbing',
                'hero_subtitle' => 'Conquer Africa\'s Highest Peak with Expert Guides',
                'intro_content' => 'Experience the adventure of a lifetime climbing Mount Kilimanjaro, the roof of Africa. Our expert guides, quality equipment, and carefully planned itineraries ensure a safe and unforgettable journey to the summit.',
                'why_choose_us' => [
                    ['icon' => 'fa-certificate', 'title' => 'Certified Guides', 'description' => 'Professional Mountain Guides with First Aid & Rescue Training'],
                    ['icon' => 'fa-campground', 'title' => 'Quality Gear', 'description' => 'Premium tents, sleeping bags & climbing equipment provided'],
                    ['icon' => 'fa-utensils', 'title' => 'Great Food', 'description' => 'Delicious meals prepared by our mountain chef team'],
                    ['icon' => 'fa-heartbeat', 'title' => 'Safety First', 'description' => 'Comprehensive safety protocols & emergency support'],
                ],
                'best_time_content' => [
                    'dry_season' => [
                        'title' => 'Dry Season (June - October)',
                        'description' => 'The most popular time with clear skies, stunning views, and lower precipitation. Ideal for summit attempts.'
                    ],
                    'green_season' => [
                        'title' => 'Green Season (November - May)',
                        'description' => 'Lush landscapes, fewer crowds, and lower prices. Some rain but still climbable with proper preparation.'
                    ]
                ],
                'difficulty_levels' => [
                    [
                        'level' => 'easy',
                        'badge' => 'Moderate',
                        'duration' => '5-6 Days',
                        'route' => 'Marangu Route',
                        'description' => 'The "Coca-Cola" route. Easiest path with hut accommodations.'
                    ],
                    [
                        'level' => 'moderate',
                        'badge' => 'Challenging',
                        'duration' => '6-7 Days',
                        'route' => 'Lemosho Route',
                        'description' => 'Scenic route with diverse landscapes and higher summit success.'
                    ],
                    [
                        'level' => 'hard',
                        'badge' => 'Difficult',
                        'duration' => '8-9 Days',
                        'route' => 'Northern Circuit',
                        'description' => 'Longest route, best acclimatization, and remote wilderness experience.'
                    ]
                ],
                'cta_title' => 'Ready to Summit?',
                'cta_subtitle' => 'Book your climbing adventure today and achieve your dream of reaching the roof of Africa!',
                'cta_button_text' => 'Book Your Climb',
                'cta_button_url' => '/booking',
                'cta_secondary_text' => 'Get Custom Quote',
                'cta_secondary_url' => '/contact',
                'is_active' => true,
            ],
            [
                'page_key' => 'meru_index',
                'hero_title' => 'Mount Meru Climbing',
                'hero_subtitle' => 'Tanzania\'s Second Highest Peak Adventure',
                'intro_content' => 'Climb Mount Meru, Tanzania\'s second-highest mountain, for an incredible acclimatization climb before Kilimanjaro or a spectacular standalone adventure with stunning views of Mount Kilimanjaro.',
                'why_choose_us' => [
                    ['icon' => 'fa-mountain', 'title' => 'Stunning Views', 'description' => 'Panoramic views of Mount Kilimanjaro and the African savanna'],
                    ['icon' => 'fa-clock', 'title' => 'Shorter Climb', 'description' => '3-4 day itinerary perfect for acclimatization'],
                    ['icon' => 'fa-tree', 'title' => 'Rich Wildlife', 'description' => 'Chance to spot giraffes, buffaloes, and colobus monkeys'],
                    ['icon' => 'fa-hands-helping', 'title' => 'Expert Guides', 'description' => 'Experienced local guides with mountain expertise'],
                ],
                'best_time_content' => [
                    'dry_season' => [
                        'title' => 'Dry Season (June - October)',
                        'description' => 'Best weather conditions with clear skies and excellent visibility for photography.'
                    ],
                    'green_season' => [
                        'title' => 'Green Season (November - May)',
                        'description' => 'Lush vegetation and waterfalls, though expect some afternoon rain.'
                    ]
                ],
                'difficulty_levels' => [
                    [
                        'level' => 'easy',
                        'badge' => 'Moderate',
                        'duration' => '3 Days',
                        'route' => 'Standard Route',
                        'description' => 'Classic 3-day itinerary with overnight at Miriakamba and Saddle huts.'
                    ],
                    [
                        'level' => 'moderate',
                        'badge' => 'Challenging',
                        'duration' => '4 Days',
                        'route' => 'Extended Route',
                        'description' => '4-day climb with extra acclimatization and exploration time.'
                    ],
                ],
                'cta_title' => 'Ready to Climb?',
                'cta_subtitle' => 'Experience the beauty of Mount Meru with our expert team!',
                'cta_button_text' => 'Book Your Climb',
                'cta_button_url' => '/booking',
                'cta_secondary_text' => 'Get Custom Quote',
                'cta_secondary_url' => '/contact',
                'is_active' => true,
            ],
        ];

        foreach ($settings as $setting) {
            HikingPageSettings::updateOrCreate(
                ['page_key' => $setting['page_key']],
                $setting
            );
        }
    }
}
