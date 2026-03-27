@extends('layouts.app')

<?php
/** @var \App\Models\Destination $destination */
/** @var \Illuminate\Database\Eloquent\Collection $relatedDestinations */
/** @var \Illuminate\Database\Eloquent\Collection $categories */
?>

@section('title', $destination->meta_title ?? $destination->name . ' - Tanzania Safari | BEST Safari Tanzania')

@section('meta')
    <meta name="description" content="{{ $destination->meta_description ?? Str::limit(strip_tags($destination->description ?? $destination->overview), 160) }}">
    <meta name="keywords" content="{{ $destination->meta_keywords ?? $destination->name . ', safari, Tanzania, travel' }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $destination->meta_title ?? $destination->name . ' | BEST Safari Tanzania' }}">
    <meta property="og:description" content="{{ $destination->meta_description ?? Str::limit(strip_tags($destination->description ?? $destination->overview), 160) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $destination->image ? asset('storage/' . $destination->image) : asset('images/bg_1.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="{{ $destination->canonical_url ?? url()->current() }}" />
    
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "TouristDestination",
        "name": "{{ $destination->name }}",
        "description": "{{ Str::limit(strip_tags($destination->description ?? $destination->overview), 300) }}",
        "url": "{{ url()->current() }}",
        "image": "{{ $destination->image ? asset('storage/' . $destination->image) : asset('images/bg_1.jpg') }}",
        @if($destination->location)
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "{{ $destination->location }}",
            "addressCountry": "TZ"
        },
        @endif
        "touristType": ["Nature tourism", "Wildlife tourism", "Safari"]
    }
    </script>
@endsection

@section('content')

{{-- ═══════════════════════════════════════════════════════
     HERO SECTION
══════════════════════════════════════════════════════ --}}
@php 
$destHeroImg = $destination->hero_image 
    ? asset('storage/' . $destination->hero_image) 
    : ($destination->image ? asset('storage/' . $destination->image) : asset('images/bg_1.jpg')); 
@endphp
<section class="page-hero-section" style="background-image: url('{{ $destHeroImg }}');" role="banner" aria-label="{{ $destination->name }} - Tanzania Safari Destination">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-3">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('destinations.index') }}" class="text-white">Destinations</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">{{ $destination->name }}</li>
                    </ol>
                </nav>
                <h1 class="page-hero-title">{{ $destination->name }}</h1>
                @if($destination->subtitle)
                    <p class="page-hero-subtitle">{{ $destination->subtitle }}</p>
                @endif
            </div>
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════
     MAIN CONTENT - Sidebar + Content Layout
═══════════════════════════════════════════════════════ --}}
<section class="dest-detail-section-wrapper">
    <section class="dest-detail-section">
        <div class="container">
            
            {{-- Quick Info Bar --}}
            <div class="dest-quick-info mt-4">
                @if($destination->location)
                <div class="dest-quick-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>{{ $destination->location }}</span>
                </div>
                @endif
                @if($destination->price_min)
                <div class="dest-quick-item">
                    <i class="fas fa-tag"></i>
                    <span>From ${{ number_format($destination->price_min) }}</span>
                </div>
                @endif
                @if($destination->best_time)
                <div class="dest-quick-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Best: {{ Str::limit($destination->best_time, 30) }}</span>
                </div>
                @endif
                <div class="dest-quick-item">
                    <i class="fas fa-clock"></i>
                    <span>Available Year-round</span>
                </div>
            </div>

            {{-- Two Column Layout --}}
            <div class="dest-detail-layout">
                
                {{-- Sidebar Navigation --}}
                <aside class="dest-sidebar" id="sidebar">
                    <div class="dest-sidebar-header">
                        <h4 class="text-white"><i class="fas fa-compass"></i> Navigation</h4>
                    </div>
                    <nav class="dest-sidebar-nav">
                        <a href="#summary" class="dest-sidebar-link active" data-target="summary">
                            <i class="fas fa-home"></i>
                            <span>Summary</span>
                        </a>
                        <a href="#overview" class="dest-sidebar-link" data-target="overview">
                            <i class="fas fa-info-circle"></i>
                            <span>Overview</span>
                        </a>
                        <a href="#things" class="dest-sidebar-link" data-target="things">
                            <i class="fas fa-hiking"></i>
                            <span>Things To Do</span>
                        </a>
                        <a href="#get-there" class="dest-sidebar-link" data-target="get-there">
                            <i class="fas fa-route"></i>
                            <span>How To Get There</span>
                        </a>
                        <a href="#stay" class="dest-sidebar-link" data-target="stay">
                            <i class="fas fa-bed"></i>
                            <span>Where To Stay</span>
                        </a>
                        <a href="#best-time" class="dest-sidebar-link" data-target="best-time">
                            <i class="fas fa-sun"></i>
                            <span>Best Time to Visit</span>
                        </a>
                    </nav>
                    
                    {{-- Sidebar CTA --}}
                    <div class="dest-sidebar-cta">
                        <h5>Ready to Visit?</h5>
                        <p>Contact us for a customized safari experience to {{ $destination->name }}.</p>
                        <a href="{{ url('/contact') }}" class="dest-sidebar-cta-btn">
                            <i class="fas fa-paper-plane"></i> Get a Quote
                        </a>
                        <a href="{{ url('/booking') }}" class="dest-sidebar-cta-btn dest-sidebar-cta-btn--secondary">
                            <i class="fas fa-calendar-check"></i> Book Now
                        </a>
                    </div>
                </aside>

                {{-- Main Content --}}
                <div class="dest-content">

                    {{-- Summary Section --}}
                    <div class="dest-content-panel active" id="summary">
                        <div class="dest-panel-header">
                            <h2><i class="fas fa-home"></i> {{ $destination->name }}</h2>
                        </div>
                        <div class="dest-panel-body">
                            @if($destination->subtitle)
                            <p class="dest-lead">{{ $destination->subtitle }}</p>
                            @elseif($destination->excerpt)
                            <p class="dest-lead">{{ $destination->excerpt }}</p>
                            @endif
                            
                            {{-- Main Image --}}
                            <div class="dest-main-image">
                                <img src="{{ $destination->image ? asset('storage/' . $destination->image) : asset('images/bg_1.jpg') }}" 
                                     alt="{{ $destination->name }}"
                                     loading="lazy">
                            </div>
                            
                            {{-- Quick Features --}}
                            <div class="dest-quick-features">
                                @if($destination->price_min || $destination->price_max)
                                <div class="dest-feature-item">
                                    <div class="dest-feature-icon">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                    <div class="dest-feature-text">
                                        <span class="dest-feature-label">Price</span>
                                        <span class="dest-feature-value">{{ $destination->price_range ?? 'Contact for quote' }}</span>
                                    </div>
                                </div>
                                @endif
                                @if($destination->camping_available)
                                <div class="dest-feature-item">
                                    <div class="dest-feature-icon">
                                        <i class="fas fa-campground"></i>
                                    </div>
                                    <div class="dest-feature-text">
                                        <span class="dest-feature-label">Camping</span>
                                        <span class="dest-feature-value">Available</span>
                                    </div>
                                </div>
                                @endif
                                @if($destination->lodges_available)
                                <div class="dest-feature-item">
                                    <div class="dest-feature-icon">
                                        <i class="fas fa-hotel"></i>
                                    </div>
                                    <div class="dest-feature-text">
                                        <span class="dest-feature-label">Lodges</span>
                                        <span class="dest-feature-value">Available</span>
                                    </div>
                                </div>
                                @endif
                            </div>
                            
                            <div class="dest-action-buttons">
                                <a href="{{ url('/contact') }}" class="dest-btn-primary">
                                    <i class="fas fa-paper-plane"></i> Ask for a Quote
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Overview Section --}}
                    <div class="dest-content-panel" id="overview">
                        <div class="dest-panel-header">
                            <h2><i class="fas fa-info-circle"></i> Overview</h2>
                        </div>
                        <div class="dest-panel-body">
                            @if($destination->overview_intro)
                            <p class="dest-lead">{!! $destination->overview_intro !!}</p>
                            @endif
                            
                            @if($destination->overview)
                                {!! $destination->overview !!}
                            @elseif($destination->description)
                                {!! $destination->description !!}
                            @else
                                <p>Discover the wonders of {{ $destination->name }} and experience an unforgettable safari adventure in Tanzania.</p>
                            @endif
                            
                            @if($destination->overview_image)
                            <div class="dest-secondary-image">
                                <img src="{{ asset('storage/' . $destination->overview_image) }}" 
                                     alt="{{ $destination->name }} - Overview">
                            </div>
                            @endif
                            
                            <div class="dest-action-buttons">
                                <a href="{{ url('/contact') }}" class="dest-btn-primary">
                                    <i class="fas fa-paper-plane"></i> Plan Your Trip
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Things To Do Section --}}
                    <div class="dest-content-panel" id="things">
                        <div class="dest-panel-header">
                            <h2><i class="fas fa-hiking"></i> Things To Do</h2>
                        </div>
                        <div class="dest-panel-body">
                            @if($destination->things_intro)
                            <p class="dest-lead">{!! $destination->things_intro !!}</p>
                            @endif
                            
                            @if($destination->hasStructuredActivities())
                            <div class="dest-activities-list">
                                @foreach($destination->activities_list as $activity)
                                @if(!empty($activity['title']) || !empty($activity['description']))
                                <div class="dest-activity-item">
                                    <div class="dest-activity-icon">
                                        <i class="{{ $activity['icon'] ?? 'fas fa-check-circle' }}"></i>
                                    </div>
                                    <div class="dest-activity-content">
                                        <h4>{{ $activity['title'] ?? '' }}</h4>
                                        <p>{{ $activity['description'] ?? '' }}</p>
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </div>
                            @elseif($destination->things)
                            <div class="dest-activities-list dest-activities-list--simple">
                                {!! $destination->things !!}
                            </div>
                            @else
                            <p>Experience the best activities {{ $destination->name }} has to offer. Contact us for detailed information.</p>
                            @endif
                            
                            <div class="dest-action-buttons">
                                <a href="{{ url('/contact') }}" class="dest-btn-primary">
                                    <i class="fas fa-paper-plane"></i> Book Activities
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- How To Get There Section --}}
                    <div class="dest-content-panel" id="get-there">
                        <div class="dest-panel-header">
                            <h2><i class="fas fa-route"></i> How To Get There</h2>
                        </div>
                        <div class="dest-panel-body">
                            @if($destination->get_there_intro)
                            <p class="dest-lead">{!! $destination->get_there_intro !!}</p>
                            @endif
                            
                            @if($destination->hasStructuredTransportation())
                            <div class="dest-transport-list">
                                @foreach($destination->transportation_options as $option)
                                @if(!empty($option['title']) || !empty($option['description']))
                                <div class="dest-transport-item">
                                    <div class="dest-transport-icon">
                                        <i class="{{ $option['icon'] ?? 'fas fa-car' }}"></i>
                                    </div>
                                    <div class="dest-transport-content">
                                        <h4>{{ $option['title'] ?? '' }}</h4>
                                        <p>{{ $option['description'] ?? '' }}</p>
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </div>
                            @elseif($destination->get_there)
                            <div class="dest-transport-list dest-transport-list--simple">
                                {!! $destination->get_there !!}
                            </div>
                            @else
                            <p>For detailed directions to {{ $destination->name }}, please contact us.</p>
                            @endif
                            
                            @if($destination->map_coordinates)
                            <div class="dest-map-container">
                                <div id="map" style="height: 400px;"></div>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- Where To Stay Section --}}
                    <div class="dest-content-panel" id="stay">
                        <div class="dest-panel-header">
                            <h2><i class="fas fa-bed"></i> Where To Stay</h2>
                        </div>
                        <div class="dest-panel-body">
                            @if($destination->stay_intro)
                            <p class="dest-lead">{!! $destination->stay_intro !!}</p>
                            @endif
                            
                            @if($destination->hasStructuredAccommodations())
                            <div class="dest-accommodation-list">
                                @foreach($destination->accommodations as $acc)
                                @if(!empty($acc['title']) || !empty($acc['description']))
                                <div class="dest-accommodation-item">
                                    <div class="dest-accommodation-icon">
                                        <i class="{{ $acc['icon'] ?? 'fas fa-hotel' }}"></i>
                                    </div>
                                    <div class="dest-accommodation-content">
                                        <h4>{{ $acc['title'] ?? '' }}</h4>
                                        <p>{{ $acc['description'] ?? '' }}</p>
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </div>
                            @elseif($destination->stay)
                            <div class="dest-accommodation-list dest-accommodation-list--simple">
                                {!! $destination->stay !!}
                            </div>
                            @else
                            <p>Contact us for accommodation recommendations at {{ $destination->name }}.</p>
                            @endif
                            
                            <div class="dest-action-buttons">
                                <a href="{{ url('/contact') }}" class="dest-btn-primary">
                                    <i class="fas fa-hotel"></i> Book Accommodation
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Best Time to Visit Section --}}
                    <div class="dest-content-panel" id="best-time">
                        <div class="dest-panel-header">
                            <h2><i class="fas fa-sun"></i> Best Time to Visit</h2>
                        </div>
                        <div class="dest-panel-body">
                            @if($destination->best_time_intro)
                            <p class="dest-lead">{!! $destination->best_time_intro !!}</p>
                            @endif
                            
                            @if($destination->hasSeasonalInfo())
                            <div class="dest-seasons-grid">
                                @foreach($destination->seasonal_info as $season)
                                @if(!empty($season['season']) || !empty($season['description']))
                                <div class="dest-season-card">
                                    <div class="dest-season-icon" style="color: #ffffff;">
                                        <i class="{{ $season['icon'] ?? 'fas fa-cloud-sun' }}"></i>
                                    </div>
                                    <h4>{{ $season['season'] ?? '' }}</h4>
                                    @if($season['months'] ?? '')
                                    <span class="dest-season-months">{{ $season['months'] }}</span>
                                    @endif
                                    <p>{{ $season['description'] ?? '' }}</p>
                                </div>
                                @endif
                                @endforeach
                            </div>
                            @elseif($destination->best_time)
                            <div class="dest-best-time-content">
                                {!! $destination->best_time !!}
                            </div>
                            @else
                            <p>Contact us for the best time to visit {{ $destination->name }}.</p>
                            @endif
                            
                            <div class="dest-action-buttons">
                                <a href="{{ url('/contact') }}" class="dest-btn-primary">
                                    <i class="fas fa-calendar-check"></i> Plan Your Visit
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</section>


{{-- ═══════════════════════════════════════════════════════
     RELATED DESTINATIONS
═══════════════════════════════════════════════════════ --}}
@if($relatedDestinations && $relatedDestinations->count() > 0)
<section class="dest-related-section">
    <div class="container">
        <div class="dest-related-header">
            <h2>Related Destinations</h2>
            <p>Explore more amazing places in Tanzania</p>
        </div>
        <div class="row dest-cards-row">
            @foreach($relatedDestinations->take(3) as $related)
            <div class="col-lg-4 col-md-6 dest-col">
                <article class="dest-card">
                    @php $relDestImg = $related->image ? asset('storage/' . $related->image) : asset('images/bg_1.jpg'); @endphp
                    <a href="{{ route('destinations.show', $related->slug) }}"
                       class="dest-card__image"
                       style="background-image: url('{{ $relDestImg }}');">
                        <span class="dest-card__badge">
                            {{ $related->category->name ?? 'Destination' }}
                        </span>
                    </a>
                    <div class="dest-card__body">
                        <h3 class="dest-card__title">
                            <a href="{{ route('destinations.show', $related->slug) }}">{{ $related->name }}</a>
                        </h3>
                        <p class="dest-card__location">
                            <i class="fas fa-map-marker-alt"></i>
                            {{ $related->location ?? 'Tanzania' }}
                        </p>
                        <p class="dest-card__excerpt">
                            {{ Str::limit($related->excerpt ?? $related->overview ?? 'Discover this amazing destination', 100) }}
                        </p>
                        <a href="{{ route('destinations.show', $related->slug) }}" class="dest-card__btn">
                            Explore <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Leaflet Map CSS & JS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

@endsection


@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sidebar Navigation
    const sidebarLinks = document.querySelectorAll('.dest-sidebar-link');
    const contentPanels = document.querySelectorAll('.dest-content-panel');

    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('data-target');
            const targetPanel = document.getElementById(targetId);
            
            if (!targetPanel) return;

            // Update active states
            sidebarLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
            
            contentPanels.forEach(panel => {
                panel.classList.remove('active');
                panel.style.display = 'none';
            });
            
            targetPanel.classList.add('active');
            targetPanel.style.display = 'block';
            
            // Smooth scroll to top of content
            document.querySelector('.dest-content').scrollTop = 0;
            
            // Update URL hash without jumping
            history.pushState(null, '', '#' + targetId);
        });
    });

    // Show first panel by default
    contentPanels.forEach((panel, index) => {
        if (index === 0) {
            panel.classList.add('active');
            panel.style.display = 'block';
        } else {
            panel.style.display = 'none';
        }
    });

    // Handle hash on page load
    if (window.location.hash) {
        const hash = window.location.hash.substring(1);
        const targetLink = document.querySelector(`.dest-sidebar-link[data-target="${hash}"]`);
        if (targetLink) {
            targetLink.click();
        }
    }

    // Initialize map if coordinates exist
    @if($destination->map_coordinates)
    const coords = '{{ $destination->map_coordinates }}'.split(',');
    if (coords.length === 2) {
        const lat = parseFloat(coords[0].trim());
        const lng = parseFloat(coords[1].trim());
        if (!isNaN(lat) && !isNaN(lng)) {
            setTimeout(function() {
                const map = L.map('map').setView([lat, lng], {{ $destination->map_zoom ?? 10 }});
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);
                L.marker([lat, lng]).addTo(map)
                    .bindPopup('<strong>{{ $destination->name }}</strong>')
                    .openPopup();
            }, 500);
        }
    }
    @endif
});
</script>
@endsection


<style>
/* ============================================================
   DESTINATION DETAIL SECTION
   ============================================================ */
.dest-detail-section-wrapper {
    background : #f0f0ee;
    padding    : 30px 20px;
}

.dest-detail-section {
    background    : #ffffff;
    border-radius : 16px;
    box-shadow    : 0 2px 24px rgba(0, 0, 0, 0.06);
    overflow      : hidden;
}

.dest-detail-section .container {
    max-width     : 1240px;
    margin        : 0 auto;
    padding-left  : 60px;
    padding-right : 60px;
}

/* Quick Info Bar */
.dest-quick-info {
    display         : flex;
    flex-wrap       : wrap;
    gap             : 20px;
    padding         : 20px 0;
    margin-bottom   : 30px;
    border-bottom   : 1px solid #eee;
}

.dest-quick-item {
    display     : flex;
    align-items : center;
    gap         : 8px;
    color       : #666;
    font-size   : 0.9rem;
}

.dest-quick-item i {
    color        : #63AB45;
    font-size    : 1rem;
}

/* Two Column Layout */
.dest-detail-layout {
    display       : flex;
    gap           : 40px;
    padding-bottom: 60px;
}

/* Sidebar */
.dest-sidebar {
    flex            : 0 0 280px;
    position        : sticky;
    top             : 20px;
    height          : fit-content;
    background      : #f8faf8;
    border-radius   : 12px;
    border          : 1px solid #e8e8e8;
    overflow        : hidden;
}

.dest-sidebar-header {
    padding : 18px 20px;
    background: #023440;
    color   : #fff;
}

.dest-sidebar-header h4 {
    margin      : 0;
    font-size   : 1rem;
    font-weight : 700;
    display     : flex;
    align-items : center;
    gap         : 8px;
}

.dest-sidebar-nav {
    padding : 10px;
}

.dest-sidebar-link {
    display         : flex;
    align-items     : center;
    gap             : 12px;
    padding         : 12px 16px;
    color           : #444;
    text-decoration : none;
    border-radius   : 8px;
    transition      : all 0.25s ease;
    font-size       : 0.9rem;
    font-weight     : 500;
}

.dest-sidebar-link i {
    color      : #63AB45;
    font-size  : 1rem;
    width      : 20px;
    text-align : center;
}

.dest-sidebar-link:hover {
    background   : #f0faf0;
    color        : #63AB45;
}

.dest-sidebar-link.active {
    background   : #63AB45;
    color        : #ffffff;
}

.dest-sidebar-link.active i {
    color : #ffffff;
}

/* Sidebar CTA */
.dest-sidebar-cta {
    padding    : 20px;
    background : #f0f4f0;
    border-top : 1px solid #e8e8e8;
}

.dest-sidebar-cta h5 {
    font-size    : 1rem;
    font-weight  : 700;
    margin       : 0 0 8px;
    color        : #1C231F;
}

.dest-sidebar-cta p {
    font-size  : 0.85rem;
    color      : #666;
    margin     : 0 0 16px;
    line-height: 1.5;
}

.dest-sidebar-cta-btn {
    display         : flex;
    align-items     : center;
    justify-content : center;
    gap             : 8px;
    width           : 100%;
    padding         : 12px;
    background      : #63AB45;
    color           : #ffffff;
    border-radius   : 8px;
    text-decoration : none;
    font-weight     : 600;
    font-size       : 0.9rem;
    transition      : all 0.25s ease;
    margin-bottom   : 10px;
}

.dest-sidebar-cta-btn:hover {
    background  : #4a8a35;
    color       : #ffffff;
    transform   : translateY(-2px);
}

.dest-sidebar-cta-btn--secondary {
    background   : #ffffff;
    color        : #63AB45;
    border       : 2px solid #63AB45;
}

.dest-sidebar-cta-btn--secondary:hover {
    background : #f0faf0;
    color      : #4a8a35;
    border-color: #4a8a35;
}

/* Main Content */
.dest-content {
    flex        : 1;
    min-width   : 0;
}

.dest-content-panel {
    display : none;
}

.dest-content-panel.active {
    display : block;
}

.dest-panel-header {
    padding-bottom : 20px;
    margin-bottom  : 24px;
    border-bottom  : 2px solid #f0f0ee;
}

.dest-panel-header h2 {
    font-size     : 1.6rem;
    font-weight   : 800;
    color         : #1C231F;
    margin        : 0;
    display       : flex;
    align-items   : center;
    gap           : 12px;
}

.dest-panel-header h2 i {
    color : #63AB45;
}

.dest-panel-body {
    color       : #444;
    line-height : 1.7;
}

.dest-panel-body h2,
.dest-panel-body h3,
.dest-panel-body h4 {
    color         : #1C231F;
    margin-top    : 24px;
    margin-bottom : 12px;
}

.dest-panel-body p {
    margin-bottom : 16px;
}

.dest-lead {
    font-size   : 1.1rem;
    color       : #333;
    font-weight : 500;
    line-height : 1.7;
}

/* Images */
.dest-main-image {
    margin          : 24px 0;
    border-radius   : 12px;
    overflow        : hidden;
    box-shadow      : 0 4px 20px rgba(0, 0, 0, 0.1);
}

.dest-main-image img {
    width        : 100%;
    height       : auto;
    display      : block;
}

.dest-secondary-image {
    margin        : 24px 0;
    border-radius : 12px;
    overflow      : hidden;
}

.dest-secondary-image img {
    width        : 100%;
    border-radius: 12px;
}

/* Quick Features */
.dest-quick-features {
    display               : grid;
    grid-template-columns : repeat(auto-fit, minmax(200px, 1fr));
    gap                   : 16px;
    margin                : 24px 0;
}

.dest-feature-item {
    display     : flex;
    align-items : center;
    gap         : 14px;
    padding     : 16px;
    background  : #f8faf8;
    border-radius: 10px;
    border      : 1px solid #e8e8e8;
}

.dest-feature-icon {
    width           : 44px;
    height          : 44px;
    background      : #63AB45;
    border-radius   : 50%;
    display         : flex;
    align-items     : center;
    justify-content : center;
    flex-shrink     : 0;
}

.dest-feature-icon i {
    color     : #ffffff;
    font-size : 1.1rem;
}

.dest-feature-text {
    display       : flex;
    flex-direction: column;
}

.dest-feature-label {
    font-size  : 0.8rem;
    color      : #888;
    font-weight: 500;
}

.dest-feature-value {
    font-size  : 0.95rem;
    font-weight: 700;
    color      : #1C231F;
}

/* Action Buttons */
.dest-action-buttons {
    margin-top : 32px;
    padding-top: 24px;
    border-top : 1px solid #eee;
}

.dest-btn-primary {
    display         : inline-flex;
    align-items     : center;
    gap             : 10px;
    padding         : 14px 28px;
    background      : #63AB45;
    color           : #ffffff;
    border-radius   : 30px;
    text-decoration : none;
    font-weight     : 700;
    font-size       : 0.95rem;
    transition      : all 0.25s ease;
}

.dest-btn-primary:hover {
    background  : #4a8a35;
    color       : #ffffff;
    transform   : translateY(-2px);
    box-shadow  : 0 6px 20px rgba(99, 171, 69, 0.35);
}

/* Activities List */
.dest-activities-list {
    display               : grid;
    grid-template-columns : repeat(auto-fit, minmax(280px, 1fr));
    gap                   : 20px;
    margin                : 20px 0;
}

.dest-activity-item {
    display     : flex;
    gap         : 16px;
    padding     : 20px;
    background  : #f8faf8;
    border-radius: 12px;
    border      : 1px solid #e8e8e8;
    transition  : all 0.25s ease;
}

.dest-activity-item:hover {
    border-color: #63AB45;
    box-shadow  : 0 4px 15px rgba(99, 171, 69, 0.1);
}

.dest-activity-icon {
    width           : 48px;
    height          : 48px;
    background      : linear-gradient(135deg, #63AB45 0%, #4a8a35 100%);
    border-radius   : 12px;
    display         : flex;
    align-items     : center;
    justify-content : center;
    flex-shrink     : 0;
}

.dest-activity-icon i {
    color     : #ffffff;
    font-size : 1.2rem;
}

.dest-activity-content h4 {
    font-size     : 1rem;
    font-weight   : 700;
    color         : #1C231F;
    margin        : 0 0 6px;
}

.dest-activity-content p {
    font-size  : 0.9rem;
    color      : #666;
    margin     : 0;
    line-height: 1.5;
}

/* Transport List */
.dest-transport-list {
    display               : grid;
    grid-template-columns : repeat(auto-fit, minmax(280px, 1fr));
    gap                   : 20px;
    margin                : 20px 0;
}

.dest-transport-item {
    display     : flex;
    gap         : 16px;
    padding     : 20px;
    background  : #f8faf8;
    border-radius: 12px;
    border      : 1px solid #e8e8e8;
}

.dest-transport-icon {
    width           : 48px;
    height          : 48px;
    background      : linear-gradient(135deg, #023440 0%, #034a5c 100%);
    border-radius   : 12px;
    display         : flex;
    align-items     : center;
    justify-content : center;
    flex-shrink     : 0;
}

.dest-transport-icon i {
    color     : #ffffff;
    font-size : 1.2rem;
}

.dest-transport-content h4 {
    font-size     : 1rem;
    font-weight   : 700;
    color         : #1C231F;
    margin        : 0 0 6px;
}

.dest-transport-content p {
    font-size  : 0.9rem;
    color      : #666;
    margin     : 0;
    line-height: 1.5;
}

/* Accommodation List */
.dest-accommodation-list {
    display               : grid;
    grid-template-columns : repeat(auto-fit, minmax(280px, 1fr));
    gap                   : 20px;
    margin                : 20px 0;
}

.dest-accommodation-item {
    display     : flex;
    gap         : 16px;
    padding     : 20px;
    background  : #f8faf8;
    border-radius: 12px;
    border      : 1px solid #e8e8e8;
}

.dest-accommodation-icon {
    width           : 48px;
    height          : 48px;
    background      : linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    border-radius   : 12px;
    display         : flex;
    align-items     : center;
    justify-content : center;
    flex-shrink     : 0;
}

.dest-accommodation-icon i {
    color     : #ffffff;
    font-size : 1.2rem;
}

.dest-accommodation-content h4 {
    font-size     : 1rem;
    font-weight   : 700;
    color         : #1C231F;
    margin        : 0 0 6px;
}

.dest-accommodation-content p {
    font-size  : 0.9rem;
    color      : #666;
    margin     : 0;
    line-height: 1.5;
}

/* Seasons Grid */
.dest-seasons-grid {
    display               : grid;
    grid-template-columns : repeat(auto-fit, minmax(220px, 1fr));
    gap                   : 20px;
    margin                : 20px 0;
}

.dest-season-card {
    text-align: center;
    padding   : 24px 20px;
    background : #f8faf8;
    border-radius: 12px;
    border      : 1px solid #e8e8e8;
}

.dest-season-icon {
    width           : 56px;
    height          : 56px;
    background      : linear-gradient(135deg, #63AB45 0%, #4a8a35 100%);
    border-radius   : 50%;
    display         : flex;
    align-items     : center;
    justify-content : center;
    margin          : 0 auto 16px;
}

.dest-season-icon i {
    color     : #ffffff;
    font-size : 1.4rem;
}

.dest-season-card h4 {
    font-size     : 1.1rem;
    font-weight   : 700;
    color         : #1C231F;
    margin        : 0 0 8px;
}

.dest-season-months {
    display       : inline-block;
    background    : #e8f5e9;
    color         : #2e7d32;
    padding       : 4px 12px;
    border-radius : 20px;
    font-size     : 0.8rem;
    font-weight   : 600;
    margin-bottom : 12px;
}

.dest-season-card p {
    font-size  : 0.9rem;
    color      : #666;
    margin     : 0;
    line-height: 1.5;
}

/* Map Container */
.dest-map-container {
    margin        : 24px 0;
    border-radius: 12px;
    overflow      : hidden;
    box-shadow   : 0 4px 20px rgba(0, 0, 0, 0.1);
}

/* Related Section */
.dest-related-section {
    margin-top : 30px;
    background : #f0f0ee;
    padding    : 40px 20px;
}

.dest-related-section .container {
    max-width     : 1240px;
    margin        : 0 auto;
    padding-left  : 60px;
    padding-right : 60px;
}

.dest-related-header {
    text-align : center;
    margin-bottom : 32px;
}

.dest-related-header h2 {
    font-size     : 1.8rem;
    font-weight   : 800;
    color         : #1C231F;
    margin        : 0 0 8px;
}

.dest-related-header p {
    font-size  : 1rem;
    color      : #666;
    margin     : 0;
}

/* ============================================================
   RESPONSIVE
   ============================================================ */

/* Desktop - 1200px+ */
@media (min-width: 1200px) {
    .dest-detail-section .container {
        max-width: 1140px;
    }
}

/* Tablet Landscape - 992px - 1199px */
@media (max-width: 1199px) {
    .dest-detail-section .container {
        max-width     : 960px;
        padding-left  : 30px;
        padding-right : 30px;
    }
    
    .dest-detail-layout {
        gap: 30px;
    }
    
    .dest-sidebar {
        flex: 0 0 240px;
    }
}

/* Tablet Portrait - 768px - 991px */
@media (max-width: 991px) {
    .dest-detail-section .container {
        max-width     : 720px;
        padding-left  : 24px;
        padding-right : 24px;
    }
    
    .dest-detail-layout {
        flex-direction: column;
    }
    
    .dest-sidebar {
        flex      : none;
        width     : 100%;
        position  : static;
    }
    
    .dest-sidebar-nav {
        display        : flex;
        flex-wrap     : wrap;
        gap           : 8px;
    }
    
    .dest-sidebar-link {
        flex        : 1 1 auto;
        justify-content: center;
        padding     : 10px 12px;
    }
    
    .dest-sidebar-link span {
        display: none;
    }
    
    .dest-sidebar-link i {
        font-size: 1.2rem;
    }
    
    .dest-sidebar-cta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }
    
    .dest-sidebar-cta h5,
    .dest-sidebar-cta p {
        flex: 1 1 100%;
    }
    
    .dest-sidebar-cta-btn {
        flex: 1;
        margin-bottom: 0;
    }
    
    .dest-quick-info {
        gap: 12px;
    }
    
    .dest-quick-item {
        font-size: 0.85rem;
    }
}

/* Mobile - 576px - 767px */
@media (max-width: 767px) {
    .dest-detail-section-wrapper {
        padding : 20px 16px;
    }
    
    .dest-detail-section .container {
        padding-left  : 20px;
        padding-right : 20px;
    }
    
    .dest-detail-section {
        border-radius: 12px;
    }
    
    .dest-quick-info {
        justify-content: center;
    }
    
    .dest-panel-header h2 {
        font-size: 1.3rem;
    }
    
    .dest-quick-features {
        grid-template-columns: 1fr;
    }
    
    .dest-activities-list,
    .dest-transport-list,
    .dest-accommodation-list {
        grid-template-columns: 1fr;
    }
    
    .dest-seasons-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .dest-action-buttons {
        text-align: center;
    }
    
    .dest-btn-primary {
        width: 100%;
        justify-content: center;
    }
    
    .dest-related-section {
        padding: 30px 16px;
    }
    
    .dest-related-section .container {
        padding-left : 20px;
        padding-right: 20px;
    }
    
    .dest-related-header h2 {
        font-size: 1.5rem;
    }
}

/* Small Mobile - ≤575px */
@media (max-width: 575px) {
    .dest-detail-section-wrapper {
        padding : 16px 12px;
    }
    
    .dest-detail-section .container {
        padding-left  : 16px;
        padding-right : 16px;
    }
    
    .dest-seasons-grid {
        grid-template-columns: 1fr;
    }
    
    .dest-sidebar-link {
        flex: 0 0 auto;
        width: 44px;
        height: 44px;
        padding: 0;
    }
    
    .dest-sidebar-cta-btn {
        font-size: 0.85rem;
        padding: 10px;
    }
    
    .dest-sidebar-cta-btn i {
        display: none;
    }
}

/* Extra Small - ≤375px */
@media (max-width: 375px) {
    .dest-sidebar-header h4 span {
        display: none;
    }
    
    .dest-sidebar-header h4 i {
        margin: 0 auto;
    }
}
</style>
