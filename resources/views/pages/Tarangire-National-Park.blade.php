@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/tarangire-Np-dest-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Tarangire National Park<i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Tarangire National Park</h1>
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
                  <h3><a href="{{ url('/pages/tarangire') }}">Tarangire National Park</a></h3>
                  <h5>Elephant Safari | Land of Giants</h5>
                  <ul>
                      <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $1,200 to $5,000</strong></li>
                      <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                      <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                      <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                      <li><span><a href="{{ url('/pages/map') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                  </ul>
              </div>
              <div class="image-container">
                <img
                  src="{{ asset('./images/Destinations/tarangire-Np-dest.jpg') }}"
                  alt="Tarangire Elephant Safari"/>
              </div>
          </div>

            <!-- Overview Section -->
          <div id="overview" class="destination-content fade-in-right">
                  <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                  <div class="text">
                    <p class="location"><span class="fa fa-map-marker-alt"></span> Northern Tanzania, East Africa </p>
                    <p>Explore the untamed beauty of <strong>Tarangire National Park</strong>, a hidden gem in northern Tanzania. Spanning over 2,850 square kilometers, this park is renowned for its vast elephant herds, picturesque landscapes, and iconic baobab trees that dot the horizon. Tarangire offers an intimate, off-the-beaten-path safari experience, perfect for wildlife enthusiasts and photographers alike.</p>
                      
                    <p>Beyond its famous elephants, Tarangire is home to an abundance of wildlife, including lions, leopards, cheetahs, and a variety of antelope species. The park’s seasonal rivers attract diverse birdlife, making it a birdwatcher’s paradise with over <strong>550 bird species</strong>. The unique blend of wildlife, stunning scenery, and tranquil atmosphere makes Tarangire one of Tanzania’s most captivating destinations.</p>
              
                    <p>For us, your safety and comfort are our priority. With expert guides, well-maintained vehicles, and premium accommodations, you’ll enjoy every moment of your adventure in Tarangire. Whether you prefer camping under the stars or relaxing in luxury lodges, our customized itineraries ensure a seamless experience that leaves you with unforgettable memories.</p>
                        
                    <div class="image-container">
                      <img
                      src="{{ asset('./images/Destinations/Tarangire-Np-dest-2.jpg') }}"
                      alt="Tarangire Baobab Trees"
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
                                            <i class="fas fa-car"></i> <strong>Game Drives:</strong> Embark on thrilling game drives to witness Tarangire’s famous elephant herds, lions, leopards, and other wildlife in their natural habitat.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-hiking"></i> <strong>Walking Safaris:</strong> Explore the park on foot with expert guides, learning about its flora, fauna, and tracking techniques.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-dove"></i> <strong>Bird Watching:</strong> With over 550 bird species, Tarangire is a paradise for birdwatchers. Spot colorful species like yellow-collared lovebirds and kori bustards.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-camera"></i> <strong>Photography Safaris:</strong> Capture stunning shots of Tarangire’s wildlife, baobab trees, and golden savannas with professional photography tips.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Visit nearby Maasai villages to learn about their traditions, customs, and way of life.
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Quote Button -->
                    <div class="quote-section">
                        <span class="quote-text">Ready to experience the wonders of Tarangire National Park?</span><br>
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
                                              <strong>Flights to Tarangire:</strong>
                                              The easiest way to reach Tarangire is by flying into <strong>Kilimanjaro International Airport (JRO)</strong> or <strong>Arusha Airport (ARK)</strong>. From there, take a domestic flight to <strong>Kuro Airstrip</strong>, located near the park entrance. A 4x4 safari Jeep will be waiting to pick you up and take you on an unforgettable adventure.
                                          </p>
                                      </li>
                                    <li>
                                          <p>
                                              <i class="fas fa-car"></i>
                                              <strong>Guided 4x4 Jeep Safari:</strong>
                                              For a scenic journey, travel to Tarangire by road from Arusha. The 2-3 hour drive offers stunning views of the Tanzanian countryside and the Great Rift Valley. Our professional guides ensure a safe and informative trip, with stops at key viewpoints along the way.
                                          </p>
                                      </li>
                                  </ul>
                                        <!-- -----Map of Location Here----- -->
                                        <h5>Routes to Tarangire National Park, Tanzania</h5>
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
                                Experience the magic of Tarangire with guided camping safaris. Sleep under the stars, surrounded by the sounds of the African wilderness.
                            </p>
                        </li>
                        <li>
                            <p>
                                <i class="fas fa-hotel"></i> 
                                <strong>Tarangire Lodges:</strong> 
                                Choose from a range of luxury lodges and tented camps, each offering unique experiences:
                            </p>
                            <ul>
                                <li><strong>Tarangire Safari Lodge:</strong> Located on a hilltop with panoramic views of the park.</li>
                                <li><strong>Oliver’s Camp:</strong> A luxury tented camp offering an intimate and immersive safari experience.</li>
                                <li><strong>Swala Camp:</strong> Situated in a remote area, perfect for wildlife enthusiasts seeking privacy.</li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Quote Button -->
        <div class="quote-section">
            <span class="quote-text">Ready to explore Tarangire National Park?</span><br>
            <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
            </div>
            </div>
        </div>
          </div>
          
            <!-- Best Time to Visit Section -->
            <div id="best-time" class="destination-content fade-in-right">
                  <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                                  
                <ul>
                  <p>The best time to visit Tarangire National Park is during the <strong>dry season (June to October)</strong>, when wildlife congregates around the Tarangire River, offering exceptional game viewing opportunities. The <strong>green season (November to May)</strong> is ideal for birdwatching and enjoying the lush landscapes.</p>
                  </li>          
                      <li><span><i class="fas fa-sun"></i></span>
                      <strong>June – October:</strong>
                        <p>The dry season is perfect for spotting large herds of elephants, lions, and other wildlife near the river.</p>
                    </li>
                              
                  <li><span><i class="fas fa-paw"></i></span>
                      <strong>November – May:</strong>
                    <p>The green season transforms the park into a birdwatcher’s paradise, with migratory birds and vibrant scenery.</p>
                  </li>
        
                  <li> If your interested in exploring Tarangire, please <br>
                    <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                  </ul>
            </div>

          </div>
        </div>
    </section>


		<!-- Footer------------------------------------------------- -->
		
@endsection
