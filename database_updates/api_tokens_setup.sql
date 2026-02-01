-- SQL Script for API Keys Management
-- Allows sellers to generate API keys for external systems to connect

-- Create tbl_seller_api_tokens table - Store API tokens for external integrations
CREATE TABLE IF NOT EXISTS `tbl_seller_api_tokens` (
  `token_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL COMMENT 'Hashed token value',
  `token_prefix` varchar(8) NOT NULL COMMENT 'First 8 chars of token for identification',
  `name` varchar(100) NOT NULL COMMENT 'Human-readable name for the token',
  `description` text DEFAULT NULL COMMENT 'Optional description of token purpose',
  `permissions` text DEFAULT NULL COMMENT 'JSON array of allowed permissions',
  `status` enum('active','inactive','revoked') NOT NULL DEFAULT 'active',
  `rate_limit` int(11) DEFAULT 1000 COMMENT 'Requests per hour limit',
  `last_used_at` timestamp NULL DEFAULT NULL,
  `last_used_ip` varchar(45) DEFAULT NULL COMMENT 'IPv4 or IPv6 address',
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`token_id`),
  UNIQUE KEY `token` (`token`),
  KEY `seller_id` (`seller_id`),
  KEY `status` (`status`),
  KEY `token_prefix` (`token_prefix`),
  CONSTRAINT `fk_seller_api_tokens_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create tbl_api_request_log table - Track API usage for rate limiting and analytics
CREATE TABLE IF NOT EXISTS `tbl_api_request_log` (
  `log_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `token_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `endpoint` varchar(255) NOT NULL,
  `method` varchar(10) NOT NULL COMMENT 'GET, POST, PUT, DELETE',
  `request_ip` varchar(45) DEFAULT NULL,
  `response_code` int(3) DEFAULT NULL,
  `response_time_ms` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`log_id`),
  KEY `token_id` (`token_id`),
  KEY `seller_id` (`seller_id`),
  KEY `created_at` (`created_at`),
  KEY `endpoint` (`endpoint`),
  CONSTRAINT `fk_api_request_log_token` FOREIGN KEY (`token_id`) REFERENCES `tbl_seller_api_tokens`(`token_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_api_request_log_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add index for efficient rate limiting queries (requests per hour)
CREATE INDEX IF NOT EXISTS `idx_api_log_rate_limit` ON `tbl_api_request_log` (`token_id`, `created_at`);

-- Add cleanup event for old log entries (optional - keeps last 30 days)
-- Note: Requires EVENT scheduler to be enabled in MySQL
-- SET GLOBAL event_scheduler = ON;
-- CREATE EVENT IF NOT EXISTS `cleanup_api_request_log`
-- ON SCHEDULE EVERY 1 DAY
-- DO DELETE FROM `tbl_api_request_log` WHERE `created_at` < DATE_SUB(NOW(), INTERVAL 30 DAY);
