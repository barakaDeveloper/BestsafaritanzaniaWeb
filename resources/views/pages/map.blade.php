@extends('layouts.app')

@section('content')

    <!-- END nav -->
    
    <section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/Serengeti_sunset-bg.jpg'); height: 418px;">
      <div class="overlay-per-destination"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
          <div class="col-md-9 ftco-animate pb-5 text-center">
             <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/destination') }}">Destinations <i class="fa fa-chevron-right"></i></a></span> <span>Serengeti National Park<i class="fa fa-chevron-right"></i></span></p>
             <h1 class="bread">Serengeti National Park</h1>
         </div>
     </div>
    </div>
    </section>
    <section>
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
            <div class="main-content" id="mainContent">
                <!-- Default content (summary) -->
                <div class="destination-content active" id="summary">
                    <div class="text">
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
                        <img src="{{ asset('./images/Destinations/serengeti-dest.jpeg') }}" alt="Serengeti Safari" />
                    </div>
                </div>
    
                <!-- Overview Section -->
                <div class="destination-content" id="overview">
                    <div class="content-section zoom-in">
                        <h2><a href="{{ asset('#sidebar') }}" class="back-link"><span><i class="fas fa-info-circle pr-2"></i></span>Overview</a></h2>
                        <div class="text">
                            <p class="location"><span class="fa fa-map-marker-alt"></span> Arusha (Starts), Serengeti (End) </p>
                            <p>Experience the breathtaking <strong>Serengeti National Park</strong>, home of the Great Migration Safari. Located in northern Tanzania, covering an area of 14,750 square kilometers, this world-renowned park is home to one of nature’s most incredible spectacles—the <strong>Great Migration</strong>, where millions of wildebeest, zebras, and gazelles embark on their annual journey across the plains in search of greener pastures.</p>
                            <p>Beyond the migration, the Serengeti offers a diverse range of wildlife, including the <strong>Big Five</strong>—lion, leopard, elephant, buffalo, and rhinoceros—along with cheetahs, giraffes, and over 500 bird species. From endless savannas to scenic riverine forests, the Serengeti is a photographer's dream and a wildlife enthusiast's paradise.</p>
                            <p>For us, your safety and comfort are our priority. With expert guides, well-maintained vehicles, and premium accommodations, you’ll enjoy every moment of your adventure in the Serengeti. Whether you prefer camping under the stars or relaxing in luxury lodges, our customized itineraries ensure a seamless experience that leaves you with unforgettable memories.</p>
                            <div class="image-container">
                                <img src="{{ asset('./images/Destinations/serengeti-cheetah-dest.jpg') }}" alt="Serengeti Safari" />
                            </div>
                        </div>
                    </div>
                </div>
    
                <!-- Things To Do Section -->
                <div class="destination-content" id="things">
                    <div class="content-section zoom-in">
                        <h2><a href="{{ asset('#sidebar') }}" class="back-link"><span><i class="fas fa-list-ul pr-2"></i></span>Things To Do</a></h2>
                        <div class="text">
                            <p>Here are some of the top activities you can enjoy in Serengeti National Park:</p>
                            <ul>
                                <li><strong>Game Drives:</strong> Explore the park's diverse ecosystems and spot the Big Five.</li>
                                <li><strong>Hot Air Balloon Safaris:</strong> Witness the Serengeti from above at sunrise.</li>
                                <li><strong>Bird Watching:</strong> Discover over 500 bird species in their natural habitat.</li>
                                <li><strong>Cultural Tours:</strong> Visit local Maasai villages and learn about their traditions.</li>
                            </ul>
                        </div>
                    </div>
                </div>
    
                <!-- How To Get There Section -->
                <div class="destination-content" id="get_there">
                    <div class="content-section zoom-in">
                        <h2><a href="{{ asset('#sidebar') }}" class="back-link"><span><i class="fas fa-location-dot pr-2"></i></span>How To Get There</a></h2>
                        <div class="text">
                            <p>You can reach Serengeti National Park by flight, road, or guided safari. Here are the main options:</p>
                            <ul>
                                <li><strong>Flights:</strong> Fly into Kilimanjaro International Airport (JRO) or Arusha Airport (ARK), then take a domestic flight to Seronera Airstrip.</li>
                                <li><strong>Road:</strong> Drive from Arusha or Moshi, passing through the Ngorongoro Conservation Area.</li>
                                <li><strong>Guided Safaris:</strong> Book a guided 4x4 Jeep safari for a seamless experience.</li>
                            </ul>
                            <h5>Routes to Serengeti National Park, Tanzania</h5>
                            <div class="map-card">
                                <div id="map"></div>
                            </div>
                        </div>
                    </div>
                </div>
    
                <!-- Where To Stay Section -->
                <div class="destination-content" id="stay">
                    <div class="content-section zoom-in">
                        <h2><a href="{{ asset('#sidebar') }}" class="back-link"><span><i class="fas fa-bed pr-2"></i></span>Where To Stay</a></h2>
                        <div class="text">
                            <p>Choose from a variety of accommodations in Serengeti National Park:</p>
                            <ul>
                                <li><strong>Luxury Lodges:</strong> Enjoy world-class amenities and stunning views.</li>
                                <li><strong>Tented Camps:</strong> Experience the thrill of camping in the wild.</li>
                                <li><strong>Budget Options:</strong> Affordable accommodations for budget travelers.</li>
                            </ul>
                        </div>
                    </div>
                </div>
    
                <!-- Best Time to Visit Section -->
                <div class="destination-content" id="best-time">
                    <div class="content-section zoom-in">
                        <h2><a href="{{ asset('#sidebar') }}" class="back-link"><span><i class="fas fa-calendar-alt pr-2"></i></span>Best Time to Visit</a></h2>
                        <div class="text">
                            <p>The best time to visit Serengeti National Park is during the dry season (July to October). During this period:</p>
                            <ul>
                                <li><strong>Wildlife Viewing:</strong> Animals gather around water sources, making them easier to spot.</li>
                                <li><strong>Great Migration:</strong> Witness the dramatic river crossings in the northern Serengeti.</li>
                                <li><strong>Weather:</strong> Clear skies and pleasant temperatures make for ideal safari conditions.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
@endsection
