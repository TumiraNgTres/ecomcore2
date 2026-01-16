<?php
/**
 * Cart Tracking Functions
 * Functions to track abandoned carts for analytics
 */

/**
 * Track cart item when added to cart
 */
function trackCartItem($pdo, $product_id, $seller_id, $customer_id = null, $quantity = 1, $price = 0, $session_id = null) {
    if (!$session_id) {
        $session_id = session_id();
    }
    
    // Check if cart item already exists for this session/product
    $statement = $pdo->prepare("
        SELECT cart_id FROM tbl_abandoned_cart 
        WHERE product_id = ? AND seller_id = ? AND session_id = ? AND recovered_at IS NULL
        ORDER BY created_at DESC LIMIT 1
    ");
    $statement->execute(array($product_id, $seller_id, $session_id));
    $existing = $statement->fetch(PDO::FETCH_ASSOC);
    
    if ($existing) {
        // Update existing cart item
        $statement = $pdo->prepare("
            UPDATE tbl_abandoned_cart 
            SET quantity = ?, price = ?, created_at = NOW(), abandoned_at = NULL
            WHERE cart_id = ?
        ");
        $statement->execute(array($quantity, $price, $existing['cart_id']));
    } else {
        // Insert new cart item
        $statement = $pdo->prepare("
            INSERT INTO tbl_abandoned_cart 
            (customer_id, seller_id, product_id, quantity, price, session_id, created_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");
        $statement->execute(array($customer_id, $seller_id, $product_id, $quantity, $price, $session_id));
    }
}

/**
 * Mark cart as recovered when order is completed
 */
function recoverCart($pdo, $session_id, $customer_id = null) {
    $params = array($session_id);
    $where_clause = "session_id = ?";
    
    if ($customer_id) {
        $where_clause .= " OR customer_id = ?";
        $params[] = $customer_id;
    }
    
    $statement = $pdo->prepare("
        UPDATE tbl_abandoned_cart 
        SET recovered_at = NOW()
        WHERE " . $where_clause . " AND recovered_at IS NULL
    ");
    $statement->execute($params);
}

/**
 * Mark carts as abandoned (run via cron)
 */
function markAbandonedCarts($pdo) {
    // Mark carts as abandoned if created more than 24 hours ago and not recovered
    $statement = $pdo->prepare("
        UPDATE tbl_abandoned_cart 
        SET abandoned_at = NOW()
        WHERE abandoned_at IS NULL 
        AND recovered_at IS NULL
        AND created_at < DATE_SUB(NOW(), INTERVAL 24 HOUR)
    ");
    $statement->execute();
    
    return $statement->rowCount();
}

?>

