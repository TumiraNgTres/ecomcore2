<?php
/**
 * AIReviewSummarizer - AI-Powered Review Analysis
 * 
 * Analyzes reviews using OpenAI to generate summaries, sentiment, and key insights
 */
class AIReviewSummarizer {
    private $pdo;
    private $apiEndpoint = 'https://api.openai.com/v1/chat/completions';
    private $geminiEndpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent';
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Get or generate summary for an entity (product or seller)
     * @param string $entityType 'product' or 'seller'
     * @param int $entityId Product ID or Seller ID
     * @param bool $forceRegenerate Force regeneration even if cached
     * @return array|null Summary data or null if not enough reviews
     */
    public function getSummary($entityType, $entityId, $forceRegenerate = false) {
        // Check cache first
        if (!$forceRegenerate) {
            $cached = $this->getCachedSummary($entityType, $entityId);
            if ($cached) {
                return $cached;
            }
        }
        
        // Get reviews
        $reviews = $this->getReviews($entityType, $entityId);
        
        // Need at least 3 reviews for a meaningful summary
        if (count($reviews) < 3) {
            return null;
        }
        
        // Generate AI summary
        $summary = $this->generateAISummary($reviews, $entityType);
        
        if ($summary) {
            $this->cacheSummary($entityType, $entityId, $summary, count($reviews));
            // Add compatibility fields
            $summary['summary_content'] = $summary['summary'];
            $summary['created_at'] = date('Y-m-d H:i:s');
            return $summary;
        }
        
        return null;
    }
    
    /**
     * Get reviews for entity
     */
    private function getReviews($entityType, $entityId) {
        if ($entityType === 'product') {
            // For products, only get product reviews with comments
            $stmt = $this->pdo->prepare("
                SELECT r.rating, r.comment, c.cust_name, 'product' as review_type, NULL as product_name
                FROM tbl_rating r
                LEFT JOIN tbl_customer c ON r.cust_id = c.cust_id
                WHERE r.p_id = ? AND (r.status IS NULL OR r.status = 'active')
                    AND r.comment IS NOT NULL AND r.comment != ''
                ORDER BY r.rating_id DESC
                LIMIT 50
            ");
            $stmt->execute([$entityId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            // For sellers, only get SHOP reviews with comments from tbl_seller_reviews
            $stmt = $this->pdo->prepare("
                SELECT r.rating, r.comment, c.cust_name, 'shop' as review_type, NULL as product_name
                FROM tbl_seller_reviews r
                LEFT JOIN tbl_customer c ON r.cust_id = c.cust_id
                WHERE r.seller_id = ? AND r.status = 'active'
                    AND r.comment IS NOT NULL AND r.comment != ''
                ORDER BY r.review_id DESC
                LIMIT 50
            ");
            $stmt->execute([$entityId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
    
    /**
     * Generate AI summary using OpenAI or Gemini
     */
    private function generateAISummary($reviews, $entityType) {
        $apiConfig = $this->getAPIKey();
        if (!$apiConfig) {
            // Fallback to simple summary without AI
            return $this->generateSimpleSummary($reviews);
        }
        
        $provider = $apiConfig['provider'];
        $apiKey = $apiConfig['key'];
        
        // Prepare review text
        $reviewText = "";
        foreach ($reviews as $review) {
            $stars = str_repeat("★", $review['rating']) . str_repeat("☆", 5 - $review['rating']);
            $reviewText .= "Rating: {$stars}\n";
            if (!empty($review['comment'])) {
                $reviewText .= "Comment: {$review['comment']}\n";
            }
            $reviewText .= "---\n";
        }
        
        // Create specific prompts for each type
        if ($entityType === 'seller') {
            $systemPrompt = "You are a review analyst for an e-commerce platform. Analyze the following SHOP reviews about a seller's service, communication, and overall shopping experience.

Provide an analysis based on customer feedback about:
- Seller communication and responsiveness
- Shipping and delivery experience
- Overall customer satisfaction with the shop

Respond in JSON format:
{
    \"sentiment\": \"positive|mixed|negative\",
    \"summary\": \"A comprehensive 2-3 sentence summary about the shop's service quality based on customer comments\",
    \"pros\": [\"Top 2-3 things customers love about this shop's service\"],
    \"cons\": [\"Top 1-2 areas for improvement, if any\"]
}";
        } else {
            $systemPrompt = "You are a review analyst. Analyze the following PRODUCT reviews and provide insights about the product quality based on customer comments.

Provide an analysis covering:
- Product quality and value
- Customer satisfaction with the item
- Any common feedback themes

Respond in JSON format:
{
    \"sentiment\": \"positive|mixed|negative\",
    \"summary\": \"A brief 1-2 sentence summary about the product based on customer comments\",
    \"pros\": [\"Top 2-3 things customers appreciate about this product\"],
    \"cons\": [\"Top 1-2 concerns or issues mentioned, if any\"]
}";
        }
        
        if ($provider === 'gemini') {
            return $this->callGeminiForReview($apiKey, $systemPrompt, $reviewText, $reviews);
        } else {
            return $this->callOpenAIForReview($apiKey, $systemPrompt, $reviewText, $reviews);
        }
    }
    
    /**
     * Call OpenAI for review summary
     */
    private function callOpenAIForReview($apiKey, $systemPrompt, $reviewText, $reviews) {
        $requestData = [
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => "Here are the reviews:\n\n" . $reviewText]
            ],
            'temperature' => 0.3,
            'max_tokens' => 1000
        ];
        
        $ch = curl_init($this->apiEndpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        // Check for cURL errors
        if ($response === false) {
            error_log("AIReviewSummarizer: OpenAI cURL error - " . $curlError);
            return $this->generateSimpleSummary($reviews);
        }
        
        if ($httpCode !== 200) {
            error_log("AIReviewSummarizer: OpenAI API error - " . $response);
            return $this->generateSimpleSummary($reviews);
        }
        
        $data = json_decode($response, true);
        $content = $data['choices'][0]['message']['content'] ?? null;
        
        if ($content) {
            // Parse JSON from response
            $parsed = json_decode($content, true);
            if ($parsed) {
                return [
                    'sentiment' => $parsed['sentiment'] ?? 'positive',
                    'summary' => $parsed['summary'] ?? '',
                    'pros' => $parsed['pros'] ?? [],
                    'cons' => $parsed['cons'] ?? []
                ];
            }
        }
        
        return $this->generateSimpleSummary($reviews);
    }
    
    /**
     * Call Gemini for review summary
     */
    private function callGeminiForReview($apiKey, $systemPrompt, $reviewText, $reviews) {
        $prompt = $systemPrompt . "\n\nHere are the reviews:\n\n" . $reviewText;
        
        $requestData = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.3,
                'maxOutputTokens' => 1000
            ]
        ];
        
        $url = $this->geminiEndpoint . '?key=' . $apiKey;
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
        $curlError = curl_error($ch);
        curl_close($ch);
        
        // Check for cURL errors
        if ($response === false) {
            error_log("AIReviewSummarizer: Gemini cURL error - " . $curlError);
            return $this->generateSimpleSummary($reviews);
        }
        
        if ($httpCode !== 200) {
            error_log("AIReviewSummarizer: Gemini API error (HTTP $httpCode) - " . $response);
            return $this->generateSimpleSummary($reviews);
        }
        
        $data = json_decode($response, true);
        
        // Check if response was blocked or filtered
        if (isset($data['promptFeedback']['blockReason'])) {
            error_log("AIReviewSummarizer: Gemini content blocked - " . $data['promptFeedback']['blockReason']);
            return $this->generateSimpleSummary($reviews);
        }
        
        // Check if candidate exists
        if (!isset($data['candidates'][0])) {
            error_log("AIReviewSummarizer: Gemini no candidates in response");
            return $this->generateSimpleSummary($reviews);
        }
        
        $candidate = $data['candidates'][0];
        $content = $candidate['content']['parts'][0]['text'] ?? null;
        
        if ($content) {
            // Gemini sometimes wraps JSON in markdown code blocks, strip them
            $content = preg_replace('/^```json\s*|\s*```$/m', '', $content);
            
            // Parse JSON from response
            $parsed = json_decode($content, true);
            if ($parsed) {
                return [
                    'sentiment' => $parsed['sentiment'] ?? 'positive',
                    'summary' => $parsed['summary'] ?? '',
                    'pros' => $parsed['pros'] ?? [],
                    'cons' => $parsed['cons'] ?? []
                ];
            }
        }
        
        return $this->generateSimpleSummary($reviews);
    }
    
    /**
     * Simple fallback summary without AI
     */
    private function generateSimpleSummary($reviews) {
        $totalRating = 0;
        $count = count($reviews);
        
        foreach ($reviews as $review) {
            $totalRating += $review['rating'];
        }
        
        $avgRating = $count > 0 ? $totalRating / $count : 0;
        
        $sentiment = 'positive';
        if ($avgRating < 2.5) {
            $sentiment = 'negative';
        } elseif ($avgRating < 3.5) {
            $sentiment = 'mixed';
        }
        
        return [
            'sentiment' => $sentiment,
            'summary' => "Based on {$count} reviews with an average rating of " . number_format($avgRating, 1) . " stars.",
            'pros' => [],
            'cons' => []
        ];
    }
    
    /**
     * Get cached summary
     */
    private function getCachedSummary($entityType, $entityId) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM tbl_review_summaries 
            WHERE entity_type = ? AND entity_id = ?
            AND updated_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)
        ");
        $stmt->execute([$entityType, $entityId]);
        $cached = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($cached) {
            return [
                'sentiment' => $cached['sentiment'],
                'summary' => $cached['summary_text'],
                'summary_content' => $cached['summary_text'], // alias for compatibility
                'pros' => json_decode($cached['pros'], true) ?? [],
                'cons' => json_decode($cached['cons'], true) ?? [],
                'review_count' => $cached['review_count'],
                'created_at' => $cached['created_at'],
                'updated_at' => $cached['updated_at']
            ];
        }
        
        return null;
    }
    
    /**
     * Cache summary in database
     */
    private function cacheSummary($entityType, $entityId, $summary, $reviewCount) {
        $stmt = $this->pdo->prepare("
            INSERT INTO tbl_review_summaries 
            (entity_type, entity_id, summary_text, sentiment, pros, cons, review_count)
            VALUES (?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            summary_text = VALUES(summary_text),
            sentiment = VALUES(sentiment),
            pros = VALUES(pros),
            cons = VALUES(cons),
            review_count = VALUES(review_count),
            updated_at = NOW()
        ");
        $stmt->execute([
            $entityType,
            $entityId,
            $summary['summary'],
            $summary['sentiment'],
            json_encode($summary['pros']),
            json_encode($summary['cons']),
            $reviewCount
        ]);
    }
    
    /**
     * Get API key and provider from settings
     */
    private function getAPIKey() {
        $stmt = $this->pdo->query("
            SELECT api_key_encrypted, ai_provider FROM tbl_ai_chatbot_settings 
            WHERE seller_id IS NULL AND enabled = 1 
            LIMIT 1
        ");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        return [
            'key' => $row['api_key_encrypted'],
            'provider' => $row['ai_provider'] ?? 'openai'
        ];
    }
    
    /**
     * Invalidate cache when new review is added
     */
    public function invalidateCache($entityType, $entityId) {
        $stmt = $this->pdo->prepare("
            DELETE FROM tbl_review_summaries 
            WHERE entity_type = ? AND entity_id = ?
        ");
        $stmt->execute([$entityType, $entityId]);
    }
    
    /**
     * Get product review summary (convenience method)
     * @param int $productId
     * @return array|null
     */
    public function getProductSummary($productId) {
        return $this->getSummary('product', $productId);
    }
    
    /**
     * Get seller review summary (convenience method)
     * @param int $sellerId
     * @return array|null
     */
    public function getSellerSummary($sellerId) {
        return $this->getSummary('seller', $sellerId);
    }
}
