@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/serval-wildlife-dest-2-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Tanzania-Day-Tour') }}">Day Trips <i class="fa fa-chevron-right"></i></a></span> <span>Serval Wildlife <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Serval Wildlife | Animal Interaction</h1>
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
                        <h3><a href="{{ url('/pages/serval-wildlife-tour') }}">Serval Wildlife | Animal Interaction</a></h3>
                        <h5>Moshi, Kilimanjaro</h5>
                        <ul>
                            <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $150 to $500</strong></li>
                            <li><span><i class="fas fa-paw"></i></span><strong>Animal Encounters</strong></li>
                            <li><span><i class="fas fa-hotel"></i></span><strong>Nearby Lodges Available</strong></li>
                            <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : YEAR-ROUND</strong></li>
                            <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a></span></li>
                        </ul>
                    </div>
                    <div class="image-container">
                        <img
                            src="{{ asset('./images/Destinations/serval-wildlife-desc.jpg') }}"
                            alt="Serval Wildlife Sanctuary, Animal Interaction in Tanzania"
                        />
                    </div>
                </div>

                <!-- Overview Section -->
                <div id="overview" class="destination-content fade-in-right">
                    <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                    <div class="text">
                        <p class="location"><span class="fa fa-map-marker-alt"></span> Moshi, Kilimanjaro</p>
                        <p>Connect with some of Africa’s most majestic animals at <strong>Serval Wildlife Sanctuary</strong>. This unforgettable tour provides a rare opportunity to interact safely with animals such as lions, giraffes, and zebras, offering insight into their behaviors and conservation efforts.</p>
                        <p>Capture incredible moments and enjoy close encounters with Tanzania’s unique wildlife, ideal for nature lovers and photographers alike. The sanctuary is dedicated to the rescue, rehabilitation, and conservation of wildlife, making it a meaningful and educational experience for visitors of all ages.</p>
                        <p>For us, your safety and comfort are our priority. With expert guides, well-maintained facilities, and ethical animal interactions, we ensure your visit to Serval Wildlife Sanctuary is unforgettable. Whether you’re a wildlife enthusiast, a photographer, or simply seeking a unique experience, Serval Wildlife has something for everyone.</p>
                        <div class="image-container">
                            <img
                                src="{{ asset('./images/Destinations/serval-wildlife-ov.jpg') }}"
                                alt="Lion at Serval Wildlife Sanctuary, Tanzania"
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
                                                    <i class="fas fa-paw"></i> <strong>Animal Encounters:</strong> Interact with lions, giraffes, zebras, and other wildlife in a safe and controlled environment. Learn about their behaviors and conservation efforts.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of the animals and their natural surroundings. The sanctuary offers endless opportunities for wildlife photography.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-book"></i> <strong>Educational Tours:</strong> Participate in guided tours to learn about the sanctuary’s conservation efforts and the importance of protecting Tanzania’s wildlife.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-users"></i> <strong>Family-Friendly Activities:</strong> Bring your family and enjoy a day of animal interactions, educational tours, and fun activities for all ages.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-leaf"></i> <strong>Nature Walks:</strong> Explore the sanctuary’s lush surroundings on guided nature walks, learning about the local flora and fauna.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-gift"></i> <strong>Souvenir Shopping:</strong> Purchase handmade crafts and wildlife-themed souvenirs to support the sanctuary’s conservation efforts.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-utensils"></i> <strong>Picnic Lunch:</strong> Enjoy a picnic lunch in the sanctuary’s scenic picnic area, surrounded by nature and wildlife.
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-heart"></i> <strong>Volunteer Opportunities:</strong> Participate in volunteer programs to contribute to the sanctuary’s mission of wildlife conservation.
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Quote Button -->
                            <div class="quote-section">
                                <span class="quote-text">Ready to connect with wildlife?</span><br>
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
                                                        The easiest way to reach Serval Wildlife Sanctuary is by road from Moshi or Arusha. The journey takes approximately 1 to 1.5 hours, offering scenic views of the Tanzanian countryside.
                                                    </p>
                                                </li>
                                                <li>
                                                    <p>
                                                        <i class="fas fa-bus"></i>
                                                        <strong>Guided Tours:</strong>
                                                        Join a guided day trip from Moshi or Arusha, which includes transportation, a guide, and animal interactions. Our professional guides will ensure a comfortable and informative trip.
                                                    </p>
                                                </li>
                                            </ul>
                                            <!-- -----Map of Location Here----- -->
                                            <h5>Routes to Serval Wildlife Sanctuary, Tanzania</h5>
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
                                                    Choose from a range of accommodations in Moshi or Arusha, each offering unique experiences:
                                                    <ul>
                                                        <li><strong>Moshi Wildlife Lodge:</strong> A comfortable lodge located close to the sanctuary, offering easy access and a relaxing atmosphere.</li>
                                                        <li><strong>Arusha Serena Hotel:</strong> A luxury hotel in Arusha, perfect for travelers looking for a more upscale stay.</li>
                                                    </ul>
                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fas fa-campground"></i> 
                                                    <strong>Camping:</strong> 
                                                    For a more adventurous experience, consider camping near the sanctuary. Enjoy a night under the stars, surrounded by the sounds of nature.
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Quote Button -->
                            <div class="quote-section">
                                <span class="quote-text">Ready to connect with wildlife?</span><br>
                                <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Best Time to Visit Section -->
                <div id="best-time" class="destination-content fade-in-right">
                    <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                    <ul>
                        <p>The best time to visit Serval Wildlife Sanctuary is <strong>year-round</strong>, as the sanctuary offers a consistent and enjoyable experience regardless of the season. However, the <strong>dry season (June to October)</strong> is particularly pleasant, with clear skies and comfortable temperatures.</p>
                        <li><span><i class="fas fa-sun"></i></span>
                            <strong>June – October:</strong>
                            <p>The dry season is ideal for animal interactions and outdoor activities, with minimal rainfall and warm weather.</p>
                        </li>
                        <li><span><i class="fas fa-paw"></i></span>
                            <strong>November – May:</strong>
                            <p>The green season offers lush landscapes and fewer crowds, making it a peaceful time to visit.</p>
                        </li>
                        <li> If you're interested in visiting Serval Wildlife Sanctuary, please <br>
                            <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a></span></li>
                    </ul>
                </div>
            </div>
        </div>
        </section>
		<!-- Footer------------------------------------------------- -->
		
@endsection
