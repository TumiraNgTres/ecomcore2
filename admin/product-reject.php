<?php
session_start();
require_once('inc/config.php');
require_once('inc/functions.php');

// Check if admin is logged in
if (!isset($_SESSION['user'])) {
    header('location: login.php');
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = 'Invalid request method.';
    header('location: product.php');
    exit;
}

// Check if product ID is provided
if (!isset($_POST['product_id']) || empty($_POST['product_id'])) {
    $_SESSION['error_message'] = 'Product ID is required.';
    header('location: product.php');
    exit;
}

// Check if rejection reason is provided
if (!isset($_POST['rejection_reason']) || empty(trim($_POST['rejection_reason']))) {
    $_SESSION['error_message'] = 'Rejection reason is required.';
    header('location: product.php?filter=pending');
    exit;
}

$product_id = intval($_POST['product_id']);
$rejection_reason = trim($_POST['rejection_reason']);

// Verify product exists
$statement = $pdo->prepare("SELECT * FROM tbl_product WHERE p_id = ?");
$statement->execute(array($product_id));
$product = $statement->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    $_SESSION['error_message'] = 'Product not found.';
    header('location: product.php');
    exit;
}

// Check if product is pending
if ($product['p_approval_status'] !== 'pending') {
    $_SESSION['error_message'] = 'This product is not pending approval.';
    header('location: product.php');
    exit;
}

try {
    // Update product to rejected status
    $admin_id = $_SESSION['user']['id'] ?? 0;
    $statement = $pdo->prepare("UPDATE tbl_product SET 
        p_approval_status = 'rejected',
        p_rejection_reason = ?,
        p_approved_at = NOW(),
        p_approved_by = ?
        WHERE p_id = ?");
    $statement->execute(array($rejection_reason, $admin_id, $product_id));
    
    // Get seller information to send notification
    if ($product['seller_id']) {
        $statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_id = ?");
        $statement->execute(array($product['seller_id']));
        $seller = $statement->fetch(PDO::FETCH_ASSOC);
        
        if ($seller && !empty($seller['seller_email'])) {
            // Send rejection notification email
            $to = $seller['seller_email'];
            $subject = "Product Requires Revision - " . $product['p_name'];
            $message = "
            <html>
            <head>
                <title>Product Requires Revision</title>
            </head>
            <body>
                <h2>Product Review Update</h2>
                <p>Dear {$seller['seller_name']},</p>
                <p>We have reviewed your product submission and it requires some changes before it can be approved.</p>
                <p><strong>Product Details:</strong></p>
                <ul>
                    <li><strong>Product Name:</strong> {$product['p_name']}</li>
                    <li><strong>Price:</strong> ₱" . number_format($product['p_current_price'], 2) . "</li>
                </ul>
                <p><strong>Reason for Rejection:</strong></p>
                <p style='background-color:#f8d7da;padding:15px;border-radius:5px;color:#721c24;'>" . nl2br(htmlspecialchars($rejection_reason)) . "</p>
                <p>Please update your product and resubmit it for review. You can edit the product from your seller dashboard.</p>
                <p>Best regards,<br>Admin Team</p>
            </body>
            </html>
            ";
            
            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/html; charset=UTF-8\r\n";
            $headers .= "From: " . MAIL_FROM . "\r\n";
            
            // Attempt to send email (suppress errors to not block rejection)
            @mail($to, $subject, $message, $headers);
        }
    }
    
    $_SESSION['success_message'] = 'Product "' . htmlspecialchars($product['p_name']) . '" has been rejected.';
    
} catch (PDOException $e) {
    $_SESSION['error_message'] = 'Error rejecting product: ' . $e->getMessage();
}

// Redirect back to product list with pending filter
header('location: product.php?filter=pending');
exit;
