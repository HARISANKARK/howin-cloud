-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 25, 2025 at 08:31 AM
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
-- Database: `test_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `account_categories`
--

CREATE TABLE `account_categories` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `account_categories`
--

INSERT INTO `account_categories` (`id`, `name`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Customer', NULL, '2025-01-16 05:29:28', '2025-01-23 09:39:30'),
(2, 'Vendor', NULL, '2025-01-16 05:37:25', '2025-01-16 05:37:25'),
(3, 'Staff', NULL, '2025-01-16 05:38:27', '2025-01-16 05:38:27'),
(4, 'Driver', NULL, '2025-04-01 10:44:12', '2025-04-01 10:44:12'),
(14, 'test', NULL, '2025-11-23 11:39:58', '2025-11-23 11:39:58'),
(13, 'test', NULL, '2025-11-23 10:59:53', '2025-11-23 10:59:53');

-- --------------------------------------------------------

--
-- Table structure for table `account_heads`
--

CREATE TABLE `account_heads` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `account_category_id` bigint(20) NOT NULL,
  `address` varchar(600) DEFAULT NULL,
  `contact_number` varchar(300) DEFAULT NULL,
  `wage` double DEFAULT NULL,
  `gstin` varchar(255) DEFAULT NULL,
  `gst_type` enum('GST','IGST') DEFAULT NULL,
  `created_by` bigint(20) NOT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `account_heads`
--

INSERT INTO `account_heads` (`id`, `name`, `account_category_id`, `address`, `contact_number`, `wage`, `gstin`, `gst_type`, `created_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'test', 4, NULL, NULL, NULL, NULL, NULL, 1, NULL, '2025-10-26 09:31:44', '2025-10-26 10:52:02'),
(2, 'test-st', 3, NULL, NULL, 200, NULL, NULL, 1, NULL, '2025-10-26 15:25:32', '2025-10-26 15:25:32'),
(3, 'Super Admin', 1, NULL, NULL, NULL, NULL, 'GST', 1, NULL, '2025-11-16 16:32:53', '2025-11-16 16:32:53'),
(4, 'jhnj Admin', 1, NULL, NULL, NULL, NULL, 'GST', 1, NULL, '2025-11-23 11:02:43', '2025-11-23 11:02:43'),
(5, 'Anumol R', 1, NULL, NULL, NULL, NULL, 'GST', 1, NULL, '2025-11-23 11:43:13', '2025-11-23 11:43:13'),
(6, 'Anu122mol R', 4, NULL, NULL, NULL, NULL, NULL, 1, '2025-11-23 11:47:38', '2025-11-23 11:43:45', '2025-11-23 11:47:38');

-- --------------------------------------------------------

--
-- Table structure for table `account_methods`
--

CREATE TABLE `account_methods` (
  `id` bigint(20) NOT NULL,
  `name` varchar(600) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `account_methods`
--

INSERT INTO `account_methods` (`id`, `name`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Salary', NULL, '2024-12-14 12:04:11', '2024-12-14 12:04:11'),
(2, 'Advance', NULL, '2024-12-14 12:04:11', '2024-12-14 12:04:11'),
(3, 'Payment', NULL, '2024-12-14 12:04:11', '2024-12-14 12:04:11'),
(4, 'Receipt', NULL, '2024-12-14 12:04:11', '2025-01-23 09:39:56'),
(5, 'Others', NULL, '2025-01-30 05:53:01', '2025-01-30 05:53:15'),
(9, 'test method b', NULL, '2025-10-24 18:42:56', '2025-10-24 18:42:56'),
(10, 'test method b', NULL, '2025-11-23 11:03:03', '2025-11-23 11:03:03'),
(11, 'Salarysss', NULL, '2025-11-23 11:16:39', '2025-11-23 11:16:39'),
(12, '22', NULL, '2025-11-23 11:48:10', '2025-11-23 11:48:10');

-- --------------------------------------------------------

--
-- Table structure for table `account_transactions`
--

CREATE TABLE `account_transactions` (
  `id` bigint(20) NOT NULL,
  `date` date NOT NULL,
  `account_category_id` bigint(20) NOT NULL,
  `account_head_id` bigint(20) NOT NULL,
  `type` enum('INCOME','EXPENSE') NOT NULL COMMENT '1-credit, 2-debit',
  `payment_method_id` int(11) NOT NULL,
  `account_method_id` int(11) NOT NULL,
  `amount` double NOT NULL COMMENT 'cash + bank + credit payment',
  `cash_payment` double DEFAULT NULL,
  `credit_payment` double DEFAULT NULL,
  `bank_payment` double DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) NOT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `account_transactions`
--

INSERT INTO `account_transactions` (`id`, `date`, `account_category_id`, `account_head_id`, `type`, `payment_method_id`, `account_method_id`, `amount`, `cash_payment`, `credit_payment`, `bank_payment`, `remarks`, `created_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '2025-11-16', 4, 1, 'EXPENSE', 2, 2, 100, 100, NULL, NULL, NULL, 1, NULL, '2025-10-26 09:41:32', '2025-11-16 16:14:58'),
(2, '2025-11-16', 1, 3, 'EXPENSE', 3, 2, 200, NULL, NULL, 200, NULL, 1, NULL, '2025-11-16 16:35:06', '2025-11-16 16:35:06'),
(3, '2025-11-23', 1, 3, 'INCOME', 2, 1, 200, 200, NULL, NULL, NULL, 1, NULL, '2025-11-23 11:04:01', '2025-11-23 12:36:16'),
(4, '2025-11-23', 1, 3, 'EXPENSE', 3, 2, 200, NULL, NULL, 200, NULL, 1, NULL, '2025-11-23 12:31:30', '2025-11-23 12:31:30');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2024_05_20_071456_create_permission_tables', 1);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `cash_method_id` bigint(20) DEFAULT NULL,
  `credit_method_id` bigint(20) DEFAULT NULL,
  `bank_method_id` bigint(20) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `name`, `cash_method_id`, `credit_method_id`, `bank_method_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Credit', NULL, 1, NULL, '2024-01-31 03:46:51', '2024-01-31 03:46:51', NULL),
(2, 'Cash', 2, NULL, NULL, '2024-01-31 03:46:51', '2024-01-31 03:46:51', NULL),
(4, 'Cash + Credit', 2, 1, NULL, '2024-10-21 06:31:38', '2024-10-21 06:31:38', NULL),
(6, 'Credit + Bank', NULL, 1, 3, '2024-11-22 00:54:12', '2024-11-22 00:54:12', NULL),
(5, 'Cash + Bank', 2, NULL, 3, '2024-11-22 00:53:36', '2024-11-22 00:53:36', NULL),
(3, 'Bank', NULL, NULL, 3, '2024-11-22 00:53:26', '2024-11-22 00:53:26', NULL),
(7, 'UPI', NULL, NULL, 7, '2025-03-20 05:02:33', '2025-03-20 05:02:33', NULL),
(8, 'Cash + UPI', 2, NULL, 7, '2025-03-20 05:02:33', '2025-03-20 05:02:33', NULL),
(9, 'Credit + UPI', NULL, 1, 7, '2025-03-20 05:02:33', '2025-03-20 05:02:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'create', 'web', '2025-06-17 11:19:37', '2025-06-17 11:19:37'),
(2, 'view', 'web', '2025-06-17 11:19:44', '2025-06-17 11:19:44'),
(3, 'edit', 'web', '2025-06-17 11:19:54', '2025-06-17 11:19:54'),
(4, 'delete', 'web', '2025-06-17 11:20:17', '2025-06-17 11:20:17'),
(5, 'account_categories', 'web', '2025-06-17 11:22:49', '2025-06-17 11:22:49'),
(6, 'account_heads', 'web', '2025-06-17 11:22:59', '2025-06-17 11:22:59'),
(7, 'account_methods', 'web', '2025-06-17 11:23:25', '2025-06-17 11:23:25'),
(8, 'account_transactions', 'web', '2025-06-17 11:23:32', '2025-06-17 11:23:32'),
(9, 'dashboard', 'web', '2025-06-17 11:33:19', '2025-06-17 11:33:19'),
(10, 'accounts', 'web', '2025-06-17 12:37:15', '2025-06-17 12:37:15');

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

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'editor', 'web', '2025-06-17 11:18:47', '2025-06-17 11:18:47'),
(2, 'super-admin', 'web', '2025-06-17 11:18:54', '2025-06-17 11:18:54');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 2),
(2, 1),
(2, 2),
(3, 1),
(3, 2),
(4, 1),
(4, 2),
(5, 1),
(5, 2),
(6, 1),
(6, 2),
(7, 1),
(7, 2),
(8, 1),
(8, 2),
(9, 1),
(9, 2),
(10, 1),
(10, 2);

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
(1, 'Editor', 'editor@gmail.com', NULL, '$2y$12$9v70jBPwgjBcPD8bziCj1eTP59aR15RqrfX7o9.QFfZ8ZB/TsgY7K', NULL, '2025-06-17 11:04:20', '2025-06-17 11:04:20'),
(2, 'Super Admin', 'superadmin@gmail.com', NULL, '$2y$12$xfibkzO115CUdJxVneI2/OSrTT4CZYNTIt93.Amb2.NWB21xN77tG', 'h6L0DqReoM2IaZWBKlsbW41pYSqk2Jiebka6dpFkjUV2qOpBkWWzUShPiXvX', '2025-06-17 13:15:44', '2025-06-17 13:15:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account_categories`
--
ALTER TABLE `account_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `account_heads`
--
ALTER TABLE `account_heads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `account_methods`
--
ALTER TABLE `account_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `account_transactions`
--
ALTER TABLE `account_transactions`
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
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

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
-- AUTO_INCREMENT for table `account_categories`
--
ALTER TABLE `account_categories`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `account_heads`
--
ALTER TABLE `account_heads`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `account_methods`
--
ALTER TABLE `account_methods`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `account_transactions`
--
ALTER TABLE `account_transactions`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
