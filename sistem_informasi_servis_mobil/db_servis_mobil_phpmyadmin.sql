-- phpMyAdmin SQL Dump
-- Database: db_servis_mobil
-- Project: Sistem Informasi Laporan Transaksi Servis Mobil (PHP & MySQLi + RBAC)
-- Mahasiswa: Raihan Ramadhan | NIM: 231011403340 | Kelas: 07TPLK006

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `db_servis_mobil`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;
USE `db_servis_mobil`;

-- --------------------------------------------------------
-- Struktur tabel `roles`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `roles` (
  `id_role` int(11) NOT NULL AUTO_INCREMENT,
  `nama_role` varchar(30) NOT NULL,
  `deskripsi` varchar(150) NOT NULL,
  PRIMARY KEY (`id_role`),
  UNIQUE KEY `nama_role` (`nama_role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `roles` (`id_role`, `nama_role`, `deskripsi`) VALUES
(1, 'admin', 'Administrator Sistem - Akses penuh seluruh modul, CRUD, laporan & pengelolaan RBAC'),
(2, 'kasir', 'Kasir Bengkel - Mengelola pelanggan, kendaraan, dan transaksi servis'),
(3, 'pemilik', 'Pemilik / Kepala Bengkel - Monitoring dashboard & laporan transaksi');

-- --------------------------------------------------------
-- Struktur tabel `permissions`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `permissions` (
  `id_permission` int(11) NOT NULL AUTO_INCREMENT,
  `kode_permission` varchar(50) NOT NULL,
  `nama_modul` varchar(50) NOT NULL,
  `keterangan` varchar(150) NOT NULL,
  PRIMARY KEY (`id_permission`),
  UNIQUE KEY `kode_permission` (`kode_permission`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `permissions` (`id_permission`, `kode_permission`, `nama_modul`, `keterangan`) VALUES
(1, 'dashboard_view', 'Dashboard', 'Melihat ringkasan statistik & transaksi terbaru'),
(2, 'pelanggan_crud', 'Data Pelanggan', 'Create, Read, Update, Delete data pelanggan'),
(3, 'kendaraan_crud', 'Data Kendaraan', 'Create, Read, Update, Delete data kendaraan mobil'),
(4, 'layanan_crud', 'Jasa & Sparepart', 'Create, Read, Update, Delete master jasa & stok sparepart'),
(5, 'transaksi_crud', 'Transaksi Servis', 'Input, ubah status, lihat nota, dan hapus transaksi servis'),
(6, 'laporan_view', 'Laporan Transaksi', 'Filter, cetak, dan export CSV/Excel laporan transaksi'),
(7, 'rbac_manage', 'Pengelolaan RBAC', 'Mengelola user, role, dan matriks hak akses RBAC');

-- --------------------------------------------------------
-- Struktur tabel `role_permissions`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `role_permissions` (
  `id_role` int(11) NOT NULL,
  `id_permission` int(11) NOT NULL,
  PRIMARY KEY (`id_role`, `id_permission`),
  KEY `fk_rp_perm` (`id_permission`),
  CONSTRAINT `fk_rp_perm` FOREIGN KEY (`id_permission`) REFERENCES `permissions` (`id_permission`) ON DELETE CASCADE,
  CONSTRAINT `fk_rp_role` FOREIGN KEY (`id_role`) REFERENCES `roles` (`id_role`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `role_permissions` (`id_role`, `id_permission`) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5), (1, 6), (1, 7),
(2, 1), (2, 2), (2, 3), (2, 5),
(3, 1), (3, 6);

-- --------------------------------------------------------
-- Struktur tabel `users`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id_role` int(11) NOT NULL,
  `status_aktif` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`),
  KEY `fk_users_role` (`id_role`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`id_role`) REFERENCES `roles` (`id_role`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Password semua akun demo: password (hash BCRYPT)
INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `password`, `id_role`, `status_aktif`) VALUES
(1, 'Raihan Ramadhan', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'Aktif'),
(2, 'Nadia Putri (Kasir)', 'kasir', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 'Aktif'),
(3, 'Bambang Suryanto (Pemilik)', 'pemilik', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 'Aktif');

-- --------------------------------------------------------
-- Struktur tabel `pelanggan`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pelanggan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `no_hp`, `alamat`) VALUES
(1, 'Ahmad Fauzi', '081234567801', 'Jl. Pahlawan No. 15, Jakarta Selatan'),
(2, 'Dewi Lestari', '081234567802', 'Jl. Gatot Subroto Kav. 22, Jakarta Selatan'),
(3, 'Rizky Pratama', '085712345603', 'Jl. Raya Bogor KM 28, Depok');

-- --------------------------------------------------------
-- Struktur tabel `kendaraan`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `kendaraan` (
  `id_kendaraan` int(11) NOT NULL AUTO_INCREMENT,
  `id_pelanggan` int(11) NOT NULL,
  `no_polisi` varchar(15) NOT NULL,
  `merk` varchar(50) NOT NULL,
  `tipe_mobil` varchar(50) NOT NULL,
  `tahun` int(4) NOT NULL,
  PRIMARY KEY (`id_kendaraan`),
  UNIQUE KEY `no_polisi` (`no_polisi`),
  KEY `fk_kendaraan_pelanggan` (`id_pelanggan`),
  CONSTRAINT `fk_kendaraan_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `kendaraan` (`id_kendaraan`, `id_pelanggan`, `no_polisi`, `merk`, `tipe_mobil`, `tahun`) VALUES
(1, 1, 'B 1450 RDH', 'Toyota', 'Avanza G 1.5', 2021),
(2, 2, 'B 2789 KLM', 'Honda', 'HR-V E CVT', 2022),
(3, 3, 'B 3901 XYZ', 'Mitsubishi', 'Xpander Exceed', 2020);

-- --------------------------------------------------------
-- Struktur tabel `layanan_sparepart`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `layanan_sparepart` (
  `id_item` int(11) NOT NULL AUTO_INCREMENT,
  `kode_item` varchar(20) NOT NULL,
  `nama_item` varchar(100) NOT NULL,
  `kategori` enum('Jasa Servis','Sparepart') NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_item`),
  UNIQUE KEY `kode_item` (`kode_item`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `layanan_sparepart` (`id_item`, `kode_item`, `nama_item`, `kategori`, `harga`, `stok`) VALUES
(1, 'JSA-001', 'Tune Up Mesin Berkala', 'Jasa Servis', 250000.00, 999),
(2, 'JSA-002', 'Ganti Oli & Filter', 'Jasa Servis', 75000.00, 999),
(3, 'JSA-003', 'Spooring & Balancing 4 Roda', 'Jasa Servis', 300000.00, 999),
(4, 'JSA-004', 'Servis Rem & Kuras Minyak Rem', 'Jasa Servis', 180000.00, 999),
(5, 'SPR-001', 'Oli Mesin Sintetik 10W-40 (4L)', 'Sparepart', 360000.00, 24),
(6, 'SPR-002', 'Filter Oli Original', 'Sparepart', 65000.00, 35),
(7, 'SPR-003', 'Kampas Rem Depan Set', 'Sparepart', 420000.00, 14),
(8, 'SPR-004', 'Busi Iridium (Set 4 pcs)', 'Sparepart', 340000.00, 18);

-- --------------------------------------------------------
-- Struktur tabel `transaksi_servis`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `transaksi_servis` (
  `id_transaksi` int(11) NOT NULL AUTO_INCREMENT,
  `no_faktur` varchar(30) NOT NULL,
  `tanggal_servis` date NOT NULL,
  `id_kendaraan` int(11) NOT NULL,
  `nama_mekanik` varchar(100) NOT NULL,
  `keluhan` text DEFAULT NULL,
  `total_biaya` decimal(12,2) NOT NULL DEFAULT 0.00,
  `metode_bayar` enum('Tunai','Transfer Bank','QRIS','Kartu Debit') NOT NULL DEFAULT 'Tunai',
  `status_servis` enum('Proses','Selesai','Lunas') NOT NULL DEFAULT 'Lunas',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_transaksi`),
  UNIQUE KEY `no_faktur` (`no_faktur`),
  KEY `fk_trx_kendaraan` (`id_kendaraan`),
  CONSTRAINT `fk_trx_kendaraan` FOREIGN KEY (`id_kendaraan`) REFERENCES `kendaraan` (`id_kendaraan`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `transaksi_servis` (`id_transaksi`, `no_faktur`, `tanggal_servis`, `id_kendaraan`, `nama_mekanik`, `keluhan`, `total_biaya`, `metode_bayar`, `status_servis`) VALUES
(1, 'INV-20261201-001', '2026-12-01', 1, 'Rudi Hartono', 'Servis berkala 20.000 km & ganti oli', 750000.00, 'Transfer Bank', 'Lunas'),
(2, 'INV-20261205-002', '2026-12-05', 2, 'Dedi Kurniawan', 'Rem depan bunyi saat mengerem', 600000.00, 'QRIS', 'Lunas'),
(3, 'INV-20261210-003', '2026-12-10', 3, 'Rudi Hartono', 'Kemudi kurang stabil & minta spooring', 300000.00, 'Tunai', 'Lunas');

-- --------------------------------------------------------
-- Struktur tabel `detail_transaksi`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `detail_transaksi` (
  `id_detail` int(11) NOT NULL AUTO_INCREMENT,
  `id_transaksi` int(11) NOT NULL,
  `id_item` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `fk_dt_trx` (`id_transaksi`),
  KEY `fk_dt_item` (`id_item`),
  CONSTRAINT `fk_dt_item` FOREIGN KEY (`id_item`) REFERENCES `layanan_sparepart` (`id_item`) ON DELETE RESTRICT,
  CONSTRAINT `fk_dt_trx` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi_servis` (`id_transaksi`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `detail_transaksi` (`id_detail`, `id_transaksi`, `id_item`, `qty`, `harga_satuan`, `subtotal`) VALUES
(1, 1, 1, 1, 250000.00, 250000.00),
(2, 1, 2, 1, 75000.00, 75000.00),
(3, 1, 5, 1, 360000.00, 360000.00),
(4, 1, 6, 1, 65000.00, 65000.00),
(5, 2, 4, 1, 180000.00, 180000.00),
(6, 2, 7, 1, 420000.00, 420000.00),
(7, 3, 3, 1, 300000.00, 300000.00);

COMMIT;
