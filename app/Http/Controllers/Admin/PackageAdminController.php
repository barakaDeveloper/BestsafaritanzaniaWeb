<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageAdminController extends Controller
{
    public function index()
    {
        $query = Package::with('category');
        
        // Search filter with relevance sorting
        if ($search = request('search')) {
            $searchLower = strtolower($search);
            
            $query->where(function($q) use ($search) {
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
            $query->where(function($q) use ($search) {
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

        $package->update($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package updated successfully!');
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return redirect()->route('admin.packages.index')
            ->with('success', 'Package deleted successfully!');
    }
}
