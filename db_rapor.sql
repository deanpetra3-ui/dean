-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 29, 2026 at 04:22 AM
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
-- Database: `dbrapor_dean`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi_dean`
--

CREATE TABLE `absensi_dean` (
  `id_absen_dean` int(10) NOT NULL,
  `sakit_dean` varchar(11) NOT NULL,
  `izin_dean` varchar(11) NOT NULL,
  `alfa_dean` varchar(11) NOT NULL,
  `nis_dean` int(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi_dean`
--

INSERT INTO `absensi_dean` (`id_absen_dean`, `sakit_dean`, `izin_dean`, `alfa_dean`, `nis_dean`) VALUES
(1, '1 Hari', '1 Hari', '1 Hari', 1),
(2, '2 Hari', '2 Hari', '2 Hari', 2),
(3, '3 Hari', '3 Hari', '3 Hari', 3),
(4, '0 Hari', '0 Hari', '0 Hari', 4);

-- --------------------------------------------------------

--
-- Table structure for table `guru_dean`
--

CREATE TABLE `guru_dean` (
  `id_guru_dean` int(10) NOT NULL,
  `nama_guru_dean` varchar(35) NOT NULL,
  `jeniskelamin_guru_dean` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guru_dean`
--

INSERT INTO `guru_dean` (`id_guru_dean`, `nama_guru_dean`, `jeniskelamin_guru_dean`) VALUES
(1, 'Dadang', 'laki-laki'),
(2, 'Dudung', 'perempuan'),
(3, 'Dedeng', 'laki-laki'),
(4, 'Dodong', 'perempuan');

-- --------------------------------------------------------

--
-- Table structure for table `kelas_dean`
--

CREATE TABLE `kelas_dean` (
  `id_kelas_dean` int(10) NOT NULL,
  `nama_kelas_dean` varchar(10) NOT NULL,
  `id_guru_dean` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelas_dean`
--

INSERT INTO `kelas_dean` (`id_kelas_dean`, `nama_kelas_dean`, `id_guru_dean`) VALUES
(1, 'E-01', 1),
(2, 'E-02', 3),
(3, 'E-03', 4),
(4, 'E-04', 2);

-- --------------------------------------------------------

--
-- Table structure for table `mapel_dean`
--

CREATE TABLE `mapel_dean` (
  `id_mapel_dean` int(10) NOT NULL,
  `nama_mapel_dean` varchar(25) NOT NULL,
  `kkm_dean` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mapel_dean`
--

INSERT INTO `mapel_dean` (`id_mapel_dean`, `nama_mapel_dean`, `kkm_dean`) VALUES
(1, 'bahasa china', 75),
(2, 'bahasa inggris', 75),
(3, 'bahasa jepang', 75),
(4, 'bahasa korea', 75);

-- --------------------------------------------------------

--
-- Table structure for table `nilai_dean`
--

CREATE TABLE `nilai_dean` (
  `id_nilai_dean` varchar(10) NOT NULL,
  `nis_dean` int(8) NOT NULL,
  `id_mapel_dean` int(10) NOT NULL,
  `nilai_tugas_dean` int(3) NOT NULL,
  `nilai_uts_dean` int(3) NOT NULL,
  `nilai_uas_dean` int(3) NOT NULL,
  `nilai_akhir_dean` int(3) NOT NULL,
  `deskripsi_dean` varchar(225) NOT NULL,
  `semester_dean` enum('ganjil','genap') NOT NULL,
  `tahun_ajaran_dean` enum('2024/2025','2025/2026','2026/2027') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nilai_dean`
--

INSERT INTO `nilai_dean` (`id_nilai_dean`, `nis_dean`, `id_mapel_dean`, `nilai_tugas_dean`, `nilai_uts_dean`, `nilai_uas_dean`, `nilai_akhir_dean`, `deskripsi_dean`, `semester_dean`, `tahun_ajaran_dean`) VALUES
('NL001', 1, 1, 90, 80, 78, 83, 'Baik', 'ganjil', '2024/2025'),
('NL002', 1, 2, 89, 79, 96, 88, 'Sangat Baik', 'ganjil', '2024/2025'),
('NL003', 1, 3, 88, 87, 89, 88, 'Sangat Baik', 'ganjil', '2024/2025'),
('NL004', 1, 4, 90, 94, 85, 90, 'Sangat Baik', 'ganjil', '2024/2025'),
('NL005', 2, 1, 87, 88, 68, 81, 'Baik', 'ganjil', '2024/2025'),
('NL006', 2, 2, 77, 68, 89, 78, 'Baik', 'ganjil', '2024/2025'),
('NL007', 2, 3, 88, 89, 87, 88, 'Sangat Baik', 'ganjil', '2024/2025'),
('NL008', 2, 4, 79, 79, 90, 83, 'Baik', 'ganjil', '2024/2025'),
('NL009', 3, 1, 88, 88, 88, 88, 'Sangat Baik', 'ganjil', '2024/2025'),
('NL010', 3, 2, 97, 94, 87, 93, 'Sangat Baik', 'ganjil', '2024/2025'),
('NL011', 3, 3, 77, 67, 78, 74, 'Buruk', 'ganjil', '2024/2025');

-- --------------------------------------------------------

--
-- Table structure for table `siswa_dean`
--

CREATE TABLE `siswa_dean` (
  `nis_dean` int(8) NOT NULL,
  `nama_dean` varchar(35) NOT NULL,
  `tempatlahir_dean` varchar(50) NOT NULL,
  `tanggallahir_dean` date NOT NULL,
  `alamat_dean` varchar(50) NOT NULL,
  `id_kelas_dean` int(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa_dean`
--

INSERT INTO `siswa_dean` (`nis_dean`, `nama_dean`, `tempatlahir_dean`, `tanggallahir_dean`, `alamat_dean`, `id_kelas_dean`) VALUES
(1, 'Fulan Satu', 'Mobil', '1980-03-10', 'Pakuhaji City', 1),
(2, 'Fulan Dua', 'wc', '1988-05-20', 'Jaksel', 2),
(3, 'Fulan Tiga', 'Kasur', '1933-01-14', 'Jakbar', 3),
(4, 'Persib', 'GBLA', '1933-01-01', 'Bandung', 4);

-- --------------------------------------------------------

--
-- Table structure for table `users_dean`
--

CREATE TABLE `users_dean` (
  `id_dean` int(10) NOT NULL,
  `username_dean` int(8) NOT NULL,
  `password_dean` varchar(8) NOT NULL,
  `role_dean` enum('admin','guru','walikelas') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_dean`
--

INSERT INTO `users_dean` (`id_dean`, `username_dean`, `password_dean`, `role_dean`) VALUES
(1, 10243280, '123', 'admin'),
(2, 10243281, '1234', 'guru'),
(3, 10243282, '12345', 'walikelas'),
(4, 10243283, '123456', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi_dean`
--
ALTER TABLE `absensi_dean`
  ADD PRIMARY KEY (`id_absen_dean`),
  ADD KEY `fk6` (`nis_dean`);

--
-- Indexes for table `guru_dean`
--
ALTER TABLE `guru_dean`
  ADD PRIMARY KEY (`id_guru_dean`);

--
-- Indexes for table `kelas_dean`
--
ALTER TABLE `kelas_dean`
  ADD PRIMARY KEY (`id_kelas_dean`),
  ADD KEY `fk4` (`id_guru_dean`);

--
-- Indexes for table `mapel_dean`
--
ALTER TABLE `mapel_dean`
  ADD PRIMARY KEY (`id_mapel_dean`);

--
-- Indexes for table `nilai_dean`
--
ALTER TABLE `nilai_dean`
  ADD PRIMARY KEY (`id_nilai_dean`),
  ADD KEY `fk2` (`nis_dean`),
  ADD KEY `fk3` (`id_mapel_dean`);

--
-- Indexes for table `siswa_dean`
--
ALTER TABLE `siswa_dean`
  ADD PRIMARY KEY (`nis_dean`),
  ADD KEY `fk1` (`id_kelas_dean`);

--
-- Indexes for table `users_dean`
--
ALTER TABLE `users_dean`
  ADD PRIMARY KEY (`id_dean`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi_dean`
--
ALTER TABLE `absensi_dean`
  MODIFY `id_absen_dean` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `guru_dean`
--
ALTER TABLE `guru_dean`
  MODIFY `id_guru_dean` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kelas_dean`
--
ALTER TABLE `kelas_dean`
  MODIFY `id_kelas_dean` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `mapel_dean`
--
ALTER TABLE `mapel_dean`
  MODIFY `id_mapel_dean` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `siswa_dean`
--
ALTER TABLE `siswa_dean`
  MODIFY `nis_dean` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users_dean`
--
ALTER TABLE `users_dean`
  MODIFY `id_dean` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi_dean`
--
ALTER TABLE `absensi_dean`
  ADD CONSTRAINT `fk6` FOREIGN KEY (`nis_dean`) REFERENCES `siswa_dean` (`nis_dean`);

--
-- Constraints for table `kelas_dean`
--
ALTER TABLE `kelas_dean`
  ADD CONSTRAINT `fk4` FOREIGN KEY (`id_guru_dean`) REFERENCES `guru_dean` (`id_guru_dean`);

--
-- Constraints for table `nilai_dean`
--
ALTER TABLE `nilai_dean`
  ADD CONSTRAINT `fk2` FOREIGN KEY (`nis_dean`) REFERENCES `siswa_dean` (`nis_dean`),
  ADD CONSTRAINT `fk3` FOREIGN KEY (`id_mapel_dean`) REFERENCES `mapel_dean` (`id_mapel_dean`);

--
-- Constraints for table `siswa_dean`
--
ALTER TABLE `siswa_dean`
  ADD CONSTRAINT `fk1` FOREIGN KEY (`id_kelas_dean`) REFERENCES `kelas_dean` (`id_kelas_dean`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
