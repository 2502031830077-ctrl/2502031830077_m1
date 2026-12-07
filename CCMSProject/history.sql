-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 27, 2025 at 05:00 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cybercafe`
--

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE `history` (
  `user_id` int(11) NOT NULL,
  `session_start` datetime DEFAULT NULL,
  `session_end` datetime DEFAULT NULL,
  `duration` time DEFAULT NULL,
  `services_used` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `history`
--

INSERT INTO `history` (`user_id`, `session_start`, `session_end`, `duration`, `services_used`) VALUES
(1, '2025-03-24 20:16:25', '2025-03-24 20:10:20', '02:08:09', 'internet,printing,google'),
(2, '2025-03-26 05:16:25', '2025-03-26 06:16:25', '02:08:07', 'internet,printing'),
(3, '2025-03-26 20:39:40', '2025-03-26 22:39:40', '14:39:40', 'View Product, Add to Cart'),
(4, '2025-03-26 05:16:25', '2025-03-26 20:39:40', '18:39:40', 'Search, View Product, Purchase'),
(5, '2025-03-26 20:43:11', '2025-03-26 20:43:11', '20:43:48', 'Search, View Product'),
(6, '2025-03-26 20:43:11', '2025-03-26 20:43:11', '02:08:07', 'View Product, Add to Cart, Purchase'),
(7, '2025-03-29 20:43:11', '2025-03-29 20:43:11', '00:20:25', 'View Product, Add to Cart, Purchase'),
(8, '2025-03-30 20:43:11', '2025-03-30 20:43:11', '20:43:11', 'View Product, Checkout, Add to Cart, Purchase'),
(9, '2025-03-31 20:43:11', '2025-03-31 20:43:11', '20:43:11', 'View Product, Checkout, Add to Cart, Purchase'),
(10, '2025-03-26 20:43:11', '2025-03-26 20:43:11', '20:43:48', 'View Product, Checkout, Add to Cart, Purchase'),
(11, '2025-03-26 20:43:11', '2025-03-26 20:43:11', '20:43:48', 'Checkout, Add to Cart, Purchase'),
(12, '2025-03-27 20:43:11', '2025-03-09 20:43:11', '20:43:48', NULL),
(13, '2025-03-29 20:43:11', '2025-03-29 20:43:11', '20:43:48', NULL),
(14, '2025-03-27 20:43:11', '2025-03-26 20:43:11', '20:43:48', NULL),
(15, '2025-03-26 02:43:11', '2025-03-28 20:43:11', '20:43:48', NULL),
(16, NULL, NULL, '20:43:48', NULL),
(17, '2025-03-28 20:43:11', '2025-03-28 20:43:11', '20:43:48', NULL),
(18, '2025-03-26 20:43:11', '2025-03-26 20:43:11', '20:43:48', NULL),
(19, '2025-03-26 20:43:11', '2025-03-26 20:43:11', '20:43:48', NULL),
(20, '2025-03-26 20:43:11', '2025-03-26 20:43:11', '20:43:48', NULL),
(21, '2025-03-26 20:43:11', '2025-03-26 20:43:11', '20:43:48', NULL),
(22, '2025-03-26 20:43:11', '2025-03-26 20:43:11', '20:43:48', NULL),
(23, NULL, NULL, '20:43:48', NULL),
(24, '2025-03-26 20:43:11', '2025-03-26 20:43:11', '20:43:48', NULL),
(25, NULL, NULL, '20:43:48', NULL),
(26, '2025-03-26 20:43:11', '2025-03-26 20:43:11', '20:43:48', NULL),
(27, NULL, NULL, '20:43:48', NULL),
(28, '2025-03-26 20:43:11', '2025-03-26 20:43:11', '20:43:48', NULL),
(29, '2025-03-26 20:43:11', '2025-03-26 20:43:11', '20:43:48', NULL),
(30, '2025-03-28 20:43:11', '2025-03-28 20:43:11', '20:43:48', NULL);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
