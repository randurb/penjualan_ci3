-- ========================================================================
-- SISTEM PENJUALAN - DATABASE SETUP SCRIPT
-- Database: penjualan
-- Created: 2026-01-15
-- ========================================================================
-- INSTRUKSI:
-- 1. Buat database baru: CREATE DATABASE penjualan;
-- 2. Select database: USE penjualan;
-- 3. Copy-paste semua script ini ke SQLyog Query window
-- 4. Run/Execute
-- ========================================================================

-- ========================================================================
-- DROP TABLE (Hapus data lama jika ada - HATI-HATI!)
-- ========================================================================
-- Uncomment baris di bawah jika ingin reset semua data
-- DROP TABLE IF EXISTS stock_movements;
-- DROP TABLE IF EXISTS sales_items;
-- DROP TABLE IF EXISTS sales;
-- DROP TABLE IF EXISTS products;
-- DROP TABLE IF EXISTS categories;
-- DROP TABLE IF EXISTS customers;
-- DROP TABLE IF EXISTS xusers_log;

-- ========================================================================
-- 1. TABEL CATEGORIES (Kategori Produk)
-- ========================================================================
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data sample untuk categories
INSERT IGNORE INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Elektronik', 'Produk elektronik dan gadget'),
(2, 'Fashion', 'Pakaian dan aksesori fashion'),
(3, 'Makanan', 'Produk makanan dan minuman'),
(4, 'Peralatan Rumah Tangga', 'Peralatan dan perlengkapan rumah'),
(5, 'Kesehatan', 'Produk kesehatan dan kecantikan');

-- ========================================================================
-- 2. TABEL PRODUCTS (Data Produk)
-- ========================================================================
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL UNIQUE,
  `name` varchar(100) NOT NULL,
  `description` text,
  `price` decimal(10, 2) NOT NULL,
  `cost` decimal(10, 2),
  `stock` int(11) NOT NULL DEFAULT 0,
  `min_stock` int(11) DEFAULT 5,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT,
  KEY `idx_product_category` (`category_id`),
  KEY `idx_product_code` (`code`),
  KEY `idx_product_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data sample untuk products
INSERT IGNORE INTO `products` (`id`, `category_id`, `code`, `name`, `description`, `price`, `cost`, `stock`, `min_stock`, `status`) VALUES
(1, 1, 'PRD-00001', 'Smartphone Samsung A12', 'Smartphone dengan layar 6.5 inch', 2000000.00, 1500000.00, 50, 10, 'active'),
(2, 1, 'PRD-00002', 'Laptop ASUS VivoBook', 'Laptop ringan untuk kerja dan gaming', 8500000.00, 6000000.00, 20, 5, 'active'),
(3, 2, 'PRD-00003', 'Baju Pria Kaos', 'Kaos pria 100% cotton', 150000.00, 75000.00, 100, 20, 'active'),
(4, 3, 'PRD-00004', 'Mie Instan Box Besar', 'Mie instan isi 40 pack', 120000.00, 60000.00, 200, 50, 'active'),
(5, 4, 'PRD-00005', 'Panci Set 5 Pcs', 'Set panci lengkap dengan tutup', 350000.00, 200000.00, 30, 10, 'active');

-- ========================================================================
-- 3. TABEL CUSTOMERS (Data Pelanggan)
-- ========================================================================
CREATE TABLE IF NOT EXISTS `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL UNIQUE,
  `name` varchar(100) NOT NULL,
  `email` varchar(100),
  `phone` varchar(20),
  `address` text,
  `city` varchar(50),
  `postal_code` varchar(10),
  `type` enum('retail','wholesale') DEFAULT 'retail',
  `credit_limit` decimal(12, 2) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_customer_code` (`code`),
  KEY `idx_customer_type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data sample untuk customers
INSERT IGNORE INTO `customers` (`id`, `code`, `name`, `email`, `phone`, `address`, `city`, `postal_code`, `type`, `credit_limit`, `status`) VALUES
(1, 'CST-00001', 'Ahmad Prabowo', 'ahmad@example.com', '081234567890', 'Jl. Merdeka No. 10', 'Jakarta', '12110', 'retail', 5000000.00, 'active'),
(2, 'CST-00002', 'Bambang Suryanto', 'bambang@example.com', '082345678901', 'Jl. Sudirman No. 20', 'Bandung', '40123', 'wholesale', 10000000.00, 'active'),
(3, 'CST-00003', 'Cecep Firmansyah', 'cecep@example.com', '083456789012', 'Jl. Gatot Subroto No. 30', 'Surabaya', '60123', 'retail', 3000000.00, 'active'),
(4, 'CST-00004', 'Doni Hartono', 'doni@example.com', '084567890123', 'Jl. Ahmad Yani No. 40', 'Medan', '20123', 'wholesale', 8000000.00, 'active'),
(5, 'CST-00005', 'Eka Putri', 'eka@example.com', '085678901234', 'Jl. Rahadyan No. 50', 'Yogyakarta', '55123', 'retail', 2000000.00, 'active');

-- ========================================================================
-- 4. TABEL SALES (Transaksi Penjualan)
-- ========================================================================
CREATE TABLE IF NOT EXISTS `sales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(50) NOT NULL UNIQUE,
  `customer_id` int(11),
  `user_id` int(11) NOT NULL,
  `sale_date` date NOT NULL,
  `total_items` int(11) NOT NULL DEFAULT 0,
  `subtotal` decimal(12, 2) NOT NULL,
  `discount` decimal(12, 2) DEFAULT 0,
  `tax` decimal(12, 2) DEFAULT 0,
  `total_amount` decimal(12, 2) NOT NULL,
  `payment_method` enum('cash','credit','bank_transfer','check') DEFAULT 'cash',
  `status` enum('draft','completed','cancelled') DEFAULT 'draft',
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  FOREIGN KEY (`user_id`) REFERENCES `xusers` (`id`) ON DELETE RESTRICT,
  KEY `idx_sales_invoice` (`invoice_number`),
  KEY `idx_sales_customer` (`customer_id`),
  KEY `idx_sales_user` (`user_id`),
  KEY `idx_sales_date` (`sale_date`),
  KEY `idx_sales_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data sample untuk sales
INSERT IGNORE INTO `sales` (`id`, `invoice_number`, `customer_id`, `user_id`, `sale_date`, `total_items`, `subtotal`, `discount`, `tax`, `total_amount`, `payment_method`, `status`, `notes`) VALUES
(1, 'INV-20260115-0001', 1, 1, '2026-01-15', 2, 2150000.00, 0.00, 0.00, 2150000.00, 'cash', 'completed', 'Pembayaran tunai'),
(2, 'INV-20260115-0002', 2, 1, '2026-01-15', 3, 150000.00, 0.00, 0.00, 150000.00, 'cash', 'completed', 'Pembayaran tunai'),
(3, 'INV-20260114-0001', 3, 1, '2026-01-14', 1, 8500000.00, 500000.00, 0.00, 8000000.00, 'bank_transfer', 'completed', 'Transfer BCA'),
(4, 'INV-20260113-0001', 4, 1, '2026-01-13', 5, 350000.00, 0.00, 0.00, 350000.00, 'cash', 'completed', 'Pembayaran tunai'),
(5, 'INV-20260112-0001', 5, 1, '2026-01-12', 1, 2000000.00, 200000.00, 0.00, 1800000.00, 'credit', 'completed', 'Cicilan 3 bulan');

-- ========================================================================
-- 5. TABEL SALES_ITEMS (Detail Item Penjualan)
-- ========================================================================
CREATE TABLE IF NOT EXISTS `sales_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sales_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10, 2) NOT NULL,
  `discount_per_item` decimal(10, 2) DEFAULT 0,
  `subtotal` decimal(12, 2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`sales_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT,
  KEY `idx_sales_items_sales` (`sales_id`),
  KEY `idx_sales_items_product` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data sample untuk sales_items
INSERT IGNORE INTO `sales_items` (`id`, `sales_id`, `product_id`, `quantity`, `unit_price`, `discount_per_item`, `subtotal`) VALUES
(1, 1, 1, 1, 2000000.00, 0.00, 2000000.00),
(2, 1, 3, 1, 150000.00, 0.00, 150000.00),
(3, 2, 3, 1, 150000.00, 0.00, 150000.00),
(4, 3, 2, 1, 8500000.00, 500000.00, 8000000.00),
(5, 4, 5, 1, 350000.00, 0.00, 350000.00),
(6, 5, 1, 1, 2000000.00, 200000.00, 1800000.00);

-- ========================================================================
-- 6. TABEL STOCK_MOVEMENTS (Tracking Pergerakan Stok)
-- ========================================================================
CREATE TABLE IF NOT EXISTS `stock_movements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `movement_type` enum('in','out','adjustment') NOT NULL,
  `quantity` int(11) NOT NULL,
  `reference_id` int(11),
  `reference_type` varchar(50),
  `notes` text,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`created_by`) REFERENCES `xusers` (`id`) ON DELETE RESTRICT,
  KEY `idx_stock_movement_product` (`product_id`),
  KEY `idx_stock_movement_type` (`movement_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data sample untuk stock_movements
INSERT IGNORE INTO `stock_movements` (`id`, `product_id`, `movement_type`, `quantity`, `reference_id`, `reference_type`, `notes`, `created_by`) VALUES
(1, 1, 'out', 1, 1, 'sales', 'Penjualan INV-20260115-0001', 1),
(2, 3, 'out', 1, 1, 'sales', 'Penjualan INV-20260115-0001', 1),
(3, 3, 'out', 1, 2, 'sales', 'Penjualan INV-20260115-0002', 1),
(4, 2, 'out', 1, 3, 'sales', 'Penjualan INV-20260114-0001', 1),
(5, 5, 'out', 1, 4, 'sales', 'Penjualan INV-20260113-0001', 1),
(6, 1, 'out', 1, 5, 'sales', 'Penjualan INV-20260112-0001', 1);

-- ========================================================================
-- 7. TABEL XUSERS_LOG (Session & Login Tracking)
-- ========================================================================
CREATE TABLE IF NOT EXISTS `xusers_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `userid` int(11) NOT NULL,
  `sessionid` varchar(255) NOT NULL,
  `ip_address` varchar(50),
  `user_agent` text,
  `login_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `logout_at` timestamp NULL,
  `status` tinyint(1) DEFAULT 1 COMMENT '1=aktif, 0=logout',
  PRIMARY KEY (`id`),
  FOREIGN KEY (`userid`) REFERENCES `xusers` (`id`) ON DELETE CASCADE,
  KEY `idx_user_session` (`userid`, `sessionid`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================================================
-- VERIFIKASI DATA
-- ========================================================================
-- Jalankan query di bawah untuk verifikasi data yang sudah dimasukkan:

-- Jumlah categories:
-- SELECT COUNT(*) as total_categories FROM categories;

-- Jumlah products:
-- SELECT COUNT(*) as total_products FROM products;

-- Jumlah customers:
-- SELECT COUNT(*) as total_customers FROM customers;

-- Jumlah sales:
-- SELECT COUNT(*) as total_sales FROM sales;

-- Jumlah sales_items:
-- SELECT COUNT(*) as total_sales_items FROM sales_items;

-- Jumlah stock_movements:
-- SELECT COUNT(*) as total_stock_movements FROM stock_movements;

-- ========================================================================
-- RINGKASAN TABEL YANG DIBUAT
-- ========================================================================
-- Tabel 1: categories       - Kategori produk (5 sample data)
-- Tabel 2: products         - Data produk (5 sample data)
-- Tabel 3: customers        - Data pelanggan (5 sample data)
-- Tabel 4: sales            - Transaksi penjualan (5 sample data)
-- Tabel 5: sales_items      - Detail item penjualan (6 sample data)
-- Tabel 6: stock_movements  - Tracking stok (6 sample data)
-- Tabel 7: xusers_log       - Session tracking (empty, will populate on login)
--
-- TOTAL: 7 Tabel baru
--
-- RELASI:
-- - categories (1) ---> (N) products
-- - products (1) ---> (N) sales_items
-- - customers (1) ---> (N) sales
-- - xusers (1) ---> (N) sales
-- - xusers (1) ---> (N) stock_movements
-- - sales (1) ---> (N) sales_items
--
-- CATATAN PENTING:
-- - Pastikan database 'penjualan' sudah ada
-- - Pastikan tabel 'xusers' sudah ada (dari sistem sebelumnya)
-- - Data user_id foreign key mengacu ke tabel xusers (diasumsikan sudah ada)
-- - Semua tabel menggunakan InnoDB engine dengan utf8mb4 charset
--
-- ========================================================================


-- ========================================================================
-- 8. TABEL XACCESS_REQUEST (Permintaan Akses User)
-- ========================================================================
CREATE TABLE IF NOT EXISTS `xaccess_request` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `requester_id` bigint(20) NOT NULL COMMENT 'ID user yang mengajukan permintaan',
  `approver_id` bigint(20) NOT NULL COMMENT 'ID user yang menyetujui/menolak',
  `module` varchar(50) NOT NULL COMMENT 'contoh: pembelian',
  `action` varchar(30) NOT NULL COMMENT 'contoh: edit',
  `object_id` bigint(20) NOT NULL COMMENT 'ID data, misal id pembelian',
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `approved_until` datetime DEFAULT NULL COMMENT 'batas waktu akses',
  `reason` text COMMENT 'alasan permintaan',
  `requested_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `approved_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_xaccess_requester` (`requester_id`),
  KEY `idx_xaccess_approver` (`approver_id`),
  KEY `idx_xaccess_module` (`module`),
  KEY `idx_xaccess_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================================
-- 9. TABEL XACTIVITY_LOG (Log Aktivitas User)
-- ========================================================================
CREATE TABLE IF NOT EXISTS `xactivity_log` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `module` varchar(50) NOT NULL,
  `action` varchar(30) NOT NULL,
  `object_id` bigint(20) DEFAULT NULL,
  `description` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_xactivity_user` (`user_id`),
  KEY `idx_xactivity_module` (`module`),
  KEY `idx_xactivity_action` (`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================================
-- 10. TABEL XUSER_PROFILE (Profil User)
-- ========================================================================
CREATE TABLE IF NOT EXISTS `xuser_profile` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `template_id` char(6) NOT NULL DEFAULT '',
  `value` varchar(255) DEFAULT NULL,
  `create_by` bigint(20) DEFAULT NULL,
  `update_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_xuser_profile_user` (`user_id`),
  KEY `idx_xuser_profile_template` (`template_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================================
