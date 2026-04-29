-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 26, 2026 at 11:36 AM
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
(9, 'JM L Dominguiano', 'Sir', 'jm.dominguiano@tesda.edu', 'DTC Liaison Officer TVI Representative', 1, '2026-02-26 10:24:53'),
(10, 'Carlo M Bautista', 'Sir', 'carlo.bautista@tesda.edu', 'DTC Laboratory Technician Tool Keeper', 1, '2026-02-26 10:24:53'),
(11, 'James Lorenz Feraer Lesanque', 'Sir', 'james.lesanque@tesda.edu', 'DTC Processing Officer TVI Register', 1, '2026-02-26 10:24:53');

-- --------------------------------------------------------

--
-- Table structure for table `calendar_days`
--

CREATE TABLE `calendar_days` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `month` varchar(20) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `day_number` int(11) DEFAULT NULL,
  `has_activity` tinyint(1) DEFAULT 0,
  `activity_type` varchar(50) DEFAULT NULL,
  `activity_color` varchar(20) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `calendar_days`
--

INSERT INTO `calendar_days` (`id`, `user_id`, `month`, `year`, `day_number`, `has_activity`, `activity_type`, `activity_color`, `notes`, `created_at`) VALUES
(1, 2, 'February', 2026, 1, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(2, 2, 'February', 2026, 2, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(3, 2, 'February', 2026, 3, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(4, 2, 'February', 2026, 4, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(5, 2, 'February', 2026, 5, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(6, 2, 'February', 2026, 6, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(7, 2, 'February', 2026, 7, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(8, 2, 'February', 2026, 8, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(9, 2, 'February', 2026, 9, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(10, 2, 'February', 2026, 10, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(11, 2, 'February', 2026, 11, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(12, 2, 'February', 2026, 12, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(13, 2, 'February', 2026, 13, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(14, 2, 'February', 2026, 14, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(15, 2, 'February', 2026, 15, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(16, 2, 'February', 2026, 16, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(17, 2, 'February', 2026, 17, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(18, 2, 'February', 2026, 18, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(19, 2, 'February', 2026, 19, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(20, 2, 'February', 2026, 20, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(21, 2, 'February', 2026, 21, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(22, 2, 'February', 2026, 22, 1, 'work', NULL, NULL, '2026-02-26 08:29:21'),
(23, 2, 'February', 2026, 23, 1, 'work', NULL, NULL, '2026-02-26 08:29:21'),
(24, 2, 'February', 2026, 24, 1, 'work', NULL, NULL, '2026-02-26 08:29:21'),
(25, 2, 'February', 2026, 25, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(26, 2, 'February', 2026, 26, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(27, 2, 'February', 2026, 27, 0, NULL, NULL, NULL, '2026-02-26 08:29:21'),
(28, 2, 'February', 2026, 28, 0, NULL, NULL, NULL, '2026-02-26 08:29:21');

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
(2, 'Kirk Hammet L. Dela Cruz', 'kirk_hammet_l_dela_c_756', 'kirkkhammetdelacruz@gmail.com', '$2y$10$CG01Vc3TLE.TaFaYcqyqVuqtzL1xCudcjWDpNaU6DAiN6u7wHUibO', 'JM L Dominguiano', 'Graphic Designer', 'Kolehiyo ng Lungsod ng Dasmarinas', '2026-02-23 10:52:40'),
(3, 'Kirk Hammet', 'kirk_hammet_17', 'bstormlegacy@gmail.com', '$2y$10$h70TsBoMOWIjdFppCR1oquP.8LQ87gVK7BFkb5KypnwXJXlU64kGW', 'JM L Dominguiano', 'Graphic Designer', 'Kolehiyo ng Lungsod ng Dasmarinas', '2026-02-26 09:57:17'),
(4, 'testhuman', 'testhuman_432', 'testing@gmail.com', '$2y$10$HTGivbE9/ijwZAUXU3vS/OVVjTjVw3aCnIZL5N3e5zo4HVlajp/Dm', 'Carlo M Bautista', 'Developer', 'Kolehiyo ng Lungsod ng Dasmarinas', '2026-02-26 10:08:23');

-- --------------------------------------------------------

--
-- Table structure for table `user_assignments`
--

CREATE TABLE `user_assignments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `work_days` varchar(50) DEFAULT '5 days',
  `assigned_company` varchar(100) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `supervisor_id` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_assignments`
--

INSERT INTO `user_assignments` (`id`, `user_id`, `work_days`, `assigned_company`, `position`, `supervisor_id`, `start_date`, `end_date`, `created_at`, `updated_at`) VALUES
(1, 2, '5 days', 'DTC Liaison Officer TVI Representative', 'Graphic Designer', 9, '2026-02-01', NULL, '2026-02-26 08:29:21', '2026-02-26 10:33:31'),
(2, 1, '5 days', 'DTAC', 'Developer', NULL, NULL, NULL, '2026-02-26 09:51:43', '2026-02-26 09:51:43'),
(3, 3, '5 days', 'DTC Liaison Officer TVI Representative', 'Graphic Designer', 9, NULL, NULL, '2026-02-26 09:57:26', '2026-02-26 10:33:31'),
(4, 4, '5 days', 'DTC Laboratory Technician Tool Keeper', 'Developer', 10, NULL, NULL, '2026-02-26 10:08:35', '2026-02-26 10:33:31');

-- --------------------------------------------------------

--
-- Table structure for table `user_requirements`
--

CREATE TABLE `user_requirements` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `requirement_name` varchar(200) NOT NULL,
  `requirement_type` varchar(100) DEFAULT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `admin_comment` text DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_requirements`
--

INSERT INTO `user_requirements` (`id`, `user_id`, `requirement_name`, `requirement_type`, `file_name`, `file_path`, `file_size`, `file_type`, `status`, `admin_comment`, `uploaded_at`, `updated_at`) VALUES
(1, 2, 'OJT Agreement Form', 'document', NULL, NULL, NULL, NULL, 'approved', NULL, '2026-02-26 08:29:21', '2026-02-26 08:29:21'),
(2, 2, 'Endorsement Letter', 'document', NULL, NULL, NULL, NULL, 'pending', NULL, '2026-02-26 08:29:21', '2026-02-26 08:29:21'),
(3, 2, 'Company Acceptance', 'document', NULL, NULL, NULL, NULL, 'pending', NULL, '2026-02-26 08:29:21', '2026-02-26 08:29:21');

-- --------------------------------------------------------

--
-- Table structure for table `weekly_schedule`
--

CREATE TABLE `weekly_schedule` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `day_of_week` varchar(20) DEFAULT NULL,
  `date_number` int(11) DEFAULT NULL,
  `month` varchar(20) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `time_slot` varchar(50) DEFAULT NULL,
  `shift_type` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `weekly_schedule`
--

INSERT INTO `weekly_schedule` (`id`, `user_id`, `day_of_week`, `date_number`, `month`, `year`, `time_slot`, `shift_type`, `status`, `notes`, `created_at`) VALUES
(1, 2, 'Monday', 22, 'February', 2026, '8 AM - 5 PM', 'Regular', 'Regular', NULL, '2026-02-26 08:29:21'),
(2, 2, 'Tuesday', 23, 'February', 2026, '8 AM - 5 PM', 'Regular', 'Half-day', NULL, '2026-02-26 08:29:21'),
(3, 2, 'Wednesday', 24, 'February', 2026, '8 AM - 5 PM', 'Regular', 'Regular', NULL, '2026-02-26 08:29:21'),
(4, 2, 'Monday', 22, 'February', 2026, '8 AM - 5 PM', 'Regular', 'Regular', NULL, '2026-02-26 09:41:31'),
(5, 2, 'Tuesday', 23, 'February', 2026, '8 AM - 5 PM', 'Regular', 'Half-day', NULL, '2026-02-26 09:41:31'),
(6, 2, 'Wednesday', 24, 'February', 2026, '8 AM - 5 PM', 'Regular', 'Regular', NULL, '2026-02-26 09:41:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `advisors`
--
ALTER TABLE `advisors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `calendar_days`
--
ALTER TABLE `calendar_days`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_day` (`user_id`,`month`,`year`,`day_number`);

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
-- Indexes for table `user_assignments`
--
ALTER TABLE `user_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `supervisor_id` (`supervisor_id`);

--
-- Indexes for table `user_requirements`
--
ALTER TABLE `user_requirements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_status` (`user_id`,`status`);

--
-- Indexes for table `weekly_schedule`
--
ALTER TABLE `weekly_schedule`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_date` (`user_id`,`month`,`year`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `advisors`
--
ALTER TABLE `advisors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `calendar_days`
--
ALTER TABLE `calendar_days`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_assignments`
--
ALTER TABLE `user_assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_requirements`
--
ALTER TABLE `user_requirements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `weekly_schedule`
--
ALTER TABLE `weekly_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `calendar_days`
--
ALTER TABLE `calendar_days`
  ADD CONSTRAINT `calendar_days_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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

--
-- Constraints for table `user_assignments`
--
ALTER TABLE `user_assignments`
  ADD CONSTRAINT `user_assignments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_assignments_ibfk_2` FOREIGN KEY (`supervisor_id`) REFERENCES `advisors` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `user_assignments_ibfk_3` FOREIGN KEY (`supervisor_id`) REFERENCES `advisors` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_requirements`
--
ALTER TABLE `user_requirements`
  ADD CONSTRAINT `user_requirements_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `weekly_schedule`
--
ALTER TABLE `weekly_schedule`
  ADD CONSTRAINT `weekly_schedule_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
