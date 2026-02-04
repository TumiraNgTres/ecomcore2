<?php
/**
 * Core Bridge Client
 * 
 * A reusable PHP client for making authenticated API calls between Core 1 and Core 2
 * 
 * @package CoreBridge
 */

require_once __DIR__ . '/CoreBridgeConfig.php';

/**
 * Core Bridge API Client Class
 */
class CoreBridgeClient {
    
    private string $targetCore;
    private string $baseUrl;
    private ?string $apiKey;
    private int $timeout;
    private array $lastError = [];
    private array $lastResponse = [];
    
    /**
     * Constructor
     * 
     * @param string $targetCore Target core ('core1' or 'core2')
     * @param string|null $apiKey API key for authentication
     */
    public function __construct(string $targetCore = 'auto', ?string $apiKey = null) {
        if ($targetCore === 'auto') {
            $this->targetCore = CoreBridgeConfig::getTargetCore();
        } else {
            $this->targetCore = $targetCore;
        }
        
        $this->baseUrl = $this->targetCore === 'core1' 
            ? CoreBridgeConfig::getCore1ApiUrl() 
            : CoreBridgeConfig::getCore2ApiUrl();
        
        $this->apiKey = $apiKey ?? CoreBridgeConfig::getApiKey($this->targetCore);
        $this->timeout = CoreBridgeConfig::REQUEST_TIMEOUT;
    }
    
    /**
     * Set API key
     */
    public function setApiKey(string $key): self {
        $this->apiKey = $key;
        return $this;
    }
    
    /**
     * Set request timeout
     */
    public function setTimeout(int $seconds): self {
        $this->timeout = $seconds;
        return $this;
    }
    
    /**
     * Make a GET request
     */
    public function get(string $endpoint, array $params = []): ?array {
        return $this->request('GET', $endpoint, $params);
    }
    
    /**
     * Make a POST request
     */
    public function post(string $endpoint, array $data = []): ?array {
        return $this->request('POST', $endpoint, $data);
    }
    
    /**
     * Make a PUT request
     */
    public function put(string $endpoint, array $data = []): ?array {
        return $this->request('PUT', $endpoint, $data);
    }
    
    /**
     * Make a DELETE request
     */
    public function delete(string $endpoint, array $params = []): ?array {
        return $this->request('DELETE', $endpoint, $params);
    }
    
    /**
     * Make HTTP request with retry logic
     */
    private function request(string $method, string $endpoint, array $data = []): ?array {
        $url = rtrim($this->baseUrl, '/') . '/' . ltrim($endpoint, '/');
        $retries = 0;
        $maxRetries = CoreBridgeConfig::MAX_RETRIES;
        
        while ($retries < $maxRetries) {
            $result = $this->executeRequest($method, $url, $data);
            
            if ($result !== null) {
                return $result;
            }
            
            // Retry on connection errors
            if (isset($this->lastError['curl_error'])) {
                $retries++;
                usleep(500000); // Wait 500ms before retry
                continue;
            }
            
            // Don't retry on HTTP errors
            break;
        }
        
        return null;
    }
    
    /**
     * Execute single HTTP request
     */
    private function executeRequest(string $method, string $url, array $data = []): ?array {
        $this->lastError = [];
        $this->lastResponse = [];
        
        $ch = curl_init();
        
        // Build headers
        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
            'X-Bridge-Source: ' . CoreBridgeConfig::detectCurrentCore(),
        ];
        
        if ($this->apiKey) {
            $headers[] = 'Authorization: Bearer ' . $this->apiKey;
        }
        
        // Configure request based on method
        switch ($method) {
            case 'GET':
                if (!empty($data)) {
                    $url .= '?' . http_build_query($data);
                }
                break;
                
            case 'POST':
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                break;
                
            case 'PUT':
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                break;
                
            case 'DELETE':
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
                if (!empty($data)) {
                    $url .= '?' . http_build_query($data);
                }
                break;
        }
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        // Store response info
        $this->lastResponse = [
            'http_code' => $httpCode,
            'body' => $response,
            'url' => $url,
            'method' => $method
        ];
        
        // Handle curl errors
        if ($error) {
            $this->lastError = [
                'curl_error' => $error,
                'url' => $url
            ];
            $this->logError("cURL Error: $error for $method $url");
            return null;
        }
        
        // Parse response
        $decoded = json_decode($response, true);
        
        if ($httpCode >= 400) {
            $this->lastError = [
                'http_code' => $httpCode,
                'response' => $decoded,
                'url' => $url
            ];
            $this->logError("HTTP $httpCode from $method $url");
            return null;
        }
        
        return $decoded;
    }
    
    /**
     * Get last error
     */
    public function getLastError(): array {
        return $this->lastError;
    }
    
    /**
     * Get last response
     */
    public function getLastResponse(): array {
        return $this->lastResponse;
    }
    
    /**
     * Check if last request was successful
     */
    public function wasSuccessful(): bool {
        return empty($this->lastError);
    }
    
    /**
     * Log error
     */
    private function logError(string $message): void {
        error_log("[CoreBridge] " . $message);
    }
    
    // =========================================================================
    // HIGH-LEVEL API METHODS
    // =========================================================================
    
    /**
     * Ping the target core to check connectivity
     */
    public function ping(): array {
        $result = $this->get('/bridge/ping');
        return [
            'success' => $this->wasSuccessful(),
            'target' => $this->targetCore,
            'response' => $result,
            'error' => $this->lastError
        ];
    }
    
    /**
     * Get products from target core
     */
    public function getProducts(array $params = []): ?array {
        return $this->get('/bridge/products', $params);
    }
    
    /**
     * Get orders from target core
     */
    public function getOrders(array $params = []): ?array {
        return $this->get('/bridge/orders', $params);
    }
    
    /**
     * Get customers from target core
     */
    public function getCustomers(array $params = []): ?array {
        return $this->get('/bridge/customers', $params);
    }
    
    /**
     * Get analytics from target core
     */
    public function getAnalytics(array $params = []): ?array {
        return $this->get('/bridge/analytics', $params);
    }
    
    /**
     * Get inventory from target core
     */
    public function getInventory(array $params = []): ?array {
        return $this->get('/bridge/inventory', $params);
    }
    
    /**
     * Sync product to target core
     */
    public function syncProduct(array $productData): ?array {
        return $this->post('/bridge/products/sync', $productData);
    }
    
    /**
     * Sync inventory to target core
     */
    public function syncInventory(array $inventoryData): ?array {
        return $this->post('/bridge/inventory/sync', $inventoryData);
    }
    
    /**
     * Verify customer authentication against target core
     * Used for cross-core customer login
     * 
     * @param string $email Customer email
     * @param string $password Customer password (plain text)
     * @return array|null Response with verification result
     */
    public function verifyAuth(string $email, string $password): ?array {
        return $this->post('/bridge/auth/verify', [
            'email' => $email,
            'password' => $password
        ]);
    }
}

/**
 * Helper function to create a bridge client
 */
function createBridgeClient(string $targetCore = 'auto'): CoreBridgeClient {
    return new CoreBridgeClient($targetCore);
}
