<?php
/**
 * Test AI Configuration and OpenAI API
 */
session_start();
require_once('admin/inc/config.php');

echo "<h1>🤖 AI Configuration Test</h1>";
echo "<style>
body { font-family: Arial, sans-serif; max-width: 900px; margin: 20px auto; padding: 20px; }
.success { color: green; }
.error { color: red; }
.warning { color: orange; }
pre { background: #f5f5f5; padding: 10px; overflow-x: auto; }
</style>";

// 1. Check AI Settings
echo "<h2>1. AI Settings</h2>";
$stmt = $pdo->query("SELECT * FROM tbl_ai_chatbot_settings ORDER BY seller_id");
$settings = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($settings) {
    foreach ($settings as $s) {
        $type = $s['seller_id'] ? "Seller #{$s['seller_id']}" : "GLOBAL";
        $hasKey = !empty($s['api_key_encrypted']);
        $enabled = $s['enabled'] ? '✓ Enabled' : '✗ Disabled';
        
        echo "<div style='border:1px solid #ddd; padding:10px; margin:10px 0; border-radius:5px;'>";
        echo "<h4>$type Settings</h4>";
        echo "<p>Status: <strong class='" . ($s['enabled'] ? 'success' : 'error') . "'>$enabled</strong></p>";
        echo "<p>API Key: " . ($hasKey ? "<span class='success'>✓ Set (" . strlen($s['api_key_encrypted']) . " chars)</span>" : "<span class='error'>✗ Not set</span>") . "</p>";
        echo "<p>Model: {$s['ai_model']}</p>";
        echo "<p>Temperature: {$s['temperature']}</p>";
        echo "<p>Confidence Threshold: {$s['confidence_threshold']}</p>";
        
        // Show first 20 chars of API key for debugging
        if ($hasKey) {
            $preview = substr($s['api_key_encrypted'], 0, 10) . '...';
            echo "<p>API Key Preview: <code>$preview</code></p>";
        }
        echo "</div>";
    }
} else {
    echo "<p class='error'>No AI settings found! Run setup first.</p>";
}

// 2. Check Quick Replies
echo "<h2>2. Quick Replies (These bypass OpenAI)</h2>";
$stmt = $pdo->query("SELECT * FROM tbl_quick_replies WHERE is_active = 1");
$replies = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($replies) {
    echo "<p class='warning'>⚠️ These keywords will trigger instant replies WITHOUT calling OpenAI:</p>";
    echo "<table border='1' cellpadding='5'><tr><th>Category</th><th>Trigger Keywords</th><th>Response</th></tr>";
    foreach ($replies as $r) {
        $keywords = json_decode($r['trigger_keywords'], true);
        $keywordStr = implode(', ', $keywords ?: []);
        echo "<tr>
            <td>{$r['category']}</td>
            <td><code>$keywordStr</code></td>
            <td>" . substr($r['reply_message'], 0, 50) . "...</td>
        </tr>";
    }
    echo "</table>";
    
    echo "<p><strong>To test OpenAI:</strong> Send a message that does NOT contain these keywords.</p>";
    echo "<p>Example: \"What products do you have?\" or \"Tell me about shipping\"</p>";
} else {
    echo "<p>No quick replies configured.</p>";
}

// 3. Test OpenAI API Call
echo "<h2>3. Test OpenAI API</h2>";

// Get global settings
$stmt = $pdo->query("SELECT * FROM tbl_ai_chatbot_settings WHERE seller_id IS NULL AND enabled = 1");
$globalSettings = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$globalSettings) {
    echo "<p class='error'>Global AI settings not enabled or not found!</p>";
} elseif (empty($globalSettings['api_key_encrypted'])) {
    echo "<p class='error'>No API key set in global settings!</p>";
} else {
    $apiKey = $globalSettings['api_key_encrypted'];
    
    echo "<p>Testing with API key: <code>" . substr($apiKey, 0, 10) . "...</code></p>";
    
    // Make test API call
    $requestData = [
        'model' => $globalSettings['ai_model'] ?: 'gpt-3.5-turbo',
        'messages' => [
            ['role' => 'system', 'content' => 'You are a helpful assistant. Respond briefly.'],
            ['role' => 'user', 'content' => 'Say "API working!" if you can hear me.']
        ],
        'max_tokens' => 50
    ];
    
    echo "<p>Request model: <code>{$requestData['model']}</code></p>";
    
    $ch = curl_init('https://api.openai.com/v1/chat/completions');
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
    
    echo "<p>HTTP Status: <strong>$httpCode</strong></p>";
    
    if ($curlError) {
        echo "<p class='error'>CURL Error: $curlError</p>";
    }
    
    if ($httpCode === 200) {
        $data = json_decode($response, true);
        if (isset($data['choices'][0]['message']['content'])) {
            echo "<p class='success'>✓ OpenAI API is working!</p>";
            echo "<p>AI Response: <strong>" . htmlspecialchars($data['choices'][0]['message']['content']) . "</strong></p>";
        } else {
            echo "<p class='error'>Unexpected response format:</p>";
            echo "<pre>" . htmlspecialchars($response) . "</pre>";
        }
    } else {
        echo "<p class='error'>API call failed:</p>";
        echo "<pre>" . htmlspecialchars($response) . "</pre>";
        
        $data = json_decode($response, true);
        if (isset($data['error']['message'])) {
            echo "<p class='error'>Error: " . htmlspecialchars($data['error']['message']) . "</p>";
        }
    }
}

// 4. Test sending a message
echo "<h2>4. Test Message (Avoids Quick Replies)</h2>";
echo "<form method='POST'>";
echo "<input type='text' name='test_message' value='What products do you sell?' style='width:300px;padding:5px;'>";
echo " <button type='submit'>Test AI Response</button>";
echo "</form>";

if (isset($_POST['test_message']) && !empty($_POST['test_message'])) {
    $testMsg = $_POST['test_message'];
    echo "<p>Testing message: <strong>" . htmlspecialchars($testMsg) . "</strong></p>";
    
    // Check if it matches quick replies
    $stmt = $pdo->query("SELECT * FROM tbl_quick_replies WHERE is_active = 1");
    $quickReplies = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $matchedQuickReply = null;
    foreach ($quickReplies as $qr) {
        $keywords = json_decode($qr['trigger_keywords'], true);
        foreach ($keywords as $kw) {
            if (stripos(strtolower($testMsg), strtolower($kw)) !== false) {
                $matchedQuickReply = $qr;
                break 2;
            }
        }
    }
    
    if ($matchedQuickReply) {
        echo "<p class='warning'>⚠️ This message matches quick reply keyword! It would return:</p>";
        echo "<p><em>" . htmlspecialchars($matchedQuickReply['reply_message']) . "</em></p>";
        echo "<p>Try a message WITHOUT these keywords: " . implode(', ', json_decode($matchedQuickReply['trigger_keywords'], true)) . "</p>";
    } else {
        echo "<p class='success'>✓ No quick reply match - would use OpenAI</p>";
    }
}
?>
