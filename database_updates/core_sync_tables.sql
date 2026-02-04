-- ===========================================
-- Core Integration Sync Tables
-- Created: 2026-02-02
-- Purpose: Cache Core 1 data for unified view
-- ===========================================

-- Table to cache synced products from Core 1
CREATE TABLE IF NOT EXISTS `tbl_synced_products` (
    `sync_id` INT AUTO_INCREMENT PRIMARY KEY,
    `source_core` VARCHAR(10) NOT NULL DEFAULT 'core1',
    `source_id` INT NOT NULL COMMENT 'Product ID from source core',
    `p_name` VARCHAR(255) NOT NULL,
    `p_old_price` DECIMAL(12,2) DEFAULT 0.00,
    `p_current_price` DECIMAL(12,2) DEFAULT 0.00,
    `p_qty` INT DEFAULT 0,
    `p_featured_photo` VARCHAR(255) DEFAULT '',
    `p_description` TEXT,
    `p_status` VARCHAR(20) DEFAULT 'published',
    `category_name` VARCHAR(100) DEFAULT '',
    `seller_name` VARCHAR(100) DEFAULT '',
    `synced_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_source_product` (`source_core`, `source_id`),
    INDEX `idx_source` (`source_core`),
    INDEX `idx_synced_at` (`synced_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table to cache synced orders from Core 1
CREATE TABLE IF NOT EXISTS `tbl_synced_orders` (
    `sync_id` INT AUTO_INCREMENT PRIMARY KEY,
    `source_core` VARCHAR(10) NOT NULL DEFAULT 'core1',
    `source_id` INT NOT NULL COMMENT 'Order ID from source core',
    `customer_id` INT DEFAULT NULL,
    `customer_name` VARCHAR(255) DEFAULT '',
    `paid_amount` DECIMAL(12,2) DEFAULT 0.00,
    `order_status` VARCHAR(50) DEFAULT 'pending',
    `payment_method` VARCHAR(50) DEFAULT '',
    `order_date` DATETIME,
    `synced_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_source_order` (`source_core`, `source_id`),
    INDEX `idx_source` (`source_core`),
    INDEX `idx_order_status` (`order_status`),
    INDEX `idx_synced_at` (`synced_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table to cache synced customers from Core 1
CREATE TABLE IF NOT EXISTS `tbl_synced_customers` (
    `sync_id` INT AUTO_INCREMENT PRIMARY KEY,
    `source_core` VARCHAR(10) NOT NULL DEFAULT 'core1',
    `source_id` INT NOT NULL COMMENT 'Customer ID from source core',
    `cust_name` VARCHAR(255) DEFAULT '',
    `cust_email` VARCHAR(255) DEFAULT '',
    `cust_phone` VARCHAR(50) DEFAULT '',
    `cust_status` VARCHAR(20) DEFAULT 'active',
    `cust_datetime` DATETIME,
    `synced_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_source_customer` (`source_core`, `source_id`),
    INDEX `idx_source` (`source_core`),
    INDEX `idx_synced_at` (`synced_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table to track sync operations status
CREATE TABLE IF NOT EXISTS `tbl_sync_status` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `sync_type` VARCHAR(50) NOT NULL COMMENT 'products, orders, customers',
    `source_core` VARCHAR(10) NOT NULL DEFAULT 'core1',
    `last_sync` DATETIME,
    `status` VARCHAR(20) DEFAULT 'idle' COMMENT 'idle, running, success, error',
    `records_synced` INT DEFAULT 0,
    `total_records` INT DEFAULT 0,
    `error_message` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_sync_type` (`sync_type`, `source_core`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default sync status records
INSERT INTO `tbl_sync_status` (`sync_type`, `source_core`, `status`) VALUES 
    ('products', 'core1', 'idle'),
    ('orders', 'core1', 'idle'),
    ('customers', 'core1', 'idle')
ON DUPLICATE KEY UPDATE `updated_at` = CURRENT_TIMESTAMP;
