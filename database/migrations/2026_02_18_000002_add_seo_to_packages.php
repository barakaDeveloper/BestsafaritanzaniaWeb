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
            $table->text('description')->nullable()->change();
            $table->string('meta_title')->nullable()->after('description');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->string('meta_keywords')->nullable()->after('meta_description');
            $table->text('gallery')->nullable()->after('image');
            $table->text('itinerary')->nullable()->after('description');
            $table->string('difficulty_level')->default('moderate')->after('duration');
            $table->integer('group_size')->nullable()->after('difficulty_level');
            $table->integer('category_id')->nullable()->after('slug');
            $table->integer('views')->default(0)->after('active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn(['meta_title', 'meta_description', 'meta_keywords', 'gallery', 'itinerary', 'difficulty_level', 'group_size', 'category_id', 'views']);
        });
    }
};
