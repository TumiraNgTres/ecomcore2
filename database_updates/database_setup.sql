-- SQL Script to setup Multi-Seller System Database Tables
-- Execute this script in your MySQL database (ecommerceweb)

-- 1. Create tbl_seller table for multiple sellers
CREATE TABLE IF NOT EXISTS `tbl_seller` (
  `seller_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_name` varchar(255) NOT NULL,
  `seller_email` varchar(255) NOT NULL,
  `seller_password` varchar(255) NOT NULL,
  `seller_phone` varchar(50) DEFAULT NULL,
  `seller_photo` varchar(255) DEFAULT NULL,
  `seller_status` int(1) NOT NULL DEFAULT '0' COMMENT '1=Active, 0=Pending/Inactive',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`seller_id`),
  UNIQUE KEY `seller_email` (`seller_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Add seller_id column to tbl_product table (if not exists)
-- This links products to sellers for multi-seller marketplace
-- ALTER TABLE `tbl_product` 
-- ADD COLUMN `seller_id` int(11) DEFAULT NULL AFTER `ecat_id`,
-- ADD KEY `seller_id` (`seller_id`);

-- Add shop_slug column to existing tbl_shop table (if not exists)
ALTER TABLE `tbl_shop` 
ADD COLUMN `shop_slug` varchar(255) DEFAULT NULL AFTER `shop_name`,
ADD UNIQUE KEY `shop_slug` (`shop_slug`);

-- 3. Create tbl_shop table for seller shop information (if not exists)
CREATE TABLE IF NOT EXISTS `tbl_shop` (
  `shop_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `shop_name` varchar(255) NOT NULL,
  `shop_slug` varchar(255) DEFAULT NULL,
  `shop_description` text,
  `shop_logo` varchar(255) DEFAULT NULL,
  `shop_banner` varchar(255) DEFAULT NULL,
  `shop_address` text,
  `shop_phone` varchar(50) DEFAULT NULL,
  `shop_email` varchar(255) DEFAULT NULL,
  `shop_website` varchar(255) DEFAULT NULL,
  `shop_status` int(1) NOT NULL DEFAULT '1' COMMENT '1=Active, 0=Inactive',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`shop_id`),
  KEY `seller_id` (`seller_id`),
  UNIQUE KEY `shop_slug` (`shop_slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Add foreign key constraints (optional but recommended)
-- ALTER TABLE `tbl_product` 
-- ADD CONSTRAINT `fk_product_seller` 
-- FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) 
-- ON DELETE SET NULL ON UPDATE CASCADE;

-- ALTER TABLE `tbl_shop` 
-- ADD CONSTRAINT `fk_shop_seller` 
-- FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) 
-- ON DELETE CASCADE ON UPDATE CASCADE;

-- 5. Insert sample seller accounts for testing
-- Password for all demo sellers is 'seller123'
INSERT INTO `tbl_seller` (`seller_name`, `seller_email`, `seller_password`, `seller_phone`, `seller_status`) VALUES 
('Demo Seller 1', 'seller1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1234567890', 1),
('Demo Seller 2', 'seller2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0987654321', 1),
('Pending Seller', 'pending@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '5555555555', 0);

-- 6. Create sample shop information for demo sellers
INSERT INTO `tbl_shop` (`seller_id`, `shop_name`, `shop_description`, `shop_address`, `shop_phone`, `shop_email`) VALUES 
(1, 'Demo Electronics Store', 'Your trusted electronics retailer with quality products and excellent service.', '123 Main Street, City, State 12345', '1234567890', 'seller1@example.com'),
(2, 'Fashion Hub', 'Trendy fashion items for men and women. Latest styles at affordable prices.', '456 Fashion Ave, City, State 67890', '0987654321', 'seller2@example.com');

-- 7. Optional: Update existing products to assign them to demo sellers
-- Uncomment the lines below to assign existing products to demo sellers
-- UPDATE `tbl_product` SET `seller_id` = 1 WHERE `seller_id` IS NULL AND `p_id` % 2 = 1;
-- UPDATE `tbl_product` SET `seller_id` = 2 WHERE `seller_id` IS NULL AND `p_id` % 2 = 0;

-- 8. Create indexes for better performance
CREATE INDEX `idx_seller_status` ON `tbl_seller` (`seller_status`);
CREATE INDEX `idx_seller_email` ON `tbl_seller` (`seller_email`);
CREATE INDEX `idx_product_seller` ON `tbl_product` (`seller_id`);
CREATE INDEX `idx_shop_seller` ON `tbl_shop` (`seller_id`);

-- End of SQL script
