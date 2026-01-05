-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 12, 2025 at 10:00 AM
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
-- Database: `pihole_dashboard`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `details`, `timestamp`) VALUES
(218, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-09 08:16:46'),
(219, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-09 08:16:52'),
(220, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-09 08:17:15'),
(221, 1, 'remove_domain', 'Removed domain from Pi-hole: example.com', '2025-09-09 08:17:34'),
(222, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-09 08:17:35'),
(223, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-09 08:19:14'),
(224, 1, 'login', NULL, '2025-09-10 03:39:01'),
(225, 1, 'add_user', 'Added user: admin002', '2025-09-10 03:39:52'),
(226, 1, 'logout', NULL, '2025-09-10 03:40:07'),
(227, 2, 'login', NULL, '2025-09-10 03:44:13'),
(228, 2, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 03:46:15'),
(229, 2, 'logout', NULL, '2025-09-10 04:46:57'),
(230, 1, 'login', NULL, '2025-09-10 04:54:34'),
(231, 1, 'logout', NULL, '2025-09-10 04:54:38'),
(232, 1, 'login', NULL, '2025-09-10 04:55:06'),
(233, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 04:58:16'),
(234, 1, 'add_domain', 'Added domain: onlinejobs.php', '2025-09-10 04:59:04'),
(235, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 04:59:05'),
(236, 1, 'remove_domain', 'Removed domain from Pi-hole: onlinejobs.php', '2025-09-10 05:00:30'),
(237, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 05:00:31'),
(238, 1, 'add_domain', 'Added domain: onlinejobs.ph', '2025-09-10 05:00:42'),
(239, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 05:00:43'),
(240, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 05:26:42'),
(241, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 06:42:17'),
(242, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 06:42:30'),
(243, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 06:47:56'),
(244, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 06:53:02'),
(245, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 06:53:09'),
(246, 1, 'add_domain', 'Added domain: example.com', '2025-09-10 06:54:01'),
(247, 1, 'add_domain', 'Added domain: thgd.com', '2025-09-10 06:54:01'),
(248, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 06:54:02'),
(249, 1, 'remove_domain', 'Removed domain from Pi-hole: thgd.com', '2025-09-10 07:01:13'),
(250, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 07:01:14'),
(251, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 07:01:24'),
(252, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 07:01:25'),
(253, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 07:01:27'),
(254, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 07:01:45'),
(255, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 07:32:13'),
(256, 1, 'remove_domain', 'Removed domain from Pi-hole: example.com', '2025-09-10 07:32:20'),
(257, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 07:32:20'),
(258, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 07:52:40'),
(259, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 08:36:46'),
(260, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 08:44:12'),
(261, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 08:44:36'),
(262, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 08:45:06'),
(263, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 08:49:51'),
(264, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 08:50:26'),
(265, 1, 'remove_domain', 'Removed domain from Pi-hole and DB: onlinejobs.ph', '2025-09-10 08:50:31'),
(266, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-10 08:50:31'),
(267, 1, 'login', NULL, '2025-09-11 01:33:43'),
(268, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 01:34:04'),
(269, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 01:34:29'),
(270, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 04:21:57'),
(271, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 04:25:03'),
(272, 1, 'remove_domain', 'Removed domain from Pi-hole and DB: threat.api.mcafee.com', '2025-09-11 04:25:17'),
(273, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 04:25:18'),
(274, 1, 'remove_domain', 'Removed domain from Pi-hole and DB: chat.deepseek.com', '2025-09-11 04:26:16'),
(275, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 04:26:17'),
(276, 1, 'logout', NULL, '2025-09-11 04:36:07'),
(277, 1, 'login', NULL, '2025-09-11 04:36:11'),
(278, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 05:35:59'),
(279, 1, 'add_domain', 'Added domain: onlinejobs.ph', '2025-09-11 05:36:19'),
(280, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 05:36:20'),
(281, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 05:39:31'),
(282, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 05:48:59'),
(283, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 05:49:09'),
(284, 1, 'remove_domain', 'Removed domain from Pi-hole and DB: www.bing.com', '2025-09-11 05:49:12'),
(285, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 05:49:13'),
(286, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 05:49:42'),
(287, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 05:50:11'),
(288, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 05:53:48'),
(289, 1, 'add_domain', 'Added domain: dasds.com', '2025-09-11 05:54:00'),
(290, 1, 'add_domain', 'Added domain: hdgggdf.site', '2025-09-11 05:54:00'),
(291, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 05:54:01'),
(292, 1, 'register_senior', 'Registered senior: Adelina Marcos', '2025-09-11 06:11:17'),
(293, 1, 'register_senior', 'Registered senior: Adelina Marcos', '2025-09-11 06:37:29'),
(294, 1, 'register_senior', 'Registered senior: Adelina Marcos', '2025-09-11 06:38:14'),
(295, 1, 'delete_senior', 'Deleted senior: Adelina Marcos', '2025-09-11 06:40:12'),
(296, 1, 'register_senior', 'Registered senior: Adelina Marcos', '2025-09-11 06:40:30'),
(297, 1, 'delete_senior', 'Deleted senior: Adelina Marcos', '2025-09-11 06:42:09'),
(298, 1, 'register_senior', 'Registered senior: Adelina Marcos', '2025-09-11 06:42:26'),
(299, 1, 'update_senior', 'Updated senior: Adelina Marcos', '2025-09-11 06:53:30'),
(300, 1, 'update_senior', 'Updated senior: Adelina Marcos', '2025-09-11 06:55:37'),
(301, 1, 'update_senior', 'Updated senior: Adelina Marcos', '2025-09-11 06:56:15'),
(302, 1, 'update_senior', 'Updated senior: Adelina Marcos', '2025-09-11 06:56:50'),
(303, 1, 'update_senior', 'Updated senior: Adelina Marcos', '2025-09-11 06:59:15'),
(304, 1, 'update_senior', 'Updated senior: Adelinasss Marcossss', '2025-09-11 06:59:23'),
(305, 1, 'update_senior', 'Updated senior: Adelinass Marcosss', '2025-09-11 07:00:31'),
(306, 1, 'update_senior', 'Updated senior: Adelina Marcos', '2025-09-11 07:01:51'),
(307, 1, 'logout', NULL, '2025-09-11 07:22:03'),
(308, 1, 'login', NULL, '2025-09-11 10:21:44'),
(309, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 10:22:01'),
(310, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 10:24:46'),
(311, 1, 'add_domain', 'Added domain: scholar.google.com', '2025-09-11 10:25:50'),
(312, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 10:25:51'),
(313, 1, 'remove_domain', 'Removed domain from Pi-hole and DB: dasds.com', '2025-09-11 10:27:04'),
(314, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 10:27:05'),
(315, 1, 'remove_domain', 'Removed domain from Pi-hole and DB: hdgggdf.site', '2025-09-11 10:27:10'),
(316, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 10:27:11'),
(317, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 10:49:05'),
(318, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-11 11:02:29'),
(319, 1, 'login', NULL, '2025-09-12 03:46:02'),
(320, 1, 'logout', NULL, '2025-09-12 04:00:36'),
(321, 2, 'login', NULL, '2025-09-12 04:01:03'),
(322, 2, 'logout', NULL, '2025-09-12 04:04:48'),
(323, 1, 'login', NULL, '2025-09-12 04:04:53'),
(324, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-12 04:05:02'),
(325, 1, 'logout', NULL, '2025-09-12 04:06:20'),
(326, 1, 'login', NULL, '2025-09-12 05:51:23'),
(327, 1, 'add_announcement', 'Added announcement: General Meeting for All Seniors 2025 📢', '2025-09-12 06:30:20'),
(328, 1, 'edit_announcement', 'Updated announcement: General Meeting for All Seniors 2024 📢', '2025-09-12 06:35:09'),
(329, 1, 'logout', NULL, '2025-09-12 06:35:20'),
(330, 1, 'login', NULL, '2025-09-12 06:48:14'),
(331, 1, 'login', NULL, '2025-09-12 06:51:35'),
(332, 1, 'view_denylist', 'Viewed Pi-hole deny list', '2025-09-12 06:51:45'),
(333, 1, 'logout', NULL, '2025-09-12 06:52:04'),
(334, 1, 'logout', NULL, '2025-09-12 06:52:24'),
(336, 2, 'login', NULL, '2025-09-12 07:55:52'),
(337, 2, 'logout', NULL, '2025-09-12 07:58:20'),
(338, 2, 'login', NULL, '2025-09-12 07:58:23'),
(339, 2, 'logout', NULL, '2025-09-12 07:59:46');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `date` date NOT NULL,
  `important` tinyint(1) DEFAULT 0,
  `important_note` text DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `date`, `important`, `important_note`, `active`, `created_at`) VALUES
(1, 'General Meeting for All Seniors 2024 📢', 'Please proceed to the meeting hall on September 11, 2025 Tuesday, 10:30 AM to 2:00 PM of the afternoon🏛️', '2025-09-12', 1, 'Please do not miss this event. Thank You!', 1, '2025-09-12 06:30:20');

-- --------------------------------------------------------

--
-- Table structure for table `domains`
--

CREATE TABLE `domains` (
  `id` int(11) NOT NULL,
  `domain_name` varchar(255) NOT NULL,
  `added_by` int(11) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `domains`
--

INSERT INTO `domains` (`id`, `domain_name`, `added_by`, `status`, `created_at`) VALUES
(21, 'example.com', 1, 'active', '2025-09-10 06:54:01'),
(22, 'thgd.com', 1, 'active', '2025-09-10 06:54:01'),
(23, 'onlinejobs.ph', 1, 'active', '2025-09-11 05:36:19'),
(26, 'scholar.google.com', 1, 'active', '2025-09-11 10:25:50');

-- --------------------------------------------------------

--
-- Table structure for table `senior_citizens`
--

CREATE TABLE `senior_citizens` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `birthdate` date NOT NULL,
  `address` text NOT NULL,
  `emergency_contact` varchar(100) NOT NULL,
  `emergency_phone` varchar(20) NOT NULL,
  `medical_info` text DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `registered_by` int(11) NOT NULL,
  `registered_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `senior_citizens`
--

INSERT INTO `senior_citizens` (`id`, `first_name`, `last_name`, `email`, `phone`, `birthdate`, `address`, `emergency_contact`, `emergency_phone`, `medical_info`, `username`, `password`, `ip_address`, `registered_by`, `registered_at`) VALUES
(7, 'Adelina', 'Marcos', 'adelina@gmail.com', '09625387625', '1964-03-25', 'dasdasd asdasdasd asdasd', 'Adelina Marcos', '09625387625', 'None', 'adelina001', '12345', '192.168.1.169', 1, '2025-09-11 06:42:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','moderator','super-admin') DEFAULT 'moderator',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `role`, `created_at`) VALUES
(1, 'admin', '12345', 'admin@example.com', 'admin', '2025-09-08 08:12:32'),
(2, 'super-admin', '12345', 'admin@gmail.com', 'super-admin', '2025-09-10 03:39:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `domains`
--
ALTER TABLE `domains`
  ADD PRIMARY KEY (`id`),
  ADD KEY `added_by` (`added_by`);

--
-- Indexes for table `senior_citizens`
--
ALTER TABLE `senior_citizens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `registered_by` (`registered_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=340;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `domains`
--
ALTER TABLE `domains`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `senior_citizens`
--
ALTER TABLE `senior_citizens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `domains`
--
ALTER TABLE `domains`
  ADD CONSTRAINT `domains_ibfk_1` FOREIGN KEY (`added_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `senior_citizens`
--
ALTER TABLE `senior_citizens`
  ADD CONSTRAINT `senior_citizens_ibfk_1` FOREIGN KEY (`registered_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
