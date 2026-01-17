<?php
/**
 * Abandoned Cart Tracking Script
 * This script should be run via cron job to mark abandoned carts
 * Example cron: 0 * * * * php /path/to/cart-abandoned-track.php
 * (Runs every hour)
 */

require_once('inc/config.php');
require_once('inc/analytics-constants.php');
require_once('inc/cart-tracking.php');

echo "Abandoned cart tracking started at " . date('Y-m-d H:i:s') . "\n";

try {
    $abandoned_count = markAbandonedCarts($pdo);
    echo "Marked {$abandoned_count} cart(s) as abandoned.\n";
    
    // Optional: Log to database for tracking
    error_log("Abandoned cart tracking: Marked {$abandoned_count} carts as abandoned");
    
} catch (Exception $e) {
    error_log("Abandoned cart tracking error: " . $e->getMessage());
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "Abandoned cart tracking completed at " . date('Y-m-d H:i:s') . "\n";
?>
