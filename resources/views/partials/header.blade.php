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
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/packages.css') }}">
    <link rel="stylesheet" href="{{ asset('css/destination.css') }}">
    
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
<body>

     <nav class="navbar navigation-background navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
          <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}" title="BEST Safari Tanzania - Home">BEST<span><strong>Safaris Tours</strong></span></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="oi oi-menu"><i class="fa-solid fa-bars"></i></span>
            </button>
            <div class="collapse navbar-collapse" id="ftco-nav">
              <ul class="navbar-nav ml-auto round-box">
                <li class="nav-item active"><a href="{{ url('/') }}" class="nav-link" title="Home">Home</a></li>
                <li class="nav-item"><a href="#footer" class="nav-link" title="About Us">About</a></li>
                <li class="nav-item"><a href="{{ url('/destinations') }}" class="nav-link" title="All Destinations">Destination</a></li>
                <li class="nav-item"><a href="{{ url('/packages') }}" class="nav-link" title="Safari Packages">Packages</a></li>
                <li class="nav-item"><a href="{{ url('/blog') }}" class="nav-link" title="Safari Blog">Blog</a></li>
                <li class="nav-item"><a href="{{ url('/contact') }}" class="nav-link" title="Contact Us">Contact</a></li>
              </ul>
            </div>
          </div>
    </nav>

    <style>
      /* Header Responsiveness */
      .navbar-brand {
        font-size: 1.25rem;
        font-weight: bold;
        letter-spacing: 1px;
      }

      .navbar-brand span strong {
        color: #22a570;
        margin-left: 5px;
      }

      @media (max-width: 768px) {
        .navbar-brand {
          font-size: 1rem;
        }
        
        .navbar-brand span strong {
          display: block;
          margin-left: 0;
          font-size: 0.75rem;
          letter-spacing: 0.5px;
        }

        .navbar-nav {
          text-align: center;
          padding-top: 1rem;
        }

        .nav-link {
          padding: 0.5rem 0 !important;
          font-size: 0.9rem;
        }
      }
    </style>
      <!-- --End Nav---->
