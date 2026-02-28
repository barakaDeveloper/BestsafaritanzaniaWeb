@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/kikuletwa-hot-springs-chemka-tanzania-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Tanzania-Day-Tour') }}">Day Trips <i class="fa fa-chevron-right"></i></a></span> <span>Chemka Hot Springs <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Chemka Hot Springs</h1>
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
                  <h3><a href="{{ url('/pages/kikuletwa-hot-springs') }}">Kikuletwa (Chemka) Hot Springs | Relaxation in Nature</a></h3>
                  <h5>Moshi (Start), Chemka (End)</h5>
                  <ul>
                      <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $100 to $500</strong></li>
                      <li><span><i class="fas fa-campground"></i></span><strong>Day Trip Available</strong></li>
                      <li><span><i class="fas fa-hotel"></i></span><strong>Nearby Lodges Available</strong></li>
                      <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : YEAR-ROUND</strong></li>
                      <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a></span></li>
                  </ul>
              </div>
              <div class="image-container">
                  <img
                      src="{{ asset('./images/Destinations/kikuletwa-hot-spring-desc.jpg') }}"
                      alt="Kikuletwa (Chemka) Hot Springs, Relaxation in Nature"
                  />
              </div>
          </div>

          <!-- Overview Section -->
          <div id="overview" class="destination-content fade-in-right">
              <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
              <div class="text">
                  <p class="location"><span class="fa fa-map-marker-alt"></span> Moshi (Start), Chemka (End)</p>
                  <p>Unwind at <strong>Kikuletwa (Chemka) Hot Springs</strong>, a hidden gem located in the heart of nature. Nestled amidst lush greenery and towering palm trees, these natural hot springs offer a serene escape from the hustle and bustle of everyday life. The warm, crystal-clear waters are perfect for soaking, swimming, and relaxing, while the surrounding area provides a picturesque setting for a day of tranquility.</p>
                  <p>Whether you’re looking to cool off after a safari, enjoy a peaceful picnic, or simply reconnect with nature, Kikuletwa Hot Springs is the ideal destination. The springs are fed by underground rivers, creating a refreshing oasis in the middle of the Tanzanian wilderness. It’s a must-visit spot for travelers seeking relaxation and natural beauty.</p>
                  <p>For us, your safety and comfort are our priority. With expert guides, well-maintained facilities, and convenient transportation, we ensure your visit to Kikuletwa Hot Springs is unforgettable. Whether you’re a solo traveler, a couple, or a family, this day trip offers something for everyone.</p>
                  <div class="image-container">
                      <img
                          src="{{ asset('./images/Destinations/kikuletwa-hot-spring-ov.jpg') }}"
                          alt="Crystal-clear waters of Kikuletwa Hot Springs, Tanzania"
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
                                              <i class="fas fa-swimmer"></i> <strong>Swim in the Hot Springs:</strong> Dive into the warm, crystal-clear waters of Kikuletwa Hot Springs, perfect for swimming and relaxation.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of the springs’ turquoise waters, lush surroundings, and vibrant wildlife.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-utensils"></i> <strong>Picnic by the Springs:</strong> Enjoy a delicious picnic in the shade of palm trees, surrounded by the soothing sounds of nature.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-hiking"></i> <strong>Nature Walks:</strong> Explore the surrounding area on guided nature walks, learning about the local flora and fauna.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-binoculars"></i> <strong>Wildlife Spotting:</strong> Keep an eye out for monkeys, birds, and other wildlife that frequent the area.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-sun"></i> <strong>Sunbathing:</strong> Relax on the sandy banks of the springs and soak up the warm Tanzanian sun.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-users"></i> <strong>Group Activities:</strong> Bring friends or family and enjoy a fun day of swimming, games, and relaxation.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-leaf"></i> <strong>Meditation and Yoga:</strong> Find your inner peace with a meditation or yoga session by the tranquil waters of the springs.
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to relax at Kikuletwa Hot Springs?</span>
                          <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a>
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
                                                  <i class="fas fa-car"></i> 
                                                  <strong>Road Transfers:</strong>
                                                  The easiest way to reach Kikuletwa Hot Springs is by road from Moshi or Arusha. The journey takes approximately 1.5 to 2 hours, offering scenic views of the Tanzanian countryside.
                                              </p>
                                          </li>
                                          <li>
                                              <p>
                                                  <i class="fas fa-bus"></i>
                                                  <strong>Guided Tours:</strong>
                                                  Join a guided day trip from Moshi or Arusha, which includes transportation, a guide, and sometimes a picnic lunch. Our professional guides will ensure a comfortable and informative trip.
                                              </p>
                                          </li>
                                      </ul>
                                      <!-- -----Map of Location Here----- -->
                                      <h5>Routes to Kikuletwa Hot Springs, Tanzania</h5>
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
                                              <i class="fas fa-hotel"></i> 
                                              <strong>Nearby Lodges:</strong> 
                                              Choose from a range of accommodations in Moshi or Arusha, each offering unique experiences:
                                              <ul>
                                                  <li><strong>Moshi Hot Springs Lodge:</strong> A comfortable lodge located close to the springs, offering easy access and a relaxing atmosphere.</li>
                                                  <li><strong>Arusha Serena Hotel:</strong> A luxury hotel in Arusha, perfect for travelers looking for a more upscale stay.</li>
                                              </ul>
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-campground"></i> 
                                              <strong>Camping:</strong> 
                                              For a more adventurous experience, consider camping near the springs. Enjoy a night under the stars, surrounded by the sounds of nature.
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to relax at Kikuletwa Hot Springs?</span>
                          <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Best Time to Visit Section -->
          <div id="best-time" class="destination-content fade-in-right">
              <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
              <ul>
                  <p>The best time to visit Kikuletwa Hot Springs is <strong>year-round</strong>, as the springs offer a refreshing escape regardless of the season. However, the <strong>dry season (June to October)</strong> is particularly pleasant, with clear skies and comfortable temperatures.</p>
                  <li><span><i class="fas fa-sun"></i></span>
                      <strong>June – October:</strong>
                      <p>The dry season is ideal for swimming and outdoor activities, with minimal rainfall and warm weather.</p>
                  </li>
                  <li><span><i class="fas fa-paw"></i></span>
                      <strong>November – May:</strong>
                      <p>The green season offers lush landscapes and fewer crowds, making it a peaceful time to visit.</p>
                  </li>
                  <li> If you're interested in visiting Kikuletwa Hot Springs, please <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a></span></li>
              </ul>
          </div>
      </div>
  </div>
</section>


		<!-- Footer------------------------------------------------- -->
		
@endsection
