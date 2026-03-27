<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hiking_page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique(); // e.g., 'kilimanjaro_index', 'meru_index', 'kilimanjaro_show'
            $table->string('hero_title')->nullable();
            $table->string('hero_subtitle')->nullable();
            $table->text('intro_content')->nullable();
            $table->json('why_choose_us')->nullable(); // Array of features
            $table->json('best_time_content')->nullable(); // Dry/green season content
            $table->json('difficulty_levels')->nullable(); // Difficulty cards content
            $table->string('cta_title')->nullable();
            $table->string('cta_subtitle')->nullable();
            $table->string('cta_button_text')->nullable();
            $table->string('cta_button_url')->nullable();
            $table->string('cta_secondary_text')->nullable();
            $table->string('cta_secondary_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hiking_page_settings');
    }
};
