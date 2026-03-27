<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            // Tour Extensions - JSON array
            $table->json('tour_extensions')->nullable()->after('day_by_day_itinerary');
            
            // Accommodation Options - JSON array with Budget/Upgrade
            $table->json('accommodation_options')->nullable()->after('tour_extensions');
            
            // Accommodation Note - Text
            $table->text('accommodation_note')->nullable()->after('accommodation_options');
            
            // Wildlife Highlights - JSON array
            $table->json('wildlife_highlights')->nullable()->after('accommodation_note');
            
            // Trip Inclusions - JSON array
            $table->json('trip_inclusions')->nullable()->after('wildlife_highlights');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn([
                'tour_extensions',
                'accommodation_options',
                'accommodation_note',
                'wildlife_highlights',
                'trip_inclusions',
            ]);
        });
    }
};
