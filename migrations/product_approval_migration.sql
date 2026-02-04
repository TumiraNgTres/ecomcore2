-- Product Approval System Migration
-- Run this SQL script to add approval status columns to tbl_product

ALTER TABLE tbl_product 
ADD COLUMN p_approval_status ENUM('pending', 'approved', 'rejected') DEFAULT 'approved',
ADD COLUMN p_rejection_reason TEXT DEFAULT NULL,
ADD COLUMN p_approved_at DATETIME DEFAULT NULL,
ADD COLUMN p_approved_by INT DEFAULT NULL;

-- Update existing products to 'approved' status (they should already be approved)
UPDATE tbl_product SET p_approval_status = 'approved' WHERE p_approval_status IS NULL;

-- Add index for faster filtering
ALTER TABLE tbl_product ADD INDEX idx_approval_status (p_approval_status);
