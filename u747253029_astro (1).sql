-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 26, 2025 at 01:43 PM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u747253029_astro`
--

-- --------------------------------------------------------

--
-- Table structure for table `astro_loyalty`
--

CREATE TABLE `astro_loyalty` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `visits_count` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `business_card_content`
--

CREATE TABLE `business_card_content` (
  `id` int(11) NOT NULL,
  `business_name` varchar(255) NOT NULL DEFAULT 'Astro Playroom',
  `tagline` varchar(255) DEFAULT 'Your Gaming Paradise',
  `description` text DEFAULT NULL,
  `phone` varchar(20) NOT NULL DEFAULT '96279778663394',
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `location_coordinates` varchar(100) DEFAULT NULL,
  `location_link` varchar(500) DEFAULT NULL,
  `facebook` varchar(500) DEFAULT NULL,
  `instagram` varchar(500) DEFAULT NULL,
  `website` varchar(500) DEFAULT NULL,
  `logo_image` varchar(255) DEFAULT 'astro_logo.png',
  `cover_image` varchar(255) DEFAULT NULL,
  `primary_color` varchar(7) DEFAULT '#00FFFF',
  `secondary_color` varchar(7) DEFAULT '#FFD700',
  `background_color` varchar(7) DEFAULT '#0a0e27',
  `last_updated` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `business_card_content`
--

INSERT INTO `business_card_content` (`id`, `business_name`, `tagline`, `description`, `phone`, `email`, `address`, `location_coordinates`, `location_link`, `facebook`, `instagram`, `website`, `logo_image`, `cover_image`, `primary_color`, `secondary_color`, `background_color`, `last_updated`, `updated_by`) VALUES
(1, 'Astro Playroom', 'وجهتك الأولى للترفيه | Your Gaming Paradise', 'المكان اللي بتعيش فيه اللعبة! استمتع بأحدث أجهزة PS5، شاشات خرافية،تجربة لعب استثنائية بمواصفات عالمية. راحة، متعة، وأحدث الألعاب بين يديك.', '962778663394', '', 'موقعنا Get Directions', '', 'https://maps.app.goo.gl/xcbCBaipE5dAWnNn6', 'https://www.facebook.com/Astros.playroom', 'https://www.instagram.com/astro.playroom', '', 'astro_logo.png', '', '#00FFFF', '#FFD700', '#0a0e27', '2025-11-25 20:24:12', 1);

-- --------------------------------------------------------

--
-- Table structure for table `coupon_redemption_log`
--

CREATE TABLE `coupon_redemption_log` (
  `id` int(11) NOT NULL,
  `coupon_code` varchar(50) NOT NULL,
  `action` varchar(50) NOT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `action_timestamp` datetime DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `coupon_redemption_log`
--

INSERT INTO `coupon_redemption_log` (`id`, `coupon_code`, `action`, `staff_id`, `customer_id`, `ip_address`, `user_agent`, `action_timestamp`, `notes`) VALUES
(1, 'A1-873-501', 'created', 1, NULL, NULL, NULL, '2025-11-25 10:42:09', 'Created by admin'),
(2, 'A1-873-501', 'redeemed', 1, NULL, NULL, NULL, '2025-11-25 10:43:03', 'Redeemed successfully'),
(3, 'A1-873-501', 'attempted', 1, NULL, NULL, NULL, '2025-11-25 11:53:30', 'Already used'),
(4, 'A1-873-501', 'attempted', 1, NULL, NULL, NULL, '2025-11-25 11:57:55', 'Already used'),
(5, '* !#\'(\'#', 'attempted', 2, NULL, NULL, NULL, '2025-11-25 12:03:33', 'Code not found'),
(6, 'A1-873-501', 'attempted', 2, NULL, NULL, NULL, '2025-11-25 12:03:46', 'Already used'),
(7, 'A1-873-501', 'attempted', 2, NULL, NULL, NULL, '2025-11-25 12:03:54', 'Already used'),
(8, 'A1-873-502', 'attempted', 2, NULL, NULL, NULL, '2025-11-25 12:04:19', 'Code not found'),
(9, 'A1-873-502', 'created', 1, NULL, NULL, NULL, '2025-11-25 12:04:51', 'Created by admin'),
(10, 'A1-873-502', 'redeemed', 2, NULL, NULL, NULL, '2025-11-25 12:05:01', 'Redeemed successfully'),
(11, '11728788', 'attempted', 2, NULL, NULL, NULL, '2025-11-25 12:05:16', 'Code not found'),
(12, 'A1-873-502', 'attempted', 2, NULL, NULL, NULL, '2025-11-25 12:05:24', 'Already used'),
(13, 'A1-873-502', 'created', 1, NULL, NULL, NULL, '2025-11-25 12:13:11', 'Created by admin'),
(14, 'A1-873-502', 'redeemed', 1, 6, NULL, NULL, '2025-11-25 12:13:53', 'Redeemed successfully'),
(15, 'A1-873-502', 'attempted', 2, NULL, NULL, NULL, '2025-11-25 14:35:27', 'Already used'),
(16, 'A1-873-500', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(17, 'A1-873-501', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(18, 'A1-873-502', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(19, 'A1-873-503', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(20, 'A1-873-504', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(21, 'A1-873-505', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(22, 'A1-873-506', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(23, 'A1-873-507', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(24, 'A1-873-508', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(25, 'A1-873-509', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(26, 'A1-873-510', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(27, 'A1-873-511', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(28, 'A1-873-512', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(29, 'A1-873-513', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(30, 'A1-873-514', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(31, 'A1-873-515', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(32, 'A1-873-516', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(33, 'A1-873-517', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(34, 'A1-873-518', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(35, 'A1-873-519', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(36, 'A1-873-520', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(37, 'A1-873-521', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(38, 'A1-873-522', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(39, 'A1-873-523', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(40, 'A1-873-524', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(41, 'A1-873-525', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(42, 'A1-873-526', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(43, 'A1-873-527', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(44, 'A1-873-528', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(45, 'A1-873-529', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(46, 'A1-873-530', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(47, 'A1-873-531', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(48, 'A1-873-532', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(49, 'A1-873-533', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(50, 'A1-873-534', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(51, 'A1-873-535', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(52, 'A1-873-536', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(53, 'A1-873-537', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(54, 'A1-873-538', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(55, 'A1-873-539', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(56, 'A1-873-540', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(57, 'A1-873-541', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(58, 'A1-873-542', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(59, 'A1-873-543', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(60, 'A1-873-544', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(61, 'A1-873-545', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(62, 'A1-873-546', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(63, 'A1-873-547', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(64, 'A1-873-548', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(65, 'A1-873-549', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:06', 'Batch import'),
(66, 'A2-873-550', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(67, 'A2-873-551', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(68, 'A2-873-552', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(69, 'A2-873-553', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(70, 'A2-873-554', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(71, 'A2-873-555', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(72, 'A2-873-556', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(73, 'A2-873-557', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(74, 'A2-873-558', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(75, 'A2-873-559', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(76, 'A2-873-560', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(77, 'A2-873-561', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(78, 'A2-873-562', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(79, 'A2-873-563', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(80, 'A2-873-564', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(81, 'A2-873-565', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(82, 'A2-873-566', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(83, 'A2-873-567', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(84, 'A2-873-568', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(85, 'A2-873-569', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(86, 'A2-873-570', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(87, 'A2-873-571', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(88, 'A2-873-572', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(89, 'A2-873-573', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(90, 'A2-873-574', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(91, 'A2-873-575', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(92, 'A2-873-576', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(93, 'A2-873-577', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(94, 'A2-873-578', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(95, 'A2-873-579', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(96, 'A2-873-580', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(97, 'A2-873-581', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(98, 'A2-873-582', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(99, 'A2-873-583', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(100, 'A2-873-584', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(101, 'A2-873-585', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(102, 'A2-873-586', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(103, 'A2-873-587', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(104, 'A2-873-588', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(105, 'A2-873-589', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(106, 'A2-873-590', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(107, 'A2-873-591', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(108, 'A2-873-592', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(109, 'A2-873-593', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(110, 'A2-873-594', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(111, 'A2-873-595', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(112, 'A2-873-596', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(113, 'A2-873-597', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(114, 'A2-873-598', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(115, 'A2-873-599', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:49:52', 'Batch import'),
(116, 'A3-873-600', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(117, 'A3-873-601', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(118, 'A3-873-602', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(119, 'A3-873-603', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(120, 'A3-873-604', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(121, 'A3-873-605', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(122, 'A3-873-606', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(123, 'A3-873-607', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(124, 'A3-873-608', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(125, 'A3-873-609', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(126, 'A3-873-610', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(127, 'A3-873-611', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(128, 'A3-873-612', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(129, 'A3-873-613', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(130, 'A3-873-614', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(131, 'A3-873-615', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(132, 'A3-873-616', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(133, 'A3-873-617', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(134, 'A3-873-618', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(135, 'A3-873-619', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(136, 'A3-873-620', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(137, 'A3-873-621', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(138, 'A3-873-622', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(139, 'A3-873-623', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(140, 'A3-873-624', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(141, 'A3-873-625', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(142, 'A3-873-626', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(143, 'A3-873-627', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(144, 'A3-873-628', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(145, 'A3-873-629', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(146, 'A3-873-630', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(147, 'A3-873-631', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(148, 'A3-873-632', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(149, 'A3-873-633', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(150, 'A3-873-634', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(151, 'A3-873-635', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(152, 'A3-873-636', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(153, 'A3-873-637', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(154, 'A3-873-638', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(155, 'A3-873-639', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(156, 'A3-873-640', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(157, 'A3-873-641', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(158, 'A3-873-642', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(159, 'A3-873-643', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(160, 'A3-873-644', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(161, 'A3-873-645', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(162, 'A3-873-646', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(163, 'A3-873-647', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(164, 'A3-873-648', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(165, 'A3-873-649', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:06', 'Batch import'),
(166, 'A4-873-650', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(167, 'A4-873-651', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(168, 'A4-873-652', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(169, 'A4-873-653', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(170, 'A4-873-654', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(171, 'A4-873-655', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(172, 'A4-873-656', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(173, 'A4-873-657', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(174, 'A4-873-658', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(175, 'A4-873-659', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(176, 'A4-873-660', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(177, 'A4-873-661', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(178, 'A4-873-662', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(179, 'A4-873-663', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(180, 'A4-873-664', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(181, 'A4-873-665', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(182, 'A4-873-666', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(183, 'A4-873-667', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(184, 'A4-873-668', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(185, 'A4-873-669', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(186, 'A4-873-670', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(187, 'A4-873-671', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(188, 'A4-873-672', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(189, 'A4-873-673', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(190, 'A4-873-674', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(191, 'A4-873-675', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(192, 'A4-873-676', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(193, 'A4-873-677', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(194, 'A4-873-678', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(195, 'A4-873-679', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(196, 'A4-873-680', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(197, 'A4-873-681', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(198, 'A4-873-682', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(199, 'A4-873-683', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(200, 'A4-873-684', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(201, 'A4-873-685', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(202, 'A4-873-686', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(203, 'A4-873-687', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(204, 'A4-873-688', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(205, 'A4-873-689', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(206, 'A4-873-690', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(207, 'A4-873-691', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(208, 'A4-873-692', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(209, 'A4-873-693', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(210, 'A4-873-694', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(211, 'A4-873-695', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(212, 'A4-873-696', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(213, 'A4-873-697', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(214, 'A4-873-698', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(215, 'A4-873-699', 'created', 1, NULL, NULL, NULL, '2025-11-25 14:50:21', 'Batch import'),
(216, 'A4-873-699', 'deactivated', 1, NULL, NULL, NULL, '2025-11-25 15:14:39', 'Status changed by admin'),
(217, 'A4-873-699', 'activated', 1, NULL, NULL, NULL, '2025-11-25 15:14:46', 'Status changed by admin'),
(218, 'A1-873-500', 'redeemed', 2, 3, NULL, NULL, '2025-11-25 17:20:17', 'Redeemed by staff'),
(219, 'A1-873-501', 'redeemed', 2, 3, NULL, NULL, '2025-11-25 17:40:42', 'Redeemed by staff');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `total_visits` int(11) DEFAULT 0,
  `current_card_visits` int(11) DEFAULT 0,
  `total_rewards_redeemed` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `phone_number`, `email`, `total_visits`, `current_card_visits`, `total_rewards_redeemed`, `created_at`, `updated_at`) VALUES
(2, 'يزن', '0796504473', '', 1, 1, 0, '2025-11-24 22:06:15', '2025-11-24 22:08:18'),
(3, 'Raafat Hijawi', '0798930711', 'raafat.hijjawi@gmail.com', 3, 3, 0, '2025-11-24 22:26:08', '2025-11-25 17:41:39'),
(4, 'محمد رياض حجاوي', '0798797794', '', 2, 2, 0, '2025-11-24 22:30:27', '2025-11-25 17:17:26'),
(5, 'Ghiath Eriksousi', '+19803358473', '', 6, 1, 1, '2025-11-24 23:26:11', '2025-11-24 23:30:41'),
(6, 'Mohammad Hijjawi', '962798797794', '', 5, 0, 1, '2025-11-25 11:22:17', '2025-11-25 13:32:51'),
(7, 'Mohammedalfayoumi', '0796062023', '', 2, 2, 0, '2025-11-25 17:30:54', '2025-11-25 17:38:31'),
(8, 'Mohmmad Muwafaq Atieh Jalanbo', '0798131922', '', 0, 0, 0, '2025-11-25 19:55:06', '2025-11-25 19:55:06'),
(9, 'Qusy toubeh', '0779280222', 'qusytoubeh12@gmail.com', 1, 1, 0, '2025-11-25 19:59:43', '2025-11-25 20:03:03');

-- --------------------------------------------------------

--
-- Table structure for table `landing_page_content`
--

CREATE TABLE `landing_page_content` (
  `id` int(11) NOT NULL,
  `main_title` varchar(255) NOT NULL DEFAULT 'Welcome to Astro Playroom',
  `body_text` text DEFAULT NULL,
  `cta_button_text` varchar(100) DEFAULT 'Join Now',
  `cta_button_link` varchar(500) DEFAULT '/customer_login.php',
  `hero_image_1` varchar(255) DEFAULT NULL,
  `hero_image_2` varchar(255) DEFAULT NULL,
  `hero_image_3` varchar(255) DEFAULT NULL,
  `theme_color` varchar(7) DEFAULT '#00FFFF',
  `is_active` tinyint(1) DEFAULT 1,
  `last_updated` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `landing_page_content`
--

INSERT INTO `landing_page_content` (`id`, `main_title`, `body_text`, `cta_button_text`, `cta_button_link`, `hero_image_1`, `hero_image_2`, `hero_image_3`, `theme_color`, `is_active`, `last_updated`, `updated_by`) VALUES
(1, 'Welcome to Astro Playroom', 'Join our exclusive loyalty program and earn amazing rewards! Every visit brings you closer to fantastic prizes. Sign up today and start your journey to the stars!', 'Get Started', 'customer_register.php', NULL, NULL, NULL, '#00FFFF', 1, '2025-11-25 10:37:54', NULL),
(2, 'Welcome to Astro Playroom', 'Join our exclusive loyalty program and earn amazing rewards! Every visit brings you closer to fantastic prizes. Sign up today and start your journey to the stars!', 'Get Started', 'customer_register.php', NULL, NULL, NULL, '#00FFFF', 1, '2025-11-25 10:52:51', NULL),
(3, 'Welcome to Astro Playroom', 'Join our exclusive loyalty program and earn amazing rewards! Every visit brings you closer to fantastic\r\n  prizes. Sign up today and start your journey to the stars!', 'Get Started', 'customer_register.php', NULL, NULL, NULL, '#00FFFF', 1, '2025-11-25 10:55:45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `marketing_sources`
--

CREATE TABLE `marketing_sources` (
  `id` int(11) NOT NULL,
  `source_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `color_code` varchar(7) DEFAULT '#00FFFF',
  `created_at` datetime DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `marketing_sources`
--

INSERT INTO `marketing_sources` (`id`, `source_name`, `description`, `is_active`, `color_code`, `created_at`, `created_by`) VALUES
(1, 'Instagram Ad', 'Instagram advertising campaigns', 1, '#E4405F', '2025-11-25 10:37:54', NULL),
(2, 'Facebook Ad', 'Facebook advertising campaigns', 1, '#1877F2', '2025-11-25 10:37:54', NULL),
(3, 'Local Flyer', 'Physical flyers distributed locally', 1, '#FFD700', '2025-11-25 10:37:54', NULL),
(4, 'Partner Promotion', 'Promotional campaigns with partners', 1, '#00FF88', '2025-11-25 10:37:54', NULL),
(5, 'Website Banner', 'Website promotional banners', 1, '#00FFFF', '2025-11-25 10:37:54', NULL),
(6, 'Email Campaign', 'Email marketing campaigns', 1, '#FF6B6B', '2025-11-25 10:37:54', NULL),
(7, 'SMS Campaign', 'SMS marketing messages', 1, '#4ECDC4', '2025-11-25 10:37:54', NULL),
(8, 'In-Store Promotion', 'Promotions at physical location', 1, '#95E1D3', '2025-11-25 10:37:54', NULL),
(9, 'Influencer Campaign', 'Influencer marketing collaborations', 1, '#F38181', '2025-11-25 10:37:54', NULL),
(10, 'Other', 'Other marketing sources', 1, '#AAAAAA', '2025-11-25 10:37:54', NULL),
(33, 'Custom', 'Custom marketing source', 1, '#9B59B6', '2025-11-25 10:56:48', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `otp_codes`
--

CREATE TABLE `otp_codes` (
  `id` int(11) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `otp_code` varchar(6) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `expires_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `platform_coupons`
--

CREATE TABLE `platform_coupons` (
  `coupon_code` varchar(50) NOT NULL,
  `is_used` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `source_location` varchar(255) NOT NULL,
  `date_issued` datetime DEFAULT current_timestamp(),
  `date_used` datetime DEFAULT NULL,
  `staff_id_used` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `platform_coupons`
--

INSERT INTO `platform_coupons` (`coupon_code`, `is_used`, `is_active`, `source_location`, `date_issued`, `date_used`, `staff_id_used`, `customer_id`, `notes`, `created_by`) VALUES
('A1-873-500', 1, 1, 'the custel', '2025-11-25 14:49:06', '2025-11-25 17:20:17', 2, 3, '', 1),
('A1-873-501', 1, 1, 'the custel', '2025-11-25 14:49:06', '2025-11-25 17:40:42', 2, 3, '', 1),
('A1-873-502', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-503', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-504', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-505', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-506', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-507', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-508', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-509', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-510', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-511', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-512', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-513', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-514', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-515', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-516', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-517', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-518', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-519', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-520', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-521', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-522', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-523', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-524', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-525', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-526', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-527', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-528', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-529', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-530', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-531', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-532', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-533', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-534', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-535', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-536', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-537', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-538', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-539', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-540', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-541', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-542', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-543', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-544', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-545', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-546', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-547', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-548', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A1-873-549', 0, 1, 'the custel', '2025-11-25 14:49:06', NULL, NULL, NULL, '', 1),
('A2-873-550', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-551', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-552', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-553', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-554', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-555', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-556', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-557', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-558', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-559', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-560', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-561', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-562', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-563', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-564', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-565', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-566', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-567', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-568', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-569', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-570', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-571', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-572', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-573', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-574', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-575', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-576', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-577', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-578', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-579', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-580', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-581', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-582', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-583', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-584', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-585', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-586', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-587', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-588', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-589', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-590', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-591', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-592', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-593', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-594', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-595', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-596', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-597', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-598', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A2-873-599', 0, 1, 'the custel', '2025-11-25 14:49:52', NULL, NULL, NULL, '', 1),
('A3-873-600', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-601', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-602', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-603', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-604', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-605', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-606', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-607', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-608', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-609', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-610', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-611', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-612', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-613', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-614', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-615', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-616', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-617', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-618', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-619', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-620', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-621', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-622', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-623', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-624', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-625', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-626', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-627', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-628', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-629', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-630', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-631', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-632', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-633', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-634', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-635', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-636', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-637', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-638', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-639', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-640', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-641', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-642', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-643', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-644', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-645', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-646', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-647', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-648', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A3-873-649', 0, 1, 'the custel', '2025-11-25 14:50:06', NULL, NULL, NULL, '', 1),
('A4-873-650', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-651', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-652', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-653', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-654', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-655', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-656', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-657', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-658', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-659', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-660', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-661', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-662', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-663', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-664', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-665', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-666', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-667', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-668', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-669', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-670', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-671', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-672', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-673', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-674', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-675', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-676', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-677', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-678', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-679', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-680', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-681', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-682', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-683', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-684', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-685', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-686', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-687', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-688', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-689', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-690', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-691', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-692', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-693', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-694', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-695', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-696', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-697', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-698', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1),
('A4-873-699', 0, 1, 'the custel', '2025-11-25 14:50:21', NULL, NULL, NULL, '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `rewards`
--

CREATE TABLE `rewards` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `redeemed_by` int(11) NOT NULL,
  `redemption_date` timestamp NULL DEFAULT current_timestamp(),
  `reward_type` varchar(100) DEFAULT 'ساعة لعب مجانية + مشروب',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rewards`
--

INSERT INTO `rewards` (`id`, `customer_id`, `redeemed_by`, `redemption_date`, `reward_type`, `notes`) VALUES
(3, 5, 1, '2025-11-24 23:30:34', 'ساعة لعب مجانية + مشروب', NULL),
(4, 6, 2, '2025-11-25 13:32:51', 'ساعة لعب مجانية + مشروب', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','employee') DEFAULT 'employee',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `full_name`, `role`, `created_at`, `last_login`) VALUES
(1, 'admin', '$2a$12$vfdXZvuVvsHjI/swzrDDSOG4V5skYr9s.jM19KF2jp9apmDFDZKlC', 'System Administrator', 'admin', '2025-11-24 20:41:11', '2025-11-26 13:30:21'),
(2, 'yazan', '$2y$10$BrNcazmPpC6VnlOvNFDRIeH9q0gaPNu3FT5Hw6abezuflGhmatq8C', 'Yazan Alhussen', 'employee', '2025-11-24 20:49:41', '2025-11-25 20:20:59');

-- --------------------------------------------------------

--
-- Table structure for table `visits`
--

CREATE TABLE `visits` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `registered_by` int(11) NOT NULL,
  `visit_date` timestamp NULL DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visits`
--

INSERT INTO `visits` (`id`, `customer_id`, `registered_by`, `visit_date`, `notes`) VALUES
(11, 2, 1, '2025-11-24 22:08:18', NULL),
(12, 3, 2, '2025-11-24 22:27:14', NULL),
(13, 5, 1, '2025-11-24 23:27:17', NULL),
(14, 5, 1, '2025-11-24 23:30:11', NULL),
(15, 5, 1, '2025-11-24 23:30:18', NULL),
(16, 5, 1, '2025-11-24 23:30:23', NULL),
(17, 5, 1, '2025-11-24 23:30:26', NULL),
(18, 5, 1, '2025-11-24 23:30:41', NULL),
(19, 4, 1, '2025-11-25 07:57:26', NULL),
(20, 6, 2, '2025-11-25 13:31:57', NULL),
(21, 6, 2, '2025-11-25 13:32:14', NULL),
(22, 6, 2, '2025-11-25 13:32:24', NULL),
(23, 6, 2, '2025-11-25 13:32:28', NULL),
(24, 6, 2, '2025-11-25 13:32:31', NULL),
(25, 3, 2, '2025-11-25 17:15:03', NULL),
(26, 4, 2, '2025-11-25 17:17:26', NULL),
(27, 7, 2, '2025-11-25 17:32:06', NULL),
(28, 7, 2, '2025-11-25 17:38:31', NULL),
(29, 3, 2, '2025-11-25 17:41:39', NULL),
(30, 9, 2, '2025-11-25 20:03:03', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `astro_loyalty`
--
ALTER TABLE `astro_loyalty`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone_number` (`phone_number`);

--
-- Indexes for table `business_card_content`
--
ALTER TABLE `business_card_content`
  ADD PRIMARY KEY (`id`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `coupon_redemption_log`
--
ALTER TABLE `coupon_redemption_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_coupon_code` (`coupon_code`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_timestamp` (`action_timestamp`),
  ADD KEY `staff_id` (`staff_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone_number` (`phone_number`);

--
-- Indexes for table `landing_page_content`
--
ALTER TABLE `landing_page_content`
  ADD PRIMARY KEY (`id`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `marketing_sources`
--
ALTER TABLE `marketing_sources`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `source_name` (`source_name`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_phone` (`phone_number`),
  ADD KEY `idx_expires` (`expires_at`);

--
-- Indexes for table `platform_coupons`
--
ALTER TABLE `platform_coupons`
  ADD PRIMARY KEY (`coupon_code`),
  ADD KEY `idx_is_used` (`is_used`),
  ADD KEY `idx_source_location` (`source_location`),
  ADD KEY `idx_date_issued` (`date_issued`),
  ADD KEY `staff_id_used` (`staff_id_used`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Indexes for table `rewards`
--
ALTER TABLE `rewards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `redeemed_by` (`redeemed_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `visits`
--
ALTER TABLE `visits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `registered_by` (`registered_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `astro_loyalty`
--
ALTER TABLE `astro_loyalty`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `business_card_content`
--
ALTER TABLE `business_card_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `coupon_redemption_log`
--
ALTER TABLE `coupon_redemption_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=220;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `landing_page_content`
--
ALTER TABLE `landing_page_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `marketing_sources`
--
ALTER TABLE `marketing_sources`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `otp_codes`
--
ALTER TABLE `otp_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `rewards`
--
ALTER TABLE `rewards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `visits`
--
ALTER TABLE `visits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `business_card_content`
--
ALTER TABLE `business_card_content`
  ADD CONSTRAINT `business_card_content_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `coupon_redemption_log`
--
ALTER TABLE `coupon_redemption_log`
  ADD CONSTRAINT `coupon_redemption_log_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `coupon_redemption_log_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `landing_page_content`
--
ALTER TABLE `landing_page_content`
  ADD CONSTRAINT `landing_page_content_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `marketing_sources`
--
ALTER TABLE `marketing_sources`
  ADD CONSTRAINT `marketing_sources_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `platform_coupons`
--
ALTER TABLE `platform_coupons`
  ADD CONSTRAINT `platform_coupons_ibfk_1` FOREIGN KEY (`staff_id_used`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `platform_coupons_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `platform_coupons_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `rewards`
--
ALTER TABLE `rewards`
  ADD CONSTRAINT `rewards_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rewards_ibfk_2` FOREIGN KEY (`redeemed_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `visits`
--
ALTER TABLE `visits`
  ADD CONSTRAINT `visits_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `visits_ibfk_2` FOREIGN KEY (`registered_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
