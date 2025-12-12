-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2025 at 05:40 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.0.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sovereign`
--

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas_master`
--

CREATE TABLE `fasilitas_master` (
  `id` int(11) NOT NULL,
  `nama_fasilitas` varchar(100) NOT NULL COMMENT 'AC, GPS, Bluetooth, Leather Seat, dll',
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fasilitas_master`
--

INSERT INTO `fasilitas_master` (`id`, `nama_fasilitas`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'AC', 'Air Conditioner berfungsi dengan baik', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(2, 'GPS Navigation', 'Sistem navigasi terintegrasi', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(3, 'Bluetooth Audio', 'Koneksi audio wireless', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(4, 'Leather Seat', 'Jok kulit premium', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(5, 'Sunroof', 'Atap kaca panoramic', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(6, 'Parking Sensor', 'Sensor parkir depan dan belakang', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(7, 'Reversing Camera', 'Kamera mundur', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(8, 'USB Charger', 'Port charging USB di setiap baris kursi', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(9, 'WiFi Hotspot', 'Koneksi internet dalam mobil', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(10, 'Child Safety Seat', 'Kursi keselamatan anak', '2025-12-11 15:19:08', '2025-12-11 15:19:08');

-- --------------------------------------------------------

--
-- Table structure for table `karyawan`
--

CREATE TABLE `karyawan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'Password hashed dengan PHP password_hash()',
  `role` enum('admin','supir','pegawai') NOT NULL,
  `pengalaman_tahun` int(11) DEFAULT 0 COMMENT 'Khusus untuk supir, dalam tahun',
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `karyawan`
--

INSERT INTO `karyawan` (`id`, `nama`, `username`, `password`, `role`, `pengalaman_tahun`, `foto`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Admin Utama', 'admin', '$2y$10$YSfK/QQY6lS.IVPliItuZ./aFC697e7EjBSbOiXfrsuR55JPMMJDS', 'admin', 0, NULL, 'active', '2025-12-11 15:19:08', '2025-12-11 15:39:10'),
(2, 'Haikal Ahmad', 'joko.supir', '$2y$10$NGPsJsdZEN6MrPG./TiKxe7v9H4medF9N1b43zCVkpCOygQOT3GYe', 'supir', 50, NULL, 'active', '2025-12-11 15:19:08', '2025-12-11 16:03:50'),
(3, 'Rina Supir', 'rina.supir', '$2y$10$example_hashed_password_supir2', 'supir', 5, NULL, 'active', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(4, 'Ahmad Pegawai', 'ahmad.pegawai', '$2y$10$example_hashed_password_pegawai', 'pegawai', 0, NULL, 'active', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(5, 'Sinta Supir', 'sinta.supir', '$2y$10$example_hashed_password_supir3', 'supir', 10, NULL, 'active', '2025-12-11 15:19:08', '2025-12-11 15:19:08');

-- --------------------------------------------------------

--
-- Table structure for table `mobil`
--

CREATE TABLE `mobil` (
  `id` int(11) NOT NULL,
  `brand` varchar(50) NOT NULL COMMENT 'Toyota, Mazda, BMW, dll',
  `nama_mobil` varchar(100) NOT NULL COMMENT 'Avanza, Mazda 6, dll',
  `tahun` year(4) NOT NULL,
  `warna` varchar(50) DEFAULT NULL,
  `plat_nomor` varchar(20) NOT NULL,
  `harga_per_hari` decimal(12,2) NOT NULL COMMENT 'Harga sewa per 24 jam',
  `kapasitas_penumpang` int(11) NOT NULL,
  `transmisi` enum('Manual','Automatic') NOT NULL,
  `jenis_bahan_bakar` varchar(50) DEFAULT NULL COMMENT 'Petrol, Diesel, Electric, Hybrid',
  `status` enum('tersedia','disewa','maintenance','deleted') DEFAULT 'tersedia',
  `foto` varchar(255) NOT NULL COMMENT 'Path ke file foto mobil',
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mobil`
--

INSERT INTO `mobil` (`id`, `brand`, `nama_mobil`, `tahun`, `warna`, `plat_nomor`, `harga_per_hari`, `kapasitas_penumpang`, `transmisi`, `jenis_bahan_bakar`, `status`, `foto`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Toyota', 'Avanza', 2022, 'Hitam', 'B1234XYZ', '350000.00', 7, 'Automatic', 'Petrol', 'tersedia', 'avanza.jpg', 'Mobil keluarga nyaman dengan kapasitas 7 penumpang', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(3, 'Mitsubishi', 'Xpander', 2023, 'Putih', 'B9012DEF', '450000.00', 7, 'Automatic', 'Petrol', 'disewa', 'xpander.jpg', 'MPV modern dengan fitur lengkap', '2025-12-11 15:19:08', '2025-12-11 16:08:35'),
(4, 'Mazda', 'Mazda 6', 2023, 'Merah', 'B3456GHI', '5700000.00', 5, 'Automatic', 'Petrol', 'maintenance', 'mazda-6.png', 'Sedan premium dengan kenyamanan tinggi dan performa halus', '2025-12-11 15:19:08', '2025-12-11 16:08:04'),
(5, 'Toyota', 'Alphard', 2022, 'Hitam', 'B7890JKL', '6000000.00', 7, 'Automatic', 'Hybrid', 'tersedia', 'alphard1.png', 'Luxury MPV untuk executives', '2025-12-11 15:19:08', '2025-12-11 16:34:25'),
(7, 'Mercedes', 'S-Class', 2023, 'Hitam', 'B2222PQR', '9500000.00', 5, 'Automatic', 'Petrol', 'deleted', 'mercedes.jpg', 'Luxury sedan dengan fitur premium', '2025-12-11 15:19:08', '2025-12-11 16:15:22'),
(9, 'Handmade', 'Dokar andong', 2025, 'hitam legam', 'AB5235XY', '200000.00', 4, 'Automatic', 'Petrol', 'deleted', 'mobil_1765468226.png', 'ramah lingkungan menyesuaikan pedalaman kendari', '2025-12-11 15:50:26', '2025-12-11 16:15:14');

-- --------------------------------------------------------

--
-- Table structure for table `mobil_fasilitas`
--

CREATE TABLE `mobil_fasilitas` (
  `id` int(11) NOT NULL,
  `mobil_id` int(11) NOT NULL,
  `fasilitas_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mobil_fasilitas`
--

INSERT INTO `mobil_fasilitas` (`id`, `mobil_id`, `fasilitas_id`) VALUES
(64, 3, 1),
(66, 3, 2),
(65, 3, 3),
(67, 3, 6),
(68, 3, 7),
(69, 3, 8),
(56, 4, 1),
(58, 4, 2),
(57, 4, 3),
(59, 4, 4),
(62, 4, 5),
(60, 4, 6),
(61, 4, 7),
(63, 4, 8),
(9, 5, 1),
(10, 5, 2),
(11, 5, 3),
(12, 5, 4),
(13, 5, 5),
(14, 5, 6),
(15, 5, 7),
(16, 5, 8),
(17, 5, 9),
(52, 9, 1),
(53, 9, 2),
(55, 9, 5),
(54, 9, 7);

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `mobil_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `supir_id` int(11) DEFAULT NULL,
  `tanggal_ambil_aktual` datetime DEFAULT NULL COMMENT 'Waktu actual pickup',
  `tanggal_kembali_aktual` datetime DEFAULT NULL COMMENT 'Waktu actual return',
  `kondisi_saat_ambil` text DEFAULT NULL COMMENT 'Dokumentasi kondisi mobil saat diambil',
  `kondisi_saat_kembali` text DEFAULT NULL COMMENT 'Dokumentasi kondisi mobil saat dikembalikan',
  `km_awal` int(11) DEFAULT NULL COMMENT 'Odometer saat diambil',
  `km_akhir` int(11) DEFAULT NULL COMMENT 'Odometer saat dikembalikan',
  `denda` decimal(12,2) DEFAULT 0.00 COMMENT 'Denda keterlambatan atau kerusakan',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `pesanan_id`, `mobil_id`, `user_id`, `supir_id`, `tanggal_ambil_aktual`, `tanggal_kembali_aktual`, `kondisi_saat_ambil`, `kondisi_saat_kembali`, `km_awal`, `km_akhir`, `denda`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 3, 5, 3, 3, '2024-12-18 08:15:00', '2025-12-11 23:23:00', 'Mobil dalam kondisi baik, tidak ada lecet atau kerusakan. Ban baru diganti.', 'baik, bersih', 45230, NULL, '0.00', 'Peminjaman masih berlangsung', '2025-12-11 15:19:08', '2025-12-11 16:34:25'),
(2, 4, 3, 4, NULL, '2024-11-25 09:10:00', '2024-11-27 09:00:00', 'Kondisi baik, interior bersih', 'Dikembalikan dalam kondisi baik, sedikit kotor di bagian luar', 32100, 32450, '0.00', 'Peminjaman selesai tepat waktu', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(3, 5, 7, 5, 5, '2024-11-20 07:05:00', '2024-11-22 10:30:00', 'Kondisi excellent, mobil baru dicuci', 'Kondisi baik, terlambat 3.5 jam', 15670, 15920, '500000.00', 'Denda overtime 3.5 jam dikembalikan terlambat', '2025-12-11 15:19:08', '2025-12-11 15:19:08');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `booking_id` varchar(50) NOT NULL COMMENT 'Format: SV + timestamp',
  `user_id` int(11) NOT NULL,
  `mobil_id` int(11) NOT NULL,
  `supir_id` int(11) DEFAULT NULL COMMENT 'NULL jika tanpa supir',
  `tanggal_mulai` datetime NOT NULL,
  `tanggal_selesai` datetime NOT NULL,
  `total_hari` int(11) NOT NULL,
  `lokasi_pengambilan` enum('office','deliver') NOT NULL,
  `layanan` enum('basic','driver') NOT NULL,
  `tipe_sewa` enum('shortterm','longterm','charter','chauffeur','corporate') NOT NULL,
  `harga_sewa` decimal(12,2) NOT NULL COMMENT 'Base price tanpa tambahan',
  `biaya_sopir` decimal(12,2) DEFAULT 0.00,
  `biaya_antar` decimal(12,2) DEFAULT 0.00,
  `biaya_overtime` decimal(12,2) DEFAULT 0.00,
  `diskon` decimal(12,2) DEFAULT 0.00,
  `deposit` decimal(12,2) NOT NULL,
  `total_harga` decimal(12,2) NOT NULL COMMENT 'Grand total inkl. deposit',
  `status` enum('pending','confirmed','ongoing','completed','cancelled') DEFAULT 'pending',
  `request_khusus` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id`, `booking_id`, `user_id`, `mobil_id`, `supir_id`, `tanggal_mulai`, `tanggal_selesai`, `total_hari`, `lokasi_pengambilan`, `layanan`, `tipe_sewa`, `harga_sewa`, `biaya_sopir`, `biaya_antar`, `biaya_overtime`, `diskon`, `deposit`, `total_harga`, `status`, `request_khusus`, `created_at`, `updated_at`) VALUES
(1, 'SV1733876543210', 1, 4, 2, '2024-12-15 09:00:00', '2024-12-17 09:00:00', 2, 'deliver', 'driver', 'shortterm', '11400000.00', '350000.00', '50000.00', '0.00', '0.00', '500000.00', '12300000.00', 'confirmed', 'Mohon supir yang berpengalaman', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(3, 'SV1733876543212', 3, 5, 3, '2024-12-18 08:00:00', '2024-12-20 08:00:00', 2, 'deliver', 'driver', 'chauffeur', '12000000.00', '350000.00', '50000.00', '0.00', '0.00', '500000.00', '12900000.00', 'completed', 'Untuk acara pernikahan', '2025-12-11 15:19:08', '2025-12-11 16:34:25'),
(4, 'SV1733876543213', 4, 3, NULL, '2024-11-25 09:00:00', '2024-11-27 09:00:00', 2, 'office', 'basic', 'shortterm', '900000.00', '0.00', '0.00', '0.00', '0.00', '500000.00', '1400000.00', 'completed', NULL, '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(5, 'SV1733876543214', 5, 7, 5, '2024-11-20 07:00:00', '2024-11-22 07:00:00', 2, 'deliver', 'driver', 'chauffeur', '19000000.00', '350000.00', '50000.00', '0.00', '950000.00', '500000.00', '18950000.00', 'completed', 'VIP client meeting', '2025-12-11 15:19:08', '2025-12-11 15:19:08');

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL COMMENT '1 pesanan hanya bisa direview 1x',
  `user_id` int(11) NOT NULL,
  `mobil_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `komentar` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`id`, `pesanan_id`, `user_id`, `mobil_id`, `rating`, `komentar`, `created_at`, `updated_at`) VALUES
(1, 4, 4, 3, 5, 'Mobil sangat nyaman dan bersih! Proses penyewaan juga mudah. Sangat recommended untuk keluarga.', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(2, 5, 5, 7, 5, 'Pelayanan excellent! Supirnya profesional dan mobil Mercedes S-Class sangat mewah. Cocok untuk acara penting. Akan sewa lagi next time!', '2025-12-11 15:19:08', '2025-12-11 15:19:08');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL COMMENT '1 pesanan = 1 transaksi',
  `metode_pembayaran` enum('bank_transfer','cash_office') NOT NULL,
  `bank_tujuan` varchar(50) DEFAULT NULL COMMENT 'BCA, Mandiri, BRI - NULL jika cash',
  `jumlah_dibayar` decimal(12,2) NOT NULL,
  `tipe_pembayaran` enum('deposit','full') NOT NULL,
  `status_bayar` enum('pending','verified','rejected') DEFAULT 'pending',
  `catatan_admin` text DEFAULT NULL COMMENT 'Alasan reject atau catatan lain',
  `verified_by` int(11) DEFAULT NULL COMMENT 'ID karyawan yang verifikasi',
  `verified_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `pesanan_id`, `metode_pembayaran`, `bank_tujuan`, `jumlah_dibayar`, `tipe_pembayaran`, `status_bayar`, `catatan_admin`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'bank_transfer', 'BCA', '12300000.00', 'full', 'verified', NULL, 1, '2024-12-14 15:30:00', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(3, 3, 'bank_transfer', 'BCA', '12900000.00', 'full', 'verified', NULL, 1, '2024-12-17 16:00:00', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(4, 4, 'cash_office', NULL, '1400000.00', 'full', 'verified', NULL, 1, '2024-11-24 14:00:00', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(5, 5, 'bank_transfer', 'BRI', '18950000.00', 'full', 'verified', NULL, 1, '2024-11-19 13:45:00', '2025-12-11 15:19:08', '2025-12-11 15:19:08');

-- --------------------------------------------------------

--
-- Table structure for table `uploads`
--

CREATE TABLE `uploads` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `jenis_file` enum('ktp','sim','bukti_bayar') NOT NULL,
  `filename` varchar(255) NOT NULL,
  `filepath` varchar(500) NOT NULL COMMENT 'Full path ke file',
  `ukuran_file` int(11) DEFAULT NULL COMMENT 'Ukuran dalam bytes',
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'Password hashed dengan PHP password_hash()',
  `alamat` text DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `phone`, `password`, `alamat`, `foto_profil`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Budi Santoso', 'budi@example.com', '081234567890', '$2y$10$example_hashed_password_1', 'Jl. Sudirman No. 123, Jakarta', NULL, 'active', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(2, 'Siti Nurhaliza', 'siti@example.com', '081234567891', '$2y$10$example_hashed_password_2', 'Jl. Gatot Subroto No. 45, Surabaya', NULL, 'active', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(3, 'Andi Wijaya', 'andi@example.com', '081234567892', '$2y$10$example_hashed_password_3', 'Jl. Diponegoro No. 78, Bandung', NULL, 'active', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(4, 'Dewi Lestari', 'dewi@example.com', '081234567893', '$2y$10$example_hashed_password_4', 'Jl. Ahmad Yani No. 90, Semarang', NULL, 'active', '2025-12-11 15:19:08', '2025-12-11 15:19:08'),
(5, 'Rudi Hartono', 'rudi@example.com', '081234567894', '$2y$10$example_hashed_password_5', 'Jl. Pahlawan No. 12, Malang', NULL, 'active', '2025-12-11 15:19:08', '2025-12-11 15:19:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fasilitas_master`
--
ALTER TABLE `fasilitas_master`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_nama` (`nama_fasilitas`);

--
-- Indexes for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `mobil`
--
ALTER TABLE `mobil`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plat_nomor` (`plat_nomor`),
  ADD KEY `idx_brand` (`brand`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_plat` (`plat_nomor`);

--
-- Indexes for table `mobil_fasilitas`
--
ALTER TABLE `mobil_fasilitas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_mobil_fasilitas` (`mobil_id`,`fasilitas_id`),
  ADD KEY `fasilitas_id` (`fasilitas_id`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pesanan_id` (`pesanan_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `supir_id` (`supir_id`),
  ADD KEY `idx_pesanan` (`pesanan_id`),
  ADD KEY `idx_mobil` (`mobil_id`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_id` (`booking_id`),
  ADD KEY `supir_id` (`supir_id`),
  ADD KEY `idx_booking_id` (`booking_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_mobil_id` (`mobil_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_tanggal` (`tanggal_mulai`,`tanggal_selesai`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pesanan_id` (`pesanan_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_mobil` (`mobil_id`),
  ADD KEY `idx_rating` (`rating`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pesanan_id` (`pesanan_id`),
  ADD KEY `verified_by` (`verified_by`),
  ADD KEY `idx_pesanan` (`pesanan_id`),
  ADD KEY `idx_status` (`status_bayar`);

--
-- Indexes for table `uploads`
--
ALTER TABLE `uploads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pesanan` (`pesanan_id`),
  ADD KEY `idx_jenis` (`jenis_file`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fasilitas_master`
--
ALTER TABLE `fasilitas_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mobil`
--
ALTER TABLE `mobil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `mobil_fasilitas`
--
ALTER TABLE `mobil_fasilitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `uploads`
--
ALTER TABLE `uploads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `mobil_fasilitas`
--
ALTER TABLE `mobil_fasilitas`
  ADD CONSTRAINT `mobil_fasilitas_ibfk_1` FOREIGN KEY (`mobil_id`) REFERENCES `mobil` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mobil_fasilitas_ibfk_2` FOREIGN KEY (`fasilitas_id`) REFERENCES `fasilitas_master` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`mobil_id`) REFERENCES `mobil` (`id`),
  ADD CONSTRAINT `peminjaman_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `peminjaman_ibfk_4` FOREIGN KEY (`supir_id`) REFERENCES `karyawan` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `pesanan_ibfk_2` FOREIGN KEY (`mobil_id`) REFERENCES `mobil` (`id`),
  ADD CONSTRAINT `pesanan_ibfk_3` FOREIGN KEY (`supir_id`) REFERENCES `karyawan` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `review_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `review_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `review_ibfk_3` FOREIGN KEY (`mobil_id`) REFERENCES `mobil` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`verified_by`) REFERENCES `karyawan` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `uploads`
--
ALTER TABLE `uploads`
  ADD CONSTRAINT `uploads_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
