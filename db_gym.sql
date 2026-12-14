-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20260914.9e4dc5b5f4
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 14, 2026 at 04:01 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_gym`
--

-- --------------------------------------------------------

--
-- Table structure for table `member`
--
CREATE TABLE `member` (
  `id_member` int NOT NULL,
  `id_pelanggan` int NOT NULL,
  `jenis_paket` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_berakhir` date NOT NULL,
  `status_member` enum('Aktif','Nonaktif','Kedaluwarsa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`id_member`, `id_pelanggan`, `jenis_paket`, `tanggal_mulai`, `tanggal_berakhir`, `status_member`) VALUES
(1, 1, 'Paket Bulanan (1 Bulan)', '2026-12-01', '2027-01-01', 'Aktif'),
(2, 2, 'Paket 3 Bulan', '2026-11-15', '2027-02-15', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--
CREATE TABLE `pelanggan` (
  `id_pelanggan` int NOT NULL,
  `nama_pelanggan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telepon` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kunjungan` enum('Harian','Member') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Harian',
  `tanggal_daftar` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `no_telepon`, `jenis_kunjungan`, `tanggal_daftar`) VALUES
(1, 'Budi Santoso', '081234567890', 'Member', '2026-11-01'),
(2, 'Siti Aminah', '082198765432', 'Member', '2026-11-15'),
(3, 'Rizky Pratama', '085711223344', 'Harian', '2026-12-10');

-- --------------------------------------------------------

--
-- Table structure for table `pt`
--
CREATE TABLE `pt` (
  `id_pt` int NOT NULL,
  `nama_pt` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `spesialisasi` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telepon` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tarif_sesi` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pt`
--

INSERT INTO `pt` (`id_pt`, `nama_pt`, `spesialisasi`, `no_telepon`, `tarif_sesi`) VALUES
(1, 'Coach Dimas', 'Hypertrophy & Bodybuilding', '081355667788', 150000.00),
(2, 'Coach Rina', 'Fat Loss & Conditioning', '081944332211', 125000.00);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--
CREATE TABLE `transaksi` (
  `id_transaksi` int NOT NULL,
  `id_pelanggan` int NOT NULL,
  `id_member` int DEFAULT NULL,
  `id_pt` int DEFAULT NULL,
  `tanggal_transaksi` date NOT NULL,
  `jenis_transaksi` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_bayar` decimal(10,2) NOT NULL,
  `metode_bayar` enum('Tunai','Transfer','QRIS') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tunai'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_pelanggan`, `id_member`, `id_pt`, `tanggal_transaksi`, `jenis_transaksi`, `total_bayar`, `metode_bayar`) VALUES
(1, 1, 1, 1, '2026-12-01', 'Paket Member + PT', 400000.00, 'Transfer'),
(2, 2, 2, NULL, '2026-11-15', 'Perpanjangan Member', 650000.00, 'QRIS'),
(3, 3, NULL, NULL, '2026-12-10', 'Kunjungan Harian', 35000.00, 'Tunai');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`id_member`),
  ADD KEY `fk_member_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `pt`
--
ALTER TABLE `pt`
  ADD PRIMARY KEY (`id_pt`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `fk_transaksi_pelanggan` (`id_pelanggan`),
  ADD KEY `fk_transaksi_member` (`id_member`),
  ADD KEY `fk_transaksi_pt` (`id_pt`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `id_member` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pt`
--
ALTER TABLE `pt`
  MODIFY `id_pt` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `member`
--
ALTER TABLE `member`
  ADD CONSTRAINT `fk_member_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_member` FOREIGN KEY (`id_member`) REFERENCES `member` (`id_member`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaksi_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaksi_pt` FOREIGN KEY (`id_pt`) REFERENCES `pt` (`id_pt`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
