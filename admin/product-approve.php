<?php
session_start();
require_once('inc/config.php');
require_once('inc/functions.php');

// Check if admin is logged in
if (!isset($_SESSION['user'])) {
    header('location: login.php');
    exit;
}

// Support both GET (legacy) and POST (new modal form) requests
$product_id = null;
$approval_notes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // From modal form
    if (!isset($_POST['product_id']) || empty($_POST['product_id'])) {
        $_SESSION['error_message'] = 'Product ID is required.';
        header('location: product.php');
        exit;
    }
    $product_id = intval($_POST['product_id']);
    $approval_notes = isset($_POST['approval_notes']) ? trim($_POST['approval_notes']) : '';
} else {
    // Legacy GET request (backward compatibility)
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        $_SESSION['error_message'] = 'Product ID is required.';
        header('location: product.php');
        exit;
    }
    $product_id = intval($_GET['id']);
}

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
    // Update product to approved status
    $admin_id = $_SESSION['user']['id'] ?? 0;
    $statement = $pdo->prepare("UPDATE tbl_product SET 
        p_approval_status = 'approved',
        p_rejection_reason = NULL,
        p_approved_at = NOW(),
        p_approved_by = ?
        WHERE p_id = ?");
    $statement->execute(array($admin_id, $product_id));
    
    // Get seller information to send notification
    if ($product['seller_id']) {
        $statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_id = ?");
        $statement->execute(array($product['seller_id']));
        $seller = $statement->fetch(PDO::FETCH_ASSOC);
        
        if ($seller && !empty($seller['seller_email'])) {
            // Send approval notification email (optional)
            $to = $seller['seller_email'];
            $subject = "Product Approved - " . $product['p_name'];
            $message = "
            <html>
            <head>
                <title>Product Approved</title>
            </head>
            <body>
                <h2>Good News! Your Product Has Been Approved</h2>
                <p>Dear {$seller['seller_name']},</p>
                <p>We are pleased to inform you that your product has been approved and is now visible to customers.</p>
                <p><strong>Product Details:</strong></p>
                <ul>
                    <li><strong>Product Name:</strong> {$product['p_name']}</li>
                    <li><strong>Price:</strong> ₱" . number_format($product['p_current_price'], 2) . "</li>
                </ul>
                <p>Thank you for being a valued seller on our platform!</p>
                <p>Best regards,<br>Admin Team</p>
            </body>
            </html>
            ";
            
            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/html; charset=UTF-8\r\n";
            $headers .= "From: " . MAIL_FROM . "\r\n";
            
            // Attempt to send email (suppress errors to not block approval)
            @mail($to, $subject, $message, $headers);
        }
    }
    
    $_SESSION['success_message'] = 'Product "' . htmlspecialchars($product['p_name']) . '" has been approved successfully.';
    
} catch (PDOException $e) {
    $_SESSION['error_message'] = 'Error approving product: ' . $e->getMessage();
}

// Redirect back to product list with pending filter
header('location: product.php?filter=pending');
exit;
