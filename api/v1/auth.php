<?php
/**
 * API Authentication Module
 * Validates API tokens and handles rate limiting
 */

require_once(__DIR__ . '/../../seller/inc/config.php');

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

/**
 * API Authentication Class
 */
class APIAuth {
    private static $pdo = null;
    private static $seller = null;
    private static $token_data = null;
    
    /**
     * Initialize database connection
     */
    private static function init() {
        global $pdo;
        self::$pdo = $pdo;
    }
    
    /**
     * Extract bearer token from request headers
     * @return string|null Token if found
     */
    public static function getBearerToken() {
        $headers = [];
        
        // Get headers - works in different server environments
        if (function_exists('getallheaders')) {
            $headers = getallheaders();
        } else {
            foreach ($_SERVER as $name => $value) {
                if (substr($name, 0, 5) === 'HTTP_') {
                    $name = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))));
                    $headers[$name] = $value;
                }
            }
        }
        
        // Make headers case-insensitive
        $headers = array_change_key_case($headers, CASE_LOWER);
        
        if (isset($headers['authorization'])) {
            $matches = [];
            if (preg_match('/Bearer\s+(.*)$/i', $headers['authorization'], $matches)) {
                return trim($matches[1]);
            }
        }
        
        return null;
    }
    
    /**
     * Validate API token and return seller data
     * @param string $token Raw API token from request
     * @return array Seller data if valid
     */
    public static function validateToken($token) {
        self::init();
        
        if (empty($token)) {
            self::sendError(401, 'No API token provided');
        }
        
        // Hash the token just like we did when creating it
        $hashed_token = hash('sha256', $token);
        
        // Lookup token
        $stmt = self::$pdo->prepare("
            SELECT t.*, s.seller_id, s.seller_name, s.seller_email, s.seller_status
            FROM tbl_seller_api_tokens t
            INNER JOIN tbl_seller s ON t.seller_id = s.seller_id
            WHERE t.token = ? AND t.status = 'active'
        ");
        $stmt->execute([$hashed_token]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$result) {
            self::sendError(401, 'Invalid or inactive API token');
        }
        
        // Check if token is expired
        if ($result['expires_at'] && strtotime($result['expires_at']) < time()) {
            self::sendError(401, 'API token has expired');
        }
        
        // Check if seller is active
        if ($result['seller_status'] != 1) {
            self::sendError(403, 'Seller account is inactive');
        }
        
        // Check rate limit
        self::checkRateLimit($result['token_id'], $result['rate_limit']);
        
        // Update last used timestamp
        $stmt = self::$pdo->prepare("
            UPDATE tbl_seller_api_tokens 
            SET last_used_at = NOW(), last_used_ip = ? 
            WHERE token_id = ?
        ");
        $stmt->execute([self::getClientIP(), $result['token_id']]);
        
        self::$token_data = $result;
        self::$seller = [
            'seller_id' => $result['seller_id'],
            'seller_name' => $result['seller_name'],
            'seller_email' => $result['seller_email']
        ];
        
        return self::$seller;
    }
    
    /**
     * Check if token has required permission
     * @param string $permission Permission to check (e.g., 'products:read')
     * @return bool
     */
    public static function hasPermission($permission) {
        if (!self::$token_data) {
            return false;
        }
        
        $permissions = json_decode(self::$token_data['permissions'], true) ?: [];
        return in_array($permission, $permissions);
    }
    
    /**
     * Require specific permission or send 403 error
     * @param string $permission Required permission
     */
    public static function requirePermission($permission) {
        if (!self::hasPermission($permission)) {
            self::sendError(403, "Permission denied. Required: $permission");
        }
    }
    
    /**
     * Check rate limit for token
     * @param int $token_id Token ID
     * @param int $limit Requests per hour limit
     */
    private static function checkRateLimit($token_id, $limit) {
        $stmt = self::$pdo->prepare("
            SELECT COUNT(*) as request_count
            FROM tbl_api_request_log
            WHERE token_id = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)
        ");
        $stmt->execute([$token_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['request_count'] >= $limit) {
            header('X-RateLimit-Limit: ' . $limit);
            header('X-RateLimit-Remaining: 0');
            header('X-RateLimit-Reset: ' . (time() + 3600));
            self::sendError(429, 'Rate limit exceeded. Try again later.');
        }
        
        // Set rate limit headers
        $remaining = max(0, $limit - $result['request_count'] - 1);
        header('X-RateLimit-Limit: ' . $limit);
        header('X-RateLimit-Remaining: ' . $remaining);
    }
    
    // Static properties for deferred logging
    private static $pending_log = null;
    private static $start_time = null;
    
    /**
     * Set start time for response time calculation
     */
    public static function setStartTime($time) {
        self::$start_time = $time;
    }
    
    /**
     * Register a request for logging (will be logged on shutdown)
     * @param string $endpoint Endpoint being accessed
     * @param string $method HTTP method
     */
    public static function registerRequest($endpoint, $method) {
        self::$pending_log = [
            'endpoint' => $endpoint,
            'method' => $method
        ];
        
        // Register shutdown handler to log request
        register_shutdown_function([__CLASS__, 'logOnShutdown']);
    }
    
    /**
     * Log request on shutdown (called automatically)
     */
    public static function logOnShutdown() {
        if (!self::$pending_log || !self::$token_data || !self::$seller) {
            return;
        }
        
        $response_code = http_response_code() ?: 200;
        $response_time = self::$start_time ? round((microtime(true) - self::$start_time) * 1000) : 0;
        
        self::logRequest(
            self::$pending_log['endpoint'],
            self::$pending_log['method'],
            $response_code,
            $response_time
        );
    }
    
    /**
     * Log API request
     * @param string $endpoint Endpoint being accessed
     * @param string $method HTTP method
     * @param int $response_code HTTP response code
     * @param int $response_time Response time in ms
     */
    public static function logRequest($endpoint, $method, $response_code = 200, $response_time = 0) {
        if (!self::$token_data || !self::$seller || !self::$pdo) {
            return;
        }
        
        try {
            $stmt = self::$pdo->prepare("
                INSERT INTO tbl_api_request_log 
                (token_id, seller_id, endpoint, method, request_ip, response_code, response_time_ms)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                self::$token_data['token_id'],
                self::$seller['seller_id'],
                $endpoint,
                $method,
                self::getClientIP(),
                $response_code,
                $response_time
            ]);
        } catch (Exception $e) {
            error_log('API Log Error: ' . $e->getMessage());
        }
    }
    
    /**
     * Get seller ID from validated token
     * @return int Seller ID
     */
    public static function getSellerId() {
        return self::$seller ? self::$seller['seller_id'] : null;
    }
    
    /**
     * Get token data
     * @return array Token data
     */
    public static function getTokenData() {
        return self::$token_data;
    }
    
    /**
     * Get client IP address
     * @return string IP address
     */
    private static function getClientIP() {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        
        // Check for forwarded IP (behind proxy/load balancer)
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $ip = trim($ips[0]);
        } elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }
        
        return $ip;
    }
    
    /**
     * Send JSON error response and exit
     * @param int $code HTTP status code
     * @param string $message Error message
     */
    public static function sendError($code, $message) {
        http_response_code($code);
        echo json_encode([
            'success' => false,
            'error' => [
                'code' => $code,
                'message' => $message
            ]
        ]);
        exit;
    }
    
    /**
     * Send JSON success response
     * @param mixed $data Response data
     * @param array $meta Optional metadata
     */
    public static function sendSuccess($data, $meta = []) {
        $response = [
            'success' => true,
            'data' => $data
        ];
        
        if (!empty($meta)) {
            $response['meta'] = $meta;
        }
        
        echo json_encode($response);
    }
}

/**
 * Helper function for quick authentication
 * @param string|null $required_permission Optional permission to require
 * @return int Seller ID
 */
function api_authenticate($required_permission = null) {
    $token = APIAuth::getBearerToken();
    $seller = APIAuth::validateToken($token);
    
    if ($required_permission) {
        APIAuth::requirePermission($required_permission);
    }
    
    return $seller['seller_id'];
}
