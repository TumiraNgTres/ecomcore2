<?php
/**
 * Seller Return/Refund/Cancel Rejected
 * 
 * Reject endpoint for return/refund/cancel requests belonging to this seller.
 * Updates status to "Rejected/Cancelled" instead of deleting the record.
 */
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

// Get request ID - support both GET (with confirmation modal) and POST
$request_id = null;
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf->verifyRequest();
    $request_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
} else {
    $request_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
}

if(!$request_id) {
    header('location: return-refund-cancel.php');
    exit;
}

// Verify this request belongs to the seller and get full details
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

// Check if already rejected or refunded
if($request['request_status'] == 'Rejected/Cancelled' || $request['request_status'] == 'Refunded') {
    header('location: return-refund-cancel.php');
    exit;
}

$old_status = $request['request_status'];
$customer_id = $request['customer_id'];
$request_type = $request['request_type'];
$payment_id = $request['payment_id'];
$product_name = $request['product_name'] ?? 'Product';
$customer_name = $request['customer_name'] ?? 'Customer';

// Update status to Rejected/Cancelled
$statement = $pdo->prepare("UPDATE tbl_return_refund_cancel SET request_status = 'Rejected/Cancelled' WHERE request_id = ? AND seller_id = ?");
$statement->execute(array($request_id, $seller_id));

// Send notifications
$notificationManager = new NotificationManager($pdo);

// Notify customer about rejection
$notificationManager->createNotification(
    'customer',
    $customer_id,
    'request_rejected',
    'Request Rejected',
    "Your $request_type request for order #$payment_id ($product_name) has been rejected by the seller. Please contact support if you have questions.",
    "customer-order.php?type=return_refund",
    $request_id
);

// Notify admin about seller's rejection
$notificationManager->createNotification(
    'admin',
    1,
    'cancel_request',
    "$request_type Request Rejected",
    "Seller $seller_name rejected $request_type request #$request_id for order #$payment_id ($product_name). Previous status: $old_status.",
    "return-refund-cancel.php?id=$request_id",
    $request_id
);

header('location: return-refund-cancel.php');
exit;
?>
