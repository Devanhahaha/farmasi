-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Des 2026 pada 18.26
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sik`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `antrian_farmasi_panggil`
--

CREATE TABLE `antrian_farmasi_panggil` (
  `id` int(11) NOT NULL,
  `no_resep` varchar(30) NOT NULL,
  `no_rawat` varchar(20) NOT NULL,
  `nama_pasien` varchar(100) NOT NULL,
  `jenis` enum('NONRACIKAN','RACIKAN') NOT NULL DEFAULT 'NONRACIKAN',
  `loket` varchar(30) NOT NULL DEFAULT 'Loket Farmasi 1',
  `status_panggil` enum('MENUNGGU','DIPANGGIL','SIAP','SELESAI') NOT NULL DEFAULT 'MENUNGGU',
  `panggil_ke` int(11) NOT NULL DEFAULT 0,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `antrian_farmasi_panggil`
--

INSERT INTO `antrian_farmasi_panggil` (`id`, `no_resep`, `no_rawat`, `nama_pasien`, `jenis`, `loket`, `status_panggil`, `panggil_ke`, `updated_at`) VALUES
(1, 'null', 'null', 'null', 'NONRACIKAN', 'Loket Farmasi 1', 'DIPANGGIL', 1, '2026-12-22 00:41:19'),
(2, '202612170005', '2026/12/17/000001', 'WINDIARTO', 'NONRACIKAN', 'Loket Farmasi 1', 'DIPANGGIL', 4, '2026-12-22 17:50:04'),
(3, '202612170003', '2026/12/17/000002', 'MHAMMAD SUBHAN MUSLIH', 'NONRACIKAN', 'Loket Farmasi 2', 'DIPANGGIL', 2, '2026-12-22 00:55:31'),
(4, '202612170001', '2026/12/17/000001', 'WINDIARTO', 'RACIKAN', 'Loket Farmasi 1', 'DIPANGGIL', 7, '2026-12-22 17:49:21'),
(12, '202612170006', '2026/12/17/000002', 'MHAMMAD SUBHAN MUSLIH', 'RACIKAN', 'Loket Farmasi 1', 'DIPANGGIL', 1, '2026-12-22 01:30:35'),
(14, '202604070001', '2026/04/07/000001', 'PARAMITA RAMADANI', 'NONRACIKAN', 'Loket Farmasi 1', 'DIPANGGIL', 2, '2026-12-22 02:00:22'),
(18, '202611190001', '2026/11/19/000002', 'WINDIARTO', 'NONRACIKAN', 'Loket Farmasi 1', 'DIPANGGIL', 2, '2026-12-22 17:53:29');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `antrian_farmasi_panggil`
--
ALTER TABLE `antrian_farmasi_panggil`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_resep_jenis` (`no_resep`,`jenis`),
  ADD KEY `idx_updated` (`updated_at`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `antrian_farmasi_panggil`
--
ALTER TABLE `antrian_farmasi_panggil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
