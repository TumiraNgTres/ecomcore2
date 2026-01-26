-- Rating & Review System Database Updates
-- Run this SQL to add seller reviews and review summaries tables

-- Table for seller reviews (customers rating sellers)
CREATE TABLE IF NOT EXISTS `tbl_seller_reviews` (
    `review_id` INT AUTO_INCREMENT PRIMARY KEY,
    `seller_id` INT NOT NULL,
    `cust_id` INT NOT NULL,
    `order_id` INT NULL,
    `rating` TINYINT NOT NULL,
    `comment` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('active', 'hidden', 'flagged') DEFAULT 'active',
    INDEX `idx_seller_id` (`seller_id`),
    INDEX `idx_cust_id` (`cust_id`),
    INDEX `idx_order_id` (`order_id`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table for AI-generated review summaries (cached)
CREATE TABLE IF NOT EXISTS `tbl_review_summaries` (
    `summary_id` INT AUTO_INCREMENT PRIMARY KEY,
    `entity_type` ENUM('product', 'seller') NOT NULL,
    `entity_id` INT NOT NULL,
    `summary_text` TEXT,
    `sentiment` ENUM('positive', 'mixed', 'negative') DEFAULT 'positive',
    `pros` TEXT COMMENT 'JSON array of positives',
    `cons` TEXT COMMENT 'JSON array of concerns',
    `review_count` INT DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_entity` (`entity_type`, `entity_id`),
    INDEX `idx_entity` (`entity_type`, `entity_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add status column to existing tbl_rating if it doesn't exist
-- Note: Run these separately if you get errors (MySQL version dependent)

-- Check and add status column
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = DATABASE() 
                   AND TABLE_NAME = 'tbl_rating' 
                   AND COLUMN_NAME = 'status');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE `tbl_rating` ADD COLUMN `status` ENUM(''active'', ''hidden'', ''flagged'') DEFAULT ''active''',
    'SELECT "Column status already exists"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Check and add created_at column  
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = DATABASE() 
                   AND TABLE_NAME = 'tbl_rating' 
                   AND COLUMN_NAME = 'created_at');
SET @sql = IF(@col_exists = 0,
    'ALTER TABLE `tbl_rating` ADD COLUMN `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP',
    'SELECT "Column created_at already exists"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
