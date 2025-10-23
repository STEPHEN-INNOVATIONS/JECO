@extends('royalwingsviews.layouts.app')

@section('title', $title)

@section('content')

    <!-- BreadCrumb Starts -->  
    <section class="breadcrumb-main pb-20 pt-14" style="background-image: url('{{ asset('royalwin/images/h5.jpg') }}');">
        <div class="section-shape section-shape1 top-inherit bottom-0" 
             style="background-image: url('{{ asset('royalwin/images/shape8.png') }}');"></div>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center">
                    <h1 class="mb-3">Historical</h1>
                    <nav aria-label="breadcrumb" class="d-block">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Historical</li>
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
                                <img src="{{ asset('royalwin/images/h1.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Lankaramaya Temple, Anuradhapuraya</h4>
                            </div>
                            <p class="mb-3">
                                Lankaramaya Temple was built during the Anuradhapura period and is known for its large stupa and stone carvings. The temple’s design reflects ancient Buddhist architectural traditions and monastic practices. Visitors can walk around the stupa and admire the detailed sculptures and remnants of monastic buildings. The temple offers a tranquil setting for meditation and reflection. Its cultural and historical value makes it a key part of Anuradhapura’s sacred city.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h2.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Lord Buddha Statue, Aukana</h4>
                            </div>
                            <p class="mb-3">
                                The Aukana Lord Buddha Statue is a 12-meter tall standing statue carved from granite during the 5th century. It is considered one of the finest examples of ancient Sinhalese sculpture. Visitors can admire the detailed craftsmanship and the serene expression of the Lord Buddha. The site also provides beautiful surroundings for photography and quiet reflection. Aukana is a must-visit for those interested in Buddhist art and history.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h3.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Jetavanarama Monastery, Anuradhapuraya</h4>
                            </div>
                            <p class="mb-3">
                                Jetavanarama Monastery, surrounding the Jetavanaramaya Stupa, was once a thriving monastic center with over 10,000 monks. The ruins include meditation halls, stone pillars, and ceremonial spaces. Visitors can explore the vast area while learning about the architectural and religious sophistication of ancient Sri Lanka. The monastery played a central role in Buddhist education and spiritual life. Its scale and historical significance make it one of the most impressive sites in Anuradhapuraya.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h4.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Gal Potha, Anuradhapuraya</h4>
                            </div>
                            <p class="mb-3">
                                Gal Potha, or the “Stone Book,” is an ancient inscription site in Anuradhapura featuring rock carvings of Buddhist texts. These inscriptions offer insight into the teachings, history, and governance of early Sri Lankan society. Visitors can view the carvings and understand the literacy and religious devotion of the time. The site is peaceful and lesser-known, providing an authentic historical experience. Its archaeological value makes it an important destination for scholars and tourists alike.
                            </p>
                            
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h5.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Abhayagiri Monastery, Anuradhapuraya</h4>
                            </div>
                            <p class="mb-3">
                                Abhayagiri Monastery was one of the largest monastic complexes in ancient Sri Lanka. It dates back to the 2nd century BC and includes stupas, statues, and extensive ruins of meditation halls. The monastery played a crucial role in spreading Buddhism across Asia. Visitors can wander through the archaeological remains and observe ancient sculptures and inscriptions. Abhayagiri offers a glimpse into the spiritual and cultural significance of Anuradhapura’s sacred city.
                            </p>
                            
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h6.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Lovamahapaya, Anuradhapuraya</h4>
                            </div>
                            <p class="mb-3">
                                Lovamahapaya, also known as the “Brazen Palace,” was a nine-story building built by King Dutugemunu to house Buddhist monks. The ruins include stone pillars and foundation outlines that reveal the scale and grandeur of the original structure. It is an important example of ancient monastic architecture in Sri Lanka. Visitors can explore the site and imagine the life of monks who lived there centuries ago. The location also provides insight into the religious and cultural life of Anuradhapuraya.
                            </p>
                            
                            
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h7.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Thuparamaya, Anuradhapuraya</h4>
                            </div>
                            <p class="mb-3">
                                Thuparamaya is the oldest dagaba in Sri Lanka, built in the 3rd century BC by King Devanampiya Tissa. It is believed to enshrine the collarbone relic of Lord Buddha. The stupa is surrounded by stone pillars and ancient ruins, offering a glimpse into early Buddhist architecture. Visitors can enjoy the peaceful environment and explore the temple complex. Thuparamaya is an essential stop for anyone exploring Anuradhapura’s sacred city.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h8.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Ruwanwelisaya, Anuradhapuraya</h4>
                            </div>
                            <p class="mb-3">
                                Ruwanwelisaya is a magnificent stupa built by King Dutugemunu in the 2nd century BC. It is considered a sacred monument in Sri Lanka, attracting pilgrims from all over the country. The stupa’s architecture and scale represent the peak of ancient Sinhalese engineering. Visitors can explore the surrounding monastery, meditate, and learn about its historical significance. The site is also famous for its daily rituals and festivals, adding to its spiritual charm.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h9.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Isurumuniya, Anuradhapura</h4>
                            </div>
                            <p class="mb-3">
                                Isurumuniya is renowned for its exquisite rock carvings, including the famous “Isurumuniya Lovers” sculpture. Dating back to the 3rd century BCE, it is nestled beside a serene lake, adding to its tranquil atmosphere. The walls and caves feature intricate carvings and sculptures depicting religious and historical themes. Visitors can admire the craftsmanship and peaceful surroundings while learning about ancient Sri Lankan art. This is an important pilgrimage site for Buddhists and a favorite for photographers.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h10.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Ritigala Monastery</h4>
                            </div>
                            <p class="mb-3">
                                Ritigala Monastery is an ancient Buddhist monastery set amidst dense forests and mountains in the North Central Province. The site features stone ruins, ponds, and meditation platforms, reflecting the spiritual practices of ancient monks. It is known for its unique ecosystem, combining history and nature in a serene environment. Visitors can hike through the forest paths and explore the archaeological remains quietly. Ritigala is an off-the-beaten-path destination for those seeking tranquility and history.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h11.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Jaya Sri Maha Bodhi</h4>
                            </div>
                            <p class="mb-3">
                                One of the most sacred and oldest living trees in the world, located in the ancient city of Anuradhapuraya. It was planted in 288 B.C. from a branch of the original Bodhi Tree in India, under which Lord Buddha attained enlightenment. The tree is deeply venerated by Buddhists and attracts thousands of pilgrims and visitors every year. The peaceful atmosphere around the Bodhi tree, surrounded by ancient ruins and temples, makes it a spiritually uplifting place. Visitors can witness daily offerings and rituals performed with devotion and reverence.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h12.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Mihintale</h4>
                            </div>
                            <p class="mb-3">
                                Mihintale is considered the cradle of Buddhism in Sri Lanka, where Arahath Mahinda Thero introduced Buddhism to King Devanampiya Tissa. The site features ancient stupas, stone staircases, meditation halls, and remnants of monastic settlements. Pilgrims and history enthusiasts alike visit Mihintale to experience its serene and spiritual atmosphere. The climb to the summit offers a panoramic view of surrounding forests and paddy fields. The area is rich in religious and cultural history, making it a must-visit site.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h13.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Parakrama Samudraya, Polonnaruwa</h4>
                            </div>
                            <p class="mb-3">
                                Parakrama Samudraya is a massive ancient reservoir built during the reign of King Parakramabahu I in the 12th century. The reservoir reflects the advanced hydraulic engineering of ancient Sri Lanka and played a key role in irrigation and agriculture. Visitors can walk along the embankments and admire the scale and ingenuity of this ancient construction. It also provides beautiful views and a peaceful setting for photography. Parakrama Samudraya is an important landmark in Polonnaruwa, combining history and nature.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h14.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Gal Viharaya, Polonnaruwa</h4>
                            </div>
                            <p class="mb-3">
                                Gal Viharaya is a rock temple in Polonnaruwa, famous for its massive Buddha statues carved from a single granite rock. The site dates back to the 12th century under King Parakramabahu I. It features four main statues in seated, standing, and reclining postures, demonstrating exceptional craftsmanship. The statues are considered masterpieces of Sinhalese rock carving and Buddhist art. Visitors can explore the surrounding ruins while reflecting on the spiritual significance of the site.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h15.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Dimbulagala Rock Temple</h4>
                            </div>
                            <p class="mb-3">
                                Dimbulagala Rock Temple, also known as Gunner’s Quoin, is an ancient Buddhist monastery built on a large rock. The site features caves, inscriptions, and Buddhist sculptures, reflecting centuries of religious practice. Visitors can climb the rock and explore the peaceful temple grounds. The surrounding forests add to the temple’s natural and spiritual ambiance. Dimbulagala is an ideal destination for history, archaeology, and meditation.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h16.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Magul Maha Viharaya, Polonnaruwa</h4>
                            </div>
                            <p class="mb-3">
                                Magul Maha Viharaya is an ancient Buddhist temple believed to have been built to commemorate the royal marriage of King Parakramabahu I. The site includes a stupa, stone pillars, and elegant sculptures. It showcases the architectural and cultural achievements of the Polonnaruwa period. Visitors can admire the carvings, stroll through the temple grounds, and learn about royal traditions in ancient Sri Lanka. Its quiet environment provides a peaceful escape from crowded tourist areas.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h17.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Vatadage, Polonnaruwa</h4>
                            </div>
                            <p class="mb-3">
                                Vatadage is a 12th-century relic house in Polonnaruwa, built by King Nissanka Malla to enshrine sacred relics. The temple features intricate stone carvings and a unique architectural design. Visitors can admire the craftsmanship and explore the surrounding ruins. Vatadage reflects the religious devotion and artistic excellence of the Polonnaruwa period. The site is an essential stop for history and archaeology enthusiasts.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h18.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Lankatilaka Viharaya</h4>
                            </div>
                            <p class="mb-3">
                                Lankatilaka Viharaya, built in the 14th century, is a magnificent Buddhist temple located in the Kandy District. The temple’s architecture combines stone, brick, and timber, showcasing advanced construction techniques of the time. Inside, visitors can see towering Buddha statues and ancient murals depicting Jataka tales. The temple is surrounded by lush greenery and offers a peaceful environment for reflection and meditation. It is a key historical and religious landmark, reflecting Sri Lanka’s cultural heritage.
                            </p>
                            
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h19.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Temple of the Tooth, Kandy</h4>
                            </div>
                            <p class="mb-3">
                                The Temple of the Tooth, or Sri Dalada Maligawa, is one of Sri Lanka’s most sacred Buddhist sites. It houses the revered tooth relic of Lord Buddha, attracting thousands of pilgrims annually. The temple complex includes beautiful architecture, golden roofs, and an array of cultural and religious ceremonies. Visitors can also enjoy the evening “Puja” rituals and traditional Kandyan drumming performances. Located in the cultural city of Kandy, it is surrounded by scenic hills and gardens.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h20.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Sigiriya</h4>
                            </div>
                            <p class="mb-3">
                                Sigiriya, also called the Lion Rock, is an ancient rock fortress and royal palace built in the 5th century by King Kasyapa. The site is famous for its stunning frescoes and the Mirror Wall, which features ancient graffiti. Visitors can climb to the top to explore the remains of the palace and enjoy panoramic views of the surrounding forests. Sigiriya also has extensive water gardens, moats, and terraced landscapes that reflect advanced urban planning. This UNESCO World Heritage Site combines history, art, and nature in a single location.
                            </p>
                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h21.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Dambulla Cave Temple</h4>
                            </div>
                            <p class="mb-3">
                                The Dambulla Cave Temple, also known as the Golden Temple of Dambulla, is a complex of five caves filled with Buddhist murals and statues. The site dates back to the 1st century BCE and served as a monastery for centuries. Each cave features intricate wall paintings, towering Buddha statues, and depictions of Sri Lankan history and legends. It is one of the best-preserved cave temples in the country and a UNESCO World Heritage Site. Visitors can climb a short hill to access the caves while enjoying scenic views.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h22.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Aluvihare Rock Temple, Matale</h4>
                            </div>
                            <p class="mb-3">
                                Aluvihare Rock Temple is a sacred Buddhist site where the Pali Canon was first written down on ola leaves. The temple is carved into a rock, featuring statues, paintings, and meditation spaces. Visitors can explore the caves and learn about the historical significance of preserving Buddhist teachings. The temple’s serene environment is ideal for reflection and spiritual connection. Aluvihare continues to be a vital religious site in Sri Lanka.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h23.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Galle Fort</h4>
                            </div>
                            <p class="mb-3">
                                Galle Fort, located in southern Sri Lanka, was originally built by the Portuguese and later expanded by the Dutch in the 17th century. The fort is a living heritage site with colonial architecture, narrow streets, old churches, and museums. It is famous for its ramparts overlooking the Indian Ocean, offering stunning sunset views. Visitors can explore boutique shops, cafes, and galleries while walking through the cobblestone streets. The fort is a UNESCO World Heritage Site and a prime example of European colonial influence in Asia.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h24.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Dutch Reformed Church, Galle</h4>
                            </div>
                            <p class="mb-3">
                                The Dutch Reformed Church in Galle, built in the 18th century, is one of the oldest Protestant churches in Sri Lanka. It showcases colonial architecture, with thick walls, tall windows, and antique furniture. The church is located inside Galle Fort, making it easy to explore alongside the fort’s other historical sites. Visitors can learn about the Dutch influence on Sri Lanka and admire the church’s serene atmosphere. Its combination of architecture and history makes it a favorite among tourists.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h25.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Mulkirigala Raja Maha Vihara</h4>
                            </div>
                            <p class="mb-3">
                                Mulkirigala Raja Maha Vihara is an ancient Buddhist temple complex built on rock outcrops in the southern province. The site includes stupas, cave temples, and paintings dating back over a thousand years. Visitors can climb the rocks to explore the temples and enjoy panoramic views of the surrounding landscape. Mulkirigala combines natural beauty with historical and religious significance. It is a popular yet tranquil destination for pilgrims and tourists.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h26.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Tissamaharama Raja Maha Viharaya</h4>
                            </div>
                            <p class="mb-3">
                                Tissamaharama Raja Maha Viharaya is an ancient Buddhist temple in southern Sri Lanka, dating back to the 3rd century BCE. It played a central role in the spiritual life of the region and served as a place of meditation for monks. The temple features a large stupa, ancient statues, and serene surroundings, making it a tranquil destination. Visitors can explore the temple grounds while learning about its historical and religious importance. The temple is especially significant during Buddhist festivals when locals gather in devotion.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h27.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Kataragama Temple</h4>
                            </div>
                            <p class="mb-3">
                                Kataragama Temple is a multi-religious pilgrimage site in southern Sri Lanka, revered by Buddhists, Hindus, and Muslims. It is dedicated to the deity Skanda and has ancient roots dating back centuries. The temple complex includes shrines, sacred trees, and ritual spaces. Visitors can witness traditional ceremonies and colorful festivals, especially the annual Kataragama Festival. The site combines spiritual, cultural, and historical significance in a single location.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h28.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Independence Memorial Hall, Colombo</h4>
                            </div>
                            <p class="mb-3">
                                Independence Memorial Hall was built to commemorate Sri Lanka’s independence from British rule in 1948. The hall features classical architecture with tall pillars, open spaces, and beautifully landscaped gardens. It is a symbol of national pride and is often used for official ceremonies and cultural events. Visitors can explore the surrounding statues of national heroes and learn about the country’s journey to independence. It offers a perfect mix of history and culture in the heart of Colombo.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h29.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Kelaniya Raja Maha Viharaya</h4>
                            </div>
                            <p class="mb-3">
                                Kelaniya Raja Maha Viharaya is a revered Buddhist temple located near Colombo, believed to have been visited by Lord Buddha himself. The temple is famous for its vibrant frescoes, intricate sculptures, and golden stupa. Visitors can explore the beautifully landscaped grounds, meditate in serene surroundings, and witness religious ceremonies. The temple also hosts annual festivals that attract thousands of devotees. Its cultural and spiritual significance makes it a must-visit site for both pilgrims and tourists.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h30.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Trincomalee Fort (Fort Fredrick)</h4>
                            </div>
                            <p class="mb-3">
                                Fort Fredrick in Trincomalee was originally built by the Portuguese and later modified by the Dutch and British. It served as a strategic military fort overlooking the Trincomalee harbor. The fort features ramparts, cannons, and a lighthouse, offering historical insight and panoramic coastal views. Visitors can explore the fort and nearby temples such as the Koneswaram Temple. It is an ideal spot for history enthusiasts and photographers alike.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h31.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Koneswaram Temple, Trincomalee</h4>
                            </div>
                            <p class="mb-3">
                                Koneswaram Temple, also known as the Temple of a Thousand Pillars, is a historic Hindu temple perched on Swami Rock. The temple overlooks the Trincomalee Harbor and has been a site of worship for over 2,000 years. It features intricate carvings, vibrant festivals, and a strong cultural heritage. Visitors can admire the architecture, enjoy panoramic sea views, and participate in temple rituals. Koneswaram Temple is both a religious and historical treasure of Sri Lanka.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h32.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Deegavapi Stupaya, Ampara</h4>
                            </div>
                            <p class="mb-3">
                                Deegavapi Stupaya is one of the largest stupas in Sri Lanka, dating back to the 3rd century BC. It served as a major center of Buddhist worship and monastic life. The site includes a large stupa, ancient shrines, and meditation areas. Visitors can explore the grounds and learn about its historical and religious significance. Deegavapi offers a serene environment surrounded by nature.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h33.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Jaffna Fort</h4>
                            </div>
                            <p class="mb-3">
                                Jaffna Fort, built by the Portuguese in the early 17th century and later strengthened by the Dutch, is a historic coastal fort in northern Sri Lanka. The fort played a strategic role during colonial times and has thick walls, bastions, and a dry moat. Visitors can explore the ruins, walk along the fort walls, and enjoy views of the nearby sea. The fort also houses small museums and colonial-era buildings that tell stories of Jaffna’s rich history. It is a symbol of the region’s resilience and heritage.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h34.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Nagadeepa Purana Viharaya, Jaffna</h4>
                            </div>
                            <p class="mb-3">
                                Nagadeepa Purana Viharaya is a sacred Buddhist temple located on Nainativu Island in northern Sri Lanka. According to legend, it was visited by Lord Buddha, who resolved a dispute between two Naga kings. The temple features a stupa, shrines, and scenic surroundings ideal for meditation and reflection. Visitors often combine a trip to the temple with exploration of the island’s natural beauty. The site holds religious and historical importance for Buddhists across Sri Lanka.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h35.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Mannar Fort</h4>
                            </div>
                            <p class="mb-3">
                                Mannar Fort, built by the Portuguese and later modified by the Dutch, is located on the northwest coast of Sri Lanka. The fort features thick walls, bastions, and remnants of colonial military architecture. Visitors can explore the fort grounds and enjoy panoramic views of the surrounding coastline. It is a site that reflects Sri Lanka’s colonial history and strategic importance during European rule. The fort is peaceful and less crowded, ideal for history enthusiasts.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h36.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Batathota Lena Cave Temple, Ratnapuraya</h4>
                            </div>
                            <p class="mb-3">
                                Batathota Lena Cave Temple is an ancient Buddhist site located in Ratnapuraya, surrounded by lush greenery. The cave contains inscriptions and statues that provide insight into early monastic life. Visitors can enjoy a short hike to the site while exploring its historical and spiritual significance. The combination of natural beauty and history makes it a unique destination. The site is ideal for those interested in archaeology and Buddhism.
                            </p>

                            <div class="me-2 rounded overflow-hidden text-center">
                                <img src="{{ asset('royalwin/images/h37.jpg') }}"  
                                     style="width:45%; height:auto;">
                                <h4 class="mt-3 mb-2">Yapahuwa Rock Fortress</h4>
                            </div>
                            <p class="mb-3">
                                Yapahuwa was a 13th-century rock fortress and capital of Sri Lanka for a brief period. It features a grand staircase, ancient stone carvings, and remnants of palaces and temples atop a massive rock. The site reflects both defensive and artistic architectural skills of the time. Visitors can climb the rock to enjoy panoramic views of surrounding forests and farmlands. Yapahuwa also houses ruins of the Sacred Tooth Relic before it was moved to Kandy.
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
