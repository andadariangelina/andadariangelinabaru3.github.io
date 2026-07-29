-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 29 Jul 2026 pada 03.01
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `locker_smart`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `locker`
--

CREATE TABLE `locker` (
  `id` int(11) NOT NULL,
  `locker_id` varchar(10) DEFAULT NULL,
  `status` enum('kosong','berisi') DEFAULT NULL,
  `led_status` enum('hijau','merah') DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `qr_token` varchar(100) DEFAULT NULL,
  `expired_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `locker`
--

INSERT INTO `locker` (`id`, `locker_id`, `status`, `led_status`, `updated_at`, `qr_token`, `expired_at`) VALUES
(1, 'L01', 'berisi', 'merah', '2026-07-03 14:39:54', 'TEST123', NULL),
(2, 'L02', 'berisi', 'merah', '2026-07-12 11:00:20', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_kurir`
--

CREATE TABLE `log_kurir` (
  `id_log` int(11) NOT NULL,
  `id_sewa` int(11) NOT NULL,
  `plat_nomor` varchar(50) NOT NULL,
  `foto_bukti` varchar(255) NOT NULL,
  `waktu_ambil` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `log_kurir`
--

INSERT INTO `log_kurir` (`id_log`, `id_sewa`, `plat_nomor`, `foto_bukti`, `waktu_ambil`) VALUES
(1, 23, 'B 1234 XYZ', '09062026112914_01.jpeg', '2026-06-09 17:29:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penyewaan`
--

CREATE TABLE `penyewaan` (
  `id_sewa` int(11) NOT NULL,
  `id_lokasi` int(11) DEFAULT NULL,
  `nomor_locker` varchar(10) DEFAULT NULL,
  `nama_user` varchar(100) DEFAULT NULL,
  `email_user` varchar(100) DEFAULT NULL,
  `waktu_sewa` timestamp NOT NULL DEFAULT current_timestamp(),
  `nama_pengirim` varchar(100) DEFAULT NULL,
  `kontak_pengirim` varchar(50) DEFAULT NULL,
  `nama_penerima` varchar(100) DEFAULT NULL,
  `kontak_penerima` varchar(50) DEFAULT NULL,
  `jenis_barang` varchar(50) DEFAULT NULL,
  `durasi_penyimpanan` varchar(20) DEFAULT NULL,
  `deskripsi_barang` text DEFAULT NULL,
  `foto_barang` varchar(255) DEFAULT NULL,
  `total_harga` int(11) NOT NULL,
  `password_loker` varchar(12) NOT NULL,
  `angka_durasi` int(11) DEFAULT NULL,
  `satuan_durasi` varchar(20) DEFAULT NULL,
  `status_pembayaran` varchar(50) DEFAULT 'Belum Bayar',
  `metode_pembayaran` varchar(50) DEFAULT '-'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penyewaan`
--

INSERT INTO `penyewaan` (`id_sewa`, `id_lokasi`, `nomor_locker`, `nama_user`, `email_user`, `waktu_sewa`, `nama_pengirim`, `kontak_pengirim`, `nama_penerima`, `kontak_penerima`, `jenis_barang`, `durasi_penyimpanan`, `deskripsi_barang`, `foto_barang`, `total_harga`, `password_loker`, `angka_durasi`, `satuan_durasi`, `status_pembayaran`, `metode_pembayaran`) VALUES
(1, 6, '', '', '', '2026-05-09 15:00:29', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(2, 6, '', '', '', '2026-05-09 15:32:54', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(3, 6, '03', 'angel', '081327655002', '2026-05-09 15:37:05', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(4, 6, '03', 'angel', '081327655002', '2026-05-09 15:37:42', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(5, 6, '03', 'angel', '081327655002', '2026-05-09 15:38:01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(6, 1, '01', 'angel', '081327655002', '2026-05-11 14:05:57', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(7, 1, '01', 'angel', '081327655002', '2026-05-11 14:10:52', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(8, 7, '01', 'angel', '081327655002', '2026-05-11 15:57:02', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(9, 7, '01', 'angel', '081327655002', '2026-05-11 16:00:09', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(10, 5, '01', 'angel', '081327655002', '2026-05-11 16:15:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(11, 1, '01', 'angel', 'andadariangel@gmail.com', '2026-05-18 14:35:52', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(12, 1, '01', 'angel', 'andadariangel@gmail.com', '2026-05-18 14:40:16', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(13, 1, '01', 'angel', 'andadariangel@gmail.com', '2026-05-18 14:43:18', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(14, 1, '01', 'angel', 'andadariangel@gmail.com', '2026-05-24 14:21:39', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(15, 1, '01', 'angel', 'andadariangel@gmail.com', '2026-05-25 14:09:19', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(16, 1, '01', 'angel', 'andadariangel@gmail.com', '2026-05-25 16:35:02', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(17, 1, '02', 'angel', 'andadariangel@gmail.com', '2026-05-30 14:37:44', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(18, 1, '01', 'angel', 'andadariangel@gmail.com', '2026-06-08 15:39:44', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '', NULL, NULL, 'Belum Bayar', '-'),
(19, 1, '01', 'angel', 'andadariangel@gmail.com', '2026-06-08 15:52:12', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20000, '', NULL, NULL, 'Belum Bayar', '-'),
(20, 1, '02', 'angel', 'andadariangel@gmail.com', '2026-06-08 15:52:50', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 15000, '', NULL, NULL, 'Belum Bayar', '-'),
(21, 11, '02', 'angel', 'andadariangel@gmail.com', '2026-06-09 07:30:08', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10000, 'YXSAKUZ9', NULL, NULL, 'Belum Bayar', '-'),
(22, 11, '02', 'angel', 'andadariangel@gmail.com', '2026-06-09 07:30:37', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10000, 'V2UBWLGC', NULL, NULL, 'Belum Bayar', '-'),
(23, 6, '01', 'angel', 'andadariangel@gmail.com', '2026-06-09 09:07:42', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20000, 'Angelina564', NULL, NULL, 'Belum Bayar', '-'),
(24, 1, '03', 'angel', 'andadariangel@gmail.com', '2026-06-09 09:40:41', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10000, 'angel123', NULL, NULL, 'Belum Bayar', '-'),
(25, 1, '01', 'angel', '083345678567/ananta@gmail.com', '2026-07-03 14:39:54', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20000, 'ananta123', NULL, NULL, 'Belum Bayar', '-'),
(26, 1, '01', 'angel', '083345678567/ananta@gmail.com', '2026-07-03 14:40:49', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20000, 'ananta123', NULL, NULL, 'Belum Bayar', '-'),
(27, 1, '02', 'angel', 'andadariangel@gmail.com', '2026-07-12 11:00:20', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5000, 'angel123', NULL, NULL, 'Belum Bayar', '-'),
(28, 1, '02', 'angel', 'andadariangel@gmail.com', '2026-07-14 13:45:26', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5000, 'Angel123', NULL, NULL, 'Belum Bayar', '-'),
(29, 1, '02', 'angel', 'andadariangel@gmail.com', '2026-07-14 13:46:07', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5000, 'angel123', NULL, NULL, 'Belum Bayar', '-'),
(30, 1, '02', 'angel', 'andadariangel@gmail.com', '2026-07-17 07:05:39', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5000, 'angel123', NULL, NULL, 'Belum Bayar', '-'),
(31, 1, '02', 'angel', '082445764387/andadariangel@gmail.com', '2026-07-17 07:28:43', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5000, 'angel123', NULL, NULL, 'Belum Bayar', '-'),
(32, 1, '02', 'angel', '082445764387/andadariangel@gmail.com', '2026-07-17 07:36:43', NULL, '08766587558/angelina@gmail.com', 'ananta', NULL, NULL, NULL, NULL, '1784273803_491.jpg', 5000, 'angel123', 1, 'Jam', 'Lunas', 'OVO'),
(33, 1, '02', 'angel', 'andadariangel@gmail.com', '2026-07-17 09:54:07', NULL, '08766587558/angelina@gmail.com', 'ananta', NULL, NULL, NULL, NULL, '1784282047_748.jpg', 5000, 'angel123', 1, 'Jam', 'Lunas', 'DANA'),
(34, 1, '02', 'angel', '083345678567/ananta@gmail.com', '2026-07-17 09:59:49', NULL, '08766587558/angelina@gmail.com', 'ananta', NULL, NULL, NULL, NULL, '1784282389_399.jpeg', 5000, 'angel123', 1, 'Jam', 'Lunas', 'DANA'),
(35, 1, '03', 'angel', '083345678567/ananta@gmail.com', '2026-07-17 10:13:08', NULL, '08766587558/angelina@gmail.com', 'ananta', NULL, NULL, NULL, NULL, '1784283188_352.png', 10000, 'angel123', 2, 'Jam', 'Lunas', 'MANDIRI_VA'),
(36, 1, '02', 'angel', 'andadariangel@gmail.com', '2026-07-19 06:36:29', NULL, '08766587558/angelina@gmail.com', 'ananta', NULL, NULL, NULL, NULL, '1784442989_714.png', 5000, 'angel123', 1, 'Jam', 'Lunas', 'DANA'),
(37, 1, '01', 'angel', 'ananta@gmail.com', '2026-07-24 13:51:44', NULL, 'angel@gmail.com', 'ananta', NULL, NULL, NULL, NULL, '1784901104_664.png', 10000, 'angel123', 1, 'Jam', 'Lunas', 'DANA'),
(38, 1, '01', 'angel', 'ananta@gmail.com', '2026-07-28 12:30:22', NULL, 'angelina@gmail.com', 'ananta', NULL, NULL, NULL, NULL, '1785241822_399.jpg', 10000, 'angel123', 1, 'Jam', 'Lunas', 'DANA'),
(39, 1, '02', 'angel', 'ananta@gmail.com', '2026-07-28 13:12:34', NULL, 'angel@gmail.com', 'ananta', NULL, NULL, NULL, NULL, '1785244354_305.png', 5000, 'angel123', 1, 'Jam', 'Lunas', 'DANA'),
(40, 1, '03', 'angel', 'ananta@gmail.com', '2026-07-28 13:13:45', NULL, 'angel@gmail.com', 'ananta', NULL, NULL, NULL, NULL, '1785244425_108.png', 5000, 'angel123', 1, 'Jam', 'Lunas', 'DANA');

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_transaksi`
--

CREATE TABLE `riwayat_transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_sewa` int(11) NOT NULL,
  `penyewa` varchar(100) NOT NULL,
  `no_loker` varchar(10) NOT NULL,
  `pengirim` varchar(100) NOT NULL,
  `penerima` varchar(100) NOT NULL,
  `durasi` varchar(50) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `waktu_mulai` datetime NOT NULL,
  `waktu_selesai` datetime NOT NULL,
  `waktu_diambil` datetime DEFAULT NULL,
  `waktu` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `riwayat_transaksi`
--

INSERT INTO `riwayat_transaksi` (`id_transaksi`, `id_sewa`, `penyewa`, `no_loker`, `pengirim`, `penerima`, `durasi`, `lokasi`, `waktu_mulai`, `waktu_selesai`, `waktu_diambil`, `waktu`) VALUES
(1, 25, 'angel', 'L01', 'angel', '083345678567/ananta@gmail.com', '2 Jam', 'Lokasi 1', '2026-07-03 22:39:54', '2026-07-04 00:39:54', NULL, '2026-07-03 22:39:54'),
(2, 26, 'angel', 'L01', 'angel', '083345678567/ananta@gmail.com', '2 Jam', 'Lokasi 1', '2026-07-03 22:40:49', '2026-07-04 00:40:49', NULL, '2026-07-03 22:40:49'),
(3, 27, 'angel', 'L02', 'angel', 'andadariangel@gmail.com', '1 Jam', 'Lokasi 1', '2026-07-12 19:00:20', '2026-07-12 20:00:20', NULL, '2026-07-12 19:00:20'),
(4, 28, 'angel', 'L02', 'angel', 'andadariangel@gmail.com', '1 Jam', 'Lokasi 1', '2026-07-14 21:45:26', '2026-07-14 22:45:26', NULL, '2026-07-14 21:45:26'),
(5, 29, 'angel', 'L02', 'angel', 'andadariangel@gmail.com', '1 Jam', 'Lokasi 1', '2026-07-14 21:46:07', '2026-07-14 22:46:07', NULL, '2026-07-14 21:46:07'),
(6, 30, 'angel', 'L02', 'angel', 'andadariangel@gmail.com', '1 Jam', 'Lokasi 1', '2026-07-17 15:05:39', '2026-07-17 16:05:39', NULL, '2026-07-17 15:05:39'),
(7, 31, 'angel', 'L02', 'angel', '082445764387/andadariangel@gmail.com', '1 Jam', 'Lokasi 1', '2026-07-17 15:28:43', '2026-07-17 16:28:43', NULL, '2026-07-17 15:28:43'),
(8, 32, 'angel', 'L02', 'angel', 'ananta', '1 Jam', 'Lokasi 1', '2026-07-17 15:36:43', '2026-07-17 16:36:43', NULL, '2026-07-17 15:36:43'),
(9, 33, 'angel', 'L02', 'angel', 'ananta', '1 Jam', 'Lokasi 1', '2026-07-17 17:54:07', '2026-07-17 18:54:07', NULL, '2026-07-17 17:54:07'),
(10, 34, 'angel', 'L02', 'angel', 'ananta', '1 Jam', 'Lokasi 1', '2026-07-17 17:59:49', '2026-07-17 18:59:49', NULL, '2026-07-17 17:59:49'),
(11, 35, 'angel', 'L03', 'angel', 'ananta', '2 Jam', 'Lokasi 1', '2026-07-17 18:13:08', '2026-07-17 20:13:08', NULL, '2026-07-17 18:13:08'),
(12, 36, 'angel', 'L02', 'angel', 'ananta', '1 Jam', 'Lokasi 1', '2026-07-19 14:36:29', '2026-07-19 15:36:29', NULL, '2026-07-19 14:36:29'),
(13, 37, 'angel', 'L01', 'angel', 'ananta', '1 Jam', 'Lokasi 1', '2026-07-24 21:51:44', '2026-07-24 22:51:44', '2026-07-24 22:02:22', '2026-07-24 21:51:44'),
(14, 38, 'angel', 'L01', 'angel', 'ananta', '1 Jam', 'Lokasi 1', '2026-07-28 20:30:22', '2026-07-28 21:30:22', NULL, '2026-07-28 20:30:22'),
(15, 39, 'angel', 'L02', 'angel', 'ananta', '1 Jam', 'Lokasi 1', '2026-07-28 21:12:34', '2026-07-28 22:12:34', NULL, '2026-07-28 21:12:34'),
(16, 40, 'angel', 'L03', 'angel', 'ananta', '1 Jam', 'Lokasi 1', '2026-07-28 21:13:45', '2026-07-28 22:13:45', NULL, '2026-07-28 21:13:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `status_locker`
--

CREATE TABLE `status_locker` (
  `id_lokasi` int(11) NOT NULL,
  `loker_besar` enum('kosong','terisi') DEFAULT 'kosong',
  `loker_kecil_1` enum('kosong','terisi') DEFAULT 'kosong',
  `loker_kecil_2` enum('kosong','terisi') DEFAULT 'kosong'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `status_locker`
--

INSERT INTO `status_locker` (`id_lokasi`, `loker_besar`, `loker_kecil_1`, `loker_kecil_2`) VALUES
(1, 'kosong', 'kosong', 'kosong'),
(2, 'kosong', 'kosong', 'kosong'),
(3, 'kosong', 'kosong', 'kosong'),
(4, 'kosong', 'kosong', 'kosong'),
(5, 'kosong', 'kosong', 'kosong'),
(6, 'kosong', 'kosong', 'kosong'),
(7, 'kosong', 'kosong', 'kosong'),
(8, 'kosong', 'kosong', 'kosong'),
(9, 'kosong', 'kosong', 'kosong'),
(10, 'kosong', 'kosong', 'kosong'),
(11, 'kosong', 'kosong', 'kosong'),
(12, 'kosong', 'kosong', 'kosong');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `role` varchar(20) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama`, `no_hp`, `email`, `alamat`, `role`) VALUES
(1, 'admin', 'admin123', 'Super Admin Locker', '081234567890', 'admin@smartlocker.id', 'Kantor Pusat Smart Locker', 'admin'),
(2, 'angel', 'angel123', 'Angelina Andadari', '081325044697', 'andadariangel@gmail.com', 'Jl Pratama gang lumba-lumba no 12', 'user'),
(3, 'ananta', 'ananta123', 'Ananta Putra', '081987654321', 'ananta@gmail.com', 'Kuta Selatan, Bali', 'user'),
(4, 'gussan', 'gussan123', 'Gussan Wibawa', '087654321098', 'gussan@gmail.com', 'Denpasar, Bali', 'user'),
(5, 'santia', 'santia123', 'agus santia', '097866708456', 'agussantia@gmail.com', 'jalan rambutan', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `locker`
--
ALTER TABLE `locker`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `log_kurir`
--
ALTER TABLE `log_kurir`
  ADD PRIMARY KEY (`id_log`);

--
-- Indeks untuk tabel `penyewaan`
--
ALTER TABLE `penyewaan`
  ADD PRIMARY KEY (`id_sewa`);

--
-- Indeks untuk tabel `riwayat_transaksi`
--
ALTER TABLE `riwayat_transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- Indeks untuk tabel `status_locker`
--
ALTER TABLE `status_locker`
  ADD PRIMARY KEY (`id_lokasi`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `locker`
--
ALTER TABLE `locker`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `log_kurir`
--
ALTER TABLE `log_kurir`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `penyewaan`
--
ALTER TABLE `penyewaan`
  MODIFY `id_sewa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `riwayat_transaksi`
--
ALTER TABLE `riwayat_transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
