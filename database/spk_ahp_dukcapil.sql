-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 22, 2026 at 09:59 PM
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
-- Database: `spk_ahp_dukcapil`
--

-- --------------------------------------------------------

--
-- Table structure for table `alternatif`
--

CREATE TABLE `alternatif` (
  `id` int(10) UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL COMMENT 'Contoh: A1, A2',
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alternatif`
--

INSERT INTO `alternatif` (`id`, `kode`, `nama`, `deskripsi`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'A1', 'KTP-el', 'Penerbitan dan perpanjangan Kartu Tanda Penduduk elektronik', 1, '2026-07-23 00:48:41', '2026-07-23 00:48:41'),
(2, 'A2', 'Kartu Keluarga', 'Penerbitan dan perubahan Kartu Keluarga', 1, '2026-07-23 00:48:41', '2026-07-23 00:48:41'),
(3, 'A3', 'Akta Kelahiran', 'Pencatatan dan penerbitan akta kelahiran', 1, '2026-07-23 00:48:41', '2026-07-23 00:48:41'),
(4, 'A4', 'Akta Kematian', 'Pencatatan dan penerbitan akta kematian', 1, '2026-07-23 00:48:41', '2026-07-23 00:48:41'),
(5, 'A5', 'Surat Keterangan Pindah', 'Penerbitan surat keterangan pindah penduduk', 1, '2026-07-23 00:48:41', '2026-07-23 00:48:41'),
(6, 'A6', 'makan', '', 1, '2026-07-23 02:07:15', '2026-07-23 02:07:15');

-- --------------------------------------------------------

--
-- Table structure for table `bobot_alternatif`
--

CREATE TABLE `bobot_alternatif` (
  `id` int(10) UNSIGNED NOT NULL,
  `perhitungan_id` int(10) UNSIGNED NOT NULL,
  `kriteria_id` int(10) UNSIGNED NOT NULL,
  `alternatif_id` int(10) UNSIGNED NOT NULL,
  `bobot` decimal(10,6) NOT NULL,
  `cr_alternatif` decimal(10,6) DEFAULT NULL COMMENT 'CR per matriks alternatif',
  `is_konsisten` tinyint(1) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bobot_alternatif`
--

INSERT INTO `bobot_alternatif` (`id`, `perhitungan_id`, `kriteria_id`, `alternatif_id`, `bobot`, `cr_alternatif`, `is_konsisten`, `created_at`) VALUES
(1, 1, 1, 1, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(2, 1, 1, 2, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(3, 1, 1, 3, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(4, 1, 1, 4, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(5, 1, 1, 5, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(6, 1, 2, 1, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(7, 1, 2, 2, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(8, 1, 2, 3, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(9, 1, 2, 4, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(10, 1, 2, 5, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(11, 1, 3, 1, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(12, 1, 3, 2, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(13, 1, 3, 3, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(14, 1, 3, 4, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(15, 1, 3, 5, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(16, 1, 4, 1, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(17, 1, 4, 2, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(18, 1, 4, 3, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(19, 1, 4, 4, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(20, 1, 4, 5, 0.200000, 0.000000, 1, '2026-07-23 00:49:42'),
(21, 5, 1, 1, 0.302166, 1.154589, 1, '2026-07-23 01:45:26'),
(22, 5, 1, 2, 0.306889, 1.154589, 1, '2026-07-23 01:45:26'),
(23, 5, 1, 3, 0.305106, 1.154589, 1, '2026-07-23 01:45:26'),
(24, 5, 1, 4, 0.068937, 1.154589, 1, '2026-07-23 01:45:26'),
(25, 5, 1, 5, 0.016902, 1.154589, 1, '2026-07-23 01:45:26'),
(26, 5, 2, 1, 0.227758, 0.678737, 1, '2026-07-23 01:45:26'),
(27, 5, 2, 2, 0.507098, 0.678737, 1, '2026-07-23 01:45:26'),
(28, 5, 2, 3, 0.157216, 0.678737, 1, '2026-07-23 01:45:26'),
(29, 5, 2, 4, 0.031174, 0.678737, 1, '2026-07-23 01:45:26'),
(30, 5, 2, 5, 0.076753, 0.678737, 1, '2026-07-23 01:45:26'),
(31, 5, 3, 1, 0.154643, 1.511789, 1, '2026-07-23 01:45:26'),
(32, 5, 3, 2, 0.340745, 1.511789, 1, '2026-07-23 01:45:26'),
(33, 5, 3, 3, 0.261539, 1.511789, 1, '2026-07-23 01:45:26'),
(34, 5, 3, 4, 0.015499, 1.511789, 1, '2026-07-23 01:45:26'),
(35, 5, 3, 5, 0.227574, 1.511789, 1, '2026-07-23 01:45:26'),
(36, 5, 4, 1, 0.151760, 0.584123, 1, '2026-07-23 01:45:26'),
(37, 5, 4, 2, 0.500072, 0.584123, 1, '2026-07-23 01:45:26'),
(38, 5, 4, 3, 0.243343, 0.584123, 1, '2026-07-23 01:45:26'),
(39, 5, 4, 4, 0.073165, 0.584123, 1, '2026-07-23 01:45:26'),
(40, 5, 4, 5, 0.031662, 0.584123, 1, '2026-07-23 01:45:26'),
(61, 6, 1, 1, 0.303622, 1.135766, 1, '2026-07-23 02:00:48'),
(62, 6, 1, 2, 0.308567, 1.135766, 1, '2026-07-23 02:00:48'),
(63, 6, 1, 3, 0.306562, 1.135766, 1, '2026-07-23 02:00:48'),
(64, 6, 1, 4, 0.063985, 1.135766, 1, '2026-07-23 02:00:48'),
(65, 6, 1, 5, 0.017264, 1.135766, 1, '2026-07-23 02:00:48'),
(66, 6, 2, 1, 0.227758, 0.678737, 1, '2026-07-23 02:00:48'),
(67, 6, 2, 2, 0.507098, 0.678737, 1, '2026-07-23 02:00:48'),
(68, 6, 2, 3, 0.157216, 0.678737, 1, '2026-07-23 02:00:48'),
(69, 6, 2, 4, 0.031174, 0.678737, 1, '2026-07-23 02:00:48'),
(70, 6, 2, 5, 0.076753, 0.678737, 1, '2026-07-23 02:00:48'),
(71, 6, 3, 1, 0.154643, 1.511789, 1, '2026-07-23 02:00:48'),
(72, 6, 3, 2, 0.340745, 1.511789, 1, '2026-07-23 02:00:48'),
(73, 6, 3, 3, 0.261539, 1.511789, 1, '2026-07-23 02:00:48'),
(74, 6, 3, 4, 0.015499, 1.511789, 1, '2026-07-23 02:00:48'),
(75, 6, 3, 5, 0.227574, 1.511789, 1, '2026-07-23 02:00:48'),
(76, 6, 4, 1, 0.151760, 0.584123, 1, '2026-07-23 02:00:48'),
(77, 6, 4, 2, 0.500072, 0.584123, 1, '2026-07-23 02:00:48'),
(78, 6, 4, 3, 0.243343, 0.584123, 1, '2026-07-23 02:00:48'),
(79, 6, 4, 4, 0.073165, 0.584123, 1, '2026-07-23 02:00:48'),
(80, 6, 4, 5, 0.031662, 0.584123, 1, '2026-07-23 02:00:48');

-- --------------------------------------------------------

--
-- Table structure for table `bobot_kriteria`
--

CREATE TABLE `bobot_kriteria` (
  `id` int(10) UNSIGNED NOT NULL,
  `perhitungan_id` int(10) UNSIGNED NOT NULL,
  `kriteria_id` int(10) UNSIGNED NOT NULL,
  `bobot` decimal(10,6) NOT NULL COMMENT 'Priority vector / bobot normal',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bobot_kriteria`
--

INSERT INTO `bobot_kriteria` (`id`, `perhitungan_id`, `kriteria_id`, `bobot`, `created_at`) VALUES
(1, 1, 1, 0.296429, '2026-07-23 00:49:29'),
(2, 1, 2, 0.210714, '2026-07-23 00:49:29'),
(3, 1, 3, 0.246429, '2026-07-23 00:49:29'),
(4, 1, 4, 0.246429, '2026-07-23 00:49:29'),
(9, 4, 1, 0.547851, '2026-07-23 01:14:52'),
(10, 4, 2, 0.283141, '2026-07-23 01:14:52'),
(11, 4, 3, 0.116897, '2026-07-23 01:14:52'),
(12, 4, 4, 0.052111, '2026-07-23 01:14:52'),
(13, 5, 1, 0.250000, '2026-07-23 01:23:46'),
(14, 5, 2, 0.250000, '2026-07-23 01:23:46'),
(15, 5, 3, 0.250000, '2026-07-23 01:23:46'),
(16, 5, 4, 0.250000, '2026-07-23 01:23:46'),
(21, 6, 1, 0.547851, '2026-07-23 01:58:36'),
(22, 6, 2, 0.283141, '2026-07-23 01:58:36'),
(23, 6, 3, 0.116897, '2026-07-23 01:58:36'),
(24, 6, 4, 0.052111, '2026-07-23 01:58:36');

-- --------------------------------------------------------

--
-- Table structure for table `hasil_ranking`
--

CREATE TABLE `hasil_ranking` (
  `id` int(10) UNSIGNED NOT NULL,
  `perhitungan_id` int(10) UNSIGNED NOT NULL,
  `alternatif_id` int(10) UNSIGNED NOT NULL,
  `skor_akhir` decimal(10,6) NOT NULL,
  `ranking` int(10) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hasil_ranking`
--

INSERT INTO `hasil_ranking` (`id`, `perhitungan_id`, `alternatif_id`, `skor_akhir`, `ranking`, `created_at`) VALUES
(1, 1, 1, 0.200000, 1, '2026-07-23 00:49:48'),
(2, 1, 2, 0.200000, 2, '2026-07-23 00:49:48'),
(3, 1, 3, 0.200000, 3, '2026-07-23 00:49:48'),
(4, 1, 4, 0.200000, 4, '2026-07-23 00:49:48'),
(5, 1, 5, 0.200000, 5, '2026-07-23 00:49:48'),
(6, 5, 2, 0.413701, 1, '2026-07-23 01:45:39'),
(7, 5, 3, 0.241801, 2, '2026-07-23 01:45:39'),
(8, 5, 1, 0.209082, 3, '2026-07-23 01:45:39'),
(9, 5, 5, 0.088223, 4, '2026-07-23 01:45:39'),
(10, 5, 4, 0.047194, 5, '2026-07-23 01:45:39'),
(16, 6, 2, 0.378520, 1, '2026-07-23 02:01:00'),
(17, 6, 1, 0.256813, 2, '2026-07-23 02:01:00'),
(18, 6, 3, 0.255719, 3, '2026-07-23 02:01:00'),
(19, 6, 5, 0.059443, 4, '2026-07-23 02:01:00'),
(20, 6, 4, 0.049505, 5, '2026-07-23 02:01:00');

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id` int(10) UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL COMMENT 'Contoh: K1, K2',
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id`, `kode`, `nama`, `deskripsi`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'K1', 'Tingkat Urgensi', 'Seberapa mendesak layanan tersebut perlu diprioritaskan', 1, '2026-07-23 00:48:41', '2026-07-23 00:48:41'),
(2, 'K2', 'Jumlah Pemohon', 'Volume atau jumlah permintaan layanan dari masyarakat', 1, '2026-07-23 00:48:41', '2026-07-23 00:48:41'),
(3, 'K3', 'Waktu Penyelesaian', 'Estimasi durasi penyelesaian layanan administrasi', 1, '2026-07-23 00:48:41', '2026-07-23 00:48:41'),
(4, 'K4', 'Dampak Pelayanan', 'Dampak layanan terhadap kepuasan dan kebutuhan masyarakat', 1, '2026-07-23 00:48:41', '2026-07-23 00:48:41');

-- --------------------------------------------------------

--
-- Table structure for table `perbandingan_alternatif`
--

CREATE TABLE `perbandingan_alternatif` (
  `id` int(10) UNSIGNED NOT NULL,
  `perhitungan_id` int(10) UNSIGNED NOT NULL,
  `kriteria_id` int(10) UNSIGNED NOT NULL,
  `alternatif_1_id` int(10) UNSIGNED NOT NULL,
  `alternatif_2_id` int(10) UNSIGNED NOT NULL,
  `nilai` decimal(10,4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `perbandingan_alternatif`
--

INSERT INTO `perbandingan_alternatif` (`id`, `perhitungan_id`, `kriteria_id`, `alternatif_1_id`, `alternatif_2_id`, `nilai`) VALUES
(1, 1, 1, 1, 1, 1.0000),
(2, 1, 1, 1, 2, 1.0000),
(3, 1, 1, 1, 3, 1.0000),
(4, 1, 1, 1, 4, 1.0000),
(5, 1, 1, 1, 5, 1.0000),
(6, 1, 1, 2, 1, 1.0000),
(7, 1, 1, 2, 2, 1.0000),
(8, 1, 1, 2, 3, 1.0000),
(9, 1, 1, 2, 4, 1.0000),
(10, 1, 1, 2, 5, 1.0000),
(11, 1, 1, 3, 1, 1.0000),
(12, 1, 1, 3, 2, 1.0000),
(13, 1, 1, 3, 3, 1.0000),
(14, 1, 1, 3, 4, 1.0000),
(15, 1, 1, 3, 5, 1.0000),
(16, 1, 1, 4, 1, 1.0000),
(17, 1, 1, 4, 2, 1.0000),
(18, 1, 1, 4, 3, 1.0000),
(19, 1, 1, 4, 4, 1.0000),
(20, 1, 1, 4, 5, 1.0000),
(21, 1, 1, 5, 1, 1.0000),
(22, 1, 1, 5, 2, 1.0000),
(23, 1, 1, 5, 3, 1.0000),
(24, 1, 1, 5, 4, 1.0000),
(25, 1, 1, 5, 5, 1.0000),
(26, 1, 2, 1, 1, 1.0000),
(27, 1, 2, 1, 2, 1.0000),
(28, 1, 2, 1, 3, 1.0000),
(29, 1, 2, 1, 4, 1.0000),
(30, 1, 2, 1, 5, 1.0000),
(31, 1, 2, 2, 1, 1.0000),
(32, 1, 2, 2, 2, 1.0000),
(33, 1, 2, 2, 3, 1.0000),
(34, 1, 2, 2, 4, 1.0000),
(35, 1, 2, 2, 5, 1.0000),
(36, 1, 2, 3, 1, 1.0000),
(37, 1, 2, 3, 2, 1.0000),
(38, 1, 2, 3, 3, 1.0000),
(39, 1, 2, 3, 4, 1.0000),
(40, 1, 2, 3, 5, 1.0000),
(41, 1, 2, 4, 1, 1.0000),
(42, 1, 2, 4, 2, 1.0000),
(43, 1, 2, 4, 3, 1.0000),
(44, 1, 2, 4, 4, 1.0000),
(45, 1, 2, 4, 5, 1.0000),
(46, 1, 2, 5, 1, 1.0000),
(47, 1, 2, 5, 2, 1.0000),
(48, 1, 2, 5, 3, 1.0000),
(49, 1, 2, 5, 4, 1.0000),
(50, 1, 2, 5, 5, 1.0000),
(51, 1, 3, 1, 1, 1.0000),
(52, 1, 3, 1, 2, 1.0000),
(53, 1, 3, 1, 3, 1.0000),
(54, 1, 3, 1, 4, 1.0000),
(55, 1, 3, 1, 5, 1.0000),
(56, 1, 3, 2, 1, 1.0000),
(57, 1, 3, 2, 2, 1.0000),
(58, 1, 3, 2, 3, 1.0000),
(59, 1, 3, 2, 4, 1.0000),
(60, 1, 3, 2, 5, 1.0000),
(61, 1, 3, 3, 1, 1.0000),
(62, 1, 3, 3, 2, 1.0000),
(63, 1, 3, 3, 3, 1.0000),
(64, 1, 3, 3, 4, 1.0000),
(65, 1, 3, 3, 5, 1.0000),
(66, 1, 3, 4, 1, 1.0000),
(67, 1, 3, 4, 2, 1.0000),
(68, 1, 3, 4, 3, 1.0000),
(69, 1, 3, 4, 4, 1.0000),
(70, 1, 3, 4, 5, 1.0000),
(71, 1, 3, 5, 1, 1.0000),
(72, 1, 3, 5, 2, 1.0000),
(73, 1, 3, 5, 3, 1.0000),
(74, 1, 3, 5, 4, 1.0000),
(75, 1, 3, 5, 5, 1.0000),
(76, 1, 4, 1, 1, 1.0000),
(77, 1, 4, 1, 2, 1.0000),
(78, 1, 4, 1, 3, 1.0000),
(79, 1, 4, 1, 4, 1.0000),
(80, 1, 4, 1, 5, 1.0000),
(81, 1, 4, 2, 1, 1.0000),
(82, 1, 4, 2, 2, 1.0000),
(83, 1, 4, 2, 3, 1.0000),
(84, 1, 4, 2, 4, 1.0000),
(85, 1, 4, 2, 5, 1.0000),
(86, 1, 4, 3, 1, 1.0000),
(87, 1, 4, 3, 2, 1.0000),
(88, 1, 4, 3, 3, 1.0000),
(89, 1, 4, 3, 4, 1.0000),
(90, 1, 4, 3, 5, 1.0000),
(91, 1, 4, 4, 1, 1.0000),
(92, 1, 4, 4, 2, 1.0000),
(93, 1, 4, 4, 3, 1.0000),
(94, 1, 4, 4, 4, 1.0000),
(95, 1, 4, 4, 5, 1.0000),
(96, 1, 4, 5, 1, 1.0000),
(97, 1, 4, 5, 2, 1.0000),
(98, 1, 4, 5, 3, 1.0000),
(99, 1, 4, 5, 4, 1.0000),
(100, 1, 4, 5, 5, 1.0000),
(101, 5, 1, 1, 1, 1.0000),
(102, 5, 1, 1, 2, 0.1250),
(103, 5, 1, 1, 3, 7.0000),
(104, 5, 1, 1, 4, 8.0000),
(105, 5, 1, 1, 5, 7.0000),
(106, 5, 1, 2, 1, 8.0000),
(107, 5, 1, 2, 2, 1.0000),
(108, 5, 1, 2, 3, 0.1429),
(109, 5, 1, 2, 4, 7.0000),
(110, 5, 1, 2, 5, 8.0000),
(111, 5, 1, 3, 1, 0.1429),
(112, 5, 1, 3, 2, 7.0000),
(113, 5, 1, 3, 3, 1.0000),
(114, 5, 1, 3, 4, 8.0000),
(115, 5, 1, 3, 5, 7.0000),
(116, 5, 1, 4, 1, 0.1250),
(117, 5, 1, 4, 2, 0.1429),
(118, 5, 1, 4, 3, 0.1250),
(119, 5, 1, 4, 4, 1.0000),
(120, 5, 1, 4, 5, 8.0000),
(121, 5, 1, 5, 1, 0.1429),
(122, 5, 1, 5, 2, 0.1250),
(123, 5, 1, 5, 3, 0.1429),
(124, 5, 1, 5, 4, 0.1250),
(125, 5, 1, 5, 5, 1.0000),
(126, 5, 2, 1, 1, 1.0000),
(127, 5, 2, 1, 2, 0.1250),
(128, 5, 2, 1, 3, 7.0000),
(129, 5, 2, 1, 4, 7.0000),
(130, 5, 2, 1, 5, 6.0000),
(131, 5, 2, 2, 1, 8.0000),
(132, 5, 2, 2, 2, 1.0000),
(133, 5, 2, 2, 3, 7.0000),
(134, 5, 2, 2, 4, 7.0000),
(135, 5, 2, 2, 5, 8.0000),
(136, 5, 2, 3, 1, 0.1429),
(137, 5, 2, 3, 2, 0.1429),
(138, 5, 2, 3, 3, 1.0000),
(139, 5, 2, 3, 4, 8.0000),
(140, 5, 2, 3, 5, 8.0000),
(141, 5, 2, 4, 1, 0.1429),
(142, 5, 2, 4, 2, 0.1429),
(143, 5, 2, 4, 3, 0.1250),
(144, 5, 2, 4, 4, 1.0000),
(145, 5, 2, 4, 5, 0.1429),
(146, 5, 2, 5, 1, 0.1667),
(147, 5, 2, 5, 2, 0.1250),
(148, 5, 2, 5, 3, 0.1250),
(149, 5, 2, 5, 4, 7.0000),
(150, 5, 2, 5, 5, 1.0000),
(151, 5, 3, 1, 1, 1.0000),
(152, 5, 3, 1, 2, 0.1250),
(153, 5, 3, 1, 3, 0.1429),
(154, 5, 3, 1, 4, 8.0000),
(155, 5, 3, 1, 5, 7.0000),
(156, 5, 3, 2, 1, 8.0000),
(157, 5, 3, 2, 2, 1.0000),
(158, 5, 3, 2, 3, 7.0000),
(159, 5, 3, 2, 4, 8.0000),
(160, 5, 3, 2, 5, 0.1429),
(161, 5, 3, 3, 1, 7.0000),
(162, 5, 3, 3, 2, 0.1429),
(163, 5, 3, 3, 3, 1.0000),
(164, 5, 3, 3, 4, 8.0000),
(165, 5, 3, 3, 5, 8.0000),
(166, 5, 3, 4, 1, 0.1250),
(167, 5, 3, 4, 2, 0.1250),
(168, 5, 3, 4, 3, 0.1250),
(169, 5, 3, 4, 4, 1.0000),
(170, 5, 3, 4, 5, 0.1429),
(171, 5, 3, 5, 1, 0.1429),
(172, 5, 3, 5, 2, 7.0000),
(173, 5, 3, 5, 3, 0.1250),
(174, 5, 3, 5, 4, 7.0000),
(175, 5, 3, 5, 5, 1.0000),
(176, 5, 4, 1, 1, 1.0000),
(177, 5, 4, 1, 2, 0.1429),
(178, 5, 4, 1, 3, 0.1667),
(179, 5, 4, 1, 4, 7.0000),
(180, 5, 4, 1, 5, 8.0000),
(181, 5, 4, 2, 1, 7.0000),
(182, 5, 4, 2, 2, 1.0000),
(183, 5, 4, 2, 3, 7.0000),
(184, 5, 4, 2, 4, 7.0000),
(185, 5, 4, 2, 5, 7.0000),
(186, 5, 4, 3, 1, 6.0000),
(187, 5, 4, 3, 2, 0.1429),
(188, 5, 4, 3, 3, 1.0000),
(189, 5, 4, 3, 4, 8.0000),
(190, 5, 4, 3, 5, 7.0000),
(191, 5, 4, 4, 1, 0.1429),
(192, 5, 4, 4, 2, 0.1429),
(193, 5, 4, 4, 3, 0.1250),
(194, 5, 4, 4, 4, 1.0000),
(195, 5, 4, 4, 5, 6.0000),
(196, 5, 4, 5, 1, 0.1250),
(197, 5, 4, 5, 2, 0.1429),
(198, 5, 4, 5, 3, 0.1429),
(199, 5, 4, 5, 4, 0.1667),
(200, 5, 4, 5, 5, 1.0000),
(301, 6, 1, 1, 1, 1.0000),
(302, 6, 1, 1, 2, 0.1250),
(303, 6, 1, 1, 3, 7.0000),
(304, 6, 1, 1, 4, 8.0000),
(305, 6, 1, 1, 5, 7.0000),
(306, 6, 1, 2, 1, 8.0000),
(307, 6, 1, 2, 2, 1.0000),
(308, 6, 1, 2, 3, 0.1429),
(309, 6, 1, 2, 4, 7.0000),
(310, 6, 1, 2, 5, 8.0000),
(311, 6, 1, 3, 1, 0.1429),
(312, 6, 1, 3, 2, 7.0000),
(313, 6, 1, 3, 3, 1.0000),
(314, 6, 1, 3, 4, 8.0000),
(315, 6, 1, 3, 5, 7.0000),
(316, 6, 1, 4, 1, 0.1250),
(317, 6, 1, 4, 2, 0.1429),
(318, 6, 1, 4, 3, 0.1250),
(319, 6, 1, 4, 4, 1.0000),
(320, 6, 1, 4, 5, 7.0000),
(321, 6, 1, 5, 1, 0.1429),
(322, 6, 1, 5, 2, 0.1250),
(323, 6, 1, 5, 3, 0.1429),
(324, 6, 1, 5, 4, 0.1429),
(325, 6, 1, 5, 5, 1.0000),
(326, 6, 2, 1, 1, 1.0000),
(327, 6, 2, 1, 2, 0.1250),
(328, 6, 2, 1, 3, 7.0000),
(329, 6, 2, 1, 4, 7.0000),
(330, 6, 2, 1, 5, 6.0000),
(331, 6, 2, 2, 1, 8.0000),
(332, 6, 2, 2, 2, 1.0000),
(333, 6, 2, 2, 3, 7.0000),
(334, 6, 2, 2, 4, 7.0000),
(335, 6, 2, 2, 5, 8.0000),
(336, 6, 2, 3, 1, 0.1429),
(337, 6, 2, 3, 2, 0.1429),
(338, 6, 2, 3, 3, 1.0000),
(339, 6, 2, 3, 4, 8.0000),
(340, 6, 2, 3, 5, 8.0000),
(341, 6, 2, 4, 1, 0.1429),
(342, 6, 2, 4, 2, 0.1429),
(343, 6, 2, 4, 3, 0.1250),
(344, 6, 2, 4, 4, 1.0000),
(345, 6, 2, 4, 5, 0.1429),
(346, 6, 2, 5, 1, 0.1667),
(347, 6, 2, 5, 2, 0.1250),
(348, 6, 2, 5, 3, 0.1250),
(349, 6, 2, 5, 4, 7.0000),
(350, 6, 2, 5, 5, 1.0000),
(351, 6, 3, 1, 1, 1.0000),
(352, 6, 3, 1, 2, 0.1250),
(353, 6, 3, 1, 3, 0.1429),
(354, 6, 3, 1, 4, 8.0000),
(355, 6, 3, 1, 5, 7.0000),
(356, 6, 3, 2, 1, 8.0000),
(357, 6, 3, 2, 2, 1.0000),
(358, 6, 3, 2, 3, 7.0000),
(359, 6, 3, 2, 4, 8.0000),
(360, 6, 3, 2, 5, 0.1429),
(361, 6, 3, 3, 1, 7.0000),
(362, 6, 3, 3, 2, 0.1429),
(363, 6, 3, 3, 3, 1.0000),
(364, 6, 3, 3, 4, 8.0000),
(365, 6, 3, 3, 5, 8.0000),
(366, 6, 3, 4, 1, 0.1250),
(367, 6, 3, 4, 2, 0.1250),
(368, 6, 3, 4, 3, 0.1250),
(369, 6, 3, 4, 4, 1.0000),
(370, 6, 3, 4, 5, 0.1429),
(371, 6, 3, 5, 1, 0.1429),
(372, 6, 3, 5, 2, 7.0000),
(373, 6, 3, 5, 3, 0.1250),
(374, 6, 3, 5, 4, 7.0000),
(375, 6, 3, 5, 5, 1.0000),
(376, 6, 4, 1, 1, 1.0000),
(377, 6, 4, 1, 2, 0.1429),
(378, 6, 4, 1, 3, 0.1667),
(379, 6, 4, 1, 4, 7.0000),
(380, 6, 4, 1, 5, 8.0000),
(381, 6, 4, 2, 1, 7.0000),
(382, 6, 4, 2, 2, 1.0000),
(383, 6, 4, 2, 3, 7.0000),
(384, 6, 4, 2, 4, 7.0000),
(385, 6, 4, 2, 5, 7.0000),
(386, 6, 4, 3, 1, 6.0000),
(387, 6, 4, 3, 2, 0.1429),
(388, 6, 4, 3, 3, 1.0000),
(389, 6, 4, 3, 4, 8.0000),
(390, 6, 4, 3, 5, 7.0000),
(391, 6, 4, 4, 1, 0.1429),
(392, 6, 4, 4, 2, 0.1429),
(393, 6, 4, 4, 3, 0.1250),
(394, 6, 4, 4, 4, 1.0000),
(395, 6, 4, 4, 5, 6.0000),
(396, 6, 4, 5, 1, 0.1250),
(397, 6, 4, 5, 2, 0.1429),
(398, 6, 4, 5, 3, 0.1429),
(399, 6, 4, 5, 4, 0.1667),
(400, 6, 4, 5, 5, 1.0000);

-- --------------------------------------------------------

--
-- Table structure for table `perbandingan_kriteria`
--

CREATE TABLE `perbandingan_kriteria` (
  `id` int(10) UNSIGNED NOT NULL,
  `perhitungan_id` int(10) UNSIGNED NOT NULL,
  `kriteria_1_id` int(10) UNSIGNED NOT NULL COMMENT 'Baris matriks',
  `kriteria_2_id` int(10) UNSIGNED NOT NULL COMMENT 'Kolom matriks',
  `nilai` decimal(10,4) NOT NULL COMMENT 'Skala Saaty 1-9 atau reciprocal'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `perbandingan_kriteria`
--

INSERT INTO `perbandingan_kriteria` (`id`, `perhitungan_id`, `kriteria_1_id`, `kriteria_2_id`, `nilai`) VALUES
(33, 1, 1, 1, 1.0000),
(34, 1, 1, 2, 2.0000),
(35, 1, 1, 3, 1.0000),
(36, 1, 1, 4, 1.0000),
(37, 1, 2, 1, 0.5000),
(38, 1, 2, 2, 1.0000),
(39, 1, 2, 3, 1.0000),
(40, 1, 2, 4, 1.0000),
(41, 1, 3, 1, 1.0000),
(42, 1, 3, 2, 1.0000),
(43, 1, 3, 3, 1.0000),
(44, 1, 3, 4, 1.0000),
(45, 1, 4, 1, 1.0000),
(46, 1, 4, 2, 1.0000),
(47, 1, 4, 3, 1.0000),
(48, 1, 4, 4, 1.0000),
(65, 2, 1, 1, 1.0000),
(66, 2, 1, 2, 2.0000),
(67, 2, 1, 3, 1.0000),
(68, 2, 1, 4, 1.0000),
(69, 2, 2, 1, 1.0000),
(70, 2, 2, 2, 1.0000),
(71, 2, 2, 3, 1.0000),
(72, 2, 2, 4, 1.0000),
(73, 2, 3, 1, 1.0000),
(74, 2, 3, 2, 1.0000),
(75, 2, 3, 3, 1.0000),
(76, 2, 3, 4, 1.0000),
(77, 2, 4, 1, 1.0000),
(78, 2, 4, 2, 1.0000),
(79, 2, 4, 3, 1.0000),
(80, 2, 4, 4, 1.0000),
(161, 4, 1, 1, 1.0000),
(162, 4, 1, 2, 3.0000),
(163, 4, 1, 3, 5.0000),
(164, 4, 1, 4, 7.0000),
(165, 4, 2, 1, 0.3333),
(166, 4, 2, 2, 1.0000),
(167, 4, 2, 3, 3.0000),
(168, 4, 2, 4, 7.0000),
(169, 4, 3, 1, 0.2000),
(170, 4, 3, 2, 0.3333),
(171, 4, 3, 3, 1.0000),
(172, 4, 3, 4, 3.0000),
(173, 4, 4, 1, 0.1429),
(174, 4, 4, 2, 0.1429),
(175, 4, 4, 3, 0.3333),
(176, 4, 4, 4, 1.0000),
(193, 5, 1, 1, 1.0000),
(194, 5, 1, 2, 1.0000),
(195, 5, 1, 3, 1.0000),
(196, 5, 1, 4, 1.0000),
(197, 5, 2, 1, 1.0000),
(198, 5, 2, 2, 1.0000),
(199, 5, 2, 3, 1.0000),
(200, 5, 2, 4, 1.0000),
(201, 5, 3, 1, 1.0000),
(202, 5, 3, 2, 1.0000),
(203, 5, 3, 3, 1.0000),
(204, 5, 3, 4, 1.0000),
(205, 5, 4, 1, 1.0000),
(206, 5, 4, 2, 1.0000),
(207, 5, 4, 3, 1.0000),
(208, 5, 4, 4, 1.0000),
(225, 6, 1, 1, 1.0000),
(226, 6, 1, 2, 3.0000),
(227, 6, 1, 3, 5.0000),
(228, 6, 1, 4, 7.0000),
(229, 6, 2, 1, 0.3333),
(230, 6, 2, 2, 1.0000),
(231, 6, 2, 3, 3.0000),
(232, 6, 2, 4, 7.0000),
(233, 6, 3, 1, 0.2000),
(234, 6, 3, 2, 0.3333),
(235, 6, 3, 3, 1.0000),
(236, 6, 3, 4, 3.0000),
(237, 6, 4, 1, 0.1429),
(238, 6, 4, 2, 0.1429),
(239, 6, 4, 3, 0.3333),
(240, 6, 4, 4, 1.0000);

-- --------------------------------------------------------

--
-- Table structure for table `perhitungan`
--

CREATE TABLE `perhitungan` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `judul` varchar(150) NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('draft','kriteria_selesai','selesai') NOT NULL DEFAULT 'draft',
  `cr_kriteria` decimal(10,6) DEFAULT NULL COMMENT 'Consistency Ratio kriteria',
  `ci_kriteria` decimal(10,6) DEFAULT NULL COMMENT 'Consistency Index kriteria',
  `lambda_max` decimal(10,6) DEFAULT NULL COMMENT 'Eigen value max kriteria',
  `is_konsisten` tinyint(1) DEFAULT NULL COMMENT '1 jika CR <= 0.1',
  `keterangan` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `perhitungan`
--

INSERT INTO `perhitungan` (`id`, `user_id`, `judul`, `tanggal`, `status`, `cr_kriteria`, `ci_kriteria`, `lambda_max`, `is_konsisten`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 'bulan ini', '2026-07-23', 'selesai', 0.023148, 0.020833, 4.062500, 1, '', '2026-07-23 00:49:18', '2026-07-23 00:49:48'),
(2, 1, 'prioritas layanan', '2026-07-23', 'draft', NULL, NULL, NULL, NULL, '', '2026-07-23 00:50:15', '2026-07-23 00:50:15'),
(4, 1, 'sasa', '2026-07-23', 'kriteria_selesai', 0.079531, 0.071578, 4.214733, 1, '', '2026-07-23 01:14:23', '2026-07-23 01:14:52'),
(5, 1, 'sasasad', '2026-07-23', 'selesai', 0.000000, 0.000000, 4.000000, 1, '', '2026-07-23 01:23:38', '2026-07-23 01:45:39'),
(6, 1, 'prioritas layanan', '2026-07-23', 'selesai', 0.079531, 0.071578, 4.214733, 1, '', '2026-07-23 01:48:55', '2026-07-23 02:01:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'Hash bcrypt',
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `email`, `foto`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$bnyvDxaNCX0gRxHfiatKyOc4G7okN3ooJrTZHKw3GLqqcTSMbJmB6', 'Administrator Dukcapil', 'admin@dukcapil-agam.go.id', NULL, 1, '2026-07-23 00:48:41', '2026-07-23 00:48:41'),
(2, 'staff', '$2y$10$Ac6MeOB.cXue5OV/KrPJMuZNbas9d5snx3AgmEDy1L30QlFyNxEsi', 'rozy', '', NULL, 1, '2026-07-23 01:58:09', '2026-07-23 01:58:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alternatif`
--
ALTER TABLE `alternatif`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `bobot_alternatif`
--
ALTER TABLE `bobot_alternatif`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_bobot_alternatif` (`perhitungan_id`,`kriteria_id`,`alternatif_id`),
  ADD KEY `fk_ba_kriteria` (`kriteria_id`),
  ADD KEY `fk_ba_alternatif` (`alternatif_id`);

--
-- Indexes for table `bobot_kriteria`
--
ALTER TABLE `bobot_kriteria`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_bobot_kriteria` (`perhitungan_id`,`kriteria_id`),
  ADD KEY `fk_bk_kriteria` (`kriteria_id`);

--
-- Indexes for table `hasil_ranking`
--
ALTER TABLE `hasil_ranking`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_hasil_ranking` (`perhitungan_id`,`alternatif_id`),
  ADD KEY `fk_hr_alternatif` (`alternatif_id`),
  ADD KEY `idx_hasil_ranking_perhit` (`perhitungan_id`);

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `perbandingan_alternatif`
--
ALTER TABLE `perbandingan_alternatif`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_perbandingan_alternatif` (`perhitungan_id`,`kriteria_id`,`alternatif_1_id`,`alternatif_2_id`),
  ADD KEY `fk_pa_alternatif_1` (`alternatif_1_id`),
  ADD KEY `fk_pa_alternatif_2` (`alternatif_2_id`),
  ADD KEY `idx_pa_perhitungan` (`perhitungan_id`),
  ADD KEY `idx_pa_kriteria` (`kriteria_id`);

--
-- Indexes for table `perbandingan_kriteria`
--
ALTER TABLE `perbandingan_kriteria`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_perbandingan_kriteria` (`perhitungan_id`,`kriteria_1_id`,`kriteria_2_id`),
  ADD KEY `fk_pk_kriteria_1` (`kriteria_1_id`),
  ADD KEY `fk_pk_kriteria_2` (`kriteria_2_id`),
  ADD KEY `idx_pk_perhitungan` (`perhitungan_id`);

--
-- Indexes for table `perhitungan`
--
ALTER TABLE `perhitungan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_perhitungan_user` (`user_id`),
  ADD KEY `idx_perhitungan_status` (`status`);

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
-- AUTO_INCREMENT for table `alternatif`
--
ALTER TABLE `alternatif`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `bobot_alternatif`
--
ALTER TABLE `bobot_alternatif`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `bobot_kriteria`
--
ALTER TABLE `bobot_kriteria`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `hasil_ranking`
--
ALTER TABLE `hasil_ranking`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `perbandingan_alternatif`
--
ALTER TABLE `perbandingan_alternatif`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=401;

--
-- AUTO_INCREMENT for table `perbandingan_kriteria`
--
ALTER TABLE `perbandingan_kriteria`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=241;

--
-- AUTO_INCREMENT for table `perhitungan`
--
ALTER TABLE `perhitungan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bobot_alternatif`
--
ALTER TABLE `bobot_alternatif`
  ADD CONSTRAINT `fk_ba_alternatif` FOREIGN KEY (`alternatif_id`) REFERENCES `alternatif` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ba_kriteria` FOREIGN KEY (`kriteria_id`) REFERENCES `kriteria` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ba_perhitungan` FOREIGN KEY (`perhitungan_id`) REFERENCES `perhitungan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `bobot_kriteria`
--
ALTER TABLE `bobot_kriteria`
  ADD CONSTRAINT `fk_bk_kriteria` FOREIGN KEY (`kriteria_id`) REFERENCES `kriteria` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bk_perhitungan` FOREIGN KEY (`perhitungan_id`) REFERENCES `perhitungan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `hasil_ranking`
--
ALTER TABLE `hasil_ranking`
  ADD CONSTRAINT `fk_hr_alternatif` FOREIGN KEY (`alternatif_id`) REFERENCES `alternatif` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_hr_perhitungan` FOREIGN KEY (`perhitungan_id`) REFERENCES `perhitungan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `perbandingan_alternatif`
--
ALTER TABLE `perbandingan_alternatif`
  ADD CONSTRAINT `fk_pa_alternatif_1` FOREIGN KEY (`alternatif_1_id`) REFERENCES `alternatif` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pa_alternatif_2` FOREIGN KEY (`alternatif_2_id`) REFERENCES `alternatif` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pa_kriteria` FOREIGN KEY (`kriteria_id`) REFERENCES `kriteria` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pa_perhitungan` FOREIGN KEY (`perhitungan_id`) REFERENCES `perhitungan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `perbandingan_kriteria`
--
ALTER TABLE `perbandingan_kriteria`
  ADD CONSTRAINT `fk_pk_kriteria_1` FOREIGN KEY (`kriteria_1_id`) REFERENCES `kriteria` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pk_kriteria_2` FOREIGN KEY (`kriteria_2_id`) REFERENCES `kriteria` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pk_perhitungan` FOREIGN KEY (`perhitungan_id`) REFERENCES `perhitungan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `perhitungan`
--
ALTER TABLE `perhitungan`
  ADD CONSTRAINT `fk_perhitungan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
