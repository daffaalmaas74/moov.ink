-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Sep 10, 2025 at 09:09 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `administrasi`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'daffa321', 'remotAC1234'),
(2, 'daffaalmaas', '$2y$10$ussKuGDzLQGrhmGQpEBFRubPvanIgT0boFmIYUzYpjuv.0ItRe4.6'),
(3, 'dddd', '$2y$10$RLkJGJjLIDUUF/oAFKsOo.dvMk2uIZV3y23suZrBFOuaB4VCirWdq'),
(4, 'nisnis312_', '$2y$10$ePVO0aNIgMyo4Z0bUreMCOy0L0H5/qHqMOlU2AKR1Ph/m97kBIYPi');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(250) NOT NULL,
  `file_gambar` varchar(255) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `nama_karya` varchar(255) DEFAULT NULL,
  `domisili` varchar(100) DEFAULT NULL,
  `tahun_pembuatan` int(4) DEFAULT NULL,
  `ukuran_gambar` varchar(50) DEFAULT NULL,
  `telepon` varchar(15) DEFAULT NULL,
  `approve` tinyint(1) DEFAULT 0,
  `pass` tinyint(1) NOT NULL DEFAULT 0,
  `instagram_profile` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `username`, `password`, `file_gambar`, `description`, `email`, `nama_karya`, `domisili`, `tahun_pembuatan`, `ukuran_gambar`, `telepon`, `approve`, `pass`, `instagram_profile`) VALUES
(24, 'daffa almaas syakbana', 'daffaalmaas12345', '$2y$10$niNA2TuRJMJC9VcZXyGHpu8G5rSlsivRffaP6EnoTDYNgQAyXQGte', 'uploads/Hairunnisa_Ailita_Zahra-Lucy_In_The_Sky_With_Diamond.jpg', 'monkey trying to think about future', 'daffaalmaas74@gmail.com', 'smart thinking', 'jakarta', 2016, '40x70', '081234567891', 1, 0, '@daffa'),
(37, 'hairunnisa', 'nisnis312_', '$2y$10$Zu.8wea0otWjS8XI7bf46euwpqddhZqoCsOsCxase1F9i1mtwTXqy', 'uploads/whispers.jpg', 'xxxxxx', 'Hairunnisa@gmail.com', 'Whisper Of Citrus', 'jakarta ', 2025, '30x30cm', '081234567891', 1, 1, '@nisa'),
(47, 'andi', 'andi123', '$2y$10$FEOzi7FOmnJiliRhmxlaseWpMxkhzIjq/XQ0c8c3W/4coL9bsbIzu', 'uploads/whispers.jpg', 'xxxxxxxx', 'andi@gmail.com', 'Whisper Of Citrus', '', 2021, '30x30cm', '081122334455', 0, 0, '@andi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
