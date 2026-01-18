<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/CSRF_Protect.php");
include("../admin/inc/NotificationManager.php");
$csrf = new CSRF_Protect();

// Check if the seller is logged in or not
if(!isset($_SESSION['seller'])) {
    header('location: login.php');
    exit;
}

$seller_id = $_SESSION['seller']['seller_id'];
$seller_name = $_SESSION['seller']['seller_name'] ?? 'Seller';

// Support both GET (with confirmation) and POST (with CSRF)
$request_id = null;
$new_status = null;

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf->verifyRequest();
    $request_id = isset($_POST['id']) ? $_POST['id'] : null;
    $new_status = isset($_POST['status']) ? $_POST['status'] : null;
} else {
    // GET method - for backward compatibility, but should be replaced with POST forms
    $request_id = isset($_GET['id']) ? $_GET['id'] : null;
    $new_status = isset($_GET['status']) ? $_GET['status'] : null;
}

if(!$request_id || !$new_status) {
    header('location: return-refund-cancel.php');
    exit;
}

// Verify this request belongs to the seller and get full request details
$statement = $pdo->prepare("SELECT rrc.*, tp.customer_name, tp.payment_id as order_id, tpr.p_name as product_name
    FROM tbl_return_refund_cancel rrc
    LEFT JOIN tbl_payment tp ON rrc.payment_id = tp.payment_id
    LEFT JOIN tbl_product tpr ON rrc.product_id = tpr.p_id
    WHERE rrc.request_id = ? AND rrc.seller_id = ?");
$statement->execute(array($request_id, $seller_id));
$request = $statement->fetch(PDO::FETCH_ASSOC);

if(!$request) {
    header('location: return-refund-cancel.php');
    exit;
}

$old_status = $request['request_status'];
$customer_id = $request['customer_id'];
$request_type = $request['request_type'];
$payment_id = $request['payment_id'];
$product_name = $request['product_name'] ?? 'Product';
$customer_name = $request['customer_name'] ?? 'Customer';

// Update status
$statement = $pdo->prepare("UPDATE tbl_return_refund_cancel SET request_status = ? WHERE request_id = ? AND seller_id = ?");
$statement->execute(array($new_status, $request_id, $seller_id));

// Send notifications for status change
$notificationManager = new NotificationManager($pdo);

// Get status-specific messages for customer
$statusMessages = [
    'Under Review' => "Your $request_type request for order #$payment_id is now under review.",
    'Returning' => "Your $request_type request for order #$payment_id has been approved. Please return the item(s) as instructed.",
    'Refunded' => "Great news! Your $request_type request for order #$payment_id has been processed. Your refund is on the way.",
    'Disputed' => "There is a dispute regarding your $request_type request for order #$payment_id. Please check for seller messages.",
    'Rejected/Cancelled' => "Your $request_type request for order #$payment_id has been rejected. Please contact support if you have questions."
];

$statusTitles = [
    'Under Review' => 'Request Under Review',
    'Returning' => 'Return Approved - Ship Item',
    'Refunded' => 'Refund Processed!',
    'Disputed' => 'Request Disputed',
    'Rejected/Cancelled' => 'Request Rejected'
];

$notificationType = 'request_approved';
if(in_array($new_status, ['Rejected/Cancelled', 'Disputed'])) {
    $notificationType = 'request_rejected';
}

// Notify customer about status change
$notificationManager->createNotification(
    'customer',
    $customer_id,
    $notificationType,
    $statusTitles[$new_status] ?? "Request Status: $new_status",
    $statusMessages[$new_status] ?? "Your $request_type request status has been updated to: $new_status",
    "customer-order.php?type=return_refund",
    $request_id
);

// Notify admin about seller's status change
$notificationManager->createNotification(
    'admin',
    1,
    'cancel_request',
    "$request_type Status Updated",
    "Seller $seller_name updated $request_type request #$request_id for order #$payment_id from '$old_status' to '$new_status'.",
    "return-refund-cancel.php?id=$request_id",
    $request_id
);

header('location: return-refund-cancel.php');
exit;
?>

