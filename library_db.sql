-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 08, 2026 at 11:48 AM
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
-- Database: `library_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `book_id` int(11) NOT NULL,
  `serial_no` varchar(20) NOT NULL,
  `book_name` varchar(100) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `edition` varchar(20) DEFAULT NULL,
  `isbn` varchar(20) NOT NULL,
  `status` enum('available','borrowed','dropped') DEFAULT 'available',
  `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `removed_at` timestamp NULL DEFAULT NULL,
  `dropped_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_id`, `serial_no`, `book_name`, `author`, `edition`, `isbn`, `status`, `added_at`, `removed_at`, `dropped_date`) VALUES
(6, 'C++-2022-0001', 'c++', 'Robert', '2022', '1566411443', 'dropped', '2026-03-01 17:22:22', NULL, NULL),
(7, 'C++-2022-0002', 'c++', 'Robert', '2022', '5620949669', 'dropped', '2026-03-01 17:22:22', NULL, NULL),
(8, 'C++-2022-0003', 'c++', 'Robert', '2022', '5930267888', 'available', '2026-03-01 17:22:22', NULL, NULL),
(9, 'C++-2022-0004', 'c++', 'Robert', '2022', '2323250117', 'available', '2026-03-01 17:22:22', NULL, NULL),
(10, 'C++-2022-0005', 'c++', 'Robert', '2022', '7287317884', 'available', '2026-03-01 17:22:22', NULL, NULL),
(11, 'C++-2022-0006', 'c++', 'Robert', '2022', '1694164776', 'available', '2026-03-01 17:22:22', NULL, NULL),
(12, 'C++-2022-0007', 'c++', 'Robert', '2022', '4158808377', 'available', '2026-03-01 17:22:22', NULL, NULL),
(13, 'C++-2022-0008', 'c++', 'Robert', '2022', '2999442910', 'dropped', '2026-03-01 17:22:22', NULL, NULL),
(14, 'C++-2022-0009', 'c++', 'Robert', '2022', '4717624603', 'dropped', '2026-03-01 17:22:22', NULL, '2026-03-08'),
(16, 'C++-2022-0011', 'c++', 'Robert', '2022', '3277949705', 'dropped', '2026-03-01 17:22:22', NULL, '2026-03-05'),
(18, 'C++-2022-0013', 'c++', 'Robert', '2022', '1966816078', 'available', '2026-03-01 17:22:22', NULL, NULL),
(19, 'C++-2022-0014', 'js', 'Robert', '2022', '8134906591', 'available', '2026-03-01 17:22:22', NULL, NULL),
(20, 'C++-2022-0015', 'c++', 'Robert', '2022', '2415762268', 'available', '2026-03-01 17:22:22', NULL, NULL),
(21, 'LIFE-2025-0001', 'life', 'siva', '2025', '7616603570', 'available', '2026-03-03 07:15:03', NULL, NULL),
(22, 'LIFE-2025-0002', 'life', 'siva', '2025', '3089144470', 'available', '2026-03-03 07:15:03', NULL, NULL),
(23, 'ETHI-2024-0001', 'ethics', 'fffdsv', '2024', '4969178620', 'available', '2026-03-05 15:54:07', NULL, NULL),
(24, 'ETHI-2024-0002', 'ethics', 'fffdsv', '2024', '4521945247', 'available', '2026-03-05 15:54:07', NULL, NULL),
(25, 'ETHI-2024-0003', 'ethics', 'fffdsv', '2024', '5145547245', 'available', '2026-03-05 15:54:07', NULL, NULL),
(26, 'ETHI-2024-0004', 'ethics', 'fffdsv', '2024', '5466880060', 'available', '2026-03-05 15:54:07', NULL, NULL),
(27, 'FULL-2026-0001', 'full stack', 'fromorwfr', '2026', '8143425054', 'available', '2026-03-08 09:59:57', NULL, NULL),
(28, 'FULL-2026-0002', 'full stack', 'fromorwfr', '2026', '3596928313', 'available', '2026-03-08 09:59:57', NULL, NULL),
(29, 'FULL-2026-0003', 'full stack', 'fromorwfr', '2026', '4868833114', 'available', '2026-03-08 09:59:57', NULL, NULL),
(30, 'FULL-2026-0004', 'full stack', 'fromorwfr', '2026', '3396066207', 'available', '2026-03-08 09:59:57', NULL, NULL),
(31, 'FULL-2026-0005', 'full stack', 'fromorwfr', '2026', '7011339321', 'available', '2026-03-08 09:59:57', NULL, NULL),
(32, 'FULL-2026-0006', 'full stack', 'fromorwfr', '2026', '4412782386', 'available', '2026-03-08 09:59:57', NULL, NULL),
(33, 'FULL-2026-0007', 'full stack', 'fromorwfr', '2026', '4274203602', 'available', '2026-03-08 09:59:57', NULL, NULL),
(34, 'FULL-2026-0008', 'full stack', 'fromorwfr', '2026', '1408660131', 'available', '2026-03-08 09:59:57', NULL, NULL),
(35, 'FULL-2026-0009', 'full stack', 'fromorwfr', '2026', '2283910013', 'available', '2026-03-08 09:59:57', NULL, NULL),
(36, 'FULL-2026-0010', 'full stack', 'fromorwfr', '2026', '4631280572', 'available', '2026-03-08 09:59:57', NULL, NULL),
(37, 'FULL-2026-0011', 'full stack', 'fromorwfr', '2026', '3176503550', 'available', '2026-03-08 09:59:57', NULL, NULL),
(38, 'FULL-2026-0012', 'full stack', 'fromorwfr', '2026', '5657183659', 'available', '2026-03-08 09:59:57', NULL, NULL),
(39, 'FULL-2026-0013', 'full stack', 'fromorwfr', '2026', '4650632310', 'available', '2026-03-08 09:59:57', NULL, NULL),
(40, 'FULL-2026-0014', 'full stack', 'fromorwfr', '2026', '4337475265', 'available', '2026-03-08 09:59:57', NULL, NULL),
(41, 'FULL-2026-0015', 'full stack', 'fromorwfr', '2026', '9514099905', 'available', '2026-03-08 09:59:57', NULL, NULL),
(42, 'FULL-2026-0016', 'full stack', 'fromorwfr', '2026', '7311680586', 'available', '2026-03-08 09:59:57', NULL, NULL),
(43, 'FULL-2026-0017', 'full stack', 'fromorwfr', '2026', '8865239731', 'available', '2026-03-08 09:59:57', NULL, NULL),
(44, 'FULL-2026-0018', 'full stack', 'fromorwfr', '2026', '6632958423', 'available', '2026-03-08 09:59:57', NULL, NULL),
(45, 'FULL-2026-0019', 'full stack', 'fromorwfr', '2026', '7240968410', 'available', '2026-03-08 09:59:57', NULL, NULL),
(46, 'FULL-2026-0020', 'full stack', 'fromorwfr', '2026', '9975488136', 'available', '2026-03-08 09:59:57', NULL, NULL),
(47, 'FULL-2026-0021', 'full stack', 'fromorwfr', '2026', '3432129691', 'available', '2026-03-08 09:59:57', NULL, NULL),
(48, 'FULL-2026-0022', 'full stack', 'fromorwfr', '2026', '8032199188', 'available', '2026-03-08 09:59:57', NULL, NULL),
(49, 'FULL-2026-0023', 'full stack', 'fromorwfr', '2026', '2357223201', 'available', '2026-03-08 09:59:57', NULL, NULL),
(50, 'FULL-2026-0024', 'full stack', 'fromorwfr', '2026', '2673624005', 'available', '2026-03-08 09:59:57', NULL, NULL),
(51, 'FULL-2026-0025', 'full stack', 'fromorwfr', '2026', '1998755160', 'available', '2026-03-08 09:59:57', NULL, NULL),
(52, 'FULL-2026-0026', 'full stack', 'fromorwfr', '2026', '2345033761', 'available', '2026-03-08 09:59:57', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `borrow`
--

CREATE TABLE `borrow` (
  `borrow_id` int(11) NOT NULL,
  `person_name` varchar(100) DEFAULT NULL,
  `student_id` varchar(20) DEFAULT NULL,
  `contact` varchar(10) DEFAULT NULL,
  `isbn` varchar(20) NOT NULL,
  `book_name` varchar(100) DEFAULT NULL,
  `borrow_date` date NOT NULL DEFAULT curdate(),
  `due_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `returned` tinyint(4) DEFAULT 0,
  `fine` int(11) DEFAULT 0,
  `fine_paid` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrow`
--

INSERT INTO `borrow` (`borrow_id`, `person_name`, `student_id`, `contact`, `isbn`, `book_name`, `borrow_date`, `due_date`, `return_date`, `returned`, `fine`, `fine_paid`) VALUES
(3, 'Rohini priya', '136', '9785745985', '3224883374', 'c++', '2026-03-02', '2026-03-03', '2026-03-02', 1, 0, 0),
(4, 'princy', '127', '6767878478', '1694164776', 'c++', '2026-03-02', '2026-03-01', '2026-03-02', 1, 0, 1),
(5, 'rohini ', '136', '45656', '1566411443', 'c++', '2026-03-02', '2026-03-03', '2026-03-02', 1, 0, 0),
(6, 'sana', '308', '4545656544', '1966816078', 'c++', '2026-03-02', '2026-03-03', '2026-03-05', 1, 0, 1),
(7, 'xyz', '343', '546567676', '7892390588', 'c++', '2026-03-03', '2026-03-03', '2026-03-05', 1, 0, 1),
(8, 'roni', '136', '9785745985', '7616603570', 'life', '2026-03-03', '2026-03-04', '2026-03-05', 1, 0, 1),
(9, 'neoigjerkjgneklf', '4543', '4545656768', '7287317884', 'c++', '2026-03-05', '2026-03-06', '2026-03-08', 1, 0, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`),
  ADD UNIQUE KEY `serial_no` (`serial_no`),
  ADD UNIQUE KEY `serial_no_2` (`serial_no`),
  ADD UNIQUE KEY `isbn` (`isbn`),
  ADD UNIQUE KEY `isbn_2` (`isbn`);

--
-- Indexes for table `borrow`
--
ALTER TABLE `borrow`
  ADD PRIMARY KEY (`borrow_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `borrow`
--
ALTER TABLE `borrow`
  MODIFY `borrow_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
