<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     * This migration enhances destinations with structured content sections
     * matching the static project layout for full admin control.
     */
    public function up(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            // Summary Section Fields
            $table->string('subtitle')->nullable()->after('name')->comment('Tagline shown below destination name');
            $table->decimal('price_min', 10, 2)->nullable()->after('description')->comment('Minimum price rate');
            $table->decimal('price_max', 10, 2)->nullable()->after('price_min')->comment('Maximum price rate');
            $table->boolean('camping_available')->default(false)->after('best_time')->comment('Camping availability flag');
            $table->boolean('lodges_available')->default(false)->after('camping_available')->comment('Lodges availability flag');

            // Overview Section - Enhanced
            $table->string('overview_image')->nullable()->after('overview')->comment('Secondary image for overview section');
            $table->text('overview_intro')->nullable()->after('overview_image')->comment('Opening paragraph for overview');
            $table->text('overview_highlights')->nullable()->after('overview_intro')->comment('Key highlights as JSON array');

            // Things To Do Section - Structured
            $table->text('things_intro')->nullable()->after('things')->comment('Introduction paragraph for activities');
            $table->json('activities_list')->nullable()->after('things_intro')->comment('Structured list of activities with icons');

            // How To Get There Section - Structured
            $table->text('get_there_intro')->nullable()->after('get_there')->comment('Introduction for transportation');
            $table->json('transportation_options')->nullable()->after('get_there_intro')->comment('List of transportation options');
            $table->string('map_coordinates')->nullable()->after('transportation_options')->comment('Latitude,Longitude for map');
            $table->string('map_zoom')->default('10')->after('map_coordinates')->comment('Map zoom level');

            // Where To Stay Section - Structured
            $table->text('stay_intro')->nullable()->after('stay')->comment('Introduction for accommodations');
            $table->json('accommodations')->nullable()->after('stay_intro')->comment('List of accommodations with details');

            // Best Time Section - Structured
            $table->text('best_time_intro')->nullable()->after('best_time')->comment('Introduction for best time');
            $table->json('seasonal_info')->nullable()->after('best_time_intro')->comment('Seasonal information as JSON');

            // Hero Section
            $table->string('hero_image')->nullable()->after('image')->comment('Background image for hero section');
            $table->string('hero_title')->nullable()->after('hero_image')->comment('Custom hero title');

            // Additional SEO fields
            $table->string('og_image')->nullable()->after('meta_keywords')->comment('Open Graph image for social sharing');
            $table->string('canonical_url')->nullable()->after('og_image')->comment('Canonical URL override');

            // Schema.org structured data
            $table->json('schema_data')->nullable()->after('canonical_url')->comment('Schema.org structured data');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            $table->dropColumn([
                'subtitle',
                'price_min',
                'price_max',
                'camping_available',
                'lodges_available',
                'overview_image',
                'overview_intro',
                'overview_highlights',
                'things_intro',
                'activities_list',
                'get_there_intro',
                'transportation_options',
                'map_coordinates',
                'map_zoom',
                'stay_intro',
                'accommodations',
                'best_time_intro',
                'seasonal_info',
                'hero_image',
                'hero_title',
                'og_image',
                'canonical_url',
                'schema_data',
            ]);
        });
    }
};
