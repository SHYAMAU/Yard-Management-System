-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307:3307
-- Generation Time: Aug 16, 2026 at 06:37 PM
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
-- Database: `yms`
--

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `id` int(11) NOT NULL,
  `fname` varchar(22) NOT NULL,
  `lname` varchar(22) NOT NULL,
  `uname` varchar(22) NOT NULL,
  `password` varchar(22) NOT NULL,
  `confirmpass` varchar(22) NOT NULL,
  `email` varchar(22) NOT NULL,
  `cnum` varchar(22) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `fname`, `lname`, `uname`, `password`, `confirmpass`, `email`, `cnum`) VALUES
(1, 'meghna', 'bvss', 'meghnabvss', 'please', 'please', 'm@gmail.com', '9100572429'),
(4, 'shyam', 'sundar', 'shyamsundar', '123456', '123456', 'ss@gmail.com', '6854878875'),
(7, 'Manasa', 'Balantrapu', 'manasabvss', 'Manumegi@123', 'Manumegi@123', 'bvssmanu24@gmail.com', '9121382409'),
(8, 'shyam', 'sundar', 'shyamsundar', 'shyam123', 'shyam123', 'shyamsundar3868@gmail.', '6300969281'),
(9, 'preethi', 'a', 'preethia', 'preethi', 'preethi', 'preethi@gmail.com', '9090909090'),
(10, 'MEGHANA', 'BALANTRAPU', 'meghana', 'meghana123', 'meghana123', 'bvssmanu24@gmail.com', '09121382409');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
