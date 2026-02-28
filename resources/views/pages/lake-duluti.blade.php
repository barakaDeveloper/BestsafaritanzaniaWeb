@extends('layouts.app')

@section('content')

<!-- END nav -->

<section class="hero-wrap-dest hero-wrap-2-dest  destination-list-hero" style="background-image: url('images/Destinations/lake-duluti-day-trip-bg.jpg'); height: 418px;">
  <div class="overlay-per-destination"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
      <div class="col-md-9 ftco-animate pb-5 text-center">
         <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Tanzania-Day-Tour') }}">Day Trips<i class="fa fa-chevron-right"></i></a></span> <span>Lake Duluti <i class="fa fa-chevron-right"></i></span></p>
         <h1 class="bread">Lake Duluti</h1>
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
                     <h3><a href="{{ url('/pages/lake-duluti-adventure') }}">Lake Duluti | Nature Walk & Canoeing Adventure</a></h3>
                     <h5>Arusha, Tanzania</h5>
                     <ul>
                         <li><span><i class="fas fa-money-bill"></i></span><strong>Price Rates : $80 to $200</strong></li>
                         <li><span><i class="fas fa-hiking"></i></span><strong>Nature Walk & Canoeing</strong></li>
                         <li><span><i class="fas fa-hotel"></i></span><strong>Nearby Lodges Available</strong></li>
                         <li><span><i class="fas fa-calendar"></i></span><strong>Best time to visit : JUNE to OCTOBER</strong></li>
                         <li><span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a></span></li>
                     </ul>
                 </div>
                 <div class="image-container">
                     <img
                         src="{{ asset('./images/Destinations/Lake-duluti-day-trip-desc.jpg') }}"
                         alt="Lake Duluti, Nature Walk & Canoeing Adventure in Arusha, Tanzania"
                     />
                 </div>
             </div>
 
             <!-- Overview Section -->
             <div id="overview" class="destination-content fade-in-right">
                 <h2><span><i class="fas fa-info-circle pr-2"></i>Overview</span></h2>
                 <div class="text">
                     <p class="location"><span class="fa fa-map-marker-alt"></span> Arusha, Tanzania</p>
                     <p><strong>Lake Duluti</strong> is a breathtaking crater lake nestled on the outskirts of Arusha, Tanzania. Surrounded by lush forests and teeming with birdlife, this serene destination offers an escape from the bustling city, making it a perfect spot for nature lovers and adventure seekers alike.</p>
                     <p>A guided nature walk around the lake allows visitors to immerse themselves in the beauty of the dense forest, home to exotic birds, small mammals, and breathtaking scenery. The trail is peaceful and ideal for photographers, birdwatchers, and those looking to reconnect with nature.</p>
                     <p>For a more immersive experience, canoeing on Lake Duluti is a must-try activity. Glide across the calm, glassy waters in a traditional canoe while enjoying panoramic views of Mount Meru in the distance. The lake is known for its rich biodiversity, and while paddling, you might spot eagles, kingfishers, and even monitor lizards sunbathing along the shores.</p>
                     <p>Whether you prefer a tranquil nature walk, an adventurous canoeing trip, or simply a quiet moment by the water, Lake Duluti offers a rejuvenating experience for all visitors. The best time to visit is during the dry season, from June to October, when the weather is perfect for outdoor activities.</p>
                     <p>With its unspoiled beauty, wildlife encounters, and relaxing atmosphere, Lake Duluti is truly a hidden gem of Arusha, providing a memorable half-day retreat into nature.</p>
                     <div class="image-container">
                         <img
                             src="{{ asset('./images/Destinations/lake-duluti-canoeing-ov.webp') }}"
                             alt="Canoeing on Lake Duluti, Tanzania"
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
                                                 <i class="fas fa-hiking"></i> <strong>Nature Walks:</strong> Embark on a guided nature walk around the lake, exploring the lush forest and spotting exotic birds and small mammals.
                                             </p>
                                         </li>
                                         <li>
                                             <p>
                                                 <i class="fas fa-ship"></i> <strong>Canoeing:</strong> Glide across the calm waters of Lake Duluti in a traditional canoe, enjoying panoramic views of Mount Meru and spotting wildlife along the shores.
                                             </p>
                                         </li>
                                         <li>
                                             <p>
                                                 <i class="fas fa-camera"></i> <strong>Photography:</strong> Capture stunning shots of the lake, forest, and wildlife, including eagles, kingfishers, and monitor lizards.
                                             </p>
                                         </li>
                                         <li>
                                             <p>
                                                 <i class="fas fa-binoculars"></i> <strong>Bird Watching:</strong> Spot over 130 bird species that inhabit the area, making it a paradise for birdwatchers.
                                             </p>
                                         </li>
                                         <li>
                                             <p>
                                                 <i class="fas fa-leaf"></i> <strong>Forest Exploration:</strong> Learn about the local flora and fauna on guided walks through the dense forest surrounding the lake.
                                             </p>
                                         </li>
                                         <li>
                                             <p>
                                                 <i class="fas fa-sun"></i> <strong>Relaxation:</strong> Unwind by the lakeside, soaking in the peaceful atmosphere and enjoying the serene beauty of the surroundings.
                                             </p>
                                         </li>
                                         <li>
                                             <p>
                                                 <i class="fas fa-utensils"></i> <strong>Picnic Lunch:</strong> Enjoy a picnic lunch by the lake, surrounded by nature and the soothing sounds of the forest.
                                             </p>
                                         </li>
                                         <li>
                                             <p>
                                                 <i class="fas fa-users"></i> <strong>Group Activities:</strong> Bring friends or family and enjoy a day of nature walks, canoeing, and relaxation.
                                             </p>
                                         </li>
                                     </ul>
                                 </div>
                             </div>
                         </div>
                         <!-- Quote Button -->
                         <div class="quote-section">
                             <span class="quote-text">Ready to explore Lake Duluti?</span><br>
                             <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a>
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
                                                     <i class="fas fa-car"></i> 
                                                     <strong>Road Transfers:</strong>
                                                     The easiest way to reach Lake Duluti is by road from Arusha. The journey takes approximately 30 minutes, offering scenic views of the Tanzanian countryside.
                                                 </p>
                                             </li>
                                             <li>
                                                 <p>
                                                     <i class="fas fa-bus"></i>
                                                     <strong>Guided Tours:</strong>
                                                     Join a guided half-day trip from Arusha, which includes transportation, a guide, and activities like nature walks and canoeing. Our professional guides will ensure a comfortable and informative trip.
                                                 </p>
                                             </li>
                                         </ul>
                                         <!-- -----Map of Location Here----- -->
                                         <h5>Routes to Lake Duluti, Tanzania</h5>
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
                                                 <i class="fas fa-hotel"></i> 
                                                 <strong>Nearby Lodges:</strong> 
                                                 Choose from a range of accommodations in Arusha, each offering unique experiences:
                                                 <ul>
                                                     <li><strong>Arusha Coffee Lodge:</strong> A cozy lodge located close to Lake Duluti, offering easy access and a relaxing atmosphere.</li>
                                                     <li><strong>Mount Meru Hotel:</strong> A luxury hotel in Arusha, perfect for travelers looking for a more upscale stay.</li>
                                                 </ul>
                                             </p>
                                         </li>
                                         <li>
                                             <p>
                                                 <i class="fas fa-campground"></i> 
                                                 <strong>Camping:</strong> 
                                                 For a more adventurous experience, consider camping near Lake Duluti. Enjoy a night under the stars, surrounded by the sounds of nature.
                                             </p>
                                         </li>
                                     </ul>
                                 </div>
                             </div>
                         </div>
                         <!-- Quote Button -->
                         <div class="quote-section">
                             <span class="quote-text">Ready to explore Lake Duluti?</span><br>
                             <a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a>
                         </div>
                     </div>
                 </div>
             </div>
 
             <!-- Best Time to Visit Section -->
             <div id="best-time" class="destination-content fade-in-right">
                 <h2><a href="{{ asset('#sidebar') }}" class="back-link"> <i class="fa fa-calendar-alt pr-2"></i>Best Time to Visit</h2>
                 <ul>
                     <p>The best time to visit Lake Duluti is during the <strong>dry season (June to October)</strong>, when the weather is pleasant, and outdoor activities are at their best. The <strong>green season (November to May)</strong> offers lush landscapes and is perfect for birdwatching and enjoying the lake’s serene beauty.</p>
                     <li><span><i class="fas fa-sun"></i></span>
                         <strong>June – October:</strong>
                         <p>The dry season is ideal for nature walks, canoeing, and photography, with clear skies and comfortable temperatures.</p>
                     </li>
                     <li><span><i class="fas fa-paw"></i></span>
                         <strong>November – May:</strong>
                         <p>The green season transforms the area into a lush paradise, perfect for nature lovers and photographers.</p>
                     </li>
                     <li> If you're interested in exploring Lake Duluti, please <br>
                        <span><a href="{{ url('/pages/booking') }}" class="btn btn-primary custom-btn">Book Now</a></span></li>
                 </ul>
             </div>      
         </div>
     </div>
 
     <!-- Related Trips Section -->
     <div id="related-trips" class=" container fade-in-right">

        <h3 class="related-trips-title fade-in-right text-bold mb-5" ><strong>Related Trips To Lake Duluti</strong></h3>
         <div class="col-md-4 page-1-package">
						<div class="project-wrap">
							<a href="{{ url('/pages/1-Day-Lake-Duluti-trip') }}" target="_blank"  class="img" style="background-image: url(../images/Destinations/lake-duluti-daytrip.jpg);">
								<span class="price">$250/person</span>
							</a>
							<div class="text p-4">
								<span class="days">Full-Day Adventure</span>
								<h3  style="font-weight: 700; margin-bottom: 15px;"><a href="{{ url('/pages/1-Day-Lake-Duluti-trip') }}" target="_blank" > 1-Day Tour of Lake Duluti | Canoeing & Nature Walk </a></h3>
								<p class="star">
											<span class="fa fa-star"></span>
											<span class="fa fa-star"></span>
											<span class="fa fa-star"></span>
											<span class="fa fa-star"></span>
											<span class="fa fa-star"></span><br>
											<span>5/5 (55 Reviews)</span>
										</p>
								<p class="location"><span class="fa fa-map-marker-alt"></span> Arusha / Moshi (Starts & Ends)</p>
								<ul class="mb-4">
									<li><span class="fas fa-camera"></span> Photography Available</li>
								</ul>
                            <span><a href="{{ url('/pages/1-Day-Lake-Duluti-trip') }}" target="_blank"  class="btn btn-primary custom-btn mt-4">Read more</a></span>
						</div>
					</div>
			</div>
     </div>

 </section>

		<!-- Footer------------------------------------------------- -->
		
@endsection
