@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/udzungwa-mountain-dest-hero.jpeg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Udzungwa Mountain <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Udzungwa Mountain</h1>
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
                        <h3><a href="{{ url('/pages/udzungwa-mountain-hiking') }}">Udzungwa Mountain | Hiking Safari</a></h3>
                        <h5>Udzungwa National Park, Tanzania</h5>
                        <ul>
                            <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $900 to $4,000</strong></li>
                            <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                            <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                            <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                            <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                        </ul>
                    </div>
                    <div class="image-container">
                        <img
                            src="{{ asset('./images/Destinations/udzungwa-mountain-dest.jpeg') }}"
                            alt="Udzungwa Mountain Hiking Safari in Udzungwa National Park, Tanzania"
                        />
                    </div>
                </div>

                <!-- Overview Section -->
                <div id="overview" class="destination-content fade-in-right">
                    <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                    <div class="text">
                        <p class="location"><span class="fa fa-map-marker-alt"></span> Udzungwa National Park, Tanzania</p>
                        <p>If you're looking for a hiking adventure that combines breathtaking natural beauty and unique wildlife encounters, look no further than <strong>Udzungwa Mountain</strong>. Located in one of Tanzania’s most diverse national parks, this area is a lush paradise of tropical rainforests, mist-covered peaks, and cascading waterfalls.</p>
                        <p>Hiking through Udzungwa takes you off the beaten path, where you can discover endemic species like the <strong>Udzungwa red colobus monkey</strong> and the rare <strong>Iringa red colobus</strong>. The hike leads to stunning viewpoints, where you can marvel at the rolling hills and valleys below.</p>
                        <p>For us, your safety and comfort are our priority. With expert guides, well-maintained trails, and premium accommodations, we ensure your Udzungwa hiking adventure is unforgettable. Whether you’re a nature enthusiast, a wildlife lover, or simply seeking tranquility, Udzungwa Mountain has something for everyone.</p>
                        <div class="image-container">
                            <img
                                src="{{ asset('./images/Destinations/udzungwa-waterfall-dest.jpg') }}"
                                alt="Cascading waterfall in Udzungwa National Park, Tanzania"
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
                                                    <i class="fas fa-hiking"></i> <strong>Hiking Adventures:</strong> Explore the lush trails of Udzungwa Mountain, ranging from easy walks to challenging hikes. Discover hidden waterfalls, tropical rainforests, and stunning viewpoints.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-binoculars"></i> <strong>Wildlife Spotting:</strong> Spot endemic species like the Udzungwa red colobus monkey, Iringa red colobus, and a variety of bird species. The park is a haven for wildlife enthusiasts.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of the park’s landscapes, wildlife, and cascading waterfalls. Udzungwa offers endless opportunities for breathtaking photography.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-dove"></i> <strong>Bird Watching:</strong> With over 400 bird species, Udzungwa is a birdwatcher’s paradise. Spot rare species like the Udzungwa forest partridge and the African tailor bird.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-campground"></i> <strong>Camping:</strong> Spend a night under the stars in one of Udzungwa’s campsites. Enjoy the sounds of the rainforest and wake up to stunning views.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-water"></i> <strong>Waterfall Visits:</strong> Hike to the stunning Sanje Waterfalls, where you can swim in natural pools and enjoy the serene beauty of the cascading water.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Visit nearby villages to learn about local traditions, customs, and daily life. Participate in cultural activities and enjoy traditional dances.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-leaf"></i> <strong>Nature Walks:</strong> Take guided nature walks through the rainforest, learning about the unique flora and fauna of Udzungwa.
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Quote Button -->
                            <div class="quote-section">
                                <span class="quote-text">Ready to hike Udzungwa Mountain?</span><br>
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
                                                        <strong>Flights to Udzungwa:</strong>
                                                        The easiest way to reach Udzungwa National Park is by flying into <strong>Dar es Salaam</strong> or <strong>Morogoro</strong>, followed by a scenic drive to the park.
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        <i class="fas fa-car"></i>
                                                        <strong>Road Transfers:</strong>
                                                        For a scenic journey, travel to Udzungwa by road from Dar es Salaam or Morogoro, a 4-5 hour drive through picturesque landscapes. Our professional guides will ensure a comfortable and informative trip.
                                                    </p>
                                                </li>
                                            </ul>
                                            <!-- -----Map of Location Here----- -->
                                            <h5>Routes to Udzungwa National Park, Tanzania</h5>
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
                                                    <strong>Camping in the Rainforest:</strong> 
                                                    Experience the magic of Udzungwa with guided camping safaris. Sleep under the stars, surrounded by the sounds of the rainforest.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-hotel"></i> 
                                                    <strong>Lodges and Camps:</strong> 
                                                    Choose from a range of accommodations, each offering unique experiences:
                                                    <ul>
                                                        <li><strong>Udzungwa Forest Camp:</strong> A luxury camp offering stunning views of the rainforest and easy access to hiking trails.</li>
                                                        <li><strong>Sanje Falls Lodge:</strong> A boutique lodge located near the famous Sanje Waterfalls, offering a serene and immersive experience.</li>
                                                    </ul>
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Quote Button -->
                            <div class="quote-section">
                                <span class="quote-text">Ready to hike Udzungwa Mountain?</span><br>
                                <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Best Time to Visit Section -->
                <div id="best-time" class="destination-content fade-in-right">
                    <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                    <ul>
                        <p>The best time to visit Udzungwa Mountain is during the <strong>dry season (June to October)</strong>, when the trails are more accessible, and wildlife sightings are frequent. The <strong>green season (November to May)</strong> offers lush landscapes and is perfect for birdwatching and enjoying the rainforest’s beauty.</p>
                        <li><span><i class="fas fa-sun"></i></span>
                            <strong>June – October:</strong>
                            <p>The dry season is ideal for hiking, with clear skies and comfortable temperatures.</p>
                        </li>
                        <li><span><i class="fas fa-paw"></i></span>
                            <strong>November – May:</strong>
                            <p>The green season transforms the park into a lush paradise, perfect for nature lovers and photographers.</p>
                        </li>
                        <li> If you're interested in exploring Udzungwa Mountain, please <br>
                            <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                    </ul>
                </div>
            </div>
        </div>
        </section>

		<!-- Footer------------------------------------------------- -->
		
@endsection
