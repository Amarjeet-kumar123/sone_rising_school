-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 06, 2025 at 09:51 PM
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
-- Database: `school_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `total_fee` decimal(10,2) NOT NULL,
  `due_amount` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fees`
--

INSERT INTO `fees` (`id`, `student_id`, `amount_paid`, `total_fee`, `due_amount`, `payment_date`) VALUES
(4, 7, 800.00, 1000.00, 200.00, '2025-10-06'),
(5, 7, 800.00, 1000.00, 200.00, '2025-10-06'),
(6, 7, 800.00, 1000.00, 200.00, '2025-10-06'),
(7, 8, 900.00, 1000.00, 100.00, '2025-10-06'),
(8, 8, 900.00, 1000.00, 100.00, '2025-10-06'),
(9, 8, 1100.00, 2000.00, 900.00, '2025-10-06');

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `title`, `description`, `date`) VALUES
(1, 'Holiday Notice', 'Tomarrow on valmiki jayanti the school will remain closed', '2025-10-06');

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `subject` varchar(50) DEFAULT NULL,
  `marks_obtained` int(11) DEFAULT NULL,
  `total_marks` int(11) DEFAULT NULL,
  `exam_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `student_id`, `subject`, `marks_obtained`, `total_marks`, `exam_date`) VALUES
(1, 7, 'Hindi', 90, 100, '2025-10-08'),
(2, 7, 'English', 70, 100, '2025-10-08'),
(3, 7, 'Math', 90, 100, '2025-10-08'),
(4, 7, 'Sanskrit', 90, 100, '2025-10-08'),
(5, 7, 'Computer', 80, 100, '2025-10-08'),
(6, 5, 'Hindi', 90, 100, '2025-10-09'),
(7, 5, 'English', 50, 100, '2025-10-09'),
(8, 5, 'Math', 90, 100, '2025-10-09'),
(9, 5, 'Computer', 90, 100, '2025-10-09'),
(10, 5, 'Sanskrit', 80, 100, '2025-10-09');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Teacher','Director','Fee Collector') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'Mr. Rajesh Kumar', 'rajesh@gmail.com', '<hashed_password>', 'Teacher'),
(2, 'Ms. Neha Sharma', 'neha@gmail.com', '<hashed_password>', 'Director'),
(3, 'Mr. Ravi Singh', 'ravi@gmail.com', '<hashed_password>', 'Fee Collector'),
(4, 'Principal', 'principal@gmail.com', '$2y$10$/OSf/QroEQSgJyOw.GYZBes.2o4CMlJ4mvBUcsnfCOSAfQJD/5hxy', 'Director');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `roll_no` varchar(20) NOT NULL,
  `dob` date DEFAULT NULL,
  `class` varchar(10) DEFAULT NULL,
  `section` varchar(10) DEFAULT NULL,
  `parent_name` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `admission_date` date DEFAULT NULL,
  `fee_paid` decimal(10,2) DEFAULT NULL,
  `fee_due` decimal(10,2) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `roll_no`, `dob`, `class`, `section`, `parent_name`, `phone`, `email`, `admission_date`, `fee_paid`, `fee_due`, `address`, `password`, `registration_date`, `status`) VALUES
(1, 'Aditya', '21', '2003-09-30', '1', 'A', 'b', '6202117093', '9262amarjeet@gmail.com', '2025-10-04', 500.00, 49500.00, 'Vill Patpura PO Nawadih Dist Rohtas', '', '2025-10-04 20:17:00', 'active'),
(2, 'Amarjeet kumar', '', '2025-10-06', '6', NULL, 'ac', '37823862', '9262amarjeet@gmail.com', '2025-10-04', 5000.00, 45000.00, 'Patpura,dehri\r\nPatpura,Dehri', '', '2025-10-04 20:17:00', 'active'),
(3, 'Amarjeet kumar', '', '2006-01-02', '10', NULL, 'ac', '6202117093', '9262amarjeet@gmail.com', '2025-10-04', 8000.00, 42000.00, 'Patpura,dehri\r\nPatpura,Dehri', '', '2025-10-04 20:17:00', 'active'),
(4, 'Amarjeet kumar', '', NULL, '5', NULL, 'ajay singh', '6202117093', '5798amarjeet@gmail.com', NULL, NULL, NULL, 'Patpura,dehri\r\nPatpura,Dehri', '$2y$10$oG82/D8XODGzgxcKiqpC7eP005Oq89ZLyQrs4mnDULvlEVOuRnfYO', '2025-10-04 20:21:16', 'active'),
(5, 'Amarjeet kumar', '', NULL, '8', NULL, 'abc', '6202117093', 'amar@gmail.com', NULL, NULL, NULL, 'Patpura,dehri\r\nPatpura,Dehri', '$2y$10$vAM2yhg.1fru2BrWJhrUSecDeMTAp0182tLkD4iZ6gRxq6Y3Jzypy', '2025-10-04 20:22:22', 'active'),
(7, 'Shivam kumar', '6', '2017-06-13', '1', 'A', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '2025-10-06 17:23:45', 'active'),
(8, 'Amarjeet kumar', '1', NULL, '3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '2025-10-06 17:39:33', 'active'),
(9, 'Ansh pratap', '2', '2004-06-12', '6', 'A', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '2025-10-06 18:53:34', 'active'),
(10, 'Aditya', '', NULL, '5', NULL, 'abcxyz', '6202117093', 'aditya@gmail.com', NULL, NULL, NULL, 'gajipur', '$2y$10$i/t9WqJIW15khcHBQjXGeuvDVfmBxz9Idduzuhx16gu0ZDKJuJ2m6', '2025-10-06 18:58:20', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `students_login`
--

CREATE TABLE `students_login` (
  `student_id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fees_ibfk_1` (`student_id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students_login`
--
ALTER TABLE `students_login`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `fees`
--
ALTER TABLE `fees`
  ADD CONSTRAINT `fees_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `results`
--
ALTER TABLE `results`
  ADD CONSTRAINT `results_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `students_login`
--
ALTER TABLE `students_login`
  ADD CONSTRAINT `students_login_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
