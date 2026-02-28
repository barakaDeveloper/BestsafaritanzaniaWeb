<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Destination;
use Illuminate\Support\Facades\DB;

class PopulateDestinationActivities extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Find Arusha National Park
        $arusha = Destination::where('slug', 'arusha-national-park')->first();
        
        if ($arusha) {
            $activities = [
                [
                    'title' => 'Game Drives',
                    'description' => 'Explore the park on guided game drives to spot lions, elephants, giraffes, buffalo, and other wildlife',
                    'icon' => 'fas fa-car'
                ],
                [
                    'title' => 'Mount Meru Hiking',
                    'description' => 'Challenge yourself with a climb up Mount Meru (4,566m), featuring stunning views and diverse flora and fauna',
                    'icon' => 'fas fa-mountain'
                ],
                [
                    'title' => 'Birdwatching',
                    'description' => 'The park is home to over 400 bird species, making it a paradise for bird enthusiasts',
                    'icon' => 'fas fa-feather'
                ],
                [
                    'title' => 'Walking Safaris',
                    'description' => 'Experience the park on foot with experienced guides for a more intimate wildlife encounter',
                    'icon' => 'fas fa-person-hiking'
                ],
                [
                    'title' => 'Photography',
                    'description' => 'Capture stunning photographs of diverse landscapes, wildlife, and beautiful sunsets',
                    'icon' => 'fas fa-camera'
                ]
            ];
            
            $transportation = [
                [
                    'title' => 'Air flights',
                    'description' => 'Fly into Kilimanjaro International Airport (JRO), just 50km from Arusha town, then drive to the park (about 1 hour)',
                    'icon' => 'fas fa-plane'
                ],
                [
                    'title' => 'Road travel',
                    'description' => 'Drive from Arusha town to the park entrance (approximately 30-40 minutes). Well-maintained roads connect major towns',
                    'icon' => 'fas fa-road'
                ],
                [
                    'title' => 'Guided Tours',
                    'description' => 'Book a guided tour package that includes transportation, accommodation, and expert guides for a hassle-free experience',
                    'icon' => 'fas fa-map'
                ],
                [
                    'title' => 'Self-drive',
                    'description' => 'Rent a 4WD vehicle for independent exploration. A valid driving permit and insurance are required',
                    'icon' => 'fas fa-car'
                ]
            ];

            // Use raw update to ensure JSON is properly saved
            DB::table('destinations')
                ->where('id', $arusha->id)
                ->update([
                    'things_intro' => 'Arusha National Park offers a variety of exciting activities for all types of adventurers. From wildlife viewing to hiking and cultural experiences, there\'s something for everyone.',
                    'activities_list' => json_encode($activities),
                    'get_there_intro' => 'Arusha National Park is easily accessible and can be reached through various transportation options. Most visitors fly into Kilimanjaro International Airport and arrange onward travel from there.',
                    'transportation_options' => json_encode($transportation)
                ]);
            
            // Verify it was saved
            $updated = Destination::where('id', $arusha->id)->first();
            $this->command->info('Arusha National Park updated!');
            $this->command->info('Activities count: ' . count((array)$updated->activities_list));
            $this->command->info('Transportation count: ' . count((array)$updated->transportation_options));
        } else {
            $this->command->warn('Arusha National Park destination not found');
        }
    }
}
