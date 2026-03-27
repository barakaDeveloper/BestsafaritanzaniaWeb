@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/arusha-national-park-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/destination') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Arusha National Park<i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Arusha National Park</h1>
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
              <h3><a href="{{ url('/pages/arusha-park') }}">Arusha National Park</a></h3>
              <h5>Tanzania’s Scenic Gem | Wildlife & Mountain Views</h5>
              <ul>
                  <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $800 to $3,500</strong></li>
                  <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                  <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                  <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                  <li><span><a href="{{ url('/pages/map') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
          </div>
          <div class="image-container">
            <img
              src="{{ asset('./images/Destinations/arusha-national-park.jpg') }}"
              alt="Arusha National Park Scenery"/>
          </div>
       </div>

         <!-- Overview Section -->
       <div id="overview" class="destination-content ">
              <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
              <div class="text fade-in-right">
                 <p class="location"><span class="fa fa-map-marker-alt"></span> Arusha (Start & End) </p>
                 <p>Discover the stunning beauty of <strong>Arusha National Park</strong>, a hidden gem located at the foot of Mount Meru, just a short drive from Arusha town. This small but diverse park is home to lush forests, sparkling lakes, and vast open grasslands, offering a truly scenic safari experience.</p>
                  
                 <p>While Arusha National Park is smaller than some of Tanzania’s other parks, it’s packed with wildlife. You can spot giraffes, zebras, buffalos, and even <strong>colobus monkeys</strong> swinging through the trees. The park is also a haven for birdwatchers, with over <strong>400 bird species</strong> calling it home. From the breathtaking views of Mount Meru to the serene beauty of Momella Lakes, Arusha National Park is perfect for those looking for a peaceful but rewarding adventure.</p>
          
                <p>For us, your safety and comfort are our priority. With expert guides, well-maintained vehicles, and premium accommodations, we ensure your Arusha National Park experience is unforgettable. Whether you’re a wildlife enthusiast, a photographer, or simply seeking tranquility, Arusha National Park has something for everyone.</p>
                     
                <div class="image-container">
                  <img
                  src="{{ asset('./images/Destinations/arusha-dest-2.jpg') }}"
                  alt="Colobus Monkeys in Arusha National Park"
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
                                         <i class="fas fa-car"></i> <strong>Game Drives:</strong> Embark on thrilling game drives to spot Arusha National Park’s wildlife, including giraffes, zebras, buffalos, and colobus monkeys. The park’s diverse landscapes make every drive a unique adventure.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-dove"></i> <strong>Bird Watching:</strong> With over 400 bird species, Arusha National Park is a birdwatcher’s paradise. Spot species like the flamingo, hammerkop, and Narina trogon.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-hiking"></i> <strong>Walking Safaris:</strong> Explore the park on foot with expert guides, learning about its flora, fauna, and tracking techniques. Walking safaris offer a closer connection to nature.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-camera"></i> <strong>Photography Safaris:</strong> Capture stunning shots of Arusha National Park’s landscapes, wildlife, and birdlife. The park’s scenic beauty provides endless opportunities for photography.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-water"></i> <strong>Visit Momella Lakes:</strong> Explore the serene Momella Lakes, known for their stunning reflections and abundant birdlife. Spot flamingos, herons, and other waterbirds.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-mountain"></i> <strong>Mount Meru Trekking:</strong> For the adventurous, embark on a trek up Mount Meru, Tanzania’s second-highest peak. Enjoy breathtaking views and a sense of accomplishment.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Visit nearby villages to learn about local traditions, customs, and daily life. Participate in cultural activities and enjoy traditional dances.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-campground"></i> <strong>Camping Adventures:</strong> Spend a night under the stars in one of Arusha National Park’s campsites. Enjoy the sounds of the wilderness and wake up to stunning views.
                                     </p>
                                 </li>
                             </ul>
                         </div>
                     </div>
                 </div>
                 <!-- Quote Button -->
                 <div class="quote-section">
                     <span class="quote-text">Ready to explore Arusha National Park?</span><br>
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
                                          Arusha National Park is easily accessible by road from Arusha town, a 45-minute drive through scenic landscapes. Our professional guides will ensure a comfortable and informative journey.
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
                                    <h5>Routes to Arusha National Park, Tanzania</h5>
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
                            Experience the magic of Arusha National Park with guided camping safaris. Sleep under the stars, surrounded by the sounds of the African wilderness.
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
        <span class="quote-text">Ready to explore Arusha National Park?</span><br>
        <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
         </div>
         </div>
    </div>
      </div>
       
        <!-- Best Time to Visit Section -->
        <div id="best-time" class="destination-content fade-in-right">
               <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                              
             <ul>
              <p>The best time to visit Arusha National Park is during the <strong>dry season (June to October)</strong>, when wildlife congregates around water sources, offering exceptional game viewing opportunities. The <strong>green season (November to May)</strong> is ideal for birdwatching and enjoying lush landscapes.</p>
               </li>          
                   <li><span><i class="fas fa-sun" style="color: white;"></i></span>
                   <strong>June – October:</strong>
                    <p>The dry season is perfect for spotting giraffes, zebras, buffalos, and colobus monkeys.</p>
                 </li>
                           
              <li><span><i class="fas fa-paw" style="color: white;"></i></span>
                  <strong>November – May:</strong>
                <p>The green season transforms the park into a birdwatcher’s paradise, with migratory birds and vibrant scenery.</p>
              </li>
    
              <li> If your interested in exploring Arusha National Park, please <br>
                 <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
        </div>

      </div>
    </div>
</section>

		<!-- Footer------------------------------------------------- -->
		
@endsection
