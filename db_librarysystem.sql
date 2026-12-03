-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 05:54 AM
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
-- Database: `db_librarysystem`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `accountID` int(10) NOT NULL,
  `accountType` varchar(50) NOT NULL,
  `firstName` varchar(25) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`accountID`, `accountType`, `firstName`, `email`, `password`) VALUES
(1, 'Admin', 'Marky', 'markydenuevo1@gmail.com', '$2y$10$mB/Mv4AdM1lMkvm5s1iBvuF8cbPu.4xL7mFCG/BoRwckgOLJuUgzu'),
(2, 'User', 'Fernando', 'fernandbasibas@gmail.com', '$2y$10$ddINjYsdyicLKOnrmlxXseLa8.nmSRYvc/7TO1Zw3l/Ecbh1hrZ0G'),
(3, 'Faculty', 'Claire', 'clairedytioco@gmail.com', '$2y$10$xZY1dYKc9r10pxYMFrEEeuZsVTbHHoi.eQe2Rk5denB08jCH3KnQi'),
(5, 'User', 'Khim', 'khimretiza@gmail.com', '$2y$10$HjGMNtdpJ6Jp89S7QdoqsObCcT/H.7HQeoMCz0eFQa4x6.pGC.73W'),
(6, 'User', 'Fernando', 'basibas.fernando@gmail.com', '$2y$10$e9gq14WmwIqceYrTbFtC7.pUjRRYgVUa/BNbotVxUogVVBW8SQ4Q.'),
(10, 'User', 'Marky', 'markydenuevo@spist.edu.ph', '$2y$10$WhTzCEVL90C0ySRvWm0CIulpYwJJncEENAQHlc3675WDtTByOt.M2');

-- --------------------------------------------------------

--
-- Table structure for table `tblbookloans`
--

CREATE TABLE `tblbookloans` (
  `BorrowID` bigint(20) UNSIGNED NOT NULL,
  `AccessionNo` varchar(50) NOT NULL,
  `MembershipID` varchar(50) NOT NULL,
  `DateBorrowed` date NOT NULL,
  `DueDate` date NOT NULL,
  `DateReturned` date DEFAULT NULL,
  `Status` enum('borrowed','returned') NOT NULL DEFAULT 'borrowed',
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblbookloans`
--

INSERT INTO `tblbookloans` (`BorrowID`, `AccessionNo`, `MembershipID`, `DateBorrowed`, `DueDate`, `DateReturned`, `Status`, `CreatedAt`) VALUES
(1, '23', '31', '2026-12-01', '2026-12-08', '2026-12-01', 'returned', '2026-11-30 17:20:54'),
(2, '19', '31', '2026-12-01', '2026-12-08', '2026-12-01', 'returned', '2026-11-30 18:21:12'),
(3, '18', '31', '2026-12-01', '2026-12-08', '2026-12-01', 'returned', '2026-11-30 18:22:30'),
(4, '15', '31', '2026-12-01', '2026-12-08', NULL, 'borrowed', '2026-11-30 18:22:52');

-- --------------------------------------------------------

--
-- Table structure for table `tblbooks`
--

CREATE TABLE `tblbooks` (
  `AccessionNo` int(7) NOT NULL,
  `CallNo` int(7) NOT NULL,
  `Title` varchar(50) DEFAULT NULL,
  `Author` varchar(50) NOT NULL,
  `Copyright` varchar(50) NOT NULL,
  `Publisher` varchar(50) DEFAULT NULL,
  `Remarks` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblbooks`
--

INSERT INTO `tblbooks` (`AccessionNo`, `CallNo`, `Title`, `Author`, `Copyright`, `Publisher`, `Remarks`) VALUES
(1, 0, 'Wuthering Heights', 'Emily Brunte', 'Fiction', '10', 'Available'),
(2, 0, '1984', 'George Orwell', 'Fiction', '19', 'Available'),
(3, 0, 'world.execute(me);', 'mill', 'Poetry', '8', 'Available'),
(12, 0, 'A Song of Ice and Fire', 'George R. R. Martin', 'Fiction', '13', 'Available'),
(13, 0, 'Atomic Habits', 'James Clear', 'Non-Fiction', '9', 'Available'),
(15, 0, 'The Encyclopedia of Philosophy', 'James Paul', 'Non-Fiction', '5', 'Borrowed'),
(16, 0, 'National Geographic Atlas of the World', 'National Geographic Society', 'Non-Fiction', '0', 'Borrowed'),
(17, 0, 'The Elements of Style', 'William Strunk Jr. and E.B. White', 'Non-Fiction', '0', 'Borrowed'),
(18, 0, 'An Introduction for Today\'s' Digital World', 'Richard Fox', 'Non-Fiction', '5', 'Available'),
(19, 0, 'The Pragmatic Programmer', 'Andrew Hunt', 'Drama', '14', 'Available'),
(23, 10, 'Testing', 'Fernando', '2026', 'Basibas Publishing House', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `tblborrowedlist`
--

CREATE TABLE `tblborrowedlist` (
  `BorrowID` int(11) NOT NULL,
  `BookID` int(7) NOT NULL,
  `MembershipID` int(7) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `BookTitle` varchar(50) NOT NULL,
  `DateBorrowed` date NOT NULL DEFAULT curdate(),
  `DueDate` date NOT NULL DEFAULT (curdate() + interval 3 day)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblborrowedlist`
--

INSERT INTO `tblborrowedlist` (`BorrowID`, `BookID`, `MembershipID`, `Name`, `BookTitle`, `DateBorrowed`, `DueDate`) VALUES
(20, 12, 2, 'Fernando Basibas', 'A Song of Ice and Fire', '2026-07-27', '2026-07-30'),
(21, 13, 2, 'Fernando Basibas', 'Atomic Habits', '2026-07-27', '2026-07-30'),
(24, 2, 8, 'test test', '1984', '2026-07-27', '2026-07-30'),
(25, 3, 8, 'test test', 'world.execute(me);', '2026-07-27', '2026-07-30'),
(26, 12, 8, 'test test', 'A Song of Ice and Fire', '2026-07-27', '2026-07-30'),
(27, 1, 2, 'Fernando Basibas', 'Wuthering Heights', '2026-07-29', '2026-08-01'),
(28, 3, 6, 'fernand basibas', 'world.execute(me);', '2026-07-29', '2026-08-01');

-- --------------------------------------------------------

--
-- Table structure for table `tblmembers`
--

CREATE TABLE `tblmembers` (
  `memberID` int(10) UNSIGNED NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `ContactNo` varchar(25) NOT NULL,
  `Email` varchar(254) NOT NULL,
  `StudyLevel` enum('elementary','junior-high','senior-high','college') NOT NULL,
  `ProgramStrand` varchar(100) DEFAULT NULL,
  `YearLevel` varchar(30) NOT NULL,
  `Section` varchar(50) NOT NULL,
  `AccountID` varchar(50) NOT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblmembers`
--

INSERT INTO `tblmembers` (`memberID`, `FirstName`, `LastName`, `ContactNo`, `Email`, `StudyLevel`, `ProgramStrand`, `YearLevel`, `Section`, `AccountID`, `CreatedAt`) VALUES
(24, 'Morgan', 'Garcia', '09170000004', 'morgan.garcia@spist.edu.ph', 'college', 'BS Information Technology', '1st Year', 'IT-1A', '2025-0004', '2026-11-30 07:08:40'),
(25, 'Casey', 'Mendoza', '09170000005', 'casey.mendoza@spist.edu.ph', 'elementary', '', 'Grade 6', 'Bonifacio', '2025-0005', '2026-11-30 07:08:40'),
(26, 'Riley', 'Torres', '09170000006', 'riley.torres@spist.edu.ph', 'junior-high', NULL, 'Grade 9', 'Luna', '2025-0006', '2026-11-30 07:08:40'),
(27, 'Jordan', 'Flores', '09170000007', 'jordan.flores@spist.edu.ph', 'senior-high', 'HUMSS', 'Grade 12', 'Quezon', '2025-0007', '2026-11-30 07:08:40'),
(28, 'Avery', 'Ramos', '09170000008', 'avery.ramos@spist.edu.ph', 'college', 'BS Accountancy', '2nd Year', 'BSA-2A', '2025-0008', '2026-11-30 07:08:40'),
(29, 'Drew', 'Villanueva', '09170000009', 'drew.villanueva@spist.edu.ph', 'elementary', NULL, 'Grade 4', 'Del Pilar', '2025-0009', '2026-11-30 07:08:40'),
(30, 'Quinn', 'Bautista', '09170000010', 'quinn.bautista@spist.edu.ph', 'junior-high', NULL, 'Grade 7', 'Silang', '2025-0010', '2026-11-30 07:08:40'),
(31, 'Marky', 'Denuevo', '09000000000', 'markydenuevo@spist.edu.ph', 'junior-high', NULL, '7', 'C', '2026-0011', '2026-11-30 07:16:51');

-- --------------------------------------------------------

--
-- Table structure for table `tblreturnedlist`
--

CREATE TABLE `tblreturnedlist` (
  `ReturnID` int(11) NOT NULL,
  `BookTitle` varchar(50) NOT NULL,
  `Member` varchar(50) NOT NULL,
  `BorrowedDate` date NOT NULL,
  `ReturnedDate` date NOT NULL,
  `Fine` double NOT NULL,
  `MembershipID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblreturnedlist`
--

INSERT INTO `tblreturnedlist` (`ReturnID`, `BookTitle`, `Member`, `BorrowedDate`, `ReturnedDate`, `Fine`, `MembershipID`) VALUES
(2, 'Wuthering Heights', 'Marky Denuevo', '2026-05-30', '2026-05-31', 0, 0),
(4, 'A Song of Ice and Fire', 'Ferdinand Mark', '2026-06-06', '2026-06-07', 0, 0),
(5, 'Wuthering Heights', 'Fernand Basibas', '2026-07-27', '2026-07-30', 0, 2),
(6, 'world.execute(me);', 'Fernand Basibas', '2026-07-27', '2026-07-30', 0, 2),
(7, '1984', 'Fernand Basibas', '2026-07-27', '2026-07-30', 0, 2),
(8, 'Wuthering Heights', 'Fernand Basibas', '2026-07-27', '2026-07-30', 0, 2),
(9, 'The Pragmatic Programmer', 'Fernand Basibas', '2026-07-27', '2026-07-30', 0, 2),
(10, 'The Pragmatic Programmer', 'Fernand Basibas', '2026-07-27', '2026-07-30', 0, 2),
(11, '1984', 'Fernando Basibas', '2026-07-27', '2026-07-30', 0, 2),
(12, 'The Pragmatic Programmer', 'kei dot', '2026-07-27', '2026-07-30', 0, 7),
(13, 'Wuthering Heights', 'test test', '2026-07-27', '2026-07-30', 0, 8),
(14, 'Wuthering Heights', 'test test', '2026-07-27', '2026-07-30', 0, 8),
(15, 'Wuthering Heights', 'Fernando Basibas', '2026-07-27', '2026-07-30', 0, 2),
(16, 'world.execute(me);', 'Fernando Basibas', '2026-07-27', '2026-07-30', 0, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tblstaff`
--

CREATE TABLE `tblstaff` (
  `facultyID` int(10) UNSIGNED NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `ContactNo` varchar(25) NOT NULL,
  `Email` varchar(254) NOT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblstaff`
--

INSERT INTO `tblstaff` (`facultyID`, `FirstName`, `LastName`, `ContactNo`, `Email`, `CreatedAt`) VALUES
(22, 'Cameron', 'Aquino', '09280000002', 'cameron.aquino@spist.edu.ph', '2026-11-30 07:08:40'),
(23, 'Skyler', 'Castillo', '09280000003', 'skyler.castillo@spist.edu.ph', '2026-11-30 07:08:40'),
(24, 'Reese', 'Domingo', '09280000004', 'reese.domingo@spist.edu.ph', '2026-11-30 07:08:40'),
(25, 'Finley', 'Mercado', '09280000005', 'finley.mercado@spist.edu.ph', '2026-11-30 07:08:40'),
(26, 'Parker', 'Salazar', '09280000006', 'parker.salazar@spist.edu.ph', '2026-11-30 07:08:40'),
(27, 'Emerson', 'Manalo', '09280000007', 'emerson.manalo@spist.edu.ph', '2026-11-30 07:08:40'),
(28, 'Harper', 'Dela Cruz', '09280000008', 'harper.delacruz@spist.edu.ph', '2026-11-30 07:08:40'),
(29, 'Rowan', 'Pascual', '09280000009', 'rowan.pascual@spist.edu.ph', '2026-11-30 07:08:40'),
(30, 'Blake', 'Soriano', '09280000011', 'blake.soriano@spist.edu.ph', '2026-11-30 07:08:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`accountID`);

--
-- Indexes for table `tblbookloans`
--
ALTER TABLE `tblbookloans`
  ADD PRIMARY KEY (`BorrowID`),
  ADD KEY `idx_tblBookLoans_AccessionNo` (`AccessionNo`),
  ADD KEY `idx_tblBookLoans_memberID` (`MembershipID`),
  ADD KEY `idx_tblBookLoans_Status_DueDate` (`Status`,`DueDate`),
  ADD KEY `MembershipID` (`MembershipID`) USING BTREE;

--
-- Indexes for table `tblbooks`
--
ALTER TABLE `tblbooks`
  ADD PRIMARY KEY (`AccessionNo`);

--
-- Indexes for table `tblborrowedlist`
--
ALTER TABLE `tblborrowedlist`
  ADD PRIMARY KEY (`BorrowID`);

--
-- Indexes for table `tblmembers`
--
ALTER TABLE `tblmembers`
  ADD PRIMARY KEY (`memberID`),
  ADD UNIQUE KEY `uq_tblMembers_AccountID` (`AccountID`),
  ADD UNIQUE KEY `uq_tblMembers_Email` (`Email`);

--
-- Indexes for table `tblreturnedlist`
--
ALTER TABLE `tblreturnedlist`
  ADD PRIMARY KEY (`ReturnID`);

--
-- Indexes for table `tblstaff`
--
ALTER TABLE `tblstaff`
  ADD PRIMARY KEY (`facultyID`),
  ADD UNIQUE KEY `uq_tblStaff_Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `accountID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tblbookloans`
--
ALTER TABLE `tblbookloans`
  MODIFY `BorrowID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblbooks`
--
ALTER TABLE `tblbooks`
  MODIFY `AccessionNo` int(7) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tblborrowedlist`
--
ALTER TABLE `tblborrowedlist`
  MODIFY `BorrowID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `tblmembers`
--
ALTER TABLE `tblmembers`
  MODIFY `memberID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `tblreturnedlist`
--
ALTER TABLE `tblreturnedlist`
  MODIFY `ReturnID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tblstaff`
--
ALTER TABLE `tblstaff`
  MODIFY `facultyID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
