<?php
/**
 * Customers API Endpoint
 * 
 * GET    /api/v1/customers          - List customers
 * GET    /api/v1/customers/{id}     - Get single customer
 */

require_once('auth.php');

$start_time = microtime(true);
$method = $_SERVER['REQUEST_METHOD'];

// Only GET is allowed
if ($method !== 'GET') {
    APIAuth::sendError(405, 'Method not allowed');
}

// Authenticate
$seller_id = api_authenticate('customers:read');

// Extract customer ID from URL if present
$customer_id = null;
$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);
if (preg_match('/\/customers\/(\d+)/', $path, $matches)) {
    $customer_id = (int)$matches[1];
}

// Register request for logging (will be logged on shutdown)
APIAuth::setStartTime($start_time);
APIAuth::registerRequest('/api/v1/customers' . ($customer_id ? "/$customer_id" : ''), $method);

if ($customer_id) {
    getCustomer($customer_id);
} else {
    getCustomers();
}

/**
 * GET /api/v1/customers - List customers who purchased from this seller
 */
function getCustomers() {
    global $pdo;
    $seller_id = APIAuth::getSellerId();
    
    // Pagination
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $limit = isset($_GET['limit']) ? min(100, max(1, (int)$_GET['limit'])) : 20;
    $offset = ($page - 1) * $limit;
    
    // Search
    $search_clause = '';
    $search_param = [];
    if (!empty($_GET['search'])) {
        $search_clause = 'AND (c.cust_name LIKE ? OR c.cust_email LIKE ?)';
        $search_term = '%' . $_GET['search'] . '%';
        $search_param = [$search_term, $search_term];
    }
    
    // Get total count of unique customers
    $stmt = $pdo->prepare("
        SELECT COUNT(DISTINCT c.cust_id) as total
        FROM tbl_customer c
        INNER JOIN tbl_payment p ON c.cust_id = p.customer_id
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
        $search_clause
    ");
    $stmt->execute(array_merge([$seller_id], $search_param));
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Get customers
    $stmt = $pdo->prepare("
        SELECT 
            c.cust_id as id,
            c.cust_name as name,
            c.cust_email as email,
            c.cust_phone as phone,
            c.cust_city as city,
            c.cust_country as country,
            MIN(p.payment_date) as first_purchase_date,
            MAX(p.payment_date) as last_purchase_date,
            COUNT(DISTINCT p.payment_id) as order_count,
            COALESCE(SUM(p.paid_amount), 0) as total_spent
        FROM tbl_customer c
        INNER JOIN tbl_payment p ON c.cust_id = p.customer_id
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
        $search_clause
        GROUP BY c.cust_id
        ORDER BY total_spent DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->execute(array_merge([$seller_id], $search_param, [$limit, $offset]));
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format customers
    foreach ($customers as &$customer) {
        $customer['id'] = (int)$customer['id'];
        $customer['order_count'] = (int)$customer['order_count'];
        $customer['total_spent'] = (float)$customer['total_spent'];
    }
    
    APIAuth::sendSuccess($customers, [
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => (int)$total,
            'total_pages' => ceil($total / $limit)
        ]
    ]);
}

/**
 * GET /api/v1/customers/{id} - Get single customer details
 */
function getCustomer($customer_id) {
    global $pdo;
    $seller_id = APIAuth::getSellerId();
    
    // Get customer info (only if they've purchased from this seller)
    $stmt = $pdo->prepare("
        SELECT 
            c.cust_id as id,
            c.cust_name as name,
            c.cust_email as email,
            c.cust_phone as phone,
            c.cust_address as address,
            c.cust_city as city,
            c.cust_state as state,
            c.cust_zip as zip,
            c.cust_country as country,
            MIN(p.payment_date) as first_purchase_date,
            MAX(p.payment_date) as last_purchase_date,
            COUNT(DISTINCT p.payment_id) as order_count,
            COALESCE(SUM(p.paid_amount), 0) as total_spent
        FROM tbl_customer c
        INNER JOIN tbl_payment p ON c.cust_id = p.customer_id
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE c.cust_id = ? AND pr.seller_id = ? AND p.payment_status = 'Completed'
        GROUP BY c.cust_id
    ");
    $stmt->execute([$customer_id, $seller_id]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$customer) {
        APIAuth::sendError(404, 'Customer not found or has not purchased from your store');
    }
    
    // Get recent orders
    $stmt = $pdo->prepare("
        SELECT 
            o.order_id as id,
            pr.p_name as product_name,
            o.quantity,
            o.unit_price,
            (o.quantity * o.unit_price) as total,
            o.order_status as status,
            p.payment_date as order_date
        FROM tbl_order o
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        INNER JOIN tbl_payment p ON o.payment_id = p.payment_id
        WHERE p.customer_id = ? AND pr.seller_id = ?
        ORDER BY p.payment_date DESC
        LIMIT 10
    ");
    $stmt->execute([$customer_id, $seller_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($orders as &$order) {
        $order['id'] = (int)$order['id'];
        $order['quantity'] = (int)$order['quantity'];
        $order['unit_price'] = (float)$order['unit_price'];
        $order['total'] = (float)$order['total'];
    }
    
    // Format customer
    $customer['id'] = (int)$customer['id'];
    $customer['order_count'] = (int)$customer['order_count'];
    $customer['total_spent'] = (float)$customer['total_spent'];
    $customer['recent_orders'] = $orders;
    
    APIAuth::sendSuccess($customer);
}
