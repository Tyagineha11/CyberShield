-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 03, 2026 at 10:52 AM
-- Server version: 11.8.6-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u128474296_cyber_security`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `activity` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `activity`, `ip_address`, `created_at`) VALUES
(1, 1, 'User Logged In', '::1', '2026-03-29 11:43:49'),
(2, 1, 'User Logged In', '::1', '2026-03-29 11:55:05'),
(3, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com', '::1', '2026-03-29 11:57:55'),
(4, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com', '::1', '2026-03-29 11:58:08'),
(5, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com', '::1', '2026-03-29 11:58:16'),
(6, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com', '::1', '2026-03-29 11:58:24'),
(7, NULL, 'Account locked for tyagi.neha1130@gmail.com due to multiple failed attempts', '::1', '2026-03-29 11:58:32'),
(8, 3, 'User Logged In', '::1', '2026-03-29 12:06:50'),
(9, 3, 'User Logged In', '::1', '2026-03-29 12:18:35'),
(10, 3, 'User Logged In', '::1', '2026-03-29 12:22:15'),
(11, 1, 'User Logged In', '::1', '2026-03-29 12:26:55'),
(12, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com', '::1', '2026-03-29 12:44:08'),
(13, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com', '::1', '2026-03-29 12:44:14'),
(14, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com', '::1', '2026-03-29 12:44:21'),
(15, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com', '::1', '2026-03-29 12:44:27'),
(16, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com', '::1', '2026-03-29 12:44:38'),
(17, NULL, 'Account locked for tyagi.neha1130@gmail.com due to multiple failed attempts', '::1', '2026-03-29 12:44:46'),
(18, 3, 'User Logged In', '::1', '2026-03-29 13:30:59'),
(19, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com (Risk: low)', '::1', '2026-03-29 14:09:42'),
(20, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com (Risk: low)', '::1', '2026-03-29 14:09:49'),
(21, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com (Risk: low)', '::1', '2026-03-29 14:10:02'),
(22, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com (Risk: low)', '::1', '2026-03-29 14:15:14'),
(23, 1, 'User Logged In', '::1', '2026-03-29 14:41:33'),
(24, 1, 'User Logged In', '::1', '2026-03-29 15:14:37'),
(25, 1, 'User Logged In', '::1', '2026-03-29 15:17:02'),
(26, 1, 'User Logged In', '::1', '2026-03-29 15:20:54'),
(27, 1, 'User Logged In', '::1', '2026-03-29 15:35:07'),
(28, 1, 'User Logged In', '::1', '2026-03-29 16:16:36'),
(29, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com (Risk: low)', '::1', '2026-03-29 16:16:55'),
(30, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com (Risk: low)', '::1', '2026-03-29 16:18:33'),
(31, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com (Risk: low)', '::1', '2026-03-29 16:18:39'),
(32, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com (Risk: low)', '::1', '2026-03-29 16:19:24'),
(33, 1, 'User Logged In', '::1', '2026-03-29 16:19:32'),
(34, 1, 'User Logged In', '2402:3a80:4578:1edb:e9d0:a811:6f9b:80ff', '2026-03-29 18:09:46'),
(35, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com (Risk: low)', '2402:3a80:4578:1edb:e9d0:a811:6f9b:80ff', '2026-03-29 18:10:35'),
(36, NULL, 'Failed login attempt for priyanka1@gmail.com (Risk: low)', '2402:3a80:4578:1edb:e9d0:a811:6f9b:80ff', '2026-03-29 18:11:31'),
(37, 1, 'User Logged In', '42.104.188.14', '2026-03-29 18:26:20'),
(38, 1, 'User Logged In', '2402:3a80:4579:75ba:35cf:c2b8:3da9:560c', '2026-03-30 19:30:29'),
(39, 1, 'User Logged In', '2402:3a80:4579:75ba:2071:6fbd:c502:f9c4', '2026-03-30 20:04:37'),
(40, 1, 'User Logged In', '2402:3a80:4579:75ba:2071:6fbd:c502:f9c4', '2026-03-30 20:09:46'),
(41, 1, 'User Logged In', '2402:3a80:4579:75ba:35cf:c2b8:3da9:560c', '2026-03-30 20:10:39'),
(42, 1, 'User Logged In', '2402:3a80:4579:75ba:2071:6fbd:c502:f9c4', '2026-03-30 20:20:56'),
(43, 1, 'User Logged In', '2402:3a80:4579:75ba:35cf:c2b8:3da9:560c', '2026-03-30 20:21:06'),
(44, 1, 'User Logged In', '42.104.190.113', '2026-03-30 20:34:17'),
(45, 1, 'User Logged In', '2402:3a80:43b2:8bd0:35cf:c2b8:3da9:560c', '2026-03-30 22:21:48'),
(46, 1, 'User Logged In', '2402:3a80:43b2:8bd0:cdcb:3a9c:2bde:93b', '2026-03-30 22:22:16'),
(47, 1, 'User Logged In', '42.108.30.3', '2026-03-30 22:33:09'),
(48, 1, 'User Logged In', '42.108.30.3', '2026-03-30 22:35:45'),
(49, NULL, 'Failed login attempt for tyagi.neha1130@gmail.com (Risk: low)', '42.108.30.3', '2026-03-30 22:39:51'),
(50, 1, 'User Logged In', '42.108.30.3', '2026-03-30 22:39:58'),
(51, 1, 'User Logged In', '2402:3a80:43b2:8bd0:35cf:c2b8:3da9:560c', '2026-03-31 08:18:10'),
(52, 1, 'User Logged In', '2402:3a80:43b2:8bd0:35cf:c2b8:3da9:560c', '2026-03-31 08:26:35'),
(53, 1, 'User Logged In', '2402:3a80:43a3:7698:c517:db62:2ad5:a3d2', '2026-03-31 11:02:30'),
(54, 1, 'User Logged In', '2402:3a80:43a3:7698:c517:db62:2ad5:a3d2', '2026-03-31 11:17:58'),
(55, 1, 'User Logged In', '42.108.28.233', '2026-03-31 11:19:34'),
(56, 1, 'User Logged In', '42.108.25.19', '2026-04-01 11:35:43');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `email`, `password`) VALUES
(1, 'admin@gmail.com', 'e10adc3949ba59abbe56e057f20f883e');

-- --------------------------------------------------------

--
-- Table structure for table `alerts`
--

CREATE TABLE `alerts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `alert_text` text NOT NULL,
  `severity` enum('low','medium','high') NOT NULL DEFAULT 'low',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('unread','read') DEFAULT 'unread'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alerts`
--

INSERT INTO `alerts` (`id`, `user_id`, `ip_address`, `alert_text`, `severity`, `created_at`, `status`) VALUES
(1, 1, NULL, 'Scam message detected - Risk: Low', 'low', '2026-03-24 13:48:51', 'read'),
(2, 1, NULL, 'Scam message detected - Risk: Low', 'low', '2026-03-24 13:49:29', 'read'),
(3, 1, NULL, 'Scam message detected - Risk: Low', 'low', '2026-03-24 14:03:02', 'read'),
(4, 1, NULL, 'Scam message detected - Risk: Low', 'low', '2026-03-24 14:03:17', 'read'),
(5, 1, NULL, 'Scam message detected - Risk: Low', 'low', '2026-03-24 14:04:17', 'read'),
(6, 1, NULL, 'Scam message detected - Risk: Low', 'low', '2026-03-24 14:05:40', 'read'),
(7, 1, NULL, 'Scam message detected - Risk: Low', 'low', '2026-03-24 14:05:48', 'read'),
(8, 1, NULL, 'Password checked - Strength: Weak', 'high', '2026-03-24 14:12:50', 'read'),
(9, 1, NULL, 'Password checked - Strength: Medium', 'medium', '2026-03-24 14:13:20', 'read'),
(10, 1, NULL, 'Password checked - Strength: Medium', 'medium', '2026-03-24 14:13:36', 'read'),
(11, 1, NULL, 'Password checked - Strength: Strong', 'low', '2026-03-24 14:13:50', 'read'),
(12, 1, NULL, 'Password checked - Strength: Strong', 'low', '2026-03-24 14:14:28', 'read'),
(13, 1, NULL, 'Link scanned - Risk: Low Risk', 'low', '2026-03-24 14:34:49', 'read'),
(14, 1, NULL, 'Link scanned - Risk: Low Risk', 'low', '2026-03-24 14:35:23', 'read'),
(15, 1, NULL, 'Link scanned - Risk: High Risk', 'high', '2026-03-24 14:36:58', 'read'),
(16, 1, NULL, 'Link scanned - Risk: High Risk', 'high', '2026-03-24 14:37:35', 'read'),
(17, 1, NULL, 'Link scanned - Risk: High Risk', 'high', '2026-03-24 14:37:56', 'read'),
(18, 1, NULL, 'Link scanned - Risk: High Risk', 'high', '2026-03-24 14:38:54', 'read'),
(19, 1, NULL, 'Link scanned - Risk: High Risk', 'high', '2026-03-24 14:41:28', 'read'),
(20, 1, NULL, 'Password checked - Strength: Weak', 'high', '2026-03-26 07:55:25', 'read'),
(21, 1, NULL, 'Link scanned - Risk: Low Risk', 'low', '2026-03-26 12:35:59', 'read'),
(22, 1, NULL, 'Link scanned - Risk: High Risk', 'high', '2026-03-26 12:36:08', 'read'),
(23, 1, NULL, 'Password checked - Strength: Medium', 'medium', '2026-03-26 13:46:27', 'read'),
(24, 1, '::1', 'User logged in successfully', 'low', '2026-03-29 11:43:49', 'read'),
(25, 1, '::1', 'User logged in successfully', 'low', '2026-03-29 11:55:05', 'read'),
(26, NULL, '::1', 'Failed login attempt for tyagi.neha1130@gmail.com', 'high', '2026-03-29 11:57:55', 'read'),
(27, NULL, '::1', 'Failed login attempt for tyagi.neha1130@gmail.com', 'high', '2026-03-29 11:58:08', 'read'),
(28, NULL, '::1', 'Failed login attempt for tyagi.neha1130@gmail.com', 'high', '2026-03-29 11:58:16', 'read'),
(29, NULL, '::1', 'Failed login attempt for tyagi.neha1130@gmail.com', 'high', '2026-03-29 11:58:24', 'read'),
(30, NULL, '::1', 'Account locked due to multiple failed attempts', 'high', '2026-03-29 11:58:32', 'read'),
(31, 3, '::1', 'User logged in successfully', 'low', '2026-03-29 12:06:50', 'read'),
(32, 3, '::1', 'User logged in successfully', 'low', '2026-03-29 12:18:35', 'read'),
(33, 3, '::1', 'User logged in successfully', 'low', '2026-03-29 12:22:15', 'read'),
(34, 1, '::1', 'User logged in successfully', 'low', '2026-03-29 12:26:55', 'read'),
(35, NULL, '::1', 'Failed login attempt for tyagi.neha1130@gmail.com', 'high', '2026-03-29 12:44:08', 'read'),
(36, NULL, '::1', 'Failed login attempt for tyagi.neha1130@gmail.com', 'high', '2026-03-29 12:44:14', 'read'),
(37, NULL, '::1', 'Failed login attempt for tyagi.neha1130@gmail.com', 'high', '2026-03-29 12:44:21', 'read'),
(38, NULL, '::1', 'Failed login attempt for tyagi.neha1130@gmail.com', 'high', '2026-03-29 12:44:27', 'read'),
(39, NULL, '::1', 'Failed login attempt for tyagi.neha1130@gmail.com', 'high', '2026-03-29 12:44:38', 'read'),
(40, NULL, '::1', 'Account locked due to multiple failed attempts', 'high', '2026-03-29 12:44:46', 'read'),
(41, 3, '::1', 'User logged in successfully', 'low', '2026-03-29 13:30:59', 'read'),
(42, NULL, '::1', 'AI Risk: low login attempt for tyagi.neha1130@gmail.com', 'low', '2026-03-29 14:09:42', 'read'),
(43, NULL, '::1', 'AI Risk: low login attempt for tyagi.neha1130@gmail.com', 'low', '2026-03-29 14:09:49', 'read'),
(44, NULL, '::1', 'AI Risk: low login attempt for tyagi.neha1130@gmail.com', 'low', '2026-03-29 14:10:02', 'read'),
(45, NULL, '::1', 'AI Risk: low login attempt for tyagi.neha1130@gmail.com', 'low', '2026-03-29 14:15:14', 'read'),
(46, 1, '::1', 'User logged in successfully', 'low', '2026-03-29 14:41:33', 'read'),
(47, 1, NULL, 'Scam message detected - Risk: Low', 'low', '2026-03-29 15:11:45', 'read'),
(48, 1, NULL, 'Scam message detected - Risk: Low', 'low', '2026-03-29 15:11:51', 'read'),
(49, 1, '::1', 'User logged in successfully', 'low', '2026-03-29 15:14:37', 'read'),
(50, 1, NULL, 'Password checked - Strength: Weak', 'high', '2026-03-29 15:15:27', 'read'),
(51, 1, NULL, 'Password checked - Strength: Weak', 'high', '2026-03-29 15:15:51', 'read'),
(52, 1, '::1', 'User logged in successfully', 'low', '2026-03-29 15:17:02', 'read'),
(53, 1, '::1', 'User logged in successfully', 'low', '2026-03-29 15:20:54', 'read'),
(54, 1, '::1', 'User logged in successfully', 'low', '2026-03-29 15:35:07', 'read'),
(55, 1, '::1', 'User logged in successfully', 'low', '2026-03-29 16:16:36', 'read'),
(56, NULL, '::1', 'AI Risk: low login attempt for tyagi.neha1130@gmail.com', 'low', '2026-03-29 16:16:55', 'read'),
(57, NULL, '::1', 'AI Risk: low login attempt for tyagi.neha1130@gmail.com', 'low', '2026-03-29 16:18:33', 'read'),
(58, NULL, '::1', 'AI Risk: low login attempt for tyagi.neha1130@gmail.com', 'low', '2026-03-29 16:18:39', 'read'),
(59, NULL, '::1', 'AI Risk: low login attempt for tyagi.neha1130@gmail.com', 'low', '2026-03-29 16:19:24', 'read'),
(60, 1, '::1', 'User logged in successfully', 'low', '2026-03-29 16:19:32', 'read'),
(61, 1, '2402:3a80:4578:1edb:e9d0:a811:6f9b:80ff', 'User logged in successfully', 'low', '2026-03-29 18:09:46', 'read'),
(62, NULL, '2402:3a80:4578:1edb:e9d0:a811:6f9b:80ff', 'AI Risk: low login attempt for tyagi.neha1130@gmail.com', 'low', '2026-03-29 18:10:35', 'read'),
(63, NULL, '2402:3a80:4578:1edb:e9d0:a811:6f9b:80ff', 'AI Risk: low login attempt for priyanka1@gmail.com', 'low', '2026-03-29 18:11:31', 'read'),
(64, 1, '42.104.188.14', 'User logged in successfully', 'low', '2026-03-29 18:26:20', 'read'),
(65, 1, '2402:3a80:4579:75ba:35cf:c2b8:3da9:560c', 'User logged in successfully', 'low', '2026-03-30 19:30:29', 'read'),
(66, 1, '2402:3a80:4579:75ba:2071:6fbd:c502:f9c4', 'User logged in successfully', 'low', '2026-03-30 20:04:37', 'read'),
(67, 1, '2402:3a80:4579:75ba:2071:6fbd:c502:f9c4', 'User logged in successfully', 'low', '2026-03-30 20:09:46', 'read'),
(68, 1, '2402:3a80:4579:75ba:35cf:c2b8:3da9:560c', 'User logged in successfully', 'low', '2026-03-30 20:10:39', 'read'),
(69, 1, '2402:3a80:4579:75ba:2071:6fbd:c502:f9c4', 'User logged in successfully', 'low', '2026-03-30 20:20:56', 'read'),
(70, 1, '2402:3a80:4579:75ba:35cf:c2b8:3da9:560c', 'User logged in successfully', 'low', '2026-03-30 20:21:06', 'read'),
(71, 1, '42.104.190.113', 'User logged in successfully', 'low', '2026-03-30 20:34:17', 'read'),
(72, 1, '2402:3a80:43b2:8bd0:35cf:c2b8:3da9:560c', 'User logged in successfully', 'low', '2026-03-30 22:21:48', 'read'),
(73, 1, '2402:3a80:43b2:8bd0:cdcb:3a9c:2bde:93b', 'User logged in successfully', 'low', '2026-03-30 22:22:16', 'read'),
(74, 1, '42.108.30.3', 'User logged in successfully', 'low', '2026-03-30 22:33:09', 'read'),
(75, 1, '42.108.30.3', 'User logged in successfully', 'low', '2026-03-30 22:35:45', 'read'),
(76, NULL, '42.108.30.3', 'AI Risk: low login attempt for tyagi.neha1130@gmail.com', 'low', '2026-03-30 22:39:51', 'read'),
(77, 1, '42.108.30.3', 'User logged in successfully', 'low', '2026-03-30 22:39:58', 'read'),
(78, 1, '2402:3a80:43b2:8bd0:35cf:c2b8:3da9:560c', 'User logged in successfully', 'low', '2026-03-31 08:18:10', 'read'),
(79, 1, '2402:3a80:43b2:8bd0:35cf:c2b8:3da9:560c', 'User logged in successfully', 'low', '2026-03-31 08:26:35', 'read'),
(80, 1, '2402:3a80:43a3:7698:c517:db62:2ad5:a3d2', 'User logged in successfully', 'low', '2026-03-31 11:02:30', 'read'),
(81, 1, '2402:3a80:43a3:7698:c517:db62:2ad5:a3d2', 'User logged in successfully', 'low', '2026-03-31 11:17:58', 'read'),
(82, 1, '42.108.28.233', 'User logged in successfully', 'low', '2026-03-31 11:19:34', 'read'),
(83, 1, '42.108.25.19', 'User logged in successfully', 'low', '2026-04-01 11:35:43', 'unread');

-- --------------------------------------------------------

--
-- Table structure for table `link_scans`
--

CREATE TABLE `link_scans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `url` text DEFAULT NULL,
  `risk_level` varchar(20) DEFAULT NULL,
  `score` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `link_scans`
--

INSERT INTO `link_scans` (`id`, `user_id`, `url`, `risk_level`, `score`, `created_at`) VALUES
(1, 1, 'https://zusthire.com/', 'Low Risk', 20, '2026-03-24 14:34:49'),
(2, 1, 'https://ntechcreation.in/', 'Low Risk', 20, '2026-03-24 14:35:23'),
(3, 1, 'https://bit.ly/free-bank-offer', 'High Risk', 90, '2026-03-24 14:36:58'),
(4, 1, 'http://update-login-security-alert.bit.ly', 'High Risk', 90, '2026-03-24 14:37:35'),
(5, 1, 'http://update-login-security-alert.bit.ly', 'High Risk', 90, '2026-03-24 14:37:56'),
(6, 1, 'http://update-login-security-alert.bit.ly', 'High Risk', 90, '2026-03-24 14:38:54'),
(7, 1, 'http://update-login-security-alert.bit.ly', 'High Risk', 90, '2026-03-24 14:41:28'),
(8, 1, 'https://ntechcreation.in/', 'Low Risk', 20, '2026-03-26 12:35:59'),
(9, 1, 'https://bit.ly/free-bank-offer', 'High Risk', 90, '2026-03-26 12:36:08');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `attempt_time` datetime DEFAULT current_timestamp(),
  `ip_address` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `email`, `attempt_time`, `ip_address`) VALUES
(26, 'priyanka1@gmail.com', '2026-03-29 18:11:31', '2402:3a80:4578:1edb:e9d0:a811:6f9b:80ff');

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `login_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_logs`
--

INSERT INTO `login_logs` (`id`, `user_id`, `email`, `ip_address`, `login_time`) VALUES
(1, 1, 'tyagi.neha1130@gmail.com', '::1', '2026-03-26 18:14:32'),
(2, 2, 'tyagi.vidhi123@gmail.com', '::1', '2026-03-26 18:16:08'),
(3, 1, 'tyagi.neha1130@gmail.com', '::1', '2026-03-26 18:16:52'),
(4, 1, 'tyagi.neha1130@gmail.com', '::1', '2026-03-28 20:06:31'),
(5, 1, 'tyagi.neha1130@gmail.com', '::1', '2026-03-29 17:13:49'),
(6, 1, 'tyagi.neha1130@gmail.com', '::1', '2026-03-29 17:25:05'),
(7, 3, 'priyanka1@gmail.com', '::1', '2026-03-29 17:36:50'),
(8, 3, 'priyanka1@gmail.com', '::1', '2026-03-29 17:48:35'),
(9, 3, 'priyanka1@gmail.com', '::1', '2026-03-29 17:52:15'),
(10, 1, 'tyagi.neha1130@gmail.com', '::1', '2026-03-29 17:56:55'),
(11, 3, 'priyanka1@gmail.com', '::1', '2026-03-29 19:00:59'),
(12, 1, 'tyagi.neha1130@gmail.com', '::1', '2026-03-29 20:11:33'),
(13, 1, 'tyagi.neha1130@gmail.com', '::1', '2026-03-29 20:44:37'),
(14, 1, 'tyagi.neha1130@gmail.com', '::1', '2026-03-29 20:47:02'),
(15, 1, 'tyagi.neha1130@gmail.com', '::1', '2026-03-29 20:50:54'),
(16, 1, 'tyagi.neha1130@gmail.com', '::1', '2026-03-29 21:05:07'),
(17, 1, 'tyagi.neha1130@gmail.com', '::1', '2026-03-29 21:46:36'),
(18, 1, 'tyagi.neha1130@gmail.com', '::1', '2026-03-29 21:49:32'),
(19, 1, 'tyagi.neha1130@gmail.com', '2402:3a80:4578:1edb:e9d0:a811:6f9b:80ff', '2026-03-29 18:09:46'),
(20, 1, 'tyagi.neha1130@gmail.com', '42.104.188.14', '2026-03-29 18:26:20'),
(21, 1, 'tyagi.neha1130@gmail.com', '2402:3a80:4579:75ba:35cf:c2b8:3da9:560c', '2026-03-30 19:30:29'),
(22, 1, 'tyagi.neha1130@gmail.com', '2402:3a80:4579:75ba:2071:6fbd:c502:f9c4', '2026-03-30 20:04:37'),
(23, 1, 'tyagi.neha1130@gmail.com', '2402:3a80:4579:75ba:2071:6fbd:c502:f9c4', '2026-03-30 20:09:46'),
(24, 1, 'tyagi.neha1130@gmail.com', '2402:3a80:4579:75ba:35cf:c2b8:3da9:560c', '2026-03-30 20:10:39'),
(25, 1, 'tyagi.neha1130@gmail.com', '2402:3a80:4579:75ba:2071:6fbd:c502:f9c4', '2026-03-30 20:20:56'),
(26, 1, 'tyagi.neha1130@gmail.com', '2402:3a80:4579:75ba:35cf:c2b8:3da9:560c', '2026-03-30 20:21:06'),
(27, 1, 'tyagi.neha1130@gmail.com', '42.104.190.113', '2026-03-30 20:34:17'),
(28, 1, 'tyagi.neha1130@gmail.com', '2402:3a80:43b2:8bd0:35cf:c2b8:3da9:560c', '2026-03-30 22:21:48'),
(29, 1, 'tyagi.neha1130@gmail.com', '2402:3a80:43b2:8bd0:cdcb:3a9c:2bde:93b', '2026-03-30 22:22:16'),
(30, 1, 'tyagi.neha1130@gmail.com', '42.108.30.3', '2026-03-30 22:33:09'),
(31, 1, 'tyagi.neha1130@gmail.com', '42.108.30.3', '2026-03-30 22:35:45'),
(32, 1, 'tyagi.neha1130@gmail.com', '42.108.30.3', '2026-03-30 22:39:58'),
(33, 1, 'tyagi.neha1130@gmail.com', '2402:3a80:43b2:8bd0:35cf:c2b8:3da9:560c', '2026-03-31 08:18:10'),
(34, 1, 'tyagi.neha1130@gmail.com', '2402:3a80:43b2:8bd0:35cf:c2b8:3da9:560c', '2026-03-31 08:26:35'),
(35, 1, 'tyagi.neha1130@gmail.com', '2402:3a80:43a3:7698:c517:db62:2ad5:a3d2', '2026-03-31 11:02:30'),
(36, 1, 'tyagi.neha1130@gmail.com', '2402:3a80:43a3:7698:c517:db62:2ad5:a3d2', '2026-03-31 11:17:58'),
(37, 1, 'tyagi.neha1130@gmail.com', '42.108.28.233', '2026-03-31 11:19:34'),
(38, 1, 'tyagi.neha1130@gmail.com', '42.108.25.19', '2026-04-01 11:35:43');

-- --------------------------------------------------------

--
-- Table structure for table `password_scans`
--

CREATE TABLE `password_scans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `password_length` int(11) DEFAULT NULL,
  `strength_level` varchar(20) DEFAULT NULL,
  `score` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_scans`
--

INSERT INTO `password_scans` (`id`, `user_id`, `password_length`, `strength_level`, `score`, `created_at`) VALUES
(1, 1, 1, 'Weak', 1, '2026-03-24 14:12:50'),
(2, 1, 14, 'Medium', 2, '2026-03-24 14:13:20'),
(3, 1, 15, 'Medium', 3, '2026-03-24 14:13:36'),
(4, 1, 15, 'Strong', 4, '2026-03-24 14:13:50'),
(5, 1, 15, 'Strong', 4, '2026-03-24 14:14:28'),
(6, 1, 2, 'Weak', 1, '2026-03-26 07:55:25'),
(7, 1, 15, 'Medium', 3, '2026-03-26 13:46:27'),
(8, 1, 1, 'Weak', 1, '2026-03-29 15:15:27'),
(9, 1, 1, 'Weak', 1, '2026-03-29 15:15:51');

-- --------------------------------------------------------

--
-- Table structure for table `security_logs`
--

CREATE TABLE `security_logs` (
  `id` int(11) NOT NULL,
  `log_message` varchar(255) DEFAULT NULL,
  `log_type` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `security_logs`
--

INSERT INTO `security_logs` (`id`, `log_message`, `log_type`, `created_at`) VALUES
(1, 'Admin Unlocked User ID 1', 'medium', '2026-03-26 17:51:31'),
(2, 'Admin Unlocked User ID 1', 'medium', '2026-03-29 17:56:37'),
(3, 'Admin Unlocked User ID 1', 'medium', '2026-03-29 19:39:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `status` enum('active','blocked') DEFAULT 'active',
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL,
  `safety_score` int(11) DEFAULT 75,
  `total_scans` int(11) DEFAULT 0,
  `high_risk` int(11) DEFAULT 0,
  `email_alert` tinyint(1) DEFAULT 1,
  `suspicious_alert` tinyint(1) DEFAULT 1,
  `dark_mode` tinyint(1) DEFAULT 0,
  `account_locked` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `status`, `role`, `created_at`, `last_login`, `safety_score`, `total_scans`, `high_risk`, `email_alert`, `suspicious_alert`, `dark_mode`, `account_locked`) VALUES
(1, 'Neha Tyagi', 'tyagi.neha1130@gmail.com', '$2y$10$Qej7yDvGhvF9RjaifPxRYe5YQpOlnzQtED3t3ln60Piq/Z2wAx7m2', 'active', 'user', '2026-03-24 11:38:33', '2026-03-24 17:51:23', 30, 9, 0, 1, 1, 1, 0),
(2, 'Vidhi Tyagi', 'tyagi.vidhi123@gmail.com', '$2y$10$ChuEee/sFTG2RefZoU.n/.bhObh1MQLbX8qJxsixlVnoKMhfQKJkS', 'active', 'user', '2026-03-26 12:45:54', NULL, 75, 0, 0, 1, 1, 0, 0),
(3, 'Priyanka ', 'priyanka1@gmail.com', '$2y$10$JDGZjR0DNqUrtr0Xn0aOw.9WrPjCGoYdRVd0DOhQ4Yl1PERTw4u/.', 'active', 'user', '2026-03-29 12:06:41', NULL, 75, 0, 0, 1, 1, 0, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alerts`
--
ALTER TABLE `alerts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `link_scans`
--
ALTER TABLE `link_scans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_scans`
--
ALTER TABLE `password_scans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `security_logs`
--
ALTER TABLE `security_logs`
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
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `alerts`
--
ALTER TABLE `alerts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `link_scans`
--
ALTER TABLE `link_scans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `password_scans`
--
ALTER TABLE `password_scans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `security_logs`
--
ALTER TABLE `security_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alerts`
--
ALTER TABLE `alerts`
  ADD CONSTRAINT `alerts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
