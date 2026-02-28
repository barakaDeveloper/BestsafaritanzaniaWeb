<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Category;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $destinations = Destination::active()
            ->with(['category'])
            ->orderBy('name', 'asc')
            ->paginate(9);
            
        $categories = Category::byType('destination')
            ->active()
            ->withCount(['destinations' => function($q) {
                $q->active();
            }])
            ->get();
        
        return view('destinations.index', compact('destinations', 'categories'));
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $destination = Destination::where('slug', $slug)
            ->active()
            ->firstOrFail();
        
        $destination->incrementViews();
        
        // Get related destinations by category
        $relatedDestinations = Destination::active()
            ->where('id', '!=', $destination->id)
            ->when($destination->category_id, function ($query) use ($destination) {
                return $query->where('category_id', $destination->category_id);
            })
            ->inRandomOrder()
            ->limit(3)
            ->get();

        $categories = Category::byType('destination')
            ->active()
            ->get();
        
        return view('destinations.show', compact('destination', 'relatedDestinations', 'categories'));
    }

    /**
     * Filter destinations by category
     */
    public function byCategory($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('type', 'destination')
            ->active()
            ->firstOrFail();

        $destinations = Destination::active()
            ->where('category_id', $category->id)
            ->with(['category'])
            ->orderBy('name', 'asc')
            ->paginate(9);

        $categories = Category::byType('destination')
            ->active()
            ->withCount(['destinations' => function($q) {
                $q->active();
            }])
            ->get();

        return view('destinations.index', compact('destinations', 'categories', 'category'));
    }
}
