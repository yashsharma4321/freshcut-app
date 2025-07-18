-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 18, 2025 at 09:33 AM
-- Server version: 10.6.20-MariaDB-cll-lve
-- PHP Version: 8.3.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `aksharac_freshcut`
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
(4, 'chicken 10 %off', 'http://127.0.0.1:8000/banner', 'chicken 10 %off', 'tag2', '1752584894.jpg', '2025-07-15', '2025-07-15', 'inactive', '2025-07-15 22:38:14', '2025-07-15 22:38:22');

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

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `user_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(5, 29, 24, 4, 480.00, '2025-07-18 22:01:23', '2025-07-18 22:53:04');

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
(7, 'Chicken', NULL, 'category_images/48eB8mjVRWkXIlA3UwbcLNsxVTbDA7bu9dH9A4If.jpg', 'active', '2025-07-17 15:19:45', '2025-07-17 15:19:45'),
(8, 'mutton', NULL, 'category_images/bAo9LsbmHCqmuU4DHwkVh97hLyZI0Jgkgs9w1Eks.jpg', 'active', '2025-07-18 22:19:39', '2025-07-18 22:19:39');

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
(55, '2025_07_10_212314_remove_otp_expires_at_from_user_accounts', 43),
(56, '2025_07_10_212814_add_verify_status_to_user_accounts_table', 44),
(57, '2025_07_11_131030_add_otp_to_vendor_registration_table', 45),
(58, '2025_07_11_131359_add_verify_status_to_vendor_registration_table', 46),
(59, '2025_07_14_114028_add_link_to_banners_table', 47),
(60, '2025_07_15_133747_create_cart_items_table', 48),
(61, '2025_07_15_145923_add_price_to_cart_items_table', 49),
(62, '2025_07_15_175936_create_vendor_addresses_table', 50),
(63, '2025_07_16_114057_create_vendor_inventories_table', 51),
(64, '2025_07_16_135809_add_delivery_charge_to_orders_table', 52),
(65, '2025_07_10_181619_create_user_addresses_table', 53),
(66, '2025_07_14_133221_add_details_to_user_addresses_table', 54),
(67, '2025_07_18_112738_add_status_to_user_addresses_table', 55),
(68, '2025_07_18_175803_fix_foreign_key_in_cart_items', 56);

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
  `updated_at` timestamp NULL DEFAULT NULL,
  `delivery_charge` decimal(8,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(57, 'App\\Models\\RiderRegistration', 2, 'vendor-token', 'a73c3b188bb67ec1d2e79547d33582a0826577c044eba5c8b411c00f3af99c1f', '[\"*\"]', '2025-07-09 00:58:40', NULL, '2025-07-08 23:29:37', '2025-07-09 00:58:40'),
(58, 'App\\Models\\User_Accounts', 1, 'vendor-token', '746844d055a53f498f60695a7207da845b8cb3005bb04e0cf4374cf5bed5a993', '[\"*\"]', '2025-07-10 07:57:19', NULL, '2025-07-10 07:32:44', '2025-07-10 07:57:19'),
(59, 'App\\Models\\User_Accounts', 1, 'vendor-token', 'c935c0bbd9e14b5e1c3f5de07207bb60391350dd077c6ba6226a1810b2e8bde9', '[\"*\"]', '2025-07-10 20:04:30', NULL, '2025-07-10 20:03:05', '2025-07-10 20:04:30'),
(60, 'App\\Models\\User_Accounts', 1, 'vendor-token', '2bf2fa188ca155a8486d53548076ecedf2d8dd142db52a73e9d19c4d5bc00919', '[\"*\"]', '2025-07-10 20:46:16', NULL, '2025-07-10 20:40:43', '2025-07-10 20:46:16'),
(61, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '9416f587de0ee6d79bd1481a33206f388d541f76a43346e3f49c577230711000', '[\"*\"]', '2025-07-10 20:49:49', NULL, '2025-07-10 20:49:12', '2025-07-10 20:49:49'),
(62, 'App\\Models\\RiderRegistration', 2, 'vendor-token', '61c8081ffa7228aff385ca4446a7729398585b6d43532b0fb0611f61b228e687', '[\"*\"]', '2025-07-10 20:57:16', NULL, '2025-07-10 20:52:41', '2025-07-10 20:57:16'),
(64, 'App\\Models\\User_Accounts', 1, 'vendor-token', '51a6a8c2769aad0c6ec417ac5cce300dd47d2166ca606a5482df963fdb281dd1', '[\"*\"]', NULL, NULL, '2025-07-10 22:10:28', '2025-07-10 22:10:28'),
(65, 'App\\Models\\User_Accounts', 1, 'vendor-token', '4fbfec01ed93805a215a0a5c6318735e63e20796246da39dcaac4e547e31d2ce', '[\"*\"]', '2025-07-10 22:12:51', NULL, '2025-07-10 22:12:31', '2025-07-10 22:12:51'),
(68, 'App\\Models\\User_Accounts', 19, 'vendor-token', '25762807107c6654accf42e1841aef4185723a2526a936bbcab18a659eb9ba70', '[\"*\"]', NULL, NULL, '2025-07-11 03:38:01', '2025-07-11 03:38:01'),
(69, 'App\\Models\\User_Accounts', 20, 'auth-token', '7aae731d839f06a2befdbbb35e5a345d2fcb7039f6a5aceffc5df1249c9e5828', '[\"*\"]', NULL, NULL, '2025-07-11 15:38:19', '2025-07-11 15:38:19'),
(70, 'App\\Models\\User_Accounts', 21, 'auth-token', 'faec59f8dc6ec0135eba9772d6818aef11771d3dd4ba7cd1e590ef37e66422de', '[\"*\"]', NULL, NULL, '2025-07-11 15:39:03', '2025-07-11 15:39:03'),
(71, 'App\\Models\\User_Accounts', 8, 'vendor-token', '086094cc0a9fc0c40eb7492ca586018c22a049777b3935666fa67d246952073d', '[\"*\"]', NULL, NULL, '2025-07-11 15:54:09', '2025-07-11 15:54:09'),
(72, 'App\\Models\\User_Accounts', 8, 'vendor-token', '40aceed5bc595eae4b4d96fc8b51723193009d5eb5d881fa853d67f126d08917', '[\"*\"]', '2025-07-11 15:58:56', NULL, '2025-07-11 15:55:58', '2025-07-11 15:58:56'),
(73, 'App\\Models\\User_Accounts', 8, 'vendor-token', '4a2985a74a1777ca01e90b57a24ce88d0fad22c36ac37cddb1b8d0be2b1f2338', '[\"*\"]', NULL, NULL, '2025-07-11 15:56:51', '2025-07-11 15:56:51'),
(74, 'App\\Models\\User_Accounts', 8, 'vendor-token', '3817a5ed420f810ad0a75c8b8973b859ade3c2b8c762ec475ffa2e6978b16b46', '[\"*\"]', NULL, NULL, '2025-07-11 15:57:39', '2025-07-11 15:57:39'),
(75, 'App\\Models\\User_Accounts', 8, 'vendor-token', '69decd87c50b593c5f7b744f330afcb2faeeed81669352044d67b55f01b5166f', '[\"*\"]', '2025-07-11 16:24:03', NULL, '2025-07-11 16:21:30', '2025-07-11 16:24:03'),
(76, 'App\\Models\\User_Accounts', 8, 'vendor-token', 'e7aa0905cd56f50ac0592fb72a1cda20909f4074b70d4c78f42de14230a6a44b', '[\"*\"]', NULL, NULL, '2025-07-11 16:28:32', '2025-07-11 16:28:32'),
(77, 'App\\Models\\User_Accounts', 22, 'auth-token', 'cf20d39a223cffa85c5d11da2976504ec97d3d1a2f042de497de1ab21955f61f', '[\"*\"]', NULL, NULL, '2025-07-11 16:30:47', '2025-07-11 16:30:47'),
(78, 'App\\Models\\User_Accounts', 23, 'auth-token', 'dbdf79f0df6e879e1da2b99884e5a9cee53ac5841080406847efd96043243d63', '[\"*\"]', NULL, NULL, '2025-07-11 16:31:21', '2025-07-11 16:31:21'),
(79, 'App\\Models\\User_Accounts', 8, 'vendor-token', 'bd38027e2cfe6583b055a1269f36048d936cf58f1329ad5a391964d3e8a4b7d0', '[\"*\"]', NULL, NULL, '2025-07-11 17:08:50', '2025-07-11 17:08:50'),
(80, 'App\\Models\\User_Accounts', 8, 'vendor-token', 'b8cb42eca9626afd1e2b45a3dedf5927a5f8e9d433ad5244d59e164f9c8b5f4c', '[\"*\"]', NULL, NULL, '2025-07-11 17:51:41', '2025-07-11 17:51:41'),
(81, 'App\\Models\\User_Accounts', 8, 'vendor-token', '421c6355331ed17e96650bc1d707ee79001c7e2a751248d064b2b912c58ba236', '[\"*\"]', NULL, NULL, '2025-07-11 17:55:04', '2025-07-11 17:55:04'),
(82, 'App\\Models\\User_Accounts', 8, 'vendor-token', '3f3d83aa712f49fe4a743c67e89f4600ea6843c957028a9aa586d9204dcd1b8a', '[\"*\"]', '2025-07-14 15:34:38', NULL, '2025-07-11 19:29:30', '2025-07-14 15:34:38'),
(83, 'App\\Models\\User_Accounts', 8, 'vendor-token', 'cb5439e0f8b0251d7c37b7a40ceababfe025d1654d6673d7c39180e6c7e3251b', '[\"*\"]', NULL, NULL, '2025-07-11 20:19:57', '2025-07-11 20:19:57'),
(84, 'App\\Models\\User_Accounts', 1, 'vendor-token', '3494bf11a37769421e597a362ce7771057f845cd38fdc1a169cfe35115e13428', '[\"*\"]', '2025-07-14 14:12:39', NULL, '2025-07-11 21:12:34', '2025-07-14 14:12:39'),
(85, 'App\\Models\\VendorRegistration', 6, 'VendorAuthToken', 'ed06714635ff3704ab04fd41dd8a310ba0733d2a5aef6a3d4d4df56d91ac64eb', '[\"*\"]', NULL, NULL, '2025-07-13 21:06:46', '2025-07-13 21:06:46'),
(86, 'App\\Models\\VendorRegistration', 7, 'VendorAuthToken', 'd0c16f248aec82cf93374c06b03623c6a3c9beb89488dce54b74bed85b30560b', '[\"*\"]', NULL, NULL, '2025-07-13 23:13:10', '2025-07-13 23:13:10'),
(87, 'App\\Models\\VendorRegistration', 8, 'VendorAuthToken', 'd0334546629189f57d2b1a664d538d7e800b6dc5b5c36efccdacf7b0886db708', '[\"*\"]', NULL, NULL, '2025-07-13 23:14:19', '2025-07-13 23:14:19'),
(88, 'App\\Models\\VendorRegistration', 9, 'VendorAuthToken', 'aab010e8e0cecc5723c75982175d3de940d6a322c5a1df72e458251d05e98f8a', '[\"*\"]', NULL, NULL, '2025-07-13 23:17:04', '2025-07-13 23:17:04'),
(89, 'App\\Models\\VendorRegistration', 10, 'VendorAuthToken', '9c1b84b1f5dd9b2dc19614d0f2d5e25401f2d3d7455740143f64ba3fe46d2aaf', '[\"*\"]', NULL, NULL, '2025-07-13 23:19:19', '2025-07-13 23:19:19'),
(90, 'App\\Models\\User_Accounts', 8, 'vendor-token', '81a774d70d34f6bb36eb1adffced92e2c7f428867c6be2f9a8baede1cadda63e', '[\"*\"]', NULL, NULL, '2025-07-14 14:31:40', '2025-07-14 14:31:40'),
(91, 'App\\Models\\User_Accounts', 24, 'auth-token', 'd81b3a45e455d4c8ea03b8d79ed9619f3c78048a4f3f1bfce148bd1831c8d39f', '[\"*\"]', '2025-07-14 15:21:47', NULL, '2025-07-14 14:33:44', '2025-07-14 15:21:47'),
(92, 'App\\Models\\User_Accounts', 1, 'vendor-token', '38651218d62f54cfde5c7af58f208ab22a84a79cbb271cf40484572b862c5e20', '[\"*\"]', '2025-07-14 15:35:23', NULL, '2025-07-14 14:42:52', '2025-07-14 15:35:23'),
(93, 'App\\Models\\User_Accounts', 25, 'auth-token', 'b5c713abbe008b7e4ee10b40069f2e282febce2a3e640745db0fcbaca8dbe7e8', '[\"*\"]', NULL, NULL, '2025-07-14 15:09:42', '2025-07-14 15:09:42'),
(94, 'App\\Models\\User_Accounts', 26, 'auth-token', '61228eccbb0b0bb5b27fa2a5a8ae4de54dc6c33abab2d0af762903a8a93c7e37', '[\"*\"]', NULL, NULL, '2025-07-14 15:17:36', '2025-07-14 15:17:36'),
(96, 'App\\Models\\User_Accounts', 28, 'auth-token', '5f05565582915d6b833be63d6af95e3352f720fad38013f5d79241b4f4269622', '[\"*\"]', NULL, NULL, '2025-07-14 15:24:47', '2025-07-14 15:24:47'),
(99, 'App\\Models\\User_Accounts', 27, 'reset-token', 'dd1e080e8934bd1270eaa7045cb642b6f2d5818f831e31c232b616f021109716', '[\"*\"]', NULL, NULL, '2025-07-14 15:58:58', '2025-07-14 15:58:58'),
(100, 'App\\Models\\User_Accounts', 27, 'reset-token', '16dd143cacb84e61ec05f1da67d02ac97fd50fee3c4c11112458db89d97a3765', '[\"*\"]', NULL, NULL, '2025-07-14 19:13:29', '2025-07-14 19:13:29'),
(101, 'App\\Models\\User_Accounts', 27, 'reset-token', 'a8b66340d42aa8a5b6274bcd8edc7aed4628dded646ad317870f8627eaf635b9', '[\"*\"]', NULL, NULL, '2025-07-14 19:13:43', '2025-07-14 19:13:43'),
(107, 'App\\Models\\VendorRegistration', 11, 'VendorAuthToken', '224b1f8da62460f0a1fcbbb40c81335008f9db259eccb7b1cfb7cf0fc9d02a11', '[\"*\"]', NULL, NULL, '2025-07-14 20:25:09', '2025-07-14 20:25:09'),
(108, 'App\\Models\\VendorRegistration', 12, 'VendorAuthToken', '47e0cece226d7c39d271ccb267637b3d0ae4dc2b59123855e74915d5984f7c37', '[\"*\"]', NULL, NULL, '2025-07-14 20:35:18', '2025-07-14 20:35:18'),
(111, 'App\\Models\\User_Accounts', 27, 'reset-token', '7ca7c48bee8e88bb1e9912aecf5b2123c1fb95b4271045550009cb6d6ac42b12', '[\"*\"]', NULL, NULL, '2025-07-14 21:05:34', '2025-07-14 21:05:34'),
(121, 'App\\Models\\VendorRegistration', 1, 'vendor-token', '8949cddddcaebfc1b5b55e896c73aca89a91e6691ca74e58299ce5c2d192f01a', '[\"*\"]', NULL, NULL, '2025-07-15 14:17:22', '2025-07-15 14:17:22'),
(124, 'App\\Models\\VendorRegistration', 11, 'vendor-token', '66a08f574b6ea9e8aa3d17cdd28b75474a1dbdd279046bc723cdff88c74f9242', '[\"*\"]', NULL, NULL, '2025-07-15 15:06:44', '2025-07-15 15:06:44'),
(126, 'App\\Models\\VendorRegistration', 11, 'vendor-token', 'f7b1481860b34900f8113b72ebbdefea44e218625ae379b4b596a180ebdf20be', '[\"*\"]', NULL, NULL, '2025-07-15 16:10:06', '2025-07-15 16:10:06'),
(127, 'App\\Models\\VendorRegistration', 11, 'vendor-token', 'c3424013ab4772dd492116617b28f64957a7c440edeca479223d1c8cf09cbda9', '[\"*\"]', NULL, NULL, '2025-07-15 16:11:46', '2025-07-15 16:11:46'),
(128, 'App\\Models\\User_Accounts', 1, 'vendor-token', '2f3d633f9a84a1619c2e23c4dde29b3c7a19ac27e25b07d0f2ca684fe28a2255', '[\"*\"]', '2025-07-15 16:34:39', NULL, '2025-07-15 16:34:22', '2025-07-15 16:34:39'),
(129, 'App\\Models\\User_Accounts', 29, 'vendor-token', '249a36937909aa82d24976d22e60bf9e570e7b1487426f017f2d34649f1032cb', '[\"*\"]', '2025-07-17 20:36:55', NULL, '2025-07-15 16:53:28', '2025-07-17 20:36:55'),
(130, 'App\\Models\\VendorRegistration', 13, 'VendorAuthToken', '5923d9a683255cf6f07791b057e528618c25f8ad5921cb580c4115fe647e04e8', '[\"*\"]', NULL, NULL, '2025-07-15 17:11:27', '2025-07-15 17:11:27'),
(131, 'App\\Models\\VendorRegistration', 14, 'VendorAuthToken', '84b8d921e7a096cdfd07a3784adda309f0fe3a399fdd7cb343ed18dc9514f149', '[\"*\"]', NULL, NULL, '2025-07-15 17:18:13', '2025-07-15 17:18:13'),
(132, 'App\\Models\\User_Accounts', 8, 'vendor-token', '9c631a2e0c4af4d5de2a2ab49b3a2ae60f992dd861093f0838597d338efc721f', '[\"*\"]', NULL, NULL, '2025-07-15 17:18:28', '2025-07-15 17:18:28'),
(133, 'App\\Models\\User_Accounts', 8, 'vendor-token', 'b1c45a0a7167714535a7ca96b10cf8374dbb42ffeba64f883a66972b53889a88', '[\"*\"]', '2025-07-15 21:20:04', NULL, '2025-07-15 17:25:55', '2025-07-15 21:20:04'),
(134, 'App\\Models\\User_Accounts', 1, 'vendor-token', 'a03dbfcd37565ef7642640b72615db2d600b9222345c79ebf7fe6c754f6f094f', '[\"*\"]', NULL, NULL, '2025-07-15 17:27:05', '2025-07-15 17:27:05'),
(135, 'App\\Models\\VendorRegistration', 15, 'VendorAuthToken', 'ea503073d081b941ac213260ea1f00ecf8284344f85fdfa23548ba34b71d17af', '[\"*\"]', NULL, NULL, '2025-07-15 17:31:49', '2025-07-15 17:31:49'),
(136, 'App\\Models\\VendorRegistration', 16, 'VendorAuthToken', 'bc7981d0352c1faf9a8a4ae8a0ecd94fc0b42687a3480fe9def45122c0462f36', '[\"*\"]', NULL, NULL, '2025-07-15 17:46:20', '2025-07-15 17:46:20'),
(137, 'App\\Models\\VendorRegistration', 17, 'VendorAuthToken', '0bf358a1175d008a46406189ca9609e4097b84edcb4b6b08e2f7f06ebfba4721', '[\"*\"]', NULL, NULL, '2025-07-15 17:49:47', '2025-07-15 17:49:47'),
(138, 'App\\Models\\VendorRegistration', 18, 'VendorAuthToken', 'ad68704478bdb03edf11e01cd469640b505959014ae6b9e4b2c5c7b95da16348', '[\"*\"]', '2025-07-15 18:01:49', NULL, '2025-07-15 18:01:16', '2025-07-15 18:01:49'),
(139, 'App\\Models\\VendorRegistration', 19, 'VendorAuthToken', '0e10e8e1dbd15b31a8b58929c9a331a5328053c07b4a4916754a3f8242bb7802', '[\"*\"]', NULL, NULL, '2025-07-15 18:50:43', '2025-07-15 18:50:43'),
(140, 'App\\Models\\VendorRegistration', 20, 'VendorAuthToken', '6b2f3fda5a1d48acf620ea530210b786a985e226c94bad0caa508501dbe21003', '[\"*\"]', '2025-07-15 18:53:30', NULL, '2025-07-15 18:53:16', '2025-07-15 18:53:30'),
(141, 'App\\Models\\User_Accounts', 8, 'vendor-token', 'd7bdc4fa8cb43ccfc64f8cbbba3fc86997d1bf0f2764afcab61ff05f137b8213', '[\"*\"]', '2025-07-15 19:05:34', NULL, '2025-07-15 19:04:38', '2025-07-15 19:05:34'),
(142, 'App\\Models\\User_Accounts', 8, 'vendor-token', '5bc59c0c01f45bab7ad46df438a7da9def3de7285b53c63fcc13caebea701b9f', '[\"*\"]', '2025-07-15 19:15:25', NULL, '2025-07-15 19:06:15', '2025-07-15 19:15:25'),
(143, 'App\\Models\\User_Accounts', 1, 'vendor-token', '81690cf3d7b416069e1bf1ab40b2a7c3f6ea536cb6b3c5c7c97cbd0df9b58531', '[\"*\"]', '2025-07-15 19:09:47', NULL, '2025-07-15 19:09:22', '2025-07-15 19:09:47'),
(144, 'App\\Models\\VendorRegistration', 21, 'VendorAuthToken', '63b993ec0510ca1f1bb057d54ec461ab732cc2e3468476a0441205f52a11f691', '[\"*\"]', '2025-07-15 19:53:43', NULL, '2025-07-15 19:53:27', '2025-07-15 19:53:43'),
(145, 'App\\Models\\VendorRegistration', 22, 'VendorAuthToken', '86334b23108323e1bf1a05afce4a89dc7d665d0d0e02fc47e4f1875b7d44f9b0', '[\"*\"]', '2025-07-15 20:58:22', NULL, '2025-07-15 20:57:55', '2025-07-15 20:58:22'),
(147, 'App\\Models\\VendorRegistration', 23, 'vendor-token', '6812b1c4c3531aaa66e7d48049833a90c0254000d9c53489a520775241d49a00', '[\"*\"]', '2025-07-18 19:46:26', NULL, '2025-07-15 22:05:39', '2025-07-18 19:46:26'),
(148, 'App\\Models\\VendorRegistration', 23, 'vendor-token', 'a99cc239bfc2226c82f9f0ad4560bd613703b49c45dc3315388e0e2c646ab83e', '[\"*\"]', NULL, NULL, '2025-07-16 15:34:01', '2025-07-16 15:34:01'),
(149, 'App\\Models\\User_Accounts', 8, 'vendor-token', '10ecb7863167cc83d04cd3a58c20f026dc0f5b878bed4dbdee42d2e53b6f9e5b', '[\"*\"]', '2025-07-17 19:56:08', NULL, '2025-07-17 19:51:03', '2025-07-17 19:56:08'),
(150, 'App\\Models\\User_Accounts', 8, 'vendor-token', '59f9f73b3e86e81c2799c2b299521a56bdf8758ecc3bfad25c20982b4618f06c', '[\"*\"]', '2025-07-17 20:50:09', NULL, '2025-07-17 20:08:58', '2025-07-17 20:50:09'),
(151, 'App\\Models\\User_Accounts', 29, 'vendor-token', '11bbe4d43e68ce5a7070dc6d48df5f58b50b713d21cf61ddb67a0afb761d7dc0', '[\"*\"]', '2025-07-17 22:56:57', NULL, '2025-07-17 20:38:54', '2025-07-17 22:56:57'),
(152, 'App\\Models\\User_Accounts', 8, 'vendor-token', 'de8746f0e6263d0d8cbfba04272d34eddd594843da0f97087debfdeb8739c935', '[\"*\"]', '2025-07-17 22:13:37', NULL, '2025-07-17 20:50:32', '2025-07-17 22:13:37'),
(153, 'App\\Models\\User_Accounts', 2, 'vendor-token', '9431c54c85a993f9e749e89bfeaf072cdfe148983a27056d03b069f83e6d3ffb', '[\"*\"]', '2025-07-17 20:58:29', NULL, '2025-07-17 20:57:59', '2025-07-17 20:58:29'),
(154, 'App\\Models\\VendorRegistration', 23, 'vendor-token', 'd4d4fbff2c4d5fca567464c5cbdd78366a351637a8585096715f37a0b8e99856', '[\"*\"]', '2025-07-18 14:27:01', NULL, '2025-07-17 21:49:25', '2025-07-18 14:27:01'),
(155, 'App\\Models\\User_Accounts', 3, 'vendor-token', '5b4c1b0b1c687b785c82c62321740f8ae88daf79336fe350a5f9768954fb7d9c', '[\"*\"]', '2025-07-17 22:35:45', NULL, '2025-07-17 22:35:21', '2025-07-17 22:35:45'),
(156, 'App\\Models\\User_Accounts', 29, 'vendor-token', '730b5a5c8b9d147e42b285889dd4e2d66814c742b58793d3d5bae48d034d92bb', '[\"*\"]', '2025-07-18 22:53:19', NULL, '2025-07-18 20:12:35', '2025-07-18 22:53:19'),
(157, 'App\\Models\\User_Accounts', 29, 'vendor-token', '7053e6e2dc089f07df5d2f6e0ddda118e7709b5fe60b4e43ca3df6c7a20fd042', '[\"*\"]', '2025-07-18 22:54:07', NULL, '2025-07-18 21:38:22', '2025-07-18 22:54:07');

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
(24, 7, 'Chicken', '1752733905.jpg', 'Chicken breast1', NULL, 1, 'kg', '11', 170.00, 120.00, '50', 'active', 'PDNBX5PC', '2025-07-17 15:44:42', '2025-07-17 16:09:39'),
(27, 7, 'Chicken', '1752734294.jpg', 'chiken brest', NULL, 33, 'kg', '12', 200.00, 150.00, '50', 'active', 'PD4KDJTX', '2025-07-17 16:08:14', '2025-07-17 16:08:14'),
(28, 7, 'Chicken', '1752735267.jpg', 'chicken 3', NULL, 1, 'kg', '33', 220.00, 150.00, '20', 'active', 'PDD3XB4Y', '2025-07-17 16:24:27', '2025-07-17 16:24:27'),
(29, 7, 'Chicken', '1752735267.jpg', 'chicken 3', NULL, 1, 'kg', '33', 220.00, 150.00, '20', 'active', 'PD9R8AZ6', '2025-07-17 16:24:27', '2025-07-17 16:24:27'),
(30, 7, 'Chicken', '1752736023.jpg', 'product23', NULL, 200, 'kg', '1', 200.00, 150.00, '50', 'active', 'PDL5W6BM', '2025-07-17 16:37:03', '2025-07-17 16:37:03');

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
  `updated_at` timestamp NULL DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `verify_status` varchar(255) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_accounts`
--

INSERT INTO `user_accounts` (`id`, `user_code`, `first_name`, `last_name`, `phone_number`, `password`, `referral_code`, `status`, `latitude`, `longitude`, `location`, `created_at`, `updated_at`, `otp`, `verify_status`) VALUES
(1, 'USR-K9M4QX  \n', 'rohit2', 'sharma2', '7017026233', '$2y$12$z02lpUdPuXxciGLm6W.bPeA3dkt2uoPkZQZwzEvwRx0sf9fmrp1yq', 'REF123', 'active', NULL, NULL, NULL, '2025-07-03 03:59:31', '2025-07-14 14:12:38', '927413', 'pending'),
(2, 'USR-T2ZL8P  \n', 'user2', 'click', '12345678901', '$2y$12$dYmqiequ22C7ojEpX2tSv.Klb9gISmVAqLvJRSHhQYfv/uRcnoeKe', 'REF123', 'active', NULL, NULL, NULL, '2025-07-07 01:00:40', '2025-07-07 01:00:40', NULL, 'pending'),
(3, 'USR-J7D3WC  \n', 'user2', 'click', '12345678902', '$2y$12$5k2.E4iO3kYqLLGrpNn8peIgsG8/Cd9yqlkpe68.4genM05/7HEEG', 'REF123', 'active', NULL, NULL, NULL, '2025-07-07 01:00:49', '2025-07-07 01:00:49', NULL, 'pending'),
(4, 'USR-X5NQ0A  \n', 'user2', 'click', '12345678903', '$2y$12$bKWPWMp575yvVLLqV4FjpeeIDEKaVry2fYJnzt1EQ4IcdDrz2ul8S', 'REF123', 'active', NULL, NULL, NULL, '2025-07-07 01:00:54', '2025-07-07 01:00:54', NULL, 'pending'),
(5, 'USR-M1V9ZE  \n', 'user2', 'click', '12345678904', '$2y$12$L42cZlrVwsBz3aWBLchqze99Aic0Ayopi87VwyABXSShd9GFcWIxe', 'REF123', 'active', NULL, NULL, NULL, '2025-07-07 01:00:59', '2025-07-07 01:00:59', NULL, 'pending'),
(6, 'USR-R8TYKU  \n', 'user2', 'click', '12345678905', '$2y$12$9vc5bBvQ7b0cCJjuk109tu3MQirQpZZCfBNLBAzATvlVqAwiIPste', 'REF123', 'inactive', NULL, NULL, 'Noida 63', '2025-07-07 01:01:04', '2025-07-10 18:50:43', NULL, 'pending'),
(7, 'USR-CKRGJY', 'rohit', 'sharma', '338982732', '$2y$12$UGiOP./6nlsgLxPYO6WZtuBlyevsVexOJS6C8zFMvpkQAqukDvkh2', NULL, 'active', NULL, NULL, NULL, '2025-07-10 19:19:52', '2025-07-10 19:19:52', NULL, 'pending'),
(8, 'USR-WQG6NQ', 'rohit', 'sharma', '9876543210', '$2y$12$aglpg.E9ayh0E2NqjU1mseng2bkvQRqzqYmulzbcdOPjOMrbsjsr.', NULL, 'active', NULL, NULL, NULL, '2025-07-10 19:25:47', '2025-07-17 20:09:40', NULL, 'pending'),
(9, 'USR-T6IRPV', 'rohit', 'sharma', '3389827372', '$2y$12$xsZA2JlQd/Y.ro3KkEf64ukrSEEovetaoPhhB7FF3yetf3lrrHYAG', NULL, 'active', NULL, NULL, NULL, '2025-07-10 19:52:14', '2025-07-10 19:52:14', NULL, 'pending'),
(10, 'USR-773QZE', 'Abhi', 'raj', '8914246325', '$2y$12$0ohe9Tjr6ReutFabuEAZs.FOQVLFc5InkH1wuNav6NS9D2MlLsiuu', NULL, 'active', NULL, NULL, NULL, '2025-07-10 20:09:04', '2025-07-10 20:09:04', NULL, 'pending'),
(11, 'USR-KLPHNO', 'Abhi', 'sharma', '8070605040', '$2y$12$eUyI9nrvw2VuW8fgzs9RiO.Ctw23tN2bXozmqYSZHWjUY7WW2st6u', NULL, 'active', NULL, NULL, NULL, '2025-07-10 20:14:13', '2025-07-10 20:14:13', NULL, 'pending'),
(12, 'USR-JRCGNB', 'Abhi', 'saxena', '7017978523', '$2y$12$7f9QxhVicYLxQPtowIEoBetF6LmMFAwxF19eCT0JaDDY9F23fgZ7.', NULL, 'active', NULL, NULL, NULL, '2025-07-10 20:23:01', '2025-07-10 20:23:01', NULL, 'pending'),
(13, 'USR-RZOJM4', 'Abhi', 'saxenaa', '7017978542', '$2y$12$TThQKxZJM.pkHs5ySapAWOjx/xapuAJQhy66D/bbkKFHHfFwCF3xm', NULL, 'active', NULL, NULL, NULL, '2025-07-10 20:24:03', '2025-07-10 20:24:03', NULL, 'pending'),
(14, 'USR-L7MD1O', 'Abhi', 'saxenaa', '7017412356', '$2y$12$OtVISvFOBbuiRs6m6.kVxeTmSDUIwCsLgGu6vsM80M0vDc88XdeWG', NULL, 'active', NULL, NULL, NULL, '2025-07-10 20:28:32', '2025-07-10 20:28:32', NULL, 'pending'),
(15, 'USR-KBGOHM', 'abhi', 'ray', '7096231425', '$2y$12$Go.9rLitUQSEPi.Wh.fDXufiZ1QHlpvWHQ/l88HWOst2rRNRTCiCu', NULL, 'inactive', NULL, NULL, NULL, '2025-07-10 21:06:17', '2025-07-10 21:25:20', NULL, 'pending'),
(16, 'USR-N5JNT1', 'abhi', 'saxena', '7017979914', '$2y$12$MVxHHCUzSIE012zvIbIWVOMc5/yQ7Knk/r4YFWdQI/dH6/.JApcCS', NULL, 'active', NULL, NULL, NULL, '2025-07-10 22:31:03', '2025-07-10 22:31:03', NULL, 'pending'),
(17, 'USR-TZ4U6E', 'raj', 'saxena', '8090423685', '$2y$12$bKNCgyVPecUYjLafdv9XNeyCxX3rFCN4Rg3qbfSsqQfzvrneYMffS', NULL, 'active', NULL, NULL, NULL, '2025-07-10 22:39:55', '2025-07-10 22:39:55', NULL, 'pending'),
(18, 'USR-UX8DOD', 'userflow', 'broker', '434434424', '$2y$12$lPR4WPr8MMFciz/FEbGNC.UoAvobUXMR.OmCCt8AhUZwz49oncNOa', NULL, 'active', NULL, NULL, NULL, '2025-07-10 22:49:04', '2025-07-10 22:49:04', NULL, 'pending'),
(19, 'USR-VTFIHZ', 'userflow', 'broker', '1232234', '$2y$12$jwKQkO8oZavjVtfQCU032OECQailBWNBNP3wD43QfXvDsk.Mnhqee', NULL, 'active', NULL, NULL, NULL, '2025-07-11 03:32:25', '2025-07-11 03:37:28', NULL, 'verified'),
(20, 'USR-5SX8NF', 'rahit', 'raj', '8859712381', '$2y$12$EAXG42jAy6us7QW6EY/eSO9Cyv/dBDHlz8NTTE6XpkxR1iGJoYlvW', NULL, 'active', NULL, NULL, NULL, '2025-07-11 15:38:19', '2025-07-11 15:38:19', '6051', 'pending'),
(21, 'USR-SD9KIT', 'rohit', 'rawat', '9389890262', '$2y$12$9cLUa9uTWzlysAvr34vYmuY4CrcxpC.DhR8RYsww2PCut3.jRtSWe', NULL, 'active', NULL, NULL, NULL, '2025-07-11 15:39:03', '2025-07-11 15:39:03', '7458', 'pending'),
(22, 'USR-OTYWTE', 'Abhishek', 'Sharma', '9676543210', '$2y$12$CGkKmKz8trTajVjt5iYxr.TZe87iSQ8KBVSItAruRD2UzfCxSKs6C', NULL, 'active', NULL, NULL, NULL, '2025-07-11 16:30:47', '2025-07-11 16:30:47', '9869', 'pending'),
(23, 'USR-SBTVIH', 'Abhishek', 'Sharma', '9666543210', '$2y$12$KfahfVhlGchHPcOOspSkEuG9x7btTV.qo1jSI/L6fZEKZlyovwVDC', NULL, 'active', NULL, NULL, NULL, '2025-07-11 16:31:21', '2025-07-11 16:31:21', '6114', 'pending'),
(24, 'USR-FCLZOQ', 'John', 'Doe', '9876543211', '$2y$12$og/UgI/IQ7wYQr1Ay2rU/.k1vVHOXtlvavAD/mAfr1MAEpDoZrpW6', 'REF123', 'active', NULL, NULL, NULL, '2025-07-14 14:33:44', '2025-07-14 14:34:43', NULL, 'verified'),
(25, 'USR-6OSOXF', 'Rohit', 'katri', '8090692365', '$2y$12$URB9qI9o7PH8YDJ/7dIhiuIle9yON9ZhGfZ1JRySAlE6taRHQ1uIe', NULL, 'active', NULL, NULL, NULL, '2025-07-14 15:09:42', '2025-07-14 15:09:42', '6173', 'pending'),
(26, 'USR-MH6ABD', 'jay', 'raj', '8090236895', '$2y$12$Y9O7dk7mrU0MbDuYNWLIHuWr/mO57kmKBrR6HdWB8KBJbh.b4GweG', NULL, 'active', NULL, NULL, NULL, '2025-07-14 15:17:36', '2025-07-14 15:17:36', '4285', 'pending'),
(27, 'USR-N7CX7P', 'John', 'Doe', '9876543111', '$2y$12$LZTZkHeC8US9Id7pzdyPzeTzfFn4v59WZwCkSzR15YitnCDgV1NCO', 'REF123', 'active', NULL, NULL, NULL, '2025-07-14 15:22:18', '2025-07-14 21:05:34', '9456', 'verified'),
(28, 'USR-KI0DEF', 'rohit', 'khan', '7080901236', '$2y$12$OItuopLecn/ueQD70dpZEeV.MazqRJWUQXp/aqLEBL0XuNCekClea', NULL, 'active', NULL, NULL, NULL, '2025-07-14 15:24:47', '2025-07-14 15:24:47', '9128', 'pending'),
(29, 'USR-I7LKOS', 'yash', 'sharma', '8090706398', '$2y$12$.Mk0SM6zEFVEbDkq4sIkEuuDKxCS2zONT4AaKJQjgPZpiaa37xJsm', NULL, 'active', NULL, NULL, NULL, '2025-07-14 15:35:57', '2025-07-18 14:55:14', NULL, 'verified');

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
(1, 8, 'B-504', '2st Floor', 'Near City Mall', 'home', '7017979914', '123 Maple Street, Green View Apartments', 'Mumbai', 'Maharashtra', '400001', 'India', 19.0760000, 19.0760000, 'active', '2025-07-17 21:04:13', '2025-07-17 22:13:37'),
(2, 29, 'D504', '5 floor', 'near city mall noida', 'home', '8090706050', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', '2025-07-17 22:08:52', '2025-07-17 22:56:57'),
(3, 3, 'B-504', '2st Floor', 'Near City Mall', 'home', '7017979914', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'active', '2025-07-17 22:35:45', '2025-07-17 22:35:45');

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
(1, 23, 27, 6, '2025-07-17 17:21:56', '2025-07-17 17:37:10'),
(2, 23, 24, 4, '2025-07-17 17:37:43', '2025-07-17 17:37:43'),
(3, 23, 28, 5, '2025-07-17 17:37:59', '2025-07-17 17:37:59');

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
(1, 'Amit', 'sharm', '9876543200', NULL, 'pending', '$2y$12$aBKt01ven/IuvKljqIFYOOJNY/VfTT/IvU6qdFHw2guA8LMxkW0S.', 'Fresh Mart', 'Ravi Sharma', '123 Main Street, Delhi', '110011', 'FSSAI1234567', 'ABCDE1234FS', NULL, NULL, '2025-07-02 02:01:06', '2025-07-08 04:26:31', 'verify', 'active', 'available', 'pending', 'SHOP-9132\n'),
(4, 'yash', 'hello', '123456', NULL, 'pending', '$2y$12$NhLbSc3UWhEiUCxlmX8VROPlmU7TMd9j15KoOCrhSNLwRIIDO5BqG', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-03 01:17:11', '2025-07-03 23:49:26', 'reject', 'inactive', 'available', 'pending', 'SHOP-FF82\n'),
(5, 'Amit', 'Sharma', '98765210', NULL, 'pending', '$2y$12$mdsWCOYoLZQFTQy2lXW1euRiSySNMQ7BJQ4E7hH2DtCkKFH6q5oXm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-11 16:44:35', '2025-07-11 16:44:35', 'reject', 'inactive', 'available', 'pending', NULL),
(6, 'John', 'Doe', '9876543210', NULL, 'pending', '$2y$12$Kkn9dQKSpOb1qj7eVREmEOQ265zOuu9e8/B1yOp6rv4ga7seF2ihG', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-13 21:06:46', '2025-07-13 21:06:46', 'reject', 'inactive', 'available', 'pending', NULL),
(7, 'abhi', 'saxena', '7017979914', NULL, 'pending', '$2y$12$TCJ5XwiSoPYPgLO4HFdW4en1S41sEEmgKnyJcHMNorxz/72Gw1n96', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-13 23:13:10', '2025-07-13 23:13:10', 'reject', 'inactive', 'available', 'pending', NULL),
(8, 'abhi', 'saxena', '7017979984', NULL, 'pending', '$2y$12$ULti2ey1Zyy4ZNwrn1OZmeVlfJJZ8X74rORW/LpV1W2GnxbfWtPna', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-13 23:14:19', '2025-07-13 23:14:19', 'reject', 'inactive', 'available', 'pending', NULL),
(9, 'utkrash', 'raj', '8880423827', NULL, 'pending', '$2y$12$SCjb01sJadbP3Y66rLX9eeIGLDL58KloZeAYFk4HBtMH86IWw2wi.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-13 23:17:04', '2025-07-13 23:17:04', 'reject', 'inactive', 'available', 'pending', NULL),
(10, 'utkar', 'tag', '8089253689', NULL, 'pending', '$2y$12$pMob.FRJ/BH0r7cDTrPwR.1vv6IP.zLJ3a4zqYaHN3JXDIbwyObcK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-13 23:19:19', '2025-07-13 23:19:19', 'reject', 'inactive', 'available', 'pending', NULL),
(18, 'ksjdljf', 'sdfsdf', '3423223', NULL, 'verify', '$2y$12$AoiGq5UntOxo9rI4pThNQ.xTHV3JYRqE5RY7CHVq00uKYI3NXeFBy', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-15 18:01:16', '2025-07-15 18:01:49', 'reject', 'inactive', 'available', 'pending', NULL),
(23, 'Eren', 'Yeager', '8342046227', NULL, 'verify', '$2y$12$zcYXjEyZCQ8fbmeAL3P0WenSDnPcqT7WxgwRNfXp.Sb4rgd36Jm2m', 'Chop Chop', 'Eren', NULL, '201302', 'FSSAI12345', 'CGHFL1234J', 'shop_photos/XeeznAjFWELbslhl7W4bdYtMfZasWa7wTJ5NrZGB.jpg', 'food_license_photos/3WXrMLfJBjySIuKzbh43piPJvexWqGFi18mDEKOj.jpg', '2025-07-15 21:02:05', '2025-07-18 19:46:05', 'verify', 'active', 'unavailable', 'pending', 'VNDR-00019');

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
  ADD UNIQUE KEY `rider_registration_email_unique` (`email`),
  ADD UNIQUE KEY `rider_registration_rider_code_unique` (`rider_code`);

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `order_status_logs`
--
ALTER TABLE `order_status_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=158;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `rider_bank_details`
--
ALTER TABLE `rider_bank_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rider_registration`
--
ALTER TABLE `rider_registration`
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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `user_accounts`
--
ALTER TABLE `user_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vendor_addresses`
--
ALTER TABLE `vendor_addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vendor_bank_details`
--
ALTER TABLE `vendor_bank_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `vendor_inventories`
--
ALTER TABLE `vendor_inventories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vendor_registration`
--
ALTER TABLE `vendor_registration`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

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
-- Constraints for table `rider_bank_details`
--
ALTER TABLE `rider_bank_details`
  ADD CONSTRAINT `rider_bank_details_rider_id_foreign` FOREIGN KEY (`rider_id`) REFERENCES `rider_registration` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `vendor_inventories`
--
ALTER TABLE `vendor_inventories`
  ADD CONSTRAINT `vendor_inventories_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vendor_inventories_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendor_registration` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
