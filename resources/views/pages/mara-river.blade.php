@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/mara-river-dest-hero-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Mara River<i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Mara River</h1>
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
                  <h3><a href="{{ url('/pages/mara-river-migration') }}">Mara River | The Great Migration Spectacle</a></h3>
                  <h5>Serengeti (Start & End)</h5>
                  <ul>
                      <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $2,000 to $7,000</strong></li>
                      <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                      <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                      <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JULY to OCTOBER</strong></li>
                      <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                  </ul>
              </div>
              <div class="image-container">
                  <img
                      src="{{ asset('./images/Destinations/mara-river-dest-desc.jpg') }}"
                      alt="Mara River, The Great Migration Spectacle in Serengeti, Tanzania"
                  />
              </div>
          </div>

          <!-- Overview Section -->
          <div id="overview" class="destination-content fade-in-right">
              <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
              <div class="text">
                  <p class="location"><span class="fa fa-map-marker-alt"></span> Serengeti (Start & End)</p>
                  <p>Witness one of the world’s most incredible natural events at the <strong>Mara River</strong>. This river, located in the northern Serengeti, is the stage for the annual <strong>Great Migration</strong>, where millions of wildebeests, zebras, and gazelles cross its crocodile-filled waters in search of fresh grazing lands.</p>
                  <p>The Mara River offers a front-row seat to this awe-inspiring migration, providing visitors with a chance to see dramatic wildlife interactions and raw nature in action. Whether you’re a photographer or just a lover of nature, the Mara River crossing is a must-see experience that will leave you speechless.</p>
                  <p>For us, your safety and comfort are our priority. With expert guides, well-maintained facilities, and premium accommodations, we ensure your Mara River experience is unforgettable. Whether you’re a wildlife enthusiast, a photographer, or simply seeking adventure, the Mara River has something for everyone.</p>
                  <div class="image-container">
                      <img
                          src="{{ asset('./images/Destinations/mara-river-crossing-ov.jpg') }}"
                          alt="Wildebeest crossing the Mara River during the Great Migration, Tanzania"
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
                                              <i class="fas fa-binoculars"></i> <strong>Witness the Great Migration:</strong> Experience the dramatic river crossings of wildebeests, zebras, and gazelles as they brave crocodile-infested waters in search of greener pastures.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-camera"></i> <strong>Photography Safaris:</strong> Capture stunning shots of the Mara River crossings, wildlife interactions, and the raw beauty of the Serengeti.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-hiking"></i> <strong>Game Drives:</strong> Embark on thrilling game drives to spot lions, cheetahs, elephants, and other wildlife that gather near the river during the migration.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-dove"></i> <strong>Bird Watching:</strong> Spot a variety of bird species that inhabit the riverbanks, including kingfishers, herons, and African fish eagles.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-campground"></i> <strong>Camping Adventures:</strong> Spend a night under the stars near the river, surrounded by the sounds of the wilderness and the excitement of the migration.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Visit nearby Maasai villages to learn about their traditions, customs, and daily life. Participate in cultural activities and enjoy traditional dances.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-water"></i> <strong>River Walks:</strong> Take guided walks along the riverbanks to learn about the ecosystem and spot smaller wildlife and bird species.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-sun"></i> <strong>Sunset Views:</strong> Enjoy breathtaking sunsets over the Mara River, a perfect way to end an adventurous day.
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to witness the Great Migration?</span><br>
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
                                                  <strong>Flights to Serengeti:</strong>
                                                  The easiest way to reach the Mara River is by flying into <strong>Seronera Airstrip</strong> or <strong>Kogatende Airstrip</strong>, followed by a short drive to the river.
                                              </p>
                                          </li>
                                          <li>
                                              <p>
                                                  <i class="fas fa-car"></i>
                                                  <strong>Road Transfers:</strong>
                                                  For a scenic journey, travel to the Mara River by road from Arusha or other parts of the Serengeti. Our professional guides will ensure a comfortable and informative trip.
                                              </p>
                                          </li>
                                      </ul>
                                      <!-- -----Map of Location Here----- -->
                                      <h5>Routes to Mara River, Serengeti, Tanzania</h5>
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
                                              Experience the magic of the Mara River with guided camping safaris. Sleep under the stars, surrounded by the sounds of the wilderness and the excitement of the migration.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-hotel"></i> 
                                              <strong>Lodges and Camps:</strong> 
                                              Choose from a range of accommodations, each offering unique experiences:
                                              <ul>
                                                  <li><strong>Sayari Camp:</strong> A luxury camp offering stunning views of the Mara River and easy access to migration crossings.</li>
                                                  <li><strong>Serengeti Serena Safari Lodge:</strong> A boutique lodge located near the river, offering a serene and immersive experience.</li>
                                              </ul>
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to witness the Great Migration?</span><br>
                          <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Best Time to Visit Section -->
          <div id="best-time" class="destination-content fade-in-right">
              <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
              <ul>
                  <p>The best time to visit the Mara River is during the <strong>Great Migration season (July to October)</strong>, when millions of wildebeests, zebras, and gazelles cross the river in search of fresh grazing lands. This is the most dramatic and awe-inspiring time to witness the migration.</p>
                  <li><span><i class="fas fa-sun"></i></span>
                      <strong>July – October:</strong>
                      <p>The dry season is ideal for witnessing the river crossings, with clear skies and comfortable temperatures.</p>
                  </li>
                  <li><span><i class="fas fa-paw"></i></span>
                      <strong>November – June:</strong>
                      <p>The green season offers lush landscapes and is perfect for birdwatching and enjoying the park’s serene beauty, though the migration is less active during this time.</p>
                  </li>
                  <li> If you're interested in exploring the Mara River, please <br>
                    <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
          </div>
      </div>
  </div>
</section>

		<!-- Footer------------------------------------------------- -->
        
@endsection
