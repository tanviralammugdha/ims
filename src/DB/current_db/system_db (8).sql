-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: db:3306
-- Generation Time: Oct 31, 2025 at 03:17 AM
-- Server version: 8.0.43
-- PHP Version: 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `system_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `db_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `location`, `user_id`, `db_name`, `email`, `phone`, `address`, `created_at`, `updated_at`) VALUES
(1, 'Tanvir Shop', 'sirajganj', 1, 'shop_tanvir_shop_db', 'tanvir@gmail.com', '01794666265', 'sirajganj', '2025-09-24 03:51:11', '2025-09-24 03:51:11'),
(2, 'demo shop', 'demo', 1, 'shop_demo_shop_db', NULL, NULL, NULL, '2025-09-24 05:32:22', '2025-09-24 05:32:22'),
(3, 'test shop', NULL, 1, 'shop_test_shop_db', NULL, NULL, NULL, '2025-09-24 05:34:04', '2025-09-24 05:34:04'),
(5, 'tanvirmugdha', NULL, 1, 'shop_tanvirmugdha_db', NULL, NULL, NULL, '2025-09-24 07:33:35', '2025-09-24 07:33:35'),
(6, 'raiyan shop', 'sirajganj', 1, 'shop_raiyan_shop_db', 'gmm@gmail.com', '01794666265', 'aa', '2025-09-29 05:39:29', '2025-09-29 05:39:29'),
(7, 'raiyan shop 1', NULL, 1, 'shop_raiyan_shop_1_db', NULL, NULL, NULL, '2025-09-29 05:41:05', '2025-09-29 05:41:05'),
(8, 'abc shop', 'sirajganj', 1, 'shop_abc_shop_db', NULL, NULL, NULL, '2025-09-29 05:44:44', '2025-09-29 05:44:44'),
(9, 'aaaa', NULL, 1, 'shop_aaaa_db', NULL, NULL, NULL, '2025-09-29 05:46:15', '2025-09-29 05:46:15'),
(10, 'abir shop', NULL, 1, 'shop_abir_shop_db', NULL, NULL, NULL, '2025-09-29 05:48:23', '2025-09-29 05:48:23'),
(11, 'dream online', 'dhaka', 5, 'shop_dream_online_db', 'abc@gmail.com', '01518913249', 'dhaka', '2025-09-29 09:29:14', '2025-09-29 09:29:14'),
(12, 'demo 1shop', 'demo l', 8, 'shop_demo_1shop_db', NULL, NULL, NULL, '2025-09-30 09:00:36', '2025-09-30 09:00:36'),
(13, 'sagor shop', 'sirajganj', 9, 'shop_sagor_shop_db', NULL, NULL, NULL, '2025-09-30 09:03:49', '2025-09-30 09:03:49'),
(14, 'sagor shop1', 'sirajganj', 10, 'shop_sagor_shop1_db', NULL, NULL, NULL, '2025-09-30 09:07:21', '2025-09-30 09:07:21'),
(15, 'fahim shop', 'sirajganj', 11, 'shop_fahim_shop_db', NULL, NULL, NULL, '2025-09-30 09:10:08', '2025-09-30 09:10:08'),
(16, 'demo222', NULL, 1, 'shop_demo222_db', NULL, NULL, NULL, '2025-10-06 03:41:20', '2025-10-06 03:41:20'),
(17, 'foysal shop', NULL, 5, 'shop_foysal_shop_db', NULL, NULL, NULL, '2025-10-06 09:09:06', '2025-10-06 09:09:06'),
(18, 'ttt shop', NULL, 11, 'shop_ttt_shop_db', NULL, NULL, NULL, '2025-10-07 04:31:23', '2025-10-07 04:31:23'),
(19, 'ddddddddd', NULL, 11, 'shop_ddddddddd_db', NULL, NULL, NULL, '2025-10-07 04:34:35', '2025-10-07 04:34:35'),
(20, 'bbbb', NULL, 11, 'shop_bbbb_db', NULL, NULL, NULL, '2025-10-07 04:35:12', '2025-10-07 04:35:12'),
(21, 'cccc', NULL, 11, 'shop_cccc_db', NULL, NULL, NULL, '2025-10-07 04:43:42', '2025-10-07 04:43:42'),
(22, 'ddd', NULL, 11, 'shop_ddd_db', NULL, NULL, NULL, '2025-10-07 05:36:43', '2025-10-07 05:36:43'),
(23, 'new company', NULL, 11, 'shop_new_company_db', NULL, NULL, NULL, '2025-10-07 06:53:31', '2025-10-07 06:53:31'),
(24, 'new 1 com', NULL, 11, 'shop_new_1_com_db', NULL, NULL, NULL, '2025-10-07 06:57:47', '2025-10-07 06:57:47'),
(25, 'Tanvir Alam shop', NULL, 11, 'shop_tanvir_alam_shop_db', NULL, NULL, NULL, '2025-10-07 07:06:52', '2025-10-07 07:06:52'),
(26, 'raiyan bd', NULL, 11, 'shop_raiyan_bd_db', NULL, NULL, NULL, '2025-10-07 07:08:42', '2025-10-07 07:08:42'),
(27, 'TechNova Ltd', NULL, 1, 'shop_technova_db', NULL, NULL, NULL, '2025-10-07 08:45:24', '2025-10-07 08:45:24'),
(28, 'check db', NULL, 14, 'shop_check_db_db', NULL, NULL, NULL, '2025-10-08 03:15:23', '2025-10-08 03:15:23'),
(29, 'spi company', NULL, 19, 'shop_spi_company_db', NULL, NULL, NULL, '2025-10-08 09:29:57', '2025-10-08 09:29:57'),
(30, 'bangla soft', NULL, 20, 'shop_bangla_soft_db', NULL, NULL, NULL, '2025-10-09 06:28:39', '2025-10-09 06:28:39'),
(31, 'tanvir soft 65', NULL, 5, 'shop_tanvir_soft_65_db', NULL, NULL, NULL, '2025-10-13 05:53:11', '2025-10-13 05:53:11'),
(32, 'abcd', NULL, 4, 'shop_abcd_db', NULL, NULL, NULL, '2025-10-13 09:33:03', '2025-10-13 09:33:03'),
(33, 'demo 65', NULL, 5, 'shop_demo_65_db', NULL, NULL, NULL, '2025-10-14 04:54:21', '2025-10-14 04:54:21'),
(34, 'tanvir mugdha', NULL, 23, 'shop_tanvir_mugdha_db', NULL, NULL, NULL, '2025-10-15 04:00:08', '2025-10-15 04:00:08'),
(35, 'tanvir raiyan', NULL, 23, 'shop_tanvir_raiyan_db', NULL, NULL, NULL, '2025-10-15 04:07:03', '2025-10-15 04:07:03'),
(36, 'tanvir dol bd', NULL, 23, 'shop_tanvir_dol_bd_db', NULL, NULL, NULL, '2025-10-15 04:43:15', '2025-10-15 04:43:15'),
(37, 'demo test shop', NULL, 24, 'shop_demo_test_shop_db', NULL, NULL, NULL, '2025-10-16 05:40:36', '2025-10-16 05:40:36'),
(38, 'sagor telecom', NULL, 9, 'shop_sagor_telecom_db', NULL, NULL, NULL, '2025-10-17 05:33:06', '2025-10-17 05:33:06'),
(39, 'shakil store', NULL, 9, 'shop_shakil_store_db', NULL, NULL, NULL, '2025-10-17 08:55:02', '2025-10-17 08:55:02'),
(40, 'pizza shop', NULL, 23, 'shop_pizza_shop_db', NULL, NULL, NULL, '2025-10-20 06:08:37', '2025-10-20 06:08:37'),
(41, 'ttt-SHOP', NULL, 11, 'shop_ttt-shop_db', NULL, NULL, NULL, '2025-10-27 04:49:07', '2025-10-27 04:49:07'),
(42, 'mugdha shop', NULL, 25, 'shop_mugdha_shop_db', NULL, NULL, NULL, '2025-10-27 05:59:24', '2025-10-27 05:59:24'),
(43, 'Mugdha shop 1', NULL, 25, 'shop_mugdha_shop_1_db', NULL, NULL, NULL, '2025-10-27 06:22:27', '2025-10-27 06:22:27'),
(44, 'mugdha shop 2', NULL, 25, 'shop_mugdha_shop_2_db', NULL, NULL, NULL, '2025-10-27 08:46:26', '2025-10-27 08:46:26'),
(45, 'Tanvir  Mugdha 1', NULL, 11, 'shop_tanvir__mugdha_1_db', NULL, NULL, NULL, '2025-10-29 10:46:24', '2025-10-29 10:46:24');

-- --------------------------------------------------------

--
-- Table structure for table `company_requests`
--

CREATE TABLE `company_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `company_id` bigint UNSIGNED NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company_requests`
--

INSERT INTO `company_requests` (`id`, `user_id`, `company_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 5, 16, 'approved', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `company_user`
--

CREATE TABLE `company_user` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `company_id` bigint UNSIGNED NOT NULL,
  `role` enum('admin','staff','viewer') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'staff',
  `status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company_user`
--

INSERT INTO `company_user` (`id`, `user_id`, `company_id`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 10, 14, 'admin', 'approved', '2025-09-30 09:07:21', '2025-09-30 09:07:21'),
(2, 11, 15, 'admin', 'rejected', '2025-09-30 09:10:08', '2025-10-31 03:16:16'),
(3, 5, 1, 'staff', 'pending', '2025-10-07 06:35:19', '2025-10-07 06:35:19'),
(4, 5, 12, 'staff', 'pending', '2025-10-07 06:36:03', '2025-10-07 06:36:03'),
(5, 1, 5, 'staff', 'pending', '2025-10-07 06:38:14', '2025-10-07 06:38:14'),
(6, 1, 1, 'staff', 'rejected', '2025-10-07 06:42:42', '2025-10-07 06:42:42'),
(7, 1, 15, 'staff', 'pending', '2025-10-07 06:43:39', '2025-10-29 10:44:45'),
(8, 11, 6, 'staff', 'rejected', '2025-10-07 06:45:49', '2025-10-07 06:45:49'),
(9, 11, 1, 'staff', 'rejected', '2025-10-07 06:46:23', '2025-10-07 06:46:23'),
(10, 11, 9, 'staff', 'rejected', '2025-10-07 06:53:01', '2025-10-07 06:53:01'),
(11, 1, 3, 'staff', 'rejected', '2025-10-07 07:39:32', '2025-10-07 07:39:32'),
(12, 1, 23, 'staff', 'rejected', '2025-10-07 07:49:04', '2025-10-27 04:52:40'),
(13, 1, 27, 'admin', 'approved', '2025-10-07 08:45:25', '2025-10-07 08:45:51'),
(14, 14, 16, 'staff', 'approved', '2025-10-08 03:07:39', '2025-10-08 03:07:39'),
(15, 5, 2, 'staff', 'pending', '2025-10-08 04:44:21', '2025-10-08 04:44:21'),
(16, 14, 6, 'staff', 'rejected', '2025-10-08 04:52:57', '2025-10-08 04:52:57'),
(17, 14, 2, 'staff', 'pending', '2025-10-08 04:53:14', '2025-10-08 04:53:14'),
(18, 5, 16, 'staff', 'approved', '2025-10-08 12:58:09', '2025-10-08 12:58:09'),
(19, 4, 1, 'staff', 'rejected', '2025-10-08 07:33:37', '2025-10-08 07:33:37'),
(20, 5, 3, 'staff', 'approved', '2025-10-08 08:22:31', '2025-10-08 08:22:31'),
(21, 5, 6, 'staff', 'pending', '2025-10-08 09:12:06', '2025-10-08 09:12:06'),
(22, 5, 22, 'staff', 'rejected', '2025-10-08 09:13:02', '2025-10-27 04:52:44'),
(23, 5, 9, 'staff', 'pending', '2025-10-08 09:19:37', '2025-10-08 09:19:37'),
(24, 19, 29, 'staff', 'approved', '2025-10-08 09:30:14', '2025-10-08 09:30:14'),
(25, 3, 16, 'staff', 'approved', '2025-10-08 10:43:46', '2025-10-08 10:43:46'),
(26, 5, 10, 'staff', 'approved', '2025-10-09 02:50:34', '2025-10-09 02:50:34'),
(27, 20, 16, 'staff', 'approved', '2025-10-09 04:13:54', '2025-10-09 04:13:54'),
(28, 20, 15, 'staff', 'approved', '2025-10-09 05:31:19', '2025-10-31 03:16:25'),
(29, 21, 5, 'staff', 'approved', '2025-10-09 06:38:49', '2025-10-09 06:38:49'),
(30, 4, 32, 'staff', 'pending', '2025-10-13 10:44:34', '2025-10-27 04:33:58'),
(31, 5, 33, 'staff', 'rejected', '2025-10-14 04:54:47', '2025-10-14 04:54:47'),
(32, 5, 7, 'staff', 'pending', '2025-10-14 04:55:13', '2025-10-14 04:55:13'),
(33, 1, 33, 'staff', 'approved', '2025-10-14 04:58:39', '2025-10-14 04:58:39'),
(34, 22, 33, 'staff', 'approved', '2025-10-14 06:56:17', '2025-10-14 06:56:35'),
(35, 23, 34, 'staff', 'approved', '2025-10-15 04:01:38', '2025-10-20 09:50:42'),
(36, 23, 35, 'staff', 'pending', '2025-10-15 04:07:31', '2025-10-20 09:22:24'),
(37, 23, 36, 'staff', 'rejected', '2025-10-15 04:44:09', '2025-10-21 03:11:30'),
(38, 24, 37, 'staff', 'approved', '2025-10-16 05:41:15', '2025-10-16 06:05:20'),
(39, 5, 37, 'staff', 'approved', '2025-10-16 06:11:32', '2025-10-16 06:11:45'),
(40, 9, 38, 'staff', 'approved', '2025-10-17 05:33:47', '2025-10-17 11:22:00'),
(41, 9, 39, 'staff', 'approved', '2025-10-17 08:55:17', '2025-10-17 10:08:02'),
(42, 23, 40, 'staff', 'approved', '2025-10-20 06:10:42', '2025-10-20 09:57:17'),
(43, 12, 40, 'staff', 'approved', '2025-10-20 09:54:51', '2025-10-20 09:56:24'),
(44, 12, 36, 'staff', 'approved', '2025-10-20 10:07:01', '2025-10-20 10:07:20'),
(45, 11, 41, 'staff', 'approved', '2025-10-27 04:49:48', '2025-10-29 10:25:56'),
(46, 25, 42, 'staff', 'approved', '2025-10-27 06:00:09', '2025-10-27 09:44:02'),
(47, 25, 44, 'staff', 'approved', '2025-10-27 08:46:59', '2025-10-27 09:10:04'),
(48, 11, 8, 'staff', 'pending', '2025-10-29 10:43:48', '2025-10-29 10:43:48');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_create_users_table', 1),
(2, '0002_create_companies_table', 1),
(3, '0003_create_company_user_table', 1),
(4, '2025_09_23_052112_create_sessions_table', 1),
(5, '2025_09_24_000001_create_products_table', 2),
(6, '2025_09_24_000002_create_stocks_table', 2),
(7, '2025_09_24_000003_create_inventory_transactions_table', 2),
(8, '2025_09_30_035542_create_cache_table', 2),
(9, '2025_10_06_000001_create_shops_table', 2),
(10, '2025_10_07_055801_create_company_requests_table', 3),
(11, '2025_10_08_044051_create_personal_access_tokens_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('6hE1mzRkWs4phEmbLDGeP3CpZwe63hIHPYX9vA5J', NULL, '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVUJjc3hPTHNKNUJzY1lyOG4wVzlxNWJJdHIzYlg2VkNrdk9FYkJySCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMToiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2Rhc2hib2FyZCI7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjMxOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1761880460),
('aJr6xifFfR07NzlOttOTaNfqmKTzku5QkXqtNX35', NULL, '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOHhua1VHc3ZHdlNJaXEwTnJGRmtXcUZrNldhdEIycUZvb0M4ZXluVCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7fX0=', 1761736383),
('d0mv9m9Xah6B40TsU40M0FV5m0VJ3zH6KD9zHHIp', 11, '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoiUVIyc2VkNEN5TmZjSlNGaDRhTEtmWmJ5MWY5ckk2aHhMN01kYVlKQSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxMTtzOjE2OiJzZWxlY3RlZF9zaG9wX2lkIjtpOjE1O3M6MTg6InNlbGVjdGVkX3Nob3BfbmFtZSI7czoxMDoiZmFoaW0gc2hvcCI7czoxNToidGVuYW50X2RhdGFiYXNlIjtzOjE4OiJzaG9wX2ZhaGltX3Nob3BfZGIiO30=', 1761880616),
('TJej2fWkdOUGfmqlJyxgCKebdFYYFiaAG2b8ZBc7', NULL, '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ2tFRHBKVEIxdGJ1QjBodkRxc3l5c0dOaXRtWWcxOHN0S1duN21laSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1761880463);

-- --------------------------------------------------------

--
-- Table structure for table `shops`
--

CREATE TABLE `shops` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `db_host` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `db_port` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '3306',
  `db_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `db_username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `db_password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` tinyint NOT NULL DEFAULT '2' COMMENT '1 = admin, 2 = company user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Admin User', 'admin@example.com', NULL, '$2y$12$xWqsPASjnhtyNGRQYN7.r.OxWdxwFySzQZKkujiTsYYLoHbmTiyma', NULL, '2025-09-24 02:49:03', '2025-09-24 03:50:11', 2),
(2, 'Staff User', 'staff@example.com', NULL, '$2y$12$mMT26HCIS.sOvypScxi5HuTwS/N8lGbEwy24t0Uxd1lUN1SCsri9O', NULL, '2025-09-24 02:49:03', '2025-09-24 02:49:27', 2),
(3, 'mugdha', 'mugdha@gmail.com', NULL, '$2y$12$Hu1kIjKQ1dhzLcEkUuhRp.O/5kKWaIZi4pVOvDct00GmWPU8E4EQq', NULL, '2025-09-24 06:13:40', '2025-09-24 06:13:40', 2),
(4, 'Raiyan', 'raiyan@gmail.com', NULL, '$2y$12$gsZQZjcmiNN5eNxmgerdc.hPFXlMS7S0fv5MjcKVqYG2EvTymjB2u', NULL, '2025-09-24 07:35:10', '2025-09-24 07:35:10', 1),
(5, 'demo', 'demo@gmail.com', NULL, '$2y$12$w38boMElVNVB27iFfJCcrOrXTs5yHHkqTKfzirnF1F1u1W3T/EDQ.', NULL, '2025-09-29 09:27:25', '2025-09-29 09:27:25', 2),
(8, 'demo1', 'demo1@gmail.com', NULL, '$2y$12$K70uLgquDrRWKVB/Vq7B4uTr761hLa9r6uVsybBPIGfe4cm5pI8ie', NULL, '2025-09-30 09:00:36', '2025-09-30 09:00:36', 2),
(9, 'sagor', 'sagor@gmail.com', NULL, '$2y$12$OiO7xkpWv8.ghkK7BDx4JeVsbSqCCjOmpTfee08sLkZBztRclbZYi', NULL, '2025-09-30 09:03:49', '2025-09-30 09:03:49', 2),
(10, 'sagor1', 'sagor1@gmail.com', NULL, '$2y$12$jH5m.uj5g54DaIrS9eDizu1RkqFdKrbOdE8XeZxmAd0/i7ofeoG2y', NULL, '2025-09-30 09:07:21', '2025-09-30 09:07:21', 2),
(11, 'fahim', 'fahim@gmail.com', NULL, '$2y$12$EwaU82pg1IGl1brx1GKyx.7Ez.jL0XHPdZ8BbbpEeRvBnCdcCFxMG', NULL, '2025-09-30 09:10:07', '2025-09-30 09:10:07', 2),
(12, 'dol', 'dol@gmail.com', NULL, '$2y$12$Y9eFnLHdQi6m4v1vs6lyIOHzgYWO9lS2jFk.cz0ffEoTldT59gOdi', NULL, '2025-10-06 04:40:17', '2025-10-06 04:40:17', 2),
(13, 'Lue Hilpert', 'okeefe.payton@example.net', '2025-10-07 08:45:29', '$2y$12$oxEB7T7JGMCp2TkOsZFSWOsb18du4PHeZitmdMbfX9ZYe2.KbKBY2', 'coqQ4L4nzn', '2025-10-07 08:45:29', '2025-10-07 08:45:29', 2),
(14, 'Mr. Gabriel Rau DVM', 'sven.graham@example.org', '2025-10-07 08:45:29', '$2y$12$oxEB7T7JGMCp2TkOsZFSWOsb18du4PHeZitmdMbfX9ZYe2.KbKBY2', 'kh9CwVnouF', '2025-10-07 08:45:29', '2025-10-07 08:45:29', 2),
(15, 'Amparo Dare II', 'nlindgren@example.org', '2025-10-07 08:45:29', '$2y$12$oxEB7T7JGMCp2TkOsZFSWOsb18du4PHeZitmdMbfX9ZYe2.KbKBY2', 'ffcqxiwje5', '2025-10-07 08:45:29', '2025-10-07 08:45:29', 2),
(16, 'Dewayne Connelly Jr.', 'cesar84@example.org', '2025-10-07 08:45:51', '$2y$12$TFJLLzdodrFkKRYC/pUEWu3/qj9x/bkh6xT2yFBkKYR7FaK10sBLS', 'K3VYqASpAW', '2025-10-07 08:45:52', '2025-10-07 08:45:52', 2),
(17, 'Dr. Maryam Hills', 'blanda.amaya@example.net', '2025-10-07 08:45:52', '$2y$12$TFJLLzdodrFkKRYC/pUEWu3/qj9x/bkh6xT2yFBkKYR7FaK10sBLS', 'rDEOeUQT1N', '2025-10-07 08:45:52', '2025-10-07 08:45:52', 2),
(18, 'Marquise Marks', 'melisa.wiegand@example.net', '2025-10-07 08:45:52', '$2y$12$TFJLLzdodrFkKRYC/pUEWu3/qj9x/bkh6xT2yFBkKYR7FaK10sBLS', '6CFN7kOZGj', '2025-10-07 08:45:52', '2025-10-07 08:45:52', 2),
(19, 'SPI', 'spi@gmail.com', NULL, '$2y$12$LxSSs69OsYoRnbhyscHHs.niKUyS0vfqqjxslTSG0jjRaUjR5wSfS', NULL, '2025-10-08 09:28:23', '2025-10-08 09:28:23', 2),
(20, 'Soft', 'soft@gmail.com', NULL, '$2y$12$sgweHduaJb/J9DSvuVF7.e7aLEC58xuW1vk5.QoTGoH0pJ1e7U3re', NULL, '2025-10-09 03:57:11', '2025-10-09 03:57:11', 2),
(21, 'Reg', 'reg@gmail.com', NULL, '$2y$12$tTCEJPMyy5uKWzfE./25IuE26BlZoW88pLnBouoppzhtmsyxDs4o6', NULL, '2025-10-09 06:38:20', '2025-10-09 06:38:20', 2),
(22, 'xyz', 'xyz@gmail.com', NULL, '$2y$12$xiVIqRjdJ0EiYq0dVSwz/ecSonmpZgij3/w5gRxzHtKN3EOOSLdUS', NULL, '2025-10-14 06:55:34', '2025-10-14 06:55:34', 2),
(23, 'Tanvir Alam Mugdha', 'tanviralam@gmail.com', NULL, '$2y$12$XmFWRnWfZAHxRhXgz1KoTOO9eIeajddeA3g.lstiqSRFb3ICASHQa', NULL, '2025-10-15 03:58:02', '2025-10-15 03:58:02', 2),
(24, 'Test', 'test@gmail.com', NULL, '$2y$12$GnWd3DJ9hjxLuiyZex5GXu04olks3JhFdcnU.ljKVgA7zuTHj.GcW', NULL, '2025-10-16 05:20:42', '2025-10-16 05:20:42', 2),
(25, 'Mugdha', 'mugdha49@gmail.com', NULL, '$2y$12$4FpyBFE6SMnTnPudaVujV.a6uKCXJQvmtn5PxfW.NBHCL9GvZ9uhC', NULL, '2025-10-27 05:58:04', '2025-10-27 05:58:04', 2),
(26, 'Tanvir Alam', 'tanvir65@gmail.com', NULL, '$2y$12$k5mboT7C7Sgxo61RopqpTO6ZMS663ixL4U.1DvGXvLUv21kCgAKZW', NULL, '2025-10-27 08:49:02', '2025-10-27 08:49:02', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `companies_db_name_unique` (`db_name`),
  ADD KEY `companies_user_id_foreign` (`user_id`);

--
-- Indexes for table `company_requests`
--
ALTER TABLE `company_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_requests_user_id_foreign` (`user_id`),
  ADD KEY `company_requests_company_id_foreign` (`company_id`);

--
-- Indexes for table `company_user`
--
ALTER TABLE `company_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_user_user_id_foreign` (`user_id`),
  ADD KEY `company_user_company_id_foreign` (`company_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `shops`
--
ALTER TABLE `shops`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `company_requests`
--
ALTER TABLE `company_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `company_user`
--
ALTER TABLE `company_user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shops`
--
ALTER TABLE `shops`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `companies`
--
ALTER TABLE `companies`
  ADD CONSTRAINT `companies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `company_requests`
--
ALTER TABLE `company_requests`
  ADD CONSTRAINT `company_requests_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `company_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `company_user`
--
ALTER TABLE `company_user`
  ADD CONSTRAINT `company_user_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `company_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
