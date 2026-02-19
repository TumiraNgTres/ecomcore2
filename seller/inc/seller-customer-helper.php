<?php
/**
 * Seller-Customer Account Helper
 * 
 * Functions to manage the link between seller and customer accounts.
 */

/**
 * Load the linked customer session for a seller.
 * Call this after setting $_SESSION['seller'] to enable shopping.
 * 
 * @param PDO $pdo Database connection
 * @param array $sellerData The seller session data
 * @return bool True if customer session was set
 */
function loadLinkedCustomerSession($pdo, $sellerData) {
    try {
        // Check if seller has a linked customer
        if (!empty($sellerData['customer_id'])) {
            // Don't require cust_status = 1 since auto-created customers for sellers
            // should always be accessible regardless of verification status
            $stmt = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_id = ?");
            $stmt->execute([$sellerData['customer_id']]);
            $customer = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($customer) {
                $_SESSION['customer'] = $customer;
                return true;
            }
        }
        
        // Fallback: try to find customer by email
        if (!empty($sellerData['seller_email'])) {
            $stmt = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_email = ?");
            $stmt->execute([$sellerData['seller_email']]);
            $customer = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($customer) {
                $_SESSION['customer'] = $customer;
                
                // Also update the seller record with customer_id for future
                if (!empty($sellerData['seller_id'])) {
                    try {
                        $updateStmt = $pdo->prepare("UPDATE tbl_seller SET customer_id = ? WHERE seller_id = ?");
                        $updateStmt->execute([$customer['cust_id'], $sellerData['seller_id']]);
                    } catch (Exception $e) {
                        // Silently fail if customer_id column doesn't exist yet
                        error_log('loadLinkedCustomerSession update failed: ' . $e->getMessage());
                    }
                }
                
                return true;
            }
        }
        
        return false;
    } catch (Exception $e) {
        error_log('loadLinkedCustomerSession Error: ' . $e->getMessage());
        return false;
    }
}

/**
 * Load the linked seller session for a customer.
 * Call this after setting $_SESSION['customer'] to enable seller dashboard access.
 * 
 * @param PDO $pdo Database connection
 * @param array $customerData The customer session data
 * @return bool True if seller session was set
 */
function loadLinkedSellerSession($pdo, $customerData) {
    try {
        // First try: find seller by customer_id link
        if (!empty($customerData['cust_id'])) {
            $stmt = $pdo->prepare("SELECT * FROM tbl_seller WHERE customer_id = ? AND seller_status = 1");
            $stmt->execute([$customerData['cust_id']]);
            $seller = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($seller) {
                $_SESSION['seller'] = $seller;
                return true;
            }
        }
        
        // Fallback: try to find seller by email
        if (!empty($customerData['cust_email'])) {
            $stmt = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_email = ? AND seller_status = 1");
            $stmt->execute([$customerData['cust_email']]);
            $seller = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($seller) {
                $_SESSION['seller'] = $seller;
                
                // Also update the seller record with customer_id for future
                if (!empty($customerData['cust_id']) && empty($seller['customer_id'])) {
                    try {
                        $updateStmt = $pdo->prepare("UPDATE tbl_seller SET customer_id = ? WHERE seller_id = ?");
                        $updateStmt->execute([$customerData['cust_id'], $seller['seller_id']]);
                    } catch (Exception $e) {
                        error_log('loadLinkedSellerSession update failed: ' . $e->getMessage());
                    }
                }
                
                return true;
            }
        }
        
        return false;
    } catch (Exception $e) {
        error_log('loadLinkedSellerSession Error: ' . $e->getMessage());
        return false;
    }
}

/**
 * Check if a customer is linked to a specific seller.
 * Used to prevent self-interactions (buying own products, following own shop, etc.)
 * 
 * @param PDO $pdo Database connection
 * @param int|string $customerId The customer ID
 * @param int $sellerId The seller ID to check against
 * @return bool True if customer is linked to the seller
 */
function isCustomerLinkedToSeller($pdo, $customerId, $sellerId) {
    try {
        // Skip for Core 1 customers (prefixed with 'C1_')
        if (is_string($customerId) && strpos($customerId, 'C1_') === 0) {
            return false;
        }
        
        // Check if the seller has this customer_id
        $stmt = $pdo->prepare("SELECT seller_id FROM tbl_seller WHERE seller_id = ? AND customer_id = ?");
        $stmt->execute([$sellerId, $customerId]);
        if ($stmt->fetch()) {
            return true;
        }
        
        // Fallback: check by email
        $custStmt = $pdo->prepare("SELECT cust_email FROM tbl_customer WHERE cust_id = ?");
        $custStmt->execute([$customerId]);
        $customer = $custStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($customer) {
            $sellerStmt = $pdo->prepare("SELECT seller_id FROM tbl_seller WHERE seller_id = ? AND seller_email = ?");
            $sellerStmt->execute([$sellerId, $customer['cust_email']]);
            if ($sellerStmt->fetch()) {
                return true;
            }
        }
        
        return false;
    } catch (Exception $e) {
        error_log('isCustomerLinkedToSeller Error: ' . $e->getMessage());
        return false;
    }
}
