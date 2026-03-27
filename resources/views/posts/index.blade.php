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

{{-- ═══════════════════════════════════════════════════════
     HERO SECTION
══════════════════════════════════════════════════════ --}}
@php $heroImg = asset('images/Destinations/Zanzibar-Beach-dest.jpg'); @endphp
<section class="page-hero-section" style="background-image: url('{{ $heroImg }}');">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-3">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Blog</li>
                    </ol>
                </nav>
                <h1 class="page-hero-title">{{ isset($category) ? $category->name : 'Our Blog' }}</h1>
                <p class="page-hero-subtitle">Travel Stories, Safari Tips & Wildlife Insights</p>
            </div>
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════
     BLOG SECTION
══════════════════════════════════════════════════════ --}}
<section class="shared-section-wrapper">
    <section class="shared-section">
        <div class="shared-container">

            {{-- Section Header --}}
            <div class="section-header">
                <div class="section-header-top mt-4">
                    <div class="section-results-info">
                        <h2 class="section-heading">
                            @if(isset($category))
                                {{ $category->name }} Posts
                            @else
                                All Blog Posts
                            @endif
                        </h2>
                        <p class="section-results-count  border px-3 border-gray-300 rounded bg-gray-100">
                            <span class="section-count-number">{{ $posts->total() }}</span>
                            {{ $posts->total() == 1 ? 'Post' : 'Posts' }} Available
                        </p>
                    </div>
                </div>

                <div class="filter-tabs">
                    <a href="{{ route('blog.index') }}" 
                       class="filter-tab @if(!isset($category)) active @endif">
                        <i class="fas fa-newspaper"></i>
                        <span>All Posts</span>
                        <span class="filter-count">{{ $posts->total() }}</span>
                    </a>
                    @foreach($categories as $cat)
                        @if($cat->posts_count > 0)
                            <a href="{{ route('blog.category', $cat->slug) }}" 
                               class="filter-tab @if(isset($category) && $category->id === $cat->id) active @endif">
                                <i class="{{ $cat->icon ?? 'fas fa-tag' }}"></i>
                                <span>{{ $cat->name }}</span>
                                <span class="filter-count">{{ $cat->posts_count }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Blog Posts Grid --}}
            @if($posts->count() > 0)
                <div class="row card-grid">
                    @foreach($posts as $post)
                        <div class="col-12 col-md-6 col-lg-4 card-grid-col">
                            <article class="card-item" itemscope itemtype="https://schema.org/BlogPosting">
                                <div class="card-image">
                                    @if($post->featured_image)
                                        <img src="{{ asset('storage/' . $post->featured_image) }}" 
                                             alt="{{ $post->title }}" 
                                             loading="lazy"
                                             itemprop="image">
                                    @else
                                        <img src="{{ asset('images/bg_1.jpg') }}" 
                                             alt="{{ $post->title }}" 
                                             loading="lazy">
                                    @endif
                                    <div class="post-date-badge">
                                        <span class="post-badge-day">{{ $post->published_at?->format('d') ?? now()->format('d') }}</span>
                                        <div class="post-badge-date">
                                            <span>{{ $post->published_at?->format('Y') ?? now()->format('Y') }}</span>
                                            <span>{{ $post->published_at?->format('M') ?? now()->format('M') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <h3 class="card-title" itemprop="headline">
                                        <a href="{{ route('blog.show', $post->slug) }}">{{ Str::limit($post->title, 55) }}</a>
                                    </h3>
                                    
                                    <p class="card-excerpt" itemprop="description">
                                        {{ Str::limit($post->excerpt ?? strip_tags($post->content), 110) }}
                                    </p>

                                    <a href="{{ route('blog.show', $post->slug) }}" class="card-btn">
                                        Read More <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                                
                                <meta itemprop="author" content="{{ $post->author?->name ?? 'BEST Safari Tanzania' }}">
                                <meta itemprop="datePublished" content="{{ $post->published_at?->toIso8601String() ?? now()->toIso8601String() }}">
                            </article>
                        </div>
                    @endforeach
                </div>

                @if($posts->hasPages())
                    <div class="section-pagination">
                        {{ $posts->links('pagination::bootstrap-4') }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <i class="fas fa-newspaper empty-state__icon"></i>
                    <h3 class="empty-state__title">No Blog Posts Yet</h3>
                    <p class="empty-state__text">We're working on bringing you amazing travel stories. Check back soon!</p>
                    <a href="{{ url('/') }}" class="empty-state__btn">Back to Home</a>
                </div>
            @endif

        </div>
    </section>
</section>


{{-- ═══════════════════════════════════════════════════════
     CALL-TO-ACTION SECTION
══════════════════════════════════════════════════════ --}}
@php $ctaImg = asset('images/bg_2.jpg'); @endphp
<section class="cta-wrapper">
    <div class="cta-inner">
        <div class="cta-photo" style="background-image: url('{{ $ctaImg }}');">
            <div class="cta-photo__overlay"></div>
        </div>
        <div class="cta-content">
            <span class="cta-content__badge">Start Your Journey</span>
            <h2 class="cta-content__title">Inspired by Our Stories?</h2>
            <p class="cta-content__text">
                Let our travel experts help you plan your perfect Tanzania safari adventure based on what you've read.
            </p>
            <a href="{{ url('/contact') }}" class="cta-content__btn">
                <span>Plan Your Safari</span>
                <i class="fas fa-compass" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>

@endsection

<style>
.post-date-badge {
    position: absolute;
    top: 16px;
    left: 16px;
    background: #023440;
    color: white;
    padding: 10px 14px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
    z-index: 2;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}

.post-badge-day {
    font-size: 24px;
    font-weight: 700;
    line-height: 1;
}

.post-badge-date {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
    font-size: 11px;
}

.post-badge-date span:first-child {
    font-weight: 500;
    opacity: 0.9;
}

.post-badge-date span:last-child {
    font-size: 12px;
    font-weight: 600;
}
</style>
