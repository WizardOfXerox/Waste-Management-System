-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 10:48 AM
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
-- Database: `smart_waste`
--

-- --------------------------------------------------------

--
-- Table structure for table `collection_logs`
--

CREATE TABLE `collection_logs` (
  `collection_log_id` bigint(20) UNSIGNED NOT NULL,
  `bin_id` tinyint(3) UNSIGNED NOT NULL,
  `schedule_id` bigint(20) UNSIGNED DEFAULT NULL,
  `collected_at` datetime NOT NULL DEFAULT current_timestamp(),
  `collected_by` varchar(100) DEFAULT NULL,
  `weight_collected_kg` decimal(8,3) DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `collection_schedules`
--

CREATE TABLE `collection_schedules` (
  `schedule_id` bigint(20) UNSIGNED NOT NULL,
  `bin_id` tinyint(3) UNSIGNED NOT NULL,
  `scheduled_at` datetime NOT NULL,
  `assigned_to` varchar(100) DEFAULT NULL,
  `status` enum('scheduled','completed','cancelled') NOT NULL DEFAULT 'scheduled',
  `notes` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` bigint(20) UNSIGNED NOT NULL,
  `bin_id` tinyint(3) UNSIGNED DEFAULT NULL,
  `notification_type` enum('bin_near_full','bin_full','collection_reminder','sensor_error','system') NOT NULL,
  `channel` enum('dashboard','email','sms') NOT NULL DEFAULT 'dashboard',
  `title` varchar(120) NOT NULL,
  `message` varchar(500) NOT NULL,
  `status` enum('pending','sent','failed') NOT NULL DEFAULT 'pending',
  `recipient` varchar(150) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `sent_at` datetime DEFAULT NULL,
  `read_at` datetime DEFAULT NULL,
  `error_message` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sensor_readings`
--

CREATE TABLE `sensor_readings` (
  `reading_id` bigint(20) UNSIGNED NOT NULL,
  `bin_id` tinyint(3) UNSIGNED NOT NULL,
  `recorded_at` datetime NOT NULL DEFAULT current_timestamp(),
  `distance_cm` decimal(7,2) DEFAULT NULL,
  `fill_percent` decimal(5,2) DEFAULT NULL,
  `weight_kg` decimal(8,3) DEFAULT NULL,
  `ir_detected` tinyint(1) DEFAULT NULL,
  `bin_status` enum('normal','near_full','full','error') NOT NULL DEFAULT 'normal',
  `led_on` tinyint(1) DEFAULT NULL,
  `buzzer_on` tinyint(1) DEFAULT NULL,
  `lcd_message` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `waste_bins`
--

CREATE TABLE `waste_bins` (
  `bin_id` tinyint(3) UNSIGNED NOT NULL,
  `bin_code` varchar(20) NOT NULL,
  `location` varchar(150) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `installed_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `waste_bins`
--

INSERT INTO `waste_bins` (`bin_id`, `bin_code`, `location`, `is_active`, `installed_at`) VALUES
(1, 'BIN_01', 'Bin 1 - General / Dry Waste', 1, '2026-12-10 17:35:06'),
(2, 'BIN_02', 'Bin 2 - Recyclable / Wet Waste', 1, '2026-12-10 17:35:06');
x
-- --------------------------------------------------------

--
-- Table structure for table `waste_records`
--

CREATE TABLE `waste_records` (
  `waste_record_id` bigint(20) UNSIGNED NOT NULL,
  `bin_id` tinyint(3) UNSIGNED NOT NULL,
  `detected_at` datetime NOT NULL DEFAULT current_timestamp(),
  `weight_added_kg` decimal(8,3) DEFAULT NULL,
  `event_type` enum('deposit','removed','manual_entry') NOT NULL DEFAULT 'deposit',
  `waste_type` varchar(50) DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `collection_logs`
--
ALTER TABLE `collection_logs`
  ADD PRIMARY KEY (`collection_log_id`),
  ADD KEY `idx_collection_logs_bin_time` (`bin_id`,`collected_at`),
  ADD KEY `fk_collection_logs_schedule` (`schedule_id`);

--
-- Indexes for table `collection_schedules`
--
ALTER TABLE `collection_schedules`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `idx_schedules_bin_time` (`bin_id`,`scheduled_at`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `idx_notifications_status_created` (`status`,`created_at`),
  ADD KEY `idx_notifications_bin_created` (`bin_id`,`created_at`);

--
-- Indexes for table `sensor_readings`
--
ALTER TABLE `sensor_readings`
  ADD PRIMARY KEY (`reading_id`),
  ADD KEY `idx_readings_bin_time` (`bin_id`,`recorded_at`);

--
-- Indexes for table `waste_bins`
--
ALTER TABLE `waste_bins`
  ADD PRIMARY KEY (`bin_id`),
  ADD UNIQUE KEY `bin_code` (`bin_code`);

--
-- Indexes for table `waste_records`
--
ALTER TABLE `waste_records`
  ADD PRIMARY KEY (`waste_record_id`),
  ADD KEY `idx_waste_records_bin_time` (`bin_id`,`detected_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `collection_logs`
--
ALTER TABLE `collection_logs`
  MODIFY `collection_log_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `collection_schedules`
--
ALTER TABLE `collection_schedules`
  MODIFY `schedule_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sensor_readings`
--
ALTER TABLE `sensor_readings`
  MODIFY `reading_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `waste_bins`
--
ALTER TABLE `waste_bins`
  MODIFY `bin_id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `waste_records`
--
ALTER TABLE `waste_records`
  MODIFY `waste_record_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `collection_logs`
--
ALTER TABLE `collection_logs`
  ADD CONSTRAINT `fk_collection_logs_bin` FOREIGN KEY (`bin_id`) REFERENCES `waste_bins` (`bin_id`),
  ADD CONSTRAINT `fk_collection_logs_schedule` FOREIGN KEY (`schedule_id`) REFERENCES `collection_schedules` (`schedule_id`);

--
-- Constraints for table `collection_schedules`
--
ALTER TABLE `collection_schedules`
  ADD CONSTRAINT `fk_schedules_bin` FOREIGN KEY (`bin_id`) REFERENCES `waste_bins` (`bin_id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_bin` FOREIGN KEY (`bin_id`) REFERENCES `waste_bins` (`bin_id`) ON DELETE SET NULL;

--
-- Constraints for table `sensor_readings`
--
ALTER TABLE `sensor_readings`
  ADD CONSTRAINT `fk_readings_bin` FOREIGN KEY (`bin_id`) REFERENCES `waste_bins` (`bin_id`);

--
-- Constraints for table `waste_records`
--
ALTER TABLE `waste_records`
  ADD CONSTRAINT `fk_waste_records_bin` FOREIGN KEY (`bin_id`) REFERENCES `waste_bins` (`bin_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
