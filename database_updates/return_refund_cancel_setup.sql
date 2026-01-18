-- SQL Script for Return/Refund/Cancel Feature
-- Execute this script in your MySQL database (ecommerceweb)

-- Create tbl_return_refund_cancel table
CREATE TABLE IF NOT EXISTS `tbl_return_refund_cancel` (
  `request_id` int(11) NOT NULL AUTO_INCREMENT,
  `request_type` varchar(50) NOT NULL COMMENT 'Return/Refund, Cancellation, Failed Delivery',
  `payment_id` varchar(255) NOT NULL,
  `product_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `request_reason` text,
  `request_solution` varchar(100) DEFAULT NULL COMMENT 'Refund, Replace, Repair, etc.',
  `request_status` varchar(50) NOT NULL DEFAULT 'Under Review' COMMENT 'Under Review, Returning, Refunded, Disputed, Rejected/Cancelled',
  `priority_due_date` datetime DEFAULT NULL,
  `forward_logistic` varchar(255) DEFAULT NULL,
  `return_logistic` varchar(255) DEFAULT NULL,
  `return_tracking_number` varchar(255) DEFAULT NULL,
  `evidence` text COMMENT 'JSON array of file paths',
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`request_id`),
  KEY `payment_id` (`payment_id`),
  KEY `product_id` (`product_id`),
  KEY `customer_id` (`customer_id`),
  KEY `seller_id` (`seller_id`),
  KEY `request_type` (`request_type`),
  KEY `request_status` (`request_status`),
  CONSTRAINT `fk_rrc_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_rrc_product` FOREIGN KEY (`product_id`) REFERENCES `tbl_product`(`p_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

