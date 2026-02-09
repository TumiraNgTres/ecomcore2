<?php
/**
 * Seller Suspend Handler
 * 
 * Handles suspension of seller accounts with reason tracking
 * Supports both GET (legacy) and POST (with reason) methods
 */
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
include("inc/NotificationManager.php");
$csrf = new CSRF_Protect();

if(!isset($_SESSION['user'])) {
    header('location: login.php');
    exit;
}

$notificationManager = new NotificationManager($pdo);

// Get seller ID from POST (modal form) or GET (legacy)
$id = null;
$suspension_reason = 'Account suspended by administrator';
$suspension_details = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    // New method with reason
    if(!isset($_POST['seller_id']) || empty($_POST['seller_id'])) {
        $_SESSION['error_message'] = 'Invalid seller ID.';
        header('location: seller-management.php');
        exit;
    }
    $id = $_POST['seller_id'];
    $suspension_reason = isset($_POST['suspension_reason']) ? trim($_POST['suspension_reason']) : 'Account suspended';
    $suspension_details = isset($_POST['suspension_details']) ? trim($_POST['suspension_details']) : '';
} else {
    // Legacy GET method
    if(!isset($_GET['id'])) {
        header('location: seller-management.php');
        exit;
    }
    $id = $_GET['id'];
}

// Update seller status to suspended
$statement = $pdo->prepare("UPDATE tbl_seller SET seller_status=0 WHERE seller_id=?");
$statement->execute(array($id));

// Get seller details for email notification
$statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_id=?");
$statement->execute(array($id));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

if(count($result) > 0) {
    $seller = $result[0];
    
    // Build full reason text
    $full_reason = $suspension_reason;
    if(!empty($suspension_details)) {
        $full_reason .= "\n\nDetails: " . $suspension_details;
    }
    
    // Send suspension email with reason
    $to = $seller['seller_email'];
    $subject = 'Seller Account Suspended - Action Required';
    $message = '
    <html>
    <body>
        <h2>Your Seller Account Has Been Suspended</h2>
        <p>Dear ' . htmlspecialchars($seller['seller_name']) . ',</p>
        
        <p>We regret to inform you that your seller account has been suspended due to the following reason:</p>
        
        <div style="background: #fff3cd; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #ffc107;">
            <h3>Suspension Reason:</h3>
            <p><strong>' . htmlspecialchars($suspension_reason) . '</strong></p>
            ' . (!empty($suspension_details) ? '<p>' . nl2br(htmlspecialchars($suspension_details)) . '</p>' : '') . '
        </div>
        
        <h3>What This Means:</h3>
        <ul>
            <li>Your products are no longer visible to customers</li>
            <li>You cannot process new orders</li>
            <li>Your seller panel access is restricted</li>
        </ul>
        
        <h3>Next Steps:</h3>
        <p>If you believe this suspension was made in error, please contact our support team to appeal this decision.</p>
        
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
    
    // Send in-app notification to seller
    $notificationManager->createNotification(
        'seller',
        $id,
        'suspension',
        'Account Suspended',
        "Your seller account has been suspended. Reason: " . $suspension_reason . (!empty($suspension_details) ? " - " . $suspension_details : "") . ". Please contact support if you believe this is an error.",
        null,
        null
    );
}

$_SESSION['success_message'] = 'Seller has been suspended successfully.';
header('location: seller-management.php?success=suspended');
?>
