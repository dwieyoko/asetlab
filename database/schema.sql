-- ========================================================
-- AsetLab Platform v2.0 - Full Database Schema (MySQL 8 / MariaDB 10+)
-- Encoding: UTF8MB4
-- Cocok untuk fresh install di phpMyAdmin cPanel DomaiNesia.
-- Jika database sudah berisi data lama, gunakan:
--   database/migration_v2_digital_commerce.sql
-- ========================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------
-- 1. Table `users` (Administrator & Pelanggan)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `whatsapp` VARCHAR(32) NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'client') NOT NULL DEFAULT 'client',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin Default (Email: admin@asetlab.id | Password awal: admin123 — SEGERA GANTI setelah login pertama!)
INSERT INTO `users` (`name`, `email`, `whatsapp`, `password_hash`, `role`, `is_active`) VALUES
('Admin AsetLab', 'admin@asetlab.id', '6281200000000', '$2y$10$MnfRFfMinsL0GY2vzEtuwOAFD0IH5V7nP7zvWtvVwARCvJTNzovBa', 'admin', 1);

-- --------------------------------------------------------
-- 2. Table `products` (Katalog Produk Digital)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` VARCHAR(50) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `sku` VARCHAR(100) NOT NULL UNIQUE,
  `title` VARCHAR(255) NOT NULL,
  `category` ENUM('UI Kit', 'Source Code', 'Template & OS', '3D & Grafis') NOT NULL DEFAULT 'UI Kit',
  `price` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `original_price` DECIMAL(15, 2) NULL,
  `downloads` INT NOT NULL DEFAULT 0,
  `rating` DECIMAL(3, 2) NOT NULL DEFAULT 5.00,
  `status` ENUM('Live', 'Draft') NOT NULL DEFAULT 'Live',
  `version` VARCHAR(50) NOT NULL DEFAULT 'v1.0.0',
  `license_type` VARCHAR(120) NOT NULL DEFAULT 'Commercial Single Project',
  `description` TEXT NULL,
  `highlights` JSON NULL,
  `preview_url` VARCHAR(1000) NULL,
  `image` VARCHAR(1000) NULL,
  `gallery_images` JSON NULL,
  `file_path` VARCHAR(500) NULL COMMENT 'Nama file tersimpan di storage/private/products/',
  `file_name` VARCHAR(255) NULL COMMENT 'Nama file asli untuk header Content-Disposition saat diunduh',
  `file_size` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Ukuran file dalam bytes',
  `tags` JSON NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_products_status_cat` (`status`, `category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Produk digital dikelola langsung melalui Admin Console (/admin/produk) agar setiap produk memiliki file asli di storage privat.

-- --------------------------------------------------------
-- 3. Table `coupons` (Kode Promo / Diskon)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `coupons`;
CREATE TABLE `coupons` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `discount_type` ENUM('percent', 'fixed') NOT NULL DEFAULT 'percent',
  `discount_value` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `min_purchase` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `max_uses` INT NULL,
  `used_count` INT NOT NULL DEFAULT 0,
  `expires_at` DATETIME NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contoh data kupon dapat ditambahkan melalui Admin atau SQL manual sesuai kebutuhan promosi.

-- --------------------------------------------------------
-- 4. Table `digital_orders` (Checkout Produk Digital — Support Guest & Member)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `digital_orders`;
CREATE TABLE `digital_orders` (
  `id` VARCHAR(50) NOT NULL,
  `invoice_number` VARCHAR(100) NOT NULL UNIQUE,
  `access_token` VARCHAR(64) NOT NULL UNIQUE COMMENT 'Token aman agar guest bisa membuka invoice & mengunduh file',
  `user_id` INT NULL,
  `buyer_name` VARCHAR(255) NOT NULL,
  `buyer_email` VARCHAR(255) NOT NULL,
  `buyer_whatsapp` VARCHAR(32) NOT NULL,
  `subtotal` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `discount_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `admin_fee` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `total_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `coupon_code` VARCHAR(50) NULL,
  `payment_gateway` VARCHAR(50) NOT NULL DEFAULT 'simulator',
  `payment_method` VARCHAR(100) NULL,
  `gateway_reference` VARCHAR(150) NULL,
  `payment_url` VARCHAR(1000) NULL,
  `snap_token` VARCHAR(255) NULL,
  `status` ENUM('pending', 'paid', 'expired', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
  `paid_at` DATETIME NULL,
  `expired_at` DATETIME NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_digital_orders_user` (`user_id`),
  INDEX `idx_digital_orders_email` (`buyer_email`),
  INDEX `idx_digital_orders_status` (`status`),
  CONSTRAINT `fk_digital_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 5. Table `digital_order_items` (Item per Checkout Produk Digital)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `digital_order_items`;
CREATE TABLE `digital_order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` VARCHAR(50) NOT NULL,
  `product_id` VARCHAR(50) NOT NULL,
  `product_title` VARCHAR(255) NOT NULL,
  `product_sku` VARCHAR(100) NOT NULL,
  `license_type` VARCHAR(120) NOT NULL DEFAULT 'Commercial Single Project',
  `price` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_order_items_order` (`order_id`),
  INDEX `idx_order_items_product` (`product_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `digital_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 6. Table `user_licenses` (Hak Unduh & Lisensi Produk Digital)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `user_licenses`;
CREATE TABLE `user_licenses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `license_key` VARCHAR(64) NOT NULL UNIQUE,
  `order_id` VARCHAR(50) NOT NULL,
  `order_item_id` INT NOT NULL,
  `user_id` INT NULL,
  `buyer_email` VARCHAR(255) NOT NULL,
  `product_id` VARCHAR(50) NOT NULL,
  `download_count` INT NOT NULL DEFAULT 0,
  `max_downloads` INT NOT NULL DEFAULT 15,
  `last_downloaded_at` DATETIME NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_licenses_user` (`user_id`),
  INDEX `idx_licenses_email` (`buyer_email`),
  INDEX `idx_licenses_order` (`order_id`),
  CONSTRAINT `fk_licenses_order` FOREIGN KEY (`order_id`) REFERENCES `digital_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_licenses_item` FOREIGN KEY (`order_item_id`) REFERENCES `digital_order_items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_licenses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_licenses_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 7. Table `download_logs` (Audit Log Pengunduhan Aset Privat)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `download_logs`;
CREATE TABLE `download_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `license_id` INT NOT NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` VARCHAR(500) NULL,
  `downloaded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_dl_license` (`license_id`),
  CONSTRAINT `fk_dl_license` FOREIGN KEY (`license_id`) REFERENCES `user_licenses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 8. Table `orders` (Manajemen Proyek Jasa Kustom)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` VARCHAR(50) NOT NULL,
  `client` VARCHAR(255) NOT NULL,
  `client_email` VARCHAR(255) NOT NULL,
  `client_avatar` VARCHAR(1000) NULL,
  `project` VARCHAR(255) NOT NULL,
  `scope` VARCHAR(255) NOT NULL,
  `assignee` VARCHAR(255) NOT NULL,
  `budget` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `deadline` DATE NOT NULL,
  `progress` INT NOT NULL DEFAULT 0,
  `status` ENUM('Menunggu Konfirmasi', 'Sedang Dikerjakan', 'Review', 'Selesai') NOT NULL DEFAULT 'Menunggu Konfirmasi',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel pesanan proyek dimulai kosong untuk data produksi riil.

-- --------------------------------------------------------
-- 9. Table `transactions` (Buku Besar / Ledger Keuangan)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `transactions`;
CREATE TABLE `transactions` (
  `id` VARCHAR(50) NOT NULL,
  `order_id` VARCHAR(50) NULL COMMENT 'Relasi opsional ke digital_orders.id',
  `ref_invoice` VARCHAR(100) NOT NULL,
  `date` VARCHAR(100) NOT NULL,
  `client` VARCHAR(255) NOT NULL,
  `client_email` VARCHAR(255) NULL,
  `category` VARCHAR(255) NOT NULL,
  `gateway` VARCHAR(50) NOT NULL DEFAULT 'manual',
  `gateway_ref` VARCHAR(150) NULL,
  `method` VARCHAR(100) NOT NULL,
  `amount` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `fee_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `net_amount` DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
  `status` ENUM('Berhasil', 'Menunggu', 'Gagal') NOT NULL DEFAULT 'Menunggu',
  `paid_at` DATETIME NULL,
  `raw_webhook` JSON NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_trx_order` (`order_id`),
  INDEX `idx_trx_status` (`status`),
  INDEX `idx_trx_invoice` (`ref_invoice`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel buku besar transaksi dimulai kosong untuk data transaksi riil.

-- --------------------------------------------------------
-- 10. Table `consultations` (Lead Form Konsultasi Publik)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `consultations`;
CREATE TABLE `consultations` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `whatsapp` VARCHAR(32) NULL,
  `service_category` VARCHAR(150) NOT NULL,
  `notes` TEXT NULL,
  `status` ENUM('new', 'contacted', 'closed') NOT NULL DEFAULT 'new',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 11. Table `password_resets` (Token Reset Kata Sandi)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `token_hash` VARCHAR(64) NOT NULL UNIQUE,
  `expires_at` DATETIME NOT NULL,
  `used_at` DATETIME NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_pr_user` (`user_id`),
  CONSTRAINT `fk_pr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
