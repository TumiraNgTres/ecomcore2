-- SQL Script for Performance and Earnings Dashboard Analytics
-- Execute this script in your MySQL database (ecommerceweb)

-- 1. Create tbl_abandoned_cart table - Track cart abandonment
CREATE TABLE IF NOT EXISTS `tbl_abandoned_cart` (
  `cart_id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `seller_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT '1',
  `price` decimal(10,2) NOT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `abandoned_at` timestamp NULL DEFAULT NULL,
  `recovered_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`cart_id`),
  KEY `customer_id` (`customer_id`),
  KEY `seller_id` (`seller_id`),
  KEY `product_id` (`product_id`),
  KEY `session_id` (`session_id`),
  KEY `abandoned_at` (`abandoned_at`),
  CONSTRAINT `fk_abandoned_cart_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_abandoned_cart_product` FOREIGN KEY (`product_id`) REFERENCES `tbl_product`(`p_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Create tbl_marketing_costs table - Track marketing expenses for CAC calculation
CREATE TABLE IF NOT EXISTS `tbl_marketing_costs` (
  `cost_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `campaign_name` varchar(255) NOT NULL,
  `channel` varchar(100) NOT NULL COMMENT 'Facebook, Google, Instagram, Twitter, YouTube, etc.',
  `amount` decimal(10,2) NOT NULL,
  `date` date NOT NULL,
  `conversions` int(11) DEFAULT '0',
  `source` varchar(20) NOT NULL DEFAULT 'manual' COMMENT 'manual, api',
  `api_campaign_id` varchar(255) DEFAULT NULL,
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`cost_id`),
  KEY `seller_id` (`seller_id`),
  KEY `channel` (`channel`),
  KEY `date` (`date`),
  KEY `source` (`source`),
  CONSTRAINT `fk_marketing_costs_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Create tbl_social_media_metrics table - Track social media performance
CREATE TABLE IF NOT EXISTS `tbl_social_media_metrics` (
  `metric_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `platform` varchar(50) NOT NULL COMMENT 'Facebook, Instagram, Twitter, YouTube',
  `followers` int(11) DEFAULT '0',
  `engagement` int(11) DEFAULT '0',
  `reach` int(11) DEFAULT '0',
  `impressions` int(11) DEFAULT '0',
  `clicks` int(11) DEFAULT '0',
  `date` date NOT NULL,
  `source` varchar(20) NOT NULL DEFAULT 'manual' COMMENT 'manual, api',
  `api_account_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`metric_id`),
  KEY `seller_id` (`seller_id`),
  KEY `platform` (`platform`),
  KEY `date` (`date`),
  KEY `source` (`source`),
  CONSTRAINT `fk_social_media_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Create tbl_customer_satisfaction table - Store CSAT and NPS scores
CREATE TABLE IF NOT EXISTS `tbl_customer_satisfaction` (
  `satisfaction_id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `payment_id` varchar(255) DEFAULT NULL,
  `csat_score` int(1) DEFAULT NULL COMMENT '1-5',
  `nps_score` int(2) DEFAULT NULL COMMENT '0-10',
  `feedback` text,
  `date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`satisfaction_id`),
  KEY `customer_id` (`customer_id`),
  KEY `seller_id` (`seller_id`),
  KEY `order_id` (`order_id`),
  KEY `payment_id` (`payment_id`),
  KEY `date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Create tbl_ai_insights table - Store AI-generated insights and recommendations
CREATE TABLE IF NOT EXISTS `tbl_ai_insights` (
  `insight_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `insight_type` varchar(50) NOT NULL COMMENT 'prediction, recommendation, alert, trend, segmentation',
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `priority` varchar(20) NOT NULL DEFAULT 'medium' COMMENT 'low, medium, high, critical',
  `action_items` text COMMENT 'JSON array of action items',
  `status` varchar(20) NOT NULL DEFAULT 'active' COMMENT 'active, dismissed, resolved',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`insight_id`),
  KEY `seller_id` (`seller_id`),
  KEY `insight_type` (`insight_type`),
  KEY `priority` (`priority`),
  KEY `status` (`status`),
  CONSTRAINT `fk_ai_insights_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Create tbl_api_integrations table - Store API credentials for automated data sync
CREATE TABLE IF NOT EXISTS `tbl_api_integrations` (
  `integration_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `platform` varchar(50) NOT NULL COMMENT 'Facebook, Google Ads, Instagram, Twitter',
  `api_key` varchar(255) DEFAULT NULL,
  `api_secret` text DEFAULT NULL COMMENT 'Encrypted',
  `access_token` text DEFAULT NULL COMMENT 'Encrypted',
  `refresh_token` text DEFAULT NULL COMMENT 'Encrypted',
  `status` varchar(20) NOT NULL DEFAULT 'inactive' COMMENT 'active, inactive, error',
  `last_sync_at` timestamp NULL DEFAULT NULL,
  `sync_interval` int(11) DEFAULT '3600' COMMENT 'Sync interval in seconds (default 1 hour)',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`integration_id`),
  KEY `seller_id` (`seller_id`),
  KEY `platform` (`platform`),
  KEY `status` (`status`),
  CONSTRAINT `fk_api_integrations_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Create tbl_automation_rules table - Store automation rules and triggers
CREATE TABLE IF NOT EXISTS `tbl_automation_rules` (
  `rule_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `rule_name` varchar(255) NOT NULL,
  `metric_type` varchar(50) NOT NULL COMMENT 'CAC, CLV, conversion_rate, churn_rate, etc.',
  `condition` varchar(20) NOT NULL COMMENT 'above, below, equals',
  `threshold_value` decimal(10,2) NOT NULL,
  `action_type` varchar(50) NOT NULL COMMENT 'email, notification, tag_customer, etc.',
  `action_config` text COMMENT 'JSON configuration for action',
  `is_active` int(1) NOT NULL DEFAULT '1',
  `last_triggered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`rule_id`),
  KEY `seller_id` (`seller_id`),
  KEY `is_active` (`is_active`),
  CONSTRAINT `fk_automation_rules_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Modify tbl_customer table - Add tracking fields
ALTER TABLE `tbl_customer` 
ADD COLUMN IF NOT EXISTS `first_purchase_date` date DEFAULT NULL AFTER `cust_status`,
ADD COLUMN IF NOT EXISTS `last_purchase_date` date DEFAULT NULL AFTER `first_purchase_date`,
ADD COLUMN IF NOT EXISTS `total_spent` decimal(10,2) DEFAULT '0.00' AFTER `last_purchase_date`,
ADD COLUMN IF NOT EXISTS `order_count` int(11) DEFAULT '0' AFTER `total_spent`;

-- Add indexes for better performance
CREATE INDEX IF NOT EXISTS `idx_customer_first_purchase` ON `tbl_customer` (`first_purchase_date`);
CREATE INDEX IF NOT EXISTS `idx_customer_last_purchase` ON `tbl_customer` (`last_purchase_date`);
CREATE INDEX IF NOT EXISTS `idx_customer_total_spent` ON `tbl_customer` (`total_spent`);

-- 9. Create view for customer analytics (optional but helpful)
CREATE OR REPLACE VIEW `v_customer_analytics` AS
SELECT 
    c.cust_id,
    c.cust_name,
    c.cust_email,
    c.first_purchase_date,
    c.last_purchase_date,
    c.total_spent,
    c.order_count,
    DATEDIFF(CURDATE(), c.first_purchase_date) as customer_age_days,
    CASE 
        WHEN c.order_count > 0 THEN c.total_spent / c.order_count 
        ELSE 0 
    END as avg_order_value,
    CASE 
        WHEN c.first_purchase_date IS NOT NULL AND c.last_purchase_date IS NOT NULL 
        THEN DATEDIFF(c.last_purchase_date, c.first_purchase_date) / GREATEST(c.order_count - 1, 1)
        ELSE NULL 
    END as avg_days_between_orders
FROM tbl_customer c
WHERE c.cust_status = 1;

-- End of SQL script

