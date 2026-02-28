@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/materuni-waterfall-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Tanzania-Day-Tour') }}">Day Trips <i class="fa fa-chevron-right"></i></a></span> <span>Materuni Hiking <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Materuni waterfalls & coffee Tour</h1>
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
                  <h3><a href="{{ url('/pages/materuni-village-tour') }}">Materuni Village | Coffee & Waterfalls Tour</a></h3>
                  <h5>Moshi (Start), Materuni (End)</h5>
                  <ul>
                      <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $50 to $200</strong></li>
                      <li><span><i class="fas fa-campground"></i></span><strong>Day Trip Available</strong></li>
                      <li><span><i class="fas fa-hotel"></i></span><strong>Nearby Lodges Available</strong></li>
                      <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : YEAR-ROUND</strong></li>
                      <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a></span></li>
                  </ul>
              </div>
              <div class="image-container">
                  <img
                      src="{{ asset('./images/Destinations/materuni-waterfall-desc.jpg') }}"
                      alt="Materuni Village, Coffee & Waterfalls Tour in Tanzania"
                  />
              </div>
          </div>

          <!-- Overview Section -->
          <div id="overview" class="destination-content fade-in-right">
              <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
              <div class="text">
                  <p class="location"><span class="fa fa-map-marker-alt"></span> Moshi (Start), Materuni (End)</p>
                  <p>Explore the lush landscapes of <strong>Materuni Village</strong>, a hidden gem located at the foothills of Mount Kilimanjaro. Famous for its breathtaking waterfalls and vibrant coffee plantations, Materuni offers a unique blend of natural beauty and cultural immersion.</p>
                  <p>Experience a guided tour of the coffee-making process, from bean to cup, and learn about the traditional methods used by the local Chagga people. Afterward, take a refreshing hike to the stunning Materuni Waterfalls, where you can swim in the cool, clear waters and enjoy panoramic views of the surrounding area.</p>
                  <p>For us, your safety and comfort are our priority. With expert guides, well-maintained trails, and authentic cultural experiences, we ensure your visit to Materuni Village is unforgettable. Whether you’re a coffee enthusiast, a nature lover, or simply seeking a unique cultural experience, Materuni has something for everyone.</p>
                  <div class="image-container">
                      <img
                          src="{{ asset('./images/Destinations/materuni-village-coffee-tour-ov.jpg') }}"
                          alt="Materuni Waterfalls, Tanzania"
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
                                              <i class="fas fa-coffee"></i> <strong>Coffee Tour:</strong> Experience the traditional coffee-making process, from picking and roasting to brewing. Enjoy a fresh cup of coffee made by your own hands.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-hiking"></i> <strong>Hike to Materuni Waterfalls:</strong> Take a scenic hike through lush greenery to reach the stunning Materuni Waterfalls. Swim in the cool, refreshing waters and enjoy the breathtaking views.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of the waterfalls, coffee plantations, and panoramic views of Mount Kilimanjaro.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-users"></i> <strong>Cultural Interaction:</strong> Meet the local Chagga people, learn about their traditions, and participate in cultural activities like banana beer brewing.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-leaf"></i> <strong>Nature Walks:</strong> Explore the lush surroundings of Materuni Village on guided nature walks, learning about the local flora and fauna.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-utensils"></i> <strong>Local Cuisine:</strong> Enjoy a traditional Chagga lunch, featuring dishes like banana stew, roasted meat, and fresh fruits.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-binoculars"></i> <strong>Bird Watching:</strong> Spot a variety of bird species that inhabit the area, including sunbirds and weavers.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-shopping-bag"></i> <strong>Souvenir Shopping:</strong> Purchase handmade crafts and coffee beans as souvenirs to take home.
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to explore Materuni Village?</span><br>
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
                                                  The easiest way to reach Materuni Village is by road from Moshi. The journey takes approximately 1 hour, offering scenic views of the Tanzanian countryside.
                                              </p>
                                          </li>
                                          <li>
                                              <p>
                                                  <i class="fas fa-bus"></i>
                                                  <strong>Guided Tours:</strong>
                                                  Join a guided day trip from Moshi or Arusha, which includes transportation, a guide, and cultural activities. Our professional guides will ensure a comfortable and informative trip.
                                              </p>
                                          </li>
                                      </ul>
                                      <!-- -----Map of Location Here----- -->
                                      <h5>Routes to Materuni Village, Tanzania</h5>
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
                                                  <li><strong>Moshi Coffee Lodge:</strong> A cozy lodge located close to Materuni Village, offering easy access and a relaxing atmosphere.</li>
                                                  <li><strong>Arusha Serena Hotel:</strong> A luxury hotel in Arusha, perfect for travelers looking for a more upscale stay.</li>
                                              </ul>
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-campground"></i> 
                                              <strong>Camping:</strong> 
                                              For a more adventurous experience, consider camping near Materuni Village. Enjoy a night under the stars, surrounded by the sounds of nature.
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to explore Materuni Village?</span><br>
                          <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Best Time to Visit Section -->
          <div id="best-time" class="destination-content fade-in-right">
              <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
              <ul>
                  <p>The best time to visit Materuni Village is <strong>year-round</strong>, as the area offers a pleasant climate and lush landscapes throughout the year. However, the <strong>dry season (June to October)</strong> is particularly ideal for hiking and outdoor activities.</p>
                  <li><span><i class="fas fa-sun"></i></span>
                      <strong>June – October:</strong>
                      <p>The dry season is perfect for hiking to the waterfalls and exploring the coffee plantations, with clear skies and comfortable temperatures.</p>
                  </li>
                  <li><span><i class="fas fa-paw"></i></span>
                      <strong>November – May:</strong>
                      <p>The green season offers lush landscapes and fewer crowds, making it a peaceful time to visit.</p>
                  </li>
                  <li> If you're interested in visiting Materuni Village, please <br>
                    <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a></span></li>
              </ul>
          </div>
      </div>
  </div>
</section>

		<!-- Footer------------------------------------------------- -->
		
@endsection
