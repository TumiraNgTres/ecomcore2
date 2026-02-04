<?php
/**
 * Core Sync Manager
 * 
 * Handles synchronization of data from Core 1 to Core 2
 * Creates a local cache of Core 1 products, orders, and customers
 * for unified view display
 */

require_once __DIR__ . '/CoreBridgeClient.php';
require_once __DIR__ . '/CoreBridgeConfig.php';

class CoreSyncManager {
    private PDO $pdo;
    private CoreBridgeClient $client;
    private string $sourceCore;
    
    public function __construct(PDO $pdo, string $sourceCore = 'core1') {
        $this->pdo = $pdo;
        $this->sourceCore = $sourceCore;
        $this->client = new CoreBridgeClient($sourceCore);
    }
    
    /**
     * Sync all data types from source core
     */
    public function syncAll(): array {
        $results = [
            'products' => $this->syncProducts(),
            'orders' => $this->syncOrders(),
            'customers' => $this->syncCustomers()
        ];
        
        return $results;
    }
    
    /**
     * Sync products from Core 1
     */
    public function syncProducts(): array {
        $this->updateSyncStatus('products', 'running');
        
        try {
            // Fetch products from Core 1
            $response = $this->client->getProducts(['limit' => 500]);
            
            if (!$response || !isset($response['success']) || !$response['success']) {
                throw new Exception('Failed to fetch products from ' . $this->sourceCore);
            }
            
            $products = $response['data']['products'] ?? [];
            $synced = 0;
            
            foreach ($products as $product) {
                $this->upsertProduct($product);
                $synced++;
            }
            
            $this->updateSyncStatus('products', 'success', $synced, count($products));
            
            return [
                'success' => true,
                'synced' => $synced,
                'total' => count($products)
            ];
            
        } catch (Exception $e) {
            $this->updateSyncStatus('products', 'error', 0, 0, $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Sync orders from Core 1
     */
    public function syncOrders(): array {
        $this->updateSyncStatus('orders', 'running');
        
        try {
            $response = $this->client->getOrders(['limit' => 500]);
            
            if (!$response || !isset($response['success']) || !$response['success']) {
                throw new Exception('Failed to fetch orders from ' . $this->sourceCore);
            }
            
            $orders = $response['data']['orders'] ?? [];
            $synced = 0;
            
            foreach ($orders as $order) {
                $this->upsertOrder($order);
                $synced++;
            }
            
            $this->updateSyncStatus('orders', 'success', $synced, count($orders));
            
            return [
                'success' => true,
                'synced' => $synced,
                'total' => count($orders)
            ];
            
        } catch (Exception $e) {
            $this->updateSyncStatus('orders', 'error', 0, 0, $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Sync customers from Core 1
     */
    public function syncCustomers(): array {
        $this->updateSyncStatus('customers', 'running');
        
        try {
            $response = $this->client->getCustomers(['limit' => 500]);
            
            if (!$response || !isset($response['success']) || !$response['success']) {
                throw new Exception('Failed to fetch customers from ' . $this->sourceCore);
            }
            
            $customers = $response['data']['customers'] ?? [];
            $synced = 0;
            
            foreach ($customers as $customer) {
                $this->upsertCustomer($customer);
                $synced++;
            }
            
            $this->updateSyncStatus('customers', 'success', $synced, count($customers));
            
            return [
                'success' => true,
                'synced' => $synced,
                'total' => count($customers)
            ];
            
        } catch (Exception $e) {
            $this->updateSyncStatus('customers', 'error', 0, 0, $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Insert or update a synced product
     */
    private function upsertProduct(array $product): void {
        $sql = "INSERT INTO tbl_synced_products 
                (source_core, source_id, p_name, p_old_price, p_current_price, p_qty, 
                 p_featured_photo, p_description, p_status, category_name, synced_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
                ON DUPLICATE KEY UPDATE
                    p_name = VALUES(p_name),
                    p_old_price = VALUES(p_old_price),
                    p_current_price = VALUES(p_current_price),
                    p_qty = VALUES(p_qty),
                    p_featured_photo = VALUES(p_featured_photo),
                    p_description = VALUES(p_description),
                    p_status = VALUES(p_status),
                    category_name = VALUES(category_name),
                    synced_at = NOW()";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $this->sourceCore,
            $product['p_id'] ?? $product['id'] ?? 0,
            $product['p_name'] ?? $product['name'] ?? '',
            $product['p_old_price'] ?? $product['compare_price'] ?? 0,
            $product['p_current_price'] ?? $product['price'] ?? 0,
            $product['p_qty'] ?? $product['stock_quantity'] ?? 0,
            $product['p_featured_photo'] ?? '',
            $product['p_description'] ?? $product['description'] ?? '',
            $product['p_status'] ?? 'published',
            $product['category_name'] ?? ''
        ]);
    }
    
    /**
     * Insert or update a synced order
     */
    private function upsertOrder(array $order): void {
        $sql = "INSERT INTO tbl_synced_orders 
                (source_core, source_id, customer_id, customer_name, paid_amount, 
                 order_status, payment_method, order_date, synced_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
                ON DUPLICATE KEY UPDATE
                    customer_id = VALUES(customer_id),
                    customer_name = VALUES(customer_name),
                    paid_amount = VALUES(paid_amount),
                    order_status = VALUES(order_status),
                    payment_method = VALUES(payment_method),
                    order_date = VALUES(order_date),
                    synced_at = NOW()";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $this->sourceCore,
            $order['order_id'] ?? $order['id'] ?? 0,
            $order['customer_id'] ?? 0,
            $order['cust_name'] ?? $order['customer_name'] ?? '',
            $order['paid_amount'] ?? $order['total_amount'] ?? 0,
            $order['order_status'] ?? $order['status'] ?? 'pending',
            $order['payment_method'] ?? '',
            $order['order_date'] ?? $order['created_at'] ?? date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Insert or update a synced customer
     */
    private function upsertCustomer(array $customer): void {
        $sql = "INSERT INTO tbl_synced_customers 
                (source_core, source_id, cust_name, cust_email, cust_phone, 
                 cust_status, cust_datetime, synced_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
                ON DUPLICATE KEY UPDATE
                    cust_name = VALUES(cust_name),
                    cust_email = VALUES(cust_email),
                    cust_phone = VALUES(cust_phone),
                    cust_status = VALUES(cust_status),
                    cust_datetime = VALUES(cust_datetime),
                    synced_at = NOW()";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $this->sourceCore,
            $customer['cust_id'] ?? $customer['id'] ?? 0,
            $customer['cust_name'] ?? $customer['name'] ?? '',
            $customer['cust_email'] ?? $customer['email'] ?? '',
            $customer['cust_phone'] ?? $customer['phone'] ?? '',
            $customer['cust_status'] ?? 'active',
            $customer['cust_datetime'] ?? $customer['created_at'] ?? date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Update sync status in database
     */
    private function updateSyncStatus(string $type, string $status, int $synced = 0, int $total = 0, string $error = ''): void {
        try {
            $sql = "INSERT INTO tbl_sync_status 
                    (sync_type, source_core, last_sync, status, records_synced, total_records, error_message)
                    VALUES (?, ?, NOW(), ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        last_sync = NOW(),
                        status = VALUES(status),
                        records_synced = VALUES(records_synced),
                        total_records = VALUES(total_records),
                        error_message = VALUES(error_message)";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$type, $this->sourceCore, $status, $synced, $total, $error]);
        } catch (PDOException $e) {
            error_log("Failed to update sync status: " . $e->getMessage());
        }
    }
    
    /**
     * Get sync status for all types
     */
    public function getSyncStatus(): array {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM tbl_sync_status WHERE source_core = ? ORDER BY sync_type");
            $stmt->execute([$this->sourceCore]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Get synced products for unified view
     */
    public static function getSyncedProducts(PDO $pdo, string $sourceCore = 'core1'): array {
        try {
            $stmt = $pdo->prepare("SELECT * FROM tbl_synced_products WHERE source_core = ? ORDER BY source_id DESC");
            $stmt->execute([$sourceCore]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Get synced orders for unified view
     */
    public static function getSyncedOrders(PDO $pdo, string $sourceCore = 'core1'): array {
        try {
            $stmt = $pdo->prepare("SELECT * FROM tbl_synced_orders WHERE source_core = ? ORDER BY source_id DESC");
            $stmt->execute([$sourceCore]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Get synced customers for unified view
     */
    public static function getSyncedCustomers(PDO $pdo, string $sourceCore = 'core1'): array {
        try {
            $stmt = $pdo->prepare("SELECT * FROM tbl_synced_customers WHERE source_core = ? ORDER BY source_id DESC");
            $stmt->execute([$sourceCore]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Get last sync time for a type
     */
    public static function getLastSyncTime(PDO $pdo, string $type, string $sourceCore = 'core1'): ?string {
        try {
            $stmt = $pdo->prepare("SELECT last_sync FROM tbl_sync_status WHERE sync_type = ? AND source_core = ?");
            $stmt->execute([$type, $sourceCore]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['last_sync'] ?? null;
        } catch (PDOException $e) {
            return null;
        }
    }
}
