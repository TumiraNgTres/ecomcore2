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

// Update seller status to active
$statement = $pdo->prepare("UPDATE tbl_seller SET seller_status=1 WHERE seller_id=?");
$statement->execute(array($id));

// Get seller details for email notification
$statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_id=?");
$statement->execute(array($id));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

if(count($result) > 0) {
    $seller = $result[0];
    
    // Send approval email
    $to = $seller['seller_email'];
    $subject = 'Seller Account Approved - Welcome to Our Platform!';
    $message = '
    <html>
    <body>
        <h2>Congratulations! Your Seller Account Has Been Approved</h2>
        <p>Dear ' . $seller['seller_name'] . ',</p>
        
        <p>We are pleased to inform you that your seller account has been approved and is now active!</p>
        
        <div style="background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0;">
            <h3>Your Account Details:</h3>
            <p><strong>Name:</strong> ' . $seller['seller_name'] . '</p>
            <p><strong>Email:</strong> ' . $seller['seller_email'] . '</p>
            <p><strong>Seller ID:</strong> ' . $seller['seller_id'] . '</p>
        </div>
        
        <h3>What You Can Do Now:</h3>
        <ul>
            <li>Login to your seller panel</li>
            <li>Add your products</li>
            <li>Manage your shop settings</li>
            <li>Process customer orders</li>
            <li>Track your sales and earnings</li>
        </ul>
        
        <div style="background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <h3>Getting Started:</h3>
            <p>1. <a href="' . BASE_URL . 'seller/login.php">Login to your seller panel</a></p>
            <p>2. Complete your shop profile</p>
            <p>3. Add your first products</p>
            <p>4. Start selling!</p>
        </div>
        
        <p>If you have any questions or need assistance, please don\'t hesitate to contact our support team.</p>
        
        <p>Welcome to our marketplace family!</p>
        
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

header('location: seller-management.php?success=approved');
?>
