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
if($payment_id === '') {
    $_SESSION['order_flash_error'] = 'Invalid order reference.';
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

if($payment['shipping_status'] !== 'Completed') {
    $_SESSION['order_flash_error'] = 'This order has not been shipped yet.';
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

if($payment['delivery_status'] === 'Delivered') {
    $_SESSION['order_flash_success'] = 'This order was already confirmed as received.';
    header('location: '.BASE_URL.'customer-order.php?type=completed');
    exit;
}

$statement = $pdo->prepare("UPDATE tbl_payment SET delivery_status='Delivered', delivery_confirmed_at=? WHERE payment_id=?");
$statement->execute(array(date('Y-m-d H:i:s'), $payment_id));

$_SESSION['order_flash_success'] = 'Thank you! Delivery confirmed.';
header('location: '.BASE_URL.'customer-order.php?type=completed');
exit;

