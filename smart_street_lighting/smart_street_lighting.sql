-- phpMyAdmin SQL Dump
-- version 4.6.4
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 29, 2025 at 06:46 PM
-- Server version: 5.7.15-log
-- PHP Version: 5.6.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smart_street_lighting`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint(20) NOT NULL,
  `lamp_id` int(11) NOT NULL,
  `event_type` varchar(60) NOT NULL,
  `source` enum('AUTO','MANUAL','SIM') NOT NULL,
  `value` varchar(120) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `lamp_id`, `event_type`, `source`, `value`, `created_at`) VALUES
(1, 1, 'MOTION', 'SIM', '1', '2025-10-17 18:41:53'),
(2, 1, 'MOTION', 'SIM', '1', '2025-10-17 18:41:56'),
(3, 1, 'LIGHT_CHANGE', 'SIM', '30', '2025-10-17 18:42:00');

-- --------------------------------------------------------

--
-- Table structure for table `lamps`
--

CREATE TABLE `lamps` (
  `id` int(11) NOT NULL,
  `lamp_code` varchar(50) NOT NULL,
  `name` varchar(120) NOT NULL,
  `zone` varchar(80) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `status` enum('OFF','DIM','ON') NOT NULL DEFAULT 'OFF',
  `mode` enum('AUTO','MANUAL') NOT NULL DEFAULT 'AUTO',
  `brightness` tinyint(3) UNSIGNED NOT NULL DEFAULT '0',
  `last_seen` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `lamps`
--

INSERT INTO `lamps` (`id`, `lamp_code`, `name`, `zone`, `latitude`, `longitude`, `status`, `mode`, `brightness`, `last_seen`, `created_at`) VALUES
(1, 'LP-001', 'Lamp 1', 'Central', '27.5200010', '41.6900010', 'ON', 'AUTO', 100, '2025-10-17 18:41:56', '2025-10-13 13:12:36'),
(2, 'LP-002', 'Lamp 2', 'Central', '27.5201500', '41.6901500', 'OFF', 'AUTO', 0, NULL, '2025-10-13 13:12:36'),
(3, 'LP-003', 'Lamp 3', 'Central', '27.5203000', '41.6903000', 'ON', 'AUTO', 100, NULL, '2025-10-13 13:12:36'),
(4, 'LP-004', 'Lamp 4', 'West', '27.5199000', '41.6899000', 'DIM', 'AUTO', 30, NULL, '2025-10-13 13:12:36'),
(5, 'LP-005', 'Lamp 5', 'West', '27.5197500', '41.6897500', 'OFF', 'AUTO', 0, NULL, '2025-10-13 13:12:36');

-- --------------------------------------------------------

--
-- Table structure for table `rules`
--

CREATE TABLE `rules` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `condition_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `action_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `rules`
--

INSERT INTO `rules` (`id`, `name`, `condition_json`, `action_json`, `enabled`, `created_at`) VALUES
(1, 'Motion => Bright', '{"if": "MOTION==1"}', '{"set_status": "ON", "set_brightness": 100}', 1, '2025-10-13 13:12:36'),
(2, 'Idle => Dim', '{"if": "IDLE>=idle_to_dim_seconds"}', '{"set_status": "DIM", "set_brightness": 30}', 1, '2025-10-13 13:12:36');

-- --------------------------------------------------------

--
-- Table structure for table `sensors`
--

CREATE TABLE `sensors` (
  `id` int(11) NOT NULL,
  `lamp_id` int(11) NOT NULL,
  `sensor_type` enum('MOTION','LIGHT') NOT NULL,
  `last_value` varchar(64) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sensors`
--

INSERT INTO `sensors` (`id`, `lamp_id`, `sensor_type`, `last_value`, `updated_at`) VALUES
(1, 1, 'MOTION', '1', '2025-10-17 18:41:56'),
(2, 2, 'MOTION', '0', '2025-10-13 13:12:36'),
(3, 3, 'MOTION', '0', '2025-10-13 13:12:36'),
(4, 4, 'MOTION', '0', '2025-10-13 13:12:36'),
(5, 5, 'MOTION', '0', '2025-10-13 13:12:36'),
(8, 1, 'LIGHT', '30', '2025-10-17 18:42:00'),
(9, 2, 'LIGHT', '65', '2025-10-13 13:12:36'),
(10, 3, 'LIGHT', '65', '2025-10-13 13:12:36'),
(11, 4, 'LIGHT', '65', '2025-10-13 13:12:36'),
(12, 5, 'LIGHT', '65', '2025-10-13 13:12:36');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `key` varchar(64) NOT NULL,
  `value` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`key`, `value`) VALUES
('idle_to_dim_seconds', '120'),
('light_threshold', '40'),
('motion_to_bright_seconds', '60');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('ADMIN','OPERATOR') NOT NULL DEFAULT 'OPERATOR',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Administrator', 'fayalenezi@gmail.com', '$2y$10$KdaukxVz9W5zSxyehx4x/un5xjjLjPVACgq4kfLI..vEqrGp6RX4W', 'ADMIN', '2025-10-13 13:12:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lamp_id` (`lamp_id`);

--
-- Indexes for table `lamps`
--
ALTER TABLE `lamps`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lamp_code` (`lamp_code`);

--
-- Indexes for table `rules`
--
ALTER TABLE `rules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sensors`
--
ALTER TABLE `sensors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lamp_id` (`lamp_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`key`);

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
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `lamps`
--
ALTER TABLE `lamps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `rules`
--
ALTER TABLE `rules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `sensors`
--
ALTER TABLE `sensors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`lamp_id`) REFERENCES `lamps` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sensors`
--
ALTER TABLE `sensors`
  ADD CONSTRAINT `sensors_ibfk_1` FOREIGN KEY (`lamp_id`) REFERENCES `lamps` (`id`) ON DELETE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
