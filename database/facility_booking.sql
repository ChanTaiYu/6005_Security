-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 27, 2025 at 11:32 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `facility_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`) VALUES
(1, 'admin', 'admin@gmail.com', '123');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `booking_id` int(11) NOT NULL,
  `student_id` varchar(255) NOT NULL,
  `facility_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  `payment_status` varchar(20) DEFAULT 'pending',
  `payment_amount` decimal(10,2) DEFAULT 0.00,
  `payment_billcode` varchar(50) DEFAULT NULL,
  `payment_invoice_no` varchar(100) DEFAULT NULL,
  `payment_date` datetime DEFAULT NULL,
  `payment_channel` varchar(20) DEFAULT NULL,
  `reminder_sent` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`booking_id`, `student_id`, `facility_id`, `booking_date`, `start_time`, `end_time`, `status`, `created_at`, `payment_status`, `payment_amount`, `payment_billcode`, `payment_invoice_no`, `payment_date`, `payment_channel`, `reminder_sent`) VALUES
(27, 'P22013936', 2, '2025-10-25', '16:00:00', '17:00:00', 'cancel', '2025-10-25 16:15:06', 'paid', 10.00, 'f4cv7h4n', 'TP2510250227094236', '2025-10-25 03:59:34', 'Unknown', 0),
(30, 'haziq01', 3, '2025-10-27', '09:00:00', '10:00:00', 'pending', '2025-10-26 00:36:59', 'paid', 1.00, '9372er2z', 'TP2510260752436957', '2025-10-26 00:37:16', 'Unknown', 0),
(31, 'P22013936', 2, '2025-10-26', '16:00:00', '17:00:00', 'pending', '2025-10-26 13:19:50', 'pending', 10.00, '9d393apn', NULL, NULL, NULL, 0),
(32, 'P22013936', 3, '2025-10-26', '16:00:00', '17:00:00', 'pending', '2025-10-26 13:20:08', 'paid', 1.00, '5m8mpczo', 'TP2510263117042772', '2025-10-26 13:20:17', 'Unknown', 0),
(34, 'haziq01', 3, '2025-10-26', '13:00:00', '14:00:00', 'confirmed', '2025-10-26 13:43:08', 'paid', 1.00, '90b7mf9y', 'TP2510260677177336', '2025-10-26 13:43:13', 'Unknown', 0),
(35, 'P22013936', 3, '2025-10-26', '15:00:00', '16:00:00', 'cancel', '2025-10-26 13:52:49', 'paid', 1.00, 'hmphie3k', 'TP2510264130572863', '2025-10-26 13:52:56', 'Unknown', 0);

-- --------------------------------------------------------

--
-- Table structure for table `facility`
--

CREATE TABLE `facility` (
  `facility_id` int(11) NOT NULL,
  `facility_name` varchar(255) NOT NULL,
  `facility_location` varchar(255) NOT NULL,
  `facility_desc` text NOT NULL,
  `facility_img` text NOT NULL,
  `price_per_hour` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `facility`
--

INSERT INTO `facility` (`facility_id`, `facility_name`, `facility_location`, `facility_desc`, `facility_img`, `price_per_hour`) VALUES
(2, 'Facility 1', 'Library', 'Lorem Isupm ...', '20241027160756_3-1.png', 10.00),
(3, 'Food Court', 'Asrama 1', 'Test DEV', '20251025010559_image_2025-10-25_010558639.png', 1.00);

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `student_id` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`id`, `name`, `email`, `phone`, `password`, `student_id`) VALUES
(1, 'abc', 'dsa@gmail.com', '01121006857', '123', 'Tes123'),
(2, 'test1', 'test@gmail.com', '01121006857', '123', 'g123'),
(4, 'Chan', 'taiyuchan04@gmail.com', '01121006857', '123', 'P22013936'),
(6, 'haziq najmi', 'hhaziq01@gmail.com', '01121006857', '123123', 'haziq01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `facility`
--
ALTER TABLE `facility`
  ADD PRIMARY KEY (`facility_id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `facility`
--
ALTER TABLE `facility`
  MODIFY `facility_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
