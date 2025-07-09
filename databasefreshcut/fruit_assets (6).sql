-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 09, 2025 at 03:33 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fruit_assets`
--

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `offer_title` varchar(255) NOT NULL,
  `sub_text` text DEFAULT NULL,
  `tag` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `offer_title`, `sub_text`, `tag`, `image`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(3, 'limited time', 'fsfsdf', 'limited time', '1751626194.jpg', '2025-07-04', '2025-07-04', 'inactive', '2025-07-04 05:19:54', '2025-07-06 23:53:49');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Veg tables', 'this is the best', NULL, 'active', '2025-07-04 01:27:38', '2025-07-04 01:27:38'),
(2, 'checking', 'dasd', 'category_images/B8pqutNB1PwAsKAJzcttIM4uFZxXbo9zbMT4hloE.jpg', 'active', '2025-07-04 02:03:12', '2025-07-04 02:03:12'),
(3, 'dd', NULL, 'category_images/U2PKC21L3lDv7kwpUEbdUYpHJzO1ECkxrpHKgPzm.jpg', 'active', '2025-07-04 02:05:45', '2025-07-04 02:05:45'),
(4, 'dd', NULL, 'category_images/glYeYk19gJwJsZGeslRgvC2lDLwy2xxP8NslmVAC.jpg', 'active', '2025-07-04 02:07:24', '2025-07-04 02:07:24'),
(5, 'vegetatrion', NULL, 'category_images/mfirBXQwuLbTzXym0qUI8trPURAShpXci79Wkm04.jpg', 'active', '2025-07-05 05:53:11', '2025-07-05 05:53:11'),
(6, 'per', NULL, 'category_images/WkunUu16cmgpBorxEZIohqqWRyb9db6Lm6W31niG.jpg', 'active', '2025-07-05 07:51:06', '2025-07-05 07:51:06');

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
(5, '2025_07_01_112627_create_vendors_table', 2),
(10, '2025_07_01_124311_create_vendors_table', 4),
(12, '2014_10_12_000000_create_users_table', 5),
(13, '2014_10_12_100000_create_password_reset_tokens_table', 5),
(14, '2019_08_19_000000_create_failed_jobs_table', 5),
(15, '2019_12_14_000001_create_personal_access_tokens_table', 5),
(16, '2025_07_02_045736_create_vendor_registration', 5),
(17, '2025_07_02_075518_create__vendor_bank_details_table', 6),
(18, '2025_07_02_094333_add_vendor_id_to_vendor_banks_table', 7),
(19, '2025_07_03_075533_create_user_accounts_table', 8),
(20, '2025_07_03_100514_add_status_to_user_accounts_table', 9),
(22, '2025_07_03_104103_create_rider_registration_table', 10),
(23, '2025_07_03_120122_create_rider_bank_details_table', 11),
(24, '2025_07_04_062406_create_categories_table', 12),
(25, '2025_07_04_062541_create_products_table', 13),
(26, '2025_07_04_064628_create_products_table', 14),
(27, '2025_07_04_070018_add_image_and_status_to_categories_table', 15),
(28, '2025_07_04_092557_create_banners_table', 16),
(29, '2025_07_04_093411_create_banners_table', 17),
(30, '2025_07_04_121855_add_role_to_users_table', 18),
(31, '2025_07_05_061116_create_roles_table', 19),
(32, '2025_07_05_063823_change_role_column_type_in_users_table', 20),
(33, '2025_07_07_080431_create_products_table', 21),
(34, '2025_07_07_105033_add_piece_to_products_table', 22),
(35, '2025_07_07_115728_add_status_to_products_table', 23),
(36, '2025_07_07_115958_add_product_code_to_products_table', 24),
(37, '2025_07_08_054816_create_orders_table', 25),
(38, '2025_07_08_054852_create_order_items_table', 26),
(39, '2025_07_08_073618_fix_orders_user_foreign_key', 27),
(40, '2025_07_08_075754_add_location_to_orders_table', 28),
(41, '2025_07_08_082301_add_location_to_rider_registration_table', 29),
(42, '2025_07_08_091552_add_lat_long_to_orders_table', 30),
(43, '2025_07_08_091911_add_rider_id_to_orders_table', 31),
(44, '2025_07_08_094553_add_lat_long_to_vendor_registration_table', 32),
(45, '2025_07_08_095935_add_availability_to_vendor_registration_table', 33),
(46, '2025_07_08_101009_add_vendor_id_to_orders_table', 34),
(47, '2025_07_08_104607_add_order_columns_to_vendor_registration_table', 35),
(48, '2025_07_09_053539_create_order_status_logs_table', 36),
(49, '2025_07_09_072856_add_order_code_to_orders_table', 37),
(50, '2025_07_09_073641_add_user_code_to_user_accounts_table', 38),
(51, '2025_07_09_150318_add_payment_status_to_orders_table', 39),
(52, '2025_07_09_170828_add_location_fields_to_user_accounts_table', 40);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_code` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `rider_id` bigint(20) UNSIGNED DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('online','cash_on_delivery') NOT NULL DEFAULT 'cash_on_delivery',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `location` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `vendor_id`, `rider_id`, `total_amount`, `payment_status`, `status`, `location`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES
(1, 'ORD-20250708-ABT7KQ  \n', 3, 1, 2, 44.00, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 00:37:15', '2025-07-08 00:37:15'),
(2, 'ORD-20250708-MN93DZ  \n', 1, NULL, NULL, 44.00, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 00:39:27', '2025-07-08 00:39:27'),
(3, 'ORD-20250708-XR5LPW  \n', 1, NULL, NULL, 44.00, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 00:45:01', '2025-07-08 00:45:01'),
(4, 'ORD-20250708-JK20VM  \n', 1, NULL, NULL, 44.00, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 01:56:55', '2025-07-08 01:56:55'),
(5, 'ORD-20250708-QWE7YU  \n', 1, NULL, NULL, 44.00, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 01:59:09', '2025-07-08 01:59:09'),
(6, 'ORD-20250708-LZ6VXN  \n', 1, NULL, NULL, 44.00, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 01:59:38', '2025-07-08 01:59:38'),
(8, 'ORD-20250708-HYP9TC  \n', 1, NULL, NULL, 44.00, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 02:02:35', '2025-07-08 02:02:35'),
(10, 'ORD-20250708-ZX2JRD  \n', 2, NULL, NULL, 44.00, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 02:03:32', '2025-07-08 02:03:32'),
(12, 'ORD-20250708-NT4KUG  \n', 3, NULL, NULL, 44.00, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 02:07:17', '2025-07-08 02:07:17'),
(13, 'ORD-20250708-YU7MQA  \n', 3, NULL, NULL, 110.00, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 02:14:19', '2025-07-08 02:14:19'),
(14, 'ORD-20250708-KL9RXP  \n', 3, NULL, NULL, 66.00, 'cash_on_delivery', 'pending', 'Mumbai, Maharashtra', NULL, NULL, '2025-07-08 02:33:18', '2025-07-08 02:33:18'),
(15, 'ORD-20250708-PQ8NEC  \n', 3, NULL, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 03:55:07', '2025-07-08 03:55:07'),
(16, 'ORD-20250708-VB3MDY  \n', 3, NULL, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:03:43', '2025-07-08 04:03:43'),
(17, 'ORD-20250708-WX0TZK  \n', 3, NULL, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:09:22', '2025-07-08 04:09:22'),
(18, 'ORD-20250708-ER2JLM  \n', 3, NULL, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:09:46', '2025-07-08 04:09:46'),
(19, 'ORD-20250708-NM8QAZ  \n', 3, NULL, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:27:41', '2025-07-08 04:27:41'),
(20, 'ORD-20250708-BT5XCE  \n', 3, NULL, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:30:35', '2025-07-08 04:30:35'),
(21, 'ORD-20250708-DJ4WPM  \n', 3, NULL, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:32:40', '2025-07-08 04:32:40'),
(22, 'ORD-20250708-HC9KTR  \n', 3, NULL, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:38:05', '2025-07-08 04:38:05'),
(23, 'ORD-20250708-SF7ULE  \n', 3, NULL, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:41:29', '2025-07-08 04:41:29'),
(24, 'ORD-20250708-LQ6WNY  \n', 3, NULL, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:42:26', '2025-07-08 04:42:26'),
(25, 'ORD-20250708-XC1VUZ  \n', 3, NULL, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:44:28', '2025-07-08 04:44:28'),
(26, 'ORD-20250708-AY3JDM  \n', 3, 1, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:46:01', '2025-07-08 04:46:01'),
(27, 'ORD-20250708-ZR8KXN  \n', 3, 1, NULL, 66.00, 'cash_on_delivery', 'accepted', 'Sector 62, Noida', 28.6139000, NULL, '2025-07-08 04:47:29', '2025-07-08 06:09:13'),
(28, 'ORD-20250708-TM5VEP  \n', 3, 1, 1, 66.00, 'cash_on_delivery', 'accepted', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-08 04:47:46', '2025-07-08 06:17:11'),
(29, 'ORD-20250708-RY2LQK  \n', 3, 1, 1, 66.00, 'cash_on_delivery', 'accepted', 'Sector 62, Noida', 28.6270000, 77.3670000, '2025-07-08 05:43:43', '2025-07-08 06:37:25'),
(30, 'ORD-20250708-QN7HWD  \n', 3, 1, 2, 66.00, 'cash_on_delivery', 'delivered', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-08 07:26:06', '2025-07-09 00:56:36'),
(31, 'ORD-20250708-KA3XJM  \n', 3, 1, 2, 66.00, 'cash_on_delivery', 'delivered', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 00:11:06', '2025-07-09 00:55:32'),
(32, 'ORD-20250708-VZ0TPQ  \n', 3, 1, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 02:00:38', '2025-07-09 02:00:38'),
(33, 'ORD-20250708-UC6LME\n', 3, 1, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 02:04:22', '2025-07-09 02:04:22'),
(34, 'ORD-20250709-C2OU1O', 3, 1, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 02:04:51', '2025-07-09 02:04:51'),
(35, 'ORD-20250709-47EDSJ', 3, 1, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 02:24:38', '2025-07-09 02:24:38'),
(36, 'ORD-20250709-VMZFKZ', 3, 1, NULL, 66.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 02:34:18', '2025-07-09 02:34:18'),
(37, 'ORD-20250709-T0LVPN', 3, 1, NULL, 44.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 02:38:04', '2025-07-09 02:38:04'),
(38, 'ORD-20250709-DZLCLN', 3, 1, NULL, 44.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 08:18:17', '2025-07-09 08:18:17'),
(39, 'ORD-20250709-JLIJAF', 3, 1, NULL, 44.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 08:22:46', '2025-07-09 08:22:46'),
(40, 'ORD-20250709-SIGWRX', 3, 1, NULL, 44.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 08:25:50', '2025-07-09 08:25:50'),
(41, 'ORD-20250709-FTFCFI', 3, 1, NULL, 44.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 08:27:06', '2025-07-09 08:27:06'),
(42, 'ORD-20250709-09EGVU', 3, 1, NULL, 44.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 09:36:41', '2025-07-09 09:36:41'),
(43, 'ORD-20250709-32ZQ0X', 3, 1, NULL, 44.00, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 09:37:09', '2025-07-09 09:37:09'),
(44, 'ORD-20250709-4JPBFV', 3, 4, NULL, 44.00, 'online', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 09:39:37', '2025-07-09 09:39:37');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 10, 2, 22.00, '2025-07-08 00:37:15', '2025-07-08 00:37:15'),
(2, 2, 10, 2, 22.00, '2025-07-08 00:39:27', '2025-07-08 00:39:27'),
(3, 3, 10, 2, 22.00, '2025-07-08 00:45:01', '2025-07-08 00:45:01'),
(4, 4, 10, 2, 22.00, '2025-07-08 01:56:55', '2025-07-08 01:56:55'),
(5, 5, 10, 2, 22.00, '2025-07-08 01:59:09', '2025-07-08 01:59:09'),
(6, 6, 10, 2, 22.00, '2025-07-08 01:59:38', '2025-07-08 01:59:38'),
(7, 8, 10, 2, 22.00, '2025-07-08 02:02:35', '2025-07-08 02:02:35'),
(8, 10, 10, 2, 22.00, '2025-07-08 02:03:32', '2025-07-08 02:03:32'),
(9, 12, 10, 2, 22.00, '2025-07-08 02:07:17', '2025-07-08 02:07:17'),
(10, 13, 10, 5, 22.00, '2025-07-08 02:14:19', '2025-07-08 02:14:19'),
(11, 14, 10, 2, 22.00, '2025-07-08 02:33:18', '2025-07-08 02:33:18'),
(12, 14, 12, 1, 22.00, '2025-07-08 02:33:18', '2025-07-08 02:33:18'),
(13, 15, 10, 2, 22.00, '2025-07-08 03:55:07', '2025-07-08 03:55:07'),
(14, 15, 12, 1, 22.00, '2025-07-08 03:55:07', '2025-07-08 03:55:07'),
(15, 16, 10, 2, 22.00, '2025-07-08 04:03:43', '2025-07-08 04:03:43'),
(16, 16, 12, 1, 22.00, '2025-07-08 04:03:43', '2025-07-08 04:03:43'),
(17, 17, 10, 2, 22.00, '2025-07-08 04:09:22', '2025-07-08 04:09:22'),
(18, 17, 12, 1, 22.00, '2025-07-08 04:09:22', '2025-07-08 04:09:22'),
(19, 18, 10, 2, 22.00, '2025-07-08 04:09:46', '2025-07-08 04:09:46'),
(20, 18, 12, 1, 22.00, '2025-07-08 04:09:46', '2025-07-08 04:09:46'),
(21, 19, 10, 2, 22.00, '2025-07-08 04:27:41', '2025-07-08 04:27:41'),
(22, 19, 12, 1, 22.00, '2025-07-08 04:27:41', '2025-07-08 04:27:41'),
(23, 20, 10, 2, 22.00, '2025-07-08 04:30:35', '2025-07-08 04:30:35'),
(24, 20, 12, 1, 22.00, '2025-07-08 04:30:35', '2025-07-08 04:30:35'),
(25, 21, 10, 2, 22.00, '2025-07-08 04:32:40', '2025-07-08 04:32:40'),
(26, 21, 12, 1, 22.00, '2025-07-08 04:32:40', '2025-07-08 04:32:40'),
(27, 22, 10, 2, 22.00, '2025-07-08 04:38:05', '2025-07-08 04:38:05'),
(28, 22, 12, 1, 22.00, '2025-07-08 04:38:05', '2025-07-08 04:38:05'),
(29, 23, 10, 2, 22.00, '2025-07-08 04:41:29', '2025-07-08 04:41:29'),
(30, 23, 12, 1, 22.00, '2025-07-08 04:41:29', '2025-07-08 04:41:29'),
(31, 24, 10, 2, 22.00, '2025-07-08 04:42:26', '2025-07-08 04:42:26'),
(32, 24, 12, 1, 22.00, '2025-07-08 04:42:26', '2025-07-08 04:42:26'),
(33, 25, 10, 2, 22.00, '2025-07-08 04:44:28', '2025-07-08 04:44:28'),
(34, 25, 12, 1, 22.00, '2025-07-08 04:44:28', '2025-07-08 04:44:28'),
(35, 26, 10, 2, 22.00, '2025-07-08 04:46:01', '2025-07-08 04:46:01'),
(36, 26, 12, 1, 22.00, '2025-07-08 04:46:01', '2025-07-08 04:46:01'),
(37, 27, 10, 2, 22.00, '2025-07-08 04:47:29', '2025-07-08 04:47:29'),
(38, 27, 12, 1, 22.00, '2025-07-08 04:47:29', '2025-07-08 04:47:29'),
(39, 28, 10, 2, 22.00, '2025-07-08 04:47:46', '2025-07-08 04:47:46'),
(40, 28, 12, 1, 22.00, '2025-07-08 04:47:46', '2025-07-08 04:47:46'),
(41, 29, 10, 2, 22.00, '2025-07-08 05:43:43', '2025-07-08 05:43:43'),
(42, 29, 12, 1, 22.00, '2025-07-08 05:43:43', '2025-07-08 05:43:43'),
(43, 30, 10, 2, 22.00, '2025-07-08 07:26:06', '2025-07-08 07:26:06'),
(44, 30, 12, 1, 22.00, '2025-07-08 07:26:06', '2025-07-08 07:26:06'),
(45, 31, 10, 2, 22.00, '2025-07-09 00:11:06', '2025-07-09 00:11:06'),
(46, 31, 12, 1, 22.00, '2025-07-09 00:11:06', '2025-07-09 00:11:06'),
(47, 32, 10, 2, 22.00, '2025-07-09 02:00:38', '2025-07-09 02:00:38'),
(48, 32, 12, 1, 22.00, '2025-07-09 02:00:38', '2025-07-09 02:00:38'),
(49, 33, 10, 2, 22.00, '2025-07-09 02:04:22', '2025-07-09 02:04:22'),
(50, 33, 12, 1, 22.00, '2025-07-09 02:04:22', '2025-07-09 02:04:22'),
(51, 34, 10, 2, 22.00, '2025-07-09 02:04:51', '2025-07-09 02:04:51'),
(52, 34, 12, 1, 22.00, '2025-07-09 02:04:51', '2025-07-09 02:04:51'),
(53, 35, 10, 2, 22.00, '2025-07-09 02:24:38', '2025-07-09 02:24:38'),
(54, 35, 12, 1, 22.00, '2025-07-09 02:24:38', '2025-07-09 02:24:38'),
(55, 36, 10, 2, 22.00, '2025-07-09 02:34:18', '2025-07-09 02:34:18'),
(56, 36, 12, 1, 22.00, '2025-07-09 02:34:18', '2025-07-09 02:34:18'),
(57, 37, 10, 2, 22.00, '2025-07-09 02:38:04', '2025-07-09 02:38:04'),
(58, 38, 10, 2, 22.00, '2025-07-09 08:18:17', '2025-07-09 08:18:17'),
(59, 39, 10, 2, 22.00, '2025-07-09 08:22:46', '2025-07-09 08:22:46'),
(60, 40, 10, 2, 22.00, '2025-07-09 08:25:50', '2025-07-09 08:25:50'),
(61, 41, 10, 2, 22.00, '2025-07-09 08:27:06', '2025-07-09 08:27:06'),
(62, 42, 10, 2, 22.00, '2025-07-09 09:36:41', '2025-07-09 09:36:41'),
(63, 43, 10, 2, 22.00, '2025-07-09 09:37:09', '2025-07-09 09:37:09'),
(64, 44, 10, 2, 22.00, '2025-07-09 09:39:37', '2025-07-09 09:39:37');

-- --------------------------------------------------------

--
-- Table structure for table `order_status_logs`
--

CREATE TABLE `order_status_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `changed_by` varchar(255) DEFAULT NULL,
  `changed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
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
(1, 'App\\Models\\VendorRegistration', 2, 'vendor-token', '03509eeabf74637b4d05e9e3c873004aa4605df322838aad5814d5f77a5278e7', '[\"*\"]', NULL, NULL, '2025-07-02 00:35:07', '2025-07-02 00:35:07'),
(2, 'App\\Models\\VendorRegistration', 4, 'vendor-token', '2fff20021930987276c54f9b7997a7f6aee397232dc3bdd7420bd2c814ac9bd2', '[\"*\"]', '2025-07-02 00:59:52', NULL, '2025-07-02 00:41:59', '2025-07-02 00:59:52'),
(3, 'App\\Models\\VendorRegistration', 4, 'vendor-token', '6226b6157fbb640a5a55d9a0a7d87a8c12618afc91c8489086216926b15555d6', '[\"*\"]', '2025-07-02 02:00:01', NULL, '2025-07-02 01:00:50', '2025-07-02 02:00:01'),
(6, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '7bf6cc6785f53d6222e45ab4fd51f9ef424d06a2136fe7f1cac0a73d1e9e8276', '[\"*\"]', '2025-07-02 03:56:54', NULL, '2025-07-02 02:43:53', '2025-07-02 03:56:54'),
(7, 'App\\Models\\VendorRegistration', 1, 'vendor-token', 'f9856881341d5c2f4973809ba6bb756b7e141728914b08d01d2b5a9fed590310', '[\"*\"]', '2025-07-02 04:15:36', NULL, '2025-07-02 03:57:09', '2025-07-02 04:15:36'),
(8, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '4946e65ba4647ae709798c4c8ad26288fd1c5e47c4edde6fd1448d8aa07badf8', '[\"*\"]', '2025-07-02 04:32:57', NULL, '2025-07-02 04:32:15', '2025-07-02 04:32:57'),
(9, 'App\\Models\\VendorRegistration', 1, 'vendor-token', 'b083c9ce798d0826d1c8263826fc1a50240f3ca76bd30e3d519f8aa0e5a384b4', '[\"*\"]', '2025-07-03 00:25:35', NULL, '2025-07-02 23:55:53', '2025-07-03 00:25:35'),
(10, 'App\\Models\\User_Accounts', 1, 'vendor-token', '379da90bf67990daae8a10ad8abc63be02c29fe0575f61baa3a3719e3346fd63', '[\"*\"]', NULL, NULL, '2025-07-03 04:03:02', '2025-07-03 04:03:02'),
(11, 'App\\Models\\RiderRegistration', 2, 'vendor-token', 'ff3f7dedc48e3e43244e77a90fa6f0780c0875323c0c01c30e150e5dd574f193', '[\"*\"]', '2025-07-03 06:57:19', NULL, '2025-07-03 06:26:27', '2025-07-03 06:57:19'),
(12, 'App\\Models\\User_Accounts', 1, 'vendor-token', '23f3fd82d4ecf8f108bbda6ece83e23a25a3c625ba0c3994829c8d7f1a1027c9', '[\"*\"]', '2025-07-04 01:27:37', NULL, '2025-07-03 23:28:22', '2025-07-04 01:27:37'),
(13, 'App\\Models\\User', 2, 'auth_token', 'a5b905ec9709b5100f1e6f42e453437ddf0b01c5f246d8f6ab2770c51ef56ef8', '[\"*\"]', NULL, NULL, '2025-07-04 23:01:39', '2025-07-04 23:01:39'),
(14, 'App\\Models\\User', 1, 'auth_token', '8348dbcec877491dc42f19a28e3ed8aa717b68b7bbbea3f941756cad237f38db', '[\"*\"]', NULL, NULL, '2025-07-04 23:04:44', '2025-07-04 23:04:44'),
(15, 'App\\Models\\User', 2, 'auth_token', 'da230dbb305ac8827dc44da788c1b1982ed84e8f89ace6713501c639db7fa7d4', '[\"*\"]', NULL, NULL, '2025-07-04 23:07:07', '2025-07-04 23:07:07'),
(16, 'App\\Models\\User', 2, 'auth_token', 'e518edc75a235f67fd68d4c98327ed6495c10e7652c28f58172d0c2ed101c5e3', '[\"*\"]', NULL, NULL, '2025-07-04 23:08:30', '2025-07-04 23:08:30'),
(17, 'App\\Models\\User', 2, 'auth_token', '30eb7c26b6c1f02067689f257b14b11477ac96cc18506e7c44c05ff89bfe7d05', '[\"*\"]', NULL, NULL, '2025-07-04 23:08:32', '2025-07-04 23:08:32'),
(18, 'App\\Models\\User', 1, 'auth_token', '5a682958fa4bdbb92c06e42526da98b2e8e4e553f0788ace61198d882d5071e9', '[\"*\"]', NULL, NULL, '2025-07-04 23:13:21', '2025-07-04 23:13:21'),
(19, 'App\\Models\\User', 1, 'auth_token', 'f846c46cbd2d426b0cd85251db580602eca7324fc590cb1a37e624e675df75ef', '[\"*\"]', NULL, NULL, '2025-07-04 23:13:25', '2025-07-04 23:13:25'),
(20, 'App\\Models\\User', 2, 'auth_token', '948f86d672782758c0d2bf2a881b9e9de80a2fb0a9ead46e3c772ae0ecf5be71', '[\"*\"]', NULL, NULL, '2025-07-04 23:14:31', '2025-07-04 23:14:31'),
(21, 'App\\Models\\User', 1, 'auth_token', '39dcb9a1511812e40b6bd1886efff9208a082ee1e6be62e5257cc793bb59b19e', '[\"*\"]', NULL, NULL, '2025-07-04 23:14:43', '2025-07-04 23:14:43'),
(22, 'App\\Models\\User', 2, 'auth_token', '078e2f2faf9ea3f253bed5856632d160d93fea08f29dc28d1bbcdc0a5b48f0f1', '[\"*\"]', NULL, NULL, '2025-07-04 23:14:49', '2025-07-04 23:14:49'),
(23, 'App\\Models\\User', 1, 'auth_token', '85a29cbb1540d6f728991e259655c8695297562809e48af899125bca706646bc', '[\"*\"]', NULL, NULL, '2025-07-04 23:15:33', '2025-07-04 23:15:33'),
(24, 'App\\Models\\User', 1, 'auth_token', '884139b524f3de1c2b5d02304e0b654d8b75051e1e2709250b092523eeae1923', '[\"*\"]', NULL, NULL, '2025-07-04 23:16:15', '2025-07-04 23:16:15'),
(25, 'App\\Models\\User', 2, 'auth_token', 'fd0b4da43e7c5c827c234ea3903eb2d89d311caa09fa3a7d32575b30d4be2888', '[\"*\"]', NULL, NULL, '2025-07-04 23:17:01', '2025-07-04 23:17:01'),
(26, 'App\\Models\\User', 2, 'auth_token', '14b64df5559e692f11a85788e08038b34c4a64243fee9002d9de1d2ab32fcdd5', '[\"*\"]', NULL, NULL, '2025-07-04 23:20:59', '2025-07-04 23:20:59'),
(27, 'App\\Models\\User', 2, 'auth_token', 'f393f84684e47ca16ba8b132050055622dda1285bf83e71419b934ec4147c411', '[\"*\"]', NULL, NULL, '2025-07-04 23:21:48', '2025-07-04 23:21:48'),
(28, 'App\\Models\\User', 2, 'auth_token', 'ea708b48e87f72d382f5e4fc214cade90d9a28d9f3490e9b029b54cd7ab44249', '[\"*\"]', NULL, NULL, '2025-07-04 23:24:05', '2025-07-04 23:24:05'),
(29, 'App\\Models\\User', 1, 'auth_token', 'beccfcde41ac1a744bf2ebd78deacaff878335bea4149946cbddb9c6e156b6e7', '[\"*\"]', NULL, NULL, '2025-07-04 23:24:28', '2025-07-04 23:24:28'),
(30, 'App\\Models\\User', 2, 'auth_token', '940dd5e5755fd5adc12c71c6d7662d64dfdc948d5f3b69bcb17b6129239703c2', '[\"*\"]', NULL, NULL, '2025-07-04 23:26:07', '2025-07-04 23:26:07'),
(31, 'App\\Models\\User', 2, 'auth_token', '9f2c4df5cfd63c7e68b891ea965e66ac26e13f744d48c9b9883b96b96ab437de', '[\"*\"]', NULL, NULL, '2025-07-04 23:27:16', '2025-07-04 23:27:16'),
(32, 'App\\Models\\User', 2, 'auth_token', '5dce4a63d52cf499d7158e5eac5639e8814b07bf560ee62467faff548b70923a', '[\"*\"]', NULL, NULL, '2025-07-04 23:28:04', '2025-07-04 23:28:04'),
(33, 'App\\Models\\User', 2, 'auth_token', '6a922743639c2f487f3b7d811600ad72e4e1fb4eb242e3f65611295a169f7afb', '[\"*\"]', NULL, NULL, '2025-07-04 23:28:15', '2025-07-04 23:28:15'),
(34, 'App\\Models\\User', 2, 'auth_token', '6bb69c7e78868f44a77a157a26ed94bf78029ace727892ebf2695027de6ad268', '[\"*\"]', NULL, NULL, '2025-07-04 23:28:22', '2025-07-04 23:28:22'),
(35, 'App\\Models\\User', 2, 'auth_token', '528f03157480666510eb70e024b8e2ef8e3afeddc1668b1b67e129217f9ba795', '[\"*\"]', NULL, NULL, '2025-07-04 23:28:50', '2025-07-04 23:28:50'),
(36, 'App\\Models\\User', 2, 'user-token', '510c4d66e00bd48639b5f00c513dfb59c168e9f4c4eab29a5eaaced0b73f737b', '[\"*\"]', NULL, NULL, '2025-07-04 23:37:39', '2025-07-04 23:37:39'),
(37, 'App\\Models\\User', 1, 'user-token', 'ef6649f88fd5f05ce934fe1f9bbffd808f3bbc1aea93cd92a07cb5beaf7eaf6e', '[\"*\"]', NULL, NULL, '2025-07-04 23:37:47', '2025-07-04 23:37:47'),
(38, 'App\\Models\\User', 1, 'user-token', '229a9b78588fe736b71165638618aba3a78d4656ef15e12dc0149013c329aebd', '[\"*\"]', NULL, NULL, '2025-07-04 23:37:50', '2025-07-04 23:37:50'),
(39, 'App\\Models\\User', 2, 'user-token', '36d0a8800fa02b83899ca7d5032d1f354558394b3f5e491006890549aee452f8', '[\"*\"]', NULL, NULL, '2025-07-04 23:44:12', '2025-07-04 23:44:12'),
(40, 'App\\Models\\User', 2, 'user-token', '2517a1fa23ea1faed201759d698a2d650033e31527c8c68099f13d29fc70584c', '[\"*\"]', NULL, NULL, '2025-07-04 23:50:52', '2025-07-04 23:50:52'),
(41, 'App\\Models\\RiderRegistration', 11, 'vendor-token', 'aa61d519eb5adc55cae6c2f83eae85dda56f6e0673bdb49f90838abd48e65c0e', '[\"*\"]', '2025-07-06 23:59:18', NULL, '2025-07-06 23:59:01', '2025-07-06 23:59:18'),
(42, 'App\\Models\\User_Accounts', 6, 'vendor-token', '25f30494067a137b11baea065c6b6e7d86bd392e4834ca33d72793bcf5a1b6f9', '[\"*\"]', NULL, NULL, '2025-07-08 00:35:50', '2025-07-08 00:35:50'),
(43, 'App\\Models\\User_Accounts', 1, 'vendor-token', 'f7a9e3ce1f123565c7fd248781baef76a01342d590e14b05c7e21758781de253', '[\"*\"]', NULL, NULL, '2025-07-08 00:39:12', '2025-07-08 00:39:12'),
(44, 'App\\Models\\User_Accounts', 1, 'vendor-token', 'be6f2333baa813b26810166248638ceb18969a6b219fef28ad6b8f53389c634b', '[\"*\"]', '2025-07-08 00:56:24', NULL, '2025-07-08 00:42:22', '2025-07-08 00:56:24'),
(45, 'App\\Models\\User_Accounts', 1, 'vendor-token', 'dff1aefa60982a3013beabfd64ae75aea700e752d31a56bc64bef198700b1561', '[\"*\"]', '2025-07-08 01:03:23', NULL, '2025-07-08 00:58:42', '2025-07-08 01:03:23'),
(46, 'App\\Models\\User_Accounts', 1, 'vendor-token', '9a4a0c4aaf6a4f21261ba712d023c31d15ba44d155926f667a64e5d97bd3a1c0', '[\"*\"]', '2025-07-08 01:03:56', NULL, '2025-07-08 01:03:35', '2025-07-08 01:03:56'),
(47, 'App\\Models\\User_Accounts', 1, 'vendor-token', '3a0f93a26cc797256d5efb1a819366b0806b472c0f6241ddcfb8aea0f81bba74', '[\"*\"]', '2025-07-08 01:30:37', NULL, '2025-07-08 01:06:09', '2025-07-08 01:30:37'),
(48, 'App\\Models\\User_Accounts', 1, 'vendor-token', '83868bc7922a14c1e571fdd267e3db90eccdf72e8879cdad2364514918dc0f29', '[\"*\"]', '2025-07-08 01:59:38', NULL, '2025-07-08 01:22:51', '2025-07-08 01:59:38'),
(49, 'App\\Models\\User_Accounts', 1, 'vendor-token', '8c74c3e38e56f06894386e274fa64dbd614458c645d125e8323672ef64bf003c', '[\"*\"]', NULL, NULL, '2025-07-08 01:56:51', '2025-07-08 01:56:51'),
(50, 'App\\Models\\User_Accounts', 3, 'vendor-token', 'f76d760da4ac183cbb8e66b9458dcd68c53657c53fbc14c5454a9c04b39d5751', '[\"*\"]', '2025-07-08 02:01:51', NULL, '2025-07-08 02:01:00', '2025-07-08 02:01:51'),
(51, 'App\\Models\\User_Accounts', 1, 'vendor-token', 'eefad12ed25bde479fc5f01c988df6f754ae1251e25fbd87c3e3cc6898f5ad19', '[\"*\"]', '2025-07-08 02:02:35', NULL, '2025-07-08 02:02:26', '2025-07-08 02:02:35'),
(52, 'App\\Models\\User_Accounts', 3, 'vendor-token', '37464153e592a770ce0ed60d0019bce3a7d2b31023ffe130750420c1f9fedfd7', '[\"*\"]', '2025-07-08 02:03:03', NULL, '2025-07-08 02:02:52', '2025-07-08 02:03:03'),
(53, 'App\\Models\\User_Accounts', 2, 'vendor-token', 'a8839d4dfa7f4501b0c4a2ae69e0e2e66bdb2956489ac358ac89ecf2e4423ebd', '[\"*\"]', '2025-07-08 02:03:32', NULL, '2025-07-08 02:03:23', '2025-07-08 02:03:32'),
(54, 'App\\Models\\User_Accounts', 3, 'vendor-token', 'aebda50b0010b0f872e3ed344a84cdecfa24180de31b121fb6faad2a67048e73', '[\"*\"]', '2025-07-09 09:39:37', NULL, '2025-07-08 02:04:17', '2025-07-09 09:39:37'),
(55, 'App\\Models\\RiderRegistration', 1, 'vendor-token', '27b6c2f6962f9facb56d33a679a345f0b0738de9583732a4c8a707d190cc8cd5', '[\"*\"]', '2025-07-08 06:31:59', NULL, '2025-07-08 04:01:40', '2025-07-08 06:31:59'),
(56, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '3ba7a125b00a040003383ed69172481a9183ea482d92bb6dc5953d4bd4f52653', '[\"*\"]', '2025-07-09 00:12:01', NULL, '2025-07-08 04:19:22', '2025-07-09 00:12:01'),
(57, 'App\\Models\\RiderRegistration', 2, 'vendor-token', 'a73c3b188bb67ec1d2e79547d33582a0826577c044eba5c8b411c00f3af99c1f', '[\"*\"]', '2025-07-09 00:58:40', NULL, '2025-07-08 23:29:37', '2025-07-09 00:58:40');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_variant` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `unit` enum('piece','kg','g','ltr','ml') NOT NULL,
  `piece` varchar(255) DEFAULT NULL,
  `mrp` decimal(10,2) NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `save_offer` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `product_code` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `category_name`, `product_image`, `product_name`, `product_variant`, `quantity`, `unit`, `piece`, `mrp`, `selling_price`, `save_offer`, `status`, `product_code`, `created_at`, `updated_at`) VALUES
(10, 2, 'checking', '1751891095.png', 'ED', NULL, 222, 'kg', '22', 22.00, 22.00, '22', 'active', 'PD321', '2025-07-07 06:54:55', '2025-07-07 06:54:55'),
(11, 2, 'checking', '1751891120.png', 'ED', NULL, 222, 'kg', '22', 22.00, 22.00, '22', 'active', 'PD885', '2025-07-07 06:55:20', '2025-07-07 06:55:20'),
(12, 2, 'checking', '1751891189.png', 'ED', NULL, 222, 'kg', '22', 22.00, 22.00, '22', 'active', 'PD681', '2025-07-07 06:56:29', '2025-07-07 06:56:29'),
(16, 6, 'per', '1751891666.png', 'plaza', NULL, 22, 'kg', '2', 22.00, 22.00, '22', 'active', 'PD187', '2025-07-07 07:04:26', '2025-07-07 07:04:26'),
(17, 1, 'Veg tables', '1751951446.png', 'class', NULL, 200, 'kg', '33', 33.00, 33.00, '33', 'active', 'PD500', '2025-07-07 23:40:46', '2025-07-07 23:40:46');

-- --------------------------------------------------------

--
-- Table structure for table `rider_bank_details`
--

CREATE TABLE `rider_bank_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rider_id` bigint(20) UNSIGNED NOT NULL,
  `account_holder_name` varchar(255) NOT NULL,
  `bank_name` varchar(255) NOT NULL,
  `account_number` varchar(255) NOT NULL,
  `ifsc_code` varchar(255) NOT NULL,
  `branch_name` varchar(255) DEFAULT NULL,
  `upi_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rider_bank_details`
--

INSERT INTO `rider_bank_details` (`id`, `rider_id`, `account_holder_name`, `bank_name`, `account_number`, `ifsc_code`, `branch_name`, `upi_id`, `created_at`, `updated_at`) VALUES
(1, 2, 'yash sharma', 'punjav', 'sldds3dss', 'skshdw', NULL, NULL, '2025-07-03 06:57:19', '2025-07-03 06:57:19');

-- --------------------------------------------------------

--
-- Table structure for table `rider_registration`
--

CREATE TABLE `rider_registration` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `pincode` varchar(255) DEFAULT NULL,
  `pan_number` varchar(255) DEFAULT NULL,
  `driving_licence_number` varchar(255) DEFAULT NULL,
  `driving_licence_photo` varchar(255) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `orders_delivered` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `availability` enum('available','unavailable') NOT NULL DEFAULT 'unavailable',
  `latitude` decimal(10,6) DEFAULT NULL,
  `longitude` decimal(10,6) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rider_registration`
--

INSERT INTO `rider_registration` (`id`, `first_name`, `last_name`, `phone_number`, `email`, `password`, `date_of_birth`, `address`, `pincode`, `pan_number`, `driving_licence_number`, `driving_licence_photo`, `profile_photo`, `orders_delivered`, `status`, `availability`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES
(1, 'shubh', 'sharma', '1234567890', 'ys0979727@gmail.com', '$2y$12$XOxTEtqYcB8U99kytFXW2OJ98.FTC9E9UIKxs.UQ06wHcZao4yAB6', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'active', 'unavailable', 0.000000, 0.000000, '2025-07-03 05:53:58', '2025-07-08 07:29:58'),
(2, 'shubh', 'sharma', '1234567891', 'rider123@example.com', '$2y$12$p5WjDQZM9yrKsQobc02wxeHXtzH8arJem37MJKWEw9O06zKUATsKa', '1995-06-15', '123 Rider Street, Block A', '110011', 'ABCDE1234F', 'DL-042022-1234567', NULL, NULL, 2, 'active', 'available', 28.627000, 77.209000, '2025-07-03 05:54:12', '2025-07-09 00:58:40'),
(3, 'rider2', 'fully', '9873503732', NULL, '$2y$12$Iig4lqaKrEyzYrx5c6qrkuWIYKzvKYpsd.DkFpsuX37o2UIgQXa8m', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'active', 'available', NULL, NULL, '2025-07-06 23:47:27', '2025-07-06 23:47:27'),
(4, 'rider2', 'fully', '9873503731', NULL, '$2y$12$PIsGXEv6RBvXjgl7o93vl.0Art89FswQDeaQvbtDpXQziyVwPD19S', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'inactive', 'available', NULL, NULL, '2025-07-06 23:51:28', '2025-07-06 23:51:28'),
(5, 'rider2', 'fully', '9873503733', NULL, '$2y$12$OValSLh2UlwTFYufez8ePO0H7SKsfRXTvULEYSYAekAWlME1AYlIm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'inactive', 'unavailable', NULL, NULL, '2025-07-06 23:52:04', '2025-07-06 23:52:04'),
(6, 'rider2', 'fully', '987350', NULL, '$2y$12$yaPhvyGjivuc67UUDFZd8.jbWeOV48M0WarSKeEixstgi2oiujwbG', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'inactive', 'unavailable', NULL, NULL, '2025-07-06 23:54:18', '2025-07-06 23:54:18'),
(7, 'rider2', 'fully', '9870', NULL, '$2y$12$egoSgBMKNfycsnsDir1T6.dVgVESd3RkHdAzSePvmywprkwXC2s/a', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'inactive', 'unavailable', NULL, NULL, '2025-07-06 23:54:23', '2025-07-06 23:54:23'),
(8, 'rider2', 'fully', '1234567810', NULL, '$2y$12$EJ4rQCpX7A9vit6CpVwwMuGVSf6gnqpJ3MQnYVLN8O9vKxPxG0iFi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'inactive', 'unavailable', NULL, NULL, '2025-07-06 23:54:42', '2025-07-06 23:54:42'),
(9, 'rider2', 'fully', '1234567812', NULL, '$2y$12$zXRdMdHWphvjFVOcFkM8a.BE7X.6wweH4syTRcM9yX6kiDdr31AoW', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'inactive', 'unavailable', NULL, NULL, '2025-07-06 23:54:48', '2025-07-06 23:54:48'),
(10, 'rider2', 'fully', '1234567818', NULL, '$2y$12$qEBYPe.z.Zp/fhAx54cyneTEBaQu3aCuhm/Baz7STaGtOkQfXGPxa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'inactive', 'unavailable', NULL, NULL, '2025-07-06 23:55:00', '2025-07-06 23:55:00'),
(11, 'rider2', 'fully', '1234567822', NULL, '$2y$12$YHikUiLl9vUhG7F.3P.ASOCcm.QTCD6rWCQCNfGYGzpwt7.qeHete', NULL, 'Greator Noida', NULL, NULL, NULL, NULL, NULL, 0, 'inactive', 'unavailable', NULL, NULL, '2025-07-06 23:55:17', '2025-07-06 23:59:19');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `status`, `permissions`, `created_at`, `updated_at`) VALUES
(1, 'manager', 'ssdfasdfsdf', 'active', '[\"order\",\"rider\"]', '2025-07-05 05:40:25', '2025-07-05 05:40:25'),
(2, 'hr', 'hr', 'active', '[\"order\",\"users\",\"rider\",\"addProduct\",\"category\"]', '2025-07-05 05:45:10', '2025-07-05 05:45:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'yash', 'ys0979727@gmail.com', 'super admin', NULL, '$2y$12$iUeJBJxyluPIvN98jRCjEOqAxpjJHFkxxOAmbfvTXC0qUBkYdBrKy', NULL, '2025-07-02 04:51:06', '2025-07-02 04:51:06'),
(2, 'yashsharma', 'ys09797271@gmail.com', 'admin', NULL, '$2y$12$iUeJBJxyluPIvN98jRCjEOqAxpjJHFkxxOAmbfvTXC0qUBkYdBrKy', NULL, '2025-07-02 23:16:07', '2025-07-02 23:16:07'),
(11, 'hr', 'hr@gmail.com', 'hr', NULL, '$2y$12$FI5pER8GfNcN5g4cM3XQQu8yXJtMc0mdeaTfeIsWpEvLZInKYPyJi', NULL, '2025-07-05 04:26:20', '2025-07-05 04:26:20'),
(12, 'nature', 'nature@gmail.com', 'sub admin', NULL, '$2y$12$OGuzjLsENsOYBJXDPKMTyO5pG7hgRZxtoUfQLwQTJDVWY8CFjKhey', NULL, '2025-07-05 05:04:40', '2025-07-05 05:04:40'),
(13, 'manager', 'manager@gmail.com', 'manager', NULL, '$2y$12$/Jfmkhm35rf88L2t4q9ijO7G45XwhFIy.dyXFFAXQpdHAAx/9H03K', NULL, '2025-07-05 05:15:01', '2025-07-05 05:15:01');

-- --------------------------------------------------------

--
-- Table structure for table `user_accounts`
--

CREATE TABLE `user_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_code` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `referral_code` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_accounts`
--

INSERT INTO `user_accounts` (`id`, `user_code`, `first_name`, `last_name`, `phone_number`, `password`, `referral_code`, `status`, `latitude`, `longitude`, `location`, `created_at`, `updated_at`) VALUES
(1, 'USR-K9M4QX  \n', 'Yash', 'Sharma', '7017026233', '$2y$12$z02lpUdPuXxciGLm6W.bPeA3dkt2uoPkZQZwzEvwRx0sf9fmrp1yq', 'REF123', 'active', NULL, NULL, NULL, '2025-07-03 03:59:31', '2025-07-07 01:03:24'),
(2, 'USR-T2ZL8P  \n', 'user2', 'click', '12345678901', '$2y$12$dYmqiequ22C7ojEpX2tSv.Klb9gISmVAqLvJRSHhQYfv/uRcnoeKe', 'REF123', 'active', NULL, NULL, NULL, '2025-07-07 01:00:40', '2025-07-07 01:00:40'),
(3, 'USR-J7D3WC  \n', 'user2', 'click', '12345678902', '$2y$12$5k2.E4iO3kYqLLGrpNn8peIgsG8/Cd9yqlkpe68.4genM05/7HEEG', 'REF123', 'active', NULL, NULL, NULL, '2025-07-07 01:00:49', '2025-07-07 01:00:49'),
(4, 'USR-X5NQ0A  \n', 'user2', 'click', '12345678903', '$2y$12$bKWPWMp575yvVLLqV4FjpeeIDEKaVry2fYJnzt1EQ4IcdDrz2ul8S', 'REF123', 'active', NULL, NULL, NULL, '2025-07-07 01:00:54', '2025-07-07 01:00:54'),
(5, 'USR-M1V9ZE  \n', 'user2', 'click', '12345678904', '$2y$12$L42cZlrVwsBz3aWBLchqze99Aic0Ayopi87VwyABXSShd9GFcWIxe', 'REF123', 'active', NULL, NULL, NULL, '2025-07-07 01:00:59', '2025-07-07 01:00:59'),
(6, 'USR-R8TYKU  \n', 'user2', 'click', '12345678905', '$2y$12$9vc5bBvQ7b0cCJjuk109tu3MQirQpZZCfBNLBAzATvlVqAwiIPste', 'REF123', 'active', NULL, NULL, 'Noida 63', '2025-07-07 01:01:04', '2025-07-07 01:01:04');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_bank_details`
--

CREATE TABLE `vendor_bank_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `account_holder_name` varchar(255) NOT NULL,
  `account_number` varchar(255) NOT NULL,
  `ifsc_code` varchar(255) NOT NULL,
  `upi_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_bank_details`
--

INSERT INTO `vendor_bank_details` (`id`, `vendor_id`, `account_holder_name`, `account_number`, `ifsc_code`, `upi_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'yash sharma', '339483983', 'punbddkd', NULL, '2025-07-02 04:32:46', '2025-07-02 04:32:46');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_registration`
--

CREATE TABLE `vendor_registration` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `shop_name` varchar(255) DEFAULT NULL,
  `owner_name` varchar(255) DEFAULT NULL,
  `shop_address` text DEFAULT NULL,
  `pin_code` varchar(255) DEFAULT NULL,
  `fssai_license_number` varchar(255) DEFAULT NULL,
  `food_license_number` varchar(255) DEFAULT NULL,
  `pan_number` varchar(255) DEFAULT NULL,
  `shop_photo` varchar(255) DEFAULT NULL,
  `food_license_photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `verification_status` enum('verify','reject') DEFAULT 'reject',
  `status` enum('active','inactive') DEFAULT 'inactive',
  `availability` enum('available','unavailable') NOT NULL DEFAULT 'available',
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `accept_status` enum('pending','accepted','ignored') NOT NULL DEFAULT 'pending',
  `vendor_code` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_registration`
--

INSERT INTO `vendor_registration` (`id`, `first_name`, `last_name`, `phone_number`, `password`, `shop_name`, `owner_name`, `shop_address`, `pin_code`, `fssai_license_number`, `food_license_number`, `pan_number`, `shop_photo`, `food_license_photo`, `created_at`, `updated_at`, `verification_status`, `status`, `availability`, `latitude`, `longitude`, `order_id`, `accept_status`, `vendor_code`) VALUES
(1, 'Amit', 'sharm', '9876543200', '$2y$12$aBKt01ven/IuvKljqIFYOOJNY/VfTT/IvU6qdFHw2guA8LMxkW0S.', 'Fresh Mart', 'Ravi Sharma', '123 Main Street, Delhi', '110011', 'FSSAI1234567', 'FOODLIC890123', 'ABCDE1234FS', NULL, NULL, '2025-07-02 02:01:06', '2025-07-08 04:26:31', 'verify', 'active', 'available', 28.6135000, 77.3770000, NULL, 'pending', 'SHOP-9132\n'),
(4, 'yash', 'hello', '123456', '$2y$12$NhLbSc3UWhEiUCxlmX8VROPlmU7TMd9j15KoOCrhSNLwRIIDO5BqG', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-03 01:17:11', '2025-07-03 23:49:26', 'reject', 'inactive', 'available', NULL, NULL, NULL, 'pending', 'SHOP-FF82\n');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_code_unique` (`order_code`),
  ADD KEY `orders_user_id_foreign` (`user_id`),
  ADD KEY `orders_rider_id_foreign` (`rider_id`),
  ADD KEY `orders_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `order_status_logs`
--
ALTER TABLE `order_status_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_status_logs_order_id_foreign` (`order_id`);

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
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_product_code_unique` (`product_code`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `rider_bank_details`
--
ALTER TABLE `rider_bank_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rider_bank_details_rider_id_foreign` (`rider_id`);

--
-- Indexes for table `rider_registration`
--
ALTER TABLE `rider_registration`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rider_registration_phone_number_unique` (`phone_number`),
  ADD UNIQUE KEY `rider_registration_email_unique` (`email`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_accounts`
--
ALTER TABLE `user_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_accounts_phone_number_unique` (`phone_number`),
  ADD UNIQUE KEY `user_accounts_user_code_unique` (`user_code`);

--
-- Indexes for table `vendor_bank_details`
--
ALTER TABLE `vendor_bank_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_bank_details_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `vendor_registration`
--
ALTER TABLE `vendor_registration`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendor_registration_vendor_code_unique` (`vendor_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `order_status_logs`
--
ALTER TABLE `order_status_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `rider_bank_details`
--
ALTER TABLE `rider_bank_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rider_registration`
--
ALTER TABLE `rider_registration`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `user_accounts`
--
ALTER TABLE `user_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `vendor_bank_details`
--
ALTER TABLE `vendor_bank_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vendor_registration`
--
ALTER TABLE `vendor_registration`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_rider_id_foreign` FOREIGN KEY (`rider_id`) REFERENCES `rider_registration` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `user_accounts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendor_registration` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_status_logs`
--
ALTER TABLE `order_status_logs`
  ADD CONSTRAINT `order_status_logs_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `rider_bank_details`
--
ALTER TABLE `rider_bank_details`
  ADD CONSTRAINT `rider_bank_details_rider_id_foreign` FOREIGN KEY (`rider_id`) REFERENCES `rider_registration` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_bank_details`
--
ALTER TABLE `vendor_bank_details`
  ADD CONSTRAINT `vendor_bank_details_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendor_registration` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
