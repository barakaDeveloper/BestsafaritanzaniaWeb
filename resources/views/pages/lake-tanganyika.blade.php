@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/Lake-Tanganyika-dest2-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Lake Tanganyika <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Lake Tanganyika</h1>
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
                        <h3><a href="{{ url('/pages/lake-tanganyika-adventure') }}">Lake Tanganyika | Africa’s Great Lake Adventure</a></h3>
                        <h5>Kigoma (Start & End)</h5>
                        <ul>
                            <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $1,000 to $4,500</strong></li>
                            <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                            <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                            <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                            <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                        </ul>
                    </div>
                    <div class="image-container">
                        <img
                            src="{{ asset('./images/Destinations/Lake-Tanganyika-dest-desc.jpg') }}"
                            alt="Lake Tanganyika, Africa’s Great Lake Adventure"
                        />
                    </div>
                </div>

                <!-- Overview Section -->
                <div id="overview" class="destination-content fade-in-right">
                    <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                    <div class="text">
                        <p class="location"><span class="fa fa-map-marker-alt"></span> Kigoma (Start & End)</p>
                        <p>Embark on an unforgettable adventure to <strong>Lake Tanganyika</strong>, the world’s <strong>longest freshwater lake</strong>, stretching over 673 kilometers (418 miles) across the East African Rift Valley. Surrounded by dramatic landscapes, including rugged mountains and lush forests, Lake Tanganyika is teeming with diverse wildlife and unique ecosystems, making it a paradise for adventure seekers and nature lovers alike.</p>
                        <p>Enjoy activities such as <strong>snorkeling</strong>, <strong>fishing</strong>, and <strong>kayaking</strong>, or simply relax on the pristine shores of this stunning lake. The lake is home to unique species of fish, including the famous <strong>cichlids</strong>, and provides a breathtaking backdrop to any <strong>safari adventure</strong>. Whether you want to dive into its crystal-clear waters or explore its hidden coves, Lake Tanganyika offers an adventure like no other.</p>
                        <p>For us, your safety and comfort are our priority. With expert guides, well-maintained facilities, and premium accommodations, we ensure your <strong>Lake Tanganyika</strong> experience is unforgettable. Whether you’re a nature enthusiast, an adventure seeker, or simply looking to unwind, Lake Tanganyika has something for everyone. Its <strong>rich biodiversity</strong> and peaceful environment make it an ideal destination for relaxation and exploration.</p>
                        <div class="image-container">
                            <img
                                src="{{ asset('./images/Destinations/Lake-Tanganyika-dest2.jpg') }}"
                                alt="Pristine shores of Lake Tanganyika, Tanzania"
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
                                                    <i class="fas fa-swimmer"></i> <strong>Snorkeling and Diving:</strong> Explore the crystal-clear waters of Lake Tanganyika, home to unique species of fish like cichlids. The lake’s underwater world is a paradise for snorkelers and divers.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-fish"></i> <strong>Fishing:</strong> Try your hand at fishing in the lake, a popular activity among locals and visitors alike. The lake is known for its abundance of fish species.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-ship"></i> <strong>Kayaking and Boat Rides:</strong> Glide across the serene waters of Lake Tanganyika by kayak or boat, enjoying panoramic views of the surrounding landscapes.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of the lake’s scenic beauty, vibrant sunsets, and unique wildlife.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-hiking"></i> <strong>Hiking:</strong> Explore the scenic trails around the lake, offering breathtaking views of the water and surrounding landscapes.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Visit nearby villages to learn about local traditions, customs, and daily life. Participate in cultural activities and enjoy traditional dances.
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
                                <span class="quote-text">Ready to explore Lake Tanganyika?</span><br>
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
                                                        <strong>Flights to Kigoma:</strong>
                                                        The easiest way to reach Lake Tanganyika is by flying into <strong>Kigoma Airport</strong>, followed by a short drive to the lake.
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        <i class="fas fa-ship"></i>
                                                        <strong>Ferry from Mpulungu:</strong>
                                                        For a scenic journey, take a ferry from Mpulungu (Zambia) to Kigoma, offering stunning views of the lake. Our professional guides will ensure a comfortable and informative trip.
                                                    </p>
                                                </li>
                                            </ul>
                                            <!-- -----Map of Location Here----- -->
                                            <h5>Routes to Lake Tanganyika, Tanzania</h5>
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
                                                    Experience the magic of Lake Tanganyika with guided camping safaris. Sleep under the stars, surrounded by the sounds of the lake.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-hotel"></i> 
                                                    <strong>Lodges and Resorts:</strong> 
                                                    Choose from a range of accommodations, each offering unique experiences:
                                                    <ul>
                                                        <li><strong>Lake Tanganyika Resort:</strong> A luxury resort offering stunning views of the lake and easy access to water activities.</li>
                                                        <li><strong>Kigoma Hilltop Hotel:</strong> A boutique hotel located near the lake, offering a serene and immersive experience.</li>
                                                    </ul>
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Quote Button -->
                            <div class="quote-section">
                                <span class="quote-text">Ready to explore Lake Tanganyika?</span><br>
                                <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Best Time to Visit Section -->
                <div id="best-time" class="destination-content fade-in-right">
                    <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                    <ul>
                        <p>The best time to visit Lake Tanganyika is during the <strong>dry season (June to October)</strong>, when the weather is pleasant, and outdoor activities are at their best. The <strong>green season (November to May)</strong> offers lush landscapes and is perfect for enjoying the lake’s serene beauty.</p>
                        <li><span><i class="fas fa-sun"></i></span>
                            <strong>June – October:</strong>
                            <p>The dry season is ideal for water activities, wildlife spotting, and hiking, with clear skies and comfortable temperatures.</p>
                        </li>
                        <li><span><i class="fas fa-paw"></i></span>
                            <strong>November – May:</strong>
                            <p>The green season transforms the area into a lush paradise, perfect for nature lovers and photographers.</p>
                        </li>
                        <li> If you're interested in exploring Lake Tanganyika, please <br>
                            <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                    </ul>
                </div>
            </div>
        </div>
        </section>


		<!-- Footer------------------------------------------------- -->
		
@endsection
