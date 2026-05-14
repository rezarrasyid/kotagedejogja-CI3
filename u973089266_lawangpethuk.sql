-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 17, 2026 at 05:50 PM
-- Server version: 11.8.6-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u973089266_lawangpethuk`
--

-- --------------------------------------------------------

--
-- Table structure for table `artikel`
--

CREATE TABLE `artikel` (
  `id_artikel` varchar(13) NOT NULL,
  `judul_artikel` varchar(255) NOT NULL,
  `slug_artikel` varchar(255) NOT NULL,
  `isi_artikel` text NOT NULL,
  `gambar_artikel` varchar(255) DEFAULT NULL,
  `penulis_artikel` varchar(100) DEFAULT NULL,
  `tanggal_dibuat` datetime DEFAULT current_timestamp(),
  `tanggal_diperbarui` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `status` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `artikel`
--

INSERT INTO `artikel` (`id_artikel`, `judul_artikel`, `slug_artikel`, `isi_artikel`, `gambar_artikel`, `penulis_artikel`, `tanggal_dibuat`, `tanggal_diperbarui`, `status`) VALUES
('680d932e0f3bf', 'A Taste of Tradition: Unwinding with Local treat in a Kotagede Joglo', 'a-taste-of-tradition-unwinding-with-local-treat-in-a-kotagede-joglo', '<p data-start=\"0\" data-end=\"454\">In Our House, a coffee break isn’t just about sipping a drink—it’s about slowing down and enjoying the simple beauty of everyday life. After walking through the old neighborhood, we love to sit back and relax at a <span data-start=\"213\" data-end=\"228\" style=\"\">joglo house</span>, a traditional Javanese wooden pavilion that feels warm and welcoming. The breeze slips through the open space, the sound of birds and distant calls from the market fill the air, and time seems to move a little slower here.</p><p data-start=\"456\" data-end=\"951\">While resting, we serve some of our <span data-start=\"492\" data-end=\"517\">favorite local treats</span>—the same ones we grew up with. This is simple, everyday flavors for us, but for visitors, they often feel like discovering a new piece of culture and sitting in a joglo with these traditional snacks, storytelling and the calamity of together, is how we like to end a day in Kotagede. It’s quiet, personal, and full of local charm—a moment that lets you feel the real heartbeat of our neighborhood.</p>', 'https://kotagedejogja.com/uploads/thumbnail_artikel/8f760dcb3ba87c766f18acd4d2e54f95.jpg', ' Lawang Pethuk', '2025-04-27 02:15:10', '2026-01-13 13:51:17', 1),
('680d937e520b3', 'What to Get on Walking Tour', 'what-to-get-on-walking-tour', '<h6 class=\"sr-only\"><span style=\"color: rgb(0, 0, 0);\">Kotagede isn’t just another neighborhood to us—it’s where our stories began. This old part of southeast Yogyakarta has been here for centuries, standing quietly as a witness to the rise of the Islamic Mataram Kingdom in the 16th century. Every corner still holds the feeling of the past. The walls, the houses, even the air feels different here. We’ve grown up walking these streets, and that’s why we love taking visitors on foot—to let them feel the same warmth and history we do every day.</span></h6><div class=\"text-base my-auto mx-auto pb-10 [--thread-content-margin:--spacing(4)] thread-sm:[--thread-content-margin:--spacing(6)] thread-lg:[--thread-content-margin:--spacing(16)] px-(--thread-content-margin)\"><div class=\"[--thread-content-max-width:40rem] thread-lg:[--thread-content-max-width:48rem] mx-auto max-w-(--thread-content-max-width) flex-1 group/turn-messages focus-visible:outline-hidden relative flex w-full min-w-0 flex-col agent-turn\" tabindex=\"-1\"><div class=\"flex max-w-full flex-col grow\"><div data-message-author-role=\"assistant\" data-message-id=\"8685300a-d2ac-4713-a045-3c3e42d8eab6\" dir=\"auto\" class=\"min-h-8 text-message relative flex w-full flex-col items-end gap-2 text-start break-words whitespace-normal [.text-message+&]:mt-1\" data-message-model-slug=\"gpt-5\"><div class=\"flex w-full flex-col gap-1 empty:hidden first:pt-[1px]\"><div class=\"markdown prose dark:prose-invert w-full break-words light markdown-new-styling\">\r\n<p data-start=\"496\" data-end=\"1069\">We usually start our walk at <span data-start=\"525\" data-end=\"550\" style=\"\">Masjid Agung Kotagede</span>, the Great Mosque built by Sultan Agung. This mosque is more than just a place to pray—it’s a symbol of how our ancestors lived side by side in peace. You can see it in the building itself, where Javanese, Hindu-Buddhist, and Islamic styles blend so beautifully. From there, we head to the <span data-start=\"841\" data-end=\"870\" style=\"\">Tomb of the Mataram Kings</span>, where Panembahan Senopati and the royal family rest. The atmosphere here is calm and sacred. Out of respect, everyone who visits wears a <span data-start=\"1009\" data-end=\"1024\" style=\"\">jarik cloth</span>, just like we locals do during ceremonies.</p>\r\n<p data-start=\"1071\" data-end=\"1677\" data-is-last-node=\"\" data-is-only-node=\"\">After that, we’ll guide you through <span data-start=\"1107\" data-end=\"1128\" style=\"\">Kampung Alun-Alun</span>, a place we know like the back of our hands. The narrow paths are lined with old Javanese houses. The walls here seem to hold old whispers, and the breeze carries stories from long ago. Before we finish, we always stop at <span data-start=\"1440\" data-end=\"1463\" style=\"\">Pasar Legi Kotagede</span>, our neighborhood market. This is where you can smell the spices, taste fresh snacks, and watch people go about their morning routines. It’s lively, warm, and real—just like the Kotagede we’ve known all our lives</p></div></div></div></div></div></div>', 'https://kotagedejogja.com/uploads/thumbnail_artikel/4433207220772549efb36a5bcfb6f84f.jpg', 'Lawang Pethuk', '2025-04-27 02:16:30', '2026-01-13 13:52:17', 1),
('680d9460dee58', 'Pasar Legi Kotagede: The Oldest Traditional Market in Yogyakarta', 'pasar-legi-kotagede-the-oldest-traditional-market-in-yogyakarta', '<p data-start=\"0\" data-end=\"68\">For us who grew up in Kotagede, <span data-start=\"102\" data-end=\"116\" style=\"\">Pasar Legi</span> is more than just a market—it’s where our mornings begin. Long before the sun rises, the streets are already alive with the scent of fresh vegetables, spices, and warm traditional snacks. Vendors set up their stalls with practiced hands, and familiar voices call out to one another, greeting neighbors like old friends. This place has been here for generations, long before modern shops came along, and it still carries the warmth of a true Javanese community. <span data-start=\"578\" data-end=\"648\" style=\"\">Come walk with us and feel the heartbeat of Kotagede for yourself.</span></p><p data-start=\"650\" data-end=\"1194\">Every corner of the market tells a story. I remember following my grandmother through the narrow aisles, her basket filled with fresh herbs and traditional ingredients for the family meal. The silver craftsmen nearby would greet us with a smile, the sound of their tools echoing softly through the air. Travelers who come here often say they can feel something special—the sense of belonging, the closeness, the way people here still take the time to talk and share stories. <span data-start=\"1125\" data-end=\"1194\">Join our tour and let us guide you through these living memories.</span></p><p>\r\n\r\n\r\n</p><p data-start=\"1196\" data-end=\"1556\" data-is-last-node=\"\" data-is-only-node=\"\">Pasar Legi isn’t just a place to buy things. It’s where our traditions live on. When visitors walk through the market, they don’t just see local products—they see our way of life. This is the real Kotagede: warm, welcoming, and full of stories waiting to be discovered. <span data-start=\"1466\" data-end=\"1556\" data-is-last-node=\"\" style=\"\">Be part of our story—let us take you on a journey to experience Kotagede like a local.</span></p>', 'https://kotagedejogja.com/uploads/thumbnail_artikel/5edc08163dde2e72c70c5219ae93598d.jpg', 'Lawang Pethuk', '2025-04-27 02:20:16', '2026-01-13 13:51:42', 1),
('68f3729f2cef2', 'Kotagede: The Hidden Gem Neighborhood in Yogyakarta', 'kotagede-the-hidden-gem-neighborhood-in-yogyakarta', '<p data-start=\"0\" data-end=\"71\">Hidden in the southern part of Yogyakarta lies <strong data-start=\"120\" data-end=\"132\">Kotagede</strong>, a charming old town where every stone and alley seems to whisper stories from centuries ago. Once the mighty capital of the Mataram Sultanate, Kotagede is more than just a destination—it’s a living time capsule. As you walk through its narrow lanes, the scent of history lingers in the air, and the blend of ancient architecture with vibrant local life creates a magical, almost cinematic atmosphere. It’s the kind of place that makes travelers pause, listen, and wonder.</p><p data-start=\"609\" data-end=\"1203\">The tale of Kotagede began in the late 16th century, when <strong data-start=\"667\" data-end=\"690\">Panembahan Senopati</strong>, the visionary founder of the Mataram Kingdom, built his royal palace here. From this very spot, a powerful empire rose, shaping Javanese culture, art, and spirituality. The <strong data-start=\"865\" data-end=\"881\">Great Mosque</strong>, royal cemetery, and ancient fortress walls still stand as silent witnesses to that golden era. These sites are not just relics—they’re open invitations to explore the untold stories of Java’s royal past. Imagine walking through gates once crossed by kings and warriors, and feeling their legacy echo beneath your feet.</p><p data-start=\"1205\" data-end=\"1678\">Yet Kotagede isn’t only about the past. It’s a place where tradition and creativity meet. Known as the <strong data-start=\"1308\" data-end=\"1340\">silver capital of Yogyakarta</strong>, the neighborhood buzzes with the soft rhythm of silversmiths crafting dazzling jewelry by hand. Visitors can wander into small workshops, watch artisans shape silver with extraordinary detail, and even try their hand at the craft. It’s not just shopping—it’s an intimate experience that connects you to the heart of Javanese artistry.</p><p data-start=\"1680\" data-end=\"2168\">Every corner of Kotagede holds a surprise. From elegant <strong data-start=\"1736\" data-end=\"1752\">joglo houses</strong> with their carved wooden details to cozy warungs serving authentic Javanese snacks, the town wraps travelers in its warm, nostalgic embrace. Guided walking tours take you down hidden paths where ancient walls meet lush gardens and time seems to slow down. And as the sun sets, Kotagede transforms—its alleys glowing softly, as if the past is gently revealing its secrets to those who are curious enough to listen.</p><p>\r\n\r\n\r\n\r\n\r\n</p><p data-start=\"2170\" data-end=\"2487\" data-is-last-node=\"\" data-is-only-node=\"\">Kotagede isn’t a place you just visit—it’s a story you step into. A blend of royal grandeur, living traditions, and quiet beauty, it captures the spirit of Yogyakarta like no other. If you crave more than ordinary travel, if you want to feel history rather than just see it, then Kotagede is waiting to enchant you.</p>', 'https://kotagedejogja.com/uploads/thumbnail_artikel/6a118210b72e5fc705656427a0c160ef.jpeg', 'Lawang Pethuk', '2025-10-18 10:57:35', NULL, 1),
('691d288325504', 'Top 10 Attractions in Yogyakarta – Discover the Cultural Heart of Java', 'top-10-attractions-in-yogyakarta-discover-the-cultural-heart-of-java', '<p>Yogyakarta, often called Jogja, is one of the most fascinating destinations in Indonesia—rich in culture, history, art, and craftsmanship. From ancient temples and creative workshops to traditional markets, here are the 10 best attractions in Yogyakarta you absolutely shouldn’t miss!</p><p><b>1. Borobudur Temple – The Largest Buddhist Monument in the World</b></p><p>Just about an hour from Yogyakarta lies the world-famous Borobudur Temple, a UNESCO World Heritage Site. Visiting during sunrise is especially magical—truly unforgettable!</p><p><b>2. Prambanan – A Masterpiece of Hindu Architecture</b></p><p>Another must-see is the Prambanan Temple Complex, known for its intricate stone carvings and mystical atmosphere. A perfect stop for culture enthusiasts!</p><p><b>3. The Kraton – The Sultan’s Palace</b></p><p>Located in the heart of the city, the Kraton is the royal residence of the Sultan of Yogyakarta. Experience authentic Javanese architecture, music, and traditional dance up close</p><p><b>4. Taman Sari – The Water Castle</b></p><p>This former royal bathing complex features romantic pathways, secret tunnels, and great photo spots. A perfect blend of history and charm.</p><p><b>5. Malioboro Street – Shopping & Street Food Experience</b></p><p>The most famous street in Yogyakarta is ideal for strolling, shopping, and trying delicious local snacks. Don’t miss Jogja specialties such as Gudeg or Bakpia.</p><p><b>6. Mount Merapi Jeep Tour – Adventure With a Volcano View</b></p><p>Looking for adventure? Explore the active Mount Merapi on a jeep tour and experience stunning landscapes along with stories of past eruptions.</p><p><b>7. Jomblang Cave – A Vertical Jungle Adventure</b></p><p>Jomblang Cave is a spectacular vertical cave located about two hours from Yogyakarta. Visitors are lowered 60 meters down into the cave by rope—an unforgettable thrill for adventure lovers!</p><p>It’s especially famous for the “Heavenly Light,” a dramatic beam of sunlight streaming down from the cave ceiling, creating a magical atmosphere.</p><p><b>8. Silver Workshop in Kotagede – Create Your Own Jewelry</b></p><p>Join a silver jewelry workshop in Kotagede, Yogyakarta’s historic silver district. Design and craft your own jewelry piece with guidance from a master silversmith with over 50 years of experience.</p><p><b>9. Parangtritis Beach – Sunsets & Local Legends</b></p><p>This legendary beach, located south of Yogyakarta, is famous for its dramatic sunsets and mystical stories surrounding the Queen of the Southern Sea, Nyai Roro Kidul.</p><p><b>10. Alun-Alun Kidul – Nightlife & Local Traditions</b></p><p>A unique spot for an evening stroll. Ride colorful pedal cars and try the famous tradition of walking between the twin banyan trees while blindfolded—local myth says it brings good luck!</p><p><br></p><p>Why Visit Yogyakarta?</p><p>Yogyakarta seamlessly blends tradition and modernity. Whether you’re looking for cultural experiences, creative workshops, historical sites, or adventurous activities, this city truly offers something for everyone.</p>', 'https://kotagedejogja.com/uploads/thumbnail_artikel/d79702ecdd2269344d2de2b23e400aa1.jpg', 'Lawang Pethuk', '2025-11-19 02:16:35', '2026-02-07 08:32:24', 1),
('696651aecf745', '5 Must-Try Traditional Snacks When Visiting Kotagede, Yogyakarta', '5-must-try-traditional-snacks-when-visiting-kotagede-yogyakarta', '<h2 data-start=\"136\" data-end=\"195\"><span style=\"color: rgb(0, 0, 0); font-size: 14px;\">Kotagede is well known as a historic area in Yogyakarta and the former center of the early Mataram Islamic Kingdom. In addition to its rich history and cultural heritage, Kotagede also offers a variety of traditional foods that are deeply rooted in local traditions and philosophical values. Below are five traditional foods of Kotagede that are worth trying when visiting this area.</span></h2><p data-start=\"584\" data-end=\"785\"><strong data-start=\"584\" data-end=\"785\">Therefore, do not miss the opportunity to experience these traditional delicacies firsthand by visiting us and enjoying the authentic flavors that have been preserved from generation to generation.</strong></p><h3 data-start=\"787\" data-end=\"800\"><span style=\"font-family: Arial; background-color: rgb(247, 247, 247);\" arial=\"\" black\";\"=\"\"><font color=\"#000000\" style=\"\"><b>1. Kipo</b></font></span></h3><p data-start=\"801\" data-end=\"1150\">Kipo is the most well-known traditional snack from Kotagede. This traditional cake is made from rice flour, coconut milk, and pandan leaves, with a filling of grated coconut and palm sugar. It is grilled on banana leaves, creating a distinctive aroma. The texture is chewy with a sweet and rich flavor, making it a favorite among visitors.</p><h3 data-start=\"1152\" data-end=\"1169\"><span style=\"font-family: \" arial=\"\" black\";\"=\"\"><b>2. Legomoro</b></span></h3><p data-start=\"1170\" data-end=\"1503\">Legomoro is similar to lemper but has its own unique characteristics. It is made from glutinous rice filled with seasoned chicken, wrapped in banana leaves, and tied with bamboo strings. Legomoro is commonly served during traditional ceremonies or family gatherings, reflecting the strong sense of togetherness in Kotagede’s culture.</p><h3 data-start=\"1505\" data-end=\"1520\"><b>3. Yangko</b></h3><p data-start=\"1521\" data-end=\"1811\">Yangko is a sweet snack made from glutinous rice flour with a chewy texture similar to mochi. It is filled with a mixture of peanuts and sugar, and coated with flour to prevent sticking. Yangko is often chosen as a typical Kotagede souvenir due to its long shelf life and distinctive taste.</p><h3 data-start=\"1813\" data-end=\"1834\"><b>4. Kembang Waru</b></h3><p data-start=\"1835\" data-end=\"2116\">Kembang waru is a traditional cake shaped like a waru flower. It is made from a mixture of flour, eggs, sugar, and coconut milk, resulting in a soft texture and sweet flavor. In the past, kembang waru was served as a special treat for royal guests, giving it high historical value.</p><h3 data-start=\"2118\" data-end=\"2139\"><b>5. Jadah Manten</b></h3><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p data-start=\"2140\" data-end=\"2436\">Jadah manten is a traditional glutinous rice dish commonly served at traditional Javanese wedding ceremonies. It has a dense and chewy texture with a savory coconut milk flavor. This dish symbolizes unity and harmony in married life, holding deep philosophical meaning for the people of Kotagede.</p>', 'https://kotagedejogja.com/uploads/thumbnail_artikel/dc519cb50ec7727f0a10ada0e5d64862.jpg', 'Lawang Pethuk', '2026-01-13 14:07:42', '2026-03-10 02:38:20', 1),
('6966550c8db46', 'Experience the Soul of Yogyakarta in Kotagede', 'experience-the-soul-of-yogyakarta-in-kotagede', '<p data-start=\"218\" data-end=\"487\">If you are looking for an authentic travel experience in Yogyakarta, Kotagede is the place to be. Far from crowded tourist areas, Kotagede offers a rare opportunity to experience the soul of Javanese culture in a setting where history and daily life exist side by side.</p><p data-start=\"489\" data-end=\"877\">As the former capital of the Mataram Islamic Kingdom, Kotagede is rich in historical heritage. Walking through its narrow streets, you will find traditional Javanese houses, ancient mosques, royal tombs, and centuries-old neighborhoods that have remained beautifully preserved. Every corner tells a story, making Kotagede a perfect destination for travelers who value culture and history.</p><p data-start=\"879\" data-end=\"1241\">Beyond its historical charm, Kotagede is also known for its vibrant local life. Visitors can watch skilled artisans create handmade silver jewelry, explore traditional markets, and taste a variety of traditional snacks that have been passed down through generations. These simple yet meaningful experiences allow you to connect directly with the local community.</p><p data-start=\"1243\" data-end=\"1534\">What truly makes Kotagede special is its atmosphere. The area offers a calm, welcoming environment where visitors are not just tourists, but guests. The warmth of the local people, combined with authentic traditions and cultural experiences, creates memories that last far beyond your visit.</p><p>\r\n\r\n\r\n\r\n</p><p data-start=\"1536\" data-end=\"1669\">Discover a different side of Yogyakarta. </p><p data-start=\"1536\" data-end=\"1669\">Visit Kotagede and experience history, culture, and local life in their most authentic form.</p>', 'https://kotagedejogja.com/uploads/thumbnail_artikel/86a65a74276cc76ce2579ad5ee5579c7.jpeg', ' Lawang Pethuk', '2026-01-13 14:22:04', '2026-01-13 14:45:02', 1),
('697883471afcb', 'Exploring the Hidden Alleys of Kotagede', 'exploring-the-hidden-alleys-of-kotagede', '<p data-start=\"200\" data-end=\"477\">Kotagede invites visitors to slow down and wander through its narrow, winding alleys where history is not displayed, but quietly lived. These small pathways form the heart of one of Yogyakarta’s oldest neighborhoods, shaped by centuries of tradition and a close-knit community.</p><p data-start=\"479\" data-end=\"814\">With each step, the alleys reveal stories of the past. Old Javanese houses stand behind thick walls, while soft sounds of daily life echo from within. A small mosque appears at the corner, silver artisans work patiently in home workshops, and friendly greetings from local residents create a sense of belonging rather than sightseeing.</p><p data-start=\"816\" data-end=\"1129\">Here, Kotagede is experienced not through landmarks alone, but through moments shared smiles, slow walks, and simple discoveries. Exploring these hidden alleys offers a deeper connection to Yogyakarta’s living heritage, where culture, craftsmanship, and everyday life continue to flow together in quiet harmony.</p><p>\r\n\r\n\r\n</p><p data-start=\"1131\" data-end=\"1323\"><strong data-start=\"1131\" data-end=\"1323\">We invite you to visit Kotagede and experience this timeless neighborhood for yourself with Lawang Pethuk—walk its hidden alleys, connect with local stories, and discover a more authentic side of Yogyakarta.</strong></p>', 'https://kotagedejogja.com/uploads/thumbnail_artikel/21cd551c9963f6c54a0d2f20b862cc0b.jpg', ' Lawang Pethuk', '2026-01-27 09:20:07', '2026-01-27 09:22:48', 1),
('6986c81ac3131', 'Kotagede Silver (A Living Tradition in the Heart of Yogyakarta)', 'kotagede-silver-a-living-tradition-in-the-heart-of-yogyakarta', '<p data-start=\"239\" data-end=\"580\">In Kotagede, silver is not simply a material it is a way of life. For many local families, the sound of silver being shaped by hand has filled their homes for generations. Long before Kotagede became known to the world, silver craftsmanship was already part of daily life, quietly passed down from parents to children since the 16th century.</p><p data-start=\"582\" data-end=\"944\">Local artisans often learn the craft at a young age, watching their parents work at simple wooden tables inside small workshops attached to their homes. There are no machines rushing the process. Every step from melting and shaping to engraving and polishing—is done with patience and care. Time moves slowly here, guided by steady hands and years of experience.</p><p data-start=\"946\" data-end=\"1345\">Each piece of silver carries a story. Patterns are inspired by nature, Javanese philosophy, and memories of the old Mataram Kingdom. For the artisans, creating silver is not about mass production, but about maintaining balance between skill and feeling, tradition and creativity. A finished piece is seen not only as an object, but as a reflection of the maker’s dedication and respect for heritage.</p><p>\r\n\r\n\r\n</p><p data-start=\"1347\" data-end=\"1752\">Visiting a silver workshop in Kotagede feels like being welcomed into someone’s home. Visitors are invited to sit, watch, and listen as artisans share stories about their work, their families, and the meaning behind each design. It is an experience that goes beyond shopping, offering a genuine connection to a living tradition—one shaped by patience, precision, and pride passed down through generations.</p>', 'https://kotagedejogja.com/uploads/thumbnail_artikel/dd6adcfb4e6f37a879532db614149b65.jpeg', 'Lawang Pethuk', '2026-02-07 05:05:30', '2026-02-07 08:37:12', 1),
('69af835e7f239', '\" Kipo\" The Legendary Traditional Cake of Kotagede', 'kipo-the-legendary-traditional-cake-of-kotagede', '<p>Tucked within the historic neighborhood of Kotagede, one small traditional snack quietly carries centuries of stories. This delicacy is known as <strong>kipo</strong>, a signature cake that has long been part of the local culinary heritage. Its existence can even be traced back to classical Javanese literature. In the famous <em>Centini Book</em>, the cake was once mentioned as <strong>kupo</strong>, while historian <strong>De Graaf</strong> also recorded it as a traditional dish often served to honored guests.</p><p>The name <em>kipo</em> itself has a charming story. When people first encountered this unusual little cake, they often asked in Javanese, <strong>“iki apa?”</strong>—which means <em>“what is this?”</em>. Over time, the repeated question gradually evolved into the name we know today: <strong>kipo</strong>.</p><p>Despite its small size, kipo holds a rich combination of flavors and textures. The dough is made from glutinous rice flour mixed with coconut milk, sugar, and a pinch of salt, then naturally colored green using pandan leaf extract. Each piece is carefully shaped into a small fan-like form, measuring around 4 x 2 centimeters. Inside, there is a sweet filling known as enten-enten, made from grated young coconut cooked with palm sugar, creating a fragrant caramel-like taste.</p><p>The process of making kipo is just as special as its story. The cakes are gently grilled on a flat surface lined with banana leaves, allowing the heat to slowly cook the dough while infusing it with a subtle smoky aroma. Once ready, the cakes are traditionally wrapped in banana leaves, with five pieces neatly packed in each small bundle.</p><p>Today, this humble snack continues to survive amid the modern culinary world. In Kotagede, families such as Mulyo Wiharto and his younger brother Gito Suharjo continue to preserve and develop the tradition of making kipo, ensuring that this small yet meaningful piece of heritage remains part of the living culture of the community.</p><p>More than just a sweet treat, kipo is a taste of Kotagede’s history—simple, authentic, and filled with stories passed down from generation to generation.</p>', 'https://kotagedejogja.com/uploads/thumbnail_artikel/8da230ced732b54c8fc9391f7b55544f.jpg', 'Lawang Pethuk', '2026-03-10 02:35:10', '2026-03-10 03:36:18', 1),
('69c291391293d', 'Enjoying Wedang Uwuh: A Traditional Drink Experience on a Walking Tour', 'enjoying-wedang-uwuh-a-traditional-drink-experience-on-a-walking-tour', '<p>There’s something different about exploring a place on foot. The pace slows down, details become clearer, and every corner seems to hold a story waiting to be discovered. That’s exactly what I felt while joining a walking tour through the charming streets of Kotagede a place where history doesn’t just sit quietly in museums, but lives in its alleys, houses, and daily routines.</p><p>The morning started simply. Narrow lanes, traditional Javanese houses, and the faint sound of daily life unfolding. We walked past craftsmen shaping silver by hand, neighbors chatting in front of their homes, and the subtle scent of something warm lingering in the air. It wasn’t long before that scent led us to one of the most memorable parts of the journey.</p><p>We were invited to sit down and try a traditional drink called Wedang Uwuh.</p><p>At first glance, it looked unusual deep reddish in color, with pieces of leaves, bark, and spices floating inside. “Uwuh” actually means “trash” in Javanese, a playful name inspired by how the ingredients look like a mix of scattered leaves. But don’t let that fool you. One sip, and everything makes sense.</p><p>The taste is warm, slightly sweet, and full of spice. You can feel the ginger instantly, followed by hints of cinnamon, cloves, and other herbs blending together. It’s the kind of drink that doesn’t just quench your thirst—it settles you. Sitting there, holding a warm glass in the middle of an old neighborhood, it felt less like being a visitor and more like being welcomed into someone’s daily life.</p><p>What made the experience even more special wasn’t just the drink itself, but the moment around it. Conversations flowed more easily, the pace of the tour softened, and there was time to really take in where we were. No rush, no pressure—just stories, laughter, and the comforting warmth of something deeply rooted in local tradition.</p><p>In a world where travel often becomes a checklist of places to see, this felt like something else entirely. It was simple, but meaningful. A reminder that sometimes, the most memorable experiences come from the smallest moments—like sitting down, slowing your steps, and enjoying a glass of Wedang Uwuh in the heart of a historic town.</p><p>If you ever find yourself wandering through Kotagede, don’t just look around. Take a pause, accept the glass, and let the experience unfold—one sip at a time.</p>', 'https://kotagedejogja.com/uploads/thumbnail_artikel/5c56bba91759755a1100f09056ce4673.jpeg', 'Lawang Pethuk', '2026-03-24 13:27:21', '2026-03-25 11:52:19', 1),
('69e0579976a99', 'Walk Through Time: Discover the Living Heritage of Kotagede', 'walk-through-time-discover-the-living-heritage-of-kotagede', '<p>Tucked away in the southern part of Yogyakarta, Kotagede is a charming old town where history quietly blends with everyday life. Once the heart of an ancient kingdom, this area invites travelers to step into a different rhythm—one where time slows down and stories linger in every corner. Wandering through Kotagede feels like entering a living museum. Traditional houses, narrow alleyways, and high-walled courtyards create a unique atmosphere that is both intimate and mysterious. Behind these walls, you’ll find a mix of architectural styles shaped by centuries of cultural exchange—subtle hints of Javanese tradition intertwined with European influences, all adapted to the local way of life. But Kotagede is more than just its buildings. It’s a place where culture is still alive and deeply rooted in the community. From the way people interact to the rhythms of daily activities, visitors can experience an authentic slice of local life that hasn’t been lost to modernity.</p><p>At the center of it all, a traditional market continues to buzz with energy, much like it has for generations. Here, you can witness the heartbeat of the neighborhood—where locals gather, trade, and share stories. Not far from it, historic landmarks quietly stand, reflecting the spiritual and cultural foundations of the area. Kotagede offers a different kind of travel experience one that goes beyond sightseeing. It’s about walking through history, feeling the atmosphere, and connecting with a place that still holds on to its identity. For those seeking something more meaningful than just photos, Kotagede promises a journey filled with culture, heritage, and unforgettable moments.</p><p>Walk with us through hidden alleys, meet local artisans, taste authentic local treats, and hear the untold stories that bring this historic town to life. Let us take you closer to the soul of Kotagede one step at a time.</p><p><br></p>', 'https://kotagedejogja.com/uploads/thumbnail_artikel/8d911c4167793a021713248622aefc96.jpg', 'Lawang Pethuk', '2026-04-16 03:29:29', '2026-04-16 03:46:53', 1);

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id_galeri` varchar(13) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) NOT NULL,
  `tanggal_upload` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id_galeri`, `judul`, `gambar`, `tanggal_upload`) VALUES
('680d78958494b', 'Cooking Class', 'https://kotagedejogja.com/uploads/image_galeri/f0c3768da08f7a874df66206744610e7.jpeg', '2025-04-27 00:21:41'),
('680d78a8de18e', 'Walking Tour', 'https://kotagedejogja.com/uploads/image_galeri/d4120a1658cf7a4ce54aed28dc245f12.jpeg', '2025-04-27 00:22:00'),
('680d78b91b3b8', 'Silver Crafting', 'https://kotagedejogja.com/uploads/image_galeri/337efda215ca04764009c482bdda5f9f.jpeg', '2025-04-27 00:22:17'),
('68d8c5c7bf7c6', 'Walking Tour', 'https://kotagedejogja.com/uploads/image_galeri/6035e3f8135919737fe4163e4ac24348.jpeg', '2025-09-28 05:21:11'),
('68d8c60c584eb', 'Walking Tour', 'https://kotagedejogja.com/uploads/image_galeri/3692dbfbb8e7d0e2a45a3ab84c58982b.jpeg', '2025-09-28 05:22:20'),
('68f37f05335fe', 'Cycling Tour ', 'https://kotagedejogja.com/uploads/image_galeri/ff5cb4833c56941e7187d52f07902480.jpeg', '2025-10-18 11:50:29'),
('68f3803372f49', 'Silver Crafting', 'https://kotagedejogja.com/uploads/image_galeri/364164ac0d8890fdf476147e797405f5.jpeg', '2025-10-18 11:55:31'),
('68f38047dd6ba', 'Silver Crafting', 'https://kotagedejogja.com/uploads/image_galeri/34abd78c52b6283410b28aeb46c6377f.jpeg', '2025-10-18 11:55:51'),
('69670b537141e', 'Tour by Becak', 'https://kotagedejogja.com/uploads/image_galeri/8602390a215bae1a384494ebe8cab698.jpeg', '2026-01-14 03:19:47'),
('69670e6885ea6', 'Cooking Class', 'https://kotagedejogja.com/uploads/image_galeri/af90b177e6dbf2155cb87f42d9a29712.jpeg', '2026-01-14 03:32:56');

-- --------------------------------------------------------

--
-- Table structure for table `galeri_paket`
--

CREATE TABLE `galeri_paket` (
  `id_galeri_paket` varchar(13) NOT NULL,
  `id_paket` varchar(13) NOT NULL,
  `judul` varchar(60) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `tanggal_upload` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galeri_paket`
--

INSERT INTO `galeri_paket` (`id_galeri_paket`, `id_paket`, `judul`, `gambar`, `tanggal_upload`) VALUES
('69665e01b8fe2', '696647d9e69ba', 'Silver Crafting', 'https://kotagedejogja.com/uploads/image_paket/aac31214bb0408d07c6c35aa6b5e8920.jpeg', '2026-01-13 15:00:17'),
('69665e643c225', '696647d9e69ba', 'Silver Crafting', 'https://kotagedejogja.com/uploads/image_paket/60510f0fe6545c59ad5259f2b39e6592.jpeg', '2026-01-13 15:01:56'),
('69665e9c74669', '696647d9e69ba', 'Silver Crafting', 'https://kotagedejogja.com/uploads/image_paket/4a4ba9cd0b943b45b020752cd0a8b6c0.jpeg', '2026-01-13 15:02:52'),
('69665ec6e139a', '696647d9e69ba', 'Silver Crafting', 'https://kotagedejogja.com/uploads/image_paket/716668464cf94ad99205ba9609214fc9.jpeg', '2026-01-13 15:03:34'),
('69665f01cc895', '696647d9e69ba', 'Silver Crafting', 'https://kotagedejogja.com/uploads/image_paket/099cb5586a09099f4ad3989d690a3d55.jpeg', '2026-01-13 15:04:33'),
('69665f192e916', '696647d9e69ba', 'Silver Crafting', 'https://kotagedejogja.com/uploads/image_paket/9b2c9fbaa553d1e1ed73c01ffabd4e80.jpeg', '2026-01-13 15:04:57'),
('69665f6be3e77', '696645d99ecce', 'Walking Tour', 'https://kotagedejogja.com/uploads/image_paket/73f3255318452684f8ae9b1ca365e263.jpeg', '2026-01-13 15:06:19'),
('69665f95d77b0', '696645d99ecce', 'Walking Tour', 'https://kotagedejogja.com/uploads/image_paket/f0b6c248855f365d962b1bb3e8dc53a9.jpeg', '2026-01-13 15:07:01'),
('69665fc61d330', '696645d99ecce', 'Walking Tour', 'https://kotagedejogja.com/uploads/image_paket/a8cf05ef71df8ae94ef039798300b363.jpeg', '2026-01-13 15:07:50'),
('6966fa90ccec9', '696647d9e69ba', 'Silver Crafting', 'https://kotagedejogja.com/uploads/image_paket/8d493f4d1dcc9ccea7649c15c0c0d773.jpg', '2026-01-14 02:08:16'),
('6966faa784a04', '696647d9e69ba', 'Silver Crafting', 'https://kotagedejogja.com/uploads/image_paket/06fa2ffed112b4f9110a36270b26a5bd.jpg', '2026-01-14 02:08:39'),
('6966fbab05634', '696647d9e69ba', 'Silver Crafting', 'https://kotagedejogja.com/uploads/image_paket/c676dcb4c409df7778f8c1c8c9aabfd5.jpeg', '2026-01-14 02:12:59'),
('6966fbbbe3b8d', '696647d9e69ba', 'Silver Crafting', 'https://kotagedejogja.com/uploads/image_paket/8437877b918f13a8998af2cf12b918f6.jpeg', '2026-01-14 02:13:15'),
('6966fbc807417', '696647d9e69ba', 'Silver Crafting', 'https://kotagedejogja.com/uploads/image_paket/2dcbea38edfdb80894aec182c32f6913.jpeg', '2026-01-14 02:13:28'),
('6966fbf071ede', '696647d9e69ba', 'Silver Crafting', 'https://kotagedejogja.com/uploads/image_paket/dc0bc154b403c4557ddb93fcc7b9b586.jpeg', '2026-01-14 02:14:08'),
('696705bf696cc', '68f38ddfbb498', 'Tour by Becak', 'https://kotagedejogja.com/uploads/image_paket/b07a7df1c000ad3c30ea029acb3b9703.jpeg', '2026-01-14 02:55:59'),
('6967060cd1279', '68f38ddfbb498', 'Tour by Becak', 'https://kotagedejogja.com/uploads/image_paket/853ce3003dcd481b8742c16d99a4dd98.jpeg', '2026-01-14 02:57:16'),
('69670628db151', '68f38ddfbb498', 'Tour by Becak', 'https://kotagedejogja.com/uploads/image_paket/698ff7e5cfce7cc7d670e33e4cbd9e2d.jpeg', '2026-01-14 02:57:44'),
('69670881e2157', '696645d99ecce', 'Walking Tour', 'https://kotagedejogja.com/uploads/image_paket/e2e79811da8876c7b4c96ac7abb4803a.jpeg', '2026-01-14 03:07:45'),
('696708911c6cf', '696645d99ecce', 'Walking Tour', 'https://kotagedejogja.com/uploads/image_paket/4c86ad0580d949ea2297bb9ff35898c3.jpg', '2026-01-14 03:08:01'),
('696708c049e3b', '696645d99ecce', 'Walking Tour', 'https://kotagedejogja.com/uploads/image_paket/e432eb0ee0c60954db6950f8ad16fad2.jpeg', '2026-01-14 03:08:48'),
('69670ab3e9812', '696645d99ecce', 'Walking Tour', 'https://kotagedejogja.com/uploads/image_paket/82885329eb863ea7fd32e69c09c69cef.jpeg', '2026-01-14 03:17:07'),
('69670ac13ed01', '696645d99ecce', 'Walking Tour', 'https://kotagedejogja.com/uploads/image_paket/3a2517a8dc9cecbbedb5d56a74918802.jpg', '2026-01-14 03:17:21'),
('69670d8e0cdd8', '6966432eca24b', 'Cycling Tour ', 'https://kotagedejogja.com/uploads/image_paket/dc6dea463049eb004f71fb49cb0288c2.jpeg', '2026-01-14 03:29:18'),
('69670dbe3b901', '6966432eca24b', 'Cycling Tour ', 'https://kotagedejogja.com/uploads/image_paket/a2fc57abf985500afd38086a27c55d79.jpeg', '2026-01-14 03:30:06'),
('6982bbb726a92', '696645d99ecce', 'Walking Tour', 'https://kotagedejogja.com/uploads/image_paket/59be7127757f3ea13380002de4a2fd86.jpg', '2026-02-04 03:23:35'),
('6982bbc2c92d3', '696645d99ecce', 'Walking Tour', 'https://kotagedejogja.com/uploads/image_paket/210ff2a6eae09e4b86ea5031c144bba3.jpg', '2026-02-04 03:23:46'),
('6986c46dcd8c4', '696645d99ecce', 'Walking Tour', 'https://kotagedejogja.com/uploads/image_paket/a0c3fcb9dcf8e29295e1ce32cceba275.jpeg', '2026-02-07 04:49:49'),
('6986e0ebee0d6', '696645d99ecce', 'Walking Tour', 'https://kotagedejogja.com/uploads/image_paket/d2f4eb97a084375e620c1fbc585f8eda.jpg', '2026-02-07 06:51:23');

-- --------------------------------------------------------

--
-- Table structure for table `groups`
--

CREATE TABLE `groups` (
  `id` mediumint(8) NOT NULL,
  `name` varchar(20) NOT NULL,
  `description` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `groups`
--

INSERT INTO `groups` (`id`, `name`, `description`) VALUES
(1, 'admin', 'Administrator');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(11) UNSIGNED NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `login` varchar(100) NOT NULL,
  `time` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `paket`
--

CREATE TABLE `paket` (
  `id_paket` varchar(13) NOT NULL,
  `nama_paket` varchar(255) NOT NULL,
  `slug_paket` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `durasi` varchar(50) DEFAULT NULL,
  `waktu_terbaik` varchar(100) DEFAULT NULL,
  `fasilitas` text DEFAULT NULL,
  `gambar_thumbnail` varchar(255) DEFAULT NULL,
  `status` int(10) DEFAULT NULL,
  `tanggal_dibuat` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paket`
--

INSERT INTO `paket` (`id_paket`, `nama_paket`, `slug_paket`, `deskripsi`, `durasi`, `waktu_terbaik`, `fasilitas`, `gambar_thumbnail`, `status`, `tanggal_dibuat`) VALUES
('682daa2b0d114', 'Coffee Break', 'coffee-break', '<p class=\"MsoNormal\" style=\"text-align: justify; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;\"><span style=\"font-size: 12pt; font-family: \" times=\"\" new=\"\" roman\",=\"\" serif;\"=\"\">Experience the warmth of culture in a Coffee Break at Traditional House (Rumah Adat\r\nJawa), take a moment to enjoy the calm and warm atmosphere amidst traditional\r\nnuances in a Coffee Break session at Traditional house.</span><span style=\"font-size: 10.5pt; font-family: Arial, sans-serif;\"><o:p></o:p></span></p><p class=\"MsoNormal\" style=\"text-align: justify; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;\"><span style=\"font-size: 12pt; font-family: \" times=\"\" new=\"\" roman\",=\"\" serif;\"=\"\">Housed in a historically authentic joglo house, this experience\r\noffers a harmonious blend of distinctive culinary flavors and local cultural\r\nwisdom. guests will be welcomed with traditional beverages such as wedang uwuh,\r\nJavanese tea, as well as a variety of legendary Kotagede snacks such as roti\r\nkembang waru, kipo, and legomoro, which are elegantly served in the typical\r\nmanner of Javanese tradition.</span><span style=\"font-size: 10.5pt; font-family: Arial, sans-serif;\"><o:p></o:p></span></p><p>\r\n\r\n\r\n\r\n</p><p class=\"MsoNormal\" style=\"text-align: justify; line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;\"><span style=\"font-size: 12pt; font-family: \" times=\"\" new=\"\" roman\",=\"\" serif;\"=\"\">Not only tasting, visitors are also invited to feel the warmth of\r\ninteraction with the friendly residents of the house, this coffee break is not\r\njust a break time, but a valuable moment to blend in with the typical Javanese\r\natmosphere that is shady, warm, and full of meaning. </span><span style=\"font-family: Arial, sans-serif; font-size: var(--bs-body-font-size); font-weight: var(--bs-body-font-weight);\">If you are lucky, you may meet the family host, and get interaction to them</span></p>', 'Unlimited', '-', '<p><span style=\"font-size:11.0pt;line-height:115%;\r\nfont-family:\"Calibri\",sans-serif;mso-ascii-theme-font:minor-latin;mso-fareast-font-family:\r\nCalibri;mso-fareast-theme-font:minor-latin;mso-hansi-theme-font:minor-latin;\r\nmso-bidi-font-family:\"Times New Roman\";mso-bidi-theme-font:minor-bidi;\r\nmso-ansi-language:EN-US;mso-fareast-language:EN-US;mso-bidi-language:AR-SA\">LOCAL\r\nSNACK & DRINK</span><br></p>', 'https://kotagedejogja.com/uploads/thumbnail_paket/6adc810dd132cd8bf7a945556e09fbcb.jpeg', 1, '2025-05-21 10:25:47'),
('68f38ddfbb498', 'Kotagede Heritage Tour by Becak', 'kotagede-heritage-tour-by-becak', '<p data-start=\"145\" data-end=\"590\">Exploring Kotagede feels more special when you ride a <span data-start=\"199\" data-end=\"208\" style=\"\">becak</span>, our traditional three-wheeled pedicab. With becak, you can go slowly through small streets, enjoy the breeze, and see daily local life up close. The journey usually starts from <span data-start=\"387\" data-end=\"405\" style=\"\">Pasar Kotagede</span>, the traditional market that’s always busy in the morning. Here, you’ll hear sellers calling out, smell fresh food and snacks, and see how local people do their activities every day.</p><p data-start=\"592\" data-end=\"1046\">From the market, the becak driver will bring you through the <span data-start=\"653\" data-end=\"670\">old alleyways</span> that cars or motorbikes can’t pass. Along the way, you’ll see <span data-start=\"733\" data-end=\"756\">old Javanese houses</span>, <span data-start=\"758\" data-end=\"784\">silver craft workshops</span>, and <span data-start=\"790\" data-end=\"819\">beautiful joglo buildings</span>. This is the best way to feel the real atmosphere of Kotagede — quiet, warm, and full of history. You can also stop by <span data-start=\"939\" data-end=\"963\">Masjid Gedhe Mataram</span> and the <span data-start=\"972\" data-end=\"990\">Royal Cemetery</span> to learn more about the story of the Mataram Kingdom.</p><p>\r\n\r\n</p><p data-start=\"1048\" data-end=\"1411\">After the tour, many people like to <span data-start=\"1084\" data-end=\"1117\" style=\"\">enjoy coffee in a joglo house</span>. Sitting there, listening to the birds and feeling the soft breeze, really makes you relax. The becak drivers are friendly, and many of them love to share stories if you ask. Riding a becak is not just transportation — it’s a way to experience <span data-start=\"1362\" data-end=\"1391\" style=\"\">local culture and history</span> at the same time.</p>', '2,5 Hour', 'MORNING', '<div><span style=\"font-family: Tahoma;\">﻿</span><span style=\"font-family: Arial; font-size: 8.00002pt;\">ENGLISH LOCAL GUIDE</span></div><div><font face=\"Arial\"><span style=\"font-size: 10.6667px;\">ENTERANCE FEE</span></font></div><div><span \";\"=\"\" style=\"font-size: 8.00002pt; font-family: Arial;\">TRADITIONAL CLOTH RENT</span></div><div><span \";\"=\"\" style=\"font-size: 8.00002pt; font-family: Arial;\">MINERAL WATER</span><span style=\"font-family: Helvetica;\">﻿</span><span \";\"=\"\" style=\"font-size: 8.00002pt; font-family: Arial;\"></span></div><div><span \";\"=\"\" style=\"font-size: 8.00002pt; font-family: Arial;\">LOCAL SNACK &amp; DRINK</span></div>', 'https://kotagedejogja.com/uploads/thumbnail_paket/bcfdfba00f1c6489e9016ac2d5a772ef.jpeg', 1, '2025-10-18 12:53:51'),
('6966432eca24b', 'Kotagede  Cycling  Tour', 'kotagede-cycling-tour', '<p><span style=\"text-align: justify;\">This cycling tour is to explore Kotagede with all its unique features such as small alleys, architecture, community and cultural treasures, traditional house, environmental architecture, and cultural environment. Everything will be complemented by tasting local dessert or snack and drink which will be interesting experience that cannot be missed. The visit in a cultural heritage area called Between Two Gates which is famous of gang rukunan which is known as excellent small cluster is really something, as you may interact with local as well. This program will show you the many heritages and the most beautiful historical sites in Kotagede-Yogyakarta. For example: The square, mosque, and traditional market are an inseparable unit in the Javanese spatial concept. In Javanese, this concept is called Catur Gatra Tunggal. And even more places, as this experience will use bike to do.</span><span style=\"text-align: justify;\"> </span><span times=\"\" new=\"\" roman\";\"=\"\" style=\"text-align: justify;\">This cycling tour is to explore Kotagede with all its unique features such as small alleys, architecture, community and cultural treasures, traditional house, environmental architecture, and cultural environment. Everything will be complemented by tasting local dessert or snack and drink which will be interesting experience that cannot be missed. The visit in a cultural heritage area called Between Two Gates which is famous of gang rukunan which is known as excellent small cluster is really something, as you may interact with local as well. This program will show you the many heritages and the most beautiful historical sites in Kotagede-Yogyakarta. For example: The square, mosque, and traditional market are an inseparable unit in the Javanese spatial concept. In Javanese, this concept is called Catur Gatra Tunggal. And even more places, as this experience will use bike to do.</span></p>', ' 3 Hour', ' MORNING/ AFTERNOON', '<p><span style=\"font-family: Arial;\">ENGLISH LOCAL GUIDE</span></p><p><span style=\"font-family: Arial; font-size: 10.6667px;\">ENTRANCE FEE</span></p><p><span style=\"font-family: Arial;\">TRADITIONAL CLOTH RENT</span></p><p><span style=\"font-family: Arial;\">MINERAL WATER LOCAL SNACK &amp; DRINK BIKE</span></p>', 'https://kotagedejogja.com/uploads/thumbnail_paket/a3e03075d7cf1ba536f442c0394a61d2.jpeg', 1, '2026-01-13 13:05:50'),
('696645d99ecce', 'Kotagede Walking Tour', 'kotagede-walking-tour', '<div><span style=\"font-family: Arial; font-size: 13.33px;\">Kotagede is a form of old neighborhood which used to be an area of ​​Mataram Islamic Kingdom in the 16th Century. It has a concept of Catur Gatra Tunggal which consists of Mosque (religion), Traditional Market (economic), Palace (Government) and Square (social). As the time goes by strating from royal era, colonialism, independence and modern era there is uniqueness in the forms of architecture, culinary, social life and local wisdom that come into the living culture and heritage.</span></div><div><span style=\"font-size: 13.33px; font-family: Arial;\">This activity will let you experience exploring the truly living museum.</span></div>', '2,5 Hour', 'MORNING/ AFTERNOON ', '<div><span style=\"font-family: Tahoma;\">﻿</span><span style=\"font-family: Arial; font-size: 8.00002pt;\">ENGLISH LOCAL GUIDE</span></div><div><span style=\"font-family: Arial; font-size: 8.00002pt;\">ENTRANCE FEE</span></div><div><span \";\"=\"\" style=\"font-size: 8.00002pt; font-family: Arial;\">TRADITIONAL CLOTH RENT</span></div><div><span \";\"=\"\" style=\"font-size: 8.00002pt; font-family: Arial;\">MINERAL WATER</span><span style=\"font-family: Helvetica;\">﻿</span><span \";\"=\"\" style=\"font-size: 8.00002pt; font-family: Arial;\"></span></div><div><span \";\"=\"\" style=\"font-size: 8.00002pt; font-family: Arial;\">LOCAL SNACK & DRINK</span></div>', 'https://kotagedejogja.com/uploads/thumbnail_paket/1ed59ec9f6356e98e9a5f21b846669f0.jpeg', 1, '2026-01-13 13:17:13'),
('696647d9e69ba', 'Kotagede  Silver Crafting', 'kotagede-silver-crafting', '<p>Kotagede is well-known as the silver art that comes from generation to generation. You will experience making your own art in the host family who worked as a silversmith more than 50 years. They are a local who will teach you to make either a ring, earrings, or pendant. In just a short time (2-3 hours). The participant do all the process from designing through to forging, carving, soldering, polishing, etc. and they will only demonstrate and help to improve your items.</p>', ' 3 Hour', 'MORNING/ AFTERNOON', '<ul><li>HOST FAMILY OF SILVERSMITH</li></ul><p>ENGLISH LOCAL GUIDE</p><p>SILVER MATERIAL</p><p>MINERAL WATER</p>', 'https://kotagedejogja.com/uploads/thumbnail_paket/73d513fa5e80182499c4c30f6577b9d7.jpeg', 1, '2026-01-13 13:25:45'),
('699e66bcda307', 'Epic Java Temple Experience', 'epic-java-temple-experience', '<p>Discover the rich cultural heritage of Yogyakarta with our carefully crafted Borobudur, Prambanan, and Sewu Temple tour. This full-day journey takes you to three of the most iconic temples in Indonesia, offering a perfect blend of history, architecture, and breathtaking scenery.</p><p>Your adventure begins with a visit to Borobudur Temple, the world’s largest Buddhist monument and a UNESCO World Heritage Site. Marvel at the magnificent stone carvings, explore the ancient stupas, and enjoy the peaceful atmosphere surrounding this 9th-century masterpiece.</p><p>Next, continue to the majestic Prambanan Temple, the largest Hindu temple complex in Indonesia. Admire its towering spires dedicated to the Trimurti—Brahma, Vishnu, and Shiva—while learning the fascinating legends behind this architectural wonder.</p><p>The journey concludes at the serene Sewu Temple, often called the “Thousand Temples.” Less crowded yet equally impressive, Sewu offers a tranquil experience with beautifully restored structures and a unique historical charm.</p><p>This tour is perfect for culture lovers, photographers, families, and travelers who want to explore the highlights of Yogyakarta in one memorable trip. Get ready for a day filled with history, beauty, and unforgettable moments.</p>', '8 Hour', 'Morning', '<p>- Air-conditioned private car</p><p>- Professional driver</p><p>- Licensed local guide</p><p>- Mineral water</p><p>- Parking fees</p><p>- Fuel surcharge</p><p>Tour Excludes</p><p>- Entrance tickets to Borobudur Temple IDR 600.000 per person</p><p>- Entrance tickets to Prambanan Temple IDR 400.000 per person</p><p>- Entrance tickets to Sewu Temple (free)</p><p>- Lunch and meals not mentioned</p><p>- Personal expenses</p><p>- Tipping for driver and guide (optional)</p><p>- Personal medication</p><p>- Travel insurance</p><p>- Souvenirs</p><p>Important Note</p><p>- Borobudur Sunrise Tour can be arranged upon request.</p><p>- The sunrise ticket price is IDR 1.000.000 per person.</p><p>- Sunrise ticket must be paid in advance (full payment before the tour).</p>', 'https://kotagedejogja.com/uploads/thumbnail_paket/908bd8ccb6bd219b8c07b7c1bfcf3d11.jpeg', 1, '2026-02-25 03:04:28');

-- --------------------------------------------------------

--
-- Table structure for table `paket_harga`
--

CREATE TABLE `paket_harga` (
  `id_harga` int(11) NOT NULL,
  `id_paket` varchar(13) NOT NULL,
  `minimal_orang` int(11) NOT NULL,
  `maksimal_orang` int(11) DEFAULT NULL,
  `harga_per_orang` int(11) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paket_harga`
--

INSERT INTO `paket_harga` (`id_harga`, `id_paket`, `minimal_orang`, `maksimal_orang`, `harga_per_orang`, `keterangan`) VALUES
(59, '696645d99ecce', 2, 10, 350000, 'per pax'),
(61, '696647d9e69ba', 2, 10, 615000, 'per pax'),
(63, '6966432eca24b', 2, 10, 384000, 'per pax'),
(64, '68f38ddfbb498', 1, 0, 665000, 'per pax'),
(65, '68f38ddfbb498', 2, 10, 450000, 'per pax'),
(67, '696647d9e69ba', 1, 0, 825000, 'per pax');

-- --------------------------------------------------------

--
-- Table structure for table `testimoni`
--

CREATE TABLE `testimoni` (
  `id_testimoni` varchar(13) NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) NOT NULL,
  `deskripsi_alt` text DEFAULT NULL,
  `tanggal_upload` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimoni`
--

INSERT INTO `testimoni` (`id_testimoni`, `nama`, `gambar`, `deskripsi_alt`, `tanggal_upload`) VALUES
('680d797bd2d72', 'tesimonial', 'https://kotagedejogja.com/uploads/image_testimoni/f617e79a80652ad56f591d3ffec8215a.jpg', NULL, '2025-04-27 00:25:31'),
('680d798ca580a', 'tesimonial', 'https://kotagedejogja.com/uploads/image_testimoni/1d581b4b927aff242f1b1c4b573048f1.jpg', NULL, '2025-04-27 00:25:48'),
('680d7997a923c', 'tesimonial', 'https://kotagedejogja.com/uploads/image_testimoni/435e9473feed351ff59500fa41fba6ff.jpg', NULL, '2025-04-27 00:25:59'),
('680d79a126506', 'tesimonial', 'https://kotagedejogja.com/uploads/image_testimoni/8b70158af34d08b8f15095262afda403.jpg', NULL, '2025-04-27 00:26:09'),
('680d79af2d9d5', 'tesimonial', 'https://kotagedejogja.com/uploads/image_testimoni/4b0b73b154f9ee214773d6cbb6aeec70.jpg', NULL, '2025-04-27 00:26:23'),
('680d79cfd5dfa', 'tesimonial', 'https://kotagedejogja.com/uploads/image_testimoni/f407ec6f0fc51f8f1367a3d0b300d7df.jpg', NULL, '2025-04-27 00:26:55'),
('680d79da047a5', 'tesimonial', 'https://kotagedejogja.com/uploads/image_testimoni/f666cef63e900b2db2332cd4600a40f9.jpg', NULL, '2025-04-27 00:27:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(254) NOT NULL,
  `activation_selector` varchar(255) DEFAULT NULL,
  `activation_code` varchar(255) DEFAULT NULL,
  `forgotten_password_selector` varchar(255) DEFAULT NULL,
  `forgotten_password_code` varchar(255) DEFAULT NULL,
  `forgotten_password_time` int(11) UNSIGNED DEFAULT NULL,
  `remember_selector` varchar(255) DEFAULT NULL,
  `remember_code` varchar(255) DEFAULT NULL,
  `created_on` int(11) UNSIGNED NOT NULL,
  `last_login` int(11) UNSIGNED DEFAULT NULL,
  `active` tinyint(1) UNSIGNED DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `company` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `image_thumb` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `ip_address`, `username`, `password`, `email`, `activation_selector`, `activation_code`, `forgotten_password_selector`, `forgotten_password_code`, `forgotten_password_time`, `remember_selector`, `remember_code`, `created_on`, `last_login`, `active`, `first_name`, `last_name`, `company`, `phone`, `image_thumb`) VALUES
(8, '::1', 'rohmad', '$2y$10$G/rJsOG0z3TYE7piZygnWOm0AqpYbwjaouR6I6pAtY45oF.UOipsq', 'rohmadfacrudin5@gmail.com', NULL, NULL, NULL, NULL, NULL, '13da5d18e33cb0488049e0db41833091202e213b', '$2y$10$y1Hs.XCMsnywZIh4DURFGuGr.e98BQWSEk6QvR0Mh7DbpRbeL3w7S', 1744696004, 1776306672, 1, 'rohmad', NULL, NULL, NULL, 'https://img.salaf.online/stock/junk_image.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users_groups`
--

CREATE TABLE `users_groups` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `group_id` mediumint(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_groups`
--

INSERT INTO `users_groups` (`id`, `user_id`, `group_id`) VALUES
(12, 3, 0),
(17, 8, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id_artikel`),
  ADD UNIQUE KEY `slug_artikel` (`slug_artikel`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id_galeri`);

--
-- Indexes for table `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paket`
--
ALTER TABLE `paket`
  ADD PRIMARY KEY (`id_paket`),
  ADD UNIQUE KEY `slug_paket` (`slug_paket`);

--
-- Indexes for table `paket_harga`
--
ALTER TABLE `paket_harga`
  ADD PRIMARY KEY (`id_harga`);

--
-- Indexes for table `testimoni`
--
ALTER TABLE `testimoni`
  ADD PRIMARY KEY (`id_testimoni`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uc_email` (`email`),
  ADD UNIQUE KEY `uc_activation_selector` (`activation_selector`),
  ADD UNIQUE KEY `uc_forgotten_password_selector` (`forgotten_password_selector`),
  ADD UNIQUE KEY `uc_remember_selector` (`remember_selector`);

--
-- Indexes for table `users_groups`
--
ALTER TABLE `users_groups`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `groups`
--
ALTER TABLE `groups`
  MODIFY `id` mediumint(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `paket_harga`
--
ALTER TABLE `paket_harga`
  MODIFY `id_harga` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users_groups`
--
ALTER TABLE `users_groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
