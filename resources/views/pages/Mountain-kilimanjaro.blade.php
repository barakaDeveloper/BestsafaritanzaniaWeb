@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/Mount-Kilimanjaro2.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Mount Kilimanjaro <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Mount Kilimanjaro</h1>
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
                    <h3><a href="{{ url('/pages/kilimanjaro') }}">Mount Kilimanjaro</a></h3>
                    <h5>Roof of Africa | Conquer the Summit</h5>
                    <ul>
                        <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $2,000 to $7,000</strong></li>
                        <li><span><i class="fas fa-hiking"></i></span><strong>Guided Treks Available</strong></li>
                        <li><span><i class="fas fa-hotel"></i></span><strong>Accommodation Options</strong></li>
                        <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JANUARY to MARCH, JUNE to OCTOBER</strong></li>
                        <li><span><a href="{{ url('/pages/map') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                    </ul>
                </div>
                <div class="image-container">
                  <img
                    src="{{ asset('./images/Destinations/Mount-Kilimanjaro2.jpg') }}"
                    alt="Mount Kilimanjaro Summit"/>
                </div>
            </div>

              <!-- Overview Section -->
            <div id="overview" class="destination-content fade-in-right">
                    <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                    <div class="text">
                      <p class="location"><span class="fa fa-map-marker-alt"></span> Moshi, Kilimanjaro (Starts and Ends) </p>
                      <p>Embark on the adventure of a lifetime by conquering the world’s tallest free-standing mountain—<strong>Mount Kilimanjaro</strong>. Standing at a majestic 5,895 meters, Kilimanjaro offers climbers the chance to scale the <strong>"Roof of Africa"</strong> and witness breathtaking views across Tanzania's vast landscapes.</p>
                        
                      <p>With various trekking routes to suit different skill levels, from the scenic <strong>Marangu route</strong> to the challenging <strong>Machame path</strong>, each journey up Kilimanjaro is an unforgettable experience. Along the way, you’ll traverse through diverse ecosystems—from lush rainforests and alpine meadows to volcanic craters and snow-capped peaks—culminating in the spectacular sunrise over <strong>Uhuru Peak</strong>.</p>
                
                      <p>For us, your safety and comfort are our priority. With expert guides, well-planned itineraries, and premium equipment, we ensure a seamless and memorable climb. Whether you’re a seasoned hiker or a first-time adventurer, our customized trekking packages cater to all levels of experience, leaving you with unforgettable memories.</p>
                          
                      <div class="image-container">
                        <img
                        src="{{ asset('./images/Destinations/Mount-Kilimanjaro3.jpg') }}"
                        alt="Mount Kilimanjaro Landscape"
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
                                              <i class="fas fa-hiking"></i> <strong>Summit Uhuru Peak:</strong> Conquer the highest point in Africa and witness a breathtaking sunrise over the clouds.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-tree"></i> <strong>Explore Diverse Ecosystems:</strong> Trek through lush rainforests, alpine meadows, and volcanic landscapes.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning views of Kilimanjaro’s glaciers, wildlife, and panoramic landscapes.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Explore the vibrant culture of the Chagga people in nearby villages.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-campground"></i> <strong>Camping Adventures:</strong> Experience nights under the stars in high-altitude campsites.
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to conquer Mount Kilimanjaro?</span><br>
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
                                                <strong>Flights to Kilimanjaro:</strong>
                                                The easiest way to reach Mount Kilimanjaro is by flying into <strong>Kilimanjaro International Airport (JRO)</strong>, located just 45 minutes from Moshi town. From there, our team will arrange a transfer to your hotel or the starting point of your trek.
                                            </p>
                                        </li>
                                      <li>
                                            <p>
                                                <i class="fas fa-car"></i>
                                                <strong>Road Transfers:</strong>
                                                If you’re traveling from Arusha or Nairobi, you can take a scenic drive to Moshi. The journey from Arusha takes about 2 hours, while the drive from Nairobi takes approximately 6-7 hours.
                                            </p>
                                        </li>
                                    </ul>
                                          <!-- -----Map of Location Here----- -->
                                          <h5>Routes to Mount Kilimanjaro, Tanzania</h5>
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
                                  <strong>Moshi Town Lodges:</strong> 
                                  Stay in comfortable lodges in Moshi before and after your trek. Popular options include:
                                  <ul>
                                      <li><strong>Keys Hotel:</strong> A boutique hotel offering modern amenities and stunning views of Kilimanjaro.</li>
                                      <li><strong>Parkview Inn:</strong> A budget-friendly option with cozy rooms and a central location.</li>
                                  </ul>
                              </p>
                          </li>
                          <li>
                              <p>
                                  <i class="fas fa-campground"></i> 
                                  <strong>Mountain Campsites:</strong> 
                                  During your trek, stay in well-equipped campsites along the route, such as:
                                  <ul>
                                      <li><strong>Machame Camp:</strong> Nestled in the rainforest, offering a serene atmosphere.</li>
                                      <li><strong>Barranco Camp:</strong> Located at 3,900 meters, with breathtaking views of the Barranco Wall.</li>
                                  </ul>
                              </p>
                          </li>
                      </ul>
                  </div>
              </div>
          </div>
          <!-- Quote Button -->
          <div class="quote-section">
              <span class="quote-text">Ready to climb Mount Kilimanjaro?</span><br>
              <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
              </div>
              </div>
          </div>
            </div>
            
              <!-- Best Time to Visit Section -->
              <div id="best-time" class="destination-content fade-in-right">
                    <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                                    
                  <ul>
                    <p>The best time to climb Mount Kilimanjaro is during the <strong>dry seasons (January to March and June to October)</strong>, when the weather is clear, and the trails are in optimal condition. The <strong>green season (April to May and November to December)</strong> offers fewer crowds but comes with higher chances of rain.</p>
                    </li>          
                        <li><span><i class="fas fa-sun"></i></span>
                        <strong>January – March:</strong>
                          <p>The first dry season offers clear skies and excellent trekking conditions.</p>
                      </li>
                                
                    <li><span><i class="fas fa-paw"></i></span>
                        <strong>June – October:</strong>
                      <p>The second dry season is ideal for climbing, with cooler temperatures and minimal rainfall.</p>
                    </li>
                                  
                    <li><span><i class="fas fa-cloud-sun-rain"></i></span>
                        <strong>April – May, November – December:</strong>
                        <p>The green season is less crowded but comes with wetter conditions, making it suitable for experienced climbers.</p>
                    </li>
          
                    <li> If your interested in climbing Kilimanjaro, please <br>
                      <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                    </ul>
              </div>

            </div>
          </div>
      </section>

    <!-- Footer------------------------------------------------- -->
      
@endsection
