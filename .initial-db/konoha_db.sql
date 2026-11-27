-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 03:10 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `konoha_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500'),
(2, 'bunga', '27e80ebc907bd57004986be9e6f2dd83'),
(3, 'joko', '3fc0a7acf087f549ac2b266baf94b8b1'),
(4, 'naruto', 'c93ccd78b2076528346216b3b2f701e6'),
(5, 'budi', '5f4dcc3b5aa765d61d8327deb882cf99'),
(6, 'sakura', 'd1df49745f75a81137379b4bfe468258'),
(7, 'sasuke', '25d55ad283aa400af464c76d713c07ad'),
(8, 'hinata', '956e0cd79051bf37dafffaed259946b6'),
(9, 'kakashi', '3cb19a3b0a0dc95986ea8460ec006662'),
(10, 'shikamaru', '6788cf13ac6c48dfc6c47b55e90fff9a'),
(11, 'ino', 'd0de676e41c2c73096bcf5c3c7b497b6'),
(12, 'choji', '4d2c4125e7415958288bae29f5cef431'),
(13, 'rocklee', 'def1599f05478d90ede7c01638d61ac8'),
(14, 'tenten', 'b3bed79e7d80ad5ec497d7b7eead6819'),
(15, 'gaara', '05e68101b416e55847ac808a67f4a54d'),
(16, 'itachi', 'ed52bad12534085693087a150b13a004'),
(17, 'jiraiya', '46b32578460a3f4c1efa3bd290241ff4'),
(18, 'tsunade', '955a6aa1e199d8566f66024710464fab'),
(19, 'konohamaru', 'f248dea3c8a40198862b81ed6ef2d473'),
(20, 'andi', '1d69ded7713f92f0f41ddfc0cdbcdb80'),
(21, 'sinta', 'ad388556cdd6816279c1cc334c925a09'),
(22, 'rizky', '3f8afa119a51363baea7cfc88bc22783'),
(23, 'dewi', 'f4ed75134075f2a782676c2b8bf842a9'),
(24, 'admin2', '0192023a7bbd73250516f069df18b500'),
(25, 'operator', '2407bd807d6ca01d1bcd766c730cec9a');

-- --------------------------------------------------------

--
-- Table structure for table `downloads`
--

CREATE TABLE `downloads` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `download_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `downloads`
--

INSERT INTO `downloads` (`id`, `title`, `file_path`, `description`, `download_count`, `created_at`) VALUES
(1, 'Panduan Pelayanan Publik', 'docs/panduan.pdf', 'Dokumen panduan pelayanan publik', 2, '2025-08-21 04:41:12'),
(2, 'Formulir Pendaftaran', 'docs/form.pdf', 'Formulir pendaftaran layanan', 1, '2025-08-21 04:41:12');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(10) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `comment`, `created_at`, `status`) VALUES
(4, 'asdasdas', 'asdasdas', '2025-08-21 04:58:19', 'pending'),
(5, 'bunga', 'bunga', '2025-08-21 06:20:01', 'pending'),
(101, 'Hinata Hyuga', 'Mohon jadwal posyandu di Distrik Hyuga ditambah satu hari lagi, karena banyak ibu bekerja pada hari Sabtu.', '2025-10-20 19:15:00', 'approved'),
(102, 'Rock Lee', 'Lampu penerangan di jalur latihan malam Desa Pinggiran Nara mati sejak pekan lalu. Mohon diperiksa.', '2025-10-27 06:40:00', 'pending'),
(103, 'Kiba Inuzuka', 'Terima kasih, pasar warga sangat membantu. Semoga lapak untuk hasil tani bisa ditambah.', '2025-11-07 22:05:00', 'approved'),
(104, 'Tenten', 'Kotak saran di balai desa sudah penuh. Mohon disediakan kotak tambahan atau kanal daring.', '2025-11-15 00:25:00', 'pending'),
(106, 'Ninja Api', 'Perkembangan desa dalam 5 tahun terakhir sangat baik.', '2026-11-27 02:00:06', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `type` enum('photo','video') DEFAULT 'photo',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `description`, `image_path`, `type`, `created_at`) VALUES
(1, 'Poster Naruto Rasengan', 'Poster Naruto Rasengan', 'pst5.jpg', 'photo', '2025-08-19 01:20:00'),
(2, 'Poster Naruto Konoha', 'Poster Naruto Konoha', 'pst4.jpg', 'photo', '2025-08-18 05:30:00'),
(3, 'Poster Naruto Gaara', 'Poster Naruto Gaara', 'pst3.jpg', 'photo', '2025-08-15 04:41:00'),
(4, 'Poster Naruto', 'Poster Naruto', 'pst2.jpg', 'photo', '2025-08-13 04:41:00'),
(5, 'Poster Air Terjun Lembah Shinobi', 'Poster Air Terjun Lembah Shinobi', 'pst1.jpg', 'photo', '2025-08-11 04:53:00'),
(101, 'Pasar Warga Distrik Nara', 'Lapak hasil tani dan kerajinan warga pada pembukaan pasar warga.', 'pst4.jpg', 'photo', '2025-09-05 19:10:00'),
(102, 'Upacara Bulan Dana Palang Shinobi Konoha 2025', 'Warga mengikuti upacara pembukaan Bulan Dana Palang Shinobi Konoha.', 'img3.png', 'photo', '2025-08-08 02:30:00'),
(103, 'Peluncuran SADESHIN', 'Hokage Ketujuh menyampaikan sambutan pada peluncuran program SADESHIN.', 'img1.png', 'photo', '2025-08-16 11:40:00'),
(104, 'Piagam Kehormatan Shinobi Sukarela', 'Penyerahan piagam kepada pendonor darah sukarela warga Konoha.', 'img2.png', 'photo', '2025-07-12 03:20:00'),
(105, 'Jembatan Lembah Shinobi', 'Jembatan penghubung Distrik Uchiha pascaperbaikan.', 'pst1.jpg', 'photo', '2025-10-01 21:05:00'),
(106, 'Senja di Konohagakure', 'Panorama desa dari atap gedung balai warga.', 'pst2.jpg', 'photo', '2025-09-21 02:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `image`, `featured`, `created_at`) VALUES
(1, 'Bulan Dana Konoha Resmi Dibuka, Targetkan 2,4 Juta Ryo untuk Misi Kemanusiaan', 'Sebagai lanjutan semangat kemanusiaan, Wakil Hokage Shikamaru Nara secara resmi membuka Bulan Dana Palang Shinobi Konoha (PSK) Tahun 2025 di aula utama markas PSK. Acara dihadiri oleh seluruh kepala divisi desa, para jōnin senior, dan perwakilan akademi shinobi.\r\n\r\nKetua Umum Bulan Dana PSK, Letkol Yamato, dalam laporannya menjelaskan bahwa kegiatan ini akan melibatkan 91 unit penggerak dana, terdiri dari:\r\n- Unit Masyarakat Desa (18 unit)\r\n- Unit Pelayanan Shinobi (18 unit)\r\n- Unit Pelajar Akademi (55 unit)\r\n\r\nPengumpulan dana akan dilakukan melalui kupon donasi PSK dengan nominal bervariasi, mulai dari 3 ryo hingga 300 ryo, menyesuaikan kemampuan warga. Bahkan akademi shinobi akan mengadakan kegiatan “Lari Amal Ninja” di mana setiap kilometer yang ditempuh para murid akan dikonversi menjadi sumbangan kemanusiaan.\r\n\r\nDalam sambutannya, Shikamaru menyampaikan,\r\n“Konoha dibangun bukan hanya di atas kekuatan chakra, tapi juga kekuatan empati. Dengan berbagi, kita menjaga roh kebersamaan yang diwariskan oleh para pendiri desa.”\r\n\r\nNaruto, yang turut hadir, menutup acara dengan kalimat yang menggema di seluruh aula:\r\n“Selama masih ada yang rela memberi untuk sesama, Konoha akan terus berdiri dengan kokoh dan penuh cahaya.”\r\n\r\nBulan Dana PSK tahun ini menargetkan 2,4 juta ryo, yang akan digunakan untuk bantuan medis, pemulihan pascabencana, serta pembangunan pusat pelatihan darurat di wilayah pinggiran Konoha.', 'img3.png', 1, '2025-08-08 08:50:00'),
(4, 'Peluncuran Program Satu Desa Satu Shinobi (SADESHIN), Hokage Ketujuh: Langkah Nyata Menuju Konoha Maju dan Tangguh', 'Konoha – Dalam upaya memperkuat pondasi masa depan Desa Daun, Hokage Ketujuh, Naruto Uzumaki, secara resmi meluncurkan program unggulan Satu Desa Satu Shinobi (SADESHIN) di Gedung Hokage Lama, Kamis (14/08/2025). Program ini menjadi langkah monumental bagi Konoha dalam mewujudkan visi besar Konoha Maju dan Tangguh—sebuah desa yang tidak hanya kuat secara militer, tetapi juga unggul dalam pengetahuan, teknologi, dan solidaritas sosial.\r\n\r\nAcara peluncuran dihadiri oleh berbagai tokoh penting, termasuk Kepala Akademi Ninja Konohamaru Sarutobi, Guru Senior Shikamaru Nara, Kepala Divisi Intel Anbu Sai, serta perwakilan dari seluruh wilayah administratif Konoha—dari Distrik Uchiha hingga Desa Pinggiran Nara.\r\n\r\nProgram SADESHIN merupakan kolaborasi strategis antara Pemerintah Desa Konoha dengan Akademi Ninja Konoha, Departemen Penelitian dan Teknologi Ninja milik Ino-Shika-Cho Corp., serta Unit Pendidikan Shinobi Muda (UPSM).\r\n\r\nKepala Akademi, Konohamaru, menyampaikan rasa optimis dan semangat kolaboratif dalam mendidik generasi penerus.\r\n\r\n“Kami siap mencetak shinobi yang bukan hanya kuat dalam ninjutsu, tetapi juga bijak dalam strategi dan peka terhadap kebutuhan rakyatnya. SADESHIN adalah kesempatan emas bagi setiap anak desa untuk menjadi cahaya bagi komunitasnya,” ujar Konohamaru penuh semangat.\r\n\r\nNaruto, dalam pidato peluncurannya, menegaskan bahwa pembangunan Konoha tak boleh hanya diukur dari tinggi menaranya atau kemegahan markas Anbu, melainkan dari kualitas manusianya—dari hati para shinobi yang berjuang tanpa pamrih.\r\n\r\n“Melalui SADESHIN, setiap desa di bawah naungan Konoha akan memiliki minimal satu shinobi lulusan akademi. Mereka akan menjadi motor penggerak kemajuan—mengajarkan keamanan, ilmu, dan nilai kebersamaan kepada seluruh warga,” ungkap Hokage Ketujuh dengan nada tegas namun penuh kehangatan.\r\n\r\nPara alumni SADESHIN nantinya akan ditempatkan di berbagai pelosok wilayah—mulai dari Distrik Hutan hingga Area Sungai Konoha—untuk menjadi agen perubahan. Mereka bertugas mentransfer ilmu pengetahuan shinobi, mengembangkan ekonomi kreatif berbasis kerajinan kunai dan tanaman obat, memperkuat struktur pemerintahan lokal, serta menumbuhkan semangat solidaritas antarwarga.\r\n\r\nSasuke Uchiha, yang turut hadir sebagai penasihat khusus Hokage, menambahkan satu kalimat singkat namun sarat makna,\r\n\r\n“Kekuatan sejati desa bukan pada berapa banyak jutsu yang dimilikinya, tapi pada seberapa banyak warganya yang mengerti arti pengorbanan.”\r\n\r\nLangit sore Konoha bersinar keemasan ketika Hokage Ketujuh menutup acara dengan menanam simbol Daun Harapan di halaman Gedung Hokage. Daun itu melambangkan pertumbuhan, pengetahuan, dan tekad. Di antara sorak anak-anak akademi dan senyum para jōnin, satu hal terasa pasti—era baru Konoha sedang dimulai.\r\n\r\nProgram SADESHIN bukan sekadar kebijakan. Ia adalah tekad: bahwa di setiap desa, di setiap keluarga, akan lahir satu shinobi yang menjadi penerang masa depan Konoha.', 'img1.png', 1, '2025-08-16 12:03:00'),
(5, '19 Shinobi Sukarela Terima Piagam Kehormatan dari Hokage Ketujuh', 'Konoha kembali menunjukkan semangat persaudaraan dan pengabdian yang menjadi warisan para ninja pendahulu. Dalam upacara resmi di Balai Hokage Lama, Hokage Ketujuh Naruto Uzumaki menyerahkan Piagam Kehormatan Shinobi Sukarela kepada 19 ninja dari berbagai distrik yang telah mendonorkan darah mereka lebih dari 50 hingga 75 kali untuk sesama warga Konoha.\r\n\r\nUpacara yang penuh khidmat ini turut dihadiri oleh Shikamaru Nara selaku Penasihat Hokage, Sakura Haruno mewakili Tim Medis Rumah Sakit Konoha, serta perwakilan dari Divisi Medis Anbu.\r\n\r\nDalam sambutannya, Naruto menekankan bahwa pengorbanan bukan hanya tentang bertarung di medan perang, tetapi juga tentang memberikan kehidupan bagi orang lain.\r\n\r\n“Kekuatan sejati seorang shinobi tidak hanya diukur dari seberapa banyak musuh yang dia kalahkan, tapi dari seberapa besar hatinya untuk menolong orang lain,” ujar Hokage Ketujuh sambil tersenyum.\r\n\r\nSakura menambahkan bahwa darah yang disumbangkan para shinobi sering digunakan untuk penyembuhan korban bencana, pasien cedera misi, dan penduduk sipil yang membutuhkan.\r\n\r\n“Tanpa mereka, banyak nyawa tidak akan terselamatkan. Mereka adalah pahlawan tanpa sorotan, tapi sinarnya terasa hingga ke hati setiap pasien,” ucap Sakura penuh haru.\r\n\r\nDi akhir acara, Naruto menyalakan Lilin Kehormatan, simbol cahaya kehidupan yang terus menyala berkat pengorbanan para pendonor sukarela Konoha.', 'img2.png', 1, '2025-07-12 03:57:00'),
(101, 'Pasar Warga Distrik Nara Resmi Dibuka Setiap Sabtu Pagi', 'Balai Desa Konoha bersama koperasi warga resmi mengoperasikan Pasar Warga Distrik Nara setiap Sabtu mulai 06.30 hingga 12.00. Sebanyak 48 lapak tergabung, terdiri dari hasil tani, kerajinan tangan, serta makanan olahan rumahan.\r\n\r\nKepala Distrik Nara menyebut pasar ini digagas untuk memperpendek rantai distribusi hasil panen. \"Selama ini warga menjual ke pengepul luar desa. Dengan pasar ini, harga bisa kami jaga bersama,\" ujarnya saat peresmian.\r\n\r\nPemerintah desa menyiapkan penyewaan lapak gratis selama tiga bulan pertama, serta pendampingan pencatatan keuangan sederhana bagi pedagang baru.\r\n\r\nPasar akan diiringi agenda budaya bergilir tiap pekan, mulai dari pertunjukan musik tradisional hingga klinik pemeriksaan kesehatan gratis.', 'pst4.jpg', 0, '2025-09-05 18:30:00'),
(102, 'Program Beasiswa Shinobi Muda 2026 Resmi Dibuka', 'Pemerintah Desa Konoha membuka pendaftaran Program Beasiswa Shinobi Muda tahun akademik 2026. Beasiswa menanggung biaya pendidikan Akademi Ninja Konoha, seragam, serta tunjangan alat latihan bagi 120 penerima.\r\n\r\nPendaftaran dibuka hingga akhir bulan depan melalui balai desa masing-masing distrik. Syarat utama: warga desa berusia 8 hingga 14 tahun, memiliki rekomendasi kepala distrik, dan mengikuti seleksi fisik dasar.\r\n\r\nKepala Akademi Ninja Konoha menegaskan bahwa seleksi tidak memprioritaskan kemampuan chakra bawaan. \"Yang kami cari adalah ketekunan dan rasa tanggung jawab. Kemampuan teknis bisa dilatih,\" jelasnya.\r\n\r\nPengumuman penerima akan disampaikan melalui papan informasi desa dan kanal resmi Pemerintah Desa Konoha.', 'img1.png', 0, '2025-09-13 19:15:00'),
(103, 'Perbaikan Jembatan Lembah Shinobi Rampung Lebih Cepat', 'Proyek perbaikan Jembatan Lembah Shinobi yang menghubungkan Distrik Uchiha dan Desa Pinggiran Nara resmi selesai dua pekan lebih cepat dari jadwal. Jembatan kini memiliki lebar 9 meter dengan jalur pejalan kaki terpisah.\r\n\r\nKepala Divisi Infrastruktur Desa menyampaikan bahwa percepatan terjadi karena metode kerja bergilir 24 jam tanpa menambah anggaran. \"Kami hanya mengubah jadwal, bukan menambah biaya,\" katanya.\r\n\r\nSelama perbaikan, warga sempat menggunakan jalur alternatif sepanjang 4 kilometer. Pemerintah desa mengucapkan terima kasih atas kesabaran warga selama masa pengerjaan.\r\n\r\nKe depan, jembatan akan dilengkapi lampu penerangan hemat energi yang dijadwalkan terpasang bulan depan.', 'pst1.jpg', 0, '2025-10-01 20:40:00'),
(104, 'Klinik Desa Tambah Layanan Pemeriksaan Ibu dan Anak', 'Klinik Desa Konoha menambah layanan pemeriksaan ibu dan anak setiap hari kerja. Layanan mencakup pemeriksaan kehamilan, imunisasi dasar, serta konsultasi tumbuh kembang anak di bawah lima tahun.\r\n\r\nTim medis menambah dua bidan dan seorang ahli gizi untuk mendukung layanan baru ini. Warga cukup membawa kartu keluarga dan buku kesehatan anak, tanpa biaya.\r\n\r\nKepala Tim Medis Rumah Sakit Konoha menyebut layanan ini sebagai tindak lanjut dari tingginya kunjungan warga di posyandu distrik. \"Kami ingin ibu tidak perlu menempuh perjalanan jauh untuk pemeriksaan rutin,\" ujarnya.\r\n\r\nJadwal layanan: Senin sampai Jumat, 08.00 hingga 14.00, di gedung klinik desa lantai satu.', 'pst2.jpg', 1, '2025-10-17 18:05:00'),
(105, 'Pelatihan Tanggap Bencana untuk Relawan Distrik Digelar Tiga Hari', 'Divisi Keamanan Desa menggelar pelatihan tanggap bencana bagi 90 relawan dari lima distrik. Pelatihan berlangsung tiga hari di aula markas PSK dan mencakup simulasi evakuasi, pertolongan pertama, serta penyusunan dapur umum.\r\n\r\nInstruktur dari Tim Medis Rumah Sakit Konoha menekankan pentingnya urutan prioritas saat evakuasi. \"Menyelamatkan banyak orang dimulai dari menyelamatkan diri sendiri dengan tenang,\" pesan instruktur.\r\n\r\nPemerintah desa akan menetapkan relawan terlatih sebagai penanggung jawab posko di setiap distrik, lengkap dengan peta jalur evakuasi baru.\r\n\r\nMasyarakat dapat memantau jadwal simulasi berikutnya di papan pengumuman balai desa.', 'pst5.jpg', 0, '2025-11-04 17:45:00'),
(106, 'Festival Budaya Daun Digelar Akhir Bulan Ini', 'Festival Budaya Daun kembali digelar akhir bulan ini di lapangan tengah Desa Konoha. Acara tahunan ini menampilkan pertunjukan musik tradisional, pameran kerajinan, serta bazar kuliner warga.\r\n\r\nPanitia menyiapkan panggung utama, area bermain anak, dan ruang pameran hasil karya akademi shinobi. Pengunjung dianjurkan datang menggunakan jalur pejalan kaki karena area parkir akan dibatasi.\r\n\r\nPemerintah desa mengundang seluruh warga untuk hadir dan meramaikan. \"Festival ini bukan sekadar hiburan, tapi cara kami menjaga tradisi antargenerasi,\" ujar panitia.\r\n\r\nAcara berlangsung dua hari dan terbuka untuk umum tanpa tiket masuk.', 'pst3.jpg', 0, '2025-11-11 19:20:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `downloads`
--
ALTER TABLE `downloads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `downloads`
--
ALTER TABLE `downloads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
