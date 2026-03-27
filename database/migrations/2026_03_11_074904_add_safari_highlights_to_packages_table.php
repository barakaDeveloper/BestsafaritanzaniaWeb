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
            $table->json('what_to_expect')->nullable()->after('trip_exclusions');
            $table->json('why_choose_this_safari')->nullable()->after('what_to_expect');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn('what_to_expect');
            $table->dropColumn('why_choose_this_safari');
        });
    }
};
