<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryAdminController extends Controller
{
    public function index()
    {
        $categories = Category::paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $types = ['destination', 'package', 'post'];
        return view('admin.categories.create', compact('types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:destination,package,post',
            'active' => 'nullable',
        ]);

        // Generate unique slug
        $validated['slug'] = Str::slug($validated['name']);
        $count = Category::where('slug', 'like', $validated['slug'] . '%')->count();
        if ($count > 0) {
            $validated['slug'] = $validated['slug'] . '-' . ($count + 1);
        }
        
        $validated['active'] = $request->has('active');

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully!');
    }

    public function edit(Category $category)
    {
        $types = ['destination', 'package', 'post'];
        return view('admin.categories.edit', compact('category', 'types'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:destination,package,post',
            'active' => 'nullable',
        ]);

        // Generate unique slug (excluding current category)
        $validated['slug'] = Str::slug($validated['name']);
        $count = Category::where('slug', 'like', $validated['slug'] . '%')
                        ->where('id', '!=', $category->id)
                        ->count();
        if ($count > 0) {
            $validated['slug'] = $validated['slug'] . '-' . ($count + 1);
        }
        
        $validated['active'] = $request->has('active');

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully!');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully!');
    }
}
