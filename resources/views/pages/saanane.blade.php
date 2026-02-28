@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/Victoria-hero-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Saanane Island <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Saanane Island</h1>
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
                        <h3><a href="{{ url('/pages/saanane-island-wildlife') }}">Saanane Island | Tanzania’s Wildlife Island</a></h3>
                        <h5>Mwanza (Start & End)</h5>
                        <ul>
                            <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $500 to $2,500</strong></li>
                            <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                            <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                            <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                            <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                        </ul>
                    </div>
                    <div class="image-container">
                        <img
                            src="{{ asset('./images/Destinations/saanane-dest-desc.jpg') }}"
                            alt="Saanane Island Wildlife in Mwanza, Tanzania"
                        />
                    </div>
                </div>

                <!-- Overview Section -->
                <div id="overview" class="destination-content fade-in-right">
                    <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                    <div class="text">
                        <p class="location"><span class="fa fa-map-marker-alt"></span> Mwanza, Tanzania</p>
                        <p>Discover the hidden gem of <strong>Saanane Island</strong>, a peaceful island in <strong>Lake Victoria</strong> that offers a unique blend of wildlife, tranquility, and adventure. Perfect for a short getaway, Saanane is Tanzania’s first national park on an island.</p>
                        <p>Here, you can spot animals like impalas, zebras, and vervet monkeys, all while enjoying breathtaking views of the lake. It’s a great destination for birdwatchers too, with many species nesting on the island.</p>
                        <p>For us, your safety and comfort are our priority. With expert guides, well-maintained facilities, and premium accommodations, we ensure your Saanane Island experience is unforgettable. Whether you’re a wildlife enthusiast, a photographer, or simply seeking tranquility, Saanane Island has something for everyone.</p>
                        <div class="image-container">
                            <img
                                src="{{ asset('./images/Destinations/saanane-wildlife.jpg') }}"
                                alt="Wildlife on Saanane Island, Tanzania"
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
                                                    <i class="fas fa-binoculars"></i> <strong>Wildlife Spotting:</strong> Spot animals like impalas, zebras, and vervet monkeys in their natural habitat. The island’s small size makes wildlife encounters frequent and exciting.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-dove"></i> <strong>Bird Watching:</strong> With over 60 bird species, Saanane Island is a birdwatcher’s paradise. Spot species like the African fish eagle, herons, and kingfishers.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of the island’s wildlife, scenic landscapes, and Lake Victoria’s serene waters.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-hiking"></i> <strong>Nature Walks:</strong> Explore the island’s trails on foot, enjoying the peaceful surroundings and spotting wildlife along the way.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-ship"></i> <strong>Boat Rides:</strong> Take a boat ride around the island to enjoy panoramic views of Lake Victoria and spot aquatic birds.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-campground"></i> <strong>Camping:</strong> Spend a night under the stars on the island, surrounded by the sounds of nature and the lake.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Visit nearby fishing villages to learn about local traditions, customs, and daily life. Participate in cultural activities and enjoy traditional dances.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-water"></i> <strong>Fishing:</strong> Try your hand at fishing in Lake Victoria, a popular activity among locals and visitors alike.
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Quote Button -->
                            <div class="quote-section">
                                <span class="quote-text">Ready to explore Saanane Island?</span><br>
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
                                                        <strong>Flights to Mwanza:</strong>
                                                        The easiest way to reach Saanane Island is by flying into <strong>Mwanza Airport</strong>, followed by a short boat transfer to the island.
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        <i class="fas fa-ship"></i>
                                                        <strong>Boat Transfers:</strong>
                                                        For a scenic journey, travel to Saanane Island by boat from Mwanza, a 15-20 minute ride across Lake Victoria. Our professional guides will ensure a comfortable and informative trip.
                                                    </p>
                                                </li>
                                            </ul>
                                            <!-- -----Map of Location Here----- -->
                                            <h5>Routes to Saanane Island, Tanzania</h5>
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
                                                    <strong>Island Camping:</strong> 
                                                    Experience the magic of Saanane Island with guided camping safaris. Sleep under the stars, surrounded by the sounds of the lake and wildlife.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-hotel"></i> 
                                                    <strong>Lodges and Resorts:</strong> 
                                                    Choose from a range of accommodations, each offering unique experiences:
                                                    <ul>
                                                        <li><strong>Mwanza Serena Hotel:</strong> A luxury hotel located near the lake, offering stunning views and easy access to Saanane Island.</li>
                                                        <li><strong>Gold Crest Hotel:</strong> A boutique hotel in Mwanza, offering a comfortable stay and proximity to the island.</li>
                                                    </ul>
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Quote Button -->
                            <div class="quote-section">
                                <span class="quote-text">Ready to explore Saanane Island?</span><br>
                                <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Best Time to Visit Section -->
                <div id="best-time" class="destination-content fade-in-right">
                    <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                    <ul>
                        <p>The best time to visit Saanane Island is during the <strong>dry season (June to October)</strong>, when the weather is pleasant, and wildlife sightings are frequent. The <strong>green season (November to May)</strong> offers lush landscapes and is perfect for birdwatching and enjoying the island’s serene beauty.</p>
                        <li><span><i class="fas fa-sun"></i></span>
                            <strong>June – October:</strong>
                            <p>The dry season is ideal for wildlife spotting and outdoor activities, with clear skies and comfortable temperatures.</p>
                        </li>
                        <li><span><i class="fas fa-paw"></i></span>
                            <strong>November – May:</strong>
                            <p>The green season transforms the island into a lush paradise, perfect for nature lovers and photographers.</p>
                        </li>
                        <li> If you're interested in exploring Saanane Island, please <br>
                            <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                    </ul>
                </div>
            </div>
        </div>
        </section>

		<!-- Footer------------------------------------------------- -->
        
@endsection
