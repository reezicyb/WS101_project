-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 10, 2026 at 08:47 AM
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
  `description` text DEFAULT NULL,
  `date_time` datetime NOT NULL,
  `capacity` int(11) NOT NULL,
  `is_archived` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`event_id`, `organizer_id`, `venue_id`, `title`, `description`, `date_time`, `capacity`, `is_archived`) VALUES
(1, 2, 1, 'PBB Audition', 'Are you skilled at crying dramatically over ruined task budget? Do you possess the rare ability to turn a simple rice-cooking mishap into a national tragedy? Pinoy Big Brother is looking for individuals who can live under 50 camera lenses without accidentally breaking character.', '2026-11-14 10:00:00', 320, 1),
(2, 1, 2, 'National Tech & AI Summit 2027', 'A premier national conference bringing together developers, educators, and enterprise leaders to discuss artificial intelligence, cybersecurity, and cloud architecture innovations in the Philippines.', '2027-04-15 09:00:00', 5000, 0),
(3, 1, 3, 'Philippine Academic Research Conference', 'An interdisciplinary academic symposium featuring paper presentations, keynote speakers, and collaborative workshops across engineering, computer science, and business management disciplines.', '2027-05-20 10:00:00', 4000, 0);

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
(1, 1, 3, '2026-11-07 05:44:59', 'GCash', 'completed'),
(2, 2, 5, '2026-11-07 05:45:52', 'Free Claim', 'cancelled'),
(3, 3, 5, '2026-11-10 07:23:24', 'Free Claim', 'completed'),
(4, 4, 4, '2026-11-10 07:23:36', 'PayPal', 'completed'),
(5, 5, 5, '2026-11-10 07:41:26', 'Free Claim', 'completed');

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
(1, 2, 3, '2026-11-07 05:44:59', 'confirmed', 750.00),
(2, 2, 5, '2026-11-07 05:45:52', 'cancelled', 0.00),
(3, 3, 5, '2026-11-10 07:23:24', 'confirmed', 0.00),
(4, 3, 4, '2026-11-10 07:23:36', 'confirmed', 2500.00),
(5, 2, 5, '2026-11-10 07:41:26', 'confirmed', 0.00);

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
(1, 1, 'General Admission', 29.99, 300, 300),
(2, 1, 'VIP Pass', 99.99, 20, 20),
(3, 2, 'General Admission', 750.00, 4000, 3999),
(4, 2, 'VIP Access', 2500.00, 1000, 999),
(5, 3, 'Student Delegate', 0.00, 2500, 2498),
(6, 3, 'Professional Delegate', 1200.00, 1500, 1500);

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
  `create_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `first_name`, `last_name`, `email`, `password_hash`, `phone_number`, `role`, `create_at`) VALUES
(1, 'Admin', 'Admin', 'admin@eventpulse.com', '$2y$12$V9X8qL9q5Z3xYw1vU8tU7eK0FjH1g2F3d4S5a6Z7x8C9v0B1n2M3K', '0000000000', 'admin', '2026-11-07 01:09:57'),
(2, 'Jeo', 'Long', 'JeoLong0@gmail.com', '$2y$12$kgFEsGIdjvudLdsTy5YfyuXmMjH1Aq77KAwhwMZlcG4NBIc4Z3Xq.', '12345678900', 'user', '2026-11-07 01:16:26'),
(3, 'Mar Neil', 'Jardenico', 'Marneil123@gmail.com', '$2y$12$YthpjH3XyQwVnOZ4VRTeVukKcj98Z2wb.R.ed.Dtw8VkdU2WboN.u', '09172897654', 'user', '2026-11-10 06:54:33');

-- --------------------------------------------------------

--
-- Table structure for table `venue`
--

CREATE TABLE `venue` (
  `venue_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `capacity` int(11) NOT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `venue`
--

INSERT INTO `venue` (`venue_id`, `name`, `address`, `capacity`, `contact_number`, `is_active`) VALUES
(1, 'Bahay ni Kuya', 'Buhangin Milan', 200, '12341231234', 0),
(2, 'SMX Convention Center Manila', 'Seashell Lane, Mall of Asia Complex, Pasay City, Metro Manila', 18000, '(02) 8556-8888', 1),
(3, 'SMX Convention Center Davao', '3rd Level, SM Lanang Premier, J.P. Laurel Ave, Davao City', 5000, '(082) 285-1000', 1),
(4, 'Waterfront Cebu City Hotel & Casino', '1 Salinas Drive, Lahug, Cebu City, Cebu', 4000, '(032) 232-6888', 1);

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
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `registration_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ticket_type`
--
ALTER TABLE `ticket_type`
  MODIFY `ticket_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `venue`
--
ALTER TABLE `venue`
  MODIFY `venue_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
