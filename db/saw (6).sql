-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Apr 2025 pada 11.37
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
-- Database: `saw`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan`
--

CREATE TABLE `laporan` (
  `id_report` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `total_nilai` decimal(10,6) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `laporan`
--

INSERT INTO `laporan` (`id_report`, `nama`, `total_nilai`, `created_at`) VALUES
(210, 'Kopi Kina', 1.000000, '2025-04-07 16:36:45'),
(211, 'Tuah Doa', 0.700000, '2025-04-07 16:36:45'),
(212, 'eachother', 0.900000, '2025-04-07 16:36:45'),
(213, 'Hati Kecil', 0.633333, '2025-04-07 16:36:45'),
(214, 'kallos', 0.800000, '2025-04-07 16:36:45'),
(215, 'Kozi Coffee', 0.700000, '2025-04-07 16:36:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `saw_alternatives`
--

CREATE TABLE `saw_alternatives` (
  `id_alternative` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `saw_alternatives`
--

INSERT INTO `saw_alternatives` (`id_alternative`, `name`) VALUES
(34, 'Kopi Kina'),
(35, 'Tuah Doa'),
(36, 'eachother'),
(37, 'Hati Kecil'),
(38, 'kallos'),
(39, 'Kozi Coffee');

-- --------------------------------------------------------

--
-- Struktur dari tabel `saw_criterias`
--

CREATE TABLE `saw_criterias` (
  `id_criteria` tinyint(3) UNSIGNED NOT NULL,
  `criteria` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `weight` float NOT NULL,
  `attribute` set('benefit','cost') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `saw_criterias`
--

INSERT INTO `saw_criterias` (`id_criteria`, `criteria`, `description`, `weight`, `attribute`) VALUES
(5, 'Harga', 'Harga  260-300 kurang baik 220-250 baik 190-210 sangat baik', 0.4, 'cost'),
(6, 'kualitas', 'grade c/3 kurang baik grade b/2 baik grade a/1 sangat baik', 0.3, 'benefit'),
(7, 'Waktu Pengiriman', 'Waktu pengiriman 4-5 hari kurang baik 2-3 hari baik 1 hari/hari H sangat baik', 0.2, 'cost'),
(8, 'konsistensi pasokan', 'konsistensi pasokan Kurang Baik  Pasokan sering terlambat lebih dari 3 kali dalam sebulan.s Volume pasokan sering kurang dari permintaan.   Baik  Pasokan terlambat maksimal 1-2 kali dalam sebulan. Volume pasokan cukup konsisten sesuai permintaan.   Sangat Baik  Pasokan selalu tepat waktu tanpa keterlambatan. Volume pasokan selalu sesuai atau lebih dari permintaan.', 0.1, 'benefit');

-- --------------------------------------------------------

--
-- Struktur dari tabel `saw_evaluations`
--

CREATE TABLE `saw_evaluations` (
  `id_alternative` smallint(5) UNSIGNED NOT NULL,
  `id_criteria` tinyint(3) UNSIGNED NOT NULL,
  `value` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `saw_evaluations`
--

INSERT INTO `saw_evaluations` (`id_alternative`, `id_criteria`, `value`) VALUES
(34, 5, 1),
(34, 6, 3),
(34, 7, 1),
(34, 8, 3),
(35, 5, 2),
(35, 6, 3),
(35, 7, 2),
(35, 8, 3),
(36, 5, 1),
(36, 6, 3),
(36, 7, 2),
(36, 8, 3),
(37, 5, 3),
(37, 6, 3),
(37, 7, 2),
(37, 8, 3),
(38, 5, 2),
(38, 6, 3),
(38, 7, 1),
(38, 8, 3),
(39, 5, 2),
(39, 6, 3),
(39, 7, 2),
(39, 8, 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `saw_results`
--

CREATE TABLE `saw_results` (
  `id_result` int(11) NOT NULL,
  `id_alternative` int(10) UNSIGNED DEFAULT NULL,
  `total_score` decimal(10,6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `saw_results`
--

INSERT INTO `saw_results` (`id_result`, `id_alternative`, `total_score`) VALUES
(214, 34, 1.000000),
(215, 35, 0.700000),
(216, 36, 0.900000),
(217, 37, 0.633333),
(218, 38, 0.800000),
(219, 39, 0.700000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `saw_users`
--

CREATE TABLE `saw_users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(150) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `saw_users`
--

INSERT INTO `saw_users` (`id_user`, `username`, `password`, `role`) VALUES
(12, 'admin', '$2y$10$K1QnPGOMUNXsX6js16jldOnmCzT2zkwzuMWtPrz6BLp4S6o0CFMji', 'admin'),
(13, 'user', '$2y$10$gHiT0RKAka3jKZ.UBeVFi.0k9DKNskIwxQ9wW9binVw2xgLZGuMGq', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id_report`);

--
-- Indeks untuk tabel `saw_alternatives`
--
ALTER TABLE `saw_alternatives`
  ADD PRIMARY KEY (`id_alternative`);

--
-- Indeks untuk tabel `saw_criterias`
--
ALTER TABLE `saw_criterias`
  ADD PRIMARY KEY (`id_criteria`);

--
-- Indeks untuk tabel `saw_evaluations`
--
ALTER TABLE `saw_evaluations`
  ADD PRIMARY KEY (`id_alternative`,`id_criteria`);

--
-- Indeks untuk tabel `saw_results`
--
ALTER TABLE `saw_results`
  ADD PRIMARY KEY (`id_result`),
  ADD KEY `saw_results_ibfk_1` (`id_alternative`);

--
-- Indeks untuk tabel `saw_users`
--
ALTER TABLE `saw_users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id_report` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=216;

--
-- AUTO_INCREMENT untuk tabel `saw_alternatives`
--
ALTER TABLE `saw_alternatives`
  MODIFY `id_alternative` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `saw_criterias`
--
ALTER TABLE `saw_criterias`
  MODIFY `id_criteria` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `saw_results`
--
ALTER TABLE `saw_results`
  MODIFY `id_result` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=220;

--
-- AUTO_INCREMENT untuk tabel `saw_users`
--
ALTER TABLE `saw_users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `saw_results`
--
ALTER TABLE `saw_results`
  ADD CONSTRAINT `saw_results_ibfk_1` FOREIGN KEY (`id_alternative`) REFERENCES `saw_alternatives` (`id_alternative`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
