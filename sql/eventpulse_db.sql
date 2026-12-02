-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 09:21 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `eventpulse_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE `event` (
  `event_id` int(11) NOT NULL,
  `organizer_id` int(11) NOT NULL,
  `venue_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `category` varchar(60) NOT NULL DEFAULT 'Featured Event',
  `description` text DEFAULT NULL,
  `date_time` datetime NOT NULL,
  `capacity` int(11) NOT NULL,
  `is_archived` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`event_id`, `organizer_id`, `venue_id`, `title`, `category`, `description`, `date_time`, `capacity`, `is_archived`) VALUES
(1, 1, 1, 'National Tech & AI Summit 2027', 'Featured Event', 'A full-day keynote and hands-on workshop gathering software engineers, founders, and researchers to explore applied AI systems, cloud infrastructure, and digital transformation across the Philippines.', '2027-04-15 09:00:00', 5000, 0),
(2, 1, 2, 'Philippine Academic Research Conferencess', 'Featured Event', 'An annual multidisciplinary symposium bringing together university faculty, student researchers, and industry panelists from Mindanao and nationwide to present peer-reviewed studies and innovation showcases.', '2027-05-20 10:00:00', 4500, 0),
(3, 2, 4, 'TechnoFair 2027', 'Featured Event', 'Annual student and industry tech showcase featuring robotics demos, software exhibits, and hands-on workshops at Holy Cross of Davao College. Located along Sta. Ana Avenue in Barangay 24-C, Davao City.', '2027-03-18 09:00:00', 1000, 0),
(4, 3, 5, 'Davao Creative & Startup Pitch 2027', 'Featured Event', 'Regional pitch competition and creative founder meetup connecting Mindanao startups, designers, and mentors at Abreeza Ayala Malls along J.P. Laurel Avenue in Bajada, Davao City.', '2027-01-14 13:00:00', 600, 0);

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL,
  `ticket_type_id` int(11) NOT NULL,
  `payment_date` timestamp NULL DEFAULT current_timestamp(),
  `payment_method` varchar(50) NOT NULL,
  `payment_status` enum('pending','completed','failed','cancelled') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`payment_id`, `registration_id`, `ticket_type_id`, `payment_date`, `payment_method`, `payment_status`) VALUES
(1, 1, 6, '2026-12-01 10:14:21', 'PayPal', 'completed'),
(2, 2, 2, '2026-12-01 10:26:16', 'GCash', 'cancelled'),
(3, 3, 5, '2026-12-01 10:34:03', 'Credit Card', 'completed'),
(4, 4, 1, '2026-12-01 10:34:17', 'Free Claim', 'completed'),
(5, 5, 7, '2026-12-01 10:34:24', 'Free Claim', 'completed'),
(6, 6, 3, '2026-12-02 14:33:57', 'GCash', 'completed'),
(7, 7, 7, '2026-12-02 16:14:30', 'Free Claim', 'cancelled'),
(8, 8, 10, '2026-12-02 16:14:43', 'GCash', 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `registration_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ticket_type_id` int(11) NOT NULL,
  `registration_date` timestamp NULL DEFAULT current_timestamp(),
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `total_amount` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`registration_id`, `user_id`, `ticket_type_id`, `registration_date`, `status`, `total_amount`) VALUES
(1, 2, 6, '2026-12-01 10:14:21', 'confirmed', 1500.00),
(2, 2, 2, '2026-12-01 10:26:16', 'cancelled', 750.00),
(3, 3, 5, '2026-12-01 10:34:03', 'confirmed', 500.00),
(4, 3, 1, '2026-12-01 10:34:17', 'confirmed', 0.00),
(5, 3, 7, '2026-12-01 10:34:24', 'confirmed', 0.00),
(6, 2, 3, '2026-12-02 14:33:57', 'confirmed', 2500.00),
(7, 2, 7, '2026-12-02 16:14:30', 'cancelled', 0.00),
(8, 2, 10, '2026-12-02 16:14:43', 'confirmed', 500.00);

-- --------------------------------------------------------

--
-- Table structure for table `ticket_type`
--

CREATE TABLE `ticket_type` (
  `ticket_type_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total_quantity` int(11) NOT NULL,
  `available_quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ticket_type`
--

INSERT INTO `ticket_type` (`ticket_type_id`, `event_id`, `name`, `price`, `total_quantity`, `available_quantity`) VALUES
(1, 1, 'Free Admission', 0.00, 2000, 1999),
(2, 1, 'Standard General', 750.00, 2500, 2500),
(3, 1, 'VIP', 2500.00, 500, 499),
(4, 2, 'Free Admission', 0.00, 2500, 2500),
(5, 2, 'Standard General', 500.00, 1600, 1599),
(6, 2, 'VIP', 1500.00, 400, 399),
(7, 3, 'Free Admission', 0.00, 900, 899),
(8, 3, 'VIP', 400.00, 100, 100),
(9, 4, 'Free Admission', 0.00, 100, 100),
(10, 4, 'Standard General', 500.00, 400, 399),
(11, 4, 'VIP', 1000.00, 100, 100);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `is_banned` tinyint(1) NOT NULL DEFAULT 0,
  `banned_reason` varchar(255) DEFAULT NULL,
  `create_at` timestamp NULL DEFAULT current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `first_name`, `last_name`, `email`, `password_hash`, `phone_number`, `role`, `is_banned`, `banned_reason`, `create_at`, `reset_token`, `reset_expires`) VALUES
(1, 'Raiko', 'Estrada', 'jones.estrada3@gmail.com', '$2y$12$ZeE0LT6xov5uM3uqDiWynuKjWHdnKfeZn4mZCgeC7FPrJReabPyRq', '09649828480', 'admin', 0, NULL, '2026-12-01 08:41:33', NULL, NULL),
(2, 'Gavin', 'Cruz', 'gavin.112825@gmail.com', '$2y$12$PpFjjooLVSiQHHtGZBq3Z.5AzQyZcuKu53ZLhFqnyGbz6TY6LROEC', '09172897654', 'user', 0, NULL, '2026-12-01 09:04:33', NULL, NULL),
(3, 'Kerwin', 'Noja', 'raikorainerjones.estrada@hcdc.edu.ph', '$2y$12$FtgtdIczeh5/J/Qsfrt7fe1bTRMWphpNWlFUY11dHecPb0dL0pT62', '09875194371', 'user', 0, NULL, '2026-12-01 09:27:55', '739999f2288b68800514f3efb6c5ee62bb4f49e2edb362176ca17ba7b9ee3a09', '2026-12-02 18:02:44');

-- --------------------------------------------------------

--
-- Table structure for table `venue`
--

CREATE TABLE `venue` (
  `venue_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `capacity` int(11) NOT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `venue`
--

INSERT INTO `venue` (`venue_id`, `name`, `address`, `latitude`, `longitude`, `capacity`, `contact_number`, `is_active`) VALUES
(1, 'SMX Convention Center Manila', 'Seashell Lane, Mall of Asia Complex, Pasay City 1300, Philippines', 14.5318400, 120.9813100, 5000, '+63 917 552 5667', 1),
(2, 'SMX Convention Center Davao', '3rd Level, SM Lanang Premier, J.P. Laurel Avenue, Lanang, Davao City 8000, Philippines', 7.0987200, 125.6305600, 4745, '+63 917 552 5667', 1),
(3, 'SMX Convention Center Clark', 'SM City Clark Complex, M.A. Roxas Highway, Clark, Brgy. Dau, Mabalacat City, Pampanga 2010, Philippines', 15.1683400, 120.5798500, 3000, '+63 917 149 7592', 0),
(4, 'Holy Cross of Davao College', 'ta. Ana Avenue, Barangay 24-C, Davao City, Davao del Sur (7.07745, 125.61619)', 7.0774500, 125.6161900, 1000, NULL, 1),
(5, 'Abreeza Ayala Malls', 'J.P. Laurel Avenue, Bajada, Davao City, Davao del Sur (7.0906, 125.6114)', 7.0906111, 125.6113889, 600, NULL, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `event`
--
ALTER TABLE `event`
  ADD PRIMARY KEY (`event_id`),
  ADD KEY `organizer_id` (`organizer_id`),
  ADD KEY `venue_id` (`venue_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `registration_id` (`registration_id`),
  ADD KEY `ticket_type_id` (`ticket_type_id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`registration_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `ticket_type_id` (`ticket_type_id`);

--
-- Indexes for table `ticket_type`
--
ALTER TABLE `ticket_type`
  ADD PRIMARY KEY (`ticket_type_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `venue`
--
ALTER TABLE `venue`
  ADD PRIMARY KEY (`venue_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `event`
--
ALTER TABLE `event`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `registration_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ticket_type`
--
ALTER TABLE `ticket_type`
  MODIFY `ticket_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `venue`
--
ALTER TABLE `venue`
  MODIFY `venue_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `event`
--
ALTER TABLE `event`
  ADD CONSTRAINT `event_ibfk_1` FOREIGN KEY (`organizer_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_ibfk_2` FOREIGN KEY (`venue_id`) REFERENCES `venue` (`venue_id`) ON DELETE CASCADE;

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`registration_id`) REFERENCES `registration` (`registration_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payment_ibfk_2` FOREIGN KEY (`ticket_type_id`) REFERENCES `ticket_type` (`ticket_type_id`) ON DELETE CASCADE;

--
-- Constraints for table `registration`
--
ALTER TABLE `registration`
  ADD CONSTRAINT `registration_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registration_ibfk_2` FOREIGN KEY (`ticket_type_id`) REFERENCES `ticket_type` (`ticket_type_id`) ON DELETE CASCADE;

--
-- Constraints for table `ticket_type`
--
ALTER TABLE `ticket_type`
  ADD CONSTRAINT `ticket_type_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `event` (`event_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
