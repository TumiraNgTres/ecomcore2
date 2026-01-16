<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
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

// Update seller status to suspended
$statement = $pdo->prepare("UPDATE tbl_seller SET seller_status=0 WHERE seller_id=?");
$statement->execute(array($id));

// Get seller details for email notification
$statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_id=?");
$statement->execute(array($id));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

if(count($result) > 0) {
    $seller = $result[0];
    
    // Send suspension email
    $to = $seller['seller_email'];
    $subject = 'Seller Account Suspended - Action Required';
    $message = '
    <html>
    <body>
        <h2>Your Seller Account Has Been Suspended</h2>
        <p>Dear ' . $seller['seller_name'] . ',</p>
        
        <p>We regret to inform you that your seller account has been temporarily suspended.</p>
        
        <div style="background: #fff3cd; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #ffc107;">
            <h3>Account Status:</h3>
            <p><strong>Status:</strong> Suspended</p>
            <p><strong>Date:</strong> ' . date('Y-m-d H:i:s') . '</p>
        </div>
        
        <h3>What This Means:</h3>
        <ul>
            <li>Your products are no longer visible to customers</li>
            <li>You cannot process new orders</li>
            <li>Your seller panel access is restricted</li>
        </ul>
        
        <h3>Next Steps:</h3>
        <p>Please contact our support team to resolve any issues and reactivate your account.</p>
        
        <div style="background: #f8d7da; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #dc3545;">
            <p><strong>Contact Support:</strong></p>
            <p>Email: ' . ADMIN_EMAIL . '</p>
            <p>We are here to help you resolve this matter quickly.</p>
        </div>
        
        <p>Best regards,<br>
        The Marketplace Team</p>
    </body>
    </html>
    ';
    
    $headers = 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
    $headers .= 'From: ' . ADMIN_EMAIL . "\r\n";
    
    mail($to, $subject, $message, $headers);
}

header('location: seller-management.php?success=suspended');
?>
