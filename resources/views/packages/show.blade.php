@extends('layouts.app')

@section('content')
<div class="package-show">
    <!-- Hero Section -->
    <section class="hero-wrap-dest hero-wrap-2-dest destination-list-hero" style="background-image: url('{{ $package->image ? asset('storage/' . $package->image) : asset('images/bg_1.jpg') }}'); height: 418px;">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
                <div class="col-md-9 ftco-animate pb-5 text-center">
                    <p class="breadcrumbs">
                        <span class="mr-2"><a href="{{ url('/') }}">Home <i class="fa fa-chevron-right"></i></a></span>
                        <span><a href="{{ url('/packages') }}">Safari Packages <i class="fa fa-chevron-right"></i></a></span>
                    </p>
                    <h1 class="bread">{{ $package->title }}</h1>
                    @if($package->duration)
                        <p class="days">{{ $package->duration }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Package Details Section -->
    <section class="ftco-section">
        <div class="container">
            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <!-- Featured Image -->
                    @if($package->image)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->title }}" class="img-fluid rounded w-100" style="max-height: 450px; object-fit: cover;">
                        </div>
                    @endif

                    <!-- Package Info -->
                    <div class="project-wrap" style="max-width: fit-content; transform: none;">
                        @if($package->price)
                            <span class="price">${{ number_format($package->price, 2) }}/person</span>
                        @endif
                        <div class="text p-3">
                            @if($package->duration)
                                <span class="days">{{ $package->duration }}</span>
                            @endif
                            <h3 class="package-tittle mb-2">
                                <a href="#">{{ $package->title }}</a>
                            </h3>
                            <p class="star mb-0">
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <br>
                                <span class="text-bold text-success">5/5 (based on guest reviews)</span>
                            </p>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mt-4">
                        <h5 style="font-weight: 600; margin-bottom: 15px;">Safari Description</h5>
                        <div class="description-content">
                            {!! $package->description ? str_replace(['<img', '<IMG'], ['<img class="img-fluid rounded mb-3" style="max-width: 100%;"', '<img class="img-fluid rounded mb-3" style="max-width: 100%;"'], $package->description) : '<p>Experience an amazing safari adventure with this package.</p>' !!}
                        </div>
                    </div>

                    <!-- Included Section -->
                    <div class="mt-4">
                        <h5 style="font-weight: 600; margin-bottom: 15px;">What's Included</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><span class="fas fa-check text-success mr-2"></span>All park fees and government taxes</li>
                            <li class="mb-2"><span class="fas fa-check text-success mr-2"></span>Professional English-speaking guide</li>
                            <li class="mb-2"><span class="fas fa-check text-success mr-2"></span>Private 4x4 safari vehicle with pop-up roof</li>
                            <li class="mb-2"><span class="fas fa-check text-success mr-2"></span>Meals as specified in itinerary</li>
                            <li class="mb-2"><span class="fas fa-check text-success mr-2"></span>Bottled drinking water throughout</li>
                            <li class="mb-2"><span class="fas fa-check text-success mr-2"></span>Emergency medical evacuation insurance</li>
                        </ul>
                    </div>

                    <!-- Excluded Section -->
                    <div class="mt-4">
                        <h5 style="font-weight: 600; margin-bottom: 15px;">Excluded</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><span class="fas fa-times text-danger mr-2"></span>International flights and visas</li>
                            <li class="mb-2"><span class="fas fa-times text-danger mr-2"></span>Pre/post safari accommodation</li>
                            <li class="mb-2"><span class="fas fa-times text-danger mr-2"></span>Alcoholic beverages and personal items</li>
                            <li class="mb-2"><span class="fas fa-times text-danger mr-2"></span>Guide/driver gratuities</li>
                            <li class="mb-2"><span class="fas fa-times text-danger mr-2"></span>Travel insurance (recommended)</li>
                        </ul>
                    </div>

                    <!-- Back Link -->
                    <div class="mt-4">
                        <a href="{{ url('/packages') }}" class="btn btn-primary">
                            <i class="fa fa-arrow-left"></i> Back to Packages
                        </a>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="sidebar">
                        <!-- Package Info Box -->
                        <div class="card mb-3">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Package Highlights</h5>
                            </div>
                            <div class="card-body">
                                @if($package->price)
                                    <p><strong>Price:</strong> <span class="badge badge-success">${{ number_format($package->price, 2) }}</span></p>
                                @endif
                                @if($package->duration)
                                    <p><strong>Duration:</strong> {{ $package->duration }}</p>
                                @endif
                                <p><strong>Status:</strong> <span class="badge {{ $package->active ? 'badge-success' : 'badge-secondary' }}">{{ $package->active ? 'Available' : 'Unavailable' }}</span></p>
                            </div>
                        </div>

                        <!-- Amenities -->
                        <div class="card mb-3">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">Amenities</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><span class="fas fa-campground text-success"></span> <span>Camping Available</span></li>
                                    <li class="mb-2"><span class="fas fa-hotel text-success"></span> <span>Lodges Available</span></li>
                                    <li class="mb-2"><span class="fas fa-utensils text-success"></span> <span>Meals Included</span></li>
                                    <li class="mb-2"><span class="fas fa-car text-success"></span> <span>Professional Guide</span></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Booking CTA -->
                        <div class="card mb-3">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">Book This Package</h5>
                            </div>
                            <div class="card-body text-center">
                                <p>Ready for an unforgettable adventure?</p>
                                <a href="{{ url('/booking') }}" class="btn btn-success btn-block">
                                    Book Now
                                </a>
                                <small class="text-muted d-block mt-2">Limited spots available per season</small>
                            </div>
                        </div>

                        <!-- Rating -->
                        <div class="card">
                            <div class="card-header bg-warning text-white">
                                <h5 class="mb-0">Guest Rating</h5>
                            </div>
                            <div class="card-body text-center">
                                <p class="star mb-0">
                                    <span class="fa fa-star"></span>
                                    <span class="fa fa-star"></span>
                                    <span class="fa fa-star"></span>
                                    <span class="fa fa-star"></span>
                                    <span class="fa fa-star"></span>
                                    <br>
                                    <span>5/5 Stars</span>
                                </p>
                                <small>Based on verified guest reviews</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Other Packages Section -->
    <section class="ftco-section bg-light">
        <div class="container">
            <div class="row justify-content-center pb-4">
                <div class="col-md-12 heading-section text-center ftco-animate">
                    <h2 class="mb-4">Other Safari Packages</h2>
                </div>
            </div>
            <div class="row">
                @forelse($allPackages as $item)
                    @if($item->id !== $package->id)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="project-wrap">
                                <a href="{{ route('packages.show', $item->slug) }}" class="img" style="background-image: url('{{ $item->image ? asset('storage/' . $item->image) : asset('images/bg_1.jpg') }}'); height: 250px;">
                                    @if($item->price)
                                        <span class="price">${{ number_format($item->price, 2) }}/person</span>
                                    @endif
                                </a>
                                <div class="text p-4">
                                    <span class="days">{{ $item->duration ?? 'Safari Package' }}</span>
                                    <h5>
                                        <a href="{{ route('packages.show', $item->slug) }}">{{ Str::limit($item->title, 40) }}</a>
                                    </h5>
                                     <a href="{{ route('packages.show', $item->slug) }}" class="btn btn-primary btn-sm mt-2">View Details</a>
                                </div>
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="col-md-12 text-center">
                        <p>No other packages available</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection
