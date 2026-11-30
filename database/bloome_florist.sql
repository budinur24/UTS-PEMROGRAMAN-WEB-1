-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 29 Nov 2026 pada 17.53
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bloome_florist`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `description`, `price`, `stock`, `image`, `created_at`) VALUES
(1, 'Rose Bouquet', 'Rose', 'Buket bunga mawar merah yang elegan untuk orang tersayang.', 150000.00, 15, 'https://images.unsplash.com/photo-1494972308805-463bc619d34e?w=600', '2026-11-29 15:57:23'),
(2, 'Sunflower Bouquet', 'Sunflower', 'Buket bunga matahari yang ceria dan penuh energi positif.', 125000.00, 12, 'https://images.unsplash.com/photo-1597848212624-e6c3c7b4e0c7?w=600', '2026-11-29 15:57:23'),
(3, 'Lily Arrangement', 'Lily', 'Rangkaian bunga lily yang anggun dan menawan.', 200000.00, 10, 'https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=600', '2026-11-29 15:57:23'),
(4, 'Baby Breath Bouquet', 'Baby Breath', 'Buket baby breath dengan tampilan minimalis dan romantis.', 100000.00, 20, 'https://images.unsplash.com/photo-1525310072745-f49212b5ac6d?w=600', '2026-11-29 15:57:23'),
(5, 'Tulip Bouquet', 'Tulip', 'Buket tulip dengan perpaduan warna yang cantik.', 250000.00, 8, 'https://images.unsplash.com/photo-1520763185298-1b434c919102?w=600', '2026-11-29 15:57:23'),
(6, 'Mixed Flower Bouquet', 'Mixed Flowers', 'Kombinasi berbagai bunga segar untuk momen spesial.', 175000.00, 14, 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=600', '2026-11-29 15:57:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Budi Nur Bhakti', 'budi@gmail.com', '$2y$10$/CbSWV05kNzOMsiUpMB65u8WgPNf3kMQfOis/TwX7uE60/LP7.x4O', '2026-11-29 16:15:51');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
