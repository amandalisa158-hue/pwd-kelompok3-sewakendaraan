-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 19, 2026 at 06:33 AM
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
(1, 1, 1, 2, 100000.00, 200000.00),
(2, 2, 2, 2, 150000.00, 300000.00),
(3, 3, 3, 3, 350000.00, 1050000.00),
(4, 4, 4, 2, 300000.00, 600000.00),
(5, 5, 5, 2, 500000.00, 1000000.00);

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
(1, 'Honda Beat', 'Motor', 'H 1234 AB', 100000.00, 'Tersedia'),
(2, 'Yamaha NMAX', 'Motor', 'H 2345 BC', 150000.00, 'Tersedia'),
(3, 'Toyota Avanza', 'Mobil', 'H 3456 CD', 350000.00, 'Tersedia'),
(4, 'Honda Brio', 'Mobil', 'H 4567 DE', 300000.00, 'Tersedia'),
(5, 'Toyota Innova', 'Mobil', 'H 5678 EF', 500000.00, 'Tersedia');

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
(1, 'Andi Pratama', '081234567801', 'Semarang', '330010'),
(2, 'Budi Santoso', '081234567802', 'Ungaran', '330009'),
(3, 'Citra Lestari', '081234567803', 'Purwokerto', '330008'),
(4, 'Dimas Saputra', '081234567804', 'Salatiga', '330007'),
(5, 'Eka Wulandari', '081234567805', 'Kendal', '330006'),
(6, 'Andi Pratama', '081234567801', 'Semarang', '330005'),
(7, 'Budi Santoso', '081234567802', 'Ungaran', '330004'),
(8, 'Citra Lestari', '081234567803', 'Purwokerto', '330003'),
(9, 'Dimas Saputra', '081234567804', 'Salatiga', '330002'),
(10, 'Eka Wulandari', '081234567805', 'Kendal', '330001');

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
(1, 1, '2026-11-03', 'Transfer Bank', 200000.00, 'Lunas'),
(2, 2, '2026-11-07', 'Tunai', 300000.00, 'Lunas'),
(3, 3, '2026-11-13', 'QRIS', 1050000.00, 'Lunas'),
(4, 4, '2026-11-17', 'Transfer Bank', 600000.00, 'Lunas'),
(5, 5, '2026-11-22', 'Tunai', 1000000.00, 'Lunas');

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
(1, 1, '2026-11-01', '2026-11-03', 200000.00, 'Selesai'),
(2, 2, '2026-11-05', '2026-11-07', 300000.00, 'Selesai'),
(3, 3, '2026-11-10', '2026-11-13', 1050000.00, 'Selesai'),
(4, 4, '2026-11-15', '2026-11-17', 600000.00, 'Selesai'),
(5, 5, '2026-11-20', '2026-11-22', 1000000.00, 'Selesai');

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
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kendaraan`
--
ALTER TABLE `kendaraan`
  MODIFY `id_kendaraan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `penyewaan`
--
ALTER TABLE `penyewaan`
  MODIFY `id_penyewaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
