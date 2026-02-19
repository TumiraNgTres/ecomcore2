-- Voucher System Database Setup
-- Created: 2026-02-09
-- Description: Creates tables for seller vouchers, customer claims, and redemption tracking

-- =====================================================
-- Table: tbl_vouchers
-- Stores vouchers created by sellers
-- =====================================================
CREATE TABLE IF NOT EXISTS tbl_vouchers (
    voucher_id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    voucher_code VARCHAR(50) NOT NULL,
    voucher_name VARCHAR(255) NOT NULL,
    discount_type ENUM('percentage', 'fixed') NOT NULL DEFAULT 'percentage',
    discount_value DECIMAL(10,2) NOT NULL,
    min_purchase DECIMAL(10,2) DEFAULT 0,
    max_discount DECIMAL(10,2) DEFAULT NULL COMMENT 'Max discount cap for percentage type',
    usage_limit INT DEFAULT NULL COMMENT 'Total uses allowed, NULL = unlimited',
    usage_limit_per_customer INT DEFAULT 1 COMMENT 'Uses per customer',
    used_count INT DEFAULT 0,
    start_date DATETIME NOT NULL,
    end_date DATETIME NOT NULL,
    applies_to ENUM('all_products', 'specific_products') DEFAULT 'all_products',
    product_ids JSON DEFAULT NULL COMMENT 'Array of product IDs if specific_products',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_seller_id (seller_id),
    INDEX idx_voucher_code (voucher_code),
    INDEX idx_is_active (is_active),
    INDEX idx_dates (start_date, end_date),
    UNIQUE KEY unique_seller_code (seller_id, voucher_code),
    
    FOREIGN KEY (seller_id) REFERENCES tbl_seller(seller_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: tbl_customer_vouchers
-- Tracks vouchers claimed by customers
-- =====================================================
CREATE TABLE IF NOT EXISTS tbl_customer_vouchers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cust_id INT NOT NULL,
    voucher_id INT NOT NULL,
    claimed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    times_used INT DEFAULT 0,
    
    INDEX idx_cust_id (cust_id),
    INDEX idx_voucher_id (voucher_id),
    UNIQUE KEY unique_claim (cust_id, voucher_id),
    
    FOREIGN KEY (cust_id) REFERENCES tbl_customer(cust_id) ON DELETE CASCADE,
    FOREIGN KEY (voucher_id) REFERENCES tbl_vouchers(voucher_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: tbl_voucher_redemptions
-- Records each voucher usage in orders
-- =====================================================
CREATE TABLE IF NOT EXISTS tbl_voucher_redemptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voucher_id INT NOT NULL,
    cust_id INT NOT NULL,
    payment_id BIGINT NOT NULL,
    discount_amount DECIMAL(10,2) NOT NULL,
    redeemed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_voucher_id (voucher_id),
    INDEX idx_cust_id (cust_id),
    INDEX idx_payment_id (payment_id),
    
    FOREIGN KEY (voucher_id) REFERENCES tbl_vouchers(voucher_id) ON DELETE CASCADE,
    FOREIGN KEY (cust_id) REFERENCES tbl_customer(cust_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Add voucher columns to tbl_payment
-- =====================================================
ALTER TABLE tbl_payment 
    ADD COLUMN voucher_id INT DEFAULT NULL AFTER payment_status,
    ADD COLUMN voucher_discount DECIMAL(10,2) DEFAULT 0 AFTER voucher_id;
