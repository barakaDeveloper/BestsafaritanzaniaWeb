@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/Livingstone-dest2.jpeg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Livingstone Mountain <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Livingstone Mountain</h1>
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
              <h3><a href="{{ url('/pages/livingstone-mountain') }}">Livingstone Mountain</a></h3>
              <h5>Trekking Adventure | Majestic Views & Serene Landscapes</h5>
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
              src="{{ asset('./images/Destinations/livingstone-mountain-dest.jpeg') }}"
              alt="Livingstone Mountain Majestic Views"/>
          </div>
       </div>

         <!-- Overview Section -->
       <div id="overview" class="destination-content fade-in-right">
              <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
              <div class="text">
                 <p class="location"><span class="fa fa-map-marker-alt"></span> Mbeya Region, Tanzania </p>
                 <p>Explore the majestic <strong>Livingstone Mountain Range</strong>, nestled in the southwestern part of Tanzania. Rising along the shores of Lake Nyasa, this remote and stunning landscape offers trekkers a peaceful yet adventurous experience.</p>
                  
                 <p>The trek offers panoramic views of the lake, deep valleys, and lush forests, home to various bird species and unique flora. Whether you're looking for adventure or serenity, Livingstone Mountain is an unspoiled paradise waiting to be explored.</p>
          
                <p>For us, your safety and comfort are our priority. With expert guides, well-planned itineraries, and premium equipment, we ensure a seamless and memorable trek. Whether you’re a seasoned hiker or a first-time adventurer, our customized trekking packages cater to all levels of experience, leaving you with unforgettable memories.</p>
                     
                <div class="image-container">
                  <img
                  src="{{ asset('./images/Destinations/livingstone-valley-dest.jpg') }}"
                  alt="Livingstone Mountain Valleys"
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
                                         <i class="fas fa-hiking"></i> <strong>Trekking:</strong> Embark on a thrilling trek through the Livingstone Mountain Range, offering panoramic views of Lake Nyasa, deep valleys, and lush forests.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-dove"></i> <strong>Bird Watching:</strong> With over 200 bird species, Livingstone Mountain is a birdwatcher’s paradise. Spot species like the Livingstone’s turaco, African fish eagle, and various sunbirds.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of Livingstone Mountain’s landscapes, valleys, and birdlife. The dramatic scenery provides endless opportunities for photography.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Visit local villages and learn about the traditions and daily life of the local communities. Participate in cultural activities and enjoy traditional dances.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-leaf"></i> <strong>Explore Flora:</strong> Discover the unique flora of the Livingstone Mountain Range, including rare plant species and lush forests.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-water"></i> <strong>Visit Lake Nyasa:</strong> Combine your Livingstone Mountain adventure with a visit to Lake Nyasa, where you can enjoy boat rides and explore the lake’s serene beauty.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-campground"></i> <strong>Camping Adventures:</strong> Spend a night under the stars in one of Livingstone Mountain’s campsites. Enjoy the sounds of the wilderness and wake up to stunning views.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-binoculars"></i> <strong>Wildlife Viewing:</strong> Spot wildlife like bushbucks, duikers, and various bird species during your trek.
                                     </p>
                                 </li>
                             </ul>
                         </div>
                     </div>
                 </div>
                 <!-- Quote Button -->
                 <div class="quote-section">
                     <span class="quote-text">Ready to explore Livingstone Mountain?</span><br>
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
                                          Livingstone Mountain is accessible by road from Mbeya, a 2-3 hour drive through scenic landscapes. Our professional guides will ensure a comfortable and informative journey.
                                      </p>
                                  </li>
                                 <li>
                                      <p>
                                          <i class="fas fa-plane"></i>
                                          <strong>Flights to Mbeya:</strong>
                                          For a quicker option, take a domestic flight from Dar es Salaam to Mbeya Airport. From there, a short transfer will take you to the mountain range.
                                      </p>
                                  </li>
                              </ul>
                                    <!-- -----Map of Location Here----- -->
                                    <h5>Routes to Livingstone Mountain, Tanzania</h5>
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
                            Experience the magic of Livingstone Mountain with guided camping safaris. Sleep under the stars, surrounded by the sounds of the African wilderness.
                        </p>
                    </li>
                    <li>
                        <p>
                            <i class="fas fa-hotel"></i> 
                            <strong>Mbeya Lodges:</strong> 
                            Choose from a range of lodges and guesthouses, each offering unique experiences:
                            <ul>
                                <li><strong>Utengule Coffee Lodge:</strong> A luxury lodge offering stunning views of the Livingstone Mountain Range and easy access to trekking trails.</li>
                                <li><strong>Mbeya Peak Hotel:</strong> A comfortable lodge located near the mountain range, offering a serene and immersive experience.</li>
                            </ul>
                        </p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Quote Button -->
    <div class="quote-section">
        <span class="quote-text">Ready to explore Livingstone Mountain?</span><br>
        <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
         </div>
         </div>
    </div>
      </div>
       
        <!-- Best Time to Visit Section -->
        <div id="best-time" class="destination-content fade-in-right">
               <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                              
             <ul>
              <p>The best time to visit Livingstone Mountain is during the <strong>dry season (June to October)</strong>, when the weather is clear, and the trails are in optimal condition. The <strong>green season (November to May)</strong> offers lush landscapes but comes with occasional rain.</p>
               </li>          
                   <li><span><i class="fas fa-sun"></i></span>
                   <strong>June – October:</strong>
                    <p>The dry season is perfect for trekking, with clear skies and excellent trekking conditions.</p>
                 </li>
                           
              <li><span><i class="fas fa-paw"></i></span>
                  <strong>November – May:</strong>
                <p>The green season is ideal for photography and enjoying the lush scenery.</p>
              </li>
    
              <li> If your interested in exploring Livingstone Mountain, please <br>
                <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
        </div>

      </div>
    </div>
</section>

		<!-- Footer------------------------------------------------- -->
    
@endsection
