-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 06, 2025 at 11:17 AM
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
-- Database: `visitations`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `photo`, `created_at`, `updated_at`) VALUES
(3, 'NAGADYA FLORENCE', '$2y$10$oQuOrE2SU/S1d3SP.4FSouYVaVgYW8Dt0Qu1i117.ReqLRAC4A3Xm', 'admins/BUAkEnNH6pMKh8FiBnMBmum4HmtxOnHV5mrrzDYb.jpg', '2025-10-27 11:03:02', '2025-10-27 11:03:02'),
(4, 'NAKIMULI ALICE', '$2y$10$qtnw4L04GxyB8s.zBV0Jz.UJ9DEH051ALZeFcC.0wDWYwRxxDt9cK', NULL, '2025-11-03 11:45:59', '2025-11-03 11:45:59'),
(5, 'NYEBAZA LEAH', '$2y$10$JGQPsE8UDbQmfIkSmyHmUeIj83HUT1VQHR7u2CN0dZ/Py9A1NG5zO', 'admins/7c9UjhIGz5MLFTjpkrqZjVGhthkZLQ2YgDum2xlF.jpg', '2025-11-06 05:45:15', '2025-11-06 05:45:15');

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
-- Table structure for table `feeds`
--

CREATE TABLE `feeds` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `tourist_site` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(1, '2014_07_31_080152_create_feeds_table', 1),
(2, '2014_10_12_000000_create_users_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2025_10_16_000001_create_residents_table', 1),
(7, '2025_10_16_000002_create_visitors_table', 1),
(8, '2025_10_22_000001_add_visiting_time_to_visitors', 2),
(9, '2025_10_27_000001_create_admins_table', 3),
(10, '2025_10_27_000010_create_admins_table_fix', 4),
(11, '2025_10_27_000020_add_notified_at_to_visitors', 5),
(12, '2025_10_27_000021_create_visitor_notifications_table', 5);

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
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `residents`
--

CREATE TABLE `residents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `other_names` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `room_number` varchar(255) NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `residents`
--

INSERT INTO `residents` (`id`, `first_name`, `other_names`, `email`, `phone`, `room_number`, `photo_path`, `created_at`, `updated_at`) VALUES
(19, 'KAKOOZA PETER', 'JAMES', '2300700481@mubs.ac.ug', '0767467466', 'B205', 'residents/bbhXle5vNwfRxZ2nSgNrpLADbzJARcHww6gxj5re.jpg', '2025-10-27 02:38:10', '2025-10-27 10:24:01'),
(20, 'NYEBAZA', 'LEAH', 'leahdona@gmail.com', '0768907890', '22', 'residents/kzhrAQfeq6bDX6TonqQTr9lDNBDskI9a5KCht6AV.jpg', '2025-10-27 02:38:42', '2025-11-06 05:08:56'),
(21, 'KUBBO', 'SOLOMON', '2300700481@mubs.ac.ug', '0709061019', 'B205', 'residents/VaJndQh10FQND0FDoNj1gMgM1YZBs4ENKDnMssOG.jpg', '2025-10-28 07:03:11', '2025-10-28 07:03:11'),
(22, 'AKELLO ESTHER', 'OBUNYA', 'akelloesther@gmail.com', '+256756589100', 'B209', 'residents/ELGXkBjHOUiU70WxpoGKuM5IE9DdXj3BpZiJIIyL.jpg', '2025-11-06 02:33:48', '2025-11-06 02:33:48'),
(23, 'NAJJINGO', 'JOAN', 'najjingojoan@gmail.com', '0756589100', 'B30', 'residents/Jqw5B4pNT4cVh8vzqKRtYrWIareCXgak9pD79jhs.jpg', '2025-11-06 04:13:44', '2025-11-06 04:13:44');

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

-- --------------------------------------------------------

--
-- Table structure for table `visitors`
--

CREATE TABLE `visitors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `other_names` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `visited_first_name` varchar(255) NOT NULL,
  `visited_other_names` varchar(255) NOT NULL,
  `visited_room_number` varchar(255) NOT NULL,
  `verified` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `time_in` time DEFAULT NULL,
  `time_out` time DEFAULT NULL,
  `notified_at` timestamp NULL DEFAULT NULL,
  `on_time` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visitors`
--

INSERT INTO `visitors` (`id`, `first_name`, `other_names`, `phone`, `address`, `visited_first_name`, `visited_other_names`, `visited_room_number`, `verified`, `created_at`, `updated_at`, `time_in`, `time_out`, `notified_at`, `on_time`) VALUES
(35, 'kakooza', 'peter', '0768907890', 'mubende', 'KAKOOZA PETER', 'JAMES', 'B205', 1, '2025-10-27 02:40:33', '2025-10-27 02:42:07', '11:02:00', '05:41:00', NULL, 1),
(36, 'kakooza', 'MERCY', '0755678901', 'mubende', 'AKANKUNDA', 'LONITAH', '22', 1, '2025-10-27 07:17:26', '2025-10-27 07:32:58', '10:17:00', '10:32:00', NULL, 1),
(37, 'kakooza', 'MERCY', '0755678901', 'mubende', 'AKANKUNDA', 'LONITAH', '22', 1, '2025-10-27 07:17:33', '2025-10-27 09:48:52', '10:17:00', '12:48:00', NULL, 1),
(38, 'kakooza', 'MERCY', '0755678901', 'mubende', 'AKANKUNDA', 'LONITAH', '22', 1, '2025-10-27 07:17:39', '2025-10-27 09:48:25', '10:17:00', '14:49:00', NULL, 1),
(39, 'kakooza', 'MERCY', '0755678901', 'mubende', 'AKANKUNDA', 'LONITAH', '22', 1, '2025-10-27 07:17:42', '2025-10-27 09:49:12', '10:17:00', '12:49:00', NULL, 1),
(40, 'kakooza', 'MERCY', '0755678901', 'mubende', 'AKANKUNDA', 'LONITAH', '22', 1, '2025-10-27 07:17:47', '2025-10-27 09:48:59', '10:17:00', '12:48:00', NULL, 1),
(41, 'KAKOOZA PETER', 'JAMES', '0767467466', 'MUBENDE', 'KAKOOZA PETER', 'JAMES', 'B205', 1, '2025-10-27 08:54:31', '2025-10-27 09:48:35', '11:52:00', '12:48:00', NULL, 1),
(42, 'KAKOOZA PETER', 'JAMES', '0767467466', 'MUBENDE', 'KAKOOZA PETER', 'JAMES', 'B205', 1, '2025-10-27 09:30:53', '2025-10-27 09:49:06', '11:52:00', '12:48:00', NULL, 1),
(43, 'KAKOOZA PETER', 'JAMES', '0789506696', 'MUBENDE', 'KAKOOZA PETER', 'JAMES', 'B205', 1, '2025-10-27 10:03:00', '2025-10-27 10:18:28', '13:02:00', '13:18:00', NULL, 1),
(44, 'KAKOOZA PETER', 'JAMES', '0789506696', 'MUBENDE', 'KAKOOZA PETER', 'JAMES', 'B205', 1, '2025-10-27 10:03:12', '2025-10-27 10:18:19', '13:02:00', '13:17:00', NULL, 1),
(45, 'kakooza', 'peter', '0756589100', 'mbuya', 'AKANKUNDA', 'LONITAH', '22', 1, '2025-11-06 04:00:27', '2025-11-06 04:18:21', '21:59:00', '09:17:00', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `visitor_notifications`
--

CREATE TABLE `visitor_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `visitor_id` bigint(20) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_username_unique` (`username`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `feeds`
--
ALTER TABLE `feeds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `residents`
--
ALTER TABLE `residents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `residents_phone_index` (`phone`),
  ADD KEY `residents_room_number_index` (`room_number`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `visitors`
--
ALTER TABLE `visitors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `visitor_notifications`
--
ALTER TABLE `visitor_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `visitor_notifications_visitor_id_foreign` (`visitor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feeds`
--
ALTER TABLE `feeds`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `residents`
--
ALTER TABLE `residents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `visitors`
--
ALTER TABLE `visitors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `visitor_notifications`
--
ALTER TABLE `visitor_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `visitor_notifications`
--
ALTER TABLE `visitor_notifications`
  ADD CONSTRAINT `visitor_notifications_visitor_id_foreign` FOREIGN KEY (`visitor_id`) REFERENCES `visitors` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
