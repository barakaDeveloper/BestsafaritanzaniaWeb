@extends('layouts.app')

<?php
/** @var \Illuminate\Pagination\LengthAwarePaginator $destinations */
/** @var \Illuminate\Database\Eloquent\Collection $categories */
/** @var \App\Models\Category|null $category */
?>

@section('title', isset($category) ? $category->name . ' in Tanzania | BEST Safari Tanzania' : 'Tanzania Safari Destinations | BEST Safari Tanzania')

@section('meta_description', isset($category) ? 'Explore ' . $category->name . ' and discover the best safari destinations in Tanzania. Book your adventure with BEST Safari Tanzania.' : 'Explore all amazing destinations in Tanzania - from Serengeti National Park to Zanzibar beaches. Book your safari adventure today with BEST Safari Tanzania!')

@section('meta_keywords', isset($category) ? strtolower($category->name) . ', Tanzania safari, wildlife safari' : 'Tanzania destinations, Serengeti, Ngorongoro, Tarangire, safari, wildlife, beaches')

@section('meta')
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ isset($category) ? $category->name . ' in Tanzania' : 'All Destinations in Tanzania' }}">
    <meta property="og:description" content="Explore all amazing destinations in Tanzania - from Serengeti National Park to Zanzibar beaches.">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}" />
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-wrap-dest hero-wrap-2-dest destination-list-hero" style="background-image: url('{{ asset('images/bg_1.jpg') }}'); height: 418px;">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate pb-5 text-center">
                <p class="breadcrumbs">
                    <span class="mr-2"><a href="{{ url('/') }}">Home <i class="fa fa-chevron-right"></i></a></span>
                    <span>Destinations<i class="fa fa-chevron-right"></i></span>
                </p>
                <h1 class="bread">Destinations To Visit In Tanzania</h1>
            </div>
        </div>
    </div>
</section>

<!-- Filter Section -->
<div class="ftco-section ftco-animate">
    <h3 class="text-center mb-0 pt-4 font-weight-bold filter-header">Filter Destinations category</h3>
    <div class="filter-destinations">
        <div class="dest-links">
            <a href="{{ route('destinations.index') }}" class="@if(!isset($category)) Active @endif">All Destinations</a>
            @foreach($categories as $cat)
                <a href="{{ route('destinations.category', $cat->slug) }}" class="@if(isset($category) && $category->id === $cat->id) Active @endif">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Destinations Grid -->
    <section class="ftco-section ftco-animate">
        <div class="container">
            @if($destinations->count() > 0)
                <div class="row" id="tour-container">
                    @foreach($destinations as $destination)
                        <div class="col-md-4 page1">
                            <div class="project-wrap">
                                <a href="{{ route('destinations.show', $destination->slug) }}" class="img" style="background-image: url('{{ $destination->image ? asset('storage/' . $destination->image) : asset('images/bg_1.jpg') }}');">
                                </a>
                                <div class="text p-4">
                                    <h3>
                                        <a href="{{ route('destinations.show', $destination->slug) }}">
                                            {{ $destination->name }}
                                            @if($destination->excerpt)
                                                <span class="destination-tag">| {{ \Illuminate\Support\Str::words($destination->excerpt, 3, '') }}</span>
                                            @endif
                                        </a>
                                    </h3>
                                    <p class="location">
                                        <span class="fa fa-map-marker-alt"></span> 
                                        {{ $destination->location ?? 'Tanzania' }}
                                    </p>
                                    <p>{{ \Illuminate\Support\Str::limit($destination->overview ?? 'Discover this amazing destination in Tanzania', 120) }}</p>
                                    <ul>
                                        @if($destination->camping_available)
                                        <li><span><i class="fas fa-campground"></i></span>Camping Available</li>
                                        @endif
                                        @if($destination->lodges_available)
                                        <li><span><i class="fas fa-hotel"></i></span>Lodges Available</li>
                                        @endif
                                    </ul>
                                    <a href="{{ route('destinations.show', $destination->slug) }}" class="read-more">Read More</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($destinations->hasPages())
                    <section>
                        <div class="row">
                            <div class="col text-center">
                                <div class="dest-nav-block">
                                    {{ $destinations->links('pagination::bootstrap-4') }}
                                </div>
                            </div>
                        </div>
                    </section>
                @endif
            @else
                <div class="row">
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-map-marked-alt fa-4x text-muted mb-3"></i>
                        <h4>No Destinations Available</h4>
                        <p class="text-muted">We're adding new destinations soon. Please check back later!</p>
                        <a href="{{ url('/') }}" class="btn btn-primary mt-3">Back to Home</a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- CTA Section -->
    <section class="ftco-intro ftco-section ftco-no-pt mt-4" id="footer">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12 text-center">
                    <div class="img" style="background-image: url({{ asset('images/bg_2.jpg') }});">
                        <div class="overlay"></div>
                        <h2>We Are BEST Safari Tanzania</h2>
                        <p class="text text-white">We can manage your dream to Experience the wonders of Tanzania</p>
                        <p class="mb-0"><a href="{{ url('/contact') }}" class="btn btn-primary px-4 py-3">Ask For A Quote</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
/* Filter Destinations */
.filter-header {
    font-size: 18px;
    color: #333;
}

.filter-destinations {
    padding: 20px 0;
    margin-bottom: 20px;
}

.filter-destinations .dest-links {
    text-align: center;
}

.filter-destinations .dest-links a {
    display: inline-block;
    padding: 10px 20px;
    margin: 5px;
    background: #f8f9fa;
    color: #333;
    text-decoration: none;
    border-radius: 25px;
    font-weight: 500;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.filter-destinations .dest-links a:hover,
.filter-destinations .dest-links a.Active {
    background: #1da853;
    color: white;
    border-color: #1da853;
}

/* Project Wrap - Card Style from Static Site */
.project-wrap {
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
    transition: all 0.3s ease;
}

.project-wrap:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(29, 168, 83, 0.2);
}

.project-wrap .img {
    display: block;
    height: 220px;
    background-size: cover;
    background-position: center center;
    position: relative;
    transition: all 0.3s ease;
}

.project-wrap:hover .img {
    transform: scale(1.02);
}

.project-wrap .text {
    position: relative;
}

.project-wrap .text h3 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 10px;
    line-height: 1.4;
}

.project-wrap .text h3 a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s ease;
}

.project-wrap .text h3 a:hover {
    color: #1da853;
}

.project-wrap .text .destination-tag {
    font-size: 14px;
    font-weight: 500;
    color: #666;
}

.project-wrap .text .location {
    color: #1da853;
    font-size: 14px;
    margin-bottom: 10px;
}

.project-wrap .text .location span {
    margin-right: 5px;
}

.project-wrap .text p {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 15px;
}

.project-wrap .text ul {
    list-style: none;
    padding: 0;
    margin: 0 0 15px 0;
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.project-wrap .text ul li {
    font-size: 13px;
    color: #555;
    display: flex;
    align-items: center;
    gap: 6px;
}

.project-wrap .text ul li span i {
    color: #1da853;
    font-size: 14px;
}

.project-wrap .text .read-more {
    display: inline-block;
    color: #1da853;
    font-weight: 600;
    text-decoration: none;
    font-size: 15px;
    transition: all 0.3s ease;
}

.project-wrap .text .read-more:hover {
    color: #157a3c;
    text-decoration: underline;
}

/* CTA Section */
.ftco-intro .img {
    background-size: cover;
    background-position: center;
    padding: 80px 20px;
    border-radius: 8px;
    position: relative;
}

.ftco-intro .img .overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(29, 168, 83, 0.85);
    border-radius: 8px;
}

.ftco-intro .img h2,
.ftco-intro .img p {
    position: relative;
    z-index: 1;
    color: white;
}

.ftco-intro .img h2 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 15px;
}

.ftco-intro .img .btn-primary {
    background: white;
    color: #1da853;
    border: none;
    font-weight: 600;
}

.ftco-intro .img .btn-primary:hover {
    background: #f0f0f0;
}

/* Pagination */
.dest-nav-block {
    margin-top: 30px;
}

.dest-nav-block .pagination {
    justify-content: center;
    gap: 8px;
}

.dest-nav-block .pagination .page-link {
    border-radius: 50%;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #1da853;
    color: #1da853;
    font-weight: 600;
    transition: all 0.3s ease;
}

.dest-nav-block .pagination .page-link:hover {
    background: #1da853;
    color: white;
}

.dest-nav-block .pagination .page-item.active .page-link {
    background: #1da853;
    border-color: #1da853;
}

/* Responsive */
@media (max-width: 768px) {
    .project-wrap .img {
        height: 180px;
    }
    
    .project-wrap .text h3 {
        font-size: 16px;
    }
    
    .filter-destinations .dest-links a {
        padding: 8px 15px;
        font-size: 13px;
        margin: 3px;
    }
    
    .ftco-intro .img {
        padding: 50px 15px;
    }
    
    .ftco-intro .img h2 {
        font-size: 24px;
    }
}
</style>
@endsection
