<?php
/**
 * Analytics Helper Functions
 * Utility functions for safe database operations
 */

/**
 * Check if a table exists in the database
 * @param PDO $pdo Database connection
 * @param string $table_name Table name to check
 * @return bool True if table exists, false otherwise
 */
function tableExists($pdo, $table_name) {
    try {
        $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$table_name]);
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        error_log("Error checking table existence for $table_name: " . $e->getMessage());
        return false;
    }
}

/**
 * Safe query execution with table existence check
 * Returns default value if table doesn't exist
 * @param PDO $pdo Database connection
 * @param array $tables Tables required for query
 * @param callable $query_callback Callback that executes the query
 * @param mixed $default_value Default value if table missing
 * @return mixed Query result or default value
 */
function safeQuery($pdo, $tables, $query_callback, $default_value = 0) {
    // Check if all required tables exist
    foreach ($tables as $table) {
        if (!tableExists($pdo, $table)) {
            error_log("Analytics table missing: $table - returning default value");
            return $default_value;
        }
    }
    
    try {
        return $query_callback();
    } catch (PDOException $e) {
        error_log("Analytics query error: " . $e->getMessage());
        return $default_value;
    }
}

/**
 * Get list of required analytics tables
 * @return array List of table names
 */
function getRequiredAnalyticsTables() {
    return [
        'tbl_marketing_costs',
        'tbl_abandoned_cart',
        'tbl_customer_satisfaction',
        'tbl_social_media_metrics',
        'tbl_return_refund_cancel'
    ];
}

/**
 * Check which analytics tables are missing
 * @param PDO $pdo Database connection
 * @return array List of missing table names
 */
function getMissingAnalyticsTables($pdo) {
    $required_tables = getRequiredAnalyticsTables();
    $missing = [];
    
    foreach ($required_tables as $table) {
        if (!tableExists($pdo, $table)) {
            $missing[] = $table;
        }
    }
    
    return $missing;
}

/**
 * Safe float conversion with validation
 * @param mixed $value Value to convert
 * @param float $default Default value if conversion fails
 * @return float Converted value or default
 */
function safeFloat($value, $default = 0.0) {
    if ($value === null || $value === false || $value === '') {
        return $default;
    }
    return floatval($value);
}

/**
 * Safe integer conversion with validation
 * @param mixed $value Value to convert
 * @param int $default Default value if conversion fails
 * @return int Converted value or default
 */
function safeInt($value, $default = 0) {
    if ($value === null || $value === false || $value === '') {
        return $default;
    }
    return intval($value);
}

?>
