<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HikingTour;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class HikingTourController extends Controller
{
    public function index()
    {
        $tours = HikingTour::orderBy('mountain')->orderBy('order')->paginate(15);
        return view('admin.hiking.index', compact('tours'));
    }

    public function create()
    {
        return view('admin.hiking.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mountain' => 'required|in:kilimanjaro,meru',
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'overview' => 'nullable|string',
            'duration_days' => 'required|integer|min:1',
            'tour_type' => 'required|in:group,private,both',
            'group_size' => 'nullable|string|max:50',
            'difficulty' => 'nullable|string|max:100',
            'overview_image_alt' => 'nullable|string|max:255',
            'group_next_date' => 'nullable|date',
            'group_min_persons' => 'nullable|integer|min:1',
            'group_max_persons' => 'nullable|integer|min:1',
            'group_booked_count' => 'nullable|integer|min:0',
            'show_group_departure' => 'boolean',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'order' => 'integer|min:0',
        ]);

        // Handle main image - file upload
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $image = $request->file('image');
            $filename = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('hiking', $filename);
            $validated['image'] = 'storage/hiking/' . $filename;
        }

        // Handle overview image - file upload
        if ($request->hasFile('overview_image') && $request->file('overview_image')->isValid()) {
            $overviewImage = $request->file('overview_image');
            $overviewFilename = time() . '_overview_' . Str::slug($request->title) . '.' . $overviewImage->getClientOriginalExtension();
            $overviewPath = $overviewImage->storeAs('hiking', $overviewFilename);
            $validated['overview_image'] = 'storage/hiking/' . $overviewFilename;
        }

        // Handle highlights, includes, excludes as arrays
        $validated['highlights'] = $request->input('highlights', []);
        $validated['includes'] = $request->input('includes', []);
        $validated['excludes'] = $request->input('excludes', []);
        $validated['pricing'] = $request->input('pricing', []);
        $validated['best_time'] = $request->input('best_time', []);
        
        // Handle itinerary with uploaded images
        $itineraryInput = $request->input('itinerary', []);
        $itinerary = [];
        
        // Build itinerary array preserving all fields
        foreach ($itineraryInput as $dayNum => $dayData) {
            $itinerary[$dayNum] = [
                'title' => $dayData['title'] ?? '',
                'altitude' => $dayData['altitude'] ?? '',
                'description' => $dayData['description'] ?? '',
                'meals' => $dayData['meals'] ?? [],
            ];
        }
        
        // Handle itinerary image uploads
        if ($request->hasFile('itinerary_images')) {
            foreach ($request->file('itinerary_images') as $dayNum => $image) {
                if ($image && $image->isValid()) {
                    $filename = time() . '_itinerary_' . $dayNum . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                    $path = $image->storeAs('hiking/itinerary', $filename);
                    $itinerary[$dayNum]['image'] = 'storage/hiking/itinerary/' . $filename;
                }
            }
        }
        $validated['itinerary'] = $itinerary;
        
        // Handle gallery uploads
        if ($request->hasFile('gallery')) {
            $galleryPaths = [];
            foreach ($request->file('gallery') as $galleryImage) {
                if ($galleryImage->isValid()) {
                    $filename = time() . '_gallery_' . uniqid() . '.' . $galleryImage->getClientOriginalExtension();
                    $path = $galleryImage->storeAs('hiking/gallery', $filename);
                    $galleryPaths[] = 'storage/hiking/gallery/' . $filename;
                }
            }
            $validated['gallery'] = $galleryPaths;
        }

        $validated['slug'] = Str::slug($request->title);

        HikingTour::create($validated);

        return redirect()->route('admin.hiking.index')
            ->with('success', 'Hiking tour created successfully!');
    }

    public function edit(HikingTour $hiking)
    {
        return view('admin.hiking.edit', compact('hiking'));
    }

    public function update(Request $request, HikingTour $hiking)
    {
        $validated = $request->validate([
            'mountain' => 'required|in:kilimanjaro,meru',
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'overview' => 'nullable|string',
            'duration_days' => 'required|integer|min:1',
            'tour_type' => 'required|in:group,private,both',
            'group_size' => 'nullable|string|max:50',
            'difficulty' => 'nullable|string|max:100',
            'overview_image_alt' => 'nullable|string|max:255',
            'group_next_date' => 'nullable|date',
            'group_min_persons' => 'nullable|integer|min:1',
            'group_max_persons' => 'nullable|integer|min:1',
            'group_booked_count' => 'nullable|integer|min:0',
            'show_group_departure' => 'boolean',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'order' => 'integer|min:0',
        ]);

        // Handle main image - file upload
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            // Delete old image if exists
            if ($hiking->image && Storage::exists(str_replace('storage/', '', $hiking->image))) {
                Storage::delete(str_replace('storage/', '', $hiking->image));
            }
            
            $image = $request->file('image');
            $filename = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('hiking', $filename);
            $validated['image'] = 'storage/hiking/' . $filename;
        } else {
            // Preserve existing image
            $validated['image'] = $hiking->image;
        }

        // Handle overview image - file upload
        if ($request->hasFile('overview_image') && $request->file('overview_image')->isValid()) {
            if ($hiking->overview_image && Storage::exists(str_replace('storage/', '', $hiking->overview_image))) {
                Storage::delete(str_replace('storage/', '', $hiking->overview_image));
            }
            $overviewImage = $request->file('overview_image');
            $overviewFilename = time() . '_overview_' . Str::slug($request->title) . '.' . $overviewImage->getClientOriginalExtension();
            $overviewPath = $overviewImage->storeAs('hiking', $overviewFilename);
            $validated['overview_image'] = 'storage/hiking/' . $overviewFilename;
        } else {
            // Preserve existing overview image
            $validated['overview_image'] = $hiking->overview_image;
        }

        // Handle highlights, includes, excludes as arrays
        $validated['highlights'] = $request->input('highlights', []);
        $validated['includes'] = $request->input('includes', []);
        $validated['excludes'] = $request->input('excludes', []);
        $validated['pricing'] = $request->input('pricing', []);
        $validated['best_time'] = $request->input('best_time', []);
        
        // Handle itinerary - build proper array structure
        $existingItinerary = $hiking->itinerary ?? [];
        $itineraryInput = $request->input('itinerary', []);
        $itinerary = [];
        
        // Build itinerary array from input
        foreach ($itineraryInput as $dayNum => $dayData) {
            $itinerary[$dayNum] = [
                'title' => $dayData['title'] ?? '',
                'altitude' => $dayData['altitude'] ?? '',
                'description' => $dayData['description'] ?? '',
                'meals' => $dayData['meals'] ?? [],
            ];
            // Preserve existing image from old data if not being replaced
            if (isset($existingItinerary[$dayNum]['image']) && !isset($itinerary[$dayNum]['image'])) {
                $itinerary[$dayNum]['image'] = $existingItinerary[$dayNum]['image'];
            }
        }
        
        // Handle new itinerary image uploads
        if ($request->hasFile('itinerary_images')) {
            foreach ($request->file('itinerary_images') as $dayNum => $image) {
                if ($image && $image->isValid()) {
                    // Delete old itinerary image if exists
                    if (isset($existingItinerary[$dayNum]['image'])) {
                        $oldImage = $existingItinerary[$dayNum]['image'];
                        if (Storage::exists(str_replace('storage/', '', $oldImage))) {
                            Storage::delete(str_replace('storage/', '', $oldImage));
                        }
                    }
                    $filename = time() . '_itinerary_' . $dayNum . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                    $path = $image->storeAs('hiking/itinerary', $filename);
                    $itinerary[$dayNum]['image'] = 'storage/hiking/itinerary/' . $filename;
                }
            }
        }
        $validated['itinerary'] = $itinerary;
        
        // Handle gallery uploads - append to existing gallery
        if ($request->hasFile('gallery')) {
            // Start with existing gallery
            $galleryPaths = $hiking->gallery ?? [];
            
            foreach ($request->file('gallery') as $galleryImage) {
                if ($galleryImage->isValid()) {
                    $filename = time() . '_gallery_' . uniqid() . '.' . $galleryImage->getClientOriginalExtension();
                    $path = $galleryImage->storeAs('hiking/gallery', $filename);
                    $galleryPaths[] = 'storage/hiking/gallery/' . $filename;
                }
            }
            $validated['gallery'] = $galleryPaths;
        } else {
            // Preserve existing gallery if no new gallery uploaded
            $validated['gallery'] = $hiking->gallery ?? [];
        }

        $hiking->update($validated);

        return redirect()->route('admin.hiking.index')
            ->with('success', 'Hiking tour updated successfully!');
    }

    public function destroy(HikingTour $hiking)
    {
        // Delete main image
        if ($hiking->image && Storage::exists(str_replace('storage/', '', $hiking->image))) {
            Storage::delete(str_replace('storage/', '', $hiking->image));
        }
        
        // Delete overview image
        if ($hiking->overview_image && Storage::exists(str_replace('storage/', '', $hiking->overview_image))) {
            Storage::delete(str_replace('storage/', '', $hiking->overview_image));
        }
        
        // Delete gallery images
        if ($hiking->gallery) {
            foreach ($hiking->gallery as $galleryImage) {
                if (Storage::exists(str_replace('storage/', '', $galleryImage))) {
                    Storage::delete(str_replace('storage/', '', $galleryImage));
                }
            }
        }
        
        // Delete itinerary images
        if ($hiking->itinerary) {
            foreach ($hiking->itinerary as $dayData) {
                if (isset($dayData['image']) && $dayData['image']) {
                    if (Storage::exists(str_replace('storage/', '', $dayData['image']))) {
                        Storage::delete(str_replace('storage/', '', $dayData['image']));
                    }
                }
            }
        }
        
        $hiking->delete();
        return redirect()->route('admin.hiking.index')
            ->with('success', 'Hiking tour deleted successfully!');
    }

    public function toggleFeatured(HikingTour $hiking)
    {
        $hiking->update(['is_featured' => !$hiking->is_featured]);
        return back()->with('success', 'Featured status updated!');
    }

    public function toggleActive(HikingTour $hiking)
    {
        $hiking->update(['is_active' => !$hiking->is_active]);
        return back()->with('success', 'Status updated!');
    }
}