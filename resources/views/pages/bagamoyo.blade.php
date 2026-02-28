@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/bagamoyo-dest-hero.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Bagamoyo Island <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Bagamoyo Island</h1>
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
                  <h3><a href="{{ url('/pages/bagamoyo-island-historic') }}">Bagamoyo Island | Historic Beauty by the Sea</a></h3>
                  <h5>Dar es Salaam (Start), Bagamoyo (End)</h5>
                  <ul>
                      <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $600 to $2,500</strong></li>
                      <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                      <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                      <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                      <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                  </ul>
              </div>
              <div class="image-container">
                  <img
                      src="{{ asset('./images/Destinations/bagamoyo-dest-desc.jpg') }}"
                      alt="Bagamoyo Island Historic Beauty by the Sea, Tanzania"
                  />
              </div>
          </div>

          <!-- Overview Section -->
          <div id="overview" class="destination-content fade-in-right">
              <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
              <div class="text">
                  <p class="location"><span class="fa fa-map-marker-alt"></span> Dar es Salaam (Start), Bagamoyo (End)</p>
                  <p>Step back in time with a visit to <strong>Bagamoyo Island</strong>, an island rich in history, culture, and natural beauty. Located near the historical town of Bagamoyo, this island offers peaceful beaches and a chance to explore Tanzania's fascinating past.</p>
                  <p>Once a key trading post, Bagamoyo Island is filled with stories of explorers, missionaries, and traders. Visit ancient ruins, relax on pristine beaches, and enjoy the slow pace of island life.</p>
                  <p>For us, your safety and comfort are our priority. With expert guides, well-maintained facilities, and premium accommodations, we ensure your Bagamoyo Island experience is unforgettable. Whether you’re a history buff, a beach lover, or simply seeking tranquility, Bagamoyo Island has something for everyone.</p>
                  <div class="image-container">
                      <img
                          src="{{ asset('./images/Destinations/bagamoyo-dest2.jpeg') }}"
                          alt="Ancient ruins on Bagamoyo Island, Tanzania"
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
                                              <i class="fas fa-landmark"></i> <strong>Explore Ancient Ruins:</strong> Visit the island’s historic ruins, including old trading posts, missionary buildings, and colonial-era structures.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-umbrella-beach"></i> <strong>Relax on Pristine Beaches:</strong> Unwind on the island’s peaceful beaches, surrounded by the serene beauty of the Indian Ocean.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of the island’s historic sites, scenic beaches, and vibrant sunsets.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-ship"></i> <strong>Boat Rides:</strong> Take a boat ride around the island to enjoy panoramic views of the coastline and spot marine life.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Visit nearby Bagamoyo town to learn about local traditions, customs, and daily life. Participate in cultural activities and enjoy traditional dances.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-swimmer"></i> <strong>Swimming and Snorkeling:</strong> Dive into the warm, clear waters of the Indian Ocean and explore vibrant coral reefs.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-campground"></i> <strong>Camping:</strong> Spend a night under the stars on the island, surrounded by the sounds of the ocean and nature.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-binoculars"></i> <strong>Bird Watching:</strong> Spot a variety of bird species that inhabit the island’s shores and nearby mangroves.
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to explore Bagamoyo Island?</span>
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
                                                  <strong>Flights to Dar es Salaam:</strong>
                                                  The easiest way to reach Bagamoyo Island is by flying into <strong>Dar es Salaam Airport</strong>, followed by a short drive to Bagamoyo town.
                                              </p>
                                          </li>
                                          <li>
                                              <p>
                                                  <i class="fas fa-car"></i>
                                                  <strong>Road Transfers:</strong>
                                                  For a scenic journey, travel to Bagamoyo by road from Dar es Salaam, a 1-2 hour drive through picturesque landscapes. Our professional guides will ensure a comfortable and informative trip.
                                              </p>
                                          </li>
                                          <li>
                                              <p>
                                                  <i class="fas fa-ship"></i>
                                                  <strong>Boat Transfers:</strong>
                                                  From Bagamoyo town, take a short boat ride to the island, offering stunning views of the coastline.
                                              </p>
                                          </li>
                                      </ul>
                                      <!-- -----Map of Location Here----- -->
                                      <h5>Routes to Bagamoyo Island, Tanzania</h5>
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
                                              <strong>Beachside Camping:</strong> 
                                              Experience the magic of Bagamoyo Island with guided camping safaris. Sleep under the stars, surrounded by the sounds of the ocean.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-hotel"></i> 
                                              <strong>Lodges and Resorts:</strong> 
                                              Choose from a range of accommodations, each offering unique experiences:
                                              <ul>
                                                  <li><strong>Bagamoyo Beach Resort:</strong> A luxury resort offering stunning views of the Indian Ocean and easy access to the island.</li>
                                                  <li><strong>Kaole Beach Cottages:</strong> A boutique lodge located near the island, offering a serene and immersive experience.</li>
                                              </ul>
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to explore Bagamoyo Island?</span>
                          <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Best Time to Visit Section -->
          <div id="best-time" class="destination-content fade-in-right">
              <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
              <ul>
                  <p>The best time to visit Bagamoyo Island is during the <strong>dry season (June to October)</strong>, when the weather is pleasant, and outdoor activities are at their best. The <strong>green season (November to May)</strong> offers lush landscapes and is perfect for enjoying the island’s serene beauty.</p>
                  <li><span><i class="fas fa-sun"></i></span>
                      <strong>June – October:</strong>
                      <p>The dry season is ideal for exploring historic sites, relaxing on beaches, and enjoying water activities.</p>
                  </li>
                  <li><span><i class="fas fa-paw"></i></span>
                      <strong>November – May:</strong>
                      <p>The green season transforms the island into a lush paradise, perfect for nature lovers and photographers.</p>
                  </li>
                  <li> If you're interested in exploring Bagamoyo Island, please <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
          </div>
      </div>
  </div>
</section>

		<!-- Footer------------------------------------------------- -->
		
@endsection
