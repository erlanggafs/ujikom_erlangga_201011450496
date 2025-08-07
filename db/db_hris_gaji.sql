-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3310
-- Generation Time: Aug 07, 2025 at 07:18 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_hris_gaji`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_gaji`
--

CREATE TABLE `detail_gaji` (
  `id` int NOT NULL,
  `no_ref` varchar(20) DEFAULT NULL,
  `no_ket` int DEFAULT NULL,
  `nominal` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `detail_gaji`
--

INSERT INTO `detail_gaji` (`id`, `no_ref`, `no_ket`, `nominal`) VALUES
(6, 'SG001', 1, '5000000'),
(7, 'SG001', 2, '500000'),
(8, 'SG001', 3, '300000'),
(9, 'SG001', 4, '100000'),
(10, 'SG001', 5, '50000'),
(15, 'SG68944547260f0', 1, '3000000'),
(16, 'SG68944547260f0', 2, '100000'),
(17, 'SG68944547260f0', 3, '200000'),
(18, 'SG68944547260f0', 4, '200000'),
(19, 'SG68944547260f0', 5, '100000'),
(35, 'SG689447e632408', 1, '3500000'),
(36, 'SG689447e632408', 2, '500000'),
(37, 'SG689447e632408', 4, '125000'),
(38, 'SG689447e632408', 5, '50000');

-- --------------------------------------------------------

--
-- Table structure for table `karyawan`
--

CREATE TABLE `karyawan` (
  `kode_karyawan` varchar(10) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `alamat` text,
  `jabatan` varchar(50) DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_rekening` varchar(30) DEFAULT NULL,
  `rek_bank` varchar(50) DEFAULT NULL,
  `id_perusahaan` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `karyawan`
--

INSERT INTO `karyawan` (`kode_karyawan`, `nama`, `alamat`, `jabatan`, `no_telp`, `email`, `no_rekening`, `rek_bank`, `id_perusahaan`) VALUES
('K001', 'Andi Wijaya', 'Jl. Mangga No.12, Jakarta', 'Manager HRD', '081234567890', 'andi.wijaya@erlangga.co.id', '1234567890', 'BCA', 1),
('K002', 'Siti Rahma', 'Jl. Durian No.45, Depok', 'Staff Finance', '081298765432', 'siti.rahma@erlangga.co.id', '2345678901', 'Mandiri', 1),
('KD005', 'Farhan', 'Depok', 'Staff', '02142342525', 'farhan@mail.com', '53453535', 'BNI', 1),
('KD007', 'Harun', 'ciputat', 'staff', '0813534535', 'haruna@gmail.com', '5325251', 'BNI', 4),
('KD008', 'Erlangga F', 'Pinang', 'Lead Engineer', '083423422', 'erlang@gmail.com', '512314', 'BRI', 1);

-- --------------------------------------------------------

--
-- Table structure for table `keterangan_gaji`
--

CREATE TABLE `keterangan_gaji` (
  `no` int NOT NULL,
  `keterangan` text,
  `debitcredit` enum('debit','credit') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `keterangan_gaji`
--

INSERT INTO `keterangan_gaji` (`no`, `keterangan`, `debitcredit`) VALUES
(1, 'Gaji Pokok', 'debit'),
(2, 'Tunjangan Transport', 'debit'),
(3, 'Tunjangan Makan', 'debit'),
(4, 'BPJS Kesehatan', 'credit'),
(5, 'Potongan Absensi', 'credit');

-- --------------------------------------------------------

--
-- Table structure for table `level`
--

CREATE TABLE `level` (
  `id_level` int NOT NULL,
  `level` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `level`
--

INSERT INTO `level` (`id_level`, `level`) VALUES
(1, 'Manajer'),
(2, 'Petugas');

-- --------------------------------------------------------

--
-- Table structure for table `perusahaan`
--

CREATE TABLE `perusahaan` (
  `id` int NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `alamat` text,
  `no_telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `perusahaan`
--

INSERT INTO `perusahaan` (`id`, `nama`, `alamat`, `no_telepon`, `email`) VALUES
(1, 'PT Erlangs Teknologi', 'Jl. Teknologi No.1, Jakarta', '02112345678', 'info@erlangs.co.id'),
(2, 'CV Mitra Digital', 'Jl. Merdeka No.15, Bandung', '02287654321', 'contact@mitradigital.id'),
(3, 'PT Solusi Cerdas', 'Jl. Cerdas No.88, Surabaya', '0311237890', 'admin@solusicerdas.com'),
(4, 'PT Data Nusantara', 'Jl. Informatika No.9, Yogyakarta', '02741234567', 'support@datanusantara.co.id'),
(7, 'IMA Nitrologi', 'Jl. Boulevard Ubud 2, Tangerang kota', '0215345345', 'imatech@ima.co.id');

-- --------------------------------------------------------

--
-- Table structure for table `petugas`
--

CREATE TABLE `petugas` (
  `id_user` int NOT NULL,
  `nama_user` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `petugas`
--

INSERT INTO `petugas` (`id_user`, `nama_user`, `username`, `password`, `level`) VALUES
(1, 'Admin Aplikasi', 'admin', '$2y$10$V1QBh5TTTKqdLg3bIbLdKegjQgQqvJBBDZJQRaf.ZNTCQe1P/0zM.', 2),
(2, 'Petugas Lapangan', 'petugas', '$2y$10$xijq84fPGOQS.W4ozu7TUuU0GFHLm9hO/ZAFAbAqfIhZvZBjRo5ji', 2),
(3, 'jaya indira', 'jaya', '$2y$10$kxh9PBdz7BUknYajGBGBaOS6mUhBOdUi90Qqe07Rb.MqJnCFSIxW.', 2),
(4, 'ucuy', 'ucuy', '$2y$10$2.MaVLW.t0lgLoEkSFfwXOJKgwfYndJfw7er0lLPh56WEnaoh6XhW', 2);

-- --------------------------------------------------------

--
-- Table structure for table `slip_gaji`
--

CREATE TABLE `slip_gaji` (
  `no_ref` varchar(20) NOT NULL,
  `tgl` date DEFAULT NULL,
  `total_gaji` double DEFAULT NULL,
  `kode_karyawan` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `slip_gaji`
--

INSERT INTO `slip_gaji` (`no_ref`, `tgl`, `total_gaji`, `kode_karyawan`) VALUES
('SG001', '2025-08-01', NULL, 'K001'),
('SG68944547260f0', '2025-08-07', 3000000, 'KD005'),
('SG689447e632408', '2025-08-07', 3825000, 'KD007');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_gaji`
--
ALTER TABLE `detail_gaji`
  ADD PRIMARY KEY (`id`),
  ADD KEY `no_ref` (`no_ref`),
  ADD KEY `no_ket` (`no_ket`);

--
-- Indexes for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`kode_karyawan`),
  ADD KEY `id_perusahaan` (`id_perusahaan`);

--
-- Indexes for table `keterangan_gaji`
--
ALTER TABLE `keterangan_gaji`
  ADD PRIMARY KEY (`no`);

--
-- Indexes for table `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`id_level`);

--
-- Indexes for table `perusahaan`
--
ALTER TABLE `perusahaan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `level` (`level`);

--
-- Indexes for table `slip_gaji`
--
ALTER TABLE `slip_gaji`
  ADD PRIMARY KEY (`no_ref`),
  ADD KEY `kode_karyawan` (`kode_karyawan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_gaji`
--
ALTER TABLE `detail_gaji`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `keterangan_gaji`
--
ALTER TABLE `keterangan_gaji`
  MODIFY `no` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `level`
--
ALTER TABLE `level`
  MODIFY `id_level` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `perusahaan`
--
ALTER TABLE `perusahaan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `petugas`
--
ALTER TABLE `petugas`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_gaji`
--
ALTER TABLE `detail_gaji`
  ADD CONSTRAINT `detail_gaji_ibfk_1` FOREIGN KEY (`no_ref`) REFERENCES `slip_gaji` (`no_ref`),
  ADD CONSTRAINT `detail_gaji_ibfk_2` FOREIGN KEY (`no_ket`) REFERENCES `keterangan_gaji` (`no`);

--
-- Constraints for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `karyawan_ibfk_1` FOREIGN KEY (`id_perusahaan`) REFERENCES `perusahaan` (`id`);

--
-- Constraints for table `petugas`
--
ALTER TABLE `petugas`
  ADD CONSTRAINT `petugas_ibfk_1` FOREIGN KEY (`level`) REFERENCES `level` (`id_level`);

--
-- Constraints for table `slip_gaji`
--
ALTER TABLE `slip_gaji`
  ADD CONSTRAINT `slip_gaji_ibfk_1` FOREIGN KEY (`kode_karyawan`) REFERENCES `karyawan` (`kode_karyawan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
