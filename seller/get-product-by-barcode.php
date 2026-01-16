<?php
include("inc/config.php");

$barcode = isset($_GET['barcode']) ? $_GET['barcode'] : '';

if (empty($barcode)) {
    echo json_encode(['error' => 'Barcode is required.']);
    exit;
}

$seller_id = $_SESSION['seller']['seller_id'];

$statement = $pdo->prepare("
    SELECT 
        p.p_id,
        p.p_name,
        p.p_barcode
    FROM tbl_product p
    WHERE p.p_barcode = ? AND p.seller_id = ? AND p.p_is_active = 1
");
$statement->execute([$barcode, $seller_id]);
$product = $statement->fetch(PDO::FETCH_ASSOC);

if ($product) {
    echo json_encode($product);
} else {
    echo json_encode(['error' => 'Product not found.']);
}
?>
