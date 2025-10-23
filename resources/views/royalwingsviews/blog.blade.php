@extends('royalwingsviews.layouts.app')

@section('title', $title)

@section('content')
<!-- BreadCrumb Starts -->  
<section class="breadcrumb-main pb-20 pt-14" style="background-image: url('{{ asset('royalwin/images/9.webp') }}');">
    <div class="section-shape section-shape1 top-inherit bottom-0" 
         style="background-image: url('{{ asset('images/shape8.png') }}');">
    </div>

    <div class="breadcrumb-outer">
        <div class="container">
            <div class="breadcrumb-content text-center">
                <h1 class="mb-3">Blog</h1>
                <nav aria-label="breadcrumb" class="d-block">
                    <ul class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Blog</li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <div class="dot-overlay"></div>
</section>
<!-- BreadCrumb Ends --> 

<!-- Gallery starts -->
<div class="gallery pb-0 pt-6">
    <div class="container">
        <div class="section-title mb-6 text-center w-75 mx-auto">
            <h4 class="mb-1 theme1">Our Gallery</h4>
        </div>

        <div class="row blog-main">
            @foreach($blogs as $blog)
                @php
                    $images = is_array($blog->images) 
                        ? $blog->images 
                        : (is_string($blog->images) ? json_decode($blog->images, true) : []);
                @endphp

                @foreach($images as $image)
                    <div class="col-lg-4 col-md-6 col-sm-12 mansonry-item">
                        <div class="gallery-item mb-4 rounded overflow-hidden">
                            <div class="gallery-image position-relative">
                                <img src="{{ asset('storage/blogs/' . $image) }}" class="img-fluid gallery-img" alt="{{ $blog->title ?? 'Blog Image' }}">
                                <div class="overlay"></div>
                            </div>
                            <div class="gallery-content">
                                <ul class="list-inline text-center mt-2 mb-2">
                                    <li class="list-inline-item">
                                        <a href="{{ asset('storage/blogs/' . $image) }}" data-lightbox="gallery" data-title="{{ $blog->title ?? 'Blog Image' }}">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </li>
                                    <li class="list-inline-item"><a href="/tourpackages"><i class="fa fa-link"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>
</div>

<!-- Custom CSS for uniform images -->
<style>
.gallery-item {
    overflow: hidden;
    border-radius: 8px;
}

.gallery-image {
    width: 100%;
    height: 250px; /* fixed height */
    overflow: hidden;
    position: relative;
}

.gallery-image .gallery-img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* maintains aspect ratio, fills container */
    object-position: center;
    display: block;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .gallery-image {
        height: 200px;
    }
}

@media (max-width: 480px) {
    .gallery-image {
        height: 150px;
    }
}
</style>
@endsection
