-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 10, 2026 at 12:50 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `final_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `core_lift`
--

CREATE TABLE `core_lift` (
  `user` varchar(50) NOT NULL,
  `weight` int(10) NOT NULL,
  `exercise_name` varchar(50) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `core_lift`
--

INSERT INTO `core_lift` (`user`, `weight`, `exercise_name`, `date`) VALUES
('user1', 0, 'plank', '2026-12-06'),
('user1', 30, 'weighted sit-ups', '2026-12-06'),
('user1', 50, 'cable crunches', '2026-12-06'),
('user2', 0, 'plank', '2026-12-06'),
('user1', 2, 'plank', '2026-12-08'),
('user1', 35, 'weighted sit-ups', '2026-12-08'),
('user1', 50, 'cable crunches', '2026-12-08'),
('user2', 25, 'plank', '2026-12-08'),
('user2', 50, 'plank', '2026-12-08'),
('user2', 30, 'plank', '2026-12-08'),
('user1', 23, 'crunches', '2026-12-09'),
('user1', 34, 'plank', '2026-12-09');

-- --------------------------------------------------------

--
-- Table structure for table `lower_lift`
--

CREATE TABLE `lower_lift` (
  `user` varchar(50) NOT NULL,
  `weight` int(10) NOT NULL,
  `exercise_name` varchar(50) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lower_lift`
--

INSERT INTO `lower_lift` (`user`, `weight`, `exercise_name`, `date`) VALUES
('user1', 405, 'leg press', '2026-12-06'),
('user1', 105, 'bulgarian split squats', '2026-12-06'),
('user1', 35, 'calf raises', '2026-12-06'),
('user1', 315, 'leg press', '2026-12-08'),
('user1', 65, 'calf raises', '2026-12-08'),
('user2', 335, 'leg press', '2026-12-08'),
('user2', 73, 'calf raises', '2026-12-08'),
('user1', 295, 'squats', '2026-12-09'),
('user1', 165, 'leg press', '2026-12-10');

-- --------------------------------------------------------

--
-- Table structure for table `upper_lift`
--

CREATE TABLE `upper_lift` (
  `user` varchar(50) NOT NULL,
  `weight` int(10) NOT NULL,
  `exercise_name` varchar(50) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `upper_lift`
--

INSERT INTO `upper_lift` (`user`, `weight`, `exercise_name`, `date`) VALUES
('user1', 15, 'dumbbell curls', '2026-12-06'),
('user1', 45, 'back extensions', '2026-12-06'),
('user1', 85, 'cable tricep pushdowns', '2026-12-06'),
('user1', 65, 'lat pulldown', '2026-12-06'),
('user1', 25, 'lat pulldown', '2026-12-08'),
('user1', 55, 'bicep curls', '2026-12-08'),
('user2', 50, 'lat pulldown', '2026-12-08'),
('user2', 45, 'bicep curls', '2026-12-08');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`username`, `password`) VALUES
('user1', '123'),
('user2', '456');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `core_lift`
--
ALTER TABLE `core_lift`
  ADD KEY `user` (`user`);

--
-- Indexes for table `lower_lift`
--
ALTER TABLE `lower_lift`
  ADD KEY `user` (`user`);

--
-- Indexes for table `upper_lift`
--
ALTER TABLE `upper_lift`
  ADD KEY `user` (`user`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`username`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `core_lift`
--
ALTER TABLE `core_lift`
  ADD CONSTRAINT `core_lift_ibfk_1` FOREIGN KEY (`user`) REFERENCES `users` (`username`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lower_lift`
--
ALTER TABLE `lower_lift`
  ADD CONSTRAINT `lower_lift_ibfk_1` FOREIGN KEY (`user`) REFERENCES `users` (`username`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `upper_lift`
--
ALTER TABLE `upper_lift`
  ADD CONSTRAINT `upper_lift_ibfk_1` FOREIGN KEY (`user`) REFERENCES `users` (`username`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
