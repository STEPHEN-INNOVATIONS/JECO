@extends('royalwingsviews.layouts.app')
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">
@section('title', $title)
@section('content')
<body>
   <!-- BreadCrumb Starts -->  
   <section class="breadcrumb-main pb-20 pt-14" style="background-image: url('{{ asset('royalwin/images/bg/coconut-trees-hill-mirissa.jpg') }}');">
    <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url('{{ asset('royalwin/images/shape8.png') }}');"></div>
    <div class="breadcrumb-outer">
        <div class="container">
            <div class="breadcrumb-content text-center">
                <h1 class="mb-3">About Us</h1>
                <nav aria-label="breadcrumb" class="d-block">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/" style="color: #7cc726;">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">About Us</li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <div class="dot-overlay"></div>
</section>
<!-- BreadCrumb Ends --> 

<!-- about-us starts -->
<section class="about-us pt-6" style="background-image:url('{{ asset('royalwin/images/background_pattern.png') }}'); background-position:bottom right;">
    <div class="container">
        <div class="about-image-box">
            <div class="row d-flex align-items-center justify-content-between">
                <div class="col-lg-6 ps-4">
                    <div class="about-content text-center text-lg-start">
                        <h4 class="theme d-inline-block mb-0"><h3>Our Commitment to Sustainability</h3></h4>
                        <h2 class="border-b mb-2 pb-1">Welcome to J ECO CEYLON </h2>
                        <p class="border-b mb-2 pb-2">At J ECO CEYLON TOURISM, sustainability guides every decision. Strengthened by Mr. Thilanka’s focus on innovation and community benefit, and Mr. Rasika’s expertise in responsible planning, we promote ethical travel, protect the environment, preserve culture, and support local communities—ensuring safe, responsible, and unforgettable experiences across Sri Lanka for generations to come.<br><br>

                            Mr. Thilanka brings over 18 years of leadership experience in finance, operations, and business transformation — now focused on redefining Sri Lanka’s tourism experience through innovation, sustainability, and service excellence.<br><br>

                            He is a results-driven business leader with a strong vision for transforming Sri Lanka’s tourism sector through authentic local experiences and operational excellence. Under his leadership, the company focuses on delivering exceptional service standards while promoting responsible tourism that benefits local communities and supports national economic growth.<br>

                            He is a results-driven business leader with a strong vision for transforming Sri Lanka’s tourism sector through authentic local experiences and operational excellence. Under his leadership, the company focuses on delivering exceptional service standards while promoting responsible tourism that benefits local communities and supports national economic growth.<br><br>
                            Mr. Rasika Ekanayake brings over 23 years of expertise in civil engineering, infrastructure planning, and project management, now dedicated to elevating Sri Lanka’s tourism sector through sustainable development, safety, and operational excellence. As founder of Jeewa Engineering & Construction (Pvt) Ltd, he has built a reputation for quality, innovation, and structural expertise. His strategic vision and professional discipline enable J ECO CEYLON TOURISM to deliver secure, well-managed travel programs. 
                            Mr. Rasika leads with precision, integrity, and long-term vision—promoting responsible tourism, supporting local communities, protecting natural resources, and ensuring memorable experiences for every traveler.
                            Join J ECO CEYLON TOURISM, your trusted DMC in Sri Lanka. We deliver seamless, responsible travel experiences worldwide, supporting local communities, preserving culture, and creating unforgettable journeys across the island.

                            </p>
                            <h4>Vision </h4>
                            <p> Create memorable journeys through quality service and sustainable tourism in Sri Lanka</p>
                            <h4>Mission </h4>
                            <p> Deliver personalized travel experiences that support local communities, protect nature and promote responsible tourism.

                            </p>

                        <div class="about-listing">
                            <ul class="d-flex justify-content-between">
                                <li><i class="icon-location-pin theme"></i> Tour Guide</li>
                                <li><i class="icon-briefcase theme"></i> Friendly Price</li>
                                <li><i class="icon-folder theme"></i> Reliable Tour Package</li>
                            </ul>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-lg-6 mb-4 pe-4">
                    <div class="about-image" style="animation:none; background:transparent;">
                        <img src="{{ asset('royalwin/images/WhatsApp Image 2025-09-24 at 3.19.51 PM.jpeg') }}" alt="">
                    </div>
                </div> --}}
                
                <div class="col-lg-6 mb-4 pe-4">
                    <div class="about-media" style="animation:none; background:transparent;">
                        <div class="row g-2">
                            <!-- Top row: two images side by side -->
                            <div class="col-6">
                                <img src="{{ asset('royalwin/images/1.webp') }}" class="img-fluid rounded" alt="Tour 1">
                            </div>
                            <div class="col-6">
                                <img src="{{ asset('royalwin/images/2.webp') }}" class="img-fluid rounded" alt="Tour 2">
                            </div>
                            <div class="col-6">
                                <img src="{{ asset('royalwin/images/3.webp') }}" class="img-fluid rounded" alt="Tour 1">
                            </div>
                            <div class="col-6">
                                <img src="{{ asset('royalwin/images/9.webp') }}" class="img-fluid rounded" alt="Tour 2">
                            </div>
                            <div class="col-6">
                                <img src="{{ asset('royalwin/images/i.webp') }}" class="img-fluid rounded" alt="Tour 1">
                            </div>
                            <div class="col-6">
                                <img src="{{ asset('royalwin/images/6.webp') }}" class="img-fluid rounded" alt="Tour 2">
                            </div>
                            <div class="col-6">
                                <img src="{{ asset('royalwin/images/7.webp') }}" class="img-fluid rounded" alt="Tour 1">
                            </div>
                            <div class="col-6">
                                <img src="{{ asset('royalwin/images/8.webp') }}" class="img-fluid rounded" alt="Tour 2">
                            </div>
                          
                            {{-- <div class="col-6 mt-2 d-flex align-items-stretch">
                                <video class="img-fluid rounded w-100" autoplay muted loop style="object-fit:cover;">
                                    <source src="{{ asset('royalwin/images/WhatsApp Video 2025-09-24 at 3.22.45 PM.mp4') }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div> --}}
                           
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <div class="white-overlay"></div>
</section>
<!-- about-us ends -->

<!-- about-us starts -->
<section class="about-us pb-0">
    <div class="section-shape section-shape1" style="background-image: url('{{ asset('royalwin/images/shape8.png') }}');"></div>
    <div class="container">
        
        <div class="section-title mb-6 w-50 mx-auto text-center">
            <h2 class="mb-1">Why <span class="theme">Choose Us for Your Next Adventure?</span></h2>
            <p>Enjoy personalized trips, offbeat places, expert planning, and the trusted care of seasoned professionals.</p>
        </div>

        <!-- why us starts -->
        {{-- <div class="why-us">
            <div class="why-us-box">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white">
                            <div class="why-us-content">
                                <div class="why-us-icon mb-1">
                                    <i class="icon-flag theme"></i>
                                </div>
                                <h4>Tailor-Made Itineraries</h4>
                                <p class="mb-2">Every journey is customized, offering round-island, cultural, or adventurous tours.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white">
                            <div class="why-us-content">
                                <div class="why-us-icon mb-1">
                                    <i class="icon-location-pin theme"></i>
                                </div>
                                <h4>Expert Guides & Local Knowledge</h4>
                                <p class="mb-2">Our guides provide insights into Sri Lanka’s culture, history, attractions.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white">
                            <div class="why-us-content">
                                <div class="why-us-icon mb-1">
                                    <i class="icon-directions theme"></i>
                                </div>
                                <h4>Seamless Travel <br> Support</h4>
                                <p class="mb-2">We handle airport pickups, transport, and planning for seamless travel.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white">
                            <div class="why-us-content">
                                <div class="why-us-icon mb-1">
                                    <i class="icon-compass theme"></i>
                                </div>
                                <h4>Adventure Tours & Fleet</h4>

                                <p class="mb-2">We provide tours and adventures with safe, modern vehicles and accommodations.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
        <div class="why-us">
            <div class="why-us-box">
                <div class="row">
                    <!-- Eco-Friendly & Responsible Travel -->
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white">
                            <div class="why-us-content">
                                <div class="why-us-icon mb-1">
                                    <i class="icon-leaf theme"></i>
                                </div>
                                <h4>Eco-Friendly & Responsible Travel</h4>
                                <p class="mb-2">
                                    We care for our island as much as we care for our guests. Our tours promote responsible tourism that supports local communities and protects nature.
                                </p>
                            </div>
                        </div>
                    </div>
        
                    <!-- Friendly & Knowledgeable Guides -->
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white">
                            <div class="why-us-content">
                                <div class="why-us-icon mb-1">
                                    <i class="icon-user-follow theme"></i>
                                </div>
                                <h4>Friendly & Knowledgeable Guides</h4>
                                <p class="mb-2">
                                    Our professional guides are passionate about sharing Sri Lanka’s culture, history, and natural beauty, while making every moment enjoyable and informative.
                                </p>
                            </div>
                        </div>
                    </div>
        
                    <!-- Affordable Luxury -->
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white">
                            <div class="why-us-content">
                                <div class="why-us-icon mb-1">
                                    <i class="icon-diamond theme"></i>
                                </div>
                                <h4>Affordable Luxury</h4>
                                <p class="mb-2">
                                    Enjoy the best experiences without breaking your budget. We focus on giving you high-quality service and comfort at a fair price.
                                </p>
                            </div>
                        </div>
                    </div>
        
                    <!-- Easy & Flexible Booking -->
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white">
                            <div class="why-us-content">
                                <div class="why-us-icon mb-1">
                                    <i class="icon-calendar theme"></i>
                                </div>
                                <h4>Easy & Flexible Booking</h4>
                                <p class="mb-2">
                                    Our booking process is simple, transparent, and flexible. Choose your package, make secure payments, and adjust your plans easily if needed.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
       
    </div>
</section>


<!-- newly added stefan2003-->
<section class="our-team pb-0 pt-6">
    <div class="container">
          
        <div class="section-title mb-6 w-75 mx-auto text-center">
            <h4 class="mb-1 theme1">Tour</h4>
            <h2 class="mb-1">Discover Sri Lanka  <span class="theme">with J ECO CEYLON</span></h2>
          
        </div>  
        <div class="team-main">
            <div class="row shop-slider">
                <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                    <div class="team-list rounded" style="height:300px; overflow:hidden;">
                        <div class="team-image h-100 w-100">
                            <img src="{{ asset('royalwin/images/team/m1.webp') }}" 
                                 class="img-fluid h-100 w-100" style="object-fit: cover;" alt="team">
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                    <div class="team-list rounded" style="height:300px; overflow:hidden;">
                        <div class="team-image h-100 w-100">
                            <img src="{{ asset('royalwin/images/team/m2.webp') }}" 
                                 class="img-fluid h-100 w-100" style="object-fit: cover;" alt="team">
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                    <div class="team-list rounded" style="height:300px; overflow:hidden;">
                        <div class="team-image h-100 w-100">
                            <img src="{{ asset('royalwin/images/team/m3.webp') }}" 
                                 class="img-fluid h-100 w-100" style="object-fit: cover;" alt="team">
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                    <div class="team-list rounded" style="height:300px; overflow:hidden;">
                        <div class="team-image h-100 w-100">
                            <img src="{{ asset('royalwin/images/team/m4.webp') }}" 
                                 class="img-fluid h-100 w-100" style="object-fit: cover;" alt="team">
                        </div>
                    </div>
                </div>
                

                <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                    <div class="team-list rounded" style="height:300px;">
                        <div class="team-image h-100 w-100">
                            <img src="{{ asset('royalwin/images/team/m5.webp') }}" 
                                 class="w-100 h-100 img-fluid" alt="team">
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</section>


    @endsection
</body>