<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'title',
        'slug',
        'category_id',
        'price',
        'duration',
        'duration_days',
        'description',
        'itinerary',
        'day_by_day_itinerary',
        'image',
        'gallery',
        'difficulty_level',
        'group_size',
        'max_group_size',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'active',
        'views',
        // New fields
        'tour_extensions',
        'accommodation_options',
        'accommodation_note',
        'wildlife_highlights',
        'trip_inclusions',
        'trip_exclusions',
        // Safari highlights
        'what_to_expect',
        'why_choose_this_safari',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'day_by_day_itinerary' => 'array',
        'tour_extensions' => 'array',
        'accommodation_options' => 'array',
        'wildlife_highlights' => 'array',
        'trip_inclusions' => 'array',
        'trip_exclusions' => 'array',
        'what_to_expect' => 'array',
        'why_choose_this_safari' => 'array',
    ];

    /**
     * Get the package name (alias for title for compatibility)
     */
    public function getNameAttribute($value)
    {
        return $value ?? $this->attributes['title'] ?? null;
    }

    /**
     * Set the package name (sets both name and title for compatibility)
     */
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['title'] = $value;
    }

    /**
     * Get duration in days
     */
    public function getDurationDaysAttribute($value)
    {
        return $value ?? $this->attributes['duration'] ?? null;
    }

    /**
     * Set duration in days
     */
    public function setDurationDaysAttribute($value)
    {
        $this->attributes['duration_days'] = $value;
        $this->attributes['duration'] = $value ? $value . ' days' : null;
    }

    /**
     * Get max group size
     */
    public function getMaxGroupSizeAttribute($value)
    {
        return $value ?? $this->attributes['group_size'] ?? null;
    }

    /**
     * Set max group size
     */
    public function setMaxGroupSizeAttribute($value)
    {
        $this->attributes['max_group_size'] = $value;
        $this->attributes['group_size'] = $value;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function incrementViews()
    {
        $this->increment('views');
    }

    public function getGalleryArray()
    {
        return $this->gallery ? json_decode($this->gallery, true) : [];
    }

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            if (str_starts_with($this->image, 'http')) {
                return $this->image;
            }
            return asset('storage/' . $this->image);
        }
        return asset('images/Destinations/serengeti-dest.jpeg');
    }
}
