<?php

namespace Database\Seeders;

use App\Models\HikingTour;
use Illuminate\Database\Seeder;

class HikingToursSeeder extends Seeder
{
    public function run(): void
    {
        $tours = [
            [
                'mountain' => 'kilimanjaro',
                'slug' => 'marangu-route-6-days',
                'title' => 'Marangu Route - 6 Days',
                'subtitle' => 'The Classic Coca-Cola Route',
                'description' => 'The Marangu Route is the oldest and most established route on Mount Kilimanjaro. Known as the "Coca-Cola" route, it offers comfortable hut accommodations and a proven track record for summit success.',
                'overview' => 'The Marangu Route is often called the "Coca-Cola" route because it is the most popular and commercialized route up Kilimanjaro. It is also the only route that offers hut accommodations.',
                'highlights' => [
                    'Summit Uhuru Peak, the roof of Africa',
                    'Stay in comfortable mountain huts',
                    'Pass through all 5 climate zones',
                    'Experience the famous Lava Tower'
                ],
                'itinerary' => [
                    1 => ['title' => 'Moshi to Marangu Gate to Mandara Hut', 'description' => 'Begin hike through rainforest to Mandara Hut.', 'meals' => ['breakfast', 'lunch', 'dinner'], 'altitude' => '2700m', 'image' => 'images/Packages-images/marangu-day1.jpg'],
                    2 => ['title' => 'Mandara Hut to Horombo Hut', 'description' => 'Enter heath and moorland zone to Horombo Hut.', 'meals' => ['breakfast', 'lunch', 'dinner'], 'altitude' => '3700m', 'image' => 'images/Packages-images/marangu-day2.jpg'],
                    3 => ['title' => 'Acclimatization Day', 'description' => 'Hike to Zebra Rocks and back for acclimatization.', 'meals' => ['breakfast', 'lunch', 'dinner'], 'altitude' => '3700m', 'image' => 'images/Packages-images/marangu-day3.jpg'],
                    4 => ['title' => 'Horombo Hut to Kibo Hut', 'description' => 'Continue through alpine desert to Kibo Hut.', 'meals' => ['breakfast', 'lunch', 'dinner'], 'altitude' => '4700m', 'image' => 'images/Packages-images/marangu-day4.jpg'],
                    5 => ['title' => 'Summit Day', 'description' => 'Summit push at midnight to Uhuru Peak.', 'meals' => ['breakfast', 'lunch', 'dinner'], 'altitude' => '5895m', 'image' => 'images/Packages-images/marangu-day5.jpg'],
                    6 => ['title' => 'Horombo to Marangu Gate to Moshi', 'description' => 'Final descent and transfer back to Moshi.', 'meals' => ['breakfast', 'lunch'], 'image' => 'images/Packages-images/marangu-day6.jpg']
                ],
                'includes' => [
                    'Professional mountain guide',
                    'Porters and cook',
                    'All meals on the mountain',
                    'Mountain hut accommodations',
                    'Park entry fees',
                    'Transfers to/from mountain',
                    'Quality sleeping bags',
                    'Group equipment'
                ],
                'excludes' => [
                    'International flights',
                    'Travel insurance',
                    'Visa fees',
                    'Personal climbing gear',
                    'Tips for guides and porters'
                ],
                'pricing' => [
                    'group' => 2199,
                    'group_min' => 2,
                    'private' => 2899,
                    'private_min' => 1,
                    'private_max' => 2
                ],
                'duration_days' => 6,
                'tour_type' => 'both',
                'group_size' => '2-15',
                'difficulty' => 'Moderate',
                'best_time' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                'image' => 'images/Packages-images/marangu-route.jpg',
                'overview_image' => 'images/Packages-images/marangu-overview.jpg',
                'overview_image_alt' => 'Marangu Route climbers on Mount Kilimanjaro',
                'group_next_date' => '2026-04-15',
                'group_min_persons' => 2,
                'group_max_persons' => 12,
                'group_booked_count' => 5,
                'show_group_departure' => true,
                'is_active' => true,
                'is_featured' => true,
                'order' => 1
            ],
            [
                'mountain' => 'kilimanjaro',
                'slug' => 'lemosho-route-7-days',
                'title' => 'Lemosho Route - 7 Days',
                'subtitle' => 'The Scenic Western Approach',
                'description' => 'The Lemosho Route is widely regarded as the most beautiful route on Mount Kilimanjaro with panoramic views and excellent acclimatization.',
                'overview' => 'The Lemosho Route approaches Kilimanjaro from the west, entering through the Lemosho Gate. This scenic route traverses the Shira Plateau.',
                'highlights' => [
                    'Scenic drive to Lemosho Gate',
                    'Traverse the Shira Plateau',
                    'Visit Shira Cathedral',
                    'Cross the Lava Tower'
                ],
                'itinerary' => [
                    1 => ['title' => 'Moshi to Lemosho Gate to Mti Mkubwa', 'description' => 'Drive to Lemosho Gate, hike through rainforest.', 'meals' => ['breakfast', 'lunch', 'dinner'], 'altitude' => '2800m'],
                    2 => ['title' => 'Mti Mkubwa to Shira 1 Camp', 'description' => 'Leave rainforest, enter heath zone.', 'meals' => ['breakfast', 'lunch', 'dinner'], 'altitude' => '3500m'],
                    3 => ['title' => 'Shira 1 Camp to Shira 2 Camp', 'description' => 'Cross Shira Plateau to Shira 2 Camp.', 'meals' => ['breakfast', 'lunch', 'dinner'], 'altitude' => '3800m'],
                    4 => ['title' => 'Shira 2 to Barranco Hut via Lava Tower', 'description' => 'Acclimatization at Lava Tower, descend to Barranco.', 'meals' => ['breakfast', 'lunch', 'dinner'], 'altitude' => '4600m'],
                    5 => ['title' => 'Barranco Hut to Karanga Camp', 'description' => 'Climb Barranco Wall to Karanga Camp.', 'meals' => ['breakfast', 'lunch', 'dinner'], 'altitude' => '4000m'],
                    6 => ['title' => 'Summit Day', 'description' => 'Summit push to Uhuru Peak, descend to Horombo.', 'meals' => ['breakfast', 'lunch', 'dinner'], 'altitude' => '5895m'],
                    7 => ['title' => 'Horombo to Marangu Gate to Moshi', 'description' => 'Final descent and transfer.', 'meals' => ['breakfast', 'lunch']]
                ],
                'includes' => [
                    'Professional mountain guide',
                    'Porters and cook',
                    'All meals on the mountain',
                    'Quality tent accommodations',
                    'Park entry fees',
                    'Transfers to/from mountain',
                    'Sleeping bags and foam pads',
                    'Group equipment'
                ],
                'excludes' => [
                    'International flights',
                    'Travel insurance',
                    'Visa fees',
                    'Personal climbing gear',
                    'Tips'
                ],
                'pricing' => [
                    'group' => 2699,
                    'group_min' => 2,
                    'private' => 3499,
                    'private_min' => 1,
                    'private_max' => 2
                ],
                'duration_days' => 7,
                'tour_type' => 'both',
                'group_size' => '2-12',
                'difficulty' => 'Challenging',
                'best_time' => ['January', 'February', 'March', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                'image' => 'images/Packages-images/lemosho-route.jpg',
                'overview_image' => 'images/Packages-images/lemosho-overview.jpg',
                'overview_image_alt' => 'Lemosho Route scenic view of Mount Kilimanjaro',
                'group_next_date' => '2026-04-22',
                'group_min_persons' => 2,
                'group_max_persons' => 10,
                'group_booked_count' => 3,
                'show_group_departure' => true,
                'is_active' => true,
                'is_featured' => true,
                'order' => 2
            ],
            [
                'mountain' => 'meru',
                'slug' => 'meru-standard-3-days',
                'title' => 'Mount Meru - 3 Days',
                'subtitle' => 'Tanzanias Second Highest Peak',
                'description' => 'Climb Mount Meru, Tanzania second-highest mountain, for an unforgettable acclimatization adventure before Kilimanjaro.',
                'overview' => 'Mount Meru stands at 4,562 meters and offers a challenging but rewarding climb through diverse habitats.',
                'highlights' => [
                    'Views of Mount Kilimanjaro',
                    'Rich wildlife including giraffes and buffaloes',
                    'Spectacular volcanic landscape',
                    'Sunrise over Kilimanjaro'
                ],
                'itinerary' => [
                    1 => ['title' => 'Moshi to Momella Gate to Miriakamba Hut', 'description' => 'Drive to Momella Gate, hike through grassland to Miriakamba Hut.', 'meals' => ['breakfast', 'lunch', 'dinner'], 'altitude' => '2500m'],
                    2 => ['title' => 'Miriakamba Hut to Saddle Hut', 'description' => 'Hike through ericaceous forest to Saddle Hut.', 'meals' => ['breakfast', 'lunch', 'dinner'], 'altitude' => '3500m'],
                    3 => ['title' => 'Summit Day', 'description' => 'Summit push at dawn to Socialist Peak, descend to Momella Gate.', 'meals' => ['breakfast', 'lunch']]
                ],
                'includes' => [
                    'Professional mountain guide',
                    'Porters',
                    'All meals on mountain',
                    'Park entry fees',
                    'Transfers',
                    'Tent accommodations'
                ],
                'excludes' => [
                    'International flights',
                    'Travel insurance',
                    'Visa fees',
                    'Personal gear',
                    'Tips'
                ],
                'pricing' => [
                    'group' => 899,
                    'group_min' => 2,
                    'private' => 1199,
                    'private_min' => 1,
                    'private_max' => 2
                ],
                'duration_days' => 3,
                'tour_type' => 'both',
                'group_size' => '2-10',
                'difficulty' => 'Moderate',
                'best_time' => ['January', 'February', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                'image' => 'images/Destinations/mount-meru-dest.jpg',
                'overview_image' => 'images/Packages-images/meru-overview.jpg',
                'overview_image_alt' => 'Mount Meru climbing expedition through Arusha National Park',
                'group_next_date' => '2026-05-01',
                'group_min_persons' => 2,
                'group_max_persons' => 8,
                'group_booked_count' => 2,
                'show_group_departure' => true,
                'is_active' => true,
                'is_featured' => false,
                'order' => 1
            ]
        ];

        foreach ($tours as $tour) {
            HikingTour::updateOrCreate(
                ['slug' => $tour['slug']],
                $tour
            );
        }
    }
}
