-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jan 02, 2026 at 05:03 AM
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
-- Database: `bus_reservation`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `username`, `password`) VALUES
(1, 'Admin', 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `trip_id` int(11) DEFAULT NULL,
  `seat_no` varchar(5) DEFAULT NULL,
  `booking_date` datetime DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `trip_id`, `seat_no`, `booking_date`, `status`) VALUES
(1, 1, 1, '1', '2026-01-01 18:59:23', 'CONFIRMED'),
(2, 1, 1, '2', '2026-01-01 18:59:39', 'CONFIRMED'),
(3, 1, 3, '3', '2026-01-01 19:03:40', 'CONFIRMED'),
(5, 1, 1, '3', '2026-01-01 19:23:44', 'CONFIRMED'),
(6, 1, 1, '6', '2026-01-01 19:29:10', 'CONFIRMED'),
(7, 1, 3, '4', '2026-01-01 19:35:14', 'CONFIRMED'),
(8, 1, 1, '16', '2026-01-01 23:23:44', 'CONFIRMED'),
(9, 1, 1, '4', '2026-01-01 23:35:59', 'CONFIRMED'),
(10, 1, 1, '22', '2026-01-01 23:42:15', 'CONFIRMED'),
(11, 1, 3, '2', '2026-01-01 23:53:45', 'CONFIRMED'),
(12, 1, 2, '11', '2026-01-02 00:09:21', 'CONFIRMED'),
(13, 1, 1, '8', '2026-01-02 02:16:00', 'CONFIRMED'),
(14, 1, 2, '1', '2026-01-02 03:07:11', 'CONFIRMED'),
(15, 1, 1, '7', '2026-01-02 08:04:46', 'CONFIRMED'),
(16, 1, 1, '9', '2026-01-02 08:24:11', 'CONFIRMED');

-- --------------------------------------------------------

--
-- Table structure for table `buses`
--

CREATE TABLE `buses` (
  `id` int(11) NOT NULL,
  `bus_number` varchar(50) DEFAULT NULL,
  `total_seats` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buses`
--

INSERT INTO `buses` (`id`, `bus_number`, `total_seats`) VALUES
(1, 'GJ-01-AB-1234', 40),
(2, 'GJ-05-CD-5678', 45),
(3, 'MH-02-EF-9999', 21),
(4, 'GJ-01-AB-1235', 40);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT NULL,
  `payment_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `booking_id`, `amount`, `payment_method`, `payment_status`, `payment_date`) VALUES
(5, 1, 500.00, 'QR-UPI', 'SUCCESS', '2026-01-01 18:59:23'),
(6, 2, 500.00, 'QR-UPI', 'SUCCESS', '2026-01-01 18:59:39'),
(7, 3, 900.00, 'QR-UPI', 'SUCCESS', '2026-01-01 19:03:40'),
(8, 5, 500.00, 'QR-UPI', 'SUCCESS', '2026-01-01 19:23:44'),
(9, 6, 500.00, 'QR-UPI', 'SUCCESS', '2026-01-01 19:29:10'),
(10, 7, 900.00, 'QR-UPI', 'SUCCESS', '2026-01-01 19:35:14'),
(11, 8, 500.00, 'QR-UPI', 'SUCCESS', '2026-01-01 23:23:44'),
(12, 9, 500.00, 'QR-UPI', 'SUCCESS', '2026-01-01 23:35:59'),
(13, 10, 500.00, 'QR-UPI', 'SUCCESS', '2026-01-01 23:42:15'),
(14, 11, 900.00, 'QR-UPI', 'SUCCESS', '2026-01-01 23:53:45'),
(15, 12, 600.00, 'QR-UPI', 'SUCCESS', '2026-01-02 00:09:21'),
(16, 13, 500.00, 'QR-UPI', 'SUCCESS', '2026-01-02 02:16:00'),
(17, 14, 600.00, 'QR-UPI', 'SUCCESS', '2026-01-02 03:07:11'),
(18, 15, 500.00, 'QR-UPI', 'SUCCESS', '2026-01-02 08:04:46'),
(19, 16, 500.00, 'QR-UPI', 'SUCCESS', '2026-01-02 08:24:11');

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `id` int(11) NOT NULL,
  `source` varchar(100) DEFAULT NULL,
  `destination` varchar(100) DEFAULT NULL,
  `distance` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`id`, `source`, `destination`, `distance`) VALUES
(1, 'Ahemdabad', 'Surat', 265),
(2, 'Ahemdabad', 'Vadodara', 110),
(3, 'Surat', 'Mumbai', 280),
(4, 'Rajkot', 'Jamnagar', 60);

-- --------------------------------------------------------

--
-- Table structure for table `trips`
--

CREATE TABLE `trips` (
  `id` int(11) NOT NULL,
  `bus_id` int(11) DEFAULT NULL,
  `route_id` int(11) DEFAULT NULL,
  `travel_date` date DEFAULT NULL,
  `departure_time` time DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trips`
--

INSERT INTO `trips` (`id`, `bus_id`, `route_id`, `travel_date`, `departure_time`, `price`) VALUES
(1, 1, 1, '2026-01-10', '00:48:00', 500.00),
(2, 2, 2, '2026-01-11', '13:50:00', 600.00),
(3, 3, 3, '2026-01-12', '03:52:00', 900.00),
(4, 4, 4, '2026-01-02', '08:26:00', 400.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(1, 'Hirali Bandhiya', 'hirali@gmail.com', '12345\r\n'),
(2, 'Hirali Bandhiya', 'hirali@gmail.com', ''),
(3, 'mira', 'mira@gmail.com', '12345'),
(4, 'Diya Gajjar', 'diyagajjar1220@gmail.com', ''),
(5, 'hirali', 'hirali123@gmail.com', ''),
(6, 'hirali', 'hirali123@gmail.com', ''),
(7, 'Rukaiya', 'rukaiyasirpurwal@gmail.com', ''),
(8, 'Rukaiya', 'rukaiya@gmail.com', 'ruk123'),
(9, 'Rukaiya', 'r52401563@gmail.com', '123456'),
(10, 'Hirali', 'hirali1@gmail.com', 'hirali1');

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`id`, `booking_id`, `name`, `email`, `mobile`, `created_at`) VALUES
(1, 7, 'Hirali', 'hirali123@gmail.com', '9874563210', '2026-01-01 14:05:14'),
(2, 8, 'Hirali', 'hirali123@gmail.com', '9874563210', '2026-01-01 17:53:44'),
(3, 9, 'Hirali', 'hirali123@gmail.com', '9874563210', '2026-01-01 18:05:59'),
(4, 10, 'Diya Gajjar', 'diyagajjar1220@gmail.com', '987456323030', '2026-01-01 18:12:15'),
(5, 11, 'Hirali', 'hirali123@gmail.com', '09874563210', '2026-01-01 18:23:45'),
(6, 12, 'rukaiya', 'rukaiyasirpurwal@gmail.com', '1234567890', '2026-01-01 18:39:21'),
(7, 13, 'Rukaiya', 'rukaiya@gmail.com', '9876543210', '2026-01-01 20:46:00'),
(8, 14, 'Rukaiya', 'r52401563@gmail.com', '9874646461', '2026-01-01 21:37:11'),
(9, 15, 'Rukaiya', 'rukaiya@gmail.com', '9874646461', '2026-01-02 02:34:46'),
(10, 16, 'Hirali', 'hirali1@gmail.com', '9876543210', '2026-01-02 02:54:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `trip_id` (`trip_id`);

--
-- Indexes for table `buses`
--
ALTER TABLE `buses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bus_id` (`bus_id`),
  ADD KEY `route_id` (`route_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_details`
--
ALTER TABLE `user_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `buses`
--
ALTER TABLE `buses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`);

--
-- Constraints for table `trips`
--
ALTER TABLE `trips`
  ADD CONSTRAINT `trips_ibfk_1` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`),
  ADD CONSTRAINT `trips_ibfk_2` FOREIGN KEY (`route_id`) REFERENCES `routes` (`id`);

--
-- Constraints for table `user_details`
--
ALTER TABLE `user_details`
  ADD CONSTRAINT `user_details_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
