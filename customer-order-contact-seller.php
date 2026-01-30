<?php
ob_start();
session_start();
require_once('admin/inc/config.php');
require_once('admin/inc/functions.php');
require_once('admin/inc/CSRF_Protect.php');
require_once('vendor/autoload.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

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
$subject = isset($_POST['subject']) ? trim(strip_tags($_POST['subject'])) : '';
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

$body = '
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f57224; color: white; padding: 15px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .order-info { background: white; padding: 15px; margin: 15px 0; border-radius: 5px; border-left: 4px solid #f57224; }
        .message-box { background: white; padding: 15px; margin: 15px 0; border-radius: 5px; }
        .footer { text-align: center; padding: 15px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>New Message from Customer</h2>
        </div>
        <div class="content">
            <p>You have received a new message from <strong>'.htmlspecialchars($customer_name).'</strong> regarding an order.</p>
            
            <div class="order-info">
                <h4>Order Information</h4>
                <p><strong>Order ID:</strong> '.htmlspecialchars($payment_id).'</p>
                <p><strong>Payment Status:</strong> '.htmlspecialchars($payment['payment_status']).'</p>
                <p><strong>Shipping Status:</strong> '.htmlspecialchars($payment['shipping_status'] ?? 'N/A').'</p>
            </div>
            
            <div class="message-box">
                <h4>Customer Message</h4>
                <p>'.nl2br(htmlspecialchars($message_text)).'</p>
            </div>
            
            <p><strong>Reply to:</strong> <a href="mailto:'.htmlspecialchars($customer_email).'">'.htmlspecialchars($customer_email).'</a></p>
        </div>
        <div class="footer">
            <p>This email was sent from your e-commerce platform.</p>
        </div>
    </div>
</body>
</html>
';

// Send email using PHPMailer with SMTP
$email_sent = false;
$email_error = '';

try {
    $mail = new PHPMailer(true);
    
    // Server settings
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Port       = SMTP_PORT;
    
    // Recipients
    $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
    $mail->addAddress($seller_email, $seller_name);
    $mail->addReplyTo($customer_email, $customer_name);
    
    // Content
    $mail->isHTML(true);
    $mail->Subject = '[Order #'.$payment_id.'] '.$subject;
    $mail->Body    = $body;
    $mail->AltBody = "New message from $customer_name regarding Order #$payment_id\n\n" .
                     "Payment Status: {$payment['payment_status']}\n" .
                     "Shipping Status: ".($payment['shipping_status'] ?? 'N/A')."\n\n" .
                     "Message:\n$message_text\n\n" .
                     "Reply to: $customer_email";
    
    $mail->send();
    $email_sent = true;
} catch (Exception $e) {
    $email_error = $mail->ErrorInfo;
    error_log("Customer contact seller email failed: " . $email_error);
}

if($email_sent) {
    $_SESSION['order_flash_success'] = 'Your message has been sent to the seller successfully.';
} else {
    $_SESSION['order_flash_error'] = 'Failed to send your message. Please try again later or contact support.';
}

header('location: '.BASE_URL.'customer-order.php');
exit;
