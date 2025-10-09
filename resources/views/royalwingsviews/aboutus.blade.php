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
                        <h4 class="theme d-inline-block mb-0">Get To Know Us</h4>
                        <h2 class="border-b mb-2 pb-1">Welcome to J ECO CEYLON Ltd – Your Gateway to Unforgettable Journeys!</h2>
                        <p class="border-b mb-2 pb-2">J ECO CEYLON TOURISM (PVT) LTD creates unforgettable travel experiences across Sri Lanka, with expert guides and chauffeurs dedicated to showcasing the island’s rich culture, history, and natural beauty.<br><br>

                            Whether you seek golden beaches, lush tea hills, thrilling safaris, or ancient landmarks, we craft each journey around your interests and pace — ensuring an authentic and memorable Sri Lankan experience.<br><br>

                            We offer customized tours across Sri Lanka — from safaris to cultural and adventure experiences — with comfortable stays at no extra cost.<br>

                            To make your journey smooth and enjoyable, J ECO CEYLON TOURISM offers a fleet of modern, fully insured vehicles — from economy cars and luxury sedans to SUVs and vans — ensuring comfort, safety, and style throughout your travels. 
                            </p>
                            <h4>Vision </h4>
                            <p> To create memorable journeys through quality service and sustainable tourism in Sri Lanka.</p>
                            <h4>Mission </h4>
                            <p> Deliver personalized travel experiences that support local communities, protect nature and promote responsible tourism.</p>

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
        <div class="why-us">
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



<section class="testimonial pt-9" style="background-image:url('{{ asset('royalwin/images/testimonial.png') }}');">
    <div class="container"> 
        <div class="section-title mb-6 text-center w-75 mx-auto">
                <h4 class="mb-1 theme1">FeedBacks</h4>
                <h2 class="mb-1"> Reviews By <span class="theme">Clients</span></h2>
                {{-- <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p> --}}
            </div>
        <div class="row align-items-center">
            <div class="col-lg-5 pe-4">
                <div class="testimonial-image">
                    <img src="{{ asset('royalwin/images/travel2.png') }}" alt="">
                </div>
            </div>
            <div class="col-lg-7 ps-4">
                <div class="row review-slider">
                    <div class="col-sm-4 item">
                        <div class="testimonial-item1 rounded">
                            <div class="author-info mt-2 d-flex align-items-center mb-4">
                                {{-- <a href="#"><img src="{{ asset('royalwin/images/testimonial/img1.jpg') }}" alt=""></a> --}}
                                <div class="author-title ms-3">
                                    <h5 class="m-0 theme">Mara Fiorini</h5>
                                    {{-- <span>Supervisor</span> --}}
                                </div>
                            </div>
                            <div class="details">
                                <p class="m-0"><i class="fa fa-quote-left me-2 fs-1"></i>I’m so happy I did the tour at Pinnawala Elephant Orphanage with Kevin, it was a day I’ll never forget. The communication
                                     with the team members , fast and clear, they offered me many alternatives and recommended the best for me on the base of my interest. He is honest and will adjust the day according 
                                     to your needs. Thank you J Eco Ceylon Tourism, you made my stay 
                                     in Sri Lanka unforgettable 💕</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 item">
                        <div class="testimonial-item1 rounded">
                            <div class="author-info mt-2 d-flex align-items-center mb-4">
                                {{-- <a href="#"><img src="{{ asset('royalwin/images/testimonial/img1.jpg') }}" alt=""></a> --}}
                                <div class="author-title ms-3">
                                    <h5 class="m-0 theme">Fady Wadie</h5>
                               
                                </div>
                            </div>
                            <div class="details">
                                <p class="m-0"><i class="fa fa-quote-left me-2 fs-1"></i>Amazing 2-Day Tour with J ECO CEYLON Tours!

                                    I recently did a 2-day tour with J ECO CEYLON Tours in Sri Lanka, and it was an incredible experience! From start to finish, everything was well-organized, and the team ensured that I had a 
                                    smooth and enjoyable journey. The guide was knowledgeable, friendly, and went above and beyond to make sure I experienced the best of Sri Lanka. The itinerary
                                     was perfectly planned, allowing me to see breathtaking sights, enjoy delicious local food, and learn more about the country’s rich history and culture. I highly 
                                     recommend J ECO CEYLON Tours to anyone looking for a professional and memorable travel experience in Sri Lanka. I will definitely book with them again in the future!</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 item">
                        <div class="testimonial-item1 rounded">
                            <div class="author-info mt-2 d-flex align-items-center mb-4">
                                {{-- <a href="#"><img src="{{ asset('royalwin/images/testimonial/img1.jpg') }}" alt=""></a> --}}
                                <div class="author-title ms-3">
                                    <h5 class="m-0 theme">  Matteo Chivilo</h5>
                                   
                                </div>
                            </div>
                            <div class="details">
                                <p class="m-0"><i class="fa fa-quote-left me-2 fs-1"></i>
                      
                                    My colleague and I had a tour with J ECO CEYLON TOURISM, today and everything was amazing. 
                                    The car was comfortable and he provided us with water. We had the best tour of Sigiriya 
                                    and Dumballa in one day without missing on anything. He’s friendly, kind and answered all our
                                     questions about the history of the places we visited. Highly recommend
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 item">
                        <div class="testimonial-item1 rounded">
                            <div class="author-info mt-2 d-flex align-items-center mb-4">
                                {{-- <a href="#"><img src="{{ asset('royalwin/images/testimonial/img1.jpg') }}" alt=""></a> --}}
                                <div class="author-title ms-3">
                                    <h5 class="m-0 theme">lionel fernandes</h5>
                                    {{-- <span>Supervisor</span> Eleni Boralnta Manellari--}}
                                </div>
                            </div>
                            <div class="details">
                                <p class="m-0"><i class="fa fa-quote-left me-2 fs-1"></i>
                                   
                                    Would highly recommend Kevin and team, utilized his services for organizing our transfers from the airport and for commuting around SriLanka.
                                    Well maintained vehicles.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    @endsection
</body>