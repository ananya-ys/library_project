-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 20, 2025 at 06:58 AM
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
  `title` varchar(255) NOT NULL,
  `author` varchar(150) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `available` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_id`, `title`, `author`, `category`, `available`) VALUES
(1, 'Introduction to Algorithms', 'Cormen', 'CS', 1),
(2, 'Clean Code', 'Robert C. Martin', 'CS', 1),
(3, 'Database System Concepts', 'Silberschatz', 'DBMS', 0),
(4, 'Operating System Concepts', 'Silberschatz', 'OS', 1);

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `fee_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` varchar(20) DEFAULT 'Unpaid',
  `due_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fees`
--

INSERT INTO `fees` (`fee_id`, `student_id`, `amount`, `status`, `due_date`) VALUES
(2, 7, 55.00, 'Paid', '2025-11-14'),
(3, 8, 154.00, 'Paid', '2025-11-30'),
(4, 12, 500.00, 'Unpaid', '2025-11-28');

-- --------------------------------------------------------

--
-- Table structure for table `issue_requests`
--

CREATE TABLE `issue_requests` (
  `request_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `request_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `issue_requests`
--

INSERT INTO `issue_requests` (`request_id`, `student_id`, `book_id`, `status`, `request_time`) VALUES
(20, 11, 2, 'Pending', '2025-11-20 04:25:58'),
(21, 12, 1, 'Pending', '2025-11-20 05:30:28');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `name`, `password`) VALUES
(1, 'Demo Student', '$2y$10$BidR9hzb2.eoWPQukpZEcut1FpZYpSSaqbac9/SvqrfhxB4nidcei'),
(2, 'Demo Student', '$2y$10$SQfFCccVhNHkl32Icn0ujOWH62yrl8jRC232d2FEhQwZkc6u1Z02K'),
(7, 'ananya', '$2y$10$ptvuNkHOZEZsqRSf3xsBcOKA55H7N.N6uQ9pgoGF4zB8CQ5GhJbXy'),
(8, 'preetha', '$2y$10$VI84g3kzIwt3gvGnSN8D6eZv80AVIwYAGd0VmFG9B.d/SEffeZ.Pa'),
(10, 'rosh', '$2y$10$jxtixwaTC0moej9iQmbAmeD59A6.eceAYoXbL/LHBdNvbLZrD6bBm'),
(11, 'harini', '$2y$10$3JmtAGAqW7725MwRqCMkIOShDLif3yDjq2LZvvtQnvuaBrHKIf93i'),
(12, 'deepthi mam', '$2y$10$Uqz3t.VwBRXnwSZs.tZXBuLSDsyBPcwiMCcHcxSRkmq0ZyypPyoza');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`fee_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `issue_requests`
--
ALTER TABLE `issue_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `fee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `issue_requests`
--
ALTER TABLE `issue_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `fees`
--
ALTER TABLE `fees`
  ADD CONSTRAINT `fees_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `issue_requests`
--
ALTER TABLE `issue_requests`
  ADD CONSTRAINT `issue_requests_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `issue_requests_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
