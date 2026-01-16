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

if(!isset($_GET['id']) || !isset($_GET['task'])) {
    header('location: order.php');
    exit;
}

$id = $_GET['id'];
$task = $_GET['task'];

// Verify this order belongs to the seller's products
$statement = $pdo->prepare("SELECT tp.* FROM tbl_payment tp
                           JOIN tbl_order tor ON tp.payment_id = tor.payment_id
                           JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                           WHERE tp.id = ? AND tpr.seller_id = ?
                           LIMIT 1");
$statement->execute(array($id, $seller_id));
$total = $statement->rowCount();

if($total == 0) {
    header('location: order.php');
    exit;
}

// Update payment status
$statement = $pdo->prepare("UPDATE tbl_payment SET payment_status=? WHERE id=?");
$statement->execute(array($task, $id));
if($task == 'Cancelled') {
    $statement = $pdo->prepare("UPDATE tbl_payment SET delivery_status='Cancelled', delivery_confirmed_at=NULL WHERE id=?");
    $statement->execute(array($id));
}

header('location: order.php');
?>
