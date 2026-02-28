@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/lake-eyas-dest-hadzabe-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="pl-4"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Lake Eyasi <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread p-4">Lake Eyasi</h1>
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
              <h3><a href="{{ url('/pages/lake-eyasi') }}">Lake Eyasi</a></h3>
              <h5>Cultural Experience & Scenic Beauty | Off-the-Beaten-Path Adventure</h5>
              <ul>
                  <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $1,000 to $4,000</strong></li>
                  <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                  <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                  <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                  <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
          </div>
          <div class="image-container">
            <img
              src="{{ asset('./images/Destinations/lake-eyas-dest.jpg') }}"
              alt="Lake Eyasi Scenic Beauty"/>
          </div>
       </div>

         <!-- Overview Section -->
       <div id="overview" class="destination-content fade-in-right">
              <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
              <div class="text">
                 <p class="location"><span class="fa fa-map-marker-alt"></span> Ngorongoro Region, Tanzania </p>
                 <p>Experience the unique charm of <strong>Lake Eyasi</strong>, a seasonal soda lake located at the base of the Great Rift Valley. This off-the-beaten-path destination offers stunning landscapes, rich wildlife, and a chance to immerse yourself in the culture of the indigenous <strong>Hadzabe</strong> and <strong>Datoga tribes</strong>.</p>
                  
                 <p>Lake Eyasi is not only known for its beautiful scenery but also for its excellent birdwatching opportunities, with a variety of bird species inhabiting the area. The lake’s tranquil environment and remote location make it a perfect escape for those seeking a deeper connection with nature and local cultures.</p>
          
                <p>We provide <strong>personalized tours</strong> that let you explore the wonders of Lake Eyasi. From nature walks to cultural interactions, our expert guides will ensure you have an enriching and memorable adventure. Whether you’re interested in learning about ancient tribal traditions or simply soaking in the serene beauty of the lake, Lake Eyasi has something special to offer.</p>
                     
                <div class="image-container">
                  <img
                  src="{{ asset('./images/Destinations/lake-eyas-datoga.jpg') }}"
                  alt="Hadzabe Tribe at Lake Eyasi"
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
                                         <i class="fas fa-users"></i> <strong>Cultural Experiences:</strong> Spend time with the <strong>Hadzabe</strong>, one of the last hunter-gatherer tribes in Africa. Join them on a traditional hunting expedition, learn how they make fire, and discover their ancient way of life. You can also visit the <strong>Datoga tribe</strong>, skilled blacksmiths, and learn about their craftsmanship and traditions.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-dove"></i> <strong>Birdwatching:</strong> Lake Eyasi is a haven for bird enthusiasts, with over 200 bird species recorded. Spot flamingos, pelicans, storks, and other waterbirds along the lake’s shores.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-hiking"></i> <strong>Nature Walks:</strong> Explore the scenic landscapes around Lake Eyasi on guided nature walks. Enjoy breathtaking views of the Great Rift Valley and the surrounding hills.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of Lake Eyasi’s landscapes, wildlife, and cultural interactions. The lake’s serene beauty and vibrant tribal life provide endless opportunities for photography.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-water"></i> <strong>Lake Exploration:</strong> Take a guided walk along the shores of Lake Eyasi and learn about its unique ecosystem. During the wet season, you can even enjoy a canoe ride on the lake.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-campground"></i> <strong>Camping Adventures:</strong> Spend a night under the stars near Lake Eyasi. Enjoy the tranquility of the remote wilderness and wake up to stunning views of the lake and surrounding landscapes.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-mountain"></i> <strong>Visit Nearby Attractions:</strong> Combine your Lake Eyasi adventure with a visit to the nearby <strong>Ngorongoro Conservation Area</strong> or <strong>Serengeti National Park</strong> for a complete Tanzanian safari experience.
                                     </p>
                                 </li>
                             </ul>
                         </div>
                     </div>
                 </div>
                 <!-- Quote Button -->
                 <div class="quote-section">
                     <span class="quote-text">Ready to explore Lake Eyasi?</span><br>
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
                                          Lake Eyasi is accessible by road from Arusha, a 4-5 hour drive through scenic landscapes. Our professional guides will ensure a comfortable and informative journey.
                                      </p>
                                  </li>
                                 <li>
                                      <p>
                                          <i class="fas fa-plane"></i>
                                          <strong>Flights to Lake Eyasi:</strong>
                                          For a quicker option, take a domestic flight from Arusha to Lake Eyasi Airstrip. From there, a short transfer will take you to the lake.
                                      </p>
                                  </li>
                              </ul>
                                    <!-- -----Map of Location Here----- -->
                                    <h5>Routes to Lake Eyasi, Tanzania</h5>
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
                            Experience the magic of Lake Eyasi with guided camping safaris. Sleep under the stars, surrounded by the sounds of the African wilderness.
                        </p>
                    </li>
                    <li>
                        <p>
                            <i class="fas fa-hotel"></i> 
                            <strong>Lake Eyasi Lodges:</strong> 
                            Choose from a range of lodges and tented camps, each offering unique experiences:
                            <ul>
                                <li><strong>Kisima Ngeda Tented Camp:</strong> A luxury camp offering stunning views of Lake Eyasi and the surrounding landscapes.</li>
                                <li><strong>Lake Eyasi Safari Lodge:</strong> A comfortable lodge located near the lake, offering easy access to cultural and nature activities.</li>
                            </ul>
                        </p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Quote Button -->
    <div class="quote-section">
        <span class="quote-text">Ready to explore Lake Eyasi?</span> <br><br>
        <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
         </div>
         </div>
    </div>
      </div>
       
        <!-- Best Time to Visit Section -->
        <div id="best-time" class="destination-content fade-in-right">
               <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                              
             <ul>
              <p>The best time to visit Lake Eyasi is during the <strong>dry season (June to October)</strong>, when the weather is clear, and wildlife is easier to spot. The <strong>green season (November to May)</strong> offers lush landscapes but comes with occasional rain.</p>
               </li>          
                   <li><span><i class="fas fa-sun"></i></span>
                   <strong>June – October:</strong>
                    <p>The dry season is perfect for cultural experiences, birdwatching, and nature walks.</p>
                 </li>
                           
              <li><span><i class="fas fa-paw"></i></span>
                  <strong>November – May:</strong>
                <p>The green season is ideal for photography and enjoying the lush scenery.</p>
              </li>
    
              <li> If your interested in exploring Lake Eyasi, please <br><br>
                <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
        </div>

      </div>
    </div>
</section>

		<!-- Footer------------------------------------------------- -->
        
@endsection
