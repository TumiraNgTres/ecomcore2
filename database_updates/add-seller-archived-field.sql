-- Add archived field to tbl_seller table
-- This field is used for soft delete functionality (archiving sellers instead of deleting them)
ALTER TABLE `tbl_seller`
    ADD COLUMN `archived` INT(1) NOT NULL DEFAULT 0 COMMENT '0=Not archived, 1=Archived' AFTER `seller_status`;

-- Add index for better query performance when filtering archived sellers
ALTER TABLE `tbl_seller`
    ADD INDEX `idx_archived` (`archived`);

