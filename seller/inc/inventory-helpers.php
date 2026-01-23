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
 * Safely output alert messages using HTML
 * Prevents XSS and provides better UX than JavaScript alerts
 * @param string $message The message to display
 * @param string $type 'error', 'success', 'warning', or 'info'
 */
function outputSafeAlert($message, $type = 'info') {
    if (!empty($message)) {
        $alertClass = 'alert-info';
        $icon = 'fa-info-circle';
        
        switch($type) {
            case 'error':
            case 'danger':
                $alertClass = 'alert-danger';
                $icon = 'fa-times-circle';
                break;
            case 'success':
                $alertClass = 'alert-success';
                $icon = 'fa-check-circle';
                break;
            case 'warning':
                $alertClass = 'alert-warning';
                $icon = 'fa-exclamation-triangle';
                break;
        }
        
        echo '<div class="alert ' . $alertClass . ' alert-dismissible">';
        echo '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>';
        echo '<i class="icon fa ' . $icon . '"></i> ';
        echo strip_tags($message, '<br><strong><em><u><a>');
        echo '</div>';
    }
}

/**
 * Get all active fulfillment centers
 * @param PDO $pdo Database connection
 * @return array Array of fulfillment center records
 */
function getFulfillmentCenters($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM tbl_fulfillment_center WHERE center_status=1 ORDER BY center_name ASC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get seller's products with inventory information
 * @param PDO $pdo Database connection
 * @param int $sellerId Seller ID
 * @param string|null $locationType Optional location type filter
 * @return array Array of product records with inventory data
 */
function getSellerProducts($pdo, $sellerId, $locationType = null) {
    $sql = "SELECT DISTINCT
        tp.p_id,
        tp.p_name,
        tp.p_featured_photo,
        tp.p_current_price,
        COALESCE(SUM(CASE WHEN tsi.location_type = ? THEN tsi.quantity ELSE 0 END), 0) as warehouse_qty,
        COALESCE(SUM(CASE WHEN tsi.location_type = ? THEN tsi.quantity ELSE 0 END), 0) as fc_qty
    FROM tbl_product tp
    LEFT JOIN tbl_seller_inventory tsi ON tp.p_id = tsi.product_id AND tsi.seller_id = ?
    WHERE tp.seller_id = ?
    GROUP BY tp.p_id
    ORDER BY tp.p_name ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([LOCATION_SELLER_WAREHOUSE, LOCATION_FULFILLMENT_CENTER, $sellerId, $sellerId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Format inventory location for display
 * @param string $locationType Location type constant
 * @param string|null $locationName Optional location name (e.g., FC name)
 * @return string Formatted location string
 */
function formatInventoryLocation($locationType, $locationName = null) {
    switch ($locationType) {
        case LOCATION_SELLER_WAREHOUSE:
            return 'Seller Warehouse';
        case LOCATION_FULFILLMENT_CENTER:
            return $locationName ?? 'Fulfillment Center';
        default:
            return ucwords(str_replace('_', ' ', $locationType));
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
    // First check if inventory record exists
    $stmt = $pdo->prepare("SELECT quantity FROM tbl_seller_inventory 
        WHERE seller_id = ? AND product_id = ? AND location_type = ?");
    $stmt->execute([$sellerId, $productId, LOCATION_SELLER_WAREHOUSE]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result) {
        // Inventory system is being used for this product
        $available = (int)$result['quantity'];
    } else {
        // Fallback to legacy product quantity if inventory not initialized
        $stmt = $pdo->prepare("SELECT p_qty FROM tbl_product 
            WHERE p_id = ? AND seller_id = ?");
        $stmt->execute([$productId, $sellerId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        $available = $product ? (int)$product['p_qty'] : 0;
    }
    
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
