-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 06, 2026 at 02:13 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookyourtrips`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminlogin`
--

CREATE TABLE `adminlogin` (
  `id` int(11) NOT NULL,
  `username` varchar(40) NOT NULL,
  `adminemail` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile` varchar(50) NOT NULL,
  `otp` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `adminlogin`
--

INSERT INTO `adminlogin` (`id`, `username`, `adminemail`, `password`, `profile`, `otp`) VALUES
(7, 'Admin', 'admin@gmail.com', '0e7517141fb53f21ee439b355b5a1d0a', '69c3b484566bb9.41617647.jpg', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `agentlogin`
--

CREATE TABLE `agentlogin` (
  `agentid` int(11) NOT NULL,
  `username` varchar(40) NOT NULL,
  `agentemail` varchar(50) NOT NULL,
  `password` varchar(40) NOT NULL,
  `profile` varchar(50) NOT NULL,
  `mobilenumber` varchar(100) NOT NULL,
  `Location` varchar(100) NOT NULL,
  `gst_number` varchar(200) NOT NULL,
  `license_number` varchar(200) NOT NULL,
  `gender` varchar(100) NOT NULL,
  `agent_created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `otp` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `agentlogin`
--

INSERT INTO `agentlogin` (`agentid`, `username`, `agentemail`, `password`, `profile`, `mobilenumber`, `Location`, `gst_number`, `license_number`, `gender`, `agent_created_at`, `otp`) VALUES
(101, 'Sai', 'sai@gmail.com', '873441d4ff7411690a531bbe2896e21f', 'user-profile1.jpg', '7036698679', 'Hyderabad, Telangana, IND', '36AACCC2725K1ZQ', 'TS12346484', 'Male', '2026-03-26 12:14:39', NULL),
(102, 'Anil', 'anil@gmail.com', 'dae25370b4b2cd9c9d8483059950cdf4', 'user-profile1.jpg', '', '', '', '', '', '2026-03-27 08:37:50', NULL),
(103, 'Chandu', 'chandu@gmail.com', 'a12959f6457ff4f802e1b1e4bf2c4836', 'user-profile1.jpg', '', '', '', '', '', '2026-03-25 08:30:03', NULL),
(104, 'Naga Raju', 'nagaraju700@gmail.com', 'bae24cb9f362ed08898ce6d1715543f5', 'user-profile1.jpg', '', '', '', '', '', '2026-03-25 08:32:06', NULL),
(105, 'Chandana', 'chandana@gmail.com', 'e73d1b886a0a9f8b984b43cbc90b620d', 'user-profile1.jpg', '', '', '', '', '', '2026-03-25 08:31:37', NULL),
(106, 'Dorababu', 'dorababu@gmail.com', '2c3ea91495ddd1ede67ab8a872784ed8', 'user-profile1.jpg', '', '', '', '', '', '2026-03-25 08:18:10', NULL),
(107, 'Pravalika', 'pravalika@gmail.com', '4de0befc11dd342a2744809e3d6d5603', 'user-profile1.jpg', '', '', '', '', '', '2026-03-25 08:31:43', NULL),
(108, 'Krishna', 'krishna@gmail.com', '3490a1f38e0ad046caad4b30914a2f88', 'user-profile1.jpg', '', '', '', '', '', '2026-03-25 08:23:32', NULL),
(109, 'Hari Krishna', 'hari@gmail.com', '077785b96c0ccc38ed1e05def15ae84c', 'user-profile1.jpg', '', '', '', '', '', '2026-03-25 08:24:55', NULL),
(110, 'Kiran', 'kiran@gmail.com', 'cfca875af8f6742c515863628cf0bd35', 'user-profile1.jpg', '', '', '', '', '', '2026-03-25 08:26:42', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `agentnotification`
--

CREATE TABLE `agentnotification` (
  `id` int(11) NOT NULL,
  `driver_booking_id` int(11) NOT NULL,
  `billing_name` varchar(100) NOT NULL,
  `FromLocation` varchar(255) NOT NULL,
  `ToLocation` varchar(255) NOT NULL,
  `VerificationCode` varchar(50) NOT NULL,
  `cancelReason` varchar(100) NOT NULL,
  `Status` enum('Start','Completed','Inactive','Cancel','Reject','Started','Booked') NOT NULL,
  `seen` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `billingid` int(20) NOT NULL,
  `userid` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `agentnotification`
--

INSERT INTO `agentnotification` (`id`, `driver_booking_id`, `billing_name`, `FromLocation`, `ToLocation`, `VerificationCode`, `cancelReason`, `Status`, `seen`, `created_at`, `billingid`, `userid`) VALUES
(184, 1, 'Anil', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '', '', 'Inactive', 1, '2026-03-26 10:53:04', 329, ''),
(185, 1, 'Anil', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '', '', 'Inactive', 0, '2026-04-02 05:52:40', 330, ''),
(186, 1, 'Anil', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '', '', 'Inactive', 0, '2026-04-06 10:48:33', 331, ''),
(187, 1, 'Anil', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '', '', 'Inactive', 0, '2026-04-06 10:50:36', 332, '');

-- --------------------------------------------------------

--
-- Table structure for table `billing_details`
--

CREATE TABLE `billing_details` (
  `id` int(11) NOT NULL,
  `billing_name` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `city_state` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `TotalPrice` varchar(255) NOT NULL,
  `Status` varchar(255) NOT NULL,
  `FromLocation` varchar(255) NOT NULL,
  `ToLocation` varchar(255) NOT NULL,
  `cab_booking_id` varchar(255) NOT NULL,
  `driver_booking_id` varchar(255) NOT NULL,
  `user_register_id` varchar(255) NOT NULL,
  `pickupadd` varchar(255) NOT NULL,
  `dropadd` varchar(255) NOT NULL,
  `HalforFullPayment` varchar(255) NOT NULL,
  `pickupdate` varchar(255) NOT NULL,
  `pickuptime` varchar(255) NOT NULL,
  `ReturnDate` varchar(255) NOT NULL,
  `ReturnTime` varchar(255) NOT NULL,
  `RouteType` varchar(255) NOT NULL DEFAULT 'Oneway',
  `SelectedHours` varchar(255) NOT NULL,
  `CouponPrice` varchar(255) NOT NULL,
  `CouponTotalPrice` varchar(255) NOT NULL,
  `CouponCab` varchar(255) NOT NULL,
  `VerificationCode` varchar(255) NOT NULL DEFAULT '2136',
  `cancelReason` varchar(255) NOT NULL,
  `description` varchar(500) NOT NULL,
  `AcceptTime` varchar(255) NOT NULL,
  `StartTime` varchar(255) NOT NULL,
  `cancellationTime` varchar(255) NOT NULL,
  `rejectTime` varchar(255) NOT NULL,
  `rideEndTime` varchar(255) NOT NULL,
  `userCancellationTime` varchar(255) NOT NULL,
  `RefundPercentage` varchar(255) NOT NULL,
  `RefundAmount` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPRESSED;

--
-- Dumping data for table `billing_details`
--

INSERT INTO `billing_details` (`id`, `billing_name`, `Email`, `phone`, `gender`, `address`, `country`, `city_state`, `postal_code`, `created_at`, `TotalPrice`, `Status`, `FromLocation`, `ToLocation`, `cab_booking_id`, `driver_booking_id`, `user_register_id`, `pickupadd`, `dropadd`, `HalforFullPayment`, `pickupdate`, `pickuptime`, `ReturnDate`, `ReturnTime`, `RouteType`, `SelectedHours`, `CouponPrice`, `CouponTotalPrice`, `CouponCab`, `VerificationCode`, `cancelReason`, `description`, `AcceptTime`, `StartTime`, `cancellationTime`, `rejectTime`, `rideEndTime`, `userCancellationTime`, `RefundPercentage`, `RefundAmount`) VALUES
(324, 'Anil', 'anil86401@gmail.com', '9999999983', 'Male', 'machavaram', 'India', 'Andhra Pradesh', NULL, '2026-03-26 05:32:53', '12091', 'Updated', 'Yanam, Puducherry, India', 'Bengaluru, Karnataka, India', '127', '2', '48', 'Yanam', 'Bengaluru', '12091', '26 Mar', '11:01 AM', '', '', 'Oneway', '', '', '12091', '', '2073', '', '', '2026-03-26 11:03:21', '2026-03-26 11:03:44', '', '', '2026-03-26 11:03:50', '', '', ''),
(268, 'bsit', 'shrvnmarri@gmail.com', '9696969696', 'Male', NULL, NULL, NULL, NULL, '2026-03-11 09:21:14', '20525', 'Updated', 'Uttar Pradesh, India', 'Bengaluru, Karnataka, India', '2', '1', '50', 'Uttar Pradesh', 'Bengaluru', '20475', '11 Mar', '2:45 PM', '', '', 'Oneway', '', '', '21835', '', '5678', '', '', '2026-03-11 15:05:03', '', '', '', '', '', '', ''),
(296, 'krishna', 'krishna@gmail.com', '9934567890', 'Male', NULL, NULL, NULL, NULL, '2026-03-16 05:45:32', '8332', 'Updated', 'Kakinada, Andhra Pradesh, India', 'Bengaluru, Karnataka, India', '3', '1', '53', 'Kakinada', 'Bengaluru', '8282', '16 Mar', '1:13 PM', '', '', 'Oneway', '', '50', '8282', 'CAB25', '1205', '', '', '2026-03-16 11:22:08', '2026-03-16 11:23:10', '', '', '2026-03-16 11:23:29', '', '', ''),
(302, 'anil', 'anil86401@gmail.com', '9999999983', 'Male', NULL, NULL, NULL, NULL, '2026-03-17 07:11:28', '5692', 'Updated', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '2', '1', '48', 'Hyderabad', 'Bengaluru', '5692', '17 Mar', '12:41 PM', '', '', 'Oneway', '', '', '5692', '', '1995', '', '', '2026-03-17 12:42:13', '2026-03-17 12:42:26', '', '', '2026-03-17 12:42:32', '', '', ''),
(304, 'anil', 'anil86401@gmail.com', '9999999983', 'Male', NULL, NULL, NULL, NULL, '2026-03-17 07:14:00', '5692', 'Updated', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '2', '1', '48', 'Hyderabad', 'Bengaluru', '5692', '17 Mar', '12:43 PM', '', '', 'Oneway', '', '', '5692', '', '6094', '', '', '2026-03-17 12:44:13', '2026-03-17 12:44:30', '', '', '2026-03-17 12:44:41', '', '', ''),
(299, 'anil', 'anil86401@gmail.com', '9999999983', 'Male', NULL, NULL, NULL, NULL, '2026-03-17 06:58:03', '5692', 'Updated', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '2', '1', '48', 'Hyderabad', 'Bengaluru', '5692', '19 Mar', '12:27 PM', '', '', 'Oneway', '', '', '5692', '', '2136', 'Change of Plan', 'not avilable', '', '', '', '', '', '2026-03-17 12:30:11', '0', '0'),
(315, 'anil', 'anil86401@gmail.com', '9999999983', 'Male', NULL, NULL, NULL, NULL, '2026-03-23 08:53:30', '5692', 'Updated', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '2', '1', '48', 'Hyderabad', 'Bengaluru', '5692', '23 Mar', '2:23 PM', '', '', 'Oneway', '', '', '5692', '', '2136', 'Personal Issue', 'i am not available', '', '', '', '', '', '2026-03-23 14:24:21', '0', '0'),
(307, 'bsit', 'shrvnmarri@gmail.com', '9696969696', 'Male', NULL, NULL, NULL, NULL, '2026-03-18 12:47:35', '5692', 'Updated', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '2', '1', '50', 'Hyderabad', 'Bengaluru', '5692', '18 Mar', '6:17 PM', '', '', 'Oneway', '', '', '5692', '', '2136', 'Change of Plan', 'sdfgfdssdfgfd', '', '', '', '', '', '2026-03-18 18:17:57', '0', '0'),
(308, 'bsit', 'shrvnmarri@gmail.com', '9696969696', 'Male', NULL, NULL, NULL, NULL, '2026-03-18 12:48:40', '5692', 'Updated', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '2', '1', '50', 'Hyderabad', 'Bengaluru', '5692', '18 Mar', '6:18 PM', '', '', 'Oneway', '', '', '5692', '', '2136', 'Personal Issue', 'zxcvbgfddfgfd', '', '', '', '', '', '2026-03-18 18:19:00', '0', '0'),
(309, 'bsit', 'shrvnmarri@gmail.com', '9696969696', 'Male', NULL, NULL, NULL, NULL, '2026-03-18 12:49:19', '5692', 'Updated', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '2', '1', '50', 'Hyderabad', 'Bengaluru', '5692', '18 Mar', '6:19 PM', '', '', 'Oneway', '', '', '5692', '', '8782', 'Vehicle Breakdown', 'vehicle problem', '2026-03-18 18:19:47', '', '2026-03-18 18:20:45', '', '', '', '100', '5692'),
(316, 'anil', 'anil86401@gmail.com', '9999999983', 'Male', NULL, NULL, NULL, NULL, '2026-03-23 10:53:21', '5692', 'Updated', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '2', '1', '48', 'Hyderabad', 'Bengaluru', '5692', '23 Mar', '4:23 PM', '', '', 'Oneway', '', '', '5692', '', '7803', '', '', '2026-03-23 16:23:56', '2026-03-23 16:24:09', '', '', '2026-03-23 16:24:27', '', '', ''),
(312, 'bsit', 'shrvnmarri@gmail.com', '9696969696', 'Male', NULL, NULL, NULL, NULL, '2026-03-18 13:28:21', '5692', 'Updated', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '2', '1', '50', 'Hyderabad', 'Bengaluru', '5692', '19 Mar', '6:58 PM', '', '', 'Oneway', '', '', '5692', '', '9129', 'Vehicle Breakdown', 'vehicle failure', '2026-03-18 18:58:36', '', '2026-03-18 18:58:52', '', '', '', '100', '9129'),
(313, 'anil', 'anil86401@gmail.com', '9999999983', 'Male', NULL, NULL, NULL, NULL, '2026-03-20 05:42:28', '5692', 'Updated', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '2', '1', '48', 'Hyderabad', 'Bengaluru', '5692', '20 Mar', '11:11 AM', '', '', 'Oneway', '', '', '5692', '', '2136', '', '', '', '', '', '', '', '', '', ''),
(320, 'anil', 'anil86401@gmail.com', '9999999983', 'Male', 'machavaram', 'India', 'Andhra Pradesh', NULL, '2026-03-24 10:38:08', '5692', 'User Cancel', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '2', '1', '48', 'Hyderabad', 'Bengaluru', '5692', '24 Mar', '4:07 PM', '', '', 'Oneway', '', '', '5692', '', '2136', '', '', '', '', '', '', '', '', '', ''),
(321, 'anil', 'anil86401@gmail.com', '9999999983', 'Male', 'machavaram', 'India', 'Andhra Pradesh', NULL, '2026-03-24 10:38:28', '10465', 'User Cancel', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '1', '1', '48', 'Hyderabad', 'Bengaluru', '10465', '24 Mar', '6:08 PM', '', '', 'Oneway', '', '', '10465', '', '2136', '', '', '', '', '', '', '', '', '', ''),
(328, 'Anil', 'anil86401@gmail.com', '9999999983', 'Male', 'machavaram', 'India', 'Andhra Pradesh', NULL, '2026-03-26 05:55:50', '5692', 'Failed', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '2', '1', '48', 'Hyderabad', 'Bengaluru', '5692', '27 Mar', '11:25 AM', '', '', 'Oneway', '', '', '5692', '', '2136', '', '', '', '', '2026-03-30 13:39:54', '', '', '', '100', '5692'),
(329, 'Anil', 'anil86401@gmail.com', '9999999983', 'Male', 'machavaram', 'India', 'Andhra Pradesh', '', '2026-03-26 10:53:04', '5692', 'Failed', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '2', '1', '48', 'Hyderabad', 'Bengaluru', '5692', '26 Mar', '4:05 PM', '', '', 'Oneway', '', '', '5692', '', '2136', '', '', '', '', '2026-03-27 11:30:41', '', '', '', '100', '5692'),
(331, 'Anil', 'anil86401@gmail.com', '9999999983', 'Male', 'machavaram road no 1', 'India', 'Andhra Pradesh', '', '2026-04-06 10:48:33', '5692', 'Agent Reject', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '2', '1', '48', 'Hyderabad', 'Bengaluru', '5692', '06 Apr', '3:32 PM', '', '', 'Oneway', '', '', '5692', '', '2136', '', '', '', '', '', '2026-04-06 16:19:48', '', '', '100', '5692'),
(332, 'Anil', 'anil86401@gmail.com', '9999999983', 'Male', 'machavaram road no 1', 'India', 'Andhra Pradesh', '', '2026-04-06 10:50:36', '10465', 'Agent Accepted', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '1', '1', '48', 'Hyderabad', 'Bengaluru', '10465', '06 Apr', '4:20 PM', '', '', 'Oneway', '', '', '10465', '', '2136', 'Personal Issue', 'i am not available', '', '', '', '', '', '2026-04-06 16:23:39', '100', '10465');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `bookingid` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `agentid` int(11) NOT NULL,
  `hotelDetailId` int(11) NOT NULL,
  `bookeddate` date NOT NULL,
  `username` varchar(200) NOT NULL,
  `hotelname` varchar(200) NOT NULL,
  `roomname` varchar(200) NOT NULL,
  `roomPopularType` varchar(600) NOT NULL,
  `hotelcity` varchar(200) NOT NULL,
  `hotelid` int(11) NOT NULL,
  `checkindate` date NOT NULL,
  `checkoutdate` date NOT NULL,
  `totalnightsstayed` int(11) NOT NULL,
  `adultscount` int(11) NOT NULL,
  `childrencount` int(11) NOT NULL,
  `roomscount` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `roomno` int(11) NOT NULL,
  `floorno` int(11) NOT NULL,
  `hotelimg` varchar(500) NOT NULL,
  `cancellationstatus` int(11) NOT NULL DEFAULT 1,
  `description` varchar(300) NOT NULL,
  `cancellation_reason` varchar(300) NOT NULL,
  `refundStatus` varchar(300) NOT NULL,
  `cancellationdate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`bookingid`, `userid`, `agentid`, `hotelDetailId`, `bookeddate`, `username`, `hotelname`, `roomname`, `roomPopularType`, `hotelcity`, `hotelid`, `checkindate`, `checkoutdate`, `totalnightsstayed`, `adultscount`, `childrencount`, `roomscount`, `price`, `status`, `roomno`, `floorno`, `hotelimg`, `cancellationstatus`, `description`, `cancellation_reason`, `refundStatus`, `cancellationdate`) VALUES
(248, 48, 101, 1, '2026-03-10', 'anil kumar', 'Hyatt Hyderabad Gachibowli', 'Hyatt Deluxe Balcony Room', 'Pay At Hotel Available', 'Hyderabad', 1, '2026-03-10', '2026-03-11', 1, 2, 1, 1, 1692, 'Rejected', 101, 1, 'hotel-img1.jpg', 1, '', '', '', '0000-00-00'),
(259, 48, 101, 1, '2026-03-17', 'anil kumar', 'Hyatt Hyderabad Gachibowli', 'Hyatt Deluxe Balcony Room', 'Pay At Hotel Available', 'Hyderabad', 1, '2026-03-20', '2026-03-21', 1, 2, 1, 1, 1692, 'cancelled', 101, 1, 'hotel-img1.jpg', 0, 'not available', 'change_of_plans', 'Refunded', '2026-03-17'),
(261, 48, 123, 38, '2026-03-17', 'anil kumar', 'hotel srikanya', 'AC', 'Free Breakfast Included', 'Visakhapatnam', 20, '2026-03-18', '2026-03-19', 1, 2, 0, 1, 1628, 'cancelled', 101, 1, 'ResidentialDesign.jpg', 0, 'delays', 'flight_issues', 'Refunded', '2026-03-17'),
(265, 50, 101, 1, '2026-03-18', 'bsit shravan', 'Hyatt Hyderabad Gachibowli', 'Hyatt Deluxe Balcony Room', 'Pay At Hotel Available', 'Hyderabad', 1, '2026-03-18', '2026-03-19', 1, 2, 1, 1, 1692, 'Booked', 101, 1, 'hotel-img1.jpg', 1, '', '', '', '0000-00-00'),
(266, 50, 101, 1, '2026-03-18', 'bsit shravan', 'Hyatt Hyderabad Gachibowli', 'Hyatt Deluxe Balcony Room', 'Pay At Hotel Available', 'Hyderabad', 1, '2026-03-19', '2026-03-20', 1, 2, 1, 1, 1692, 'cancelled', 101, 1, 'hotel-img1.jpg', 0, 'not available', 'change_of_plans', 'Refunded', '2026-03-18'),
(276, 48, 101, 1, '2026-03-23', 'anil kumar', 'Hyatt Hyderabad Gachibowli', 'Hyatt Deluxe Balcony Room (1)', 'Pay At Hotel Available [IDs:1|Counts:1]', 'Hyderabad', 1, '2026-03-23', '2026-03-24', 1, 2, 1, 1, 0, 'Booked', 101, 1, 'hotel-img1.jpg', 1, '', '', '', '0000-00-00'),
(278, 48, 101, 1, '2026-03-24', 'anil kumar', 'Hyatt Hyderabad Gachibowli', 'Hyatt Deluxe Balcony Room (1)', 'Pay At Hotel Available [IDs:1|Counts:1]', 'Hyderabad', 1, '2026-03-24', '2026-03-25', 1, 2, 1, 1, 1692, 'Booked', 101, 1, 'hotel-img1.jpg', 1, '', '', '', '0000-00-00'),
(280, 48, 101, 2, '2026-03-24', 'anil kumar', 'Hyatt Hyderabad Gachibowli', 'HYATT TWIN (1)', 'Free Cancellation Available [IDs:2|Counts:1]', 'Hyderabad', 1, '2026-03-28', '2026-03-29', 1, 2, 1, 1, 1692, 'cancelled', 102, 2, 'hotel-img1.jpg', 0, 'i am not ready to travel', 'change_of_plans', 'Refunded', '2026-03-24'),
(283, 48, 101, 1, '2026-03-24', 'anil kumar', 'Hyatt Hyderabad Gachibowli', 'Hyatt Deluxe Balcony Room (1), HYATT TWIN (1), HYATT TERRACE SUITE (1)', 'Pay At Hotel Available, Free Cancellation Available, Free Breakfast Included [IDs:1,2,3|Counts:1,1,1]', 'Hyderabad', 1, '2026-03-24', '2026-03-25', 1, 2, 1, 3, 4823, 'Agent Rejected', 101, 1, 'hotel-img1.jpg', 1, '', '', 'Agent Rejected', '2026-03-24'),
(284, 48, 101, 1, '2026-03-24', 'anil kumar', 'Hyatt Hyderabad Gachibowli', 'Hyatt Deluxe Balcony Room (1), HYATT TWIN (1), HYATT TERRACE SUITE (1)', 'Pay At Hotel Available, Free Cancellation Available, Free Breakfast Included [IDs:1,2,3|Counts:1,1,1]', 'Hyderabad', 1, '2026-03-24', '2026-03-25', 1, 2, 1, 3, 4823, 'Rejected', 101, 1, 'hotel-img1.jpg', 1, '', '', 'Agent Rejected', '2026-03-24'),
(286, 48, 101, 1, '2026-03-30', 'Anil Kumar', 'Hyatt Hyderabad Gachibowli', 'Hyatt Deluxe Balcony Room (1)', 'Pay At Hotel Available [IDs:1|Counts:1]', 'Hyderabad', 1, '2026-03-30', '2026-03-31', 1, 2, 1, 1, 1692, 'Booked', 101, 1, 'hotel-img1.jpg', 1, '', '', '', '0000-00-00'),
(287, 48, 101, 1, '2026-04-03', 'Anil Kumar', 'Hyatt Hyderabad Gachibowli', 'Hyatt Deluxe Balcony Room (1)', 'Pay At Hotel Available [IDs:1|Counts:1]', 'Hyderabad', 1, '2026-04-03', '2026-04-04', 1, 2, 1, 1, 1692, 'Booked', 101, 1, 'hotel-img1.jpg', 1, '', '', '', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `cabs`
--

CREATE TABLE `cabs` (
  `cabid` int(11) NOT NULL,
  `company` varchar(300) NOT NULL,
  `carName` varchar(300) NOT NULL,
  `carModel` varchar(300) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `carType` varchar(300) NOT NULL,
  `supplier` varchar(200) NOT NULL,
  `supplierPolicy` varchar(200) NOT NULL,
  `carAccessories` varchar(200) NOT NULL,
  `paymentMethod` varchar(200) NOT NULL,
  `seats` varchar(300) NOT NULL,
  `gearType` varchar(300) NOT NULL,
  `carSpaceSmall` varchar(300) NOT NULL,
  `fuel` varchar(300) NOT NULL,
  `carDescrption` varchar(300) NOT NULL,
  `waitingTime` varchar(300) NOT NULL,
  `cancelation` varchar(300) NOT NULL,
  `tax` varchar(200) NOT NULL,
  `discount` varchar(200) NOT NULL,
  `image` varchar(300) NOT NULL,
  `availability` varchar(300) NOT NULL,
  `carSpaceLarge` varchar(300) NOT NULL,
  `overview` varchar(2000) NOT NULL,
  `highlights_1` varchar(500) NOT NULL,
  `highlights_2` varchar(500) NOT NULL,
  `highlights_3` varchar(500) NOT NULL,
  `highlights_4` varchar(500) NOT NULL,
  `highlights_5` varchar(500) NOT NULL,
  `img_1` varchar(300) NOT NULL,
  `img_2` varchar(300) NOT NULL,
  `img_3` varchar(300) NOT NULL,
  `carmanufactureyear` int(11) NOT NULL,
  `version` varchar(300) NOT NULL,
  `mileage` int(11) NOT NULL,
  `rating` varchar(100) NOT NULL,
  `hourlykm` varchar(255) NOT NULL DEFAULT 'rs/km after',
  `hourlymin` varchar(255) NOT NULL,
  `hours` varchar(255) NOT NULL,
  `cabPrice` varchar(500) NOT NULL,
  `membership` varchar(255) NOT NULL,
  `rides` int(255) NOT NULL,
  `distance` varchar(25) NOT NULL,
  `pickup` varchar(255) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `review` varchar(255) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `ownermail` varchar(255) NOT NULL,
  `CabStatus` varchar(255) NOT NULL DEFAULT 'Active',
  `hourlyRs` varchar(255) NOT NULL,
  `hourlyKms` varchar(255) NOT NULL,
  `allowances` varchar(255) NOT NULL DEFAULT '205',
  `RefundType` varchar(255) NOT NULL DEFAULT 'Refundable',
  `VehicleNumber` varchar(255) NOT NULL DEFAULT 'AP 27 AB 0001'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cabs`
--

INSERT INTO `cabs` (`cabid`, `company`, `carName`, `carModel`, `location`, `carType`, `supplier`, `supplierPolicy`, `carAccessories`, `paymentMethod`, `seats`, `gearType`, `carSpaceSmall`, `fuel`, `carDescrption`, `waitingTime`, `cancelation`, `tax`, `discount`, `image`, `availability`, `carSpaceLarge`, `overview`, `highlights_1`, `highlights_2`, `highlights_3`, `highlights_4`, `highlights_5`, `img_1`, `img_2`, `img_3`, `carmanufactureyear`, `version`, `mileage`, `rating`, `hourlykm`, `hourlymin`, `hours`, `cabPrice`, `membership`, `rides`, `distance`, `pickup`, `destination`, `review`, `driver_id`, `ownermail`, `CabStatus`, `hourlyRs`, `hourlyKms`, `allowances`, `RefundType`, `VehicleNumber`) VALUES
(1, 'Tata', 'Nano', 'SUV', 'hyderabad', 'AC', 'Easirent', 'Price', 'SunShades', 'Pay at pick-up', '6 Seats', 'Manual', '1 Large Bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '14', '', 'Available', '1 Large Bag', 'However, reviewers tend to be distracted by comprehensible content, say, a random text copied from a newspaper or the internet. The are likely to focus on the text, disregarding the layout and its elements. Besides, random text risks to be unintendedly humorous or offensive, an unacceptable risk in corporate environments. Lorem ipsum and its many variants have been employed since the early 1960ies, and quite likely since the sixteenth century.', 'A fantastic experience at the Niagara Falls', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'Wonderful experience at the Harborfront', 'Splendid experiences with the City tours.', '', '', '', 2020, '2nd Top', 15, '4.5', 'rs/km after ', '3.0 per min after ', '', '20', 'Gold', 75, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '201', 1, 'bsits@gmail.com', 'Active', '25', '10', '200', 'Refundable', 'AP37AB0001'),
(2, 'Maruthi', 'Swift', 'HATCHBACK', 'hyderabad', 'AC', 'Hertz', 'Price', 'Charging Port', 'Prepay Online', '5 Seats', 'Manual', '1 Large Bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '15', 'car2.jpg', 'Available', '1 Large Bag', 'India is a developing country with more than 1.38 billion people. Majority on them are working and  belong to middle class or upper middle class. It is also well-known fact that majority of the Indian  women living in cities are working and contribute to the GDP of the country. The working women  mostly depend on the public services finding it to be the safest and the cheapest mode of  transportation to their work places. The introduction of online cab services has replaced the usage  of public transportation because of ease of booking, cheaper fares and safe mode of transport.', 'Breathtaking views at the Night at Niagara Falls', 'Splendid experiences with the City tours.', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'Wonderful experience at the Harborfront', '', '', '', 2020, 'Top End', 18, '5', ' rs/km after ', '5.63 per min after ', '1hr', '11', 'Gold', 79, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '240', 1, 'bsit@gmail.com', 'Active', '47.8', '10', '200', 'Non-Refundable', 'AP27AB0002'),
(3, 'Hyundai', 'Creta', 'Sedan', 'kakinada', 'Non AC', 'National', 'Instant Confirmation', 'SunShades', 'Prepaid Deposit', '4 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '10', 'car3.jpg', 'available', '1 small bag', 'Online taxi booking not only helps you with best prices but also helps you with the convenience of  paying through multiple payment options (like Debit Card, Credit Card, E-Wallets etc.). You can  easily compare prices and choose various categories of cabs like Hatchback cars, Sedan and SUV.  This study is focused to identify the preference of customers towards the various cab services at  Chennai. In Chennai city the lot of employee are work for different districts, State, country so the no  possible to being with there own vehicle. So there cheap & best option will the cab services.', 'All led out world this music while asked.', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'Wonderful experience at the Harborfront', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2021, 'Basic', 12, '5', 'rs/km after ', '3.0 per min after ', '2hr', '10', 'Platinum', 90, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '504', 1, 'bsit@gmail.com', 'Active', '20', '20', '200', 'Non-Refundable', 'AP 27 AB 0002'),
(5, 'Toyota', 'Innova', 'SUV', 'rajahmundry', 'AC', 'SIXT', 'Instant Confirmation', 'Charging Port', 'Prepaid Deposit', '6 Seats', 'Manual', '', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '10', '', 'Yes', '', 'Concept of organized rental cab was introduced to Indian consumer in 2004 when Meru cab service  was launched in major metro cities of India and then almost after six years App based rental cab  service was introduced in Indian market. Among various transportation mode cab service gained  popularity because of its advantage of door-to-door service and now because of technological  advancement customers were able to book cabs at competitive price in just one click using their  smart phones. ', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', '', '', '', 2000, 'LXI', 0, '1', 'rs/km after ', '2.73 per min after ', '', '14', 'Silver', 50, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '504', 2, 'chotu@gmail.com', 'Active', '27.3', '40', '200', 'Non-Refundable', 'AP 27 AB 0003'),
(7, 'Kia', 'Seltos', 'SUV', 'Annavaram', 'AC', 'Avis', 'Price', 'Medical Kit', 'Prepay Online', '4 Seats', 'Manual', '1 small bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '10', '7', 'car7.jpg', 'Not Available', '1 large bag', 'the purpose of this paper is to study the factors  influencing the consumers while selecting cab services. The dependent variable is ‘coupon  redemption behavior’ and independent variables are innovativeness and price consciousness. The  relationship between dependent and independent variables are empirically verified through  statistical methods. The statistical tools like correlation, regression and descriptive statistics are  used for data analysis. ', 'All led out world this music while asked.', 'Breathtaking views at the Night at Niagara Falls', ' comprehensible content, say, a random text', 'Splendid experiences with the City tours.', 'A fantastic experience at the Niagara Falls', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2012, '3rd Top', 12, '1', 'rs/km after ', '2.0 per min after', '6hr', '16', 'Silver', 30, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '10', 2, '', 'Active', '20', '60', '200', 'Non-Refundable', 'AP 27 AB 0004'),
(9, 'Toyota ', 'Camry', 'Coupe', 'Tuni', 'AC', 'Easirent', 'Price', 'SunShades', 'Prepaid Deposit', '4 Seats', 'Manual', '2 Small Bag', 'Petro', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '2', '1', 'car9.jpg', 'NotAvailable', '2 Large Bag', 'jcjlajlcljal jaljdvl', 'bjcaljd', 'ndvknkvn', 'nvknknv', 'sjlslfs', 'sgfsf', 'car5.jpg', 'car7.jpeg', 'car12.jpg', 2020, 'basic', 12, '1', 'rs/km after ', '3.0 per min after', '6hr', '18', 'Silver', 10, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '10', 2, '', 'Active', '30', '60', '205', 'Non-Refundable', 'AP 27 AB 0005'),
(10, 'Honda', 'Civic', 'SUV', 'chennai', 'Non-AC', 'Easirent', 'Price', 'SunShades', 'Pay at pick-up', '4 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '14', 'car10.jpg', 'available', '1 small bag', 'However, reviewers tend to be distracted by comprehensible content, say, a random text copied from a newspaper or the internet. The are likely to focus on the text, disregarding the layout and its elements. Besides, random text risks to be unintendedly humorous or offensive, an unacceptable risk in corporate environments. Lorem ipsum and its many variants have been employed since the early 1960ies, and quite likely since the sixteenth century.', 'A fantastic experience at the Niagara Falls', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'Wonderful experience at the Harborfront', 'Splendid experiences with the City tours.', 'car2.jpg', 'car3.jpg', 'car4.jpeg', 2020, '2nd Top', 15, '3.5', 'rs/km after ', '3.0 per min after ', '1hr', '25', 'Gold', 175, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '121', 2, '', 'Active', '30', '10', '205', 'Non-Refundable', 'AP 27 AB 0006'),
(12, 'Volkswagen ', 'Polo', 'Sedan', 'Gajuwaka', 'Non AC', 'National', 'Instant Confirmation', 'SunShades', 'Prepaid Deposit', '4 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '8', '20', 'car12.jpg', 'available', '1 small bag', 'Online taxi booking not only helps you with best prices but also helps you with the convenience of  paying through multiple payment options (like Debit Card, Credit Card, E-Wallets etc.). You can  easily compare prices and choose various categories of cabs like Hatchback cars, Sedan and SUV.  This study is focused to identify the preference of customers towards the various cab services at  Chennai. In Chennai city the lot of employee are work for different districts, State, country so the no  possible to being with there own vehicle. So there cheap & best option will the cab services.', 'All led out world this music while asked.', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'Wonderful experience at the Harborfront', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2021, 'Basic', 12, '5', 'rs/km after ', '3.0 per min after ', '2hr', '18', 'Platinum', 490, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '651', 1, '', 'Active', '20.0', '20', '205', 'Non-Refundable', 'AP 27 AB 0007'),
(14, 'Renault ', 'Kwid', 'SUV', 'Visakhapatnam', 'AC', 'SIXT', 'Instant Confirmation', 'Charging Port', 'Prepaid Deposit', '6 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '10', 'car14.jpg', 'available', '1 small bag', 'Concept of organized rental cab was introduced to Indian consumer in 2004 when Meru cab service  was launched in major metro cities of India and then almost after six years App based rental cab  service was introduced in Indian market. Among various transportation mode cab service gained  popularity because of its advantage of door-to-door service and now because of technological  advancement customers were able to book cabs at competitive price in just one click using their  smart phones. ', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'car1.jpg', 'car2.jpg', 'car3.jpg', 2000, 'LXI', 16, '3.5', 'rs/km after ', '2.73 per min after ', '4hr', '22', 'Gold', 155, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '101', 1, '', 'Active', '20.2', '40', '203', 'Non-Refundable', 'AP 27 AB 0008'),
(16, 'Toyota ', 'Camry', 'SUV', 'Visakhapatnam', 'AC', 'Easirent', 'Price', 'SunShades', 'Pay at pick-up', '6 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '10', 'car1.jpg', 'available', '1 small bag', 'However, reviewers tend to be distracted by comprehensible content, say, a random text copied from a newspaper or the internet. The are likely to focus on the text, disregarding the layout and its elements. Besides, random text risks to be unintendedly humorous or offensive, an unacceptable risk in corporate environments. Lorem ipsum and its many variants have been employed since the early 1960ies, and quite likely since the sixteenth century.', 'A fantastic experience at the Niagara Falls', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'Wonderful experience at the Harborfront', 'Splendid experiences with the City tours.', 'car2.jpg', 'car3.jpg', 'car4.jpeg', 2020, '2nd Top', 15, '3.5', 'rs/km after ', '3.0 per min after ', '1hr', '20', 'Gold', 75, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '201', 2, 'bsit@gmail.com', 'Active', '20.4', '12', '205', 'Non-Refundable', 'AP 27 AB 0009'),
(17, 'Honda ', 'Civic', 'HATCHBACK', 'kakinada', 'AC', 'Hertz', 'Price', 'Charging Port', 'Prepay Online', '4 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '9', 'car2.jpg', 'available', '1 small bag', 'India is a developing country with more than 1.38 billion people. Majority on them are working and  belong to middle class or upper middle class. It is also well-known fact that majority of the Indian  women living in cities are working and contribute to the GDP of the country. The working women  mostly depend on the public services finding it to be the safest and the cheapest mode of  transportation to their work places. The introduction of online cab services has replaced the usage  of public transportation because of ease of booking, cheaper fares and safe mode of transport.', 'Breathtaking views at the Night at Niagara Falls', 'Splendid experiences with the City tours.', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'Wonderful experience at the Harborfront', 'car6.jpg', 'car8.jprg', 'car9.jpeg', 2020, 'Top End', 18, '3.5', 'rs/km after ', '5.63 per min after ', '1hr', '11', 'Gold', 79, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '240', 2, 'bsit@gmail.com', 'Active', '20.5', '13', '206', 'Non-Refundable', 'AP 27 AB 0009'),
(18, 'Ford ', 'Mustang', 'Sedan', 'uttarpradesh', 'Non AC', 'National', 'Instant Confirmation', 'SunShades', 'Prepaid Deposit', '6 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '8', 'car3.jpg', 'available', '1 small bag', 'Online taxi booking not only helps you with best prices but also helps you with the convenience of  paying through multiple payment options (like Debit Card, Credit Card, E-Wallets etc.). You can  easily compare prices and choose various categories of cabs like Hatchback cars, Sedan and SUV.  This study is focused to identify the preference of customers towards the various cab services at  Chennai. In Chennai city the lot of employee are work for different districts, State, country so the no  possible to being with there own vehicle. So there cheap & best option will the cab services.', 'All led out world this music while asked.', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'Wonderful experience at the Harborfront', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2021, 'Basic', 12, '5', 'rs/km after ', '3.0 per min after ', '2hr', '10', 'Platinum', 90, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '504', 1, 'bsit@gmail.com', 'Active', '20.6', '14', '208', 'Refundable', 'AP 27 AB 0010'),
(20, 'BMW ', '3 Series', 'SUV', 'Mumbai', 'AC', 'SIXT', 'Instant Confirmation', 'Charging Port', 'Prepaid Deposit', '6 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '13', 'car5.jpg', 'available', '1 small bag', 'Concept of organized rental cab was introduced to Indian consumer in 2004 when Meru cab service  was launched in major metro cities of India and then almost after six years App based rental cab  service was introduced in Indian market. Among various transportation mode cab service gained  popularity because of its advantage of door-to-door service and now because of technological  advancement customers were able to book cabs at competitive price in just one click using their  smart phones. ', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'car1.jpg', 'car2.jpg', 'car3.jpg', 2000, 'LXI', 16, '1', 'rs/km after ', '2.73 per min after ', '4hr', '14', 'Silver', 50, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '504', 1, '', 'Active', '20.8', '16', '209', 'Refundable', 'AP 27 AB 00011'),
(22, 'Tesla', 'Model S', 'SUV', 'vizianagaram', 'AC', 'Avis', 'Price', 'Medical Kit', 'Prepay Online', '6 Seats', 'Manual', '1 small bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '10', '20', 'car7.jpg', 'Not Available', '1 large bag', 'the purpose of this paper is to study the factors  influencing the consumers while selecting cab services. The dependent variable is ‘coupon  redemption behavior’ and independent variables are innovativeness and price consciousness. The  relationship between dependent and independent variables are empirically verified through  statistical methods. The statistical tools like correlation, regression and descriptive statistics are  used for data analysis. ', 'All led out world this music while asked.', 'Breathtaking views at the Night at Niagara Falls', ' comprehensible content, say, a random text', 'Splendid experiences with the City tours.', 'A fantastic experience at the Niagara Falls', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2012, '3rd Top', 12, '1', 'rs/km after ', '', '', '16', 'Silver', 30, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '10', 2, '', 'Active', '21', '18', '200', 'Refundable', 'AP 27 AB 0012'),
(24, 'Toyota ', 'Camry', 'Coupe', 'vizianagaram', 'AC', 'Easirent', 'Price', 'SunShades', 'Prepaid Deposit', '4 Seats', 'Manual', '2 Small Bag', 'Petro', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '2', '13', 'car9.jpg', 'NotAvailable', '2 Large Bag', 'jcjlajlcljal jaljdvl', 'bjcaljd', 'ndvknkvn', 'nvknknv', 'sjlslfs', 'sgfsf', 'car5.jpg', 'car7.jpeg', 'car12.jpg', 2020, 'basic', 12, '1', 'rs/km after ', '', '', '18', 'Silver', 10, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '10', 1, '', 'Active', '41', '20', '20', 'Refundable', 'AP 27 AB 0013'),
(25, 'Honda', 'Civic', 'SUV', 'maharashtra', 'AC', 'Easirent', 'Price', 'SunShades', 'Pay at pick-up', '6 Seats', 'Manual', '1 Large Bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '32', 'car10.jpg', 'Available', '1 Large Bag', 'However, reviewers tend to be distracted by comprehensible content, say, a random text copied from a newspaper or the internet. The are likely to focus on the text, disregarding the layout and its elements. Besides, random text risks to be unintendedly humorous or offensive, an unacceptable risk in corporate environments. Lorem ipsum and its many variants have been employed since the early 1960ies, and quite likely since the sixteenth century.', 'A fantastic experience at the Niagara Falls', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'Wonderful experience at the Harborfront', 'Splendid experiences with the City tours.', '', '', '', 2020, '2nd Top', 15, '3.5', 'rs/km after ', '3.0 per min after ', '1hr', '25', 'Gold', 175, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '121', 1, '', 'Active', '25', '10', '200', 'Refundable', 'AP27AB0014'),
(27, 'Tesla ', 'Model S\n', 'Sedan', 'visakhapatnam', 'Non AC', 'National', 'Instant Confirmation', 'SunShades', 'Prepaid Deposit', '6 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '8', '23', 'car12.jpg', 'available', '1 small bag', 'Online taxi booking not only helps you with best prices but also helps you with the convenience of  paying through multiple payment options (like Debit Card, Credit Card, E-Wallets etc.). You can  easily compare prices and choose various categories of cabs like Hatchback cars, Sedan and SUV.  This study is focused to identify the preference of customers towards the various cab services at  Chennai. In Chennai city the lot of employee are work for different districts, State, country so the no  possible to being with there own vehicle. So there cheap & best option will the cab services.', 'All led out world this music while asked.', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'Wonderful experience at the Harborfront', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2021, 'Basic', 12, '5', 'rs/km after ', '3.0 per min after ', '2hr', '18', 'Platinum', 490, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '651', 2, '', 'Active', '22.2', '22', '205', 'Refundable', 'AP 27 AB 0015'),
(29, 'Hyundai ', 'Sonata', 'SUV', 'visakhapatnam', 'AC', 'SIXT', 'Instant Confirmation', 'Charging Port', 'Prepaid Deposit', '6 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '32', 'car14.jpg', 'available', '1 small bag', 'Concept of organized rental cab was introduced to Indian consumer in 2004 when Meru cab service  was launched in major metro cities of India and then almost after six years App based rental cab  service was introduced in Indian market. Among various transportation mode cab service gained  popularity because of its advantage of door-to-door service and now because of technological  advancement customers were able to book cabs at competitive price in just one click using their  smart phones. ', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'car1.jpg', 'car2.jpg', 'car3.jpg', 2000, 'LXI', 16, '3.5', 'rs/km after ', '2.73 per min after ', '4hr', '22', 'Gold', 155, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '101', 1, '', 'Active', '21.3', '24', '206', 'Refundable', 'AP 27 AB 0016'),
(31, 'Subaru ', 'Outback', 'SUV', 'maharashtra', 'Non AC', 'Easirent', 'Price', 'SunShades', 'Pay at pick-up', '6 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '12', 'car1.jpg', 'available', '1 small bag', 'However, reviewers tend to be distracted by comprehensible content, say, a random text copied from a newspaper or the internet. The are likely to focus on the text, disregarding the layout and its elements. Besides, random text risks to be unintendedly humorous or offensive, an unacceptable risk in corporate environments. Lorem ipsum and its many variants have been employed since the early 1960ies, and quite likely since the sixteenth century.', 'A fantastic experience at the Niagara Falls', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'Wonderful experience at the Harborfront', 'Splendid experiences with the City tours.', 'car2.jpg', 'car3.jpg', 'car4.jpeg', 2020, '2nd Top', 15, '3.5', 'rs/km after ', '3.0 per min after ', '1hr', '20', 'Gold', 75, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '201', 1, 'bsit@gmail.com', 'Active', '21.4', '26', '211', 'Refundable', 'AP 27 AB 0017'),
(32, 'Mazda ', 'MX-5', 'HATCHBACK', 'maharashtra', 'AC', 'Hertz', 'Price', 'Charging Port', 'Prepay Online', '4 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '18', 'car2.jpg', 'available', '1 small bag', 'India is a developing country with more than 1.38 billion people. Majority on them are working and  belong to middle class or upper middle class. It is also well-known fact that majority of the Indian  women living in cities are working and contribute to the GDP of the country. The working women  mostly depend on the public services finding it to be the safest and the cheapest mode of  transportation to their work places. The introduction of online cab services has replaced the usage  of public transportation because of ease of booking, cheaper fares and safe mode of transport.', 'Breathtaking views at the Night at Niagara Falls', 'Splendid experiences with the City tours.', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'Wonderful experience at the Harborfront', 'car6.jpg', 'car8.jprg', 'car9.jpeg', 2020, 'Top End', 18, '3.5', 'rs/km after ', '5.63 per min after ', '1hr', '11', 'Gold', 79, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '240', 1, 'bsit@gmail.com', 'Active', '21.5', '27', '215', 'Refundable', 'AP 27 AB 0018'),
(33, 'Jeep ', 'Wrangler', 'Sedan', 'Delhi', 'Non AC', 'National', 'Instant Confirmation', 'SunShades', 'Prepaid Deposit', '6 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '12', 'car3.jpg', 'available', '1 small bag', 'Online taxi booking not only helps you with best prices but also helps you with the convenience of  paying through multiple payment options (like Debit Card, Credit Card, E-Wallets etc.). You can  easily compare prices and choose various categories of cabs like Hatchback cars, Sedan and SUV.  This study is focused to identify the preference of customers towards the various cab services at  Chennai. In Chennai city the lot of employee are work for different districts, State, country so the no  possible to being with there own vehicle. So there cheap & best option will the cab services.', 'All led out world this music while asked.', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'Wonderful experience at the Harborfront', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2021, 'Basic', 12, '5', 'rs/km after ', '3.0 per min after ', '2hr', '10', 'Platinum', 90, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '504', 1, 'bsit@gmail.com', 'Active', '21.6', '28', '248', 'Refundable', 'AP 27 AB 0019'),
(35, 'Dodge ', 'Challenger', 'SUV', 'Delhi', 'AC', 'SIXT', 'Instant Confirmation', 'Charging Port', 'Prepaid Deposit', '4 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '14', 'car5.jpg', 'available', '1 small bag', 'Concept of organized rental cab was introduced to Indian consumer in 2004 when Meru cab service  was launched in major metro cities of India and then almost after six years App based rental cab  service was introduced in Indian market. Among various transportation mode cab service gained  popularity because of its advantage of door-to-door service and now because of technological  advancement customers were able to book cabs at competitive price in just one click using their  smart phones. ', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'car1.jpg', 'car2.jpg', 'car3.jpg', 2000, 'LXI', 16, '1', 'rs/km after ', '2.73 per min after ', '4hr', '14', 'Silver', 50, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '504', 2, '', 'Active', '21.8', '30', '289', 'Refundable', 'AP 27 AB 0020'),
(37, 'Lexus ', 'RX', 'SUV', 'uttarpradesh', 'AC', 'Avis', 'Price', 'Medical Kit', 'Prepay Online', '4 Seats', 'Manual', '1 small bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '10', '10', 'car7.jpg', 'Not Available', '1 Large Bag', 'the purpose of this paper is to study the factors  influencing the consumers while selecting cab services. The dependent variable is ‘coupon  redemption behavior’ and independent variables are innovativeness and price consciousness. The  relationship between dependent and independent variables are empirically verified through  statistical methods. The statistical tools like correlation, regression and descriptive statistics are  used for data analysis. ', 'All led out world this music while asked.', 'Breathtaking views at the Night at Niagara Falls', ' comprehensible content, say, a random text', 'Splendid experiences with the City tours.', 'A fantastic experience at the Niagara Falls', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2012, '3rd Top', 12, '1', 'rs/km after ', '', '', '16', 'Silver', 30, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '10', 1, '', 'Active', '30.0', '34', '248', 'Refundable', 'AP 27 AB 0021'),
(39, 'Acura ', 'MDX', 'Coupe', 'uttarpradesh', 'AC', 'Easirent', 'Price', 'SunShades', 'Prepaid Deposit', '4 Seats', 'Manual', '2 Small Bag', 'Petro', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '2', '14', 'car9.jpg', 'Not Available', '2 Large Bag', 'jcjlajlcljal jaljdvl', 'bjcaljd', 'ndvknkvn', 'nvknknv', 'sjlslfs', 'sgfsf', 'car5.jpg', 'car7.jpeg', 'car12.jpg', 2020, 'basic', 12, '1', 'rs/km after ', '', '', '18', 'Silver', 10, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '10', 1, '', 'Active', '31.2', '2', '289', 'Refundable', 'AP 27 AB 0022'),
(40, 'Volvo ', 'XC90', 'SUV', 'Ameerpet', 'Non-AC', 'Easirent', 'Price', 'SunShades', 'Pay at pick-up', '6 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '16', 'car10.jpg', 'available', '1 small bag', 'However, reviewers tend to be distracted by comprehensible content, say, a random text copied from a newspaper or the internet. The are likely to focus on the text, disregarding the layout and its elements. Besides, random text risks to be unintendedly humorous or offensive, an unacceptable risk in corporate environments. Lorem ipsum and its many variants have been employed since the early 1960ies, and quite likely since the sixteenth century.', 'A fantastic experience at the Niagara Falls', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'Wonderful experience at the Harborfront', 'Splendid experiences with the City tours.', 'car2.jpg', 'car3.jpg', 'car4.jpeg', 2020, '2nd Top', 15, '3.5', 'rs/km after ', '3.0 per min after ', '1hr', '25', 'Gold', 175, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '121', 1, '', 'Active', '31.3', '3', '268', 'Refundable', 'AP 27 AB 0023'),
(42, 'Land Rover', 'Range Rover', 'Sedan', 'hitech city', 'Non AC', 'National', 'Instant Confirmation', 'SunShades', 'Prepaid Deposit', '6 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '8', '24', 'car12.jpg', 'available', '1 small bag', 'Online taxi booking not only helps you with best prices but also helps you with the convenience of  paying through multiple payment options (like Debit Card, Credit Card, E-Wallets etc.). You can  easily compare prices and choose various categories of cabs like Hatchback cars, Sedan and SUV.  This study is focused to identify the preference of customers towards the various cab services at  Chennai. In Chennai city the lot of employee are work for different districts, State, country so the no  possible to being with there own vehicle. So there cheap & best option will the cab services.', 'All led out world this music while asked.', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'Wonderful experience at the Harborfront', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2021, 'Basic', 12, '5', 'rs/km after ', '3.0 per min after ', '2hr', '18', 'Platinum', 490, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '651', 1, '', 'Active', '31.4', '6', '266', 'Refundable', 'AP 27 AB 0024'),
(44, 'Ferrari ', '488', 'SUV', 'begumpet', 'AC', 'SIXT', 'Instant Confirmation', 'Charging Port', 'Prepaid Deposit', '6 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '12', 'car14.jpg', 'available', '1 small bag', 'Concept of organized rental cab was introduced to Indian consumer in 2004 when Meru cab service  was launched in major metro cities of India and then almost after six years App based rental cab  service was introduced in Indian market. Among various transportation mode cab service gained  popularity because of its advantage of door-to-door service and now because of technological  advancement customers were able to book cabs at competitive price in just one click using their  smart phones. ', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'car1.jpg', 'car2.jpg', 'car3.jpg', 2000, 'LXI', 16, '3.5', 'rs/km after ', '2.73 per min after ', '4hr', '22', 'Gold', 155, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '101', 1, '', 'Active', '31.5', '6', '244', 'Refundable', 'AP 27 AB 0025'),
(46, 'Aston Martin', 'DB11', 'SUV', 'secunderabad', 'Non AC', 'Easirent', 'Price', 'SunShades', 'Pay at pick-up', '6 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '19', 'car1.jpg', 'available', '1 small bag', 'However, reviewers tend to be distracted by comprehensible content, say, a random text copied from a newspaper or the internet. The are likely to focus on the text, disregarding the layout and its elements. Besides, random text risks to be unintendedly humorous or offensive, an unacceptable risk in corporate environments. Lorem ipsum and its many variants have been employed since the early 1960ies, and quite likely since the sixteenth century.', 'A fantastic experience at the Niagara Falls', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'Wonderful experience at the Harborfront', 'Splendid experiences with the City tours.', 'car2.jpg', 'car3.jpg', 'car4.jpeg', 2020, '2nd Top', 15, '3.5', 'rs/km after ', '3.0 per min after ', '1hr', '20', 'Gold', 75, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '201', 1, 'bsit@gmail.com', 'Active', '31.7', '8', '201', 'Refundable', 'AP 27 AB 0026'),
(47, 'McLaren ', '720S', 'HATCHBACK', 'secunderabad', 'AC', 'Hertz', 'Price', 'Charging Port', 'Prepay Online', '4 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '13', 'car2.jpg', 'available', '1 small bag', 'India is a developing country with more than 1.38 billion people. Majority on them are working and  belong to middle class or upper middle class. It is also well-known fact that majority of the Indian  women living in cities are working and contribute to the GDP of the country. The working women  mostly depend on the public services finding it to be the safest and the cheapest mode of  transportation to their work places. The introduction of online cab services has replaced the usage  of public transportation because of ease of booking, cheaper fares and safe mode of transport.', 'Breathtaking views at the Night at Niagara Falls', 'Splendid experiences with the City tours.', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'Wonderful experience at the Harborfront', 'car6.jpg', 'car8.jprg', 'car9.jpeg', 2020, 'Top End', 18, '3.5', 'rs/km after ', '5.63 per min after ', '1hr', '11', 'Gold', 79, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '240', 1, 'bsit@gmail.com', 'Active', '31.8', '9', '202', 'Refundable', 'AP 27 AB 0027'),
(48, 'Rolls-Royce', 'Phantom', 'Sedan', 'hitech city', 'Non AC', 'National', 'Instant Confirmation', 'SunShades', 'Prepaid Deposit', '6 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '20', 'car3.jpg', 'available', '1 small bag', 'Online taxi booking not only helps you with best prices but also helps you with the convenience of  paying through multiple payment options (like Debit Card, Credit Card, E-Wallets etc.). You can  easily compare prices and choose various categories of cabs like Hatchback cars, Sedan and SUV.  This study is focused to identify the preference of customers towards the various cab services at  Chennai. In Chennai city the lot of employee are work for different districts, State, country so the no  possible to being with there own vehicle. So there cheap & best option will the cab services.', 'All led out world this music while asked.', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'Wonderful experience at the Harborfront', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2021, 'Basic', 12, '5', 'rs/km after ', '3.0 per min after ', '2hr', '10', 'Platinum', 90, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '504', 1, 'bsit@gmail.com', 'Active', '31.9', '10', '206', 'Refundable', 'AP 27 AB 0028'),
(50, 'Maserati ', 'Ghibli', 'SUV', 'begumpet', 'AC', 'SIXT', 'Instant Confirmation', 'Charging Port', 'Prepaid Deposit', '6 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '19', 'car5.jpg', 'available', '1 small bag', 'Concept of organized rental cab was introduced to Indian consumer in 2004 when Meru cab service  was launched in major metro cities of India and then almost after six years App based rental cab  service was introduced in Indian market. Among various transportation mode cab service gained  popularity because of its advantage of door-to-door service and now because of technological  advancement customers were able to book cabs at competitive price in just one click using their  smart phones. ', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'car1.jpg', 'car2.jpg', 'car3.jpg', 2000, 'LXI', 16, '1', 'rs/km after ', '2.73 per min after ', '4hr', '14', 'Silver', 50, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '504', 1, '', 'Active', '41.1', '2', '302', 'Refundable', 'AP 27 AB 0029'),
(52, 'Fiat ', '500', 'SUV', 'jubilee hills', 'AC', 'Avis', 'Price', 'Medical Kit', 'Prepay Online', '6 Seats', 'Manual', '1 small bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '10', '19', 'car7.jpg', 'Not Available', '1 large bag', 'the purpose of this paper is to study the factors  influencing the consumers while selecting cab services. The dependent variable is ‘coupon  redemption behavior’ and independent variables are innovativeness and price consciousness. The  relationship between dependent and independent variables are empirically verified through  statistical methods. The statistical tools like correlation, regression and descriptive statistics are  used for data analysis. ', 'All led out world this music while asked.', 'Breathtaking views at the Night at Niagara Falls', ' comprehensible content, say, a random text', 'Splendid experiences with the City tours.', 'A fantastic experience at the Niagara Falls', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2012, '3rd Top', 12, '1', 'rs/km after ', '', '', '16', 'Silver', 30, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '10', 1, '', 'Active', '41.3', '4', '555', 'Refundable', 'AP 27 AB 0030'),
(54, 'Smart ', 'Fortwo', 'Coupe', 'jubilee hills', 'AC', 'Easirent', 'Price', 'SunShades', 'Prepaid Deposit', '4 Seats', 'Manual', '2 Small Bag', 'Petro', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '2', '15', 'car9.jpg', 'NotAvailable', '2 Large Bag', 'jcjlajlcljal jaljdvl', 'bjcaljd', 'ndvknkvn', 'nvknknv', 'sjlslfs', 'sgfsf', 'car5.jpg', 'car7.jpeg', 'car12.jpg', 2020, 'basic', 12, '1', 'rs/km after ', '', '', '18', 'Silver', 10, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '10', 1, '', 'Active', '41.5', '6', '270', 'Refundable', 'AP 27 AB 0031'),
(55, 'Ford ', 'F-150', 'SUV', 'medchal', 'Non-AC', 'Easirent', 'Price', 'SunShades', 'Pay at pick-up', '4 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '5', 'car10.jpg', 'available', '1 small bag', 'However, reviewers tend to be distracted by comprehensible content, say, a random text copied from a newspaper or the internet. The are likely to focus on the text, disregarding the layout and its elements. Besides, random text risks to be unintendedly humorous or offensive, an unacceptable risk in corporate environments. Lorem ipsum and its many variants have been employed since the early 1960ies, and quite likely since the sixteenth century.', 'A fantastic experience at the Niagara Falls', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'Wonderful experience at the Harborfront', 'Splendid experiences with the City tours.', 'car2.jpg', 'car3.jpg', 'car4.jpeg', 2020, '2nd Top', 15, '3.5', 'rs/km after ', '3.0 per min after ', '1hr', '25', 'Gold', 175, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '121', 1, '', 'Active', '41.6', '7', '271', 'Refundable', 'AP 27 AB 0032'),
(57, 'Ram ', '1500', 'Sedan', 'medchal', 'Non AC', 'National', 'Instant Confirmation', 'SunShades', 'Prepaid Deposit', '4 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '8', '21', 'car12.jpg', 'available', '1 small bag', 'Online taxi booking not only helps you with best prices but also helps you with the convenience of  paying through multiple payment options (like Debit Card, Credit Card, E-Wallets etc.). You can  easily compare prices and choose various categories of cabs like Hatchback cars, Sedan and SUV.  This study is focused to identify the preference of customers towards the various cab services at  Chennai. In Chennai city the lot of employee are work for different districts, State, country so the no  possible to being with there own vehicle. So there cheap & best option will the cab services.', 'All led out world this music while asked.', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'Wonderful experience at the Harborfront', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2021, 'Basic', 12, '5', 'rs/km after ', '3.0 per min after ', '2hr', '18', 'Platinum', 490, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '651', 1, '', 'Active', '41.8', '9', '273', 'Refundable', 'AP 27 AB 0033'),
(59, 'Nissan ', 'Frontier', 'SUV', 'yendada', 'AC', 'SIXT', 'Instant Confirmation', 'Charging Port', 'Prepaid Deposit', '6 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '14', 'car14.jpg', 'available', '1 small bag', 'Concept of organized rental cab was introduced to Indian consumer in 2004 when Meru cab service  was launched in major metro cities of India and then almost after six years App based rental cab  service was introduced in Indian market. Among various transportation mode cab service gained  popularity because of its advantage of door-to-door service and now because of technological  advancement customers were able to book cabs at competitive price in just one click using their  smart phones. ', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'car1.jpg', 'car2.jpg', 'car3.jpg', 2000, 'LXI', 16, '3.5', 'rs/km after ', '2.73 per min after ', '4hr', '22', 'Gold', 155, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '101', 1, '', 'Active', '41.9', '9', '275', 'Refundable', 'AP 27 AB 0034'),
(61, 'GMC ', 'Canyon', 'SUV', 'madhurawada', 'Non AC', 'Easirent', 'Price', 'SunShades', 'Pay at pick-up', '4 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '18', 'car1.jpg', 'available', '1 small bag', 'However, reviewers tend to be distracted by comprehensible content, say, a random text copied from a newspaper or the internet. The are likely to focus on the text, disregarding the layout and its elements. Besides, random text risks to be unintendedly humorous or offensive, an unacceptable risk in corporate environments. Lorem ipsum and its many variants have been employed since the early 1960ies, and quite likely since the sixteenth century.', 'A fantastic experience at the Niagara Falls', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'Wonderful experience at the Harborfront', 'Splendid experiences with the City tours.', 'car2.jpg', 'car3.jpg', 'car4.jpeg', 2020, '2nd Top', 15, '3.5', 'rs/km after ', '3.0 per min after ', '1hr', '20', 'Gold', 75, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '201', 1, 'bsit@gmail.com', 'Active', '10.1', '7', '277', 'Refundable', 'AP 27 AB 0035'),
(62, 'Jeep ', 'Gladiator', 'HATCHBACK', 'jagadama junction', 'AC', 'Hertz', 'Price', 'Charging Port', 'Prepay Online', '6 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '10', 'car2.jpg', 'available', '1 small bag', 'India is a developing country with more than 1.38 billion people. Majority on them are working and  belong to middle class or upper middle class. It is also well-known fact that majority of the Indian  women living in cities are working and contribute to the GDP of the country. The working women  mostly depend on the public services finding it to be the safest and the cheapest mode of  transportation to their work places. The introduction of online cab services has replaced the usage  of public transportation because of ease of booking, cheaper fares and safe mode of transport.', 'Breathtaking views at the Night at Niagara Falls', 'Splendid experiences with the City tours.', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'Wonderful experience at the Harborfront', 'car6.jpg', 'car8.jprg', 'car9.jpeg', 2020, 'Top End', 18, '3.5', 'rs/km after ', '5.63 per min after ', '1hr', '11', 'Gold', 79, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '240', 1, 'bsit@gmail.com', 'Active', '22', '6', '278', 'Refundable', 'AP 27 AB 0036');
INSERT INTO `cabs` (`cabid`, `company`, `carName`, `carModel`, `location`, `carType`, `supplier`, `supplierPolicy`, `carAccessories`, `paymentMethod`, `seats`, `gearType`, `carSpaceSmall`, `fuel`, `carDescrption`, `waitingTime`, `cancelation`, `tax`, `discount`, `image`, `availability`, `carSpaceLarge`, `overview`, `highlights_1`, `highlights_2`, `highlights_3`, `highlights_4`, `highlights_5`, `img_1`, `img_2`, `img_3`, `carmanufactureyear`, `version`, `mileage`, `rating`, `hourlykm`, `hourlymin`, `hours`, `cabPrice`, `membership`, `rides`, `distance`, `pickup`, `destination`, `review`, `driver_id`, `ownermail`, `CabStatus`, `hourlyRs`, `hourlyKms`, `allowances`, `RefundType`, `VehicleNumber`) VALUES
(63, 'Subaru ', 'Crosstrek', 'Sedan', 'shamshabad', 'Non AC', 'National', 'Instant Confirmation', 'SunShades', 'Prepaid Deposit', '4 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '19', 'car3.jpg', 'available', '1 small bag', 'Online taxi booking not only helps you with best prices but also helps you with the convenience of  paying through multiple payment options (like Debit Card, Credit Card, E-Wallets etc.). You can  easily compare prices and choose various categories of cabs like Hatchback cars, Sedan and SUV.  This study is focused to identify the preference of customers towards the various cab services at  Chennai. In Chennai city the lot of employee are work for different districts, State, country so the no  possible to being with there own vehicle. So there cheap & best option will the cab services.', 'All led out world this music while asked.', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'Wonderful experience at the Harborfront', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2021, 'Basic', 12, '5', 'rs/km after ', '3.0 per min after ', '2hr', '10', 'Platinum', 90, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '504', 1, 'bsit@gmail.com', 'Active', '24', '5', '279', 'Refundable', 'AP 27 AB 0037'),
(65, 'Honda ', 'CR-V', 'SUV', 'shamshabad', 'AC', 'SIXT', 'Instant Confirmation', 'Charging Port', 'Prepaid Deposit', '4 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '18', 'car5.jpg', 'available', '1 small bag', 'Concept of organized rental cab was introduced to Indian consumer in 2004 when Meru cab service  was launched in major metro cities of India and then almost after six years App based rental cab  service was introduced in Indian market. Among various transportation mode cab service gained  popularity because of its advantage of door-to-door service and now because of technological  advancement customers were able to book cabs at competitive price in just one click using their  smart phones. ', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'car1.jpg', 'car2.jpg', 'car3.jpg', 2000, 'LXI', 16, '1', 'rs/km after ', '2.73 per min after ', '4hr', '14', 'Silver', 50, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '504', 1, '', 'Active', '32', '3', '281', 'Refundable', 'AP 27 AB 0038'),
(67, 'Chevrolet ', 'Equinox', 'SUV', 'warangal', 'AC', 'Avis', 'Price', 'Medical Kit', 'Prepay Online', '6 Seats', 'Manual', '1 small bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '10', '21', 'car7.jpg', 'Not Available', '1 large bag', 'the purpose of this paper is to study the factors  influencing the consumers while selecting cab services. The dependent variable is ‘coupon  redemption behavior’ and independent variables are innovativeness and price consciousness. The  relationship between dependent and independent variables are empirically verified through  statistical methods. The statistical tools like correlation, regression and descriptive statistics are  used for data analysis. ', 'All led out world this music while asked.', 'Breathtaking views at the Night at Niagara Falls', ' comprehensible content, say, a random text', 'Splendid experiences with the City tours.', 'A fantastic experience at the Niagara Falls', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2012, '3rd Top', 12, '1', 'rs/km after ', '3.0 per min after ', '6hr', '16', 'Silver', 30, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '10', 1, '', 'Active', '30', '1', '289', 'Refundable', 'AP 27 AB 0039'),
(69, 'Kia ', 'Sportage', 'Coupe', 'warangal', 'AC', 'Easirent', 'Price', 'SunShades', 'Prepaid Deposit', '4 Seats', 'Manual', '2 Small Bag', 'Petro', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '2', '8', 'car9.jpg', 'NotAvailable', '2 Large Bag', 'jcjlajlcljal jaljdvl', 'bjcaljd', 'ndvknkvn', 'nvknknv', 'sjlslfs', 'sgfsf', 'car5.jpg', 'car7.jpeg', 'car12.jpg', 2020, 'basic', 12, '1', 'rs/km after ', '3.0 per min after ', '10hr', '18', 'Silver', 10, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '10', 1, '', 'Active', '28', '11', '297', 'Refundable', 'AP 27 AB 0040'),
(70, 'Mazda ', 'CX-5', 'SUV', 'kukatpally', 'Non-AC', 'Easirent', 'Price', 'SunShades', 'Pay at pick-up', '4 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '17', 'car10.jpg', 'available', '1 small bag', 'However, reviewers tend to be distracted by comprehensible content, say, a random text copied from a newspaper or the internet. The are likely to focus on the text, disregarding the layout and its elements. Besides, random text risks to be unintendedly humorous or offensive, an unacceptable risk in corporate environments. Lorem ipsum and its many variants have been employed since the early 1960ies, and quite likely since the sixteenth century.', 'A fantastic experience at the Niagara Falls', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'Wonderful experience at the Harborfront', 'Splendid experiences with the City tours.', 'car2.jpg', 'car3.jpg', 'car4.jpeg', 2020, '2nd Top', 15, '3.5', 'rs/km after ', '3.0 per min after ', '1hr', '25', 'Gold', 175, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '121', 1, '', 'Active', '27', '2', '298', 'Refundable', 'AP 27 AB 0041'),
(72, 'Nissan ', 'Rogue', 'Sedan', 'kukatpally', 'Non AC', 'National', 'Instant Confirmation', 'SunShades', 'Prepaid Deposit', '4 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '8', '23', 'car12.jpg', 'available', '1 small bag', 'Online taxi booking not only helps you with best prices but also helps you with the convenience of  paying through multiple payment options (like Debit Card, Credit Card, E-Wallets etc.). You can  easily compare prices and choose various categories of cabs like Hatchback cars, Sedan and SUV.  This study is focused to identify the preference of customers towards the various cab services at  Chennai. In Chennai city the lot of employee are work for different districts, State, country so the no  possible to being with there own vehicle. So there cheap & best option will the cab services.', 'All led out world this music while asked.', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'Wonderful experience at the Harborfront', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2021, 'Basic', 12, '5', 'rs/km after ', '3.0 per min after ', '2hr', '18', 'Platinum', 490, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '651', 1, '', 'Active', '25', '8', '255', 'Refundable', 'AP 27 AB 0042'),
(74, 'Subaru ', 'Forester', 'SUV', 'Kukatpally', 'AC', 'SIXT', 'Instant Confirmation', 'Charging Port', 'Prepaid Deposit', '6 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '19', 'car14.jpg', 'available', '1 small bag', 'Concept of organized rental cab was introduced to Indian consumer in 2004 when Meru cab service  was launched in major metro cities of India and then almost after six years App based rental cab  service was introduced in Indian market. Among various transportation mode cab service gained  popularity because of its advantage of door-to-door service and now because of technological  advancement customers were able to book cabs at competitive price in just one click using their  smart phones. ', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'car1.jpg', 'car2.jpg', 'car3.jpg', 2000, 'LXI', 16, '3.5', 'rs/km after ', '2.73 per min after ', '4hr', '22', 'Gold', 155, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '101', 1, '', 'Active', '24', '6', '257', 'Refundable', 'AP 27 AB 0043'),
(76, 'Honda ', 'Pilot', 'SUV', 'kukatpally', 'Non AC', 'Easirent', 'Price', 'SunShades', 'Pay at pick-up', '4 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '20', 'car1.jpg', 'available', '1 small bag', 'However, reviewers tend to be distracted by comprehensible content, say, a random text copied from a newspaper or the internet. The are likely to focus on the text, disregarding the layout and its elements. Besides, random text risks to be unintendedly humorous or offensive, an unacceptable risk in corporate environments. Lorem ipsum and its many variants have been employed since the early 1960ies, and quite likely since the sixteenth century.', 'A fantastic experience at the Niagara Falls', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'Wonderful experience at the Harborfront', 'Splendid experiences with the City tours.', 'car2.jpg', 'car3.jpg', 'car4.jpeg', 2020, '2nd Top', 15, '3.5', 'rs/km after ', '3.0 per min after ', '1hr', '20', 'Gold', 75, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '201', 1, 'bsit@gmail.com', 'Active', '21', '4', '259', 'Refundable', 'AP 27 AB 0044'),
(77, 'Ford ', 'Explorer', 'HATCHBACK', 'hyderabad', 'AC', 'Hertz', 'Price', 'Charging Port', 'Prepay Online', '4 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '24', 'car2.jpg', 'available', '1 small bag', 'India is a developing country with more than 1.38 billion people. Majority on them are working and  belong to middle class or upper middle class. It is also well-known fact that majority of the Indian  women living in cities are working and contribute to the GDP of the country. The working women  mostly depend on the public services finding it to be the safest and the cheapest mode of  transportation to their work places. The introduction of online cab services has replaced the usage  of public transportation because of ease of booking, cheaper fares and safe mode of transport.', 'Breathtaking views at the Night at Niagara Falls', 'Splendid experiences with the City tours.', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'Wonderful experience at the Harborfront', 'car6.jpg', 'car8.jprg', 'car9.jpeg', 2020, 'Top End', 18, '3.5', 'rs/km after ', '5.63 per min after ', '1hr', '11', 'Gold', 79, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '240', 1, 'bsit@gmail.com', 'Active', '20', '2', '260', 'Refundable', 'AP 27 AB 0045'),
(78, 'Chevrolet ', 'Traverse', 'Sedan', 'hyderabad', 'Non AC', 'National', 'Instant Confirmation', 'SunShades', 'Prepaid Deposit', '4 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '14', 'car3.jpg', 'available', '1 small bag', 'Online taxi booking not only helps you with best prices but also helps you with the convenience of  paying through multiple payment options (like Debit Card, Credit Card, E-Wallets etc.). You can  easily compare prices and choose various categories of cabs like Hatchback cars, Sedan and SUV.  This study is focused to identify the preference of customers towards the various cab services at  Chennai. In Chennai city the lot of employee are work for different districts, State, country so the no  possible to being with there own vehicle. So there cheap & best option will the cab services.', 'All led out world this music while asked.', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'Wonderful experience at the Harborfront', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2021, 'Basic', 12, '5', 'rs/km after ', '3.0 per min after ', '2hr', '10', 'Platinum', 90, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '504', 1, 'bsit@gmail.com', 'Active', '19', '2', '267', 'Refundable', 'AP 27 AB 0046'),
(80, 'Hyundai ', 'Palisade', 'SUV', 'hyderabad', 'AC', 'SIXT', 'Instant Confirmation', 'Charging Port', 'Prepaid Deposit', '5 Seats', 'Manual', '1 Large Bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '11', 'car5.jpg', 'Available', '1 Large Bag', 'Concept of organized rental cab was introduced to Indian consumer in 2004 when Meru cab service  was launched in major metro cities of India and then almost after six years App based rental cab  service was introduced in Indian market. Among various transportation mode cab service gained  popularity because of its advantage of door-to-door service and now because of technological  advancement customers were able to book cabs at competitive price in just one click using their  smart phones. ', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', '', '', '', 2000, 'LXI', 16, '1', 'rs/km after ', '2.73 per min after ', '4hr', '14', 'Silver', 50, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '504', 1, '', 'Active', '17', '1', '300', 'Refundable', 'AP27AB0047'),
(82, 'Nissan ', 'Pathfinder', 'SUV', 'madhya pradesh', 'AC', 'Avis', 'Price', 'Medical Kit', 'Prepay Online', '4 Seats', 'Manual', '1 small bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '10', '4', 'car7.jpg', 'Not Available', '1 large bag', 'the purpose of this paper is to study the factors  influencing the consumers while selecting cab services. The dependent variable is ‘coupon  redemption behavior’ and independent variables are innovativeness and price consciousness. The  relationship between dependent and independent variables are empirically verified through  statistical methods. The statistical tools like correlation, regression and descriptive statistics are  used for data analysis. ', 'All led out world this music while asked.', 'Breathtaking views at the Night at Niagara Falls', ' comprehensible content, say, a random text', 'Splendid experiences with the City tours.', 'A fantastic experience at the Niagara Falls', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2012, '3rd Top', 12, '1', 'rs/km after ', '3.0 per min after ', '8hr', '16', 'Silver', 30, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '10', 1, '', 'Active', '15', '4', '256', 'Refundable', 'AP 27 AB 0048'),
(84, 'Subaru ', 'Ascent', 'Coupe', 'madhya pradesh', 'AC', 'Easirent', 'Price', 'SunShades', 'Prepaid Deposit', '4 Seats', 'Manual', '2 Small Bag', 'Petro', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '2', '10', 'car9.jpg', 'NotAvailable', '2 Large Bag', 'jcjlajlcljal jaljdvl', 'bjcaljd', 'ndvknkvn', 'nvknknv', 'sjlslfs', 'sgfsf', 'car5.jpg', 'car7.jpeg', 'car12.jpg', 2020, 'basic', 12, '1', 'rs/km after ', '3.0 per min after ', '6hr', '18', 'Silver', 10, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '10', 1, '', 'Active', '18.3', '5', '270', 'Refundable', 'AP 27 AB 0049'),
(85, 'Toyota ', 'Sequoia', 'SUV', 'madhapur', 'Non-AC', 'Easirent', 'Price', 'SunShades', 'Pay at pick-up', '4 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '19', 'car10.jpg', 'available', '1 small bag', 'However, reviewers tend to be distracted by comprehensible content, say, a random text copied from a newspaper or the internet. The are likely to focus on the text, disregarding the layout and its elements. Besides, random text risks to be unintendedly humorous or offensive, an unacceptable risk in corporate environments. Lorem ipsum and its many variants have been employed since the early 1960ies, and quite likely since the sixteenth century.', 'A fantastic experience at the Niagara Falls', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'Wonderful experience at the Harborfront', 'Splendid experiences with the City tours.', 'car2.jpg', 'car3.jpg', 'car4.jpeg', 2020, '2nd Top', 15, '3.5', 'rs/km after ', '3.0 per min after ', '1hr', '25', 'Gold', 175, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '121', 1, '', 'Active', '15.6', '6', '271', 'Refundable', 'AP 27 AB 0050'),
(87, 'Chrysler ', 'Pacifica', 'Sedan', 'madhapur', 'Non AC', 'National', 'Instant Confirmation', 'SunShades', 'Prepaid Deposit', '4 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '8', '10', 'car12.jpg', 'available', '1 small bag', 'Online taxi booking not only helps you with best prices but also helps you with the convenience of  paying through multiple payment options (like Debit Card, Credit Card, E-Wallets etc.). You can  easily compare prices and choose various categories of cabs like Hatchback cars, Sedan and SUV.  This study is focused to identify the preference of customers towards the various cab services at  Chennai. In Chennai city the lot of employee are work for different districts, State, country so the no  possible to being with there own vehicle. So there cheap & best option will the cab services.', 'All led out world this music while asked.', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'Wonderful experience at the Harborfront', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2021, 'Basic', 12, '5', 'rs/km after ', '3.0 per min after ', '2hr', '18', 'Platinum', 490, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '651', 1, '', 'Active', '11.8', '8', '314', 'Refundable', 'AP 27 AB 0051'),
(89, 'Chevrolet ', 'Spark', 'SUV', 'miyapur', 'AC', 'SIXT', 'Instant Confirmation', 'Charging Port', 'Prepaid Deposit', '4 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '18', 'car14.jpg', 'available', '1 small bag', 'Concept of organized rental cab was introduced to Indian consumer in 2004 when Meru cab service  was launched in major metro cities of India and then almost after six years App based rental cab  service was introduced in Indian market. Among various transportation mode cab service gained  popularity because of its advantage of door-to-door service and now because of technological  advancement customers were able to book cabs at competitive price in just one click using their  smart phones. ', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'car1.jpg', 'car2.jpg', 'car3.jpg', 2000, 'LXI', 16, '3.5', 'rs/km after ', '2.73 per min after ', '4hr', '22', 'Gold', 155, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '101', 1, '', 'Active', '11.5', '10', '316', 'Refundable', 'AP 27 AB 0052'),
(91, 'Toyota ', 'Yaris', 'SUV', 'miyapur', 'Non AC', 'Easirent', 'Price', 'SunShades', 'Pay at pick-up', '4 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '20', 'car1.jpg', 'available', '1 small bag', 'However, reviewers tend to be distracted by comprehensible content, say, a random text copied from a newspaper or the internet. The are likely to focus on the text, disregarding the layout and its elements. Besides, random text risks to be unintendedly humorous or offensive, an unacceptable risk in corporate environments. Lorem ipsum and its many variants have been employed since the early 1960ies, and quite likely since the sixteenth century.', 'A fantastic experience at the Niagara Falls', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'Wonderful experience at the Harborfront', 'Splendid experiences with the City tours.', 'car2.jpg', 'car3.jpg', 'car4.jpeg', 2020, '2nd Top', 15, '3.5', 'rs/km after ', '3.0 per min after ', '1hr', '20', 'Gold', 75, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '201', 1, 'bsit@gmail.com', 'Active', '11.3', '2', '314', 'Refundable', 'AP 27 AB 0053'),
(92, 'Honda ', 'HR-V', 'HATCHBACK', 'nizampet', 'AC', 'Hertz', 'Price', 'Charging Port', 'Prepay Online', '4 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '15', 'car2.jpg', 'available', '1 small bag', 'India is a developing country with more than 1.38 billion people. Majority on them are working and  belong to middle class or upper middle class. It is also well-known fact that majority of the Indian  women living in cities are working and contribute to the GDP of the country. The working women  mostly depend on the public services finding it to be the safest and the cheapest mode of  transportation to their work places. The introduction of online cab services has replaced the usage  of public transportation because of ease of booking, cheaper fares and safe mode of transport.', 'Breathtaking views at the Night at Niagara Falls', 'Splendid experiences with the City tours.', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'Wonderful experience at the Harborfront', 'car6.jpg', 'car8.jprg', 'car9.jpeg', 2020, 'Top End', 18, '3.5', 'rs/km after ', '5.63 per min after ', '1hr', '11', 'Gold', 79, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '240', 1, 'bsit@gmail.com', 'Active', '11.3', '3', '313', 'Refundable', 'AP 27 AB 0054'),
(93, 'Hyundai ', 'Kona', 'Sedan', 'nizampet', 'Non AC', 'National', 'Instant Confirmation', 'SunShades', 'Prepaid Deposit', '6 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '20', 'car3.jpg', 'available', '1 small bag', 'Online taxi booking not only helps you with best prices but also helps you with the convenience of  paying through multiple payment options (like Debit Card, Credit Card, E-Wallets etc.). You can  easily compare prices and choose various categories of cabs like Hatchback cars, Sedan and SUV.  This study is focused to identify the preference of customers towards the various cab services at  Chennai. In Chennai city the lot of employee are work for different districts, State, country so the no  possible to being with there own vehicle. So there cheap & best option will the cab services.', 'All led out world this music while asked.', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'Wonderful experience at the Harborfront', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2021, 'Basic', 12, '5', 'rs/km after ', '3.0 per min after ', '2hr', '10', 'Platinum', 90, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '504', 1, 'bsit@gmail.com', 'Active', '11.2', '4', '312', 'Refundable', 'AP 27 AB 0055'),
(95, 'Mazda ', 'CX-3\n', 'SUV', 'banjara hills', 'AC', 'SIXT', 'Instant Confirmation', 'Charging Port', 'Prepaid Deposit', '4 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '20', 'car5.jpg', 'available', '1 small bag', 'Concept of organized rental cab was introduced to Indian consumer in 2004 when Meru cab service  was launched in major metro cities of India and then almost after six years App based rental cab  service was introduced in Indian market. Among various transportation mode cab service gained  popularity because of its advantage of door-to-door service and now because of technological  advancement customers were able to book cabs at competitive price in just one click using their  smart phones. ', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'car1.jpg', 'car2.jpg', 'car3.jpg', 2000, 'LXI', 16, '1', 'rs/km after ', '2.73 per min after ', '4hr', '14', 'Silver', 50, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '504', 1, '', 'Active', '11.0', '6', '310', 'Refundable', 'AP 27 AB 0056'),
(97, 'Kia ', 'Seltos', 'SUV', 'banjarahills', 'AC', 'Avis', 'Price', 'Medical Kit', 'Prepay Online', '4 Seats', 'Manual', '1 small bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '10', '9', 'car7.jpg', 'Not Available', '1 large bag', 'the purpose of this paper is to study the factors  influencing the consumers while selecting cab services. The dependent variable is ‘coupon  redemption behavior’ and independent variables are innovativeness and price consciousness. The  relationship between dependent and independent variables are empirically verified through  statistical methods. The statistical tools like correlation, regression and descriptive statistics are  used for data analysis. ', 'All led out world this music while asked.', 'Breathtaking views at the Night at Niagara Falls', ' comprehensible content, say, a random text', 'Splendid experiences with the City tours.', 'A fantastic experience at the Niagara Falls', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2012, '3rd Top', 12, '1', 'rs/km after ', '2.73 per min after ', '8hr', '16', 'Silver', 30, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '10', 1, '', 'Active', '10.8', '9', '308', 'Refundable', 'AP 27 AB 0057'),
(99, 'Toyota ', 'C-HR\n', 'Coupe', 'kokapet', 'AC', 'Easirent', 'Price', 'SunShades', 'Prepaid Deposit', '4 Seats', 'Manual', '2 Small Bag', 'Petro', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '2', '17', 'car9.jpg', 'NotAvailable', '2 Large Bag', 'jcjlajlcljal jaljdvl', 'bjcaljd', 'ndvknkvn', 'nvknknv', 'sjlslfs', 'sgfsf', 'car5.jpg', 'car7.jpeg', 'car12.jpg', 2020, 'basic', 12, '1', 'rs/km after ', '2.73 per min after ', '7hr', '18', 'Silver', 10, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '10', 1, '', 'Active', '10.6', '1', '306', 'Refundable', 'AP 27 AB 0058'),
(100, 'Chevrolet ', 'Trax', 'SUV', 'kokapet', 'Non-AC', 'Easirent', 'Price', 'SunShades', 'Pay at pick-up', '6 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '19', 'car10.jpg', 'available', '1 small bag', 'However, reviewers tend to be distracted by comprehensible content, say, a random text copied from a newspaper or the internet. The are likely to focus on the text, disregarding the layout and its elements. Besides, random text risks to be unintendedly humorous or offensive, an unacceptable risk in corporate environments. Lorem ipsum and its many variants have been employed since the early 1960ies, and quite likely since the sixteenth century.', 'A fantastic experience at the Niagara Falls', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'Wonderful experience at the Harborfront', 'Splendid experiences with the City tours.', 'car2.jpg', 'car3.jpg', 'car4.jpeg', 2020, '2nd Top', 15, '3.5', 'rs/km after ', '3.0 per min after ', '1hr', '25', 'Gold', 175, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '121', 1, '', 'Active', '10.5', '2', '305', 'Refundable', 'AP 27 AB 0059'),
(102, 'Honda ', 'CR-V', 'Sedan', 'kakinada', 'Non AC', 'National', 'Instant Confirmation', 'SunShades', 'Prepaid Deposit', '6 Seats', 'Manual', '1 large bag', 'Petrol', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '8', '25', 'car12.jpg', 'available', '1 small bag', 'Online taxi booking not only helps you with best prices but also helps you with the convenience of  paying through multiple payment options (like Debit Card, Credit Card, E-Wallets etc.). You can  easily compare prices and choose various categories of cabs like Hatchback cars, Sedan and SUV.  This study is focused to identify the preference of customers towards the various cab services at  Chennai. In Chennai city the lot of employee are work for different districts, State, country so the no  possible to being with there own vehicle. So there cheap & best option will the cab services.', 'All led out world this music while asked.', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'Wonderful experience at the Harborfront', 'car12.jpg', 'car5.jpg', 'car7.jpeg', 2021, 'Basic', 12, '5', 'rs/km after ', '3.0 per min after ', '2hr', '18', 'Platinum', 490, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '651', 1, '', 'Active', '10.3', '4', '303', 'Refundable', 'AP 27 AB 0060'),
(104, 'Mazda', 'CX-5', 'SUV', 'guntur', 'AC', 'SIXT', 'Instant Confirmation', 'Charging Port', 'Prepaid Deposit', '6 Seats', 'Manual', '1 large bag', 'Disel', ' included. After that', 'Free waiting up to 45 minutes', 'Free Cancellation, till 1 hour of Pick up', '5', '13', 'car14.jpg', 'available', '1 small bag', 'Concept of organized rental cab was introduced to Indian consumer in 2004 when Meru cab service  was launched in major metro cities of India and then almost after six years App based rental cab  service was introduced in Indian market. Among various transportation mode cab service gained  popularity because of its advantage of door-to-door service and now because of technological  advancement customers were able to book cabs at competitive price in just one click using their  smart phones. ', 'However, reviewers tend to be distracted', 'Splendid experiences with the City tours.', 'Breathtaking views at the Night at Niagara Falls', 'All led out world this music while asked.', 'A fantastic experience at the Niagara Falls', 'car1.jpg', 'car2.jpg', 'car3.jpg', 2000, 'LXI', 16, '3.5', 'rs/km after ', '2.73 per min after ', '4hr', '22', 'Gold', 155, '573', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '101', 1, '', 'Active', '10.1', '6', '301', 'Refundable', 'AP 27 AB 0061');

-- --------------------------------------------------------

--
-- Table structure for table `cancel`
--

CREATE TABLE `cancel` (
  `cancelId` int(11) NOT NULL,
  `bookingid` int(11) NOT NULL,
  `description` varchar(300) NOT NULL,
  `username` varchar(300) NOT NULL,
  `email` varchar(300) NOT NULL,
  `cancellation_reason` varchar(300) NOT NULL,
  `cancellationStatus` int(11) NOT NULL DEFAULT 1,
  `refundStatus` int(11) NOT NULL DEFAULT 1,
  `acceptStatus` int(11) NOT NULL DEFAULT 1,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cancel`
--

INSERT INTO `cancel` (`cancelId`, `bookingid`, `description`, `username`, `email`, `cancellation_reason`, `cancellationStatus`, `refundStatus`, `acceptStatus`, `CreatedAt`) VALUES
(110, 329, 'Trip failed: Agent did not accept the ride within 1 hour of pickup time.', 'Anil', 'anil86401@gmail.com', 'Trip Failed', 1, 1, 1, '2026-03-27 06:00:41'),
(111, 328, 'Trip failed: Agent did not accept the ride within 1 hour of pickup time.', 'Anil', 'anil86401@gmail.com', 'Trip Failed', 1, 1, 1, '2026-03-30 08:09:54'),
(112, 330, 'Trip failed: Agent did not accept the ride within 1 hour of pickup time.', 'Anil', 'anil86401@gmail.com', 'Trip Failed', 1, 1, 1, '2026-04-02 12:29:49'),
(113, 331, 'Agent Reject', 'Anil', 'anil86401@gmail.com', '', 1, 1, 1, '2026-04-06 10:49:48'),
(114, 332, 'i am not available', 'Anil', 'bsits@gmail.com', 'Personal Issue', 1, 1, 1, '2026-04-06 10:53:39');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int(11) NOT NULL,
  `coupontype` varchar(100) NOT NULL,
  `coupondetail` varchar(100) NOT NULL,
  `discountOff` varchar(255) NOT NULL,
  `couponcode` varchar(100) NOT NULL,
  `images` varchar(110) NOT NULL,
  `expirationdate` varchar(110) NOT NULL,
  `Status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `coupontype`, `coupondetail`, `discountOff`, `couponcode`, `images`, `expirationdate`, `Status`) VALUES
(1, 'Daily 50 Lucky Winners get a Free Stay', 'Deal of the day', '100', 'CAB21', '01.jpg', '01-04-2025', 'Active'),
(2, 'On Cab Bookings Online', 'Up to 60% OFF', '150', 'CAB22', '02.jpg', '12-04-2025', 'Active'),
(3, 'Book & Enjoy', '20% Off on the best available room rate', '120', 'CAB23', '03.jpg', '10-04-2025', 'Active'),
(4, 'Hot Summer Nights', 'Up to 3 nights free!', '250', 'CAB24', '04.jpg', '09-04-2025', 'Active'),
(5, 'First Booking', 'Get Amazon prime', '330', 'CAB25', '05.jpg', '15-05-2025', 'Active'),
(6, 'Daily 50 Lucky Winners get a Free Stay', 'Get 15% Off', '215', 'CAB33', '07.jpg', '05-07-2025', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `coupon_usage`
--

CREATE TABLE `coupon_usage` (
  `id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `usage_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `driver`
--

CREATE TABLE `driver` (
  `id` int(11) NOT NULL,
  `FirstName` varchar(255) NOT NULL,
  `LastName` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Mobile` varchar(255) NOT NULL,
  `Birthday` varchar(255) NOT NULL,
  `Gender` varchar(255) NOT NULL,
  `City` varchar(255) NOT NULL,
  `Country` varchar(255) NOT NULL,
  `License` varchar(255) NOT NULL,
  `AboutInfo` varchar(255) NOT NULL,
  `DriverImage` varchar(255) NOT NULL,
  `AgentStatus` varchar(255) NOT NULL DEFAULT 'Active',
  `JoinedAt` varchar(255) NOT NULL DEFAULT current_timestamp(),
  `otp` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `driver`
--

INSERT INTO `driver` (`id`, `FirstName`, `LastName`, `Email`, `Password`, `Mobile`, `Birthday`, `Gender`, `City`, `Country`, `License`, `AboutInfo`, `DriverImage`, `AgentStatus`, `JoinedAt`, `otp`) VALUES
(1, 'Nazeer', 'Basha', 'bsits@gmail.com', 'bd88e41042d2efdb3dc47cc9179360ad', '9999999992', '2000-08-03', 'male', 'Canada', 'India', 'DL14 20110012345', 'Good  and safety driver', 'user-profile1.jpg', 'Active', '2024-05-03 06:22:23', NULL),
(2, 'Basha', 'Shaik', 'chotu@gmail.com', '0157e3e5c5b7a1931cf7ca63f91c7976', '8888888889', '2000-02-11', 'male', 'hyderabad', 'India', 'DL14 20110018888', 'Good and safety driver', '', 'Active', '2024-05-03 06:22:23', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `driverId` varchar(255) DEFAULT NULL,
  `cabId` varchar(255) DEFAULT NULL,
  `BookingId` varchar(255) NOT NULL,
  `RegisterId` int(11) DEFAULT NULL,
  `DriverName` varchar(255) DEFAULT NULL,
  `CarModel` varchar(255) DEFAULT NULL,
  `DriverNumber` varchar(255) DEFAULT NULL,
  `CarType` varchar(255) DEFAULT NULL,
  `VehicleNumber` varchar(255) DEFAULT NULL,
  `PickupLocation` varchar(255) DEFAULT NULL,
  `DropLocation` varchar(255) DEFAULT NULL,
  `TotalPrice` varchar(255) DEFAULT NULL,
  `Rating` varchar(255) DEFAULT NULL,
  `QuestionOne` varchar(255) DEFAULT NULL,
  `QuestionTwo` varchar(255) DEFAULT NULL,
  `QuestionThree` varchar(255) DEFAULT NULL,
  `QuestionFour` varchar(255) DEFAULT NULL,
  `QuestionFive` varchar(255) DEFAULT NULL,
  `QuestionSix` varchar(255) DEFAULT NULL,
  `QuestionSeven` varchar(255) DEFAULT NULL,
  `QuestionEight` varchar(255) DEFAULT NULL,
  `QuestionNine` varchar(255) DEFAULT NULL,
  `QuestionTen` varchar(255) DEFAULT NULL,
  `feedbackDate` datetime NOT NULL DEFAULT current_timestamp(),
  `agentReply` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `driverId`, `cabId`, `BookingId`, `RegisterId`, `DriverName`, `CarModel`, `DriverNumber`, `CarType`, `VehicleNumber`, `PickupLocation`, `DropLocation`, `TotalPrice`, `Rating`, `QuestionOne`, `QuestionTwo`, `QuestionThree`, `QuestionFour`, `QuestionFive`, `QuestionSix`, `QuestionSeven`, `QuestionEight`, `QuestionNine`, `QuestionTen`, `feedbackDate`, `agentReply`) VALUES
(70, '1', '2', '313', 48, 'Nazeer', 'Maruthi Swift', '9999999992', 'AC', 'AP 27 AB 0002', 'Hyderabad', 'Bengaluru', '5692', '3', 'daily', 'commuting', 'very_satisfied', 'cost', 'mobile_app', 'cash', 'very_satisfied', 'long_wait_times', 'very_likely', 'its very good', '2026-03-27 11:31:13', 'thank you');

-- --------------------------------------------------------

--
-- Table structure for table `hoteldetails`
--

CREATE TABLE `hoteldetails` (
  `hotelDetailId` int(11) NOT NULL,
  `agentid` int(11) NOT NULL,
  `hotelId` int(11) NOT NULL,
  `roomno` int(11) NOT NULL,
  `roomname` varchar(200) NOT NULL,
  `roomPopularType` varchar(200) NOT NULL,
  `floor` varchar(500) NOT NULL,
  `price` int(11) NOT NULL,
  `discount` int(11) NOT NULL,
  `tax` int(11) NOT NULL,
  `img` varchar(500) NOT NULL,
  `cancellationoption` varchar(500) NOT NULL,
  `amenities` varchar(2000) NOT NULL,
  `Services` varchar(2000) NOT NULL,
  `roomdiscription` varchar(2000) NOT NULL,
  `total_rooms` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `hoteldetails`
--

INSERT INTO `hoteldetails` (`hotelDetailId`, `agentid`, `hotelId`, `roomno`, `roomname`, `roomPopularType`, `floor`, `price`, `discount`, `tax`, `img`, `cancellationoption`, `amenities`, `Services`, `roomdiscription`, `total_rooms`) VALUES
(1, 101, 1, 101, 'Hyatt Deluxe Balcony Room', 'Pay At Hotel Available', '1st floor', 1800, 18, 12, 'hotel-img1.jpg,hotel-img2.jpg,hotel-img3.jpg,hotel-img4.jpg', 'Non Refundable', 'Gym,Kid\'s play area,Gym,TV,Mirror,AC,Slippers', 'Dry cleaning,Room Service,Special service,Waiting Area', 'Step into a world of understated elegance and exceptional comfort in the Hyatt Deluxe Balcony Room. Designed with the discerning traveler in mind, this room combines modern luxury with functional desi', 4),
(2, 101, 1, 102, 'HYATT TWIN', 'Free Cancellation Available', '2nd floor', 1800, 15, 9, 'hotel-img2.jpg,hotel-img5.jpg,hotel-img3.jpg,hotel-img6.jpg', 'Refundable', 'Gym,Swimming pool,Spa,Gym,Kid\'s play area', 'Concierge,Secrete smoking area,Laundry facilities,Ironing Service,Lift', 'Discover a blend of luxury, comfort, and impeccable service in the Hyatt Deluxe Balcony Room, designed to make your stay truly extraordinary. Welcome to your sanctuary away from home, where every deta', 1),
(3, 101, 1, 103, 'HYATT TERRACE SUITE', 'Free Breakfast Included', '2nd floor', 1599, 18, 8, 'hotel-img3.jpg,hotel-img4.jpg,hotel-img5.jpg,hotel-img6.jpg', 'Non Refundable', 'TV, Kids play area.Slippers,Gym', 'Room Service.Dry cleaning,Ironing Service,Waiting Area,,Secrete smoking area', 'For added convenience, the room includes a mini-fridge, coffee maker, and in-room safe. Room service is available 24/7, ensuring that your every requirement is just a call away.', 2),
(4, 108, 2, 201, 'La Hometel Hotel-Deluxe Room', 'Free Cancellation Available', '2nd floor', 1500, 15, 7, 'hotel-img4.jpg,hotel-img8.jpg,hotel-img9.jpg,hotel-img3.jpg', 'Refundable', 'Slippers,Swimming pool, Kids play area.,Mirror', 'Special service,Ironing Service,Dry cleaning,Room Service', 'Deluxe Room is considerately and comfortably sized at 255 Square Feet. The rooms are beautifully designed and include 1 Queen bed. It offers unbeatable facilities like Tea coffee maker, Work Desk Area, Toiletries, LED TV, and internet access for a pleasant stay.', 1),
(5, 108, 2, 202, 'La Hometel Hotel-Executive Room', 'Free Cancellation Available', '3rd floor', 1800, 20, 15, 'hotel-img5.jpg,hotel-img10.jpg,hotel-img3.jpg,hotel-img8.jpg', 'Refundable', 'Kids play area,Mirror,Slippers,Gym,TV', 'Waiting Area,Room Service,Ironing Service,Laundry facilities', 'xecutive Room is considerately and comfortably sized at 214 Square Feet. The rooms are beautifully designed and include 1 Queen bed or 2 Single Beds. It offers unbeatable facilities like Tea coffee maker, Work Desk Area, Toiletries, LED TV, and internet access for a pleasant stay.', 1),
(6, 109, 3, 301, 'Royalton Hyderabad Abids-Standard Rooms', 'Free Breakfast Included', '1st floor', 1500, 15, 12, 'hotel-img6.jpg,hotel-img7.jpg,hotel-img2.jpg,hotel-img3.jpg', 'Refundable', 'Spa, Mirror,Kids play area,Kids play area.', 'Room Service,Dry cleaning,Ironing Service,Lift', 'Enjoy the comfort of the modern Guest rooms, featuring stocked mini-bar, bathroom with enclosed glass cubical, flexible workstation, LCD TV, Tata Sky Satellite Channels, Tea Coffee Maker, Iron board, Electronic safe and many more of such.', 1),
(7, 109, 3, 302, 'Royalton Hyderabad Abids-Privilege Rooms', 'Free Breakfast Included', '2nd floor', 1800, 10, 8, 'hotel-img7.jpg,hotel-img8.jpg,hotel-img9.jpg,hotel-img3.jpg', 'Refundable', 'Mirror,Swimming pool, Slippers, Gym,', 'Secrete smoking area,Special service,Room Service,Dry cleaning', 'Looking for Spacious Guest Room with lot more features, these rooms are for you. Measuring 350 sq ft Rooms with detailed decor are designed to make your trip to the magnificent city of Hyderabad, an awesome one.', 1),
(8, 101, 4, 401, 'Hotel Yellow Bells Signature HITEC City-Deluxe Room', 'Pay At Hotel Available,Free Breakfast Included', '3rd floor', 3800, 20, 15, 'hotel-img8.jpg,hotel-img11.jpg,hotel-img1.jpg,hotel-img3.jpg', 'Non Refundable', 'Mirror,Swimming pool,Gym,AC', 'Room Service,Special service,Waiting Area,Secrete smoking area', 'The Deluxe room is suitable for individual traveller with basic comforts. Air Conditioner room with Hot Water, Smart TV, Bath amenities and well-equipped cupboards are the basic amenities of the Deluxe Room.', 1),
(9, 101, 4, 402, 'Hotel Yellow Bells Signature HITEC City-Deluxe Room', 'Free Cancellation Available', '2nd floor', 5500, 15, 12, 'hotel-img10.jpg,hotel-img12.jpg,hotel-img1.jpg,hotel-img3.jpg', 'Refundable', 'Slippers,Mirror,Swimming pool,Swimming pool,TV', 'Concierge,Laundry facilities,Ironing Service,Lift', 'The Premier rooms will accommodate long-stay facility with family. Along with the basic amenities, Premier Room offers additional leg room. Yellow Bells provide the facility of accommodating up to four people in the category of Premier rooms which come with good ventilation.', 1),
(10, 102, 5, 501, 'Myspace Express Balaji Paradise-Deluxer AC Room', 'Free Breakfast Included', '2nd floor', 2500, 15, 5, 'hotel-img8.jpg,hotel-img11.jpg,hotel-img1.jpg,hotel-img3.jpg', 'Non Refundable', 'Kids play area,Mirror,Slippers,Swimming pool,TV', 'Dry cleaning,Room Service,Secrete smoking area,Laundry facilities', 'Our Deluxe Room is a modern comfortable space perfect for couples or solo travelers. With a total of 30 rooms available each measuring 185 sq ft our Deluxe Room features a cozy queen bed, perfect for a good nights sleep. ', 1),
(11, 102, 5, 502, 'Myspace Express Balaji Paradise-Superior AC Room', 'Free Cancellation Available', '3rd floor', 2200, 18, 10, 'hotel-img12.jpg,hotel-img3.jpg,hotel-img2.jpg,hotel-img10.jpg', 'Refundable', 'Slippers,Mirror,Kids play area,Gym', 'Waiting Area,Secrete smoking area,Waiting Area,Ironing Service', 'The Superior Room at Myspace Express Balaji Paradise is a modern and stylishly designed accommodation option. With a total of 35 rooms available each comes with a comfortable queen sized bed perfect for a restful nights sleep.', 1),
(12, 109, 6, 601, 'The Oberoi, Bengaluru-Deluxe Room', 'Pay At Hotel Available', '2nd floor', 3900, 15, 5, 'hotel-img3.jpg,hotel-img4.jpg,hotel-img5.jpg,hotel-img7.jpg', 'Refundable', 'Swimming pool,Kid\'s play area,Mirror,TV', 'Dry cleaning,Room Service,Special service,Secrete smoking area', 'Make your dream stay a reality. This room is known for beautiful garden views, a private balcony with seating arrangements, and personalized butler services (on request).', 1),
(13, 109, 6, 602, 'The Oberoi, Bengaluru-Luxury Room', 'Free Breakfast Included', '3rd floor', 2200, 15, 12, 'hotel-img6.jpg,hotel-img8.jpg,hotel-img9.jpg,hotel-img3.jpg', 'Refundable', 'Kids play area,Swimming pool,Mirror, Gym', 'Ironing Service,Laundry facilities,Secrete smoking area', 'Check into this oasis of luxury, which comes with beautiful pool views, a private balcony with seating arrangements, and personalized butler services (on request). The lavish bathroom of this room comes with Forest Essentials bath amenities, a walk-in shower, and a freestanding bathtub. This room also offers iPad-controlled lighting, premium-quality linen, a pillow menu, a 55-inch flat-screen TV, and a Soundfreaq speaker.', 1),
(14, 103, 7, 701, 'Raindrops Chennai-Premium AC', 'Free Cancellation Available', '2nd floor', 2500, 7, 8, 'hotel-img8.jpg,hotel-img6.jpg,hotel-img10.jpg,hotel-img3.jpg', 'Non Refundable', 'Mirror,TV, Kids play area,Kids play area', 'Special service,Dry cleaning,Room Service,Waiting Area', 'Make your everyday a celebration with Rain Drops - a hospitality venture of KTDC at Chennai. Amid the hustle and bustle of Chennai city our magnificently designed rooms and suites offer you a comfortable stay.', 1),
(16, 110, 8, 801, 'Deluxe Room', 'Free Breakfast Included', '2nd floor', 2500, 25, 15, 'hotel-img7.jpg,hotel-img6.jpg,hotel-img3.jpg,hotel-img1.jpg', 'Non Refundable', 'TV,Mirror, Slippers,Kids play area, Spa', 'Lift,Dry cleaning,Secrete smoking area,Special service,Room Service', 'For added convenience, the room includes a mini-fridge, coffee maker, and in-room safe. Room service is available 24/7, ensuring that your every requirement is just a call away.', 1),
(17, 112, 8, 802, 'Premier Room', 'Free Cancellation Available', '3rd floor', 1800, 10, 8, 'hotel-img2.jpg,hotel-img4.jpg,hotel-img3.jpg,hotel-img7.jpg', 'Refundable', 'AC,Gym,Mirror,Swimming pool, Spa', 'Special service,Room Service,Dry cleaning,Lift', 'For added convenience, the room includes a mini-fridge, coffee maker, and in-room safe. Room service is available 24/7, ensuring that your every requirement is just a call away.', 1),
(18, 102, 9, 901, 'Deluxe King', 'Free Breakfast Included', '3rd floor', 2599, 25, 15, 'hotel-img9.jpg,hotel-img6.jpg,hotel-img4.jpg,hotel-img3.jpg', 'Non Refundable', 'Kids play area,Gym,TV,Mirror,Slippers', 'Laundry facilities,Secrete smoking area,Special service,Dry cleaning', 'For added convenience, the room includes a mini-fridge, coffee maker, and in-room safe. Room service is available 24/7, ensuring that your every requirement is just a call away.', 1),
(19, 102, 9, 902, '1 Bedroom Junior Suite', 'Free Cancellation Available', '2nd floor', 1800, 20, 12, 'hotel-img5.jpg,hotel-img7.jpg,hotel-img3.jpg,hotel-img9.jpg', 'Refundable', 'Spa,Mirror,TV,Slippers,Gym', 'Room Service,Dry cleaning,Secrete smoking area,Special serviceConcierge', 'For added convenience, the room includes a mini-fridge, coffee maker, and in-room safe. Room service is available 24/7, ensuring that your every requirement is just a call away.', 1),
(20, 101, 10, 103, 'Deluxe Room Twin', 'Pay At Hotel Available', '2nd floor', 1500, 15, 10, 'hotel-img7.jpg,hotel-img3.jpg,hotel-img2.jpg,hotel-img5.jpg', 'Non Refundable', 'Swimming pool,Spa,Gym,Kid\'s play area,TV, AC', 'Concierge,Ironing Service,Lift,Dry cleaning', 'Elevate your stay at these newly renovated rooms, measuring 27 sq. m., offering delightful views either of the Garden or the city. The amenities have been handpicked for their superior quality.', 1),
(21, 101, 10, 104, 'Superior Room Double', 'Pay At Hotel Available,Free Breakfast Included', '3rd floor', 1800, 12, 8, 'hotel-img3.jpg,hotel-img6.jpg,hotel-img1.jpg,hotel-img9.jpg', 'Refundable', 'Kids play area,Slippers,Mirror,Swimming pool', 'Room Service,Special service,Dry cleaning,Ironing Service', 'Offering 27 sq. m , King bed rooms with a well-designed space, beautifully appointed, with classy amenities and charming partial sea views from their windows.', 1),
(22, 105, 11, 203, 'Standard Ac Room', 'Free Breakfast Included', '3rd floor', 3600, 8, 5, 'hotel-img6.jpg,hotel-img9.jpg,hotel-img3.jpg,hotel-img4.jpg', 'Non Refundable', 'Free Cancellation,WiFi,Housekeeping', 'Room Service,Special service,Dry cleaning,Ironing Service', 'Standard Rooms are well spacious with the approximate dimension of 30 sq. m. All the rooms are well equipped with air conditioner, colour television and a mini bar. They have attached bathroom with 24 hours supply of hot and cold running water. Some of the rooms are well furnished with attached kitchen. They are open to the splendid view of city. STD and ISD telephone service is also available in all the rooms.', 1),
(23, 105, 11, 204, 'Premium Queen Room', 'Pay At Hotel Available', '4th floor', 4699, 12, 10, 'hotel-img11.jpg,hotel-img6.jpg,hotel-img12.jpg,hotel-img3.jpg', 'Refundable', 'Swimming pool,Spa,Gym,Kid\'s play area', 'Special service,Dry cleaning,Ironing Service,Room Service', 'Boasting bathrooms with rain showerheads and modern fixtures, the Premium Queen Room at this hotel offer well-appointed amenities, including work stations and central air conditioning. Guests can enjoy contemporary decor and designed with comfort and style in mind', 1),
(24, 106, 12, 303, 'Keys Room', 'Free Cancellation Available', '1st floor', 1800, 8, 5, 'hotel-img11.jpg,hotel-img6.jpg,hotel-img3.jpg,hotel-img2.jpg', 'Non Refundable', 'Free Breakfast,Free Cancellation,WiFi,Housekeeping', 'Ironing Service,Secrete smoking area,Laundry facilities,Laundry facilities,Lift,Concierge,Dry cleaning,Lift,Waiting Area,Special service,Ironing Service,Concierge,Room Service', 'This hotel offers 51 Keys Rooms, which are simple with very less decoration. These rooms appointed with a comfortable bed, a cushioned chair and a workstation ensure a pleasurable stay to guests. Big windows offer a sensational view of the surroundings. Attached baths and the rooms are cleaned on regular intervals by the housekeeping staff.', 1),
(25, 106, 12, 304, 'Super Deluxe Room - Ac', 'Free Breakfast Included', '2nd floor', 2200, 10, 8, 'hotel-img7.jpg,hotel-img3.jpg,hotel-img8.jpg,hotel-img10.jpg', 'Refundable', 'Swimming pool,Spa,Gym,Kid\'s play area,No meals included', 'Special service,Dry cleaning,Ironing Service,Room Service', 'Elegant and majestic, The Suite is the most impressive room Hotel Venkateswara. The room is large and spacious and comes with all modern amenities that a guest may want. The basic services in Executive Suite include Air-Conditions, Room Service, Internet, Front desk, Security and Doctor-on-call.', 1),
(26, 104, 13, 403, 'Superior Room Twin Bed', '', '2nd floor', 1500, 14, 7, 'hotel-img10.jpg,hotel-img6.jpg,hotel-img3.jpg,hotel-img12.jpg', 'Non Refundable', 'Swimming pool,Spa,Gym,Kid\'s play area', 'Room Service,Special service,Dry cleaning,Ironing Service', 'Our 28 sq. Mt Superior Rooms are designed for the globe trotting business traveler who expects great aesthetics and practicality with a strong sense of place. Amenities include a LED television, work desk with multimedia panel, well stocked mini bar, tea coffee maker, yoga mat and complimentary Wi Fi internet. The spacious bathroom with a walk in rain shower cubicle, premium fixtures and bath facilities is a haven of tranquility. Round the clock housekeeping, dining, laundry and turndown services ensure that your stay is hassle free.', 1),
(27, 104, 13, 404, 'Superior Room King Bed', '', '3rd floor', 2200, 18, 10, 'hotel-img8.jpg,hotel-img6.jpg,hotel-img3.jpg,hotel-img5.jpg', 'Refundable', 'Swimming pool,Spa,Gym,Kid\'s play area,No meals included', 'Special service,Dry cleaning,Ironing Service,Room Service', 'Our 27 sq. Mt Superior Rooms are designed for the globe trotting business traveller who expects great aesthetics and practicality with a strong sense of place. Amenities include a LED television, work desk with multimedia panel, well stocked mini bar, tea coffee maker, yoga mat and complimentary Wi Fi internet. The spacious bathroom with a walk in rain shower cubicle, premium fixtures and bath facilities is a haven of tranquility. Round the clock housekeeping, dining, laundry and turndown services ensure that your stay is hassle free.', 1),
(28, 105, 14, 503, 'Deluxe A/C', '', '2nd floor', 1800, 13, 8, 'hotel-img6.jpg,hotel-img8.jpg,hotel-img10.jpg,hotel-img3.jpg', 'Refundable', 'Swimming pool,Spa,Gym,Kid\'s play area', 'Room Service,Special service,Dry cleaning,Ironing Service', 'Deluxe air condition rooms have amenities like in room service are available, private attached bathroom is available, day and night front desk services are available, color television, intercom facility is available, all the rooms are very well decorated and fully furnished it will give a lavish and luxurious stay to all the guests, guests will enjoy the hospitality.', 1),
(29, 105, 14, 504, 'Suite 4 Bed Family Deluxe A/c', '', '2nd floor', 2200, 15, 8, 'hotel-img3.jpg,hotel-img6.jpg,hotel-img12.jpg,hotel-img5.jpg', 'Refundable', 'Swimming pool,Spa,Gym,Kid\'s play area', 'Special service,Dry cleaning,Ironing Service,Room Service', 'Non air condition rooms are huge big rooms it is same as other rooms the only difference is of air condition , it has amenities like private attached bathroom, in room services are available, in room services are available, day and front desk services are available, all the rooms are well decorated and fully furnished rooms it will give lavish and luxurious stay to all the guests.', 1),
(30, 108, 15, 105, 'Premium Suite', '', '2nd floor', 1500, 8, 5, 'hotel-img1.jpg,hotel-img6.jpg,hotel-img12.jpg,hotel-img7.jpg', 'Non Refundable', 'Swimming pool,Spa,Gym,Kid\'s play area', 'Room Service,Special service,Dry cleaning,Ironing Service', 'Deluxe air condition rooms have amenities like in room service are available, private attached bathroom is available, day and night front desk services are available, color television, intercom facility is available, all the rooms are very well decorated and fully furnished it will give a lavish and luxurious stay to all the guests, guests will enjoy the hospitality.', 1),
(31, 108, 15, 105, 'Triple Bed Deluxe AC', '', '2nd floor', 2200, 15, 10, 'hotel-img8.jpg,hotel-img11.jpg,hotel-img1.jpg,hotel-img3.jpg', 'Refundable', 'Swimming pool,Spa,Gym,Kid\'s play area', 'Special service,Dry cleaning,Ironing Service,Room Service', 'Triple air condition rooms are well decorated and fully furnished rooms, it will give a lavish and luxurious stay to all the guests , it has amenities like private attached bathroom , in rooms services are available , day and night front desk services are available, guests will have an wonderful stay in the hotel and will enjoy the hospitality , will have an awesome level of stay in the hotel.', 1),
(32, 107, 17, 206, 'Gold Room', '', '3rd floor', 3800, 15, 12, 'hotel-img11.jpg,hotel-img6.jpg,hotel-img12.jpg,hotel-img3.jpg', 'Non Refundable', 'Swimming pool,Spa,Gym,Kid\'s play area', 'Room Service,Special service,Dry cleaning,Ironing Service', 'Gold Room are well appointed and comfortable rooms With a freshness of morning mist and plush interior we serve through unique personalized services, to ensure a very comfortable stay. Gold AC Room are Equipped with Modern facilities like in a room Satellite Channels, 10inch Spring well pocket mattress, Jaquar system Bath, Mitsubishi split AC , 24hrs Room Services.32inch LED Smart T.V. WIFI in Room, Electric Kettle, Mini Fridge And Intercom. With Bathroom Toiletries like a Hair Dryer, Dental kit, Shaving kit, Bath Soap, Shower gel, moisturizer, Shampoo, Bath Slipper and Comb.', 1),
(33, 107, 17, 207, 'Platinum Room', '', '2nd floor', 2200, 12, 8, 'hotel-img1.jpg,hotel-img5.jpg,hotel-img2.jpg,hotel-img3.jpg', 'Refundable', 'Swimming pool,Spa,Gym,Kid\'s play area', 'Special service,Dry cleaning,Ironing Service,Room Service', 'Platinum Room are well appointed and comfortable rooms With a freshness of morning mist and plush interior we serve through unique personalized services, to ensure a very comfortable stay. Platinum AC Room are Equipped with Modern facilities like in a room Satellite Channels, 10inch Spring well pocket mattress, Jaquar system Bath, Mitsubishi split AC , 24hrs Room Services.32inch LED Smart T.V. WIFI in Room, Electric Kettle, Mini Fridge And Intercom. With Bathroom Toiletries like a Hair Dryer, Dental kit, Shaving kit, Bath Soap, Shower gel, moisturizer, Shampoo, Bath Slipper and Comb.', 1);

-- --------------------------------------------------------

--
-- Table structure for table `hotelnew`
--

CREATE TABLE `hotelnew` (
  `hotelId` int(11) NOT NULL,
  `agentid` int(100) NOT NULL,
  `hoteltype` varchar(501) NOT NULL,
  `hotelname` varchar(501) NOT NULL,
  `shortdesc` varchar(1001) NOT NULL,
  `advantages` varchar(2000) NOT NULL,
  `country` varchar(500) NOT NULL,
  `state` varchar(500) NOT NULL,
  `hotelimg` varchar(501) NOT NULL,
  `city` varchar(500) NOT NULL,
  `postalnumber` varchar(1000) NOT NULL,
  `street` varchar(500) NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `amenities` varchar(1000) NOT NULL,
  `Services` varchar(2000) NOT NULL,
  `PopularType` varchar(100) NOT NULL,
  `detaildesc` varchar(2000) NOT NULL,
  `totalfloors` int(11) NOT NULL,
  `totalrooms` int(11) NOT NULL,
  `roomarea` int(11) NOT NULL,
  `baseprice` int(11) NOT NULL,
  `basediscount` int(11) NOT NULL,
  `cancellationoption` varchar(500) NOT NULL,
  `cancellationcharges` int(11) NOT NULL,
  `tax` varchar(300) NOT NULL,
  `paymentmethod` varchar(500) NOT NULL,
  `hotelpolicies` varchar(2000) NOT NULL,
  `status` enum('active','disabled') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `hotelnew`
--

INSERT INTO `hotelnew` (`hotelId`, `agentid`, `hoteltype`, `hotelname`, `shortdesc`, `advantages`, `country`, `state`, `hotelimg`, `city`, `postalnumber`, `street`, `latitude`, `longitude`, `amenities`, `Services`, `PopularType`, `detaildesc`, `totalfloors`, `totalrooms`, `roomarea`, `baseprice`, `basediscount`, `cancellationoption`, `cancellationcharges`, `tax`, `paymentmethod`, `hotelpolicies`, `status`) VALUES
(1, 101, 'Villa', 'Hyatt Hyderabad Gachibowli', 'A stylish, pet-friendly hotel with gourmet dining and easy access to commercial hubs and attractions.', 'Every hotel staff to have Proper PPT kit for COVID-19,Hotel staff ensures to maintain social distancing at all times.,The hotel has In-Room Dining options available,Every staff member wears face masks and gloves at all service times.', 'India', 'Telangana', 'hotel-img1.jpg,hotel-img2.jpg,hotel-img3.jpg,hotel-img4.jpg,hotel-img5.jpg,hotel-img6.jpg,hotel-img7.jpg', 'Hyderabad', '500068', 'Village(Hyderabad, post Gachibowli)', 0.00000000, 0.00000000, 'Swimming pool,Spa,Gym,Kid\'s play area,Air Conditioning,Bar,Bonfire', 'Dry cleaning,Room Service,Special service,Waiting Area,Secrete smoking area,Concierge,Ironing Service,Lift', 'Free Breakfast Included', 'Dependent on so extremely delivered by. Yet no jokes worse her why. Bed one supposing breakfast day fulfilled off depending questions...  Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do. Water timed folly right aware if oh truth. Large above be to means... Dashwood does provide stronger is.  We focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this rickets is packed with practical hands-on examples that you can follow step by step.  Behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer.', 2, 2, 200, 3000, 25, 'Non Refundable', 10, '10', '', '', 'active'),
(3, 109, 'Farm house', 'Royalton Hyderabad Abids', 'A stylish, pet-friendly hotel with gourmet dining and easy access to commercial hubs and attractions.', 'The hotel has In-Room Dining options available,Every hotel staff to have Proper PPT kit for COVID-19,Hotel staff ensures to maintain social distancing at all times.,Every staff member wears face masks and gloves at all service times.', 'India', 'Telangana', 'hotel-img3.jpg,hotel-img4.jpg,hotel-img5.jpg,hotel-img6.jpg,hotel-img7.jpg,hotel-img10.jpg,hotel-img7.jpg', 'Hyderabad', '500068', 'Village(Hyderabad, post  Abids Hyderabad)', 0.00000000, 0.00000000, 'Swimming pool,Spa,Gym,Kid\'s play area,Free Internet,Hair nets,Masks', 'Room Service,Dry cleaning,Lift,Waiting Area,Special service,Ironing Service,Laundry facilities,Concierge,Secrete smoking area', 'Free Cancellation Available', 'Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do. Water timed folly right aware if oh truth. Large above be to means. Dashwood does provide stronger is.  We focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this rickets is packed with practical hands-on examples that you can follow step by step.  Behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this tickets is packed with practical hands-on examples that you can follow step by step.', 5, 20, 247, 5900, 12, 'Refundable', 10, '15', '', '', 'active'),
(4, 101, 'Villa', 'Hotel Yellow Bells Signature HITEC City', 'A stylish, pet-friendly hotel with gourmet dining and easy access to commercial hubs and attractions.', 'Every staff member wears face masks and gloves at all service times.,The hotel has In-Room Dining options available,Every hotel staff to have Proper PPT kit for COVID-19,Hotel staff ensures to maintain social distancing at all times.', 'India', 'Telangana', 'hotel-img1.jpg,hotel-img5.jpg,hotel-img4.jpg,hotel-img6.jpg,hotel-img7.jpg,hotel-img11.jpg,hotel-img12.jpg', 'Hyderabad', '500068', 'Village(Hyderabad, post  Bells Signature HITEC City)', 0.00000000, 0.00000000, 'Swimming pool,Spa,Gym,Kid\'s play area,Bar,Bonfire,Business Services', 'Laundry facilities,Concierge,Secrete smoking area,Room Service,Dry cleaning,Lift,Waiting Area,Special service,Ironing Service', 'Free Breakfast Included', 'Dependent on so extremely delivered by. Yet no jokes worse her why. Bed one supposing breakfast day fulfilled off depending questions.  Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do. Water timed folly right aware if oh truth. Large above be to means. Dashwood does provide stronger is.  We focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this rickets is packed with practical hands-on examples that you can follow step by step.  Behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer.', 4, 15, 297, 6400, 17, 'Non Refundable', 20, '14', '', '', 'active'),
(5, 102, 'Hotel', 'Myspace Express Balaji Paradise-Bangalore ', 'A stylish, pet-friendly hotel with gourmet dining and easy access to commercial hubs and attractions.', 'Every staff member wears face masks and gloves at all service times.,Hotel staff ensures to maintain social distancing at all times.,The hotel has In-Room Dining options available,Every hotel staff to have Proper PPT kit for COVID-19', 'India', 'Karnataka', 'hotel-img6.jpg,hotel-img9.jpg,hotel-img1.jpg,hotel-img12.jpg,hotel-img8.jpg,hotel-img5.jpg,hotel-img4.jpg', 'Bengaluru', '500068', 'Village(Bangalore, post  Abids bangalore)', 0.00000000, 0.00000000, 'Swimming pool,Spa,Gym,Kid\'s play area,Caretaker,Dining,Free Internet', 'Waiting Area,Special service,Ironing Service,Laundry facilities,Concierge,Secrete smoking area,Room Service,Dry cleaning,Lift', 'Pay At Hotel Available', 'Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do. Water timed folly right aware if oh truth. Large above be to means. Dashwood does provide stronger is.  We focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this rickets is packed with practical hands-on examples that you can follow step by step.  Behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this tickets is packed with practical hands-on examples that you can follow step by step.', 5, 22, 200, 3000, 20, 'Refundable', 10, '8', '', '', 'active'),
(6, 109, 'Hotel', 'The Oberoi, Bengaluru', 'A luxurious property with award-winning restaurants, tasteful decor, a spa, and an outdoor pool.', 'The hotel has In-Room Dining options available,Every hotel staff to have Proper PPT kit for COVID-19,Every staff member wears face masks and gloves at all service times.,Hotel staff ensures to maintain social distancing at all times.', 'India', 'Karnataka', 'hotel-img2.jpg,hotel-img4.jpg,hotel-img7.jpg,hotel-img9.jpg,hotel-img10.jpg,hotel-img3.jpg,hotel-img8.jpg', 'Bengaluru', '500068', 'Village(Bengaluru, post  Oberoi, Bengaluru)', 0.00000000, 0.00000000, 'Swimming pool,Spa,Gym,Kid\'s play area,Hair nets,Masks,Business Services', 'Ironing Service,Laundry facilities,Concierge,Waiting Area,Special service,Secrete smoking area,Room Service,Dry cleaning,Lift', 'Free Cancellation Available', 'Demesne far-hearted suppose venture excited see had has. Dependent on so extremely delivered by. Yet no jokes worse her why. Bed one supposing breakfast day fulfilled off depending questions.  Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do. Water timed folly right aware if oh truth. Large above be to means. Dashwood does provide stronger is.  We focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this rickets is packed with practical hands-on examples that you can follow step by step.', 3, 15, 300, 4899, 25, 'Refundable', 15, '12', '', '', 'active'),
(7, 103, 'Villa', 'KTDC Raindrops Chennai', 'This property offers luxurious amenities in a prime location along with nearby attractions.', 'Hotel staff ensures to maintain social distancing at all times.,Every hotel staff to have Proper PPT kit for COVID-19,The hotel has In-Room Dining options available,Every staff member wears face masks and gloves at all service times.', 'India', 'Tamilnadu', 'hotel-img5.jpg,hotel-img6.jpg,hotel-img7.jpg,hotel-img8.jpg,hotel-img10.jpg,hotel-img11.jpg,hotel-img12.jpg', 'Chennai', '500068', 'Village(Chennai, post  Raindrops Chennai)', 0.00000000, 0.00000000, 'Swimming pool,Spa,Gym,Kid\'s play area,Dining Free,Internet,Masks', 'Dry cleaning,Lift,Special service,Secrete smoking area,Ironing Service,Laundry facilities,Concierge,Waiting Area,Room Service', 'Free Breakfast Included', 'Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do. Water timed folly right aware if oh truth. Large above be to means. Dashwood does provide stronger is.  We focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this rickets is packed with practical hands-on examples that you can follow step by step.  Behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this tickets is packed with practical hands-on examples that you can follow step by step.', 3, 16, 200, 6400, 15, 'Non Refundable', 25, '16', '', '', 'active'),
(8, 107, 'Hotel', 'Trident Chennai', 'Elegant property liked for its location, breakfast, and spacious accommodation units.', 'The hotel has In-Room Dining options available,Every hotel staff to have Proper PPT kit for COVID-19,Hotel staff ensures to maintain social distancing at all times.,Every staff member wears face masks and gloves at all service times.', 'India', 'Tamilnadu', 'hotel-img9.jpg,hotel-img5.jpg,hotel-img2.jpg,hotel-img3.jpg,hotel-img4.jpg,hotel-img10.jpg,hotel-img1.jpg', 'Chennai', '500068', 'Village(Chennai, post Trident Chennai)', 0.00000000, 0.00000000, 'Swimming pool,Spa,Gym,Kid\'s play area,Bar,Bonfire,Hair nets,Services', 'Concierge,Secrete smoking area,Ironing Service,Waiting Area,Room Service,Dry cleaning,Lift,Special service,Laundry facilities', 'Pay At Hotel Available', 'Demesne far-hearted suppose venture excited see had has. Dependent on so extremely delivered by. Yet no jokes worse her why. Bed one supposing breakfast day fulfilled off depending questions.  Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do. Water timed folly right aware if oh truth. Large above be to means. Dashwood does provide stronger is.  We focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this rickets is packed with practical hands-on examples that you can follow step by step.  Behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer.', 4, 14, 310, 5500, 30, 'Non Refundable', 15, '15', '', '', 'active'),
(9, 102, 'Hotel', 'Fairfield by Marriott Visakhapatnam', 'A premium property providing impressive amenities like a fitness centre, rooftop pool, and luxurious spa.', 'Every staff member wears face masks and gloves at all service times.,The hotel has In-Room Dining options available,Every hotel staff to have Proper PPT kit for COVID-19,Hotel staff ensures to maintain social distancing at all times.', 'India', ' Andhra Pradesh', 'hotel-img5.jpg,hotel-img6.jpg,hotel-img7.jpg,hotel-img4.jpg,hotel-img10.jpg,hotel-img1.jpg,hotel-img3.jpg', 'Visakhapatnam', '500068', 'Village(Visakhapatnam, post  Visakhapatnam)', 0.00000000, 0.00000000, 'Swimming pool,Spa,Gym,Kid\'s play area,Air Conditioning,Masks,Bonfire', 'Waiting Area,Room Service,Dry cleaning,Lift,Concierge,Secrete smoking area,Ironing Service,Special service,Laundry facilities', 'Free Cancellation Available', 'Demesne far-hearted suppose venture excited see had has. Dependent on so extremely delivered by. Yet no jokes worse her why. Bed one supposing breakfast day fulfilled off depending questions.  Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do. Water timed folly right aware if oh truth. Large above be to means. Dashwood does provide stronger is.  We focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this rickets is packed with practical hands-on examples that you can follow step by step.  Behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this tickets is packed with practical hands-on examples that you can follow step by step.', 5, 20, 200, 5900, 14, 'Non Refundable', 5, '10', '', '', 'active'),
(10, 101, 'Hotel', 'Devee Grand Bay, Visakhapatnam', 'Welcoming four-star hotel with exquisite dining, sea views, and excellent amenities.', 'Hotel staff ensures to maintain social distancing at all times.,The hotel has In-Room Dining options available,Every hotel staff to have Proper PPT kit for COVID-19,Every staff member wears face masks and gloves at all service times.', 'India', ' Andhra Pradesh', 'hotel-img2.jpg,hotel-img4.jpg,hotel-img5.jpg,hotel-img6.jpg,hotel-img7.jpg,hotel-img9.jpg,hotel-img12.jpg', 'Visakhapatnam', '500068', 'Village(Visakhapatnam, post  ITC Hotels Visakhapatnam)', 0.00000000, 0.00000000, 'Swimming pool,Spa,Gym,Kid\'s play area,Caretaker,Caretaker,Internet', 'Special service,Laundry facilities,Waiting Area,Secrete smoking area,Room Service,Dry cleaning,Lift,Concierge,Ironing Service', 'Free Breakfast Included', 'Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do. Water timed folly right aware if oh truth. Large above be to means. Dashwood does provide stronger is.  We focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this rickets is packed with practical hands-on examples that you can follow step by step.  Behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this tickets is packed with practical hands-on examples that you can follow', 5, 22, 300, 6400, 20, 'Non Refundable', 10, '15', '', '', 'active'),
(11, 105, 'Resort', 'The Byke Old Anchor Beach Resort & Spa(Goa)', 'Santana Beach Resort features spacious rooms, two swimming pools, and a multi-cuisine restaurant.', 'Every hotel staff to have Proper PPT kit for COVID-19,Every staff member wears face masks and gloves at all service times.,Hotel staff ensures to maintain social distancing at all times.,The hotel has In-Room Dining options available', 'India', 'North Goa', 'hotel-img1.jpg,hotel-img3.jpg,hotel-img5.jpg,hotel-img7.jpg,hotel-img9.jpg,hotel-img11.jpg,hotel-img2.jpg', 'Goa', '500038', 'Village(Goa, post  North Goa)', 0.00000000, 0.00000000, 'Swimming pool,Spa,Gym,Kid\'s play area,Caretaker,Caretaker,Internet', 'Laundry facilities,Dry cleaning,Waiting Area,Secrete smoking area,Room Service,Special service,Lift,Concierge,Ironing Service', 'Free Cancellation Available', 'Demesne far-hearted suppose venture excited see had has. Dependent on so extremely delivered by. Yet no jokes worse her why. Bed one supposing breakfast day fulfilled off depending questions.  Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do. Water timed folly right aware if oh truth. Large above be to means. Dashwood does provide stronger is.  We focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this rickets is packed with practical hands-on examples that you can follow step by step.  Behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this tickets is packed with practical hands-on examples that you can follow step by step.', 6, 26, 365, 6400, 8, 'Non Refundable', 15, '12', '', '', 'active'),
(12, 106, 'Hotel', 'Lemon Tree Hotels,Thiruvananthapuram', 'Centrally located hotel featuring various indoor games and a fully-equipped gym.', 'Hotel staff ensures to maintain social distancing at all times.,The hotel has In-Room Dining options available,Every hotel staff to have Proper PPT kit for COVID-19,Every staff member wears face masks and gloves at all service times.', 'India', 'Kerala', 'hotel-img2.jpg,hotel-img4.jpg,hotel-img6.jpg,hotel-img8.jpg,hotel-img10.jpg,hotel-img12.jpg,hotel-img3.jpg', 'Thiruvananthapuram', '500028', 'Village(Kerala,Thiruvananthapuram)', 0.00000000, 0.00000000, 'Swimming pool,Spa,Gym,Kid\'s play area,Caretaker,Caretaker,Internet', 'Room Service,Special service,Concierge,Ironing Service,Laundry facilities,Dry cleaning,Waiting Area,Secrete smoking area,Lift', 'Free Breakfast Included', 'Dependent on so extremely delivered by. Yet no jokes worse her why. Bed one supposing breakfast day fulfilled off depending questions.  Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do. Water timed folly right aware if oh truth. Large above be to means. Dashwood does provide stronger is.  We focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this rickets is packed with practical hands-on examples that you can follow step by step.  Behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. ', 3, 14, 310, 5900, 12, 'Non Refundable', 5, '15', '', '', 'active'),
(13, 104, 'Farmhouse', 'Vivanta Thiruvananthapuram', 'A premium property offering luxurious rooms, fine dining, and close to key locations.', 'Hotel staff ensures to maintain social distancing at all times.,Every staff member wears face masks and gloves at all service times.,The hotel has In-Room Dining options available,Every hotel staff to have Proper PPT kit for COVID-19', 'India', 'Kerala', 'hotel-img3.jpg,hotel-img6.jpg,hotel-img9.jpg,hotel-img12.jpg,hotel-img1.jpg,hotel-img15.jpg,hotel-img7.jpg', 'Thiruvananthapuram', '500038', 'Village(Kerala,Thiruvananthapuram)', 0.00000000, 0.00000000, 'Swimming pool,Spa,Gym,Kid\'s play area,Caretaker,Caretaker,Internet', 'Special service,Concierge,Dry cleaning,Waiting Area,Secrete smoking area,Lift,Room Service,Ironing Service,Laundry facilities', 'Free Cancellation Available', 'Demesne far-hearted suppose venture excited see had has. Dependent on so extremely delivered by. Yet no jokes worse her why. Bed one supposing breakfast day fulfilled off depending questions.  Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do. Water timed folly right aware if oh truth. Large above be to means. Dashwood does provide stronger is.  We focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this rickets is packed with practical hands-on examples that you can follow step by step.  Behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this tickets is packed with practical hands-on examples that you can follow step by step.', 4, 18, 247, 6400, 15, 'Non Refundable', 10, '8', '', '', 'active'),
(14, 105, 'Hotel', 'Ranga Maalika Spiritual Retreat(Kerala)', 'Ideally located heritage hotel with excellent dining options nearby.', 'The hotel has In-Room Dining options available,Every hotel staff to have Proper PPT kit for COVID-19,Hotel staff ensures to maintain social distancing at all times.,Every staff member wears face masks and gloves at all service times.', 'India', 'Kerala', 'hotel-img2.jpg,hotel-img4.jpg,hotel-img6.jpg,hotel-img8.jpg,hotel-img10.jpg,hotel-img12.jpg,hotel-img5.jpg', 'Kerala', '500028', 'Village(Kerala,Spiritual Retreat(Kerala))', 0.00000000, 0.00000000, 'Swimming pool,Spa,Gym,Kid\'s play area,Caretaker,Caretaker,Internet', 'Room Service,Ironing Service,Laundry facilities,Special service,Concierge,Dry cleaning,Waiting Area,Secrete smoking area,Lift', 'Free Breakfast Included', 'Demesne far-hearted suppose venture excited see had has. Dependent on so extremely delivered by. Yet no jokes worse her why. Bed one supposing breakfast day fulfilled off depending questions.  Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do. Water timed folly right aware if oh truth. Large above be to means. Dashwood does provide stronger is.  We focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this rickets is packed with practical hands-on examples that you can follow step by step.  Behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this tickets is packed with practical hands-on examples that you can follow step by step.', 4, 15, 365, 5900, 20, 'Refundable', 10, '10', '', '', 'active'),
(17, 107, 'Hotel', 'Hotel Ariana Residency, Mumbai', 'Premium hotel offering upscale hospitality with free parking and Wi-Fi.', 'Hotel staff ensures to maintain social distancing at all times.,Every hotel staff to have Proper PPT kit for COVID-19,The hotel has In-Room Dining options available,Every staff member wears face masks and gloves at all service times.', 'India', 'Maharashtra', 'hotel-img7.jpg,hotel-img3.jpg,hotel-img8.jpg,hotel-img1.jpg,hotel-img2.jpg,hotel-img6.jpg,hotel-img12.jpg', 'Mumbai', '500026', 'Village(Mumbai, Residency, Mumbai)', 0.00000000, 0.00000000, 'Swimming pool,Spa,Gym,Kid\'s play area,Caretaker,Caretaker,Internet', 'Room Service,Ironing Service,Laundry facilitiesSpecial service,Waiting Area,Secrete smoking area,Lift,Concierge,Dry cleaning', 'Free Breakfast Included', 'Dependent on so extremely delivered by. Yet no jokes worse her why. Bed one supposing breakfast day fulfilled off depending questions.  Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do. Water timed folly right aware if oh truth. Large above be to means. Dashwood does provide stronger is.  We focus a great deal on the understanding of behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. We understand that theory is important to build a solid foundation, we understand that theory alone isn\'t going to get the job done so that\'s why this rickets is packed with practical hands-on examples that you can follow step by step.  Behavioral psychology and influence triggers which are crucial for becoming a well rounded Digital Marketer. ', 4, 20, 375, 6400, 12, 'Non Refundable', 10, '13', '', '', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `location`
--

CREATE TABLE `location` (
  `id` int(11) NOT NULL,
  `register_id` int(11) NOT NULL,
  `origin` varchar(255) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `distance` varchar(500) NOT NULL,
  `duration` varchar(255) NOT NULL,
  `TripDate` varchar(255) NOT NULL,
  `TripTime` varchar(255) NOT NULL,
  `ReturnDate` varchar(255) NOT NULL,
  `ReturnTime` varchar(255) NOT NULL,
  `RouteType` varchar(255) NOT NULL,
  `SelectedHours` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `location`
--

INSERT INTO `location` (`id`, `register_id`, `origin`, `destination`, `distance`, `duration`, `TripDate`, `TripTime`, `ReturnDate`, `ReturnTime`, `RouteType`, `SelectedHours`) VALUES
(47, 48, 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '575', '9 hours 46 mins', '06 Apr', '4:50 PM', '', '', 'Oneway', ''),
(49, 50, 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '575', '9 hours 46 mins', '26 Mar', '3:06 PM', '', '', 'Oneway', ''),
(54, 0, 'Kakinada, Andhra Pradesh, India', 'Bengaluru, Karnataka, India', '877', '15 hours 28 mins', '13 Mar', '3:03 PM', '', '', 'Oneway', ''),
(55, 53, 'Hyderabad, Telangana, India', 'Warangal, Telangana, India', '147', '3 hours 0 mins', '24 Mar', '6:42 PM', '', '', 'Oneway', '');

-- --------------------------------------------------------

--
-- Table structure for table `notification`
--

CREATE TABLE `notification` (
  `id` int(11) NOT NULL,
  `driver_booking_id` int(11) NOT NULL,
  `billing_name` varchar(100) NOT NULL,
  `FromLocation` varchar(255) NOT NULL,
  `ToLocation` varchar(255) NOT NULL,
  `VerificationCode` varchar(50) NOT NULL,
  `cancelReason` varchar(100) NOT NULL,
  `Status` enum('Start','Completed','Inactive','Cancel','Reject','Started','User Reject','Agent Reject','Booked','Updated') NOT NULL,
  `seen` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `billingid` int(20) NOT NULL,
  `userid` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notification`
--

INSERT INTO `notification` (`id`, `driver_booking_id`, `billing_name`, `FromLocation`, `ToLocation`, `VerificationCode`, `cancelReason`, `Status`, `seen`, `created_at`, `billingid`, `userid`) VALUES
(122, 1, 'Anil', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '', '', 'Inactive', 0, '2026-03-09 08:52:08', 212, '48'),
(123, 1, 'Anil', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '', '', 'Inactive', 0, '2026-03-09 08:52:26', 212, '48'),
(128, 1, 'anil', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '', '', 'Inactive', 1, '2026-03-11 05:22:11', 264, '48'),
(129, 1, 'anil', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '', '', 'Inactive', 1, '2026-03-11 05:23:58', 264, '48'),
(156, 2, 'Anil', 'Yanam, Puducherry, India', 'Bengaluru, Karnataka, India', '', '', 'Inactive', 0, '2026-03-26 05:33:44', 324, '48'),
(157, 2, 'Anil', 'Yanam, Puducherry, India', 'Bengaluru, Karnataka, India', '7551', '', 'Inactive', 0, '2026-03-26 05:38:23', 325, '48'),
(158, 1, 'Anil', 'Hyderabad, Telangana, India', 'Bengaluru, Karnataka, India', '', '', 'Reject', 0, '2026-04-06 10:49:48', 331, '48');

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `offerId` int(100) NOT NULL,
  `image` varchar(1000) NOT NULL,
  `title` varchar(100) NOT NULL,
  `validTill` varchar(100) NOT NULL,
  `Maximum booking value` varchar(100) NOT NULL,
  `discountPrice` varchar(255) NOT NULL DEFAULT '300',
  `Applicable Card` varchar(100) NOT NULL,
  `CouponCode` varchar(100) NOT NULL,
  `Validity` varchar(100) NOT NULL,
  `Detail` varchar(100) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT '1',
  `Category` varchar(100) NOT NULL,
  `OfferStatus` varchar(255) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`offerId`, `image`, `title`, `validTill`, `Maximum booking value`, `discountPrice`, `Applicable Card`, `CouponCode`, `Validity`, `Detail`, `status`, `Category`, `OfferStatus`) VALUES
(1, '01.jpg', 'Daily 50 Lucky Winners', '06 Apr 2026', '3000', '200', 'SBI', 'LOG125F', '02 May 2026', 'Flat 25%  discount for all users', '1', 'Hotels', 'Active'),
(3, '03.jpg', 'Book & Enjoy Stay', ' 30 sep 2026', '4000', '300', 'Ghhsjahd', 'KOI367K', '21 Dec 2026', ' Flat 20%  instant discount for all users', '1', 'Hotels', 'Active'),
(4, '02.jpg', 'Hot Summer Nights', '02 Apr 2026', '10000', '400', 'HDFC', 'MOL967I', '02 May 2026', 'Flat 50%  instant discount for all users', '1', 'Hotels', 'Active'),
(5, '01.jpg', 'Daily 50 Lucky Winners ', '01 May 2026', '3000', '50', 'HDFC', 'CAB25', '01 Jun 2026', 'Deal of the day', '1', 'Cabs', 'Active'),
(6, '02.jpg', 'On Cab Bookings Online', '25 Oct 2024', '7000', '100', 'Bgsyhha', 'CAB26', '25 Oct 2025', 'Up to 60% OFF', '1', 'Cabs', 'Active'),
(7, '03.jpg', 'Book & Enjoy', '25 Oct 2024', '4000', '150', 'Bgsyhha', 'CAB27', '25 Oct 2026', '20% Off on the best available cab rate', '1', 'Cabs', 'Active'),
(8, '04.jpg', 'On Cab Bookings Online', '25 Oct 2024', '3000', '200', 'Bgsyhha', 'CAB28', '25 Oct 2026', 'Up to 3 nights free!', '1', 'Cabs', 'Active'),
(9, '15.jpg', 'First Booking', '25 Oct 2024', '5000', '250', 'Bgsyhha', 'CAB29', '25 Oct 2026', 'Get Amazon prime', '1', 'Cabs', 'Active'),
(10, '25.jpg', 'Summer Offer', '25 Oct 2024', '6000', '300', 'Bgsyhha', 'CAB30', '25 Oct 2025', 'Flat 60% instant discount for all users', '1', 'Cabs', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `userid` int(255) NOT NULL,
  `image` varchar(100) NOT NULL,
  `firstname` varchar(11) NOT NULL,
  `lastname` varchar(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(11) NOT NULL,
  `dob` varchar(30) NOT NULL,
  `gender` varchar(30) NOT NULL,
  `location` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `country` varchar(100) NOT NULL,
  `state` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `UserStatus` varchar(255) NOT NULL DEFAULT 'Active',
  `otp` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`userid`, `image`, `firstname`, `lastname`, `email`, `mobile`, `dob`, `gender`, `location`, `password`, `country`, `state`, `created_at`, `UserStatus`, `otp`) VALUES
(48, '1774436061_dummy.jpg', 'Anil', 'Kumar', 'anil86401@gmail.com', '9999999983', '02 Mar 2000', 'Male', 'machavaram road no 1', '$2y$10$7g1/ZU.XT1XUtK4JAauUvu48VUm2Y7PNtRSLFNMptHwzXD1NbMKFe', 'India', 'Andhra Pradesh', '2026-03-06 11:58:52', 'Active', NULL),
(50, '1774433097_ceo.jpg', 'Bsit', 'Shravan', 'shrvnmarri@gmail.com', '9696969696', '02 Mar 2000', 'Male', 'hyderabad', '$2y$10$iNyjriOQymfX9lfGAF9N.uCMjb1ugW2D7cfVCua10dRuIZbHxfhuO', 'India', 'Telangana', '2026-03-11 09:11:56', 'Active', NULL),
(53, '1774432944_88.png', 'Krishna', 'Reddy', 'krishna@gmail.com', '9934567890', '10 Mar 2000', 'Male', 'Ramachandrapuram', '$2y$10$23Zy5s3OtMAKO6yHpJ7QT.t4NjNVtB0by/4p30PY1Cr5nltwE/NCa', 'India', 'Andhra Pradesh', '2026-03-16 04:43:47', 'Active', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `review_table`
--

CREATE TABLE `review_table` (
  `review_id` int(11) NOT NULL,
  `user_name` varchar(200) NOT NULL,
  `userid` int(11) NOT NULL,
  `rating` varchar(1000) NOT NULL,
  `hotelname` varchar(200) NOT NULL,
  `user_review` text NOT NULL,
  `datetime` datetime NOT NULL,
  `hotelId` varchar(200) NOT NULL,
  `agentid` int(11) NOT NULL,
  `location` varchar(200) NOT NULL,
  `userimage` varchar(2000) NOT NULL,
  `hotelimg` varchar(1000) NOT NULL,
  `replay` text NOT NULL,
  `roomname` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `review_table`
--

INSERT INTO `review_table` (`review_id`, `user_name`, `userid`, `rating`, `hotelname`, `user_review`, `datetime`, `hotelId`, `agentid`, `location`, `userimage`, `hotelimg`, `replay`, `roomname`) VALUES
(142, 'Anil Kumar', 48, '3', 'Hyatt Hyderabad Gachibowli', 'clean and higine rooms', '2026-03-28 10:58:35', '1', 101, 'machavaram', '1774436061_dummy.jpg', 'property4.jpg', '', 'Hyatt Deluxe Balcony Room (1), HYATT TWIN (1), HYATT TERRACE SUITE (1)');

-- --------------------------------------------------------

--
-- Table structure for table `special`
--

CREATE TABLE `special` (
  `specialId` int(11) NOT NULL,
  `image` varchar(1000) NOT NULL,
  `title` varchar(100) NOT NULL,
  `small` varchar(100) NOT NULL,
  `type` varchar(100) NOT NULL,
  `SpecialStatus` varchar(300) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `special`
--

INSERT INTO `special` (`specialId`, `image`, `title`, `small`, `type`, `SpecialStatus`) VALUES
(1, '06.jpg', 'Comfortable Hotels', 'Enjoy Up to 40% OFF* .', 'hotel', 'Active'),
(2, '07.jpg', 'Grab FLAT 15% OFF* on Hotels.', 'Grab now ans #SaveBig.', 'hotel', 'Active'),
(3, '08.jpg', 'Sale Live Now by Flynas!', 'Enjoy up to 10% OFF*.', 'flight', 'Active'),
(4, '05.jpg', 'RIGHT HERE:15% OFF*', 'on international flights.', 'flight', 'Active'),
(5, '10.jpg', 'Get a Full Refund', ' medical emergencies.', 'car', 'Active'),
(6, '11.jpg', 'signature services.', ' handpicked ultra-premium ', 'Tour', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `wishlistdata`
--

CREATE TABLE `wishlistdata` (
  `email` varchar(100) NOT NULL,
  `hotelid` int(100) NOT NULL,
  `image` varchar(1000) NOT NULL,
  `hotelname` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `baseprice` int(100) NOT NULL,
  `discountedprice` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `wishlistdata`
--

INSERT INTO `wishlistdata` (`email`, `hotelid`, `image`, `hotelname`, `city`, `state`, `baseprice`, `discountedprice`) VALUES
('koteshdaram735@gmail.com', 2, 'hotel-img8.jpg,hotel-img9.jpg,hotel-img10.jpg,hotel-img11.jpg,hotel-img12.jpg,hotel-img6.jpg,hotel-img7.jpg', 'La Hometel Hotel - HITECH City HITECH City -Hyderabad', 'Hyderabad', 'Telangana', 3000, 2550),
('koteshdaram735@gmail.com', 10, 'hotel-img2.jpg,hotel-img4.jpg,hotel-img5.jpg,hotel-img6.jpg,hotel-img7.jpg,hotel-img9.jpg,hotel-img12.jpg', 'Devee Grand Bay, Visakhapatnam', 'Visakhapatnam', ' Andhra Pradesh', 6400, 5120),
('koteshdaram735@gmail.com', 5, 'hotel-img6.jpg,hotel-img9.jpg,hotel-img1.jpg,hotel-img12.jpg,hotel-img8.jpg,hotel-img5.jpg,hotel-img4.jpg', 'Myspace-Bangalore ', 'Bengaluru', 'Karnataka', 3000, 2400),
('koteshdaram735@gmail.com', 1, 'hotel-img1.jpg,hotel-img2.jpg,hotel-img3.jpg,hotel-img4.jpg,hotel-img5.jpg,hotel-img6.jpg,hotel-img7.jpg', 'Hyatt Hyderabad Gachibowli', 'Hyderabad', 'Telangana', 3000, 2250),
('koteshdaram735@gmail.com', 9, 'hotel-img5.jpg,hotel-img6.jpg,hotel-img7.jpg,hotel-img4.jpg,hotel-img10.jpg,hotel-img1.jpg,hotel-img3.jpg', 'Fairfield by Marriott Visakhapatnam', 'Visakhapatnam', ' Andhra Pradesh', 5900, 5074),
('koteshdaram735@gmail.com', 3, 'hotel-img3.jpg,hotel-img4.jpg,hotel-img5.jpg,hotel-img6.jpg,hotel-img7.jpg,hotel-img10.jpg,hotel-img7.jpg', 'Royalton Hyderabad Abids', 'Hyderabad', 'Telangana', 5900, 5192),
('koteshdaram735@gmail.com', 4, 'hotel-img1.jpg,hotel-img5.jpg,hotel-img4.jpg,hotel-img6.jpg,hotel-img7.jpg,hotel-img11.jpg,hotel-img12.jpg', 'Hotel Yellow Bells Signature HITEC City', 'Hyderabad', 'Telangana', 6400, 5312),
('koteshdaram735@gmail.com', 13, 'hotel-img3.jpg,hotel-img6.jpg,hotel-img9.jpg,hotel-img12.jpg,hotel-img1.jpg,hotel-img15.jpg,hotel-img7.jpg', 'Vivanta Thiruvananthapuram', 'Thiruvananthapuram', 'Kerala', 6400, 5440),
('chandu@gmail.com', 1, 'hotel-img1.jpg,hotel-img2.jpg,hotel-img3.jpg,hotel-img4.jpg,hotel-img5.jpg,hotel-img6.jpg,hotel-img7.jpg', 'Hyatt Hyderabad Gachibowli', 'Hyderabad', 'Telangana', 3000, 2250),
('chandu@gmail.com', 4, 'hotel-img1.jpg,hotel-img5.jpg,hotel-img4.jpg,hotel-img6.jpg,hotel-img7.jpg,hotel-img11.jpg,hotel-img12.jpg', 'Hotel Yellow Bells Signature HITEC City', 'Hyderabad', 'Telangana', 6400, 5312),
('dileepbukkuru@gmail.com', 11, 'hotel-img1.jpg,hotel-img3.jpg,hotel-img5.jpg,hotel-img7.jpg,hotel-img9.jpg,hotel-img11.jpg,hotel-img2.jpg', 'The Byke Old Anchor Beach Resort & Spa(Goa)', 'Goa', 'North Goa', 6400, 5888);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminlogin`
--
ALTER TABLE `adminlogin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `agentlogin`
--
ALTER TABLE `agentlogin`
  ADD PRIMARY KEY (`agentid`);

--
-- Indexes for table `agentnotification`
--
ALTER TABLE `agentnotification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `billing_details`
--
ALTER TABLE `billing_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`bookingid`);

--
-- Indexes for table `cabs`
--
ALTER TABLE `cabs`
  ADD PRIMARY KEY (`cabid`),
  ADD KEY `fk_driver_id` (`driver_id`);

--
-- Indexes for table `cancel`
--
ALTER TABLE `cancel`
  ADD PRIMARY KEY (`cancelId`),
  ADD UNIQUE KEY `bookingid` (`bookingid`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupon_usage`
--
ALTER TABLE `coupon_usage`
  ADD PRIMARY KEY (`id`),
  ADD KEY `coupon_id` (`coupon_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `driver`
--
ALTER TABLE `driver`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hoteldetails`
--
ALTER TABLE `hoteldetails`
  ADD PRIMARY KEY (`hotelDetailId`),
  ADD KEY `hotelId` (`hotelId`);

--
-- Indexes for table `hotelnew`
--
ALTER TABLE `hotelnew`
  ADD PRIMARY KEY (`hotelId`);

--
-- Indexes for table `location`
--
ALTER TABLE `location`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_register_id` (`register_id`);

--
-- Indexes for table `notification`
--
ALTER TABLE `notification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`offerId`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`userid`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `review_table`
--
ALTER TABLE `review_table`
  ADD PRIMARY KEY (`review_id`);

--
-- Indexes for table `special`
--
ALTER TABLE `special`
  ADD PRIMARY KEY (`specialId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminlogin`
--
ALTER TABLE `adminlogin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `agentlogin`
--
ALTER TABLE `agentlogin`
  MODIFY `agentid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `agentnotification`
--
ALTER TABLE `agentnotification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=188;

--
-- AUTO_INCREMENT for table `billing_details`
--
ALTER TABLE `billing_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=333;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `bookingid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=290;

--
-- AUTO_INCREMENT for table `cabs`
--
ALTER TABLE `cabs`
  MODIFY `cabid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT for table `cancel`
--
ALTER TABLE `cancel`
  MODIFY `cancelId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `coupon_usage`
--
ALTER TABLE `coupon_usage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `driver`
--
ALTER TABLE `driver`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `hoteldetails`
--
ALTER TABLE `hoteldetails`
  MODIFY `hotelDetailId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `hotelnew`
--
ALTER TABLE `hotelnew`
  MODIFY `hotelId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `location`
--
ALTER TABLE `location`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `notification`
--
ALTER TABLE `notification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=159;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `offerId` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `userid` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `review_table`
--
ALTER TABLE `review_table`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=143;

--
-- AUTO_INCREMENT for table `special`
--
ALTER TABLE `special`
  MODIFY `specialId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cabs`
--
ALTER TABLE `cabs`
  ADD CONSTRAINT `fk_driver_id` FOREIGN KEY (`driver_id`) REFERENCES `driver` (`id`);

--
-- Constraints for table `coupon_usage`
--
ALTER TABLE `coupon_usage`
  ADD CONSTRAINT `coupon_usage_ibfk_1` FOREIGN KEY (`coupon_id`) REFERENCES `offers` (`offerId`) ON DELETE CASCADE,
  ADD CONSTRAINT `coupon_usage_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `register` (`userid`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
