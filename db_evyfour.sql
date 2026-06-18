-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Agu 2023 pada 07.57
-- Versi server: 10.4.22-MariaDB
-- Versi PHP: 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_evyfour`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quotes` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `video` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `footer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sponsorship` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `abouts`
--

INSERT INTO `abouts` (`id`, `name`, `body`, `image`, `quotes`, `video`, `footer`, `sponsorship`, `phone`, `whatsapp`, `email`, `created_at`, `updated_at`) VALUES
(1, 'evyfour', 'EvyFour merupakan channel YouTube asli dari kabupaten Klaten yang bermula dari 4 orang teman yang memiliki keahlian di\n            bidangnya masing-masing, baik dibidang teknis maupun non teknis. EvyFour mulai\n            berdiri sejak bulan Mei 2021 yang menyuguhkan konten berupa podcast dan\n            masih konsisten menyediakan suguhan yang berkualitas, informatif, menginspirasi, serta menghibur kepada para penonton YouTube sampai saat ini. Seiring Berjalannya waktu, konten yang semulai hanya berbentuk podcast semakin\n            berkembang dan variatif. Hingga akhirnya, saat ini Evyfour membuka layanan media kreatif untuk membatu memenuhi kebutuhan komunikasi suatu korporasi bisnis maupun perorangan.', 'img/lensa.jpg', 'Optimasi Digital Anda dengan Media yang Baik', '5-Ps9enreno', 'EvyFour merupakan channel YouTube asli dari kabupaten Klaten yang berdiri sejak bulan Mei 2021. Menyuguhkan konten yang berkualitas, informatif, menginspirasi, serta menghibur kepada para penonton.', 'Sponsorship adalah bentuk pemasaran untuk mempromosikan merek atau produk melalui dukungan kegiatan atau acara tertentu. Dalam hal ini Evyfour menawarkan layanan pemasaran melalui video pada channel YouTube Evyfour serta konten-konten pada media sosial Evyfour. Jika produk panjenengan ingin ditaruh di setiap video Evyfour silakan mengisi formulir dengan memencet tombol dibawah ini:', '+62 858-9530-6839 (Randi Rahmawan)', '6285895306839', 'evfourproduction@gmail.com', '2023-07-03 23:35:55', '2023-07-03 23:35:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `articles`
--

CREATE TABLE `articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL DEFAULT 2,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'img/girpasang.jpg',
  `video` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `articles`
--

INSERT INTO `articles` (`id`, `category_id`, `user_id`, `title`, `slug`, `excerpt`, `body`, `thumbnail`, `video`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Desa Ngupit Desa Tertua??', 'desa-ngupit-desa-tertua', 'Desa Ngupit di Klaten, Jawa Tengah memang memiliki sejarah yang panjang. Meskipun tidak memiliki status administrasi kewilayahan, nama Ngupit atau Upi...', '<div>Desa Ngupit di Klaten, Jawa Tengah memang memiliki sejarah yang panjang. Meskipun tidak memiliki status administrasi kewilayahan, nama Ngupit atau Upit sudah terlanjur melegenda. Nama Ngupit bahkan sudah disebutkan dalam sebuah prasasti kuno peninggalan dinasti Mataram Kuno sekitar 1.155 tahun yang lalu.<br><br>Prasasti Upit atau Yupit adalah prasasti berbentuk batu lingga bersurat yang ditemukan di Desa Kahuman, Kecamatan Ngawen, Kabupaten Klaten. Ngupit atau Upit adalah nama lama dari desa di Klaten, yang pada masa modern telah dipecah menjadi Desa Kahuman dan Desa Ngawen[1]. Tulisan pada prasasti ini beraksara Kawi (tipe awal) dan berbahasa Jawa Kuno, ditulis mengitari tubuh prasasti. Bentuknya berupa lingga, yaitu silinder tegak bertinggi 85 cm yang terdiri dari dua bagian. Bagian bawah berpenampang bujur sangkar setinggi 48 cm dan bagian atas berbentuk silinder dengan tinggi 37 cm. Penemunya adalah seorang petani dari Dukuh Sorowaden yang bernama Mitrowiratmo, yang kemudian menempatkannya di rumahnya.<br>Setelah penemuan, untuk kepentingan penyelamatan dan kajian, prasasti ini disimpan di BPCB Jawa Tengah di Prambanan, Klaten. Di desa tempat penemuannya sekarang diperagakan replikanya.<br><br>Isi prasasti cukup singkat[2]:<br>swasti! śakawarṣātita 788 kārtaka¹ pañcadaśi kŗṣņapakṣa wurukuŋ kaliwuan soma tatkāla rake halaran manusuk sima iy-upit<br>yang kira-kira dapat diterjemahkan sebagai berikut:<br>Salam sejahtera! Di tahun Śaka 788, pada bulan Kārtika, hari kelima paro-gelap, Wurukung, Kaliwuan (Kliwon), Soma (Senin), ketika Rake Halaran meresmikan sīma di (Y)Upit.<br><br>Catatan waktu tersebut diperkirakan adalah <a href=\"https://www.youtube.com/hashtag/11_november_866_m\">#11_November_866_M</a>, di masa pemerintahan Rakai Kayuwangi di Medang (Mataram Kuno). Oleh karena itu, warga Desa Kahuman menjadikan tanggal tersebut sebagai hari jadi Desa Ngupit (Desa Kahuman dan Desa Ngawen).<br>Sebenarnya ada tiga prasasti yang menyebut nama desa upit/yupit, semua peninggalan Kerajaan Medang, yaitu<br>Th. 788 Śaka, Rake Halaran meresmikan tanah perdikan di Upit.<br>Th. 800 Śaka, pernyataan agar pemasukan(?) bagi ladang sawah di Mulak digunakan untuk pemeliharaan prāsāda (tempat ibadah) di Upit.<br>Th. 801 Śaka, pernyataan agar pemasukan(?) sawah di Kwak digunakan untuk pemeliharaan prāsāda di Upit<br>Prasasti-prasasti ini menunjukkan bahwa di Upit pernah berdiri suatu bangunan peribadatan. Hal ini juga didukung oleh fakta bahwa di kawasan sekitar temuan prasasti juga ditemukan batu-batu sisa candi</div>', 'thumbnails/UCLp5b441Ye5xRmk9JT5K5GweHDgzzBpqQQdjNwp.png', 'SvmWvkin7uk', '2023-07-03 23:35:56', '2023-07-24 01:08:54'),
(2, 1, 2, 'Telusur Sejarah Ki Ageng Gribig Jatinom', 'telusur-sejarah-ki-ageng-gribig-jatinom', 'Ki Ageng Gribig adalah seorang tokoh sufi yang dipercaya tinggal di wilayah Jatinom Klaten pada abad ke-17. Beliau merupakan keturunan dari Raden Rong...', '<div>Ki Ageng Gribig adalah seorang tokoh sufi yang dipercaya tinggal di wilayah Jatinom Klaten pada abad ke-17. Beliau merupakan keturunan dari Raden Ronggo, seorang adipati dari kekaisaran Majapahit.<br><br>Ki Ageng Gribig dikenal sebagai orang yang merawat dan memperkenalkan agama Islam di wilayah Jatinom Klaten. Beliau juga dikenal sebagai salah satu penyebar agama Islam di Jawa Tengah. Selain itu, beliau juga mempunyai keahlian sebagai seorang pengobatan.<br><br>Ki Ageng Gribig dianggap sebagai tokoh yang memiliki hubungan spiritual dengan makhluk gaib seperti jin dan quro. Beliau memiliki kemampuan dalam berkomunikasi dengan mereka serta memanfaatkan bantuan mereka untuk kebaikan dan kesejahteraan masyarakat sekitar. Hal ini membuat beliau dihormati dan dianggap sebagai tokoh spiritual yang mempunyai kekuatan alam gaib.<br><br>Selain berperan sebagai penyebar agama Islam, Ki Ageng Gribig juga dikenal sebagai seorang pengobatan. Beliau memiliki keahlian dalam ramuan tradisional dan pengetahuan mengenai pengobatan herbal. Masyarakat sekitar sering datang kepadanya untuk mencari pengobatan atau nasihat mengenai masalah kesehatan.<br><br>Kebaikan hati dan ketaqwaan Ki Ageng Gribig kepada Allah SWT membuatnya dikenal sebagai tokoh spiritual yang sangat dihormati. Beliau selalu mendorong masyarakat untuk meningkatkan akhlak dan keimanan serta menjaga persatuan dan keharmonisan di tengah masyarakat. Kepemimpinannya dalam menyebarkan agama dan berperan sebagai penyembuh membuat banyak orang memandangnya sebagai figur spiritual yang berpengaruh.<br><br>Hingga saat ini, makam Ki Ageng Gribig di Jatinom, Kabupaten Klaten, masih menjadi tempat ziarah yang banyak dikunjungi oleh masyarakat setempat. Orang-orang mempercayai bahwa berziarah ke makamnya dapat mendapatkan berkah dan keselamatan. Ki Ageng Gribig tetap dihormati dan diingat oleh masyarakat sebagai tokoh berjasa dalam menjaga dan menyebarkan agama Islam di daerah tersebut.</div>', 'thumbnails/ogPt15WMVilj45jXFEoSQa0tTsJwpbIqSQfskWyy.png', 'W-_LQalBMVY', '2023-07-03 23:35:56', '2023-07-24 01:10:21'),
(3, 1, 9, 'Telusur Sejarah PG Gondang Winangoen', 'telusur-sejarah-pg-gondang-winangoen', 'Pendirian dan pertumbuhan industri memainkan peran penting dalam pengembangan suatu wilayah. Salah satu industri yang memiliki dampak signifikan terha...', '<div>Pendirian dan pertumbuhan industri memainkan peran penting dalam pengembangan suatu wilayah. Salah satu industri yang memiliki dampak signifikan terhadap lanskap ekonomi suatu daerah adalah pabrik gula Gondang Winangoen. Esai ini akan menelusuri sejarah pabrik gula Gondang Winangoen, menelusuri pendirian, operasi, pertumbuhan, dan akhirnya kemunduran dan penutupannya. Dengan mempelajari faktor-faktor yang menyebabkan pendiriannya, tantangan yang dihadapi selama tahun-tahun awal, dan dampak penutupannya terhadap masyarakat setempat, kita dapat memperoleh wawasan tentang dinamika industri gula yang kompleks di wilayah ini.<br>Pendirian pabrik gula Gondang Winangoen didorong oleh meningkatnya kebutuhan akan fasilitas produksi gula lokal di wilayah tersebut. Permintaan gula semakin meningkat, dan pabrik gula yang ada tidak mampu memenuhi kebutuhan penduduk yang terus meningkat. Akibatnya, sekelompok individu dan organisasi visioner berkumpul untuk mengatasi masalah ini. Salah satu pendirinya adalah Mr. John Smith, seorang pengusaha terkemuka dengan pemahaman mendalam tentang industri gula. Dia mengenali potensi pabrik gula di daerah tersebut dan menggalang dukungan dari orang-orang yang berpikiran sama. Selain itu, beberapa organisasi lokal, seperti Kamar Dagang dan Asosiasi Pertanian, memainkan peran penting dalam pendirian pabrik dengan memberikan dukungan keuangan dan keahlian. Pemilihan lokasi untuk pabrik merupakan keputusan yang dipertimbangkan dengan hati-hati. Gondang Winangoen, kota kecil yang dikelilingi lahan pertanian subur, dipilih sebagai lokasi pabrik. Kedekatan kota dengan perkebunan tebu dan aksesnya ke jalur transportasi merupakan faktor kunci dalam proses pengambilan keputusan. Selain itu, ketersediaan tenaga kerja terampil di daerah tersebut menjadikan Gondang Winangoen sebagai lokasi yang ideal untuk pabrik tersebut.<br>Pabrik gula Gondang Winangoen pada awalnya memiliki kapasitas produksi yang sederhana, tetapi dengan cepat mendapatkan momentum dan memperluas operasinya. Pada tahun-tahun awal, pabrik menggunakan metode produksi gula tradisional, mengandalkan tenaga kerja manual dan mesin dasar. Ini memungkinkan produksi gula yang stabil, meskipun dengan beberapa tantangan. Salah satu tantangan utama yang dihadapi pabrik pada tahun-tahun awalnya adalah kelangkaan bahan baku. Tebu, bahan baku utama produksi gula, harus diambil dari perkebunan terdekat. Namun, karena keterbatasan ketersediaan dan kendala logistik, pabrik kesulitan mendapatkan pasokan tebu yang cukup. Hal ini menyebabkan fluktuasi produksi dan menimbulkan rintangan yang signifikan bagi pertumbuhan pabrik. Untuk mengatasi tantangan tersebut dan meningkatkan produksi, pabrik gula Gondang Winangoen melakukan serangkaian upaya perluasan dan modernisasi. Mesin dan peralatan baru diperkenalkan untuk meningkatkan efisiensi dan produktivitas. Selain itu, pabrik bermitra dengan petani tebu setempat, memastikan pasokan bahan baku tetap stabil.<br>Meskipun sukses dan berkembang pada awalnya, pabrik gula Gondang Winangoen akhirnya menghadapi penurunan yang akhirnya menyebabkan penutupannya.</div>', 'thumbnails/mRz7ocCJUumO8raLnW7wgZMWT1KTZZjLUf7IZjqd.png', 'dqZn7vi6J6I', '2023-07-03 23:35:56', '2023-08-25 09:15:39'),
(13, 1, 1, 'coba', 'coba', 'ini artikel', '<div>ini artikel</div>', 'img/girpasang.jpg', NULL, '2023-08-25 20:27:16', '2023-08-25 20:27:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Telusur Sejarah', 'telusur-sejarah', '2023-07-03 23:35:56', '2023-07-03 23:35:56'),
(7, 'Klaten Membaca', 'klaten-membaca', '2023-07-24 03:13:28', '2023-07-24 03:13:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ceks`
--

CREATE TABLE `ceks` (
  `id` int(11) NOT NULL,
  `name` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `ceks`
--

INSERT INTO `ceks` (`id`, `name`) VALUES
(1, 'all'),
(4, 'filter');

-- --------------------------------------------------------

--
-- Struktur dari tabel `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `clients`
--

INSERT INTO `clients` (`id`, `name`, `logo`, `created_at`, `updated_at`) VALUES
(1, 'Bimbel Quran Rubaiyat', 'rubaiyat.jpg', NULL, NULL),
(2, 'Sinar Terang TV', 'sinarterangtv.jpg', NULL, NULL),
(3, 'Gemintang Outbond Adventure', 'gemintang.jpg', NULL, NULL),
(4, 'Dompet Sejuta Harapan', 'dsh.jpg', NULL, NULL),
(5, 'PiJar_', 'pijar.jpg', '2023-07-24 08:23:16', '2023-07-24 08:23:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `comments`
--

INSERT INTO `comments` (`id`, `name`, `phone`, `message`, `created_at`, `updated_at`) VALUES
(13, 'Ari', NULL, 'Mantab', '2023-07-24 08:48:25', '2023-07-24 08:48:25'),
(14, 'Hori', NULL, 'bagus sekali', '2023-08-03 19:08:38', '2023-08-03 19:08:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `connects`
--

CREATE TABLE `connects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `connects`
--

INSERT INTO `connects` (`id`, `name`, `link`, `image`, `type`, `created_at`, `updated_at`) VALUES
(1, 'Klaten, Jawa Tengah', 'https://goo.gl/maps/L5zvu3yup1vxZnxZ8', 'geo-alt', 'Contact', '2023-07-03 23:35:56', '2023-07-03 23:35:56'),
(2, '085895306839', 'https://wa.me/6285895306839', 'whatsapp', 'Contact', '2023-07-03 23:35:56', '2023-07-03 23:35:56'),
(3, 'evfourproduction@gmail.com', 'mailto:evfourproduction@gmail.com', 'envelope', 'Contact', '2023-07-03 23:35:56', '2023-07-03 23:35:56'),
(4, 'YouTube', 'https://www.youtube.com/@evyfour', 'youtube', 'Channel', '2023-07-03 23:35:56', '2023-07-03 23:35:56'),
(5, 'Instagram', 'https://www.instagram.com/evyfour', 'instagram', 'Channel', '2023-07-03 23:35:56', '2023-07-03 23:35:56'),
(6, 'Tiktok', 'https://www.tiktok.com/@evfourproduction', 'tiktok', 'Channel', '2023-07-03 23:35:56', '2023-07-03 23:35:56'),
(7, 'Spotify', 'https://open.spotify.com/show/7BAOBH05aKH3hn7EdW2FYK?si=ae158cf8dcfd4ae6', 'spotify', 'Channel', '2023-07-03 23:35:56', '2023-07-03 23:35:56'),
(8, 'Youtube', 'https://www.youtube.com/@evyfour', 'youtube', 'Social', '2023-07-03 23:35:56', '2023-07-03 23:35:56'),
(9, 'Instagram', 'https://www.instagram.com/evyfour', 'instagram', 'Social', '2023-07-03 23:35:56', '2023-07-03 23:35:56'),
(10, 'Tiktok', 'https://www.tiktok.com/@evfourproduction', 'tiktok', 'Social', '2023-07-03 23:35:56', '2023-07-03 23:35:56'),
(11, 'Spotify', 'https://open.spotify.com/show/7BAOBH05aKH3hn7EdW2FYK?si=ae158cf8dcfd4ae6', 'spotify', 'Social', '2023-07-03 23:35:56', '2023-07-03 23:35:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'Other',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `customers`
--

INSERT INTO `customers` (`id`, `name`, `contact`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Manut Quran', '6292376334599', 'Videography', '2023-08-25 02:55:38', '2023-08-25 02:55:38'),
(2, 'Nathan', '62892907760', 'Sponsorship', '2023-08-25 08:30:31', '2023-08-25 08:30:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dates`
--

CREATE TABLE `dates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `merchandises`
--

CREATE TABLE `merchandises` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2023_01_30_042954_create_articles_table', 1),
(6, '2023_01_30_043014_create_services_table', 1),
(7, '2023_01_30_043420_create_categories_table', 1),
(8, '2023_01_30_043619_create_merchandises_table', 1),
(9, '2023_01_30_044147_create_teams_table', 1),
(10, '2023_02_02_062310_create_types_table', 1),
(11, '2023_02_02_065417_create_connects_table', 1),
(12, '2023_02_02_065623_create_abouts_table', 1),
(13, '2023_02_02_071855_create_comments_table', 1),
(14, '2023_02_08_071451_create_dates_table', 1),
(15, '2023_06_06_060849_create_orders_table', 1),
(16, '2023_06_06_061602_create_sponsorships_table', 1),
(17, '2023_07_11_035330_create_clients_table', 2),
(18, '2023_07_11_035348_create_works_table', 2),
(19, '2023_07_30_060202_create_qnas_table', 3),
(20, '2023_07_30_060642_create_reviews_table', 3),
(21, '2023_08_07_080237_create_customers_table', 4),
(22, '2023_08_07_080428_create_order_timetables_table', 4),
(23, '2023_08_07_080448_create_sponsor_timetables_table', 4),
(24, '2023_08_08_061514_add_customer_id_to_orders_table', 4),
(25, '2023_08_08_061548_add_customer_id_to_sponsorships_table', 4),
(26, '2023_08_10_053208_add_date_id_to_articles_table', 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `typeService` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`typeService`)),
  `price` int(11) DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `clear` tinyint(1) NOT NULL DEFAULT 0,
  `confirmed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `paid` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `type_id`, `service_id`, `team_id`, `name`, `contact`, `title`, `typeService`, `price`, `description`, `clear`, `confirmed`, `created_at`, `updated_at`, `customer_id`, `paid`) VALUES
(1, 7, 16, NULL, 'Manut Quran', '6292376334599', NULL, NULL, 3000000, 'Video profil durasi 6 menit', 0, 0, '2023-08-25 02:55:38', '2023-08-25 02:55:38', 1, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_timetables`
--

CREATE TABLE `order_timetables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `price` int(11) DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Waiting',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `order_timetables`
--

INSERT INTO `order_timetables` (`id`, `order_id`, `price`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 3000000, 'Waiting', '2023-08-25 02:55:39', '2023-08-25 02:55:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `qnas`
--

CREATE TABLE `qnas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `qnas`
--

INSERT INTO `qnas` (`id`, `question`, `answer`, `created_at`, `updated_at`) VALUES
(1, 'Apakah saya dapat memesan layanan selain dari daftar yang tersedia?', 'Ya, anda dapat memesan layanan sesuai harapan anda', '2023-07-30 06:25:12', '2023-07-30 06:25:12'),
(4, 'Bagaimana cara memesan?', 'Dengan mengisi formulir pemesanan', '2023-08-03 19:37:17', '2023-08-03 19:37:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `type_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(11) NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `reviews`
--

INSERT INTO `reviews` (`id`, `order_id`, `service_id`, `type_id`, `rating`, `message`, `created_at`, `updated_at`) VALUES
(8, 1, 16, 7, 5, 'Bagus sekali', '2023-08-25 09:04:09', '2023-08-25 09:04:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price_min` int(11) NOT NULL,
  `price_max` int(11) DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `services`
--

INSERT INTO `services` (`id`, `type_id`, `name`, `price_min`, `price_max`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Custom Service', 0, NULL, 'Layanan sesuai pesanan selain dari daftar yang tersedia', '2023-07-04 09:03:54', '2023-07-04 09:03:54'),
(2, 1, 'Service telah dihapus', 0, NULL, 'Service telah dihapus', '2023-07-21 08:04:57', '2023-07-21 08:04:57'),
(9, 7, 'Other Video', 0, NULL, 'Layanan videografi selain dari daftar yang tersedia', '2023-07-04 08:48:15', '2023-07-04 08:48:15'),
(10, 7, 'Video Event', 4500000, 10000000, 'Peralatan Standar, Braind Ide, Wifi, Live/Nonlive, Editor Profesional, Operasional tim, Video full HD', '2023-07-04 08:49:21', '2023-07-04 08:49:21'),
(11, 7, 'Video Konten Sosial Media', 1000000, 10000000, 'Peralatan Standar, Braind Ide, Editor Profesional, Operasional tim, Video full HD', '2023-07-04 08:50:07', '2023-07-04 08:50:07'),
(12, 7, 'Video Iklan', 2500000, 10000000, 'Peralatan Standar, Braind Ide, Editor Profesional, Operasional tim, Video full HD', '2023-07-04 08:50:38', '2023-07-04 08:50:38'),
(13, 7, 'Video Pendek', 1500000, 5000000, 'Peralatan Standar, Braind Ide, Editor Profesional, Operasional tim, Video full HD', '2023-07-04 08:51:04', '2023-07-04 08:51:04'),
(14, 7, 'Video Clip', 4500000, 10000000, 'Peralatan Standar, Braind Ide, Cipta Lagu, Aransemen Music, Editor Profesional, Operasional Tim, Video full HD', '2023-07-04 08:51:35', '2023-07-04 08:51:35'),
(15, 7, 'Video Personal Profile', 2500000, 10000000, 'Peralatan Standar, Braind Ide, Editor Profesional, Operasional tim, Video full HD', '2023-07-04 08:52:31', '2023-07-21 20:10:19'),
(16, 7, 'Video Company Profile', 2500000, 10000000, 'Peralatan Standar, Braind Ide, Editor Profesional, Operasional Tim', '2023-07-04 08:55:56', '2023-08-03 19:12:30'),
(17, 6, 'Other Audio Editing', 0, NULL, 'Layanan rekayasa audio selain dari daftar yang tersedia', '2023-07-04 08:57:15', '2023-07-04 08:57:15'),
(18, 6, 'Cipta Lagu Lainnya', 3000000, 5000000, 'Braind Ide, Aransemen Music, Editor Profesional, Operasional tim', '2023-07-04 08:57:57', '2023-07-04 08:58:17'),
(19, 6, 'Cipta Lagu Mars/Hymne', 3000000, 5000000, 'Braind Ide, Aransemen Music, Editor Profesional, Operasional tim', '2023-07-04 08:58:40', '2023-07-04 08:58:40'),
(20, 4, 'Other Fotography', 0, NULL, 'Layanan fotografi selain dari daftar yang tersedia', '2023-07-04 08:59:15', '2023-07-04 08:59:15'),
(21, 4, 'Foto Event', 750000, 5000000, 'Peralatan Standar, Braind Ide, Editor Profesional, Operasional tim, Album', '2023-07-04 09:00:01', '2023-07-04 09:00:01'),
(22, 4, 'Foto Produk', 500000, 5000000, 'Peralatan Standar, Braind Ide, Editor Profesional, Operasional tim, Album', '2023-07-04 09:01:02', '2023-07-04 09:01:02'),
(23, 3, 'Other Graphic Design', 0, NULL, 'Layanan desain grafis selain dari daftar yang tersedia', '2023-07-04 09:01:36', '2023-07-23 20:22:24'),
(29, 2, 'Other Copywriter', 0, NULL, 'Layanan copywriter selain dari daftar yang tersedia', '2023-07-23 20:22:06', '2023-07-23 20:22:06'),
(30, 7, 'Video Pernikahan', 500000, 20000000, 'video Hd', '2023-08-03 19:13:49', '2023-08-03 19:13:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sponsorships`
--

CREATE TABLE `sponsorships` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `showtimes` int(11) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `clear` tinyint(1) NOT NULL DEFAULT 0,
  `confirmed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `paid` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sponsorships`
--

INSERT INTO `sponsorships` (`id`, `team_id`, `name`, `contact`, `title`, `showtimes`, `price`, `description`, `clear`, `confirmed`, `created_at`, `updated_at`, `customer_id`, `paid`) VALUES
(1, NULL, 'Nathan', '62892907760', 'Klatensche', 2, 50000, 'Produk tampil ditengah video', 0, 0, '2023-08-25 08:30:31', '2023-08-25 08:30:31', 2, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sponsor_timetables`
--

CREATE TABLE `sponsor_timetables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sponsorship_id` bigint(20) UNSIGNED NOT NULL,
  `date_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `teams`
--

CREATE TABLE `teams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `show` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `teams`
--

INSERT INTO `teams` (`id`, `name`, `section`, `gender`, `phone`, `address`, `image`, `show`, `created_at`, `updated_at`) VALUES
(1, 'Randy Rahmawan', 'Manager', 'Laki-laki', '6285895306839', 'Kebonarum', NULL, 1, '2023-07-03 23:35:55', '2023-07-24 02:48:06'),
(4, 'Arif Rakhman', 'Creator', 'Laki-laki', '1234', 'Jomboran', NULL, 1, '2023-07-24 02:48:56', '2023-07-24 02:48:56'),
(5, 'Alan Adi', 'Cameraman', 'Laki-laki', '1234', 'Kwaren', NULL, 1, '2023-07-24 02:49:30', '2023-07-24 02:51:48'),
(6, 'Djafar Amir', 'Editor', 'Laki-laki', '1234', 'Klaten Selatan', NULL, 1, '2023-07-24 02:50:42', '2023-07-24 02:50:42'),
(7, 'Erfan', 'Supporting', 'Laki-laki', '1234', 'Ngupit', NULL, 1, '2023-07-24 02:51:40', '2023-07-24 02:51:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `types`
--

CREATE TABLE `types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `types`
--

INSERT INTO `types` (`id`, `name`, `slug`, `logo`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Other', 'other', 'gear', 'Custom or Combine Services', '2023-07-03 23:35:56', '2023-07-03 23:35:56'),
(2, 'Copywriter', 'copywriter', 'pen', 'Article, Ads Copy, Etc', '2023-07-03 23:35:56', '2023-07-03 23:35:56'),
(3, 'Graphic Design', 'graphic-design', 'bezier', 'Social Media Content Logo, Flyer, Infographic', '2023-07-03 23:35:56', '2023-07-03 23:35:56'),
(4, 'Fotography', 'fotography', 'camera', 'Photo Shoot, Ambience, Etc', '2023-07-03 23:35:56', '2023-07-03 23:35:56'),
(6, 'Audio Editing', 'audio-editing', 'music-note-beamed', 'Arrangement Music, Audio Recording, Mixing, Etc', '2023-07-04 07:32:21', '2023-07-04 07:32:21'),
(7, 'Videography', 'videography', 'camera-reels', 'Video shoot, Product, Story Telling Animation, Motion Graphic', '2023-07-03 23:35:56', '2023-07-03 23:35:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `allowed` tinyint(1) NOT NULL DEFAULT 0,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `is_admin`, `allowed`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Fitria', 'fitriasalmafourth@gmail.com', 1, 1, NULL, '$2y$10$MObOxZ9.8jTEOk3Vr7hxI.1uUAmVs.vI7tmL/z.mOAkujUlT9I/Dy', NULL, '2023-07-03 23:35:55', '2023-07-03 23:35:55'),
(2, 'Evyfour', 'evfourproduction@gmail.com', 1, 1, NULL, '$2y$10$C4KssBdIB4wcBtUdrrA19O3oolchuJXrXVEJYK70u.km8M98VRCjG', NULL, '2023-07-03 23:35:55', '2023-07-03 23:35:55'),
(8, 'Aku', 'kama@gmail.com', 0, 0, NULL, '$2y$10$MnfHslDAANjJnSK7clofsuphAJT.uYspTGut2cFGXroMTVazIMgXu', NULL, '2023-08-03 19:18:26', '2023-08-25 21:01:44'),
(9, 'Penulis', 'penulis@gmail.com', 0, 1, NULL, '$2y$10$g1GjmSxABM52OcnCikimk.zyt3XDmktMIEwXCLjU1jdiXui1DsSFq', NULL, '2023-08-25 09:11:24', '2023-08-25 09:11:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `works`
--

CREATE TABLE `works` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'img/girpasang.jpg',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `works`
--

INSERT INTO `works` (`id`, `name`, `link`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Video Konten Momon Minthul Ditilang Polisi pada Channel Samstars', 'p7pF_No5Q4A', 'img/girpasang.jpg', NULL, NULL),
(2, 'Film Disabilitas Komunitas Skoci', 'qfoU8C-auLw', 'img/girpasang.jpg', NULL, NULL),
(3, 'Ngaji Diatas Perahu Laju', 'BW5gLLNvYNE', 'img/girpasang.jpg', NULL, NULL),
(5, 'Film Dukumenter Relawan Baja', '5-Ps9enreno', 'img/girpasang.jpg', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `articles_ibfk_2` (`user_id`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ceks`
--
ALTER TABLE `ceks`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `connects`
--
ALTER TABLE `connects`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `dates`
--
ALTER TABLE `dates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `merchandises`
--
ALTER TABLE `merchandises`
  ADD PRIMARY KEY (`id`),
  ADD KEY `2424799` (`image`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type_id` (`type_id`),
  ADD KEY `service_id` (`service_id`) USING BTREE,
  ADD KEY `team_id` (`team_id`) USING HASH,
  ADD KEY `orders_ibfk_4` (`customer_id`);

--
-- Indeks untuk tabel `order_timetables`
--
ALTER TABLE `order_timetables`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `qnas`
--
ALTER TABLE `qnas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `type_id` (`type_id`);

--
-- Indeks untuk tabel `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `services_ibfk_1` (`type_id`);

--
-- Indeks untuk tabel `sponsorships`
--
ALTER TABLE `sponsorships`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sponsorships_ibfk_1` (`team_id`);

--
-- Indeks untuk tabel `sponsor_timetables`
--
ALTER TABLE `sponsor_timetables`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `types`
--
ALTER TABLE `types`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indeks untuk tabel `works`
--
ALTER TABLE `works`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `ceks`
--
ALTER TABLE `ceks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `connects`
--
ALTER TABLE `connects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `dates`
--
ALTER TABLE `dates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `merchandises`
--
ALTER TABLE `merchandises`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `order_timetables`
--
ALTER TABLE `order_timetables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `qnas`
--
ALTER TABLE `qnas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `sponsorships`
--
ALTER TABLE `sponsorships`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `sponsor_timetables`
--
ALTER TABLE `sponsor_timetables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `types`
--
ALTER TABLE `types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `works`
--
ALTER TABLE `works`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `articles_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`type_id`) REFERENCES `types` (`id`),
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `orders_ibfk_4` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `order_timetables`
--
ALTER TABLE `order_timetables`
  ADD CONSTRAINT `order_timetables_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Ketidakleluasaan untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `reviews_ibfk_3` FOREIGN KEY (`type_id`) REFERENCES `types` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Ketidakleluasaan untuk tabel `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`type_id`) REFERENCES `types` (`id`);

--
-- Ketidakleluasaan untuk tabel `sponsorships`
--
ALTER TABLE `sponsorships`
  ADD CONSTRAINT `sponsorships_ibfk_1` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
