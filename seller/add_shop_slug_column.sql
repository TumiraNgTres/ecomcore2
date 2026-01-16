-- Quick fix to add missing shop_slug column to existing tbl_shop table
-- Run this SQL script in your database to fix the "Unknown column 'shop_slug'" error

-- Add shop_slug column if it doesn't exist
ALTER TABLE `tbl_shop` 
ADD COLUMN `shop_slug` varchar(255) DEFAULT NULL AFTER `shop_name`;

-- Add unique index for shop_slug
ALTER TABLE `tbl_shop` 
ADD UNIQUE KEY `shop_slug` (`shop_slug`);

-- Update existing shops with default slugs based on shop_name
UPDATE `tbl_shop` 
SET `shop_slug` = LOWER(REPLACE(REPLACE(shop_name, ' ', '-'), '--', '-')) 
WHERE `shop_slug` IS NULL;

-- Note: After running this script, the shop.php file should work without errors
