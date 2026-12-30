-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 18, 2025 at 06:34 AM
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
-- Database: `ocean_crm`
--

-- --------------------------------------------------------

--
-- Table structure for table `module_master`
--

CREATE TABLE `module_master` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `module_master`
--

INSERT INTO `module_master` (`id`, `name`, `is_delete`, `created_at`, `updated_at`) VALUES
(1, 'Attendance', 0, '2025-03-17 12:33:53', '2025-03-17 12:52:08'),
(2, 'Tracking', 0, '2025-03-17 12:42:02', '2025-03-17 12:42:02'),
(3, 'Inquiry', 0, '2025-03-17 12:42:02', '2025-03-17 12:42:02'),
(4, 'Lead', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(5, 'Follow-Up', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(6, 'Customers', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(7, 'Customer Type-Wise Rights', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(8, 'Visit', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(9, 'Complaint', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(10, 'Service Form', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(11, 'Customer Meeting', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(12, 'Quotation', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(13, 'Order', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(14, 'Dispatch Details', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(15, 'Packing Slip Details', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(16, 'Invoice Details', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(17, 'Account Ledger', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(18, 'Payment Receipt', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(19, 'Outstanding', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(20, 'Expense', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(21, 'Leave', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03'),
(22, 'Document List', 0, '2025-03-17 12:42:03', '2025-03-17 12:42:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `module_master`
--
ALTER TABLE `module_master`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `module_master`
--
ALTER TABLE `module_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
