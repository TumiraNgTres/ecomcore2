<?php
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

