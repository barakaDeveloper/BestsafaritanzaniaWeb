@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/mount-meru-dest-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Mount Meru <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Mount Meru</h1>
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
              <h3><a href="{{ url('/pages/mount-meru') }}">Mount Meru</a></h3>
              <h5>Hiking Adventure | Tanzania’s Second-Highest Peak</h5>
              <ul>
                  <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $1,200 to $4,500</strong></li>
                  <li><span><i class="fas fa-hiking"></i></span><strong>Guided Treks Available</strong></li>
                  <li><span><i class="fas fa-hotel"></i></span><strong>Accommodation Options</strong></li>
                  <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                  <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
          </div>
          <div class="image-container">
            <img
              src="{{ asset('./images/Destinations/mt-meru-dest-ov.jpg') }}"
              alt="Mount Meru Hiking Adventure"/>
          </div>
       </div>

         <!-- Overview Section -->
       <div id="overview" class="destination-content fade-in-right">
              <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
              <div class="text">
                 <p class="location"><span class="fa fa-map-marker-alt"></span> Arusha National Park, Tanzania </p>
                 <p>Embark on a thrilling hike to the summit of <strong>Mount Meru</strong>, Tanzania's second-highest mountain standing at 4,566 meters. Located in the scenic <strong>Arusha National Park</strong>, Mount Meru offers stunning views of the surrounding landscapes, including Kilimanjaro on clear days. This dormant volcano is a perfect adventure for those looking to explore the breathtaking beauty of Tanzania while experiencing a challenging yet rewarding climb.</p>
                  
                 <p>The hike takes you through lush forests, home to wildlife like giraffes, buffalos, and colobus monkeys, before reaching the dramatic ridgelines and volcanic craters near the summit. For seasoned trekkers and first-time climbers alike, the Mount Meru trek is an unforgettable journey that tests your endurance while rewarding you with unparalleled views.</p>
          
                <p>For us, your safety and comfort are our priority. With expert guides, well-planned itineraries, and premium equipment, we ensure a seamless and memorable climb. Whether you’re a seasoned hiker or a first-time adventurer, our customized trekking packages cater to all levels of experience, leaving you with unforgettable memories.</p>
                     
                <div class="image-container">
                  <img
                  src="{{ asset('./images/Destinations/mt-meru-dest-desc.jpg') }}"
                  alt="Mount Meru Summit"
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
                                         <i class="fas fa-hiking"></i> <strong>Summit Mount Meru:</strong> Conquer the summit of Mount Meru and enjoy breathtaking views of the surrounding landscapes, including Kilimanjaro on clear days.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-tree"></i> <strong>Explore Diverse Ecosystems:</strong> Trek through lush forests, alpine meadows, and volcanic landscapes.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning views of Mount Meru’s glaciers, wildlife, and panoramic landscapes.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Explore the vibrant culture of the Chagga people in nearby villages.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-campground"></i> <strong>Camping Adventures:</strong> Experience nights under the stars in high-altitude campsites.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-binoculars"></i> <strong>Wildlife Viewing:</strong> Spot wildlife like giraffes, buffalos, and colobus monkeys during your trek.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-mountain"></i> <strong>Visit the Ash Cone:</strong> Explore the dramatic ash cone near the summit, a unique geological feature of Mount Meru.
                                     </p>
                                 </li>
                             </ul>
                         </div>
                     </div>
                 </div>
                 <!-- Quote Button -->
                 <div class="quote-section">
                     <span class="quote-text">Ready to conquer Mount Meru?</span><br>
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
                                          Mount Meru is easily accessible by road from Arusha, a 45-minute drive through scenic landscapes. Our professional guides will ensure a comfortable and informative journey.
                                      </p>
                                  </li>
                                 <li>
                                      <p>
                                          <i class="fas fa-plane"></i>
                                          <strong>Flights to Arusha:</strong>
                                          For international travelers, fly into Kilimanjaro International Airport (JRO) or Arusha Airport (ARK). From there, a short transfer will take you to the park entrance.
                                      </p>
                                  </li>
                              </ul>
                                    <!-- -----Map of Location Here----- -->
                                    <h5>Routes to Mount Meru, Tanzania</h5>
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
                            Experience the magic of Mount Meru with guided camping safaris. Sleep under the stars, surrounded by the sounds of the African wilderness.
                        </p>
                    </li>
                    <li>
                        <p>
                            <i class="fas fa-hotel"></i> 
                            <strong>Arusha Lodges:</strong> 
                            Choose from a range of luxury lodges and tented camps, each offering unique experiences:
                            <ul>
                                <li><strong>Hatari Lodge:</strong> A boutique lodge with stunning views of Mount Meru and the park.</li>
                                <li><strong>Momella Wildlife Lodge:</strong> A luxury lodge located near the Momella Lakes, offering easy access to the park.</li>
                            </ul>
                        </p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Quote Button -->
    <div class="quote-section">
        <span class="quote-text">Ready to climb Mount Meru?</span><br>
        <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
         </div>
         </div>
    </div>
      </div>
       
        <!-- Best Time to Visit Section -->
        <div id="best-time" class="destination-content fade-in-right">
               <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                              
             <ul>
              <p>The best time to climb Mount Meru is during the <strong>dry seasons (June to October and December to February)</strong>, when the weather is clear, and the trails are in optimal condition. The <strong>green season (March to May and November)</strong> offers lush landscapes but comes with occasional rain.</p>
               </li>          
                   <li><span><i class="fas fa-sun"></i></span>
                   <strong>June – October:</strong>
                    <p>The first dry season offers clear skies and excellent trekking conditions.</p>
                 </li>
                           
              <li><span><i class="fas fa-paw"></i></span>
                  <strong>December – February:</strong>
                <p>The second dry season is ideal for climbing, with cooler temperatures and minimal rainfall.</p>
              </li>
                             
              <li><span><i class="fas fa-cloud-sun-rain"></i></span>
                  <strong>March – May, November:</strong>
                  <p>The green season is less crowded but comes with wetter conditions, making it suitable for experienced climbers.</p>
               </li>
    
              <li> If your interested in climbing Mount Meru, please <br>
                 <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
        </div>

      </div>
    </div>
</section>

		<!-- Footer------------------------------------------------- -->
    
@endsection
