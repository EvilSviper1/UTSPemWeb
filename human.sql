-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 28, 2026 at 08:48 AM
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
-- Database: `person_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `human`
--

CREATE TABLE `human` (
  `nim` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` varchar(300) NOT NULL,
  `URL_foto` varchar(2048) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `human`
--

INSERT INTO `human` (`nim`, `nama`, `deskripsi`, `URL_foto`) VALUES
('240104010001', 'Muhammad Rafel Abdullah Djafar', 'Project Collaborator UTS Pemmorgraman Web Lanjut', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUxHlU2R4eVlZgXYhzpKLtAjcB3bu891EVhHhUL9ehEOQ6SQ3xNs5H0Q-8&s=10'),
('240104010010', 'Daniel Albert', 'Menjadi Project Master Di UTS Pemmorgraman Web Lanjut', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQAnutc2rk3MGrU28qumAi-hY5063ntbVy9AqfStV9ddNJjGBVMfqwJQDk&s=10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `human`
--
ALTER TABLE `human`
  ADD PRIMARY KEY (`nim`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
