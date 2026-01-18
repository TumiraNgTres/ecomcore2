<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();

// Check if the seller is logged in or not
if(!isset($_SESSION['seller'])) {
    header('location: login.php');
    exit;
}

// Only accept POST requests
if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: return-refund-cancel.php');
    exit;
}

// Verify CSRF token
$csrf->verifyRequest();

$seller_id = $_SESSION['seller']['seller_id'];

if(!isset($_POST['request_id']) || !isset($_POST['customer_id']) || !isset($_POST['payment_id'])) {
    header('location: return-refund-cancel.php');
    exit;
}

$request_id = isset($_POST['request_id']) ? intval($_POST['request_id']) : 0;
$customer_id = isset($_POST['customer_id']) ? intval($_POST['customer_id']) : 0;
$payment_id = isset($_POST['payment_id']) ? trim($_POST['payment_id']) : '';
$subject = isset($_POST['subject']) ? htmlspecialchars(strip_tags(trim($_POST['subject'])), ENT_QUOTES, 'UTF-8') : '';
$message = isset($_POST['message']) ? htmlspecialchars(strip_tags(trim($_POST['message'])), ENT_QUOTES, 'UTF-8') : '';

// Verify this request belongs to the seller
$statement = $pdo->prepare("SELECT * FROM tbl_return_refund_cancel WHERE request_id = ? AND seller_id = ?");
$statement->execute(array($request_id, $seller_id));
$request = $statement->fetch(PDO::FETCH_ASSOC);

if(!$request) {
    header('location: return-refund-cancel.php');
    exit;
}

// Get customer email
$statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_id = ?");
$statement->execute(array($customer_id));
$customer = $statement->fetch(PDO::FETCH_ASSOC);

if($customer) {
    // Get order details
    $order_detail = '';
    $statement = $pdo->prepare("SELECT * FROM tbl_payment WHERE payment_id = ?");
    $statement->execute(array($payment_id));
    $payment = $statement->fetch(PDO::FETCH_ASSOC);
    
    if($payment) {
        $order_detail = '
Customer Name: '.$payment['customer_name'].'<br>
Customer Email: '.$payment['customer_email'].'<br>
Payment ID: '.$payment['payment_id'].'<br>
Payment Date: '.$payment['payment_date'].'<br>
Paid Amount: P'.$payment['paid_amount'].'<br>
        ';
    }

    // Insert into customer message table
    $statement = $pdo->prepare("INSERT INTO tbl_customer_message (subject, message, order_detail, cust_id) VALUES (?, ?, ?, ?)");
    $statement->execute(array($subject, $message, $order_detail, $customer_id));

    // Send email to customer
    $seller_email = $_SESSION['seller']['seller_email'];
    $to_customer = $customer['cust_email'];
    
    $email_message = '
<html><body>
<h3>Message from Seller regarding Return/Refund Request:</h3>
<p>'.$message.'</p>
<h3>Order Details:</h3>
'.$order_detail.'
</body></html>
';
    
    $headers = 'From: ' . $seller_email . "\r\n" .
               'Reply-To: ' . $seller_email . "\r\n" .
               'X-Mailer: PHP/' . phpversion() . "\r\n" . 
               "MIME-Version: 1.0\r\n" . 
               "Content-Type: text/html; charset=ISO-8859-1\r\n";

    mail($to_customer, $subject, $email_message, $headers);
}

header('location: return-refund-cancel.php');
exit;
?>

