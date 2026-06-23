-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 23, 2026 at 01:25 AM
-- Server version: 8.0.30
-- PHP Version: 8.5.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_uas_pbo_trpl1b_mirzawildanmusyarif`
--

-- --------------------------------------------------------

--
-- Table structure for table `tabel_karyawan`
--

CREATE TABLE `tabel_karyawan` (
  `id_karyawan` int NOT NULL,
  `nama_karyawan` varchar(100) NOT NULL,
  `departemen` varchar(100) NOT NULL,
  `hari_kerja_masuk` int NOT NULL,
  `gaji_dasar_per_hari` int NOT NULL,
  `jenis_karyawan` enum('Tetap','Kontrak','Magang') NOT NULL,
  `durasi_kontrak_bulan` int DEFAULT NULL,
  `agensi_penyalur` varchar(100) DEFAULT NULL,
  `tunjangan_kesehatan` int DEFAULT NULL,
  `opsi_saham_id` varchar(50) DEFAULT NULL,
  `uang_saku_bulanan` int DEFAULT NULL,
  `sertifikat_kampus_merdeka` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tabel_karyawan`
--

INSERT INTO `tabel_karyawan` (`id_karyawan`, `nama_karyawan`, `departemen`, `hari_kerja_masuk`, `gaji_dasar_per_hari`, `jenis_karyawan`, `durasi_kontrak_bulan`, `agensi_penyalur`, `tunjangan_kesehatan`, `opsi_saham_id`, `uang_saku_bulanan`, `sertifikat_kampus_merdeka`) VALUES
(1, 'Andi Wijaya', 'Finance', 22, 250000, 'Tetap', NULL, NULL, 500000, 'SHM-001', NULL, NULL),
(2, 'Siti Aminah', 'HRD', 24, 200000, 'Tetap', NULL, NULL, 450000, 'SHM-002', NULL, NULL),
(3, 'Putri Zizatun', 'Marketing', 20, 220000, 'Tetap', NULL, NULL, 400000, 'SHM-003', NULL, NULL),
(4, 'Budi Santoso', 'IT', 25, 300000, 'Tetap', NULL, NULL, 600000, 'SHM-004', NULL, NULL),
(5, 'Dewi Lestari', 'Operations', 23, 180000, 'Tetap', NULL, NULL, 350000, 'SHM-005', NULL, NULL),
(6, 'Fajar Nugraha', 'IT', 21, 280000, 'Tetap', NULL, NULL, 550000, 'SHM-006', NULL, NULL),
(7, 'Reza Rahadian', 'Finance', 24, 260000, 'Tetap', NULL, NULL, 500000, 'SHM-007', NULL, NULL),
(8, 'Zidan', 'Operations', 24, 150000, 'Kontrak', 12, 'PT Karya Bersama', NULL, NULL, NULL, NULL),
(9, 'Rina Nose', 'HRD', 22, 140000, 'Kontrak', 6, 'PT SDM Unggul', NULL, NULL, NULL, NULL),
(10, 'Ahmad Dahlan', 'IT', 20, 180000, 'Kontrak', 12, 'PT Tech Indo', NULL, NULL, NULL, NULL),
(11, 'Maya Septha', 'Finance', 21, 160000, 'Kontrak', 6, 'PT Solusi Keuangan', NULL, NULL, NULL, NULL),
(12, 'Joko Anwar', 'Marketing', 25, 170000, 'Kontrak', 12, 'PT Karya Bersama', NULL, NULL, NULL, NULL),
(13, 'Kevin Julio', 'Operations', 23, 150000, 'Kontrak', 6, 'PT Outsourcing Jaya', NULL, NULL, NULL, NULL),
(14, 'Jessica Mila', 'IT', 22, 180000, 'Kontrak', 12, 'PT Tech Indo', NULL, NULL, NULL, NULL),
(15, 'Mirza Wildan Musyarif', 'IT', 20, 50000, 'Magang', NULL, NULL, NULL, NULL, 1500000, 'Sertifikat MSIB Batch 6'),
(16, 'Iqbaal Ramadhan', 'Marketing', 18, 45000, 'Magang', NULL, NULL, NULL, NULL, 1200000, 'Belum Ada'),
(17, 'Prilly Latuconsina', 'HRD', 21, 40000, 'Magang', NULL, NULL, NULL, NULL, 1000000, 'Sertifikat Kampus Merdeka'),
(18, 'Aliando Syarief', 'Finance', 22, 50000, 'Magang', NULL, NULL, NULL, NULL, 1500000, 'Sertifikat MSIB Batch 6'),
(19, 'Vanesha Prescilla', 'Operations', 19, 45000, 'Magang', NULL, NULL, NULL, NULL, 1200000, 'Belum Ada'),
(20, 'Angga Yunanda', 'IT', 20, 50000, 'Magang', NULL, NULL, NULL, NULL, 1500000, 'Sertifikat Kampus Merdeka');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tabel_karyawan`
--
ALTER TABLE `tabel_karyawan`
  ADD PRIMARY KEY (`id_karyawan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tabel_karyawan`
--
ALTER TABLE `tabel_karyawan`
  MODIFY `id_karyawan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
