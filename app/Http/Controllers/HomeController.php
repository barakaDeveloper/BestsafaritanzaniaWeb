<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Destination::where('active', true)->limit(6)->get();
        $packages = Package::where('active', true)->limit(3)->get();
        $blog_posts = Post::published()
            ->latest('published_at')
            ->limit(3)
            ->get();
        
        return view('home', compact('featured', 'packages', 'blog_posts'));
    }
}
