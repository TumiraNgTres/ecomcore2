<?php
/**
 * Seller Shipping Status Change Handler
 * Updates shipping status and syncs with fulfillment system
 */

ob_start();
session_start();
include("inc/config.php");

// Check if the seller is logged in or not
if(!isset($_SESSION['seller'])) {
    header('location: login.php');
    exit;
}

$seller_id = $_SESSION['seller']['seller_id'];

if(!isset($_GET['id']) || !isset($_GET['task'])) {
    header('location: order.php');
    exit;
}

$id = intval($_GET['id']);
$task = $_GET['task'];

// Verify this order belongs to the seller's products
$statement = $pdo->prepare("SELECT tp.* FROM tbl_payment tp
                           JOIN tbl_order tor ON tp.payment_id = tor.payment_id
                           JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                           WHERE tp.id = ? AND tpr.seller_id = ?
                           LIMIT 1");
$statement->execute(array($id, $seller_id));
$total = $statement->rowCount();

if($total == 0) {
    header('location: order.php');
    exit;
}

$order = $statement->fetch(PDO::FETCH_ASSOC);

// Update shipping status
$statement = $pdo->prepare("UPDATE tbl_payment SET shipping_status=? WHERE id=?");
$statement->execute(array($task, $id));

// Sync fulfillment status and delivery status
if($task == 'Completed') {
    $statement = $pdo->prepare("UPDATE tbl_payment SET delivery_status='Shipped', fulfillment_status='shipped' WHERE id=? AND delivery_status <> 'Delivered'");
    $statement->execute(array($id));
    
    // Get seller's shipping settings for EDT calculation
    $stmt = $pdo->prepare("SELECT * FROM tbl_seller_shipping_settings WHERE seller_id = ?");
    $stmt->execute([$seller_id]);
    $settings = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Calculate estimated delivery date (default 5 days from now)
    $edt_days = $settings ? $settings['edt_luzon'] : 5;
    $estimated_delivery = date('Y-m-d', strtotime("+{$edt_days} days"));
    
    // Update estimated delivery date if not already set
    $statement = $pdo->prepare("UPDATE tbl_payment SET estimated_delivery_date = ? WHERE id = ? AND (estimated_delivery_date IS NULL OR estimated_delivery_date = '')");
    $statement->execute(array($estimated_delivery, $id));
    
    // Check if this is a late shipment
    if($order['ship_by_date'] && strtotime($order['ship_by_date']) < time()) {
        $statement = $pdo->prepare("UPDATE tbl_payment SET is_late_shipment = 1 WHERE id = ?");
        $statement->execute(array($id));
    }
}

// Log the fulfillment action
try {
    $stmt = $pdo->prepare("INSERT INTO tbl_fulfillment_log 
                           (payment_id, seller_id, action, old_status, new_status, notes, performed_by, performed_by_id, created_at) 
                           VALUES (?, ?, ?, ?, ?, ?, 'seller', ?, NOW())");
    $stmt->execute([
        $order['payment_id'],
        $seller_id,
        'shipping_status_change',
        $order['shipping_status'],
        $task,
        'Seller marked shipping as ' . $task,
        $seller_id
    ]);
} catch (Exception $e) {
    error_log('Fulfillment Log Error: ' . $e->getMessage());
}

// Notify customer about shipping status update
try {
    include_once('../admin/inc/NotificationManager.php');
    $notificationManager = new NotificationManager($pdo);
    
    // Get customer ID and payment_id for this order
    if($order['customer_id']) {
        $statusLabel = ($task == 'Completed') ? 'Shipped' : $task;
        $notificationManager->notifyOrderStatusUpdate(
            $order['customer_id'],
            $order['payment_id'],
            'Your order has been shipped! It is on its way to you.'
        );
    }
} catch (Exception $e) {
    error_log('Notification Error: ' . $e->getMessage());
}

header('location: order.php');
?>
