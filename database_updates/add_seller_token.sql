-- Add email verification token field to tbl_seller table
-- Run this SQL in your MySQL database (ecommerceweb)

ALTER TABLE `tbl_seller`
ADD COLUMN `seller_token` varchar(255) DEFAULT NULL AFTER `seller_status`;

-- Add index for faster token lookups
CREATE INDEX `idx_seller_token` ON `tbl_seller` (`seller_token`);
