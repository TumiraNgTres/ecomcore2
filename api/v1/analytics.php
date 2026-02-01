<?php
/**
 * Analytics API Endpoint
 * 
 * GET    /api/v1/analytics          - Get analytics summary
 * GET    /api/v1/analytics/revenue  - Get revenue data
 * GET    /api/v1/analytics/metrics  - Get business metrics
 */

require_once('auth.php');

$start_time = microtime(true);
$method = $_SERVER['REQUEST_METHOD'];

// Only GET is allowed
if ($method !== 'GET') {
    APIAuth::sendError(405, 'Method not allowed');
}

// Authenticate
$seller_id = api_authenticate('analytics:read');

// Extract sub-resource from URL
$sub_resource = null;
$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);
if (preg_match('/\/analytics\/(\w+)/', $path, $matches)) {
    $sub_resource = $matches[1];
}

// Register request for logging (will be logged on shutdown)
APIAuth::setStartTime($start_time);
APIAuth::registerRequest('/api/v1/analytics' . ($sub_resource ? "/$sub_resource" : ''), $method);

// Get date parameters
$period = isset($_GET['period']) ? $_GET['period'] : 'last_30_days';
$allowed_periods = ['last_7_days', 'last_30_days', 'last_90_days', 'this_month', 'last_month', 'this_year'];
if (!in_array($period, $allowed_periods)) {
    $period = 'last_30_days';
}

// Calculate date range
$date_range = getDateRange($period);
$start_date = $date_range['start'];
$end_date = $date_range['end'];

// Route to appropriate handler
switch ($sub_resource) {
    case 'revenue':
        getRevenueData($start_date, $end_date);
        break;
    case 'metrics':
        getBusinessMetrics($start_date, $end_date);
        break;
    case 'customers':
        getCustomerAnalytics($start_date, $end_date);
        break;
    default:
        getAnalyticsSummary($start_date, $end_date);
}

/**
 * Calculate date range based on period
 */
function getDateRange($period) {
    $end = date('Y-m-d');
    
    switch ($period) {
        case 'last_7_days':
            $start = date('Y-m-d', strtotime('-7 days'));
            break;
        case 'last_30_days':
            $start = date('Y-m-d', strtotime('-30 days'));
            break;
        case 'last_90_days':
            $start = date('Y-m-d', strtotime('-90 days'));
            break;
        case 'this_month':
            $start = date('Y-m-01');
            break;
        case 'last_month':
            $start = date('Y-m-01', strtotime('first day of last month'));
            $end = date('Y-m-t', strtotime('last day of last month'));
            break;
        case 'this_year':
            $start = date('Y-01-01');
            break;
        default:
            $start = date('Y-m-d', strtotime('-30 days'));
    }
    
    return ['start' => $start, 'end' => $end];
}

/**
 * GET /api/v1/analytics - Full analytics summary
 */
function getAnalyticsSummary($start_date, $end_date) {
    global $pdo;
    $seller_id = APIAuth::getSellerId();
    
    // Revenue summary
    $stmt = $pdo->prepare("
        SELECT 
            COALESCE(SUM(p.paid_amount), 0) as total_revenue,
            COUNT(DISTINCT p.payment_id) as total_orders,
            COUNT(DISTINCT p.customer_id) as unique_customers
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? 
        AND p.payment_status = 'Completed'
        AND DATE(p.payment_date) BETWEEN ? AND ?
    ");
    $stmt->execute([$seller_id, $start_date, $end_date]);
    $revenue = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Products summary
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_products,
            SUM(CASE WHEN p_is_active = 1 THEN 1 ELSE 0 END) as active_products,
            SUM(CASE WHEN p_qty = 0 AND p_is_active = 1 THEN 1 ELSE 0 END) as out_of_stock,
            SUM(CASE WHEN p_qty < 10 AND p_qty > 0 AND p_is_active = 1 THEN 1 ELSE 0 END) as low_stock
        FROM tbl_product
        WHERE seller_id = ?
    ");
    $stmt->execute([$seller_id]);
    $products = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Orders by status
    $stmt = $pdo->prepare("
        SELECT 
            o.order_status,
            COUNT(*) as count
        FROM tbl_order o
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        INNER JOIN tbl_payment p ON o.payment_id = p.payment_id
        WHERE pr.seller_id = ?
        AND DATE(p.payment_date) BETWEEN ? AND ?
        GROUP BY o.order_status
    ");
    $stmt->execute([$seller_id, $start_date, $end_date]);
    $order_statuses = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    // Top selling products
    $stmt = $pdo->prepare("
        SELECT 
            pr.p_id as product_id,
            pr.p_name as product_name,
            SUM(o.quantity) as units_sold,
            SUM(o.unit_price * o.quantity) as revenue
        FROM tbl_order o
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        INNER JOIN tbl_payment p ON o.payment_id = p.payment_id
        WHERE pr.seller_id = ?
        AND p.payment_status = 'Completed'
        AND DATE(p.payment_date) BETWEEN ? AND ?
        GROUP BY pr.p_id
        ORDER BY units_sold DESC
        LIMIT 5
    ");
    $stmt->execute([$seller_id, $start_date, $end_date]);
    $top_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($top_products as &$prod) {
        $prod['product_id'] = (int)$prod['product_id'];
        $prod['units_sold'] = (int)$prod['units_sold'];
        $prod['revenue'] = (float)$prod['revenue'];
    }
    
    APIAuth::sendSuccess([
        'period' => [
            'start_date' => $start_date,
            'end_date' => $end_date
        ],
        'revenue' => [
            'total' => (float)$revenue['total_revenue'],
            'orders' => (int)$revenue['total_orders'],
            'average_order_value' => $revenue['total_orders'] > 0 
                ? round($revenue['total_revenue'] / $revenue['total_orders'], 2) 
                : 0,
            'unique_customers' => (int)$revenue['unique_customers']
        ],
        'products' => [
            'total' => (int)$products['total_products'],
            'active' => (int)$products['active_products'],
            'out_of_stock' => (int)$products['out_of_stock'],
            'low_stock' => (int)$products['low_stock']
        ],
        'orders_by_status' => $order_statuses,
        'top_products' => $top_products
    ]);
}

/**
 * GET /api/v1/analytics/revenue - Revenue data over time
 */
function getRevenueData($start_date, $end_date) {
    global $pdo;
    $seller_id = APIAuth::getSellerId();
    
    $granularity = isset($_GET['granularity']) ? $_GET['granularity'] : 'daily';
    
    switch ($granularity) {
        case 'weekly':
            $date_format = '%x-W%v';
            $label_format = 'Week %v, %Y';
            break;
        case 'monthly':
            $date_format = '%Y-%m';
            $label_format = '%M %Y';
            break;
        default:
            $date_format = '%Y-%m-%d';
            $label_format = '%b %d';
    }
    
    $stmt = $pdo->prepare("
        SELECT 
            DATE_FORMAT(p.payment_date, ?) as period,
            DATE_FORMAT(p.payment_date, ?) as label,
            COALESCE(SUM(p.paid_amount), 0) as revenue,
            COUNT(DISTINCT p.payment_id) as orders
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ?
        AND p.payment_status = 'Completed'
        AND DATE(p.payment_date) BETWEEN ? AND ?
        GROUP BY period
        ORDER BY period ASC
    ");
    $stmt->execute([$date_format, $label_format, $seller_id, $start_date, $end_date]);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $labels = [];
    $revenue = [];
    $orders = [];
    
    foreach ($data as $row) {
        $labels[] = $row['label'];
        $revenue[] = (float)$row['revenue'];
        $orders[] = (int)$row['orders'];
    }
    
    APIAuth::sendSuccess([
        'period' => ['start_date' => $start_date, 'end_date' => $end_date],
        'granularity' => $granularity,
        'labels' => $labels,
        'revenue' => $revenue,
        'orders' => $orders,
        'totals' => [
            'revenue' => array_sum($revenue),
            'orders' => array_sum($orders)
        ]
    ]);
}

/**
 * GET /api/v1/analytics/metrics - Business metrics
 */
function getBusinessMetrics($start_date, $end_date) {
    global $pdo;
    $seller_id = APIAuth::getSellerId();
    
    // Total revenue and orders
    $stmt = $pdo->prepare("
        SELECT 
            COALESCE(SUM(p.paid_amount), 0) as total_revenue,
            COUNT(DISTINCT p.payment_id) as total_orders
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
        AND DATE(p.payment_date) BETWEEN ? AND ?
    ");
    $stmt->execute([$seller_id, $start_date, $end_date]);
    $revenue = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Completed orders
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as completed_orders
        FROM tbl_order o
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        INNER JOIN tbl_payment p ON o.payment_id = p.payment_id
        WHERE pr.seller_id = ? AND o.order_status = 'Completed'
        AND DATE(p.payment_date) BETWEEN ? AND ?
    ");
    $stmt->execute([$seller_id, $start_date, $end_date]);
    $completed = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Refund/cancel rate
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as cancelled_orders
        FROM tbl_order o
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        INNER JOIN tbl_payment p ON o.payment_id = p.payment_id
        WHERE pr.seller_id = ? AND o.order_status IN ('Cancelled', 'Refunded')
        AND DATE(p.payment_date) BETWEEN ? AND ?
    ");
    $stmt->execute([$seller_id, $start_date, $end_date]);
    $cancelled = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Average rating
    $stmt = $pdo->prepare("
        SELECT AVG(r.rating) as avg_rating, COUNT(*) as review_count
        FROM tbl_rating r
        INNER JOIN tbl_product pr ON r.p_id = pr.p_id
        WHERE pr.seller_id = ?
        AND DATE(r.posting_date) BETWEEN ? AND ?
    ");
    $stmt->execute([$seller_id, $start_date, $end_date]);
    $ratings = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $total_orders = (int)$revenue['total_orders'];
    $cancelled_orders = (int)$cancelled['cancelled_orders'];
    
    APIAuth::sendSuccess([
        'period' => ['start_date' => $start_date, 'end_date' => $end_date],
        'metrics' => [
            'total_revenue' => (float)$revenue['total_revenue'],
            'total_orders' => $total_orders,
            'average_order_value' => $total_orders > 0 ? round($revenue['total_revenue'] / $total_orders, 2) : 0,
            'completed_orders' => (int)$completed['completed_orders'],
            'order_completion_rate' => $total_orders > 0 
                ? round(($completed['completed_orders'] / $total_orders) * 100, 2) 
                : 0,
            'cancelled_orders' => $cancelled_orders,
            'cancellation_rate' => $total_orders > 0 
                ? round(($cancelled_orders / $total_orders) * 100, 2) 
                : 0,
            'average_rating' => $ratings['avg_rating'] ? round($ratings['avg_rating'], 2) : null,
            'review_count' => (int)$ratings['review_count']
        ]
    ]);
}

/**
 * GET /api/v1/analytics/customers - Customer analytics
 */
function getCustomerAnalytics($start_date, $end_date) {
    global $pdo;
    $seller_id = APIAuth::getSellerId();
    
    // New customers (first purchase from this seller was in the date range)
    $stmt = $pdo->prepare("
        SELECT COUNT(DISTINCT p.customer_id) as new_customers
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ?
        AND p.payment_status = 'Completed'
        AND p.customer_id NOT IN (
            SELECT DISTINCT p2.customer_id
            FROM tbl_payment p2
            INNER JOIN tbl_order o2 ON p2.payment_id = o2.payment_id
            INNER JOIN tbl_product pr2 ON o2.product_id = pr2.p_id
            WHERE pr2.seller_id = ?
            AND p2.payment_status = 'Completed'
            AND DATE(p2.payment_date) < ?
        )
        AND DATE(p.payment_date) BETWEEN ? AND ?
    ");
    $stmt->execute([$seller_id, $seller_id, $start_date, $start_date, $end_date]);
    $new = $stmt->fetch(PDO::FETCH_ASSOC);

    
    // Total unique customers in period
    $stmt = $pdo->prepare("
        SELECT COUNT(DISTINCT p.customer_id) as total_customers
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ?
        AND p.payment_status = 'Completed'
        AND DATE(p.payment_date) BETWEEN ? AND ?
    ");
    $stmt->execute([$seller_id, $start_date, $end_date]);
    $total = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Top customers
    $stmt = $pdo->prepare("
        SELECT 
            c.cust_id as customer_id,
            c.cust_name as customer_name,
            COUNT(DISTINCT p.payment_id) as order_count,
            SUM(p.paid_amount) as total_spent
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        INNER JOIN tbl_customer c ON p.customer_id = c.cust_id
        WHERE pr.seller_id = ?
        AND p.payment_status = 'Completed'
        AND DATE(p.payment_date) BETWEEN ? AND ?
        GROUP BY c.cust_id
        ORDER BY total_spent DESC
        LIMIT 10
    ");
    $stmt->execute([$seller_id, $start_date, $end_date]);
    $top_customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($top_customers as &$cust) {
        $cust['customer_id'] = (int)$cust['customer_id'];
        $cust['order_count'] = (int)$cust['order_count'];
        $cust['total_spent'] = (float)$cust['total_spent'];
    }
    
    APIAuth::sendSuccess([
        'period' => ['start_date' => $start_date, 'end_date' => $end_date],
        'summary' => [
            'total_customers' => (int)$total['total_customers'],
            'new_customers' => (int)$new['new_customers'],
            'returning_customers' => max(0, (int)$total['total_customers'] - (int)$new['new_customers'])
        ],
        'top_customers' => $top_customers
    ]);
}
