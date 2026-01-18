-- SQL Script for Fulfillment System
-- Execute this script in your MySQL database (ecommerceweb)

-- 1. Create tbl_fulfillment_center table
CREATE TABLE IF NOT EXISTS `tbl_fulfillment_center` (
  `center_id` int(11) NOT NULL AUTO_INCREMENT,
  `center_name` varchar(255) NOT NULL,
  `center_address` text,
  `center_city` varchar(100) DEFAULT NULL,
  `center_state` varchar(100) DEFAULT NULL,
  `center_country` varchar(100) DEFAULT NULL,
  `center_phone` varchar(50) DEFAULT NULL,
  `center_email` varchar(255) DEFAULT NULL,
  `center_status` int(1) NOT NULL DEFAULT '1' COMMENT '1=Active, 0=Inactive',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`center_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Create tbl_seller_inventory table
CREATE TABLE IF NOT EXISTS `tbl_seller_inventory` (
  `inventory_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `location_type` varchar(50) NOT NULL DEFAULT 'seller_warehouse' COMMENT 'seller_warehouse, fulfillment_center',
  `location_id` int(11) DEFAULT NULL COMMENT 'fulfillment_center_id if location_type is fulfillment_center, NULL for seller_warehouse',
  `quantity` int(11) NOT NULL DEFAULT '0',
  `reserved_quantity` int(11) NOT NULL DEFAULT '0' COMMENT 'Quantity reserved for pending orders',
  `min_stock_level` int(11) DEFAULT '10' COMMENT 'Minimum stock level before alert',
  `reorder_point` int(11) DEFAULT '20' COMMENT 'Reorder point quantity',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`inventory_id`),
  KEY `seller_id` (`seller_id`),
  KEY `product_id` (`product_id`),
  KEY `location_type` (`location_type`),
  KEY `location_id` (`location_id`),
  CONSTRAINT `fk_inventory_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_inventory_product` FOREIGN KEY (`product_id`) REFERENCES `tbl_product`(`p_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Create tbl_fulfillment_shipment table
CREATE TABLE IF NOT EXISTS `tbl_fulfillment_shipment` (
  `shipment_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `fulfillment_center_id` int(11) NOT NULL,
  `shipment_date` date NOT NULL,
  `expected_arrival_date` date DEFAULT NULL,
  `arrival_date` date DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'pending' COMMENT 'pending, in_transit, received, cancelled',
  `tracking_number` varchar(255) DEFAULT NULL,
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`shipment_id`),
  KEY `seller_id` (`seller_id`),
  KEY `fulfillment_center_id` (`fulfillment_center_id`),
  KEY `status` (`status`),
  CONSTRAINT `fk_shipment_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_shipment_center` FOREIGN KEY (`fulfillment_center_id`) REFERENCES `tbl_fulfillment_center`(`center_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Create tbl_fulfillment_shipment_item table
CREATE TABLE IF NOT EXISTS `tbl_fulfillment_shipment_item` (
  `item_id` int(11) NOT NULL AUTO_INCREMENT,
  `shipment_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT '0',
  `received_quantity` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`item_id`),
  KEY `shipment_id` (`shipment_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `fk_shipment_item_shipment` FOREIGN KEY (`shipment_id`) REFERENCES `tbl_fulfillment_shipment`(`shipment_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_shipment_item_product` FOREIGN KEY (`product_id`) REFERENCES `tbl_product`(`p_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Create tbl_sales_forecast table
CREATE TABLE IF NOT EXISTS `tbl_sales_forecast` (
  `forecast_id` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `forecast_period` varchar(50) NOT NULL DEFAULT 'monthly' COMMENT 'monthly, quarterly, yearly',
  `forecast_date` date NOT NULL,
  `predicted_sales` int(11) DEFAULT '0',
  `actual_sales` int(11) DEFAULT '0',
  `confidence_level` decimal(5,2) DEFAULT '0.00' COMMENT '0.00 to 100.00',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`forecast_id`),
  KEY `seller_id` (`seller_id`),
  KEY `product_id` (`product_id`),
  KEY `forecast_date` (`forecast_date`),
  CONSTRAINT `fk_forecast_seller` FOREIGN KEY (`seller_id`) REFERENCES `tbl_seller`(`seller_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_forecast_product` FOREIGN KEY (`product_id`) REFERENCES `tbl_product`(`p_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Create tbl_order_fulfillment table
CREATE TABLE IF NOT EXISTS `tbl_order_fulfillment` (
  `fulfillment_id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `payment_id` varchar(255) NOT NULL,
  `product_id` int(11) NOT NULL,
  `fulfillment_location` varchar(50) NOT NULL DEFAULT 'seller_warehouse' COMMENT 'seller_warehouse, fulfillment_center',
  `location_id` int(11) DEFAULT NULL COMMENT 'fulfillment_center_id if fulfillment_location is fulfillment_center',
  `fulfillment_status` varchar(50) NOT NULL DEFAULT 'pending' COMMENT 'pending, processing, shipped, delivered, cancelled',
  `shipped_date` date DEFAULT NULL,
  `tracking_number` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`fulfillment_id`),
  KEY `payment_id` (`payment_id`),
  KEY `product_id` (`product_id`),
  KEY `fulfillment_location` (`fulfillment_location`),
  KEY `location_id` (`location_id`),
  CONSTRAINT `fk_fulfillment_product` FOREIGN KEY (`product_id`) REFERENCES `tbl_product`(`p_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample fulfillment centers
INSERT INTO `tbl_fulfillment_center` (`center_name`, `center_address`, `center_city`, `center_state`, `center_country`, `center_phone`, `center_email`, `center_status`) VALUES
('Manila Fulfillment Center', '123 Logistics Avenue', 'Manila', 'Metro Manila', 'Philippines', '+63-2-1234-5678', 'manila@fulfillment.com', 1),
('Cebu Fulfillment Center', '456 Distribution Road', 'Cebu City', 'Cebu', 'Philippines', '+63-32-2345-6789', 'cebu@fulfillment.com', 1),
('Davao Fulfillment Center', '789 Warehouse Street', 'Davao City', 'Davao del Sur', 'Philippines', '+63-82-3456-7890', 'davao@fulfillment.com', 1);

