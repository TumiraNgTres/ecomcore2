<?php
/**
 * Fulfillment Process Handler
 * Handles AJAX requests for fulfillment status updates
 */

ob_start();
session_start();
include("inc/config.php");
require_once('inc/CSRF_Protect.php');

header('Content-Type: application/json');

// Check if the seller is logged in
if(!isset($_SESSION['seller'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$csrf = new CSRF_Protect();
$seller_id = $_SESSION['seller']['seller_id'];

// Validate CSRF token
if(!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid security token. Please refresh the page.']);
    exit;
}

// Validate required inputs
if(!isset($_POST['order_id']) || !isset($_POST['action'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit;
}

$order_id = intval($_POST['order_id']);
$payment_id = isset($_POST['payment_id']) ? $_POST['payment_id'] : '';
$action = $_POST['action'];

// Validate action
$valid_actions = ['processing', 'packed', 'shipped', 'in_transit', 'out_for_delivery', 'delivered'];
if(!in_array($action, $valid_actions)) {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit;
}

// Verify this order belongs to the seller's products
$stmt = $pdo->prepare("SELECT tp.* FROM tbl_payment tp
                       JOIN tbl_order tor ON tp.payment_id = tor.payment_id
                       JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                       WHERE tp.id = ? AND tpr.seller_id = ?
                       LIMIT 1");
$stmt->execute([$order_id, $seller_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$order) {
    echo json_encode(['success' => false, 'message' => 'Order not found or access denied']);
    exit;
}

try {
    $pdo->beginTransaction();
    
    $old_status = $order['fulfillment_status'] ?? 'pending';
    $update_fields = ['fulfillment_status' => $action];
    $now = date('Y-m-d H:i:s');
    
    // Handle different actions
    switch($action) {
        case 'processing':
            // Just update status
            break;
            
        case 'packed':
            // Order is packed and ready for shipping
            break;
            
        case 'shipped':
            // Validate AWB and shipping channel
            if(empty($_POST['awb_number'])) {
                throw new Exception('AWB/Tracking number is required');
            }
            if(empty($_POST['shipping_channel'])) {
                throw new Exception('Please select a shipping channel');
            }
            
            $update_fields['awb_number'] = trim($_POST['awb_number']);
            $update_fields['shipping_channel_id'] = intval($_POST['shipping_channel']);
            $update_fields['shipping_status'] = 'Completed';
            $update_fields['delivery_status'] = 'Shipped';
            
            // Get seller's shipping settings for EDT calculation
            $stmt = $pdo->prepare("SELECT * FROM tbl_seller_shipping_settings WHERE seller_id = ?");
            $stmt->execute([$seller_id]);
            $settings = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Calculate estimated delivery date (default 5 days from now)
            $edt_days = $settings ? $settings['edt_luzon'] : 5;
            $update_fields['estimated_delivery_date'] = date('Y-m-d', strtotime("+{$edt_days} days"));
            
            // Check if this is a late shipment
            if($order['ship_by_date'] && strtotime($order['ship_by_date']) < time()) {
                $update_fields['is_late_shipment'] = 1;
            }
            break;
            
        case 'in_transit':
        case 'out_for_delivery':
            // Update delivery status as well
            $update_fields['delivery_status'] = ucwords(str_replace('_', ' ', $action));
            break;
            
        case 'delivered':
            $update_fields['delivery_status'] = 'Delivered';
            break;
    }
    
    // Build and execute update query
    $set_parts = [];
    $params = [];
    foreach($update_fields as $field => $value) {
        $set_parts[] = "`{$field}` = ?";
        $params[] = $value;
    }
    $params[] = $order_id;
    
    $sql = "UPDATE tbl_payment SET " . implode(', ', $set_parts) . " WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    // Log the fulfillment action
    $log_stmt = $pdo->prepare("INSERT INTO tbl_fulfillment_log 
                               (payment_id, seller_id, action, old_status, new_status, notes, performed_by, performed_by_id, created_at) 
                               VALUES (?, ?, ?, ?, ?, ?, 'seller', ?, NOW())");
    $log_notes = '';
    if($action == 'shipped') {
        $log_notes = 'AWB: ' . $update_fields['awb_number'];
    }
    $log_stmt->execute([
        $order['payment_id'],
        $seller_id,
        'status_change',
        $old_status,
        $action,
        $log_notes,
        $seller_id
    ]);
    
    // Create/update order_shipping record
    $stmt = $pdo->prepare("SELECT shipping_id FROM tbl_order_shipping WHERE payment_id = ? AND seller_id = ?");
    $stmt->execute([$order['payment_id'], $seller_id]);
    $existing_shipping = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($existing_shipping) {
        // Update existing record
        $shipping_updates = ['fulfillment_status' => $action];
        
        if($action == 'packed') {
            $shipping_updates['packed_at'] = $now;
        } elseif($action == 'shipped') {
            $shipping_updates['shipped_at'] = $now;
            $shipping_updates['awb_number'] = $update_fields['awb_number'];
            $shipping_updates['shipping_channel_id'] = $update_fields['shipping_channel_id'];
        } elseif($action == 'in_transit') {
            $shipping_updates['in_transit_at'] = $now;
        } elseif($action == 'out_for_delivery') {
            $shipping_updates['out_for_delivery_at'] = $now;
        } elseif($action == 'delivered') {
            $shipping_updates['delivered_at'] = $now;
            $shipping_updates['actual_delivery_date'] = date('Y-m-d');
        }
        
        $set_parts = [];
        $params = [];
        foreach($shipping_updates as $field => $value) {
            $set_parts[] = "`{$field}` = ?";
            $params[] = $value;
        }
        $params[] = $existing_shipping['shipping_id'];
        
        $sql = "UPDATE tbl_order_shipping SET " . implode(', ', $set_parts) . " WHERE shipping_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    } else {
        // Create new record
        $stmt = $pdo->prepare("INSERT INTO tbl_order_shipping 
                               (payment_id, seller_id, fulfillment_status, ship_by_date, created_at) 
                               VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([
            $order['payment_id'],
            $seller_id,
            $action,
            $order['ship_by_date']
        ]);
    }
    
    // Send notification to customer
    try {
        include_once('../admin/inc/NotificationManager.php');
        $notificationManager = new NotificationManager($pdo);
        
        if($order['customer_id']) {
            $status_messages = [
                'processing' => 'Your order is being processed by the seller.',
                'packed' => 'Your order has been packed and is ready for shipping.',
                'shipped' => 'Your order has been shipped! Tracking: ' . ($update_fields['awb_number'] ?? ''),
                'in_transit' => 'Your order is in transit to your location.',
                'out_for_delivery' => 'Your order is out for delivery today!',
                'delivered' => 'Your order has been delivered.'
            ];
            
            $notificationManager->notifyOrderStatusUpdate(
                $order['customer_id'],
                $order['payment_id'],
                ucfirst($action) . ' - ' . ($status_messages[$action] ?? '')
            );
        }
    } catch (Exception $e) {
        error_log('Notification Error: ' . $e->getMessage());
    }
    
    $pdo->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Order status updated successfully',
        'new_status' => $action
    ]);
    
} catch (Exception $e) {
    $pdo->rollBack();
    error_log('Fulfillment Process Error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
