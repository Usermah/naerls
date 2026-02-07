-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 07, 2026 at 08:15 AM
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
-- Database: `naerls_union`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$5dYkQWIBhQQxTuc.c5tG6uy8vM5NJpgOq8MlXAaLhzWB2yw2pcFr.');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `reg_number` varchar(20) DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `surname` varchar(50) DEFAULT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `cooperative_name` varchar(255) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `state_origin` varchar(50) DEFAULT NULL,
  `lga` varchar(50) DEFAULT NULL,
  `ward` varchar(50) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `disability` varchar(50) DEFAULT NULL,
  `nin` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `farm_location` text DEFAULT NULL,
  `farm_size` varchar(50) DEFAULT NULL,
  `crops` text DEFAULT NULL,
  `longitude` varchar(50) DEFAULT NULL,
  `latitude` varchar(50) DEFAULT NULL,
  `cluster_leader` varchar(100) DEFAULT NULL,
  `nok_first_name` varchar(50) DEFAULT NULL,
  `nok_surname` varchar(50) DEFAULT NULL,
  `nok_middle_name` varchar(50) DEFAULT NULL,
  `nok_relationship` varchar(50) DEFAULT NULL,
  `nok_address` text DEFAULT NULL,
  `nok_phone` varchar(20) DEFAULT NULL,
  `id_card_photo` varchar(255) DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `service_type` varchar(20) NOT NULL DEFAULT 'id_only'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `reg_number`, `first_name`, `surname`, `middle_name`, `cooperative_name`, `gender`, `state_origin`, `lga`, `ward`, `dob`, `phone`, `address`, `disability`, `nin`, `email`, `farm_location`, `farm_size`, `crops`, `longitude`, `latitude`, `cluster_leader`, `nok_first_name`, `nok_surname`, `nok_middle_name`, `nok_relationship`, `nok_address`, `nok_phone`, `id_card_photo`, `payment_status`, `created_at`, `service_type`) VALUES
(1, 'NAERLS-57201', 'Usama', 'IBRAHIM', 'nil', 'BOMO', 'Male', 'Kaduna', 'Lere', 'Lazuru', '2026-02-05', '08131081089', 'No. 107 galadima road salary Zaria\r\nZaria city', 'none', '98787676568', 'usamaibrahim737@gmail.com', 'Basawa', '22.3', 'Maize', '7.4165', '10.5105', 'Muazu Sani', 'Usama Ibrahim', 'Ibrahim', 'nil', 'Brother', 'No. 107 Galadima Road Samaru Zaria', '08131081089', '1770362990_idcard.png', 'Paid', '2026-02-06 07:29:50', 'id_plus_loan');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `service_type` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`, `service_type`) VALUES
(1, 'usama', 'usamaibrahim737@gmail.com', '$2y$10$WlrH9jYLPh0zUDwCo6Zy2OS6ghJQZIcKnbG/1ujkBLcuuQOrrTgG.', '2026-02-06 07:27:44', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reg_number` (`reg_number`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
