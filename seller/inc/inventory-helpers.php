<?php
/**
 * Inventory Management Helper Functions
 * Reusable utility functions for inventory and fulfillment operations
 */

require_once(__DIR__ . '/inventory-constants.php');

/**
 * Get CSS class for shipment status badge
 * @param string $status The shipment status
 * @return string CSS class string
 */
function getShipmentStatusClass($status) {
    $classes = [
        SHIPMENT_STATUS_PENDING => 'label label-warning',
        SHIPMENT_STATUS_IN_TRANSIT => 'label label-info',
        SHIPMENT_STATUS_PARTIAL => 'label label-primary',
        SHIPMENT_STATUS_RECEIVED => 'label label-success',
        SHIPMENT_STATUS_CANCELLED => 'label label-danger'
    ];
    return isset($classes[$status]) ? $classes[$status] : 'label label-default';
}

/**
 * Get human-readable status text
 * @param string $status The shipment status
 * @return string Formatted status text
 */
function getShipmentStatusText($status) {
    return ucfirst(str_replace('_', ' ', $status));
}

/**
 * Get CSS class for stock level badge
 * @param int $quantity Current stock quantity
 * @param int $minLevel Minimum stock level
 * @param int $reorderPoint Reorder point
 * @return string CSS class string
 */
function getStockLevelClass($quantity, $minLevel, $reorderPoint) {
    if ($quantity <= 0) {
        return 'label label-danger';
    } elseif ($quantity <= $minLevel) {
        return 'label label-warning';
    } elseif ($quantity <= $reorderPoint) {
        return 'label label-info';
    }
    return 'label label-success';
}

/**
 * Get stock status text
 * @param int $quantity Current stock quantity
 * @param int $minLevel Minimum stock level
 * @param int $reorderPoint Reorder point
 * @return string Status text
 */
function getStockStatusText($quantity, $minLevel, $reorderPoint) {
    if ($quantity <= 0) {
        return 'Out of Stock';
    } elseif ($quantity <= $minLevel) {
        return 'Low Stock';
    } elseif ($quantity <= $reorderPoint) {
        return 'Reorder Soon';
    }
    return 'In Stock';
}

/**
 * Safely output alert messages using JavaScript
 * Prevents XSS by using json_encode for proper escaping
 * @param string $message The message to display
 * @param string $type 'error' or 'success'
 */
function outputSafeAlert($message, $type = 'info') {
    if (!empty($message)) {
        echo "<script>alert(" . json_encode(strip_tags($message)) . ")</script>";
    }
}

/**
 * Check if inventory transfer is valid
 * @param PDO $pdo Database connection
 * @param int $sellerId Seller ID
 * @param int $productId Product ID
 * @param int $quantity Quantity to transfer
 * @return array ['valid' => bool, 'available' => int, 'message' => string]
 */
function validateInventoryTransfer($pdo, $sellerId, $productId, $quantity) {
    $stmt = $pdo->prepare("SELECT quantity FROM tbl_seller_inventory 
        WHERE seller_id = ? AND product_id = ? AND location_type = ?");
    $stmt->execute([$sellerId, $productId, LOCATION_SELLER_WAREHOUSE]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $available = $result ? (int)$result['quantity'] : 0;
    
    if ($available < $quantity) {
        return [
            'valid' => false,
            'available' => $available,
            'message' => "Insufficient stock. Available: $available, Requested: $quantity"
        ];
    }
    
    return [
        'valid' => true,
        'available' => $available,
        'message' => ''
    ];
}

/**
 * Update inventory at a location (add or subtract)
 * @param PDO $pdo Database connection
 * @param int $sellerId Seller ID
 * @param int $productId Product ID
 * @param string $locationType Location type constant
 * @param int|null $locationId Location ID (null for warehouse)
 * @param int $quantityChange Positive to add, negative to subtract
 * @return bool Success status
 */
function updateInventoryQuantity($pdo, $sellerId, $productId, $locationType, $locationId, $quantityChange) {
    // Check if record exists
    $stmt = $pdo->prepare("SELECT inventory_id, quantity FROM tbl_seller_inventory 
        WHERE seller_id = ? AND product_id = ? AND location_type = ? AND (location_id = ? OR (location_id IS NULL AND ? IS NULL))");
    $stmt->execute([$sellerId, $productId, $locationType, $locationId, $locationId]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($existing) {
        // Update existing record
        $newQty = max(0, $existing['quantity'] + $quantityChange);
        $stmt = $pdo->prepare("UPDATE tbl_seller_inventory SET quantity = ?, updated_at = NOW() 
            WHERE inventory_id = ?");
        return $stmt->execute([$newQty, $existing['inventory_id']]);
    } elseif ($quantityChange > 0) {
        // Create new record only if adding
        $stmt = $pdo->prepare("INSERT INTO tbl_seller_inventory 
            (seller_id, product_id, location_type, location_id, quantity, min_stock_level, reorder_point) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $sellerId, $productId, $locationType, $locationId, $quantityChange,
            DEFAULT_MIN_STOCK_LEVEL, DEFAULT_REORDER_POINT
        ]);
    }
    
    return true; // No action needed
}
?>
