<?php
/**
 * Sales Forecast Calculation Script
 * This script can be run as a cron job to calculate and update sales forecasts
 * Recommended: Run monthly (e.g., on the 1st of each month)
 * 
 * Usage: php sales-forecast-calculate.php
 * Or via cron: 0 0 1 * * cd /path/to/seller && php sales-forecast-calculate.php
 * Or via web with token: sales-forecast-calculate.php?token=YOUR_SECRET_TOKEN
 */

ob_start();

// Security: Restrict execution to CLI or authenticated web requests
$is_cli = php_sapi_name() === 'cli';
$secret_token = getenv('CRON_SECRET_TOKEN') ?: 'change_this_secret_token_in_production';

if (!$is_cli) {
    // Web request - require secret token
    $provided_token = isset($_GET['token']) ? $_GET['token'] : '';
    if (!hash_equals($secret_token, $provided_token)) {
        http_response_code(403);
        die('Forbidden: This script requires CLI execution or valid authentication token.');
    }
}

session_start();
include("inc/config.php");
include("inc/inventory-constants.php");

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

try {
    // Get all active sellers
    $statement = $pdo->prepare("SELECT seller_id FROM tbl_seller WHERE seller_status = 1");
    $statement->execute();
    $sellers = $statement->fetchAll(PDO::FETCH_ASSOC);
    
    $total_forecasts = 0;
    
    foreach($sellers as $seller) {
        $seller_id = $seller['seller_id'];
        
        // Get all active products for this seller
        $statement = $pdo->prepare("SELECT p_id FROM tbl_product WHERE seller_id = ? AND p_is_active = 1");
        $statement->execute(array($seller_id));
        $products = $statement->fetchAll(PDO::FETCH_ASSOC);
        
        foreach($products as $product) {
            $product_id = $product['p_id'];
            
            // Calculate sales for last 3 months
            $statement = $pdo->prepare("SELECT 
                SUM(tor.quantity) as total_sold,
                COUNT(DISTINCT DATE_FORMAT(tpay.payment_date, '%Y-%m')) as months_with_sales
            FROM tbl_order tor
            JOIN tbl_payment tpay ON tor.payment_id = tpay.payment_id
            WHERE tor.product_id = ? AND tpay.payment_status = 'Completed'
            AND tpay.payment_date >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)");
            $statement->execute(array($product_id));
            $sales_data = $statement->fetch(PDO::FETCH_ASSOC);
            
            $total_sold = $sales_data['total_sold'] ? $sales_data['total_sold'] : 0;
            $months_with_sales = $sales_data['months_with_sales'] ? $sales_data['months_with_sales'] : 0;
            
            // Calculate average monthly sales
            $avg_monthly_sales = $months_with_sales > 0 ? $total_sold / $months_with_sales : 0;
            
            // Simple moving average forecast for next month
            $predicted_sales = round($avg_monthly_sales);
            
            // Calculate confidence level based on data availability
            $confidence_level = min(100, ($months_with_sales / 3) * 100);
            
            // Get actual sales for current month (if available)
            $statement = $pdo->prepare("SELECT SUM(tor.quantity) as actual_sales
            FROM tbl_order tor
            JOIN tbl_payment tpay ON tor.payment_id = tpay.payment_id
            WHERE tor.product_id = ? AND tpay.payment_status = 'Completed'
            AND DATE_FORMAT(tpay.payment_date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')");
            $statement->execute(array($product_id));
            $current_month = $statement->fetch(PDO::FETCH_ASSOC);
            $actual_sales = $current_month['actual_sales'] ? $current_month['actual_sales'] : 0;
            
            // Check if forecast already exists for this month
            $statement = $pdo->prepare("SELECT forecast_id FROM tbl_sales_forecast 
                WHERE seller_id = ? AND product_id = ? 
                AND forecast_period = 'monthly' 
                AND DATE_FORMAT(forecast_date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')");
            $statement->execute(array($seller_id, $product_id));
            
            if($statement->rowCount() > 0) {
                // Update existing forecast
                $statement = $pdo->prepare("UPDATE tbl_sales_forecast 
                    SET predicted_sales = ?, actual_sales = ?, confidence_level = ?, updated_at = NOW()
                    WHERE seller_id = ? AND product_id = ? 
                    AND forecast_period = 'monthly' 
                    AND DATE_FORMAT(forecast_date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')");
                $statement->execute(array($predicted_sales, $actual_sales, $confidence_level, $seller_id, $product_id));
            } else {
                // Insert new forecast
                $statement = $pdo->prepare("INSERT INTO tbl_sales_forecast 
                    (seller_id, product_id, forecast_period, forecast_date, predicted_sales, actual_sales, confidence_level) 
                    VALUES (?, ?, 'monthly', CURDATE(), ?, ?, ?)");
                $statement->execute(array($seller_id, $product_id, $predicted_sales, $actual_sales, $confidence_level));
            }
            
            $total_forecasts++;
        }
    }
    
    echo "Sales forecast calculation completed successfully!\n";
    echo "Total forecasts updated: " . $total_forecasts . "\n";
    echo "Date: " . date('Y-m-d H:i:s') . "\n";
    
} catch(Exception $e) {
    echo "Error calculating sales forecasts: " . $e->getMessage() . "\n";
    exit(1);
}

ob_end_flush();
?>

