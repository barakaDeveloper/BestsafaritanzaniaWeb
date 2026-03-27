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
        Schema::table('hiking_tours', function (Blueprint $table) {
            $table->date('group_next_date')->nullable()->after('overview_image_alt');
            $table->integer('group_min_persons')->nullable()->default(2)->after('group_next_date');
            $table->integer('group_max_persons')->nullable()->default(12)->after('group_min_persons');
            $table->integer('group_booked_count')->nullable()->default(0)->after('group_max_persons');
            $table->boolean('show_group_departure')->nullable()->default(true)->after('group_booked_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hiking_tours', function (Blueprint $table) {
            //
        });
    }
};
