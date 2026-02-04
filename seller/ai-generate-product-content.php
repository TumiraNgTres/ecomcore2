<?php
/**
 * AI Product Content Generator
 * Generates product descriptions, short descriptions, features, conditions, and return policy
 * using Google Gemini API
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once('inc/config.php');
require_once('../admin/inc/AIChatbotManager.php');

header('Content-Type: application/json');

// Check seller authentication
if (!isset($_SESSION['seller'])) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$seller_id = $_SESSION['seller']['seller_id'];

// Validate request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

// Get product details from request
$product_name = isset($_POST['product_name']) ? trim($_POST['product_name']) : '';
$category_name = isset($_POST['category_name']) ? trim($_POST['category_name']) : '';
$field_type = isset($_POST['field_type']) ? trim($_POST['field_type']) : '';

if (empty($product_name)) {
    echo json_encode(['success' => false, 'error' => 'Product name is required']);
    exit;
}

// Valid field types
$valid_fields = ['description', 'short_description', 'features', 'conditions', 'return_policy', 'all'];
if (!in_array($field_type, $valid_fields)) {
    echo json_encode(['success' => false, 'error' => 'Invalid field type']);
    exit;
}

try {
    // Get AI settings
    $aiManager = new AIChatbotManager($pdo);
    
    // Try to get seller settings first, then fall back to global
    $stmt = $pdo->prepare("SELECT * FROM tbl_ai_chatbot_settings WHERE seller_id = ?");
    $stmt->execute([$seller_id]);
    $settings = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$settings || empty($settings['api_key_encrypted'])) {
        // Use global settings (seller_id IS NULL)
        $stmt = $pdo->prepare("SELECT * FROM tbl_ai_chatbot_settings WHERE seller_id IS NULL LIMIT 1");
        $stmt->execute();
        $settings = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    if (!$settings || empty($settings['api_key_encrypted'])) {
        echo json_encode(['success' => false, 'error' => 'AI not configured. Please contact admin.']);
        exit;
    }
    
    // Get the API key
    $apiKey = $settings['api_key_encrypted'];
    $model = $settings['ai_model'] ?? 'gemini-2.0-flash';
    $temperature = $settings['temperature'] ?? 0.7;
    $maxTokens = 4096;
    
    // Build prompt based on field type
    $prompt = buildPrompt($product_name, $category_name, $field_type);
    
    // Call Gemini API
    $result = callGeminiAPI($apiKey, $model, $prompt, $temperature, $maxTokens);
    
    if ($result['success']) {
        echo json_encode([
            'success' => true,
            'content' => $result['content'],
            'field_type' => $field_type
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => $result['error']]);
    }
    
} catch (Exception $e) {
    error_log("AI product content generation error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Failed to generate content: ' . $e->getMessage()]);
}

/**
 * Build prompt based on the field type requested
 */
function buildPrompt($productName, $categoryName, $fieldType) {
    $categoryContext = $categoryName ? " in the {$categoryName} category" : "";
    
    $prompts = [
        'description' => "Write a compelling, detailed product description for \"{$productName}\"{$categoryContext}. 
The description should:
- Be 150-300 words
- Highlight key benefits and uses
- Be engaging and persuasive
- Use professional e-commerce language
- Include relevant keywords for SEO
- Format with proper paragraphs

Respond with ONLY the description content, no titles or labels. Use HTML formatting (<p>, <strong>, <ul>, <li>) for better readability.",

        'short_description' => "Write a concise short description for \"{$productName}\"{$categoryContext}.
The short description should:
- Be 30-50 words maximum
- Capture the essence of the product
- Be catchy and memorable
- Work well for product cards/listings

Respond with ONLY the short description text, no titles or labels.",

        'features' => "List the key features for \"{$productName}\"{$categoryContext}.
Create a comprehensive features list that:
- Contains 5-8 main features
- Uses bullet points with clear, concise descriptions
- Highlights technical specs if applicable
- Focuses on what makes the product valuable

Format as an HTML unordered list (<ul><li>). Respond with ONLY the features list, no titles.",

        'conditions' => "Write product conditions/usage guidelines for \"{$productName}\"{$categoryContext}.
Include:
- Recommended usage conditions
- Storage requirements if applicable
- Any usage restrictions or limitations
- Care instructions
- Safety considerations if relevant

Format with HTML (<p>, <ul>, <li>). Be concise but thorough. Respond with ONLY the conditions content, no titles.",

        'return_policy' => "Write a product-specific return policy for \"{$productName}\"{$categoryContext}.
Include:
- Return window (suggest 7-30 days)
- Condition requirements for returns
- Refund process
- Exchange options
- Non-returnable conditions if any

Format with HTML for readability. Be fair and customer-friendly. Respond with ONLY the return policy content, no titles.",

        'all' => "Generate complete product content for \"{$productName}\"{$categoryContext}.

Provide the following sections, each separated by the delimiter ===SECTION===:

1. DESCRIPTION: A compelling 150-300 word product description with HTML formatting
2. SHORT_DESCRIPTION: A 30-50 word concise description
3. FEATURES: 5-8 key features as an HTML bullet list
4. CONDITIONS: Usage conditions and guidelines with HTML formatting
5. RETURN_POLICY: A customer-friendly return policy with HTML formatting

Format your response exactly like this (include the section markers):
===DESCRIPTION===
[description content]
===SHORT_DESCRIPTION===
[short description content]
===FEATURES===
[features content]
===CONDITIONS===
[conditions content]
===RETURN_POLICY===
[return policy content]

Use professional e-commerce language throughout."
    ];
    
    return $prompts[$fieldType] ?? $prompts['description'];
}

/**
 * Call Google Gemini API
 */
function callGeminiAPI($apiKey, $model, $prompt, $temperature, $maxTokens) {
    $requestData = [
        'contents' => [
            [
                'parts' => [
                    ['text' => $prompt]
                ]
            ]
        ],
        'generationConfig' => [
            'temperature' => (float)$temperature,
            'maxOutputTokens' => (int)$maxTokens
        ]
    ];
    
    $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent?key=' . $apiKey;
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    if ($response === false) {
        error_log("Gemini API cURL error: " . $curlError);
        return ['success' => false, 'error' => 'API connection failed'];
    }
    
    if ($httpCode !== 200) {
        error_log("Gemini API error (HTTP $httpCode): " . $response);
        return ['success' => false, 'error' => 'API returned error: HTTP ' . $httpCode];
    }
    
    $responseData = json_decode($response, true);
    
    // Check for content blocking
    if (isset($responseData['promptFeedback']['blockReason'])) {
        return ['success' => false, 'error' => 'Content was blocked by safety filters'];
    }
    
    // Check for valid response
    if (!isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
        error_log("Gemini API: Invalid response structure: " . $response);
        return ['success' => false, 'error' => 'Invalid API response'];
    }
    
    $content = $responseData['candidates'][0]['content']['parts'][0]['text'];
    
    return ['success' => true, 'content' => $content];
}
