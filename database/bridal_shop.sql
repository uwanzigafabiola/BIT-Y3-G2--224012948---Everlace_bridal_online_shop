-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2026 at 06:40 AM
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
-- Database: `bridal_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `dresses`
--

CREATE TABLE `dresses` (
  `dress_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `size` varchar(10) NOT NULL,
  `color` varchar(40) NOT NULL,
  `rental_price` decimal(10,2) NOT NULL,
  `available` tinyint(1) NOT NULL DEFAULT 1,
  `description` varchar(500) DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL
) ;

--
-- Dumping data for table `dresses`
--

INSERT INTO `dresses` (`dress_id`, `name`, `size`, `color`, `rental_price`, `available`, `description`, `image`) VALUES
(1, 'Ivory Lace A-Line', 'M', 'Ivory', 45000.00, 0, 'Soft lace bodice with an A-line skirt and a short train.', '957b7ec03504378cdda386f83e4f0d74.jpg'),
(2, 'Classic Ball Gown', 'L', 'White', 60000.00, 1, 'Full skirt, fitted corset back, ideal for a formal church wedding.', '8ac3d16d6c2d75336aecdf24f14b3df6.jpg'),
(3, 'Satin Mermaid', 'S', 'Champagne', 55000.00, 1, 'Fitted satin gown that flares at the knee.', '6aaa5fff871973e813bfe33ee310bb3f.jpg'),
(4, 'Chiffon Beach Dress', 'M', 'orange', 35000.00, 1, 'Light and flowing, perfect for outdoor ceremonies.', '42bef193c0aa13891ccbff0ed97be8e4.jpg'),
(5, 'Vintage Sleeve Gown', 'XL', 'Ivory', 50000.00, 1, 'Long lace sleeves with a high neckline.', '0b833367814c1488725ba0cb9d112403.jpg'),
(6, 'Blush Tulle Princess', 'L', 'Blush Fabiola', 48000.00, 1, 'Layered tulle skirt with a sparkling waist band.', '4fefdf5ea49ddf06cac265d4b337859f.jpg'),
(7, 'Minimalist Crepe Gown', 'L', 'White', 40000.00, 0, 'Clean lines, no embellishment. Currently in alteration.', '9dd571db095ebf1d582f85c1821e9f09.jpg'),
(8, 'Embroidered Boho Dress', 'M', 'Cream', 42000.00, 1, 'Hand-embroidered flowers on a relaxed silhouette.', '337825ce5bccdbbd78ff5ac9bedf1224.jpg'),
(9, 'Minimalist Crepe Gown', 'M', 'Blush', 120000.00, 1, 'Fabric materials', '5f8b9ec93eafb70a1a35cf5616b3b885.jpg'),
(10, 'Blush Tulle Princess', 'XXL', 'White', 123200.00, 1, NULL, '42d941fda07b81d4d43a4661c5f9b3e7.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `fittings`
--

CREATE TABLE `fittings` (
  `fitting_id` int(10) UNSIGNED NOT NULL,
  `rental_id` int(10) UNSIGNED NOT NULL,
  `fitting_date` datetime NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `completed` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fittings`
--

INSERT INTO `fittings` (`fitting_id`, `rental_id`, `fitting_date`, `notes`, `completed`) VALUES
(1, 1, '2026-12-20 10:00:00', 'First fitting, check hem length', 0),
(2, 1, '2027-01-05 14:30:00', 'Final adjustments', 0),
(3, 2, '2027-01-25 09:00:00', 'Measurements and alteration plan', 0),
(4, 3, '2026-11-10 11:00:00', 'Completed before wedding', 1),
(5, 6, '2026-12-12 03:08:00', NULL, 1),
(6, 7, '2026-12-12 03:13:00', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `rentals`
--

CREATE TABLE `rentals` (
  `rental_id` int(10) UNSIGNED NOT NULL,
  `dress_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','confirmed','active','returned','cancelled') NOT NULL DEFAULT 'pending'
) ;

--
-- Dumping data for table `rentals`
--

INSERT INTO `rentals` (`rental_id`, `dress_id`, `customer_id`, `start_date`, `end_date`, `total`, `status`) VALUES
(1, 1, 2, '2027-01-10', '2027-01-12', 135000.00, 'confirmed'),
(2, 2, 3, '2027-02-05', '2027-02-06', 120000.00, 'confirmed'),
(3, 3, 4, '2026-11-20', '2026-11-22', 165000.00, 'returned'),
(4, 4, 2, '2027-03-14', '2027-03-14', 35000.00, 'confirmed'),
(5, 3, 2, '2026-12-06', '2026-12-31', 1430000.00, 'confirmed'),
(6, 6, 5, '2026-12-06', '2026-12-12', 336000.00, 'confirmed'),
(7, 5, 8, '2026-12-12', '2027-01-09', 1450000.00, 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@bridalshop.rw', '$2y$10$pkX07PUj7qqC9uII9XTmLuzFzdOCQlNxIQSlgnf.o/c5hwRHddV.C', 'admin', '2026-12-06 07:42:50'),
(2, 'aline', 'aline@example.com', '$2y$10$E48XJQNmjj0.BOUPKea55e2Uj8f1r4KGFGw8RDx6noM7UPojNnHDC', 'customer', '2026-12-06 07:42:50'),
(3, 'grace', 'grace@example.com', '$2y$10$E48XJQNmjj0.BOUPKea55e2Uj8f1r4KGFGw8RDx6noM7UPojNnHDC', 'customer', '2026-12-06 07:42:50'),
(4, 'diane', 'diane@example.com', '$2y$10$E48XJQNmjj0.BOUPKea55e2Uj8f1r4KGFGw8RDx6noM7UPojNnHDC', 'customer', '2026-12-06 07:42:50'),
(5, 'Uwanziga', 'uwanziga@gmail.com', '$2y$12$XzjShpfL6gM0HMcW23XB0ukJNM3Dn9SsmJ4EIXkMiZ9WomcchuiPS', 'customer', '2026-12-06 09:14:11'),
(6, 'keke', 'Kelia@gmail.com', '$2y$12$g1pMY6mcW0yJ175.1g4X7ehPWNdXHb.NmGQJ6.1mRZL6Y/LhpcVva', 'customer', '2026-12-11 15:08:16'),
(7, 'john', 'john@gmail.com', '$2y$12$q0sIFNUrO9QmULkw7H/92.m6TggYGgEeqJojxIvUpBxAutZrT4Y7S', 'customer', '2026-12-12 01:04:13'),
(8, 'Eric', 'eric@gmail.com', '$2y$12$Aj9B4/HTnmS5cOUuQ/C2R.qSaqiMgYv6WCZREEDnTDV92Krv5NfcC', 'customer', '2026-12-12 01:12:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dresses`
--
ALTER TABLE `dresses`
  ADD PRIMARY KEY (`dress_id`),
  ADD KEY `idx_dresses_search` (`name`,`color`,`size`);

--
-- Indexes for table `fittings`
--
ALTER TABLE `fittings`
  ADD PRIMARY KEY (`fitting_id`),
  ADD KEY `idx_fittings_rental` (`rental_id`);

--
-- Indexes for table `rentals`
--
ALTER TABLE `rentals`
  ADD PRIMARY KEY (`rental_id`),
  ADD KEY `idx_rentals_dress` (`dress_id`),
  ADD KEY `idx_rentals_customer` (`customer_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_users_username` (`username`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dresses`
--
ALTER TABLE `dresses`
  MODIFY `dress_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fittings`
--
ALTER TABLE `fittings`
  MODIFY `fitting_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rentals`
--
ALTER TABLE `rentals`
  MODIFY `rental_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `fittings`
--
ALTER TABLE `fittings`
  ADD CONSTRAINT `fk_fittings_rental` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`rental_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `rentals`
--
ALTER TABLE `rentals`
  ADD CONSTRAINT `fk_rentals_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rentals_dress` FOREIGN KEY (`dress_id`) REFERENCES `dresses` (`dress_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
