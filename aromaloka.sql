-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 05, 2026 at 12:49 AM
-- Server version: 8.0.30
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `aromaloka`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('httparomalokatest-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:3;', 1796233988),
('httparomalokatest-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1796233988;', 1796233988),
('httparomalokatest-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1796304654),
('httparomalokatest-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1796304654;', 1796304654),
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:2;', 1796187994),
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1796187994;', 1796187994),
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:2;', 1796186568),
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1796186568;', 1796186568);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `flat_shipping_rates`
--

CREATE TABLE `flat_shipping_rates` (
  `id` bigint UNSIGNED NOT NULL,
  `province` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cost` int UNSIGNED NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `flat_shipping_rates`
--

INSERT INTO `flat_shipping_rates` (`id`, `province`, `cost`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'DKI Jakarta', 12000, 1, '2026-11-27 06:36:29', '2026-12-02 05:47:04'),
(2, 'Jawa Barat', 12000, 1, '2026-11-27 06:36:29', '2026-12-02 05:47:04'),
(3, 'Banten', 12000, 1, '2026-11-27 06:36:29', '2026-12-02 05:47:04'),
(4, 'Jawa Tengah', 12000, 1, '2026-11-27 06:36:29', '2026-12-02 05:47:04'),
(5, 'DI Yogyakarta', 12000, 1, '2026-11-27 06:36:29', '2026-12-02 05:47:04'),
(6, 'Jawa Timur', 12000, 1, '2026-11-27 06:36:29', '2026-12-02 05:47:04'),
(7, 'Aceh', 20000, 1, '2026-11-27 06:36:29', '2026-12-02 05:47:04'),
(8, 'Sumatera Utara', 10000, 1, '2026-11-27 06:36:29', '2026-12-02 05:47:04'),
(9, 'Sumatera Barat', 20000, 1, '2026-11-27 06:36:29', '2026-12-02 05:47:04'),
(10, 'Riau', 20000, 1, '2026-11-27 06:36:29', '2026-12-02 05:47:04'),
(11, 'Kepulauan Riau', 20000, 1, '2026-11-27 06:36:29', '2026-12-02 05:47:04'),
(12, 'Jambi', 20000, 1, '2026-11-27 06:36:29', '2026-12-02 05:47:04'),
(13, 'Sumatera Selatan', 20000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(14, 'Kepulauan Bangka Belitung', 20000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(15, 'Bengkulu', 20000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(16, 'Lampung', 20000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(17, 'Bali', 25000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(18, 'Nusa Tenggara Barat', 25000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(19, 'Nusa Tenggara Timur', 25000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(20, 'Kalimantan Barat', 28000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(21, 'Kalimantan Tengah', 28000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(22, 'Kalimantan Selatan', 28000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(23, 'Kalimantan Timur', 28000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(24, 'Kalimantan Utara', 28000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(25, 'Sulawesi Utara', 30000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(26, 'Gorontalo', 30000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(27, 'Sulawesi Tengah', 30000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(28, 'Sulawesi Barat', 30000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(29, 'Sulawesi Selatan', 30000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(30, 'Sulawesi Tenggara', 30000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(31, 'Maluku', 40000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(32, 'Maluku Utara', 40000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(33, 'Papua', 55000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(34, 'Papua Barat', 55000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(35, 'Papua Barat Daya', 55000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(36, 'Papua Selatan', 55000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(37, 'Papua Tengah', 55000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04'),
(38, 'Papua Pegunungan', 55000, 1, '2026-11-27 06:36:30', '2026-12-02 05:47:04');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_26_120956_create_products_table', 1),
(5, '2026_11_26_120957_create_product_variants_table', 1),
(6, '2026_11_26_120959_create_flat_shipping_rates_table', 1),
(7, '2026_11_26_121000_create_orders_table', 1),
(8, '2026_11_26_121001_create_order_items_table', 1),
(9, '2026_11_26_121003_create_payments_table', 1),
(10, '2026_11_26_121004_create_shipping_logs_table', 1),
(11, '2026_11_29_151520_add_snap_token_to_payments_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tracking_token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `province` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `courier` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_cost` int UNSIGNED NOT NULL DEFAULT '0',
  `total_weight_gram` int UNSIGNED NOT NULL DEFAULT '0',
  `tracking_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `subtotal` int UNSIGNED NOT NULL,
  `grand_total` int UNSIGNED NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `expires_at` timestamp NULL DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `tracking_token`, `customer_name`, `customer_email`, `customer_phone`, `shipping_address`, `province`, `city`, `postal_code`, `courier`, `shipping_cost`, `total_weight_gram`, `tracking_number`, `shipped_at`, `subtotal`, `grand_total`, `status`, `expires_at`, `paid_at`, `notes`, `created_at`, `updated_at`) VALUES
(8, 'AL-20261201-0008', 'mlsnpotlR3sbwGZnXHUHtrA9mRXCTx6L82SV2oiu', 'Imanuel Reformata Hulu', 'imanuelhulu01@gmail.com', '+6285275363756', 'Jl. Bkkbn No.1', 'Sumatera Utara', 'Sibuluan', '22614', 'JNT', 20000, 230, 'JNT1234567890', '2026-12-01 16:46:05', 148000, 168000, 'completed', '2026-12-02 16:32:25', '2026-12-01 16:44:22', NULL, '2026-12-01 16:32:25', '2026-12-01 16:48:41'),
(9, 'AL-20261202-0009', 'naky0CAAgSMXkwPDVPkBKwGL9cV39wxMr6SpVOVl', 'Imanuel Reformata Hulu', 'imanuelhulu01@gmail.com', '+6285275363756', 'Jl. Bkkbn No.1', 'Sumatera Utara', 'Sibuluan', '22614', 'SiCepat', 20000, 140, NULL, NULL, 89000, 109000, 'expired', '2019-12-31 17:00:00', NULL, NULL, '2026-12-02 04:59:10', '2026-12-02 05:02:40'),
(10, 'AL-20261202-0010', 'vmd3Uolpm1RzJ4c1bzF6RTQ8ylujQnb7Bx7BLnBo', 'Imanuel Reformata Hulu', 'imanuelhulu01@gmail.com', '+6285275363756', 'Jl. Bkkbn No.1', 'Sumatera Utara', 'Sibuluan', '22614', 'JNT', 20000, 90, NULL, NULL, 59000, 79000, 'expired', '2019-12-31 17:00:00', NULL, NULL, '2026-12-02 05:04:35', '2026-12-02 05:07:05'),
(11, 'AL-20261130-0011', 'hYmzyH9GQlPR4MsQD5zAHouRb5vHiky3P8q94pKq', 'Eka Alika Wastuti', 'cagak.prastuti@example.net', '08772730996', 'Ds. Abdul. Muis No. 405', 'Aceh', 'Administrasi Jakarta Timur', '42027', 'JNE', 20000, 940, 'JNE4180911137', '2026-12-01 15:20:59', 565000, 585000, 'completed', '2026-12-01 15:08:59', '2026-11-30 15:20:59', '[demo]', '2026-11-30 15:08:59', '2026-12-01 15:20:59'),
(12, 'AL-20261127-0012', 'SHAHvoqXhXDxEAeBQM2CtCf2rF0xRHrsPysL7wof', 'Rika Nilam Kuswandari S.E.I', 'purnawati.kariman@example.net', '08313181646', 'Psr. Zamrud No. 796', 'Jambi', 'Tasikmalaya', '71134', 'SiCepat', 20000, 800, 'SICEPAT7807641609', '2026-11-28 17:06:01', 476000, 496000, 'completed', '2026-11-28 15:54:01', '2026-11-27 16:06:01', '[demo]', '2026-11-27 15:54:01', '2026-11-28 17:06:01'),
(13, 'AL-20261130-0013', 'vrM5b4TRenyckmY2e3TthH9ZIfqqZQo83WjIWobj', 'Kamila Lailasari', 'cyuniar@example.org', '08131718157', 'Gg. Radio No. 496', 'Papua Tengah', 'Probolinggo', '80044', 'JNE', 55000, 500, 'JNE6531802695', '2026-11-30 22:15:01', 325000, 380000, 'completed', '2026-11-30 17:03:01', '2026-11-29 17:15:01', '[demo]', '2026-11-29 17:03:01', '2026-11-30 22:15:01'),
(14, 'AL-20261130-0014', 'flAX5TNI6SqXkL4NUtdowArLQ2QWCPxGD8PpuTg3', 'Cengkir Gunarto', 'marbun.dono@example.com', '08257026146', 'Gg. Balikpapan No. 323', 'Aceh', 'Singkawang', '26344', 'JNE', 20000, 140, 'JNE5390389102', '2026-12-01 18:46:01', 89000, 109000, 'completed', '2026-12-01 16:34:01', '2026-11-30 16:46:01', '[demo]', '2026-11-30 16:34:01', '2026-12-01 18:46:01'),
(15, 'AL-20261127-0015', '0LfcaXw7x1MDDIZP0QhW7EvbBXCJahZSm1pVDugz', 'Ana Rahimah S.IP', 'shakila83@example.org', '08946044106', 'Ki. Bata Putih No. 494', 'Maluku Utara', 'Pematangsiantar', '74969', 'SiCepat', 40000, 520, 'SICEPAT9358848124', '2026-11-28 20:51:01', 298000, 338000, 'completed', '2026-11-28 14:39:01', '2026-11-27 14:51:01', '[demo]', '2026-11-27 14:39:01', '2026-11-28 20:51:01'),
(16, 'AL-20261127-0016', 'NVMLSROcrtrMQuIeo2boKldSp9qNFVnCDmXQOwsG', 'Jasmin Elisa Purwanti', 'firmansyah.mustika@example.net', '08585991283', 'Jln. HOS. Cjokroaminoto (Pasirkaliki) No. 991', 'Riau', 'Tarakan', '77977', 'SiCepat', 20000, 270, 'SICEPAT9733264513', '2026-11-28 22:57:01', 177000, 197000, 'shipped', '2026-11-28 16:45:01', '2026-11-27 16:57:01', '[demo]', '2026-11-27 16:45:01', '2026-11-28 22:57:01'),
(17, 'AL-20261130-0017', 'FrabyxgwDndt7DTbSkaBmQkEAKVbkdeNTmNgTZAy', 'Banara Saptono S.IP', 'januar.okta@example.org', '08893614276', 'Gg. Bass No. 592', 'Sumatera Utara', 'Kotamobagu', '55153', 'JNE', 10000, 520, 'JNE9439792894', '2026-12-01 14:53:01', 298000, 308000, 'shipped', '2026-12-01 15:41:01', '2026-11-30 15:53:01', '[demo]', '2026-11-30 15:41:01', '2026-12-01 14:53:01'),
(18, 'AL-20261130-0018', 'MfdQFT4VZDqbsBLf67QT4yLeui7TeRBDmrkh8rVk', 'Rahmi Ami Handayani', 'luwar07@example.org', '08825747388', 'Gg. Tubagus Ismail No. 896', 'Bali', 'Bukittinggi', '28207', 'JNT', 25000, 420, NULL, NULL, 267000, 292000, 'processing', '2026-12-01 15:36:01', '2026-11-30 15:48:01', '[demo]', '2026-11-30 15:36:01', '2026-11-30 15:48:01'),
(19, 'AL-20261129-0019', 'g7YOa3noV1122XHJv5CS5ZQwZoAINxHhFeHg7mic', 'Salsabila Hassanah', 'nugroho.ilyas@example.com', '08116534346', 'Kpg. Eka No. 87', 'Kepulauan Riau', 'Administrasi Jakarta Barat', '10142', 'JNT', 20000, 530, NULL, NULL, 326000, 346000, 'processing', '2026-11-30 07:36:01', '2026-11-29 07:48:01', '[demo]', '2026-11-29 07:36:01', '2026-11-29 07:48:01'),
(20, 'AL-20261129-0020', 'eLBvS4IbnlJFrLujtXzgoJqpfpuPJyD8TqCqWFrB', 'Adhiarja Harjasa Wasita M.M.', 'shakila22@example.net', '08110754513', 'Jln. Babadak No. 938', 'Sulawesi Tengah', 'Administrasi Jakarta Selatan', '33912', 'JNT', 30000, 510, NULL, NULL, 326000, 356000, 'paid', '2026-11-30 12:36:01', '2026-11-29 12:48:01', '[demo]', '2026-11-29 12:36:01', '2026-11-29 12:48:01'),
(21, 'AL-20261202-0021', 'DAIbecwj9JPJPeDi9qHTc9VUFllVYH74ReI1F7cQ', 'Kawaca Latupono', 'bakti.mangunsong@example.org', '08505887422', 'Ki. Adisumarmo No. 688', 'Sulawesi Selatan', 'Langsa', '62547', 'JNT', 30000, 680, NULL, NULL, 416000, 446000, 'paid', '2026-12-03 15:36:02', '2026-12-02 15:48:02', '[demo]', '2026-12-02 15:36:02', '2026-12-02 15:48:02'),
(22, 'AL-20261130-0022', '8Zual65RSVb4eLC5XDLWA5bTylVSWdWk8dAkRef0', 'Timbul Adriansyah S.Gz', 'mulya18@example.net', '08875475036', 'Gg. Pasteur No. 139', 'Sumatera Selatan', 'Dumai', '33042', 'JNE', 20000, 560, NULL, NULL, 356000, 376000, 'paid', '2026-12-01 11:36:02', '2026-11-30 11:48:02', '[demo]', '2026-11-30 11:36:02', '2026-11-30 11:48:02'),
(23, 'AL-20261202-0023', '0wSs4hRkCoEv6qRNXfbtG1Ofoz2fOUDQ59HPXC3B', 'Prayogo Mansur', 'rina.mardhiyah@example.org', '08732491513', 'Jr. Imam Bonjol No. 607', 'Lampung', 'Palopo', '54617', 'JNE', 20000, 90, NULL, NULL, 59000, 79000, 'pending', '2026-12-03 11:36:02', NULL, '[demo]', '2026-12-02 11:36:02', '2026-12-02 11:36:02'),
(24, 'AL-20261202-0024', 'IHBQi6rGkF173qHX1hVt0Fk6KUzFyYt4rsI6us5T', 'Maryadi Firmansyah', 'namaga.humaira@example.net', '08806558696', 'Psr. Bhayangkara No. 721', 'Jawa Barat', 'Tarakan', '69324', 'JNE', 12000, 320, NULL, NULL, 207000, 219000, 'pending', '2026-12-03 11:36:02', NULL, '[demo]', '2026-12-02 11:36:02', '2026-12-02 11:36:02'),
(25, 'AL-20261201-0025', 'ZdS6bpwPjrnf5eTFiaw6C9gqLl28yvyb9M9ddoyN', 'Johan Damanik', 'omahendra@example.net', '08996849534', 'Ds. Dipenogoro No. 9', 'Kalimantan Timur', 'Tegal', '49830', 'JNE', 28000, 580, NULL, NULL, 356000, 384000, 'cancelled', '2026-12-01 17:36:02', NULL, '[demo]', '2026-11-30 17:36:02', '2026-11-30 17:36:02'),
(26, 'AL-20261128-0026', 'bkeusITeDAruENTxVopOTbWJVNLK9AOPim0CGsTj', 'Respati Tamba', 'opung28@example.net', '08749325583', 'Kpg. Asia Afrika No. 981', 'Gorontalo', 'Prabumulih', '45059', 'JNE', 30000, 460, NULL, NULL, 296000, 326000, 'expired', '2026-11-28 17:36:02', NULL, '[demo]', '2026-11-27 17:36:02', '2026-11-27 17:36:02'),
(27, 'AL-20261203-0027', 'bNvZfmXETUrIdORVPdGWRfDZrHky02akZWKF8DRX', 'Imanuel Danang Hulu', 'imanuelhulu01@gmail.com', '+6285275363756', 'Jl. Bkkbn No.1', 'Sumatera Utara', 'Sibuluan', '22614', 'JNE', 10000, 90, NULL, NULL, 59000, 69000, 'pending', '2026-12-03 17:52:34', NULL, NULL, '2026-12-02 17:52:34', '2026-12-02 17:52:34');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_variant_id` bigint UNSIGNED NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `variant_label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int UNSIGNED NOT NULL,
  `quantity` int UNSIGNED NOT NULL,
  `subtotal` int UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_variant_id`, `product_name`, `variant_label`, `price`, `quantity`, `subtotal`, `created_at`, `updated_at`) VALUES
(14, 8, 10, 'Rimba Pagi', '30 ml', 59000, 1, 59000, '2026-12-01 16:32:25', '2026-12-01 16:32:25'),
(15, 8, 8, 'Kayu Cendana', '50 ml', 89000, 1, 89000, '2026-12-01 16:32:25', '2026-12-01 16:32:25'),
(16, 9, 17, 'Lemon Sereh', '50 ml', 89000, 1, 89000, '2026-12-02 04:59:10', '2026-12-02 04:59:10'),
(17, 10, 1, 'Aurora Petal', '30 ml', 59000, 1, 59000, '2026-12-02 05:04:35', '2026-12-02 05:04:35'),
(18, 11, 2, 'Aurora Petal', '50 ml', 89000, 1, 89000, '2026-11-30 15:08:59', '2026-11-30 15:08:59'),
(19, 11, 15, 'Jeruk Kasturi', '100 ml', 149000, 2, 298000, '2026-11-30 15:08:59', '2026-11-30 15:08:59'),
(20, 11, 17, 'Lemon Sereh', '50 ml', 89000, 2, 178000, '2026-11-30 15:08:59', '2026-11-30 15:08:59'),
(21, 12, 3, 'Aurora Petal', '100 ml', 149000, 2, 298000, '2026-11-27 15:54:01', '2026-11-27 15:54:01'),
(22, 12, 17, 'Lemon Sereh', '50 ml', 89000, 2, 178000, '2026-11-27 15:54:01', '2026-11-27 15:54:01'),
(23, 13, 2, 'Aurora Petal', '50 ml', 89000, 1, 89000, '2026-11-29 17:03:01', '2026-11-29 17:03:01'),
(24, 13, 19, 'Amber Senja', '30 ml', 59000, 2, 118000, '2026-11-29 17:03:01', '2026-11-29 17:03:01'),
(25, 13, 22, 'Musk Pasir', '30 ml', 59000, 2, 118000, '2026-11-29 17:03:01', '2026-11-29 17:03:01'),
(26, 14, 2, 'Aurora Petal', '50 ml', 89000, 1, 89000, '2026-11-30 16:34:01', '2026-11-30 16:34:01'),
(27, 15, 6, 'Melati Senja', '100 ml', 149000, 1, 149000, '2026-11-27 14:39:01', '2026-11-27 14:39:01'),
(28, 15, 12, 'Rimba Pagi', '100 ml', 149000, 1, 149000, '2026-11-27 14:39:01', '2026-11-27 14:39:01'),
(29, 16, 13, 'Jeruk Kasturi', '30 ml', 59000, 1, 59000, '2026-11-27 16:45:01', '2026-11-27 16:45:01'),
(30, 16, 16, 'Lemon Sereh', '30 ml', 59000, 2, 118000, '2026-11-27 16:45:01', '2026-11-27 16:45:01'),
(31, 17, 6, 'Melati Senja', '100 ml', 149000, 2, 298000, '2026-11-30 15:41:01', '2026-11-30 15:41:01'),
(32, 18, 11, 'Rimba Pagi', '50 ml', 89000, 1, 89000, '2026-11-30 15:36:01', '2026-11-30 15:36:01'),
(33, 18, 17, 'Lemon Sereh', '50 ml', 89000, 2, 178000, '2026-11-30 15:36:01', '2026-11-30 15:36:01'),
(34, 19, 4, 'Melati Senja', '30 ml', 59000, 2, 118000, '2026-11-29 07:36:01', '2026-11-29 07:36:01'),
(35, 19, 18, 'Lemon Sereh', '100 ml', 149000, 1, 149000, '2026-11-29 07:36:01', '2026-11-29 07:36:01'),
(36, 19, 19, 'Amber Senja', '30 ml', 59000, 1, 59000, '2026-11-29 07:36:01', '2026-11-29 07:36:01'),
(37, 20, 8, 'Kayu Cendana', '50 ml', 89000, 2, 178000, '2026-11-29 12:36:01', '2026-11-29 12:36:01'),
(38, 20, 10, 'Rimba Pagi', '30 ml', 59000, 1, 59000, '2026-11-29 12:36:01', '2026-11-29 12:36:01'),
(39, 20, 20, 'Amber Senja', '50 ml', 89000, 1, 89000, '2026-11-29 12:36:01', '2026-11-29 12:36:01'),
(40, 21, 9, 'Kayu Cendana', '100 ml', 149000, 1, 149000, '2026-12-02 15:36:02', '2026-12-02 15:36:02'),
(41, 21, 11, 'Rimba Pagi', '50 ml', 89000, 2, 178000, '2026-12-02 15:36:02', '2026-12-02 15:36:02'),
(42, 21, 14, 'Jeruk Kasturi', '50 ml', 89000, 1, 89000, '2026-12-02 15:36:02', '2026-12-02 15:36:02'),
(43, 22, 17, 'Lemon Sereh', '50 ml', 89000, 2, 178000, '2026-11-30 11:36:02', '2026-11-30 11:36:02'),
(44, 22, 23, 'Musk Pasir', '50 ml', 89000, 2, 178000, '2026-11-30 11:36:02', '2026-11-30 11:36:02'),
(45, 23, 4, 'Melati Senja', '30 ml', 59000, 1, 59000, '2026-12-02 11:36:02', '2026-12-02 11:36:02'),
(46, 24, 4, 'Melati Senja', '30 ml', 59000, 1, 59000, '2026-12-02 11:36:02', '2026-12-02 11:36:02'),
(47, 24, 5, 'Melati Senja', '50 ml', 89000, 1, 89000, '2026-12-02 11:36:02', '2026-12-02 11:36:02'),
(48, 24, 19, 'Amber Senja', '30 ml', 59000, 1, 59000, '2026-12-02 11:36:02', '2026-12-02 11:36:02'),
(49, 25, 5, 'Melati Senja', '50 ml', 89000, 1, 89000, '2026-11-30 17:36:02', '2026-11-30 17:36:02'),
(50, 25, 6, 'Melati Senja', '100 ml', 149000, 1, 149000, '2026-11-30 17:36:02', '2026-11-30 17:36:02'),
(51, 25, 16, 'Lemon Sereh', '30 ml', 59000, 2, 118000, '2026-11-30 17:36:02', '2026-11-30 17:36:02'),
(52, 26, 4, 'Melati Senja', '30 ml', 59000, 2, 118000, '2026-11-27 17:36:02', '2026-11-27 17:36:02'),
(53, 26, 14, 'Jeruk Kasturi', '50 ml', 89000, 1, 89000, '2026-11-27 17:36:02', '2026-11-27 17:36:02'),
(54, 26, 23, 'Musk Pasir', '50 ml', 89000, 1, 89000, '2026-11-27 17:36:02', '2026-11-27 17:36:02'),
(55, 27, 1, 'Aurora Petal', '30 ml', 59000, 1, 59000, '2026-12-02 17:52:34', '2026-12-02 17:52:34');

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
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `midtrans_order_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `snap_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gross_amount` int UNSIGNED NOT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `raw_payload` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `midtrans_order_id`, `snap_token`, `transaction_id`, `payment_type`, `transaction_status`, `gross_amount`, `paid_at`, `raw_payload`, `created_at`, `updated_at`) VALUES
(3, 8, 'AL-20261201-0008-1', 'abf1d3ab-20ba-4c01-8595-d9af2dba3ddf', 'd50bdcf5-44c0-42e6-a879-917a403ad404', 'qris', 'settlement', 168000, '2026-12-01 16:44:22', '{\"issuer\": \"gopay\", \"pop_id\": \"49bdfecb-b1b9-4621-a5a3-343048bea7d4\", \"acquirer\": \"gopay\", \"currency\": \"IDR\", \"order_id\": \"AL-20261201-0008-1\", \"expiry_time\": \"2026-12-02 23:32:27\", \"merchant_id\": \"M907509372\", \"status_code\": \"200\", \"fraud_status\": \"accept\", \"gross_amount\": \"168000.00\", \"payment_type\": \"qris\", \"signature_key\": \"311169062b8878415cbfe310caaec906eee632678dec3317eed9e697fe66837fc27cbd37ca1bb3c317abb13c020a12beaa53904ad35769167bdb40509786918a\", \"status_message\": \"midtrans payment notification\", \"transaction_id\": \"d50bdcf5-44c0-42e6-a879-917a403ad404\", \"settlement_time\": \"2026-12-01 23:44:22\", \"customer_details\": {\"email\": \"imanuelhulu01@gmail.com\", \"phone\": \"+6285275363756\", \"full_name\": \"Imanuel Reformata Hulu\"}, \"transaction_time\": \"2026-12-01 23:34:20\", \"transaction_type\": \"on-us\", \"transaction_status\": \"settlement\", \"merchant_cross_reference_id\": \"d6488c2a-3ae5-4680-9184-577c408aa443\"}', '2026-12-01 16:32:27', '2026-12-01 16:44:21'),
(4, 9, 'AL-20261202-0009-1', '9a9b2ad9-d7f7-4d61-a0df-060f1522298a', NULL, NULL, NULL, 109000, NULL, NULL, '2026-12-02 04:59:12', '2026-12-02 04:59:21'),
(5, 10, 'AL-20261202-0010-1', '6b581729-4a8c-4b11-baf4-30adc6c44f62', NULL, NULL, NULL, 79000, NULL, NULL, '2026-12-02 05:04:35', '2026-12-02 05:04:36'),
(6, 11, 'AL-20261130-0011-1', NULL, '05807d26-e0c8-4c18-a620-51864bfd1928', 'qris', 'settlement', 585000, '2026-11-30 15:20:59', NULL, '2026-11-30 15:08:59', '2026-11-30 15:20:59'),
(7, 12, 'AL-20261127-0012-1', NULL, 'd1717477-c258-4aaf-907f-4ea14e3759f5', 'gopay', 'settlement', 496000, '2026-11-27 16:06:01', NULL, '2026-11-27 15:54:01', '2026-11-27 16:06:01'),
(8, 13, 'AL-20261130-0013-1', NULL, '841b8bb7-789f-4f1c-9cb6-52f4428a0f0f', 'bank_transfer', 'settlement', 380000, '2026-11-29 17:15:01', NULL, '2026-11-29 17:03:01', '2026-11-29 17:15:01'),
(9, 14, 'AL-20261130-0014-1', NULL, '10617b92-1bf8-43e1-ba3a-95bf26ddd371', 'qris', 'settlement', 109000, '2026-11-30 16:46:01', NULL, '2026-11-30 16:34:01', '2026-11-30 16:46:01'),
(10, 15, 'AL-20261127-0015-1', NULL, '4c6d9927-afcf-4fdb-a52d-58c7a590dc31', 'bank_transfer', 'settlement', 338000, '2026-11-27 14:51:01', NULL, '2026-11-27 14:39:01', '2026-11-27 14:51:01'),
(11, 16, 'AL-20261127-0016-1', NULL, 'c1016af0-2c4d-4d2c-b2de-8c2dd941e2d1', 'gopay', 'settlement', 197000, '2026-11-27 16:57:01', NULL, '2026-11-27 16:45:01', '2026-11-27 16:57:01'),
(12, 17, 'AL-20261130-0017-1', NULL, 'b61e2bba-5ab6-418a-be86-db7c025a38b2', 'qris', 'settlement', 308000, '2026-11-30 15:53:01', NULL, '2026-11-30 15:41:01', '2026-11-30 15:53:01'),
(13, 18, 'AL-20261130-0018-1', NULL, '92e19a65-8132-464b-bbe7-18ee3b23c62d', 'gopay', 'settlement', 292000, '2026-11-30 15:48:01', NULL, '2026-11-30 15:36:01', '2026-11-30 15:48:01'),
(14, 19, 'AL-20261129-0019-1', NULL, 'fe3f0bef-f9e3-47e2-86b1-b0ad917895a5', 'bank_transfer', 'settlement', 346000, '2026-11-29 07:48:01', NULL, '2026-11-29 07:36:01', '2026-11-29 07:48:01'),
(15, 20, 'AL-20261129-0020-1', NULL, 'cb8d6508-3f2c-4b2b-8243-24e347bddeea', 'gopay', 'settlement', 356000, '2026-11-29 12:48:01', NULL, '2026-11-29 12:36:01', '2026-11-29 12:48:01'),
(16, 21, 'AL-20261202-0021-1', NULL, 'd4ab0526-1973-4766-a6bb-38a66e22f5d9', 'qris', 'settlement', 446000, '2026-12-02 15:48:02', NULL, '2026-12-02 15:36:02', '2026-12-02 15:48:02'),
(17, 22, 'AL-20261130-0022-1', NULL, 'adf73029-3f87-4990-b836-d7515804b9cc', 'qris', 'settlement', 376000, '2026-11-30 11:48:02', NULL, '2026-11-30 11:36:02', '2026-11-30 11:48:02'),
(18, 27, 'AL-20261203-0027-1', 'fb863e6c-44f6-45cd-9d53-f042b801e5b7', NULL, NULL, NULL, 69000, NULL, NULL, '2026-12-02 17:52:56', '2026-12-02 17:53:04');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `aroma_family` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `top_notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `middle_notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `base_notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `description`, `aroma_family`, `top_notes`, `middle_notes`, `base_notes`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Aurora Petal', 'aurora-petal', 'Aroma bunga segar dengan sentuhan lembut, cocok dipakai setiap hari untuk aktivitas kantor maupun santai.', 'floral', 'Bergamot, mawar segar', 'Melati, peony', 'Musk lembut, vanila', 'products/aurora-petal-zunwy8.jpg', 1, '2026-11-27 06:36:29', '2026-12-03 13:53:53'),
(2, 'Melati Senja', 'melati-senja', 'Melati hangat yang menenangkan, pas untuk menutup hari.', 'floral', 'Mandarin, pir', 'Melati sambac, ylang-ylang', 'Kayu cendana, musk', 'products/melati-senja-ojkrlf.jpg', 1, '2026-11-27 06:36:29', '2026-12-03 13:53:35'),
(3, 'Kayu Cendana', 'kayu-cendana', 'Hangat dan berkarakter, aroma kayu elegan untuk acara santai maupun formal.', 'woody', 'Kapulaga, jahe', 'Cendana, cedar', 'Amber kayu, vetiver', 'products/kayu-cendana-vj4xu7.jpg', 1, '2026-11-27 06:36:29', '2026-12-03 13:53:21'),
(4, 'Rimba Pagi', 'rimba-pagi', 'Segar seperti udara hutan selepas hujan.', 'woody', 'Daun hijau, pinus', 'Cedar, lumut', 'Patchouli, oakmoss', 'products/rimba-pagi-eskggc.jpg', 1, '2026-11-27 06:36:29', '2026-12-03 13:53:04'),
(5, 'Jeruk Kasturi', 'jeruk-kasturi', 'Segar dan ceria, aroma jeruk kasturi yang menyemangati aktivitas pagi.', 'citrus', 'Jeruk kasturi, lemon', 'Neroli, daun mint', 'Musk putih, kayu ringan', 'products/jeruk-kasturi-mqfczo.jpg', 1, '2026-11-27 06:36:29', '2026-12-03 13:52:44'),
(6, 'Lemon Sereh', 'lemon-sereh', 'Lemon dan sereh yang bersih dan menyegarkan sepanjang hari.', 'citrus', 'Lemon, sereh', 'Daun jeruk, teh hijau', 'Musk bersih, cedar', 'products/lemon-sereh-ie5elf.jpg', 1, '2026-11-27 06:36:29', '2026-12-03 13:52:22'),
(7, 'Amber Senja', 'amber-senja', 'Hangat dan lembut, amber manis untuk suasana sore hingga malam.', 'musk_amber', 'Jahe, kayu manis', 'Amber, kemenyan', 'Vanila, musk', 'products/amber-senja-mcl6aw.jpg', 1, '2026-11-27 06:36:29', '2026-12-03 13:51:59'),
(8, 'Musk Pasir', 'musk-pasir', 'Musk lembut yang bersih, seperti aroma kulit selepas mandi.', 'musk_amber', 'Bergamot, pir', 'Musk putih, iris', 'Amber, kayu cendana', 'products/musk-pasir-lpp16g.jpg', 1, '2026-11-27 06:36:29', '2026-12-03 13:51:33');

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `sku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size_ml` smallint UNSIGNED NOT NULL,
  `price` int UNSIGNED NOT NULL,
  `stock` int UNSIGNED NOT NULL DEFAULT '0',
  `weight_gram` int UNSIGNED NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `sku`, `size_ml`, `price`, `stock`, `weight_gram`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'AL-1-30', 30, 59000, 24, 90, 1, '2026-11-27 06:36:29', '2026-12-02 17:52:34'),
(2, 1, 'AL-1-50', 50, 89000, 25, 140, 1, '2026-11-27 06:36:29', '2026-11-27 19:36:54'),
(3, 1, 'AL-1-100', 100, 149000, 25, 260, 1, '2026-11-27 06:36:29', '2026-11-27 06:36:29'),
(4, 2, 'AL-2-30', 30, 59000, 25, 90, 1, '2026-11-27 06:36:29', '2026-11-27 06:36:29'),
(5, 2, 'AL-2-50', 50, 89000, 25, 140, 1, '2026-11-27 06:36:29', '2026-11-27 06:36:29'),
(6, 2, 'AL-2-100', 100, 149000, 25, 260, 1, '2026-11-27 06:36:29', '2026-11-27 19:22:36'),
(7, 3, 'AL-3-30', 30, 59000, 25, 90, 1, '2026-11-27 06:36:29', '2026-11-27 19:22:36'),
(8, 3, 'AL-3-50', 50, 89000, 24, 140, 1, '2026-11-27 06:36:29', '2026-12-01 16:32:22'),
(9, 3, 'AL-3-100', 100, 149000, 25, 260, 1, '2026-11-27 06:36:29', '2026-11-27 06:36:29'),
(10, 4, 'AL-4-30', 30, 59000, 24, 90, 1, '2026-11-27 06:36:29', '2026-12-01 16:32:22'),
(11, 4, 'AL-4-50', 50, 89000, 25, 140, 1, '2026-11-27 06:36:29', '2026-11-27 06:36:29'),
(12, 4, 'AL-4-100', 100, 149000, 25, 260, 1, '2026-11-27 06:36:29', '2026-11-27 06:36:29'),
(13, 5, 'AL-5-30', 30, 59000, 25, 90, 1, '2026-11-27 06:36:29', '2026-11-29 22:29:36'),
(14, 5, 'AL-5-50', 50, 89000, 25, 140, 1, '2026-11-27 06:36:29', '2026-11-27 06:36:29'),
(15, 5, 'AL-5-100', 100, 149000, 25, 260, 1, '2026-11-27 06:36:29', '2026-11-27 06:36:29'),
(16, 6, 'AL-6-30', 30, 59000, 25, 90, 1, '2026-11-27 06:36:29', '2026-11-29 22:09:50'),
(17, 6, 'AL-6-50', 50, 89000, 25, 140, 1, '2026-11-27 06:36:29', '2026-12-02 05:02:40'),
(18, 6, 'AL-6-100', 100, 149000, 25, 260, 1, '2026-11-27 06:36:29', '2026-11-27 06:36:29'),
(19, 7, 'AL-7-30', 30, 59000, 25, 90, 1, '2026-11-27 06:36:29', '2026-11-27 06:36:29'),
(20, 7, 'AL-7-50', 50, 89000, 25, 140, 1, '2026-11-27 06:36:29', '2026-11-27 06:36:29'),
(21, 7, 'AL-7-100', 100, 149000, 25, 260, 1, '2026-11-27 06:36:29', '2026-11-27 06:36:29'),
(22, 8, 'AL-8-30', 30, 59000, 25, 90, 1, '2026-11-27 06:36:29', '2026-11-27 06:36:29'),
(23, 8, 'AL-8-50', 50, 89000, 25, 140, 1, '2026-11-27 06:36:29', '2026-11-29 22:29:36'),
(24, 8, 'AL-8-100', 100, 149000, 25, 260, 1, '2026-11-27 06:36:29', '2026-11-27 06:36:29');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('5OEvJzAMRky5EA7WeRIX9ZFYkAYP9jZAyt6XBYef', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJmNEpKdk5leUdXUDdTU3R5V05qNjNaN0pCT0dNaGJ5YzZmS05UMTQ4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2Fyb21hbG9rYS50ZXN0Iiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796231676),
('aKzxrdqJJO9dC0O10yrtRiz4K5T2IBDDhLZeatLd', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI2dGY5TnI2VmlpekhhY2E3MEtjMVM3YVAzdHQ3ZURnMG9PQmR4aWpDIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2Fyb21hbG9rYS50ZXN0XC9wZXNhbmFuXC9iZXJoYXNpbFwvYk52WmZtWEVUVXJJZE9SVlBkR1dSZkRackhreTAyYWtaV0tGOERSWD9iYXlhcj0xIiwicm91dGUiOiJvcmRlcnMuc3VjY2VzcyJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInVybCI6W10sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjgyZWY1MGM1ZGYzZmQxOTdkYzJjMTY5OWI1M2M4NjliYmFlNzhkOTQ5ZTg2ZmM2NmU3Y2VlM2Q1ZDZmZGQ2OTYifQ==', 1796233984),
('c6nyNPoNwH974WIKh8hxZEkxk8Tp3oSrp9D3KVG6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ5TERZZGtucXhTUnY1enZ0b1loSHl4TUxVeklyNG1rWHI0Um9PcjdyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2Fyb21hbG9rYS50ZXN0XC90ZW50YW5nLWthbWkiLCJyb3V0ZSI6InBhZ2VzLmFib3V0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796259000),
('drAdXYXgsmkbqZnN7MdujK6QYqAJ9drDvOz5MhTc', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJtOHcySW95NkxJWkxORDRzc0Uxc0VGd3BZMlhhU29YT0lmZnhyT3RDIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2Fyb21hbG9rYS50ZXN0XC9hZG1pblwvcGVzYW5hbiIsInJvdXRlIjoiYWRtaW4ub3JkZXJzLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwidXJsIjpbXSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiODJlZjUwYzVkZjNmZDE5N2RjMmMxNjk5YjUzYzg2OWJiYWU3OGQ5NDllODZmYzY2ZTdjZWUzZDVkNmZkZDY5NiJ9', 1796309775),
('IvNI5UmELbwKQyxUryG3WQROl9SN9lEXj0cQU0Bc', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIxN3VFSVZ0QUxrNXY3V1hGRUdIZWpFb1RCUnBYM2pwTkdpN2xGUzAxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2Fyb21hbG9rYS50ZXN0Iiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796403178),
('WFqyYXljJadokchqcnfc5uWVHUjOPuVrUz8m7cbn', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJjdWdjWDdoZ2NQUjBBRUlDVG96SFlFbGg0TXNya1I3b3dibFc3QTB0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2Fyb21hbG9rYS50ZXN0Iiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796231677),
('zmvYkRtL2IJvqMOxNTBrAtsUI1drDNpKz1cc4uXz', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIyWmZjd3l0bVY1R21SNnlDNjBUTmQ2UXhudFRZMms3SktPNU01VmwxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2Fyb21hbG9rYS50ZXN0Iiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796283653);

-- --------------------------------------------------------

--
-- Table structure for table `shipping_logs`
--

CREATE TABLE `shipping_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `status_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shipping_logs`
--

INSERT INTO `shipping_logs` (`id`, `order_id`, `status_text`, `note`, `created_at`, `updated_at`) VALUES
(16, 8, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-12-01 16:32:25', '2026-12-01 16:32:25'),
(17, 8, 'Pembayaran diterima', 'Metode: QRIS.', '2026-12-01 16:44:21', '2026-12-01 16:44:21'),
(18, 8, 'Pesanan diproses', 'Pesanan sedang dikemas.', '2026-12-01 16:45:51', '2026-12-01 16:45:51'),
(19, 8, 'Pesanan dikirim', 'Dikirim dengan JNT, nomor resi JNT1234567890.', '2026-12-01 16:46:05', '2026-12-01 16:46:05'),
(20, 8, 'Update pengiriman', 'Paket sedang diantar ke kota Medan', '2026-12-01 16:47:24', '2026-12-01 16:47:24'),
(21, 8, 'Update pengiriman', 'pesanan telah tiba di lokasi pengantaran', '2026-12-01 16:48:29', '2026-12-01 16:48:29'),
(22, 8, 'Pesanan diterima', 'Paket telah diterima pembeli.', '2026-12-01 16:48:41', '2026-12-01 16:48:41'),
(23, 9, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-12-02 04:59:10', '2026-12-02 04:59:10'),
(24, 9, 'Pesanan kedaluwarsa', 'Batas waktu pembayaran habis. Stok dikembalikan.', '2026-12-02 05:02:40', '2026-12-02 05:02:40'),
(25, 10, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-12-02 05:04:35', '2026-12-02 05:04:35'),
(26, 10, 'Pesanan kedaluwarsa', 'Batas waktu pembayaran habis. Stok dikembalikan.', '2026-12-02 05:07:05', '2026-12-02 05:07:05'),
(27, 11, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-11-30 15:08:59', '2026-11-30 15:08:59'),
(28, 11, 'Pembayaran diterima', 'Metode: QRIS.', '2026-11-30 15:20:59', '2026-11-30 15:20:59'),
(29, 11, 'Pesanan diproses', 'Pesanan sedang dikemas.', '2026-11-30 16:20:59', '2026-11-30 16:20:59'),
(30, 11, 'Pesanan dikirim', 'Dikirim dengan JNE, nomor resi JNE4180911137.', '2026-12-01 15:20:59', '2026-12-01 15:20:59'),
(31, 11, 'Update pengiriman', 'Paket tiba di hub kota tujuan.', '2026-12-01 21:20:59', '2026-12-01 21:20:59'),
(32, 11, 'Pesanan diterima', 'Paket telah diterima pembeli.', '2026-12-02 15:20:59', '2026-12-02 15:20:59'),
(33, 12, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-11-27 15:54:01', '2026-11-27 15:54:01'),
(34, 12, 'Pembayaran diterima', 'Metode: GoPay.', '2026-11-27 16:06:01', '2026-11-27 16:06:01'),
(35, 12, 'Pesanan diproses', 'Pesanan sedang dikemas.', '2026-11-27 17:06:01', '2026-11-27 17:06:01'),
(36, 12, 'Pesanan dikirim', 'Dikirim dengan SiCepat, nomor resi SICEPAT7807641609.', '2026-11-28 17:06:01', '2026-11-28 17:06:01'),
(37, 12, 'Update pengiriman', 'Paket tiba di hub kota tujuan.', '2026-11-28 23:06:01', '2026-11-28 23:06:01'),
(38, 12, 'Pesanan diterima', 'Paket telah diterima pembeli.', '2026-11-29 17:06:01', '2026-11-29 17:06:01'),
(39, 13, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-11-29 17:03:01', '2026-11-29 17:03:01'),
(40, 13, 'Pembayaran diterima', 'Metode: Transfer Bank (Virtual Account).', '2026-11-29 17:15:01', '2026-11-29 17:15:01'),
(41, 13, 'Pesanan diproses', 'Pesanan sedang dikemas.', '2026-11-29 18:15:01', '2026-11-29 18:15:01'),
(42, 13, 'Pesanan dikirim', 'Dikirim dengan JNE, nomor resi JNE6531802695.', '2026-11-30 22:15:01', '2026-11-30 22:15:01'),
(43, 13, 'Update pengiriman', 'Paket tiba di hub kota tujuan.', '2026-12-01 04:15:01', '2026-12-01 04:15:01'),
(44, 13, 'Pesanan diterima', 'Paket telah diterima pembeli.', '2026-12-01 22:15:01', '2026-12-01 22:15:01'),
(45, 14, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-11-30 16:34:01', '2026-11-30 16:34:01'),
(46, 14, 'Pembayaran diterima', 'Metode: QRIS.', '2026-11-30 16:46:01', '2026-11-30 16:46:01'),
(47, 14, 'Pesanan diproses', 'Pesanan sedang dikemas.', '2026-11-30 17:46:01', '2026-11-30 17:46:01'),
(48, 14, 'Pesanan dikirim', 'Dikirim dengan JNE, nomor resi JNE5390389102.', '2026-12-01 18:46:01', '2026-12-01 18:46:01'),
(49, 14, 'Update pengiriman', 'Paket tiba di hub kota tujuan.', '2026-12-02 00:46:01', '2026-12-02 00:46:01'),
(50, 14, 'Pesanan diterima', 'Paket telah diterima pembeli.', '2026-12-02 17:36:01', '2026-12-02 17:36:01'),
(51, 15, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-11-27 14:39:01', '2026-11-27 14:39:01'),
(52, 15, 'Pembayaran diterima', 'Metode: Transfer Bank (Virtual Account).', '2026-11-27 14:51:01', '2026-11-27 14:51:01'),
(53, 15, 'Pesanan diproses', 'Pesanan sedang dikemas.', '2026-11-27 15:51:01', '2026-11-27 15:51:01'),
(54, 15, 'Pesanan dikirim', 'Dikirim dengan SiCepat, nomor resi SICEPAT9358848124.', '2026-11-28 20:51:01', '2026-11-28 20:51:01'),
(55, 15, 'Update pengiriman', 'Paket tiba di hub kota tujuan.', '2026-11-29 02:51:01', '2026-11-29 02:51:01'),
(56, 15, 'Pesanan diterima', 'Paket telah diterima pembeli.', '2026-11-29 20:51:01', '2026-11-29 20:51:01'),
(57, 16, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-11-27 16:45:01', '2026-11-27 16:45:01'),
(58, 16, 'Pembayaran diterima', 'Metode: GoPay.', '2026-11-27 16:57:01', '2026-11-27 16:57:01'),
(59, 16, 'Pesanan diproses', 'Pesanan sedang dikemas.', '2026-11-27 17:57:01', '2026-11-27 17:57:01'),
(60, 16, 'Pesanan dikirim', 'Dikirim dengan SiCepat, nomor resi SICEPAT9733264513.', '2026-11-28 22:57:01', '2026-11-28 22:57:01'),
(61, 16, 'Update pengiriman', 'Paket tiba di hub kota tujuan.', '2026-11-29 04:57:01', '2026-11-29 04:57:01'),
(62, 17, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-11-30 15:41:01', '2026-11-30 15:41:01'),
(63, 17, 'Pembayaran diterima', 'Metode: QRIS.', '2026-11-30 15:53:01', '2026-11-30 15:53:01'),
(64, 17, 'Pesanan diproses', 'Pesanan sedang dikemas.', '2026-11-30 16:53:01', '2026-11-30 16:53:01'),
(65, 17, 'Pesanan dikirim', 'Dikirim dengan JNE, nomor resi JNE9439792894.', '2026-12-01 14:53:01', '2026-12-01 14:53:01'),
(66, 17, 'Update pengiriman', 'Paket tiba di hub kota tujuan.', '2026-12-01 20:53:01', '2026-12-01 20:53:01'),
(67, 18, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-11-30 15:36:01', '2026-11-30 15:36:01'),
(68, 18, 'Pembayaran diterima', 'Metode: GoPay.', '2026-11-30 15:48:01', '2026-11-30 15:48:01'),
(69, 18, 'Pesanan diproses', 'Pesanan sedang dikemas.', '2026-11-30 16:48:01', '2026-11-30 16:48:01'),
(70, 19, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-11-29 07:36:01', '2026-11-29 07:36:01'),
(71, 19, 'Pembayaran diterima', 'Metode: Transfer Bank (Virtual Account).', '2026-11-29 07:48:01', '2026-11-29 07:48:01'),
(72, 19, 'Pesanan diproses', 'Pesanan sedang dikemas.', '2026-11-29 08:48:01', '2026-11-29 08:48:01'),
(73, 20, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-11-29 12:36:01', '2026-11-29 12:36:01'),
(74, 20, 'Pembayaran diterima', 'Metode: GoPay.', '2026-11-29 12:48:01', '2026-11-29 12:48:01'),
(75, 21, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-12-02 15:36:02', '2026-12-02 15:36:02'),
(76, 21, 'Pembayaran diterima', 'Metode: QRIS.', '2026-12-02 15:48:02', '2026-12-02 15:48:02'),
(77, 22, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-11-30 11:36:02', '2026-11-30 11:36:02'),
(78, 22, 'Pembayaran diterima', 'Metode: QRIS.', '2026-11-30 11:48:02', '2026-11-30 11:48:02'),
(79, 23, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-12-02 11:36:02', '2026-12-02 11:36:02'),
(80, 24, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-12-02 11:36:02', '2026-12-02 11:36:02'),
(81, 25, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-11-30 17:36:02', '2026-11-30 17:36:02'),
(82, 25, 'Pesanan dibatalkan', 'Pesanan dibatalkan oleh admin. Stok dikembalikan.', '2026-11-30 18:06:02', '2026-11-30 18:06:02'),
(83, 26, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-11-27 17:36:02', '2026-11-27 17:36:02'),
(84, 26, 'Pesanan kedaluwarsa', 'Batas waktu pembayaran habis. Stok dikembalikan.', '2026-11-28 17:36:02', '2026-11-28 17:36:02'),
(85, 27, 'Pesanan dibuat', 'Menunggu pembayaran.', '2026-12-02 17:52:35', '2026-12-02 17:52:35');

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
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin AromaLoka', 'admin@aromaloka.test', NULL, '$2y$12$eASm9pR3AKiuJuERMFwIRuwQMeiaEQt4eorhe18ac.KX4LZoV8bQ.', NULL, '2026-11-27 06:36:29', '2026-12-02 17:32:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `flat_shipping_rates`
--
ALTER TABLE `flat_shipping_rates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `flat_shipping_rates_province_unique` (`province`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD UNIQUE KEY `orders_tracking_token_unique` (`tracking_token`),
  ADD KEY `orders_status_index` (`status`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_variant_id_foreign` (`product_variant_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_midtrans_order_id_unique` (`midtrans_order_id`),
  ADD KEY `payments_order_id_foreign` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_variants_sku_unique` (`sku`),
  ADD KEY `product_variants_product_id_foreign` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `shipping_logs`
--
ALTER TABLE `shipping_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shipping_logs_order_id_foreign` (`order_id`);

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
-- AUTO_INCREMENT for table `flat_shipping_rates`
--
ALTER TABLE `flat_shipping_rates`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `shipping_logs`
--
ALTER TABLE `shipping_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shipping_logs`
--
ALTER TABLE `shipping_logs`
  ADD CONSTRAINT `shipping_logs_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
