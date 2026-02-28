@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/lake-victoria2.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-2 text-center">
         <p class="breadcrumbs"><span class="pl-4"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Zanzibar<i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread p-4">Enjoy Holiday In Zanzibar</h1>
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
                  <h3><a href="{{ url('/pages/zanzibar') }}">Zanzibar Island</a></h3>
                  <h5>Tropical Island Escape | Beach & Cultural Paradise</h5>
                  <ul>
                      <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $1,500 to $6,500</strong></li>
                      <li><span><i class="fas fa-umbrella-beach"></i></span><strong>Beach Resorts Available</strong></li>
                      <li><span><i class="fas fa-hotel"></i></span><strong>Luxury Villas Available</strong></li>
                      <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER, DECEMBER to FEBRUARY</strong></li>
                      <li><span><a href="{{ url('/pages/map') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                  </ul>
              </div>
              <div class="image-container">
                <img
                  src="{{ asset('./images/Destinations/Zanzibar-Beach-dest.jpg') }}"
                  alt="Zanzibar Beach Escape"/>
              </div>
          </div>

            <!-- Overview Section -->
          <div id="overview" class="destination-content fade-in-right">
                  <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                  <div class="text">
                    <p class="location"><span class="fa fa-map-marker-alt"></span> Stone Town (Starts), Zanzibar Beaches (End) </p>
                    <p>Discover the enchanting beauty of <strong>Zanzibar</strong>, a tropical paradise located off the coast of Tanzania. Known for its white-sand beaches, crystal-clear turquoise waters, and vibrant coral reefs, Zanzibar is the perfect destination for relaxation and adventure alike.</p>
                      
                    <p>Explore the rich cultural heritage of historic <strong>Stone Town</strong>, a UNESCO World Heritage Site, with its winding alleys, bustling markets, and stunning architecture. Beyond the town, unwind on pristine beaches like <strong>Nungwi</strong> and <strong>Paje</strong>, or dive into the Indian Ocean to experience some of the best snorkeling and scuba diving spots in the world. From spice tours to sunset dhow cruises, Zanzibar offers a blend of excitement and tranquility.</p>
              
                    <p>For us, your comfort and satisfaction are our priority. With expert guides, luxurious accommodations, and tailored itineraries, we ensure your Zanzibar escape is nothing short of extraordinary. Whether you’re seeking a romantic getaway, a family vacation, or an adventurous retreat, Zanzibar has something for everyone.</p>
                        
                    <div class="image-container">
                      <img
                      src="{{ asset('./images/Destinations/stone-town-dest.jpg') }}"
                      alt="Zanzibar Stone Town"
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
                                            <i class="fas fa-umbrella-beach"></i> <strong>Relax on Pristine Beaches:</strong> Unwind on Zanzibar’s world-famous beaches, such as Nungwi, Kendwa, and Paje. Enjoy the soft white sand, turquoise waters, and stunning sunsets.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-water"></i> <strong>Snorkeling & Scuba Diving:</strong> Explore the vibrant coral reefs of Mnemba Atoll and the underwater wonders of the Indian Ocean. Spot tropical fish, sea turtles, and dolphins.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-ship"></i> <strong>Sunset Dhow Cruises:</strong> Sail on a traditional wooden dhow and enjoy a magical sunset over the ocean, complete with fresh seafood and live music.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-spa"></i> <strong>Spa & Wellness:</strong> Indulge in rejuvenating spa treatments at luxury beach resorts, offering massages, yoga sessions, and holistic therapies.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-utensils"></i> <strong>Spice Tours:</strong> Visit local spice farms to learn about Zanzibar’s rich spice trade history. Taste fresh cloves, cinnamon, vanilla, and nutmeg.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-monument"></i> <strong>Explore Stone Town:</strong> Wander through the narrow streets of Stone Town, a UNESCO World Heritage Site. Visit the House of Wonders, the Old Fort, and the bustling Darajani Market.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-fish"></i> <strong>Deep-Sea Fishing:</strong> Embark on a deep-sea fishing adventure and try your luck at catching marlin, tuna, and barracuda.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-camera"></i> <strong>Photography Tours:</strong> Capture the beauty of Zanzibar’s landscapes, architecture, and vibrant culture with guided photography tours.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <i class="fas fa-users"></i> <strong>Cultural Experiences:</strong> Visit local villages to learn about Swahili culture, traditions, and daily life. Participate in cooking classes and traditional dance performances.
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Quote Button -->
                    <div class="quote-section">
                        <span class="quote-text">Ready to experience the magic of Zanzibar?</span><br>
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
                                              <strong>Flights to Zanzibar:</strong>
                                              The easiest way to reach Zanzibar is by flying into <strong>Abeid Amani Karume International Airport (ZNZ)</strong>, located just 5 km from Stone Town. Direct flights are available from major cities like Dar es Salaam, Nairobi, and Addis Ababa.
                                          </p>
                                      </li>
                                    <li>
                                          <p>
                                              <i class="fas fa-ship"></i>
                                              <strong>Ferry from Dar es Salaam:</strong>
                                              Take a scenic ferry ride from Dar es Salaam to Zanzibar. The journey takes about 2 hours and offers stunning views of the Indian Ocean.
                                          </p>
                                      </li>
                                  </ul>
                                        <!-- -----Map of Location Here----- -->
                                        <h5>Routes to Zanzibar, Tanzania</h5>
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
                                Stay in luxurious beachfront resorts offering stunning ocean views and world-class amenities. Popular options include:
                                <ul>
                                    <li><strong>Baraza Resort & Spa:</strong> A luxury resort with private villas and a serene atmosphere.</li>
                                    <li><strong>Nungwi Dreams by Mantis:</strong> A boutique resort located on the pristine Nungwi Beach.</li>
                                </ul>
                            </p>
                        </li>
                        <li>
                            <p>
                                <i class="fas fa-home"></i> 
                                <strong>Private Villas:</strong> 
                                Enjoy privacy and exclusivity in a private villa. Options include:
                                <ul>
                                    <li><strong>Zanzi Resort:</strong> A collection of private villas with infinity pools and ocean views.</li>
                                    <li><strong>Melia Zanzibar:</strong> A luxury resort offering spacious villas and direct beach access.</li>
                                </ul>
                            </p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Quote Button -->
        <div class="quote-section">
            <span class="quote-text">Ready to escape to Zanzibar?</span><br>
            <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
            </div>
            </div>
        </div>
          </div>
          
            <!-- Best Time to Visit Section -->
            <div id="best-time" class="destination-content fade-in-right">
                  <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                                  
                <ul>
                  <p>The best time to visit Zanzibar is during the <strong>dry seasons (June to October and December to February)</strong>, when the weather is sunny and perfect for beach activities. The <strong>green season (March to May)</strong> offers lush landscapes but comes with occasional rain.</p>
                  </li>          
                      <li><span><i class="fas fa-sun"></i></span>
                      <strong>June – October:</strong>
                        <p>The first dry season offers clear skies, warm temperatures, and ideal conditions for snorkeling and diving.</p>
                    </li>
                              
                  <li><span><i class="fas fa-paw"></i></span>
                      <strong>December – February:</strong>
                    <p>The second dry season is perfect for beach holidays and cultural tours.</p>
                  </li>
                                
                  <li><span><i class="fas fa-cloud-sun-rain"></i></span>
                      <strong>March – May:</strong>
                      <p>The green season is less crowded and offers lush landscapes, but with occasional rain showers.</p>
                  </li>
        
                  <li> If your interested in exploring Zanzibar, please <br>
                    <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                  </ul>
            </div>

          </div>
        </div>
    </section>

		<!-- Footer------------------------------------------------- -->
		
@endsection
