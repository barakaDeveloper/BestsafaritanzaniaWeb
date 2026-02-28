@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/Kagera-River-dest-hero-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Kagera River<i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Kagera River</h1>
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
                  <h3><a href="{{ url('/pages/kagera-river-wildlife') }}">Kagera River | Tanzania’s Wildlife Oasis</a></h3>
                  <h5>Bukoba (Start & End)</h5>
                  <ul>
                      <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $900 to $3,500</strong></li>
                      <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                      <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                      <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                      <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                  </ul>
              </div>
              <div class="image-container">
                  <img
                      src="{{ asset('./images/Destinations/Kagera-River-dest-desc.jpg') }}"
                      alt="Kagera River, Tanzania’s Wildlife Oasis"
                  />
              </div>
          </div>

          <!-- Overview Section -->
          <div id="overview" class="destination-content fade-in-right">
              <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
              <div class="text">
                  <p class="location"><span class="fa fa-map-marker-alt"></span> Bukoba (Start & End)</p>
                  <p>Explore the tranquil yet mighty <strong>Kagera River</strong>, Tanzania’s lifeline and the longest tributary of <strong>Lake Victoria</strong>. This river, which flows through beautiful landscapes of Tanzania’s northwest, offers visitors stunning sights of lush wetlands, diverse bird species, and unique riverine ecosystems.</p>
                  <p>The Kagera River is rich in both natural beauty and cultural history, providing a peaceful escape for travelers interested in off-the-beaten-path adventures. Enjoy boat trips along the river, spot hippos and crocodiles, and explore the lush surroundings that support a vibrant array of wildlife.</p>
                  <p>For us, your safety and comfort are our priority. With expert guides, well-maintained facilities, and premium accommodations, we ensure your Kagera River experience is unforgettable. Whether you’re a nature enthusiast, a birdwatcher, or simply seeking tranquility, the Kagera River has something for everyone.</p>
                  <div class="image-container">
                      <img
                          src="{{ asset('./images/Destinations/kagera-River-ov.jpg') }}"
                          alt="Wildlife along the Kagera River, Tanzania"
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
                                              <i class="fas fa-ship"></i> <strong>Boat Trips:</strong> Cruise along the Kagera River to enjoy panoramic views of the lush wetlands and spot wildlife like hippos, crocodiles, and birds.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-binoculars"></i> <strong>Wildlife Spotting:</strong> Observe hippos, crocodiles, and other riverine wildlife in their natural habitat. The river is a haven for nature lovers.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-dove"></i> <strong>Bird Watching:</strong> With over 300 bird species, the Kagera River is a birdwatcher’s paradise. Spot species like the African fish eagle, kingfishers, and herons.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of the river’s scenic beauty, wildlife, and vibrant sunsets.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-hiking"></i> <strong>Nature Walks:</strong> Explore the lush surroundings of the river on guided nature walks, learning about the unique flora and fauna of the area.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Visit nearby villages to learn about local traditions, customs, and daily life. Participate in cultural activities and enjoy traditional dances.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-campground"></i> <strong>Camping:</strong> Spend a night under the stars near the river, surrounded by the sounds of nature and wildlife.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-water"></i> <strong>Fishing:</strong> Try your hand at fishing in the Kagera River, a popular activity among locals and visitors alike.
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to explore the Kagera River?</span>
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
                                                  <strong>Flights to Bukoba:</strong>
                                                  The easiest way to reach the Kagera River is by flying into <strong>Bukoba Airport</strong>, followed by a short drive to the river.
                                              </p>
                                          </li>
                                          <li>
                                              <p>
                                                  <i class="fas fa-car"></i>
                                                  <strong>Road Transfers:</strong>
                                                  For a scenic journey, travel to the Kagera River by road from Mwanza or other nearby towns. Our professional guides will ensure a comfortable and informative trip.
                                              </p>
                                          </li>
                                      </ul>
                                      <!-- -----Map of Location Here----- -->
                                      <h5>Routes to Kagera River, Tanzania</h5>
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
                                              Experience the magic of the Kagera River with guided camping safaris. Sleep under the stars, surrounded by the sounds of the river and wildlife.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-hotel"></i> 
                                              <strong>Lodges and Resorts:</strong> 
                                              Choose from a range of accommodations, each offering unique experiences:
                                              <ul>
                                                  <li><strong>Kagera River Lodge:</strong> A luxury lodge offering stunning views of the river and easy access to water activities.</li>
                                                  <li><strong>Bukoba Lakeside Resort:</strong> A boutique resort located near the river, offering a serene and immersive experience.</li>
                                              </ul>
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to explore the Kagera River?</span>
                          <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Best Time to Visit Section -->
          <div id="best-time" class="destination-content fade-in-right">
              <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
              <ul>
                  <p>The best time to visit the Kagera River is during the <strong>dry season (June to October)</strong>, when the weather is pleasant, and wildlife sightings are frequent. The <strong>green season (November to May)</strong> offers lush landscapes and is perfect for birdwatching and enjoying the river’s serene beauty.</p>
                  <li><span><i class="fas fa-sun"></i></span>
                      <strong>June – October:</strong>
                      <p>The dry season is ideal for boat trips, wildlife spotting, and outdoor activities, with clear skies and comfortable temperatures.</p>
                  </li>
                  <li><span><i class="fas fa-paw"></i></span>
                      <strong>November – May:</strong>
                      <p>The green season transforms the area into a lush paradise, perfect for nature lovers and photographers.</p>
                  </li>
                  <li> If you're interested in exploring the Kagera River, please <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
          </div>
      </div>
  </div>
</section>

		<!-- Footer------------------------------------------------- -->
		
@endsection
