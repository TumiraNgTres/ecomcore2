<?php
/**
 * AIChatbotManager - AI-Powered Chatbot with OpenAI Integration
 * 
 * Handles intelligent customer service responses using OpenAI GPT models
 * Supports context-aware conversations, product recommendations, and human escalation
 */
class AIChatbotManager {
    private $pdo;
    private $messageManager;
    
    // OpenAI API configuration
    private $apiKey;
    private $apiEndpoint = 'https://api.openai.com/v1/chat/completions';
    
    // Google Gemini API configuration
    private $geminiEndpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent';
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Set Message Manager instance
     */
    public function setMessageManager($messageManager) {
        $this->messageManager = $messageManager;
    }
    
    /**
     * Generate automatic AI response when customer sends message
     */
    public function generateAutoResponse($conversationId, $customerMessage) {
        try {
            // Get conversation details
            $conversation = $this->messageManager->getConversationDetails($conversationId);
            if (!$conversation) {
                error_log("AI: No conversation found for ID $conversationId");
                return false;
            }
            
            // Get AI settings for this seller
            $settings = $this->getAISettings($conversation['seller_id']);
            if (!$settings || !$settings['enabled']) {
                error_log("AI: Settings not enabled for seller " . $conversation['seller_id']);
                return false; // AI not enabled
            }
            
            // Check quick replies first (faster response)
            $quickReply = $this->checkQuickReplies($customerMessage, $conversation['seller_id']);
            if ($quickReply) {
                $messageId = $this->sendAIMessage($conversationId, $quickReply['reply_message'], 0, 1.0);
                // Notify customer
                $this->notifyCustomer($conversation['customer_id'], $conversationId);
                return $messageId;
            }
            
            // Check if API key exists before trying AI
            $apiKey = $this->getAvailableAPIKey($settings);
            if (!$apiKey) {
                error_log("AI: No API key available, skipping AI response");
                return false; // No API key, don't escalate, just skip
            }
            
            // Build context for AI
            $context = $this->buildContext($conversationId, $conversation);
            
            // Generate AI response
            $aiResponse = $this->callOpenAI($context, $customerMessage, $settings);
            
            if ($aiResponse && isset($aiResponse['confidence'])) {
                if ($aiResponse['confidence'] >= $settings['confidence_threshold']) {
                    // Send AI response
                    $messageId = $this->sendAIMessage(
                        $conversationId,
                        $aiResponse['content'],
                        1,
                        $aiResponse['confidence']
                    );
                    
                    // Log the AI interaction
                    $this->logAIResponse($conversationId, $messageId, $aiResponse, $settings);
                    
                    // Update monthly cost
                    $this->updateMonthlyCost($conversation['seller_id'], $aiResponse['cost']);
                    
                    // Send notification to customer about AI response
                    $this->notifyCustomer($conversation['customer_id'], $conversationId);
                    
                    return $messageId;
                } else {
                    // Confidence too low - DON'T escalate, just log and skip
                    error_log("AI: Confidence too low (" . $aiResponse['confidence'] . " < " . $settings['confidence_threshold'] . "), waiting for human response");
                    return false; // Let human seller respond manually
                }
            } else {
                // AI failed to respond - DON'T escalate, just skip
                error_log("AI: Failed to generate response, waiting for human response");
                return false;
            }
            
        } catch (Exception $e) {
            error_log("AI auto-response error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get available API key from settings or global
     */
    private function getAvailableAPIKey($settings) {
        $apiKey = $this->decryptAPIKey($settings['api_key_encrypted']);
        if (!$apiKey) {
            $globalSettings = $this->getGlobalSettings();
            $apiKey = $globalSettings ? $this->decryptAPIKey($globalSettings['api_key_encrypted']) : null;
        }
        return $apiKey;
    }
    
    /**
     * Generate AI suggestion for human-in-the-loop (doesn't auto-send)
     * Returns suggested reply text for the seller to review/edit/send
     */
    public function generateSuggestion($conversationId) {
        try {
            // Get conversation details
            $conversation = $this->messageManager->getConversationDetails($conversationId);
            if (!$conversation) {
                return ['success' => false, 'error' => 'Conversation not found'];
            }
            
            // Get AI settings for this seller
            $settings = $this->getAISettings($conversation['seller_id']);
            if (!$settings) {
                return ['success' => false, 'error' => 'AI not configured'];
            }
            
            // Check if API key exists
            $apiKey = $this->getAvailableAPIKey($settings);
            if (!$apiKey) {
                return ['success' => false, 'error' => 'No API key configured'];
            }
            
            // Get the last customer message
            $stmt = $this->pdo->prepare("
                SELECT message_content FROM tbl_messages 
                WHERE conversation_id = ? AND sender_type = 'customer'
                ORDER BY created_at DESC LIMIT 1
            ");
            $stmt->execute([$conversationId]);
            $lastMessage = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$lastMessage) {
                return ['success' => false, 'error' => 'No customer message found'];
            }
            
            // Build context for AI
            $context = $this->buildContext($conversationId, $conversation);
            
            // Generate AI response
            $aiResponse = $this->callOpenAI($context, $lastMessage['message_content'], $settings);
            
            // DEBUG: Log what we got from OpenAI
            error_log("AI generateSuggestion debug - aiResponse: " . print_r($aiResponse, true));
            
            if ($aiResponse && isset($aiResponse['content'])) {
                return [
                    'success' => true,
                    'suggestion' => $aiResponse['content'],
                    'confidence' => $aiResponse['confidence'] ?? 0.8,
                    'tokens_used' => $aiResponse['total_tokens'] ?? 0
                ];
            }
            
            // DEBUG: Log why we're failing
            if (!$aiResponse) {
                error_log("AI generateSuggestion debug - callOpenAI returned false");
            } else {
                error_log("AI generateSuggestion debug - aiResponse missing 'content' key. Keys: " . implode(', ', array_keys($aiResponse)));
            }
            
            return ['success' => false, 'error' => 'Failed to generate suggestion'];
            
        } catch (Exception $e) {
            error_log("AI suggestion error: " . $e->getMessage());
            return ['success' => false, 'error' => 'An error occurred'];
        }
    }
    
    /**
     * Notify customer of new message
     */
    private function notifyCustomer($customerId, $conversationId) {
        try {
            require_once(__DIR__ . '/NotificationManager.php');
            $notificationManager = new NotificationManager($this->pdo);
            $notificationManager->notifyNewMessage('customer', $customerId, 'AI Assistant', $conversationId);
        } catch (Exception $e) {
            error_log("Failed to send AI notification: " . $e->getMessage());
        }
    }
    
    /**
     * Get AI settings for seller (or global)
     * Merges seller settings with global settings - uses global API key if seller doesn't have one
     */
    private function getAISettings($sellerId) {
        try {
            // Get global settings first (as base)
            $stmt = $this->pdo->prepare("
                SELECT * FROM tbl_ai_chatbot_settings
                WHERE seller_id IS NULL
                LIMIT 1
            ");
            $stmt->execute();
            $globalSettings = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Check if global AI is enabled
            if (!$globalSettings || !$globalSettings['enabled']) {
                error_log("AI: Global settings disabled or not found");
                return false;
            }
            
            // Try seller-specific settings
            $stmt = $this->pdo->prepare("
                SELECT * FROM tbl_ai_chatbot_settings
                WHERE seller_id = ?
                LIMIT 1
            ");
            $stmt->execute([$sellerId]);
            $sellerSettings = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // If seller has settings, merge with global
            if ($sellerSettings) {
                // Seller can override personality, but use global API key if seller doesn't have one
                $settings = $sellerSettings;
                
                // Use global API key if seller doesn't have their own
                if (empty($settings['api_key_encrypted']) && !empty($globalSettings['api_key_encrypted'])) {
                    $settings['api_key_encrypted'] = $globalSettings['api_key_encrypted'];
                    error_log("AI Settings: Using global API key for seller $sellerId");
                }
                
                // CRITICAL FIX: Use global ai_provider if seller doesn't have it set
                if (empty($settings['ai_provider']) && !empty($globalSettings['ai_provider'])) {
                    error_log("AI Settings: Seller ai_provider is empty ('" . ($settings['ai_provider'] ?? 'NULL') . "'), inheriting global: " . $globalSettings['ai_provider']);
                    $settings['ai_provider'] = $globalSettings['ai_provider'];
                } else {
                    error_log("AI Settings: Seller ai_provider already set to: " . ($settings['ai_provider'] ?? 'NULL'));
                }
                
                error_log("AI Settings: Final ai_provider for seller $sellerId: " . ($settings['ai_provider'] ?? 'NULL'));
                
                // If seller AI is disabled, don't respond
                if (!$settings['enabled']) {
                    return false;
                }
            } else {
                // No seller settings, use global entirely
                $settings = $globalSettings;
            }
            
            // Check monthly cost limit
            if ($settings['current_month_cost'] >= $settings['monthly_cost_limit']) {
                error_log("AI monthly cost limit reached for seller " . $sellerId);
                return false;
            }
            
            return $settings;
        } catch (PDOException $e) {
            error_log("Get AI settings error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Check for quick reply matches
     * Prioritizes longer/more specific keyword matches
     */
    private function checkQuickReplies($message, $sellerId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT * FROM tbl_quick_replies
                WHERE (seller_id = ? OR seller_id IS NULL) AND is_active = 1
                ORDER BY seller_id DESC
            ");
            $stmt->execute([$sellerId]);
            $replies = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $messageLower = strtolower($message);
            $bestMatch = null;
            $longestKeywordLength = 0;
            
            foreach ($replies as $reply) {
                // Try to parse as JSON first, then fallback to comma-separated
                $triggerStr = $reply['trigger_keywords'];
                $keywords = json_decode($triggerStr, true);
                
                if (!is_array($keywords)) {
                    // Fallback: split by comma and trim
                    $keywords = array_map('trim', explode(',', $triggerStr));
                }
                
                if (!is_array($keywords) || empty($keywords)) continue;
                
                foreach ($keywords as $keyword) {
                    if (empty($keyword)) continue;
                    
                    // Use word boundaries to prevent false positives
                    $pattern = '/\b' . preg_quote(strtolower($keyword), '/') . '\b/i';
                    if (preg_match($pattern, $messageLower)) {
                        $keywordLength = strlen($keyword);
                        
                        // If this keyword is longer than our current best match, keep it
                        if ($keywordLength > $longestKeywordLength) {
                            $longestKeywordLength = $keywordLength;
                            $bestMatch = $reply;
                        }
                    }
                }
            }
            
            if ($bestMatch) {
                // Update usage count
                $updateStmt = $this->pdo->prepare("
                    UPDATE tbl_quick_replies SET usage_count = usage_count + 1
                    WHERE reply_id = ?
                ");
                $updateStmt->execute([$bestMatch['reply_id']]);
                
                error_log("AI: Matched quick reply category '{$bestMatch['category']}' (Best match: $longestKeywordLength chars)");
                return $bestMatch;
            }
            
            return null;
        } catch (PDOException $e) {
            error_log("AI checkQuickReplies error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Build conversation context for AI
     */
    private function buildContext($conversationId, $conversation) {
        $context = [];
        
        // Get conversation history (last 10 messages)
        $stmt = $this->pdo->prepare("
            SELECT sender_type, message_content, created_at
            FROM tbl_messages
            WHERE conversation_id = ?
            ORDER BY created_at DESC
            LIMIT 10
        ");
        $stmt->execute([$conversationId]);
        $messages = array_reverse($stmt->fetchAll(PDO::FETCH_ASSOC));
        
        foreach ($messages as $msg) {
            $role = ($msg['sender_type'] === 'customer') ? 'user' : 'assistant';
            $context[] = [
                'role' => $role,
                'content' => $msg['message_content']
            ];
        }
        
        // Get product knowledge if available
        $productKnowledge = $this->getProductKnowledge($conversation['seller_id']);
        
        // Get shop policies/FAQs
        $knowledgeBase = $this->getKnowledgeBase($conversation['seller_id']);
        
        return [
            'history' => $context,
            'products' => $productKnowledge,
            'knowledge' => $knowledgeBase,
            'customer_name' => $conversation['customer_name'],
            'seller_name' => $conversation['seller_name']
        ];
    }
    
    /**
     * Get product knowledge for context
     */
    private function getProductKnowledge($sellerId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p_name, p_description, p_current_price, p_qty
                FROM tbl_product
                WHERE seller_id = ? AND p_is_active = 1
                LIMIT 20
            ");
            $stmt->execute([$sellerId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Get knowledge base entries
     */
    private function getKnowledgeBase($sellerId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT title, content, content_type
                FROM tbl_ai_knowledge_base
                WHERE (seller_id = ? OR seller_id IS NULL) AND is_active = 1
                ORDER BY seller_id DESC
                LIMIT 10
            ");
            $stmt->execute([$sellerId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Call OpenAI API to generate response
     */
    private function callOpenAI($context, $customerMessage, $settings) {
        // Route to appropriate AI provider
        $provider = $settings['ai_provider'] ?? 'openai';
        
        error_log("====== callOpenAI called ======");
        error_log("Provider from settings: " . $provider);
        error_log("Settings keys: " . implode(", ", array_keys($settings)));
        
        if ($provider === 'gemini') {
            error_log("Routing to callGemini...");
            return $this->callGemini($context, $customerMessage, $settings);
        }
        
        error_log("Continuing with OpenAI...");
        
        // Decrypt API key
        $apiKey = $this->decryptAPIKey($settings['api_key_encrypted']);
        if (!$apiKey) {
            // Use global API key if seller doesn't have one
            $globalSettings = $this->getGlobalSettings();
            $apiKey = $globalSettings ? $this->decryptAPIKey($globalSettings['api_key_encrypted']) : null;
        }
        
        if (!$apiKey) {
            error_log("No OpenAI API key available");
            return false;
        }
        
        // Build system prompt
        $systemPrompt = $settings['system_prompt'] ?: "You are a helpful customer service assistant for an e-commerce store.";
        
        // Add shop context to system prompt
        if (!empty($context['knowledge'])) {
            $systemPrompt .= "\n\nShop Information:\n";
            foreach ($context['knowledge'] as $kb) {
                $systemPrompt .= "- " . $kb['title'] . ": " . substr($kb['content'], 0, 200) . "\n";
            }
        }
        
        // Add product context
        if (!empty($context['products'])) {
            $systemPrompt .= "\n\nAvailable Products:\n";
            foreach (array_slice($context['products'], 0, 5) as $product) {
                $systemPrompt .= "- " . $product['p_name'] . " (₱" . $product['p_current_price'] . ")\n";
            }
        }
        
        // Build messages array
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt]
        ];
        
        // Add conversation history
        foreach ($context['history'] as $msg) {
            $messages[] = $msg;
        }
        
        // Prepare API request
        $requestData = [
            'model' => $settings['ai_model'],
            'messages' => $messages,
            'temperature' => (float)$settings['temperature'],
            'max_tokens' => (int)$settings['max_tokens']
        ];
        
        // Make API call
        $startTime = microtime(true);
        $ch = curl_init($this->apiEndpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $responseTime = (microtime(true) - $startTime) * 1000; // ms
        $curlError = curl_error($ch);
        curl_close($ch);
        
        // Check for cURL errors
        if ($response === false) {
            error_log("OpenAI API cURL error: " . $curlError);
            return false;
        }
        
        if ($httpCode !== 200) {
            error_log("OpenAI API error: " . $response);
            return false;
        }
        
        $responseData = json_decode($response, true);
        
        if (!isset($responseData['choices'][0]['message']['content'])) {
            error_log("Invalid OpenAI response format");
            return false;
        }
        
        // Calculate cost (approximate based on GPT-3.5-turbo pricing)
        $promptTokens = $responseData['usage']['prompt_tokens'] ?? 0;
        $completionTokens = $responseData['usage']['completion_tokens'] ?? 0;
        $cost = ($promptTokens * 0.0000015) + ($completionTokens * 0.000002); // USD
        
        return [
            'content' => $responseData['choices'][0]['message']['content'],
            'confidence' => 0.85, // Could implement actual confidence scoring
            'model' => $responseData['model'],
            'prompt_tokens' => $promptTokens,
            'completion_tokens' => $completionTokens,
            'total_tokens' => $responseData['usage']['total_tokens'] ?? 0,
            'cost' => $cost,
            'response_time_ms' => round($responseTime)
        ];
    }

    /**
     * Call Google Gemini API to generate response
     */
    private function callGemini($context, $customerMessage, $settings) {
        error_log("====== callGemini START ======");
        error_log("Settings received: " . print_r($settings, true));
        
        // Gemini API keys are plain text (AIza...), not encrypted like OpenAI keys
        // So we use the key directly from settings
        $apiKey = $settings['api_key_encrypted'] ?? null;
        error_log("API Key from settings: " . substr($apiKey ?? 'NULL', 0, 20) . "...");
        
        if (!$apiKey) {
            // Use global API key if seller doesn't have one
            error_log("No seller API key, fetching global settings...");
            $globalSettings = $this->getGlobalSettings();
            error_log("Global settings: " . print_r($globalSettings, true));
            $apiKey = $globalSettings['api_key_encrypted'] ?? null;
            error_log("API Key from global: " . substr($apiKey ?? 'NULL', 0, 20) . "...");
        }
        
        if (!$apiKey) {
            error_log("ERROR: No Gemini API key available");
            return false;
        }
        
        error_log("API Key validated, length: " . strlen($apiKey));

        
        // Build system prompt
        $systemPrompt = $settings['system_prompt'] ?: "You are a helpful customer service assistant for an e-commerce store.";
        
        // Add shop context to system prompt
        if (!empty($context['knowledge'])) {
            $systemPrompt .= "\n\nShop Information:\n";
            foreach ($context['knowledge'] as $kb) {
                $systemPrompt .= "- " . $kb['title'] . ": " . substr($kb['content'], 0, 200) . "\n";
            }
        }
        
        // Add product context
        if (!empty($context['products'])) {
            $systemPrompt .= "\n\nAvailable Products:\n";
            foreach (array_slice($context['products'], 0, 5) as $product) {
                $systemPrompt .= "- " . $product['p_name'] . " (₱" . $product['p_current_price'] . ")\n";
            }
        }
        
        // Build conversation history text
        $conversationText = $systemPrompt . "\n\n";
        foreach ($context['history'] as $msg) {
            $role = $msg['role'] === 'user' ? 'Customer' : 'Assistant';
            $conversationText .= "$role: " . $msg['content'] . "\n";
        }
        
        // Prepare Gemini API request
        $requestData = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $conversationText]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => (float)$settings['temperature'],
                'maxOutputTokens' => (int)$settings['max_tokens']
            ]
        ];
        
        // Make API call
        $startTime = microtime(true);
        
        // Build URL with dynamic model from settings
        $model = $settings['ai_model'] ?? 'gemini-pro';
        
        // Use v1beta API as confirmed by ListModels
        $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent';
        $url = $baseUrl . '?key=' . $apiKey;
        
        error_log("Gemini API URL: " . $baseUrl);
        error_log("Gemini Model: " . $model);
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $responseTime = (microtime(true) - $startTime) * 1000; // ms
        $curlError = curl_error($ch);
        curl_close($ch);
        
        // Check for cURL errors
        if ($response === false) {
            error_log("Gemini API cURL error: " . $curlError);
            return false;
        }
        
        if ($httpCode !== 200) {
            error_log("Gemini API error (HTTP $httpCode): " . $response);
            error_log("Request URL: " . $this->geminiEndpoint);
            error_log("Request data: " . json_encode($requestData));
            return false;
        }
        
        error_log("Gemini API success! Response length: " . strlen($response));
        error_log("Response preview: " . substr($response, 0, 200));

        
        $responseData = json_decode($response, true);
        
        // Check if response was blocked or filtered
        if (isset($responseData['promptFeedback']['blockReason'])) {
            error_log("Gemini content blocked: " . $responseData['promptFeedback']['blockReason']);
            return false;
        }
        
        // Check if candidate exists and has content
        if (!isset($responseData['candidates'][0])) {
            error_log("Gemini: No candidates in response");
            return false;
        }
        
        $candidate = $responseData['candidates'][0];
        
        // Check for finish reason (SAFETY, etc.)
        if (isset($candidate['finishReason']) && $candidate['finishReason'] !== 'STOP') {
            error_log("Gemini finish reason: " . $candidate['finishReason']);
            // Continue anyway, might still have partial content
        }
        
        if (!isset($candidate['content']['parts'][0]['text'])) {
            error_log("Invalid Gemini response format: " . print_r($responseData, true));
            return false;
        }
        
        $content = $candidate['content']['parts'][0]['text'];
        
        // Gemini doesn't provide token counts in the same way, estimate them
        $promptTokens = str_word_count($conversationText) * 1.3; // rough estimate
        $completionTokens = str_word_count($content) * 1.3; // rough estimate
        
        return [
            'content' => $content,
            'confidence' => 0.85,
            'model' => 'gemini-pro',
            'prompt_tokens' => (int)$promptTokens,
            'completion_tokens' => (int)$completionTokens,
            'total_tokens' => (int)($promptTokens + $completionTokens),
            'cost' => 0, // Gemini free tier
            'response_time_ms' => round($responseTime)
        ];
    }
    
    /**
     * Send AI-generated message
     */
    private function sendAIMessage($conversationId, $content, $isAIGenerated = 1, $confidence = null) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO tbl_messages
                (conversation_id, sender_type, sender_id, message_content, is_ai_generated, ai_confidence)
                VALUES (?, 'ai_bot', NULL, ?, ?, ?)
            ");
            $stmt->execute([$conversationId, $content, $isAIGenerated, $confidence]);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Send AI message error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Log AI response for analytics and improvement
     */
    private function logAIResponse($conversationId, $messageId, $aiResponse, $settings) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO tbl_ai_conversation_logs
                (conversation_id, message_id, ai_model_used, prompt_tokens, completion_tokens, 
                 total_tokens, estimated_cost_usd, confidence_score, response_time_ms)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $conversationId,
                $messageId,
                $aiResponse['model'],
                $aiResponse['prompt_tokens'],
                $aiResponse['completion_tokens'],
                $aiResponse['total_tokens'],
                $aiResponse['cost'],
                $aiResponse['confidence'],
                $aiResponse['response_time_ms']
            ]);
        } catch (PDOException $e) {
            error_log("Log AI response error: " . $e->getMessage());
        }
    }
    
    /**
     * Update monthly cost for seller
     */
    private function updateMonthlyCost($sellerId, $cost) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE tbl_ai_chatbot_settings
                SET current_month_cost = current_month_cost + ?
                WHERE seller_id = ? OR (seller_id IS NULL AND ? IS NULL)
            ");
            $stmt->execute([$cost, $sellerId, $sellerId]);
        } catch (PDOException $e) {
            error_log("Update monthly cost error: " . $e->getMessage());
        }
    }
    
    /**
     * Get global AI settings
     */
    private function getGlobalSettings() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT * FROM tbl_ai_chatbot_settings WHERE seller_id IS NULL LIMIT 1
            ");
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * Decrypt API key (basic encryption - should use proper encryption in production)
     */
    private function decryptAPIKey($encrypted) {
        if (!$encrypted) return null;
        // TODO: Implement proper encryption/decryption
        // For now, return as-is (assuming it's stored securely)
        return $encrypted;
    }
    
    /**
     * Reset monthly costs (should be run via cron on 1st of each month)
     */
    public function resetMonthlyCosts() {
        try {
            $stmt = $this->pdo->prepare("UPDATE tbl_ai_chatbot_settings SET current_month_cost = 0");
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            error_log("Reset monthly costs error: " . $e->getMessage());
            return false;
        }
    }
}
