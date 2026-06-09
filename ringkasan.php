-- ============================================
--  FinanceUMKM - Database Schema
--  Compatible: MySQL 5.7+ / MariaDB 10.3+
--  Charset: utf8mb4
-- ============================================

CREATE DATABASE IF NOT EXISTS `financeumkm` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `financeumkm`;

-- ----------------------------
-- Tabel: users (akun login)
-- ----------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username`   VARCHAR(50)  NOT NULL UNIQUE,
  `email`      VARCHAR(100) NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------
-- Tabel: profil_umkm
-- ----------------------------
CREATE TABLE IF NOT EXISTS `profil_umkm` (
  `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`      INT UNSIGNED NOT NULL UNIQUE,
  `nama_usaha`   VARCHAR(150) NOT NULL,
  `jenis_usaha`  VARCHAR(100),
  `alamat`       TEXT,
  `telepon`      VARCHAR(20),
  `email_usaha`  VARCHAR(100),
  `logo`         VARCHAR(255),
  `updated_at`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------
-- Tabel: produk
-- ----------------------------
CREATE TABLE IF NOT EXISTS `produk` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`     INT UNSIGNED NOT NULL,
  `kode_produk` VARCHAR(50),
  `nama_produk` VARCHAR(150) NOT NULL,
  `kategori`    VARCHAR(100),
  `satuan`      VARCHAR(30) DEFAULT 'pcs',
  `harga_beli`  DECIMAL(15,2) DEFAULT 0,
  `harga_jual`  DECIMAL(15,2) DEFAULT 0,
  `stok`        INT DEFAULT 0,
  `stok_min`    INT DEFAULT 5,
  `deskripsi`   TEXT,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------
-- Tabel: stok_transaksi
-- ----------------------------
CREATE TABLE IF NOT EXISTS `stok_transaksi` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`     INT UNSIGNED NOT NULL,
  `produk_id`   INT UNSIGNED NOT NULL,
  `jenis`       ENUM('masuk','keluar') NOT NULL,
  `jumlah`      INT NOT NULL,
  `keterangan`  VARCHAR(255),
  `tanggal`     DATE NOT NULL,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`)   REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`produk_id`) REFERENCES `produk`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------
-- Tabel: pendapatan
-- ----------------------------
CREATE TABLE IF NOT EXISTS `pendapatan` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`     INT UNSIGNED NOT NULL,
  `tanggal`     DATE NOT NULL,
  `kategori`    VARCHAR(100),
  `keterangan`  VARCHAR(255),
  `jumlah`      DECIMAL(15,2) NOT NULL,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------
-- Tabel: pengeluaran
-- ----------------------------
CREATE TABLE IF NOT EXISTS `pengeluaran` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`     INT UNSIGNED NOT NULL,
  `tanggal`     DATE NOT NULL,
  `kategori`    VARCHAR(100),
  `keterangan`  VARCHAR(255),
  `jumlah`      DECIMAL(15,2) NOT NULL,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------
-- Tabel: invoice
-- ----------------------------
CREATE TABLE IF NOT EXISTS `invoice` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`       INT UNSIGNED NOT NULL,
  `nomor_invoice` VARCHAR(50) NOT NULL,
  `tanggal`       DATE NOT NULL,
  `jatuh_tempo`   DATE,
  `nama_klien`    VARCHAR(150),
  `alamat_klien`  TEXT,
  `telepon_klien` VARCHAR(20),
  `catatan`       TEXT,
  `subtotal`      DECIMAL(15,2) DEFAULT 0,
  `diskon`        DECIMAL(15,2) DEFAULT 0,
  `pajak`         DECIMAL(5,2)  DEFAULT 0,
  `total`         DECIMAL(15,2) DEFAULT 0,
  `status`        ENUM('draft','dikirim','lunas') DEFAULT 'draft',
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------
-- Tabel: invoice_item
-- ----------------------------
CREATE TABLE IF NOT EXISTS `invoice_item` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `invoice_id`  INT UNSIGNED NOT NULL,
  `nama_item`   VARCHAR(150) NOT NULL,
  `qty`         INT NOT NULL DEFAULT 1,
  `harga`       DECIMAL(15,2) NOT NULL,
  `subtotal`    DECIMAL(15,2) NOT NULL,
  FOREIGN KEY (`invoice_id`) REFERENCES `invoice`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;
