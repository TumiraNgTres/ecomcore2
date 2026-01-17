<?php
/**
 * Automation Rules Evaluation Script
 * This script should be run via cron job to evaluate and trigger automation rules
 * Example cron: 0/5 * * * * php /path/to/automation-evaluate.php
 * (Runs every 5 minutes)
 */

require_once('inc/config.php');
require_once('inc/analytics-constants.php');
require_once('inc/analytics-functions.php');

echo "Automation evaluation started at " . date('Y-m-d H:i:s') . "\n";

// Get all active rules with active sellers
$statement = $pdo->prepare("
    SELECT r.*, s.seller_email 
    FROM tbl_automation_rules r
    INNER JOIN tbl_seller s ON r.seller_id = s.seller_id
    WHERE r.is_active = 1 AND s.seller_status = 1
");
$statement->execute();
$rules = $statement->fetchAll(PDO::FETCH_ASSOC);

$triggered_count = 0;
$error_count = 0;

foreach ($rules as $rule) {
    try {
        $seller_id = $rule['seller_id'];
        $metric_type = $rule['metric_type'];
        $condition = $rule['condition'];
        $threshold = floatval($rule['threshold_value']);
        
        // Get date range for last 30 days
        $date_range = getDateRange('last_30_days');
        $start_date = $date_range['start'];
        $end_date = $date_range['end'];
        
        // Calculate current metric value
        $current_value = getMetricValue($pdo, $seller_id, $metric_type, $start_date, $end_date);
        
        // Check if condition is met
        $triggered = false;
        switch ($condition) {
            case 'above':
                $triggered = ($current_value > $threshold);
                break;
            case 'below':
                $triggered = ($current_value < $threshold);
                break;
            case 'equals':
                $triggered = (abs($current_value - $threshold) < 0.01);
                break;
        }
        
        if ($triggered) {
            // Execute action
            executeAction($pdo, $rule, $current_value, $threshold);
            
            // Update last triggered timestamp
            $update_stmt = $pdo->prepare("UPDATE tbl_automation_rules SET last_triggered_at = NOW() WHERE rule_id = ?");
            $update_stmt->execute(array($rule['rule_id']));
            
            $triggered_count++;
            echo "Rule '{$rule['rule_name']}' triggered for seller {$seller_id}. Metric: {$metric_type} = {$current_value} ({$condition} {$threshold})\n";
        }
        
    } catch (Exception $e) {
        error_log("Automation rule error (Rule ID: {$rule['rule_id']}): " . $e->getMessage());
        $error_count++;
    }
}

echo "Automation evaluation completed. Triggered: {$triggered_count}, Errors: {$error_count}\n";

/**
 * Get current value of a specific metric
 * 
 * @param PDO $pdo Database connection
 * @param int $seller_id Seller ID
 * @param string $metric_type Metric type identifier
 * @param string $start_date Start date
 * @param string $end_date End date
 * @return float Current metric value
 */
function getMetricValue(PDO $pdo, int $seller_id, string $metric_type, string $start_date, string $end_date): float {
    switch ($metric_type) {
        case 'CAC':
            return calculateCAC($pdo, $seller_id, $start_date, $end_date);
        case 'CLV':
            return calculateCLV($pdo, $seller_id, $start_date, $end_date);
        case 'conversion_rate':
            return calculateConversionRate($pdo, $seller_id, $start_date, $end_date);
        case 'churn_rate':
            return calculateChurnRate($pdo, $seller_id, $start_date, $end_date);
        case 'abandoned_cart_rate':
            return calculateAbandonedCartRate($pdo, $seller_id, $start_date, $end_date);
        case 'order_completion_rate':
            return calculateOrderCompletionRate($pdo, $seller_id, $start_date, $end_date);
        case 'customer_retention_rate':
            return calculateCustomerRetentionRate($pdo, $seller_id, $start_date, $end_date);
        case 'refund_return_rate':
            return calculateRefundReturnRate($pdo, $seller_id, $start_date, $end_date);
        case 'csat':
            return calculateCSAT($pdo, $seller_id, $start_date, $end_date);
        case 'nps':
            return calculateNPS($pdo, $seller_id, $start_date, $end_date);
        case 'revenue':
            // Calculate total revenue for the period
            $statement = $pdo->prepare("
                SELECT SUM(p.paid_amount) as total_revenue
                FROM tbl_payment p
                INNER JOIN tbl_order o ON p.payment_id = o.payment_id
                INNER JOIN tbl_product pr ON o.product_id = pr.p_id
                WHERE pr.seller_id = ? AND p.payment_status = 'Completed'
                AND p.payment_date BETWEEN ? AND ?
            ");
            $statement->execute(array($seller_id, $start_date, $end_date));
            $result = $statement->fetch(PDO::FETCH_ASSOC);
            return floatval($result['total_revenue'] ?? 0);
        default:
            return 0;
    }
}

/**
 * Execute the action defined for a triggered rule
 * 
 * @param PDO $pdo Database connection
 * @param array $rule The automation rule
 * @param float $current_value Current metric value
 * @param float $threshold Threshold value
 */
function executeAction(PDO $pdo, array $rule, float $current_value, float $threshold): void {
    $action_type = $rule['action_type'];
    $action_config = json_decode($rule['action_config'], true) ?: array();
    $metric_types = getMetricTypes();
    $metric_label = $metric_types[$rule['metric_type']] ?? $rule['metric_type'];
    
    switch ($action_type) {
        case 'email':
            // Send email alert
            $to = !empty($action_config['email']) ? $action_config['email'] : $rule['seller_email'];
            $subject = "Alert: {$rule['rule_name']}";
            $message = !empty($action_config['message']) 
                ? $action_config['message'] 
                : "Your automation rule '{$rule['rule_name']}' has been triggered.\n\n"
                  . "Metric: {$metric_label}\n"
                  . "Current Value: " . number_format($current_value, 2) . "\n"
                  . "Condition: {$rule['condition']} {$threshold}\n"
                  . "Triggered at: " . date('Y-m-d H:i:s');
            
            $headers = "From: " . ADMIN_EMAIL . "\r\n";
            $headers .= "Reply-To: " . ADMIN_EMAIL . "\r\n";
            $headers .= "X-Mailer: PHP/" . phpversion();
            
            if (@mail($to, $subject, $message, $headers)) {
                echo "Email sent to {$to}\n";
            } else {
                error_log("Failed to send email to {$to}");
            }
            break;
            
        case 'notification':
            // Create in-app notification (store in tbl_notifications if exists)
            $statement = $pdo->prepare("
                INSERT INTO tbl_seller_notifications (seller_id, title, message, type, created_at)
                VALUES (?, ?, ?, 'automation', NOW())
                ON DUPLICATE KEY UPDATE message = VALUES(message), created_at = NOW()
            ");
            
            $title = "Automation Alert: {$rule['rule_name']}";
            $message = "{$metric_label} is now " . number_format($current_value, 2) . " ({$rule['condition']} {$threshold})";
            
            try {
                $statement->execute(array($rule['seller_id'], $title, $message));
            } catch (Exception $e) {
                // Table might not exist, log the notification instead
                error_log("Notification for seller {$rule['seller_id']}: {$title} - {$message}");
            }
            break;
            
        case 'tag_customer':
            // This would tag customers based on certain criteria
            // Implementation depends on your tagging system
            error_log("Customer tagging triggered for rule: {$rule['rule_name']}");
            break;
            
        default:
            error_log("Unknown action type: {$action_type}");
    }
}
?>
