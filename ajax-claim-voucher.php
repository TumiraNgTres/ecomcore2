<?php
/**
 * AJAX handler for voucher claiming
 * Allows customers to claim seller vouchers from product or shop pages
 */
session_start();
include('admin/inc/config.php');
include('admin/inc/functions.php');

header('Content-Type: application/json');

// Check if customer is logged in
if(!isset($_SESSION['customer'])) {
    echo json_encode(['success' => false, 'error' => 'Please login to claim vouchers', 'require_login' => true]);
    exit;
}

// Validate request
if(!isset($_POST['voucher_id']) || !is_numeric($_POST['voucher_id'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid voucher']);
    exit;
}

$voucher_id = intval($_POST['voucher_id']);
$cust_id = $_SESSION['customer']['cust_id'];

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
        echo json_encode(['success' => false, 'error' => 'You cannot claim your own shop\'s vouchers']);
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
        echo json_encode(['success' => false, 'error' => 'This voucher is not yet available. It starts on ' . date('M d, Y', strtotime($voucher['start_date']))]);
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
    
    // Check if customer already claimed this voucher
    $stmt = $pdo->prepare("SELECT id, times_used FROM tbl_customer_vouchers WHERE cust_id = ? AND voucher_id = ?");
    $stmt->execute([$cust_id, $voucher_id]);
    $existing_claim = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($existing_claim) {
        // Already claimed
        if($existing_claim['times_used'] >= $voucher['usage_limit_per_customer']) {
            echo json_encode(['success' => false, 'error' => 'You have already used this voucher the maximum number of times']);
        } else {
            echo json_encode(['success' => false, 'error' => 'You have already claimed this voucher', 'already_claimed' => true]);
        }
        exit;
    }
    
    // Claim the voucher
    $stmt = $pdo->prepare("INSERT INTO tbl_customer_vouchers (cust_id, voucher_id, claimed_at, times_used) VALUES (?, ?, NOW(), 0)");
    $stmt->execute([$cust_id, $voucher_id]);
    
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
    
    $shop_name = $voucher['shop_name'] ?: $voucher['seller_name'];
    
    echo json_encode([
        'success' => true, 
        'message' => 'Voucher claimed successfully! You can use it at checkout.',
        'voucher' => [
            'code' => $voucher['voucher_code'],
            'name' => $voucher['voucher_name'],
            'discount' => $discount_display,
            'shop' => $shop_name
        ]
    ]);
    
} catch(PDOException $e) {
    error_log('Voucher claim error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'An error occurred. Please try again.']);
}
