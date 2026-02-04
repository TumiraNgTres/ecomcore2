<?php
/**
 * Core Bridge Configuration
 * 
 * Stores API endpoints and credentials for Core 1 ↔ Core 2 integration
 * 
 * @package CoreBridge
 */

// Prevent double definition
if (defined('CORE_BRIDGE_LOADED')) {
    return;
}

define('CORE_BRIDGE_LOADED', true);


/**
 * Core Bridge Configuration Class
 */
class CoreBridgeConfig {
    
    // Core 1 Configuration
    const CORE1_BASE_URL = 'https://core1.lumino-ph.com';
    const CORE1_API_PATH = '/seller/api';
    const CORE1_NAME = 'Core 1 E-commerce';
    
    // Core 2 Configuration
    const CORE2_BASE_URL = 'https://core2.lumino-ph.com';
    const CORE2_API_PATH = '/api/v1';
    const CORE2_NAME = 'Core 2 E-commerce';
    
    // Bridge API Keys (should be set via admin panel in production)
    private static $apiKeys = [];
    
    // Sync Settings
    const SYNC_INTERVAL_MINUTES = 60;
    const REQUEST_TIMEOUT = 30;
    const MAX_RETRIES = 3;
    
    // Features Toggle
    const FEATURE_PRODUCT_SYNC = true;
    const FEATURE_ORDER_VISIBILITY = true;
    const FEATURE_CUSTOMER_SYNC = true;
    const FEATURE_ANALYTICS_AGGREGATION = true;
    const FEATURE_INVENTORY_SYNC = true;
    
    /**
     * Get Core 1 API URL
     */
    public static function getCore1ApiUrl(): string {
        return self::CORE1_BASE_URL . self::CORE1_API_PATH;
    }
    
    /**
     * Get Core 2 API URL
     */
    public static function getCore2ApiUrl(): string {
        return self::CORE2_BASE_URL . self::CORE2_API_PATH;
    }
    
    /**
     * Set API key for a core
     */
    public static function setApiKey(string $core, string $key): void {
        self::$apiKeys[$core] = $key;
    }
    
    /**
     * Get API key for a core
     */
    public static function getApiKey(string $core): ?string {
        return self::$apiKeys[$core] ?? null;
    }
    
    /**
     * Load API keys from database
     */
    public static function loadApiKeysFromDb(PDO $pdo): void {
        try {
            $stmt = $pdo->query("SELECT setting_key, setting_value FROM tbl_bridge_settings WHERE setting_key LIKE 'bridge_%'");
            while ($row = $stmt->fetch()) {
                if ($row['setting_key'] === 'bridge_core1_api_key') {
                    self::$apiKeys['core1'] = $row['setting_value'];
                } elseif ($row['setting_key'] === 'bridge_core2_api_key') {
                    self::$apiKeys['core2'] = $row['setting_value'];
                }
            }
        } catch (PDOException $e) {
            // Table might not exist yet
            error_log("CoreBridge: Could not load API keys - " . $e->getMessage());
        }
    }
    
    /**
     * Save API key to database
     */
    public static function saveApiKeyToDb(PDO $pdo, string $core, string $key): bool {
        try {
            $settingKey = 'bridge_' . $core . '_api_key';
            $stmt = $pdo->prepare("
                INSERT INTO tbl_bridge_settings (setting_key, setting_value) 
                VALUES (?, ?)
                ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
            ");
            $stmt->execute([$settingKey, $key]);
            self::$apiKeys[$core] = $key;
            return true;
        } catch (PDOException $e) {
            error_log("CoreBridge: Could not save API key - " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Detect which core we are currently running on
     */
    public static function detectCurrentCore(): string {
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        if (strpos($host, 'core1') !== false) {
            return 'core1';
        } elseif (strpos($host, 'core2') !== false) {
            return 'core2';
        }
        // Default to core2 for localhost development
        return 'core2';
    }
    
    /**
     * Get the target core (opposite of current)
     */
    public static function getTargetCore(): string {
        return self::detectCurrentCore() === 'core1' ? 'core2' : 'core1';
    }
    
    /**
     * Get target core API URL
     */
    public static function getTargetApiUrl(): string {
        return self::getTargetCore() === 'core1' ? self::getCore1ApiUrl() : self::getCore2ApiUrl();
    }
}
