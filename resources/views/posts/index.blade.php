@extends('layouts.app')

<?php
/** @var \Illuminate\Pagination\LengthAwarePaginator $posts */
/** @var \Illuminate\Database\Eloquent\Collection $categories */
/** @var \App\Models\Category|null $category */
?>

@section('meta')
    <meta name="description" content="Discover engaging travel blogs and insights about Tanzania safari adventures, destinations, and wildlife experiences.">
    <meta name="keywords" content="blog, travel blog, safari, Tanzania, safari adventures">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ isset($category) ? $category->name . ' - Blog' : 'BEST Safari Tanzania Blog' }}">
    <meta property="og:description" content="Discover engaging travel blogs and insights about Tanzania safari adventures, destinations, and wildlife experiences.">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}" />
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-wrap-dest hero-wrap-2-dest destination-list-hero">
    <div class="hero-wrap js-fullheight" style="background-image: url('{{ asset('images/HERO.webp') }}'); height: 418px;">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
                <div class="col-md-9 ftco-animate pb-5 text-center">
                    <p class="breadcrumbs">
                        <span class="mr-2"><a href="{{ url('/') }}">Home <i class="fa fa-chevron-right"></i></a></span>
                        <span>Blog<i class="fa fa-chevron-right"></i></span>
                    </p>
                    <h1 class="bread">{{ isset($category) ? $category->name : 'Our Blog' }}</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Blog Section Header -->
<section class="ftco-section ftco-animate pt-5">
    <div class="container">
        <div class="row justify-content-center pb-4">
            <div class="col-md-12 heading-section text-center ftco-animate">
                <span class="subheading">Travel Insights</span>
                <h2 class="mb-4">Recent Posts</h2>
                <p>Stay updated with the latest travel tips, safari adventures, and insights into Tanzania's hidden gems. Dive into our blog to learn more about the culture, wildlife, and experiences waiting for you.</p>
            </div>
        </div>
    </div>
</section>

<!-- Category Filter -->
<section class="ftco-section ftco-animate py-2">
    <div class="container">
        <h5 class="text-center mb-4 font-weight-bold">Filter Blog Posts by Category</h5>
        <div class="filter-destinations mb-4">
            <div class="dest-links text-center">
                <a href="{{ route('blog.index') }}" class="filter-link @if(!isset($category)) active @endif">All Posts</a>
                @foreach($categories as $cat)
                    <a href="{{ route('blog.category', $cat->slug) }}" class="filter-link @if(isset($category) && $category->id === $cat->id) active @endif">{{ $cat->name }}</a>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Blog Posts Grid -->
<section class="ftco-section pb-5">
    <div class="container">
        @if($posts->count() > 0)
            <div class="row blog-grid">
                @foreach($posts as $post)
                    <div class="col-12 col-md-6 col-lg-4 mb-4">
                        <article class="blog-card h-100" itemscope itemtype="https://schema.org/BlogPosting">
                            <!-- Image Container with Date Badge -->
                            <div class="blog-image-wrapper position-relative">
                                @if($post->featured_image)
                                    <img src="{{ asset('storage/' . $post->featured_image) }}" 
                                         alt="{{ $post->title }}" 
                                         class="blog-featured-image"
                                         loading="lazy"
                                         itemprop="image">
                                @else
                                    <img src="{{ asset('images/bg_1.jpg') }}" 
                                         alt="{{ $post->title }}" 
                                         class="blog-featured-image"
                                         loading="lazy">
                                @endif
                                
                                <!-- Date Badge Overlay -->
                                <div class="date-badge">
                                    <span class="badge-day">{{ $post->published_at?->format('d') ?? now()->format('d') }}</span>
                                    <div class="badge-date-info">
                                        <span class="badge-year">{{ $post->published_at?->format('Y') ?? now()->format('Y') }}</span>
                                        <span class="badge-month">{{ $post->published_at?->format('F') ?? now()->format('F') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Blog Content Card -->
                            <div class="blog-content">
                                <h3 class="blog-title" itemprop="headline">
                                    <a href="{{ route('blog.show', $post->slug) }}">{{ Str::limit($post->title, 60) }}</a>
                                </h3>
                                
                                <p class="blog-excerpt" itemprop="description">
                                    {{ Str::limit($post->excerpt ?? strip_tags($post->content), 120) }}
                                </p>

                                <a href="{{ route('blog.show', $post->slug) }}" class="btn-read-more">
                                    Read More <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                                
                                <!-- Hidden SEO meta -->
                                <meta itemprop="author" content="{{ $post->author?->name ?? 'BEST Safari Tanzania' }}">
                                <meta itemprop="datePublished" content="{{ $post->published_at?->toIso8601String() ?? now()->toIso8601String() }}">
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($posts->hasPages())
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="pagination-wrapper">
                            {{ $posts->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            @endif
        @else
            <div class="row">
                <div class="col-12">
                    <div class="no-posts-message">
                        <i class="fas fa-newspaper"></i>
                        <h4>No Blog Posts Yet</h4>
                        <p>We're working on bringing you amazing travel stories. Check back soon!</p>
                        <a href="{{ url('/') }}" class="btn btn-primary">Back to Home</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<style>
/* Blog Grid Layout */
.blog-grid {
    display: grid;
    gap: 30px;
}

/* Blog Card Styles */
.blog-card {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border: 1px solid #e8e8e8;
}

.blog-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
}

/* Image Wrapper */
.blog-image-wrapper {
    position: relative;
    height: 240px;
    overflow: hidden;
}

.blog-featured-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.blog-card:hover .blog-featured-image {
    transform: scale(1.1);
}

/* Date Badge */
.date-badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: #1da853;
    color: white;
    padding: 10px 14px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
    z-index: 2;
    box-shadow: 0 4px 12px rgba(29, 168, 83, 0.3);
}

.badge-day {
    font-size: 28px;
    font-weight: 700;
    line-height: 1;
}

.badge-date-info {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
}

.badge-year {
    font-size: 11px;
    font-weight: 500;
    opacity: 0.9;
}

.badge-month {
    font-size: 12px;
    font-weight: 600;
}

/* Blog Content */
.blog-content {
    padding: 25px;
}

.blog-title {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 12px;
    line-height: 1.4;
    min-height: 50px;
}

.blog-title a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s ease;
}

.blog-title a:hover {
    color: #1da853;
}

.blog-excerpt {
    color: #666;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 20px;
    min-height: 60px;
}

/* Read More Button */
.btn-read-more {
    display: inline-block;
    background: #1da853;
    color: white;
    padding: 10px 22px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
}

.btn-read-more:hover {
    background: #157a3c;
    color: white;
    transform: translateX(5px);
}

/* Filter Links */
.filter-link {
    display: inline-block;
    padding: 10px 20px;
    margin: 5px;
    border-radius: 25px;
    background: #f5f5f5;
    color: #333;
    text-decoration: none;
    transition: all 0.3s ease;
    font-weight: 500;
    border: 2px solid transparent;
}

.filter-link:hover,
.filter-link.active {
    background: #1da853;
    color: white;
    border-color: #1da853;
}

/* No Posts Message */
.no-posts-message {
    text-align: center;
    padding: 60px 20px;
    background: #f8f9fa;
    border-radius: 12px;
}

.no-posts-message i {
    font-size: 60px;
    color: #ddd;
    margin-bottom: 20px;
}

.no-posts-message h4 {
    color: #333;
    margin-bottom: 10px;
}

.no-posts-message p {
    color: #666;
    margin-bottom: 20px;
}

/* Pagination */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 30px;
}

.pagination {
    gap: 8px;
}

.pagination .page-link {
    border-radius: 50%;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #1da853;
    color: #1da853;
    font-weight: 600;
    transition: all 0.3s ease;
}

.pagination .page-link:hover {
    background: #1da853;
    color: white;
    transform: scale(1.1);
}

.pagination .page-item.active .page-link {
    background: #1da853;
    border-color: #1da853;
}

/* Responsive Design */
@media (max-width: 992px) {
    .blog-image-wrapper {
        height: 220px;
    }
    
    .blog-title {
        font-size: 16px;
    }
}

@media (max-width: 768px) {
    .blog-image-wrapper {
        height: 200px;
    }
    
    .blog-content {
        padding: 20px;
    }
    
    .date-badge {
        padding: 8px 12px;
    }
    
    .badge-day {
        font-size: 24px;
    }
    
    .filter-link {
        padding: 8px 16px;
        font-size: 14px;
    }
}

@media (max-width: 576px) {
    .blog-image-wrapper {
        height: 180px;
    }
    
    .blog-title {
        font-size: 15px;
        min-height: auto;
    }
    
    .blog-excerpt {
        font-size: 13px;
        min-height: auto;
    }
    
    .btn-read-more {
        padding: 8px 18px;
        font-size: 13px;
    }
}
</style>
@endsection
