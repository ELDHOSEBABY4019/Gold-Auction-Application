-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jul 22, 2025 at 07:23 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `auction_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `account_type_table`
--

DROP TABLE IF EXISTS `account_type_table`;
CREATE TABLE IF NOT EXISTS `account_type_table` (
  `type_of_account_id` int NOT NULL AUTO_INCREMENT,
  `type_of_account` varchar(50) NOT NULL,
  PRIMARY KEY (`type_of_account_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `account_type_table`
--

INSERT INTO `account_type_table` (`type_of_account_id`, `type_of_account`) VALUES
(1, 'Savings Account'),
(2, 'Current Account'),
(3, 'Overdue Loan Account'),
(4, 'Connected Account');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `userid` int NOT NULL AUTO_INCREMENT,
  `username` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `userpass` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `usertype` varchar(10) NOT NULL,
  `userstatus` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`userid`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`userid`, `username`, `userpass`, `usertype`, `userstatus`) VALUES
(1, 'admin', 'admin', 'admin', 1);

-- --------------------------------------------------------

--
-- Table structure for table `auction_data_capture_table`
--

DROP TABLE IF EXISTS `auction_data_capture_table`;
CREATE TABLE IF NOT EXISTS `auction_data_capture_table` (
  `auc_data_cap_id` int NOT NULL AUTO_INCREMENT,
  `acc_no` int NOT NULL,
  `cust_name` varchar(100) NOT NULL,
  `sanctioned_limit` int NOT NULL,
  `type_of_account_id` int NOT NULL,
  `type_of_recovery_id` int NOT NULL,
  `date_of_auction_or_sale` date NOT NULL,
  `closing_balance` int NOT NULL,
  `total_amount_realized` int NOT NULL,
  `shortage_amount` int NOT NULL,
  `reason` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `balance_outstanding` int NOT NULL,
  `cur_date` date NOT NULL,
  `auc_data_cap_status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`auc_data_cap_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `auction_data_capture_table`
--

INSERT INTO `auction_data_capture_table` (`auc_data_cap_id`, `acc_no`, `cust_name`, `sanctioned_limit`, `type_of_account_id`, `type_of_recovery_id`, `date_of_auction_or_sale`, `closing_balance`, `total_amount_realized`, `shortage_amount`, `reason`, `balance_outstanding`, `cur_date`, `auc_data_cap_status`) VALUES
(15, 1234567890, 'Rajesh Kumar', 500000, 1, 2, '2025-06-03', 100000, 96000, 4000, 'not reached the target', 8000, '2025-07-03', 1);

-- --------------------------------------------------------

--
-- Table structure for table `auction_request_table`
--

DROP TABLE IF EXISTS `auction_request_table`;
CREATE TABLE IF NOT EXISTS `auction_request_table` (
  `auc_req_id` int NOT NULL AUTO_INCREMENT,
  `acc_no` int NOT NULL,
  `cust_name` varchar(50) NOT NULL,
  `sanctioned_limit` int NOT NULL,
  `expiry_date` date NOT NULL,
  `letter_date_from_central` date NOT NULL,
  `letter_date_from_branch` date NOT NULL,
  `reason` varchar(120) NOT NULL,
  `auc_req_status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`auc_req_id`)
) ENGINE=MyISAM AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `auction_request_table`
--

INSERT INTO `auction_request_table` (`auc_req_id`, `acc_no`, `cust_name`, `sanctioned_limit`, `expiry_date`, `letter_date_from_central`, `letter_date_from_branch`, `reason`, `auc_req_status`) VALUES
(23, 1122334455, 'Suresh Babu', 600000, '2025-07-15', '2025-06-25', '2025-06-27', 'Business Loss', 0),
(24, 2147483647, 'Lakshmi Devi', 300000, '2025-07-20', '2025-06-28', '2025-06-30', 'Loan Default', 1),
(22, 2147483647, 'Anita Sharma', 450000, '2025-08-01', '2025-06-15', '2025-06-18', 'Medical Emergency', 2),
(20, 1234567890, 'Rajesh Kumar', 500000, '2025-05-20', '2025-07-01', '2025-07-03', 'marriage', 10),
(21, 1234567890, 'Rajesh Kumar', 500000, '2025-07-10', '2025-06-20', '2025-06-22', 'Marriage', 20),
(25, 2147483647, 'Manoj Nair', 550000, '2025-07-25', '2025-06-22', '2025-06-23', 'Family Function', 11),
(26, 2147483647, 'Geetha R', 480000, '2025-08-05', '2025-06-24', '2025-06-26', 'Job Relocation', 12),
(27, 2147483647, 'Vinod Menon', 700000, '2025-07-18', '2025-06-29', '2025-07-01', 'Medical Bills', 20),
(28, 2147483647, 'Divya Pillai', 620000, '2025-07-30', '2025-06-27', '2025-06-28', 'Higher Education', 20);

-- --------------------------------------------------------

--
-- Table structure for table `branch_table`
--

DROP TABLE IF EXISTS `branch_table`;
CREATE TABLE IF NOT EXISTS `branch_table` (
  `branch_id` int NOT NULL AUTO_INCREMENT,
  `branch_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `branch_status` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`branch_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `branch_table`
--

INSERT INTO `branch_table` (`branch_id`, `branch_name`, `branch_status`) VALUES
(1, 'Idukki', 1),
(2, 'Ernakulam', 1);

-- --------------------------------------------------------

--
-- Table structure for table `customer_table`
--

DROP TABLE IF EXISTS `customer_table`;
CREATE TABLE IF NOT EXISTS `customer_table` (
  `sol_id` int NOT NULL AUTO_INCREMENT,
  `branch_id` int NOT NULL,
  `branch_name` varchar(50) NOT NULL,
  `cust_id` int NOT NULL,
  `cust_name` varchar(100) NOT NULL,
  `cust_address` varchar(255) NOT NULL,
  `acc_no` int NOT NULL,
  `expiry_date` date NOT NULL,
  `sanctioned_limit` int NOT NULL,
  `letter_date_from_central` date NOT NULL,
  `letter_date_from_branch` date NOT NULL,
  `tracking_no` varchar(255) NOT NULL,
  `notice` varchar(255) NOT NULL,
  `clr_amount` int NOT NULL,
  `sl_no` int NOT NULL,
  `cust_status` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`sol_id`)
) ENGINE=MyISAM AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `customer_table`
--

INSERT INTO `customer_table` (`sol_id`, `branch_id`, `branch_name`, `cust_id`, `cust_name`, `cust_address`, `acc_no`, `expiry_date`, `sanctioned_limit`, `letter_date_from_central`, `letter_date_from_branch`, `tracking_no`, `notice`, `clr_amount`, `sl_no`, `cust_status`) VALUES
(75, 1, 'Idukki', 5001, 'Rajesh Kumar', '12 ABC Road, Idukki', 1234567890, '2025-05-20', 500000, '2025-05-01', '2025-05-05', 'TRK202506', 'View Notice (PDF)', 100000, 41, 0);

-- --------------------------------------------------------

--
-- Table structure for table `master_table`
--

DROP TABLE IF EXISTS `master_table`;
CREATE TABLE IF NOT EXISTS `master_table` (
  `id` int NOT NULL AUTO_INCREMENT,
  `write_off_limit` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `master_table`
--

INSERT INTO `master_table` (`id`, `write_off_limit`) VALUES
(1, 4000);

-- --------------------------------------------------------

--
-- Table structure for table `notice_table`
--

DROP TABLE IF EXISTS `notice_table`;
CREATE TABLE IF NOT EXISTS `notice_table` (
  `sl_no` int NOT NULL AUTO_INCREMENT,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `data_file` varchar(255) NOT NULL,
  `status` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`sl_no`)
) ENGINE=MyISAM AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notice_table`
--

INSERT INTO `notice_table` (`sl_no`, `from_date`, `to_date`, `data_file`, `status`) VALUES
(41, '2025-05-01', '2025-05-31', '1751380014_customer_data_with_notice_link.xlsx', 1);

-- --------------------------------------------------------

--
-- Table structure for table `recovery_type_table`
--

DROP TABLE IF EXISTS `recovery_type_table`;
CREATE TABLE IF NOT EXISTS `recovery_type_table` (
  `type_of_recovery_id` int NOT NULL AUTO_INCREMENT,
  `type_of_recovery` varchar(50) NOT NULL,
  PRIMARY KEY (`type_of_recovery_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `recovery_type_table`
--

INSERT INTO `recovery_type_table` (`type_of_recovery_id`, `type_of_recovery`) VALUES
(1, 'Private Sale'),
(2, 'Public Auction');

-- --------------------------------------------------------

--
-- Table structure for table `user_role`
--

DROP TABLE IF EXISTS `user_role`;
CREATE TABLE IF NOT EXISTS `user_role` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(255) NOT NULL,
  `role_status` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`role_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_role`
--

INSERT INTO `user_role` (`role_id`, `role_name`, `role_status`) VALUES
(1, 'branch maker', 1),
(2, 'branch header', 1),
(3, 'zone checker', 1),
(4, 'LCRD checker', 1),
(5, 'ABD User', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_table`
--

DROP TABLE IF EXISTS `user_table`;
CREATE TABLE IF NOT EXISTS `user_table` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `user_name` varchar(50) NOT NULL,
  `password` int NOT NULL,
  `branch_id` int NOT NULL,
  `role_id` int NOT NULL,
  `user_status` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_table`
--

INSERT INTO `user_table` (`user_id`, `user_name`, `password`, `branch_id`, `role_id`, `user_status`) VALUES
(1, 'branch1', 123, 1, 1, 1),
(2, 'branch2', 456, 1, 2, 1),
(3, 'AGRI1', 789, 1, 5, 1),
(5, 'zone1', 321, 1, 3, 1),
(6, 'LCRD1', 654, 1, 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `write_off_request_table`
--

DROP TABLE IF EXISTS `write_off_request_table`;
CREATE TABLE IF NOT EXISTS `write_off_request_table` (
  `write_off_request_id` int NOT NULL AUTO_INCREMENT,
  `acc_no` int NOT NULL,
  `cust_name` varchar(50) NOT NULL,
  `total_balance_to_pay` int NOT NULL,
  `date_of_auction_or_sale` date NOT NULL,
  `clr_amount` int NOT NULL,
  `write_off_amount` int NOT NULL,
  `letter_issued_before_auction` date NOT NULL,
  `letter_issued_after_auction` date NOT NULL,
  `write_off_reason` varchar(150) NOT NULL,
  `cur_date` date NOT NULL,
  `write_off_request_status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`write_off_request_id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `write_off_request_table`
--

INSERT INTO `write_off_request_table` (`write_off_request_id`, `acc_no`, `cust_name`, `total_balance_to_pay`, `date_of_auction_or_sale`, `clr_amount`, `write_off_amount`, `letter_issued_before_auction`, `letter_issued_after_auction`, `write_off_reason`, `cur_date`, `write_off_request_status`) VALUES
(10, 1234567890, 'Rajesh Kumar', 8000, '2025-06-03', 100000, 5000, '2025-06-22', '2025-06-30', 'write off reason 1', '2025-07-03', 3);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
