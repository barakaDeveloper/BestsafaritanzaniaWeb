@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/pemba-hero-bg.jpeg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Pemba Island <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Pemba Island</h1>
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
                      <h3><a href="{{ url('/pages/pemba-island') }}">Pemba Island</a></h3>
                      <h5>Tropical Paradise | Serene Beaches & Marine Adventures</h5>
                      <ul>
                          <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $1,500 to $6,000</strong></li>
                          <li><span><i class="fas fa-umbrella-beach"></i></span><strong>Beach Resorts Available</strong></li>
                          <li><span><i class="fas fa-hotel"></i></span><strong>Luxury Villas Available</strong></li>
                          <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                          <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                      </ul>
                  </div>
                  <div class="image-container">
                    <img
                      src="{{ asset('./images/Destinations/pemba-island-dest.jpg') }}"
                      alt="Pemba Island Tropical Paradise"/>
                  </div>
              </div>

                <!-- Overview Section -->
              <div id="overview" class="destination-content fade-in-right">
                      <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                      <div class="text">
                        <p class="location"><span class="fa fa-map-marker-alt"></span> Zanzibar Archipelago, Tanzania </p>
                        <p>Discover the enchanting beauty of <strong>Pemba Island</strong>, a hidden gem in the Zanzibar Archipelago. Known for its lush greenery, vibrant coral reefs, and serene beaches, Pemba is perfect for those seeking a peaceful escape. The island's rich history and local culture offer a unique experience, making it an ideal destination for both relaxation and adventure.</p>
                          
                        <p>Famous for its incredible diving and snorkeling spots, Pemba boasts some of the best marine life in the region. Explore colorful coral gardens and swim alongside tropical fish. On land, you can enjoy spice tours, visit traditional villages, and experience the warm hospitality of the local people.</p>
                  
                        <p>We provide <strong>tailor-made tours</strong> that let you experience the best of Pemba. Whether you prefer beach relaxation, diving adventures, or cultural exploration, our knowledgeable guides will ensure you have an unforgettable time on this tropical paradise.</p>
                            
                        <div class="image-container">
                          <img
                          src="{{ asset('./images/Destinations/pemba-city-dest.jpg') }}"
                          alt="Pemba Island Coral Reef"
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
                                                <i class="fas fa-water"></i> <strong>Diving & Snorkeling:</strong> Explore Pemba’s vibrant coral reefs, home to a dazzling array of marine life. Dive sites like Misali Island and Fundu Lagoon are perfect for underwater adventures.
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                <i class="fas fa-umbrella-beach"></i> <strong>Beach Relaxation:</strong> Unwind on Pemba’s pristine beaches, such as Vumawimbi Beach and Ngezi Forest Beach. Enjoy the soft white sand and crystal-clear waters.
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                <i class="fas fa-ship"></i> <strong>Dhow Cruises:</strong> Sail on a traditional wooden dhow and enjoy a magical sunset over the Indian Ocean, complete with fresh seafood and live music.
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                <i class="fas fa-spa"></i> <strong>Spa & Wellness:</strong> Indulge in rejuvenating spa treatments at luxury beach resorts, offering massages, yoga sessions, and holistic therapies.
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                <i class="fas fa-utensils"></i> <strong>Spice Tours:</strong> Visit local spice farms to learn about Pemba’s rich spice trade history. Taste fresh cloves, cinnamon, vanilla, and nutmeg.
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Explore traditional villages and learn about the island’s history, culture, and daily life. Participate in cooking classes and traditional dance performances.
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                <i class="fas fa-fish"></i> <strong>Deep-Sea Fishing:</strong> Embark on a deep-sea fishing adventure and try your luck at catching marlin, tuna, and barracuda.
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                <i class="fas fa-camera"></i> <strong>Photography Tours:</strong> Capture the beauty of Pemba’s landscapes, beaches, and vibrant culture with guided photography tours.
                                            </p>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- Quote Button -->
                        <div class="quote-section">
                            <span class="quote-text">Ready to experience the magic of Pemba Island?</span><br>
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
                                                  <strong>Flights to Pemba:</strong>
                                                  The easiest way to reach Pemba Island is by flying into <strong>Pemba Airport (PMA)</strong>. Direct flights are available from Zanzibar and Dar es Salaam.
                                              </p>
                                          </li>
                                        <li>
                                              <p>
                                                  <i class="fas fa-ship"></i>
                                                  <strong>Ferry from Zanzibar:</strong>
                                                  Take a scenic ferry ride from Zanzibar to Pemba. The journey takes about 2 hours and offers stunning views of the Indian Ocean.
                                              </p>
                                          </li>
                                      </ul>
                                            <!-- -----Map of Location Here----- -->
                                            <h5>Routes to Pemba Island, Tanzania</h5>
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
                                        <li><strong>Fundu Lagoon:</strong> A luxury resort with private villas and a serene atmosphere.</li>
                                        <li><strong>Manta Resort:</strong> A boutique resort located on the pristine beaches of Pemba.</li>
                                    </ul>
                                </p>
                            </li>
                            <li>
                                <p>
                                    <i class="fas fa-home"></i> 
                                    <strong>Private Villas:</strong> 
                                    Enjoy privacy and exclusivity in a private villa. Options include:
                                    <ul>
                                        <li><strong>Pemba Paradise Beach Resort:</strong> A collection of private villas with infinity pools and ocean views.</li>
                                        <li><strong>Emerald Bay Resort:</strong> A luxury resort offering spacious villas and direct beach access.</li>
                                    </ul>
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Quote Button -->
            <div class="quote-section">
                <span class="quote-text">Ready to escape to Pemba Island?</span><br>
                <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                </div>
                </div>
            </div>
              </div>
              
                <!-- Best Time to Visit Section -->
                <div id="best-time" class="destination-content fade-in-right">
                      <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                                      
                    <ul>
                      <p>The best time to visit Pemba Island is during the <strong>dry seasons (June to October and December to February)</strong>, when the weather is sunny and perfect for beach activities. The <strong>green season (March to May)</strong> offers lush landscapes but comes with occasional rain.</p>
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
            
                      <li> If your interested in exploring Pemba Island, please <br>
                        <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                      </ul>
                </div>

              </div>
            </div>
        </section>

          <!-- ------footer--------------------------------------- -->
          
@endsection
