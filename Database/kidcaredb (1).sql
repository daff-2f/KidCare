-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Des 2026 pada 16.56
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
-- Database: `kidcaredb`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `anak`
--

CREATE TABLE `anak` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jk` enum('L','P') NOT NULL,
  `tgl_lahir` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `anak`
--

INSERT INTO `anak` (`id`, `id_user`, `nama`, `jk`, `tgl_lahir`) VALUES
(1, 2, 'Aisyah Putri', 'P', '2025-02-10'),
(2, 2, 'Raka Pratama', 'L', '2022-06-15'),
(3, 3, 'Naufal Hakim', 'L', '2025-08-20'),
(4, 4, 'Abdul', 'L', '2026-02-09'),
(5, 4, 'Gunawan Putra', 'L', '2025-12-10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_skrining`
--

CREATE TABLE `hasil_skrining` (
  `id` int(11) NOT NULL,
  `id_pemeriksaan` int(11) NOT NULL,
  `usia_hari` int(11) NOT NULL,
  `usia_bulan` int(11) NOT NULL,
  `zscore_tbu` decimal(6,3) DEFAULT NULL,
  `zscore_bbu` decimal(6,3) DEFAULT NULL,
  `zscore_bbtb` decimal(6,3) DEFAULT NULL,
  `status_tbu` varchar(60) DEFAULT NULL,
  `status_bbu` varchar(60) DEFAULT NULL,
  `status_bbtb` varchar(60) DEFAULT NULL,
  `perlu_perhatian` tinyint(1) NOT NULL DEFAULT 0,
  `status_proses` enum('menunggu_standar','selesai','tidak_memenuhi_syarat') NOT NULL DEFAULT 'menunggu_standar',
  `catatan_skrining` varchar(500) DEFAULT NULL,
  `tanggal_skrining` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `hasil_skrining`
--

INSERT INTO `hasil_skrining` (`id`, `id_pemeriksaan`, `usia_hari`, `usia_bulan`, `zscore_tbu`, `zscore_bbu`, `zscore_bbtb`, `status_tbu`, `status_bbu`, `status_bbtb`, `perlu_perhatian`, `status_proses`, `catatan_skrining`, `tanggal_skrining`) VALUES
(1, 10, 309, 10, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'tidak_memenuhi_syarat', 'Usia di luar data demo (0-60 bulan) atau data pengukuran tidak valid.', '2026-12-15 22:40:42'),
(3, 11, 371, 12, -0.371, -0.750, 3.167, 'Normal', 'Berat badan normal', 'Obesitas', 1, 'selesai', NULL, '2026-12-16 23:35:21'),
(4, 1, 183, 6, 1.229, 0.833, 2.342, 'Normal', 'Berat badan normal', 'Gizi lebih', 1, 'selesai', NULL, '2026-12-17 09:16:23'),
(5, 2, 274, 9, 0.857, 0.583, 2.967, 'Normal', 'Berat badan normal', 'Gizi lebih', 1, 'selesai', NULL, '2026-12-17 09:16:23'),
(6, 3, 365, 12, 0.486, 0.083, 3.342, 'Normal', 'Berat badan normal', 'Obesitas', 1, 'selesai', NULL, '2026-12-17 09:16:23'),
(7, 4, 611, 20, -2.257, -2.000, 4.052, 'Pendek', 'Berat badan normal', 'Obesitas', 1, 'selesai', NULL, '2026-12-17 09:16:23'),
(8, 5, 1582, 51, -18.314, -14.042, 6.025, 'Sangat pendek', 'Berat badan sangat kurang', 'Obesitas', 1, 'selesai', NULL, '2026-12-17 09:16:23'),
(9, 6, 420, 13, -2.429, -1.542, 3.208, 'Pendek', 'Berat badan normal', 'Obesitas', 1, 'selesai', NULL, '2026-12-17 09:16:23'),
(10, 7, 476, 15, -0.629, 3.083, 7.948, 'Normal', 'Risiko berat badan lebih', 'Obesitas', 1, 'selesai', NULL, '2026-12-17 09:16:23'),
(11, 8, 303, 10, 3.943, 1.000, 3.198, 'Tinggi', 'Berat badan normal', 'Obesitas', 1, 'selesai', NULL, '2026-12-17 09:16:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `imunisasi`
--

CREATE TABLE `imunisasi` (
  `id` int(11) NOT NULL,
  `id_anak` int(11) NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `tanggal` date NOT NULL,
  `catatan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `imunisasi`
--

INSERT INTO `imunisasi` (`id`, `id_anak`, `jenis`, `tanggal`, `catatan`) VALUES
(1, 1, 'Hepatitis B', '2025-02-10', 'Saat lahir'),
(2, 1, 'BCG', '2025-03-10', NULL),
(3, 2, 'BCG', '2022-07-15', NULL),
(4, 4, 'Hepatitis B', '2026-12-09', 'hbhhbj'),
(5, 5, 'Hepatitis B', '2026-12-10', 'Jangan Lupa Hadir Tepat Waktu');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemeriksaan`
--

CREATE TABLE `pemeriksaan` (
  `id` int(11) NOT NULL,
  `id_anak` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `bb` decimal(5,2) DEFAULT NULL,
  `tb` decimal(5,1) DEFAULT NULL,
  `lk` decimal(4,1) DEFAULT NULL,
  `ukur` enum('berbaring','berdiri') DEFAULT NULL,
  `catatan` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pemeriksaan`
--

INSERT INTO `pemeriksaan` (`id`, `id_anak`, `tanggal`, `bb`, `tb`, `lk`, `ukur`, `catatan`) VALUES
(1, 1, '2025-08-12', 7.20, 66.0, 42.5, 'berbaring', 'Sehat, aktif'),
(2, 1, '2025-11-11', 8.40, 71.0, 44.0, 'berbaring', 'Mulai MPASI'),
(3, 1, '2026-02-10', 9.30, 76.0, 45.5, 'berbaring', NULL),
(4, 1, '2026-10-14', 10.80, 82.5, 47.0, 'berdiri', 'Nafsu makan baik'),
(5, 2, '2026-10-14', 14.50, 98.0, NULL, 'berdiri', NULL),
(6, 3, '2026-10-14', 8.60, 70.0, 43.0, 'berbaring', NULL),
(7, 3, '2026-12-09', 15.25, 80.0, 48.0, 'berdiri', 'Perbanyak Minum Susu'),
(8, 4, '2026-12-09', 10.00, 85.0, 49.5, 'berdiri', 'Good Job'),
(10, 4, '2026-12-15', 10.00, 35.0, 45.0, 'berbaring', 'Pengujian fitur skrining'),
(11, 5, '2026-12-16', 9.00, 75.0, NULL, 'berbaring', 'Testing Skrining');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(50) NOT NULL,
  `isipengumuman` varchar(255) NOT NULL,
  `waktu` datetime NOT NULL,
  `gambar` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `isipengumuman`, `waktu`, `gambar`) VALUES
(1, 'Jadwal Posyandu', 'Posyandu Melati buka tanggal 18 setiap bulan pukul 08.00. Jangan lupa membawa Buku KIA.', '2026-11-09 07:27:08', ''),
(2, 'Penimbangan Rutin', 'Penimbangan balita dilakukan setiap bulan. Mohon datang tepat waktu.', '2026-11-10 08:00:00', ''),
(3, 'Imunisasi Rutin', 'Jangan lupa datang ya bunda', '2026-12-09 23:37:24', ''),
(4, 'Imunisasi Jumat', 'Jangan Lupa Hadir Yaa Bundaa', '2026-12-10 21:42:12', '20261210214157_cb20b21c.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user` varchar(20) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `role` enum('bidan','ibu') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `user`, `pass`, `nama`, `role`) VALUES
(1, 'bidan1', '964122bc45a6b4835f1c4fdea644ffab', 'Bidan Putri', 'bidan'),
(2, 'ibu1', '3362c2c382d9dcf24468227c185b37ca', 'Siti Aminah', 'ibu'),
(3, 'ibu2', '3362c2c382d9dcf24468227c185b37ca', 'Rina Wulandari', 'ibu'),
(4, 'khmr', '4c35dbbdf69c64626672917b0df3190d', 'Khumaira', 'ibu');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `anak`
--
ALTER TABLE `anak`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `hasil_skrining`
--
ALTER TABLE `hasil_skrining`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_pemeriksaan` (`id_pemeriksaan`);

--
-- Indeks untuk tabel `imunisasi`
--
ALTER TABLE `imunisasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_anak` (`id_anak`);

--
-- Indeks untuk tabel `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_anak` (`id_anak`,`tanggal`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user` (`user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `anak`
--
ALTER TABLE `anak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `hasil_skrining`
--
ALTER TABLE `hasil_skrining`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `imunisasi`
--
ALTER TABLE `imunisasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `anak`
--
ALTER TABLE `anak`
  ADD CONSTRAINT `anak_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `hasil_skrining`
--
ALTER TABLE `hasil_skrining`
  ADD CONSTRAINT `fk_hasil_skrining_pemeriksaan` FOREIGN KEY (`id_pemeriksaan`) REFERENCES `pemeriksaan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `imunisasi`
--
ALTER TABLE `imunisasi`
  ADD CONSTRAINT `imunisasi_ibfk_1` FOREIGN KEY (`id_anak`) REFERENCES `anak` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  ADD CONSTRAINT `pemeriksaan_ibfk_1` FOREIGN KEY (`id_anak`) REFERENCES `anak` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
