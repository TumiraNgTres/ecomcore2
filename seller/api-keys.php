<?php require_once('header.php'); ?>

<?php
$seller_id = $_SESSION['seller']['seller_id'];

// Available permissions for API tokens
$available_permissions = array(
    'products:read' => 'Read Products',
    'products:write' => 'Create/Update Products',
    'products:delete' => 'Delete Products',
    'orders:read' => 'Read Orders',
    'orders:write' => 'Update Order Status',
    'inventory:read' => 'Read Inventory',
    'inventory:write' => 'Update Inventory',
    'analytics:read' => 'Read Analytics Data',
    'customers:read' => 'Read Customer Data'
);

// Generate new API token
if (isset($_POST['form_generate_token'])) {
    if (!$csrf->validate_token()) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        $validator = validate($_POST);
        $validator->required(array(
            'token_name' => 'Token Name'
        ));
        
        if ($validator->passes()) {
            try {
                // Generate secure random token
                $raw_token = bin2hex(random_bytes(32)); // 64 character hex string
                $token_prefix = substr($raw_token, 0, 8);
                $hashed_token = hash('sha256', $raw_token); // Store hash, not raw token
                
                // Get selected permissions
                $permissions = isset($_POST['permissions']) ? json_encode($_POST['permissions']) : '[]';
                
                // Calculate expiry
                $expires_at = null;
                if (!empty($_POST['expires_in'])) {
                    switch ($_POST['expires_in']) {
                        case '30_days':
                            $expires_at = date('Y-m-d H:i:s', strtotime('+30 days'));
                            break;
                        case '90_days':
                            $expires_at = date('Y-m-d H:i:s', strtotime('+90 days'));
                            break;
                        case '1_year':
                            $expires_at = date('Y-m-d H:i:s', strtotime('+1 year'));
                            break;
                        case 'never':
                        default:
                            $expires_at = null;
                            break;
                    }
                }
                
                // Rate limit
                $rate_limit = isset($_POST['rate_limit']) ? intval($_POST['rate_limit']) : 1000;
                if ($rate_limit < 10) $rate_limit = 10;
                if ($rate_limit > 10000) $rate_limit = 10000;
                
                // Insert token
                $statement = $pdo->prepare("
                    INSERT INTO tbl_seller_api_tokens 
                    (seller_id, token, token_prefix, name, description, permissions, rate_limit, expires_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $statement->execute(array(
                    $seller_id, 
                    $hashed_token, 
                    $token_prefix,
                    $_POST['token_name'], 
                    $_POST['token_description'] ?? '',
                    $permissions,
                    $rate_limit,
                    $expires_at
                ));
                
                // Show the raw token ONCE - it won't be shown again
                $success_message = '
                    <div class="alert alert-success">
                        <h4><i class="fa fa-check"></i> API Token Generated Successfully!</h4>
                        <p><strong>Important:</strong> Copy your API token now. You won\'t be able to see it again!</p>
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" id="newApiToken" class="form-control" value="' . htmlspecialchars($raw_token) . '" readonly>
                                <span class="input-group-btn">
                                    <button type="button" class="btn btn-success" onclick="copyToken()">
                                        <i class="fa fa-copy"></i> Copy
                                    </button>
                                </span>
                            </div>
                        </div>
                        <p class="text-muted"><small>Token prefix: <code>' . htmlspecialchars($token_prefix) . '...</code></small></p>
                    </div>
                    <script>
                    function copyToken() {
                        var token = document.getElementById("newApiToken");
                        token.select();
                        document.execCommand("copy");
                        alert("API token copied to clipboard!");
                    }
                    </script>
                ';
            } catch (Exception $e) {
                error_log('API Token generation error: ' . $e->getMessage());
                $error_message = 'An error occurred while generating the token. Please try again.';
            }
        } else {
            $error_message = $validator->getErrorsHtml();
        }
    }
}

// Revoke token (with nonce verification)
if (isset($_GET['revoke']) && isset($_GET['id'])) {
    $token_id = intval($_GET['id']);
    if (!$csrf->verify_nonce_request('revoke', $token_id)) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        $statement = $pdo->prepare("UPDATE tbl_seller_api_tokens SET status = 'revoked' WHERE token_id = ? AND seller_id = ?");
        $statement->execute(array($token_id, $seller_id));
        $success_message = 'API token has been revoked successfully.';
    }
}

// Activate/deactivate token
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $token_id = intval($_GET['id']);
    if (!$csrf->verify_nonce_request('toggle', $token_id)) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        // Get current status
        $statement = $pdo->prepare("SELECT status FROM tbl_seller_api_tokens WHERE token_id = ? AND seller_id = ?");
        $statement->execute(array($token_id, $seller_id));
        $token = $statement->fetch(PDO::FETCH_ASSOC);
        
        if ($token && $token['status'] != 'revoked') {
            $new_status = $token['status'] == 'active' ? 'inactive' : 'active';
            $statement = $pdo->prepare("UPDATE tbl_seller_api_tokens SET status = ? WHERE token_id = ? AND seller_id = ?");
            $statement->execute(array($new_status, $token_id, $seller_id));
            $success_message = 'API token status updated successfully.';
        }
    }
}

// Delete token permanently
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $token_id = intval($_GET['id']);
    if (!$csrf->verify_nonce_request('delete', $token_id)) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        $statement = $pdo->prepare("DELETE FROM tbl_seller_api_tokens WHERE token_id = ? AND seller_id = ?");
        $statement->execute(array($token_id, $seller_id));
        $success_message = 'API token has been deleted permanently.';
    }
}

// Get all tokens for this seller
$tokens = array();
$usage_stats = array('total_requests' => 0, 'successful_requests' => 0);

try {
    $statement = $pdo->prepare("
        SELECT t.*, 
               (SELECT COUNT(*) FROM tbl_api_request_log WHERE token_id = t.token_id AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)) as requests_24h
        FROM tbl_seller_api_tokens t
        WHERE t.seller_id = ? 
        ORDER BY t.created_at DESC
    ");
    $statement->execute(array($seller_id));
    $tokens = $statement->fetchAll(PDO::FETCH_ASSOC);

    // Get total API usage stats
    $statement = $pdo->prepare("
        SELECT COUNT(*) as total_requests,
               SUM(CASE WHEN response_code >= 200 AND response_code < 300 THEN 1 ELSE 0 END) as successful_requests
        FROM tbl_api_request_log
        WHERE seller_id = ? AND created_at > DATE_SUB(NOW(), INTERVAL 30 DAY)
    ");
    $statement->execute(array($seller_id));
    $usage_stats = $statement->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Tables may not exist yet - show a helpful message
    if (strpos($e->getMessage(), 'doesn\'t exist') !== false) {
        $error_message = 'API Keys tables need to be created. Please run the SQL migration: <code>database_updates/api_tokens_setup.sql</code>';
    } else {
        error_log('API Keys page error: ' . $e->getMessage());
        $error_message = 'An error occurred while loading API keys. Please try again.';
    }
}
?>

<style>
.token-card {
    border-left: 4px solid #00a65a;
    margin-bottom: 15px;
}
.token-card.inactive {
    border-left-color: #f39c12;
}
.token-card.revoked {
    border-left-color: #dd4b39;
    opacity: 0.7;
}
.token-prefix {
    font-family: 'Courier New', monospace;
    background: #f5f5f5;
    padding: 2px 6px;
    border-radius: 3px;
}
.permission-badge {
    display: inline-block;
    padding: 2px 8px;
    margin: 2px;
    font-size: 11px;
    background: #e8f5e9;
    border-radius: 12px;
    color: #2e7d32;
}
.usage-stat {
    text-align: center;
    padding: 15px;
}
.usage-stat .number {
    font-size: 28px;
    font-weight: bold;
    color: #00a65a;
}
.usage-stat .label-text {
    color: #777;
    font-size: 12px;
}
.api-docs-link {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}
.api-docs-link a {
    color: white;
    text-decoration: underline;
}
</style>

<section class="content-header">
    <h1>
        <i class="fa fa-key"></i> API Keys
        <small>Generate and manage API keys for external integrations</small>
    </h1>
</section>

<section class="content">
    <?php if($error_message != ''): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <?php if($success_message != ''): ?>
        <?php echo $success_message; // Already contains HTML for token display ?>
    <?php endif; ?>

    <!-- API Documentation Link -->
    <div class="api-docs-link">
        <h4><i class="fa fa-book"></i> API Documentation</h4>
        <p>Use these API keys to connect external systems to your store. Access products, orders, inventory, and analytics data programmatically.</p>
        <p><strong>Base URL:</strong> <code style="background: rgba(255,255,255,0.2); padding: 2px 6px;"><?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST']; ?>/api/v1/</code></p>
    </div>

    <!-- Usage Statistics -->
    <div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="box box-success">
                <div class="usage-stat">
                    <div class="number"><?php echo count($tokens); ?></div>
                    <div class="label-text">Total API Keys</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="box box-info">
                <div class="usage-stat">
                    <div class="number"><?php echo count(array_filter($tokens, function($t) { return $t['status'] == 'active'; })); ?></div>
                    <div class="label-text">Active Keys</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="box box-warning">
                <div class="usage-stat">
                    <div class="number"><?php echo number_format($usage_stats['total_requests'] ?? 0); ?></div>
                    <div class="label-text">Requests (30 days)</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="box box-primary">
                <div class="usage-stat">
                    <?php 
                    $success_rate = 0;
                    if (($usage_stats['total_requests'] ?? 0) > 0) {
                        $success_rate = round(($usage_stats['successful_requests'] / $usage_stats['total_requests']) * 100, 1);
                    }
                    ?>
                    <div class="number"><?php echo $success_rate; ?>%</div>
                    <div class="label-text">Success Rate</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Generate New Token -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-plus"></i> Generate New API Key</h3>
                </div>
                <div class="box-body">
                    <form action="" method="POST">
                        <?php echo $csrf->get_token_field(); ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Token Name *</label>
                                    <input type="text" name="token_name" class="form-control" placeholder="e.g., Mobile App, Inventory System, Shopify Integration" required maxlength="100">
                                    <small class="help-block">A descriptive name to identify this token</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Description</label>
                                    <input type="text" name="token_description" class="form-control" placeholder="Optional description" maxlength="255">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Expiration</label>
                                    <select name="expires_in" class="form-control">
                                        <option value="never">Never expires</option>
                                        <option value="30_days">30 days</option>
                                        <option value="90_days">90 days</option>
                                        <option value="1_year" selected>1 year</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Rate Limit (requests/hour)</label>
                                    <input type="number" name="rate_limit" class="form-control" value="1000" min="10" max="10000">
                                    <small class="help-block">Maximum API requests allowed per hour</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Permissions</label>
                            <div class="row">
                                <?php foreach ($available_permissions as $perm_key => $perm_label): ?>
                                <div class="col-md-4 col-sm-6">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="permissions[]" value="<?php echo htmlspecialchars($perm_key); ?>">
                                            <?php echo htmlspecialchars($perm_label); ?>
                                        </label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <small class="help-block">Select which actions this API key is allowed to perform</small>
                        </div>
                        
                        <button type="submit" name="form_generate_token" class="btn btn-primary">
                            <i class="fa fa-key"></i> Generate API Key
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Existing Tokens -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-list"></i> Your API Keys</h3>
                </div>
                <div class="box-body">
                    <?php if (count($tokens) > 0): ?>
                        <?php foreach ($tokens as $token): ?>
                            <div class="box token-card <?php echo $token['status']; ?>">
                                <div class="box-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h4>
                                                <i class="fa fa-key"></i> 
                                                <?php echo htmlspecialchars($token['name']); ?>
                                                <?php if ($token['status'] == 'active'): ?>
                                                    <span class="label label-success">Active</span>
                                                <?php elseif ($token['status'] == 'inactive'): ?>
                                                    <span class="label label-warning">Inactive</span>
                                                <?php else: ?>
                                                    <span class="label label-danger">Revoked</span>
                                                <?php endif; ?>
                                            </h4>
                                            <p class="text-muted">
                                                <?php echo htmlspecialchars($token['description'] ?: 'No description'); ?>
                                            </p>
                                            <p>
                                                <strong>Token:</strong> 
                                                <span class="token-prefix"><?php echo htmlspecialchars($token['token_prefix']); ?>************************</span>
                                            </p>
                                            <p>
                                                <strong>Permissions:</strong><br>
                                                <?php 
                                                $perms = json_decode($token['permissions'], true) ?: array();
                                                if (empty($perms)) {
                                                    echo '<span class="text-muted">No permissions set</span>';
                                                } else {
                                                    foreach ($perms as $perm) {
                                                        $label = isset($available_permissions[$perm]) ? $available_permissions[$perm] : $perm;
                                                        echo '<span class="permission-badge">' . htmlspecialchars($label) . '</span>';
                                                    }
                                                }
                                                ?>
                                            </p>
                                        </div>
                                        <div class="col-md-3">
                                            <p><strong>Created:</strong><br><?php echo date('M d, Y H:i', strtotime($token['created_at'])); ?></p>
                                            <p><strong>Expires:</strong><br><?php echo $token['expires_at'] ? date('M d, Y', strtotime($token['expires_at'])) : 'Never'; ?></p>
                                            <p><strong>Last Used:</strong><br><?php echo $token['last_used_at'] ? date('M d, Y H:i', strtotime($token['last_used_at'])) : 'Never'; ?></p>
                                            <p><strong>Rate Limit:</strong><br><?php echo number_format($token['rate_limit']); ?>/hour</p>
                                        </div>
                                        <div class="col-md-3">
                                            <p><strong>Requests (24h):</strong><br>
                                                <span class="label label-info"><?php echo number_format($token['requests_24h']); ?></span>
                                            </p>
                                            <?php if ($token['last_used_ip']): ?>
                                            <p><strong>Last IP:</strong><br><code><?php echo htmlspecialchars($token['last_used_ip']); ?></code></p>
                                            <?php endif; ?>
                                            
                                            <hr>
                                            
                                            <?php if ($token['status'] != 'revoked'): ?>
                                                <a href="<?php echo $csrf->nonce_url('?toggle=1&id=' . $token['token_id'], 'toggle', $token['token_id']); ?>" 
                                                   class="btn btn-sm btn-<?php echo $token['status'] == 'active' ? 'warning' : 'success'; ?>">
                                                    <i class="fa fa-<?php echo $token['status'] == 'active' ? 'pause' : 'play'; ?>"></i>
                                                    <?php echo $token['status'] == 'active' ? 'Disable' : 'Enable'; ?>
                                                </a>
                                                <a href="<?php echo $csrf->nonce_url('?revoke=1&id=' . $token['token_id'], 'revoke', $token['token_id']); ?>" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Are you sure you want to revoke this token? This action cannot be undone.');">
                                                    <i class="fa fa-ban"></i> Revoke
                                                </a>
                                            <?php else: ?>
                                                <a href="<?php echo $csrf->nonce_url('?delete=1&id=' . $token['token_id'], 'delete', $token['token_id']); ?>" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Are you sure you want to permanently delete this token?');">
                                                    <i class="fa fa-trash"></i> Delete
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center text-muted" style="padding: 40px;">
                            <i class="fa fa-key fa-3x" style="opacity: 0.3;"></i>
                            <h4>No API Keys Yet</h4>
                            <p>Generate your first API key above to start integrating with external systems.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- API Usage Examples -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-default collapsed-box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-code"></i> Quick Start Guide</h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="box-body">
                    <h4>Authentication</h4>
                    <p>Include your API key in the <code>Authorization</code> header:</p>
                    <pre>Authorization: Bearer YOUR_API_KEY</pre>
                    
                    <h4>Example: Get Products (cURL)</h4>
                    <pre>curl -X GET "<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST']; ?>/api/v1/products" \
     -H "Authorization: Bearer YOUR_API_KEY"</pre>
                    
                    <h4>Example: Get Products (JavaScript)</h4>
                    <pre>fetch('<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST']; ?>/api/v1/products', {
    headers: {
        'Authorization': 'Bearer YOUR_API_KEY'
    }
})
.then(response => response.json())
.then(data => console.log(data));</pre>
                    
                    <h4>Example: Get Products (Python)</h4>
                    <pre>import requests

response = requests.get(
    '<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST']; ?>/api/v1/products',
    headers={'Authorization': 'Bearer YOUR_API_KEY'}
)
print(response.json())</pre>

                    <h4>Available Endpoints</h4>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Method</th>
                                <th>Endpoint</th>
                                <th>Description</th>
                                <th>Permission Required</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="info"><td colspan="4"><strong>Products</strong></td></tr>
                            <tr>
                                <td><span class="label label-success">GET</span></td>
                                <td>/api/v1/products</td>
                                <td>List all products (with pagination, filtering)</td>
                                <td>products:read</td>
                            </tr>
                            <tr>
                                <td><span class="label label-success">GET</span></td>
                                <td>/api/v1/products/{id}</td>
                                <td>Get single product details</td>
                                <td>products:read</td>
                            </tr>
                            <tr>
                                <td><span class="label label-primary">POST</span></td>
                                <td>/api/v1/products</td>
                                <td>Create a new product</td>
                                <td>products:write</td>
                            </tr>
                            <tr>
                                <td><span class="label label-warning">PUT</span></td>
                                <td>/api/v1/products/{id}</td>
                                <td>Update a product</td>
                                <td>products:write</td>
                            </tr>
                            <tr>
                                <td><span class="label label-danger">DELETE</span></td>
                                <td>/api/v1/products/{id}</td>
                                <td>Delete a product (soft delete)</td>
                                <td>products:delete</td>
                            </tr>
                            
                            <tr class="info"><td colspan="4"><strong>Orders</strong></td></tr>
                            <tr>
                                <td><span class="label label-success">GET</span></td>
                                <td>/api/v1/orders</td>
                                <td>List all orders (with pagination, filtering)</td>
                                <td>orders:read</td>
                            </tr>
                            <tr>
                                <td><span class="label label-success">GET</span></td>
                                <td>/api/v1/orders/{id}</td>
                                <td>Get single order details</td>
                                <td>orders:read</td>
                            </tr>
                            <tr>
                                <td><span class="label label-warning">PUT</span></td>
                                <td>/api/v1/orders/{id}</td>
                                <td>Update order status</td>
                                <td>orders:write</td>
                            </tr>
                            
                            <tr class="info"><td colspan="4"><strong>Inventory</strong></td></tr>
                            <tr>
                                <td><span class="label label-success">GET</span></td>
                                <td>/api/v1/inventory</td>
                                <td>List all inventory levels</td>
                                <td>inventory:read</td>
                            </tr>
                            <tr>
                                <td><span class="label label-success">GET</span></td>
                                <td>/api/v1/inventory/{id}</td>
                                <td>Get inventory for single product</td>
                                <td>inventory:read</td>
                            </tr>
                            <tr>
                                <td><span class="label label-warning">PUT</span></td>
                                <td>/api/v1/inventory/{id}</td>
                                <td>Update stock level (set or adjust)</td>
                                <td>inventory:write</td>
                            </tr>
                            
                            <tr class="info"><td colspan="4"><strong>Analytics</strong></td></tr>
                            <tr>
                                <td><span class="label label-success">GET</span></td>
                                <td>/api/v1/analytics</td>
                                <td>Full analytics summary</td>
                                <td>analytics:read</td>
                            </tr>
                            <tr>
                                <td><span class="label label-success">GET</span></td>
                                <td>/api/v1/analytics/revenue</td>
                                <td>Revenue data over time</td>
                                <td>analytics:read</td>
                            </tr>
                            <tr>
                                <td><span class="label label-success">GET</span></td>
                                <td>/api/v1/analytics/metrics</td>
                                <td>Business metrics (orders, ratings, etc.)</td>
                                <td>analytics:read</td>
                            </tr>
                            <tr>
                                <td><span class="label label-success">GET</span></td>
                                <td>/api/v1/analytics/customers</td>
                                <td>Customer analytics</td>
                                <td>analytics:read</td>
                            </tr>
                            
                            <tr class="info"><td colspan="4"><strong>Customers</strong></td></tr>
                            <tr>
                                <td><span class="label label-success">GET</span></td>
                                <td>/api/v1/customers</td>
                                <td>List customers who purchased from you</td>
                                <td>customers:read</td>
                            </tr>
                            <tr>
                                <td><span class="label label-success">GET</span></td>
                                <td>/api/v1/customers/{id}</td>
                                <td>Get customer details and order history</td>
                                <td>customers:read</td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <h4>Query Parameters</h4>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Parameter</th>
                                <th>Endpoints</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><code>page</code></td>
                                <td>All list endpoints</td>
                                <td>Page number for pagination (default: 1)</td>
                            </tr>
                            <tr>
                                <td><code>limit</code></td>
                                <td>All list endpoints</td>
                                <td>Items per page (default: 20, max: 100)</td>
                            </tr>
                            <tr>
                                <td><code>search</code></td>
                                <td>products, customers</td>
                                <td>Search by name or email</td>
                            </tr>
                            <tr>
                                <td><code>status</code></td>
                                <td>orders</td>
                                <td>Filter by order status</td>
                            </tr>
                            <tr>
                                <td><code>period</code></td>
                                <td>analytics/*</td>
                                <td>last_7_days, last_30_days, last_90_days, this_month, this_year</td>
                            </tr>
                            <tr>
                                <td><code>granularity</code></td>
                                <td>analytics/revenue</td>
                                <td>daily, weekly, monthly</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once('footer.php'); ?>
