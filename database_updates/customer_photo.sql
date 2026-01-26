-- Customer Photo Column
-- Run this SQL to add the customer photo column to the tbl_customer table

ALTER TABLE `tbl_customer` 
ADD COLUMN `cust_photo` VARCHAR(255) DEFAULT NULL 
AFTER `cust_email`;

-- Index for faster lookups (optional)
-- CREATE INDEX idx_customer_photo ON tbl_customer(cust_photo);
