<?php
// Direct Gemini API Test Script - List Models
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('admin/inc/config.php');

// Get API key from database
$stmt = $pdo->query("SELECT api_key_encrypted FROM tbl_ai_chatbot_settings WHERE seller_id IS NULL LIMIT 1");
$settings = $stmt->fetch(PDO::FETCH_ASSOC);
$apiKey = $settings['api_key_encrypted'];

$logFile = 'test_result.txt';
// Clear log file
file_put_contents($logFile, "Starting Model List Test...\n\n");

$url = "https://generativelanguage.googleapis.com/v1beta/models?key=$apiKey";

$log = "Request URL: $url\n";
$log .= "API Key (first 10): " . substr($apiKey, 0, 10) . "...\n";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

$log .= "HTTP Code: $httpCode\n";
if ($curlError) {
    $log .= "cURL Error: $curlError\n";
}

if ($httpCode == 200) {
    $log .= "SUCCESS! API is working.\n\n";
    $data = json_decode($response, true);
    if (isset($data['models'])) {
        $log .= "Available Gemini Models:\n";
        $log .= "------------------------\n";
        foreach ($data['models'] as $m) {
            $name = $m['name'];
            // Filter for Gemini models
            if (strpos($name, 'gemini') !== false) {
                // Remove 'models/' prefix for clarity
                $shortName = str_replace('models/', '', $name);
                $methods = implode(', ', $m['supportedGenerationMethods'] ?? []);
                $log .= "Name: $shortName\n";
                $log .= "Full: $name\n";
                $log .= "Methods: $methods\n\n";
            }
        }
    } else {
        $log .= "No 'models' key in response.\n";
    }
} else {
    $log .= "FAILED\n";
    $log .= "Response:\n" . substr($response, 0, 1000) . "\n";
}

file_put_contents($logFile, $log, FILE_APPEND);
echo "Test finished. Check test_result.txt";
?>
