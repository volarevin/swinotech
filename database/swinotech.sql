-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 14, 2026 at 04:45 PM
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
(108, 1, 'Logged in', NULL, NULL, '2026-12-05 12:32:18'),
(109, 1, 'Added pig B-006 (boar)', NULL, NULL, '2026-12-05 13:24:58'),
(110, 1, 'Marked pig B-006 as dead', NULL, NULL, '2026-12-05 13:25:16'),
(111, 1, 'Logged in', NULL, NULL, '2026-12-05 14:41:21'),
(112, 1, 'MOCK: Added pig F-900101 (fattener)', NULL, NULL, '2026-09-08 01:00:00'),
(113, 1, 'MOCK: Added pig F-900102 (fattener)', NULL, NULL, '2026-09-15 01:00:00'),
(114, 1, 'MOCK: Added pig B-900101 (boar)', NULL, NULL, '2026-09-22 01:00:00'),
(115, 1, 'MOCK: Added pig F-900103 (fattener)', NULL, NULL, '2026-10-01 01:00:00'),
(116, 1, 'MOCK: Added pig F-900104 (fattener)', NULL, NULL, '2026-10-09 01:00:00'),
(117, 1, 'MOCK: Added pig S-900101 (sow)', NULL, NULL, '2026-10-14 01:00:00'),
(118, 1, 'MOCK: Added pig F-900105 (fattener)', NULL, NULL, '2026-10-31 01:00:00'),
(119, 1, 'MOCK: Added pig F-900106 (fattener)', NULL, NULL, '2026-11-07 01:00:00'),
(120, 1, 'MOCK: Added pig B-900102 (boar)', NULL, NULL, '2026-11-14 01:00:00'),
(121, 1, 'MOCK: Added pig F-900107 (fattener)', NULL, NULL, '2026-11-21 01:00:00'),
(122, 1, 'MOCK: Added pig S-900102 (sow)', NULL, NULL, '2026-09-12 01:00:00'),
(123, 1, 'MOCK: Added pig S-900103 (sow)', NULL, NULL, '2026-10-04 01:00:00'),
(124, 1, 'MOCK: Added pig B-900103 (boar)', NULL, NULL, '2026-10-20 01:00:00'),
(125, 1, 'MOCK: Added pig F-900108 (fattener)', NULL, NULL, '2026-10-24 01:00:00'),
(126, 1, 'MOCK: Added pig F-900109 (fattener)', NULL, NULL, '2026-11-02 01:00:00'),
(127, 1, 'MOCK: Added pig P-900101 (piglet)', NULL, NULL, '2026-11-05 01:00:00'),
(128, 1, 'MOCK: Added pig P-900102 (piglet)', NULL, NULL, '2026-11-15 01:00:00'),
(129, 1, 'MOCK: Added pig S-900104 (sow)', NULL, NULL, '2026-11-30 01:00:00'),
(130, 1, 'MOCK: Added pig B-900104 (boar)', NULL, NULL, '2026-12-01 01:00:00'),
(131, 1, 'MOCK: Added pig S-900105 (sow)', NULL, NULL, '2026-09-10 01:00:00'),
(132, 1, 'MOCK: Added pig S-900106 (sow)', NULL, NULL, '2026-09-30 01:00:00'),
(133, 1, 'MOCK: Added pig S-900107 (sow)', NULL, NULL, '2026-10-20 01:00:00'),
(134, 1, 'MOCK: Created sale #1036 to buyer MOCK 3M Buyer 01 for PHP 12750.00', NULL, 'Date: 2026-09-18; Pig: F-900101; Weight: 102.00 kg; Price: PHP 125.00/kg; Total: PHP 12750.00', '2026-09-18 04:00:00'),
(135, 1, 'MOCK: Created sale #1037 to buyer MOCK 3M Buyer 02 for PHP 12446.00', NULL, 'Date: 2026-09-29; Pig: F-900102; Weight: 98.00 kg; Price: PHP 127.00/kg; Total: PHP 12446.00', '2026-09-29 04:00:00'),
(136, 1, 'MOCK: Created sale #1038 to buyer MOCK 3M Buyer 03 for PHP 21600.00', NULL, 'Date: 2026-10-08; Pig: B-900101; Weight: 180.00 kg; Price: PHP 120.00/kg; Total: PHP 21600.00', '2026-10-08 04:00:00'),
(137, 1, 'MOCK: Created sale #1039 to buyer MOCK 3M Buyer 04 for PHP 14520.00', NULL, 'Date: 2026-10-16; Pig: F-900103; Weight: 110.00 kg; Price: PHP 132.00/kg; Total: PHP 14520.00', '2026-10-16 04:00:00'),
(138, 1, 'MOCK: Created sale #1040 to buyer MOCK 3M Buyer 05 for PHP 15525.00', NULL, 'Date: 2026-10-23; Pig: F-900104; Weight: 115.00 kg; Price: PHP 135.00/kg; Total: PHP 15525.00', '2026-10-23 04:00:00'),
(139, 1, 'MOCK: Created sale #1041 to buyer MOCK 3M Buyer 06 for PHP 21750.00', NULL, 'Date: 2026-11-03; Pig: S-900101; Weight: 150.00 kg; Price: PHP 145.00/kg; Total: PHP 21750.00', '2026-11-03 04:00:00'),
(140, 1, 'MOCK: Created sale #1042 to buyer MOCK 3M Buyer 07 for PHP 14840.00', NULL, 'Date: 2026-11-13; Pig: F-900105; Weight: 106.00 kg; Price: PHP 140.00/kg; Total: PHP 14840.00', '2026-11-13 04:00:00'),
(141, 1, 'MOCK: Created sale #1043 to buyer MOCK 3M Buyer 08 for PHP 15904.00', NULL, 'Date: 2026-11-20; Pig: F-900106; Weight: 112.00 kg; Price: PHP 142.00/kg; Total: PHP 15904.00', '2026-11-20 04:00:00'),
(142, 1, 'MOCK: Created sale #1044 to buyer MOCK 3M Buyer 09 for PHP 23750.00', NULL, 'Date: 2026-11-29; Pig: B-900102; Weight: 190.00 kg; Price: PHP 125.00/kg; Total: PHP 23750.00', '2026-11-29 04:00:00'),
(143, 1, 'MOCK: Created sale #1045 to buyer MOCK 3M Buyer 10 for PHP 15805.00', NULL, 'Date: 2026-12-03; Pig: F-900107; Weight: 109.00 kg; Price: PHP 145.00/kg; Total: PHP 15805.00', '2026-12-03 04:00:00'),
(144, 1, 'MOCK: Updated pig S-900102', 'Tag: S-900102; Category: sow; Weight: 155.00 kg; Pen: Pen 13; Status: active', 'Tag: S-900102; Category: sow; Weight: 162.00 kg; Pen: Pen 12; Status: active', '2026-11-05 02:00:00'),
(145, 1, 'MOCK: Updated pig S-900103', 'Tag: S-900103; Category: sow; Weight: 148.00 kg; Pen: Pen 13; Status: active', 'Tag: S-900103; Category: sow; Weight: 151.00 kg; Pen: Pen 13; Status: active', '2026-11-20 02:00:00'),
(146, 1, 'MOCK: Updated pig B-900103', 'Tag: B-900103; Category: boar; Weight: 185.00 kg; Pen: Pen 14; Status: active', 'Tag: B-900103; Category: boar; Weight: 190.00 kg; Pen: Pen 14; Status: active', '2026-12-01 02:00:00'),
(147, 1, 'MOCK: Updated pig F-900108', 'Tag: F-900108; Category: fattener; Weight: 96.00 kg; Pen: Pen 15; Status: active', 'Tag: F-900108; Category: fattener; Weight: 104.00 kg; Pen: Pen 15; Status: active', '2026-11-22 02:00:00'),
(148, 1, 'MOCK: Updated pig P-900101', 'Tag: P-900101; Category: piglet; Weight: 8.00 kg; Pen: Pen 20; Status: active', 'Tag: P-900101; Category: piglet; Weight: 16.00 kg; Pen: Pen 20; Status: active', '2026-12-02 02:00:00'),
(149, 1, 'MOCK: Updated pig P-900102', 'Tag: P-900102; Category: piglet; Weight: 6.50 kg; Pen: Pen 20; Status: active', 'Tag: P-900102; Category: piglet; Weight: 12.50 kg; Pen: Pen 20; Status: active', '2026-12-04 02:00:00'),
(150, 1, 'MOCK: Marked pig F-900109 as dead', 'Status: active', 'Status: dead', '2026-11-27 02:00:00'),
(151, 1, 'MOCK: Recorded mating for sow S-900105 (due 2027-01-23)', NULL, NULL, '2026-10-01 01:00:00'),
(152, 1, 'MOCK: Recorded mating for sow S-900106 (due 2027-02-11)', NULL, NULL, '2026-10-20 01:00:00'),
(153, 1, 'MOCK: Recorded mating for sow S-900107 (due 2027-02-27)', NULL, NULL, '2026-11-05 01:00:00'),
(154, 1, 'Updated pig F-010', 'Tag: S-003; Category: fattener; Weight: 145.00 kg; Pen: Pen 8; Status: active', 'Tag: F-010; Category: fattener; Weight: 145.00 kg; Pen: Pen 8; Status: active', '2026-12-05 15:35:35'),
(155, 1, 'Updated pig F-011', 'Tag: S-002; Category: fattener; Weight: 142.00 kg; Pen: Pen 8; Status: active', 'Tag: F-011; Category: fattener; Weight: 142.00 kg; Pen: Pen 8; Status: active', '2026-12-05 15:38:40'),
(156, 1, 'Updated pig F-012', 'Tag: S-001; Category: fattener; Weight: 140.00 kg; Pen: Pen 8; Status: active', 'Tag: F-012; Category: fattener; Weight: 140.00 kg; Pen: Pen 8; Status: active', '2026-12-05 15:38:46'),
(157, 1, 'Updated pig F-013', 'Tag: S-004; Category: fattener; Weight: 138.00 kg; Pen: Pen 13; Status: active', 'Tag: F-013; Category: fattener; Weight: 138.00 kg; Pen: Pen 13; Status: active', '2026-12-05 15:38:57'),
(158, 1, 'Updated pig F-014', 'Tag: S-009; Category: fattener; Weight: 150.00 kg; Pen: Pen 13; Status: dead', 'Tag: F-014; Category: fattener; Weight: 150.00 kg; Pen: Pen 13; Status: dead', '2026-12-05 15:39:05'),
(159, 1, 'Updated pig F-015', 'Tag: S-005; Category: fattener; Weight: 141.00 kg; Pen: Pen 13; Status: dead', 'Tag: F-015; Category: fattener; Weight: 141.00 kg; Pen: Pen 13; Status: dead', '2026-12-05 15:39:11'),
(160, 1, 'Updated pig F-90015', 'Tag: F-900101; Category: fattener; Weight: 102.00 kg; Pen: Pen 13; Status: sold', 'Tag: F-90015; Category: fattener; Weight: 102.00 kg; Pen: Pen 13; Status: sold', '2026-12-05 15:42:36'),
(161, 1, 'Updated pig F-016', 'Tag: F-90015; Category: fattener; Weight: 102.00 kg; Pen: Pen 13; Status: sold', 'Tag: F-016; Category: fattener; Weight: 102.00 kg; Pen: Pen 13; Status: sold', '2026-12-05 15:42:52'),
(162, 1, 'Updated pig F-017', 'Tag: F-900102; Category: fattener; Weight: 98.00 kg; Pen: Pen 13; Status: sold', 'Tag: F-017; Category: fattener; Weight: 98.00 kg; Pen: Pen 13; Status: sold', '2026-12-05 15:42:59'),
(163, 1, 'Updated pig F-018', 'Tag: F-900103; Category: fattener; Weight: 110.00 kg; Pen: Pen 15; Status: sold', 'Tag: F-018; Category: fattener; Weight: 110.00 kg; Pen: Pen 15; Status: sold', '2026-12-05 15:43:09'),
(164, 1, 'Updated pig F-019', 'Tag: F-900104; Category: fattener; Weight: 115.00 kg; Pen: Pen 16; Status: sold', 'Tag: F-019; Category: fattener; Weight: 115.00 kg; Pen: Pen 16; Status: sold', '2026-12-05 15:43:18'),
(165, 1, 'Updated pig F-020', 'Tag: F-900108; Category: fattener; Weight: 104.00 kg; Pen: Pen 15; Status: active', 'Tag: F-020; Category: fattener; Weight: 104.00 kg; Pen: Pen 15; Status: active', '2026-12-05 15:43:26'),
(166, 1, 'Updated pig F-021', 'Tag: F-900105; Category: fattener; Weight: 106.00 kg; Pen: Pen 17; Status: sold', 'Tag: F-021; Category: fattener; Weight: 106.00 kg; Pen: Pen 17; Status: sold', '2026-12-05 15:43:33'),
(167, 1, 'Updated pig F-022', 'Tag: F-900109; Category: fattener; Weight: 88.00 kg; Pen: Pen 16; Status: dead', 'Tag: F-022; Category: fattener; Weight: 88.00 kg; Pen: Pen 16; Status: dead', '2026-12-05 15:47:11'),
(168, 1, 'Updated pig F-023', 'Tag: F-900106; Category: fattener; Weight: 112.00 kg; Pen: Pen 18; Status: sold', 'Tag: F-023; Category: fattener; Weight: 112.00 kg; Pen: Pen 18; Status: sold', '2026-12-05 15:47:16'),
(169, 1, 'Updated pig F-024', 'Tag: F-900107; Category: fattener; Weight: 109.00 kg; Pen: Pen 19; Status: sold', 'Tag: F-024; Category: fattener; Weight: 109.00 kg; Pen: Pen 19; Status: sold', '2026-12-05 15:47:22'),
(170, 1, 'Updated pig B-007', 'Tag: B-900101; Category: boar; Weight: 180.00 kg; Pen: Pen 14; Status: sold', 'Tag: B-007; Category: boar; Weight: 180.00 kg; Pen: Pen 14; Status: sold', '2026-12-05 15:47:48'),
(171, 1, 'Updated pig B-008', 'Tag: B-900103; Category: boar; Weight: 190.00 kg; Pen: Pen 14; Status: active', 'Tag: B-008; Category: boar; Weight: 190.00 kg; Pen: Pen 14; Status: active', '2026-12-05 15:47:53'),
(172, 1, 'Updated pig B-009', 'Tag: B-900102; Category: boar; Weight: 190.00 kg; Pen: Pen 18; Status: sold', 'Tag: B-009; Category: boar; Weight: 190.00 kg; Pen: Pen 18; Status: sold', '2026-12-05 15:48:01'),
(173, 1, 'Updated pig B-010', 'Tag: B-900104; Category: boar; Weight: 178.00 kg; Pen: Pen 22; Status: active', 'Tag: B-010; Category: boar; Weight: 178.00 kg; Pen: Pen 22; Status: active', '2026-12-05 15:48:07'),
(174, 1, 'Updated pig S-023', 'Tag: S-900101; Category: sow; Weight: 150.00 kg; Pen: Pen 16; Status: sold', 'Tag: S-023; Category: sow; Weight: 150.00 kg; Pen: Pen 16; Status: sold', '2026-12-05 15:50:50'),
(175, 1, 'Updated pig S-024', 'Tag: S-900102; Category: sow; Weight: 162.00 kg; Pen: Pen 12; Status: active', 'Tag: S-024; Category: sow; Weight: 162.00 kg; Pen: Pen 12; Status: active', '2026-12-05 15:50:55'),
(176, 1, 'Updated pig S-025', 'Tag: S-900103; Category: sow; Weight: 151.00 kg; Pen: Pen 13; Status: active', 'Tag: S-025; Category: sow; Weight: 151.00 kg; Pen: Pen 13; Status: active', '2026-12-05 15:51:01'),
(177, 1, 'Updated pig S-026', 'Tag: S-900104; Category: sow; Weight: 172.00 kg; Pen: Pen 21; Status: active', 'Tag: S-026; Category: sow; Weight: 172.00 kg; Pen: Pen 21; Status: active', '2026-12-05 15:51:05'),
(178, 1, 'Updated pig S-027', 'Tag: S-900105; Category: sow; Weight: 160.00 kg; Pen: Pen 23; Status: active', 'Tag: S-027; Category: sow; Weight: 160.00 kg; Pen: Pen 23; Status: active', '2026-12-05 15:51:10'),
(179, 1, 'Updated pig S-028', 'Tag: S-900106; Category: sow; Weight: 168.00 kg; Pen: Pen 24; Status: active', 'Tag: S-028; Category: sow; Weight: 168.00 kg; Pen: Pen 24; Status: active', '2026-12-05 15:51:15'),
(180, 1, 'Updated pig S-029', 'Tag: S-900107; Category: sow; Weight: 155.00 kg; Pen: Pen 25; Status: active', 'Tag: S-029; Category: sow; Weight: 155.00 kg; Pen: Pen 25; Status: active', '2026-12-05 15:51:20'),
(181, 1, 'Logged out', NULL, NULL, '2026-12-05 15:55:55'),
(182, 3, 'Logged in', NULL, NULL, '2026-12-05 15:55:57'),
(183, 3, 'Logged out', NULL, NULL, '2026-12-05 15:56:36'),
(184, 1, 'Logged in', NULL, NULL, '2026-12-05 15:56:39'),
(185, 1, 'Recorded mating for sow S-010 (due 2027-01-03)', NULL, NULL, '2026-12-05 16:01:30'),
(186, 1, 'Added pig B-011 (boar)', NULL, NULL, '2026-12-05 16:11:43'),
(187, 1, 'Deleted pig B-011', 'Category: boar; Status: active; Weight: 123.00 kg; Pen: Pen 1', NULL, '2026-12-05 16:11:46'),
(188, 1, 'Logged out', NULL, NULL, '2026-12-05 16:18:37'),
(189, 3, 'Logged in', NULL, NULL, '2026-12-05 16:18:40'),
(190, 3, 'Logged out', NULL, NULL, '2026-12-05 16:19:10'),
(191, 1, 'Logged in', NULL, NULL, '2026-12-05 16:19:17'),
(192, 1, 'Logged in', NULL, NULL, '2026-12-05 16:52:58'),
(193, 1, 'Logged out', NULL, NULL, '2026-12-05 17:03:10'),
(194, 3, 'Logged in', NULL, NULL, '2026-12-05 17:03:13'),
(195, 1, 'Logged in', NULL, NULL, '2026-12-08 06:25:18'),
(196, 1, 'Logged out', NULL, NULL, '2026-12-08 07:19:32'),
(197, 1, 'Logged in', NULL, NULL, '2026-12-08 07:19:57'),
(198, 1, 'Logged out', NULL, NULL, '2026-12-08 07:33:41'),
(199, 1, 'Logged in', NULL, NULL, '2026-12-08 07:33:51'),
(200, 1, 'Logged out', NULL, NULL, '2026-12-08 08:09:03'),
(201, 1, 'Logged in', NULL, NULL, '2026-12-13 02:30:02'),
(202, 1, 'Logged out', NULL, NULL, '2026-12-13 02:34:04'),
(203, 1, 'Logged in', NULL, NULL, '2026-12-13 02:34:09'),
(204, 1, 'Logged out', NULL, NULL, '2026-12-13 02:34:25'),
(205, 1, 'Logged in', NULL, NULL, '2026-12-13 02:35:29'),
(206, 1, 'Logged out', NULL, NULL, '2026-12-13 02:36:28'),
(207, 1, 'Logged in', NULL, NULL, '2026-12-13 02:39:10'),
(208, 1, 'Logged out', NULL, NULL, '2026-12-13 02:39:18'),
(209, 1, 'Logged in', NULL, NULL, '2026-12-13 02:39:39'),
(210, 1, 'Updated pig P-041', 'Tag: P-041; Category: piglet; Weight: 4.00 kg; Pen: Pen 11; Status: active', 'Tag: P-041; Category: piglet; Weight: 4.00 kg; Pen: Pen 11; Status: active', '2026-12-13 03:23:19'),
(211, 1, 'Changed piglet P-065 to boar', 'Tag: P-065; Category: piglet; Birth date: 2026-10-14', 'Tag: B-065; Category: boar; Birth date: 2026-10-14', '2026-12-13 03:23:26'),
(212, 1, 'Updated pig P-065', 'Tag: B-065; Category: boar; Weight: 1.50 kg; Pen: Pen 1; Status: active', 'Tag: P-065; Category: piglet; Weight: 1.50 kg; Pen: Pen 1; Status: active', '2026-12-13 03:24:46'),
(213, 1, 'Updated pig P-058', 'Tag: P-058; Category: piglet; Weight: 16.00 kg; Pen: Pen 20; Status: active', 'Tag: P-058; Category: piglet; Weight: 16.00 kg; Pen: Pen 20; Status: active', '2026-12-13 03:40:43'),
(214, 1, 'Updated pig P-058', 'Tag: P-058; Category: piglet; Weight: 16.00 kg; Pen: Pen 20; Status: active', 'Tag: P-058; Category: piglet; Weight: 16.00 kg; Pen: Pen 20; Status: active', '2026-12-13 03:41:03'),
(215, 1, 'Updated sow record #909 for S-028', 'Mating: 2026-09-11; Expected: 2027-01-03', 'Mating: 2026-09-28; Expected: 2027-01-20', '2026-12-13 03:50:37'),
(216, 1, 'Updated sow record #914 for S-062', 'Mating: 2026-10-01; Expected: 2027-01-23', 'Mating: 2026-09-24; Expected: 2027-01-16', '2026-12-13 03:50:55'),
(217, 1, 'Updated sow record #917 for S-031', 'Mating: 2026-09-11; Expected: 2027-01-03', 'Mating: 2026-08-11; Expected: 2026-12-03', '2026-12-13 03:51:21'),
(218, 1, 'Updated sow record #917 for S-031', 'Mating: 2026-08-11; Expected: 2026-12-03', 'Mating: 2026-08-18; Expected: 2026-12-10', '2026-12-13 03:51:34'),
(219, 1, 'Updated sow record #917 for S-031', 'Mating: 2026-08-18; Expected: 2026-12-10', 'Mating: 2026-08-21; Expected: 2026-12-13', '2026-12-13 03:51:40'),
(220, 1, 'Updated pig S-001', 'Tag: B-001; Category: boar; Weight: 184.00 kg; Pen: Pen 1; Status: sold', 'Tag: S-001; Category: sow; Weight: 184.00 kg; Pen: Pen 1; Status: sold', '2026-12-13 04:17:01'),
(221, 1, 'Updated pig S-002', 'Tag: B-002; Category: boar; Weight: 195.00 kg; Pen: Pen 2; Status: sold', 'Tag: S-002; Category: sow; Weight: 195.00 kg; Pen: Pen 2; Status: sold', '2026-12-13 04:17:13'),
(222, 1, 'Recorded mating for sow S-007 (due 2027-04-06)', NULL, NULL, '2026-12-13 04:19:18'),
(223, 1, 'Logged in', NULL, NULL, '2026-12-13 04:45:00'),
(224, 1, 'Logged in', NULL, NULL, '2026-12-13 05:22:16'),
(225, 1, 'Logged in', NULL, NULL, '2026-12-14 12:14:51'),
(226, 1, 'Updated sow record #914 for S-062', 'Mating: 2026-09-24; Expected: 2027-01-16', 'Mating: 2026-08-27; Expected: 2026-12-19', '2026-12-14 12:17:04'),
(227, 1, 'Deleted user staff', 'Username: staff; Role: staff', NULL, '2026-12-14 12:18:44'),
(228, 1, 'Created user admin61 (staff)', NULL, 'Username: admin61; Role: Staff', '2026-12-14 12:19:28'),
(229, 1, 'Logged in', NULL, NULL, '2026-12-14 13:03:29'),
(230, 1, 'Deleted user admin61', 'Username: admin61; Role: staff', NULL, '2026-12-14 13:03:38'),
(231, 1, 'Logged in', NULL, NULL, '2026-12-14 13:27:11'),
(232, 1, 'Updated pen Pen 1', 'Name: Pen 1; Capacity: 10', 'Name: Pen 1; Capacity: 10', '2026-12-14 13:35:43'),
(233, 1, 'Transferred 1 pig from Pen 15 to Pen 1', NULL, 'F-056', '2026-12-14 13:36:49'),
(234, 1, 'Archived pen Pen 19', NULL, 'Archived', '2026-12-14 13:36:59'),
(235, 1, 'Transferred 1 pig from Pen 14 to Pen 1', NULL, 'B-055', '2026-12-14 13:52:34'),
(236, 1, 'Transferred 1 pig from Pen 2 to Pen 1', NULL, 'B-034', '2026-12-14 13:52:44'),
(237, 1, 'Transferred 1 pig from Pen 7 to Pen 11', NULL, 'S-007', '2026-12-14 13:53:13'),
(238, 1, 'Archived pen Pen 7', NULL, 'Archived', '2026-12-14 13:55:09'),
(239, 1, 'Archived pen Pen 26', NULL, 'Archived', '2026-12-14 13:55:41'),
(240, 1, 'Permanently deleted archived pen Pen 7', 'Archived pen', 'Transfer history preserved with saved pen names; inactive pig assignments cleared', '2026-12-14 14:09:19'),
(241, 1, 'Updated pen nigga', 'Name: Pen 1; Capacity: 10', 'Name: nigga; Capacity: 10', '2026-12-14 14:17:18'),
(242, 1, 'Updated pen Pen 1', 'Name: nigga; Capacity: 10', 'Name: Pen 1; Capacity: 10', '2026-12-14 14:17:36'),
(243, 1, 'Deleted transfer log for pig S-007', 'From: Pen 7; To: Pen 11; Moved at: 2026-12-14 21:53:13', NULL, '2026-12-14 14:36:25'),
(244, 1, 'Transferred 1 pig from Pen 25 to Pen 10', NULL, 'S-064', '2026-12-14 14:36:40'),
(245, 1, 'Updated pig P-065', 'Tag: P-065; Category: piglet; Weight: 1.50 kg; Pen: Pen 1; Status: active', 'Tag: P-065; Category: piglet; Weight: 1.50 kg; Pen: Pen 10; Status: active', '2026-12-14 14:44:20'),
(246, 1, 'Archived Pen 18', NULL, 'Archived', '2026-12-14 14:49:31'),
(247, 1, 'Archived Pen 14', NULL, 'Archived', '2026-12-14 14:49:36'),
(248, 1, 'Archived Pen 16', NULL, 'Archived', '2026-12-14 14:49:41'),
(249, 1, 'Archived Pen 5', NULL, 'Archived', '2026-12-14 14:49:46'),
(250, 1, 'Archived Pen 4', NULL, 'Archived', '2026-12-14 14:50:12'),
(251, 1, 'Archived Pen 15', NULL, 'Archived', '2026-12-14 14:50:20'),
(252, 1, 'Archived Pen 17', NULL, 'Archived', '2026-12-14 14:50:25'),
(253, 1, 'Archived Pen 25', NULL, 'Archived', '2026-12-14 14:50:33'),
(254, 1, 'Permanently deleted archived Pen 4', 'Archived pen', 'Transfer history preserved with saved pen names; inactive pig assignments cleared', '2026-12-14 14:52:20'),
(255, 1, 'Updated Pen 2', 'Name: Pen 2; Capacity: 10', 'Name: Pen 2; Capacity: 12', '2026-12-14 14:52:44'),
(256, 1, 'Updated Pen 4', 'Name: Pen 6; Capacity: 10', 'Name: Pen 4; Capacity: 10', '2026-12-14 14:58:10'),
(257, 1, 'Updated Pen 5', 'Name: Pen 8; Capacity: 10', 'Name: Pen 5; Capacity: 10', '2026-12-14 14:58:15'),
(258, 1, 'Updated Pen 6', 'Name: Pen 9; Capacity: 10', 'Name: Pen 6; Capacity: 10', '2026-12-14 14:58:25'),
(259, 1, 'Updated Pen 7', 'Name: Pen 10; Capacity: 10', 'Name: Pen 7; Capacity: 10', '2026-12-14 14:58:29'),
(260, 1, 'Updated Pen 8', 'Name: Pen 11; Capacity: 10', 'Name: Pen 8; Capacity: 10', '2026-12-14 14:58:34'),
(261, 1, 'Updated Pen 9', 'Name: Pen 12; Capacity: 10', 'Name: Pen 9; Capacity: 10', '2026-12-14 14:58:40'),
(262, 1, 'Updated Pen 10', 'Name: Pen 13; Capacity: 10', 'Name: Pen 10; Capacity: 10', '2026-12-14 14:58:46'),
(263, 1, 'Transferred 2 pigs from Pen 20 to Pen 3', NULL, 'P-058, P-059', '2026-12-14 14:58:59'),
(264, 1, 'Transferred 1 pig from Pen 21 to Pen 2', NULL, 'S-060', '2026-12-14 14:59:11'),
(265, 1, 'Transferred 1 pig from Pen 22 to Pen 2', NULL, 'B-061', '2026-12-14 14:59:18'),
(266, 1, 'Logged out', NULL, NULL, '2026-12-14 15:05:20'),
(267, 3, 'Logged in', NULL, NULL, '2026-12-14 15:05:23'),
(268, 3, 'Logged out', NULL, NULL, '2026-12-14 15:10:12'),
(269, 1, 'Logged in', NULL, NULL, '2026-12-14 15:10:14'),
(270, 1, 'Updated Pen 1 · Boars', 'Name: Pen 1; Capacity: 10', 'Name: Pen 1 · Boars; Capacity: 10', '2026-12-14 15:19:55'),
(271, 1, 'Updated Pen 2 · Boars', 'Name: Pen 2; Capacity: 12', 'Name: Pen 2 · Boars; Capacity: 12', '2026-12-14 15:20:22'),
(272, 1, 'Updated Pen 3 · Fatteners', 'Name: Pen 3; Capacity: 10', 'Name: Pen 3 · Fatteners; Capacity: 10', '2026-12-14 15:20:35'),
(273, 1, 'Transferred 1 pig from Pen 1 · Boars to Pen 3 · Fatteners', NULL, 'F-056', '2026-12-14 15:20:55'),
(274, 1, 'Transferred 2 pigs from Pen 7 to Pen 3 · Fatteners', NULL, 'F-015, F-016', '2026-12-14 15:21:05'),
(275, 1, 'Logged out', NULL, NULL, '2026-12-14 15:21:40'),
(276, 3, 'Logged in', NULL, NULL, '2026-12-14 15:21:44'),
(277, 3, 'Transferred 1 pig from Pen 3 · Fatteners to Pen 2 · Boars', NULL, 'B-003', '2026-12-14 15:22:04'),
(278, 3, 'Updated pig S-060', 'Tag: S-060; Category: sow; Weight: 172.00 kg; Pen: Pen 2 · Boars; Status: active', 'Tag: S-060; Category: sow; Weight: 172.00 kg; Pen: Pen 3 · Fatteners; Status: active', '2026-12-14 15:22:30'),
(279, 3, 'Logged out', NULL, NULL, '2026-12-14 15:22:35'),
(280, 1, 'Logged in', NULL, NULL, '2026-12-14 15:22:41'),
(281, 1, 'Updated Pen 4 · Sows', 'Name: Pen 4; Capacity: 10', 'Name: Pen 4 · Sows; Capacity: 10', '2026-12-14 15:23:22'),
(282, 1, 'Transferred 1 pig from Pen 24 to Pen 4 · Sows', NULL, 'S-063', '2026-12-14 15:23:30'),
(283, 1, 'Archived Pen 20', NULL, 'Archived', '2026-12-14 15:23:42'),
(284, 1, 'Archived Pen 21', NULL, 'Archived', '2026-12-14 15:23:49'),
(285, 1, 'Archived Pen 22', NULL, 'Archived', '2026-12-14 15:23:53'),
(286, 1, 'Archived Pen 24', NULL, 'Archived', '2026-12-14 15:23:58'),
(287, 1, 'Transferred 1 pig from Pen 3 · Fatteners to Pen 4 · Sows', NULL, 'S-060', '2026-12-14 15:24:23'),
(288, 1, 'Transferred 2 pigs from Pen 1 · Boars to Pen 2 · Boars', NULL, 'B-034, B-055', '2026-12-14 15:27:30'),
(289, 1, 'Updated Pen 4 · Pig Family 1', 'Name: Pen 4 · Sows; Capacity: 10', 'Name: Pen 4 · Pig Family 1; Capacity: 10', '2026-12-14 15:28:06'),
(290, 1, 'Updated Pen 4 · Sows', 'Name: Pen 4 · Pig Family 1; Capacity: 10', 'Name: Pen 4 · Sows; Capacity: 10', '2026-12-14 15:33:24'),
(291, 1, 'Updated Pen 5 · Pig Family 1', 'Name: Pen 5; Capacity: 10', 'Name: Pen 5 · Pig Family 1; Capacity: 10', '2026-12-14 15:33:31'),
(292, 1, 'Transferred 3 pigs from Pen 5 · Pig Family 1 to Pen 3 · Fatteners', NULL, 'F-008, F-009, F-010', '2026-12-14 15:33:39'),
(293, 1, 'Transferred 1 pig from Pen 4 · Sows to Pen 5 · Pig Family 1', NULL, 'S-060', '2026-12-14 15:33:53'),
(294, 1, 'Updated Pen 6 · Fatteners 2', 'Name: Pen 6; Capacity: 10', 'Name: Pen 6 · Fatteners 2; Capacity: 10', '2026-12-14 15:34:08'),
(295, 1, 'Reactivated Pen 20', NULL, 'Active', '2026-12-14 15:44:11'),
(296, 1, 'Archived Pen 20', NULL, 'Archived', '2026-12-14 15:44:17'),
(297, 1, 'Transferred 2 pigs from Pen 8 to Pen 5 · Pig Family 1', NULL, 'P-040, P-041', '2026-12-14 15:44:57'),
(298, 1, 'Marked sow record #917 as failed', 'Status: pregnant; Piglets: 0', 'Status: failed; Piglets: 0', '2026-12-14 15:50:14'),
(299, 1, 'Permanently deleted archived Pen 20', 'Archived pen', 'Transfer history preserved with saved pen names; inactive pig assignments cleared', '2026-12-14 16:12:51'),
(300, 1, 'Permanently deleted archived Pen 21', 'Archived pen', 'Transfer history preserved with saved pen names; inactive pig assignments cleared', '2026-12-14 16:12:56'),
(301, 1, 'Permanently deleted archived Pen 22', 'Archived pen', 'Transfer history preserved with saved pen names; inactive pig assignments cleared', '2026-12-14 16:13:01'),
(302, 1, 'Logged out', NULL, NULL, '2026-12-14 16:20:07'),
(303, 3, 'Logged in', NULL, NULL, '2026-12-14 16:20:09'),
(304, 3, 'Logged out', NULL, NULL, '2026-12-14 16:21:25'),
(305, 1, 'Logged in', NULL, NULL, '2026-12-14 16:21:30'),
(306, 1, 'Logged out', NULL, NULL, '2026-12-14 16:23:57'),
(307, 1, 'Logged in', NULL, NULL, '2026-12-14 16:23:59');

-- --------------------------------------------------------

--
-- Table structure for table `device_settings`
--

CREATE TABLE `device_settings` (
  `setting_id` tinyint UNSIGNED NOT NULL,
  `device_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'ESP32-01',
  `device_token` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `throttle_key` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_attempts` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `last_failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, 30);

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
(7, 1, 'pig_updated', 'Sow record updated', 'S-015 · Sow · 25.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=122', '2026-12-05 12:30:20', '2026-12-05 15:55:45'),
(8, 2, 'pig_updated', 'Sow record updated', 'S-015 · Sow · 25.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=122', '2026-12-05 12:30:20', NULL),
(9, 3, 'pig_updated', 'Sow record updated', 'S-015 · Sow · 25.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=122', '2026-12-05 12:30:20', '2026-12-05 12:32:10'),
(10, 1, 'pig_updated', 'Sow record updated', 'S-016 · Sow · 24.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=121', '2026-12-05 12:30:29', '2026-12-05 15:55:45'),
(11, 2, 'pig_updated', 'Sow record updated', 'S-016 · Sow · 24.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=121', '2026-12-05 12:30:29', NULL),
(12, 3, 'pig_updated', 'Sow record updated', 'S-016 · Sow · 24.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=121', '2026-12-05 12:30:29', '2026-12-05 12:32:09'),
(13, 1, 'pig_updated', 'Sow record updated', 'S-017 · Sow · 23.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=120', '2026-12-05 12:30:36', '2026-12-05 15:55:44'),
(14, 2, 'pig_updated', 'Sow record updated', 'S-017 · Sow · 23.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=120', '2026-12-05 12:30:36', NULL),
(15, 3, 'pig_updated', 'Sow record updated', 'S-017 · Sow · 23.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=120', '2026-12-05 12:30:36', '2026-12-05 12:32:09'),
(16, 1, 'pig_updated', 'Sow record updated', 'S-018 · Sow · 22.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=119', '2026-12-05 12:30:44', '2026-12-05 15:55:44'),
(17, 2, 'pig_updated', 'Sow record updated', 'S-018 · Sow · 22.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=119', '2026-12-05 12:30:44', NULL),
(18, 3, 'pig_updated', 'Sow record updated', 'S-018 · Sow · 22.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=119', '2026-12-05 12:30:44', '2026-12-05 12:32:08'),
(19, 1, 'pig_dead', 'Sow marked dead', 'I-004 · Sow · 20.00 kg · Pen 11', 'heart-crack', 'danger', 'pigs/edit.php?id=118', '2026-12-05 12:30:50', '2026-12-05 15:55:43'),
(20, 2, 'pig_dead', 'Sow marked dead', 'I-004 · Sow · 20.00 kg · Pen 11', 'heart-crack', 'danger', 'pigs/edit.php?id=118', '2026-12-05 12:30:50', NULL),
(21, 3, 'pig_dead', 'Sow marked dead', 'I-004 · Sow · 20.00 kg · Pen 11', 'heart-crack', 'danger', 'pigs/edit.php?id=118', '2026-12-05 12:30:50', '2026-12-05 12:32:08'),
(22, 1, 'pig_updated', 'Sow record updated', 'S-019 · Sow · 20.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=118', '2026-12-05 12:31:26', '2026-12-05 12:33:27'),
(23, 2, 'pig_updated', 'Sow record updated', 'S-019 · Sow · 20.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=118', '2026-12-05 12:31:26', NULL),
(24, 3, 'pig_updated', 'Sow record updated', 'S-019 · Sow · 20.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=118', '2026-12-05 12:31:26', '2026-12-05 12:32:08'),
(25, 1, 'pig_updated', 'Sow record updated', 'S-020 · Sow · 19.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=117', '2026-12-05 12:31:41', '2026-12-05 15:55:46'),
(26, 2, 'pig_updated', 'Sow record updated', 'S-020 · Sow · 19.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=117', '2026-12-05 12:31:41', NULL),
(27, 3, 'pig_updated', 'Sow record updated', 'S-020 · Sow · 19.00 kg · Pen 11', 'heart-pulse', 'brand', 'pigs/edit.php?id=117', '2026-12-05 12:31:41', '2026-12-05 12:32:08'),
(28, 1, 'pig_updated', 'Sow record updated', 'S-021 · Sow · 21.00 kg · Pen 7', 'heart-pulse', 'brand', 'pigs/edit.php?id=107', '2026-12-05 12:31:48', '2026-12-05 13:00:04'),
(29, 2, 'pig_updated', 'Sow record updated', 'S-021 · Sow · 21.00 kg · Pen 7', 'heart-pulse', 'brand', 'pigs/edit.php?id=107', '2026-12-05 12:31:48', NULL),
(30, 3, 'pig_updated', 'Sow record updated', 'S-021 · Sow · 21.00 kg · Pen 7', 'heart-pulse', 'brand', 'pigs/edit.php?id=107', '2026-12-05 12:31:48', '2026-12-05 12:32:07'),
(31, 1, 'pig_updated', 'Sow record updated', 'S-022 · Sow · 18.00 kg · Pen 6', 'heart-pulse', 'brand', 'pigs/edit.php?id=106', '2026-12-05 12:31:54', '2026-12-05 12:59:54'),
(32, 2, 'pig_updated', 'Sow record updated', 'S-022 · Sow · 18.00 kg · Pen 6', 'heart-pulse', 'brand', 'pigs/edit.php?id=106', '2026-12-05 12:31:54', NULL),
(33, 3, 'pig_updated', 'Sow record updated', 'S-022 · Sow · 18.00 kg · Pen 6', 'heart-pulse', 'brand', 'pigs/edit.php?id=106', '2026-12-05 12:31:54', '2026-12-05 12:32:07'),
(34, 1, 'pig_added', 'Pig added to herd', 'B-006 · Boar · 178.00 kg · Pen 1', 'piggy-bank', 'brand', 'pigs/edit.php?id=142', '2026-12-05 13:24:58', '2026-12-05 15:16:10'),
(35, 2, 'pig_added', 'Pig added to herd', 'B-006 · Boar · 178.00 kg · Pen 1', 'piggy-bank', 'brand', 'pigs/edit.php?id=142', '2026-12-05 13:24:58', NULL),
(36, 3, 'pig_added', 'Pig added to herd', 'B-006 · Boar · 178.00 kg · Pen 1', 'piggy-bank', 'brand', 'pigs/edit.php?id=142', '2026-12-05 13:24:58', NULL),
(37, 1, 'pig_dead', 'Pig marked dead', 'B-006 · Boar · 178.00 kg · Pen 1', 'heart-crack', 'danger', 'pigs/edit.php?id=142', '2026-12-05 13:25:16', '2026-12-05 15:16:09'),
(38, 2, 'pig_dead', 'Pig marked dead', 'B-006 · Boar · 178.00 kg · Pen 1', 'heart-crack', 'danger', 'pigs/edit.php?id=142', '2026-12-05 13:25:16', NULL),
(39, 3, 'pig_dead', 'Pig marked dead', 'B-006 · Boar · 178.00 kg · Pen 1', 'heart-crack', 'danger', 'pigs/edit.php?id=142', '2026-12-05 13:25:16', NULL),
(40, 1, 'pig_updated', 'Pig record updated', 'F-010 · Fattener · 145.00 kg · Pen 8', 'piggy-bank', 'brand', 'pigs/edit.php?id=110', '2026-12-05 15:35:35', '2026-12-05 15:55:46'),
(41, 2, 'pig_updated', 'Pig record updated', 'F-010 · Fattener · 145.00 kg · Pen 8', 'piggy-bank', 'brand', 'pigs/edit.php?id=110', '2026-12-05 15:35:35', NULL),
(42, 3, 'pig_updated', 'Pig record updated', 'F-010 · Fattener · 145.00 kg · Pen 8', 'piggy-bank', 'brand', 'pigs/edit.php?id=110', '2026-12-05 15:35:35', NULL),
(43, 1, 'pig_updated', 'Pig record updated', 'F-011 · Fattener · 142.00 kg · Pen 8', 'piggy-bank', 'brand', 'pigs/edit.php?id=109', '2026-12-05 15:38:40', '2026-12-05 15:55:46'),
(44, 2, 'pig_updated', 'Pig record updated', 'F-011 · Fattener · 142.00 kg · Pen 8', 'piggy-bank', 'brand', 'pigs/edit.php?id=109', '2026-12-05 15:38:40', NULL),
(45, 3, 'pig_updated', 'Pig record updated', 'F-011 · Fattener · 142.00 kg · Pen 8', 'piggy-bank', 'brand', 'pigs/edit.php?id=109', '2026-12-05 15:38:40', NULL),
(46, 1, 'pig_updated', 'Pig record updated', 'F-012 · Fattener · 140.00 kg · Pen 8', 'piggy-bank', 'brand', 'pigs/edit.php?id=108', '2026-12-05 15:38:46', '2026-12-05 15:55:47'),
(47, 2, 'pig_updated', 'Pig record updated', 'F-012 · Fattener · 140.00 kg · Pen 8', 'piggy-bank', 'brand', 'pigs/edit.php?id=108', '2026-12-05 15:38:46', NULL),
(48, 3, 'pig_updated', 'Pig record updated', 'F-012 · Fattener · 140.00 kg · Pen 8', 'piggy-bank', 'brand', 'pigs/edit.php?id=108', '2026-12-05 15:38:46', NULL),
(49, 1, 'pig_updated', 'Pig record updated', 'F-013 · Fattener · 138.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=125', '2026-12-05 15:38:57', '2026-12-05 15:55:47'),
(50, 2, 'pig_updated', 'Pig record updated', 'F-013 · Fattener · 138.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=125', '2026-12-05 15:38:57', NULL),
(51, 3, 'pig_updated', 'Pig record updated', 'F-013 · Fattener · 138.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=125', '2026-12-05 15:38:57', NULL),
(52, 1, 'pig_updated', 'Pig record updated', 'F-014 · Fattener · 150.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=130', '2026-12-05 15:39:05', '2026-12-05 15:55:47'),
(53, 2, 'pig_updated', 'Pig record updated', 'F-014 · Fattener · 150.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=130', '2026-12-05 15:39:05', NULL),
(54, 3, 'pig_updated', 'Pig record updated', 'F-014 · Fattener · 150.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=130', '2026-12-05 15:39:05', NULL),
(55, 1, 'pig_updated', 'Pig record updated', 'F-015 · Fattener · 141.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=126', '2026-12-05 15:39:11', '2026-12-05 15:55:48'),
(56, 2, 'pig_updated', 'Pig record updated', 'F-015 · Fattener · 141.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=126', '2026-12-05 15:39:11', NULL),
(57, 3, 'pig_updated', 'Pig record updated', 'F-015 · Fattener · 141.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=126', '2026-12-05 15:39:11', NULL),
(58, 1, 'pig_updated', 'Pig record updated', 'F-90015 · Fattener · 102.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=143', '2026-12-05 15:42:36', '2026-12-13 03:48:40'),
(59, 2, 'pig_updated', 'Pig record updated', 'F-90015 · Fattener · 102.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=143', '2026-12-05 15:42:36', NULL),
(60, 3, 'pig_updated', 'Pig record updated', 'F-90015 · Fattener · 102.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=143', '2026-12-05 15:42:36', NULL),
(61, 1, 'pig_updated', 'Pig record updated', 'F-016 · Fattener · 102.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=143', '2026-12-05 15:42:52', '2026-12-13 03:48:31'),
(62, 2, 'pig_updated', 'Pig record updated', 'F-016 · Fattener · 102.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=143', '2026-12-05 15:42:52', NULL),
(63, 3, 'pig_updated', 'Pig record updated', 'F-016 · Fattener · 102.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=143', '2026-12-05 15:42:52', NULL),
(64, 1, 'pig_updated', 'Pig record updated', 'F-017 · Fattener · 98.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=144', '2026-12-05 15:42:59', '2026-12-13 03:45:58'),
(65, 2, 'pig_updated', 'Pig record updated', 'F-017 · Fattener · 98.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=144', '2026-12-05 15:42:59', NULL),
(66, 3, 'pig_updated', 'Pig record updated', 'F-017 · Fattener · 98.00 kg · Pen 13', 'piggy-bank', 'brand', 'pigs/edit.php?id=144', '2026-12-05 15:42:59', NULL),
(67, 1, 'pig_updated', 'Pig record updated', 'F-018 · Fattener · 110.00 kg · Pen 15', 'piggy-bank', 'brand', 'pigs/edit.php?id=146', '2026-12-05 15:43:09', NULL),
(68, 2, 'pig_updated', 'Pig record updated', 'F-018 · Fattener · 110.00 kg · Pen 15', 'piggy-bank', 'brand', 'pigs/edit.php?id=146', '2026-12-05 15:43:09', NULL),
(69, 3, 'pig_updated', 'Pig record updated', 'F-018 · Fattener · 110.00 kg · Pen 15', 'piggy-bank', 'brand', 'pigs/edit.php?id=146', '2026-12-05 15:43:09', NULL),
(70, 1, 'pig_updated', 'Pig record updated', 'F-019 · Fattener · 115.00 kg · Pen 16', 'piggy-bank', 'brand', 'pigs/edit.php?id=147', '2026-12-05 15:43:18', NULL),
(71, 2, 'pig_updated', 'Pig record updated', 'F-019 · Fattener · 115.00 kg · Pen 16', 'piggy-bank', 'brand', 'pigs/edit.php?id=147', '2026-12-05 15:43:18', NULL),
(72, 3, 'pig_updated', 'Pig record updated', 'F-019 · Fattener · 115.00 kg · Pen 16', 'piggy-bank', 'brand', 'pigs/edit.php?id=147', '2026-12-05 15:43:18', NULL),
(73, 1, 'pig_updated', 'Pig record updated', 'F-020 · Fattener · 104.00 kg · Pen 15', 'piggy-bank', 'brand', 'pigs/edit.php?id=156', '2026-12-05 15:43:26', NULL),
(74, 2, 'pig_updated', 'Pig record updated', 'F-020 · Fattener · 104.00 kg · Pen 15', 'piggy-bank', 'brand', 'pigs/edit.php?id=156', '2026-12-05 15:43:26', NULL),
(75, 3, 'pig_updated', 'Pig record updated', 'F-020 · Fattener · 104.00 kg · Pen 15', 'piggy-bank', 'brand', 'pigs/edit.php?id=156', '2026-12-05 15:43:26', NULL),
(76, 1, 'pig_updated', 'Pig record updated', 'F-021 · Fattener · 106.00 kg · Pen 17', 'piggy-bank', 'brand', 'pigs/edit.php?id=149', '2026-12-05 15:43:33', NULL),
(77, 2, 'pig_updated', 'Pig record updated', 'F-021 · Fattener · 106.00 kg · Pen 17', 'piggy-bank', 'brand', 'pigs/edit.php?id=149', '2026-12-05 15:43:33', NULL),
(78, 3, 'pig_updated', 'Pig record updated', 'F-021 · Fattener · 106.00 kg · Pen 17', 'piggy-bank', 'brand', 'pigs/edit.php?id=149', '2026-12-05 15:43:33', NULL),
(79, 1, 'pig_updated', 'Pig record updated', 'F-022 · Fattener · 88.00 kg · Pen 16', 'piggy-bank', 'brand', 'pigs/edit.php?id=157', '2026-12-05 15:47:11', NULL),
(80, 2, 'pig_updated', 'Pig record updated', 'F-022 · Fattener · 88.00 kg · Pen 16', 'piggy-bank', 'brand', 'pigs/edit.php?id=157', '2026-12-05 15:47:11', NULL),
(81, 3, 'pig_updated', 'Pig record updated', 'F-022 · Fattener · 88.00 kg · Pen 16', 'piggy-bank', 'brand', 'pigs/edit.php?id=157', '2026-12-05 15:47:11', NULL),
(82, 1, 'pig_updated', 'Pig record updated', 'F-023 · Fattener · 112.00 kg · Pen 18', 'piggy-bank', 'brand', 'pigs/edit.php?id=150', '2026-12-05 15:47:16', NULL),
(83, 2, 'pig_updated', 'Pig record updated', 'F-023 · Fattener · 112.00 kg · Pen 18', 'piggy-bank', 'brand', 'pigs/edit.php?id=150', '2026-12-05 15:47:16', NULL),
(84, 3, 'pig_updated', 'Pig record updated', 'F-023 · Fattener · 112.00 kg · Pen 18', 'piggy-bank', 'brand', 'pigs/edit.php?id=150', '2026-12-05 15:47:16', NULL),
(85, 1, 'pig_updated', 'Pig record updated', 'F-024 · Fattener · 109.00 kg · Pen 19', 'piggy-bank', 'brand', 'pigs/edit.php?id=152', '2026-12-05 15:47:22', NULL),
(86, 2, 'pig_updated', 'Pig record updated', 'F-024 · Fattener · 109.00 kg · Pen 19', 'piggy-bank', 'brand', 'pigs/edit.php?id=152', '2026-12-05 15:47:22', NULL),
(87, 3, 'pig_updated', 'Pig record updated', 'F-024 · Fattener · 109.00 kg · Pen 19', 'piggy-bank', 'brand', 'pigs/edit.php?id=152', '2026-12-05 15:47:22', '2026-12-05 15:56:07'),
(88, 1, 'pig_updated', 'Pig record updated', 'B-007 · Boar · 180.00 kg · Pen 14', 'piggy-bank', 'brand', 'pigs/edit.php?id=145', '2026-12-05 15:47:48', NULL),
(89, 2, 'pig_updated', 'Pig record updated', 'B-007 · Boar · 180.00 kg · Pen 14', 'piggy-bank', 'brand', 'pigs/edit.php?id=145', '2026-12-05 15:47:48', NULL),
(90, 3, 'pig_updated', 'Pig record updated', 'B-007 · Boar · 180.00 kg · Pen 14', 'piggy-bank', 'brand', 'pigs/edit.php?id=145', '2026-12-05 15:47:48', '2026-12-05 15:56:06'),
(91, 1, 'pig_updated', 'Pig record updated', 'B-008 · Boar · 190.00 kg · Pen 14', 'piggy-bank', 'brand', 'pigs/edit.php?id=155', '2026-12-05 15:47:53', NULL),
(92, 2, 'pig_updated', 'Pig record updated', 'B-008 · Boar · 190.00 kg · Pen 14', 'piggy-bank', 'brand', 'pigs/edit.php?id=155', '2026-12-05 15:47:53', NULL),
(93, 3, 'pig_updated', 'Pig record updated', 'B-008 · Boar · 190.00 kg · Pen 14', 'piggy-bank', 'brand', 'pigs/edit.php?id=155', '2026-12-05 15:47:53', '2026-12-05 15:56:06'),
(94, 1, 'pig_updated', 'Pig record updated', 'B-009 · Boar · 190.00 kg · Pen 18', 'piggy-bank', 'brand', 'pigs/edit.php?id=151', '2026-12-05 15:48:01', '2026-12-05 15:55:41'),
(95, 2, 'pig_updated', 'Pig record updated', 'B-009 · Boar · 190.00 kg · Pen 18', 'piggy-bank', 'brand', 'pigs/edit.php?id=151', '2026-12-05 15:48:01', NULL),
(96, 3, 'pig_updated', 'Pig record updated', 'B-009 · Boar · 190.00 kg · Pen 18', 'piggy-bank', 'brand', 'pigs/edit.php?id=151', '2026-12-05 15:48:01', '2026-12-05 15:56:06'),
(97, 1, 'pig_updated', 'Pig record updated', 'B-010 · Boar · 178.00 kg · Pen 22', 'piggy-bank', 'brand', 'pigs/edit.php?id=161', '2026-12-05 15:48:07', '2026-12-05 15:55:41'),
(98, 2, 'pig_updated', 'Pig record updated', 'B-010 · Boar · 178.00 kg · Pen 22', 'piggy-bank', 'brand', 'pigs/edit.php?id=161', '2026-12-05 15:48:07', NULL),
(99, 3, 'pig_updated', 'Pig record updated', 'B-010 · Boar · 178.00 kg · Pen 22', 'piggy-bank', 'brand', 'pigs/edit.php?id=161', '2026-12-05 15:48:07', '2026-12-05 15:56:05'),
(100, 1, 'pig_updated', 'Sow record updated', 'S-023 · Sow · 150.00 kg · Pen 16', 'heart-pulse', 'brand', 'pigs/edit.php?id=148', '2026-12-05 15:50:50', '2026-12-05 15:55:41'),
(101, 2, 'pig_updated', 'Sow record updated', 'S-023 · Sow · 150.00 kg · Pen 16', 'heart-pulse', 'brand', 'pigs/edit.php?id=148', '2026-12-05 15:50:50', NULL),
(102, 3, 'pig_updated', 'Sow record updated', 'S-023 · Sow · 150.00 kg · Pen 16', 'heart-pulse', 'brand', 'pigs/edit.php?id=148', '2026-12-05 15:50:50', '2026-12-05 15:56:05'),
(103, 1, 'pig_updated', 'Sow record updated', 'S-024 · Sow · 162.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=153', '2026-12-05 15:50:55', '2026-12-05 15:55:41'),
(104, 2, 'pig_updated', 'Sow record updated', 'S-024 · Sow · 162.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=153', '2026-12-05 15:50:55', NULL),
(105, 3, 'pig_updated', 'Sow record updated', 'S-024 · Sow · 162.00 kg · Pen 12', 'heart-pulse', 'brand', 'pigs/edit.php?id=153', '2026-12-05 15:50:55', '2026-12-05 15:56:05'),
(106, 1, 'pig_updated', 'Sow record updated', 'S-025 · Sow · 151.00 kg · Pen 13', 'heart-pulse', 'brand', 'pigs/edit.php?id=154', '2026-12-05 15:51:01', '2026-12-05 15:55:40'),
(107, 2, 'pig_updated', 'Sow record updated', 'S-025 · Sow · 151.00 kg · Pen 13', 'heart-pulse', 'brand', 'pigs/edit.php?id=154', '2026-12-05 15:51:01', NULL),
(108, 3, 'pig_updated', 'Sow record updated', 'S-025 · Sow · 151.00 kg · Pen 13', 'heart-pulse', 'brand', 'pigs/edit.php?id=154', '2026-12-05 15:51:01', '2026-12-05 15:56:05'),
(109, 1, 'pig_updated', 'Sow record updated', 'S-026 · Sow · 172.00 kg · Pen 21', 'heart-pulse', 'brand', 'pigs/edit.php?id=160', '2026-12-05 15:51:05', '2026-12-05 15:55:40'),
(110, 2, 'pig_updated', 'Sow record updated', 'S-026 · Sow · 172.00 kg · Pen 21', 'heart-pulse', 'brand', 'pigs/edit.php?id=160', '2026-12-05 15:51:05', NULL),
(111, 3, 'pig_updated', 'Sow record updated', 'S-026 · Sow · 172.00 kg · Pen 21', 'heart-pulse', 'brand', 'pigs/edit.php?id=160', '2026-12-05 15:51:05', '2026-12-05 15:56:04'),
(112, 1, 'pig_updated', 'Sow record updated', 'S-027 · Sow · 160.00 kg · Pen 23', 'heart-pulse', 'brand', 'pigs/edit.php?id=162', '2026-12-05 15:51:10', '2026-12-05 15:55:40'),
(113, 2, 'pig_updated', 'Sow record updated', 'S-027 · Sow · 160.00 kg · Pen 23', 'heart-pulse', 'brand', 'pigs/edit.php?id=162', '2026-12-05 15:51:10', NULL),
(114, 3, 'pig_updated', 'Sow record updated', 'S-027 · Sow · 160.00 kg · Pen 23', 'heart-pulse', 'brand', 'pigs/edit.php?id=162', '2026-12-05 15:51:10', '2026-12-05 15:56:04'),
(115, 1, 'pig_updated', 'Sow record updated', 'S-028 · Sow · 168.00 kg · Pen 24', 'heart-pulse', 'brand', 'pigs/edit.php?id=163', '2026-12-05 15:51:15', '2026-12-05 15:55:40'),
(116, 2, 'pig_updated', 'Sow record updated', 'S-028 · Sow · 168.00 kg · Pen 24', 'heart-pulse', 'brand', 'pigs/edit.php?id=163', '2026-12-05 15:51:15', NULL),
(117, 3, 'pig_updated', 'Sow record updated', 'S-028 · Sow · 168.00 kg · Pen 24', 'heart-pulse', 'brand', 'pigs/edit.php?id=163', '2026-12-05 15:51:15', '2026-12-05 15:56:04'),
(118, 1, 'pig_updated', 'Sow record updated', 'S-029 · Sow · 155.00 kg · Pen 25', 'heart-pulse', 'brand', 'pigs/edit.php?id=164', '2026-12-05 15:51:20', '2026-12-05 15:55:39'),
(119, 2, 'pig_updated', 'Sow record updated', 'S-029 · Sow · 155.00 kg · Pen 25', 'heart-pulse', 'brand', 'pigs/edit.php?id=164', '2026-12-05 15:51:20', NULL),
(120, 3, 'pig_updated', 'Sow record updated', 'S-029 · Sow · 155.00 kg · Pen 25', 'heart-pulse', 'brand', 'pigs/edit.php?id=164', '2026-12-05 15:51:20', '2026-12-05 15:56:03'),
(121, 1, 'sow_added', 'Pregnancy recorded', 'S-010 · Mated Sep 11, 2026 · Due Jan 3, 2027', 'heart-pulse', 'success', 'sows/edit.php?id=917', '2026-12-05 16:01:30', '2026-12-05 16:01:34'),
(122, 2, 'sow_added', 'Pregnancy recorded', 'S-010 · Mated Sep 11, 2026 · Due Jan 3, 2027', 'heart-pulse', 'success', 'sows/edit.php?id=917', '2026-12-05 16:01:30', NULL),
(123, 3, 'sow_added', 'Pregnancy recorded', 'S-010 · Mated Sep 11, 2026 · Due Jan 3, 2027', 'heart-pulse', 'success', 'sows/edit.php?id=917', '2026-12-05 16:01:30', NULL),
(124, 1, 'pig_added', 'Pig added to herd', 'B-011 · Boar · 123.00 kg · Pen 1', 'piggy-bank', 'brand', 'pigs/edit.php?id=165', '2026-12-05 16:11:43', NULL),
(125, 2, 'pig_added', 'Pig added to herd', 'B-011 · Boar · 123.00 kg · Pen 1', 'piggy-bank', 'brand', 'pigs/edit.php?id=165', '2026-12-05 16:11:43', NULL),
(126, 3, 'pig_added', 'Pig added to herd', 'B-011 · Boar · 123.00 kg · Pen 1', 'piggy-bank', 'brand', 'pigs/edit.php?id=165', '2026-12-05 16:11:43', NULL),
(127, 1, 'pig_updated', 'Pig record updated', 'P-041 · Piglet · 4.00 kg · Pen 11', 'piggy-bank', 'brand', 'pigs/edit.php?id=141', '2026-12-13 03:23:19', NULL),
(128, 2, 'pig_updated', 'Pig record updated', 'P-041 · Piglet · 4.00 kg · Pen 11', 'piggy-bank', 'brand', 'pigs/edit.php?id=141', '2026-12-13 03:23:19', NULL),
(129, 3, 'pig_updated', 'Pig record updated', 'P-041 · Piglet · 4.00 kg · Pen 11', 'piggy-bank', 'brand', 'pigs/edit.php?id=141', '2026-12-13 03:23:19', NULL),
(130, 1, 'piglet_category_changed', 'Piglet category updated', 'P-065 changed to B-065 · Boar', 'arrow-right-left', 'brand', 'pigs/edit.php?id=166', '2026-12-13 03:23:26', NULL),
(131, 2, 'piglet_category_changed', 'Piglet category updated', 'P-065 changed to B-065 · Boar', 'arrow-right-left', 'brand', 'pigs/edit.php?id=166', '2026-12-13 03:23:26', NULL),
(132, 3, 'piglet_category_changed', 'Piglet category updated', 'P-065 changed to B-065 · Boar', 'arrow-right-left', 'brand', 'pigs/edit.php?id=166', '2026-12-13 03:23:26', NULL),
(133, 1, 'pig_updated', 'Pig record updated', 'P-065 · Piglet · 1.50 kg · Pen 1', 'piggy-bank', 'brand', 'pigs/edit.php?id=166', '2026-12-13 03:24:46', NULL),
(134, 2, 'pig_updated', 'Pig record updated', 'P-065 · Piglet · 1.50 kg · Pen 1', 'piggy-bank', 'brand', 'pigs/edit.php?id=166', '2026-12-13 03:24:46', NULL),
(135, 3, 'pig_updated', 'Pig record updated', 'P-065 · Piglet · 1.50 kg · Pen 1', 'piggy-bank', 'brand', 'pigs/edit.php?id=166', '2026-12-13 03:24:46', NULL),
(136, 1, 'pig_updated', 'Pig record updated', 'P-058 · Piglet · 16.00 kg · Pen 20', 'piggy-bank', 'brand', 'pigs/edit.php?id=158', '2026-12-13 03:40:43', NULL),
(137, 2, 'pig_updated', 'Pig record updated', 'P-058 · Piglet · 16.00 kg · Pen 20', 'piggy-bank', 'brand', 'pigs/edit.php?id=158', '2026-12-13 03:40:43', NULL),
(138, 3, 'pig_updated', 'Pig record updated', 'P-058 · Piglet · 16.00 kg · Pen 20', 'piggy-bank', 'brand', 'pigs/edit.php?id=158', '2026-12-13 03:40:43', NULL),
(139, 1, 'pig_updated', 'Pig record updated', 'P-058 · Piglet · 16.00 kg · Pen 20', 'piggy-bank', 'brand', 'pigs/edit.php?id=158', '2026-12-13 03:41:03', '2026-12-13 03:41:06'),
(140, 2, 'pig_updated', 'Pig record updated', 'P-058 · Piglet · 16.00 kg · Pen 20', 'piggy-bank', 'brand', 'pigs/edit.php?id=158', '2026-12-13 03:41:03', NULL),
(141, 3, 'pig_updated', 'Pig record updated', 'P-058 · Piglet · 16.00 kg · Pen 20', 'piggy-bank', 'brand', 'pigs/edit.php?id=158', '2026-12-13 03:41:03', NULL),
(142, 1, 'sow_updated', 'Sow breeding record updated', 'S-028 · Mated Sep 28, 2026 · Due Jan 20, 2027', 'calendar-days', 'brand', 'sows/edit.php?id=909', '2026-12-13 03:50:37', NULL),
(143, 2, 'sow_updated', 'Sow breeding record updated', 'S-028 · Mated Sep 28, 2026 · Due Jan 20, 2027', 'calendar-days', 'brand', 'sows/edit.php?id=909', '2026-12-13 03:50:37', NULL),
(144, 3, 'sow_updated', 'Sow breeding record updated', 'S-028 · Mated Sep 28, 2026 · Due Jan 20, 2027', 'calendar-days', 'brand', 'sows/edit.php?id=909', '2026-12-13 03:50:37', NULL),
(145, 1, 'sow_updated', 'Sow breeding record updated', 'S-062 · Mated Sep 24, 2026 · Due Jan 16, 2027', 'calendar-days', 'brand', 'sows/edit.php?id=914', '2026-12-13 03:50:55', NULL),
(146, 2, 'sow_updated', 'Sow breeding record updated', 'S-062 · Mated Sep 24, 2026 · Due Jan 16, 2027', 'calendar-days', 'brand', 'sows/edit.php?id=914', '2026-12-13 03:50:55', NULL),
(147, 3, 'sow_updated', 'Sow breeding record updated', 'S-062 · Mated Sep 24, 2026 · Due Jan 16, 2027', 'calendar-days', 'brand', 'sows/edit.php?id=914', '2026-12-13 03:50:55', NULL),
(148, 1, 'sow_updated', 'Sow breeding record updated', 'S-031 · Mated Aug 11, 2026 · Due Dec 3, 2026', 'calendar-days', 'brand', 'sows/edit.php?id=917', '2026-12-13 03:51:21', NULL),
(149, 2, 'sow_updated', 'Sow breeding record updated', 'S-031 · Mated Aug 11, 2026 · Due Dec 3, 2026', 'calendar-days', 'brand', 'sows/edit.php?id=917', '2026-12-13 03:51:21', NULL),
(150, 3, 'sow_updated', 'Sow breeding record updated', 'S-031 · Mated Aug 11, 2026 · Due Dec 3, 2026', 'calendar-days', 'brand', 'sows/edit.php?id=917', '2026-12-13 03:51:21', NULL),
(151, 1, 'sow_updated', 'Sow breeding record updated', 'S-031 · Mated Aug 18, 2026 · Due Dec 10, 2026', 'calendar-days', 'brand', 'sows/edit.php?id=917', '2026-12-13 03:51:34', NULL),
(152, 2, 'sow_updated', 'Sow breeding record updated', 'S-031 · Mated Aug 18, 2026 · Due Dec 10, 2026', 'calendar-days', 'brand', 'sows/edit.php?id=917', '2026-12-13 03:51:34', NULL),
(153, 3, 'sow_updated', 'Sow breeding record updated', 'S-031 · Mated Aug 18, 2026 · Due Dec 10, 2026', 'calendar-days', 'brand', 'sows/edit.php?id=917', '2026-12-13 03:51:34', NULL),
(154, 1, 'sow_updated', 'Sow breeding record updated', 'S-031 · Mated Aug 21, 2026 · Due Dec 13, 2026', 'calendar-days', 'brand', 'sows/edit.php?id=917', '2026-12-13 03:51:40', NULL),
(155, 2, 'sow_updated', 'Sow breeding record updated', 'S-031 · Mated Aug 21, 2026 · Due Dec 13, 2026', 'calendar-days', 'brand', 'sows/edit.php?id=917', '2026-12-13 03:51:40', NULL),
(156, 3, 'sow_updated', 'Sow breeding record updated', 'S-031 · Mated Aug 21, 2026 · Due Dec 13, 2026', 'calendar-days', 'brand', 'sows/edit.php?id=917', '2026-12-13 03:51:40', NULL),
(157, 1, 'pig_updated', 'Sow record updated', 'S-001 · Sow · 184.00 kg · Pen 1', 'heart-pulse', 'brand', 'pigs/edit.php?id=101', '2026-12-13 04:17:01', NULL),
(158, 2, 'pig_updated', 'Sow record updated', 'S-001 · Sow · 184.00 kg · Pen 1', 'heart-pulse', 'brand', 'pigs/edit.php?id=101', '2026-12-13 04:17:01', NULL),
(159, 3, 'pig_updated', 'Sow record updated', 'S-001 · Sow · 184.00 kg · Pen 1', 'heart-pulse', 'brand', 'pigs/edit.php?id=101', '2026-12-13 04:17:01', NULL),
(160, 1, 'pig_updated', 'Sow record updated', 'S-002 · Sow · 195.00 kg · Pen 2', 'heart-pulse', 'brand', 'pigs/edit.php?id=102', '2026-12-13 04:17:13', NULL),
(161, 2, 'pig_updated', 'Sow record updated', 'S-002 · Sow · 195.00 kg · Pen 2', 'heart-pulse', 'brand', 'pigs/edit.php?id=102', '2026-12-13 04:17:13', NULL),
(162, 3, 'pig_updated', 'Sow record updated', 'S-002 · Sow · 195.00 kg · Pen 2', 'heart-pulse', 'brand', 'pigs/edit.php?id=102', '2026-12-13 04:17:13', NULL),
(163, 1, 'sow_added', 'Pregnancy recorded', 'S-007 · Mated Dec 13, 2026 · Due Apr 6, 2027', 'heart-pulse', 'success', 'sows/edit.php?id=918', '2026-12-13 04:19:18', NULL),
(164, 2, 'sow_added', 'Pregnancy recorded', 'S-007 · Mated Dec 13, 2026 · Due Apr 6, 2027', 'heart-pulse', 'success', 'sows/edit.php?id=918', '2026-12-13 04:19:18', NULL),
(165, 3, 'sow_added', 'Pregnancy recorded', 'S-007 · Mated Dec 13, 2026 · Due Apr 6, 2027', 'heart-pulse', 'success', 'sows/edit.php?id=918', '2026-12-13 04:19:18', NULL),
(166, 1, 'sow_updated', 'Sow breeding record updated', 'S-062 · Mated Aug 27, 2026 · Due Dec 19, 2026', 'calendar-days', 'brand', 'sows/edit.php?id=914', '2026-12-14 12:17:04', NULL),
(167, 2, 'sow_updated', 'Sow breeding record updated', 'S-062 · Mated Aug 27, 2026 · Due Dec 19, 2026', 'calendar-days', 'brand', 'sows/edit.php?id=914', '2026-12-14 12:17:04', NULL),
(168, 3, 'sow_updated', 'Sow breeding record updated', 'S-062 · Mated Aug 27, 2026 · Due Dec 19, 2026', 'calendar-days', 'brand', 'sows/edit.php?id=914', '2026-12-14 12:17:04', NULL),
(169, 1, 'pig_updated', 'Pig record updated', 'P-065 · Piglet · 1.50 kg · Pen 10', 'piggy-bank', 'brand', 'pigs/edit.php?id=166', '2026-12-14 14:44:20', NULL),
(170, 3, 'pig_updated', 'Pig record updated', 'P-065 · Piglet · 1.50 kg · Pen 10', 'piggy-bank', 'brand', 'pigs/edit.php?id=166', '2026-12-14 14:44:20', NULL),
(171, 1, 'pig_updated', 'Sow record updated', 'S-060 · Sow · 172.00 kg · Pen 3 · Fatteners', 'heart-pulse', 'brand', 'pigs/edit.php?id=160', '2026-12-14 15:22:30', NULL),
(172, 3, 'pig_updated', 'Sow record updated', 'S-060 · Sow · 172.00 kg · Pen 3 · Fatteners', 'heart-pulse', 'brand', 'pigs/edit.php?id=160', '2026-12-14 15:22:30', NULL),
(173, 1, 'sow_failed', 'Sow breeding cycle failed', 'S-031 · Breeding record marked failed', 'triangle-alert', 'warning', 'sows/edit.php?id=917', '2026-12-14 15:50:14', NULL),
(174, 3, 'sow_failed', 'Sow breeding cycle failed', 'S-031 · Breeding record marked failed', 'triangle-alert', 'warning', 'sows/edit.php?id=917', '2026-12-14 15:50:14', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pens`
--

CREATE TABLE `pens` (
  `pen_id` int UNSIGNED NOT NULL,
  `pen_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pen_label` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `capacity` int UNSIGNED NOT NULL,
  `is_active` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pens`
--

INSERT INTO `pens` (`pen_id`, `pen_name`, `pen_label`, `capacity`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '1', 'Boars', 10, 1, '2026-12-14 13:35:01', '2026-12-14 15:19:55'),
(2, '2', 'Boars', 12, 1, '2026-12-14 13:35:01', '2026-12-14 15:20:22'),
(3, '3', 'Fatteners', 10, 1, '2026-12-14 13:35:01', '2026-12-14 15:20:35'),
(6, '4', 'Sows', 10, 1, '2026-12-14 13:35:01', '2026-12-14 15:33:24'),
(8, '5', 'Pig Family 1', 10, 1, '2026-12-14 13:35:01', '2026-12-14 15:33:31'),
(9, '6', 'Fatteners 2', 10, 1, '2026-12-14 13:35:01', '2026-12-14 15:34:08'),
(10, '7', '', 10, 1, '2026-12-14 13:35:01', '2026-12-14 14:58:29'),
(11, '8', '', 10, 1, '2026-12-14 13:35:01', '2026-12-14 14:58:34'),
(12, '9', '', 10, 1, '2026-12-14 13:35:01', '2026-12-14 14:58:40'),
(13, '10', '', 10, 1, '2026-12-14 13:35:01', '2026-12-14 14:58:46'),
(23, '23', '', 10, 1, '2026-12-14 13:35:01', '2026-12-14 14:49:24'),
(24, '24', '', 10, 0, '2026-12-14 13:35:01', '2026-12-14 15:23:58');

-- --------------------------------------------------------

--
-- Table structure for table `pen_transfers`
--

CREATE TABLE `pen_transfers` (
  `transfer_id` int UNSIGNED NOT NULL,
  `pig_id` int UNSIGNED DEFAULT NULL,
  `pig_tag_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_pen_id` int UNSIGNED DEFAULT NULL,
  `from_pen_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `from_pen_label` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_pen_id` int UNSIGNED DEFAULT NULL,
  `to_pen_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `to_pen_label` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `moved_by` int UNSIGNED DEFAULT NULL,
  `moved_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pen_transfers`
--

INSERT INTO `pen_transfers` (`transfer_id`, `pig_id`, `pig_tag_number`, `from_pen_id`, `from_pen_name`, `from_pen_label`, `to_pen_id`, `to_pen_name`, `to_pen_label`, `moved_by`, `moved_at`) VALUES
(1, 156, 'F-056', NULL, '15', NULL, 1, '1', NULL, 1, '2026-12-14 13:36:49'),
(2, 155, 'B-055', NULL, '14', NULL, 1, '1', NULL, 1, '2026-12-14 13:52:34'),
(3, 134, 'B-034', 2, '2', NULL, 1, '1', NULL, 1, '2026-12-14 13:52:44'),
(5, 164, 'S-064', NULL, '25', NULL, 10, '10', NULL, 1, '2026-12-14 14:36:40'),
(6, 158, 'P-058', NULL, '20', NULL, 3, '3', NULL, 1, '2026-12-14 14:58:59'),
(7, 159, 'P-059', NULL, '20', NULL, 3, '3', NULL, 1, '2026-12-14 14:58:59'),
(8, 160, 'S-060', NULL, '21', NULL, 2, '2', NULL, 1, '2026-12-14 14:59:11'),
(9, 161, 'B-061', NULL, '22', NULL, 2, '2', NULL, 1, '2026-12-14 14:59:18'),
(10, 156, 'F-056', 1, '1', 'Boars', 3, '3', 'Fatteners', 1, '2026-12-14 15:20:55'),
(11, 115, 'F-015', 10, '7', '', 3, '3', 'Fatteners', 1, '2026-12-14 15:21:05'),
(12, 116, 'F-016', 10, '7', '', 3, '3', 'Fatteners', 1, '2026-12-14 15:21:05'),
(13, 103, 'B-003', 3, '3', 'Fatteners', 2, '2', 'Boars', 3, '2026-12-14 15:22:04'),
(14, 160, 'S-060', 2, '2', 'Boars', 3, '3', 'Fatteners', 3, '2026-12-14 15:22:30'),
(15, 163, 'S-063', 24, '24', '', 6, '4', 'Sows', 1, '2026-12-14 15:23:30'),
(16, 160, 'S-060', 3, '3', 'Fatteners', 6, '4', 'Sows', 1, '2026-12-14 15:24:23'),
(17, 134, 'B-034', 1, '1', 'Boars', 2, '2', 'Boars', 1, '2026-12-14 15:27:30'),
(18, 155, 'B-055', 1, '1', 'Boars', 2, '2', 'Boars', 1, '2026-12-14 15:27:30'),
(19, 108, 'F-008', 8, '5', 'Pig Family 1', 3, '3', 'Fatteners', 1, '2026-12-14 15:33:39'),
(20, 109, 'F-009', 8, '5', 'Pig Family 1', 3, '3', 'Fatteners', 1, '2026-12-14 15:33:39'),
(21, 110, 'F-010', 8, '5', 'Pig Family 1', 3, '3', 'Fatteners', 1, '2026-12-14 15:33:39'),
(22, 160, 'S-060', 6, '4', 'Sows', 8, '5', 'Pig Family 1', 1, '2026-12-14 15:33:53'),
(23, 140, 'P-040', 11, '8', '', 8, '5', 'Pig Family 1', 1, '2026-12-14 15:44:57'),
(24, 141, 'P-041', 11, '8', '', 8, '5', 'Pig Family 1', 1, '2026-12-14 15:44:57');

-- --------------------------------------------------------

--
-- Table structure for table `pigs`
--

CREATE TABLE `pigs` (
  `pig_id` int UNSIGNED NOT NULL,
  `tag_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tag_sequence` int UNSIGNED NOT NULL,
  `category` enum('boar','fattener','sow','piglet') COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight` decimal(10,2) NOT NULL,
  `pen_id` int UNSIGNED DEFAULT NULL,
  `status` enum('active','sold','dead') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `date_added` date NOT NULL DEFAULT (curdate()),
  `birth_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pigs`
--

INSERT INTO `pigs` (`pig_id`, `tag_number`, `tag_sequence`, `category`, `weight`, `pen_id`, `status`, `date_added`, `birth_date`) VALUES
(101, 'S-001', 1, 'sow', 184.00, 1, 'sold', '2026-06-03', NULL),
(102, 'S-002', 2, 'sow', 195.00, 2, 'sold', '2026-06-04', NULL),
(103, 'B-003', 3, 'boar', 206.00, 2, 'active', '2026-06-05', NULL),
(104, 'F-004', 4, 'fattener', 96.00, NULL, 'sold', '2026-06-06', NULL),
(105, 'F-005', 5, 'fattener', 99.00, NULL, 'sold', '2026-06-07', NULL),
(106, 'S-006', 6, 'sow', 18.00, 6, 'active', '2026-06-08', NULL),
(107, 'S-007', 7, 'sow', 21.00, 11, 'active', '2026-06-09', NULL),
(108, 'F-008', 8, 'fattener', 140.00, 3, 'active', '2026-06-10', NULL),
(109, 'F-009', 9, 'fattener', 142.00, 3, 'active', '2026-06-11', NULL),
(110, 'F-010', 10, 'fattener', 145.00, 3, 'active', '2026-06-12', NULL),
(111, 'F-011', 11, 'fattener', 101.00, 9, 'sold', '2026-06-13', NULL),
(112, 'F-012', 12, 'fattener', 104.00, 9, 'active', '2026-06-14', NULL),
(113, 'F-013', 13, 'fattener', 107.00, 9, 'active', '2026-06-15', NULL),
(114, 'F-014', 14, 'fattener', 109.00, 9, 'active', '2026-06-16', NULL),
(115, 'F-015', 15, 'fattener', 112.00, 3, 'active', '2026-06-17', NULL),
(116, 'F-016', 16, 'fattener', 115.00, 3, 'active', '2026-06-18', NULL),
(117, 'S-017', 17, 'sow', 19.00, 11, 'active', '2026-06-19', NULL),
(118, 'S-018', 18, 'sow', 20.00, 11, 'dead', '2026-06-20', NULL),
(119, 'S-019', 19, 'sow', 22.00, 11, 'active', '2026-06-21', NULL),
(120, 'S-020', 20, 'sow', 23.00, 11, 'active', '2026-06-22', NULL),
(121, 'S-021', 21, 'sow', 24.00, 12, 'active', '2026-06-23', NULL),
(122, 'S-022', 22, 'sow', 25.00, 12, 'active', '2026-06-24', NULL),
(123, 'S-023', 23, 'sow', 26.00, 12, 'active', '2026-06-25', NULL),
(124, 'S-024', 24, 'sow', 27.00, 12, 'dead', '2026-06-26', NULL),
(125, 'F-025', 25, 'fattener', 138.00, 13, 'active', '2026-06-27', NULL),
(126, 'F-026', 26, 'fattener', 141.00, 13, 'dead', '2026-06-28', NULL),
(127, 'S-027', 27, 'sow', 143.00, 13, 'active', '2026-06-29', NULL),
(128, 'S-028', 28, 'sow', 146.00, 13, 'active', '2026-06-30', NULL),
(129, 'S-029', 29, 'sow', 148.00, 1, 'sold', '2026-07-01', NULL),
(130, 'F-030', 30, 'fattener', 150.00, 13, 'dead', '2026-07-02', NULL),
(131, 'S-031', 31, 'sow', 178.00, 1, 'active', '2026-10-28', NULL),
(132, 'S-032', 32, 'sow', 195.00, 1, 'active', '2026-10-28', NULL),
(133, 'B-033', 33, 'boar', 195.00, 2, 'active', '2026-10-29', NULL),
(134, 'B-034', 34, 'boar', 169.00, 2, 'active', '2026-10-29', NULL),
(135, 'S-035', 35, 'sow', 158.02, 1, 'active', '2026-10-29', NULL),
(136, 'P-036', 36, 'piglet', 4.00, 1, 'active', '2026-12-04', '2026-12-04'),
(137, 'P-037', 37, 'piglet', 4.00, 6, 'active', '2026-12-04', '2026-12-04'),
(138, 'P-038', 38, 'piglet', 4.00, 6, 'active', '2026-12-04', '2026-12-04'),
(139, 'P-039', 39, 'piglet', 4.00, 6, 'active', '2026-12-04', '2026-12-04'),
(140, 'P-040', 40, 'piglet', 3.00, 8, 'active', '2026-12-04', '2026-12-04'),
(141, 'P-041', 41, 'piglet', 4.00, 8, 'active', '2026-12-04', '2026-10-14'),
(142, 'B-042', 42, 'boar', 178.00, 1, 'dead', '2026-12-05', NULL),
(143, 'F-043', 43, 'fattener', 102.00, 13, 'sold', '2026-09-08', NULL),
(144, 'F-044', 44, 'fattener', 98.00, 13, 'sold', '2026-09-15', NULL),
(145, 'B-045', 45, 'boar', 180.00, NULL, 'sold', '2026-09-22', NULL),
(146, 'F-046', 46, 'fattener', 110.00, NULL, 'sold', '2026-10-01', NULL),
(147, 'F-047', 47, 'fattener', 115.00, NULL, 'sold', '2026-10-09', NULL),
(148, 'S-048', 48, 'sow', 150.00, NULL, 'sold', '2026-10-14', NULL),
(149, 'F-049', 49, 'fattener', 106.00, NULL, 'sold', '2026-10-31', NULL),
(150, 'F-050', 50, 'fattener', 112.00, NULL, 'sold', '2026-11-07', NULL),
(151, 'B-051', 51, 'boar', 190.00, NULL, 'sold', '2026-11-14', NULL),
(152, 'F-052', 52, 'fattener', 109.00, NULL, 'sold', '2026-11-21', NULL),
(153, 'S-053', 53, 'sow', 162.00, 12, 'active', '2026-09-12', NULL),
(154, 'S-054', 54, 'sow', 151.00, 13, 'active', '2026-10-04', NULL),
(155, 'B-055', 55, 'boar', 190.00, 2, 'active', '2026-10-20', NULL),
(156, 'F-056', 56, 'fattener', 104.00, 3, 'active', '2026-10-24', NULL),
(157, 'F-057', 57, 'fattener', 88.00, NULL, 'dead', '2026-11-02', NULL),
(158, 'P-058', 58, 'piglet', 16.00, 3, 'active', '2026-11-05', '2026-11-05'),
(159, 'P-059', 59, 'piglet', 12.50, 3, 'active', '2026-11-15', '2026-11-15'),
(160, 'S-060', 60, 'sow', 172.00, 8, 'active', '2026-11-30', NULL),
(161, 'B-061', 61, 'boar', 178.00, 2, 'active', '2026-12-01', NULL),
(162, 'S-062', 62, 'sow', 160.00, 23, 'active', '2026-09-10', NULL),
(163, 'S-063', 63, 'sow', 168.00, 6, 'active', '2026-09-30', NULL),
(164, 'S-064', 64, 'sow', 155.00, 10, 'active', '2026-10-20', NULL),
(166, 'P-065', 65, 'piglet', 1.50, 10, 'active', '2026-12-13', '2026-10-14');

-- --------------------------------------------------------

--
-- Table structure for table `pig_tag_counter`
--

CREATE TABLE `pig_tag_counter` (
  `counter_id` tinyint UNSIGNED NOT NULL,
  `last_number` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pig_tag_counter`
--

INSERT INTO `pig_tag_counter` (`counter_id`, `last_number`) VALUES
(1, 65);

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
(1035, 'Lucy', '2026-11-10', 43000.00),
(1036, 'Tumalim Meat Traders', '2026-09-18', 12750.00),
(1037, 'Tumalim Meat Traders', '2026-09-29', 12446.00),
(1038, 'Balayan Meat Traders', '2026-10-08', 21600.00),
(1039, 'Clyde Brucal', '2026-10-16', 14520.00),
(1040, 'Balayan Meat Traders', '2026-10-23', 15525.00),
(1041, 'Banilad Meat Traders', '2026-11-03', 21750.00),
(1042, 'Jotaro Kujo', '2026-11-13', 14840.00),
(1043, 'Clove', '2026-11-20', 15904.00),
(1044, 'Reyna', '2026-11-29', 23750.00),
(1045, 'Jolyne Cujoh', '2026-12-03', 15805.00);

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
(6, 1035, 105, 99.00, 215.00),
(7, 1036, 143, 102.00, 125.00),
(8, 1037, 144, 98.00, 127.00),
(9, 1038, 145, 180.00, 120.00),
(10, 1039, 146, 110.00, 132.00),
(11, 1040, 147, 115.00, 135.00),
(12, 1041, 148, 150.00, 145.00),
(13, 1042, 149, 106.00, 140.00),
(14, 1043, 150, 112.00, 142.00),
(15, 1044, 151, 190.00, 125.00),
(16, 1045, 152, 109.00, 145.00);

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
(4306, 'ESP32', 31.80, 65.30, '2026-11-10 15:55:20'),
(4307, 'ESP32', 28.80, 70.10, '2026-12-05 20:59:09'),
(4308, 'ESP32', 28.80, 70.10, '2026-12-05 20:59:19'),
(4309, 'ESP32', 28.90, 70.20, '2026-12-05 20:59:30'),
(4310, 'ESP32', 28.80, 70.10, '2026-12-05 20:59:40'),
(4311, 'ESP32', 28.90, 70.10, '2026-12-05 20:59:50'),
(4312, 'ESP32', 28.80, 70.10, '2026-12-05 21:00:00'),
(4313, 'ESP32', 28.80, 70.10, '2026-12-05 21:00:10'),
(4314, 'ESP32', 28.80, 70.10, '2026-12-05 21:00:20'),
(4315, 'ESP32', 28.80, 70.20, '2026-12-05 21:00:30'),
(4316, 'ESP32', 28.90, 70.20, '2026-12-05 21:00:41'),
(4317, 'ESP32', 28.80, 70.10, '2026-12-05 21:00:51'),
(4318, 'ESP32', 28.90, 70.10, '2026-12-05 21:01:01'),
(4319, 'ESP32', 28.90, 70.10, '2026-12-05 21:01:11'),
(4320, 'ESP32', 28.80, 70.10, '2026-12-05 21:01:21'),
(4321, 'ESP32', 28.90, 70.10, '2026-12-05 21:01:31'),
(4322, 'ESP32', 28.90, 70.10, '2026-12-05 21:01:41'),
(4323, 'ESP32', 28.90, 70.00, '2026-12-05 21:01:51'),
(4324, 'ESP32', 28.90, 70.00, '2026-12-05 21:02:02'),
(4325, 'ESP32', 28.90, 69.80, '2026-12-05 21:02:12'),
(4326, 'ESP32', 29.00, 69.90, '2026-12-05 21:02:22'),
(4327, 'ESP32', 29.00, 69.90, '2026-12-05 21:02:32'),
(4328, 'ESP32', 29.00, 69.80, '2026-12-05 21:02:42'),
(4329, 'ESP32', 28.90, 69.90, '2026-12-05 21:02:52'),
(4330, 'ESP32', 28.90, 69.70, '2026-12-05 21:03:03'),
(4331, 'ESP32', 28.90, 69.80, '2026-12-05 21:03:13'),
(4332, 'ESP32', 28.90, 69.80, '2026-12-05 21:03:23'),
(4333, 'ESP32', 29.00, 69.80, '2026-12-05 21:03:33'),
(4334, 'ESP32', 29.00, 69.80, '2026-12-05 21:03:43'),
(4335, 'ESP32', 29.00, 69.80, '2026-12-05 21:03:54'),
(4336, 'ESP32', 29.00, 69.70, '2026-12-05 21:04:04'),
(4337, 'ESP32', 29.00, 69.70, '2026-12-05 21:04:14'),
(4338, 'ESP32', 29.00, 69.60, '2026-12-05 21:04:24'),
(4339, 'ESP32', 29.10, 69.60, '2026-12-05 21:04:34'),
(4340, 'ESP32', 29.10, 69.50, '2026-12-05 21:04:44'),
(4341, 'ESP32', 29.10, 69.60, '2026-12-05 21:04:55'),
(4342, 'ESP32', 29.00, 69.60, '2026-12-05 21:05:05'),
(4343, 'ESP32', 29.10, 69.70, '2026-12-05 21:05:15'),
(4344, 'ESP32', 29.00, 69.60, '2026-12-05 21:05:25'),
(4345, 'ESP32', 29.10, 69.60, '2026-12-05 21:05:35'),
(4346, 'ESP32', 29.00, 69.60, '2026-12-05 21:05:45'),
(4347, 'ESP32', 29.00, 69.70, '2026-12-05 21:05:55'),
(4348, 'ESP32', 29.10, 69.70, '2026-12-05 21:06:06'),
(4349, 'ESP32', 29.10, 69.70, '2026-12-05 21:06:16'),
(4350, 'ESP32', 29.10, 69.70, '2026-12-05 21:06:26'),
(4351, 'ESP32', 29.00, 69.70, '2026-12-05 21:06:36'),
(4352, 'ESP32', 29.00, 69.80, '2026-12-05 21:06:46'),
(4353, 'ESP32', 29.00, 69.90, '2026-12-05 21:06:56'),
(4354, 'ESP32', 29.00, 69.80, '2026-12-05 21:07:06'),
(4355, 'ESP32', 29.00, 69.90, '2026-12-05 21:07:16'),
(4356, 'ESP32', 29.00, 70.00, '2026-12-05 21:07:27'),
(4357, 'ESP32', 29.00, 70.00, '2026-12-05 21:07:37'),
(4358, 'ESP32', 28.90, 70.10, '2026-12-05 21:07:47'),
(4359, 'ESP32', 29.00, 70.10, '2026-12-05 21:07:57'),
(4360, 'ESP32', 29.00, 70.10, '2026-12-05 21:08:07'),
(4361, 'ESP32', 29.00, 70.10, '2026-12-05 21:08:18'),
(4362, 'ESP32', 29.00, 70.10, '2026-12-05 21:08:28'),
(4363, 'ESP32', 29.00, 70.20, '2026-12-05 21:08:38'),
(4364, 'ESP32', 29.00, 70.10, '2026-12-05 21:08:48'),
(4365, 'ESP32', 29.00, 70.10, '2026-12-05 21:08:58'),
(4366, 'ESP32', 29.00, 70.10, '2026-12-05 21:09:08'),
(4367, 'ESP32', 29.00, 70.20, '2026-12-05 21:09:19'),
(4368, 'ESP32', 29.00, 70.20, '2026-12-05 21:09:29'),
(4369, 'ESP32', 28.90, 70.20, '2026-12-05 21:09:39'),
(4370, 'ESP32', 28.90, 70.30, '2026-12-05 21:09:49'),
(4371, 'ESP32', 28.90, 70.40, '2026-12-05 21:09:59'),
(4372, 'ESP32', 28.90, 70.40, '2026-12-05 21:10:23'),
(4373, 'ESP32', 28.90, 70.40, '2026-12-05 21:10:43'),
(4374, 'ESP32', 28.90, 70.30, '2026-12-05 21:11:03'),
(4375, 'ESP32', 28.90, 70.30, '2026-12-05 21:11:33'),
(4376, 'ESP32', 28.90, 70.30, '2026-12-05 21:12:04'),
(4377, 'ESP32', 28.90, 70.30, '2026-12-05 21:12:34'),
(4378, 'ESP32', 29.00, 70.20, '2026-12-05 21:13:04'),
(4379, 'ESP32', 29.00, 70.10, '2026-12-05 21:13:34'),
(4380, 'ESP32', 29.00, 70.20, '2026-12-05 21:14:04'),
(4381, 'ESP32', 33.30, 84.66, '2026-09-05 16:00:00'),
(4382, 'ESP32', 27.00, 66.00, '2026-09-05 08:00:00'),
(4383, 'ESP32', 29.79, 73.89, '2026-09-06 16:00:00'),
(4384, 'ESP32', 28.12, 68.43, '2026-09-06 08:00:00'),
(4385, 'ESP32', 29.63, 74.46, '2026-09-07 16:00:00'),
(4386, 'ESP32', 29.05, 70.66, '2026-09-07 08:00:00'),
(4387, 'ESP32', 29.03, 74.33, '2026-09-08 16:00:00'),
(4388, 'ESP32', 29.64, 72.50, '2026-09-08 08:00:00'),
(4389, 'ESP32', 28.09, 73.50, '2026-09-09 16:00:00'),
(4390, 'ESP32', 29.79, 73.79, '2026-09-09 08:00:00'),
(4391, 'ESP32', 26.98, 72.05, '2026-09-10 16:00:00'),
(4392, 'ESP32', 29.48, 74.44, '2026-09-10 08:00:00'),
(4393, 'ESP32', 25.86, 70.09, '2026-09-11 16:00:00'),
(4394, 'ESP32', 28.76, 74.38, '2026-09-11 08:00:00'),
(4395, 'ESP32', 24.94, 67.79, '2026-09-12 16:00:00'),
(4396, 'ESP32', 27.75, 73.62, '2026-09-12 08:00:00'),
(4397, 'ESP32', 24.35, 65.33, '2026-09-13 16:00:00'),
(4398, 'ESP32', 26.61, 72.22, '2026-09-13 08:00:00'),
(4399, 'ESP32', 24.21, 62.94, '2026-09-14 16:00:00'),
(4400, 'ESP32', 25.54, 70.31, '2026-09-14 08:00:00'),
(4401, 'ESP32', 24.53, 60.80, '2026-09-15 16:00:00'),
(4402, 'ESP32', 24.71, 68.03, '2026-09-15 08:00:00'),
(4403, 'ESP32', 25.25, 59.09, '2026-09-16 16:00:00'),
(4404, 'ESP32', 24.26, 65.59, '2026-09-16 08:00:00'),
(4405, 'ESP32', 26.27, 57.97, '2026-09-17 16:00:00'),
(4406, 'ESP32', 24.26, 63.18, '2026-09-17 08:00:00'),
(4407, 'ESP32', 27.41, 57.51, '2026-09-18 16:00:00'),
(4408, 'ESP32', 24.72, 61.00, '2026-09-18 08:00:00'),
(4409, 'ESP32', 28.48, 57.76, '2026-09-19 16:00:00'),
(4410, 'ESP32', 25.55, 59.25, '2026-09-19 08:00:00'),
(4411, 'ESP32', 29.30, 58.70, '2026-09-20 16:00:00'),
(4412, 'ESP32', 26.63, 58.05, '2026-09-20 08:00:00'),
(4413, 'ESP32', 29.75, 60.25, '2026-09-21 16:00:00'),
(4414, 'ESP32', 27.77, 57.52, '2026-09-21 08:00:00'),
(4415, 'ESP32', 33.53, 62.28, '2026-09-22 16:00:00'),
(4416, 'ESP32', 28.78, 57.70, '2026-09-22 08:00:00'),
(4417, 'ESP32', 29.27, 64.62, '2026-09-23 16:00:00'),
(4418, 'ESP32', 29.49, 58.57, '2026-09-23 08:00:00'),
(4419, 'ESP32', 28.43, 79.08, '2026-09-24 16:00:00'),
(4420, 'ESP32', 29.79, 60.06, '2026-09-24 08:00:00'),
(4421, 'ESP32', 27.35, 69.44, '2026-09-25 16:00:00'),
(4422, 'ESP32', 29.63, 62.05, '2026-09-25 08:00:00'),
(4423, 'ESP32', 26.21, 71.52, '2026-09-26 16:00:00'),
(4424, 'ESP32', 29.04, 64.37, '2026-09-26 08:00:00'),
(4425, 'ESP32', 25.21, 73.14, '2026-09-27 16:00:00'),
(4426, 'ESP32', 28.10, 66.82, '2026-09-27 08:00:00'),
(4427, 'ESP32', 24.50, 74.16, '2026-09-28 16:00:00'),
(4428, 'ESP32', 26.99, 69.21, '2026-09-28 08:00:00'),
(4429, 'ESP32', 24.20, 74.50, '2026-09-29 16:00:00'),
(4430, 'ESP32', 25.87, 71.32, '2026-09-29 08:00:00'),
(4431, 'ESP32', 24.37, 74.13, '2026-09-30 16:00:00'),
(4432, 'ESP32', 24.94, 73.00, '2026-09-30 08:00:00'),
(4433, 'ESP32', 24.98, 73.08, '2026-10-01 16:00:00'),
(4434, 'ESP32', 24.36, 74.08, '2026-10-01 08:00:00'),
(4435, 'ESP32', 25.92, 71.44, '2026-10-02 16:00:00'),
(4436, 'ESP32', 24.21, 74.50, '2026-10-02 08:00:00'),
(4437, 'ESP32', 27.04, 69.35, '2026-10-03 16:00:00'),
(4438, 'ESP32', 24.52, 74.20, '2026-10-03 08:00:00'),
(4439, 'ESP32', 28.15, 66.97, '2026-10-04 16:00:00'),
(4440, 'ESP32', 25.25, 73.22, '2026-10-04 08:00:00'),
(4441, 'ESP32', 29.07, 64.52, '2026-10-05 16:00:00'),
(4442, 'ESP32', 26.26, 71.64, '2026-10-05 08:00:00'),
(4443, 'ESP32', 29.65, 62.19, '2026-10-06 16:00:00'),
(4444, 'ESP32', 27.40, 69.58, '2026-10-06 08:00:00'),
(4445, 'ESP32', 29.79, 60.17, '2026-10-07 16:00:00'),
(4446, 'ESP32', 28.47, 67.23, '2026-10-07 08:00:00'),
(4447, 'ESP32', 29.47, 58.65, '2026-10-08 16:00:00'),
(4448, 'ESP32', 29.30, 64.77, '2026-10-08 08:00:00'),
(4449, 'ESP32', 32.53, 57.73, '2026-10-09 16:00:00'),
(4450, 'ESP32', 29.75, 62.42, '2026-10-09 08:00:00'),
(4451, 'ESP32', 27.71, 57.51, '2026-10-10 16:00:00'),
(4452, 'ESP32', 29.74, 60.36, '2026-10-10 08:00:00'),
(4453, 'ESP32', 26.58, 58.00, '2026-10-11 16:00:00'),
(4454, 'ESP32', 29.27, 58.78, '2026-10-11 08:00:00'),
(4455, 'ESP32', 25.51, 59.15, '2026-10-12 16:00:00'),
(4456, 'ESP32', 28.43, 57.80, '2026-10-12 08:00:00'),
(4457, 'ESP32', 24.69, 72.88, '2026-10-13 16:00:00'),
(4458, 'ESP32', 27.36, 57.50, '2026-10-13 08:00:00'),
(4459, 'ESP32', 24.25, 63.03, '2026-10-14 16:00:00'),
(4460, 'ESP32', 26.22, 57.92, '2026-10-14 08:00:00'),
(4461, 'ESP32', 24.27, 65.44, '2026-10-15 16:00:00'),
(4462, 'ESP32', 25.21, 59.01, '2026-10-15 08:00:00'),
(4463, 'ESP32', 24.74, 67.89, '2026-10-16 16:00:00'),
(4464, 'ESP32', 24.50, 60.68, '2026-10-16 08:00:00'),
(4465, 'ESP32', 25.59, 70.18, '2026-10-17 16:00:00'),
(4466, 'ESP32', 24.20, 62.80, '2026-10-17 08:00:00'),
(4467, 'ESP32', 26.67, 72.12, '2026-10-18 16:00:00'),
(4468, 'ESP32', 24.37, 65.18, '2026-10-18 08:00:00'),
(4469, 'ESP32', 27.80, 73.55, '2026-10-19 16:00:00'),
(4470, 'ESP32', 24.97, 67.64, '2026-10-19 08:00:00'),
(4471, 'ESP32', 28.80, 74.35, '2026-10-20 16:00:00'),
(4472, 'ESP32', 25.91, 69.95, '2026-10-20 08:00:00'),
(4473, 'ESP32', 29.51, 74.46, '2026-10-21 16:00:00'),
(4474, 'ESP32', 27.03, 71.94, '2026-10-21 08:00:00'),
(4475, 'ESP32', 29.80, 73.85, '2026-10-22 16:00:00'),
(4476, 'ESP32', 28.14, 73.43, '2026-10-22 08:00:00'),
(4477, 'ESP32', 29.62, 72.59, '2026-10-23 16:00:00'),
(4478, 'ESP32', 29.07, 74.30, '2026-10-23 08:00:00'),
(4479, 'ESP32', 29.01, 70.79, '2026-10-24 16:00:00'),
(4480, 'ESP32', 29.65, 74.48, '2026-10-24 08:00:00'),
(4481, 'ESP32', 28.07, 68.58, '2026-10-25 16:00:00'),
(4482, 'ESP32', 29.79, 73.95, '2026-10-25 08:00:00'),
(4483, 'ESP32', 30.75, 66.15, '2026-10-26 16:00:00'),
(4484, 'ESP32', 29.47, 72.75, '2026-10-26 08:00:00'),
(4485, 'ESP32', 25.84, 63.72, '2026-10-27 16:00:00'),
(4486, 'ESP32', 28.74, 70.99, '2026-10-27 08:00:00'),
(4487, 'ESP32', 24.92, 61.47, '2026-10-28 16:00:00'),
(4488, 'ESP32', 27.72, 68.82, '2026-10-28 08:00:00'),
(4489, 'ESP32', 24.34, 59.60, '2026-10-29 16:00:00'),
(4490, 'ESP32', 26.58, 66.41, '2026-10-29 08:00:00'),
(4491, 'ESP32', 24.21, 58.27, '2026-10-30 16:00:00'),
(4492, 'ESP32', 25.52, 63.96, '2026-10-30 08:00:00'),
(4493, 'ESP32', 24.54, 57.58, '2026-10-31 16:00:00'),
(4494, 'ESP32', 24.69, 61.69, '2026-10-31 08:00:00'),
(4495, 'ESP32', 25.28, 69.60, '2026-11-01 16:00:00'),
(4496, 'ESP32', 24.25, 59.77, '2026-11-01 08:00:00'),
(4497, 'ESP32', 26.30, 58.31, '2026-11-02 16:00:00'),
(4498, 'ESP32', 24.27, 58.38, '2026-11-02 08:00:00'),
(4499, 'ESP32', 27.44, 59.67, '2026-11-03 16:00:00'),
(4500, 'ESP32', 24.73, 57.62, '2026-11-03 08:00:00'),
(4501, 'ESP32', 28.50, 61.56, '2026-11-04 16:00:00'),
(4502, 'ESP32', 25.58, 57.56, '2026-11-04 08:00:00'),
(4503, 'ESP32', 29.32, 63.82, '2026-11-05 16:00:00'),
(4504, 'ESP32', 26.66, 58.21, '2026-11-05 08:00:00'),
(4505, 'ESP32', 29.75, 66.26, '2026-11-06 16:00:00'),
(4506, 'ESP32', 27.79, 59.51, '2026-11-06 08:00:00'),
(4507, 'ESP32', 29.73, 68.68, '2026-11-07 16:00:00'),
(4508, 'ESP32', 28.80, 61.34, '2026-11-07 08:00:00'),
(4509, 'ESP32', 29.25, 70.87, '2026-11-08 16:00:00'),
(4510, 'ESP32', 29.50, 63.57, '2026-11-08 08:00:00'),
(4511, 'ESP32', 28.40, 72.66, '2026-11-09 16:00:00'),
(4512, 'ESP32', 29.80, 66.00, '2026-11-09 08:00:00'),
(4513, 'ESP32', 27.32, 73.89, '2026-11-10 16:00:00'),
(4514, 'ESP32', 29.62, 68.43, '2026-11-10 08:00:00'),
(4515, 'ESP32', 26.18, 74.47, '2026-11-11 16:00:00'),
(4516, 'ESP32', 29.02, 70.66, '2026-11-11 08:00:00'),
(4517, 'ESP32', 28.98, 74.33, '2026-11-12 16:00:00'),
(4518, 'ESP32', 28.08, 72.50, '2026-11-12 08:00:00'),
(4519, 'ESP32', 24.49, 73.50, '2026-11-13 16:00:00'),
(4520, 'ESP32', 26.96, 73.79, '2026-11-13 08:00:00'),
(4521, 'ESP32', 24.20, 72.04, '2026-11-14 16:00:00'),
(4522, 'ESP32', 25.84, 74.44, '2026-11-14 08:00:00'),
(4523, 'ESP32', 24.38, 70.08, '2026-11-15 16:00:00'),
(4524, 'ESP32', 24.92, 74.38, '2026-11-15 08:00:00'),
(4525, 'ESP32', 25.00, 67.78, '2026-11-16 16:00:00'),
(4526, 'ESP32', 24.35, 73.62, '2026-11-16 08:00:00'),
(4527, 'ESP32', 25.95, 65.33, '2026-11-17 16:00:00'),
(4528, 'ESP32', 24.21, 72.22, '2026-11-17 08:00:00'),
(4529, 'ESP32', 27.07, 62.94, '2026-11-18 16:00:00'),
(4530, 'ESP32', 24.54, 70.31, '2026-11-18 08:00:00'),
(4531, 'ESP32', 28.18, 60.80, '2026-11-19 16:00:00'),
(4532, 'ESP32', 25.27, 68.03, '2026-11-19 08:00:00'),
(4533, 'ESP32', 29.09, 71.09, '2026-11-20 16:00:00'),
(4534, 'ESP32', 26.29, 65.58, '2026-11-20 08:00:00'),
(4535, 'ESP32', 29.66, 57.96, '2026-11-21 16:00:00'),
(4536, 'ESP32', 27.43, 63.17, '2026-11-21 08:00:00'),
(4537, 'ESP32', 29.79, 57.51, '2026-11-22 16:00:00'),
(4538, 'ESP32', 28.50, 61.00, '2026-11-22 08:00:00'),
(4539, 'ESP32', 29.45, 57.76, '2026-11-23 16:00:00'),
(4540, 'ESP32', 29.32, 59.24, '2026-11-23 08:00:00'),
(4541, 'ESP32', 28.71, 58.70, '2026-11-24 16:00:00'),
(4542, 'ESP32', 29.75, 58.05, '2026-11-24 08:00:00'),
(4543, 'ESP32', 27.69, 60.25, '2026-11-25 16:00:00'),
(4544, 'ESP32', 29.73, 57.52, '2026-11-25 08:00:00'),
(4545, 'ESP32', 26.55, 62.28, '2026-11-26 16:00:00'),
(4546, 'ESP32', 29.26, 57.70, '2026-11-26 08:00:00'),
(4547, 'ESP32', 25.48, 64.62, '2026-11-27 16:00:00'),
(4548, 'ESP32', 28.41, 58.57, '2026-11-27 08:00:00'),
(4549, 'ESP32', 24.67, 67.08, '2026-11-28 16:00:00'),
(4550, 'ESP32', 27.33, 60.07, '2026-11-28 08:00:00'),
(4551, 'ESP32', 28.04, 69.44, '2026-11-29 16:00:00'),
(4552, 'ESP32', 26.19, 62.05, '2026-11-29 08:00:00'),
(4553, 'ESP32', 24.27, 71.52, '2026-11-30 16:00:00'),
(4554, 'ESP32', 25.19, 64.37, '2026-11-30 08:00:00'),
(4555, 'ESP32', 24.76, 73.14, '2026-12-01 16:00:00'),
(4556, 'ESP32', 24.49, 66.83, '2026-12-01 08:00:00'),
(4557, 'ESP32', 25.61, 74.16, '2026-12-02 16:00:00'),
(4558, 'ESP32', 24.20, 69.21, '2026-12-02 08:00:00'),
(4559, 'ESP32', 26.70, 74.50, '2026-12-03 16:00:00'),
(4560, 'ESP32', 24.38, 71.33, '2026-12-03 08:00:00'),
(4561, 'ESP32', 27.83, 74.13, '2026-12-04 16:00:00'),
(4562, 'ESP32', 24.99, 73.00, '2026-12-04 08:00:00'),
(4563, 'ESP32', 28.83, 73.08, '2026-12-05 16:00:00'),
(4564, 'ESP32', 25.94, 74.09, '2026-12-05 08:00:00'),
(4565, 'ESP32', 33.40, 84.31, '2026-12-08 16:07:20');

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
(909, 128, '2026-09-28', '2027-01-20', 'pregnant', 0),
(910, 106, '2026-08-13', '2026-12-05', 'farrowed', 0),
(911, 117, '2026-10-27', '2027-02-18', 'pregnant', 0),
(913, 106, '2026-12-04', '2027-03-28', 'pregnant', 0),
(914, 162, '2026-08-27', '2026-12-19', 'pregnant', 0),
(915, 163, '2026-10-20', '2027-02-11', 'pregnant', 0),
(916, 164, '2026-11-05', '2027-02-27', 'pregnant', 0),
(917, 131, '2026-08-21', '2026-12-13', 'failed', 0),
(918, 107, '2026-12-13', '2027-04-06', 'pregnant', 0);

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
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`throttle_key`),
  ADD KEY `login_attempts_last_failed_at` (`last_failed_at`);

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
-- Indexes for table `pens`
--
ALTER TABLE `pens`
  ADD PRIMARY KEY (`pen_id`),
  ADD UNIQUE KEY `uq_pens_pen_name` (`pen_name`),
  ADD KEY `idx_pens_active_name` (`is_active`,`pen_name`);

--
-- Indexes for table `pen_transfers`
--
ALTER TABLE `pen_transfers`
  ADD PRIMARY KEY (`transfer_id`),
  ADD KEY `idx_pen_transfers_pig_time` (`pig_id`,`moved_at`),
  ADD KEY `idx_pen_transfers_from_time` (`from_pen_id`,`moved_at`),
  ADD KEY `idx_pen_transfers_to_time` (`to_pen_id`,`moved_at`),
  ADD KEY `fk_pen_transfers_user` (`moved_by`);

--
-- Indexes for table `pigs`
--
ALTER TABLE `pigs`
  ADD PRIMARY KEY (`pig_id`),
  ADD UNIQUE KEY `uq_pigs_tag_number` (`tag_number`),
  ADD UNIQUE KEY `uq_pigs_tag_sequence` (`tag_sequence`),
  ADD KEY `idx_pigs_pen_status` (`pen_id`,`status`);

--
-- Indexes for table `pig_tag_counter`
--
ALTER TABLE `pig_tag_counter`
  ADD PRIMARY KEY (`counter_id`);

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
  MODIFY `log_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=308;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=175;

--
-- AUTO_INCREMENT for table `pens`
--
ALTER TABLE `pens`
  MODIFY `pen_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `pen_transfers`
--
ALTER TABLE `pen_transfers`
  MODIFY `transfer_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `pigs`
--
ALTER TABLE `pigs`
  MODIFY `pig_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=167;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sale_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1046;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `sale_item_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `sensor_logs`
--
ALTER TABLE `sensor_logs`
  MODIFY `log_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4566;

--
-- AUTO_INCREMENT for table `sow_records`
--
ALTER TABLE `sow_records`
  MODIFY `sow_record_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=919;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pen_transfers`
--
ALTER TABLE `pen_transfers`
  ADD CONSTRAINT `fk_pen_transfers_from` FOREIGN KEY (`from_pen_id`) REFERENCES `pens` (`pen_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pen_transfers_pig` FOREIGN KEY (`pig_id`) REFERENCES `pigs` (`pig_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pen_transfers_to` FOREIGN KEY (`to_pen_id`) REFERENCES `pens` (`pen_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pen_transfers_user` FOREIGN KEY (`moved_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `pigs`
--
ALTER TABLE `pigs`
  ADD CONSTRAINT `fk_pigs_pen` FOREIGN KEY (`pen_id`) REFERENCES `pens` (`pen_id`) ON DELETE SET NULL ON UPDATE CASCADE;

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
