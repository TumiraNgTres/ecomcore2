<?php
/**
 * Inventory Management System Constants
 * Centralized configuration values for inventory and fulfillment operations
 */

// Stock Level Defaults
define('DEFAULT_MIN_STOCK_LEVEL', 10);
define('DEFAULT_REORDER_POINT', 20);

// Sales Analysis Periods
define('SALES_HISTORY_MONTHS', 3);
define('SALES_TREND_MONTHS', 12);

// Forecast Defaults
define('MAX_MONTHS_OF_STOCK', 999);
define('MIN_CONFIDENCE_LEVEL', 0);
define('MAX_CONFIDENCE_LEVEL', 100);

// Shipment Statuses
define('SHIPMENT_STATUS_PENDING', 'pending');
define('SHIPMENT_STATUS_IN_TRANSIT', 'in_transit');
define('SHIPMENT_STATUS_PARTIAL', 'partial_received');
define('SHIPMENT_STATUS_RECEIVED', 'received');
define('SHIPMENT_STATUS_CANCELLED', 'cancelled');

// Inventory Location Types
define('LOCATION_SELLER_WAREHOUSE', 'seller_warehouse');
define('LOCATION_FULFILLMENT_CENTER', 'fulfillment_center');
?>
