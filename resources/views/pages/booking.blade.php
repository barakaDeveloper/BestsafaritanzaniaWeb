@extends('layouts.app')

@section('title', 'Book Your Adventure - BEST Safari Tanzania')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
@endsection

@php
    $bookingHero = $selectedPackage ? $selectedPackage->imageUrl : ($selectedTour ? $selectedTour->imageUrl : asset('images/Destinations/serengeti-dest.jpeg'));
@endphp

@section('content')

<section class="page-hero-section" style="background-image: url('{{ $bookingHero }}');">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-3">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/packages') }}" class="text-white">Packages</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Booking</li>
                    </ol>
                </nav>
                <h1 class="page-hero-title">
                    @if($inquiryType === 'safari_booking')
                        Book Your Safari
                    @elseif($inquiryType === 'hiking_booking')
                        Book Your Climb
                    @else
                        Get a Quote
                    @endif
                </h1>
                <p class="page-hero-subtitle">
                    @if($selectedPackage || $selectedTour)
                        You're booking: {{ $selectedPackage?->title ?? $selectedTour?->title }}
                    @else
                        Tell us about your dream Tanzanian adventure
                    @endif
                </p>
            </div>
        </div>
    </div>
</section>

<div class="booking-section-wrapper">
    <div class="container">
        <div class="booking-layout">
            @if(session('success'))
                <div class="booking-alert booking-alert--success">
                    <div class="booking-alert-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    </div>
                    <div class="booking-alert-content">
                        <h4>Thank You!</h4>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <div class="booking-grid">
                <div class="booking-sidebar">
                    @if($selectedPackage || $selectedTour)
                        <div class="selected-package-card">
                            <div class="package-card-badge">
                                <span class="badge-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                </span>
                                {{ $selectedPackage ? 'Safari Package' : 'Hiking Tour' }}
                            </div>
                            
                            <div class="package-card-image">
                                @php
                                    $imageUrl = null;
                                    if($selectedPackage) {
                                        $imageUrl = $selectedPackage->imageUrl;
                                    } elseif($selectedTour) {
                                        $imageUrl = $selectedTour->imageUrl;
                                    }
                                @endphp
                                @if($imageUrl)
                                    <img src="{{ $imageUrl }}" alt="{{ $selectedPackage?->title ?? $selectedTour?->title }}">
                                @else
                                    <div class="placeholder-image">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="package-card-content">
                                <h3 class="package-card-title">{{ $selectedPackage?->title ?? $selectedTour?->title }}</h3>
                                
                                <div class="package-card-meta">
                                    @if($selectedPackage)
                                        @if($selectedPackage->duration_days)
                                            <div class="meta-item">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                                <span>{{ $selectedPackage->duration_days }} Days</span>
                                            </div>
                                        @endif
                                        @if($selectedPackage->price)
                                            <div class="meta-item">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                                                <span>From ${{ number_format($selectedPackage->price, 0) }}</span>
                                            </div>
                                        @endif
                                    @elseif($selectedTour)
                                        @if($selectedTour->duration_days)
                                            <div class="meta-item">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                                <span>{{ $selectedTour->duration_days }} Days</span>
                                            </div>
                                        @endif
                                        @if($selectedTour->group_price)
                                            <div class="meta-item">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                                                <span>From ${{ number_format($selectedTour->group_price, 0) }}</span>
                                            </div>
                                        @endif
                                    @endif
                                </div>

                                @if($selectedPackage && $selectedPackage->description)
                                    <p class="package-card-description">{{ Str::limit($selectedPackage->description, 150) }}</p>
                                @elseif($selectedTour && $selectedTour->overview)
                                    <p class="package-card-description">{{ Str::limit($selectedTour->overview, 150) }}</p>
                                @endif

                                @if($selectedPackage)
                                    <a href="{{ route('packages.show', $selectedPackage->slug) }}" class="package-card-link" target="_blank">
                                        View Full Details
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                                    </a>
                                @elseif($selectedTour)
                                    <a href="{{ route('hiking.show', [$selectedTour->mountain, $selectedTour->slug]) }}" class="package-card-link" target="_blank">
                                        View Full Details
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="selected-package-card selected-package-card--empty">
                            <div class="empty-card-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            </div>
                            <h3>No Package Selected</h3>
                            <p>Choose a package from our collection or fill out the form and we'll help you find the perfect adventure.</p>
                            <div class="empty-card-actions">
                                <a href="{{ url('/packages') }}" class="btn btn-outline-primary btn-sm">Browse Safari Packages</a>
                                <a href="{{ url('/hiking/kilimanjaro') }}" class="btn btn-outline-primary btn-sm">Browse Hiking Tours</a>
                            </div>
                        </div>
                    @endif

                    <div class="contact-info-card">
                        <h4>Need Immediate Assistance?</h4>
                        <div class="contact-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            <span>+255 789 123 456</span>
                        </div>
                        <div class="contact-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            <span>info@bestsafaritours.com</span>
                        </div>
                        <div class="contact-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span>Arusha, Tanzania</span>
                        </div>
                    </div>
                </div>

                <div class="booking-form-container">
                    <div class="booking-form-header">
                        <h2>Complete Your Booking Request</h2>
                        <p>Fill in your details and our team will get back to you within 24 hours with a personalized quote.</p>
                    </div>

                    <form class="booking-form" id="bookingForm" method="POST" action="{{ route('booking.submit') }}">
                        @csrf
                        
                        <input type="hidden" name="package_id" value="{{ $selectedPackage?->id }}">
                        <input type="hidden" name="hiking_tour_id" value="{{ $selectedTour?->id }}">
                        <input type="hidden" name="inquiry_type" value="{{ $inquiryType }}">
                        @if($selectedPackage)
                            <input type="hidden" name="package" value="{{ $selectedPackage->title }}">
                        @elseif($selectedTour)
                            <input type="hidden" name="package" value="{{ $selectedTour->title }}">
                        @endif

                        <div class="form-section">
                            <div class="form-section-title">
                                <span class="section-number">1</span>
                                Personal Information
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group half-width">
                                    <label for="name">Full Name <span class="required">*</span></label>
                                    <input type="text" name="name" id="name" placeholder="Enter your full name" required>
                                </div>
                                
                                <div class="form-group half-width">
                                    <label for="email">Email Address <span class="required">*</span></label>
                                    <input type="email" name="email" id="email" placeholder="your@email.com" required>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group half-width">
                                    <label for="phone">Phone / WhatsApp <span class="required">*</span></label>
                                    <input type="tel" name="phone" id="phone" placeholder="+255 XXX XXX XXX" required>
                                </div>
                                
                                <div class="form-group half-width">
                                    <label for="country">Country <span class="required">*</span></label>
                                    <select name="country" id="country" required>
                                        <option value="">Select your country</option>
                                        <option value="US">United States</option>
                                        <option value="UK">United Kingdom</option>
                                        <option value="DE">Germany</option>
                                        <option value="FR">France</option>
                                        <option value="IT">Italy</option>
                                        <option value="ES">Spain</option>
                                        <option value="NL">Netherlands</option>
                                        <option value="AU">Australia</option>
                                        <option value="CA">Canada</option>
                                        <option value="ZA">South Africa</option>
                                        <option value="KE">Kenya</option>
                                        <option value="TZ">Tanzania</option>
                                        <option value="OTHER">Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group half-width">
                                    <label for="preferred_contact_method">Preferred Contact Method</label>
                                    <select name="preferred_contact_method" id="preferred_contact_method">
                                        <option value="email">Email</option>
                                        <option value="whatsapp">WhatsApp</option>
                                        <option value="phone">Phone Call</option>
                                    </select>
                                </div>
                                
                                <div class="form-group half-width">
                                    <label for="referral_source">How did you hear about us?</label>
                                    <select name="referral_source" id="referral_source">
                                        <option value="">Select an option</option>
                                        <option value="google">Google Search</option>
                                        <option value="social_media">Social Media</option>
                                        <option value="friend">Friend/Recommendation</option>
                                        <option value="travel_blog">Travel Blog</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">
                                <span class="section-number">2</span>
                                Trip Details
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group third-width">
                                    <label for="adults_count">Adults <span class="required">*</span></label>
                                    <input type="number" name="adults_count" id="adults_count" min="1" value="2" required>
                                </div>
                                
                                <div class="form-group third-width">
                                    <label for="children_count">Children</label>
                                    <input type="number" name="children_count" id="children_count" min="0" value="0">
                                </div>
                                
                                <div class="form-group third-width">
                                    <label for="arrival_date">Preferred Arrival Date</label>
                                    <input type="date" name="arrival_date" id="arrival_date" min="{{ date('Y-m-d') }}">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group third-width">
                                    <label for="duration">Trip Duration (Days)</label>
                                    <input type="number" name="duration" id="duration" min="1" placeholder="e.g., 5" value="{{ $selectedPackage?->duration_days ?? $selectedTour?->duration_days }}">
                                </div>
                                
                                <div class="form-group third-width">
                                    <label for="package_select">Interested Package</label>
                                    <select name="package" id="package_select">
                                        <option value="">Select a package (optional)</option>
                                        @foreach($packages as $pkg)
                                            <option value="{{ $pkg->title }}" {{ $selectedPackage && $selectedPackage->id == $pkg->id ? 'selected' : '' }}>{{ $pkg->title }}</option>
                                        @endforeach
                                        @foreach($tours as $tour)
                                            <option value="{{ $tour->title }}" {{ $selectedTour && $selectedTour->id == $tour->id ? 'selected' : '' }}>{{ $tour->title }} ({{ $tour->mountain }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group half-width">
                                    <label>Budget Range ($)</label>
                                    <div class="budget-inputs-row">
                                        <div class="budget-input-box budget-input-min">
                                            <span class="budget-input-label">Min</span>
                                            <div class="budget-input-wrapper">
                                                <span class="budget-currency">$</span>
                                                <input type="number" id="budget_min" name="budget_min" min="500" max="20000" step="100" value="500" oninput="updateBudgetDisplay()">
                                            </div>
                                        </div>
                                        <div class="budget-separator">
                                            <span>to</span>
                                        </div>
                                        <div class="budget-input-box budget-input-max">
                                            <span class="budget-input-label">Max</span>
                                            <div class="budget-input-wrapper">
                                                <span class="budget-currency">$</span>
                                                <input type="number" id="budget_max" name="budget_max" min="500" max="50000" step="100" value="10000" oninput="updateBudgetDisplay()">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="budget-presets">
                                        <label class="preset-label">
                                            <input type="radio" name="budget_preset" value="500-2000" onchange="setBudgetFromPreset(500, 2000)">
                                            <span class="preset-btn">$500 - $2K</span>
                                        </label>
                                        <label class="preset-label">
                                            <input type="radio" name="budget_preset" value="2000-5000" onchange="setBudgetFromPreset(2000, 5000)">
                                            <span class="preset-btn">$2K - $5K</span>
                                        </label>
                                        <label class="preset-label">
                                            <input type="radio" name="budget_preset" value="5000-10000" onchange="setBudgetFromPreset(5000, 10000)">
                                            <span class="preset-btn">$5K - $10K</span>
                                        </label>
                                        <label class="preset-label">
                                            <input type="radio" name="budget_preset" value="10000-20000" onchange="setBudgetFromPreset(10000, 20000)">
                                            <span class="preset-btn">$10K+</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="form-group half-width">
                                    <label for="travel_style">Travel Style</label>
                                    <div class="travel-style-options">
                                        <label class="travel-style-option">
                                            <input type="radio" name="travel_style" value="luxury">
                                            <span class="style-card">
                                                <i class="bi bi-star-fill"></i>
                                                <span>Luxury</span>
                                                <small>5-star lodges</small>
                                            </span>
                                        </label>
                                        <label class="travel-style-option">
                                            <input type="radio" name="travel_style" value="mid-range">
                                            <span class="style-card">
                                                <i class="bi bi-hand-thumbs-up-fill"></i>
                                                <span>Mid-Range</span>
                                                <small>Comfortable</small>
                                            </span>
                                        </label>
                                        <label class="travel-style-option">
                                            <input type="radio" name="travel_style" value="budget">
                                            <span class="style-card">
                                                <i class="bi bi-wallet2"></i>
                                                <span>Budget</span>
                                                <small>Economy</small>
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title">
                                <span class="section-number">3</span>
                                Additional Information
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group full-width">
                                    <label for="selected_activities">Interested Activities</label>
                                    <div class="checkbox-group">
                                        <label class="checkbox-label">
                                            <input type="checkbox" name="selected_activities[]" value="game_drives">
                                            <span class="checkbox-custom"></span>
                                            Game Drives
                                        </label>
                                        <label class="checkbox-label">
                                            <input type="checkbox" name="selected_activities[]" value="walking_safari">
                                            <span class="checkbox-custom"></span>
                                            Walking Safari
                                        </label>
                                        <label class="checkbox-label">
                                            <input type="checkbox" name="selected_activities[]" value="mountain_climbing">
                                            <span class="checkbox-custom"></span>
                                            Mountain Climbing
                                        </label>
                                        <label class="checkbox-label">
                                            <input type="checkbox" name="selected_activities[]" value="cultural_tour">
                                            <span class="checkbox-custom"></span>
                                            Cultural Tour
                                        </label>
                                        <label class="checkbox-label">
                                            <input type="checkbox" name="selected_activities[]" value="beach_relaxation">
                                            <span class="checkbox-custom"></span>
                                            Beach Relaxation
                                        </label>
                                        <label class="checkbox-label">
                                            <input type="checkbox" name="selected_activities[]" value="hot_air_balloon">
                                            <span class="checkbox-custom"></span>
                                            Hot Air Balloon
                                        </label>
                                        <label class="checkbox-label">
                                            <input type="checkbox" name="selected_activities[]" value="photography">
                                            <span class="checkbox-custom"></span>
                                            Photography
                                        </label>
                                        <label class="checkbox-label">
                                            <input type="checkbox" name="selected_activities[]" value="bird_watching">
                                            <span class="checkbox-custom"></span>
                                            Bird Watching
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group half-width">
                                    <label for="is_visa_required">Do you need visa assistance?</label>
                                    <select name="is_visa_required" id="is_visa_required">
                                        <option value="">Not sure</option>
                                        <option value="1">Yes, please help</option>
                                        <option value="0">No, I have it sorted</option>
                                    </select>
                                </div>
                                
                                <div class="form-group half-width">
                                    <label for="has_airline_tickets">Do you already have flights?</label>
                                    <select name="has_airline_tickets" id="has_airline_tickets">
                                        <option value="">Not yet</option>
                                        <option value="1">Yes, flights booked</option>
                                        <option value="0">No, need help booking</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group half-width">
                                    <label for="airline_arrival_flight">Arrival Flight Number</label>
                                    <input type="text" name="airline_arrival_flight" id="airline_arrival_flight" placeholder="e.g., KLM 123">
                                </div>
                                
                                <div class="form-group half-width">
                                    <label for="airline_departure_flight">Departure Flight Number</label>
                                    <input type="text" name="airline_departure_flight" id="airline_departure_flight" placeholder="e.g., KLM 456">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group full-width">
                                    <label for="special_requirements">Special Requirements / Dietary Restrictions</label>
                                    <textarea name="special_requirements" id="special_requirements" rows="2" placeholder="Any dietary needs, mobility requirements, special occasions, etc."></textarea>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group full-width">
                                    <label for="message">Any additional questions or comments?</label>
                                    <textarea name="message" id="message" rows="3" placeholder="Tell us more about your dream adventure..."></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-section form-section--submit">
                            <div class="submit-info">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                <span>We respond within 24 hours</span>
                            </div>
                            
                            <button type="submit" class="submit-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                                Submit Booking Request
                            </button>
                            
                            <p class="submit-disclaimer">By submitting this form, you agree to our privacy policy and terms of service.</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function setBudgetFromPreset(min, max) {
    var minInput = document.getElementById('budget_min');
    var maxInput = document.getElementById('budget_max');
    if (minInput) minInput.value = min;
    if (maxInput) maxInput.value = max;
    updateBudgetDisplay();
}

function updateBudgetDisplay() {
    var minInput = document.getElementById('budget_min');
    var maxInput = document.getElementById('budget_max');
    if (minInput && maxInput) {
        var min = parseInt(minInput.value) || 500;
        var max = parseInt(maxInput.value) || 10000;
        if (min > max) {
            max = min;
            maxInput.value = max;
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Success alert auto-dismiss
    var successAlert = document.querySelector('.booking-alert--success');
    if (successAlert) {
        setTimeout(function() {
            successAlert.style.opacity = '0';
            successAlert.style.transform = 'translateY(-10px)';
            setTimeout(function() {
                successAlert.remove();
            }, 300);
        }, 5000);
    }
});
</script>
@endpush