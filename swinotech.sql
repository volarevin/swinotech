-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 05, 2026 at 12:41 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `swinotech`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `log_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `action_description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `before_value` text COLLATE utf8mb4_unicode_ci,
  `after_value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`log_id`, `user_id`, `action_description`, `before_value`, `after_value`, `created_at`) VALUES
(14, 2, 'User staff logged in', NULL, NULL, '2026-10-29 07:58:43'),
(15, 2, 'Added pig B-005 (boar)', NULL, NULL, '2026-10-29 07:59:01'),
(16, 2, 'Updated pig B-005', 'Tag: B-005; Category: boar; Weight: 167.00 kg; Pen: Pen 1; Status: active', 'Tag: B-005; Category: boar; Weight: 169.00 kg; Pen: Pen 2; Status: active', '2026-10-29 07:59:15'),
(17, 2, 'Updated sow record #903 for B-003', 'Mating: 2026-07-07; Expected: 2026-10-29', 'Mating: 2026-07-08; Expected: 2026-10-30', '2026-10-29 07:59:23'),
(18, 1, 'User admin67 logged in', NULL, NULL, '2026-10-29 07:59:27'),
(19, 1, 'User admin67 logged in', NULL, NULL, '2026-10-29 08:15:49'),
(20, 2, 'User staff logged in', NULL, NULL, '2026-10-29 08:16:00'),
(21, 1, 'User admin67 logged in', NULL, NULL, '2026-10-29 08:17:31'),
(22, 1, 'Created user staff67 (staff)', NULL, 'Username: staff67; Role: Staff', '2026-10-29 08:23:56'),
(23, 1, 'Logged out', NULL, NULL, '2026-10-29 08:41:15'),
(24, 3, 'Logged in', NULL, NULL, '2026-10-29 08:41:18'),
(25, 3, 'Logged out', NULL, NULL, '2026-10-29 08:41:29'),
(26, 3, 'Logged in', NULL, NULL, '2026-10-29 08:41:31'),
(27, 3, 'Recorded mating for sow I-003 (due 2027-02-20)', NULL, NULL, '2026-10-29 08:41:49'),
(28, 3, 'Updated sow record #911 for I-003', 'Mating: 2026-10-29; Expected: 2027-02-20', 'Mating: 2026-10-27; Expected: 2027-02-18', '2026-10-29 08:42:21'),
(29, 3, 'Logged out', NULL, NULL, '2026-10-29 08:42:29'),
(30, 1, 'Logged in', NULL, NULL, '2026-10-29 08:42:30'),
(31, 1, 'Logged out', NULL, NULL, '2026-10-29 08:43:17'),
(32, 3, 'Logged in', NULL, NULL, '2026-10-29 08:43:20'),
(33, 3, 'Updated sow record #911 for I-003', 'Mating: 2026-10-27; Expected: 2027-02-18', 'Mating: 2026-10-26; Expected: 2027-02-17', '2026-10-29 08:43:32'),
(34, 3, 'Logged out', NULL, NULL, '2026-10-29 08:43:49'),
(35, 1, 'Logged in', NULL, NULL, '2026-10-29 08:43:52'),
(36, 1, 'Logged out', NULL, NULL, '2026-10-29 08:44:05'),
(37, 2, 'Logged in', NULL, NULL, '2026-10-29 08:44:07'),
(38, 2, 'Updated sow record #911 for I-003', 'Mating: 2026-10-26; Expected: 2027-02-17', 'Mating: 2026-10-27; Expected: 2027-02-18', '2026-10-29 08:44:18'),
(39, 2, 'Logged out', NULL, NULL, '2026-10-29 08:44:19'),
(40, 1, 'Logged in', NULL, NULL, '2026-10-29 08:44:20'),
(41, 1, 'Logged out', NULL, NULL, '2026-10-29 08:47:12'),
(42, 3, 'Logged in', NULL, NULL, '2026-10-29 08:47:15'),
(43, 3, 'Added pig S-012 (sow)', NULL, NULL, '2026-10-29 08:47:33'),
(44, 3, 'Updated pig S-012', 'Tag: S-012; Category: sow; Weight: 155.00 kg; Pen: Pen 1; Status: active', 'Tag: S-012; Category: sow; Weight: 158.02 kg; Pen: Pen 1; Status: active', '2026-10-29 08:47:51'),
(45, 3, 'Logged out', NULL, NULL, '2026-10-29 08:47:56'),
(46, 1, 'Logged in', NULL, NULL, '2026-10-29 08:47:59'),
(47, 1, 'Marked pig S-012 as dead', NULL, NULL, '2026-10-29 08:59:46'),
(48, 1, 'Updated pig S-012', 'Tag: S-012; Category: sow; Weight: 158.02 kg; Pen: Pen 1; Status: dead', 'Tag: S-012; Category: sow; Weight: 158.02 kg; Pen: Pen 1; Status: active', '2026-10-29 09:00:00'),
(49, 1, 'Logged out', NULL, NULL, '2026-10-29 09:20:09'),
(50, 3, 'Logged in', NULL, NULL, '2026-10-29 09:20:13'),
(51, 3, 'Marked pig S-012 as dead', NULL, NULL, '2026-10-29 09:20:40'),
(52, 3, 'Logged out', NULL, NULL, '2026-10-29 09:20:48'),
(53, 2, 'Logged in', NULL, NULL, '2026-10-29 09:20:50'),
(54, 2, 'Updated pig S-012', 'Tag: S-012; Category: sow; Weight: 158.02 kg; Pen: Pen 1; Status: dead', 'Tag: S-012; Category: sow; Weight: 158.02 kg; Pen: Pen 1; Status: active', '2026-10-29 09:20:56'),
(55, 2, 'Logged out', NULL, NULL, '2026-10-29 09:20:57'),
(56, 1, 'Logged in', NULL, NULL, '2026-10-29 09:21:00'),
(57, 1, 'Logged out', NULL, NULL, '2026-10-29 09:33:27'),
(58, 2, 'Logged in', NULL, NULL, '2026-10-29 09:34:35'),
(59, 2, 'Logged out', NULL, NULL, '2026-10-29 09:34:43'),
(60, 1, 'Logged in', NULL, NULL, '2026-10-29 09:40:43'),
(61, 1, 'Created sale #1034 to buyer Rene Baterbonia for ₱38700', NULL, NULL, '2026-10-29 09:41:37'),
(62, 1, 'Logged out', NULL, NULL, '2026-10-29 10:11:22'),
(63, 2, 'Logged in', NULL, NULL, '2026-10-29 10:11:23'),
(64, 2, 'Logged out', NULL, NULL, '2026-10-29 10:13:34'),
(65, 1, 'Logged in', NULL, NULL, '2026-10-29 10:13:36'),
(66, 1, 'Logged out', NULL, NULL, '2026-10-29 10:13:54'),
(67, 1, 'Logged in', NULL, NULL, '2026-11-10 03:44:50'),
(68, 1, 'Logged in', NULL, NULL, '2026-11-10 03:58:26'),
(69, 1, 'Logged in', NULL, NULL, '2026-11-10 06:08:15'),
(70, 1, 'Logged out', NULL, NULL, '2026-11-10 07:12:47'),
(71, 3, 'Logged in', NULL, NULL, '2026-11-10 07:13:00'),
(72, 3, 'Logged out', NULL, NULL, '2026-11-10 07:14:00'),
(73, 1, 'Logged in', NULL, NULL, '2026-11-10 07:14:26'),
(74, 1, 'Created sale #1035 to buyer Lucy for ₱43000', NULL, NULL, '2026-11-10 07:31:02'),
(75, 1, 'Logged in', NULL, NULL, '2026-11-22 08:45:03'),
(76, 1, 'Logged in', NULL, NULL, '2026-12-04 03:10:16'),
(77, 1, 'Logged out', NULL, NULL, '2026-12-04 03:52:32'),
(78, 3, 'Logged in', NULL, NULL, '2026-12-04 03:52:36'),
(79, 3, 'Logged out', NULL, NULL, '2026-12-04 03:56:19'),
(80, 1, 'Logged in', NULL, NULL, '2026-12-04 03:59:06'),
(81, 1, 'Added pig P-001 (piglet)', NULL, NULL, '2026-12-04 04:11:46'),
(82, 1, 'Recorded mating for sow I-001 (due 2026-11-14)', NULL, NULL, '2026-12-04 04:13:09'),
(83, 1, 'Marked sow record #912 as farrowed (3 piglets)', 'Status: pregnant; Piglets: 0', 'Status: farrowed; Piglets: 3', '2026-12-04 04:13:31'),
(84, 1, 'Recorded mating for sow I-001 (due 2027-03-28)', NULL, NULL, '2026-12-04 04:22:32'),
(85, 1, 'Marked sow record #908 as farrowed (2 piglets)', 'Status: pregnant; Piglets: 0', 'Status: farrowed; Piglets: 2', '2026-12-04 04:23:06'),
(86, 1, 'Logged in', NULL, NULL, '2026-12-04 05:29:59'),
(87, 1, 'Logged out', NULL, NULL, '2026-12-04 06:30:53'),
(88, 3, 'Logged in', NULL, NULL, '2026-12-04 06:30:57'),
(89, 3, 'Logged out', NULL, NULL, '2026-12-04 06:31:18'),
(90, 1, 'Logged in', NULL, NULL, '2026-12-04 06:31:21'),
(91, 1, 'Logged out', NULL, NULL, '2026-12-04 07:46:21'),
(92, 1, 'Logged out', NULL, NULL, '2026-12-04 09:20:45'),
(93, 1, 'Logged in', NULL, NULL, '2026-12-05 11:52:06'),
(94, 1, 'Logged out', NULL, NULL, '2026-12-05 12:29:35'),
(95, 3, 'Logged in', NULL, NULL, '2026-12-05 12:29:39'),
(96, 3, 'Updated pig S-013', 'Tag: I-010; Category: sow; Weight: 27.00 kg; Pen: Pen 12; Status: dead', 'Tag: S-013; Category: sow; Weight: 27.00 kg; Pen: Pen 12; Status: dead', '2026-12-05 12:30:02'),
(97, 3, 'Updated pig S-014', 'Tag: I-009; Category: sow; Weight: 26.00 kg; Pen: Pen 12; Status: active', 'Tag: S-014; Category: sow; Weight: 26.00 kg; Pen: Pen 12; Status: active', '2026-12-05 12:30:12'),
(98, 3, 'Updated pig S-015', 'Tag: I-008; Category: sow; Weight: 25.00 kg; Pen: Pen 12; Status: active', 'Tag: S-015; Category: sow; Weight: 25.00 kg; Pen: Pen 12; Status: active', '2026-12-05 12:30:20'),
(99, 3, 'Updated pig S-016', 'Tag: I-007; Category: sow; Weight: 24.00 kg; Pen: Pen 12; Status: active', 'Tag: S-016; Category: sow; Weight: 24.00 kg; Pen: Pen 12; Status: active', '2026-12-05 12:30:29'),
(100, 3, 'Updated pig S-017', 'Tag: I-006; Category: sow; Weight: 23.00 kg; Pen: Pen 11; Status: active', 'Tag: S-017; Category: sow; Weight: 23.00 kg; Pen: Pen 11; Status: active', '2026-12-05 12:30:36'),
(101, 3, 'Updated pig S-018', 'Tag: I-005; Category: sow; Weight: 22.00 kg; Pen: Pen 11; Status: active', 'Tag: S-018; Category: sow; Weight: 22.00 kg; Pen: Pen 11; Status: active', '2026-12-05 12:30:44'),
(102, 3, 'Marked pig I-004 as dead', NULL, NULL, '2026-12-05 12:30:50'),
(103, 3, 'Updated pig S-019', 'Tag: I-004; Category: sow; Weight: 20.00 kg; Pen: Pen 11; Status: dead', 'Tag: S-019; Category: sow; Weight: 20.00 kg; Pen: Pen 11; Status: dead', '2026-12-05 12:31:26'),
(104, 3, 'Updated pig S-020', 'Tag: I-003; Category: sow; Weight: 19.00 kg; Pen: Pen 11; Status: active', 'Tag: S-020; Category: sow; Weight: 19.00 kg; Pen: Pen 11; Status: active', '2026-12-05 12:31:41'),
(105, 3, 'Updated pig S-021', 'Tag: I-002; Category: sow; Weight: 21.00 kg; Pen: Pen 7; Status: active', 'Tag: S-021; Category: sow; Weight: 21.00 kg; Pen: Pen 7; Status: active', '2026-12-05 12:31:48'),
(106, 3, 'Updated pig S-022', 'Tag: I-001; Category: sow; Weight: 18.00 kg; Pen: Pen 6; Status: active', 'Tag: S-022; Category: sow; Weight: 18.00 kg; Pen: Pen 6; Status: active', '2026-12-05 12:31:54'),
(107, 3, 'Logged out', NULL, NULL, '2026-12-05 12:32:15'),
(108, 1, 'Logged in', NULL, NULL, '2026-12-05 12:32:18');

-- --------------------------------------------------------

--
-- Table structure for table `device_settings`
--

CREATE TABLE `device_settings` (
  `setting_id` tinyint UNSIGNED NOT NULL,
  `device_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ESP32-01',
  `device_token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `device_settings`
--

INSERT INTO `device_settings` (`setting_id`, `device_name`, `device_token`) VALUES
(1, 'ESP32', '471424b8d2387bb4efc43274507ae44dafcbea8ec09b7ca1');

-- --------------------------------------------------------

--
-- Table structure for table `farm_profile`
--

CREATE TABLE `farm_profile` (
  `profile_id` tinyint UNSIGNED NOT NULL,
  `farm_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `heat_threshold` decimal(5,2) NOT NULL DEFAULT '32.00',
  `due_soon_days` tinyint UNSIGNED NOT NULL DEFAULT '7'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `farm_profile`
--

INSERT INTO `farm_profile` (`profile_id`, `farm_name`, `owner_name`, `location`, `heat_threshold`, `due_soon_days`) VALUES
(1, 'JUN\'S PIGGERY', 'ROGELIO', 'Batangas, Philippines', 32.00, 7);

-- --------------------------------------------------------

--
-- Table structure for table `monitoring_settings`
--

CREATE TABLE `monitoring_settings` (
  `setting_id` tinyint UNSIGNED NOT NULL,
  `refresh_interval_seconds` smallint UNSIGNED NOT NULL DEFAULT '10'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `monitoring_settings`
--

INSERT INTO `monitoring_settings` (`setting_id`, `refresh_interval_seconds`) VALUES
(1, 10);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `event_type` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `href` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `read_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `user_id`, `event_type`, `title`, `message`, `icon`, `tone`, `href`, `created_at`, `read_at`) VALUES
(1, 1, 'pig_updated', 'Sow record updated', 'S-013 · Sow · 27.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=124', '2026-12-05 12:30:02', NULL),
(2, 2, 'pig_updated', 'Sow record updated', 'S-013 · Sow · 27.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=124', '2026-12-05 12:30:02', NULL),
(3, 3, 'pig_updated', 'Sow record updated', 'S-013 · Sow · 27.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=124', '2026-12-05 12:30:02', '2026-12-05 12:32:10'),
(4, 1, 'pig_updated', 'Sow record updated', 'S-014 · Sow · 26.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=123', '2026-12-05 12:30:12', NULL),
(5, 2, 'pig_updated', 'Sow record updated', 'S-014 · Sow · 26.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=123', '2026-12-05 12:30:12', NULL),
(6, 3, 'pig_updated', 'Sow record updated', 'S-014 · Sow · 26.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=123', '2026-12-05 12:30:12', '2026-12-05 12:32:10'),
(7, 1, 'pig_updated', 'Sow record updated', 'S-015 · Sow · 25.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=122', '2026-12-05 12:30:20', NULL),
(8, 2, 'pig_updated', 'Sow record updated', 'S-015 · Sow · 25.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=122', '2026-12-05 12:30:20', NULL),
(9, 3, 'pig_updated', 'Sow record updated', 'S-015 · Sow · 25.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=122', '2026-12-05 12:30:20', '2026-12-05 12:32:10'),
(10, 1, 'pig_updated', 'Sow record updated', 'S-016 · Sow · 24.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=121', '2026-12-05 12:30:29', NULL),
(11, 2, 'pig_updated', 'Sow record updated', 'S-016 · Sow · 24.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=121', '2026-12-05 12:30:29', NULL),
(12, 3, 'pig_updated', 'Sow record updated', 'S-016 · Sow · 24.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=121', '2026-12-05 12:30:29', '2026-12-05 12:32:09'),
(13, 1, 'pig_updated', 'Sow record updated', 'S-017 · Sow · 23.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=120', '2026-12-05 12:30:36', NULL),
(14, 2, 'pig_updated', 'Sow record updated', 'S-017 · Sow · 23.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=120', '2026-12-05 12:30:36', NULL),
(15, 3, 'pig_updated', 'Sow record updated', 'S-017 · Sow · 23.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=120', '2026-12-05 12:30:36', '2026-12-05 12:32:09'),
(16, 1, 'pig_updated', 'Sow record updated', 'S-018 · Sow · 22.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=119', '2026-12-05 12:30:44', NULL),
(17, 2, 'pig_updated', 'Sow record updated', 'S-018 · Sow · 22.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=119', '2026-12-05 12:30:44', NULL),
(18, 3, 'pig_updated', 'Sow record updated', 'S-018 · Sow · 22.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=119', '2026-12-05 12:30:44', '2026-12-05 12:32:08'),
(19, 1, 'pig_dead', 'Sow marked dead', 'I-004 · Sow · 20.00 kg · Pen 11', 'heart-crack', 'danger', 'pigs/edit.php?id=118', '2026-12-05 12:30:50', NULL),
(20, 2, 'pig_dead', 'Sow marked dead', 'I-004 · Sow · 20.00 kg · Pen 11', 'heart-crack', 'danger', 'pigs/edit.php?id=118', '2026-12-05 12:30:50', NULL),
(21, 3, 'pig_dead', 'Sow marked dead', 'I-004 · Sow · 20.00 kg · Pen 11', 'heart-crack', 'danger', 'pigs/edit.php?id=118', '2026-12-05 12:30:50', '2026-12-05 12:32:08'),
(22, 1, 'pig_updated', 'Sow record updated', 'S-019 · Sow · 20.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=118', '2026-12-05 12:31:26', '2026-12-05 12:33:27'),
(23, 2, 'pig_updated', 'Sow record updated', 'S-019 · Sow · 20.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=118', '2026-12-05 12:31:26', NULL),
(24, 3, 'pig_updated', 'Sow record updated', 'S-019 · Sow · 20.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=118', '2026-12-05 12:31:26', '2026-12-05 12:32:08'),
(25, 1, 'pig_updated', 'Sow record updated', 'S-020 · Sow · 19.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=117', '2026-12-05 12:31:41', NULL),
(26, 2, 'pig_updated', 'Sow record updated', 'S-020 · Sow · 19.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=117', '2026-12-05 12:31:41', NULL),
(27, 3, 'pig_updated', 'Sow record updated', 'S-020 · Sow · 19.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=117', '2026-12-05 12:31:41', '2026-12-05 12:32:08'),
(28, 1, 'pig_updated', 'Sow record updated', 'S-021 · Sow · 21.00 kg · Pen 7', 'heart-pulse', 'brand', 'pigs/edit.php?id=107', '2026-12-05 12:31:48', NULL),
(29, 2, 'pig_updated', 'Sow record updated', 'S-021 · Sow · 21.00 kg · Pen 7', 'heart-pulse', 'brand', 'pigs/edit.php?id=107', '2026-12-05 12:31:48', NULL),
(30, 3, 'pig_updated', 'Sow record updated', 'S-021 · Sow · 21.00 kg · Pen 7', 'heart-pulse', 'brand', 'pigs/edit.php?id=107', '2026-12-05 12:31:48', '2026-12-05 12:32:07'),
(31, 1, 'pig_updated', 'Sow record updated', 'S-022 · Sow · 18.00 kg · Pen 6', 'heart-pulse', 'brand', 'pigs/edit.php?id=106', '2026-12-05 12:31:54', NULL),
(32, 2, 'pig_updated', 'Sow record updated', 'S-022 · Sow · 18.00 kg · Pen 6', 'heart-pulse', 'brand', 'pigs/edit.php?id=106', '2026-12-05 12:31:54', NULL),
(33, 3, 'pig_updated', 'Sow record updated', 'S-022 · Sow · 18.00 kg · Pen 6', 'heart-pulse', 'brand', 'pigs/edit.php?id=106', '2026-12-05 12:31:54', '2026-12-05 12:32:07');

-- --------------------------------------------------------

--
-- Table structure for table `pigs`
--

CREATE TABLE `pigs` (
  `pig_id` int UNSIGNED NOT NULL,
  `tag_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('boar','fattener','sow','piglet') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight` decimal(10,2) NOT NULL,
  `pen_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','sold','dead') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `date_added` date NOT NULL DEFAULT (curdate())
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pigs`
--

INSERT INTO `pigs` (`pig_id`, `tag_number`, `category`, `weight`, `pen_number`, `status`, `date_added`) VALUES
(101, 'B-001', 'boar', 184.00, 'Pen 1', 'sold', '2026-06-03'),
(102, 'B-002', 'boar', 195.00, 'Pen 2', 'sold', '2026-06-04'),
(103, 'B-003', 'boar', 206.00, 'Pen 3', 'active', '2026-06-05'),
(104, 'F-001', 'fattener', 96.00, 'Pen 4', 'sold', '2026-06-06'),
(105, 'F-002', 'fattener', 99.00, 'Pen 5', 'sold', '2026-06-07'),
(106, 'S-022', 'sow', 18.00, 'Pen 6', 'active', '2026-06-08'),
(107, 'S-021', 'sow', 21.00, 'Pen 7', 'active', '2026-06-09'),
(108, 'S-001', 'fattener', 140.00, 'Pen 8', 'active', '2026-06-10'),
(109, 'S-002', 'fattener', 142.00, 'Pen 8', 'active', '2026-06-11'),
(110, 'S-003', 'fattener', 145.00, 'Pen 8', 'active', '2026-06-12'),
(111, 'F-003', 'fattener', 101.00, 'Pen 9', 'sold', '2026-06-13'),
(112, 'F-004', 'fattener', 104.00, 'Pen 9', 'active', '2026-06-14'),
(113, 'F-005', 'fattener', 107.00, 'Pen 9', 'active', '2026-06-15'),
(114, 'F-006', 'fattener', 109.00, 'Pen 9', 'active', '2026-06-16'),
(115, 'F-007', 'fattener', 112.00, 'Pen 10', 'active', '2026-06-17'),
(116, 'F-008', 'fattener', 115.00, 'Pen 10', 'active', '2026-06-18'),
(117, 'S-020', 'sow', 19.00, 'Pen 11', 'active', '2026-06-19'),
(118, 'S-019', 'sow', 20.00, 'Pen 11', 'dead', '2026-06-20'),
(119, 'S-018', 'sow', 22.00, 'Pen 11', 'active', '2026-06-21'),
(120, 'S-017', 'sow', 23.00, 'Pen 11', 'active', '2026-06-22'),
(121, 'S-016', 'sow', 24.00, 'Pen 12', 'active', '2026-06-23'),
(122, 'S-015', 'sow', 25.00, 'Pen 12', 'active', '2026-06-24'),
(123, 'S-014', 'sow', 26.00, 'Pen 12', 'active', '2026-06-25'),
(124, 'S-013', 'sow', 27.00, 'Pen 12', 'dead', '2026-06-26'),
(125, 'S-004', 'fattener', 138.00, 'Pen 13', 'active', '2026-06-27'),
(126, 'S-005', 'fattener', 141.00, 'Pen 13', 'dead', '2026-06-28'),
(127, 'S-006', 'sow', 143.00, 'Pen 13', 'active', '2026-06-29'),
(128, 'S-007', 'sow', 146.00, 'Pen 13', 'active', '2026-06-30'),
(129, 'S-008', 'sow', 148.00, 'Pen 1', 'sold', '2026-07-01'),
(130, 'S-009', 'fattener', 150.00, 'Pen 13', 'dead', '2026-07-02'),
(131, 'S-010', 'sow', 178.00, 'Pen 1', 'active', '2026-10-28'),
(132, 'S-011', 'sow', 195.00, 'Pen 1', 'active', '2026-10-28'),
(133, 'B-004', 'boar', 195.00, 'Pen 2', 'active', '2026-10-29'),
(134, 'B-005', 'boar', 169.00, 'Pen 2', 'active', '2026-10-29'),
(135, 'S-012', 'sow', 158.02, 'Pen 1', 'active', '2026-10-29'),
(136, 'P-001', 'piglet', 4.00, 'Pen 1', 'active', '2026-12-04'),
(137, 'P-002', 'piglet', 4.00, 'Pen 6', 'active', '2026-12-04'),
(138, 'P-003', 'piglet', 4.00, 'Pen 6', 'active', '2026-12-04'),
(139, 'P-004', 'piglet', 4.00, 'Pen 6', 'active', '2026-12-04'),
(140, 'P-005', 'piglet', 3.00, 'Pen 11', 'active', '2026-12-04'),
(141, 'P-006', 'piglet', 4.00, 'Pen 11', 'active', '2026-12-04');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sale_id` int UNSIGNED NOT NULL,
  `buyer_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sale_date` date NOT NULL DEFAULT (curdate()),
  `total_amount` decimal(12,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`sale_id`, `buyer_name`, `sale_date`, `total_amount`) VALUES
(1031, 'Northgate Meat Traders', '2026-10-26', 35911.00),
(1032, 'Rene Baterbonia', '2026-10-28', 23400.00),
(1033, 'Rene Baterbonia', '2026-10-28', 11520.00),
(1034, 'Rene Baterbonia', '2026-10-29', 38700.00),
(1035, 'Lucy', '2026-11-10', 43000.00);

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `sale_item_id` int UNSIGNED NOT NULL,
  `sale_id` int UNSIGNED NOT NULL,
  `pig_id` int UNSIGNED NOT NULL,
  `sold_weight` decimal(10,2) NOT NULL,
  `price_per_kg` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sale_items`
--

INSERT INTO `sale_items` (`sale_item_id`, `sale_id`, `pig_id`, `sold_weight`, `price_per_kg`) VALUES
(1, 1032, 102, 195.00, 120.00),
(2, 1033, 104, 96.00, 120.00),
(3, 1034, 101, 184.00, 113.00),
(4, 1034, 129, 148.00, 121.00),
(5, 1035, 111, 101.00, 215.00),
(6, 1035, 105, 99.00, 215.00);

-- --------------------------------------------------------

--
-- Table structure for table `sensor_logs`
--

CREATE TABLE `sensor_logs` (
  `log_id` int UNSIGNED NOT NULL,
  `device_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ESP32-01',
  `temperature` decimal(6,2) NOT NULL,
  `humidity` decimal(6,2) NOT NULL,
  `recorded_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sensor_logs`
--

INSERT INTO `sensor_logs` (`log_id`, `device_id`, `temperature`, `humidity`, `recorded_at`) VALUES
(4001, 'ESP32-01', 33.40, 71.20, '2026-10-28 08:30:00'),
(4002, 'ESP32', 1.30, 11.80, '2026-11-10 14:55:14'),
(4003, 'ESP32', 1.30, 12.80, '2026-11-10 14:55:24'),
(4004, 'ESP32', 1.30, 13.00, '2026-11-10 14:55:42'),
(4005, 'ESP32', 1.40, 12.70, '2026-11-10 14:55:52'),
(4006, 'ESP32', 1.30, 11.80, '2026-11-10 14:56:02'),
(4007, 'ESP32', 1.40, 11.50, '2026-11-10 14:56:12'),
(4008, 'ESP32', 1.40, 11.60, '2026-11-10 14:56:23'),
(4009, 'ESP32', 1.40, 11.50, '2026-11-10 14:56:33'),
(4010, 'ESP32', 1.40, 11.60, '2026-11-10 14:56:43'),
(4011, 'ESP32', 1.40, 11.50, '2026-11-10 14:56:54'),
(4012, 'ESP32', 1.40, 11.90, '2026-11-10 14:57:04'),
(4013, 'ESP32', 1.50, 18.80, '2026-11-10 14:57:14'),
(4014, 'ESP32', 1.50, 13.90, '2026-11-10 14:57:24'),
(4015, 'ESP32', 1.50, 11.60, '2026-11-10 14:57:35'),
(4016, 'ESP32', 1.50, 11.40, '2026-11-10 14:57:45'),
(4017, 'ESP32', 1.50, 11.40, '2026-11-10 14:57:55'),
(4018, 'ESP32', 1.50, 11.40, '2026-11-10 14:58:05'),
(4019, 'ESP32', 1.50, 11.40, '2026-11-10 14:58:16'),
(4020, 'ESP32', 1.50, 11.40, '2026-11-10 14:58:26'),
(4021, 'ESP32', 1.40, 11.40, '2026-11-10 14:58:36'),
(4022, 'ESP32', 1.40, 11.50, '2026-11-10 14:58:47'),
(4023, 'ESP32', 1.40, 11.50, '2026-11-10 14:58:57'),
(4024, 'ESP32', 1.40, 11.50, '2026-11-10 14:59:07'),
(4025, 'ESP32', 1.50, 12.90, '2026-11-10 14:59:18'),
(4026, 'ESP32', 1.50, 11.50, '2026-11-10 14:59:28'),
(4027, 'ESP32', 1.40, 11.50, '2026-11-10 14:59:38'),
(4028, 'ESP32', 1.40, 11.50, '2026-11-10 15:00:34'),
(4029, 'ESP32', 1.40, 11.50, '2026-11-10 15:00:44'),
(4030, 'ESP32', 1.40, 12.20, '2026-11-10 15:00:54'),
(4031, 'ESP32', 1.50, 11.50, '2026-11-10 15:01:05'),
(4032, 'ESP32', 1.40, 11.60, '2026-11-10 15:01:15'),
(4033, 'ESP32', 1.40, 11.60, '2026-11-10 15:01:25'),
(4034, 'ESP32', 1.40, 11.70, '2026-11-10 15:01:35'),
(4035, 'ESP32', 1.40, 11.60, '2026-11-10 15:01:46'),
(4036, 'ESP32', 1.40, 11.70, '2026-11-10 15:01:56'),
(4037, 'ESP32', 1.40, 11.50, '2026-11-10 15:02:06'),
(4038, 'ESP32', 1.40, 11.60, '2026-11-10 15:02:17'),
(4039, 'ESP32', 1.40, 11.60, '2026-11-10 15:02:27'),
(4040, 'ESP32', 1.40, 11.70, '2026-11-10 15:02:37'),
(4041, 'ESP32', 1.30, 11.70, '2026-11-10 15:02:47'),
(4042, 'ESP32', 1.30, 11.70, '2026-11-10 15:02:58'),
(4043, 'ESP32', 1.30, 11.80, '2026-11-10 15:03:08'),
(4044, 'ESP32', 1.30, 11.90, '2026-11-10 15:03:18'),
(4045, 'ESP32', 1.30, 12.00, '2026-11-10 15:03:28'),
(4046, 'ESP32', 1.20, 11.90, '2026-11-10 15:03:38'),
(4047, 'ESP32', 1.20, 12.00, '2026-11-10 15:03:49'),
(4048, 'ESP32', 1.20, 12.10, '2026-11-10 15:03:59'),
(4049, 'ESP32', 1.20, 12.20, '2026-11-10 15:04:09'),
(4050, 'ESP32', 1.20, 12.20, '2026-11-10 15:04:19'),
(4051, 'ESP32', 1.20, 12.20, '2026-11-10 15:04:29'),
(4052, 'ESP32', 1.20, 12.20, '2026-11-10 15:04:39'),
(4053, 'ESP32', 1.10, 12.70, '2026-11-10 15:09:05'),
(4054, 'ESP32', 1.10, 12.80, '2026-11-10 15:09:15'),
(4055, 'ESP32', 1.10, 12.60, '2026-11-10 15:09:25'),
(4056, 'ESP32', 1.20, 12.60, '2026-11-10 15:09:35'),
(4057, 'ESP32', 1.20, 12.50, '2026-11-10 15:09:46'),
(4058, 'ESP32', 1.20, 12.50, '2026-11-10 15:09:56'),
(4059, 'ESP32', 1.20, 12.60, '2026-11-10 15:10:06'),
(4060, 'ESP32', 1.20, 12.50, '2026-11-10 15:10:16'),
(4061, 'ESP32', 1.20, 12.40, '2026-11-10 15:10:27'),
(4062, 'ESP32', 1.20, 12.40, '2026-11-10 15:10:37'),
(4063, 'ESP32', 1.30, 12.40, '2026-11-10 15:10:47'),
(4064, 'ESP32', 1.30, 12.60, '2026-11-10 15:10:57'),
(4065, 'ESP32', 1.30, 12.70, '2026-11-10 15:11:08'),
(4066, 'ESP32', 1.30, 12.60, '2026-11-10 15:11:18'),
(4067, 'ESP32', 1.40, 12.60, '2026-11-10 15:11:28'),
(4068, 'ESP32', 1.40, 12.50, '2026-11-10 15:11:38'),
(4069, 'ESP32', 1.40, 12.40, '2026-11-10 15:11:49'),
(4070, 'ESP32', 1.40, 12.40, '2026-11-10 15:11:59'),
(4071, 'ESP32', 1.40, 12.40, '2026-11-10 15:12:09'),
(4072, 'ESP32', 1.40, 12.20, '2026-11-10 15:12:19'),
(4073, 'ESP32', 1.40, 12.20, '2026-11-10 15:12:30'),
(4074, 'ESP32', 1.40, 12.20, '2026-11-10 15:12:40'),
(4075, 'ESP32', 1.40, 12.40, '2026-11-10 15:12:50'),
(4076, 'ESP32', 1.40, 12.50, '2026-11-10 15:13:00'),
(4077, 'ESP32', 1.30, 13.20, '2026-11-10 15:13:15'),
(4078, 'ESP32', 1.30, 12.60, '2026-11-10 15:13:26'),
(4079, 'ESP32', 1.30, 12.70, '2026-11-10 15:13:41'),
(4080, 'ESP32', 1.40, 11.10, '2026-11-10 15:16:29'),
(4081, 'ESP32', 1.40, 10.90, '2026-11-10 15:16:39'),
(4082, 'ESP32', 1.40, 11.00, '2026-11-10 15:16:50'),
(4083, 'ESP32', 1.40, 11.70, '2026-11-10 15:17:00'),
(4084, 'ESP32', 1.30, 12.50, '2026-11-10 15:17:10'),
(4085, 'ESP32', 1.20, 12.60, '2026-11-10 15:17:20'),
(4086, 'ESP32', 1.10, 12.90, '2026-11-10 15:17:31'),
(4087, 'ESP32', 1.10, 13.00, '2026-11-10 15:17:41'),
(4088, 'ESP32', 1.00, 13.30, '2026-11-10 15:17:51'),
(4089, 'ESP32', 1.00, 13.50, '2026-11-10 15:18:01'),
(4090, 'ESP32', 2.50, 13.60, '2026-11-10 15:18:11'),
(4091, 'ESP32', 2.50, 13.80, '2026-11-10 15:18:27'),
(4092, 'ESP32', 2.50, 13.90, '2026-11-10 15:18:37'),
(4093, 'ESP32', 2.40, 14.00, '2026-11-10 15:18:47'),
(4094, 'ESP32', 2.40, 14.00, '2026-11-10 15:18:57'),
(4095, 'ESP32', 2.40, 14.10, '2026-11-10 15:19:07'),
(4096, 'ESP32', 2.40, 14.10, '2026-11-10 15:19:18'),
(4097, 'ESP32', 2.40, 14.30, '2026-11-10 15:19:28'),
(4098, 'ESP32', 2.40, 14.20, '2026-11-10 15:19:38'),
(4099, 'ESP32', 2.40, 14.30, '2026-11-10 15:19:48'),
(4100, 'ESP32', 2.40, 14.50, '2026-11-10 15:19:59'),
(4101, 'ESP32', 2.40, 14.30, '2026-11-10 15:20:09'),
(4102, 'ESP32', 2.40, 14.40, '2026-11-10 15:20:19'),
(4103, 'ESP32', 2.40, 14.40, '2026-11-10 15:20:29'),
(4104, 'ESP32', 2.30, 14.40, '2026-11-10 15:20:39'),
(4105, 'ESP32', 2.40, 14.50, '2026-11-10 15:20:50'),
(4106, 'ESP32', 2.30, 14.50, '2026-11-10 15:21:00'),
(4107, 'ESP32', 2.40, 14.60, '2026-11-10 15:21:10'),
(4108, 'ESP32', 2.30, 14.50, '2026-11-10 15:21:20'),
(4109, 'ESP32', 2.30, 14.60, '2026-11-10 15:21:31'),
(4110, 'ESP32', 2.40, 14.60, '2026-11-10 15:21:41'),
(4111, 'ESP32', 2.30, 14.60, '2026-11-10 15:21:51'),
(4112, 'ESP32', 2.30, 14.70, '2026-11-10 15:22:01'),
(4113, 'ESP32', 2.30, 14.70, '2026-11-10 15:22:11'),
(4114, 'ESP32', 2.30, 14.70, '2026-11-10 15:22:22'),
(4115, 'ESP32', 2.30, 14.70, '2026-11-10 15:22:32'),
(4116, 'ESP32', 2.30, 14.70, '2026-11-10 15:22:42'),
(4117, 'ESP32', 2.30, 14.80, '2026-11-10 15:22:52'),
(4118, 'ESP32', 2.30, 14.80, '2026-11-10 15:23:03'),
(4119, 'ESP32', 2.30, 14.80, '2026-11-10 15:23:13'),
(4120, 'ESP32', 2.30, 14.90, '2026-11-10 15:23:23'),
(4121, 'ESP32', 2.30, 14.90, '2026-11-10 15:23:33'),
(4122, 'ESP32', 2.40, 14.90, '2026-11-10 15:23:43'),
(4123, 'ESP32', 2.30, 14.90, '2026-11-10 15:23:54'),
(4124, 'ESP32', 2.30, 15.00, '2026-11-10 15:24:04'),
(4125, 'ESP32', 2.30, 15.00, '2026-11-10 15:24:14'),
(4126, 'ESP32', 2.30, 15.00, '2026-11-10 15:24:24'),
(4127, 'ESP32', 2.30, 15.00, '2026-11-10 15:24:34'),
(4128, 'ESP32', 31.80, 64.20, '2026-11-10 15:24:52'),
(4129, 'ESP32', 31.70, 64.30, '2026-11-10 15:25:02'),
(4130, 'ESP32', 31.70, 64.30, '2026-11-10 15:25:12'),
(4131, 'ESP32', 31.70, 64.30, '2026-11-10 15:25:23'),
(4132, 'ESP32', 31.70, 64.40, '2026-11-10 15:25:33'),
(4133, 'ESP32', 31.80, 64.40, '2026-11-10 15:25:43'),
(4134, 'ESP32', 31.70, 64.40, '2026-11-10 15:25:54'),
(4135, 'ESP32', 31.70, 64.40, '2026-11-10 15:26:04'),
(4136, 'ESP32', 31.70, 64.50, '2026-11-10 15:26:14'),
(4137, 'ESP32', 31.70, 64.40, '2026-11-10 15:26:24'),
(4138, 'ESP32', 31.80, 64.40, '2026-11-10 15:26:35'),
(4139, 'ESP32', 31.70, 64.40, '2026-11-10 15:26:45'),
(4140, 'ESP32', 31.70, 64.50, '2026-11-10 15:26:55'),
(4141, 'ESP32', 31.70, 64.50, '2026-11-10 15:27:06'),
(4142, 'ESP32', 31.70, 64.50, '2026-11-10 15:27:16'),
(4143, 'ESP32', 31.80, 64.50, '2026-11-10 15:27:26'),
(4144, 'ESP32', 31.70, 64.40, '2026-11-10 15:27:37'),
(4145, 'ESP32', 31.70, 64.60, '2026-11-10 15:27:47'),
(4146, 'ESP32', 31.70, 64.60, '2026-11-10 15:27:57'),
(4147, 'ESP32', 31.70, 64.60, '2026-11-10 15:28:08'),
(4148, 'ESP32', 31.70, 64.70, '2026-11-10 15:28:18'),
(4149, 'ESP32', 31.70, 64.60, '2026-11-10 15:28:29'),
(4150, 'ESP32', 31.70, 64.60, '2026-11-10 15:28:39'),
(4151, 'ESP32', 31.70, 64.60, '2026-11-10 15:28:50'),
(4152, 'ESP32', 31.70, 64.60, '2026-11-10 15:29:00'),
(4153, 'ESP32', 31.70, 64.60, '2026-11-10 15:29:10'),
(4154, 'ESP32', 31.70, 64.70, '2026-11-10 15:29:20'),
(4155, 'ESP32', 31.70, 64.70, '2026-11-10 15:29:31'),
(4156, 'ESP32', 31.70, 64.60, '2026-11-10 15:29:42'),
(4157, 'ESP32', 31.80, 64.70, '2026-11-10 15:29:52'),
(4158, 'ESP32', 31.70, 64.60, '2026-11-10 15:30:02'),
(4159, 'ESP32', 31.70, 64.60, '2026-11-10 15:30:12'),
(4160, 'ESP32', 31.70, 64.60, '2026-11-10 15:30:22'),
(4161, 'ESP32', 31.70, 64.60, '2026-11-10 15:30:33'),
(4162, 'ESP32', 31.70, 64.70, '2026-11-10 15:30:43'),
(4163, 'ESP32', 31.70, 64.70, '2026-11-10 15:30:53'),
(4164, 'ESP32', 31.70, 64.60, '2026-11-10 15:31:03'),
(4165, 'ESP32', 31.70, 64.60, '2026-11-10 15:31:14'),
(4166, 'ESP32', 31.70, 64.70, '2026-11-10 15:31:24'),
(4167, 'ESP32', 31.70, 64.70, '2026-11-10 15:31:34'),
(4168, 'ESP32', 31.70, 64.70, '2026-11-10 15:31:44'),
(4169, 'ESP32', 31.70, 64.70, '2026-11-10 15:31:54'),
(4170, 'ESP32', 31.70, 64.70, '2026-11-10 15:32:05'),
(4171, 'ESP32', 31.70, 64.80, '2026-11-10 15:32:15'),
(4172, 'ESP32', 31.70, 64.70, '2026-11-10 15:32:25'),
(4173, 'ESP32', 31.70, 64.70, '2026-11-10 15:32:35'),
(4174, 'ESP32', 31.70, 64.70, '2026-11-10 15:32:45'),
(4175, 'ESP32', 31.70, 64.80, '2026-11-10 15:32:55'),
(4176, 'ESP32', 31.70, 64.70, '2026-11-10 15:33:11'),
(4177, 'ESP32', 31.70, 64.60, '2026-11-10 15:33:21'),
(4178, 'ESP32', 31.70, 64.60, '2026-11-10 15:33:31'),
(4179, 'ESP32', 31.70, 64.70, '2026-11-10 15:33:41'),
(4180, 'ESP32', 31.70, 64.60, '2026-11-10 15:33:52'),
(4181, 'ESP32', 31.70, 64.60, '2026-11-10 15:34:02'),
(4182, 'ESP32', 31.70, 64.70, '2026-11-10 15:34:12'),
(4183, 'ESP32', 31.70, 64.70, '2026-11-10 15:34:22'),
(4184, 'ESP32', 31.70, 64.80, '2026-11-10 15:34:33'),
(4185, 'ESP32', 31.70, 64.60, '2026-11-10 15:34:43'),
(4186, 'ESP32', 31.70, 64.70, '2026-11-10 15:34:53'),
(4187, 'ESP32', 31.70, 64.70, '2026-11-10 15:35:03'),
(4188, 'ESP32', 31.70, 64.70, '2026-11-10 15:35:13'),
(4189, 'ESP32', 31.70, 64.70, '2026-11-10 15:35:24'),
(4190, 'ESP32', 31.70, 64.70, '2026-11-10 15:35:34'),
(4191, 'ESP32', 31.70, 64.70, '2026-11-10 15:35:44'),
(4192, 'ESP32', 31.70, 64.70, '2026-11-10 15:35:54'),
(4193, 'ESP32', 31.70, 64.70, '2026-11-10 15:36:04'),
(4194, 'ESP32', 31.70, 64.80, '2026-11-10 15:36:15'),
(4195, 'ESP32', 31.70, 64.80, '2026-11-10 15:36:25'),
(4196, 'ESP32', 31.70, 64.70, '2026-11-10 15:36:35'),
(4197, 'ESP32', 31.70, 64.70, '2026-11-10 15:36:45'),
(4198, 'ESP32', 31.70, 64.80, '2026-11-10 15:36:55'),
(4199, 'ESP32', 31.70, 64.70, '2026-11-10 15:37:06'),
(4200, 'ESP32', 31.70, 64.80, '2026-11-10 15:37:16'),
(4201, 'ESP32', 31.70, 64.80, '2026-11-10 15:37:26'),
(4202, 'ESP32', 31.70, 64.80, '2026-11-10 15:37:36'),
(4203, 'ESP32', 31.70, 64.80, '2026-11-10 15:37:46'),
(4204, 'ESP32', 31.70, 64.80, '2026-11-10 15:37:57'),
(4205, 'ESP32', 31.70, 64.80, '2026-11-10 15:38:07'),
(4206, 'ESP32', 31.70, 64.90, '2026-11-10 15:38:17'),
(4207, 'ESP32', 31.70, 64.90, '2026-11-10 15:38:27'),
(4208, 'ESP32', 31.70, 64.90, '2026-11-10 15:38:37'),
(4209, 'ESP32', 31.70, 64.90, '2026-11-10 15:38:47'),
(4210, 'ESP32', 31.70, 64.90, '2026-11-10 15:38:58'),
(4211, 'ESP32', 31.70, 65.00, '2026-11-10 15:39:08'),
(4212, 'ESP32', 31.70, 65.00, '2026-11-10 15:39:18'),
(4213, 'ESP32', 31.70, 65.00, '2026-11-10 15:39:28'),
(4214, 'ESP32', 31.70, 64.90, '2026-11-10 15:39:38'),
(4215, 'ESP32', 31.70, 65.00, '2026-11-10 15:39:48'),
(4216, 'ESP32', 31.70, 65.00, '2026-11-10 15:39:59'),
(4217, 'ESP32', 31.70, 65.00, '2026-11-10 15:40:09'),
(4218, 'ESP32', 31.70, 65.10, '2026-11-10 15:40:19'),
(4219, 'ESP32', 31.70, 65.10, '2026-11-10 15:40:29'),
(4220, 'ESP32', 31.70, 65.10, '2026-11-10 15:40:40'),
(4221, 'ESP32', 31.70, 65.00, '2026-11-10 15:40:50'),
(4222, 'ESP32', 31.70, 65.00, '2026-11-10 15:41:00'),
(4223, 'ESP32', 31.70, 65.00, '2026-11-10 15:41:10'),
(4224, 'ESP32', 31.80, 65.00, '2026-11-10 15:41:20'),
(4225, 'ESP32', 31.70, 65.10, '2026-11-10 15:41:30'),
(4226, 'ESP32', 31.80, 65.00, '2026-11-10 15:41:40'),
(4227, 'ESP32', 31.80, 65.00, '2026-11-10 15:41:51'),
(4228, 'ESP32', 31.70, 65.10, '2026-11-10 15:42:01'),
(4229, 'ESP32', 31.80, 65.00, '2026-11-10 15:42:11'),
(4230, 'ESP32', 31.80, 65.00, '2026-11-10 15:42:21'),
(4231, 'ESP32', 31.80, 65.10, '2026-11-10 15:42:32'),
(4232, 'ESP32', 31.80, 65.10, '2026-11-10 15:42:42'),
(4233, 'ESP32', 31.80, 65.10, '2026-11-10 15:42:52'),
(4234, 'ESP32', 31.80, 65.10, '2026-11-10 15:43:03'),
(4235, 'ESP32', 31.80, 65.10, '2026-11-10 15:43:13'),
(4236, 'ESP32', 31.80, 65.10, '2026-11-10 15:43:23'),
(4237, 'ESP32', 31.80, 65.20, '2026-11-10 15:43:33'),
(4238, 'ESP32', 31.80, 65.20, '2026-11-10 15:43:43'),
(4239, 'ESP32', 31.80, 65.20, '2026-11-10 15:43:53'),
(4240, 'ESP32', 31.80, 65.10, '2026-11-10 15:44:03'),
(4241, 'ESP32', 31.80, 65.30, '2026-11-10 15:44:14'),
(4242, 'ESP32', 31.80, 65.20, '2026-11-10 15:44:24'),
(4243, 'ESP32', 31.80, 65.20, '2026-11-10 15:44:34'),
(4244, 'ESP32', 31.80, 65.30, '2026-11-10 15:44:44'),
(4245, 'ESP32', 31.80, 65.20, '2026-11-10 15:44:54'),
(4246, 'ESP32', 31.80, 65.20, '2026-11-10 15:45:04'),
(4247, 'ESP32', 31.80, 65.30, '2026-11-10 15:45:14'),
(4248, 'ESP32', 31.80, 65.30, '2026-11-10 15:45:25'),
(4249, 'ESP32', 31.80, 65.30, '2026-11-10 15:45:35'),
(4250, 'ESP32', 31.80, 65.40, '2026-11-10 15:45:45'),
(4251, 'ESP32', 31.80, 65.40, '2026-11-10 15:45:55'),
(4252, 'ESP32', 31.80, 65.40, '2026-11-10 15:46:06'),
(4253, 'ESP32', 31.80, 65.40, '2026-11-10 15:46:16'),
(4254, 'ESP32', 31.80, 65.40, '2026-11-10 15:46:26'),
(4255, 'ESP32', 31.80, 65.50, '2026-11-10 15:46:36'),
(4256, 'ESP32', 31.80, 65.50, '2026-11-10 15:46:46'),
(4257, 'ESP32', 31.80, 65.50, '2026-11-10 15:46:56'),
(4258, 'ESP32', 31.80, 65.50, '2026-11-10 15:47:07'),
(4259, 'ESP32', 31.80, 65.50, '2026-11-10 15:47:17'),
(4260, 'ESP32', 31.80, 65.60, '2026-11-10 15:47:27'),
(4261, 'ESP32', 31.70, 65.60, '2026-11-10 15:47:37'),
(4262, 'ESP32', 31.80, 65.60, '2026-11-10 15:47:48'),
(4263, 'ESP32', 31.80, 65.60, '2026-11-10 15:47:58'),
(4264, 'ESP32', 31.80, 65.60, '2026-11-10 15:48:08'),
(4265, 'ESP32', 31.80, 65.60, '2026-11-10 15:48:18'),
(4266, 'ESP32', 31.80, 65.50, '2026-11-10 15:48:29'),
(4267, 'ESP32', 31.80, 65.60, '2026-11-10 15:48:39'),
(4268, 'ESP32', 31.80, 65.60, '2026-11-10 15:48:49'),
(4269, 'ESP32', 31.80, 65.50, '2026-11-10 15:48:59'),
(4270, 'ESP32', 31.80, 65.60, '2026-11-10 15:49:09'),
(4271, 'ESP32', 31.80, 65.60, '2026-11-10 15:49:19'),
(4272, 'ESP32', 31.80, 65.60, '2026-11-10 15:49:35'),
(4273, 'ESP32', 31.80, 65.60, '2026-11-10 15:49:45'),
(4274, 'ESP32', 31.80, 65.50, '2026-11-10 15:49:55'),
(4275, 'ESP32', 31.80, 65.50, '2026-11-10 15:50:05'),
(4276, 'ESP32', 31.80, 65.60, '2026-11-10 15:50:15'),
(4277, 'ESP32', 31.80, 65.60, '2026-11-10 15:50:25'),
(4278, 'ESP32', 31.80, 65.50, '2026-11-10 15:50:36'),
(4279, 'ESP32', 31.80, 65.50, '2026-11-10 15:50:46'),
(4280, 'ESP32', 31.80, 65.50, '2026-11-10 15:50:56'),
(4281, 'ESP32', 31.80, 65.60, '2026-11-10 15:51:06'),
(4282, 'ESP32', 31.80, 65.60, '2026-11-10 15:51:16'),
(4283, 'ESP32', 31.80, 65.50, '2026-11-10 15:51:27'),
(4284, 'ESP32', 31.80, 65.40, '2026-11-10 15:51:37'),
(4285, 'ESP32', 31.80, 65.50, '2026-11-10 15:51:47'),
(4286, 'ESP32', 31.80, 65.40, '2026-11-10 15:51:57'),
(4287, 'ESP32', 31.80, 65.40, '2026-11-10 15:52:07'),
(4288, 'ESP32', 31.90, 65.40, '2026-11-10 15:52:17'),
(4289, 'ESP32', 31.80, 65.40, '2026-11-10 15:52:27'),
(4290, 'ESP32', 31.80, 65.30, '2026-11-10 15:52:38'),
(4291, 'ESP32', 31.80, 65.40, '2026-11-10 15:52:48'),
(4292, 'ESP32', 31.80, 65.40, '2026-11-10 15:52:58'),
(4293, 'ESP32', 31.80, 65.40, '2026-11-10 15:53:08'),
(4294, 'ESP32', 31.80, 65.40, '2026-11-10 15:53:18'),
(4295, 'ESP32', 31.80, 65.40, '2026-11-10 15:53:28'),
(4296, 'ESP32', 31.80, 65.30, '2026-11-10 15:53:38'),
(4297, 'ESP32', 31.80, 65.30, '2026-11-10 15:53:49'),
(4298, 'ESP32', 31.80, 65.40, '2026-11-10 15:53:59'),
(4299, 'ESP32', 31.80, 65.40, '2026-11-10 15:54:09'),
(4300, 'ESP32', 31.80, 65.40, '2026-11-10 15:54:19'),
(4301, 'ESP32', 31.80, 65.30, '2026-11-10 15:54:29'),
(4302, 'ESP32', 31.80, 65.30, '2026-11-10 15:54:39'),
(4303, 'ESP32', 31.80, 65.30, '2026-11-10 15:54:49'),
(4304, 'ESP32', 31.80, 65.30, '2026-11-10 15:55:00'),
(4305, 'ESP32', 31.80, 65.20, '2026-11-10 15:55:10'),
(4306, 'ESP32', 31.80, 65.30, '2026-11-10 15:55:20');

-- --------------------------------------------------------

--
-- Table structure for table `sow_records`
--

CREATE TABLE `sow_records` (
  `sow_record_id` int UNSIGNED NOT NULL,
  `pig_id` int UNSIGNED NOT NULL,
  `mating_date` date NOT NULL,
  `expected_farrowing_date` date DEFAULT NULL,
  `status` enum('pregnant','farrowed','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pregnant',
  `piglets_born` int UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sow_records`
--

INSERT INTO `sow_records` (`sow_record_id`, `pig_id`, `mating_date`, `expected_farrowing_date`, `status`, `piglets_born`) VALUES
(901, 101, '2026-06-20', '2026-10-12', 'failed', 0),
(903, 103, '2026-07-08', '2026-10-30', 'failed', 0),
(907, 107, '2026-07-08', '2026-10-30', 'farrowed', 6),
(909, 128, '2026-09-11', '2027-01-03', 'pregnant', 0),
(910, 106, '2026-08-13', '2026-12-05', 'farrowed', 0),
(911, 117, '2026-10-27', '2027-02-18', 'pregnant', 0),
(913, 106, '2026-12-04', '2027-03-28', 'pregnant', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int UNSIGNED NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','staff') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin67', '$2y$10$PTMySUDeOqIVH8b2bBXBj.sh0Qjr8zyzfGLg3eonE9vgyufOzUSJG', 'admin', '2026-10-29 07:27:33'),
(2, 'staff', '$2y$10$VG2RcrTFsnKMrpLoLI.LrelIAXultM5wlgG0c0fcJl54iBUXhmu4G', 'staff', '2026-10-29 07:27:33'),
(3, 'staff67', '$2y$10$P1glbBpwEz1/MaUbJ0Y9aO3cNwrLtvxHq64MqOO73sShI3JMw5fsq', 'staff', '2026-10-29 08:23:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `idx_audit_user_id` (`user_id`),
  ADD KEY `idx_audit_created_at` (`created_at`);

--
-- Indexes for table `device_settings`
--
ALTER TABLE `device_settings`
  ADD PRIMARY KEY (`setting_id`);

--
-- Indexes for table `farm_profile`
--
ALTER TABLE `farm_profile`
  ADD PRIMARY KEY (`profile_id`);

--
-- Indexes for table `monitoring_settings`
--
ALTER TABLE `monitoring_settings`
  ADD PRIMARY KEY (`setting_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `idx_notifications_user_read_created` (`user_id`,`read_at`,`created_at`);

--
-- Indexes for table `pigs`
--
ALTER TABLE `pigs`
  ADD PRIMARY KEY (`pig_id`),
  ADD UNIQUE KEY `uq_pigs_tag_number` (`tag_number`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sale_id`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`sale_item_id`),
  ADD UNIQUE KEY `uq_sale_items_pig` (`pig_id`),
  ADD KEY `fk_sale_items_sale` (`sale_id`);

--
-- Indexes for table `sensor_logs`
--
ALTER TABLE `sensor_logs`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `sow_records`
--
ALTER TABLE `sow_records`
  ADD PRIMARY KEY (`sow_record_id`),
  ADD KEY `fk_sow_pig` (`pig_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_users_username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `log_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `pigs`
--
ALTER TABLE `pigs`
  MODIFY `pig_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=142;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sale_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1036;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `sale_item_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `sensor_logs`
--
ALTER TABLE `sensor_logs`
  MODIFY `log_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4307;

--
-- AUTO_INCREMENT for table `sow_records`
--
ALTER TABLE `sow_records`
  MODIFY `sow_record_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=914;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD CONSTRAINT `fk_sale_items_pig` FOREIGN KEY (`pig_id`) REFERENCES `pigs` (`pig_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sale_items_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`sale_id`) ON UPDATE CASCADE;

--
-- Constraints for table `sow_records`
--
ALTER TABLE `sow_records`
  ADD CONSTRAINT `fk_sow_pig` FOREIGN KEY (`pig_id`) REFERENCES `pigs` (`pig_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
