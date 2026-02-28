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
    @if($destination->og_image)
        <meta property="og:image" content="{{ asset('storage/' . $destination->og_image) }}">
    @elseif($destination->image)
        <meta property="og:image" content="{{ asset('storage/' . $destination->image) }}">
    @endif
    <link rel="canonical" href="{{ $destination->canonical_url ?? url()->current() }}" />
    
    <!-- Schema.org structured data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "TouristDestination",
        "name": "{{ $destination->name }}",
        "description": "{{ Str::limit(strip_tags($destination->description ?? $destination->overview), 300) }}",
        "url": "{{ url()->current() }}",
        @if($destination->image)
        "image": "{{ asset('storage/' . $destination->image) }}",
        @endif
        @if($destination->location)
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "{{ $destination->location }}"
        },
        @endif
        "geo": @if($destination->map_coordinates)
        {
            "@type": "GeoCoordinates",
            "latitude": "{{ explode(',', $destination->map_coordinates)[0] ?? '' }}",
            "longitude": "{{ explode(',', $destination->map_coordinates)[1] ?? '' }}"
        }
        @else null @endif
    }
    </script>
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-wrap-dest hero-wrap-2-dest destination-list-hero" 
         style="background-image: url('{{ $destination->hero_image ? asset('storage/' . $destination->hero_image) : ($destination->image ? asset('storage/' . $destination->image) : asset('images/bg_1.jpg')) }}'); height: 418px;">
    <div class="overlay-per-destination"></div>
    <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate pb-5 text-center">
                <p class="breadcrumbs">
                    <span class="mr-2"><a href="{{ route('destinations.index') }}">Destinations <i class="fa fa-chevron-right"></i></a></span>
                    <span>{{ $destination->name }}<i class="fa fa-chevron-right"></i></span>
                </p>
                <h1 class="bread">{{ $destination->name }}</h1>
            </div>
        </div>
    </div>
</section>

<!-- Main Content Section - Using destination.css styles -->
<section class="ftco-section ftco-animate">
    <div class="dest-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <a href="#" data-target="mainContent" class="active">
                <i class="fas fa-home"></i> Summary
            </a>
            <a href="#" data-target="overview">
                <i class="fas fa-info-circle"></i> Overview
            </a>
            <a href="#" data-target="things">
                <i class="fas fa-list-ul"></i> Things To Do
            </a>
            <a href="#" data-target="get_there">
                <i class="fas fa-location-dot"></i> How To Get There
            </a>
            <a href="#" data-target="stay">
                <i class="fas fa-bed"></i> Where To Stay
            </a>
            <a href="#" data-target="best-time">
                <i class="fas fa-calendar-alt"></i> Best Time to Visit
            </a>
        </div>

        <!-- Main Content -->
        <div class="content-container">
            <!-- Summary Default Content -->
            <div class="destination-content active" id="mainContent">
                <div class="text" id="summary">
                    <h3><a href="#">{{ $destination->name }}</a></h3>
                    @if($destination->subtitle)
                    <h5>{{ $destination->subtitle }}</h5>
                    @elseif($destination->excerpt)
                    <h5>{{ $destination->excerpt }}</h5>
                    @endif
                    <ul>
                        @if($destination->price_min || $destination->price_max)
                        <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : {{ $destination->price_range }}</strong></li>
                        @endif
                        @if($destination->camping_available)
                        <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                        @endif
                        @if($destination->lodges_available)
                        <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                        @endif
                        @if($destination->best_time)
                        <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : {{ Str::limit($destination->best_time, 50) }}</strong></li>
                        @endif
                        <li><span><a href="{{ url('/contact') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                    </ul>
                </div>
                <div class="image-container">
                    <img src="{{ $destination->image ? asset('storage/' . $destination->image) : asset('images/bg_1.jpg') }}" 
                         alt="{{ $destination->name }}"/>
                </div>
            </div>

            <!-- Overview Section -->
            <div class="destination-content" id="overview">
                <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                <div class="text">
                    @if($destination->location)
                    <p class="location"><span class="fa fa-map-marker-alt"></span> {{ $destination->location }}</p>
                    @endif
                    
                    @if($destination->overview_intro)
                    <p class="lead">{!! $destination->overview_intro !!}</p>
                    @endif
                    
                    @if($destination->overview)
                        {!! $destination->overview !!}
                    @elseif($destination->description)
                        {!! $destination->description !!}
                    @else
                        <p>Discover the wonders of {{ $destination->name }} and experience an unforgettable safari adventure in Tanzania.</p>
                    @endif
                    
                    @if($destination->overview_image)
                    <div class="image-container">
                        <img src="{{ asset('storage/' . $destination->overview_image) }}" 
                             alt="{{ $destination->name }} - Overview" style="width:100%; border-radius:10px;"/>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Things To Do Section -->
            <div class="destination-content" id="things">
                <h2><i class="fa fa-list-ul pr-2"></i>Things To Do</h2>
                <div id="special-activities" class="content-section">
                    <div class="tour-details">
                        <div class="tour-info">
                            @if($destination->things_intro)
                            <p>{!! $destination->things_intro !!}</p>
                            @else
                            <p>Discover amazing activities and experiences at {{ $destination->name }}.</p>
                            @endif
                            
                            <div class="trip-details">
                                @if($destination->hasStructuredActivities())
                                <ul class="trip-list">
                                    @foreach($destination->activities_list as $activity)
                                    @if(!empty($activity['title']) || !empty($activity['description']))
                                    <li>
                                        <p>
                                            <i class="{{ $activity['icon'] ?? 'fas fa-check' }}"></i> 
                                            <strong>{{ $activity['title'] ?? '' }}:</strong>
                                            {{ $activity['description'] ?? '' }}
                                        </p>
                                    </li>
                                    @endif
                                    @endforeach
                                </ul>
                                @elseif($destination->things)
                                <ul class="trip-list">
                                    {!! $destination->things !!}
                                </ul>
                                @else
                                <p>Experience the best activities {{ $destination->name }} has to offer. Contact us for detailed information about what you can do here.</p>
                                @endif
                            </div>
                        </div>
                        <!-- Quote Button -->
                        <div class="quote-section">
                            <span class="quote-text">Ready to experience the wonders of {{ $destination->name }}?</span><br>
                            <a href="{{ url('/contact') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- How To Get There Section -->
            <div class="destination-content" id="get_there">
                <h2><i class="fa fa-location-dot pr-2"></i>How To Get There</h2>
                <h5>Routes to {{ $destination->name }}, Tanzania</h5>
                <div id="special-activities" class="content-section">
                    <div class="tour-details">
                        <div class="tour-info">
                            @if($destination->get_there_intro)
                            <p>{!! $destination->get_there_intro !!}</p>
                            @else
                            <p>Multiple transportation options are available to reach {{ $destination->name }}.</p>
                            @endif
                            
                            <div class="trip-details">
                                <div class="text">
                                    @if($destination->hasStructuredTransportation())
                                    <ul class="trip-list">
                                        @foreach($destination->transportation_options as $option)
                                        @if(!empty($option['title']) || !empty($option['description']))
                                        <li>
                                            <p>
                                                <i class="{{ $option['icon'] ?? 'fas fa-car' }}"></i>
                                                <strong>{{ $option['title'] ?? '' }}:</strong>
                                                {{ $option['description'] ?? '' }}
                                            </p>
                                        </li>
                                        @endif
                                        @endforeach
                                    </ul>
                                    @elseif($destination->get_there)
                                    <ul class="trip-list">
                                        {!! $destination->get_there !!}
                                    </ul>
                                    @else
                                    <p>For detailed directions and transportation information to {{ $destination->name }}, please contact us and we'll help arrange your travel.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Map Section -->
                        @if($destination->map_coordinates)
                        <div class="text map-card">
                            <div id="map" style="height: 400px;"></div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Where To Stay Section -->
            <div class="destination-content" id="stay">
                <h2><i class="fa fa-bed pr-2"></i>Where To Stay</h2>
                <div id="special-activities">
                    <div class="tour-details">
                        <div class="tour-info">
                            @if($destination->stay_intro)
                            <p>{!! $destination->stay_intro !!}</p>
                            @endif
                            
                            <div class="trip-details">
                                @if($destination->hasStructuredAccommodations())
                                <ul class="trip-list">
                                    @foreach($destination->accommodations as $acc)
                                    @if(!empty($acc['title']) || !empty($acc['description']))
                                    <li>
                                        <p>
                                            <i class="{{ $acc['icon'] ?? 'fas fa-hotel' }}"></i>
                                            <strong>{{ $acc['title'] ?? '' }}:</strong>
                                            {{ $acc['description'] ?? '' }}
                                        </p>
                                    </li>
                                    @endif
                                    @endforeach
                                </ul>
                                @elseif($destination->stay)
                                <ul class="trip-list">
                                    {!! $destination->stay !!}
                                </ul>
                                @else
                                <p>Contact us for accommodation recommendations at {{ $destination->name }}.</p>
                                @endif
                            </div>
                        </div>
                        <!-- Quote Button -->
                        <div class="quote-section">
                            <span class="quote-text">Ready to explore {{ $destination->name }}?</span><br>
                            <a href="{{ url('/contact') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Best Time to Visit Section -->
            <div class="destination-content" id="best-time">
                <h2><i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                @if($destination->best_time_intro)
                <p>{!! $destination->best_time_intro !!}</p>
                @endif
                
                @if($destination->hasSeasonalInfo())
                <ul>
                    @foreach($destination->seasonal_info as $season)
                    @if(!empty($season['season']) || !empty($season['description']))
                    <li>
                        <span><i class="{{ $season['icon'] ?? 'fas fa-sun' }}"></i></span>
                        <strong>{{ $season['season'] ?? '' }} @if($season['months'] ?? '')({{ $season['months'] }})@endif</strong>
                        <p>{{ $season['description'] ?? '' }}</p>
                    </li>
                    @endif
                    @endforeach
                </ul>
                @elseif($destination->best_time)
                <ul>
                    {!! $destination->best_time !!}
                </ul>
                @else
                <p>Contact us for the best time to visit {{ $destination->name }}.</p>
                @endif
                
                <li> If you're interested in exploring {{ $destination->name }}, please<br>
                    <span><a href="{{ url('/contact') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span>
                </li>
            </div>
        </div>
    </div>
</section>

<!-- Related Destinations Section -->
@if($relatedDestinations && $relatedDestinations->count() > 0)
<section class="ftco-section bg-light">
    <div class="container">
        <div class="row justify-content-center pb-4">
            <div class="col-md-12 heading-section text-center ftco-animate">
                <h2>Related Destinations</h2>
            </div>
        </div>
        <div class="row">
            @foreach($relatedDestinations->take(3) as $related)
            <div class="col-md-4">
                <div class="project-wrap">
                    <a href="{{ route('destinations.show', $related->slug) }}" class="img" style="background-image: url('{{ $related->image ? asset('storage/' . $related->image) : asset('images/bg_1.jpg') }}');"></a>
                    <div class="text p-4">
                        <h3><a href="{{ route('destinations.show', $related->slug) }}">{{ $related->name }}</a></h3>
                        <p class="location"><span class="fa fa-map-marker-alt"></span> {{ $related->location ?? 'Tanzania' }}</p>
                        <p>{{ Str::limit($related->excerpt ?? $related->overview ?? 'Discover this amazing destination', 100) }}</p>
                        <ul>
                            @if($related->camping_available)
                            <li><span><i class="fas fa-campground"></i></span>Camping Available</li>
                            @endif
                            @if($related->lodges_available)
                            <li><span><i class="fas fa-hotel"></i></span>Lodges Available</li>
                            @endif
                        </ul>
                        <a href="{{ route('destinations.show', $related->slug) }}" class="read-more">Read More</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

@endsection

@section('scripts')
<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function() {
    // Sidebar Navigation - Match static implementation
    const sidebarLinks = document.querySelectorAll('.sidebar a');
    const contentSections = document.querySelectorAll('.destination-content');

    // Add click event listeners to sidebar links
    sidebarLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();

            // Get the target section ID from the data-target attribute
            const target = link.getAttribute('data-target');

            // Remove the active class from all sidebar links
            sidebarLinks.forEach(sideLink => {
                sideLink.classList.remove('active');
            });

            // Add active class to clicked sidebar link
            link.classList.add('active');

            // Remove the active class from all sections AND their children
            contentSections.forEach(section => {
                section.classList.remove('active');
                // Also remove active from content-section children
                const childContent = section.querySelector('.content-section');
                if (childContent) {
                    childContent.classList.remove('active');
                }
            });

            // Add the active class to the target section
            const targetSection = document.getElementById(target);
            if (targetSection) {
                targetSection.classList.add('active');
                // Also add active to content-section child if exists
                const childContent = targetSection.querySelector('.content-section');
                if (childContent) {
                    childContent.classList.add('active');
                }
            }
        });
    });
});
</script>

@if($destination->map_coordinates)
<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function() {
    // Initialize map
    var coords = '{{ $destination->map_coordinates }}'.split(',');
    if (coords.length === 2) {
        var lat = parseFloat(coords[0].trim());
        var lng = parseFloat(coords[1].trim());
        var zoom = {{ $destination->map_zoom ?? 10 }};
        
        if (!isNaN(lat) && !isNaN(lng)) {
            var map = L.map('map').setView([lat, lng], zoom);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            // Add marker
            L.marker([lat, lng]).addTo(map)
                .bindPopup('<strong>{{ $destination->name }}</strong>')
                .openPopup();
        }
    }
});
</script>
@endif
@endsection
