-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 27, 2026 at 02:47 PM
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
-- Database: `uks_bazar`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `street_address` text NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `zip_code` varchar(10) NOT NULL,
  `address_type` enum('home','work','other') NOT NULL DEFAULT 'home',
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `customer_id`, `full_name`, `phone`, `street_address`, `city`, `state`, `zip_code`, `address_type`, `is_default`, `created_at`, `updated_at`) VALUES
(3, 8, 'sagar', '8249310256', 'odisha,jajpur', 'Jajapur', 'Odisha', '755005', 'home', 0, '2026-03-27 07:03:38', '2026-03-27 07:03:38'),
(4, 8, 'sagar', '8249310256', 'odisha,jajpur', 'Jajapur', 'Odisha', '755005', 'work', 0, '2026-03-27 07:33:39', '2026-03-27 07:33:39'),
(5, 3, 'Jyotiranjan Behera', '8114637479', 'House No 21, Saheed Nagar', 'Bhubaneswar', 'Odisha', '751001', 'home', 0, '2026-03-27 07:53:43', '2026-03-27 07:53:43');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'swainuttamkumar99@gmail.com', '$2y$12$fxgJaLeNV9BXdkdO.Ca2yu1Q.EnauZpn9bHYrmo3ezMAoe9YwGmSm', '2026-03-14 01:19:09', '2026-03-14 01:19:09');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `banner_type` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1=Product Banner,2=Restaurant Banner,3=Product Offer Banner,4=Restaurant Offer Banner',
  `button_text` varchar(255) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `subtitle`, `description`, `image`, `banner_type`, `button_text`, `button_link`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Banner 2', 'banner 2', '<h2>dddd</h2><p>ddddddddd 2</p>', 'banners/1774360483_69c297a347578.jpg', 1, 'banner 2', 'banner 2', 1, '2026-03-24 08:24:43', '2026-03-24 08:31:49', NULL),
(2, 'Banner 1', 'banner', '<p>banner</p>', 'banners/1774520448_69c50880332c4.jpg', 2, '1', '1', 1, '2026-03-26 04:50:48', '2026-03-26 04:50:48', NULL),
(3, 'product offer banner', 'product offer banner', '<p>product offer banner</p>', 'banners/1774521405_69c50c3d084fa.jpg', 3, 'product offer banner', 'product offer banner', 1, '2026-03-26 05:06:45', '2026-03-26 05:06:45', NULL),
(4, 'Resturant Offer Banner', 'Resturant Offer Banner', '<p>Resturant Offer Banner</p>', 'banners/1774521499_69c50c9b62ced.jpg', 4, 'Resturant Offer Banner', 'Resturant Offer Banner', 1, '2026-03-26 05:08:19', '2026-03-26 05:08:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `grocery_id` bigint(20) UNSIGNED NOT NULL,
  `variant_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `customer_id`, `grocery_id`, `variant_id`, `quantity`, `price`, `total_price`, `created_at`, `updated_at`) VALUES
(5, 8, 2, 3, 9, 100.00, 900.00, '2026-03-27 02:46:32', '2026-03-27 07:12:33'),
(8, 3, 1, 2, 6, 750.00, 4500.00, '2026-03-27 06:00:06', '2026-03-27 06:17:58'),
(9, 3, 2, 3, 1, 100.00, 100.00, '2026-03-27 06:01:12', '2026-03-27 06:01:12'),
(10, 8, 4, 7, 1, 100.00, 100.00, '2026-03-27 06:11:18', '2026-03-27 06:11:18');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(12) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `pin` varchar(10) DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `otp_expire_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `name`, `email`, `password`, `phone`, `address`, `city`, `state`, `pin`, `otp`, `remember_token`, `created_at`, `updated_at`, `deleted_at`, `otp_expire_at`) VALUES
(1, 'Test Customer', 'customer@test.com', '$2y$12$RsfEUZaJ7ocjC0BK6vQaEuvypbcP9C2P2xKZDB9904LOddB4wJ8de', '9876543210', 'Bhubaneswar, Odisha', 'Bhubaneswar', 'Odisha', '751001', NULL, NULL, '2026-03-25 07:58:48', '2026-03-25 08:31:13', NULL, NULL),
(2, 'Demo Customer', 'demo@test.com', '$2y$12$nwTKwSLiQVb6fS.jkDeF4.VLGHhTW7NzhRd0rqf9cYCcFxZ2NjdRW', '9999999999', 'Cuttack, Odisha', 'Cuttack', 'Odisha', '753001', NULL, NULL, '2026-03-25 07:58:49', '2026-03-25 08:19:28', NULL, NULL),
(3, 'Jyotiranjan Behera', 'jyoti@gmail.com', NULL, '8114637479', 'Cuttack, Odisha', 'Cuttack', 'Odisha', '753002', NULL, NULL, '2026-03-26 08:46:21', '2026-03-26 08:54:47', NULL, NULL),
(8, 'Sagar Mandal', 'sagar.mandal@gmail.com', NULL, '8249310256', 'Cuttack-42 Mouza Rd,\nnear MedPlus, Sriram Market', 'Bhubaneswarr', 'Odisa', '751012', NULL, NULL, '2026-03-27 00:38:32', '2026-03-27 01:08:37', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(12) NOT NULL,
  `mail` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `bank` varchar(255) DEFAULT NULL,
  `ifsc` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `aadhar_image` varchar(255) DEFAULT NULL,
  `pan_image` varchar(255) DEFAULT NULL,
  `dl_image` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `state` varchar(255) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `name`, `contact`, `mail`, `address`, `bank`, `ifsc`, `gender`, `aadhar_image`, `pan_image`, `dl_image`, `password`, `otp`, `status`, `state`, `district`, `pincode`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Demo Driver One', '9876543210', 'driver1@test.com', 'Bhubaneswar, Odisha', 'State Bank of India', 'SBIN0001234', 'Male', 'drivers/aadhar/sample-aadhar.png', 'drivers/pan/sample-pan.png', 'drivers/dl/sample-dl.png', '$2y$12$gaESmQ/ZEmr0V0Bj/hqFKuFqAYKJEmZ9dtufBFXIoozOqQ0l5sdcK', NULL, 1, 'Odisha', 'Khordha', '751001', NULL, '2026-03-25 08:54:21', '2026-03-25 23:39:49', NULL),
(2, 'Demo Driver Two', '9123456789', 'driver2@test.com', 'Cuttack, Odisha', 'Punjab National Bank', 'PUNB0005678', 'Male', 'drivers/aadhar/sample-aadhar.png', 'drivers/pan/sample-pan.png', 'drivers/dl/sample-dl.png', '$2y$12$ZKQp7deR7jXDbfit/fnyb.RbC6YlN9b8eEVGHv.Q1b4vkLVDIZFx6', NULL, 1, 'Odisha', 'Cuttack', '753001', NULL, '2026-03-25 08:54:21', '2026-03-25 08:58:41', NULL);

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
-- Table structure for table `groceries`
--

CREATE TABLE `groceries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `subcategory_id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `min_qty` int(11) DEFAULT NULL,
  `max_qty` int(11) DEFAULT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `admin_profit_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `offer_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `delivery_charge` decimal(8,2) DEFAULT NULL,
  `open_box_allowed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `groceries`
--

INSERT INTO `groceries` (`id`, `category_id`, `subcategory_id`, `product_name`, `description`, `min_qty`, `max_qty`, `vendor_id`, `admin_profit_percent`, `offer_percent`, `delivery_charge`, `open_box_allowed`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 'Demo Grocery Product', 'Sample grocery description', 1, 10, 1, 25.00, 0.00, 25.00, 1, '2026-03-26 01:38:58', '2026-03-26 01:38:58', NULL),
(2, 1, 1, 'Grocery Product 2', 'Sample grocery description', 1, 10, 1, 25.00, 0.00, 20.00, 0, '2026-03-26 01:55:40', '2026-03-26 04:19:36', NULL),
(3, 1, 1, 'Grocery Product 3', 'Sample grocery description', 1, 10, 1, 10.00, 0.00, 10.00, 0, '2026-03-26 01:55:41', '2026-03-26 04:19:23', NULL),
(4, 1, 1, 'iphone 17', 'Sample grocery description', 1, 10, 1, 25.00, 0.00, 15.00, 1, '2026-03-26 01:55:41', '2026-03-26 04:19:31', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `grocery_cats`
--

CREATE TABLE `grocery_cats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(255) NOT NULL,
  `img` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `grocery_cats`
--

INSERT INTO `grocery_cats` (`id`, `category`, `img`, `meta_title`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'Mobiles', 'categories/1774334919_69c233c79bb4d.jpg', 'Mobiles', '<p>Mobiles</p><p>Mobiles 1</p><p>Mobiles 2</p><p>Mobiles 3</p>', '2026-03-16 01:21:28', '2026-03-24 01:58:23'),
(2, 'Home & Kitchen', 'categories/1774335085_69c2346d18504.jpg', 'Home & Kitchen', '<p>Home &amp; Kitchen</p>', '2026-03-23 22:34:13', '2026-03-24 01:21:25'),
(3, 'Sports & Fitness', 'categories/1774332951_69c22c17748d6.jpg', 'Sports & Fitness', '<p>Sports &amp; Sports &amp; FitnessFitness</p>', '2026-03-24 00:45:52', '2026-03-24 00:45:52'),
(4, 'Fashion', 'categories/1774333365_69c22db55f33c.jpg', 'Fashion', '<p>Fashion</p>', '2026-03-24 00:52:45', '2026-03-24 00:52:45');

-- --------------------------------------------------------

--
-- Table structure for table `grocery_images`
--

CREATE TABLE `grocery_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `grocery_variant_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `grocery_images`
--

INSERT INTO `grocery_images` (`id`, `grocery_variant_id`, `image`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'groceries/sample1.jpg', '2026-03-26 01:38:58', '2026-03-26 01:38:58', NULL),
(2, 1, 'groceries/sample2.jpg', '2026-03-26 01:38:58', '2026-03-26 01:38:58', NULL),
(3, 2, 'groceries/sample3.jpg', '2026-03-26 01:38:59', '2026-03-26 01:38:59', NULL),
(4, 2, 'groceries/sample4.jpg', '2026-03-26 01:38:59', '2026-03-26 01:38:59', NULL),
(5, 3, 'groceries/sample1.jpg', '2026-03-26 01:55:40', '2026-03-26 01:55:40', NULL),
(6, 3, 'groceries/sample2.jpg', '2026-03-26 01:55:40', '2026-03-26 01:55:40', NULL),
(7, 4, 'groceries/sample3.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(8, 4, 'groceries/sample4.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(9, 5, 'groceries/sample1.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(10, 5, 'groceries/sample2.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(11, 6, 'groceries/sample3.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(12, 6, 'groceries/sample4.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(13, 7, 'groceries/sample1.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(14, 7, 'groceries/sample2.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(15, 8, 'groceries/sample3.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(16, 8, 'groceries/sample4.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `grocery_subcats`
--

CREATE TABLE `grocery_subcats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `sub_category` varchar(255) NOT NULL,
  `img` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `grocery_subcats`
--

INSERT INTO `grocery_subcats` (`id`, `category_id`, `sub_category`, `img`, `meta_title`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 1, 'iphone 17', 'subcategories/1774348468_69c268b4293f2.jpg', 'iphone 17', '<p>iphone 17</p>', '2026-03-24 04:13:29', '2026-03-24 05:04:28'),
(2, 2, '5 in 1 Multipurpose', 'subcategories/1774346946_69c262c28b8a9.jpg', '5 in 1 Multipurpose', '<p>5 in 1 Multipurpose</p>', '2026-03-24 04:39:06', '2026-03-24 04:39:06');

-- --------------------------------------------------------

--
-- Table structure for table `grocery_variants`
--

CREATE TABLE `grocery_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `grocery_id` bigint(20) UNSIGNED NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `mrp` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `available` enum('Available','Out of Stock') NOT NULL DEFAULT 'Available',
  `no_return` tinyint(1) NOT NULL DEFAULT 1,
  `stock` int(11) DEFAULT NULL,
  `stockout_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `grocery_variants`
--

INSERT INTO `grocery_variants` (`id`, `grocery_id`, `price`, `mrp`, `quantity`, `unit`, `available`, `no_return`, `stock`, `stockout_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 100.00, 120.00, 1, '1 Kg', 'Available', 1, 50, NULL, '2026-03-26 01:38:58', '2026-03-26 01:38:58', NULL),
(2, 1, 750.00, 1000.00, 2, '2 Kg', 'Available', 1, 0, NULL, '2026-03-26 01:38:58', '2026-03-26 01:38:58', NULL),
(3, 2, 100.00, 120.00, 1, '1 Kg', 'Available', 1, 50, NULL, '2026-03-26 01:55:40', '2026-03-26 01:55:40', NULL),
(4, 2, 750.00, 1000.00, 2, '2 Kg', 'Available', 1, 0, NULL, '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(5, 3, 100.00, 120.00, 1, '1 Kg', 'Available', 1, 0, NULL, '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(6, 3, 750.00, 1000.00, 2, '2 Kg', 'Available', 1, 25, NULL, '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(7, 4, 100.00, 120.00, 1, '1 Kg', 'Available', 1, 0, NULL, '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(8, 4, 750.00, 1000.00, 2, '2 Kg', 'Available', 1, 25, NULL, '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL);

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
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_03_11_094910_create_admins_table', 1),
(6, '2026_03_13_121117_create_grocery_cats_table', 1),
(7, '2026_03_13_121129_create_grocery_subcats_table', 1),
(8, '2026_03_24_124204_create_banners_table', 2),
(9, '2026_03_25_120843_create_pages_table', 3),
(11, '2026_03_25_130816_create_customers_table', 4),
(12, '2026_03_25_140432_create_drivers_table', 5),
(13, '2026_03_25_141105_add_unique_to_contact_in_driver_table', 6),
(14, '2026_03_26_052257_create_vendors_table', 7),
(15, '2026_03_26_070123_create_groceries_table', 8),
(16, '2026_03_26_070222_create_grocery_variants_table', 8),
(17, '2026_03_26_070517_create_grocery_images_table', 8),
(18, '2026_03_26_100147_add_banner_type_to_banners_table', 9),
(19, '2026_03_26_123823_add_otp_expiry_to_customers_table', 10),
(20, '2026_03_26_135327_create_personal_access_tokens_table', 11),
(21, '2026_03_27_055716_create_carts_table', 12),
(22, '2026_03_27_070757_create_product_ratings_table', 13),
(23, '2026_03_27_114002_create_product_offers_table', 14),
(24, '2026_03_27_120433_create_addresses_table', 15),
(25, '2026_03_27_123540_create_orders_table', 16),
(26, '2026_03_27_123944_create_order_items_table', 16),
(27, '2026_03_27_124040_create_payments_table', 16);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_no` varchar(255) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `address_id` bigint(20) UNSIGNED NOT NULL,
  `sub_total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `delivery_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `offer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `payment_method` varchar(250) DEFAULT NULL,
  `order_status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `grocery_id` bigint(20) UNSIGNED NOT NULL,
  `variant_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `is_free_item` tinyint(1) NOT NULL DEFAULT 0,
  `vendor_order_status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `page_description` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `page_name`, `slug`, `page_description`, `image`, `meta_title`, `meta_description`, `meta_keywords`, `status`, `created_at`, `updated_at`) VALUES
(1, 'About Us', 'about-us', '<h3>Who We Are</h3><p>Established with a vision to promote healthy living and sustainable mobility, UKS Bazar Pvt. Ltd. operates in key lifestyle sectors that touch people’s lives daily: bicycle solutions and retail. Our model is built on a foundation of integrity, innovation, and customer satisfaction.</p><h3>Our Business Divisions</h3><h5>Bicycle Services</h5><p>At UKS Bazar, we understand the importance of mobility, fitness, and eco-friendly commuting. Our bicycle division offers a wide range of services, including:</p><p>Routine servicing and maintenance</p><p>Gear and brake adjustments</p><p>Tire repair and replacement</p><p>Wheel alignment and balancing</p><p>Bicycle wash and detailing</p><p>Accessories installation and customization</p><p>Our skilled technicians and modern workshop ensure your bicycle receives the care and attention it deserves—with a focus on safety, performance, and long-term reliability.</p><h5>Bicycle Retail</h5><p>Our bicycle retail arm is designed to provide customers with a smart, convenient, and affordable riding experience. We offer:</p><p>City and commuter bicycles</p><p>Mountain and adventure bikes</p><p>Hybrid and road bikes</p><p>Kids’ bicycles and training cycles</p><p>Cycling gear, helmets, and accessories</p><p>Whether you ride for fitness, adventure, or everyday commuting, UKS Bazar brings you quality bicycles and unmatched service to keep you moving.</p>', 'pages/1774442689_69c3d8c136ee0.jpg', 'About Us', 'About Us', 'About Us', 1, '2026-03-25 06:43:56', '2026-03-25 07:14:49'),
(2, 'Privacy Policy', 'privacy-policy', '<p>Your privacy is very important to us. This Privacy Policy explains how we collect, use, and protect your personal information when you shop with us.</p><p><strong>1. Information We Collect</strong></p><p>When you place an order or interact with our website, we may collect the following information:</p><p>Your name</p><p>Phone number</p><p>Email address</p><p>Shipping and billing address</p><p>Payment details (processed securely via third-party gateways)</p><p>Order history and preferences</p><p>Communication or feedback</p><p><strong>2. How We Use Your Information</strong></p><p>We use your information to:</p><p>Process and deliver your orders</p><p>Provide customer support</p><p>Send order updates and promotional offers (only with your consent)</p><p>Improve our website and services</p><p>Comply with legal obligations</p><p><strong>3. Sharing Your Information</strong></p><p>We do not sell or rent your personal information to third parties.</p><p>We may share it only with:</p><p>Trusted service providers (e.g. delivery partners, payment processors) to fulfill your order</p><p>Government authorities if required by law</p><p><strong>4. Data Security</strong></p><p>We take reasonable steps to protect your personal data from unauthorized</p><p><br></p><p>access, misuse, or loss. Payments are securely handled by trusted payment gateways and not stored on our servers.<strong>5. Cookies</strong></p><p>Our website uses cookies to improve your browsing experience. Cookies help us remember your preferences and track website performance. You can manage or disable cookies in your browser settings.</p><p><strong>6. Your Rights</strong></p><p>You have the right to:</p><p>Access or update your personal information</p><p>Request deletion of your data (subject to order history and legal requirements)</p><p>Opt out of marketing communications</p><p><strong>7. Contact Us</strong></p><p>If you have any questions or concerns about this Privacy Policy, please contact us.</p>', 'pages/1774442846_69c3d95ea7b5b.jpg', 'Privacy Policy', 'Privacy Policy', 'Privacy Policy', 1, '2026-03-25 06:43:56', '2026-03-25 07:17:26'),
(3, 'Terms and Conditions', 'terms-and-conditions', '<p>This document is an electronic record in terms of Information Technology Act, 2000 and rules there under as applicable and the amended provisions pertaining to electronic records in various statutes as amended by the Information Technology Act, 2000. This electronic record is generated by a computer system and does not require any physical or digital signatures.</p><p>This document is published in accordance with the provisions of Rule 3 (1) of the Information Technology (Intermediaries guidelines) Rules, 2011 that require publishing the rules and regulations, privacy policy and Terms of Use for access or usage of domain name <a href=\"https://uksbazar.com/\" target=\"_blank\">https://uksbazar.com/</a> (“Website”), including the related mobile site and mobile application (hereinafter referred to as “Platform”).</p><p>The Platform is owned by UKS BAZAR PRIVATE LIMITED, a company incorporated under the Companies Act, 1956 with its registered office at Khata No 1594/325, Uttam Bazar, Gudiali, Kabisuryanagar, Boirani, Ganjam, Odisha, 761104 (hereinafter referred to as \"Platform Owner\", \"we\", \"us\", \"our\").</p><p>Your use of the Platform and services and tools are governed by the following terms and conditions (\"Terms of Use\") as applicable to the Platform including the applicable policies which are incorporated herein by way of reference. If You transact on the Platform, You shall be subject to the policies that are applicable to the Platform for such transaction. By mere use of the Platform, You shall be contracting with the Platform Owner and these terms and conditions including the policies constitute Your binding obligations, with Platform Owner. These Terms of Use relate to your use of our website, goods (as applicable) or services (as applicable) (collectively, “Services”). Any terms and conditions proposed by You which are in addition to or which conflict with these Terms of Use are expressly rejected by the Platform Owner and shall be of no force or effect. These Terms of Use can be modified at any time without assigning any reason. It is your responsibility to periodically review these Terms of Use to stay informed of updates.</p><p>For the purpose of these Terms of Use, wherever the context so requires \"you\", “your” or \"user\" shall mean any natural or legal person who has agreed to become a user/buyer on the Platform.</p><p>ACCESSING, BROWSING OR OTHERWISE USING THE PLATFORM INDICATES YOUR AGREEMENT TO ALL THE TERMS AND CONDITIONS UNDER THESE TERMS OF USE, SO PLEASE READ THE TERMS OF USE CAREFULLY BEFORE PROCEEDING.</p><p>The use of Platform and/or availing of our Services is subject to the following Terms of Use:</p><p>To access and use the Services, you agree to provide true, accurate and complete information to us during and after registration, and you shall be responsible for all acts done through the use of your registered account on the Platform.</p><p>Neither we nor any third parties provide any warranty or guarantee as to the accuracy, timeliness, performance, completeness or suitability of the information and materials offered on this website or through the Services, for any specific purpose. You acknowledge that such information and materials may contain inaccuracies or errors and we expressly exclude liability for any such inaccuracies or errors to the fullest extent permitted by law.</p><p>Your use of our Services and the Platform is solely and entirely at your own risk and discretion for which we shall not be liable to you in any manner. You are required to independently assess and ensure that the Services meet your requirements.</p><p>The contents of the Platform and the Services are proprietary to us and are licensed to us. You will not have any authority to claim any intellectual property rights, title, or interest in its contents. The contents includes and is not limited to the design, layout, look and graphics.</p><p>You acknowledge that unauthorized use of the Platform and/or the Services may lead to action against you as per these Terms of Use and/or applicable laws.</p><p>You agree to pay us the charges associated with availing the Services.</p><p>You agree not to use the Platform and/ or Services for any purpose that is unlawful, illegal or forbidden by these Terms, or Indian or local laws that might apply to you.</p><p>You agree and acknowledge that website and the Services may contain links to other third party websites. On accessing these links, you will be governed by the terms of use, privacy policy and such other policies of such third party websites. These links are provided for your convenience for provide further information.</p><p>You understand that upon initiating a transaction for availing the Services you are entering into a legally binding and enforceable contract with the Platform Owner for the Services.</p><p>You shall indemnify and hold harmless Platform Owner, its affiliates, group companies (as applicable) and their respective officers, directors, agents, and employees, from any claim or demand, or actions including reasonable attorneys’ fees, made by any third party or penalty imposed due to or arising out of Your breach of this Terms of Use, privacy Policy and other Policies, or Your violation of any law, rules or regulations or the rights (including infringement of intellectual property rights) of a third party.</p><p>In no event will the Platform Owner be liable for any indirect, consequential, incidental, special or punitive damages, including without limitation damages for loss of profits or revenues, business interruption, loss of business opportunities, loss of data or loss of other economic interests, whether in contract, negligence, tort or otherwise, arising from the use of or inability to use the Services, however caused and whether arising in contract, tort, negligence, warranty or otherwise, exceed the amount paid by You for using the Services giving rise to the cause of action or Rupees One Hundred (Rs. 100) whichever is less.</p><p>Notwithstanding anything contained in these Terms of Use, the parties shall not be liable for any failure to perform an obligation under these Terms if performance is prevented or delayed by a force majeure event.</p><p>These Terms and any dispute or claim relating to it, or its enforceability, shall be governed by and construed in accordance with the laws of India.</p><p>All disputes arising out of or in connection with these Terms shall be subject to the exclusive jurisdiction of the courts in Ganjam and Odisha.</p><p>All concerns or communications relating to these Terms must be communicated to us using the contact information provided on this website.</p>', 'pages/1774442938_69c3d9ba4a8ec.jpg', 'Terms and Conditions', 'Terms and Conditions', 'Terms and Conditions', 1, '2026-03-25 06:43:56', '2026-03-25 07:18:58'),
(4, 'Return Policy', 'return-policy', '<p>We offer a 7-day return window, which means you can request a return within 7 days of receiving your item.</p><p>To be eligible for a return:</p><p>The item must be unused and in its original packaging.</p><p>You must provide the receipt or proof of purchase.</p><p>To initiate a return, send us an email. Once your return request is approved, we will provide you with instructions on how and where to send the item.</p><p>Please note:</p><p>Items returned without prior authorization will not be accepted.</p><p>Replacement Policy</p><p>If you receive a damaged or defective item, please report it to us within 48 hours of delivery along with photos/videos as proof.</p><p>Once we receive and inspect the returned item:</p><p>We will confirm the eligibility for a replacement.</p><p>If approved, a replacement will be delivered within 7-10 business days.</p><p>Replacements are subject to stock availability. If a replacement is not available, we may offer a refund or an alternative item.</p><p>Refund Policy</p><p>After we receive and inspect your return, we’ll notify you via email or message regarding the status of your refund.</p><p>If approved:</p><p>Your refund will be credited automatically to your original method of payment within 10 business days.</p><p>You will receive a confirmation once the refund is issued.</p><p>Please note:</p><p>Your bank or credit card provider may take additional time to reflect the refund in your account.</p><p>Shipping charges (if any) are non-refundable unless the return is due to our error (e.g., defective or wrong item).</p><p>Shipping Policy</p><p>We aim to dispatch all orders promptly and deliver them within the estimated time frame.</p><p>Orders are typically delivered within 10 to 15 business days from the date of order confirmation and/or payment.</p><p>Delivery time may vary depending on your location, the courier service performance, or unforeseen delays.</p><p>Once your order is shipped, you will receive tracking details via email or SMS.</p><p>We are not responsible for delays caused by courier services or force majeure events (e.g., natural disasters, strikes, or government restrictions).</p><p>Shipping Charges:</p><p>Shipping fees (if applicable) will be calculated and displayed at checkout.</p><p>Free shipping may be available on select items or order values.</p>', 'pages/1774443045_69c3da254fe83.jpg', 'Return Policy', 'Return Policy', 'Return Policy', 1, '2026-03-25 06:43:56', '2026-03-25 07:20:45'),
(5, 'Shipping Policy', 'shipping-policy', '<h3>Who We Are</h3><p>Established with a vision to promote healthy living and sustainable mobility, UKS Bazar Pvt. Ltd. operates in key lifestyle sectors that touch people’s lives daily: bicycle solutions and retail. Our model is built on a foundation of integrity, innovation, and customer satisfaction.</p><h3>Our Business Divisions</h3><h5>Bicycle Services</h5><p>At UKS Bazar, we understand the importance of mobility, fitness, and eco-friendly commuting. Our bicycle division offers a wide range of services, including:</p><p>Routine servicing and maintenance</p><p>Gear and brake adjustments</p><p>Tire repair and replacement</p><p>Wheel alignment and balancing</p><p>Bicycle wash and detailing</p><p>Accessories installation and customization</p><p>Our skilled technicians and modern workshop ensure your bicycle receives the care and attention it deserves—with a focus on safety, performance, and long-term reliability.</p><h5>Bicycle Retail</h5><p>Our bicycle retail arm is designed to provide customers with a smart, convenient, and affordable riding experience. We offer:</p><p>City and commuter bicycles</p><p>Mountain and adventure bikes</p><p>Hybrid and road bikes</p><p>Kids’ bicycles and training cycles</p><p>Cycling gear, helmets, and accessories</p><p>Whether you ride for fitness, adventure, or everyday commuting, UKS Bazar brings you quality bicycles and unmatched service to keep you moving.</p>', 'pages/1774442390_69c3d796f3a4e.jpg', 'Shipping Policy', 'Shipping Policy', 'Shipping Policy', 1, '2026-03-25 06:43:57', '2026-03-25 07:09:51');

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
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `payment_method` enum('cod','razorpay') NOT NULL,
  `payment_status` enum('pending','success','failed','cancelled') NOT NULL DEFAULT 'pending',
  `razorpay_order_id` varchar(255) DEFAULT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `razorpay_signature` varchar(255) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `payment_gateway` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payment_response`)),
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Customer', 3, 'auth_token', '6a7e9cfa0f091e67aff58221e98ce7468a14a7c7042e8bb518239433cc33d1b3', '[\"*\"]', NULL, NULL, '2026-03-26 08:25:49', '2026-03-26 08:25:49'),
(2, 'App\\Models\\Customer', 3, 'auth_token', '1835820f1016416758a15ae1680e11189e6a38aaaa3779977b254988889c2ff2', '[\"*\"]', NULL, NULL, '2026-03-26 08:35:18', '2026-03-26 08:35:18'),
(4, 'App\\Models\\Customer', 3, 'auth_token', 'ebfd6ab754d6d6a85279c59d35f84720535e37c3a0a880a4eeb14dab7472a226', '[\"*\"]', '2026-03-26 08:47:19', NULL, '2026-03-26 08:46:56', '2026-03-26 08:47:19'),
(5, 'App\\Models\\Customer', 5, 'auth_token', '6994e6ab7f71e2875c12c4d6c881140cba5ca4dc5dc5d702d97aab0be1e3c35c', '[\"*\"]', NULL, NULL, '2026-03-27 00:07:36', '2026-03-27 00:07:36'),
(6, 'App\\Models\\Customer', 6, 'auth_token', '3e1606301e38cc14d2b0a3fbfa9172ac646225c5e3d31dd149a03bb89b04b869', '[\"*\"]', NULL, NULL, '2026-03-27 00:13:00', '2026-03-27 00:13:00'),
(7, 'App\\Models\\Customer', 6, 'auth_token', 'a7b80a156969b9d7e12f99689c693bf1875804af293c83b25d663e218cc54787', '[\"*\"]', NULL, NULL, '2026-03-27 00:13:53', '2026-03-27 00:13:53'),
(8, 'App\\Models\\Customer', 7, 'auth_token', '8cd0e081a526eae396063974735909b00b89337523b55c0afb23895f849ba569', '[\"*\"]', NULL, NULL, '2026-03-27 00:23:15', '2026-03-27 00:23:15'),
(9, 'App\\Models\\Customer', 7, 'auth_token', 'cb679ae27872b7f27528b6e81a56d716a2255e2fd32dd4f10b622e7f315237cf', '[\"*\"]', NULL, NULL, '2026-03-27 00:23:29', '2026-03-27 00:23:29'),
(10, 'App\\Models\\Customer', 8, 'auth_token', 'a1c622e694adf456b89be87c4899835a04b98e111328a41f08e00de6def47408', '[\"*\"]', NULL, NULL, '2026-03-27 00:38:32', '2026-03-27 00:38:32'),
(12, 'App\\Models\\Customer', 3, 'auth_token', '85c38226fac6c437452af0734a925b4575fefd8e5d34c4a1ba23e72db455d105', '[\"*\"]', NULL, NULL, '2026-03-27 00:44:47', '2026-03-27 00:44:47'),
(13, 'App\\Models\\Customer', 3, 'auth_token', '24f1b83ed1e31f9545c4d270fe1b0e1aae6ed1fa44616da726524a3b852a11e4', '[\"*\"]', '2026-03-27 08:02:07', NULL, '2026-03-27 00:46:11', '2026-03-27 08:02:07'),
(15, 'App\\Models\\Customer', 8, 'auth_token', 'da7ec838743632c906db6d5414b3aa2559de2cd8ff3c4f69e386cc6e7737210c', '[\"*\"]', '2026-03-27 07:33:39', NULL, '2026-03-27 04:09:51', '2026-03-27 07:33:39');

-- --------------------------------------------------------

--
-- Table structure for table `product_offers`
--

CREATE TABLE `product_offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `min_amount` decimal(10,2) NOT NULL,
  `free_grocery_id` bigint(20) UNSIGNED NOT NULL,
  `free_variant_id` bigint(20) UNSIGNED NOT NULL,
  `free_quantity` int(11) NOT NULL DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_offers`
--

INSERT INTO `product_offers` (`id`, `title`, `min_amount`, `free_grocery_id`, `free_variant_id`, `free_quantity`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Free Product', 1000.00, 1, 1, 1, 1, '2026-03-27 11:52:49', '2026-03-27 11:52:54');

-- --------------------------------------------------------

--
-- Table structure for table `product_ratings`
--

CREATE TABLE `product_ratings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `grocery_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `review` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_ratings`
--

INSERT INTO `product_ratings` (`id`, `customer_id`, `grocery_id`, `rating`, `review`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 5, 'Very good quality product', '2026-03-27 01:42:08', '2026-03-27 01:42:08');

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
('OZCfgPm8EuH5BPahgGgtT0SIebZARcfKBexBn5zN', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:148.0) Gecko/20100101 Firefox/148.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZVRiUDh5YlQyWGMwRjBIN1dFQXlOUEFGTXJLQ2g4aHg0NXBGaUh2WCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTU6ImFkbWluLmRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTI6ImxvZ2luX2FkbWluXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1774611332),
('q9phx1v2bm39HAQMdBup3cscg2Ct9uIEcK4yLQWN', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:148.0) Gecko/20100101 Firefox/148.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTTJreW00VHkyTE50RHlZdjh4UGpISFhHcTMwWHF6bGk3dXhmbUczbSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kZWxpdmVyeWJveXMiO3M6NToicm91dGUiO3M6MTg6ImRlbGl2ZXJ5Ym95cy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTI6ImxvZ2luX2FkbWluXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1774596881);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', '2026-03-14 01:18:35', '$2y$12$oRMtXve2KoltbKv9NKHyzexotJ2CVcF3Vr7yDicNtOoDGW6cRtOIK', 'Pc8mglUl1B', '2026-03-14 01:18:36', '2026-03-14 01:18:36');

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(12) NOT NULL,
  `mail` varchar(255) DEFAULT NULL,
  `shop` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `gst` varchar(255) DEFAULT NULL,
  `bank` varchar(255) DEFAULT NULL,
  `ifsc` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `aadhar_image` varchar(255) DEFAULT NULL,
  `pan_image` varchar(255) DEFAULT NULL,
  `license_image` varchar(255) DEFAULT NULL,
  `gst_doc` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `otp_expire_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `state` varchar(255) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `available` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`id`, `category`, `name`, `contact`, `mail`, `shop`, `address`, `gst`, `bank`, `ifsc`, `gender`, `aadhar_image`, `pan_image`, `license_image`, `gst_doc`, `password`, `otp`, `otp_expire_at`, `status`, `state`, `district`, `pincode`, `available`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Grocery', 'Demo Vendor One', '9000000001', 'vendor1@test.com', 'Demo Grocery Shop', 'Bhubaneswar, Odisha', 'GST123456', 'State Bank of India', 'SBIN0001234', 'Male', 'vendors/aadhar/sample-aadhar.png', 'vendors/pan/sample-pan.png', 'vendors/license/sample-license.png', 'vendors/gst/sample-gst.png', '$2y$12$XE3nHjZ8XQ25AW4Z9Wri4uSMUMweG1Z8fsLtg98QTNXDE7aiQDOUK', NULL, NULL, 1, 'Odisha', 'Khordha', '751001', 1, NULL, '2026-03-26 00:04:58', '2026-03-26 01:15:03', NULL),
(2, 'Grocery', 'Demo Vendor Two', '9000000002', 'vendor2@test.com', 'Mobile Grocery Shop', 'Cuttack, Odisha', 'GST654321', 'Punjab National Bank', 'PUNB0005678', 'Female', 'vendors/aadhar/sample-aadhar.png', 'vendors/pan/sample-pan.png', 'vendors/license/sample-license.png', 'vendors/gst/sample-gst.png', '$2y$12$8iJkxm3gc11.AnWI4GBRee4aft2nlXpHishCDhAoMMPqUZlOI7LBG', NULL, NULL, 1, 'Odisha', 'Cuttack', '753001', 0, NULL, '2026-03-26 00:04:59', '2026-03-26 01:15:01', NULL),
(3, 'Restaurant', 'Demo Restaurant One', '9000000011', 'vendor12@test.com', 'Demo Restaurant Shop', 'Bhubaneswar, Odisha', 'GST123456', 'State Bank of India', 'SBIN0001234', 'Male', 'vendors/aadhar/sample-aadhar.png', 'vendors/pan/sample-pan.png', 'vendors/license/sample-license.png', 'vendors/gst/sample-gst.png', '$2y$12$TapEs3KFcdqzr.iqfw31reWgai96jqv3p9vcH9L.v6kgwbkkRi0ye', NULL, NULL, 1, 'Odisha', 'Khordha', '751001', 1, NULL, '2026-03-26 00:04:59', '2026-03-26 01:14:28', NULL),
(4, 'Restaurant', 'Demo Restaurant Two', '9000000022', 'vendor3@test.com', 'Mobile Restaurant Shop', 'Cuttack, Odisha', 'GST654321', 'Punjab National Bank', 'PUNB0005678', 'Female', 'vendors/aadhar/sample-aadhar.png', 'vendors/pan/sample-pan.png', 'vendors/license/sample-license.png', 'vendors/gst/sample-gst.png', '$2y$12$aNu3Ks7ulLca3yg8KINS/Ob.rrcejIxQQGQPuYsGIDnxYQh4w3WWu', NULL, NULL, 1, 'Odisha', 'Cuttack', '753001', 0, NULL, '2026-03-26 00:04:59', '2026-03-26 01:14:30', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `addresses_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_customer_id_foreign` (`customer_id`),
  ADD KEY `carts_grocery_id_foreign` (`grocery_id`),
  ADD KEY `carts_variant_id_foreign` (`variant_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_mail_unique` (`email`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `drivers_mail_unique` (`mail`),
  ADD UNIQUE KEY `drivers_contact_unique` (`contact`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `groceries`
--
ALTER TABLE `groceries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `subcategory_id` (`subcategory_id`);

--
-- Indexes for table `grocery_cats`
--
ALTER TABLE `grocery_cats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `grocery_images`
--
ALTER TABLE `grocery_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `grocery_subcats`
--
ALTER TABLE `grocery_subcats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grocery_subcats_category_id_foreign` (`category_id`);

--
-- Indexes for table `grocery_variants`
--
ALTER TABLE `grocery_variants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_reserved_at_available_at_index` (`queue`,`reserved_at`,`available_at`);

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
  ADD UNIQUE KEY `orders_order_no_unique` (`order_no`),
  ADD KEY `orders_customer_id_foreign` (`customer_id`),
  ADD KEY `orders_address_id_foreign` (`address_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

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
  ADD KEY `payments_order_id_foreign` (`order_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `product_offers`
--
ALTER TABLE `product_offers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_offers_free_grocery_id_foreign` (`free_grocery_id`),
  ADD KEY `product_offers_free_variant_id_foreign` (`free_variant_id`);

--
-- Indexes for table `product_ratings`
--
ALTER TABLE `product_ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_ratings_customer_id_grocery_id_unique` (`customer_id`,`grocery_id`),
  ADD KEY `product_ratings_grocery_id_foreign` (`grocery_id`);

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
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendors_contact_unique` (`contact`),
  ADD UNIQUE KEY `vendors_mail_unique` (`mail`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `groceries`
--
ALTER TABLE `groceries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `grocery_cats`
--
ALTER TABLE `grocery_cats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `grocery_images`
--
ALTER TABLE `grocery_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `grocery_subcats`
--
ALTER TABLE `grocery_subcats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `grocery_variants`
--
ALTER TABLE `grocery_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `product_offers`
--
ALTER TABLE `product_offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_ratings`
--
ALTER TABLE `product_ratings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_grocery_id_foreign` FOREIGN KEY (`grocery_id`) REFERENCES `groceries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `grocery_variants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `groceries`
--
ALTER TABLE `groceries`
  ADD CONSTRAINT `groceries_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `grocery_cats` (`id`),
  ADD CONSTRAINT `groceries_ibfk_2` FOREIGN KEY (`subcategory_id`) REFERENCES `grocery_subcats` (`id`);

--
-- Constraints for table `grocery_subcats`
--
ALTER TABLE `grocery_subcats`
  ADD CONSTRAINT `grocery_subcats_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `grocery_cats` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_offers`
--
ALTER TABLE `product_offers`
  ADD CONSTRAINT `product_offers_free_grocery_id_foreign` FOREIGN KEY (`free_grocery_id`) REFERENCES `groceries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_offers_free_variant_id_foreign` FOREIGN KEY (`free_variant_id`) REFERENCES `grocery_variants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_ratings`
--
ALTER TABLE `product_ratings`
  ADD CONSTRAINT `product_ratings_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_ratings_grocery_id_foreign` FOREIGN KEY (`grocery_id`) REFERENCES `groceries` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
