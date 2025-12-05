-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 05, 2025 at 07:19 AM
-- Server version: 8.0.31
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `authentication_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `email_verifications`
--

DROP TABLE IF EXISTS `email_verifications`;
CREATE TABLE IF NOT EXISTS `email_verifications` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `otp` varchar(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_verifications_email_index` (`email`),
  KEY `email_verifications_otp_index` (`otp`),
  KEY `email_verifications_expires_at_index` (`expires_at`),
  KEY `email_verifications_email_otp_index` (`email`,`otp`)
) ENGINE=MyISAM AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(3, '2025_09_12_063706_create_email_verifications_table', 1),
(4, '2025_09_18_051515_create_products_table', 2),
(5, '2025_09_19_055643_create_product_images_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `sku` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_sku_unique` (`sku`)
) ENGINE=MyISAM AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `price`, `sku`, `status`, `image`, `created_at`, `updated_at`) VALUES
(17, 'Product 2', '333.00', 'SKU111', 'active', NULL, '2025-09-19 04:27:23', '2025-09-19 04:27:23'),
(26, 'new', '2999.00', 'sku-1', 'active', NULL, '2025-09-24 05:18:37', '2025-09-26 01:56:45'),
(25, 'Product new', '1999.00', 'sku102', 'active', NULL, '2025-09-22 01:54:48', '2025-09-22 01:54:48');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` bigint UNSIGNED NOT NULL,
  `image_path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_foreign` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `created_at`, `updated_at`) VALUES
(1, 8, 'products/TnWpTJM0hzUc3SjHVT4MnEMy3Y6h0eyfL9ABHTzc.jpg', '2025-09-19 00:31:07', '2025-09-19 00:31:07'),
(2, 9, 'products/9GpoHKSiqjBsLIKH1QQimV4wmxrCl391TrnpazsX.jpg', '2025-09-19 00:35:16', '2025-09-19 00:35:16'),
(3, 10, 'products/bTcjXzbCL0Rr7qGJBdFAOs5m8LIOkaqMPzGDAyCG.jpg', '2025-09-19 00:37:37', '2025-09-19 00:37:37'),
(4, 11, 'products/5EzJdSv4TCDLjCvhMHNeMp5dXwOEyAlziZt6iKh5.jpg', '2025-09-19 00:40:18', '2025-09-19 00:40:18'),
(5, 12, 'products/Hn2fTCAmrP0LnbQ7TiZdWC5A0foDvw6flfBi5G5B.jpg', '2025-09-19 00:42:32', '2025-09-19 00:42:32'),
(6, 12, 'products/SIBjE4Sm9UG7rcdheoCjT7VSz4rc5SZLkWuRl2B8.jpg', '2025-09-19 00:42:32', '2025-09-19 00:42:32'),
(7, 13, 'products/TbeVnwhsZeqXMxfn20bCJCQ0UcYhRQIhISfQhx8e.jpg', '2025-09-19 00:44:00', '2025-09-19 00:44:00'),
(8, 13, 'products/42Ez1z787o8cQjDvrsNyYx0XrocBdHXRUF0Mgj7n.jpg', '2025-09-19 00:44:00', '2025-09-19 00:44:00'),
(9, 14, 'products/s5OIixn9WievxzOzMRoAO03FbuDibvBcfgApZOqq.jpg', '2025-09-19 00:56:26', '2025-09-19 00:56:26'),
(14, 15, 'products/qHSPFwGIbVr1vKihrY1KKG48TThWBptkQRwGp73B.jpg', '2025-09-19 01:58:31', '2025-09-19 01:58:31'),
(15, 16, 'products/We4imC7TB6cKRb2xD8X5fsT5PNxCbOm1lifbvcBB.jpg', '2025-09-19 04:26:37', '2025-09-19 04:26:37'),
(16, 16, 'products/S81aFcBH00UEXDtDi44wRDsaje4yWAQVxsx4R6mt.jpg', '2025-09-19 04:26:37', '2025-09-19 04:26:37'),
(37, 17, 'products/1759926694_cropped-1759926689512.jpg', '2025-10-08 07:01:36', '2025-10-08 07:01:36'),
(19, 21, 'products/kjNaDOk95h4LaxXePeReec1es4dlHFa78bGDyLfW.jpg', '2025-09-19 05:02:49', '2025-09-19 05:02:49'),
(20, 22, 'products/lZK1Fcg0JPNk66RUBocW2kBdzC0qlcIhD2D3ppcw.jpg', '2025-09-19 05:03:08', '2025-09-19 05:03:08'),
(21, 23, 'products/WNz4fccM6nhLrwBS1lpkpBZ9nTNomT8RG9CQzKtP.jpg', '2025-09-19 05:03:23', '2025-09-19 05:03:23'),
(22, 23, 'products/QMpeicI2kOMt0KHQRR2opI27lE77OSoC3ovQJT5r.jpg', '2025-09-19 05:03:23', '2025-09-19 05:03:23'),
(25, 25, 'products/1758525888_cropped-1758525884006.jpg', '2025-09-22 01:54:48', '2025-09-22 01:54:48'),
(26, 25, 'products/SbR0ChKqlzhGVuU67imZLfGs9EpsXFTHR3JwkCDI.jpg', '2025-09-22 02:03:20', '2025-09-22 02:03:20'),
(29, 26, 'products/1758869672_cropped-1758869666877.jpg', '2025-09-26 01:24:32', '2025-09-26 01:24:32'),
(32, 26, 'products/1759490643_cropped-1759490641146.jpg', '2025-10-03 05:54:03', '2025-10-03 05:54:03'),
(33, 15, 'products/1759837057_cropped-1759837046393.jpg', '2025-10-07 06:07:38', '2025-10-07 06:07:38'),
(34, 15, 'products/1759837058_cropped-1759837047296.jpg', '2025-10-07 06:07:38', '2025-10-07 06:07:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `google_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `google_id` (`google_id`),
  KEY `users_email_index` (`email`),
  KEY `users_email_verified_at_index` (`email_verified_at`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `google_id`) VALUES
(18, 'surajjangavali80@gmail.com', '2025-10-06 01:13:33', '$2y$12$80dFfjlo8TIyLNnPdQmV2.dyoljN/UuT77ixgdRrkmcLAr/uRcVB2', NULL, '2025-10-06 00:40:28', '2025-10-06 01:13:33', NULL);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
