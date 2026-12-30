-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 04, 2025 at 12:17 PM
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
-- Table structure for table `team_person_role_permission`
--

CREATE TABLE `team_person_role_permission` (
  `id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `team_person_id` int(11) DEFAULT NULL,
  `module_master_id` int(11) DEFAULT NULL,
  `module_name` varchar(255) DEFAULT NULL,
  `view_flag` tinyint(1) NOT NULL DEFAULT 0,
  `insert_flag` tinyint(1) NOT NULL DEFAULT 0,
  `update_flag` tinyint(1) NOT NULL DEFAULT 0,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `share_flag` tinyint(1) NOT NULL DEFAULT 0,
  `approved_flag` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('Active','Deactive') NOT NULL DEFAULT 'Active',
  `is_deleted` enum('Yes','No') NOT NULL DEFAULT 'No',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `team_person_role_permission`
--
ALTER TABLE `team_person_role_permission`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `team_person_role_permission`
--
ALTER TABLE `team_person_role_permission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
