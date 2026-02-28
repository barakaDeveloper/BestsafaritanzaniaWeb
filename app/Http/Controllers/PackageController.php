<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Category;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $packages = Package::active()->paginate(6);
        $categories = Category::byType('package')->active()->get();
        
        return view('packages.index', compact('packages', 'categories'));
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $package = Package::where('slug', $slug)->active()->firstOrFail();
        $package->incrementViews();
        
        $allPackages = Package::active()
            ->where('id', '!=', $package->id)
            ->when($package->category_id, function ($query) use ($package) {
                return $query->where('category_id', $package->category_id);
            })
            ->limit(6)
            ->get();

        $categories = Category::byType('package')->active()->get();
        
        return view('packages.show', compact('package', 'allPackages', 'categories'));
    }

    /**
     * Filter packages by category
     */
    public function byCategory($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('type', 'package')
            ->active()
            ->firstOrFail();

        $packages = Package::active()
            ->where('category_id', $category->id)
            ->paginate(6);

        $categories = Category::byType('package')->active()->get();

        return view('packages.index', compact('packages', 'categories', 'category'));
    }
}
