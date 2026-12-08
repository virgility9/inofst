-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 10, 2025 at 07:44 AM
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
-- Database: `inventory_of_stacks`
--

-- --------------------------------------------------------

--
-- Table structure for table `archive`
--

CREATE TABLE `archive` (
  `id` int(11) NOT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `item_type` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `archived_at` datetime DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'active',
  `delete_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `archive`
--

INSERT INTO `archive` (`id`, `item_name`, `item_type`, `quantity`, `price`, `image_path`, `archived_at`, `status`, `delete_at`) VALUES
(11, 'Piattos', 'Food', 12, 12.00, 'uploads/pol.jpg', '2025-04-07 20:36:53', 'deleted', NULL),
(12, 'Pringles', 'Food', 12, 12.00, 'uploads/pringles-original-158g-857233.jpg', '2025-04-07 20:37:23', 'active', NULL),
(14, 'C2 Red', 'Beverage', 12, 12.00, 'uploads/C2-Apple-355mL.webp', '2025-04-07 20:45:02', 'deleted', NULL),
(15, 'Pasayan', 'Food', 12, 12.00, 'uploads/squidward.webp', '2025-04-07 20:45:05', 'deleted', NULL),
(16, 'Cisco SS', 'Not Edible', 12, 12.00, 'uploads/21.11.2024_20.44.14_REC.png', '2025-04-07 20:45:33', 'deleted', NULL),
(17, 'Oreo', 'Food', 12, 12.00, 'uploads/oreo.jpg', '2025-04-08 00:11:21', 'deleted', NULL),
(18, 'Crab', 'Food', 12, 12.00, 'uploads/crab.jpg', '2025-04-08 00:40:31', 'deleted', NULL),
(28, 'Bullet', 'Not Edible', 12, 12.00, 'uploads/bullet.jpg', '2025-04-28 01:17:03', 'active', NULL),
(29, 'c2', 'Beverage', 1, 1.00, 'uploads/C2-Apple-355mL.webp', '2025-05-10 13:40:19', 'deleted', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `item_name` varchar(10) NOT NULL,
  `item_type` varchar(50) NOT NULL,
  `quantity` int(11) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL CHECK (`price` <= 99999)
) ;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `item_name`, `item_type`, `quantity`, `image_path`, `price`) VALUES
(90, 'Milo', 'Beverage', 1, 'uploads/milo.jpg', 1.00),
(91, 'GTA Car', 'Not Edible', 12, 'uploads/cheetah.jpg', 12.00),
(92, 'Alcohol', 'Sanitary', 2, 'uploads/alcohol.jpg.webp', 12.00),
(93, 'Ovaltine', 'Beverage', 12, 'uploads/SM10371482-1.jpg', 12.00),
(94, 'Spam', 'Food', 7, 'uploads/SPAM-can.webp', 12.00),
(95, 'Lamborghin', 'Not Edible', 112, 'uploads/2023_Lamborghini_Aventador_Ultimae.jpg', 12.00),
(96, 'Trust Cond', 'Sanitary', 12, 'uploads/new_trust_natural_1080x1080_5a16f1d2-2d0c-4988-bb5d-7cc917555d89_1024x1024.png', 12.00),
(97, 'Quickie Yu', 'Food', 12, 'uploads/2004860235-1.png', 12.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` varchar(50) DEFAULT NULL,
  `bday` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `gender`, `bday`, `created_at`, `role`) VALUES
(34, 'nin@gmail.com', '', '$2y$10$RiBWsMnIHv3dUJDwv2LS8useFK2LxqZLxihFAmBbrHqUbiG4BzZ8G', 'Male', '2025-05-05', '2025-05-05 02:40:51', 'admin'),
(35, 'nin2@gmail.com', '', '$2y$10$BhZmiJqWQOEKCUmnXvuDjegE28aTdm4VdKyVbnyRqibj.lBe2GuCu', 'Male', '2025-05-05', '2025-05-05 02:41:48', 'user'),
(36, 'admin1@gmail.com', '', '$2y$10$a2m997CFtvyOxLCa3mUAO.CCDsya7vwJCIUsSO.oTBybQ1wgEAyjC', 'Male', '2025-05-08', '2025-05-07 16:56:36', 'admin'),
(37, 'user01@gmail.com', '', '$2y$10$8t5/yfuZjXZQbjT/9c69oeIL91WGHDn0wDnHG4KHZAs9sOylXDvty', 'Male', '2025-05-08', '2025-05-07 17:01:42', 'user'),
(38, 'nin8@gmail.com', '', '$2y$10$OyU4m1D240rx8w/APmunQuzfICxvYbRParWd2uOFpBuN5eXFXKhHW', 'Male', '2025-05-10', '2025-05-10 05:34:04', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `user_activity`
--

CREATE TABLE `user_activity` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `activity_type` enum('Registered','Logged In','Logged out') DEFAULT NULL,
  `activity_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_activity`
--

INSERT INTO `user_activity` (`id`, `username`, `activity_type`, `activity_time`) VALUES
(166, 'nin@gmail.com', 'Registered', '2025-05-05 09:55:10'),
(167, 'nin@gmail.com', 'Logged In', '2025-05-05 09:55:48'),
(168, 'nin@gmail.com', 'Logged out', '2025-05-05 09:59:06'),
(169, 'nin@gmail.com', 'Registered', '2025-05-05 10:34:16'),
(170, 'nin@gmail.com', 'Registered', '2025-05-05 10:39:21'),
(171, 'nin@gmail.com', 'Registered', '2025-05-05 10:40:51'),
(172, 'nin@gmail.com', 'Logged In', '2025-05-05 10:41:08'),
(173, 'nin2@gmail.com', 'Registered', '2025-05-05 10:41:48'),
(174, 'nin2@gmail.com', 'Logged In', '2025-05-05 10:41:56'),
(175, 'nin2@gmail.com', 'Logged out', '2025-05-05 10:47:06'),
(176, 'nin@gmail.com', 'Logged In', '2025-05-05 10:47:14'),
(177, 'nin@gmail.com', 'Logged In', '2025-05-05 15:06:22'),
(178, 'nin@gmail.com', 'Logged In', '2025-05-05 15:07:57'),
(179, 'nin@gmail.com', 'Logged In', '2025-05-05 15:08:47'),
(180, 'nin2@gmail.com', 'Logged In', '2025-05-05 15:12:35'),
(181, 'admin1@gmail.com', 'Registered', '2025-05-08 00:56:36'),
(182, 'user01@gmail.com', 'Registered', '2025-05-08 01:01:42'),
(183, 'user01@gmail.com', 'Logged In', '2025-05-08 01:01:58'),
(184, 'user01@gmail.com', 'Logged out', '2025-05-08 01:04:35'),
(185, 'admin1@gmail.com', 'Logged In', '2025-05-08 01:04:47'),
(186, 'admin1@gmail.com', 'Logged In', '2025-05-08 02:07:43'),
(187, 'admin1@gmail.com', 'Logged In', '2025-05-08 02:07:56'),
(188, 'admin1@gmail.com', 'Logged out', '2025-05-08 02:10:42'),
(189, 'admin1@gmail.com', 'Logged In', '2025-05-08 02:11:03'),
(190, 'admin1@gmail.com', 'Logged out', '2025-05-08 02:14:43'),
(191, 'admin1@gmail.com', 'Logged In', '2025-05-08 02:16:06'),
(192, 'admin1@gmail.com', 'Logged out', '2025-05-08 09:01:49'),
(193, 'admin1@gmail.com', 'Logged In', '2025-05-08 09:05:39'),
(194, 'admin1@gmail.com', 'Logged out', '2025-05-08 09:05:41'),
(195, 'admin1@gmail.com', 'Logged In', '2025-05-08 09:06:50'),
(196, 'admin1@gmail.com', 'Logged out', '2025-05-08 09:06:52'),
(197, 'admin1@gmail.com', 'Logged In', '2025-05-08 09:07:03'),
(198, 'admin1@gmail.com', 'Logged out', '2025-05-08 09:07:42'),
(199, 'admin1@gmail.com', 'Logged In', '2025-05-08 09:07:49'),
(200, 'admin1@gmail.com', 'Logged out', '2025-05-08 11:04:13'),
(201, 'admin1@gmail.com', 'Logged In', '2025-05-08 15:22:16'),
(202, 'admin1@gmail.com', 'Logged out', '2025-05-08 15:27:04'),
(203, 'user01@gmail.com', 'Logged In', '2025-05-08 15:27:11'),
(204, 'user01@gmail.com', 'Logged out', '2025-05-08 15:28:37'),
(205, 'admin1@gmail.com', 'Logged In', '2025-05-08 15:28:45'),
(206, 'admin1@gmail.com', 'Logged out', '2025-05-08 15:29:24'),
(207, 'nin@gmail.com', 'Logged In', '2025-05-10 11:05:42'),
(208, 'nin@gmail.com', 'Logged In', '2025-05-10 13:30:27'),
(209, 'nin@gmail.com', 'Logged out', '2025-05-10 13:30:39'),
(210, 'nin8@gmail.com', 'Registered', '2025-05-10 13:34:04'),
(211, 'nin@gmail.com', 'Logged In', '2025-05-10 13:34:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `archive`
--
ALTER TABLE `archive`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_inventory_item_name` (`item_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_activity`
--
ALTER TABLE `user_activity`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `archive`
--
ALTER TABLE `archive`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `user_activity`
--
ALTER TABLE `user_activity`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=212;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
