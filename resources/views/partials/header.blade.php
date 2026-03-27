<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <!-- Primary Meta Tags -->
    <title>@yield('title', 'BEST Safari Tanzania - Unforgettable Safari Adventures & Beach Holidays')</title>
    <meta name="title" content="@yield('title', 'BEST Safari Tanzania - Unforgettable Safari Adventures & Beach Holidays')">
    <meta name="description" content="@yield('meta_description', 'Discover Tanzania like never before with BEST Safari Tanzania. Experience wildlife safaris, cultural tours, and pristine beaches. Book your adventure today!')">
    <meta name="keywords" content="@yield('meta_keywords', 'Tanzania safari, Serengeti, Ngorongoro, Zanzibar, wildlife tours, beach holidays')">
    <meta name="author" content="BEST Safari Tanzania">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="7 days">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'BEST Safari Tanzania - Unforgettable Safari Adventures')">
    <meta property="og:description" content="@yield('meta_description', 'Discover Tanzania like never before with BEST Safari Tanzania. Experience wildlife safaris, cultural tours, and pristine beaches.')">
    <meta property="og:image" content="@yield('og_image', asset('images/HERO.webp'))">
    <meta property="og:site_name" content="BEST Safari Tanzania">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('title', 'BEST Safari Tanzania')">
    <meta name="twitter:description" content="@yield('meta_description', 'Discover unforgettable safari adventures in Tanzania')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/HERO.webp'))">
    
    <!-- Canonical -->
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/Logo.png') }}" type="image/png"/>
    <link rel="apple-touch-icon" href="{{ asset('images/Logo.png') }}">
    
    <!-- Preconnect to External Domains -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/css2?family=Arizonia&display=swap" rel="stylesheet" media="print" onload="this.media='all'">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" async>
    
    <!-- CSS Stylesheets -->
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jquery.timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/flaticon.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/style.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('css/tours.css') }}">
    
    <!-- Base Layout CSS (with CSS custom properties) - must load first -->
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend-layout.css') }}">
    
    <!-- Page-specific CSS -->
    <link rel="stylesheet" href="{{ asset('css/destination.css') }}">
    <link rel="stylesheet" href="{{ asset('css/packages.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend-forms.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hiking.css') }}">
    
    <!-- Shared Components CSS - loads last to ensure shared styles take precedence -->
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    
    <!-- Additional SEO Meta Tags -->
    @yield('meta')
    
    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "TravelAgency",
        "name": "BEST Safari Tanzania",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('images/Logo.png') }}",
        "description": "BEST Safari Tanzania offers unforgettable safari adventures, wildlife tours, and beach holidays in Tanzania",
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "TZ",
            "addressLocality": "Tanzania"
        },
        "sameAs": [
            "https://www.facebook.com/bestsafaritanzania",
            "https://www.instagram.com/bestsafaritanzania",
            "https://www.twitter.com/bestsafari"
        ],
        "contactPoint": {
            "@type": "ContactPoint",
            "contactType": "Customer Support",
            "telephone": "+255-xxx-xxx-xxx",
            "email": "info@bestsafaritanzania.com"
        }
    }
    </script>

</head>
<body class="home-page">

<nav class="navbar navigation-background navbar-expand-lg ftco_navbar white-navbar" id="ftco-navbar" aria-label="Main navigation">
    <div class="container">

        {{-- Logo --}}
        <a class="navbar-brand" href="{{ url('/') }}" title="BEST Safari Tanzania - Home">
            <img src="{{ asset('images/Logo.png') }}" alt="BEST Safari Tanzania Logo" class="nav-logo">
            <span class="brand-text">BEST<span><strong>Safaris</strong></span></span>
        </a>

        {{-- Desktop nav (hidden ≤ 991px via CSS) --}}
        <div class="mobile-nav-collapse" id="ftco-nav" aria-hidden="false">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item active"><a href="{{ url('/') }}"              class="nav-link" title="Home">Home</a></li>
                <li class="nav-item">        <a href="{{ url('/about') }}"         class="nav-link" title="About Us">About</a></li>
                <li class="nav-item">        <a href="{{ url('/destinations') }}"  class="nav-link" title="All Destinations">Destinations</a></li>
                <li class="nav-item">        <a href="{{ url('/packages') }}"      class="nav-link" title="Safari Packages">Tours</a></li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" id="hikingDropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Mountain Hiking">Hiking</a>
                    <div class="dropdown-menu" aria-labelledby="hikingDropdown">
                        <a class="dropdown-item" href="{{ url('/hiking/kilimanjaro') }}" title="Mount Kilimanjaro Climbing"><i class="bi bi-signpost-2 me-2"></i>Mount Kilimanjaro</a>
                        <a class="dropdown-item" href="{{ url('/hiking/meru') }}" title="Mount Meru Climbing"><i class="bi bi-signpost-2 me-2"></i>Mount Meru</a>
                    </div>
                </li>
                <li class="nav-item">        <a href="{{ url('/blog') }}"           class="nav-link" title="Safari Blog">Blog</a></li>
                <li class="nav-item">        <a href="{{ url('/contact') }}"        class="nav-link" title="Contact Us">Contact</a></li>
            </ul>
        </div>

        {{-- Desktop Book Now (hidden ≤ 991px via CSS) --}}
        <a href="{{ url('/booking') }}" class="nav-book-btn d-none d-lg-block" title="Book Now">Book Now</a>

        {{-- Hamburger toggle (visible ≤ 991px via CSS) --}}
        <button class="navbar-toggler"
                type="button"
                id="mobileNavToggle"
                aria-label="Toggle navigation"
                aria-expanded="false"
                aria-controls="mobileNavPanel">
            <span class="toggler-icon"><i class="fas fa-bars" aria-hidden="true"></i></span>
        </button>

    </div>
</nav>

{{-- Mobile dropdown panel — rendered separately so it can overlay content --}}
<div class="mobile-dropdown-panel" id="mobileNavPanel" role="navigation" aria-label="Mobile navigation">
    <ul class="navbar-nav">
        <li class="nav-item"><a href="{{ url('/') }}"             class="nav-link" title="Home">Home</a></li>
        <li class="nav-item"><a href="{{ url('/about') }}"        class="nav-link" title="About Us">About</a></li>
        <li class="nav-item"><a href="{{ url('/destinations') }}" class="nav-link" title="All Destinations">Destinations</a></li>
        <li class="nav-item"><a href="{{ url('/packages') }}"     class="nav-link" title="Safari Packages">Tours</a></li>
        <li class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Hiking</a>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ url('/hiking/kilimanjaro') }}"><i class="bi bi-signpost-2 me-2"></i>Mount Kilimanjaro</a>
                <a class="dropdown-item" href="{{ url('/hiking/meru') }}"><i class="bi bi-signpost-2 me-2"></i>Mount Meru</a>
            </div>
        </li>
        <li class="nav-item"><a href="{{ url('/blog') }}"          class="nav-link" title="Safari Blog">Blog</a></li>
        <li class="nav-item"><a href="{{ url('/contact') }}"       class="nav-link" title="Contact Us">Contact</a></li>
        <li class="nav-item d-lg-none">
            <a href="{{ url('/booking') }}" class="nav-book-btn-mobile" title="Book Now">Book Now</a>
        </li>
    </ul>
</div>

{{-- Transparent click-away overlay --}}
<div class="mobile-nav-overlay" id="mobileNavOverlay" aria-hidden="true"></div>

<script>
(function () {
    var toggle  = document.getElementById('mobileNavToggle');
    var panel   = document.getElementById('mobileNavPanel');
    var overlay = document.getElementById('mobileNavOverlay');

    if (!toggle || !panel) return;

    function openNav() {
        panel.classList.add('show');
        overlay.classList.add('show');
        toggle.classList.add('active');
        toggle.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = '';   // do NOT lock body scroll
    }

    function closeNav() {
        panel.classList.remove('show');
        overlay.classList.remove('show');
        toggle.classList.remove('active');
        toggle.setAttribute('aria-expanded', 'false');
    }

    toggle.addEventListener('click', function (e) {
        e.stopPropagation();
        panel.classList.contains('show') ? closeNav() : openNav();
    });

    // Click overlay → close
    overlay.addEventListener('click', closeNav);

    // Click a nav link → close (but not dropdown toggles)
    panel.querySelectorAll('.nav-link:not(.dropdown-toggle), .nav-book-btn-mobile').forEach(function (link) {
        link.addEventListener('click', closeNav);
    });
    
    // Dropdown click handling for mobile/tablet - prevent nav from closing
    var dropdowns = document.querySelectorAll('#mobileNavPanel .nav-item.dropdown');
    dropdowns.forEach(function(dropdown) {
        var toggle = dropdown.querySelector('.dropdown-toggle');
        if (toggle) {
            toggle.addEventListener('click', function(e) {
                if (window.innerWidth <= 991) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropdown.classList.toggle('show');
                }
            });
        }
    });
})();
</script>
<!-- --End Nav---->

