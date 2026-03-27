@extends('layouts.app')

@section('title', 'Safari Packages Tanzania - Best Tanzania Safari Tours | BEST Safari Tanzania')

@section('meta_description', 'Explore our Safari Packages Tanzania. Discover the best Tanzania safari tours including Serengeti, Ngorongoro, Tarangire and more. Book your dream safari adventure today!')

@section('meta_keywords', 'safari packages tanzania, tanzania safari tours, serengeti safari, ngorongoro crater, tarangire, best safari tanzania')

@section('meta')
    <meta property="og:type" content="website">
    <meta property="og:title" content="Safari Packages Tanzania - Best Tanzania Safari Tours">
    <meta property="og:description" content="Explore our Safari Packages Tanzania. Discover the best Tanzania safari tours.">
    <meta property="og:image" content="{{ asset('images/HERO.webp') }}">
    <meta property="og:url" content="{{ url('/packages') }}">
    <link rel="canonical" href="{{ url('/packages') }}" />
@endsection

@section('content')

{{--
═══════════════════════════════════════════════════════
     HERO SECTION
══════════════════════════════════════════════════════
 --}}
@php $heroImg = asset('images/Packages-images/sun-set-serengeti.jpg'); @endphp
<section class="page-hero-section" style="background-image: url('{{ $heroImg }}');">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-3">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Safari Packages</li>
                    </ol>
                </nav>
                <h1 class="page-hero-title">Tanzania Safari Tours Packages</h1>
                <p class="page-hero-subtitle">Discover the Best Safari Experiences in Tanzania</p>
            </div>
        </div>
    </div>
</section>


{{--
══════════════════════════════════════════════════════
     PACKAGES SECTION
══════════════════════════════════════════════════════
--}}
<section class="shared-section-wrapper">
    <section class="shared-section">
        <div class="shared-container">

            {{-- Section Header - White Card --}}
            <div class="section-header mb-4" style="background: #fff; border-radius: 16px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
                <div class="section-header-top mt-4">
                    <div class="section-results-info">
                        <h2 class="section-heading">
                            @if(isset($category))
                                {{ $category->name }} Packages
                            @else
                                All Safari Packages
                            @endif
                        </h2>
                        <p class="section-results-count border px-3 border-gray-300 rounded bg-gray-100">
                            <span class="section-count-number">{{ $packages->total() }}</span>
                            {{ $packages->total() == 1 ? 'Package' : 'Packages' }} Available
                        </p>
                    </div>
                </div>

                {{-- Category Filter Tabs --}}
                <div class="filter-tabs">
                    <a href="{{ route('packages.index') }}" 
                       class="filter-tab @if(!isset($category)) active @endif">
                        <i class="fas fa-suitcase-rolling"></i>
                        <span>All Packages</span>
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('packages.category', $cat->slug) }}" 
                           class="filter-tab @if(isset($category) && $category->id === $cat->id) active @endif">
                            <i class="{{ $cat->icon ?? 'fas fa-map-marker-alt' }}"></i>
                            <span>{{ $cat->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Packages Grid - Body Background --}}
            @if($packages->count() > 0)
                <div class="row card-grid">
                    @foreach($packages as $p)
                        <div class="col-lg-4 col-md-6 card-grid-col">
                            <article class="card-item">
                                @php $pkgImg = $p->image ? asset('storage/' . $p->image) : asset('images/Migration.jpeg'); @endphp
                                <a href="{{ route('packages.show', $p->slug) }}" class="card-image">
                                    <img src="{{ $pkgImg }}" alt="{{ $p->title }}" loading="lazy">
                                    @if($p->price)
                                        <span class="card-price">${{ number_format($p->price, 0) }}/person</span>
                                    @endif
                                    @if($p->featured)
                                        <span class="card-badge featured">
                                            <i class="fas fa-star"></i> Featured
                                        </span>
                                    @endif
                                </a>

                                <div class="card-body">
                                    @if($p->duration)
                                        <span class="card-duration">
                                            <i class="fas fa-clock"></i> {{ $p->duration }}
                                        </span>
                                    @endif
                                    
                                    <h3 class="card-title">
                                        <a href="{{ route('packages.show', $p->slug) }}">{{ $p->title }}</a>
                                    </h3>

                                    <div class="card-rating">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <span>5/5 (Guest Reviews)</span>
                                    </div>

                                    <p class="card-location">
                                        <i class="fas fa-map-marker-alt"></i> Arusha (Starts & Ends)
                                    </p>

                                    <div class="card-features">
                                        <span class="card-feature">
                                            <i class="fas fa-campground"></i> Camping
                                        </span>
                                        <span class="card-feature">
                                            <i class="fas fa-hotel"></i> Lodges
                                        </span>
                                    </div>

                                    <a href="{{ route('packages.show', $p->slug) }}" class="card-btn">
                                        View Details <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($packages->hasPages())
                    <div class="section-pagination">
                        {{ $packages->links('pagination::bootstrap-4') }}
                    </div>
                @endif

            @else
                <div class="empty-state">
                    <i class="fas fa-suitcase-rolling empty-state__icon"></i>
                    <h3 class="empty-state__title">No Packages Found</h3>
                    <p class="empty-state__text">We're working on exciting new safari packages. Check back soon!</p>
                    <a href="{{ url('/') }}" class="empty-state__btn">Back to Home</a>
                </div>
            @endif

        </div>
    </section>
</section>


{{-- ═══════════════════════════════════════════════════════
     CALL-TO-ACTION SECTION
══════════════════════════════════════════════════════ --}}
@php $ctaImg = asset('images/HERO.webp'); @endphp
<section class="cta-wrapper">
    <div class="cta-inner">
        <div class="cta-photo" style="background-image: url('{{ $ctaImg }}');">
            <div class="cta-photo__overlay"></div>
        </div>
        <div class="cta-content">
            <span class="cta-content__badge">Need Help?</span>
            <h2 class="cta-content__title">Can't Find the Perfect Package?</h2>
            <p class="cta-content__text">
                Our expert travel consultants are ready to help you find the ideal safari experience tailored to your preferences and budget.
            </p>
            <a href="{{ url('/contact') }}" class="cta-content__btn">
                <span>Contact Us</span>
                <i class="fas fa-envelope" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>

@endsection
