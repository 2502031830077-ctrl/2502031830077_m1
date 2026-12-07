-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 23, 2025 at 12:24 PM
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
-- Database: `cybercafe`
--

-- --------------------------------------------------------

--
-- Table structure for table `sitting`
--

CREATE TABLE `sitting` (
  `id` int(11) NOT NULL,
  `status` enum('available','occupied') NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sitting`
--

INSERT INTO `sitting` (`id`, `status`, `date`) VALUES
(1, 'available', '2025-03-27'),
(2, 'available', '2025-03-27'),
(3, 'occupied', '2025-03-27'),
(4, 'available', '2025-03-27'),
(5, 'occupied', '2025-03-27'),
(6, 'available', '2025-03-27'),
(7, 'available', '2025-03-27'),
(8, 'occupied', '2025-03-27'),
(9, 'available', '2025-03-27'),
(10, 'occupied', '2025-03-27'),
(11, 'available', '2025-03-27'),
(12, 'available', '2025-03-27'),
(13, 'occupied', '2025-03-27'),
(14, 'available', '2025-03-27'),
(15, 'occupied', '2025-03-27'),
(16, 'available', '2025-03-27'),
(17, 'available', '2025-03-27'),
(18, 'occupied', '2025-03-27'),
(19, 'available', '2025-03-27'),
(20, 'occupied', '2025-03-27'),
(21, 'available', '2025-03-27'),
(22, 'available', '2025-03-27'),
(23, 'occupied', '2025-03-27'),
(24, 'available', '2025-03-27'),
(25, 'occupied', '2025-03-27'),
(26, 'available', '2025-03-27'),
(27, 'available', '2025-03-27'),
(28, 'occupied', '2025-03-27'),
(29, 'available', '2025-03-27'),
(30, 'occupied', '2025-03-27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sitting`
--
ALTER TABLE `sitting`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`,`date`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sitting`
--
ALTER TABLE `sitting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
