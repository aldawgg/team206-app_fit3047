-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 07, 2025 at 11:12 AM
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
                             `user_id` char(36) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enquiries`
--

INSERT INTO `enquiries` (`id`, `email`, `body`, `full_name`, `created`, `modified`, `is_read`, `user_id`) VALUES
    ('6c6c0cc1-e5fe-405a-9f1c-bd3dc3311c67', 'abc@gmail.com', 'I need help!', 'ab', '2025-08-19 12:44:18', '2025-08-19 12:44:18', 0, '753a38dc-37c2-435f-8e10-14a0e2655538');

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
                         `role` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `first_name`, `last_name`, `created`, `modified`, `role`) VALUES
                                                                                                              ('064afd1c-0d9c-4d3e-9595-a25bc5216544', 'cd@gmail.com', '$2y$10$doikYBTs.7DjJFuKAIqAHusR0dYp4lHrWTYvXBsAHqdjdv2ddN5Ka', 'Peter', 'Quill', '2025-09-07 05:03:04', '2025-09-07 05:03:04', 'admin'),
                                                                                                              ('41fbb1e5-ea85-4214-9435-3138c2e481c6', 'def@gmail.com', '456', 'Chris', 'Pratt', '2025-08-17 11:06:32', '2025-08-17 11:06:32', 'user'),
                                                                                                              ('64b1916e-b215-403d-a8a8-a37c049b60e9', 'qwerty@gmail.com', '123', 'Gordon', 'Ramsay', '2025-08-19 11:20:01', '2025-08-19 11:20:01', 'user'),
                                                                                                              ('753a38dc-37c2-435f-8e10-14a0e2655538', 'ab@gmail.com', '$2y$10$9qTylGkEKUiRzUbh1oD3fuUWdKQBVexfnj8OMYxW1zFdfvgGiN6vu', 'Tom', 'Holland', '2025-08-18 07:14:15', '2025-08-19 11:33:07', 'user'),
                                                                                                              ('886c4ac9-1bf6-4928-8588-9301ab6cda44', '123@gmail.com', '$2y$10$Wr0oGYcbrxd1xlsqKxm2yeBdvz5QzZSn36HLV1L7cmtFLfWCLf2wO', 'a', 'b', '2025-08-19 11:29:19', '2025-08-19 11:29:19', 'user'),
                                                                                                              ('bbcb357a-f320-4203-9e38-4345354a07a0', 'sd@gmail.com', '$2y$10$bf0GngYykh9FE1anWwbCG.i3S/ZXupVtJs.0KX8aSdcsDoDU7KHne', 'Shawn', 'Ditt', '2025-09-07 06:35:55', '2025-09-07 06:35:55', 'user'),
                                                                                                              ('f1ae4731-8ba4-11f0-a7da-04421ad394d5', '', '', '', '', '2025-09-07 04:41:39', '2025-09-07 04:41:39', 'user');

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
    ADD PRIMARY KEY (`id`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `enquiries`
--
ALTER TABLE `enquiries`
    ADD CONSTRAINT `enquiries_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
