-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2025 at 07:56 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `user_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `join_date` date NOT NULL,
  `email` varchar(100) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `join_date`, `email`, `photo`, `password`, `created_at`) VALUES
(1, 'Anupam Pal', '0000-00-00', 'anupampal@gmail.com', '', '$2y$10$BCzg28joBlKm3tUO2ADJNeSZ.sVhX2pguxVGxX9sX562RhXqFfxgu', '2025-08-07 08:13:24'),
(2, 'Akash Pal', '0000-00-00', 'pala68771@gmail.com', '', '$2y$10$zUSANhX2sVYOkkccGEEoA.x0qbGmPUHaKLOxYH.yP56ZV5dnfwDtm', '2025-08-07 09:50:15'),
(3, 'Akash Pal', '0000-00-00', 'pala6877@gmail.com', '', '$2y$10$9oBodqvhQ6px/rqm3smX7.9VoamlhW/oiSmmHtqsz0JTNLGZm2RSy', '2025-08-07 14:21:19'),
(4, 'Anupam Pal', '0000-00-00', 'pala687@gmail.com', '', '$2y$10$rg3ykr9ErpF0pZ/M1G95T.8jm1MX9pCH33EHyObPXHuqCuvOVXcIm', '2025-08-07 17:40:58'),
(5, 'hello', '0000-00-00', 'pal@gmail.com', '', '$2y$10$x7FSsry7er5YgaeHsHOs..Qkkf.er7tldlK1gJuzItDgyVaoAduci', '2025-08-07 17:49:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
