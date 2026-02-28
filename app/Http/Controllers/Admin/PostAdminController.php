<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class PostAdminController extends Controller
{
    public function index()
    {
        $query = Post::with('author', 'category');
        
        // Search filter with relevance sorting
        if ($search = request('search')) {
            $searchLower = strtolower($search);
            
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
            
            // Order by relevance: title match first
            $query->orderByRaw("
                CASE 
                    WHEN LOWER(title) LIKE '%{$searchLower}%' THEN 1
                    ELSE 2
                END ASC
            ");
        }
        
        // Category filter
        if ($category = request('category')) {
            $query->where('category_id', $category);
        }
        
        // Status filter
        if (request('status') === 'published') {
            $query->where('published', true);
        } elseif (request('status') === 'draft') {
            $query->where('published', false);
        }
        
        $posts = $query->paginate(15);
        return view('admin.posts.index', compact('posts'));
    }

    /**
     * AJAX search for live filtering
     */
    public function search()
    {
        $query = Post::with('author', 'category');
        
        // Search filter with relevance sorting
        if ($search = request('search')) {
            $searchLower = strtolower($search);
            
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
            
            // Order by relevance: title match first
            $query->orderByRaw("
                CASE 
                    WHEN LOWER(title) LIKE '%{$searchLower}%' THEN 1
                    ELSE 2
                END ASC
            ");
        }
        
        // Category filter
        if ($category = request('category')) {
            $query->where('category_id', $category);
        }
        
        // Status filter
        if (request('status') === 'published') {
            $query->where('published', true);
        } elseif (request('status') === 'draft') {
            $query->where('published', false);
        }
        
        /** @var \Illuminate\Pagination\LengthAwarePaginator $posts */
        $posts = $query->paginate(15);
        
        return response()->json([
            'html' => view('admin.posts.partials._table', compact('posts'))->render(),
            'total' => $posts->total(),
            'hasPages' => $posts->hasPages(),
            'pagination' => $posts->hasPages() ? $posts->links('pagination::bootstrap-5')->toHtml() : ''
        ]);
    }

    public function create()
    {
        $categories = Category::byType('post')->get();
        return view('admin.posts.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'category_id' => 'nullable|exists:categories,id',
            'published' => 'nullable',
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            $validated['featured_image'] = $request->file('image')->store('posts', 'public');
        }

        // Generate unique slug
        $validated['slug'] = Str::slug($validated['title']);
        $count = Post::where('slug', 'like', $validated['slug'] . '%')->count();
        if ($count > 0) {
            $validated['slug'] = $validated['slug'] . '-' . ($count + 1);
        }
        
        $validated['user_id'] = Auth::id();
        $validated['published'] = $request->has('published');
        
        if ($request->has('published')) {
            $validated['published_at'] = now();
        }

        Post::create($validated);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Blog post created successfully!');
    }

    public function edit(Post $post)
    {
        $categories = Category::byType('post')->get();
        return view('admin.posts.form', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'category_id' => 'nullable|exists:categories,id',
            'published' => 'nullable',
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            $validated['featured_image'] = $request->file('image')->store('posts', 'public');
        }

        // Generate unique slug (excluding current post)
        $validated['slug'] = Str::slug($validated['title']);
        $count = Post::where('slug', 'like', $validated['slug'] . '%')
                     ->where('id', '!=', $post->id)
                     ->count();
        if ($count > 0) {
            $validated['slug'] = $validated['slug'] . '-' . ($count + 1);
        }
        
        $validated['published'] = $request->has('published');
        
        if ($request->has('published') && !$post->published) {
            $validated['published_at'] = now();
        }

        $post->update($validated);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Blog post updated successfully!');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.posts.index')
            ->with('success', 'Blog post deleted successfully!');
    }
}
