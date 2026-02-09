-- Customer Complaint System Database Setup
-- Run this SQL to create the seller complaints table for customer-to-admin reporting

CREATE TABLE IF NOT EXISTS `tbl_seller_complaints` (
  `complaint_id` INT(11) NOT NULL AUTO_INCREMENT,
  `customer_id` INT(11) NOT NULL COMMENT 'FK to tbl_customer.cust_id',
  `seller_id` INT(11) NOT NULL COMMENT 'FK to tbl_seller.seller_id',
  `order_id` INT(11) DEFAULT NULL COMMENT 'Optional FK to related order',
  `payment_id` VARCHAR(255) DEFAULT NULL COMMENT 'Optional payment reference',
  `complaint_type` ENUM('fraud', 'poor_service', 'non_delivery', 'counterfeit', 'harassment', 'other') NOT NULL DEFAULT 'other',
  `complaint_subject` VARCHAR(255) NOT NULL,
  `complaint_description` TEXT NOT NULL,
  `evidence` TEXT DEFAULT NULL COMMENT 'JSON array of uploaded file paths',
  `complaint_status` ENUM('pending', 'under_review', 'resolved', 'dismissed') NOT NULL DEFAULT 'pending',
  `admin_notes` TEXT DEFAULT NULL COMMENT 'Internal admin notes',
  `action_taken` ENUM('none', 'warning_issued', 'seller_suspended') DEFAULT 'none',
  `suspension_reason` VARCHAR(255) DEFAULT NULL COMMENT 'Reason if seller was suspended',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `resolved_at` TIMESTAMP NULL DEFAULT NULL,
  `resolved_by` INT(11) DEFAULT NULL COMMENT 'Admin user ID who resolved',
  PRIMARY KEY (`complaint_id`),
  KEY `idx_customer_id` (`customer_id`),
  KEY `idx_seller_id` (`seller_id`),
  KEY `idx_order_id` (`order_id`),
  KEY `idx_complaint_status` (`complaint_status`),
  KEY `idx_complaint_type` (`complaint_type`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Customer complaints about sellers for admin review';

-- Add index for efficient filtering by status and date
ALTER TABLE `tbl_seller_complaints` ADD INDEX `idx_status_date` (`complaint_status`, `created_at` DESC);
