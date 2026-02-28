@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/tarangire-Np-dest-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Mkomazi National Park<i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Mkomazi National Park</h1>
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
                <h3><a href="{{ url('/pages/Mkomazi-national-park') }}">Mkomazi National Park</a></h3>
                <h5>Wilderness Untamed | Rare Wildlife Sanctuary</h5>
                <ul>
                  <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates: $800 to $4,500</strong> (varies by season & package)</li>
                  <li><span><i class="fas fa-campground"></i></span><strong>Exclusive Bush Camps</strong></li>
                  <li><span><i class="fas fa-hotel"></i></span><strong>Luxury Tented Lodges</strong></li>
                  <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit: June–October & January–February</strong></li>
                  <li><span><a href="{{ url('/pages/packages') }}" class="btn btn-primary custom-btn">Plan Your Safari</a></span></li>
                </ul>
              </div>
              <div class="image-container">
                <img src="{{ asset('./images/Destinations/Impala.jpg') }}" alt="Mkomazi National Park: Gerenuk and Beisa Oryx in the savannah" />
              </div>
            </div>
      
            <!-- Overview Section -->
            <div id="overview" class="destination-content fade-in-right">
              <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
              <div class="text">
                <p class="location"><span class="fa fa-map-marker-alt"></span> Northern Tanzania (Kilimanjaro & Tanga Regions) </p>
                <p>Discover <strong>Mkomazi National Park</strong>, a hidden gem in Tanzania’s northern wilderness, where the rugged landscapes of the <strong>Sahel biome</strong> meet the iconic <strong>Tsavo West ecosystem</strong> of Kenya. This transboundary sanctuary is famed for its rare wildlife, including the elegant <strong>gerenuk</strong>, endangered <strong>African wild dogs</strong>, and reintroduced <strong>black rhinoceros</strong>.</p>
                
                <p>With over <strong>450 bird species</strong> and 18 large mammal species, Mkomazi offers an off-the-beaten-path safari experience. Its <strong>semi-arid savannahs</strong>, dotted with acacia and commiphora trees, create a striking backdrop for photography and adventure. The park’s <strong>Umba River</strong> shelters rare colobus monkeys, while its vast plains host massive herds of <strong>Beisa oryx</strong>—one of Tanzania’s last strongholds for this majestic antelope.</p>
          
                <p>We craft immersive safaris with expert guides, private 4x4 vehicles, and stays at eco-friendly lodges. Whether you’re tracking rhinos in the <strong>Mkomazi Rhino Sanctuary</strong> or marveling at Kilimanjaro’s distant peaks, we ensure an unforgettable journey into Africa’s wild heart.</p>
                    
                <div class="image-container">
                  <img src="{{ asset('./images/Destinations/An-adult-black-rhino-at-Mkomazi-National-Park-Tanzania.jpg') }}" alt="Mkomazi National Park: Sunset over acacia woodlands" />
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
                            <p><i class="fas fa-car"></i> <strong>Game Drives:</strong> Spot rare species like gerenuk, Beisa oryx, and wild dogs on day/night drives across the park’s diverse habitats.</p>
                          </li>
                          <li>
                            <p><i class="fas fa-paw"></i> <strong>Rhino Tracking:</strong> Join rangers in the <strong>Mkomazi Rhino Sanctuary</strong> to observe critically endangered black rhinos (permit required).</p>
                          </li>
                          <li>
                            <p><i class="fas fa-dove"></i> <strong>Birdwatching:</strong> Seek endemic species like the <strong>vulturine guineafowl</strong> and migratory birds along the Umba River.</p>
                          </li>
                          <li>
                            <p><i class="fas fa-hiking"></i> <strong>Walking Safaris:</strong> Explore the bush on foot with armed guides, learning tracking skills and plant medicinal uses.</p>
                          </li>
                          <li>
                            <p><i class="fas fa-camera"></i> <strong>Photography Expeditions:</strong> Capture the park’s stark beauty—golden savannahs, ancient baobabs, and wildlife against Kilimanjaro’s silhouette.</p>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <!-- Quote Button -->
                  <div class="quote-section">
                    <span class="quote-text">Ready to explore Mkomazi’s rare wildlife?</span><br>
                    <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Customize Your Safari</a>
                  </div>
                </div>
              </div>
            </div>
      
            <!-- How To Get There Section -->
            <div id="get_there" class="destination-content fade-in-right">
              <h2><i class="fa fa-location-dot pr-2"></i>How To Get There</h2>
              <div id="special-activities" class="content-section">
                <div class="tour-details">
                  <div class="tour-info">
                    <div class="trip-header-container">
                      <div class="trip-details">
                        <div class="text">
                          <ul class="trip-list">
                            <li>
                              <p><i class="fas fa-plane"></i> <strong>By Air:</strong> Fly into <strong>Kilimanjaro International Airport (JRO)</strong> or <strong>Moshi Airport</strong>. Charter flights land at <strong>Zange Airstrip</strong> (30 mins to park HQ).</p>
                            </li>
                            <li>
                              <p><i class="fas fa-car"></i> <strong>By Road:</strong> 
                                <ul>
                                  <li><strong>From Moshi:</strong> 2.5-hour drive (120 km) via the B1 highway.</li>
                                  <li><strong>From Arusha:</strong> 4-hour drive (200 km) through scenic Same District.</li>
                                </ul>
                              </p>
                            </li>
                          </ul>
                          <!-- Map -->
                          <h5>Mkomazi National Park Location</h5>
                          <!-- Replace the existing map-card div with this: -->
                            <div class="map-card">
                                  <iframe 
                                  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.23456789!2d38.1234567!3d-4.1234567!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNMKwMDcnMjQuNiJTIDM4wrAwNyc0Mi4xIkU!5e1!3m2!1sen!2stz!4v1234567890123!5m2!1sen!2stz" 
                                  width="100%" 
                                  height="300" 
                                  style="border:0;" 
                                  allowfullscreen="" 
                                  loading="lazy" 
                                  referrerpolicy="no-referrer-when-downgrade"
                                  ></iframe>
                            </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
      
            <!-- Where To Stay Section -->
            <div id="stay" class="destination-content fade-in-right">
              <h2><i class="fa fa-bed pr-2"></i>Where To Stay</h2>
              <div id="special-activities">
                <div class="tour-details">
                  <div class="tour-info">
                    <div class="trip-header-container">
                      <div class="trip-details">
                        <ul class="trip-list">
                          <li>
                            <p><i class="fas fa-campground"></i> <strong>Bush Camps:</strong> 
                              <strong>Babu’s Camp</strong> offers rustic luxury with solar-powered tents and guided walks.
                            </p>
                          </li>
                          <li>
                            <p><i class="fas fa-hotel"></i> <strong>Lodges & Tented Camps:</strong> 
                              <ul>
                                <li><strong>Mkomazi Retreat:</strong> Eco-friendly tents with views of the Usambara Mountains.</li>
                                <li><strong>Serengeti Safari Camp (Mobile):</strong> Seasonal luxury camp for intimate wildlife encounters.</li>
                              </ul>
                            </p>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <!-- Quote Button -->
                  <div class="quote-section">
                    <span class="quote-text">Need help choosing the best lodge?</span><br>
                    <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Get Expert Advice</a>
                  </div>
                </div>
              </div>
            </div>
      
            <!-- Best Time to Visit Section -->
            <div id="best-time" class="destination-content fade-in-right">
              <h2><i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
              <ul>
                <p>Mkomazi’s <strong>semi-arid climate</strong> makes wildlife viewing excellent year-round, but timing enhances specific experiences:</p>
                <li><span><i class="fas fa-sun"></i></span><strong>June–October (Dry Season):</strong> 
                  <p>Best for wildlife spotting as animals gather at waterholes. Cooler temperatures (20–28°C).</p>
                </li>
                <li><span><i class="fas fa-leaf"></i></span><strong>January–February (Short Dry Spell):</strong> 
                  <p>Ideal for birding and photography with lush landscapes post-rains.</p>
                </li>
                <li><span><i class="fas fa-umbrella"></i></span><strong>November–December & March–May (Rainy Seasons):</strong> 
                  <p>Fewer tourists; migratory birds arrive. Some roads may be impassable.</p>
                </li>
                <li> 
                  <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Your Ideal Season</a></span>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </section>

		<!-- Footer------------------------------------------------- -->
    
@endsection
