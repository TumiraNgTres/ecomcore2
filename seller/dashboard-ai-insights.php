<?php
// Start session and include necessary files ONLY for AJAX response
ob_start();
session_start();
if (!isset($_SESSION['seller'])) {
    echo '<p class="text-center text-muted">Session expired. Please refresh the page.</p>';
    exit;
}

// Check if this is an AJAX request for recent insights
$action = isset($_GET['action']) ? $_GET['action'] : 'view';
if ($action == 'get_recent' && isset($_GET['limit'])) {
    // Include only what we need for the AJAX response
    include("inc/config.php");
    
    $seller_id = $_SESSION['seller']['seller_id'];
    $limit = intval($_GET['limit']);
    $statement = $pdo->prepare("
        SELECT * FROM tbl_ai_insights 
        WHERE seller_id = ? AND status = 'active'
        ORDER BY priority DESC, created_at DESC
        LIMIT ?
    ");
    $statement->bindValue(1, $seller_id);
    $statement->bindValue(2, $limit, PDO::PARAM_INT);
    $statement->execute();
    $insights = $statement->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($insights) > 0) {
        echo '<ul class="list-group">';
        foreach ($insights as $insight) {
            $priority_class = '';
            switch ($insight['priority']) {
                case 'critical': $priority_class = 'danger'; break;
                case 'high': $priority_class = 'warning'; break;
                case 'medium': $priority_class = 'info'; break;
                default: $priority_class = 'default';
            }
            
            echo '<li class="list-group-item">';
            echo '<span class="label label-' . $priority_class . '">' . ucfirst(htmlspecialchars($insight['priority'])) . '</span> ';
            echo '<strong>' . htmlspecialchars($insight['title']) . '</strong><br>';
            echo '<small>' . htmlspecialchars($insight['description']) . '</small>';
            echo '</li>';
        }
        echo '</ul>';
    } else {
        echo '<p class="text-center text-muted">No insights available at this time.</p>';
    }
    exit;
}

// If not an AJAX request, load the full page
require_once('header.php');
require_once('inc/analytics-functions.php');

$seller_id = $_SESSION['seller']['seller_id'];

// Generate AI insights (with CSRF protection)
if (isset($_POST['generate_insights'])) {
    if (!$csrf->validate_token()) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        try {
            $count = generateAIInsights($pdo, $seller_id);
            $success_message = "AI insights generated successfully! Created {$count} new insight(s).";
        } catch (Exception $e) {
            error_log('AI Insight generation error: ' . $e->getMessage());
            $error_message = 'An error occurred while generating insights. Please try again.';
        }
    }
}

// Dismiss insight (with nonce verification)
if (isset($_GET['dismiss']) && isset($_GET['id'])) {
    $insight_id = intval($_GET['id']);
    if (!$csrf->verify_nonce_request('dismiss', $insight_id)) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        $statement = $pdo->prepare("UPDATE tbl_ai_insights SET status = 'dismissed' WHERE insight_id = ? AND seller_id = ?");
        $statement->execute(array($insight_id, $seller_id));
        header('location: dashboard-ai-insights.php');
        exit;
    }
}

// Get all insights
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$where_clause = "WHERE seller_id = ?";
$params = array($seller_id);

if ($filter == 'active') {
    $where_clause .= " AND status = 'active'";
} elseif ($filter == 'dismissed') {
    $where_clause .= " AND status = 'dismissed'";
} elseif ($filter == 'resolved') {
    $where_clause .= " AND status = 'resolved'";
}

$statement = $pdo->prepare("
    SELECT * FROM tbl_ai_insights 
    " . $where_clause . "
    ORDER BY priority DESC, created_at DESC
");
$statement->execute($params);
$insights = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="content-header">
    <h1>AI Insights & Recommendations</h1>
</section>

<section class="content">
    <?php if($error_message != ''): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>
    
    <?php if($success_message != ''): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">AI-Powered Insights</h3>
                    <div class="box-tools pull-right">
                        <form method="POST" style="display: inline;">
                            <?php echo $csrf->get_token_field(); ?>
                            <button type="submit" name="generate_insights" class="btn btn-sm btn-success">
                                <i class="fa fa-refresh"></i> Generate New Insights
                            </button>
                        </form>
                    </div>
                </div>
                <div class="box-body">
                    <div class="btn-group" style="margin-bottom: 15px;">
                        <a href="?filter=all" class="btn btn-default <?php echo $filter == 'all' ? 'active' : ''; ?>">All</a>
                        <a href="?filter=active" class="btn btn-default <?php echo $filter == 'active' ? 'active' : ''; ?>">Active</a>
                        <a href="?filter=dismissed" class="btn btn-default <?php echo $filter == 'dismissed' ? 'active' : ''; ?>">Dismissed</a>
                        <a href="?filter=resolved" class="btn btn-default <?php echo $filter == 'resolved' ? 'active' : ''; ?>">Resolved</a>
                    </div>

                    <?php if (count($insights) > 0): ?>
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Priority</th>
                                    <th>Type</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($insights as $insight): ?>
                                    <?php
                                    $priority_class = '';
                                    switch ($insight['priority']) {
                                        case 'critical': $priority_class = 'danger'; break;
                                        case 'high': $priority_class = 'warning'; break;
                                        case 'medium': $priority_class = 'info'; break;
                                        default: $priority_class = 'default';
                                    }
                                    ?>
                                    <tr>
                                        <td>
                                            <span class="label label-<?php echo $priority_class; ?>">
                                                <?php echo ucfirst(htmlspecialchars($insight['priority'])); ?>
                                            </span>
                                        </td>
                                        <td><?php echo ucfirst(htmlspecialchars($insight['insight_type'])); ?></td>
                                        <td><strong><?php echo htmlspecialchars($insight['title']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($insight['description']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($insight['created_at'])); ?></td>
                                        <td>
                                            <span class="label label-<?php echo $insight['status'] == 'active' ? 'success' : 'default'; ?>">
                                                <?php echo ucfirst(htmlspecialchars($insight['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($insight['status'] == 'active'): ?>
                                                <a href="<?php echo $csrf->nonce_url('?dismiss=1&id=' . $insight['insight_id'], 'dismiss', $insight['insight_id']); ?>" class="btn btn-xs btn-default">Dismiss</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-center text-muted">No insights found. Click "Generate New Insights" to create AI-powered recommendations.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
/**
 * Generate AI insights based on current metrics
 * Uses constants from analytics-constants.php
 * Prevents duplicate insights within 24 hours
 * 
 * @param PDO $pdo Database connection
 * @param int $seller_id Seller identifier
 * @return int Number of insights generated
 */
function generateAIInsights(PDO $pdo, int $seller_id): int {
    // Get current metrics
    $date_range = getDateRange('last_30_days');
    $cac = calculateCAC($pdo, $seller_id, $date_range['start'], $date_range['end']);
    $clv = calculateCLV($pdo, $seller_id, $date_range['start'], $date_range['end']);
    $churn_rate = calculateChurnRate($pdo, $seller_id, $date_range['start'], $date_range['end']);
    $conversion_rate = calculateConversionRate($pdo, $seller_id, $date_range['start'], $date_range['end']);
    $abandoned_cart_rate = calculateAbandonedCartRate($pdo, $seller_id, $date_range['start'], $date_range['end']);
    $refund_return_rate = calculateRefundReturnRate($pdo, $seller_id, $date_range['start'], $date_range['end']);
    
    $insights = array();
    
    // CAC vs CLV analysis (using constants)
    if ($cac > 0 && $clv > 0) {
        $clv_cac_ratio = $clv / $cac;
        if ($clv_cac_ratio < MIN_CLV_CAC_RATIO) {
            $insights[] = array(
                'type' => 'recommendation',
                'title' => 'Low CLV to CAC Ratio',
                'description' => 'Your Customer Lifetime Value (₱' . number_format($clv, 2) . ') is only ' . number_format($clv_cac_ratio, 2) . 'x your Customer Acquisition Cost (₱' . number_format($cac, 2) . '). Aim for at least ' . MIN_CLV_CAC_RATIO . ':1 ratio. Consider improving customer retention or reducing marketing costs.',
                'priority' => $clv_cac_ratio < CRITICAL_CLV_CAC_RATIO ? 'critical' : 'high'
            );
        }
    }
    
    // High churn rate (using constants)
    if ($churn_rate > MAX_CHURN_RATE) {
        $insights[] = array(
            'type' => 'alert',
            'title' => 'High Customer Churn Rate',
            'description' => 'Your churn rate is ' . number_format($churn_rate, 2) . '%, which is above the threshold of ' . MAX_CHURN_RATE . '%. Focus on improving customer satisfaction and retention strategies.',
            'priority' => $churn_rate > CRITICAL_CHURN_RATE ? 'critical' : 'high'
        );
    }
    
    // Low conversion rate (using constants)
    if ($conversion_rate < MIN_CONVERSION_RATE) {
        $insights[] = array(
            'type' => 'recommendation',
            'title' => 'Low Conversion Rate',
            'description' => 'Your conversion rate is ' . number_format($conversion_rate, 2) . '%. Consider optimizing your product pages, improving checkout process, or running promotions to increase conversions.',
            'priority' => 'high'
        );
    }
    
    // High abandoned cart rate (using constants)
    if ($abandoned_cart_rate > MAX_ABANDONED_CART_RATE) {
        $insights[] = array(
            'type' => 'recommendation',
            'title' => 'High Abandoned Cart Rate',
            'description' => 'Your abandoned cart rate is ' . number_format($abandoned_cart_rate, 2) . '%. Implement cart recovery emails, simplify checkout process, or offer incentives to complete purchases.',
            'priority' => 'high'
        );
    }
    
    // High refund/return rate (using constants)
    if ($refund_return_rate > MAX_REFUND_RATE) {
        $insights[] = array(
            'type' => 'alert',
            'title' => 'High Refund/Return Rate',
            'description' => 'Your refund/return rate is ' . number_format($refund_return_rate, 2) . '%. Review product quality, descriptions, and customer service to reduce returns.',
            'priority' => 'high'
        );
    }
    
    // Sales trend analysis
    $statement = $pdo->prepare("
        SELECT 
            DATE_FORMAT(p.payment_date, '%Y-%m') as month,
            SUM(p.paid_amount) as revenue
        FROM tbl_payment p
        INNER JOIN tbl_order o ON p.payment_id = o.payment_id
        INNER JOIN tbl_product pr ON o.product_id = pr.p_id
        WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
        AND p.payment_date >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
        GROUP BY DATE_FORMAT(p.payment_date, '%Y-%m')
        ORDER BY month DESC
        LIMIT 2
    ");
    $statement->execute(array($seller_id));
    $sales_trend = $statement->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($sales_trend) == 2) {
        $current_revenue = floatval($sales_trend[0]['revenue']);
        $previous_revenue = floatval($sales_trend[1]['revenue']);
        if ($previous_revenue > 0) {
            $trend = (($current_revenue - $previous_revenue) / $previous_revenue) * 100;
            if ($trend < SALES_DECLINE_THRESHOLD) {
                $insights[] = array(
                    'type' => 'alert',
                    'title' => 'Declining Sales Trend',
                    'description' => 'Sales have decreased by ' . number_format(abs($trend), 2) . '% compared to last month. Review marketing strategies and product performance.',
                    'priority' => 'high'
                );
            } elseif ($trend > SALES_GROWTH_THRESHOLD) {
                $insights[] = array(
                    'type' => 'prediction',
                    'title' => 'Strong Sales Growth',
                    'description' => 'Sales have increased by ' . number_format($trend, 2) . '% compared to last month. Consider scaling inventory and marketing efforts.',
                    'priority' => 'medium'
                );
            }
        }
    }
    
    // Save insights (with duplicate prevention)
    $inserted_count = 0;
    foreach ($insights as $insight) {
        // Check for duplicate insights within 24 hours
        $duplicate_check = $pdo->prepare("
            SELECT COUNT(*) as cnt FROM tbl_ai_insights 
            WHERE seller_id = ? AND title = ? AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)
        ");
        $duplicate_check->execute(array($seller_id, $insight['title']));
        $exists = $duplicate_check->fetch(PDO::FETCH_ASSOC);
        
        if ($exists['cnt'] == 0) {
            $statement = $pdo->prepare("
                INSERT INTO tbl_ai_insights 
                (seller_id, insight_type, title, description, priority, status)
                VALUES (?, ?, ?, ?, ?, 'active')
            ");
            $statement->execute(array(
                $seller_id,
                $insight['type'],
                $insight['title'],
                $insight['description'],
                $insight['priority']
            ));
            $inserted_count++;
        }
    }
    
    return $inserted_count;
}
?>

<?php require_once('footer.php'); ?>
