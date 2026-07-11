-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 8, 2025
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Charset settings
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `chatroom`
--

-- --------------------------------------------------------
-- Table structure for table `msg`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `msg`;
CREATE TABLE `msg` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `phone` varchar(100) NOT NULL,
  `msg` varchar(400) NOT NULL,
  `uname` varchar(400) NOT NULL,
  `category` varchar(50) NOT NULL DEFAULT 'Normal',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert dummy messages
INSERT INTO `msg` (`id`, `phone`, `msg`, `uname`, `category`) VALUES
(22, '11223344', 'hi freelancer', 'laheef', 'Normal'),
(23, '44332211', 'g youtuber', 'yasir hussain', 'Normal'),
(24, '11223344', 'kitna earn ker rahy ho', 'youtuber', 'Normal'),
(25, '44332211', '1000$ per month', 'freelancer', 'Normal'),
(26, '44332211', 'and you?', 'laheef', 'Normal');

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uname` varchar(100) NOT NULL,
  `phone` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert sample users
INSERT INTO `users` (`id`, `uname`, `phone`) VALUES
(1, 'laheef', '22222222'),
(2, 'yasir hussain', '03041771932'),
(3, 'youtuber', '11223344'),
(4, 'freelancer', '44332211');

-- --------------------------------------------------------
-- Table structure for table `hate_msg`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `hate_msg`;
CREATE TABLE `hate_msg` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `phone` varchar(100) NOT NULL,
  `msg` varchar(400) NOT NULL,
  `uname` varchar(400) NOT NULL,
  `category` varchar(50) NOT NULL DEFAULT 'Hate',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- No initial data, will be inserted by addmsg.php only if category is Hate

COMMIT;

-- Charset restore
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
