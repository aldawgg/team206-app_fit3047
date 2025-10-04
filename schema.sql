-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 04, 2025 at 11:04 AM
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
-- Database: `cake_onboarding_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` char(36) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(96) NOT NULL,
  `first_name` varchar(120) NOT NULL,
  `last_name` varchar(120) NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `email`, `password`, `first_name`, `last_name`, `created`, `modified`) VALUES
('2e821b24-a523-49d0-993d-f610c6876391', 'example@gmail.com', '123', 'John', 'Cena', '2025-08-19 05:45:07', '2025-08-19 05:45:07'),
('6c19bcb1-eea7-4f1e-9998-7798c0da2375', 'abc@gmail.com', '$2y$10$5LEBb9lTFwWa.WXwDl16LO7T.cm1TYK31kBwXWchLMHy8EXwe35fa', 'Bruce', 'Wayne', '2025-08-19 13:03:08', '2025-08-19 13:03:08');

-- --------------------------------------------------------

--
-- Table structure for table `enquiries`
--

CREATE TABLE `enquiries` (
  `id` char(36) NOT NULL,
  `email` varchar(255) NOT NULL,
  `body` varchar(320) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `user_id` char(36) DEFAULT NULL,
  `recipient_id` char(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enquiries`
--

INSERT INTO `enquiries` (`id`, `email`, `body`, `full_name`, `created`, `modified`, `is_read`, `user_id`, `recipient_id`) VALUES
('5d1e84e8-c0ee-48d1-8d5b-c01f10db8b0f', 'def@gmail.com', 'test', 'Abe', '2025-09-08 07:18:05', '2025-09-17 17:15:25', 0, '4', NULL),
('6c6c0cc1-e5fe-405a-9f1c-bd3dc3311c67', 'abc@gmail.com', 'I need help!', 'ab', '2025-08-19 12:44:18', '2025-09-17 17:15:25', 0, '7', NULL),
('6ccb8b16-575b-449f-8bb2-56c455f8fdcf', 'dsad@adawd.com', 'wdadwa', 'dwad', '2025-09-17 15:22:50', '2025-10-04 08:06:51', 1, '753a38dc-37c2-435f-8e10-14a0e2655538', NULL),
('6e2b3683-0a40-4f65-9e41-feddefd1a5b4', 'ab@gmail.com', 'wdadwad', 'Tom Holland', '2025-10-04 08:13:07', '2025-10-04 08:13:07', 0, '753a38dc-37c2-435f-8e10-14a0e2655538', NULL),
('76365908-a4cc-470a-9d0c-a9b6d47f0016', 'ab@gmail.com', 'I need an appointment', 'Gordon Ramsay', '2025-09-08 06:56:36', '2025-09-17 17:15:23', 0, '7', NULL),
('836daac1-2eac-4ab7-b6c6-34c8a92c4559', 'ef@gmail.com', 'gimme more deets', 'Dibo Norris', '2025-10-04 08:56:45', '2025-10-04 08:56:45', 0, 'b36c4c7c-4733-4ec4-a3a4-7a076d4839e6', '753a38dc-37c2-435f-8e10-14a0e2655538'),
('8779ae65-27bb-4a35-a14a-f08b975c0175', 'ab@gmail.com', 'dwawda', 'Sarah Williams', '2025-10-04 08:11:50', '2025-10-04 08:15:24', 1, '753a38dc-37c2-435f-8e10-14a0e2655538', NULL),
('940ce939-ce58-4e30-a0dd-a65d03538140', 'ef@gmail.com', 'dwadwa', 'Dibo Norris', '2025-10-04 08:55:35', '2025-10-04 08:55:35', 0, 'b36c4c7c-4733-4ec4-a3a4-7a076d4839e6', '41fbb1e5-ea85-4214-9435-3138c2e481c6'),
('a20b5c31-efb7-4c19-81d8-df9f2144f2fd', 'aky@gmail.com', '12', 'adsa', '2025-10-04 08:10:40', '2025-10-04 08:10:40', 0, NULL, NULL),
('f0445e06-148f-49b7-893e-544d9b0c81ba', 'ab@gmail.com', 'adasdd', '122', '2025-10-04 08:11:26', '2025-10-04 08:15:21', 1, '753a38dc-37c2-435f-8e10-14a0e2655538', NULL),
('f0774d75-9371-46a6-9a9b-526f7ac92c83', 'wdqdqw@ac.com', 'wdawdadwad', 'dwadwadwa', '2025-09-10 13:45:10', '2025-09-10 13:45:10', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `health_readings`
--

CREATE TABLE `health_readings` (
  `id` char(36) NOT NULL,
  `forced_vital_capacity` decimal(5,2) NOT NULL,
  `forced_expiratory_volume` decimal(5,2) NOT NULL,
  `oxygen_saturation_level` int(10) UNSIGNED NOT NULL,
  `respiratory_rate` int(10) UNSIGNED NOT NULL,
  `blood_pressure` int(10) UNSIGNED NOT NULL,
  `blood_oxygen_saturation` int(10) UNSIGNED NOT NULL,
  `heart_rate` int(10) UNSIGNED NOT NULL,
  `fatigue` tinyint(1) DEFAULT NULL,
  `chest_tightness` tinyint(1) DEFAULT NULL,
  `wheezing` tinyint(1) DEFAULT NULL,
  `trouble_breathing` tinyint(1) DEFAULT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `user_id` char(36) NOT NULL,
  `messages` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `health_readings`
--

INSERT INTO `health_readings` (`id`, `forced_vital_capacity`, `forced_expiratory_volume`, `oxygen_saturation_level`, `respiratory_rate`, `blood_pressure`, `blood_oxygen_saturation`, `heart_rate`, `fatigue`, `chest_tightness`, `wheezing`, `trouble_breathing`, `created`, `modified`, `user_id`, `messages`) VALUES
('eb55443b-7cb7-449a-b96e-7420ae763d8a', 1.00, 12.00, 13, 134, 123, 123, 123, 1, 1, 1, 1, '2025-09-10 07:08:04', '2025-09-10 07:08:04', '753a38dc-37c2-435f-8e10-14a0e2655538', '');

-- --------------------------------------------------------

--
-- Table structure for table `phinxlog`
--

CREATE TABLE `phinxlog` (
  `version` bigint(20) NOT NULL,
  `migration_name` varchar(100) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phinxlog`
--

INSERT INTO `phinxlog` (`version`, `migration_name`, `start_time`, `end_time`, `breakpoint`) VALUES
(20250907044547, 'AddRoleToUsers', '2025-09-10 08:43:36', '2025-09-10 08:43:36', 0),
(20250910120942, 'AddMessagesToHealthReadings', '2025-09-10 13:34:17', '2025-09-10 13:34:17', 0),
(20250910132843, 'MakeFieldNullableInUsers', '2025-09-10 13:42:21', '2025-09-10 13:42:21', 0),
(20250910191500, 'AddClinicianIdToUsers', '2025-09-10 09:00:20', '2025-09-10 09:00:20', 0),
(20251004083100, 'AddRecipientIdToEnquiries', '2025-10-04 08:34:12', '2025-10-04 08:34:13', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` char(36) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(96) NOT NULL,
  `first_name` varchar(120) NOT NULL,
  `last_name` varchar(120) NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `clinician_id` char(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `first_name`, `last_name`, `created`, `modified`, `role`, `clinician_id`) VALUES
('064afd1c-0d9c-4d3e-9595-a25bc5216544', 'cd@gmail.com', '$2y$10$doikYBTs.7DjJFuKAIqAHusR0dYp4lHrWTYvXBsAHqdjdv2ddN5Ka', 'Peter', 'Quill', '2025-09-07 05:03:04', '2025-09-07 05:03:04', 'admin', NULL),
('41fbb1e5-ea85-4214-9435-3138c2e481c6', 'def@gmail.com', '456', 'Chris', 'Pratt', '2025-08-17 11:06:32', '2025-09-10 12:12:18', 'user', 'b36c4c7c-4733-4ec4-a3a4-7a076d4839e6'),
('549e134c-6231-46a8-99a2-8538d1925db1', 'ok@gmail.com', '$2y$10$TRPIRcQTnhyaiTRBI.OLFOVk/LX5xqIKPoZg3qex4M6VpqphsAn8q', 'Min', 'Goodall', '2025-09-09 07:32:25', '2025-09-09 07:32:25', 'user', NULL),
('6044af20-79ec-466a-b4f8-e78f76e4b575', 'qwe@gmail.com', '$2y$10$RUZd4AvAKryF39Nfe2gPzuU9KLbP809CaRynk3bTEK96EA9o4eV.a', 'Thor', 'Odinson', '2025-09-08 07:34:08', '2025-09-08 07:34:08', 'clinician', NULL),
('64b1916e-b215-403d-a8a8-a37c049b60e9', 'qwerty@gmail.com', '123', 'Gordon', 'Ramsay', '2025-08-19 11:20:01', '2025-08-19 11:20:01', 'user', NULL),
('753a38dc-37c2-435f-8e10-14a0e2655538', 'ab@gmail.com', '$2y$10$9qTylGkEKUiRzUbh1oD3fuUWdKQBVexfnj8OMYxW1zFdfvgGiN6vu', 'Tom', 'Holland', '2025-08-18 07:14:15', '2025-09-27 10:02:26', 'user', 'b36c4c7c-4733-4ec4-a3a4-7a076d4839e6'),
('886c4ac9-1bf6-4928-8588-9301ab6cda44', '123@gmail.com', '$2y$10$Wr0oGYcbrxd1xlsqKxm2yeBdvz5QzZSn36HLV1L7cmtFLfWCLf2wO', 'a', 'b', '2025-08-19 11:29:19', '2025-08-19 11:29:19', 'user', NULL),
('9c44e3dd-ea9a-4113-aa37-1f9bf8753a9f', 'r@example.com', '$2y$10$c8FdAb7doL5.CCHADqlAk.kUzNlLzYqwSAH/Tkg673B2wFpKPfJC.', 'b', 'a', '2025-09-08 07:45:55', '2025-09-08 07:45:55', 'admin', NULL),
('afa9484b-9933-4981-a584-89ea74ab8dd6', 'zx@email.com', '$2y$10$9ZobvVj7KR.tMXJrP7R6tuBMhjJJ.2zLwgW.iYK0J1qNc0iybe60.', 'q', 'w', '2025-09-08 07:42:15', '2025-09-08 07:42:15', 'admin', NULL),
('b36c4c7c-4733-4ec4-a3a4-7a076d4839e6', 'ef@gmail.com', '$2y$10$aRxQ0.8nz8iSJwiFbVIiUeVmfdVOoqo7GEjQ83pAGPZDNfW7MhHTG', 'Dibo', 'Norris', '2025-09-08 07:28:04', '2025-09-08 07:28:04', 'clinician', NULL),
('bbcb357a-f320-4203-9e38-4345354a07a0', 'sd@gmail.com', '$2y$10$bf0GngYykh9FE1anWwbCG.i3S/ZXupVtJs.0KX8aSdcsDoDU7KHne', 'Shawn', 'Ditt', '2025-09-07 06:35:55', '2025-09-07 06:35:55', 'user', NULL),
('d09b22d3-31a8-484c-a93e-1d61124659ec', 'test@email.com', '$2y$10$8DjBHl60KYShNu1/mN1WY.tJ75UIcoeNp/IjsUdB4CZ0nJPkYAdr.', 'ab', 'bda', '2025-09-08 07:35:21', '2025-09-08 07:37:57', 'user', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `enquiries_recipient_user_fk` (`recipient_id`);

--
-- Indexes for table `health_readings`
--
ALTER TABLE `health_readings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `phinxlog`
--
ALTER TABLE `phinxlog`
  ADD PRIMARY KEY (`version`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `clinician_id` (`clinician_id`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD CONSTRAINT `enquiries_recipient_user_fk` FOREIGN KEY (`recipient_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `health_readings`
--
ALTER TABLE `health_readings`
  ADD CONSTRAINT `health_readings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_clinician` FOREIGN KEY (`clinician_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
