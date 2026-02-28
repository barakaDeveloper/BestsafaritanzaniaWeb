@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/tarangire-Np-dest-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/index') }}">Home <i class="fa fa-chevron-right"></i></a></span> <span>About Us<i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread  px-4">About Us</h1>
     </div>
 </div>
</div>

</section>

  
<section class="ftco-section ftco-animate">

     <div class="container">
          <!-- Hero Heading Section -->
          <div class="row">
              <div class="col-md-12 heading-section text-center ftco-animate">
                  <h2 class="mb-4">Discover Tanzania with BEST Safari Tanzania</h2>
                  <p class="lead">Your Trusted Local Experts for Unforgettable African Adventures</p>
              </div>                
          </div>
      
          <!-- Why Choose Us Section -->
          <div class="row mt-3 ftco-animate">
              <div class="col-md-12">
                  <h4 class="text-center mb-4"><strong>Why Travel with BEST Safari Tanzania?</strong></h4>
                  <div class="row">
                      <div class="col-md-4 page-1-package">
                          <div class="project-wrap">
                              <div class="img" style="background-image: url(images/Local-Expertise.png);"></div>
                              <div class="text p-4">
                                  <h3><strong>Local Expertise</strong></h3>
                                  <p>Born and raised in Tanzania, our guides offer unmatched knowledge of wildlife behavior, hidden gems, and cultural insights you won’t find in guidebooks.</p>
                              </div>
                          </div>
                      </div>
                      <div class="col-md-4 page-1-package">
                          <div class="project-wrap">
                              <div class="img" style="background-image: url(images/ecosystems.png);"></div>
                              <div class="text p-4">
                                  <h3><strong>Ethical & Sustainable</strong></h3>
                                  <p>We prioritize low-impact tourism, support local communities, and partner with conservancies to protect Tanzania’s pristine ecosystems and wildlife habitats.</p>
                              </div>
                          </div>
                      </div>
                      <div class="col-md-4 page-1-package">
                          <div class="project-wrap">
                              <div class="img" style="background-image: url(images/customized-safari.jpg);"></div>
                              <div class="text p-4">
                                  <h3><strong>Customizable Tours</strong></h3>
                                  <p>From luxury lodges to adventurous camping, we craft personalized itineraries that match your travel style and bucket-list dreams for Tanzania wildlife.</p>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      
          <!-- Our Story Section -->
          <div class="row mt-5 ftco-animate">
              <div class="col-md-6">
                  <h2><strong>Our Tanzanian Roots</strong></h2>
                  <p>Founded in Tanzania in 2022, BEST Safari Tanzania grew from a family passion for sharing Tanzania’s wonders. Today, we’re a team of certified guides, wildlife biologists, and hospitality experts dedicated to authentic, unforgettable safaris.</p>
                  <ul class="custom-list">
                      <li><strong>10,000+</strong> satisfied travelers since inception</li>
                      <li><strong>98%</strong> 5-star Tripadvisor ratings</li>
                      <li><strong>100%</strong> Tanzanian-owned and operated</li>
                  </ul>
              </div>
              <div class="col-md-6">
                  <div class="img" style="background-image: url(./images/Lion-eating.jpg); min-height: 300px;"></div>
              </div>
          </div>
      
          <!-- Client Expectations Section -->
          <div class="row mt-5 py-5">
               <div class="col-md-12">
               <h2 class="text-center mb-5"><strong>The BEST Safari Tanzania Difference</strong></h2>
               <div class="row d-flex align-items-stretch">
                    
                    <!-- Value Commitment -->
                    <div class="col-md-4 mb-4 ftco-animate">
                         <div class="project-wrap h-100 p-4 shadow-sm rounded" style="border: 1px solid #28a745;"> <!-- Green border added -->
                              <div class="feature-box text-center h-100 d-flex flex-column">
                                   <span class="icon-diamond display-4 text-warning mb-3"></span>
                                   <h4 class="mb-3"><strong>Premium Value Guarantee</strong></h4>
                                   <div class="mb-3">
                                   <p>We optimize every dollar for unforgettable experiences:</p>
                                   <ul class="text-left pl-3">
                                        <li>Exclusive lodge partnerships for VIP upgrades</li>
                                        <li>All park fees & conservation levies included</li>
                                        <li>No hidden charges - full cost transparency</li>
                                   </ul>
                                   </div>
                                   <p class="mt-auto font-italic" style="color : #28a745;">"Our clients save 15-20% vs. booking elements separately"</p>
                              </div>
                         </div>
                    </div>
          
                    <!-- Customization -->
                    <div class="col-md-4 mb-4 ftco-animate">
                         <div class="project-wrap h-100 p-4 shadow-sm rounded" style="border: 1px solid #28a745;">
                              <div class="feature-box text-center h-100 d-flex flex-column">
                                   <span class="icon-puzzle-piece display-4 text-warning mb-3"></span>
                                   <h4 class="mb-3"><strong>Your Vision, Our Expertise</strong></h4>
                                   <div class="mb-3">
                                   <p>Tailor-made itineraries featuring:</p>
                                   <ul class="text-left pl-3">
                                        <li>Private guide or group tour options</li>
                                        <li>Flexible pacing (adventure or leisure focus)</li>
                                        <li>Special interest add-ons (photography, birding, etc.)</li>
                                   </ul>
                                   </div>
                                   <p class="mt-auto font-italic" style="color : #28a745;">"87% of our safaris are completely customized"</p>
                              </div>
                         </div>
                    </div>
          
                    <!-- Ethical Operations -->
                    <div class="col-md-4 mb-4 ftco-animate">
                         <div class="project-wrap h-100 p-4 shadow-sm rounded" style="border: 1px solid #28a745;">
                              <div class="feature-box text-center h-100 d-flex flex-column">
                                   <span class="icon-leaf display-4 text-warning mb-3"></span>
                                   <h4 class="mb-3"><strong>Ethical & Sustainable</strong></h4>
                                   <div class="mb-3">
                                   <p>Travel with purpose through our:</p>
                                   <ul class="text-left pl-3">
                                        <li>Carbon-neutral safari vehicles</li>
                                        <li>Fair wage guarantee for all staff</li>
                                        <li>5% of profits funding local schools</li>
                                   </ul>
                                   </div>
                                   <p class="mt-auto font-italic " style="color : #28a745;">"Certified by Sustainable Tanzania Tourism Initiative"</p>
                              </div>
                         </div>
                    </div>
          
               </div>
          
               <!-- Second Row -->
               <div class="row d-flex align-items-stretch mt-4">
                    
                    <!-- Payment Flexibility -->
                    <div class="col-md-4 mb-4 ftco-animate">
                         <div class="project-wrap h-100 p-4 shadow-sm rounded" style="border: 1px solid #28a745;">
                              <div class="feature-box text-center h-100 d-flex flex-column">
                                   <span class="icon-credit-card display-4 text-warning mb-3"></span>
                                   <h4 class="mb-3"><strong>Stress-Free Payments</strong></h4>
                                   <div class="mb-3">
                                   <p>Designed for your convenience:</p>
                                   <ul class="text-left pl-3">
                                        <li>Secure online payment portal</li>
                                        <li>Installment plans available</li>
                                        <li>No-surprise cancellation policy</li>
                                   </ul>
                                   </div>
                                   <p class="mt-auto font-italic " style="color : #28a745;">"0% deposit required until 30 days before travel"</p>
                              </div>
                         </div>
                    </div>
          
                    <!-- Local Advantage -->
                    <div class="col-md-4 mb-4 ftco-animate">
                         <div class="project-wrap h-100 p-4 shadow-sm rounded" style="border: 1px solid #28a745;">
                              <div class="feature-box text-center h-100 d-flex flex-column">
                                   <span class="icon-flag display-4 text-warning mb-3"></span>
                                   <h4 class="mb-3"><strong>Authentic Local Insight</strong></h4>
                                   <div class="mb-3">
                                   <p>Born from Tanzanian roots:</p>
                                   <ul class="text-left pl-3">
                                        <li>100% locally owned and operated</li>
                                        <li>Direct community partnerships</li>
                                        <li>Exclusive access to cultural experiences</li>
                                   </ul>
                                   </div>
                                   <p class="mt-auto font-italic " style="color : #28a745;">"Recommended by Tanzania Tourist Board since 2023"</p>
                              </div>
                         </div>
                    </div>
          
                    <!-- Support -->
                    <div class="col-md-4 mb-4 ftco-animate">
                         <div class="project-wrap h-100 p-4 shadow-sm rounded" style="border: 1px solid #28a745;">
                              <div class="feature-box text-center h-100 d-flex flex-column">
                                   <span class="icon-lifesaver display-4 text-warning mb-3"></span>
                                   <h4 class="mb-3"><strong>End-to-End Support</strong></h4>
                                   <div class="mb-3">
                                   <p>We're with you at every step:</p>
                                   <ul class="text-left pl-3">
                                        <li>Dedicated trip coordinator</li>
                                        <li>24/7 emergency response team</li>
                                        <li>Post-trip follow-up service</li>
                                   </ul>
                                   </div>
                                   <p class="mt-auto font-italic " style="color : #28a745;">"Average query response time: 2.3 hours"</p>
                              </div>
                         </div>
                    </div>
          
               </div>
               </div>
          </div>
          <!-- Certifications/Partners Section -->
          <div class="row mt-4 ftco-animate">
              <div class="col-md-12 text-center">
                  <h3 class="mb-3"><strong>Proudly Partnered With:</strong></h3>
                  <img src="{{ asset('images/tanzania-tourism-board-logo.png') }}" alt="Tanzania Tourist Board Certified" class="partner-logo">
                  <img src="{{ asset('images/sustainable-tourism-logo.png') }}" alt="Sustainable Tourism Certified" class="partner-logo">
                  <img src="{{ asset('images/atta-member.png') }}" alt="African Travel & Tourism Association Member" class="partner-logo">
              </div>
          </div>
      </div>
</section>
  

		<!-- Footer------------------------------------------------- -->
		
@endsection
