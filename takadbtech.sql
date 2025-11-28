-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Sep 2024 pada 19.26
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `takadbtech`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `alt_text` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `rating` decimal(2,1) NOT NULL,
  `type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `title`, `description`, `price`, `image_url`, `rating`, `type`) VALUES
(21, 'SCRIPT WEBSITE TOPUP GAME - V1', 'Dibuat dengan HTML, CSS, JS. Dan masih bersifat manual.\r\nKlik gambar untuk lihat keterangan lainnya', 100000.00, 'uploads/v1.png', 3.5, 'v1'),
(22, 'SCRIPT WEBSITE TOPUP GAME - V2', 'Dibuat dengan HTML, CSS, JS. Dan masih bersifat manual. Klik gambar untuk lihat keterangan lainnya', 150000.00, 'uploads/v2.png', 4.5, 'v2'),
(23, 'SCRIPT WEBSITE TOPUP GAME - V3', 'Dibuat dengan HTML, CSS, JS. Dan masih bersifat manual. Klik gambar untuk lihat keterangan lainnya', 199000.00, 'uploads/v3.png', 4.0, 'v3');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `verification_code` varchar(255) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `whatsapp` varchar(15) NOT NULL,
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_token_expiry` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `role` varchar(50) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `verification_code`, `is_verified`, `whatsapp`, `reset_token`, `reset_token_expiry`, `created_at`, `updated_at`, `role`) VALUES
(8, 'Murahsenyum', 'murahsenyum@gmail.com', '202cb962ac59075b964b07152d234b70', NULL, 0, '', NULL, NULL, '2024-08-27 17:32:28', '2024-08-27 17:32:28', 'user'),
(126, 'pan', 'ddoscomunityserbia@gmail.com', '$2y$10$wbbzuzso7zQh8FAmku7wnO/kzBhs.lNohNok/e.MsMkXFtujW6bve', NULL, 1, '6289654791642', '4ef7f6b09a0879b592662ff3f0b40ebe53f449788212e8b14e6f429025a2f1deea8e22e6e4a166fefaa663f8c9c7aff97926', '2024-08-29 01:36:32', '2024-08-27 17:32:28', '2024-09-01 14:59:26', 'developer'),
(127, 'takaaaaaa', 'skyzoml66@gmail.com', '$2y$10$iGJuT62cq6C.TgNiIsvGruUwamTH4QBAYPMsuLTFjvZfXtf27b1p6', 'edf00920ebb452023c70a1f9554b886a', 0, '6222222222', NULL, NULL, '2024-08-28 17:35:25', '2024-08-28 17:35:25', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
