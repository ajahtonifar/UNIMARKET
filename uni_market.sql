-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 13, 2026 at 03:03 PM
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
-- Database: `uni_market`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Electronics & Gadgets', 'Phones, laptops, computers and other electronic devices', '2026-09-26 13:02:22'),
(2, 'Clothing/Fashion/Jewries', 'Clothes, shoes, bags and fashion accessories', '2026-09-26 13:02:22'),
(3, 'Books', 'Textbooks, novels, academic materials and study resources', '2026-09-26 13:02:22'),
(4, 'Food', 'Meals, snacks, drinks and other food products', '2026-09-26 13:02:22'),
(5, 'Housing', 'Rooms, apartments and student accommodation', '2026-09-26 13:02:22'),
(6, 'Services', 'Services offered by students and campus businesses', '2026-09-26 13:02:22'),
(7, 'Other', 'Products and services that do not fit another category', '2026-09-26 13:02:22'),
(8, 'House Cleaning', 'You can get any cleaning service like laundory and more house cleaning service.', '2026-09-26 13:07:39'),
(10, 'sport and fitness', '', '2026-10-01 00:42:04');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `product_id`, `message`, `created_at`, `is_read`) VALUES
(1, 4, 3, 8, 'how can i get thiS?', '2026-09-23 04:06:18', 1),
(2, 4, 3, 8, 'hello how do i get this?', '2026-09-25 08:15:06', 1),
(3, 3, 4, 8, 'what is your number', '2026-09-25 08:49:10', 1),
(4, 4, 3, 8, 'you mean whatsapp?', '2026-09-25 23:54:27', 0);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) NOT NULL,
  `condition_status` varchar(50) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `seller_id`, `name`, `description`, `price`, `category`, `condition_status`, `image`, `created_at`) VALUES
(9, 9, 'Executive Wooden Office / Study Desk', 'Features: Natural wood laminate/finish, 3 lockable side drawers (left), 1 center keyboard drawer, and 1 right-side lockable cabinet with lower compartment.   Condition: Clean, no visible damage.   Estimated Brand New Price: 110,000 – 140,000 FCFASuggested Selling Price: 65,000 – 85,000 FCFA (Bundle: ~75,000 FCFA)', 65000.00, 'Other', 'Good', '1790816752_set.jpg', '2026-10-01 01:05:52'),
(12, 13, 'laptop', 'hgduihs skjg', 12273.00, 'Electronics & Gadgets', 'Fair', '1791087579_laptop.jpg', '2026-10-04 04:19:39');

-- --------------------------------------------------------

--
-- Table structure for table `student_verifications`
--

CREATE TABLE `student_verifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `university_name` varchar(150) NOT NULL,
  `student_id` varchar(100) NOT NULL,
  `student_email` varchar(150) NOT NULL,
  `verification_status` varchar(30) NOT NULL DEFAULT 'pending',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_verifications`
--

INSERT INTO `student_verifications` (`id`, `user_id`, `university_name`, `student_id`, `student_email`, `verification_status`, `submitted_at`) VALUES
(3, 9, 'HIMS', '12345', 'admin@gmail.com', 'verified', '2026-10-01 00:26:59'),
(7, 13, 'hims', '11232', 'student1@gmail.com', 'pending', '2026-10-04 04:18:50'),
(8, 14, 'HIMS', '5644', 'marrk@gmail.com', 'pending', '2026-10-04 05:08:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(20) NOT NULL DEFAULT 'student'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `created_at`, `role`) VALUES
(9, 'admin', 'admin@gmail.com', '$2y$10$YUTrKbEaDq2Nvj8r.tSlTuBDKFMYBCQbcAJEhBKN2.bUym9oSE9eq', '654543435', '2026-10-01 00:26:59', 'admin'),
(13, 'student1', 'student1@gmail.com', '$2y$10$UcVe0mAXd2vk4zgRXZPTR.U.qEcOBoI5BvbHEsi.zpYPnBr1kgsgy', '', '2026-10-04 04:18:50', 'student'),
(14, 'marrk', 'marrk@gmail.com', '$2y$10$1sR0YDZe2FjAs5oUI3f1oOa/.m1Vdg0Zq3FDswC0Z81T.2knZw3q6', '', '2026-10-04 05:08:03', 'student');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_verifications`
--
ALTER TABLE `student_verifications`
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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `student_verifications`
--
ALTER TABLE `student_verifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
