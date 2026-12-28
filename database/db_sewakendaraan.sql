-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 28, 2026 at 06:52 AM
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
-- Database: `db_sewakendaraan`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_penyewaan`
--

CREATE TABLE `detail_penyewaan` (
  `id_detail` int(11) NOT NULL,
  `id_penyewaan` int(11) NOT NULL,
  `id_kendaraan` int(11) NOT NULL,
  `lama_sewa` int(11) DEFAULT NULL,
  `harga_per_hari` decimal(12,2) DEFAULT NULL,
  `subtotal` decimal(12,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_penyewaan`
--

INSERT INTO `detail_penyewaan` (`id_detail`, `id_penyewaan`, `id_kendaraan`, `lama_sewa`, `harga_per_hari`, `subtotal`) VALUES
(1, 1, 1, 2, 75000.00, 150000.00),
(2, 1, 2, 2, 100000.00, 200000.00),
(3, 2, 6, 3, 350000.00, 1050000.00),
(4, 2, 1, 3, 75000.00, 225000.00),
(5, 3, 7, 1, 300000.00, 300000.00),
(6, 4, 3, 2, 125000.00, 250000.00),
(7, 5, 8, 2, 325000.00, 650000.00),
(8, 5, 4, 2, 85000.00, 170000.00),
(9, 6, 9, 3, 350000.00, 1050000.00),
(10, 7, 2, 1, 100000.00, 100000.00),
(11, 7, 5, 1, 110000.00, 110000.00),
(12, 8, 10, 3, 500000.00, 1500000.00),
(13, 9, 1, 1, 75000.00, 75000.00),
(14, 10, 6, 3, 350000.00, 1050000.00),
(15, 10, 7, 3, 300000.00, 900000.00);

-- --------------------------------------------------------

--
-- Table structure for table `kendaraan`
--

CREATE TABLE `kendaraan` (
  `id_kendaraan` int(11) NOT NULL,
  `nama_kendaraan` varchar(100) DEFAULT NULL,
  `jenis` enum('Motor','Mobil') DEFAULT NULL,
  `nomor_polisi` varchar(20) DEFAULT NULL,
  `harga_sewa` decimal(12,2) DEFAULT NULL,
  `status` enum('Tersedia','Disewa') DEFAULT 'Tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kendaraan`
--

INSERT INTO `kendaraan` (`id_kendaraan`, `nama_kendaraan`, `jenis`, `nomor_polisi`, `harga_sewa`, `status`) VALUES
(1, 'Honda Beat', 'Motor', 'R 2101 AB', 75000.00, 'Tersedia'),
(2, 'Honda Vario 160', 'Motor', 'R 2102 AB', 100000.00, 'Tersedia'),
(3, 'Yamaha NMAX', 'Motor', 'R 2103 AB', 125000.00, 'Tersedia'),
(4, 'Honda Scoopy', 'Motor', 'R 2104 AB', 85000.00, 'Tersedia'),
(5, 'Yamaha Aerox', 'Motor', 'R 2105 AB', 110000.00, 'Tersedia'),
(6, 'Toyota Avanza', 'Mobil', 'R 1201 CD', 350000.00, 'Tersedia'),
(7, 'Honda Brio', 'Mobil', 'R 1202 CD', 300000.00, 'Tersedia'),
(8, 'Toyota Calya', 'Mobil', 'R 1203 CD', 325000.00, 'Tersedia'),
(9, 'Daihatsu Xenia', 'Mobil', 'R 1204 CD', 350000.00, 'Tersedia'),
(10, 'Toyota Innova', 'Mobil', 'R 1205 CD', 500000.00, 'Tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_identitas` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `no_telepon`, `alamat`, `no_identitas`) VALUES
(1, 'Irena Putri', '081234567801', 'Jl. Merdeka No. 10, Purwokerto', '3302011505010001'),
(2, 'Carmenita Ayu', '081234567802', 'Jl. Jenderal Sudirman No. 25, Banyumas', '3302012005020002'),
(3, 'Ajeng Febria', '081234567803', 'Jl. Gatot Subroto No. 15, Purwokerto', '3302014508030003'),
(4, 'Jevano Arkiel', '081234567804', 'Jl. Dr. Soeparno No. 8, Sokaraja', '3302016009040004'),
(5, 'Eko Saputra', '081234567805', 'Jl. Ahmad Yani No. 12, Purbalingga', '3302011005050005'),
(6, 'Fajar Ramadhan', '081234567806', 'Jl. Overste Isdiman No. 20, Purwokerto', '3302012506060006'),
(7, 'Gita Permatasari', '081234567807', 'Jl. Gerilya No. 18, Cilacap', '3302015007070007'),
(8, 'Hendra Wijaya', '081234567808', 'Jl. Kalibener No. 5, Purwokerto', '3302011208080008'),
(9, 'Intan Maharani', '081234567809', 'Jl. Soekarno Hatta No. 30, Banyumas', '3302015509090009'),
(10, 'Joko Susilo', '081234567810', 'Jl. Komisaris Bambang Suprapto No. 7, Purwokerto', '3302010110100010');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_penyewaan` int(11) DEFAULT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `metode_pembayaran` varchar(30) DEFAULT NULL,
  `jumlah_bayar` decimal(12,2) DEFAULT NULL,
  `status_pembayaran` enum('Belum Lunas','Lunas') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_penyewaan`, `tanggal_bayar`, `metode_pembayaran`, `jumlah_bayar`, `status_pembayaran`) VALUES
(1, 1, '2026-12-20', 'Transfer', 350000.00, 'Lunas'),
(2, 2, '2026-12-21', 'Tunai', 1275000.00, 'Lunas'),
(3, 3, '2026-12-22', 'Transfer', 300000.00, 'Lunas'),
(4, 4, '2026-12-23', 'Tunai', 250000.00, 'Lunas'),
(5, 5, '2026-12-24', 'Transfer', 820000.00, 'Lunas'),
(6, 6, NULL, NULL, 0.00, 'Belum Lunas'),
(7, 7, '2026-12-26', 'Tunai', 210000.00, 'Lunas'),
(8, 8, NULL, NULL, 0.00, 'Belum Lunas'),
(9, 9, NULL, NULL, 0.00, 'Belum Lunas'),
(10, 10, NULL, NULL, 0.00, 'Belum Lunas');

-- --------------------------------------------------------

--
-- Table structure for table `penyewaan`
--

CREATE TABLE `penyewaan` (
  `id_penyewaan` int(11) NOT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  `tanggal_penyewaan` date DEFAULT NULL,
  `tanggal_pengembalian` date DEFAULT NULL,
  `total_biaya` decimal(12,2) DEFAULT 0.00,
  `status_penyewaan` enum('Berjalan','Selesai','Dibatalkan') DEFAULT 'Berjalan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penyewaan`
--

INSERT INTO `penyewaan` (`id_penyewaan`, `id_pelanggan`, `tanggal_penyewaan`, `tanggal_pengembalian`, `total_biaya`, `status_penyewaan`) VALUES
(1, 1, '2026-12-20', '2026-12-22', 350000.00, 'Selesai'),
(2, 2, '2026-12-21', '2026-12-24', 1275000.00, 'Selesai'),
(3, 3, '2026-12-22', '2026-12-23', 300000.00, 'Selesai'),
(4, 4, '2026-12-23', '2026-12-25', 250000.00, 'Selesai'),
(5, 5, '2026-12-24', '2026-12-26', 820000.00, 'Selesai'),
(6, 6, '2026-12-25', '2026-12-28', 1050000.00, 'Berjalan'),
(7, 7, '2026-12-26', '2026-12-27', 210000.00, 'Selesai'),
(8, 8, '2026-12-27', '2026-12-30', 1500000.00, 'Berjalan'),
(9, 9, '2026-12-28', '2026-12-29', 75000.00, 'Berjalan'),
(10, 10, '2026-12-28', '2026-12-31', 1950000.00, 'Berjalan');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','owner') NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`) VALUES
(1, 'admin', '$2y$10$j0aaoSPmVAq4YItiE8hLn.yRakEg1TsK3mcDA.JFEWz5HN8ZxxdSW', 'Administrator', 'admin'),
(2, 'amanda', '$2y$10$3bSa/naTyBRtweB.c8FhS.6htxYbVZ1MquF.RYB1xkfDmvhlXudFC', 'Amanda Lisa Asriningsih', 'admin'),
(3, 'mei', '$2y$10$EOXosxxDjY1rJozerSDh.u4hReDlRvZVaOfchCHzsEOTJFVsAuf6u', 'Mei Andriani', 'admin'),
(4, 'queen', '$2y$10$nRRZ9jPAJD0Y9a.5RsJ0rerL54MuVuSNSI.4A6cVKqy407w8jvnYm', 'Queen Freshtyana', 'admin'),
(5, 'kukuh', '$2y$10$9r.rZawIf9nEMSW6MV20AOtNs1zK9xmHz/dGQZ2Z/UnJln426nGv2', 'Kukuh Muhammad', 'owner');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_penyewaan`
--
ALTER TABLE `detail_penyewaan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_penyewaan` (`id_penyewaan`),
  ADD KEY `id_kendaraan` (`id_kendaraan`);

--
-- Indexes for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`),
  ADD UNIQUE KEY `nomor_polisi` (`nomor_polisi`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `no_identitas` (`no_identitas`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_penyewaan` (`id_penyewaan`);

--
-- Indexes for table `penyewaan`
--
ALTER TABLE `penyewaan`
  ADD PRIMARY KEY (`id_penyewaan`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_penyewaan`
--
ALTER TABLE `detail_penyewaan`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `kendaraan`
--
ALTER TABLE `kendaraan`
  MODIFY `id_kendaraan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `penyewaan`
--
ALTER TABLE `penyewaan`
  MODIFY `id_penyewaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_penyewaan`
--
ALTER TABLE `detail_penyewaan`
  ADD CONSTRAINT `detail_penyewaan_ibfk_1` FOREIGN KEY (`id_penyewaan`) REFERENCES `penyewaan` (`id_penyewaan`),
  ADD CONSTRAINT `detail_penyewaan_ibfk_2` FOREIGN KEY (`id_kendaraan`) REFERENCES `kendaraan` (`id_kendaraan`);

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_penyewaan`) REFERENCES `penyewaan` (`id_penyewaan`);

--
-- Constraints for table `penyewaan`
--
ALTER TABLE `penyewaan`
  ADD CONSTRAINT `penyewaan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
