@extends('layouts.app')

@section('title', 'About Us - BEST Safari Tanzania')
@section('meta_description', 'Learn about BEST Safari Tanzania, your trusted local experts for unforgettable African adventures since 2022.')

@section('content')
<!--====== Header Spacer ======-->
<div class="header-spacer"></div>

<!--====== Start Hero Section ======-->
<section class="page-hero-section" style="background-image: url('{{ asset('images/Destinations/tarangire-Np-dest-bg.jpg') }}');">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-3">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">About Us</li>
                    </ol>
                </nav>
                <h1 class="page-hero-title">About Us</h1>
                <p class="page-hero-subtitle">Discover Tanzania with BEST Safari Tanzania</p>
            </div>
        </div>
    </div>
</section>
<!--====== End Hero Section ======-->

<!--====== Start Introduction Section ======-->
<section class="intro-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center mb-5">
                <div class="section-heading">
                    <span class="sub-title">Welcome to BEST Safari Tanzania</span>
                    <h2 class="section-title">Your Trusted Local Experts for Unforgettable African Adventures</h2>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== End Introduction Section ======-->

<!--====== Start Why Choose Us Cards ======-->
<section class="why-choose-section py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h3 class="mb-4 fw-bold">Why Travel with BEST Safari Tanzania?</h3>
            </div>
        </div>
        <div class="row g-4">
            <!-- Card 1: Local Expertise -->
            <div class="col-md-4">
                <div class="feature-card h-100">
                    <div class="card-image" style="background-image: url('{{ asset('images/Local-Expertise.png') }}');"></div>
                    <div class="card-content">
                        <h4 class="card-title">Local Expertise</h4>
                        <p class="card-text">Born and raised in Tanzania, our guides offer unmatched knowledge of wildlife behavior, hidden gems, and cultural insights you won't find in guidebooks.</p>
                    </div>
                </div>
            </div>
            <!-- Card 2: Ethical & Sustainable -->
            <div class="col-md-4">
                <div class="feature-card h-100">
                    <div class="card-image" style="background-image: url('{{ asset('images/ecosystems.png') }}');"></div>
                    <div class="card-content">
                        <h4 class="card-title">Ethical & Sustainable</h4>
                        <p class="card-text">We prioritize low-impact tourism, support local communities, and partner with conservancies to protect Tanzania's pristine ecosystems and wildlife habitats.</p>
                    </div>
                </div>
            </div>
            <!-- Card 3: Customizable Tours -->
            <div class="col-md-4">
                <div class="feature-card h-100">
                    <div class="card-image" style="background-image: url('{{ asset('images/customized-safari.jpg') }}');"></div>
                    <div class="card-content">
                        <h4 class="card-title">Customizable Tours</h4>
                        <p class="card-text">From luxury lodges to adventurous camping, we craft personalized itineraries that match your travel style and bucket-list dreams for Tanzania wildlife.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== End Why Choose Us Cards ======-->

<!--====== Start Our Story Section ======-->
<section class="our-story-section py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="story-content">
                    <h2 class="mb-4 fw-bold">Our Tanzanian Roots</h2>
                    <p class="mb-4">Founded in Tanzania in 2022, BEST Safari Tanzania grew from a family passion for sharing Tanzania's wonders. Today, we're a team of certified guides, wildlife biologists, and hospitality experts dedicated to authentic, unforgettable safaris.</p>
                    <ul class="story-stats">
                        <li><span class="stat-number">10,000+</span><span class="stat-label">satisfied travelers since inception</span></li>
                        <li><span class="stat-number">98%</span><span class="stat-label">5-star Tripadvisor ratings</span></li>
                        <li><span class="stat-number">100%</span><span class="stat-label">Tanzanian-owned and operated</span></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="story-image" style="background-image: url('{{ asset('images/Lion-eating.jpg') }}');"></div>
            </div>
        </div>
    </div>
</section>
<!--====== End Our Story Section ======-->

<!--====== Start Values Cards Section ======-->
<section class="values-section py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="fw-bold mb-3">The BEST Safari Tanzania Difference</h2>
            </div>
        </div>
        
        <!-- First Row of Value Cards -->
        <div class="row g-4 mb-4">
            <!-- Value Card 1 -->
            <div class="col-md-4">
                <div class="value-card h-100">
                    <div class="value-card-body text-center">
                        <div class="value-icon mb-3">
                            <i class="fas fa-gem text-warning"></i>
                        </div>
                        <h4 class="value-title mb-3">Premium Value Guarantee</h4>
                        <p class="value-text mb-3">We optimize every dollar for unforgettable experiences:</p>
                        <ul class="value-list text-start">
                            <li>Exclusive lodge partnerships for VIP upgrades</li>
                            <li>All park fees & conservation levies included</li>
                            <li>No hidden charges - full cost transparency</li>
                        </ul>
                        <p class="value-quote mt-auto">"Our clients save 15-20% vs. booking elements separately"</p>
                    </div>
                </div>
            </div>
            
            <!-- Value Card 2 -->
            <div class="col-md-4">
                <div class="value-card h-100">
                    <div class="value-card-body text-center">
                        <div class="value-icon mb-3">
                            <i class="fas fa-puzzle-piece text-warning"></i>
                        </div>
                        <h4 class="value-title mb-3">Your Vision, Our Expertise</h4>
                        <p class="value-text mb-3">Tailor-made itineraries featuring:</p>
                        <ul class="value-list text-start">
                            <li>Private guide or group tour options</li>
                            <li>Flexible pacing (adventure or leisure focus)</li>
                            <li>Special interest add-ons (photography, birding, etc.)</li>
                        </ul>
                        <p class="value-quote mt-auto">"87% of our safaris are completely customized"</p>
                    </div>
                </div>
            </div>
            
            <!-- Value Card 3 -->
            <div class="col-md-4">
                <div class="value-card h-100">
                    <div class="value-card-body text-center">
                        <div class="value-icon mb-3">
                            <i class="fas fa-leaf text-warning"></i>
                        </div>
                        <h4 class="value-title mb-3">Ethical & Sustainable</h4>
                        <p class="value-text mb-3">Travel with purpose through our:</p>
                        <ul class="value-list text-start">
                            <li>Carbon-neutral safari vehicles</li>
                            <li>Fair wage guarantee for all staff</li>
                            <li>5% of profits funding local schools</li>
                        </ul>
                        <p class="value-quote mt-auto">"Certified by Sustainable Tanzania Tourism Initiative"</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Second Row of Value Cards -->
        <div class="row g-4">
            <!-- Value Card 4 -->
            <div class="col-md-4">
                <div class="value-card h-100">
                    <div class="value-card-body text-center">
                        <div class="value-icon mb-3">
                            <i class="fas fa-credit-card text-warning"></i>
                        </div>
                        <h4 class="value-title mb-3">Stress-Free Payments</h4>
                        <p class="value-text mb-3">Designed for your convenience:</p>
                        <ul class="value-list text-start">
                            <li>Secure online payment portal</li>
                            <li>Installment plans available</li>
                            <li>No-surprise cancellation policy</li>
                        </ul>
                        <p class="value-quote mt-auto">"0% deposit required until 30 days before travel"</p>
                    </div>
                </div>
            </div>
            
            <!-- Value Card 5 -->
            <div class="col-md-4">
                <div class="value-card h-100">
                    <div class="value-card-body text-center">
                        <div class="value-icon mb-3">
                            <i class="fas fa-flag text-warning"></i>
                        </div>
                        <h4 class="value-title mb-3">Authentic Local Insight</h4>
                        <p class="value-text mb-3">Born from Tanzanian roots:</p>
                        <ul class="value-list text-start">
                            <li>100% locally owned and operated</li>
                            <li>Direct community partnerships</li>
                            <li>Exclusive access to cultural experiences</li>
                        </ul>
                        <p class="value-quote mt-auto">"Recommended by Tanzania Tourist Board since 2023"</p>
                    </div>
                </div>
            </div>
            
            <!-- Value Card 6 -->
            <div class="col-md-4">
                <div class="value-card h-100">
                    <div class="value-card-body text-center">
                        <div class="value-icon mb-3">
                            <i class="fas fa-life-ring text-warning"></i>
                        </div>
                        <h4 class="value-title mb-3">End-to-End Support</h4>
                        <p class="value-text mb-3">We're with you at every step:</p>
                        <ul class="value-list text-start">
                            <li>Dedicated trip coordinator</li>
                            <li>24/7 emergency response team</li>
                            <li>Post-trip follow-up service</li>
                        </ul>
                        <p class="value-quote mt-auto">"Average query response time: 2.3 hours"</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== End Values Cards Section ======-->

<!--====== Start Partners Section ======-->
<section class="partners-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-4">
                <h3 class="fw-bold">Proudly Partnered With:</h3>
            </div>
        </div>
        <div class="row justify-content-center align-items-center g-4">
            <div class="col-6 col-md-3 text-center">
                <img src="{{ asset('images/Tanzania_Tourist_Board.jpg') }}" alt="Tanzania Tourist Board Certified" class="partner-logo img-fluid">
            </div>
            <div class="col-6 col-md-3 text-center">
                <img src="{{ asset('images/tanzania_national_parks_authority.jpeg') }}" alt="Tanzania National Parks Authority Certified" class="partner-logo img-fluid">
            </div>
            <div class="col-6 col-md-3 text-center">
                <img src="{{ asset('images/tato-certified.webp') }}" alt="Tanzania Adventure Tour Operators Association Certified" class="partner-logo img-fluid">
            </div>
        </div>
    </div>
</section>
<!--====== End Partners Section ======-->

@endsection
