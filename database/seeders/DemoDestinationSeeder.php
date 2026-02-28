<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destination;
use App\Models\Category;
use Illuminate\Support\Str;

class DemoDestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates a demo destination with structured content matching the static layout.
     */
    public function run(): void
    {
        // Create or get a destination category
        $category = Category::firstOrCreate(
            ['slug' => 'national-parks'],
            [
                'name' => 'National Parks',
                'type' => 'destination',
                'active' => true,
            ]
        );

        // Create Arusha National Park demo destination
        $destination = Destination::updateOrCreate(
            ['slug' => 'arusha-national-park'],
            [
                'name' => 'Arusha National Park',
                'subtitle' => "Tanzania's Scenic Gem | Wildlife & Mountain Views",
                'category_id' => $category->id,
                'excerpt' => 'Discover the stunning beauty of Arusha National Park, a hidden gem at the foot of Mount Meru.',
                'description' => 'Discover the stunning beauty of Arusha National Park, a hidden gem located at the foot of Mount Meru, just a short drive from Arusha town. This small but diverse park is home to lush forests, sparkling lakes, and vast open grasslands, offering a truly scenic safari experience.',
                'location' => 'Arusha (Start & End)',
                'price_min' => 800,
                'price_max' => 3500,
                'camping_available' => true,
                'lodges_available' => true,
                'active' => true,
                
                // Overview Section
                'overview_intro' => 'Discover the stunning beauty of Arusha National Park, a hidden gem located at the foot of Mount Meru, just a short drive from Arusha town.',
                'overview' => '<p>While Arusha National Park is smaller than some of Tanzania\'s other parks, it\'s packed with wildlife. You can spot giraffes, zebras, buffalos, and even <strong>colobus monkeys</strong> swinging through the trees. The park is also a haven for birdwatchers, with over <strong>400 bird species</strong> calling it home.</p>
<p>From the breathtaking views of Mount Meru to the serene beauty of Momella Lakes, Arusha National Park is perfect for those looking for a peaceful but rewarding adventure.</p>
<p>For us, your safety and comfort are our priority. With expert guides, well-maintained vehicles, and premium accommodations, we ensure your Arusha National Park experience is unforgettable. Whether you\'re a wildlife enthusiast, a photographer, or simply seeking tranquility, Arusha National Park has something for everyone.</p>',
                'overview_highlights' => [
                    'Over 400 bird species',
                    'Mount Meru views',
                    'Colobus monkeys',
                    'Momella Lakes',
                    'Walking safaris available',
                ],
                
                // Things To Do Section
                'things_intro' => 'Experience the diverse activities that Arusha National Park has to offer.',
                'activities_list' => [
                    [
                        'icon' => 'fas fa-car',
                        'title' => 'Game Drives',
                        'description' => 'Embark on thrilling game drives to spot Arusha National Park\'s wildlife, including giraffes, zebras, buffalos, and colobus monkeys. The park\'s diverse landscapes make every drive a unique adventure.',
                    ],
                    [
                        'icon' => 'fas fa-dove',
                        'title' => 'Bird Watching',
                        'description' => 'With over 400 bird species, Arusha National Park is a birdwatcher\'s paradise. Spot species like the flamingo, hammerkop, and Narina trogon.',
                    ],
                    [
                        'icon' => 'fas fa-hiking',
                        'title' => 'Walking Safaris',
                        'description' => 'Explore the park on foot with expert guides, learning about its flora, fauna, and tracking techniques. Walking safaris offer a closer connection to nature.',
                    ],
                    [
                        'icon' => 'fas fa-camera',
                        'title' => 'Photography Safaris',
                        'description' => 'Capture stunning shots of Arusha National Park\'s landscapes, wildlife, and birdlife. The park\'s scenic beauty provides endless opportunities for photography.',
                    ],
                    [
                        'icon' => 'fas fa-water',
                        'title' => 'Visit Momella Lakes',
                        'description' => 'Explore the serene Momella Lakes, known for their stunning reflections and abundant birdlife. Spot flamingos, herons, and other waterbirds.',
                    ],
                    [
                        'icon' => 'fas fa-mountain',
                        'title' => 'Mount Meru Trekking',
                        'description' => 'For the adventurous, embark on a trek up Mount Meru, Tanzania\'s second-highest peak. Enjoy breathtaking views and a sense of accomplishment.',
                    ],
                    [
                        'icon' => 'fas fa-users',
                        'title' => 'Cultural Visits',
                        'description' => 'Visit nearby villages to learn about local traditions, customs, and daily life. Participate in cultural activities and enjoy traditional dances.',
                    ],
                    [
                        'icon' => 'fas fa-campground',
                        'title' => 'Camping Adventures',
                        'description' => 'Spend a night under the stars in one of Arusha National Park\'s campsites. Enjoy the sounds of the wilderness and wake up to stunning views.',
                    ],
                ],
                
                // How To Get There Section
                'get_there_intro' => 'Arusha National Park is easily accessible from major cities in Tanzania.',
                'transportation_options' => [
                    [
                        'icon' => 'fas fa-car',
                        'title' => 'Road Transfers',
                        'description' => 'Arusha National Park is easily accessible by road from Arusha town, a 45-minute drive through scenic landscapes. Our professional guides will ensure a comfortable and informative journey.',
                    ],
                    [
                        'icon' => 'fas fa-plane',
                        'title' => 'Flights to Arusha',
                        'description' => 'For international travelers, fly into Kilimanjaro International Airport (JRO) or Arusha Airport (ARK). From there, a short transfer will take you to the park entrance.',
                    ],
                ],
                'map_coordinates' => '-3.366667, 36.683333',
                'map_zoom' => '11',
                
                // Where To Stay Section
                'stay_intro' => 'Choose from a variety of accommodation options to suit your preferences.',
                'accommodations' => [
                    [
                        'icon' => 'fas fa-campground',
                        'title' => 'Camping Under the Stars',
                        'type' => 'camping',
                        'description' => 'Experience the magic of Arusha National Park with guided camping safaris. Sleep under the stars, surrounded by the sounds of the African wilderness.',
                    ],
                    [
                        'icon' => 'fas fa-hotel',
                        'title' => 'Arusha Lodges',
                        'type' => 'lodge',
                        'description' => 'Choose from a range of luxury lodges and tented camps, each offering unique experiences with stunning views of Mount Meru and the park.',
                    ],
                ],
                
                // Best Time Section
                'best_time_intro' => 'The best time to visit Arusha National Park depends on your interests.',
                'seasonal_info' => [
                    [
                        'icon' => 'fas fa-sun',
                        'season' => 'Dry Season',
                        'months' => 'June – October',
                        'description' => 'The dry season is perfect for spotting giraffes, zebras, buffalos, and colobus monkeys. Wildlife congregates around water sources, offering exceptional game viewing opportunities.',
                    ],
                    [
                        'icon' => 'fas fa-cloud-rain',
                        'season' => 'Green Season',
                        'months' => 'November – May',
                        'description' => 'The green season transforms the park into a birdwatcher\'s paradise, with migratory birds and vibrant scenery. Ideal for photography and enjoying lush landscapes.',
                    ],
                ],
                'best_time' => '<p>The best time to visit Arusha National Park is during the <strong>dry season (June to October)</strong>, when wildlife congregates around water sources, offering exceptional game viewing opportunities.</p>',
                
                // SEO
                'meta_title' => 'Arusha National Park - Tanzania Safari | BEST Safari Tanzania',
                'meta_description' => 'Discover Arusha National Park, Tanzania\'s scenic gem at the foot of Mount Meru. Experience wildlife, walking safaris, and stunning landscapes. Book your safari today!',
                'meta_keywords' => 'Arusha National Park, Tanzania safari, Mount Meru, walking safari, wildlife, colobus monkeys, bird watching, Momella Lakes',
            ]
        );

        $this->command->info('Demo destination created: ' . $destination->name);
    }
}
