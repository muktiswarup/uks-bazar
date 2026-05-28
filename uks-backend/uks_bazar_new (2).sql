-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 01, 2026 at 10:56 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uks_bazar_new`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `latitude` varchar(100) DEFAULT NULL,
  `longitude` varchar(100) DEFAULT NULL,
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

INSERT INTO `addresses` (`id`, `customer_id`, `full_name`, `latitude`, `longitude`, `phone`, `street_address`, `city`, `state`, `zip_code`, `address_type`, `is_default`, `created_at`, `updated_at`) VALUES
(4, 8, 'Sagar Mandal', '20.2353941', '85.7558986', '8249310256', 'HIG-414, K-5, Kalinga Vihar', 'Bhubaneswar', 'Odisha', '751019', 'work', 0, '2026-03-27 07:33:39', '2026-04-10 02:12:52'),
(5, 3, 'Jyotiranjan Behera', NULL, NULL, '8114637479', 'House No 21, Saheed Nagar', 'Bhubaneswar', 'Odisha', '751001', 'home', 0, '2026-03-27 07:53:43', '2026-03-27 07:53:43'),
(6, 8, 'Sagar Mandal', '20.25273825840311', '85.75644573812716', '8249310256', 'Kalinganagar Kalinga Vihar LIG', 'Bhubaneswar', 'Odisha', '751028', 'other', 0, '2026-04-10 07:12:51', '2026-04-10 07:12:51'),
(7, 8, 'Sagar Mandal', '20.252693712973173', '85.75687139140022', '8249310256', 'Kalinganagar Kalinga Vihar LIG', 'Bhubaneswar', 'Odisha', '751028', 'other', 0, '2026-04-13 00:27:16', '2026-04-13 00:27:16'),
(8, 8, 'Sagar Mandal', '20.252724786523437', '85.75637457060101', '8249310256', 'Kalinganagar Kalinga Vihar LIG', 'Bhubaneswar', 'Odisha', '751028', 'other', 0, '2026-04-15 23:26:41', '2026-04-15 23:26:41'),
(9, 8, 'sagar', '20.2457574', '85.75784709999999', '8249310256', 'Kalinganagar Kalinga Vihar LIG', 'Bhubaneswar', 'Odisha', '751019', 'home', 0, '2026-04-30 00:55:08', '2026-04-30 00:55:08');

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
(1, 'Banner 2', 'banner 2', '<h2>dddd</h2><p>ddddddddd 2</p>', 'banners/1774684107_69c787cb7a765.jpg', 1, 'banner 2', 'banner 2', 1, '2026-03-24 08:24:43', '2026-03-28 02:18:27', NULL),
(2, 'Banner 1', 'banner', '<p>banner</p>', 'banners/1774684506_69c7895a53211.jpg', 2, '1', '1', 1, '2026-03-26 04:50:48', '2026-03-28 02:25:06', NULL),
(3, 'product offer banner', 'product offer banner', '<p>product offer banner</p>', 'banners/1774681286_69c77cc610dd6.jpg', 3, 'product offer banner', 'product offer banner', 1, '2026-03-26 05:06:45', '2026-03-28 01:31:26', NULL),
(4, 'Resturant Offer Banner', 'Resturant Offer Banner', '<p>Resturant Offer Banner</p>', 'banners/1774684529_69c78971372a3.jpg', 4, 'Resturant Offer Banner', 'Resturant Offer Banner', 1, '2026-03-26 05:08:19', '2026-03-28 02:25:29', NULL),
(5, 'ss', 'sd', '<p><br></p>', 'banners/1774683710_69c7863eb16f0.jpg', 1, 'sd', 'sd', 1, '2026-03-28 01:52:50', '2026-03-28 02:11:50', NULL),
(6, 'de', 'sdf', '<p><br></p>', 'banners/1774684458_69c7892a4cf72.jpg', 1, 'sdf', 'sdf', 1, '2026-03-28 02:24:18', '2026-03-28 02:24:18', NULL),
(7, NULL, NULL, '<p><br></p>', 'banners/1774684752_69c78a5059fd2.jpg', 2, NULL, NULL, 1, '2026-03-28 02:29:12', '2026-03-28 02:29:12', NULL);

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
('laravel-cache-categories_food_data', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:3:{i:0;O:19:\"App\\Models\\FoodMenu\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"food_menus\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:3;s:4:\"name\";s:7:\"Noodles\";s:5:\"image\";s:38:\"food_menu/1774935406_69cb5d6ebbd89.jpg\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-31 05:36:17\";s:10:\"updated_at\";s:19:\"2026-03-31 05:36:46\";s:16:\"food_items_count\";i:0;}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:3;s:4:\"name\";s:7:\"Noodles\";s:5:\"image\";s:38:\"food_menu/1774935406_69cb5d6ebbd89.jpg\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-31 05:36:17\";s:10:\"updated_at\";s:19:\"2026-03-31 05:36:46\";s:16:\"food_items_count\";i:0;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:5:\"image\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:19:\"App\\Models\\FoodMenu\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"food_menus\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:2;s:4:\"name\";s:12:\"Pasta dishes\";s:5:\"image\";s:38:\"food_menu/1774935318_69cb5d16a54f2.jpg\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-31 05:35:18\";s:10:\"updated_at\";s:19:\"2026-03-31 05:35:18\";s:16:\"food_items_count\";i:0;}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:2;s:4:\"name\";s:12:\"Pasta dishes\";s:5:\"image\";s:38:\"food_menu/1774935318_69cb5d16a54f2.jpg\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-31 05:35:18\";s:10:\"updated_at\";s:19:\"2026-03-31 05:35:18\";s:16:\"food_items_count\";i:0;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:5:\"image\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:19:\"App\\Models\\FoodMenu\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"food_menus\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:7:{s:2:\"id\";i:1;s:4:\"name\";s:7:\"Chicken\";s:5:\"image\";s:38:\"food_menu/1774934483_69cb59d36a693.jpg\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 10:27:29\";s:10:\"updated_at\";s:19:\"2026-03-31 05:21:23\";s:16:\"food_items_count\";i:1;}s:11:\"\0*\0original\";a:7:{s:2:\"id\";i:1;s:4:\"name\";s:7:\"Chicken\";s:5:\"image\";s:38:\"food_menu/1774934483_69cb59d36a693.jpg\";s:6:\"status\";i:1;s:10:\"created_at\";s:19:\"2026-03-30 10:27:29\";s:10:\"updated_at\";s:19:\"2026-03-31 05:21:23\";s:16:\"food_items_count\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:3:{i:0;s:4:\"name\";i:1;s:5:\"image\";i:2;s:6:\"status\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1777011100),
('laravel-cache-categories_grocery_data', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:9:{i:0;O:21:\"App\\Models\\GroceryCat\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:12:\"grocery_cats\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:5;s:8:\"category\";s:19:\"Vegetables & Fruits\";s:3:\"img\";N;s:10:\"meta_title\";N;s:16:\"meta_description\";N;s:10:\"created_at\";s:19:\"2026-04-22 06:49:11\";s:10:\"updated_at\";s:19:\"2026-04-22 06:49:11\";s:15:\"groceries_count\";i:3;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:5;s:8:\"category\";s:19:\"Vegetables & Fruits\";s:3:\"img\";N;s:10:\"meta_title\";N;s:16:\"meta_description\";N;s:10:\"created_at\";s:19:\"2026-04-22 06:49:11\";s:10:\"updated_at\";s:19:\"2026-04-22 06:49:11\";s:15:\"groceries_count\";i:3;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:8:\"category\";i:1;s:3:\"img\";i:2;s:10:\"meta_title\";i:3;s:16:\"meta_description\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:21:\"App\\Models\\GroceryCat\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:12:\"grocery_cats\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:6;s:8:\"category\";s:12:\"Dairy & Eggs\";s:3:\"img\";N;s:10:\"meta_title\";N;s:16:\"meta_description\";N;s:10:\"created_at\";s:19:\"2026-04-22 06:49:11\";s:10:\"updated_at\";s:19:\"2026-04-22 06:49:11\";s:15:\"groceries_count\";i:3;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:6;s:8:\"category\";s:12:\"Dairy & Eggs\";s:3:\"img\";N;s:10:\"meta_title\";N;s:16:\"meta_description\";N;s:10:\"created_at\";s:19:\"2026-04-22 06:49:11\";s:10:\"updated_at\";s:19:\"2026-04-22 06:49:11\";s:15:\"groceries_count\";i:3;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:8:\"category\";i:1;s:3:\"img\";i:2;s:10:\"meta_title\";i:3;s:16:\"meta_description\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:21:\"App\\Models\\GroceryCat\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:12:\"grocery_cats\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:7;s:8:\"category\";s:9:\"Beverages\";s:3:\"img\";N;s:10:\"meta_title\";N;s:16:\"meta_description\";N;s:10:\"created_at\";s:19:\"2026-04-22 06:49:11\";s:10:\"updated_at\";s:19:\"2026-04-22 06:49:11\";s:15:\"groceries_count\";i:3;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:7;s:8:\"category\";s:9:\"Beverages\";s:3:\"img\";N;s:10:\"meta_title\";N;s:16:\"meta_description\";N;s:10:\"created_at\";s:19:\"2026-04-22 06:49:11\";s:10:\"updated_at\";s:19:\"2026-04-22 06:49:11\";s:15:\"groceries_count\";i:3;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:8:\"category\";i:1;s:3:\"img\";i:2;s:10:\"meta_title\";i:3;s:16:\"meta_description\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:21:\"App\\Models\\GroceryCat\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:12:\"grocery_cats\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:8;s:8:\"category\";s:22:\"Snacks & Branded Foods\";s:3:\"img\";N;s:10:\"meta_title\";N;s:16:\"meta_description\";N;s:10:\"created_at\";s:19:\"2026-04-22 06:49:11\";s:10:\"updated_at\";s:19:\"2026-04-22 06:49:11\";s:15:\"groceries_count\";i:4;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:8;s:8:\"category\";s:22:\"Snacks & Branded Foods\";s:3:\"img\";N;s:10:\"meta_title\";N;s:16:\"meta_description\";N;s:10:\"created_at\";s:19:\"2026-04-22 06:49:11\";s:10:\"updated_at\";s:19:\"2026-04-22 06:49:11\";s:15:\"groceries_count\";i:4;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:8:\"category\";i:1;s:3:\"img\";i:2;s:10:\"meta_title\";i:3;s:16:\"meta_description\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:4;O:21:\"App\\Models\\GroceryCat\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:12:\"grocery_cats\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:9;s:8:\"category\";s:14:\"Bakery & Cakes\";s:3:\"img\";N;s:10:\"meta_title\";N;s:16:\"meta_description\";N;s:10:\"created_at\";s:19:\"2026-04-22 06:49:11\";s:10:\"updated_at\";s:19:\"2026-04-22 06:49:11\";s:15:\"groceries_count\";i:2;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:9;s:8:\"category\";s:14:\"Bakery & Cakes\";s:3:\"img\";N;s:10:\"meta_title\";N;s:16:\"meta_description\";N;s:10:\"created_at\";s:19:\"2026-04-22 06:49:11\";s:10:\"updated_at\";s:19:\"2026-04-22 06:49:11\";s:15:\"groceries_count\";i:2;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:8:\"category\";i:1;s:3:\"img\";i:2;s:10:\"meta_title\";i:3;s:16:\"meta_description\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:5;O:21:\"App\\Models\\GroceryCat\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:12:\"grocery_cats\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:4;s:8:\"category\";s:7:\"Fashion\";s:3:\"img\";s:39:\"categories/1774333365_69c22db55f33c.jpg\";s:10:\"meta_title\";s:7:\"Fashion\";s:16:\"meta_description\";s:14:\"<p>Fashion</p>\";s:10:\"created_at\";s:19:\"2026-03-24 06:22:45\";s:10:\"updated_at\";s:19:\"2026-03-24 06:22:45\";s:15:\"groceries_count\";i:1;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:4;s:8:\"category\";s:7:\"Fashion\";s:3:\"img\";s:39:\"categories/1774333365_69c22db55f33c.jpg\";s:10:\"meta_title\";s:7:\"Fashion\";s:16:\"meta_description\";s:14:\"<p>Fashion</p>\";s:10:\"created_at\";s:19:\"2026-03-24 06:22:45\";s:10:\"updated_at\";s:19:\"2026-03-24 06:22:45\";s:15:\"groceries_count\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:8:\"category\";i:1;s:3:\"img\";i:2;s:10:\"meta_title\";i:3;s:16:\"meta_description\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:6;O:21:\"App\\Models\\GroceryCat\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:12:\"grocery_cats\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:3;s:8:\"category\";s:16:\"Sports & Fitness\";s:3:\"img\";s:39:\"categories/1774332951_69c22c17748d6.jpg\";s:10:\"meta_title\";s:16:\"Sports & Fitness\";s:16:\"meta_description\";s:47:\"<p>Sports &amp; Sports &amp; FitnessFitness</p>\";s:10:\"created_at\";s:19:\"2026-03-24 06:15:52\";s:10:\"updated_at\";s:19:\"2026-03-24 06:15:52\";s:15:\"groceries_count\";i:0;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:3;s:8:\"category\";s:16:\"Sports & Fitness\";s:3:\"img\";s:39:\"categories/1774332951_69c22c17748d6.jpg\";s:10:\"meta_title\";s:16:\"Sports & Fitness\";s:16:\"meta_description\";s:47:\"<p>Sports &amp; Sports &amp; FitnessFitness</p>\";s:10:\"created_at\";s:19:\"2026-03-24 06:15:52\";s:10:\"updated_at\";s:19:\"2026-03-24 06:15:52\";s:15:\"groceries_count\";i:0;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:8:\"category\";i:1;s:3:\"img\";i:2;s:10:\"meta_title\";i:3;s:16:\"meta_description\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:7;O:21:\"App\\Models\\GroceryCat\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:12:\"grocery_cats\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:2;s:8:\"category\";s:14:\"Home & Kitchen\";s:3:\"img\";s:39:\"categories/1774335085_69c2346d18504.jpg\";s:10:\"meta_title\";s:14:\"Home & Kitchen\";s:16:\"meta_description\";s:25:\"<p>Home &amp; Kitchen</p>\";s:10:\"created_at\";s:19:\"2026-03-24 04:04:13\";s:10:\"updated_at\";s:19:\"2026-03-24 06:51:25\";s:15:\"groceries_count\";i:0;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:2;s:8:\"category\";s:14:\"Home & Kitchen\";s:3:\"img\";s:39:\"categories/1774335085_69c2346d18504.jpg\";s:10:\"meta_title\";s:14:\"Home & Kitchen\";s:16:\"meta_description\";s:25:\"<p>Home &amp; Kitchen</p>\";s:10:\"created_at\";s:19:\"2026-03-24 04:04:13\";s:10:\"updated_at\";s:19:\"2026-03-24 06:51:25\";s:15:\"groceries_count\";i:0;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:8:\"category\";i:1;s:3:\"img\";i:2;s:10:\"meta_title\";i:3;s:16:\"meta_description\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:8;O:21:\"App\\Models\\GroceryCat\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:12:\"grocery_cats\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:1;s:8:\"category\";s:7:\"Mobiles\";s:3:\"img\";s:39:\"categories/1774334919_69c233c79bb4d.jpg\";s:10:\"meta_title\";s:7:\"Mobiles\";s:16:\"meta_description\";s:62:\"<p>Mobiles</p><p>Mobiles 1</p><p>Mobiles 2</p><p>Mobiles 3</p>\";s:10:\"created_at\";s:19:\"2026-03-16 06:51:28\";s:10:\"updated_at\";s:19:\"2026-03-24 07:28:23\";s:15:\"groceries_count\";i:3;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:1;s:8:\"category\";s:7:\"Mobiles\";s:3:\"img\";s:39:\"categories/1774334919_69c233c79bb4d.jpg\";s:10:\"meta_title\";s:7:\"Mobiles\";s:16:\"meta_description\";s:62:\"<p>Mobiles</p><p>Mobiles 1</p><p>Mobiles 2</p><p>Mobiles 3</p>\";s:10:\"created_at\";s:19:\"2026-03-16 06:51:28\";s:10:\"updated_at\";s:19:\"2026-03-24 07:28:23\";s:15:\"groceries_count\";i:3;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:4:{i:0;s:8:\"category\";i:1;s:3:\"img\";i:2;s:10:\"meta_title\";i:3;s:16:\"meta_description\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1777010909),
('laravel-cache-delivery_otp_group_12_1', 'i:6982;', 1777101435),
('laravel-cache-delivery_otp_group_6_1', 'i:9998;', 1777097267);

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
  `type` varchar(255) NOT NULL DEFAULT 'ecommerce',
  `grocery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `food_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `variant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `food_addon_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `customer_id`, `type`, `grocery_id`, `food_item_id`, `variant_id`, `food_addon_id`, `quantity`, `price`, `total_price`, `created_at`, `updated_at`) VALUES
(11, 3, 'ecommerce', 2, NULL, 3, NULL, 1, 100.00, 100.00, '2026-03-27 23:39:39', '2026-03-27 23:39:39'),
(55, 8, 'ecommerce', 3, NULL, 5, NULL, 1, 763.00, 763.00, '2026-04-29 23:37:42', '2026-04-29 23:39:00');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `reply` text DEFAULT NULL,
  `status` enum('pending','replied') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `reply`, `status`, `created_at`, `updated_at`) VALUES
(1, 'sagar mandal', 'sagarmandal4000@gmail.com', 'i need help', 'i need some help', NULL, 'pending', '2026-04-22 00:06:58', '2026-04-22 00:06:58');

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
-- Table structure for table `customer_activities`
--

CREATE TABLE `customer_activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `grocery_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subcategory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `activity_type` varchar(255) NOT NULL,
  `score` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_activities`
--

INSERT INTO `customer_activities` (`id`, `customer_id`, `session_id`, `grocery_id`, `category_id`, `subcategory_id`, `activity_type`, `score`, `created_at`, `updated_at`) VALUES
(1, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 1, 1, 1, 'view', 1, '2026-04-14 05:26:37', '2026-04-14 05:26:37'),
(2, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 3, 4, 3, 'view', 1, '2026-04-14 05:27:34', '2026-04-14 05:27:34'),
(3, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 6, 1, 1, 'view', 1, '2026-04-14 06:01:12', '2026-04-14 06:01:12'),
(4, 8, 'sess_n4n6gruee8mnzz9gfh', 3, 4, 3, 'view', 1, '2026-04-15 06:59:35', '2026-04-15 06:59:35'),
(5, 8, 'sess_n4n6gruee8mnzz9gfh', 3, 4, 3, 'view', 1, '2026-04-15 07:10:53', '2026-04-15 07:10:53'),
(6, 8, 'sess_n4n6gruee8mnzz9gfh', 3, 4, 3, 'view', 1, '2026-04-15 07:11:11', '2026-04-15 07:11:11'),
(7, 8, 'sess_n4n6gruee8mnzz9gfh', 2, 1, 1, 'view', 1, '2026-04-15 07:11:36', '2026-04-15 07:11:36'),
(8, 8, 'sess_n4n6gruee8mnzz9gfh', 4, 1, 1, 'view', 1, '2026-04-15 07:13:01', '2026-04-15 07:13:01'),
(9, 8, 'sess_n4n6gruee8mnzz9gfh', 5, 1, 1, 'view', 1, '2026-04-15 07:15:51', '2026-04-15 07:15:51'),
(10, 8, 'sess_n4n6gruee8mnzz9gfh', 3, 4, 3, 'view', 1, '2026-04-15 07:16:44', '2026-04-15 07:16:44'),
(11, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:26:19', '2026-04-15 23:26:19'),
(12, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:30:35', '2026-04-15 23:30:35'),
(13, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:31:05', '2026-04-15 23:31:05'),
(14, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:31:26', '2026-04-15 23:31:26'),
(15, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:33:22', '2026-04-15 23:33:22'),
(16, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:37:28', '2026-04-15 23:37:28'),
(17, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:38:19', '2026-04-15 23:38:19'),
(18, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:39:45', '2026-04-15 23:39:45'),
(19, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'cart_add', 5, '2026-04-15 23:39:49', '2026-04-15 23:39:49'),
(20, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:40:02', '2026-04-15 23:40:02'),
(21, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:42:20', '2026-04-15 23:42:20'),
(22, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:42:21', '2026-04-15 23:42:21'),
(23, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:49:30', '2026-04-15 23:49:30'),
(24, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:49:31', '2026-04-15 23:49:31'),
(25, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:49:47', '2026-04-15 23:49:47'),
(26, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:49:47', '2026-04-15 23:49:47'),
(27, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-15 23:52:33', '2026-04-15 23:52:33'),
(28, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'cart_add', 5, '2026-04-15 23:54:20', '2026-04-15 23:54:20'),
(29, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-16 00:13:07', '2026-04-16 00:13:07'),
(30, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-16 00:13:55', '2026-04-16 00:13:55'),
(31, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-16 00:15:06', '2026-04-16 00:15:06'),
(32, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-16 00:17:45', '2026-04-16 00:17:45'),
(33, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-16 00:17:46', '2026-04-16 00:17:46'),
(34, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-16 00:19:00', '2026-04-16 00:19:00'),
(35, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 2, 1, 1, 'view', 1, '2026-04-16 00:19:26', '2026-04-16 00:19:26'),
(36, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-16 00:19:42', '2026-04-16 00:19:42'),
(37, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 2, 1, 1, 'view', 1, '2026-04-16 00:39:31', '2026-04-16 00:39:31'),
(38, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 2, 1, 1, 'view', 1, '2026-04-16 00:43:50', '2026-04-16 00:43:50'),
(39, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 2, 1, 1, 'view', 1, '2026-04-16 00:43:52', '2026-04-16 00:43:52'),
(40, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 2, 1, 1, 'view', 1, '2026-04-16 00:44:26', '2026-04-16 00:44:26'),
(41, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 2, 1, 1, 'view', 1, '2026-04-16 00:46:27', '2026-04-16 00:46:27'),
(42, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 2, 1, 1, 'view', 1, '2026-04-16 00:46:28', '2026-04-16 00:46:28'),
(43, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 2, 1, 1, 'view', 1, '2026-04-16 00:52:17', '2026-04-16 00:52:17'),
(44, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-16 00:52:54', '2026-04-16 00:52:54'),
(45, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-16 00:53:19', '2026-04-16 00:53:19'),
(46, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-16 00:56:39', '2026-04-16 00:56:39'),
(47, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 5, 1, 1, 'view', 1, '2026-04-16 00:56:40', '2026-04-16 00:56:40'),
(48, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 1, 1, 1, 'view', 1, '2026-04-16 01:00:18', '2026-04-16 01:00:18'),
(49, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 1, 1, 1, 'view', 1, '2026-04-16 01:27:36', '2026-04-16 01:27:36'),
(50, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 1, 1, 1, 'view', 1, '2026-04-16 01:27:37', '2026-04-16 01:27:37'),
(51, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 1, 1, 1, 'view', 1, '2026-04-16 01:46:41', '2026-04-16 01:46:41'),
(52, 8, 'sess_fcj6g8ugb4pmnyh5hpz', 1, 1, 1, 'view', 1, '2026-04-16 01:46:42', '2026-04-16 01:46:42'),
(53, 8, 'sess_4gxwurlcveomo1f312z', 6, 1, 1, 'view', 1, '2026-04-16 06:34:08', '2026-04-16 06:34:08'),
(54, 8, 'sess_4gxwurlcveomo1f312z', 3, 4, 3, 'view', 1, '2026-04-16 06:36:07', '2026-04-16 06:36:07'),
(55, 8, 'sess_4gxwurlcveomo1f312z', 3, 4, 3, 'view', 1, '2026-04-16 06:40:31', '2026-04-16 06:40:31'),
(56, 8, 'sess_4gxwurlcveomo1f312z', 3, 4, 3, 'cart_add', 5, '2026-04-16 06:40:40', '2026-04-16 06:40:40'),
(57, 8, 'sess_4gxwurlcveomo1f312z', 5, 1, 1, 'view', 1, '2026-04-16 07:28:57', '2026-04-16 07:28:57'),
(58, 8, 'sess_4gxwurlcveomo1f312z', 5, 1, 1, 'view', 1, '2026-04-17 06:38:05', '2026-04-17 06:38:05'),
(59, 8, 'sess_4gxwurlcveomo1f312z', 5, 1, 1, 'view', 1, '2026-04-17 06:38:37', '2026-04-17 06:38:37'),
(60, 8, 'sess_4gxwurlcveomo1f312z', 5, 1, 1, 'cart_add', 5, '2026-04-17 06:38:42', '2026-04-17 06:38:42'),
(61, 8, NULL, 2, 1, 1, 'purchase', 10, '2026-04-17 06:53:07', '2026-04-17 06:53:07'),
(62, 8, NULL, 1, 1, 1, 'purchase', 10, '2026-04-17 06:53:07', '2026-04-17 06:53:07'),
(63, 8, 'sess_4gxwurlcveomo1f312z', 5, 1, 1, 'view', 1, '2026-04-17 07:41:50', '2026-04-17 07:41:50'),
(64, 8, 'sess_4gxwurlcveomo1f312z', 5, 1, 1, 'cart_add', 5, '2026-04-17 07:41:57', '2026-04-17 07:41:57'),
(65, 8, NULL, 2, 1, 1, 'purchase', 10, '2026-04-18 00:30:49', '2026-04-18 00:30:49'),
(66, 8, 'sess_4gxwurlcveomo1f312z', 5, 1, 1, 'view', 1, '2026-04-18 02:39:11', '2026-04-18 02:39:11'),
(67, 8, 'sess_4gxwurlcveomo1f312z', 5, 1, 1, 'cart_add', 5, '2026-04-18 02:39:19', '2026-04-18 02:39:19'),
(68, 8, 'sess_4gxwurlcveomo1f312z', 4, 1, 1, 'view', 1, '2026-04-18 06:10:22', '2026-04-18 06:10:22'),
(69, 8, 'sess_4gxwurlcveomo1f312z', 3, 4, 3, 'view', 1, '2026-04-18 06:33:03', '2026-04-18 06:33:03'),
(70, 8, 'sess_4gxwurlcveomo1f312z', 3, 4, 3, 'cart_add', 5, '2026-04-18 06:33:09', '2026-04-18 06:33:09'),
(71, 8, NULL, 3, 4, 3, 'purchase', 10, '2026-04-18 06:33:28', '2026-04-18 06:33:28'),
(72, 8, NULL, 3, 4, 3, 'purchase', 10, '2026-04-18 06:33:28', '2026-04-18 06:33:28'),
(73, 8, NULL, 3, 4, 3, 'purchase', 10, '2026-04-18 07:00:31', '2026-04-18 07:00:31'),
(74, 8, NULL, 3, 4, 3, 'purchase', 10, '2026-04-18 07:00:31', '2026-04-18 07:00:31'),
(75, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-22 01:42:09', '2026-04-22 01:42:09'),
(76, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-22 01:42:24', '2026-04-22 01:42:24'),
(77, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-22 02:23:36', '2026-04-22 02:23:36'),
(78, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-22 02:23:37', '2026-04-22 02:23:37'),
(79, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-22 02:24:25', '2026-04-22 02:24:25'),
(80, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-22 02:30:00', '2026-04-22 02:30:00'),
(81, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-22 02:30:01', '2026-04-22 02:30:01'),
(82, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-22 02:30:39', '2026-04-22 02:30:39'),
(83, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-22 02:30:50', '2026-04-22 02:30:50'),
(84, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-22 02:30:51', '2026-04-22 02:30:51'),
(85, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-22 02:34:56', '2026-04-22 02:34:56'),
(86, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-23 23:44:36', '2026-04-23 23:44:36'),
(87, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-23 23:45:00', '2026-04-23 23:45:00'),
(88, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-23 23:45:10', '2026-04-23 23:45:10'),
(89, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-23 23:50:30', '2026-04-23 23:50:30'),
(90, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-24 00:01:51', '2026-04-24 00:01:51'),
(91, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-24 00:01:52', '2026-04-24 00:01:52'),
(92, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-24 00:02:11', '2026-04-24 00:02:11'),
(93, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-24 00:03:49', '2026-04-24 00:03:49'),
(94, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-24 00:05:21', '2026-04-24 00:05:21'),
(95, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-24 00:07:54', '2026-04-24 00:07:54'),
(96, 8, NULL, 2, 1, 1, 'purchase', 10, '2026-04-24 00:25:24', '2026-04-24 00:25:24'),
(97, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-24 01:06:47', '2026-04-24 01:06:47'),
(98, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-24 01:07:11', '2026-04-24 01:07:11'),
(99, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-24 01:12:42', '2026-04-24 01:12:42'),
(100, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-24 01:16:38', '2026-04-24 01:16:38'),
(101, 8, NULL, 1, 1, 1, 'purchase', 10, '2026-04-24 01:17:58', '2026-04-24 01:17:58'),
(102, 8, NULL, 2, 1, 1, 'purchase', 10, '2026-04-24 01:27:24', '2026-04-24 01:27:24'),
(103, 8, 'sess_0voik2iy6tdbmo9li19y', 2, 1, 1, 'view', 1, '2026-04-24 01:33:58', '2026-04-24 01:33:58'),
(104, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'view', 1, '2026-04-24 01:35:06', '2026-04-24 01:35:06'),
(105, 8, 'sess_0voik2iy6tdbmo9li19y', 1, 1, 1, 'cart_add', 5, '2026-04-24 01:35:23', '2026-04-24 01:35:23'),
(106, 8, NULL, 1, 1, 1, 'purchase', 10, '2026-04-24 01:35:39', '2026-04-24 01:35:39'),
(107, 8, NULL, 1, 1, 1, 'purchase', 10, '2026-04-24 01:35:42', '2026-04-24 01:35:42'),
(108, 8, NULL, 1, 1, 1, 'purchase', 10, '2026-04-24 01:46:07', '2026-04-24 01:46:07'),
(109, 8, NULL, 1, 1, 1, 'purchase', 10, '2026-04-24 05:04:29', '2026-04-24 05:04:29'),
(110, 8, NULL, 2, 1, 1, 'purchase', 10, '2026-04-27 05:13:15', '2026-04-27 05:13:15'),
(111, 8, NULL, 2, 1, 1, 'purchase', 10, '2026-04-29 23:34:55', '2026-04-29 23:34:55');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_fee_slabs`
--

CREATE TABLE `delivery_fee_slabs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `min_distance_km` decimal(10,2) NOT NULL DEFAULT 0.00,
  `max_distance_km` decimal(10,2) NOT NULL DEFAULT 0.00,
  `fee_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `category` enum('food','product','','') DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `delivery_fee_slabs`
--

INSERT INTO `delivery_fee_slabs` (`id`, `min_distance_km`, `max_distance_km`, `fee_amount`, `category`, `status`, `created_at`, `updated_at`) VALUES
(1, 0.00, 20.00, 50.00, NULL, 1, '2026-04-09 04:58:48', '2026-04-09 05:06:18'),
(2, 0.00, 20.00, 50.00, 'product', 1, '2026-04-09 05:28:37', '2026-04-09 05:28:37'),
(3, 0.00, 20.00, 40.00, 'food', 1, '2026-04-09 05:29:00', '2026-04-09 05:29:00'),
(4, 20.00, 50.00, 100.00, 'product', 1, '2026-04-10 02:14:55', '2026-04-10 02:14:55');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_partner_payouts`
--

CREATE TABLE `delivery_partner_payouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `base_distance_km` decimal(10,2) NOT NULL DEFAULT 0.00,
  `base_payout` decimal(10,2) NOT NULL DEFAULT 0.00,
  `category` enum('food','product','','') DEFAULT NULL,
  `per_km_extra` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `delivery_partner_payouts`
--

INSERT INTO `delivery_partner_payouts` (`id`, `base_distance_km`, `base_payout`, `category`, `per_km_extra`, `status`, `created_at`, `updated_at`) VALUES
(2, 10.00, 40.00, 'product', 5.00, 1, '2026-04-09 05:27:37', '2026-04-09 05:27:37'),
(3, 10.00, 40.00, 'food', 5.00, 1, '2026-04-09 05:27:51', '2026-04-09 05:27:51');

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(12) NOT NULL,
  `mail` varchar(255) NOT NULL,
  `wallet_balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `address` text DEFAULT NULL,
  `bank` varchar(255) DEFAULT NULL,
  `ifsc` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `aadhar_image` varchar(255) DEFAULT NULL,
  `pan_image` varchar(255) DEFAULT NULL,
  `dl_image` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `state` varchar(255) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `name`, `contact`, `mail`, `wallet_balance`, `address`, `bank`, `ifsc`, `gender`, `aadhar_image`, `pan_image`, `dl_image`, `password`, `otp`, `status`, `state`, `district`, `pincode`, `latitude`, `longitude`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Demo Driver One', '9876543210', 'driver1@test.com', 0.00, 'Bhubaneswar, Odisha', 'State Bank of India', 'SBIN0001234', 'Male', 'drivers/aadhar/sample-aadhar.png', 'drivers/pan/sample-pan.png', 'drivers/dl/sample-dl.png', '$2y$12$gaESmQ/ZEmr0V0Bj/hqFKuFqAYKJEmZ9dtufBFXIoozOqQ0l5sdcK', NULL, 1, 'Odisha', 'Khordha', '751001', NULL, NULL, NULL, '2026-03-25 08:54:21', '2026-03-25 23:39:49', NULL),
(2, 'Demo Driver Two', '9123456789', 'driver2@test.com', 0.00, 'Cuttack, Odisha', 'Punjab National Bank', 'PUNB0005678', 'Male', 'drivers/aadhar/sample-aadhar.png', 'drivers/pan/sample-pan.png', 'drivers/dl/sample-dl.png', '$2y$12$ZKQp7deR7jXDbfit/fnyb.RbC6YlN9b8eEVGHv.Q1b4vkLVDIZFx6', NULL, 1, 'Odisha', 'Cuttack', '753001', NULL, NULL, NULL, '2026-03-25 08:54:21', '2026-03-25 08:58:41', NULL),
(3, 'Sagar Mandal', '8249310256', 'sagar123@gmail.com', 1778.95, 'Bhubaneswar', 'SBI', 'SBIN000XXXX', 'Male', 'drivers/documents/1776057889_69dc7e21d9a62.jpg', 'drivers/documents/1776055583_69dc751f664b5.jpg', 'drivers/documents/1776055583_69dc751f92163.jpg', '$2y$12$87HuXp2gU43PFfGzhb5zTuYGXpz15SJuOvQqesKeYdocHQs6uWqfy', NULL, 1, 'Odisha', 'Bhubaneswar', '755014', 20.25272552, 85.75637463, 'KeK7RXxPtE9QGd4ZlUSHmF5jOuYOHdc1Vqk3IkJqfHZSRjebRydmPClBJtp8', '2026-04-12 23:16:23', '2026-04-24 01:47:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `driver_wallet_transactions`
--

CREATE TABLE `driver_wallet_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `driver_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `type` enum('credit','debit') NOT NULL,
  `category` enum('earning','withdrawal','bonus','penalty','return') NOT NULL,
  `status` enum('pending','approved','completed','rejected','paid') NOT NULL DEFAULT 'completed',
  `description` varchar(255) DEFAULT NULL,
  `reference_no` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `driver_wallet_transactions`
--

INSERT INTO `driver_wallet_transactions` (`id`, `driver_id`, `amount`, `type`, `category`, `status`, `description`, `reference_no`, `created_at`, `updated_at`) VALUES
(1, 3, 92.35, 'credit', 'earning', 'completed', 'Earning from Delivery #ORD2026041404585764', NULL, '2026-04-14 01:13:49', '2026-04-14 01:13:49'),
(2, 3, 92.35, 'credit', 'earning', 'completed', 'Earning from Delivery #ORD2026041405461782', NULL, '2026-04-14 01:15:01', '2026-04-14 01:15:01'),
(3, 3, 100.00, 'debit', 'withdrawal', 'pending', 'Payout request', NULL, '2026-04-14 01:15:11', '2026-04-14 01:15:11'),
(4, 3, 92.35, 'credit', 'earning', 'completed', 'Earning from Delivery #ORD2026041406465799', NULL, '2026-04-14 01:19:23', '2026-04-14 01:19:23'),
(5, 3, 100.00, 'debit', 'withdrawal', 'paid', 'Paid by Admin', '86099-0', '2026-04-14 01:20:10', '2026-04-14 01:20:35'),
(6, 3, 494.90, 'credit', 'earning', 'completed', 'Delivery Earning: Chicken 65 (#ID: 10)', NULL, '2026-04-18 02:11:03', '2026-04-18 02:11:03'),
(7, 3, 494.90, 'credit', 'earning', 'completed', 'Delivery Earning: Product (#ID: 11)', NULL, '2026-04-18 02:11:03', '2026-04-18 02:11:03'),
(8, 3, 504.90, 'credit', 'earning', 'completed', 'Delivery Earning: Chicken 65 (#ID: 1)', NULL, '2026-04-18 05:08:13', '2026-04-18 05:08:13'),
(9, 3, 51.80, 'credit', 'earning', 'completed', 'Delivery Earning: Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men (#ID: 2)', NULL, '2026-04-18 06:35:03', '2026-04-18 06:35:03'),
(10, 3, 51.80, 'credit', 'earning', 'completed', 'Delivery Earning: Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men (#ID: 3)', NULL, '2026-04-18 06:35:03', '2026-04-18 06:35:03'),
(11, 3, 51.80, 'credit', 'earning', 'completed', 'Delivery Earning: Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men (#ID: 4)', NULL, '2026-04-18 07:02:17', '2026-04-18 07:02:17'),
(12, 3, 51.80, 'credit', 'earning', 'completed', 'Delivery Earning: Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men (#ID: 5)', NULL, '2026-04-18 07:02:17', '2026-04-18 07:02:17');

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
-- Table structure for table `food_addons`
--

CREATE TABLE `food_addons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `addon_category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `food_addons`
--

INSERT INTO `food_addons` (`id`, `vendor_id`, `addon_category_id`, `name`, `price`, `status`, `created_at`, `updated_at`) VALUES
(3, 4, 1, 'Extra Cheese', 121.00, 1, '2026-04-07 06:25:57', '2026-04-07 06:54:21'),
(4, 4, 1, 'Pepsi', 20.00, 1, '2026-04-07 06:46:30', '2026-04-07 06:46:30'),
(5, 14, 4, 'Extra Cheese', 25.00, 1, '2026-04-15 05:10:12', '2026-04-15 05:10:12');

-- --------------------------------------------------------

--
-- Table structure for table `food_addon_categories`
--

CREATE TABLE `food_addon_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `min_select` int(11) NOT NULL DEFAULT 0,
  `max_select` int(11) NOT NULL DEFAULT 5,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `food_addon_categories`
--

INSERT INTO `food_addon_categories` (`id`, `vendor_id`, `name`, `min_select`, `max_select`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 'Soft drinkss', 1, 10, 1, '2026-04-07 05:29:53', '2026-04-07 05:50:27'),
(2, 4, 'Burgers/Sandwiches', 1, 10, 1, '2026-04-07 05:54:13', '2026-04-07 05:54:13'),
(3, 4, 'Pasta/Noodles', 1, 10, 1, '2026-04-07 06:05:34', '2026-04-07 06:05:34'),
(4, 14, 'Extras', 0, 3, 1, '2026-04-15 05:04:07', '2026-04-15 05:04:07'),
(5, 14, 'Add Drinks', 0, 2, 1, '2026-04-15 05:04:29', '2026-04-15 05:04:29');

-- --------------------------------------------------------

--
-- Table structure for table `food_addon_images`
--

CREATE TABLE `food_addon_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `food_addon_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `food_addon_images`
--

INSERT INTO `food_addon_images` (`id`, `food_addon_id`, `image`, `created_at`, `updated_at`) VALUES
(1, 3, 'food_addons/1775562957_69d4f0cd5cbb2.jpg', '2026-04-07 06:25:57', '2026-04-07 06:25:57'),
(2, 3, 'food_addons/1775562958_69d4f0cea4591.jpg', '2026-04-07 06:25:58', '2026-04-07 06:25:58'),
(3, 4, 'food_addons/1775564190_69d4f59ead448.jpg', '2026-04-07 06:46:30', '2026-04-07 06:46:30'),
(4, 5, 'food_addons/1776252711_69df772782b9f.jpg', '2026-04-15 06:01:51', '2026-04-15 06:01:51');

-- --------------------------------------------------------

--
-- Table structure for table `food_images`
--

CREATE TABLE `food_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `food_variant_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `food_images`
--

INSERT INTO `food_images` (`id`, `food_variant_id`, `image`, `created_at`, `updated_at`) VALUES
(1, 1, 'foods/1775542109_69d49f5d99d32.jpg', '2026-04-07 00:38:30', '2026-04-07 00:38:30'),
(2, 1, 'foods/1775542110_69d49f5eed4de.jpg', '2026-04-07 00:38:30', '2026-04-07 00:38:30'),
(3, 2, 'foods/1775542111_69d49f5fa65ff.jpg', '2026-04-07 00:38:31', '2026-04-07 00:38:31'),
(4, 2, 'foods/1775542112_69d49f6036052.jpg', '2026-04-07 00:38:32', '2026-04-07 00:38:32'),
(5, 3, 'foods/1775546411_69d4b02b4e8b2.jpg', '2026-04-07 01:50:11', '2026-04-07 01:50:11'),
(6, 3, 'foods/1775546412_69d4b02c55978.jpg', '2026-04-07 01:50:12', '2026-04-07 01:50:12'),
(7, 4, 'foods/1775546412_69d4b02c979cf.jpg', '2026-04-07 01:50:12', '2026-04-07 01:50:12'),
(8, 4, 'foods/1775546412_69d4b02ce0db3.jpg', '2026-04-07 01:50:12', '2026-04-07 01:50:12'),
(9, 5, 'foods/1775546628_69d4b1048ebc5.jpg', '2026-04-07 01:53:48', '2026-04-07 01:53:48'),
(10, 5, 'foods/1775546629_69d4b1051d2aa.jpg', '2026-04-07 01:53:49', '2026-04-07 01:53:49'),
(11, 5, 'foods/1775546629_69d4b1053c03c.jpg', '2026-04-07 01:53:49', '2026-04-07 01:53:49'),
(12, 5, 'foods/1775546629_69d4b105b594c.jpg', '2026-04-07 01:53:49', '2026-04-07 01:53:49'),
(13, 6, 'foods/1775546630_69d4b1060874d.jpg', '2026-04-07 01:53:50', '2026-04-07 01:53:50'),
(14, 6, 'foods/1775546631_69d4b10706fbe.jpg', '2026-04-07 01:53:51', '2026-04-07 01:53:51'),
(15, 6, 'foods/1775546631_69d4b1073bb5d.jpg', '2026-04-07 01:53:51', '2026-04-07 01:53:51'),
(16, 6, 'foods/1775546632_69d4b10833f69.jpg', '2026-04-07 01:53:52', '2026-04-07 01:53:52'),
(17, 7, 'foods/1775547795_69d4b5938490a.jpg', '2026-04-07 02:13:15', '2026-04-07 02:13:15'),
(18, 7, 'foods/1775547795_69d4b593e07a5.jpg', '2026-04-07 02:13:15', '2026-04-07 02:13:15'),
(19, 8, 'foods/1776257129_69df8869ad68a.jpg', '2026-04-15 07:15:29', '2026-04-15 07:15:29');

-- --------------------------------------------------------

--
-- Table structure for table `food_items`
--

CREATE TABLE `food_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `food_menu_id` bigint(20) UNSIGNED DEFAULT NULL,
  `vendor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `min_qty` int(11) NOT NULL DEFAULT 1,
  `max_qty` int(11) NOT NULL DEFAULT 10,
  `admin_profit_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `delivery_charge` decimal(8,2) NOT NULL,
  `offer_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `food_items`
--

INSERT INTO `food_items` (`id`, `food_menu_id`, `vendor_id`, `name`, `description`, `min_qty`, `max_qty`, `admin_profit_percent`, `delivery_charge`, `offer_percent`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 4, 'KFC chicken', '<p>World\'s second-largest chain, specialized in original and hot &amp; crispy chicken.</p>', 0, 0, 0.00, 0.00, 0.00, 1, '2026-04-07 00:38:26', '2026-04-07 00:38:26', NULL),
(2, 1, 4, 'Chicken Sandwiches', '<p>Classic, spicy, and deluxe versions.</p>', 0, 0, 0.00, 0.00, 0.00, 1, '2026-04-07 01:50:10', '2026-04-07 01:50:10', NULL),
(3, 1, 4, 'Chicken Tenders/Strips', '<p>Breaded, boneless chicken strips.</p>', 0, 0, 0.00, 0.00, 0.00, 1, '2026-04-07 01:53:47', '2026-04-07 01:53:47', NULL),
(4, 1, 8, 'KFC chicken', '<p>Demo</p>', 0, 0, 0.00, 0.00, 0.00, 1, '2026-04-07 02:13:14', '2026-04-07 02:13:14', NULL),
(5, 1, 14, 'Chicken 65', '<p>This is fresh chicken 65 , have 10 piece.</p>', 0, 0, 20.00, 20.00, 0.00, 1, '2026-04-15 07:15:27', '2026-04-17 05:51:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `food_menus`
--

CREATE TABLE `food_menus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `food_menus`
--

INSERT INTO `food_menus` (`id`, `name`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Chicken', 'food_menu/1774934483_69cb59d36a693.jpg', 1, '2026-03-30 04:57:29', '2026-03-30 23:51:23'),
(2, 'Pasta dishes', 'food_menu/1774935318_69cb5d16a54f2.jpg', 1, '2026-03-31 00:05:18', '2026-03-31 00:05:18'),
(3, 'Noodles', 'food_menu/1774935406_69cb5d6ebbd89.jpg', 1, '2026-03-31 00:06:17', '2026-03-31 00:06:46');

-- --------------------------------------------------------

--
-- Table structure for table `food_variants`
--

CREATE TABLE `food_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `food_id` bigint(20) UNSIGNED NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `mrp` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `unit` varchar(255) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `description` varchar(250) DEFAULT NULL,
  `available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `food_variants`
--

INSERT INTO `food_variants` (`id`, `food_id`, `price`, `mrp`, `quantity`, `unit`, `stock`, `description`, `available`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 120.00, 120.00, 1, 'Full', 0, '<p>World\'s second-largest chain, specialized in original and hot &amp; crispy chicken.</p>', 1, '2026-04-07 00:38:26', '2026-04-07 00:53:19', NULL),
(2, 1, 70.00, 70.00, 1, 'Half', 0, '<p>World\'s second-largest chain, specialized in original and hot &amp; crispy chicken.</p>', 1, '2026-04-07 00:38:31', '2026-04-07 00:53:19', NULL),
(3, 2, 150.00, 150.00, 1, 'Full', 0, '<p>Classic, spicy, and deluxe versions.</p>', 1, '2026-04-07 01:50:10', '2026-04-07 01:50:10', NULL),
(4, 2, 90.00, 90.00, 1, 'Half', 0, '<p>Classic, spicy, and deluxe versions.</p>', 1, '2026-04-07 01:50:12', '2026-04-07 01:50:12', NULL),
(5, 3, 250.00, 250.00, 1, 'Full', 0, '<p>Breaded, boneless chicken strips.</p>', 1, '2026-04-07 01:53:48', '2026-04-07 01:53:48', NULL),
(6, 3, 150.00, 150.00, 1, 'Half', 0, '<p>Breaded, boneless chicken strips.</p>', 1, '2026-04-07 01:53:49', '2026-04-07 01:53:49', NULL),
(7, 4, 150.00, 150.00, 1, 'Full', 0, '<p>Demo</p>', 1, '2026-04-07 02:13:14', '2026-04-07 02:13:14', NULL),
(8, 5, 199.00, 500.00, 1, 'Full', 50, '<p>this is variant</p>', 1, '2026-04-15 07:15:27', '2026-04-16 06:57:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `food_variant_addons`
--

CREATE TABLE `food_variant_addons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `food_variant_id` bigint(20) UNSIGNED NOT NULL,
  `food_addon_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(1, 1, 1, 'Demo Grocery Product', '<p>Sample grocery description</p>', 1, 10, 1, 25.00, 0.00, 25.00, 1, '2026-03-26 01:38:58', '2026-04-13 07:39:52', NULL),
(2, 1, 1, 'Grocery Product 2', 'Sample grocery description', 1, 10, 1, 25.00, 0.00, 20.00, 0, '2026-03-26 01:55:40', '2026-03-26 04:19:36', NULL),
(3, 4, 3, 'Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men', '<h4>Product Details</h4><p>Display: Analogue<br>Movement: Quartz<br>Power source: Battery<br>Dial style: Printed round brass dial<br>Features: Reset Time<br>Strap style: Blue regular, synthetic strap with a tang closure<br>Water resistance: 30 m<br>Comes in a signature WROGN case</p><h4>Size &amp; Fit</h4><p>Dial width:<br>Strap Width</p><h4>Complete The Look</h4><p>This impressive, trendy watch from WROGN is sure to draw attention when you tell the time. Team this silver watch with trim denims and a nice T-shirt when you\'re meeting your pals for dinner and drinks.</p>', 1, 10, 1, 10.00, 0.00, 10.00, 0, '2026-03-26 01:55:41', '2026-04-08 01:03:37', NULL),
(4, 1, 1, 'iphone 17', '<p>Sample grocery description</p>', 1, 10, 1, 25.00, 0.00, 15.00, 1, '2026-03-26 01:55:41', '2026-04-08 00:08:11', NULL),
(5, 1, 1, 'iPhone 17', '<p><strong>Key Features &amp; Specifications:</strong></p><ul><li><strong>Display:</strong> 6.9-inch Super Retina XDR OLED, 1Hz-120Hz ProMotion, 3,000 nits peak brightness.</li><li><strong>Design:</strong> Heat-forged Aluminum unibody, 2TB storage option.</li><li><strong>Performance:</strong> A19 Pro chipset (3nm), 12GB RAM.</li><li><strong>Camera System:</strong><ul><li><strong>Main:</strong> 48MP (f/1.8).</li><li><strong>Telephoto:</strong> 48MP (4x optical zoom, tetraprism).</li><li><strong>Ultrawide:</strong> 48MP (f/2.2).</li><li><strong>Front:</strong> 18MP Center Stage camera.</li></ul></li><li><strong>Battery:</strong> Improved battery life with roughly 30+ hours of usage.</li><li><strong>Connectivity:</strong> USB-C, Wi-Fi 7, Bluetooth 6, 25W MagSafe.</li><li><strong>AI:</strong> Apple Intelligence integrated.</li><li><strong>Colors:</strong> Cosmic Orange, Deep Blue, and Silver.&nbsp;</li></ul>', 1, 10, 2, 0.00, 0.00, 0.00, 1, '2026-03-30 02:00:15', '2026-03-30 02:26:07', NULL),
(6, 1, 1, 'iPhone 17 Pro Max', '<p>dghdgfhdfhg</p>', 1, 10, 1, 0.00, 0.00, 0.00, 1, '2026-04-07 23:56:25', '2026-04-07 23:56:25', NULL),
(7, 5, 8, 'Fresh Red Onions', 'Organic fresh red onions sourced from local farms.', 1, 10, 1, 5.00, 0.00, 20.00, 1, '2026-04-22 01:19:41', '2026-04-22 01:20:44', NULL),
(8, 5, 8, 'Farm Fresh Tomatoes', 'Ripe and juicy tomatoes, perfect for salads and cooking.', 1, 10, 1, 5.00, 0.00, 10.00, 1, '2026-04-22 01:19:41', '2026-04-22 01:20:52', NULL),
(9, 6, 9, 'Amul Taaza Milk', 'Fresh and pure milk, homogenized and pasteurized.', 1, 10, 1, 5.00, 0.00, 20.00, 1, '2026-04-22 01:19:41', '2026-04-22 01:21:03', NULL),
(10, 7, 10, 'Coca-Cola Zero Sugar', 'Zero sugar soft drink with the classic Coca-Cola taste.', 1, 10, 1, 5.00, 0.00, 50.00, 1, '2026-04-22 01:19:41', '2026-04-22 01:21:10', NULL),
(11, 8, 11, 'Lay\'s Classic Salted', 'Classic salted potato chips, crispy and delicious.', 1, 10, 1, 5.00, 0.00, 0.00, 1, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(12, 6, 9, 'Farm Fresh Eggs', 'Fresh brown eggs from free-range chickens.', 1, 10, 1, 5.00, 0.00, 0.00, 1, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(13, 9, 12, 'Britannia Marie Gold', 'Healthy and crispy tea-time biscuits.', 1, 10, 1, 5.00, 0.00, 0.00, 1, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(14, 7, 10, 'Red Label Tea', 'Brooke Bond Red Label Natural Care Tea.', 1, 10, 1, 5.00, 0.00, 0.00, 1, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(15, 8, 11, 'Maggi 2-Minute Noodles', 'Favorite instant noodles with the masala taste.', 1, 10, 1, 5.00, 0.00, 0.00, 1, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(16, 8, 11, 'Organic Honey', 'Pure and organic honey collected from forests.', 1, 10, 1, 5.00, 0.00, 0.00, 1, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(17, 7, 10, 'Nescafé Classic Coffee', 'Pure instant coffee for the perfect morning start.', 1, 10, 1, 5.00, 0.00, 0.00, 1, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(18, 8, 11, 'Pringles Potato Chips', 'Original flavored Pringles potato crisps.', 1, 10, 1, 5.00, 0.00, 0.00, 1, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(19, 9, 12, 'Brown Bread', 'Whole wheat healthy brown bread, baked fresh.', 1, 10, 1, 5.00, 0.00, 0.00, 1, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(20, 5, 8, 'Frozen Green Peas', 'Individually quick frozen fresh green peas.', 1, 10, 1, 5.00, 0.00, 0.00, 1, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(21, 6, 9, 'Amul Butter', 'The utterly butterly delicious salted butter.', 1, 10, 1, 5.00, 0.00, 0.00, 1, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL);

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
(4, 'Fashion', 'categories/1774333365_69c22db55f33c.jpg', 'Fashion', '<p>Fashion</p>', '2026-03-24 00:52:45', '2026-03-24 00:52:45'),
(5, 'Vegetables & Fruits', NULL, NULL, NULL, '2026-04-22 01:19:11', '2026-04-22 01:19:11'),
(6, 'Dairy & Eggs', NULL, NULL, NULL, '2026-04-22 01:19:11', '2026-04-22 01:19:11'),
(7, 'Beverages', NULL, NULL, NULL, '2026-04-22 01:19:11', '2026-04-22 01:19:11'),
(8, 'Snacks & Branded Foods', NULL, NULL, NULL, '2026-04-22 01:19:11', '2026-04-22 01:19:11'),
(9, 'Bakery & Cakes', NULL, NULL, NULL, '2026-04-22 01:19:11', '2026-04-22 01:19:11');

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
(9, 5, 'groceries/sample1.jpg', '2026-03-26 01:55:41', '2026-04-08 01:03:37', '2026-04-08 01:03:37'),
(10, 5, 'groceries/sample2.jpg', '2026-03-26 01:55:41', '2026-04-08 01:03:37', '2026-04-08 01:03:37'),
(11, 6, 'groceries/sample3.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(12, 6, 'groceries/sample4.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(13, 7, 'groceries/sample1.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(14, 7, 'groceries/sample2.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(15, 8, 'groceries/sample3.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(16, 8, 'groceries/sample4.jpg', '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(17, 9, 'groceries/1774855816_69ca268847e2d.jpg', '2026-03-30 02:00:16', '2026-03-30 02:00:16', NULL),
(18, 11, 'groceries/1775625986_69d5e702ca70b.jpg', '2026-04-07 23:56:27', '2026-04-07 23:56:27', NULL),
(19, 5, 'groceries/1775630018_69d5f6c2559e6.jpg', '2026-04-08 01:03:38', '2026-04-08 01:03:38', NULL),
(20, 5, 'groceries/1775630019_69d5f6c30dd3b.jpg', '2026-04-08 01:03:39', '2026-04-08 01:03:39', NULL),
(21, 5, 'groceries/1775630020_69d5f6c406029.jpg', '2026-04-08 01:03:40', '2026-04-08 01:03:40', NULL),
(22, 5, 'groceries/1775630020_69d5f6c469ec5.jpg', '2026-04-08 01:03:40', '2026-04-08 01:03:40', NULL),
(23, 5, 'groceries/1775630022_69d5f6c68df43.jpg', '2026-04-08 01:03:42', '2026-04-08 01:03:42', NULL),
(24, 5, 'groceries/1775630023_69d5f6c7df5f0.jpg', '2026-04-08 01:03:43', '2026-04-08 01:03:43', NULL);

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
(1, 1, 'iphone', 'subcategories/1774348468_69c268b4293f2.jpg', 'iphone', '<p>iphone 17</p>', '2026-03-24 04:13:29', '2026-03-30 01:14:01'),
(2, 2, '5 in 1 Multipurpose', 'subcategories/1774346946_69c262c28b8a9.jpg', '5 in 1 Multipurpose', '<p>5 in 1 Multipurpose</p>', '2026-03-24 04:39:06', '2026-03-24 04:39:06'),
(3, 4, 'Watch', 'subcategories/1775629952_69d5f68004800.jpg', 'Watch', '<p>Watch</p>', '2026-04-08 01:02:32', '2026-04-08 01:02:32'),
(4, 1, 'General', NULL, NULL, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41'),
(5, 2, 'General', NULL, NULL, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41'),
(6, 3, 'General', NULL, NULL, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41'),
(7, 4, 'General', NULL, NULL, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41'),
(8, 5, 'General', NULL, NULL, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41'),
(9, 6, 'General', NULL, NULL, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41'),
(10, 7, 'General', NULL, NULL, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41'),
(11, 8, 'General', NULL, NULL, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41'),
(12, 9, 'General', NULL, NULL, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41');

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
  `is_open_box` tinyint(1) NOT NULL DEFAULT 0,
  `stock` int(11) DEFAULT NULL,
  `stockout_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `grocery_variants`
--

INSERT INTO `grocery_variants` (`id`, `grocery_id`, `price`, `mrp`, `quantity`, `unit`, `available`, `no_return`, `is_open_box`, `stock`, `stockout_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 100.00, 120.00, 1, 'Kg', 'Available', 1, 1, 45, NULL, '2026-03-26 01:38:58', '2026-04-24 05:04:29', NULL),
(2, 1, 750.00, 1000.00, 2, 'Kg', 'Available', 1, 0, 0, NULL, '2026-03-26 01:38:58', '2026-04-13 07:39:52', NULL),
(3, 2, 100.00, 120.00, 1, '1 Kg', 'Available', 1, 0, 45, NULL, '2026-03-26 01:55:40', '2026-04-29 23:34:51', NULL),
(4, 2, 750.00, 1000.00, 2, '2 Kg', 'Available', 1, 0, 0, NULL, '2026-03-26 01:55:41', '2026-03-26 01:55:41', NULL),
(5, 3, 753.00, 2899.00, 1, 'Piece', 'Available', 1, 0, 100, NULL, '2026-03-26 01:55:41', '2026-04-08 01:03:37', NULL),
(6, 3, 750.00, 1000.00, 2, '2 Kg', 'Available', 1, 0, 25, NULL, '2026-03-26 01:55:41', '2026-04-08 01:03:37', '2026-04-08 01:03:37'),
(7, 4, 100.00, 120.00, 128, 'GB', 'Available', 1, 0, 50, NULL, '2026-03-26 01:55:41', '2026-04-18 05:52:00', NULL),
(8, 4, 750.00, 1000.00, 256, 'GB', 'Available', 1, 0, 25, NULL, '2026-03-26 01:55:41', '2026-04-08 00:08:11', NULL),
(9, 5, 191899.00, 250000.00, 1, 'Piece', 'Available', 1, 0, 150, NULL, '2026-03-30 02:00:15', '2026-03-30 02:00:15', NULL),
(10, 5, 500000.00, 500000.00, 2, 'Piece', 'Available', 1, 0, 100, NULL, '2026-03-30 02:26:51', '2026-03-30 02:26:51', NULL),
(11, 6, 10.00, 20.00, 1, 'Piece', 'Available', 1, 0, 100, NULL, '2026-04-07 23:56:25', '2026-04-07 23:56:25', NULL),
(12, 7, 45.00, 55.00, 1, 'kg', 'Available', 1, 0, 100, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(13, 7, 210.00, 250.00, 5, 'kg', 'Available', 1, 0, 50, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(14, 8, 30.00, 40.00, 1, 'kg', 'Available', 1, 0, 80, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(15, 9, 26.00, 28.00, 500, 'ml', 'Available', 1, 0, 200, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(16, 9, 50.00, 54.00, 1, 'L', 'Available', 1, 0, 150, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(17, 10, 35.00, 40.00, 250, 'ml', 'Available', 1, 0, 300, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(18, 10, 85.00, 95.00, 1, 'L', 'Available', 1, 0, 100, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(19, 11, 10.00, 10.00, 25, 'g', 'Available', 1, 0, 500, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(20, 11, 20.00, 20.00, 50, 'g', 'Available', 1, 0, 400, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(21, 12, 45.00, 50.00, 6, 'pcs', 'Available', 1, 0, 60, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(22, 12, 85.00, 95.00, 12, 'pcs', 'Available', 1, 0, 40, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(23, 13, 25.00, 30.00, 250, 'g', 'Available', 1, 0, 200, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(24, 14, 145.00, 160.00, 250, 'g', 'Available', 1, 0, 120, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(25, 14, 280.00, 310.00, 500, 'g', 'Available', 1, 0, 80, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(26, 15, 12.00, 14.00, 70, 'g', 'Available', 1, 0, 1000, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(27, 15, 90.00, 96.00, 560, 'g', 'Available', 1, 0, 150, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(28, 16, 199.00, 250.00, 250, 'g', 'Available', 1, 0, 45, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(29, 17, 160.00, 180.00, 50, 'g', 'Available', 1, 0, 100, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(30, 18, 99.00, 110.00, 107, 'g', 'Available', 1, 0, 90, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(31, 19, 40.00, 45.00, 400, 'g', 'Available', 1, 0, 30, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(32, 20, 60.00, 75.00, 500, 'g', 'Available', 1, 0, 55, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(33, 21, 52.00, 54.00, 100, 'g', 'Available', 1, 0, 180, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL),
(34, 21, 255.00, 265.00, 500, 'g', 'Available', 1, 0, 70, NULL, '2026-04-22 01:19:41', '2026-04-22 01:19:41', NULL);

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
(27, '2026_03_27_124040_create_payments_table', 16),
(28, '2026_03_30_081316_add_driver_id_to_orders_table', 17),
(29, '2026_03_30_094805_create_notifications_table', 18),
(30, '2026_03_30_102351_create_food_menus_table', 19),
(32, '2026_03_31_120523_create_food_items_table', 20),
(33, '2026_03_31_120655_create_food_variants_table', 20),
(34, '2026_03_31_120733_create_food_images_table', 20),
(35, '2026_04_07_080846_create_food_addon_categories_table', 21),
(36, '2026_04_07_080947_create_food_addons_table', 21),
(37, '2026_04_07_081050_create_food_variant_addons_table', 21),
(38, '2026_04_07_081758_create_food_addon_images_table', 22),
(39, '2026_04_09_101745_create_delivery_partner_payouts_table', 23),
(40, '2026_04_09_102000_create_delivery_fee_slabs_table', 24),
(41, '2026_04_09_111015_add_country_field_to_vendors_table', 25),
(42, '2026_04_10_075519_add_new_column_order_items', 26),
(43, '2026_04_13_062408_create_order_item_deliveries_table', 27),
(44, '2026_04_13_095632_add_location_to_drivers', 28),
(45, '2026_04_13_183000_add_is_open_box_to_grocery_variants_table', 29),
(46, '2026_04_14_062800_add_wallet_balance_to_drivers_table', 30),
(47, '2026_04_14_062812_create_driver_wallet_transactions_table', 30),
(48, '2026_04_14_100353_create_customer_activities_table', 31),
(49, '2026_04_16_051231_add_food_item_id_cart', 32),
(50, '2026_04_16_075830_add_food_addon_id_to_carts_table', 33),
(51, '2026_04_17_094216_add_column_food_item_id', 34),
(52, '2026_04_17_123800_add_type_to_carts', 35),
(53, '2026_04_17_123900_add_type_to_order_items', 36),
(54, '2026_04_17_131700_add_type_to_orders', 37),
(55, '2026_04_18_130500_add_wallet_balance_to_vendors_table', 38),
(56, '2026_04_18_130501_create_vendor_wallet_transactions_table', 38),
(57, '2026_04_18_110013_add_category_id_to_product_offers_table', 39),
(58, '2026_04_22_000000_create_contact_messages_table', 40),
(59, '2026_04_22_071553_add_food_id_to_product_ratings_table', 41),
(60, '2026_04_24_061545_add_cancel_media_to_order_item_deliveries_table', 42),
(61, '2026_04_24_104406_add_can_assign_driver_to_vendors_table', 43),
(62, '2026_04_27_080809_create_notification_logs_table', 44),
(63, '2026_04_27_082218_add_is_read_to_notification_logs_table', 45);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('082d58b7-92b5-442a-ab37-afbd937eaea2', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":7,\"order_no\":\"ORD2026042406475741\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Demo Grocery Product\",\"quantity\":1,\"price\":\"100.00\"}],\"message\":\"You have a new order: #ORD2026042406475741 from Sagar Mandal\"}', NULL, '2026-04-24 01:17:58', '2026-04-24 01:17:58'),
('09ea035e-d511-4127-b9c7-f177a50ca2bf', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":11,\"order_no\":\"ORD2026042407054110\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Demo Grocery Product\",\"quantity\":1,\"price\":\"100.00\"}],\"message\":\"You have a new order: #ORD2026042407054110 from Sagar Mandal\"}', NULL, '2026-04-24 01:35:42', '2026-04-24 01:35:42'),
('0d47f71a-d1b6-4fc5-bd11-44a5399e1ae0', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":2,\"order_no\":\"ORD2026041806004898\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":1,\"price\":\"125.00\"}],\"message\":\"You have a new order: #ORD2026041806004898 from Sagar Mandal\"}', NULL, '2026-04-18 00:30:49', '2026-04-18 00:30:49'),
('1fab9972-23ae-421e-8b02-4ef1a23d6bd5', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":10,\"order_no\":\"ORD2026042407053885\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Demo Grocery Product\",\"quantity\":1,\"price\":\"125.00\"}],\"message\":\"You have a new order: #ORD2026042407053885 from Sagar Mandal\"}', NULL, '2026-04-24 01:35:39', '2026-04-24 01:35:39'),
('25a28208-fa47-4b78-85d3-0616b4eb7d9f', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":1,\"order_no\":\"ORD2026041307315157\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":1,\"price\":\"125.00\"},{\"name\":\"Demo Grocery Product\",\"quantity\":1,\"price\":\"0.00\"}],\"message\":\"You have a new order: #ORD2026041307315157 from Sagar Mandal\"}', NULL, '2026-04-13 02:01:51', '2026-04-13 02:01:51'),
('2c13960c-f396-48d4-a575-326993f7bfdf', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 14, '{\"order_id\":13,\"order_no\":\"ORD2026041712230266\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Chicken 65\",\"quantity\":1,\"price\":\"219.00\"},{\"name\":\"Extra Cheese\",\"quantity\":1,\"price\":\"25.00\"}],\"message\":\"You have a new order: #ORD2026041712230266 from Sagar Mandal\"}', NULL, '2026-04-17 06:53:07', '2026-04-17 06:53:07'),
('345cd479-7250-4476-b71d-7b5d8fbbcc18', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":9,\"order_no\":\"ORD2026041404585764\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Demo Grocery Product\",\"quantity\":1,\"price\":\"125.00\"}],\"message\":\"You have a new order: #ORD2026041404585764 from Sagar Mandal\"}', NULL, '2026-04-13 23:28:59', '2026-04-13 23:28:59'),
('3e99ed6c-dc0c-461d-a6f2-4e6860244e28', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":2,\"order_no\":\"ORD2026041306445246\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":1,\"price\":\"125.00\"},{\"name\":\"Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men\",\"quantity\":1,\"price\":\"763.00\"}],\"message\":\"You have a new order: #ORD2026041306445246 from Sagar Mandal\"}', NULL, '2026-04-13 01:14:52', '2026-04-13 01:14:52'),
('471567d0-c29e-4570-a483-195552b55d97', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":14,\"order_no\":\"ORD2026042710431071\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":1,\"price\":\"125.00\"}],\"message\":\"You have a new order: #ORD2026042710431071 from Sagar Mandal\"}', NULL, '2026-04-27 05:13:13', '2026-04-27 05:13:13'),
('51799db3-ffa0-4858-ac60-84c5ff7bc0bd', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":12,\"order_no\":\"ORD2026042407160628\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Demo Grocery Product\",\"quantity\":1,\"price\":\"125.00\"}],\"message\":\"You have a new order: #ORD2026042407160628 from Sagar Mandal\"}', NULL, '2026-04-24 01:46:07', '2026-04-24 01:46:07'),
('58eb605e-2b09-4a2a-874e-7c6e600097a5', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":8,\"order_no\":\"ORD2026041312294753\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":1,\"price\":\"125.00\"}],\"message\":\"You have a new order: #ORD2026041312294753 from Sagar Mandal\"}', NULL, '2026-04-13 06:59:48', '2026-04-13 06:59:48'),
('59ce556a-5e7e-4427-aeab-c462daa5c21a', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":10,\"order_no\":\"ORD2026041405461782\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":1,\"price\":\"125.00\"}],\"message\":\"You have a new order: #ORD2026041405461782 from Sagar Mandal\"}', NULL, '2026-04-14 00:16:18', '2026-04-14 00:16:18'),
('60c2c8c5-d023-4e98-9070-1dc87600182d', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":12,\"order_no\":\"ORD2026041406465799\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":1,\"price\":\"125.00\"}],\"message\":\"You have a new order: #ORD2026041406465799 from Sagar Mandal\"}', NULL, '2026-04-14 01:16:57', '2026-04-14 01:16:57'),
('60cbbeab-31d9-474f-baab-99b1ab01ab23', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":9,\"order_no\":\"ORD2026042406572298\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":1,\"price\":\"100.00\"}],\"message\":\"You have a new order: #ORD2026042406572298 from Sagar Mandal\"}', NULL, '2026-04-24 01:27:24', '2026-04-24 01:27:24'),
('6ea06e40-452b-42ae-a5e6-dfae79bf767c', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":6,\"order_no\":\"ORD2026042405552156\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":1,\"price\":\"125.00\"}],\"message\":\"You have a new order: #ORD2026042405552156 from Sagar Mandal\"}', NULL, '2026-04-24 00:25:24', '2026-04-24 00:25:24'),
('6fb95505-77ee-4056-ad85-daf4b42ae701', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":13,\"order_no\":\"ORD2026042410342886\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Demo Grocery Product\",\"quantity\":1,\"price\":\"125.00\"}],\"message\":\"You have a new order: #ORD2026042410342886 from Sagar Mandal\"}', NULL, '2026-04-24 05:04:29', '2026-04-24 05:04:29'),
('72900950-7f7c-4cd8-a000-352b47a95e33', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 14, '{\"order_id\":3,\"order_no\":\"ORD2026041808093399\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Chicken 65\",\"quantity\":2,\"price\":\"219.00\"}],\"message\":\"You have a new order: #ORD2026041808093399 from Sagar Mandal\"}', NULL, '2026-04-18 02:39:34', '2026-04-18 02:39:34'),
('8008d528-d8c9-4e88-8cf3-328d4d6a2bfa', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":7,\"order_no\":\"ORD2026041307565222\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":1,\"price\":\"125.00\"}],\"message\":\"You have a new order: #ORD2026041307565222 from Sagar Mandal\"}', NULL, '2026-04-13 02:26:53', '2026-04-13 02:26:53'),
('92616461-2932-4b44-84e1-68848f8fe41f', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":11,\"order_no\":\"ORD2026041405500383\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men\",\"quantity\":1,\"price\":\"763.00\"}],\"message\":\"You have a new order: #ORD2026041405500383 from Sagar Mandal\"}', NULL, '2026-04-14 00:20:03', '2026-04-14 00:20:03'),
('95d78c86-a504-4bbe-9b71-b24f51d7251b', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":20,\"order_no\":\"ORD2026041008052729\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":1,\"price\":\"100.00\"}],\"message\":\"You have a new order: #ORD2026041008052729 from Sagar Mandal\"}', NULL, '2026-04-10 02:35:30', '2026-04-10 02:35:30'),
('981b00dc-7531-4254-9ae6-04977946085e', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":4,\"order_no\":\"ORD2026041307110771\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":1,\"price\":\"125.00\"},{\"name\":\"Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men\",\"quantity\":1,\"price\":\"763.00\"}],\"message\":\"You have a new order: #ORD2026041307110771 from Sagar Mandal\"}', NULL, '2026-04-13 01:41:07', '2026-04-13 01:41:07'),
('a0cde9ee-03a4-4e40-a841-cdc52f443167', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":5,\"order_no\":\"ORD2026041812303045\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men\",\"quantity\":2,\"price\":\"763.00\"},{\"name\":\"Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men\",\"quantity\":1,\"price\":\"0.00\"}],\"message\":\"You have a new order: #ORD2026041812303045 from Sagar Mandal\"}', NULL, '2026-04-18 07:00:31', '2026-04-18 07:00:31'),
('a68da84f-978b-425c-a312-9ed8bf9a8b90', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":4,\"order_no\":\"ORD2026041307442856\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men\",\"quantity\":1,\"price\":\"763.00\"}],\"message\":\"You have a new order: #ORD2026041307442856 from Sagar Mandal\"}', NULL, '2026-04-13 02:14:29', '2026-04-13 02:14:29'),
('a76cb471-ef51-48b7-a680-04a94715fdfc', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 2, '{\"order_id\":1,\"order_no\":\"ORD2026041306351010\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"iPhone 17\",\"quantity\":1,\"price\":\"191899.00\"}],\"message\":\"You have a new order: #ORD2026041306351010 from Sagar Mandal\"}', NULL, '2026-04-13 01:05:13', '2026-04-13 01:05:13'),
('b03b34c4-d45d-4375-bb95-d0cebb10552b', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":6,\"order_no\":\"ORD2026041307503030\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":1,\"price\":\"125.00\"}],\"message\":\"You have a new order: #ORD2026041307503030 from Sagar Mandal\"}', NULL, '2026-04-13 02:20:31', '2026-04-13 02:20:31'),
('bda0c847-0866-47ad-a976-b1abdfed685f', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":1,\"order_no\":\"ORD2026041306351010\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Demo Grocery Product\",\"quantity\":10,\"price\":\"100.00\"},{\"name\":\"Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men\",\"quantity\":1,\"price\":\"753.00\"},{\"name\":\"Demo Grocery Product\",\"quantity\":1,\"price\":\"0.00\"}],\"message\":\"You have a new order: #ORD2026041306351010 from Sagar Mandal\"}', NULL, '2026-04-13 01:05:13', '2026-04-13 01:05:13'),
('bff3a19f-c53f-4488-9ba0-c7c36046a247', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":15,\"order_no\":\"ORD2026043005045051\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":1,\"price\":\"125.00\"}],\"message\":\"You have a new order: #ORD2026043005045051 from Sagar Mandal\"}', NULL, '2026-04-29 23:34:53', '2026-04-29 23:34:53'),
('d4f8f768-ad86-4dff-b932-81f0d541dc10', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 14, '{\"order_id\":1,\"order_no\":\"ORD2026041805325392\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Chicken 65\",\"quantity\":1,\"price\":\"219.00\"},{\"name\":\"Extra Cheese\",\"quantity\":1,\"price\":\"25.00\"}],\"message\":\"You have a new order: #ORD2026041805325392 from Sagar Mandal\"}', NULL, '2026-04-18 00:02:57', '2026-04-18 00:02:57'),
('ea26f3bc-ef75-4880-9816-04f345362389', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":4,\"order_no\":\"ORD2026041812032713\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men\",\"quantity\":2,\"price\":\"763.00\"},{\"name\":\"Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men\",\"quantity\":1,\"price\":\"0.00\"}],\"message\":\"You have a new order: #ORD2026041812032713 from Sagar Mandal\"}', NULL, '2026-04-18 06:33:28', '2026-04-18 06:33:28'),
('f57ea6de-f225-4276-86ac-e8d006165397', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 14, '{\"order_id\":14,\"order_no\":\"ORD2026041713124056\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Chicken 65\",\"quantity\":1,\"price\":\"219.00\"},{\"name\":\"Extra Cheese\",\"quantity\":1,\"price\":\"25.00\"}],\"message\":\"You have a new order: #ORD2026041713124056 from Sagar Mandal\"}', NULL, '2026-04-17 07:42:42', '2026-04-17 07:42:42'),
('f641a931-5a2d-48dc-9bd7-ac41ef628490', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 2, '{\"order_id\":1,\"order_no\":\"ORD2026041307315157\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"iPhone 17\",\"quantity\":1,\"price\":\"191899.00\"}],\"message\":\"You have a new order: #ORD2026041307315157 from Sagar Mandal\"}', NULL, '2026-04-13 02:01:51', '2026-04-13 02:01:51'),
('fb981fd6-1d9c-4cd1-9006-df4ed41b5745', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":13,\"order_no\":\"ORD2026041712230266\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":8,\"price\":\"125.00\"},{\"name\":\"Demo Grocery Product\",\"quantity\":1,\"price\":\"0.00\"}],\"message\":\"You have a new order: #ORD2026041712230266 from Sagar Mandal\"}', NULL, '2026-04-17 06:53:07', '2026-04-17 06:53:07'),
('fca73b97-4974-4454-83c4-0350d26c5171', 'App\\Notifications\\Vendor\\NewOrderNotification', 'App\\Models\\Vendor', 1, '{\"order_id\":21,\"order_no\":\"ORD2026041008070038\",\"customer_name\":\"Sagar Mandal\",\"items\":[{\"name\":\"Grocery Product 2\",\"quantity\":1,\"price\":\"100.00\"}],\"message\":\"You have a new order: #ORD2026041008070038 from Sagar Mandal\"}', NULL, '2026-04-10 02:37:00', '2026-04-10 02:37:00');

-- --------------------------------------------------------

--
-- Table structure for table `notification_logs`
--

CREATE TABLE `notification_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `target` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `extra_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`extra_data`)),
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_logs`
--

INSERT INTO `notification_logs` (`id`, `target`, `type`, `title`, `message`, `extra_data`, `is_read`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 'vendor_1', 'new_order', 'New Order Received!', 'You have a new order #ORD2026042710431071', '{\"order_id\":14,\"order_no\":\"ORD2026042710431071\"}', 0, NULL, '2026-04-27 05:13:13', '2026-04-27 05:13:13'),
(2, 'admin', 'new_order', 'New Platform Order', 'A new order #ORD2026042710431071 has been placed.', '{\"order_id\":14,\"order_no\":\"ORD2026042710431071\"}', 1, '2026-04-27 05:13:31', '2026-04-27 05:13:14', '2026-04-27 05:13:31'),
(3, 'vendor_1', 'new_order', 'New Order Received!', 'You have a new order #ORD2026043005045051', '{\"order_id\":15,\"order_no\":\"ORD2026043005045051\"}', 0, NULL, '2026-04-29 23:34:53', '2026-04-29 23:34:53'),
(4, 'admin', 'new_order', 'New Platform Order', 'A new order #ORD2026043005045051 has been placed.', '{\"order_id\":15,\"order_no\":\"ORD2026043005045051\"}', 0, NULL, '2026-04-29 23:34:54', '2026-04-29 23:34:54'),
(5, 'admin', 'vendor_registration', 'New Vendor Registration', 'New vendor \'Trishakti\' has registered and is pending approval.', '{\"vendor_id\":15,\"shop_name\":\"Trishakti\"}', 0, NULL, '2026-04-30 01:48:04', '2026-04-30 01:48:04');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_no` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'ecommerce',
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `address_id` bigint(20) UNSIGNED NOT NULL,
  `driver_id` bigint(20) UNSIGNED DEFAULT NULL,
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

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_no`, `type`, `customer_id`, `address_id`, `driver_id`, `sub_total`, `delivery_charge`, `discount_amount`, `total_amount`, `offer_id`, `payment_method`, `order_status`, `created_at`, `updated_at`) VALUES
(1, 'ORD2026041805325392', 'food', 8, 8, 3, 244.00, 20.00, 0.00, 264.00, NULL, 'cod', 'delivered', '2026-04-18 00:02:53', '2026-04-18 02:11:03'),
(2, 'ORD2026041806004898', 'ecommerce', 8, 8, NULL, 125.00, 120.00, 0.00, 245.00, NULL, 'cod', 'placed', '2026-04-18 00:30:48', '2026-04-18 00:30:48'),
(3, 'ORD2026041808093399', 'food', 8, 8, 3, 438.00, 20.00, 0.00, 458.00, NULL, 'cod', 'delivered', '2026-04-18 02:39:33', '2026-04-18 05:08:13'),
(4, 'ORD2026041812032713', 'ecommerce', 8, 8, 3, 1526.00, 110.00, 0.00, 1636.00, NULL, 'cod', 'delivered', '2026-04-18 06:33:27', '2026-04-18 06:35:03'),
(5, 'ORD2026041812303045', 'ecommerce', 8, 8, 3, 1526.00, 110.00, 0.00, 1636.00, NULL, 'cod', 'delivered', '2026-04-18 07:00:30', '2026-04-18 07:02:17'),
(6, 'ORD2026042405552156', 'ecommerce', 8, 8, 3, 125.00, 120.00, 0.00, 245.00, NULL, 'cod', 'confirmed', '2026-04-24 00:25:21', '2026-04-24 00:26:56'),
(7, 'ORD2026042406475741', 'ecommerce', 8, 8, NULL, 100.00, 125.00, 0.00, 225.00, NULL, 'cod', 'placed', '2026-04-24 01:17:57', '2026-04-24 01:17:57'),
(8, 'ORD2026042406564952', 'ecommerce', 8, 8, NULL, 100.00, 120.00, 0.00, 220.00, NULL, 'razorpay', 'pending_payment', '2026-04-24 01:26:49', '2026-04-24 01:26:49'),
(9, 'ORD2026042406572298', 'ecommerce', 8, 8, NULL, 100.00, 120.00, 0.00, 220.00, NULL, 'cod', 'placed', '2026-04-24 01:27:22', '2026-04-24 01:27:22'),
(10, 'ORD2026042407053885', 'ecommerce', 8, 8, NULL, 125.00, 125.00, 0.00, 250.00, NULL, 'cod', 'placed', '2026-04-24 01:35:38', '2026-04-24 01:35:38'),
(11, 'ORD2026042407054110', 'ecommerce', 8, 8, NULL, 100.00, 125.00, 0.00, 225.00, NULL, 'cod', 'placed', '2026-04-24 01:35:41', '2026-04-24 01:35:41'),
(12, 'ORD2026042407160628', 'ecommerce', 8, 8, 3, 125.00, 125.00, 0.00, 250.00, NULL, 'cod', 'cancelled', '2026-04-24 01:46:06', '2026-04-24 01:48:27'),
(13, 'ORD2026042410342886', 'ecommerce', 8, 8, 3, 125.00, 125.00, 0.00, 250.00, NULL, 'cod', 'placed', '2026-04-24 05:04:28', '2026-04-24 05:09:16'),
(14, 'ORD2026042710431071', 'ecommerce', 8, 8, 3, 125.00, 120.00, 0.00, 245.00, NULL, 'cod', 'shipped', '2026-04-27 05:13:10', '2026-04-27 07:03:24'),
(15, 'ORD2026043005045051', 'ecommerce', 8, 8, NULL, 125.00, 120.00, 0.00, 245.00, NULL, 'cod', 'placed', '2026-04-29 23:34:50', '2026-04-29 23:34:50');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'ecommerce',
  `grocery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `variant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `food_addon_id` bigint(20) UNSIGNED DEFAULT NULL,
  `food_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `profit_amount` varchar(255) DEFAULT NULL,
  `distance_km` varchar(100) DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `is_free_item` tinyint(1) NOT NULL DEFAULT 0,
  `vendor_order_status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `type`, `grocery_id`, `variant_id`, `food_addon_id`, `food_item_id`, `vendor_id`, `quantity`, `price`, `profit_amount`, `distance_km`, `total_price`, `is_free_item`, `vendor_order_status`, `created_at`, `updated_at`) VALUES
(1, 1, 'food', NULL, 8, NULL, 5, 14, 1, 219.00, '20', '100.98', 219.00, 0, 'delivered', '2026-04-18 00:02:54', '2026-04-18 02:11:03'),
(2, 1, 'food', NULL, NULL, 5, NULL, 14, 1, 25.00, '0', '100.98', 25.00, 0, 'delivered', '2026-04-18 00:02:55', '2026-04-18 02:11:03'),
(3, 2, 'ecommerce', 2, 3, NULL, NULL, 1, 1, 125.00, '25', '20.72', 125.00, 0, 'pending', '2026-04-18 00:30:49', '2026-04-18 00:30:49'),
(4, 3, 'food', NULL, 8, NULL, 5, 14, 2, 219.00, '40', '100.98', 438.00, 0, 'delivered', '2026-04-18 02:39:34', '2026-04-18 05:08:13'),
(5, 4, 'ecommerce', 3, 5, NULL, NULL, 1, 2, 763.00, '20', '20.72', 1526.00, 0, 'delivered', '2026-04-18 06:33:28', '2026-04-18 06:35:03'),
(6, 4, 'ecommerce', 3, 5, NULL, NULL, 1, 1, 0.00, '0', NULL, 0.00, 1, 'delivered', '2026-04-18 06:33:28', '2026-04-18 06:35:03'),
(7, 5, 'ecommerce', 3, 5, NULL, NULL, 1, 2, 763.00, '20', '20.72', 1526.00, 0, 'delivered', '2026-04-18 07:00:31', '2026-04-18 07:02:17'),
(8, 5, 'ecommerce', 3, 5, NULL, NULL, 1, 1, 0.00, '-743', NULL, 0.00, 1, 'delivered', '2026-04-18 07:00:31', '2026-04-18 07:02:17'),
(9, 6, 'ecommerce', 2, 3, NULL, NULL, 1, 1, 125.00, '25', '20.72', 125.00, 0, 'cancelled', '2026-04-24 00:25:22', '2026-04-24 00:59:10'),
(10, 7, 'ecommerce', 1, 1, NULL, NULL, 1, 1, 100.00, '25', '20.72', 100.00, 0, 'pending', '2026-04-24 01:17:58', '2026-04-24 01:17:58'),
(11, 8, 'ecommerce', 2, 3, NULL, NULL, 1, 1, 100.00, '25', '20.72', 100.00, 0, 'pending', '2026-04-24 01:26:50', '2026-04-24 01:26:50'),
(12, 9, 'ecommerce', 2, 3, NULL, NULL, 1, 1, 100.00, '25', '20.72', 100.00, 0, 'pending', '2026-04-24 01:27:23', '2026-04-24 01:27:23'),
(13, 10, 'ecommerce', 1, 1, NULL, NULL, 1, 1, 125.00, '25', '20.72', 125.00, 0, 'pending', '2026-04-24 01:35:39', '2026-04-24 01:35:39'),
(14, 11, 'ecommerce', 1, 1, NULL, NULL, 1, 1, 100.00, '25', '20.72', 100.00, 0, 'pending', '2026-04-24 01:35:42', '2026-04-24 01:35:42'),
(15, 12, 'ecommerce', 1, 1, NULL, NULL, 1, 1, 125.00, '25', '20.72', 125.00, 0, 'cancelled', '2026-04-24 01:46:07', '2026-04-24 01:48:27'),
(16, 13, 'ecommerce', 1, 1, NULL, NULL, 1, 1, 125.00, '25', '20.72', 125.00, 0, 'assigned', '2026-04-24 05:04:29', '2026-04-24 05:09:16'),
(17, 14, 'ecommerce', 2, 3, NULL, NULL, 1, 1, 125.00, '25', '20.72', 125.00, 0, 'picked', '2026-04-27 05:13:11', '2026-04-27 07:03:24'),
(18, 15, 'ecommerce', 2, 3, NULL, NULL, 1, 1, 125.00, '25', '20.72', 125.00, 0, 'pending', '2026-04-29 23:34:51', '2026-04-29 23:34:51');

-- --------------------------------------------------------

--
-- Table structure for table `order_item_deliveries`
--

CREATE TABLE `order_item_deliveries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `order_item_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `driver_id` bigint(20) UNSIGNED DEFAULT NULL,
  `distance_km` decimal(8,2) DEFAULT NULL,
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','assigned','picked','out_for_delivery','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `cancelled_by` enum('driver','vendor','admin','customer') DEFAULT NULL,
  `cancel_reason` text DEFAULT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `assigned_at` timestamp NULL DEFAULT NULL,
  `picked_at` timestamp NULL DEFAULT NULL,
  `out_for_delivery_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `payment_status` enum('pending','paid') NOT NULL DEFAULT 'pending',
  `payment_reference` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `cancel_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`cancel_images`)),
  `cancel_video` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_item_deliveries`
--

INSERT INTO `order_item_deliveries` (`id`, `order_id`, `order_item_id`, `vendor_id`, `driver_id`, `distance_km`, `delivery_fee`, `status`, `cancelled_by`, `cancel_reason`, `product_image`, `assigned_at`, `picked_at`, `out_for_delivery_at`, `delivered_at`, `cancelled_at`, `payment_status`, `payment_reference`, `created_at`, `updated_at`, `cancel_images`, `cancel_video`) VALUES
(1, 6, 9, 1, 3, 20.72, 103.60, 'cancelled', 'driver', 'user is not there', NULL, '2026-04-24 00:37:11', '2026-04-24 00:37:37', '2026-04-24 00:37:48', NULL, '2026-04-24 00:59:10', 'pending', NULL, '2026-04-24 00:37:11', '2026-04-24 00:59:10', NULL, NULL),
(2, 12, 15, 1, 3, 20.72, 103.60, 'cancelled', 'driver', 'product have issue so open box will cancel', NULL, '2026-04-24 01:46:55', '2026-04-24 01:47:07', '2026-04-24 01:47:16', NULL, '2026-04-24 01:48:27', 'pending', NULL, '2026-04-24 01:46:55', '2026-04-24 01:48:27', '[\"deliveries\\/cancel_images\\/CnJ1hhcFk5eiLs9Q8MfWaHBPvDp0AyhF1ChGuGf5.png\",\"deliveries\\/cancel_images\\/dRcMttWKE9za2rr87aRaq92ImsjX44M0gB1Pvped.png\",\"deliveries\\/cancel_images\\/jfzxPCyqXl7llg2wTvSAIknnB2Y1wC5cmxtb2pFW.png\",\"deliveries\\/cancel_images\\/ktbMY4Q1Q4ttD95PLbgmIWd4aoETKISnEYcQS57T.png\",\"deliveries\\/cancel_images\\/97bSftFRTBPHIPIWrWYFUSVWqpFetuk0ScI6wtvo.jpg\"]', 'deliveries/cancel_videos/1777015107_69eb19436e752.mp4'),
(3, 13, 16, 1, 3, 20.72, 103.60, 'assigned', NULL, NULL, NULL, '2026-04-24 05:09:16', NULL, NULL, NULL, NULL, 'pending', NULL, '2026-04-24 05:09:16', '2026-04-24 05:09:16', NULL, NULL),
(4, 14, 17, 1, 3, 20.72, 103.60, 'picked', NULL, NULL, NULL, '2026-04-27 07:02:58', '2026-04-27 07:03:24', NULL, NULL, NULL, 'pending', NULL, '2026-04-27 07:02:58', '2026-04-27 07:03:24', NULL, NULL);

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

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `payment_method`, `payment_status`, `razorpay_order_id`, `razorpay_payment_id`, `razorpay_signature`, `transaction_id`, `payment_gateway`, `amount`, `payment_response`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 5, 'razorpay', 'success', 'order_SWWNNsoqR6DWQE', 'pay_SWXEwYEpiTT36q', '804d5dde6a0ab10c73411bcab390a23ac8f7b632d487d233261b461bd75e3820', NULL, 'razorpay', 4600.00, '{\"order_id\":5,\"razorpay_payment_id\":\"pay_SWXEwYEpiTT36q\",\"razorpay_order_id\":\"order_SWXERUqKPYyspz\",\"razorpay_signature\":\"804d5dde6a0ab10c73411bcab390a23ac8f7b632d487d233261b461bd75e3820\"}', NULL, '2026-03-27 23:25:25', '2026-03-28 00:26:36'),
(2, 6, 'razorpay', 'pending', 'order_SWWsdXy4UzMY3C', NULL, NULL, NULL, 'razorpay', 1000.00, NULL, NULL, '2026-03-27 23:55:00', '2026-03-27 23:55:00'),
(3, 12, 'razorpay', 'pending', 'order_SWX0g8BLwBcH47', NULL, NULL, NULL, 'razorpay', 1.00, NULL, NULL, '2026-03-28 00:02:37', '2026-03-28 00:02:37'),
(4, 13, 'razorpay', 'pending', 'order_SWX8Rr1WTD4DSS', NULL, NULL, NULL, 'razorpay', 1.00, NULL, NULL, '2026-03-28 00:09:58', '2026-03-28 00:09:58'),
(5, 14, 'razorpay', 'pending', 'order_SWX8foVOwA73Dw', NULL, NULL, NULL, 'razorpay', 1.00, NULL, NULL, '2026-03-28 00:10:11', '2026-03-28 00:10:11'),
(6, 15, 'razorpay', 'pending', 'order_SWXERUqKPYyspz', NULL, NULL, NULL, 'razorpay', 1.00, NULL, NULL, '2026-03-28 00:15:39', '2026-03-28 00:15:39'),
(7, 16, 'razorpay', 'success', 'order_SWXQmv9d0kVpYr', 'pay_SWXR8NSb4WgXFU', 'f038c8510fa3bbf21a7088764f6666205f10dbe933bb26ac54afe892a9b4a8af', NULL, 'razorpay', 1.00, '{\"order_id\":16,\"razorpay_payment_id\":\"pay_SWXR8NSb4WgXFU\",\"razorpay_order_id\":\"order_SWXQmv9d0kVpYr\",\"razorpay_signature\":\"f038c8510fa3bbf21a7088764f6666205f10dbe933bb26ac54afe892a9b4a8af\"}', NULL, '2026-03-28 00:27:20', '2026-03-28 00:27:56'),
(8, 17, 'cod', 'cancelled', NULL, NULL, NULL, NULL, NULL, 1.00, NULL, NULL, '2026-03-28 00:31:58', '2026-03-28 01:04:23'),
(9, 18, 'cod', 'cancelled', NULL, NULL, NULL, NULL, NULL, 1.00, NULL, NULL, '2026-03-28 01:06:21', '2026-03-28 01:09:58'),
(10, 19, 'razorpay', 'pending', 'order_SbiYQ1y919eqkK', NULL, NULL, NULL, 'razorpay', 220.00, NULL, NULL, '2026-04-10 02:35:13', '2026-04-10 02:35:13'),
(11, 20, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 220.00, NULL, NULL, '2026-04-10 02:35:27', '2026-04-10 02:35:27'),
(12, 21, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 220.00, NULL, NULL, '2026-04-10 02:37:00', '2026-04-10 02:37:00'),
(13, 1, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 1.00, NULL, NULL, '2026-04-13 01:05:10', '2026-04-13 01:05:10'),
(14, 2, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 888.00, NULL, NULL, '2026-04-13 01:14:52', '2026-04-13 01:14:52'),
(15, 3, 'razorpay', 'pending', 'order_SctDwpKCUhmr5b', NULL, NULL, NULL, 'razorpay', 1008.00, NULL, NULL, '2026-04-13 01:40:29', '2026-04-13 01:40:29'),
(16, 4, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 1008.00, NULL, NULL, '2026-04-13 01:41:07', '2026-04-13 01:41:07'),
(17, 1, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 192144.00, NULL, NULL, '2026-04-13 02:01:51', '2026-04-13 02:01:51'),
(18, 4, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 873.00, NULL, NULL, '2026-04-13 02:14:29', '2026-04-13 02:14:29'),
(19, 5, 'razorpay', 'pending', 'order_Scttgb5cTzAIj6', NULL, NULL, NULL, 'razorpay', 240.00, NULL, NULL, '2026-04-13 02:19:59', '2026-04-13 02:19:59'),
(20, 6, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 245.00, NULL, NULL, '2026-04-13 02:20:31', '2026-04-13 02:20:31'),
(21, 7, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 245.00, NULL, NULL, '2026-04-13 02:26:53', '2026-04-13 02:26:53'),
(22, 8, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 245.00, NULL, NULL, '2026-04-13 06:59:48', '2026-04-13 06:59:48'),
(23, 9, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 250.00, NULL, NULL, '2026-04-13 23:28:57', '2026-04-13 23:28:57'),
(24, 10, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 245.00, NULL, NULL, '2026-04-14 00:16:17', '2026-04-14 00:16:17'),
(25, 11, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 873.00, NULL, NULL, '2026-04-14 00:20:03', '2026-04-14 00:20:03'),
(26, 12, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 245.00, NULL, NULL, '2026-04-14 01:16:57', '2026-04-14 01:16:57'),
(27, 13, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 1364.00, NULL, NULL, '2026-04-17 06:53:05', '2026-04-17 06:53:05'),
(28, 14, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 264.00, NULL, NULL, '2026-04-17 07:42:42', '2026-04-17 07:42:42'),
(29, 1, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 264.00, NULL, NULL, '2026-04-18 00:02:55', '2026-04-18 00:02:55'),
(30, 2, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 245.00, NULL, NULL, '2026-04-18 00:30:49', '2026-04-18 00:30:49'),
(31, 3, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 458.00, NULL, NULL, '2026-04-18 02:39:34', '2026-04-18 02:39:34'),
(32, 4, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 1636.00, NULL, NULL, '2026-04-18 06:33:28', '2026-04-18 06:33:28'),
(33, 5, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 1636.00, NULL, NULL, '2026-04-18 07:00:31', '2026-04-18 07:00:31'),
(34, 6, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 245.00, NULL, NULL, '2026-04-24 00:25:22', '2026-04-24 00:25:22'),
(35, 7, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 225.00, NULL, NULL, '2026-04-24 01:17:58', '2026-04-24 01:17:58'),
(36, 8, 'razorpay', 'pending', 'order_ShErt51MFJ1fJt', NULL, NULL, NULL, 'razorpay', 220.00, NULL, NULL, '2026-04-24 01:26:51', '2026-04-24 01:26:51'),
(37, 9, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 220.00, NULL, NULL, '2026-04-24 01:27:23', '2026-04-24 01:27:23'),
(38, 10, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 250.00, NULL, NULL, '2026-04-24 01:35:39', '2026-04-24 01:35:39'),
(39, 11, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 225.00, NULL, NULL, '2026-04-24 01:35:42', '2026-04-24 01:35:42'),
(40, 12, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 250.00, NULL, NULL, '2026-04-24 01:46:07', '2026-04-24 01:46:07'),
(41, 13, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 250.00, NULL, NULL, '2026-04-24 05:04:29', '2026-04-24 05:04:29'),
(42, 14, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 245.00, NULL, NULL, '2026-04-27 05:13:11', '2026-04-27 05:13:11'),
(43, 15, 'cod', 'pending', NULL, NULL, NULL, NULL, NULL, 245.00, NULL, NULL, '2026-04-29 23:34:51', '2026-04-29 23:34:51');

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
(15, 'App\\Models\\Customer', 8, 'auth_token', 'da7ec838743632c906db6d5414b3aa2559de2cd8ff3c4f69e386cc6e7737210c', '[\"*\"]', '2026-03-28 07:48:03', NULL, '2026-03-27 04:09:51', '2026-03-28 07:48:03'),
(16, 'App\\Models\\Customer', 3, 'auth_token', '741037ca67b4781d6bea8a613a6cbc865965052593a5ce1d95bcb8e1564efb6f', '[\"*\"]', '2026-03-28 00:02:36', NULL, '2026-03-27 23:21:24', '2026-03-28 00:02:36'),
(17, 'App\\Models\\Customer', 3, 'auth_token', '258f48d81968a67089d36be51d43e1e799d909aeeb030240e19c8d6af1fa6f03', '[\"*\"]', '2026-03-28 05:10:58', NULL, '2026-03-27 23:39:32', '2026-03-28 05:10:58'),
(18, 'App\\Models\\Customer', 8, 'auth_token', 'e337d520320e790f7c661b7044d69e11dba1daf94807c9c041ebdf42ceae6e64', '[\"*\"]', '2026-04-08 02:01:15', NULL, '2026-04-08 02:00:56', '2026-04-08 02:01:15'),
(19, 'App\\Models\\Customer', 8, 'auth_token', '3c759234aaad1e5a22f6f3c7e12de13d0f649cb68181bd2913e5ba90985b0ea6', '[\"*\"]', '2026-04-10 07:08:50', NULL, '2026-04-10 00:11:38', '2026-04-10 07:08:50'),
(21, 'App\\Models\\Customer', 8, 'auth_token', 'e973d413fc733a51ec2a0068e3e5c12b8d3b69bf9f26c4a476028555fbb4c8ac', '[\"*\"]', '2026-04-14 06:52:56', NULL, '2026-04-13 23:26:38', '2026-04-14 06:52:56'),
(22, 'App\\Models\\Customer', 8, 'auth_token', '91bf0ab03bc12fd420323c529c8e2835d098d354dfa6e032d1728e9b30834aff', '[\"*\"]', '2026-04-16 04:50:36', NULL, '2026-04-15 06:57:31', '2026-04-16 04:50:36'),
(23, 'App\\Models\\Customer', 8, 'auth_token', '329ce698d85347fffbc72a653137002b642303224aa2475599fd589b7c4b9bb9', '[\"*\"]', '2026-04-18 07:00:32', NULL, '2026-04-16 06:20:30', '2026-04-18 07:00:32'),
(26, 'App\\Models\\Customer', 8, 'auth_token', 'f54168f6a5ef6db6be899609f7b4d47495e5ff46e3377018d264a90a6a49af3c', '[\"*\"]', '2026-04-30 02:11:26', NULL, '2026-04-22 00:55:18', '2026-04-30 02:11:26');

-- --------------------------------------------------------

--
-- Table structure for table `pincodes`
--

CREATE TABLE `pincodes` (
  `id` int(11) NOT NULL,
  `pincode` char(6) NOT NULL,
  `area_name` varchar(100) DEFAULT NULL,
  `is_serviceable` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pincodes`
--

INSERT INTO `pincodes` (`id`, `pincode`, `area_name`, `is_serviceable`, `created_at`, `updated_at`) VALUES
(1, '751001', 'Bhubaneswar GPO', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(2, '751002', 'Old Town', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(3, '751003', 'Baramunda', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(4, '751004', 'Utkal University', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(5, '751005', 'Sainik School Area', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(6, '751006', 'Laxmisagar', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(7, '751007', 'Saheed Nagar', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(8, '751008', 'Raj Bhavan Area', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(9, '751009', 'Ashok Nagar', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(10, '751010', 'Rasulgarh', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(11, '751011', 'CRP Square', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(12, '751012', 'Nayapalli', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(13, '751013', 'Regional Research Lab', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(14, '751014', 'BJB Nagar', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(15, '751015', 'IRC Village', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(16, '751016', 'Chandrasekharpur', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(17, '751017', 'Mancheswar', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(18, '751018', 'Badagada', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(19, '751019', 'Dumduma', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(20, '751020', 'Airport Area', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(21, '751021', 'Sailashree Vihar', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(22, '751022', 'Acharya Vihar', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(23, '751023', 'Railway Project Complex', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(24, '751024', 'Patia / KIIT', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(25, '751025', 'GGP Colony', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(26, '751026', 'Info City Area', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(27, '751030', 'Khandagiri', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27'),
(28, '751028', 'Kalinganagar Kalinga Vihar LIG', 1, '2026-04-30 06:34:27', '2026-04-30 06:34:27');

-- --------------------------------------------------------

--
-- Table structure for table `product_offers`
--

CREATE TABLE `product_offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `grocery_cat_id` bigint(20) UNSIGNED DEFAULT NULL,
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

INSERT INTO `product_offers` (`id`, `title`, `grocery_cat_id`, `min_amount`, `free_grocery_id`, `free_variant_id`, `free_quantity`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Free Product', 4, 1000.00, 3, 5, 1, 1, '2026-03-27 11:52:49', '2026-04-18 06:32:11');

-- --------------------------------------------------------

--
-- Table structure for table `product_ratings`
--

CREATE TABLE `product_ratings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `grocery_id` bigint(20) UNSIGNED DEFAULT NULL,
  `food_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` enum('ecommerce','food') NOT NULL DEFAULT 'ecommerce',
  `rating` tinyint(4) NOT NULL,
  `review` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_ratings`
--

INSERT INTO `product_ratings` (`id`, `customer_id`, `grocery_id`, `food_item_id`, `type`, `rating`, `review`, `created_at`, `updated_at`) VALUES
(1, 3, 1, NULL, 'ecommerce', 5, 'Very good quality product', '2026-03-27 01:42:08', '2026-03-27 01:42:08'),
(2, 8, 1, NULL, 'ecommerce', 5, 'this is best product', '2026-04-23 23:44:55', '2026-04-23 23:44:55');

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
('dZg29Q5OEpfT0Qa1Iql3e9uwUSDT7eTHY6edqyzl', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoieml1bjREcWdyQ2RDSURGZWJaMW1JdHVNTFdaeWdDY3ZBU3poSElXSyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1777550576),
('gbS8LZaXR5YEOTuiwOcIUAwEuVXtAOKJXVg59cm9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZ1NGNDY5NW51Q1VWdjg2dmFOMUxmbGNWc0NiOGU3aGRoeFhNSXVDaSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9kcml2ZXIvZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjE2OiJkcml2ZXIuZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NTM6ImxvZ2luX2RyaXZlcl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7fQ==', 1777293206),
('hZHDnLcWbKxWU29nF7CFFzysfYTCAKjRsXhxNCmx', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNWlqNDJIb2hDNTRsd2Z1ZzlDaXlWS1pKcVM0ODRSdmEwbmEzYlRDeSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9zZWxsZXIvZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjE2OiJ2ZW5kb3IuZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MzoibG9naW5fdmVuZG9yXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1777293149),
('KMZheh7bLV1rO9NaGhZbBBFg4b0mGa0ydzxD4wFv', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTDZZelZGYU5yb1VMTFNGRWQ0aFN3TkVXMldwTlhqSldYaUR5R2NWUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9waW5jb2RlIjtzOjU6InJvdXRlIjtzOjEzOiJwaW5jb2RlLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1777530922),
('niBgkbtkSyBj3IyiGwmMbW1ArXlm8zoseOzajRSj', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTG9WdWtKR2RYUnRoNExxaENBZkVVbDlWb2Vna1JHMlJXVlYyZTlXaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbiI7czo1OiJyb3V0ZSI7czoxMToiYWRtaW4ubG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1777544120),
('tGmEZxSgBVlOIqCnYacyFsPZmEqx7H2Dfwheqagj', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUTJMcXc5b0o1OEh4cnJQQ2dDdXF2dU5YWmpWNURURzM4Mk15MHNwNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9zZWxsZXIiO3M6NToicm91dGUiO3M6MTI6InZlbmRvci5sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1777537362);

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
  `wallet_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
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
  `can_assign_driver` tinyint(1) NOT NULL DEFAULT 0,
  `state` varchar(255) DEFAULT NULL,
  `district` varchar(255) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `country` varchar(255) DEFAULT 'India',
  `available` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `latitude` varchar(100) DEFAULT NULL,
  `longitude` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`id`, `category`, `name`, `contact`, `mail`, `wallet_balance`, `shop`, `address`, `gst`, `bank`, `ifsc`, `gender`, `aadhar_image`, `pan_image`, `license_image`, `gst_doc`, `password`, `otp`, `otp_expire_at`, `status`, `can_assign_driver`, `state`, `district`, `pincode`, `country`, `available`, `remember_token`, `created_at`, `updated_at`, `deleted_at`, `latitude`, `longitude`) VALUES
(1, 'Grocery', 'Demo Vendor One', '9000000001', 'vendor1@test.com', 3015.00, 'Demo Grocery Shop', 'Bhubaneswar, Odisha', 'GST123456', 'State Bank of India', 'SBIN0001234', 'Male', 'vendors/documents/1774680301_69c778ed9e13a.jpg', 'vendors/pan/sample-pan.png', 'vendors/license/sample-license.png', 'vendors/gst/sample-gst.png', '$2y$12$mY2Tym7D2gNBAMMRhC4yx.9xMnuqxtnMBojrWawQQP95zI3vKo6.K', NULL, NULL, 1, 0, 'Odisha', 'Khordha', '751001', 'India', 1, NULL, '2026-03-26 00:04:58', '2026-04-27 07:01:40', NULL, '20.3490', '85.8077'),
(2, 'Grocery', 'Demo Vendor Two', '9000000002', 'vendor2@test.com', 0.00, 'Mobile Grocery Shop', 'Cuttack, Odisha', 'GST654321', 'Punjab National Bank', 'PUNB0005678', 'Female', 'vendors/aadhar/sample-aadhar.png', 'vendors/pan/sample-pan.png', 'vendors/license/sample-license.png', 'vendors/gst/sample-gst.png', '$2y$12$8iJkxm3gc11.AnWI4GBRee4aft2nlXpHishCDhAoMMPqUZlOI7LBG', NULL, NULL, 1, 0, 'Odisha', 'Cuttack', '753001', 'India', 0, NULL, '2026-03-26 00:04:59', '2026-03-26 01:15:01', NULL, NULL, NULL),
(3, 'Restaurant', 'Demo Restaurant One', '9000000011', 'vendor12@test.com', 0.00, 'Demo Restaurant Shop', 'Bhubaneswar, Odisha', 'GST123456', 'State Bank of India', 'SBIN0001234', 'Male', 'vendors/aadhar/sample-aadhar.png', 'vendors/pan/sample-pan.png', 'vendors/license/sample-license.png', 'vendors/gst/sample-gst.png', '$2y$12$TapEs3KFcdqzr.iqfw31reWgai96jqv3p9vcH9L.v6kgwbkkRi0ye', NULL, NULL, 1, 0, 'Odisha', 'Khordha', '751001', 'India', 1, NULL, '2026-03-26 00:04:59', '2026-03-26 01:14:28', NULL, NULL, NULL),
(4, 'Restaurant', 'Demo Restaurant Two', '9000000022', 'vendor3@test.com', 0.00, 'Mobile Restaurant Shop', 'Cuttack, Odisha', 'GST654321', 'Punjab National Bank', 'PUNB0005678', 'Female', 'vendors/aadhar/sample-aadhar.png', 'vendors/pan/sample-pan.png', 'vendors/license/sample-license.png', 'vendors/gst/sample-gst.png', '$2y$12$aNu3Ks7ulLca3yg8KINS/Ob.rrcejIxQQGQPuYsGIDnxYQh4w3WWu', NULL, NULL, 1, 0, 'Odisha', 'Cuttack', '753001', 'India', 0, NULL, '2026-03-26 00:04:59', '2026-03-26 01:14:30', NULL, NULL, NULL),
(8, 'Restaurant', 'Balram Sahoo', '9337367467', 'jyoti@gmail.com', 0.00, 'UTTAM BAZAR', 'First Floor, land bearing Plot No. 321, Niladribihar Road, Chandrasckharpur District Centre, Bhubaneswar, Khordha, 751015, Bhubaneswar, Odisha', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$SdGistiZNAPSInNuqTK9p.UhhZ3e0sp16qDHcE/OPTDnlsHdW.RW.', NULL, NULL, 1, 0, NULL, NULL, NULL, 'India', 1, NULL, '2026-04-07 02:07:51', '2026-04-07 02:07:51', NULL, NULL, NULL),
(9, 'Grocery', 'Baker Donovan', '4567893456', 'hanyr@mailinator.com', 0.00, 'Eum autem consectetu', 'Minus sequi culpa ul', '123456789098765', 'Quis enim beatae mol', 'SBIN000XXXX', 'Female', 'vendors/documents/7dS4HwstWcB1gO5ZuGBnRMJKRjCEoCUcY3wRFAu9.png', 'vendors/documents/DUs4rR4uNJrPw0w6TUmUfMcaIrUezLnGCo2ihUNe.png', 'vendors/documents/6A17sN5lltWQwskI6iV0bsxQv9EaqAg2kLmoga7H.png', 'vendors/documents/2BYQ4mEazNvU339rDwGNPxLBZPhZBFWj3nNYRLn1.png', '$2y$12$i6/2B2iLPPRf8fT54GEGFugmAPHpuM/skt0laXwobq/1Lzikmwck.', NULL, NULL, 1, 0, 'Voluptate suscipit a', 'Mollitia nihil ullam', '755005', 'India', 1, NULL, '2026-04-09 02:08:13', '2026-04-09 02:26:37', NULL, NULL, NULL),
(10, 'Grocery', 'Quon Castaneda', '8249310259', 'muqel@mailinator.com', 0.00, 'Voluptatem atque ip', 'HIG-414, K-5, Kalinga Vihar,Bhubaneswar,Odisha,751019', '123456789012345', 'Exercitationem cupid', 'SBIN000XXXX', 'Other', 'vendors/documents/1775733510_69d78b06e593d.jpg', 'vendors/documents/1775733514_69d78b0a21ded.jpg', 'vendors/documents/1775733515_69d78b0b1e9fa.jpg', 'vendors/documents/1775733516_69d78b0c9b3ed.jpg', '$2y$12$mY2Tym7D2gNBAMMRhC4yx.9xMnuqxtnMBojrWawQQP95zI3vKo6.K', NULL, NULL, 0, 0, 'Odisha', 'Bhubaneswar', '751019', 'India', 1, NULL, '2026-04-09 05:48:36', '2026-04-09 05:48:36', NULL, '20.29610000', '85.82450000'),
(13, 'Grocery', 'Isaac Suarez', '8249110256', 'hupidus@mailinator.com', 0.00, 'Similique aliqua Ei', '6th-10th Floor, ICOMC TOWER, Bhoi Nagar, =, UNIT- 9, Khordha,', '123456789012345', 'SBI', 'SBIN000XXXX', 'Other', 'vendors/documents/1775799409_69d88c7191259.jpg', 'vendors/documents/1775799410_69d88c72597a2.jpg', 'vendors/documents/1775799411_69d88c730c780.jpg', 'vendors/documents/1775799411_69d88c73b0a9e.jpg', '$2y$12$gJgpIYSf.9DsSqoRi5qWm.w4NHzrdYfk1Di./Ko6StzHYKOmbiLki', NULL, NULL, 0, 0, 'Odisha', 'Bhubaneswar', '751022', 'India', 1, NULL, '2026-04-10 00:06:51', '2026-04-10 00:06:51', NULL, '20.28906815', '85.83443852'),
(14, 'Restaurant', 'sagar', '8249310258', 'sagarmandal4000@gmail.com', 82.00, 'Trishakti', 'kakudikuda , brahmabarada ,', '123456789012345', 'SBI', 'SBIN000XXXX', 'Male', 'vendors/documents/1776247604_69df6334c75cc.jpg', 'vendors/documents/1776247605_69df6335b995d.jpg', 'vendors/documents/1776247605_69df6335e0987.jpg', 'vendors/documents/1776247606_69df633615dd6.jpg', '$2y$12$YE/6xdxYPT.uzdSe6zQNjO3f.q8jAH0wGHFksb2UTe5.j12oWsIna', NULL, NULL, 1, 0, 'Odisha', 'Jajpur', '755005', 'India', 1, NULL, '2026-04-15 04:36:46', '2026-04-18 05:09:27', NULL, '20.73498710', '86.24695600'),
(15, 'Grocery', 'sagar', '8249310256', 'sagarmandal400@gmail.com', 0.00, 'Trishakti', 'odisha,jajpur', '123456789012345', 'SBI', 'SBIN000XXXX', 'Male', 'vendors/documents/1777533478_69f302268e217.jpg', 'vendors/documents/1777533481_69f302291c184.jpg', 'vendors/documents/1777533482_69f3022a9b399.jpg', 'vendors/documents/1777533484_69f3022c3a304.jpg', '$2y$12$94h5TtuntvJVgOoN1EN19eNdYoleMqtetC2PE4KVPwqInromB9cyq', NULL, NULL, 0, 0, 'Odisha', 'Bhubaneswar', '751019', 'India', 1, NULL, '2026-04-30 01:48:04', '2026-04-30 01:48:04', NULL, '20.23868890', '85.78204160');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_wallet_transactions`
--

CREATE TABLE `vendor_wallet_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `type` enum('credit','debit') NOT NULL,
  `category` enum('earning','withdrawal','adjustment','return') NOT NULL,
  `status` enum('pending','approved','completed','rejected','paid') NOT NULL DEFAULT 'completed',
  `description` varchar(255) DEFAULT NULL,
  `reference_no` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_wallet_transactions`
--

INSERT INTO `vendor_wallet_transactions` (`id`, `vendor_id`, `amount`, `type`, `category`, `status`, `description`, `reference_no`, `created_at`, `updated_at`) VALUES
(1, 14, 199.00, 'credit', 'earning', 'completed', 'Sale Earning (Base Amt): Chicken 65 (#ID: 10)', NULL, '2026-04-18 02:11:03', '2026-04-18 02:11:03'),
(2, 14, 25.00, 'credit', 'earning', 'completed', 'Sale Earning (Base Amt): Product (#ID: 11)', NULL, '2026-04-18 02:11:03', '2026-04-18 02:11:03'),
(3, 14, 358.00, 'credit', 'earning', 'completed', 'Sale Earning (Base Amt): Chicken 65 (#ID: 1)', NULL, '2026-04-18 05:08:13', '2026-04-18 05:08:13'),
(4, 14, 500.00, 'debit', 'withdrawal', 'paid', 'Paid by Admin', '3535246235234', '2026-04-18 05:09:27', '2026-04-18 05:10:21'),
(5, 1, 1486.00, 'credit', 'earning', 'completed', 'Sale Earning (Base Amt): Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men (#ID: 2)', NULL, '2026-04-18 06:35:03', '2026-04-18 06:35:03'),
(6, 1, 1486.00, 'credit', 'earning', 'completed', 'Sale Earning (Base Amt): Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men (#ID: 4)', NULL, '2026-04-18 07:02:17', '2026-04-18 07:02:17'),
(7, 1, 743.00, 'credit', 'earning', 'completed', 'Free Gift Compensation: Buy WROGN Men Silver-Toned Analogue Watch WRG00048A - Watches for Men (#ID: 5)', NULL, '2026-04-18 07:02:17', '2026-04-18 07:02:17'),
(8, 1, 700.00, 'debit', 'withdrawal', 'pending', 'Payout request', NULL, '2026-04-27 01:08:28', '2026-04-27 01:08:28');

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
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_mail_unique` (`email`);

--
-- Indexes for table `customer_activities`
--
ALTER TABLE `customer_activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_activities_customer_id_activity_type_index` (`customer_id`,`activity_type`),
  ADD KEY `customer_activities_session_id_activity_type_index` (`session_id`,`activity_type`);

--
-- Indexes for table `delivery_fee_slabs`
--
ALTER TABLE `delivery_fee_slabs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `delivery_partner_payouts`
--
ALTER TABLE `delivery_partner_payouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `drivers_mail_unique` (`mail`),
  ADD UNIQUE KEY `drivers_contact_unique` (`contact`);

--
-- Indexes for table `driver_wallet_transactions`
--
ALTER TABLE `driver_wallet_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `driver_wallet_transactions_driver_id_foreign` (`driver_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `food_addons`
--
ALTER TABLE `food_addons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_addons_vendor_id_foreign` (`vendor_id`),
  ADD KEY `food_addons_addon_category_id_foreign` (`addon_category_id`);

--
-- Indexes for table `food_addon_categories`
--
ALTER TABLE `food_addon_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_addon_categories_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `food_addon_images`
--
ALTER TABLE `food_addon_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_addon_images_food_addon_id_foreign` (`food_addon_id`);

--
-- Indexes for table `food_images`
--
ALTER TABLE `food_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_images_food_variant_id_foreign` (`food_variant_id`);

--
-- Indexes for table `food_items`
--
ALTER TABLE `food_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_items_food_menu_id_foreign` (`food_menu_id`),
  ADD KEY `food_items_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `food_menus`
--
ALTER TABLE `food_menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `food_variants`
--
ALTER TABLE `food_variants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_variants_food_id_foreign` (`food_id`);

--
-- Indexes for table `food_variant_addons`
--
ALTER TABLE `food_variant_addons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_variant_addons_food_variant_id_foreign` (`food_variant_id`),
  ADD KEY `food_variant_addons_food_addon_id_foreign` (`food_addon_id`);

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
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `notification_logs`
--
ALTER TABLE `notification_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_no_unique` (`order_no`),
  ADD KEY `orders_customer_id_foreign` (`customer_id`),
  ADD KEY `orders_address_id_foreign` (`address_id`),
  ADD KEY `orders_driver_id_foreign` (`driver_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_food_item_id_foreign` (`food_item_id`),
  ADD KEY `order_items_food_addons_id_foreign` (`food_addon_id`);

--
-- Indexes for table `order_item_deliveries`
--
ALTER TABLE `order_item_deliveries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_item_deliveries_order_item_id_vendor_id_unique` (`order_item_id`,`vendor_id`),
  ADD KEY `order_item_deliveries_driver_id_status_index` (`driver_id`,`status`),
  ADD KEY `order_item_deliveries_vendor_id_index` (`vendor_id`),
  ADD KEY `order_item_deliveries_order_id_index` (`order_id`),
  ADD KEY `order_item_deliveries_order_item_id_index` (`order_item_id`);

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
-- Indexes for table `pincodes`
--
ALTER TABLE `pincodes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_pincode` (`pincode`),
  ADD KEY `idx_serviceable` (`is_serviceable`);

--
-- Indexes for table `product_offers`
--
ALTER TABLE `product_offers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_offers_free_grocery_id_foreign` (`free_grocery_id`),
  ADD KEY `product_offers_free_variant_id_foreign` (`free_variant_id`),
  ADD KEY `product_offers_grocery_cat_id_foreign` (`grocery_cat_id`);

--
-- Indexes for table `product_ratings`
--
ALTER TABLE `product_ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_product_rating_unique` (`customer_id`,`grocery_id`,`food_item_id`,`type`),
  ADD KEY `product_ratings_grocery_id_foreign` (`grocery_id`),
  ADD KEY `product_ratings_customer_id_index` (`customer_id`),
  ADD KEY `product_ratings_grocery_id_index` (`grocery_id`),
  ADD KEY `product_ratings_food_item_id_foreign` (`food_item_id`);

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
-- Indexes for table `vendor_wallet_transactions`
--
ALTER TABLE `vendor_wallet_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_wallet_transactions_vendor_id_foreign` (`vendor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `customer_activities`
--
ALTER TABLE `customer_activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `delivery_fee_slabs`
--
ALTER TABLE `delivery_fee_slabs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `delivery_partner_payouts`
--
ALTER TABLE `delivery_partner_payouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `driver_wallet_transactions`
--
ALTER TABLE `driver_wallet_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `food_addons`
--
ALTER TABLE `food_addons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `food_addon_categories`
--
ALTER TABLE `food_addon_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `food_addon_images`
--
ALTER TABLE `food_addon_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `food_images`
--
ALTER TABLE `food_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `food_items`
--
ALTER TABLE `food_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `food_menus`
--
ALTER TABLE `food_menus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `food_variants`
--
ALTER TABLE `food_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `food_variant_addons`
--
ALTER TABLE `food_variant_addons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `groceries`
--
ALTER TABLE `groceries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `grocery_cats`
--
ALTER TABLE `grocery_cats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `grocery_images`
--
ALTER TABLE `grocery_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `grocery_subcats`
--
ALTER TABLE `grocery_subcats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `grocery_variants`
--
ALTER TABLE `grocery_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `notification_logs`
--
ALTER TABLE `notification_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `order_item_deliveries`
--
ALTER TABLE `order_item_deliveries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `pincodes`
--
ALTER TABLE `pincodes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `product_offers`
--
ALTER TABLE `product_offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_ratings`
--
ALTER TABLE `product_ratings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `vendor_wallet_transactions`
--
ALTER TABLE `vendor_wallet_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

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
-- Constraints for table `driver_wallet_transactions`
--
ALTER TABLE `driver_wallet_transactions`
  ADD CONSTRAINT `driver_wallet_transactions_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `food_addons`
--
ALTER TABLE `food_addons`
  ADD CONSTRAINT `food_addons_addon_category_id_foreign` FOREIGN KEY (`addon_category_id`) REFERENCES `food_addon_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `food_addons_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `food_addon_categories`
--
ALTER TABLE `food_addon_categories`
  ADD CONSTRAINT `food_addon_categories_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `food_addon_images`
--
ALTER TABLE `food_addon_images`
  ADD CONSTRAINT `food_addon_images_food_addon_id_foreign` FOREIGN KEY (`food_addon_id`) REFERENCES `food_addons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `food_images`
--
ALTER TABLE `food_images`
  ADD CONSTRAINT `food_images_food_variant_id_foreign` FOREIGN KEY (`food_variant_id`) REFERENCES `food_variants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `food_items`
--
ALTER TABLE `food_items`
  ADD CONSTRAINT `food_items_food_menu_id_foreign` FOREIGN KEY (`food_menu_id`) REFERENCES `food_menus` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `food_items_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `food_variants`
--
ALTER TABLE `food_variants`
  ADD CONSTRAINT `food_variants_food_id_foreign` FOREIGN KEY (`food_id`) REFERENCES `food_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `food_variant_addons`
--
ALTER TABLE `food_variant_addons`
  ADD CONSTRAINT `food_variant_addons_food_addon_id_foreign` FOREIGN KEY (`food_addon_id`) REFERENCES `food_addons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `food_variant_addons_food_variant_id_foreign` FOREIGN KEY (`food_variant_id`) REFERENCES `food_variants` (`id`) ON DELETE CASCADE;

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
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_food_addons_id_foreign` FOREIGN KEY (`food_addon_id`) REFERENCES `food_variants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_food_item_id_foreign` FOREIGN KEY (`food_item_id`) REFERENCES `food_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_item_deliveries`
--
ALTER TABLE `order_item_deliveries`
  ADD CONSTRAINT `order_item_deliveries_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_item_deliveries_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_item_deliveries_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_item_deliveries_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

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
  ADD CONSTRAINT `product_offers_free_variant_id_foreign` FOREIGN KEY (`free_variant_id`) REFERENCES `grocery_variants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_offers_grocery_cat_id_foreign` FOREIGN KEY (`grocery_cat_id`) REFERENCES `grocery_cats` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_ratings`
--
ALTER TABLE `product_ratings`
  ADD CONSTRAINT `product_ratings_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_ratings_food_item_id_foreign` FOREIGN KEY (`food_item_id`) REFERENCES `food_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_ratings_grocery_id_foreign` FOREIGN KEY (`grocery_id`) REFERENCES `groceries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_wallet_transactions`
--
ALTER TABLE `vendor_wallet_transactions`
  ADD CONSTRAINT `vendor_wallet_transactions_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
