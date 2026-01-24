-- AI-Powered Messaging System Database Setup
-- Execute this script in MySQL database (ecommerceweb)
-- Date: 2026-01-23

-- =====================================================
-- CONVERSATIONS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `tbl_conversations` (
  `conversation_id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) NOT NULL COMMENT 'Foreign key to tbl_customer',
  `seller_id` int(11) DEFAULT NULL COMMENT 'Foreign key to tbl_seller, NULL for platform support',
  `subject` varchar(255) DEFAULT NULL COMMENT 'Conversation subject/title',
  `order_reference` varchar(100) DEFAULT NULL COMMENT 'Related order payment_id if any',
  `last_message_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `ai_enabled` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Whether AI chatbot is enabled for this conversation',
  `status` enum('active','closed','escalated') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`conversation_id`),
  KEY `idx_customer` (`customer_id`),
  KEY `idx_seller` (`seller_id`),
  KEY `idx_last_message` (`last_message_at`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- MESSAGES TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `tbl_messages` (
  `message_id` int(11) NOT NULL AUTO_INCREMENT,
  `conversation_id` int(11) NOT NULL,
  `sender_type` enum('customer','seller','ai_bot','admin') NOT NULL,
  `sender_id` int(11) DEFAULT NULL COMMENT 'ID of sender (customer_id, seller_id, or NULL for ai_bot)',
  `message_content` text NOT NULL,
  `is_ai_generated` tinyint(1) NOT NULL DEFAULT 0,
  `ai_confidence` decimal(5,4) DEFAULT NULL COMMENT 'AI confidence score (0.0000 to 1.0000)',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`message_id`),
  KEY `idx_conversation` (`conversation_id`),
  KEY `idx_sender` (`sender_type`, `sender_id`),
  KEY `idx_is_read` (`is_read`),
  KEY `idx_created_at` (`created_at`),
  FOREIGN KEY (`conversation_id`) REFERENCES `tbl_conversations`(`conversation_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- AI CHATBOT SETTINGS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `tbl_ai_chatbot_settings` (
  `setting_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) DEFAULT NULL COMMENT 'NULL for global settings, seller_id for seller-specific',
  `api_key_encrypted` text DEFAULT NULL COMMENT 'Encrypted OpenAI API key',
  `ai_model` varchar(50) NOT NULL DEFAULT 'gpt-3.5-turbo' COMMENT 'OpenAI model to use',
  `temperature` decimal(3,2) NOT NULL DEFAULT 0.70 COMMENT 'Response creativity (0.00 to 1.00)',
  `max_tokens` int(11) NOT NULL DEFAULT 500 COMMENT 'Maximum tokens per response',
  `system_prompt` text DEFAULT NULL COMMENT 'System instructions for AI behavior',
  `personality_tone` varchar(50) DEFAULT 'professional' COMMENT 'AI personality: professional, friendly, casual, enthusiastic',
  `confidence_threshold` decimal(3,2) NOT NULL DEFAULT 0.70 COMMENT 'Minimum confidence to auto-respond',
  `enabled` tinyint(1) NOT NULL DEFAULT 1,
  `auto_escalate_keywords` text DEFAULT NULL COMMENT 'JSON array of keywords to trigger human escalation',
  `prohibited_topics` text DEFAULT NULL COMMENT 'JSON array of topics AI should not discuss',
  `monthly_cost_limit` decimal(10,2) DEFAULT 100.00 COMMENT 'Maximum monthly spending in USD',
  `current_month_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_id`),
  KEY `idx_seller` (`seller_id`),
  KEY `idx_enabled` (`enabled`),
  UNIQUE KEY `unique_seller_settings` (`seller_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default global settings
INSERT INTO `tbl_ai_chatbot_settings` (`seller_id`, `system_prompt`, `personality_tone`, `enabled`)
VALUES (
  NULL,
  'You are a helpful e-commerce customer service assistant. Be professional, friendly, and concise. Help customers with product inquiries, order tracking, and general questions. If you cannot answer a question with confidence, politely suggest that a human representative will assist them.',
  'professional',
  0
) ON DUPLICATE KEY UPDATE `system_prompt` = VALUES(`system_prompt`);

-- =====================================================
-- AI KNOWLEDGE BASE TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `tbl_ai_knowledge_base` (
  `kb_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) DEFAULT NULL COMMENT 'NULL for global knowledge, seller_id for seller-specific',
  `content_type` enum('product','faq','policy','shipping','general') NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `embedding_vector` json DEFAULT NULL COMMENT 'Vector embeddings for semantic search (future use)',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`kb_id`),
  KEY `idx_seller` (`seller_id`),
  KEY `idx_content_type` (`content_type`),
  KEY `idx_active` (`is_active`),
  FULLTEXT KEY `ft_content` (`title`, `content`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- AI CONVERSATION LOGS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `tbl_ai_conversation_logs` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `conversation_id` int(11) NOT NULL,
  `message_id` int(11) NOT NULL,
  `ai_model_used` varchar(50) NOT NULL,
  `prompt_tokens` int(11) NOT NULL DEFAULT 0,
  `completion_tokens` int(11) NOT NULL DEFAULT 0,
  `total_tokens` int(11) NOT NULL DEFAULT 0,
  `estimated_cost_usd` decimal(10,6) NOT NULL DEFAULT 0.000000,
  `confidence_score` decimal(5,4) DEFAULT NULL,
  `user_feedback` enum('positive','negative','neutral') DEFAULT NULL COMMENT 'Thumbs up/down from user',
  `escalated_to_human` tinyint(1) NOT NULL DEFAULT 0,
  `escalation_reason` varchar(255) DEFAULT NULL,
  `response_time_ms` int(11) DEFAULT NULL COMMENT 'API response time in milliseconds',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`log_id`),
  KEY `idx_conversation` (`conversation_id`),
  KEY `idx_message` (`message_id`),
  KEY `idx_feedback` (`user_feedback`),
  KEY `idx_escalated` (`escalated_to_human`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- QUICK REPLIES TABLE (For hybrid system)
-- =====================================================
CREATE TABLE IF NOT EXISTS `tbl_quick_replies` (
  `reply_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) DEFAULT NULL COMMENT 'NULL for global, seller_id for seller-specific',
  `category` varchar(100) DEFAULT NULL COMMENT 'Category like greeting, shipping, returns',
  `trigger_keywords` text NOT NULL COMMENT 'JSON array of keywords that trigger this reply',
  `reply_message` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `usage_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`reply_id`),
  KEY `idx_seller` (`seller_id`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert some default quick replies
INSERT INTO `tbl_quick_replies` (`seller_id`, `category`, `trigger_keywords`, `reply_message`, `is_active`)
VALUES
  (NULL, 'greeting', '["hello", "hi", "hey", "good morning", "good afternoon"]', 'Hello! How can I assist you today?', 1),
  (NULL, 'hours', '["hours", "open", "when", "business hours"]', 'Our customer service is available 24/7. How may I help you?', 1),
  (NULL, 'thanks', '["thank you", "thanks", "appreciate"]', 'You''re welcome! Is there anything else I can help you with?', 1)
ON DUPLICATE KEY UPDATE `reply_message` = VALUES(`reply_message`);

-- =====================================================
-- INDEXES AND OPTIMIZATIONS
-- =====================================================

-- Add index for unread messages count
CREATE INDEX idx_conversation_unread ON tbl_messages(conversation_id, is_read);

-- Add index for AI-generated messages
CREATE INDEX idx_ai_messages ON tbl_messages(is_ai_generated, created_at);

-- =====================================================
-- TRIGGERS FOR CONVERSATION UPDATES
-- =====================================================

DELIMITER $$

-- Update last_message_at when new message is added
DROP TRIGGER IF EXISTS trg_update_conversation_timestamp$$
CREATE TRIGGER trg_update_conversation_timestamp
AFTER INSERT ON tbl_messages
FOR EACH ROW
BEGIN
    UPDATE tbl_conversations
    SET last_message_at = NEW.created_at
    WHERE conversation_id = NEW.conversation_id;
END$$

DELIMITER ;

-- End of messaging system setup
