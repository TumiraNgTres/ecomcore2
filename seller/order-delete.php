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

if(!isset($_GET['id'])) {
    header('location: order.php');
    exit;
}

$id = $_GET['id'];

// Verify this order belongs to the seller's products
$statement = $pdo->prepare("SELECT tp.payment_id FROM tbl_payment tp
                           JOIN tbl_order tor ON tp.payment_id = tor.payment_id
                           JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                           WHERE tp.id = ? AND tpr.seller_id = ?
                           LIMIT 1");
$statement->execute(array($id, $seller_id));
$total = $statement->rowCount();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

if($total == 0) {
    header('location: order.php');
    exit;
}

foreach($result as $row) {
    $payment_id = $row['payment_id'];
}

// Delete from tbl_payment
$statement = $pdo->prepare("DELETE FROM tbl_payment WHERE id=?");
$statement->execute(array($id));

// Delete from tbl_order
$statement = $pdo->prepare("DELETE FROM tbl_order WHERE payment_id=?");
$statement->execute(array($payment_id));

header('location: order.php');
?>
