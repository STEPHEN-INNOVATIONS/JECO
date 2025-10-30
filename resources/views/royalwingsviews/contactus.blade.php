@extends('royalwingsviews.layouts.app')
@section('title', $title)
@section('content')
<body>

<!-- BreadCrumb Starts -->  
<section class="breadcrumb-main pb-20 pt-14" style="background-image: url('{{ asset('royalwin/images/bg/p19.jpg') }}');">
    <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url('{{ asset('royalwin/images/shape8.png') }}');"></div>
    <div class="breadcrumb-outer">
        <div class="container">
            <div class="breadcrumb-content text-center">
                <h1 class="mb-3">Contact Us</h1>
                <nav aria-label="breadcrumb" class="d-block">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/" style="color: #7cc726;">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <div class="dot-overlay"></div>
</section>
<!-- BreadCrumb Ends --> 

<!-- contact starts -->
<section class="contact-main pt-6 pb-60">
    <div class="container">
        <div class="contact-info-main mt-0">
            <div class="row">
                <div class="col-lg-10 col-offset-lg-1 mx-auto">
                    <div class="contact-info bg-white">
                        <div class="contact-info-title text-center mb-4 px-5">
                            <h3 class="mb-1">INFORMATIONS ABOUT US</h3>
                            <p class="mb-0">"Get to know who we are, what we do, and how we make your journeys memorable."</p>
                        </div>
                        <div class="contact-info-content row mb-1">
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="info-item bg-lgrey px-4 py-5 border-all text-center rounded">
                                    <div class="info-icon mb-2">
                                        <i class="fa fa-map-marker-alt theme"></i>
                                    </div>
                                    <div class="info-content">
                                        <h3>Office Location</h3>
                                        <p class="m-0">Address. No. 214/11/2, Kandy Road, Karalliyadda, Kandy , Sri Lanka</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="info-item bg-lgrey px-4 py-5 border-all text-center rounded">
                                    <div class="info-icon mb-2">
                                        <i class="fa fa-phone theme"></i>
                                    </div>
                                    <div class="info-content">
                                        <h3>Phone Number</h3>
                                        <p class="m-0">+94 76 454 0560</p>
                                    
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-12 mb-4">
                                <div class="info-item bg-lgrey px-4 py-5 border-all text-center rounded">
                                    <div class="info-icon mb-2">
                                        <i class="fa fa-envelope theme"></i>
                                    </div>
                                    <div class="info-content ps-4">
                                        <h3>Email Address</h3>
                                        <p class="m-0">jecceylon@gmail.com</p>                         
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="map rounded overflow-hidden mb-md-4">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7914.795121493213!2d80.75968258729846!3d7.309155262493858!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae36056287b9055%3A0xdfaf3b894a3614a8!2sKaralliyadda!5e0!3m2!1sen!2slk!4v1759997303854!5m2!1sen!2slk"
                                    width="100%"
                                    height="500"
                                    style="border:0;"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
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