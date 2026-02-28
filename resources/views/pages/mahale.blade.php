@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/mahale-dest-hero.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Places-To-Visit-in-Tanzania') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Mahale Mountains <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Mahale Mountains</h1>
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
                  <h3><a href="{{ url('/pages/mahale-mountains-chimpanzee') }}">Mahale Mountains | Chimpanzee Paradise</a></h3>
                  <h5>Kigoma (Start & End)</h5>
                  <ul>
                      <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $1,500 to $6,000</strong></li>
                      <li><span><i class="fas fa-campground"></i></span><strong>Camping Available</strong></li>
                      <li><span><i class="fas fa-hotel"></i></span><strong>Lodges Available</strong></li>
                      <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : MAY to OCTOBER</strong></li>
                      <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
                  </ul>
              </div>
              <div class="image-container">
                  <img
                      src="{{ asset('./images/Destinations/mahale-np-ov.jpg') }}"
                      alt="Mahale Mountains Chimpanzee Paradise in Kigoma, Tanzania"
                  />
              </div>
          </div>

          <!-- Overview Section -->
          <div id="overview" class="destination-content fade-in-right">
              <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
              <div class="text">
                  <p class="location"><span class="fa fa-map-marker-alt"></span> Kigoma, Tanzania</p>
                  <p>Explore the wild beauty of <strong>Mahale Mountains National Park</strong>, home to one of the largest populations of chimpanzees in Africa. This remote paradise offers stunning scenery, with lush forests and the crystal-clear waters of <strong>Lake Tanganyika</strong> as your backdrop.</p>
                  <p>Trek through the jungle to observe chimpanzees in their natural habitat, a rare and unforgettable experience. The park is also home to hippos, crocodiles, and colorful birds, making it a must-visit for nature lovers and wildlife enthusiasts.</p>
                  <p>For us, your safety and comfort are our priority. With expert guides, well-maintained trails, and premium accommodations, we ensure your Mahale Mountains adventure is unforgettable. Whether you’re a wildlife enthusiast, a photographer, or simply seeking tranquility, Mahale Mountains has something for everyone.</p>
                  <div class="image-container">
                      <img
                          src="{{ asset('./images/Destinations/mahale-np-desc.jpg') }}"
                          alt="Chimpanzees in Mahale Mountains National Park, Tanzania"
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
                                              <i class="fas fa-hiking"></i> <strong>Chimpanzee Trekking:</strong> Embark on a guided trek through the jungle to observe chimpanzees in their natural habitat. This rare and intimate experience is the highlight of any visit to Mahale Mountains.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-binoculars"></i> <strong>Wildlife Spotting:</strong> Spot other wildlife like hippos, crocodiles, and a variety of bird species. The park is a haven for nature lovers and wildlife enthusiasts.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of the park’s landscapes, wildlife, and chimpanzees. Mahale Mountains offers endless opportunities for breathtaking photography.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-dove"></i> <strong>Bird Watching:</strong> With over 300 bird species, Mahale Mountains is a birdwatcher’s paradise. Spot rare species like the African fish eagle and the palm-nut vulture.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-water"></i> <strong>Lake Tanganyika Activities:</strong> Enjoy swimming, kayaking, or boat rides on the crystal-clear waters of Lake Tanganyika, the world’s second-deepest lake.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-campground"></i> <strong>Camping:</strong> Spend a night under the stars near the lake or in the forest, surrounded by the sounds of nature.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-users"></i> <strong>Cultural Visits:</strong> Visit nearby villages to learn about local traditions, customs, and daily life. Participate in cultural activities and enjoy traditional dances.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-leaf"></i> <strong>Nature Walks:</strong> Take guided nature walks through the lush forests, learning about the unique flora and fauna of Mahale Mountains.
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to explore Mahale Mountains?</span><br>
                          <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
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
                                                  <i class="fas fa-plane"></i> 
                                                  <strong>Flights to Mahale Mountains:</strong>
                                                  The easiest way to reach Mahale Mountains National Park is by flying into <strong>Kigoma Airport</strong>, followed by a boat transfer to the park.
                                              </p>
                                          </li>
                                          <li>
                                              <p>
                                                  <i class="fas fa-ship"></i>
                                                  <strong>Boat Transfers:</strong>
                                                  For a scenic journey, travel to Mahale Mountains by boat from Kigoma, a 2-3 hour ride across the crystal-clear waters of Lake Tanganyika. Our professional guides will ensure a comfortable and informative trip.
                                              </p>
                                          </li>
                                      </ul>
                                      <!-- -----Map of Location Here----- -->
                                      <h5>Routes to Mahale Mountains National Park, Tanzania</h5>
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
                                              <i class="fas fa-campground"></i> 
                                              <strong>Lakeside Camping:</strong> 
                                              Experience the magic of Mahale Mountains with guided camping safaris. Sleep under the stars, surrounded by the sounds of the forest and lake.
                                          </p>
                                      </li>
                                      <li>
                                          <p>
                                              <i class="fas fa-hotel"></i> 
                                              <strong>Lodges and Camps:</strong> 
                                              Choose from a range of accommodations, each offering unique experiences:
                                              <ul>
                                                  <li><strong>Greystoke Mahale:</strong> A luxury camp offering stunning views of Lake Tanganyika and easy access to chimpanzee trekking.</li>
                                                  <li><strong>Mahale Mountains Lodge:</strong> A boutique lodge located in the heart of the park, offering a serene and immersive experience.</li>
                                              </ul>
                                          </p>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <!-- Quote Button -->
                      <div class="quote-section">
                          <span class="quote-text">Ready to explore Mahale Mountains?</span><br>
                          <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for A Quote</a>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Best Time to Visit Section -->
          <div id="best-time" class="destination-content fade-in-right">
              <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
              <ul>
                  <p>The best time to visit Mahale Mountains is during the <strong>dry season (May to October)</strong>, when the weather is pleasant, and chimpanzee trekking is at its best. The <strong>green season (November to April)</strong> offers lush landscapes and is perfect for birdwatching and enjoying the park’s serene beauty.</p>
                  <li><span><i class="fas fa-sun"></i></span>
                      <strong>May – October:</strong>
                      <p>The dry season is ideal for chimpanzee trekking, with clear skies and comfortable temperatures.</p>
                  </li>
                  <li><span><i class="fas fa-paw"></i></span>
                      <strong>November – April:</strong>
                      <p>The green season transforms the park into a lush paradise, perfect for nature lovers and photographers.</p>
                  </li>
                  <li> If you're interested in exploring Mahale Mountains, please <br>
                    <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Ask for a Quote</a></span></li>
              </ul>
          </div>
      </div>
  </div>
</section>

		<!-- Footer------------------------------------------------- -->
        
@endsection
