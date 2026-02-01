-- phpMyAdmin SQL Dump
-- version 4.2.11
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Mar 07, 2018 at 05:18 PM
-- Server version: 5.6.21
-- PHP Version: 5.5.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `listrikfikri`
--

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE IF NOT EXISTS `pelanggan` (
  `idpelanggan` varchar(20) NOT NULL,
  `nometer` varchar(15) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `alamat` text,
  `telepon` varchar(15) DEFAULT NULL,
  `idtarif` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`idpelanggan`, `nometer`, `nama`, `alamat`, `telepon`, `idtarif`) VALUES
('01', '9012', 'reza oktavia', 'jalan', '089008900890', '1'),
('2', '231', 'rezat', 'lopisa', '09872319', 'R-5/500 VA');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE IF NOT EXISTS `pembayaran` (
  `idbayar` varchar(20) NOT NULL,
  `idpelanggan` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `tarif` int(11) NOT NULL,
  `bulan` varchar(15) NOT NULL,
  `tahun` int(4) NOT NULL,
  `jumlahmeter` int(11) NOT NULL,
  `jumlahbayar` int(11) NOT NULL,
  `biayaadmin` int(11) NOT NULL,
  `denda` int(11) NOT NULL,
  `totalbayar` int(11) NOT NULL,
  `bayar` int(11) NOT NULL,
  `kembalian` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`idbayar`, `idpelanggan`, `tanggal`, `tarif`, `bulan`, `tahun`, `jumlahmeter`, `jumlahbayar`, `biayaadmin`, `denda`, `totalbayar`, `bayar`, `kembalian`) VALUES
('06derW3eglgt', '2', '2018-03-24', 560, 'Februari', 2018, 900, 504000, 3000, 1500, 508500, 100000, -408500);

-- --------------------------------------------------------

--
-- Table structure for table `penggunaan`
--

CREATE TABLE IF NOT EXISTS `penggunaan` (
  `idpelanggan` varchar(20) NOT NULL,
  `bulan` varchar(15) NOT NULL,
  `tahun` int(4) NOT NULL,
  `meterawal` int(11) NOT NULL,
  `meterakhir` int(11) NOT NULL,
  `jumlahmeter` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `penggunaan`
--

INSERT INTO `penggunaan` (`idpelanggan`, `bulan`, `tahun`, `meterawal`, `meterakhir`, `jumlahmeter`) VALUES
('091', 'Februaru', 2018, 1000, 1500, 500),
('2', 'Februari', 2018, 900, 1000, -100);

-- --------------------------------------------------------

--
-- Table structure for table `tarif`
--

CREATE TABLE IF NOT EXISTS `tarif` (
  `idtarif` varchar(10) NOT NULL,
  `daya` int(5) NOT NULL,
  `tarif` int(11) NOT NULL,
  `status` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tarif`
--

INSERT INTO `tarif` (`idtarif`, `daya`, `tarif`, `status`) VALUES
('020', 590, 900, 'Subsidi'),
('1', 500, 4000, 'Subsidi'),
('R-5/500 VA', 500, 560, 'Subsidi');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
`idu` int(11) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `hak_akses` enum('admin','member','kasir') NOT NULL DEFAULT 'member'
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`idu`, `nama`, `username`, `password`, `hak_akses`) VALUES
(2, 'Admin', 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin'),
(3, 'kasir', 'kasir', 'c7911af3adbd12a035b289556d96470a', 'kasir');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
 ADD PRIMARY KEY (`idpelanggan`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
 ADD PRIMARY KEY (`idbayar`);

--
-- Indexes for table `tarif`
--
ALTER TABLE `tarif`
 ADD PRIMARY KEY (`idtarif`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
 ADD PRIMARY KEY (`idu`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
MODIFY `idu` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=4;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
