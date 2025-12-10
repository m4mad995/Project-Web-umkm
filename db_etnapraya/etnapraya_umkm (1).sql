-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2025 at 06:29 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `etnapraya_umkm`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`) VALUES
(1, 'bags'),
(2, 'lanyard'),
(3, 'Limited'),
(4, 'Merchendise'),
(5, 'sepatu');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_id_midtrans` varchar(50) NOT NULL,
  `total_price` int(11) NOT NULL,
  `order_status` enum('pending','paid','failed','cancelled') DEFAULT 'pending',
  `snap_token` varchar(255) DEFAULT NULL,
  `nama_penerima` varchar(100) NOT NULL,
  `alamat_pengiriman` text NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `payment_method` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_id_midtrans`, `total_price`, `order_status`, `snap_token`, `nama_penerima`, `alamat_pengiriman`, `no_telp`, `created_at`, `updated_at`, `payment_method`) VALUES
(1, 1, 'ETNA-1763466140-915', 1920000, 'pending', '45cd5146-e202-48b0-ad6f-54dc93149aa4', 'Jarwo Soponyono', ', ,  ', '', '2025-11-18 18:42:20', '2025-11-18 18:42:22', NULL),
(2, 1, 'ETNA-1763602359-381', 1920000, 'pending', '93a91daa-64a2-447c-94cd-e4873c55c782', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-11-20 08:32:39', '2025-11-20 08:32:40', NULL),
(3, 1, 'ETNA-1763602423-921', 1920000, 'pending', 'c72af501-fbc7-4fa8-a2dc-ec476d5ba948', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-11-20 08:33:43', '2025-11-20 08:33:44', NULL),
(4, 1, 'ETNA-1763602457-189', 1920000, 'pending', '05e9104e-e07e-497e-a6ca-736e301bac66', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-11-20 08:34:17', '2025-11-20 08:34:18', NULL),
(5, 1, 'ETNA-1763602489-890', 1920000, 'pending', 'd88445ab-94bf-4102-ab27-8c1eb7b472f0', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-11-20 08:34:49', '2025-11-20 08:34:50', NULL),
(6, 1, 'ETNA-1763810207-226', 920000, 'pending', 'fe109b2b-8e7b-4341-a84b-4b91164d9cb3', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-11-22 18:16:47', '2025-11-22 18:16:48', NULL),
(7, 1, 'ETNA-1763983322-295', 470000, 'pending', '9dbebc46-48d6-4547-aeb6-cda479740e41', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-11-24 18:22:02', '2025-11-24 18:22:04', NULL),
(8, 1, 'ETNA-1764001574-642', 3020000, 'pending', '8242989e-269d-4ade-bd40-979d7c123d3d', 'Jarwo Soponyono', ', ,  ', '', '2025-11-24 23:26:14', '2025-11-24 23:26:15', NULL),
(9, 1, 'ETNA-1764001596-330', 3020000, 'paid', '9fc06be6-2fd0-468e-b315-2a0d564073a0', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-11-24 23:26:36', '2025-11-24 23:26:58', NULL),
(10, 1, 'ETNA-1764735042-913', 3020000, 'pending', '35134b0d-b2ac-41bf-953a-1826467bcd59', 'sopo nyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-12-03 11:10:42', '2025-12-03 11:10:42', NULL),
(11, 1, 'ETNA-1764735058-525', 3020000, 'pending', '1bb4141c-5f71-49c1-a254-190b0a282420', 'Jarwo Soponyono', ', ,  ', '', '2025-12-03 11:10:58', '2025-12-03 11:10:58', NULL),
(12, 1, 'ETNA-1764735616-807', 1920000, 'pending', '9ec59980-1236-45a8-b27f-9b0397d48beb', 'adit gaming', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-12-03 11:20:16', '2025-12-03 11:20:17', NULL),
(13, 1, 'ETNA-1764739186-811', 920000, '', 'b1ebd413-c14a-4f7c-b897-2af6ee7b0bb9', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-12-03 12:19:46', '2025-12-04 12:27:53', 'BNI Virtual Account'),
(14, 1, 'ETNA-1764739273-340', 1370000, 'pending', '9f9eb4bc-e1c2-4392-ab09-80741018c8bb', 'Jarwo Soponyono', ', ,  ', '', '2025-12-03 12:21:13', '2025-12-03 12:21:13', NULL),
(15, 1, 'ETNA-1764739322-301', 1520000, 'pending', '5240af72-e4d0-4c45-bc2a-e3b1de56b5a0', 'Jarwo Soponyono', ', ,  ', '', '2025-12-03 12:22:02', '2025-12-03 12:22:03', NULL),
(16, 1, 'ETNA-1764743271-633', 470000, 'paid', 'cea30fb1-7780-4503-8641-6c6286844bbb', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-12-03 13:27:51', '2025-12-03 13:28:07', 'BNI Virtual Account'),
(17, 1, 'ETNA-1764837322-481', 3520000, 'paid', 'ab971e88-1f8b-401a-a546-96dae5bc6b7a', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-12-04 15:35:22', '2025-12-04 15:35:46', 'BNI Virtual Account'),
(18, 1, 'ETNA-1764860708-201', 3520000, 'pending', '04b01547-2623-4a35-a846-deafb215e48b', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-12-04 22:05:08', '2025-12-04 22:05:09', NULL),
(19, 1, 'ETNA-1765249064-702', 3520000, 'pending', 'ba54566f-80f9-40ed-9274-46cb7b9dd596', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-12-09 09:57:44', '2025-12-09 09:57:45', NULL),
(20, 1, 'ETNA-1765249066-879', 3520000, 'pending', 'a5e16b6c-3c66-4069-a4c1-576db3cb4224', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-12-09 09:57:46', '2025-12-09 09:57:46', NULL),
(21, 1, 'ETNA-1765249066-849', 3520000, 'pending', '1901c68c-c934-442d-ac70-def807f56622', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-12-09 09:57:46', '2025-12-09 09:57:47', NULL),
(22, 1, 'ETNA-1765249067-684', 3520000, 'pending', 'b52d02b4-fa73-4def-9317-f249cde30cb7', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-12-09 09:57:47', '2025-12-09 09:57:48', NULL),
(23, 1, 'ETNA-1765249068-559', 3520000, 'pending', 'a38e3bfe-19ee-4c3a-b05c-e075001cf7b7', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-12-09 09:57:48', '2025-12-09 09:57:49', NULL),
(24, 1, 'ETNA-1765249069-524', 3520000, 'pending', '1423c5be-5565-4d90-93e9-d367272ddeea', 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-12-09 09:57:49', '2025-12-09 09:57:49', NULL),
(25, 1, 'ETNA-1765249794-470', 3520000, 'pending', NULL, 'Jarwo Soponyono', 'jl. smea no. 4, SuraJAWa, Jawa Tes 12345', '08123478954', '2025-12-09 10:09:54', '2025-12-09 10:09:54', NULL),
(26, 1, 'ORD-1765250416-278', 3520000, 'pending', NULL, '', '', '', '2025-12-09 10:20:16', '2025-12-09 10:20:16', NULL),
(27, 1, 'ORD-1765250498-211', 3520000, 'pending', NULL, '', '', '', '2025-12-09 10:21:38', '2025-12-09 10:21:38', NULL),
(28, 1, 'ORD-1765250658-727', 3520000, 'paid', NULL, '', '', '', '2025-12-09 10:24:18', '2025-12-09 10:24:55', 'BNI Virtual Account');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` varchar(50) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`) VALUES
(1, 1, '1', 1, 1900000, '2025-11-18 18:42:20'),
(2, 2, '3', 1, 1900000, '2025-11-20 08:32:39'),
(3, 3, '3', 1, 1900000, '2025-11-20 08:33:43'),
(4, 4, '3', 1, 1900000, '2025-11-20 08:34:17'),
(5, 5, '3', 1, 1900000, '2025-11-20 08:34:49'),
(6, 6, '5', 2, 450000, '2025-11-22 18:16:47'),
(7, 7, '5', 1, 450000, '2025-11-24 18:22:02'),
(8, 8, '4', 2, 1500000, '2025-11-24 23:26:14'),
(9, 9, '4', 2, 1500000, '2025-11-24 23:26:36'),
(10, 10, '4', 2, 1500000, '2025-12-03 11:10:42'),
(11, 11, '4', 2, 1500000, '2025-12-03 11:10:58'),
(12, 12, '3', 1, 1900000, '2025-12-03 11:20:16'),
(13, 13, '5', 2, 450000, '2025-12-03 12:19:46'),
(14, 14, '5', 3, 450000, '2025-12-03 12:21:13'),
(15, 15, '4', 1, 1500000, '2025-12-03 12:22:02'),
(16, 16, '5', 1, 450000, '2025-12-03 13:27:51'),
(17, 17, '8', 1, 3500000, '2025-12-04 15:35:22'),
(18, 18, '8', 1, 3500000, '2025-12-04 22:05:08'),
(19, 19, '8', 1, 3500000, '2025-12-09 09:57:44'),
(20, 20, '8', 1, 3500000, '2025-12-09 09:57:46'),
(21, 21, '8', 1, 3500000, '2025-12-09 09:57:46'),
(22, 22, '8', 1, 3500000, '2025-12-09 09:57:47'),
(23, 23, '8', 1, 3500000, '2025-12-09 09:57:48'),
(24, 24, '8', 1, 3500000, '2025-12-09 09:57:49'),
(25, 25, '8', 1, 3500000, '2025-12-09 10:09:54');

-- --------------------------------------------------------

--
-- Table structure for table `pesan_kontak`
--

CREATE TABLE `pesan_kontak` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `waktu_kirim` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesan_kontak`
--

INSERT INTO `pesan_kontak` (`id`, `nama`, `email`, `pesan`, `waktu_kirim`) VALUES
(1, 'Jarwo Soponyono', 'JarwoSopo@gmail.com', 'resdtyfghiojk,lmjhgxdrseert8yhuijknbvgxdsdrtyuoijlknm,mbhcgtyoiujknmbvcfse5r6t7', '2025-11-18 08:44:50');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `deskripsi_singkat` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `detail_ukuran` text DEFAULT NULL,
  `cara_penyimpanan` text DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `warna` varchar(100) DEFAULT NULL,
  `is_new` tinyint(1) DEFAULT 0,
  `is_best_seller` tinyint(1) DEFAULT 0,
  `is_discount` tinyint(1) DEFAULT 0,
  `gambar_tambahan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gambar_tambahan`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `kategori_id`, `nama_produk`, `deskripsi_singkat`, `deskripsi`, `detail_ukuran`, `cara_penyimpanan`, `harga`, `stok`, `gambar`, `warna`, `is_new`, `is_best_seller`, `is_discount`, `gambar_tambahan`) VALUES
(1, 1, 'Kyomi Surabaya', 'Tas Kyomi Surabaya by Etnapraya', '👜 Material: Kulit sapi asli premium dengan sentuhan motif Surabaya UV print yang khas\r\n🪡 Tas Kyomi dibuat menggunakan kulit asli premium, dihiasi dengan motif Suro dan Boyo serta bunga Tabebuya melalui teknik UV print yang detail. Motif ini merepresentasikan semangat, keteguhan, dan keindahan kota Surabaya. Dengan craftsmanship yang rapi dan material kulit berkualitas, Tas Kyomi memancarkan kesan elegan sekaligus menghadirkan identitas budaya yang bermakna untuk setiap pemakainya. Desainnya yang timeless membuat tas ini cocok untuk berbagai kesempatan.\r\n\r\n📌 Fitur:\r\n✅ Terbuat dari kulit sapi asli premium\r\n✅ Dilengkapi tali panjang yang dapat dilepas pasang (detachable strap)\r\n✅ Lining dalam berbahan suede yang lembut dan mewah\r\n✅ Bagian dalam tas dilengkapi dengan 1 kantong berzipper dan 6 kompartemen kartu untuk menyimpan barang bawaan harian\r\n✅ Flap tas dilengkapi dengan magnet untuk keamanan barang bawaan\r\n✅ Warna elegan yang mudah dipadukan dengan berbagai gaya pakaianmu\r\n\r\n📌 Overview:\r\nTas Kyomi hadir untuk melengkapi aktivitasmu sehari-hari dengan desain klasik dan timeless, cocok untuk kerja, hangout, hingga acara formal. Motif Suro dan Boyo serta bunga Tabebuya Surabaya memberikan sentuhan eksklusif, mencerminkan kekuatan dan keindahan budaya, serta menjadi kebanggaan saat dikenakan.', 'P : 21,5 cm, L : 6,5 cm, T : 20 cm', '📏 Size Chart:\r\n✨ Panjang: 21 cm\r\n✨ Lebar: 7 cm\r\n✨ Tinggi: 14 cm\r\n✨ Tinggi Handle: 5 cm \r\n✨ Shoulder Strap: 70–130 cm (adjustable)', 1900000, 10, 'produk_6918ab283481c.png', '[\"2\",\"1\"]', 0, 1, 1, '[\"produk_69311e62e8a19_add_1.png\",\"produk_69311e62e8a19_add_2.png\",\"produk_69311e62e8a19_add_3.png\"]'),
(3, 1, 'Eliza', 'Tas Eliza by Etnapraya', '👜 Material: Kulit sapi asli premium\r\n🪡 Motif grafir kawung dan semanggi menggambarkan budaya Indonesia. \r\n\r\n📌 Fitur:\r\n✅ Tersedia kantong tanpa zipper dibagian depan                                                   \r\n✅  Bagian dalam tas dilengkapi dengan 1 kantong dan 6 kompartemen kartu untuk menyimpan barang bawaan harian\r\n✅ Tali panjang material leather dengan rantai yang elegant\r\n✅ Zipper premium anti macet untuk keamanan barang\r\n✅ Warna elegan mudah dipadukan dengan berbagai gaya\r\n\r\n📌 Overview:\r\nTas Eliza hadir dengan desain klasik dan timeless, cocok untuk kerja, meeting, maupun aktivitas harian. Dengan detail motif kawung ataupun semanggi. Tas ini memberikan kesan eksklusif sambil tetap aman dan nyaman digunakan.', '📏 Size Chart:\r\nPanjang: 22 cm\r\nLebar: 7 cm\r\nTinggi: 16 cm\r\nTinggi Handle: 5 cm\r\nShoulder Strap: 110 cm', 'Simpan tas dalam suhu ruang dan telah dimasukkan ke dalam dust bag\r\nHindari mengabungkan tempat penyimpanan antara Tas Bungur dengan produk tas lainnya\r\nHindari paparan sinar matahari langsung ke tempat penyimpanan\r\nBersihkan produk dari debu secara berkala', 1900000, 10, 'produk_691d3069a5685.png', '[\"2\",\"3\",\"1\"]', 1, 1, 0, NULL),
(4, 1, 'Nyra Basic', 'Nyra by Etnapraya', '👜 Material: Kulit sapi asli premium\r\n🪡 Nyra merupakan aksesori elegan yang mengunakan material kulit sapi berkualitas tinggi. Berwarna hitam yang versitle dengan aksesoris rantai yang elegan, Nyra ini menawarkan sentuhan klasik yang stylish dan tahan lama. Ideal untuk menambah kesan mewah pada outfit hangout anda\r\n\r\n📌 Fitur:\r\n✅ Terbuat dari kulit sapi asli premium\r\n✅ Dilengkapi tali rantai berkilau dengan terdapat bahan kulit di bagian tengah, strap juga dapat dilepas pasang (detachable strap)\r\n✅ Lining dalam berbahan suede yang lembut dan mewah\r\n✅ Warna monochrom yang mudah dipadukan dengan berbagai gaya pakaianmu\r\n\r\n📌 Overview:\r\nTas Nyra hadir untuk melengkapi aktivitas santaimu sehari-hari dengan desain klasik dan timeless, cocok untuk pergi ke cafe, liburan, maupun merchandise acara forma', '📏 Size Chart:\r\n✨ Panjang: 21 cm\r\n✨ Lebar: 3 cm\r\n✨ Tinggi: 12 cm\r\n✨ Panjang Strap: 52 cm', 'Simpan tas dalam suhu ruang dan telah dimasukkan ke dalam dust bag\r\nHindari mengabungkan tempat penyimpanan antara Tas Bungur dengan produk tas lainnya\r\nHindari paparan sinar matahari langsung ke tempat penyimpanan\r\nBersihkan produk dari debu secara berkala', 1500000, 7, 'produk_691f06d1cb8a9.png', '[\"3\"]', 1, 0, 1, '[\"produk_69311dba7f836_add_1.png\",\"produk_69311dba7f836_add_2.png\",\"produk_69311dba7f836_add_3.png\"]'),
(5, 2, 'Etna Lanyard', 'Etna Lanyard by Etnapraya', '👜 Material: Kulit sapi asli premium dengan motif batik Kawung\r\n🪡 Etna Lanyard memadukan motif batik tradisional dengan material kulit sapi berkualitas tinggi, menghasilkan aksesori elegan dan stylish untuk ID card Anda. Dengan warna coklat dan maroon yang klasik, lanyard ini tidak hanya mempercantik tampilan, tetapi juga tahan lama dan fungsional untuk kebutuhan harian.\r\n\r\n📌 Fitur:\r\n✅ Material holder terbuat dari kulit sapi premium (cow leather)\r\n✅ Tali lanyard terbuat dari kulit sapi berbentuk pipih yang nyaman digunakan\r\n✅ Dihiasi motif batik Kawung pada bagian depan dan belakang\r\n✅ Tersedia dalam warna coklat dan maroon yang menawan\r\n✅ Pada bagian belakang holder terdapat 3 slot tambahan untuk kartu ATM/KTP, dll\r\n✅ Memberikan kesan elegan dan profesional untuk tampilan harianmu\r\n\r\n📌 Overview:\r\nEtna Lanyard hadir sebagai pilihan tepat untuk menambah kesan profesional sekaligus stylish pada ID card-mu. Desain klasik dan timeless dengan motif Kawung khas Indonesia menjadikan lanyard ini cocok digunakan untuk kerja, meeting, maupun acara formal.', '📏 Size Chart:\r\n✨ Ukuran holder: 7.5 cm x 12.5 cm\r\n✨ Panjang keliling tali lanyard: 93 cm\r\n✨ Lebar tali lanyard: 1.5 cm', 'Lapisi lanyard menggunakan paperwrap\r\nKemudian letakkan lanyard pada box penyimpanan\r\nSimpan lanyard dalam suhu ruang\r\nHindari mengabungkan tempat penyimpanan antara lanyard dengan produk lainnya\r\nHindari paparan sinar matahari langsung ke tempat penyimpanan\r\nBersihkan produk dari debu secara berkala', 450000, 10, 'produk_691f32fc3e3ec.png', '[\"6\",\"7\"]', 1, 0, 0, '[\"produk_691f32fc3e3ec_1.png\",\"produk_691f32fc3e3ec_2.png\",\"produk_691f32fc3e3ec_3.png\",\"produk_691f32fc3e3ec_4.png\"]'),
(6, 1, 'Tas Maia', 'Tas Maia by Etnapraya', '👜 Material: Kulit sapi asli premium dengan motif Kawung yang elegan\r\n🪡 Tas Maia memadukan kulit asli dengan motif Kawung yang anggun, menghadirkan pesona etnik dengan sentuhan unik pada setiap detailnya. Motif Kawung yang melambangkan keseimbangan dan keindahan memberikan kesan eksklusif, menjadikan setiap tas istimewa bagi pemakainya.\r\n\r\n📌 Fitur:\r\n✅ Terbuat dari kulit sapi asli premium\r\n✅ Lining dalam berbahan suede lembut dan mewah\r\n✅ Dilengkapi 1 kantong ber-zipper dan 3 slot kartu di bagian dalam untuk menyimpan barang bawaan harian\r\n✅ Zipper premium anti macet untuk keamanan barang bawaan\r\n✅ Warna elegan yang mudah dipadukan dengan berbagai gaya pakaianmu\r\n\r\n📌 Overview:\r\nTas Maia hadir untuk menemani aktivitasmu sehari-hari dengan desain klasik dan timeless, cocok untuk hangout maupun acara formal. Motif Kawung sebagai simbol keseimbangan dan keindahan memberikan sentuhan eksklusif dan anggun, sekaligus praktis untuk kebutuhan harianmu.', '📏 Size Chart:\r\n✨ Panjang: 25 cm\r\n✨ Lebar: 8 cm\r\n✨ Tinggi: 14 cm\r\n✨ Tinggi Handle: 18 cm', 'Simpan tas dalam suhu ruang dan telah dimasukkan ke dalam dust bag\r\nHindari mengabungkan tempat penyimpanan antara Tas Bungur dengan produk tas lainnya\r\nHindari paparan sinar matahari langsung ke tempat penyimpanan\r\nBersihkan produk dari debu secara berkala', 900000, 10, 'produk_693109fc34cd8.png', '[\"4\",\"3\",\"5\"]', 1, 0, 0, '[\"produk_693109fc34cd8_1.png\",\"produk_693109fc34cd8_2.png\"]'),
(7, 1, 'Tas Bungur', 'Tas Bungur by Etnapray', '👜 Material: Premium genuine cow leather dipadukan dengan kain Batik Bungur Surabaya yang ikonik\r\n🪡 Perpaduan keanggunan dan kekayaan budaya Indonesia dalam satu produk memukau\r\n\r\n📌 Fitur:\r\n✅ Kompartemen utama dengan ruang yang cukup untuk kebutuhan harianmu\r\n✅ Tersedia 3 compartment di bagian dalam tas untuk kartu \r\n✅ Adjustable strap, dapat digunakan sebagai sling bag, handbag atau shoulder bag\r\n✅ Lining dalam menggunakan material suede yang lembut\r\n✅ Zipper premium anti macet untuk menjaga keamanan barang\r\n✅ Perpaduan warna elegan yang mudah dipadukan dengan berbagai gaya pakaianmu\r\n\r\n📌 Overview:\r\nTas Bungur siap menemani aktivitas wanita Indonesia dengan desain klasik dan timeless, cocok untuk kerja, meeting, kondangan, ataupun hangout. Perpaduan kulit sapi premium dan motif Batik Bungur Surabaya memberikan kesan eksklusif serta sentuhan budaya Indonesia yang anggun.', '📏 Size Chart:\r\n✨ Size M: 26 cm x 16 cm x 8.5 cm\r\n✨ Size S: 20 cm x 13 cm x 6 cm', 'Simpan tas dalam suhu ruang dan telah dimasukkan ke dalam dust bag\r\nHindari mengabungkan tempat penyimpanan antara Tas Bungur dengan produk tas lainnya\r\nHindari paparan sinar matahari langsung ke tempat penyimpanan\r\nBersihkan produk dari debu secara berkala', 2500000, 20, 'produk_69311d65a31bd.png', '[\"2\",\"4\",\"3\",\"1\"]', 1, 0, 0, '[\"produk_69311d65a31bd_1.png\",\"produk_69311d65a31bd_2.png\",\"produk_69311d65a31bd_3.png\",\"produk_69311d65a31bd_4.png\"]'),
(8, 1, 'NALA BASIC', 'NALA BASIC by Etnapraya', '👜 Material: Kulit sapi asli premium \r\n\r\n📌 Fitur:\r\n✅ Kompartemen utama luas, muat laptop hingga 15 inch, dokumen, dan perlengkapan kerja\r\n✅ Saku belakang dengan resleting untuk kunci dan barang kecil\r\n✅ 3 kantong kecil di bagian dalam untuk barang kecil\r\n✅ Tali panjang adjustable, bisa jadi sling bag, shoulder bag, atau handbag\r\n✅ Dilengkapi shoulder pad agar lebih nyaman digunakan\r\n✅ Zipper premium anti macet untuk keamanan barang\r\n✅ Warna elegan mudah dipadukan dengan berbagai gaya\r\n\r\n📌 Overview:\r\nNala Bag hadir dengan desain klasik dan timeless, cocok untuk kerja, meeting, maupun aktivitas harian. Dengan detail  emboss logo Etnapraya, tas ini memberikan kesan eksklusif sambil tetap aman dan nyaman digunakan.', '📏 Size Chart:\r\nPanjang: 38 cm\r\nLebar: 9 cm\r\nTinggi: 28 cm\r\nTinggi Handle: 15 cm\r\nShoulder Strap: 70–130 cm (adjustable)', 'Simpan tas dalam suhu ruang dan telah dimasukkan ke dalam dust bag\r\nHindari mengabungkan tempat penyimpanan antara Tas Bungur dengan produk tas lainnya\r\nHindari paparan sinar matahari langsung ke tempat penyimpanan\r\nBersihkan produk dari debu secara berkala', 3500000, 10, 'produk_69311ff43cc97.png', '[\"4\",\"3\",\"5\"]', 0, 1, 0, '[\"produk_69311ff43cc97_1.jpg\",\"produk_69311ff43cc97_2.png\",\"produk_69311ff43cc97_3.png\",\"produk_69311ff43cc97_4.png\"]');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `order_id` varchar(100) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `nama_penerima` varchar(255) NOT NULL,
  `alamat_pengiriman` text NOT NULL,
  `waktu_order` timestamp NOT NULL DEFAULT current_timestamp(),
  `status_pembayaran` varchar(50) NOT NULL DEFAULT 'pending',
  `status_pesanan` varchar(50) NOT NULL DEFAULT 'menunggu_pembayaran',
  `metode_pembayaran` varchar(100) DEFAULT NULL,
  `total_price` int(11) NOT NULL,
  `payment_method` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaction_details`
--

CREATE TABLE `transaction_details` (
  `id` int(11) NOT NULL,
  `order_id` varchar(100) NOT NULL,
  `product_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Jarwo Soponyono', 'JarwoSopo@gmail.com', '$2y$10$qGjY9LCjvjN0WvKJFtSwAuusYfCvuP3jikOiZ0.dFmWhd/zuipuQi', 'user', '2025-11-05 02:47:55', '2025-11-05 02:47:55'),
(2, 'admin testing', 'adminTesting1@gmail.com', '$2y$10$00nctQNYoVHgykQgPNVa8OeQ4QXU13/TMFLz5fo0I3HDsSySjf9.2', 'admin', '2025-11-13 04:05:41', '2025-11-13 07:01:54');

-- --------------------------------------------------------

--
-- Table structure for table `warna`
--

CREATE TABLE `warna` (
  `id` int(11) NOT NULL,
  `nama_warna` varchar(50) NOT NULL,
  `kode_hex` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `warna`
--

INSERT INTO `warna` (`id`, `nama_warna`, `kode_hex`) VALUES
(1, 'Merah', '#FF0000'),
(2, 'Biru', '#0000FF'),
(3, 'Hitam', '#000000'),
(4, 'coklat muda', '#BD835C'),
(5, 'merah maroon', '#B44B4B'),
(6, 'coklat', '#7A5C5C'),
(7, 'coklat syrup', '#492000'),
(8, 'coklat susu', '#877373');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id_midtrans` (`order_id_midtrans`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `pesan_kontak`
--
ALTER TABLE `pesan_kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `email_2` (`email`);

--
-- Indexes for table `warna`
--
ALTER TABLE `warna`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `pesan_kontak`
--
ALTER TABLE `pesan_kontak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaction_details`
--
ALTER TABLE `transaction_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `warna`
--
ALTER TABLE `warna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD CONSTRAINT `transaction_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `transactions` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
