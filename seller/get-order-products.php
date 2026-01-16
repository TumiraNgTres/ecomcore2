<?php
ob_start();
session_start();
include("inc/config.php");

// Check if the seller is logged in or not
if(!isset($_SESSION['seller'])) {
    echo '<option value="">Please login</option>';
    exit;
}

$seller_id = $_SESSION['seller']['seller_id'];

if(isset($_POST['payment_id']) && isset($_POST['seller_id'])) {
    $payment_id = $_POST['payment_id'];
    $seller_id = $_POST['seller_id'];

    $statement = $pdo->prepare("SELECT tor.*, tpr.p_featured_photo
                               FROM tbl_order tor
                               JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                               WHERE tor.payment_id = ? AND tpr.seller_id = ?");
    $statement->execute(array($payment_id, $seller_id));
    $products = $statement->fetchAll(PDO::FETCH_ASSOC);

    echo '<option value="">Select Product</option>';
    foreach($products as $product) {
        echo '<option value="'.$product['product_id'].'">';
        echo $product['product_name'];
        echo ' (Size: '.$product['size'].', Color: '.$product['color'].', Qty: '.$product['quantity'].')';
        echo '</option>';
    }
} else {
    echo '<option value="">Invalid request</option>';
}
?>

