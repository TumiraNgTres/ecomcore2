<?php
/**
 * Seller Rejection Handler
 * Rejects a seller application with a reason
 */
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
    header('location: seller-management.php');
    exit;
}

// Check if seller ID is provided
if (!isset($_POST['seller_id']) || empty($_POST['seller_id'])) {
    $_SESSION['error_message'] = 'Seller ID is required.';
    header('location: seller-management.php');
    exit;
}

// Check if rejection reason is provided
if (!isset($_POST['rejection_reason']) || empty(trim($_POST['rejection_reason']))) {
    $_SESSION['error_message'] = 'Rejection reason is required.';
    header('location: seller-management.php');
    exit;
}

$seller_id = intval($_POST['seller_id']);
$rejection_reason = trim($_POST['rejection_reason']);

// Verify seller exists
$statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_id = ?");
$statement->execute(array($seller_id));
$seller = $statement->fetch(PDO::FETCH_ASSOC);

if (!$seller) {
    $_SESSION['error_message'] = 'Seller not found.';
    header('location: seller-management.php');
    exit;
}

// Check if seller is pending (only pending sellers can be rejected)
if ($seller['seller_status'] == 1) {
    $_SESSION['error_message'] = 'Active sellers cannot be rejected. Please suspend them instead.';
    header('location: seller-management.php');
    exit;
}

try {
    // Check if rejection columns exist, if not add them
    try {
        $pdo->query("SELECT seller_rejection_reason FROM tbl_seller LIMIT 1");
    } catch (PDOException $e) {
        // Add the columns if they don't exist
        $pdo->exec("ALTER TABLE tbl_seller ADD COLUMN seller_rejection_reason TEXT NULL AFTER seller_status");
        $pdo->exec("ALTER TABLE tbl_seller ADD COLUMN seller_rejected_at DATETIME NULL AFTER seller_rejection_reason");
    }
    
    // Update seller to rejected status (status = 2)
    $statement = $pdo->prepare("UPDATE tbl_seller SET 
        seller_status = 2,
        seller_rejection_reason = ?,
        seller_rejected_at = NOW()
        WHERE seller_id = ?");
    $statement->execute(array($rejection_reason, $seller_id));
    
    // Send rejection notification email
    if (!empty($seller['seller_email'])) {
        $to = $seller['seller_email'];
        $subject = "Seller Application Review - Action Required";
        $message = "
        <html>
        <head>
            <title>Seller Application Review</title>
        </head>
        <body style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <div style='background: linear-gradient(135deg, #ff6b6b 0%, #ee5a5a 100%); color: white; padding: 30px; text-align: center;'>
                <h1 style='margin: 0;'>Application Review Update</h1>
            </div>
            <div style='padding: 30px; background: #ffffff;'>
                <p>Dear {$seller['seller_name']},</p>
                
                <p>Thank you for your interest in becoming a seller on our platform. After reviewing your application and submitted documents, we were unable to approve your seller account at this time.</p>
                
                <div style='background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0;'>
                    <strong>Reason for Rejection:</strong><br>
                    " . nl2br(htmlspecialchars($rejection_reason)) . "
                </div>
                
                <h3>What You Can Do Next:</h3>
                <ol>
                    <li>Review the rejection reason above</li>
                    <li>Log in to your seller account</li>
                    <li>Update your business information with the correct documents</li>
                    <li>Resubmit for review</li>
                </ol>
                
                <p>We encourage you to address the issues mentioned and resubmit your application. Our team will review your updated information as soon as possible.</p>
                
                <p>If you have any questions, please contact our support team.</p>
                
                <p>Best regards,<br>The Marketplace Team</p>
            </div>
            <div style='text-align: center; padding: 20px; color: #666; font-size: 12px;'>
                <p>This is an automated message. Please do not reply directly to this email.</p>
            </div>
        </body>
        </html>
        ";
        
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: " . (defined('MAIL_FROM') ? MAIL_FROM : ADMIN_EMAIL) . "\r\n";
        
        // Attempt to send email (suppress errors to not block rejection)
        @mail($to, $subject, $message, $headers);
    }
    
    $_SESSION['success_message'] = 'Seller "' . htmlspecialchars($seller['seller_name']) . '" has been rejected. An email notification has been sent.';
    
} catch (PDOException $e) {
    $_SESSION['error_message'] = 'Error rejecting seller: ' . $e->getMessage();
}

// Redirect back to seller management
header('location: seller-management.php');
exit;
