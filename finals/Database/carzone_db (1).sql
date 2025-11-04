-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 27, 2025 at 04:15 PM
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
-- Database: `carzone_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `car`
--

CREATE TABLE `car` (
  `carId` int(11) NOT NULL,
  `sellerId` int(11) NOT NULL,
  `carModel` varchar(45) NOT NULL,
  `brand` varchar(45) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `status` enum('available','sold') DEFAULT 'available',
  `description` text DEFAULT NULL,
  `datePosted` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `buyer_name` varchar(100) DEFAULT NULL,
  `buyer_email` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `reply` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `car_id`, `seller_id`, `buyer_id`, `buyer_name`, `buyer_email`, `message`, `reply`) VALUES
(1, 1, 1, 3, 'John Cruz', 'johncruz@gmail.com', 'Hi! Is the Toyota Vios still available?', 'Yes, it’s still available.'),
(2, 1, 1, 3, 'John Cruz', 'johncruz@gmail.com', 'Can I check the car this weekend?', 'Sure, we can schedule on Saturday.'),
(3, 2, 2, 4, 'Maria Santos', 'mariasantos@gmail.com', 'Hi, I’m interested in your Honda Civic.', 'Hello! Yes, the Civic is still for sale.'),
(4, 2, 2, 4, 'Maria Santos', 'mariasantos@gmail.com', 'Can you tell me the mileage?', 'It has 45,000 km on it.');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `orderId` int(11) NOT NULL,
  `carId` int(11) NOT NULL,
  `buyerId` int(11) NOT NULL,
  `orderDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_activity`
--

CREATE TABLE `system_activity` (
  `activityId` int(11) NOT NULL,
  `manageUsers` varchar(60) DEFAULT NULL,
  `manageCarListings` varchar(60) DEFAULT NULL,
  `manageSettings` varchar(45) DEFAULT NULL,
  `approveUserAccounts` varchar(45) DEFAULT NULL,
  `manageReports` varchar(45) DEFAULT NULL,
  `manageTransactions` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_activity`
--

INSERT INTO `system_activity` (`activityId`, `manageUsers`, `manageCarListings`, `manageSettings`, `approveUserAccounts`, `manageReports`, `manageTransactions`) VALUES
(1, 'Add/Delete Users', 'Approve Listings', 'Update Site Config', 'Approve Seller', 'Generate Sales Report', 'Approve Payments'),
(2, 'Suspend Users', 'Remove Listings', 'Reset Passwords', 'Reject Seller', 'Buyer Report', 'Refund Transaction');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userId` int(11) NOT NULL,
  `firstName` varchar(50) NOT NULL,
  `middleName` varchar(50) DEFAULT NULL,
  `lastName` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','seller','buyer') NOT NULL,
  `contactNumber` varchar(20) DEFAULT NULL,
  `address` varchar(150) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `dateCreated` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userId`, `firstName`, `middleName`, `lastName`, `email`, `password`, `role`, `contactNumber`, `address`, `status`, `dateCreated`) VALUES
(4, 'John Leonard', 'santos', 'Abao', 'abao@gmail.com', '$2y$10$wcH87GacxZpa81PNTACAj.a0C5gRtKlIGRTust/Aee049xRFsN1kG', 'seller', '09120248145', 'Baruyan', 'active', '2025-10-25 17:41:51'),
(5, 'Fred', 'Claveria', 'Gallano', 'fred@gmail.com', '$2y$10$mG.yH8fVM2bRqZNsuIQO7.BDNy/iVU.I1iVCr3CdLPLMR3xPah2SW', 'admin', '09162691907', 'Managpi', 'active', '2025-10-25 22:34:49'),
(6, 'Jonas', 'Santos', 'Canros', 'jonas@gmail.com', '$2y$10$TbDAEWrfHHdVzTwKQAezbuTfGYbSlEVYSk1sMpHjoORj9D2u1xGpG', 'seller', '09353365166', 'Masipit', 'active', '2025-10-25 22:52:19'),
(7, 'Rhaingine Gail', 'Lapira', 'Junio', 'gail@gmail.com', '$2y$10$7EejMdSS1ngAO2fJ5ZfO2uwgCLQlysrv0Yc5L2rtki7k1YEW1uyDq', 'admin', '09128775965', 'Salong', 'active', '2025-10-26 00:19:44'),
(8, 'Luis', 'Adam', 'Dela Cruz', 'luis@gmail.com', '$2y$10$F8X/.7jXX8Y6OZYH24LrV.XAXA6jlbrOXWiB1KYg3JtK3d/5OfNAy', 'seller', '09162691907', 'Guinobatan', 'active', '2025-10-26 00:58:37'),
(9, 'Jerevin', 'Rod', 'Rodelas', 'rod@gmail.com', '$2y$10$kO5mFlWXGz1nMHBS9ao7Tu4msiX9l7nyK2T1VbUxtkMc/VTt/2p2i', 'buyer', '09123456789', 'Canubing', 'active', '2025-10-26 19:03:09'),
(10, 'Lorilie', 'Laureo', 'Santos', 'lorie@gmail.com', '$2y$10$j7wqFqeA66pnFFPx6qs.s.LZf3LpCt9SRZfkAQKfewvth2rIn8Jaq', 'seller', '09353365166', 'Baruyan', 'active', '2025-10-26 19:16:35'),
(11, 'Levie', 'Mendoza', 'Junio', 'levie@gmail.com', '$2y$10$fgEKlW8073KAGRlycceFleRg5tXePR2.6ueumGphAwT7HPtYoMgGK', 'buyer', '09452531584', 'Baco', 'active', '2025-10-26 19:18:57'),
(12, 'Lorenz', 'Santos', 'De Chavez', 'lorenz@gmail.com', '$2y$10$3RjMYuwxrPA9A7.aKcweq.M/PYZrvxG/8xj7EstCM50YGtSt.lcUq', 'seller', '09166482339', 'Batangas', 'active', '2025-10-26 19:21:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `car`
--
ALTER TABLE `car`
  ADD PRIMARY KEY (`carId`),
  ADD KEY `sellerId` (`sellerId`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`orderId`),
  ADD KEY `carId` (`carId`),
  ADD KEY `buyerId` (`buyerId`);

--
-- Indexes for table `system_activity`
--
ALTER TABLE `system_activity`
  ADD PRIMARY KEY (`activityId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userId`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `car`
--
ALTER TABLE `car`
  MODIFY `carId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_activity`
--
ALTER TABLE `system_activity`
  MODIFY `activityId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `car`
--
ALTER TABLE `car`
  ADD CONSTRAINT `car_ibfk_1` FOREIGN KEY (`sellerId`) REFERENCES `users` (`userId`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`carId`) REFERENCES `car` (`carId`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`buyerId`) REFERENCES `users` (`userId`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
