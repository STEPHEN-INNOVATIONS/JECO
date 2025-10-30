<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">

@extends('royalwingsviews.layouts.app')
@section('title', $title)
@section('content')
<body>

    <section class="breadcrumb-main pb-20 pt-14" style="background-image: url('{{ asset('royalwin/images/bg/coconut-trees-hill-mirissa.jpg') }}');">
        <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url('{{ asset('royalwin/images/shape8.png') }}');"></div>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center">
                    <h1 class="mb-3">Home Page</h1>
                    <nav aria-label="breadcrumb" class="d-block">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/" style="color: #7cc726;">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Home Page</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <div class="dot-overlay"></div>
    </section>
    
<!-- banner ends -->

<!-- form main starts -->
<div>

<!-- form main ends -->

<!-- about-us starts -->
<section class="about-us pb-6" style="background-image: url('{{ asset('royalwin/images/shape4.png') }}'); background-position:center;">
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
                                <h4>Personalized Journeys</h4>
                                <p class="mb-2">Each journey is designed to match your pace, interests, and travel dreams perfectly
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white">
                            <div class="why-us-content">
                                <div class="why-us-icon mb-1">
                                    <i class="icon-location-pin theme"></i>
                                </div>
                                <h4>Handpicked Destinations</h4>
                                <p class="mb-2">Discover hidden gems beyond the usual sights for a truly unforgettable travel experience.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white">
                            <div class="why-us-content">
                                <div class="why-us-icon mb-1">
                                    <i class="icon-directions theme"></i>
                                </div>
                                <h4>Effortless Travel Experience</h4>
                                <p class="mb-2">Expert help, safe rides, and support—explore freely with total peace of mind.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white">
                            <div class="why-us-content">
                                <div class="why-us-icon mb-1">
                                    <i class="icon-compass theme"></i>
                                </div>
                                <h4>Proven & Reliable Service</h4>
                                <p class="mb-2">Countless happy travelers trust us for safe journeys, making us your reliable partner.</p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="why-us">
            <div class="why-us-box">
                <div class="row">
                    <!-- Personalized Travel Experiences -->
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white">
                            <div class="why-us-content">
                                <div class="why-us-icon mb-1">
                                    <i class="icon-flag theme"></i>
                                </div>
                                <h4>Personalized Travel Experiences</h4>
                                <p class="mb-2">
                                    We don’t believe in one-size-fits-all tours. Every journey is designed to match your interests, pace, and travel dreams — making your trip truly your own.
                                </p>
                            </div>
                        </div>
                    </div>
        
                    <!-- Memorable Local Touches -->
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white">
                            <div class="why-us-content">
                                <div class="why-us-icon mb-1">
                                    <i class="icon-location-pin theme"></i>
                                </div>
                                <h4>Memorable Local Touches</h4>
                                <p class="mb-2">
                                    We go beyond the usual routes to show you authentic Sri Lankan life — from local markets to hidden nature spots — creating memories that last forever.
                                </p>
                            </div>
                        </div>
                    </div>
        
                    <!-- Comfort & Safety First -->
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white">
                            <div class="why-us-content">
                                <div class="why-us-icon mb-1">
                                    <i class="icon-directions theme"></i>
                                </div>
                                <h4>Comfort & Safety First</h4>
                                <p class="mb-2">
                                    Your comfort and safety are our top priorities. From trusted drivers to well-maintained vehicles and verified accommodations, you can travel with peace of mind.
                                </p>
                            </div>
                        </div>
                    </div>
        
                    <!-- 24/7 Support -->
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white">
                            <div class="why-us-content">
                                <div class="why-us-icon mb-1">
                                    <i class="icon-compass theme"></i>
                                </div>
                                <h4>24/7 Support</h4>
                                <p class="mb-2">
                                    We’re with you every step of the way — before, during, and after your journey. You can reach us anytime for assistance or travel updates.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- why us ends -->
    </div>
    <div class="white-overlay"></div>
</section>
<!-- about-us ends -->

<!-- top Destination starts -->
<section class="trending pb-0 pt-0" style="background-image: url('{{ asset('royalwin/images/shape-1.png') }}'); background-position: center;">
    <div class="container">
        <div class="section-title mb-6 w-50 mx-auto text-center">
            <h4 class="mb-1 theme1">Top Destinations</h4>
            <h2 class="mb-1">Explore <span class="theme">Top Destinations</span></h2>
            <p>Journey through timeless cities, serene lakes, and lush hills in Sri Lanka’s top destinations.</p>
        </div>
        <div class="row align-items-center">
           
            @php
            $largeItem = collect($topDestinations)->firstWhere('type', 'large');
            $smallItems = collect($topDestinations)->where('type', 'small')->values();
            @endphp

            @if ($largeItem)
            <div class="col-lg-5 mb-4">
                <div class="trend-item1">
                    <div class="trend-image position-relative rounded">
                        <img src="{{ asset($largeItem['image']) }}" alt="image">
                        <div class="trend-content d-flex align-items-center justify-content-between position-absolute bottom-0 p-4 w-100 z-index">
                            <div class="trend-content-title">
                                <h5 class="mb-0 theme">{{ $largeItem['location'] }}</h5>
                                <h3 class="mb-0 white">{{ $largeItem['title'] }}</h3>
                            </div>
                        </div>
                        <div class="color-overlay"></div>
                    </div>
                </div>
            </div>
            @endif

            <div class="col-lg-7">
                <div class="row">
                    @foreach ($smallItems as $item)
                    <div class="col-lg-6 col-md-6 col-sm-6 mb-4">
                        <div class="trend-item1">
                            <div class="trend-image position-relative rounded">
                                <img src="{{ asset($item['image']) }}" alt="image">
                                <div class="trend-content d-flex align-items-center justify-content-between position-absolute bottom-0 p-4 w-100 z-index">
                                    <div class="trend-content-title">
                                        <h5 class="mb-0 theme">{{ $item['location'] }}</h5>
                                        <h3 class="mb-0 white">{{$item['title'] }}</h3>
                                    </div>
                                </div>
                                <div class="color-overlay"></div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

        </div>
    </div>
</section>
<!-- top Destination ends -->

<!-- best tour Starts -->
<section class="trending pb-0">
    <div class="container">
        <div class="section-title text-center w-75 mx-auto mb-6">
            <h4 class="mb-1 theme1">Top Pick</h4>
            <h2 class="mb-1">Best <span class="theme">Tour Packages</span></h2>
            <p>Discover top-rated tours designed for your perfect travel escape.</p>
        </div>
        <div class="trend-box">
            <div class="row">

                @foreach ($selectedTourshome as $pickedpacks)
                <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                    <div class="trend-item rounded box-shadow">
                        <div class="trend-image position-relative">
                            <img src="{{ asset('storage/' . $pickedpacks->image) }}" alt="image" class="your-css-class">
                            <div class="color-overlay"></div>
                        </div>
                        <div class="trend-content p-4 pt-5 position-relative">
                            <div class="trend-meta bg-theme white px-3 py-2 rounded">
                                <div class="entry-author">
                                    <i class="icon-calendar"></i>
                                    <span class="fw-bold"> {{ $pickedpacks->duration }} Tours</span>
                                </div>
                            </div>
                            <h3 class="mb-1">
                                <a href="{{ url('/tourpackage/' . $pickedpacks->id) }}">{{ $pickedpacks->title }}</a>
                            </h3>
                            <p class="border-b pb-2 mb-2">{{ $pickedpacks->description }}</p>
                            <div class="entry-meta">
                                <div class="entry-author d-flex align-items-center">
                                  
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            

                <div class="col-lg-12 text-center">
                    <a href="/tourpackages" class="nir-btn">View All Packages</a>
                </div>
            </div>
        </div>    
    </div>
</section>

<section class="about-us pt-6" style="background-image: url('{{ asset('royalwin/images/background_pattern.png') }}'); background-position:bottom right;">
    <div class="container">
        <div class="about-image-box">
            <div class="row d-flex align-items-center justify-content-between">
                <div class="col-lg-6 ps-4">
                    <div class="about-content text-center text-lg-start">
                        <h4 class="theme d-inline-block mb-0">Experience Sri Lanka with Us</h4>
                        <h2 class="border-b mb-2 pb-1">Welcome to J ECO CEYLON TOURISM – Your Trusted DMC in Sri Lanka</h2>
                        <p class="border-b mb-2 pb-2">J ECO CEYLON TOURISM is a premier Destination Management Company (DMC) in Sri Lanka, committed to
                             delivering exceptional and unforgettable travel experiences. We craft tailor-made tour packages that highlight the true beauty 
                             of Sri Lanka, offering comfort, safety, and memorable journeys for all travelers.<br><br>
                            
                             With extensive local expertise, we provide personalized services supported by a strong network of hotels, transport providers,
                              licensed guides, and activity operators. This allows us to offer flexible, reliable, and high-quality solutions for both leisure
                               and corporate travelers. Our innovative itineraries and value-added services ensure every journey is unique and enjoyable.<br><br>
                            
                               From sun-kissed southern beaches to misty central highlands, from ancient heritage sites to breathtaking wildlife, our team designs
                                itineraries based on your interests, budget, and travel style. Whether you seek adventure, relaxation, cultural discovery, or premium 
                                comfort, we plan every detail with care.<br><br>
                                As a professional DMC, we handle accommodation, transportation, excursions, guides, and 24/7 support for seamless, worry-free travel.
                                 At J ECO CEYLON TOURISM, we combine passion, personalization, and trusted service—so you don’t just visit Sri Lanka, you truly experience it.
                            
                            </p>
                        <div class="about-listing">
                            <ul class="d-flex justify-content-between">
                                <li><i class="icon-location-pin theme"></i> Tour Guide</li>
                                <li><i class="icon-briefcase theme"></i> Friendly Price</li>
                                <li><i class="icon-folder theme"></i> Reliable Tour Package</li>
                                
                            </ul>
                            <h4>Plan your journey with confidence. Explore. Discover. Delight.</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4 pe-4">
                    <div class="about-image" style="animation:none; background:transparent;">
                        <img src="{{ asset('royalwin/images/travel.png') }}" alt="">
                    </div>
                </div>
                <div class="col-lg-12">
                  
                </div>
            </div>
        </div>
    </div>
    <div class="white-overlay"></div>
</section>
<!-- about-us ends -->



<!-- Discount action starts -->
<section class="discount-action pt-4" style="background-image: url('{{ asset('royalwin/images/section-bg1.png') }}'); background-position:center;">
    <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url('{{ asset('royalwin/images/shape8.png') }}');"></div>
    <div class="container">
        <div class="call-banner rounded pt-10 pb-14">
            <div class="call-banner-inner w-75 mx-auto text-center px-5">
                <div class="trend-content-main">
                    <div class="trend-content mb-5 pb-2 px-5">
                        <h5 class="mb-1 theme">Love Where Your're Going</h5>
                        <h2><a href="detail-fullwidth.html">Explore Your Life, <span class="theme1"> Travel Where You Want!</span></a></h2>
                        <p>
                            J ECO CEYLON , Srilanka, your dream getaway is just a step away. From relaxing beaches to thrilling adventures, we’ll take you wherever your heart desires — in comfort and style.
                        </p>
                    </div>
                
                </div>
            </div>
        </div>     
    </div>    
    <div class="white-overlay"></div>
</section>


<!-- footer ends -->

<!-- Back to top start -->
<div id="back-to-top">
    <a href="#"></a>
</div>
<!-- Back to top ends -->

<!-- search popup -->
<div id="search1">
    <button type="button" class="close">×</button>
    <form>
        <input type="search" value="" placeholder="type keyword(s) here" />
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
</div>

<!-- login registration modal -->
<div class="modal fade log-reg" id="exampleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-body">
        <div class="post-tabs">
            <!-- tab navs -->
            <ul class="nav nav-tabs nav-pills nav-fill" id="postsTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button aria-controls="login" aria-selected="false" class="nav-link active" data-bs-target="#login" data-bs-toggle="tab" id="login-tab" role="tab" type="button">Login</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button aria-controls="register" aria-selected="true" class="nav-link" data-bs-target="#register" data-bs-toggle="tab" id="register-tab" role="tab" type="button">Register</button>
                </li>
            </ul>
            <!-- tab contents -->
            <div class="tab-content blog-full" id="postsTabContent">
                <!-- popular posts -->
                <div aria-labelledby="login-tab" class="tab-pane fade active show" id="login" role="tabpanel">
                    <div class="row">
                        <div class="col-lg-6">
                           <div class="blog-image rounded">
                            <a href="#" style="background-image: url('{{ asset('royalwin/images/trending/trending5.jpg') }}');"></a>
                            </div> 
                        </div>
                        <div class="col-lg-6">
                            <h4 class="text-center border-b pb-2">Login</h4>
                            <div class="log-reg-button d-flex align-items-center justify-content-between">
                                <button type="submit" class="btn btn-fb">
                                    <i class="fab fa-facebook"></i> Login with Facebook
                                </button>
                                <button type="submit" class="btn btn-google">
                                    <i class="fab fa-google"></i> Login with Google
                                </button>
                            </div>
                            <hr class="log-reg-hr position-relative my-4 overflow-visible">
                            <form method="post" action="#" name="contactform" id="contactform">
                                <div class="form-group mb-2">
                                    <input type="text" name="user_name" class="form-control" id="fname" placeholder="User Name or Email Address">
                                </div>
                                <div class="form-group mb-2">
                                    <input type="password" name="password_name" class="form-control" id="lpass" placeholder="Password">
                                </div>
                                <div class="form-group mb-2">
                                    <input type="checkbox" class="custom-control-input" id="exampleCheck">
                                    <label class="custom-control-label mb-0" for="exampleCheck1">Remember me</label>
                                    <a class="float-end" href="#">Lost your password?</a>
                                </div>
                                <div class="comment-btn mb-2 pb-2 text-center border-b">
                                    <input type="submit" class="nir-btn w-100" id="submit" value="Login">
                                </div>
                                <p class="text-center">Don't have an account? <a href="#" class="theme">Register</a></p>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Recent posts -->
                <div aria-labelledby="register-tab" class="tab-pane fade" id="register" role="tabpanel">
                    <div class="row">
                        <div class="col-lg-6">
                           <div class="blog-image rounded">
                            <a href="#" style="background-image: url('{{ asset('royalwin/images/trending/trending5.jpg') }}');"></a>
                            </div> 
                        </div>
                        <div class="col-lg-6">
                            <h4 class="text-center border-b pb-2">Register</h4>
                            <div class="log-reg-button d-flex align-items-center justify-content-between">
                                <button type="submit" class="btn btn-fb">
                                    <i class="fab fa-facebook"></i> Login with Facebook
                                </button>
                                <button type="submit" class="btn btn-google">
                                    <i class="fab fa-google"></i> Login with Google
                                </button>
                            </div>
                            <hr class="log-reg-hr position-relative my-4 overflow-visible">
                            <form method="post" action="#" name="contactform1" id="contactform1">
                                <div class="form-group mb-2">
                                    <input type="text" name="user_name" class="form-control" id="fname1" placeholder="User Name">
                                </div>
                                <div class="form-group mb-2">
                                    <input type="text" name="user_name" class="form-control" id="femail" placeholder="Email Address">
                                </div>
                                <div class="form-group mb-2">
                                    <input type="password" name="password_name" class="form-control" id="lpass1" placeholder="Password">
                                </div>
                                <div class="form-group mb-2">
                                    <input type="password" name="password_name" class="form-control" id="lrepass" placeholder="Re-enter Password">
                                </div>
                                <div class="form-group mb-2 d-flex">
                                    <input type="checkbox" class="custom-control-input" id="exampleCheck1">
                                    <label class="custom-control-label mb-0 ms-1 lh-1" for="exampleCheck1">I have read and accept the Terms and Privacy Policy?</label>
                                </div>
                                <div class="comment-btn mb-2 pb-2 text-center border-b">
                                    <input type="submit" class="nir-btn w-100" id="submit1" value="Register">
                                </div>
                                <p class="text-center">Already have an account? <a href="#" class="theme">Login</a></p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
@endsection
