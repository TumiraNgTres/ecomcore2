<?php
/**
 * Customer Return/Refund Request Handler
 * 
 * This file processes return/refund requests from customers for delivered orders.
 * Customers can request returns within 14 days of delivery with optional evidence upload.
 */
ob_start();
session_start();
require_once('admin/inc/config.php');
require_once('admin/inc/functions.php');
require_once('admin/inc/CSRF_Protect.php');
require_once('admin/inc/NotificationManager.php');
$csrf = new CSRF_Protect();

// Constants
define('RETURN_WINDOW_DAYS', 14); // Days after delivery that returns are allowed
define('MAX_EVIDENCE_FILES', 5);
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB per file
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Authentication check
if(!isset($_SESSION['customer'])) {
    header('location: '.BASE_URL.'logout.php');
    exit;
}

// Only accept POST requests
if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

// Verify CSRF token
$csrf->verifyRequest();

// Get form data
$payment_id = isset($_POST['payment_id']) ? trim($_POST['payment_id']) : '';
$seller_key = isset($_POST['seller_id']) ? trim($_POST['seller_id']) : '';
$reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';
$reason_details = isset($_POST['reason_details']) ? trim($_POST['reason_details']) : '';
$solution = isset($_POST['solution']) ? trim($_POST['solution']) : 'Refund';

// Validate required fields
if($payment_id === '' || $reason === '') {
    $_SESSION['order_flash_error'] = 'Please provide a reason for your return/refund request.';
    header('location: '.BASE_URL.'customer-order.php?type=completed');
    exit;
}

// Validate solution option
$valid_solutions = ['Refund', 'Replace'];
if(!in_array($solution, $valid_solutions)) {
    $solution = 'Refund';
}

// Combine reason with details
$full_reason = $reason;
if(!empty($reason_details)) {
    $full_reason .= "\n\nAdditional Details: " . $reason_details;
}

// Verify order exists and belongs to customer
$statement = $pdo->prepare("SELECT * FROM tbl_payment WHERE payment_id=? AND customer_email=? LIMIT 1");
$statement->execute(array($payment_id, $_SESSION['customer']['cust_email']));
$payment = $statement->fetch(PDO::FETCH_ASSOC);

if(!$payment) {
    $_SESSION['order_flash_error'] = 'Order not found.';
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

// Check if order is delivered (eligible for return)
if($payment['delivery_status'] !== 'Delivered') {
    $_SESSION['order_flash_error'] = 'Return/refund requests are only available for delivered orders. For unshipped orders, please use the cancellation option.';
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

// Check return window (14 days from delivery confirmation)
$delivery_date = null;
if(!empty($payment['delivery_confirmed_at'])) {
    $delivery_date = strtotime($payment['delivery_confirmed_at']);
} else {
    // Fallback to updated_at if delivery_confirmed_at not set (should not happen for delivered orders)
    $delivery_date = strtotime($payment['updated_at'] ?? $payment['payment_date']);
}

$days_since_delivery = floor((time() - $delivery_date) / (60 * 60 * 24));
if($days_since_delivery > RETURN_WINDOW_DAYS) {
    $_SESSION['order_flash_error'] = 'Return/refund requests must be submitted within ' . RETURN_WINDOW_DAYS . ' days of delivery. Your order was delivered ' . $days_since_delivery . ' days ago.';
    header('location: '.BASE_URL.'customer-order.php?type=completed');
    exit;
}

// Get order items for this seller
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

// Filter items by seller
$seller_items = array();
foreach ($order_items as $item) {
    $itemSellerKey = $item['seller_id'] ? $item['seller_id'] : 'platform';
    if($seller_key !== '' && (string)$itemSellerKey !== (string)$seller_key) {
        continue;
    }
    $seller_items[] = $item;
}

if(!$seller_items) {
    $_SESSION['order_flash_error'] = 'Unable to identify the seller for this return request.';
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

$seller_id = $seller_items[0]['seller_id'];
if(!$seller_id) {
    $_SESSION['order_flash_error'] = 'Seller reference missing. Please contact support.';
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

// Check for existing open return/refund request
$check = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_return_refund_cancel 
    WHERE payment_id=? AND seller_id=? AND request_type='Return/Refund' 
    AND request_status IN ('Under Review','Returning','Disputed')");
$check->execute(array($payment_id, $seller_id));
$existing = $check->fetch(PDO::FETCH_ASSOC);

if($existing && $existing['total'] > 0) {
    $_SESSION['order_flash_error'] = 'You already have an open return/refund request for this order. Please wait for the seller to respond.';
    header('location: '.BASE_URL.'customer-order.php?type=return_refund');
    exit;
}

// Handle evidence file uploads
$evidence_files = array();
if(isset($_FILES['evidence']) && !empty($_FILES['evidence']['name'][0])) {
    $upload_dir = 'assets/uploads/return_evidence/';
    
    // Create directory if it doesn't exist
    if(!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $file_count = count($_FILES['evidence']['name']);
    $uploaded_count = 0;
    
    for($i = 0; $i < $file_count && $uploaded_count < MAX_EVIDENCE_FILES; $i++) {
        if($_FILES['evidence']['error'][$i] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['evidence']['tmp_name'][$i];
            $original_name = $_FILES['evidence']['name'][$i];
            $file_size = $_FILES['evidence']['size'][$i];
            
            // Check file size
            if($file_size > MAX_FILE_SIZE) {
                continue;
            }
            
            // Check file extension
            $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
            if(!in_array($ext, ALLOWED_EXTENSIONS)) {
                continue;
            }
            
            // Generate unique filename
            $new_filename = 'return_' . $payment_id . '_' . time() . '_' . $uploaded_count . '.' . $ext;
            $destination = $upload_dir . $new_filename;
            
            if(move_uploaded_file($tmp_name, $destination)) {
                $evidence_files[] = 'return_evidence/' . $new_filename;
                $uploaded_count++;
            }
        }
    }
}

$evidence_json = !empty($evidence_files) ? json_encode($evidence_files) : null;

// Calculate priority due date (7 days from now for seller to respond)
$priority_due_date = date('Y-m-d H:i:s', strtotime('+7 days'));

// Insert return/refund request for each product from this seller
$insert = $pdo->prepare("INSERT INTO tbl_return_refund_cancel (
        request_type, payment_id, product_id, customer_id, seller_id,
        request_reason, request_solution, request_status, priority_due_date,
        forward_logistic, return_logistic, return_tracking_number, evidence, notes
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

$first_request_id = null;
$product_names = array();

foreach ($seller_items as $item) {
    $insert->execute(array(
        'Return/Refund',
        $payment_id,
        $item['product_id'],
        $_SESSION['customer']['cust_id'],
        $seller_id,
        $full_reason,
        $solution,
        'Under Review',
        $priority_due_date,
        null,
        null,
        null,
        $evidence_json,
        null
    ));
    
    if($first_request_id === null) {
        $first_request_id = $pdo->lastInsertId();
    }
    
    $product_names[] = $item['product_name'] ?? $item['p_name'] ?? 'Product';
}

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
    'return_request',
    'Return/Refund Request Submitted',
    "Your return/refund request for order #$payment_id has been submitted. Reason: $reason. The seller will review your request within 7 days.",
    "customer-order.php?type=return_refund",
    $first_request_id
);

// Notify seller about the return/refund request
$notificationManager->notifySellerReturnRequest($seller_id, $first_request_id, 'return', $payment_id);

// Notify admin about the return/refund request
$notificationManager->createNotification(
    'admin',
    1,
    'return_request',
    'New Return/Refund Request',
    "Customer $customer_name has requested a return/refund for order #$payment_id ($product_list). Reason: $reason. Solution requested: $solution.",
    "return-refund-cancel.php?id=$first_request_id",
    $first_request_id
);

$_SESSION['order_flash_success'] = 'Return/refund request submitted successfully! The seller will review your request within 7 days.';
header('location: '.BASE_URL.'customer-order.php?type=return_refund');
exit;
