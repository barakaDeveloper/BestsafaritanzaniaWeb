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
    <!-- Hero Section -->
    <section class="hero-wrap-dest hero-wrap-2-dest destination-list-hero">
        <div class="hero-wrap js-fullheight" style="background-image: url('{{ asset('images/HERO.webp') }}'); height: 418px;">
            <div class="overlay"></div>
            <div class="container">
                <div class="row no-gutters slider-text js-fullheight align-items-center" data-scrollax-parent="true">
                    <div class="col-md-7 ftco-animate">
                        <h1 class="mb-4">Discover the Adventure, Heritage & Wildlife of Tanzania</h1>
                        <p class="caps">Travel to the any corner of Tanzania, Your Paradise Awaits!</p>
                    </div>
                    <a href="{{ asset('video/Serengeti National Park Tanzania_1080p.mp4') }}" class="icon-video popup-vimeo d-flex align-items-center justify-content-center mb-4">
                        <span class="fa fa-play"></span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <main>
        <!-- Services Section -->
        <section class="ftco-section services-section">
            <div class="container">
                <div class="row d-flex">
                    <div class="col-md-6 order-md-last heading-section pl-md-5 ftco-animate d-flex align-items-center">
                        <div class="w-100">
                            <span class="subheading">Welcome to <strong>BEST</strong> Safari Tanzania</span>
                            <h2 class="mb-4">It's time to start your adventure</h2>
                            <p>Experience the wonders of Tanzania with BEST Safari Tanzania. Explore the iconic Serengeti, marvel at the Ngorongoro Crater, and relax on Zanzibar's pristine beaches. Whether you're on a thrilling wildlife safari or soaking up the sun, our tailored adventures promise unforgettable moments.</p>
                            <p>Embark on a journey through Tanzania's diverse landscapes and vibrant cultures. Let BEST Safari Tanzania be your guide to adventure, relaxation, and discovery in one of Africa's most stunning destinations.</p>
                            <p><a href="{{ url('/packages') }}" class="btn btn-primary py-3 px-4">Search Your Safari</a></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-12 col-lg-6 d-flex align-self-stretch ftco-animate">
                                <div class="services services-1 color-1 d-block img">
                                    <div class="icon d-flex align-items-center justify-content-center"><span><img src="{{ asset('icons/tent.png') }}" alt=""></span></div>
                                    <div class="media-body">
                                        <h3 class="heading mb-3">Camping Safari</h3>
                                        <p>Experience nature's wonders with our immersive outdoor exploration tours.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-lg-6 d-flex align-self-stretch ftco-animate">
                                <div class="services services-1 color-2 d-block img">
                                    <div class="icon d-flex align-items-center justify-content-center">
                                        <span> <img src="{{ asset('icons/accomodation.png') }}" alt=""></span>
                                    </div>
                                    <div class="media-body">
                                        <h3 class="heading mb-3">Lodge Safari</h3>
                                        <p>Discover wildlife up close on our unforgettable Lodge Safaris.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-lg-6 d-flex align-self-stretch ftco-animate">
                                <div class="services services-1 color-3 d-block img">
                                    <div class="icon d-flex align-items-center justify-content-center"><span><img src="{{ asset('icons/summer-holidays.png') }}" alt=""></span></div>
                                    <div class="media-body">
                                        <h3 class="heading mb-3">Zanzibar Safari</h3>
                                        <p>Discover the best of adventure with our exclusive Zanzibar Safaris.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-lg-6 d-flex align-self-stretch ftco-animate">
                                <div class="services services-1 color-4 d-block img">
                                    <div class="icon d-flex align-items-center justify-content-center"><span><img src="{{ asset('icons/hiking.png') }}" alt=""></span></div>
                                    <div class="media-body">
                                        <h3 class="heading mb-3">Hiking Safari</h3>
                                        <p>Challenge yourself and discover the thrill of summiting majestic peaks.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Destinations Carousel Section -->
        <section class="ftco-section img ftco-select-destination">
            <div class="container">
                <div class="row justify-content-center pb-4">
                    <div class="col-md-12 heading-section text-center ftco-animate">
                        <span class="subheading">Unforgettable Places</span>
                        <h2 class="mb-4">Most popular destinations in Tanzania</h2>
                    </div>
                </div>
            </div>
            <div class="container container-2">
                <div class="row">
                    <div class="col-md-12">
                        <div class="carousel-destination owl-carousel ftco-animate">
                            @forelse($featured as $item)
                                <div class="item">
                                    <div class="project-destination">
                                        <a href="{{ route('destinations.show', $item->id) }}" class="img" style="background-image: url('{{ asset($item->image ?: 'placesmages/serengeti-great-migration.jpeg') }}');">
                                            <span>
                                                <h5>{{ $item->name }}</h5>
                                                <p>{{ Str::limit($item->excerpt ?? 'Discover the beauty of ' . $item->name, 80) }}
                                                    <img src="{{ asset('icons/arrow.png') }}" alt="arrow icon" class="arrow-img">
                                                </p>
                                                <p class="explore-more">EXPLORE MORE &gt;&gt;</p>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="item">
                                    <p class="text-center">No destinations available</p>
                                </div>
                            @endforelse
                        </div>
                        <div class="carousel-navigation">
                            <button class="carousel-prev"><i class="fa-solid fa-arrow-left"></i></button>
                            <button class="carousel-next"><i class="fa-solid fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Packages Carousel Section -->
        <section class="ftco-section">
            <div class="container">
                <div class="row justify-content-center pb-4">
                    <div class="col-md-12 heading-section text-center ftco-animate">
                        <span class="subheading">Safari Tour Packages</span>
                        <h2 class="mb-4">Favorite and popular Safari Tour Packages in Tanzania</h2>
                    </div>
                </div>
                <div class="row">
                    @forelse($packages as $p)
                        <div class="col-md-4 page-1-package">
                            <div class="project-wrap">
                                <a href="{{ route('packages.show', $p->id) }}" class="img" style="background-image: url('{{ asset($p->image ?: 'images/Migration.jpeg') }}');">
                                    @if($p->price)
                                        <span class="price">${{ number_format((float)$p->price, 2) }}/person</span>
                                    @endif
                                </a>
                                <div class="text p-4">
                                    <span class="days">{{ $p->duration ?? $p->title }}</span>
                                    <h3 style="font-weight: 700; margin-bottom: 15px;">
                                        <a href="{{ route('packages.show', $p->id) }}">{{ $p->title }}</a>
                                    </h3>
                                    <p class="star">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span><br>
                                        <span>5/5 (Based on reviews)</span>
                                    </p>
                                    <p class="location"><span class="fa fa-map-marker-alt"></span> Arusha (Starts)</p>
                                    <ul class="mb-4">
                                        <li><span class="fas fa-campground"></span>Camping Available</li>
                                        <li><span class="fas fa-hotel"></span>Lodges Available</li>
                                    </ul>
                                    <span><a href="{{ route('packages.show', $p->id) }}" class="btn btn-primary custom-btn mt-4">Read more</a></span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-md-12 text-center">
                            <p>No packages available at the moment</p>
                        </div>
                    @endforelse
                </div>

                <div class="row justify-content-center pb-4">
                    <div class="col-md-12 heading-section text-center ftco-animate">
                        <span><a href="{{ url('/packages') }}" class="px-3 py-2" style="border-radius: 5px; border: 1px solid #319a29;">Explore More Safari</a></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Blog Section -->
        <section class="ftco-section bg-light">
            <div class="container">
                <div class="row justify-content-center pb-4">
                    <div class="col-md-12 heading-section text-center ftco-animate">
                        <span class="subheading">Travel Stories & Tips</span>
                        <h2 class="mb-4">Recent Posts</h2>
                        <p>Stay updated with the latest travel tips, safari adventures, and insights into Tanzania's hidden gems. Dive into our blog to learn more about the culture, wildlife, and experiences waiting for you.</p>
                    </div>
                </div>
                <div class="row">
                    @forelse($blog_posts ?? [] as $post)
                        @php /** @var \App\Models\Post $post */ @endphp
                        <div class="col-md-6 col-lg-4 ftco-animate">
                            <div class="blog-post-card h-100 position-relative overflow-hidden rounded shadow-sm" style="background: white;">
                                <!-- Date Badge -->
                                <div class="date-badge position-absolute" style="top: 15px; left: 15px; background: #1da853; color: white; padding: 8px 12px; border-radius: 4px; z-index: 2; font-weight: 600;">
                                    <div class="badge-day" style="font-size: 24px; line-height: 1;">{{ $post->published_at?->format('d') }}</div>
                                    <div class="badge-month" style="font-size: 12px;">{{ $post->published_at?->format('M') }}</div>
                                    <div class="badge-year" style="font-size: 11px;">{{ $post->published_at?->format('Y') }}</div>
                                </div>

                                <!-- Featured Image -->
                                <div class="blog-image-container position-relative" style="height: 280px; overflow: hidden;">
                                    @if($post->featured_image)
                                        <img src="{{ asset('storage/' . $post->featured_image) }}" 
                                             class="w-100 h-100 blog-image" 
                                             alt="{{ $post->title }}" 
                                             style="object-fit: cover; transition: transform 0.3s ease;" 
                                             loading="lazy">
                                    @else
                                        <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                                            <i class="fas fa-image" style="font-size: 48px; color: #ddd;"></i>
                                        </div>
                                    @endif
                                </div>

                                <!-- Post Content -->
                                <div class="p-4">
                                    <h5 class="card-title mb-3" style="font-weight: 700; min-height: 50px;">
                                        <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none text-dark" style="transition: color 0.3s ease;">
                                            {{ Str::limit($post->title, 60) }}
                                        </a>
                                    </h5>
                                    
                                    <p class="card-text text-muted mb-4" style="font-size: 14px; min-height: 60px;">
                                        {{ Str::limit($post->excerpt || strip_tags($post->content), 120) }}
                                    </p>

                                    <!-- Footer -->
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-primary py-2 px-3" style="background: #1da853; border: none; font-weight: 600;">
                                            Read More
                                        </a>
                                        <small class="text-muted">
                                            <i class="fas fa-eye"></i> {{ $post->views }} views
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>
                @if(isset($blog_posts) && $blog_posts->count() > 0)
                <div class="row justify-content-center pt-4">
                    <div class="col-md-12 heading-section text-center">
                        <a href="{{ url('/blog') }}" class="px-4 py-2" style="background: #1da853; color: white; border-radius: 5px; text-decoration: none; font-weight: 600;">Explore All Blog Posts</a>
                    </div>
                </div>
                @endif
            </div>
        </section>

        <!-- About Us Section -->
        <section class="ftco-section ftco-about ftco-no-pt img">
            <div class="container">
                <div class="row d-flex">
                    <div class="col-md-12 about-intro">
                        <div class="row">
                            <div class="col-md-6 d-flex align-items-stretch">
                                <div class="img d-flex w-100 align-items-center justify-content-center about-image" style="background-image:url('{{ asset('placesmages/zanzibar-place.jpg') }}');">
                                    <div class="col-md d-flex align-items-center justify-content-center">
                                        <a href="{{ asset('video/Zanzibar Island.mp4') }}" class="icon-video popup-vimeo d-flex align-items-center justify-content-center mb-4">
                                            <span class="fa fa-play"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 pl-md-5 py-5">
                                <div class="row justify-content-start pb-3">
                                    <div class="col-md-12 heading-section ftco-animate">
                                        <span class="subheading">About Us</span>
                                        <h2 class="mb-4">Make Your Tour Memorable and Safe With Us</h2>
                                        <p>
                                            BEST Safari Tanzania invites you to experience the unparalleled beauty and adventure that Tanzania offers. From the vast plains of the Serengeti to the awe-inspiring Ngorongoro Crater, and the serene beaches of Zanzibar, we curate unforgettable experiences that combine wildlife, culture, and relaxation.
                                        </p>
                                        <p>
                                            Whether you're seeking a thrilling safari adventure or a peaceful retreat by the ocean, BEST Safari Tanzania provides personalized tours that cater to your every desire. Join us in discovering the wonders of Tanzania and let us create memories that will last a lifetime.
                                        </p>
                                        <p><a href="{{ url('/booking') }}" class="btn btn-secondar px-4 py-3" style="border-radius: 5px; border: 1px solid #319a29;">Book With Us</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

