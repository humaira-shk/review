-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 01, 2025 at 10:21 AM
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
-- Database: `review`
--

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `name` text DEFAULT NULL,
  `email` text DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `review` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`name`, `email`, `comment`, `review`) VALUES
('Humaira Shaikh', 'humairashaikh2209@gmail.com', 'very great work. Appreciated👏🏻', 5),
('Humaira Shaikh', 'huma123@gmail.com', 'great', 3),
('Vikash', 'Vikashsingh@99gmail.com', 'very good', 3),
('Vikash', 'Vikashsingh@99gmail.com', 'very good', 3),
('Humaira Shaikh', 'dfdf@gmail.com', 'hhdhfghsgdhf', 2),
('Vikash', 'huma123@gmail.com', 'ahjhdjhjdh', 5),
('huma', 'humairashaikh2209@gmail.com', 'hr', 2);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
