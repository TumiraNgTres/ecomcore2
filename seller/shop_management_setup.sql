-- SQL Script for Shop Management Feature
-- Execute this script in your MySQL database (ecommerceweb)

-- Create tbl_shop table
CREATE TABLE IF NOT EXISTS `tbl_shop` (
  `shop_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `shop_name` varchar(255) NOT NULL,
  `shop_slug` varchar(255) NOT NULL,
  `shop_description` text,
  `shop_logo` varchar(255) DEFAULT NULL,
  `shop_banner` varchar(255) DEFAULT NULL,
  `shop_address` text,
  `shop_city` varchar(100) DEFAULT NULL,
  `shop_state` varchar(100) DEFAULT NULL,
  `shop_zip` varchar(20) DEFAULT NULL,
  `shop_country` varchar(100) DEFAULT NULL,
  `shop_phone` varchar(50) DEFAULT NULL,
  `shop_email` varchar(255) DEFAULT NULL,
  `shop_website` varchar(255) DEFAULT NULL,
  `shop_facebook` varchar(255) DEFAULT NULL,
  `shop_twitter` varchar(255) DEFAULT NULL,
  `shop_instagram` varchar(255) DEFAULT NULL,
  `shop_youtube` varchar(255) DEFAULT NULL,
  `shop_status` int(1) NOT NULL DEFAULT '1' COMMENT '1=Open, 0=Closed',
  `business_hours` text COMMENT 'JSON format for business hours',
  `return_policy` text,
  `shipping_policy` text,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`shop_id`),
  UNIQUE KEY `shop_slug` (`shop_slug`),
  KEY `seller_id` (`seller_id`),
  CONSTRAINT `fk_shop_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample business hours JSON structure:
-- {
--   "monday": {"open": "09:00", "close": "18:00", "is_open": true},
--   "tuesday": {"open": "09:00", "close": "18:00", "is_open": true},
--   "wednesday": {"open": "09:00", "close": "18:00", "is_open": true},
--   "thursday": {"open": "09:00", "close": "18:00", "is_open": true},
--   "friday": {"open": "09:00", "close": "18:00", "is_open": true},
--   "saturday": {"open": "10:00", "close": "16:00", "is_open": true},
--   "sunday": {"open": "00:00", "close": "00:00", "is_open": false}
-- }

-- Insert sample shop for demo seller (seller_id = 1)
INSERT INTO `tbl_shop` (
  `seller_id`, 
  `shop_name`, 
  `shop_slug`, 
  `shop_description`, 
  `shop_address`,
  `shop_city`,
  `shop_state`,
  `shop_country`,
  `shop_phone`,
  `shop_email`,
  `shop_status`,
  `business_hours`
) VALUES (
  1,
  'Demo Shop',
  'demo-shop',
  'Welcome to our amazing store! We offer high-quality products at competitive prices.',
  '123 Main Street',
  'Manila',
  'Metro Manila',
  'Philippines',
  '09123456789',
  'demoshop@example.com',
  1,
  '{"monday":{"open":"09:00","close":"18:00","is_open":true},"tuesday":{"open":"09:00","close":"18:00","is_open":true},"wednesday":{"open":"09:00","close":"18:00","is_open":true},"thursday":{"open":"09:00","close":"18:00","is_open":true},"friday":{"open":"09:00","close":"18:00","is_open":true},"saturday":{"open":"10:00","close":"16:00","is_open":true},"sunday":{"open":"00:00","close":"00:00","is_open":false}}'
);

-- End of SQL script
