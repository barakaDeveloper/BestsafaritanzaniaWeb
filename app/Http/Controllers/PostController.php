<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Post::published()
            ->with(['category', 'author'])
            ->latest('published_at');
        
        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }
        
        $posts = $query->paginate(12);
        
        $categories = Category::byType('post')
            ->active()
            ->withCount(['posts' => function($q) {
                $q->published();
            }])
            ->get();
        
        return view('posts.index', compact('posts', 'categories'));
    }

    /**
     * Display blog page with custom hero style.
     */
    public function blogPage(Request $request)
    {
        $query = Post::published()
            ->with(['category', 'author'])
            ->latest('published_at');
        
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }
        
        $posts = $query->paginate(12);
        
        return view('pages.blog', compact('posts'));
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->published()
            ->with(['category', 'author'])
            ->firstOrFail();
        
        $post->incrementViews();
        
        // Get previous and next posts
        $prev = Post::published()
            ->where('published_at', '<', $post->published_at)
            ->orderBy('published_at', 'desc')
            ->first();
            
        $next = Post::published()
            ->where('published_at', '>', $post->published_at)
            ->orderBy('published_at', 'asc')
            ->first();
        
        // Get related posts
        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->when($post->category_id, function ($query) use ($post) {
                return $query->where('category_id', $post->category_id);
            })
            ->latest('published_at')
            ->limit(3)
            ->get();

        // Get recent posts for sidebar
        $recentPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->limit(5)
            ->get();
        
        $categories = Category::byType('post')
            ->active()
            ->withCount(['posts' => function($q) {
                $q->published();
            }])
            ->get();
        
        return view('posts.show', compact('post', 'relatedPosts', 'recentPosts', 'categories', 'prev', 'next'));
    }

    /**
     * Filter posts by category
     */
    public function byCategory($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('type', 'post')
            ->active()
            ->firstOrFail();

        $posts = Post::published()
            ->where('category_id', $category->id)
            ->with(['category', 'author'])
            ->latest('published_at')
            ->paginate(12);

        $categories = Category::byType('post')
            ->active()
            ->withCount(['posts' => function($q) {
                $q->published();
            }])
            ->get();

        return view('posts.index', compact('posts', 'categories', 'category'));
    }
}
