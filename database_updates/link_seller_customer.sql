-- Link Seller Accounts to Customer Accounts
-- This migration adds customer_id to tbl_seller to link sellers with their customer accounts

-- Add customer_id column to tbl_seller
ALTER TABLE tbl_seller 
ADD COLUMN customer_id INT(11) DEFAULT NULL AFTER seller_id;

-- Add foreign key constraint
ALTER TABLE tbl_seller
ADD CONSTRAINT fk_seller_customer FOREIGN KEY (customer_id) REFERENCES tbl_customer(cust_id) ON DELETE SET NULL;

-- Create index for faster lookups
CREATE INDEX idx_seller_customer ON tbl_seller(customer_id);
