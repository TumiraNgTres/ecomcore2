-- Notification System Database Setup
-- Execute this script in MySQL database (ecommerceweb)
-- Date: 2026-01-18

-- Create notifications table
CREATE TABLE IF NOT EXISTS `tbl_notifications` (
  `notification_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_type` enum('admin','seller','customer') NOT NULL,
  `user_id` int(11) NOT NULL COMMENT 'ID from respective user table',
  `type` varchar(50) NOT NULL COMMENT 'Notification type like order_confirmation, new_order, etc.',
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(500) DEFAULT NULL COMMENT 'URL to navigate when clicked',
  `reference_id` int(11) DEFAULT NULL COMMENT 'Related entity ID (order_id, product_id, etc.)',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`),
  KEY `idx_user` (`user_type`, `user_id`),
  KEY `idx_is_read` (`is_read`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample notifications for testing
INSERT INTO `tbl_notifications` (`user_type`, `user_id`, `type`, `title`, `message`, `link`, `is_read`) VALUES
('admin', 1, 'new_user', 'New User Registration', 'A new customer has registered on the platform.', 'customer.php', 0),
('admin', 1, 'new_seller', 'New Seller Application', 'A new seller has applied to join the marketplace.', 'seller-management.php', 0),
('admin', 1, 'high_value_order', 'High Value Order', 'A high-value order of P5,000+ has been placed.', 'order.php', 0);

-- End of notification setup SQL
