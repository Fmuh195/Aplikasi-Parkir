-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 09, 2025 at 01:41 PM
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
-- Database: `parkir`
--

-- --------------------------------------------------------

--
-- Table structure for table `kendaraan`
--

CREATE TABLE `kendaraan` (
  `kendaraan_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nopol` varchar(9) NOT NULL,
  `tipe_kendaraan` varchar(20) NOT NULL,
  `merek` varchar(35) NOT NULL,
  `model` varchar(35) NOT NULL,
  `warna` varchar(35) NOT NULL,
  `kontak` varchar(13) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kendaraan`
--

INSERT INTO `kendaraan` (`kendaraan_id`, `user_id`, `nopol`, `tipe_kendaraan`, `merek`, `model`, `warna`, `kontak`) VALUES
(1, 2, 'DD1919AH', 'Motor', 'Yamaha', 'Brio', 'Merah', '089214145656'),
(2, 5, 'DD1567XAU', 'Motor', 'honda', 'CBR250', 'merah', '08215567780'),
(3, 7, 'dd2456xao', 'Mobil', 'honda', 'CIVIC TYPE-R', 'Putih', '081657665312'),
(4, 8, '212', 'Motor', 'inova', 'taik', 'mera', '09391148392'),
(5, 10, '112233', 'Motor', 'MioM3', 'Motor', 'Hitam', '087814660438'),
(6, 13, 'DD12345B', 'Motor', 'MioM3', 'Motor', 'Hitam', '087814660438'),
(7, 14, 'DD12388B', 'Mobil', 'Pajro', 'Motor', 'Hitam', '0854355662342');

-- --------------------------------------------------------

--
-- Table structure for table `parkir`
--

CREATE TABLE `parkir` (
  `id_parkir` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `kendaraan_id` int(11) NOT NULL,
  `nopol` varchar(9) NOT NULL,
  `mulai_parkir` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `parkir`
--

INSERT INTO `parkir` (`id_parkir`, `user_id`, `kendaraan_id`, `nopol`, `mulai_parkir`) VALUES
(10, 2, 1, 'DD1919AH', '2024-11-07 06:09:00'),
(11, 5, 2, 'DD1567XAU', '2024-11-07 06:16:37'),
(12, 1, 0, '', '2024-11-20 01:25:49'),
(13, 7, 3, 'dd2456xao', '2024-11-28 06:24:29'),
(14, 8, 4, '212', '2025-03-13 07:28:36'),
(15, 13, 6, 'DD12345B', '2025-04-09 11:03:19');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$I41rQIY/EVG/esiSte6FfeRFusqEdA1KwMAeQybWhy0n/cGqw6ueq', 'admin'),
(2, 'rafli', '$2y$10$V9Z3biny2ztpgPvwnAxa/.966maFNoRdfK4fBJCovHqRRMVRmp9nu', 'user'),
(5, 'tes', '$2y$10$8/nI5jbeja64JDMjV2YVYOP2hU8.ChPRniojuO6R3HynuE/YWZGda', 'user'),
(6, 'dd', '$2y$10$gcfHzCjrmsonpBhDALKRTOzBkdGyBoXFD.oAYKSRjeufOjppdtqdW', 'user'),
(7, 'tes2', '$2y$10$kItsbD5AW/m2RUsp7gkRv.2AsTC.YZbp9gnbFzZkh09sjAPhfC1H6', 'user'),
(8, 'fauzil', '$2y$10$WFwvcTpnRPZrlRaD47awlOrQFAx614aeMsq0qqiEu55pEiXG8dE8e', 'user'),
(9, 'admin1', '$2y$10$xZ4w7/w80ZlI6BCMPnMUNOj9cLkqCxbP7GOOaH2zS9VMIR.XWxwmy', 'admin'),
(10, 'fauzil1', '$2y$10$XRWtB/2v2Ik0xuAk2PFPGum1GyYDSQCqD02eV6QbUuFiaNHxKug3K', 'user'),
(13, 'emir', '$2y$10$syPad6jbuwUT1eHipygnt.T.TtFTi9t6ZBXHzbdak58WLSo.QAzf6', 'user'),
(14, 'irfan01', '$2y$10$XdMTE2SpRPRDpavtJBoGWunIBGsrx9kIobODTIxWPPyDtqoxudJkm', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`kendaraan_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `parkir`
--
ALTER TABLE `parkir`
  ADD PRIMARY KEY (`id_parkir`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `kendaraan_id` (`kendaraan_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kendaraan`
--
ALTER TABLE `kendaraan`
  MODIFY `kendaraan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `parkir`
--
ALTER TABLE `parkir`
  MODIFY `id_parkir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD CONSTRAINT `fk_kendaraan_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`);

--
-- Constraints for table `parkir`
--
ALTER TABLE `parkir`
  ADD CONSTRAINT `fk_parkir_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
