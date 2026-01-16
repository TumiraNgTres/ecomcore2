<?php
ob_start();
session_start();
require_once('admin/inc/config.php');
require_once('admin/inc/functions.php');
require_once('admin/inc/CSRF_Protect.php');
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

if($payment_id === '' || $reason === '') {
    $_SESSION['order_flash_error'] = 'Please provide a cancellation reason.';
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

$statement = $pdo->prepare("SELECT tor.*, tpr.seller_id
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

$insert = $pdo->prepare("INSERT INTO tbl_return_refund_cancel (
        request_type, payment_id, product_id, customer_id, seller_id,
        request_reason, request_solution, request_status, priority_due_date,
        forward_logistic, return_logistic, return_tracking_number, evidence, notes
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

foreach ($seller_items as $item) {
    $insert->execute(array(
        'Cancellation',
        $payment_id,
        $item['product_id'],
        $_SESSION['customer']['cust_id'],
        $seller_id,
        $reason,
        'Order Cancellation',
        'Under Review',
        null,
        null,
        null,
        null,
        null,
        null
    ));
}

$update = $pdo->prepare("UPDATE tbl_payment SET cancellation_reason=? WHERE payment_id=?");
$update->execute(array($reason, $payment_id));

$_SESSION['order_flash_success'] = 'Cancellation request submitted. The seller will review your request.';
header('location: '.BASE_URL.'customer-order.php?type=cancelled');
exit;

