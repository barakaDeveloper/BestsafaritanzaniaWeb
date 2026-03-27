@extends('layouts.app')

@section('title', 'Blog - BEST Safari Tanzania')

@section('meta_description', 'Discover engaging travel blogs and insights about Tanzania safari adventures, destinations, and wildlife experiences.')

@section('meta')
    <meta property="og:type" content="website">
    <meta property="og:title" content="BEST Safari Tanzania Blog">
    <meta property="og:description" content="Discover engaging travel blogs and insights about Tanzania safari adventures, destinations, and wildlife experiences.">
    <meta property="og:url" content="{{ url('/blog') }}">
    <link rel="canonical" href="{{ url('/blog') }}" />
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
                <h1 class="page-hero-title">Our Blog</h1>
                <p class="page-hero-subtitle">Travel Stories, Safari Tips & Wildlife Insights</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════
     BLOG POSTS SECTION
══════════════════════════════════════════════════════ --}}
<section class="shared-section-wrapper">
    <section class="shared-section">
        <div class="shared-container">
            <div class="row">
                @if($posts->isEmpty())
                    <div class="col-12 text-center">
                        <p class="text-muted">No blog posts available yet. Check back soon!</p>
                    </div>
                @else
                    @foreach($posts as $post)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 border-0 shadow-sm">
                            @if($post->image)
                            <img src="{{ asset($post->image) }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                            @else
                            <div class="card-img-top bg-secondary" style="height: 200px;"></div>
                            @endif
                            <div class="card-body">
                                @if($post->category)
                                <span class="badge bg-primary mb-2">{{ $post->category->name }}</span>
                                @endif
                                <h5 class="card-title">{{ $post->title }}</h5>
                                <p class="card-text text-muted">{{ Str::limit(strip_tags($post->excerpt ?? $post->content), 100) }}</p>
                                <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-primary">Read More</a>
                            </div>
                            <div class="card-footer bg-white border-0">
                                <small class="text-muted">{{ $post->created_at->format('M d, Y') }}</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
            
            @if($posts->hasPages())
            <div class="row mt-4">
                <div class="col-12 d-flex justify-content-center">
                    {{ $posts->links() }}
                </div>
            </div>
            @endif
        </div>
    </section>
</section>

@endsection