<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DestinationAdminController extends Controller
{
    public function index()
    {
        $query = Destination::with('category');
        
        // Search filter with relevance sorting
        if ($search = request('search')) {
            $searchLower = strtolower($search);
            
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
            
            // Order by relevance: name match first
            $query->orderByRaw("
                CASE 
                    WHEN LOWER(name) LIKE '%{$searchLower}%' THEN 1
                    ELSE 2
                END ASC
            ");
        }
        
        // Category filter
        if ($category = request('category')) {
            $query->where('category_id', $category);
        }
        
        $destinations = $query->paginate(15);
        return view('admin.destinations.index', compact('destinations'));
    }

    /**
     * AJAX search for live filtering
     */
    public function search()
    {
        $query = Destination::with('category');
        
        // Search filter with relevance sorting
        if ($search = request('search')) {
            $searchLower = strtolower($search);
            
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
            
            // Order by relevance: name match first
            $query->orderByRaw("
                CASE 
                    WHEN LOWER(name) LIKE '%{$searchLower}%' THEN 1
                    ELSE 2
                END ASC
            ");
        }
        
        // Category filter
        if ($category = request('category')) {
            $query->where('category_id', $category);
        }
        
        /** @var \Illuminate\Pagination\LengthAwarePaginator $destinations */
        $destinations = $query->paginate(15);
        
        return response()->json([
            'html' => view('admin.destinations.partials._table', compact('destinations'))->render(),
            'total' => $destinations->total(),
            'hasPages' => $destinations->hasPages(),
            'pagination' => $destinations->hasPages() ? $destinations->links('pagination::bootstrap-5')->toHtml() : ''
        ]);
    }

    public function create()
    {
        $categories = Category::byType('destination')->get();
        return view('admin.destinations.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Basic Info
            'name' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'excerpt' => 'nullable|string|max:500',
            'description' => 'required|string',
            
            // Pricing
            'price_min' => 'nullable|numeric|min:0',
            'price_max' => 'nullable|numeric|min:0|gte:price_min',
            
            // Availability - checkboxes handled by has() method
            'camping_available' => 'nullable',
            'lodges_available' => 'nullable',
            
            // Legacy Content Sections
            'overview' => 'nullable|string',
            'things' => 'nullable|string',
            'get_there' => 'nullable|string',
            'stay' => 'nullable|string',
            'best_time' => 'nullable|string',
            'activities' => 'nullable|string',
            'highlights' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            
            // Structured Content - Overview
            'overview_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'overview_intro' => 'nullable|string',
            'overview_highlights' => 'nullable|array',
            'overview_highlights.*' => 'nullable|string|max:255',
            
            // Structured Content - Things To Do
            'things_intro' => 'nullable|string',
            'activities_list' => 'nullable|array',
            'activities_list.*.icon' => 'nullable|string|max:50',
            'activities_list.*.title' => 'nullable|string|max:255',
            'activities_list.*.description' => 'nullable|string',
            
            // Structured Content - How To Get There
            'get_there_intro' => 'nullable|string',
            'transportation_options' => 'nullable|array',
            'transportation_options.*.icon' => 'nullable|string|max:50',
            'transportation_options.*.title' => 'nullable|string|max:255',
            'transportation_options.*.description' => 'nullable|string',
            'map_coordinates' => 'nullable|string|max:100',
            'map_zoom' => 'nullable|string|max:10',
            
            // Structured Content - Where To Stay
            'stay_intro' => 'nullable|string',
            'accommodations' => 'nullable|array',
            'accommodations.*.icon' => 'nullable|string|max:50',
            'accommodations.*.title' => 'nullable|string|max:255',
            'accommodations.*.description' => 'nullable|string',
            'accommodations.*.type' => 'nullable|string|max:50',
            
            // Structured Content - Best Time
            'best_time_intro' => 'nullable|string',
            'seasonal_info' => 'nullable|array',
            'seasonal_info.*.icon' => 'nullable|string|max:50',
            'seasonal_info.*.season' => 'nullable|string|max:100',
            'seasonal_info.*.months' => 'nullable|string|max:100',
            'seasonal_info.*.description' => 'nullable|string',
            
            // Images
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'gallery' => 'nullable|array',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            
            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'og_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'canonical_url' => 'nullable|url|max:500',
            
            // Status
            'active' => 'nullable',
        ]);

        // Handle main image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('destinations', 'public');
        }

        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            $validated['hero_image'] = $request->file('hero_image')->store('destinations/hero', 'public');
        }

        // Handle overview image upload
        if ($request->hasFile('overview_image')) {
            $validated['overview_image'] = $request->file('overview_image')->store('destinations/overview', 'public');
        }

        // Handle OG image upload
        if ($request->hasFile('og_image')) {
            $validated['og_image'] = $request->file('og_image')->store('destinations/seo', 'public');
        }

        // Handle gallery uploads
        if ($request->hasFile('gallery')) {
            $galleryPaths = [];
            foreach ($request->file('gallery') as $galleryImage) {
                $galleryPaths[] = $galleryImage->store('destinations/gallery', 'public');
            }
            $validated['gallery'] = $galleryPaths;
        }

        // Process structured data - filter out empty items
        $validated['activities_list'] = $this->filterArrayItems($request->input('activities_list', []));
        $validated['transportation_options'] = $this->filterArrayItems($request->input('transportation_options', []));
        $validated['accommodations'] = $this->filterArrayItems($request->input('accommodations', []));
        $validated['seasonal_info'] = $this->filterArrayItems($request->input('seasonal_info', []));
        $validated['overview_highlights'] = array_filter($request->input('overview_highlights', []));

        // Generate unique slug
        $validated['slug'] = Str::slug($validated['name']);
        $count = Destination::where('slug', 'like', $validated['slug'] . '%')->count();
        if ($count > 0) {
            $validated['slug'] = $validated['slug'] . '-' . ($count + 1);
        }
        
        // Set boolean flags
        $validated['active'] = $request->has('active');
        $validated['camping_available'] = $request->has('camping_available');
        $validated['lodges_available'] = $request->has('lodges_available');

        Destination::create($validated);

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destination created successfully!');
    }

    public function edit(Destination $destination)
    {
        $categories = Category::byType('destination')->get();
        return view('admin.destinations.edit', compact('destination', 'categories'));
    }

    public function update(Request $request, Destination $destination)
    {
        $validated = $request->validate([
            // Basic Info
            'name' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'excerpt' => 'nullable|string|max:500',
            'description' => 'required|string',
            
            // Pricing
            'price_min' => 'nullable|numeric|min:0',
            'price_max' => 'nullable|numeric|min:0|gte:price_min',
            
            // Availability - checkboxes handled by has() method
            'camping_available' => 'nullable',
            'lodges_available' => 'nullable',
            
            // Legacy Content Sections
            'overview' => 'nullable|string',
            'things' => 'nullable|string',
            'get_there' => 'nullable|string',
            'stay' => 'nullable|string',
            'best_time' => 'nullable|string',
            'activities' => 'nullable|string',
            'highlights' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            
            // Structured Content - Overview
            'overview_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'overview_intro' => 'nullable|string',
            'overview_highlights' => 'nullable|array',
            'overview_highlights.*' => 'nullable|string|max:255',
            
            // Structured Content - Things To Do
            'things_intro' => 'nullable|string',
            'activities_list' => 'nullable|array',
            'activities_list.*.icon' => 'nullable|string|max:50',
            'activities_list.*.title' => 'nullable|string|max:255',
            'activities_list.*.description' => 'nullable|string',
            
            // Structured Content - How To Get There
            'get_there_intro' => 'nullable|string',
            'transportation_options' => 'nullable|array',
            'transportation_options.*.icon' => 'nullable|string|max:50',
            'transportation_options.*.title' => 'nullable|string|max:255',
            'transportation_options.*.description' => 'nullable|string',
            'map_coordinates' => 'nullable|string|max:100',
            'map_zoom' => 'nullable|string|max:10',
            
            // Structured Content - Where To Stay
            'stay_intro' => 'nullable|string',
            'accommodations' => 'nullable|array',
            'accommodations.*.icon' => 'nullable|string|max:50',
            'accommodations.*.title' => 'nullable|string|max:255',
            'accommodations.*.description' => 'nullable|string',
            'accommodations.*.type' => 'nullable|string|max:50',
            
            // Structured Content - Best Time
            'best_time_intro' => 'nullable|string',
            'seasonal_info' => 'nullable|array',
            'seasonal_info.*.icon' => 'nullable|string|max:50',
            'seasonal_info.*.season' => 'nullable|string|max:100',
            'seasonal_info.*.months' => 'nullable|string|max:100',
            'seasonal_info.*.description' => 'nullable|string',
            
            // Images
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'gallery' => 'nullable|array',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            
            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'og_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'canonical_url' => 'nullable|url|max:500',
            
            // Status
            'active' => 'nullable',
        ]);

        // Handle main image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($destination->image && Storage::disk('public')->exists($destination->image)) {
                Storage::disk('public')->delete($destination->image);
            }
            $validated['image'] = $request->file('image')->store('destinations', 'public');
        }

        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            if ($destination->hero_image && Storage::disk('public')->exists($destination->hero_image)) {
                Storage::disk('public')->delete($destination->hero_image);
            }
            $validated['hero_image'] = $request->file('hero_image')->store('destinations/hero', 'public');
        }

        // Handle overview image upload
        if ($request->hasFile('overview_image')) {
            if ($destination->overview_image && Storage::disk('public')->exists($destination->overview_image)) {
                Storage::disk('public')->delete($destination->overview_image);
            }
            $validated['overview_image'] = $request->file('overview_image')->store('destinations/overview', 'public');
        }

        // Handle OG image upload
        if ($request->hasFile('og_image')) {
            if ($destination->og_image && Storage::disk('public')->exists($destination->og_image)) {
                Storage::disk('public')->delete($destination->og_image);
            }
            $validated['og_image'] = $request->file('og_image')->store('destinations/seo', 'public');
        }

        // Handle gallery uploads
        if ($request->hasFile('gallery')) {
            // Delete old gallery images
            if ($destination->gallery) {
                foreach ($destination->gallery as $oldImage) {
                    if (Storage::disk('public')->exists($oldImage)) {
                        Storage::disk('public')->delete($oldImage);
                    }
                }
            }
            $galleryPaths = [];
            foreach ($request->file('gallery') as $galleryImage) {
                $galleryPaths[] = $galleryImage->store('destinations/gallery', 'public');
            }
            $validated['gallery'] = $galleryPaths;
        }

        // Process structured data - filter out empty items
        $validated['activities_list'] = $this->filterArrayItems($request->input('activities_list', []));
        $validated['transportation_options'] = $this->filterArrayItems($request->input('transportation_options', []));
        $validated['accommodations'] = $this->filterArrayItems($request->input('accommodations', []));
        $validated['seasonal_info'] = $this->filterArrayItems($request->input('seasonal_info', []));
        $validated['overview_highlights'] = array_filter($request->input('overview_highlights', []));

        // Generate unique slug (excluding current destination)
        $validated['slug'] = Str::slug($validated['name']);
        $count = Destination::where('slug', 'like', $validated['slug'] . '%')
                            ->where('id', '!=', $destination->id)
                            ->count();
        if ($count > 0) {
            $validated['slug'] = $validated['slug'] . '-' . ($count + 1);
        }
        
        // Set boolean flags
        $validated['active'] = $request->has('active');
        $validated['camping_available'] = $request->has('camping_available');
        $validated['lodges_available'] = $request->has('lodges_available');

        $destination->update($validated);

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destination updated successfully!');
    }

    public function destroy(Destination $destination)
    {
        // Delete associated images
        if ($destination->image && Storage::disk('public')->exists($destination->image)) {
            Storage::disk('public')->delete($destination->image);
        }
        if ($destination->hero_image && Storage::disk('public')->exists($destination->hero_image)) {
            Storage::disk('public')->delete($destination->hero_image);
        }
        if ($destination->overview_image && Storage::disk('public')->exists($destination->overview_image)) {
            Storage::disk('public')->delete($destination->overview_image);
        }
        if ($destination->og_image && Storage::disk('public')->exists($destination->og_image)) {
            Storage::disk('public')->delete($destination->og_image);
        }
        if ($destination->gallery) {
            foreach ($destination->gallery as $galleryImage) {
                if (Storage::disk('public')->exists($galleryImage)) {
                    Storage::disk('public')->delete($galleryImage);
                }
            }
        }
        
        $destination->delete();
        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destination deleted successfully!');
    }

    /**
     * Filter array items to remove empty entries.
     */
    private function filterArrayItems(array $items): array
    {
        return array_filter($items, function ($item) {
            if (!is_array($item)) {
                return !empty($item);
            }
            // Check if at least one field has content
            foreach ($item as $value) {
                if (!empty($value) && $value !== '') {
                    return true;
                }
            }
            return false;
        });
    }
}
