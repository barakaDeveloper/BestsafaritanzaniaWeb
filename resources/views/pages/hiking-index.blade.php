@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/hiking.css') }}">
@endsection

@section('title', $mountainName . ' Climbing Tours - BEST Safari Tanzania')

@section('meta_description', 'Book your ' . $mountainName . ' climbing adventure with BEST Safari Tanzania. Expert guides, quality equipment, and unforgettable experiences.')

@section('content')

<div class="header-spacer"></div>

@php
$heroImg = $mountain === 'kilimanjaro' 
    ? asset('images/Destinations/Mount-Kilimanjaro4.jpeg') 
    : asset('images/Destinations/mount-meru-dest.jpg');
$introContent = $mountain === 'kilimanjaro' 
    ? 'Climbing ' . $mountainName . ' is a high-altitude trek to the summit of Africa\'s highest mountain, which rises to 5,895 m (19,341 ft) above sea level. Often called the "Roof of Africa," it is the tallest free-standing mountain in the world. Unlike many famous peaks, reaching the summit does not require technical mountaineering skills. With proper acclimatization and preparation, most travelers with good general fitness can successfully complete the climb.'
    : 'Climb ' . $mountainName . ', Tanzania\'s second-highest mountain at 4,562 meters, for an unforgettable acclimatization adventure. Known as the "Little Kilimanjaro," it offers spectacular views of Mount Kilimanjaro, diverse wildlife, and a rewarding summit experience.';
@endphp

<!-- Hero Section -->
<section class="page-hero-section" style="background-image: url('{{ $heroImg }}');">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-3">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                        <li class="breadcrumb-item"><a href="#" class="text-white">Hiking</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">{{ $mountainName }}</li>
                    </ol>
                </nav>
                <h1 class="page-hero-title">Climbing {{ $mountainName }}</h1>
                <p class="page-hero-subtitle">Expert Guides, Premium Equipment, Unforgettable Summit Experience</p>
            </div>
        </div>
    </div>
</section>

<section class="hiking-content-section">
    <div class="container">
        
        @if($tours->isEmpty())
            <div class="text-center py-5">
                <h3>Coming Soon</h3>
                <p class="text-muted">We are preparing exciting climbing packages. Check back soon!</p>
                <a href="{{ url('/contact') }}" class="btn btn-green mt-3">Contact Us for Custom Packages</a>
            </div>
        @else
        <!-- Intro Section with Image -->
        <div class="intro-with-image-section mb-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="intro-text-content">
                        <h2>About {{ $mountainName }} Climbing</h2>
                        <p>{{ $introContent }}</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="intro-image-wrapper">
                        <img src="{{ asset('images/Packages-images/mount-kilimanjaro-Hiking-bg.jpg') }}" alt="{{ $mountainName }}" class="img-fluid rounded-4">
                    </div>
                </div>
            </div>
        </div>

        <!-- Tour Type Tabs -->
        <div class="tour-type-tabs">
            <div class="tour-type-header-card">
                <div class="tabs-header">
                    <h2>Choose Your Adventure</h2>
                    <p>Select between group expeditions or private climbs</p>
                </div>
                
                <ul class="nav nav-pills mb-4" id="tourTypeTab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" id="all-tab" data-bs-toggle="pill" data-bs-target="#all" type="button">
                            <i class="fas fa-layer-group"></i> All Tours
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="group-tab" data-bs-toggle="pill" data-bs-target="#group" type="button">
                            <i class="fas fa-users"></i> Group Tours
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="private-tab" data-bs-toggle="pill" data-bs-target="#private" type="button">
                            <i class="fas fa-user-tie"></i> Private Tours
                        </button>
                    </li>
                </ul>
            </div>
            
            <div class="tab-content" id="tourTypeTabContent">
                <div class="tab-pane fade show active" id="all" role="tabpanel">
                    <div class="row">
                        @foreach($tours as $tour)
                        <div class="col-lg-4 col-md-6 mb-4">
                            @include('partials.hiking-card', ['tour' => $tour])
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="tab-pane fade" id="group" role="tabpanel">
                    <div class="row">
                        @forelse($groupTours as $tour)
                        <div class="col-lg-4 col-md-6 mb-4">
                            @include('partials.hiking-card', ['tour' => $tour])
                        </div>
                        @empty
                        <div class="col-12 text-center py-4">
                            <p class="text-muted">No group tours available at the moment.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
                <div class="tab-pane fade" id="private" role="tabpanel">
                    <div class="row">
                        @forelse($privateTours as $tour)
                        <div class="col-lg-4 col-md-6 mb-4">
                            @include('partials.hiking-card', ['tour' => $tour])
                        </div>
                        @empty
                        <div class="col-12 text-center py-4">
                            <p class="text-muted">No private tours available at the moment.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Info Section -->
        <div class="quick-info-section mt-5">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="info-card">
                        <h3><i class="fas fa-clock"></i> How Long Does It Take?</h3>
                        <p>Reaching the summit is not a race but a gradual ascent. The shortest itineraries take about 5 days, though most climbers spend 6-8 days on the mountain to allow their bodies to adjust to the altitude.</p>
                        <p>Longer routes significantly improve acclimatization and increase your chances of reaching the summit.</p>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="info-card">
                        <h3><i class="fas fa-dollar-sign"></i> How Much Does It Cost?</h3>
                        <p>As of 2026, a comfortable and safe 7-day group climb starts from $2,199. This includes park fees, guides, porters, meals, and equipment.</p>
                        <p>We offer transparent pricing with no hidden fees. Your safety and comfort are our top priorities.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Why Choose Us -->
        <div class="why-climb-section mt-5">
            <div class="section-header text-center mb-4">
                <h2>Why Climb With Us?</h2>
                <p>Experience the mountain with Tanzania's premier climbing operator</p>
            </div>
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="feature-box">
                        <div class="feature-icon"><i class="fas fa-certificate"></i></div>
                        <h4>Certified Guides</h4>
                        <p>Professional Mountain Guides with First Aid & Rescue Training</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="feature-box">
                        <div class="feature-icon"><i class="fas fa-campground"></i></div>
                        <h4>Quality Gear</h4>
                        <p>Premium tents, sleeping bags & climbing equipment provided</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="feature-box">
                        <div class="feature-icon"><i class="fas fa-utensils"></i></div>
                        <h4>Great Food</h4>
                        <p>Delicious meals prepared by our mountain chef team</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="feature-box">
                        <div class="feature-icon"><i class="fas fa-heartbeat"></i></div>
                        <h4>Safety First</h4>
                        <p>Comprehensive safety protocols & emergency support</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Best Time to Climb -->
        <div class="best-time-section mt-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="{{ asset('images/Packages-images/mount-kilimanjaro-Hiking-bg.jpg') }}" alt="Best time to climb" class="img-fluid rounded-4">
                </div>
                <div class="col-lg-6">
                    <h2>Best Time to Climb</h2>
                    <p>{{ $mountainName }} offers two main climbing seasons:</p>
                    <div class="season-card">
                        <h4><i class="fas fa-sun"></i> Dry Season (June - October)</h4>
                        <p>The most popular time with clear skies, stunning views, and lower precipitation. Ideal for summit attempts.</p>
                    </div>
                    <div class="season-card">
                        <h4><i class="fas fa-cloud-rain"></i> Green Season (November - May)</h4>
                        <p>Lush landscapes, fewer crowds, and lower prices. Some rain but still climbable with proper preparation.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Difficulty Levels -->
        <div class="difficulty-section mt-5">
            <div class="section-header text-center mb-4">
                <h2>Difficulty Levels</h2>
                <p>Choose the route that matches your fitness level</p>
            </div>
            <div class="row g-4">
                @if($mountain === 'kilimanjaro')
                <div class="col-md-4">
                    <div class="difficulty-card easy">
                        <div class="difficulty-badge">Moderate</div>
                        <h4>5-6 Days</h4>
                        <p>Marangu Route - The "Coca-Cola" route. Easiest path with hut accommodations.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="difficulty-card moderate">
                        <div class="difficulty-badge">Challenging</div>
                        <h4>6-7 Days</h4>
                        <p>Lemosho/Machame Route - Scenic route with diverse landscapes and higher summit success.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="difficulty-card hard">
                        <div class="difficulty-badge">Difficult</div>
                        <h4>8-9 Days</h4>
                        <p>Northern Circuit - Longest route, best acclimatization, and remote wilderness experience.</p>
                    </div>
                </div>
                @else
                <div class="col-md-6">
                    <div class="difficulty-card easy">
                        <div class="difficulty-badge">Moderate</div>
                        <h4>3 Days</h4>
                        <p>Standard Route - Classic 3-day itinerary with overnight at Miriakamba and Saddle huts.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="difficulty-card moderate">
                        <div class="difficulty-badge">Challenging</div>
                        <h4>4 Days</h4>
                        <p>Extended Route - 4-day climb with extra acclimatization and exploration time.</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- What's Included -->
        <div class="includes-section mt-5">
            <div class="section-header text-center mb-4">
                <h2>What's Included</h2>
            </div>
            <div class="includes-grid">
                <div class="include-item">
                    <i class="fas fa-user-check"></i>
                    <span>Professional WFR-Certified Guides</span>
                </div>
                <div class="include-item">
                    <i class="fas fa-users"></i>
                    <span>Porters & Mountain Chef</span>
                </div>
                <div class="include-item">
                    <i class="fas fa-utensils"></i>
                    <span>All Meals on Mountain</span>
                </div>
                <div class="include-item">
                    <i class="fas fa-campground"></i>
                    <span>Quality Tents & Equipment</span>
                </div>
                <div class="include-item">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <span>Park Entry Fees Included</span>
                </div>
                <div class="include-item">
                    <i class="fas fa-shuttle-van"></i>
                    <span>Airport Transfers</span>
                </div>
                <div class="include-item">
                    <i class="fas fa-hotel"></i>
                    <span>Hotel Before & After Climb</span>
                </div>
                <div class="include-item">
                    <i class="fas fa-first-aid"></i>
                    <span>Medical Check-ups Daily</span>
                </div>
                <div class="include-item">
                    <i class="fas fa-bottle-water"></i>
                    <span>Oxygen Supplies</span>
                </div>
                <div class="include-item">
                    <i class="fas fa-satellite-dish"></i>
                    <span>GPS Tracking</span>
                </div>
            </div>
        </div>

        <!-- Expert Opinion -->
        <div class="expert-section mt-5">
            <div class="expert-card">
                <div class="expert-content text-center">
                    <h3><i class="fas fa-quote-left"></i> Expert Advice</h3>
                    <p>Do not underestimate climbing {{ $mountainName }}. Proper acclimatization is the key to success. Choose a 7-8 day itinerary for the best chances of reaching the summit. Our experienced guides will monitor your health daily and ensure your safety throughout the journey.</p>
                    <p class="expert-name">BEST Safari Tanzania<br><small>Climbing Expedition Coordinator</small></p>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="cta-section mt-5">
            <div class="cta-content ">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <h2>Ready to Summit?</h2>
                        <p>Book your climbing adventure today and achieve your dream of reaching the roof of Africa!</p>
                        <div class="cta-buttons">
                            <a href="{{ url('/booking') }}" class="btn btn-green btn-lg">Book Your Climb</a>
                            <a href="{{ url('/contact') }}" class="btn btn-outline-white btn-lg">Get Custom Quote</a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <img src="{{ asset('images/ready-to-summit.webp') }}" alt="Ready to Summit?" class="img-fluid rounded-4 mt-4 mt-lg-0">
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
</section>


<style>
.intro-with-image-section .intro-text-content h2 {
    font-size: 2rem;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 20px;
}

.intro-with-image-section .intro-text-content p {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #555;
}

.intro-with-image-section .intro-image-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

.intro-with-image-section .intro-image-wrapper img {
    width: 100%;
    height: auto;
    display: block;
}

.quick-info-section .info-card {
    background: #fff;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.06);
    height: 100%;
}

.quick-info-section .info-card h3 {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 15px;
    color: #1a1a1a;
}

.quick-info-section .info-card h3 i {
    color: #63ab45;
    margin-right: 10px;
}

.quick-info-section .info-card p {
    color: #666;
    margin-bottom: 10px;
    line-height: 1.6;
}

.includes-section .includes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 16px;
}

.includes-section .include-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
}

.includes-section .include-item i {
    color: #63ab45;
    font-size: 1.2rem;
    width: 24px;
    text-align: center;
}

.includes-section .include-item span {
    font-size: 0.95rem;
    color: #333;
    font-weight: 500;
}

.expert-section .expert-card {
    background: linear-gradient(135deg, #1a4731 0%, #2d5a3d 100%);
    border-radius: 20px;
    padding: 50px 40px;
    color: #fff;
}

.expert-section .expert-content h3 {
    font-size: 1.5rem;
    margin-bottom: 20px;
    color: #fff;
}

.expert-section .expert-content h3 i {
    color: #8bc34a;
    margin-right: 10px;
}

.expert-section .expert-content p {
    font-size: 1.1rem;
    line-height: 1.8;
    opacity: 0.95;
    margin-bottom: 15px;
    color: #fff;
}

.expert-section .expert-content .expert-name {
    font-weight: 600;
    margin-top: 20px;
    color: #fff;
}

.expert-section .expert-content .expert-name small {
    opacity: 0.8;
    font-weight: 400;
}

.cta-section .cta-content {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    border-radius: 20px;
    padding: 60px 40px;
    color: #fff;
}

.cta-section .cta-content h2 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 15px;
    color: #fff;
}

.cta-section .cta-content p {
    font-size: 1.2rem;
    opacity: 0.95;
    margin-bottom: 30px;
    color: #fff;
}

.cta-section .cta-buttons {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
}

.cta-section .btn-outline-white {
    background: transparent;
    color: #fff;
    border: 2px solid #fff;
    padding: 14px 38px;
    font-weight: 600;
    border-radius: 30px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.cta-section .btn-outline-white:hover {
    background: rgba(255,255,255,0.15);
    color: #fff;
    transform: translateY(-2px);
}

@media (max-width: 991px) {
    .intro-with-image-section .intro-text-content h2 {
        font-size: 1.5rem;
    }
    
    .includes-section .includes-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .expert-section .expert-card {
        padding: 40px 20px;
    }
    
    .cta-section .cta-content h2 {
        font-size: 2rem;
    }
}

@media (max-width: 576px) {
    .includes-section .includes-grid {
        grid-template-columns: 1fr;
    }
    
    .why-climb-section .row > div {
        margin-bottom: 20px;
    }
    
    .cta-section .cta-buttons {
        flex-direction: column;
    }
    
    .cta-section .cta-buttons .btn {
        width: 100%;
    }
}
</style>

@endsection
