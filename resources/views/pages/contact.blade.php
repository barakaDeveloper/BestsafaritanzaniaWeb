@extends('layouts.app')

@section('title', 'Contact Us - BEST Safari Tanzania')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')

<!-- Hero Section -->
@php $contactHero = asset('images/Destinations/serengeti-dest.jpeg'); @endphp
<section class="page-hero-section" style="background-image: url('{{ $contactHero }}');">
    <div class="page-hero-overlay"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-3">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Contact</li>
                    </ol>
                </nav>
                <h1 class="page-hero-title">Get In Touch</h1>
                <p class="page-hero-subtitle">Let's plan your perfect African adventure</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-main-section">
    <div class="container">
        
        <!-- Contact Info Cards -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10">
                <div class="contact-cards-wrapper">
                    <div class="row">
                        <!-- Phone Card -->
                        <div class="col-md-4">
                            <div class="contact-info-card">
                                <div class="card-icon-wrapper">
                                    <div class="card-icon">
                                        <i class="fas fa-phone-alt"></i>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <h3>Call Us</h3>
                                    <a href="tel:+255623171089">+255 623 171 089</a>
                                    <p>Available 24/7 for emergencies</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Email Card -->
                        <div class="col-md-4">
                            <div class="contact-info-card">
                                <div class="card-icon-wrapper">
                                    <div class="card-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <h3>Email Us</h3>
                                    <a href="mailto:bestsafaritours@gmail.com">bestsafaritours@gmail.com</a>
                                    <p>Reply within 24 hours</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Location Card -->
                        <div class="col-md-4">
                            <div class="contact-info-card">
                                <div class="card-icon-wrapper">
                                    <div class="card-icon">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <h3>Visit Us</h3>
                                    <p>2235 Sokoine Road<br>Arusha, Tanzania</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form & Map Section -->
        <div class="row">
            <div class="col-lg-5 mb-4 mb-lg-0">
                <div class="contact-form-wrapper">
                    <div class="form-header">
                        <span class="subtitle">Drop us a message</span>
                        <h2>Send Us a Message</h2>
                        <p>Have questions about your safari? We'd love to hear from you.</p>
                    </div>
                    
                    <form class="contact-form" method="POST" action="{{ route('contact.submit') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Your Name</label>
                                    <input type="text" name="name" placeholder="Enter your name" required>
                                    <i class="fas fa-user"></i>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" name="email" placeholder="Enter your email" required>
                                    <i class="fas fa-envelope"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" placeholder="Enter your phone number">
                            <i class="fas fa-phone"></i>
                        </div>
                        
                        <div class="form-group">
                            <label>Subject</label>
                            <select name="subject">
                                <option value="">Select a topic</option>
                                <option value="safari_booking">Safari Booking Inquiry</option>
                                <option value="custom_tour">Custom Tour Request</option>
                                <option value="general">General Inquiry</option>
                                <option value="feedback">Feedback</option>
                            </select>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        
                        <div class="form-group">
                            <label>Your Message</label>
                            <textarea name="message" rows="4" placeholder="Tell us about your dream safari..." required></textarea>
                            <i class="fas fa-comment"></i>
                        </div>
                        
                        <button type="submit" class="btn-submit">
                            <span>Send Message</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-7">
                <div class="map-wrapper">
                    <div class="map-header">
                        <h3>Find Us</h3>
                        <p>Visit our office in Arusha</p>
                    </div>
                    <div class="map-container">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3982.90226839545!2d36.679351074079754!3d-3.37406114147043!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x18371c91aa2bbfe7%3A0x71cb620b62ee4020!2sMeru%20House%20Inn!5e0!3m2!1sen!2stz!4v1730909548010!5m2!1sen!2stz" 
                            width="100%" 
                            height="450" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    
                    <!-- Social Links -->
                    <div class="social-links-wrapper">
                        <div class="social-title">
                            <span>Connect with us</span>
                        </div>
                        <div class="social-icons">
                            <a href="https://www.facebook.com/BESTSafariTours" target="_blank" class="social-link facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://www.instagram.com/BESTSafariTours" target="_blank" class="social-link instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://twitter.com/BESTSafariTours" target="_blank" class="social-link twitter">
                                <i class="fab fa-x-twitter"></i>
                            </a>
                            <a href="https://wa.me/255623171089" target="_blank" class="social-link whatsapp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</section>

@endsection
