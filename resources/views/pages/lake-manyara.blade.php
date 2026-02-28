@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/lake-manyara-national-park-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Lake Manyara <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Lake Manyara</h1>
     </div>
 </div>
</div>

</section>
<section class="ftco-section ">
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
              <h3><a href="{{ url('/pages/lake-manyara') }}">Lake Manyara National Park</a></h3>
              <h5>Tanzania’s Hidden Gem | Wildlife & Scenic Beauty</h5>
              <ul>
                  <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $1,000 to $4,500</strong></li>
                  <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                  <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                  <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JULY to OCTOBER</strong></li>
                  <li><span><a href="{{ url('/pages/map') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
          </div>
          <div class="image-container">
            <img
              src="{{ asset('./images/Destinations/Lake-Manyara-National-Park-1.jpg    ') }}"
              alt="Lake Manyara National Park"/>
          </div>
       </div>

         <!-- Overview Section -->
       <div id="overview" class="destination-content fade-in-right">
              <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
              <div class="text">
                 <p class="location"><span class="fa fa-map-marker-alt"></span> Arusha (Start), Lake Manyara (End) </p>
                 <p>Discover the beauty of <strong>Lake Manyara National Park</strong>, a peaceful paradise nestled between the Great Rift Valley and the calm waters of Lake Manyara. Though small in size, this park offers a fantastic safari adventure with stunning forests, wide-open plains, and iconic acacia trees.</p>
                  
                 <p>Famous for its <strong>tree-climbing lions</strong> and large elephant herds, Lake Manyara is a dream for nature lovers. Birdwatchers will be thrilled by the thousands of flamingos and over <strong>400 bird species</strong> around the lake. With breathtaking views and amazing wildlife, this park is a must-visit for any Tanzania safari.</p>
          
                <p>For us, your safety and comfort are our priority. With expert guides, well-maintained vehicles, and premium accommodations, we ensure your Lake Manyara experience is unforgettable. Whether you’re a wildlife enthusiast, a photographer, or simply seeking tranquility, Lake Manyara has something for everyone.</p>
                     
                <div class="image-container">
                  <img
                  src="{{ asset('./images/Destinations/Lake-Manyara-dest.jpg') }}"
                  alt="Tree-Climbing Lions in Lake Manyara"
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
                                         <i class="fas fa-car"></i> <strong>Game Drives:</strong> Embark on thrilling game drives to spot Lake Manyara’s famous tree-climbing lions, elephants, buffaloes, and more. The park’s diverse landscapes make every drive a unique adventure.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-dove"></i> <strong>Bird Watching:</strong> With over 400 bird species, Lake Manyara is a birdwatcher’s paradise. Spot flamingos, pelicans, storks, and many other species around the lake.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-hiking"></i> <strong>Walking Safaris:</strong> Explore the park on foot with expert guides, learning about its flora, fauna, and tracking techniques. Walking safaris offer a closer connection to nature.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-camera"></i> <strong>Photography Safaris:</strong> Capture stunning shots of Lake Manyara’s landscapes, wildlife, and birdlife. The park’s scenic beauty provides endless opportunities for photography.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-water"></i> <strong>Lake Manyara Canoeing:</strong> Enjoy a unique perspective of the park by canoeing on Lake Manyara. Spot hippos, waterbirds, and other wildlife from the water.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Visit nearby Maasai villages to learn about their traditions, customs, and way of life. Participate in cultural activities and enjoy traditional dances.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-campground"></i> <strong>Camping Adventures:</strong> Spend a night under the stars in one of Lake Manyara’s campsites. Enjoy the sounds of the wilderness and wake up to stunning views.
                                     </p>
                                 </li>
                                 <li>
                                     <p>
                                         <i class="fas fa-binoculars"></i> <strong>Night Game Drives:</strong> Experience the thrill of a night game drive to spot nocturnal animals like hyenas, leopards, and bushbabies.
                                     </p>
                                 </li>
                             </ul>
                         </div>
                     </div>
                 </div>
                 <!-- Quote Button -->
                 <div class="quote-section">
                     <span class="quote-text">Ready to explore Lake Manyara National Park?</span><br>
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
                                          Lake Manyara National Park is easily accessible by road from Arusha, a 2-3 hour drive through scenic landscapes. Our professional guides will ensure a comfortable and informative journey.
                                      </p>
                                  </li>
                                 <li>
                                      <p>
                                          <i class="fas fa-plane"></i>
                                          <strong>Flights to Lake Manyara:</strong>
                                          For a quicker option, take a domestic flight from Arusha or Kilimanjaro International Airport to Lake Manyara Airstrip. From there, a short transfer will take you to the park entrance.
                                      </p>
                                  </li>
                              </ul>
                                    <!-- -----Map of Location Here----- -->
                                    <h5>Routes to Lake Manyara National Park, Tanzania</h5>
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
                            Experience the magic of Lake Manyara with guided camping safaris. Sleep under the stars, surrounded by the sounds of the African wilderness.
                        </p>
                    </li>
                    <li>
                        <p>
                            <i class="fas fa-hotel"></i> 
                            <strong>Lake Manyara Lodges:</strong> 
                            Choose from a range of luxury lodges and tented camps, each offering unique experiences:
                            <ul>
                                <li><strong>Lake Manyara Serena Safari Lodge:</strong> A luxury lodge perched on the edge of the Great Rift Valley, offering stunning views of the park.</li>
                                <li><strong>Kirurumu Manyara Lodge:</strong> A boutique lodge with spacious tents and panoramic views of Lake Manyara.</li>
                            </ul>
                        </p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Quote Button -->
    <div class="quote-section">
        <span class="quote-text">Ready to explore Lake Manyara National Park?</span><br>
        <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
         </div>
         </div>
    </div>
      </div>
       
        <!-- Best Time to Visit Section -->
        <div id="best-time" class="destination-content fade-in-right">
               <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                              
             <ul>
              <p>The best time to visit Lake Manyara National Park is during the <strong>dry season (July to October)</strong>, when wildlife congregates around the lake, offering exceptional game viewing opportunities. The <strong>green season (November to June)</strong> is ideal for birdwatching and enjoying lush landscapes.</p>
               </li>          
                   <li><span><i class="fas fa-sun"></i></span>
                   <strong>July – October:</strong>
                    <p>The dry season is perfect for spotting large herds of elephants, tree-climbing lions, and other wildlife.</p>
                 </li>
                           
              <li><span><i class="fas fa-paw"></i></span>
                  <strong>November – June:</strong>
                <p>The green season transforms the park into a birdwatcher’s paradise, with migratory birds and vibrant scenery.</p>
              </li>
    
              <li> If your interested in exploring Lake Manyara, please <br>
                <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
        </div>

      </div>
    </div>
</section>

		<!-- Footer------------------------------------------------- -->
		
@endsection
