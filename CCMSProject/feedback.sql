-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 13, 2025 at 04:47 AM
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
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `UserName` varchar(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Feedback_Msg` text DEFAULT NULL,
  `Subbmited_At` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`UserName`, `Email`, `Feedback_Msg`, `Subbmited_At`) VALUES
('', '', '', '2025-02-28 05:43:21'),
('', '', '', '0000-00-00 00:00:00'),
('', '', '', '0000-00-00 00:00:00'),
('', '', '', '0000-00-00 00:00:00'),
('', '', '', '0000-00-00 00:00:00'),
('', '', '', '0000-00-00 00:00:00'),
('', '', '', '0000-00-00 00:00:00'),
('', '', '', '0000-00-00 00:00:00'),
('', '', '', '0000-00-00 00:00:00'),
('', '', '', '0000-00-00 00:00:00'),
('', '', '', '0000-00-00 00:00:00'),
('john khan', 'john@gamil.com', 'The computers were in excellent condition and the keyboards felt comfortable for typing. The internet speed was impressive; I could stream a high-definition video without any buffering.', '2025-02-22 07:57:33'),
('Aryan Khan', 'Aryan@gamil.com', 'The pricing was fair and there were no unexpected charges. A loyalty program could be a great addition for regular visitors.I appreciate the effort to maintain a friendly and efficient service. Keep up the great work!', '2025-02-28 05:57:33');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
