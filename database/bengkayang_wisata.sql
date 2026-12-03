-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Nov 2026 pada 14.18
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bengkayang_wisata`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `destinasi`
--

CREATE TABLE `destinasi` (
  `id_wisata` int(11) NOT NULL,
  `nama_wisata` varchar(150) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tiket` varchar(255) DEFAULT NULL,
  `rute` text DEFAULT NULL,
  `tipe_kunjungan` varchar(20) DEFAULT NULL,
  `akses_label` varchar(50) DEFAULT NULL,
  `akses_teks` text DEFAULT NULL,
  `paket` text DEFAULT NULL,
  `panduan` text DEFAULT NULL,
  `fasilitas` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `destinasi`
--

INSERT INTO `destinasi` (`id_wisata`, `nama_wisata`, `kategori`, `deskripsi`, `lokasi`, `gambar`, `tiket`, `rute`, `tipe_kunjungan`, `akses_label`, `akses_teks`, `paket`, `panduan`, `fasilitas`) VALUES
(1, 'Pulau Lemukutan', 'Pulau', 'Pulau Lemukutan adalah surga bahari di Kabupaten Bengkayang yang terkenal dengan keindahan terumbu karang dan air laut jernih.', 'Kecamatan Sungai Raya Kepulauan, Kabupaten Bengkayang', 'pulau lemukutan.jpg', 'Kapal Reguler PP: Rp 50.000 - Rp 100.000 / orang.', 'Dari Pontianak menuju pelabuhan Teluk Suak (sekitar 2,5 - 3 jam), lalu naik motor air/speedboat ± 45 menit.', 'paket', 'Penyeberangan', 'Waktu penyeberangan reguler dari Pelabuhan Teluk Suak tersedia pagi pukul 08.00 - 10.00 WIB dan siang pukul 14.00 WIB.', '• Paket Staycation Hemat (2D1N Non-AC): Mulai Rp 250.000 - Rp 350.000/orang (termasuk kapal PP, homestay, & makan 3x).\n• Paket Staycation AC Pantai (2D1N): Mulai Rp 375.000 - Rp 500.000/orang.\n• Paket Combined (3D2M Lemukutan + Randayan): Rp 600.000 - Rp 1.000.000/orang.\n• Sewa Alat Snorkeling + Pelampung: Rp 40.000/orang.', NULL, 'Penginapan/homestay (Fan/AC), warung makan seafood, sewa alat snorkeling, gazebo pantai, fasilitas BBQ, dan toilet umum.'),
(2, 'Pulau Randayan', 'Pulau', 'Pulau Randayan merupakan pulau eksotis dengan hamparan pasir putih bersih, spot ayunan laut kayu, dermaga panjang, serta Randayan Island Resort yang mewah.', 'Kecamatan Sungai Raya Kepulauan, Kabupaten Bengkayang', 'Pulau_Randayan.jpg', 'Penyeberangan Speedboat PP: Rp 100.000 - Rp 150.000 / orang.', 'Berangkat dari Pelabuhan Teluk Suak menggunakan speedboat cepat dengan waktu tempuh sekitar 30 menit.', 'paket', 'Penyeberangan', 'Penyeberangan cepat via Teluk Suak menggunakan speedboat dengan durasi 30 menit perjalanan laut.', '• Paket Villa Kayu (2D1N): Mulai Rp 1.350.000 - Rp 1.980.000/malam.\n• Paket Sunrise Villa: Mulai Rp 1.700.000 - Rp 2.475.000/malam.\n• Snorkeling + Foto Underwater: Rp 150.000/orang.\n• Water Sport (Jetski/Banana Boat): Rp 150.000 - Rp 400.000.', NULL, 'Randayan Island Resort & Villa, spot ayunan kayu tepi pantai, wahana water sport, restoran pantai, dermaga kayu, dan spot diving/snorkeling.'),
(3, 'Riam Berawant', 'Air Terjun', 'Riam Berawant adalah objek wisata air terjun yang menyuguhkan panorama alam pegunungan yang masih sangat asri dan alami.', 'Kecamatan Dawar, Kabupaten Bengkayang', 'riam_berawant.jpg', 'Tiket masuk mandiri Rp 5.000 per orang.', 'Menggunakan kendaraan dari pusat Kabupaten Bengkayang menuju kawasan pedesaan kaki pegunungan.', 'mandiri', 'Akses Jalan', 'Akses jalan dapat ditempuh menggunakan motor atau mobil hingga area parkir desa, dilanjutkan trekking ringan jalan setapak.', NULL, 'Pengunjung dapat datang sendiri secara mandiri (tiket Rp 5.000). Jasa guide lokal opsional Rp 50.000 per rombongan.', 'Area parkir kendaraan, pondok istirahat/gazebo, dan spot pemandian alam.'),
(4, 'Riam Ampang', 'Air Terjun', 'Riam Ampang menawarkan aliran air terjun bertingkat dengan bebatuan alami yang besar di tengah hutan hijau yang menenangkan.', 'Kecamatan Seluas, Kabupaten Bengkayang', 'foto_riam_ampang.jpg', 'Tiket masuk mandiri Rp 5.000 per orang.', 'Perjalanan darat menuju Kecamatan Seluas, dilanjutkan akses jalan pedesaan.', 'mandiri', 'Akses Jalan', 'Akses jalan sangat baik dan mulus, bisa dilalui mobil maupun sepeda motor langsung dekat lokasi.', NULL, 'Dapat dikunjungi secara mandiri dengan tiket Rp 5.000 per orang. Pemandu lokal opsional jika diperlukan.', 'Kawasan hutan alami, area swafoto, dan tempat ganti pakaian.'),
(5, 'Bukit Sepancong', 'Pegunungan', 'Bukit Sepancong terkenal sebagai destinasi \"negeri di atas awan\" dengan panorama matahari terbit yang memukau.', 'Desa Cipta Karya, Kecamatan Sungai Betung, Kabupaten Bengkayang', 'bukit_sepancong.jpg', 'Tiket masuk mandiri Rp 10.000 per orang.', 'Dari kota Bengkayang menuju Desa Cipta Karya, dilanjutkan trekking mendaki bukit.', 'mandiri', 'Akses Jalan', 'Motor dan mobil bisa sampai di kaki bukit Desa Cipta Karya. Selanjutnya dilanjutkan pendakian jalan setapak.', NULL, 'Pendakian mandiri cukup bayar tiket Rp 10.000. Tersedia guide lokal puncak dengan tarif Rp 75.000 - Rp 100.000.', 'Area camping ground, pos pantau sunrise, warung kopi lokal, dan toilet.'),
(6, 'Gunung Bawang', 'Pegunungan', 'Gunung Bawang menawarkan pesona pegunungan megah dengan puncak berlapis empat serta keanekaragaman hayati pedalaman Kalimantan.', 'Kecamatan Luhak, Kabupaten Bengkayang', 'gunung_bawang.jpg', 'Tiket masuk mandiri Rp 15.000 per orang.', 'Dari kota Bengkayang menuju basecamp pendakian kaki Gunung Bawang, dilanjutkan trekking hutan tropis.', 'mandiri', 'Akses Jalan', 'Akses kendaraan dapat mencapai basecamp awal pendakian, lalu dilanjutkan berjalan kaki mendaki.', NULL, 'Registrasi pos pendakian Rp 15.000. Sangat disarankan memakai guide lokal (Rp 100.000 - Rp 150.000 per rombongan).', 'Pos pendaftaran/basecamp, area perkemahan (camping ground), sumber air alami, dan spot foto puncak.'),
(7, 'Gawai Adat Nyobeng', 'Budaya', 'Gawai Adat Nyobeng adalah ritual sakral suku Dayak Bidayuh sebagai wujud syukur atas hasil panen dan penghormatan pada leluhur.', 'Desa Hli Buei, Kecamatan Siding, Kabupaten Bengkayang', 'gawai_adat_nyobeng.jpg', 'Agenda Budaya Tahunan (Terbuka untuk Umum / Gratis).', 'Perjalanan darat dari ibu kota kabupaten menuju Kecamatan Siding hingga rumah adat Desa Hli Buei.', 'mandiri', 'Akses Jalan', 'Akses jalan darat lintas kecamatan dapat ditempuh menggunakan mobil maupun sepeda motor langsung ke lokasi.', NULL, 'Dapat dikunjungi secara gratis dan terbuka untuk umum. Tersedia pemandu adat desa jika ingin penjelasan ritual.', 'Balai adat (Babo), area pementasan seni budaya, dan pemandu wisata adat lokal.'),
(8, 'Kampung Adat Bung Kapuak (Bung Kapor)', 'Budaya', 'Kampung Adat Bung Kapuak adalah pemukiman bersejarah dan pusat kebudayaan suku Dayak Bekati yang dihiasi dengan rumah adat bundar (Baluk) serta jembatan kayu tradisional yang dikelilingi alam asri.', 'Desa Jagoi, Kecamatan Jagoi Babang, Kabupaten Bengkayang', 'Bung_Kapuak.jpg', 'Tiket masuk wisata adat Rp 10.000 per orang.', 'Dari pusat Kabupaten Bengkayang berkendara menuju Kecamatan Jagoi Babang (sekitar 2 jam perjalanan darat).', 'mandiri', 'Akses Jalan', 'Akses jalan darat sangat memadai dan beraspal mulus, mudah dijangkau oleh kendaraan roda dua maupun roda empat.', NULL, 'Dapat dikunjungi secara mandiri dengan tiket masuk Rp 10.000. Jasa pemandu adat lokal tersedia untuk menjelaskan nilai sejarah Bung Kapuak.', 'Rumah adat Baluk, jembatan papan kayu perbatasan, penginapan homestay tradisional, spot foto budaya, dan toilet.');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `destinasi`
--
ALTER TABLE `destinasi`
  ADD PRIMARY KEY (`id_wisata`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `destinasi`
--
ALTER TABLE `destinasi`
  MODIFY `id_wisata` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
