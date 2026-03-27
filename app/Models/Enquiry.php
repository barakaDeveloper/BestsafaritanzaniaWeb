<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'name',
        'email', 
        'phone',
        'country',
        'package',
        'package_id',
        'hiking_tour_id',
        'inquiry_type',
        'travelers',
        'adults_count',
        'children_count',
        'arrival_date',
        'duration',
        'budget_min',
        'budget_max',
        'travel_style',
        'message',
        'special_requirements',
        'preferred_contact_method',
        'emergency_contact_name',
        'emergency_contact_phone',
        'selected_activities',
        'accommodation_preferences',
        'is_visa_required',
        'has_airline_tickets',
        'airline_arrival_flight',
        'airline_departure_flight',
        'status',
        'notes',
        'assigned_to',
        'follow_up_date',
        'referral_source',
        'first_contact_at',
        'converted_at',
    ];

    protected $casts = [
        'arrival_date' => 'date',
        'follow_up_date' => 'date',
        'first_contact_at' => 'datetime',
        'converted_at' => 'datetime',
        'selected_activities' => 'array',
        'accommodation_preferences' => 'array',
        'budget_min' => 'decimal:2',
        'budget_max' => 'decimal:2',
    ];

    const INQUIRY_GENERAL = 'general';
    const INQUIRY_SAFARI_BOOKING = 'safari_booking';
    const INQUIRY_HIKING_BOOKING = 'hiking_booking';
    const INQUIRY_QUOTE = 'quote';
    const INQUIRY_CUSTOM = 'custom';

    const STATUS_PENDING = 'pending';
    const STATUS_CONTACTED = 'contacted';
    const STATUS_QUOTED = 'quoted';
    const STATUS_BOOKED = 'booked';
    const STATUS_LOST = 'lost';

    const TRAVEL_STYLE_LUXURY = 'luxury';
    const TRAVEL_STYLE_MID_RANGE = 'mid-range';
    const TRAVEL_STYLE_BUDGET = 'budget';
    const TRAVEL_STYLE_BACKPACKER = 'backpacker';

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }

    public function hikingTour()
    {
        return $this->belongsTo(HikingTour::class, 'hiking_tour_id');
    }

    public function getSelectedPackageAttribute()
    {
        if ($this->package_id) {
            return $this->package;
        } elseif ($this->hiking_tour_id) {
            return $this->hikingTour;
        }
        return null;
    }

    public function getInquiryTypeLabelAttribute()
    {
        return match($this->inquiry_type) {
            self::INQUIRY_SAFARI_BOOKING => 'Safari Booking',
            self::INQUIRY_HIKING_BOOKING => 'Hiking Booking',
            self::INQUIRY_QUOTE => 'Quote Request',
            self::INQUIRY_CUSTOM => 'Custom Trip',
            default => 'General Inquiry',
        };
    }

    public function getTravelStyleLabelAttribute()
    {
        return match($this->travel_style) {
            self::TRAVEL_STYLE_LUXURY => 'Luxury',
            self::TRAVEL_STYLE_MID_RANGE => 'Mid-Range',
            self::TRAVEL_STYLE_BUDGET => 'Budget',
            self::TRAVEL_STYLE_BACKPACKER => 'Backpacker',
            default => 'Not Specified',
        };
    }

    public function getTotalTravelersAttribute()
    {
        $adults = $this->adults_count ?? $this->travelers ?? 0;
        $children = $this->children_count ?? 0;
        return $adults + $children;
    }
}
