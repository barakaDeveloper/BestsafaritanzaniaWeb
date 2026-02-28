@extends('layouts.app')

@section('content')

    <div class="container">
        <h2>Accommodation List</h2>
        
        <div class="accommodation">
            <div class="day">1</div>
            <div class="details">
                <h3>Suricata Boma Lodge</h3>
                <p>Mid-range lodge 1-2hr drive from Tarangire NP</p>
                <div class="images">
                    <img src="{{ asset('images/Destinations/arusha-national-park.jpg') }}" onclick="openSlider(0, 0)">
                    <img src="{{ asset('images/Destinations/bagamoyo-dest.jpg') }}" onclick="openSlider(0, 1)">
                    <img src="{{ asset('images/Destinations/chemka-hot-springs-2.jpg') }}" onclick="openSlider(0, 2)">
                    <img src="{{ asset('images/Destinations/Arusha-park-dest.jpg') }}" onclick="openSlider(0, 3)">
                    <img src="{{ asset('images/Destinations/chemka-hot-springs-2.jpg') }}" onclick="openSlider(0, 4)">
                    <div class="more-photos" onclick="openSlider(0, 5)">+3</div>
                </div>
            </div>
        </div>
        <div class="accommodation">
            <div class="day">1</div>
            <div class="details">
                <h3>Suricata Boma Lodge</h3>
                <p>Mid-range lodge 1-2hr drive from Tarangire NP</p>
                <div class="images">
                    <img src="{{ asset('images/Destinations/arusha-national-park.jpg') }}" onclick="openSlider(0, 0)">
                    <img src="{{ asset('images/Destinations/bagamoyo-dest.jpg') }}" onclick="openSlider(0, 1)">
                    <img src="{{ asset('images/Destinations/chemka-hot-springs-2.jpg') }}" onclick="openSlider(0, 2)">
                    <img src="{{ asset('images/Destinations/Arusha-park-dest.jpg') }}" onclick="openSlider(0, 3)">
                    <img src="{{ asset('images/Destinations/chemka-hot-springs-2.jpg') }}" onclick="openSlider(0, 4)">
                    <div class="more-photos" onclick="openSlider(0, 5)">+3</div>
                </div>
            </div>
        </div>
        <div class="accommodation">
            <div class="day">1</div>
            <div class="details">
                <h3>Suricata Boma Lodge</h3>
                <p>Mid-range lodge 1-2hr drive from Tarangire NP</p>
                <div class="images">
                    <img src="{{ asset('images/Destinations/arusha-national-park.jpg') }}" onclick="openSlider(0, 0)">
                    <img src="{{ asset('images/Destinations/bagamoyo-dest.jpg') }}" onclick="openSlider(0, 1)">
                    <img src="{{ asset('images/Destinations/chemka-hot-springs-2.jpg') }}" onclick="openSlider(0, 2)">
                    <img src="{{ asset('images/Destinations/Arusha-park-dest.jpg') }}" onclick="openSlider(0, 3)">
                    <img src="{{ asset('images/Destinations/chemka-hot-springs-2.jpg') }}" onclick="openSlider(0, 4)">
                    <div class="more-photos" onclick="openSlider(0, 5)">+3</div>
                </div>
            </div>
        </div>
        <div class="accommodation">
            <div class="day">1</div>
            <div class="details">
                <h3>Suricata Boma Lodge</h3>
                <p>Mid-range lodge 1-2hr drive from Tarangire NP</p>
                <div class="images">
                    <img src="{{ asset('images/Destinations/arusha-national-park.jpg') }}" onclick="openSlider(0, 0)">
                    <img src="{{ asset('images/Destinations/bagamoyo-dest.jpg') }}" onclick="openSlider(0, 1)">
                    <img src="{{ asset('images/Destinations/chemka-hot-springs-2.jpg') }}" onclick="openSlider(0, 2)">
                    <img src="{{ asset('images/Destinations/Arusha-park-dest.jpg') }}" onclick="openSlider(0, 3)">
                    <img src="{{ asset('images/Destinations/chemka-hot-springs-2.jpg') }}" onclick="openSlider(0, 4)">
                    <div class="more-photos" onclick="openSlider(0, 5)">+3</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Slider Popup -->
    <div id="imageSlider" class="slider">
        <span class="close" onclick="closeSlider()">&times;</span>
        <img id="sliderImage" class="slider-img">
        <button class="prev" onclick="prevImage()">&#10094;</button>
        <button class="next" onclick="nextImage()">&#10095;</button>
    </div>

    <script>
        const imageGroups = [
            [
            "images/Destinations/arusha-national-park.jpg",
             "images//Destinations/bagamoyo-dest.jpg", 
             "images/Destinations/chemka-hot-springs-2.jpg", 
             "images/Destinations/Arusha-park-dest.jpg", 
             "images/Destinations/chemka-hot-springs-2.jpg",
              "images/Destinations/Stone-Town2.jpg", 
             "images/Destinations/Victoria-hero-bg.jpg", 
             "images/Destinations/Zanzibar-dest.jpg"
            ]
        ];
        
        let currentGroup = 0;
        let currentIndex = 0;

        function openSlider(group, index) {
            currentGroup = group;
            currentIndex = index;
            document.getElementById("sliderImage").src = imageGroups[group][index];
            document.getElementById("imageSlider").style.display = "block";
        }

        function closeSlider() {
            document.getElementById("imageSlider").style.display = "none";
        }

        function nextImage() {
            currentIndex = (currentIndex + 1) % imageGroups[currentGroup].length;
            document.getElementById("sliderImage").src = imageGroups[currentGroup][currentIndex];
        }

        function prevImage() {
            currentIndex = (currentIndex - 1 + imageGroups[currentGroup].length) % imageGroups[currentGroup].length;
            document.getElementById("sliderImage").src = imageGroups[currentGroup][currentIndex];
        }
    </script>

@endsection
