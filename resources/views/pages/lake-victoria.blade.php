@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/Victoria-hero-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Lake Victoria <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Lake Victoria</h1>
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
                  <h3><a href="{{ url('/pages/lake-victoria') }}">Lake Victoria</a></h3>
                  <h5>Africa's Largest Lake | Serene Landscapes & Cultural Richness</h5>
                  <ul>
                      <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $1,000 to $4,000</strong></li>
                      <li><span><i class="fas fa-umbrella-beach"></i></span><strong>Beach Resorts Available</strong></li>
                      <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                      <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                      <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                  </ul>
              </div>
              <div class="image-container">
                <img
                  src="{{ asset('./images/Destinations/lake-victoria-ov.jpg') }}"
                  alt="Lake Victoria Serene Landscapes"/>
              </div>
          </div>

            <!-- Overview Section -->
          <div id="overview" class="destination-content fade-in-right">
                  <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                  <div class="text">
                    <p class="location"><span class="fa fa-map-marker-alt"></span> Mwanza (Starts), Lake Victoria (End) </p>
                    <p>Explore the tranquil beauty of <strong>Lake Victoria</strong>, the largest freshwater lake in Africa and the source of the Nile River. Located in northern Tanzania, Lake Victoria offers visitors serene landscapes, vibrant fishing villages, and a rich cultural experience.</p>
                      
                    <p>The lake is home to diverse bird species, making it a haven for birdwatchers. You can enjoy boat rides, visit local islands, and immerse yourself in the everyday life of the communities that depend on the lake’s waters. Whether you're interested in nature, culture, or relaxation, Lake Victoria provides a unique and peaceful escape.</p>
              
                    <p>For us, your safety and comfort are our priority. With expert guides, well-maintained vehicles, and premium accommodations, we ensure your Lake Victoria experience is unforgettable. Whether you’re a nature enthusiast, a photographer, or simply seeking tranquility, Lake Victoria has something for everyone.</p>
                        
                    <div class="image-container">
                      <img
                      src="{{ asset('./images/Destinations/lake-victoria-desc.jpg') }}"
                      alt="Birdwatching at Lake Victoria"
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
                                            <i class="fas fa-ship"></i> <strong>Boat Rides:</strong> Enjoy a serene boat ride on Lake Victoria, where you can take in the stunning views of the lake and its surrounding landscapes. Visit local islands and explore their unique charm.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-dove"></i> <strong>Bird Watching:</strong> With over 350 bird species, Lake Victoria is a birdwatcher’s paradise. Spot species like the African fish eagle, kingfishers, and herons.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Explore the vibrant fishing villages around Lake Victoria and learn about the local culture and traditions. Participate in cultural activities and enjoy traditional dances.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of Lake Victoria’s landscapes, birdlife, and vibrant fishing villages. The lake’s serene beauty provides endless opportunities for photography.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-fish"></i> <strong>Fishing Excursions:</strong> Join local fishermen on a fishing excursion and learn about their traditional fishing techniques. Enjoy the catch of the day prepared with local flavors.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-umbrella-beach"></i> <strong>Beach Relaxation:</strong> Unwind on the shores of Lake Victoria, where you can enjoy the soft sand and crystal-clear waters. The lake’s serene environment is perfect for relaxation.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-hiking"></i> <strong>Nature Walks:</strong> Explore the scenic landscapes around Lake Victoria on guided nature walks. Enjoy breathtaking views of the lake and surrounding hills.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-water"></i> <strong>Visit the Source of the Nile:</strong> Discover the source of the Nile River, one of the most iconic landmarks in Africa. Learn about the history and significance of this natural wonder.
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Quote Button -->
                    <div class="quote-section">
                        <span class="quote-text">Ready to explore Lake Victoria?</span><br>
                        <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                    </div>
                </div>
            </div>
            </div>

            <!-- How To Get There Section -->
            <div id="get_there" class="destination-content  fade-in-right">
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
                                              <strong>Flights to Mwanza:</strong>
                                              The easiest way to reach Lake Victoria is by flying into <strong>Mwanza Airport (MWZ)</strong>. Direct flights are available from Dar es Salaam and other major cities.
                                          </p>
                                      </li>
                                    <li>
                                          <p>
                                              <i class="fas fa-car"></i>
                                              <strong>Road Transfers:</strong>
                                              For a scenic journey, travel to Lake Victoria by road from Mwanza, a short drive through picturesque landscapes. Our professional guides will ensure a comfortable and informative trip.
                                          </p>
                                      </li>
                                  </ul>
                                        <!-- -----Map of Location Here----- -->
                                        <h5>Routes to Lake Victoria, Tanzania</h5>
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
          <div id="stay" class="destination-content  fade-in-right">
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
                                <strong>Beach Resorts:</strong> 
                                Stay in luxurious beachfront resorts offering stunning lake views and world-class amenities. Popular options include:
                                <ul>
                                    <li><strong>Malaika Beach Resort:</strong> A luxury resort offering stunning views of Lake Victoria and easy access to the lake.</li>
                                    <li><strong>Serenity on the Lake:</strong> A boutique resort located on the shores of Lake Victoria, offering a serene and immersive experience.</li>
                                </ul>
                            </p>
                        </li>
                        <li>
                            <p>
                                <i class="fas fa-home"></i> 
                                <strong>Private Villas:</strong> 
                                Enjoy privacy and exclusivity in a private villa. Options include:
                                <ul>
                                    <li><strong>Lake Victoria Lodge:</strong> A luxury lodge offering spacious villas and direct lake access.</li>
                                    <li><strong>Victoria Suites:</strong> A comfortable lodge located near the lake, offering easy access to boat rides and cultural activities.</li>
                                </ul>
                            </p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Quote Button -->
        <div class="quote-section">
            <span class="quote-text">Ready to escape to Lake Victoria?</span><br>
            <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
            </div>
            </div>
        </div>
          </div>
          
            <!-- Best Time to Visit Section -->
            <div id="best-time" class="destination-content fade-in-right">
                  <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                                  
                <ul>
                  <p>The best time to visit Lake Victoria is during the <strong>dry season (June to October)</strong>, when the weather is clear, and the lake’s waters are calm. The <strong>green season (November to May)</strong> offers lush landscapes but comes with occasional rain.</p>
                  </li>          
                      <li><span><i class="fas fa-sun"></i></span>
                      <strong>June – October:</strong>
                        <p>The dry season is perfect for boat rides, birdwatching, and cultural visits.</p>
                    </li>
                              
                  <li><span><i class="fas fa-paw"></i></span>
                      <strong>November – May:</strong>
                    <p>The green season is ideal for photography and enjoying the lush scenery.</p>
                  </li>
        
                  <li> If your interested in exploring Lake Victoria, please <br>
                    <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                  </ul>
            </div>

          </div>
        </div>
    </section>

		<!-- Footer------------------------------------------------- -->
    
@endsection
