@extends('layouts.app')

<?php
/** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Destination> $destinations */
/** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Package> $packages */
/** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Category> $categories */
/** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Post> $blog_posts */
?>

@section('title', 'BEST Safari Tanzania - Unforgettable Safari Adventures & Beach Holidays')

@section('meta_description', 'Discover Tanzania with BEST Safari Tanzania. Experience the Great Migration in Serengeti, wildlife safaris, Ngorongoro Crater, and pristine Zanzibar beaches. Book your adventure today!')

@section('meta_keywords', 'Tanzania safari, Serengeti safari, Ngorongoro Crater, Tarangire, Zanzibar, wildlife tour, beach holiday, African safari, Tanzania travel')

@section('meta')
    <meta property="og:type" content="website">
    <meta property="og:title" content="BEST Safari Tanzania - Unforgettable Safari Adventures & Beach Holidays">
    <meta property="og:image" content="{{ asset('images/HERO.webp') }}">
@endsection

@section('content')
<!--====== Header Spacer ======-->
<div class="header-spacer"></div>

<!--====== Start Hero Section ======-->
<section class="hero-wrapper-three">

    <!--=== Hero Slider ===-->
    <div class="hero-slider-three">

        <!--=== Single Slider 1 ===-->
        <div class="single-slider">
            <div class="image-layer" style="background-image: url('{{ asset('images/HERO.webp') }}');"></div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="hero-content">
                            <span class="sub-title">Welcome to BEST Safari Tanzania</span>
                            <h1>Discover the Adventure, Heritage &amp; Wildlife</h1>
                            <p>Experience the wonders of Tanzania with expert guides, unforgettable safaris, and pristine beaches.</p>
                            <div class="hero-button">
                                <a href="{{ url('/packages') }}" class="main-btn primary-btn">Explore Safaris <i class="fas fa-paper-plane"></i></a>
                                <a href="{{ url('/about') }}" class="main-btn secondary-btn">Learn More <i class="fas fa-paper-plane"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--=== Single Slider 2 ===-->
        <div class="single-slider">
            <div class="image-layer" style="background-image: url('{{ asset('images/Leopard.jpg') }}');"></div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="hero-content">
                            <span class="sub-title">Experience the Wild</span>
                            <h1>Safari Adventures &amp; Beach Holidays</h1>
                            <p>Witness the Great Migration and relax on Zanzibar's pristine shores.</p>
                            <div class="hero-button">
                                <a href="{{ url('/packages') }}" class="main-btn primary-btn">Explore Safaris <i class="fas fa-paper-plane"></i></a>
                                <a href="{{ url('/contact') }}" class="main-btn secondary-btn">Contact Us <i class="fas fa-paper-plane"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--=== Single Slider 3 ===-->
        <div class="single-slider">
            <div class="image-layer" style="background-image: url('{{ asset('placesmages/zanzibar-place.jpg') }}');"></div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="hero-content">
                            <span class="sub-title">Tanzania Awaits</span>
                            <h1>Your Paradise Destination</h1>
                            <p>From Kilimanjaro to Zanzibar, discover Tanzania's breathtaking destinations.</p>
                            <div class="hero-button">
                                <a href="{{ url('/destinations') }}" class="main-btn primary-btn">View Destinations <i class="fas fa-paper-plane"></i></a>
                                <a href="{{ url('/booking') }}" class="main-btn secondary-btn">Book Now <i class="fas fa-paper-plane"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--=== Single Slider 4 ===-->
        <div class="single-slider">
            <div class="image-layer" style="background-image: url('{{ asset('placesmages/serengeti-great-migration.jpeg') }}');"></div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="hero-content">
                            <span class="sub-title">The Great Migration</span>
                            <h1>Witness Nature's Greatest Spectacle</h1>
                            <p>See millions of wildebeest cross the Serengeti plains in an unforgettable journey.</p>
                            <div class="hero-button">
                                <a href="{{ url('/packages') }}" class="main-btn primary-btn">View Packages <i class="fas fa-paper-plane"></i></a>
                                <a href="{{ url('/contact') }}" class="main-btn secondary-btn">Get Quote <i class="fas fa-paper-plane"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
 
    <div class="hero-arrows" aria-label="Slider navigation"></div>

</section>
<!--====== End Hero Section ======-->

<!--====== Start Features Section ======-->
<section class="features-section pt-100 pb-50">
    <div class="container">
        <div class="row align-items-xl-center">
            <div class="col-xl-5">
                <!--=== Features Content Box ===-->
                <div class="features-content-box pr-lg-70 mb-50">
                    <!--=== Section Title ===-->
                    <div class="section-title mb-30">
                        <span class="sub-title">Welcome to BEST Safari Tanzania</span>
                        <h2>It's Time to Start Your Adventure</h2>
                    </div>
                    <p class="mb-30">Experience the wonders of Tanzania with BEST Safari Tanzania. Explore the iconic Serengeti, marvel at the Ngorongoro Crater, and relax on Zanzibar's pristine beaches. Whether you're on a thrilling wildlife safari or soaking up the sun, our tailored adventures promise unforgettable moments.</p>
                    <a href="{{ url('/packages') }}" class="main-btn filled-btn">Search Your Safari<i class="far fa-paper-plane"></i></a>
                </div>
            </div>
            <div class="col-xl-7">
                <div class="features-item-area mb-20">
                    <div class="row pl-lg-70">
                        <div class="col-md-6">
                            <div class="fancy-icon-box-two mb-30">
                                <div class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2z"/><path d="M13 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-9"/></svg>
                                </div>
                                <div class="text">
                                    <h3 class="title">Camping Safari</h3>
                                    <p>Experience nature's wonders with our immersive outdoor exploration tours across Tanzania's national parks.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="fancy-icon-box-two mb-30">
                                <div class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2Z"/><path d="m9 16 .348-.24c1.465-1.013 3.84-1.013 5.304 0L15 16"/><path d="M8 7h.01"/><path d="M16 7h.01"/><path d="M12 7h.01"/><path d="M12 11h.01"/><path d="M16 11h.01"/><path d="M8 11h.01"/><path d="M10 22v-6.5m4 0V22"/></svg>
                                </div>
                                <div class="text">
                                    <h3 class="title">Lodge Safari</h3>
                                    <p>Discover wildlife up close on our unforgettable Lodge Safaris with comfortable accommodations.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="fancy-icon-box-two mb-30">
                                <div class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                </div>
                                <div class="text">
                                    <h3 class="title">Zanzibar Beach</h3>
                                    <p>Discover the best of adventure with our exclusive Zanzibar Beach Holiday packages.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="fancy-icon-box-two mb-30">
                                <div class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m8 3 4 8 5-5 5 15H2L8 3z"/></svg>
                                </div>
                                <div class="text">
                                    <h3 class="title">Mountain Climbing</h3>
                                    <p>Challenge yourself and discover the thrill of summiting majestic peaks like Kilimanjaro.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Features Section ======-->

<!--====== Start About Section ======-->
<section class="about-section mt-3 mb-3">
    <div class="container">
        <div class="row align-items-xl-center">
            <div class="col-lg-6">
                <div class="about-image-box mb-50">
                    <img src="{{ asset('images/Migration.jpeg') }}" class="rounded-2" alt="About Image">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-content-box text-dark pl-lg-40 mb-50">
                    <div class="section-title mb-30">
                        <span class="sub-title">About Company</span>
                        <h2>We're Number 1 Safari Travel Company in Tanzania</h2>
                    </div>
                    <p class="mb-30">BEST Safari Tanzania invites you to experience the unparalleled beauty and adventure that Tanzania offers. From the vast plains of the Serengeti to the awe-inspiring Ngorongoro Crater, and the serene beaches of Zanzibar, we curate unforgettable experiences that combine wildlife, culture, and relaxation.</p>
                    <p class="mb-30">Whether you're seeking a thrilling safari adventure or a peaceful retreat by the ocean, BEST Safari Tanzania provides personalized tours that cater to your every desire.</p>
                    <a href="{{ url('/booking') }}" class="main-btn primary-btn">Book With Us<i class="fas fa-paper-plane"></i></a>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End About Section ======-->

<!--====== Start Fun Section ======-->
<section class="fun-section">
    <div class="container">
        <div class="fun-wrapper pt-60 pb-20">
            <div class="row">
                <div class="col-lg-3 col-sm-6">
                    <div class="single-counter-item-two mb-30">
                        <div class="inner-counter text-center">
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                            </div>
                            <div class="content text-white">
                                <h2 class="number"><span class="count">5000</span>+</h2>
                                <p>Happy Travelers</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="single-counter-item-two mb-30">
                        <div class="inner-counter text-center">
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2z"/></svg>
                            </div>
                            <div class="content text-white">
                                <h2 class="number"><span class="count">150</span>+</h2>
                                <p>Safari Tours</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="single-counter-item-two mb-30">
                        <div class="inner-counter text-center">
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            </div>
                            <div class="content text-white">
                                <h2 class="number"><span class="count">99</span>%</h2>
                                <p>Positive Reviews</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="single-counter-item-two mb-30">
                        <div class="inner-counter text-center">
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                            </div>
                            <div class="content text-white">
                                <h2 class="number"><span class="count">15</span>+</h2>
                                <p>Years Experience</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Fun Section ======-->

<!--====== Start Packages Section ======-->
<section class="we-section pt-100 pb-50 mt-3 mb-3">
    <div class="container">
        <div class="row align-items-xl-center">
            <div class="col-xl-6 order-2 order-xl-1">
                <div class="we-two_image-box mb-20">
                    <div class="row align-items-end">
                        <div class="col-md-6">
                            <div class="we-image mb-30">
                                <img src="{{ asset('images/Destinations/Impala.jpg') }}" alt="we Image">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="we-image mb-30">
                                <img src="{{ asset('images/Leopard.jpg') }}" alt="we Image">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="we-image mb-30 pr-lg-30 text-md-end">
                                <img src="{{ asset('images/Destinations/Lake-natron-dest-bg.jpg') }}" alt="we Image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 order-1 order-xl-2">
                <div class="we-content-box pl-lg-50 mb-10">
                    <div class="section-title mb-30">
                        <span class="sub-title">Safari Packages</span>
                        <h2>Great Opportunity For Safari &amp; Adventure</h2>
                    </div>
                    <div class="features-list_one">
                        <div class="single-features-list mb-40">
                            <div class="icon-inner d-flex align-items-center">
                                <div class="icon-check"><i class="fas fa-badge-check"></i></div>
                                <div class="icon border"><i class="fa-solid fa-binoculars text-dark"></i></div>
                            </div>
                            <div class="content">
                                <h4>Safety First Always</h4>
                                <p>Your safety is our top priority. Our experienced guides ensure a secure and memorable safari experience.</p>
                            </div>
                        </div>
                        <div class="single-features-list mb-40">
                            <div class="icon-inner d-flex align-items-center">
                                <div class="icon-check"><i class="fas fa-badge-check"></i></div>
                                <div class="icon border"><i class="fa-solid fa-dollar-sign text-dark"></i></div>
                            </div>
                            <div class="content">
                                <h4>Best Price Guarantee</h4>
                                <p>Get the most competitive prices for your dream safari without compromising on quality.</p>
                            </div>
                        </div>
                        <div class="single-features-list mb-40">
                            <div class="icon-inner d-flex align-items-center">
                                <div class="icon-check"><i class="fas fa-badge-check"></i></div>
                                <div class="icon border"><i class="fa-solid fa-passport text-dark"></i></div>
                            </div>
                            <div class="content">
                                <h4>Expert Local Guides</h4>
                                <p>Our knowledgeable local guides provide insights into Tanzania's wildlife, culture, and history.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== End What We Section ======-->

<!--====== Start Popular Packages Section ======-->
<section class="gallery-section-two pb-100 mt-3 mb-3">
    <div class="container">
        <div class="row justify-content-center pb-4">
            <div class="col-xl-7">
                <div class="section-title text-center mb-50">
                    <span class="sub-title">Safari Tour Packages</span>
                    <h2>Favorite and Popular Safari Tour Packages</h2>
                </div>
            </div>
        </div>
        <div class="slider-active-3-item-dot">
            @forelse($packages->take(6) as $p)
            <div class="single-gallery-item-two">
                <div class="img-holder">
                    @php
                        $packageImage = $p->image ?? '';
                        if (!empty($packageImage)) {
                            if (str_starts_with($packageImage, 'packages/')) {
                                $packageImage = 'storage/' . $packageImage;
                            } elseif (!str_starts_with($packageImage, 'images/') && !str_starts_with($packageImage, 'storage/')) {
                                $packageImage = 'storage/packages/' . $packageImage;
                            }
                        }
                        if (empty($packageImage)) {
                            $packageImage = 'images/Destinations/serengeti-great-migration.jpeg';
                        }
                    @endphp
                    <img src="{{ asset($packageImage) }}" alt="{{ $p->title }}">
                    @if($p->price)
                    <span class="price-badge text-white">${{ number_format((float)$p->price, 0) }} /person</span>
                    @endif
                </div>
                <div class="content" style="background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 60%, transparent 100%); padding: 20px 15px 15px; border-radius: 0 0 10px 10px;">
                    <h3 class="title text-white">{{ $p->title }}</h3>
                    @if($p->duration)
                    <p class="duration text-white"><i class="far fa-clock text-white"></i> {{ $p->duration }}</p>
                    @endif
                    <a href="{{ route('packages.show', $p->id) }}" class="btn-link text-white" style="font-size: 0.9rem; color: #ffffff !important; border: 2px solid #4caf50; padding: 8px 16px; border-radius: 25px; display: inline-block; text-decoration: none;">View Safari <i class="fas fa-long-arrow-right ms-1" style="color: #ffffff !important;"></i></a>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p>No packages available at the moment. Please check back soon!</p>
            </div>
            @endforelse
        </div>
        <div class="row justify-content-center mt-4">
            <div class="col-md-12 text-center">
                <a href="{{ url('/packages') }}" class="main-btn primary-btn" style="background-color: #4caf50; border-color: #4caf50;">View All Safari Packages <i class="fas fa-paper-plane"></i></a>
            </div>
        </div>
    </div>
</section>
<!--====== End Gallery Section ======-->


<!--====== Start CTA Section ======-->
<section class="cta-bg overlay bg_cover pt-150 pb-150" style="background-image: url('{{ asset('images/Migration.jpeg') }}');">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-7 col-lg-8">
                <div class="cta-content-box text-white">
                    <h2 class="mb-35">Ready to Travel With Real Safari Adventure and Enjoy Natural Beauty</h2>
                    <a href="{{ url('/booking') }}" class="main-btn secondary-btn">Check Availability<i class="far fa-paper-plane"></i></a>
                </div>
            </div>
            <div class="col-xl-5 col-lg-4">
                <div class="play-box text-center">
                    <a href="{{ asset('video/Serengeti National Park Tanzania_1080p.mp4') }}" class="video-popup"><i class="fas fa-play"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== End CTA Section ======-->

<!--====== Start Destinations Section ======-->
<section class="service-section pt-100 pb-60 mt-3 mb-3">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7">
                <div class="section-title text-center mb-50">
                    <span class="sub-title">Popular Destinations</span>
                    <h2>Amazing Adventure Safari Destinations</h2>
                </div>
            </div>
        </div>
        <div class="slider-active-3-item">
            @forelse($featured as $item)
            <div class="single-service-item-three mb-40">
                <div class="content">
                    <h3 class="title"><a href="{{ route('destinations.show', $item->id) }}">{{ $item->name }}</a></h3>
                    <p>{{ Str::limit($item->excerpt ?? 'Discover the beauty of ' . $item->name, 100) }}</p>
                    @php
                        $imagePath = $item->image;
                        if (str_starts_with($imagePath, 'destinations') || str_starts_with($imagePath, './destinations')) {
                            $imageUrl = asset('storage/' . ltrim($imagePath, './'));
                        } elseif ($imagePath) {
                            $imageUrl = asset(ltrim($imagePath, './'));
                        } else {
                            $imageUrl = asset('images/Destinations/arusha-national-park.jpg');
                        }
                    @endphp
                    <img src="{{ $imageUrl }}" alt="{{ $item->name }}">
                    <div class="explore-btn">
                        <a href="{{ route('destinations.show', $item->id) }}" class="btn-link py-2 px-4 text-white" style="background-color: #4caf50 !important; border-radius: 30px;">Read More<i class="fas fa-long-arrow-right ms-2 mt-2 text-white"></i></a>
                    </div>
                    <div class="meta">
                        <span class="icon"><i class="fa-solid fa-paw" style="color: #4caf50 !important;"></i></span>
                        <span class="icon"><i class="fa-solid fa-tent" style="color: #4caf50 !important;"></i></span>
                        <span class="icon"><i class="fa-solid fa-hotel" style="color: #4caf50 !important;"></i></span>
                        <span class="rate border text-dark pe-2 rounded"><i class="fas fa-star p-2" style="color: orange !important;"></i>4.9</span>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p>No destinations found. Please add destinations from the admin panel.</p>
            </div>
            @endforelse
        </div>
        <div class="row justify-content-center mt-4">
            <div class="col-auto">
                <a href="{{ route('destinations.index') }}" class="main-btn" style="border: 2px solid #4caf50; border-radius: 30px; color: #4caf50;">View All Destinations <i class="fas fa-long-arrow-right ms-2" style="color: #4caf50;"></i></a>
            </div>
        </div>
    </div>
</section>
<!--====== End Service Section ======-->

<!--====== Start Testimonial Section ======-->
<section class="testimonial-section bg_cover pt-100 pb-100" style="background-image: url('{{ asset('images/testimonial-bg.jpg') }}');">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7">
                <div class="section-title text-center text-white mb-60">
                    <span class="sub-title">Testimonials</span>
                    <h2>What Our Travelers Say About Our Tour Services</h2>
                </div>
            </div>
        </div>
        <!--=== Testimonial Slider wrapper — arrows injected here ===-->
        <div class="testimonial-slider-wrapper">
            <div class="testimonial-arrows-wrap">
                {{-- Slick injects arrows into .testimonial-arrows-wrap via appendArrows --}}
            </div>
            <div class="testimonial-slider">
                <div class="gw-testimonial-item-two ms-2 me-2 px-3 py-3">
                    <div class="testimonial-inner-content">
                        <div class="quote-rating-box">
                            <div class="icon"><img src="{{ asset('images/quote.png') }}" alt="quote icon"></div>
                            <div class="ratings-box">
                                <h4>Quality Services</h4>
                                <ul class="ratings">
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                </ul>
                            </div>
                        </div>
                        <p>Our safari with BEST Safari Tanzania was truly magical. From the Serengeti to Zanzibar, every detail was perfectly planned. A trip of a lifetime.</p>
                        <div class="author-thumb-title">
                            <div class="author-thumb"><img src="{{ asset('images/profile_1.jpg') }}" alt="Author Image"></div>
                            <div class="author-title">
                                <h3 class="title">Sarah Johnson</h3>
                                <p class="position">From UK</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gw-testimonial-item-two ms-2 me-2 px-3 py-3">
                    <div class="testimonial-inner-content">
                        <div class="quote-rating-box">
                            <div class="icon"><img src="{{ asset('images/quote.png') }}" alt="quote icon"></div>
                            <div class="ratings-box">
                                <h4>Quality Services</h4>
                                <ul class="ratings">
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                </ul>
                            </div>
                        </div>
                        <p>BEST Safari Tanzania exceeded our expectations. The wildlife, the landscapes, and the personalized service made it an unforgettable experience.</p>
                        <div class="author-thumb-title">
                            <div class="author-thumb"><img src="{{ asset('images/profile_5.jpg') }}" alt="Author Image"></div>
                            <div class="author-title">
                                <h3 class="title">David J.</h3>
                                <p class="position">From USA</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gw-testimonial-item-two ms-2 me-2 px-3 py-3">
                    <div class="testimonial-inner-content">
                        <div class="quote-rating-box">
                            <div class="icon"><img src="{{ asset('images/quote.png') }}" alt="quote icon"></div>
                            <div class="ratings-box">
                                <h4>Quality Services</h4>
                                <ul class="ratings">
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                </ul>
                            </div>
                        </div>
                        <p>Incredible journey! The guides were knowledgeable, the lodges were stunning, and the attention to detail was remarkable. Tanzania is breathtaking.</p>
                        <div class="author-thumb-title">
                            <div class="author-thumb"><img src="{{ asset('images/profile_3.jpg') }}" alt="Author Image"></div>
                            <div class="author-title">
                                <h3 class="title">Michael G</h3>
                                <p class="position">From Germany</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="gw-testimonial-item-two ms-2 me-2 px-3 py-3">
                    <div class="testimonial-inner-content">
                        <div class="quote-rating-box">
                            <div class="icon"><img src="{{ asset('images/quote.png') }}" alt="quote icon"></div>
                            <div class="ratings-box">
                                <h4>Quality Services</h4>
                                <ul class="ratings">
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                </ul>
                            </div>
                        </div>
                        <p>BEST Safari Tanzania crafted the perfect itinerary for us. We saw the Big Five, experienced local culture, and relaxed in Zanzibar. A flawless adventure.</p>
                        <div class="author-thumb-title">
                            <div class="author-thumb"><img src="{{ asset('images/profile_2.jpg') }}" alt="Author Image"></div>
                            <div class="author-title">
                                <h3 class="title">Emily C</h3>
                                <p class="position">From Spain</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== End Testimonial Section ======-->

<!--====== Start Blog Section ======-->
<section class="blog-section pt-100 pb-60 mt-3 mb-3">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="section-title text-center mb-45">
                    <span class="sub-title">News &amp; Blog</span>
                    <h2>Amazing News &amp; Blog For Every Single Update</h2>
                </div>
            </div>
        </div>
        <div class="row">
            @forelse($blog_posts ?? [] as $post)
            @php /** @var \App\Models\Post $post */ @endphp
            <div class="col-md-6 col-lg-4">
                <div class="single-blog-post-three mb-40">
                    <div class="post-thumbnail">
                        @if($post->featured_image)
                            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}">
                        @else
                            <img src="{{ asset('images/Migration.jpeg') }}" alt="{{ $post->title }}">
                        @endif
                        <div class="post-date">
                            <span>{{ $post->published_at?->format('d') }}</span>
                            <span>{{ $post->published_at?->format('M') }}</span>
                        </div>
                    </div>
                    <div class="post-content">
                        <div class="post-meta">
                            <span><i class="far fa-user"></i>By Admin</span>
                            <span><i class="far fa-eye"></i>{{ $post->views }} views</span>
                        </div>
                        <h3 class="title">
                            <a href="{{ route('blog.show', $post->slug) }}">{{ Str::limit($post->title, 60) }}</a>
                        </h3>
                        <p>{{ Str::limit(strip_tags($post->excerpt ?: $post->content), 100) }}</p>
                        <a href="{{ route('blog.show', $post->slug) }}" class="btn-link">Read More<i class="fas fa-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            @empty
            @endforelse
        </div>
    </div>
</section><!--====== End Blog Section ======-->

<!--====== Start FAQ Section ======-->
<section class="faq-section mt-3 mb-3">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7">
                <div class="section-title text-center mb-50">
                    <span class="sub-title">Got Questions?</span>
                    <h2>Frequently Asked Questions</h2>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="faq-accordion" id="faqAccordion">

                    <!--=== FAQ Item 1 ===-->
                    <div class="faq-item">
                        <button class="faq-question" data-target="faq1">
                            <span>What is the best time to go on a safari in Tanzania?</span>
                            <i class="fas fa-plus faq-icon"></i>
                        </button>
                        <div class="faq-answer" id="faq1">
                            <p>The best time for a Tanzania safari is during the dry seasons: June to October and January to February. During these months, wildlife concentrates around water sources making game viewing excellent. The Great Migration in the Serengeti typically peaks between July and September.</p>
                        </div>
                    </div>

                    <!--=== FAQ Item 2 ===-->
                    <div class="faq-item">
                        <button class="faq-question" data-target="faq2">
                            <span>How many days do I need for a Tanzania safari?</span>
                            <i class="fas fa-plus faq-icon"></i>
                        </button>
                        <div class="faq-answer" id="faq2">
                            <p>We recommend a minimum of 5–7 days to experience the highlights of Tanzania's national parks. A 7–10 day itinerary allows you to explore the Serengeti, Ngorongoro Crater, and Tarangire comfortably. Adding Zanzibar for a beach extension requires 3–4 more days.</p>
                        </div>
                    </div>

                    <!--=== FAQ Item 3 ===-->
                    <div class="faq-item">
                        <button class="faq-question" data-target="faq3">
                            <span>What is included in your safari packages?</span>
                            <i class="fas fa-plus faq-icon"></i>
                        </button>
                        <div class="faq-answer" id="faq3">
                            <p>Our packages typically include airport transfers, accommodation (lodge or tented camp), all park entrance fees, game drives with an experienced guide, meals as specified, and a 4WD safari vehicle. International flights and travel insurance are not included unless stated.</p>
                        </div>
                    </div>

                    <!--=== FAQ Item 4 ===-->
                    <div class="faq-item">
                        <button class="faq-question" data-target="faq4">
                            <span>Do I need a visa to visit Tanzania?</span>
                            <i class="fas fa-plus faq-icon"></i>
                        </button>
                        <div class="faq-answer" id="faq4">
                            <p>Most nationalities require a visa to enter Tanzania. You can obtain a single-entry tourist visa on arrival at Kilimanjaro (JRO) and Dar es Salaam (DAR) airports, or conveniently apply online via the Tanzania e-Visa portal before your trip. We recommend applying in advance to avoid airport queues.</p>
                        </div>
                    </div>

                    <!--=== FAQ Item 5 ===-->
                    <div class="faq-item">
                        <button class="faq-question" data-target="faq5">
                            <span>Is Tanzania safe for tourists?</span>
                            <i class="fas fa-plus faq-icon"></i>
                        </button>
                        <div class="faq-answer" id="faq5">
                            <p>Tanzania is considered one of the safest safari destinations in Africa. The national parks and popular tourist areas are well-managed and secure. As with any international travel, we advise standard precautions and recommend purchasing comprehensive travel insurance before departure.</p>
                        </div>
                    </div>

                    <!--=== FAQ Item 6 ===-->
                    <div class="faq-item">
                        <button class="faq-question" data-target="faq6">
                            <span>Can I customise my safari itinerary?</span>
                            <i class="fas fa-plus faq-icon"></i>
                        </button>
                        <div class="faq-answer" id="faq6">
                            <p>Absolutely! All our packages are fully customisable. Whether you prefer a private luxury lodge experience, a budget camping safari, or a mix of bush and beach, our team will tailor every detail — parks visited, accommodation style, duration, and activities — to match your preferences and budget.</p>
                        </div>
                    </div>

                </div><!-- /.faq-accordion -->

                <div class="text-center mt-40">
                    <p class="faq-cta-text">Still have questions? We're happy to help.</p>
                    <a href="{{ url('/contact') }}" class="main-btn primary-btn">Contact Us <i class="fas fa-paper-plane"></i></a>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End FAQ Section ======-->

@endsection

@section('scripts_extra')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================================
       HERO SLIDER
    ===================================================== */
    if ($('.hero-slider-three').length) {
        $('.hero-slider-three').slick({
            slidesToShow   : 1,
            slidesToScroll : 1,
            autoplay       : true,
            autoplaySpeed  : 6000,
            speed          : 1000,
            fade           : true,
            cssEase        : 'linear',
            arrows         : true,
            appendArrows   : $('.hero-arrows'),
            prevArrow      : '<button class="slick-arrow slick-prev" aria-label="Previous slide"><i class="fas fa-chevron-up"></i></button>',
            nextArrow      : '<button class="slick-arrow slick-next" aria-label="Next slide"><i class="fas fa-chevron-down"></i></button>',
            dots           : false,
            responsive     : [
                { breakpoint: 992, settings: { arrows: true  } },
                { breakpoint: 768, settings: { arrows: false } }
            ]
        });
    }

    /* =====================================================
       TESTIMONIAL SLIDER — single row, 3 visible, arrow nav
    ===================================================== */
    if ($('.testimonial-slider').length) {
        $('.testimonial-slider').slick({
            slidesToShow   : 3,
            slidesToScroll : 1,
            autoplay       : true,
            autoplaySpeed  : 5000,
            speed          : 600,
            arrows         : true,
            appendArrows   : $('.testimonial-slider-wrapper'),
            prevArrow      : '<button class="testimonial-arrow testimonial-prev" aria-label="Previous"><i class="fas fa-chevron-left text-white"></i></button>',
            nextArrow      : '<button class="testimonial-arrow testimonial-next" aria-label="Next"><i class="fas fa-chevron-right text-white"></i></button>',
            dots           : false,
            infinite       : true,
            responsive     : [
                { breakpoint: 1024, settings: { slidesToShow: 2 } },
                { breakpoint: 640,  settings: { slidesToShow: 1, arrows: false, dots: true } }
            ]
        });
    }

    /* =====================================================
       COUNTER ANIMATION
    ===================================================== */
    const counters = document.querySelectorAll('.count');
    counters.forEach(function (counter) {
        const target    = parseInt(counter.textContent, 10);
        const duration  = 2000;
        const increment = target / (duration / 16);
        let current     = 0;

        const updateCounter = function () {
            current += increment;
            if (current < target) {
                counter.textContent = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target;
            }
        };

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    updateCounter();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        const counterEl = counter.closest('.content');
        if (counterEl) { observer.observe(counterEl); }
    });

    /* =====================================================
       VIDEO POPUP
    ===================================================== */
    const videoPopup = document.querySelector('.video-popup');
    if (videoPopup) {
        videoPopup.addEventListener('click', function (e) {
            e.preventDefault();
            const videoUrl = this.getAttribute('href');

            const backdrop = document.createElement('div');
            backdrop.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.85);z-index:9999;display:flex;align-items:center;justify-content:center;';
            document.body.appendChild(backdrop);

            if (videoUrl.match(/\.mp4$/i)) {
                const video        = document.createElement('video');
                video.src          = videoUrl;
                video.controls     = true;
                video.autoplay     = true;
                video.style.cssText = 'max-width:90vw;max-height:85vh;border-radius:10px;box-shadow:0 20px 60px rgba(0,0,0,0.5);';
                backdrop.appendChild(video);
            }

            backdrop.addEventListener('click', function (ev) {
                if (ev.target === backdrop) { document.body.removeChild(backdrop); }
            });
        });
    }

    /* =====================================================
       FAQ ACCORDION
    ===================================================== */
    document.querySelectorAll('.faq-question').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const answer   = document.getElementById(targetId);
            const icon     = this.querySelector('.faq-icon');
            const isOpen   = answer.classList.contains('open');

            // Close all
            document.querySelectorAll('.faq-answer').forEach(function (a) { a.classList.remove('open'); });
            document.querySelectorAll('.faq-question').forEach(function (b) {
                b.classList.remove('active');
                b.querySelector('.faq-icon').classList.remove('fa-minus');
                b.querySelector('.faq-icon').classList.add('fa-plus');
            });

            // Open clicked (toggle)
            if (!isOpen) {
                answer.classList.add('open');
                this.classList.add('active');
                icon.classList.remove('fa-plus');
                icon.classList.add('fa-minus');
            }
        });
    });
});
</script>
@endsection
