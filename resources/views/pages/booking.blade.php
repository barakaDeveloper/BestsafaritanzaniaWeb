@extends('layouts.app')

@section('content')

            <!-- END nav -->
              <section class="hero-wrap-dest hero-wrap-2-dest destination-list-hero" style="background-image: url('images/Destinations/serengeti-dest.jpeg'); height: 418px;">
                <div class="overlay"></div>
                <div class="container">
                  <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
                    <div class="col-md-9 text-center fade-in-top">
                      <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/pages/Safari-tours-packages') }}">Safari Packages <i class="fa fa-chevron-right"></i></a></span> <span>Secure Booking<i class="fa fa-chevron-right"></i></span></p>
                      <h3 class="bread">Secure Booking with us to get unforgetable experience</h3>
                  </div>
                </div>
                </div>
              </section>
        <main>
        <section class="ftco-section">
            <div class="container">
                <div class="row">
            <div class="form-wrap">
            <a href="{{ asset('#') }}" class="video-wrap">
                  <video autoplay muted loop class="background-video">
                    <source src="{{ asset('video/form-video-bg.mp4') }}" type="video/mp4">
                  </video>
                  <div class="form-overlay">
                    <h2 class="block-effect" style="--td: 1.5s">
                      <div class="block-reveal" style="--bc: #3636b4; --d: 0s">Visit Africa </div>
                      <div class="block-reveal" style="--bc: #38d619; --d: 1.5s">Tanzania...</div>
                    </h2>
                  </div>
                  
                </a>
            <div class="text p-4">
            <div class="form-container">
            
            <form class="styled-form" id="bookingForm" action="booking_process.php" method="POST" >
                <div class="form-group third-width">
                    <label for="name">Full Name</label>
                    <input type="text" name="name" id="name" placeholder="Full Name" required>
                </div>
                <div class="form-group third-width">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="form-field-email" placeholder="Email" required>
                </div>
                <div class="form-group third-width">
                    <label for="phone">Whatsapp Number</label>
                    <input type="tel" name="Phone" id="tel" placeholder="742xxxxxxxx" required>
                    <input type="hidden" name="full_Phone" id="full_Phone"> <!-- hidden -->
                </div>
                <div class="form-group half-width">
                    <label for="arrival-date">Arrival Date</label>
                    <input type="date" name="arrival-date" id="arrival-date" placeholder="Arrival Date" required>
                </div>
                <div class="form-group half-width">
                    <label for="departure-date">Departure Date</label>
                    <input type="date" name="departure-date" id="departure-date" placeholder="Departure Date" required>
                </div>
                
                <p class="form-group full-width text-light text-dark mt-1 text-center p-2 rounded">Number of Visitors & Destination</p>
                
                <div class="form-group third-width">
                    <label for="Adults">Adults (Over 16 Yrs)</label>
                    <input type="number" name="adults" id="adults" placeholder=" No. Of Adults" required>
                </div>
                <div class="form-group third-width">
                    <label for="children">Children (Under 17 Yrs)</label>
                    <input type="number" name="children" id="children" placeholder="No. Of Children" required>
                </div>
              
                <div class="form-group third-width">
                    <label for="destination">Destination</label>
                    <!-- Dropdown select for destinations -->
                    <select name="destination" id="destination" required>
                      <option value="" disabled selected>Select a destination</option>
                      <option value="Serengeti National Park">Serengeti National Park</option>
                      <option value="Mikumi National Park">Mikumi National Park</option>
                      <option value="Ruaha National Park">Ruaha National Park</option>
                      <option value="Arusha National Park">Arusha National Park</option>
                      <option value="Katavi National Park">Katavi National Park</option>
                      <option value="Ngorongoro Crater">Ngorongoro Crater</option>
                      <option value="Mount Kilimanjaro">Mount Kilimanjaro</option>
                      <option value="Mount Meru">Mount Meru</option>
                      <option value="Mount Oldonyo Lengai">Mount Oldonyo Lengai</option>
                      <option value="Usambala mount ">Usambala Mountain</option>
                      <option value="Uluguru mount ">Uluguru Mountain</option>
                      <option value="Zanzibar Island">Zanzibar Island</option>
                      <option value="Bagamoyo Island">Bagamoyo Island</option>
                      <option value="saa nane  Island">saa nane  Island</option>
                      <option value="Bagamoyo Island">Bagamoyo Island</option>
                      <option value="Pemba Island">Pemba  Island</option>
                      <option value="Mafia Island">Mafia  Island</option>
                      <option value="Lake Eyasi">Lake Eyasi</option>
                      <option value="Lake Manyara">Lake Manyara</option>
                      <option value="Lake Natron">Lake Natron</option>
                      <option value="Lake Tanganyika">Lake Tanganyika</option>
                      <option value="Lake Victoria">Lake Victoria</option>
                      <option value="Gombe Stream">Gombe Stream</option>
                      <option value="Selous Game Reserve">Selous Game Reserve</option>
                      <option value="Mahale Mountains">Mahale Mountains</option>
                      <option value="Rufiji River">Rufiji River</option>
                      <option value="Mara River">Mara River</option>
                      <option value="Kagera River">Kagera River</option>
                      <option value="Kagera River">Materuni Hiking</option>
                      <option value="Kagera River"> Chemka Hot Springs</option>
                      <option value="Kagera River">Kilima Moto Hiking</option>
                    </select>
                </div>

                <div class="form-group third-width">
                  <label for="destination">Accomodation</label>
                  <!-- Dropdown select for Accomodation -->
                  <select name="accommodation" id="Accomodation" required>
                    <option value="" disabled selected>Select a Accomodation</option>
                    <option value="Budget">Budget</option>
                    <option value="Mid Range">Mid Range</option>
                    <option value="Luxury">Luxury</option>
                  </select>
              </div>

                <div class="form-group third-width">
                  <label for="my-budget">My Budget Range</label>
                  <!-- Dropdown select for Accomodation -->
                  <select name="my-budget" id="my-budget" required>
                    <option value="" disabled selected>Select Budget Range</option>
                    <option value="$0-$1,000">$0-$1,000</option>
                    <option value="$1,000-$5,000">$1,000-$5,000</option>
                    <option value="$5,000-$10,000">$5,000-$10,000</option>
                    <option value="$10,000-$100,000">$10,000-$100,000</option>
                    <option value="$100,000-$500,000">$100,000-$500,000</option>
                    <option value="$500,000-$1000,000">$500,000-$1000,000</option>
                  </select>
              </div>
                <div class="form-group full-width">
                    <label for="message">Additional Information</label>
                    <textarea name="message" id="message" rows="4" placeholder="Additional Information"></textarea>
                </div>
                <div class="form-group full-width btn">
                    <button type="submit">Send Booking</button>
                </div>
            </form>
          </div>             
        </div>
        </div>          
        </div>
        </div>
          </div>
        </section>
        </main>

        <!-- Footer------------------------------------------------- -->
        
@endsection
