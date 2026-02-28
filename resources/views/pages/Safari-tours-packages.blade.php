@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/bg_1.jpg'); height: 418px;">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/index') }}">Home <i class="fa fa-chevron-right"></i></a></span> <span>Safari Packages <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Tanzania Safari Tours Packages</h1>
     </div>
 </div>
</div>

</section>


<section class="ftco-section ftco-animate" id="packages">
    <div class="container">
        <div class="row" id="tour-packages-container">
            <!-- Tour items will be dynamically inserted here -->
        </div>
    </div>
</section>


<section>
<div class="row mt-5">
    <div class="col text-center">
        <div class="dest-nav-block">
            <ul class="pagination">
                <li id="page-prev">&lt;</li>
                <li class="page-btn active" data-page="1">1</li>
                <li class="page-btn" data-page="2"><a href="{{ asset('#') }}">2</a></li>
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

      
@endsection
