<?php
/**
 * Bridge API Endpoint for Core 2
 * 
 * Handles cross-core communication requests from Core 1
 * 
 * Endpoints:
 * GET    /api/v1/bridge/ping          - Health check
 * GET    /api/v1/bridge/products      - List products
 * GET    /api/v1/bridge/orders        - List orders
 * GET    /api/v1/bridge/customers     - List customers
 * GET    /api/v1/bridge/analytics     - Get analytics
 * GET    /api/v1/bridge/inventory     - Get inventory
 * POST   /api/v1/bridge/products/sync - Sync product
 * POST   /api/v1/bridge/inventory/sync - Sync inventory
 * 
 * @package CoreBridge
 */

require_once __DIR__ . '/../../inc/CoreBridgeConfig.php';
require_once __DIR__ . '/../../seller/inc/config.php';

// CORS headers for cross-origin requests
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Bridge-Source');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Parse endpoint
$request_uri = $_SERVER['REQUEST_URI'];
$base_path = '/api/v1/bridge';
$endpoint = '';

if (preg_match('#' . preg_quote($base_path) . '(/[a-zA-Z0-9_/]+)?#', $request_uri, $matches)) {
    $endpoint = isset($matches[1]) ? trim($matches[1], '/') : '';
}

$method = $_SERVER['REQUEST_METHOD'];

// Verify bridge source header
$bridgeSource = $_SERVER['HTTP_X_BRIDGE_SOURCE'] ?? null;
$validSources = ['core1', 'core2', null]; // null allows direct testing

// Log bridge request
error_log("[CoreBridge] $method /bridge/$endpoint from source: " . ($bridgeSource ?? 'direct'));

// API Key validation function
function validateApiKey(): ?array {
    global $pdo;
    
    // Get API key from Authorization header
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    $apiKey = null;
    
    if (preg_match('/Bearer\s+(.+)/i', $authHeader, $matches)) {
        $apiKey = $matches[1];
    }
    
    if (!$apiKey) {
        return null;
    }
    
    // Hash the key and look it up
    $keyHash = hash('sha256', $apiKey);
    
    try {
        $stmt = $pdo->prepare("
            SELECT id, key_name, permissions, is_active 
            FROM tbl_api_keys 
            WHERE key_hash = ? AND is_active = 1
        ");
        $stmt->execute([$keyHash]);
        $keyData = $stmt->fetch();
        
        if ($keyData) {
            // Update last used timestamp
            $updateStmt = $pdo->prepare("UPDATE tbl_api_keys SET last_used_at = NOW() WHERE id = ?");
            $updateStmt->execute([$keyData['id']]);
            
            return [
                'id' => $keyData['id'],
                'name' => $keyData['key_name'],
                'permissions' => json_decode($keyData['permissions'], true) ?: []
            ];
        }
    } catch (PDOException $e) {
        // Table might not exist
        error_log("[CoreBridge] API key validation error: " . $e->getMessage());
    }
    
    return null;
}

// Check if endpoint requires authentication
function requiresAuth(string $endpoint): bool {
    // Ping is always allowed without auth for testing
    if ($endpoint === 'ping' || $endpoint === '') {
        return false;
    }
    return true;
}

// Check if API key has required permission
function hasPermission(?array $apiKeyData, string $requiredPermission): bool {
    if (!$apiKeyData) {
        return false;
    }
    return in_array($requiredPermission, $apiKeyData['permissions']);
}

// Validate API key for protected endpoints
$apiKeyData = null;
if (requiresAuth($endpoint)) {
    $apiKeyData = validateApiKey();
    
    // For now, allow requests without API key for backward compatibility
    // Uncomment below to enforce API key authentication
    /*
    if (!$apiKeyData) {
        sendBridgeError(401, 'API key required. Include Authorization: Bearer YOUR_API_KEY header.');
    }
    */
}

// Route request
switch ($endpoint) {
    case 'ping':
    case '':
        handlePing();
        break;
        
    case 'products':
        handleProducts($method);
        break;
        
    case 'products/sync':
        handleProductSync($method);
        break;
        
    case 'orders':
        handleOrders($method);
        break;
        
    case 'customers':
        handleCustomers($method);
        break;
        
    case 'analytics':
        handleAnalytics($method);
        break;
        
    case 'inventory':
        handleInventory($method);
        break;
        
    case 'inventory/sync':
        handleInventorySync($method);
        break;
        
    default:
        sendBridgeError(404, "Endpoint not found: $endpoint");
}

/**
 * Handle ping request
 */
function handlePing(): void {
    global $pdo;
    
    // Test database connection
    $dbStatus = 'connected';
    try {
        $pdo->query('SELECT 1');
    } catch (Exception $e) {
        $dbStatus = 'error: ' . $e->getMessage();
    }
    
    sendBridgeSuccess([
        'status' => 'ok',
        'core' => 'core2',
        'name' => CoreBridgeConfig::CORE2_NAME,
        'timestamp' => date('c'),
        'database' => $dbStatus,
        'features' => [
            'product_sync' => CoreBridgeConfig::FEATURE_PRODUCT_SYNC,
            'order_visibility' => CoreBridgeConfig::FEATURE_ORDER_VISIBILITY,
            'customer_sync' => CoreBridgeConfig::FEATURE_CUSTOMER_SYNC,
            'analytics_aggregation' => CoreBridgeConfig::FEATURE_ANALYTICS_AGGREGATION,
            'inventory_sync' => CoreBridgeConfig::FEATURE_INVENTORY_SYNC,
        ]
    ]);
}

/**
 * Handle products request
 */
function handleProducts(string $method): void {
    global $pdo;
    
    if ($method !== 'GET') {
        sendBridgeError(405, 'Method not allowed');
        return;
    }
    
    if (!CoreBridgeConfig::FEATURE_PRODUCT_SYNC) {
        sendBridgeError(403, 'Product sync feature is disabled');
        return;
    }
    
    $limit = min((int)($_GET['limit'] ?? 50), 200);
    $offset = (int)($_GET['offset'] ?? 0);
    $category = $_GET['category'] ?? null;
    
    $sql = "SELECT 
                p.p_id, p.p_name, p.p_old_price, p.p_current_price, 
                p.p_qty, p.p_featured_photo, p.p_description, p.p_status,
                c.category_name
            FROM tbl_product p
            LEFT JOIN tbl_category c ON p.p_cat = c.category_id
            WHERE p.p_status = 1";
    
    $params = [];
    
    if ($category) {
        $sql .= " AND c.category_name = ?";
        $params[] = $category;
    }
    
    $sql .= " ORDER BY p.p_id DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();
        
        // Get total count
        $countStmt = $pdo->query("SELECT COUNT(*) FROM tbl_product WHERE p_status = 1");
        $total = $countStmt->fetchColumn();
        
        sendBridgeSuccess([
            'products' => $products,
            'total' => (int)$total,
            'limit' => $limit,
            'offset' => $offset
        ]);
    } catch (PDOException $e) {
        sendBridgeError(500, 'Database error: ' . $e->getMessage());
    }
}

/**
 * Handle product sync
 */
function handleProductSync(string $method): void {
    if ($method !== 'POST') {
        sendBridgeError(405, 'Method not allowed');
        return;
    }
    
    if (!CoreBridgeConfig::FEATURE_PRODUCT_SYNC) {
        sendBridgeError(403, 'Product sync feature is disabled');
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['product'])) {
        sendBridgeError(400, 'Invalid request body');
        return;
    }
    
    // Product sync logic would go here
    sendBridgeSuccess([
        'message' => 'Product sync received',
        'received' => $input
    ]);
}

/**
 * Handle orders request
 */
function handleOrders(string $method): void {
    global $pdo;
    
    if ($method !== 'GET') {
        sendBridgeError(405, 'Method not allowed');
        return;
    }
    
    if (!CoreBridgeConfig::FEATURE_ORDER_VISIBILITY) {
        sendBridgeError(403, 'Order visibility feature is disabled');
        return;
    }
    
    $limit = min((int)($_GET['limit'] ?? 50), 200);
    $offset = (int)($_GET['offset'] ?? 0);
    $status = $_GET['status'] ?? null;
    
    $sql = "SELECT 
                o.id as order_id, o.customer_id, o.payment_method, 
                o.paid_amount, o.order_status, o.created_at
            FROM tbl_order o
            WHERE 1=1";
    
    $params = [];
    
    if ($status) {
        $sql .= " AND o.order_status = ?";
        $params[] = $status;
    }
    
    $sql .= " ORDER BY o.id DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $orders = $stmt->fetchAll();
        
        sendBridgeSuccess([
            'orders' => $orders,
            'limit' => $limit,
            'offset' => $offset
        ]);
    } catch (PDOException $e) {
        sendBridgeError(500, 'Database error: ' . $e->getMessage());
    }
}

/**
 * Handle customers request
 */
function handleCustomers(string $method): void {
    global $pdo;
    
    if ($method !== 'GET') {
        sendBridgeError(405, 'Method not allowed');
        return;
    }
    
    if (!CoreBridgeConfig::FEATURE_CUSTOMER_SYNC) {
        sendBridgeError(403, 'Customer sync feature is disabled');
        return;
    }
    
    $limit = min((int)($_GET['limit'] ?? 50), 200);
    $offset = (int)($_GET['offset'] ?? 0);
    
    try {
        $stmt = $pdo->prepare("
            SELECT 
                c.c_id, c.c_name, c.c_email, c.c_phone, 
                c.c_status, c.c_datetime
            FROM tbl_customer c
            WHERE c.c_status = 1
            ORDER BY c.c_id DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$limit, $offset]);
        $customers = $stmt->fetchAll();
        
        // Get total count
        $countStmt = $pdo->query("SELECT COUNT(*) FROM tbl_customer WHERE c_status = 1");
        $total = $countStmt->fetchColumn();
        
        sendBridgeSuccess([
            'customers' => $customers,
            'total' => (int)$total,
            'limit' => $limit,
            'offset' => $offset
        ]);
    } catch (PDOException $e) {
        sendBridgeError(500, 'Database error: ' . $e->getMessage());
    }
}

/**
 * Handle analytics request
 */
function handleAnalytics(string $method): void {
    global $pdo;
    
    if ($method !== 'GET') {
        sendBridgeError(405, 'Method not allowed');
        return;
    }
    
    if (!CoreBridgeConfig::FEATURE_ANALYTICS_AGGREGATION) {
        sendBridgeError(403, 'Analytics aggregation feature is disabled');
        return;
    }
    
    try {
        // Get basic stats
        $stats = [];
        
        // Total products
        $stmt = $pdo->query("SELECT COUNT(*) FROM tbl_product WHERE p_status = 1");
        $stats['total_products'] = (int)$stmt->fetchColumn();
        
        // Total orders
        $stmt = $pdo->query("SELECT COUNT(*) FROM tbl_order");
        $stats['total_orders'] = (int)$stmt->fetchColumn();
        
        // Total customers
        $stmt = $pdo->query("SELECT COUNT(*) FROM tbl_customer WHERE c_status = 1");
        $stats['total_customers'] = (int)$stmt->fetchColumn();
        
        // Total revenue
        $stmt = $pdo->query("SELECT COALESCE(SUM(paid_amount), 0) FROM tbl_order WHERE order_status = 'Completed'");
        $stats['total_revenue'] = (float)$stmt->fetchColumn();
        
        // Orders today
        $stmt = $pdo->query("SELECT COUNT(*) FROM tbl_order WHERE DATE(created_at) = CURDATE()");
        $stats['orders_today'] = (int)$stmt->fetchColumn();
        
        sendBridgeSuccess([
            'core' => 'core2',
            'timestamp' => date('c'),
            'stats' => $stats
        ]);
    } catch (PDOException $e) {
        sendBridgeError(500, 'Database error: ' . $e->getMessage());
    }
}

/**
 * Handle inventory request
 */
function handleInventory(string $method): void {
    global $pdo;
    
    if ($method !== 'GET') {
        sendBridgeError(405, 'Method not allowed');
        return;
    }
    
    if (!CoreBridgeConfig::FEATURE_INVENTORY_SYNC) {
        sendBridgeError(403, 'Inventory sync feature is disabled');
        return;
    }
    
    $limit = min((int)($_GET['limit'] ?? 50), 200);
    $offset = (int)($_GET['offset'] ?? 0);
    $lowStock = isset($_GET['low_stock']);
    
    $sql = "SELECT 
                p.p_id, p.p_name, p.p_qty as stock_quantity,
                p.p_current_price, p.p_status
            FROM tbl_product p
            WHERE p.p_status = 1";
    
    if ($lowStock) {
        $sql .= " AND p.p_qty <= 10";
    }
    
    $sql .= " ORDER BY p.p_qty ASC LIMIT ? OFFSET ?";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$limit, $offset]);
        $inventory = $stmt->fetchAll();
        
        sendBridgeSuccess([
            'inventory' => $inventory,
            'limit' => $limit,
            'offset' => $offset
        ]);
    } catch (PDOException $e) {
        sendBridgeError(500, 'Database error: ' . $e->getMessage());
    }
}

/**
 * Handle inventory sync
 */
function handleInventorySync(string $method): void {
    if ($method !== 'POST') {
        sendBridgeError(405, 'Method not allowed');
        return;
    }
    
    if (!CoreBridgeConfig::FEATURE_INVENTORY_SYNC) {
        sendBridgeError(403, 'Inventory sync feature is disabled');
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        sendBridgeError(400, 'Invalid request body');
        return;
    }
    
    // Inventory sync logic would go here
    sendBridgeSuccess([
        'message' => 'Inventory sync received',
        'received' => $input
    ]);
}

/**
 * Send success response
 */
function sendBridgeSuccess(array $data): void {
    header('Content-Type: application/json');
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $data
    ]);
    exit;
}

/**
 * Send error response
 */
function sendBridgeError(int $code, string $message): void {
    header('Content-Type: application/json');
    http_response_code($code);
    echo json_encode([
        'success' => false,
        'error' => [
            'code' => $code,
            'message' => $message
        ]
    ]);
    exit;
}
