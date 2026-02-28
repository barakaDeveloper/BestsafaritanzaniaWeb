<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        // Basic Info
        'name',
        'slug',
        'subtitle',
        'category_id',
        'excerpt',
        'description',
        
        // Pricing
        'price_min',
        'price_max',
        
        // Content Sections (Legacy text fields)
        'overview',
        'things',
        'get_there',
        'stay',
        'best_time',
        'activities',
        'highlights',
        'location',
        
        // Structured Content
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
        
        // Availability Flags
        'camping_available',
        'lodges_available',
        
        // Images
        'image',
        'hero_image',
        'gallery',
        
        // SEO
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'canonical_url',
        'schema_data',
        
        // Status
        'active',
        'views',
    ];

    protected $casts = [
        'gallery' => 'array',
        'activities_list' => 'array',
        'transportation_options' => 'array',
        'accommodations' => 'array',
        'seasonal_info' => 'array',
        'overview_highlights' => 'array',
        'schema_data' => 'array',
        'camping_available' => 'boolean',
        'lodges_available' => 'boolean',
        'price_min' => 'decimal:2',
        'price_max' => 'decimal:2',
    ];

    /**
     * Get the category that owns the destination.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Scope for active destinations.
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope for filtering by category.
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Increment view count.
     */
    public function incrementViews()
    {
        $this->increment('views');
    }

    /**
     * Get gallery as array.
     */
    public function getGalleryArray()
    {
        return $this->gallery ?? [];
    }

    /**
     * Get activities list as structured array.
     */
    public function getActivitiesListAttribute($value)
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        return $value ?? [];
    }

    /**
     * Get transportation options as structured array.
     */
    public function getTransportationOptionsAttribute($value)
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        return $value ?? [];
    }

    /**
     * Get accommodations as structured array.
     */
    public function getAccommodationsAttribute($value)
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        return $value ?? [];
    }

    /**
     * Get seasonal info as structured array.
     */
    public function getSeasonalInfoAttribute($value)
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        return $value ?? [];
    }

    /**
     * Get overview highlights as structured array.
     */
    public function getOverviewHighlightsAttribute($value)
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        return $value ?? [];
    }

    /**
     * Get formatted price range.
     */
    public function getPriceRangeAttribute()
    {
        if ($this->price_min && $this->price_max) {
            return '$' . number_format($this->price_min, 0) . ' to $' . number_format($this->price_max, 0);
        } elseif ($this->price_min) {
            return 'From $' . number_format($this->price_min, 0);
        }
        return null;
    }

    /**
     * Get map coordinates as array [lat, lng].
     */
    public function getMapCoordinatesArrayAttribute()
    {
        if ($this->map_coordinates) {
            $parts = explode(',', $this->map_coordinates);
            if (count($parts) === 2) {
                return [
                    'lat' => trim($parts[0]),
                    'lng' => trim($parts[1])
                ];
            }
        }
        return null;
    }

    /**
     * Generate slug from name if not provided.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($destination) {
            if (empty($destination->slug)) {
                $destination->slug = Str::slug($destination->name);
            }
        });

        static::updating(function ($destination) {
            if ($destination->isDirty('name') && empty($destination->slug)) {
                $destination->slug = Str::slug($destination->name);
            }
        });
    }

    /**
     * Get meta title with fallback.
     */
    public function getMetaTitleFallbackAttribute()
    {
        return $this->meta_title ?? $this->name . ' - Tanzania Safari | BEST Safari Tanzania';
    }

    /**
     * Get meta description with fallback.
     */
    public function getMetaDescriptionFallbackAttribute()
    {
        if ($this->meta_description) {
            return $this->meta_description;
        }
        $text = $this->excerpt ?? $this->overview ?? $this->description;
        return Str::limit(strip_tags($text), 160);
    }

    /**
     * Check if destination has structured activities.
     */
    public function hasStructuredActivities()
    {
        if (empty($this->activities_list) || !is_array($this->activities_list)) {
            return false;
        }
        // Check if at least one activity has content
        foreach ($this->activities_list as $activity) {
            if (!empty($activity['title']) || !empty($activity['description'])) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if destination has structured accommodations.
     */
    public function hasStructuredAccommodations()
    {
        if (empty($this->accommodations) || !is_array($this->accommodations)) {
            return false;
        }
        // Check if at least one accommodation has content
        foreach ($this->accommodations as $acc) {
            if (!empty($acc['title']) || !empty($acc['description'])) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if destination has structured transportation.
     */
    public function hasStructuredTransportation()
    {
        if (empty($this->transportation_options) || !is_array($this->transportation_options)) {
            return false;
        }
        // Check if at least one transportation option has content
        foreach ($this->transportation_options as $option) {
            if (!empty($option['title']) || !empty($option['description'])) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if destination has seasonal info.
     */
    public function hasSeasonalInfo()
    {
        if (empty($this->seasonal_info) || !is_array($this->seasonal_info)) {
            return false;
        }
        // Check if at least one season has content
        foreach ($this->seasonal_info as $season) {
            if (!empty($season['season']) || !empty($season['description'])) {
                return true;
            }
        }
        return false;
    }
}
