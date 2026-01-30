<?php
/**
 * Analytics Functions
 * Reusable calculation functions for all analytics metrics
 */

// Load helper functions for safe database operations
require_once('analytics-helper.php');

/**
 * Calculate Customer Acquisition Cost (CAC)
 * CAC = Total Marketing Costs / New Customers
 */
function calculateCAC($pdo, $seller_id, $start_date = null, $end_date = null) {
    $params = array($seller_id);
    $date_where = '';
    
    if ($start_date && $end_date) {
        $date_where = " AND date BETWEEN ? AND ?";
        $params[] = $start_date;
        $params[] = $end_date;
    }
    
    
    // Get total marketing costs (returns 0 if table doesn't exist)
    $total_costs = 0;
    if (tableExists($pdo, 'tbl_marketing_costs')) {
        try {
            $statement = $pdo->prepare("SELECT SUM(amount) as total_costs FROM tbl_marketing_costs WHERE seller_id = ?" . $date_where);
            $statement->execute($params);
            $costs_data = $statement->fetch(PDO::FETCH_ASSOC);
            $total_costs = $costs_data['total_costs'] ? floatval($costs_data['total_costs']) : 0;
        } catch (PDOException $e) {
            error_log("Error calculating marketing costs: " . $e->getMessage());
            $total_costs = 0;
        }
    }
    
    // Get new customers in the same period
    $customer_params = array($seller_id);
    $customer_date_where = '';
    if ($start_date && $end_date) {
        $customer_date_where = " AND first_purchase_date BETWEEN ? AND ?";
        $customer_params[] = $start_date;
        $customer_params[] = $end_date;
    } else {
        // If no date range, get customers who made first purchase in the period
        $customer_date_where = " AND first_purchase_date IS NOT NULL";
    }
    
    // Get customers who purchased from this seller's products
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT c.cust_id) as new_customers
        FROM tbl_customer c
        INNER JOIN tbl_payment p ON c.cust_id = p.customer_id
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND c.first_purchase_date = (
            SELECT MIN(p2.payment_date)
            FROM tbl_payment p2
            INNER JOIN tbl_order o2 ON p2.payment_id = o2.payment_id
            INNER JOIN tbl_product pr2 ON o2.product_id = pr2.p_id
            WHERE p2.customer_id = c.cust_id AND pr2.seller_id = ?
        )
        " . str_replace('first_purchase_date', 'p.payment_date', $customer_date_where)
    );
    
    $customer_params[] = $seller_id; // Add seller_id again for subquery
    $statement->execute($customer_params);
    $customers_data = $statement->fetch(PDO::FETCH_ASSOC);
    $new_customers = $customers_data['new_customers'] ? $customers_data['new_customers'] : 0;
    
    if ($new_customers > 0) {
        return round($total_costs / $new_customers, 2);
    }
    return 0;
}

/**
 * Calculate Conversion Rate
 * Conversion Rate = (Completed Orders / Total Visitors) × 100
 * Note: Since we don't track visitors, we'll use started orders as proxy
 */
function calculateConversionRate($pdo, $seller_id, $start_date = null, $end_date = null) {
    $params = array($seller_id);
    $date_where = '';
    
    if ($start_date && $end_date) {
        $date_where = " AND p.payment_date BETWEEN ? AND ?";
        $params[] = $start_date;
        $params[] = $end_date;
    }
    
    // Get completed orders
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT p.payment_id) as completed_orders
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
        " . $date_where
    );
    $statement->execute($params);
    $completed_data = $statement->fetch(PDO::FETCH_ASSOC);
    $completed_orders = $completed_data['completed_orders'] ? $completed_data['completed_orders'] : 0;
    
    // Get total orders (started orders)
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT p.payment_id) as total_orders
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ?
        " . $date_where
    );
    $statement->execute($params);
    $total_data = $statement->fetch(PDO::FETCH_ASSOC);
    $total_orders = $total_data['total_orders'] ? $total_data['total_orders'] : 0;
    
    if ($total_orders > 0) {
        return round(($completed_orders / $total_orders) * 100, 2);
    }
    return 0;
}

/**
 * Calculate Customer Lifetime Value (CLV)
 * CLV = Average Order Value × Purchase Frequency × Customer Lifespan
 */
function calculateCLV($pdo, $seller_id, $start_date = null, $end_date = null) {
    $params = array($seller_id);
    $date_where = '';
    
    if ($start_date && $end_date) {
        $date_where = " AND p.payment_date BETWEEN ? AND ?";
        $params[] = $start_date;
        $params[] = $end_date;
    }
    
    // Get average order value
    $statement = $pdo->prepare("
        SELECT AVG(p.paid_amount) as avg_order_value
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
        " . $date_where
    );
    $statement->execute($params);
    $aov_data = $statement->fetch(PDO::FETCH_ASSOC);
    $avg_order_value = $aov_data['avg_order_value'] ? $aov_data['avg_order_value'] : 0;
    
    // Get average purchase frequency (orders per customer per year)
    // Using NULLIF to prevent division by zero
    $statement = $pdo->prepare("
        SELECT 
            COUNT(DISTINCT p.payment_id) / NULLIF(COUNT(DISTINCT p.customer_id), 0) as avg_frequency
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
        " . $date_where
    );
    $statement->execute($params);
    $freq_data = $statement->fetch(PDO::FETCH_ASSOC);
    $avg_frequency = $freq_data['avg_frequency'] ? floatval($freq_data['avg_frequency']) : 0;
    
    // Get average customer lifespan (in years)
    $statement = $pdo->prepare("
        SELECT AVG(DATEDIFF(COALESCE(c.last_purchase_date, CURDATE()), c.first_purchase_date) / 365.0) as avg_lifespan
        FROM tbl_customer c
        INNER JOIN tbl_payment p ON c.cust_id = p.customer_id
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND c.first_purchase_date IS NOT NULL
        " . $date_where
    );
    $statement->execute($params);
    $lifespan_data = $statement->fetch(PDO::FETCH_ASSOC);
    $avg_lifespan = $lifespan_data['avg_lifespan'] ? $lifespan_data['avg_lifespan'] : 1; // Default to 1 year if no data
    
    $clv = $avg_order_value * $avg_frequency * max($avg_lifespan, 1);
    return round($clv, 2);
}

/**
 * Calculate Customer Churn Rate
 * Churn Rate = (Lost Customers / Total Customers at Start) × 100
 */
function calculateChurnRate($pdo, $seller_id, $start_date = null, $end_date = null) {
    // For simplicity, we'll calculate churn as customers who haven't purchased in the last 90 days
    // compared to customers who purchased in the previous period
    
    $params = array($seller_id);
    
    // Get total active customers (customers who purchased in last 90 days before period)
    $before_date = $start_date ? date('Y-m-d', strtotime($start_date . ' -90 days')) : date('Y-m-d', strtotime('-90 days'));
    
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT p.customer_id) as total_customers
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? 
        AND p.payment_status = 'Completed'
        AND p.payment_date BETWEEN ? AND ?
    ");
    $statement->execute(array($seller_id, $before_date, $start_date ? $start_date : date('Y-m-d')));
    $total_data = $statement->fetch(PDO::FETCH_ASSOC);
    $total_customers = $total_data['total_customers'] ? $total_data['total_customers'] : 0;
    
    // Get lost customers (customers who purchased before but not in the period)
    $end_date_actual = $end_date ? $end_date : date('Y-m-d');
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT lost.customer_id) as lost_customers
        FROM (
            SELECT DISTINCT p.customer_id
            FROM tbl_payment p
            INNER JOIN tbl_order o ON p.payment_id = o.payment_id
            INNER JOIN tbl_product pr ON o.product_id = pr.p_id
            WHERE pr.seller_id = ? 
            AND p.payment_status = 'Completed'
            AND p.payment_date < ?
        ) lost
        WHERE NOT EXISTS (
            SELECT 1
            FROM tbl_payment p2
            INNER JOIN tbl_order o2 ON p2.payment_id = o2.payment_id
            INNER JOIN tbl_product pr2 ON o2.product_id = pr2.p_id
            WHERE pr2.seller_id = ?
            AND p2.customer_id = lost.customer_id
            AND p2.payment_status = 'Completed'
            AND p2.payment_date BETWEEN ? AND ?
        )
    ");
    $statement->execute(array($seller_id, $start_date ? $start_date : date('Y-m-d', strtotime('-90 days')), $seller_id, $start_date ? $start_date : date('Y-m-d', strtotime('-90 days')), $end_date_actual));
    $lost_data = $statement->fetch(PDO::FETCH_ASSOC);
    $lost_customers = $lost_data['lost_customers'] ? $lost_data['lost_customers'] : 0;
    
    if ($total_customers > 0) {
        return round(($lost_customers / $total_customers) * 100, 2);
    }
    return 0;
}

/**
 * Calculate Abandoned Cart Rate
 * Abandoned Cart Rate = (Abandoned Carts / Total Carts Created) × 100
 */
function calculateAbandonedCartRate($pdo, $seller_id, $start_date = null, $end_date = null) {
    $params = array($seller_id);
    $date_where = '';
    
    if ($start_date && $end_date) {
        $date_where = " AND created_at BETWEEN ? AND ?";
        $params[] = $start_date . ' 00:00:00';
        $params[] = $end_date . ' 23:59:59';
    }
    
    
    // Check if abandoned cart table exists
    if (!tableExists($pdo, 'tbl_abandoned_cart')) {
        return 0; // Table doesn't exist, return 0%
    }
    
    try {
        // Get total carts created
        $statement = $pdo->prepare("SELECT COUNT(DISTINCT cart_id) as total_carts FROM tbl_abandoned_cart WHERE seller_id = ?" . $date_where);
        $statement->execute($params);
        $total_data = $statement->fetch(PDO::FETCH_ASSOC);
        $total_carts = $total_data['total_carts'] ? safeInt($total_data['total_carts']) : 0;
        
        // Get abandoned carts (not recovered)
        $abandoned_params = array($seller_id);
        $abandoned_date_where = $date_where;
        if ($start_date && $end_date) {
            $abandoned_params[] = $start_date . ' 00:00:00';
            $abandoned_params[] = $end_date . ' 23:59:59';
        }
        $abandoned_date_where .= " AND recovered_at IS NULL";
        
        $statement = $pdo->prepare("SELECT COUNT(DISTINCT cart_id) as abandoned_carts FROM tbl_abandoned_cart WHERE seller_id = ?" . $abandoned_date_where);
        $statement->execute($abandoned_params);
        $abandoned_data = $statement->fetch(PDO::FETCH_ASSOC);
        $abandoned_carts = $abandoned_data['abandoned_carts'] ? safeInt($abandoned_data['abandoned_carts']) : 0;
        
        if ($total_carts > 0) {
            return round(($abandoned_carts / $total_carts) * 100, 2);
        }
        return 0;
    } catch (PDOException $e) {
        error_log("Error calculating abandoned cart rate: " . $e->getMessage());
        return 0;
    }
}

/**
 * Calculate Order Completion Rate
 * Order Completion Rate = (Completed Orders / Started Orders) × 100
 */
function calculateOrderCompletionRate($pdo, $seller_id, $start_date = null, $end_date = null) {
    $params = array($seller_id);
    $date_where = '';
    
    if ($start_date && $end_date) {
        $date_where = " AND p.payment_date BETWEEN ? AND ?";
        $params[] = $start_date;
        $params[] = $end_date;
    }
    
    // Get completed orders
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT p.payment_id) as completed_orders
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
        " . $date_where
    );
    $statement->execute($params);
    $completed_data = $statement->fetch(PDO::FETCH_ASSOC);
    $completed_orders = $completed_data['completed_orders'] ? $completed_data['completed_orders'] : 0;
    
    // Get total started orders
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT p.payment_id) as total_orders
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ?
        " . $date_where
    );
    $statement->execute($params);
    $total_data = $statement->fetch(PDO::FETCH_ASSOC);
    $total_orders = $total_data['total_orders'] ? $total_data['total_orders'] : 0;
    
    if ($total_orders > 0) {
        return round(($completed_orders / $total_orders) * 100, 2);
    }
    return 0;
}

/**
 * Calculate Customer Retention Rate
 * Retention Rate = (Returning Customers / Total Customers) × 100
 */
function calculateCustomerRetentionRate($pdo, $seller_id, $start_date = null, $end_date = null) {
    $params = array($seller_id);
    $date_where = '';
    
    if ($start_date && $end_date) {
        $date_where = " AND p.payment_date BETWEEN ? AND ?";
        $params[] = $start_date;
        $params[] = $end_date;
    }
    
    // Get total customers
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT p.customer_id) as total_customers
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
        " . $date_where
    );
    $statement->execute($params);
    $total_data = $statement->fetch(PDO::FETCH_ASSOC);
    $total_customers = $total_data['total_customers'] ? $total_data['total_customers'] : 0;
    
    // Get returning customers (customers with more than 1 order)
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT p.customer_id) as returning_customers
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
        " . $date_where . "
        AND p.customer_id IN (
            SELECT customer_id
            FROM tbl_payment p2
            INNER JOIN tbl_order o2 ON p2.payment_id = o2.payment_id
            INNER JOIN tbl_product pr2 ON o2.product_id = pr2.p_id
            WHERE pr2.seller_id = ? AND p2.payment_status = 'Completed'
            GROUP BY customer_id
            HAVING COUNT(DISTINCT p2.payment_id) > 1
        )
    ");
    $params[] = $seller_id; // Add seller_id again for subquery
    $statement->execute($params);
    $returning_data = $statement->fetch(PDO::FETCH_ASSOC);
    $returning_customers = $returning_data['returning_customers'] ? $returning_data['returning_customers'] : 0;
    
    if ($total_customers > 0) {
        return round(($returning_customers / $total_customers) * 100, 2);
    }
    return 0;
}

/**
 * Calculate Refund and Return Rate
 * Refund/Return Rate = (Refunds + Returns / Total Orders) × 100
 */
function calculateRefundReturnRate($pdo, $seller_id, $start_date = null, $end_date = null) {
    $params = array($seller_id);
    $date_where = '';
    
    if ($start_date && $end_date) {
        $date_where = " AND r.created_at BETWEEN ? AND ?";
        $params[] = $start_date . ' 00:00:00';
        $params[] = $end_date . ' 23:59:59';
    }
    
    // Get refunds and returns
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT r.request_id) as refunds_returns
        FROM tbl_return_refund_cancel r
        WHERE r.seller_id = ? 
        AND r.request_type IN ('Return/Refund', 'Cancellation')
        AND r.request_status IN ('Refunded', 'Returning', 'Under Review')
        " . $date_where
    );
    $statement->execute($params);
    $refund_data = $statement->fetch(PDO::FETCH_ASSOC);
    $refunds_returns = $refund_data['refunds_returns'] ? $refund_data['refunds_returns'] : 0;
    
    // Get total orders
    $order_params = array($seller_id);
    $order_date_where = '';
    if ($start_date && $end_date) {
        $order_date_where = " AND p.payment_date BETWEEN ? AND ?";
        $order_params[] = $start_date;
        $order_params[] = $end_date;
    }
    
    $statement = $pdo->prepare("
        SELECT COUNT(DISTINCT p.payment_id) as total_orders
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
        " . $order_date_where
    );
    $statement->execute($order_params);
    $total_data = $statement->fetch(PDO::FETCH_ASSOC);
    $total_orders = $total_data['total_orders'] ? $total_data['total_orders'] : 0;
    
    if ($total_orders > 0) {
        return round(($refunds_returns / $total_orders) * 100, 2);
    }
    return 0;
}

/**
 * Calculate Customer Satisfaction Score (CSAT)
 * CSAT = Average satisfaction score (1-5)
 */
function calculateCSAT($pdo, $seller_id, $start_date = null, $end_date = null) {
    $params = array($seller_id);
    $date_where = '';
    
    if ($start_date && $end_date) {
        $date_where = " AND date BETWEEN ? AND ?";
        $params[] = $start_date;
        $params[] = $end_date;
    }
    
    // Check if customer satisfaction table exists
    if (!tableExists($pdo, 'tbl_customer_satisfaction')) {
        return 0; // Table doesn't exist, return 0
    }
    
    try {
        $statement = $pdo->prepare("
            SELECT AVG(csat_score) as avg_csat
            FROM tbl_customer_satisfaction
            WHERE seller_id = ? AND csat_score IS NOT NULL
            " . $date_where
        );
        $statement->execute($params);
        $csat_data = $statement->fetch(PDO::FETCH_ASSOC);
        $avg_csat = $csat_data['avg_csat'] ? safeFloat($csat_data['avg_csat']) : 0;
        
        return round($avg_csat, 2);
    } catch (PDOException $e) {
        error_log("Error calculating CSAT: " . $e->getMessage());
        return 0;
    }
}

/**
 * Calculate Net Promoter Score (NPS)
 * NPS = % Promoters - % Detractors
 * Promoters: 9-10, Passives: 7-8, Detractors: 0-6
 */
function calculateNPS($pdo, $seller_id, $start_date = null, $end_date = null) {
    $params = array($seller_id);
    $date_where = '';
    
    if ($start_date && $end_date) {
        $date_where = " AND date BETWEEN ? AND ?";
        $params[] = $start_date;
        $params[] = $end_date;
    }
    
    // Check if customer satisfaction table exists
    if (!tableExists($pdo, 'tbl_customer_satisfaction')) {
        return 0; // Table doesn't exist, return 0
    }
    
    try {
        // Get total responses
        $statement = $pdo->prepare("
            SELECT COUNT(*) as total_responses
            FROM tbl_customer_satisfaction
            WHERE seller_id = ? AND nps_score IS NOT NULL
            " . $date_where
        );
        $statement->execute($params);
        $total_data = $statement->fetch(PDO::FETCH_ASSOC);
        $total_responses = $total_data['total_responses'] ? safeInt($total_data['total_responses']) : 0;
        
        if ($total_responses == 0) {
            return 0;
        }
        
        // Get promoters (9-10)
        $statement = $pdo->prepare("
            SELECT COUNT(*) as promoters
            FROM tbl_customer_satisfaction
            WHERE seller_id = ? AND nps_score >= 9 AND nps_score <= 10
            " . $date_where
        );
        $statement->execute($params);
        $promoter_data = $statement->fetch(PDO::FETCH_ASSOC);
        $promoters = $promoter_data['promoters'] ? safeInt($promoter_data['promoters']) : 0;
        
        // Get detractors (0-6)
        $statement = $pdo->prepare("
            SELECT COUNT(*) as detractors
            FROM tbl_customer_satisfaction
            WHERE seller_id = ? AND nps_score >= 0 AND nps_score <= 6
            " . $date_where
        );
        $statement->execute($params);
        $detractor_data = $statement->fetch(PDO::FETCH_ASSOC);
        $detractors = $detractor_data['detractors'] ? safeInt($detractor_data['detractors']) : 0;
        
        $promoter_percentage = ($promoters / $total_responses) * 100;
        $detractor_percentage = ($detractors / $total_responses) * 100;
        
        $nps = $promoter_percentage - $detractor_percentage;
        return round($nps, 2);
    } catch (PDOException $e) {
        error_log("Error calculating NPS: " . $e->getMessage());
        return 0;
    }
}

/**
 * Get date range based on period type
 */
function getDateRange($period_type, $custom_start = null, $custom_end = null) {
    $today = date('Y-m-d');
    
    switch ($period_type) {
        case 'last_7_days':
            return array(
                'start' => date('Y-m-d', strtotime('-7 days')),
                'end' => $today
            );
        case 'last_30_days':
            return array(
                'start' => date('Y-m-d', strtotime('-30 days')),
                'end' => $today
            );
        case 'last_90_days':
            return array(
                'start' => date('Y-m-d', strtotime('-90 days')),
                'end' => $today
            );
        case 'this_month':
            return array(
                'start' => date('Y-m-01'),
                'end' => $today
            );
        case 'last_month':
            return array(
                'start' => date('Y-m-01', strtotime('first day of last month')),
                'end' => date('Y-m-t', strtotime('last day of last month'))
            );
        case 'this_quarter':
            $quarter = ceil(date('n') / 3);
            return array(
                'start' => date('Y-m-d', mktime(0, 0, 0, ($quarter - 1) * 3 + 1, 1, date('Y'))),
                'end' => $today
            );
        case 'last_quarter':
            $quarter = ceil(date('n') / 3);
            $last_quarter = $quarter - 1;
            if ($last_quarter == 0) {
                $last_quarter = 4;
                $year = date('Y') - 1;
            } else {
                $year = date('Y');
            }
            return array(
                'start' => date('Y-m-d', mktime(0, 0, 0, ($last_quarter - 1) * 3 + 1, 1, $year)),
                'end' => date('Y-m-d', mktime(0, 0, 0, $last_quarter * 3 + 1, 0, $year))
            );
        case 'this_year':
            return array(
                'start' => date('Y-01-01'),
                'end' => $today
            );
        case 'last_year':
            return array(
                'start' => date('Y-01-01', strtotime('-1 year')),
                'end' => date('Y-12-31', strtotime('-1 year'))
            );
        case 'custom':
            if ($custom_start && $custom_end) {
                return array(
                    'start' => $custom_start,
                    'end' => $custom_end
                );
            }
            break;
    }
    
    // Default to last 30 days
    return array(
        'start' => date('Y-m-d', strtotime('-30 days')),
        'end' => $today
    );
}

/**
 * Get previous period date range for comparison
 */
function getPreviousPeriodDateRange($period_type, $start_date, $end_date) {
    $days_diff = (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24);
    
    $prev_end = date('Y-m-d', strtotime($start_date . ' -1 day'));
    $prev_start = date('Y-m-d', strtotime($prev_end . ' -' . $days_diff . ' days'));
    
    return array(
        'start' => $prev_start,
        'end' => $prev_end
    );
}

?>

