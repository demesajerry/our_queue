-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 21, 2023 at 05:45 PM
-- Server version: 10.4.20-MariaDB
-- PHP Version: 7.4.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `template_general`
--

-- --------------------------------------------------------

--
-- Table structure for table `access`
--

CREATE TABLE `access` (
  `a_id` int(11) NOT NULL,
  `at_id` int(11) NOT NULL,
  `link_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `access`
--

INSERT INTO `access` (`a_id`, `at_id`, `link_id`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 3),
(4, 1, 4),
(5, 1, 5),
(6, 1, 6);

-- --------------------------------------------------------

--
-- Table structure for table `access_type`
--

CREATE TABLE `access_type` (
  `at_id` int(11) NOT NULL,
  `access_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `access_type`
--

INSERT INTO `access_type` (`at_id`, `access_type`, `status`) VALUES
(1, 'SUPER ADMIN', 0),
(2, 'ADMIN', 0),
(3, 'USER', 0);

-- --------------------------------------------------------

--
-- Table structure for table `link`
--

CREATE TABLE `link` (
  `link_id` int(11) NOT NULL,
  `link` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `icon` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent_id` int(11) NOT NULL,
  `multiple` int(11) NOT NULL,
  `arrangement` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `link`
--

INSERT INTO `link` (`link_id`, `link`, `status`, `icon`, `label`, `parent_id`, `multiple`, `arrangement`) VALUES
(1, 'Dashboard/', 0, 'nav-icon fas fa-tachometer-alt', 'Dashboard', 0, 0, 0),
(2, 'Admin', 0, 'fa fa-cogs', 'Admin', 0, 1, 5),
(3, 'Reports', 0, 'nav-icon fas fa-copy', 'Reports', 0, 1, 0),
(4, 'Users/', 0, 'far fa-circle nav-icon', 'Users', 2, 0, 0),
(5, 'Admin/access_type', 0, 'far fa-circle nav-icon', 'Access', 2, 0, 0),
(6, 'Admin/link', 0, 'far fa-circle nav-icon', 'Links', 2, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `uid` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(200) NOT NULL,
  `access` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `is_disabled` int(1) NOT NULL,
  `home_page` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`uid`, `first_name`, `middle_name`, `last_name`, `username`, `password`, `access`, `email`, `is_disabled`, `home_page`) VALUES
(1, 'jerry', 'vasquez', 'de mesa', 'pido', '$2y$10$zDeARw.WdmfjKb1XQIbO4.GaNDUzLZJ8oInDYJ7Xc40XpTuiU5hya', '1', 'demesa.jerry@gmail.com', 0, 1),
(2, 'jerson', 'dela cruz', 'cecilio', 'jerson', '$2y$10$HfTl6xrxLn6VFE8FLgRN7eqPsNGW3JNobWMhtRw1w9Hlow7OdWgDS', '1', 'jerson.cecilio@losbanos.gov.ph', 0, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `access`
--
ALTER TABLE `access`
  ADD PRIMARY KEY (`a_id`),
  ADD KEY `a_id` (`a_id`),
  ADD KEY `link_id` (`link_id`);

--
-- Indexes for table `access_type`
--
ALTER TABLE `access_type`
  ADD PRIMARY KEY (`at_id`),
  ADD KEY `at_id` (`at_id`);

--
-- Indexes for table `link`
--
ALTER TABLE `link`
  ADD PRIMARY KEY (`link_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`uid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `access`
--
ALTER TABLE `access`
  MODIFY `a_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `access_type`
--
ALTER TABLE `access_type`
  MODIFY `at_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `link`
--
ALTER TABLE `link`
  MODIFY `link_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `uid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
