@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/Lake_Nyasa__Tanzania_hero.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Lake Nyasa <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Lake Nyasa</h1>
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
                        <h3><a href="{{ url('/pages/lake-nyasa-exploration') }}">Lake Nyasa | Scenic Exploration</a></h3>
                        <h5>Southern Tanzania</h5>
                        <ul>
                            <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $700 to $3,000</strong></li>
                            <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                            <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                            <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : MAY to OCTOBER</strong></li>
                            <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                        </ul>
                    </div>
                    <div class="image-container">
                        <img
                            src="{{ asset('./images/Destinations/lake-nyasa-dest2.jpg') }}"
                            alt="Lake Nyasa Scenic Exploration in Southern Tanzania"
                        />
                    </div>
                </div>

                <!-- Overview Section -->
                <div id="overview" class="destination-content fade-in-right">
                    <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                    <div class="text">
                        <p class="location"><span class="fa fa-map-marker-alt"></span> Southern Tanzania</p>
                        <p>Escape to the tranquil shores of <strong>Lake Nyasa</strong>, also known as <strong>Lake Malawi</strong>, where crystal-clear waters meet the stunning backdrop of surrounding mountains. As one of Africa’s Great Lakes, Lake Nyasa is a hidden gem for those seeking relaxation, adventure, and cultural discovery.</p>
                        <p>Spend your days swimming in the warm, clear waters, exploring vibrant coral reefs teeming with colorful cichlid fish, or embarking on boat rides to soak in the lake’s serene beauty. Beyond the water, you'll find charming fishing villages where you can immerse yourself in the local culture and enjoy the hospitality of the Tanzanian people.</p>
                        <p>For us, your safety and comfort are our priority. With expert guides, well-maintained facilities, and premium accommodations, we ensure your Lake Nyasa experience is unforgettable. Whether you’re a nature lover, an adventure seeker, or simply looking to unwind, Lake Nyasa has something for everyone.</p>
                        <div class="image-container">
                            <img
                                src="{{ asset('./images/Destinations/lake-nyasa-beach-dest.jpg') }}"
                                alt="Tranquil shores of Lake Nyasa, Southern Tanzania"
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
                                                    <i class="fas fa-swimmer"></i> <strong>Swimming and Snorkeling:</strong> Dive into the warm, crystal-clear waters of Lake Nyasa and explore its vibrant coral reefs, home to hundreds of colorful cichlid fish.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-ship"></i> <strong>Boat Rides:</strong> Embark on a serene boat ride to soak in the lake’s breathtaking beauty and enjoy panoramic views of the surrounding mountains.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-fish"></i> <strong>Fishing:</strong> Join local fishermen and try your hand at catching fresh fish, a staple of the lake’s culture and cuisine.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of the lake’s serene waters, vibrant sunsets, and charming fishing villages.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-hiking"></i> <strong>Hiking:</strong> Explore the scenic trails around the lake, offering breathtaking views of the water and surrounding landscapes.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Immerse yourself in the local culture by visiting nearby fishing villages. Learn about traditional fishing methods, enjoy local cuisine, and interact with the friendly Tanzanian people.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-campground"></i> <strong>Camping:</strong> Spend a night under the stars near the lake’s shores, surrounded by the sounds of nature.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-binoculars"></i> <strong>Bird Watching:</strong> Spot a variety of bird species that inhabit the lake’s shores, including kingfishers, herons, and African fish eagles.
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Quote Button -->
                            <div class="quote-section">
                                <span class="quote-text">Ready to explore Lake Nyasa?</span><br>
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
                                                        <strong>Flights to Lake Nyasa:</strong>
                                                        The easiest way to reach Lake Nyasa is by flying into <strong>Mbeya Airport</strong> or <strong>Songwe Airport</strong>, followed by a scenic drive to the lake.
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        <i class="fas fa-car"></i>
                                                        <strong>Road Transfers:</strong>
                                                        For a scenic journey, travel to Lake Nyasa by road from Mbeya or Songwe, a 2-3 hour drive through picturesque landscapes. Our professional guides will ensure a comfortable and informative trip.
                                                    </p>
                                                </li>
                                            </ul>
                                            <!-- -----Map of Location Here----- -->
                                            <h5>Routes to Lake Nyasa, Southern Tanzania</h5>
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
                                                    <strong>Lakeside Camping:</strong> 
                                                    Experience the magic of Lake Nyasa with guided camping safaris. Sleep under the stars, surrounded by the sounds of the lake.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-hotel"></i> 
                                                    <strong>Lodges and Resorts:</strong> 
                                                    Choose from a range of accommodations, each offering unique experiences:
                                                    <ul>
                                                        <li><strong>Lake Nyasa Lodge:</strong> A luxury lodge offering stunning views of the lake and easy access to water activities.</li>
                                                        <li><strong>Mbeya Resort:</strong> A beachfront resort located near the lake, offering a serene and relaxing experience.</li>
                                                    </ul>
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Quote Button -->
                            <div class="quote-section">
                                <span class="quote-text">Ready to explore Lake Nyasa?</span><br>
                                <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Best Time to Visit Section -->
                <div id="best-time" class="destination-content fade-in-right">
                    <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                    <ul>
                        <p>The best time to visit Lake Nyasa is during the <strong>dry season (May to October)</strong>, when the weather is pleasant, and the lake’s waters are calm and clear. The <strong>green season (November to April)</strong> offers lush landscapes and is perfect for birdwatching and enjoying the lake’s serene beauty.</p>
                        <li><span><i class="fas fa-sun"></i></span>
                            <strong>May – October:</strong>
                            <p>The dry season is ideal for swimming, snorkeling, and boat rides, with clear skies and comfortable temperatures.</p>
                        </li>
                        <li><span><i class="fas fa-paw"></i></span>
                            <strong>November – April:</strong>
                            <p>The green season transforms the area into a lush paradise, perfect for nature lovers and photographers.</p>
                        </li>
                        <li> If you're interested in exploring Lake Nyasa, please. <br> 
                            <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                    </ul>
                </div>
            </div>
        </div>
        </section>

		<!-- Footer------------------------------------------------- -->
		
@endsection
