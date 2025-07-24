-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 24, 2025 at 03:34 PM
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
  `link` varchar(255) DEFAULT NULL,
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

INSERT INTO `banners` (`id`, `offer_title`, `link`, `sub_text`, `tag`, `image`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(3, 'limited time', 'https://bmdublog.com/freshcut/banner', 'fsfsdf', 'limited time', '1751626194.jpg', '2025-07-04', '2025-07-04', 'inactive', '2025-07-04 05:19:54', '2025-07-06 23:53:49'),
(4, 'offer mul', 'http://127.0.0.1:8000/banner', 'offer mulsss', 'tag2', '1752474444.jpg', '2025-07-14', '2025-07-14', 'active', '2025-07-14 06:27:24', '2025-07-14 06:27:24'),
(5, 'dsd', 'http://127.0.0.1:8000/banner', 'fdsf', 'sdfdsf', '1752558761.jpg', '2025-07-15', '2025-07-15', 'active', '2025-07-15 05:52:41', '2025-07-15 05:52:41');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(52, '2025_07_09_170828_add_location_fields_to_user_accounts_table', 40),
(53, '2025_07_10_104134_add_rider_code_to_rider_registration_table', 41),
(54, '2025_07_10_124003_add_otp_fields_to_user_accounts_table', 42),
(55, '2025_07_10_181619_create_user_addresses_table', 43),
(56, '2025_07_10_212314_remove_otp_expires_at_from_user_accounts', 44),
(57, '2025_07_10_212814_add_verify_status_to_user_accounts_table', 45),
(58, '2025_07_11_131030_add_otp_to_vendor_registration_table', 46),
(59, '2025_07_11_131359_add_verify_status_to_vendor_registration_table', 47),
(60, '2025_07_14_105717_add_referral_columns_to_user_accounts_table', 48),
(61, '2025_07_14_111243_remove_referrer_columns_from_user_accounts_table', 49),
(62, '2025_07_14_114028_add_link_to_banners_table', 50),
(63, '2025_07_14_133221_add_details_to_user_addresses_table', 51),
(64, '2025_07_15_133747_create_cart_items_table', 52),
(65, '2025_07_15_145923_add_price_to_cart_items_table', 53),
(66, '2025_07_15_175936_create_vendor_addresses_table', 54),
(67, '2025_07_16_114057_create_vendor_inventories_table', 55),
(68, '2025_07_16_135809_add_delivery_charge_to_orders_table', 56),
(69, '2025_07_18_112738_add_status_to_user_addresses_table', 57),
(70, '2025_07_18_125038_create_rider_wallets_table', 58),
(71, '2025_07_18_131225_create_rider_wallet_transactions_table', 59),
(72, '2025_07_18_132944_add_tracking_fields_to_rider_wallets_table', 60),
(73, '2025_07_18_155946_add_vendor_and_admin_amount_to_orders_table', 61),
(74, '2025_07_18_175803_fix_foreign_key_in_cart_items', 62),
(75, '2025_07_21_105554_add_otp_and_verify_status_to_rider_registration_table', 63),
(76, '2025_07_21_135733_create_notifications_table', 64),
(77, '2025_07_21_171120_add_status_to_notifications_table', 65),
(78, '2025_07_22_110725_create_rider_addresses_table', 66),
(79, '2025_07_22_155400_create_offers_table', 67),
(80, '2025_07_22_171248_create_offers_table', 68),
(81, '2025_07_24_125928_add_product_description_to_products_table', 69),
(82, '2025_07_24_150824_create_vendor_wallets_table', 70),
(83, '2025_07_24_150905_create_vendor_earnings_table', 71),
(84, '2025_07_24_150940_create_vendor_withdrawals_table', 72);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `person_types` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`person_types`)),
  `selected_persons` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`selected_persons`)),
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'sent',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `person_types`, `selected_persons`, `title`, `message`, `status`, `created_at`, `updated_at`) VALUES
(8, '[\"partner\",\"user\",\"rider\"]', '{\"partner\":\"all\",\"user\":\"all\",\"rider\":\"all\"}', 'afsf', 'asdf', 'seen', '2025-07-21 09:48:07', '2025-07-21 09:48:07'),
(10, '[\"partner\",\"user\"]', '{\"partner\":[\"1\"],\"user\":[\"21\"]}', 'main hu notify', 'fjljljsdfsd', 'sent', '2025-07-21 11:06:51', '2025-07-21 11:06:51'),
(13, '[\"partner\",\"user\"]', '{\"partner\":[\"1\"],\"user\":[\"21\"]}', 'main hu notify', 'fjljljsdfsd', 'sent', '2025-07-22 08:14:51', '2025-07-22 08:14:51');

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `type` enum('flat','percentage','buy_one_get_one','free_shipping') NOT NULL,
  `amount` decimal(8,2) DEFAULT NULL,
  `min_order_amount` decimal(8,2) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `title`, `code`, `type`, `amount`, `min_order_amount`, `product_name`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'dsf', 'BQCBVS', 'percentage', 22.00, NULL, NULL, '2025-07-22', '2025-07-22', 'inactive', '2025-07-22 11:43:47', '2025-07-22 11:43:47'),
(2, 'sf', 'QQPR8C', 'percentage', 33.00, NULL, NULL, '2025-07-22', '2025-07-23', 'inactive', '2025-07-22 12:10:40', '2025-07-22 12:10:40');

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
  `vendor_amount` decimal(10,2) DEFAULT NULL,
  `admin_amount` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('online','cash_on_delivery') NOT NULL DEFAULT 'cash_on_delivery',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `location` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `delivery_charge` decimal(8,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `vendor_id`, `rider_id`, `total_amount`, `vendor_amount`, `admin_amount`, `payment_status`, `status`, `location`, `latitude`, `longitude`, `created_at`, `updated_at`, `delivery_charge`) VALUES
(1, 'ORD-20250708-ABT7KQ  \n', 3, 1, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-16 00:37:15', '2025-07-08 00:37:15', 0.00),
(2, 'ORD-20250708-MN93DZ  \n', 1, 1, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'completed', NULL, NULL, NULL, '2025-07-08 00:39:27', '2025-07-08 00:39:27', 0.00),
(3, 'ORD-20250708-XR5LPW  \n', 1, NULL, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 00:45:01', '2025-07-08 00:45:01', 0.00),
(4, 'ORD-20250708-JK20VM  \n', 1, NULL, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 01:56:55', '2025-07-08 01:56:55', 0.00),
(5, 'ORD-20250708-QWE7YU  \n', 1, NULL, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 01:59:09', '2025-07-08 01:59:09', 0.00),
(6, 'ORD-20250708-LZ6VXN  \n', 1, NULL, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 01:59:38', '2025-07-08 01:59:38', 0.00),
(8, 'ORD-20250708-HYP9TC  \n', 1, NULL, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 02:02:35', '2025-07-08 02:02:35', 0.00),
(10, 'ORD-20250708-ZX2JRD  \n', 2, NULL, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 02:03:32', '2025-07-08 02:03:32', 0.00),
(12, 'ORD-20250708-NT4KUG  \n', 3, NULL, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 02:07:17', '2025-07-08 02:07:17', 0.00),
(13, 'ORD-20250708-YU7MQA  \n', 3, NULL, NULL, 110.00, NULL, NULL, 'cash_on_delivery', 'pending', NULL, NULL, NULL, '2025-07-08 02:14:19', '2025-07-08 02:14:19', 0.00),
(14, 'ORD-20250708-KL9RXP  \n', 3, NULL, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Mumbai, Maharashtra', NULL, NULL, '2025-07-08 02:33:18', '2025-07-08 02:33:18', 0.00),
(15, 'ORD-20250708-PQ8NEC  \n', 3, NULL, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 03:55:07', '2025-07-08 03:55:07', 0.00),
(16, 'ORD-20250708-VB3MDY  \n', 3, NULL, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:03:43', '2025-07-08 04:03:43', 0.00),
(17, 'ORD-20250708-WX0TZK  \n', 3, NULL, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:09:22', '2025-07-08 04:09:22', 0.00),
(18, 'ORD-20250708-ER2JLM  \n', 3, NULL, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:09:46', '2025-07-08 04:09:46', 0.00),
(19, 'ORD-20250708-NM8QAZ  \n', 3, NULL, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:27:41', '2025-07-08 04:27:41', 0.00),
(20, 'ORD-20250708-BT5XCE  \n', 3, 1, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:30:35', '2025-07-08 04:30:35', 0.00),
(21, 'ORD-20250708-DJ4WPM  \n', 3, NULL, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:32:40', '2025-07-08 04:32:40', 0.00),
(22, 'ORD-20250708-HC9KTR  \n', 3, NULL, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:38:05', '2025-07-08 04:38:05', 0.00),
(23, 'ORD-20250708-SF7ULE  \n', 3, NULL, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:41:29', '2025-07-08 04:41:29', 0.00),
(24, 'ORD-20250708-LQ6WNY  \n', 3, NULL, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:42:26', '2025-07-08 04:42:26', 0.00),
(25, 'ORD-20250708-XC1VUZ  \n', 3, NULL, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:44:28', '2025-07-08 04:44:28', 0.00),
(26, 'ORD-20250708-AY3JDM  \n', 3, 12, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', NULL, NULL, '2025-07-08 04:46:01', '2025-07-08 04:46:01', 0.00),
(27, 'ORD-20250708-ZR8KXN  \n', 3, 12, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'accepted', 'Sector 62, Noida', 28.6139000, NULL, '2025-07-08 04:47:29', '2025-07-08 06:09:13', 0.00),
(28, 'ORD-20250708-TM5VEP  \n', 3, 1, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'accepted', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-08 04:47:46', '2025-07-08 06:17:11', 0.00),
(29, 'ORD-20250708-RY2LQK  \n', 3, 1, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'accepted', 'Sector 62, Noida', 28.6270000, 77.3670000, '2025-07-08 05:43:43', '2025-07-08 06:37:25', 0.00),
(30, 'ORD-20250708-QN7HWD  \n', 3, 1, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'delivered', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-08 07:26:06', '2025-07-09 00:56:36', 0.00),
(31, 'ORD-20250708-KA3XJM  \n', 3, 1, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'delivered', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 00:11:06', '2025-07-09 00:55:32', 0.00),
(32, 'ORD-20250708-VZ0TPQ  \n', 3, 1, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 02:00:38', '2025-07-09 02:00:38', 0.00),
(33, 'ORD-20250708-UC6LME\n', 3, 1, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 02:04:22', '2025-07-09 02:04:22', 0.00),
(34, 'ORD-20250709-C2OU1O', 3, 1, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 02:04:51', '2025-07-09 02:04:51', 0.00),
(35, 'ORD-20250709-47EDSJ', 3, 1, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 02:24:38', '2025-07-09 02:24:38', 0.00),
(36, 'ORD-20250709-VMZFKZ', 3, 1, NULL, 66.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 02:34:18', '2025-07-09 02:34:18', 0.00),
(37, 'ORD-20250709-T0LVPN', 3, 1, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 02:38:04', '2025-07-09 02:38:04', 0.00),
(38, 'ORD-20250709-DZLCLN', 3, 1, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 08:18:17', '2025-07-09 08:18:17', 0.00),
(39, 'ORD-20250709-JLIJAF', 3, 1, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 08:22:46', '2025-07-09 08:22:46', 0.00),
(40, 'ORD-20250709-SIGWRX', 3, 1, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 08:25:50', '2025-07-09 08:25:50', 0.00),
(41, 'ORD-20250709-FTFCFI', 3, 1, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 08:27:06', '2025-07-09 08:27:06', 0.00),
(42, 'ORD-20250709-09EGVU', 3, 1, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 09:36:41', '2025-07-09 09:36:41', 0.00),
(43, 'ORD-20250709-32ZQ0X', 3, 1, NULL, 44.00, NULL, NULL, 'cash_on_delivery', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 09:37:09', '2025-07-09 09:37:09', 0.00),
(44, 'ORD-20250709-4JPBFV', 3, 4, NULL, 44.00, NULL, NULL, 'online', 'pending', 'Sector 62, Noida', 28.6139000, 77.2090000, '2025-07-09 09:39:37', '2025-07-09 09:39:37', 0.00),
(45, 'ORD-20250716-IXATE6', 1, 1, NULL, 110.00, NULL, NULL, 'cash_on_delivery', 'pending', '123 ABC Street', 19.0760000, 72.8777000, '2025-07-16 08:04:07', '2025-07-16 08:04:07', 0.00),
(46, 'ORD-20250716-AC6NXW', 1, 1, NULL, 130.00, NULL, NULL, 'cash_on_delivery', 'pending', NULL, 19.0760000, 72.8777000, '2025-07-16 09:24:55', '2025-07-16 09:24:55', 0.00),
(47, 'ORD-20250716-XZZZR4', 1, 1, NULL, 130.00, NULL, NULL, 'cash_on_delivery', 'pending', NULL, 19.0760000, 72.8777000, '2025-07-16 09:30:53', '2025-07-16 09:30:53', 0.00),
(48, 'ORD-20250716-OOELZN', 1, 1, NULL, 130.00, NULL, NULL, 'cash_on_delivery', 'pending', NULL, 19.0760000, 72.8777000, '2025-07-16 09:31:58', '2025-07-16 09:31:58', 0.00),
(49, 'ORD-20250716-9FGOD3', 1, 1, NULL, 130.00, NULL, NULL, 'cash_on_delivery', 'pending', NULL, 19.0760000, 72.8777000, '2025-07-16 09:31:59', '2025-07-16 09:31:59', 0.00),
(50, 'ORD-20250716-BJZKGV', 1, 1, NULL, 130.00, NULL, NULL, 'cash_on_delivery', 'pending', NULL, 19.0760000, 72.8777000, '2025-07-16 09:34:25', '2025-07-16 09:34:25', 0.00),
(51, 'ORD-20250716-2SHPE1', 1, 1, NULL, 240.00, NULL, NULL, 'online', 'pending', '123 ABC Street', 19.0760000, 72.8777000, '2025-07-16 09:43:28', '2025-07-16 09:43:28', 0.00),
(52, 'ORD-20250716-S1EUWY', 1, 1, NULL, 240.00, NULL, NULL, 'online', 'pending', '123 ABC Street', 19.0760000, 72.8777000, '2025-07-16 09:45:27', '2025-07-16 09:45:27', 0.00),
(53, 'ORD-20250724-NGKLCD', 1, 1, NULL, 196.00, 178.40, 17.60, 'cash_on_delivery', 'pending', '123 ABC Street', 19.0760000, 72.8777000, '2025-07-24 10:10:52', '2025-07-24 10:10:52', 20.00);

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
(64, 44, 10, 2, 22.00, '2025-07-09 09:39:37', '2025-07-09 09:39:37'),
(65, 45, 10, 2, 22.00, '2025-07-16 08:04:07', '2025-07-16 08:04:07'),
(66, 45, 11, 3, 22.00, '2025-07-16 08:04:07', '2025-07-16 08:04:07'),
(67, 46, 10, 5, 22.00, '2025-07-16 09:24:55', '2025-07-16 09:24:55'),
(68, 47, 10, 5, 22.00, '2025-07-16 09:30:53', '2025-07-16 09:30:53'),
(69, 48, 10, 5, 22.00, '2025-07-16 09:31:58', '2025-07-16 09:31:58'),
(70, 49, 10, 5, 22.00, '2025-07-16 09:31:59', '2025-07-16 09:31:59'),
(71, 50, 10, 5, 22.00, '2025-07-16 09:34:25', '2025-07-16 09:34:25'),
(72, 51, 10, 10, 22.00, '2025-07-16 09:43:28', '2025-07-16 09:43:28'),
(73, 52, 10, 10, 22.00, '2025-07-16 09:45:27', '2025-07-16 09:45:27'),
(74, 53, 10, 8, 22.00, '2025-07-24 10:10:52', '2025-07-24 10:10:52');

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
(56, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '3ba7a125b00a040003383ed69172481a9183ea482d92bb6dc5953d4bd4f52653', '[\"*\"]', '2025-07-15 05:29:59', NULL, '2025-07-08 04:19:22', '2025-07-15 05:29:59'),
(57, 'App\\Models\\RiderRegistration', 2, 'vendor-token', 'a73c3b188bb67ec1d2e79547d33582a0826577c044eba5c8b411c00f3af99c1f', '[\"*\"]', '2025-07-09 00:58:40', NULL, '2025-07-08 23:29:37', '2025-07-09 00:58:40'),
(58, 'App\\Models\\User_Accounts', 1, 'vendor-token', '746844d055a53f498f60695a7207da845b8cb3005bb04e0cf4374cf5bed5a993', '[\"*\"]', '2025-07-10 07:57:19', NULL, '2025-07-10 07:32:44', '2025-07-10 07:57:19'),
(59, 'App\\Models\\User_Accounts', 10, 'vendor-token', '8c4370e9754f41aa738bbeb2a07bc932df1041d3f7d18f9a7f9cf61a37e6f86a', '[\"*\"]', NULL, NULL, '2025-07-10 10:41:09', '2025-07-10 10:41:09'),
(61, 'App\\Models\\User_Accounts', 1, 'vendor-token', '0d6c90ba668df6bb170de9f5f69d793f2195f9f4d4ef3ea8ebf45c54d08f8847', '[\"*\"]', '2025-07-10 12:32:59', NULL, '2025-07-10 12:32:07', '2025-07-10 12:32:59'),
(62, 'App\\Models\\User_Accounts', 13, 'auth-token', 'e7cc41436e8c856af44f765dc8c4de4beb67fd2276e5607b373d527ea5232d4f', '[\"*\"]', NULL, NULL, '2025-07-10 15:44:00', '2025-07-10 15:44:00'),
(63, 'App\\Models\\User_Accounts', 14, 'auth-token', '77bd8e4d23632344d50d6e530234dcf3f8911fc233a4911537a7c4acf50be26d', '[\"*\"]', '2025-07-10 15:50:12', NULL, '2025-07-10 15:47:53', '2025-07-10 15:50:12'),
(64, 'App\\Models\\User_Accounts', 15, 'auth-token', '1b8ee6e29f47bd7ef28c57b050abcea231f45bc046113ff110d8bcdc8e148448', '[\"*\"]', '2025-07-10 15:50:46', NULL, '2025-07-10 15:50:24', '2025-07-10 15:50:46'),
(65, 'App\\Models\\User_Accounts', 16, 'auth-token', '65968f8a37c5668c8cccbe9d901a3dea74f387b0c484a88922592bc66fd8d686', '[\"*\"]', '2025-07-10 15:55:45', NULL, '2025-07-10 15:55:05', '2025-07-10 15:55:45'),
(66, 'App\\Models\\User_Accounts', 17, 'auth-token', 'fffb61b7a51e6299e2870828f6f0d8bc3044f6538b2789e240c732b11833121b', '[\"*\"]', '2025-07-10 15:57:04', NULL, '2025-07-10 15:56:23', '2025-07-10 15:57:04'),
(69, 'App\\Models\\User_Accounts', 18, 'vendor-token', '60d3a8e0606ada570dbf475d3735b3fac1ab52349cc6fa835b1da6b0c3d5ca4a', '[\"*\"]', NULL, NULL, '2025-07-10 17:10:31', '2025-07-10 17:10:31'),
(70, 'App\\Models\\User_Accounts', 18, 'reset-token', '2717b9474484b76c3c0b34e8689cd557e8626cf7c652104063fdf584843fc1ba', '[\"*\"]', NULL, NULL, '2025-07-10 17:11:42', '2025-07-10 17:11:42'),
(71, 'App\\Models\\User_Accounts', 18, 'reset-token', '6730db5edfae33589bcfa1347b115ba4edacd8377cb8d4d4cab16d1210d2178b', '[\"*\"]', NULL, NULL, '2025-07-10 17:12:05', '2025-07-10 17:12:05'),
(72, 'App\\Models\\VendorRegistration', 6, 'VendorAuthToken', '8bdd5e22114798c2db8c8d894025f9ff45edf3c9b8a3181e10ba544cfd4903d7', '[\"*\"]', '2025-07-11 07:29:06', NULL, '2025-07-11 07:24:04', '2025-07-11 07:29:06'),
(73, 'App\\Models\\VendorRegistration', 7, 'VendorAuthToken', '9ff5dfdc4fc336d5dd607a4de0e1184e50661e95ab17239b4f4074679f049660', '[\"*\"]', '2025-07-11 07:54:27', NULL, '2025-07-11 07:48:27', '2025-07-11 07:54:27'),
(74, 'App\\Models\\User_Accounts', 1, 'vendor-token', 'ada4cd1832b2071e9614dc7ad3eec0dd79c18420b99c9b2232e3f849511e35b4', '[\"*\"]', '2025-07-11 11:41:59', NULL, '2025-07-11 11:41:31', '2025-07-11 11:41:59'),
(75, 'App\\Models\\User_Accounts', 1, 'vendor-token', '92ab5e72bea067801c60ebaeebfdd11ed5f94737e80f1ab40d3ec530ff14b997', '[\"*\"]', '2025-07-14 05:07:08', NULL, '2025-07-14 04:57:09', '2025-07-14 05:07:08'),
(76, 'App\\Models\\User_Accounts', 19, 'auth-token', 'eb3325b5b3b32bd7861383437f30b560bdb858584e7b61e1bed39ccfb33d3249', '[\"*\"]', NULL, NULL, '2025-07-14 05:30:49', '2025-07-14 05:30:49'),
(77, 'App\\Models\\User_Accounts', 20, 'auth-token', 'b849110c086d38c5a4581e82bb13c044471a4b8968f9f59dc513c287bc590b56', '[\"*\"]', NULL, NULL, '2025-07-14 05:33:55', '2025-07-14 05:33:55'),
(78, 'App\\Models\\User_Accounts', 21, 'auth-token', '65e0f9fa67c3abeba67a63691ee052e5443dba4e7777eacd6692b54c30bf9e12', '[\"*\"]', NULL, NULL, '2025-07-14 05:34:22', '2025-07-14 05:34:22'),
(81, 'App\\Models\\User_Accounts', 1, 'vendor-token', 'f5e474e47b2f77aa4458e3218ac28da1e7ce7d7ada637f4aba0efb1f5d7dad96', '[\"*\"]', '2025-07-15 06:36:37', NULL, '2025-07-14 08:19:32', '2025-07-15 06:36:37'),
(82, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '1bf116581de0fd6a991a835aba8f9d33cd9812e0c8500a118cd0e1b5c4926519', '[\"*\"]', NULL, NULL, '2025-07-15 05:59:44', '2025-07-15 05:59:44'),
(83, 'App\\Models\\VendorRegistration', 1, 'vendor-token', 'fed5a78fb57f6fcb8594caeb71d252a383838de1b244b0c8a96d1afe8e346cee', '[\"*\"]', NULL, NULL, '2025-07-15 05:59:57', '2025-07-15 05:59:57'),
(84, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '930d183f1449f383e0bd4575b75b51e88008bacef9930d64a245b326678cd6d0', '[\"*\"]', NULL, NULL, '2025-07-15 06:04:18', '2025-07-15 06:04:18'),
(85, 'App\\Models\\VendorRegistration', 1, 'vendor-token', 'e07206748fa150ca04885076551c20af9dff7b6a54dacceed129b2293c390a08', '[\"*\"]', NULL, NULL, '2025-07-15 06:13:29', '2025-07-15 06:13:29'),
(86, 'App\\Models\\VendorRegistration', 1, 'vendor-token', 'a6481340a4994ef20669e1be8515d3b4fdc4bbc1cdc993ff8e6cf3453beb6855', '[\"*\"]', NULL, NULL, '2025-07-15 06:14:59', '2025-07-15 06:14:59'),
(87, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '72ec60ea8f6c7dc04bb045318d84df8b3166c5f1843f3b8a617db6ee3714c566', '[\"*\"]', NULL, NULL, '2025-07-15 06:16:24', '2025-07-15 06:16:24'),
(88, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '8ca5b96fde47bd7bb59f1f6153bfd4d1899aac141aab15b2aa67498dfffeb942', '[\"*\"]', NULL, NULL, '2025-07-15 06:18:33', '2025-07-15 06:18:33'),
(89, 'App\\Models\\VendorRegistration', 1, 'vendor-token', 'f289c7183b60738bda683e347ddf6c224c990eb84e25e5f7bb5268a3070d9a66', '[\"*\"]', NULL, NULL, '2025-07-15 06:19:06', '2025-07-15 06:19:06'),
(90, 'App\\Models\\VendorRegistration', 1, 'vendor-token', 'b25fb05e36f7cafb0560458e6154e5e1063d661bd4ba69f852fe670224286ae0', '[\"*\"]', NULL, NULL, '2025-07-15 06:20:52', '2025-07-15 06:20:52'),
(91, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '821d4e0163996dc7418b7a0b9dd5ec04b33185d20e9904fb184f9fc73589c876', '[\"*\"]', NULL, NULL, '2025-07-15 06:22:27', '2025-07-15 06:22:27'),
(92, 'App\\Models\\VendorRegistration', 1, 'vendor-token', 'de5361a9b8365c0042096c73ad58112f2a15b6144f9c22105733cf3864903f54', '[\"*\"]', NULL, NULL, '2025-07-15 06:25:08', '2025-07-15 06:25:08'),
(93, 'App\\Models\\VendorRegistration', 1, 'vendor-token', 'ff9175087ee81c65888810f68f2a03e50fd375aac4b5b0b1d8f89f04aaa5832d', '[\"*\"]', NULL, NULL, '2025-07-15 06:27:55', '2025-07-15 06:27:55'),
(94, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '05e194572411061bcc3159fbcd0df10d723a8379d45f04824f173da1102ddb4f', '[\"*\"]', NULL, NULL, '2025-07-15 06:28:30', '2025-07-15 06:28:30'),
(95, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '6a0bc8b22b7574126d2de7af676a6d89d58b069882cfd60d02fd1ee145cc78e2', '[\"*\"]', NULL, NULL, '2025-07-15 06:29:07', '2025-07-15 06:29:07'),
(96, 'App\\Models\\VendorRegistration', 1, 'vendor-token', 'a268c4392ba42f23a544d259e8eb5fb7f5b0f6ef17b6bdfd56d7019092df5a54', '[\"*\"]', NULL, NULL, '2025-07-15 06:48:05', '2025-07-15 06:48:05'),
(97, 'App\\Models\\User_Accounts', 1, 'vendor-token', '9ebf321a825a75f7d7cb5ba9a20d54899c41bf2d02374cbaecd34d36408233fe', '[\"*\"]', '2025-07-15 09:38:55', NULL, '2025-07-15 06:51:40', '2025-07-15 09:38:55'),
(98, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '9cb67b873415cd67ce09bc3297415e389a1ecb9081bc916f5d7113ea0d7139d4', '[\"*\"]', NULL, NULL, '2025-07-15 06:56:18', '2025-07-15 06:56:18'),
(99, 'App\\Models\\User_Accounts', 1, 'vendor-token', 'cf768ca2cd46020dd577650cd164252524fe11694c5f505fc639f6aabd2c7380', '[\"*\"]', '2025-07-15 10:35:01', NULL, '2025-07-15 08:18:31', '2025-07-15 10:35:01'),
(100, 'App\\Models\\VendorRegistration', 8, 'VendorAuthToken', '722a6bc790e3b31c8d78e293c80a7658c41f5b51b239c7c842e543403bc73a42', '[\"*\"]', NULL, NULL, '2025-07-15 08:28:35', '2025-07-15 08:28:35'),
(101, 'App\\Models\\VendorRegistration', 9, 'VendorAuthToken', 'e61bcf6a94e972c54ea10580df401ada296f17002a1ead98167886b18e8c6d82', '[\"*\"]', '2025-07-15 08:30:10', NULL, '2025-07-15 08:29:42', '2025-07-15 08:30:10'),
(102, 'App\\Models\\VendorRegistration', 10, 'VendorAuthToken', 'e7fe35326fed293d2868153b7300705e02d69ea9ac31c636378ae38d73a8fccf', '[\"*\"]', '2025-07-15 10:07:20', NULL, '2025-07-15 10:02:16', '2025-07-15 10:07:20'),
(103, 'App\\Models\\VendorRegistration', 11, 'VendorAuthToken', '24f039b7cebdb40585b2e1f6c9dc3f30c8881e29b8edfc77a8db1a25cf72ab6f', '[\"*\"]', '2025-07-15 10:12:39', NULL, '2025-07-15 10:11:43', '2025-07-15 10:12:39'),
(104, 'App\\Models\\VendorRegistration', 12, 'VendorAuthToken', '62224f9b3919e742676feb5d580b7ed262ba60b2b4797ece31d84c08512aeca6', '[\"*\"]', NULL, NULL, '2025-07-15 10:14:05', '2025-07-15 10:14:05'),
(105, 'App\\Models\\User_Accounts', 1, 'vendor-token', '8d0481035b59604055899293b0acf042056e8f9bbcb0bb1ea9a2595fc1347417', '[\"*\"]', '2025-07-15 10:43:26', NULL, '2025-07-15 10:41:00', '2025-07-15 10:43:26'),
(106, 'App\\Models\\VendorRegistration', 12, 'vendor-token', '2ed03cc8ffaa995d78c6a463a59a882cb5bb5cae295832c43625a41aaba9cdd5', '[\"*\"]', '2025-07-16 04:45:05', NULL, '2025-07-15 12:49:44', '2025-07-16 04:45:05'),
(107, 'App\\Models\\VendorRegistration', 1, 'vendor-token', 'fe9a17af550d88a52e966ee47ebbabdb968888a863c57720043d6b0d8ed4e089', '[\"*\"]', '2025-07-17 12:25:25', NULL, '2025-07-16 04:54:54', '2025-07-17 12:25:25'),
(108, 'App\\Models\\User_Accounts', 1, 'vendor-token', '1c675d375ebd24cb93e548a1c42dc196415fcb783cfd0309d7c21171cab2e224', '[\"*\"]', '2025-07-16 09:57:03', NULL, '2025-07-16 08:00:08', '2025-07-16 09:57:03'),
(109, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '8d02a639ea4e768891afab22e650892af87fcf72d7f636888f0dc6011db368f7', '[\"*\"]', '2025-07-16 12:38:13', NULL, '2025-07-16 11:03:22', '2025-07-16 12:38:13'),
(110, 'App\\Models\\VendorRegistration', 12, 'vendor-token', '9c3f3c1a195e77a1f306f3666616f10a702dd2eec10a404f86fcbaaa0c66ce44', '[\"*\"]', '2025-07-16 12:40:24', NULL, '2025-07-16 12:40:09', '2025-07-16 12:40:24'),
(111, 'App\\Models\\User_Accounts', 2, 'vendor-token', 'd6e7780b34ec37044d61a57c137ae615bb466110cb2e90893905345db19043ac', '[\"*\"]', '2025-07-17 11:26:11', NULL, '2025-07-17 11:24:58', '2025-07-17 11:26:11'),
(112, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '337500f024dce8a6595569b5cf177df0c2ff3a64367222e6805d49de262f5269', '[\"*\"]', NULL, NULL, '2025-07-17 12:17:38', '2025-07-17 12:17:38'),
(113, 'App\\Models\\VendorRegistration', 6, 'vendor-token', 'e20ed8b85f5ee321b808d792290bb843a1e9736a6ce2be602a083738cba658be', '[\"*\"]', '2025-07-18 05:09:27', NULL, '2025-07-18 04:58:17', '2025-07-18 05:09:27'),
(114, 'App\\Models\\User_Accounts', 1, 'vendor-token', '458b57ddf119210a7290e586943da04c87ce2ce3d4a58588f59fcd92e0611273', '[\"*\"]', '2025-07-18 06:36:07', NULL, '2025-07-18 06:14:15', '2025-07-18 06:36:07'),
(115, 'App\\Models\\VendorRegistration', 6, 'vendor-token', '9843d5da0611fe7cb4b6f4eba5f2bf7ef84c85093240eceaca0f16db0024d968', '[\"*\"]', '2025-07-18 06:55:01', NULL, '2025-07-18 06:52:56', '2025-07-18 06:55:01'),
(116, 'App\\Models\\User_Accounts', 1, 'vendor-token', '51aac2e7e606873c9aa3397c4177c2d8de71fc36daf09b708227199590b9de70', '[\"*\"]', '2025-07-24 10:10:52', NULL, '2025-07-18 12:17:22', '2025-07-24 10:10:52'),
(117, 'App\\Models\\RiderRegistration', 19, 'RiderAuthToken', 'a2680660a1aaf839bb41b05a2c2d230848126a96305f44669127d37b08bf8449', '[\"*\"]', '2025-07-21 06:04:13', NULL, '2025-07-21 05:50:23', '2025-07-21 06:04:13'),
(118, 'App\\Models\\User_Accounts', 1, 'vendor-token', 'a8fbd29b73f65ea2c7835733c3a64c6f49d5743652354adc2013eeac283d9366', '[\"*\"]', '2025-07-21 12:21:45', NULL, '2025-07-21 12:12:11', '2025-07-21 12:21:45'),
(119, 'App\\Models\\User_Accounts', 1, 'vendor-token', 'e07e637458c906ac03a12427f23fa270bd83ae012286e995c848a180fff8dad3', '[\"*\"]', '2025-07-24 08:00:22', NULL, '2025-07-24 07:58:52', '2025-07-24 08:00:22');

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
  `product_description` text DEFAULT NULL,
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

INSERT INTO `products` (`id`, `category_id`, `category_name`, `product_image`, `product_name`, `product_description`, `product_variant`, `quantity`, `unit`, `piece`, `mrp`, `selling_price`, `save_offer`, `status`, `product_code`, `created_at`, `updated_at`) VALUES
(10, 2, 'checking', '1751891095.png', 'ED', NULL, NULL, 222, 'kg', '50', 50.00, 22.00, '22', 'active', 'PD321', '2025-07-07 06:54:55', '2025-07-07 06:54:55'),
(11, 2, 'checking', '1751891120.png', 'ED', NULL, NULL, 222, 'kg', '22', 22.00, 22.00, '22', 'active', 'PD885', '2025-07-07 06:55:20', '2025-07-07 06:55:20'),
(12, 2, 'checking', '1751891189.png', 'ED1', NULL, NULL, 222, 'kg', '22', 22.00, 22.00, '22', 'active', 'PD681', '2025-07-07 06:56:29', '2025-07-07 06:56:29'),
(16, 6, 'per', '1751891666.png', 'plaza', NULL, NULL, 22, 'kg', '2', 22.00, 22.00, '22', 'active', 'PD187', '2025-07-07 07:04:26', '2025-07-07 07:04:26'),
(17, 1, 'Veg tables', '1751951446.png', 'class', NULL, NULL, 200, 'kg', '33', 33.00, 33.00, '33', 'active', 'PD500', '2025-07-07 23:40:46', '2025-07-07 23:40:46'),
(18, 2, 'checking', '1752068685.png', 'gjhgj', NULL, NULL, 787, 'kg', '65', 576.00, 76.00, '76', 'active', 'PD774', '2025-07-09 13:44:45', '2025-07-09 13:44:45'),
(19, 2, 'checking', '1752731622.jpg', 'dsdsd', NULL, NULL, 323, 'kg', '323', 23.00, 233.00, '323', 'active', 'PD948', '2025-07-17 05:53:42', '2025-07-17 05:53:42'),
(20, 3, 'dd', '1752731671.jpg', 'fsdf', NULL, NULL, 323, 'kg', '33', 33.00, 33.00, '33', 'active', 'PD554', '2025-07-17 05:54:31', '2025-07-17 05:54:31'),
(21, 3, 'dd', '1752731672.jpg', 'fsdf', NULL, NULL, 323, 'kg', '33', 33.00, 33.00, '33', 'active', 'PD390', '2025-07-17 05:54:32', '2025-07-17 05:54:32'),
(22, 1, 'Veg tables', '1752732539.jpg', 'fsdfsd', NULL, NULL, 1, 'kg', '11', 200.00, 150.00, '50', 'active', 'PDTJ1BAY', '2025-07-17 06:08:59', '2025-07-17 06:08:59'),
(23, 2, 'checking', '1752733524.jpg', 'eew', NULL, NULL, 1, 'kg', '11', 11.00, 100.00, '20', 'active', 'PDJPOBRB', '2025-07-17 06:25:24', '2025-07-17 06:25:24'),
(24, 3, 'dd', '1753342269.jpg', 'kgjfhfh', NULL, NULL, 33, 'kg', '3', 200.00, 150.00, '50', 'active', 'PDA9XZID', '2025-07-24 07:31:09', '2025-07-24 07:31:09'),
(25, 2, 'checking', '1753342320.jpg', 'sddsf', 'sdfsdf', NULL, 33, 'kg', '3', 33.00, 33.00, '2', 'active', 'PDSAZYXR', '2025-07-24 07:32:00', '2025-07-24 07:32:00');

-- --------------------------------------------------------

--
-- Table structure for table `rider_addresses`
--

CREATE TABLE `rider_addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rider_id` bigint(20) UNSIGNED NOT NULL,
  `location` varchar(255) NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

-- --------------------------------------------------------

--
-- Table structure for table `rider_registration`
--

CREATE TABLE `rider_registration` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rider_code` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `verify_status` enum('pending','verify','rejected') NOT NULL DEFAULT 'pending',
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
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rider_registration`
--

INSERT INTO `rider_registration` (`id`, `rider_code`, `first_name`, `last_name`, `phone_number`, `otp`, `verify_status`, `email`, `password`, `date_of_birth`, `address`, `pincode`, `pan_number`, `driving_licence_number`, `driving_licence_photo`, `profile_photo`, `orders_delivered`, `status`, `availability`, `created_at`, `updated_at`) VALUES
(19, 'RIDER-NL5AEG', 'abhishek', 'kumar', '12345678', NULL, 'pending', NULL, '$2y$12$BEm/R8QZx34XqVi20OYU4e36lNjRoRXwPKTcL.Wv6Naqsm0luXRNK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'inactive', 'unavailable', '2025-07-21 05:50:23', '2025-07-21 11:49:57');

-- --------------------------------------------------------

--
-- Table structure for table `rider_wallets`
--

CREATE TABLE `rider_wallets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rider_id` bigint(20) UNSIGNED NOT NULL,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `last_credited_amount` decimal(10,2) DEFAULT NULL,
  `last_debited_amount` decimal(10,2) DEFAULT NULL,
  `last_updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rider_wallet_transactions`
--

CREATE TABLE `rider_wallet_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rider_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `action_type` enum('credit','debit') NOT NULL,
  `payment_mode` varchar(255) NOT NULL DEFAULT 'wallet',
  `status` enum('pending','success','failed') NOT NULL DEFAULT 'success',
  `description` varchar(255) DEFAULT NULL,
  `transacted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(13, 'manager', 'manager@gmail.com', 'manager', NULL, '$2y$12$/Jfmkhm35rf88L2t4q9ijO7G45XwhFIy.dyXFFAXQpdHAAx/9H03K', NULL, '2025-07-05 05:15:01', '2025-07-05 05:15:01'),
(14, 'rohit', 'rohit@gmail.com', 'hr', NULL, '$2y$12$FkXGgwWkmStYUEKmdk27AuAYTNGGWdrR7lk2y2iH8ESuDHLeG4Yby', NULL, '2025-07-24 10:33:18', '2025-07-24 10:33:18');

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
  `updated_at` timestamp NULL DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `verify_status` varchar(255) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_accounts`
--

INSERT INTO `user_accounts` (`id`, `user_code`, `first_name`, `last_name`, `phone_number`, `password`, `referral_code`, `status`, `latitude`, `longitude`, `location`, `created_at`, `updated_at`, `otp`, `verify_status`) VALUES
(1, 'USR-K9M4QX  \n', 'rohit', 'sharma', '7017026233', '$2y$12$z02lpUdPuXxciGLm6W.bPeA3dkt2uoPkZQZwzEvwRx0sf9fmrp1yq', 'REF123', 'active', NULL, NULL, NULL, '2025-07-03 03:59:31', '2025-07-10 12:32:59', '193780', 'pending'),
(2, 'USR-T2ZL8P  \n', 'user2', 'click', '12345678901', '$2y$12$dYmqiequ22C7ojEpX2tSv.Klb9gISmVAqLvJRSHhQYfv/uRcnoeKe', 'REF123', 'active', NULL, NULL, NULL, '2025-07-07 01:00:40', '2025-07-07 01:00:40', NULL, 'pending'),
(3, 'USR-J7D3WC  \n', 'user2', 'click', '12345678902', '$2y$12$5k2.E4iO3kYqLLGrpNn8peIgsG8/Cd9yqlkpe68.4genM05/7HEEG', 'REF123', 'active', NULL, NULL, NULL, '2025-07-07 01:00:49', '2025-07-07 01:00:49', NULL, 'pending'),
(4, 'USR-X5NQ0A  \n', 'user2', 'click', '12345678903', '$2y$12$bKWPWMp575yvVLLqV4FjpeeIDEKaVry2fYJnzt1EQ4IcdDrz2ul8S', 'REF123', 'active', NULL, NULL, NULL, '2025-07-07 01:00:54', '2025-07-07 01:00:54', NULL, 'pending'),
(5, 'USR-M1V9ZE  \n', 'user2', 'click', '12345678904', '$2y$12$L42cZlrVwsBz3aWBLchqze99Aic0Ayopi87VwyABXSShd9GFcWIxe', 'REF123', 'active', NULL, NULL, NULL, '2025-07-07 01:00:59', '2025-07-07 01:00:59', NULL, 'pending'),
(6, 'USR-R8TYKU  \n', 'user2', 'click', '12345678905', '$2y$12$9vc5bBvQ7b0cCJjuk109tu3MQirQpZZCfBNLBAzATvlVqAwiIPste', 'REF123', 'inactive', NULL, NULL, 'Noida 63', '2025-07-07 01:01:04', '2025-07-10 05:29:50', NULL, 'pending'),
(7, 'USR-2L6Z6I', 'rohit', 'sharma', '338982732', '$2y$12$o6Cevq1PQFl40JiDgOZvHePaWvmnNPRelnX1B9.94.GS7UxCtwXHy', NULL, 'active', NULL, NULL, NULL, '2025-07-10 09:48:28', '2025-07-10 09:48:28', NULL, 'pending'),
(8, 'USR-PEE9UD', 'rohit', 'sharma', '3389827332', '$2y$12$ylNM.Yfsk9rbHq8KxjeXCuQkNHHVW57.bm9jBRbdqycCqslT.Gmsa', NULL, 'active', NULL, NULL, NULL, '2025-07-10 09:59:49', '2025-07-10 09:59:49', NULL, 'pending'),
(9, 'USR-RJML5D', 'rohit', 'sharma', '33898d27332', '$2y$12$5FqZ44lUMfi/Y/wbOuSQledk11d7mCqMuBvZeo.y40JmB5VHVGRwO', NULL, 'active', NULL, NULL, NULL, '2025-07-10 10:00:06', '2025-07-10 10:00:06', NULL, 'pending'),
(10, 'USR-Z45JST', 'rohit', 'sharma', '3389d27332', '$2y$12$sfkgDv0CaP/EiwdoKPwCcOd0dvVK187kG16Uj28Dc5JCHWYl94ojy', NULL, 'active', NULL, NULL, NULL, '2025-07-10 10:03:10', '2025-07-10 10:03:10', NULL, 'pending'),
(11, 'USR-N5FM6I', 'userflow', 'broker', '434434424', '$2y$12$sD73tIIAlzAVgvELOR7YTOJkzIUEDI2OEC2K0bQHxRRgreKEfRUfe', NULL, 'active', NULL, NULL, NULL, '2025-07-10 13:19:30', '2025-07-10 13:19:30', NULL, 'pending'),
(12, 'USR-DNB2IP', 'userflow', 'broker', '2324324234234', '$2y$12$s.AeLBoD2lG2YDkV9RzFJe0E/3iBU3fpOtwKfGaICqt4O4020QooW', NULL, 'active', NULL, NULL, NULL, '2025-07-10 13:38:43', '2025-07-10 13:38:43', '906066', 'pending'),
(13, 'USR-W5NNAI', 'userflow', 'broker', '232432334234', '$2y$12$GN6ICjpT6JhFkMzTeOtKv.jUhH4CaO1TV9cM8rhlVQZSJXsDuuGIO', NULL, 'active', NULL, NULL, NULL, '2025-07-10 15:44:00', '2025-07-10 15:44:00', '5179', 'pending'),
(14, 'USR-AVB9KT', 'userflow', 'broker', '2324334234', '$2y$12$Ym1u18qUpUZGmR9sQ0F6XeXlUBRpUboafZtgNrPoCcOKNzYkOOEPW', NULL, 'active', NULL, NULL, NULL, '2025-07-10 15:47:53', '2025-07-10 15:47:53', '8394', 'pending'),
(15, 'USR-NP0BAM', 'userflow', 'broker', '224334234', '$2y$12$Dw7ZdDByicEhTR3Xg1ajtuUKjxVNNH8.VEjBIcgkPqbySB8YpA7Ce', NULL, 'active', NULL, NULL, NULL, '2025-07-10 15:50:24', '2025-07-10 15:50:24', '3189', 'pending'),
(16, 'USR-2R6D2M', 'userflow', 'broker', '223334234', '$2y$12$T7RlaqONg/0PpeAW/QGUceFvYrD0LmR0OaQK0M2rht9Qg3mqn0QuG', NULL, 'active', NULL, NULL, NULL, '2025-07-10 15:55:05', '2025-07-10 15:55:31', NULL, 'pending'),
(17, 'USR-RTORGM', 'userflow', 'broker', '12334234', '$2y$12$0VC8ZBNvSwA4kR66IOWbIe8Qwl9B88nthhvWcOml/2n4JC/YZX1VG', NULL, 'active', NULL, NULL, NULL, '2025-07-10 15:56:23', '2025-07-10 15:57:04', NULL, 'pending'),
(18, 'USR-ZQCHXC', 'userflow', 'broker', '1232234', '$2y$12$giKLbi5NYneGrUgWmgLjPOabRV5T5bvXhBgs9PdTAf3txeLaOJm2y', NULL, 'active', NULL, NULL, NULL, '2025-07-10 16:01:27', '2025-07-10 17:12:05', '3306', 'pending'),
(19, 'USR-4RSYSS', 'Amit', 'Sharma', '98322e10', '$2y$12$11Wmszee.txEqX8lCEVUnu9KkJOvue1TiGmWjkLqFZ5ohC5hlHhfK', 'REF-HKZPGB', 'active', NULL, NULL, NULL, '2025-07-14 05:30:49', '2025-07-14 05:30:49', '3364', 'pending'),
(20, 'USR-VBNHRR', 'Amit', 'Sharma', '9832e10', '$2y$12$fpVnGoayxfTD88RQr73lXehHEYBXosXSeVUE4frb/0jsQ6KRNXlaq', 'REF-Q0JAQW', 'active', NULL, NULL, NULL, '2025-07-14 05:33:55', '2025-07-14 05:33:55', '5791', 'pending'),
(21, 'USR-ZBZAL4', 'Amit', 'Sharma', '9832210', '$2y$12$BBbDqCxEBOGlORJTvbxmQ.3nVb0mBpaymPdsE54d4DcPmpI9wsZOO', 'REF-FKQ2P3', 'active', NULL, NULL, NULL, '2025-07-14 05:34:22', '2025-07-14 05:34:22', '4202', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `house_no` varchar(255) DEFAULT NULL,
  `floor` varchar(255) DEFAULT NULL,
  `landmark` varchar(255) DEFAULT NULL,
  `label` enum('home','work','other') NOT NULL DEFAULT 'home',
  `receiver_phone_number` varchar(15) DEFAULT NULL,
  `address_line` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_addresses`
--

INSERT INTO `user_addresses` (`id`, `user_id`, `house_no`, `floor`, `landmark`, `label`, `receiver_phone_number`, `address_line`, `city`, `state`, `postal_code`, `country`, `latitude`, `longitude`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, NULL, 'home', NULL, '123 ABC Street', 'Mumbai', 'Maharashtra', '400001', 'India', 19.0760000, 72.8777000, 'inactive', '2025-07-14 08:22:04', '2025-07-18 06:19:58'),
(2, 2, 'B-104', '1st Floor', 'Near City Mall', 'home', '9876543210', '123 Maple Street, Green View Apartments', 'Mumbai', 'Maharashtra', '400001', 'India', 19.0760000, 19.0760000, 'active', '2025-07-17 11:26:11', '2025-07-17 11:26:11'),
(3, 1, 'B-203', '2nd Floor', 'Near Metro Station', 'home', '9876543210', 'B-203, Sunshine Apartments, Sector 62', 'Noida', 'Uttar Pradesh', '201301', 'India', 28.6280000, 77.3760000, 'active', '2025-07-18 06:19:58', '2025-07-18 06:19:58');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_addresses`
--

CREATE TABLE `vendor_addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `address_line` varchar(255) DEFAULT NULL,
  `pin_code` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_addresses`
--

INSERT INTO `vendor_addresses` (`id`, `vendor_id`, `address_line`, `pin_code`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES
(1, 1, 'Dummy Shop Address, Sector 63, Noida', NULL, 19.0760000, 72.8777000, '2025-07-16 08:03:38', '2025-07-16 08:03:38'),
(2, 6, 'delhi', NULL, 3.2300000, 33.3320000, '2025-07-18 04:59:12', '2025-07-18 04:59:33');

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
-- Table structure for table `vendor_earnings`
--

CREATE TABLE `vendor_earnings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `type` enum('credit','debit') NOT NULL DEFAULT 'credit',
  `status` enum('pending','completed') NOT NULL DEFAULT 'completed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vendor_inventories`
--

CREATE TABLE `vendor_inventories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_inventories`
--

INSERT INTO `vendor_inventories` (`id`, `vendor_id`, `product_id`, `stock_quantity`, `created_at`, `updated_at`) VALUES
(1, 1, 10, 0, '2025-07-16 06:33:09', '2025-07-24 10:10:52'),
(2, 1, 11, 100, '2025-07-16 06:35:45', '2025-07-16 06:35:45'),
(3, 1, 12, 50, '2025-07-16 12:38:13', '2025-07-16 12:38:13'),
(4, 12, 12, 100, '2025-07-16 12:40:24', '2025-07-16 12:40:24');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_registration`
--

CREATE TABLE `vendor_registration` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `verify_status` enum('pending','verify') NOT NULL DEFAULT 'pending',
  `password` varchar(255) NOT NULL,
  `shop_name` varchar(255) DEFAULT NULL,
  `owner_name` varchar(255) DEFAULT NULL,
  `shop_address` text DEFAULT NULL,
  `pin_code` varchar(255) DEFAULT NULL,
  `fssai_license_number` varchar(255) DEFAULT NULL,
  `pan_number` varchar(255) DEFAULT NULL,
  `shop_photo` varchar(255) DEFAULT NULL,
  `food_license_photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `verification_status` enum('verify','reject') DEFAULT 'reject',
  `status` enum('active','inactive') DEFAULT 'inactive',
  `availability` enum('available','unavailable') NOT NULL DEFAULT 'available',
  `accept_status` enum('pending','accepted','ignored') NOT NULL DEFAULT 'pending',
  `vendor_code` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_registration`
--

INSERT INTO `vendor_registration` (`id`, `first_name`, `last_name`, `phone_number`, `otp`, `verify_status`, `password`, `shop_name`, `owner_name`, `shop_address`, `pin_code`, `fssai_license_number`, `pan_number`, `shop_photo`, `food_license_photo`, `created_at`, `updated_at`, `verification_status`, `status`, `availability`, `accept_status`, `vendor_code`) VALUES
(1, 'Amit', 'sharm', '9876543200', NULL, 'pending', '$2y$12$aBKt01ven/IuvKljqIFYOOJNY/VfTT/IvU6qdFHw2guA8LMxkW0S.', 'Tasty Treats Bakery', 'Ravi Sharma', '123 Market Street, Delhi', '110001', 'FSSAI1234567890', 'ABCDE1234F', NULL, NULL, '2025-07-02 02:01:06', '2025-07-17 09:17:25', 'verify', 'active', 'available', 'pending', 'SHOP-9132\n'),
(4, 'yash', 'hello', '123456', NULL, 'pending', '$2y$12$ikmgpC1DAYmx9kHeQZVtJuDgL4pAA0balPZJac26eVpXRwUs52qT2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-03 01:17:11', '2025-07-14 07:13:45', 'reject', 'inactive', 'available', 'pending', 'SHOP-FF82\n'),
(5, 'Amit', 'Sharma', '987e10', NULL, 'pending', '$2y$12$oHWaJx1A0CC//B5DFKCdhOuZGq730S7qCENXcX5RlFt7o.IqKTXjC', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-11 07:23:05', '2025-07-11 07:23:05', 'reject', 'inactive', 'available', 'pending', NULL),
(6, 'Amit', 'Sharma', '9873e10', NULL, 'pending', '$2y$12$ccATVOZy9FFvzYE4xCaCSO6aj.yBvAJVzG60lxljgqpZPaU8HUIES', 'Tasty Treats', 'Rahul Verma', '45, Street 5, Jaipur', '302001', 'FSSAI-RAJ-2025-0099', 'ABCDE1234F', NULL, NULL, '2025-07-11 07:24:04', '2025-07-18 06:55:01', 'reject', 'inactive', 'unavailable', 'pending', NULL),
(7, 'Amit', 'Sharma', '9833e10', NULL, 'verify', '$2y$12$YQgxK0UWfoifs94H3DDJReEyyglKn15ZXu7HHXYANjWJn1LplTqAS', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-11 07:48:27', '2025-07-11 07:54:27', 'reject', 'inactive', 'available', 'pending', NULL),
(8, 'ksjdljf', 'sdfsdf', '23323423223', '263357', 'pending', '$2y$12$/EOONUsVIRWYUe02Uai/HuzSbJkyRzDIt.ZsjmAXqPktIklQolD4G', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-15 08:28:35', '2025-07-15 08:28:35', 'reject', 'inactive', 'available', 'pending', NULL),
(9, 'ksjdljf', 'sdfsdf', '3423223', NULL, 'verify', '$2y$12$8sy2j36oGDy9I1gXPRIsieiftcxdIMzN0OjA/fJsYK6Fee7rvpzMe', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-15 08:29:42', '2025-07-15 08:30:10', 'reject', 'inactive', 'available', 'pending', NULL),
(10, 'slkcs', 'lssss', '1211221', NULL, 'verify', '$2y$12$hw0Rq1.NhNJG3qqXFas0D.te5wcQcx5eqDe6mlBAZ45PQTEQWwljm', 'Delicious Bites', 'Ramesh Kumar', '12, Market Road, Andheri West, Mumbai', '400058', 'FSSAI123456789', 'ABCDE1234F', NULL, NULL, '2025-07-15 10:02:16', '2025-07-15 10:07:20', 'reject', 'inactive', 'available', 'pending', NULL),
(11, 'slkcs', 'lssss', '123311221', NULL, 'verify', '$2y$12$R6XyClR3jzO96SOJysPIvenlzhmwq1jfjclYSAWhhkXk3gc7x9.TO', 'Delicious Bites', 'Ramesh Kumar', '12, Market Road, Andheri West, Mumbai', '400058', 'FSSAI123456789', 'ABCDE1234F', NULL, NULL, '2025-07-15 10:11:43', '2025-07-24 12:12:26', 'reject', 'active', 'available', 'pending', NULL),
(12, 'slkcs', 'lssss', '12331w1221', '4918', 'pending', '$2y$12$QWglfhzyvjQGwpyKZIFeg.LpihN2e.qoqSvFkXo6g5DhuEFZQuwCS', 'Fresh Mart 2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-15 10:14:05', '2025-07-24 12:16:17', 'verify', 'active', 'available', 'pending', 'VNDR-00012');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_wallets`
--

CREATE TABLE `vendor_wallets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_earned` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_withdrawn` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_wallets`
--

INSERT INTO `vendor_wallets` (`id`, `vendor_id`, `balance`, `total_earned`, `total_withdrawn`, `created_at`, `updated_at`) VALUES
(1, 1, 178.40, 178.40, 0.00, '2025-07-24 10:10:52', '2025-07-24 10:10:52');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_withdrawals`
--

CREATE TABLE `vendor_withdrawals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` varchar(255) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_items_product_id_foreign` (`product_id`),
  ADD KEY `cart_items_user_id_foreign` (`user_id`);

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
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `offers_code_unique` (`code`);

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
-- Indexes for table `rider_addresses`
--
ALTER TABLE `rider_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rider_addresses_rider_id_foreign` (`rider_id`);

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
  ADD UNIQUE KEY `rider_registration_email_unique` (`email`),
  ADD UNIQUE KEY `rider_registration_rider_code_unique` (`rider_code`);

--
-- Indexes for table `rider_wallets`
--
ALTER TABLE `rider_wallets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rider_wallets_rider_id_foreign` (`rider_id`);

--
-- Indexes for table `rider_wallet_transactions`
--
ALTER TABLE `rider_wallet_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rider_wallet_transactions_rider_id_foreign` (`rider_id`);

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
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_addresses_user_id_foreign` (`user_id`);

--
-- Indexes for table `vendor_addresses`
--
ALTER TABLE `vendor_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_addresses_vendor_id_index` (`vendor_id`);

--
-- Indexes for table `vendor_bank_details`
--
ALTER TABLE `vendor_bank_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_bank_details_vendor_id_foreign` (`vendor_id`);

--
-- Indexes for table `vendor_earnings`
--
ALTER TABLE `vendor_earnings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_earnings_vendor_id_foreign` (`vendor_id`),
  ADD KEY `vendor_earnings_order_id_foreign` (`order_id`);

--
-- Indexes for table `vendor_inventories`
--
ALTER TABLE `vendor_inventories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendor_inventories_vendor_id_product_id_unique` (`vendor_id`,`product_id`),
  ADD KEY `vendor_inventories_product_id_foreign` (`product_id`);

--
-- Indexes for table `vendor_registration`
--
ALTER TABLE `vendor_registration`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendor_registration_vendor_code_unique` (`vendor_code`);

--
-- Indexes for table `vendor_wallets`
--
ALTER TABLE `vendor_wallets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendor_wallets_vendor_id_unique` (`vendor_id`);

--
-- Indexes for table `vendor_withdrawals`
--
ALTER TABLE `vendor_withdrawals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_withdrawals_vendor_id_foreign` (`vendor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `order_status_logs`
--
ALTER TABLE `order_status_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `rider_addresses`
--
ALTER TABLE `rider_addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rider_bank_details`
--
ALTER TABLE `rider_bank_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rider_registration`
--
ALTER TABLE `rider_registration`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `rider_wallets`
--
ALTER TABLE `rider_wallets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rider_wallet_transactions`
--
ALTER TABLE `rider_wallet_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `user_accounts`
--
ALTER TABLE `user_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vendor_addresses`
--
ALTER TABLE `vendor_addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vendor_bank_details`
--
ALTER TABLE `vendor_bank_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vendor_earnings`
--
ALTER TABLE `vendor_earnings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vendor_inventories`
--
ALTER TABLE `vendor_inventories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `vendor_registration`
--
ALTER TABLE `vendor_registration`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `vendor_wallets`
--
ALTER TABLE `vendor_wallets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vendor_withdrawals`
--
ALTER TABLE `vendor_withdrawals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `user_accounts` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `rider_addresses`
--
ALTER TABLE `rider_addresses`
  ADD CONSTRAINT `rider_addresses_rider_id_foreign` FOREIGN KEY (`rider_id`) REFERENCES `rider_registration` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rider_bank_details`
--
ALTER TABLE `rider_bank_details`
  ADD CONSTRAINT `rider_bank_details_rider_id_foreign` FOREIGN KEY (`rider_id`) REFERENCES `rider_registration` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rider_wallets`
--
ALTER TABLE `rider_wallets`
  ADD CONSTRAINT `rider_wallets_rider_id_foreign` FOREIGN KEY (`rider_id`) REFERENCES `rider_registration` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rider_wallet_transactions`
--
ALTER TABLE `rider_wallet_transactions`
  ADD CONSTRAINT `rider_wallet_transactions_rider_id_foreign` FOREIGN KEY (`rider_id`) REFERENCES `rider_registration` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `user_addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `user_accounts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_addresses`
--
ALTER TABLE `vendor_addresses`
  ADD CONSTRAINT `vendor_addresses_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendor_registration` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_bank_details`
--
ALTER TABLE `vendor_bank_details`
  ADD CONSTRAINT `vendor_bank_details_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendor_registration` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_earnings`
--
ALTER TABLE `vendor_earnings`
  ADD CONSTRAINT `vendor_earnings_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `vendor_earnings_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendor_registration` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_inventories`
--
ALTER TABLE `vendor_inventories`
  ADD CONSTRAINT `vendor_inventories_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vendor_inventories_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendor_registration` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_wallets`
--
ALTER TABLE `vendor_wallets`
  ADD CONSTRAINT `vendor_wallets_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendor_registration` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_withdrawals`
--
ALTER TABLE `vendor_withdrawals`
  ADD CONSTRAINT `vendor_withdrawals_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendor_registration` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
