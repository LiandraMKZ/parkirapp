-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 01, 2026 at 11:52 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `parkirapp`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(12, '2014_10_12_000000_create_users_table', 1),
(13, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(14, '2019_08_19_000000_create_failed_jobs_table', 1),
(15, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(16, '2026_01_21_022246_create_tb_user_table', 1),
(17, '2026_01_21_022506_create_tb_area_parkir_table', 1),
(18, '2026_01_21_022519_create_tb_kendaraan_table', 1),
(19, '2026_01_21_022524_create_tb_tarif_table', 1),
(20, '2026_01_21_022530_create_tb_transaksi_table', 1),
(21, '2026_01_21_022535_create_tb_log_aktivitas_table', 1),
(22, '2026_01_27_000000_update_tb_user_password_length', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_area_parkir`
--

CREATE TABLE `tb_area_parkir` (
  `id_area` bigint UNSIGNED NOT NULL,
  `nama_area` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kapasitas` int NOT NULL,
  `terisi` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_area_parkir`
--

INSERT INTO `tb_area_parkir` (`id_area`, `nama_area`, `kapasitas`, `terisi`, `created_at`, `updated_at`) VALUES
(1, 'Area A ', 50, 35, '2026-01-28 01:05:55', '2026-01-28 01:05:55'),
(2, 'Area B', 40, 28, '2026-01-28 01:05:55', '2026-01-28 01:05:55'),
(3, 'Area C - Premium', 20, 12, '2026-01-28 01:05:55', '2026-01-28 01:05:55');

-- --------------------------------------------------------

--
-- Table structure for table `tb_kendaraan`
--

CREATE TABLE `tb_kendaraan` (
  `id_kendaraan` bigint UNSIGNED NOT NULL,
  `plat_nomor` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kendaraan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `warna` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pemilik` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_user` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_kendaraan`
--

INSERT INTO `tb_kendaraan` (`id_kendaraan`, `plat_nomor`, `jenis_kendaraan`, `warna`, `pemilik`, `id_user`, `created_at`, `updated_at`) VALUES
(1, 'B 1234 ABC', 'motor', 'Hitam', 'Budi Santoso', 5, '2026-01-28 01:05:55', '2026-03-31 03:38:00'),
(3, 'B 9012 GHI', 'motor', 'Merah', 'Budi Santoso', 5, '2026-01-28 01:05:55', '2026-03-12 01:09:40'),
(4, 'B 3456 JKL', 'mobil', 'Biru', 'Budi Santoso', 5, '2026-01-28 01:05:55', '2026-03-12 01:09:47'),
(5, 'B 7890 MNO', 'mobil', 'Silver', 'Budi Santoso', 5, '2026-01-28 01:05:55', '2026-03-12 01:09:52'),
(6, 'B 7689 VF', 'BMW', 'Biru', 'Surya', 5, '2026-02-11 03:18:37', '2026-02-11 03:18:37'),
(7, 'BB 4321 Z', 'mobil', 'Biru', 'suep', 5, '2026-03-12 01:08:38', '2026-03-12 01:08:38'),
(8, 'B 4321 ABC', 'Motor', 'Hitam', 'Budi Santoso', 5, '2026-03-01 01:23:15', '2026-03-01 01:23:15'),
(9, 'D 5678 XYZ', 'Mobil', 'Putih', 'Siti Aminah', 5, '2026-03-02 03:45:30', '2026-03-02 03:45:30'),
(10, 'F 9012 LMN', 'Motor', 'Merah', 'Ahmad Wijaya', 5, '2026-03-03 07:12:45', '2026-03-03 07:12:45'),
(11, 'AD 3456 PQR', 'Mobil', 'Biru', 'Dewi Kartika', 5, '2026-03-05 02:05:20', '2026-03-05 02:05:20'),
(12, 'AB 7890 STU', 'Motor', 'Silver', 'Rudi Hartono', 5, '2026-03-07 09:30:10', '2026-03-07 09:30:10'),
(13, 'BE 2345 VWX', 'Mobil', 'Hitam Metalik', 'Lisa Permata', 5, '2026-03-10 04:18:55', '2026-03-10 04:18:55'),
(14, 'B 6789 YZA', 'Motor', 'Putih Gading', 'Hendra Gunawan', 5, '2026-03-12 06:42:25', '2026-03-12 06:42:25'),
(15, 'D 1111 BCD', 'Mobil', 'Merah Marun', 'Rina Febrianti', 5, '2026-03-14 00:55:40', '2026-03-14 00:55:40'),
(16, 'F 2222 EFG', 'Motor', 'Biru Tua', 'Andi Pratama', 5, '2026-03-16 11:20:05', '2026-03-16 11:20:05'),
(17, 'AD 3333 HIJ', 'Mobil', 'Silver Chrome', 'Yuni Astuti', 5, '2026-03-18 05:08:35', '2026-03-18 05:08:35'),
(18, 'AB 4444 KLM', 'Motor', 'Hitam Doff', 'Doni Saputra', 5, '2026-03-20 08:33:50', '2026-03-20 08:33:50'),
(19, 'BE 5555 NOP', 'Mobil', 'Putih Salju', 'Tuti Rahayu', 5, '2026-03-22 02:47:15', '2026-03-22 02:47:15'),
(20, 'B 6666 QRS', 'Motor', 'Biru Langit', 'Eko Prasetyo', 5, '2026-03-25 10:14:30', '2026-03-25 10:14:30');

-- --------------------------------------------------------

--
-- Table structure for table `tb_log_aktivitas`
--

CREATE TABLE `tb_log_aktivitas` (
  `id_log` bigint UNSIGNED NOT NULL,
  `aktivitas` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_user` bigint UNSIGNED NOT NULL,
  `waktu_aktivitas` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_log_aktivitas`
--

INSERT INTO `tb_log_aktivitas` (`id_log`, `aktivitas`, `id_user`, `waktu_aktivitas`, `created_at`, `updated_at`) VALUES
(18, 'Login ke sistem', 1, '2026-01-28 10:19:26', NULL, NULL),
(19, 'Login ke sistem', 2, '2026-01-30 00:36:24', NULL, NULL),
(20, 'Login ke sistem', 2, '2026-01-30 00:51:58', NULL, NULL),
(21, 'Login ke sistem', 5, '2026-01-30 01:02:28', NULL, NULL),
(22, 'Checkout kendaraan: B 9012 GHI', 5, '2026-01-30 01:03:10', '2026-01-29 18:03:10', '2026-01-29 18:03:10'),
(23, 'Checkout kendaraan: B 3456 JKL', 5, '2026-01-30 01:03:30', '2026-01-29 18:03:30', '2026-01-29 18:03:30'),
(24, 'Input kendaraan: B 3456 JKL', 5, '2026-01-30 01:04:27', '2026-01-29 18:04:27', '2026-01-29 18:04:27'),
(25, 'Login ke sistem', 5, '2026-01-30 01:14:40', NULL, NULL),
(26, 'Checkout kendaraan: B 3456 JKL', 5, '2026-01-30 01:14:46', '2026-01-29 18:14:46', '2026-01-29 18:14:46'),
(27, 'Input kendaraan: B 3456 JKL', 5, '2026-01-30 01:19:39', '2026-01-29 18:19:39', '2026-01-29 18:19:39'),
(28, 'Checkout kendaraan: B 3456 JKL', 5, '2026-01-30 01:22:18', '2026-01-29 18:22:18', '2026-01-29 18:22:18'),
(29, 'Login ke sistem', 2, '2026-01-30 01:35:41', NULL, NULL),
(30, 'Login ke sistem', 5, '2026-01-30 01:36:14', NULL, NULL),
(31, 'Login ke sistem', 5, '2026-01-30 01:39:28', NULL, NULL),
(32, 'Login ke sistem', 1, '2026-01-30 01:41:27', NULL, NULL),
(33, 'Login ke sistem', 3, '2026-01-30 01:43:19', NULL, NULL),
(34, 'Login ke sistem', 5, '2026-01-30 01:43:40', NULL, NULL),
(35, 'Input kendaraan: B 3456 JKL', 5, '2026-01-30 01:44:02', '2026-01-29 18:44:02', '2026-01-29 18:44:02'),
(36, 'Login ke sistem', 3, '2026-01-30 01:49:56', NULL, NULL),
(37, 'Login ke sistem', 2, '2026-01-30 01:51:02', NULL, NULL),
(38, 'Login ke sistem', 3, '2026-01-30 01:54:17', NULL, NULL),
(39, 'Login ke sistem', 5, '2026-01-30 01:54:43', NULL, NULL),
(40, 'Login ke sistem', 2, '2026-01-30 01:54:58', NULL, NULL),
(41, 'Login ke sistem', 5, '2026-01-30 01:56:09', NULL, NULL),
(42, 'Input kendaraan: B 3456 JKL', 5, '2026-01-30 01:58:54', '2026-01-29 18:58:54', '2026-01-29 18:58:54'),
(43, 'Checkout kendaraan: B 3456 JKL', 5, '2026-01-30 01:59:18', '2026-01-29 18:59:18', '2026-01-29 18:59:18'),
(44, 'Checkout kendaraan: B 3456 JKL', 5, '2026-01-30 01:59:28', '2026-01-29 18:59:28', '2026-01-29 18:59:28'),
(45, 'Login ke sistem', 2, '2026-01-30 01:59:42', NULL, NULL),
(46, 'Login ke sistem', 2, '2026-01-30 02:00:34', NULL, NULL),
(47, 'Login ke sistem', 3, '2026-01-30 02:15:48', NULL, NULL),
(48, 'Login ke sistem', 5, '2026-01-30 02:16:02', NULL, NULL),
(49, 'Login ke sistem', 5, '2026-02-05 01:52:25', NULL, NULL),
(50, 'Login ke sistem', 3, '2026-02-05 01:52:51', NULL, NULL),
(51, 'Login ke sistem', 2, '2026-02-05 01:53:09', NULL, NULL),
(52, 'Login ke sistem', 2, '2026-02-05 02:33:47', NULL, NULL),
(53, 'Login ke sistem', 2, '2026-02-05 02:34:29', NULL, NULL),
(54, 'Login ke sistem', 2, '2026-02-05 02:35:38', NULL, NULL),
(55, 'Login ke sistem', 3, '2026-02-05 02:36:34', NULL, NULL),
(56, 'Login ke sistem', 5, '2026-02-05 02:37:10', NULL, NULL),
(57, 'Input kendaraan: B 7890 MNO', 5, '2026-02-05 02:37:33', '2026-02-04 19:37:33', '2026-02-04 19:37:33'),
(58, 'Input kendaraan: B 1234 ABC', 5, '2026-02-05 02:38:09', '2026-02-04 19:38:09', '2026-02-04 19:38:09'),
(59, 'Login ke sistem', 3, '2026-02-05 02:38:36', NULL, NULL),
(60, 'Login ke sistem', 5, '2026-02-05 02:49:24', NULL, NULL),
(61, 'Checkout kendaraan: B 7890 MNO', 5, '2026-02-05 02:54:10', '2026-02-04 19:54:10', '2026-02-04 19:54:10'),
(62, 'Login ke sistem', 3, '2026-02-05 02:54:33', NULL, NULL),
(63, 'Login ke sistem', 3, '2026-02-06 01:09:56', NULL, NULL),
(64, 'Login ke sistem', 5, '2026-02-06 01:10:46', NULL, NULL),
(65, 'Checkout kendaraan: B 1234 ABC', 5, '2026-02-06 01:11:01', '2026-02-05 18:11:01', '2026-02-05 18:11:01'),
(66, 'Input kendaraan: B 1234 ABC', 5, '2026-02-06 01:11:23', '2026-02-05 18:11:23', '2026-02-05 18:11:23'),
(67, 'Checkout kendaraan: B 1234 ABC', 5, '2026-02-06 01:11:50', '2026-02-05 18:11:50', '2026-02-05 18:11:50'),
(68, 'Login ke sistem', 3, '2026-02-06 01:12:20', NULL, NULL),
(69, 'Login ke sistem', 5, '2026-02-06 08:59:10', NULL, NULL),
(70, 'Input kendaraan: B 3456 JKL', 5, '2026-02-06 08:59:28', '2026-02-06 01:59:28', '2026-02-06 01:59:28'),
(71, 'Checkout kendaraan: B 3456 JKL', 5, '2026-02-06 09:16:34', '2026-02-06 02:16:34', '2026-02-06 02:16:34'),
(72, 'Input kendaraan: B 1234 ABC', 5, '2026-02-06 09:16:47', '2026-02-06 02:16:47', '2026-02-06 02:16:47'),
(73, 'Login ke sistem', 2, '2026-02-06 09:24:01', NULL, NULL),
(74, 'Login ke sistem', 3, '2026-02-06 09:32:43', NULL, NULL),
(75, 'Login ke sistem', 5, '2026-02-06 09:39:49', NULL, NULL),
(76, 'Checkout kendaraan: B 1234 ABC', 5, '2026-02-06 09:40:23', '2026-02-06 02:40:23', '2026-02-06 02:40:23'),
(77, 'Login ke sistem', 3, '2026-02-06 09:40:42', NULL, NULL),
(78, 'Login ke sistem', 5, '2026-02-06 09:42:42', NULL, NULL),
(79, 'Input kendaraan: B 3456 JKL', 5, '2026-02-06 09:42:56', '2026-02-06 02:42:56', '2026-02-06 02:42:56'),
(80, 'Login ke sistem', 2, '2026-02-06 09:53:26', NULL, NULL),
(81, 'Login ke sistem', 2, '2026-02-11 07:44:03', NULL, NULL),
(82, 'Login ke sistem', 5, '2026-02-11 08:40:54', NULL, NULL),
(83, 'Login ke sistem', 2, '2026-02-11 08:54:22', NULL, NULL),
(84, 'Login ke sistem', 5, '2026-02-11 10:14:51', NULL, NULL),
(85, 'Input kendaraan: B 9012 GHI', 5, '2026-02-11 10:15:18', '2026-02-11 03:15:18', '2026-02-11 03:15:18'),
(86, 'Input kendaraan: B 7689 VF', 5, '2026-02-11 10:18:37', '2026-02-11 03:18:37', '2026-02-11 03:18:37'),
(87, 'Login ke sistem', 2, '2026-02-11 10:19:02', NULL, NULL),
(88, 'Login ke sistem', 5, '2026-02-13 07:37:04', NULL, NULL),
(89, 'Input kendaraan: B 7689 VF', 5, '2026-02-13 07:37:52', '2026-02-13 00:37:52', '2026-02-13 00:37:52'),
(90, 'Checkout kendaraan: B 3456 JKL', 5, '2026-02-13 07:38:10', '2026-02-13 00:38:10', '2026-02-13 00:38:10'),
(91, 'Login ke sistem', 5, '2026-02-13 07:41:41', NULL, NULL),
(92, 'Login ke sistem', 3, '2026-02-13 07:45:00', NULL, NULL),
(93, 'Login ke sistem', 2, '2026-02-13 07:47:20', NULL, NULL),
(94, 'Login ke sistem', 2, '2026-03-04 08:29:50', NULL, NULL),
(95, 'Login ke sistem', 5, '2026-03-04 08:30:20', NULL, NULL),
(96, 'Login ke sistem', 3, '2026-03-04 08:31:42', NULL, NULL),
(97, 'Login ke sistem', 2, '2026-03-06 06:37:49', NULL, NULL),
(98, 'Login ke sistem', 2, '2026-03-06 07:49:42', NULL, NULL),
(99, 'Login ke sistem', 2, '2026-03-12 08:03:16', NULL, NULL),
(100, 'Login ke sistem', 5, '2026-03-12 08:07:43', NULL, NULL),
(101, 'Checkout kendaraan: B 1234 ABC', 5, '2026-03-12 08:07:53', '2026-03-12 01:07:53', '2026-03-12 01:07:53'),
(102, 'Input kendaraan: BB 4321 Z', 5, '2026-03-12 08:08:38', '2026-03-12 01:08:38', '2026-03-12 01:08:38'),
(103, 'Login ke sistem', 2, '2026-03-12 08:08:48', NULL, NULL),
(104, 'Login ke sistem', 3, '2026-03-12 08:10:23', NULL, NULL),
(105, 'Login ke sistem', 2, '2026-03-25 09:45:49', NULL, NULL),
(106, 'Login ke sistem', 5, '2026-03-25 09:46:43', NULL, NULL),
(107, 'Login ke sistem', 3, '2026-03-25 12:45:23', NULL, NULL),
(108, 'Login ke sistem', 2, '2026-03-30 12:14:24', NULL, NULL),
(109, 'Login ke sistem', 5, '2026-03-30 12:24:35', NULL, NULL),
(110, 'Login ke sistem', 3, '2026-03-30 12:38:40', NULL, NULL),
(111, 'Login ke sistem', 5, '2026-03-30 15:47:54', NULL, NULL),
(112, 'Login ke sistem', 2, '2026-03-30 21:01:54', NULL, NULL),
(113, 'Login ke sistem', 5, '2026-03-31 09:12:59', NULL, NULL),
(114, 'Login ke sistem', 2, '2026-03-31 09:13:15', NULL, NULL),
(115, 'Login ke sistem', 5, '2026-03-31 09:29:42', NULL, NULL),
(116, 'Login ke sistem', 3, '2026-03-31 10:31:03', NULL, NULL),
(117, 'Login ke sistem', 2, '2026-03-31 10:32:36', NULL, NULL),
(118, 'Login ke sistem', 5, '2026-03-31 10:33:18', NULL, NULL),
(119, 'Login ke sistem', 2, '2026-03-31 10:35:37', NULL, NULL),
(120, 'Login ke sistem', 5, '2026-03-31 10:57:01', NULL, NULL),
(121, 'Login ke sistem', 2, '2026-03-31 11:00:46', NULL, NULL),
(122, 'Login ke sistem', 3, '2026-03-31 11:05:41', NULL, NULL),
(123, 'Login ke sistem', 5, '2026-03-31 17:11:09', NULL, NULL),
(124, 'Login ke sistem', 5, '2026-03-31 21:10:00', NULL, NULL),
(125, 'Login ke sistem', 2, '2026-04-01 07:21:46', NULL, NULL),
(126, 'Login ke sistem', 2, '2026-04-01 07:24:44', NULL, NULL),
(127, 'Login ke sistem', 5, '2026-04-01 07:29:54', NULL, NULL),
(128, 'Login ke sistem', 3, '2026-04-01 07:30:51', NULL, NULL),
(129, 'Login ke sistem', 2, '2026-04-01 07:42:12', NULL, NULL),
(130, 'Login ke sistem', 2, '2026-04-01 08:43:53', NULL, NULL),
(131, 'Login ke sistem', 2, '2026-04-01 13:42:08', NULL, NULL),
(132, 'Login ke sistem', 5, '2026-04-01 13:43:15', NULL, NULL),
(133, 'Login ke sistem', 3, '2026-04-01 13:43:50', NULL, NULL),
(134, 'Login ke sistem', 2, '2026-04-01 20:55:58', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_tarif`
--

CREATE TABLE `tb_tarif` (
  `id_tarif` bigint UNSIGNED NOT NULL,
  `jenis_kendaraan` enum('motor','mobil','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tarif_per_jam` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_tarif`
--

INSERT INTO `tb_tarif` (`id_tarif`, `jenis_kendaraan`, `tarif_per_jam`, `created_at`, `updated_at`) VALUES
(1, 'motor', '5000.00', '2026-01-28 01:05:55', '2026-02-11 02:41:46'),
(2, 'mobil', '10000.00', '2026-01-28 01:05:55', '2026-01-28 01:05:55'),
(3, 'lainnya', '15000.00', '2026-01-28 01:05:55', '2026-01-28 01:05:55');

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi`
--

CREATE TABLE `tb_transaksi` (
  `id_parkir` bigint UNSIGNED NOT NULL,
  `waktu_masuk` datetime NOT NULL,
  `waktu_keluar` datetime DEFAULT NULL,
  `durasi_jam` int DEFAULT NULL,
  `biaya_total` decimal(10,2) DEFAULT NULL,
  `status` enum('masuk','keluar') COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kendaraan` bigint UNSIGNED NOT NULL,
  `id_tarif` bigint UNSIGNED NOT NULL,
  `id_user` bigint UNSIGNED NOT NULL,
  `id_area` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_transaksi`
--

INSERT INTO `tb_transaksi` (`id_parkir`, `waktu_masuk`, `waktu_keluar`, `durasi_jam`, `biaya_total`, `status`, `id_kendaraan`, `id_tarif`, `id_user`, `id_area`, `created_at`, `updated_at`) VALUES
(17, '2026-02-06 08:59:28', '2026-02-06 09:16:34', 1, '10000.00', 'keluar', 4, 2, 5, 2, '2026-02-06 01:59:28', '2026-02-06 02:16:34'),
(19, '2026-02-02 09:16:47', '2026-02-02 09:40:23', 97, '970000.00', 'keluar', 1, 2, 5, 2, '2026-02-02 02:16:47', '2026-02-03 02:40:23'),
(20, '2026-02-06 09:42:56', '2026-02-13 07:38:10', 166, '830000.00', 'keluar', 4, 1, 5, 1, '2026-02-06 02:42:56', '2026-02-13 00:38:10'),
(21, '2026-02-11 10:15:18', NULL, NULL, NULL, 'masuk', 3, 1, 5, 1, '2026-02-11 03:15:18', '2026-02-11 03:15:18'),
(22, '2026-02-11 10:18:37', NULL, NULL, NULL, 'masuk', 6, 3, 5, 3, '2026-02-11 03:18:37', '2026-02-11 03:18:37'),
(23, '2026-02-13 07:37:52', NULL, NULL, NULL, 'masuk', 6, 3, 5, 3, '2026-02-13 00:37:52', '2026-02-13 00:37:52'),
(24, '2026-03-12 08:08:38', NULL, NULL, NULL, 'masuk', 7, 2, 5, 2, '2026-03-12 01:08:38', '2026-03-12 01:08:38'),
(25, '2026-03-02 08:00:00', '2026-03-02 12:00:00', 4, '20000.00', 'keluar', 8, 1, 5, 1, '2026-03-02 01:00:00', '2026-03-02 05:00:00'),
(26, '2026-03-05 09:30:00', '2026-03-05 14:30:00', 5, '25000.00', 'keluar', 8, 1, 5, 2, '2026-03-05 02:30:00', '2026-03-05 07:30:00'),
(27, '2026-03-31 07:00:00', NULL, NULL, NULL, 'masuk', 8, 1, 5, 3, '2026-03-31 00:00:00', '2026-03-31 00:00:00'),
(28, '2026-03-03 10:00:00', '2026-03-03 18:00:00', 8, '80000.00', 'keluar', 9, 2, 5, 1, '2026-03-03 03:00:00', '2026-03-03 11:00:00'),
(29, '2026-03-06 13:00:00', '2026-03-06 17:00:00', 4, '40000.00', 'keluar', 9, 2, 5, 2, '2026-03-06 06:00:00', '2026-03-06 10:00:00'),
(30, '2026-03-12 08:30:00', NULL, NULL, NULL, 'masuk', 9, 2, 5, 3, '2026-03-12 01:30:00', '2026-03-12 01:30:00'),
(31, '2026-03-04 14:00:00', '2026-03-04 18:00:00', 4, '20000.00', 'keluar', 10, 1, 5, 1, '2026-03-04 07:00:00', '2026-03-04 11:00:00'),
(32, '2026-03-07 11:00:00', '2026-03-07 15:00:00', 4, '20000.00', 'keluar', 10, 1, 5, 2, '2026-03-07 04:00:00', '2026-03-07 08:00:00'),
(33, '2026-03-15 09:00:00', NULL, NULL, NULL, 'masuk', 10, 1, 5, 3, '2026-03-15 02:00:00', '2026-03-15 02:00:00'),
(34, '2026-03-06 07:30:00', '2026-03-06 15:30:00', 8, '80000.00', 'keluar', 11, 2, 5, 1, '2026-03-06 00:30:00', '2026-03-06 08:30:00'),
(35, '2026-03-09 12:00:00', '2026-03-09 20:00:00', 8, '80000.00', 'keluar', 11, 2, 5, 2, '2026-03-09 05:00:00', '2026-03-09 13:00:00'),
(36, '2026-03-18 10:00:00', NULL, NULL, NULL, 'masuk', 11, 2, 5, 3, '2026-03-18 03:00:00', '2026-03-18 03:00:00'),
(37, '2026-03-08 16:00:00', '2026-03-08 20:00:00', 4, '20000.00', 'keluar', 12, 1, 5, 1, '2026-03-08 09:00:00', '2026-03-08 13:00:00'),
(38, '2026-03-11 08:00:00', '2026-03-11 12:00:00', 4, '20000.00', 'keluar', 12, 1, 5, 2, '2026-03-11 01:00:00', '2026-03-11 05:00:00'),
(39, '2026-03-20 14:00:00', NULL, NULL, NULL, 'masuk', 12, 1, 5, 3, '2026-03-20 07:00:00', '2026-03-20 07:00:00'),
(40, '2026-03-11 09:00:00', '2026-03-11 17:00:00', 8, '80000.00', 'keluar', 13, 2, 5, 1, '2026-03-11 02:00:00', '2026-03-11 10:00:00'),
(41, '2026-03-14 13:30:00', '2026-03-14 19:30:00', 6, '60000.00', 'keluar', 13, 2, 5, 2, '2026-03-14 06:30:00', '2026-03-14 12:30:00'),
(42, '2026-03-22 07:00:00', NULL, NULL, NULL, 'masuk', 13, 2, 5, 3, '2026-03-22 00:00:00', '2026-03-22 00:00:00'),
(43, '2026-03-13 15:00:00', '2026-03-13 19:00:00', 4, '20000.00', 'keluar', 14, 1, 5, 1, '2026-03-13 08:00:00', '2026-03-13 12:00:00'),
(44, '2026-03-16 10:30:00', '2026-03-16 14:30:00', 4, '20000.00', 'keluar', 14, 1, 5, 2, '2026-03-16 03:30:00', '2026-03-16 07:30:00'),
(45, '2026-03-24 11:00:00', NULL, NULL, NULL, 'masuk', 14, 1, 5, 3, '2026-03-24 04:00:00', '2026-03-24 04:00:00'),
(46, '2026-03-15 08:00:00', '2026-03-15 16:00:00', 8, '80000.00', 'keluar', 15, 2, 5, 1, '2026-03-15 01:00:00', '2026-03-15 09:00:00'),
(47, '2026-03-18 12:00:00', '2026-03-18 20:00:00', 8, '80000.00', 'keluar', 15, 2, 5, 2, '2026-03-18 05:00:00', '2026-03-18 13:00:00'),
(48, '2026-03-25 09:30:00', NULL, NULL, NULL, 'masuk', 15, 2, 5, 3, '2026-03-25 02:30:00', '2026-03-25 02:30:00'),
(49, '2026-03-17 14:00:00', '2026-03-17 18:00:00', 4, '20000.00', 'keluar', 16, 1, 5, 1, '2026-03-17 07:00:00', '2026-03-17 11:00:00'),
(50, '2026-03-19 07:00:00', '2026-03-19 11:00:00', 4, '20000.00', 'keluar', 16, 1, 5, 2, '2026-03-19 00:00:00', '2026-03-19 04:00:00'),
(51, '2026-03-26 13:00:00', NULL, NULL, NULL, 'masuk', 16, 1, 5, 3, '2026-03-26 06:00:00', '2026-03-26 06:00:00'),
(52, '2026-03-19 09:00:00', '2026-03-19 17:00:00', 8, '80000.00', 'keluar', 17, 2, 5, 1, '2026-03-19 02:00:00', '2026-03-19 10:00:00'),
(53, '2026-03-21 10:00:00', '2026-03-21 18:00:00', 8, '80000.00', 'keluar', 17, 2, 5, 2, '2026-03-21 03:00:00', '2026-03-21 11:00:00'),
(54, '2026-03-27 08:00:00', NULL, NULL, NULL, 'masuk', 17, 2, 5, 3, '2026-03-27 01:00:00', '2026-03-27 01:00:00'),
(55, '2026-03-21 15:00:00', '2026-03-21 19:00:00', 4, '20000.00', 'keluar', 18, 1, 5, 1, '2026-03-21 08:00:00', '2026-03-21 12:00:00'),
(56, '2026-03-23 11:30:00', '2026-03-23 15:30:00', 4, '20000.00', 'keluar', 18, 1, 5, 2, '2026-03-23 04:30:00', '2026-03-23 08:30:00'),
(57, '2026-03-28 14:00:00', NULL, NULL, NULL, 'masuk', 18, 1, 5, 3, '2026-03-28 07:00:00', '2026-03-28 07:00:00'),
(58, '2026-03-23 08:00:00', '2026-03-23 16:00:00', 8, '80000.00', 'keluar', 19, 2, 5, 1, '2026-03-23 01:00:00', '2026-03-23 09:00:00'),
(59, '2026-03-24 13:00:00', '2026-03-24 21:00:00', 8, '80000.00', 'keluar', 19, 2, 5, 2, '2026-03-24 06:00:00', '2026-03-24 14:00:00'),
(60, '2026-03-29 09:00:00', NULL, NULL, NULL, 'masuk', 19, 2, 5, 3, '2026-03-29 02:00:00', '2026-03-29 02:00:00'),
(61, '2026-03-26 10:00:00', '2026-03-26 14:00:00', 4, '20000.00', 'keluar', 20, 1, 5, 1, '2026-03-26 03:00:00', '2026-03-26 07:00:00'),
(62, '2026-03-27 16:00:00', '2026-03-27 20:00:00', 4, '20000.00', 'keluar', 20, 1, 5, 2, '2026-03-27 09:00:00', '2026-03-27 13:00:00'),
(63, '2026-03-30 07:30:00', NULL, NULL, NULL, 'masuk', 20, 1, 5, 3, '2026-03-30 00:30:00', '2026-03-30 00:30:00'),
(64, '2026-03-04 07:00:00', '2026-03-04 13:00:00', 6, '30000.00', 'keluar', 8, 1, 5, 2, '2026-03-04 00:00:00', '2026-03-04 06:00:00'),
(65, '2026-03-08 14:00:00', '2026-03-08 22:00:00', 8, '80000.00', 'keluar', 9, 2, 5, 3, '2026-03-08 07:00:00', '2026-03-08 15:00:00'),
(66, '2026-03-11 06:00:00', '2026-03-11 12:00:00', 6, '30000.00', 'keluar', 10, 1, 5, 1, '2026-03-10 23:00:00', '2026-03-11 05:00:00'),
(67, '2026-03-13 09:00:00', '2026-03-13 19:00:00', 10, '150000.00', 'keluar', 11, 3, 5, 2, '2026-03-13 02:00:00', '2026-03-13 12:00:00'),
(68, '2026-03-17 12:00:00', '2026-03-17 16:00:00', 4, '20000.00', 'keluar', 12, 1, 5, 3, '2026-03-17 05:00:00', '2026-03-17 09:00:00'),
(69, '2026-03-20 08:00:00', '2026-03-20 18:00:00', 10, '100000.00', 'keluar', 13, 2, 5, 1, '2026-03-20 01:00:00', '2026-03-20 11:00:00'),
(70, '2026-03-22 09:00:00', '2026-03-22 15:00:00', 6, '30000.00', 'keluar', 14, 1, 5, 2, '2026-03-22 02:00:00', '2026-03-22 08:00:00'),
(71, '2026-03-24 14:00:00', '2026-03-24 20:00:00', 6, '60000.00', 'keluar', 15, 2, 5, 3, '2026-03-24 07:00:00', '2026-03-24 13:00:00'),
(72, '2026-03-25 07:00:00', '2026-03-25 13:00:00', 6, '30000.00', 'keluar', 16, 1, 5, 1, '2026-03-25 00:00:00', '2026-03-25 06:00:00'),
(73, '2026-03-27 10:00:00', '2026-03-27 16:00:00', 6, '60000.00', 'keluar', 17, 2, 5, 2, '2026-03-27 03:00:00', '2026-03-27 09:00:00'),
(74, '2026-03-29 08:00:00', '2026-03-29 14:00:00', 6, '30000.00', 'keluar', 18, 1, 5, 3, '2026-03-29 01:00:00', '2026-03-29 07:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` bigint UNSIGNED NOT NULL,
  `nama_lengkap` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','petugas','owner') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama_lengkap`, `username`, `password`, `role`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 'mkz', 'mkz', '$2y$12$bC/JtEAYudEJw7DAyQnjYOaCIc3C5ZiDc1qLIc9cvXYC56psQI3Wm', 'admin', 0, NULL, '2026-04-01 00:24:00'),
(2, 'Admin Parkir', 'admin', '$2y$12$CosavNGwq7PVobxG0YJEq.nWTrUMM9NKH/NDmyEIcMKgCH5KjG1uS', 'admin', 1, '2026-01-28 01:05:54', '2026-03-06 01:10:54'),
(3, 'Budi Santoso', 'budi_owner', '$2y$12$cw5K7qZcdGP8UsWpvGNlDuVnOW/ese9yZj3VUTBDzDICj3hv9pfMe', 'owner', 1, '2026-01-28 01:05:54', '2026-01-28 01:05:54'),
(5, 'Ahmad Junaidi', 'ahmad_petugas', '$2y$12$G64/C/Kl85Z2dqdUZv5mOe.GIfQ/ELcAlpXPwVEFP8VXlAHxGXBum', 'petugas', 1, '2026-01-28 01:05:55', '2026-01-28 01:05:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `tb_area_parkir`
--
ALTER TABLE `tb_area_parkir`
  ADD PRIMARY KEY (`id_area`);

--
-- Indexes for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`),
  ADD KEY `tb_kendaraan_id_user_foreign` (`id_user`);

--
-- Indexes for table `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `tb_log_aktivitas_id_user_foreign` (`id_user`);

--
-- Indexes for table `tb_tarif`
--
ALTER TABLE `tb_tarif`
  ADD PRIMARY KEY (`id_tarif`);

--
-- Indexes for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD PRIMARY KEY (`id_parkir`),
  ADD KEY `tb_transaksi_id_kendaraan_foreign` (`id_kendaraan`),
  ADD KEY `tb_transaksi_id_tarif_foreign` (`id_tarif`),
  ADD KEY `tb_transaksi_id_user_foreign` (`id_user`),
  ADD KEY `tb_transaksi_id_area_foreign` (`id_area`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `tb_user_username_unique` (`username`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_area_parkir`
--
ALTER TABLE `tb_area_parkir`
  MODIFY `id_area` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  MODIFY `id_kendaraan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  MODIFY `id_log` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=135;

--
-- AUTO_INCREMENT for table `tb_tarif`
--
ALTER TABLE `tb_tarif`
  MODIFY `id_tarif` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  MODIFY `id_parkir` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  ADD CONSTRAINT `tb_kendaraan_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE RESTRICT;

--
-- Constraints for table `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  ADD CONSTRAINT `tb_log_aktivitas_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE RESTRICT;

--
-- Constraints for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD CONSTRAINT `tb_transaksi_id_area_foreign` FOREIGN KEY (`id_area`) REFERENCES `tb_area_parkir` (`id_area`),
  ADD CONSTRAINT `tb_transaksi_id_kendaraan_foreign` FOREIGN KEY (`id_kendaraan`) REFERENCES `tb_kendaraan` (`id_kendaraan`),
  ADD CONSTRAINT `tb_transaksi_id_tarif_foreign` FOREIGN KEY (`id_tarif`) REFERENCES `tb_tarif` (`id_tarif`),
  ADD CONSTRAINT `tb_transaksi_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
