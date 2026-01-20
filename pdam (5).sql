-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 20, 2026 at 04:49 AM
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
-- Database: `pdam`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '827ccb0eea8a706c4c34a16891f84e7b');

-- --------------------------------------------------------

--
-- Table structure for table `arsip_dokumen`
--

CREATE TABLE `arsip_dokumen` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `nama_dokumen` varchar(255) NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `tanggal_upload` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `arsip_dokumen`
--

INSERT INTO `arsip_dokumen` (`id`, `kategori_id`, `nama_dokumen`, `file_path`, `tanggal_upload`) VALUES
(80, 30, 'Dokumen 1', 'uploads/30/slot_1_Screenshot 2025-08-12 075957.png', '2026-01-14 16:06:11');

-- --------------------------------------------------------

--
-- Table structure for table `arsip_kategori`
--

CREATE TABLE `arsip_kategori` (
  `id` int(11) NOT NULL,
  `judul_arsip` varchar(255) NOT NULL,
  `jumlah_slot` int(11) NOT NULL,
  `tanggal_dibuat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `arsip_kategori`
--

INSERT INTO `arsip_kategori` (`id`, `judul_arsip`, `jumlah_slot`, `tanggal_dibuat`) VALUES
(30, 'Administrasi & Umum', 100, '2026-01-14 16:05:57'),
(31, 'Operasional PDAM', 450, '2026-01-14 16:06:36');

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` int(11) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `nomor_seri` varchar(50) NOT NULL,
  `jenis_barang` varchar(100) NOT NULL,
  `tanggal_terpasang` date NOT NULL,
  `tempat_terpasang` varchar(150) NOT NULL,
  `kondisi` varchar(50) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `nama_barang`, `nomor_seri`, `jenis_barang`, `tanggal_terpasang`, `tempat_terpasang`, `kondisi`, `keterangan`, `gambar`) VALUES
(27, 'Meter Air 1/2 Inch', 'MA000123', 'Meter Air Pelanggan', '2025-11-10', 'Sleman', 'Baik', 'Rumah pelanggan aktif', '');

-- --------------------------------------------------------

--
-- Table structure for table `barang_produksi`
--

CREATE TABLE `barang_produksi` (
  `id` int(11) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `nomor_seri` varchar(50) NOT NULL,
  `jenis_barang` varchar(100) NOT NULL,
  `kategori` enum('Perpanelan Produksi','KUA (Kualitas Air)') NOT NULL,
  `tanggal_terpasang` date NOT NULL,
  `tempat_terpasang` varchar(150) NOT NULL,
  `kondisi` varchar(50) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_produksi`
--

INSERT INTO `barang_produksi` (`id`, `nama_barang`, `nomor_seri`, `jenis_barang`, `kategori`, `tanggal_terpasang`, `tempat_terpasang`, `kondisi`, `keterangan`, `gambar`) VALUES
(11, 'Flow Sensor', 'FS0001234', 'Sensor Aliran', 'KUA (Kualitas Air)', '2025-10-14', 'Sleman', 'Baru', 'Belum diuji', '1760408513_1.png'),
(13, 'Water Meter', 'WM0001234', 'Meter Air Digital', 'Perpanelan Produksi', '2025-10-14', 'Sleman', 'Baik', '', '1760410496_Screenshot 2023-07-04 085647.png');

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE `history` (
  `id` int(11) NOT NULL,
  `id_barang` int(11) DEFAULT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `nomor_seri` varchar(50) DEFAULT NULL,
  `jenis_barang` varchar(100) DEFAULT NULL,
  `tanggal_terpasang` date DEFAULT NULL,
  `tempat_terpasang` varchar(150) DEFAULT NULL,
  `kondisi` varchar(50) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `aksi` varchar(50) DEFAULT NULL,
  `tanggal_aksi` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `history`
--

INSERT INTO `history` (`id`, `id_barang`, `nama_barang`, `nomor_seri`, `jenis_barang`, `tanggal_terpasang`, `tempat_terpasang`, `kondisi`, `keterangan`, `gambar`, `aksi`, `tanggal_aksi`) VALUES
(39, 7, 'asee', '324', '432', '2025-09-19', 'godean', 'Baru', 'wrfdfs', '', 'Diganti', '2025-09-17 13:53:13'),
(40, 7, 'roti ', '2314', 'makanan', '0234-03-21', 'pakem', 'Baik', 'rusak', '1758091993_Screenshot 2025-08-26 103140.png', 'Diganti', '2025-09-17 13:54:21'),
(41, 26, 'sound', '432', 'produksi', '4221-03-12', 'kaliurang', 'Baru', 'baru sekali', 'Screenshot 2025-08-14 131612.png', 'Diganti', '2025-09-17 13:57:48'),
(42, 7, 'botol bambu', '123', 'produksi', '0014-12-12', 'minggit', 'Baru', 'baru', 'WIN_20250827_08_44_26_Pro.jpg', 'Diganti', '2025-09-17 14:02:29'),
(43, 24, 'aseyyy', '324', '432', '2025-09-19', 'godean', 'Baik', 'scxzctttt', 'Screenshot 2025-08-12 082904.png', 'Diganti', '2025-09-17 14:13:52'),
(44, 24, 'roti ', '2314', '432', '2025-10-12', 'godean', 'Baru', 'scxzctttt', '1758093232_Screenshot 2025-08-12 102043.png', 'Diganti', '2025-09-17 14:14:00'),
(45, 24, 'roti ', '2314', '432', '2025-10-12', 'godean', 'Baru', 'scxzctttt', '1758093240_Screenshot 2025-08-12 102043.png', 'Diganti', '2025-09-17 14:14:32'),
(46, 24, 'roti ', '2314', '432', '2025-10-12', 'godean', 'Baru', 'scxzctttt', '1758093272_Screenshot 2025-08-12 102043.png', 'Diganti', '2025-09-17 14:20:39');

-- --------------------------------------------------------

--
-- Table structure for table `spl_unit`
--

CREATE TABLE `spl_unit` (
  `id` int(11) NOT NULL,
  `nama_unit` enum('Sleman BNA','Tridadi','Minomartani / Ngaglik','Pakem / Turi','Ngemplak / Bimomartani','Kalasan','Prambanan','Mlati','Nogotirto','Sidomoyo','Gamping','Tambakrejo','Godean') NOT NULL,
  `file_spl` varchar(255) NOT NULL,
  `file_ktp` varchar(255) NOT NULL,
  `file_map` varchar(255) NOT NULL,
  `file_rab` varchar(255) DEFAULT NULL,
  `proses` enum('Permintaan RAB','Terkirim Hublang') DEFAULT 'Permintaan RAB',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `spl_unit`
--

INSERT INTO `spl_unit` (`id`, `nama_unit`, `file_spl`, `file_ktp`, `file_map`, `file_rab`, `proses`, `created_at`) VALUES
(6, 'Mlati', 'uploads/spl/spl_1764749917_3238.png', 'uploads/ktp/ktp_1764749917_3537.png', 'uploads/map/map_1764749917_7642.png', NULL, 'Permintaan RAB', '2025-12-03 08:18:37'),
(7, 'Sleman BNA', 'uploads/spl/spl_1764750070_4694.png', 'uploads/ktp/ktp_1764750070_2096.png', 'uploads/map/map_1764750070_4192.png', 'uploads/rab/rab_1764810388_5235.png', 'Terkirim Hublang', '2025-12-03 08:21:10'),
(10, 'Pakem / Turi', 'uploads/spl/spl_1764826057_4640.png', 'uploads/ktp/ktp_1764826057_1825.png', 'uploads/map/map_1764826057_1945.png', NULL, 'Permintaan RAB', '2025-12-04 05:27:37'),
(11, 'Godean', 'uploads/spl/spl_1764901738_2888.png', 'uploads/ktp/ktp_1764901738_7577.png', 'uploads/map/map_1764901738_1872.png', NULL, 'Permintaan RAB', '2025-12-05 02:28:58');

-- --------------------------------------------------------

--
-- Table structure for table `surat`
--

CREATE TABLE `surat` (
  `id_surat` int(11) NOT NULL,
  `nama_surat` varchar(255) NOT NULL,
  `disposisi_link` text DEFAULT NULL,
  `tgl_masuk` date DEFAULT NULL,
  `tgl_survey` date DEFAULT NULL,
  `jawaban_gambar` varchar(255) DEFAULT NULL,
  `jawaban_rab_nominal` bigint(20) DEFAULT NULL,
  `jawaban_rab_tanggal` date DEFAULT NULL,
  `izin_pengajuan_status` enum('belum','sudah') DEFAULT 'belum',
  `izin_survey_status` enum('belum','sudah') DEFAULT 'belum',
  `izin_revisi_status` enum('belum','sudah') DEFAULT 'belum',
  `izin_terbit_status` enum('belum','sudah') DEFAULT 'belum',
  `hps_gambar` varchar(255) DEFAULT NULL,
  `hps_rab_nominal` bigint(20) DEFAULT NULL,
  `hps_rab_tanggal` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `rilis_status` enum('belum','sudah') DEFAULT 'belum'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat`
--

INSERT INTO `surat` (`id_surat`, `nama_surat`, `disposisi_link`, `tgl_masuk`, `tgl_survey`, `jawaban_gambar`, `jawaban_rab_nominal`, `jawaban_rab_tanggal`, `izin_pengajuan_status`, `izin_survey_status`, `izin_revisi_status`, `izin_terbit_status`, `hps_gambar`, `hps_rab_nominal`, `hps_rab_tanggal`, `created_at`, `rilis_status`) VALUES
(4, 'Permohonan Izin Pipa', 'https://id.wikipedia.org/wiki/Bahlil_Lahadalia', '2026-01-12', '2026-01-09', 'jawaban_1768195598.png', 1500000, '2026-01-21', 'sudah', 'sudah', 'sudah', 'sudah', 'hps_1768194318.png', 2500000, '2026-01-30', '2026-01-12 05:05:18', 'sudah'),
(5, 'Permohonan Izin Galiann', 'https://id.wikipedia.org/wiki/Gibran_Rakabuming_Raka', '2026-01-12', '2026-01-09', 'jawaban_1768197699.png', 1500000, '2026-01-21', 'belum', 'sudah', 'belum', 'belum', 'hps_1768197699.png', 2500000, '2026-01-30', '2026-01-12 06:01:39', 'belum');

-- --------------------------------------------------------

--
-- Table structure for table `tb_riset`
--

CREATE TABLE `tb_riset` (
  `id` int(11) NOT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `tanggal_pengerjaan` date DEFAULT NULL,
  `unit` varchar(100) DEFAULT NULL,
  `cabang` varchar(100) DEFAULT NULL,
  `pekerjaan` text DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `pelaksana` varchar(100) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_riset`
--

INSERT INTO `tb_riset` (`id`, `tanggal_masuk`, `tanggal_pengerjaan`, `unit`, `cabang`, `pekerjaan`, `lokasi`, `pelaksana`, `gambar`, `keterangan`) VALUES
(12, '2025-11-07', '2025-11-11', 'Kalasan', 'Kalasan', 'Pemasangan Pipa ', 'Dusun Klurak Baru', 'Yogi ari sudewo', '1767681382_Pemasangan-pipa-PDAM.jpg', 'Pemasanga Pipa pelanggan baru\r\n'),
(13, '2026-01-14', '2025-11-11', 'Kalasan', 'Kalasan', 'Pemasangan Pipa ', 'Dusun Klurak Baru', 'Yogi ari sudewo', '', 'uuuuuuuuuuuu');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `plain_password` varchar(255) DEFAULT NULL,
  `kategori` enum('Barang Distribusi','Barang Produksi','Arsip','Litbang','Perencanaan','SPL Unit') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `plain_password`, `kategori`, `created_at`) VALUES
(27, 'Arga Seta', '$2y$10$uKCSdaqSbHhTAmoQqAgz9.HyX/7gkyUDk9TZ9KjkSgGj1OjyONrmG', '123', 'Barang Distribusi', '2025-09-01 02:06:59'),
(28, 'Mohammad Hanif', '$2y$10$FJEHDQhuMJGAygMms.3xC.TCxW3ibvPdmI3VleTWSont7PvuRr55S', '123', 'Barang Produksi', '2025-09-01 02:07:12'),
(33, 'Andika Dimas', '$2y$10$yxne1es4RpvQKVY99luuvedxYA7O4046YIAG2onOPIWm2/Bd.ORYG', '123', 'Perencanaan', '2025-10-10 02:52:00'),
(35, 'Putra Pangestu', '$2y$10$SwxgEaWXUCWj2YBHly/PE.f0.8VQ3hVQ4a7jRPemwUg/cOJ3K9wia', '123', 'SPL Unit', '2025-12-03 03:01:28'),
(40, 'Riski Andika', '$2y$10$CShWvBAHAMqgQF.pQpC9NejUV7/mivLhezmNj6MDmaMLwqoLUadi6', '123', 'Litbang', '2026-01-20 03:41:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `arsip_dokumen`
--
ALTER TABLE `arsip_dokumen`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `arsip_kategori`
--
ALTER TABLE `arsip_kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `barang_produksi`
--
ALTER TABLE `barang_produksi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `history`
--
ALTER TABLE `history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `spl_unit`
--
ALTER TABLE `spl_unit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `surat`
--
ALTER TABLE `surat`
  ADD PRIMARY KEY (`id_surat`);

--
-- Indexes for table `tb_riset`
--
ALTER TABLE `tb_riset`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `arsip_dokumen`
--
ALTER TABLE `arsip_dokumen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `arsip_kategori`
--
ALTER TABLE `arsip_kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `barang_produksi`
--
ALTER TABLE `barang_produksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `history`
--
ALTER TABLE `history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `spl_unit`
--
ALTER TABLE `spl_unit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `surat`
--
ALTER TABLE `surat`
  MODIFY `id_surat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_riset`
--
ALTER TABLE `tb_riset`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `arsip_dokumen`
--
ALTER TABLE `arsip_dokumen`
  ADD CONSTRAINT `arsip_dokumen_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `arsip_kategori` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
