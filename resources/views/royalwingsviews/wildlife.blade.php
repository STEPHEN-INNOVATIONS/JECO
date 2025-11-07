@extends('royalwingsviews.layouts.app')

@section('title', $title)

@section('content')

    <!-- BreadCrumb Starts -->  
    <section class="breadcrumb-main pb-20 pt-14" style="background-image: url('{{ asset('royalwin/images/w4.jpg') }}');">
        <div class="section-shape section-shape1 top-inherit bottom-0" 
             style="background-image: url('{{ asset('royalwin/images/shape8.png') }}');"></div>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center">
                    <h1 class="mb-3">Wild Life</h1>
                    <nav aria-label="breadcrumb" class="d-block">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Wild Life</li>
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
                                <img src="{{ asset('royalwin/images/w1.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Chundikulam Bird Sanctuary (Chundikulam National Park)</h4>
                            </div>
                            <p class="mb-3">
                                Located in the Northern Province (Jaffna District), Chundikulam is a coastal wetland and lagoon ecosystem famous for thousands of migratory birds. You can see flamingos, pelicans, painted storks, and other water birds during the migratory season. The sanctuary features salt marshes, dunes, and mangroves, supporting rich biodiversity. It’s a paradise for birdwatchers and photographers. <strong>Best months to visit:</strong> November to March, when migratory birds arrive from northern Asia.
                            </p>
                            
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w2.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Delft Island Wildlife Area</h4>
                            </div>
                            <p class="mb-3">
                                Delft Island, part of the Northern Province (Jaffna District), has unique wildlife including wild ponies, waterfowl, and lizards. Its arid terrain and coral reefs create a distinctive ecosystem. Visitors can explore beaches, rocky landscapes, and historical sites. The island offers a combination of wildlife and cultural experiences. It is a remote and off-the-beaten-path destination. <strong>Best months to visit:</strong> May to September.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w3.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Madhu Road National Park</h4>
                            </div>
                            <p class="mb-3">
                                Located in the Northern Province (Mannar District), this park features dry monsoon forest and grasslands. It supports elephants, leopards, sloth bears, and various deer species. The area has great cultural and religious significance along with its natural beauty. Birdlife is also abundant, with both resident and migratory species. <strong>Best months to visit:</strong> June to September, when roads are dry and animals are active.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w4.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Kokkilai Sanctuary</h4>
                            </div>
                            <p class="mb-3">
                                Situated in the Northern Province (Mullaitivu District), Kokkilai is a coastal wetland with migratory and resident birds, elephants, and monkeys. The sanctuary features lagoons, marshes, and mangroves. Visitors can enjoy birdwatching and photography. It is a peaceful location with limited tourist traffic. Seasonal water levels attract diverse species throughout the year. <strong>Best months to visit:</strong> December to March.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w5.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Wilpattu National Park</h4>
                            </div>
                            <p class="mb-3">
                                Wilpattu, located in the Northwestern Province (Anuradhapura & Puttalam Districts), is Sri Lanka’s largest national park. It is famous for leopards, sloth bears, elephants, and spotted deer. The park is less crowded, offering a more serene and private safari experience. Wilpattu features unique “Willus” (natural lakes) that attract birds and wildlife. Visitors can enjoy both jeep safaris and nature photography. <strong>Best months to visit:</strong> February to October.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w6.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Ritigala Forest Reserve</h4>
                            </div>
                            <p class="mb-3">
                                Ritigala, in Anuradhapura District, is an ancient forest reserve with monkey populations, birds, and reptiles. The forest is intertwined with historic Buddhist monastery ruins. Visitors can trek through dense forests and small streams while enjoying both nature and heritage. Rare medicinal plants grow here, adding to its ecological value. The site offers a peaceful retreat for eco-tourists and history enthusiasts. <strong>Best months to visit:</strong> February to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w7.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Minneriya National Park</h4>
                            </div>
                            <p class="mb-3">
                                Located in the North Central Province (Minneriya & Polonnaruwa Districts), Minneriya is famous for the “Elephant Gathering,” where hundreds of elephants congregate near the reservoir. Other wildlife includes sambar deer, water buffalo, leopards, and crocodiles. The park is ideal for safari tours during the dry season when animals gather at water sources. Birdwatchers can spot pelicans, storks, and egrets. Its grasslands and lakes create a scenic safari experience. <strong>Best months to visit:</strong> May to October.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w8.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Kaudulla National Park</h4>
                            </div>
                            <p class="mb-3">
                                Situated near Polonnaruwa District, Kaudulla is famous for its large elephant herds and waterbirds. Other common animals include leopards, sambar deer, and monkeys. Visitors enjoy jeep safaris around the Kaudulla reservoir and open grasslands. The park is quieter than Minneriya, offering a more peaceful wildlife experience. Seasonal water levels attract migrating animals, enhancing safari sightings. <strong>Best months to visit:</strong> August to December.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w9.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Somawathiya National Park</h4>
                            </div>
                            <p class="mb-3">
                                Somawathiya is in the North Central Province (Anuradhapura District) and features forests, wetlands, and river systems. Elephants, leopards, sambar deer, and crocodiles are commonly seen. The park is also rich in birdlife, including pelicans and storks. Safaris offer a mix of wetland and forest wildlife experiences. It is less visited, giving a serene environment for nature lovers. <strong>Best months to visit:</strong> May to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w10.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Angammedilla National Park</h4>
                            </div>
                            <p class="mb-3">
                                Angammedilla is in the North Central Province (Polonnaruwa District) and features forests, rivers, and reservoirs. Wildlife includes elephants, leopards, sambar deer, and wild boar. The park is ideal for safari tours and photography. Its wetlands attract a variety of birds. Visitors can enjoy both forest and grassland habitats in one location. <strong>Best months to visit:</strong> November to May.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w11.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Wasgamuwa National Park</h4>
                            </div>
                            <p class="mb-3">
                                Wasgamuwa, in the North Central Province, is known for elephants, leopards, and sambar deer. Its undisturbed forests, rivers, and grasslands make it a perfect safari destination. Bird species include peacocks, hornbills, and kingfishers. The park is less crowded than Yala or Udawalawe, offering peaceful wildlife encounters. Guided jeep tours provide excellent wildlife spotting opportunities. <strong>Best months to visit:</strong> May to September and November to May (Monsoon season).
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w12.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Galgamuwa Forest Reserve</h4>
                            </div>
                            <p class="mb-3">
                                Galgamuwa, in the North Central Province, is a dry-zone forest reserve. Wildlife includes elephants, monkeys, leopards, and birds. Visitors can trek and spot wildlife while exploring the forest trails. Its remote location provides a peaceful natural environment. Eco-tourism and photography are recommended activities. <strong>Best months to visit:</strong> November to May.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w13.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Yodha Ela Wetlands</h4>
                            </div>
                            <p class="mb-3">
                                Situated in the North Central Province, Yodha Ela is a wetland area supporting elephants, waterfowl, and small mammals. The wetlands are ideal for eco-tourists and birdwatchers. Walking trails and small boat tours allow close interaction with nature. Its tranquil environment offers a quiet wildlife experience. Seasonal water levels attract diverse species, especially during dry months.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w14.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Horton Plains National Park</h4>
                            </div>
                            <p class="mb-3">
                                Horton Plains, a scenic highland plateau in the Nuwara Eliya District, is part of Sri Lanka’s central mountains. Known for its cloud forests, sambar deer, purple-faced langurs, and endemic birds, it offers breathtaking trails leading to World’s End and Baker’s Falls. The cool climate and misty landscapes make it ideal for trekking and photography. The best time to visit is early morning (6–10 AM) to enjoy clear views before the mist sets in. <strong>Best months to visit:</strong> January to March, though August and September also provide pleasant visiting conditions.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w15.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">World’s End Trail</h4>
                            </div>
                            <p class="mb-3">
                                This famous trail in Nuwara Eliya District passes through cloud forests, grasslands, and streams. Wildlife includes sambar deer, purple-faced langurs, and endemic birds. The trail culminates at World’s End, offering breathtaking cliff-top views. Trekkers can also see small mammals and reptiles along the path. The trail is suitable for day hikes and photography. <strong>Best months to visit:</strong> December to May.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w16.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Galway’s Land National Park</h4>
                            </div>
                            <p class="mb-3">
                                Central Province (Nuwara Eliya District), this small park lies within Nuwara Eliya town, surrounded by misty hills and cool climate. It’s a birdwatcher’s haven, home to endemic species like the Sri Lanka white-eye and yellow-eared bulbul. The park also shelters sambar deer, wild boar, and giant squirrels. It’s one of the best urban parks in the country for a short walk in nature.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w17.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Udawatta Kele Sanctuary</h4>
                            </div>
                            <p class="mb-3">
                                Located in Kandy District, this sanctuary is a small urban forest near the city center. It is home to monkeys, birds, butterflies, and small mammals. Visitors can enjoy easy walking trails and nature photography. The forest also has historical significance with ancient reservoirs and ruins. It is perfect for a short wildlife experience within Kandy. <strong>Best months to visit:</strong> December to April.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w18.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Knuckles Mountain Range</h4>
                            </div>
                            <p class="mb-3">
                                The Knuckles Mountains are in Central Sri Lanka (Matale & Kandy Districts) and are known for their unique biodiversity. Wildlife includes leopards, sambar deer, wild boar, and numerous endemic birds and plants. Trekkers can explore cloud forests, rivers, and waterfalls along well-marked trails. The area is also culturally significant with traditional villages and organic tea plantations. Its misty peaks offer breathtaking views. <strong>Best months to visit:</strong> December to March and June to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w19.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Victoria-Randenigala Forest Reserve</h4>
                            </div>
                            <p class="mb-3">
                                Situated in Central Province, this reserve connects the Victoria and Randenigala dams. Wildlife includes elephants, monkeys, and endemic birds. Trekking paths allow visitors to explore forested areas and streams. Its remote location ensures minimal tourist crowds. Eco-tourism and photography are popular activities. <strong>Best months to visit:</strong> December to April.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w20.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Yala National Park</h4>
                            </div>
                            <p class="mb-3">
                                Located in Southeastern Sri Lanka (Monaragala & Hambantota Districts), Yala is the most visited national park in the country. It is famous for its leopard population, along with elephants, sloth bears, crocodiles, and diverse bird species. Visitors can enjoy thrilling jeep safaris through its varied landscapes of forests, grasslands, and lagoons. The park is also home to many endemic reptiles and butterflies. Yala’s natural beauty combines wildlife with scenic wetlands and rivers. <strong>Best months to visit:</strong> February to July.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w21.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Bundala National Park</h4>
                            </div>
                            <p class="mb-3">
                                Bundala is a UNESCO Ramsar wetland site located in Hambantota District, Southern Sri Lanka. It is famous for migratory birds, including flamingos, storks, and pelicans, as well as elephants and crocodiles. The park features lagoons, mangroves, and dry plains. Safaris are ideal for birdwatching and photographing wildlife in natural habitats. Bundala provides an excellent mix of coastal, wetland, and dry zone biodiversity. <strong>Best months to visit:</strong> September to April.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w22.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Lunugamvehera National Park</h4>
                            </div>
                            <p class="mb-3">
                                Southern Province (Hambantota District), Lunugamvehera National Park connects Yala and Udawalawe, forming an important wildlife corridor for elephants and other animals. The park surrounds the Lunugamvehera Reservoir, supporting diverse birdlife and aquatic species. You can spot elephants, spotted deer, wild buffalo, crocodiles, and many bird species. It’s a peaceful park with fewer crowds, ideal for quiet safaris and birdwatching. <strong>Best months to visit:</strong> May to September, during the dry season when animals gather near water.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w23.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Kataragama Forest Reserve</h4>
                            </div>
                            <p class="mb-3">
                                Located in Uva Province, Kataragama Forest Reserve is home to elephants, leopards, monkeys, and endemic birds. The forest surrounds sacred sites, combining wildlife with cultural significance. Walking trails provide opportunities for nature observation and eco-tourism. Its tranquil environment attracts fewer tourists. Wildlife photography and trekking are popular activities. <strong>Best months to visit:</strong> March to October.
                            </p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w24.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Hiyare Reservoir Forest Reserve</h4>
                            </div>
                            <p class="mb-3">
                                Located in Galle District, this forest surrounds the Hiyare Reservoir and is rich in birds, monkeys, and butterflies. Walking trails provide opportunities for nature walks and wildlife observation. The area also supports endemic plant species and freshwater ecosystems. It is a quiet and serene environment, ideal for eco-tourists. Visitors can combine wildlife viewing with scenic photography of the reservoir. <strong>Best months to visit:</strong> February to April and July to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w25.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Kanneliya Rainforest Reserve</h4>
                            </div>
                            <p class="mb-3">
                                Kanneliya is in Galle & Matara Districts, a tropical rainforest with high biodiversity. Wildlife includes leopards, monkeys, sambar deer, and endemic birds. Visitors can trek through dense forests, streams, and waterfalls. The reserve is a UNESCO biodiversity hotspot with rare flora and fauna. Guided treks provide the best chance to spot wildlife. <strong>Best months to visit:</strong> December to April.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w26.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Sinharaja Forest Reserve</h4>
                            </div>
                            <p class="mb-3">
                                Located in Southwestern Sri Lanka (Rathnapura & Galle Districts), Sinharaja is a UNESCO World Heritage rainforest. It is home to endemic birds, reptiles, amphibians, and mammals such as the purple-faced langur. Visitors can enjoy guided treks through dense forests and pristine streams. Its rich biodiversity and misty canopy make it a haven for eco-tourists and researchers. Trails range from easy walks to more challenging hikes. <strong>Best months to visit:</strong> December to April and July to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w27.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Sinharaja Rainforest Trails</h4>
                            </div>
                            <p class="mb-3">
                                Part of Sinharaja Forest Reserve in Galle & Rathnapura Districts, these trails allow visitors to explore dense rainforest ecosystems. Wildlife includes purple-faced langurs, leopards, endemic birds, and reptiles. Trekking trails pass streams, waterfalls, and canopy areas. The forest is UNESCO-protected for its high biodiversity. Guided walks enhance wildlife spotting. <strong>Best months to visit:</strong> December to April and July to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w28.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Peak Wilderness Sanctuary</h4>
                            </div>
                            <p class="mb-3">
                                Located in Central Province (Nuwara Eliya & Kandy Districts), Peak Wilderness is known for elephants, leopards, sambar deer, and endemic birds. Its dense forests and mountainous terrain make it ideal for trekking and wildlife spotting. Rare flora and fauna thrive in this sanctuary. Guided hikes offer the best chance to see wildlife. The cool climate and misty mountains enhance the natural experience. <strong>Best months to visit:</strong> December to April.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w29.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Udawalawe National Park</h4>
                            </div>
                            <p class="mb-3">
                                Situated in Sabaragamuwa and Southern Provinces, Udawalawe is renowned for large herds of elephants roaming freely. Other animals include water buffalo, sambar deer, and monitor lizards. The park is smaller and more open than Yala, making wildlife spotting easier. Safari tours provide excellent opportunities for photography and close encounters with wildlife. The Udawalawe reservoir adds scenic charm to the park. <strong>Best months to visit:</strong> December to March and May to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w30.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Kalametiya Bird Sanctuary</h4>
                            </div>
                            <p class="mb-3">
                                Located in Hambantota District, Kalametiya is a coastal wetland sanctuary home to migratory birds, flamingos, herons, and egrets. The area also hosts small mammals and reptiles. Walking trails and observation towers make birdwatching easy. The sanctuary combines mangroves, lagoons, and sandy shores for diverse habitats. It is ideal for eco-tourists and photographers. <strong>Best months to visit:</strong> November to April.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w31.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Pigeon Island National Park</h4>
                            </div>
                            <p class="mb-3">
                                Located in Trincomalee District, Pigeon Island is famous for its coral reefs, tropical fish, and sea turtles. Snorkeling and diving offer close-up encounters with marine biodiversity. The island has two small islands connected by shallow waters. It is ideal for a day trip with clear waters and scenic beaches. Visitors must follow conservation guidelines to protect the fragile ecosystem. <strong>Best months to visit:</strong> May to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w32.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Gal Oya National Park</h4>
                            </div>
                            <p class="mb-3">
                                Gal Oya is located in Uva Province (Ampara & Badulla Districts) and is famous for boat safaris on the Senanayake Samudra reservoir. Visitors can spot elephants swimming across the lake, along with leopards, sloth bears, and crocodiles. The park’s wetland ecosystem attracts numerous waterbirds. Its unique combination of forest, grasslands, and reservoir makes it perfect for wildlife photography. Guided boat trips provide a close-up wildlife experience. <strong>Best months to visit:</strong> May to July.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w33.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Lahugala Kitulana National Park</h4>
                            </div>
                            <p class="mb-3">
                                Located in Ampara District, Lahugala is a small park famous for elephants and its tranquil environment. Other wildlife includes leopards, water buffalo, sambar deer, and monkeys. The park features grasslands, small forests, and the Lahugala tank, which attracts birds and aquatic species. It is less crowded than other parks, making it ideal for peaceful wildlife viewing. Jeep safaris allow close encounters with elephants in their natural habitat. <strong>Best months to visit:</strong> May to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w34.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Kumana National Park (Yala East)</h4>
                            </div>
                            <p class="mb-3">
                                Situated in Ampara District, Kumana is a haven for birdwatchers, with flamingos, storks, pelicans, and herons. Elephants, leopards, and water buffalo are also spotted here. Its lagoons, marshes, and sand dunes create diverse habitats for wildlife. The park is quieter than Yala, offering more intimate safari experiences. Safaris and photography tours are popular here. <strong>Best months to visit:</strong> April to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w35.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Maduru Oya National Park</h4>
                            </div>
                            <p class="mb-3">
                                Located in Uva and Eastern Provinces, Maduru Oya is a park with forests, reservoirs, and grasslands. It is home to elephants, leopards, water buffalo, and sambar deer. Bird species are abundant due to wetlands and reservoirs. Jeep safaris and birdwatching are popular activities. Its remote location makes it a quiet and scenic wildlife experience. <strong>Best months to visit:</strong> March to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w36.jpg') }}" style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Flood Plains National Park</h4>
                            </div>
                            <p class="mb-3">
                                North Central Province (Polonnaruwa District), located along the Mahaweli River, this park protects seasonal floodplains that provide rich grazing for wildlife. It’s known for large herds of elephants, deer, and water birds that migrate between Wasgamuwa and Somawathiya parks. The landscape changes dramatically with the monsoon, creating vibrant wetlands. The park is also crucial for maintaining the Mahaweli River ecosystem. <strong>Best months to visit:</strong> March to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w37.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Anawilundawa Wetland Sanctuary</h4>
                            </div>
                            <p class="mb-3">
                                Located in North Western Province (Puttalam District), Anawilundawa is a Ramsar wetland famous for migratory birds, including flamingos, herons, and storks. It also hosts freshwater turtles and water snakes. Visitors can enjoy birdwatching and nature photography along walking trails. The wetland’s lagoons and paddy fields create diverse habitats. It is a peaceful sanctuary away from crowded tourist areas. <strong>Best months to visit:</strong> October to April.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w38.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Horagolla National Park</h4>
                            </div>
                            <p class="mb-3">
                                Western Province (near Nittambuwa, Gampaha District), Horagolla is one of the smallest national parks in Sri Lanka, rich in low-country evergreen forest. It’s home to monkeys, squirrels, porcupines, and numerous bird species, offering a quick nature escape from Colombo. The park was once part of the Horagolla Walauwa estate of the Bandaranaike family. It’s ideal for a half-day visit, nature walk, or birdwatching. <strong>Best months to visit:</strong> May to September.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w39.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Hikkaduwa Coral Sanctuary</h4>
                            </div>
                            <p class="mb-3">
                                Situated in Galle District, Hikkaduwa Coral Sanctuary protects coral reefs and marine life. Visitors can see colorful corals, tropical fish, sea turtles, and reef crabs. Snorkeling and glass-bottom boat tours are popular. The sanctuary combines marine biodiversity with beautiful coastal scenery. Efforts are ongoing to conserve the delicate coral ecosystems. <strong>Best months to visit:</strong> November to April.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/w40.jpg') }}"  style="width:80%; height:auto;">
                                <h4 class="mt-3 mb-2">Maduganga Estuary</h4>
                            </div>
                            <p class="mb-3">
                                Located in Galle District, Maduganga is a mangrove estuary home to monkeys, monitor lizards, and numerous bird species. Boat tours through the estuary provide scenic views and wildlife spotting. The area supports diverse aquatic life and small mammals. Visitors can explore islands within the estuary. It is a tranquil environment suitable for eco-tourists and photographers. <strong>Best months to visit:</strong> October to April.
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
