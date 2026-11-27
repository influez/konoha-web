-- =====================================================================
-- Desa Konoha — konten artifisial untuk lab "Incident Response Analyst"
-- Import : mysql -u root konoha_db < database/seed_content.sql
-- Idempoten: memakai ID tetap + ON DUPLICATE KEY UPDATE, jadi aman
-- dijalankan ulang tanpa menambah baris duplikat.
-- Hanya menambah konten, tidak mengubah atau menghapus data lama.
-- Semua gambar sudah ada di uploads/ (dipakai offline):
--   img1 = podium SADESHIN, img2 = podium Bulan Dana PSK,
--   img3 = penyerahan piagam, pst1 = Lembah Shinobi, pst2 = warga berkumpul,
--   pst3 = poster warna, pst4 = keramaian distrik, pst5 = aksi ninja.
-- =====================================================================

USE konoha_db;

-- ---------------------------------------------------------------- berita
INSERT INTO news (id, title, content, image, featured, created_at) VALUES
(101, 'Pasar Warga Distrik Nara Resmi Dibuka Setiap Sabtu Pagi', 'Balai Desa Konoha bersama koperasi warga resmi mengoperasikan Pasar Warga Distrik Nara setiap Sabtu mulai 06.30 hingga 12.00. Sebanyak 48 lapak tergabung, terdiri dari hasil tani, kerajinan tangan, serta makanan olahan rumahan.\r\n\r\nKepala Distrik Nara menyebut pasar ini digagas untuk memperpendek rantai distribusi hasil panen. "Selama ini warga menjual ke pengepul luar desa. Dengan pasar ini, harga bisa kami jaga bersama," ujarnya saat peresmian.\r\n\r\nPemerintah desa menyiapkan penyewaan lapak gratis selama tiga bulan pertama, serta pendampingan pencatatan keuangan sederhana bagi pedagang baru.\r\n\r\nPasar akan diiringi agenda budaya bergilir tiap pekan, mulai dari pertunjukan musik tradisional hingga klinik pemeriksaan kesehatan gratis.', 'pst4.jpg', 0, '2025-09-06 01:30:00'),
(102, 'Program Beasiswa Shinobi Muda 2026 Resmi Dibuka', 'Pemerintah Desa Konoha membuka pendaftaran Program Beasiswa Shinobi Muda tahun akademik 2026. Beasiswa menanggung biaya pendidikan Akademi Ninja Konoha, seragam, serta tunjangan alat latihan bagi 120 penerima.\r\n\r\nPendaftaran dibuka hingga akhir bulan depan melalui balai desa masing-masing distrik. Syarat utama: warga desa berusia 8 hingga 14 tahun, memiliki rekomendasi kepala distrik, dan mengikuti seleksi fisik dasar.\r\n\r\nKepala Akademi Ninja Konoha menegaskan bahwa seleksi tidak memprioritaskan kemampuan chakra bawaan. "Yang kami cari adalah ketekunan dan rasa tanggung jawab. Kemampuan teknis bisa dilatih," jelasnya.\r\n\r\nPengumuman penerima akan disampaikan melalui papan informasi desa dan kanal resmi Pemerintah Desa Konoha.', 'img1.png', 0, '2025-09-14 02:15:00'),
(103, 'Perbaikan Jembatan Lembah Shinobi Rampung Lebih Cepat', 'Proyek perbaikan Jembatan Lembah Shinobi yang menghubungkan Distrik Uchiha dan Desa Pinggiran Nara resmi selesai dua pekan lebih cepat dari jadwal. Jembatan kini memiliki lebar 9 meter dengan jalur pejalan kaki terpisah.\r\n\r\nKepala Divisi Infrastruktur Desa menyampaikan bahwa percepatan terjadi karena metode kerja bergilir 24 jam tanpa menambah anggaran. "Kami hanya mengubah jadwal, bukan menambah biaya," katanya.\r\n\r\nSelama perbaikan, warga sempat menggunakan jalur alternatif sepanjang 4 kilometer. Pemerintah desa mengucapkan terima kasih atas kesabaran warga selama masa pengerjaan.\r\n\r\nKe depan, jembatan akan dilengkapi lampu penerangan hemat energi yang dijadwalkan terpasang bulan depan.', 'pst1.jpg', 0, '2025-10-02 03:40:00'),
(104, 'Klinik Desa Tambah Layanan Pemeriksaan Ibu dan Anak', 'Klinik Desa Konoha menambah layanan pemeriksaan ibu dan anak setiap hari kerja. Layanan mencakup pemeriksaan kehamilan, imunisasi dasar, serta konsultasi tumbuh kembang anak di bawah lima tahun.\r\n\r\nTim medis menambah dua bidan dan seorang ahli gizi untuk mendukung layanan baru ini. Warga cukup membawa kartu keluarga dan buku kesehatan anak, tanpa biaya.\r\n\r\nKepala Tim Medis Rumah Sakit Konoha menyebut layanan ini sebagai tindak lanjut dari tingginya kunjungan warga di posyandu distrik. "Kami ingin ibu tidak perlu menempuh perjalanan jauh untuk pemeriksaan rutin," ujarnya.\r\n\r\nJadwal layanan: Senin sampai Jumat, 08.00 hingga 14.00, di gedung klinik desa lantai satu.', 'pst2.jpg', 1, '2025-10-18 01:05:00'),
(105, 'Pelatihan Tanggap Bencana untuk Relawan Distrik Digelar Tiga Hari', 'Divisi Keamanan Desa menggelar pelatihan tanggap bencana bagi 90 relawan dari lima distrik. Pelatihan berlangsung tiga hari di aula markas PSK dan mencakup simulasi evakuasi, pertolongan pertama, serta penyusunan dapur umum.\r\n\r\nInstruktur dari Tim Medis Rumah Sakit Konoha menekankan pentingnya urutan prioritas saat evakuasi. "Menyelamatkan banyak orang dimulai dari menyelamatkan diri sendiri dengan tenang," pesan instruktur.\r\n\r\nPemerintah desa akan menetapkan relawan terlatih sebagai penanggung jawab posko di setiap distrik, lengkap dengan peta jalur evakuasi baru.\r\n\r\nMasyarakat dapat memantau jadwal simulasi berikutnya di papan pengumuman balai desa.', 'pst5.jpg', 0, '2025-11-05 00:45:00'),
(106, 'Festival Budaya Daun Digelar Akhir Bulan Ini', 'Festival Budaya Daun kembali digelar akhir bulan ini di lapangan tengah Desa Konoha. Acara tahunan ini menampilkan pertunjukan musik tradisional, pameran kerajinan, serta bazar kuliner warga.\r\n\r\nPanitia menyiapkan panggung utama, area bermain anak, dan ruang pameran hasil karya akademi shinobi. Pengunjung dianjurkan datang menggunakan jalur pejalan kaki karena area parkir akan dibatasi.\r\n\r\nPemerintah desa mengundang seluruh warga untuk hadir dan meramaikan. "Festival ini bukan sekadar hiburan, tapi cara kami menjaga tradisi antargenerasi," ujar panitia.\r\n\r\nAcara berlangsung dua hari dan terbuka untuk umum tanpa tiket masuk.', 'pst3.jpg', 0, '2025-11-12 02:20:00')
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    content = VALUES(content),
    image = VALUES(image),
    featured = VALUES(featured),
    created_at = VALUES(created_at);

-- ---------------------------------------------------------------- galeri
INSERT INTO gallery (id, title, description, image_path, type, created_at) VALUES
(101, 'Pasar Warga Distrik Nara', 'Lapak hasil tani dan kerajinan warga pada pembukaan pasar warga.', 'pst4.jpg', 'photo', '2025-09-06 02:10:00'),
(102, 'Upacara Bulan Dana PSK 2025', 'Warga mengikuti upacara pembukaan Bulan Dana Palang Shinobi Konoha.', 'img3.png', 'photo', '2025-08-08 09:30:00'),
(103, 'Peluncuran SADESHIN', 'Hokage Ketujuh menyampaikan sambutan pada peluncuran program SADESHIN.', 'img1.png', 'photo', '2025-08-16 18:40:00'),
(104, 'Piagam Kehormatan Shinobi Sukarela', 'Penyerahan piagam kepada pendonor darah sukarela warga Konoha.', 'img2.png', 'photo', '2025-07-12 10:20:00'),
(105, 'Jembatan Lembah Shinobi', 'Jembatan penghubung Distrik Uchiha pascaperbaikan.', 'pst1.jpg', 'photo', '2025-10-02 04:05:00'),
(106, 'Senja di Konohagakure', 'Panorama desa dari atap gedung balai warga.', 'pst2.jpg', 'photo', '2025-09-21 09:50:00')
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    description = VALUES(description),
    image_path = VALUES(image_path),
    type = VALUES(type),
    created_at = VALUES(created_at);

-- -------------------------------------------------------------- aspirasi
INSERT INTO feedback (id, name, comment, created_at, status) VALUES
(101, 'Hinata Hyuga', 'Mohon jadwal posyandu di Distrik Hyuga ditambah satu hari lagi, karena banyak ibu bekerja pada hari Sabtu.', '2025-10-21 02:15:00', 'approved'),
(102, 'Rock Lee', 'Lampu penerangan di jalur latihan malam Desa Pinggiran Nara mati sejak pekan lalu. Mohon diperiksa.', '2025-10-27 13:40:00', 'pending'),
(103, 'Kiba Inuzuka', 'Terima kasih, pasar warga sangat membantu. Semoga lapak untuk hasil tani bisa ditambah.', '2025-11-08 05:05:00', 'approved'),
(104, 'Tenten', 'Kotak saran di balai desa sudah penuh. Mohon disediakan kotak tambahan atau kanal daring.', '2025-11-15 07:25:00', 'pending')
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    comment = VALUES(comment),
    created_at = VALUES(created_at);
