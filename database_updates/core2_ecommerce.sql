-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 11, 2026 at 01:03 PM
-- Server version: 10.11.14-MariaDB-ubu2204
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `core2_ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_abandoned_cart`
--

CREATE TABLE `tbl_abandoned_cart` (
  `cart_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `seller_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `abandoned_at` timestamp NULL DEFAULT NULL,
  `recovered_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_abandoned_cart`
--

INSERT INTO `tbl_abandoned_cart` (`cart_id`, `customer_id`, `seller_id`, `product_id`, `quantity`, `price`, `session_id`, `created_at`, `abandoned_at`, `recovered_at`) VALUES
(1, 52, 1, 123, 1, 4950.00, 'bnstbqj7eus3d56cjko24sb6gq', '2026-01-09 06:36:38', NULL, '2026-01-09 07:22:05'),
(2, 52, 4, 110, 1, 830.00, 'bnstbqj7eus3d56cjko24sb6gq', '2026-01-09 06:56:57', NULL, '2026-01-09 07:22:05'),
(3, 52, 4, 109, 1, 230.00, 'bnstbqj7eus3d56cjko24sb6gq', '2026-01-09 07:07:24', NULL, '2026-01-09 07:22:05'),
(4, 52, 4, 113, 1, 190.00, 'bnstbqj7eus3d56cjko24sb6gq', '2026-01-09 07:07:40', NULL, '2026-01-09 07:22:05'),
(5, 52, 3, 114, 1, 1690.00, 'bnstbqj7eus3d56cjko24sb6gq', '2026-01-09 07:07:56', NULL, '2026-01-09 07:22:05'),
(6, 52, 4, 126, 1, 1790.00, 'bnstbqj7eus3d56cjko24sb6gq', '2026-01-09 07:19:06', NULL, '2026-01-09 07:22:05'),
(7, 52, 4, 112, 1, 910.00, 'bnstbqj7eus3d56cjko24sb6gq', '2026-01-09 07:19:18', NULL, '2026-01-09 07:22:05'),
(8, 52, 2, 122, 1, 370.00, 'bnstbqj7eus3d56cjko24sb6gq', '2026-01-09 07:21:55', NULL, '2026-01-09 07:22:05'),
(9, 52, 4, 108, 1, 950.00, 'bnstbqj7eus3d56cjko24sb6gq', '2026-01-09 07:21:37', NULL, '2026-01-09 07:22:05'),
(10, 55, 3, 121, 1, 390.00, 'kktibutn803gee8r8lhp84u8g0', '2026-01-11 05:25:08', NULL, '2026-01-11 07:32:45'),
(11, 55, 3, 114, 1, 1690.00, 'kktibutn803gee8r8lhp84u8g0', '2026-01-11 05:43:49', NULL, '2026-01-11 07:32:45'),
(12, 55, 4, 110, 1, 830.00, 'kktibutn803gee8r8lhp84u8g0', '2026-01-11 05:44:25', NULL, '2026-01-11 07:32:45'),
(13, 55, 6, 128, 2, 46995.00, 'kktibutn803gee8r8lhp84u8g0', '2026-01-11 05:45:12', NULL, '2026-01-11 07:32:45'),
(14, 55, 4, 113, 1, 190.00, 'kktibutn803gee8r8lhp84u8g0', '2026-01-11 07:32:04', NULL, '2026-01-11 07:32:45'),
(15, 55, 4, 113, 1, 190.00, 'kktibutn803gee8r8lhp84u8g0', '2026-01-11 07:33:17', NULL, NULL),
(16, 52, 4, 109, 1, 230.00, 'jc5h8dru06im6d1aecomkcehu1', '2026-01-11 11:18:15', NULL, '2026-01-11 11:36:53'),
(17, NULL, 4, 110, 1, 830.00, 'jc5h8dru06im6d1aecomkcehu1', '2026-01-11 11:36:38', NULL, '2026-01-11 11:36:53'),
(18, 52, 4, 109, 1, 230.00, 'jc5h8dru06im6d1aecomkcehu1', '2026-01-11 11:37:32', NULL, '2026-01-14 04:57:33'),
(19, 52, 4, 110, 1, 830.00, 'b3b5kmbralsopd7ure91akarn1', '2026-01-14 04:52:30', NULL, '2026-01-14 06:57:01'),
(20, 52, 4, 109, 1, 230.00, 'b3b5kmbralsopd7ure91akarn1', '2026-01-14 05:02:12', NULL, '2026-01-14 06:57:01'),
(21, 52, 4, 113, 1, 190.00, 'b3b5kmbralsopd7ure91akarn1', '2026-01-14 05:04:17', NULL, '2026-01-14 06:57:01'),
(22, 52, 4, 109, 1, 230.00, 'b3b5kmbralsopd7ure91akarn1', '2026-01-14 05:12:45', NULL, '2026-01-14 06:57:01'),
(23, 52, 4, 110, 1, 830.00, 'b3b5kmbralsopd7ure91akarn1', '2026-01-14 07:00:37', NULL, '2026-01-16 12:20:02'),
(24, 52, 4, 109, 1, 230.00, 'b3b5kmbralsopd7ure91akarn1', '2026-01-14 07:17:09', NULL, '2026-01-16 12:20:02'),
(25, 52, 4, 110, 1, 830.00, 'b5fk4nligitntvgmiad6m99tgb', '2026-01-16 12:19:05', NULL, '2026-01-16 12:30:47'),
(26, 52, 4, 113, 1, 190.00, 'b5fk4nligitntvgmiad6m99tgb', '2026-01-16 12:20:48', NULL, '2026-01-16 12:30:47'),
(27, 52, 4, 109, 1, 230.00, 'hum1k3fppq59jjqssfjpgjmd33', '2026-01-16 14:31:17', NULL, '2026-01-16 14:35:25'),
(28, 52, 4, 110, 1, 830.00, '3s3k2mi3sq6jl4d6v3mpcq098q', '2026-01-16 15:03:59', NULL, '2026-01-16 15:06:05'),
(29, 52, 4, 113, 1, 190.00, '6rjdp45ve869bugbq3bihs4jn6', '2026-01-18 06:21:17', NULL, '2026-01-18 06:21:36'),
(30, 52, 4, 111, 1, 370.00, '39tt0f55dflbbpg4atus9of3a6', '2026-01-18 06:25:06', NULL, '2026-01-18 07:23:24'),
(31, 74, 4, 113, 1, 190.00, 'ee27f9af4ea01235b2238db0d016c9dd', '2026-01-30 12:50:26', NULL, '2026-01-30 13:01:35'),
(32, 74, 4, 110, 6, 830.00, 'ee27f9af4ea01235b2238db0d016c9dd', '2026-01-30 13:01:26', NULL, '2026-01-30 13:01:35'),
(33, 74, 4, 113, 1, 190.00, '6ed91ffedd78d4ccd4adbde0de5e52b5', '2026-01-31 13:47:19', NULL, '2026-02-02 03:31:21'),
(34, 74, 4, 113, 1, 190.00, 'c776f9be1e25437ec100cd8dab049ab5', '2026-02-02 03:31:11', NULL, '2026-02-02 09:46:03'),
(35, 76, 3, 121, 1, 390.00, '9ea4bd0e415d5d5b642d12dc6e82d248', '2026-02-02 05:03:57', NULL, '2026-02-02 05:19:30'),
(36, 76, 4, 126, 1, 1790.00, '9ea4bd0e415d5d5b642d12dc6e82d248', '2026-02-02 05:19:17', NULL, '2026-02-02 05:19:30'),
(37, 74, 4, 110, 1, 830.00, 'c776f9be1e25437ec100cd8dab049ab5', '2026-02-02 05:22:17', NULL, '2026-02-02 09:46:03'),
(38, 91, 3, 114, 1, 1690.00, 'b39fbce2920ee699d12e139ba4b23576', '2026-02-09 12:36:22', NULL, NULL),
(39, 91, 1, 125, 1, 1490.00, 'b39fbce2920ee699d12e139ba4b23576', '2026-02-09 12:48:42', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ai_chatbot_settings`
--

CREATE TABLE `tbl_ai_chatbot_settings` (
  `setting_id` int(11) NOT NULL,
  `seller_id` int(11) DEFAULT NULL COMMENT 'NULL for global settings, seller_id for seller-specific',
  `api_key_encrypted` text DEFAULT NULL COMMENT 'Encrypted OpenAI API key',
  `ai_model` varchar(50) NOT NULL DEFAULT 'gpt-3.5-turbo' COMMENT 'OpenAI model to use',
  `ai_provider` varchar(20) DEFAULT 'openai' COMMENT 'AI provider: openai or gemini',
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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_ai_chatbot_settings`
--

INSERT INTO `tbl_ai_chatbot_settings` (`setting_id`, `seller_id`, `api_key_encrypted`, `ai_model`, `ai_provider`, `temperature`, `max_tokens`, `system_prompt`, `personality_tone`, `confidence_threshold`, `enabled`, `auto_escalate_keywords`, `prohibited_topics`, `monthly_cost_limit`, `current_month_cost`, `updated_at`, `created_at`) VALUES
(1, NULL, 'AIzaSyB79_ysNz8aWgc4HrJTRzcHt-SzaTrbZYc', 'gemini-flash-latest', 'gemini', 0.70, 2000, 'You are a helpful e-commerce customer service assistant. Be professional, friendly, and concise. Help customers with product inquiries, order tracking, and general questions. If you cannot answer a question with confidence, politely suggest that a human representative will assist them.', 'friendly', 0.70, 1, NULL, NULL, 100.00, 0.00, '2026-02-01 12:09:59', '2026-01-23 14:59:18'),
(2, 4, NULL, 'gemini-flash-latest', 'gemini', 0.70, 500, '', 'professional', 0.70, 1, NULL, NULL, 100.00, 0.00, '2026-01-30 12:10:13', '2026-01-24 04:19:38'),
(3, NULL, 'AIzaSyB79_ysNz8aWgc4HrJTRzcHt-SzaTrbZYc', 'gemini-flash-latest', 'gemini', 0.70, 2000, 'You are a helpful e-commerce customer service assistant. Be professional, friendly, and concise. Help customers with product inquiries, order tracking, and general questions. If you cannot answer a question with confidence, politely suggest that a human representative will assist them.', 'friendly', 0.70, 1, NULL, NULL, 100.00, 0.00, '2026-02-01 12:09:59', '2026-01-24 04:21:07'),
(4, NULL, 'AIzaSyB79_ysNz8aWgc4HrJTRzcHt-SzaTrbZYc', 'gemini-flash-latest', 'gemini', 0.70, 2000, 'You are a helpful e-commerce customer service assistant. Be professional, friendly, and concise. Help customers with product inquiries, order tracking, and general questions. If you cannot answer a question with confidence, politely suggest that a human representative will assist them.', 'friendly', 0.70, 1, NULL, NULL, 100.00, 0.00, '2026-02-01 12:09:59', '2026-01-24 04:21:24'),
(5, NULL, 'AIzaSyB79_ysNz8aWgc4HrJTRzcHt-SzaTrbZYc', 'gemini-flash-latest', 'gemini', 0.70, 2000, 'You are a helpful e-commerce customer service assistant. Be professional, friendly, and concise. Help customers with product inquiries, order tracking, and general questions. If you cannot answer a question with confidence, politely suggest that a human representative will assist them.', 'friendly', 0.70, 1, NULL, NULL, 100.00, 0.00, '2026-02-01 12:09:59', '2026-01-24 04:21:28'),
(6, NULL, 'AIzaSyB79_ysNz8aWgc4HrJTRzcHt-SzaTrbZYc', 'gemini-flash-latest', 'gemini', 0.70, 2000, 'You are a helpful e-commerce customer service assistant. Be professional, friendly, and concise. Help customers with product inquiries, order tracking, and general questions. If you cannot answer a question with confidence, politely suggest that a human representative will assist them.', 'friendly', 0.70, 1, NULL, NULL, 100.00, 0.00, '2026-02-01 12:09:59', '2026-01-24 04:21:37'),
(9, NULL, 'AIzaSyB79_ysNz8aWgc4HrJTRzcHt-SzaTrbZYc', 'gemini-flash-latest', 'gemini', 0.70, 2000, 'You are a helpful e-commerce customer service assistant. Be professional, friendly, and concise. Help customers with product inquiries, order tracking, and general questions. If you cannot answer a question with confidence, politely suggest that a human representative will assist them.', 'friendly', 0.70, 1, NULL, NULL, 100.00, 0.00, '2026-02-01 12:09:59', '2026-01-24 04:22:59'),
(10, NULL, 'AIzaSyB79_ysNz8aWgc4HrJTRzcHt-SzaTrbZYc', 'gemini-flash-latest', 'gemini', 0.70, 2000, 'You are a helpful e-commerce customer service assistant. Be professional, friendly, and concise. Help customers with product inquiries, order tracking, and general questions. If you cannot answer a question with confidence, politely suggest that a human representative will assist them.', 'friendly', 0.70, 1, NULL, NULL, 100.00, 0.00, '2026-02-01 12:09:59', '2026-01-24 04:23:10'),
(11, NULL, 'AIzaSyB79_ysNz8aWgc4HrJTRzcHt-SzaTrbZYc', 'gemini-flash-latest', 'gemini', 0.70, 2000, 'You are a helpful e-commerce customer service assistant. Be professional, friendly, and concise. Help customers with product inquiries, order tracking, and general questions. If you cannot answer a question with confidence, politely suggest that a human representative will assist them.', 'friendly', 0.70, 1, NULL, NULL, 100.00, 0.00, '2026-02-01 12:09:59', '2026-01-24 04:23:42'),
(12, NULL, 'AIzaSyB79_ysNz8aWgc4HrJTRzcHt-SzaTrbZYc', 'gemini-flash-latest', 'gemini', 0.70, 2000, 'You are a helpful e-commerce customer service assistant. Be professional, friendly, and concise. Help customers with product inquiries, order tracking, and general questions. If you cannot answer a question with confidence, politely suggest that a human representative will assist them.', 'friendly', 0.70, 1, NULL, NULL, 100.00, 0.00, '2026-02-01 12:09:59', '2026-01-24 04:25:03');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ai_conversation_logs`
--

CREATE TABLE `tbl_ai_conversation_logs` (
  `log_id` int(11) NOT NULL,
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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_ai_conversation_logs`
--

INSERT INTO `tbl_ai_conversation_logs` (`log_id`, `conversation_id`, `message_id`, `ai_model_used`, `prompt_tokens`, `completion_tokens`, `total_tokens`, `estimated_cost_usd`, `confidence_score`, `user_feedback`, `escalated_to_human`, `escalation_reason`, `response_time_ms`, `created_at`) VALUES
(1, 4, 151, 'gemini-pro', 88, 55, 144, 0.000000, 0.8500, NULL, 0, NULL, 2909, '2026-01-30 13:11:32'),
(2, 4, 157, 'gemini-pro', 249, 16, 266, 0.000000, 0.8500, NULL, 0, NULL, 2670, '2026-01-30 13:12:31'),
(3, 4, 159, 'gemini-pro', 261, 15, 276, 0.000000, 0.8500, NULL, 0, NULL, 2933, '2026-01-30 13:12:34'),
(4, 4, 170, 'gemini-pro', 551, 40, 591, 0.000000, 0.8500, NULL, 0, NULL, 2446, '2026-02-02 05:26:26'),
(5, 4, 172, 'gemini-pro', 475, 62, 538, 0.000000, 0.8500, NULL, 0, NULL, 2391, '2026-02-02 05:26:45'),
(6, 4, 174, 'gemini-pro', 453, 15, 469, 0.000000, 0.8500, NULL, 0, NULL, 2511, '2026-02-02 05:27:12'),
(7, 4, 176, 'gemini-pro', 309, 53, 362, 0.000000, 0.8500, NULL, 0, NULL, 702, '2026-02-02 05:27:24'),
(8, 4, 178, 'gemini-pro', 293, 18, 312, 0.000000, 0.8500, NULL, 0, NULL, 2610, '2026-02-02 13:19:48');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ai_insights`
--

CREATE TABLE `tbl_ai_insights` (
  `insight_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `insight_type` varchar(50) NOT NULL COMMENT 'prediction, recommendation, alert, trend, segmentation',
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `priority` varchar(20) NOT NULL DEFAULT 'medium' COMMENT 'low, medium, high, critical',
  `action_items` text DEFAULT NULL COMMENT 'JSON array of action items',
  `status` varchar(20) NOT NULL DEFAULT 'active' COMMENT 'active, dismissed, resolved',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_ai_insights`
--

INSERT INTO `tbl_ai_insights` (`insight_id`, `seller_id`, `insight_type`, `title`, `description`, `priority`, `action_items`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2025-11-19 06:28:09', '2025-12-11 02:21:14'),
(2, 1, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2025-11-19 06:31:42', '2025-11-19 06:31:53'),
(3, 1, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'active', '2025-12-11 02:17:25', '2025-12-11 02:17:25'),
(4, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 100.00%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-04 05:44:49', '2026-01-07 08:21:14'),
(5, 4, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2026-01-04 05:44:49', '2026-01-07 08:21:11'),
(6, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 100.00%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-04 07:26:28', '2026-01-07 08:21:13'),
(7, 4, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2026-01-04 07:26:28', '2026-01-07 08:21:16'),
(8, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 100.00%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-05 09:41:49', '2026-01-07 08:21:17'),
(9, 4, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2026-01-05 09:41:49', '2026-01-07 08:21:04'),
(10, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 100.00%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-09 05:15:53', '2026-01-17 07:12:22'),
(11, 4, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2026-01-09 05:15:53', '2026-01-17 07:13:06'),
(12, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 96.15% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'dismissed', '2026-01-09 05:15:53', '2026-01-17 07:13:09'),
(13, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 100.00%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-09 05:17:07', '2026-01-17 07:41:46'),
(14, 4, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2026-01-09 05:17:07', '2026-01-17 07:12:54'),
(15, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 96.15% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'dismissed', '2026-01-09 05:17:07', '2026-01-17 07:12:55'),
(16, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 100.00%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-09 05:17:07', '2026-01-17 07:12:44'),
(17, 4, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2026-01-09 05:17:07', '2026-01-17 07:12:57'),
(18, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 96.15% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'dismissed', '2026-01-09 05:17:07', '2026-01-17 07:13:00'),
(19, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 100.00%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-09 05:17:09', '2026-01-17 07:42:25'),
(20, 4, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2026-01-09 05:17:09', '2026-01-17 07:12:50'),
(21, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 96.15% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'dismissed', '2026-01-09 05:17:09', '2026-01-17 07:12:52'),
(22, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 100.00%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-09 05:17:10', '2026-01-17 07:42:51'),
(23, 4, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2026-01-09 05:17:10', '2026-01-17 07:12:29'),
(24, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 96.15% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'dismissed', '2026-01-09 05:17:10', '2026-01-17 07:12:30'),
(25, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 100.00%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-09 05:17:10', '2026-01-17 07:42:53'),
(26, 4, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2026-01-09 05:17:10', '2026-01-17 07:12:32'),
(27, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 96.15% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'dismissed', '2026-01-09 05:17:10', '2026-01-17 07:12:34'),
(28, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 100.00%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-09 05:17:10', '2026-01-17 07:42:56'),
(29, 4, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2026-01-09 05:17:10', '2026-01-17 07:12:46'),
(30, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 96.15% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'dismissed', '2026-01-09 05:17:10', '2026-01-17 07:12:48'),
(31, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 100.00%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-09 11:56:58', '2026-01-17 07:42:49'),
(32, 4, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2026-01-09 11:56:58', '2026-01-17 07:12:24'),
(33, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 23.53% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'dismissed', '2026-01-09 11:56:58', '2026-01-17 07:12:26'),
(34, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 100.00%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-09 12:46:40', '2026-01-17 07:42:47'),
(35, 4, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2026-01-09 12:46:40', '2026-01-17 07:12:15'),
(36, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 23.53% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'dismissed', '2026-01-09 12:46:40', '2026-01-17 07:12:18'),
(37, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 100.00%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-09 12:46:41', '2026-01-17 07:42:02'),
(38, 4, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2026-01-09 12:46:41', '2026-01-17 07:12:11'),
(39, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 23.53% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'dismissed', '2026-01-09 12:46:41', '2026-01-17 07:12:12'),
(40, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 100.00%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-09 12:46:41', '2026-01-17 07:42:45'),
(41, 4, 'recommendation', 'Low Conversion Rate', 'Your conversion rate is 0.00%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.', 'high', NULL, 'dismissed', '2026-01-09 12:46:41', '2026-01-17 07:12:12'),
(42, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 23.53% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'dismissed', '2026-01-09 12:46:41', '2026-01-17 07:12:13'),
(43, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-10 05:34:45', '2026-01-17 07:42:43'),
(44, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 23.53% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'dismissed', '2026-01-10 05:34:45', '2026-01-17 07:12:10'),
(45, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-11 11:31:32', '2026-01-17 07:42:38'),
(46, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 19.68% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'dismissed', '2026-01-11 11:31:32', '2026-01-17 07:12:09'),
(47, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-11 11:31:32', '2026-01-17 07:42:41'),
(48, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 19.68% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'dismissed', '2026-01-11 11:31:32', '2026-01-17 07:12:10'),
(49, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-11 11:38:55', '2026-01-17 07:42:36'),
(50, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 19.68% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'dismissed', '2026-01-11 11:38:55', '2026-01-17 07:12:08'),
(51, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-14 07:45:01', '2026-01-17 07:42:32'),
(52, 4, 'prediction', 'Strong Sales Growth', 'Sales have increased by 26.11% compared to last month. Consider scaling inventory and marketing efforts.', 'medium', NULL, 'dismissed', '2026-01-14 07:45:01', '2026-01-17 07:12:07'),
(53, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-14 07:45:01', '2026-01-17 07:42:34'),
(54, 4, 'prediction', 'Strong Sales Growth', 'Sales have increased by 26.11% compared to last month. Consider scaling inventory and marketing efforts.', 'medium', NULL, 'dismissed', '2026-01-14 07:45:01', '2026-01-17 07:12:07'),
(55, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-16 06:23:43', '2026-01-17 07:42:28'),
(56, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-16 06:23:48', '2026-01-17 07:42:21'),
(57, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-16 06:23:50', '2026-01-17 07:42:18'),
(58, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-16 09:27:14', '2026-01-17 07:42:16'),
(59, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-17 06:15:14', '2026-01-17 07:42:13'),
(60, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-17 06:15:20', '2026-01-17 07:42:09'),
(61, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-17 07:10:50', '2026-01-17 07:42:05'),
(62, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-17 07:11:59', '2026-01-17 07:41:49'),
(63, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-17 07:12:00', '2026-01-17 07:41:33'),
(64, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-17 07:12:00', '2026-01-17 07:41:41'),
(65, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-17 07:12:01', '2026-01-17 07:41:25'),
(66, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-17 07:12:01', '2026-01-17 07:41:29'),
(67, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the industry average. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'dismissed', '2026-01-17 07:13:01', '2026-01-17 07:13:13'),
(68, 4, 'alert', 'High Refund/Return Rate', 'Your refund/return rate is 25.00%. Review product quality, descriptions, and customer service to reduce returns.', 'high', NULL, 'active', '2026-01-17 11:47:39', '2026-01-17 11:47:39'),
(69, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the threshold of 10%. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'active', '2026-01-19 03:50:30', '2026-01-19 03:50:30'),
(70, 4, 'alert', 'High Refund/Return Rate', 'Your refund/return rate is 40.00%. Review product quality, descriptions, and customer service to reduce returns.', 'high', NULL, 'active', '2026-01-19 03:50:30', '2026-01-19 03:50:30'),
(71, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the threshold of 10%. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'active', '2026-01-23 07:04:42', '2026-01-23 07:04:42'),
(72, 4, 'alert', 'High Refund/Return Rate', 'Your refund/return rate is 30.00%. Review product quality, descriptions, and customer service to reduce returns.', 'high', NULL, 'active', '2026-01-23 07:04:42', '2026-01-23 07:04:42'),
(73, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the threshold of 10%. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'active', '2026-01-24 14:09:46', '2026-01-24 14:09:46'),
(74, 4, 'alert', 'High Refund/Return Rate', 'Your refund/return rate is 30.00%. Review product quality, descriptions, and customer service to reduce returns.', 'high', NULL, 'active', '2026-01-24 14:09:46', '2026-01-24 14:09:46'),
(75, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the threshold of 10%. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'active', '2026-01-30 12:56:19', '2026-01-30 12:56:19'),
(76, 4, 'alert', 'High Refund/Return Rate', 'Your refund/return rate is 30.00%. Review product quality, descriptions, and customer service to reduce returns.', 'high', NULL, 'active', '2026-01-30 12:56:19', '2026-01-30 12:56:19'),
(77, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the threshold of 10%. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'active', '2026-01-31 14:00:28', '2026-01-31 14:00:28'),
(78, 4, 'alert', 'High Refund/Return Rate', 'Your refund/return rate is 33.33%. Review product quality, descriptions, and customer service to reduce returns.', 'high', NULL, 'active', '2026-01-31 14:00:28', '2026-01-31 14:00:28'),
(79, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the threshold of 10%. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'active', '2026-02-04 06:53:15', '2026-02-04 06:53:15'),
(80, 4, 'alert', 'High Refund/Return Rate', 'Your refund/return rate is 20.00%. Review product quality, descriptions, and customer service to reduce returns.', 'high', NULL, 'active', '2026-02-04 06:53:15', '2026-02-04 06:53:15'),
(81, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 83.07% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'active', '2026-02-04 06:53:15', '2026-02-04 06:53:15'),
(82, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the threshold of 10%. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'active', '2026-02-07 13:14:44', '2026-02-07 13:14:44'),
(83, 4, 'alert', 'High Refund/Return Rate', 'Your refund/return rate is 20.00%. Review product quality, descriptions, and customer service to reduce returns.', 'high', NULL, 'active', '2026-02-07 13:14:44', '2026-02-07 13:14:44'),
(84, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 83.07% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'active', '2026-02-07 13:14:44', '2026-02-07 13:14:44'),
(85, 4, 'alert', 'High Customer Churn Rate', 'Your churn rate is 66.67%, which is above the threshold of 10%. Focus on improving customer satisfaction and retention strategies.', 'critical', NULL, 'active', '2026-02-09 11:32:23', '2026-02-09 11:32:23'),
(86, 4, 'alert', 'High Refund/Return Rate', 'Your refund/return rate is 23.08%. Review product quality, descriptions, and customer service to reduce returns.', 'high', NULL, 'active', '2026-02-09 11:32:23', '2026-02-09 11:32:23'),
(87, 4, 'alert', 'Declining Sales Trend', 'Sales have decreased by 83.07% compared to last month. Review marketing strategies and product performance.', 'high', NULL, 'active', '2026-02-09 11:32:23', '2026-02-09 11:32:23');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ai_knowledge_base`
--

CREATE TABLE `tbl_ai_knowledge_base` (
  `kb_id` int(11) NOT NULL,
  `seller_id` int(11) DEFAULT NULL COMMENT 'NULL for global knowledge, seller_id for seller-specific',
  `content_type` enum('product','faq','policy','shipping','general') NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `embedding_vector` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Vector embeddings for semantic search (future use)' CHECK (json_valid(`embedding_vector`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_api_integrations`
--

CREATE TABLE `tbl_api_integrations` (
  `integration_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `platform` varchar(50) NOT NULL COMMENT 'Facebook, Google Ads, Instagram, Twitter',
  `api_key` varchar(255) DEFAULT NULL,
  `api_secret` text DEFAULT NULL COMMENT 'Encrypted',
  `access_token` text DEFAULT NULL COMMENT 'Encrypted',
  `refresh_token` text DEFAULT NULL COMMENT 'Encrypted',
  `status` varchar(20) NOT NULL DEFAULT 'inactive' COMMENT 'active, inactive, error',
  `last_sync_at` timestamp NULL DEFAULT NULL,
  `sync_interval` int(11) DEFAULT 3600 COMMENT 'Sync interval in seconds (default 1 hour)',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_api_keys`
--

CREATE TABLE `tbl_api_keys` (
  `id` int(11) NOT NULL,
  `key_name` varchar(255) NOT NULL,
  `key_hash` varchar(64) NOT NULL,
  `key_prefix` varchar(20) NOT NULL,
  `permissions` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `last_used_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_api_keys`
--

INSERT INTO `tbl_api_keys` (`id`, `key_name`, `key_hash`, `key_prefix`, `permissions`, `created_by`, `created_at`, `last_used_at`, `is_active`) VALUES
(1, 'core1', 'c3a04285fbb2311bfe2623efcd254c45d967c01602ea19ddcff2d3200b353aeb', 'bridge_b9451615...', '[\"products:read\",\"orders:read\",\"customers:read\",\"analytics:read\",\"inventory:read\",\"products:write\",\"inventory:write\"]', 1, '2026-02-02 13:03:29', NULL, 0),
(2, 'core1', '0eadbadf9ec469e5e99beacef5d5f8a1ef88045bb9144d8e9804ee7e8ced5886', 'bridge_f221f4d5...', '[\"products:read\",\"orders:read\",\"customers:read\",\"analytics:read\",\"inventory:read\",\"products:write\",\"inventory:write\"]', 1, '2026-02-02 14:25:17', NULL, 0),
(3, 'core2', '36d0307d59b4af7cc9b81d6ed5254ab34e49ac8730f7ebd1c64e9a3ee263c8ad', 'bridge_144fd6cb...', '[\"products:read\",\"orders:read\",\"customers:read\",\"analytics:read\",\"inventory:read\",\"products:write\",\"inventory:write\"]', 1, '2026-02-02 14:41:20', '2026-02-02 15:01:18', 0),
(4, 'core1', '260fb61e6de3a0d20c0b713d9d62a6d9c11dc7fc7bd801c826fa991dfd3d4b69', 'bridge_4603d982...', '[\"products:read\",\"orders:read\",\"customers:read\",\"analytics:read\",\"inventory:read\",\"products:write\",\"inventory:write\"]', 1, '2026-02-02 15:23:05', NULL, 0),
(5, 'core1', 'c11bc3bcce6f56b729c3aeede7fd60058b9c37dcbd519920a98e3261da49def1', 'bridge_86a3f0a7...', '[\"products:read\",\"orders:read\",\"customers:read\",\"analytics:read\",\"inventory:read\",\"products:write\",\"inventory:write\"]', 1, '2026-02-02 15:39:09', NULL, 1),
(6, 'core2', '323141e07a1105c565c6286393062668f44e355511ba0c11879ef985a1cdcd71', 'bridge_fabb834f...', '[\"products:read\",\"orders:read\",\"customers:read\",\"analytics:read\",\"inventory:read\",\"products:write\",\"inventory:write\"]', 1, '2026-02-02 15:39:35', '2026-02-02 16:02:36', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_api_request_log`
--

CREATE TABLE `tbl_api_request_log` (
  `log_id` bigint(20) NOT NULL,
  `token_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `endpoint` varchar(255) NOT NULL,
  `method` varchar(10) NOT NULL COMMENT 'GET, POST, PUT, DELETE',
  `request_ip` varchar(45) DEFAULT NULL,
  `response_code` int(3) DEFAULT NULL,
  `response_time_ms` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_automation_rules`
--

CREATE TABLE `tbl_automation_rules` (
  `rule_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `rule_name` varchar(255) NOT NULL,
  `metric_type` varchar(50) NOT NULL COMMENT 'CAC, CLV, conversion_rate, churn_rate, etc.',
  `condition` varchar(20) NOT NULL COMMENT 'above, below, equals',
  `threshold_value` decimal(10,2) NOT NULL,
  `action_type` varchar(50) NOT NULL COMMENT 'email, notification, tag_customer, etc.',
  `action_config` text DEFAULT NULL COMMENT 'JSON configuration for action',
  `is_active` int(1) NOT NULL DEFAULT 1,
  `last_triggered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_automation_rules`
--

INSERT INTO `tbl_automation_rules` (`rule_id`, `seller_id`, `rule_name`, `metric_type`, `condition`, `threshold_value`, `action_type`, `action_config`, `is_active`, `last_triggered_at`, `created_at`, `updated_at`) VALUES
(1, 4, 'revenue', 'revenue', 'above', 1.00, 'tag_customer', '{\"email\":\"\",\"message\":\"\"}', 1, NULL, '2026-01-07 08:08:42', '2026-01-16 09:27:35');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bridge_settings`
--

CREATE TABLE `tbl_bridge_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_bridge_settings`
--

INSERT INTO `tbl_bridge_settings` (`id`, `setting_key`, `setting_value`, `created_at`, `updated_at`) VALUES
(1, 'bridge_core1_api_key', 'bridge_86a3f0a752001c565234015b713801e32dffe29bf2d2f22c4434f645393ea5a6', '2026-02-02 13:07:50', '2026-02-02 15:39:21'),
(2, 'bridge_core2_api_key', 'bridge_fabb834f72badb4a3635427bf3dae6c64d1ab53840a714664ff8bffcbc628821', '2026-02-02 14:41:41', '2026-02-02 15:39:51');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cache`
--

CREATE TABLE `tbl_cache` (
  `id` int(11) NOT NULL,
  `cache_key` varchar(100) NOT NULL,
  `cache_data` longtext DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_cache`
--

INSERT INTO `tbl_cache` (`id`, `cache_key`, `cache_data`, `created_at`, `updated_at`) VALUES
(1, 'commission_rates', '{\"success\":true,\"timestamp\":\"2026-02-02 04:46:10\",\"rates\":{\"global_rate\":10,\"category_rates\":[{\"id\":7,\"category\":\"all\",\"commission_rate\":\"10.00\",\"created_at\":\"2025-09-08 16:25:33\"},{\"id\":8,\"category\":\"electronics\",\"commission_rate\":\"15.00\",\"created_at\":\"2025-09-08 16:25:33\"},{\"id\":9,\"category\":\"fashion\",\"commission_rate\":\"6.00\",\"created_at\":\"2025-09-08 16:25:33\"},{\"id\":10,\"category\":\"beauty\",\"commission_rate\":\"10.00\",\"created_at\":\"2025-09-26 14:02:36\"}],\"seller_rates\":[],\"product_rates\":[],\"tier_rates\":[]},\"rules\":{\"priority\":[\"category\",\"tier\",\"global\"],\"description\":\"Category > Tier-based > Global rate\"}}', '2026-02-02 09:04:10', '2026-02-02 12:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_color`
--

CREATE TABLE `tbl_color` (
  `color_id` int(11) NOT NULL,
  `color_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_color`
--

INSERT INTO `tbl_color` (`color_id`, `color_name`) VALUES
(1, 'Red'),
(2, 'Black'),
(3, 'Blue'),
(4, 'Yellow'),
(5, 'Green'),
(6, 'White'),
(7, 'Orange'),
(8, 'Brown'),
(9, 'Tan'),
(10, 'Pink'),
(11, 'Mixed'),
(12, 'Lightblue'),
(13, 'Violet'),
(14, 'Light Purple'),
(15, 'Salmon'),
(16, 'Gold'),
(17, 'Gray'),
(18, 'Ash'),
(19, 'Maroon'),
(20, 'Silver'),
(21, 'Dark Clay'),
(22, 'Cognac'),
(23, 'Coffee'),
(24, 'Charcoal'),
(25, 'Navy'),
(26, 'Fuchsia'),
(27, 'Olive'),
(28, 'Burgundy'),
(29, 'Midnight Blue'),
(30, 'Graphite Black'),
(31, 'Indie Black');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_conversations`
--

CREATE TABLE `tbl_conversations` (
  `conversation_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL COMMENT 'Foreign key to tbl_customer',
  `seller_id` int(11) DEFAULT NULL COMMENT 'Foreign key to tbl_seller, NULL for platform support',
  `subject` varchar(255) DEFAULT NULL COMMENT 'Conversation subject/title',
  `order_reference` varchar(100) DEFAULT NULL COMMENT 'Related order payment_id if any',
  `last_message_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ai_enabled` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Whether AI chatbot is enabled for this conversation',
  `status` enum('active','closed','escalated') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_conversations`
--

INSERT INTO `tbl_conversations` (`conversation_id`, `customer_id`, `seller_id`, `subject`, `order_reference`, `last_message_at`, `ai_enabled`, `status`, `created_at`) VALUES
(1, 52, 4, NULL, NULL, '2026-01-30 12:12:46', 1, 'escalated', '2026-01-24 04:52:05'),
(2, 52, 4, 'Test conversation from debug page', NULL, '2026-01-24 05:07:52', 1, 'active', '2026-01-24 05:07:52'),
(3, 52, 4, 'Test conversation from debug page', NULL, '2026-01-24 05:07:52', 1, 'active', '2026-01-24 05:07:52'),
(4, 74, 4, 'Inquiry about: Under Armour Men\'s Sportstyle Left Chest Short Sleeve T-shirt', NULL, '2026-02-09 03:11:20', 1, 'active', '2026-01-30 13:07:09'),
(5, 91, 4, 'Inquiry about: Under Armour Men\'s Sportstyle Left Chest Short Sleeve T-shirt', NULL, '2026-02-09 12:24:59', 1, 'active', '2026-02-09 12:24:59');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_country`
--

CREATE TABLE `tbl_country` (
  `country_id` int(11) NOT NULL,
  `country_name` varchar(100) NOT NULL DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `tbl_country`
--

INSERT INTO `tbl_country` (`country_id`, `country_name`) VALUES
(1, 'Afghanistan'),
(2, 'Albania'),
(3, 'Algeria'),
(4, 'American Samoa'),
(5, 'Andorra'),
(6, 'Angola'),
(7, 'Anguilla'),
(8, 'Antarctica'),
(9, 'Antigua and Barbuda'),
(10, 'Argentina'),
(11, 'Armenia'),
(12, 'Aruba'),
(13, 'Australia'),
(14, 'Austria'),
(15, 'Azerbaijan'),
(16, 'Bahamas'),
(17, 'Bahrain'),
(18, 'Bangladesh'),
(19, 'Barbados'),
(20, 'Belarus'),
(21, 'Belgium'),
(22, 'Belize'),
(23, 'Benin'),
(24, 'Bermuda'),
(25, 'Bhutan'),
(26, 'Bolivia'),
(27, 'Bosnia and Herzegovina'),
(28, 'Botswana'),
(29, 'Bouvet Island'),
(30, 'Brazil'),
(31, 'British Indian Ocean Territory'),
(32, 'Brunei Darussalam'),
(33, 'Bulgaria'),
(34, 'Burkina Faso'),
(35, 'Burundi'),
(36, 'Cambodia'),
(37, 'Cameroon'),
(38, 'Canada'),
(39, 'Cape Verde'),
(40, 'Cayman Islands'),
(41, 'Central African Republic'),
(42, 'Chad'),
(43, 'Chile'),
(44, 'China'),
(45, 'Christmas Island'),
(46, 'Cocos (Keeling) Islands'),
(47, 'Colombia'),
(48, 'Comoros'),
(49, 'Congo'),
(50, 'Cook Islands'),
(51, 'Costa Rica'),
(52, 'Croatia (Hrvatska)'),
(53, 'Cuba'),
(54, 'Cyprus'),
(55, 'Czech Republic'),
(56, 'Denmark'),
(57, 'Djibouti'),
(58, 'Dominica'),
(59, 'Dominican Republic'),
(60, 'East Timor'),
(61, 'Ecuador'),
(62, 'Egypt'),
(63, 'El Salvador'),
(64, 'Equatorial Guinea'),
(65, 'Eritrea'),
(66, 'Estonia'),
(67, 'Ethiopia'),
(68, 'Falkland Islands (Malvinas)'),
(69, 'Faroe Islands'),
(70, 'Fiji'),
(71, 'Finland'),
(72, 'France'),
(73, 'France, Metropolitan'),
(74, 'French Guiana'),
(75, 'French Polynesia'),
(76, 'French Southern Territories'),
(77, 'Gabon'),
(78, 'Gambia'),
(79, 'Georgia'),
(80, 'Germany'),
(81, 'Ghana'),
(82, 'Gibraltar'),
(83, 'Guernsey'),
(84, 'Greece'),
(85, 'Greenland'),
(86, 'Grenada'),
(87, 'Guadeloupe'),
(88, 'Guam'),
(89, 'Guatemala'),
(90, 'Guinea'),
(91, 'Guinea-Bissau'),
(92, 'Guyana'),
(93, 'Haiti'),
(94, 'Heard and Mc Donald Islands'),
(95, 'Honduras'),
(96, 'Hong Kong'),
(97, 'Hungary'),
(98, 'Iceland'),
(99, 'India'),
(100, 'Isle of Man'),
(101, 'Indonesia'),
(102, 'Iran (Islamic Republic of)'),
(103, 'Iraq'),
(104, 'Ireland'),
(105, 'Israel'),
(106, 'Italy'),
(107, 'Ivory Coast'),
(108, 'Jersey'),
(109, 'Jamaica'),
(110, 'Japan'),
(111, 'Jordan'),
(112, 'Kazakhstan'),
(113, 'Kenya'),
(114, 'Kiribati'),
(115, 'Korea, Democratic People\'s Republic of'),
(116, 'Korea, Republic of'),
(117, 'Kosovo'),
(118, 'Kuwait'),
(119, 'Kyrgyzstan'),
(120, 'Lao People\'s Democratic Republic'),
(121, 'Latvia'),
(122, 'Lebanon'),
(123, 'Lesotho'),
(124, 'Liberia'),
(125, 'Libyan Arab Jamahiriya'),
(126, 'Liechtenstein'),
(127, 'Lithuania'),
(128, 'Luxembourg'),
(129, 'Macau'),
(130, 'Macedonia'),
(131, 'Madagascar'),
(132, 'Malawi'),
(133, 'Malaysia'),
(134, 'Maldives'),
(135, 'Mali'),
(136, 'Malta'),
(137, 'Marshall Islands'),
(138, 'Martinique'),
(139, 'Mauritania'),
(140, 'Mauritius'),
(141, 'Mayotte'),
(142, 'Mexico'),
(143, 'Micronesia, Federated States of'),
(144, 'Moldova, Republic of'),
(145, 'Monaco'),
(146, 'Mongolia'),
(147, 'Montenegro'),
(148, 'Montserrat'),
(149, 'Morocco'),
(150, 'Mozambique'),
(151, 'Myanmar'),
(152, 'Namibia'),
(153, 'Nauru'),
(154, 'Nepal'),
(155, 'Netherlands'),
(156, 'Netherlands Antilles'),
(157, 'New Caledonia'),
(158, 'New Zealand'),
(159, 'Nicaragua'),
(160, 'Niger'),
(161, 'Nigeria'),
(162, 'Niue'),
(163, 'Norfolk Island'),
(164, 'Northern Mariana Islands'),
(165, 'Norway'),
(166, 'Oman'),
(167, 'Pakistan'),
(168, 'Palau'),
(169, 'Palestine'),
(170, 'Panama'),
(171, 'Papua New Guinea'),
(172, 'Paraguay'),
(173, 'Peru'),
(174, 'Philippines'),
(175, 'Pitcairn'),
(176, 'Poland'),
(177, 'Portugal'),
(178, 'Puerto Rico'),
(179, 'Qatar'),
(180, 'Reunion'),
(181, 'Romania'),
(182, 'Russian Federation'),
(183, 'Rwanda'),
(184, 'Saint Kitts and Nevis'),
(185, 'Saint Lucia'),
(186, 'Saint Vincent and the Grenadines'),
(187, 'Samoa'),
(188, 'San Marino'),
(189, 'Sao Tome and Principe'),
(190, 'Saudi Arabia'),
(191, 'Senegal'),
(192, 'Serbia'),
(193, 'Seychelles'),
(194, 'Sierra Leone'),
(195, 'Singapore'),
(196, 'Slovakia'),
(197, 'Slovenia'),
(198, 'Solomon Islands'),
(199, 'Somalia'),
(200, 'South Africa'),
(201, 'South Georgia South Sandwich Islands'),
(202, 'Spain'),
(203, 'Sri Lanka'),
(204, 'St. Helena'),
(205, 'St. Pierre and Miquelon'),
(206, 'Sudan'),
(207, 'Suriname'),
(208, 'Svalbard and Jan Mayen Islands'),
(209, 'Swaziland'),
(210, 'Sweden'),
(211, 'Switzerland'),
(212, 'Syrian Arab Republic'),
(213, 'Taiwan'),
(214, 'Tajikistan'),
(215, 'Tanzania, United Republic of'),
(216, 'Thailand'),
(217, 'Togo'),
(218, 'Tokelau'),
(219, 'Tonga'),
(220, 'Trinidad and Tobago'),
(221, 'Tunisia'),
(222, 'Turkey'),
(223, 'Turkmenistan'),
(224, 'Turks and Caicos Islands'),
(225, 'Tuvalu'),
(226, 'Uganda'),
(227, 'Ukraine'),
(228, 'United Arab Emirates'),
(229, 'United Kingdom'),
(230, 'United States'),
(231, 'United States minor outlying islands'),
(232, 'Uruguay'),
(233, 'Uzbekistan'),
(234, 'Vanuatu'),
(235, 'Vatican City State'),
(236, 'Venezuela'),
(237, 'Vietnam'),
(238, 'Virgin Islands (British)'),
(239, 'Virgin Islands (U.S.)'),
(240, 'Wallis and Futuna Islands'),
(241, 'Western Sahara'),
(242, 'Yemen'),
(243, 'Zaire'),
(244, 'Zambia'),
(245, 'Zimbabwe');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customer`
--

CREATE TABLE `tbl_customer` (
  `cust_id` int(11) NOT NULL,
  `cust_name` varchar(100) NOT NULL,
  `cust_cname` varchar(100) NOT NULL,
  `cust_email` varchar(100) NOT NULL,
  `cust_photo` varchar(255) DEFAULT NULL,
  `cust_phone` varchar(50) NOT NULL,
  `cust_country` int(11) NOT NULL,
  `cust_address` text NOT NULL,
  `cust_city` varchar(100) NOT NULL,
  `cust_state` varchar(100) NOT NULL,
  `cust_zip` varchar(30) NOT NULL,
  `cust_b_name` varchar(100) NOT NULL,
  `cust_b_cname` varchar(100) NOT NULL,
  `cust_b_phone` varchar(50) NOT NULL,
  `cust_b_country` int(11) NOT NULL,
  `cust_b_address` text NOT NULL,
  `cust_b_city` varchar(100) NOT NULL,
  `cust_b_state` varchar(100) NOT NULL,
  `cust_b_zip` varchar(30) NOT NULL,
  `cust_s_name` varchar(100) NOT NULL,
  `cust_s_cname` varchar(100) NOT NULL,
  `cust_s_phone` varchar(50) NOT NULL,
  `cust_s_country` int(11) NOT NULL,
  `cust_s_address` text NOT NULL,
  `cust_s_city` varchar(100) NOT NULL,
  `cust_s_state` varchar(100) NOT NULL,
  `cust_s_zip` varchar(30) NOT NULL,
  `cust_password` varchar(100) NOT NULL,
  `cust_token` varchar(255) NOT NULL,
  `cust_datetime` varchar(100) NOT NULL,
  `cust_timestamp` varchar(100) NOT NULL,
  `cust_status` int(1) NOT NULL,
  `first_purchase_date` date DEFAULT NULL,
  `last_purchase_date` date DEFAULT NULL,
  `total_spent` decimal(10,2) DEFAULT 0.00,
  `order_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_customer`
--

INSERT INTO `tbl_customer` (`cust_id`, `cust_name`, `cust_cname`, `cust_email`, `cust_photo`, `cust_phone`, `cust_country`, `cust_address`, `cust_city`, `cust_state`, `cust_zip`, `cust_b_name`, `cust_b_cname`, `cust_b_phone`, `cust_b_country`, `cust_b_address`, `cust_b_city`, `cust_b_state`, `cust_b_zip`, `cust_s_name`, `cust_s_cname`, `cust_s_phone`, `cust_s_country`, `cust_s_address`, `cust_s_city`, `cust_s_state`, `cust_s_zip`, `cust_password`, `cust_token`, `cust_datetime`, `cust_timestamp`, `cust_status`, `first_purchase_date`, `last_purchase_date`, `total_spent`, `order_count`) VALUES
(52, 'Rex', '', 'rex@gmail.com', NULL, '09212211352', 174, 'munoz', 'quezon city', 'metro manila', '5443', 'rex', 'n/a', '09876543210', 174, 'munoz', 'quezon city', 'metro manila', '2122', 'rex', 'n/a', '09876543210', 174, 'munoz', 'quezon city', 'metro manila', '1212', '$2y$12$xIH6twtZ3GiKHBg88zwtqupdpxfLPgU//DTto8d8u1Y3i0WaPeHiK', '709f2d9b883ba968db8b00bbddb53bd1', '2025-10-13 01:24:29', '1769265702', 1, NULL, NULL, 0.00, 0),
(53, 'Rose Ann', '', 'roseann@gmail.com', NULL, '0932763272', 174, 'batasan hills', 'quezon city', 'metro manila', '8932', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '435599a6845186f3ba42dca51174e8a4', 'a67786f5aa243d31e0526032b8a4b9e8', '2025-10-13 01:45:24', '1760334324', 1, NULL, NULL, 0.00, 0),
(54, 'John Luis', '', 'johnluis@gmail.com', NULL, '0937426623', 174, 'novaliches', 'quezon city', 'metro manila', '4545', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '92f9dce9991856329c94744f402a54d8', 'e47d9e95868706a21066a881dd7e8a3c', '2025-10-13 01:47:13', '1760334433', 1, NULL, NULL, 0.00, 0),
(55, 'Roshairo', '', 'roshairo@gmail.com', NULL, '0923763437', 174, 'camarin', 'caloocan city', 'metro manila', '6383', 'roshairo', 'roshairo', '26575623167', 174, 'camarin', 'caloocan', 'metro manila', '3232', 'roshairo', 'roshairo', '26575623167', 174, 'camarin', 'caloocan', 'metro manila', '3232', 'f1cf6241873004fb6e1cff9c54539f63', '92d8d5f4dc0ce0465558f5e58d55f377', '2025-10-13 01:49:57', '1760334597', 1, NULL, NULL, 0.00, 0),
(56, 'Ian Dominic', '', 'iandominic@gmail.com', NULL, '0987346723', 174, 'bagong silang', 'caloocan city', 'metro manila', '5332', 'ian dominic', 'n/a', '0987654321', 174, 'bagong silang', 'caloocan city', 'metro manila', '4834', 'ian dominic', 'n/a', '0987654321', 174, 'bagong silang', 'caloocan city', 'metro manila', '4834', '46a16ce85d6331092a470807ad834af4', 'a6868f069eaa091bc9607da9ce8a9117', '2025-10-13 01:56:02', '1760334962', 1, NULL, NULL, 0.00, 0),
(75, 'John Luis S. Mollera', '', 'molleraluis@gmail.com', NULL, '09267052587', 174, '115 Idang St Brgy Sta Monica Novaliches Quezon City', 'Quezon City', 'Metro Manila', '1117', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$97BdRN2p93oOeS4vW2/QSeXo8zHszETqEn9B6FaSVY5qYU63v.LVq', '', '2026-02-02 11:21:36', '1770002496', 1, NULL, NULL, 0.00, 0),
(76, 'john', '', 'johndaruca29@gmail.com', NULL, '09853696904', 174, 'johndaruca29@gmail.com', 'Quezon', 'Manila', '4000', 'john', 'None', '09853696904', 174, 'johndaruca29@gmail.com', 'Quezon', 'Manila', '4000', 'john', 'None', '09853696904', 174, 'johndaruca29@gmail.com', 'Quezon', 'Manila', '4000', '$2y$12$7fpGXsx5I.N7W40MNIpXo.CQSphNBr81U2U6cFbWH.61C5Cw1UVqC', '', '2026-02-02 01:02:01', '1770008521', 1, NULL, NULL, 0.00, 0),
(77, 'Roshairo Romero L. ', 'RRS', 'romeroroshairo@gmail.com', NULL, '09603635639', 174, '7108 brgy 178 petchayan hills view Camarin cal city', 'Caloocan', 'NCR', '1425', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$Hh8fbMmXMUev7hKyuMhCv.TIQOj2S4oJXUs9lZOgEWbWXsxCzdZA2', '62c270f367565fe79c6f4c72f0972b72', '2026-02-03 08:27:54', '1770078474', 0, NULL, NULL, 0.00, 0),
(78, 'Luis', '', 'luis@gmail.com', NULL, '1234567890', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$Fm8SgCjda/fH5nwyMv7ZIe27Ja3/F3CUErqomk8Pp4CiObypVsBLu', '', '2026-02-09 08:04:11', '1770638651', 1, NULL, NULL, 0.00, 0),
(79, 'Carlito', '', 'carlito@gmail.com', NULL, '0987654321', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$wcq0.cEJ3CG00OjDKckdYuYGBY9Qya6WMCQAG8gOyFO7xU//7flRa', '', '2026-02-09 08:04:11', '1770638651', 1, NULL, NULL, 0.00, 0),
(80, 'Maria Juana', '', 'mariajuana@gmail.com', NULL, '09876543210', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$kWOnbR67UuBlljavfSPlPusqxzFbfpN78kqdOz5vVzgNZxuH4mAxG', '', '2026-02-09 08:04:11', '1770638651', 1, NULL, NULL, 0.00, 0),
(81, 'Purificacion', '', 'purificacion@gmail.com', NULL, '096732673232', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$/dWCXoeObNrf/LEYpIR2GuxS6BYr2k3kaL.51FpprDRD01EgaW/e6', '', '2026-02-09 08:04:11', '1770638651', 1, NULL, NULL, 0.00, 0),
(82, 'Asus', '', 'asus@gmail.com', NULL, '4242342', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$8qhAlNuy7nSMxujOcP81UOmSaIbMh0jdFHdG0De6ovukZfqWu0TBu', '', '2026-02-09 08:04:11', '1770638651', 1, NULL, NULL, 0.00, 0),
(83, 'Test Seller', '', 'testseller@example.com', NULL, '1234567890', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$NUb/zJA/jqB/V5QBWpvrtuKYi.jatTTQFvq5V3kU8mzikTZ4dBPLK', '', '2026-02-09 08:04:11', '1770638651', 1, NULL, NULL, 0.00, 0),
(84, 'Vitor', '', 'vitor@gmail.com', NULL, '1234567890', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$UKHAaroEg5vUlW7LDYhFfej0vgmzGTUJ2mVLCicV2WEBwyKw5KO5y', '', '2026-02-09 08:04:11', '1770638651', 1, NULL, NULL, 0.00, 0),
(85, 'Test Seller', '', 'testseller4224@example.com', NULL, '1234567890', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$WWKzY0zUf6JsrwzRCE5h1OrPBOulQjzftepRxVKdd0pNlTEfz6N46', '', '2026-02-09 08:04:11', '1770638651', 1, NULL, NULL, 0.00, 0),
(86, 'roy', '', 'roy@gmail.com', NULL, '0987654322', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$d1q1UMZuizzePFfDVYmYPuff2WdIKWmYlX4nrCyW4eW78HKg3pJy2', '', '2026-02-09 08:04:11', '1770638651', 1, NULL, NULL, 0.00, 0),
(87, 'seller@gmail.com', '', 'seller@gmail.com', NULL, '1234567890', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$mXzcs3kQMYi9N09XULBTvOHW5bZtNrK/40mxRxeRJ8Rf2aWAKFgeC', '', '2026-02-09 08:04:11', '1770638651', 1, NULL, NULL, 0.00, 0),
(88, 'Test Seller', '', 'test_seller@gmail.com', NULL, '0912345678', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$E74Y0XmZ6faKI33jkKzBFeFNhRsVawce1sqT7EfbgvckhS0YfLQpi', '', '2026-02-09 08:04:11', '1770638651', 1, NULL, NULL, 0.00, 0),
(89, 'er', '', 'er@gmail.com', NULL, '343443', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$lCOob9aCZSEQjWq.TvQuZ./MmfEd46Iw7Q2uAYL6fIscZlrILxIiG', '', '2026-02-09 08:04:11', '1770638651', 1, NULL, NULL, 0.00, 0),
(90, 'Rose ann', '', 'radiazdelacruz16@gmail.com', NULL, '09207340385', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$CmkSDh1ax.gD3xQGqlrKZuHdzn70U5OiyvGMH0OiR.LeAjXxyKN9q', '', '2026-02-09 08:04:11', '1770638651', 1, NULL, NULL, 0.00, 0),
(91, 'Rex', '', 'takahatashun2014@gmail.com', NULL, '09212211352', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '', '', '', 0, '', '', '', '', '$2y$12$mxi/U/lRsOTqa66dOmcsMepL7AxMZGTt3AO.J2ZBGZhgYLXZ9AnA6', '', '2026-02-09 08:21:29', '1770639689', 1, NULL, NULL, 0.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customer_message`
--

CREATE TABLE `tbl_customer_message` (
  `customer_message_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `order_detail` text NOT NULL,
  `cust_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customer_satisfaction`
--

CREATE TABLE `tbl_customer_satisfaction` (
  `satisfaction_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `payment_id` varchar(255) DEFAULT NULL,
  `csat_score` int(1) DEFAULT NULL COMMENT '1-5',
  `nps_score` int(2) DEFAULT NULL COMMENT '0-10',
  `feedback` text DEFAULT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customer_vouchers`
--

CREATE TABLE `tbl_customer_vouchers` (
  `id` int(11) NOT NULL,
  `cust_id` int(11) NOT NULL,
  `voucher_id` int(11) NOT NULL,
  `claimed_at` timestamp NULL DEFAULT current_timestamp(),
  `times_used` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_end_category`
--

CREATE TABLE `tbl_end_category` (
  `ecat_id` int(11) NOT NULL,
  `ecat_name` varchar(255) NOT NULL,
  `mcat_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_end_category`
--

INSERT INTO `tbl_end_category` (`ecat_id`, `ecat_name`, `mcat_id`) VALUES
(1, 'Headwear ', 1),
(2, 'Sunglasses', 1),
(3, 'Watches', 1),
(4, 'Sandals', 2),
(5, 'Boots', 2),
(6, 'Tops', 3),
(7, 'T-Shirt', 3),
(8, 'Watches', 4),
(9, 'Sunglasses', 4),
(11, 'Sports Shoes', 2),
(12, 'Sandals', 6),
(13, 'Flat Shoes', 6),
(14, 'Hoodies', 7),
(15, 'Coats & Jackets', 7),
(16, 'Pants', 8),
(17, 'Jeans', 8),
(18, 'Joggers', 8),
(19, 'Shorts', 8),
(20, 'T-shirts', 9),
(21, 'Casual Shirts', 9),
(22, 'Formal Shirts', 9),
(23, 'Polo Shirts', 9),
(24, 'Vests', 9),
(25, 'Casual Shoes', 2),
(26, 'Boys', 10),
(27, 'Girls', 10),
(28, 'Boys', 11),
(29, 'Girls', 11),
(30, 'Boys', 12),
(31, 'Girls', 12),
(32, 'Dresses', 7),
(33, 'Tops', 7),
(34, 'T-Shirts & Vests', 7),
(35, 'Pants & Leggings', 7),
(36, 'Sportswear', 7),
(37, 'Plus Size Clothing', 7),
(38, 'Socks & Hosiery', 7),
(39, 'Fragrance', 3),
(40, 'Skincare', 3),
(41, 'Hair Care', 3),
(42, 'Jewellery', 4),
(43, 'Eyes Care', 3),
(44, 'Lips', 3),
(45, 'Face Care', 3),
(46, 'Gift Sets', 3),
(47, 'Scarves & Headwear', 4),
(48, 'Multipacks', 4),
(49, 'Other Accessories', 4),
(50, 'Pumps', 6),
(51, 'Sneakers', 6),
(52, 'Sports Shoes', 6),
(53, 'Boots', 6),
(54, 'Comfort Shoes', 6),
(55, 'Slippers & Casual Shoes', 6),
(56, 'Formal Shoes', 2),
(57, 'Belts', 1),
(58, 'Multipacks', 1),
(59, 'Other Accessories', 1),
(60, 'Bags', 4),
(61, 'Cell Phone and Accessories', 14),
(62, 'Headphones', 14),
(63, 'Security and Surveillance', 14),
(64, 'Television and Video', 14),
(65, 'GPS and Navigation', 14),
(66, 'Home Audio', 14),
(67, 'Computer Components', 15),
(68, 'Computers and Tablets', 15),
(69, 'Laptops & Accessories', 15),
(70, 'Printer and Monitors', 15),
(71, 'External Components', 15),
(72, 'Networking Products', 15),
(73, 'Medical Supplies and Equipment', 16),
(74, 'Oral Care', 16),
(75, 'Vision Care', 16),
(76, 'Vitamins and Dietary Supplements', 16),
(77, 'Baby and Child Care', 17),
(78, 'Household Supplies', 17),
(79, 'Stationery and Gift Wrapping Supplies', 17),
(84, 'Basketball', 25);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_faq`
--

CREATE TABLE `tbl_faq` (
  `faq_id` int(11) NOT NULL,
  `faq_title` varchar(255) NOT NULL,
  `faq_content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_faq`
--

INSERT INTO `tbl_faq` (`faq_id`, `faq_title`, `faq_content`) VALUES
(1, 'How to find an item?', '<h3 class=\"checkout-complete-box font-bold txt16\" style=\"box-sizing: inherit; text-rendering: optimizeLegibility; margin: 0.2rem 0px 0.5rem; padding: 0px; line-height: 1.4; background-color: rgb(250, 250, 250);\"><font color=\"#222222\" face=\"opensans, Helvetica Neue, Helvetica, Helvetica, Arial, sans-serif\"><span style=\"font-size: 15.7143px;\">We have a wide range of fabulous products to choose from.</span></font></h3><h3 class=\"checkout-complete-box font-bold txt16\" style=\"box-sizing: inherit; text-rendering: optimizeLegibility; margin: 0.2rem 0px 0.5rem; padding: 0px; line-height: 1.4; background-color: rgb(250, 250, 250);\"><span style=\"font-size: 15.7143px; color: rgb(34, 34, 34); font-family: opensans, \"Helvetica Neue\", Helvetica, Helvetica, Arial, sans-serif;\">Tip 1: If you\'re looking for a specific product, use the keyword search box located at the top of the site. Simply type what you are looking for, and prepare to be amazed!</span></h3><h3 class=\"checkout-complete-box font-bold txt16\" style=\"box-sizing: inherit; text-rendering: optimizeLegibility; margin: 0.2rem 0px 0.5rem; padding: 0px; line-height: 1.4; background-color: rgb(250, 250, 250);\"><font color=\"#222222\" face=\"opensans, Helvetica Neue, Helvetica, Helvetica, Arial, sans-serif\"><span style=\"font-size: 15.7143px;\">Tip 2: If you want to explore a category of products, use the Shop Categories in the upper menu, and navigate through your favorite categories where we\'ll feature the best products in each.</span></font><br><br></h3>\r\n'),
(2, 'What is your return policy?', '<p><span style=\"color: rgb(10, 10, 10); font-family: opensans, &quot;Helvetica Neue&quot;, Helvetica, Helvetica, Arial, sans-serif; font-size: 14px; text-align: center;\">You have 15 days to make a refund request after your order has been delivered.</span><br></p>\r\n'),
(3, ' I received a defective/damaged item, can I get a refund?', '<p>In case the item you received is damaged or defective, you could return an item in the same condition as you received it with the original box and/or packaging intact. Once we receive the returned item, we will inspect it and if the item is found to be defective or damaged, we will process the refund along with any shipping fees incurred.<br></p>\r\n'),
(4, 'When are â€˜Returnsâ€™ not possible?', '<p class=\"a  \" style=\"box-sizing: inherit; text-rendering: optimizeLegibility; line-height: 1.6; margin-bottom: 0.714286rem; padding: 0px; font-size: 14px; color: rgb(10, 10, 10); font-family: opensans, &quot;Helvetica Neue&quot;, Helvetica, Helvetica, Arial, sans-serif; background-color: rgb(250, 250, 250);\">There are a few certain scenarios where it is difficult for us to support returns:</p><ol style=\"box-sizing: inherit; line-height: 1.6; margin-right: 0px; margin-bottom: 0px; margin-left: 1.25rem; padding: 0px; list-style-position: outside; color: rgb(10, 10, 10); font-family: opensans, &quot;Helvetica Neue&quot;, Helvetica, Helvetica, Arial, sans-serif; font-size: 14px; background-color: rgb(250, 250, 250);\"><li style=\"box-sizing: inherit; margin: 0px; padding: 0px; font-size: inherit;\">Return request is made outside the specified time frame, of 15 days from delivery.</li><li style=\"box-sizing: inherit; margin: 0px; padding: 0px; font-size: inherit;\">Product is used, damaged, or is not in the same condition as you received it.</li><li style=\"box-sizing: inherit; margin: 0px; padding: 0px; font-size: inherit;\">Specific categories like innerwear, lingerie, socks and clothing freebies etc.</li><li style=\"box-sizing: inherit; margin: 0px; padding: 0px; font-size: inherit;\">Defective products which are covered under the manufacturer\'s warranty.</li><li style=\"box-sizing: inherit; margin: 0px; padding: 0px; font-size: inherit;\">Any consumable item which has been used or installed.</li><li style=\"box-sizing: inherit; margin: 0px; padding: 0px; font-size: inherit;\">Products with tampered or missing serial numbers.</li><li style=\"box-sizing: inherit; margin: 0px; padding: 0px; font-size: inherit;\">Anything missing from the package you\'ve received including price tags, labels, original packing, freebies and accessories.</li><li style=\"box-sizing: inherit; margin: 0px; padding: 0px; font-size: inherit;\">Fragile items, hygiene related items.</li></ol>\r\n'),
(5, 'What are the items that cannot be returned?', '<p>The items that can not be returned are:</p><p>Clearance items clearly marked as such and displaying a No-Return Policy<br></p><p>When the offer notes states so specifically are items that cannot be returned.</p><p>Items that fall into the below product types-</p><ul><li>Underwear</li><li>Lingerie</li><li>Socks</li><li>Software</li><li>Music albums</li><li>Books</li><li>Swimwear</li><li>Beauty &amp; Fragrances</li><li>Hosiery</li></ul><p>Also, any consumable items that are used or installed cannot be returned. As outlined in consumer Protection Rights and concerning section on non-returnable items<br></p>');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_fulfillment_center`
--

CREATE TABLE `tbl_fulfillment_center` (
  `center_id` int(11) NOT NULL,
  `center_name` varchar(255) NOT NULL,
  `center_address` text DEFAULT NULL,
  `center_city` varchar(100) DEFAULT NULL,
  `center_state` varchar(100) DEFAULT NULL,
  `center_country` varchar(100) DEFAULT NULL,
  `center_phone` varchar(50) DEFAULT NULL,
  `center_email` varchar(255) DEFAULT NULL,
  `center_status` int(1) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_fulfillment_center`
--

INSERT INTO `tbl_fulfillment_center` (`center_id`, `center_name`, `center_address`, `center_city`, `center_state`, `center_country`, `center_phone`, `center_email`, `center_status`, `created_at`, `updated_at`) VALUES
(1, 'Manila Fulfillment Center', '123 Logistics Avenue', 'Manila', 'Metro Manila', 'Philippines', '+63-2-1234-5678', 'manila@fulfillment.com', 1, '2025-11-19 05:39:59', '2025-11-19 05:39:59'),
(2, 'Cebu Fulfillment Center', '456 Distribution Road', 'Cebu City', 'Cebu', 'Philippines', '+63-32-2345-6789', 'cebu@fulfillment.com', 1, '2025-11-19 05:39:59', '2025-11-19 05:39:59'),
(3, 'Davao Fulfillment Center', '789 Warehouse Street', 'Davao City', 'Davao del Sur', 'Philippines', '+63-82-3456-7890', 'davao@fulfillment.com', 1, '2025-11-19 05:39:59', '2025-11-19 05:39:59');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_fulfillment_log`
--

CREATE TABLE `tbl_fulfillment_log` (
  `log_id` int(11) NOT NULL,
  `payment_id` varchar(255) NOT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL COMMENT 'status_change, awb_added, shipped, delivered, etc.',
  `old_status` varchar(50) DEFAULT NULL,
  `new_status` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `performed_by` varchar(50) DEFAULT NULL COMMENT 'seller, admin, system',
  `performed_by_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_fulfillment_log`
--

INSERT INTO `tbl_fulfillment_log` (`log_id`, `payment_id`, `seller_id`, `action`, `old_status`, `new_status`, `notes`, `performed_by`, `performed_by_id`, `created_at`) VALUES
(1, '1760335448', 4, 'status_change', 'pending', 'processing', '', 'seller', 4, '2026-01-23 06:09:05'),
(2, '1760335448', 4, 'status_change', 'processing', 'packed', '', 'seller', 4, '2026-01-23 06:09:25'),
(3, '1760412936', 4, 'status_change', 'pending', 'processing', '', 'seller', 4, '2026-01-23 06:11:15'),
(4, '1760335448', 4, 'status_change', 'packed', 'shipped', 'AWB: 54445335', 'seller', 4, '2026-01-23 06:11:31'),
(5, '1760412936', 4, 'status_change', 'processing', 'packed', '', 'seller', 4, '2026-01-23 06:12:10'),
(6, '1760412936', 4, 'status_change', 'packed', 'shipped', 'AWB: 34344', 'seller', 4, '2026-01-23 06:12:20'),
(7, '1760416967', 4, 'status_change', 'pending', 'processing', '', 'seller', 4, '2026-01-23 06:22:36'),
(8, '1760416967', 4, 'status_change', 'processing', 'shipped', 'AWB: 35355454', 'seller', 4, '2026-01-23 06:25:57'),
(9, '1768626816', 4, 'status_change', 'pending', 'packed', '', 'seller', 4, '2026-01-23 06:51:26'),
(10, '1768626816', 4, 'status_change', 'packed', 'shipped', 'AWB: 544334343', 'seller', 4, '2026-01-23 06:51:39'),
(11, '1760418956', 4, 'status_change', 'pending', 'processing', '', 'seller', 4, '2026-01-23 12:38:22'),
(12, '1769777463', 4, 'status_change', 'pending', 'packed', '', 'seller', 4, '2026-01-30 12:52:44'),
(13, '1769777463', 4, 'status_change', 'packed', 'shipped', 'AWB: 12345657', 'seller', 4, '2026-01-30 12:53:32'),
(14, '1769778094', 4, 'status_change', 'pending', 'packed', '', 'seller', 4, '2026-01-30 14:02:00'),
(15, '1760418956', 4, 'status_change', 'processing', 'shipped', 'AWB: 12345657', 'seller', 4, '2026-01-30 14:02:53'),
(16, '1769778094', 4, 'status_change', 'packed', 'shipped', 'AWB: 12345657', 'seller', 4, '2026-01-30 14:03:26'),
(17, '1769867252', 4, 'status_change', 'pending', 'packed', '', 'seller', 4, '2026-01-31 13:49:41'),
(18, '1769867252', 4, 'status_change', 'packed', 'shipped', 'AWB: 12345657', 'seller', 4, '2026-01-31 13:50:14');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_fulfillment_shipment`
--

CREATE TABLE `tbl_fulfillment_shipment` (
  `shipment_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `fulfillment_center_id` int(11) NOT NULL,
  `shipment_date` date NOT NULL,
  `expected_arrival_date` date DEFAULT NULL,
  `arrival_date` date DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'pending' COMMENT 'pending, in_transit, received, cancelled',
  `tracking_number` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_fulfillment_shipment`
--

INSERT INTO `tbl_fulfillment_shipment` (`shipment_id`, `seller_id`, `fulfillment_center_id`, `shipment_date`, `expected_arrival_date`, `arrival_date`, `status`, `tracking_number`, `notes`, `created_at`, `updated_at`) VALUES
(1, 4, 1, '2026-01-09', '2026-01-10', '2026-01-17', 'cancelled', '1234567890', NULL, '2026-01-09 13:06:59', '2026-01-23 12:22:13'),
(2, 4, 1, '2026-01-09', '2026-01-10', '2026-01-17', 'cancelled', '1234567890', NULL, '2026-01-09 13:06:59', '2026-01-23 12:22:25'),
(3, 4, 1, '2026-01-23', '2026-01-29', '2026-01-23', 'received', '343434344', NULL, '2026-01-23 08:03:40', '2026-01-23 08:04:00'),
(4, 4, 1, '2026-01-23', '2026-01-26', '2026-01-23', 'received', NULL, NULL, '2026-01-23 08:13:27', '2026-01-23 08:13:55'),
(5, 4, 1, '2026-01-23', '2026-01-25', '2026-01-23', 'received', '4323443', NULL, '2026-01-23 12:33:53', '2026-01-23 12:36:50'),
(6, 4, 2, '2026-01-23', '2026-01-25', NULL, 'partial_received', NULL, NULL, '2026-01-23 12:39:43', '2026-01-23 12:40:36');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_fulfillment_shipment_item`
--

CREATE TABLE `tbl_fulfillment_shipment_item` (
  `item_id` int(11) NOT NULL,
  `shipment_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `received_quantity` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_fulfillment_shipment_item`
--

INSERT INTO `tbl_fulfillment_shipment_item` (`item_id`, `shipment_id`, `product_id`, `quantity`, `received_quantity`, `created_at`) VALUES
(1, 1, 126, 1, 0, '2026-01-09 13:06:59'),
(2, 2, 126, 1, 0, '2026-01-09 13:06:59'),
(3, 3, 126, 1, 1, '2026-01-23 08:03:40'),
(4, 4, 126, 10, 10, '2026-01-23 08:13:27'),
(5, 5, 126, 10, 10, '2026-01-23 12:33:53'),
(6, 6, 111, 100, 6, '2026-01-23 12:39:43');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_language`
--

CREATE TABLE `tbl_language` (
  `lang_id` int(11) NOT NULL,
  `lang_name` varchar(255) NOT NULL,
  `lang_value` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_language`
--

INSERT INTO `tbl_language` (`lang_id`, `lang_name`, `lang_value`) VALUES
(1, 'Currency', 'P'),
(2, 'Search Product', 'Search Product'),
(3, 'Search', 'Search'),
(4, 'Submit', 'Submit'),
(5, 'Update', 'Update'),
(6, 'Read More', 'Read More'),
(7, 'Serial', 'Serial'),
(8, 'Photo', 'Photo'),
(9, 'Login', 'Login'),
(10, 'Customer Login', 'Customer Login'),
(11, 'Click here to login', 'Click here to login'),
(12, 'Back to Login Page', 'Back to Login Page'),
(13, 'Logged in as', 'Logged in as'),
(14, 'Logout', 'Logout'),
(15, 'Register', 'Register'),
(16, 'Customer Registration', 'Customer Registration'),
(17, 'Registration Successful', 'Registration Successful'),
(18, 'Cart', 'Cart'),
(19, 'View Cart', 'View Cart'),
(20, 'Update Cart', 'Update Cart'),
(21, 'Back to Cart', 'Back to Cart'),
(22, 'Checkout', 'Checkout'),
(23, 'Proceed to Checkout', 'Proceed to Checkout'),
(24, 'Orders', 'Orders'),
(25, 'Order History', 'Order History'),
(26, 'Order Details', 'Order Details'),
(27, 'Payment Date and Time', 'Payment Date and Time'),
(28, 'Transaction ID', 'Transaction ID'),
(29, 'Paid Amount', 'Paid Amount'),
(30, 'Payment Status', 'Payment Status'),
(31, 'Payment Method', 'Payment Method'),
(32, 'Payment ID', 'Payment ID'),
(33, 'Payment Section', 'Payment Section'),
(34, 'Select Payment Method', 'Select Payment Method'),
(35, 'Select a Method', 'Select a Method'),
(36, 'PayPal', 'PayPal'),
(37, 'Stripe', 'Stripe'),
(38, 'Cash on Delivery', 'Cash on Delivery'),
(39, 'Card Number', 'Card Number'),
(40, 'CVV', 'CVV'),
(41, 'Month', 'Month'),
(42, 'Year', 'Year'),
(43, 'Send to this Details', 'Send to this Details'),
(44, 'Transaction Information', 'Transaction Information'),
(45, 'Include transaction id and other information correctly', 'Include transaction id and other information correctly'),
(46, 'Pay Now', 'Pay Now'),
(47, 'Product Name', 'Product Name'),
(48, 'Product Details', 'Product Details'),
(49, 'Categories', 'Categories'),
(50, 'Category:', 'Category:'),
(51, 'All Products Under', 'All Products Under'),
(52, 'Select Size', 'Select Size'),
(53, 'Select Color', 'Select Color'),
(54, 'Product Price', 'Product Price'),
(55, 'Quantity', 'Quantity'),
(56, 'Out of Stock', 'Out of Stock'),
(57, 'Share This', 'Share This'),
(58, 'Share This Product', 'Share This Product'),
(59, 'Product Description', 'Product Description'),
(60, 'Features', 'Features'),
(61, 'Conditions', 'Conditions'),
(62, 'Return Policy', 'Return Policy'),
(63, 'Reviews', 'Reviews'),
(64, 'Review', 'Review'),
(65, 'Give a Review', 'Give a Review'),
(66, 'Write your comment (Optional)', 'Write your comment (Optional)'),
(67, 'Submit Review', 'Submit Review'),
(68, 'You already have given a rating!', 'You already have given a rating!'),
(69, 'You must have to login to give a review', 'You must have to login to give a review'),
(70, 'No description found', 'No description found'),
(71, 'No feature found', 'No feature found'),
(72, 'No condition found', 'No condition found'),
(73, 'No return policy found', 'No return policy found'),
(74, 'Review not found', 'Review not found'),
(75, 'Customer Name', 'Customer Name'),
(76, 'Comment', 'Comment'),
(77, 'Comments', 'Comments'),
(78, 'Rating', 'Rating'),
(79, 'Previous', 'Previous'),
(80, 'Next', 'Next'),
(81, 'Sub Total', 'Sub Total'),
(82, 'Total', 'Total'),
(83, 'Action', 'Action'),
(84, 'Shipping Cost', 'Shipping Cost'),
(85, 'Continue Shopping', 'Continue Shopping'),
(86, 'Update Billing Address', 'Update Billing Address'),
(87, 'Update Shipping Address', 'Update Shipping Address'),
(88, 'Update Billing and Shipping Info', 'Update Billing and Shipping Info'),
(89, 'Dashboard', 'Dashboard'),
(90, 'Welcome to the Dashboard', 'Welcome to the Dashboard'),
(91, 'Back to Dashboard', 'Back to Dashboard'),
(92, 'Subscribe', 'Subscribe'),
(93, 'Subscribe To Our Newsletter', 'Subscribe To Our Newsletter'),
(94, 'Email Address', 'Email Address'),
(95, 'Enter Your Email Address', 'Enter Your Email Address'),
(96, 'Password', 'Password'),
(97, 'Forget Password', 'Forget Password'),
(98, 'Retype Password', 'Retype Password'),
(99, 'Update Password', 'Update Password'),
(100, 'New Password', 'New Password'),
(101, 'Retype New Password', 'Retype New Password'),
(102, 'Full Name', 'Full Name'),
(103, 'Company Name', 'Company Name'),
(104, 'Phone Number', 'Phone Number'),
(105, 'Address', 'Address'),
(106, 'Country', 'Country'),
(107, 'City', 'City'),
(108, 'State/Province', 'State/Province'),
(109, 'Zip Code', 'Zip Code'),
(110, 'About Us', 'About Us'),
(111, 'Featured Posts', 'Featured Posts'),
(112, 'Popular Posts', 'Popular Posts'),
(113, 'Recent Posts', 'Recent Posts'),
(114, 'Contact Information', 'Contact Information'),
(115, 'Contact Form', 'Contact Form'),
(116, 'Our Office', 'Our Office'),
(117, 'Update Profile', 'Update Profile'),
(118, 'Send Message', 'Send Message'),
(119, 'Message', 'Message'),
(120, 'Find Us On Map', 'Find Us On Map'),
(121, 'Congratulation! Payment is successful.', 'Congratulation! Payment is successful.'),
(122, 'Billing and Shipping Information is updated successfully.', 'Billing and Shipping Information is updated successfully.'),
(123, 'Customer Name can not be empty.', 'Customer Name can not be empty.'),
(124, 'Phone Number can not be empty.', 'Phone Number can not be empty.'),
(125, 'Address can not be empty.', 'Address can not be empty.'),
(126, 'You must have to select a country.', 'You must have to select a country.'),
(127, 'City can not be empty.', 'City can not be empty.'),
(128, 'State can not be empty.', 'State can not be empty.'),
(129, 'Zip Code can not be empty.', 'Zip Code can not be empty.'),
(130, 'Profile Information is updated successfully.', 'Profile Information is updated successfully.'),
(131, 'Email Address can not be empty', 'Email Address can not be empty'),
(132, 'Email and/or Password can not be empty.', 'Email and/or Password can not be empty.'),
(133, 'Email Address does not match.', 'Email Address does not match.'),
(134, 'Email address must be valid.', 'Email address must be valid.'),
(135, 'You email address is not found in our system.', 'You email address is not found in our system.'),
(136, 'Please check your email and confirm your subscription.', 'Please check your email and confirm your subscription.'),
(137, 'Your email is verified successfully. You can now login to our website.', 'Your email is verified successfully. You can now login to our website.'),
(138, 'Password can not be empty.', 'Password can not be empty.'),
(139, 'Passwords do not match.', 'Passwords do not match.'),
(140, 'Please enter new and retype passwords.', 'Please enter new and retype passwords.'),
(141, 'Password is updated successfully.', 'Password is updated successfully.'),
(142, 'To reset your password, please click on the link below.', 'To reset your password, please click on the link below.'),
(143, 'PASSWORD RESET REQUEST - YOUR WEBSITE.COM', 'PASSWORD RESET REQUEST - YOUR WEBSITE.COM'),
(144, 'The password reset email time (24 hours) has expired. Please again try to reset your password.', 'The password reset email time (24 hours) has expired. Please again try to reset your password.'),
(145, 'A confirmation link is sent to your email address. You will get the password reset information in there.', 'A confirmation link is sent to your email address. You will get the password reset information in there.'),
(146, 'Password is reset successfully. You can now login.', 'Password is reset successfully. You can now login.'),
(147, 'Email Address Already Exists', 'Email Address Already Exists.'),
(148, 'Sorry! Your account is inactive. Please contact to the administrator.', 'Sorry! Your account is inactive. Please contact to the administrator.'),
(149, 'Change Password', 'Change Password'),
(150, 'Registration Email Confirmation for YOUR WEBSITE', 'Registration Email Confirmation for YOUR WEBSITE.'),
(151, 'Thank you for your registration! Your account has been created. To active your account click on the link below:', 'Thank you for your registration! Your account has been created. To active your account click on the link below:'),
(152, 'Your registration is completed. Please check your email address to follow the process to confirm your registration.', 'Your registration is completed. Please check your email address to follow the process to confirm your registration.'),
(153, 'No Product Found', 'No Product Found'),
(154, 'Add to Cart', 'Add to Cart'),
(155, 'Related Products', 'Related Products'),
(156, 'See all related products from below', 'See all the related products from below'),
(157, 'Size', 'Size'),
(158, 'Color', 'Color'),
(159, 'Price', 'Price'),
(160, 'Please login as customer to checkout', 'Please login as customer to checkout'),
(161, 'Billing Address', 'Billing Address'),
(162, 'Shipping Address', 'Shipping Address'),
(163, 'Rating is Submitted Successfully!', 'Rating is Submitted Successfully!');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_marketing_costs`
--

CREATE TABLE `tbl_marketing_costs` (
  `cost_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `campaign_name` varchar(255) NOT NULL,
  `channel` varchar(100) NOT NULL COMMENT 'Facebook, Google, Instagram, Twitter, YouTube, etc.',
  `amount` decimal(10,2) NOT NULL,
  `date` date NOT NULL,
  `conversions` int(11) DEFAULT 0,
  `source` varchar(20) NOT NULL DEFAULT 'manual' COMMENT 'manual, api',
  `api_campaign_id` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_messages`
--

CREATE TABLE `tbl_messages` (
  `message_id` int(11) NOT NULL,
  `conversation_id` int(11) NOT NULL,
  `sender_type` enum('customer','seller','ai_bot','admin') NOT NULL,
  `sender_id` int(11) DEFAULT NULL COMMENT 'ID of sender (customer_id, seller_id, or NULL for ai_bot)',
  `message_content` text NOT NULL,
  `is_ai_generated` tinyint(1) NOT NULL DEFAULT 0,
  `ai_confidence` decimal(5,4) DEFAULT NULL COMMENT 'AI confidence score (0.0000 to 1.0000)',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_messages`
--

INSERT INTO `tbl_messages` (`message_id`, `conversation_id`, `sender_type`, `sender_id`, `message_content`, `is_ai_generated`, `ai_confidence`, `is_read`, `read_at`, `created_at`) VALUES
(1, 1, 'customer', 52, 'hello', 0, NULL, 1, '2026-01-24 05:09:10', '2026-01-24 04:57:22'),
(2, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 04:57:22', '2026-01-24 04:57:22'),
(3, 1, 'customer', 52, 'i want ti buy', 0, NULL, 1, '2026-01-24 05:09:10', '2026-01-24 05:08:20'),
(4, 1, 'ai_bot', NULL, 'This conversation has been transferred to a human representative. Reason: AI confidence below threshold', 0, NULL, 1, '2026-01-24 05:08:21', '2026-01-24 05:08:21'),
(5, 1, 'ai_bot', NULL, 'AI chatbot has been enabled for this conversation.', 0, NULL, 1, '2026-01-24 05:09:14', '2026-01-24 05:09:13'),
(6, 1, 'ai_bot', NULL, 'AI chatbot has been disabled. A human will handle this conversation.', 0, NULL, 1, '2026-01-24 05:09:14', '2026-01-24 05:09:13'),
(7, 1, 'ai_bot', NULL, 'AI chatbot has been enabled for this conversation.', 0, NULL, 1, '2026-01-24 05:09:14', '2026-01-24 05:09:13'),
(8, 1, 'seller', 4, 'treetrter', 0, NULL, 1, '2026-01-24 05:09:39', '2026-01-24 05:09:37'),
(9, 1, 'seller', 4, 'sgljkgrs', 0, NULL, 1, '2026-01-24 05:12:03', '2026-01-24 05:12:01'),
(10, 1, 'customer', 52, 'dgfhfdfgfg', 0, NULL, 1, '2026-01-24 05:13:49', '2026-01-24 05:13:46'),
(11, 1, 'ai_bot', NULL, 'This conversation has been transferred to a human representative. Reason: AI confidence below threshold', 0, NULL, 1, '2026-01-24 05:13:47', '2026-01-24 05:13:47'),
(12, 1, 'customer', 52, 'sffs', 0, NULL, 1, '2026-01-24 05:20:09', '2026-01-24 05:19:58'),
(13, 1, 'ai_bot', NULL, 'AI chatbot has been enabled for this conversation.', 0, NULL, 1, '2026-01-24 05:20:10', '2026-01-24 05:20:09'),
(14, 1, 'ai_bot', NULL, 'AI chatbot has been disabled. A human will handle this conversation.', 0, NULL, 1, '2026-01-24 05:20:10', '2026-01-24 05:20:09'),
(15, 1, 'ai_bot', NULL, 'AI chatbot has been enabled for this conversation.', 0, NULL, 1, '2026-01-24 05:20:12', '2026-01-24 05:20:10'),
(16, 1, 'customer', 52, 'i want to buy your product', 0, NULL, 1, '2026-01-24 05:20:50', '2026-01-24 05:20:49'),
(17, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 05:22:00', '2026-01-24 05:21:58'),
(18, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 05:21:59', '2026-01-24 05:21:58'),
(19, 1, 'customer', 52, 'i want to buy your product', 0, NULL, 1, '2026-01-24 05:22:30', '2026-01-24 05:22:22'),
(20, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 05:32:40', '2026-01-24 05:32:07'),
(21, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 05:32:07', '2026-01-24 05:32:07'),
(22, 1, 'customer', 52, 'i want to buy your product', 0, NULL, 1, '2026-01-24 05:32:40', '2026-01-24 05:32:16'),
(23, 1, 'customer', 52, 'rffd', 0, NULL, 1, '2026-01-24 05:32:40', '2026-01-24 05:32:25'),
(24, 1, 'customer', 52, 'dfdfdffd', 0, NULL, 1, '2026-01-24 05:32:40', '2026-01-24 05:32:29'),
(25, 1, 'seller', 4, 'dffdfddffdfd', 0, NULL, 1, '2026-01-24 05:32:46', '2026-01-24 05:32:44'),
(26, 1, 'customer', 52, 'fgjthf', 0, NULL, 1, '2026-01-24 05:34:58', '2026-01-24 05:34:48'),
(27, 1, 'customer', 52, 'hello', 0, NULL, 1, '2026-01-24 05:34:58', '2026-01-24 05:34:57'),
(28, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 05:34:57', '2026-01-24 05:34:57'),
(29, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 05:35:08', '2026-01-24 05:35:05'),
(30, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 05:35:05', '2026-01-24 05:35:05'),
(31, 1, 'customer', 52, 'trt', 0, NULL, 1, '2026-01-24 05:35:15', '2026-01-24 05:35:13'),
(32, 1, 'customer', 52, 'What products do you have?', 0, NULL, 1, '2026-01-24 05:41:03', '2026-01-24 05:40:58'),
(33, 1, 'seller', 4, 'fe', 0, NULL, 1, '2026-01-24 05:44:06', '2026-01-24 05:44:04'),
(34, 1, 'customer', 52, 'hello', 0, NULL, 1, '2026-01-24 05:44:21', '2026-01-24 05:44:19'),
(35, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 05:44:19', '2026-01-24 05:44:19'),
(36, 1, 'customer', 52, 'hours', 0, NULL, 1, '2026-01-24 05:44:28', '2026-01-24 05:44:27'),
(37, 1, 'ai_bot', NULL, 'Our customer service is available 24/7. How may I help you?', 0, 1.0000, 1, '2026-01-24 05:44:27', '2026-01-24 05:44:27'),
(38, 1, 'customer', 52, 'thanks', 0, NULL, 1, '2026-01-24 05:45:23', '2026-01-24 05:45:20'),
(39, 1, 'ai_bot', NULL, 'You\'re welcome! Is there anything else I can help you with?', 0, 1.0000, 1, '2026-01-24 05:45:20', '2026-01-24 05:45:20'),
(40, 1, 'customer', 52, 'product', 0, NULL, 1, '2026-01-24 05:46:19', '2026-01-24 05:46:17'),
(41, 1, 'ai_bot', NULL, 'AI chatbot has been disabled. A human will handle this conversation.', 0, NULL, 1, '2026-01-24 05:46:25', '2026-01-24 05:46:24'),
(42, 1, 'ai_bot', NULL, 'AI chatbot has been enabled for this conversation.', 0, NULL, 1, '2026-01-24 05:46:26', '2026-01-24 05:46:25'),
(43, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 05:47:30', '2026-01-24 05:46:56'),
(44, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 05:46:56', '2026-01-24 05:46:56'),
(45, 1, 'customer', 52, 'tre', 0, NULL, 1, '2026-01-24 05:47:39', '2026-01-24 05:47:35'),
(46, 1, 'customer', 52, 'Tell me about shipping', 0, NULL, 1, '2026-01-24 05:48:38', '2026-01-24 05:48:37'),
(47, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 05:48:37', '2026-01-24 05:48:37'),
(48, 1, 'customer', 52, 'Tell me about shipping', 0, NULL, 1, '2026-01-24 05:49:00', '2026-01-24 05:48:59'),
(49, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 05:48:59', '2026-01-24 05:48:59'),
(50, 1, 'customer', 52, 'How much does delivery cost?', 0, NULL, 1, '2026-01-24 05:49:16', '2026-01-24 05:49:14'),
(51, 1, 'customer', 52, 'How much does delivery cost?', 0, NULL, 1, '2026-01-24 05:49:23', '2026-01-24 05:49:20'),
(52, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 05:59:38', '2026-01-24 05:59:35'),
(53, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 05:59:35', '2026-01-24 05:59:35'),
(54, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 05:59:51', '2026-01-24 05:59:48'),
(55, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 05:59:48', '2026-01-24 05:59:48'),
(56, 1, 'customer', 52, 'u', 0, NULL, 1, '2026-01-24 06:00:40', '2026-01-24 06:00:38'),
(57, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 06:00:47', '2026-01-24 06:00:44'),
(58, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 06:00:44', '2026-01-24 06:00:44'),
(59, 1, 'customer', 52, 'si', 0, NULL, 1, '2026-01-24 06:01:27', '2026-01-24 06:01:25'),
(60, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 06:05:18', '2026-01-24 06:05:17'),
(61, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 06:05:17', '2026-01-24 06:05:17'),
(62, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 06:07:36', '2026-01-24 06:07:33'),
(63, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 06:07:33', '2026-01-24 06:07:33'),
(64, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 06:10:49', '2026-01-24 06:10:43'),
(65, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 06:10:43', '2026-01-24 06:10:43'),
(66, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 06:13:59', '2026-01-24 06:13:58'),
(67, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 06:13:58', '2026-01-24 06:13:58'),
(68, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 06:20:14', '2026-01-24 06:20:13'),
(69, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 06:20:13', '2026-01-24 06:20:13'),
(70, 1, 'customer', 52, 'hi\'', 0, NULL, 1, '2026-01-24 06:20:21', '2026-01-24 06:20:19'),
(71, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 06:20:19', '2026-01-24 06:20:19'),
(72, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 06:26:35', '2026-01-24 06:26:34'),
(73, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 06:26:34', '2026-01-24 06:26:34'),
(74, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 06:29:40', '2026-01-24 06:29:39'),
(75, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 06:29:39', '2026-01-24 06:29:39'),
(76, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 06:33:48', '2026-01-24 06:33:45'),
(77, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 06:33:45', '2026-01-24 06:33:45'),
(78, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 06:35:41', '2026-01-24 06:35:33'),
(79, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 06:35:33', '2026-01-24 06:35:33'),
(80, 1, 'seller', 4, 'dssdf', 0, NULL, 1, '2026-01-24 06:37:19', '2026-01-24 06:37:13'),
(81, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 06:40:30', '2026-01-24 06:40:28'),
(82, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 06:40:28', '2026-01-24 06:40:28'),
(83, 1, 'customer', 52, 'product', 0, NULL, 1, '2026-01-24 06:41:08', '2026-01-24 06:41:01'),
(84, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 06:41:36', '2026-01-24 06:41:35'),
(85, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 06:41:35', '2026-01-24 06:41:35'),
(86, 1, 'customer', 52, 'product', 0, NULL, 1, '2026-01-24 06:41:52', '2026-01-24 06:41:51'),
(87, 1, 'customer', 52, 'how long does shipping take?', 0, NULL, 1, '2026-01-24 07:06:53', '2026-01-24 06:58:05'),
(88, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 06:58:05', '2026-01-24 06:58:05'),
(89, 1, 'customer', 52, 'contact', 0, NULL, 1, '2026-01-24 07:06:53', '2026-01-24 06:59:07'),
(90, 1, 'ai_bot', NULL, 'I understand you\'d like to speak with someone directly! ðŸ‘‹\n\nYou\'re in the right place - just type your question and our seller will respond as soon as possible. Most sellers respond within a few hours during business hours.\n\nIn the meantime, is there anything I can help you with?', 0, 1.0000, 1, '2026-01-24 06:59:07', '2026-01-24 06:59:07'),
(91, 1, 'customer', 52, 'shipping', 0, NULL, 1, '2026-01-24 07:06:53', '2026-01-24 06:59:32'),
(92, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 06:59:32', '2026-01-24 06:59:32'),
(93, 1, 'customer', 52, 'can I return this?', 0, NULL, 1, '2026-01-24 07:06:53', '2026-01-24 07:01:41'),
(94, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 07:01:41', '2026-01-24 07:01:41'),
(95, 1, 'customer', 52, 'payment failed,', 0, NULL, 1, '2026-01-24 07:06:53', '2026-01-24 07:02:03'),
(96, 1, 'ai_bot', NULL, 'Thanks for your payment question! ðŸ’³\n\nWe accept various payment methods including:\nâ€¢ Credit/Debit Cards\nâ€¢ GCash\nâ€¢ PayMongo\nâ€¢ Cash on Delivery (where available)\n\nAll payments are processed securely. Is there a specific payment method you\'d like to know more about?', 0, 1.0000, 1, '2026-01-24 07:02:03', '2026-01-24 07:02:03'),
(97, 1, 'customer', 52, 'shipping', 0, NULL, 1, '2026-01-24 11:29:41', '2026-01-24 07:29:59'),
(98, 1, 'ai_bot', NULL, 'Thank you for asking about shipping! ðŸ“¦\n\nWe typically process orders within 1-2 business days. Standard shipping takes 3-7 business days, depending on your location.\n\nFor specific delivery times, please check your order confirmation email or visit your order history. Is there anything else I can help you with?', 0, 1.0000, 1, '2026-01-24 07:29:59', '2026-01-24 07:29:59'),
(99, 1, 'customer', 52, 'payment failed', 0, NULL, 1, '2026-01-24 11:29:41', '2026-01-24 07:30:15'),
(100, 1, 'ai_bot', NULL, 'Thanks for your payment question! ðŸ’³\n\nWe accept various payment methods including:\nâ€¢ Credit/Debit Cards\nâ€¢ GCash\nâ€¢ PayMongo\nâ€¢ Cash on Delivery (where available)\n\nAll payments are processed securely. Is there a specific payment method you\'d like to know more about?', 0, 1.0000, 1, '2026-01-24 07:30:15', '2026-01-24 07:30:15'),
(101, 1, 'customer', 52, 'payment failed', 0, NULL, 1, '2026-01-24 11:35:03', '2026-01-24 11:34:30'),
(102, 1, 'ai_bot', NULL, 'I\'m sorry you\'re having payment issues! ðŸ˜•\n\nHere are some things to try:\n1. Check that your card details are correct\n2. Ensure you have sufficient funds\n3. Try a different payment method\n4. Clear your browser cache\n\nIf the problem persists, please contact your bank or try our Cash on Delivery option. Would you like to speak with a human representative?', 0, 1.0000, 1, '2026-01-24 11:34:30', '2026-01-24 11:34:30'),
(103, 1, 'customer', 52, 'payment', 0, NULL, 1, '2026-01-24 11:35:03', '2026-01-24 11:34:42'),
(104, 1, 'ai_bot', NULL, 'Thanks for your payment question! ðŸ’³\n\nWe accept various payment methods including:\nâ€¢ Credit/Debit Cards\nâ€¢ GCash\nâ€¢ PayMongo\nâ€¢ Cash on Delivery (where available)\n\nAll payments are processed securely. Is there a specific payment method you\'d like to know more about?', 0, 1.0000, 1, '2026-01-24 11:34:42', '2026-01-24 11:34:42'),
(105, 1, 'customer', 52, 'account', 0, NULL, 1, '2026-01-24 11:36:06', '2026-01-24 11:36:04'),
(106, 1, 'ai_bot', NULL, 'I can help with account questions! ðŸ‘¤\n\nâ€¢ To create an account: Click \'Sign Up\' and fill in your details\nâ€¢ Forgot password: Click \'Forgot Password\' on the login page\nâ€¢ Account issues: Make sure you\'re using the correct email\n\nFor security reasons, password resets are sent to your registered email. Need more help?', 0, 1.0000, 1, '2026-01-24 11:36:04', '2026-01-24 11:36:04'),
(107, 1, 'customer', 52, 'bye', 0, NULL, 1, '2026-01-24 11:36:16', '2026-01-24 11:36:15'),
(108, 1, 'ai_bot', NULL, 'Thank you for chatting with us! ðŸ‘‹ Have a great day! Feel free to message anytime if you need assistance.', 0, 1.0000, 1, '2026-01-24 11:36:15', '2026-01-24 11:36:15'),
(109, 1, 'customer', 52, 'contact', 0, NULL, 1, '2026-01-24 11:36:29', '2026-01-24 11:36:26'),
(110, 1, 'ai_bot', NULL, 'I understand you\'d like to speak with someone directly! ðŸ‘‹\n\nYou\'re in the right place - just type your question and our seller will respond as soon as possible. Most sellers respond within a few hours during business hours.\n\nIn the meantime, is there anything I can help you with?', 0, 1.0000, 1, '2026-01-24 11:36:26', '2026-01-24 11:36:26'),
(111, 1, 'customer', 52, 'damaged', 0, NULL, 1, '2026-01-24 11:36:45', '2026-01-24 11:36:45'),
(112, 1, 'ai_bot', NULL, 'I\'m sorry to hear there\'s an issue with your order! ðŸ˜Ÿ\n\nPlease don\'t worry - we\'ll help you resolve this. Here\'s what to do:\n\n1. Take photos of the damage/issue\n2. Go to your Order History\n3. Select the order and click \'Request Return/Refund\'\n4. Upload the photos and describe the issue\n\nWe\'ll review and respond as quickly as possible. A human representative will assist you with this.', 0, 1.0000, 1, '2026-01-24 11:36:45', '2026-01-24 11:36:45'),
(113, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 11:37:01', '2026-01-24 11:36:59'),
(114, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 11:36:59', '2026-01-24 11:36:59'),
(115, 1, 'customer', 52, 'help', 0, NULL, 1, '2026-01-24 11:37:08', '2026-01-24 11:37:07'),
(116, 1, 'ai_bot', NULL, 'I\'m here to help! ðŸ™‹\n\nI can assist you with:\nâ€¢ Order status & tracking\nâ€¢ Shipping information\nâ€¢ Returns & refunds\nâ€¢ Product questions\nâ€¢ Payment issues\nâ€¢ Account help\n\nJust tell me what you need, or type your question!', 0, 1.0000, 1, '2026-01-24 11:37:07', '2026-01-24 11:37:07'),
(117, 1, 'customer', 52, 'order status', 0, NULL, 1, '2026-01-24 11:37:21', '2026-01-24 11:37:21'),
(118, 1, 'ai_bot', NULL, 'I\'d be happy to help you check your order! ðŸ“‹\n\nTo track your order:\n1. Log in to your account\n2. Go to \'My Orders\' or \'Order History\'\n3. Click on your order to see the latest status and tracking info\n\nIf you have the tracking number, you can also track directly on the courier\'s website. Need anything else?', 0, 1.0000, 1, '2026-01-24 11:37:21', '2026-01-24 11:37:21'),
(119, 1, 'customer', 52, 'ok', 0, NULL, 1, '2026-01-24 11:37:31', '2026-01-24 11:37:31'),
(120, 1, 'ai_bot', NULL, 'Glad I could help! ðŸ˜Š Is there anything else you\'d like to know?', 0, 1.0000, 1, '2026-01-24 11:37:31', '2026-01-24 11:37:31'),
(121, 1, 'customer', 52, 'cost', 0, NULL, 1, '2026-01-24 11:37:41', '2026-01-24 11:37:41'),
(122, 1, 'ai_bot', NULL, 'Great question about pricing! ðŸ’°\n\nPrices are listed on each product page. Look out for:\nâ€¢ Sale badges for discounted items\nâ€¢ Voucher codes at checkout\nâ€¢ Bundle deals for extra savings\n\nPrices may vary by seller. Is there a specific product you\'re interested in?', 0, 1.0000, 1, '2026-01-24 11:37:41', '2026-01-24 11:37:41'),
(123, 1, 'customer', 52, 'return', 0, NULL, 1, '2026-01-24 11:37:54', '2026-01-24 11:37:52'),
(124, 1, 'ai_bot', NULL, 'I understand you have questions about returns! ðŸ”„\n\nMost items can be returned within 30 days of delivery if they\'re in original condition. To start a return:\n\n1. Go to your Order History\n2. Select the order\n3. Click \'Request Return/Refund\'\n\nRefunds are typically processed within 5-7 business days after we receive the item. Can I help with anything specific?', 0, 1.0000, 1, '2026-01-24 11:37:52', '2026-01-24 11:37:52'),
(125, 1, 'customer', 52, 'ship', 0, NULL, 1, '2026-01-24 11:38:25', '2026-01-24 11:38:04'),
(126, 1, 'ai_bot', NULL, 'Thank you for asking about shipping! ðŸ“¦\n\nWe typically process orders within 1-2 business days. Standard shipping takes 3-7 business days, depending on your location.\n\nFor specific delivery times, please check your order confirmation email or visit your order history. Is there anything else I can help you with?', 0, 1.0000, 1, '2026-01-24 11:38:04', '2026-01-24 11:38:04'),
(127, 1, 'customer', 52, 'shipping', 0, NULL, 1, '2026-01-24 11:38:25', '2026-01-24 11:38:22'),
(128, 1, 'ai_bot', NULL, 'Thank you for asking about shipping! ðŸ“¦\n\nWe typically process orders within 1-2 business days. Standard shipping takes 3-7 business days, depending on your location.\n\nFor specific delivery times, please check your order confirmation email or visit your order history. Is there anything else I can help you with?', 0, 1.0000, 1, '2026-01-24 11:38:22', '2026-01-24 11:38:22'),
(129, 1, 'customer', 52, 'shipping fee', 0, NULL, 1, '2026-01-24 11:38:41', '2026-01-24 11:38:40'),
(130, 1, 'ai_bot', NULL, 'Great question about shipping costs! ðŸšš\n\nShipping fees depend on your location and order size. Many sellers offer free shipping on orders over a certain amount.\n\nYou can see the exact shipping cost at checkout before completing your purchase. Would you like help with anything else?', 0, 1.0000, 1, '2026-01-24 11:38:40', '2026-01-24 11:38:40'),
(131, 1, 'customer', 52, 'ship', 0, NULL, 1, '2026-01-24 11:38:54', '2026-01-24 11:38:54'),
(132, 1, 'ai_bot', NULL, 'Thank you for asking about shipping! ðŸ“¦\n\nWe typically process orders within 1-2 business days. Standard shipping takes 3-7 business days, depending on your location.\n\nFor specific delivery times, please check your order confirmation email or visit your order history. Is there anything else I can help you with?', 0, 1.0000, 1, '2026-01-24 11:38:54', '2026-01-24 11:38:54'),
(133, 1, 'customer', 52, 'thanks', 0, NULL, 1, '2026-01-24 11:39:04', '2026-01-24 11:39:04'),
(134, 1, 'ai_bot', NULL, 'You\'re welcome! Is there anything else I can help you with?', 0, 1.0000, 1, '2026-01-24 11:39:04', '2026-01-24 11:39:04'),
(135, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-24 11:44:25', '2026-01-24 11:44:17'),
(136, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-24 11:44:17', '2026-01-24 11:44:17'),
(137, 1, 'customer', 52, 'hi', 0, NULL, 1, '2026-01-30 08:17:03', '2026-01-30 08:17:01'),
(138, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-30 08:17:01', '2026-01-30 08:17:01'),
(139, 1, 'customer', 52, 'nice', 0, NULL, 1, '2026-01-30 08:17:10', '2026-01-30 08:17:07'),
(140, 1, 'ai_bot', NULL, 'Glad I could help! ðŸ˜Š Is there anything else you\'d like to know?', 0, 1.0000, 1, '2026-01-30 08:17:08', '2026-01-30 08:17:08'),
(141, 1, 'customer', 52, 'whats up', 0, NULL, 1, '2026-01-30 08:17:17', '2026-01-30 08:17:15'),
(142, 1, 'seller', 4, 'Everything\'s great here! I\'m ready to assist you.Are you looking for sports equipment like our **MOLTEN Basketball (â‚±199)**, or perhaps some new apparel like our **Men\'s Fleece Jogger Pant (â‚±370)**? Let me know how I can help you shop!', 0, NULL, 1, '2026-01-30 12:10:58', '2026-01-30 12:10:50'),
(143, 1, 'customer', 52, 'i want to refund your product', 0, NULL, 1, '2026-01-30 12:12:17', '2026-01-30 12:12:05'),
(144, 1, 'ai_bot', NULL, 'Thanks for your product inquiry! ðŸ›ï¸\n\nFor detailed product information including specifications, sizes, and colors, please check the product page. Stock availability is shown there as well.\n\nIf you need specific details not listed on the product page, feel free to ask - I\'ll do my best to help!', 0, 1.0000, 1, '2026-01-30 12:12:05', '2026-01-30 12:12:05'),
(145, 1, 'customer', 52, 'hey', 0, NULL, 1, '2026-01-30 12:12:17', '2026-01-30 12:12:14'),
(146, 1, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-30 12:12:14', '2026-01-30 12:12:14'),
(147, 1, 'seller', 4, 'Hello! Thanks for reaching out again.I noticed you mentioned wanting to refund a product earlier. I can certainly help you start that process!To assist you with a refund or return, could you please provide me with your **Order Number** and the **Reason for the Return**?Once I have', 0, NULL, 1, '2026-01-30 12:12:48', '2026-01-30 12:12:46'),
(148, 4, 'customer', 74, 'hi', 0, NULL, 1, '2026-01-30 13:12:49', '2026-01-30 13:11:17'),
(149, 4, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-01-30 13:11:17', '2026-01-30 13:11:17'),
(150, 4, 'customer', 74, 'whats up', 0, NULL, 1, '2026-01-30 13:12:49', '2026-01-30 13:11:29'),
(151, 4, 'ai_bot', NULL, 'Hello there! I\'m here to help you with any questions about our products or your order.\n\nAre you looking for something specific today, or can I tell you more about our available items like the **MOLTEN Basketball** or our selection of **Jogger Pants**?', 1, 0.8500, 1, '2026-01-30 13:11:32', '2026-01-30 13:11:32'),
(152, 4, 'customer', 74, 'help', 0, NULL, 1, '2026-01-30 13:12:49', '2026-01-30 13:11:56'),
(153, 4, 'ai_bot', NULL, 'I\'m here to help! ðŸ™‹\n\nI can assist you with:\nâ€¢ Order status & tracking\nâ€¢ Shipping information\nâ€¢ Returns & refunds\nâ€¢ Product questions\nâ€¢ Payment issues\nâ€¢ Account help\n\nJust tell me what you need, or type your question!', 0, 1.0000, 1, '2026-01-30 13:11:56', '2026-01-30 13:11:56'),
(154, 4, 'customer', 74, 'Payment issues', 0, NULL, 1, '2026-01-30 13:12:49', '2026-01-30 13:12:11'),
(155, 4, 'ai_bot', NULL, 'Thanks for your payment question! ðŸ’³\n\nWe accept various payment methods including:\nâ€¢ Credit/Debit Cards\nâ€¢ GCash\nâ€¢ PayMongo\nâ€¢ Cash on Delivery (where available)\n\nAll payments are processed securely. Is there a specific payment method you\'d like to know more about?', 0, 1.0000, 1, '2026-01-30 13:12:11', '2026-01-30 13:12:11'),
(156, 4, 'customer', 74, 'MOLTEN Basketball', 0, NULL, 1, '2026-01-30 13:12:49', '2026-01-30 13:12:28'),
(157, 4, 'ai_bot', NULL, 'I can certainly help you with information about the **MOLTEN Basketball**!\n\nThe item', 1, 0.8500, 1, '2026-01-30 13:12:34', '2026-01-30 13:12:31'),
(158, 4, 'customer', 74, 'MOLTEN Basketball', 0, NULL, 1, '2026-01-30 13:12:49', '2026-01-30 13:12:31'),
(159, 4, 'ai_bot', NULL, '...you are looking at is the **MOLTEN Basketball FIBA GG7X Size', 1, 0.8500, 1, '2026-01-30 13:12:34', '2026-01-30 13:12:34'),
(160, 4, 'seller', 4, '7 Indoor Outdoor Training Ball.This high-quality ball is officially approved by FIBA, making it excellent for both indoor and outdoor training sessions.It is currently available for **â‚±199**.Would you like to add this to your cart, or do you have other questions about its features?', 0, NULL, 1, '2026-02-02 03:30:56', '2026-02-01 12:10:26'),
(161, 4, 'customer', 74, 'how to refund your product if i received defect', 0, NULL, 1, '2026-02-02 03:51:01', '2026-02-02 03:50:44'),
(162, 4, 'ai_bot', NULL, 'Thanks for your product inquiry! ðŸ›ï¸\n\nFor detailed product information including specifications, sizes, and colors, please check the product page. Stock availability is shown there as well.\n\nIf you need specific details not listed on the product page, feel free to ask - I\'ll do my best to help!', 0, 1.0000, 1, '2026-02-02 03:50:44', '2026-02-02 03:50:44'),
(163, 4, 'seller', 4, 'I apologize if you received a product that was not in perfect condition. We take quality control very seriously, and we are happy to assist you with a return or refund for defective items.Here is our standard procedure for handling defective products:### 1. Contact Us ImmediatelyPlease notify us as soon as possible (ideally within **7 days** of delivery) that your item is defective.### 2', 0, NULL, 1, '2026-02-02 04:36:09', '2026-02-02 03:53:17'),
(164, 4, 'seller', 4, 'I apologize if you received a product that was not in perfect condition. We take quality control very seriously, and we are happy to assist you with a return or refund for defective items.Here is our standard procedure for handling defective products:### 1. Contact Us ImmediatelyPlease notify us as soon as possible (ideally within **7 days** of delivery) that your item is defective.### 2', 0, NULL, 1, '2026-02-02 04:36:09', '2026-02-02 03:53:20'),
(165, 4, 'seller', 4, 'I apologize if you received a product that was not in perfect condition. We take quality control very seriously, and we are happy to assist you with a return or refund for defective items.Here is our standard procedure for handling defective products:### 1. Contact Us ImmediatelyPlease notify us as soon as possible (ideally within **7 days** of delivery) that your item is defective.### 2', 0, NULL, 1, '2026-02-02 04:36:09', '2026-02-02 03:53:29'),
(166, 4, 'seller', 4, 'I apologize if you received a product that was not in perfect condition. We take quality control very seriously, and we are happy to assist you with a return or refund for defective items.Here is our standard procedure for handling defective products:### 1. Contact Us ImmediatelyPlease notify us as soon as possible (ideally within **7 days** of delivery) that your item is defective.### 2', 0, NULL, 1, '2026-02-02 04:36:09', '2026-02-02 03:53:32'),
(167, 4, 'customer', 74, 'hey', 0, NULL, 1, '2026-02-02 06:14:40', '2026-02-02 05:26:02'),
(168, 4, 'ai_bot', NULL, 'Hello! How can I assist you today?', 0, 1.0000, 1, '2026-02-02 05:26:02', '2026-02-02 05:26:02'),
(169, 4, 'customer', 74, 'what do you want', 0, NULL, 1, '2026-02-02 06:14:40', '2026-02-02 05:26:23'),
(170, 4, 'ai_bot', NULL, 'Hello! I am here to assist **you** with any questions about our products, placing an order, or checking on a previous purchase.\n\nHow may I help you with your shopping today?', 1, 0.8500, 1, '2026-02-02 05:26:26', '2026-02-02 05:26:26'),
(171, 4, 'customer', 74, 'what are your products', 0, NULL, 1, '2026-02-02 06:14:40', '2026-02-02 05:26:43'),
(172, 4, 'ai_bot', NULL, 'That is a great question! We currently offer a selection of athletic gear, casual wear, and accessories.\n\nHere is a list of our available products and their prices:\n\n| Product | Price |\n| :--- | :--- |\n| **MOLTEN Basketball FIBA GG7X** Size 7 Indoor Outdoor Training Ball | â‚±199 |\n| **Men\'s Loose Fit Heavyweight Long-Sleeve Pocket', 1, 0.8500, 1, '2026-02-02 05:26:45', '2026-02-02 05:26:45'),
(173, 4, 'customer', 74, 'Men\'s Loose Fit Heavyweight Long-Sleeve Pocket', 0, NULL, 1, '2026-02-02 06:14:40', '2026-02-02 05:27:09'),
(174, 4, 'ai_bot', NULL, 'You are referring to the **Men\'s Loose Fit Heavyweight Long-Sleeve Pocket T-', 1, 0.8500, 1, '2026-02-02 05:27:12', '2026-02-02 05:27:12'),
(175, 4, 'customer', 74, 'yes', 0, NULL, 1, '2026-02-02 06:14:40', '2026-02-02 05:27:23'),
(176, 4, 'ai_bot', NULL, 'Assistant: The **Men\'s Loose Fit Heavyweight Long-Sleeve Pocket T-Shirt** is available for **â‚±230**.\n\nIt is a durable and comfortable option, perfect for layering or casual wear.\n\nWould you like to know more about this shirt, or perhaps add it to your cart?', 1, 0.8500, 1, '2026-02-02 05:27:24', '2026-02-02 05:27:24'),
(177, 4, 'customer', 74, 'Men\'s Leather Shoes Business Formal Slip On Office Shoes Elegant Casual Soft Leather Shoes For Mens', 0, NULL, 1, '2026-02-02 13:19:48', '2026-02-02 13:19:45'),
(178, 4, 'ai_bot', NULL, 'Thank you for asking!\n\nI apologize, but the **Men\'s Leather Shoes Business Formal Slip', 1, 0.8500, 1, '2026-02-02 13:19:48', '2026-02-02 13:19:48'),
(179, 4, 'seller', 4, 'On Office Shoes Elegant Casual Soft Leather Shoes For Mens** are not currently available in our inventory.', 0, NULL, 1, '2026-02-02 13:20:26', '2026-02-02 13:20:23'),
(180, 4, 'customer', 74, 'im willing to wait for this product', 0, NULL, 1, '2026-02-02 13:21:33', '2026-02-02 13:21:14'),
(181, 4, 'ai_bot', NULL, 'Thanks for your product inquiry! ðŸ›ï¸\n\nFor detailed product information including specifications, sizes, and colors, please check the product page. Stock availability is shown there as well.\n\nIf you need specific details not listed on the product page, feel free to ask - I\'ll do my best to help!', 0, 1.0000, 1, '2026-02-02 13:21:14', '2026-02-02 13:21:14'),
(182, 4, 'seller', 4, 'That is very kind of you to be so patient!I truly appreciate your interest in the elegant leather shoes.However, since the **Men\'s Leather Shoes Business Formal Slip On Office Shoes Elegant Casual Soft Leather Shoes For Mens** are not part of our current product lineup (which focuses primarily on athletic and casual gear), I cannot guarantee if or when we might begin stocking that specific style.The best way to stay informed about new product categories and future arrivals is to check our website regularly or sign up for our newsletter.In the', 0, NULL, 1, '2026-02-02 13:22:01', '2026-02-02 13:21:33'),
(183, 4, 'seller', 4, 'meantime, perhaps I could interest you in one of our currently available, highly-', 0, NULL, 1, '2026-02-02 13:22:01', '2026-02-02 13:22:00'),
(184, 4, 'seller', 4, 'rated footwear options, like the **Men\'s Soft Classic Sneaker** for **â‚±9', 0, NULL, 1, '2026-02-02 13:22:17', '2026-02-02 13:22:14'),
(185, 4, 'seller', 4, '10**?These sneakers are a great choice for everyday wear, offering comfort and a clean, classic style.We also have other items that might complement your look:*   **Men\'s Fleece Jogger Pant** (â‚±370)*', 0, NULL, 1, '2026-02-02 13:22:30', '2026-02-02 13:22:29'),
(186, 4, 'customer', 74, 'the item is damaged how can i return your product', 0, NULL, 1, '2026-02-09 03:10:45', '2026-02-09 03:10:00'),
(187, 4, 'ai_bot', NULL, 'I\'m sorry to hear there\'s an issue with your order! ðŸ˜Ÿ\n\nPlease don\'t worry - we\'ll help you resolve this. Here\'s what to do:\n\n1. Take photos of the damage/issue\n2. Go to your Order History\n3. Select the order and click \'Request Return/Refund\'\n4. Upload the photos and describe the issue\n\nWe\'ll review and respond as quickly as possible. A human representative will assist you with this.', 0, 1.0000, 1, '2026-02-09 03:10:00', '2026-02-09 03:10:00'),
(188, 4, 'seller', 4, 'I am so sorry that your item arrived damaged! That is certainly not the experience we want you to have. ðŸ˜ŸWe are happy to assist you with the return and refund process. To start, please follow these four simple steps:1.  **Document the Damage:** Take clear photos of the damaged item and the packaging (if applicable).', 0, NULL, 1, '2026-02-09 03:11:22', '2026-02-09 03:11:20');

--
-- Triggers `tbl_messages`
--
DELIMITER $$
CREATE TRIGGER `trg_update_conversation_timestamp` AFTER INSERT ON `tbl_messages` FOR EACH ROW BEGIN
    UPDATE tbl_conversations
    SET last_message_at = NEW.created_at
    WHERE conversation_id = NEW.conversation_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_mid_category`
--

CREATE TABLE `tbl_mid_category` (
  `mcat_id` int(11) NOT NULL,
  `mcat_name` varchar(255) NOT NULL,
  `tcat_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_mid_category`
--

INSERT INTO `tbl_mid_category` (`mcat_id`, `mcat_name`, `tcat_id`) VALUES
(1, 'Men Accessories', 1),
(2, 'Men\'s Shoes', 1),
(3, 'Beauty Products', 2),
(4, 'Accessories', 2),
(6, 'Shoes', 2),
(7, 'Clothing', 2),
(8, 'Bottoms', 1),
(9, 'T-shirts & Shirts', 1),
(10, 'Clothing', 3),
(11, 'Shoes', 3),
(12, 'Accessories', 3),
(14, 'Electronic Items', 4),
(15, 'Computers', 4),
(16, 'Health', 5),
(17, 'Household', 5),
(25, 'Team Sports', 12);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_notifications`
--

CREATE TABLE `tbl_notifications` (
  `notification_id` int(11) NOT NULL,
  `user_type` enum('admin','seller','customer') NOT NULL,
  `user_id` int(11) NOT NULL COMMENT 'ID from respective user table',
  `type` varchar(50) NOT NULL COMMENT 'Notification type like order_confirmation, new_order, etc.',
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(500) DEFAULT NULL COMMENT 'URL to navigate when clicked',
  `reference_id` int(11) DEFAULT NULL COMMENT 'Related entity ID (order_id, product_id, etc.)',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_notifications`
--

INSERT INTO `tbl_notifications` (`notification_id`, `user_type`, `user_id`, `type`, `title`, `message`, `link`, `reference_id`, `is_read`, `created_at`) VALUES
(1, 'admin', 1, 'new_user', 'New User Registration', 'A new customer has registered on the platform.', 'customer.php', NULL, 1, '2026-01-18 05:13:36'),
(2, 'admin', 1, 'new_seller', 'New Seller Application', 'A new seller has applied to join the marketplace.', 'seller-management.php', NULL, 1, '2026-01-18 05:13:36'),
(3, 'admin', 1, 'high_value_order', 'High Value Order', 'A high-value order of P5,000+ has been placed.', 'order.php', NULL, 1, '2026-01-18 05:13:36'),
(4, 'admin', 1, 'new_user', 'New User Registration', 'A new customer has registered on the platform.', 'customer.php', NULL, 1, '2026-01-18 05:36:06'),
(5, 'admin', 1, 'new_seller', 'New Seller Application', 'A new seller has applied to join the marketplace.', 'seller-management.php', NULL, 1, '2026-01-18 05:36:06'),
(6, 'admin', 1, 'high_value_order', 'High Value Order', 'A high-value order of P5,000+ has been placed.', 'order.php', NULL, 1, '2026-01-18 05:36:06'),
(7, 'admin', 1, 'new_user', 'New User Registration', 'A new customer has registered on the platform.', 'customer.php', NULL, 1, '2026-01-18 05:36:06'),
(8, 'admin', 1, 'new_seller', 'New Seller Application', 'A new seller has applied to join the marketplace.', 'seller-management.php', NULL, 1, '2026-01-18 05:36:06'),
(9, 'admin', 1, 'high_value_order', 'High Value Order', 'A high-value order of P5,000+ has been placed.', 'order.php', NULL, 1, '2026-01-18 05:36:06'),
(10, 'seller', 4, 'new_order', 'New Order Received!', 'You have a new order for 1 x Amazfit GTS 3 Smart Watch for Android iPhone', 'order.php', 1768715662, 1, '2026-01-18 05:54:22'),
(11, 'customer', 52, 'order_confirmation', 'Order Confirmed!', 'Your order #1768715662 for P1790 has been confirmed.', 'customer-order.php', 1768715662, 1, '2026-01-18 05:54:22'),
(12, 'customer', 52, 'order_confirmation', 'Order Confirmed!', 'Your order has been confirmed and is being processed.', 'customer-order.php', NULL, 1, '2026-01-18 06:06:53'),
(13, 'customer', 52, 'order_shipped', 'Order Shipped!', 'Great news! Your order has been shipped and is on its way.', 'customer-order.php', NULL, 1, '2026-01-18 06:06:53'),
(14, 'seller', 4, 'new_order', 'New Order Received!', 'You have received a new order for 2x Men\'s T-Shirt', 'order.php', NULL, 1, '2026-01-18 06:07:34'),
(15, 'seller', 4, 'low_inventory', 'Low Stock Alert!', 'Product \'Running Shoes\' is running low with only 5 units left', 'product.php', NULL, 1, '2026-01-18 06:07:34'),
(16, 'admin', 1, 'new_user', 'New User Registration', 'New customer \'John Doe\' has registered on the platform', 'customer.php', NULL, 1, '2026-01-18 06:07:34'),
(17, 'admin', 1, 'high_value_order', 'High Value Order!', 'Order #12345 worth P10,500 placed by a customer', 'order.php', NULL, 1, '2026-01-18 06:07:34'),
(18, 'seller', 4, 'new_order', 'New Order Received!', 'You have a new order for 1 x Men\'s Ultra Cotton T-Shirt, Multipack', 'order.php', 1768717283, 1, '2026-01-18 06:21:23'),
(19, 'admin', 1, 'high_value_order', 'High Value Order Alert', 'Order #1768717283 worth P190 placed by Rex', 'order.php', 1768717283, 1, '2026-01-18 06:21:23'),
(20, 'customer', 52, 'order_confirmation', 'Order Confirmed!', 'Your order #1768717283 for P190 has been confirmed.', 'customer-order.php', 1768717283, 1, '2026-01-18 06:21:23'),
(21, 'seller', 4, 'new_order', 'New Order Received!', 'You have a new order for 1 x Amazfit GTS 3 Smart Watch for Android iPhone', 'order.php', 1768717397, 1, '2026-01-18 06:23:17'),
(22, 'admin', 1, 'high_value_order', 'High Value Order Alert', 'Order #1768717397 worth P1790 placed by Rex', 'order.php', 1768717397, 1, '2026-01-18 06:23:17'),
(23, 'customer', 52, 'order_confirmation', 'Order Confirmed!', 'Your order #1768717397 for P1790 has been confirmed.', 'customer-order.php', 1768717397, 1, '2026-01-18 06:23:17'),
(24, 'seller', 4, 'new_order', 'New Order Received!', 'You have a new order for 1 x Amazfit GTS 3 Smart Watch for Android iPhone', 'order.php', 1768717408, 1, '2026-01-18 06:23:28'),
(25, 'admin', 1, 'high_value_order', 'High Value Order Alert', 'Order #1768717408 worth P1790 placed by Rex', 'order.php', 1768717408, 1, '2026-01-18 06:23:28'),
(26, 'customer', 52, 'order_confirmation', 'Order Confirmed!', 'Your order #1768717408 for P1790 has been confirmed.', 'customer-order.php', 1768717408, 1, '2026-01-18 06:23:28'),
(27, 'seller', 4, 'new_order', 'New Order Received!', 'You have a new order for 1 x Men\'s Fleece Jogger Pant', 'order.php', 1768717518, 1, '2026-01-18 06:25:18'),
(28, 'admin', 1, 'high_value_order', 'High Value Order Alert', 'Order #1768717518 worth P370 placed by Rex', 'order.php', 1768717518, 1, '2026-01-18 06:25:18'),
(29, 'customer', 52, 'order_confirmation', 'Order Confirmed!', 'Your order #1768717518 for P370 has been confirmed.', 'customer-order.php', 1768717518, 1, '2026-01-18 06:25:18'),
(30, 'seller', 4, 'new_order', 'New Order Received!', 'You have a new order for 1 x Men\'s Ultra Cotton T-Shirt, Multipack', 'order.php', 1768717802, 1, '2026-01-18 06:30:02'),
(31, 'admin', 1, 'high_value_order', 'Order Alert', 'Order #1768717802 worth P190 placed by Rex', 'order.php', 1768717802, 1, '2026-01-18 06:30:02'),
(32, 'customer', 52, 'order_confirmation', 'Order Confirmed!', 'Your order #1768717802 for P190 has been confirmed.', 'customer-order.php', 1768717802, 1, '2026-01-18 06:30:02'),
(33, 'customer', 52, 'cancel_request', 'Cancellation Request Submitted', 'Your cancellation request for order #1768717283 has been submitted. Reason: Changed my mind. The seller will review your request.', 'customer-order.php?type=return_refund', 5, 1, '2026-01-18 06:41:17'),
(34, 'seller', 4, 'cancel_request', 'New Cancellation Request', 'A customer has requested a Cancellation for order #1768717283', 'return-refund-cancel.php', 5, 1, '2026-01-18 06:41:17'),
(35, 'admin', 1, 'cancel_request', 'New Cancellation Request', 'Customer Rex has requested cancellation for order #1768717283 (Men\'s Ultra Cotton T-Shirt, Multipack). Reason: Changed my mind', 'admin/order.php?payment_id=1768717283', 5, 1, '2026-01-18 06:41:17'),
(36, 'customer', 52, 'request_rejected', 'Request Disputed', 'There is a dispute regarding your Cancellation request for order #1768717283. Please check for seller messages.', 'customer-order.php?type=return_refund', 5, 1, '2026-01-18 07:04:29'),
(37, 'admin', 1, 'cancel_request', 'Cancellation Status Updated', 'Seller Alejandro  updated Cancellation request #5 for order #1768717283 from \'Under Review\' to \'Disputed\'.', 'admin/return-refund-cancel.php?id=5', 5, 1, '2026-01-18 07:04:29'),
(38, 'customer', 52, 'request_approved', 'Return Approved - Ship Item', 'Your Cancellation request for order #1768717802 has been approved. Please return the item(s) as instructed.', 'customer-order.php?type=return_refund', 4, 1, '2026-01-18 07:06:44'),
(39, 'admin', 1, 'cancel_request', 'Cancellation Status Updated', 'Seller Alejandro  updated Cancellation request #4 for order #1768717802 from \'Under Review\' to \'Returning\'.', 'admin/return-refund-cancel.php?id=4', 4, 1, '2026-01-18 07:06:44'),
(40, 'customer', 52, 'cancel_request', 'Cancellation Request Submitted', 'Your cancellation request for order #1768717397 has been submitted. Reason: Ordered by mistake. The seller will review your request.', 'customer-order.php?type=return_refund', 6, 1, '2026-01-18 07:13:49'),
(41, 'seller', 4, 'cancel_request', 'New Cancellation Request', 'A customer has requested a Cancellation for order #1768717397', 'return-refund-cancel.php', 6, 1, '2026-01-18 07:13:49'),
(42, 'admin', 1, 'cancel_request', 'New Cancellation Request', 'Customer Rex has requested cancellation for order #1768717397 (Amazfit GTS 3 Smart Watch for Android iPhone). Reason: Ordered by mistake', 'return-refund-cancel.php?id=6', 6, 1, '2026-01-18 07:13:49'),
(43, 'admin', 1, 'new_user', 'New User Registration', 'New customer registered: roy', 'customer.php', 64, 1, '2026-01-18 07:18:54'),
(44, 'admin', 1, 'new_seller', 'New Seller Application', 'New seller application from: roy', 'seller-management.php', 10, 1, '2026-01-18 07:20:47'),
(45, 'admin', 1, 'new_user', 'New User Registration', 'New customer registered: melbert', 'customer.php', 65, 1, '2026-01-19 01:37:06'),
(46, 'customer', 65, 'registration_approved', 'Registration Approved!', 'Welcome melbert! Your registration has been approved by the admin. You can now enjoy all features.', 'dashboard.php', 65, 0, '2026-01-19 01:37:32'),
(47, 'customer', 65, 'registration_approved', 'Registration Approved!', 'Welcome melbert! Your registration has been approved by the admin. You can now enjoy all features.', 'dashboard.php', 65, 0, '2026-01-19 01:37:34'),
(48, 'admin', 1, 'new_user', 'New User Registration', 'New customer registered: john', 'customer.php', 66, 1, '2026-01-19 01:48:38'),
(49, 'customer', 66, 'registration_approved', 'Registration Approved!', 'Welcome john! Your registration has been approved by the admin. You can now enjoy all features.', 'dashboard.php', 66, 1, '2026-01-19 01:49:49'),
(50, 'customer', 66, 'registration_approved', 'Registration Approved!', 'Welcome john! Your registration has been approved by the admin. You can now enjoy all features.', 'dashboard.php', 66, 1, '2026-01-19 01:52:04'),
(51, 'admin', 1, 'new_user', 'New User Registration', 'New customer registered: Guest User', 'customer.php', 67, 1, '2026-01-19 02:05:12'),
(52, 'customer', 67, 'registration_approved', 'Registration Approved!', 'Welcome Guest User! Your registration has been approved by the admin. You can now enjoy all features.', 'dashboard.php', 67, 0, '2026-01-19 02:07:18'),
(53, 'admin', 1, 'new_seller', 'New Seller Application', 'New seller application from: seller@gmail.com', 'seller-management.php', 11, 1, '2026-01-23 05:51:20'),
(54, 'customer', 56, 'order_delivered', 'Order Update', 'Your order #1760335448 status has been updated to: Processing - Your order is being processed by the seller.', 'customer-order.php', 1760335448, 0, '2026-01-23 06:09:05'),
(55, 'customer', 56, 'order_delivered', 'Order Update', 'Your order #1760335448 status has been updated to: Packed - Your order has been packed and is ready for shipping.', 'customer-order.php', 1760335448, 0, '2026-01-23 06:09:25'),
(56, 'customer', 52, 'order_delivered', 'Order Update', 'Your order #1760412936 status has been updated to: Processing - Your order is being processed by the seller.', 'customer-order.php', 1760412936, 1, '2026-01-23 06:11:15'),
(57, 'customer', 56, 'order_delivered', 'Order Update', 'Your order #1760335448 status has been updated to: Shipped - Your order has been shipped! Tracking: 54445335', 'customer-order.php', 1760335448, 0, '2026-01-23 06:11:31'),
(58, 'customer', 52, 'order_delivered', 'Order Update', 'Your order #1760412936 status has been updated to: Packed - Your order has been packed and is ready for shipping.', 'customer-order.php', 1760412936, 1, '2026-01-23 06:12:10'),
(59, 'customer', 52, 'order_delivered', 'Order Update', 'Your order #1760412936 status has been updated to: Shipped - Your order has been shipped! Tracking: 34344', 'customer-order.php', 1760412936, 1, '2026-01-23 06:12:20'),
(60, 'customer', 57, 'order_delivered', 'Order Update', 'Your order #1760416967 status has been updated to: Processing - Your order is being processed by the seller.', 'customer-order.php', 1760416967, 0, '2026-01-23 06:22:36'),
(61, 'customer', 57, 'order_delivered', 'Order Update', 'Your order #1760416967 status has been updated to: Shipped - Your order has been shipped! Tracking: 35355454', 'customer-order.php', 1760416967, 0, '2026-01-23 06:25:57'),
(62, 'customer', 52, 'request_rejected', 'Request Rejected', 'Your Cancellation request for order #1768717397 (Amazfit GTS 3 Smart Watch for Android iPhone) has been rejected by the seller. Please contact support if you have questions.', 'customer-order.php?type=return_refund', 6, 1, '2026-01-23 06:28:18'),
(63, 'admin', 1, 'cancel_request', 'Cancellation Request Rejected', 'Seller Alejandro  rejected Cancellation request #6 for order #1768717397 (Amazfit GTS 3 Smart Watch for Android iPhone). Previous status: Under Review.', 'return-refund-cancel.php?id=6', 6, 1, '2026-01-23 06:28:18'),
(64, 'customer', 52, 'order_delivered', 'Order Update', 'Your order #1768626816 status has been updated to: Packed - Your order has been packed and is ready for shipping.', 'customer-order.php', 1768626816, 1, '2026-01-23 06:51:26'),
(65, 'customer', 52, 'order_delivered', 'Order Update', 'Your order #1768626816 status has been updated to: Shipped - Your order has been shipped! Tracking: 544334343', 'customer-order.php', 1768626816, 1, '2026-01-23 06:51:39'),
(66, 'admin', 1, 'new_seller', 'New Seller Application', 'New seller application from: Test Seller', 'seller-management.php', 12, 1, '2026-01-23 08:22:25'),
(67, 'customer', 57, 'order_delivered', 'Order Update', 'Your order #1760418956 status has been updated to: Processing - Your order is being processed by the seller.', 'customer-order.php', 1760418956, 0, '2026-01-23 12:38:22'),
(68, 'admin', 1, 'new_seller', 'New Seller Application', 'New seller application from: er', 'seller-management.php', 13, 1, '2026-01-23 13:25:31'),
(69, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 04:57:22'),
(70, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:08:21'),
(71, 'customer', 52, 'new_message', 'New Message', 'You have a new message from Alejandro ', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:09:37'),
(72, 'customer', 52, 'new_message', 'New Message', 'You have a new message from Alejandro ', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:12:01'),
(73, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:13:47'),
(74, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:19:58'),
(75, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:20:50'),
(76, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:21:58'),
(77, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:21:58'),
(78, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:22:23'),
(79, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:32:07'),
(80, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:32:07'),
(81, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:32:17'),
(82, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:32:25'),
(83, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:32:30'),
(84, 'customer', 52, 'new_message', 'New Message', 'You have a new message from Alejandro ', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:32:44'),
(85, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:34:49'),
(86, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:34:57'),
(87, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:34:57'),
(88, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:35:05'),
(89, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:35:05'),
(90, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:35:13'),
(91, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:40:58'),
(92, 'customer', 52, 'new_message', 'New Message', 'You have a new message from Alejandro ', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:44:05'),
(93, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:44:19'),
(94, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:44:19'),
(95, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:44:27'),
(96, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:44:27'),
(97, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:45:20'),
(98, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:45:20'),
(99, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:46:18'),
(100, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:46:56'),
(101, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:46:56'),
(102, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:47:36'),
(103, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:48:37'),
(104, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:48:37'),
(105, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:48:59'),
(106, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:48:59'),
(107, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:49:15'),
(108, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:49:21'),
(109, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:59:35'),
(110, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:59:35'),
(111, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 05:59:48'),
(112, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 05:59:48'),
(113, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:00:39'),
(114, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:00:44'),
(115, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:00:44'),
(116, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:01:26'),
(117, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:05:17'),
(118, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:05:17'),
(119, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:07:33'),
(120, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:07:33'),
(121, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:10:43'),
(122, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:10:43'),
(123, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:13:58'),
(124, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:13:58'),
(125, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:20:13'),
(126, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:20:13'),
(127, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:20:19'),
(128, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:20:19'),
(129, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:26:34'),
(130, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:26:34'),
(131, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:29:39'),
(132, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:29:39'),
(133, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:33:45'),
(134, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:33:45'),
(135, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:35:33'),
(136, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:35:33'),
(137, 'customer', 52, 'new_message', 'New Message', 'You have a new message from Alejandro ', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:37:13'),
(138, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:40:28'),
(139, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:40:28'),
(140, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:41:02'),
(141, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:41:35'),
(142, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:41:35'),
(143, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:41:52'),
(144, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:58:05'),
(145, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:58:05'),
(146, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:59:07'),
(147, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:59:07'),
(148, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 06:59:32'),
(149, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 06:59:32'),
(150, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 07:01:41'),
(151, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 07:01:41'),
(152, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 07:02:03'),
(153, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 07:02:03'),
(154, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 07:29:59'),
(155, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 07:29:59'),
(156, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 07:30:15'),
(157, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 07:30:15'),
(158, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:34:30'),
(159, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:34:30'),
(160, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:34:42'),
(161, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:34:42'),
(162, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:36:04'),
(163, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:36:04'),
(164, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:36:15'),
(165, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:36:15'),
(166, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:36:26'),
(167, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:36:26'),
(168, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:36:45'),
(169, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:36:45'),
(170, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:36:59'),
(171, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:36:59'),
(172, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:37:07'),
(173, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:37:07'),
(174, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:37:21'),
(175, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:37:21'),
(176, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:37:31'),
(177, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:37:31'),
(178, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:37:41'),
(179, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:37:41'),
(180, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:37:52'),
(181, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:37:52'),
(182, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:38:04'),
(183, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:38:04'),
(184, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:38:22'),
(185, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:38:22'),
(186, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:38:40'),
(187, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:38:40'),
(188, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:38:54'),
(189, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:38:54'),
(190, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:39:04'),
(191, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'seller/messages.php?conversation_id=1', 1, 1, '2026-01-24 11:39:04'),
(192, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:44:17'),
(193, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=1', 1, 1, '2026-01-24 11:44:17'),
(194, 'admin', 1, 'new_user', 'New User Registration', 'New customer registered: fdfd', 'customer.php', 68, 1, '2026-01-24 12:57:59'),
(195, 'customer', 68, 'registration_approved', 'Registration Approved!', 'Welcome fdfd! Your registration has been approved by the admin. You can now enjoy all features.', 'dashboard.php', 68, 1, '2026-01-24 12:58:18'),
(196, 'customer', 68, 'registration_approved', 'Registration Approved!', 'Welcome fdfd! Your registration has been approved by the admin. You can now enjoy all features.', 'dashboard.php', 68, 1, '2026-01-24 13:02:00'),
(197, 'customer', 67, 'registration_approved', 'Registration Approved!', 'Welcome Guest User! Your registration has been approved by the admin. You can now enjoy all features.', 'dashboard.php', 67, 0, '2026-01-24 13:02:40'),
(198, 'customer', 67, 'registration_approved', 'Registration Approved!', 'Welcome Guest User! Your registration has been approved by the admin. You can now enjoy all features.', 'dashboard.php', 67, 0, '2026-01-24 13:02:48'),
(199, 'admin', 1, 'new_user', 'New User Registration', 'New customer registered: wer', 'customer.php', 69, 1, '2026-01-24 13:12:21'),
(200, 'admin', 1, 'new_user', 'New User Registration', 'New customer registered: weewrr', 'customer.php', 70, 1, '2026-01-24 13:16:22'),
(201, 'admin', 1, 'new_user', 'New User Registration', 'New customer registered: ysregre', 'customer.php', 71, 1, '2026-01-24 13:29:58'),
(202, 'admin', 1, 'new_user', 'New User Registration', 'New customer registered: rerere', 'customer.php', 72, 1, '2026-01-24 13:39:31'),
(203, 'admin', 1, 'new_user', 'New User Registration', 'New customer registered: trrttr', 'customer.php', 73, 1, '2026-01-24 13:52:35'),
(204, 'admin', 1, 'new_seller', 'New Seller Application', 'New seller application from: errere', 'seller-management.php', 14, 1, '2026-01-24 14:06:07'),
(205, 'admin', 1, 'new_seller', 'New Seller Application', 'New seller application from: eyuuye', 'seller-management.php', 15, 1, '2026-01-24 14:18:14'),
(206, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-30 08:17:01'),
(207, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=1', 1, 1, '2026-01-30 08:17:01'),
(208, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 1, '2026-01-30 08:17:08'),
(209, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=1', 1, 1, '2026-01-30 08:17:08'),
(210, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=1', 1, 1, '2026-01-30 08:17:16'),
(211, 'customer', 52, 'new_message', 'New Message', 'You have a new message from Alejandro ', 'messages.php?conversation_id=1', 1, 0, '2026-01-30 12:10:50'),
(212, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 0, '2026-01-30 12:12:05'),
(213, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=1', 1, 1, '2026-01-30 12:12:05'),
(214, 'customer', 52, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=1', 1, 0, '2026-01-30 12:12:14'),
(215, 'seller', 4, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=1', 1, 1, '2026-01-30 12:12:14'),
(216, 'customer', 52, 'new_message', 'New Message', 'You have a new message from Alejandro ', 'messages.php?conversation_id=1', 1, 0, '2026-01-30 12:12:46'),
(217, 'admin', 1, 'new_user', 'New User Registration', 'New customer registered: flores', 'customer.php', 74, 1, '2026-01-30 12:45:23'),
(218, 'seller', 4, 'new_order', 'New Order Received!', 'You have a new order for 1 x Men\'s Ultra Cotton T-Shirt, Multipack', 'order.php', 1769777463, 1, '2026-01-30 12:51:03'),
(219, 'admin', 1, 'high_value_order', 'Order Alert', 'Order #1769777463 worth P190 placed by flores', 'order.php', 1769777463, 1, '2026-01-30 12:51:03'),
(220, 'customer', 74, 'order_confirmation', 'Order Confirmed!', 'Your order #1769777463 for P190 has been confirmed.', 'customer-order.php', 1769777463, 1, '2026-01-30 12:51:03'),
(221, 'customer', 74, 'order_delivered', 'Order Update', 'Your order #1769777463 status has been updated to: Packed - Your order has been packed and is ready for shipping.', 'customer-order.php', 1769777463, 1, '2026-01-30 12:52:44'),
(222, 'customer', 74, 'order_delivered', 'Order Update', 'Your order #1769777463 status has been updated to: Shipped - Your order has been shipped! Tracking: 12345657', 'customer-order.php', 1769777463, 1, '2026-01-30 12:53:32'),
(223, 'seller', 4, 'new_order', 'New Order Received!', 'You have a new order for 6 x Under Armour Men\'s Sportstyle Left Chest Short Sleeve T-shirt', 'order.php', 1769778072, 1, '2026-01-30 13:01:12'),
(224, 'admin', 1, 'high_value_order', 'Order Alert', 'Order #1769778072 worth P4980 placed by flores', 'order.php', 1769778072, 1, '2026-01-30 13:01:12'),
(225, 'customer', 74, 'order_confirmation', 'Order Confirmed!', 'Your order #1769778072 for P4980 has been confirmed.', 'customer-order.php', 1769778072, 1, '2026-01-30 13:01:12'),
(226, 'seller', 4, 'new_order', 'New Order Received!', 'You have a new order for 6 x Under Armour Men\'s Sportstyle Left Chest Short Sleeve T-shirt', 'order.php', 1769778094, 1, '2026-01-30 13:01:34'),
(227, 'admin', 1, 'high_value_order', 'Order Alert', 'Order #1769778094 worth P4980 placed by flores', 'order.php', 1769778094, 1, '2026-01-30 13:01:34'),
(228, 'customer', 74, 'order_confirmation', 'Order Confirmed!', 'Your order #1769778094 for P4980 has been confirmed.', 'customer-order.php', 1769778094, 1, '2026-01-30 13:01:34'),
(229, 'customer', 74, 'cancel_request', 'Cancellation Request Submitted', 'Your cancellation request for order #1769778072 has been submitted. Reason: Changed my mind. The seller will review your request.', 'customer-order.php?type=return_refund', 7, 1, '2026-01-30 13:02:07'),
(230, 'seller', 4, 'cancel_request', 'New Cancellation Request', 'A customer has requested a Cancellation for order #1769778072', 'return-refund-cancel.php', 7, 1, '2026-01-30 13:02:07'),
(231, 'admin', 1, 'cancel_request', 'New Cancellation Request', 'Customer flores has requested cancellation for order #1769778072 (Under Armour Men\'s Sportstyle Left Chest Short Sleeve T-shirt). Reason: Changed my mind', 'return-refund-cancel.php?id=7', 7, 1, '2026-01-30 13:02:07'),
(232, 'customer', 74, 'request_approved', 'Refund Processed!', 'Great news! Your Cancellation request for order #1769778072 has been processed. Your refund is on the way.', 'customer-order.php?type=return_refund', 7, 1, '2026-01-30 13:03:54'),
(233, 'admin', 1, 'cancel_request', 'Cancellation Status Updated', 'Seller Alejandro  updated Cancellation request #7 for order #1769778072 from \'Under Review\' to \'Refunded\'.', 'return-refund-cancel.php?id=7', 7, 1, '2026-01-30 13:03:54'),
(234, 'customer', 74, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=4', 4, 1, '2026-01-30 13:11:17'),
(235, 'seller', 4, 'new_message', 'New Message', 'You have a new message from flores', 'messages.php?conversation_id=4', 4, 1, '2026-01-30 13:11:17'),
(236, 'customer', 74, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=4', 4, 1, '2026-01-30 13:11:32'),
(237, 'seller', 4, 'new_message', 'New Message', 'You have a new message from flores', 'messages.php?conversation_id=4', 4, 1, '2026-01-30 13:11:32'),
(238, 'customer', 74, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=4', 4, 1, '2026-01-30 13:11:56'),
(239, 'seller', 4, 'new_message', 'New Message', 'You have a new message from flores', 'messages.php?conversation_id=4', 4, 1, '2026-01-30 13:11:56'),
(240, 'customer', 74, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=4', 4, 1, '2026-01-30 13:12:11'),
(241, 'seller', 4, 'new_message', 'New Message', 'You have a new message from flores', 'messages.php?conversation_id=4', 4, 1, '2026-01-30 13:12:11'),
(242, 'customer', 74, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=4', 4, 1, '2026-01-30 13:12:31'),
(243, 'seller', 4, 'new_message', 'New Message', 'You have a new message from flores', 'messages.php?conversation_id=4', 4, 1, '2026-01-30 13:12:31'),
(244, 'customer', 74, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=4', 4, 1, '2026-01-30 13:12:34'),
(245, 'seller', 4, 'new_message', 'New Message', 'You have a new message from flores', 'messages.php?conversation_id=4', 4, 1, '2026-01-30 13:12:34'),
(246, 'customer', 74, 'order_delivered', 'Order Update', 'Your order #1769778094 status has been updated to: Packed - Your order has been packed and is ready for shipping.', 'customer-order.php', 1769778094, 1, '2026-01-30 14:02:00'),
(247, 'customer', 57, 'order_delivered', 'Order Update', 'Your order #1760418956 status has been updated to: Shipped - Your order has been shipped! Tracking: 12345657', 'customer-order.php', 1760418956, 0, '2026-01-30 14:02:53'),
(248, 'customer', 74, 'order_delivered', 'Order Update', 'Your order #1769778094 status has been updated to: Shipped - Your order has been shipped! Tracking: 12345657', 'customer-order.php', 1769778094, 1, '2026-01-30 14:03:26'),
(249, 'seller', 4, 'new_order', 'New Order Received!', 'You have a new order for 1 x Men\'s Ultra Cotton T-Shirt, Multipack', 'order.php', 1769867252, 1, '2026-01-31 13:47:32'),
(250, 'admin', 1, 'high_value_order', 'Order Alert', 'Order #1769867252 worth P190 placed by flores', 'order.php', 1769867252, 1, '2026-01-31 13:47:32'),
(251, 'customer', 74, 'order_confirmation', 'Order Confirmed!', 'Your order #1769867252 for P190 has been confirmed.', 'customer-order.php', 1769867252, 1, '2026-01-31 13:47:32'),
(252, 'customer', 74, 'order_delivered', 'Order Update', 'Your order #1769867252 status has been updated to: Packed - Your order has been packed and is ready for shipping.', 'customer-order.php', 1769867252, 1, '2026-01-31 13:49:41'),
(253, 'customer', 74, 'order_delivered', 'Order Update', 'Your order #1769867252 status has been updated to: Shipped - Your order has been shipped! Tracking: 12345657', 'customer-order.php', 1769867252, 1, '2026-01-31 13:50:14'),
(254, 'admin', 1, 'new_seller', 'New Seller Application', 'New seller application from: john', 'seller-management.php', 16, 1, '2026-02-01 08:55:43'),
(255, 'customer', 74, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=4', 4, 1, '2026-02-01 12:10:26'),
(256, 'seller', 12, 'warning', 'Policy Warning', 'You have received a warning: This is a test warning', NULL, NULL, 0, '2026-02-02 01:41:30'),
(257, 'seller', 4, 'product_rejected', 'Product Rejected', 'Your product \'Men\'s Long Cuffed Jogger Yoga Sweat Pants\' was rejected. Reason: ', NULL, NULL, 1, '2026-02-02 01:51:27'),
(258, 'seller', 4, 'product_approved', 'Product Approved', 'Your product \'MOLTEN Basketball FIBA GG7X Size 7 Indoor Outdoor Training Ball\' has been approved and is now live!', NULL, NULL, 1, '2026-02-02 01:51:42'),
(259, 'seller', 3, 'product_rejected', 'Product Rejected', 'Your product \'Women\'s Tea Length Dress with Rosette Detail (Petite & Regular)\' was rejected. Reason: Product violates platform policies', NULL, NULL, 0, '2026-02-02 02:13:00'),
(260, 'seller', 3, 'product_rejected', 'Product Rejected', 'Your product \'Women\'s Tea Length Dress with Rosette Detail (Petite & Regular)\' was rejected. Reason: ', NULL, NULL, 0, '2026-02-02 02:16:50'),
(261, 'seller', 3, 'product_rejected', 'Product Rejected', 'Your product \'Women\'s Fuzzy Fleece Lapel Open Front Long Cardigan Coat\' was rejected. Reason: ', NULL, NULL, 0, '2026-02-02 02:17:02'),
(262, 'seller', 3, 'product_rejected', 'Product Rejected', 'Your product \'Women\'s Fuzzy Fleece Lapel Open Front Long Cardigan Coat\' was rejected. Reason: ', NULL, NULL, 0, '2026-02-02 02:17:07'),
(263, 'seller', 3, 'product_rejected', 'Product Rejected', 'Your product \'Women\'s Tea Length Dress with Rosette Detail (Petite & Regular)\' was rejected. Reason: Product violates platform policies', NULL, NULL, 0, '2026-02-02 02:17:25'),
(264, 'admin', 1, 'new_user', 'New User Registration', 'New customer registered: John Luis S. Mollera', 'customer.php', 75, 1, '2026-02-02 03:21:36'),
(265, 'seller', 4, 'new_order', 'New Order Received!', 'You have a new order for 1 x Men\'s Ultra Cotton T-Shirt, Multipack', 'order.php', 1770003080, 1, '2026-02-02 03:31:20'),
(266, 'admin', 1, 'high_value_order', 'Order Alert', 'Order #1770003080 worth P190 placed by flores', 'order.php', 1770003080, 1, '2026-02-02 03:31:20'),
(267, 'customer', 74, 'order_confirmation', 'Order Confirmed!', 'Your order #1770003080 for P190 has been confirmed.', 'customer-order.php', 1770003080, 1, '2026-02-02 03:31:20'),
(268, 'customer', 74, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 03:50:44'),
(269, 'seller', 4, 'new_message', 'New Message', 'You have a new message from flores', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 03:50:44'),
(270, 'customer', 74, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 03:53:17'),
(271, 'customer', 74, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 03:53:20'),
(272, 'customer', 74, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 03:53:29'),
(273, 'customer', 74, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 03:53:32'),
(274, 'admin', 1, 'new_seller', 'New Seller Application', 'New seller application from: john', 'seller-management.php', 17, 1, '2026-02-02 04:50:10'),
(275, 'admin', 1, 'new_user', 'New User Registration', 'New customer registered: john', 'customer.php', 76, 1, '2026-02-02 05:02:01'),
(276, 'seller', 3, 'new_order', 'New Order Received!', 'You have a new order for 1 x Loose-fit One-Shoulder Cutout Rib Knit Maxi Dress', 'order.php', 1770008709, 0, '2026-02-02 05:05:09'),
(277, 'admin', 1, 'high_value_order', 'Order Alert', 'Order #1770008709 worth P390 placed by john', 'order.php', 1770008709, 1, '2026-02-02 05:05:09'),
(278, 'customer', 76, 'order_confirmation', 'Order Confirmed!', 'Your order #1770008709 for P390 has been confirmed.', 'customer-order.php', 1770008709, 0, '2026-02-02 05:05:09'),
(279, 'seller', 4, 'new_order', 'New Order Received!', 'You have a new order for 1 x Amazfit GTS 3 Smart Watch for Android iPhone', 'order.php', 1770009569, 1, '2026-02-02 05:19:29'),
(280, 'admin', 1, 'high_value_order', 'Order Alert', 'Order #1770009569 worth P1790 placed by john', 'order.php', 1770009569, 1, '2026-02-02 05:19:29'),
(281, 'customer', 76, 'order_confirmation', 'Order Confirmed!', 'Your order #1770009569 for P1790 has been confirmed.', 'customer-order.php', 1770009569, 0, '2026-02-02 05:19:29'),
(282, 'seller', 4, 'new_order', 'New Order Received!', 'You have a new order for 1 x Under Armour Men\'s Sportstyle Left Chest Short Sleeve T-shirt', 'order.php', 1770009744, 1, '2026-02-02 05:22:24'),
(283, 'admin', 1, 'high_value_order', 'Order Alert', 'Order #1770009744 worth P830 placed by flores', 'order.php', 1770009744, 1, '2026-02-02 05:22:24'),
(284, 'customer', 74, 'order_confirmation', 'Order Confirmed!', 'Your order #1770009744 for P830 has been confirmed.', 'customer-order.php', 1770009744, 1, '2026-02-02 05:22:24'),
(285, 'customer', 74, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 05:26:02'),
(286, 'seller', 4, 'new_message', 'New Message', 'You have a new message from flores', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 05:26:02'),
(287, 'customer', 74, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 05:26:26'),
(288, 'seller', 4, 'new_message', 'New Message', 'You have a new message from flores', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 05:26:26'),
(289, 'customer', 74, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 05:26:45'),
(290, 'seller', 4, 'new_message', 'New Message', 'You have a new message from flores', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 05:26:45'),
(291, 'customer', 74, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 05:27:12'),
(292, 'seller', 4, 'new_message', 'New Message', 'You have a new message from flores', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 05:27:12'),
(293, 'customer', 74, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 05:27:24'),
(294, 'seller', 4, 'new_message', 'New Message', 'You have a new message from flores', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 05:27:24');
INSERT INTO `tbl_notifications` (`notification_id`, `user_type`, `user_id`, `type`, `title`, `message`, `link`, `reference_id`, `is_read`, `created_at`) VALUES
(295, 'admin', 1, 'high_value_order', 'Order Alert', 'Order #1770025563 worth P6000 placed by flores', 'order.php', 1770025563, 1, '2026-02-02 09:46:03'),
(296, 'customer', 74, 'order_confirmation', 'Order Confirmed!', 'Your order #1770025563 for P6000 has been confirmed.', 'customer-order.php', 1770025563, 1, '2026-02-02 09:46:03'),
(297, 'customer', 74, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 13:19:48'),
(298, 'seller', 4, 'new_message', 'New Message', 'You have a new message from flores', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 13:19:48'),
(299, 'customer', 74, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 13:20:23'),
(300, 'customer', 74, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 13:21:14'),
(301, 'seller', 4, 'new_message', 'New Message', 'You have a new message from flores', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 13:21:14'),
(302, 'customer', 74, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 13:21:33'),
(303, 'customer', 74, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 13:22:00'),
(304, 'customer', 74, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 13:22:14'),
(305, 'customer', 74, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=4', 4, 1, '2026-02-02 13:22:29'),
(306, 'customer', 52, 'request_rejected', 'Request Rejected', 'Your Cancellation request for order #1768717283 (Men\'s Ultra Cotton T-Shirt, Multipack) has been rejected by the seller. Please contact support if you have questions.', 'customer-order.php?type=return_refund', 5, 0, '2026-02-02 13:30:57'),
(307, 'admin', 1, 'cancel_request', 'Cancellation Request Rejected', 'Seller Rex rejected Cancellation request #5 for order #1768717283 (Men\'s Ultra Cotton T-Shirt, Multipack). Previous status: Disputed.', 'return-refund-cancel.php?id=5', 5, 1, '2026-02-02 13:30:57'),
(308, 'customer', 52, 'request_rejected', 'Request Rejected', 'Your Cancellation request for order #1768717802 (Men\'s Ultra Cotton T-Shirt, Multipack) has been rejected by the seller. Please contact support if you have questions.', 'customer-order.php?type=return_refund', 4, 0, '2026-02-02 13:31:05'),
(309, 'admin', 1, 'cancel_request', 'Cancellation Request Rejected', 'Seller Rex rejected Cancellation request #4 for order #1768717802 (Men\'s Ultra Cotton T-Shirt, Multipack). Previous status: Returning.', 'return-refund-cancel.php?id=4', 4, 1, '2026-02-02 13:31:05'),
(310, 'admin', 1, 'new_user', 'New User Registration', 'New customer registered: Roshairo Romero L. ', 'customer.php', 77, 1, '2026-02-03 00:27:54'),
(311, 'admin', 1, 'new_seller', 'New Seller Application', 'New seller application from: flores', 'seller-management.php', 18, 1, '2026-02-03 08:59:46'),
(312, 'admin', 1, 'new_seller', 'New Seller Application', 'New seller application from: fdtdg', 'seller-management.php', 19, 1, '2026-02-03 09:12:39'),
(313, 'admin', 1, 'new_seller', 'New Seller Application', 'New seller application from: Rose ann', 'seller-management.php', 20, 1, '2026-02-03 09:25:02'),
(314, 'customer', 74, 'new_message', 'New Message', 'You have a new message from AI Assistant', 'messages.php?conversation_id=4', 4, 1, '2026-02-09 03:10:00'),
(315, 'seller', 4, 'new_message', 'New Message', 'You have a new message from flores', 'messages.php?conversation_id=4', 4, 1, '2026-02-09 03:10:00'),
(316, 'customer', 74, 'new_message', 'New Message', 'You have a new message from Rex', 'messages.php?conversation_id=4', 4, 1, '2026-02-09 03:11:20');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order`
--

CREATE TABLE `tbl_order` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `size` varchar(100) NOT NULL,
  `color` varchar(100) NOT NULL,
  `quantity` varchar(50) NOT NULL,
  `unit_price` varchar(50) NOT NULL,
  `payment_id` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_order`
--

INSERT INTO `tbl_order` (`id`, `product_id`, `product_name`, `size`, `color`, `quantity`, `unit_price`, `payment_id`) VALUES
(39, 126, 'Amazfit GTS 3 Smart Watch for Android iPhone', 'Free Size', 'Black', '1', '1790', '1760335448'),
(40, 120, 'Women\'s Thin Cotton Zip Up Hoodie Jacket', 'XS', 'Red', '1', '320', '1760338461'),
(41, 112, 'Men\'s Soft Classic Sneaker', '40', 'Coffee', '2', '910', '1760412755'),
(42, 112, 'Men\'s Soft Classic Sneaker', '40', 'Coffee', '2', '910', '1760412936'),
(44, 111, 'Men\'s Fleece Jogger Pant', 'M', 'Lightblue', '1', '370', '1760416886'),
(45, 111, 'Men\'s Fleece Jogger Pant', 'M', 'Lightblue', '1', '370', '1760416967'),
(49, 113, 'Men\'s Ultra Cotton T-Shirt, Multipack', 'XS', 'Blue', '5', '190', '1760418956'),
(50, 113, 'Men\'s Ultra Cotton T-Shirt, Multipack', 'XS', 'Blue', '1', '190', '1767935338'),
(53, 126, 'Amazfit GTS 3 Smart Watch for Android iPhone', 'Free Size', 'Black', '1', '1790', '1767940232'),
(54, 122, 'Truck Boys Pajamas Toddler Sleepwear Clothes', 'XS', 'Blue', '1', '370', '1767943325'),
(55, 128, 'ASUS FA506NC-HN011W TUF Gaming GeForce RTXâ„¢ 3050 AMD Ryzenâ„¢ 5 Laptop (Graphite Black)', '512 GB 16 GB', 'Black', '2', '46995', '1768116685'),
(56, 113, 'Men\'s Ultra Cotton T-Shirt, Multipack', 'XS', 'Blue', '1', '190', '1768116765'),
(66, 113, 'Men\'s Ultra Cotton T-Shirt, Multipack', 'XS', 'Blue', '1', '190', '1768566052'),
(67, 113, 'Men\'s Ultra Cotton T-Shirt, Multipack', 'XS', 'Blue', '1', '190', '1768566597'),
(75, 113, 'Men\'s Ultra Cotton T-Shirt, Multipack', 'XS', 'Blue', '1', '190', '1768568827'),
(76, 113, 'Men\'s Ultra Cotton T-Shirt, Multipack', 'XS', 'Blue', '1', '190', '1768569077'),
(77, 113, 'Men\'s Ultra Cotton T-Shirt, Multipack', 'XS', 'Blue', '1', '190', '1768569225'),
(91, 126, 'Amazfit GTS 3 Smart Watch for Android iPhone', 'Free Size', 'Black', '1', '1790', '1768575582'),
(96, 112, 'Men\'s Soft Classic Sneaker', '40', 'Coffee', '2', '910', '1768626778'),
(97, 126, 'Amazfit GTS 3 Smart Watch for Android iPhone', 'Free Size', 'Black', '1', '1790', '1768626816'),
(106, 113, 'Men\'s Ultra Cotton T-Shirt, Multipack', 'XS', 'Blue', '1', '190', '1769777463'),
(107, 110, 'Under Armour Men\'s Sportstyle Left Chest Short Sleeve T-shirt', 'M', 'Black', '6', '830', '1769778072'),
(108, 110, 'Under Armour Men\'s Sportstyle Left Chest Short Sleeve T-shirt', 'M', 'Black', '6', '830', '1769778094'),
(109, 113, 'Men\'s Ultra Cotton T-Shirt, Multipack', 'XS', 'Blue', '1', '190', '1769867252'),
(112, 126, 'Amazfit GTS 3 Smart Watch for Android iPhone', 'Free Size', 'Black', '1', '1790', '1770009569'),
(113, 110, 'Under Armour Men\'s Sportstyle Left Chest Short Sleeve T-shirt', 'M', 'Black', '1', '830', '1770009744');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order_fulfillment`
--

CREATE TABLE `tbl_order_fulfillment` (
  `fulfillment_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `payment_id` varchar(255) NOT NULL,
  `product_id` int(11) NOT NULL,
  `fulfillment_location` varchar(50) NOT NULL DEFAULT 'seller_warehouse' COMMENT 'seller_warehouse, fulfillment_center',
  `location_id` int(11) DEFAULT NULL COMMENT 'fulfillment_center_id if fulfillment_location is fulfillment_center',
  `fulfillment_status` varchar(50) NOT NULL DEFAULT 'pending' COMMENT 'pending, processing, shipped, delivered, cancelled',
  `shipped_date` date DEFAULT NULL,
  `tracking_number` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order_shipping`
--

CREATE TABLE `tbl_order_shipping` (
  `shipping_id` int(11) NOT NULL,
  `payment_id` varchar(255) NOT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `shipping_channel_id` int(11) DEFAULT NULL,
  `awb_number` varchar(100) DEFAULT NULL COMMENT 'Air Waybill / Tracking Number',
  `fulfillment_status` varchar(50) NOT NULL DEFAULT 'pending' COMMENT 'pending, processing, packed, shipped, in_transit, out_for_delivery, delivered, failed_delivery, returned',
  `packed_at` datetime DEFAULT NULL,
  `shipped_at` datetime DEFAULT NULL,
  `in_transit_at` datetime DEFAULT NULL,
  `out_for_delivery_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `ship_by_date` datetime DEFAULT NULL COMMENT 'Deadline to ship based on DTS',
  `estimated_delivery_date` date DEFAULT NULL,
  `actual_delivery_date` date DEFAULT NULL,
  `is_late_shipment` tinyint(1) NOT NULL DEFAULT 0,
  `shipping_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_order_shipping`
--

INSERT INTO `tbl_order_shipping` (`shipping_id`, `payment_id`, `seller_id`, `shipping_channel_id`, `awb_number`, `fulfillment_status`, `packed_at`, `shipped_at`, `in_transit_at`, `out_for_delivery_at`, `delivered_at`, `ship_by_date`, `estimated_delivery_date`, `actual_delivery_date`, `is_late_shipment`, `shipping_notes`, `created_at`, `updated_at`) VALUES
(1, '1760335448', 4, 1, '54445335', 'shipped', '2026-01-23 14:09:25', '2026-01-23 14:11:31', NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '2026-01-23 06:09:05', '2026-01-23 06:11:31'),
(2, '1760412936', 4, 4, '34344', 'shipped', '2026-01-23 14:12:10', '2026-01-23 14:12:20', NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '2026-01-23 06:11:15', '2026-01-23 06:12:20'),
(3, '1760416967', 4, 1, '35355454', 'shipped', NULL, '2026-01-23 14:25:57', NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '2026-01-23 06:22:36', '2026-01-23 06:25:57'),
(4, '1768626816', 4, 1, '544334343', 'shipped', NULL, '2026-01-23 14:51:39', NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '2026-01-23 06:51:26', '2026-01-23 06:51:39'),
(5, '1760418956', 4, 7, '12345657', 'shipped', NULL, '2026-01-30 22:02:53', NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '2026-01-23 12:38:22', '2026-01-30 14:02:53'),
(6, '1769777463', 4, 1, '12345657', 'shipped', NULL, '2026-01-30 20:53:32', NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '2026-01-30 12:52:44', '2026-01-30 12:53:32'),
(7, '1769778094', 4, 7, '12345657', 'shipped', NULL, '2026-01-30 22:03:26', NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '2026-01-30 14:02:00', '2026-01-30 14:03:26'),
(8, '1769867252', 4, 1, '12345657', 'shipped', NULL, '2026-01-31 21:50:14', NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, '2026-01-31 13:49:41', '2026-01-31 13:50:14');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_page`
--

CREATE TABLE `tbl_page` (
  `id` int(11) NOT NULL,
  `about_title` varchar(255) NOT NULL,
  `about_content` text NOT NULL,
  `about_banner` varchar(255) NOT NULL,
  `about_meta_title` varchar(255) NOT NULL,
  `about_meta_keyword` text NOT NULL,
  `about_meta_description` text NOT NULL,
  `faq_title` varchar(255) NOT NULL,
  `faq_banner` varchar(255) NOT NULL,
  `faq_meta_title` varchar(255) NOT NULL,
  `faq_meta_keyword` text NOT NULL,
  `faq_meta_description` text NOT NULL,
  `blog_title` varchar(255) NOT NULL,
  `blog_banner` varchar(255) NOT NULL,
  `blog_meta_title` varchar(255) NOT NULL,
  `blog_meta_keyword` text NOT NULL,
  `blog_meta_description` text NOT NULL,
  `contact_title` varchar(255) NOT NULL,
  `contact_banner` varchar(255) NOT NULL,
  `contact_meta_title` varchar(255) NOT NULL,
  `contact_meta_keyword` text NOT NULL,
  `contact_meta_description` text NOT NULL,
  `pgallery_title` varchar(255) NOT NULL,
  `pgallery_banner` varchar(255) NOT NULL,
  `pgallery_meta_title` varchar(255) NOT NULL,
  `pgallery_meta_keyword` text NOT NULL,
  `pgallery_meta_description` text NOT NULL,
  `vgallery_title` varchar(255) NOT NULL,
  `vgallery_banner` varchar(255) NOT NULL,
  `vgallery_meta_title` varchar(255) NOT NULL,
  `vgallery_meta_keyword` text NOT NULL,
  `vgallery_meta_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_page`
--

INSERT INTO `tbl_page` (`id`, `about_title`, `about_content`, `about_banner`, `about_meta_title`, `about_meta_keyword`, `about_meta_description`, `faq_title`, `faq_banner`, `faq_meta_title`, `faq_meta_keyword`, `faq_meta_description`, `blog_title`, `blog_banner`, `blog_meta_title`, `blog_meta_keyword`, `blog_meta_description`, `contact_title`, `contact_banner`, `contact_meta_title`, `contact_meta_keyword`, `contact_meta_description`, `pgallery_title`, `pgallery_banner`, `pgallery_meta_title`, `pgallery_meta_keyword`, `pgallery_meta_description`, `vgallery_title`, `vgallery_banner`, `vgallery_meta_title`, `vgallery_meta_keyword`, `vgallery_meta_description`) VALUES
(1, 'About Us', '<p style=\"border: 0px solid; margin-top: 1.5rem; margin-bottom: 0px;\">Welcome to EcommerceCore2 Project!</p><p style=\"border: 0px solid; margin-top: 1.5rem; margin-bottom: 0px;\"><span style=\"border: 0px solid;\">We aim to offer our customers a variety of the latest products. We\'ve come a long way, so we know exactly which direction to take when supplying you with high quality yet budget-friendly products. We offer all of this while providing excellent customer service and friendly support.</span></p><p style=\"border: 0px solid; margin-top: 1.5rem; margin-bottom: 0px;\"><span style=\"border: 0px solid;\">We always keep an eye on the latest trends in products and put our customers\' wishes first. That is why we have satisfied customers all over the world and are thrilled to be a part of the industry.</span></p><p style=\"border: 0px solid; margin-top: 1.5rem; margin-bottom: 0px;\"><span style=\"border: 0px solid;\">The interests of our customers are always top priority for us, so we hope you will enjoy our products as much as we enjoy making them available to you.</span></p><p style=\"\">We make sure you get the best quality outfits with hassle free returns and exchanges policy. We ensure what you see is exactly what you get!</p><ul><li style=\"text-align: justify;\"><font face=\"apercu, Arial, sans-serif\"><span style=\"font-size: 14px;\">Low Price Guarantee</span></font></li><li style=\"text-align: justify;\"><font face=\"apercu, Arial, sans-serif\"><span style=\"font-size: 14px;\">24/7 Customer Support</span></font></li><li style=\"text-align: justify;\"><font face=\"apercu, Arial, sans-serif\"><span style=\"font-size: 14px;\">E-Mail - Text - Call</span></font></li><li style=\"text-align: justify;\"><font face=\"apercu, Arial, sans-serif\"><span style=\"font-size: 14px;\">We are here for you 24/7 online and via phone.</span></font></li><li style=\"text-align: justify;\"><font face=\"apercu, Arial, sans-serif\"><span style=\"font-size: 14px;\">Sizing &amp; Color</span></font></li><li style=\"text-align: justify;\"><font face=\"apercu, Arial, sans-serif\"><span style=\"font-size: 14px;\">Worldwide Shipping</span></font></li><li style=\"text-align: justify;\"><font face=\"apercu, Arial, sans-serif\"><span style=\"font-size: 14px;\">WeÃ¢â‚¬â„¢d love to expand our business Internationally soon.</span></font></li><li style=\"text-align: justify;\"><font face=\"apercu, Arial, sans-serif\"><span style=\"font-size: 14px;\">Easy Returns</span></font></li></ul><p style=\"text-align: justify; \"><font face=\"apercu, Arial, sans-serif\"><span style=\"font-size: 14px;\">Bought an outfit but want to return it? We have a 3 days easy return policy. Please mail us at support@ecommercephp.com for more details.</span></font></p><p style=\"text-align: justify; \"><font face=\"apercu, Arial, sans-serif\"><span style=\"font-size: 14px;\"><b>Dream Dresses for Every Occasion</b></span></font></p><p style=\"text-align: justify; \"><font face=\"apercu, Arial, sans-serif\"><span style=\"font-size: 14px;\">ecommercecore2.com carries all carefully handpicked by our stylists. If you\'re interested in a particular model, please mail us, we will try our best to offer you the loved dress.</span></font></p><p style=\"text-align: justify; \"><font face=\"apercu, Arial, sans-serif\"><span style=\"font-size: 14px;\"><b>Verified Security</b></span></font></p><p style=\"text-align: justify; \"><font face=\"apercu, Arial, sans-serif\"><span style=\"font-size: 14px;\">All our transactions are and with the highest standards of security. Plus, there\'s a lot to go around too through regular exciting offers and gifts, so spread the word and refer us to everyone from your family, friends and colleagues and get rewarded for it. And to top it all, you can share your user experience by posting reviews. Don\'t wait any longer. Sign up with us now! start stalking, start buying and start loving and start Introducing the beauty in you.</span></font></p>\r\n', 'about-banner.jpg', 'EcommerceCore2 - About Us', 'about, about us, about fashion, about company, about ecommercecore2 project', 'Our goal has always been to get the best in you we brought a huge collection whether you\'re attending a party, wedding, and all those events that require a WOW dress.', 'FAQ', 'faq-banner.jpg', 'EcommerceCore2.com - FAQ', '', '', 'Blog', 'blog-banner.jpg', 'Ecommerce - Blog', '', '', 'Contact Us', 'contact-banner.jpg', 'EcommerceCore2.com - Contact', '', '', 'Photo Gallery', 'pgallery-banner.jpg', 'Ecommerce - Photo Gallery', '', '', 'Video Gallery', 'vgallery-banner.jpg', 'Ecommerce - Video Gallery', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payment`
--

CREATE TABLE `tbl_payment` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `payment_date` varchar(50) NOT NULL,
  `txnid` varchar(255) NOT NULL,
  `paid_amount` int(11) NOT NULL,
  `card_number` varchar(50) NOT NULL,
  `card_cvv` varchar(10) NOT NULL,
  `card_month` varchar(10) NOT NULL,
  `card_year` varchar(10) NOT NULL,
  `bank_transaction_info` text NOT NULL,
  `payment_method` varchar(20) NOT NULL,
  `payment_status` varchar(25) NOT NULL,
  `voucher_id` int(11) DEFAULT NULL,
  `voucher_discount` decimal(10,2) DEFAULT 0.00,
  `cancellation_reason` text DEFAULT NULL,
  `shipping_status` varchar(20) NOT NULL,
  `delivery_status` varchar(50) NOT NULL DEFAULT 'Pending',
  `fulfillment_status` varchar(50) DEFAULT 'pending' COMMENT 'pending, processing, packed, shipped, delivered',
  `ship_by_date` datetime DEFAULT NULL COMMENT 'Deadline to ship based on DTS',
  `awb_number` varchar(100) DEFAULT NULL COMMENT 'Air Waybill / Tracking Number',
  `shipping_channel_id` int(11) DEFAULT NULL,
  `estimated_delivery_date` date DEFAULT NULL,
  `is_late_shipment` tinyint(1) DEFAULT 0,
  `delivery_confirmed_at` datetime DEFAULT NULL,
  `payment_id` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_payment`
--

INSERT INTO `tbl_payment` (`id`, `customer_id`, `customer_name`, `customer_email`, `payment_date`, `txnid`, `paid_amount`, `card_number`, `card_cvv`, `card_month`, `card_year`, `bank_transaction_info`, `payment_method`, `payment_status`, `voucher_id`, `voucher_discount`, `cancellation_reason`, `shipping_status`, `delivery_status`, `fulfillment_status`, `ship_by_date`, `awb_number`, `shipping_channel_id`, `estimated_delivery_date`, `is_late_shipment`, `delivery_confirmed_at`, `payment_id`) VALUES
(97, 52, 'Rex', 'rex@gmail.com', '2025-10-14 11:32:35', '', 1820, '', '', '', '', '', 'PayPal', 'Cancelled', NULL, 0.00, 'Cancelled by administrator', 'Pending', 'Pending', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1760412755'),
(98, 52, 'Rex', 'rex@gmail.com', '2025-10-14 11:35:36', '', 1820, '', '', '', '', '', 'PayPal', 'Completed', NULL, 0.00, NULL, 'Completed', 'Delivered', 'shipped', NULL, '34344', 4, '2026-01-28', 0, '2026-01-23 14:25:17', '1760412936'),
(100, 57, 'akira', 'akira@gmail.com', '2025-10-14 12:41:26', '', 370, '', '', '', '', '', 'PayPal', 'Cancelled', NULL, 0.00, 'Cancelled by administrator', 'Pending', 'Pending', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1760416886'),
(101, 57, 'akira', 'akira@gmail.com', '2025-10-14 12:42:47', '', 370, '', '', '', '', '', 'PayPal', 'Completed', NULL, 0.00, NULL, 'Completed', 'Shipped', 'shipped', NULL, '35355454', 1, '2026-01-28', 0, NULL, '1760416967'),
(105, 57, 'akira', 'akira@gmail.com', '2025-10-14 13:15:56', '', 950, '', '', '', '', '', 'PayPal', 'Completed', NULL, 0.00, NULL, 'Completed', 'Shipped', 'shipped', NULL, '12345657', 7, '2026-02-04', 0, NULL, '1760418956'),
(96, 56, 'Ian Dominic', 'iandominic@gmail.com', '2025-10-13 14:54:21', '', 320, '', '', '', '', '', 'PayPal', 'Cancelled', NULL, 0.00, 'Cancelled by administrator', 'Pending', 'Pending', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1760338461'),
(95, 56, 'Ian Dominic', 'iandominic@gmail.com', '2025-10-13 14:04:08', '', 1790, '', '', '', '', '', 'PayPal', 'Completed', NULL, 0.00, NULL, 'Completed', 'Shipped', 'shipped', NULL, '54445335', 1, '2026-01-28', 0, NULL, '1760335448'),
(106, 52, 'Rex', 'rex@gmail.com', '2026-01-09 13:08:58', '', 190, '', '', '', '', '', 'PayPal', 'Completed', NULL, 0.00, NULL, 'Completed', 'Delivered', 'pending', NULL, NULL, NULL, NULL, 0, '2026-01-09 13:16:29', '1767935338'),
(174, 52, 'Rex', 'rex@gmail.com', '2026-01-16 21:13:45', '', 190, '', '', '', '', '', 'PayMongo', 'Completed', NULL, 0.00, NULL, 'Pending', 'Pending', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1768569225'),
(173, 52, 'Rex', 'rex@gmail.com', '2026-01-16 21:11:17', '', 190, '', '', '', '', '', 'PayMongo', 'Completed', NULL, 0.00, NULL, 'Pending', 'Pending', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1768569077'),
(172, 52, 'Rex', 'rex@gmail.com', '2026-01-16 21:07:07', '', 190, '', '', '', '', '', 'PayMongo', 'Completed', NULL, 0.00, NULL, 'Pending', 'Pending', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1768568827'),
(130, 55, 'Roshairo', 'roshairo@gmail.com', '2026-01-11 15:32:45', 'PAYMONGO_TEST_1768116765', 190, '', '', '', '', 'PAYMONGO_TEST_1768116765', 'PayMongo', 'Completed', NULL, 0.00, NULL, 'Pending', 'Pending', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1768116765'),
(115, 52, 'Rex', 'rex@gmail.com', '2026-01-09 14:30:32', '', 1790, '', '', '', '', '', 'Cash on Delivery', 'Completed', NULL, 0.00, NULL, 'Completed', 'Delivered', 'pending', NULL, NULL, NULL, NULL, 0, '2026-01-16 22:30:23', '1767940232'),
(116, 52, 'Rex', 'rex@gmail.com', '2026-01-09 14:30:32', '', 1790, '', '', '', '', '', 'Cash on Delivery', 'Completed', NULL, 0.00, NULL, 'Completed', 'Delivered', 'pending', NULL, NULL, NULL, NULL, 0, '2026-01-16 22:30:23', '1767940232'),
(128, 55, 'Roshairo', 'roshairo@gmail.com', '2026-01-11 15:31:25', 'PAYMONGO_TEST_1768116685', 93990, '', '', '', '', 'PAYMONGO_TEST_1768116685', 'PayMongo', 'Completed', NULL, 0.00, NULL, 'Pending', 'Pending', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1768116685'),
(129, 55, 'Roshairo', 'roshairo@gmail.com', '2026-01-11 15:31:25', 'PAYMONGO_TEST_1768116685', 93990, '', '', '', '', 'PAYMONGO_TEST_1768116685', 'PayMongo', 'Completed', NULL, 0.00, NULL, 'Pending', 'Pending', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1768116685'),
(123, 52, 'Rex', 'rex@gmail.com', '2026-01-09 15:22:05', '', 370, '', '', '', '', '', 'Cash on Delivery', 'Completed', NULL, 0.00, NULL, 'Pending', 'Pending', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1767943325'),
(164, 52, 'Rex', 'rex@gmail.com', '2026-01-16 20:29:57', '', 190, '', '', '', '', '', 'PayMongo', 'Completed', NULL, 0.00, NULL, 'Completed', 'Delivered', 'pending', NULL, NULL, NULL, NULL, 0, '2026-01-16 20:36:32', '1768566597'),
(162, 52, 'Rex', 'rex@gmail.com', '2026-01-16 20:20:52', '', 190, '', '', '', '', '', 'PayPal', 'Cancelled', NULL, 0.00, NULL, 'Pending', 'Cancelled', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1768566052'),
(188, 52, 'Rex', 'rex@gmail.com', '2026-01-16 22:59:42', '', 1790, '', '', '', '', '', 'Cash on Delivery', 'Completed', NULL, 0.00, NULL, 'Completed', 'Delivered', 'pending', NULL, NULL, NULL, NULL, 0, '2026-01-16 23:02:02', '1768575582'),
(193, 52, 'Rex', 'rex@gmail.com', '2026-01-17 13:12:58', '', 1820, '', '', '', '', '', 'Cash on Delivery', 'Completed', NULL, 0.00, NULL, 'Completed', 'Shipped', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1768626778'),
(194, 52, 'Rex', 'rex@gmail.com', '2026-01-17 13:13:36', '', 1790, '', '', '', '', '', 'PayPal', 'Completed', NULL, 0.00, NULL, 'Completed', 'Shipped', 'shipped', NULL, '544334343', 1, '2026-01-28', 0, '2026-01-18 13:50:26', '1768626816'),
(203, 74, 'flores', 'takahatashun2014@gmail.com', '2026-01-30 20:51:03', '', 190, '', '', '', '', '', 'PayMongo', 'Completed', NULL, 0.00, NULL, 'Completed', 'Delivered', 'shipped', NULL, '12345657', 1, '2026-02-04', 0, '2026-01-30 20:54:24', '1769777463'),
(204, 74, 'flores', 'takahatashun2014@gmail.com', '2026-01-30 21:01:12', '', 4980, '', '', '', '', '', 'Cash on Delivery', 'Cancelled', NULL, 0.00, 'Changed my mind', 'Pending', 'Cancelled', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1769778072'),
(205, 74, 'flores', 'takahatashun2014@gmail.com', '2026-01-30 21:01:12', '', 4980, '', '', '', '', '', 'Cash on Delivery', 'Cancelled', NULL, 0.00, 'Changed my mind', 'Pending', 'Cancelled', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1769778072'),
(206, 74, 'flores', 'takahatashun2014@gmail.com', '2026-01-30 21:01:34', '', 4980, '', '', '', '', '', 'Cash on Delivery', 'Completed', NULL, 0.00, NULL, 'Completed', 'Delivered', 'shipped', NULL, '12345657', 7, '2026-02-04', 0, '2026-01-30 22:04:24', '1769778094'),
(207, 74, 'flores', 'takahatashun2014@gmail.com', '2026-01-31 21:47:32', '', 190, '', '', '', '', '', 'PayMongo', 'Completed', NULL, 0.00, NULL, 'Completed', 'Delivered', 'shipped', NULL, '12345657', 1, '2026-02-05', 0, '2026-01-31 21:50:51', '1769867252'),
(210, 76, 'john', 'johndaruca29@gmail.com', '2026-02-02 13:19:29', '', 1790, '', '', '', '', '', 'Cash on Delivery', 'Completed', NULL, 0.00, NULL, 'Pending', 'Pending', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1770009569'),
(211, 74, 'flores', 'takahatashun2014@gmail.com', '2026-02-02 13:22:24', '', 830, '', '', '', '', '', 'Cash on Delivery', 'Completed', NULL, 0.00, NULL, 'Pending', 'Pending', 'pending', NULL, NULL, NULL, NULL, 0, NULL, '1770009744');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_photo`
--

CREATE TABLE `tbl_photo` (
  `id` int(11) NOT NULL,
  `caption` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_photo`
--

INSERT INTO `tbl_photo` (`id`, `caption`, `photo`) VALUES
(1, 'Photo 1', 'photo-1.jpg'),
(2, 'Photo 2', 'photo-2.jpg'),
(3, 'Photo 3', 'photo-3.jpg'),
(4, 'Photo 4', 'photo-4.jpg'),
(5, 'Photo 5', 'photo-5.jpg'),
(6, 'Photo 6', 'photo-6.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_post`
--

CREATE TABLE `tbl_post` (
  `post_id` int(11) NOT NULL,
  `post_title` varchar(255) NOT NULL,
  `post_slug` varchar(255) NOT NULL,
  `post_content` text NOT NULL,
  `post_date` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `total_view` int(11) NOT NULL,
  `meta_title` varchar(255) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_post`
--

INSERT INTO `tbl_post` (`post_id`, `post_title`, `post_slug`, `post_content`, `post_date`, `photo`, `category_id`, `total_view`, `meta_title`, `meta_keyword`, `meta_description`) VALUES
(1, 'Cu vel choro exerci pri et oratio iisque', 'cu-vel-choro-exerci-pri-et-oratio-iisque', '<p>Lorem ipsum dolor sit amet, qui case probo velit no, an postea scaevola partiendo mei. Id mea fuisset perpetua referrentur. Ut everti ceteros mei, alii discere eum no, duo id malis iuvaret. Ad sint everti accusam vel, ea viderer suscipiantur pri. Brute option minimum in cum, ignota iuvaret an pro.</p>\r\n\r\n<p>Solum atqui intellegebat mea an. Ne ius alterum aliquam. Ea nec populo aliquid mentitum, vis in meliore atomorum, sanctus consequat vituperatoribus duo ea. Ad doctus pertinacia ius, virtute fuisset id has, eum ut modo principes. Qui eu labore adversarium, oporteat delicata qui ut, an qui meliore principes. Id aliquid dolorum nam.</p>\r\n\r\n<p>Reque pericula philosophia ut mei, volumus eligendi mandamus has an. In nobis consulatu pri, has at timeam scaevola, has simul quaeque et. Te nec sale accumsan. Dolorem prodesset efficiendi sea ea.</p>\r\n\r\n<p>Et habeo modus debitis pri, vel quis fierent albucius ne. Ea animal meliore usu, nec etiam dolorum atomorum at, nam in audire mandamus omittantur. Cu ius dicam officiis molestiae, mea volumus officiis cotidieque no. Ut vel possim interpretaris, idque probatus antiopam has ad. Facilisi qualisque te sea, no dolorum mnesarchum usu.</p>\r\n\r\n<p>Eum tota graeci impetus an, eirmod invenire rationibus ne mel. Ignota habemus eum ex, vis omnesque delicata perpetua an. Sit id modo invidunt sapientem, ne eum vocibus dolores phaedrum. Case praesent appellantur eu per.</p>\r\n', '05-09-2017', 'news-1.jpg', 3, 14, 'Cu vel choro exerci pri et oratio iisque', '', ''),
(2, 'Epicurei necessitatibus eu facilisi postulant ', 'epicurei-necessitatibus-eu-facilisi-postulant-', '<p>Lorem ipsum dolor sit amet, qui case probo velit no, an postea scaevola partiendo mei. Id mea fuisset perpetua referrentur. Ut everti ceteros mei, alii discere eum no, duo id malis iuvaret. Ad sint everti accusam vel, ea viderer suscipiantur pri. Brute option minimum in cum, ignota iuvaret an pro.</p>\r\n\r\n<p>Solum atqui intellegebat mea an. Ne ius alterum aliquam. Ea nec populo aliquid mentitum, vis in meliore atomorum, sanctus consequat vituperatoribus duo ea. Ad doctus pertinacia ius, virtute fuisset id has, eum ut modo principes. Qui eu labore adversarium, oporteat delicata qui ut, an qui meliore principes. Id aliquid dolorum nam.</p>\r\n\r\n<p>Reque pericula philosophia ut mei, volumus eligendi mandamus has an. In nobis consulatu pri, has at timeam scaevola, has simul quaeque et. Te nec sale accumsan. Dolorem prodesset efficiendi sea ea.</p>\r\n\r\n<p>Et habeo modus debitis pri, vel quis fierent albucius ne. Ea animal meliore usu, nec etiam dolorum atomorum at, nam in audire mandamus omittantur. Cu ius dicam officiis molestiae, mea volumus officiis cotidieque no. Ut vel possim interpretaris, idque probatus antiopam has ad. Facilisi qualisque te sea, no dolorum mnesarchum usu.</p>\r\n\r\n<p>Eum tota graeci impetus an, eirmod invenire rationibus ne mel. Ignota habemus eum ex, vis omnesque delicata perpetua an. Sit id modo invidunt sapientem, ne eum vocibus dolores phaedrum. Case praesent appellantur eu per.</p>\r\n', '05-09-2017', 'news-2.jpg', 3, 6, 'Epicurei necessitatibus eu facilisi postulant ', '', ''),
(3, 'Mei ut errem legimus periculis eos liber', 'mei-ut-errem-legimus-periculis-eos-liber', '<p>Lorem ipsum dolor sit amet, qui case probo velit no, an postea scaevola partiendo mei. Id mea fuisset perpetua referrentur. Ut everti ceteros mei, alii discere eum no, duo id malis iuvaret. Ad sint everti accusam vel, ea viderer suscipiantur pri. Brute option minimum in cum, ignota iuvaret an pro.</p>\r\n\r\n<p>Solum atqui intellegebat mea an. Ne ius alterum aliquam. Ea nec populo aliquid mentitum, vis in meliore atomorum, sanctus consequat vituperatoribus duo ea. Ad doctus pertinacia ius, virtute fuisset id has, eum ut modo principes. Qui eu labore adversarium, oporteat delicata qui ut, an qui meliore principes. Id aliquid dolorum nam.</p>\r\n\r\n<p>Reque pericula philosophia ut mei, volumus eligendi mandamus has an. In nobis consulatu pri, has at timeam scaevola, has simul quaeque et. Te nec sale accumsan. Dolorem prodesset efficiendi sea ea.</p>\r\n\r\n<p>Et habeo modus debitis pri, vel quis fierent albucius ne. Ea animal meliore usu, nec etiam dolorum atomorum at, nam in audire mandamus omittantur. Cu ius dicam officiis molestiae, mea volumus officiis cotidieque no. Ut vel possim interpretaris, idque probatus antiopam has ad. Facilisi qualisque te sea, no dolorum mnesarchum usu.</p>\r\n\r\n<p>Eum tota graeci impetus an, eirmod invenire rationibus ne mel. Ignota habemus eum ex, vis omnesque delicata perpetua an. Sit id modo invidunt sapientem, ne eum vocibus dolores phaedrum. Case praesent appellantur eu per.</p>\r\n', '05-09-2017', 'news-3.jpg', 3, 1, 'Mei ut errem legimus periculis eos liber', '', ''),
(4, 'Id pro unum pertinax oportere vel', 'id-pro-unum-pertinax-oportere-vel', '<p>Lorem ipsum dolor sit amet, qui case probo velit no, an postea scaevola partiendo mei. Id mea fuisset perpetua referrentur. Ut everti ceteros mei, alii discere eum no, duo id malis iuvaret. Ad sint everti accusam vel, ea viderer suscipiantur pri. Brute option minimum in cum, ignota iuvaret an pro.</p>\r\n\r\n<p>Solum atqui intellegebat mea an. Ne ius alterum aliquam. Ea nec populo aliquid mentitum, vis in meliore atomorum, sanctus consequat vituperatoribus duo ea. Ad doctus pertinacia ius, virtute fuisset id has, eum ut modo principes. Qui eu labore adversarium, oporteat delicata qui ut, an qui meliore principes. Id aliquid dolorum nam.</p>\r\n\r\n<p>Reque pericula philosophia ut mei, volumus eligendi mandamus has an. In nobis consulatu pri, has at timeam scaevola, has simul quaeque et. Te nec sale accumsan. Dolorem prodesset efficiendi sea ea.</p>\r\n\r\n<p>Et habeo modus debitis pri, vel quis fierent albucius ne. Ea animal meliore usu, nec etiam dolorum atomorum at, nam in audire mandamus omittantur. Cu ius dicam officiis molestiae, mea volumus officiis cotidieque no. Ut vel possim interpretaris, idque probatus antiopam has ad. Facilisi qualisque te sea, no dolorum mnesarchum usu.</p>\r\n\r\n<p>Eum tota graeci impetus an, eirmod invenire rationibus ne mel. Ignota habemus eum ex, vis omnesque delicata perpetua an. Sit id modo invidunt sapientem, ne eum vocibus dolores phaedrum. Case praesent appellantur eu per.</p>\r\n', '05-09-2017', 'news-4.jpg', 4, 0, 'Id pro unum pertinax oportere vel', '', ''),
(5, 'Tollit cetero cu usu etiam evertitur', 'tollit-cetero-cu-usu-etiam-evertitur', '<p>Lorem ipsum dolor sit amet, qui case probo velit no, an postea scaevola partiendo mei. Id mea fuisset perpetua referrentur. Ut everti ceteros mei, alii discere eum no, duo id malis iuvaret. Ad sint everti accusam vel, ea viderer suscipiantur pri. Brute option minimum in cum, ignota iuvaret an pro.</p>\r\n\r\n<p>Solum atqui intellegebat mea an. Ne ius alterum aliquam. Ea nec populo aliquid mentitum, vis in meliore atomorum, sanctus consequat vituperatoribus duo ea. Ad doctus pertinacia ius, virtute fuisset id has, eum ut modo principes. Qui eu labore adversarium, oporteat delicata qui ut, an qui meliore principes. Id aliquid dolorum nam.</p>\r\n\r\n<p>Reque pericula philosophia ut mei, volumus eligendi mandamus has an. In nobis consulatu pri, has at timeam scaevola, has simul quaeque et. Te nec sale accumsan. Dolorem prodesset efficiendi sea ea.</p>\r\n\r\n<p>Et habeo modus debitis pri, vel quis fierent albucius ne. Ea animal meliore usu, nec etiam dolorum atomorum at, nam in audire mandamus omittantur. Cu ius dicam officiis molestiae, mea volumus officiis cotidieque no. Ut vel possim interpretaris, idque probatus antiopam has ad. Facilisi qualisque te sea, no dolorum mnesarchum usu.</p>\r\n\r\n<p>Eum tota graeci impetus an, eirmod invenire rationibus ne mel. Ignota habemus eum ex, vis omnesque delicata perpetua an. Sit id modo invidunt sapientem, ne eum vocibus dolores phaedrum. Case praesent appellantur eu per.</p>\r\n', '05-09-2017', 'news-5.jpg', 4, 24, 'Tollit cetero cu usu etiam evertitur', '', ''),
(6, 'Omnes ornatus qui et te aeterno', 'omnes-ornatus-qui-et-te-aeterno', '<p>Lorem ipsum dolor sit amet, qui case probo velit no, an postea scaevola partiendo mei. Id mea fuisset perpetua referrentur. Ut everti ceteros mei, alii discere eum no, duo id malis iuvaret. Ad sint everti accusam vel, ea viderer suscipiantur pri. Brute option minimum in cum, ignota iuvaret an pro.</p>\r\n\r\n<p>Solum atqui intellegebat mea an. Ne ius alterum aliquam. Ea nec populo aliquid mentitum, vis in meliore atomorum, sanctus consequat vituperatoribus duo ea. Ad doctus pertinacia ius, virtute fuisset id has, eum ut modo principes. Qui eu labore adversarium, oporteat delicata qui ut, an qui meliore principes. Id aliquid dolorum nam.</p>\r\n\r\n<p>Reque pericula philosophia ut mei, volumus eligendi mandamus has an. In nobis consulatu pri, has at timeam scaevola, has simul quaeque et. Te nec sale accumsan. Dolorem prodesset efficiendi sea ea.</p>\r\n\r\n<p>Et habeo modus debitis pri, vel quis fierent albucius ne. Ea animal meliore usu, nec etiam dolorum atomorum at, nam in audire mandamus omittantur. Cu ius dicam officiis molestiae, mea volumus officiis cotidieque no. Ut vel possim interpretaris, idque probatus antiopam has ad. Facilisi qualisque te sea, no dolorum mnesarchum usu.</p>\r\n\r\n<p>Eum tota graeci impetus an, eirmod invenire rationibus ne mel. Ignota habemus eum ex, vis omnesque delicata perpetua an. Sit id modo invidunt sapientem, ne eum vocibus dolores phaedrum. Case praesent appellantur eu per.</p>\r\n', '05-09-2017', 'news-6.jpg', 4, 2, 'Omnes ornatus qui et te aeterno', '', ''),
(7, 'Vix tale noluisse voluptua ad ne', 'vix-tale-noluisse-voluptua-ad-ne', '<p>Lorem ipsum dolor sit amet, qui case probo velit no, an postea scaevola partiendo mei. Id mea fuisset perpetua referrentur. Ut everti ceteros mei, alii discere eum no, duo id malis iuvaret. Ad sint everti accusam vel, ea viderer suscipiantur pri. Brute option minimum in cum, ignota iuvaret an pro.</p>\r\n\r\n<p>Solum atqui intellegebat mea an. Ne ius alterum aliquam. Ea nec populo aliquid mentitum, vis in meliore atomorum, sanctus consequat vituperatoribus duo ea. Ad doctus pertinacia ius, virtute fuisset id has, eum ut modo principes. Qui eu labore adversarium, oporteat delicata qui ut, an qui meliore principes. Id aliquid dolorum nam.</p>\r\n\r\n<p>Reque pericula philosophia ut mei, volumus eligendi mandamus has an. In nobis consulatu pri, has at timeam scaevola, has simul quaeque et. Te nec sale accumsan. Dolorem prodesset efficiendi sea ea.</p>\r\n\r\n<p>Et habeo modus debitis pri, vel quis fierent albucius ne. Ea animal meliore usu, nec etiam dolorum atomorum at, nam in audire mandamus omittantur. Cu ius dicam officiis molestiae, mea volumus officiis cotidieque no. Ut vel possim interpretaris, idque probatus antiopam has ad. Facilisi qualisque te sea, no dolorum mnesarchum usu.</p>\r\n\r\n<p>Eum tota graeci impetus an, eirmod invenire rationibus ne mel. Ignota habemus eum ex, vis omnesque delicata perpetua an. Sit id modo invidunt sapientem, ne eum vocibus dolores phaedrum. Case praesent appellantur eu per.</p>\r\n', '05-09-2017', 'news-7.jpg', 2, 0, 'Vix tale noluisse voluptua ad ne', '', ''),
(8, 'Liber utroque vim an ne his brute', 'liber-utroque-vim-an-ne-his-brute', '<p>Lorem ipsum dolor sit amet, qui case probo velit no, an postea scaevola partiendo mei. Id mea fuisset perpetua referrentur. Ut everti ceteros mei, alii discere eum no, duo id malis iuvaret. Ad sint everti accusam vel, ea viderer suscipiantur pri. Brute option minimum in cum, ignota iuvaret an pro.</p>\r\n\r\n<p>Solum atqui intellegebat mea an. Ne ius alterum aliquam. Ea nec populo aliquid mentitum, vis in meliore atomorum, sanctus consequat vituperatoribus duo ea. Ad doctus pertinacia ius, virtute fuisset id has, eum ut modo principes. Qui eu labore adversarium, oporteat delicata qui ut, an qui meliore principes. Id aliquid dolorum nam.</p>\r\n\r\n<p>Reque pericula philosophia ut mei, volumus eligendi mandamus has an. In nobis consulatu pri, has at timeam scaevola, has simul quaeque et. Te nec sale accumsan. Dolorem prodesset efficiendi sea ea.</p>\r\n\r\n<p>Et habeo modus debitis pri, vel quis fierent albucius ne. Ea animal meliore usu, nec etiam dolorum atomorum at, nam in audire mandamus omittantur. Cu ius dicam officiis molestiae, mea volumus officiis cotidieque no. Ut vel possim interpretaris, idque probatus antiopam has ad. Facilisi qualisque te sea, no dolorum mnesarchum usu.</p>\r\n\r\n<p>Eum tota graeci impetus an, eirmod invenire rationibus ne mel. Ignota habemus eum ex, vis omnesque delicata perpetua an. Sit id modo invidunt sapientem, ne eum vocibus dolores phaedrum. Case praesent appellantur eu per.</p>\r\n', '05-09-2017', 'news-8.jpg', 2, 12, 'Liber utroque vim an ne his brute', '', ''),
(9, 'Nostrum copiosae argumentum has', 'nostrum-copiosae-argumentum-has', '<p>Lorem ipsum dolor sit amet, qui case probo velit no, an postea scaevola partiendo mei. Id mea fuisset perpetua referrentur. Ut everti ceteros mei, alii discere eum no, duo id malis iuvaret. Ad sint everti accusam vel, ea viderer suscipiantur pri. Brute option minimum in cum, ignota iuvaret an pro.</p>\r\n\r\n<p>Solum atqui intellegebat mea an. Ne ius alterum aliquam. Ea nec populo aliquid mentitum, vis in meliore atomorum, sanctus consequat vituperatoribus duo ea. Ad doctus pertinacia ius, virtute fuisset id has, eum ut modo principes. Qui eu labore adversarium, oporteat delicata qui ut, an qui meliore principes. Id aliquid dolorum nam.</p>\r\n\r\n<p>Reque pericula philosophia ut mei, volumus eligendi mandamus has an. In nobis consulatu pri, has at timeam scaevola, has simul quaeque et. Te nec sale accumsan. Dolorem prodesset efficiendi sea ea.</p>\r\n\r\n<p>Et habeo modus debitis pri, vel quis fierent albucius ne. Ea animal meliore usu, nec etiam dolorum atomorum at, nam in audire mandamus omittantur. Cu ius dicam officiis molestiae, mea volumus officiis cotidieque no. Ut vel possim interpretaris, idque probatus antiopam has ad. Facilisi qualisque te sea, no dolorum mnesarchum usu.</p>\r\n\r\n<p>Eum tota graeci impetus an, eirmod invenire rationibus ne mel. Ignota habemus eum ex, vis omnesque delicata perpetua an. Sit id modo invidunt sapientem, ne eum vocibus dolores phaedrum. Case praesent appellantur eu per.</p>\r\n', '05-09-2017', 'news-9.jpg', 1, 12, 'Nostrum copiosae argumentum has', '', ''),
(10, 'An labores explicari qui eu', 'an-labores-explicari-qui-eu', '<p>Lorem ipsum dolor sit amet, qui case probo velit no, an postea scaevola partiendo mei. Id mea fuisset perpetua referrentur. Ut everti ceteros mei, alii discere eum no, duo id malis iuvaret. Ad sint everti accusam vel, ea viderer suscipiantur pri. Brute option minimum in cum, ignota iuvaret an pro.</p>\r\n\r\n<p>Solum atqui intellegebat mea an. Ne ius alterum aliquam. Ea nec populo aliquid mentitum, vis in meliore atomorum, sanctus consequat vituperatoribus duo ea. Ad doctus pertinacia ius, virtute fuisset id has, eum ut modo principes. Qui eu labore adversarium, oporteat delicata qui ut, an qui meliore principes. Id aliquid dolorum nam.</p>\r\n\r\n<p>Reque pericula philosophia ut mei, volumus eligendi mandamus has an. In nobis consulatu pri, has at timeam scaevola, has simul quaeque et. Te nec sale accumsan. Dolorem prodesset efficiendi sea ea.</p>\r\n\r\n<p>Et habeo modus debitis pri, vel quis fierent albucius ne. Ea animal meliore usu, nec etiam dolorum atomorum at, nam in audire mandamus omittantur. Cu ius dicam officiis molestiae, mea volumus officiis cotidieque no. Ut vel possim interpretaris, idque probatus antiopam has ad. Facilisi qualisque te sea, no dolorum mnesarchum usu.</p>\r\n\r\n<p>Eum tota graeci impetus an, eirmod invenire rationibus ne mel. Ignota habemus eum ex, vis omnesque delicata perpetua an. Sit id modo invidunt sapientem, ne eum vocibus dolores phaedrum. Case praesent appellantur eu per.</p>\r\n', '05-09-2017', 'news-10.jpg', 1, 4, 'An labores explicari qui eu', '', ''),
(11, 'Lorem ipsum dolor sit amet', 'lorem-ipsum-dolor-sit-amet', '<p>Lorem ipsum dolor sit amet, qui case probo velit no, an postea scaevola partiendo mei. Id mea fuisset perpetua referrentur. Ut everti ceteros mei, alii discere eum no, duo id malis iuvaret. Ad sint everti accusam vel, ea viderer suscipiantur pri. Brute option minimum in cum, ignota iuvaret an pro.</p>\r\n\r\n<p>Solum atqui intellegebat mea an. Ne ius alterum aliquam. Ea nec populo aliquid mentitum, vis in meliore atomorum, sanctus consequat vituperatoribus duo ea. Ad doctus pertinacia ius, virtute fuisset id has, eum ut modo principes. Qui eu labore adversarium, oporteat delicata qui ut, an qui meliore principes. Id aliquid dolorum nam.</p>\r\n\r\n<p>Reque pericula philosophia ut mei, volumus eligendi mandamus has an. In nobis consulatu pri, has at timeam scaevola, has simul quaeque et. Te nec sale accumsan. Dolorem prodesset efficiendi sea ea.</p>\r\n\r\n<p>Et habeo modus debitis pri, vel quis fierent albucius ne. Ea animal meliore usu, nec etiam dolorum atomorum at, nam in audire mandamus omittantur. Cu ius dicam officiis molestiae, mea volumus officiis cotidieque no. Ut vel possim interpretaris, idque probatus antiopam has ad. Facilisi qualisque te sea, no dolorum mnesarchum usu.</p>\r\n\r\n<p>Eum tota graeci impetus an, eirmod invenire rationibus ne mel. Ignota habemus eum ex, vis omnesque delicata perpetua an. Sit id modo invidunt sapientem, ne eum vocibus dolores phaedrum. Case praesent appellantur eu per.</p>\r\n', '05-09-2017', 'news-11.jpg', 1, 18, 'Lorem ipsum dolor sit amet', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

CREATE TABLE `tbl_product` (
  `p_id` int(11) NOT NULL,
  `p_name` varchar(255) NOT NULL,
  `p_old_price` varchar(10) NOT NULL,
  `p_current_price` varchar(10) NOT NULL,
  `p_qty` int(10) NOT NULL,
  `p_featured_photo` varchar(255) NOT NULL,
  `p_description` text NOT NULL,
  `p_short_description` text NOT NULL,
  `p_feature` text NOT NULL,
  `p_condition` text NOT NULL,
  `p_return_policy` text NOT NULL,
  `p_total_view` int(11) NOT NULL,
  `p_is_featured` int(1) NOT NULL,
  `p_is_active` int(1) NOT NULL,
  `ecat_id` int(11) NOT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `p_barcode` varchar(255) DEFAULT NULL,
  `approval_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `approval_reason` text DEFAULT NULL,
  `approved_by` varchar(100) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `p_approval_status` enum('pending','approved','rejected') DEFAULT 'approved',
  `p_rejection_reason` text DEFAULT NULL,
  `p_approved_at` datetime DEFAULT NULL,
  `p_approved_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`p_id`, `p_name`, `p_old_price`, `p_current_price`, `p_qty`, `p_featured_photo`, `p_description`, `p_short_description`, `p_feature`, `p_condition`, `p_return_policy`, `p_total_view`, `p_is_featured`, `p_is_active`, `ecat_id`, `seller_id`, `p_barcode`, `approval_status`, `approval_reason`, `approved_by`, `approved_at`, `p_approval_status`, `p_rejection_reason`, `p_approved_at`, `p_approved_by`) VALUES
(107, 'MOLTEN Basketball FIBA GG7X Size 7 Indoor Outdoor Training Ball', '1899', '199', 544, 'product-featured-107.jpg', '<p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">New store opening promotions:</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">1. Follow the store and like 5 products. Offer 5 PHP off. Pay attention to the store and like 10 products. Offer 10 PHP off ! ! (Please contact us for quotation)</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">2. Invite friends to order and send screenshots to send customer service to get a 10% discount</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">3. Five stars praise and repurchase, get 10PHP off next time shopping!!</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">\r\n</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\"> Follow us to receive additional benefits!!</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">\r\n</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">? Do not accept the change of model / color / address after carefully checking before ordering. If really wrong, press cancels and order again.</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">? Click to follow the store (The button is above this message) to receive promotions.</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">\r\n</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\"> Support wholesale, welcome to consult</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">\r\n</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">[]</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">    Moisture-proof PU leather and microfiber covering provide the best playability, heat resistance, and durability</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">    Nylon reinforcement and high-grade rubber liner</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">    Symmetrical design, perfectly balanced ball</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">    The special cushioning design makes the ball feel softer, bouncing well, and has a longer lifespan</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">\r\n</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">??[ ]</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">    Brand: Molten</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">    Model: GG7X</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">    Size: No. 7 basketball</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">    Weight: 650g  </p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">\r\n</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">[ ]</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">Basketball*1</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">\r\n</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">  </p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">?Standard shipping: 1-7 days (depending on the region)</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">\r\n</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\"> </p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">   Damage during shipping?</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">   Manufacturer defects?</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">   Sent wrong?</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\"> All products will be QC BEFORE SHIPPING. However, if you still have any problem, please LIVE CHAT us immediately!!! We will guide you on the following step.</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">\r\n</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">\r\n</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">?  Follow us to get more discounts and priority shipping.</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">?  To help us to do better, your feedback & rating is very important to us.</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">?  Please do leave us 5 Star rating if you are satisfied with our product(s) or service(s).</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">?  However, if there are any issues, concerns or whatsoever, please   us  before leaving any comment.</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px; white-space-collapse: preserve;\">?  We will try our best to resolve any of your issue(s) that will bring a smile on your face.</p>', '<p class=\"QN2lPu\" style=\"margin-bottom: 0px; white-space-collapse: preserve; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\">[]</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; white-space-collapse: preserve; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\">    Moisture-proof PU leather and microfiber covering provide the best playability, heat resistance, and durability</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; white-space-collapse: preserve; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\">    Nylon reinforcement and high-grade rubber liner</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; white-space-collapse: preserve; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\">    Symmetrical design, perfectly balanced ball</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; white-space-collapse: preserve; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\">    The special cushioning design makes the ball feel softer, bouncing well, and has a longer lifespan</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; white-space-collapse: preserve; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\">\r\n</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; white-space-collapse: preserve; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\">??[ ]</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; white-space-collapse: preserve; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\">    Brand: Molten</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; white-space-collapse: preserve; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\">    Model: GG7X</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; white-space-collapse: preserve; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\">    Size: No. 7 basketball</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; white-space-collapse: preserve; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\">    Weight: 650g  </p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; white-space-collapse: preserve; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\">\r\n</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; white-space-collapse: preserve; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\">[ ]</p><p class=\"QN2lPu\" style=\"margin-bottom: 0px; white-space-collapse: preserve; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\">Basketball*1</p><div><br></div>', '<div class=\"ybxj32\" style=\"display: flex; margin-bottom: 1.125rem; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\"><h3 class=\"VJOnTD\" style=\"color: rgba(0, 0, 0, 0.4); font-size: 0.875rem; font-weight: inherit; margin: inherit; padding-right: 0.75rem; width: 12.5rem; word-break: break-word;\">Ball Diameter</h3><div>7inches</div></div><div class=\"ybxj32\" style=\"display: flex; margin-bottom: 1.125rem; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\"><h3 class=\"VJOnTD\" style=\"color: rgba(0, 0, 0, 0.4); font-size: 0.875rem; font-weight: inherit; margin: inherit; padding-right: 0.75rem; width: 12.5rem; word-break: break-word;\">Quantity per Pack</h3><div>1</div></div><div class=\"ybxj32\" style=\"display: flex; margin-bottom: 1.125rem; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\"><h3 class=\"VJOnTD\" style=\"color: rgba(0, 0, 0, 0.4); font-size: 0.875rem; font-weight: inherit; margin: inherit; padding-right: 0.75rem; width: 12.5rem; word-break: break-word;\">Warranty Duration</h3><div>1 Month</div></div><div class=\"ybxj32\" style=\"display: flex; margin-bottom: 1.25rem; color: rgba(0, 0, 0, 0.8); font-family: Roboto, SHPBurmese, SHPKhmer, \"Helvetica Neue\", Helvetica, Arial, ?????, \"WenQuanYi Zen Hei\", \"Hiragino Sans GB\", \"?? Pro\", \"LiHei Pro\", \"Heiti TC\", ?????, \"Microsoft JhengHei UI\", \"Microsoft JhengHei\", sans-serif; font-size: 14px;\"><h3 class=\"VJOnTD\" style=\"color: rgba(0, 0, 0, 0.4); font-size: 0.875rem; font-weight: inherit; margin: inherit; padding-right: 0.75rem; width: 12.5rem; word-break: break-word;\">Ships From</h3><div>Binondo, Metro Manila</div></div>', '', '', 19, 0, 1, 84, 4, '', 'approved', '', 'Core 3 Admin', '2026-02-02 01:51:42', 'rejected', 'â€¢ Product condition information is not provided\r\nâ€¢ Return policy is not specified', '2026-02-09 17:22:44', 1),
(108, 'Men\'s Long Cuffed Jogger Yoga Sweat Pants', '1050', '950', 345, 'product-featured-108.jpg', '<p amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" small;\"=\"\" style=\"margin-top: 0em; margin-bottom: 1em; margin-left: 1em; padding: 0px; color: rgb(51, 51, 51);\">We warmly welcome you to our \"Long\" Mens Cuffed Perfection Yoga Pant - our most exciting product launch of the year -&nbsp;<span style=\"font-weight: 700;\">and voted \"Favorite Yoga Pant\" by Instructors in YOGA JOURNAL magazine! (Spring/2025)</span></p><p amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" small;\"=\"\" style=\"margin-top: 0em; margin-bottom: 1em; margin-left: 1em; padding: 0px; color: rgb(51, 51, 51);\">It\'s FORM &amp; FASHION -&nbsp;<span style=\"font-weight: 700;\">you\'ll transition to errands in style!</span></p><p amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" small;\"=\"\" style=\"margin-top: 0em; margin-bottom: 1em; margin-left: 1em; padding: 0px; color: rgb(51, 51, 51);\">Please notice in the pictures, the fabric paneling in the upper leg area&nbsp;<span style=\"font-weight: 700;\">that allows for complete expansion of the crotch area in ALL directions.</span>&nbsp;It is simply perfect for Yoga, pilates, lounging, the gym &amp; running errands!</p><p amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" small;\"=\"\" style=\"margin-top: 0em; margin-bottom: 1em; margin-left: 1em; padding: 0px; color: rgb(51, 51, 51);\">Relaxed elastic waist band with 1/4\" drawcord in contrasting White with super light-weight metal tips (they will NOT clang in the dryer).</p><p amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" small;\"=\"\" style=\"margin-top: 0em; margin-bottom: 1em; margin-left: 1em; padding: 0px; color: rgb(51, 51, 51);\">2x1 rib cuffing at the bottom will&nbsp;<span style=\"font-weight: 700;\">keep your pants \"in place\"</span>&nbsp;for those inversions and hand stands!</p><p amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" small;\"=\"\" style=\"margin-top: 0em; margin-bottom: 1em; margin-left: 1em; padding: 0px; color: rgb(51, 51, 51);\"><span style=\"font-weight: 700;\">DEEP pockets</span>&nbsp;that are sewn on top of the garment so they do not \"float.\" The pockets are 6.5\" deep to the side-seam so they can encase your large cell phones!</p><p amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" small;\"=\"\" style=\"margin-top: 0em; margin-bottom: 1em; margin-left: 1em; padding: 0px; color: rgb(51, 51, 51);\">The rib piping extends&nbsp;<span style=\"font-weight: 700;\">uninterrupted</span>&nbsp;from the side of the pant to the back of the rear -&nbsp;<span style=\"font-weight: 700;\">providing amazing flexibility &amp; stability for stretching and rigorous activity.</span></p>', '<p>Long Cuffed Jogger Pants</p>', '<ul class=\"a-unordered-list a-vertical a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Proudly brought to you by 4-rth: over 10 years in business from LA, California. Designed, manufactured &amp; shipped from Los Angeles, CA.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Fabric strips in the upper leg allow for complete expansion of the crotch area in ALL directions.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Made from our Custom MODAL French-Terry fabric from the sustainable Birch Tree wood.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Cuff at the bottom is form-fitting, yet relaxed. IDEAL for all Yoga styles - Ashtanga, Bikram, Hatha, Hot - as well as Pilates, Tennis &amp; Soccer!</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">MODEL: 6\'2, 175lbs. Size: M. (See Product Description for specific SIZE guidelines!) Please IGNORE the \"size chart\" above!!</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 16, 0, 0, 18, 4, NULL, 'rejected', '', 'Core 3 Admin', '2026-02-02 01:51:27', 'approved', NULL, NULL, NULL),
(109, 'Men\'s Loose Fit Heavyweight Long-Sleeve Pocket T-Shirt', '290', '230', 934, 'product-featured-109.jpg', '<p><span style=\"color: rgb(51, 51, 51);\">Since 1889, Carhartt has made durable workwear you can count on as you tackle the toughest jobs. This men\'s long-sleeve t-shirt bears our logo proudly on the chest pocket. It\'s made of heavyweight cotton jersey and cut generously for a roomy fit.</span></p>', '<p>100% cotton</p>', '<ul class=\"a-unordered-list a-vertical a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">100% cotton (fiber content varies by color)</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Rib-knit crewneck and cuffs</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Left-chest pocket with sewn on Carhartt label</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Loose Fit t-shirts are cut larger with a roomier fit in the chest and shoulders</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Loose Fit, previously known as Original Fit, is a label update in name only.&nbsp; Loose and Original size and fit remains the same. Stock may vary in labeling</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Previous Product Name: K126 Workwear Pocket Long-Sleeve T-shirt</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 47, 1, 1, 20, 4, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(110, 'Under Armour Men\'s Sportstyle Left Chest Short Sleeve T-shirt', '1080', '830', 34, 'product-featured-110.jpg', '<p><span style=\"color: rgb(51, 51, 51);\">Super-soft, cotton-blend fabric provides all-day comfort.</span></p>', '<p>Loose\'s Fuller cut for complete comfort.</p>', '<ul class=\"a-unordered-list a-vertical a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Super-soft, cotton-blend fabric provides all-day comfort</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Loose\'s Fuller cut for complete comfort.</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 111, 1, 1, 21, 4, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(111, 'Men\'s Fleece Jogger Pant', '580', '370', 422, 'product-featured-111.jpg', '<p><span style=\"color: rgb(51, 51, 51);\">A relaxed leg and elastic waistband bring lounge-ready style to this classic casual pants</span></p>', '<p>A relaxed leg and elastic, drawstring waistband bring lounge-ready style to this classic casual pant</p>', '<ul class=\"a-unordered-list a-vertical a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Elastic cuffs at ankle and on-seam side pockets</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Everyday made better: we listen to customer feedback and fine-tune every detail to ensure quality, fit, and comfort</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 12, 0, 1, 18, 4, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(112, 'Men\'s Soft Classic Sneaker', '1100', '910', 30, 'product-featured-112.jpg', '<p>Introducing the definitive <strong>Men\'s Soft Classic Sneaker</strong>, engineered for the modern lifestyle. This isn\'t just a shoe; it\'s your new essential casual footwear, seamlessly blending timeless aesthetics with unparalleled walking comfort. Designed for maximum versatility, these everyday sneakers elevate any casual ensembleâ€”from weekend denim to smart chinosâ€”making them the perfect choice for any occasion.</p>\r\n\r\n<p>We prioritize all-day wearability without compromising on durability or style. The refined, low-profile silhouette and premium construction ensure these classic sneakers remain a staple in your rotation for seasons to come. Say goodbye to lengthy break-in periods; the moment you lace up, you\'ll experience superior cushioning designed for extended use, travel, and reliable daily performance.</p>\r\n\r\n<p><strong>Key Features &amp; Benefits:</strong></p>\r\n<ul>\r\n    <li><strong>Supreme Comfort Insole:</strong> Features high-density foam cushioning that molds to your foot for exceptional arch support and shock absorption.</li>\r\n    <li><strong>Durable, Breathable Upper:</strong> Constructed from lightweight, quality materials, ensuring optimal airflow and long-term resilience, keeping feet cool and dry.</li>\r\n    <li><strong>Non-Slip Rubber Outsole:</strong> Provides reliable traction and stability on varied surfaces, ideal for city streets and quick errands.</li>\r\n    <li><strong>Versatile Design:</strong> The clean, classic style makes it the ultimate wardrobe staple, transitioning effortlessly from a casual office environment to weekend adventures.</li>\r\n</ul>\r\n\r\n<p>Upgrade your footwear collection with this essential piece of casual footwear. Experience the perfect synergy of classic style and enduring comfort with the Soft Classic Sneakerâ€”the smart choice for men seeking quality, durability, and unmatched everyday versatility.</p>', 'Effortlessly stylish and supremely comfortable, these soft classic sneakers offer timeless appeal for everyday wear. Featuring a minimalist design and cushioned support, they are the essential casual footwear for the modern man seeking versatile, easygoing style.', '<ul>\r\n    <li><strong>Responsive Comfort Midsole:</strong> Features a high-density, proprietary EVA foam compound engineered for superior energy return and lightweight, all-day shock absorption.</li>\r\n    <li><strong>Premium Soft-Touch Upper:</strong> Constructed with supple full-grain leather or high-grade suede that conforms to the foot over time, offering a refined aesthetic and enhanced long-term durability.</li>\r\n    <li><strong>Timeless Low-Profile Silhouette:</strong> A minimalist, classic court sneaker design characterized by clean lines, ensuring exceptional versatility for seamless pairing with both casual and smart-casual attire.</li>\r\n    <li><strong>Featherlight Construction:</strong> Optimized engineering reduces overall weight (average weight under 10 oz per shoe) to significantly minimize foot fatigue during extended periods of walking or standing.</li>\r\n    <li><strong>Optimized Traction Outsole:</strong> Utilizes a non-marking, vulcanized rubber outsole with a subtle micro-tread pattern, providing reliable multi-directional grip and stability on various urban surfaces.</li>\r\n    <li><strong>Padded Collar and Breathable Lining:</strong> Includes a generously padded ankle collar and tongue to prevent chafing, complemented by a moisture-wicking textile lining for optimal internal climate control.</li>\r\n</ul>', '<p><strong>Recommended Usage Conditions</strong></p>\r\n<ul>\r\n    <li>Designed for casual, everyday wear and light walking activities.</li>\r\n    <li>Suitable for dry, urban environments and indoor use.</li>\r\n    <li>Optimal performance on paved, even, and non-slip surfaces.</li>\r\n    <li>Not intended for rigorous athletic activities (running, cross-training), heavy labor, or prolonged exposure to extreme weather.</li>\r\n</ul>\r\n<p><strong>Storage Requirements</strong></p>\r\n<ul>\r\n    <li>Store in a cool, dry, and well-ventilated area away from direct sunlight and extreme temperatures.</li>\r\n    <li>If wet, allow the sneakers to air dry naturally at room temperature before storage.</li>\r\n    <li>Use shoe trees or stuff with paper to help maintain shape during long-term storage.</li>\r\n</ul>\r\n<p><strong>Usage Restrictions and Limitations</strong></p>\r\n<ul>\r\n    <li>Do not machine wash or tumble dry.</li>\r\n    <li>Avoid prolonged submersion in water or exposure to harsh chemicals (acids, solvents).</li>\r\n    <li>The sneaker\'s outsole material may lose traction on slick, icy, or heavily wet surfaces.</li>\r\n    <li>Not rated as protective footwear (e.g., steel-toe safety standards).</li>\r\n</ul>\r\n<p><strong>Care Instructions</strong></p>\r\n<ul>\r\n    <li><strong>Cleaning:</strong> Wipe the exterior surface gently with a damp cloth and mild soap solution.</li>\r\n    <li>For leather or suede accents (if applicable), use specialized leather/suede cleaners and brushes.</li>\r\n    <li>Remove insoles and wash separately by hand if needed.</li>\r\n    <li>Use a soft brush to remove dirt and debris from the outsole.</li>\r\n    <li>Do not apply direct heat (e.g., hair dryer, radiator) to dry the sneakers, as this can damage materials or adhesives.</li>\r\n    <li>Treat periodically with a protective spray suitable for the material type to enhance water and stain resistance.</li>\r\n</ul>\r\n<p><strong>Safety Considerations</strong></p>\r\n<ul>\r\n    <li>Ensure laces are securely tied before wearing to prevent tripping hazards.</li>\r\n    <li>Inspect the outsole regularly for excessive wear; severely worn treads reduce traction and increase the risk of slips and falls.</li>\r\n    <li>Discontinue use if the shoe structure is severely compromised (e.g., torn upper, separated sole) as this affects support and stability.</li>\r\n</ul>', '```html\r\n<section style=\"font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;\">\r\n\r\n    <h2 style=\"border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px;\">Return Policy: Men\'s Soft Classic Sneaker</h2>\r\n\r\n    <p>We want you to be completely satisfied with your Men\'s Soft Classic Sneaker purchase. If you need to make a return, please review the following policy details.</p>\r\n\r\n    <h3 style=\"color: #0056b3;\">1. Return Window</h3>\r\n    <p>\r\n        You have <strong>30 calendar days</strong> from the date of delivery to initiate a return or exchange for your Men\'s Soft Classic Sneakers.\r\n    </p>\r\n\r\n    <h3 style=\"color: #0056b3;\">2. Condition Requirements for Returns</h3>\r\n    <p>To be eligible for a return, the sneakers must meet the following criteria:</p>\r\n    <ul>\r\n        <li><strong>New and Unworn Condition:</strong> The shoes must show absolutely no signs of wear, including scuffs, dirt, creases, or damage to the soles or uppers. We highly recommend trying the shoes on carpeted surfaces only.</li>\r\n        <li><strong>Original Packaging:</strong> The sneakers must be returned in their original, undamaged shoe box. The shoe box must not be used as the shipping container; it must be protected inside an outer shipping box or polybag.</li>\r\n        <li><strong>Tags and Inserts:</strong> All original tags, labels, protective wrappings, and inserts (such as tissue paper and shoe shapers) must be included.</li>\r\n        <li><strong>Proof of Purchase:</strong> A valid order number or receipt is required for all returns.</li>\r\n    </ul>\r\n\r\n    <h3 style=\"color: #0056b3;\">3. Refund Process</h3>\r\n    <p>Once your return is received and inspected, we will send you an email notification regarding the approval or rejection of your refund. If approved:</p>\r\n    <ul>\r\n        <li>The refund will be processed to the original method of payment (e.g., credit card, PayPal).</li>\r\n        <li>Refunds typically take 5â€“10 business days to appear in your account after processing, depending on your bank.</li>\r\n        <li><strong>Shipping Costs:</strong> Original shipping charges are non-refundable. If the return is due to our error (e.g., received wrong size or damaged item), we will cover the return shipping costs and refund the original shipping fee.</li>\r\n    </ul>\r\n\r\n    <h3 style=\"color: #0056b3;\">4. Exchange Options (Size/Color)</h3>\r\n    <p>We offer exchanges for the Men\'s Soft Classic Sneaker, subject to inventory availability, within the 30-day return window.</p>\r\n    <ul>\r\n        <li>If you require a different size or color, please indicate this clearly on the return form.</li>\r\n        <li>The exchanged item must meet the same condition requirements as a standard return (new and unworn).</li>\r\n        <li>If the requested item is out of stock, a full refund will be issued instead.</li>\r\n        <li>We will ship the replacement item free of charge once the original item has been received and inspected.</li>\r\n    </ul>\r\n\r\n    <h3 style=\"color: #0056b3;\">5. Non-Returnable Conditions</h3>\r\n    <p>Returns will be rejected, and the item may be sent back to the customer at their expense, if the Men\'s Soft Classic Sneakers:</p>\r\n    <ul>\r\n        <li>Show visible signs of wear, including dirt, scuffs, or sole damage.</li>\r\n        <li>Are returned without the original shoe box or if the shoe box is damaged, taped, or marked directly.</li>\r\n        <li>Are returned after the 30-day return window has expired.</li>\r\n        <li>Were marked as \"Final Sale\" or \"Non-Refundable\" at the time of purchase (this will be clearly noted on the product page and receipt).</li>\r\n    </ul>\r\n\r\n    <p style=\"margin-top: 20px; padding-top: 10px; border-top: 1px dashed #ccc; font-size: 0.9em;\">\r\n        To initiate a return, please visit our online Return Center or contact Customer Support with your order number.\r\n    </p>\r\n\r\n</section>\r\n```', 18, 0, 1, 25, 4, 'classicsneaker', 'pending', NULL, NULL, NULL, 'approved', NULL, '2026-02-04 14:28:18', 1);
INSERT INTO `tbl_product` (`p_id`, `p_name`, `p_old_price`, `p_current_price`, `p_qty`, `p_featured_photo`, `p_description`, `p_short_description`, `p_feature`, `p_condition`, `p_return_policy`, `p_total_view`, `p_is_featured`, `p_is_active`, `ecat_id`, `seller_id`, `p_barcode`, `approval_status`, `approval_reason`, `approved_by`, `approved_at`, `p_approval_status`, `p_rejection_reason`, `p_approved_at`, `p_approved_by`) VALUES
(113, 'Men\'s Ultra Cotton T-Shirt, Multipack', '260', '190', 90, 'product-featured-113.jpg', '<p style=\"margin-bottom: 0px; list-style: disc; overflow-wrap: break-word;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Solids: 100% Cotton; Sport Grey And Antique Heather: 90% Cotton, 10% Polyester; Safety Colors And Heather: 50% Cotton, 50% Polyester.</span></p><p style=\"margin-bottom: 0px; list-style: disc; overflow-wrap: break-word;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Available in 2 packs and a wide array of colors so you can stock up on your favorite.</span></p>', '<ul><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block; font-family: Arial;\">Pull On closure</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block; font-family: Arial;\">Machine Wash</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block; font-family: Arial;\">Longer dropped shoulder, straighter armhole, and wider, shorter sleeves</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block; font-family: Arial;\">Double-stitching at the hems to make it built to last</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block; font-family: Arial;\">Thick and hefty fabric</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block; font-family: Arial;\">Tear away tag</span></li></ul>', '<ul><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block; font-family: Arial;\">Pull On closure</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block; font-family: Arial;\">Machine Wash</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block; font-family: Arial;\">Longer dropped shoulder, straighter armhole, and wider, shorter sleeves</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block; font-family: Arial;\">Double-stitching at the hems to make it built to last</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block; font-family: Arial;\">Thick and hefty fabric</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block; font-family: Arial;\">Tear away tag</span></li></ul>', '', '<p><span style=\"color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 108, 1, 1, 21, 4, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(114, 'Women\'s Plus-Size Shirt Dress with Gold Hardware', '1900', '1690', 124, 'product-featured-114.jpg', '<p><span style=\"color: rgb(15, 17, 17);\">This dress has everything! Enough stretch to be forgiving. Works for my hourglass/pear shape just fine. The cap sleeves satisfy conservative dressing requirements (no sleeveless) but still works for spring/summer.</span></p>', '<p>From Calvin Klein</p>', '<ul class=\"a-unordered-list a-vertical a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Cap-sleeve shirt dress featuring belted waist with gold-tone hardware accents</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Split v-neckline</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Exposed center back zipper</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 45, 1, 1, 32, 3, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(115, 'Women\'s Fuzzy Fleece Lapel Open Front Long Cardigan Coat', '5200', '4300', 23, 'product-featured-115.jpg', '<h3 class=\"a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" color:=\"\" rgb(15,=\"\" 17,=\"\" 17);=\"\" margin-bottom:=\"\" 6px=\"\" !important;\"=\"\" style=\"font-weight: bold; line-height: 1.255; color: rgb(0, 0, 0); margin-top: 0px; margin-right: 0px; margin-left: 0px; font-size: 17px; padding: 0px; text-rendering: optimizelegibility;\">Design Details - Women Fuzzy Winter Teddy Coat</h3><p class=\"a-spacing-base\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;=\"\" margin-bottom:=\"\" 14px=\"\" !important;\"=\"\" style=\"padding: 0px; color: rgb(15, 17, 17);\"></p><ul class=\"a-unordered-list a-vertical\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 18px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\"><span class=\"a-text-bold\" style=\"font-weight: 700 !important;\">Material:</span>&nbsp;85% Cotton + 15% Spandex. This women\'s teddy coat is 100% brand new and high quality!</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\"><span class=\"a-text-bold\" style=\"font-weight: 700 !important;\">Style:&nbsp;</span>Causal, Long Sleeves, Knee Length, Fuzzy, Faux Fur, Lapel, Open Front, this women\'s teddy coat can be both chic and warm.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\"><b>Occasion: Spring</b>, Fall, Winter, Work, Date, Vacation, Daily Casual, At Home. This women\'s faux fur coat is suitable for both formal and casual occasions.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\"><span class=\"a-text-bold\" style=\"font-weight: 700 !important;\">Packages include:</span>&nbsp;1 Women\'s Fuzzy Coat</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\"><span class=\"a-text-bold\" style=\"font-weight: 700 !important;\">KINDLY NOTE: Different body types may have different fit from the model pictures, please refer to customer review images for more fitting information.</span></span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\"><span class=\"a-text-bold\" style=\"font-weight: 700 !important;\">KINDLY NOTE: this item is designed to be open front and has no button or zipper closure. Please take it into consideration before purchase.</span></span></li></ul>', '<p>Material:85% Polyester; 15% Spandex. 100% brand new and high quality!</p>', '<ul class=\"a-unordered-list a-vertical a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">No closure</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Material:85% Polyester; 15% Spandex. 100% brand new and high quality!</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Style: Causal, Long Sleeves, Knee Length, Fuzzy, Faux Fur, Lapel, Open Front</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Occasion: Spring, Fall, Winter, Work, Date, Vacation, Daily Casual, At Home</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Pair with: This women\'s coat goes perfect with a shirt/sweater &amp; jeans/leggings/palazzo pants underneath and with short boots.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">KINDLY NOTE: Different body types may have different fit from the model pictures, please refer to customer review images for more fitting information.</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 3, 1, 0, 15, 3, NULL, 'pending', '', 'Core 3 Admin', '2026-02-02 02:17:07', 'approved', NULL, NULL, NULL),
(116, 'Women\'s Tea Length Dress with Rosette Detail (Petite & Regular)', '870', '670', 48, 'product-featured-116.jpg', '<p><span style=\"color: rgb(51, 51, 51);\">Our t-length party dress has a solid stretch top, full soutache sequin skirt and tie belt that is perfect for any evening event.</span></p>', '<p>Short-sleeve v-neck midi blue dress</p>', '<ul class=\"a-unordered-list a-vertical a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Sequin detail</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">This style is available in Regular and Plus Size on Amazon.com</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Center back zip</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Joanna Chen design</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Short-sleeve V-neck midi blue dress</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 10, 1, 0, 32, 3, NULL, 'rejected', 'Product violates platform policies', 'Core 3 Admin', '2026-02-02 02:17:25', 'approved', NULL, NULL, NULL),
(117, 'Gold Plated Leopard Print Crystal Big Round Hoop Earrings', '320', '250', 153, 'product-featured-117.jpg', '<p><span style=\"color: rgb(51, 51, 51);\">These beautiful 18k gold filled dangle earrings sparkle with stunning created ruby center stones surrounded by a shining Cubic Zirconia halo. These extravagant earrings are the perfect anniversary or birthday gift for your special!</span></p>', '<p>Gm148 2\" inches</p>', '<ul class=\"a-unordered-list a-vertical a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Width: 6mm</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Diameter: 2 inches</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 2, 0, 1, 42, 3, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(118, 'Travelpro Laptop Carry-on Travel Tote Bag', '1100', '910', 32, 'product-featured-118.jpg', '<p><span style=\"color: rgb(51, 51, 51);\">Everything she needs in one perfect bag! It delivers big on performance in a compact, lightweight carry-on. Organization is effortless with interior pockets for everything from power cords and back-up batteries to cosmetics and accessories. Padded laptop and tablet sleeves keep your electronics protected, while a quick-access front pocket with magnetic closure is ideal for storing a cell phone, keys or other necessities. There is even a side pocket perfect for a water bottle, compact umbrella, gloves or other convenience. A rear strap lets you Stack this bag on a spinner or Rollaboard for hands-free mobility.</span></p>', '<p>Padded laptop (up to 14) and tablet sleeves offer protection for electronics.</p>', '<ul class=\"a-unordered-list a-vertical a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Polyester</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Imported</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Padded laptop (up to 14) and tablet sleeves offer protection for electronics. Organizational pockets store power cords, power banks and other essentials</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Quick access, magnetic front pocket is ideal for storing a cell phone or other essentials. Exterior side pocket holds a water bottle, compact umbrella or other accessories</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Polyester fabric with DuraGuard coating resists water and stains to keep luggage looking great. Unobtrusive rear strap fits around the extension handle of a Rollaboard or spinner suitcase for secure stacking and hands-free mobility</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Ergonomic, high-tensile-strength zipper pulls are tough yet easy on the hands</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Backed by Travelpro Built for a Lifetime Limited Warranty. Dimensions: 11 x 21x 5 inches weight: 1.4 lbs.</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 7, 0, 1, 60, 3, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(119, 'Women\'s Oversized Fleece Hoodie', '680', '560', 67, 'product-featured-119.jpg', '<p>Oversized silhouette for maximum comfort and quality layering</p>', '<p>\"Amazon Ember\", Built for her lifestyle.</p>', '<ul class=\"a-unordered-list a-vertical a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Oversized silhouette for maximum comfort and quality layering</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Soft and warm fleece for ultimate comfort and wearability</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 6, 0, 1, 14, 3, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(120, 'Women\'s Thin Cotton Zip Up Hoodie Jacket', '430', '320', 67, 'product-featured-120.jpg', '<p><span style=\"color: rgb(15, 17, 17);\">Made with quality thin cotton material, this casual style zip-up hoodie is perfect for when you want extra protection without having a bulky jacket on or to keep up with your active lifestyle. Comfortable, flattering, and functional. ItÃ¢â‚¬â„¢s perfect for when you need to get things done.</span></p>', '<p>CASUAL &amp; COMFY</p>', '<p><br></p><ul class=\"a-unordered-list a-vertical a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Full zip up closure with pockets</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">The perfect year-long hoodie</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Uniquely thin design</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Pullover Series also available</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Model is 5\' 7\" with 34-25-36 measurement.</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 19, 0, 1, 14, 3, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(121, 'Loose-fit One-Shoulder Cutout Rib Knit Maxi Dress', '510', '390', 54, 'product-featured-121.jpg', '<p>AÂ <span amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" small;\"=\"\" style=\"color: rgb(51, 51, 51);\">source for must-have style inspiration from global influencers. Shop limited-edition collections and discover chic wardrobe essentials. Look out for trend inspiration, exclusive brand collaborations, and expert styling tips from those in the know.</span></p>', '<p>86% Tencel, 14% Elastane</p>', '<ul><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Machine Wash</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Staples by The Drop</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">This maxi dress measures 48\"/122 cm long</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">Loose-Fit: designed for comfort</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">A subtle twist cutout adds a touch of romance to this minimal one-shoulder flowy maxi dress silhouette, cut from a lightweight Tencel blend ribbed knit. Belt the waist for added shape and a pop of color</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers aÂ </span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Â in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 19, 1, 1, 32, 3, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(122, 'Truck Boys Pajamas Toddler Sleepwear Clothes', '590', '370', 68, 'product-featured-122.jpg', '<p amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-bottom: 14px; padding: 0px; color: rgb(15, 17, 17);\"><span class=\"a-text-bold\">Airplane Pajamas:</span></p><p amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-bottom: 14px; padding: 0px; color: rgb(15, 17, 17);\">Wide crew neckline, elastic waistband and stretchable material make them easily skip on/off. Breathable, moisture absorbent material and pants set design help kids to lose heat faster and keep warm in cool day</p><p amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-bottom: 14px; padding: 0px; color: rgb(15, 17, 17);\">Great set with colorful cartoon pattern, sporty and stylish, suitable for both sleepwear and daily wear, especially for school pajamas day</p>', '<p>T shirt Pants set for Kids Size 1Y - 14Y</p>', '<ul><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">SUPER COZY PAJAMAS SET - Both the top and bottoms are made of 100% natural cotton, extremely soft, comfortable and keep cool in summer</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">ADORABLE PATTERN - Super cool airplane and space cartoon pattern on the top, a lot of little airplane prints on the bottom, boys favorite</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">CONSIDERATE DESIGN - Casual wide neckline, heat-sale label at the collar, relaxed straight legs, allow for unrestricted movement and a better sleep</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">EASY CARE - As the durable and high quality material, simply machine wash or hand wash in mild water</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\" style=\"overflow-wrap: break-word; display: block;\">SNUGLY FITTED - As the snugly fitted design and shrinkable cotton material, youÃ‚Â¡Ã‚Â¯d better consider one or two bigger size</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 17, 0, 1, 26, 2, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(123, 'Oculus Quest 2 - Advanced All-In-One Virtual Reality Headset', '5120', '4950', 65, 'product-featured-123.jpg', '<p><span style=\"color: rgb(51, 51, 51);\">Oculus quest 2 is our most advanced all-in-one VR system yet. Every detail has been engineered to make virtual worlds adapt to your movements, letting you explore awe-inspiring games and experiences with unparalleled freedom. No PC or Console required. Get the most out of each moment with blazing-fast performance and next-generation graphics. Stay focused with a stunning display that features 50% more pixels than the original quest. Or take a break from the action and grab front-row seats to live concerts, exclusive events and more. The redesigned touch controllers feature improved ergonomics and intuitive controls that transport your gestures, motions and actions directly into VR. You can even connect your VR headset to a gaming-compatible computer with an Oculus Link cable to access hundreds of PC VR games and experiences. Quest 2 also lets you bring your friends into the action. With live casting, you can share your VR experience with people around you. Or meet up with friends in virtual worlds to battle in multiplayer competitions or just spend some time together. With Oculus quest 2, there\'s no end in sight to what you can play, create and discover in virtual reality.</span></p>', '<p>Advanced All-In-One Virtual Reality Headset</p>', '<ul class=\"a-unordered-list a-vertical a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Next-level Hardware - Make every move count with a blazing-fast processor and our highest-resolution display</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">All-In-One Gaming - With backward compatibility, you can explore new titles and old favorites in the expansive Quest content library</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Immersive Entertainment - Get the best seat in the house to live concerts, groundbreaking films, exclusive events and more</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Easy Setup - Just open the box, set up with the smartphone app and jump into VR. No PC or console needed. Requires wireless internet access and the Oculus app (free download) to set up device</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Premium Display - Catch every detail with a stunning display that features 50% more pixels than the original Quest</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Ultimate Control - Redesigned Oculus Touch controllers transport your movements directly into VR with intuitive controls</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">PC VR Compatible - Step into incredible Oculus Rift titles by connecting an Oculus Link cable to a compatible gaming PC. Oculus Link Cable sold separately</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">3D Cinematic Sound - Hear in all directions with built-in speakers that deliver cinematic 3D positional audio</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 11, 1, 1, 61, 1, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(124, 'Bose QuietComfort 45 Bluetooth Wireless Headphones', '3290', '2790', 56, 'product-featured-124.jpg', '<p><span style=\"color: rgb(51, 51, 51);\">The first noise cancelling headphones are back, with world-class quiet, lightweight materials, and proprietary technology for deep, clear sound. Bose QuietComfort 45 headphones aren\'t just an icon reborn they\'re the perfect balance of quiet, comfort, and sound. Plus, everything that made the first around ear headphones an icon is still here. Just refined. Like an updated design with smooth cushions and a clean look. Plush synthetic leather, impact-resistant glass-filled nylon, and cast-metal hinges were all selected for their comfort as well as their durability. Add in minimal clamping force, and you\'ll almost forget you\'re wearing Bluetooth wireless noise cancelling headphones.</span></p>', '<p>Iconic, Quiet, Comfort and Sound.</p>', '<ul class=\"a-unordered-list a-vertical a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Noise cancelling wireless headphones. The perfect balance of quiet, comfort, and sound. Bose uses tiny mics to measure, compare, and react to outside noise, cancelling it with opposite signals.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">High-fidelity audio. The TriPort acoustic architecture offers depth and fullness. Volume-optimized Active EQ maintains balanced performance at any volume, so bass stays consistent when turned down and the music remains clear when turned up.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Quiet and Aware Modes. Quiet Mode for full noise cancelling, or Aware Mode to bring the outside into the around ear headphones and hear your environment and your music at the same time.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Over ear headphones. These comfortable wireless headphones are suitable for all-day wear. Crafted with plush synthetic leather and impact-resistant nylon, and designed with minimal clamping force, they\'re as luxurious as they are durable.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Up to 24 hours battery life. Enjoy 24 hours of battery life from a single charge. A quick 15-minute charge offers 3 hours when you\'re on the go or plug in the included audio cable to listen for even longer in wired mode.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Around ear headphones charge via USB-C. Headphones charge via the included USB-C cable.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Bluetooth wireless noise cancelling headphones. These headphones are optimized for a strong, reliable Bluetooth connection within 30 feet of the paired device.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Bose Music app. The app walks you through guided setup of your over ear headphones, making it easy to get started. Plus, access adjustable noise cancellation settings, manage your Bluetooth connections, enable shortcuts, and more.</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 9, 1, 1, 62, 1, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(125, 'WD 5TB Elements Portable External Hard Drive HDD', '1600', '1490', 45, 'product-featured-125.jpg', '<p><span style=\"color: rgb(51, 51, 51);\">Western Digital elements portable hard drives offer reliable, high-capacity storage, fast data transfer rates and universal connectivity with USB 3.0 and USB 2.0 devices to back up your photos, videos and files on the go. The small, lightweight design offers up to 5TB capacity.</span></p>', '<p>USB 3.0, Compatible with PC, Mac, PS4 &amp; Xbox - WDBU6Y0050BBK-WESN</p>', '<ul class=\"a-unordered-list a-vertical a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">USB 3.0 and USB 2.0 Compatibility</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Compatible with PC, Mac, PS4 &amp; Xbox</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Fast Data Transfers, Improve PC Performance</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">High Capacity</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Memory Storage Capacity: 5TB</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 11, 0, 1, 71, 1, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(126, 'Amazfit GTS 3 Smart Watch for Android iPhone', '1990', '1790', 63, 'product-featured-126.jpg', '<p>Amazfit GTS 3 is the most powerful, easy-to-use smartwatch that combining cutting-edge health &amp; fitness features and a fashionable slim &amp; light design. The smartwatch adopts a 1.75-inch ultra-HD AMOLED display which has increased by 14% compared with the previous generation and boasts a 72.4% screen-to-body ratio that\'s among the highest in the smartwatch industry. Match your mood, an outfit or the occasion with a wide selection of more than 100 stylish watch faces - or even upload your own photo as the background image for true personalization. Thanks to the advanced 6PD (six photodiodes) BioTracker PPG 3.0 biometric sensor, GTS 3 can track your heart rate, blood-oxygen saturation, stress level and breathing rate in one single tap of the watch, for a result in as little as 45 seconds. And Its health management features also include in-depth monitoring of sleep &amp; sleep breathing quality and female cycle tracking. This sports watch is your next-level fitness partner with 150+ sports modes, smart recognition of 8 sports, and a water-resistance grade of 5 ATM. Comes with Alexa built-in and an offline voice assistant to liberate your hands, and supports GPS, GLONASS, Galileo, BDS and QZSS satellite navigation systems to accurately track your route. Super endurance that won\'t let you down, it can last for up to 12 days with typical usage and 20 days with battery saver mode. Compatible with Android 7.0 and above, iOS 12.0 and above device.</p>', '<p>Alexa Built-in, GPS Fitness Sports Watch with 150 Sports Modes, 1.75 AMOLED Display, 12-Day Battery Life, Blood Oxygen Heart Rate Tracking</p>', '<ul><li>Smart 24H Monitoring of Blood-oxygen Levels</li><li>Monitor Heart Rate All Day &amp; While Swimming</li><li>A Simple Health Overview with PAI Health Assessment</li><li>In-depth Monitoring of Sleep &amp; Sleep Breathing Quality</li><li>Stress Level Monitoring &amp; Measurement</li><li>Female Cycle Tracking</li><li><span amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"color: rgb(15, 17, 17);\">Alexa Built in</span></li><li><span amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"color: rgb(15, 17, 17);\">12-Day battery life<br></span><span amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;=\"\" font-weight:=\"\" 700;\"=\"\" style=\"color: rgb(15, 17, 17);\"><br></span><span amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;=\"\" font-weight:=\"\" 700;\"=\"\" style=\"color: rgb(15, 17, 17);\"><br></span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 41, 1, 1, 3, 4, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(127, 'Digital Infrared Thermometer for Adults and Kids', '790', '700', 34, 'product-featured-127.jpg', '<h5 class=\"a-spacing-mini a-color-secondary\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" margin-bottom:=\"\" 6px=\"\" !important;=\"\" color:=\"\" rgb(86,=\"\" 89,=\"\" 89)=\"\" !important;\"=\"\" style=\"font-weight: bold; line-height: 19px; color: rgb(0, 0, 0); margin-top: 0px; margin-right: 0px; margin-left: 0px; font-size: 13px; padding: 0px;\">Safe and Hygienic</h5><p class=\"a-spacing-base\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;=\"\" margin-bottom:=\"\" 14px=\"\" !important;\"=\"\" style=\"padding: 0px; color: rgb(15, 17, 17);\">No-Touch measuring reads body temperature within 1.18 inches of the center of the forehead without physical contact.</p><h5 class=\"a-spacing-mini a-color-secondary\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" margin-bottom:=\"\" 6px=\"\" !important;=\"\" color:=\"\" rgb(86,=\"\" 89,=\"\" 89)=\"\" !important;\"=\"\" style=\"font-weight: bold; line-height: 19px; color: rgb(0, 0, 0); margin-top: 0px; margin-right: 0px; margin-left: 0px; font-size: 13px; padding: 0px;\">Tri-Point Sensors Accuracy</h5><p class=\"a-spacing-base\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;=\"\" margin-bottom:=\"\" 14px=\"\" !important;\"=\"\" style=\"padding: 0px; color: rgb(15, 17, 17);\">An ultra-sensitive infrared sensor collects more than 100 data points per second while distance and environmental sensors combine to account for other variables; ensuring maximum accuracy every time a temperature is taken.</p><h5 class=\"a-spacing-mini a-color-secondary\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" margin-bottom:=\"\" 6px=\"\" !important;=\"\" color:=\"\" rgb(86,=\"\" 89,=\"\" 89)=\"\" !important;\"=\"\" style=\"font-weight: bold; line-height: 19px; color: rgb(0, 0, 0); margin-top: 0px; margin-right: 0px; margin-left: 0px; font-size: 13px; padding: 0px;\">Fast, Simple, Clear and Quiet</h5><p class=\"a-spacing-base\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;=\"\" margin-bottom:=\"\" 14px=\"\" !important;\"=\"\" style=\"padding: 0px; color: rgb(15, 17, 17);\">The intuitive single-button control design thermometer reads the temperature in just 1 second from a clear bright large LED screen, even in total darkness. The quiet vibrating alert eliminates buzzing noise or disturbance.</p>', '<p>No-Touch Forehead Thermometer</p>', '<ul class=\"a-unordered-list a-vertical a-spacing-mini\" amazon=\"\" ember\",=\"\" arial,=\"\" sans-serif;=\"\" font-size:=\"\" 14px;\"=\"\" style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 18px; color: rgb(15, 17, 17); padding: 0px;\"><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">No Touch Measuring, Just Safe and Hygienic: PT3 Built-in infrared temperature sensor, reads body temperature within 1.18 inches of the center of the forehead without physical contact.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Tri-Point Sensors Accuracy: An ultra-sensitive infrared sensor collects more than 100 data points per second while distance and environmental sensors combine to account for other variables; ensuring maximum accuracy every time temperature is taken.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Fast, Simple, Clear and Quiet: The intuitive single-button control design thermometer reads the temperature in just 1 second from a clear bright extra-large LED screen, even in total darkness. The quiet vibration alerting ensures there is no buzzing noise and no disturbance.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">Suitable for Multi-Scenario and All Ages: iHealth PT3 is designed for all ages: ranging from babies and toddlers to the elderly. An ideal choice for hospitals, hotels, school settings, and public establishments.</span></li><li style=\"list-style: disc; overflow-wrap: break-word; margin: 0px;\"><span class=\"a-list-item\">What You Get: 1x PT3 thermometer, 2x AAA batteries, 1x Instruction manual, 1x Quick User Guide, our worry-free 12-month warranty, and friendly California-based customer service.</span></li></ul>', '', '<p><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">Offers a&nbsp;</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">15 to 30-day window</span><span style=\"margin: 0px; padding: 0px; color: rgb(32, 33, 36); font-family: arial, sans-serif; font-size: 16px;\">&nbsp;in which customers can return a product and ask for a refund. Some businesses extend that period up to 90 days. Regardless of the time frame you choose, ensuring that you actually have a time frame is essential.</span></p>', 11, 1, 1, 73, 5, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL);
INSERT INTO `tbl_product` (`p_id`, `p_name`, `p_old_price`, `p_current_price`, `p_qty`, `p_featured_photo`, `p_description`, `p_short_description`, `p_feature`, `p_condition`, `p_return_policy`, `p_total_view`, `p_is_featured`, `p_is_active`, `ecat_id`, `seller_id`, `p_barcode`, `approval_status`, `approval_reason`, `approved_by`, `approved_at`, `p_approval_status`, `p_rejection_reason`, `p_approved_at`, `p_approved_by`) VALUES
(128, 'ASUS FA506NC-HN011W TUF Gaming GeForce RTXâ„¢ 3050 AMD Ryzenâ„¢ 5 Laptop (Graphite Black)', '47995', '46995', 652, 'product-featured-128.jpg', '<p style=\"margin-bottom: 1rem; padding: 0px; border: 0px; vertical-align: baseline; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; line-height: inherit; font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 16px; color: rgb(33, 37, 41);\">Explore a wide range of ASUS laptops at ECommerceCore2. From high-performance models to budget-friendly options, find the perfect ASUS laptop to suit your needs.<br></p><p style=\"margin-bottom: 1rem; padding: 0px; border: 0px; vertical-align: baseline; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; line-height: inherit; font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 16px; color: rgb(33, 37, 41);\">ASUS FA506NC-HN011W TUF GAMING A15 GRAPHITE BLACK (90NR0JF7-M003T0) AMD RYZEN 5-7535HS/8GB DDR5 4800MHZ/512GB M.2 NVME PCIE SSD/NVIDIA GEFORCE RTX3050 4GB GDDR6/15.6\" FHD 144HZ/WINDOWS 11 HOME SL 64BIT/WEBCAM/RGB BACKLIT KB/WIFI/BT/LAN/AUDIO PORT/USB PORT</p>', '<p><span style=\"color: rgb(33, 37, 41); font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;; font-size: 16px;\">ASUS FA506NC-HN011W TUF GAMING A15 GRAPHITE BLACK (90NR0JF7-M003T0) AMD RYZEN 5-7535HS/8GB DDR5 4800MHZ/512GB M.2 NVME PCIE SSD/NVIDIA GEFORCE RTX3050 4GB GDDR6/15.6\" FHD 144HZ/WINDOWS 11 HOME SL 64BIT/WEBCAM/RGB BACKLIT KB/WIFI/BT/LAN/AUDIO PORT/USB PORT</span></p>', '<h2 style=\"margin: 0px 0px 0.5rem; padding: 0px; border: 0px; vertical-align: baseline; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; line-height: 1.2; font-family: Roboto; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 35px; color: rgb(34, 34, 34);\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: bolder; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\">SPECIFICATION</span></h2><div class=\"t4s-table-res-df\" style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-variant-numeric: inherit; font-variant-east-asian: inherit; font-variant-alternates: inherit; font-variant-position: inherit; font-variant-emoji: inherit; font-stretch: inherit; line-height: inherit; font-family: system-ui, -apple-system, &quot;Segoe UI&quot;, Roboto, &quot;Helvetica Neue&quot;, &quot;Noto Sans&quot;, &quot;Liberation Sans&quot;, Arial, sans-serif, &quot;Apple Color Emoji&quot;, &quot;Segoe UI Emoji&quot;, &quot;Segoe UI Symbol&quot;, &quot;Noto Color Emoji&quot;; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 16px; min-height: 0.01%; overflow-x: auto; color: rgb(33, 37, 41);\"><table cellpadding=\"0\" cellspacing=\"0\" border=\"1\" class=\"MsoTableGrid\" style=\"margin: 0px 0px 35px; padding: 0px; border: none; vertical-align: middle; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: 1.4; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 1454.15px; caption-side: bottom;\"><tbody style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border: 1pt solid windowtext; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: bolder; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\">Operating System</span></p></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: 1pt solid windowtext; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">Windows 11 Home</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: bolder; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\">Processor</span></p></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">AMD Ryzenâ„¢ 5-7535HS</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: bolder; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\">Graphics</span></p></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">GeForce RTXâ„¢ 3050</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: bolder; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\">Display</span></p></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">15.6â€ Full-HD 144Hz</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: bolder; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\">Memory</span></p></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">8GB 4800MHz DDR5</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: bolder; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\">Storage</span></p></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">512GB M.2 PCIe NVMe SSD</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: bolder; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\">Keyboard</span></p></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">Backlit Chiclet Keyboard with RGB</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: bolder; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\">Touchpad</span></p></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: bolder; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\">Webcam</span></p></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">720P HD Camera</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: bolder; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\">Audio</span></p></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">DTS software</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">AI microphone noise cancellation</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">Built-in microphone array</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">2x 2W speakers</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: bolder; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\">I/O Ports</span></p></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">1x 3.5mm Combo Audio Jack</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">1x HDMI 2.1 TMDS</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">3x USB 3.2 Gen 1 Type-A</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">1x USB 3.2 Gen 2 Type C compatible with DisplayPort</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">1x RJ45 LAN port</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: bolder; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\">Wireless Connectivity</span></p></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">Wi-Fi 6 (802.11ax) (dual band) 2*2 + Bluetooth 5.2 (*BT version may change with different OS version)</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: bolder; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\">Battery</span></p></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">48 Wh, 3S1P, 3 Li-ion cells</span></p></td></tr><tr style=\"margin: 0px; padding: 0px; border-width: 0px; border-style: solid; border-image: initial; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><td valign=\"top\" width=\"397\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: 1pt solid windowtext; border-image: initial; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 738.85px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: bolder; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\">Power Supply</span></p></td><td valign=\"top\" width=\"467\" style=\"margin: 0px; padding: 0cm 5.4pt; border-top: none; border-right: 1pt solid windowtext; border-bottom: 1pt solid windowtext; border-left: none; border-image: none 100% / 1 / 0 stretch; vertical-align: middle; font-style: inherit; font-variant: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; width: 714.5px;\"><p class=\"MsoNormal\" style=\"margin-bottom: 0cm; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: normal; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit;\"><span style=\"margin: 0px; padding: 0px; border: 0px; vertical-align: baseline; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; line-height: inherit; font-family: inherit; font-optical-sizing: inherit; font-size-adjust: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; font-size: 12pt;\">Ã¸ 6.0; 180W AC adapter; Output: 20V DC, 9A, 180W; Input: 100~240 VAC, 50/60 Hz universal</span></p></td></tr></tbody></table></div>', '', '', 22, 1, 1, 69, 6, NULL, 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL);
INSERT INTO `tbl_product` (`p_id`, `p_name`, `p_old_price`, `p_current_price`, `p_qty`, `p_featured_photo`, `p_description`, `p_short_description`, `p_feature`, `p_condition`, `p_return_policy`, `p_total_view`, `p_is_featured`, `p_is_active`, `ecat_id`, `seller_id`, `p_barcode`, `approval_status`, `approval_reason`, `approved_by`, `approved_at`, `p_approval_status`, `p_rejection_reason`, `p_approved_at`, `p_approved_by`) VALUES
(129, 'Men\'s Leather Shoes Business Formal Slip On Office Shoes Elegant Casual Soft Leather Shoes For Mens', '598', '299', 130, 'product-featured-129.jpg', '<h2>The Pinnacle of Professional Comfort: Business Formal Soft Leather Slip-Ons</h2>\r\n<p>Elevate your professional wardrobe with the ultimate fusion of style and ergonomic comfort. These Men\'s Leather Shoes are meticulously crafted for the modern gentleman who demands seamless transition from the boardroom to sophisticated casual settings. Say goodbye to the discomfort of traditional dress shoes and embrace all-day wearability.</p>\r\n\r\n<p><strong>Unmatched Quality and Craftsmanship:</strong> Constructed from premium, ultra-soft genuine leather, these slip-on shoes mold perfectly to your foot over time, ensuring a personalized fit. The refined, minimalist design maintains a strict business formal aesthetic, making them ideal for client meetings, office environments, and formal events, while the elegant silhouette effortlessly complements smart casual attire.</p>\r\n\r\n<p><strong>Designed for Convenience:</strong> Featuring a classic slip-on structure, these shoes offer unparalleled convenience without compromising security. The durable, non-slip rubber outsole provides excellent traction and stability, while the cushioned insole absorbs impact, reducing fatigue during long days on your feet. The lightweight construction ensures you stay agile and comfortable, whether navigating airports or walking across campus.</p>\r\n\r\n<p>Invest in footwear that works as hard as you do. These Elegant Casual Soft Leather Shoes are not just an accessoryâ€”they are an essential component of your professional success, offering superior durability, luxurious comfort, and timeless style.</p>', 'Elegant slip-on men\'s shoes crafted from soft, premium leather, offering supreme comfort and versatility for business formal settings, office wear, and sophisticated casual events.', '<ul>\r\n    <li><strong>Premium Soft Leather Construction:</strong> Utilizes high-grade, supple leather for immediate comfort and a luxurious feel.</li>\r\n    <li><strong>Effortless Slip-On Design:</strong> Provides maximum convenience for quick dressing without sacrificing a polished, formal look.</li>\r\n    <li><strong>Dual-Purpose Versatility:</strong> Perfectly suited for business formal events, daily office wear, and elevated smart casual occasions.</li>\r\n    <li><strong>Cushioned Comfort Insole:</strong> Features advanced padding and arch support for superior all-day wearability and reduced foot fatigue.</li>\r\n    <li><strong>Durable Non-Slip Outsole:</strong> Equipped with a robust rubber sole for reliable traction and long-lasting performance.</li>\r\n    <li><strong>Lightweight and Flexible:</strong> Engineered to be exceptionally light, promoting natural movement and ease of travel.</li>\r\n</ul>', '<h3>Care and Usage Guidelines</h3>\r\n<p>To ensure the longevity and maintain the pristine appearance of your soft leather shoes, please adhere to the following guidelines:</p>\r\n<ul>\r\n    <li><strong>Regular Cleaning:</strong> Wipe shoes gently with a soft, damp cloth after each use to remove surface dirt.</li>\r\n    <li><strong>Leather Conditioning:</strong> Apply a high-quality leather conditioner or cream every 4-6 weeks to prevent drying, cracking, and maintain the leatherâ€™s suppleness.</li>\r\n    <li><strong>Proper Storage:</strong> Store shoes in a cool, dry place away from direct sunlight. Use cedar shoe trees to help absorb moisture and maintain the original shape.</li>\r\n    <li><strong>Avoid Extreme Wetness:</strong> While the shoes can handle light moisture, avoid prolonged exposure to heavy rain or standing water. If they become wet, allow them to air dry naturally away from heat sources.</li>\r\n    <li><strong>Initial Break-In:</strong> Due to the soft leather, a minimal break-in period is expected, after which the shoes will conform perfectly to your foot shape.</li>\r\n</ul>', '<h3>30-Day Hassle-Free Return Policy</h3>\r\n<p>Your satisfaction is our highest priority. If you are not completely delighted with your Men\'s Leather Shoes, we offer a straightforward return process.</p>\r\n\r\n<p><strong>Eligibility:</strong> We accept returns for a full refund or exchange within 30 days of the delivery date, provided the shoes meet the following criteria:</p>\r\n<ul>\r\n    <li>The shoes must be unworn, unused, and in the same condition that you received them.</li>\r\n    <li>All original packaging, including the shoe box and dust bags, must be intact.</li>\r\n</ul>\r\n\r\n<p><strong>Return Process:</strong></p>\r\n<ol>\r\n    <li>Contact our Customer Service team to initiate the return and receive a Return Merchandise Authorization (RMA) number.</li>\r\n    <li>Carefully package the shoes, ensuring the shoe box is protected (do not affix shipping labels directly to the shoe box).</li>\r\n    <li>Ship the item back using a traceable shipping method.</li>\r\n</ol>\r\n<p>Once we receive and inspect the returned item, your refund will be processed promptly. Please allow 5-10 business days for the credit to appear on your original payment method.</p>\r\n<p><strong>Note:</strong> Customers are responsible for return shipping costs unless the return is due to a manufacturing defect or incorrect item shipment.</p>', 15, 1, 1, 56, 4, 'leathershoes', 'pending', NULL, NULL, NULL, 'approved', NULL, NULL, NULL),
(130, 'Men\'s Leather Shoes Business Formal Slip On Office Shoes Elegant Casual Soft Leather Shoes For Mens', '548', '258', 67, 'product-featured-130.jpg', '<p><strong>Elevate Your Professional Wardrobe with Unmatched Comfort</strong></p>\r\n<p>Introducing the ultimate fusion of classic sophistication and modern ergonomic design: the Menâ€™s Business Formal Slip-On Shoe. Crafted for the discerning professional, these shoes seamlessly transition from high-stakes boardroom meetings to elegant after-hours engagements.</p>\r\n<p>The upper is constructed from <strong>premium, ultra-soft genuine leather</strong>, providing a luxurious feel that molds to your foot over time, eliminating the painful break-in period associated with traditional formal footwear. The streamlined slip-on design offers unparalleled convenience, allowing for quick transitions while maintaining a polished, buckle-free aesthetic.</p>\r\n<p>Designed for all-day wear, the interior features a cushioned, supportive insole and a breathable lining that keeps feet comfortable and dry, even during extended office hours. The durable, non-marking rubber outsole provides reliable traction and stability, ensuring confidence on various surfaces.</p>\r\n<p>Whether paired with a tailored suit for a formal event or dressed down with chinos for smart-casual Friday, these shoes deliver the perfect balance of elegance, comfort, and professional integrity. Invest in footwear that works as hard as you do.</p>', 'Premium Men\'s Business Formal Slip-On Shoes crafted from ultra-soft genuine leather. Offering superior all-day comfort, effortless convenience, and a sophisticated silhouette perfect for the office or elegant casual settings.', '<ul>\r\n    <li><strong>Genuine Soft Leather Upper:</strong> Ensures maximum comfort, breathability, and luxurious durability.</li>\r\n    <li><strong>Effortless Slip-On Design:</strong> Provides quick wearability without compromising a formal, refined appearance.</li>\r\n    <li><strong>Cushioned Comfort Insole:</strong> Designed for superior arch support and shock absorption during long periods of standing or walking.</li>\r\n    <li><strong>Versatile Styling:</strong> Ideal for business formal, office wear, and sophisticated elegant casual attire.</li>\r\n    <li><strong>Non-Slip Rubber Outsole:</strong> Offers reliable traction and stability on both wet and dry surfaces.</li>\r\n    <li><strong>Breathable Interior Lining:</strong> Helps regulate temperature and moisture for all-day freshness.</li>\r\n    <li><strong>Streamlined Silhouette:</strong> A sleek, low-profile cut that enhances the modern professional look.</li>\r\n</ul>', '<p><strong>Usage and Care Guidelines:</strong></p>\r\n<p>To ensure the longevity and appearance of your leather shoes, please adhere to the following guidelines:</p>\r\n<ol>\r\n    <li><strong>Intended Use:</strong> These shoes are designed primarily for office, business, and formal indoor/light outdoor environments. Avoid use in heavy rain, mud, or extreme abrasive conditions.</li>\r\n    <li><strong>Cleaning:</strong> Wipe the leather surface regularly with a soft, dry cloth. For deeper cleaning, use a dedicated leather cleaner.</li>\r\n    <li><strong>Conditioning:</strong> Apply a high-quality leather conditioner every 4-6 weeks to maintain the softness of the leather and prevent cracking.</li>\r\n    <li><strong>Storage:</strong> Store shoes in a cool, dry place away from direct sunlight. Use shoe trees when not in use to help maintain the original shape and absorb residual moisture.</li>\r\n    <li><strong>Water Exposure:</strong> If shoes become wet, allow them to air dry naturally at room temperature. Do not use direct heat sources (e.g., hair dryers or radiators), as this can damage and harden the leather.</li>\r\n</ol>', '<p>We are committed to your satisfaction. If you are not completely happy with your purchase, you may return the item under the following conditions:</p>\r\n<p><strong>30-Day Money-Back Guarantee:</strong></p>\r\n<ul>\r\n    <li>Returns must be initiated within 30 days of the delivery date.</li>\r\n    <li>The shoes must be returned in their original, unworn condition, complete with all original tags, packaging, and the shoe box. We cannot accept returns on items that show signs of wear, scuffing, or damage.</li>\r\n    <li>Please try on shoes indoors on a carpeted surface only to ensure the soles remain pristine.</li>\r\n    <li>The customer is responsible for return shipping costs unless the return is due to a defect in manufacturing or an error on our part.</li>\r\n    <li>Refunds will be processed to the original form of payment within 5-7 business days after the returned item has been inspected and approved by our quality control team.</li>\r\n</ul>\r\n<p>For exchanges, please return the original item for a refund and place a new order for the desired size or style.</p>', 24, 1, 1, 56, 4, 'leathershoes', 'pending', NULL, NULL, NULL, 'approved', NULL, '2026-02-03 16:33:48', 1),
(131, 'Men\'s Leather Shoes Business Formal Slip On Office Shoes Elegant Casual Soft Leather Shoes For Mens', '598', '299', 130, 'product-featured-131.jpg', '<h1>Elevate Your Professional Wardrobe: The Essential Men\'s Soft Leather Slip-On</h1>\r\n<p>Introducing the definitive solution for the modern professional: the <strong>Business Formal Slip-On Office Shoe</strong>. Crafted from superior-grade, exceptionally soft genuine leather, these shoes seamlessly blend the polished aesthetic required for formal settings with the cushioned comfort demanded by all-day wear.</p>\r\n\r\n<h2>Unmatched Comfort Meets Timeless Elegance</h2>\r\n<p>Forget the discomfort often associated with traditional formal footwear. Our design prioritizes ergonomic support. The supple leather upper molds to your foot over time, ensuring a personalized fit, while the interior features a meticulously padded, breathable insole that minimizes fatigue, making them ideal for long hours in the office or extensive business travel.</p>\r\n\r\n<p>The streamlined, minimalist silhouette and convenient slip-on design offer instant sophistication without the hassle of laces. This versatility allows the shoe to transition effortlessly from <strong>high-stakes business meetings</strong> to elegant evening events or elevated casual outings. The durable, lightweight rubber outsole provides reliable traction and flexibility, ensuring stability and longevity. Invest in footwear that doesn\'t just complete your lookâ€”it enhances your performance.</p>\r\n<p><strong>Available in classic finishes, these shoes are the cornerstone of a refined gentleman\'s collection.</strong></p>', 'These premium soft leather slip-on shoes offer the perfect fusion of elegance and comfort. Designed for business formal and office environments, they provide instant sophistication, all-day support, and effortless wearability for the discerning professional.', '<ul>\r\n    <li><strong>Premium Soft Leather Upper:</strong> Constructed from genuine, flexible leather for supreme comfort and enduring quality.</li>\r\n    <li><strong>Effortless Slip-On Design:</strong> Provides quick, convenient wear without compromising a formal aesthetic.</li>\r\n    <li><strong>Ergonomic Padded Insole:</strong> Features high-density cushioning to ensure maximum comfort during extended wear.</li>\r\n    <li><strong>Versatile Styling:</strong> Perfectly suited for business formal, office attire, and smart-casual occasions.</li>\r\n    <li><strong>Durable Anti-Slip Outsole:</strong> Lightweight rubber sole engineered for reliable traction and flexibility.</li>\r\n    <li><strong>Breathable Interior Lining:</strong> Helps regulate temperature and wick away moisture for optimal foot hygiene.</li>\r\n</ul>', '<h2>Usage and Maintenance Guidelines</h2>\r\n<p>To ensure the longevity and pristine appearance of your soft leather shoes, please adhere to the following conditions:</p>\r\n<ul>\r\n    <li><strong>Intended Use:</strong> These shoes are designed for professional, office, and light formal use. They are not intended for heavy-duty labor, wet conditions, or prolonged exposure to harsh elements.</li>\r\n    <li><strong>Cleaning:</strong> Wipe the leather surface regularly with a soft, damp cloth. Use a specialized leather conditioner or cream every 2-3 months to maintain the leather\'s softness and prevent cracking.</li>\r\n    <li><strong>Storage:</strong> When not in use, store the shoes in a cool, dry place away from direct sunlight. Utilizing cedar shoe trees is highly recommended to absorb moisture and maintain the shoe\'s original shape.</li>\r\n    <li><strong>Avoid Over-Wearing:</strong> Allow the shoes to rest for 24 hours between wears to permit the leather and inner lining to dry completely, maximizing their lifespan.</li>\r\n</ul>', '<h2>30-Day Hassle-Free Return Policy</h2>\r\n<p>We want you to be completely satisfied with your purchase. If for any reason you are not, you may return eligible items within 30 days of the delivery date, subject to the following conditions:</p>\r\n\r\n<ul>\r\n    <li><strong>Condition of Item:</strong> The shoes must be returned in unworn, resalable condition. This means no scuffs, creases, or signs of wear on the sole or upper leather.</li>\r\n    <li><strong>Original Packaging:</strong> All items must be returned in their original packaging, including the box, dust bags (if provided), and any enclosed documentation.</li>\r\n    <li><strong>Initiating a Return:</strong> Customers must contact our support team to obtain a Return Merchandise Authorization (RMA) number before shipping the item back. Returns sent without an RMA may be delayed or rejected.</li>\r\n    <li><strong>Refund Processing:</strong> Once the returned item is inspected and approved, a full refund (minus original shipping charges) will be processed back to the original method of payment within 7-10 business days.</li>\r\n</ul>\r\n<p><strong>Note:</strong> Return shipping costs are the responsibility of the customer unless the return is due to a manufacturing defect or an error on our part.</p>', 1, 1, 1, 56, 4, 'leathershoes', 'pending', NULL, NULL, NULL, 'pending', NULL, '2026-02-04 14:10:58', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_color`
--

CREATE TABLE `tbl_product_color` (
  `id` int(11) NOT NULL,
  `color_id` int(11) NOT NULL,
  `p_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_product_color`
--

INSERT INTO `tbl_product_color` (`id`, `color_id`, `p_id`) VALUES
(69, 1, 4),
(70, 4, 4),
(77, 6, 6),
(82, 2, 12),
(83, 9, 13),
(84, 3, 14),
(85, 2, 15),
(86, 6, 15),
(87, 3, 16),
(88, 3, 17),
(89, 2, 18),
(90, 3, 19),
(91, 1, 20),
(92, 8, 21),
(93, 2, 22),
(94, 2, 23),
(95, 2, 25),
(96, 5, 26),
(97, 2, 27),
(98, 4, 27),
(99, 5, 28),
(100, 7, 29),
(101, 10, 30),
(102, 11, 31),
(103, 14, 32),
(105, 2, 34),
(106, 1, 35),
(107, 3, 36),
(109, 6, 38),
(110, 2, 39),
(111, 11, 42),
(149, 3, 10),
(150, 6, 9),
(151, 3, 8),
(152, 7, 7),
(159, 2, 77),
(163, 17, 79),
(164, 2, 78),
(167, 3, 80),
(168, 2, 81),
(172, 1, 82),
(173, 2, 82),
(174, 4, 82),
(371, 14, 108),
(372, 5, 109),
(373, 24, 109),
(374, 2, 110),
(375, 8, 110),
(376, 17, 110),
(377, 12, 111),
(381, 3, 113),
(382, 5, 113),
(383, 17, 113),
(384, 2, 114),
(385, 5, 115),
(386, 25, 116),
(387, 16, 117),
(388, 2, 118),
(389, 29, 118),
(390, 27, 119),
(391, 1, 120),
(393, 2, 121),
(394, 3, 122),
(395, 17, 122),
(396, 6, 123),
(397, 2, 124),
(398, 2, 125),
(399, 2, 126),
(400, 6, 127),
(401, 2, 128),
(402, 2, 129),
(403, 8, 129),
(404, 2, 130),
(405, 8, 130),
(413, 21, 112),
(414, 22, 112),
(415, 23, 112),
(417, 2, 131);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_photo`
--

CREATE TABLE `tbl_product_photo` (
  `pp_id` int(11) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `p_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_product_photo`
--

INSERT INTO `tbl_product_photo` (`pp_id`, `photo`, `p_id`) VALUES
(138, '138.jpg', 107),
(139, '139.jpg', 107),
(140, '140.jpg', 108),
(141, '141.jpg', 109),
(142, '142.jpg', 110),
(143, '143.jpg', 110),
(144, '144.jpg', 111),
(145, '145.jpg', 111),
(146, '146.jpg', 112),
(147, '147.jpg', 112),
(148, '148.jpg', 113),
(149, '149.jpg', 113),
(150, '150.jpg', 115),
(151, '151.jpg', 115),
(152, '152.jpg', 116),
(153, '153.jpg', 117),
(154, '154.jpg', 118),
(155, '155.jpg', 118),
(156, '156.jpg', 119),
(157, '157.jpg', 120),
(158, '158.jpg', 121),
(159, '159.jpg', 121),
(160, '160.jpg', 122),
(161, '161.jpg', 122),
(162, '162.jpg', 124),
(163, '163.jpg', 126),
(164, '164.jpg', 126),
(165, '165.jpg', 128),
(166, '166.jpg', 128),
(167, '167.jpg', 128),
(168, '168.jpg', 128),
(169, '169.jpg', 128),
(170, '170.jpg', 128),
(171, '171.jpg', 129),
(172, '172.jpg', 129),
(173, '173.jpg', 129),
(174, '174.jpg', 129),
(175, '175.jpg', 129),
(176, '176.jpg', 129),
(177, '177.jpg', 129),
(178, '178.jpg', 129);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_size`
--

CREATE TABLE `tbl_product_size` (
  `id` int(11) NOT NULL,
  `size_id` int(11) NOT NULL,
  `p_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_product_size`
--

INSERT INTO `tbl_product_size` (`id`, `size_id`, `p_id`) VALUES
(44, 1, 6),
(56, 8, 12),
(57, 9, 12),
(58, 10, 12),
(59, 11, 12),
(60, 12, 12),
(61, 13, 12),
(62, 9, 13),
(63, 11, 13),
(64, 13, 13),
(65, 15, 13),
(66, 9, 14),
(67, 11, 14),
(68, 12, 14),
(69, 13, 14),
(70, 9, 15),
(71, 11, 15),
(72, 13, 15),
(73, 15, 16),
(74, 16, 16),
(75, 17, 16),
(76, 16, 17),
(77, 17, 17),
(78, 14, 18),
(79, 15, 18),
(80, 16, 18),
(81, 17, 18),
(82, 15, 19),
(83, 16, 19),
(84, 17, 19),
(85, 14, 20),
(86, 15, 20),
(87, 17, 20),
(88, 15, 21),
(89, 17, 21),
(90, 15, 22),
(91, 16, 22),
(92, 17, 22),
(93, 15, 23),
(94, 16, 23),
(95, 17, 23),
(96, 18, 25),
(97, 19, 25),
(98, 20, 25),
(99, 21, 25),
(100, 19, 26),
(101, 21, 26),
(102, 22, 26),
(103, 23, 26),
(104, 19, 27),
(105, 20, 27),
(106, 21, 27),
(107, 22, 27),
(108, 19, 28),
(109, 20, 28),
(110, 21, 28),
(111, 19, 29),
(112, 20, 29),
(113, 22, 29),
(114, 1, 30),
(115, 2, 30),
(116, 3, 30),
(117, 4, 30),
(118, 23, 31),
(119, 26, 32),
(123, 2, 34),
(124, 2, 35),
(125, 2, 36),
(126, 3, 36),
(129, 2, 38),
(130, 3, 38),
(131, 4, 38),
(132, 5, 38),
(133, 27, 39),
(134, 8, 42),
(210, 3, 10),
(211, 4, 10),
(212, 5, 10),
(213, 6, 10),
(214, 3, 9),
(215, 4, 9),
(216, 3, 8),
(217, 4, 8),
(218, 2, 7),
(219, 3, 7),
(220, 4, 7),
(249, 1, 79),
(250, 2, 79),
(251, 3, 79),
(252, 1, 78),
(253, 2, 78),
(254, 3, 78),
(255, 4, 78),
(256, 5, 78),
(259, 26, 80),
(262, 3, 82),
(263, 4, 82),
(603, 3, 108),
(604, 4, 108),
(605, 5, 108),
(606, 6, 108),
(607, 3, 109),
(608, 4, 109),
(609, 5, 109),
(610, 6, 109),
(611, 7, 109),
(612, 3, 110),
(613, 4, 110),
(614, 5, 110),
(615, 6, 110),
(616, 7, 110),
(617, 3, 111),
(618, 4, 111),
(619, 5, 111),
(620, 6, 111),
(621, 7, 111),
(633, 1, 113),
(634, 2, 113),
(635, 3, 113),
(636, 4, 113),
(637, 5, 113),
(638, 6, 113),
(639, 7, 113),
(640, 42, 114),
(641, 43, 114),
(642, 44, 114),
(643, 45, 114),
(644, 46, 114),
(645, 47, 114),
(646, 4, 115),
(647, 5, 115),
(648, 6, 115),
(649, 7, 115),
(650, 8, 116),
(651, 9, 116),
(652, 10, 116),
(653, 11, 116),
(654, 12, 116),
(655, 13, 116),
(656, 14, 116),
(657, 15, 116),
(658, 16, 116),
(659, 17, 116),
(660, 18, 116),
(661, 19, 116),
(662, 27, 117),
(663, 27, 118),
(664, 2, 119),
(665, 3, 119),
(666, 4, 119),
(667, 5, 119),
(668, 6, 119),
(669, 1, 120),
(670, 2, 120),
(671, 3, 120),
(672, 4, 120),
(678, 2, 121),
(679, 3, 121),
(680, 4, 121),
(681, 5, 121),
(682, 6, 121),
(683, 1, 122),
(684, 2, 122),
(685, 3, 122),
(686, 4, 122),
(687, 40, 123),
(688, 41, 123),
(689, 27, 124),
(690, 33, 125),
(691, 26, 126),
(692, 27, 127),
(693, 48, 128),
(694, 49, 128),
(695, 16, 129),
(696, 17, 129),
(697, 18, 129),
(698, 19, 129),
(699, 20, 129),
(700, 21, 129),
(701, 16, 130),
(702, 17, 130),
(703, 18, 130),
(704, 19, 130),
(705, 20, 130),
(706, 21, 130),
(742, 15, 112),
(743, 16, 112),
(744, 17, 112),
(745, 18, 112),
(746, 19, 112),
(747, 20, 112),
(748, 21, 112),
(749, 22, 112),
(750, 23, 112),
(751, 24, 112),
(752, 25, 112),
(759, 16, 131),
(760, 17, 131),
(761, 18, 131),
(762, 19, 131),
(763, 20, 131),
(764, 21, 131);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_quick_replies`
--

CREATE TABLE `tbl_quick_replies` (
  `reply_id` int(11) NOT NULL,
  `seller_id` int(11) DEFAULT NULL COMMENT 'NULL for global, seller_id for seller-specific',
  `category` varchar(100) DEFAULT NULL COMMENT 'Category like greeting, shipping, returns',
  `trigger_keywords` text NOT NULL COMMENT 'JSON array of keywords that trigger this reply',
  `reply_message` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `usage_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_quick_replies`
--

INSERT INTO `tbl_quick_replies` (`reply_id`, `seller_id`, `category`, `trigger_keywords`, `reply_message`, `is_active`, `usage_count`, `created_at`, `updated_at`) VALUES
(1, NULL, 'greeting', '[\"hello\", \"hi\", \"hey\", \"good morning\", \"good afternoon\"]', 'Hello! How can I assist you today?', 1, 33, '2026-01-23 14:59:18', '2026-02-02 05:26:02'),
(2, NULL, 'hours', '[\"hours\", \"open\", \"when\", \"business hours\"]', 'Our customer service is available 24/7. How may I help you?', 1, 1, '2026-01-23 14:59:18', '2026-01-24 05:44:27'),
(3, NULL, 'thanks', '[\"thank you\", \"thanks\", \"appreciate\"]', 'You\'re welcome! Is there anything else I can help you with?', 1, 2, '2026-01-23 14:59:18', '2026-01-24 11:39:04'),
(4, NULL, 'shipping', '[\"shipping\", \"ship\", \"delivery\", \"deliver\", \"how long\", \"when will\", \"arrive\", \"eta\"]', 'Thank you for asking about shipping! ðŸ“¦\n\nWe typically process orders within 1-2 business days. Standard shipping takes 3-7 business days, depending on your location.\n\nFor specific delivery times, please check your order confirmation email or visit your order history. Is there anything else I can help you with?', 1, 4, '2026-01-24 06:56:58', '2026-01-24 11:38:54'),
(5, NULL, 'shipping_cost', '[\"shipping cost\", \"shipping fee\", \"delivery fee\", \"free shipping\", \"how much shipping\"]', 'Great question about shipping costs! ðŸšš\n\nShipping fees depend on your location and order size. Many sellers offer free shipping on orders over a certain amount.\n\nYou can see the exact shipping cost at checkout before completing your purchase. Would you like help with anything else?', 1, 1, '2026-01-24 06:56:58', '2026-01-24 11:38:40'),
(6, NULL, 'returns', '[\"return\", \"refund\", \"money back\", \"send back\", \"exchange\", \"return policy\"]', 'I understand you have questions about returns! ðŸ”„\n\nMost items can be returned within 30 days of delivery if they\'re in original condition. To start a return:\n\n1. Go to your Order History\n2. Select the order\n3. Click \'Request Return/Refund\'\n\nRefunds are typically processed within 5-7 business days after we receive the item. Can I help with anything specific?', 1, 1, '2026-01-24 06:56:58', '2026-01-24 11:37:52'),
(7, NULL, 'damaged', '[\"damaged\", \"broken\", \"defective\", \"wrong item\", \"not working\", \"issue with order\"]', 'I\'m sorry to hear there\'s an issue with your order! ðŸ˜Ÿ\n\nPlease don\'t worry - we\'ll help you resolve this. Here\'s what to do:\n\n1. Take photos of the damage/issue\n2. Go to your Order History\n3. Select the order and click \'Request Return/Refund\'\n4. Upload the photos and describe the issue\n\nWe\'ll review and respond as quickly as possible. A human representative will assist you with this.', 1, 2, '2026-01-24 06:56:58', '2026-02-09 03:10:00'),
(8, NULL, 'order_status', '[\"order status\", \"where is my order\", \"track\", \"tracking\", \"my order\", \"order update\"]', 'I\'d be happy to help you check your order! ðŸ“‹\n\nTo track your order:\n1. Log in to your account\n2. Go to \'My Orders\' or \'Order History\'\n3. Click on your order to see the latest status and tracking info\n\nIf you have the tracking number, you can also track directly on the courier\'s website. Need anything else?', 1, 1, '2026-01-24 06:56:58', '2026-01-24 11:37:21'),
(9, NULL, 'payment', '[\"payment\", \"pay\", \"payment method\", \"credit card\", \"debit\", \"gcash\", \"paymongo\"]', 'Thanks for your payment question! ðŸ’³\n\nWe accept various payment methods including:\nâ€¢ Credit/Debit Cards\nâ€¢ GCash\nâ€¢ PayMongo\nâ€¢ Cash on Delivery (where available)\n\nAll payments are processed securely. Is there a specific payment method you\'d like to know more about?', 1, 4, '2026-01-24 06:56:58', '2026-01-30 13:12:11'),
(10, NULL, 'payment_failed', '[\"payment failed\", \"payment declined\", \"cannot pay\", \"payment error\", \"transaction failed\"]', 'I\'m sorry you\'re having payment issues! ðŸ˜•\n\nHere are some things to try:\n1. Check that your card details are correct\n2. Ensure you have sufficient funds\n3. Try a different payment method\n4. Clear your browser cache\n\nIf the problem persists, please contact your bank or try our Cash on Delivery option. Would you like to speak with a human representative?', 1, 1, '2026-01-24 06:56:58', '2026-01-24 11:34:30'),
(11, NULL, 'product_info', '[\"product\", \"item\", \"stock\", \"available\", \"size\", \"color\", \"specification\"]', 'Thanks for your product inquiry! ðŸ›ï¸\n\nFor detailed product information including specifications, sizes, and colors, please check the product page. Stock availability is shown there as well.\n\nIf you need specific details not listed on the product page, feel free to ask - I\'ll do my best to help!', 1, 3, '2026-01-24 06:56:58', '2026-02-02 13:21:14'),
(12, NULL, 'price', '[\"price\", \"cost\", \"how much\", \"discount\", \"sale\", \"promo\", \"coupon\"]', 'Great question about pricing! ðŸ’°\n\nPrices are listed on each product page. Look out for:\nâ€¢ Sale badges for discounted items\nâ€¢ Voucher codes at checkout\nâ€¢ Bundle deals for extra savings\n\nPrices may vary by seller. Is there a specific product you\'re interested in?', 1, 1, '2026-01-24 06:56:58', '2026-01-24 11:37:41'),
(13, NULL, 'account', '[\"account\", \"login\", \"password\", \"sign up\", \"register\", \"forgot password\"]', 'I can help with account questions! ðŸ‘¤\n\nâ€¢ To create an account: Click \'Sign Up\' and fill in your details\nâ€¢ Forgot password: Click \'Forgot Password\' on the login page\nâ€¢ Account issues: Make sure you\'re using the correct email\n\nFor security reasons, password resets are sent to your registered email. Need more help?', 1, 1, '2026-01-24 06:56:58', '2026-01-24 11:36:04'),
(14, NULL, 'contact_seller', '[\"contact\", \"speak to\", \"talk to\", \"human\", \"real person\", \"representative\", \"agent\"]', 'I understand you\'d like to speak with someone directly! ðŸ‘‹\n\nYou\'re in the right place - just type your question and our seller will respond as soon as possible. Most sellers respond within a few hours during business hours.\n\nIn the meantime, is there anything I can help you with?', 1, 2, '2026-01-24 06:56:58', '2026-01-24 11:36:26'),
(15, NULL, 'positive', '[\"okay\", \"ok\", \"great\", \"perfect\", \"nice\", \"good\", \"awesome\", \"cool\"]', 'Glad I could help! ðŸ˜Š Is there anything else you\'d like to know?', 1, 2, '2026-01-24 06:56:58', '2026-01-30 08:17:08'),
(16, NULL, 'bye', '[\"bye\", \"goodbye\", \"see you\", \"take care\", \"later\"]', 'Thank you for chatting with us! ðŸ‘‹ Have a great day! Feel free to message anytime if you need assistance.', 1, 1, '2026-01-24 06:56:58', '2026-01-24 11:36:15'),
(17, NULL, 'help', '[\"help\", \"need help\", \"assist\", \"support\", \"problem\", \"issue\", \"question\"]', 'I\'m here to help! ðŸ™‹\n\nI can assist you with:\nâ€¢ Order status & tracking\nâ€¢ Shipping information\nâ€¢ Returns & refunds\nâ€¢ Product questions\nâ€¢ Payment issues\nâ€¢ Account help\n\nJust tell me what you need, or type your question!', 1, 2, '2026-01-24 06:56:58', '2026-01-30 13:11:56');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rating`
--

CREATE TABLE `tbl_rating` (
  `rt_id` int(11) NOT NULL,
  `p_id` int(11) NOT NULL,
  `cust_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `comment` text NOT NULL,
  `rating` int(11) NOT NULL,
  `shop_rating` tinyint(4) DEFAULT NULL,
  `status` enum('active','hidden','flagged') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_rating`
--

INSERT INTO `tbl_rating` (`rt_id`, `p_id`, `cust_id`, `order_id`, `seller_id`, `comment`, `rating`, `shop_rating`, `status`, `created_at`) VALUES
(1, 113, 74, NULL, NULL, 'recommended', 5, NULL, 'active', '2026-01-30 20:49:17'),
(2, 110, 74, NULL, NULL, 'm size suits to me', 5, NULL, 'active', '2026-01-30 22:05:50'),
(3, 113, 74, 109, 4, 'hsfgahgaw', 5, 5, 'active', '2026-02-09 16:50:24');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rating_media`
--

CREATE TABLE `tbl_rating_media` (
  `media_id` int(11) NOT NULL,
  `rating_id` int(11) NOT NULL,
  `media_type` enum('image','video') NOT NULL DEFAULT 'image',
  `media_path` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_return_refund_cancel`
--

CREATE TABLE `tbl_return_refund_cancel` (
  `request_id` int(11) NOT NULL,
  `request_type` varchar(50) NOT NULL COMMENT 'Return/Refund, Cancellation, Failed Delivery',
  `payment_id` varchar(255) NOT NULL,
  `product_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `request_reason` text DEFAULT NULL,
  `request_solution` varchar(100) DEFAULT NULL COMMENT 'Refund, Replace, Repair, etc.',
  `request_status` varchar(50) NOT NULL DEFAULT 'Under Review' COMMENT 'Under Review, Returning, Refunded, Disputed, Rejected/Cancelled',
  `priority_due_date` datetime DEFAULT NULL,
  `forward_logistic` varchar(255) DEFAULT NULL,
  `return_logistic` varchar(255) DEFAULT NULL,
  `return_tracking_number` varchar(255) DEFAULT NULL,
  `evidence` text DEFAULT NULL COMMENT 'JSON array of file paths',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_return_refund_cancel`
--

INSERT INTO `tbl_return_refund_cancel` (`request_id`, `request_type`, `payment_id`, `product_id`, `customer_id`, `seller_id`, `request_reason`, `request_solution`, `request_status`, `priority_due_date`, `forward_logistic`, `return_logistic`, `return_tracking_number`, `evidence`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'Return/Refund', '1768575582', 126, 52, 4, 'Wrong item received', 'Refund', 'Refunded', '2026-01-24 19:38:42', NULL, NULL, NULL, NULL, NULL, '2026-01-17 11:38:42', '2026-01-18 04:45:59'),
(2, 'Cancellation', '1768576844', 113, 52, 4, 'changed my mind', 'Order Cancellation', 'Rejected/Cancelled', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-17 11:42:04', '2026-01-18 04:44:01'),
(3, 'Return/Refund', '1768566597', 113, 52, 4, 'Wrong item received', 'Refund', 'Under Review', '2026-01-25 12:46:58', NULL, NULL, NULL, NULL, NULL, '2026-01-18 04:46:58', '2026-01-18 04:46:58'),
(4, 'Cancellation', '1768717802', 113, 52, 4, 'changed my mind', 'Refund', 'Rejected/Cancelled', '2026-01-21 15:08:12', '', '', '', NULL, '', '2026-01-18 06:31:24', '2026-02-02 13:31:05'),
(5, 'Cancellation', '1768717283', 113, 52, 4, 'Changed my mind', 'Partial Refund', 'Rejected/Cancelled', '2026-01-21 15:07:41', '', '', '', NULL, '', '2026-01-18 06:41:17', '2026-02-02 13:30:57'),
(6, 'Cancellation', '1768717397', 126, 52, 4, 'Ordered by mistake', 'Order Cancellation', 'Rejected/Cancelled', NULL, NULL, NULL, NULL, NULL, '', '2026-01-18 07:13:49', '2026-01-23 06:28:18'),
(7, 'Cancellation', '1769778072', 110, 74, 4, 'Changed my mind', 'Refund', 'Refunded', '2026-02-02 21:03:54', 'LBC', 'LBC', '32434422', NULL, '', '2026-01-30 13:02:07', '2026-01-30 13:03:54');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_review_summaries`
--

CREATE TABLE `tbl_review_summaries` (
  `summary_id` int(11) NOT NULL,
  `entity_type` enum('product','seller') NOT NULL,
  `entity_id` int(11) NOT NULL,
  `summary_text` text DEFAULT NULL,
  `sentiment` enum('positive','mixed','negative') DEFAULT 'positive',
  `pros` text DEFAULT NULL COMMENT 'JSON array of positives',
  `cons` text DEFAULT NULL COMMENT 'JSON array of concerns',
  `review_count` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_review_summaries`
--

INSERT INTO `tbl_review_summaries` (`summary_id`, `entity_type`, `entity_id`, `summary_text`, `sentiment`, `pros`, `cons`, `review_count`, `created_at`, `updated_at`) VALUES
(7, 'seller', 4, 'Based on 3 reviews with an average rating of 5.0 stars.', 'positive', '[]', '[]', 3, '2026-02-09 16:51:02', '2026-02-09 20:36:07');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sales_forecast`
--

CREATE TABLE `tbl_sales_forecast` (
  `forecast_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `forecast_period` varchar(50) NOT NULL DEFAULT 'monthly' COMMENT 'monthly, quarterly, yearly',
  `forecast_date` date NOT NULL,
  `predicted_sales` int(11) DEFAULT 0,
  `actual_sales` int(11) DEFAULT 0,
  `confidence_level` decimal(5,2) DEFAULT 0.00 COMMENT '0.00 to 100.00',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seller`
--

CREATE TABLE `tbl_seller` (
  `seller_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `seller_name` varchar(255) NOT NULL,
  `seller_email` varchar(255) NOT NULL,
  `seller_password` varchar(255) NOT NULL,
  `seller_phone` varchar(50) DEFAULT NULL,
  `seller_photo` varchar(255) DEFAULT NULL,
  `seller_status` int(1) NOT NULL DEFAULT 0 COMMENT '1=Active, 0=Pending/Inactive',
  `seller_rejection_reason` text DEFAULT NULL,
  `seller_rejected_at` datetime DEFAULT NULL,
  `seller_token` varchar(255) DEFAULT NULL,
  `seller_type` enum('sole_proprietorship','corporation_partnership_cooperative','one_person_corporation') DEFAULT NULL,
  `archived` int(1) NOT NULL DEFAULT 0 COMMENT '0=Not archived, 1=Archived',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `individual_registered_name` varchar(500) DEFAULT NULL COMMENT 'For displaying as business name/trade name',
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `suffix` varchar(50) DEFAULT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `business_name_trade_name` varchar(500) DEFAULT NULL,
  `general_location` varchar(255) DEFAULT NULL COMMENT 'City/Province dropdown selection',
  `registered_address` text DEFAULT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `primary_business_document_type` varchar(100) DEFAULT NULL COMMENT 'TIN Certificate, DTI Registration, etc.',
  `primary_business_document` varchar(500) DEFAULT NULL COMMENT 'File path',
  `government_id_type` varchar(100) DEFAULT NULL COMMENT 'e.g., National ID, Driver License, Passport',
  `government_id_front` varchar(500) DEFAULT NULL COMMENT 'File path',
  `government_id_back` varchar(500) DEFAULT NULL COMMENT 'File path',
  `business_email` varchar(255) DEFAULT NULL,
  `business_email_verified` tinyint(1) DEFAULT 0,
  `business_phone` varchar(50) DEFAULT NULL,
  `business_phone_verified` tinyint(1) DEFAULT 0,
  `taxpayer_identification_number` varchar(50) DEFAULT NULL COMMENT 'TIN format: ###-###-###-###',
  `value_added_tax_status` enum('vat_registered','non_vat_registered','vat_required') DEFAULT NULL,
  `bir_certificate_registration` varchar(500) DEFAULT NULL COMMENT 'BIR CoR file path',
  `bir_certificate_verified` tinyint(1) DEFAULT 0 COMMENT 'Admin verification flag',
  `submit_sworn_declaration` enum('yes','no') DEFAULT NULL,
  `terms_accepted` tinyint(1) DEFAULT 0,
  `terms_accepted_at` timestamp NULL DEFAULT NULL,
  `terms_version` int(11) DEFAULT NULL COMMENT 'References tbl_seller_terms.terms_id',
  `business_info_complete` tinyint(1) DEFAULT 0 COMMENT 'Flag indicating all required business info is provided',
  `last_active` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_seller`
--

INSERT INTO `tbl_seller` (`seller_id`, `customer_id`, `seller_name`, `seller_email`, `seller_password`, `seller_phone`, `seller_photo`, `seller_status`, `seller_rejection_reason`, `seller_rejected_at`, `seller_token`, `seller_type`, `archived`, `created_at`, `updated_at`, `individual_registered_name`, `first_name`, `last_name`, `suffix`, `middle_name`, `business_name_trade_name`, `general_location`, `registered_address`, `zip_code`, `primary_business_document_type`, `primary_business_document`, `government_id_type`, `government_id_front`, `government_id_back`, `business_email`, `business_email_verified`, `business_phone`, `business_phone_verified`, `taxpayer_identification_number`, `value_added_tax_status`, `bir_certificate_registration`, `bir_certificate_verified`, `submit_sworn_declaration`, `terms_accepted`, `terms_accepted_at`, `terms_version`, `business_info_complete`, `last_active`) VALUES
(1, 78, 'Luis', 'luis@gmail.com', '$2y$12$Fm8SgCjda/fH5nwyMv7ZIe27Ja3/F3CUErqomk8Pp4CiObypVsBLu', '1234567890', 'seller-1.jpg', 1, NULL, NULL, NULL, NULL, 0, '2025-10-12 15:55:18', '2026-02-09 12:04:11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, 0, NULL),
(2, 79, 'Carlito', 'carlito@gmail.com', '$2y$12$wcq0.cEJ3CG00OjDKckdYuYGBY9Qya6WMCQAG8gOyFO7xU//7flRa', '0987654321', 'seller-2.jpg', 1, NULL, NULL, NULL, NULL, 0, '2025-10-12 15:55:18', '2026-02-09 12:04:11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, 0, NULL),
(3, 80, 'Maria Juana', 'mariajuana@gmail.com', '$2y$12$kWOnbR67UuBlljavfSPlPusqxzFbfpN78kqdOz5vVzgNZxuH4mAxG', '09876543210', 'seller-3.jpg', 1, NULL, NULL, NULL, NULL, 0, '2025-10-12 15:55:18', '2026-02-09 12:04:11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, 0, NULL),
(4, 91, 'Rex', 'takahatashun2014@gmail.com', '$2y$12$mxi/U/lRsOTqa66dOmcsMepL7AxMZGTt3AO.J2ZBGZhgYLXZ9AnA6', '09212211352', 'seller-4.png', 1, NULL, NULL, NULL, 'sole_proprietorship', 1, '2025-10-12 16:01:09', '2026-02-10 10:15:06', 'rex macadangdang flores', 'rex', 'flores', '', 'macadangdang', '', 'Metro Manila', 'munoz, qc', '1234', 'TIN Certificate', 'seller_documents/business_docs/seller_4_20260202_200618_aa5e07ba_FHQdmmuaMAIQGjd.jpg', 'National ID', 'seller_documents/government_ids/seller_4_20260203_162708_cd2637dd_3a8329e6-34d4-4c01-a3ab-8179d6c10042.jpg', 'seller_documents/government_ids/seller_4_20260203_162714_2045ca96_f9b52c9b-c5e9-41bb-8bb8-61294f716de9.jpg', 'takahatashun2014@gmail.com', 0, '09212211352', 0, '149-909-133-000', 'vat_registered', 'seller_documents/bir_certificates/seller_4_20260202_202732_15b85dc3_FHQdmmuaMAIQGjd.jpg', 1, 'yes', 0, NULL, NULL, 1, '2026-02-10 10:15:06'),
(5, 81, 'Purificacion', 'purificacion@gmail.com', '$2y$12$/dWCXoeObNrf/LEYpIR2GuxS6BYr2k3kaL.51FpprDRD01EgaW/e6', '096732673232', 'seller-5.jpg', 1, NULL, NULL, NULL, NULL, 0, '2025-10-13 05:05:28', '2026-02-09 12:04:11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, 0, NULL),
(6, 82, 'Asus', 'asus@gmail.com', '$2y$12$8qhAlNuy7nSMxujOcP81UOmSaIbMh0jdFHdG0De6ovukZfqWu0TBu', '4242342', 'seller-6.jpg', 1, NULL, NULL, NULL, NULL, 0, '2025-10-14 04:09:15', '2026-02-09 12:04:11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, 0, NULL),
(7, 83, 'Test Seller', 'testseller@example.com', '$2y$12$NUb/zJA/jqB/V5QBWpvrtuKYi.jatTTQFvq5V3kU8mzikTZ4dBPLK', '1234567890', NULL, 1, NULL, NULL, NULL, NULL, 0, '2026-01-17 06:20:02', '2026-02-09 12:04:11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, 0, NULL),
(8, 84, 'Vitor', 'vitor@gmail.com', '$2y$12$UKHAaroEg5vUlW7LDYhFfej0vgmzGTUJ2mVLCicV2WEBwyKw5KO5y', '1234567890', NULL, 0, NULL, NULL, NULL, NULL, 0, '2026-01-17 06:26:50', '2026-02-09 12:04:11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, 0, NULL),
(9, 85, 'Test Seller', 'testseller4224@example.com', '$2y$12$WWKzY0zUf6JsrwzRCE5h1OrPBOulQjzftepRxVKdd0pNlTEfz6N46', '1234567890', NULL, 0, NULL, NULL, NULL, NULL, 0, '2026-01-17 06:51:04', '2026-02-09 12:04:11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, 0, NULL),
(10, 86, 'roy', 'roy@gmail.com', '$2y$12$d1q1UMZuizzePFfDVYmYPuff2WdIKWmYlX4nrCyW4eW78HKg3pJy2', '0987654322', NULL, 1, NULL, NULL, NULL, NULL, 0, '2026-01-18 07:20:47', '2026-02-09 12:04:11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, 0, NULL),
(11, 87, 'seller@gmail.com', 'seller@gmail.com', '$2y$12$mXzcs3kQMYi9N09XULBTvOHW5bZtNrK/40mxRxeRJ8Rf2aWAKFgeC', '1234567890', NULL, 1, NULL, NULL, NULL, NULL, 0, '2026-01-23 05:51:20', '2026-02-09 12:04:11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, 0, NULL),
(12, 88, 'Test Seller', 'test_seller@gmail.com', '$2y$12$E74Y0XmZ6faKI33jkKzBFeFNhRsVawce1sqT7EfbgvckhS0YfLQpi', '0912345678', NULL, 0, NULL, NULL, NULL, NULL, 0, '2026-01-23 08:22:25', '2026-02-09 12:04:11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, 0, NULL),
(13, 89, 'er', 'er@gmail.com', '$2y$12$lCOob9aCZSEQjWq.TvQuZ./MmfEd46Iw7Q2uAYL6fIscZlrILxIiG', '343443', NULL, 1, NULL, NULL, NULL, NULL, 0, '2026-01-23 13:25:31', '2026-02-09 12:04:11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, 0, NULL),
(20, 90, 'Rose ann', 'radiazdelacruz16@gmail.com', '$2y$12$CmkSDh1ax.gD3xQGqlrKZuHdzn70U5OiyvGMH0OiR.LeAjXxyKN9q', '09207340385', NULL, 1, NULL, NULL, '', NULL, 0, '2026-02-03 09:25:02', '2026-02-09 12:04:11', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, 0, NULL, NULL, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seller_api_tokens`
--

CREATE TABLE `tbl_seller_api_tokens` (
  `token_id` int(11) NOT NULL,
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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_seller_api_tokens`
--

INSERT INTO `tbl_seller_api_tokens` (`token_id`, `seller_id`, `token`, `token_prefix`, `name`, `description`, `permissions`, `status`, `rate_limit`, `last_used_at`, `last_used_ip`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 4, '4a8a59452944add4cbe1f137ac1c32efb87e2ddebb78608d3adfebd53ea9a78c', '688758bc', 'core1', '', '[\"products:read\",\"products:write\",\"products:delete\",\"orders:read\",\"orders:write\"]', 'active', 1000, NULL, NULL, NULL, '2026-02-01 05:33:45', '2026-02-01 05:33:45');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seller_complaints`
--

CREATE TABLE `tbl_seller_complaints` (
  `complaint_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL COMMENT 'FK to tbl_customer.cust_id',
  `seller_id` int(11) NOT NULL COMMENT 'FK to tbl_seller.seller_id',
  `order_id` int(11) DEFAULT NULL COMMENT 'Optional FK to related order',
  `payment_id` varchar(255) DEFAULT NULL COMMENT 'Optional payment reference',
  `complaint_type` enum('fraud','poor_service','non_delivery','counterfeit','harassment','other') NOT NULL DEFAULT 'other',
  `complaint_subject` varchar(255) NOT NULL,
  `complaint_description` text NOT NULL,
  `evidence` text DEFAULT NULL COMMENT 'JSON array of uploaded file paths',
  `complaint_status` enum('pending','under_review','resolved','dismissed') NOT NULL DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL COMMENT 'Internal admin notes',
  `action_taken` enum('none','warning_issued','seller_suspended') DEFAULT 'none',
  `suspension_reason` varchar(255) DEFAULT NULL COMMENT 'Reason if seller was suspended',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `resolved_at` timestamp NULL DEFAULT NULL,
  `resolved_by` int(11) DEFAULT NULL COMMENT 'Admin user ID who resolved'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Customer complaints about sellers for admin review';

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seller_inventory`
--

CREATE TABLE `tbl_seller_inventory` (
  `inventory_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `location_type` varchar(50) NOT NULL DEFAULT 'seller_warehouse' COMMENT 'seller_warehouse, fulfillment_center',
  `location_id` int(11) DEFAULT NULL COMMENT 'fulfillment_center_id if location_type is fulfillment_center, NULL for seller_warehouse',
  `quantity` int(11) NOT NULL DEFAULT 0,
  `reserved_quantity` int(11) NOT NULL DEFAULT 0 COMMENT 'Quantity reserved for pending orders',
  `min_stock_level` int(11) DEFAULT 10 COMMENT 'Minimum stock level before alert',
  `reorder_point` int(11) DEFAULT 20 COMMENT 'Reorder point quantity',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_seller_inventory`
--

INSERT INTO `tbl_seller_inventory` (`inventory_id`, `seller_id`, `product_id`, `location_type`, `location_id`, `quantity`, `reserved_quantity`, `min_stock_level`, `reorder_point`, `created_at`, `updated_at`) VALUES
(1, 4, 126, 'fulfillment_center', 1, 21, 0, 10, 20, '2026-01-23 08:04:00', '2026-01-23 12:36:50'),
(2, 4, 107, 'seller_warehouse', NULL, 544, 0, 10, 20, '2026-01-23 08:37:39', '2026-01-23 08:37:39'),
(3, 4, 108, 'seller_warehouse', NULL, 345, 0, 10, 20, '2026-01-23 08:37:39', '2026-01-23 08:37:39'),
(4, 4, 109, 'seller_warehouse', NULL, 934, 0, 10, 20, '2026-01-23 08:37:39', '2026-01-23 08:37:39'),
(5, 4, 110, 'seller_warehouse', NULL, 47, 0, 10, 20, '2026-01-23 08:37:39', '2026-01-23 08:37:39'),
(6, 4, 111, 'seller_warehouse', NULL, 322, 0, 10, 20, '2026-01-23 08:37:39', '2026-01-23 12:39:43'),
(7, 4, 112, 'seller_warehouse', NULL, 30, 0, 10, 20, '2026-01-23 08:37:39', '2026-01-23 08:37:39'),
(8, 4, 113, 'seller_warehouse', NULL, 92, 0, 10, 20, '2026-01-23 08:37:39', '2026-01-23 08:37:39'),
(9, 4, 126, 'seller_warehouse', NULL, 54, 0, 10, 20, '2026-01-23 08:37:39', '2026-01-23 12:33:53'),
(10, 4, 111, 'fulfillment_center', 2, 6, 0, 10, 20, '2026-01-23 12:40:36', '2026-02-04 11:13:00'),
(11, 4, 129, 'seller_warehouse', NULL, 130, 0, 10, 20, '2026-02-02 13:35:25', '2026-02-02 13:35:25');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seller_reinstatements`
--

CREATE TABLE `tbl_seller_reinstatements` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `reason` text DEFAULT NULL,
  `source` varchar(20) DEFAULT 'local' COMMENT 'local or core3',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seller_reviews`
--

CREATE TABLE `tbl_seller_reviews` (
  `review_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `cust_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `rating` tinyint(4) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `status` enum('active','hidden','flagged') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_seller_reviews`
--

INSERT INTO `tbl_seller_reviews` (`review_id`, `seller_id`, `cust_id`, `order_id`, `rating`, `comment`, `created_at`, `status`) VALUES
(1, 4, 74, 106, 5, 'fast shipping', '2026-01-30 20:54:51', 'active'),
(2, 4, 74, 108, 5, 'it fits to me', '2026-01-30 22:04:58', 'active'),
(3, 4, 74, 109, 5, 'nice', '2026-01-31 21:51:13', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seller_shipping_channels`
--

CREATE TABLE `tbl_seller_shipping_channels` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `channel_id` int(11) NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `custom_rate` decimal(10,2) DEFAULT NULL COMMENT 'Custom shipping rate, NULL uses default',
  `priority` int(11) NOT NULL DEFAULT 0 COMMENT 'Display priority, lower = higher priority',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_seller_shipping_channels`
--

INSERT INTO `tbl_seller_shipping_channels` (`id`, `seller_id`, `channel_id`, `is_enabled`, `custom_rate`, `priority`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 1, NULL, 0, '2026-01-23 05:35:44', '2026-01-23 06:51:13'),
(2, 4, 2, 1, NULL, 0, '2026-01-23 05:35:44', '2026-01-23 06:51:13'),
(3, 4, 3, 1, NULL, 0, '2026-01-23 05:35:44', '2026-01-23 06:51:13'),
(4, 4, 4, 1, NULL, 0, '2026-01-23 05:35:44', '2026-01-23 06:51:13'),
(5, 4, 5, 1, NULL, 0, '2026-01-23 05:35:44', '2026-01-23 06:51:13'),
(6, 4, 6, 1, NULL, 0, '2026-01-23 05:35:44', '2026-01-23 06:51:13'),
(7, 4, 7, 1, NULL, 0, '2026-01-23 05:35:44', '2026-01-23 06:51:13'),
(8, 4, 8, 1, NULL, 0, '2026-01-23 05:35:44', '2026-01-23 06:51:13'),
(9, 4, 9, 1, NULL, 0, '2026-01-23 05:35:44', '2026-01-23 06:51:13'),
(10, 4, 11, 1, NULL, 0, '2026-01-23 05:35:44', '2026-01-23 06:51:13');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seller_shipping_settings`
--

CREATE TABLE `tbl_seller_shipping_settings` (
  `setting_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `days_to_ship` int(11) NOT NULL DEFAULT 3 COMMENT 'Default days to ship orders',
  `extended_dts_enabled` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Allow extended DTS for certain products',
  `extended_dts_days` int(11) DEFAULT 7 COMMENT 'Extended DTS days if enabled',
  `auto_cancel_enabled` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Enable auto-cancellation for late shipments',
  `auto_cancel_days` int(11) NOT NULL DEFAULT 7 COMMENT 'Days after DTS deadline to auto-cancel',
  `grace_period_hours` int(11) NOT NULL DEFAULT 24 COMMENT 'Grace period in hours after deadline',
  `late_shipment_penalty_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `default_shipping_channel_id` int(11) DEFAULT NULL,
  `edt_metro_manila` int(11) DEFAULT 3 COMMENT 'EDT for Metro Manila in days',
  `edt_luzon` int(11) DEFAULT 5 COMMENT 'EDT for Luzon in days',
  `edt_visayas` int(11) DEFAULT 7 COMMENT 'EDT for Visayas in days',
  `edt_mindanao` int(11) DEFAULT 7 COMMENT 'EDT for Mindanao in days',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_seller_shipping_settings`
--

INSERT INTO `tbl_seller_shipping_settings` (`setting_id`, `seller_id`, `days_to_ship`, `extended_dts_enabled`, `extended_dts_days`, `auto_cancel_enabled`, `auto_cancel_days`, `grace_period_hours`, `late_shipment_penalty_enabled`, `default_shipping_channel_id`, `edt_metro_manila`, `edt_luzon`, `edt_visayas`, `edt_mindanao`, `created_at`, `updated_at`) VALUES
(1, 4, 3, 1, 7, 1, 7, 24, 0, NULL, 3, 5, 7, 7, '2026-01-23 05:35:31', '2026-01-23 12:24:12');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seller_suspensions`
--

CREATE TABLE `tbl_seller_suspensions` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `reason` text NOT NULL,
  `duration_days` int(11) DEFAULT -1 COMMENT '-1 means permanent',
  `end_date` datetime DEFAULT NULL,
  `source` varchar(20) DEFAULT 'local' COMMENT 'local or core3',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seller_terms`
--

CREATE TABLE `tbl_seller_terms` (
  `terms_id` int(11) NOT NULL,
  `version_number` varchar(50) NOT NULL COMMENT 'e.g., 1.0, 1.1, 2.0',
  `title` varchar(500) NOT NULL DEFAULT 'Seller Terms and Conditions',
  `content` longtext NOT NULL COMMENT 'HTML content from rich text editor',
  `is_published` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Only one version can be published at a time',
  `created_by` int(11) DEFAULT NULL COMMENT 'Admin user ID who created this version',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `published_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_seller_terms`
--

INSERT INTO `tbl_seller_terms` (`terms_id`, `version_number`, `title`, `content`, `is_published`, `created_by`, `created_at`, `updated_at`, `published_at`) VALUES
(1, '1.0', 'Seller Terms and Conditions', '<h2>Contract and Terms</h2>\r\n<p>By creating an account and listing products, you agree to the following Terms of Service, which constitute a binding contract between you and our platform.</p>\r\n\r\n<h3>1. Binding Contract</h3>\r\n<p>By creating a seller account and listing products, you acknowledge that you have read, understood, and agree to be bound by these Terms of Service. This agreement is legally binding and enforceable.</p>\r\n\r\n<h3>2. Nature of Contract</h3>\r\n<p><strong>Intermediary Platform:</strong> This platform acts as an intermediary marketplace connecting Buyers and Sellers. The contract for sale is directly between the Buyer and the Seller. The platform is not a party to the product sale transaction.</p>\r\n<p>The platform provides the infrastructure, tools, and services to facilitate transactions but does not take ownership of products or assume liability for seller-buyer agreements.</p>\r\n\r\n<h3>3. Commission & Fees</h3>\r\n<p><strong>Registration:</strong> Registration as a seller is FREE.</p>\r\n<p><strong>Transaction Fees:</strong> The platform charges the following fees depending on your seller type:</p>\r\n<ul>\r\n    <li><strong>Marketplace Sellers:</strong> Commission fees, service fees, and transaction fees apply per sale.</li>\r\n    <li><strong>Mall Sellers:</strong> Different fee structure applies based on seller tier and agreement.</li>\r\n</ul>\r\n<p>All applicable fees will be clearly displayed before you confirm a transaction. Fees are automatically deducted from your seller earnings.</p>\r\n\r\n<h3>4. Compliance</h3>\r\n<p><strong>Tax Compliance:</strong> You must comply with all Bureau of Internal Revenue (BIR) tax regulations applicable to your business type. This includes:</p>\r\n<ul>\r\n    <li>Providing accurate Taxpayer Identification Number (TIN)</li>\r\n    <li>Uploading valid BIR Certificate of Registration (CoR)</li>\r\n    <li>Maintaining proper tax documentation</li>\r\n    <li>Reporting income as required by law</li>\r\n</ul>\r\n<p><strong>Product Compliance:</strong> You must comply with all prohibited and restricted item policies. Selling prohibited items may result in immediate account termination and legal action.</p>\r\n<p><strong>Business Licenses:</strong> You are responsible for obtaining and maintaining all necessary business licenses, permits, and registrations required by local, state, and national authorities.</p>\r\n\r\n<h3>5. Account Termination</h3>\r\n<p>Violations of these terms may result in account suspension or termination, including but not limited to:</p>\r\n<ul>\r\n    <li><strong>Fraudulent Activity:</strong> Misrepresentation of products, fake reviews, price manipulation</li>\r\n    <li><strong>Prohibited Items:</strong> Listing or selling prohibited or restricted items</li>\r\n    <li><strong>Non-Compliance:</strong> Failure to maintain required business documentation or tax compliance</li>\r\n    <li><strong>Customer Complaints:</strong> Repeated violations of customer service standards</li>\r\n    <li><strong>Payment Issues:</strong> Chargebacks, refund abuse, or payment fraud</li>\r\n</ul>\r\n<p>The platform reserves the right to suspend or terminate accounts at its discretion to protect the marketplace integrity.</p>\r\n\r\n<h3>6. Seller Responsibilities</h3>\r\n<ul>\r\n    <li>Provide accurate product descriptions, images, and pricing</li>\r\n    <li>Fulfill orders promptly and professionally</li>\r\n    <li>Maintain adequate inventory levels</li>\r\n    <li>Respond to customer inquiries within 24-48 hours</li>\r\n    <li>Process returns and refunds according to stated policies</li>\r\n    <li>Maintain business information accuracy and update as needed</li>\r\n</ul>\r\n\r\n<h3>7. Intellectual Property</h3>\r\n<p>You represent and warrant that you have the right to sell all products listed and that your listings do not infringe on any intellectual property rights of third parties.</p>\r\n\r\n<h3>8. Privacy and Data Protection</h3>\r\n<p>Your use of the platform is subject to our Privacy Policy. You agree to handle customer data responsibly and in compliance with applicable data protection laws.</p>\r\n\r\n<h3>9. Dispute Resolution</h3>\r\n<p>Any disputes arising from these terms or your use of the platform shall be resolved through:</p>\r\n<ol>\r\n    <li>Good faith negotiation between parties</li>\r\n    <li>Mediation if negotiation fails</li>\r\n    <li>Arbitration or legal proceedings as a last resort</li>\r\n</ol>\r\n\r\n<h3>10. Modifications to Terms</h3>\r\n<p>The platform reserves the right to modify these terms at any time. Sellers will be notified of significant changes and continued use of the platform constitutes acceptance of modified terms.</p>\r\n\r\n<hr>\r\n<p><em>Last Updated: January 23, 2026</em></p>\r\n<p><em>Version: 1.0</em></p>', 1, NULL, '2026-01-23 13:13:23', '2026-01-23 13:13:23', '2026-01-23 13:13:23');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seller_warnings`
--

CREATE TABLE `tbl_seller_warnings` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `warning_message` text NOT NULL,
  `source` varchar(20) DEFAULT 'local' COMMENT 'local or core3',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_seller_warnings`
--

INSERT INTO `tbl_seller_warnings` (`id`, `seller_id`, `warning_message`, `source`, `created_at`) VALUES
(1, 12, 'This is a test warning', 'core3', '2026-02-02 09:41:30');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_service`
--

CREATE TABLE `tbl_service` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `photo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_service`
--

INSERT INTO `tbl_service` (`id`, `title`, `content`, `photo`) VALUES
(5, 'Easy Returns', 'Return any item before 15 days!', 'service-5.png'),
(6, 'Free Shipping', 'Enjoy free shipping through the Philippines.', 'service-6.png'),
(7, 'Fast Shipping', 'Items are shipped within 24 hours.', 'service-7.png'),
(8, 'Satisfaction Guarantee', 'We guarantee you with our quality satisfaction.', 'service-8.png'),
(9, 'Secure Checkout', 'Providing Secure Checkout Options for all', 'service-9.png'),
(10, 'Money Back Guarantee', 'Offer money back guarantee on our products', 'service-10.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_settings`
--

CREATE TABLE `tbl_settings` (
  `id` int(11) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `favicon` varchar(255) NOT NULL,
  `footer_about` text NOT NULL,
  `footer_copyright` text NOT NULL,
  `contact_address` text NOT NULL,
  `contact_email` varchar(100) NOT NULL,
  `contact_phone` varchar(50) NOT NULL,
  `contact_fax` varchar(50) NOT NULL,
  `contact_map_iframe` text NOT NULL,
  `receive_email` varchar(100) NOT NULL,
  `receive_email_subject` varchar(255) NOT NULL,
  `receive_email_thank_you_message` text NOT NULL,
  `forget_password_message` text NOT NULL,
  `total_recent_post_footer` int(10) NOT NULL,
  `total_popular_post_footer` int(10) NOT NULL,
  `total_recent_post_sidebar` int(11) NOT NULL,
  `total_popular_post_sidebar` int(11) NOT NULL,
  `total_featured_product_home` int(11) NOT NULL,
  `total_latest_product_home` int(11) NOT NULL,
  `total_popular_product_home` int(11) NOT NULL,
  `meta_title_home` text NOT NULL,
  `meta_keyword_home` text NOT NULL,
  `meta_description_home` text NOT NULL,
  `banner_login` varchar(100) NOT NULL,
  `banner_registration` varchar(100) NOT NULL,
  `banner_forget_password` varchar(100) NOT NULL,
  `banner_reset_password` varchar(100) NOT NULL,
  `banner_search` varchar(100) NOT NULL,
  `banner_cart` varchar(100) NOT NULL,
  `banner_checkout` varchar(100) NOT NULL,
  `banner_product_category` varchar(100) NOT NULL,
  `banner_blog` varchar(100) NOT NULL,
  `cta_title` varchar(255) NOT NULL,
  `cta_content` text NOT NULL,
  `cta_read_more_text` varchar(100) NOT NULL,
  `cta_read_more_url` varchar(255) NOT NULL,
  `cta_photo` varchar(100) NOT NULL,
  `featured_product_title` varchar(255) NOT NULL,
  `featured_product_subtitle` varchar(255) NOT NULL,
  `latest_product_title` varchar(255) NOT NULL,
  `latest_product_subtitle` varchar(255) NOT NULL,
  `popular_product_title` varchar(255) NOT NULL,
  `popular_product_subtitle` varchar(255) NOT NULL,
  `testimonial_title` varchar(255) NOT NULL,
  `testimonial_subtitle` varchar(255) NOT NULL,
  `testimonial_photo` varchar(100) NOT NULL,
  `blog_title` varchar(255) NOT NULL,
  `blog_subtitle` varchar(255) NOT NULL,
  `newsletter_text` text NOT NULL,
  `paypal_email` varchar(100) NOT NULL,
  `stripe_public_key` varchar(255) NOT NULL,
  `stripe_secret_key` varchar(255) NOT NULL,
  `bank_detail` text NOT NULL,
  `before_head` text NOT NULL,
  `after_body` text NOT NULL,
  `before_body` text NOT NULL,
  `home_service_on_off` int(11) NOT NULL,
  `home_welcome_on_off` int(11) NOT NULL,
  `home_featured_product_on_off` int(11) NOT NULL,
  `home_latest_product_on_off` int(11) NOT NULL,
  `home_popular_product_on_off` int(11) NOT NULL,
  `home_testimonial_on_off` int(11) NOT NULL,
  `home_blog_on_off` int(11) NOT NULL,
  `newsletter_on_off` int(11) NOT NULL,
  `ads_above_welcome_on_off` int(1) NOT NULL,
  `ads_above_featured_product_on_off` int(1) NOT NULL,
  `ads_above_latest_product_on_off` int(1) NOT NULL,
  `ads_above_popular_product_on_off` int(1) NOT NULL,
  `ads_above_testimonial_on_off` int(1) NOT NULL,
  `ads_category_sidebar_on_off` int(1) NOT NULL,
  `paypal_sandbox` tinyint(1) DEFAULT 1,
  `paymongo_secret` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_settings`
--

INSERT INTO `tbl_settings` (`id`, `logo`, `favicon`, `footer_about`, `footer_copyright`, `contact_address`, `contact_email`, `contact_phone`, `contact_fax`, `contact_map_iframe`, `receive_email`, `receive_email_subject`, `receive_email_thank_you_message`, `forget_password_message`, `total_recent_post_footer`, `total_popular_post_footer`, `total_recent_post_sidebar`, `total_popular_post_sidebar`, `total_featured_product_home`, `total_latest_product_home`, `total_popular_product_home`, `meta_title_home`, `meta_keyword_home`, `meta_description_home`, `banner_login`, `banner_registration`, `banner_forget_password`, `banner_reset_password`, `banner_search`, `banner_cart`, `banner_checkout`, `banner_product_category`, `banner_blog`, `cta_title`, `cta_content`, `cta_read_more_text`, `cta_read_more_url`, `cta_photo`, `featured_product_title`, `featured_product_subtitle`, `latest_product_title`, `latest_product_subtitle`, `popular_product_title`, `popular_product_subtitle`, `testimonial_title`, `testimonial_subtitle`, `testimonial_photo`, `blog_title`, `blog_subtitle`, `newsletter_text`, `paypal_email`, `stripe_public_key`, `stripe_secret_key`, `bank_detail`, `before_head`, `after_body`, `before_body`, `home_service_on_off`, `home_welcome_on_off`, `home_featured_product_on_off`, `home_latest_product_on_off`, `home_popular_product_on_off`, `home_testimonial_on_off`, `home_blog_on_off`, `newsletter_on_off`, `ads_above_welcome_on_off`, `ads_above_featured_product_on_off`, `ads_above_latest_product_on_off`, `ads_above_popular_product_on_off`, `ads_above_testimonial_on_off`, `ads_category_sidebar_on_off`, `paypal_sandbox`, `paymongo_secret`) VALUES
(1, 'logo.png', 'favicon.png', '<p>Lorem ipsum dolor sit amet, omnis signiferumque in mei, mei ex enim concludaturque. Senserit salutandi euripidis no per, modus maiestatis scribentur est an.Ãƒ?Ã‚Â Ea suas pertinax has.</p>\r\n', 'Copyright Â© 2026 - EcommerceCore2 - All Rights Reserved', 'Novaliches, Quezon City', 'yabaigaming@gmail.com', '+639212211352', '', '<div class=\"embed-map-responsive\"><div class=\"embed-map-container\"><iframe class=\"embed-map-frame\" frameborder=\"0\" scrolling=\"no\" marginheight=\"0\" marginwidth=\"0\" src=\"https://maps.google.com/maps?width=300&height=200&hl=en&q=Quezon%20cITY&t=&z=14&ie=UTF8&iwloc=B&output=embed\"></iframe><a href=\"https://cartoongames.io/channel/cartoon-network\" style=\"font-size:2px!important;color:gray!important;position:absolute;bottom:0;left:0;z-index:1;max-height:10px;overflow:hidden\">Cartoon Network Games</a><a href=\"https://map-embed.org\" style=\"font-size:2px!important;color:gray!important;position:absolute;bottom:0;left:0;z-index:1;max-height:10px;overflow:hidden\">google maps generator</a></div><style>.embed-map-responsive{position:relative;text-align:right;width:100%;height:0;padding-bottom:66.66666666666666%;}.embed-map-container{overflow:hidden;background:none!important;width:100%;height:100%;position:absolute;top:0;left:0;}.embed-map-frame{width:100%!important;height:100%!important;position:absolute;top:0;left:0;}</style></div>', 'support@ecommercecore2.com', 'Visitor Email Message from EcommerceCore2', 'Thank you for sending email. We will contact you shortly.', 'A confirmation link is sent to your email address. You will get the password reset information in there.', 4, 4, 5, 5, 10, 10, 10, 'EcommerceCore2', 'online fashion store, garments shop, online garments', 'ecommercecore2 capstone project', 'banner_login.jpg', 'banner_registration.jpg', 'banner_forget_password.jpg', 'banner_reset_password.jpg', 'banner_search.jpg', 'banner_cart.jpg', 'banner_checkout.jpg', 'banner_product_category.jpg', 'banner_blog.jpg', 'Welcome To Our Ecommerce Website', 'Lorem ipsum dolor sit amet, an labores explicari qui, eu nostrum copiosae argumentum has. Latine propriae quo no, unum ridens expetenda id sit, \r\nat usu eius eligendi singulis. Sea ocurreret principes ne. At nonumy aperiri pri, nam quodsi copiosae intellegebat et, ex deserunt euripidis usu. ', 'Read More', '#', 'cta.jpg', 'Featured Products', 'Our list on Top Featured Products', 'Latest Products', 'Our list of recently added products', 'Popular Products', 'Popular products based on customer\'s choice', 'Testimonials', 'See what our clients tell about us', 'testimonial.jpg', 'Latest Blog', 'See all our latest articles and news from below', 'Sign-up to our newsletter for latest promotions and discounts.', 'sb-u2kcp46738758@business.example.com', 'pk_test_0SwMWadgu8DwmEcPdUPRsZ7b', 'STRIPE_SECRET_KEY_REDACTED', 'Bank Name: HelloMoney Bank\r\nAccount Number:\r\nBranch Name: QC Branch\r\nCountry: Philippines', '', '<!--Start of Tawk.to Script-->\r\n<script type=\"text/javascript\">\r\nvar Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();\r\n(function(){\r\nvar s1=document.createElement(\"script\"),s0=document.getElementsByTagName(\"script\")[0];\r\ns1.async=true;\r\ns1.src=\'https://embed.tawk.to/68ea4b85b31f831950537f5d/1j79je0ek\';\r\ns1.charset=\'UTF-8\';\r\ns1.setAttribute(\'crossorigin\',\'*\');\r\ns0.parentNode.insertBefore(s1,s0);\r\n})();\r\n</script>\r\n<!--End of Tawk.to Script-->', '<div id=\"fb-root\"></div>\r\n<script>(function(d, s, id) {\r\n  var js, fjs = d.getElementsByTagName(s)[0];\r\n  if (d.getElementById(id)) return;\r\n  js = d.createElement(s); js.id = id;\r\n  js.src = \"//connect.facebook.net/en_US/sdk.js#xfbml=1&version=v2.10&appId=323620764400430\";\r\n  fjs.parentNode.insertBefore(js, fjs);\r\n}(document, \'script\', \'facebook-jssdk\'));</script>', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 'STRIPE_SECRET_KEY_REDACTED');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_shipping_channels`
--

CREATE TABLE `tbl_shipping_channels` (
  `channel_id` int(11) NOT NULL,
  `channel_name` varchar(100) NOT NULL,
  `channel_code` varchar(50) NOT NULL,
  `channel_logo` varchar(255) DEFAULT NULL,
  `channel_tracking_url` varchar(500) DEFAULT NULL COMMENT 'URL pattern for tracking, use {tracking_number} placeholder',
  `channel_description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_shipping_channels`
--

INSERT INTO `tbl_shipping_channels` (`channel_id`, `channel_name`, `channel_code`, `channel_logo`, `channel_tracking_url`, `channel_description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'J&T Express', 'jt_express', NULL, 'https://www.jtexpress.ph/track?billcode={tracking_number}', 'Fast and reliable delivery service across the Philippines', 1, '2026-01-22 01:58:00', '2026-01-22 01:58:00'),
(2, 'JRS Express', 'jrs_express', NULL, 'https://www.jrs-express.com/tracking?waybill={tracking_number}', 'Nationwide door-to-door delivery service', 1, '2026-01-22 01:58:00', '2026-01-22 01:58:00'),
(3, 'LBC Express', 'lbc_express', NULL, 'https://www.lbcexpress.com/track?tracking_no={tracking_number}', 'Trusted logistics and shipping company', 1, '2026-01-22 01:58:00', '2026-01-22 01:58:00'),
(4, 'Flash Express', 'flash_express', NULL, 'https://www.flashexpress.ph/fle/tracking?tracking={tracking_number}', 'Affordable and fast delivery solution', 1, '2026-01-22 01:58:00', '2026-01-22 01:58:00'),
(5, 'Ninja Van', 'ninja_van', NULL, 'https://www.ninjavan.co/en-ph/tracking?id={tracking_number}', 'Tech-enabled express logistics company', 1, '2026-01-22 01:58:00', '2026-01-22 01:58:00'),
(6, 'Grab Express', 'grab_express', NULL, 'https://www.grab.com/ph/express/', 'Same-day delivery service', 1, '2026-01-22 01:58:00', '2026-01-22 01:58:00'),
(7, 'Lalamove', 'lalamove', NULL, 'https://www.lalamove.com/', 'On-demand delivery for any item', 1, '2026-01-22 01:58:00', '2026-01-22 01:58:00'),
(8, '2GO Express', '2go_express', NULL, 'https://supplychain.2go.com.ph/tracking?waybill={tracking_number}', 'Sea and land cargo shipping', 1, '2026-01-22 01:58:00', '2026-01-22 01:58:00'),
(9, 'Entrego', 'entrego', NULL, 'https://www.entrego.com.ph/tracking?ref={tracking_number}', 'E-commerce logistics provider', 1, '2026-01-22 01:58:00', '2026-01-22 01:58:00'),
(10, 'Shopee Express', 'shopee_express', NULL, NULL, 'Shopee integrated shipping (for reference)', 0, '2026-01-22 01:58:00', '2026-01-22 01:58:00'),
(11, 'Seller Own Fleet', 'own_fleet', NULL, NULL, 'Seller manages their own delivery', 1, '2026-01-22 01:58:00', '2026-01-22 01:58:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_shipping_cost`
--

CREATE TABLE `tbl_shipping_cost` (
  `shipping_cost_id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `amount` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_shipping_cost`
--

INSERT INTO `tbl_shipping_cost` (`shipping_cost_id`, `country_id`, `amount`) VALUES
(1, 228, '11'),
(2, 167, '10'),
(3, 13, '8'),
(4, 230, '0'),
(5, 174, '0');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_shipping_cost_all`
--

CREATE TABLE `tbl_shipping_cost_all` (
  `sca_id` int(11) NOT NULL,
  `amount` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_shipping_cost_all`
--

INSERT INTO `tbl_shipping_cost_all` (`sca_id`, `amount`) VALUES
(1, '0');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_shop`
--

CREATE TABLE `tbl_shop` (
  `shop_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `shop_name` varchar(255) NOT NULL,
  `shop_slug` varchar(255) NOT NULL,
  `shop_description` text DEFAULT NULL,
  `shop_logo` varchar(255) DEFAULT NULL,
  `shop_banner` varchar(255) DEFAULT NULL,
  `shop_address` text DEFAULT NULL,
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
  `shop_status` int(1) NOT NULL DEFAULT 1 COMMENT '1=Open, 0=Closed',
  `business_hours` text DEFAULT NULL COMMENT 'JSON format for business hours',
  `return_policy` text DEFAULT NULL,
  `shipping_policy` text DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_shop`
--

INSERT INTO `tbl_shop` (`shop_id`, `seller_id`, `shop_name`, `shop_slug`, `shop_description`, `shop_logo`, `shop_banner`, `shop_address`, `shop_city`, `shop_state`, `shop_zip`, `shop_country`, `shop_phone`, `shop_email`, `shop_website`, `shop_facebook`, `shop_twitter`, `shop_instagram`, `shop_youtube`, `shop_status`, `business_hours`, `return_policy`, `shipping_policy`, `meta_title`, `meta_description`, `meta_keywords`, `created_at`, `updated_at`) VALUES
(8, 4, 'Men\'s Style', 'mens-style', 'Men\'s Style have anything for you', 'shop-logo-4.jpg', 'shop-banner-4.jpg', 'tondo', 'manila', 'metro manila', '543', 'Philippines', '09876533214', '', '', '', '', '', '', 1, '{\"monday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"tuesday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"wednesday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"thursday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"friday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"saturday\":{\"open\":\"10:00\",\"close\":\"16:00\",\"is_open\":true},\"sunday\":{\"open\":\"00:00\",\"close\":\"00:00\",\"is_open\":true}}', '', '', 'Men\'s Style - Men & More', 'Visit Men\'s Style for quality products and great deals. Men\'s Style have anything for you', 'men\'s style, men, style, anything, you, online shop, buy online, shop, store, products', '2025-10-12 16:30:45', '2026-01-23 14:21:42'),
(15, 3, 'Women\'s Shop', 'women-shop', 'Women\'s Shop will always be here for you to buy anything that you want', 'shop-logo-3.jpg', 'shop-banner-3.jpg', 'fairview', 'quezon city', 'metro manila', '3543', 'Philippines', '09876543210', 'womenshop@gmail.com', '', '', '', '', '', 1, '{\"monday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"tuesday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"wednesday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"thursday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"friday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"saturday\":{\"open\":\"10:00\",\"close\":\"16:00\",\"is_open\":true},\"sunday\":{\"open\":\"00:00\",\"close\":\"00:00\",\"is_open\":true}}', '', '', '', '', '', '2025-10-13 02:39:56', '2025-10-13 02:39:56'),
(16, 2, 'Kids\' Shop', 'kids-shop', 'Children will enjoy our products at Kids\' Shop', 'shop-logo-2.jpg', 'shop-banner-2.png', 'commonwealth', 'quezon city', 'metro manila', '6543', 'Philippines', '0987654321', 'kidshop@gmail.com', '', '', '', '', '', 1, '{\"monday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"tuesday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"wednesday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"thursday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"friday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"saturday\":{\"open\":\"10:00\",\"close\":\"16:00\",\"is_open\":true},\"sunday\":{\"open\":\"00:00\",\"close\":\"00:00\",\"is_open\":true}}', '', '', '', '', '', '2025-10-13 03:26:09', '2025-10-13 03:26:09'),
(17, 1, 'Electronic Shop', 'electronic-shop', 'Desktops, laptops, mobile phones, consoles etc. are available at our shop.', 'shop-logo-1.png', 'shop-banner-1.jpg', 'greenhills', 'mandaluyong', 'metro manila', '5463', 'Philippines', '09763487332', 'electronicshop@gmail.com', '', '', '', '', '', 1, '{\"monday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"tuesday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"wednesday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"thursday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"friday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"saturday\":{\"open\":\"10:00\",\"close\":\"16:00\",\"is_open\":true},\"sunday\":{\"open\":\"00:00\",\"close\":\"00:00\",\"is_open\":true}}', '', '', '', '', '', '2025-10-13 04:43:36', '2025-10-13 04:53:03'),
(18, 5, 'Health Shop', 'health-shop', 'At Health Shop, we believe that true health is a vibrant, feel-good stateâ€”not just the absence of illness. We\'re your curated guide to a healthier life, dedicated to cutting through the noise of the wellness world.\r\n\r\nWe meticulously source only the purest, most potent supplements, organic superfoods, and natural personal care products. Every item in our store is rigorously vetted for quality, efficacy, and ethical production. Because you deserve to know exactly what you\'re putting into your body.\r\n\r\nThink of us not just as a shop, but as your partner in wellness. Explore our resources, discover your new favorites, and empower your well-being, naturally.', 'shop-logo-5.jpg', 'shop-banner-5.jpg', 'monumento', 'caloocan city', 'metro manila', '8343', 'Philippines', '098341364265', 'healthshop@gmail.com', '', '', '', '', '', 1, '{\"monday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"tuesday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"wednesday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"thursday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"friday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"saturday\":{\"open\":\"10:00\",\"close\":\"16:00\",\"is_open\":true},\"sunday\":{\"open\":\"00:00\",\"close\":\"00:00\",\"is_open\":true}}', '', '', '', '', '', '2025-10-13 05:17:14', '2025-10-13 05:17:14'),
(19, 6, 'Asus Official Store', 'asus-official-store', 'Asus Official Store: Leading Electronics Vendor!\r\nIt goes without saying that ASUS is an already established tech giant in the realm of electronics, especially pertaining to computers, laptops and accessories associated with it. The Taiwan based phone hardware and electronics company has its headquarters in Beitou, Taipei, and ever since its founding in 1989, has grown to become one of the biggest competitors among their contemporaries spanning across the entire world. They strive towards a continuous improvement of their services to customers, keeping their demands in mind while successfully meeting them through developing newer trends based on the current market. In addition to being one of the best OEMs (Original equipment manufacturers) around, they are popularly known for providing some of most efficient motherboards, graphics cards, multimedia products, storages devices, and so on. That being said, it is no surprise to reveal that they do not intend on stopping their services anytime soon, striving towards bettering their products and reaching out to a wider group of customers.\r\n\r\nAsus Online: Your Ultimate PC Destination\r\nTaking your brand or business online is a sure way to reach out to a larger group of people. Thus, through a little online marketing, you have the ability to grow your businesses by a huge ratio. That is exactly what the Asus Online store aims to achieve. However, that is not all. The team behind the company also strive to maintain healthy relationships between themselves and their customers, in order to understand trends and demands, as well as striving towards meeting these requirements through various innovative solutions. The team also work hard towards understanding whatever issues their customers may be facing, solving them and providing quick solutions to whatever they may be. Thus, it is inevitable that Asus would choose to expand to ECommerceCore2 in order to offer even more of their reliable services and products to their Filipino customers.', 'shop-logo-6.jpg', 'shop-banner-6.jpg', 'bonifacio global city', 'makati', 'metro manila', '5434', 'Philippines', '1234567890', 'asus@gmail.com', '', '', '', '', '', 1, '{\"monday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"tuesday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"wednesday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"thursday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"friday\":{\"open\":\"09:00\",\"close\":\"18:00\",\"is_open\":true},\"saturday\":{\"open\":\"10:00\",\"close\":\"16:00\",\"is_open\":true},\"sunday\":{\"open\":\"00:00\",\"close\":\"00:00\",\"is_open\":true}}', '', '', '', '', '', '2025-10-14 04:16:42', '2025-10-14 04:16:42');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_shop_followers`
--

CREATE TABLE `tbl_shop_followers` (
  `follow_id` int(11) NOT NULL,
  `shop_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `cust_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_size`
--

CREATE TABLE `tbl_size` (
  `size_id` int(11) NOT NULL,
  `size_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_size`
--

INSERT INTO `tbl_size` (`size_id`, `size_name`) VALUES
(1, 'XS'),
(2, 'S'),
(3, 'M'),
(4, 'L'),
(5, 'XL'),
(6, 'XXL'),
(7, '3XL'),
(8, '31'),
(9, '32'),
(10, '33'),
(11, '34'),
(12, '35'),
(13, '36'),
(14, '37'),
(15, '38'),
(16, '39'),
(17, '40'),
(18, '41'),
(19, '42'),
(20, '43'),
(21, '44'),
(22, '45'),
(23, '46'),
(24, '47'),
(25, '48'),
(26, 'Free Size'),
(27, 'One Size for All'),
(28, '10'),
(29, '12 Months'),
(30, '2T'),
(31, '3T'),
(32, '4T'),
(33, '5T'),
(34, '6 Years'),
(35, '7 Years'),
(36, '8 Years'),
(37, '10 Years'),
(38, '12 Years'),
(39, '14 Years'),
(40, '256 GB'),
(41, '128 GB'),
(42, '14 Plus'),
(43, '16 Plus'),
(44, '18 Plus'),
(45, '20 Plus'),
(46, '22 Plus'),
(47, '24 Plus'),
(48, '512 GB 8GB'),
(49, '512 GB 16 GB');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_slider`
--

CREATE TABLE `tbl_slider` (
  `id` int(11) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `heading` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `button_text` varchar(255) NOT NULL,
  `button_url` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_slider`
--

INSERT INTO `tbl_slider` (`id`, `photo`, `heading`, `content`, `button_text`, `button_url`, `position`) VALUES
(1, 'slider-1.png', 'Welcome to Lumino Core 2', 'Shop Online for Latest Women Accessories', 'View Women Accessories', 'product-category.php?id=4&type=mid-category', 'Center'),
(2, 'slider-2.jpg', '50% Discount on All Products', ' MASSIVE 50% OFF SALE! \r\nDon\'t miss this incredible opportunity! Every single product on our site is now HALF PRICE. Limited time only - shop now and save big!', 'Read More', '#', 'Center'),
(3, 'slider-3.png', '24/7 Customer Support', '24/7 Customer Support\r\nAlways here when you need us - day or night!', 'Contact Us', 'contact.php', 'Center');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_social`
--

CREATE TABLE `tbl_social` (
  `social_id` int(11) NOT NULL,
  `social_name` varchar(30) NOT NULL,
  `social_url` varchar(255) NOT NULL,
  `social_icon` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_social`
--

INSERT INTO `tbl_social` (`social_id`, `social_name`, `social_url`, `social_icon`) VALUES
(1, 'Facebook', 'https://www.facebook.com/#', 'fa fa-facebook'),
(2, 'Twitter', 'https://www.twitter.com/#', 'fa fa-twitter'),
(3, 'LinkedIn', '', 'fa fa-linkedin'),
(4, 'Google Plus', '', 'fa fa-google-plus'),
(5, 'Pinterest', '', 'fa fa-pinterest'),
(6, 'YouTube', 'https://www.youtube.com/#', 'fa fa-youtube'),
(7, 'Instagram', 'https://www.instagram.com/#', 'fa fa-instagram'),
(8, 'Tumblr', '', 'fa fa-tumblr'),
(9, 'Flickr', '', 'fa fa-flickr'),
(10, 'Reddit', '', 'fa fa-reddit'),
(11, 'Snapchat', '', 'fa fa-snapchat'),
(12, 'WhatsApp', 'https://www.whatsapp.com/#', 'fa fa-whatsapp'),
(13, 'Quora', '', 'fa fa-quora'),
(14, 'StumbleUpon', '', 'fa fa-stumbleupon'),
(15, 'Delicious', '', 'fa fa-delicious'),
(16, 'Digg', '', 'fa fa-digg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_social_media_metrics`
--

CREATE TABLE `tbl_social_media_metrics` (
  `metric_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `platform` varchar(50) NOT NULL COMMENT 'Facebook, Instagram, Twitter, YouTube',
  `followers` int(11) DEFAULT 0,
  `engagement` int(11) DEFAULT 0,
  `reach` int(11) DEFAULT 0,
  `impressions` int(11) DEFAULT 0,
  `clicks` int(11) DEFAULT 0,
  `date` date NOT NULL,
  `source` varchar(20) NOT NULL DEFAULT 'manual' COMMENT 'manual, api',
  `api_account_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_social_media_metrics`
--

INSERT INTO `tbl_social_media_metrics` (`metric_id`, `seller_id`, `platform`, `followers`, `engagement`, `reach`, `impressions`, `clicks`, `date`, `source`, `api_account_id`, `created_at`, `updated_at`) VALUES
(3, 4, 'Facebook', 14, 22, 15, 21, 16, '2026-01-30', 'manual', NULL, '2026-01-30 12:57:34', '2026-01-30 12:57:34');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subscriber`
--

CREATE TABLE `tbl_subscriber` (
  `subs_id` int(11) NOT NULL,
  `subs_email` varchar(255) NOT NULL,
  `subs_date` varchar(100) NOT NULL,
  `subs_date_time` varchar(100) NOT NULL,
  `subs_hash` varchar(255) NOT NULL,
  `subs_active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_synced_customers`
--

CREATE TABLE `tbl_synced_customers` (
  `sync_id` int(11) NOT NULL,
  `source_core` varchar(10) NOT NULL DEFAULT 'core1',
  `source_id` int(11) NOT NULL COMMENT 'Customer ID from source core',
  `cust_name` varchar(255) DEFAULT '',
  `cust_email` varchar(255) DEFAULT '',
  `cust_phone` varchar(50) DEFAULT '',
  `cust_status` varchar(20) DEFAULT 'active',
  `cust_datetime` datetime DEFAULT NULL,
  `synced_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_synced_customers`
--

INSERT INTO `tbl_synced_customers` (`sync_id`, `source_core`, `source_id`, `cust_name`, `cust_email`, `cust_phone`, `cust_status`, `cust_datetime`, `synced_at`, `updated_at`) VALUES
(1, 'core1', 30, 'Hiroko Nishimura', 'nishimurahiroko873@gmail.com', '', 'active', '2026-02-02 13:32:06', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(2, 'core1', 29, 'hgjsf wefwggrgge', 'tye@gmail.com', '', 'active', '2026-02-02 13:30:43', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(3, 'core1', 28, 'Three Seth', 'sethxavierfrias07@gmail.com', '0930-607-9412', 'active', '2026-01-31 19:54:18', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(4, 'core1', 19, 'Hannah Marie', 'hannahmarie14@gmail.com', '09305894658', 'active', '2026-01-31 19:50:45', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(5, 'core1', 18, 'Seth Frias', 'friasseth494@gmail.com', '930-607-9446', 'active', '2026-01-31 18:31:36', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(6, 'core1', 17, 'Xavier Salgo', 'xaviersalgo31@gmail.com', '+63 930 607 9321', 'active', '2026-01-31 18:26:20', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(7, 'core1', 16, 'kael peter', 'khel54337@gmail.com', '09102210746', 'active', '2026-01-31 14:33:08', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(8, 'core1', 12, 'peter pan', 'petrasmichael06@gmail.com', '09102210746', 'active', '2026-01-31 05:41:26', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(9, 'core1', 11, 'juan delacruz', 'michaelpetras123@gmail.com', '09102210746', 'active', '2026-01-31 05:04:27', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(10, 'core1', 10, 'Jeje Mon', 'jejemon@gmail.com', '09076694453', 'active', '2025-09-12 16:14:29', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(11, 'core1', 9, 'Jejay coco', 'jejaycoco@gmail.com', '09076694321', 'active', '2025-09-12 08:19:17', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(12, 'core1', 7, 'Test User', 'test@example.com', '', 'active', '2025-09-12 08:07:51', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(13, 'core1', 6, 'Ronald Gerida', 'ronaldgereda@gmail.com', '09076694171', 'active', '2025-09-11 17:43:49', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(14, 'core1', 5, 'David Lee', 'david.lee@email.com', '+639123456793', 'active', '2025-09-11 08:11:14', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(15, 'core1', 4, 'Sarah Brown', 'sarah.brown@email.com', '+639123456792', 'active', '2025-09-11 08:11:14', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(16, 'core1', 3, 'Mike Wilson', 'mike.wilson@email.com', '+639123456791', 'active', '2025-09-11 08:11:14', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(17, 'core1', 2, 'Jane Smith', 'jane.smith@email.com', '+639123456790', 'active', '2025-09-11 08:11:14', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(18, 'core1', 1, 'John Doe', 'john.doe@email.com', '+639123456789', 'active', '2025-09-11 08:11:14', '2026-02-02 17:17:33', '2026-02-02 17:17:33');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_synced_orders`
--

CREATE TABLE `tbl_synced_orders` (
  `sync_id` int(11) NOT NULL,
  `source_core` varchar(10) NOT NULL DEFAULT 'core1',
  `source_id` int(11) NOT NULL COMMENT 'Order ID from source core',
  `customer_id` int(11) DEFAULT NULL,
  `customer_name` varchar(255) DEFAULT '',
  `paid_amount` decimal(12,2) DEFAULT 0.00,
  `order_status` varchar(50) DEFAULT 'pending',
  `payment_method` varchar(50) DEFAULT '',
  `order_date` datetime DEFAULT NULL,
  `synced_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_synced_orders`
--

INSERT INTO `tbl_synced_orders` (`sync_id`, `source_core`, `source_id`, `customer_id`, `customer_name`, `paid_amount`, `order_status`, `payment_method`, `order_date`, `synced_at`, `updated_at`) VALUES
(1, 'core1', 18, 10, 'Jeje Mon', 53049.00, 'pending', 'cod', '2026-01-07 13:16:35', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(2, 'core1', 17, 10, 'Jeje Mon', 16050.00, 'delivered', 'gcash', '2026-01-17 08:05:43', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(3, 'core1', 16, 10, 'Jeje Mon', 53049.00, 'processing', 'gcash', '2026-01-16 13:47:18', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(4, 'core1', 15, 10, 'Jeje Mon', 78040.00, 'delivered', 'gcash', '2026-01-23 15:32:52', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(5, 'core1', 14, 10, 'Jeje Mon', 8250.00, 'cancelled', 'cod', '2026-01-30 16:46:01', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(6, 'core1', 13, 9, 'Jejay coco', 53049.00, 'processing', 'gcash', '2026-01-30 19:46:44', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(7, 'core1', 12, 9, 'Jejay coco', 16050.00, 'processing', 'gcash', '2026-01-17 14:04:23', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(8, 'core1', 11, 9, 'Jejay coco', 16050.00, 'shipped', 'gcash', '2026-01-06 14:17:40', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(9, 'core1', 10, 9, 'Jejay coco', 250.00, 'cancelled', 'gcash', '2026-01-08 12:29:30', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(10, 'core1', 9, 9, 'Jejay coco', 8050.00, 'delivered', 'gcash', '2026-01-21 08:25:00', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(11, 'core1', 8, 9, 'Jejay coco', 53049.00, 'processing', 'gcash', '2026-01-27 16:56:21', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(12, 'core1', 7, 9, 'Jejay coco', 159047.00, 'pending', 'cod', '2026-01-03 09:13:23', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(13, 'core1', 6, 1, 'John Doe', 104246.00, 'cancelled', 'cod', '2026-01-13 18:50:46', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(14, 'core1', 5, 4, 'Sarah Brown', 73918.88, 'cancelled', 'card', '2026-01-23 14:34:32', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(15, 'core1', 4, 3, 'Mike Wilson', 1156.88, 'pending', 'card', '2026-01-12 11:35:06', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(16, 'core1', 3, 1, 'John Doe', 14558.88, 'processing', 'cod', '2026-01-04 17:13:10', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(17, 'core1', 2, 2, 'Jane Smith', 2276.88, 'shipped', 'gcash', '2026-01-09 12:26:46', '2026-02-02 17:17:33', '2026-02-02 17:17:33'),
(18, 'core1', 1, 1, 'John Doe', 59358.88, 'delivered', 'card', '2026-01-17 10:27:42', '2026-02-02 17:17:33', '2026-02-02 17:17:33');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_synced_products`
--

CREATE TABLE `tbl_synced_products` (
  `sync_id` int(11) NOT NULL,
  `source_core` varchar(10) NOT NULL DEFAULT 'core1',
  `source_id` int(11) NOT NULL COMMENT 'Product ID from source core',
  `p_name` varchar(255) NOT NULL,
  `p_old_price` decimal(12,2) DEFAULT 0.00,
  `p_current_price` decimal(12,2) DEFAULT 0.00,
  `p_qty` int(11) DEFAULT 0,
  `p_featured_photo` varchar(255) DEFAULT '',
  `p_description` text DEFAULT NULL,
  `p_status` varchar(20) DEFAULT 'published',
  `category_name` varchar(100) DEFAULT '',
  `seller_name` varchar(100) DEFAULT '',
  `synced_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_synced_products`
--

INSERT INTO `tbl_synced_products` (`sync_id`, `source_core`, `source_id`, `p_name`, `p_old_price`, `p_current_price`, `p_qty`, `p_featured_photo`, `p_description`, `p_status`, `category_name`, `seller_name`, `synced_at`, `updated_at`) VALUES
(1, 'core1', 45, 'Penshoppe Dress Code Textured Polo For Men (Midnight Navy/Off White) [Polo Shirt]', 10000.00, 899.00, 5, '', '', 'published', 'Fashion', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(2, 'core1', 44, 'Rich Boysz', 5500.00, 6000.00, 1000, '', 'Congressman\'s son.', 'published', 'Men\'s Clothing', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(3, 'core1', 43, 'Fertilizer Organic Mix', 899.00, 699.00, 80, '', 'Organic fertilizer perfect for all types of plants', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(4, 'core1', 42, 'Outdoor Planter Set', 3999.00, 3299.00, 25, '', 'Set of 3 weather-resistant planters in different sizes', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(5, 'core1', 41, 'Succulent Collection', 2299.00, 1899.00, 45, '', 'Set of 6 different succulent plants in decorative pots', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(6, 'core1', 39, 'Monstera Deliciosa Plant', 1599.00, 1299.00, 20, '', 'Beautiful large-leaf houseplant perfect for indoor decoration', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(7, 'core1', 38, 'Dog Leash & Collar Set', 999.00, 799.00, 60, '', 'Durable leash and collar set in various colors and sizes', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(8, 'core1', 37, 'Pet Carrier Bag', 2699.00, 2299.00, 30, '', 'Comfortable and secure pet carrier for travel', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(9, 'core1', 36, 'Cat Scratching Post', 2299.00, 1899.00, 25, '', 'Tall scratching post with multiple levels and hanging toys', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(10, 'core1', 35, 'Premium Dog Food 15kg', 3299.00, 2899.00, 40, '', 'High-quality dry dog food with real chicken and vegetables', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(11, 'core1', 34, 'Premium Notebook Set', 1599.00, 1299.00, 75, '', 'Set of 3 high-quality notebooks with different ruling', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(12, 'core1', 33, 'Study Planner 2024', 1199.00, 899.00, 100, '', 'Comprehensive study planner with goal tracking and schedules', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(13, 'core1', 32, 'Fiction Novel Bestsellers', 2199.00, 1799.00, 50, '', 'Set of 3 current bestselling fiction novels', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(14, 'core1', 31, 'Programming Books Bundle', 4999.00, 3999.00, 30, '', 'Collection of 5 essential programming books for developers', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(15, 'core1', 30, 'Makeup Brush Set', 2499.00, 1999.00, 80, '', 'Professional 12-piece makeup brush set with storage case', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(16, 'core1', 29, 'Anti-Aging Serum', 3999.00, 3299.00, 35, '', 'Powerful anti-aging serum with vitamin C and hyaluronic acid', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(17, 'core1', 28, 'Luxury Lipstick Collection', 3499.00, 2799.00, 60, '', 'Set of 5 premium lipsticks in trending colors', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(18, 'core1', 27, 'Korean Skincare Set', 6499.00, 4999.00, 40, '', 'Complete 10-step Korean skincare routine with premium ingredients', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(19, 'core1', 26, 'Basketball Official Size', 2999.00, 2499.00, 55, '', 'Official size and weight basketball for indoor and outdoor play', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(20, 'core1', 25, 'Resistance Bands Set', 1599.00, 1299.00, 100, '', 'Complete set of resistance bands for home workouts', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(21, 'core1', 24, 'Yoga Mat Premium', 2299.00, 1899.00, 70, '', 'Non-slip yoga mat with extra thickness for comfort', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(22, 'core1', 23, 'Adidas Ultraboost 23', 11499.00, 9999.00, 30, '', 'High-performance running shoes with Boost midsole technology', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(23, 'core1', 22, 'Nike Air Max 270', 8499.00, 7299.00, 45, '', 'Iconic Nike sneakers with Max Air unit and breathable mesh upper', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(24, 'core1', 21, 'Casual Sneakers', 3999.00, 3299.00, 80, '', 'Comfortable sneakers perfect for daily wear and light exercise', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(25, 'core1', 20, 'Leather Handbag', 6299.00, 4999.00, 25, '', 'Genuine leather handbag with multiple compartments', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(26, 'core1', 19, 'Summer Maxi Dress', 2499.00, 1999.00, 60, '', 'Flowy maxi dress perfect for summer occasions and beach trips', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(27, 'core1', 18, 'Silk Blouse - Elegant', 3499.00, 2799.00, 35, '', 'Luxurious silk blouse perfect for office or evening wear', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(28, 'core1', 17, 'Designer Denim Jacket', 4299.00, 3499.00, 50, '', 'Premium denim jacket with vintage wash and modern fit', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(29, 'core1', 16, 'iPad Pro 11-inch', 59990.00, 54990.00, 20, '', 'Powerful tablet with M4 chip and Apple Pencil Pro compatibility', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(30, 'core1', 15, 'Sony WH-1000XM5', 21990.00, 18990.00, 40, '', 'Premium noise-canceling wireless headphones with 30-hour battery', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(31, 'core1', 14, 'MacBook Air M3', 74990.00, 69990.00, 15, '', 'Ultra-thin laptop with Apple M3 chip, 13-inch Liquid Retina display', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(32, 'core1', 13, 'Samsung Galaxy S24 Ultra', 79990.00, 69990.00, 29, '', 'Flagship Android phone with S Pen, 200MP camera, and Galaxy AI features', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(33, 'core1', 12, 'iPhone 15 Pro Max', 89990.00, 79990.00, 25, '', 'Latest Apple iPhone with titanium design, 48MP camera system, and A17 Pro chip', 'published', '', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(34, 'core1', 11, 'Perfume bottle', 25.00, 100.00, 993, '', 'Magic bottle', 'published', 'Fashion', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(35, 'core1', 10, 'Air Jordan 1 Retro', 500.00, 8000.00, 18, '', 'Jordan is the Goat!', 'published', 'Sports', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(36, 'core1', 6, 'The Psychology of Money', 699.00, 599.00, 75, '', 'Bestselling book about financial psychology and decision making', 'published', 'Books', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(37, 'core1', 5, 'Summer Dress Collection', 2299.00, 1899.00, 30, '', 'Elegant summer dress perfect for any occasion', 'published', 'Women\'s Clothing', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(38, 'core1', 4, 'Premium Cotton T-Shirt', 1199.00, 899.00, 99, '', 'High-quality cotton t-shirt with modern fit', 'published', 'Men\'s Clothing', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(39, 'core1', 3, 'AirPods Pro 2nd Gen', 14999.00, 12999.00, 48, '', 'Active noise cancellation with spatial audio', 'published', 'Electronics', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(40, 'core1', 2, 'MacBook Air M2', 69999.00, 65999.00, 15, '', 'Thin and light laptop with M2 chip and all-day battery life', 'published', 'Laptops', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32'),
(41, 'core1', 1, 'iPhone 15 Pro', 55999.00, 52999.00, 17, '', 'Latest iPhone with advanced camera system and A17 Pro chip', 'published', 'Smartphones', '', '2026-02-02 17:17:32', '2026-02-02 17:17:32');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sync_status`
--

CREATE TABLE `tbl_sync_status` (
  `id` int(11) NOT NULL,
  `sync_type` varchar(50) NOT NULL COMMENT 'products, orders, customers',
  `source_core` varchar(10) NOT NULL DEFAULT 'core1',
  `last_sync` datetime DEFAULT NULL,
  `status` varchar(20) DEFAULT 'idle' COMMENT 'idle, running, success, error',
  `records_synced` int(11) DEFAULT 0,
  `total_records` int(11) DEFAULT 0,
  `error_message` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_sync_status`
--

INSERT INTO `tbl_sync_status` (`id`, `sync_type`, `source_core`, `last_sync`, `status`, `records_synced`, `total_records`, `error_message`, `created_at`, `updated_at`) VALUES
(1, 'products', 'core1', '2026-02-04 13:09:10', 'error', 0, 0, 'Failed to fetch products from core1', '2026-02-02 17:12:09', '2026-02-04 13:09:10'),
(2, 'orders', 'core1', '2026-02-09 15:57:35', 'error', 0, 0, 'Failed to fetch orders from core1', '2026-02-02 17:12:09', '2026-02-09 15:57:35'),
(3, 'customers', 'core1', '2026-02-04 13:09:54', 'error', 0, 0, 'Failed to fetch customers from core1', '2026-02-02 17:12:09', '2026-02-04 13:09:54');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_top_category`
--

CREATE TABLE `tbl_top_category` (
  `tcat_id` int(11) NOT NULL,
  `tcat_name` varchar(255) NOT NULL,
  `show_on_menu` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_top_category`
--

INSERT INTO `tbl_top_category` (`tcat_id`, `tcat_name`, `show_on_menu`) VALUES
(1, 'Men', 1),
(2, 'Women', 1),
(3, 'Kids', 1),
(4, 'Electronics', 1),
(5, 'Health and Household', 1),
(12, 'Sports & Travel', 1),
(13, 'Automotive & Motorcycles', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_twofa`
--

CREATE TABLE `tbl_twofa` (
  `id` int(11) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `user_type` enum('customer','seller') NOT NULL,
  `code` varchar(10) NOT NULL,
  `expires_at` int(11) NOT NULL,
  `used` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_twofa`
--

INSERT INTO `tbl_twofa` (`id`, `user_email`, `user_type`, `code`, `expires_at`, `used`, `created_at`) VALUES
(11, 'ertd@gmail.com', 'customer', '254967', 1767535980, 0, 1767535680),
(12, 'ertd@gmail.com', 'customer', '823950', 1767536147, 0, 1767535847),
(13, 'ertd@gmail.com', 'customer', '793717', 1767536359, 0, 1767536059),
(14, 'ertd@gmail.com', 'customer', '377213', 1767537510, 0, 1767537210),
(15, 'ertd@gmail.com', 'customer', '436637', 1767537511, 0, 1767537211);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id` int(10) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `role` varchar(30) NOT NULL,
  `status` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id`, `full_name`, `email`, `phone`, `password`, `photo`, `role`, `status`) VALUES
(1, 'ECommerceCore2 Administrator', 'yabaigaming@gmail.com', '639212211352', '$2y$12$ed/S4RD2Q/oVTgZF9EwjG.GLpIrQl5WCAgbbk40gnYt9zjntfffVm', 'user-1.png', 'Super Admin', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_video`
--

CREATE TABLE `tbl_video` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `iframe_code` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_video`
--

INSERT INTO `tbl_video` (`id`, `title`, `iframe_code`) VALUES
(1, 'Video 1', '<iframe width=\"560\" height=\"315\" src=\"https://www.youtube.com/embed/L3XAFSMdVWU\" frameborder=\"0\" allow=\"autoplay; encrypted-media\" allowfullscreen></iframe>'),
(2, 'Video 2', '<iframe width=\"560\" height=\"315\" src=\"https://www.youtube.com/embed/sinQ06YzbJI\" frameborder=\"0\" allow=\"autoplay; encrypted-media\" allowfullscreen></iframe>'),
(4, 'Video 3', '<iframe width=\"560\" height=\"315\" src=\"https://www.youtube.com/embed/ViZNgU-Yt-Y\" frameborder=\"0\" allow=\"autoplay; encrypted-media\" allowfullscreen></iframe>');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vouchers`
--

CREATE TABLE `tbl_vouchers` (
  `voucher_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `voucher_code` varchar(50) NOT NULL,
  `voucher_name` varchar(255) NOT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `discount_value` decimal(10,2) NOT NULL,
  `min_purchase` decimal(10,2) DEFAULT 0.00,
  `max_discount` decimal(10,2) DEFAULT NULL COMMENT 'Max discount cap for percentage type',
  `usage_limit` int(11) DEFAULT NULL COMMENT 'Total uses allowed, NULL = unlimited',
  `usage_limit_per_customer` int(11) DEFAULT 1 COMMENT 'Uses per customer',
  `used_count` int(11) DEFAULT 0,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `applies_to` enum('all_products','specific_products') DEFAULT 'all_products',
  `product_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Array of product IDs if specific_products' CHECK (json_valid(`product_ids`)),
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_vouchers`
--

INSERT INTO `tbl_vouchers` (`voucher_id`, `seller_id`, `voucher_code`, `voucher_name`, `discount_type`, `discount_value`, `min_purchase`, `max_discount`, `usage_limit`, `usage_limit_per_customer`, `used_count`, `start_date`, `end_date`, `applies_to`, `product_ids`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 4, 'MCBP5WLV', 'MCBP5WLV', 'percentage', 10.00, 100.00, 500.00, NULL, 999, 0, '2026-02-09 21:51:00', '2026-03-11 21:51:00', 'all_products', NULL, 1, '2026-02-09 13:53:41', '2026-02-09 13:53:41'),
(2, 4, 'WE7WMN2C', 'WE7WMN2C', 'percentage', 5.00, 50.00, 100.00, NULL, 999, 0, '2026-02-09 22:00:00', '2026-03-11 22:00:00', 'all_products', NULL, 1, '2026-02-09 14:01:07', '2026-02-09 14:01:07');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_voucher_redemptions`
--

CREATE TABLE `tbl_voucher_redemptions` (
  `id` int(11) NOT NULL,
  `voucher_id` int(11) NOT NULL,
  `cust_id` int(11) NOT NULL,
  `payment_id` bigint(20) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL,
  `redeemed_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_customer_analytics`
-- (See below for the actual view)
--
CREATE TABLE `v_customer_analytics` (
`cust_id` int(11)
,`cust_name` varchar(100)
,`cust_email` varchar(100)
,`first_purchase_date` date
,`last_purchase_date` date
,`total_spent` decimal(10,2)
,`order_count` int(11)
,`customer_age_days` int(8)
,`avg_order_value` decimal(14,6)
,`avg_days_between_orders` decimal(11,4)
);

-- --------------------------------------------------------

--
-- Structure for view `v_customer_analytics`
--
DROP TABLE IF EXISTS `v_customer_analytics`;

CREATE ALGORITHM=UNDEFINED DEFINER=`corelum1`@`localhost` SQL SECURITY DEFINER VIEW `v_customer_analytics`  AS SELECT `c`.`cust_id` AS `cust_id`, `c`.`cust_name` AS `cust_name`, `c`.`cust_email` AS `cust_email`, `c`.`first_purchase_date` AS `first_purchase_date`, `c`.`last_purchase_date` AS `last_purchase_date`, `c`.`total_spent` AS `total_spent`, `c`.`order_count` AS `order_count`, to_days(curdate()) - to_days(`c`.`first_purchase_date`) AS `customer_age_days`, CASE WHEN `c`.`order_count` > 0 THEN `c`.`total_spent`/ `c`.`order_count` ELSE 0 END AS `avg_order_value`, CASE WHEN `c`.`first_purchase_date` is not null AND `c`.`last_purchase_date` is not null THEN (to_days(`c`.`last_purchase_date`) - to_days(`c`.`first_purchase_date`)) / greatest(`c`.`order_count` - 1,1) ELSE NULL END AS `avg_days_between_orders` FROM `tbl_customer` AS `c` WHERE `c`.`cust_status` = 1 ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_abandoned_cart`
--
ALTER TABLE `tbl_abandoned_cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `session_id` (`session_id`),
  ADD KEY `abandoned_at` (`abandoned_at`);

--
-- Indexes for table `tbl_ai_chatbot_settings`
--
ALTER TABLE `tbl_ai_chatbot_settings`
  ADD PRIMARY KEY (`setting_id`),
  ADD UNIQUE KEY `unique_seller_settings` (`seller_id`),
  ADD KEY `idx_seller` (`seller_id`),
  ADD KEY `idx_enabled` (`enabled`);

--
-- Indexes for table `tbl_ai_conversation_logs`
--
ALTER TABLE `tbl_ai_conversation_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `idx_conversation` (`conversation_id`),
  ADD KEY `idx_message` (`message_id`),
  ADD KEY `idx_feedback` (`user_feedback`),
  ADD KEY `idx_escalated` (`escalated_to_human`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `tbl_ai_insights`
--
ALTER TABLE `tbl_ai_insights`
  ADD PRIMARY KEY (`insight_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `insight_type` (`insight_type`),
  ADD KEY `priority` (`priority`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `tbl_ai_knowledge_base`
--
ALTER TABLE `tbl_ai_knowledge_base`
  ADD PRIMARY KEY (`kb_id`),
  ADD KEY `idx_seller` (`seller_id`),
  ADD KEY `idx_content_type` (`content_type`),
  ADD KEY `idx_active` (`is_active`);
ALTER TABLE `tbl_ai_knowledge_base` ADD FULLTEXT KEY `ft_content` (`title`,`content`);

--
-- Indexes for table `tbl_api_integrations`
--
ALTER TABLE `tbl_api_integrations`
  ADD PRIMARY KEY (`integration_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `platform` (`platform`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `tbl_api_keys`
--
ALTER TABLE `tbl_api_keys`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key_hash` (`key_hash`),
  ADD KEY `idx_key_hash` (`key_hash`),
  ADD KEY `idx_active` (`is_active`);

--
-- Indexes for table `tbl_api_request_log`
--
ALTER TABLE `tbl_api_request_log`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `token_id` (`token_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `created_at` (`created_at`),
  ADD KEY `endpoint` (`endpoint`),
  ADD KEY `idx_api_log_rate_limit` (`token_id`,`created_at`);

--
-- Indexes for table `tbl_automation_rules`
--
ALTER TABLE `tbl_automation_rules`
  ADD PRIMARY KEY (`rule_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `is_active` (`is_active`);

--
-- Indexes for table `tbl_bridge_settings`
--
ALTER TABLE `tbl_bridge_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD KEY `idx_key` (`setting_key`);

--
-- Indexes for table `tbl_cache`
--
ALTER TABLE `tbl_cache`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cache_key` (`cache_key`),
  ADD KEY `idx_key` (`cache_key`),
  ADD KEY `idx_updated` (`updated_at`);

--
-- Indexes for table `tbl_color`
--
ALTER TABLE `tbl_color`
  ADD PRIMARY KEY (`color_id`);

--
-- Indexes for table `tbl_conversations`
--
ALTER TABLE `tbl_conversations`
  ADD PRIMARY KEY (`conversation_id`),
  ADD KEY `idx_customer` (`customer_id`),
  ADD KEY `idx_seller` (`seller_id`),
  ADD KEY `idx_last_message` (`last_message_at`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `tbl_country`
--
ALTER TABLE `tbl_country`
  ADD PRIMARY KEY (`country_id`);

--
-- Indexes for table `tbl_customer`
--
ALTER TABLE `tbl_customer`
  ADD PRIMARY KEY (`cust_id`),
  ADD KEY `idx_customer_first_purchase` (`first_purchase_date`),
  ADD KEY `idx_customer_last_purchase` (`last_purchase_date`),
  ADD KEY `idx_customer_total_spent` (`total_spent`);

--
-- Indexes for table `tbl_customer_message`
--
ALTER TABLE `tbl_customer_message`
  ADD PRIMARY KEY (`customer_message_id`);

--
-- Indexes for table `tbl_customer_satisfaction`
--
ALTER TABLE `tbl_customer_satisfaction`
  ADD PRIMARY KEY (`satisfaction_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `payment_id` (`payment_id`),
  ADD KEY `date` (`date`);

--
-- Indexes for table `tbl_customer_vouchers`
--
ALTER TABLE `tbl_customer_vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_claim` (`cust_id`,`voucher_id`),
  ADD KEY `idx_cust_id` (`cust_id`),
  ADD KEY `idx_voucher_id` (`voucher_id`);

--
-- Indexes for table `tbl_end_category`
--
ALTER TABLE `tbl_end_category`
  ADD PRIMARY KEY (`ecat_id`);

--
-- Indexes for table `tbl_faq`
--
ALTER TABLE `tbl_faq`
  ADD PRIMARY KEY (`faq_id`);

--
-- Indexes for table `tbl_fulfillment_center`
--
ALTER TABLE `tbl_fulfillment_center`
  ADD PRIMARY KEY (`center_id`);

--
-- Indexes for table `tbl_fulfillment_log`
--
ALTER TABLE `tbl_fulfillment_log`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `payment_id` (`payment_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `action` (`action`);

--
-- Indexes for table `tbl_fulfillment_shipment`
--
ALTER TABLE `tbl_fulfillment_shipment`
  ADD PRIMARY KEY (`shipment_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `fulfillment_center_id` (`fulfillment_center_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `tbl_fulfillment_shipment_item`
--
ALTER TABLE `tbl_fulfillment_shipment_item`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `shipment_id` (`shipment_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `tbl_language`
--
ALTER TABLE `tbl_language`
  ADD PRIMARY KEY (`lang_id`);

--
-- Indexes for table `tbl_marketing_costs`
--
ALTER TABLE `tbl_marketing_costs`
  ADD PRIMARY KEY (`cost_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `channel` (`channel`),
  ADD KEY `date` (`date`),
  ADD KEY `source` (`source`);

--
-- Indexes for table `tbl_messages`
--
ALTER TABLE `tbl_messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `idx_conversation` (`conversation_id`),
  ADD KEY `idx_sender` (`sender_type`,`sender_id`),
  ADD KEY `idx_is_read` (`is_read`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_conversation_unread` (`conversation_id`,`is_read`),
  ADD KEY `idx_ai_messages` (`is_ai_generated`,`created_at`);

--
-- Indexes for table `tbl_mid_category`
--
ALTER TABLE `tbl_mid_category`
  ADD PRIMARY KEY (`mcat_id`);

--
-- Indexes for table `tbl_notifications`
--
ALTER TABLE `tbl_notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `idx_user` (`user_type`,`user_id`),
  ADD KEY `idx_is_read` (`is_read`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `tbl_order`
--
ALTER TABLE `tbl_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_order_fulfillment`
--
ALTER TABLE `tbl_order_fulfillment`
  ADD PRIMARY KEY (`fulfillment_id`),
  ADD KEY `payment_id` (`payment_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `fulfillment_location` (`fulfillment_location`),
  ADD KEY `location_id` (`location_id`);

--
-- Indexes for table `tbl_order_shipping`
--
ALTER TABLE `tbl_order_shipping`
  ADD PRIMARY KEY (`shipping_id`),
  ADD KEY `payment_id` (`payment_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `shipping_channel_id` (`shipping_channel_id`),
  ADD KEY `fulfillment_status` (`fulfillment_status`),
  ADD KEY `awb_number` (`awb_number`);

--
-- Indexes for table `tbl_page`
--
ALTER TABLE `tbl_page`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_payment`
--
ALTER TABLE `tbl_payment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_payment_fulfillment` (`fulfillment_status`),
  ADD KEY `idx_payment_ship_by` (`ship_by_date`);

--
-- Indexes for table `tbl_photo`
--
ALTER TABLE `tbl_photo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_post`
--
ALTER TABLE `tbl_post`
  ADD PRIMARY KEY (`post_id`);

--
-- Indexes for table `tbl_product`
--
ALTER TABLE `tbl_product`
  ADD PRIMARY KEY (`p_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `idx_product_seller` (`seller_id`),
  ADD KEY `idx_barcode` (`p_barcode`),
  ADD KEY `idx_approval_status` (`approval_status`);

--
-- Indexes for table `tbl_product_color`
--
ALTER TABLE `tbl_product_color`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_product_photo`
--
ALTER TABLE `tbl_product_photo`
  ADD PRIMARY KEY (`pp_id`);

--
-- Indexes for table `tbl_product_size`
--
ALTER TABLE `tbl_product_size`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_quick_replies`
--
ALTER TABLE `tbl_quick_replies`
  ADD PRIMARY KEY (`reply_id`),
  ADD KEY `idx_seller` (`seller_id`),
  ADD KEY `idx_active` (`is_active`);

--
-- Indexes for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  ADD PRIMARY KEY (`rt_id`),
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_seller_id` (`seller_id`);

--
-- Indexes for table `tbl_rating_media`
--
ALTER TABLE `tbl_rating_media`
  ADD PRIMARY KEY (`media_id`),
  ADD KEY `idx_rating_id` (`rating_id`);

--
-- Indexes for table `tbl_return_refund_cancel`
--
ALTER TABLE `tbl_return_refund_cancel`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `payment_id` (`payment_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `request_type` (`request_type`),
  ADD KEY `request_status` (`request_status`);

--
-- Indexes for table `tbl_review_summaries`
--
ALTER TABLE `tbl_review_summaries`
  ADD PRIMARY KEY (`summary_id`),
  ADD UNIQUE KEY `unique_entity` (`entity_type`,`entity_id`),
  ADD KEY `idx_entity` (`entity_type`,`entity_id`);

--
-- Indexes for table `tbl_sales_forecast`
--
ALTER TABLE `tbl_sales_forecast`
  ADD PRIMARY KEY (`forecast_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `forecast_date` (`forecast_date`);

--
-- Indexes for table `tbl_seller`
--
ALTER TABLE `tbl_seller`
  ADD PRIMARY KEY (`seller_id`),
  ADD UNIQUE KEY `seller_email` (`seller_email`),
  ADD KEY `idx_seller_status` (`seller_status`),
  ADD KEY `idx_seller_email` (`seller_email`),
  ADD KEY `idx_archived` (`archived`),
  ADD KEY `idx_business_info_complete` (`business_info_complete`),
  ADD KEY `idx_bir_certificate_verified` (`bir_certificate_verified`),
  ADD KEY `idx_terms_version` (`terms_version`),
  ADD KEY `idx_seller_token` (`seller_token`),
  ADD KEY `idx_seller_customer` (`customer_id`);

--
-- Indexes for table `tbl_seller_api_tokens`
--
ALTER TABLE `tbl_seller_api_tokens`
  ADD PRIMARY KEY (`token_id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `status` (`status`),
  ADD KEY `token_prefix` (`token_prefix`);

--
-- Indexes for table `tbl_seller_complaints`
--
ALTER TABLE `tbl_seller_complaints`
  ADD PRIMARY KEY (`complaint_id`),
  ADD KEY `idx_customer_id` (`customer_id`),
  ADD KEY `idx_seller_id` (`seller_id`),
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_complaint_status` (`complaint_status`),
  ADD KEY `idx_complaint_type` (`complaint_type`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_status_date` (`complaint_status`,`created_at` DESC);

--
-- Indexes for table `tbl_seller_inventory`
--
ALTER TABLE `tbl_seller_inventory`
  ADD PRIMARY KEY (`inventory_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `location_type` (`location_type`),
  ADD KEY `location_id` (`location_id`);

--
-- Indexes for table `tbl_seller_reinstatements`
--
ALTER TABLE `tbl_seller_reinstatements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_seller_id` (`seller_id`);

--
-- Indexes for table `tbl_seller_reviews`
--
ALTER TABLE `tbl_seller_reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `idx_seller_id` (`seller_id`),
  ADD KEY `idx_cust_id` (`cust_id`),
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `tbl_seller_shipping_channels`
--
ALTER TABLE `tbl_seller_shipping_channels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seller_channel_unique` (`seller_id`,`channel_id`),
  ADD KEY `fk_seller_channel_channel` (`channel_id`);

--
-- Indexes for table `tbl_seller_shipping_settings`
--
ALTER TABLE `tbl_seller_shipping_settings`
  ADD PRIMARY KEY (`setting_id`),
  ADD UNIQUE KEY `seller_id` (`seller_id`),
  ADD KEY `fk_shipping_settings_channel` (`default_shipping_channel_id`);

--
-- Indexes for table `tbl_seller_suspensions`
--
ALTER TABLE `tbl_seller_suspensions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_seller_id` (`seller_id`),
  ADD KEY `idx_end_date` (`end_date`);

--
-- Indexes for table `tbl_seller_terms`
--
ALTER TABLE `tbl_seller_terms`
  ADD PRIMARY KEY (`terms_id`),
  ADD UNIQUE KEY `version_number` (`version_number`),
  ADD KEY `idx_is_published` (`is_published`),
  ADD KEY `idx_created_by` (`created_by`);

--
-- Indexes for table `tbl_seller_warnings`
--
ALTER TABLE `tbl_seller_warnings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_seller_id` (`seller_id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `tbl_service`
--
ALTER TABLE `tbl_service`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_settings`
--
ALTER TABLE `tbl_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_shipping_channels`
--
ALTER TABLE `tbl_shipping_channels`
  ADD PRIMARY KEY (`channel_id`),
  ADD UNIQUE KEY `channel_code` (`channel_code`);

--
-- Indexes for table `tbl_shipping_cost`
--
ALTER TABLE `tbl_shipping_cost`
  ADD PRIMARY KEY (`shipping_cost_id`);

--
-- Indexes for table `tbl_shipping_cost_all`
--
ALTER TABLE `tbl_shipping_cost_all`
  ADD PRIMARY KEY (`sca_id`);

--
-- Indexes for table `tbl_shop`
--
ALTER TABLE `tbl_shop`
  ADD PRIMARY KEY (`shop_id`),
  ADD UNIQUE KEY `shop_slug` (`shop_slug`),
  ADD KEY `seller_id` (`seller_id`);

--
-- Indexes for table `tbl_shop_followers`
--
ALTER TABLE `tbl_shop_followers`
  ADD PRIMARY KEY (`follow_id`),
  ADD UNIQUE KEY `unique_follow` (`shop_id`,`cust_id`),
  ADD KEY `idx_shop` (`shop_id`),
  ADD KEY `idx_seller` (`seller_id`),
  ADD KEY `idx_customer` (`cust_id`);

--
-- Indexes for table `tbl_size`
--
ALTER TABLE `tbl_size`
  ADD PRIMARY KEY (`size_id`);

--
-- Indexes for table `tbl_slider`
--
ALTER TABLE `tbl_slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_social`
--
ALTER TABLE `tbl_social`
  ADD PRIMARY KEY (`social_id`);

--
-- Indexes for table `tbl_social_media_metrics`
--
ALTER TABLE `tbl_social_media_metrics`
  ADD PRIMARY KEY (`metric_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `platform` (`platform`),
  ADD KEY `date` (`date`),
  ADD KEY `source` (`source`);

--
-- Indexes for table `tbl_subscriber`
--
ALTER TABLE `tbl_subscriber`
  ADD PRIMARY KEY (`subs_id`);

--
-- Indexes for table `tbl_synced_customers`
--
ALTER TABLE `tbl_synced_customers`
  ADD PRIMARY KEY (`sync_id`),
  ADD UNIQUE KEY `unique_source_customer` (`source_core`,`source_id`),
  ADD KEY `idx_source` (`source_core`),
  ADD KEY `idx_synced_at` (`synced_at`);

--
-- Indexes for table `tbl_synced_orders`
--
ALTER TABLE `tbl_synced_orders`
  ADD PRIMARY KEY (`sync_id`),
  ADD UNIQUE KEY `unique_source_order` (`source_core`,`source_id`),
  ADD KEY `idx_source` (`source_core`),
  ADD KEY `idx_order_status` (`order_status`),
  ADD KEY `idx_synced_at` (`synced_at`);

--
-- Indexes for table `tbl_synced_products`
--
ALTER TABLE `tbl_synced_products`
  ADD PRIMARY KEY (`sync_id`),
  ADD UNIQUE KEY `unique_source_product` (`source_core`,`source_id`),
  ADD KEY `idx_source` (`source_core`),
  ADD KEY `idx_synced_at` (`synced_at`);

--
-- Indexes for table `tbl_sync_status`
--
ALTER TABLE `tbl_sync_status`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_sync_type` (`sync_type`,`source_core`);

--
-- Indexes for table `tbl_top_category`
--
ALTER TABLE `tbl_top_category`
  ADD PRIMARY KEY (`tcat_id`);

--
-- Indexes for table `tbl_twofa`
--
ALTER TABLE `tbl_twofa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_email` (`user_email`),
  ADD KEY `user_type` (`user_type`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_video`
--
ALTER TABLE `tbl_video`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_vouchers`
--
ALTER TABLE `tbl_vouchers`
  ADD PRIMARY KEY (`voucher_id`),
  ADD UNIQUE KEY `unique_seller_code` (`seller_id`,`voucher_code`),
  ADD KEY `idx_seller_id` (`seller_id`),
  ADD KEY `idx_voucher_code` (`voucher_code`),
  ADD KEY `idx_is_active` (`is_active`),
  ADD KEY `idx_dates` (`start_date`,`end_date`);

--
-- Indexes for table `tbl_voucher_redemptions`
--
ALTER TABLE `tbl_voucher_redemptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_voucher_id` (`voucher_id`),
  ADD KEY `idx_cust_id` (`cust_id`),
  ADD KEY `idx_payment_id` (`payment_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_abandoned_cart`
--
ALTER TABLE `tbl_abandoned_cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `tbl_ai_chatbot_settings`
--
ALTER TABLE `tbl_ai_chatbot_settings`
  MODIFY `setting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tbl_ai_conversation_logs`
--
ALTER TABLE `tbl_ai_conversation_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_ai_insights`
--
ALTER TABLE `tbl_ai_insights`
  MODIFY `insight_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `tbl_ai_knowledge_base`
--
ALTER TABLE `tbl_ai_knowledge_base`
  MODIFY `kb_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_api_integrations`
--
ALTER TABLE `tbl_api_integrations`
  MODIFY `integration_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_api_keys`
--
ALTER TABLE `tbl_api_keys`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_api_request_log`
--
ALTER TABLE `tbl_api_request_log`
  MODIFY `log_id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_automation_rules`
--
ALTER TABLE `tbl_automation_rules`
  MODIFY `rule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_bridge_settings`
--
ALTER TABLE `tbl_bridge_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_cache`
--
ALTER TABLE `tbl_cache`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_color`
--
ALTER TABLE `tbl_color`
  MODIFY `color_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `tbl_conversations`
--
ALTER TABLE `tbl_conversations`
  MODIFY `conversation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_country`
--
ALTER TABLE `tbl_country`
  MODIFY `country_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=246;

--
-- AUTO_INCREMENT for table `tbl_customer`
--
ALTER TABLE `tbl_customer`
  MODIFY `cust_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `tbl_customer_message`
--
ALTER TABLE `tbl_customer_message`
  MODIFY `customer_message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tbl_customer_satisfaction`
--
ALTER TABLE `tbl_customer_satisfaction`
  MODIFY `satisfaction_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_customer_vouchers`
--
ALTER TABLE `tbl_customer_vouchers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_end_category`
--
ALTER TABLE `tbl_end_category`
  MODIFY `ecat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `tbl_faq`
--
ALTER TABLE `tbl_faq`
  MODIFY `faq_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_fulfillment_center`
--
ALTER TABLE `tbl_fulfillment_center`
  MODIFY `center_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_fulfillment_log`
--
ALTER TABLE `tbl_fulfillment_log`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_fulfillment_shipment`
--
ALTER TABLE `tbl_fulfillment_shipment`
  MODIFY `shipment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_fulfillment_shipment_item`
--
ALTER TABLE `tbl_fulfillment_shipment_item`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_language`
--
ALTER TABLE `tbl_language`
  MODIFY `lang_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=164;

--
-- AUTO_INCREMENT for table `tbl_marketing_costs`
--
ALTER TABLE `tbl_marketing_costs`
  MODIFY `cost_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_messages`
--
ALTER TABLE `tbl_messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=189;

--
-- AUTO_INCREMENT for table `tbl_mid_category`
--
ALTER TABLE `tbl_mid_category`
  MODIFY `mcat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tbl_notifications`
--
ALTER TABLE `tbl_notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=317;

--
-- AUTO_INCREMENT for table `tbl_order`
--
ALTER TABLE `tbl_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `tbl_order_fulfillment`
--
ALTER TABLE `tbl_order_fulfillment`
  MODIFY `fulfillment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_order_shipping`
--
ALTER TABLE `tbl_order_shipping`
  MODIFY `shipping_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_page`
--
ALTER TABLE `tbl_page`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_payment`
--
ALTER TABLE `tbl_payment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=213;

--
-- AUTO_INCREMENT for table `tbl_photo`
--
ALTER TABLE `tbl_photo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_post`
--
ALTER TABLE `tbl_post`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_product`
--
ALTER TABLE `tbl_product`
  MODIFY `p_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT for table `tbl_product_color`
--
ALTER TABLE `tbl_product_color`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=418;

--
-- AUTO_INCREMENT for table `tbl_product_photo`
--
ALTER TABLE `tbl_product_photo`
  MODIFY `pp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=179;

--
-- AUTO_INCREMENT for table `tbl_product_size`
--
ALTER TABLE `tbl_product_size`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=765;

--
-- AUTO_INCREMENT for table `tbl_quick_replies`
--
ALTER TABLE `tbl_quick_replies`
  MODIFY `reply_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  MODIFY `rt_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_rating_media`
--
ALTER TABLE `tbl_rating_media`
  MODIFY `media_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_return_refund_cancel`
--
ALTER TABLE `tbl_return_refund_cancel`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_review_summaries`
--
ALTER TABLE `tbl_review_summaries`
  MODIFY `summary_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_sales_forecast`
--
ALTER TABLE `tbl_sales_forecast`
  MODIFY `forecast_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_seller`
--
ALTER TABLE `tbl_seller`
  MODIFY `seller_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tbl_seller_api_tokens`
--
ALTER TABLE `tbl_seller_api_tokens`
  MODIFY `token_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_seller_complaints`
--
ALTER TABLE `tbl_seller_complaints`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_seller_inventory`
--
ALTER TABLE `tbl_seller_inventory`
  MODIFY `inventory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_seller_reinstatements`
--
ALTER TABLE `tbl_seller_reinstatements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_seller_reviews`
--
ALTER TABLE `tbl_seller_reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_seller_shipping_channels`
--
ALTER TABLE `tbl_seller_shipping_channels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_seller_shipping_settings`
--
ALTER TABLE `tbl_seller_shipping_settings`
  MODIFY `setting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_seller_suspensions`
--
ALTER TABLE `tbl_seller_suspensions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_seller_terms`
--
ALTER TABLE `tbl_seller_terms`
  MODIFY `terms_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_seller_warnings`
--
ALTER TABLE `tbl_seller_warnings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_service`
--
ALTER TABLE `tbl_service`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_settings`
--
ALTER TABLE `tbl_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_shipping_channels`
--
ALTER TABLE `tbl_shipping_channels`
  MODIFY `channel_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_shipping_cost`
--
ALTER TABLE `tbl_shipping_cost`
  MODIFY `shipping_cost_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_shipping_cost_all`
--
ALTER TABLE `tbl_shipping_cost_all`
  MODIFY `sca_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_shop`
--
ALTER TABLE `tbl_shop`
  MODIFY `shop_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_shop_followers`
--
ALTER TABLE `tbl_shop_followers`
  MODIFY `follow_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_size`
--
ALTER TABLE `tbl_size`
  MODIFY `size_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `tbl_slider`
--
ALTER TABLE `tbl_slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_social`
--
ALTER TABLE `tbl_social`
  MODIFY `social_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_social_media_metrics`
--
ALTER TABLE `tbl_social_media_metrics`
  MODIFY `metric_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_subscriber`
--
ALTER TABLE `tbl_subscriber`
  MODIFY `subs_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_synced_customers`
--
ALTER TABLE `tbl_synced_customers`
  MODIFY `sync_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_synced_orders`
--
ALTER TABLE `tbl_synced_orders`
  MODIFY `sync_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_synced_products`
--
ALTER TABLE `tbl_synced_products`
  MODIFY `sync_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `tbl_sync_status`
--
ALTER TABLE `tbl_sync_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tbl_top_category`
--
ALTER TABLE `tbl_top_category`
  MODIFY `tcat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_twofa`
--
ALTER TABLE `tbl_twofa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_video`
--
ALTER TABLE `tbl_video`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_vouchers`
--
ALTER TABLE `tbl_vouchers`
  MODIFY `voucher_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_voucher_redemptions`
--
ALTER TABLE `tbl_voucher_redemptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_abandoned_cart`
--
ALTER TABLE `tbl_abandoned_cart`
  ADD CONSTRAINT `fk_abandoned_cart_product` FOREIGN KEY (`product_id`) REFERENCES `tbl_product` (`p_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_abandoned_cart_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_ai_insights`
--
ALTER TABLE `tbl_ai_insights`
  ADD CONSTRAINT `fk_ai_insights_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_api_integrations`
--
ALTER TABLE `tbl_api_integrations`
  ADD CONSTRAINT `fk_api_integrations_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_api_request_log`
--
ALTER TABLE `tbl_api_request_log`
  ADD CONSTRAINT `fk_api_request_log_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_api_request_log_token` FOREIGN KEY (`token_id`) REFERENCES `tbl_seller_api_tokens` (`token_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_automation_rules`
--
ALTER TABLE `tbl_automation_rules`
  ADD CONSTRAINT `fk_automation_rules_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_customer_vouchers`
--
ALTER TABLE `tbl_customer_vouchers`
  ADD CONSTRAINT `tbl_customer_vouchers_ibfk_1` FOREIGN KEY (`cust_id`) REFERENCES `tbl_customer` (`cust_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_customer_vouchers_ibfk_2` FOREIGN KEY (`voucher_id`) REFERENCES `tbl_vouchers` (`voucher_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_fulfillment_shipment`
--
ALTER TABLE `tbl_fulfillment_shipment`
  ADD CONSTRAINT `fk_shipment_center` FOREIGN KEY (`fulfillment_center_id`) REFERENCES `tbl_fulfillment_center` (`center_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_shipment_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_fulfillment_shipment_item`
--
ALTER TABLE `tbl_fulfillment_shipment_item`
  ADD CONSTRAINT `fk_shipment_item_product` FOREIGN KEY (`product_id`) REFERENCES `tbl_product` (`p_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_shipment_item_shipment` FOREIGN KEY (`shipment_id`) REFERENCES `tbl_fulfillment_shipment` (`shipment_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_marketing_costs`
--
ALTER TABLE `tbl_marketing_costs`
  ADD CONSTRAINT `fk_marketing_costs_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_messages`
--
ALTER TABLE `tbl_messages`
  ADD CONSTRAINT `tbl_messages_ibfk_1` FOREIGN KEY (`conversation_id`) REFERENCES `tbl_conversations` (`conversation_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_order_fulfillment`
--
ALTER TABLE `tbl_order_fulfillment`
  ADD CONSTRAINT `fk_fulfillment_product` FOREIGN KEY (`product_id`) REFERENCES `tbl_product` (`p_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_rating_media`
--
ALTER TABLE `tbl_rating_media`
  ADD CONSTRAINT `fk_rating_media_rating` FOREIGN KEY (`rating_id`) REFERENCES `tbl_rating` (`rt_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_return_refund_cancel`
--
ALTER TABLE `tbl_return_refund_cancel`
  ADD CONSTRAINT `fk_rrc_product` FOREIGN KEY (`product_id`) REFERENCES `tbl_product` (`p_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rrc_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_sales_forecast`
--
ALTER TABLE `tbl_sales_forecast`
  ADD CONSTRAINT `fk_forecast_product` FOREIGN KEY (`product_id`) REFERENCES `tbl_product` (`p_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_forecast_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_seller`
--
ALTER TABLE `tbl_seller`
  ADD CONSTRAINT `fk_seller_customer` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customer` (`cust_id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_seller_api_tokens`
--
ALTER TABLE `tbl_seller_api_tokens`
  ADD CONSTRAINT `fk_seller_api_tokens_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_seller_inventory`
--
ALTER TABLE `tbl_seller_inventory`
  ADD CONSTRAINT `fk_inventory_product` FOREIGN KEY (`product_id`) REFERENCES `tbl_product` (`p_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_inventory_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_seller_shipping_channels`
--
ALTER TABLE `tbl_seller_shipping_channels`
  ADD CONSTRAINT `fk_seller_channel_channel` FOREIGN KEY (`channel_id`) REFERENCES `tbl_shipping_channels` (`channel_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_seller_channel_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_seller_shipping_settings`
--
ALTER TABLE `tbl_seller_shipping_settings`
  ADD CONSTRAINT `fk_shipping_settings_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_shop`
--
ALTER TABLE `tbl_shop`
  ADD CONSTRAINT `fk_shop_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_social_media_metrics`
--
ALTER TABLE `tbl_social_media_metrics`
  ADD CONSTRAINT `fk_social_media_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_vouchers`
--
ALTER TABLE `tbl_vouchers`
  ADD CONSTRAINT `tbl_vouchers_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller` (`seller_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_voucher_redemptions`
--
ALTER TABLE `tbl_voucher_redemptions`
  ADD CONSTRAINT `tbl_voucher_redemptions_ibfk_1` FOREIGN KEY (`voucher_id`) REFERENCES `tbl_vouchers` (`voucher_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_voucher_redemptions_ibfk_2` FOREIGN KEY (`cust_id`) REFERENCES `tbl_customer` (`cust_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
