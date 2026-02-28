@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest destination-list-hero" style="background-image: url('images/bg_1.jpg');  height: 418px;">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/index') }}">Home <i class="fa fa-chevron-right"></i></a></span> <span>Destinations<i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Destinations To Visit In Tanzania</h1>
     </div>
 </div>
</div>

</section>

<div class="ftco-section ftco-animate">
<h3 class="text-center mb-0 pt-1 font-weight-bold filter-header">Filter Destinations category</h3>
<div class="filter-destinations">
    <div class="dest-links">
          <a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}" class="Active">All Destinations</a>
          <a href="{{ url('/pages/Tanzania-National-Parks') }}">National Parks</a>
          <a href="{{ url('/pages/Mountains-Places-Tanzania') }}">Mountains Destinations</a>
          <a href="{{ url('/pages/Beaches-Tanzania') }}">Beaches & Lakes</a>
          <a href="{{ url('/pages/Game-Reserves-and-Rivers-in-Tanzania') }}">Games & Rivers</a>
          <a href="{{ url('/pages/Tanzania-Day-Tour') }}">Day Trips & Town Tour</a>
    </div>
</div>
<section class="ftco-section ftco-animate">
    <div class="container">
        <div class="row " id="tour-container">
            <!-- Tour items will be dynamically inserted here -->
        </div>
    </div>
</section>

<section>
<div class="row">
    <div class="col text-center">
        <div class="dest-nav-block">
            <ul class="pagination">
                <li id="page-prev">&lt;</li>
                <li class="page-btn active" data-page="1">1</li>
                <li class="page-btn" data-page="2"><a href="{{ asset('#page2') }}">2</a></li>
                <li class="page-btn" data-page="3"><a href="{{ asset('#') }}">3</a></li>
                <li class="page-btn" data-page="4"><a href="{{ asset('#') }}">4</a></li>
                <li class="page-btn" data-page="5"><a href="{{ asset('#') }}">5</a></li>
                <li class="page-next" >&gt;</li>
            </ul>
        </div>
    </div>
</div>
</section>


<section class="ftco-intro ftco-section ftco-no-pt mt-4" id="footer">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-12 text-center">
        <div class="img"  style="background-image: url(images/bg_2.jpg);">
          <div class="overlay"></div>
          <h2>We Are BEST Safari Tanzania</h2>
          <p class="text text-white">We can manage your dream to Experience the wonders of Tanzania</p>
          <p class="mb-0"><a href="{{ asset('#') }}" class="btn btn-primary px-4 py-3">Ask For A Quote</a></p>
        </div>
      </div>
    </div>
  </div>
</section>
</div>

		<!-- Footer------------------------------------------------- -->
		
@endsection
