-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2025 at 01:44 AM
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
-- Database: `simbs`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` int(11) NOT NULL,
  `judul` varchar(50) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `tanggal_terbit` date NOT NULL,
  `penerbit` varchar(11) NOT NULL,
  `tanggal_input` date DEFAULT NULL,
  `id_kategori` int(11) NOT NULL,
  `harga` varchar(11) NOT NULL,
  `gambar` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `judul`, `penulis`, `tanggal_terbit`, `penerbit`, `tanggal_input`, `id_kategori`, `harga`, `gambar`) VALUES
(124537655, 'Laskar Pelangi', 'Andrea Hirata', '2025-11-28', '-', '2025-11-28', 1, '99000', '_.jpg'),
(124537656, 'Bumi Manusia', 'Pramudya', '2025-11-28', '-', '2025-11-28', 1, '90000', '_.jpeg'),
(124537657, 'Perahu Kertas', 'Dewi L', '2025-11-13', '-', '2025-11-28', 1, '75000', '_.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `tanggal_input` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `tanggal_input`) VALUES
(1, 'Fiksi', NULL),
(2, 'Non-Fiksi', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `email`, `password`) VALUES
(1, 'misar', 'misar@gmail.com', '$2y$10$J4sbPlPFf9OA8TuX2dEZoeTz0XKErx4rWqBHy.id81PsfV1LosQ8G'),
(2, 'aa', 'aaa@gmail.com', '$2y$10$Qc9QhrK6tTJBAZxT16Z8Y.4Puycsq2lNe8dP8GXrx3lPi4D3gayIC'),
(3, 'lala', 'lala@gmail.com', '$2y$10$RhoCFsWzDPGcD7bRxSQSOufKwiA0XcrusVRbdXf1woZxnn.VrPOgK'),
(4, 'lala', 'lala@gmail.com', '12345'),
(5, 'lala', 'lala@gmail.com', '12345'),
(6, 'putri', 'put@gmail.com', '$2y$10$vVhcD37q7kex3SAapHzQj.8ENHSkq0oD4yJIgOxxQcjbLKGy/LUrC'),
(7, 'putri', 'put@gmail.com', '$2y$10$vVhcD37q7kex3SAapHzQj.8ENHSkq0oD4yJIgOxxQcjbLKGy/LUrC'),
(8, 'putput', 'put@gmail.com', '$2y$10$ASU4s24zuU8lthkbetTadegYzurvZ6e4.23HpVQwnVTCQ498kIGtK'),
(9, 'putput', 'put@gmail.com', '$2y$10$ASU4s24zuU8lthkbetTadegYzurvZ6e4.23HpVQwnVTCQ498kIGtK'),
(10, 'misare', 'mi@gmail.com', '$2y$10$9N3xdH9GoWNh.L0fZ5e1jO/kyIF5oIfZPw1v72ZArDlcpLwgzaq42'),
(11, 'misare', 'mi@gmail.com', '$2y$10$9N3xdH9GoWNh.L0fZ5e1jO/kyIF5oIfZPw1v72ZArDlcpLwgzaq42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124537658;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
