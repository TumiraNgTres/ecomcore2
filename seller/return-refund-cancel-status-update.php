<?php
ob_start();
session_start();
include("inc/config.php");

// Check if the seller is logged in or not
if(!isset($_SESSION['seller'])) {
    header('location: login.php');
    exit;
}

$seller_id = $_SESSION['seller']['seller_id'];

if(!isset($_GET['id']) || !isset($_GET['status'])) {
    header('location: return-refund-cancel.php');
    exit;
}

$request_id = $_GET['id'];
$new_status = $_GET['status'];

// Verify this request belongs to the seller
$statement = $pdo->prepare("SELECT * FROM tbl_return_refund_cancel WHERE request_id = ? AND seller_id = ?");
$statement->execute(array($request_id, $seller_id));
$request = $statement->fetch(PDO::FETCH_ASSOC);

if(!$request) {
    header('location: return-refund-cancel.php');
    exit;
}

// Update status
$statement = $pdo->prepare("UPDATE tbl_return_refund_cancel SET request_status = ? WHERE request_id = ? AND seller_id = ?");
$statement->execute(array($new_status, $request_id, $seller_id));

header('location: return-refund-cancel.php');
exit;
?>

