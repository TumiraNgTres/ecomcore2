<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once('inc/config.php');
require_once('inc/analytics-functions.php');

// Set error handler to catch fatal PHP errors only
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    // Only catch fatal errors, not warnings
    if ($errno === E_ERROR || $errno === E_PARSE || $errno === E_CORE_ERROR || $errno === E_COMPILE_ERROR) {
        throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
    }
    return false; // Let other errors be handled normally
});

header('Content-Type: application/json');

// Check if seller is logged in
if(!isset($_SESSION['seller'])) {
    echo json_encode(array('success' => false, 'error' => 'Not authenticated'));
    exit;
}

$seller_id = $_SESSION['seller']['seller_id'];
$action = isset($_GET['action']) ? $_GET['action'] : 'get_metrics';

// Get date range parameters
$period_type = isset($_GET['period_type']) ? $_GET['period_type'] : 'last_30_days';
$custom_start = isset($_GET['custom_start']) ? $_GET['custom_start'] : null;
$custom_end = isset($_GET['custom_end']) ? $_GET['custom_end'] : null;
$granularity = isset($_GET['granularity']) ? $_GET['granularity'] : 'daily'; // daily, weekly, monthly, quarterly, yearly

try {
    $date_range = getDateRange($period_type, $custom_start, $custom_end);
    $start_date = $date_range['start'];
    $end_date = $date_range['end'];

    // Get previous period for comparison
    $prev_date_range = getPreviousPeriodDateRange($period_type, $start_date, $end_date);
    $prev_start_date = $prev_date_range['start'];
    $prev_end_date = $prev_date_range['end'];

    switch ($action) {
    case 'get_metrics':
        // Calculate all metrics
        $metrics = array(
            'cac' => calculateCAC($pdo, $seller_id, $start_date, $end_date),
            'conversion_rate' => calculateConversionRate($pdo, $seller_id, $start_date, $end_date),
            'clv' => calculateCLV($pdo, $seller_id, $start_date, $end_date),
            'churn_rate' => calculateChurnRate($pdo, $seller_id, $start_date, $end_date),
            'abandoned_cart_rate' => calculateAbandonedCartRate($pdo, $seller_id, $start_date, $end_date),
            'order_completion_rate' => calculateOrderCompletionRate($pdo, $seller_id, $start_date, $end_date),
            'customer_retention_rate' => calculateCustomerRetentionRate($pdo, $seller_id, $start_date, $end_date),
            'refund_return_rate' => calculateRefundReturnRate($pdo, $seller_id, $start_date, $end_date),
            'csat' => calculateCSAT($pdo, $seller_id, $start_date, $end_date),
            'nps' => calculateNPS($pdo, $seller_id, $start_date, $end_date)
        );
        
        // Calculate previous period metrics for comparison
        $prev_metrics = array(
            'cac' => calculateCAC($pdo, $seller_id, $prev_start_date, $prev_end_date),
            'conversion_rate' => calculateConversionRate($pdo, $seller_id, $prev_start_date, $prev_end_date),
            'clv' => calculateCLV($pdo, $seller_id, $prev_start_date, $prev_end_date),
            'churn_rate' => calculateChurnRate($pdo, $seller_id, $prev_start_date, $prev_end_date),
            'abandoned_cart_rate' => calculateAbandonedCartRate($pdo, $seller_id, $prev_start_date, $prev_end_date),
            'order_completion_rate' => calculateOrderCompletionRate($pdo, $seller_id, $prev_start_date, $prev_end_date),
            'customer_retention_rate' => calculateCustomerRetentionRate($pdo, $seller_id, $prev_start_date, $prev_end_date),
            'refund_return_rate' => calculateRefundReturnRate($pdo, $seller_id, $prev_start_date, $prev_end_date),
            'csat' => calculateCSAT($pdo, $seller_id, $prev_start_date, $prev_end_date),
            'nps' => calculateNPS($pdo, $seller_id, $prev_start_date, $prev_end_date)
        );
        
        // Calculate trends (percentage change)
        $trends = array();
        foreach ($metrics as $key => $value) {
            $prev_value = $prev_metrics[$key];
            if ($prev_value > 0) {
                $change = (($value - $prev_value) / $prev_value) * 100;
            } else {
                $change = $value > 0 ? 100 : 0;
            }
            $trends[$key] = round($change, 2);
        }
        
        // Get revenue data
        $revenue_params = array($seller_id, $start_date, $end_date);
        $statement = $pdo->prepare("
            SELECT SUM(p.paid_amount) as total_revenue, COUNT(DISTINCT p.payment_id) as total_orders
            FROM tbl_payment p
            INNER JOIN tbl_order o ON p.payment_id = o.payment_id
            INNER JOIN tbl_product pr ON o.product_id = pr.p_id
            WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
            AND p.payment_date BETWEEN ? AND ?
        ");
        $statement->execute($revenue_params);
        $revenue_data = $statement->fetch(PDO::FETCH_ASSOC);
        $total_revenue = $revenue_data['total_revenue'] ? $revenue_data['total_revenue'] : 0;
        $total_orders = $revenue_data['total_orders'] ? $revenue_data['total_orders'] : 0;
        
        // Get previous period revenue
        $prev_revenue_params = array($seller_id, $prev_start_date, $prev_end_date);
        $statement = $pdo->prepare("
            SELECT SUM(p.paid_amount) as total_revenue
            FROM tbl_payment p
            INNER JOIN tbl_order o ON p.payment_id = o.payment_id
            INNER JOIN tbl_product pr ON o.product_id = pr.p_id
            WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
            AND p.payment_date BETWEEN ? AND ?
        ");
        $statement->execute($prev_revenue_params);
        $prev_revenue_data = $statement->fetch(PDO::FETCH_ASSOC);
        $prev_total_revenue = $prev_revenue_data['total_revenue'] ? $prev_revenue_data['total_revenue'] : 0;
        
        $revenue_trend = 0;
        if ($prev_total_revenue > 0) {
            $revenue_trend = (($total_revenue - $prev_total_revenue) / $prev_total_revenue) * 100;
        } elseif ($total_revenue > 0) {
            $revenue_trend = 100;
        }
        
        echo json_encode(array(
            'success' => true,
            'metrics' => $metrics,
            'prev_metrics' => $prev_metrics,
            'trends' => $trends,
            'revenue' => array(
                'total' => round($total_revenue, 2),
                'orders' => $total_orders,
                'trend' => round($revenue_trend, 2)
            ),
            'date_range' => array(
                'start' => $start_date,
                'end' => $end_date,
                'prev_start' => $prev_start_date,
                'prev_end' => $prev_end_date
            )
        ));
        break;
        
    case 'get_revenue_chart':
        // Get revenue data by granularity
        $chart_data = getRevenueChartData($pdo, $seller_id, $start_date, $end_date, $granularity);
        echo json_encode(array('success' => true, 'data' => $chart_data));
        break;
        
    case 'get_conversion_funnel':
        // Get conversion funnel data
        $funnel_data = getConversionFunnelData($pdo, $seller_id, $start_date, $end_date);
        echo json_encode(array('success' => true, 'data' => $funnel_data));
        break;
        
    case 'get_customer_analytics':
        // Get customer analytics data
        $customer_data = getCustomerAnalyticsData($pdo, $seller_id, $start_date, $end_date);
        echo json_encode(array('success' => true, 'data' => $customer_data));
        break;
        
    case 'get_social_media':
        // Get social media metrics
        $social_data = getSocialMediaData($pdo, $seller_id, $start_date, $end_date);
        echo json_encode(array('success' => true, 'data' => $social_data));
        break;
        
    default:
        echo json_encode(array('success' => false, 'error' => 'Invalid action'));
        break;
    }
} catch (Exception $e) {
    echo json_encode(array(
        'success' => false, 
        'error' => 'Error: ' . $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ));
}

/**
 * Get revenue chart data by granularity
 */
function getRevenueChartData($pdo, $seller_id, $start_date, $end_date, $granularity) {
    $labels = array();
    $revenue = array();
    $orders = array();
    
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $interval = null;
    $format = '';
    
    switch ($granularity) {
        case 'daily':
            $interval = new DateInterval('P1D');
            $format = 'M d';
            break;
        case 'weekly':
            $interval = new DateInterval('P1W');
            $format = 'M d, Y';
            break;
        case 'monthly':
            $interval = new DateInterval('P1M');
            $format = 'M Y';
            break;
        case 'quarterly':
            $interval = new DateInterval('P3M');
            $format = 'Q Y';
            break;
        case 'yearly':
            $interval = new DateInterval('P1Y');
            $format = 'Y';
            break;
        default:
            $interval = new DateInterval('P1D');
            $format = 'M d';
    }
    
    // Include end date in period
    $end_inclusive = clone $end;
    $end_inclusive->modify('+1 day');
    $period = new DatePeriod($start, $interval, $end_inclusive);
    
    foreach ($period as $date) {
        $date_clone = clone $date;
        $period_start = $date_clone->format('Y-m-d');
        $period_end = $period_start;
        
        if ($granularity == 'daily') {
            $period_end = $period_start;
        } elseif ($granularity == 'weekly') {
            $period_end = $date_clone->modify('+6 days')->format('Y-m-d');
        } elseif ($granularity == 'monthly') {
            $period_end = $date_clone->modify('last day of this month')->format('Y-m-d');
        } elseif ($granularity == 'quarterly') {
            $period_end = $date_clone->modify('last day of +2 months')->format('Y-m-d');
        } elseif ($granularity == 'yearly') {
            $period_end = $date_clone->modify('last day of December')->format('Y-m-d');
        }
        
        $labels[] = $date->format($format);
        
        $statement = $pdo->prepare("
            SELECT SUM(p.paid_amount) as revenue, COUNT(DISTINCT p.payment_id) as orders
            FROM tbl_payment p
            INNER JOIN tbl_order o ON p.payment_id = o.payment_id
            INNER JOIN tbl_product pr ON o.product_id = pr.p_id
            WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
            AND DATE(p.payment_date) BETWEEN ? AND ?
        ");
        $statement->execute(array($seller_id, $period_start, $period_end));
        $data = $statement->fetch(PDO::FETCH_ASSOC);
        
        $revenue[] = $data['revenue'] ? round($data['revenue'], 2) : 0;
        $orders[] = $data['orders'] ? $data['orders'] : 0;
    }
    
    return array(
        'labels' => $labels,
        'revenue' => $revenue,
        'orders' => $orders
    );
}

/**
 * Get conversion funnel data
 */
function getConversionFunnelData($pdo, $seller_id, $start_date, $end_date) {
    // Visitors (approximated by cart creations)
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT cart_id) as visitors
        FROM tbl_abandoned_cart
        WHERE seller_id = ? AND created_at BETWEEN ? AND ?
    ");
    $statement->execute(array($seller_id, $start_date . ' 00:00:00', $end_date . ' 23:59:59'));
    $visitors_data = $statement->fetch(PDO::FETCH_ASSOC);
    $visitors = $visitors_data['visitors'] ? $visitors_data['visitors'] : 0;
    
    // Carts created
    $carts_created = $visitors;
    
    // Orders started
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT p.payment_id) as orders_started
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND p.payment_date BETWEEN ? AND ?
    ");
    $statement->execute(array($seller_id, $start_date, $end_date));
    $orders_data = $statement->fetch(PDO::FETCH_ASSOC);
    $orders_started = $orders_data['orders_started'] ? $orders_data['orders_started'] : 0;
    
    // Orders completed
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT p.payment_id) as orders_completed
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
        AND p.payment_date BETWEEN ? AND ?
    ");
    $statement->execute(array($seller_id, $start_date, $end_date));
    $completed_data = $statement->fetch(PDO::FETCH_ASSOC);
    $orders_completed = $completed_data['orders_completed'] ? $completed_data['orders_completed'] : 0;
    
    return array(
        'visitors' => $visitors,
        'carts_created' => $carts_created,
        'orders_started' => $orders_started,
        'orders_completed' => $orders_completed
    );
}

/**
 * Get customer analytics data
 */
function getCustomerAnalyticsData($pdo, $seller_id, $start_date, $end_date) {
    // New customers
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT c.cust_id) as new_customers
        FROM tbl_customer c
        INNER JOIN tbl_payment p ON c.cust_id = p.customer_id
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND c.first_purchase_date BETWEEN ? AND ?
    ");
    $statement->execute(array($seller_id, $start_date, $end_date));
    $new_data = $statement->fetch(PDO::FETCH_ASSOC);
    $new_customers = $new_data['new_customers'] ? $new_data['new_customers'] : 0;
    
    // Returning customers
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT p.customer_id) as returning_customers
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
        AND p.payment_date BETWEEN ? AND ?
        AND p.customer_id IN (
            SELECT customer_id
            FROM tbl_payment p2
            INNER JOIN tbl_order o2 ON p2.payment_id = o2.payment_id
            INNER JOIN tbl_product pr2 ON o2.product_id = pr2.p_id
            WHERE pr2.seller_id = ? AND p2.payment_status = 'Completed'
            AND p2.payment_date < ?
            GROUP BY customer_id
        )
    ");
    $statement->execute(array($seller_id, $start_date, $end_date, $seller_id, $start_date));
    $returning_data = $statement->fetch(PDO::FETCH_ASSOC);
    $returning_customers = $returning_data['returning_customers'] ? $returning_data['returning_customers'] : 0;
    
    // Total customers
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT p.customer_id) as total_customers
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
        AND p.payment_date BETWEEN ? AND ?
    ");
    $statement->execute(array($seller_id, $start_date, $end_date));
    $total_data = $statement->fetch(PDO::FETCH_ASSOC);
    $total_customers = $total_data['total_customers'] ? $total_data['total_customers'] : 0;
    
    return array(
        'new_customers' => $new_customers,
        'returning_customers' => $returning_customers,
        'total_customers' => $total_customers
    );
}

/**
 * Get social media data
 */
function getSocialMediaData($pdo, $seller_id, $start_date, $end_date) {
    $statement = $pdo->prepare("
        SELECT 
            platform,
            SUM(followers) as total_followers,
            SUM(engagement) as total_engagement,
            SUM(reach) as total_reach,
            SUM(impressions) as total_impressions,
            SUM(clicks) as total_clicks
        FROM tbl_social_media_metrics
        WHERE seller_id = ? AND date BETWEEN ? AND ?
        GROUP BY platform
    ");
    $statement->execute(array($seller_id, $start_date, $end_date));
    $results = $statement->fetchAll(PDO::FETCH_ASSOC);
    
    $platforms = array();
    foreach ($results as $row) {
        $platforms[$row['platform']] = array(
            'followers' => $row['total_followers'],
            'engagement' => $row['total_engagement'],
            'reach' => $row['total_reach'],
            'impressions' => $row['total_impressions'],
            'clicks' => $row['total_clicks']
        );
    }
    
    return $platforms;
}

?>

