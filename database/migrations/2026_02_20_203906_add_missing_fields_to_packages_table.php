<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            // Add 'name' column if it doesn't exist (alias for title)
            if (!Schema::hasColumn('packages', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
            // Add 'duration_days' column if it doesn't exist
            if (!Schema::hasColumn('packages', 'duration_days')) {
                $table->integer('duration_days')->nullable()->after('duration');
            }
            // Add 'max_group_size' column if it doesn't exist (alias for group_size)
            if (!Schema::hasColumn('packages', 'max_group_size')) {
                $table->integer('max_group_size')->nullable()->after('group_size');
            }
        });

        // Copy existing data from title to name, duration to duration_days
        DB::table('packages')->update([
            'name' => DB::raw('COALESCE(name, title)'),
            'duration_days' => DB::raw('COALESCE(duration_days, CAST(REGEXP_REPLACE(duration, "[^0-9]", "") AS UNSIGNED))'),
            'max_group_size' => DB::raw('COALESCE(max_group_size, group_size)')
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn(['name', 'duration_days', 'max_group_size']);
        });
    }
};
