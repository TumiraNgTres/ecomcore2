<?php
/**
 * Admin Return/Refund/Cancel Status Update
 * 
 * Quick status update endpoint for return/refund/cancel requests.
 */
ob_start();
session_start();
include("inc/config.php");
include("inc/CSRF_Protect.php");
include("inc/ReturnRefundCancelManager.php");
include("inc/NotificationManager.php");

$csrf = new CSRF_Protect();

// Check if admin is logged in
if(!isset($_SESSION['admin'])) {
    header('location: login.php');
    exit;
}

// Get parameters
$request_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$new_status = isset($_GET['status']) ? trim($_GET['status']) : '';

if(!$request_id || !$new_status) {
    header('location: return-refund-cancel.php');
    exit;
}

// Initialize manager
$manager = new ReturnRefundCancelManager($pdo);

// Validate status
$validStatuses = $manager->getRequestStatuses();
if(!in_array($new_status, $validStatuses)) {
    header('location: return-refund-cancel.php');
    exit;
}

// Verify request exists and get full details
$request = $manager->getRequestById($request_id);
if(!$request) {
    header('location: return-refund-cancel.php');
    exit;
}

$old_status = $request['request_status'];
$customer_id = $request['customer_id'];
$seller_id = $request['seller_id'];
$request_type = $request['request_type'];
$payment_id = $request['payment_id'];
$product_name = $request['product_name'] ?? $request['product_display_name'] ?? 'Product';
$customer_name = $request['customer_name'] ?? $request['customer_display_name'] ?? 'Customer';

// Update status with admin note
$adminNote = "Status changed to '$new_status' by admin";
$manager->updateStatus($request_id, $new_status, $adminNote);

// Send notifications
$notificationManager = new NotificationManager($pdo);

// Get status-specific messages for customer
$statusMessages = [
    'Under Review' => "Your $request_type request for order #$payment_id is now under review by the admin.",
    'Returning' => "Your $request_type request for order #$payment_id has been approved. Please return the item(s) as instructed.",
    'Refunded' => "Great news! Your $request_type request for order #$payment_id has been processed. Your refund is on the way.",
    'Disputed' => "There is a dispute regarding your $request_type request for order #$payment_id. An admin is reviewing the case.",
    'Rejected/Cancelled' => "Your $request_type request for order #$payment_id has been rejected by admin. Please contact support if you have questions."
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

// Notify seller about admin's status change
if($seller_id) {
    $sellerMessages = [
        'Under Review' => "Admin has set request #$request_id for order #$payment_id to 'Under Review'.",
        'Returning' => "Admin approved the return for request #$request_id (order #$payment_id). Customer will ship the item back.",
        'Refunded' => "Admin processed refund for request #$request_id (order #$payment_id).",
        'Disputed' => "Admin flagged request #$request_id (order #$payment_id) as disputed. Please review.",
        'Rejected/Cancelled' => "Admin rejected request #$request_id (order #$payment_id)."
    ];
    
    $notificationManager->createNotification(
        'seller',
        $seller_id,
        'cancel_request',
        "Admin Updated Request #$request_id",
        $sellerMessages[$new_status] ?? "Admin updated $request_type request #$request_id to: $new_status",
        "return-refund-cancel.php",
        $request_id
    );
}

header('location: return-refund-cancel.php');
exit;
