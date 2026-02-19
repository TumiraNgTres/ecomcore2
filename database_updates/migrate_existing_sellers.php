<?php
/**
 * Migration Script: Link Existing Sellers to Customer Accounts
 * 
 * This script creates customer accounts for existing sellers and links them.
 * Run this once after applying the link_seller_customer.sql migration.
 */

ob_start();
session_start();
include("../seller/inc/config.php");

// Note: Admin login check removed for easier execution
// You may want to delete this file after running the migration

echo "<h2>Seller-Customer Account Link Migration</h2>\n";
echo "<pre>\n";

try {
    // First, check if the customer_id column exists in tbl_seller
    $checkColumn = $pdo->query("SHOW COLUMNS FROM tbl_seller LIKE 'customer_id'");
    if ($checkColumn->rowCount() == 0) {
        echo "ERROR: The 'customer_id' column does not exist in tbl_seller.\n";
        echo "Please run the link_seller_customer.sql migration first:\n\n";
        echo "  ALTER TABLE tbl_seller ADD COLUMN customer_id INT(11) DEFAULT NULL AFTER seller_id;\n";
        echo "  ALTER TABLE tbl_seller ADD CONSTRAINT fk_seller_customer FOREIGN KEY (customer_id) REFERENCES tbl_customer(cust_id) ON DELETE SET NULL;\n\n";
        echo "</pre>\n";
        exit;
    }
    
    $pdo->beginTransaction();
    
    // Get all sellers without a linked customer account
    $stmt = $pdo->prepare("
        SELECT seller_id, seller_name, seller_email, seller_password, seller_phone 
        FROM tbl_seller 
        WHERE customer_id IS NULL
    ");
    $stmt->execute();
    $sellers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $linked = 0;
    $created = 0;
    $errors = 0;
    
    foreach ($sellers as $seller) {
        echo "Processing seller: {$seller['seller_name']} ({$seller['seller_email']})... ";
        
        // Check if customer exists with same email
        $checkStmt = $pdo->prepare("SELECT cust_id FROM tbl_customer WHERE cust_email = ?");
        $checkStmt->execute([$seller['seller_email']]);
        $existingCustomer = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existingCustomer) {
            // Link to existing customer
            $customerId = $existingCustomer['cust_id'];
            echo "Found existing customer (ID: {$customerId}), linking... ";
            $linked++;
        } else {
            // Create new customer account
            $insertStmt = $pdo->prepare("
                INSERT INTO tbl_customer (
                    cust_name, cust_cname, cust_email, cust_phone,
                    cust_country, cust_address, cust_city, cust_state, cust_zip,
                    cust_b_name, cust_b_cname, cust_b_phone, cust_b_country, cust_b_address, cust_b_city, cust_b_state, cust_b_zip,
                    cust_s_name, cust_s_cname, cust_s_phone, cust_s_country, cust_s_address, cust_s_city, cust_s_state, cust_s_zip,
                    cust_password, cust_token, cust_datetime, cust_timestamp, cust_status
                ) VALUES (
                    ?, '', ?, ?,
                    0, '', '', '', '',
                    '', '', '', 0, '', '', '', '',
                    '', '', '', 0, '', '', '', '',
                    ?, '', ?, ?, 1
                )
            ");
            
            $datetime = date('Y-m-d h:i:s');
            $timestamp = time();
            
            $insertStmt->execute([
                $seller['seller_name'],
                $seller['seller_email'],
                $seller['seller_phone'] ?? '',
                $seller['seller_password'], // Use same hashed password
                $datetime,
                $timestamp
            ]);
            
            $customerId = $pdo->lastInsertId();
            echo "Created new customer (ID: {$customerId}), linking... ";
            $created++;
        }
        
        // Link seller to customer
        $updateStmt = $pdo->prepare("UPDATE tbl_seller SET customer_id = ? WHERE seller_id = ?");
        $updateStmt->execute([$customerId, $seller['seller_id']]);
        
        echo "Done!\n";
    }
    
    $pdo->commit();
    
    echo "\n========================================\n";
    echo "Migration Complete!\n";
    echo "========================================\n";
    echo "Sellers processed: " . count($sellers) . "\n";
    echo "Linked to existing customers: {$linked}\n";
    echo "New customer accounts created: {$created}\n";
    echo "Errors: {$errors}\n";
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Migration rolled back.\n";
}

echo "</pre>\n";
?>
