-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 28, 2026 at 05:35 AM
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
-- Database: `db_turetcoffe`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_detail_pesanan`
--

CREATE TABLE `tb_detail_pesanan` (
  `id_detail` int(11) NOT NULL,
  `id_pesanan` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_detail_pesanan`
--

INSERT INTO `tb_detail_pesanan` (`id_detail`, `id_pesanan`, `id_produk`, `jumlah`, `harga_satuan`, `subtotal`) VALUES
(12, 14, 8, 1, 250000, 250000),
(13, 15, 8, 1, 250000, 250000),
(14, 16, 9, 1, 300000, 300000),
(15, 17, 9, 1, 300000, 300000),
(16, 18, 8, 1, 250000, 250000),
(17, 19, 8, 1, 250000, 250000),
(18, 20, 9, 1, 300000, 300000),
(20, 22, 9, 1, 300000, 300000),
(21, 23, 5, 1, 15000, 15000),
(23, 25, 8, 1, 250000, 250000),
(24, 26, 9, 5, 3000000, 15000000);

-- --------------------------------------------------------

--
-- Table structure for table `tb_kategori`
--

CREATE TABLE `tb_kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_kategori`
--

INSERT INTO `tb_kategori` (`id_kategori`, `nama_kategori`, `deskripsi`, `created_at`) VALUES
(1, 'Biji Kopi', 'Biji kopi pilihan dari berbagai daerah', '2026-06-21 11:11:27'),
(2, 'Bubuk Kopi', 'Kopi bubuk siap seduh', '2026-06-21 11:11:27'),
(3, 'Minuman Kopi', 'Minuman kopi siap saji', '2026-06-21 11:11:27'),
(4, 'Aksesoris', 'Perlengkapan dan aksesoris kopi', '2026-06-21 11:11:27'),
(5, 'marimas', 'minuman es cekek', '2026-06-28 03:03:17'),
(6, 'nutrisari', 'minuman instan', '2026-06-28 03:21:21');

-- --------------------------------------------------------

--
-- Table structure for table `tb_pesanan`
--

CREATE TABLE `tb_pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `tanggal_pesanan` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_harga` int(11) NOT NULL,
  `status` enum('pending','proses','selesai','batal') DEFAULT 'pending',
  `alamat_pengiriman` text DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT 'cash',
  `catatan` text DEFAULT NULL,
  `status_progres` enum('dibuat','diproses','selesai','diterima') DEFAULT 'dibuat'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_pesanan`
--

INSERT INTO `tb_pesanan` (`id_pesanan`, `id_user`, `tanggal_pesanan`, `total_harga`, `status`, `alamat_pengiriman`, `metode_pembayaran`, `catatan`, `status_progres`) VALUES
(14, NULL, '2026-06-25 12:06:08', 250000, 'selesai', 'asss', 'bank_transfer', '', 'diterima'),
(15, NULL, '2026-06-25 12:07:22', 250000, 'selesai', 'dddd', 'cash', '', 'diterima'),
(16, 2, '2026-06-27 06:11:31', 300000, 'selesai', 'dddd', 'bank_transfer', '', 'selesai'),
(17, 2, '2026-06-27 06:35:15', 300000, 'selesai', 'hahha', 'qris', '', 'dibuat'),
(18, 1, '2026-06-27 14:32:14', 250000, 'proses', 'ddddd', 'qris', 'ddd', 'diproses'),
(19, 1, '2026-06-27 14:33:58', 250000, 'pending', 'ddd', 'bank_transfer', NULL, 'dibuat'),
(20, 1, '2026-06-27 14:36:20', 300000, 'pending', 'gg', 'cash', NULL, 'dibuat'),
(22, 1, '2026-06-27 14:47:06', 300000, 'selesai', 'aaa', 'cash', NULL, 'diterima'),
(23, 2, '2026-06-27 14:51:12', 15000, 'batal', 'kkkkkkkkkk', 'qris', '', 'dibuat'),
(25, 1, '2026-06-28 03:10:41', 250000, 'pending', 'hahah', 'cash', 'aaaa', 'dibuat'),
(26, 1, '2026-06-28 03:11:03', 15000000, 'pending', 'hahahha', 'qris', NULL, 'dibuat');

-- --------------------------------------------------------

--
-- Table structure for table `tb_produk`
--

CREATE TABLE `tb_produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_aksesoris` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_produk`
--

INSERT INTO `tb_produk` (`id_produk`, `nama_produk`, `id_kategori`, `harga`, `stok`, `deskripsi`, `gambar`, `created_at`, `is_aksesoris`) VALUES
(1, 'Biji Kopi Arabica Gayo', 1, 85000, 50, 'Biji kopi arabica premium dari Gayo, Aceh dengan cita rasa khas', 'Biji Kopi Arabica Gayo.jpg', '2026-06-21 11:11:27', 0),
(2, 'Biji Kopi Robusta Lampung', 1, 65000, 40, 'Biji kopi robusta pilihan dari Lampung dengan kadar kafein tinggi', 'Biji Kopi Robusta Lampung.jpg', '2026-06-21 11:11:27', 0),
(3, 'Kopi Bubuk Toraja', 2, 95000, 30, 'Kopi bubuk fine grind dari Toraja, aroma khas dan rasa kompleks', 'Kopi Bubuk Toraja.jpg', '2026-06-21 11:11:27', 0),
(4, 'Kopi Bubuk Kintamani', 2, 75000, 35, 'Kopi bubuk dari Bali dengan rasa buah dan floral', 'Kopi Bubuk Kintamani.jpg', '2026-06-21 11:11:27', 0),
(5, 'Cappuccino Instant', 3, 15000, 99, 'Minuman cappuccino instan siap saji', 'Cappuccino Instant.jpg', '2026-06-21 11:11:27', 0),
(6, 'Espresso Shot', 3, 18000, 80, 'Espresso murni siap saji', 'Espresso Shot.jpg', '2026-06-21 11:11:27', 0),
(7, 'Coffee Grinder Manual', 4, 350000, 15, 'Penggiling kopi manual dengan pengaturan kasar halus', 'Coffee Grinder Manual.jpeg', '2026-06-21 11:11:27', 1),
(8, 'French Press Coffee kkkk', 6, 2147483647, 1788, 'minumah ahli', 'produk_1782616935.jpg', '2026-06-21 11:11:27', 0),
(9, 'Cold Brew Coffee Maker', 4, 3000000, 94, 'Alat pembuat cold brew modern', 'produk_1782615843.jpg', '2026-06-21 11:11:27', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tb_produk_varian`
--

CREATE TABLE `tb_produk_varian` (
  `id_varian` int(11) NOT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `varian_berat` varchar(50) NOT NULL,
  `harga_tambahan` int(11) DEFAULT 0,
  `stok` int(11) DEFAULT 0,
  `tipe_kopi` varchar(20) DEFAULT NULL,
  `level_gula` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_produk_varian`
--

INSERT INTO `tb_produk_varian` (`id_varian`, `id_produk`, `varian_berat`, `harga_tambahan`, `stok`, `tipe_kopi`, `level_gula`) VALUES
(1, 1, '150g', 0, 20, NULL, NULL),
(2, 1, '250g', 15000, 15, NULL, NULL),
(3, 1, '500g', 35000, 10, NULL, NULL),
(4, 2, '150g', 0, 25, NULL, NULL),
(5, 2, '250g', 12000, 18, NULL, NULL),
(6, 2, '500g', 30000, 12, NULL, NULL),
(7, 3, '150g', 0, 15, NULL, NULL),
(8, 3, '250g', 18000, 10, NULL, NULL),
(9, 3, '500g', 40000, 8, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id` int(10) NOT NULL,
  `username` varchar(200) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT '',
  `bio` text DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `email` varchar(100) DEFAULT '',
  `tema` varchar(10) DEFAULT 'light',
  `password` varchar(200) NOT NULL,
  `level` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id`, `username`, `nama_lengkap`, `bio`, `alamat`, `email`, `tema`, `password`, `level`) VALUES
(1, 'pelanggan@pelanggan.com', '', NULL, NULL, '', 'light', '7f78f06d2d1262a0a222ca9834b15d9d', 2),
(2, 'admin@admin.com', 'babaag', 'ajjaj', 'dddkkd', '', 'light', '21232f297a57a5a743894a0e4a801fc3', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_detail_pesanan`
--
ALTER TABLE `tb_detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `tb_kategori`
--
ALTER TABLE `tb_kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `tb_pesanan`
--
ALTER TABLE `tb_pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `tb_produk`
--
ALTER TABLE `tb_produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `tb_produk_varian`
--
ALTER TABLE `tb_produk_varian`
  ADD PRIMARY KEY (`id_varian`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_detail_pesanan`
--
ALTER TABLE `tb_detail_pesanan`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tb_kategori`
--
ALTER TABLE `tb_kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_pesanan`
--
ALTER TABLE `tb_pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `tb_produk`
--
ALTER TABLE `tb_produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tb_produk_varian`
--
ALTER TABLE `tb_produk_varian`
  MODIFY `id_varian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_detail_pesanan`
--
ALTER TABLE `tb_detail_pesanan`
  ADD CONSTRAINT `tb_detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `tb_pesanan` (`id_pesanan`) ON DELETE CASCADE,
  ADD CONSTRAINT `tb_detail_pesanan_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `tb_produk` (`id_produk`) ON DELETE CASCADE;

--
-- Constraints for table `tb_pesanan`
--
ALTER TABLE `tb_pesanan`
  ADD CONSTRAINT `tb_pesanan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tb_produk`
--
ALTER TABLE `tb_produk`
  ADD CONSTRAINT `tb_produk_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `tb_kategori` (`id_kategori`) ON DELETE SET NULL;

--
-- Constraints for table `tb_produk_varian`
--
ALTER TABLE `tb_produk_varian`
  ADD CONSTRAINT `tb_produk_varian_ibfk_1` FOREIGN KEY (`id_produk`) REFERENCES `tb_produk` (`id_produk`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
