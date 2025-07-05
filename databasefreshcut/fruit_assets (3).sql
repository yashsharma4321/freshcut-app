-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 05, 2025 at 03:31 PM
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
(3, 'limited time', 'fsfsdf', 'limited time', '1751626194.jpg', '2025-07-04', '2025-07-04', 'active', '2025-07-04 05:19:54', '2025-07-04 06:04:32');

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
(3, 'dd', NULL, 'category_images/U2PKC21L3lDv7kwpUEbdUYpHJzO1ECkxrpHKgPzm.jpg', 'inactive', '2025-07-04 02:05:45', '2025-07-04 02:05:45'),
(4, 'dd', NULL, 'category_images/glYeYk19gJwJsZGeslRgvC2lDLwy2xxP8NslmVAC.jpg', 'inactive', '2025-07-04 02:07:24', '2025-07-04 02:07:24'),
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
(32, '2025_07_05_063823_change_role_column_type_in_users_table', 20);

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
(40, 'App\\Models\\User', 2, 'user-token', '2517a1fa23ea1faed201759d698a2d650033e31527c8c68099f13d29fc70584c', '[\"*\"]', NULL, NULL, '2025-07-04 23:50:52', '2025-07-04 23:50:52');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('in stock','out of stock') NOT NULL DEFAULT 'in stock',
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
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `availability` enum('available','unavailable') NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rider_registration`
--

INSERT INTO `rider_registration` (`id`, `first_name`, `last_name`, `phone_number`, `email`, `password`, `date_of_birth`, `address`, `pincode`, `pan_number`, `driving_licence_number`, `driving_licence_photo`, `profile_photo`, `orders_delivered`, `status`, `availability`, `created_at`, `updated_at`) VALUES
(1, 'shubh', 'sharma', '1234567890', 'ys0979727@gmail.com', '$2y$12$XOxTEtqYcB8U99kytFXW2OJ98.FTC9E9UIKxs.UQ06wHcZao4yAB6', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'active', 'available', '2025-07-03 05:53:58', '2025-07-03 05:53:58'),
(2, 'shubh', 'sharma', '1234567891', 'rider123@example.com', '$2y$12$p5WjDQZM9yrKsQobc02wxeHXtzH8arJem37MJKWEw9O06zKUATsKa', '1995-06-15', '123 Rider Street, Block A', '110011', 'ABCDE1234F', 'DL-042022-1234567', NULL, NULL, 0, 'active', 'available', '2025-07-03 05:54:12', '2025-07-03 06:27:44');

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
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `referral_code` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_accounts`
--

INSERT INTO `user_accounts` (`id`, `first_name`, `last_name`, `phone_number`, `password`, `referral_code`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Yash', 'Sharma', '7017026233', '$2y$12$z02lpUdPuXxciGLm6W.bPeA3dkt2uoPkZQZwzEvwRx0sf9fmrp1yq', 'REF123', 'active', '2025-07-03 03:59:31', '2025-07-05 07:44:36');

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
  `status` enum('active','inactive') DEFAULT 'inactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendor_registration`
--

INSERT INTO `vendor_registration` (`id`, `first_name`, `last_name`, `phone_number`, `password`, `shop_name`, `owner_name`, `shop_address`, `pin_code`, `fssai_license_number`, `food_license_number`, `pan_number`, `shop_photo`, `food_license_photo`, `created_at`, `updated_at`, `verification_status`, `status`) VALUES
(1, 'Amit', 'sharm', '9876543200', '$2y$12$aBKt01ven/IuvKljqIFYOOJNY/VfTT/IvU6qdFHw2guA8LMxkW0S.', 'Fresh Mart', 'Ravi Sharma', '123 Main Street, Delhi', '110011', 'FSSAI1234567', 'FOODLIC890123', 'ABCDE1234FS', NULL, NULL, '2025-07-02 02:01:06', '2025-07-05 07:45:56', 'verify', 'inactive'),
(4, 'yash', 'hello', '123456', '$2y$12$NhLbSc3UWhEiUCxlmX8VROPlmU7TMd9j15KoOCrhSNLwRIIDO5BqG', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-03 01:17:11', '2025-07-03 23:49:26', 'reject', 'inactive');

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
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_user_id_foreign` (`user_id`);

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
  ADD UNIQUE KEY `user_accounts_phone_number_unique` (`phone_number`);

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
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
