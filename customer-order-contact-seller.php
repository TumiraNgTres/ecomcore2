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
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message_text = isset($_POST['message']) ? trim($_POST['message']) : '';

if($payment_id === '' || $subject === '' || $message_text === '') {
    $_SESSION['order_flash_error'] = 'Please complete the contact form.';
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

$seller_email = '';
$seller_name = 'Platform Store';
$seller_id = null;

if($seller_key !== 'platform' && $seller_key !== '') {
    $statement = $pdo->prepare("SELECT ts.seller_email, ts.seller_name, ts.seller_id
        FROM tbl_order tor
        JOIN tbl_product tpr ON tor.product_id = tpr.p_id
        JOIN tbl_seller ts ON tpr.seller_id = ts.seller_id
        WHERE tor.payment_id=? AND ts.seller_id=?
        LIMIT 1");
    $statement->execute(array($payment_id, $seller_key));
    $seller = $statement->fetch(PDO::FETCH_ASSOC);
    if($seller) {
        $seller_email = $seller['seller_email'];
        $seller_name = $seller['seller_name'];
        $seller_id = $seller['seller_id'];
    }
}

if($seller_email === '') {
    $settings = $pdo->prepare("SELECT contact_email FROM tbl_settings WHERE id=1");
    $settings->execute();
    $row = $settings->fetch(PDO::FETCH_ASSOC);
    $seller_email = $row ? $row['contact_email'] : '';
    if($seller_email === '') {
        $_SESSION['order_flash_error'] = 'Unable to locate contact address for this seller.';
        header('location: '.BASE_URL.'customer-order.php');
        exit;
    }
}

$customer_name = $_SESSION['customer']['cust_name'];
$customer_email = $_SESSION['customer']['cust_email'];

$body = "
    <html><body>
    <h3>New message from {$customer_name}</h3>
    <p><strong>Order ID:</strong> {$payment_id}</p>
    <p><strong>Payment Status:</strong> {$payment['payment_status']}</p>
    <p><strong>Shipping Status:</strong> {$payment['shipping_status']}</p>
    <p><strong>Message:</strong></p>
    <p>".nl2br(htmlspecialchars($message_text))."</p>
    </body></html>
";

$headers = "From: {$customer_name} <{$customer_email}>\r\n";
$headers .= "Reply-To: {$customer_email}\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

@mail($seller_email, $subject, $body, $headers);

$_SESSION['order_flash_success'] = 'Your message has been sent to the seller.';
header('location: '.BASE_URL.'customer-order.php');
exit;

