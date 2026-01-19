-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 19, 2026 at 01:13 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kost`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `nama_lengkap`, `email`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@kost.com', '2025-11-17 09:30:05');

-- --------------------------------------------------------

--
-- Table structure for table `kost_data`
--

CREATE TABLE `kost_data` (
  `id` int NOT NULL,
  `nama_kost` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `tipe_kost` varchar(100) NOT NULL,
  `harga_normal` decimal(12,2) NOT NULL,
  `harga_promo` decimal(12,2) NOT NULL,
  `kamar_tersedia` int NOT NULL,
  `total_kamar` int NOT NULL,
  `durasi_sewa` varchar(100) NOT NULL,
  `kapasitas` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `fasilitas_kamar` text NOT NULL,
  `fasilitas_bersama` text NOT NULL,
  `peraturan_kost` text NOT NULL,
  `nama_pemilik` varchar(255) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `jam_respon` varchar(100) NOT NULL,
  `promo_berlaku_hingga` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `gambar_utama` varchar(255) DEFAULT 'default.jpg',
  `galeri` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kost_data`
--

INSERT INTO `kost_data` (`id`, `nama_kost`, `alamat`, `tipe_kost`, `harga_normal`, `harga_promo`, `kamar_tersedia`, `total_kamar`, `durasi_sewa`, `kapasitas`, `deskripsi`, `fasilitas_kamar`, `fasilitas_bersama`, `peraturan_kost`, `nama_pemilik`, `telepon`, `email`, `jam_respon`, `promo_berlaku_hingga`, `created_at`, `updated_at`, `gambar_utama`, `galeri`) VALUES
(7, 'Testing Kost A-1', 'Malang kota simpang kepuh', 'Putra (Khusus laki-laki)', 1800000.00, 1440000.00, 3, 15, 'Minimal 6 bulan', '1 orang/kamar', 'Kos dengan harga murah', 'WIFI, TV, Kamar Mandi Dalam, Lemari, AC, Kursi Kamar', 'Dapur Bersama, Parkir Motor, Air Minum Galon, Kebersihan Rutin, Ruang Tamu, Mesin Cuci, Security CCTV, Area Nyaman', 'Dilarang membawa tamu masuk ke kamar\r\nTamu hanya diperbolehkan di ruang tamu hingga pukul 21.00\r\nTidak boleh membawa hewan peliharaan\r\nJam malam pukul 23.00 (pintu kost dikunci)\r\nDilarang mengadakan pesta di dalam kamar', 'Bapak Budi Santoso', '081234567890', 'budi.santoso@example.com', '08.00 - 21.00 WIB', '2023-10-30', '2026-01-17 15:40:12', '2026-01-17 15:40:12', 'kost-110.jpg', '[\"kost-102.jpg\",\"kost-107.jpg\",\"kost-104.jpg\",\"kost-102.jpg\",\"kost-102.jpg\",\"kost-105.jpg\"]');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `kost_data`
--
ALTER TABLE `kost_data`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kost_data`
--
ALTER TABLE `kost_data`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
