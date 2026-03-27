@extends('layouts.app')

@section('title', 'Tanzania Safari Destinations | BEST Safari Tanzania')
@section('meta_description', 'Explore all amazing destinations in Tanzania — from the Serengeti to Zanzibar beaches. Book your safari adventure with BEST Safari Tanzania.')
@section('meta_keywords', 'Tanzania destinations, Serengeti, Ngorongoro, Tarangire, safari, wildlife, Zanzibar')

@section('meta')
    <meta property="og:type"        content="website">
    <meta property="og:title"       content="All Destinations in Tanzania | BEST Safari Tanzania">
    <meta property="og:description" content="Explore all amazing destinations in Tanzania — from Serengeti National Park to Zanzibar beaches.">
    <meta property="og:url"         content="{{ url()->current() }}">
    <meta property="og:image"       content="{{ asset('images/bg_1.jpg') }}">
    <meta name="twitter:card"       content="summary_large_image">
    <link rel="canonical"           href="{{ url()->current() }}" />
@endsection

@section('content')

{{-- ═══════════════════════════════════════════════════════
     HERO SECTION
══════════════════════════════════════════════════════ --}}
@php $heroImg = asset('images/Destinations/Serengeti_sunset-bg.jpg'); @endphp
<section class="page-hero-section" style="background-image: url('{{ $heroImg }}');">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-3">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Destinations</li>
                    </ol>
                </nav>
                <h1 class="page-hero-title">Destinations To Visit In Tanzania</h1>
                <p class="page-hero-subtitle">Explore the Best of Tanzania's Natural Wonders</p>
            </div>
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════
     DESTINATIONS SECTION
══════════════════════════════════════════════════════ --}}
<section class="shared-section-wrapper">
    <section class="shared-section pt-4 pb-4">
        <div class="shared-container">

            {{-- Section Header with Filter - White Card --}}
            <div class="section-header mb-4" style="background: #fff; border-radius: 16px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
                <div class="section-header-top">
                    <div class="section-results-info">
                        <h2 class="section-heading">
                            @if(isset($category))
                                {{ $category->name }} Destinations
                            @else
                                All Destinations
                            @endif
                        </h2>
                        <p class="section-results-count border px-3 border-gray-300 rounded bg-gray-100">
                            <span class="section-count-number">{{ $destinations->total() }}</span>
                            {{ $destinations->total() == 1 ? 'Destination' : 'Destinations' }} Found
                        </p>
                    </div>
                </div>

                {{-- Category Filter Tabs --}}
                <div class="filter-tabs">
                    <a href="{{ route('destinations.index') }}" 
                       class="filter-tab @if(!isset($category)) active @endif">
                        <i class="fas fa-globe-africa"></i>
                        <span>All</span>
                        <span class="filter-count">{{ $destinations->total() }}</span>
                    </a>
                    @foreach($categories as $cat)
                        @if($cat->destinations_count > 0)
                            <a href="{{ route('destinations.category', $cat->slug) }}" 
                               class="filter-tab @if(isset($category) && $category->id === $cat->id) active @endif">
                                <i class="{{ $cat->icon ?? 'fas fa-map-marker-alt' }}"></i>
                                <span>{{ $cat->name }}</span>
                                <span class="filter-count">{{ $cat->destinations_count }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Destinations Grid - Body Background --}}
            @if($destinations->count() > 0)

                <div class="row card-grid">
                    @foreach($destinations as $destination)
                        <div class="col-lg-4 col-md-6 card-grid-col">

                            <article class="card-item">
                                @php $destImg = $destination->image ? asset('storage/' . $destination->image) : asset('images/bg_1.jpg'); @endphp
                                <a href="{{ route('destinations.show', $destination->slug) }}"
                                   class="card-image"
                                   style="background-image: url('{{ $destImg }}'); background-size: cover; background-position: center;"
                                   aria-label="{{ $destination->name }}">
                                    @if($destination->featured)
                                        <span class="card-badge featured">
                                            <i class="fas fa-star"></i> Featured
                                        </span>
                                    @endif
                                </a>

                                <div class="card-body">
                                    <h3 class="card-title">
                                        <a href="{{ route('destinations.show', $destination->slug) }}">
                                            {{ $destination->name }}
                                        </a>
                                    </h3>

                                    <p class="card-location">
                                        <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                        {{ $destination->location ?? 'Tanzania' }}
                                    </p>

                                    <p class="card-excerpt">
                                        {{ \Illuminate\Support\Str::limit(
                                            $destination->overview ?? $destination->excerpt ?? 'Discover this amazing destination in Tanzania.',
                                            110
                                        ) }}
                                    </p>

                                    @if($destination->camping_available || $destination->lodges_available || $destination->price_min)
                                        <div class="card-features">
                                            @if($destination->camping_available)
                                                <span class="card-feature">
                                                    <i class="fas fa-campground" aria-hidden="true"></i> Camping
                                                </span>
                                            @endif
                                            @if($destination->lodges_available)
                                                <span class="card-feature">
                                                    <i class="fas fa-hotel" aria-hidden="true"></i> Lodges
                                                </span>
                                            @endif
                                            @if($destination->price_min)
                                                <span class="card-feature" style="background: #fff5f0; color: #d95c2a; border-color: rgba(217, 92, 42, 0.2);">
                                                    From ${{ number_format($destination->price_min) }}
                                                </span>
                                            @endif
                                        </div>
                                    @endif

                                    <a href="{{ route('destinations.show', $destination->slug) }}"
                                       class="card-btn">
                                        Explore <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </article>

                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($destinations->hasPages())
                    <div class="section-pagination">
                        {{ $destinations->links('pagination::bootstrap-4') }}
                    </div>
                @endif

            @else
                <div class="empty-state">
                    <i class="fas fa-map-marked-alt empty-state__icon" aria-hidden="true"></i>
                    <h3 class="empty-state__title">No Destinations Found</h3>
                    <p class="empty-state__text">
                        @if(isset($category))
                            No destinations available in this category yet. Check back soon or explore all destinations.
                        @else
                            We're adding new destinations soon. Please check back later!
                        @endif
                    </p>
                    <a href="{{ route('destinations.index') }}" class="empty-state__btn">
                        View All Destinations
                    </a>
                </div>
            @endif

        </div>
    </section>
</section>


{{--
═══════════════════════════════════════════════════════
     CALL-TO-ACTION SECTION
══════════════════════════════════════════════════════ 
--}}

@php $ctaImg = asset('images/bg_2.jpg'); @endphp
<section class="cta-wrapper">
    <div class="cta-inner">
        <div class="cta-photo" style="background-image: url('{{ $ctaImg }}');">
            <div class="cta-photo__overlay"></div>
        </div>
        <div class="cta-content">
            <span class="cta-content__badge">Plan Your Safari</span>
            <h2 class="cta-content__title">Ready for Your Adventure?</h2>
            <p class="cta-content__text">
                Let us craft the perfect Tanzania experience — wildlife, culture, and pristine beaches await.
            </p>
            <a href="{{ url('/contact') }}" class="cta-content__btn">
                <span>Get a Free Quote</span>
                <i class="fas fa-paper-plane" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>

@endsection
