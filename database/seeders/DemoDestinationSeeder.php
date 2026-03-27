<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destination;
use App\Models\Category;

class DemoDestinationSeeder extends Seeder
{
    public function run()
    {
        // This seeder is intentionally left empty
        // Destinations should be added via the admin panel
        // Navigate to /admin/destinations to manage destinations
        
        $this->command->info('DemoDestinationSeeder is now empty.');
        $this->command->info('Please add destinations via the admin panel at /admin/destinations');
    }
}
