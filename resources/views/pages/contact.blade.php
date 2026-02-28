@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest destination-list-hero" style="background-image: url('images/bg_1.jpg'); height: 418px;">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/index') }}">Home <i class="fa fa-chevron-right"></i></a></span> <span>Contacts<i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Contacts & Social Media</h1>
     </div>
 </div>
</div>
</section>

<!-- CONTACT -->
  <section class="contact-section ftco-section ftco-animate">
    <div class="container mt-4 pt-5">
      <div class="row">
        <div class="col-md-4">
          <div class="project-wrap ">
              <div class="text p-4 rounded-lg box">
                  <h3 style="font-weight: 1000; font-size: 20px; text-align: center;">Mobile Phone</h3>

                  <div class="contact-info">
                    <div class=" icon d-flex align-items-center justify-content-center">
                      <span class="fa fa-phone"></span>
                    </div>
                  </div><br>
                  <p class="text-center"><a href="{{ asset('tel:+255 623 171 089') }}">+255 623 171 089</a></p>
              </div>
          </div>
          </div>
        
        <div class="col-md-4">
          <div class="project-wrap ">
              <div class="text p-4 rounded-lg box">
                  <h3 style="font-weight: 1000; font-size: 20px; text-align: center;">Email Address</h3>

                  <div class="contact-info">
                    <div class=" icon d-flex align-items-center justify-content-center">
                      <span class="fas fa-envelope"></span>
                    </div>
                  </div><br>
                  <p class="text-center"><a href="{{ asset('mailto:bmsafaristanzania@gmail.com') }}">bestsafaritours@gmail.com</a></p>
              </div>
          </div>
          </div>
        
        <div class="col-md-4">
          <div class="project-wrap ">
              <div class="text p-4 rounded-lg box">
                  <h3 style="font-weight: 1000; font-size: 20px; text-align: center;">Location</h3>

                  <div class="contact-info">
                    <div class=" icon d-flex align-items-center justify-content-center">
                      <span class="fa fa-location-dot"></span>
                    </div>
                  </div>
                  <p class="text-center"><a href="{{ asset('#') }}"> 2235 Sokoine Road, Arusha TANZANIA</a></p>
              </div>
          </div>
      </div>
      </div>
    </div>


           <div class="social-media">
                 <h3 style="font-weight: 1000; font-size: 30px; text-align: center;">Social Media</h3>
          </div>



<div class="container mt-5 pt-5">
  <div class="row">

    <div class="col-md-4">
      <div class="project-wrap ">
          <div class="text p-3 rounded-lg box">
              <h3 style="font-weight: 1000; font-size: 20px; text-align: center;">Facebook</h3>
              <a href="https://www.facebook.com/BESTSafariTours" target="_blank">
              <div class="contact-info">
                <div class=" icon d-flex p-4 align-items-center justify-content-center">
                  <span class="fab fa-facebook"></span>
                </div>
              </div>
              <p class="text-center">BEST Safari Tours</p>
            </a>
          </div>
      </div>
      </div>
    
    <div class="col-md-4">
      <div class="project-wrap ">
          <div class="text p-3 rounded-lg box">
              <h3 style="font-weight: 1000; font-size: 20px; text-align: center;">Instagram</h3>
              <a href="https://www.instagram.com/BESTSafariTours" target="_blank">
              <div class="contact-info">
                <div class=" icon d-flex align-items-center justify-content-center">
                  <span class="fab fa-instagram"></span>
                </div>
              </div>
              <p class="text-center">BEST Safari Tours</p>
            </a>
          </div>
      </div>
      </div>
    
    <div class="col-md-4">
      <div class="project-wrap ">
          <div class="text p-3 rounded-lg box">
              <h3 style="font-weight: 1000; font-size: 20px; text-align: center;">Twitter</h3>
              <a href="https://twitter.com/BESTSafariTours" target="_blank">
              <div class="contact-info">
                <div class=" icon d-flex align-items-center justify-content-center">
                  <span class="fab fa-twitter"></span>
                </div>
              </div>
              <p class="text-center">BEST Safari Tours</p>
            </a>
          </div>
      </div>
    </div>
  </div>
  </div>
</section>



  <section class="ftco-section contact-section ftco-no-pt">
  <div class="container">
    <div class="row block-9">
      <div class="col-md-6 order-md-last d-flex">
        <form action="#" class="bg-light p-5 contact-form">
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Your Name">
          </div>
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Your Email">
          </div>
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Subject">
          </div>
          <div class="form-group">
            <textarea name="" id="" cols="30" rows="7" class="form-control" placeholder="Message"></textarea>
          </div>
          <div class="form-group">
            <input type="submit" value="Send Message" class="btn btn-primary py-3 px-5">
          </div>
        </form>
        
      </div>

      <div class="col-md-6 d-flex">
       <div id="map" class="bg-white">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3982.90226839545!2d36.679351074079754!3d-3.37406114147043!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x18371c91aa2bbfe7%3A0x71cb620b62ee4020!2sMeru%20House%20Inn!5e0!3m2!1sen!2stz!4v1730909548010!5m2!1sen!2stz" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
       </div>
     </div>
   </div>
 </div>
</section>

		<!-- Footer------------------------------------------------- -->
		
@endsection
