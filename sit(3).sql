-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 29, 2026 at 08:00 PM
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
-- Database: `sit`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action_type` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-daily_sales', 'd:0;', 2092842338),
('laravel-cache-last_reset_date', 's:10:\"2026-04-30\";', 2092842338);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `credit_transactions`
--

CREATE TABLE `credit_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `cashier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` enum('Top-Up','Deduction') NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `new_balance` decimal(8,2) NOT NULL,
  `reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `credit_transactions`
--

INSERT INTO `credit_transactions` (`id`, `user_id`, `cashier_id`, `type`, `amount`, `new_balance`, `reason`, `created_at`, `updated_at`) VALUES
(1, 8, 7, 'Top-Up', 1000.00, 1000.00, 'Customer Requested Top-Up Approved (Req ID: 1)', '2026-04-29 17:04:54', '2026-04-29 17:04:54');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `item_code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `price` decimal(8,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `low_stock_threshold` int(11) DEFAULT NULL,
  `original_quantity` int(11) DEFAULT NULL,
  `status` enum('In Stock','Low Stock','Out of Stock') NOT NULL DEFAULT 'In Stock',
  `category` varchar(50) NOT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `item_code`, `name`, `description`, `images`, `price`, `quantity`, `low_stock_threshold`, `original_quantity`, `status`, `category`, `is_available`, `created_at`, `updated_at`) VALUES
(3, 'MI0003', 'Pork Adobo', NULL, '[\"menu-items\\/po4o75LbWr4uxpPZFFdts3CG6xVcGOc50BIlJuhS.jpg\"]', 35.00, 39, 12, 39, 'In Stock', 'Main Dish', 1, NULL, '2025-12-12 02:10:42'),
(4, 'MI0004', 'Teriyaki Chicken', NULL, '[\"menu-items\\/q0ch2vkg0QRDF7Rcl7yN5fxDJzgXXpTMytYpmeNM.jpg\"]', 30.00, 36, 12, 39, 'In Stock', 'Main Dish', 1, NULL, '2026-04-29 17:07:52'),
(5, 'MI0005', 'Bicol Express', NULL, '[\"menu-items\\/AQ4LcmAdkCm3zbEfi0cGVXmNWeoAsg9MpL7pxN19.jpg\"]', 35.00, 39, 12, 39, 'In Stock', 'Main Dish', 1, NULL, '2025-12-12 02:12:16'),
(6, 'MI0006', 'Fish Escabeche', NULL, '[\"menu-items\\/BzF3WB5aXsoZkG6LX2vq9iZVmaa7RkG2HmqyL3Sy.jpg\"]', 30.00, 39, 12, 39, 'In Stock', 'Main Dish', 1, NULL, '2025-12-12 02:13:02'),
(7, 'MI0007', 'Fried Chicken', NULL, '[\"menu-items\\/nTlIzRtC9nckY5urfE0KjCwaULay3zkPnr88cFsy.jpg\"]', 30.00, 39, 12, 39, 'In Stock', 'Main Dish', 1, NULL, '2025-12-12 02:08:16'),
(8, 'MI0008', 'Pancit', NULL, '[\"menu-items\\/oUSqGolDvwv5I7Ij4zYaGwdu7dCAFsareDB7rlfa.jpg\"]', 25.00, 29, 9, 29, 'In Stock', 'Main Dish', 1, NULL, '2025-12-12 02:13:40'),
(9, 'ITEM-4CD6C2A9', 'Coca Cola', NULL, '[\"menu-items\\/4soGYayCkqKUV37xpaedoe6HlsuG2CVnFp4AZBvK.jpg\"]', 15.00, 100, 30, 100, 'In Stock', 'Drinks', 1, '2025-12-12 16:42:45', '2025-12-12 02:14:32'),
(10, 'ITEM-E569A352', 'Mountain Dew', NULL, '[\"menu-items\\/qYj9C0WOWiWtUzzkijfsVyocIN3k0EaR6OtLNskV.jpg\"]', 15.00, 100, 30, 100, 'In Stock', 'Drinks', 1, '2025-12-12 16:43:15', '2025-12-12 02:16:08'),
(11, 'ITEM-4A7D27C1', 'Pepsi', NULL, '[\"menu-items\\/ytrNM8hSJ3YyOM632DPAbVuSRzuHhB7pSEhDbdnO.jpg\"]', 15.00, 100, 30, 100, 'In Stock', 'Drinks', 1, '2025-12-12 16:43:29', '2025-12-12 02:16:58'),
(15, 'ITEM-A14166E2', 'Boiled Egg', NULL, NULL, 15.00, 100, 30, 100, 'In Stock', 'Sides', 1, '2025-12-12 16:45:07', '2025-12-12 16:45:07'),
(17, 'ITEM-B65C75DD', 'Chorizo', NULL, NULL, 10.00, 100, 30, 100, 'In Stock', 'Sides', 1, '2025-12-12 16:45:42', '2025-12-12 16:45:42');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `customer_name` varchar(255) NOT NULL DEFAULT '',
  `order_code` varchar(20) NOT NULL,
  `total_amount` decimal(8,2) NOT NULL,
  `cash_tendered` decimal(8,2) DEFAULT NULL,
  `change_due` decimal(8,2) DEFAULT NULL,
  `refund_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `order_type` enum('Dine-In','Take-Out','Delivery') DEFAULT 'Take-Out',
  `status` enum('New','Preparing','Ready','Served','Completed','Cancelled') DEFAULT 'New',
  `cancellation_reason` varchar(255) DEFAULT NULL,
  `special_notes` text DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_status` enum('pending','paid','refunded') DEFAULT 'pending',
  `table_number` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `customer_name`, `order_code`, `total_amount`, `cash_tendered`, `change_due`, `refund_amount`, `order_type`, `status`, `cancellation_reason`, `special_notes`, `payment_method`, `payment_status`, `table_number`, `created_at`, `updated_at`, `cancelled_at`) VALUES
(1, 'ORD0001', 1, 'paw', 'ORD0001', 20.00, NULL, NULL, 0.00, 'Take-Out', 'Completed', NULL, '', 'credit', 'pending', NULL, '2025-12-11 09:48:09', '2025-12-11 09:48:39', NULL),
(2, 'ORD0002', 2, 'aroldpaulo', 'ORD0002', 20.00, NULL, NULL, 0.00, 'Take-Out', 'Completed', NULL, '', 'credit', 'pending', NULL, '2025-12-11 18:19:42', '2025-12-11 20:29:49', NULL),
(3, 'ORD0003', 3, 'ortega', 'ORD0003', 1940.00, NULL, NULL, 0.00, 'Take-Out', 'New', NULL, '', 'credit', 'pending', NULL, '2025-12-11 18:25:04', '2025-12-11 18:25:04', NULL),
(4, 'ORD0004', 3, 'ortega', 'ORD0004', 20.00, NULL, NULL, 0.00, 'Take-Out', 'New', NULL, '', 'credit', 'pending', NULL, '2025-12-11 18:41:50', '2025-12-11 18:41:50', NULL),
(5, 'ORD0005', 8, 'testpaw', 'ORD0005', 90.00, NULL, NULL, 0.00, 'Take-Out', 'New', NULL, '', 'credit', 'pending', NULL, '2026-04-29 17:07:38', '2026-04-29 17:07:38', NULL),
(6, 'ORD0006', 8, 'testpaw', 'ORD0006', 90.00, NULL, NULL, 90.00, 'Take-Out', 'Cancelled', NULL, '', 'credit', 'pending', NULL, '2026-04-29 17:07:38', '2026-04-29 17:07:52', '2026-04-29 17:07:52');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `menu_item_id` bigint(20) UNSIGNED NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(8,2) NOT NULL,
  `subtotal` decimal(8,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_item_id`, `item_name`, `price`, `quantity`, `unit_price`, `subtotal`, `created_at`, `updated_at`) VALUES
(5, 5, 4, 'Teriyaki Chicken', 30.00, 3, 30.00, 0.00, '2026-04-29 17:07:38', '2026-04-29 17:07:38'),
(6, 6, 4, 'Teriyaki Chicken', 30.00, 3, 30.00, 0.00, '2026-04-29 17:07:39', '2026-04-29 17:07:39');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `code` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `discount_percentage` decimal(5,2) DEFAULT NULL,
  `discount_fixed` decimal(8,2) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('a8kuoViHaEmt4ORJjSCN7INKG2G8kyryK20ziXsm', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ3Vvc2hkU2dzNkFDa1dGcnRVem8zUnFUYzhKdVlVbEI2UXROMU51TCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjE6Imh0dHA6Ly9sb2NhbGhvc3QvZmlyc3RsYXJhdmVscHJvai9wdWJsaWMvYnVpbGQvYXNzZXRzL2FwcC5jc3MiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1777480178),
('G5GV4w8wm4eg1OY2R16OwzYuHvw5pIsCqpmHZHep', 8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVkRBZlljNHJhQlpnMnM5djhXa3FBQlg3NGFTMzhzTmZvS3haNTBNdCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jdXN0b21lci9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTg6ImN1c3RvbWVyLmRhc2hib2FyZCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjg7fQ==', 1777481408),
('UKH7O5VIYWWnTp4zg7N5SL2enLA0L23C4U8F8fxb', 8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMVg1b2NrUmlrVFh3R1ZIaXZLNkd5VmpzT25EcEg0T0l4QzNKcE9xVyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jdXN0b21lci9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTg6ImN1c3RvbWVyLmRhc2hib2FyZCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjg7fQ==', 1777482489);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Cashier','Customer') DEFAULT 'Customer',
  `profile_picture` varchar(255) DEFAULT NULL,
  `credit_balance` decimal(8,2) DEFAULT 0.00,
  `status` enum('Active','Suspended') DEFAULT 'Active',
  `password_reset_requested` tinyint(1) DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `phone_number`, `email`, `email_verified_at`, `password`, `role`, `profile_picture`, `credit_balance`, `status`, `password_reset_requested`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'paw', NULL, 'paw@email.com', NULL, '', 'Customer', NULL, 980.00, 'Active', 0, NULL, NULL, '2025-12-11 09:48:10'),
(2, 'aroldpaulo', '09295524964', 'aroldpaulo@email.com', NULL, '$2y$12$W7BBUxF77owmeI1ZsbHRr.JvQM.ItguOf1hxby5Dz1YhbXzYtNXm.', 'Customer', NULL, 980.00, 'Active', 0, NULL, '2025-12-11 17:50:39', '2025-12-11 18:19:43'),
(3, 'ortega', '09299996767', 'ortega@email.com', NULL, '$2y$12$fDNZRad4aRvMHdQI9vSUJuUREqUGPN2afpUsjzp89BttNxjqCk7bO', 'Customer', 'profiles/1765486934_images.jpg', 48040.00, 'Active', 0, NULL, '2025-12-11 18:23:28', '2025-12-11 21:02:15'),
(4, 'paw', NULL, 'arold@email.com', NULL, '12345678', 'Admin', NULL, 0.00, 'Active', 0, NULL, NULL, NULL),
(5, 'arold', NULL, 'paulo@gmail.com', NULL, '12345678', 'Customer', NULL, 0.00, 'Active', 0, NULL, NULL, NULL),
(6, 'josh', '09295524964', 'josh@gmail.com', NULL, '$2y$12$7I0mYQXievhEQHBghFpI2.taSg1Pjra7b4DMfaZZcNjsiRRs8tbKu', 'Admin', NULL, 0.00, 'Active', 0, NULL, '2025-12-11 19:26:33', '2025-12-11 19:26:33'),
(7, 'abdul', '09328471122', 'abdul@gmail.com', NULL, '$2y$12$OLxkHj1aQypUlIP8s1mEAuSmBpc3mjmwmXE/mwSJUr.sH2.h5HdIy', 'Admin', 'profiles/1765487611_images.jpg', 0.00, 'Active', 0, NULL, '2025-12-11 21:11:49', '2025-12-11 21:13:33'),
(8, 'testpaw', '23245156135616', 'testpaw@email.com', NULL, '$2y$12$6o2v8esAPHlJ3KOafPVNueoX1F7TPJ/ibRD7W2G9X3mV44Ruks4T2', 'Customer', 'profiles/1777482436_images.jpg', 910.00, 'Active', 0, NULL, '2026-04-29 16:37:56', '2026-04-29 17:07:52'),
(9, 'admin', NULL, 'admin@email.com', NULL, '12345678', 'Admin', NULL, 0.00, 'Active', 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `wallet_topup_requests`
--

CREATE TABLE `wallet_topup_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL COMMENT 'The customer requesting the top-up',
  `amount` decimal(10,2) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending' COMMENT 'Possible values: pending, approved, rejected',
  `cashier_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'The cashier who processed the request',
  `processed_at` timestamp NULL DEFAULT NULL COMMENT 'When the request was approved or rejected',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wallet_topup_requests`
--

INSERT INTO `wallet_topup_requests` (`id`, `user_id`, `amount`, `status`, `cashier_id`, `processed_at`, `created_at`, `updated_at`) VALUES
(1, 8, 1000.00, 'approved', 7, '2026-04-29 17:04:54', '2026-04-29 16:57:31', '2026-04-29 17:04:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_foreign` (`user_id`);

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
-- Indexes for table `credit_transactions`
--
ALTER TABLE `credit_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `credit_transactions_user_id_foreign` (`user_id`),
  ADD KEY `credit_transactions_cashier_id_foreign` (`cashier_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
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
  ADD UNIQUE KEY `orders_order_code_unique` (`order_code`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_menu_item_id_foreign` (`menu_item_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `promotions_name_unique` (`name`),
  ADD UNIQUE KEY `promotions_code_unique` (`code`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `wallet_topup_requests`
--
ALTER TABLE `wallet_topup_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cashier_id` (`cashier_id`),
  ADD KEY `idx_topup_request_status` (`status`),
  ADD KEY `idx_topup_request_user` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `credit_transactions`
--
ALTER TABLE `credit_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `wallet_topup_requests`
--
ALTER TABLE `wallet_topup_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `credit_transactions`
--
ALTER TABLE `credit_transactions`
  ADD CONSTRAINT `credit_transactions_cashier_id_foreign` FOREIGN KEY (`cashier_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `credit_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_menu_item_id_foreign` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wallet_topup_requests`
--
ALTER TABLE `wallet_topup_requests`
  ADD CONSTRAINT `wallet_topup_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wallet_topup_requests_ibfk_2` FOREIGN KEY (`cashier_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
