-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2025 at 05:43 PM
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
-- Database: `lawyer_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_email` varchar(100) NOT NULL,
  `client_phone` varchar(20) NOT NULL,
  `lawyer_name` varchar(100) NOT NULL,
  `booking_date` date NOT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `client_name`, `client_email`, `client_phone`, `lawyer_name`, `booking_date`, `status`, `created_at`) VALUES
(7, 'Basheer Bilal', 'basheerbilal36@gmail.com', '03092429025', 'Adv. Omar Yousuf', '0000-00-00', 'Pending', '2025-11-27 12:56:06'),
(8, 'Basheer Bilal', 'basheerbilal36@gmail.com', '03092429025', 'Adv. Omar Yousuf', '0000-00-00', 'Pending', '2025-11-27 12:58:01'),
(9, 'laiba', 'laiba@gmail.com', '03092429025', 'Adv. Bilal Sheikh', '2025-12-01', 'Pending', '2025-12-01 05:38:28');

-- --------------------------------------------------------

--
-- Table structure for table `cases`
--

CREATE TABLE `cases` (
  `id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `case_title` varchar(255) NOT NULL,
  `case_status` varchar(50) DEFAULT 'Pending',
  `hearing_date` date DEFAULT NULL,
  `details` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cases`
--

INSERT INTO `cases` (`id`, `client_name`, `case_title`, `case_status`, `hearing_date`, `details`) VALUES
(1, 'Ali Khan', 'Property Dispute', 'In Progress', '2023-12-01', 'Zameen ke kaghazat ka masla hai.'),
(2, 'bilal', 'Property Dispute', 'Pending', '2025-11-24', 'ho jiy ge'),
(3, 'inzamam', 'Property Dispute', 'Closed', '2025-11-18', 'not success'),
(5, 'Basheer Bilal', 'cirminal', 'In Progress', '2024-11-27', ''),
(6, 'laiba', 'Property Dispute', 'In Progress', '2025-12-01', 'g apka kam ho jiy ga');

-- --------------------------------------------------------

--
-- Table structure for table `event_registrations`
--

CREATE TABLE `event_registrations` (
  `id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_email` varchar(100) NOT NULL,
  `client_phone` varchar(20) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `registered_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_registrations`
--

INSERT INTO `event_registrations` (`id`, `client_name`, `client_email`, `client_phone`, `event_name`, `status`, `registered_at`) VALUES
(1, 'inzamam', 'inzamam@gmail.com', '03092429025', 'Annual Corporate Law Summit', 'Confirmed', '2025-12-01 11:54:41');

-- --------------------------------------------------------

--
-- Table structure for table `lawyer_applications`
--

CREATE TABLE `lawyer_applications` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `experience` varchar(50) NOT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lawyer_applications`
--

INSERT INTO `lawyer_applications` (`id`, `name`, `email`, `phone`, `specialization`, `experience`, `status`, `applied_at`) VALUES
(1, 'inzamam', 'inzamam@gmail.com', '03092429025', 'abc', '6 years', 'Approved', '2025-11-28 16:38:48'),
(2, 'Basheer Bilal', 'basheerbilal36@gmail.com', '03092429025', 'cirminal5', '5years', 'Rejected', '2025-11-28 16:41:52'),
(3, 'bilal falak', 'bilal36@gmail.com', '03092429025', 'cirminal5', '5', 'Rejected', '2025-12-01 05:32:00');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `lawyer` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `phone`, `lawyer`, `message`, `sent_at`) VALUES
(6, 'sajjad', 'sajjad@gmail.com', '03181224450', 'Adv. Hamza Khalil', 'hello sir', '2025-11-28 15:43:32'),
(7, 'sajjad', 'sajjad@gmail.com', '03181224450', 'Adv. Hamza Khalil', 'hello sir', '2025-11-28 15:43:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `city` varchar(50) NOT NULL,
  `age` int(11) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(10) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `city`, `age`, `password`, `role`) VALUES
(5, 'Admin', 'admin@gmail.com', '03092429025', 'Karachi', 23, '$2y$10$RCeslt3Ar65ootxxYpmid.j6Ur4raObpDOJupLLd7cw0b5bKEBiJ2', 'admin'),
(6, 'bilal', 'bilal36@gmail.com', '03142209482', 'karachi', 23, '$2y$10$c9KbbF1k/8V1m3T1XXbhSOtjeYEIr28cKnx8KrsL5fvNjVJ3i2CwW', 'user'),
(7, 'talha', 'talha@gmail.com', '03142209486', 'karachi', 32, '$2y$10$M0cnYiCKsezDRIe/G/r45eVHp.pjLymsIE7mTopLwyZBdE9qOFs9K', 'user'),
(8, 'inzamam', 'inzamam@gmail.com', '03142209482', 'karachi', 22, '$2y$10$YXq3HASSYew/Bk0H6zSqW.byYFbI8sGdo7V8OsI9oYioWHlcL5xZi', 'user'),
(9, 'Basheer Bilal', 'basheerbilal36@gmail.com', '03092429025', 'Karachi', 23, '$2y$10$UInjH/leHhMOYxHRbW6p/OXKHl2HCsYLJavpw7SsHpBAhgzRJF9cy', 'user'),
(10, 'laiba', 'laiba@gmail.com', '03142209482', 'karachi', 15, '$2y$10$NPgIkoFvxc2oglmMEIoAJeCWDDqeQaeHuCzW3XDt8jqqvuNkfnm6O', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cases`
--
ALTER TABLE `cases`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lawyer_applications`
--
ALTER TABLE `lawyer_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `cases`
--
ALTER TABLE `cases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `event_registrations`
--
ALTER TABLE `event_registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lawyer_applications`
--
ALTER TABLE `lawyer_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
