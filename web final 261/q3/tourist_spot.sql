-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 28, 2026 at 06:08 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tourism`
--

-- --------------------------------------------------------

--
-- Table structure for table `tourist_spot`
--

CREATE TABLE `tourist_spot` (
  `spotid` int(11) NOT NULL,
  `spotname` varchar(60) NOT NULL,
  `region` varchar(50) NOT NULL,
  `category` varchar(30) NOT NULL,
  `rating` float NOT NULL,
  `entryfee` int(11) NOT NULL,
  `visitorsperyear` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tourist_spot`
--

INSERT INTO `tourist_spot` (`spotid`, `spotname`, `region`, `category`, `rating`, `entryfee`, `visitorsperyear`) VALUES
(1, 'coxs bazar beach', 'ctg', 'beach', 4.9, 0, 150000),
(2, 'sundarbans forest', 'khl', 'nature', 4.3, 150, 80000),
(3, 'ratargul forest', 'syl', 'nature', 4.8, 100, 60000),
(4, 'kuakata beach', 'ptu', 'beach', 4.5, 0, 90000),
(5, 'shat gambuj mosque', 'bgh', 'heritage', 4.7, 30, 70000),
(6, 'paharpur', 'nwg', 'heritage', 4.1, 30, 40000);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tourist_spot`
--
ALTER TABLE `tourist_spot`
  ADD PRIMARY KEY (`spotid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
