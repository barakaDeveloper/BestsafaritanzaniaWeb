<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PackageAdminController extends Controller
{
    public function index()
    {
        $query = Package::with('category');

        // Search filter with relevance sorting
        if ($search = request('search')) {
            $searchLower = strtolower($search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });

            // Order by relevance: name match first, then title, then description
            $query->orderByRaw("
                CASE 
                    WHEN LOWER(name) LIKE '%{$searchLower}%' THEN 1
                    WHEN LOWER(title) LIKE '%{$searchLower}%' THEN 2
                    ELSE 3
                END ASC
            ");
        }

        // Category filter
        if ($category = request('category')) {
            $query->where('category_id', $category);
        }

        $packages = $query->paginate(15);
        return view('admin.packages.index', compact('packages'));
    }

    /**
     * AJAX search for live filtering
     */
    public function search()
    {
        $query = Package::with('category');

        // Search filter with relevance sorting
        if ($search = request('search')) {
            $searchLower = strtolower($search);

            // Use raw query to add relevance scoring
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });

            // Order by relevance: name match first, then title, then description
            $query->orderByRaw("
                CASE 
                    WHEN LOWER(name) LIKE '%{$searchLower}%' THEN 1
                    WHEN LOWER(title) LIKE '%{$searchLower}%' THEN 2
                    ELSE 3
                END ASC
            ");
        }

        // Category filter
        if ($category = request('category')) {
            $query->where('category_id', $category);
        }

        /** @var \Illuminate\Pagination\LengthAwarePaginator $packages */
        $packages = $query->paginate(15);

        return response()->json([
            'html' => view('admin.packages.partials._table', compact('packages'))->render(),
            'total' => $packages->total(),
            'hasPages' => $packages->hasPages(),
            'pagination' => $packages->hasPages() ? $packages->links('pagination::bootstrap-5')->toHtml() : ''
        ]);
    }

    public function create()
    {
        $categories = Category::byType('package')->get();
        return view('admin.packages.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'itinerary' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'difficulty_level' => 'nullable|string|in:Easy,Moderate,Challenging',
            'max_group_size' => 'nullable|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'category_id' => 'nullable|exists:categories,id',
            'active' => 'nullable',
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('packages', 'public');
        }

        // Generate slug from name
        $validated['slug'] = Str::slug($validated['name']);

        // Ensure slug is unique
        $count = Package::where('slug', 'like', $validated['slug'] . '%')->count();
        if ($count > 0) {
            $validated['slug'] = $validated['slug'] . '-' . ($count + 1);
        }

        // Set active status
        $validated['active'] = $request->has('active');

        // Map fields for database compatibility
        $validated['title'] = $validated['name'];
        $validated['duration'] = $validated['duration_days'] . ' days';
        $validated['group_size'] = $validated['max_group_size'] ?? null;

        // Handle day-by-day itinerary (JSON array)
        if ($request->has('day_by_day') && is_array($request->day_by_day)) {
            $dayByDay = $request->day_by_day;
            
            // Handle day images
            if ($request->hasFile('day_by_day_images')) {
                foreach ($request->file('day_by_day_images') as $index => $image) {
                    if ($image && $image->isValid() && isset($dayByDay[$index])) {
                        $filename = time() . '_day_' . $index . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                        $path = $image->storeAs('packages/itinerary', $filename);
                        $dayByDay[$index]['image'] = 'storage/packages/itinerary/' . $filename;
                    }
                }
            }
            
            // Set default show_image to true if not set
            foreach ($dayByDay as $index => $day) {
                if (!isset($day['show_image'])) {
                    $dayByDay[$index]['show_image'] = true;
                }
            }
            
            $validated['day_by_day_itinerary'] = array_filter($dayByDay, function ($day) {
                return !empty($day['title']) || !empty($day['description']);
            });
            // Re-index array to ensure sequential keys
            $validated['day_by_day_itinerary'] = array_values($validated['day_by_day_itinerary']);
        }

        // Handle tour extensions (JSON array)
        if ($request->has('tour_extensions') && is_array($request->tour_extensions)) {
            $validated['tour_extensions'] = array_filter($request->tour_extensions, function ($ext) {
                return !empty($ext['title']);
            });
            $validated['tour_extensions'] = array_values($validated['tour_extensions']);
        }

        // Handle accommodation options (associative array)
        if ($request->has('accommodation_options') && is_array($request->accommodation_options)) {
            $validated['accommodation_options'] = array_filter($request->accommodation_options, function ($opt) {
                return !empty($opt);
            });
        }

        // Handle trip inclusions (simple array) - with defaults
        $defaultInclusions = [
            'Transportation (4x4 Safari Vehicle)',
            'Accommodation (Lodges & Tents)',
            'All park entrance fees',
            'Meals & Drinks (As per itinerary)',
            'All activities (unless labeled as optional)',
            'Professional Safari Guide',
            'Safari chef for camping tours',
            'Bottled water during safari'
        ];
        if ($request->has('trip_inclusions') && is_array($request->trip_inclusions)) {
            $validated['trip_inclusions'] = array_filter($request->trip_inclusions, function ($inclusion) {
                return !empty(trim($inclusion));
            });
            $validated['trip_inclusions'] = array_values($validated['trip_inclusions']);
        } else {
            $validated['trip_inclusions'] = $defaultInclusions;
        }

        // Handle trip exclusions (simple array) - with defaults
        $defaultExclusions = [
            'International flights',
            'Personal expenses',
            'Travel insurance',
            'Additional accommodation before and at the end of the tour',
            'Tips for guides & drivers',
            'Visa fees',
            'Alcoholic beverages'
        ];
        if ($request->has('trip_exclusions') && is_array($request->trip_exclusions)) {
            $validated['trip_exclusions'] = array_filter($request->trip_exclusions, function ($exclusion) {
                return !empty(trim($exclusion));
            });
            $validated['trip_exclusions'] = array_values($validated['trip_exclusions']);
        } else {
            $validated['trip_exclusions'] = $defaultExclusions;
        }

        // Handle What to Expect (array)
        if ($request->has('what_to_expect') && is_array($request->what_to_expect)) {
            $validated['what_to_expect'] = array_filter($request->what_to_expect, function($item) {
                return !empty(trim($item));
            });
            $validated['what_to_expect'] = array_values($validated['what_to_expect']);
        }

        // Handle Why Choose This Safari (array)
        if ($request->has('why_choose_this_safari') && is_array($request->why_choose_this_safari)) {
            $validated['why_choose_this_safari'] = array_filter($request->why_choose_this_safari, function($item) {
                return !empty(trim($item));
            });
            $validated['why_choose_this_safari'] = array_values($validated['why_choose_this_safari']);
        }

        // Handle Accommodation Note
        if ($request->has('accommodation_note')) {
            $validated['accommodation_note'] = $request->accommodation_note;
        }

        Package::create($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package created successfully!');
    }

    public function edit(Package $package)
    {
        $categories = Category::byType('package')->get();
        return view('admin.packages.form', compact('package', 'categories'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'itinerary' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'difficulty_level' => 'nullable|string|in:Easy,Moderate,Challenging',
            'max_group_size' => 'nullable|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'category_id' => 'nullable|exists:categories,id',
            'active' => 'nullable',
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('packages', 'public');
        }

        // Generate slug from name
        $validated['slug'] = Str::slug($validated['name']);

        // Ensure slug is unique (excluding current package)
        $count = Package::where('slug', 'like', $validated['slug'] . '%')
            ->where('id', '!=', $package->id)
            ->count();
        if ($count > 0) {
            $validated['slug'] = $validated['slug'] . '-' . ($count + 1);
        }

        // Set active status
        $validated['active'] = $request->has('active');

        // Map fields for database compatibility
        $validated['title'] = $validated['name'];
        $validated['duration'] = $validated['duration_days'] . ' days';
        $validated['group_size'] = $validated['max_group_size'] ?? null;

        // Handle day-by-day itinerary (JSON array)
        if ($request->has('day_by_day') && is_array($request->day_by_day)) {
            $dayByDay = $request->day_by_day;
            $existingItinerary = $package->day_by_day_itinerary ?? [];
            
            // Handle day images
            if ($request->hasFile('day_by_day_images')) {
                foreach ($request->file('day_by_day_images') as $index => $image) {
                    if ($image && $image->isValid() && isset($dayByDay[$index])) {
                        // Delete old image if exists
                        if (isset($existingItinerary[$index]['image'])) {
                            $oldImage = str_replace('storage/', '', $existingItinerary[$index]['image']);
                            if (Storage::exists($oldImage)) {
                                Storage::delete($oldImage);
                            }
                        }
                        $filename = time() . '_day_' . $index . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                        $path = $image->storeAs('packages/itinerary', $filename);
                        $dayByDay[$index]['image'] = 'storage/packages/itinerary/' . $filename;
                    }
                }
            }
            
            // Preserve existing images for days not being updated
            foreach ($existingItinerary as $index => $dayData) {
                if (isset($dayData['image']) && !isset($dayByDay[$index]['image'])) {
                    $dayByDay[$index]['image'] = $dayData['image'];
                }
                // Preserve show_image setting
                if (isset($dayData['show_image']) && !isset($dayByDay[$index]['show_image'])) {
                    $dayByDay[$index]['show_image'] = $dayData['show_image'];
                }
            }
            
            $validated['day_by_day_itinerary'] = array_filter($dayByDay, function ($day) {
                return !empty($day['title']) || !empty($day['description']);
            });
            // Re-index array to ensure sequential keys
            $validated['day_by_day_itinerary'] = array_values($validated['day_by_day_itinerary']);
        }

        // Handle tour extensions (JSON array)
        if ($request->has('tour_extensions') && is_array($request->tour_extensions)) {
            $validated['tour_extensions'] = array_filter($request->tour_extensions, function ($ext) {
                return !empty($ext['title']);
            });
            $validated['tour_extensions'] = array_values($validated['tour_extensions']);
        }

        // Handle accommodation options (associative array)
        if ($request->has('accommodation_options') && is_array($request->accommodation_options)) {
            $validated['accommodation_options'] = array_filter($request->accommodation_options, function ($opt) {
                return !empty($opt);
            });
        }

        // Handle trip inclusions (simple array)
        if ($request->has('trip_inclusions') && is_array($request->trip_inclusions)) {
            $validated['trip_inclusions'] = array_filter($request->trip_inclusions, function ($inclusion) {
                return !empty(trim($inclusion));
            });
            $validated['trip_inclusions'] = array_values($validated['trip_inclusions']);
        }

        // Handle trip exclusions (simple array)
        if ($request->has('trip_exclusions') && is_array($request->trip_exclusions)) {
            $validated['trip_exclusions'] = array_filter($request->trip_exclusions, function ($exclusion) {
                return !empty(trim($exclusion));
            });
            $validated['trip_exclusions'] = array_values($validated['trip_exclusions']);
        }

        // Handle What to Expect (array)
        if ($request->has('what_to_expect') && is_array($request->what_to_expect)) {
            $validated['what_to_expect'] = array_filter($request->what_to_expect, function($item) {
                return !empty(trim($item));
            });
            $validated['what_to_expect'] = array_values($validated['what_to_expect']);
        }

        // Handle Why Choose This Safari (array)
        if ($request->has('why_choose_this_safari') && is_array($request->why_choose_this_safari)) {
            $validated['why_choose_this_safari'] = array_filter($request->why_choose_this_safari, function($item) {
                return !empty(trim($item));
            });
            $validated['why_choose_this_safari'] = array_values($validated['why_choose_this_safari']);
        }

        // Handle Accommodation Note
        if ($request->has('accommodation_note')) {
            $validated['accommodation_note'] = $request->accommodation_note;
        }

        $package->update($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package updated successfully!');
    }

    public function destroy(Package $package)
    {
        // Delete day-by-day images
        if ($package->day_by_day_itinerary) {
            foreach ($package->day_by_day_itinerary as $day) {
                if (isset($day['image'])) {
                    $imagePath = str_replace('storage/', '', $day['image']);
                    if (Storage::exists($imagePath)) {
                        Storage::delete($imagePath);
                    }
                }
            }
        }
        
        $package->delete();
        return redirect()->route('admin.packages.index')
            ->with('success', 'Package deleted successfully!');
    }
}