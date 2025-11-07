@extends('royalwingsviews.layouts.app')

@section('title', $title)

@section('content')

    <!-- BreadCrumb Starts -->  
    <section class="breadcrumb-main pb-20 pt-14" style="background-image: url('{{ asset('royalwin/images/b4.jpg') }}');">
        <div class="section-shape section-shape1 top-inherit bottom-0" 
             style="background-image: url('{{ asset('royalwin/images/shape8.png') }}');"></div>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center">
                    <h1 class="mb-3">Beach</h1>
                    <nav aria-label="breadcrumb" class="d-block">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Beach</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <div class="dot-overlay"></div>
    </section>
    <!-- BreadCrumb Ends --> 

    <!-- about-us starts -->
    <section class="about-us pt-6 pb-0">
        <div class="container">
            <div class="about-image-box">
                <!-- ✅ Centered column, text left-aligned -->
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-sm-12 pe-lg-4">

                        <div class="about-content">
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b1.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Negombo Beach</h4>
                            </div>
                            <p class="mb-3">
                                Negombo is a lively beach town near Colombo, famous for its fishing lagoons and long sandy shores. The town offers a rich cultural experience with Dutch-era architecture and vibrant markets. Visitors can enjoy boat rides along the canals or relax on the beach. Seafood lovers will enjoy fresh catches at local restaurants. It is also a convenient stop for travelers arriving from the airport. <strong>Best months:</strong> December to April.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b2.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Mount Lavinia Beach</h4>
                            </div>
                            <p class="mb-3">
                                Mount Lavinia Beach is a popular urban beach close to Colombo. It is known for its soft golden sands, calm waves, and bustling beachfront restaurants. Visitors can enjoy sunset views and try local seafood delicacies. The beach is ideal for sunbathing, swimming, and evening strolls. Nearby hotels offer easy access to city amenities while providing a coastal retreat. <strong>Best months:</strong> December to March.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b3.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Kalutara Beach</h4>
                            </div>
                            <p class="mb-3">
                                Kalutara Beach is a palm-fringed coastline known for its relaxed atmosphere and river estuary. The iconic Kalutara Bodhiya temple adds cultural significance to the area. Visitors can enjoy long walks, water sports, and scenic photography. The beach is family-friendly and ideal for picnics. Coconut plantations surrounding the beach create a tropical ambiance. <strong>Best months:</strong> December to March.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b4.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Wadduwa Beach</h4>
                            </div>
                            <p class="mb-3">
                                Wadduwa is a calm beach destination lined with coconut palms and luxury resorts. Its gentle waves make it perfect for swimming and relaxing under the sun. The area is ideal for romantic getaways or quiet family vacations. Local restaurants serve fresh seafood and traditional Sri Lankan cuisine. Visitors can also explore nearby temples and cultural sites. <strong>Best months:</strong> October to April.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b5.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Hikkaduwa Beach</h4>
                            </div>
                            <p class="mb-3">
                                Hikkaduwa is a vibrant beach town on Sri Lanka’s southwest coast, famous for its coral reefs and crystal-clear waters. It is a hotspot for snorkeling and scuba diving, offering glimpses of colorful marine life. Surfers also flock here for consistent waves and lively surf schools. The town has a bustling nightlife with beach bars and restaurants. Visitors can also enjoy boat rides and seafood dining along the shore. <strong>Best months:</strong> December to March.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b6.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Mirissa Beach</h4>
                            </div>
                            <p class="mb-3">
                                Mirissa is a picturesque crescent-shaped beach known for its golden sands and turquoise waters. It is one of the best places in Sri Lanka for whale and dolphin watching. The calm waves make it ideal for swimming and beginner surfing. Beachfront cafes and restaurants create a relaxed, tropical atmosphere. Sunset views here are truly breathtaking. <strong>Best months:</strong> December to March.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b7.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Bentota Beach</h4>
                            </div>
                            <p class="mb-3">
                                Bentota is a serene beach destination famous for its calm waters and luxury resorts. It is perfect for water sports such as jet-skiing, windsurfing, and banana boat rides. The Bentota River offers scenic boat cruises through lush mangroves. Families and couples can enjoy relaxing on the soft sandy beaches. Local seafood restaurants provide fresh catches daily. <strong>Best months:</strong> November to April.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b8.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Unawatuna Beach</h4>
                            </div>
                            <p class="mb-3">
                                Unawatuna is one of Sri Lanka’s most famous beaches, known for its vibrant coral reefs and calm waters. Snorkeling and diving are popular activities, especially near the coral gardens. The beach is surrounded by palm trees and boutique hotels, creating a tropical paradise. Nightlife with beach bars and restaurants adds to the lively atmosphere. It is also a great spot to watch beautiful sunsets. <strong>Best months:</strong> November to April.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b9.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Dalawella Beach</h4>
                            </div>
                            <p class="mb-3">
                                Dalawella Beach is a small yet scenic beach famous for its iconic rope swing over the water. It is quieter than Unawatuna, offering a peaceful retreat. The beach is ideal for swimming, sunbathing, and photography. Coconut palms and golden sands enhance its tropical charm. Visitors can enjoy local seafood at nearby restaurants. <strong>Best months:</strong> November to March.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b10.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Weligama Beach</h4>
                            </div>
                            <p class="mb-3">
                                Weligama is a long, sandy beach perfect for beginner surfers and traditional stilt fishing. Its gentle waves make it safe for families and novice swimmers. The town offers surf schools and equipment rentals for visitors. Local markets and restaurants provide a taste of Sri Lankan coastal life. Sunset views from the beach are stunning. <strong>Best months:</strong> October to April.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b11.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Matara Beach</h4>
                            </div>
                            <p class="mb-3">
                                Matara Beach is a historic coastal town with quiet sandy shores and colonial architecture. Visitors can explore the Matara Fort and nearby fishing villages. The beach is ideal for swimming, sunbathing, and relaxing walks. Local markets offer fresh seafood and souvenirs. Its laid-back atmosphere attracts travelers seeking a less crowded experience. <strong>Best months:</strong> November to April.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b12.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Tangalle Beach</h4>
                            </div>
                            <p class="mb-3">
                                Tangalle is a serene and untouched beach with wide sandy stretches and lagoons. It is perfect for relaxation, sunbathing, and nature photography. Small coves and rocky outcrops add to its charm. Visitors can explore nearby fishing villages and coconut plantations. It is less commercialized, offering a peaceful retreat for travelers. <strong>Best months:</strong> December to April.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b13.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Casuarina Beach</h4>
                            </div>
                            <p class="mb-3">
                                Casuarina Beach is lined with beautiful casuarina trees and pristine sands. The calm waters are perfect for swimming and snorkeling. It is a serene east coast destination, ideal for nature lovers. Resorts along the beach provide comfortable stays and easy access to the shoreline. The beach has a peaceful, laid-back vibe. <strong>Best months:</strong> January to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b14.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Kankesanthurei Beach</h4>
                            </div>
                            <p class="mb-3">
                                Kankesanthurei Beach is located at Sri Lanka’s northern tip near Jaffna. It is quiet, with long sandy stretches and minimal crowds. Visitors can experience local fishing culture and explore nearby coastal villages. The beach is ideal for relaxation, photography, and cultural exploration. Its remote location adds to its untouched charm. <strong>Best months:</strong> May to October.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b15.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Point Pedro Beach</h4>
                            </div>
                            <p class="mb-3">
                                Point Pedro Beach is the northernmost beach of Sri Lanka, featuring wide sandy shores and calm waters. The beach is peaceful and largely untouched by tourism. It’s ideal for leisurely walks, photography, and observing local fishing activities. Visitors can enjoy the natural beauty and serene environment. The area is a perfect escape from crowded beaches. <strong>Best months:</strong> May to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b16.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Arugam Bay Beach</h4>
                            </div>
                            <p class="mb-3">
                                Arugam Bay is a world-renowned surfing destination located on the east coast. The beach has consistent waves suitable for surfers of all levels. A laid-back vibe with beachfront cafes and local eateries makes it perfect for relaxation. Wildlife enthusiasts can explore nearby lagoons and forest reserves. Sunset strolls along the long sandy beach are unforgettable. <strong>Best months:</strong> April to October.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b17.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Nilaveli Beach</h4>
                            </div>
                            <p class="mb-3">
                                Nilaveli, near Trincomalee, is a pristine east coast beach with powdery white sands and clear blue waters. It is an excellent spot for snorkeling and diving, especially around the Pigeon Island Marine National Park. The beach is quiet and less crowded, offering a peaceful escape. Visitors can enjoy long walks along the shore or explore nearby lagoons. Accommodations range from boutique hotels to beachfront cottages. <strong>Best months:</strong> May to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b18.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Pasikuda Beach</h4>
                            </div>
                            <p class="mb-3">
                                Pasikuda Beach is famous for its shallow and calm waters, making it ideal for swimming and water sports. The long stretch of golden sand is perfect for sunbathing and family outings. Resorts along the coast provide luxurious accommodations and easy access to the beach. Snorkeling and boating are popular activities here. The beach has a serene, tropical vibe. <strong>Best months:</strong> March to October.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b19.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Kalkuda Beach</h4>
                            </div>
                            <p class="mb-3">
                                Kalkuda is a quiet east coast beach known for its clear waters and peaceful surroundings. Visitors can enjoy swimming, snorkeling, and long walks along the shore. The beach is ideal for travelers seeking solitude and natural beauty. Nearby villages offer cultural experiences and fresh seafood. It is a hidden gem off the typical tourist trail. <strong>Best months:</strong> May to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/b20.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Uppuweli Beach</h4>
                            </div>
                            <p class="mb-3">
                                Uppuweli Beach, near Trincomalee, offers tranquility and minimal crowds. Its clear waters and gentle waves make it ideal for swimming and relaxation. Visitors can explore nearby lagoons and forested areas. Coconut palms and untouched sands create a tropical paradise. It’s perfect for travelers looking for a quiet escape. <strong>Best months:</strong> May to October.
                            </p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
                            

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about-us ends -->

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

@endsection
