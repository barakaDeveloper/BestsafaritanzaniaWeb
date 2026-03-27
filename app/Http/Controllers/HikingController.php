<?php

namespace App\Http\Controllers;

use App\Models\HikingTour;
use App\Models\HikingPageSettings;
use Illuminate\Http\Request;

class HikingController extends Controller
{
    public function index($mountain)
    {
        $tours = HikingTour::active()
            ->byMountain($mountain)
            ->orderBy('order')
            ->get();

        $groupTours = $tours->whereIn('tour_type', ['group', 'both']);
        $privateTours = $tours->whereIn('tour_type', ['private', 'both']);

        $mountainName = $mountain === 'kilimanjaro' ? 'Mount Kilimanjaro' : 'Mount Meru';
        
        $pageKey = $mountain . '_index';
        $pageSettings = HikingPageSettings::getSettings($pageKey) ?? (object)[
            'hero_title' => $mountainName . ' Climbing',
            'hero_subtitle' => "Conquer Africa's Highest Peak with Expert Guides",
            'why_choose_us' => null,
            'cta_title' => 'Ready to Summit?',
            'cta_subtitle' => 'Book your climbing adventure today and achieve your dream of reaching the roof of Africa!',
            'cta_button_text' => 'Book Your Climb',
            'cta_button_url' => '/booking',
            'cta_secondary_text' => 'Get Custom Quote',
            'cta_secondary_url' => '/contact',
        ];

        return view('pages.hiking-index', compact('tours', 'groupTours', 'privateTours', 'mountain', 'mountainName', 'pageSettings'));
    }

    public function show($mountain, $slug)
    {
        $tour = HikingTour::active()
            ->where('mountain', $mountain)
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedTours = HikingTour::active()
            ->where('mountain', $mountain)
            ->where('id', '!=', $tour->id)
            ->limit(3)
            ->get();

        return view('pages.hiking-show', compact('tour', 'relatedTours', 'mountain'));
    }
}