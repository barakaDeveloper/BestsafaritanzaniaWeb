<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class HikingTour extends Model
{
    use HasFactory;

    protected $fillable = [
        'mountain',
        'slug',
        'title',
        'subtitle',
        'description',
        'overview',
        'overview_image',
        'overview_image_alt',
        'group_next_date',
        'group_min_persons',
        'group_max_persons',
        'group_booked_count',
        'show_group_departure',
        'highlights',
        'itinerary',
        'includes',
        'excludes',
        'pricing',
        'duration_days',
        'tour_type',
        'group_size',
        'difficulty',
        'best_time',
        'image',
        'gallery',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'is_active',
        'is_featured',
        'order',
    ];

    protected $casts = [
        'highlights' => 'array',
        'itinerary' => 'array',
        'includes' => 'array',
        'excludes' => 'array',
        'pricing' => 'array',
        'best_time' => 'array',
        'gallery' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function setSlugAttribute($value)
    {
        if (empty($value)) {
            $this->attributes['slug'] = Str::slug($this->attributes['title'] ?? '');
        } else {
            $this->attributes['slug'] = Str::slug($value);
        }
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByMountain($query, $mountain)
    {
        return $query->where('mountain', $mountain);
    }

    public function scopeByTourType($query, $type)
    {
        return $query->where('tour_type', $type);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getImageUrlAttribute()
    {
        $imageField = $this->image;
        
        // Handle if image is not set or is null
        if (empty($imageField)) {
            // Try overview_image
            $overviewField = $this->overview_image;
            if (!empty($overviewField)) {
                if (str_starts_with($overviewField, 'http')) {
                    return $overviewField;
                }
                if (str_starts_with($overviewField, 'images/')) {
                    return asset($overviewField);
                }
                return asset('storage/' . ltrim($overviewField, '/'));
            }
            return asset('images/Destinations/serengeti-dest.jpeg');
        }
        
        // Check if it's already a full URL
        if (str_starts_with($imageField, 'http')) {
            return $imageField;
        }
        
        // Check if it's already a full path (like images/...)
        if (str_starts_with($imageField, 'images/')) {
            return asset($imageField);
        }
        
        // Remove 'storage/' prefix if present since asset() adds it
        $imagePath = str_replace('storage/', '', $imageField);
        return asset('storage/' . ltrim($imagePath, '/'));
    }

    public function getFeaturedImageUrlAttribute()
    {
        return $this->imageUrl;
    }
}