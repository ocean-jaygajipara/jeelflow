-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 06, 2025 at 06:56 AM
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
-- Database: `rkirrigation`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` int(11) NOT NULL,
  `role_id` bigint(20) NOT NULL,
  `is_login` enum('Yes','No') DEFAULT 'No',
  `customer_name` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` bigint(20) NOT NULL,
  `phone1` text NOT NULL,
  `wp_phone` bigint(20) NOT NULL,
  `price_list` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `gst` int(15) NOT NULL,
  `address` mediumtext NOT NULL,
  `country` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `route` varchar(255) NOT NULL,
  `shippingAddress` longtext NOT NULL,
  `billingaddress` longtext NOT NULL,
  `zone` char(50) NOT NULL,
  `pincode` int(11) NOT NULL,
  `ccemail` varchar(255) NOT NULL,
  `latitude` text NOT NULL,
  `longitude` text NOT NULL,
  `contact_person` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `client_code` varchar(255) NOT NULL,
  `industry` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `subcategory_id` int(11) NOT NULL,
  `sales_officer` varchar(255) NOT NULL,
  `company_type` varchar(255) NOT NULL,
  `expected_order` text NOT NULL,
  `pan_number` bigint(20) NOT NULL,
  `cash_discount` int(11) NOT NULL,
  `additional_discount` int(11) NOT NULL,
  `birthdate` date NOT NULL,
  `target_assign_type` varchar(255) NOT NULL,
  `bank_name` varchar(255) NOT NULL,
  `bank_account_no` bigint(20) NOT NULL,
  `bank_ifsc_code` varchar(255) NOT NULL,
  `bank_branch` varchar(255) NOT NULL,
  `cheque_1` text NOT NULL,
  `cheque_2` bigint(20) NOT NULL,
  `transporter_name` varchar(255) NOT NULL,
  `transporter_number` bigint(20) NOT NULL,
  `per_kg_rate` double NOT NULL,
  `credit_limit` int(11) NOT NULL,
  `credit_days` int(11) NOT NULL,
  `remark` mediumtext NOT NULL,
  `business_registration_no` int(11) NOT NULL,
  `registration_no` int(11) NOT NULL,
  `billing_contact_person` text NOT NULL,
  `billing_contact_number` int(11) NOT NULL,
  `work_type` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `distributor` varchar(255) NOT NULL,
  `super_stokiest_id` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `role_id`, `is_login`, `customer_name`, `name`, `phone`, `phone1`, `wp_phone`, `price_list`, `password`, `image`, `email`, `gst`, `address`, `country`, `state`, `city`, `route`, `shippingAddress`, `billingaddress`, `zone`, `pincode`, `ccemail`, `latitude`, `longitude`, `contact_person`, `company_id`, `client_code`, `industry`, `category_id`, `subcategory_id`, `sales_officer`, `company_type`, `expected_order`, `pan_number`, `cash_discount`, `additional_discount`, `birthdate`, `target_assign_type`, `bank_name`, `bank_account_no`, `bank_ifsc_code`, `bank_branch`, `cheque_1`, `cheque_2`, `transporter_name`, `transporter_number`, `per_kg_rate`, `credit_limit`, `credit_days`, `remark`, `business_registration_no`, `registration_no`, `billing_contact_person`, `billing_contact_number`, `work_type`, `status`, `last_update`, `distributor`, `super_stokiest_id`) VALUES
(19, 0, 'No', 'admin', 'dhruvi', 7861828208, '', 1234567890, '1', 'c20ad4d76fe97759aa27a0c99bff6710', '1738748002_seo.png', 'admin12@gmail.com', 2147483647, 'asas', '211', '1', '2', '7', 'rq', 'qw', '4', 222222, 'elvish4124@gmail.com', '123123', '456456', 'riddhi', 96, '123#213', '5', 7, 15, '4', '6', '1212', 12345678909876, 11, 11, '2025-01-29', 'monthly', 'hdfc', 123456543211, 'a2sd3456', 'baroda', '1223333', 112222, 'rajkot', 1234567890, 11, 11, 11, 'qwerty', 12345, 1234, 'riddhi', 1234565432, 'Multi Family', 'superstockiest', '2025-02-05 09:52:07', '', ''),
(20, 0, 'No', 'riddhi', 'dhruvi', 9909847702, '9409434219', 1234567890, 'type2', '6512bd43d9caa6e02c990b0a82652dca', '1738748037_hose_pipe.jpg', 'admin@gmail.com', 2147483647, 'asas', '211', '1', '2', '7', 'aaaa', 'aaaaa', '4', 222222, 'elvish4124@gmail.com', '123123', '456456', 'Sagar', 96, '123#213', 'industry2', 7, 15, 'officer1', 'type1', '11', 12345678909876, 11, 11, '2025-02-14', 'quarterly', 'hdfc', 123456543211, 'a2sd3456', 'baroda', '1223333', 112222, 'rajkot', 1234567890, 12, 12, 12, 'hihkl', 0, 0, '', 0, '', 'distributor', '2025-02-05 09:33:57', '', ''),
(21, 0, 'No', 'dhruvi', 'dhruvi', 9316242009, '', 1234567890, 'type3', '6512bd43d9caa6e02c990b0a82652dca', '1738748076_bg.jpg', 'admin@gmail.com', 2147483647, 'ererere', '211', '1', '2', '7', 'aaaa', 'aaaaa', '4', 222222, 'elvish4124@gmail.com', '123123', '456456', 'riddhi', 96, '123#213', 'industry1', 7, 15, 'officer1', 'type1', '11', 12345678909876, 11, 11, '2025-02-06', 'quarterly', 'hdfc', 123456543211, 'a2sd3456', 'baroda', '1223333', 112222, 'rajkot', 1234567890, 11, 11, 11, 'wasaaaaaaaaaaaa', 0, 0, '', 0, '', 'dealer', '2025-02-05 09:34:36', '20', '19'),
(25, 0, 'No', 'riddhi', 'dhruvi', 9316242006, '', 1234567890, 'type2', '6512bd43d9caa6e02c990b0a82652dca', '1738819127_wish.jpeg', 'dhruvi2605@gmail.com', 2147483647, 'fvfbvf', '211', '1', '2', '7', 'aaaa', 'aaaaa', '4', 222222, 'elvish4124@gmail.com', '123123', '456456', 'riddhi', 97, '123#213', 'industry1', 7, 15, 'officer1', 'type1', '11', 12345678909876, 11, 11, '2025-02-11', 'quarterly', 'hdfc', 123456543211, 'a2sd3456', 'baroda', '1223333', 112222, 'rajkot', 1234567890, 11, 11, 11, 'grdgrdhfrx', 0, 0, '', 0, '', 'b2b', '2025-02-06 05:18:47', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id` bigint(20) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `is_active` char(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`id`, `username`, `email`, `password`, `is_active`, `created_at`, `modified_at`) VALUES
(1, 'admin', 'admin@gmail.com', '21232f297a57a5a743894a0e4a801fc3', '1', '2024-12-24 12:19:13', '2025-01-22 05:14:54');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_benner`
--

CREATE TABLE `tbl_benner` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `image` text NOT NULL,
  `country_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `city_id` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_city`
--

CREATE TABLE `tbl_city` (
  `id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `state_id` int(11) NOT NULL,
  `city_name` text NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_city`
--

INSERT INTO `tbl_city` (`id`, `country_id`, `company_name`, `state_id`, `city_name`, `status`, `last_update`) VALUES
(2, 211, '96', 1, 'jamnagar', 'Active', '2025-02-01 11:22:52'),
(3, 211, '96', 1, 'rajkot', 'Active', '2025-02-01 11:23:06');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_company`
--

CREATE TABLE `tbl_company` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `image` text NOT NULL,
  `owner_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` text NOT NULL,
  `password_text` text NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` longtext NOT NULL,
  `status` varchar(255) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_company`
--

INSERT INTO `tbl_company` (`id`, `company_name`, `image`, `owner_name`, `email`, `password`, `password_text`, `phone`, `address`, `status`, `last_update`) VALUES
(97, 'ocean infotech', '1738750178_bg.jpg', 'sandip patel', 'sandip@gmail.com', '6512bd43d9caa6e02c990b0a82652dca', '11', '1231231231', 'rajkot', 'Active', '2025-02-05 10:10:01');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_company_type`
--

CREATE TABLE `tbl_company_type` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_company_type`
--

INSERT INTO `tbl_company_type` (`id`, `company_id`, `name`, `status`, `last_update`) VALUES
(6, 96, 'ocean infotech', 'active', '2025-02-03 10:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complain`
--

CREATE TABLE `tbl_complain` (
  `id` int(11) NOT NULL,
  `source_of_complain` varchar(255) NOT NULL,
  `exp_category` varchar(255) NOT NULL,
  `exp_subcategory` varchar(255) NOT NULL,
  `customer_type_id` varchar(255) NOT NULL,
  `company_type` varchar(255) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `address` mediumtext NOT NULL,
  `contact_person_name` varchar(255) NOT NULL,
  `state_id` varchar(255) NOT NULL,
  `city_id` varchar(255) NOT NULL,
  `zone_id` varchar(255) NOT NULL,
  `expense` mediumtext NOT NULL,
  `remark` mediumtext NOT NULL,
  `complain_create_by_id` varchar(255) NOT NULL,
  `complain_assign_to_id` varchar(255) NOT NULL,
  `date_of_complain` date NOT NULL,
  `image` varchar(255) NOT NULL,
  `product_subcategory_id` varchar(255) NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `requirement` mediumtext NOT NULL,
  `status` char(50) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complain`
--

INSERT INTO `tbl_complain` (`id`, `source_of_complain`, `exp_category`, `exp_subcategory`, `customer_type_id`, `company_type`, `company_name`, `address`, `contact_person_name`, `state_id`, `city_id`, `zone_id`, `expense`, `remark`, `complain_create_by_id`, `complain_assign_to_id`, `date_of_complain`, `image`, `product_subcategory_id`, `product_id`, `requirement`, `status`, `last_update`) VALUES
(2, '7', '7', '5', '2', '6', '97', 'ddwd', 'riddhi', '1', '2', '4', 'sscsszxz', 'cdsdvd', '1', '1', '2025-02-12', '1738754324_bb8.jpg', '15', '9', 'cdcsdvvvfdv', 'inquiry', '2025-02-05 11:18:44');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaints`
--

CREATE TABLE `tbl_complaints` (
  `id` int(11) NOT NULL,
  `company_name` int(11) NOT NULL,
  `exp_category` int(11) NOT NULL,
  `complainsubcategory` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaints`
--

INSERT INTO `tbl_complaints` (`id`, `company_name`, `exp_category`, `complainsubcategory`, `status`, `last_update`) VALUES
(5, 97, 7, 'Test Sub Category', '', '2025-02-05 11:09:39');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complain_category`
--

CREATE TABLE `tbl_complain_category` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `complain_category_id` varchar(255) NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complain_category`
--

INSERT INTO `tbl_complain_category` (`id`, `company_id`, `complain_category_id`, `status`, `last_update`) VALUES
(7, 97, ' Category', 'Active', '2025-02-05 11:03:50');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_country`
--

CREATE TABLE `tbl_country` (
  `id` int(11) NOT NULL,
  `country_name` text NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_country`
--

INSERT INTO `tbl_country` (`id`, `country_name`, `company_name`, `status`, `last_update`) VALUES
(211, 'india', '96', 'Active', '2025-02-01 11:15:30'),
(212, 'USA', '96', 'Active', '2025-02-01 11:15:44');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customer_routing`
--

CREATE TABLE `tbl_customer_routing` (
  `id` bigint(20) NOT NULL,
  `customer_id` bigint(20) NOT NULL,
  `platform` enum('Web','App') DEFAULT 'Web',
  `ip_address` varchar(255) DEFAULT NULL,
  `latitude` varchar(255) DEFAULT NULL,
  `longitude` varchar(255) DEFAULT NULL,
  `location` text DEFAULT NULL,
  `info` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_customer_routing`
--

INSERT INTO `tbl_customer_routing` (`id`, `customer_id`, `platform`, `ip_address`, `latitude`, `longitude`, `location`, `info`, `created_at`, `updated_at`) VALUES
(7, 8, 'Web', '150.129.104.184', '22.2694107', '70.7763053', 'Rājkot, Gujarat, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-03 16:50:04', '2025-02-03 16:50:04'),
(10, 9, 'Web', '103.207.170.147', '26.9196', '75.7878', 'Jaipur, Rajasthan, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-03 16:52:52', '2025-02-03 16:52:52'),
(11, 8, 'Web', '103.48.198.141', '28.4112', '77.3132', 'Faridabad, Haryana, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-03 16:53:38', '2025-02-03 16:53:38'),
(12, 9, 'Web', '49.128.161.134', '19.1970', '72.9635', 'Thāne, Maharashtra, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-03 17:38:58', '2025-02-03 17:38:58'),
(13, 1, 'Web', '150.129.104.184', '', '', 'City: Rājkot, Region: Gujarat, Country: IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-04 10:10:02', '2025-02-04 10:10:02'),
(14, 1, 'Web', '49.128.161.134', '19.0728', '72.8826', 'Mumbai, Maharashtra, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-04 10:10:08', '2025-02-04 10:10:08'),
(15, 1, 'Web', '49.128.161.134', '19.0728', '72.8826', 'Mumbai, Maharashtra, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-04 14:42:47', '2025-02-04 14:42:47'),
(16, 1, 'Web', '49.128.161.134', '19.0728', '72.8826', 'Mumbai, Maharashtra, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-04 14:42:47', '2025-02-04 14:42:47'),
(17, 1, 'Web', '49.128.161.134', '19.0728', '72.8826', 'Mumbai, Maharashtra, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-04 14:42:47', '2025-02-04 14:42:47'),
(18, 1, 'Web', '49.128.161.134', '19.0728', '72.8826', 'Mumbai, Maharashtra, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-04 14:42:48', '2025-02-04 14:42:48'),
(19, 1, 'Web', '49.128.161.134', '19.0728', '72.8826', 'Mumbai, Maharashtra, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-04 14:42:48', '2025-02-04 14:42:48'),
(20, 1, 'Web', '49.128.161.134', '19.0728', '72.8826', 'Mumbai, Maharashtra, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-04 14:42:49', '2025-02-04 14:42:49'),
(21, 1, 'Web', '49.128.161.134', '19.0728', '72.8826', 'Mumbai, Maharashtra, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-04 14:42:49', '2025-02-04 14:42:49'),
(22, 1, 'Web', '49.128.161.134', '19.0728', '72.8826', 'Mumbai, Maharashtra, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-04 14:42:49', '2025-02-04 14:42:49'),
(23, 1, 'Web', '49.128.161.134', '19.0728', '72.8826', 'Mumbai, Maharashtra, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-04 14:42:50', '2025-02-04 14:42:50'),
(24, 1, 'Web', '49.128.161.134', '19.0728', '72.8826', 'Mumbai, Maharashtra, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-05 13:14:36', '2025-02-05 13:14:36'),
(25, 1, 'Web', '49.128.161.134', '19.0728', '72.8826', 'Mumbai, Maharashtra, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-05 15:15:52', '2025-02-05 15:15:52'),
(26, 1, 'Web', '49.128.161.134', '19.0728', '72.8826', 'Mumbai, Maharashtra, IN', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36', '2025-02-05 15:25:04', '2025-02-05 15:25:04');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customer_type`
--

CREATE TABLE `tbl_customer_type` (
  `id` int(11) NOT NULL,
  `customer_type_name` varchar(255) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_customer_type`
--

INSERT INTO `tbl_customer_type` (`id`, `customer_type_name`, `company_name`, `status`, `last_update`) VALUES
(2, 'Distributor', '93', 'Active', '2025-01-22 06:48:32');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_department`
--

CREATE TABLE `tbl_department` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `department_name` text NOT NULL,
  `code` text NOT NULL,
  `status` varchar(255) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_designation`
--

CREATE TABLE `tbl_designation` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `designation_name` text NOT NULL,
  `status` varchar(255) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_dispatch_status`
--

CREATE TABLE `tbl_dispatch_status` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_dispatch_status`
--

INSERT INTO `tbl_dispatch_status` (`id`, `company_id`, `name`, `last_update`, `status`) VALUES
(4, 96, ' Beyouti Doctor', '2025-02-01 08:35:22', 'Active'),
(5, 96, ' Pending', '2025-02-03 09:37:49', 'Active'),
(6, 96, ' compelte', '2025-02-03 09:38:01', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_document_type`
--

CREATE TABLE `tbl_document_type` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `document_show_type` text NOT NULL,
  `document_type` text NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_document_type`
--

INSERT INTO `tbl_document_type` (`id`, `company_id`, `document_show_type`, `document_type`, `status`, `last_update`) VALUES
(5, 96, '2', 'Asadaa', 'Active', '2025-02-01 10:19:21');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_document_type_mst`
--

CREATE TABLE `tbl_document_type_mst` (
  `id` int(11) NOT NULL,
  `company_id` varchar(255) NOT NULL,
  `state_id` varchar(255) NOT NULL,
  `document_type` varchar(255) NOT NULL,
  `customer_type_id` varchar(255) NOT NULL,
  `sales_type` varchar(255) NOT NULL,
  `document_name` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` char(50) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_document_type_mst`
--

INSERT INTO `tbl_document_type_mst` (`id`, `company_id`, `state_id`, `document_type`, `customer_type_id`, `sales_type`, `document_name`, `image`, `status`, `last_update`) VALUES
(1, '93', '9', '2', '1', '5', 'ocean', '1738151826_bg.jpg', 'Active', '2025-01-29 13:12:48');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_expensecategory`
--

CREATE TABLE `tbl_expensecategory` (
  `id` int(11) NOT NULL,
  `compny_name` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `lastupdate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_expensecategory`
--

INSERT INTO `tbl_expensecategory` (`id`, `compny_name`, `category_name`, `status`, `lastupdate`, `image`) VALUES
(3, 96, 'aaaa', 'Active', '2025-02-01 11:55:24', '1738410924_bg.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_expense_sub_cat`
--

CREATE TABLE `tbl_expense_sub_cat` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `exp_category` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `sales_executive` varchar(255) NOT NULL,
  `select_type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_expense_sub_cat`
--

INSERT INTO `tbl_expense_sub_cat` (`id`, `company_name`, `image`, `exp_category`, `name`, `sales_executive`, `select_type`) VALUES
(1, '95', '1738234849_bg.jpg', '2', 'dhruvi', '5', 'general');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_followup_reason_mst`
--

CREATE TABLE `tbl_followup_reason_mst` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `title` text NOT NULL,
  `status` varchar(255) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_followup_reason_mst`
--

INSERT INTO `tbl_followup_reason_mst` (`id`, `company_id`, `title`, `status`, `last_update`) VALUES
(8, 97, 'ocean', 'Active', '2025-02-05 10:47:31');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_hr_team_person`
--

CREATE TABLE `tbl_hr_team_person` (
  `id` int(11) NOT NULL,
  `director_id` int(11) DEFAULT NULL,
  `vice_president_id` int(11) DEFAULT NULL,
  `person_name` varchar(255) NOT NULL,
  `generalmanager` varchar(255) NOT NULL,
  `salesengineer` varchar(255) NOT NULL,
  `mobile_no` varchar(15) NOT NULL,
  `employee_code` varchar(50) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `cm_password` varchar(255) NOT NULL,
  `min_work_start_time` text NOT NULL,
  `max_work_start_time` text NOT NULL,
  `work_end_time` text NOT NULL,
  `assign_product_category_id` int(11) DEFAULT NULL,
  `assign_sub_category_id` int(11) DEFAULT NULL,
  `assign_source_of_inquiry_id` int(11) DEFAULT NULL,
  `assign_type_of_industry_id` int(11) DEFAULT NULL,
  `sales_target_type_id` int(11) DEFAULT NULL,
  `incentive_calculation_type` int(11) NOT NULL,
  `target_applied_on_customer_type` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `city_id` int(11) NOT NULL,
  `route_id` int(11) NOT NULL,
  `billingaddress` text NOT NULL,
  `zone_id` int(11) NOT NULL,
  `pincode` varchar(255) NOT NULL,
  `company_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `birthdate` varchar(255) NOT NULL,
  `monthly_salary` text NOT NULL,
  `work_hour` text NOT NULL,
  `work_off_day` text NOT NULL,
  `call_recording_path` text NOT NULL,
  `image_path` text NOT NULL,
  `designation` text NOT NULL,
  `whatsapp_auth_key` text NOT NULL,
  `whatsapp_app_key` text NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_hr_team_person`
--

INSERT INTO `tbl_hr_team_person` (`id`, `director_id`, `vice_president_id`, `person_name`, `generalmanager`, `salesengineer`, `mobile_no`, `employee_code`, `user_name`, `password`, `cm_password`, `min_work_start_time`, `max_work_start_time`, `work_end_time`, `assign_product_category_id`, `assign_sub_category_id`, `assign_source_of_inquiry_id`, `assign_type_of_industry_id`, `sales_target_type_id`, `incentive_calculation_type`, `target_applied_on_customer_type`, `country_id`, `state_id`, `city_id`, `route_id`, `billingaddress`, `zone_id`, `pincode`, `company_id`, `email`, `birthdate`, `monthly_salary`, `work_hour`, `work_off_day`, `call_recording_path`, `image_path`, `designation`, `whatsapp_auth_key`, `whatsapp_app_key`, `status`, `created_at`, `updated_at`) VALUES
(4, 0, 0, 'one', '', '', '9484683410', 'demo', 'yagnik', 'e10adc3949ba59abbe56e057f20f883e', '', '213546', '123546', '213546', 0, 1, 1, 1, 1, 0, 2, 10, 8, 7, 4, 'rajkot', 1, '3605290', 93, 'admin@rmecommerce.in', '2025-01-20', 'admin', '3213213', 'Monday', '1321231', '1737370601_defalt_slider.jpg', 'Manager', 'admion', 'admin', 'Back ofiice ', '2025-01-20 10:56:41', '2025-01-20 10:56:41'),
(5, 2, 2, 'one', '2', '', '9484683410', '123', 'yagnik', '1e84120e9e2fe088463e011840d9dffb', '', '321321', '231', '321', 1, 1, 2, 1, 1, 0, 1, 9, 9, 8, 4, 'admin', 1, '12312313', 93, 'yahh@ommerce.in', '2025-01-20', 'admin', '21231', 'Sunday', '1231321', '', 'Team Leader', '222232', '323232', 'Salesengineering', '2025-01-20 11:03:21', '2025-01-20 11:07:41'),
(6, 2, NULL, 'one', '', '', '9876543210', '123', 'yagnik', '614d49e7d516c54fdd0414b6e3e52f04', '', '564654', '54', '65456', 7, 13, 1, 1, 1, 2, 2, 9, 9, 7, 4, '21321321', 1, '132121', 93, 'yagniik@gmail.com', '2025-01-20', 'admin', '150', 'Tuesday', '123.0', '1737371780_rmrenglist.webp', 'Team Leader', '222232', '21232', 'vice_president', '2025-01-20 11:16:20', '2025-01-20 11:26:01'),
(7, 2, 1, 'dmeo tes', '', '', '9876543210', '1232132132', '1321', 'caf1a3dfb505ffed0d024130f58c5cfa', '321', '321', '32', '132', 1, 1, 2, 1, 1, 1, 1, 9, 8, 7, 3, '231321231', 1, '312132132', 93, '1321@gmail.com', '2006-09-23', '2322121', '12121', 'Sunday', '321', '1737372451_rmrenglist.jpg', 'Manager', '222232', '323232', 'General Manager', '2025-01-20 11:27:31', '2025-01-20 11:27:31');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_industry_type`
--

CREATE TABLE `tbl_industry_type` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `industry_name` text NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_industry_type`
--

INSERT INTO `tbl_industry_type` (`id`, `company_id`, `industry_name`, `status`, `last_update`) VALUES
(5, 96, 'ocean', 'active', '2025-02-03 10:02:36');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_inquiry`
--

CREATE TABLE `tbl_inquiry` (
  `id` int(11) NOT NULL,
  `customer_type_id` int(11) NOT NULL,
  `customer_name_id` int(11) NOT NULL,
  `contact_person_name` varchar(255) DEFAULT NULL,
  `mobile_no` varchar(15) DEFAULT NULL,
  `whatsapp_no` varchar(15) DEFAULT NULL,
  `source_of_inquiry_id` int(11) DEFAULT NULL,
  `first_followup_status_id` int(11) DEFAULT NULL,
  `first_followup_date` date DEFAULT NULL,
  `first_follow_up_detail` longtext DEFAULT NULL,
  `requirement_description` longtext DEFAULT NULL,
  `currently_working_with` varchar(255) NOT NULL,
  `customer_address` longtext DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `company_name` varchar(255) NOT NULL,
  `state_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `route_id` int(11) DEFAULT NULL,
  `zone_id` int(11) DEFAULT NULL,
  `shippingaddress` longtext DEFAULT NULL,
  `billingaddress` longtext DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone_no` varchar(15) DEFAULT NULL,
  `contact_person_name1` varchar(255) DEFAULT NULL,
  `product_category_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `remark` longtext DEFAULT NULL,
  `type_company_id` int(11) DEFAULT NULL,
  `industry_create_by_id` int(11) DEFAULT NULL,
  `inquiry_assign_to_id` int(11) DEFAULT NULL,
  `priority_id` int(11) DEFAULT NULL,
  `product_category_id1` int(11) DEFAULT NULL,
  `sub_category_id2` int(11) DEFAULT NULL,
  `type_of_industry_id` int(11) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `gst_no` varchar(15) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `dateofcall` date DEFAULT NULL,
  `date_of_inquiry_assign` date DEFAULT NULL,
  `expected_sales_value` decimal(10,2) DEFAULT NULL,
  `status` char(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_inquiry`
--

INSERT INTO `tbl_inquiry` (`id`, `customer_type_id`, `customer_name_id`, `contact_person_name`, `mobile_no`, `whatsapp_no`, `source_of_inquiry_id`, `first_followup_status_id`, `first_followup_date`, `first_follow_up_detail`, `requirement_description`, `currently_working_with`, `customer_address`, `country_id`, `company_name`, `state_id`, `city_id`, `route_id`, `zone_id`, `shippingaddress`, `billingaddress`, `pincode`, `email`, `phone_no`, `contact_person_name1`, `product_category_id`, `product_id`, `qty`, `remark`, `type_company_id`, `industry_create_by_id`, `inquiry_assign_to_id`, `priority_id`, `product_category_id1`, `sub_category_id2`, `type_of_industry_id`, `image_path`, `gst_no`, `birthdate`, `dateofcall`, `date_of_inquiry_assign`, `expected_sales_value`, `status`, `created_at`, `updated_at`) VALUES
(6, 2, 11, 'admin', '9316242006', '1234567890', 7, 1, '2025-02-13', 'cdcdcdzc', 'vdvvx', 'vxvxxxx', 'Rajkot', 211, '96', 1, 2, 7, 4, 'aaaa', 'aaaaa', '360002', 'admin@gmail.com', '9409434219', 'riddhi', 7, 8, 11, 'vdvdxvdxvxcx', 96, 0, 5, 1, 8, 15, 5, '1738578619_bg1.jpg', '2147483647', '2025-02-05', '2025-02-18', '2025-02-14', 111.00, 'inquiry', '2025-02-03 10:30:19', '2025-02-03 10:30:19'),
(7, 2, 20, 'dhruvi', '9909847702', '1234567890', 7, 1, '2025-02-07', 'sdfff', 'ggc', 'ggcfgcb', 'asas', 211, '97', 1, 2, 7, 4, 'aaaa', 'aaaaa', '222222', 'khushu@gmail.com', '9409434219', 'Sagar', 0, 0, 0, '', 97, 0, 4, 1, 8, 15, 5, '1738751606_bg5.jpg', '2147483647', '2025-02-15', '2025-02-07', '2025-02-06', 111.00, 'inquiry', '2025-02-05 10:33:26', '2025-02-05 10:33:26');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_inquiry_mst`
--

CREATE TABLE `tbl_inquiry_mst` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `inquiry_name` text NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_inquiry_mst`
--

INSERT INTO `tbl_inquiry_mst` (`id`, `company_id`, `inquiry_name`, `status`, `last_update`) VALUES
(7, 96, 'website', 'active', '2025-02-03 10:01:26');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_master_route_plan`
--

CREATE TABLE `tbl_master_route_plan` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `country_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `city_id` int(11) NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_master_route_plan`
--

INSERT INTO `tbl_master_route_plan` (`id`, `company_id`, `employee_id`, `start_date`, `end_date`, `country_id`, `state_id`, `city_id`, `status`, `last_update`) VALUES
(2, 96, 4, '2025-02-05', '1970-01-01', 211, 1, 2, 'Active', '2025-02-01 11:56:40');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_news`
--

CREATE TABLE `tbl_news` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `title` text NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order`
--

CREATE TABLE `tbl_order` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `term_condition` varchar(255) NOT NULL,
  `person_name` varchar(255) NOT NULL,
  `phone` bigint(20) NOT NULL,
  `state` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `gst_no` varchar(255) NOT NULL,
  `price_list` varchar(255) NOT NULL,
  `ship_address` varchar(255) NOT NULL,
  `bill_address` varchar(255) NOT NULL,
  `order_date` date NOT NULL,
  `po_no` varchar(255) NOT NULL,
  `po_date` date NOT NULL,
  `transport_by` varchar(255) NOT NULL,
  `transport_details` varchar(255) NOT NULL,
  `exp_dispatch_date` date NOT NULL,
  `team_person_name` varchar(255) NOT NULL,
  `booking_place` varchar(255) NOT NULL,
  `booking_pincode` varchar(255) NOT NULL,
  `select_item` varchar(255) NOT NULL,
  `term_condition_edit` varchar(255) NOT NULL,
  `regards` varchar(255) NOT NULL,
  `note` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_order`
--

INSERT INTO `tbl_order` (`id`, `company_name`, `customer_name`, `term_condition`, `person_name`, `phone`, `state`, `address`, `gst_no`, `price_list`, `ship_address`, `bill_address`, `order_date`, `po_no`, `po_date`, `transport_by`, `transport_details`, `exp_dispatch_date`, `team_person_name`, `booking_place`, `booking_pincode`, `select_item`, `term_condition_edit`, `regards`, `note`) VALUES
(2, '96', '8', '2', 'aaaaa', 8780431581, '68', 'sasaa', '1234561231', 'dsdadd', 'adadasd', 'sdsdsdasd', '2025-02-06', '11', '2025-01-27', '2', 'ewdwedweds', '2025-02-20', '5', 'edededsd', '222222', 'Item 2', '<p>dsd</p>', '<p>dasdsadsd</p>', '<p>dadaAz</p>');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pricelist`
--

CREATE TABLE `tbl_pricelist` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `customer_type` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `zone` varchar(255) NOT NULL,
  `price_list_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_pricelist`
--

INSERT INTO `tbl_pricelist` (`id`, `company_name`, `customer_type`, `country`, `state`, `city`, `zone`, `price_list_name`) VALUES
(1, '96', '2', '87', '73', '21', '', 'admin'),
(2, '96', '2', '211', '1', '2', '4', 'new Price List');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

CREATE TABLE `tbl_product` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `product_type` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `subcategory_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `gst` varchar(255) NOT NULL,
  `unit` varchar(255) NOT NULL,
  `display_unit` varchar(255) NOT NULL,
  `hsn` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `file` text NOT NULL,
  `description` text NOT NULL,
  `status` char(50) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`id`, `company_id`, `product_type`, `category_id`, `subcategory_id`, `product_name`, `gst`, `unit`, `display_unit`, `hsn`, `image`, `file`, `description`, `status`, `last_update`) VALUES
(8, 96, '1', 7, 13, 'pro 1', '18%', 'kg', '', '213231', '1737179420_imgpsh_fullsize_anim.jpg', '', 'ddd', 'Active', '2025-02-01 11:59:22'),
(9, 96, '1', 8, 15, 'BREAKE DISC', '5%', 'pcs', '', '1234567890', '1738575646_Screenshot_2024-12-24_140500.png', '', '123456', 'Active', '2025-02-03 09:40:46');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_productstock`
--

CREATE TABLE `tbl_productstock` (
  `id` int(11) NOT NULL,
  `warehouse_name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` char(50) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_productstock`
--

INSERT INTO `tbl_productstock` (`id`, `warehouse_name`, `image`, `status`, `last_update`) VALUES
(1, '2', '1738054474_b12.jfif', 'import product stock', '2025-01-28 08:55:39'),
(2, '2', '1738231942_image_2025_01_04T07_58_45_689Z.png', 'import product stock', '2025-01-30 10:12:22'),
(3, '3', '1738231993_bg.jpg', 'import product stock', '2025-01-30 10:13:13'),
(4, '2', '1738232051_bg.jpg', 'import product stock', '2025-01-30 10:14:11');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_category`
--

CREATE TABLE `tbl_product_category` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `category_name` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `status` char(50) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product_category`
--

INSERT INTO `tbl_product_category` (`id`, `company_id`, `category_name`, `image`, `description`, `status`, `last_update`) VALUES
(7, 96, 'demo', '1737179282_1733986422_D_010_004-1.jpg', 'demo', 'Active', '2025-02-01 11:57:04'),
(8, 96, 'New Test sagar category', '1738575548_Screenshot_2024-12-24_140500.png', 'Description', 'Active', '2025-02-03 09:39:15');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_subcategory`
--

CREATE TABLE `tbl_product_subcategory` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `subcategory_name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` char(50) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product_subcategory`
--

INSERT INTO `tbl_product_subcategory` (`id`, `company_id`, `category_id`, `subcategory_name`, `image`, `status`, `last_update`) VALUES
(15, 96, 8, 'NEw Sub Category       Sagar', '1738575586_Screenshot_2024-12-24_140500.png', 'Active', '2025-02-03 09:39:46');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_tax`
--

CREATE TABLE `tbl_product_tax` (
  `id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `state_id` int(11) DEFAULT NULL,
  `country_id` int(11) NOT NULL,
  `tax_name` varchar(255) NOT NULL,
  `tax_value` decimal(10,2) NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product_tax`
--

INSERT INTO `tbl_product_tax` (`id`, `company_id`, `state_id`, `country_id`, `tax_name`, `tax_value`, `status`, `created_at`, `updated_at`) VALUES
(2, 96, 1, 211, 'jhjkhkjkj', 322121.00, 'Active', '2025-01-18 06:22:59', '2025-02-01 12:00:45');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_type`
--

CREATE TABLE `tbl_product_type` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `product_type` varchar(255) NOT NULL,
  `status` char(50) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product_type`
--

INSERT INTO `tbl_product_type` (`id`, `company_id`, `product_type`, `status`, `last_update`) VALUES
(1, 96, 'aaaa', 'Active', '2025-02-01 12:01:28');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_variant`
--

CREATE TABLE `tbl_product_variant` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `varient_name` text NOT NULL,
  `status` char(50) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product_variant`
--

INSERT INTO `tbl_product_variant` (`id`, `company_id`, `varient_name`, `status`, `last_update`) VALUES
(5, 96, 'kg', 'Active', '2025-02-01 12:00:30');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purpose`
--

CREATE TABLE `tbl_purpose` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `purpose_name` text NOT NULL,
  `status` varchar(255) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_quotaion`
--

CREATE TABLE `tbl_quotaion` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `term_condition` varchar(255) NOT NULL,
  `person_name` varchar(255) NOT NULL,
  `phone` bigint(20) NOT NULL,
  `state` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `gst_no` varchar(255) NOT NULL,
  `price_list` varchar(255) NOT NULL,
  `ship_address` varchar(255) NOT NULL,
  `bill_address` varchar(255) NOT NULL,
  `quotation_date` date NOT NULL,
  `po_no` varchar(255) NOT NULL,
  `po_date` date NOT NULL,
  `transport_by` varchar(255) NOT NULL,
  `transport_details` varchar(255) NOT NULL,
  `exp_dispatch_date` date NOT NULL,
  `team_person_name` varchar(255) NOT NULL,
  `booking_place` varchar(255) NOT NULL,
  `booking_pincode` varchar(255) NOT NULL,
  `select_item` varchar(255) NOT NULL,
  `term_condition_edit` varchar(255) NOT NULL,
  `regards` varchar(255) NOT NULL,
  `note` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_quotaion`
--

INSERT INTO `tbl_quotaion` (`id`, `company_name`, `customer_name`, `term_condition`, `person_name`, `phone`, `state`, `address`, `gst_no`, `price_list`, `ship_address`, `bill_address`, `quotation_date`, `po_no`, `po_date`, `transport_by`, `transport_details`, `exp_dispatch_date`, `team_person_name`, `booking_place`, `booking_pincode`, `select_item`, `term_condition_edit`, `regards`, `note`) VALUES
(8, '96', '14', '5', 'dhruvi', 8780431581, '1', 'ssfsdfd', '1234567890', 'ocean', 'dfdd', 'vddd', '2025-02-06', '11', '2025-01-29', '6', 'ddvdvxv', '2025-02-07', '5', 'edededsd', '222222', 'ddsdss', '<p>gbbfb</p>', '<p>bfbfbfbb</p>', '<p>dvgvfv</p>');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_raw_data`
--

CREATE TABLE `tbl_raw_data` (
  `id` int(11) NOT NULL,
  `customer_type` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `contact_person_name` varchar(255) NOT NULL,
  `mobile_no` varchar(255) NOT NULL,
  `wp_no` varchar(255) NOT NULL,
  `source_of_raw_data` varchar(255) NOT NULL,
  `first_follow_up_status` varchar(255) NOT NULL,
  `first_follow_up_date` date NOT NULL,
  `first_follow_up_details` varchar(255) NOT NULL,
  `req_desc` varchar(255) NOT NULL,
  `currently_working` varchar(255) NOT NULL,
  `image_path` text NOT NULL,
  `customer_address` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `route` varchar(255) NOT NULL,
  `zone` varchar(255) NOT NULL,
  `ship_address` varchar(255) NOT NULL,
  `bill_address` varchar(255) NOT NULL,
  `pincode` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `contact_person_name_1` varchar(255) NOT NULL,
  `product_cat` varchar(255) NOT NULL,
  `product` varchar(255) NOT NULL,
  `qty` int(11) NOT NULL,
  `remark` varchar(255) NOT NULL,
  `type_of_comp` varchar(255) NOT NULL,
  `raw_data_created_by` varchar(255) NOT NULL,
  `raw_data_assign_to` varchar(255) NOT NULL,
  `prioriy` varchar(255) NOT NULL,
  `assign_prod_cat` varchar(255) NOT NULL,
  `assign_prod_sub_cat` varchar(255) NOT NULL,
  `type_of_indus` varchar(255) NOT NULL,
  `gst_no` bigint(20) NOT NULL,
  `customer_birthdate` date NOT NULL,
  `date_of_call` date NOT NULL,
  `date_on_raw_assing` date NOT NULL,
  `expected_sales_value` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_raw_data`
--

INSERT INTO `tbl_raw_data` (`id`, `customer_type`, `customer_name`, `company_name`, `contact_person_name`, `mobile_no`, `wp_no`, `source_of_raw_data`, `first_follow_up_status`, `first_follow_up_date`, `first_follow_up_details`, `req_desc`, `currently_working`, `image_path`, `customer_address`, `country`, `state`, `city`, `route`, `zone`, `ship_address`, `bill_address`, `pincode`, `email`, `phone`, `contact_person_name_1`, `product_cat`, `product`, `qty`, `remark`, `type_of_comp`, `raw_data_created_by`, `raw_data_assign_to`, `prioriy`, `assign_prod_cat`, `assign_prod_sub_cat`, `type_of_indus`, `gst_no`, `customer_birthdate`, `date_of_call`, `date_on_raw_assing`, `expected_sales_value`) VALUES
(4, '2', 'elvish', '97', 'riddhi', '9316242006', '1234567890', '', 'Convert to Customer', '2025-02-07', 'aaaa', 'aaa', 'aaa', '', 'aaa', '211', '1', '2', '', '', 'aaaa', 'aaaa', '363324', 'zeel@gmail.com', '9909847702', 'admin', '7', '8', 11, 'cdcdvdv', '6', 'Test Person 1', '5', 'High', '8', '15', '5', 12345667, '2025-01-31', '2025-02-03', '2025-02-13', 11111);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_role_permissions`
--

CREATE TABLE `tbl_role_permissions` (
  `id` bigint(20) NOT NULL,
  `role_id` bigint(20) NOT NULL,
  `is_main_menu` enum('Yes','No') NOT NULL DEFAULT 'No',
  `module_key` varchar(255) NOT NULL,
  `module_name` varchar(255) NOT NULL,
  `can_create` tinyint(1) NOT NULL DEFAULT 0,
  `can_read` tinyint(1) NOT NULL DEFAULT 0,
  `can_update` tinyint(1) NOT NULL DEFAULT 0,
  `can_delete` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_route`
--

CREATE TABLE `tbl_route` (
  `id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `state_id` int(11) NOT NULL,
  `city_id` int(11) NOT NULL,
  `route_name` text NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_route`
--

INSERT INTO `tbl_route` (`id`, `country_id`, `company_name`, `state_id`, `city_id`, `route_name`, `status`, `last_update`) VALUES
(7, 211, '96', 1, 3, 'rajkot', 'Active', '2025-02-03 11:47:38');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_state`
--

CREATE TABLE `tbl_state` (
  `id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `state_name` text NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_state`
--

INSERT INTO `tbl_state` (`id`, `country_id`, `company_name`, `state_name`, `status`, `last_update`) VALUES
(1, 211, '96', 'gujrat', 'Active', '2025-02-01 11:19:38'),
(2, 211, '96', 'punjab', 'Active', '2025-02-01 11:20:05');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_team_expense`
--

CREATE TABLE `tbl_team_expense` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `sales_person` varchar(255) NOT NULL,
  `exp_category` varchar(255) NOT NULL,
  `exp_sub_category` varchar(255) NOT NULL,
  `amount` bigint(20) NOT NULL,
  `remark` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` char(50) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_team_expense`
--

INSERT INTO `tbl_team_expense` (`id`, `company_name`, `sales_person`, `exp_category`, `exp_sub_category`, `amount`, `remark`, `image`, `status`, `last_update`) VALUES
(5, '93', 'Yagnik', 'Food', 'Food', 500, 'New Test', '1738147703_carousel-2.jpg', 'Active', '2025-01-29 13:22:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_terms_condition`
--

CREATE TABLE `tbl_terms_condition` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `tr_con` longtext NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_terms_condition`
--

INSERT INTO `tbl_terms_condition` (`id`, `company_id`, `name`, `tr_con`, `last_update`, `status`) VALUES
(5, 96, ' Beyouti Doctor', '<p>dasdawdada</p>', '2025-02-01 07:51:54', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_transport`
--

CREATE TABLE `tbl_transport` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `transport_name` text NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_transport`
--

INSERT INTO `tbl_transport` (`id`, `company_id`, `transport_name`, `status`, `last_update`) VALUES
(6, 96, 'aaaaa', 'Active', '2025-02-01 10:31:53');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_transporter_detail`
--

CREATE TABLE `tbl_transporter_detail` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `transport_id` int(11) NOT NULL,
  `transporter_name` text NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_transporter_detail`
--

INSERT INTO `tbl_transporter_detail` (`id`, `company_id`, `transport_id`, `transporter_name`, `status`, `last_update`) VALUES
(6, 96, 6, 'adddadasdadadaddasda', 'Active', '2025-02-01 10:32:06');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_roles`
--

CREATE TABLE `tbl_user_roles` (
  `id` bigint(20) NOT NULL,
  `role_name` varchar(255) NOT NULL,
  `role_description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_warehouse`
--

CREATE TABLE `tbl_warehouse` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `warehouse_name` text NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_warehouse`
--

INSERT INTO `tbl_warehouse` (`id`, `company_id`, `warehouse_name`, `status`, `last_update`) VALUES
(4, 96, 'aaaa', 'Active', '2025-02-01 08:38:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_zone`
--

CREATE TABLE `tbl_zone` (
  `id` int(11) NOT NULL,
  `zone_name` text NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_zone`
--

INSERT INTO `tbl_zone` (`id`, `zone_name`, `company_name`, `status`, `last_update`) VALUES
(4, 'north', '96', 'Active', '2025-02-01 12:05:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_benner`
--
ALTER TABLE `tbl_benner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_city`
--
ALTER TABLE `tbl_city`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_company`
--
ALTER TABLE `tbl_company`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `id` (`id`,`company_name`,`email`,`phone`);

--
-- Indexes for table `tbl_company_type`
--
ALTER TABLE `tbl_company_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_complain`
--
ALTER TABLE `tbl_complain`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_complaints`
--
ALTER TABLE `tbl_complaints`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_complain_category`
--
ALTER TABLE `tbl_complain_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_country`
--
ALTER TABLE `tbl_country`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_customer_routing`
--
ALTER TABLE `tbl_customer_routing`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_customer_type`
--
ALTER TABLE `tbl_customer_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_department`
--
ALTER TABLE `tbl_department`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_designation`
--
ALTER TABLE `tbl_designation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_dispatch_status`
--
ALTER TABLE `tbl_dispatch_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_document_type`
--
ALTER TABLE `tbl_document_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_document_type_mst`
--
ALTER TABLE `tbl_document_type_mst`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_expensecategory`
--
ALTER TABLE `tbl_expensecategory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_expense_sub_cat`
--
ALTER TABLE `tbl_expense_sub_cat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_followup_reason_mst`
--
ALTER TABLE `tbl_followup_reason_mst`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_hr_team_person`
--
ALTER TABLE `tbl_hr_team_person`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_industry_type`
--
ALTER TABLE `tbl_industry_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_inquiry`
--
ALTER TABLE `tbl_inquiry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_inquiry_mst`
--
ALTER TABLE `tbl_inquiry_mst`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_master_route_plan`
--
ALTER TABLE `tbl_master_route_plan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_news`
--
ALTER TABLE `tbl_news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_order`
--
ALTER TABLE `tbl_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_pricelist`
--
ALTER TABLE `tbl_pricelist`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_product`
--
ALTER TABLE `tbl_product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_productstock`
--
ALTER TABLE `tbl_productstock`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_product_category`
--
ALTER TABLE `tbl_product_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_product_subcategory`
--
ALTER TABLE `tbl_product_subcategory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_product_tax`
--
ALTER TABLE `tbl_product_tax`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_product_type`
--
ALTER TABLE `tbl_product_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_product_variant`
--
ALTER TABLE `tbl_product_variant`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_purpose`
--
ALTER TABLE `tbl_purpose`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_quotaion`
--
ALTER TABLE `tbl_quotaion`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_raw_data`
--
ALTER TABLE `tbl_raw_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_role_permissions`
--
ALTER TABLE `tbl_role_permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_route`
--
ALTER TABLE `tbl_route`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_state`
--
ALTER TABLE `tbl_state`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_team_expense`
--
ALTER TABLE `tbl_team_expense`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_terms_condition`
--
ALTER TABLE `tbl_terms_condition`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_transport`
--
ALTER TABLE `tbl_transport`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_transporter_detail`
--
ALTER TABLE `tbl_transporter_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_user_roles`
--
ALTER TABLE `tbl_user_roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_warehouse`
--
ALTER TABLE `tbl_warehouse`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_zone`
--
ALTER TABLE `tbl_zone`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_benner`
--
ALTER TABLE `tbl_benner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_city`
--
ALTER TABLE `tbl_city`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_company`
--
ALTER TABLE `tbl_company`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT for table `tbl_company_type`
--
ALTER TABLE `tbl_company_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_complain`
--
ALTER TABLE `tbl_complain`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_complaints`
--
ALTER TABLE `tbl_complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_complain_category`
--
ALTER TABLE `tbl_complain_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_country`
--
ALTER TABLE `tbl_country`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=213;

--
-- AUTO_INCREMENT for table `tbl_customer_routing`
--
ALTER TABLE `tbl_customer_routing`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tbl_customer_type`
--
ALTER TABLE `tbl_customer_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_department`
--
ALTER TABLE `tbl_department`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_designation`
--
ALTER TABLE `tbl_designation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_dispatch_status`
--
ALTER TABLE `tbl_dispatch_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_document_type`
--
ALTER TABLE `tbl_document_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_document_type_mst`
--
ALTER TABLE `tbl_document_type_mst`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_expensecategory`
--
ALTER TABLE `tbl_expensecategory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_expense_sub_cat`
--
ALTER TABLE `tbl_expense_sub_cat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_followup_reason_mst`
--
ALTER TABLE `tbl_followup_reason_mst`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_hr_team_person`
--
ALTER TABLE `tbl_hr_team_person`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_industry_type`
--
ALTER TABLE `tbl_industry_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_inquiry`
--
ALTER TABLE `tbl_inquiry`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_inquiry_mst`
--
ALTER TABLE `tbl_inquiry_mst`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_master_route_plan`
--
ALTER TABLE `tbl_master_route_plan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_news`
--
ALTER TABLE `tbl_news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_order`
--
ALTER TABLE `tbl_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_pricelist`
--
ALTER TABLE `tbl_pricelist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_product`
--
ALTER TABLE `tbl_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_productstock`
--
ALTER TABLE `tbl_productstock`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_product_category`
--
ALTER TABLE `tbl_product_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_product_subcategory`
--
ALTER TABLE `tbl_product_subcategory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_product_tax`
--
ALTER TABLE `tbl_product_tax`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_product_type`
--
ALTER TABLE `tbl_product_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_product_variant`
--
ALTER TABLE `tbl_product_variant`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_purpose`
--
ALTER TABLE `tbl_purpose`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_quotaion`
--
ALTER TABLE `tbl_quotaion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_raw_data`
--
ALTER TABLE `tbl_raw_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_role_permissions`
--
ALTER TABLE `tbl_role_permissions`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- AUTO_INCREMENT for table `tbl_route`
--
ALTER TABLE `tbl_route`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_state`
--
ALTER TABLE `tbl_state`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_team_expense`
--
ALTER TABLE `tbl_team_expense`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_terms_condition`
--
ALTER TABLE `tbl_terms_condition`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_transport`
--
ALTER TABLE `tbl_transport`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_transporter_detail`
--
ALTER TABLE `tbl_transporter_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_user_roles`
--
ALTER TABLE `tbl_user_roles`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_warehouse`
--
ALTER TABLE `tbl_warehouse`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_zone`
--
ALTER TABLE `tbl_zone`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
