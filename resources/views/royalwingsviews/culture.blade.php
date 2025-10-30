@extends('royalwingsviews.layouts.app')

@section('title', $title)

@section('content')

    <!-- BreadCrumb Starts -->  
    <section class="breadcrumb-main pb-20 pt-14" style="background-image: url('{{ asset('royalwin/images/c4.jpg') }}');">
        <div class="section-shape section-shape1 top-inherit bottom-0" 
             style="background-image: url('{{ asset('royalwin/images/shape8.png') }}');"></div>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center">
                    <h1 class="mb-3">Cultural</h1>
                    <nav aria-label="breadcrumb" class="d-block">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Cultural</li>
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
                                <img src="{{ asset('royalwin/images/c1.jpg') }}" 
                                     alt="Kandy Esala Perahera" 
                                     style="width:45%; height:auto;">
                            
                                <!-- Title under image with small spacing -->
                                <h4 class="mt-3 mb-2">Kandy Esala Perahera</h4>
                            </div>
                            
                            <p class="mb-3">
                                The Kandy Esala Perahera is one of Asia’s most spectacular Buddhist festivals, held annually to honor the Sacred Tooth Relic of Lord Buddha. 
                                The city of Kandy comes alive with grand processions featuring richly adorned elephants, Kandyan dancers, drummers, and fire performers.
                                <br><br>
                                Dating back to the 3rd century B.C., this ancient pageant reflects Sri Lanka’s deep cultural heritage. 
                                Visitors can witness the dazzling ten-night parade near the Temple of the Tooth Relic in central Kandy.
                            </p>
                            

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/c2.jpg') }}" 
                                     alt="Embekke Devalaya
" 
                                     style="width:45%; height:auto;">
                            
                                <!-- Title under image with small spacing -->
                                <h4 class="mt-3 mb-2">Embekke Devalaya
                                </h4>
                            </div>
                            
                            <p class="mb-3">
                                This 14th-century temple, dedicated to the deity Kataragama, is world-renowned for its intricate wood carvings. Each pillar tells a story through images of dancers, animals, and mythical creatures. 

                                <br><br>
                                The temple stands as a testament to Kandyan craftsmanship and artistry. Surrounded by lush greenery, it offers a peaceful and historical ambiance. It’s an essential stop for architecture and art lovers exploring Kandy’s cultural heritage.
                            </p>
                        </div>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c3.jpg') }}" 
                                 alt="Gadaladeniya Temple
" 
                                 style="width:45%; height:auto;">
                        
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Gadaladeniya Temple
                            </h4>
                        </div>
                        
                        <p class="mb-3">
                            Built entirely from stone in the 14th century, Gadaladeniya Temple reflects South Indian architectural influences. It is adorned with carvings, paintings, and an impressive seated Buddha statue under a Makara Torana (dragon arch). 
                            <br><br>
                            The temple complex also features small shrines and courtyards surrounded by scenic hill views. It’s a calm and historically rich site that showcases the depth of Buddhist devotion.
                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c4.jpg') }}" 
                                 alt="Kandyan cultural dance
" 
                                 style="width:45%; height:auto;">
                        
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Kandyan cultural dance
                            </h4>
                        </div>
                        
                        <p class="mb-3">
                            Sri Lanka offers many places to experience its vibrant traditional dances, showcasing the island’s rich cultural heritage. The Kandy Cultural Centre is renowned for Kandyan dance, drumming, and fire performances that trace back to ancient royal traditions. 
                            <br><br>
                            In Colombo and Ambalangoda, visitors can enjoy diverse cultural shows featuring colorful masks and regional dance styles. The best time to visit for these performances is from December to April, during the main festival and tourist season.
                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c5.jpg') }}" 
                                 alt="Pottery and Clay Work – Molagoda & Meetiyagoda
" 
                                 style="width:45%; height:auto;">
                        
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Pottery and Clay Work – Molagoda & Meetiyagoda
                            </h4>
                        </div>
                        
                        <p class="mb-3">
                            Pottery is among the oldest cottage industries, deeply rooted in Sri Lankan village life. Clay artisans create kitchen utensils, flower pots, and religious items entirely by hand, using spinning wheels and natural firing methods.
                            <br><br>
                            Each piece reflects the simplicity and sustainability of traditional living. Visitors can experience pottery-making and even try it themselves at village workshops. The best places to see this craft are Molagoda (Kegalle District) and Meetiyagoda.

                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c6.jpg') }}" 
                                 alt="Lacquer Work (Laksha) 

" 
                                 style="width:45%; height:auto;">
                        
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Lacquer Work (Laksha) 

                            </h4>
                        </div>
                        
                        <p class="mb-3">
                            Lacquer work, locally known as “Laksha,” is a colorful art form that decorates wooden items using natural resins and dyes. Artisans heat and spin the wooden objects while applying colored lacquer in geometric or floral patterns. 
                            <br><br>
                            These crafts include jewelry boxes, vases, walking sticks, and ornaments. The tradition has strong roots in Kandyan culture and temple decoration. Visitors can see live demonstrations at craft villages in Matale and Kandy. 

                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c7.jpg') }}" 
                                 alt="Batik Industry 

" 
                                 style="width:45%; height:auto;">
                        
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Batik Industry 

                            </h4>
                        </div>
                        
                        <p class="mb-3">
                            Batik is a colorful art form that involves applying wax to fabric before dyeing it to create beautiful, multi-layered designs. Sri Lankan batik often features themes inspired by nature, traditional symbols, and tropical life.
                            <br><br>
                            The process is entirely done by hand, combining creativity with patience. Batik workshops welcome visitors to see demonstrations and create their own designs. The best places to experience batik making are Matale, Kandy, and Kalutara.

                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c8.jpg') }}" 
                                 alt="Handloom Weaving 

" 
                                 style="width:45%; height:auto;">
                        
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Handloom Weaving 

                            </h4>
                        </div>
                        
                        <p class="mb-3">
                            Handloom weaving is one of Sri Lanka’s oldest and most colorful crafts, passed down through generations. The process involves weaving cotton and silk threads into beautiful fabrics with unique local patterns. Each piece reflects the weaver’s creativity and cultural expression. 
                            <br><br>
                            Handloom products like sarongs, shawls, and household linens are popular among both locals and tourists. Visitors can see traditional looms and buy authentic textiles from community workshops in Kandy, Gampaha, and Dumbara. The best time to visit is throughout the year, as weaving continues daily.


                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c9.jpg') }}" 
                                 alt="Brass and Metal Craft " 
                                 style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Brass and Metal Craft 
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Metalworking is a centuries-old industry that flourished under the ancient kingdoms of Sri Lanka. Artisans handcraft brass lamps, oil lamps, temple items, and decorative statues using traditional tools and techniques. 
                            <br><br>
                            Many designs are inspired by Buddhist symbols and temple motifs. Each piece reflects the artistic excellence and patience of local craftsmen. Tourists can visit brass workshops and heritage craft stores in Kandy, Galle, and Gampola to watch artisans at work. 
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c10.jpg') }}" 
                                 alt="Ridi Viharaya
 " 
                                 style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Ridi Viharaya
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Ridi Viharaya, located near Kurunegala, is a historic Buddhist temple built at the foot of a limestone rock. The temple is renowned for its unique architecture, intricate carvings, and wall paintings depicting Buddhist stories.
                            <br><br>
                            It’s believed to be a place where King Dutugemunu received guidance before battling King Elara. Pilgrims visit for blessings, meditation, and to appreciate the serene atmosphere. The temple combines history, culture, and natural beauty.
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c11.jpg') }}" 
                                 alt="Muthumariamman Kovil" 
                                 style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Muthumariamman Kovil

                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Muthumariamman Kovil
                            Located in Matale, Muthumariamman Kovil is dedicated to the goddess Mariamman, who is believed to protect against diseases and natural disasters. 
                            <br><br>
                            The kovil is known for its colorful gopuram, which is adorned with intricate statues of gods and goddesses. The annual fire-walking ceremony at the Kovil is a major attraction and draws visitors from all over the country.
                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c12.jpg') }}" 
                                 alt="Seetha Amman Temple
 " 
                                 style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Seetha Amman Temple

                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Located near Nuwara Eliya, Seetha Amman Temple is a colorful Hindu shrine linked to the ancient Ramayana epic. It’s believed to mark the place where Sita was kept captive by King Ravana. 
                            <br><br>
                            The temple stands by a stream said to bear Sita’s footprints. Surrounded by cool mountain air and forests, it blends mythology with scenic beauty. The site attracts both Hindu devotees and curious travelers.
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c13.jpg') }}" 
                                 alt="Muthiyangana Raja Maha Viharaya
 " 
                                 style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Muthiyangana Raja Maha Viharaya


                            </h4>
                        </div>                      
                        <p class="mb-3">
                            This ancient Buddhist temple in Badulla is one of Sri Lanka’s sacred pilgrimage sites, believed to have been visited by Lord Buddha himself. The temple features ornate stupas, statues, and relics dating back centuries. 
                            <br><br>
                            The serene gardens and surrounding hills create a peaceful setting for meditation and reflection. Pilgrims from across the island visit regularly to perform rituals. The temple embodies both spiritual and architectural significance.
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c14.jpg') }}" 
                                 alt="Dowa Rajamaha Viharaya
 "                               style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Dowa Rajamaha Viharaya
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Dowa Temple is a 2,000-year-old Buddhist site famous for its rock-carved Buddha statue. It’s located near Badulla and surrounded by lush greenery and hills.
                            <br><br>
                            . Visitors can explore the ancient carvings, small shrines, and peaceful pathways. The site offers insight into early Buddhist art and devotional practices in Sri Lanka. It’s ideal for travelers seeking both culture and tranquility.
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c15.jpg') }}" 
                                 alt="Cane and Bamboo Craft
 "                               style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Cane and Bamboo Craft

                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Cane and bamboo weaving is an eco-friendly industry producing beautiful furniture, baskets, and mats. These crafts combine strength, flexibility, and natural elegance. Families in rural areas have been making cane products for generations, using age-old weaving techniques. The products are durable, lightweight, and ideal for sustainable living.
                            <br><br>
                            Travelers can visit artisan communities and craft centers in Polonnaruwa, Kurunegala, and Badulla to see the process firsthand. The best months to visit are January to June, when rural craft fairs are most active.
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c16.jpg') }}" 
                                 alt="Weherahena Temple

 "                               style="width:45%; height:auto;">                       
                            <!-- Title under image with small spacing -->
                            <h4 class="mt-3 mb-2">Weherahena Temple
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Weherahena Temple is a Buddhist temple in Matara known for its large reclining Buddha statue and underground cave shrine. The temple’s artistic murals depict stories from the Jataka tales and Buddhist teachings. 
                            <br><br>
                            Its peaceful gardens and serene atmosphere attract both pilgrims and tourists. The underground shrine adds a mystical element to the visit. It’s a wonderful site for spiritual reflection and photography.
                        </p>

                        
                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c17.jpg') }}" 
                                 alt="Beeralu Lace Making


 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Beeralu Lace Making

                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Introduced by the Portuguese in the 16th century, Beeralu lace making is a delicate craft that requires patience and precision. Women artisans weave lace patterns using bobbins and threads to create elegant designs for garments and home decor.
                            <br><br>
                            It’s a graceful art form that supports many rural families along the southern coast. Visitors can observe live lace-making and purchase handmade products from local cooperatives. The best time to visit Galle, Weligama, or Matara.
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c18.jpg') }}" 
                                 alt="Wood Carving 
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Wood Carving 
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Wood carving is one of the most detailed and artistic traditional industries in Sri Lanka. Craftsmen carve intricate floral, animal, and religious designs on furniture, masks, and temple doors. The skill has been preserved for centuries, with techniques passed down through families. 
                            <br><br>
                            Each piece is unique and often carries symbolic meaning in local culture. Visitors can explore traditional workshops and galleries in Ambalangoda, Kandy, and Maskeliya.
                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c19.jpg') }}" 
                                 alt="Mask Making 

 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Mask Making 

                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Mask making is one of Sri Lanka’s most fascinating traditional crafts, blending art, folklore, and spirituality. The masks are hand-carved from light wood and painted in vibrant colors, used in healing rituals and traditional “Kolam” and “Sanni” dances. 
                            <br><br>
                            Each mask represents a mythical character or emotion, with deep cultural meaning. The coastal town of Ambalangoda is the heart of mask making, where visitors can explore workshops and the famous Mask Museum. 
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c20.jpg') }}" 
                                 alt="Poson Festival –All island (June)
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Poson Festival –All island (June)

                            </h4>
                        </div>                      
                        <p class="mb-3">
                            The Poson Festival commemorates the arrival of Buddhism in Sri Lanka by Arahant Mahinda Thero in the 3rd century B.C. Pilgrims dressed in white fill the sacred cities of Anuradhapura and Mihintale, attending religious observances and lighting lanterns. The entire area becomes a glowing sea of devotion and tranquility. 
                            <br><br>
                            It’s one of the most important Buddhist celebrations, emphasizing gratitude and peace. The best time to visit is during June, when the Poson full moon shines over the ancient ruins of Anuradhapura.
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c21.jpg') }}" 
                                 alt="Lahugala Kitulana Shrine Area

 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Lahugala Kitulana Shrine Area
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            While Lahugala is primarily known for its natural park, the surrounding area hosts small historic shrines linked to ancient Sinhalese and Buddhist heritage. Pilgrims and locals visit these temples for prayers and traditional rituals.
                            <br><br>
                            The area’s serene environment enhances the spiritual experience, combining nature with culture. The shrines reflect the historical spread of Buddhism in the eastern dry zone. Visitors can enjoy quiet reflection amid natural beauty.
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c22.jpg') }}" 
                                 alt="Kokkadichcholai Murugan Kovil

 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Kokkadichcholai Murugan Kovil
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            This Hindu temple is one of the most significant in the Batticaloa region, dedicated to Lord Murugan. It features traditional Dravidian architecture, vibrant statues, and colorful festival decorations. 
                            <br><br>
                            The temple hosts annual festivals that attract devotees from across the Eastern Province. It’s a key center for local culture, religion, and traditional rituals. The surrounding village adds a rural charm to the visit.
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c23.jpg') }}" 
                                 alt="Nallur Kandaswamy Kovil
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Nallur Kandaswamy Kovil

                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Nallur Kandaswamy Kovil is the most important Hindu kovil in the Northern Province, dedicated to Lord Murugan. The kovil features tall gopurams (gateway towers), colorful carvings, and an intricate inner sanctum. It hosts grand annual festivals with chariot processions, drummers, and devotees in traditional attire. 
                            <br><br>
                            The temple is not only a religious center but also a hub of Tamil culture and history. Visitors can witness centuries-old rituals and architectural beauty in a serene environment.
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c24.jpg') }}" 
                                 alt="Jaffna Library (Cultural Landmark)
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Jaffna Library (Cultural Landmark)
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Although partially destroyed during civil conflict, the Jaffna Public Library remains a cultural and historical icon. It was once one of Asia’s largest libraries, housing thousands of ancient manuscripts and books. The rebuilt library symbolizes resilience, education, and Tamil cultural heritage. 
                            <br><br>
                            Visitors can learn about local history, literature, and the region’s cultural revival. Its architecture and cultural significance make it a must-see in Jaffna.
                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c25.jpg') }}" 
                                 alt="Thai Pongal – Northern & Eastern Provinces (January)

 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Thai Pongal – Northern & Eastern Provinces (January)


                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Thai Pongal is a traditional Tamil harvest festival celebrated to thank the Sun God for prosperity and good harvests. Families decorate their homes with kolam (rice flour art) and cook pongal, a sweet rice dish, as a symbol of gratitude. 
                            <br><br>
                            The festival marks happiness, renewal, and strong family ties. Villages and temples are adorned with bright colors and festive energy. The best places to experience Pongal are in Jaffna, Batticaloa, and Trincomalee, where Tamil culture thrives.
                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c26.jpg') }}" 
                                 alt="Deepavali (Diwali) – Islandwide (October–November)
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Deepavali (Diwali) – Islandwide (October–November)
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Deepavali, the Festival of Lights, symbolizes the victory of light over darkness and good over evil. Homes and temples are decorated with oil lamps, flowers, and colorful rangoli patterns. Families come together to share sweets, exchange gifts, and visit temples dressed in bright traditional clothes. 
                            <br><br>
                            The festival fills the island with light, joy, and spiritual renewal. The best celebrations can be seen in Colombo, Jaffna, and Batticaloa, where the Tamil Hindu community celebrates it with grandeur.
                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c27.jpg') }}" 
                                 alt="Munneswaram Kovil
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Munneswaram Kovil
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Munneswaram kovil is one of Sri Lanka’s ancient Hindu Kovils, dedicated to Lord Shiva. It attracts thousands of devotees annually, especially during the Munneswaram Festival. The Kovil complex features traditional Dravidian architecture, shrines for multiple deities, and sacred ponds. 
                            <br><br>
                            Visitors can witness unique rituals, including offerings and fire-walking ceremonies. The site blends spirituality, architecture, and coastal cultural heritage.August–September (festival season).
                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c28.jpg') }}" 
                                 alt="Thaniwella Devalaya Temple
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Thaniwella Devalaya Temple
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Is a historic and sacred shrine located in Madampe, in the Puttalam District of Sri Lanka’s North Western Province. The temple is dedicated to God Kataragama, who is believed to protect devotees and grant blessings for success and good fortune. It stands out for its traditional Sinhalese architecture, ancient carvings, and the calm, spiritual atmosphere that attracts both pilgrims and travelers. 
                            <br><br>
                            The temple grounds are beautifully maintained, often hosting religious rituals and annual festivals that reflect the deep cultural heritage of the region. Surrounded by coconut plantations and village scenery, it offers a peaceful escape into Sri Lanka’s spiritual heart. 
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c29.jpg') }}" 
                                 alt="Red Mosque Colombo
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Red Mosque Colombo
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Also known as Jami Ul-Alfar Mosque, is one of the most striking landmarks in Colombo, Sri Lanka. Built in 1908, it is famous for its unique red-and-white candy-striped architecture that beautifully blends Islamic and Indo-Saracenic design styles. The mosque serves as an important center of worship for the Muslim community and symbolizes harmony within Colombo’s multicultural society.
                            <br><br>
                            . Its intricate minarets, domes, and geometric patterns make it a masterpiece of craftsmanship. Located in the busy Pettah district, the mosque stands as a peaceful sanctuary amid the vibrant markets. 
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c30.jpg') }}" 
                                 alt="Christmas & New Year Celebrations – Islandwide 
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Christmas & New Year Celebrations – Islandwide 
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Christmas in Sri Lanka is a colorful mix of religious devotion and tropical festivity. Churches hold midnight masses, while cities like Colombo and Negombo sparkle with lights, Christmas trees, and joyful music.
                            <br><br>
                            Local bakeries overflow with cakes and sweets, and families exchange gifts and meals together. The season extends to New Year celebrations filled with fireworks and beach parties. For visitors, it’s the perfect blend of Sri Lankan warmth and global holiday spirit.
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c31.jpg') }}" 
                                 alt="Coir and Coconut-based Products – Kurunegala, Gampaha & Puttalam
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Coir and Coconut-based Products – Kurunegala, Gampaha & Puttalam
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Coconut husks are transformed into eco-friendly products such as ropes, brushes, mats, and cushions through traditional coir processing methods. This sustainable industry supports thousands of rural families and contributes significantly to Sri Lanka’s export economy. The process involves soaking, beating, and spinning fibers using traditional tools. 
                            <br><br>
                            Visitors can witness coir workshops and buy handmade products that are both natural and durable. The best places to visit are Kurunegala, Gampaha, and Puttalam, year-round.
                        </p>


                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c32.jpg') }}" 
                                 alt="Sinhala and Tamil New Year 
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Sinhala and Tamil New Year 
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Celebrated every April 13–14, the Sinhala and Tamil New Year marks the traditional solar new year and the end of the harvest season. It’s a joyful time when families reunite, prepare traditional sweets like kokis and kiribath, and play fun games such as kanamutti and pancha. The event beautifully blends astrology, tradition, and togetherness.
                            <br><br>
                            Streets and villages across the country are filled with laughter, drums, and fireworks. The best places to experience Avurudu are in villages and towns like Kurunegala, Kandy, and Matara, where customs remain deeply rooted.

                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c33.jpg') }}" 
                                 alt="Vesak Festival – Islandwide (May)
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Vesak Festival – Islandwide (May)
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Vesak celebrates the birth, enlightenment, and passing away of Lord Buddha — the three most important events in Buddhism. During this time, homes, streets, and temples glow with Vesak lanterns, light displays, and dansal (free food stalls).
                            <br><br>
                            The air is filled with chants, devotion, and generosity. It’s a truly peaceful and spiritual experience, where even non-Buddhists join in the celebration. The best Vesak decorations can be seen in Colombo, Kandy, and Anuradhapura.
                        </p>

                        <div class="me-2 rounded overflow-hidden text-center">
                            <img src="{{ asset('royalwin/images/c34.jpg') }}" 
                                 alt="Kataragama Festival – Kataragama (July–August)
 "                               style="width:45%; height:auto;">                       
                            <h4 class="mt-3 mb-2">Kataragama Festival – Kataragama (July–August)
                            </h4>
                        </div>                      
                        <p class="mb-3">
                            Held in the sacred town of Kataragama, this festival brings together Buddhists, Hindus, and Muslims in unity and faith. Devotees participate in fire-walking, kavadi dancing, and colorful processions dedicated to the deity Kataragama. The event blends religious devotion with cultural rhythm, showing Sri Lanka’s deep spiritual diversity. 
                            <br><br>
                            Pilgrims travel long distances by foot, carrying offerings and chanting prayers. The best time to visit Kataragama is during the festival season in July or August, when the atmosphere is truly electrifying.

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
