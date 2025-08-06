-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 27, 2025 at 12:55 PM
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
-- Database: `product`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `ID` int(10) NOT NULL,
  `Name` varchar(500) NOT NULL,
  `Stock` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`ID`, `Name`, `Stock`) VALUES
(1, 'Alien Breed Evolution', 6),
(2, 'Worms Reloaded', 15),
(3, 'SuperTuxKart', 13),
(4, 'Tyrian (2000)', 13),
(5, 'Quake III Arena', 15),
(6, 'Prince of Persia 3D', 7),
(7, '0 A.D', 10),
(8, 'Roller Coaster Tycoon 2', 14),
(9, 'Wolfenstein 3D', 9);

-- --------------------------------------------------------

--
-- Table structure for table `table1`
--

CREATE TABLE `table1` (
  `ID` int(10) NOT NULL,
  `Name` varchar(500) NOT NULL,
  `Quantity` int(10) NOT NULL,
  `Price` decimal(30,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `table1`
--

INSERT INTO `table1` (`ID`, `Name`, `Quantity`, `Price`) VALUES
(106, 'Alien Breed Evolution', 19, 2200.00),
(107, 'Worms Reloaded', 16, 4800.00),
(108, 'SuperTuxKart', 3, 600.00),
(109, 'Tyrian (2000)', 3, 300.00),
(110, 'Prince of Persia 3D', 8, 1600.00),
(111, '0 A.D', 6, 900.00),
(112, 'Wolfenstein 3D', 6, 1500.00),
(113, 'Quake III Arena', 1, 500.00),
(114, 'Roller Coaster Tycoon 2', 1, 350.00);

-- --------------------------------------------------------

--
-- Table structure for table `tranhistory`
--

CREATE TABLE `tranhistory` (
  `refNum` int(4) NOT NULL,
  `Name` varchar(120) NOT NULL,
  `Quantity` int(3) NOT NULL,
  `Price` int(6) NOT NULL,
  `Date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tranhistory`
--

INSERT INTO `tranhistory` (`refNum`, `Name`, `Quantity`, `Price`, `Date`) VALUES
(1, 'Alien Breed Evolution', 1, 200, '2025-04-27 12:54:30');

-- --------------------------------------------------------

--
-- Table structure for table `transaction`
--

CREATE TABLE `transaction` (
  `ID` int(10) NOT NULL,
  `Total` decimal(11,2) NOT NULL,
  `Discount` int(10) NOT NULL,
  `Discounted` decimal(11,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction`
--

INSERT INTO `transaction` (`ID`, `Total`, `Discount`, `Discounted`) VALUES
(16, 56.00, 20, 46.40),
(17, 28.00, 20, 23.20),
(18, 55.68, 20, 46.40),
(19, 27.84, 20, 23.20),
(20, 46.40, 20, 46.40),
(21, 23.20, 20, 23.20),
(22, 29.00, 0, 29.00),
(23, 135.00, 20, 108.00),
(24, 116.00, 20, 92.80),
(25, 35.00, 20, 28.00),
(28, 19.00, 10, 17.10),
(29, 67.00, 10, 60.30),
(30, 106.00, 20, 84.80),
(31, 58.00, 0, 58.00),
(32, 841.00, 0, 841.00),
(33, 100.00, 0, 100.00),
(34, 600.00, 0, 600.00),
(35, 200.00, 0, 200.00),
(36, 400.00, 0, 400.00),
(37, 900.00, 30, 630.00),
(38, 800.00, 0, 800.00),
(39, 500.00, 0, 500.00),
(40, 300.00, 0, 300.00),
(41, 700.00, 0, 700.00),
(42, 174.00, 30, 121.80),
(43, 1100.00, 0, 1100.00),
(44, 1600.00, 0, 1600.00),
(45, 1000.00, 0, 1000.00),
(46, 1200.00, 0, 1200.00),
(47, 2150.00, 0, 2150.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `table1`
--
ALTER TABLE `table1`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tranhistory`
--
ALTER TABLE `tranhistory`
  ADD PRIMARY KEY (`refNum`);

--
-- Indexes for table `transaction`
--
ALTER TABLE `transaction`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `table1`
--
ALTER TABLE `table1`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `tranhistory`
--
ALTER TABLE `tranhistory`
  MODIFY `refNum` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `transaction`
--
ALTER TABLE `transaction`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
