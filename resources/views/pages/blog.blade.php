@extends('layouts.app')

@section('content')

  
<section class="ftco-section ftco-animate">
     <div class="container">
          <img src="{{ asset('./images/Page-Not-Found-Animation.gif') }}" alt=" Page Not Found" class="img-fluid">
          <h1>Oops!</h1>
          <h3>Page Not Found</h3>
        <a href="{{ url('/pages/packages') }}"><button class="btn btn-primary btn-lg btn-block mt-3 mb-3 text-white font-weight-bold text-uppercase p-3 text-center text-decoration-none border-0 shadow shadow-lg p-3 mb-5 bg-body rounded">Safari Packages</button></a>
     </div>
</section>


<script src="{{ asset('js/allDestination.js') }}"></script>
<script src="{{ asset('js/destination.js') }}"></script>
<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/jquery-migrate-3.0.1.min.js') }}"></script>
<script src="{{ asset('js/popper.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/jquery.easing.1.3.js') }}"></script>
<script src="{{ asset('js/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('js/jquery.stellar.min.js') }}"></script>
<script src="{{ asset('js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('js/jquery.animateNumber.min.js') }}"></script>
<script src="{{ asset('js/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('js/scrollax.min.js') }}"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
<script src="{{ asset('js/google-map.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>


@endsection
