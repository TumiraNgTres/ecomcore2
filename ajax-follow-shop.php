<?php
/**
 * AJAX Handler for Shop Follow/Unfollow
 */
session_start();
require_once('admin/inc/config.php');
require_once('seller/inc/seller-customer-helper.php');

header('Content-Type: application/json');

// Check if customer is logged in
if (!isset($_SESSION['customer'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to follow shops', 'require_login' => true]);
    exit;
}

$customerId = $_SESSION['customer']['cust_id'];
$action = isset($_POST['action']) ? $_POST['action'] : '';
$shopId = isset($_POST['shop_id']) ? (int)$_POST['shop_id'] : 0;
$sellerId = isset($_POST['seller_id']) ? (int)$_POST['seller_id'] : 0;

if (!$shopId || !$sellerId) {
    echo json_encode(['success' => false, 'message' => 'Invalid shop information']);
    exit;
}

// Check if customer is trying to follow their own shop
if (isCustomerLinkedToSeller($pdo, $customerId, $sellerId)) {
    echo json_encode(['success' => false, 'message' => 'You cannot follow your own shop']);
    exit;
}

try {
    if ($action === 'follow') {
        // Check if already following
        $stmt = $pdo->prepare("SELECT follow_id FROM tbl_shop_followers WHERE shop_id = ? AND cust_id = ?");
        $stmt->execute([$shopId, $customerId]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'Already following this shop']);
            exit;
        }
        
        // Insert follow record
        $stmt = $pdo->prepare("INSERT INTO tbl_shop_followers (shop_id, seller_id, cust_id) VALUES (?, ?, ?)");
        $stmt->execute([$shopId, $sellerId, $customerId]);
        
        // Get new follower count
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM tbl_shop_followers WHERE shop_id = ?");
        $stmt->execute([$shopId]);
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        echo json_encode(['success' => true, 'message' => 'Successfully followed shop!', 'follower_count' => $count, 'is_following' => true]);
        
    } elseif ($action === 'unfollow') {
        // Remove follow record
        $stmt = $pdo->prepare("DELETE FROM tbl_shop_followers WHERE shop_id = ? AND cust_id = ?");
        $stmt->execute([$shopId, $customerId]);
        
        // Get new follower count
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM tbl_shop_followers WHERE shop_id = ?");
        $stmt->execute([$shopId]);
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        echo json_encode(['success' => true, 'message' => 'Unfollowed shop', 'follower_count' => $count, 'is_following' => false]);
        
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (PDOException $e) {
    error_log("Follow shop error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
}
?>
