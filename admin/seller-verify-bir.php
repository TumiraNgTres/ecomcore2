<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';

$csrf = new CSRF_Protect();

if(!isset($_SESSION['user'])) {
    header('location: login.php');
    exit;
}

if(!isset($_GET['id'])) {
    header('location: seller-management.php');
    exit;
}

$id = $_GET['id'];

// Get seller details before update
$statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_id=?");
$statement->execute(array($id));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

if(count($result) == 0) {
    header('location: seller-management.php?error=seller_not_found');
    exit;
}

$seller = $result[0];

// Check if BIR certificate exists
if(empty($seller['bir_certificate_registration'])) {
    header('location: seller-edit.php?id=' . $id . '&error=no_bir_document');
    exit;
}

// Update BIR certificate verification to verified (1)
$statement = $pdo->prepare("UPDATE tbl_seller SET bir_certificate_verified=1, updated_at=NOW() WHERE seller_id=?");
$statement->execute(array($id));

// Send verification confirmation email to seller using PHPMailer
$email_sent = false;

try {
    $mail = new PHPMailer(true);
    
    // Server settings
    $mail->isSMTP();
    $mail->Host       = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = defined('SMTP_USER') ? SMTP_USER : '';
    $mail->Password   = defined('SMTP_PASS') ? SMTP_PASS : '';
    if(defined('SMTP_SECURE') && SMTP_SECURE === 'ssl'){
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    } elseif(defined('SMTP_SECURE') && SMTP_SECURE === 'tls'){
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    }
    $mail->Port = defined('SMTP_PORT') ? SMTP_PORT : 587;
    $mail->SMTPDebug = 0;
    
    // Recipients
    $fromAddress = defined('MAIL_FROM') ? MAIL_FROM : 'noreply@yoursite.com';
    $fromName = defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : 'Lumino Core2';
    $mail->setFrom($fromAddress, $fromName);
    $mail->addAddress($seller['seller_email'], $seller['seller_name']);
    
    // Content
    $mail->isHTML(true);
    $mail->Subject = 'BIR Certificate of Registration Verified';
    $mail->Body = '
    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
        <div style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); color: white; padding: 30px; text-align: center;">
            <h1 style="margin: 0;">BIR Certificate Verified</h1>
        </div>
        <div style="padding: 30px; background: #f9f9f9;">
            <p>Dear <strong>' . htmlspecialchars($seller['seller_name']) . '</strong>,</p>
            
            <p>We are pleased to inform you that your BIR Certificate of Registration has been successfully verified.</p>
            
            <div style="background: #d4edda; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #28a745;">
                <h3 style="color: #155724; margin-top: 0;">Verification Status</h3>
                <p><strong>Document:</strong> BIR Certificate of Registration</p>
                <p><strong>Status:</strong> <span style="color: #28a745; font-weight: bold;">✓ Verified</span></p>
                <p><strong>Date:</strong> ' . date('F j, Y g:i A') . '</p>
            </div>
            
            <p>This verification confirms that your tax registration documents are in order. You can continue selling on our platform without interruption.</p>
            
            <p>If you have any questions, please contact our support team.</p>
        </div>
        <div style="text-align: center; padding: 20px; color: #666; font-size: 12px;">
            <p>Best regards,<br>The Marketplace Team</p>
            <p>This is an automated message. Please do not reply.</p>
        </div>
    </div>';
    
    $mail->AltBody = "Dear {$seller['seller_name']},\n\nYour BIR Certificate of Registration has been successfully verified.\n\nDocument: BIR Certificate of Registration\nStatus: Verified\nDate: " . date('F j, Y g:i A') . "\n\nThis verification confirms that your tax registration documents are in order.\n\nBest regards,\nThe Marketplace Team";
    
    $mail->send();
    $email_sent = true;
    
} catch (Exception $e) {
    error_log('BIR Verification Email Error: ' . $e->getMessage());
}

if ($email_sent) {
    header('location: seller-edit.php?id=' . $id . '&success=bir_verified');
} else {
    header('location: seller-edit.php?id=' . $id . '&success=bir_verified_no_email');
}
?>
