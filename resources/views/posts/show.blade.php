@extends('layouts.app')

<?php
/** @var \App\Models\Post $post */
/** @var \Illuminate\Database\Eloquent\Collection $relatedPosts */
/** @var \Illuminate\Database\Eloquent\Collection $recentPosts */
/** @var \Illuminate\Database\Eloquent\Collection $categories */
/** @var \App\Models\Post|null $prev */
/** @var \App\Models\Post|null $next */
?>

@section('meta')
    <meta name="description" content="{{ $post->meta_description ?? Str::limit(strip_tags($post->content), 160) }}">
    <meta name="keywords" content="{{ $post->meta_keywords ?? $post->title . ', safari, Tanzania, travel' }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $post->meta_title ?? $post->title }}">
    <meta property="og:description" content="{{ $post->meta_description ?? Str::limit(strip_tags($post->content), 160) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($post->featured_image)
        <meta property="og:image" content="{{ asset('storage/' . $post->featured_image) }}">
    @endif
    <meta property="article:published_time" content="{{ $post->published_at?->toIso8601String() }}">
    <meta property="article:author" content="{{ $post->author?->name ?? 'BEST Safari Tanzania' }}">
    <link rel="canonical" href="{{ url()->current() }}" />
@endsection

@section('content')
<!-- Hero Section -->
@php $blogHeroImg = $post->featured_image ? asset('storage/' . $post->featured_image) : asset('images/bg_1.jpg'); @endphp
<section class="page-hero-section" style="background-image: url('{{ $blogHeroImg }}');" role="banner" aria-label="{{ $post->title }} - Blog Post">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-3">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('blog.index') }}" class="text-white">Blog</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">{{ Str::limit($post->title, 35) }}</li>
                    </ol>
                </nav>
                <h1 class="page-hero-title">{{ $post->title }}</h1>
            </div>
        </div>
    </div>
</section>

<!-- Blog Post Content -->
<section class="ftco-section ftco-animate">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <article class="blog-post-single" itemscope itemtype="https://schema.org/BlogPosting">
                    <!-- Post Header -->
                    <div class="post-header mb-4">
                        <div class="post-meta d-flex flex-wrap align-items-center gap-3 mb-3">
                            <span class="meta-item">
                                <i class="fas fa-calendar-alt" style="color: #1da853;"></i>
                                {{ $post->published_at?->format('F d, Y') ?? now()->format('F d, Y') }}
                            </span>
                            <span class="meta-item">
                                <i class="fas fa-user" style="color: #1da853;"></i>
                                {{ $post->author?->name ?? 'BEST Safari Tanzania' }}
                            </span>
                            @if($post->category)
                            <span class="meta-item">
                                <i class="fas fa-folder" style="color: #1da853;"></i>
                                <a href="{{ route('blog.category', $post->category->slug) }}">{{ $post->category->name }}</a>
                            </span>
                            @endif
                            <span class="meta-item">
                                <i class="fas fa-eye" style="color: #1da853;"></i>
                                {{ $post->views }} views
                            </span>
                        </div>
                    </div>

                    <!-- Featured Image -->
                    @if($post->featured_image)
                    <div class="post-featured-image mb-4">
                        <img src="{{ asset('storage/' . $post->featured_image) }}" 
                             alt="{{ $post->title }}" 
                             class="img-fluid rounded"
                             loading="lazy"
                             itemprop="image">
                    </div>
                    @endif

                    <!-- Post Content -->
                    <div class="post-content" itemprop="articleBody">
                        {!! $post->content !!}
                    </div>

                    <!-- Tags -->
                    @if($post->tags)
                    <div class="post-tags mt-4 pt-4 border-top">
                        <strong>Tags:</strong>
                        @foreach(explode(',', $post->tags) as $tag)
                            <span class="tag-badge">{{ trim($tag) }}</span>
                        @endforeach
                    </div>
                    @endif

                    <!-- Share Buttons -->
                    <div class="post-share mt-4 pt-4 border-top">
                        <strong>Share this post:</strong>
                        <div class="share-buttons mt-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                               target="_blank" 
                               class="share-btn facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" 
                               target="_blank" 
                               class="share-btn twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}&title={{ urlencode($post->title) }}" 
                               target="_blank" 
                               class="share-btn linkedin">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($post->title . ' - ' . url()->current()) }}" 
                               target="_blank" 
                               class="share-btn whatsapp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Hidden SEO Data -->
                    <meta itemprop="author" content="{{ $post->author?->name ?? 'BEST Safari Tanzania' }}">
                    <meta itemprop="datePublished" content="{{ $post->published_at?->toIso8601String() }}">
                    <meta itemprop="headline" content="{{ $post->title }}">
                </article>

                <!-- Navigation -->
                <div class="post-navigation mt-5 pt-4 border-top d-flex justify-content-between">
                    @if($post->prev)
                    <a href="{{ route('blog.show', $post->prev->slug) }}" class="nav-link prev">
                        <i class="fas fa-arrow-left"></i> Previous Post
                    </a>
                    @else
                    <span></span>
                    @endif
                    
                    @if($post->next)
                    <a href="{{ route('blog.show', $post->next->slug) }}" class="nav-link next">
                        Next Post <i class="fas fa-arrow-right"></i>
                    </a>
                    @endif
                </div>

                <!-- Related Posts -->
                @if($relatedPosts && $relatedPosts->count() > 0)
                <div class="related-posts mt-5 pt-5">
                    <h3 class="mb-4">Related Posts</h3>
                    <div class="row">
                        @foreach($relatedPosts as $related)
                        <div class="col-md-4 mb-4">
                            <div class="blog-card-small">
                                <div class="image-wrapper">
                                    <img src="{{ $related->featured_image ? asset('storage/' . $related->featured_image) : asset('images/bg_1.jpg') }}" 
                                         alt="{{ $related->title }}"
                                         loading="lazy">
                                </div>
                                <div class="content">
                                    <h5>
                                        <a href="{{ route('blog.show', $related->slug) }}">
                                            {{ Str::limit($related->title, 50) }}
                                        </a>
                                    </h5>
                                    <span class="date">{{ $related->published_at?->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <aside class="blog-sidebar">
                    <!-- Search Widget -->
                    <div class="sidebar-widget search-widget mb-4">
                        <h4 class="widget-title">Search</h4>
                        <form action="{{ route('blog.index') }}" method="GET">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search posts...">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Categories Widget -->
                    <div class="sidebar-widget categories-widget mb-4">
                        <h4 class="widget-title">Categories</h4>
                        <ul class="category-list">
                            @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('blog.category', $cat->slug) }}">
                                    <span>{{ $cat->name }}</span>
                                    <span class="count">({{ $cat->posts_count ?? $cat->posts->count() }})</span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Recent Posts Widget -->
                    <div class="sidebar-widget recent-widget mb-4">
                        <h4 class="widget-title">Recent Posts</h4>
                        <ul class="recent-posts-list">
                            @foreach($recentPosts ?? \App\Models\Post::published()->latest()->take(5)->get() as $recent)
                            <li>
                                <a href="{{ route('blog.show', $recent->slug) }}">
                                    <div class="recent-post-item">
                                        @if($recent->featured_image)
                                        <img src="{{ asset('storage/' . $recent->featured_image) }}" alt="{{ $recent->title }}">
                                        @else
                                        <img src="{{ asset('images/bg_1.jpg') }}" alt="{{ $recent->title }}">
                                        @endif
                                        <div class="recent-post-info">
                                            <h6>{{ Str::limit($recent->title, 40) }}</h6>
                                            <span>{{ $recent->published_at?->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- CTA Widget -->
                    <div class="sidebar-widget cta-widget">
                        <div class="cta-content">
                            <h4>Ready for Safari?</h4>
                            <p>Book your adventure today and explore Tanzania's wonders.</p>
                            <a href="{{ url('/packages') }}" class="btn btn-primary btn-block">
                                View Packages
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

<style>
/* Blog Post Single Styles */
.blog-post-single {
    background: white;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
}

.post-header .post-meta {
    color: #666;
    font-size: 14px;
}

.meta-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.meta-item a {
    color: #1da853;
    text-decoration: none;
}

.meta-item a:hover {
    text-decoration: underline;
}

.post-featured-image img {
    width: 100%;
    max-height: 450px;
    object-fit: cover;
}

.post-content {
    font-size: 16px;
    line-height: 1.8;
    color: #444;
}

.post-content p {
    margin-bottom: 20px;
}

.post-content h2,
.post-content h3,
.post-content h4 {
    margin-top: 30px;
    margin-bottom: 15px;
    color: #333;
}

.post-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 20px 0;
}

.post-content ul,
.post-content ol {
    margin-left: 25px;
    margin-bottom: 20px;
}

.post-content li {
    margin-bottom: 8px;
}

.post-content blockquote {
    border-left: 4px solid #1da853;
    padding: 15px 25px;
    margin: 25px 0;
    background: #f8f9fa;
    font-style: italic;
    color: #555;
}

/* Tags */
.tag-badge {
    display: inline-block;
    background: #e8f5e9;
    color: #1da853;
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 13px;
    margin: 3px;
}

/* Share Buttons */
.share-buttons {
    display: flex;
    gap: 10px;
}

.share-btn {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
}

.share-btn.facebook { background: #1877f2; }
.share-btn.twitter { background: #1da1f2; }
.share-btn.linkedin { background: #0077b5; }
.share-btn.whatsapp { background: #25d366; }

.share-btn:hover {
    transform: scale(1.1);
    color: white;
}

/* Post Navigation */
.post-navigation .nav-link {
    color: #1da853;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.post-navigation .nav-link:hover {
    color: #157a3c;
}

/* Related Posts */
.blog-card-small {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
}

.blog-card-small:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
}

.blog-card-small .image-wrapper {
    height: 120px;
    overflow: hidden;
}

.blog-card-small .image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.blog-card-small:hover .image-wrapper img {
    transform: scale(1.1);
}

.blog-card-small .content {
    padding: 15px;
}

.blog-card-small h5 {
    font-size: 14px;
    margin-bottom: 5px;
}

.blog-card-small h5 a {
    color: #333;
    text-decoration: none;
}

.blog-card-small h5 a:hover {
    color: #1da853;
}

.blog-card-small .date {
    font-size: 12px;
    color: #888;
}

/* Sidebar Styles */
.blog-sidebar {
    position: sticky;
    top: 20px;
}

.sidebar-widget {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
}

.widget-title {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #1da853;
    color: #333;
}

/* Search Widget */
.search-widget .input-group {
    border-radius: 8px;
    overflow: hidden;
}

.search-widget input {
    border: 1px solid #e0e0e0;
    padding: 12px 15px;
}

.search-widget .btn {
    background: #1da853;
    border: none;
    padding: 12px 18px;
}

/* Categories Widget */
.category-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.category-list li {
    border-bottom: 1px solid #f0f0f0;
}

.category-list li:last-child {
    border-bottom: none;
}

.category-list a {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    color: #555;
    text-decoration: none;
    transition: all 0.3s ease;
}

.category-list a:hover {
    color: #1da853;
}

.category-list .count {
    color: #888;
    font-size: 13px;
}

/* Recent Posts Widget */
.recent-posts-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.recent-posts-list li {
    margin-bottom: 15px;
}

.recent-posts-list a {
    text-decoration: none;
}

.recent-post-item {
    display: flex;
    gap: 15px;
    align-items: center;
}

.recent-post-item img {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 8px;
}

.recent-post-info h6 {
    color: #333;
    font-size: 14px;
    margin-bottom: 5px;
    transition: color 0.3s ease;
}

.recent-posts-list a:hover h6 {
    color: #1da853;
}

.recent-post-info span {
    color: #888;
    font-size: 12px;
}

/* CTA Widget */
.cta-widget {
    background: linear-gradient(135deg, #1da853 0%, #157a3c 100%);
    color: white;
}

.cta-widget .widget-title {
    color: white;
    border-bottom-color: rgba(255, 255, 255, 0.3);
}

.cta-content h4 {
    color: white;
    margin-bottom: 10px;
}

.cta-content p {
    opacity: 0.9;
    margin-bottom: 15px;
}

.cta-widget .btn {
    background: white;
    color: #1da853;
    font-weight: 600;
}

.cta-widget .btn:hover {
    background: #f0f0f0;
}

/* Responsive */
@media (max-width: 992px) {
    .blog-sidebar {
        margin-top: 40px;
        position: static;
    }
}

@media (max-width: 768px) {
    .blog-post-single {
        padding: 20px;
    }
    
    .post-content {
        font-size: 15px;
    }
    
    .post-header .post-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
}
</style>
@endsection
