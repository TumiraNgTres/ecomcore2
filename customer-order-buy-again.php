<?php
ob_start();
session_start();
require_once('admin/inc/config.php');
require_once('admin/inc/functions.php');
require_once('admin/inc/CSRF_Protect.php');
$csrf = new CSRF_Protect();

if(!isset($_SESSION['customer'])) {
    header('location: '.BASE_URL.'logout.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

$csrf->verifyRequest();

$payment_id = isset($_POST['payment_id']) ? trim($_POST['payment_id']) : '';
$seller_input = isset($_POST['seller_id']) ? trim($_POST['seller_id']) : '';
$seller_key = $seller_input !== '' ? $seller_input : null;

if($payment_id === '') {
    $_SESSION['order_flash_error'] = 'Missing payment information.';
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_payment WHERE payment_id=? AND customer_email=? LIMIT 1");
$statement->execute(array($payment_id, $_SESSION['customer']['cust_email']));
$payment = $statement->fetch(PDO::FETCH_ASSOC);

if(!$payment) {
    $_SESSION['order_flash_error'] = 'Order not found.';
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

$statement = $pdo->prepare("SELECT tor.*, tpr.p_id as product_ref_id, tpr.p_featured_photo, tpr.p_qty, tpr.seller_id
    FROM tbl_order tor
    LEFT JOIN tbl_product tpr ON tor.product_id = tpr.p_id
    WHERE tor.payment_id=?");
$statement->execute(array($payment_id));
$items = $statement->fetchAll(PDO::FETCH_ASSOC);

if(!$items) {
    $_SESSION['order_flash_error'] = 'No items available for this order.';
    header('location: '.BASE_URL.'customer-order.php');
    exit;
}

function map_name_to_id($pdo, $table, $id_column, $name_column, $name) {
    static $cache = array();
    if($name === '' || $name === null) {
        return 0;
    }
    $cache_key = $table.'_'.$name;
    if(isset($cache[$cache_key])) {
        return $cache[$cache_key];
    }
    $statement = $pdo->prepare("SELECT {$id_column} as id FROM {$table} WHERE {$name_column}=? LIMIT 1");
    $statement->execute(array($name));
    $row = $statement->fetch(PDO::FETCH_ASSOC);
    $cache[$cache_key] = $row ? (int)$row['id'] : 0;
    return $cache[$cache_key];
}

function add_item_to_cart($product_id, $size_id, $size_name, $color_id, $color_name, $qty, $price, $name, $photo) {
    if(!isset($_SESSION['cart_p_id'])) {
        $_SESSION['cart_p_id'][1] = $product_id;
        $_SESSION['cart_size_id'][1] = $size_id;
        $_SESSION['cart_size_name'][1] = $size_name;
        $_SESSION['cart_color_id'][1] = $color_id;
        $_SESSION['cart_color_name'][1] = $color_name;
        $_SESSION['cart_p_qty'][1] = $qty;
        $_SESSION['cart_p_current_price'][1] = $price;
        $_SESSION['cart_p_name'][1] = $name;
        $_SESSION['cart_p_featured_photo'][1] = $photo;
        return;
    }

    $index = null;
    $count = count($_SESSION['cart_p_id']);
    for($i=1;$i<=$count;$i++) {
        if($_SESSION['cart_p_id'][$i] == $product_id && $_SESSION['cart_size_id'][$i] == $size_id && $_SESSION['cart_color_id'][$i] == $color_id) {
            $index = $i;
            break;
        }
    }

    if($index) {
        $_SESSION['cart_p_qty'][$index] += $qty;
    } else {
        $new_key = $count + 1;
        $_SESSION['cart_p_id'][$new_key] = $product_id;
        $_SESSION['cart_size_id'][$new_key] = $size_id;
        $_SESSION['cart_size_name'][$new_key] = $size_name;
        $_SESSION['cart_color_id'][$new_key] = $color_id;
        $_SESSION['cart_color_name'][$new_key] = $color_name;
        $_SESSION['cart_p_qty'][$new_key] = $qty;
        $_SESSION['cart_p_current_price'][$new_key] = $price;
        $_SESSION['cart_p_name'][$new_key] = $name;
        $_SESSION['cart_p_featured_photo'][$new_key] = $photo;
    }
}

$added = 0;
$skipped = array();

foreach ($items as $item) {
    $itemSellerKey = $item['seller_id'] ? $item['seller_id'] : 'platform';
    if($seller_key !== null && $seller_key !== '' && (string)$seller_key !== (string)$itemSellerKey) {
        continue;
    }

    if(!$item['product_id']) {
        $skipped[] = $item['product_name'].' (no reference product)';
        continue;
    }

    $available_qty = isset($item['p_qty']) ? (int)$item['p_qty'] : 0;
    if($available_qty <= 0) {
        $skipped[] = $item['product_name'].' is currently out of stock.';
        continue;
    }

    $size_id = map_name_to_id($pdo, 'tbl_size', 'size_id', 'size_name', $item['size']);
    $color_id = map_name_to_id($pdo, 'tbl_color', 'color_id', 'color_name', $item['color']);
    $qty_to_add = min($item['quantity'], $available_qty);
    if($qty_to_add <= 0) {
        $skipped[] = 'Unable to add '.$item['product_name'].' due to stock limits.';
        continue;
    }

    $photo = $item['p_featured_photo'] ? $item['p_featured_photo'] : 'no-photo1.jpg';
    add_item_to_cart(
        $item['product_id'],
        $size_id,
        $item['size'],
        $color_id,
        $item['color'],
        $qty_to_add,
        $item['unit_price'],
        $item['product_name'],
        $photo
    );
    $added++;
}

if($added > 0) {
    $_SESSION['order_flash_success'] = "Added {$added} item(s) to your cart.";
} else {
    $_SESSION['order_flash_error'] = !empty($skipped) ? implode(' ', $skipped) : 'Unable to add these items to the cart.';
}

header('location: '.BASE_URL.'cart.php');
exit;

