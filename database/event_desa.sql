-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 26 Jul 2025 pada 08.53
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `event_desa`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `events`
--

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(255) NOT NULL,
  `maps_embed` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `regulation_image` varchar(255) DEFAULT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `max_participants` int(11) DEFAULT NULL,
  `current_participants` int(11) NOT NULL DEFAULT 0,
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_email_required` tinyint(1) NOT NULL DEFAULT 0,
  `contact_phone` varchar(255) DEFAULT NULL,
  `category` varchar(255) NOT NULL,
  `is_video_contest` tinyint(1) NOT NULL DEFAULT 0,
  `max_videos_per_participant` int(11) DEFAULT NULL,
  `video_upload_start` datetime DEFAULT NULL,
  `video_upload_end` datetime DEFAULT NULL,
  `voting_start` datetime DEFAULT NULL,
  `voting_end` datetime DEFAULT NULL,
  `video_contest_rules` text DEFAULT NULL,
  `video_categories` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`video_categories`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `tiktok` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Updated: voting_start and voting_end deprecated - voting active immediately after approval';

--
-- Dumping data untuk tabel `events`
--

INSERT INTO `events` (`id`, `title`, `slug`, `description`, `location`, `maps_embed`, `image`, `regulation_image`, `start_date`, `end_date`, `max_participants`, `current_participants`, `contact_email`, `contact_email_required`, `contact_phone`, `category`, `is_video_contest`, `max_videos_per_participant`, `video_upload_start`, `video_upload_end`, `voting_start`, `voting_end`, `video_contest_rules`, `video_categories`, `is_active`, `created_at`, `updated_at`, `website`, `facebook`, `instagram`, `twitter`, `tiktok`) VALUES
(8, 'Pengajian Umum & Sholawat', 'pengajian-umum-sholawat-6878b04f1fb8e', 'Dalam rangka memperingati Haul ke-7 Almarhum Bapak Drs. H. Ahmad Turmudzi, Pendiri Jepara Ourland Park, kami mengundang seluruh Muhsinnizer dan Sobat JOP’ers untuk hadir bersama dalam acara:\r\n\r\n✨ Pengajian Umum & Sholawat ✨\r\nBersama:\r\n📿 Habib Muhsin bin Abdul Qodir Al’Aydrus\r\n📿 KH. Ahmad Supandi (Semarang)\r\n\r\n📅 Kamis, 19 Juni 2025 (Malam Jumat)\r\n🕖 Pukul 19.15 WIB - selesai\r\n📍 Halaman Parkir Jepara Ourland Park\r\n\r\nMari hadir bersama seluruh keluarga dan kerabat untuk bersholawat bersama di Jepara Ourland Park. 🙏\r\n\r\n#Muhsinnizer #KHAhmadSupandi #habibmuhsinalaydrus #jeparaourlandpark', 'Jepara Ourland Park', '<iframe src=\"https://maps.google.com/maps?q=Jepara+Ourland+Park&output=embed\" width=\"100%\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'events/jbIgWqNFX4Jhb0sZNiEcw5JJGamYPS1EHJW3YWGB.jpg', NULL, '2025-06-19 19:00:00', '2025-06-19 23:00:00', 0, 0, NULL, 0, NULL, 'festival', 0, 1, NULL, NULL, NULL, NULL, NULL, '\"[]\"', 1, '2025-07-17 01:11:59', '2025-07-17 01:13:42', NULL, NULL, NULL, NULL, NULL),
(9, 'Sedekah Bumi Desa Mororejo', 'sedekah-bumi-desa-mororejo-6878b2415b829', 'Petinggi / Kades Desa Mororejo, Kecamatan Mlonggo, Kabupaten Jepara dan Pemdes Desa serta Lembaga Desa Mororejo, tahun 2022 ini melaksanakan rangkaian acara Sedekah Bumi. Termasuk, dengan menggelar Karnaval atau Arak-arakanArak-arakan, setelah sebelumnya pada Kamis (21/7/2022) Malam Jum\'at Wage, melaksanakan kegiatan Tradisi Barikan, sebuah tradisi Jawa yaitu Ritual Tolak Balak di Dukuh Krajan.', 'Balai Desa Mororejo Kab.Jepara', '<iframe src=\"https://maps.google.com/maps?q=Balai+Desa+Mororejo+Kab.Jepara&output=embed\" width=\"100%\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'events/9aItd5xapKvFLvmRVJUhSgpCQLLFCxrkV0vrMi3j.jpg', NULL, '2022-07-10 08:00:00', '2022-07-23 17:00:00', 0, 0, NULL, 0, NULL, 'festival', 0, 1, NULL, NULL, NULL, NULL, NULL, '\"[]\"', 1, '2025-07-17 01:20:17', '2025-07-17 01:21:50', NULL, NULL, NULL, NULL, NULL),
(10, 'Bansos dan Explore', 'bansos-dan-explore-6878b42f4818c', 'Komunitas Jimny Jangkrik Jepara kembali menggelar event yang bertajuk Bansos dan Explore Wisata Jepara 2023 yang akan digelar pada 17 - 18 Juni 2023. Kegiatan akan dimulai dihalaman Jepara Ourland Park dan Finish di Air Terjun Songgolangit Kembang.\r\n\r\nBansos & Explore Wisata Jepara 2023 akan menempuh rute sepanjang Jepara Ourland Park - Mororejo - Mambak - Wonorejo - Suwawal - Slagi - Sinanggul - Sekuro - Srobyong - Jerukwangi - Kedungleper - Dermolo dan finish di Desa Bucu. Selain itu peserta juga akan dimanjakan dengan beberapa spot tempat wisata yang berada di jalur rally wisata.', 'Jepara Ourland Park', '<iframe src=\"https://maps.google.com/maps?q=Jepara+Ourland+Park&output=embed\" width=\"100%\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'events/9rsDpjHwlh5HysNaz7v0sfRPeLqMrmYhkbtrDxQ2.jpg', NULL, '2025-06-17 08:00:00', '2025-06-18 17:00:00', 0, 0, NULL, 0, NULL, 'festival', 0, 1, NULL, NULL, NULL, NULL, NULL, '\"[]\"', 1, '2025-07-17 01:28:31', '2025-07-17 01:28:43', NULL, NULL, NULL, NULL, NULL),
(16, 'Lomba 17 Agustus Desa Mororejo', 'lomba-17-agustus-desa-mororejo-687f43fbc9b7f', 'MERIAHKAN HARI KEMERDEKAAN RI KE-80!\r\n\r\nDalam rangka menyemarakkan Hari Ulang Tahun Kemerdekaan Republik Indonesia yang ke-80, kami mengundang Bapak/Ibu dan teman-teman sekalian untuk hadir dan berpartisipasi dalam rangkaian Lomba 17 Agustus yang seru dan penuh kebersamaan!\r\n\r\nCatat tanggalnya!\r\n🗓️ Tanggal: 17 Agustus 2025\r\n⏰ Waktu: 19.00 WIB - Selesai\r\n📍 Lokasi: Halaman Rumah Bang Topan\r\n\r\nAyo uji ketangkasan dan kekompakanmu dalam berbagai lomba tradisional yang pastinya seru!\r\n✨ Rangkaian Lomba:\r\n\r\nBalap Karung: Adu cepat sampai ke garis finis!\r\n\r\nTarik Tambang: Tunjukkan kekuatan tim-mu!\r\n\r\nPanjat Pinang: Raih hadiah menarik di puncak!\r\n\r\nLomba Kelereng: Jaga keseimbanganmu!\r\n\r\nLomba Makan Kerupuk: Siapa paling cepat habis?\r\n\r\nLomba Balap Bakiak: Kompak adalah kunci!\r\n\r\n🎉 HADIAH & DOORPRIZE MENARIK telah disiapkan bagi para pemenang dan peserta yang beruntung!\r\n\r\nSegera daftarkan dirimu atau tim-mu sebelum kehabisan kuota!\r\n📞 Pendaftaran Hubungi:\r\n\r\nLilik: +62 813-2762-4010\r\n\r\nFina: +62 838-6698-7439\r\n\r\nPendaftaran akan ditutup pada tanggal 16 Agustus 2025.\r\n\r\nAyo, ikut serta, menangkan hadiahnya, dan rayakan semangat kemerdekaan bersama-sama!', 'Balai Desa Mororejo, Kab.Jepara', '<iframe src=\"https://maps.google.com/maps?q=Balai+Desa+Mororejo%2C+Kab.Jepara&output=embed\" width=\"100%\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'events/N4lf5cKDXNcA92LVxkDPgMX42TuPYjLTqZsGPBwm.png', NULL, '2025-08-17 08:00:00', '2025-08-17 18:00:00', 0, 1, NULL, 0, '081327624010', 'competition', 1, 1, '2025-07-23 12:00:00', '2025-08-20 12:00:00', NULL, NULL, NULL, '\"[]\"', 1, '2025-07-22 00:55:39', '2025-07-23 19:45:00', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `event_images`
--

CREATE TABLE `event_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `type` enum('poster','regulation') NOT NULL DEFAULT 'poster',
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `form_fields`
--

CREATE TABLE `form_fields` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_template_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `options` text DEFAULT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT 0,
  `placeholder` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_system_field` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `form_fields`
--

INSERT INTO `form_fields` (`id`, `form_template_id`, `name`, `label`, `type`, `options`, `is_required`, `placeholder`, `description`, `order`, `is_system_field`, `created_at`, `updated_at`) VALUES
(41, 17, 'participant_name', 'Nama Lengkap Peserta', 'text', NULL, 1, 'Masukkan nama lengkap Anda', 'Nama lengkap peserta (wajib untuk notifikasi)', 1, 1, '2025-07-22 00:59:36', '2025-07-22 00:59:36'),
(42, 17, 'participant_email', 'Email Peserta', 'email', NULL, 0, 'contoh@email.com', 'Email peserta', 3, 1, '2025-07-22 00:59:36', '2025-07-25 23:52:40'),
(43, 17, 'participant_phone', 'No. WhatsApp Peserta', 'tel', NULL, 0, '081234567890', 'Nomor WhatsApp aktif peserta', 4, 1, '2025-07-22 00:59:36', '2025-07-25 23:52:40'),
(44, 17, 'lomba', 'Lomba', 'radio', '[\"Balap Karung\",\"Panjat Pinang\",\"Lomba Makan Kerupuk\",\"Tarik Tambang\",\"Lomba Kelereng\",\"Lomba Balap Bakiak\"]', 1, 'Pilih lomba', NULL, 2, 0, '2025-07-22 01:01:45', '2025-07-25 23:52:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `form_responses`
--

CREATE TABLE `form_responses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_template_id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `registration_number` varchar(255) NOT NULL,
  `response_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`response_data`)),
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `video_quota` int(11) NOT NULL DEFAULT 0,
  `video_quota_used` int(11) NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `checked_in_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `form_templates`
--

CREATE TABLE `form_templates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `is_video_contest` tinyint(1) NOT NULL DEFAULT 0,
  `max_videos_per_submission` int(11) NOT NULL DEFAULT 1,
  `allowed_video_categories` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`allowed_video_categories`)),
  `video_submission_rules` text DEFAULT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_paid` tinyint(1) NOT NULL DEFAULT 0,
  `payment_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `form_templates`
--

INSERT INTO `form_templates` (`id`, `name`, `type`, `is_video_contest`, `max_videos_per_submission`, `allowed_video_categories`, `video_submission_rules`, `event_id`, `is_active`, `is_paid`, `payment_amount`, `description`, `created_at`, `updated_at`) VALUES
(17, 'Pendaftaran Lomba 17 Agustus', 'registration', 0, 1, NULL, NULL, 16, 1, 0, 0.00, 'Daftarkan dirimu segera', '2025-07-22 00:59:36', '2025-07-22 00:59:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `form_template_1_responses`
--

CREATE TABLE `form_template_1_responses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_response_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `participant_name` varchar(255) DEFAULT NULL,
  `participant_email` varchar(255) DEFAULT NULL,
  `participant_phone` varchar(255) DEFAULT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `form_template_6_responses`
--

CREATE TABLE `form_template_6_responses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_response_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `participant_name` varchar(255) DEFAULT NULL,
  `participant_email` varchar(255) DEFAULT NULL,
  `participant_phone` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `form_template_11_responses`
--

CREATE TABLE `form_template_11_responses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_response_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `participant_name` varchar(255) DEFAULT NULL,
  `participant_email` varchar(255) DEFAULT NULL,
  `participant_phone` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `form_template_12_responses`
--

CREATE TABLE `form_template_12_responses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_response_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `participant_name` varchar(255) DEFAULT NULL,
  `participant_email` varchar(255) DEFAULT NULL,
  `participant_phone` varchar(255) DEFAULT NULL,
  `Email_pengguna` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `form_template_13_responses`
--

CREATE TABLE `form_template_13_responses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_response_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `participant_name` varchar(255) DEFAULT NULL,
  `participant_email` varchar(255) DEFAULT NULL,
  `participant_phone` varchar(255) DEFAULT NULL,
  `AsalSekolah` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `form_template_17_responses`
--

CREATE TABLE `form_template_17_responses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_response_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `participant_name` varchar(255) DEFAULT NULL,
  `participant_email` varchar(255) DEFAULT NULL,
  `participant_phone` varchar(255) DEFAULT NULL,
  `lomba` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jobs`
--

INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(1, 'youtube-sync', '{\"uuid\":\"f6b60f44-07d3-4895-a3b0-3f20d626b7f1\",\"displayName\":\"Closure (VideoContestController.php:166)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069e0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"R1gHfLKTZcslRNvsKw23qtKJ1zGLl+v9R6pF6eYQXC4=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752324612,\"delay\":null}', 0, NULL, 1752324612, 1752324612),
(2, 'youtube-sync', '{\"uuid\":\"c57d37cd-42ac-4c18-9530-fe43262689b2\",\"displayName\":\"Closure (VideoContestController.php:166)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a00000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"TnS6rqhf6yieZ9qqj\\/wdnFUEAcKgbABLXCz7e0o0NwY=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752324662,\"delay\":null}', 0, NULL, 1752324662, 1752324662),
(3, 'youtube-sync', '{\"uuid\":\"7e64aad6-f720-4ad1-ae9b-9a7b472f49a5\",\"displayName\":\"Closure (VideoContestController.php:166)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069b0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"HbqrIoV0k5uje8ysYCZ3sqlrai9DlvWSPBqfibf+osM=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752324662,\"delay\":null}', 0, NULL, 1752324662, 1752324662),
(4, 'youtube-sync', '{\"uuid\":\"786816e9-354a-4916-8882-8c342b580f48\",\"displayName\":\"Closure (VideoContestController.php:166)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069d0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"rHy0XsClw\\/wUb70UZ+WDrtbRc5XFcrOzWuxqxjkT5tU=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752324662,\"delay\":null}', 0, NULL, 1752324662, 1752324662),
(5, 'youtube-sync', '{\"uuid\":\"10a7ba52-0370-447e-8b8b-3196cb91e7ac\",\"displayName\":\"Closure (VideoContestController.php:166)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a00000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"TnS6rqhf6yieZ9qqj\\/wdnFUEAcKgbABLXCz7e0o0NwY=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752324693,\"delay\":null}', 0, NULL, 1752324693, 1752324693),
(6, 'youtube-sync', '{\"uuid\":\"46318ae9-266a-4a87-80b7-7733520d50b7\",\"displayName\":\"Closure (VideoContestController.php:166)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a00000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"lWgOFe\\/RbcGy+Nfu+MfNRI1n9xiGodIYDtNBv3I6mis=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752325964,\"delay\":null}', 0, NULL, 1752325964, 1752325964),
(7, 'youtube-sync', '{\"uuid\":\"55f43956-dfaf-4da9-8ca9-4471d2f9de91\",\"displayName\":\"Closure (VideoContestController.php:166)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069b0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"TkrsRvDnZufE+o82cbjUNdltrUczi\\/EIwZ4IcMjFDCM=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752325965,\"delay\":null}', 0, NULL, 1752325965, 1752325965),
(8, 'youtube-sync', '{\"uuid\":\"7718df77-f4e3-4f98-a6a2-a0cf6112221b\",\"displayName\":\"Closure (VideoContestController.php:166)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069d0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"GYqdaOsK7P68PC\\/iblAURDtpSP96+zzAZD6S75+uQIo=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752325965,\"delay\":null}', 0, NULL, 1752325965, 1752325965),
(9, 'youtube-sync', '{\"uuid\":\"154a4303-7826-47fc-846c-9c91aa092a4d\",\"displayName\":\"Closure (VideoContestController.php:166)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a00000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"lWgOFe\\/RbcGy+Nfu+MfNRI1n9xiGodIYDtNBv3I6mis=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752326381,\"delay\":null}', 0, NULL, 1752326381, 1752326381),
(10, 'youtube-sync', '{\"uuid\":\"450345b9-aba3-41fb-b66f-538cfe3e9792\",\"displayName\":\"Closure (VideoContestController.php:166)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069b0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"TkrsRvDnZufE+o82cbjUNdltrUczi\\/EIwZ4IcMjFDCM=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752326381,\"delay\":null}', 0, NULL, 1752326381, 1752326381),
(11, 'youtube-sync', '{\"uuid\":\"492006e6-f0f9-4233-8ebe-7ae2306be94b\",\"displayName\":\"Closure (VideoContestController.php:166)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069d0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"GYqdaOsK7P68PC\\/iblAURDtpSP96+zzAZD6S75+uQIo=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752326381,\"delay\":null}', 0, NULL, 1752326381, 1752326381),
(12, 'youtube-sync', '{\"uuid\":\"bcaead05-98df-4573-9e58-6f2e4c26b805\",\"displayName\":\"Closure (VideoContestController.php:184)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a20000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"rtf3aAe\\/04xaKL9ku79zuWBgGiKYUMNGDWObuTO0k2I=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752327424,\"delay\":null}', 0, NULL, 1752327424, 1752327424),
(13, 'youtube-sync', '{\"uuid\":\"99f59153-2675-4aa6-b686-a421b20001a3\",\"displayName\":\"Closure (VideoContestController.php:184)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069d0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"rHy0XsClw\\/wUb70UZ+WDrtbRc5XFcrOzWuxqxjkT5tU=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752327424,\"delay\":null}', 0, NULL, 1752327424, 1752327424),
(14, 'youtube-sync', '{\"uuid\":\"52548744-57e9-4b48-a70c-d5c087ca08e2\",\"displayName\":\"Closure (VideoContestController.php:184)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069f0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"7AQ7wYPh4+yXzX8aCVJ59rFbQevyr0wHk2Vh1vH5VQU=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752327424,\"delay\":null}', 0, NULL, 1752327424, 1752327424),
(15, 'youtube-sync', '{\"uuid\":\"8edcc103-bdaa-4c31-a196-b4c505db564d\",\"displayName\":\"Closure (VideoContestController.php:184)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a00000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"lWgOFe\\/RbcGy+Nfu+MfNRI1n9xiGodIYDtNBv3I6mis=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752339354,\"delay\":null}', 0, NULL, 1752339354, 1752339354),
(16, 'youtube-sync', '{\"uuid\":\"1f343a96-2fb6-4d59-8058-d4b9b91dc3d8\",\"displayName\":\"Closure (VideoContestController.php:184)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069b0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"TkrsRvDnZufE+o82cbjUNdltrUczi\\/EIwZ4IcMjFDCM=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752339354,\"delay\":null}', 0, NULL, 1752339354, 1752339354),
(17, 'youtube-sync', '{\"uuid\":\"c2fae7ca-3cd1-4706-85e9-399e1fd07940\",\"displayName\":\"Closure (VideoContestController.php:184)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069d0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"GYqdaOsK7P68PC\\/iblAURDtpSP96+zzAZD6S75+uQIo=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752339354,\"delay\":null}', 0, NULL, 1752339354, 1752339354),
(18, 'youtube-sync', '{\"uuid\":\"ffe5375c-3c4f-40cf-aa13-49c867d7ef03\",\"displayName\":\"Closure (VideoContestController.php:184)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a00000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"lWgOFe\\/RbcGy+Nfu+MfNRI1n9xiGodIYDtNBv3I6mis=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752340008,\"delay\":null}', 0, NULL, 1752340008, 1752340008),
(19, 'youtube-sync', '{\"uuid\":\"4c9cbaf4-45b6-4136-aab1-70c0e1a3b363\",\"displayName\":\"Closure (VideoContestController.php:184)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069b0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"TkrsRvDnZufE+o82cbjUNdltrUczi\\/EIwZ4IcMjFDCM=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752340008,\"delay\":null}', 0, NULL, 1752340008, 1752340008),
(20, 'youtube-sync', '{\"uuid\":\"c9490952-9ea5-40d7-b8cc-f29160eedd88\",\"displayName\":\"Closure (VideoContestController.php:184)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069d0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"GYqdaOsK7P68PC\\/iblAURDtpSP96+zzAZD6S75+uQIo=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752340008,\"delay\":null}', 0, NULL, 1752340008, 1752340008),
(21, 'youtube-sync', '{\"uuid\":\"9f65abad-b550-4712-82f2-b2d2c59477df\",\"displayName\":\"Closure (VideoContestController.php:184)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a00000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"lWgOFe\\/RbcGy+Nfu+MfNRI1n9xiGodIYDtNBv3I6mis=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752340020,\"delay\":null}', 0, NULL, 1752340020, 1752340020),
(22, 'youtube-sync', '{\"uuid\":\"0bdbbf2e-7a3c-40b5-a354-93ab58e9203f\",\"displayName\":\"Closure (VideoContestController.php:184)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069b0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"TkrsRvDnZufE+o82cbjUNdltrUczi\\/EIwZ4IcMjFDCM=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752340020,\"delay\":null}', 0, NULL, 1752340020, 1752340020),
(23, 'youtube-sync', '{\"uuid\":\"f5c7dfc6-6156-4561-8083-22e938a7c4fa\",\"displayName\":\"Closure (VideoContestController.php:184)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069d0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"GYqdaOsK7P68PC\\/iblAURDtpSP96+zzAZD6S75+uQIo=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752340020,\"delay\":null}', 0, NULL, 1752340020, 1752340020),
(24, 'youtube-sync', '{\"uuid\":\"6c227228-fb94-4fed-855e-fd4b5c84836c\",\"displayName\":\"Closure (VideoContestController.php:184)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a00000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"lWgOFe\\/RbcGy+Nfu+MfNRI1n9xiGodIYDtNBv3I6mis=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752454544,\"delay\":null}', 0, NULL, 1752454544, 1752454544),
(25, 'youtube-sync', '{\"uuid\":\"d6ea0a17-0044-461a-91ab-75e21054eb00\",\"displayName\":\"Closure (VideoContestController.php:184)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069b0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"TkrsRvDnZufE+o82cbjUNdltrUczi\\/EIwZ4IcMjFDCM=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752454544,\"delay\":null}', 0, NULL, 1752454544, 1752454544),
(26, 'youtube-sync', '{\"uuid\":\"5873753b-1514-45f9-afd1-db1c4df2c8d8\",\"displayName\":\"Closure (VideoContestController.php:184)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069d0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"GYqdaOsK7P68PC\\/iblAURDtpSP96+zzAZD6S75+uQIo=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752454544,\"delay\":null}', 0, NULL, 1752454544, 1752454544),
(27, 'youtube-sync', '{\"uuid\":\"d91c3dba-3c74-4e72-853d-4a314b02622c\",\"displayName\":\"Closure (VideoContestController.php:189)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a00000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"lWgOFe\\/RbcGy+Nfu+MfNRI1n9xiGodIYDtNBv3I6mis=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752455117,\"delay\":null}', 0, NULL, 1752455117, 1752455117),
(28, 'youtube-sync', '{\"uuid\":\"4eff8928-f6ef-4ff0-bf1d-fc787bbd3ffa\",\"displayName\":\"Closure (VideoContestController.php:189)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069b0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"TkrsRvDnZufE+o82cbjUNdltrUczi\\/EIwZ4IcMjFDCM=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752455117,\"delay\":null}', 0, NULL, 1752455117, 1752455117),
(29, 'youtube-sync', '{\"uuid\":\"6af9ed1b-f116-4644-95fe-7401374e449a\",\"displayName\":\"Closure (VideoContestController.php:189)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069d0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"GYqdaOsK7P68PC\\/iblAURDtpSP96+zzAZD6S75+uQIo=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752455117,\"delay\":null}', 0, NULL, 1752455117, 1752455117),
(30, 'youtube-sync', '{\"uuid\":\"c2e668cd-3cfe-4c0b-98b4-b4cc3f182bb3\",\"displayName\":\"Closure (VideoContestController.php:189)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a00000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"lWgOFe\\/RbcGy+Nfu+MfNRI1n9xiGodIYDtNBv3I6mis=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752455376,\"delay\":null}', 0, NULL, 1752455376, 1752455376);
INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(31, 'youtube-sync', '{\"uuid\":\"a17fb48a-7ec0-475f-82e3-857262f9db22\",\"displayName\":\"Closure (VideoContestController.php:189)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069b0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"TkrsRvDnZufE+o82cbjUNdltrUczi\\/EIwZ4IcMjFDCM=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752455376,\"delay\":null}', 0, NULL, 1752455376, 1752455376),
(32, 'youtube-sync', '{\"uuid\":\"1944949e-6e13-48b5-9b5a-2837c853bf16\",\"displayName\":\"Closure (VideoContestController.php:189)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069d0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"GYqdaOsK7P68PC\\/iblAURDtpSP96+zzAZD6S75+uQIo=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752455376,\"delay\":null}', 0, NULL, 1752455376, 1752455376),
(33, 'youtube-sync', '{\"uuid\":\"9e4939d3-861e-40f1-92be-81e2ffb28417\",\"displayName\":\"Closure (VideoContestController.php:189)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a00000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"lWgOFe\\/RbcGy+Nfu+MfNRI1n9xiGodIYDtNBv3I6mis=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752455414,\"delay\":null}', 0, NULL, 1752455414, 1752455414),
(34, 'youtube-sync', '{\"uuid\":\"4d6e30a5-7380-4da5-abba-3e45d9c7ac83\",\"displayName\":\"Closure (VideoContestController.php:189)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069b0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"TkrsRvDnZufE+o82cbjUNdltrUczi\\/EIwZ4IcMjFDCM=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752455414,\"delay\":null}', 0, NULL, 1752455414, 1752455414),
(35, 'youtube-sync', '{\"uuid\":\"6f5ac31f-5cde-4775-bd72-8c4f11147ceb\",\"displayName\":\"Closure (VideoContestController.php:189)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069d0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"GYqdaOsK7P68PC\\/iblAURDtpSP96+zzAZD6S75+uQIo=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752455414,\"delay\":null}', 0, NULL, 1752455414, 1752455414),
(36, 'youtube-sync', '{\"uuid\":\"0a6de5d4-0918-45b2-9b84-49b42daf9607\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a20000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"rtf3aAe\\/04xaKL9ku79zuWBgGiKYUMNGDWObuTO0k2I=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752458169,\"delay\":null}', 0, NULL, 1752458169, 1752458169),
(37, 'youtube-sync', '{\"uuid\":\"3c49933d-b39b-4461-aae7-8d9e48f283ec\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069d0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"rHy0XsClw\\/wUb70UZ+WDrtbRc5XFcrOzWuxqxjkT5tU=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752458169,\"delay\":null}', 0, NULL, 1752458169, 1752458169),
(38, 'youtube-sync', '{\"uuid\":\"863a1c63-b97e-40be-a188-4003291741c5\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069f0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"7AQ7wYPh4+yXzX8aCVJ59rFbQevyr0wHk2Vh1vH5VQU=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752458169,\"delay\":null}', 0, NULL, 1752458169, 1752458169),
(39, 'youtube-sync', '{\"uuid\":\"216261ec-9bbf-4b05-b59e-3c4d27b054bb\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006980000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"ad+cZGY8hI+8iXwGCeng7Y1PJeR4+FCMJgVpEYNUGgQ=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752471081,\"delay\":null}', 0, NULL, 1752471081, 1752471081),
(40, 'youtube-sync', '{\"uuid\":\"de1cf17b-41f6-4303-933f-5625c36e478f\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006980000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"ad+cZGY8hI+8iXwGCeng7Y1PJeR4+FCMJgVpEYNUGgQ=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752471085,\"delay\":null}', 0, NULL, 1752471085, 1752471085),
(41, 'youtube-sync', '{\"uuid\":\"80158a03-0a68-4864-b154-662a5565800c\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:5;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006980000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"oEjA\\/r386\\/lVLew1mW+lJyOu9fxymUFtI1cWhKGGfiY=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752473135,\"delay\":null}', 0, NULL, 1752473135, 1752473135),
(42, 'youtube-sync', '{\"uuid\":\"0b7e7c75-4c89-4a68-9f7e-6722df99fd88\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006980000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"ad+cZGY8hI+8iXwGCeng7Y1PJeR4+FCMJgVpEYNUGgQ=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752473307,\"delay\":null}', 0, NULL, 1752473307, 1752473307),
(43, 'youtube-sync', '{\"uuid\":\"bfd8fb3b-e9d3-4492-8c2e-5434085e18d6\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006950000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"eEame+t5aky2qJZCB0rCpjHLPPK8zwKltv3RQEQrTWw=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752473445,\"delay\":null}', 0, NULL, 1752473445, 1752473445),
(44, 'youtube-sync', '{\"uuid\":\"4413beb1-6309-4a71-afd8-3d87119ac2ac\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:6;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069b0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"0iFcLCEcpmATNavcBFNI+DziO6Zl20EKTiwAKqPkKqo=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752473445,\"delay\":null}', 0, NULL, 1752473445, 1752473445),
(45, 'youtube-sync', '{\"uuid\":\"adffe975-b82d-4a27-9c2a-79ade1c18734\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006950000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"eEame+t5aky2qJZCB0rCpjHLPPK8zwKltv3RQEQrTWw=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752473490,\"delay\":null}', 0, NULL, 1752473490, 1752473490),
(46, 'youtube-sync', '{\"uuid\":\"43fcfb17-65c5-4818-ae3d-028492cc1df7\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006980000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"ad+cZGY8hI+8iXwGCeng7Y1PJeR4+FCMJgVpEYNUGgQ=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752473890,\"delay\":null}', 0, NULL, 1752473890, 1752473890),
(47, 'youtube-sync', '{\"uuid\":\"18a5e9a3-f653-4369-ac2f-31ea5c276086\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006980000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"ad+cZGY8hI+8iXwGCeng7Y1PJeR4+FCMJgVpEYNUGgQ=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752474806,\"delay\":null}', 0, NULL, 1752474806, 1752474806),
(48, 'youtube-sync', '{\"uuid\":\"195a7480-28b2-429f-8b51-65d4d920b30b\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006980000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"ad+cZGY8hI+8iXwGCeng7Y1PJeR4+FCMJgVpEYNUGgQ=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752475933,\"delay\":null}', 0, NULL, 1752475933, 1752475933),
(49, 'youtube-sync', '{\"uuid\":\"36d6f2c3-1811-403b-8e8b-51cac14f2d2a\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006980000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"ad+cZGY8hI+8iXwGCeng7Y1PJeR4+FCMJgVpEYNUGgQ=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752476755,\"delay\":null}', 0, NULL, 1752476755, 1752476755),
(50, 'youtube-sync', '{\"uuid\":\"a1eacfde-1194-4df3-989f-41186f6511db\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006980000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"ad+cZGY8hI+8iXwGCeng7Y1PJeR4+FCMJgVpEYNUGgQ=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752508337,\"delay\":null}', 0, NULL, 1752508337, 1752508337),
(51, 'youtube-sync', '{\"uuid\":\"e14686a7-3f0c-40e9-b392-d6fde4459cc1\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069c0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"wU3y5G4Q9fHoKgTTTIHBqBs3EIM44A+tHulDU8kLmcw=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752541285,\"delay\":null}', 0, NULL, 1752541285, 1752541285),
(52, 'youtube-sync', '{\"uuid\":\"0c242179-c4f9-4fde-ac07-7cb8a20070ab\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000069c0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"wU3y5G4Q9fHoKgTTTIHBqBs3EIM44A+tHulDU8kLmcw=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752541301,\"delay\":null}', 0, NULL, 1752541302, 1752541302),
(53, 'youtube-sync', '{\"uuid\":\"9f386578-05a2-42f0-8a09-7660ec2fb068\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:7;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a20000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"NVNPd5XyTbApsW+u+u\\/vsS4A2ID1HOhh9BqZyTZBI5s=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752549605,\"delay\":null}', 0, NULL, 1752549605, 1752549605),
(54, 'youtube-sync', '{\"uuid\":\"28b54437-fd06-4752-891b-dffa4f6c97ba\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a20000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"XboI3QwFIGzHLS+f7oEFCZYnSgqj4NeSv7NbXbMcBdw=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752549683,\"delay\":null}', 0, NULL, 1752549683, 1752549683),
(55, 'youtube-sync', '{\"uuid\":\"516d17d5-2fca-4eb2-b285-cab44a85d8e0\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:7;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a20000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"NVNPd5XyTbApsW+u+u\\/vsS4A2ID1HOhh9BqZyTZBI5s=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752551480,\"delay\":null}', 0, NULL, 1752551480, 1752551480),
(56, 'youtube-sync', '{\"uuid\":\"7952d91c-a364-4fd2-9b1b-9543d629a152\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:7;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a20000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"NVNPd5XyTbApsW+u+u\\/vsS4A2ID1HOhh9BqZyTZBI5s=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752552749,\"delay\":null}', 0, NULL, 1752552749, 1752552749),
(57, 'youtube-sync', '{\"uuid\":\"559b088e-92a6-4b4c-914b-a0026fff7bb8\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:7;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006a20000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"NVNPd5XyTbApsW+u+u\\/vsS4A2ID1HOhh9BqZyTZBI5s=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752565350,\"delay\":null}', 0, NULL, 1752565350, 1752565350),
(58, 'youtube-sync', '{\"uuid\":\"e96caa97-8eb8-4fcf-b88e-603971e373c0\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006690000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"sY8MY4I6Ah89sDA0zDQ04NFxkIziVd\\/n0\\/eNpyhv3dI=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752645527,\"delay\":null}', 0, NULL, 1752645527, 1752645527),
(59, 'youtube-sync', '{\"uuid\":\"cdf4ed5b-6111-4ddd-a56b-0cecda6923fe\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006690000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"sY8MY4I6Ah89sDA0zDQ04NFxkIziVd\\/n0\\/eNpyhv3dI=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752648179,\"delay\":null}', 0, NULL, 1752648180, 1752648180),
(60, 'youtube-sync', '{\"uuid\":\"8735a86a-2119-4033-a20c-c20b78684b2d\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006690000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"sY8MY4I6Ah89sDA0zDQ04NFxkIziVd\\/n0\\/eNpyhv3dI=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752717220,\"delay\":null}', 0, NULL, 1752717220, 1752717220);
INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(61, 'youtube-sync', '{\"uuid\":\"0cad6277-96ce-4031-997a-313c1e073adf\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006690000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"sY8MY4I6Ah89sDA0zDQ04NFxkIziVd\\/n0\\/eNpyhv3dI=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752720025,\"delay\":null}', 0, NULL, 1752720025, 1752720025),
(62, 'youtube-sync', '{\"uuid\":\"894384c4-a30f-48f5-ba10-92283bf3bc90\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006690000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"sY8MY4I6Ah89sDA0zDQ04NFxkIziVd\\/n0\\/eNpyhv3dI=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752723106,\"delay\":null}', 0, NULL, 1752723106, 1752723106),
(63, 'youtube-sync', '{\"uuid\":\"44b17d76-3323-47b9-a237-c3f41743747b\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006690000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"sY8MY4I6Ah89sDA0zDQ04NFxkIziVd\\/n0\\/eNpyhv3dI=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752723701,\"delay\":null}', 0, NULL, 1752723701, 1752723701),
(64, 'youtube-sync', '{\"uuid\":\"2002890a-36f5-4022-8bd2-112b74df4058\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006690000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"sY8MY4I6Ah89sDA0zDQ04NFxkIziVd\\/n0\\/eNpyhv3dI=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752727295,\"delay\":null}', 0, NULL, 1752727295, 1752727295),
(65, 'youtube-sync', '{\"uuid\":\"03518ed0-008b-4388-a33b-709fef0a2394\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006690000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"sY8MY4I6Ah89sDA0zDQ04NFxkIziVd\\/n0\\/eNpyhv3dI=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752805191,\"delay\":null}', 0, NULL, 1752805191, 1752805191),
(66, 'youtube-sync', '{\"uuid\":\"b9807688-9f15-42b4-9bf9-4b8ff91724ef\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006690000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"sY8MY4I6Ah89sDA0zDQ04NFxkIziVd\\/n0\\/eNpyhv3dI=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752805197,\"delay\":null}', 0, NULL, 1752805197, 1752805197),
(67, 'youtube-sync', '{\"uuid\":\"4abd6eab-67ba-40d9-9227-9aed2f6be2c6\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006690000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"sY8MY4I6Ah89sDA0zDQ04NFxkIziVd\\/n0\\/eNpyhv3dI=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752805214,\"delay\":null}', 0, NULL, 1752805214, 1752805214),
(68, 'youtube-sync', '{\"uuid\":\"ecd35fc2-6691-4dc1-9f68-f8b09ad2f6eb\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006690000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"sY8MY4I6Ah89sDA0zDQ04NFxkIziVd\\/n0\\/eNpyhv3dI=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752805232,\"delay\":null}', 0, NULL, 1752805232, 1752805232),
(69, 'youtube-sync', '{\"uuid\":\"861e7840-5183-420a-9b82-87cee354b249\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006690000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"sY8MY4I6Ah89sDA0zDQ04NFxkIziVd\\/n0\\/eNpyhv3dI=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752805239,\"delay\":null}', 0, NULL, 1752805239, 1752805239),
(70, 'youtube-sync', '{\"uuid\":\"48bc3c2e-2f7c-46b2-845f-15d292beb3ae\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006680000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"KzLI0PSJPED3azIyWYUsSLQPvdNfkOHkxQqhuGInlkA=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752832745,\"delay\":null}', 0, NULL, 1752832745, 1752832745),
(71, 'youtube-sync', '{\"uuid\":\"ef0f7079-42ba-4c1a-b9ee-48707cdb3eea\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006680000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"KzLI0PSJPED3azIyWYUsSLQPvdNfkOHkxQqhuGInlkA=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752832753,\"delay\":null}', 0, NULL, 1752832753, 1752832753),
(72, 'youtube-sync', '{\"uuid\":\"25ad8b15-342d-4968-b237-1883bfa80b4d\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"00000000000006680000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"KzLI0PSJPED3azIyWYUsSLQPvdNfkOHkxQqhuGInlkA=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1752834489,\"delay\":null}', 0, NULL, 1752834489, 1752834489),
(73, 'youtube-sync', '{\"uuid\":\"becee43d-3b84-4c77-bc70-d5f8870d2f29\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000066c0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"Onb4TPLh7OmUNBNWvjkbs09+AIOxLDhpCIxau83bIOo=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1753145256,\"delay\":null}', 0, NULL, 1753145256, 1753145256),
(74, 'youtube-sync', '{\"uuid\":\"b43eaac8-aa33-4634-9ae5-d37e84a84e9c\",\"displayName\":\"Closure (VideoContestController.php:192)\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Queue\\\\CallQueuedClosure\",\"command\":\"O:34:\\\"Illuminate\\\\Queue\\\\CallQueuedClosure\\\":2:{s:7:\\\"closure\\\";O:47:\\\"Laravel\\\\SerializableClosure\\\\SerializableClosure\\\":1:{s:12:\\\"serializable\\\";O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Signed\\\":2:{s:12:\\\"serializable\\\";s:567:\\\"O:46:\\\"Laravel\\\\SerializableClosure\\\\Serializers\\\\Native\\\":5:{s:3:\\\"use\\\";a:1:{s:5:\\\"video\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:23:\\\"App\\\\Models\\\\YoutubeVideo\\\";s:2:\\\"id\\\";i:9;s:9:\\\"relations\\\";a:2:{i:0;s:4:\\\"user\\\";i:1;s:12:\\\"formResponse\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}s:8:\\\"function\\\";s:101:\\\"function () use ($video) {\\r\\n                        $video->syncWithYouTube();\\r\\n                    }\\\";s:5:\\\"scope\\\";s:43:\\\"App\\\\Http\\\\Controllers\\\\VideoContestController\\\";s:4:\\\"this\\\";N;s:4:\\\"self\\\";s:32:\\\"000000000000066c0000000000000000\\\";}\\\";s:4:\\\"hash\\\";s:44:\\\"tDdIY8dBdEFvzDHqCRImKNXy6B+bnfs8Not3+0Zxo+A=\\\";}}s:5:\\\"queue\\\";s:12:\\\"youtube-sync\\\";}\"},\"createdAt\":1753326372,\"delay\":null}', 0, NULL, 1753326372, 1753326372);

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_activities`
--

CREATE TABLE `log_activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_06_11_042502_create_events_table', 1),
(5, '2025_06_11_060701_remove_organizer_from_events', 1),
(6, '2025_06_12_042040_create_tickets_table', 1),
(7, '2025_06_12_042609_create_registrations_table', 1),
(8, '2025_06_12_084339_create_form_templates_table', 1),
(9, '2025_06_12_084351_create_form_fields_table', 1),
(10, '2025_06_12_084409_create_form_responses_table', 1),
(11, '2025_06_12_084423_create_stands_table', 1),
(12, '2025_06_12_084434_create_stand_bookings_table', 1),
(13, '2025_06_13_000000_add_requires_registration_to_events_table', 1),
(14, '2025_06_13_100000_add_payment_status_to_stand_bookings_table', 1),
(15, '2025_06_13_100001_add_facilities_and_map_coordinates_to_stands', 1),
(16, '2025_06_18_000001_add_verified_at_to_stand_bookings_table', 1),
(17, '2025_06_19_080419_add_payment_status_to_registrations_table', 1),
(18, '2025_06_19_080428_add_payment_status_to_form_responses_table', 1),
(19, '2025_06_19_234137_add_payment_fields_to_form_templates', 1),
(20, '2025_06_20_000001_add_website_and_social_media_to_events', 1),
(21, '2025_06_20_000002_make_contact_email_nullable_in_events', 1),
(22, '2025_06_20_215105_drop_event_images_table', 1),
(23, '2025_06_21_000000_add_regulation_image_to_events_table', 1),
(24, '2025_06_21_000001_create_event_images_table', 1),
(25, '2025_06_21_000001_remove_featured_from_events', 1),
(26, '2025_06_21_090910_remove_requires_registration_from_events_table', 1),
(27, '2025_06_22_223154_create_log_activities_table', 1),
(28, '2025_07_02_015006_add_maps_embed_to_events_table', 1),
(29, '2025_07_03_014256_add_super_admin_role_to_users_table', 1),
(30, '2025_07_10_000001_add_video_contest_support_to_events_table', 1),
(31, '2025_07_10_000002_create_youtube_videos_table', 1),
(32, '2025_07_10_000003_create_video_likes_table', 1),
(34, '2025_07_10_000004_extend_form_templates_for_video_contest', 2),
(35, '2025_07_11_043753_add_admin_review_fields_to_youtube_videos_table', 2),
(36, '2025_07_14_013254_add_video_quota_to_registrations_table', 3),
(37, '2025_07_14_013422_add_video_quota_to_tickets_table', 3),
(38, '2025_07_14_021520_make_form_response_id_nullable_in_youtube_videos_table', 4),
(39, '2025_07_14_021541_update_youtube_videos_table_nullable_form_response', 4),
(40, '2025_07_14_030248_add_video_quota_to_form_responses_table', 5),
(41, '2025_07_14_030733_add_video_contest_quota_to_events_table', 6),
(42, '2025_07_14_035746_remove_video_quota_from_tickets_table', 7),
(43, '2025_07_14_035820_remove_video_contest_quota_from_events_table', 7),
(44, '2025_07_15_120000_deprecate_voting_periods', 8),
(45, '2025_07_15_130000_add_system_field_to_form_fields', 9);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `registrations`
--

CREATE TABLE `registrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `ticket_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `registration_number` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `video_quota` int(11) NOT NULL DEFAULT 0,
  `video_quota_used` int(11) NOT NULL DEFAULT 0,
  `additional_info` text DEFAULT NULL,
  `checked_in_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('zYUjYhL4u4Z2j5xeFh9ewu6raVonhwJbzwsmKKUv', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiampLRXNqZGY1bExmcEZSZ1lUZFlndVQ5U1JVTnNzTW1ab1RQcUNKVSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1753512818);

-- --------------------------------------------------------

--
-- Struktur dari tabel `stands`
--

CREATE TABLE `stands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `booked` int(11) NOT NULL DEFAULT 0,
  `size` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `facilities` text DEFAULT NULL,
  `map_coordinates` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sales_start` timestamp NULL DEFAULT NULL,
  `sales_end` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `stand_bookings`
--

CREATE TABLE `stand_bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `stand_id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `booking_number` varchar(255) NOT NULL,
  `business_name` varchar(255) NOT NULL,
  `contact_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `additional_info` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`additional_info`)),
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tickets`
--

CREATE TABLE `tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `sold` int(11) NOT NULL DEFAULT 0,
  `type` enum('free','paid','donation') NOT NULL DEFAULT 'paid',
  `sales_start` datetime DEFAULT NULL,
  `sales_end` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `user_id`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'superadmin@example.com', '0', NULL, '$2y$12$h3Pgc3gIsVG0six5qAQxI.gxqw4RVgy8u9rdH0tnSm53CNicNvxxa', 'super_admin', 'JLlnFfxZnVu0dMWcS1FMvY9s7R8ikUaOoxhWxYaU1vcTtt0DYLJA9Ek01EE4', '2025-07-10 05:38:23', '2025-07-10 05:38:23'),
(2, 'Admin', 'admin@example.com', '1', NULL, '$2y$12$wRhLEoRH7s6wQbbc4B9niOiFyYJaucOmFHeFkMSwkwWmgPOQkXk6G', 'admin', NULL, '2025-07-10 05:38:23', '2025-07-10 05:38:23'),
(3, 'User', 'user@example.com', '2', NULL, '$2y$12$AEPLnA1brq2PZVAixzX86e7TD3t.hIA1gpWaCjjAQTeNofLhIlXgO', 'user', NULL, '2025-07-10 05:38:23', '2025-07-10 05:38:23'),
(4, 'Queeny Laila Zahra', 'qlz100903@gmail.com', 'QLZ33448', NULL, '$2y$12$Ps6D219q5yVqAdP9j/RKcukQ/O5bkVpqlIion.kt7UodbK6c8U/6S', 'user', NULL, '2025-07-18 03:11:39', '2025-07-18 03:14:25'),
(5, 'Bellina Maulidiya Rohmah', 'bell@gmail.com', 'BMR17424', NULL, '$2y$12$qMqpmcno7ZUYMV/Hv91AKeNmG./zI9ugQv43GHv2ELqDtxLOTmoL.', 'user', NULL, '2025-07-18 03:30:24', '2025-07-18 03:30:24'),
(6, 'Test User UMK', '202151169@std.umk.ac.id', 'TU48076', NULL, '$2y$12$gFndcbziLbMDJI.WMYl6i.kunj0VpwoQQpXkY1Dd1PMT32a8bzemy', 'user', 'oghfWUny7zbCYKFU6dwqkMjLE3TQ02bqH9TETJ043OQggmJX8TypJcp2lrzN', '2025-07-20 19:50:01', '2025-07-20 19:57:37'),
(7, 'Cindy anggraini', '202112018@std.umk.ac.id', 'CA81954', NULL, '$2y$12$5TUuPME7CuXy.MVqF.DA8.GAYygF86MptG.RGaSEooFAt3Xs40df6', 'user', NULL, '2025-07-20 20:15:53', '2025-07-20 20:15:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `video_likes`
--

CREATE TABLE `video_likes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `youtube_video_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `google_user_id` varchar(255) DEFAULT NULL,
  `google_email` varchar(255) DEFAULT NULL,
  `google_name` varchar(255) DEFAULT NULL,
  `is_liked` tinyint(1) NOT NULL DEFAULT 1,
  `youtube_like_id` varchar(255) DEFAULT NULL,
  `liked_at` timestamp NULL DEFAULT NULL,
  `synced_at` timestamp NULL DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `youtube_videos`
--

CREATE TABLE `youtube_videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `form_response_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `youtube_id` varchar(255) NOT NULL,
  `youtube_url` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `thumbnail_url` varchar(255) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected','disqualified') NOT NULL DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `like_count` int(11) NOT NULL DEFAULT 0,
  `view_count` int(11) NOT NULL DEFAULT 0,
  `comment_count` int(11) NOT NULL DEFAULT 0,
  `last_sync_at` timestamp NULL DEFAULT NULL,
  `participant_name` varchar(255) NOT NULL,
  `participant_email` varchar(255) NOT NULL,
  `participant_phone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `events_slug_unique` (`slug`);

--
-- Indeks untuk tabel `event_images`
--
ALTER TABLE `event_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_images_event_id_foreign` (`event_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `form_fields`
--
ALTER TABLE `form_fields`
  ADD PRIMARY KEY (`id`),
  ADD KEY `form_fields_form_template_id_foreign` (`form_template_id`);

--
-- Indeks untuk tabel `form_responses`
--
ALTER TABLE `form_responses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `form_responses_registration_number_unique` (`registration_number`),
  ADD KEY `form_responses_form_template_id_foreign` (`form_template_id`),
  ADD KEY `form_responses_event_id_foreign` (`event_id`),
  ADD KEY `form_responses_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `form_templates`
--
ALTER TABLE `form_templates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `form_templates_event_id_foreign` (`event_id`);

--
-- Indeks untuk tabel `form_template_1_responses`
--
ALTER TABLE `form_template_1_responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `form_template_1_responses_form_response_id_foreign` (`form_response_id`);

--
-- Indeks untuk tabel `form_template_6_responses`
--
ALTER TABLE `form_template_6_responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `form_template_6_responses_form_response_id_foreign` (`form_response_id`);

--
-- Indeks untuk tabel `form_template_11_responses`
--
ALTER TABLE `form_template_11_responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `form_template_11_responses_form_response_id_foreign` (`form_response_id`);

--
-- Indeks untuk tabel `form_template_12_responses`
--
ALTER TABLE `form_template_12_responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `form_template_12_responses_form_response_id_foreign` (`form_response_id`);

--
-- Indeks untuk tabel `form_template_13_responses`
--
ALTER TABLE `form_template_13_responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `form_template_13_responses_form_response_id_foreign` (`form_response_id`);

--
-- Indeks untuk tabel `form_template_17_responses`
--
ALTER TABLE `form_template_17_responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `form_template_17_responses_form_response_id_foreign` (`form_response_id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `log_activities`
--
ALTER TABLE `log_activities`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registrations_registration_number_unique` (`registration_number`),
  ADD KEY `registrations_event_id_foreign` (`event_id`),
  ADD KEY `registrations_ticket_id_foreign` (`ticket_id`),
  ADD KEY `registrations_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `stands`
--
ALTER TABLE `stands`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stands_event_id_foreign` (`event_id`);

--
-- Indeks untuk tabel `stand_bookings`
--
ALTER TABLE `stand_bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stand_bookings_booking_number_unique` (`booking_number`),
  ADD KEY `stand_bookings_stand_id_foreign` (`stand_id`),
  ADD KEY `stand_bookings_event_id_foreign` (`event_id`),
  ADD KEY `stand_bookings_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tickets_event_id_foreign` (`event_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_user_id_unique` (`user_id`);

--
-- Indeks untuk tabel `video_likes`
--
ALTER TABLE `video_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `video_likes_youtube_video_id_user_id_unique` (`youtube_video_id`,`user_id`),
  ADD UNIQUE KEY `video_likes_youtube_video_id_google_user_id_unique` (`youtube_video_id`,`google_user_id`),
  ADD KEY `video_likes_user_id_foreign` (`user_id`),
  ADD KEY `video_likes_youtube_video_id_is_liked_index` (`youtube_video_id`,`is_liked`),
  ADD KEY `video_likes_google_user_id_index` (`google_user_id`);

--
-- Indeks untuk tabel `youtube_videos`
--
ALTER TABLE `youtube_videos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `youtube_videos_youtube_id_unique` (`youtube_id`),
  ADD KEY `youtube_videos_form_response_id_foreign` (`form_response_id`),
  ADD KEY `youtube_videos_user_id_foreign` (`user_id`),
  ADD KEY `youtube_videos_approved_by_foreign` (`approved_by`),
  ADD KEY `youtube_videos_event_id_status_index` (`event_id`,`status`),
  ADD KEY `youtube_videos_event_id_like_count_index` (`event_id`,`like_count`),
  ADD KEY `youtube_videos_youtube_id_index` (`youtube_id`),
  ADD KEY `youtube_videos_reviewed_by_foreign` (`reviewed_by`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `event_images`
--
ALTER TABLE `event_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `form_fields`
--
ALTER TABLE `form_fields`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT untuk tabel `form_responses`
--
ALTER TABLE `form_responses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `form_templates`
--
ALTER TABLE `form_templates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `form_template_1_responses`
--
ALTER TABLE `form_template_1_responses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `form_template_6_responses`
--
ALTER TABLE `form_template_6_responses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `form_template_11_responses`
--
ALTER TABLE `form_template_11_responses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `form_template_12_responses`
--
ALTER TABLE `form_template_12_responses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `form_template_13_responses`
--
ALTER TABLE `form_template_13_responses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `form_template_17_responses`
--
ALTER TABLE `form_template_17_responses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT untuk tabel `log_activities`
--
ALTER TABLE `log_activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT untuk tabel `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `stands`
--
ALTER TABLE `stands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `stand_bookings`
--
ALTER TABLE `stand_bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `video_likes`
--
ALTER TABLE `video_likes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `youtube_videos`
--
ALTER TABLE `youtube_videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `event_images`
--
ALTER TABLE `event_images`
  ADD CONSTRAINT `event_images_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `form_fields`
--
ALTER TABLE `form_fields`
  ADD CONSTRAINT `form_fields_form_template_id_foreign` FOREIGN KEY (`form_template_id`) REFERENCES `form_templates` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `form_responses`
--
ALTER TABLE `form_responses`
  ADD CONSTRAINT `form_responses_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `form_responses_form_template_id_foreign` FOREIGN KEY (`form_template_id`) REFERENCES `form_templates` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `form_responses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `form_templates`
--
ALTER TABLE `form_templates`
  ADD CONSTRAINT `form_templates_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `form_template_1_responses`
--
ALTER TABLE `form_template_1_responses`
  ADD CONSTRAINT `form_template_1_responses_form_response_id_foreign` FOREIGN KEY (`form_response_id`) REFERENCES `form_responses` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `form_template_6_responses`
--
ALTER TABLE `form_template_6_responses`
  ADD CONSTRAINT `form_template_6_responses_form_response_id_foreign` FOREIGN KEY (`form_response_id`) REFERENCES `form_responses` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `form_template_11_responses`
--
ALTER TABLE `form_template_11_responses`
  ADD CONSTRAINT `form_template_11_responses_form_response_id_foreign` FOREIGN KEY (`form_response_id`) REFERENCES `form_responses` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `form_template_12_responses`
--
ALTER TABLE `form_template_12_responses`
  ADD CONSTRAINT `form_template_12_responses_form_response_id_foreign` FOREIGN KEY (`form_response_id`) REFERENCES `form_responses` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `form_template_13_responses`
--
ALTER TABLE `form_template_13_responses`
  ADD CONSTRAINT `form_template_13_responses_form_response_id_foreign` FOREIGN KEY (`form_response_id`) REFERENCES `form_responses` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `form_template_17_responses`
--
ALTER TABLE `form_template_17_responses`
  ADD CONSTRAINT `form_template_17_responses_form_response_id_foreign` FOREIGN KEY (`form_response_id`) REFERENCES `form_responses` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registrations_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registrations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `stands`
--
ALTER TABLE `stands`
  ADD CONSTRAINT `stands_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `stand_bookings`
--
ALTER TABLE `stand_bookings`
  ADD CONSTRAINT `stand_bookings_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stand_bookings_stand_id_foreign` FOREIGN KEY (`stand_id`) REFERENCES `stands` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stand_bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `video_likes`
--
ALTER TABLE `video_likes`
  ADD CONSTRAINT `video_likes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `video_likes_youtube_video_id_foreign` FOREIGN KEY (`youtube_video_id`) REFERENCES `youtube_videos` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `youtube_videos`
--
ALTER TABLE `youtube_videos`
  ADD CONSTRAINT `youtube_videos_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `youtube_videos_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `youtube_videos_form_response_id_foreign` FOREIGN KEY (`form_response_id`) REFERENCES `form_responses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `youtube_videos_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `youtube_videos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
