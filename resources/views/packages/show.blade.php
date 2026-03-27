@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/hiking.css') }}">
@endsection

@section('title', $package->meta_title ?? $package->title . ' - BEST Safari Tanzania')
@section('meta_description', $package->meta_description ?? Str::limit(strip_tags($package->description ?? ''), 160))
@section('meta_keywords', $package->meta_keywords ?? 'safari, tanzania, ' . $package->title)

@php
$galleryImages = $package->getGalleryArray() ?? [];
@endphp

@section('content')
<div class="package-show">
    {{-- Hero Section --}}
    @php
    $bannerImage = $package->image 
        ? (str_starts_with($package->image, 'http') ? $package->image : asset('storage/' . $package->image))
        : asset('images/Migration.jpeg');
    @endphp
    <section class="page-hero-section" style="background-image: url('{{ $bannerImage }}');" role="banner" aria-label="{{ $package->title }} - Safari Package Banner">
        <div class="page-hero-overlay"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-3">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ url('/packages') }}" class="text-white">Safari Packages</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">{{ Str::limit($package->title, 30) }}</li>
                        </ol>
                    </nav>
                    <h1 class="page-hero-title">{{ $package->title }}</h1>
                    @if($package->duration)
                        <p class="page-hero-subtitle"><i class="far fa-clock me-2"></i>{{ $package->duration }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Package Details Section --}}
    <section class="ftco-section">
        <div class="package-container">
            {{-- Tab Navigation --}}
            <ul class="tabs" role="tablist">
                <li><a href="#overview" class="active" data-tab="overview" role="tab" aria-selected="true"><i class="fas fa-info-circle"></i> Overview</a></li>
                <li><a href="#itinerary" data-tab="itinerary" role="tab"><i class="fas fa-route"></i> Trip Itinerary</a></li>
                <li><a href="#inclusions" data-tab="inclusions" role="tab"><i class="fas fa-check-circle"></i> Inclusions</a></li>
                <li><a href="#activities" data-tab="activities" role="tab"><i class="fas fa-hiking"></i> Activities</a></li>
                <li><a href="#accommodation" data-tab="accommodation" role="tab"><i class="fas fa-hotel"></i> Accommodation</a></li>
                <li><a href="#extensions" data-tab="extensions" role="tab"><i class="fas fa-plus-circle"></i> Extensions</a></li>
                <li><a href="#wildlife" data-tab="wildlife" role="tab"><i class="fas fa-paw"></i> Wildlife</a></li>
            </ul>

            <div class="tour-details">
                {{-- Main Content Area --}}
                <div class="tour-info">
                    {{-- Overview Tab --}}
                    <div id="overview" class="content-section active">
                        @php
                        $featuredImage = $package->image 
                            ? (str_starts_with($package->image, 'http') ? $package->image : asset('storage/' . $package->image))
                            : asset('images/Migration.jpeg');
                        @endphp
                        @if($package->image)
                            <div class="mb-4">
                                <img src="{{ $featuredImage }}" 
                                     alt="{{ $package->title }}" 
                                     class="img-fluid rounded w-100" 
                                     style="max-height: 500px; object-fit: cover;"
                                     loading="eager">
                            </div>
                        @endif

                        {{-- Package Info Box --}}
                        <div class="package-info-box mb-4">
                            <div class="row align-items-start">
                                <div class="col-lg-8">
                                    @if($package->duration)
                                        <span class="badge bg-success mb-2"><i class="far fa-clock me-1"></i> {{ $package->duration }}</span>
                                    @endif
                                    <h2 class="package-title mb-2">{{ $package->title }}</h2>
                                    <p class="star mb-0">
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <span class="text-success ms-2 fw-bold">5/5 (Guest Reviews)</span>
                                    </p>
                                </div>
                                <div class="col-lg-4">
                                    @if($package->price)
                                        <div class="price-box">
                                            <span>From</span>
                                            <span>${{ number_format($package->price, 2) }}</span>
                                            <span>/person</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Safari Description --}}
                        <div class="section-block">
                            <h4 class="section-title"><i class="fas fa-align-left me-2"></i>Safari Description</h4>
                            <div class="description-content">
                                {!! $package->description ? str_replace(['<img', '<IMG'], ['<img class="img-fluid rounded mb-3" style="max-width: 100%;"', '<img class="img-fluid rounded mb-3" style="max-width: 100%;"'], $package->description) : '<p>Experience an amazing safari adventure with this package.</p>' !!}
                            </div>
                        </div>

                        {{-- What to Expect --}}
                        @php
                            $whatToExpect = $package->what_to_expect ?? [];
                        @endphp
                        @if(!empty($whatToExpect) && is_array($whatToExpect) && count($whatToExpect) > 0)
                        <div class="section-block">
                            <h4 class="section-title"><i class="fas fa-bullseye me-2"></i>What to Expect</h4>
                            <ul class="trip-list highlight-list">
                                @foreach($whatToExpect as $expect)
                                <li><i class="fas fa-check-circle text-success"></i> {{ $expect }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        {{-- Why Choose This Safari --}}
                        @php
                            $whyChoose = $package->why_choose_this_safari ?? [];
                        @endphp
                        @if(!empty($whyChoose) && is_array($whyChoose) && count($whyChoose) > 0)
                        <div class="section-block">
                            <h4 class="section-title"><i class="fas fa-award me-2"></i>Why Choose This Safari?</h4>
                            <ul class="trip-list highlight-list">
                                @foreach($whyChoose as $reason)
                                <li><i class="fas fa-star text-warning"></i> {{ $reason }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>

                    {{-- Itinerary Tab --}}
                    <div id="itinerary" class="content-section">
                        <div class="trip-header-container">
                            <div class="trip-header">
                                <h3 class="itinerary-title">Trip Itinerary</h3>
                            </div>
                        </div>
                        
                        @php
                            $dayByDay = $package->day_by_day_itinerary ?? [];
                        @endphp
                        
                        @if(is_array($dayByDay) && count($dayByDay) > 0)
                            <div class="itinerary-timeline">
                                @foreach($dayByDay as $index => $day)
                                <div class="timeline-item">
                                    <div class="timeline-header" onclick="toggleDay({{ $index + 1 }})">
                                        <div class="timeline-day">Day {{ $index + 1 }}</div>
                                        <div class="timeline-title">{{ $day['title'] ?? 'Day ' . ($index + 1) }}</div>
                                        <div class="timeline-toggle">
                                            <i class="fas fa-chevron-down"></i>
                                        </div>
                                    </div>
                                    <div class="timeline-content" id="day{{ $index + 1 }}">
                                        @if(!empty($day['location']))
                                        <p class="day-location">
                                            <i class="fas fa-map-marker-alt me-2"></i>
                                            <strong>Location:</strong> {{ $day['location'] }}
                                        </p>
                                        @endif
                                        
                                        @if(!empty($day['description']))
                                        <p>{!! nl2br(e($day['description'])) !!}</p>
                                        @endif
                                        
                                        @if(!empty($day['wildlife_highlights']))
                                        <div class="timeline-wildlife mt-3">
                                            <h6 class="mb-2"><i class="fas fa-paw me-1"></i> Wildlife Highlights</h6>
                                            <div class="wildlife-tags">
                                                @foreach($day['wildlife_highlights'] as $highlight)
                                                    <span class="badge me-1 mb-1" style="background: #63ab45; color: #fff;">{{ $highlight }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif
                                        
                                        @if(!empty($day['accommodation']) || !empty($day['meal']))
                                        <div class="timeline-details mt-3">
                                            @if(!empty($day['accommodation']))
                                            <div class="detail-item mb-2">
                                                <i class="fas fa-hotel me-2"></i>
                                                <strong>Accommodation:</strong> {{ $day['accommodation'] }}
                                            </div>
                                            @endif
                                            
                                            @if(!empty($day['meal']))
                                            <div class="detail-item mb-2">
                                                <i class="fas fa-utensils me-2"></i>
                                                <strong>Meals:</strong> {{ $day['meal'] }}
                                            </div>
                                            @endif
                                        </div>
                                        @endif
                                        
                                        @if(!empty($day['image']) && (isset($day['show_image']) && $day['show_image']))
                                        <div class="timeline-image mt-3">
                                            <img src="{{ asset($day['image']) }}" alt="{{ $day['title'] ?? 'Day ' . ($index + 1) }}" class="img-fluid rounded" style="max-width: 100%; height: auto; max-height: 400px;">
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-info">Detailed itinerary coming soon. Contact us for day-by-day breakdown.</div>
                        @endif
                    </div>

                    {{-- Inclusions Tab --}}
                    <div id="inclusions" class="content-section">
                        <div class="trip-header-container">
                            <div class="trip-header">
                                <h3 class="included-title"><i class="fas fa-check-circle me-2"></i>Included</h3>
                                <h3 class="excluded-title"><i class="fas fa-times-circle me-2"></i>Excluded</h3>
                            </div>
                        </div>
                        
                        <div class="trip-details">
                            <div class="trip-column">
                                <ul class="trip-list included-list">
                                    @php
                                        $inclusions = $package->trip_inclusions ?? [
                                            'Transportation (4x4 Safari Vehicle)',
                                            'Accommodation (Lodges & Tents)',
                                            'All park entrance fees',
                                            'Meals & Drinks (As per itinerary)',
                                            'All activities (unless labeled as optional)',
                                            'Professional Safari Guide',
                                            'Safari chef for camping tours',
                                            'Bottled water during safari'
                                        ];
                                    @endphp
                                    @foreach($inclusions as $inclusion)
                                        <li><i class="fas fa-check text-success"></i> {{ $inclusion }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="trip-column">
                                <ul class="trip-list excluded-list">
                                    @php
                                        $exclusions = $package->trip_exclusions ?? [
                                            'International flights',
                                            'Personal expenses',
                                            'Travel insurance',
                                            'Tips for guides & drivers',
                                            'Visa fees'
                                        ];
                                    @endphp
                                    @foreach($exclusions as $exclusion)
                                        <li><i class="fas fa-times text-danger"></i> {{ $exclusion }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- Activities Tab --}}
                    <div id="activities" class="content-section">
                        <div class="trip-header-container">
                            <div class="trip-header">
                                <h3 class="activity-title">Safari Activities</h3>
                            </div>
                        </div>
                        
                        @php
                            $activities = $package->activities ?? [
                                ['title' => 'Daily Game Drives', 'description' => 'Morning and afternoon game drives to witness wildlife in their natural habitat.'],
                                ['title' => 'Hot Air Balloon Safari (Optional)', 'description' => 'Experience a breathtaking sunrise balloon ride over the Serengeti with champagne breakfast.'],
                                ['title' => 'Maasai Cultural Experience', 'description' => 'Visit traditional Maasai villages and learn about their culture and traditions.'],
                                ['title' => 'Night Game Drives', 'description' => 'Explore nocturnal wildlife in designated areas with expert guides.']
                            ];
                        @endphp
                        
                        <div class="activities-grid">
                            @foreach($activities as $activity)
                            <div class="activity-card">
                                <div class="activity-icon">
                                    <i class="fas fa-hiking"></i>
                                </div>
                                <div class="activity-content">
                                    <h5>{{ $activity['title'] ?? $activity }}</h5>
                                    <p>{{ $activity['description'] ?? '' }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Accommodation Tab --}}
                    <div id="accommodation" class="content-section">
                        <div class="trip-header-container">
                            <div class="trip-header">
                                <h3 class="accomodation-title">Accommodation</h3>
                            </div>
                        </div>
                        
                        @php
                            $accommodationOptions = $package->accommodation_options ?? [];
                            $accommodationNote = $package->accommodation_note ?? 'NOTE: Accommodation can change based on availability.';
                        @endphp
                        
                        @if(!empty($accommodationOptions['budget']) || !empty($accommodationOptions['upgrade']))
                        <div class="accommodation-options mb-4">
                            @if(!empty($accommodationOptions['budget']))
                            <div class="option-card budget">
                                <h5><i class="fas fa-campground me-2"></i>Budget Option</h5>
                                <p>{{ $accommodationOptions['budget'] }}</p>
                            </div>
                            @endif
                            
                            @if(!empty($accommodationOptions['upgrade']))
                            <div class="option-card upgrade">
                                <h5><i class="fas fa-star me-2"></i>Upgrade Option</h5>
                                <p>{{ $accommodationOptions['upgrade'] }}</p>
                            </div>
                            @endif
                        </div>
                        @endif
                        
                        <p class="accommodation-note mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            {{ $accommodationNote }}
                        </p>
                    </div>

                    {{-- Tour Extensions Section --}}
                    @php
                        $tourExtensions = $package->tour_extensions ?? [];
                    @endphp
                    @if(!empty($tourExtensions) && count($tourExtensions) > 0)
                    <div id="extensions" class="content-section">
                        <div class="trip-header-container">
                            <div class="trip-header">
                                <h3 class="extensions-title">Tour Extensions (Highly Recommended)</h3>
                            </div>
                        </div>
                        
                        <div class="extensions-grid">
                            @foreach($tourExtensions as $extension)
                            <div class="extension-card">
                                <div class="extension-header">
                                    <h4>{{ $extension['title'] ?? 'Extension' }}</h4>
                                    @if(!empty($extension['duration']))
                                    <span class="badge bg-primary">{{ $extension['duration'] }}</span>
                                    @endif
                                </div>
                                @if(!empty($extension['description']))
                                <p class="extension-description">{{ $extension['description'] }}</p>
                                @endif
                                @if(!empty($extension['price']))
                                <div class="extension-price">
                                    <strong>From:</strong> {{ $extension['price'] }}
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Dynamic Wildlife Highlights from Day-by-Day --}}
                    @php
                        $allWildlifeHighlights = [];
                        $dayByDay = $package->day_by_day_itinerary ?? [];
                        foreach($dayByDay as $day) {
                            if(!empty($day['wildlife_highlights']) && is_array($day['wildlife_highlights'])) {
                                $allWildlifeHighlights = array_merge($allWildlifeHighlights, $day['wildlife_highlights']);
                            }
                        }
                        $allWildlifeHighlights = array_unique($allWildlifeHighlights);
                    @endphp
                    @if(!empty($allWildlifeHighlights))
                    <div id="wildlife" class="content-section">
                        <div class="trip-header-container">
                            <div class="trip-header">
                                <h3 class="wildlife-title">Wildlife Highlights</h3>
                            </div>
                        </div>
                        
                        <div class="wildlife-grid">
                            @foreach($allWildlifeHighlights as $highlight)
                            <div class="wildlife-item">
                                <i class="fas fa-paw me-2"></i>
                                <span>{{ $highlight }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Sidebar / Quote Section --}}
                <div class="quote-section">
                    <h3>Request a Quote</h3>
                    <form action="{{ url('/booking') }}" method="GET">
                        <input type="hidden" name="package" value="{{ $package->id }}">
                        <label for="start-date">Select start date</label>
                        <input type="date" id="start-date" name="start_date" required>

                        <label for="travelers">Number of travelers</label>
                        <select id="travelers" name="travelers">
                            <option value="1">1 traveler</option>
                            <option value="2" selected>2 travelers</option>
                            <option value="3">3 travelers</option>
                            <option value="4">4 travelers</option>
                            <option value="5">5 travelers</option>
                            <option value="6+">6+ travelers</option>
                        </select>

                        <button type="submit" class="btn btn-success">Ask Free Quote</button>
                        <a href="{{ url('/booking?package=' . $package->id) }}" class="btn btn-primary">Book Now</a>
                    </form>
                </div>
            </div>

            {{-- Gallery Section --}}
            @if(count($galleryImages) > 0)
            <div class="gallery-section mt-5">
                <h3 class="mb-4"><i class="fas fa-images me-2"></i>Gallery</h3>
                <div class="row g-3">
                    @foreach($galleryImages as $image)
                    <div class="col-6 col-md-3">
                        <div class="gallery-item">
                            <img src="{{ asset('storage/' . $image) }}" alt="Gallery" class="img-fluid rounded" loading="lazy">
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Back Link --}}
            <div class="mt-4">
                <a href="{{ url('/packages') }}" class="btn btn-primary">
                    <i class="fa fa-arrow-left"></i> Back to Packages
                </a>
            </div>
        </div>
    </section>

    {{-- Other Packages Section --}}
    <section class="ftco-section related-packages-section">
        <div class="container">
            <div class="related-header">
                <h2><i class="fas fa-compass me-2"></i>Other Safari Packages</h2>
                <p>Explore more amazing safari experiences</p>
            </div>
            <div class="row g-4">
                @forelse($allPackages as $item)
                    @if($item->id !== $package->id)
                        <div class="col-md-6 col-lg-4">
                            <div class="related-card">
                                @php $relImg = $item->image ? asset('storage/' . $item->image) : asset('images/bg_1.jpg'); @endphp
                                <a href="{{ route('packages.show', $item->slug) }}" class="related-card-image" style="background-image: url('{{ $relImg }}');">
                                    @if($item->price)
                                        <span class="related-price">${{ number_format($item->price, 0) }}<small>/person</small></span>
                                    @endif
                                    @if($item->duration)
                                        <span class="related-duration"><i class="far fa-clock me-1"></i>{{ $item->duration }}</span>
                                    @endif
                                </a>
                                <div class="related-card-body">
                                    <h5 class="related-title">
                                        <a href="{{ route('packages.show', $item->slug) }}">{{ Str::limit($item->title, 45) }}</a>
                                    </h5>
                                    <p class="related-excerpt">{{ Str::limit(strip_tags($item->description ?? 'Experience an amazing safari adventure'), 80) }}</p>
                                    <a href="{{ route('packages.show', $item->slug) }}" class="btn btn-outline-success btn-sm">
                                        <i class="fas fa-eye me-1"></i> View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="no-packages">
                            <i class="fas fa-map-marked-alt fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No other packages available at the moment.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    @php $pkgCtaImg = asset('images/bg_2.jpg'); @endphp
    <section class="cta-wrapper">
        <div class="cta-inner">
            <div class="cta-photo" style="background-image: url('{{ $pkgCtaImg }}');">
                <div class="cta-photo__overlay"></div>
            </div>
            <div class="cta-content">
                <span class="cta-content__badge">Ready to Go?</span>
                <h2 class="cta-content__title">Book Your Safari Today!</h2>
                <p class="cta-content__text">
                    Contact us to customize your perfect Tanzania safari adventure.
                </p>
                <a href="{{ url('/contact') }}" class="cta-content__btn">
                    <span>Get Started</span>
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>
</div>

{{-- JavaScript for Tabs and Toggle --}}
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const tabLinks = document.querySelectorAll('.tabs a');
    const contentSections = document.querySelectorAll('.content-section');
    
    tabLinks.forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            
            tabLinks.forEach(t => {
                t.classList.remove('active');
                t.setAttribute('aria-selected', 'false');
            });
            
            this.classList.add('active');
            this.setAttribute('aria-selected', 'true');
            
            const targetId = this.getAttribute('data-tab');
            
            contentSections.forEach(section => {
                section.classList.remove('active');
                if (section.id === targetId) {
                    section.classList.add('active');
                    section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    });

    // Smooth scroll for extension/wildlife tabs
    const hash = window.location.hash;
    if (hash) {
        const targetTab = document.querySelector(`.tabs a[href="${hash}"]`);
        if (targetTab) {
            targetTab.click();
        }
    }
});

// Toggle day expand/collapse
function toggleDay(dayNum) {
    const content = document.getElementById('day' + dayNum);
    if (content) {
        const item = content.closest('.timeline-item');
        item.classList.toggle('expanded');
    }
}
</script>
@endsection
@endsection
