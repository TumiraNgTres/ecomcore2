-- Add ai_provider column to support multiple AI providers
-- Run this SQL migration to add Gemini API support

ALTER TABLE tbl_ai_chatbot_settings 
ADD COLUMN ai_provider VARCHAR(20) DEFAULT 'openai' 
COMMENT 'AI provider: openai or gemini'
AFTER ai_model;

-- Update existing records to use openai as default
UPDATE tbl_ai_chatbot_settings 
SET ai_provider = 'openai' 
WHERE ai_provider IS NULL;
