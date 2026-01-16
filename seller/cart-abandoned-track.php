<?php
/**
 * Abandoned Cart Tracking Script
 * This script should be run via cron job to mark abandoned carts
 * Example cron: 0 * * * * php /path/to/cart-abandoned-track.php
 */

require_once('inc/config.php');
require_once('inc/cart-tracking.php');

$abandoned_count = markAbandonedCarts($pdo);

echo "Abandoned cart tracking completed at " . date('Y-m-d H:i:s') . "\n";
echo "Marked {$abandoned_count} cart(s) as abandoned.\n";
?>

