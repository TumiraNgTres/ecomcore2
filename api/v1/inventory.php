<?php
/**
 * Inventory API Endpoint
 * 
 * GET    /api/v1/inventory          - List inventory
 * PUT    /api/v1/inventory/{id}     - Update stock level
 */

require_once('auth.php');

$start_time = microtime(true);
$method = $_SERVER['REQUEST_METHOD'];

// Authenticate
$seller_id = api_authenticate();

// Extract product ID from URL if present
$product_id = null;
$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);
if (preg_match('/\/inventory\/(\d+)/', $path, $matches)) {
    $product_id = (int)$matches[1];
}

// Register request for logging (will be logged on shutdown)
APIAuth::setStartTime($start_time);
APIAuth::registerRequest('/api/v1/inventory' . ($product_id ? "/$product_id" : ''), $method);

// Route to appropriate handler
switch ($method) {
    case 'GET':
        getInventory($product_id);
        break;
    case 'PUT':
        updateInventory($product_id);
        break;
    default:
        APIAuth::sendError(405, 'Method not allowed');
}

/**
 * GET /api/v1/inventory - List inventory levels
 */
function getInventory($product_id = null) {
    global $pdo;
    
    APIAuth::requirePermission('inventory:read');
    $seller_id = APIAuth::getSellerId();
    
    if ($product_id) {
        // Get single product inventory
        $stmt = $pdo->prepare("
            SELECT 
                p.p_id as product_id,
                p.p_name as product_name,
                p.p_qty as quantity,
                p.p_is_active as is_active
            FROM tbl_product p
            WHERE p.p_id = ? AND p.seller_id = ?
        ");
        $stmt->execute([$product_id, $seller_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$product) {
            APIAuth::sendError(404, 'Product not found');
        }
        
        $product['product_id'] = (int)$product['product_id'];
        $product['quantity'] = (int)$product['quantity'];
        $product['is_active'] = (bool)$product['is_active'];
        $product['low_stock'] = $product['quantity'] < 10;
        $product['out_of_stock'] = $product['quantity'] === 0;
        
        APIAuth::sendSuccess($product);
        return;
    }
    
    // Pagination
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $limit = isset($_GET['limit']) ? min(100, max(1, (int)$_GET['limit'])) : 50;
    $offset = ($page - 1) * $limit;
    
    // Filters
    $where_clauses = ['p.seller_id = ?', 'p.p_is_active = 1'];
    $params = [$seller_id];
    
    // Filter by stock status
    if (isset($_GET['low_stock']) && $_GET['low_stock'] === 'true') {
        $where_clauses[] = 'p.p_qty < 10 AND p.p_qty > 0';
    }
    if (isset($_GET['out_of_stock']) && $_GET['out_of_stock'] === 'true') {
        $where_clauses[] = 'p.p_qty = 0';
    }
    
    $where_sql = implode(' AND ', $where_clauses);
    
    // Get total count
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_product p WHERE $where_sql");
    $stmt->execute($params);
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Get inventory
    $params[] = $limit;
    $params[] = $offset;
    
    $stmt = $pdo->prepare("
        SELECT 
            p.p_id as product_id,
            p.p_name as product_name,
            p.p_qty as quantity,
            p.p_current_price as price,
            c.tcat_name as category
        FROM tbl_product p
        LEFT JOIN tbl_top_category c ON p.tcat_id = c.tcat_id
        WHERE $where_sql
        ORDER BY p.p_qty ASC
        LIMIT ? OFFSET ?
    ");
    $stmt->execute($params);
    $inventory = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format and add stock status
    foreach ($inventory as &$item) {
        $item['product_id'] = (int)$item['product_id'];
        $item['quantity'] = (int)$item['quantity'];
        $item['price'] = (float)$item['price'];
        $item['low_stock'] = $item['quantity'] < 10 && $item['quantity'] > 0;
        $item['out_of_stock'] = $item['quantity'] === 0;
    }
    
    // Get summary stats
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_products,
            SUM(CASE WHEN p_qty = 0 THEN 1 ELSE 0 END) as out_of_stock_count,
            SUM(CASE WHEN p_qty < 10 AND p_qty > 0 THEN 1 ELSE 0 END) as low_stock_count,
            SUM(p_qty) as total_units
        FROM tbl_product
        WHERE seller_id = ? AND p_is_active = 1
    ");
    $stmt->execute([$seller_id]);
    $summary = $stmt->fetch(PDO::FETCH_ASSOC);
    
    APIAuth::sendSuccess($inventory, [
        'summary' => [
            'total_products' => (int)$summary['total_products'],
            'out_of_stock_count' => (int)$summary['out_of_stock_count'],
            'low_stock_count' => (int)$summary['low_stock_count'],
            'total_units' => (int)$summary['total_units']
        ],
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => (int)$total,
            'total_pages' => ceil($total / $limit)
        ]
    ]);
}

/**
 * PUT /api/v1/inventory/{id} - Update inventory level
 */
function updateInventory($product_id) {
    global $pdo;
    
    if (!$product_id) {
        APIAuth::sendError(400, 'Product ID is required');
    }
    
    APIAuth::requirePermission('inventory:write');
    $seller_id = APIAuth::getSellerId();
    
    // Verify ownership
    $stmt = $pdo->prepare("SELECT p_id, p_qty FROM tbl_product WHERE p_id = ? AND seller_id = ?");
    $stmt->execute([$product_id, $seller_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        APIAuth::sendError(404, 'Product not found');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        APIAuth::sendError(400, 'Invalid JSON input');
    }
    
    $new_quantity = null;
    
    // Option 1: Set absolute quantity
    if (isset($input['quantity'])) {
        $new_quantity = max(0, (int)$input['quantity']);
    }
    // Option 2: Adjust quantity (add/subtract)
    elseif (isset($input['adjustment'])) {
        $adjustment = (int)$input['adjustment'];
        $new_quantity = max(0, (int)$product['p_qty'] + $adjustment);
    }
    else {
        APIAuth::sendError(400, 'Either quantity or adjustment is required');
    }
    
    // Update quantity
    $stmt = $pdo->prepare("UPDATE tbl_product SET p_qty = ? WHERE p_id = ? AND seller_id = ?");
    $stmt->execute([$new_quantity, $product_id, $seller_id]);
    
    APIAuth::sendSuccess([
        'product_id' => $product_id,
        'previous_quantity' => (int)$product['p_qty'],
        'new_quantity' => $new_quantity,
        'message' => 'Inventory updated successfully'
    ]);
}
