<?php
/**
 * Orders API Endpoint
 * 
 * GET    /api/v1/orders          - List orders
 * GET    /api/v1/orders/{id}     - Get single order
 * PUT    /api/v1/orders/{id}     - Update order status
 */

require_once('auth.php');

$start_time = microtime(true);
$method = $_SERVER['REQUEST_METHOD'];

// Authenticate
$seller_id = api_authenticate();

// Extract order ID from URL if present
$order_id = null;
$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);
if (preg_match('/\/orders\/(\d+)/', $path, $matches)) {
    $order_id = (int)$matches[1];
}

// Register request for logging (will be logged on shutdown)
APIAuth::setStartTime($start_time);
APIAuth::registerRequest('/api/v1/orders' . ($order_id ? "/$order_id" : ''), $method);

// Route to appropriate handler
switch ($method) {
    case 'GET':
        if ($order_id) {
            getOrder($order_id);
        } else {
            getOrders();
        }
        break;
    case 'PUT':
        updateOrderStatus($order_id);
        break;
    default:
        APIAuth::sendError(405, 'Method not allowed');
}

/**
 * GET /api/v1/orders - List all orders
 */
function getOrders() {
    global $pdo;
    
    APIAuth::requirePermission('orders:read');
    $seller_id = APIAuth::getSellerId();
    
    // Pagination
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $limit = isset($_GET['limit']) ? min(100, max(1, (int)$_GET['limit'])) : 20;
    $offset = ($page - 1) * $limit;
    
    // Base query conditions
    $where_clauses = ['pr.seller_id = ?'];
    $params = [$seller_id];
    
    // Filter by status
    if (!empty($_GET['status'])) {
        $where_clauses[] = 'o.order_status = ?';
        $params[] = $_GET['status'];
    }
    
    // Filter by date range
    if (!empty($_GET['from_date'])) {
        $where_clauses[] = 'DATE(p.payment_date) >= ?';
        $params[] = $_GET['from_date'];
    }
    if (!empty($_GET['to_date'])) {
        $where_clauses[] = 'DATE(p.payment_date) <= ?';
        $params[] = $_GET['to_date'];
    }
    
    $where_sql = implode(' AND ', $where_clauses);
    
    // Get total count
    $stmt = $pdo->prepare("
        SELECT COUNT(DISTINCT o.order_id) as total 
        FROM tbl_order o
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        INNER JOIN tbl_payment p ON o.payment_id = p.payment_id
        WHERE $where_sql
    ");
    $stmt->execute($params);
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Get orders
    $params[] = $limit;
    $params[] = $offset;
    
    $stmt = $pdo->prepare("
        SELECT 
            o.order_id as id,
            o.product_id,
            pr.p_name as product_name,
            o.unit_price,
            o.quantity,
            (o.unit_price * o.quantity) as total_amount,
            o.order_status as status,
            p.payment_id,
            p.payment_status,
            p.payment_date as order_date,
            c.cust_id as customer_id,
            c.cust_name as customer_name,
            c.cust_email as customer_email
        FROM tbl_order o
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        INNER JOIN tbl_payment p ON o.payment_id = p.payment_id
        INNER JOIN tbl_customer c ON p.customer_id = c.cust_id
        WHERE $where_sql
        ORDER BY p.payment_date DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->execute($params);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format orders
    foreach ($orders as &$order) {
        $order['id'] = (int)$order['id'];
        $order['product_id'] = (int)$order['product_id'];
        $order['unit_price'] = (float)$order['unit_price'];
        $order['quantity'] = (int)$order['quantity'];
        $order['total_amount'] = (float)$order['total_amount'];
        $order['customer_id'] = (int)$order['customer_id'];
    }
    
    APIAuth::sendSuccess($orders, [
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => (int)$total,
            'total_pages' => ceil($total / $limit)
        ]
    ]);
}

/**
 * GET /api/v1/orders/{id} - Get single order
 */
function getOrder($order_id) {
    global $pdo;
    
    if (!$order_id) {
        APIAuth::sendError(400, 'Order ID is required');
    }
    
    APIAuth::requirePermission('orders:read');
    $seller_id = APIAuth::getSellerId();
    
    $stmt = $pdo->prepare("
        SELECT 
            o.order_id as id,
            o.product_id,
            pr.p_name as product_name,
            o.product_size as size,
            o.product_color as color,
            o.unit_price,
            o.quantity,
            (o.unit_price * o.quantity) as total_amount,
            o.order_status as status,
            o.shipped_date,
            o.completed_date,
            o.cancelled_date,
            p.payment_id,
            p.payment_method,
            p.payment_status,
            p.payment_date as order_date,
            p.paid_amount,
            c.cust_id as customer_id,
            c.cust_name as customer_name,
            c.cust_email as customer_email,
            c.cust_phone as customer_phone,
            p.customer_address as shipping_address
        FROM tbl_order o
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        INNER JOIN tbl_payment p ON o.payment_id = p.payment_id
        INNER JOIN tbl_customer c ON p.customer_id = c.cust_id
        WHERE o.order_id = ? AND pr.seller_id = ?
    ");
    $stmt->execute([$order_id, $seller_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        APIAuth::sendError(404, 'Order not found');
    }
    
    // Format order
    $order['id'] = (int)$order['id'];
    $order['product_id'] = (int)$order['product_id'];
    $order['unit_price'] = (float)$order['unit_price'];
    $order['quantity'] = (int)$order['quantity'];
    $order['total_amount'] = (float)$order['total_amount'];
    $order['paid_amount'] = (float)$order['paid_amount'];
    $order['customer_id'] = (int)$order['customer_id'];
    
    APIAuth::sendSuccess($order);
}

/**
 * PUT /api/v1/orders/{id} - Update order status
 */
function updateOrderStatus($order_id) {
    global $pdo;
    
    if (!$order_id) {
        APIAuth::sendError(400, 'Order ID is required');
    }
    
    APIAuth::requirePermission('orders:write');
    $seller_id = APIAuth::getSellerId();
    
    // Verify ownership
    $stmt = $pdo->prepare("
        SELECT o.order_id, o.order_status 
        FROM tbl_order o
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE o.order_id = ? AND pr.seller_id = ?
    ");
    $stmt->execute([$order_id, $seller_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        APIAuth::sendError(404, 'Order not found');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || empty($input['status'])) {
        APIAuth::sendError(400, 'Status is required');
    }
    
    $allowed_statuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Completed', 'Cancelled'];
    if (!in_array($input['status'], $allowed_statuses)) {
        APIAuth::sendError(400, 'Invalid status. Allowed: ' . implode(', ', $allowed_statuses));
    }
    
    // Update order status
    $updates = ['order_status = ?'];
    $params = [$input['status']];
    
    // Set date fields based on status
    switch ($input['status']) {
        case 'Shipped':
            $updates[] = 'shipped_date = NOW()';
            break;
        case 'Completed':
            $updates[] = 'completed_date = NOW()';
            break;
        case 'Cancelled':
            $updates[] = 'cancelled_date = NOW()';
            break;
    }
    
    $params[] = $order_id;
    
    $sql = "UPDATE tbl_order SET " . implode(', ', $updates) . " WHERE order_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    APIAuth::sendSuccess([
        'id' => $order_id,
        'status' => $input['status'],
        'message' => 'Order status updated successfully'
    ]);
}
