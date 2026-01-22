/*
SQLyog Ultimate v11.11 (64 bit)
MySQL - 5.7.33 : Database - penjualan
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`penjualan` /*!40100 DEFAULT CHARACTER SET latin1 */;

USE `penjualan`;

/*Table structure for table `categories` */

DROP TABLE IF EXISTS `categories`;

CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

/*Data for the table `categories` */

insert  into `categories`(`id`,`name`,`description`,`created_at`,`updated_at`) values (1,'Kecantikan Dan Kesehatan','Sabun Organik','2026-01-22 23:56:10','2026-01-22 23:56:17');

/*Table structure for table `customers` */

DROP TABLE IF EXISTS `customers`;

CREATE TABLE `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `city` varchar(50) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `type` enum('retail','wholesale') DEFAULT 'retail',
  `credit_limit` decimal(12,2) DEFAULT '0.00',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

/*Data for the table `customers` */

insert  into `customers`(`id`,`code`,`name`,`email`,`phone`,`address`,`city`,`postal_code`,`type`,`credit_limit`,`status`,`created_at`,`updated_at`) values (1,'C01','Tiara','tiara@gmail.com','083124445655','Sawahan','Padang','25223','retail',0.00,'active','2026-01-22 23:58:02','2026-01-22 23:58:08');

/*Table structure for table `inventory` */

DROP TABLE IF EXISTS `inventory`;

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `warehouse_location` varchar(50) DEFAULT 'GUDANG-UTAMA',
  `quantity_on_hand` int(11) NOT NULL DEFAULT '0',
  `quantity_reserved` int(11) NOT NULL DEFAULT '0',
  `quantity_available` int(11) GENERATED ALWAYS AS ((`quantity_on_hand` - `quantity_reserved`)) STORED,
  `reorder_level` int(11) DEFAULT '10',
  `reorder_quantity` int(11) DEFAULT '50',
  `last_stock_check` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_inventory_product_warehouse` (`product_id`,`warehouse_location`),
  KEY `idx_inventory_location` (`warehouse_location`),
  CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/*Data for the table `inventory` */

/*Table structure for table `inventory_adjustments` */

DROP TABLE IF EXISTS `inventory_adjustments`;

CREATE TABLE `inventory_adjustments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `adjustment_number` varchar(50) NOT NULL,
  `product_id` int(11) NOT NULL,
  `adjustment_type` enum('increase','decrease','correction') NOT NULL,
  `quantity_before` int(11) NOT NULL,
  `quantity_adjusted` int(11) NOT NULL,
  `quantity_after` int(11) NOT NULL,
  `reason` text,
  `adjusted_by` int(11) NOT NULL,
  `adjusted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `adjustment_number` (`adjustment_number`),
  KEY `idx_adjustment_number` (`adjustment_number`),
  KEY `idx_adjustment_product` (`product_id`),
  KEY `idx_adjustment_type` (`adjustment_type`),
  CONSTRAINT `inventory_adjustments_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/*Data for the table `inventory_adjustments` */

/*Table structure for table `products` */

DROP TABLE IF EXISTS `products`;

CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT '0',
  `min_stock` int(11) DEFAULT '5',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

/*Data for the table `products` */

insert  into `products`(`id`,`category_id`,`code`,`name`,`description`,`price`,`cost`,`stock`,`min_stock`,`status`,`created_at`,`updated_at`) values (1,1,'PRD-00001','Sabun Batok Kelapa','Organik',7000.00,5000.00,200,10,'active','2026-01-23 00:01:31','2026-01-23 00:06:02');

/*Table structure for table `purchase_items` */

DROP TABLE IF EXISTS `purchase_items`;

CREATE TABLE `purchase_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `purchase_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_cost` decimal(10,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_purchase_items_purchase` (`purchase_id`),
  KEY `idx_purchase_items_product` (`product_id`),
  CONSTRAINT `purchase_items_ibfk_1` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

/*Data for the table `purchase_items` */

insert  into `purchase_items`(`id`,`purchase_id`,`product_id`,`quantity`,`unit_cost`,`subtotal`,`created_at`) values (1,1,1,1,5000.00,5000.00,'2026-01-23 00:05:33');

/*Table structure for table `purchases` */

DROP TABLE IF EXISTS `purchases`;

CREATE TABLE `purchases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `purchase_number` varchar(50) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `purchase_date` date NOT NULL,
  `total_items` int(11) NOT NULL DEFAULT '0',
  `subtotal` decimal(12,2) NOT NULL,
  `discount` decimal(12,2) DEFAULT '0.00',
  `tax` decimal(12,2) DEFAULT '0.00',
  `total_amount` decimal(12,2) NOT NULL,
  `payment_status` enum('unpaid','partial','paid') DEFAULT 'unpaid',
  `status` enum('draft','ordered','received','cancelled') DEFAULT 'draft',
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchase_number` (`purchase_number`),
  KEY `idx_purchase_number` (`purchase_number`),
  KEY `idx_purchase_supplier` (`supplier_id`),
  KEY `idx_purchase_date` (`purchase_date`),
  KEY `idx_purchase_status` (`status`),
  CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

/*Data for the table `purchases` */

insert  into `purchases`(`id`,`purchase_number`,`supplier_id`,`user_id`,`purchase_date`,`total_items`,`subtotal`,`discount`,`tax`,`total_amount`,`payment_status`,`status`,`notes`,`created_at`,`updated_at`) values (1,'PO-20260122-0001',1,1,'2026-01-22',1,5000.00,0.00,0.00,5000.00,'unpaid','received','Oke','2026-01-23 00:05:33','2026-01-23 00:05:33');

/*Table structure for table `sales` */

DROP TABLE IF EXISTS `sales`;

CREATE TABLE `sales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(50) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `sale_date` date NOT NULL,
  `total_items` int(11) NOT NULL DEFAULT '0',
  `subtotal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(12,2) DEFAULT '0.00',
  `tax` decimal(12,2) DEFAULT '0.00',
  `total_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `payment_method` enum('cash','credit','bank_transfer','check') DEFAULT 'cash',
  `status` enum('draft','completed','cancelled') DEFAULT 'draft',
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_invoice` (`invoice_number`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

/*Data for the table `sales` */

insert  into `sales`(`id`,`invoice_number`,`customer_id`,`user_id`,`sale_date`,`total_items`,`subtotal`,`discount`,`tax`,`total_amount`,`payment_method`,`status`,`notes`,`created_at`,`updated_at`) values (1,'INV-20260122-0001',1,1,'2026-01-22',1,7000.00,0.00,0.00,7000.00,'credit','completed','Oke','2026-01-23 00:06:02','2026-01-23 00:06:02');

/*Table structure for table `sales_items` */

DROP TABLE IF EXISTS `sales_items`;

CREATE TABLE `sales_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sales_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `discount_per_item` decimal(12,2) DEFAULT '0.00',
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_sales_id` (`sales_id`),
  KEY `idx_product_id` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

/*Data for the table `sales_items` */

insert  into `sales_items`(`id`,`sales_id`,`product_id`,`quantity`,`unit_price`,`discount_per_item`,`subtotal`,`created_at`) values (1,2,1,1,2000000.00,0.00,2000000.00,'2026-01-16 11:08:05'),(2,3,1,1,2000000.00,0.00,2000000.00,'2026-01-16 11:13:28'),(3,4,5,1,30000.00,0.00,30000.00,'2026-01-19 16:47:28'),(4,1,1,1,7000.00,0.00,7000.00,'2026-01-23 00:06:02');

/*Table structure for table `suppliers` */

DROP TABLE IF EXISTS `suppliers`;

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `city` varchar(50) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_supplier_code` (`code`),
  KEY `idx_supplier_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

/*Data for the table `suppliers` */

insert  into `suppliers`(`id`,`code`,`name`,`contact_person`,`email`,`phone`,`address`,`city`,`postal_code`,`status`,`created_at`,`updated_at`) values (1,'01','Pt. Kelapa Sumatra','082344443677','sumatra@gmail.com','083467778777','Sutomo','Padang','23332','active','2026-01-23 00:04:01','2026-01-23 00:04:04');

/*Table structure for table `xaccess_request` */

DROP TABLE IF EXISTS `xaccess_request`;

CREATE TABLE `xaccess_request` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `requester_id` bigint(20) NOT NULL,
  `approver_id` bigint(20) NOT NULL,
  `module` varchar(50) NOT NULL COMMENT 'contoh: pembelian',
  `action` varchar(30) NOT NULL COMMENT 'contoh: edit',
  `object_id` bigint(20) DEFAULT NULL COMMENT 'ID data, misal id pembelian',
  `status` enum('pending','approved','rejected','expired') DEFAULT 'pending',
  `approved_until` datetime DEFAULT NULL COMMENT 'batas waktu akses',
  `reason` text,
  `requested_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `approved_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_requester` (`requester_id`),
  KEY `idx_approver` (`approver_id`),
  KEY `idx_module_action` (`module`,`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/*Data for the table `xaccess_request` */

/*Table structure for table `xactivity_log` */

DROP TABLE IF EXISTS `xactivity_log`;

CREATE TABLE `xactivity_log` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `module` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `action` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `object_id` bigint(20) DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `xactivity_log` */

insert  into `xactivity_log`(`id`,`user_id`,`module`,`action`,`object_id`,`description`,`ip_address`,`created_at`) values (1,1,'produk','create',5,'Tambah produk: HP','::1','2026-01-19 08:48:38'),(2,1,'produk','update',5,'Update produk: HP','::1','2026-01-19 08:49:11'),(3,1,'produk','delete',5,'Hapus produk (soft delete): HP','::1','2026-01-22 16:16:53'),(4,1,'produk','delete',5,'Hapus produk (soft delete): HP','::1','2026-01-22 16:17:08'),(5,1,'produk','update',5,'Update produk: HP','::1','2026-01-22 16:17:18'),(6,1,'produk','update',5,'Update produk: HP','::1','2026-01-22 16:17:32'),(7,1,'produk','delete',5,'Hapus produk (soft delete): HP','::1','2026-01-22 16:17:45'),(8,1,'produk','delete',5,'Hapus produk (soft delete): HP','::1','2026-01-22 16:21:25'),(9,1,'produk','update',5,'Update produk: HP','::1','2026-01-22 16:21:37'),(10,1,'produk','delete',5,'Hapus produk (soft delete): HP','::1','2026-01-22 16:21:45'),(11,1,'produk','update',5,'Update produk: HP','::1','2026-01-22 16:25:37'),(12,1,'produk','update',5,'Update produk: HP','::1','2026-01-22 16:25:59'),(13,1,'produk','create',6,'Tambah produk: AC','::1','2026-01-22 16:26:55'),(14,1,'produk','create',1,'Tambah produk: Sabun Batok Kelapa','::1','2026-01-22 17:01:31');

/*Table structure for table `xuser_profile` */

DROP TABLE IF EXISTS `xuser_profile`;

CREATE TABLE `xuser_profile` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `template_id` char(6) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `create_by` bigint(20) DEFAULT NULL,
  `update_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `xuser_profile` */

/*Table structure for table `xusers` */

DROP TABLE IF EXISTS `xusers`;

CREATE TABLE `xusers` (
  `xid` int(11) NOT NULL AUTO_INCREMENT,
  `xusername` varchar(100) NOT NULL,
  `xpassword` varchar(255) NOT NULL,
  `xname` varchar(100) NOT NULL,
  `xemail` varchar(100) DEFAULT NULL,
  `xisactive` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`xid`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

/*Data for the table `xusers` */

insert  into `xusers`(`xid`,`xusername`,`xpassword`,`xname`,`xemail`,`xisactive`,`created_at`) values (1,'admin','$2y$10$0WjRRLTcWLEP9da9p0aRpew.psg.fvohTav.sS745r/SKCrJqD1Om','Administrator','admin@example.com',1,'2026-01-15 22:23:14');

/*Table structure for table `xusers_log` */

DROP TABLE IF EXISTS `xusers_log`;

CREATE TABLE `xusers_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `userid` int(11) NOT NULL,
  `sessionid` varchar(255) NOT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `user_agent` text,
  `login_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `logout_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(1) DEFAULT '1' COMMENT '1=aktif, 0=logout',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4;

/*Data for the table `xusers_log` */

insert  into `xusers_log`(`id`,`userid`,`sessionid`,`ip_address`,`user_agent`,`login_at`,`logout_at`,`status`) values (2,1,'cdb65642b61e4c5d5d270ce825cf05aa','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:146.0) Gecko/20100101 Firefox/146.0','2026-01-15 15:39:39','2026-01-22 16:15:36',0),(3,1,'cdb65642b61e4c5d5d270ce825cf05aa','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:146.0) Gecko/20100101 Firefox/146.0','2026-01-16 02:57:28','2026-01-22 16:15:36',0),(4,1,'cdb65642b61e4c5d5d270ce825cf05aa','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:146.0) Gecko/20100101 Firefox/146.0','2026-01-16 07:46:09','2026-01-22 16:15:36',0),(5,1,'cdb65642b61e4c5d5d270ce825cf05aa','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:146.0) Gecko/20100101 Firefox/146.0','2026-01-18 13:25:18','2026-01-22 16:15:36',0),(6,1,'cdb65642b61e4c5d5d270ce825cf05aa','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:146.0) Gecko/20100101 Firefox/146.0','2026-01-18 13:27:42','2026-01-22 16:15:36',0),(7,1,'cdb65642b61e4c5d5d270ce825cf05aa','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:146.0) Gecko/20100101 Firefox/146.0','2026-01-18 13:37:26','2026-01-22 16:15:36',0),(8,1,'cdb65642b61e4c5d5d270ce825cf05aa','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:146.0) Gecko/20100101 Firefox/146.0','2026-01-18 13:48:57','2026-01-22 16:15:36',0),(9,1,'cdb65642b61e4c5d5d270ce825cf05aa','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:146.0) Gecko/20100101 Firefox/146.0','2026-01-19 08:28:51','2026-01-22 16:15:36',0),(10,1,'cdb65642b61e4c5d5d270ce825cf05aa','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:146.0) Gecko/20100101 Firefox/146.0','2026-01-19 12:51:25','2026-01-22 16:15:36',0),(11,1,'cdb65642b61e4c5d5d270ce825cf05aa','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:146.0) Gecko/20100101 Firefox/146.0','2026-01-22 16:12:06','2026-01-22 16:15:36',0),(12,1,'cdb65642b61e4c5d5d270ce825cf05aa','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:146.0) Gecko/20100101 Firefox/146.0','2026-01-22 16:16:36',NULL,1);

/*Table structure for table `xusers_template` */

DROP TABLE IF EXISTS `xusers_template`;

CREATE TABLE `xusers_template` (
  `id` char(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section` char(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `default` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `xusers_template` */

insert  into `xusers_template`(`id`,`section`,`description`,`default`) values ('NOTIF_','notifications','Email Notifications','1'),('UI_001','interface','Theme Mode','light'),('UI_002','interface','Sidebar Position','left'),('UI_003','interface','Font Size','medium'),('UI_004','interface','Language','id');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
