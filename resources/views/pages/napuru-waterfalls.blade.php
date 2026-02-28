@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/napuru-waterfalls-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Tanzania-Day-Tour') }}">Day Trips <i class="fa fa-chevron-right"></i></a></span> <span>Kilima Moto Hiking <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Napuru Waterfalls </h1>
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
                            <h3><a href="{{ url('/pages/napuru-waterfalls') }}">Napuru Waterfalls | Nature's Hidden Gem</a></h3>
                            <h5>Arusha, Tanzania</h5>
                            <ul>
                                <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $50 to $150</strong></li>
                                <li><span><i class="fas fa-hiking"></i></span><strong>Half-Day Adventure</strong></li>
                                <li><span><i class="fas fa-hotel"></i></span><strong>Nearby Lodges Available</strong></li>
                                <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : YEAR-ROUND</strong></li>
                                <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a></span></li>
                            </ul>
                        </div>
                        <div class="image-container">
                            <img
                                src="{{ asset('./images/Destinations/napuru-waterfalls-desc.jpeg') }}"
                                alt="Napuru Waterfalls, Nature's Hidden Gem in Arusha, Tanzania"
                            />
                        </div>
                    </div>

                    <!-- Overview Section -->
                    <div id="overview" class="destination-content fade-in-right">
                        <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                        <div class="text">
                            <p class="location"><span class="fa fa-map-marker-alt"></span> Arusha, Tanzania</p>
                            <p>Experience the breathtaking beauty of <strong>Napuru Waterfalls</strong>, a secluded paradise nestled on the slopes of Mount Meru. This half-day adventure is perfect for those who love nature, offering a mix of scenic hiking, cultural encounters, and refreshing dips in natural pools.</p>
                            <p>The journey to the falls takes you through picturesque landscapes, including coffee and banana plantations, rolling green hills, and charming local villages. The trek is moderately challenging, making it suitable for both beginners and experienced hikers.</p>
                            <p>Upon arrival, be greeted by the mesmerizing sight of water cascading down rugged cliffs into crystal-clear pools. Take a refreshing swim, relax on the rocks, or simply soak in the serene atmosphere while listening to the soothing sound of rushing water.</p>
                            <p>For us, your safety and comfort are our priority. With expert guides, well-maintained trails, and authentic cultural experiences, we ensure your visit to Napuru Waterfalls is unforgettable. Whether you’re a nature enthusiast, a photographer, or simply seeking a peaceful escape, Napuru Waterfalls has something for everyone.</p>
                            <div class="image-container">
                                <img
                                    src="{{ asset('./images/Destinations/napuru-waterfalls-ov.jpg') }}"
                                    alt="Crystal-clear pools at Napuru Waterfalls, Tanzania"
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
                                                        <i class="fas fa-hiking"></i> <strong>Scenic Hiking:</strong> Embark on a guided hike through lush landscapes, including coffee and banana plantations, rolling hills, and local villages.
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        <i class="fas fa-swimmer"></i> <strong>Swimming in Natural Pools:</strong> Take a refreshing dip in the crystal-clear pools at the base of the waterfalls.
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of the waterfalls, lush surroundings, and vibrant local culture.
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        <i class="fas fa-users"></i> <strong>Cultural Encounters:</strong> Interact with local villagers, learn about their traditions, and participate in cultural activities.
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        <i class="fas fa-leaf"></i> <strong>Nature Walks:</strong> Explore the area’s flora and fauna on guided nature walks, learning about the local ecosystem.
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        <i class="fas fa-utensils"></i> <strong>Picnic Lunch:</strong> Enjoy a picnic lunch by the waterfalls, surrounded by nature and the soothing sound of rushing water.
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        <i class="fas fa-binoculars"></i> <strong>Bird Watching:</strong> Spot a variety of bird species that inhabit the area, including sunbirds and weavers.
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        <i class="fas fa-heart"></i> <strong>Relaxation:</strong> Unwind on the rocks or in the shade of the surrounding trees, soaking in the peaceful atmosphere.
                                                    </p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <!-- Quote Button -->
                                <div class="quote-section">
                                    <span class="quote-text">Ready to explore Napuru Waterfalls?</span><br>
                                    <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a>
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
                                                            <i class="fas fa-car"></i> 
                                                            <strong>Road Transfers:</strong>
                                                            The easiest way to reach Napuru Waterfalls is by road from Arusha. The journey takes approximately 1 to 1.5 hours, offering scenic views of the Tanzanian countryside.
                                                        </p>
                                                    </li>
                                                    <li>
                                                        <p>
                                                            <i class="fas fa-bus"></i>
                                                            <strong>Guided Tours:</strong>
                                                            Join a guided half-day trip from Arusha, which includes transportation, a guide, and a picnic lunch. Our professional guides will ensure a comfortable and informative trip.
                                                        </p>
                                                    </li>
                                                </ul>
                                                <!-- -----Map of Location Here----- -->
                                                <h5>Routes to Napuru Waterfalls, Tanzania</h5>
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
                                                        <strong>Nearby Lodges:</strong> 
                                                        Choose from a range of accommodations in Arusha, each offering unique experiences:
                                                        <ul>
                                                            <li><strong>Arusha Coffee Lodge:</strong> A cozy lodge located close to Napuru Waterfalls, offering easy access and a relaxing atmosphere.</li>
                                                            <li><strong>Mount Meru Hotel:</strong> A luxury hotel in Arusha, perfect for travelers looking for a more upscale stay.</li>
                                                        </ul>
                                                    </p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <!-- Quote Button -->
                                <div class="quote-section">
                                    <span class="quote-text">Ready to explore Napuru Waterfalls?</span><br>
                                    <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Best Time to Visit Section -->
                    <div id="best-time" class="destination-content fade-in-right">
                        <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                        <ul>
                            <p>The best time to visit Napuru Waterfalls is <strong>year-round</strong>, as the area offers a pleasant climate and stunning views throughout the year. However, the <strong>dry season (June to October)</strong> is particularly ideal for hiking and swimming, with clear skies and comfortable temperatures.</p>
                            <li><span><i class="fas fa-sun"></i></span>
                                <strong>June – October:</strong>
                                <p>The dry season is perfect for outdoor activities, with minimal rainfall and warm weather.</p>
                            </li>
                            <li><span><i class="fas fa-paw"></i></span>
                                <strong>November – May:</strong>
                                <p>The green season offers lush landscapes and fewer crowds, making it a peaceful time to visit.</p>
                            </li>
                            <li> If you're interested in visiting Napuru Waterfalls, please <br>
                                <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a></span></li>
                        </ul>
                    </div>
                </div>
            </div>
            </section>

		<!-- Footer------------------------------------------------- -->
		
@endsection
