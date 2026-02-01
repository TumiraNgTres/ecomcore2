<?php
/**
 * Products API Endpoint
 * 
 * GET    /api/v1/products          - List products
 * GET    /api/v1/products/{id}     - Get single product
 * POST   /api/v1/products          - Create product
 * PUT    /api/v1/products/{id}     - Update product
 * DELETE /api/v1/products/{id}     - Delete product
 */

require_once('auth.php');

$start_time = microtime(true);
$method = $_SERVER['REQUEST_METHOD'];

// Authenticate
$seller_id = api_authenticate();

// Extract product ID from URL if present
$product_id = null;
$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);
if (preg_match('/\/products\/(\d+)/', $path, $matches)) {
    $product_id = (int)$matches[1];
}

// Register request for logging (will be logged on shutdown)
APIAuth::setStartTime($start_time);
APIAuth::registerRequest('/api/v1/products' . ($product_id ? "/$product_id" : ''), $method);

// Route to appropriate handler
switch ($method) {
    case 'GET':
        if ($product_id) {
            getProduct($product_id);
        } else {
            getProducts();
        }
        break;
    case 'POST':
        createProduct();
        break;
    case 'PUT':
        updateProduct($product_id);
        break;
    case 'DELETE':
        deleteProduct($product_id);
        break;
    default:
        APIAuth::sendError(405, 'Method not allowed');
}

/**
 * GET /api/v1/products - List all products
 */
function getProducts() {
    global $pdo;
    
    APIAuth::requirePermission('products:read');
    $seller_id = APIAuth::getSellerId();
    
    // Pagination
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $limit = isset($_GET['limit']) ? min(100, max(1, (int)$_GET['limit'])) : 20;
    $offset = ($page - 1) * $limit;
    
    // Filters
    $where_clauses = ['p.seller_id = ?'];
    $params = [$seller_id];
    
    // Filter by category
    if (!empty($_GET['category_id'])) {
        $where_clauses[] = 'p.tcat_id = ?';
        $params[] = (int)$_GET['category_id'];
    }
    
    // Filter by status
    if (isset($_GET['active'])) {
        $where_clauses[] = 'p.p_is_active = ?';
        $params[] = $_GET['active'] === 'true' ? 1 : 0;
    }
    
    // Search by name
    if (!empty($_GET['search'])) {
        $where_clauses[] = 'p.p_name LIKE ?';
        $params[] = '%' . $_GET['search'] . '%';
    }
    
    $where_sql = implode(' AND ', $where_clauses);
    
    // Get total count
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_product p WHERE $where_sql");
    $stmt->execute($params);
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Get products
    $params[] = $limit;
    $params[] = $offset;
    
    $stmt = $pdo->prepare("
        SELECT 
            p.p_id as id,
            p.p_name as name,
            p.p_old_price as compare_at_price,
            p.p_current_price as price,
            p.p_qty as quantity,
            p.p_description as description,
            p.p_is_active as is_active,
            p.p_is_featured as is_featured,
            p.tcat_id as category_id,
            c.tcat_name as category_name,
            p.edate as created_at
        FROM tbl_product p
        LEFT JOIN tbl_top_category c ON p.tcat_id = c.tcat_id
        WHERE $where_sql
        ORDER BY p.p_id DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format products
    foreach ($products as &$product) {
        $product['id'] = (int)$product['id'];
        $product['price'] = (float)$product['price'];
        $product['compare_at_price'] = (float)$product['compare_at_price'];
        $product['quantity'] = (int)$product['quantity'];
        $product['is_active'] = (bool)$product['is_active'];
        $product['is_featured'] = (bool)$product['is_featured'];
        $product['category_id'] = (int)$product['category_id'];
    }
    
    APIAuth::sendSuccess($products, [
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => (int)$total,
            'total_pages' => ceil($total / $limit)
        ]
    ]);
}

/**
 * GET /api/v1/products/{id} - Get single product
 */
function getProduct($product_id) {
    global $pdo;
    
    if (!$product_id) {
        APIAuth::sendError(400, 'Product ID is required');
    }
    
    APIAuth::requirePermission('products:read');
    $seller_id = APIAuth::getSellerId();
    
    $stmt = $pdo->prepare("
        SELECT 
            p.p_id as id,
            p.p_name as name,
            p.p_old_price as compare_at_price,
            p.p_current_price as price,
            p.p_qty as quantity,
            p.p_description as description,
            p.p_is_active as is_active,
            p.p_is_featured as is_featured,
            p.tcat_id as category_id,
            c.tcat_name as category_name,
            p.p_featured_photo as featured_image,
            p.edate as created_at
        FROM tbl_product p
        LEFT JOIN tbl_top_category c ON p.tcat_id = c.tcat_id
        WHERE p.p_id = ? AND p.seller_id = ?
    ");
    $stmt->execute([$product_id, $seller_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        APIAuth::sendError(404, 'Product not found');
    }
    
    // Format product
    $product['id'] = (int)$product['id'];
    $product['price'] = (float)$product['price'];
    $product['compare_at_price'] = (float)$product['compare_at_price'];
    $product['quantity'] = (int)$product['quantity'];
    $product['is_active'] = (bool)$product['is_active'];
    $product['is_featured'] = (bool)$product['is_featured'];
    $product['category_id'] = (int)$product['category_id'];
    
    APIAuth::sendSuccess($product);
}

/**
 * POST /api/v1/products - Create product
 */
function createProduct() {
    global $pdo;
    
    APIAuth::requirePermission('products:write');
    $seller_id = APIAuth::getSellerId();
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        APIAuth::sendError(400, 'Invalid JSON input');
    }
    
    // Validate required fields
    if (empty($input['name'])) {
        APIAuth::sendError(400, 'Product name is required');
    }
    if (!isset($input['price']) || !is_numeric($input['price'])) {
        APIAuth::sendError(400, 'Valid price is required');
    }
    if (empty($input['category_id'])) {
        APIAuth::sendError(400, 'Category ID is required');
    }
    
    // Insert product
    $stmt = $pdo->prepare("
        INSERT INTO tbl_product 
        (p_name, p_old_price, p_current_price, p_qty, p_description, tcat_id, seller_id, p_is_active, p_is_featured, edate)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    
    $stmt->execute([
        $input['name'],
        $input['compare_at_price'] ?? 0,
        $input['price'],
        $input['quantity'] ?? 0,
        $input['description'] ?? '',
        $input['category_id'],
        $seller_id,
        isset($input['is_active']) ? ($input['is_active'] ? 1 : 0) : 1,
        isset($input['is_featured']) ? ($input['is_featured'] ? 1 : 0) : 0
    ]);
    
    $product_id = $pdo->lastInsertId();
    
    APIAuth::sendSuccess([
        'id' => (int)$product_id,
        'message' => 'Product created successfully'
    ]);
}

/**
 * PUT /api/v1/products/{id} - Update product
 */
function updateProduct($product_id) {
    global $pdo;
    
    if (!$product_id) {
        APIAuth::sendError(400, 'Product ID is required');
    }
    
    APIAuth::requirePermission('products:write');
    $seller_id = APIAuth::getSellerId();
    
    // Verify ownership
    $stmt = $pdo->prepare("SELECT p_id FROM tbl_product WHERE p_id = ? AND seller_id = ?");
    $stmt->execute([$product_id, $seller_id]);
    if (!$stmt->fetch()) {
        APIAuth::sendError(404, 'Product not found');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        APIAuth::sendError(400, 'Invalid JSON input');
    }
    
    // Build update query
    $updates = [];
    $params = [];
    
    $field_map = [
        'name' => 'p_name',
        'price' => 'p_current_price',
        'compare_at_price' => 'p_old_price',
        'quantity' => 'p_qty',
        'description' => 'p_description',
        'category_id' => 'tcat_id',
        'is_active' => 'p_is_active',
        'is_featured' => 'p_is_featured'
    ];
    
    foreach ($field_map as $api_field => $db_field) {
        if (isset($input[$api_field])) {
            $updates[] = "$db_field = ?";
            $value = $input[$api_field];
            
            // Convert booleans
            if (in_array($api_field, ['is_active', 'is_featured'])) {
                $value = $value ? 1 : 0;
            }
            
            $params[] = $value;
        }
    }
    
    if (empty($updates)) {
        APIAuth::sendError(400, 'No fields to update');
    }
    
    $params[] = $product_id;
    $params[] = $seller_id;
    
    $sql = "UPDATE tbl_product SET " . implode(', ', $updates) . " WHERE p_id = ? AND seller_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    APIAuth::sendSuccess([
        'id' => $product_id,
        'message' => 'Product updated successfully'
    ]);
}

/**
 * DELETE /api/v1/products/{id} - Delete product
 */
function deleteProduct($product_id) {
    global $pdo;
    
    if (!$product_id) {
        APIAuth::sendError(400, 'Product ID is required');
    }
    
    APIAuth::requirePermission('products:delete');
    $seller_id = APIAuth::getSellerId();
    
    // Soft delete by setting p_is_active = 0
    $stmt = $pdo->prepare("UPDATE tbl_product SET p_is_active = 0 WHERE p_id = ? AND seller_id = ?");
    $stmt->execute([$product_id, $seller_id]);
    
    if ($stmt->rowCount() > 0) {
        APIAuth::sendSuccess([
            'id' => $product_id,
            'message' => 'Product deleted successfully'
        ]);
    } else {
        APIAuth::sendError(404, 'Product not found');
    }
}
