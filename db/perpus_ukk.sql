-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 12, 2026 at 11:39 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpus_ukk`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `tanggal_daftar` date DEFAULT curdate(),
  `jenis_kelamin` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id`, `user_id`, `nama`, `alamat`, `no_hp`, `tanggal_daftar`, `jenis_kelamin`) VALUES
(2, 1, 'Siswa 1', 'Alamat bebas', '08123', NULL, NULL),
(3, NULL, 'dfasfs', 'asfasaad', 'asfa', NULL, NULL),
(4, NULL, 'dfds', 'afa', 'ewgwrg', NULL, NULL),
(5, NULL, 'sadsvf', 'adsvfd', 'sdafsv', NULL, NULL),
(6, NULL, 'aca', 'manakedah', '098765456789', NULL, NULL),
(7, NULL, 'asep', 'fsddsv', 'sfwe', '2026-04-10', NULL),
(8, NULL, 'asfdgsdhgf', 'wert', '2345', '2026-04-11', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` int(11) NOT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `tahun` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Tersedia',
  `kategori` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `judul`, `penulis`, `penerbit`, `tahun`, `stok`, `deskripsi`, `cover`, `status`, `kategori`) VALUES
(3, 'Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia', 2009, 5, NULL, NULL, 'Tersedia', NULL),
(5, 'asdasf', 'asfasasfa', 'safas', 1221, 18, NULL, NULL, 'Tersedia', NULL),
(6, '3r4t5y6retu', 'siapa ke', 'dsfgd', 12345, 1234567, NULL, NULL, 'Tersedia', NULL),
(7, 'aot', 'ekor4t5hfv', 'sfs', 234, 234, NULL, 'default.png', 'Tersedia', NULL),
(9, 'sdfg', 'sdfg', 'erthy', 1234, 2345, NULL, 'default.png', 'Tersedia', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `anggota_id` int(11) DEFAULT NULL,
  `buku_id` int(11) DEFAULT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `tanggal_jatuh_tempo` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `denda` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `anggota_id`, `buku_id`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `status`, `tanggal_kembali`, `denda`) VALUES
(1, 2, 1, '2026-04-09', NULL, 'kembali', NULL, 0),
(2, 2, 1, '2026-04-09', NULL, 'kembali', NULL, 0),
(3, 2, 1, '2026-04-09', NULL, 'dipinjam', NULL, 0),
(4, 2, 2, '2026-04-09', NULL, 'kembali', NULL, 0),
(5, 2, 3, '2026-04-09', NULL, 'dikembalikan', '2026-04-10', 0),
(6, 2, 3, '2026-04-09', NULL, 'dikembalikan', '2026-04-10', 0),
(7, 2, 1, '2026-04-09', NULL, 'dipinjam', NULL, 0),
(8, 2, 6, '2026-04-10', NULL, 'dikembalikan', '2026-04-10', 0),
(9, 2, 3, '2026-04-10', NULL, 'dikembalikan', '2026-04-10', 0),
(10, 2, 3, '2026-04-10', '2026-04-17', 'dikembalikan', '2026-04-11', 0);

-- --------------------------------------------------------

--
-- Table structure for table `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id` int(11) NOT NULL,
  `peminjaman_id` int(11) DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `denda` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengembalian`
--

INSERT INTO `pengembalian` (`id`, `peminjaman_id`, `tanggal_kembali`, `denda`) VALUES
(1, 1, '2026-04-09', 0),
(2, 2, '2026-04-09', 0),
(3, 4, '2026-04-09', 0),
(4, 4, '2026-04-09', 0);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `role` enum('admin','siswa') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `username`, `password`, `role`) VALUES
(1, 'Siswa 1', 'siswa', '123', 'siswa'),
(2, 'Admin', 'admin', '123', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengembalian`
--
ALTER TABLE `pengembalian`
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
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
