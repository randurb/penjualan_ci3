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
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4;

/*Data for the table `categories` */

insert  into `categories`(`id`,`name`,`description`,`created_at`,`updated_at`) values (1,'Elektronik','Produk elektronik dan gadget','2026-01-15 11:16:38','2026-01-15 11:16:38'),(2,'Fashion','Pakaian dan aksesori fashion','2026-01-15 11:16:38','2026-01-15 11:16:38'),(3,'Makanan','Produk makanan dan minuman','2026-01-15 11:16:38','2026-01-15 11:16:38'),(4,'Peralatan Rumah Tangga','Peralatan dan perlengkapan rumah','2026-01-15 11:16:38','2026-01-15 11:16:38'),(5,'Kesehatan','Produk kesehatan dan kecantikan','2026-01-15 11:16:38','2026-01-15 11:16:38'),(6,'Elektronik','Produk elektronik dan gadget','2026-01-15 11:22:41','2026-01-15 11:22:41'),(7,'Fashion','Pakaian dan aksesori fashion','2026-01-15 11:22:41','2026-01-15 11:22:41'),(8,'Makanan','Produk makanan dan minuman','2026-01-15 11:22:41','2026-01-15 11:22:41'),(9,'Peralatan Rumah Tangga','Peralatan dan perlengkapan rumah','2026-01-15 11:22:41','2026-01-15 11:22:41'),(10,'Kesehatan','Produk kesehatan dan kecantikan','2026-01-15 11:22:41','2026-01-15 11:22:41'),(11,'Elektronik','Produk elektronik dan gadget','2026-01-15 11:25:09','2026-01-15 11:25:09'),(12,'Fashion','Pakaian dan aksesori fashion','2026-01-15 11:25:09','2026-01-15 11:25:09'),(13,'Makanan','Produk makanan dan minuman','2026-01-15 11:25:09','2026-01-15 11:25:09'),(14,'Peralatan Rumah Tangga','Peralatan dan perlengkapan rumah','2026-01-15 11:25:09','2026-01-15 11:25:09'),(15,'Kesehatan','Produk kesehatan dan kecantikan','2026-01-15 11:25:09','2026-01-15 11:25:09'),(16,'Elektronik','Produk elektronik dan gadget','2026-01-15 11:28:08','2026-01-15 11:28:08'),(17,'Fashion','Pakaian dan aksesori fashion','2026-01-15 11:28:08','2026-01-15 11:28:08'),(18,'Makanan','Produk makanan dan minuman','2026-01-15 11:28:08','2026-01-15 11:28:08'),(19,'Peralatan Rumah Tangga','Peralatan dan perlengkapan rumah','2026-01-15 11:28:08','2026-01-15 11:28:08'),(20,'Kesehatan','Produk kesehatan dan kecantikan','2026-01-15 11:28:08','2026-01-15 11:28:08');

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

/*Data for the table `customers` */

insert  into `customers`(`id`,`code`,`name`,`email`,`phone`,`address`,`city`,`postal_code`,`type`,`credit_limit`,`status`,`created_at`,`updated_at`) values (1,'CST-00001','Randu','randu@gmail.com','081234567890','Jl. Merdeka No. 10','Padang','12110','retail',5000000.00,'active','2026-01-15 11:16:41','2026-01-16 11:17:22');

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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4;

/*Data for the table `inventory` */

insert  into `inventory`(`id`,`product_id`,`warehouse_location`,`quantity_on_hand`,`quantity_reserved`,`quantity_available`,`reorder_level`,`reorder_quantity`,`last_stock_check`,`created_at`,`updated_at`) values (1,1,'GUDANG-UTAMA',49,0,49,10,20,NULL,'2026-01-16 10:41:05','2026-01-16 11:13:28'),(3,3,'GUDANG-UTAMA',100,0,100,20,50,NULL,'2026-01-16 10:41:05','2026-01-16 10:41:05'),(4,4,'GUDANG-UTAMA',200,0,200,50,100,NULL,'2026-01-16 10:41:05','2026-01-16 10:41:05');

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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

/*Data for the table `products` */

insert  into `products`(`id`,`category_id`,`code`,`name`,`description`,`price`,`cost`,`stock`,`min_stock`,`status`,`created_at`,`updated_at`) values (1,1,'PRD-00001','Smartphone Samsung A12','Smartphone dengan layar 6.5 inch',2000000.00,1500000.00,48,10,'active','2026-01-15 11:16:41','2026-01-16 11:13:28'),(3,2,'PRD-00003','Baju Pria Kaos','Kaos pria 100% cotton',150000.00,75000.00,100,20,'inactive','2026-01-15 11:16:41','2026-01-16 11:25:55'),(4,3,'PRD-00004','Mie Instan Box Besar','Mie instan isi 40 pack',120000.00,60000.00,200,50,'inactive','2026-01-15 11:16:41','2026-01-16 11:25:06');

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

/*Data for the table `purchase_items` */

insert  into `purchase_items`(`id`,`purchase_id`,`product_id`,`quantity`,`unit_cost`,`subtotal`,`created_at`) values (1,1,1,10,1500000.00,15000000.00,'2026-01-16 10:40:42'),(2,2,3,50,75000.00,3750000.00,'2026-01-16 10:40:42'),(3,3,4,100,60000.00,6000000.00,'2026-01-16 10:40:42');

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

/*Data for the table `purchases` */

insert  into `purchases`(`id`,`purchase_number`,`supplier_id`,`user_id`,`purchase_date`,`total_items`,`subtotal`,`discount`,`tax`,`total_amount`,`payment_status`,`status`,`notes`,`created_at`,`updated_at`) values (1,'PO-20260115-0001',1,1,'2026-01-15',10,15000000.00,0.00,0.00,15000000.00,'paid','received','Pembelian smartphone','2026-01-16 10:40:21','2026-01-16 10:40:21'),(2,'PO-20260114-0001',2,1,'2026-01-14',50,3750000.00,0.00,0.00,3750000.00,'paid','received','Pembelian kaos','2026-01-16 10:40:21','2026-01-16 10:40:21'),(3,'PO-20260113-0001',3,1,'2026-01-13',100,6000000.00,0.00,0.00,6000000.00,'unpaid','ordered','Pembelian mie instan','2026-01-16 10:40:21','2026-01-16 10:40:21'),(4,'PO-20260116-0001',1,1,'2026-01-16',0,0.00,0.00,0.00,0.00,'unpaid','draft','mantap','2026-01-16 10:56:02','2026-01-16 10:56:02'),(5,'PO-20260116-0002',3,1,'2026-01-16',0,0.00,0.00,0.00,0.00,'unpaid','draft','okeee','2026-01-16 10:56:39','2026-01-16 10:56:39');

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

/*Data for the table `sales` */

insert  into `sales`(`id`,`invoice_number`,`customer_id`,`user_id`,`sale_date`,`total_items`,`subtotal`,`discount`,`tax`,`total_amount`,`payment_method`,`status`,`notes`,`created_at`,`updated_at`) values (1,'INV-20260116-0001',1,1,'2026-01-16',0,0.00,0.00,0.00,0.00,'cash','draft','oke','2026-01-16 10:59:45','2026-01-16 10:59:45'),(2,'INV-20260116-0002',1,1,'2026-01-16',1,2000000.00,0.00,0.00,2000000.00,'bank_transfer','completed','','2026-01-16 11:08:04','2026-01-16 11:08:04'),(3,'INV-20260116-0003',1,1,'2026-01-16',1,2000000.00,0.00,0.00,2000000.00,'bank_transfer','completed','oke','2026-01-16 11:13:28','2026-01-16 11:13:28');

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;

/*Data for the table `sales_items` */

insert  into `sales_items`(`id`,`sales_id`,`product_id`,`quantity`,`unit_price`,`discount_per_item`,`subtotal`,`created_at`) values (1,2,1,1,2000000.00,0.00,2000000.00,'2026-01-16 11:08:05'),(2,3,1,1,2000000.00,0.00,2000000.00,'2026-01-16 11:13:28');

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

/*Data for the table `suppliers` */

insert  into `suppliers`(`id`,`code`,`name`,`contact_person`,`email`,`phone`,`address`,`city`,`postal_code`,`status`,`created_at`,`updated_at`) values (1,'SUP-00001','PT Elektronik Jaya','Budi Santoso','budi@elektronikjaya.com','021-5551234','Jl. Industri No. 10','Jakarta',NULL,'active','2026-01-16 10:40:01','2026-01-16 10:40:01'),(2,'SUP-00002','CV Textile Indonesia','Siti Rahayu','siti@textileindonesia.com','022-5552345','Jl. Tekstil No. 20','Bandung',NULL,'active','2026-01-16 10:40:01','2026-01-16 10:40:01'),(3,'SUP-00003','PT Food Supply','Ahmad Wijaya','ahmad@foodsupply.com','031-5553456','Jl. Makanan No. 30','Surabaya',NULL,'active','2026-01-16 10:40:01','2026-01-16 10:40:01');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `xactivity_log` */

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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

/*Data for the table `xusers_log` */

insert  into `xusers_log`(`id`,`userid`,`sessionid`,`ip_address`,`user_agent`,`login_at`,`logout_at`,`status`) values (2,1,'cdb65642b61e4c5d5d270ce825cf05aa','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:146.0) Gecko/20100101 Firefox/146.0','2026-01-15 15:39:39','2026-01-16 07:39:00',0),(3,1,'cdb65642b61e4c5d5d270ce825cf05aa','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:146.0) Gecko/20100101 Firefox/146.0','2026-01-16 02:57:28','2026-01-16 07:39:00',0),(4,1,'cdb65642b61e4c5d5d270ce825cf05aa','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:146.0) Gecko/20100101 Firefox/146.0','2026-01-16 07:46:09',NULL,1);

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

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
