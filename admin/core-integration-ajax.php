<?php
/**
 * Core Integration AJAX Handler
 */
session_start();
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/../inc/CoreBridgeClient.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';
$core = $_GET['core'] ?? '';

// Load API keys from database
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM tbl_bridge_settings WHERE setting_key LIKE 'bridge_%'");
    while ($row = $stmt->fetch()) {
        if ($row['setting_key'] === 'bridge_core1_api_key') {
            CoreBridgeConfig::setApiKey('core1', $row['setting_value']);
        } elseif ($row['setting_key'] === 'bridge_core2_api_key') {
            CoreBridgeConfig::setApiKey('core2', $row['setting_value']);
        }
    }
} catch (PDOException $e) {
    // Ignore
}

switch ($action) {
    case 'ping':
        if (!in_array($core, ['core1', 'core2'])) {
            echo json_encode(['success' => false, 'error' => 'Invalid core specified']);
            exit;
        }
        
        $client = new CoreBridgeClient($core);
        $result = $client->ping();
        echo json_encode($result);
        break;
        
    case 'fetch_products':
        if (!in_array($core, ['core1', 'core2'])) {
            echo json_encode(['success' => false, 'error' => 'Invalid core specified']);
            exit;
        }
        
        $client = new CoreBridgeClient($core);
        $result = $client->getProducts(['limit' => 50]);
        
        if ($result && isset($result['success']) && $result['success']) {
            // API returns {success: true, data: {products: [...]}}
            // So we pass data directly to avoid double-wrapping
            echo json_encode(['success' => true, 'data' => $result['data'] ?? $result]);
        } else {
            $error = $client->getLastError();
            echo json_encode([
                'success' => false, 
                'error' => $error['message'] ?? 'Failed to fetch products',
                'debug' => $client->getLastResponse()
            ]);
        }
        break;
        
    case 'fetch_orders':
        if (!in_array($core, ['core1', 'core2'])) {
            echo json_encode(['success' => false, 'error' => 'Invalid core specified']);
            exit;
        }
        
        $client = new CoreBridgeClient($core);
        $result = $client->getOrders(['limit' => 50]);
        
        if ($result && isset($result['success']) && $result['success']) {
            echo json_encode(['success' => true, 'data' => $result['data'] ?? $result]);
        } else {
            $error = $client->getLastError();
            echo json_encode([
                'success' => false, 
                'error' => $error['message'] ?? 'Failed to fetch orders',
                'debug' => $client->getLastResponse()
            ]);
        }
        break;
        
    case 'fetch_analytics':
        if (!in_array($core, ['core1', 'core2'])) {
            echo json_encode(['success' => false, 'error' => 'Invalid core specified']);
            exit;
        }
        
        $client = new CoreBridgeClient($core);
        $result = $client->getAnalytics();
        
        if ($result) {
            echo json_encode(['success' => true, 'data' => $result['data'] ?? $result]);
        } else {
            echo json_encode(['success' => false, 'error' => $client->getLastError()['message'] ?? 'Failed to fetch analytics']);
        }
        break;
        
    case 'fetch_inventory':
        if (!in_array($core, ['core1', 'core2'])) {
            echo json_encode(['success' => false, 'error' => 'Invalid core specified']);
            exit;
        }
        
        $client = new CoreBridgeClient($core);
        $result = $client->getInventory(['limit' => 10, 'low_stock' => true]);
        
        if ($result) {
            echo json_encode(['success' => true, 'data' => $result]);
        } else {
            $error = $client->getLastError();
            echo json_encode([
                'success' => false, 
                'error' => $error['message'] ?? 'Failed to fetch inventory',
                'debug' => $error
            ]);
        }
        break;
        
    case 'fetch_customers':
        if (!in_array($core, ['core1', 'core2'])) {
            echo json_encode(['success' => false, 'error' => 'Invalid core specified']);
            exit;
        }
        
        $client = new CoreBridgeClient($core);
        $result = $client->getCustomers(['limit' => 50]);
        
        if ($result && isset($result['success']) && $result['success']) {
            echo json_encode(['success' => true, 'data' => $result['data'] ?? $result]);
        } else {
            $error = $client->getLastError();
            echo json_encode([
                'success' => false, 
                'error' => $error['message'] ?? 'Failed to fetch customers',
                'debug' => $client->getLastResponse()
            ]);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Unknown action']);
}
