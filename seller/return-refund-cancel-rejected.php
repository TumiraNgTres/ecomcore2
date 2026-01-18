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
$csrf = new CSRF_Protect();

// Check if the seller is logged in or not
if(!isset($_SESSION['seller'])) {
    header('location: login.php');
    exit;
}

$seller_id = $_SESSION['seller']['seller_id'];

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

// Verify this request belongs to the seller
$statement = $pdo->prepare("SELECT * FROM tbl_return_refund_cancel WHERE request_id = ? AND seller_id = ?");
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

// Update status to Rejected/Cancelled
$statement = $pdo->prepare("UPDATE tbl_return_refund_cancel SET request_status = 'Rejected/Cancelled' WHERE request_id = ? AND seller_id = ?");
$statement->execute(array($request_id, $seller_id));

header('location: return-refund-cancel.php');
exit;
?>
