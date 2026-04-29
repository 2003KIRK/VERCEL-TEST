-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 23, 2026 at 12:27 PM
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
-- Database: `tesda_attendance`
--

-- --------------------------------------------------------

--
-- Table structure for table `advisors`
--

CREATE TABLE `advisors` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `title` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `advisors`
--

INSERT INTO `advisors` (`id`, `full_name`, `title`, `email`, `department`, `is_active`, `created_at`) VALUES
(1, 'JM L Dominguiano', 'Sir', 'jm.dominguiano@tesda.edu', 'IT Department', 1, '2026-02-23 10:24:21'),
(2, 'Carlo M Bautista', 'Sir', 'carlo.bautista@tesda.edu', 'IT Department', 1, '2026-02-23 10:24:21'),
(3, 'James Lorenz Feraer Lesanque', 'Sir', 'james.lesanque@tesda.edu', 'IT Department', 1, '2026-02-23 10:24:21');

-- --------------------------------------------------------

--
-- Table structure for table `positions`
--

CREATE TABLE `positions` (
  `id` int(11) NOT NULL,
  `position_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `positions`
--

INSERT INTO `positions` (`id`, `position_name`, `description`, `department`, `is_active`, `created_at`) VALUES
(1, 'Graphic Designer', 'Create visual concepts and designs', 'Creative', 1, '2026-02-23 10:24:21'),
(2, 'Web Developer', 'Develop and maintain websites', 'IT', 1, '2026-02-23 10:24:21'),
(3, 'Mobile Developer', 'Create mobile applications', 'IT', 1, '2026-02-23 10:24:21'),
(4, 'Data Analyst', 'Analyze and interpret data', 'Analytics', 1, '2026-02-23 10:24:21'),
(5, 'Network Technician', 'Maintain network infrastructure', 'IT', 1, '2026-02-23 10:24:21'),
(6, 'Technical Support', 'Provide technical assistance', 'IT Support', 1, '2026-02-23 10:24:21');

-- --------------------------------------------------------

--
-- Table structure for table `quick_actions`
--

CREATE TABLE `quick_actions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action_name` varchar(100) NOT NULL,
  `is_completed` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quick_actions`
--

INSERT INTO `quick_actions` (`id`, `user_id`, `action_name`, `is_completed`, `created_at`) VALUES
(1, 1, 'Required Hours', 0, '2026-02-23 11:01:41'),
(2, 2, 'Required Hours', 0, '2026-02-23 11:01:41'),
(4, 1, 'Required Hours', 1, '2026-02-23 11:01:41'),
(5, 2, 'Required Hours', 1, '2026-02-23 11:01:41');

-- --------------------------------------------------------

--
-- Table structure for table `recent_records`
--

CREATE TABLE `recent_records` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `date` varchar(20) DEFAULT NULL,
  `record_type` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recent_records`
--

INSERT INTO `recent_records` (`id`, `user_id`, `date`, `record_type`, `status`, `created_at`) VALUES
(1, 1, '02/05/26', 'Attendance', 'Present', '2026-02-23 11:01:41'),
(2, 2, '02/05/26', 'Attendance', 'Present', '2026-02-23 11:01:41');

-- --------------------------------------------------------

--
-- Table structure for table `schools`
--

CREATE TABLE `schools` (
  `id` int(11) NOT NULL,
  `school_name` varchar(200) NOT NULL,
  `abbreviation` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `contact_email` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schools`
--

INSERT INTO `schools` (`id`, `school_name`, `abbreviation`, `address`, `contact_email`, `is_active`, `created_at`) VALUES
(1, 'Kolehiyo ng Lungsod ng Dasmarinas', 'KLD', 'Dasmarinas City, Cavite', NULL, 1, '2026-02-23 10:24:21'),
(2, 'National College of Science and Technology', 'NCST', 'Dasmarinas City, Cavite', NULL, 1, '2026-02-23 10:24:21'),
(3, 'De La Salle University - Dasmarinas', 'DLSU-D', 'Dasmarinas City, Cavite', NULL, 1, '2026-02-23 10:24:21'),
(4, 'University of Perpetual Help', 'UPH', 'Dasmarinas City, Cavite', NULL, 1, '2026-02-23 10:24:21'),
(5, 'Emilio Aguinaldo College', 'EAC', 'Dasmarinas City, Cavite', NULL, 1, '2026-02-23 10:24:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `advisor` varchar(50) DEFAULT NULL,
  `position` varchar(50) DEFAULT NULL,
  `school` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `email`, `password`, `advisor`, `position`, `school`, `created_at`) VALUES
(1, 'Admin User', 'admin', 'admin@tesda.edu', '$2y$10$YourHashedPasswordHere', 'Sir Carlo', 'Developer', 'DLSU', '2026-02-23 10:08:08'),
(2, 'Kirk Hammet L. Dela Cruz', 'kirk_hammet_l_dela_c_756', 'kirkkhammetdelacruz@gmail.com', '$2y$10$CG01Vc3TLE.TaFaYcqyqVuqtzL1xCudcjWDpNaU6DAiN6u7wHUibO', 'Sir JM L Dominguiano', 'Graphic Designer', 'Kolehiyo ng Lungsod ng Dasmarinas', '2026-02-23 10:52:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `advisors`
--
ALTER TABLE `advisors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `positions`
--
ALTER TABLE `positions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quick_actions`
--
ALTER TABLE `quick_actions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `recent_records`
--
ALTER TABLE `recent_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `schools`
--
ALTER TABLE `schools`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `advisors`
--
ALTER TABLE `advisors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `positions`
--
ALTER TABLE `positions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `quick_actions`
--
ALTER TABLE `quick_actions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `recent_records`
--
ALTER TABLE `recent_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `schools`
--
ALTER TABLE `schools`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `quick_actions`
--
ALTER TABLE `quick_actions`
  ADD CONSTRAINT `quick_actions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `recent_records`
--
ALTER TABLE `recent_records`
  ADD CONSTRAINT `recent_records_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
