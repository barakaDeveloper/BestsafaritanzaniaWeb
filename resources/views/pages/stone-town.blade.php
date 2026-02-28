@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/Stone-town-hero-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Stone Town <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Stone Town</h1>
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
                        <h3><a href="{{ url('/pages/stone-town-zanzibar') }}">Stone Town | Zanzibar’s Historical Heart</a></h3>
                        <h5>Zanzibar (Start & End)</h5>
                        <ul>
                            <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $800 to $3,500</strong></li>
                            <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                            <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                            <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                            <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                        </ul>
                    </div>
                    <div class="image-container">
                        <img
                            src="{{ asset('./images/Destinations/stone-town-dest-desc.jpg') }}"
                            alt="Stone Town, Zanzibar’s Historical Heart"
                        />
                    </div>
                </div>

                <!-- Overview Section -->
                <div id="overview" class="destination-content fade-in-right">
                    <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                    <div class="text">
                        <p class="location"><span class="fa fa-map-marker-alt"></span> Zanzibar (Start & End)</p>
                        <p>Immerse yourself in the rich culture and history of <strong>Stone Town</strong>, the heart of Zanzibar. Wander through narrow streets lined with ancient buildings, vibrant markets, and stunning architecture, reflecting centuries of Swahili, Arab, and European influences.</p>
                        <p>Explore the famous <strong>House of Wonders</strong>, visit the bustling <strong>Darajani Market</strong>, and unwind at <strong>Forodhani Gardens</strong> as the sun sets over the Indian Ocean.</p>
                        <p>For us, your safety and comfort are our priority. With expert guides, well-maintained facilities, and premium accommodations, we ensure your Stone Town experience is unforgettable. Whether you’re a history buff, a culture enthusiast, or simply seeking tranquility, Stone Town has something for everyone.</p>
                        <div class="image-container">
                            <img
                                src="{{ asset('./images/Destinations/stone-town-old-fort.jpg') }}"
                                alt="Narrow streets of Stone Town, Zanzibar"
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
                                                    <i class="fas fa-landmark"></i> <strong>Explore the House of Wonders:</strong> Visit this iconic landmark, once the tallest building in Zanzibar, and learn about its fascinating history.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-shopping-cart"></i> <strong>Shop at Darajani Market:</strong> Experience the vibrant atmosphere of this bustling market, where you can find fresh produce, spices, and local crafts.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-park"></i> <strong>Relax at Forodhani Gardens:</strong> Unwind in this beautiful seaside park, especially during the evening when it comes alive with food stalls and entertainment.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of Stone Town’s unique architecture, vibrant streets, and scenic waterfront.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-hiking"></i> <strong>Walking Tours:</strong> Take a guided walking tour through the narrow streets of Stone Town, learning about its rich history and cultural heritage.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Visit historical sites like the Old Fort, the Palace Museum, and the Anglican Cathedral to learn about Zanzibar’s diverse history.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-utensils"></i> <strong>Try Local Cuisine:</strong> Sample Zanzibar’s famous dishes, such as biryani, urojo soup, and seafood at local restaurants and street food stalls.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-ship"></i> <strong>Boat Rides:</strong> Take a boat ride to nearby islands or enjoy a sunset cruise along the Indian Ocean.
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Quote Button -->
                            <div class="quote-section">
                                <span class="quote-text">Ready to explore Stone Town?</span> <br>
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
                                                        <strong>Flights to Zanzibar:</strong>
                                                        The easiest way to reach Stone Town is by flying into <strong>Zanzibar International Airport</strong>, located just a short drive from the town center.
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        <i class="fas fa-ship"></i>
                                                        <strong>Ferry from Dar es Salaam:</strong>
                                                        For a scenic journey, take a ferry from Dar es Salaam to Zanzibar, a 2-hour ride across the Indian Ocean. Our professional guides will ensure a comfortable and informative trip.
                                                    </p>
                                                </li>
                                            </ul>
                                            <!-- -----Map of Location Here----- -->
                                            <h5>Routes to Stone Town, Zanzibar</h5>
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
                                                    <i class="fas fa-hotel"></i> 
                                                    <strong>Luxury Hotels:</strong> 
                                                    Choose from a range of premium accommodations, each offering unique experiences:
                                                    <ul>
                                                        <li><strong>Park Hyatt Zanzibar:</strong> A luxury hotel located in the heart of Stone Town, offering stunning views of the Indian Ocean.</li>
                                                        <li><strong>Zanzibar Serena Hotel:</strong> A boutique hotel with a blend of Swahili and Arabian architecture, offering a serene and immersive experience.</li>
                                                    </ul>
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-home"></i> 
                                                    <strong>Boutique Guesthouses:</strong> 
                                                    Stay in charming guesthouses that reflect the unique character of Stone Town, such as:
                                                    <ul>
                                                        <li><strong>Dhow Palace Hotel:</strong> A historic hotel offering a blend of traditional and modern comforts.</li>
                                                        <li><strong>Emerson Spice:</strong> A boutique guesthouse with rooftop views and a focus on local culture.</li>
                                                    </ul>
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Quote Button -->
                            <div class="quote-section">
                                <span class="quote-text">Ready to explore Stone Town?</span><br>
                                <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Best Time to Visit Section -->
                <div id="best-time" class="destination-content fade-in-right">
                    <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                    <ul>
                        <p>The best time to visit Stone Town is during the <strong>dry season (June to October)</strong>, when the weather is pleasant, and outdoor activities are at their best. The <strong>green season (November to May)</strong> offers lush landscapes and is perfect for enjoying the town’s cultural and historical sites.</p>
                        <li><span><i class="fas fa-sun"></i></span>
                            <strong>June – October:</strong>
                            <p>The dry season is ideal for exploring Stone Town’s streets, markets, and historical landmarks.</p>
                        </li>
                        <li><span><i class="fas fa-paw"></i></span>
                            <strong>November – May:</strong>
                            <p>The green season transforms the town into a lush paradise, perfect for cultural enthusiasts and photographers.</p>
                        </li>
                        <li> If you're interested in exploring Stone Town, please <br>
                            <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                    </ul>
                </div>
            </div>
        </div>
        </section>
        
		<!-- Footer------------------------------------------------- -->
		
@endsection
