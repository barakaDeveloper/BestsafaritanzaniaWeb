@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/hiking.css') }}">
@endsection

@section('title', isset($tour->seo_title) && $tour->seo_title ? $tour->seo_title : $tour->title . ' - BEST Safari Tanzania')
@section('meta_description', isset($tour->seo_description) && $tour->seo_description ? $tour->seo_description : $tour->description)
@section('meta_keywords', $tour->seo_keywords ?? '')

@php
$heroImage = $tour->image ? asset($tour->image) : asset('images/Packages-images/mount-kilimanjaro-Hiking-bg.jpg');
$showGroupInfo = in_array($tour->tour_type, ['group', 'both']) && ($tour->show_group_departure ?? true);
$bookedCount = $tour->group_booked_count ?? 0;
$maxGroup = $tour->group_max_persons ?? 12;
if ($maxGroup < 1) $maxGroup = 12;
$remainingSpots = max(0, $maxGroup - $bookedCount);
$progressPercent = $maxGroup > 0 ? ($bookedCount / $maxGroup) * 100 : 0;
if ($tour->group_next_date) {
    $climbDate = date('d M', strtotime($tour->group_next_date));
    $daysRemaining = max(0, floor((strtotime($tour->group_next_date) - time()) / (60 * 60 * 24)));
} else {
    $climbDate = date('d M', strtotime('+45 days'));
    $daysRemaining = floor((strtotime('+45 days') - time()) / (60 * 60 * 24));
}
@endphp

@section('content')

<div class="header-spacer"></div>

<!-- Hero Section -->
<section class="tour-hero-section" style="background-image: url('{{ $heroImage }}');">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('hiking.index', $mountain) }}">{{ $tour->mountain === 'kilimanjaro' ? 'Mount Kilimanjaro' : 'Mount Meru' }}</a></li>
                    <li class="breadcrumb-item active">{{ $tour->title }}</li>
                </ol>
            </nav>
            <h1>{{ $tour->title }}</h1>
            <p class="subtitle">{{ $tour->subtitle }}</p>
            <div class="hero-meta">
                <span><i class="fas fa-clock"></i> {{ $tour->duration_days }} Days</span>
                <span><i class="fas fa-mountain"></i> {{ $tour->difficulty ?? 'Moderate' }}</span>
                @if($tour->group_size)<span><i class="fas fa-users"></i> {{ $tour->group_size }}</span>@endif
            </div>
        </div>
    </div>
</section>

<!-- Quick Info Bar -->
<section class="quick-info-bar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="quick-stats">
                    <div class="stat">
                        <i class="fas fa-check-circle"></i>
                        <span>Professional WFR Guides</span>
                    </div>
                    <div class="stat">
                        <i class="fas fa-check-circle"></i>
                        <span>Quality Equipment</span>
                    </div>
                    <div class="stat">
                        <i class="fas fa-check-circle"></i>
                        <span>Meals Included</span>
                    </div>
                    <div class="stat">
                        <i class="fas fa-check-circle"></i>
                        <span>Park Fees Included</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ url('/booking') }}?tour={{ $tour->slug }}" class="btn btn-green btn-lg">Book Now</a>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="tour-detail-section">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Overview -->
                <div class="content-block overview-block">
                    <h2>Overview</h2>
                    <p>{!! nl2br(e($tour->overview ?: $tour->description)) !!}</p>
                    @if(!empty($tour->overview_image))
                    <div class="mt-4">
                        <img src="{{ asset($tour->overview_image) }}" alt="{{ $tour->overview_image_alt ?? $tour->title }}" class="img-fluid rounded shadow-sm">
                    </div>
                    @endif
                </div>

                <!-- Booking Progress (for group tours only) -->
                @if($showGroupInfo)
                <div class="booking-progress-block" style="border: 2px solid #63ab45 !important; border-radius: 16px; padding: 24px;">
                    <div class="progress-header">
                        <h3><i class="fas fa-users"></i> Group Departure Info</h3>
                        <span class="next-date">Next Climb: {{ $climbDate }}</span>
                    </div>
                    <div class="progress-content">
                        <div class="spots-info">
                            <div class="spots booked">
                                <span class="spots-count">{{ $bookedCount }}</span>
                                <span class="spots-label">Booked</span>
                            </div>
                            <div class="spots-remaining">
                                <span class="spots-count">{{ $remainingSpots }}</span>
                                <span class="spots-label">Spots Left</span>
                            </div>
                        </div>
                        <div class="progress-bar-container">
                            <div class="progress-bar" style="width: {{ $progressPercent }}%"></div>
                        </div>
                        <div class="countdown-info">
                            <i class="fas fa-hourglass-half"></i>
                            <span>{{ $daysRemaining }} days until climb - Limited spots available!</span>
                        </div>
                    </div>
                    <a href="{{ url('/booking') }}?tour={{ $tour->slug }}" class="btn btn-green btn-block">Join This Group Climb</a>
                </div>
                @endif

                <!-- Highlights -->
                @if($tour->highlights && count($tour->highlights) > 0)
                <div class="content-block">
                    <h2>Trip Highlights</h2>
                    <ul class="highlights-list">
                        @foreach($tour->highlights as $highlight)
                        <li><i class="fas fa-mountain"></i> {{ $highlight }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Itinerary -->
                @if($tour->itinerary && count($tour->itinerary) > 0)
                <div class="content-block">
                    <h2>Detailed Itinerary</h2>
                    <div class="itinerary-timeline">
                        @foreach($tour->itinerary as $day => $details)
                        <div class="timeline-item">
                            <div class="timeline-header" onclick="toggleDay({{ $day }})">
                                <div class="timeline-day">Day {{ $day }}</div>
                                <div class="timeline-title">{{ $details['title'] ?? 'Day ' . $day }}</div>
                                <div class="timeline-toggle">
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            <div class="timeline-content" id="day{{ $day }}">
                                <p>{!! nl2br(e($details['description'] ?? '')) !!}</p>
                                @if(isset($details['meals']))
                                <div class="timeline-meals">
                                    @if(in_array('breakfast', $details['meals']))<span class="meal-tag"><i class="fas fa-coffee"></i> Breakfast</span>@endif
                                    @if(in_array('lunch', $details['meals']))<span class="meal-tag"><i class="fas fa-utensils"></i> Lunch</span>@endif
                                    @if(in_array('dinner', $details['meals']))<span class="meal-tag"><i class="fas fa-concierge-bell"></i> Dinner</span>@endif
                                </div>
                                @endif
                                @if(isset($details['altitude']))
                                <div class="timeline-altitude">
                                    <i class="fas fa-arrow-up"></i> Altitude: {{ $details['altitude'] }}
                                </div>
                                @endif
                                
                                @if(isset($details['image']) && $details['image'] && ($details['show_image'] ?? true))
                                <div class="timeline-image mt-3">
                                    <img src="{{ asset($details['image']) }}" alt="{{ $details['title'] ?? 'Day ' . $day }}" class="img-fluid rounded" style="max-width: 100%; height: auto; max-height: 300px;">
                                </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- What's Included -->
                @if($tour->includes && count($tour->includes) > 0)
                <div class="content-block">
                    <h2>What's Included</h2>
                    <div class="includes-grid">
                        @foreach($tour->includes as $item)
                        <div class="include-item">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ $item }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- What's Not Included -->
                @if($tour->excludes && count($tour->excludes) > 0)
                <div class="content-block">
                    <h2>What's Not Included</h2>
                    <div class="excludes-grid">
                        @foreach($tour->excludes as $item)
                        <div class="exclude-item">
                            <i class="fas fa-times-circle"></i>
                            <span>{{ $item }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Pricing Card -->
                <div class="pricing-card sticky-top">
                    <h3>Price per Person</h3>
                    @if($tour->pricing)
                    <div class="pricing-options">
                        @if(isset($tour->pricing['group']))
                        <div class="price-option">
                            <div class="option-header">
                                <span class="option-type"><i class="fas fa-users"></i> Group Tour</span>
                                <span class="option-price">${{ number_format($tour->pricing['group']) }}</span>
                            </div>
                            <p class="option-note">Based on {{ $tour->pricing['group_min'] ?? 2 }}+ persons</p>
                        </div>
                        @endif
                        @if(isset($tour->pricing['private']))
                        <div class="price-option">
                            <div class="option-header">
                                <span class="option-type"><i class="fas fa-user"></i> Private Tour</span>
                                <span class="option-price">${{ number_format($tour->pricing['private']) }}</span>
                            </div>
                            <p class="option-note">Based on {{ $tour->pricing['private_min'] ?? 1 }}-{{ $tour->pricing['private_max'] ?? 2 }} persons</p>
                        </div>
                        @endif
                    </div>
                    @endif
                    <div class="price-includes">
                        <h4>Price Includes:</h4>
                        <ul>
                            <li>Professional mountain guide</li>
                            <li>Porters & cook</li>
                            <li>All meals on mountain</li>
                            <li>Quality tent & sleeping bag</li>
                            <li>Park entry fees</li>
                            <li>Transfer to/from mountain</li>
                            <li>Hotel before/after climb</li>
                        </ul>
                    </div>
                    <a href="{{ url('/booking') }}?tour={{ $tour->slug }}" class="btn btn-green btn-lg mb-3">Book This Tour</a>
                    <a href="{{ url('/contact') }}?inquiry={{ $tour->slug }}" class="btn btn-default-outline btn-lg">Request Quote</a>
                </div>

                <!-- Quick Facts -->
                <div class="quick-facts-card mt-4">
                    <h3>Quick Facts</h3>
                    <div class="fact-item">
                        <span class="fact-label">Duration</span>
                        <span class="fact-value">{{ $tour->duration_days }} Days</span>
                    </div>
                    <div class="fact-item">
                        <span class="fact-label">Difficulty</span>
                        <span class="fact-value">{{ $tour->difficulty ?? 'Moderate' }}</span>
                    </div>
                    @if($tour->group_size)
                    <div class="fact-item">
                        <span class="fact-label">Group Size</span>
                        <span class="fact-value">{{ $tour->group_size }}</span>
                    </div>
                    @endif
                    @if($tour->best_time)
                    <div class="fact-item">
                        <span class="fact-label">Best Time</span>
                        <span class="fact-value">{{ implode(', ', $tour->best_time) }}</span>
                    </div>
                    @endif
                </div>

                <!-- Need Help Card -->
                <div class="help-card mt-4">
                    <h4>Need Help?</h4>
                    <p>Our team is here to help you plan your adventure</p>
                    <div class="help-contact">
                        <a href="tel:+255623171089" class="help-item">
                            <i class="fas fa-phone-alt"></i>
                            <span>+255 623 171 089</span>
                        </a>
                        <a href="https://wa.me/255623171089" class="help-item">
                            <i class="fab fa-whatsapp"></i>
                            <span>Chat on WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Tours -->
        @if($relatedTours->count() > 0)
        <div class="related-tours mt-5">
            <h2 class="text-center mb-4">Other Climbing Tours</h2>
            <div class="row g-4">
                @foreach($relatedTours as $related)
                <div class="col-md-4">
                    <div class="related-tour-card">
                        <img src="{{ $related->image ? asset($related->image) : asset('images/Packages-images/mount-kilimanjaro-Hiking.jpeg') }}" alt="{{ $related->title }}">
                        <div class="related-content">
                            <div class="card-badges">
                                <span class="badge days"><i class="fas fa-clock"></i> {{ $related->duration_days }} Days</span>
                                <span class="badge difficulty"><i class="fas fa-mountain"></i> {{ $related->difficulty ?? 'Moderate' }}</span>
                            </div>
                            <h4>{{ $related->title }}</h4>
                            <p>{{ Str::limit($related->subtitle ?? $related->description, 80) }}</p>
                            <div class="card-footer">
                                <a href="{{ route('hiking.show', ['mountain' => $related->mountain, 'slug' => $related->slug]) }}">View Details <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

<script>
function toggleDay(dayNum) {
    const content = document.getElementById('day' + dayNum);
    const item = content.closest('.timeline-item');
    item.classList.toggle('expanded');
}
</script>

<style>
@media (max-width: 768px) {
    .booking-progress-block .progress-header {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }
}
</style>

@endsection
