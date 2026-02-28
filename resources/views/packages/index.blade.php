@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero-wrap-dest hero-wrap-2-dest destination-list-hero" style="background-image: url('{{ asset('images/HERO.webp') }}'); height: 418px;">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
                <div class="col-md-9 ftco-animate pb-5 text-center">
                    <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/') }}">Home <i class="fa fa-chevron-right"></i></a></span> <span>Safari Packages <i class="fa fa-chevron-right"></i></span></p>
                    <h1 class="bread">Tanzania Safari Tours Packages</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Packages Section -->
    <section class="ftco-section ftco-animate" id="packages" style="background-color: #ffffff;">
        <div class="container">
            <div class="row justify-content-center pb-4">
                <div class="col-md-12 heading-section text-center ftco-animate">
                    <span class="subheading">Safari Tour Packages</span>
                    <h2 class="mb-4">Featured & Popular Safari Packages in Tanzania</h2>
                </div>
            </div>

            <!-- Category Filter -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="filter-categories d-flex flex-wrap gap-2 justify-content-center" style="background-color: #ffffff;">
                        <a href="{{ route('packages.index') }}" class="btn btn-outline-primary {{ !isset($category) ? 'active' : '' }}">
                            All Packages
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('packages.category', $cat->slug) }}" class="btn btn-outline-primary {{ isset($category) && $category->id === $cat->id ? 'active' : '' }}">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            @if($packages->count() > 0)
                <div class="row">
                    @foreach($packages as $p)
                        <div class="col-12 col-sm-6 col-md-6 col-lg-4 mb-4 d-flex">
                            <div class="project-wrap w-100">
                                <a href="{{ route('packages.show', $p->slug) }}" class="img" style="background-image: url('{{ $p->image ? asset('storage/' . $p->image) : asset('images/Migration.jpeg') }}'); min-height: 250px;">
                                    @if($p->price)
                                        <span class="price">${{ number_format($p->price, 2) }}/person</span>
                                    @endif
                                </a>
                                <div class="text p-4">
                                    @if($p->duration)
                                        <span class="days d-block mb-2">{{ $p->duration }}</span>
                                    @endif
                                    <h3 style="font-weight: 700; margin-bottom: 15px; min-height: 60px;">
                                        <a href="{{ route('packages.show', $p->slug) }}">{{ $p->title }}</a>
                                    </h3>
                                    <p class="star mb-2">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span><br>
                                        <small>5/5 (Guest Reviews)</small>
                                    </p>
                                    <p class="location mb-3"><span class="fa fa-map-marker-alt"></span> Arusha (Starts & Ends)</p>
                                    <ul class="mb-4 small">
                                        <li><span class="fas fa-campground"></span> Camping Available</li>
                                        <li><span class="fas fa-hotel"></span> Lodges Available</li>
                                    </ul>
                                    <a href="{{ route('packages.show', $p->slug) }}" class="btn btn-primary custom-btn mt-4 btn-block">
                                        Read more
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="row">
                    <div class="col-md-12 text-center py-5">
                        <p class="lead">No packages available at the moment.</p>
                        <a href="{{ url('/') }}" class="btn btn-primary">Back to Home</a>
                    </div>
                </div>
            @endif

            <!-- Pagination -->
            @if($packages->hasPages())
                <div class="row mt-5">
                    <div class="col-md-12 text-center">
                        <div class="pagination-wrapper">
                            {{ $packages->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- CTA Section -->
    <section class="ftco-section ftco-about ftco-no-pt img">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-md-8 text-center">
                    <div class="heading-section ftco-animate">
                        <span class="subheading">Contact Us</span>
                        <h2 class="mb-4">Need Help Choosing a Package?</h2>
                        <p>Our expert travel consultants are ready to help you find the perfect safari experience tailored to your preferences and budget.</p>
                        <p>
                            <a href="{{ url('/contact') }}" class="btn btn-primary px-4 py-3">
                                <i class="fa fa-envelope mr-2"></i>Get in Touch
                            </a>
                            <a href="{{ url('/booking') }}" class="btn btn-success px-4 py-3 ml-2">
                                <i class="fa fa-calendar mr-2"></i>Book Now
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

<style>
    /* Responsive Container - Reduce Side Margins on Desktop */
    @media (min-width: 1200px) {
        section.ftco-section .container {
            max-width: 95% !important;
            padding-left: 15px !important;
            padding-right: 15px !important;
        }
    }

    @media (min-width: 1400px) {
        section.ftco-section .container {
            max-width: 96% !important;
        }
    }

    @media (min-width: 1600px) {
        section.ftco-section .container {
            max-width: 97% !important;
        }
    }

    /* Page Background */
    body {
        background-color: #ffffff;
    }

    /* Filter Categories */
    .filter-categories {
        padding: 20px 0;
        background-color: #ffffff;
    }

    .filter-categories .btn {
        padding: 0.5rem 1rem;
        font-weight: 500;
        border-radius: 20px;
        transition: all 0.3s ease;
    }

    .filter-categories .btn-outline-primary {
        color: #22a570;
        border-color: #22a570;
    }

    .filter-categories .btn-outline-primary:hover,
    .filter-categories .btn-outline-primary.active {
        background-color: #22a570;
        border-color: #22a570;
        color: white;
    }

    /* Pagination Styling */
    .pagination-wrapper {
        margin-top: 40px;
        margin-bottom: 40px;
        display: flex;
        justify-content: center;
    }

    .pagination {
        gap: 6px;
        justify-content: center;
        flex-wrap: wrap;
        list-style: none;
        display: flex;
        padding: 20px;
        background-color: #f8f8f8;
        border-radius: 12px;
        margin: 0;
    }

    .pagination .page-item {
        margin: 0;
    }

    .pagination .page-link {
        border-radius: 50%;
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #22a570;
        color: #22a570;
        font-weight: 700;
        transition: all 0.3s ease;
        padding: 0;
        margin: 2px;
        font-size: 0.95rem;
        background-color: white;
        cursor: pointer;
        text-decoration: none;
        line-height: 1;
        min-width: 44px;
    }

    .pagination .page-link:hover,
    .pagination .page-link:focus {
        background-color: #22a570;
        color: white;
        transform: scale(1.12);
        text-decoration: none;
        outline: none;
    }

    .pagination .page-item.active .page-link {
        background-color: #22a570;
        border-color: #22a570;
        color: white;
        box-shadow: 0 4px 12px rgba(34, 165, 112, 0.3);
    }

    .pagination .page-item.disabled .page-link {
        color: #ccc;
        border-color: #ddd;
        cursor: not-allowed;
        background-color: #f0f0f0;
    }

    /* Responsive improvements */
    @media (max-width: 768px) {
        .filter-categories {
            gap: 0.5rem;
        }
        .filter-categories .btn {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }

        .pagination-wrapper {
            margin-top: 30px;
            margin-bottom: 30px;
        }

        .pagination {
            gap: 4px;
            padding: 15px;
        }

        .pagination .page-link {
            width: 40px;
            height: 40px;
            font-size: 0.9rem;
            margin: 1px;
            border-width: 2px;
        }

        .pagination .page-link:hover {
            transform: scale(1.1);
        }
    }
    
    @media (max-width: 576px) {
        .filter-categories {
            gap: 0.5rem;
        }

        .filter-categories .btn {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }

        .pagination-wrapper {
            margin-top: 25px;
            margin-bottom: 25px;
        }

        .pagination {
            gap: 3px;
            padding: 12px 8px;
            background-color: #f8f8f8;
        }

        .pagination .page-link {
            width: 38px;
            height: 38px;
            font-size: 0.85rem;
            margin: 1px;
            border-width: 2px;
            flex-shrink: 0;
        }

        .pagination .page-link:hover {
            transform: scale(1.08);
        }
    }

    @media (max-width: 380px) {
        .pagination .page-link {
            width: 36px;
            height: 36px;
            font-size: 0.8rem;
            margin: 1px;
        }
    }

    .project-wrap {
        display: flex;
        flex-direction: column;
    }

    .project-wrap .text {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .project-wrap .text > * {
        margin-bottom: auto;
    }

    .project-wrap .btn {
        margin-top: auto;
    }
</style>

