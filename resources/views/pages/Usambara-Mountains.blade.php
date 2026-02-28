@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/usambala-dest-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Usambara Mountain <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Usambara Mountain</h1>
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
                  <h3><a href="{{ url('/pages/usambara-mountains') }}">Usambara Mountains</a></h3>
                  <h5>Hiking & Scenic Views | A Tranquil Escape</h5>
                  <ul>
                      <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $1,000 to $4,000</strong></li>
                      <li><span><i class="fas fa-hiking"></i></span><strong>Guided Hikes Available</strong></li>
                      <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                      <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                      <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                  </ul>
              </div>
              <div class="image-container">
                <img
                  src="{{ asset('./images/Destinations/usambara-dest-ov.jpg') }}"
                  alt="Usambara Mountains Scenic Views"/>
              </div>
          </div>

            <!-- Overview Section -->
          <div id="overview" class="destination-content fade-in-right">
                  <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                  <div class="text">
                    <p class="location"><span class="fa fa-map-marker-alt"></span> Lushoto (Starts), Usambara Mountains (End) </p>
                    <p>Immerse yourself in the cool, misty air of the <strong>Usambara Mountains</strong>, one of Tanzania's most scenic and biologically diverse regions. Located in northeastern Tanzania, the Usambara Mountains offer stunning views, rich rainforests, and a peaceful retreat away from the bustling safari circuits.</p>
                      
                    <p>The mountains are perfect for hiking enthusiasts and nature lovers, with trails that take you through ancient forests, tea plantations, and rural villages. The cool climate and breathtaking views over the surrounding valleys make the Usambara Mountains a must-visit for anyone seeking adventure and tranquility in Tanzania.</p>
              
                    <p>For us, your safety and comfort are our priority. With expert guides, well-planned itineraries, and premium accommodations, we ensure your Usambara Mountains experience is unforgettable. Whether you’re a seasoned hiker or a first-time adventurer, our customized trekking packages cater to all levels of experience, leaving you with unforgettable memories.</p>
                        
                    <div class="image-container">
                      <img
                      src="{{ asset('./images/Destinations/usambara-dest-desc.jpg') }}"
                      alt="Usambara animals in Rainforest"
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
                                            <i class="fas fa-hiking"></i> <strong>Hiking Trails:</strong> Explore the numerous hiking trails that wind through the Usambara Mountains. Popular routes include the Irente Viewpoint, Lukozi Village, and the Magamba Rainforest.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-tree"></i> <strong>Explore the Rainforest:</strong> Discover the rich biodiversity of the Usambara rainforest, home to a variety of plant and animal species. Guided walks offer insights into the unique flora and fauna.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of the Usambara Mountains’ landscapes, forests, and rural villages. The dramatic scenery provides endless opportunities for photography.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Visit local villages and learn about the traditions and daily life of the Shambaa people. Participate in cultural activities and enjoy traditional dances.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-leaf"></i> <strong>Tea Plantation Tours:</strong> Explore the lush tea plantations that dot the Usambara Mountains. Learn about the tea-making process and enjoy a fresh cup of locally grown tea.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-binoculars"></i> <strong>Bird Watching:</strong> With over 300 bird species, the Usambara Mountains are a birdwatcher’s paradise. Spot species like the Usambara eagle-owl, African violet, and green-headed oriole.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-water"></i> <strong>Visit Waterfalls:</strong> Take a guided hike to the stunning waterfalls in the Usambara Mountains, such as the Ndelemai Waterfall. Enjoy a refreshing swim in the cool waters.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-campground"></i> <strong>Camping Adventures:</strong> Spend a night under the stars in one of the Usambara Mountains’ campsites. Enjoy the sounds of the wilderness and wake up to stunning views.
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Quote Button -->
                    <div class="quote-section">
                        <span class="quote-text">Ready to explore the Usambara Mountains?</span><br>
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
                                              The Usambara Mountains are accessible by road from Lushoto, a 4-5 hour drive through scenic landscapes. Our professional guides will ensure a comfortable and informative journey.
                                          </p>
                                      </li>
                                    <li>
                                          <p>
                                              <i class="fas fa-plane"></i>
                                              <strong>Flights to Lushoto:</strong>
                                              For a quicker option, take a domestic flight from Dar es Salaam to Lushoto Airstrip. From there, a short transfer will take you to the mountains.
                                          </p>
                                      </li>
                                  </ul>
                                        <!-- -----Map of Location Here----- -->
                                        <h5>Routes to Usambara Mountains, Tanzania</h5>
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
                                Experience the magic of the Usambara Mountains with guided camping safaris. Sleep under the stars, surrounded by the sounds of the African wilderness.
                            </p>
                        </li>
                        <li>
                            <p>
                                <i class="fas fa-hotel"></i> 
                                <strong>Usambara Lodges:</strong> 
                                Choose from a range of lodges and guesthouses, each offering unique experiences:
                                <ul>
                                    <li><strong>Mambo Viewpoint Lodge:</strong> A luxury lodge offering stunning views of the Usambara Mountains and easy access to hiking trails.</li>
                                    <li><strong>Muller’s Mountain Lodge:</strong> A boutique lodge located in the heart of the mountains, offering a serene and immersive experience.</li>
                                </ul>
                            </p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Quote Button -->
        <div class="quote-section">
            <span class="quote-text">Ready to explore the Usambara Mountains?</span><br>
            <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
            </div>
            </div>
        </div>
          </div>
          
            <!-- Best Time to Visit Section -->
            <div id="best-time" class="destination-content fade-in-right">
                  <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                                  
                <ul>
                  <p>The best time to visit the Usambara Mountains is during the <strong>dry season (June to October)</strong>, when the weather is clear, and the trails are in optimal condition. The <strong>green season (November to May)</strong> offers lush landscapes but comes with occasional rain.</p>
                  </li>          
                      <li><span><i class="fas fa-sun"></i></span>
                      <strong>June – October:</strong>
                        <p>The dry season is perfect for hiking, with clear skies and excellent trekking conditions.</p>
                    </li>
                              
                  <li><span><i class="fas fa-paw"></i></span>
                      <strong>November – May:</strong>
                    <p>The green season is ideal for photography and enjoying the lush scenery.</p>
                  </li>
        
                  <li> If your interested in exploring the Usambara Mountains, please <br>
                    <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                  </ul>
            </div>

          </div>
        </div>
    </section>

		<!-- Footer------------------------------------------------- -->
		
@endsection
