-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2026 at 05:10 PM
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
-- Database: `beauty_salon`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `stylist_id` bigint(20) UNSIGNED NOT NULL,
  `time_slot_id` bigint(20) UNSIGNED NOT NULL,
  `service_type` enum('at_home','at_salon') NOT NULL,
  `status` enum('pending','approved','completed','cancelled') NOT NULL DEFAULT 'pending',
  `address` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `service_price` decimal(8,2) NOT NULL,
  `booking_fee` decimal(8,2) NOT NULL DEFAULT 100.00,
  `appointment_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `service_id`, `stylist_id`, `time_slot_id`, `service_type`, `status`, `address`, `notes`, `service_price`, `booking_fee`, `appointment_date`, `created_at`, `updated_at`) VALUES
(1, 2, 9, 1, 292, 'at_salon', 'cancelled', NULL, NULL, 3000.00, 100.00, '2026-05-12 05:09:51', '2026-05-07 01:48:02', '2026-05-12 00:09:51'),
(2, 2, 4, 1, 291, 'at_salon', 'completed', NULL, NULL, 5000.00, 100.00, '2026-05-10 12:22:18', '2026-05-07 01:50:45', '2026-05-10 07:22:18'),
(3, 3, 2, 3, 20, 'at_salon', 'cancelled', NULL, NULL, 3000.00, 100.00, '2026-05-07 14:49:03', '2026-05-07 01:57:42', '2026-05-07 09:49:03'),
(4, 2, 2, 2, 180, 'at_salon', 'cancelled', NULL, NULL, 3000.00, 100.00, '2026-05-07 14:48:22', '2026-05-07 09:46:17', '2026-05-07 09:48:22'),
(5, 2, 3, 1, 26, 'at_salon', 'approved', NULL, NULL, 2500.00, 100.00, '2026-05-07 14:48:10', '2026-05-07 09:47:32', '2026-05-07 09:48:10'),
(6, 2, 59, 3, 213, 'at_salon', 'pending', NULL, NULL, 500.00, 100.00, '2026-05-16 09:00:00', '2026-05-09 22:22:58', '2026-05-09 22:22:58'),
(7, 2, 14, 3, 188, 'at_salon', 'completed', NULL, NULL, 4000.00, 100.00, '2026-05-10 12:22:42', '2026-05-10 07:20:30', '2026-05-10 07:22:42'),
(8, 2, 28, 3, 164, 'at_salon', 'approved', NULL, NULL, 2000.00, 100.00, '2026-05-11 04:12:55', '2026-05-10 23:11:17', '2026-05-10 23:12:55'),
(9, 2, 3, 2, 300, 'at_salon', 'approved', NULL, NULL, 2500.00, 100.00, '2026-05-11 05:20:24', '2026-05-11 00:05:23', '2026-05-11 00:20:24'),
(10, 2, 60, 3, 332, 'at_salon', 'approved', NULL, NULL, 1500.00, 100.00, '2026-05-11 05:40:38', '2026-05-11 00:39:26', '2026-05-11 00:40:38'),
(11, 2, 13, 1, 293, 'at_salon', 'pending', NULL, NULL, 6000.00, 100.00, '2026-05-21 09:00:00', '2026-05-12 00:09:08', '2026-05-12 00:09:08');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `attempts` smallint(5) UNSIGNED NOT NULL,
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
(4, '2026_05_03_160056_create_service_categories_table', 1),
(5, '2026_05_03_160103_create_services_table', 1),
(6, '2026_05_03_160117_create_stylists_table', 1),
(7, '2026_05_03_160130_create_time_slots_table', 1),
(8, '2026_05_03_160138_create_appointments_table', 1),
(9, '2026_05_03_160144_create_payments_table', 1),
(10, '2026_05_05_041727_create_password_reset_tokens_table', 1);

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
  `appointment_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `stripe_payment_id` varchar(255) NOT NULL,
  `stripe_payment_intent` varchar(255) DEFAULT NULL,
  `amount` decimal(8,2) NOT NULL,
  `currency` varchar(255) NOT NULL DEFAULT 'PKR',
  `status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `appointment_id`, `user_id`, `stripe_payment_id`, `stripe_payment_intent`, `amount`, `currency`, `status`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'pi_3TULiwDbrBbfopzm3W6U5tHk', 'pi_3TULiwDbrBbfopzm3W6U5tHk_secret_PbMABe69WHE1nacT3MBnzdljX', 100.00, 'PKR', 'paid', '2026-05-07 01:48:02', '2026-05-07 01:48:02', '2026-05-07 01:48:02'),
(2, 2, 2, 'pi_3TULliDbrBbfopzm1y9PClHV', 'pi_3TULliDbrBbfopzm1y9PClHV_secret_ScD6HNqMTnIai48qhUisP8rRh', 100.00, 'PKR', 'paid', '2026-05-07 01:50:45', '2026-05-07 01:50:45', '2026-05-07 01:50:45'),
(3, 3, 3, 'pi_3TULsQDbrBbfopzm2sb8quoT', 'pi_3TULsQDbrBbfopzm2sb8quoT_secret_6k0GYnBfUpmFgBGL46che13qm', 100.00, 'PKR', 'paid', '2026-05-07 01:57:42', '2026-05-07 01:57:42', '2026-05-07 01:57:42'),
(4, 4, 2, 'pi_3TUTBkDbrBbfopzm3hmXqxKK', 'pi_3TUTBkDbrBbfopzm3hmXqxKK_secret_i7Ot2FSF6z2kmNkpwc6S89RDE', 100.00, 'PKR', 'paid', '2026-05-07 09:46:17', '2026-05-07 09:46:17', '2026-05-07 09:46:17'),
(5, 5, 2, 'pi_3TUTD7DbrBbfopzm0GT6j8RL', 'pi_3TUTD7DbrBbfopzm0GT6j8RL_secret_VhqwXKNx8G3zCbbOEwuthh9TN', 100.00, 'PKR', 'paid', '2026-05-07 09:47:32', '2026-05-07 09:47:32', '2026-05-07 09:47:32'),
(6, 6, 2, 'pi_3TVNx7DbrBbfopzm3VxL3f19', 'pi_3TVNx7DbrBbfopzm3VxL3f19_secret_bYBw1Jp17dq2NHSbmvXhdZI6B', 100.00, 'PKR', 'paid', '2026-05-09 22:22:58', '2026-05-09 22:22:58', '2026-05-09 22:22:58'),
(7, 7, 2, 'pi_3TVWL6DbrBbfopzm0BmlQ4Tr', 'pi_3TVWL6DbrBbfopzm0BmlQ4Tr_secret_vihDm2y3ifcM6ygVjKXNi2OYe', 100.00, 'PKR', 'paid', '2026-05-10 07:20:30', '2026-05-10 07:20:30', '2026-05-10 07:20:30'),
(8, 8, 2, 'pi_3TVlBYDbrBbfopzm0D4u3DPy', 'pi_3TVlBYDbrBbfopzm0D4u3DPy_secret_Z6WuKLxWg3xDRZ1TjQIgWKzET', 100.00, 'PKR', 'paid', '2026-05-10 23:11:17', '2026-05-10 23:11:17', '2026-05-10 23:11:17'),
(9, 9, 2, 'pi_3TVm1vDbrBbfopzm309iWP1c', 'pi_3TVm1vDbrBbfopzm309iWP1c_secret_zHXVnxMFPJt4FwYSnS2UeP8dH', 100.00, 'PKR', 'paid', '2026-05-11 00:05:23', '2026-05-11 00:05:23', '2026-05-11 00:05:23'),
(10, 10, 2, 'pi_3TVmYsDbrBbfopzm0rChSDow', 'pi_3TVmYsDbrBbfopzm0rChSDow_secret_xYQrxnIPewb7Ux2F7GgyH9lQs', 100.00, 'PKR', 'paid', '2026-05-11 00:39:26', '2026-05-11 00:39:26', '2026-05-11 00:39:26'),
(11, 11, 2, 'pi_3TW8YqDbrBbfopzm0Buw4O4q', 'pi_3TW8YqDbrBbfopzm0Buw4O4q_secret_yP9rM2tZp6wUmfIznfsQW7Chb', 100.00, 'PKR', 'paid', '2026-05-12 00:09:08', '2026-05-12 00:09:08', '2026-05-12 00:09:08');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `at_salon_price` decimal(8,2) NOT NULL,
  `at_home_price` decimal(8,2) NOT NULL,
  `duration_minutes` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `category_id`, `name`, `slug`, `description`, `at_salon_price`, `at_home_price`, `duration_minutes`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Hair Cut & Style', 'hair-cut-style-1', 'Professional haircut', 1500.00, 2000.00, 60, 'services/vwCnNl9IabzMXjrgSlCTLuUOtoXh0BivRLHNmbKw.jpg', 1, '2026-05-06 23:26:27', '2026-05-10 07:05:00'),
(2, 1, 'Hair Color', 'hair-color-2', 'Hair coloring service', 3000.00, 4000.00, 120, 'services/AyespZufC1VfIUWgwCvsnnsIa7wtdBwy090PEZoo.jpg', 1, '2026-05-06 23:26:27', '2026-05-10 07:05:12'),
(3, 1, 'Hair Treatment', 'hair-treatment-3', 'Hair treatment', 2500.00, 3500.00, 90, 'services/3DRLGCazJSsbYWUu7zScHpeotbOogMTjmg2jXPjI.jpg', 1, '2026-05-06 23:26:27', '2026-05-10 07:05:31'),
(4, 1, 'Bridal Hair Styling', 'bridal-hair-styling-4', 'Bridal hair styling', 5000.00, 7000.00, 120, 'services/pp17xOMlfsQMKVHVbHu1IjFg5rZhk6yCeEfsiCkU.jpg', 1, '2026-05-06 23:26:27', '2026-05-10 07:05:49'),
(6, 1, 'Hair Highlights', 'hair-highlights-6', 'Hair highlights', 4000.00, 5500.00, 150, 'services/1J2IFev99zjhJlhfGzRZ3d2sQQDBphRk57IofCiX.jpg', 1, '2026-05-06 23:26:27', '2026-05-10 07:06:11'),
(7, 1, 'Blow Dry', 'blow-dry-7', 'Blow dry styling', 800.00, 1200.00, 45, 'services/Hq9aqC6tv7pRo5THZGoLcIu3EHiTiNaZ4sZkEqUF.jpg', 1, '2026-05-06 23:26:27', '2026-05-10 07:12:53'),
(9, 2, 'Party Makeup', 'party-makeup-9', 'Glamorous party makeup look', 3000.00, 4000.00, 60, 'services/VSmMFsFMV6nIjyIwVvKv9jWnkyHAWh6Q0Tdza44U.jpg', 1, '2026-05-06 23:26:27', '2026-05-07 00:52:17'),
(12, 2, 'Simple Makeup', 'simple-makeup-12', 'Natural everyday makeup look', 1500.00, 2000.00, 45, 'services/qHrbin5dDz5olaF1WVokZTECKdFyH6W0bQJaqeQ9.jpg', 1, '2026-05-06 23:26:27', '2026-05-07 01:36:53'),
(13, 2, 'HD Makeup', 'hd-makeup-13', 'High definition flawless makeup', 6000.00, 8000.00, 90, 'services/TeTq3Utk7qOu3ZT8eENjkyoWRH7bPXSWtDSMqoKA.jpg', 1, '2026-05-06 23:26:27', '2026-05-08 05:24:13'),
(14, 2, 'Mehndi Makeup', 'mehndi-makeup-14', 'Colorful bridal mehndi look', 4000.00, 5500.00, 75, 'services/bbix27Yjio4dniYVeWd3O60tfFzdPorKSyDeyEXi.jpg', 1, '2026-05-06 23:26:27', '2026-05-10 07:14:23'),
(16, 2, 'Airbrush Makeup', 'airbrush-makeup-16', 'Professional airbrush makeup', 9000.00, 12000.00, 120, 'services/g8mMOylLsNdUfRdxMiEQJV0k1sTJC1I6ziv1m57X.jpg', 1, '2026-05-06 23:26:27', '2026-05-07 01:38:27'),
(17, 3, 'Basic Facial', 'basic-facial-17', 'Cleansing facial', 1500.00, 2000.00, 60, 'services/F0Ce3cmIbHNPcR2gDZgpGkU76n3CdexFMfLO9pPk.jpg', 1, '2026-05-06 23:26:27', '2026-05-10 07:01:40'),
(18, 3, 'Gold Facial', 'gold-facial-18', 'Luxury gold facial', 3000.00, 4000.00, 75, 'services/jen2JGHKyqKv2XXCBayoiHZZifAB2ehdRxXyi1hm.jpg', 1, '2026-05-06 23:26:27', '2026-05-09 22:15:09'),
(19, 3, 'Whitening Facial', 'whitening-facial-19', 'Brightening facial', 2500.00, 3500.00, 60, 'services/LBKxfKPkSXhr60H0e6VpR5RCvlML1UIJtpq4ieE6.jpg', 1, '2026-05-06 23:26:27', '2026-05-10 07:01:15'),
(21, 3, 'AntiAging Facial', 'antiaging-facial-21', 'Anti-aging treatment', 3500.00, 4500.00, 75, 'services/rLoQhxpv1edOU7aNxsQAHZiOILqfdNCWf6Ls3W3s.jpg', 1, '2026-05-06 23:26:27', '2026-05-10 07:01:04'),
(22, 3, 'Bleach', 'bleach-22', 'Full face bleach', 800.00, 1200.00, 30, 'services/Bko63MvO52piuS49D1cwdsOzx8h6ixaFLl16UFep.jpg', 1, '2026-05-06 23:26:27', '2026-05-09 22:14:42'),
(23, 3, 'Cleanup', 'cleanup-23', 'Skin cleanup', 600.00, 1000.00, 30, 'services/oYcEqJWs838mJY7CxZj0R8XINVNPge1cCUkQgfI6.jpg', 1, '2026-05-06 23:26:27', '2026-05-10 07:17:24'),
(25, 4, 'Manicure', 'manicure-25', 'Complete manicure service', 800.00, 1200.00, 45, 'services/WUt1eWeIUDGX5gGXEigHeVmkGhdSpVfTGq6lxYm6.jpg', 1, '2026-05-06 23:26:28', '2026-05-10 07:02:46'),
(26, 4, 'Pedicure', 'pedicure-26', 'Complete pedicure service', 1000.00, 1500.00, 60, 'services/bMRvAGjd5iciSRiJ87RJyuGRaaOmAY3aaVDACCmP.jpg', 1, '2026-05-06 23:26:28', '2026-05-10 07:02:56'),
(27, 4, 'Nail Art', 'nail-art-27', 'Creative nail art designs', 1500.00, 2000.00, 60, 'services/nxTuYG0CDraXVLBLAArAC63jtkEpja6o7hxqpyQn.jpg', 1, '2026-05-06 23:26:28', '2026-05-06 23:34:04'),
(28, 4, 'Gel Nails', 'gel-nails-28', 'Long lasting gel nail application', 2000.00, 2500.00, 75, 'services/vjrl6eD7elBpjGfeW8esZHdGumG2dR6tpktJ8zcw.jpg', 1, '2026-05-06 23:26:28', '2026-05-06 23:34:15'),
(29, 4, 'Nail Extensions', 'nail-extensions-29', 'Acrylic nail extensions', 2500.00, 3000.00, 90, 'services/qUG5q4IVmpMaZrJdusJFngCSu1B0ujPXqCVgtOmH.jpg', 1, '2026-05-06 23:26:28', '2026-05-06 23:38:59'),
(32, 4, 'Nail Polish', 'nail-polish-32', 'Simple nail paint application', 300.00, 500.00, 15, 'services/G9kcIZRlBL54mfNYTXNdeW811hETtnZ3HXfGWYDD.jpg', 1, '2026-05-06 23:26:28', '2026-05-07 00:19:11'),
(33, 5, 'Basic Bridal Package', 'basic-bridal-package-33', 'Bridal makeup', 15000.00, 20000.00, 240, 'services/9ltKqF8B7kgCoB8TGWqsVQSMKLbgt5vmigdGwPMZ.jpg', 1, '2026-05-06 23:26:28', '2026-05-09 22:11:49'),
(34, 5, 'Premium Bridal Package', 'premium-bridal-package-34', 'Makeup+Hair+Mehndi', 25000.00, 35000.00, 300, 'services/a5tYGfQADA23lYtafmhmK9JXPCuuAyMPrlLuknBP.jpg', 1, '2026-05-06 23:26:28', '2026-05-09 22:12:17'),
(35, 5, 'Barat Package', 'barat-package-35', 'Complete Barat day grooming', 12000.00, 18000.00, 180, 'services/EPxQfxI18ZHQPwzbC1Ut5fshXcVIcg80aE8us45E.jpg', 1, '2026-05-06 23:26:28', '2026-05-10 07:04:23'),
(36, 5, 'Walima Package', 'walima-package-36', 'Complete Walima package', 10000.00, 15000.00, 150, 'services/8ocZYNecGcaIR76g0rfdH9HvAhiXuyMDhCgVQjhD.jpg', 1, '2026-05-06 23:26:28', '2026-05-10 07:10:26'),
(39, 5, 'Complete Bridal Package', 'complete-bridal-package-39', 'Bridal package', 45000.00, 60000.00, 480, 'services/9LtXmtuKzOOzymyaA2kz4WYWJd6M2Oa8yAbPRtA9.jpg', 1, '2026-05-06 23:26:28', '2026-05-10 07:17:05'),
(41, 6, 'Bridal Mehndi', 'bridal-mehndi-41', 'Full Arms bridal mehndi', 5000.00, 7000.00, 180, 'services/4HfzJP7iZXWbx3c34ccG46TVHiZH5E74auZOJ07m.jpg', 1, '2026-05-06 23:26:28', '2026-05-10 07:11:30'),
(42, 6, 'Party Mehndi', 'party-mehndi-42', 'Beautiful party mehndi design', 1500.00, 2000.00, 60, 'services/KkMjNENapOzssk6yi7uqdsGNCryaHX7ptOmTUSE6.jpg', 1, '2026-05-06 23:26:28', '2026-05-07 00:27:27'),
(43, 6, 'Simple Mehndi', 'simple-mehndi-43', 'Simple everyday mehndi design', 800.00, 1200.00, 30, 'services/51JURWxfSDLkhOWQ6DEXJLkXEkZaDFMbfSN2S1Cd.jpg', 1, '2026-05-06 23:26:28', '2026-05-07 00:27:47'),
(44, 6, 'Arabic Mehndi', 'arabic-mehndi-44', 'Modern Arabic style mehndi', 2000.00, 3000.00, 90, 'services/cuxPptUM1B10O3Wl7eLnyRAKXbS46BlTCbvbnJ2p.jpg', 1, '2026-05-06 23:26:28', '2026-05-09 22:16:43'),
(45, 6, 'Glitter Mehndi', 'glitter-mehndi-45', 'Glitter and stone mehndi design', 2500.00, 3500.00, 90, 'services/6AnXT0xyEUKqlzXL3B5Nw5Oa5mB1JNwIVOsJOK76.jpg', 1, '2026-05-06 23:26:28', '2026-05-07 00:28:16'),
(46, 6, 'Finger Mehndi', 'finger-mehndi-46', 'Trendy finger mehndi only', 500.00, 800.00, 15, 'services/MLKlCzrDvEISexXDBhSkGKtDelUSOoKt7h4195Ou.jpg', 1, '2026-05-06 23:26:28', '2026-05-07 00:28:35'),
(50, 7, 'Threading Face', 'threading-face-50', 'Complete face threading', 300.00, 500.00, 15, 'services/l9tqUbDcbbsduBDuuExxvKq6hFuxndwN8KEdFn8A.jpg', 1, '2026-05-06 23:26:28', '2026-05-07 00:30:01'),
(51, 7, 'Eyebrow Threading', 'eyebrow-threading-51', 'Eyebrow shaping', 150.00, 250.00, 15, 'services/pGjZWgPPf8j0bbX9rfx4x47kpKBUt1iXplqubeLq.jpg', 1, '2026-05-06 23:26:28', '2026-05-10 07:11:56'),
(52, 7, 'Upper Lip Threading', 'upper-lip-threading-52', 'UpperLip Threading', 100.00, 200.00, 15, 'services/uAv2HXAqJFnAn4YV6Cc6cC0DW6TwVKrhAVwlUe9A.jpg', 1, '2026-05-06 23:26:28', '2026-05-10 07:12:26'),
(53, 7, 'Half Arm Waxing', 'half-arm-waxing-53', 'Half arm waxing service', 600.00, 900.00, 30, 'services/GbyLlEYrgAVOkjfcPXn1ZzUG2Xk8l0XOK5KnQTRb.jpg', 1, '2026-05-06 23:26:28', '2026-05-07 00:32:11'),
(54, 7, 'Full Arm Waxing', 'full-arm-waxing-54', 'Complete arm waxing', 1000.00, 1500.00, 30, 'services/PzMKO2wKhf7GEuiNpPFuqPfGvLkO5klQNbpShCAr.jpg', 1, '2026-05-06 23:26:28', '2026-05-07 00:32:26'),
(55, 7, 'Leg Waxing', 'leg-waxing-55', 'Full leg waxing service', 1200.00, 1800.00, 45, 'services/SNC7SZ2Mnd4L8mWgba1oqb1djWSqt5XF6ZkkZcT9.jpg', 1, '2026-05-06 23:26:28', '2026-05-07 00:32:43'),
(57, 8, 'Eye Makeup', 'eye-makeup-57', 'Beautiful eye makeup look', 1000.00, 1500.00, 30, 'services/18WpnYovAgfeSiEgucW2eeW3GrpV37tfYQbd4EFD.jpg', 1, '2026-05-06 23:26:28', '2026-05-07 00:36:26'),
(58, 8, 'Eyelash Extension', 'eyelash-extension-58', 'Natural looking lash extensions', 3000.00, 4000.00, 90, 'services/NmGLNYz2FVHXnKPoclCHi75LgR5YOFs10ryJszAE.jpg', 1, '2026-05-06 23:26:28', '2026-05-07 00:35:08'),
(59, 8, 'Eyebrow Tinting', 'eyebrow-tinting-59', 'Eyebrow color tinting service', 500.00, 800.00, 15, 'services/yDSzlTg4a43VH0lS3sb2m2u5Dqme4ymJLTRuIlBY.jpg', 1, '2026-05-06 23:26:28', '2026-05-07 00:35:28'),
(60, 8, 'Smokey Eye Makeup', 'smokey-eye-makeup-60', 'Smokey eye look', 1500.00, 2000.00, 45, 'services/NBL743TGE7dFcRAAUWF2QCmgoqkp8n6SryCEh6uL.jpg', 1, '2026-05-06 23:26:28', '2026-05-10 07:16:46'),
(61, 8, 'Eyebrow Shaping', 'eyebrow-shaping-61', 'Perfect eyebrow shaping design', 400.00, 600.00, 15, 'services/2MZ6RP8RWMFKdCwsr3eILA9rLrj6H5f7V3mpbtMI.jpg', 1, '2026-05-06 23:26:28', '2026-05-07 00:36:53'),
(62, 8, 'Lash Lift', 'lash-lift-62', 'Natural lash lifting treatment', 2000.00, 2500.00, 60, 'services/9YwjJPsGOWP5wKXzk7hMUId64gqZuSQKxuCzZPrI.jpg', 1, '2026-05-06 23:26:28', '2026-05-07 00:37:33'),
(65, 2, 'Mayun Package', 'mayun-package-65', 'Mayun ceremony package', 5000.00, 7000.00, 45, 'services/4H5L09N4AfnBEfmfL13wewIIPoFkLQPDeBwevnRZ.jpg', 1, '2026-05-08 05:33:23', '2026-05-10 07:02:34'),
(66, 5, 'Nikkah Package', 'nikkah-package-66', 'Elegant nikkah day package', 6000.00, 9000.00, 120, 'services/0w7Q6cbDlNaZsEDQy1kACxVIIX1fvwQOYHV5PNMT.jpg', 1, '2026-05-08 05:38:54', '2026-05-10 07:02:22');

-- --------------------------------------------------------

--
-- Table structure for table `service_categories`
--

CREATE TABLE `service_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_categories`
--

INSERT INTO `service_categories` (`id`, `name`, `slug`, `description`, `icon`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Hair Services', 'hair-services', 'Professional hair styling, cutting and coloring', 'fas fa-cut', NULL, 1, '2026-05-06 23:26:27', '2026-05-06 23:26:27'),
(2, 'Makeup Services', 'makeup-services', 'Professional makeup for all occasions', 'fas fa-magic', NULL, 1, '2026-05-06 23:26:27', '2026-05-06 23:26:27'),
(3, 'Skin Care', 'skin-care', 'Facial and skin treatment services', 'fas fa-seedling', NULL, 1, '2026-05-06 23:26:27', '2026-05-06 23:26:27'),
(4, 'Nail Services', 'nail-services', 'Manicure, pedicure and nail art', 'fas fa-hand-peace', NULL, 1, '2026-05-06 23:26:27', '2026-05-06 23:26:27'),
(5, 'Bridal Packages', 'bridal-packages', 'Complete bridal beauty packages', 'fas fa-ring', NULL, 1, '2026-05-06 23:26:27', '2026-05-06 23:26:27'),
(6, 'Mehndi', 'mehndi', 'Bridal and party mehndi designs', 'fas fa-hands', NULL, 1, '2026-05-06 23:26:27', '2026-05-06 23:26:27'),
(7, 'Waxing Services', 'waxing-services', 'Full body waxing and threading', 'fas fa-feather', NULL, 1, '2026-05-06 23:26:27', '2026-05-06 23:26:27'),
(8, 'Eye Services', 'eye-services', 'Eyebrow threading, tinting and lash services', 'fas fa-eye', NULL, 1, '2026-05-06 23:26:27', '2026-05-06 23:26:27');

-- --------------------------------------------------------

--
-- Table structure for table `stylists`
--

CREATE TABLE `stylists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `experience_years` int(11) NOT NULL DEFAULT 0,
  `rating` decimal(3,2) NOT NULL DEFAULT 0.00,
  `available_at_home` tinyint(1) NOT NULL DEFAULT 1,
  `available_at_salon` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stylists`
--

INSERT INTO `stylists` (`id`, `name`, `email`, `phone`, `photo`, `bio`, `specialization`, `experience_years`, `rating`, `available_at_home`, `available_at_salon`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Ayesha Khan', 'ayesha@beautyblush.com', '03001234567', 'stylists/l8s6QFiX3BhuYHHjsC84ZhGwzaGOHa6tZvOKBEmS.jpg', 'Expert in bridal makeup and hair styling with 8+ years experience.', 'Bridal Makeup, Hair Styling', 8, 4.90, 1, 1, 1, '2026-05-06 23:26:28', '2026-05-06 23:32:20'),
(2, 'Amna Raza', 'amna@beautyblush.com', '03011234567', 'stylists/5ZlWfWBvt21SMU7FeJgoHXdeiPvz87ZTEGB2FUEu.jpg', 'Specialist in hair coloring and treatments.', 'Hair Coloring, Hair Treatment', 10, 4.80, 1, 1, 1, '2026-05-06 23:26:28', '2026-05-06 23:32:39'),
(3, 'Mahnoor Asim', 'mahnoor@beautyblush.com', '03041234567', 'stylists/miSZvhppBf3mqmOhINmKHyiozIrvt8NNaTCqsRSq.jpg', 'Expert in mehndi and bridal packages.', 'Mehndi, Bridal Packages', 7, 4.80, 0, 1, 1, '2026-05-06 23:26:28', '2026-05-09 22:08:16'),
(4, 'Nida Sheikh', 'nida@beautysalon.com', '03001234569', 'stylists/TZj6TeXjVdT7cE87jdm79wX45p0NKkzPdzvJYovn.jpg', 'Bridal specialist and mehndi artist with 9 years experience.', 'Bridal Makeup, Mehndi', 9, 4.90, 1, 1, 1, '2026-05-08 04:26:30', '2026-05-09 22:07:12'),
(5, 'Ammara Saeed', 'ammara@beautysalon.com', '03456786543', 'stylists/nQ1vznzAjiOwp10UTMFAeORP4hFMApu4LbL0ya90.jpg', 'Hair styling and makeup expert with 5 years experience.', 'Hair Styling', 5, 3.90, 1, 1, 1, '2026-05-08 04:27:46', '2026-05-09 22:06:57'),
(6, 'Anaya Tariq', 'anaya@beautyblush.com', '036789654351', 'stylists/AhDdieM0HagTp7BaM1KlPIeDGLGWgAKqvGTfEs2j.jpg', 'Waxing and threading specialist with 4 years experience.', 'Waxing, Threading', 5, 3.60, 1, 1, 1, '2026-05-08 04:29:14', '2026-05-09 22:06:33'),
(7, 'Kashf Arif', 'kashf@beautyblush.com', '03675647342', 'stylists/UB23jFQFqIRhjaUjtxgL0HFCQGI4leDxGhJqm27d.jpg', 'Skincare and facial specialist with expertise in advanced treatments.', 'Skin Care, Facial', 6, 3.60, 1, 1, 1, '2026-05-08 04:32:15', '2026-05-09 22:06:21'),
(8, 'Neha Iqbal', 'neha@beautyblush.com', '03456787654', 'stylists/3I6uoWW276WuhM4gwWBS5rBSfwjzqfilR4LUnx5R.jpg', 'Nail art specialist with creative designs and 5 years experience.', 'Manicure, Pedicure', 5, 3.50, 0, 1, 1, '2026-05-08 05:08:45', '2026-05-09 22:08:05'),
(9, 'Haleema Asim', 'haleema@beautyblush.com', '03567896541', 'stylists/4fssKVyME7lMa6HHHBDK1TB7UX32njJHbn84YoG2.jpg', 'Expert in mehndi and bridal packages with 7 years of experience.', 'Mehndi, Bridal Packages', 6, 3.50, 0, 1, 1, '2026-05-08 05:14:05', '2026-05-09 22:05:49');

-- --------------------------------------------------------

--
-- Table structure for table `time_slots`
--

CREATE TABLE `time_slots` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `stylist_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_booked` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `time_slots`
--

INSERT INTO `time_slots` (`id`, `stylist_id`, `date`, `start_time`, `end_time`, `is_booked`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-05-07', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(2, 1, '2026-05-07', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(3, 1, '2026-05-07', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(4, 1, '2026-05-07', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(5, 1, '2026-05-07', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(6, 1, '2026-05-07', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(7, 1, '2026-05-07', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(8, 1, '2026-05-07', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(9, 2, '2026-05-07', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(10, 2, '2026-05-07', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(11, 2, '2026-05-07', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(12, 2, '2026-05-07', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(13, 2, '2026-05-07', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(14, 2, '2026-05-07', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(15, 2, '2026-05-07', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(16, 2, '2026-05-07', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(17, 3, '2026-05-07', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(18, 3, '2026-05-07', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(19, 3, '2026-05-07', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(20, 3, '2026-05-07', '12:00:00', '13:00:00', 1, 1, '2026-05-06 23:26:28', '2026-05-07 01:57:42'),
(21, 3, '2026-05-07', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(22, 3, '2026-05-07', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(23, 3, '2026-05-07', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(24, 3, '2026-05-07', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(25, 1, '2026-05-08', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(26, 1, '2026-05-08', '10:00:00', '11:00:00', 1, 1, '2026-05-06 23:26:28', '2026-05-07 09:47:32'),
(27, 1, '2026-05-08', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:28', '2026-05-06 23:26:28'),
(28, 1, '2026-05-08', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(29, 1, '2026-05-08', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(30, 1, '2026-05-08', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(31, 1, '2026-05-08', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(32, 1, '2026-05-08', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(33, 2, '2026-05-08', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(34, 2, '2026-05-08', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(35, 2, '2026-05-08', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(36, 2, '2026-05-08', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(37, 2, '2026-05-08', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(38, 2, '2026-05-08', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(39, 2, '2026-05-08', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(40, 2, '2026-05-08', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(41, 3, '2026-05-08', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(42, 3, '2026-05-08', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(43, 3, '2026-05-08', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(44, 3, '2026-05-08', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(45, 3, '2026-05-08', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(46, 3, '2026-05-08', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(47, 3, '2026-05-08', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(48, 3, '2026-05-08', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(49, 1, '2026-05-09', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(50, 1, '2026-05-09', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(51, 1, '2026-05-09', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(52, 1, '2026-05-09', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(53, 1, '2026-05-09', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(54, 1, '2026-05-09', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(55, 1, '2026-05-09', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(56, 1, '2026-05-09', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(57, 2, '2026-05-09', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(58, 2, '2026-05-09', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(59, 2, '2026-05-09', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(60, 2, '2026-05-09', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(61, 2, '2026-05-09', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(62, 2, '2026-05-09', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(63, 2, '2026-05-09', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(64, 2, '2026-05-09', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(65, 3, '2026-05-09', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(66, 3, '2026-05-09', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(67, 3, '2026-05-09', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(68, 3, '2026-05-09', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(69, 3, '2026-05-09', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(70, 3, '2026-05-09', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(71, 3, '2026-05-09', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(72, 3, '2026-05-09', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(73, 1, '2026-05-11', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(74, 1, '2026-05-11', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(75, 1, '2026-05-11', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(76, 1, '2026-05-11', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(77, 1, '2026-05-11', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(78, 1, '2026-05-11', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(79, 1, '2026-05-11', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(80, 1, '2026-05-11', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(81, 2, '2026-05-11', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(82, 2, '2026-05-11', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(83, 2, '2026-05-11', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(84, 2, '2026-05-11', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(85, 2, '2026-05-11', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(86, 2, '2026-05-11', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(87, 2, '2026-05-11', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(88, 2, '2026-05-11', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(89, 3, '2026-05-11', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(90, 3, '2026-05-11', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(91, 3, '2026-05-11', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(92, 3, '2026-05-11', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(93, 3, '2026-05-11', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(94, 3, '2026-05-11', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(95, 3, '2026-05-11', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(96, 3, '2026-05-11', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(97, 1, '2026-05-12', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(98, 1, '2026-05-12', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(99, 1, '2026-05-12', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(100, 1, '2026-05-12', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(101, 1, '2026-05-12', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(102, 1, '2026-05-12', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(103, 1, '2026-05-12', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(104, 1, '2026-05-12', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:29', '2026-05-06 23:26:29'),
(105, 2, '2026-05-12', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(106, 2, '2026-05-12', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(107, 2, '2026-05-12', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(108, 2, '2026-05-12', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(109, 2, '2026-05-12', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(110, 2, '2026-05-12', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(111, 2, '2026-05-12', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(112, 2, '2026-05-12', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(113, 3, '2026-05-12', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(114, 3, '2026-05-12', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(115, 3, '2026-05-12', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(116, 3, '2026-05-12', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(117, 3, '2026-05-12', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(118, 3, '2026-05-12', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(119, 3, '2026-05-12', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(120, 3, '2026-05-12', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(121, 1, '2026-05-13', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(122, 1, '2026-05-13', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(123, 1, '2026-05-13', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(124, 1, '2026-05-13', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(125, 1, '2026-05-13', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(126, 1, '2026-05-13', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(127, 1, '2026-05-13', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(128, 1, '2026-05-13', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(129, 2, '2026-05-13', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(130, 2, '2026-05-13', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(131, 2, '2026-05-13', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(132, 2, '2026-05-13', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(133, 2, '2026-05-13', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(134, 2, '2026-05-13', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(135, 2, '2026-05-13', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(136, 2, '2026-05-13', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(137, 3, '2026-05-13', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(138, 3, '2026-05-13', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(139, 3, '2026-05-13', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(140, 3, '2026-05-13', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(141, 3, '2026-05-13', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(142, 3, '2026-05-13', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(143, 3, '2026-05-13', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(144, 3, '2026-05-13', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(145, 1, '2026-05-14', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(146, 1, '2026-05-14', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(147, 1, '2026-05-14', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(148, 1, '2026-05-14', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(149, 1, '2026-05-14', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(150, 1, '2026-05-14', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(151, 1, '2026-05-14', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(152, 1, '2026-05-14', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(153, 2, '2026-05-14', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(154, 2, '2026-05-14', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(155, 2, '2026-05-14', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(156, 2, '2026-05-14', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(157, 2, '2026-05-14', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(158, 2, '2026-05-14', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(159, 2, '2026-05-14', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(160, 2, '2026-05-14', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(161, 3, '2026-05-14', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(162, 3, '2026-05-14', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(163, 3, '2026-05-14', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(164, 3, '2026-05-14', '12:00:00', '13:00:00', 1, 1, '2026-05-06 23:26:30', '2026-05-10 23:11:17'),
(165, 3, '2026-05-14', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(166, 3, '2026-05-14', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(167, 3, '2026-05-14', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(168, 3, '2026-05-14', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(169, 1, '2026-05-15', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(170, 1, '2026-05-15', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:30', '2026-05-06 23:26:30'),
(171, 1, '2026-05-15', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(172, 1, '2026-05-15', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(173, 1, '2026-05-15', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(174, 1, '2026-05-15', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(175, 1, '2026-05-15', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(176, 1, '2026-05-15', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(177, 2, '2026-05-15', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(178, 2, '2026-05-15', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(179, 2, '2026-05-15', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(180, 2, '2026-05-15', '12:00:00', '13:00:00', 1, 1, '2026-05-06 23:26:31', '2026-05-07 09:46:17'),
(181, 2, '2026-05-15', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(182, 2, '2026-05-15', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(183, 2, '2026-05-15', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(184, 2, '2026-05-15', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(185, 3, '2026-05-15', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(186, 3, '2026-05-15', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(187, 3, '2026-05-15', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(188, 3, '2026-05-15', '12:00:00', '13:00:00', 1, 1, '2026-05-06 23:26:31', '2026-05-10 07:20:30'),
(189, 3, '2026-05-15', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(190, 3, '2026-05-15', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(191, 3, '2026-05-15', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(192, 3, '2026-05-15', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(193, 1, '2026-05-16', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(194, 1, '2026-05-16', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(195, 1, '2026-05-16', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(196, 1, '2026-05-16', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(197, 1, '2026-05-16', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(198, 1, '2026-05-16', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(199, 1, '2026-05-16', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(200, 1, '2026-05-16', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(201, 2, '2026-05-16', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(202, 2, '2026-05-16', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(203, 2, '2026-05-16', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(204, 2, '2026-05-16', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(205, 2, '2026-05-16', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(206, 2, '2026-05-16', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(207, 2, '2026-05-16', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(208, 2, '2026-05-16', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(209, 3, '2026-05-16', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(210, 3, '2026-05-16', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(211, 3, '2026-05-16', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(212, 3, '2026-05-16', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(213, 3, '2026-05-16', '14:00:00', '15:00:00', 1, 1, '2026-05-06 23:26:31', '2026-05-09 22:22:58'),
(214, 3, '2026-05-16', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(215, 3, '2026-05-16', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(216, 3, '2026-05-16', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(217, 1, '2026-05-18', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(218, 1, '2026-05-18', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(219, 1, '2026-05-18', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(220, 1, '2026-05-18', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(221, 1, '2026-05-18', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(222, 1, '2026-05-18', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(223, 1, '2026-05-18', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(224, 1, '2026-05-18', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(225, 2, '2026-05-18', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(226, 2, '2026-05-18', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(227, 2, '2026-05-18', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(228, 2, '2026-05-18', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(229, 2, '2026-05-18', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(230, 2, '2026-05-18', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(231, 2, '2026-05-18', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(232, 2, '2026-05-18', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(233, 3, '2026-05-18', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(234, 3, '2026-05-18', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(235, 3, '2026-05-18', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(236, 3, '2026-05-18', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(237, 3, '2026-05-18', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(238, 3, '2026-05-18', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(239, 3, '2026-05-18', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(240, 3, '2026-05-18', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(241, 1, '2026-05-19', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(242, 1, '2026-05-19', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(243, 1, '2026-05-19', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(244, 1, '2026-05-19', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(245, 1, '2026-05-19', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(246, 1, '2026-05-19', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(247, 1, '2026-05-19', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(248, 1, '2026-05-19', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(249, 2, '2026-05-19', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(250, 2, '2026-05-19', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:31', '2026-05-06 23:26:31'),
(251, 2, '2026-05-19', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(252, 2, '2026-05-19', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(253, 2, '2026-05-19', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(254, 2, '2026-05-19', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(255, 2, '2026-05-19', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(256, 2, '2026-05-19', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(257, 3, '2026-05-19', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(258, 3, '2026-05-19', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(259, 3, '2026-05-19', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(260, 3, '2026-05-19', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(261, 3, '2026-05-19', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(262, 3, '2026-05-19', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(263, 3, '2026-05-19', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(264, 3, '2026-05-19', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(265, 1, '2026-05-20', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(266, 1, '2026-05-20', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(267, 1, '2026-05-20', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(268, 1, '2026-05-20', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(269, 1, '2026-05-20', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(270, 1, '2026-05-20', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(271, 1, '2026-05-20', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(272, 1, '2026-05-20', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(273, 2, '2026-05-20', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(274, 2, '2026-05-20', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(275, 2, '2026-05-20', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(276, 2, '2026-05-20', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(277, 2, '2026-05-20', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(278, 2, '2026-05-20', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(279, 2, '2026-05-20', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(280, 2, '2026-05-20', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(281, 3, '2026-05-20', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(282, 3, '2026-05-20', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(283, 3, '2026-05-20', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(284, 3, '2026-05-20', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(285, 3, '2026-05-20', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(286, 3, '2026-05-20', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(287, 3, '2026-05-20', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(288, 3, '2026-05-20', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(289, 1, '2026-05-21', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(290, 1, '2026-05-21', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(291, 1, '2026-05-21', '11:00:00', '12:00:00', 1, 1, '2026-05-06 23:26:32', '2026-05-07 01:50:45'),
(292, 1, '2026-05-21', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-12 00:09:51'),
(293, 1, '2026-05-21', '14:00:00', '15:00:00', 1, 1, '2026-05-06 23:26:32', '2026-05-12 00:09:08'),
(294, 1, '2026-05-21', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(295, 1, '2026-05-21', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(296, 1, '2026-05-21', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(297, 2, '2026-05-21', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(298, 2, '2026-05-21', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(299, 2, '2026-05-21', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(300, 2, '2026-05-21', '12:00:00', '13:00:00', 1, 1, '2026-05-06 23:26:32', '2026-05-11 00:05:24'),
(301, 2, '2026-05-21', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(302, 2, '2026-05-21', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(303, 2, '2026-05-21', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(304, 2, '2026-05-21', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(305, 3, '2026-05-21', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(306, 3, '2026-05-21', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(307, 3, '2026-05-21', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(308, 3, '2026-05-21', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(309, 3, '2026-05-21', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(310, 3, '2026-05-21', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(311, 3, '2026-05-21', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(312, 3, '2026-05-21', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(313, 1, '2026-05-22', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(314, 1, '2026-05-22', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(315, 1, '2026-05-22', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(316, 1, '2026-05-22', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(317, 1, '2026-05-22', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(318, 1, '2026-05-22', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(319, 1, '2026-05-22', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(320, 1, '2026-05-22', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(321, 2, '2026-05-22', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(322, 2, '2026-05-22', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:32', '2026-05-06 23:26:32'),
(323, 2, '2026-05-22', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(324, 2, '2026-05-22', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(325, 2, '2026-05-22', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(326, 2, '2026-05-22', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(327, 2, '2026-05-22', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(328, 2, '2026-05-22', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(329, 3, '2026-05-22', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(330, 3, '2026-05-22', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(331, 3, '2026-05-22', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(332, 3, '2026-05-22', '12:00:00', '13:00:00', 1, 1, '2026-05-06 23:26:33', '2026-05-11 00:39:26'),
(333, 3, '2026-05-22', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(334, 3, '2026-05-22', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(335, 3, '2026-05-22', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(336, 3, '2026-05-22', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(337, 1, '2026-05-23', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(338, 1, '2026-05-23', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(339, 1, '2026-05-23', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(340, 1, '2026-05-23', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(341, 1, '2026-05-23', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(342, 1, '2026-05-23', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(343, 1, '2026-05-23', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(344, 1, '2026-05-23', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(345, 2, '2026-05-23', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(346, 2, '2026-05-23', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(347, 2, '2026-05-23', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(348, 2, '2026-05-23', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(349, 2, '2026-05-23', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(350, 2, '2026-05-23', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(351, 2, '2026-05-23', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(352, 2, '2026-05-23', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(353, 3, '2026-05-23', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(354, 3, '2026-05-23', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(355, 3, '2026-05-23', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(356, 3, '2026-05-23', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(357, 3, '2026-05-23', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(358, 3, '2026-05-23', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(359, 3, '2026-05-23', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(360, 3, '2026-05-23', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(361, 1, '2026-05-25', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(362, 1, '2026-05-25', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(363, 1, '2026-05-25', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(364, 1, '2026-05-25', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(365, 1, '2026-05-25', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(366, 1, '2026-05-25', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(367, 1, '2026-05-25', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(368, 1, '2026-05-25', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(369, 2, '2026-05-25', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(370, 2, '2026-05-25', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(371, 2, '2026-05-25', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(372, 2, '2026-05-25', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(373, 2, '2026-05-25', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(374, 2, '2026-05-25', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(375, 2, '2026-05-25', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(376, 2, '2026-05-25', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(377, 3, '2026-05-25', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(378, 3, '2026-05-25', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(379, 3, '2026-05-25', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(380, 3, '2026-05-25', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(381, 3, '2026-05-25', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(382, 3, '2026-05-25', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(383, 3, '2026-05-25', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(384, 3, '2026-05-25', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(385, 1, '2026-05-26', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(386, 1, '2026-05-26', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(387, 1, '2026-05-26', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(388, 1, '2026-05-26', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(389, 1, '2026-05-26', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(390, 1, '2026-05-26', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(391, 1, '2026-05-26', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(392, 1, '2026-05-26', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(393, 2, '2026-05-26', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(394, 2, '2026-05-26', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(395, 2, '2026-05-26', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(396, 2, '2026-05-26', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(397, 2, '2026-05-26', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(398, 2, '2026-05-26', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:33', '2026-05-06 23:26:33'),
(399, 2, '2026-05-26', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(400, 2, '2026-05-26', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(401, 3, '2026-05-26', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(402, 3, '2026-05-26', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(403, 3, '2026-05-26', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(404, 3, '2026-05-26', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(405, 3, '2026-05-26', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(406, 3, '2026-05-26', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(407, 3, '2026-05-26', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(408, 3, '2026-05-26', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(409, 1, '2026-05-27', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(410, 1, '2026-05-27', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(411, 1, '2026-05-27', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(412, 1, '2026-05-27', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(413, 1, '2026-05-27', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(414, 1, '2026-05-27', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(415, 1, '2026-05-27', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(416, 1, '2026-05-27', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(417, 2, '2026-05-27', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(418, 2, '2026-05-27', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(419, 2, '2026-05-27', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(420, 2, '2026-05-27', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(421, 2, '2026-05-27', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(422, 2, '2026-05-27', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(423, 2, '2026-05-27', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(424, 2, '2026-05-27', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(425, 3, '2026-05-27', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(426, 3, '2026-05-27', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(427, 3, '2026-05-27', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(428, 3, '2026-05-27', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(429, 3, '2026-05-27', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(430, 3, '2026-05-27', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(431, 3, '2026-05-27', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(432, 3, '2026-05-27', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(433, 1, '2026-05-28', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(434, 1, '2026-05-28', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(435, 1, '2026-05-28', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(436, 1, '2026-05-28', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(437, 1, '2026-05-28', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(438, 1, '2026-05-28', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(439, 1, '2026-05-28', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(440, 1, '2026-05-28', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(441, 2, '2026-05-28', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(442, 2, '2026-05-28', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(443, 2, '2026-05-28', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(444, 2, '2026-05-28', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(445, 2, '2026-05-28', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(446, 2, '2026-05-28', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(447, 2, '2026-05-28', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(448, 2, '2026-05-28', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(449, 3, '2026-05-28', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(450, 3, '2026-05-28', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(451, 3, '2026-05-28', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(452, 3, '2026-05-28', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(453, 3, '2026-05-28', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(454, 3, '2026-05-28', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(455, 3, '2026-05-28', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(456, 3, '2026-05-28', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(457, 1, '2026-05-29', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(458, 1, '2026-05-29', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(459, 1, '2026-05-29', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(460, 1, '2026-05-29', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(461, 1, '2026-05-29', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(462, 1, '2026-05-29', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(463, 1, '2026-05-29', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(464, 1, '2026-05-29', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(465, 2, '2026-05-29', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:34', '2026-05-06 23:26:34'),
(466, 2, '2026-05-29', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(467, 2, '2026-05-29', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(468, 2, '2026-05-29', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(469, 2, '2026-05-29', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(470, 2, '2026-05-29', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(471, 2, '2026-05-29', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(472, 2, '2026-05-29', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(473, 3, '2026-05-29', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(474, 3, '2026-05-29', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(475, 3, '2026-05-29', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(476, 3, '2026-05-29', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(477, 3, '2026-05-29', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(478, 3, '2026-05-29', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(479, 3, '2026-05-29', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(480, 3, '2026-05-29', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(481, 1, '2026-05-30', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(482, 1, '2026-05-30', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(483, 1, '2026-05-30', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(484, 1, '2026-05-30', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(485, 1, '2026-05-30', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(486, 1, '2026-05-30', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(487, 1, '2026-05-30', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(488, 1, '2026-05-30', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(489, 2, '2026-05-30', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(490, 2, '2026-05-30', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(491, 2, '2026-05-30', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(492, 2, '2026-05-30', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(493, 2, '2026-05-30', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(494, 2, '2026-05-30', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(495, 2, '2026-05-30', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(496, 2, '2026-05-30', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(497, 3, '2026-05-30', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(498, 3, '2026-05-30', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(499, 3, '2026-05-30', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(500, 3, '2026-05-30', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(501, 3, '2026-05-30', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(502, 3, '2026-05-30', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(503, 3, '2026-05-30', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(504, 3, '2026-05-30', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(505, 1, '2026-06-01', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(506, 1, '2026-06-01', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(507, 1, '2026-06-01', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(508, 1, '2026-06-01', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(509, 1, '2026-06-01', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35');
INSERT INTO `time_slots` (`id`, `stylist_id`, `date`, `start_time`, `end_time`, `is_booked`, `is_active`, `created_at`, `updated_at`) VALUES
(510, 1, '2026-06-01', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(511, 1, '2026-06-01', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(512, 1, '2026-06-01', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(513, 2, '2026-06-01', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(514, 2, '2026-06-01', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(515, 2, '2026-06-01', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(516, 2, '2026-06-01', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(517, 2, '2026-06-01', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(518, 2, '2026-06-01', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(519, 2, '2026-06-01', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(520, 2, '2026-06-01', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(521, 3, '2026-06-01', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(522, 3, '2026-06-01', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(523, 3, '2026-06-01', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(524, 3, '2026-06-01', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(525, 3, '2026-06-01', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(526, 3, '2026-06-01', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(527, 3, '2026-06-01', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(528, 3, '2026-06-01', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(529, 1, '2026-06-02', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(530, 1, '2026-06-02', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(531, 1, '2026-06-02', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(532, 1, '2026-06-02', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(533, 1, '2026-06-02', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(534, 1, '2026-06-02', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(535, 1, '2026-06-02', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(536, 1, '2026-06-02', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(537, 2, '2026-06-02', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(538, 2, '2026-06-02', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(539, 2, '2026-06-02', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(540, 2, '2026-06-02', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(541, 2, '2026-06-02', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:35', '2026-05-06 23:26:35'),
(542, 2, '2026-06-02', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(543, 2, '2026-06-02', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(544, 2, '2026-06-02', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(545, 3, '2026-06-02', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(546, 3, '2026-06-02', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(547, 3, '2026-06-02', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(548, 3, '2026-06-02', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(549, 3, '2026-06-02', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(550, 3, '2026-06-02', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(551, 3, '2026-06-02', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(552, 3, '2026-06-02', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(553, 1, '2026-06-03', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(554, 1, '2026-06-03', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(555, 1, '2026-06-03', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(556, 1, '2026-06-03', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(557, 1, '2026-06-03', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(558, 1, '2026-06-03', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(559, 1, '2026-06-03', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(560, 1, '2026-06-03', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(561, 2, '2026-06-03', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(562, 2, '2026-06-03', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(563, 2, '2026-06-03', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(564, 2, '2026-06-03', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(565, 2, '2026-06-03', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(566, 2, '2026-06-03', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(567, 2, '2026-06-03', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(568, 2, '2026-06-03', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(569, 3, '2026-06-03', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(570, 3, '2026-06-03', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(571, 3, '2026-06-03', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(572, 3, '2026-06-03', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(573, 3, '2026-06-03', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(574, 3, '2026-06-03', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(575, 3, '2026-06-03', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(576, 3, '2026-06-03', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(577, 1, '2026-06-04', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(578, 1, '2026-06-04', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(579, 1, '2026-06-04', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(580, 1, '2026-06-04', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(581, 1, '2026-06-04', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(582, 1, '2026-06-04', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(583, 1, '2026-06-04', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(584, 1, '2026-06-04', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(585, 2, '2026-06-04', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(586, 2, '2026-06-04', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(587, 2, '2026-06-04', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(588, 2, '2026-06-04', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(589, 2, '2026-06-04', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(590, 2, '2026-06-04', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(591, 2, '2026-06-04', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(592, 2, '2026-06-04', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(593, 3, '2026-06-04', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(594, 3, '2026-06-04', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(595, 3, '2026-06-04', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(596, 3, '2026-06-04', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(597, 3, '2026-06-04', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(598, 3, '2026-06-04', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(599, 3, '2026-06-04', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(600, 3, '2026-06-04', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(601, 1, '2026-06-05', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(602, 1, '2026-06-05', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(603, 1, '2026-06-05', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(604, 1, '2026-06-05', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(605, 1, '2026-06-05', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(606, 1, '2026-06-05', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:36', '2026-05-06 23:26:36'),
(607, 1, '2026-06-05', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(608, 1, '2026-06-05', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(609, 2, '2026-06-05', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(610, 2, '2026-06-05', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(611, 2, '2026-06-05', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(612, 2, '2026-06-05', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(613, 2, '2026-06-05', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(614, 2, '2026-06-05', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(615, 2, '2026-06-05', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(616, 2, '2026-06-05', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(617, 3, '2026-06-05', '09:00:00', '10:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(618, 3, '2026-06-05', '10:00:00', '11:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(619, 3, '2026-06-05', '11:00:00', '12:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(620, 3, '2026-06-05', '12:00:00', '13:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(621, 3, '2026-06-05', '14:00:00', '15:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(622, 3, '2026-06-05', '15:00:00', '16:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(623, 3, '2026-06-05', '16:00:00', '17:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37'),
(624, 3, '2026-06-05', '17:00:00', '18:00:00', 0, 1, '2026-05-06 23:26:37', '2026-05-06 23:26:37');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','client') NOT NULL DEFAULT 'client',
  `profile_photo` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `profile_photo`, `address`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Sahrish', 'sahrish291103@gmail.com', '03069734142', '$2y$12$oWgpeH/g1UwVOVZRV40u4ew8CZSEuReBz28tJB31gMH1kDDTXBbPa', 'admin', NULL, NULL, NULL, NULL, '2026-05-06 23:26:27', '2026-05-07 09:52:31'),
(2, 'Salar Shah', 'moin4293570@gmail.com', '03011234567', '$2y$12$rPgwF5HLVuiVfko8ltVlA.N/JTPDpm1oWbnx7b42zVWa2VbCBgwlC', 'client', NULL, NULL, NULL, NULL, '2026-05-07 01:40:39', '2026-05-10 23:07:27'),
(3, 'noor', 'noor@gmail.com', '03011234567', '$2y$12$pzRV/JKpEk0w7wB7Jz3Z4.VpvjDgN/iSwU7/TRGa.Ntx40MOPWbEu', 'client', NULL, NULL, NULL, NULL, '2026-05-07 01:55:30', '2026-05-07 01:58:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointments_user_id_foreign` (`user_id`),
  ADD KEY `appointments_service_id_foreign` (`service_id`),
  ADD KEY `appointments_stylist_id_foreign` (`stylist_id`),
  ADD KEY `appointments_time_slot_id_foreign` (`time_slot_id`);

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
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_stripe_payment_id_unique` (`stripe_payment_id`),
  ADD KEY `payments_appointment_id_foreign` (`appointment_id`),
  ADD KEY `payments_user_id_foreign` (`user_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `services_slug_unique` (`slug`),
  ADD KEY `services_category_id_foreign` (`category_id`);

--
-- Indexes for table `service_categories`
--
ALTER TABLE `service_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_categories_slug_unique` (`slug`);

--
-- Indexes for table `stylists`
--
ALTER TABLE `stylists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stylists_email_unique` (`email`);

--
-- Indexes for table `time_slots`
--
ALTER TABLE `time_slots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `time_slots_stylist_id_foreign` (`stylist_id`);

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
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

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
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `service_categories`
--
ALTER TABLE `service_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `stylists`
--
ALTER TABLE `stylists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `time_slots`
--
ALTER TABLE `time_slots`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=625;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_stylist_id_foreign` FOREIGN KEY (`stylist_id`) REFERENCES `stylists` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_time_slot_id_foreign` FOREIGN KEY (`time_slot_id`) REFERENCES `time_slots` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `time_slots`
--
ALTER TABLE `time_slots`
  ADD CONSTRAINT `time_slots_stylist_id_foreign` FOREIGN KEY (`stylist_id`) REFERENCES `stylists` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
