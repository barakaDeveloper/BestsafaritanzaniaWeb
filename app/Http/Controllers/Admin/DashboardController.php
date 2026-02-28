<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Post;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_destinations' => Destination::count(),
            'active_destinations' => Destination::where('active', true)->count(),
            'total_packages' => Package::count(),
            'active_packages' => Package::where('active', true)->count(),
            'total_posts' => Post::count(),
            'published_posts' => Post::where('published', true)->count(),
        ];

        $recentDestinations = Destination::latest()->take(5)->get();
        $recentPackages = Package::latest()->take(5)->get();
        $recentPosts = Post::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentDestinations', 'recentPackages', 'recentPosts'));
    }
}
