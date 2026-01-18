<?php
ob_start();
session_start();
require_once('admin/inc/config.php');
require_once('admin/inc/functions.php');
require_once('admin/inc/CSRF_Protect.php');
require_once('admin/inc/NotificationManager.php');
$csrf = new CSRF_Protect();

if(!isset($_SESSION['customer'])) {
    header('location: '.BASE_URL.'logout.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

$csrf->verifyRequest();

$payment_id = isset($_POST['payment_id']) ? trim($_POST['payment_id']) : '';
$seller_key = isset($_POST['seller_id']) ? trim($_POST['seller_id']) : '';
$reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';
$reason_details = isset($_POST['reason_details']) ? trim($_POST['reason_details']) : '';

// Combine reason and additional details
$full_reason = $reason;
if($reason_details !== '') {
    $full_reason .= ' - ' . $reason_details;
}

if($payment_id === '' || $reason === '') {
    $_SESSION['order_flash_error'] = 'Please select a cancellation reason.';
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_payment WHERE payment_id=? AND customer_email=? LIMIT 1");
$statement->execute(array($payment_id, $_SESSION['customer']['cust_email']));
$payment = $statement->fetch(PDO::FETCH_ASSOC);

if(!$payment) {
    $_SESSION['order_flash_error'] = 'Order not found.';
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

$can_cancel = ($payment['payment_status'] === 'Pending') || ($payment['payment_status'] === 'Completed' && $payment['shipping_status'] === 'Pending');
if(!$can_cancel) {
    $_SESSION['order_flash_error'] = 'This order can no longer be cancelled.';
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

$statement = $pdo->prepare("SELECT tor.*, tpr.seller_id, tpr.p_name
    FROM tbl_order tor
    JOIN tbl_product tpr ON tor.product_id = tpr.p_id
    WHERE tor.payment_id=?");
$statement->execute(array($payment_id));
$order_items = $statement->fetchAll(PDO::FETCH_ASSOC);

if(!$order_items) {
    $_SESSION['order_flash_error'] = 'Unable to locate items for this order.';
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

$seller_items = array();
foreach ($order_items as $item) {
    $itemSellerKey = $item['seller_id'] ? $item['seller_id'] : 'platform';
    if($seller_key !== '' && (string)$itemSellerKey !== (string)$seller_key) {
        continue;
    }
    $seller_items[] = $item;
}

if(!$seller_items) {
    $_SESSION['order_flash_error'] = 'Unable to identify the seller for this cancellation.';
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

$seller_id = $seller_items[0]['seller_id'];
if(!$seller_id) {
    $_SESSION['order_flash_error'] = 'Seller reference missing. Please contact support.';
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

$check = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_return_refund_cancel WHERE payment_id=? AND seller_id=? AND request_type='Cancellation' AND request_status IN ('Under Review','Returning','Disputed')");
$check->execute(array($payment_id, $seller_id));
$existing = $check->fetch(PDO::FETCH_ASSOC);

if($existing && $existing['total'] > 0) {
    $_SESSION['order_flash_error'] = 'There is already an open cancellation request for this seller.';
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

// Handle optional evidence photo upload
$evidence_filename = null;
if(isset($_FILES['evidence']) && $_FILES['evidence']['error'] === UPLOAD_ERR_OK) {
    $allowed_types = array('image/jpeg', 'image/png', 'image/gif', 'image/webp');
    $max_size = 5 * 1024 * 1024; // 5MB
    
    $file_type = $_FILES['evidence']['type'];
    $file_size = $_FILES['evidence']['size'];
    
    if(in_array($file_type, $allowed_types) && $file_size <= $max_size) {
        $ext = pathinfo($_FILES['evidence']['name'], PATHINFO_EXTENSION);
        $evidence_filename = 'cancel_evidence_' . $payment_id . '_' . time() . '.' . $ext;
        $upload_dir = 'assets/uploads/cancellations/';
        
        // Create directory if it doesn't exist
        if(!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        if(!move_uploaded_file($_FILES['evidence']['tmp_name'], $upload_dir . $evidence_filename)) {
            $evidence_filename = null; // Failed to upload, continue without evidence
        }
    }
}

$insert = $pdo->prepare("INSERT INTO tbl_return_refund_cancel (
        request_type, payment_id, product_id, customer_id, seller_id,
        request_reason, request_solution, request_status, priority_due_date,
        forward_logistic, return_logistic, return_tracking_number, evidence, notes
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

$first_request_id = null;
$product_names = array();

foreach ($seller_items as $item) {
    $insert->execute(array(
        'Cancellation',
        $payment_id,
        $item['product_id'],
        $_SESSION['customer']['cust_id'],
        $seller_id,
        $full_reason,
        'Order Cancellation',
        'Under Review',
        null,
        null,
        null,
        null,
        $evidence_filename,
        $reason_details
    ));
    
    if($first_request_id === null) {
        $first_request_id = $pdo->lastInsertId();
    }
    
    $product_names[] = $item['product_name'] ?? $item['p_name'] ?? 'Product';
}

$update = $pdo->prepare("UPDATE tbl_payment SET cancellation_reason=? WHERE payment_id=?");
$update->execute(array($full_reason, $payment_id));

// Send notifications to customer, seller and admin
$notificationManager = new NotificationManager($pdo);
$customer_id = $_SESSION['customer']['cust_id'];
$customer_name = $_SESSION['customer']['cust_name'] ?? 'Customer';
$product_list = implode(', ', array_slice($product_names, 0, 3));
if(count($product_names) > 3) {
    $product_list .= ' and ' . (count($product_names) - 3) . ' more';
}

// Notify customer (confirmation of their request)
$notificationManager->createNotification(
    'customer',
    $customer_id,
    'cancel_request',
    'Cancellation Request Submitted',
    "Your cancellation request for order #$payment_id has been submitted. Reason: $reason. The seller will review your request.",
    "customer-order.php?type=return_refund",
    $first_request_id
);

// Notify seller about the cancellation request
$notificationManager->notifySellerReturnRequest($seller_id, $first_request_id, 'cancel', $payment_id);

// Notify admin about the cancellation request
$notificationManager->createNotification(
    'admin',
    1,
    'cancel_request',
    'New Cancellation Request',
    "Customer $customer_name has requested cancellation for order #$payment_id ($product_list). Reason: $reason",
    "return-refund-cancel.php?id=$first_request_id",
    $first_request_id
);

$_SESSION['order_flash_success'] = 'Cancellation request submitted successfully. The seller will review your request and you will be notified of the outcome.';
header('location: '.BASE_URL.'customer-order.php?type=return_refund');
exit;
