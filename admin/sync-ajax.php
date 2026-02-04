<?php
/**
 * Sync AJAX Handler
 * 
 * Handles sync requests from admin panel
 * Triggers synchronization of data from Core 1
 */
session_start();
require_once 'inc/config.php';
require_once __DIR__ . '/../inc/CoreBridgeConfig.php';
require_once __DIR__ . '/../inc/CoreSyncManager.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';
$type = $_GET['type'] ?? 'all';

// Load API keys
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM tbl_bridge_settings WHERE setting_key LIKE 'bridge_%'");
    while ($row = $stmt->fetch()) {
        if ($row['setting_key'] === 'bridge_core1_api_key') {
            CoreBridgeConfig::setApiKey('core1', $row['setting_value']);
        }
    }
} catch (PDOException $e) {
    // Table might not exist
}

$syncManager = new CoreSyncManager($pdo, 'core1');

switch ($action) {
    case 'sync':
        // Sync specific type or all
        switch ($type) {
            case 'products':
                $result = $syncManager->syncProducts();
                break;
            case 'orders':
                $result = $syncManager->syncOrders();
                break;
            case 'customers':
                $result = $syncManager->syncCustomers();
                break;
            case 'all':
            default:
                $result = $syncManager->syncAll();
                break;
        }
        
        echo json_encode([
            'success' => true,
            'data' => $result,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        break;
        
    case 'status':
        // Get current sync status
        $status = $syncManager->getSyncStatus();
        echo json_encode([
            'success' => true,
            'data' => $status
        ]);
        break;
        
    case 'get_products':
        // Get synced products for display
        $products = CoreSyncManager::getSyncedProducts($pdo, 'core1');
        echo json_encode([
            'success' => true,
            'data' => [
                'products' => $products,
                'total' => count($products),
                'last_sync' => CoreSyncManager::getLastSyncTime($pdo, 'products', 'core1')
            ]
        ]);
        break;
        
    case 'get_orders':
        // Get synced orders for display
        $orders = CoreSyncManager::getSyncedOrders($pdo, 'core1');
        echo json_encode([
            'success' => true,
            'data' => [
                'orders' => $orders,
                'total' => count($orders),
                'last_sync' => CoreSyncManager::getLastSyncTime($pdo, 'orders', 'core1')
            ]
        ]);
        break;
        
    case 'get_customers':
        // Get synced customers for display
        $customers = CoreSyncManager::getSyncedCustomers($pdo, 'core1');
        echo json_encode([
            'success' => true,
            'data' => [
                'customers' => $customers,
                'total' => count($customers),
                'last_sync' => CoreSyncManager::getLastSyncTime($pdo, 'customers', 'core1')
            ]
        ]);
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Unknown action']);
}
