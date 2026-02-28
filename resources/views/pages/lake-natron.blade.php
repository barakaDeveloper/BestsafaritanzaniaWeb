@extends('layouts.app')

@section('content')

<!-- END nav -->

      <section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/Lake-natron-dest-bg.jpg'); height: 418px;">
        <div class="overlay-per-destination"></div>
        <div class="container">
          <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate pb-5 text-center">
              <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Lake Natron <i class="fa fa-chevron-right"></i></span></p>
              <h1 class="bread">Lake Natron</h1>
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
                  <h3><a href="{{ url('/pages/lake-natron') }}">Lake Natron</a></h3>
                  <h5>Flamingos and Volcanic Views | A Unique Adventure</h5>
                  <ul>
                      <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $1,000 to $4,000</strong></li>
                      <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                      <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                      <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                      <li><span><a href="{{ url('/pages/map') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                  </ul>
              </div>
              <div class="image-container">
                <img
                  src="{{ asset('./images/Destinations/lake-natron-dest.jpeg') }}"
                  alt="Lake Natron Flamingos and Volcanic Views"/>
              </div>
          </div>

            <!-- Overview Section -->
          <div id="overview" class="destination-content fade-in-right">
                  <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                  <div class="text">
                    <p class="location"><span class="fa fa-map-marker-alt"></span> Arusha (Starts), Lake Natron (End) </p>
                    <p>Experience the unique beauty of <strong>Lake Natron</strong>, a stunning alkaline lake located at the base of the impressive <strong>Ol Doinyo Lengai volcano</strong>. Known for its striking red and orange hues, caused by salt-loving microorganisms, Lake Natron is a breathtaking sight, especially at sunrise and sunset.</p>
                      
                    <p>This remote destination is famous for its large populations of <strong>lesser flamingos</strong>, which flock to the lake to breed. Witnessing these beautiful birds against the backdrop of the vibrant lake and towering volcanoes is a photographer's dream. The area also offers a chance to explore fascinating landscapes, including soda deposits and geothermal springs.</p>
              
                    <p>From guided hikes to the nearby volcano to relaxing by the lake's edge while watching flamingos, our experienced guides will ensure you get the most out of your adventure. Whether you prefer a comfortable lodge or a camping experience under the stars, your trip to Lake Natron will be unforgettable.</p>
                        
                    <div class="image-container">
                      <img
                      src="{{ asset('./images/Destinations/lake-natron-oldonyo-dest.jpg') }}"
                      alt="Flamingos at Lake Natron"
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
                                            <i class="fas fa-binoculars"></i> <strong>Flamingo Watching:</strong> Witness thousands of lesser flamingos feeding and breeding in the alkaline waters of Lake Natron. The sight of these pink birds against the vibrant lake is truly mesmerizing.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-hiking"></i> <strong>Hike Ol Doinyo Lengai:</strong> Embark on a guided hike to the summit of Ol Doinyo Lengai, an active volcano known as the "Mountain of God." Enjoy breathtaking views of the surrounding landscapes.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-camera"></i> <strong>Photography Safaris:</strong> Capture stunning shots of Lake Natron’s unique landscapes, flamingos, and volcanic views. The lake’s vibrant colors and dramatic scenery provide endless opportunities for photography.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-water"></i> <strong>Explore Geothermal Springs:</strong> Visit the nearby geothermal springs and soda deposits, where you can soak in the warm waters and marvel at the unique geological formations.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Meet the local Maasai communities and learn about their traditions, customs, and way of life. Participate in cultural activities and enjoy traditional dances.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-campground"></i> <strong>Camping Adventures:</strong> Spend a night under the stars near Lake Natron. Enjoy the tranquility of the remote wilderness and wake up to stunning views of the lake and volcanoes.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-sun"></i> <strong>Sunrise and Sunset Views:</strong> Experience the magical colors of Lake Natron at sunrise and sunset, when the lake’s hues are most vibrant.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-mountain"></i> <strong>Visit Engare Sero Waterfalls:</strong> Take a guided hike to the Engare Sero Waterfalls, where you can swim in the cool pools and enjoy the scenic beauty of the area.
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Quote Button -->
                    <div class="quote-section">
                        <span class="quote-text">Ready to explore Lake Natron?</span><br>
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
                                              <i class="fas fa-car"></i> 
                                              <strong>Road Transfers:</strong>
                                              Lake Natron is accessible by road from Arusha, a 4-5 hour drive through scenic landscapes. Our professional guides will ensure a comfortable and informative journey.
                                          </p>
                                      </li>
                                    <li>
                                          <p>
                                              <i class="fas fa-plane"></i>
                                              <strong>Flights to Lake Natron:</strong>
                                              For a quicker option, take a domestic flight from Arusha to Lake Natron Airstrip. From there, a short transfer will take you to the lake.
                                          </p>
                                      </li>
                                  </ul>
                                        <!-- -----Map of Location Here----- -->
                                        <h5>Routes to Lake Natron, Tanzania</h5>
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
                                <i class="fas fa-campground"></i> 
                                <strong>Camping Under the Stars:</strong> 
                                Experience the magic of Lake Natron with guided camping safaris. Sleep under the stars, surrounded by the sounds of the African wilderness.
                            </p>
                        </li>
                        <li>
                            <p>
                                <i class="fas fa-hotel"></i> 
                                <strong>Lake Natron Lodges:</strong> 
                                Choose from a range of lodges and tented camps, each offering unique experiences:
                                <ul>
                                    <li><strong>Lake Natron Tented Camp:</strong> A comfortable camp offering stunning views of the lake and Ol Doinyo Lengai.</li>
                                    <li><strong>Ngare Sero Lake Natron Camp:</strong> A luxury camp located near the Engare Sero Waterfalls, offering easy access to the lake and surrounding attractions.</li>
                                </ul>
                            </p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Quote Button -->
        <div class="quote-section">
            <span class="quote-text">Ready to explore Lake Natron?</span><br>
            <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
            </div>
            </div>
        </div>
          </div>
          
            <!-- Best Time to Visit Section -->
            <div id="best-time" class="destination-content fade-in-right">
                  <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                                  
                <ul>
                  <p>The best time to visit Lake Natron is during the <strong>dry season (June to October)</strong>, when the weather is clear, and the flamingos are most active. The <strong>green season (November to May)</strong> offers lush landscapes but comes with occasional rain.</p>
                  </li>          
                      <li><span><i class="fas fa-sun"></i></span>
                      <strong>June – October:</strong>
                        <p>The dry season is perfect for flamingo watching, hiking, and photography.</p>
                    </li>
                              
                  <li><span><i class="fas fa-paw"></i></span>
                      <strong>November – May:</strong>
                    <p>The green season is ideal for birdwatching and enjoying the lush scenery.</p>
                  </li>
        
                  <li> If your interested in exploring Lake Natron, please <br>
                    <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                  </ul>
            </div>

          </div>
        </div>
    </section>

		<!-- Footer------------------------------------------------- -->
    
@endsection
