@extends('layouts.app')

@section('content')

	<!-- END nav -->
		<section class="hero-wrap-dest hero-wrap-2-dest destination-list-hero">
	<div class="hero-wrap js-fullheight" style="background-image: url('images/HERO.webp'); height: 418px;">
		<div class="overlay"></div>
		<div class="container">
			<div class="row no-gutters slider-text js-fullheight align-items-center" data-scrollax-parent="true">
				<div class="col-md-7 ftco-animate">
					<h1 class="mb-4">Discover the Adventure, Heritage & Wildlife of Tanzania</h1>
					<p class="caps">Travel to the any corner of Tanzania, Your Paradise Awaits!</p>
				</div>
				<a href="{{ asset('video/Serengeti National Park Tanzania_1080p.mp4') }}" class="icon-video popup-vimeo d-flex align-items-center justify-content-center mb-4">
					<span class="fa fa-play"></span>
				</a>
			</div>
		</div>
	</div>
		</section>

			<main>
				<!-- Our services sectiom---------------------------- -->
				<section class="ftco-section services-section">
					<div class="container">
						<div class="row d-flex">
							<div class="col-md-6 order-md-last heading-section pl-md-5 ftco-animate d-flex align-items-center">
								<div class="w-100">
									<span class="subheading">Welcome to <strong>BEST</strong> Safari Tanzania</span>
							    <h2 class="mb-4">It's time to start your adventure</h2>
							    <p>Experience the wonders of Tanzania with BEST Safari Tanzania. Explore the iconic Serengeti, marvel at the Ngorongoro Crater, and relax on Zanzibar's pristine beaches. Whether you’re on a thrilling wildlife safari or soaking up the sun, our tailored adventures promise unforgettable moments.</p>
							    <p>Embark on a journey through Tanzania's diverse landscapes and vibrant cultures. Let BEST Safari Tanzania be your guide to adventure, relaxation, and discovery in one of Africa’s most stunning destinations.</p>
							    <p><a href="{{ url('/pages/packages') }}" class="btn btn-primary py-3 px-4">Search Your Safari</a></p>
								</div>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-md-12 col-lg-6 d-flex align-self-stretch ftco-animate">
										<div class="services services-1 color-1 d-block img">
											<div class="icon d-flex align-items-center justify-content-center"><span><img src="{{ asset('icons/tent.png') }}" alt=""></span></div>
											<div class="media-body">
												<h3 class="heading mb-3">Camping Safari</h3>
												<p>Experience nature's wonders with our immersive outdoor exploration tours.</p>
											</div>
										</div>      
									</div>
									<div class="col-md-12 col-lg-6 d-flex align-self-stretch ftco-animate">
										<div class="services services-1 color-2 d-block img">
											<div class="icon d-flex align-items-center justify-content-center">
											<span> <img src="{{ asset('icons/accomodation.png') }}" alt=""></span>
										</div>
											<div class="media-body">
												<h3 class="heading mb-3">Lodge Safari</h3>
												<p>Discover wildlife up close on our unforgettable Lodge Safaris.</p>
											</div>
										</div>    
									</div>
									<div class="col-md-12 col-lg-6 d-flex align-self-stretch ftco-animate">
										<div class="services services-1 color-3 d-block img">
											<div class="icon d-flex align-items-center justify-content-center"><span><img src="{{ asset('icons/summer-holidays.png') }}" alt=""></span></div>
											<div class="media-body">
												<h3 class="heading mb-3">Zanzibar Safari</h3>
												<p>Discover the best of adventure with our exclusive Zanzibar Safaris.</p>
											</div>
										</div>      
									</div>
									<div class="col-md-12 col-lg-6 d-flex align-self-stretch ftco-animate">
										<div class="services services-1 color-4 d-block img">
											<div class="icon d-flex align-items-center justify-content-center"><span><img src="{{ asset('icons/hiking.png') }}" alt=""></span></div>
											<div class="media-body">
												<h3 class="heading mb-3">Hiking Safari</h3>
												<p>Challenge yourself and discover the thrill of summiting majestic peaks.</p>
											</div>
										</div>      
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>
		
					<!-- destinations carousel---------------------------- -->
				<section class="ftco-section img ftco-select-destination">
					<div class="container">
						<div class="row justify-content-center pb-4">
							<div class="col-md-12 heading-section text-center ftco-animate">
								<span class="subheading">Unforgettable Places</span>
								<h2 class="mb-4">Most popular destinations in Tanzania</h2>
							</div>
						</div>
					</div>
					<div class="container container-2">
						<div class="row">
							<div class="col-md-12">
								<div class="carousel-destination owl-carousel ftco-animate">
									<div class="item">
										<div class="project-destination">
											<a href="{{ url('/pages/Serengeti-National-Park') }}" class="img" style="background-image: url(placesmages/serengeti-great-migration.jpeg);">
												<!-- <div class="text">
													<h3>Arusha National Park</h3>	
												</div> -->
												<span>
													<h5>Serengeti N. Park</h5>
												<p>A Home  of Great Migration and Wildlife
													<img src="{{ asset('icons/arrow.png') }}" alt="arrow icon" class="arrow-img">
												</p>
													<p class="explore-more">
													  EXPLORE MORE >>
													</p>
												  </span>
											</a>
										</div>
									</div>
									<div class="item">
										<div class="project-destination">
											<a href="{{ url('/pages/Arusha-National-Park') }}" class="img" style="background-image: url(placesmages/Arusha-National.jpg);">
												<!-- <div class="text">
													<h3>Arusha National Park</h3>	
												</div> -->
												<span>
													<h5>Arusha National Park</h5>
												<p>A Symphony of Wildlife and Nature
													<img src="{{ asset('icons/arrow.png') }}" alt="arrow icon" class="arrow-img">
												</p>
													<p class="explore-more">
													  EXPLORE MORE >>
													</p>
												  </span>
											</a>
										</div>
									</div>
									<div class="item">
										<div class="project-destination">
											<a href="{{ url('/pages/Zanzibar-holiday') }}" class="img" style="background-image: url(placesmages/zanzibar-place.jpg);">
												<!-- <div class="text">
													<h3>Zanzibar Summer Tour</h3>
													
												</div> -->
												<span>
													<h5>Zanzibar Summer Tour</h5>
													<p> Paradise of Zanzibar on summer tour
														<img src="{{ asset('icons/arrow.png') }}" alt="arrow icon" class="arrow-img">
													</p>
													<p class="explore-more">
													  EXPLORE MORE >>
													</p>
												  </span>
											</a>
										</div>
									</div>
									<div class="item">
										<div class="project-destination">
											<a href="{{ url('/pages/ngorongoro-crater') }}" class="img" style="background-image: url(placesmages/Ngorongoro-Crater.jpeg);">
												<!-- <div class="text">
													<h3>Ngorongoro Crater </h3>
													
												</div> -->
												<span>
													<h5>Ngorongoro Crater </h5>
												<p>
													Famed for the Crater offers stunning views.
													<img src="{{ asset('icons/arrow.png') }}" alt="arrow icon" class="arrow-img">
												</p>
													<p class="explore-more">
													  EXPLORE MORE >>
													</p>
												  </span>	
											</a>
										</div>
									</div>
									<div class="item">
										<div class="project-destination">
											<a href="{{ url('/pages/lake-manyara') }}" class="img" style="background-image: url(placesmages/Lake-Manyara.jpg);">
												<!-- <div class="text">
													<h3>Lake Manyara National Park</h3>
												</div> -->
												<span>
													<h5>Lake Manyara N. Park</h5>
													<p>
													Serene beauty of Lake Manyara
													<img src="{{ asset('icons/arrow.png') }}" alt="arrow icon" class="arrow-img">
													</p>
													<p class="explore-more">
													  EXPLORE MORE >>
													</p>
												  </span>	
											</a>
										</div>
									</div>
									<div class="item">
										<div class="project-destination">
											<a href="{{ url('/pages/Mountain-kilimanjaro') }}" class="img" style="background-image: url(placesmages/kilimanjaro.webp);">
												<!-- <div class="text">
													<h3>Mt Kilimanjaro</h3>
													
												</div> -->
												<span>
													<h5>Mt Kilimanjaro</h5>
													<p>
														Experience the highest peak in Africa
													<img src="{{ asset('icons/arrow.png') }}" alt="arrow icon" class="arrow-img">
													</p>
													<p class="explore-more">
													  EXPLORE MORE >>
													</p>
												  </span>	
											</a>
										</div>
									</div>
									<div class="item">
										<div class="project-destination">
											<a href="{{ url('/pages/Mikumi-National-Park') }}" class="img" style="background-image: url(placesmages/mikumi-national-park2.jpeg);">
												<!-- <div class="text">
													<h3>Mikumi National Park </h3>
			
												</div> -->
												<span>
													<h5>Mikumi National Park </h5>
													<p>
														Discover the beauty of Mikumi National Park
													<img src="{{ asset('icons/arrow.png') }}" alt="arrow icon" class="arrow-img">
													</p>
													<p class="explore-more">
													  EXPLORE MORE >>
													</p>
												  </span>	
											</a>
										</div>
									</div>
								</div>
								<div class="carousel-navigation">
									<button class="carousel-prev"><i class="fa-solid fa-arrow-left"></i></button>
									<button class="carousel-next"><i class="fa-solid fa-arrow-right"></i></button>
								  </div>
							</div>
						</div>
					</div>
				<!-- <div class="exprole">
					<span><img src="{{ asset('images/tanzania-map.jpg') }}" class="travel-icon" alt=""></span>
					<h3>Ready to adventure and enjoy nature</h3>
					<div class="exprole-more">
						<a href="{{ url('/pages/booking') }}">Book Now</a>
					</div>
				</div> -->
				</section>
				
					<!-- Pckage safari carousel---------------------------- -->
				<section class="ftco-section">
					<div class="container">
						<div class="row justify-content-center pb-4">
							<div class="col-md-12 heading-section text-center ftco-animate">
								<span class="subheading">Safari Tour Packages</span>
								<h2 class="mb-4">Favorite and popular Safari Tour Packages in Tanzania</h2>
							</div>
						</div>
						<div class="row">
							<div class="col-md-4 page-1-package">
								<div class="project-wrap">
									<a href="{{ asset('Safari/5-Days-Serengeti-Great-Migration.html ') }}" target="_blank" class="img" style="background-image: url(images/Migration.jpeg);">
										<span class="price">$1,740/person</span>
									</a>
									<div class="text p-4">
										<span class="days">5-Days ( Private ) Tour | 4-Night</span>
										<h3 style="font-weight: 700; margin-bottom: 15px;"><a href="{{ url('/pages/5-Days-Serengeti-Great-Migration') }}" target="_blank">5-Days Serengeti Great Migration | Mara River Crossing Safari</a></h3>
										<p class="star">
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span><br>
													<span>5/5 (86 Reviews)</span>
												</p>
										<p class="location"><span class="fa fa-map-marker-alt"></span> Arusha (Starts)</p>
										<ul class="mb-4">
											<li><span class="fas fa-campground"></span>Camping Available</li>
											<li><span class="fas fa-hotel"></span>Lodges Available</li>
										</ul>
										<span><a href="{{ url('/pages/5-Days-Serengeti-Great-Migration') }}" target="_blank" class="btn btn-primary custom-btn mt-4">Read more</a></span>
									</div>
								</div>
						</div>
							<div class="col-md-4 page-1-package">
								<div class="project-wrap">
									<a href="{{ url('/pages/6-Days-Tarangire-Manyara-Ngorongoro-Lake-Eyasi') }}" target="_blank"  class="img" style="background-image: url(images/Packages-images/ngorongoro-crater-rhino.jpeg);">
										<span class="price">$1,980/person</span>
									</a>
									<div class="text p-4">
										<span class="days">6-Days ( Private ) Tour | 5-Night</span>
										<h3  style="font-weight: 700; margin-bottom: 15px;"><a href="{{ url('/pages/6-Days-Tarangire-Manyara-Ngorongoro-Lake-Eyasi') }}" target="_blank" >6-Days Tarangire, Manyara, Ngorongoro & Lake Eyasi </a></h3>
										<p class="star">
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span><br>
													<span>5/5 (48 Reviews)</span>
												</p>
										<p class="location"><span class="fa fa-map-marker-alt"></span> Arusha (Starts)</p>
									
										<ul class="mb-4">
											<li><span class="fas fa-campground"></span>Camping Available</li>
											<li><span class="fas fa-hotel"></span>Lodges Available</li>
										</ul>
										 <span><a href="{{ url('/pages/6-Days-Tarangire-Manyara-Ngorongoro-Lake-Eyasi') }}" target="_blank"  class="btn btn-primary custom-btn mt-4">Read more</a></span>
									</div>
								</div>
							</div>
							<div class="col-md-4 page-1-package">
								<div class="project-wrap">
									<a href="{{ url('/pages/4-Days-Tarangire-Serengeti-NgorongoroCrater') }}" target="_blank"  class="img" style="background-image: url(images/Giraffe-in-the-park.jpg);">
										<span class="price">$550/person</span>
									</a>
									<div class="text p-4">
										<span class="days">5-Days ( Private ) Tour | 4-Night</span>
										<h3  style="font-weight: 700; margin-bottom: 15px;"><a href="{{ url('/pages/4-Days-Tarangire-Serengeti-NgorongoroCrater') }}" target="_blank" >5-Days Iconic Destinations | Tarangire, Serengeti & Ngorongoro Crater</a></h3>
										<p class="star">
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span><br>
													<span>5/5 (53 Reviews)</span>
												</p>
										<p class="location"><span class="fa fa-map-marker-alt"></span> Arusha (Starts)</p>
										<ul class="mb-4">
											<li><span class="fas fa-campground"></span>Camping Available</li>
											<li><span class="fas fa-hotel"></span>Lodges Available</li>
										</ul>
										 <span><a href="{{ url('/pages/4-Days-Tarangire-Serengeti-NgorongoroCrater') }}" target="_blank"  class="btn btn-primary custom-btn mt-4">Read more</a></span>
									</div>
								</div>
							</div>
						 <div class="col-md-4 page-2-package">
								<div class="project-wrap">
									<a href="{{ url('/pages/4-Days-budget-safari-tarangire-ngorongoro') }}" target="_blank" class="img" style="background-image: url(images/Packages-images/4-days-Leopard.jpg);">
										<span class="price">$1,740/person</span>
									</a>
									<div class="text p-4">
										<span class="days">4-Days ( Private ) Tour | 2-Night</span>
										<h3 style="font-weight: 700; margin-bottom: 15px;"><a href="{{ url('/pages/4-Days-budget-safari-tarangire-ngorongoro') }}" target="_blank">4-Days Budget Safari | Tarangire & Ngorongoro Crater</a></h3>
										<p class="star">
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star-half-alt checked"></span><br>
													<span>4.8/5 (29 Reviews)</span>
													
												</p>
										<p class="location"><span class="fa fa-map-marker-alt"></span> Arusha (Starts & Ends)</p>
										<ul class="mb-4">
											<li><span class="fas fa-campground"></span>Camping Available</li>
											<li><span class="fas fa-hotel"></span>Lodges Available</li>
										</ul>
										<span><a href="{{ url('/pages/4-Days-budget-safari-tarangire-ngorongoro') }}" target="_blank" class="btn btn-primary custom-btn mt-4">Read more</a></span>
									</div>
								</div>
						</div>
							
						 <div class="col-md-4 page-2-package">
								<div class="project-wrap">
									<a href="{{ url('/pages/4-Days-serengeri-ngorongoro-joining-safari') }}" target="_blank" class="img" style="background-image: url(images/Packages-images/Lion-serengeti-1.jpg);">
										<span class="price">$798/person</span>
									</a>
									<div class="text p-4">
										<span class="days">4-Days ( Joining ) Tour | 2-Night</span>
										<h3 style="font-weight: 700; margin-bottom: 15px;"><a href="{{ url('/pages/4-Days-serengeri-ngorongoro-joining-safari') }}" target="_blank">4-Days Joining Safari | Serengeti & Ngorongoro Crater</a></h3>
										<p class="star">
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span><br>
													<span>5/5 (39 Reviews)</span>
													
												</p>
										<p class="location"><span class="fa fa-map-marker-alt"></span> Arusha (Starts & Ends)</p>
										<ul class="mb-4">
											<li><span class="fas fa-campground"></span>Camping Available</li>
											<li><span class="fas fa-hotel"></span>Lodges Available</li>
										</ul>
										<span><a href="{{ url('/pages/4-Days-serengeri-ngorongoro-joining-safari') }}" target="_blank" class="btn btn-primary custom-btn mt-4">Read more</a></span>
									</div>
								</div>
						</div>
		
						<div class="col-md-4 page-1-package">
								<div class="project-wrap">
									<a href="{{ url('/pages/1-Day-materuni-waterfalls-kikuletwa-hotspring-trip') }}" target="_blank" class="img" style="background-image: url(images/Destinations/materuni-waterfall-desc.jpg);">
										<span class="price">$ 175/person</span>
									</a>
									<div class="text p-4">
										<span class="days">Full-Day Adventure</span>
										<h3  style="font-weight: 700; margin-bottom: 15px;"><a href="{{ url('/pages/1-Day-materuni-waterfalls-kikuletwa-hotspring-trip') }}" target="_blank"> 1-Day Materuni Waterfalls | Coffee Tour & Hot Spring</a></h3>
										<p class="star">
												<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span><br>
													<span>5/5 (15 Reviews)</span>
												</p>
										<p class="location"><span class="fa fa-map-marker-alt"></span> Arusha/ Moshi (Strarts & Ends)</p>
										<ul class="mb-4">
											<li><span class="fas fa-swimming-pool "></span>Swimming Available</li>
											<li><span class="fas fa-coffee"></span>Coffee Making Process</li>
										</ul>
										 <span><a href="{{ url('/pages/1-Day-materuni-waterfalls-kikuletwa-hotspring-trip') }}" target="_blank" class="btn btn-primary custom-btn mt-4">Read more</a></span>
									</div>
								</div>
						</div>
		
						</div>

						<div class="row justify-content-center pb-4">
							<div class="col-md-12 heading-section text-center ftco-animate">
								<span><a href="{{ url('/pages/Safari-tours-packages') }}" target="_blank" rel="noopener noreferrer" class="px-3 py-2 " style="border-radius: 5px; border: 1px solid #319a29;"> Explore More Safari</a></span>
							</div>
						</div>
					</div>
				</section>	
					   <!-- About us section ----------------------------- -->
				<section class="ftco-section ftco-about ftco-no-pt img">
					<div class="container">
						<div class="row d-flex">
							<div class="col-md-12 about-intro">
								<div class="row">
									<div class="col-md-6 d-flex align-items-stretch">
										<div class="img d-flex w-100 align-items-center justify-content-center about-image" style="background-image:url(placesmages/zanzibar-place.jpg);">
											<div class="col-md d-flex align-items-center justify-content-center">
												<a href="{{ asset('video/Zanzibar Island.mp4') }}" class="icon-video popup-vimeo d-flex align-items-center justify-content-center mb-4">
													<span class="fa fa-play"></span>
												</a>
											</div>
										
										</div>
									</div>
									<div class="col-md-6 pl-md-5 py-5">
										<div class="row justify-content-start pb-3">
											<div class="col-md-12 heading-section ftco-animate">
												<span class="subheading">About Us</span>
												<h2 class="mb-4">Make Your Tour Memorable and Safe With Us</h2>
												<p>
												BEST Safari Tanzania invites you to experience the unparalleled beauty and adventure that Tanzania offers. From the vast plains of the Serengeti to the awe-inspiring Ngorongoro Crater, and the serene beaches of Zanzibar, we curate unforgettable experiences that combine wildlife, culture, and relaxation.Whether you're seeking a thrilling safari adventure or a peaceful retreat by the ocean, BEST Safari Tanzania provides personalized tours that cater to your every desire. Join us in discovering the wonders of Tanzania and let us create memories that will last a lifetime.
		
												</p>
												<p><a href="{{ url('/pages/booking') }}" class="btn btn-secondar px-4 py-3" style="border-radius: 5px; border: 1px solid #319a29;">Book With Us</a></p>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>
		
					<!-- Testimonial---------------------------------------- -->
				<section class="ftco-section testimony-section bg-bottom" style="background-image: url(images/testimonial-bg.jpg);">
					<div class="overlay"></div>
					<div class="container">
						<div class="row justify-content-center pb-4">
							<div class="col-md-7 text-center heading-section heading-section-white ftco-animate">
								<span class="subheading text-white">Testimonial</span>
								<h2 class="mb-4">Tourist Feedback</h2>
							</div>
						</div>
						<div class="row ftco-animate">
							<div class="col-md-12">
								<div class="carousel-testimony owl-carousel">
									<div class="item">
										<div class="testimony-wrap py-4">
											<div class="text">
												<p class="star">
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
												</p>
												<p class="mb-4">Our safari with BEST Safari Tanzania was truly magical. From the Serengeti to Zanzibar, every detail was perfectly planned. A trip of a lifetime.</p>
												<div class="d-flex align-items-center">
													<div class="user-img" style="background-image: url(images/profile_1.jpg)"></div>
													<div class="pl-3">
														<p class="name">Sarah Johnson</p>
														<span class="position">From Uk</span>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="item">
										<div class="testimony-wrap py-4">
											<div class="text">
												<p class="star">
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
												</p>
												<p class="mb-4">BEST Safari Tanzania exceeded our expectations. The wildlife, the landscapes, and the personalized service made it an unforgettable experience. Highly recommend.</p><p class="mb-4">BEST Safari Tanzania exceeded our expectations. The wildlife, the landscapes, and the personalized service made it an unforgettable experience. Highly recommend.</p>
												<div class="d-flex align-items-center">
													<div class="user-img" style="background-image: url(images/profile_5.jpg)"></div>
													<div class="pl-3">
														<p class="name">David J.</p>
														<span class="position">From USA</span>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="item">
										<div class="testimony-wrap py-4">
											<div class="text">
												<p class="star">
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
												</p>
												<p class="mb-4">Incredible journey! The guides were knowledgeable, the lodges were stunning, and the attention to detail was remarkable. Tanzania is breathtaking, and BEST Safari Tanzania made it even better.</p>
												<div class="d-flex align-items-center">
													<div class="user-img" style="background-image: url(images/profile_3.jpg)"></div>
													<div class="pl-3">
														<p class="name">Michael G</p>
														<span class="position">From Germany</span>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="item">
										<div class="testimony-wrap py-4">
											<div class="text">
												<p class="star">
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
												</p>
												<p class="mb-4">BEST Safari Tanzania crafted the perfect itinerary for us. We saw the Big Five, experienced local culture, and relaxed in Zanzibar. A flawless adventure.</p>
												<div class="d-flex align-items-center">
													<div class="user-img" style="background-image: url(images/profile_2.jpg)"></div>
													<div class="pl-3">
														<p class="name">Emily C</p>
														<span class="position">From Spain</span>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="item">
										<div class="testimony-wrap py-4">
											<div class="text">
												<p class="star">
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
													<span class="fa fa-star"></span>
												</p>
												<p class="mb-4">From start to finish, BEST Safari Tanzania took care of everything. We felt safe, well-cared for, and the safari was simply extraordinary. Can’t wait to come back.</p>
												<div class="d-flex align-items-center">
													<div class="user-img" style="background-image: url(images/profile_4.jpg)"></div>
													<div class="pl-3">
														<p class="name">Raymond Jabir</p>
														<span class="position">From Canada</span>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>
		
					<!-- blog----------------------------------------------- -->
		
				<section class="ftco-section">
					<div class="container">
						<div class="row justify-content-center pb-4">
							<div class="col-md-12 heading-section text-center ftco-animate">
								<span class="subheading">Our Blog</span>
								<h2 class="mb-4">Recent Post</h2>
								<p>Stay updated with the latest travel tips, safari adventures, and insights into Tanzania's hidden gems. Dive into our blog to learn more about the culture, wildlife, and experiences waiting for you.</p>
							</div>
						</div>
						<div class="row d-flex">
							<div class="col-md-4 d-flex ftco-animate">
								<div class="blog-entry justify-content-end">
									<a href="{{ asset('#') }}" class="block-20" style="background-image: url('images/image_1.jpg');">
									</a>
									<div class="text">
										<div class="d-flex align-items-center mb-4 topp">
											<div class="one">
												<span class="day">15</span>
											</div>
											<div class="two">
												<span class="yr">2024</span>
												<span class="mos">September</span>
											</div>
										</div>
										<h3 class="heading"><a href="{{ asset('#') }}">5 Must-See Places on Your Tanzania Safari</a></h3>
		
										<p>Discover the top destinations in Tanzania for an unforgettable safari experience. From the Serengeti to the Ngorongoro Crater, and more here’s what you can't miss.</p>
										<p><a href="{{ asset('#') }}" class="btn btn-primary px-4 py-2">Read more</a></p>
									</div>
								</div>
							</div>
							<div class="col-md-4 d-flex ftco-animate">
								<div class="blog-entry justify-content-end">
									<a href="{{ asset('#') }}" class="block-20" style="background-image: url('images/image_2.jpg');">
									</a>
									<div class="text">
										<div class="d-flex align-items-center mb-4 topp">
											<div class="one">
												<span class="day">17</span>
											</div>
											<div class="two">
												<span class="yr">2024</span>
												<span class="mos">September</span>
											</div>
										</div>
										<h3 class="heading"><a href="{{ asset('#') }}">Why Zanzibar Should Be Your Next Beach Vacation</a></h3>
										   <p>Looking for a relaxing escape? Explore the pristine beaches of Zanzibar and why it’s the perfect spot for your next getaway.Here is the miracles of Zanzibar beach vacation.</p>
										<p><a href="{{ asset('#') }}" class="btn btn-primary px-4 py-2">Read more</a></p>
									</div>
								</div>
							</div>
							<div class="col-md-4 d-flex ftco-animate">
								<div class="blog-entry">
									<a href="{{ url('/pages/blog-single') }}" class="block-20" style="background-image: url('placesmages/hadzabe.jpg');">
									</a>
									<div class="text">
										<div class="d-flex align-items-center mb-4 topp">
											<div class="one">
												<span class="day">18</span>
											</div>
											<div class="two">
												<span class="yr">2024</span>
												<span class="mos">September</span>
											</div>
										</div>
										<h3 class="heading"><a href="{{ asset('#') }}">Tanzania’s Rich Cultural Heritage: What You Should Know</a></h3>
										<p>Immerse yourself in Tanzania's diverse cultural heritage. Learn about the Maasai people and local experiences that make Tanzania unique.</p>
										<p><a href="{{ asset('#') }}" class="btn btn-primary px-4 py-2">Read more</a></p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>
		
				<!-- Quote section-------------------------------------- -->
				<section class="ftco-intro ftco-section ftco-no-pt">
					<div class="container">
						<div class="row justify-content-center">
							<div class="col-md-12 text-center">
								<div class="img"  style="background-image: url(images/bg_2.jpg);">
									<div class="overlay"></div>
									<h2>We Are BEST Safari Tours</h2>
									<p class="text text-white">We can manage your dream to Experience the wonders of Tanzania</p>
									<p class="mb-0"><a href="{{ url('/pages/booking') }}" class="btn btn-primary px-4 py-3">Ask For A Quote</a></p>
								</div>
							</div>
						</div>
					</div>
				</section>
		</main>

			<!-- Footer------------------------------------------------- -->
		
@endsection
