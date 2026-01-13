-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2024 at 04:37 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ivote_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `student_number` varchar(50) NOT NULL,
  `yr_section` varchar(20) NOT NULL,
  `fatima_email` varchar(100) NOT NULL,
  `partylist` varchar(100) NOT NULL,
  `position` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `name`, `student_number`, `yr_section`, `fatima_email`, `partylist`, `position`) VALUES
(3, 'Sison, Dwight Ian T', '0345-3956-558', 'BSIT3Y1-2', 'dsison456ant@student.fatima.edu.ph', 'ANKER', 'President'),
(4, 'Santos, Maria  L', '0345-1234-001', 'BSIT3Y1-1', 'msantos001@student.fatima.edu.ph', 'TEAM UNITY', 'President'),
(5, 'Dela Cruz, Juan P', '0345-1234-002', 'BSIT3Y1-2', 'jdelacruz002@student.fatima.edu.ph', 'PROGRESS', 'Vice President'),
(6, 'Reyes, Anna G', '0345-1234-003', 'BSIT3Y1-3', 'areyes003@student.fatima.edu.ph', 'ANKER', 'Vice President'),
(7, 'Mendoza, Carlo B', '0345-1234-004', 'BSIT3Y2-1', 'cmendoza004@student.fatima.edu.ph', 'FUTURE', 'Secretary'),
(8, 'Garcia, Laura V', '0345-1234-005', 'BSIT3Y2-2', 'lgarcia005@student.fatima.edu.ph', 'TEAM UNITY', 'Secretary'),
(9, 'Ramos, Bryan J', '0345-1234-006', 'BSIT3Y2-3', 'bramos006@student.fatima.edu.ph', 'PROGRESS', 'Treasurer'),
(10, 'Aquino, Sofia E', '0345-1234-007', 'BSIT3Y3-1', 'saquino007@student.fatima.edu.ph', 'ANKER', 'Treasurer'),
(11, 'Cruz, Miguel D', '0345-1234-008', 'BSIT3Y3-2', 'mcruz008@student.fatima.edu.ph', 'FUTURE', 'Auditor'),
(12, 'Villanueva, Karen F', '0345-1234-009', 'BSIT3Y3-3', 'kvillanueva009@student.fatima.edu.ph', 'TEAM UNITY', 'Auditor'),
(13, 'Bautista, Leo N', '0345-1234-010', 'BSIT3Y4-1', 'lbautista010@student.fatima.edu.ph', 'PROGRESS', 'Public Relations Officer (PRO) - Internal'),
(14, 'Santos, Nicole M', '0345-1234-011', 'BSIT3Y4-2', 'nsantos011@student.fatima.edu.ph', 'ANKER', 'Public Relations Officer (PRO) - Internal'),
(15, 'Dela Rosa, Angelo H', '0345-1234-012', 'BSIT3Y4-3', 'adelarosa012@student.fatima.edu.ph', 'FUTURE', 'Public Relations Officer (PRO) - External'),
(16, 'Hernandez, Beatriz C', '0345-1234-013', 'BSIT3Y5-1', 'bhernandez013@student.fatima.edu.ph', 'TEAM UNITY', 'Public Relations Officer (PRO) - External');

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `status` enum('locked','unlocked') NOT NULL DEFAULT 'locked'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `status`) VALUES
(1, 'locked');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `student_number` varchar(50) NOT NULL,
  `yr_section` varchar(50) NOT NULL,
  `fatima_email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `student_number`, `yr_section`, `fatima_email`, `password`, `created_at`) VALUES
(5, '', '', '', 'admin', '$2y$10$oFezJUJEHrNVt01kVXaTkOqD51lwd21.EixIyMU.IR690dKFArQMy', '2024-12-15 15:29:56'),
(7, 'Alvarez, Timothy E', '0319-4164-668', 'BSIT3Y1-2', 'tealvarez4668ant@student.fatima.edu.ph', '$2y$10$ca96vvEF39GuOTh.oC32ae0B6KCBgpvtlPmx9GIa0D0awkbajbGaO', '2024-12-15 11:14:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `student_number` varchar(50) NOT NULL,
  `yr_section` varchar(50) NOT NULL,
  `fatima_email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `student_number`, `yr_section`, `fatima_email`, `password`, `created_at`) VALUES
(2, '', '', '', 'admin', '$2y$10$hFLSuFI0Sqht1y6eVW.5AOtw.G4q3VnTMHofJOUuJ6MPPa1a1asaG', '2024-12-03 06:17:29');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `position` varchar(255) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_number` (`student_number`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fatima_email` (`fatima_email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_number` (`student_number`),
  ADD UNIQUE KEY `fatima_email` (`fatima_email`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `candidate_id` (`candidate_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
