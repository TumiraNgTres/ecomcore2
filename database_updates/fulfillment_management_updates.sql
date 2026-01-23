-- SQL Script for Fulfillment Management System Updates
-- Execute this script in your MySQL database (ecommerceweb)
-- Date: 2026-01-22

-- 1. Create tbl_shipping_channels table for available shipping providers
CREATE TABLE IF NOT EXISTS `tbl_shipping_channels` (
  `channel_id` int(11) NOT NULL AUTO_INCREMENT,
  `channel_name` varchar(100) NOT NULL,
  `channel_code` varchar(50) NOT NULL,
  `channel_logo` varchar(255) DEFAULT NULL,
  `channel_tracking_url` varchar(500) DEFAULT NULL COMMENT 'URL pattern for tracking, use {tracking_number} placeholder',
  `channel_description` text,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`channel_id`),
  UNIQUE KEY `channel_code` (`channel_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Create tbl_seller_shipping_settings table for seller DTS and shipping preferences
CREATE TABLE IF NOT EXISTS `tbl_seller_shipping_settings` (
  `setting_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `days_to_ship` int(11) NOT NULL DEFAULT '3' COMMENT 'Default days to ship orders',
  `extended_dts_enabled` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Allow extended DTS for certain products',
  `extended_dts_days` int(11) DEFAULT '7' COMMENT 'Extended DTS days if enabled',
  `auto_cancel_enabled` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Enable auto-cancellation for late shipments',
  `auto_cancel_days` int(11) NOT NULL DEFAULT '7' COMMENT 'Days after DTS deadline to auto-cancel',
  `grace_period_hours` int(11) NOT NULL DEFAULT '24' COMMENT 'Grace period in hours after deadline',
  `late_shipment_penalty_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `default_shipping_channel_id` int(11) DEFAULT NULL,
  `edt_metro_manila` int(11) DEFAULT '3' COMMENT 'EDT for Metro Manila in days',
  `edt_luzon` int(11) DEFAULT '5' COMMENT 'EDT for Luzon in days',
  `edt_visayas` int(11) DEFAULT '7' COMMENT 'EDT for Visayas in days',
  `edt_mindanao` int(11) DEFAULT '7' COMMENT 'EDT for Mindanao in days',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_id`),
  UNIQUE KEY `seller_id` (`seller_id`),
  KEY `fk_shipping_settings_channel` (`default_shipping_channel_id`),
  CONSTRAINT `fk_shipping_settings_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Create tbl_seller_shipping_channels for seller-enabled shipping channels
CREATE TABLE IF NOT EXISTS `tbl_seller_shipping_channels` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `channel_id` int(11) NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `custom_rate` decimal(10,2) DEFAULT NULL COMMENT 'Custom shipping rate, NULL uses default',
  `priority` int(11) NOT NULL DEFAULT '0' COMMENT 'Display priority, lower = higher priority',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `seller_channel_unique` (`seller_id`, `channel_id`),
  KEY `fk_seller_channel_channel` (`channel_id`),
  CONSTRAINT `fk_seller_channel_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_seller_channel_channel` FOREIGN KEY (`channel_id`) REFERENCES `tbl_shipping_channels`(`channel_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Create tbl_order_shipping for AWB tracking and shipping details per order
CREATE TABLE IF NOT EXISTS `tbl_order_shipping` (
  `shipping_id` int(11) NOT NULL AUTO_INCREMENT,
  `payment_id` varchar(255) NOT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `shipping_channel_id` int(11) DEFAULT NULL,
  `awb_number` varchar(100) DEFAULT NULL COMMENT 'Air Waybill / Tracking Number',
  `fulfillment_status` varchar(50) NOT NULL DEFAULT 'pending' COMMENT 'pending, processing, packed, shipped, in_transit, out_for_delivery, delivered, failed_delivery, returned',
  `packed_at` datetime DEFAULT NULL,
  `shipped_at` datetime DEFAULT NULL,
  `in_transit_at` datetime DEFAULT NULL,
  `out_for_delivery_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `ship_by_date` datetime DEFAULT NULL COMMENT 'Deadline to ship based on DTS',
  `estimated_delivery_date` date DEFAULT NULL,
  `actual_delivery_date` date DEFAULT NULL,
  `is_late_shipment` tinyint(1) NOT NULL DEFAULT '0',
  `shipping_notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`shipping_id`),
  KEY `payment_id` (`payment_id`),
  KEY `seller_id` (`seller_id`),
  KEY `shipping_channel_id` (`shipping_channel_id`),
  KEY `fulfillment_status` (`fulfillment_status`),
  KEY `awb_number` (`awb_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Create tbl_fulfillment_log for audit trail of fulfillment actions
CREATE TABLE IF NOT EXISTS `tbl_fulfillment_log` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `payment_id` varchar(255) NOT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL COMMENT 'status_change, awb_added, shipped, delivered, etc.',
  `old_status` varchar(50) DEFAULT NULL,
  `new_status` varchar(50) DEFAULT NULL,
  `notes` text,
  `performed_by` varchar(50) DEFAULT NULL COMMENT 'seller, admin, system',
  `performed_by_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`log_id`),
  KEY `payment_id` (`payment_id`),
  KEY `seller_id` (`seller_id`),
  KEY `action` (`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Insert default shipping channels (Philippines couriers)
INSERT INTO `tbl_shipping_channels` (`channel_name`, `channel_code`, `channel_tracking_url`, `channel_description`, `is_active`) VALUES
('J&T Express', 'jt_express', 'https://www.jtexpress.ph/track?billcode={tracking_number}', 'Fast and reliable delivery service across the Philippines', 1),
('JRS Express', 'jrs_express', 'https://www.jrs-express.com/tracking?waybill={tracking_number}', 'Nationwide door-to-door delivery service', 1),
('LBC Express', 'lbc_express', 'https://www.lbcexpress.com/track?tracking_no={tracking_number}', 'Trusted logistics and shipping company', 1),
('Flash Express', 'flash_express', 'https://www.flashexpress.ph/fle/tracking?tracking={tracking_number}', 'Affordable and fast delivery solution', 1),
('Ninja Van', 'ninja_van', 'https://www.ninjavan.co/en-ph/tracking?id={tracking_number}', 'Tech-enabled express logistics company', 1),
('Grab Express', 'grab_express', 'https://www.grab.com/ph/express/', 'Same-day delivery service', 1),
('Lalamove', 'lalamove', 'https://www.lalamove.com/', 'On-demand delivery for any item', 1),
('2GO Express', '2go_express', 'https://supplychain.2go.com.ph/tracking?waybill={tracking_number}', 'Sea and land cargo shipping', 1),
('Entrego', 'entrego', 'https://www.entrego.com.ph/tracking?ref={tracking_number}', 'E-commerce logistics provider', 1),
('Shopee Express', 'shopee_express', NULL, 'Shopee integrated shipping (for reference)', 0),
('Seller Own Fleet', 'own_fleet', NULL, 'Seller manages their own delivery', 1)
ON DUPLICATE KEY UPDATE channel_name = VALUES(channel_name);

-- 7. Add fulfillment-related columns to tbl_payment if they don't exist
-- Check and add fulfillment_status column
SET @dbname = DATABASE();
SET @tablename = 'tbl_payment';

-- Add fulfillment_status column
SET @columnname = 'fulfillment_status';
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = @columnname) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE `', @tablename, '` ADD COLUMN `', @columnname, '` VARCHAR(50) DEFAULT "pending" COMMENT "pending, processing, packed, shipped, delivered" AFTER `delivery_status`')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add ship_by_date column
SET @columnname = 'ship_by_date';
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = @columnname) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE `', @tablename, '` ADD COLUMN `', @columnname, '` DATETIME DEFAULT NULL COMMENT "Deadline to ship based on DTS" AFTER `fulfillment_status`')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add awb_number column
SET @columnname = 'awb_number';
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = @columnname) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE `', @tablename, '` ADD COLUMN `', @columnname, '` VARCHAR(100) DEFAULT NULL COMMENT "Air Waybill / Tracking Number" AFTER `ship_by_date`')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add shipping_channel_id column
SET @columnname = 'shipping_channel_id';
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = @columnname) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE `', @tablename, '` ADD COLUMN `', @columnname, '` INT(11) DEFAULT NULL AFTER `awb_number`')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add estimated_delivery_date column
SET @columnname = 'estimated_delivery_date';
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = @columnname) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE `', @tablename, '` ADD COLUMN `', @columnname, '` DATE DEFAULT NULL AFTER `shipping_channel_id`')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add is_late_shipment column
SET @columnname = 'is_late_shipment';
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = @columnname) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE `', @tablename, '` ADD COLUMN `', @columnname, '` TINYINT(1) DEFAULT 0 AFTER `estimated_delivery_date`')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- 8. Add index for performance
CREATE INDEX IF NOT EXISTS idx_payment_fulfillment ON tbl_payment(fulfillment_status);
CREATE INDEX IF NOT EXISTS idx_payment_ship_by ON tbl_payment(ship_by_date);
