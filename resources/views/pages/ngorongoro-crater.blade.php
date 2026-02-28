@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/Serengeti_sunset-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate  text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Ngorongoro Crater<i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Ngorongoro Crater</h1>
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
                    <h3><a href="{{ url('/pages/ngorongoro') }}">Ngorongoro Crater</a></h3>
                    <h5>The World's Largest Intact Volcanic Caldera</h5>
                    <ul>
                        <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $1,500 to $6,000</strong></li>
                        <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                        <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                        <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to SEPTEMBER</strong></li>
                        <li><span><a href="{{ url('/pages/map') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                    </ul>
                </div>
                <div class="image-container">
                  <img
                    src="{{ asset('./images/Destinations/ngorongor-crater-dest.jpg') }}"
                    alt="Ngorongoro Crater Safari"/>
                </div>
            </div>

              <!-- Overview Section -->
            <div id="overview" class="destination-content fade-in-right">
                    <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                    <div class="text">
                      <p class="location"><span class="fa fa-map-marker-alt"></span> Arusha (Starts), Ngorongoro Conservation Area (End) </p>
                      <p>Discover the breathtaking <strong>Ngorongoro Crater</strong>, a UNESCO World Heritage Site and one of Africa’s most iconic destinations. Formed over two million years ago, this massive volcanic caldera spans 260 square kilometers and is home to an incredible diversity of wildlife, including the <strong>Big Five</strong>—lion, leopard, elephant, buffalo, and rhinoceros.</p>
                        
                      <p>The crater’s unique ecosystem supports over 25,000 large animals, making it one of the most densely populated wildlife areas in the world. From the lush grasslands to the acacia forests and the alkaline Lake Magadi, the Ngorongoro Crater offers unparalleled opportunities for wildlife viewing and photography.</p>
                
                      <p>For us, your safety and comfort are our priority. With expert guides, well-maintained vehicles, and premium accommodations, you’ll enjoy every moment of your adventure in the Ngorongoro Crater. Whether you prefer camping under the stars or relaxing in luxury lodges, our customized itineraries ensure a seamless experience that leaves you with unforgettable memories.</p>
                          
                      <div class="image-container">
                        <img
                        src="{{ asset('./images/Packages-images/ngorongoro-crater-animals.jpeg') }}"
                        alt="Ngorongoro Crater Safari"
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
                                              <i class="fas fa-car"></i> <strong>Game Drives:</strong> Explore the crater floor on thrilling game drives to witness the diverse wildlife, including lions, elephants, and the rare black rhinoceros.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-hiking"></i> <strong>Walking Safaris:</strong> Take guided walking tours along the crater rim to enjoy stunning views and learn about the local flora and fauna.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-users"></i> <strong>Maasai Cultural Experience:</strong> Visit a Maasai village to learn about their traditional way of life, customs, and vibrant dances.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-dove"></i> <strong>Bird Watching:</strong> Spot over 500 bird species, including flamingos, ostriches, and eagles, in the crater’s diverse habitats.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-camera"></i> <strong>Photography Safaris:</strong> Capture breathtaking shots of the crater’s landscapes and wildlife with professional guides offering tips on the best angles and lighting.
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to experience the wonders of Ngorongoro Crater?</span><br>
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
                                                <i class="fas fa-plane"></i> 
                                                <strong>Flights to Ngorongoro Crater:</strong>
                                                The most convenient way to reach Ngorongoro Crater is by flying into <strong>Kilimanjaro International Airport (JRO)</strong> or <strong>Arusha Airport (ARK)</strong>. From there, you can take a domestic flight to <strong>Ndutu Airstrip</strong>,  is located well within the Ngorongoro Conservation Area but right on the door step of the vast Serengeti National Park‚ Lake Ndutu, followed by a short drive to the crater.
                                            </p>
                                        </li>
                                      <li>
                                            <p>
                                                <i class="fas fa-car"></i>
                                                <strong>Guided 4x4 Jeep Safari:</strong>
                                                For a seamless and enriching experience, consider traveling to Ngorongoro Crater with a <strong>professional guide</strong> in a 4x4 Jeep. Popular routes include:
                                                <ul>
                                                    <li><strong>Arusha to Ngorongoro:</strong> A 3-4 hour drive through the scenic Tanzanian countryside.</li>
                                                    <li><strong>Serengeti to Ngorongoro:</strong>A 5-6 hour scenic drive through the Great Rift Valley offers breathtaking views. Alternatively, take a short flight to one of Serengeti’s airstrips, where a 4x4 safari Jeep will be ready to pick you up and take you directly to the crater. </li>
                                                </ul>
                                            </p>
                                        </li>
                                    </ul>
                                          <!-- -----Map of Location Here----- -->
                                          <h5>Routes to Ngorongoro Crater, Tanzania</h5>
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
                                  Experience a night in the Ngorongoro Conservation Area with guided camping safaris. Enjoy the sounds of nature, a breathtaking night sky, and a truly immersive safari adventure.
                              </p>
                          </li>
                          <li>
                              <p>
                                  <i class="fas fa-hotel"></i> 
                                  <strong>Ngorongoro Lodges:</strong> 
                                  Ngorongoro offers a range of luxury lodges, each located in prime wildlife areas:
                              </p>
                              <ul>
                                  <li><strong>Ngorongoro Serena Safari Lodge:</strong> Located on the crater rim, offering stunning views and easy access to game drives.</li>
                                  <li><strong>Ngorongoro Sopa Lodge:</strong> Situated on the eastern rim, this lodge offers panoramic views of the crater floor.</li>
                                  <li><strong>Ngorongoro Lion's Paw:</strong> A high-end lodge offering a blend of luxury and traditional African design.</li>
                              </ul>
                          </li>
                      </ul>
                  </div>
              </div>
          </div>
          <!-- Quote Button -->
          <div class="quote-section">
              <span class="quote-text">Ready to explore the Ngorongoro Crater?</span><br>
              <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
              </div>
              </div>
          </div>
            </div>
            
              <!-- Best Time to Visit Section -->
              <div id="best-time" class="destination-content fade-in-right">
                    <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                                    
                  <ul>
                    <p>The best time to visit Ngorongoro Crater is during the <strong>dry season (June to September)</strong>, when wildlife congregates around water sources, making it easier to spot animals. The <strong>calving season (January to February)</strong> is also a great time to visit, as you can witness newborn animals and predator action.</p>
                    </li>          
                        <li><span><i class="fas fa-sun"></i></span>
                        <strong>June – October:</strong>
                          <p>The dry season offers excellent wildlife viewing opportunities, with clear skies and fewer insects.</p>
                      </li>
                                
                    <li><span><i class="fas fa-paw"></i></span>
                        <strong>January – February:</strong>
                      <p>The calving season is a great time to witness newborn animals and predator action.</p>
                    </li>
                                  
                    <li><span><i class="fas fa-cloud-sun-rain"></i></span>
                        <strong>November – December:</strong>
                        <p>The short rains bring lush greenery and fewer tourists, making it a peaceful time to visit.</p>
                    </li>
          
                    <li> If your interested in exploring Ngorongoro Crater, please <br>
                      <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                    </ul>
              </div>

            </div>
          </div>
      </section>


		<!-- Footer------------------------------------------------- -->
        
@endsection
