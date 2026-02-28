@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/mafia-island-bg.jpeg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Mafia Island <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Mafia Island</h1>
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
                    <h3><a href="{{ url('/pages/mafia-island') }}">Mafia Island</a></h3>
                    <h5>Marine Wonderland | Coral Reefs & Tropical Beaches</h5>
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
                    src="{{ asset('./images/Destinations/mafia-island-dest.jpg') }}"
                    alt="Mafia Island Marine Wonderland"/>
                </div>
            </div>

                <!-- Overview Section -->
            <div id="overview" class="destination-content fade-in-right">
                    <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                    <div class="text">
                        <p class="location"><span class="fa fa-map-marker-alt"></span> Mafia Archipelago, Tanzania </p>
                        <p>Escape to the tranquil shores of <strong>Mafia Island</strong>, a hidden paradise in the Indian Ocean. Known for its stunning coral reefs, white sandy beaches, and crystal-clear waters, Mafia Island is a perfect destination for relaxation and adventure alike.</p>
                        
                        <p>The island offers world-class diving and snorkeling experiences, allowing you to explore vibrant coral gardens and swim alongside sea turtles, manta rays, and an array of colorful fish. The unspoiled beauty of the island’s marine life makes it a dream for ocean lovers and adventurers.</p>
                
                        <p>We offer <strong>tailored tours</strong> to ensure you enjoy the best of Mafia Island. Whether you want to dive, relax on the beach, or explore the island’s rich culture, our expert guides will make sure your trip is unforgettable.</p>
                            
                        <div class="image-container">
                        <img
                        src="{{ asset('./images/Destinations/mafia-island-beach-activities.jpg') }}"
                        alt="Mafia Island Coral Reef"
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
                                                <i class="fas fa-water"></i> <strong>Diving & Snorkeling:</strong> Explore Mafia Island’s vibrant coral reefs, home to a dazzling array of marine life. Dive sites like Chole Bay and Kinasi Pass are perfect for underwater adventures.
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                <i class="fas fa-umbrella-beach"></i> <strong>Beach Relaxation:</strong> Unwind on Mafia Island’s pristine beaches, such as Utende Beach and Ras Kisimani. Enjoy the soft white sand and crystal-clear waters.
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
                                                <i class="fas fa-utensils"></i> <strong>Seafood Dining:</strong> Enjoy fresh seafood at local restaurants, where you can savor the catch of the day prepared with traditional Swahili flavors.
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
                                                <i class="fas fa-camera"></i> <strong>Photography Tours:</strong> Capture the beauty of Mafia Island’s landscapes, beaches, and vibrant marine life with guided photography tours.
                                            </p>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- Quote Button -->
                        <div class="quote-section">
                            <span class="quote-text">Ready to experience the magic of Mafia Island?</span> <br>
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
                                                <strong>Flights to Mafia Island:</strong>
                                                The easiest way to reach Mafia Island is by flying into <strong>Mafia Island Airport (MFA)</strong>. Direct flights are available from Dar es Salaam and Zanzibar.
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                <i class="fas fa-ship"></i>
                                                <strong>Ferry from Dar es Salaam:</strong>
                                                Take a scenic ferry ride from Dar es Salaam to Mafia Island. The journey takes about 4-5 hours and offers stunning views of the Indian Ocean.
                                            </p>
                                        </li>
                                    </ul>
                                            <!-- -----Map of Location Here----- -->
                                            <h5>Routes to Mafia Island, Tanzania</h5>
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
                                        <li><strong>Pole Pole Bungalow Resort:</strong> A luxury resort with private bungalows and a serene atmosphere.</li>
                                        <li><strong>Chole Mjini Lodge:</strong> A boutique lodge located on Chole Island, offering easy access to Mafia Island’s attractions.</li>
                                    </ul>
                                </p>
                            </li>
                            <li>
                                <p>
                                    <i class="fas fa-home"></i> 
                                    <strong>Private Villas:</strong> 
                                    Enjoy privacy and exclusivity in a private villa. Options include:
                                    <ul>
                                        <li><strong>Kinasi Lodge:</strong> A luxury lodge offering spacious villas and direct beach access.</li>
                                        <li><strong>Mafia Island Lodge:</strong> A comfortable lodge located near the beach, offering easy access to diving and snorkeling sites.</li>
                                    </ul>
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Quote Button -->
            <div class="quote-section">
                <span class="quote-text">Ready to escape to Mafia Island?</span><br>
                <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                </div>
                </div>
            </div>
            </div>
            
                <!-- Best Time to Visit Section -->
                <div id="best-time" class="destination-content fade-in-right">
                    <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                                    
                    <ul>
                    <p>The best time to visit Mafia Island is during the <strong>dry seasons (June to October and December to February)</strong>, when the weather is sunny and perfect for beach activities. The <strong>green season (March to May)</strong> offers lush landscapes but comes with occasional rain.</p>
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
            
                    <li> If your interested in exploring Mafia Island, please <br>
                        <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                    </ul>
                </div>

            </div>
            </div>
        </section>

		<!-- Footer------------------------------------------------- -->
		
@endsection
