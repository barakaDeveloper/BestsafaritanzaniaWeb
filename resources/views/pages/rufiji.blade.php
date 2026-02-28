@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/river-rufiji-dest-hero.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Rufiji River<i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Rufiji River</h1>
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
                        <h3><a href="{{ url('/pages/river-rufiji-selous') }}">River Rufiji | Boat Safari</a></h3>
                        <h5>Selous Game Reserve, Tanzania</h5>
                        <ul>
                            <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $1,200 to $5,000</strong></li>
                            <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                            <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                            <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                            <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                        </ul>
                    </div>
                    <div class="image-container">
                        <img
                            src="{{ asset('./images/Destinations/river-rufiji-dest-ov.jpg') }}"
                            alt="River Rufiji Boat Safari in Selous Game Reserve"
                        />
                    </div>
                </div>

                <!-- Overview Section -->
                <div id="overview" class="destination-content fade-in-right">
                    <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                    <div class="text">
                        <p class="location"><span class="fa fa-map-marker-alt"></span> Selous Game Reserve, Tanzania</p>
                        <p>Embark on an unforgettable boat safari along the <strong>Rufiji River</strong>, the largest river in Tanzania. Flowing through the Selous Game Reserve, this river is a haven for wildlife and a paradise for birdwatchers.</p>
                        <p>As you cruise down the river, you’ll witness hippos, crocodiles, and a variety of bird species up close. The lush riverbanks also attract elephants, lions, and giraffes, making it an extraordinary wildlife experience.</p>
                        <p>For us, your safety and comfort are our priority. With expert guides, well-maintained boats, and premium accommodations, we ensure your Rufiji River experience is unforgettable. Whether you’re a wildlife enthusiast, a photographer, or simply seeking tranquility, the Rufiji River has something for everyone.</p>
                        <div class="image-container">
                            <img
                                src="{{ asset('./images/Destinations/rufiji-hippos-dest-desc.jpg') }}"
                                alt="Hippos in Rufiji River, Selous Game Reserve"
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
                                                    <i class="fas fa-ship"></i> <strong>Boat Safaris:</strong> Cruise along the Rufiji River to spot hippos, crocodiles, and a variety of bird species. The river’s calm waters provide a unique perspective for wildlife viewing.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-hiking"></i> <strong>Walking Safaris:</strong> Explore the riverbanks on foot with expert guides, learning about the flora, fauna, and tracking techniques. Walking safaris offer a closer connection to nature.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-dove"></i> <strong>Bird Watching:</strong> With over 400 bird species, the Rufiji River is a birdwatcher’s paradise. Spot species like the African fish eagle, kingfishers, and herons.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-camera"></i> <strong>Photography Safaris:</strong> Capture stunning shots of the river’s landscapes, wildlife, and birdlife. The scenic beauty of the Rufiji River provides endless opportunities for photography.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-campground"></i> <strong>Camping Adventures:</strong> Spend a night under the stars near the riverbanks. Enjoy the sounds of the wilderness and wake up to stunning views of the Rufiji River.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-binoculars"></i> <strong>Game Drives:</strong> Venture into the Selous Game Reserve for thrilling game drives to spot elephants, lions, giraffes, and other wildlife.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Visit nearby villages to learn about local traditions, customs, and daily life. Participate in cultural activities and enjoy traditional dances.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-water"></i> <strong>Fishing Excursions:</strong> Enjoy catch-and-release fishing in the Rufiji River, home to a variety of fish species.
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Quote Button -->
                            <div class="quote-section">
                                <span class="quote-text">Ready to explore the Rufiji River?</span><br>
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
                                                        <strong>Flights to Selous:</strong>
                                                        The easiest way to reach the Rufiji River is by flying into <strong>Selous Airstrip</strong>. Direct flights are available from Dar es Salaam and Zanzibar.
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        <i class="fas fa-car"></i>
                                                        <strong>Road Transfers:</strong>
                                                        For a scenic journey, travel to Selous by road from Dar es Salaam, a 5-6 hour drive through picturesque landscapes. Our professional guides will ensure a comfortable and informative trip.
                                                    </p>
                                                </li>
                                            </ul>
                                            <!-- -----Map of Location Here----- -->
                                            <h5>Routes to Rufiji River, Selous Game Reserve, Tanzania</h5>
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
                                                    <strong>Camping Under the Stars:</strong> 
                                                    Experience the magic of the Rufiji River with guided camping safaris. Sleep under the stars, surrounded by the sounds of the African wilderness.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-hotel"></i> 
                                                    <strong>Selous Lodges:</strong> 
                                                    Choose from a range of luxury lodges and tented camps, each offering unique experiences:
                                                    <ul>
                                                        <li><strong>Rufiji River Camp:</strong> A luxury camp offering stunning views of the Rufiji River and easy access to boat safaris.</li>
                                                        <li><strong>Selous Serena Camp:</strong> A boutique camp located in the heart of the reserve, offering a serene and immersive safari experience.</li>
                                                    </ul>
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Quote Button -->
                            <div class="quote-section">
                                <span class="quote-text">Ready to explore the Rufiji River?</span><br>
                                <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Best Time to Visit Section -->
                <div id="best-time" class="destination-content fade-in-right">
                    <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                    <ul>
                        <p>The best time to visit the Rufiji River is during the <strong>dry season (June to October)</strong>, when wildlife congregates around the river, offering exceptional game viewing opportunities. The <strong>green season (November to May)</strong> is ideal for birdwatching and enjoying lush landscapes.</p>
                        <li><span><i class="fas fa-sun"></i></span>
                            <strong>June – October:</strong>
                            <p>The dry season is perfect for spotting hippos, crocodiles, and large herds of elephants along the riverbanks.</p>
                        </li>
                        <li><span><i class="fas fa-paw"></i></span>
                            <strong>November – May:</strong>
                            <p>The green season transforms the area into a birdwatcher’s paradise, with migratory birds and vibrant scenery.</p>
                        </li>
                        <li> If you're interested in exploring the Rufiji River, please <br>
                            <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                    </ul>
                </div>
            </div>
        </div>
        </section>

		<!-- Footer------------------------------------------------- -->
		
@endsection
