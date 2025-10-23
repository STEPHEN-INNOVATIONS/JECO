@extends('royalwingsviews.layouts.app')

@section('title', $title)

@section('content')

    <!-- BreadCrumb Starts -->  
    <section class="breadcrumb-main pb-20 pt-14" style="background-image: url('{{ asset('royalwin/images/n5.jpg') }}');">
        <div class="section-shape section-shape1 top-inherit bottom-0" 
             style="background-image: url('{{ asset('royalwin/images/shape8.png') }}');"></div>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center">
                    <h1 class="mb-3">Nature</h1>
                    <nav aria-label="breadcrumb" class="d-block">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Nature</li>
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
                                <img src="{{ asset('royalwin/images/n1.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Kandy Lake (Bogambara Lake)                                </h4>
                            </div>
                            <p class="mb-3">
                                Situated at the heart of Kandy city, Kandy Lake is an artificial lake built in 1807 by King Sri Wickrama Rajasinghe. The calm waters reflect the nearby Temple of the Tooth and surrounding hills, creating a picturesque view. Visitors can take a leisurely walk or boat ride while enjoying the cool mountain breeze. The lake also attracts many birds, adding a touch of natural life to the cultural capital.
                            </p>
                            

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/n2.jpg') }}" 
                                     style="width:45%; height:auto;">
                            
                                <!-- Title under image with small spacing -->
                                <h4 class="mt-3 mb-2">Rangala Natural Pool
                                </h4>
                            </div>
                            
                            <p class="mb-3">
                                A hidden gem in the Rangala area near Teldeniya, this natural pool is surrounded by lush forests and tea estates. The crystal-clear water, shaped by a stream flowing through rocks, makes it a favorite spot for swimming and picnicking. It’s an offbeat location perfect for those seeking peace away from crowded tourist spots. The cool mountain air and scenic greenery enhance the refreshing experience.

                            </p>
                        </div>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n3.jpg') }}" 

                                 style="width:45%; height:auto;">
                        
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Galaboda Waterfall

                            </h4>
                        </div>
                        
                        <p class="mb-3">
                            Located near the Galaboda waterfall between Nawalapitiya and Watawala, this natural pool offers a refreshing dip in a serene environment. The surrounding forests and tea plantations make it one of the most scenic natural swimming areas in the central hills. It’s a peaceful retreat, ideal for nature photography and relaxation. Travelers often combine a visit here with the nearby Galaboda Falls hike.

                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n4.jpg') }}" 

                                 style="width:45%; height:auto;">
                        
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2"> Hanthana Mountain Range 
                            </h4>
                        </div>
                        
                        <p class="mb-3">             
                        The Hanthana Range is located just outside Kandy, stretching across the Central Highlands.It’s a popular hiking area with seven main peaks, offering views of Kandy city and the Knuckles Range.The area is home to rare birds and butterflies, and attracts students and nature enthusiasts year-round.The hike ranges from easy to moderate, depending on the trail chosen.

                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n5.jpg') }}" 
                                  
                                 style="width:45%; height:auto;">
                        
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Bible Rock (Bathalegala)


                            </h4>
                        </div>
                        
                        <p class="mb-3">
                            Bible Rock, known locally as Bathalegala, rises prominently near Aranayake in the Kegalle District. Its flat top resembles an open book, giving it the name “Bible Rock. ”The moderate hike offers wide views of the central highlands, including Kadugannawa and Alagalla.It’s a favorite for short treks and photography.

                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n6.jpg') }}" 
                                 style="width:45%; height:auto;">   
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Riverston 
                            </h4>
                        </div>
                        
                        <p class="mb-3">
                            Riverston lies in the Matale District, within the Knuckles Mountain Range, known for its misty landscapes and strong wind gaps.It features popular spots like Mini World’s End and Pitawala Pathana, offering dramatic views of valleys and mountains.The area is rich in flora, waterfalls, and birdlife, making it perfect for hiking and nature photography.It’s also less commercialized, giving visitors a peaceful mountain experience.

                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n7.jpg') }}"             
                                 style="width:45%; height:auto;">
                        
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Lakegala Rock (Central Province)
                            </h4>
                        </div>
                        
                        <p class="mb-3">
                            Lakegala Rock is a steep, pyramid-shaped mountain near Meemure Village in the Knuckles Range.It’s linked to Ravana legends and offers one of the most adventurous climbs in Sri Lanka.The trail is challenging, requiring local guidance through dense forest paths.At the summit, hikers are rewarded with incredible views of the valleys below.


                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n8.jpg') }}" 
                
                                 style="width:45%; height:auto;">
                        
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Dunhinda Falls


                            </h4>
                        </div>
                        
                        <p class="mb-3">
                            Located near Badulla town, Dunhinda Falls is known for its graceful, misty spray that gives it a dreamlike quality. The name “Dunhinda” means “smoky,” inspired by the waterfall’s misty appearance. The short trek through the forest to reach it is equally beautiful, filled with butterflies and small streams. Local legends and its romantic setting make it a popular spot among locals and tourists alike.

                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n9.jpg') }}" 
                             
                                 style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Thangamale Sanctuary 

                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Thangamale Sanctuary lies near Haputale, close to the Adisham Bungalow.It’s a small forest reserve known for its birdlife, butterflies, and peaceful walking trails.The 4 km trail through misty forests offers stunning views of the southern plains.It’s perfect for light hiking and birdwatching, especially for nature photographers.
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n10.jpg') }}" 
                            
                                 style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Ella Rock
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Ella Rock is one of Sri Lanka’s most popular hiking destinations, offering panoramic views of valleys, tea plantations, and villages below. The 2-hour trek passes through railway lines, pine forests, and open hills. At the summit, you’re rewarded with breathtaking views and a peaceful breeze above the clouds. It’s a favorite for both adventure seekers and photographers. Early morning hikes are best to catch the sunrise and avoid mist.

                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n11.jpg') }}" 
                             
                                 style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Ravana Falls

                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Located just a few kilometers from Ella, Ravana Falls cascades down in three tiers, surrounded by lush greenery. The waterfall is linked to the legend of King Ravana from the Ramayana, adding mythical value to its natural beauty. During the rainy season, the waterfall becomes powerful and majestic. It’s a great spot for photography and short nature walks. The nearby Ravana Cave can also be explored for added adventure.

                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n12.jpg') }}" 
                                 style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Namunukula Mountain 


                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Namunukula, meaning “Nine Peaks,” is the highest mountain in the Uva Province, overlooking Badulla and Bandarawela.It’s a challenging hike that passes through tea plantations, forests, and grasslands.From the top, hikers can enjoy panoramic views of Ella, Haputale, and the eastern plains.It’s also a key ecological zone for endemic species.

                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n13.jpg') }}" 
                                 style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Ohiya


                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Ohiya is a peaceful mountain village located near Horton Plains, famous for its untouched nature and quiet charm. The train journey to Ohiya is one of the most scenic routes in Sri Lanka, passing through forests, tunnels, and misty hills. From here, travelers can access Horton Plains, Bambarakanda Falls, and various hiking trails. It’s a great escape for those seeking solitude and fresh mountain air.

                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n14.jpg') }}" 
                                 alt="Dowa Rajamaha Viharaya
 "                               style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2"> Lipton’s Seat
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Lipton’s Seat, located near Haputale, is a stunning viewpoint named after tea pioneer Sir Thomas Lipton. It offers panoramic views of endless tea estates stretching across several provinces. Visitors can hike or take a tuk-tuk through tea plantations to reach the top. Early mornings are ideal for catching a breathtaking sunrise above the misty hills. It’s a perfect blend of history, culture, and natural splendor.

                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n15.jpg') }}" 
                               
                              style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Haputale Mountain Range


                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Haputale is a charming hill town surrounded by rolling mountains, pine forests, and tea gardens. The region’s cool air and misty views make it ideal for scenic walks and quiet getaways. You can visit Dambatenne Tea Factory, hike nearby peaks, or relax in cozy lodges overlooking valleys. The Haputale viewpoint offers a mesmerizing sight of the southern plains on clear days.
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n16.jpg') }}" 
                                     style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2"> Bambarakanda Falls 
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Bambarakanda Falls is the tallest waterfall in Sri Lanka, standing at 263 meters. Hidden among pine forests near Kalupahana, this magnificent waterfall cascades gracefully down a rock face, creating a breathtaking sight. The surrounding area offers scenic hikes and viewpoints that showcase the beauty of the hill country. A small pool at the base invites visitors to cool off in the mountain water. It’s a perfect place for peaceful relaxation and nature photography.

                        </p>

                        
                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n17.jpg') }}" 
                                 alt="Beeralu Lace Making


 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Belihuloya

                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Belihuloya is a serene eco-village located between the hill country and the lowlands. The region is surrounded by rivers, waterfalls, and mountain ranges, offering ideal conditions for adventure and nature-based tourism. Visitors can enjoy activities such as trekking, canoeing, and birdwatching. The cool air and tranquil environment make it a wonderful getaway for relaxation and wellness retreats. Belihuloya is also close to Bambarakanda Falls, making it a great base for exploration.

                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n18.jpg') }}" 
                            style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2"> Pidurutalagala 
                            </h4>
                        </div>                      
                        <p class="mb-3">
                           

                            The highest mountain in Sri Lanka, standing at 2,524 meters, offers panoramic views of the central highlands. Although direct access to the summit is limited due to its communication facilities, the surrounding forest areas and viewpoints are excellent for nature enthusiasts. The mountain’s slopes are home to rare flora and fauna, adding ecological significance to its scenic charm. The drive to its base is cool and misty, typical of Nuwara Eliya’s beauty.
                            
                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n19.jpg') }}" 
                                 style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Gregory Lake


                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Situated in the heart of Nuwara Eliya, Gregory Lake is a picturesque man-made lake surrounded by hills and colonial-style gardens. Visitors can enjoy boating, jet skiing, cycling, and lakeside picnics. The area’s cool climate and flower-filled parks create a European-like atmosphere. Evening sunsets over the lake are especially stunning for photographers.

                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n20.jpg') }}" 
                                                            style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Nuwara Eliya Tea Estates


                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Endless tea gardens blanket the hills of Nuwara Eliya, offering scenic drives and plantation visits. Visitors can tour tea factories, learn about tea processing, and enjoy fresh Ceylon tea with stunning valley views. The neatly lined green bushes and cool mountain air make it one of Sri Lanka’s most photogenic landscapes. It’s also an ideal place for calm nature walks among rolling hills.

                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n21.jpg') }}" 
                              
                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Baker’s Falls
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Baker’s Falls is a picturesque waterfall located inside Horton Plains National Park, about 3 km from the main trail.It cascades through rocky terrain surrounded by ferns and montane forest, named after British explorer Sir Samuel Baker.The mist and rainbows around the falls create a magical atmosphere for visitors.It’s one of the highlights on the World’s End hiking trail.

                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n22.jpg') }}" 
                              style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Kirigalpotta
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Kirigalpotta is the second-highest mountain in Sri Lanka at 2,388 meters, located within Horton Plains National Park in the Nuwara Eliya District.The trail to the summit passes through misty grasslands, cloud forests, and rich biodiversity.It’s less crowded than Adam’s Peak, offering peace and panoramic views of the central highlands.The hike is about 7 km one way and considered moderately challenging.

                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n23.jpg') }}" 
                                 alt="Nallur Kandaswamy Kovil
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Batticaloa Lagoon
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Stretching over 50 kilometers, Batticaloa Lagoon is one of Sri Lanka’s most scenic coastal ecosystems. It’s dotted with mangroves, islands, and small fishing villages, making it a serene spot for boat rides and birdwatching. The calm waters reflect stunning sunsets, while the lagoon supports diverse marine and bird life. Visitors can witness traditional fishing and explore small islands like Bone Island or Puliyanthivu. It’s ideal for peaceful exploration away from crowds.

                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n24.jpg') }}" 
                                 alt="Jaffna Library (Cultural Landmark)
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Diyaluma Falls
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Standing at 220 meters, Diyaluma is Sri Lanka’s second-highest waterfall and one of the most scenic. The upper section features natural infinity pools where visitors can swim overlooking the valley below. The hike to the top is moderately challenging but extremely rewarding. The cascading water and lush surroundings make it a favorite for adventure lovers and photographers. Sunset views from the upper pools are especially magical.

                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n25.jpg') }}" 
                                 alt="Thai Pongal – Northern & Eastern Provinces (January)

 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Nilgala Forest


                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Nilgala is a biodiversity-rich forest located near Bibila in the Monaragala District, bordering Gal Oya National Park.It’s known for its rare medicinal plants, butterflies, and bird species, especially around the Gal Oya River.The forest holds cultural value as well, with ancient ruins and traditional Vedda settlements nearby.Visitors can explore jungle trails and enjoy the calm, unspoiled nature.

                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/n26.jpg') }}" 
                                 alt="Deepavali (Diwali) – Islandwide (October–November)
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Aberdeen Falls

                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Located near Ginigathhena, Aberdeen Falls is a hidden gem surrounded by dense rainforest and steep cliffs. The waterfall drops from a height of around 98 meters into a clear, emerald-green pool. A short trek through the forest leads visitors to this quiet and unspoiled location. The scenic beauty, combined with the sounds of cascading water, makes it a soothing retreat for nature lovers. It’s one of the most photogenic waterfalls in the central-south region.

                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c27.jpg') }}" 
                              style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2"> Meemure Village
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Hidden deep within the Knuckles Mountains, Meemure is one of Sri Lanka’s most remote and picturesque villages. Surrounded by mountains, forests, and waterfalls, it offers a pure escape into nature. Visitors can experience traditional village life, swim in natural pools, and hike to nearby peaks. The area is ideal for eco-tourism and adventure seekers looking for peace and authenticity.
                            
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
