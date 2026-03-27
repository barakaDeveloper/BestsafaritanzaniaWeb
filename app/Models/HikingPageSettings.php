<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HikingPageSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_key',
        'hero_title',
        'hero_subtitle',
        'intro_content',
        'why_choose_us',
        'best_time_content',
        'difficulty_levels',
        'cta_title',
        'cta_subtitle',
        'cta_button_text',
        'cta_button_url',
        'cta_secondary_text',
        'cta_secondary_url',
        'is_active',
    ];

    protected $casts = [
        'why_choose_us' => 'array',
        'best_time_content' => 'array',
        'difficulty_levels' => 'array',
        'is_active' => 'boolean',
    ];

    public static function getSettings($pageKey)
    {
        return self::where('page_key', $pageKey)
            ->where('is_active', true)
            ->first();
    }
}
