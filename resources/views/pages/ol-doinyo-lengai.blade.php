@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/oldonyo-lengai-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Ol Doinyo Lengai <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Ol Doinyo Lengai</h1>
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
              <h3><a href="{{ url('/pages/ol-doinyo-lengai') }}">Ol Doinyo Lengai</a></h3>
              <h5>Sacred Volcano Adventure | Mountain of God</h5>
              <ul>
                  <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $1,500 to $5,000</strong></li>
                  <li><span><i class="fas fa-hiking"></i></span><strong>Guided Treks Available</strong></li>
                  <li><span><i class="fas fa-hotel"></i></span><strong>Accommodation Options</strong></li>
                  <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                  <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
          </div>
          <div class="image-container">
            <img
              src="{{ asset('./images/Destinations/oldoinyo-lengai-dest-ov.jpg') }}"
              alt="Ol Doinyo Lengai Sacred Volcano"/>
          </div>
       </div>

         <!-- Overview Section -->
       <div id="overview" class="destination-content fade-in-right">
              <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
              <div class="text">
                 <p class="location"><span class="fa fa-map-marker-alt"></span> Arusha (Starts), Ol Doinyo Lengai (End) </p>
                 <p>Climb the iconic <strong>Ol Doinyo Lengai</strong>, known as the "Mountain of God" to the Maasai people. This active volcano, standing at 2,962 meters, is located in northern Tanzania and offers one of the most unique climbing experiences in the world. Ol Doinyo Lengai is the only volcano that produces carbonatite lava, a rare type of lava that flows at much lower temperatures than other volcanoes.</p>
                  
                 <p>The trek to the summit is challenging yet incredibly rewarding, offering stunning views of the Great Rift Valley and nearby Lake Natron. Reaching the summit at sunrise is a breathtaking experience, as the surrounding landscapes are bathed in golden light.</p>
          
                <p>For us, your safety and comfort are our priority. With expert guides, well-planned itineraries, and premium equipment, we ensure a seamless and memorable climb. Whether you’re a seasoned hiker or a first-time adventurer, our customized trekking packages cater to all levels of experience, leaving you with unforgettable memories.</p>
                     
                <div class="image-container">
                  <img
                  src="{{ asset('./images/Destinations/oldoinyo-lengai-dest-desc.webp') }}"
                  alt="Ol Doinyo Lengai Summit"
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
                                         <i class="fas fa-hiking"></i> <strong>Summit Ol Doinyo Lengai:</strong> Conquer the summit of Ol Doinyo Lengai and enjoy breathtaking views of the Great Rift Valley and Lake Natron. The climb is challenging but rewarding, especially at sunrise.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-mountain"></i> <strong>Explore the Crater:</strong> Discover the unique carbonatite lava flows and volcanic craters near the summit. This rare geological feature is a must-see for any adventurer.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of Ol Doinyo Lengai’s landscapes, volcanic craters, and sunrise views. The dramatic scenery provides endless opportunities for photography.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Meet the local Maasai communities and learn about their traditions, customs, and way of life. Participate in cultural activities and enjoy traditional dances.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-campground"></i> <strong>Camping Adventures:</strong> Spend a night under the stars near Ol Doinyo Lengai. Enjoy the tranquility of the remote wilderness and wake up to stunning views of the volcano.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-binoculars"></i> <strong>Wildlife Viewing:</strong> Spot wildlife like flamingos, pelicans, and other bird species around Lake Natron during your trek.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-water"></i> <strong>Visit Lake Natron:</strong> Combine your Ol Doinyo Lengai adventure with a visit to Lake Natron, known for its flamingos and unique landscapes.
                                     </p>
                                 </li>
                             </ul>
                         </div>
                     </div>
                 </div>
                 <!-- Quote Button -->
                 <div class="quote-section">
                     <span class="quote-text">Ready to climb Ol Doinyo Lengai?</span> <br>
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
                                          <i class="fas fa-car"></i> 
                                          <strong>Road Transfers:</strong>
                                          Ol Doinyo Lengai is accessible by road from Arusha, a 4-5 hour drive through scenic landscapes. Our professional guides will ensure a comfortable and informative journey.
                                      </p>
                                  </li>
                                 <li>
                                      <p>
                                          <i class="fas fa-plane"></i>
                                          <strong>Flights to Lake Natron:</strong>
                                          For a quicker option, take a domestic flight from Arusha to Lake Natron Airstrip. From there, a short transfer will take you to the base of Ol Doinyo Lengai.
                                      </p>
                                  </li>
                              </ul>
                                    <!-- -----Map of Location Here----- -->
                                    <h5>Routes to Ol Doinyo Lengai, Tanzania</h5>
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
                            <i class="fas fa-campground"></i> 
                            <strong>Camping Under the Stars:</strong> 
                            Experience the magic of Ol Doinyo Lengai with guided camping safaris. Sleep under the stars, surrounded by the sounds of the African wilderness.
                        </p>
                    </li>
                    <li>
                        <p>
                            <i class="fas fa-hotel"></i> 
                            <strong>Lake Natron Lodges:</strong> 
                            Choose from a range of lodges and tented camps, each offering unique experiences:
                            <ul>
                                <li><strong>Lake Natron Tented Camp:</strong> A comfortable camp offering stunning views of Ol Doinyo Lengai and Lake Natron.</li>
                                <li><strong>Ngare Sero Lake Natron Camp:</strong> A luxury camp located near the Engare Sero Waterfalls, offering easy access to the volcano.</li>
                            </ul>
                        </p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Quote Button -->
    <div class="quote-section">
        <span class="quote-text">Ready to explore Ol Doinyo Lengai?</span><br>
        <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
         </div>
         </div>
    </div>
      </div>
       
        <!-- Best Time to Visit Section -->
        <div id="best-time" class="destination-content fade-in-right">
               <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                              
             <ul>
              <p>The best time to climb Ol Doinyo Lengai is during the <strong>dry season (June to October)</strong>, when the weather is clear, and the trails are in optimal condition. The <strong>green season (November to May)</strong> offers lush landscapes but comes with occasional rain.</p>
               </li>          
                   <li><span><i class="fas fa-sun"></i></span>
                   <strong>June – October:</strong>
                    <p>The dry season is perfect for climbing, with clear skies and excellent trekking conditions.</p>
                 </li>
                           
              <li><span><i class="fas fa-paw"></i></span>
                  <strong>November – May:</strong>
                <p>The green season is ideal for photography and enjoying the lush scenery.</p>
              </li>
    
              <li> If your interested in climbing Ol Doinyo Lengai, please <br>
                 <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
        </div>

      </div>
    </div>
</section>

		<!-- Footer------------------------------------------------- -->
    
@endsection
