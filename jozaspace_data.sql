--
-- Seeding data for table `jozaspace_db`
--

USE `jozaspace_db`;

--
-- Data for table `sections`
--
INSERT INTO `sections` (`section_name`, `title`, `content`, `image_url`, `is_active`) VALUES
('hero', 'Ruang Tenang, Momen Bermakna', 'Temukan perpaduan unik antara cafe, workspace, dan boutique dalam satu naungan yang terinspirasi dari ketenangan alam.', 'hero-background.jpg', 1),
('about', 'Tentang Joza Space', 'Joza Space lahir dari mimpi untuk menciptakan sebuah oase di tengah kesibukan kota. Kami bukan sekadar tempat minum kopi, tapi sebuah "ruang hidup" di mana setiap sudutnya dirancang untuk kenyamanan, kreativitas, dan ketenangan Anda. Dari aroma kopi pilihan hingga koleksi butik yang dikurasi, semua kami persembahkan untuk pengalaman yang personal dan mendalam.', 'about-us-image.jpg', 1),
('cta_closing', 'Kunjungi Kami Hari Ini', 'Waktu terbaik untuk merasakan ketenangan adalah sekarang. Kami menantikan kehadiran Anda.', NULL, 1);

--
-- Data for table `menu_items`
--
INSERT INTO `menu_items` (`name`, `description`, `price`, `image_url`, `category`, `is_featured`, `is_active`) VALUES
('Aren Latte', 'Perpaduan klasik espresso, susu segar, dan manisnya gula aren pilihan.', 28000.00, 'menu-aren-latte.jpg', 'Kopi', 1, 1),
('Joza Signature', 'Mocktail kopi dengan sentuhan rempah rahasia dan kesegaran lemon.', 35000.00, 'menu-joza-signature.jpg', 'Kopi', 1, 1),
('Truffle Fries', 'Kentang goreng renyah dengan minyak truffle dan taburan keju parmesan.', 45000.00, 'menu-truffle-fries.jpg', 'Makanan Ringan', 1, 1),
('Japanese Matcha', 'Bubuk matcha premium dari Uji, Jepang, disajikan dengan susu hangat.', 32000.00, 'menu-matcha.jpg', 'Non-Kopi', 0, 1);

--
-- Data for table `testimonials`
--
INSERT INTO `testimonials` (`customer_name`, `review_text`, `rating`, `is_active`) VALUES
('Andira P.', 'Tempatnya beneran setenang itu. Kopi enak, wifinya kenceng, plus bisa liat-liat baju lucu. Bakal jadi tempat kerja andalan.', 5, 1),
('Reza F.', 'Signature mocktail kopinya juara! Gak pernah nemu rasa kayak gini di tempat lain. Highly recommended.', 5, 1),
('Clara W.', 'Suka banget sama playlist lagunya, bikin makin fokus ngerjain deadline. Detail-detail kecilnya diperhatiin banget.', 5, 1);

--
-- Data for table `gallery_images`
--
INSERT INTO `gallery_images` (`title`, `alt_text`, `image_url`, `category`, `is_active`) VALUES
('Sudut Baca Indoor', 'Sudut ruangan dengan sofa dan tanaman hijau', 'gallery-indoor-1.jpg', 'Indoor', 1),
('Co-working Space', 'Area kerja bersama dengan meja panjang dari kayu', 'gallery-indoor-2.jpg', 'Indoor', 1),
('Taman Belakang', 'Area outdoor dengan kursi dan banyak tanaman', 'gallery-outdoor-1.jpg', 'Outdoor', 1),
('Koleksi Boutique', 'Display pakaian di area boutique', 'gallery-boutique-1.jpg', 'Boutique', 1);

--
-- Data for table `site_settings`
--
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('address', 'Jl. Ketenangan No. 123, Jakarta Selatan'),
('phone', '0812-3456-7890'),
('email', 'hello@jozaspace.com'),
('opening_hours', 'Senin - Minggu: 08:00 - 22:00'),
('google_maps_url', 'https://maps.google.com/?q=-6.26149,106.81062');
