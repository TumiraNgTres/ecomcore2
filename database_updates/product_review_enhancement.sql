-- Product Review Enhancement Database Updates
-- Run this SQL to enable order-verified reviews with shop ratings and media uploads

-- Add order_id column to tbl_rating for order verification
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = DATABASE() 
                   AND TABLE_NAME = 'tbl_rating' 
                   AND COLUMN_NAME = 'order_id');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE `tbl_rating` ADD COLUMN `order_id` INT NULL AFTER `cust_id`',
    'SELECT "Column order_id already exists"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add seller_id column to tbl_rating
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = DATABASE() 
                   AND TABLE_NAME = 'tbl_rating' 
                   AND COLUMN_NAME = 'seller_id');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE `tbl_rating` ADD COLUMN `seller_id` INT NULL AFTER `order_id`',
    'SELECT "Column seller_id already exists"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add shop_rating column to tbl_rating (optional shop rating alongside product rating)
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
                   WHERE TABLE_SCHEMA = DATABASE() 
                   AND TABLE_NAME = 'tbl_rating' 
                   AND COLUMN_NAME = 'shop_rating');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE `tbl_rating` ADD COLUMN `shop_rating` TINYINT NULL AFTER `rating`',
    'SELECT "Column shop_rating already exists"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add indexes for new columns
SET @idx_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
                   WHERE TABLE_SCHEMA = DATABASE() 
                   AND TABLE_NAME = 'tbl_rating' 
                   AND INDEX_NAME = 'idx_order_id');
SET @sql = IF(@idx_exists = 0, 
    'ALTER TABLE `tbl_rating` ADD INDEX `idx_order_id` (`order_id`)',
    'SELECT "Index idx_order_id already exists"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @idx_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
                   WHERE TABLE_SCHEMA = DATABASE() 
                   AND TABLE_NAME = 'tbl_rating' 
                   AND INDEX_NAME = 'idx_seller_id');
SET @sql = IF(@idx_exists = 0, 
    'ALTER TABLE `tbl_rating` ADD INDEX `idx_seller_id` (`seller_id`)',
    'SELECT "Index idx_seller_id already exists"');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Create table for review media (images/videos)
CREATE TABLE IF NOT EXISTS `tbl_rating_media` (
    `media_id` INT AUTO_INCREMENT PRIMARY KEY,
    `rating_id` INT NOT NULL,
    `media_type` ENUM('image', 'video') NOT NULL DEFAULT 'image',
    `media_path` VARCHAR(255) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_rating_id` (`rating_id`),
    CONSTRAINT `fk_rating_media_rating` FOREIGN KEY (`rating_id`) 
        REFERENCES `tbl_rating`(`rt_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
