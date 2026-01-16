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

if(!isset($_GET['id']) || !isset($_GET['id1'])) {
    header('location: product.php');
    exit;
}

$photo_id = $_GET['id'];
$product_id = $_GET['id1'];

// Verify the product belongs to this seller
$statement = $pdo->prepare("SELECT * FROM tbl_product WHERE p_id=? AND seller_id=?");
$statement->execute(array($product_id, $seller_id));
$total = $statement->rowCount();

if($total == 0) {
    header('location: product.php');
    exit;
}

// Get photo name
$statement = $pdo->prepare("SELECT * FROM tbl_product_photo WHERE pp_id=? AND p_id=?");
$statement->execute(array($photo_id, $product_id));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

foreach($result as $row) {
    $photo = $row['photo'];
    if(file_exists('../assets/uploads/product_photos/'.$photo)) {
        unlink('../assets/uploads/product_photos/'.$photo);
    }
}

// Delete from database
$statement = $pdo->prepare("DELETE FROM tbl_product_photo WHERE pp_id=? AND p_id=?");
$statement->execute(array($photo_id, $product_id));

header('location: product-edit.php?id='.$product_id);
?>
