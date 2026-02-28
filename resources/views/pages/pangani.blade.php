@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/pangani-river-dest-hero.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Pangani River<i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Pangani River</h1>
     </div>
 </div>
</div>

</section>

<section class="ftco-section ftco-animate">
  <div class="dest-container">
      <!-- Sidebar -->
      <div class="sidebar" id="sidebar">
          <a href="{{ asset('#') }}" data-target="overview"><i class="fas fa-info-circle"></i> Overview</a>
          <a href="{{ asset('#') }}" data-target="things"><i class="fas fa-list-ul"></i> Things To Do</a>
          <a href="{{ asset('#') }}" data-target="get_there"><i class="fas fa-location-dot"></i> How To Get There</a>
          <a href="{{ asset('#') }}" data-target="stay"><i class="fas fa-bed"></i> Where To Stay</a>
          <a href="{{ asset('#') }}" data-target="best-time"><i class="fas fa-calendar-alt"></i> Best Time to Visit</a>
      </div>

      <!-- Main Content -->
      <div class="content-container">
          <!-- Summary Default Content -->
          <div class="destination-content active" id="mainContent">
              <div class="text" id="summary">
                  <h3><a href="{{ url('/pages/pangani-river-rafting') }}">Pangani River | Rafting Adventure</a></h3>
                  <h5>Tanga, Tanzania</h5>
                  <ul>
                      <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $800 to $3,500</strong></li>
                      <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                      <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                      <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                      <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                  </ul>
              </div>
              <div class="image-container">
                  <img
                      src="{{ asset('./images/Destinations/Pangani-Tanzania-ov.webp') }}"
                      alt="Pangani River Rafting Adventure in Tanga, Tanzania"
                  />
              </div>
          </div>

          <!-- Overview Section -->
          <div id="overview" class="destination-content fade-in-right">
              <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
              <div class="text">
                  <p class="location"><span class="fa fa-map-marker-alt"></span> Tanga, Tanzania</p>
                  <p>Experience the thrill of <strong>white-water rafting</strong> along the <strong>Pangani River</strong>, a historic river that flows from the majestic <strong>Mount Kilimanjaro</strong> down to the <strong>Indian Ocean</strong>. This adventure-filled river is perfect for those seeking excitement and breathtaking landscapes.</p>
                  <p>Rafting down the Pangani offers a unique view of Tanzania's nature, with lush green forests lining the riverbanks and sightings of wildlife such as monkeys and exotic birds. Whether you're an adrenaline junkie or a nature lover, the Pangani River promises an unforgettable experience.</p>
                  <p>For us, your safety and comfort are our priority. With expert guides, top-quality rafting equipment, and premium accommodations, we ensure your Pangani River adventure is both thrilling and safe. Join us for an adventure that combines excitement, natural beauty, and unforgettable memories.</p>
                  <div class="image-container">
                      <img
                          src="{{ asset('./images/Destinations/pangani-dest.jpg') }}"
                          alt="White-water rafting on Pangani River, Tanga, Tanzania"
                      />
                  </div>
              </div>
          </div>

          <!-- Things To Do Section -->
          <div id="things" class="destination-content fade-in-right">
              <h2><i class="fa fa-list-ul pr-2"></i>Things To Do</h2>
              <div id="special-activities" class="content-section zoom-in">
                  <div class="tour-details">
                      <div class="tour-info">
                          <div class="trip-header-container">
                              <div class="trip-details">
                                  <ul class="trip-list">
                                      <li>
                                          <p>
                                              <i class="fas fa-water"></i> <strong>White-Water Rafting:</strong> Navigate the thrilling rapids of the Pangani River, suitable for both beginners and experienced rafters. Feel the adrenaline rush as you conquer the river’s challenges.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-hiking"></i> <strong>Nature Walks:</strong> Explore the lush forests and riverbanks on guided nature walks. Spot wildlife like monkeys, exotic birds, and vibrant flora.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-dove"></i> <strong>Bird Watching:</strong> The Pangani River is home to a variety of bird species. Bring your binoculars and spot kingfishers, herons, and other exotic birds.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of the river’s rapids, lush landscapes, and wildlife. The Pangani River offers endless opportunities for breathtaking photography.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-campground"></i> <strong>Riverside Camping:</strong> Spend a night under the stars near the riverbanks. Enjoy the sounds of the flowing river and wake up to stunning views.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-binoculars"></i> <strong>Wildlife Spotting:</strong> Keep an eye out for monkeys, otters, and other wildlife that frequent the riverbanks.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Visit nearby villages to learn about local traditions, customs, and daily life. Participate in cultural activities and enjoy traditional dances.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-swimmer"></i> <strong>Swimming in Natural Pools:</strong> Take a refreshing dip in the river’s natural pools, surrounded by stunning scenery.
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to raft the Pangani River?</span><br>
                          <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                      </div>
                  </div>
              </div>
          </div>

          <!-- How To Get There Section -->
          <div id="get_there" class="destination-content fade-in-right">
              <h2> <i class="fa fa-location-dot pr-2"></i>How To Get There</h2>
              <div id="special-activities" class="content-section">
                  <div class="tour-details">
                      <div class="tour-info">
                          <div class="trip-header-container">
                              <div class="trip-details">
                                  <div class="text">
                                      <ul class="trip-list">
                                          <li>
                                              <p>
                                                  <i class="fas fa-plane"></i> 
                                                  <strong>Flights to Tanga:</strong>
                                                  The easiest way to reach the Pangani River is by flying into <strong>Tanga Airport</strong>. Direct flights are available from Dar es Salaam and Zanzibar.
                                              </p>
                                          </li>
                                          <li>
                                              <p>
                                                  <i class="fas fa-car"></i>
                                                  <strong>Road Transfers:</strong>
                                                  For a scenic journey, travel to Pangani by road from Tanga, a 1-2 hour drive through picturesque landscapes. Our professional guides will ensure a comfortable and informative trip.
                                              </p>
                                          </li>
                                      </ul>
                                      <!-- -----Map of Location Here----- -->
                                      <h5>Routes to Pangani River, Tanga, Tanzania</h5>
                                      <div class="map-card">
                                          <div id="map"></div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Accommodation Section -->
          <div id="stay" class="destination-content fade-in-right">
              <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-bed pr-2"></i>Where To Stay</h2>
              <div id="special-activities">
                  <div class="tour-details">
                      <div class="tour-info">
                          <div class="trip-header-container">
                              <div class="trip-details">
                                  <ul class="trip-list">
                                      <li>
                                          <p>
                                              <i class="fas fa-campground"></i> 
                                              <strong>Riverside Camping:</strong> 
                                              Experience the magic of the Pangani River with guided camping safaris. Sleep under the stars, surrounded by the sounds of the flowing river.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-hotel"></i> 
                                              <strong>Lodges and Resorts:</strong> 
                                              Choose from a range of accommodations, each offering unique experiences:
                                              <ul>
                                                  <li><strong>Pangani River Lodge:</strong> A luxury lodge offering stunning views of the river and easy access to rafting activities.</li>
                                                  <li><strong>Tanga Beach Resort:</strong> A beachfront resort located near the river, offering a serene and relaxing experience.</li>
                                              </ul>
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to raft the Pangani River?</span><br>
                          <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Best Time to Visit Section -->
          <div id="best-time" class="destination-content fade-in-right">
              <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
              <ul>
                  <p>The best time to visit the Pangani River for rafting is during the <strong>dry season (June to October)</strong>, when water levels are ideal for thrilling rapids. The <strong>green season (November to May)</strong> offers lush landscapes and is perfect for nature walks and birdwatching.</p>
                  <li><span><i class="fas fa-sun"></i></span>
                      <strong>June – October:</strong>
                      <p>The dry season is perfect for white-water rafting, with optimal water levels and exciting rapids.</p>
                  </li>
                  <li><span><i class="fas fa-paw"></i></span>
                      <strong>November – May:</strong>
                      <p>The green season transforms the area into a lush paradise, ideal for nature lovers and birdwatchers.</p>
                  </li>
                  <li> If you're interested in exploring the Pangani River, please <br>
                    <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
          </div>
      </div>
  </div>
</section>


		<!-- Footer------------------------------------------------- -->
		
@endsection
