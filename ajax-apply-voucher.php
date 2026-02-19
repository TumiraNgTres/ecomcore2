<?php
/**
 * AJAX handler for applying vouchers at checkout
 * Calculates and returns discount amount based on voucher and cart contents
 */
session_start();
include('admin/inc/config.php');
include('admin/inc/functions.php');

header('Content-Type: application/json');

// Check if customer is logged in
if(!isset($_SESSION['customer'])) {
    echo json_encode(['success' => false, 'error' => 'Please login to use vouchers']);
    exit;
}

// Validate request
if(!isset($_POST['voucher_id']) || !is_numeric($_POST['voucher_id'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid voucher']);
    exit;
}

$voucher_id = intval($_POST['voucher_id']);
$cust_id = $_SESSION['customer']['cust_id'];

// Get cart total from session
$cart_total = 0;
$cart_seller_ids = [];
$cart_product_ids = [];

if(isset($_SESSION['cart_p_id']) && isset($_SESSION['cart_p_current_price']) && isset($_SESSION['cart_p_qty'])) {
    foreach($_SESSION['cart_p_id'] as $key => $product_id) {
        $price = isset($_SESSION['cart_p_current_price'][$key]) ? floatval($_SESSION['cart_p_current_price'][$key]) : 0;
        $qty = isset($_SESSION['cart_p_qty'][$key]) ? intval($_SESSION['cart_p_qty'][$key]) : 1;
        $cart_total += $price * $qty;
        $cart_product_ids[] = $product_id;
        
        // Get seller ID for this product
        $stmt = $pdo->prepare("SELECT seller_id FROM tbl_product WHERE p_id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        if($product && $product['seller_id']) {
            $cart_seller_ids[] = $product['seller_id'];
        }
    }
}

$cart_seller_ids = array_unique($cart_seller_ids);

try {
    // Get voucher details
    $stmt = $pdo->prepare("SELECT v.*, s.seller_name, sh.shop_name 
                           FROM tbl_vouchers v
                           LEFT JOIN tbl_seller s ON v.seller_id = s.seller_id
                           LEFT JOIN tbl_shop sh ON v.seller_id = sh.seller_id
                           WHERE v.voucher_id = ?");
    $stmt->execute([$voucher_id]);
    $voucher = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$voucher) {
        echo json_encode(['success' => false, 'error' => 'Voucher not found']);
        exit;
    }
    
    // Check if customer is the owner of this voucher (seller-customer link)
    $stmt = $pdo->prepare("SELECT seller_id FROM tbl_seller WHERE customer_id = ?");
    $stmt->execute([$cust_id]);
    $linked_seller = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($linked_seller && $linked_seller['seller_id'] == $voucher['seller_id']) {
        echo json_encode(['success' => false, 'error' => 'You cannot use your own shop\'s vouchers']);
        exit;
    }
    
    // Check if customer has claimed this voucher
    $stmt = $pdo->prepare("SELECT id, times_used FROM tbl_customer_vouchers WHERE cust_id = ? AND voucher_id = ?");
    $stmt->execute([$cust_id, $voucher_id]);
    $claim = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$claim) {
        echo json_encode(['success' => false, 'error' => 'You have not claimed this voucher. Please claim it first.']);
        exit;
    }
    
    // Check if customer has exceeded per-customer limit
    if($claim['times_used'] >= $voucher['usage_limit_per_customer']) {
        echo json_encode(['success' => false, 'error' => 'You have already used this voucher the maximum number of times allowed.']);
        exit;
    }
    
    // Check if voucher is active
    if(!$voucher['is_active']) {
        echo json_encode(['success' => false, 'error' => 'This voucher is no longer active']);
        exit;
    }
    
    // Check if voucher is within valid date range
    $now = date('Y-m-d H:i:s');
    if($voucher['start_date'] > $now) {
        echo json_encode(['success' => false, 'error' => 'This voucher is not yet valid']);
        exit;
    }
    
    if($voucher['end_date'] < $now) {
        echo json_encode(['success' => false, 'error' => 'This voucher has expired']);
        exit;
    }
    
    // Check if usage limit reached
    if($voucher['usage_limit'] && $voucher['used_count'] >= $voucher['usage_limit']) {
        echo json_encode(['success' => false, 'error' => 'This voucher has reached its usage limit']);
        exit;
    }
    
    // Check if voucher seller has products in cart
    if(!in_array($voucher['seller_id'], $cart_seller_ids)) {
        $shop_name = $voucher['shop_name'] ?: $voucher['seller_name'];
        echo json_encode(['success' => false, 'error' => 'This voucher is only valid for products from "' . $shop_name . '"']);
        exit;
    }
    
    // Calculate applicable cart total (only for voucher seller's products)
    $applicable_total = 0;
    foreach($_SESSION['cart_p_id'] as $key => $product_id) {
        $stmt = $pdo->prepare("SELECT seller_id FROM tbl_product WHERE p_id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($product && $product['seller_id'] == $voucher['seller_id']) {
            // Check if voucher applies to this specific product
            if($voucher['applies_to'] == 'all_products' || 
               ($voucher['applies_to'] == 'specific_products' && 
                $voucher['product_ids'] && 
                in_array($product_id, json_decode($voucher['product_ids'], true) ?: []))) {
                $price = floatval($_SESSION['cart_p_current_price'][$key]);
                $qty = intval($_SESSION['cart_p_qty'][$key]);
                $applicable_total += $price * $qty;
            }
        }
    }
    
    if($applicable_total <= 0) {
        echo json_encode(['success' => false, 'error' => 'This voucher does not apply to any products in your cart']);
        exit;
    }
    
    // Check minimum purchase
    if($voucher['min_purchase'] > 0 && $applicable_total < $voucher['min_purchase']) {
        echo json_encode([
            'success' => false, 
            'error' => 'Minimum purchase of ₱' . number_format($voucher['min_purchase'], 2) . ' required. Current applicable total: ₱' . number_format($applicable_total, 2)
        ]);
        exit;
    }
    
    // Calculate discount
    $discount_amount = 0;
    if($voucher['discount_type'] == 'percentage') {
        $discount_amount = $applicable_total * ($voucher['discount_value'] / 100);
        // Apply max discount cap if set
        if($voucher['max_discount'] && $discount_amount > $voucher['max_discount']) {
            $discount_amount = $voucher['max_discount'];
        }
    } else {
        $discount_amount = $voucher['discount_value'];
        // Cannot exceed applicable total
        if($discount_amount > $applicable_total) {
            $discount_amount = $applicable_total;
        }
    }
    
    $discount_amount = round($discount_amount, 2);
    
    // Store applied voucher in session
    $_SESSION['applied_voucher'] = [
        'voucher_id' => $voucher['voucher_id'],
        'voucher_code' => $voucher['voucher_code'],
        'voucher_name' => $voucher['voucher_name'],
        'discount_amount' => $discount_amount,
        'seller_id' => $voucher['seller_id'],
        'shop_name' => $voucher['shop_name'] ?: $voucher['seller_name']
    ];
    
    // Format discount display
    $discount_display = '';
    if($voucher['discount_type'] == 'percentage') {
        $discount_display = number_format($voucher['discount_value'], 0) . '% OFF';
        if($voucher['max_discount']) {
            $discount_display .= ' (up to ₱' . number_format($voucher['max_discount'], 0) . ')';
        }
    } else {
        $discount_display = '₱' . number_format($voucher['discount_value'], 0) . ' OFF';
    }
    
    $new_total = $cart_total - $discount_amount;
    if($new_total < 0) $new_total = 0;
    
    echo json_encode([
        'success' => true, 
        'message' => 'Voucher applied successfully!',
        'voucher' => [
            'code' => $voucher['voucher_code'],
            'name' => $voucher['voucher_name'],
            'discount_display' => $discount_display,
            'shop' => $voucher['shop_name'] ?: $voucher['seller_name']
        ],
        'discount_amount' => $discount_amount,
        'discount_formatted' => '₱' . number_format($discount_amount, 2),
        'new_total' => $new_total,
        'new_total_formatted' => '₱' . number_format($new_total, 2)
    ]);
    
} catch(PDOException $e) {
    error_log('Voucher apply error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'An error occurred. Please try again.']);
}
