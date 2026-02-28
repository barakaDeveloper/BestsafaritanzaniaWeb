@extends('layouts.app')

@section('content')

    <!-- END nav -->
    
    <section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/Serengeti_sunset-bg.jpg'); height: 418px;">
      <div class="overlay-per-destination"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
          <div class="col-md-9 ftco-animate pb-5 text-center">
             <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Serengeti National Park<i class="fa fa-chevron-right"></i></span></p>
             <h1 class="bread">Serengeti National Park</h1>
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
              <!-- summery default Content -->
              <div class="destination-content active" id="mainContent">
                  
                  <div class="text" id="summary">
                    <h3><a href="{{ url('/pages/serengeti') }}">Serengeti National Park</a></h3>
                    <h5>Home Of Great Migration Safari</h5>
                    <ul>
                        <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates :  $1,280 to $5,545</strong></li>
                        <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                        <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                        <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JULY to OCTOBER</strong></li>
                        <li><span><a href="{{ url('/pages/map') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                    </ul>

                </div>
                <div class="image-container">
                  <img
                    src="{{ asset('./images/Destinations/serengeti-dest.jpeg') }}"
                    alt="Serengeti Safari"/>
                </div>
            </div>

              <!-- Overview Section -->
            <div id="overview" class="destination-content fade-in-right">
                    <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                    <div class="text">
                      <p class="location"><span class="fa fa-map-marker-alt"></span> Arusha (Starts), Serengeti (End) </p>
                      <p>Experience the breathtaking <strong>Serengeti National Park</strong> Home of Great Migration Safari, located in northern Tanzania, covering an area of 14,750 square kilometers. This world-renowned park is home to one of nature’s most incredible spectacles—the <strong>Great Migration</strong>, where millions of wildebeest, zebras, and gazelles embark on their annual journey across the plains in search of greener pastures.</p>
                        
                      <p>Beyond the migration, the Serengeti offers a diverse range of wildlife including the <strong>Big Five</strong>-lion, leopard, elephant, buffalo, and rhinoceros—along with cheetahs, giraffes, and over 500 bird species. From endless savannas to scenic riverine forests, the Serengeti is a photographer's dream and a wildlife enthusiast's paradise.</p>
                
                      <p>For us, your safety and comfort are our priority. With expert guides, well-maintained vehicles, and premium accommodations, you’ll enjoy every moment of your adventure in the Serengeti. Whether you prefer camping under the stars or relaxing in luxury lodges, our customized itineraries ensure a seamless experience that leaves you with unforgettable memories.</p>
                          
                      <div class="image-container">
                        <img
                        src="{{ asset('./images/Destinations/serengeti-cheetah-dest.jpg') }}"
                        alt="Lake Manyara Safari"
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
                                              <i class="fas fa-car"></i> <strong>Game Drives:</strong> Experience thrilling morning and evening game drives to witness the diverse wildlife of Serengeti, including the Big Five and the Great Migration.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-cloud"></i> <strong>Hot Air Balloon Safari:</strong> Enjoy a breathtaking aerial view of Serengeti's plains and wildlife at sunrise, followed by a champagne breakfast in the wild.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-hiking"></i> <strong>Guided Walking Safaris:</strong> Explore the Serengeti on foot with expert guides, getting up close with flora, fauna, and tracking techniques used by local rangers.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-users"></i> <strong>Maasai Cultural Experience:</strong> Visit an authentic Maasai village to learn about their traditional way of life, customs, and experience their vibrant dances.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-dove"></i> <strong>Bird Watching:</strong> Serengeti is home to over 500 bird species, making it a paradise for bird watchers looking to spot flamingos, ostriches, and eagles.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-campground"></i> <strong>Camping Under the Stars:</strong> Experience a night in the Serengeti wilderness with guided camping safaris, enjoying the sounds of nature and a spectacular night sky.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-camera"></i> <strong>Photography Safaris:</strong> Capture breathtaking shots of Serengeti's wildlife and landscapes with professional guides offering tips on the best angles and lighting.
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to experience the wonders of Serengeti National Park?</span><br>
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
                                                <strong>Flights to Serengeti National Park:</strong>
                                                The most convenient way to reach Serengeti National Park is by flying into <strong>Kilimanjaro International Airport (JRO)</strong> or <strong>Arusha Airport (ARK)</strong>. From there, you can take a domestic flight to one of the several airstrips located within the park. Popular airstrips include:
                                                <ul>
                                                    <li><strong>Seronera Airstrip</strong>: Located in the central Serengeti, this is the most commonly used airstrip for accessing the park's wildlife-rich areas.</li>
                                                    <li><strong>Kogatende Airstrip</strong>: Situated in the northern Serengeti, this airstrip is ideal for witnessing the Great Migration and river crossings.</li>
                                                    <li><strong>Grumeti Airstrip</strong>: Located in the western Serengeti, this airstrip is perfect for exploring the Grumeti River and its surrounding ecosystems.</li>
                                                    <li><strong>Lobo Airstrip</strong>: Found in the northeastern Serengeti, this airstrip provides access to less crowded areas with abundant wildlife.</li>
                                                </ul>
                                                Domestic flights are operated by airlines such as <strong>Coastal Aviation</strong>, <strong>Auric Air</strong>, and <strong>Regional Air</strong>, offering daily connections to Serengeti. Once you land at your chosen airstrip, our <strong>professional guide</strong> will be there waiting to pick you up, ready to take you on an unforgettable game drive through the endless plains of Serengeti. Here’s what you can expect:
                                                <ul>
                                                    <li><strong>Seamless Transfers</strong>: Our guides will meet you at the airstrip with a comfortable 4x4 safari vehicle, ensuring a smooth transition from your flight to your adventure.</li>
                                                    <li><strong>Immediate Wildlife Encounters</strong>: As soon as you leave the airstrip, your game drive begins. The Serengeti’s iconic wildlife, including lions, elephants, giraffes, and zebras, can often be spotted just minutes after landing.</li>
                                                    <li><strong>Expert Guidance</strong>: Our guides are highly knowledgeable about the park’s ecosystems and wildlife behavior. They’ll take you to the best spots for sightings and share fascinating insights about the Serengeti.</li>
                                                    <li><strong>Customized Itineraries</strong>: Whether you want to focus on the Great Migration, explore the Grumeti River, or visit remote areas like Lobo, our guides will tailor the experience to your interests.</li>
                                                </ul>
                                                Flying to Serengeti not only saves time but also offers breathtaking aerial views of the park’s vast landscapes. With our professional guides ready to welcome you, your adventure begins the moment you land.
                                            </p>
                                        </li>
                                      <li>
                                            <p>
                                                <i class="fas fa-car"></i>
                                                <strong>Guided 4x4 Jeep Safari:</strong>
                                                For a seamless and enriching experience, consider traveling to Serengeti National Park with a <strong>professional guide</strong> in a 4x4 Jeep. Our guided road trips offer the following benefits:
                                                <ul>
                                                    <li><strong>Expert Knowledge</strong>: Our guides are highly experienced and knowledgeable about the park’s wildlife, ecosystems, and hidden gems.</li>
                                                    <li><strong>Safety and Convenience</strong>: Navigating the rugged terrain of Serengeti can be challenging. Our guides ensure a safe and comfortable journey.</li>
                                                    <li><strong>Customized Itineraries</strong>: We tailor your trip to suit your interests, whether you want to witness the Great Migration, explore the Grumeti River, or visit the remote Lobo area.</li>
                                                    <li><strong>Local Insights</strong>: Our guides share fascinating stories about the park’s history, culture, and wildlife, enhancing your safari experience.</li>
                                                </ul>
                                                Popular routes for guided 4x4 Jeep safaris include:
                                                <ul>
                                                    <li><strong>Arusha to Seronera</strong>: An 8-10 hour journey through the Ngorongoro Conservation Area, with stops at scenic viewpoints.</li>
                                                    <li><strong>Moshi Kilimanjaro to Seronera</strong>: A 10-12 hour drive with stunning views of Mount Kilimanjaro and the Tanzanian countryside.</li>
                                                </ul>
                                                Our guided safaris also include visits to key park gates, each offering unique experiences:
                                                <ul>
                                                    <li><strong>Naabi Hill Gate</strong>: The main entry point to the central Serengeti, where you’ll find the iconic acacia trees and abundant wildlife.</li>
                                                    <li><strong>Ndabaka Gate</strong>: Located in the western Serengeti, this gate is perfect for exploring the Grumeti River and its resident hippos and crocodiles.</li>
                                                    <li><strong>Klein’s Gate</strong>: Situated in the northeastern Serengeti, this gate provides access to the less crowded Lobo area, known for its excellent wildlife viewing.</li>
                                                    <li><strong>Bologonya Gate</strong>: Located in the northern Serengeti, this gate is close to the Mara River, where you can witness the dramatic river crossings during the Great Migration.</li>
                                                </ul>
                                                With a guided 4x4 Jeep safari, you’ll experience the best of Serengeti National Park while enjoying the comfort and expertise of our professional guides.
                                            </p>
                                        </li>
            
                                    </ul>
                              
                                          <!-- -----Map of Location Here----- -->
                                          <h5>Routes to Serengeti National Park, Tanzania</h5>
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

            <!-- Accomodation Section -->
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
                                  Experience a night in the Serengeti wilderness with guided camping safaris. Enjoy the sounds of nature, a breathtaking night sky, and a truly immersive safari adventure. Several campsites range from budget to luxury, providing an authentic African safari experience.
                              </p>
                          </li>
                          <li>
                              <p>
                                  <i class="fas fa-hotel"></i> 
                                  <strong>Serengeti Lodges:</strong> 
                                  Serengeti offers a range of luxury lodges, each located in prime wildlife areas:
                              </p>
                              <ul>
                                  <li><strong>Serengeti Serena Safari Lodge:</strong> Located in the Central Serengeti, offering stunning views and easy access to game drives.</li>
                                  <li><strong>Four Seasons Safari Lodge:</strong> Found in the Seronera region, this luxury lodge offers an infinity pool overlooking a busy wildlife watering hole.</li>
                                  <li><strong>Melia Serengeti Lodge:</strong> A high-end lodge in the Nyamuma Hills, providing a blend of modern luxury and traditional African design.</li>
                                  <li><strong>Sayari Camp:</strong> Situated in the northern Serengeti, ideal for witnessing the Great Migration river crossings.</li>
                                  <li><strong>Singita Grumeti Lodges:</strong> Located in a private reserve bordering the Serengeti, these exclusive lodges offer premium safari experiences.</li>
                              </ul>
                          </li>
                      </ul>
                  </div>
              </div>
          </div>
          <!-- Quote Button -->
          <div class="quote-section">
              <span class="quote-text">Ready to explore the Serengeti?</span><br>
              <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
              </div>
              </div>
          </div>
            </div>
            
              <!-- Best Time to Visit Section -->
              <div id="best-time" class="destination-content fade-in-right">
                    <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                                    
                  <ul>
                    <p>Calving Season in the Southern Serengeti is one of the most spectacular times to visit. Witness the miracle of birth as thousands of wildebeest, zebra, and gazelles give birth to their young. This is also an excellent time to witness predator action, as lions, cheetahs, and hyenas take advantage of the vulnerable newborns. Don't miss the opportunity to capture breathtaking photos of baby animals and their protective mothers, making this season a must for wildlife enthusiasts.</p>
                    </li>          
                        <li><span><i class="fas fa-sun"></i></span>
                        <strong>June – October:</strong>
                          <p>The Dry Season is the best time for those seeking exceptional wildlife sightings in Tanzania’s Serengeti. The lack of rainfall means animals congregate around waterholes, providing excellent opportunities to observe the Big Five — lion, leopard, rhinoceros, elephant, and buffalo. The clear skies and fewer insects create perfect conditions for a safari adventure, offering uninterrupted game viewing. This period is perfect for avid photographers and nature lovers who want to capture the majestic beauty of Africa’s wildlife.</p>
                      </li>
                                
                    <li><span><i class="fas fa-paw"></i></span>
                        <strong>July – September:</strong>
                      <p>The Great Migration is a once-in-a-lifetime spectacle that should be on every traveler’s bucket list. During this time, you can witness the awe-inspiring sight of thousands of wildebeest and zebras crossing the Mara River in a dramatic and dangerous journey to find greener pastures. Along the way, predators such as crocodiles and lions await, offering an extraordinary chance to observe the raw survival instincts of both predator and prey. This event is undoubtedly one of the most thrilling experiences in the Serengeti.</p>
                    </li>
                                  
                    <li><span><i class="fas fa-cloud-sun-rain"></i></span>
                        <strong>November – December:</strong>
                        <p>Short Rains bring lush greenery and revitalized landscapes, making the Serengeti a scenic paradise. The shorter rainfall and fewer tourists create a more intimate and peaceful experience for those who seek a quieter safari. This is also the perfect time for budget-conscious travelers as rates tend to be more affordable, while still offering fantastic opportunities for wildlife viewing. Visitors can enjoy the beauty of the Serengeti’s flora and fauna without the crowds, creating a tranquil and memorable safari experience.</p>
                    </li>
          
                    <li> If your interested in exploring Serengeti, please <br>
                      <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                    </ul>
              </div>

            </div>
          </div>
      </section>

		<!-- Footer------------------------------------------------- -->
    
@endsection
