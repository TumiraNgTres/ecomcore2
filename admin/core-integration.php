<?php include('header.php'); ?>

<?php
require_once __DIR__ . '/../inc/CoreBridgeClient.php';

// Handle API key generation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_api_key'])) {
    if (!$csrf->isTokenValid($_POST['csrf_token'])) {
        $error_message = 'CSRF token validation failed.';
    } else {
    
    $keyName = trim($_POST['key_name'] ?? 'Bridge API Key');
    $permissions = $_POST['permissions'] ?? ['products:read', 'orders:read', 'customers:read', 'analytics:read'];
    
    // Generate secure random API key
    $apiKey = 'bridge_' . bin2hex(random_bytes(32));
    $keyHash = hash('sha256', $apiKey);
    
    try {
        // Check if api_keys table exists, create if not
        $pdo->exec("CREATE TABLE IF NOT EXISTS tbl_api_keys (
            id INT AUTO_INCREMENT PRIMARY KEY,
            key_name VARCHAR(255) NOT NULL,
            key_hash VARCHAR(64) NOT NULL UNIQUE,
            key_prefix VARCHAR(20) NOT NULL,
            permissions TEXT,
            created_by INT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            last_used_at DATETIME NULL,
            is_active TINYINT(1) DEFAULT 1,
            INDEX idx_key_hash (key_hash),
            INDEX idx_active (is_active)
        )");
        
        $stmt = $pdo->prepare("
            INSERT INTO tbl_api_keys (key_name, key_hash, key_prefix, permissions, created_by, is_active)
            VALUES (?, ?, ?, ?, ?, 1)
        ");
        $stmt->execute([
            $keyName,
            $keyHash,
            substr($apiKey, 0, 15) . '...',
            json_encode($permissions),
            $_SESSION['user']['id'] ?? 1
        ]);
        
        $success_message = "API Key generated successfully! Copy it now - it won't be shown again.";
        $generatedKey = $apiKey;
    } catch (PDOException $e) {
        $error_message = "Failed to generate API key: " . $e->getMessage();
    }
    } // end if csrf valid
}

// Handle API key revocation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['revoke_api_key'])) {
    if (!$csrf->isTokenValid($_POST['csrf_token'])) {
        $error_message = 'CSRF token validation failed.';
    } else {
    
    $keyId = (int)$_POST['key_id'];
    
    try {
        $stmt = $pdo->prepare("UPDATE tbl_api_keys SET is_active = 0 WHERE id = ?");
        $stmt->execute([$keyId]);
        $success_message = "API Key revoked successfully!";
    } catch (PDOException $e) {
        $error_message = "Failed to revoke API key.";
    }
    } // end if csrf valid
}

// Handle API key save (for connecting to other core)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_api_key'])) {
    if (!$csrf->isTokenValid($_POST['csrf_token'])) {
        $error_message = 'CSRF token validation failed.';
    } else {
    
    $core = $_POST['target_core'] ?? '';
    $apiKey = trim($_POST['api_key'] ?? '');
    
    if (in_array($core, ['core1', 'core2']) && !empty($apiKey)) {
        // Create bridge settings table if not exists
        $pdo->exec("CREATE TABLE IF NOT EXISTS tbl_bridge_settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(100) NOT NULL UNIQUE,
            setting_value TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_key (setting_key)
        )");
        
        // Save to database
        $settingKey = 'bridge_' . $core . '_api_key';
        $stmt = $pdo->prepare("
            INSERT INTO tbl_bridge_settings (setting_key, setting_value) 
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ");
        if ($stmt->execute([$settingKey, $apiKey])) {
            $success_message = "API key for " . strtoupper($core) . " saved successfully!";
        } else {
            $error_message = "Failed to save API key.";
        }
    } else {
        $error_message = "Invalid core or empty API key.";
    }
    } // end if csrf valid
}

// Load saved API keys (for connecting to other cores)
$savedKeys = [];
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM tbl_bridge_settings WHERE setting_key LIKE 'bridge_%'");
    while ($row = $stmt->fetch()) {
        if ($row['setting_key'] === 'bridge_core1_api_key') {
            $savedKeys['core1'] = $row['setting_value'];
        } elseif ($row['setting_key'] === 'bridge_core2_api_key') {
            $savedKeys['core2'] = $row['setting_value'];
        }
    }
} catch (PDOException $e) {
    // Table or column might not exist
}

// Load generated API keys (for this core)
$generatedKeys = [];
try {
    $stmt = $pdo->query("SELECT * FROM tbl_api_keys WHERE is_active = 1 ORDER BY created_at DESC");
    $generatedKeys = $stmt->fetchAll();
} catch (PDOException $e) {
    // Table might not exist
}

// Test connection function
$connectionStatus = [
    'core1' => null,
    'core2' => null
];

if (isset($_GET['test_connection'])) {
    $testCore = $_GET['test_connection'];
    if (in_array($testCore, ['core1', 'core2'])) {
        CoreBridgeConfig::setApiKey($testCore, $savedKeys[$testCore] ?? '');
        $client = new CoreBridgeClient($testCore);
        $result = $client->ping();
        $connectionStatus[$testCore] = $result;
        
        // Add debug info
        $connectionStatus[$testCore]['debug'] = [
            'target_url' => $testCore === 'core1' 
                ? CoreBridgeConfig::getCore1ApiUrl() . '/bridge/ping'
                : CoreBridgeConfig::getCore2ApiUrl() . '/bridge/ping',
            'last_response' => $client->getLastResponse(),
            'last_error' => $client->getLastError(),
            'api_key_set' => !empty($savedKeys[$testCore] ?? '')
        ];
    }
}

// Detect current core
$currentCore = CoreBridgeConfig::detectCurrentCore();
$targetCore = $currentCore === 'core1' ? 'core2' : 'core1';
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Core Integration Bridge</h1>
    </div>
    <div class="content-header-right">
        <a href="<?php echo CoreBridgeConfig::CORE1_BASE_URL; ?>/admin/" class="btn btn-info btn-sm" target="_blank">
            <i class="fa fa-external-link"></i> Open Core 1
        </a>
        <a href="<?php echo CoreBridgeConfig::CORE2_BASE_URL; ?>/admin/" class="btn btn-info btn-sm" target="_blank">
            <i class="fa fa-external-link"></i> Open Core 2
        </a>
    </div>
</section>

<section class="content">
    
    <?php if($error_message): ?>
    <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo htmlspecialchars($error_message); ?>
    </div>
    <?php endif; ?>
    
    <?php if($success_message): ?>
    <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo htmlspecialchars($success_message); ?>
    </div>
    <?php endif; ?>

    <!-- Integration Status -->
    <div class="row">
        <div class="col-md-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-server"></i> Core 1 Status</h3>
                    <div class="box-tools pull-right">
                        <a href="?test_connection=core1" class="btn btn-xs btn-default">
                            <i class="fa fa-refresh"></i> Test
                        </a>
                    </div>
                </div>
                <div class="box-body">
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th width="40%">Name</th>
                            <td><?php echo CoreBridgeConfig::CORE1_NAME; ?></td>
                        </tr>
                        <tr>
                            <th>URL</th>
                            <td>
                                <a href="<?php echo CoreBridgeConfig::CORE1_BASE_URL; ?>" target="_blank">
                                    <?php echo CoreBridgeConfig::CORE1_BASE_URL; ?>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>API Endpoint</th>
                            <td><code><?php echo CoreBridgeConfig::getCore1ApiUrl(); ?></code></td>
                        </tr>
                        <tr>
                            <th>API Key</th>
                            <td>
                                <?php if(!empty($savedKeys['core1'])): ?>
                                    <span class="label label-success"><i class="fa fa-check"></i> Configured</span>
                                    <code style="margin-left:10px;"><?php echo substr($savedKeys['core1'], 0, 10); ?>...</code>
                                <?php else: ?>
                                    <span class="label label-warning"><i class="fa fa-warning"></i> Not Set</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <?php if($connectionStatus['core1']): ?>
                                    <?php if($connectionStatus['core1']['success']): ?>
                                        <span class="label label-success"><i class="fa fa-check-circle"></i> Connected</span>
                                    <?php else: ?>
                                        <span class="label label-danger"><i class="fa fa-times-circle"></i> Failed</span>
                                        <br><small class="text-danger"><?php echo htmlspecialchars($connectionStatus['core1']['error']['message'] ?? 'Unknown error'); ?></small>
                                        <?php if(!empty($connectionStatus['core1']['debug'])): ?>
                                        <br><br>
                                        <div class="alert alert-warning" style="margin-bottom:0;font-size:12px;">
                                            <strong>Debug Info:</strong><br>
                                            <b>URL:</b> <?php echo htmlspecialchars($connectionStatus['core1']['debug']['target_url'] ?? 'N/A'); ?><br>
                                            <b>HTTP Code:</b> <?php echo htmlspecialchars($connectionStatus['core1']['debug']['last_response']['http_code'] ?? 'N/A'); ?><br>
                                            <b>Error:</b> <?php echo htmlspecialchars(json_encode($connectionStatus['core1']['debug']['last_error'] ?? [])); ?>
                                        </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="label label-default"><i class="fa fa-question-circle"></i> Not Tested</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-server"></i> Core 2 Status</h3>
                    <div class="box-tools pull-right">
                        <a href="?test_connection=core2" class="btn btn-xs btn-default">
                            <i class="fa fa-refresh"></i> Test
                        </a>
                    </div>
                </div>
                <div class="box-body">
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th width="40%">Name</th>
                            <td><?php echo CoreBridgeConfig::CORE2_NAME; ?></td>
                        </tr>
                        <tr>
                            <th>URL</th>
                            <td>
                                <a href="<?php echo CoreBridgeConfig::CORE2_BASE_URL; ?>" target="_blank">
                                    <?php echo CoreBridgeConfig::CORE2_BASE_URL; ?>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>API Endpoint</th>
                            <td><code><?php echo CoreBridgeConfig::getCore2ApiUrl(); ?></code></td>
                        </tr>
                        <tr>
                            <th>API Key</th>
                            <td>
                                <?php if(!empty($savedKeys['core2'])): ?>
                                    <span class="label label-success"><i class="fa fa-check"></i> Configured</span>
                                    <code style="margin-left:10px;"><?php echo substr($savedKeys['core2'], 0, 10); ?>...</code>
                                <?php else: ?>
                                    <span class="label label-warning"><i class="fa fa-warning"></i> Not Set</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <?php if($connectionStatus['core2']): ?>
                                    <?php if($connectionStatus['core2']['success']): ?>
                                        <span class="label label-success"><i class="fa fa-check-circle"></i> Connected</span>
                                    <?php else: ?>
                                        <span class="label label-danger"><i class="fa fa-times-circle"></i> Failed</span>
                                        <br><small class="text-danger"><?php echo htmlspecialchars($connectionStatus['core2']['error']['message'] ?? 'Unknown error'); ?></small>
                                        <?php if(!empty($connectionStatus['core2']['debug'])): ?>
                                        <br><br>
                                        <div class="alert alert-warning" style="margin-bottom:0;font-size:12px;">
                                            <strong>Debug Info:</strong><br>
                                            <b>URL:</b> <?php echo htmlspecialchars($connectionStatus['core2']['debug']['target_url'] ?? 'N/A'); ?><br>
                                            <b>HTTP Code:</b> <?php echo htmlspecialchars($connectionStatus['core2']['debug']['last_response']['http_code'] ?? 'N/A'); ?><br>
                                            <b>Error:</b> <?php echo htmlspecialchars(json_encode($connectionStatus['core2']['debug']['last_error'] ?? [])); ?>
                                        </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="label label-default"><i class="fa fa-question-circle"></i> Not Tested</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Generated API Key Display (only shown after generation) -->
    <?php if(isset($generatedKey)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-success">
                <h4><i class="fa fa-key"></i> New API Key Generated!</h4>
                <p><strong>Copy this key now - it will NOT be shown again!</strong></p>
                <div class="input-group" style="max-width:700px;">
                    <input type="text" class="form-control" id="newApiKey" value="<?php echo htmlspecialchars($generatedKey); ?>" readonly>
                    <span class="input-group-btn">
                        <button class="btn btn-primary" type="button" onclick="copyApiKey()">
                            <i class="fa fa-copy"></i> Copy
                        </button>
                    </span>
                </div>
                <p class="text-muted" style="margin-top:10px;">Use this key to connect from Core 1 to this Core 2 instance.</p>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Generate New API Key -->
    <div class="row">
        <div class="col-md-6">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-plus-circle"></i> Generate New API Key</h3>
                </div>
                <div class="box-body">
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf->getToken(); ?>">
                        <input type="hidden" name="url_page" value="core-integration.php">
                        
                        <div class="form-group">
                            <label>Key Name:</label>
                            <input type="text" name="key_name" class="form-control" placeholder="e.g., Core 1 Bridge Key" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Permissions:</label>
                            <div class="checkbox">
                                <label><input type="checkbox" name="permissions[]" value="products:read" checked> <i class="fa fa-shopping-bag"></i> Products (Read)</label>
                            </div>
                            <div class="checkbox">
                                <label><input type="checkbox" name="permissions[]" value="orders:read" checked> <i class="fa fa-shopping-cart"></i> Orders (Read)</label>
                            </div>
                            <div class="checkbox">
                                <label><input type="checkbox" name="permissions[]" value="customers:read" checked> <i class="fa fa-users"></i> Customers (Read)</label>
                            </div>
                            <div class="checkbox">
                                <label><input type="checkbox" name="permissions[]" value="analytics:read" checked> <i class="fa fa-line-chart"></i> Analytics (Read)</label>
                            </div>
                            <div class="checkbox">
                                <label><input type="checkbox" name="permissions[]" value="inventory:read" checked> <i class="fa fa-cubes"></i> Inventory (Read)</label>
                            </div>
                            <div class="checkbox">
                                <label><input type="checkbox" name="permissions[]" value="products:write"> <i class="fa fa-edit"></i> Products (Write)</label>
                            </div>
                            <div class="checkbox">
                                <label><input type="checkbox" name="permissions[]" value="inventory:write"> <i class="fa fa-edit"></i> Inventory (Write)</label>
                            </div>
                        </div>
                        
                        <button type="submit" name="generate_api_key" class="btn btn-success btn-block">
                            <i class="fa fa-key"></i> Generate API Key
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-list"></i> Active API Keys</h3>
                </div>
                <div class="box-body">
                    <?php if(empty($generatedKeys)): ?>
                        <p class="text-muted text-center"><i class="fa fa-info-circle"></i> No API keys generated yet.</p>
                    <?php else: ?>
                        <table class="table table-condensed table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Key Prefix</th>
                                    <th>Created</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($generatedKeys as $key): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($key['key_name']); ?></td>
                                    <td><code><?php echo htmlspecialchars($key['key_prefix']); ?></code></td>
                                    <td><?php echo date('M d, Y', strtotime($key['created_at'])); ?></td>
                                    <td>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to revoke this key?');">
                                            <input type="hidden" name="csrf_token" value="<?php echo $csrf->getToken(); ?>">
                                            <input type="hidden" name="url_page" value="core-integration.php">
                                            <input type="hidden" name="key_id" value="<?php echo $key['id']; ?>">
                                            <button type="submit" name="revoke_api_key" class="btn btn-xs btn-danger">
                                                <i class="fa fa-times"></i> Revoke
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- API Key Configuration (Connect to Other Core) -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-warning">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-plug"></i> Connect to Other Core</h3>
                </div>
                <div class="box-body">
                    <form method="POST" class="form-inline">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf->getToken(); ?>">
                        <input type="hidden" name="url_page" value="core-integration.php">
                        
                        <div class="form-group">
                            <label>Target Core:</label>
                            <select name="target_core" class="form-control" style="width:150px;">
                                <option value="core1">Core 1</option>
                                <option value="core2">Core 2</option>
                            </select>
                        </div>
                        
                        <div class="form-group" style="margin-left:15px;">
                            <label>API Key:</label>
                            <input type="text" name="api_key" class="form-control" style="width:400px;" placeholder="Paste API key from target core">
                        </div>
                        
                        <button type="submit" name="save_api_key" class="btn btn-primary" style="margin-left:15px;">
                            <i class="fa fa-save"></i> Save API Key
                        </button>
                    </form>
                    
                    <div class="alert alert-info" style="margin-top:15px;">
                        <i class="fa fa-info-circle"></i> 
                        <strong>How to connect:</strong>
                        <ol style="margin-top:10px;">
                            <li>Go to the target core's admin panel → Core Integration</li>
                            <li>Generate a new API key with the permissions you need</li>
                            <li>Copy the key and paste it above</li>
                            <li>Click "Save API Key" and test the connection</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
function copyApiKey() {
    var copyText = document.getElementById("newApiKey");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    document.execCommand("copy");
    alert("API Key copied to clipboard!");
}
</script>

    <!-- Feature Status -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-toggle-on"></i> Integration Features</h3>
                </div>
                <div class="box-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Feature</th>
                                <th>Status</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><i class="fa fa-shopping-bag"></i> Product Sync</td>
                                <td>
                                    <?php if(CoreBridgeConfig::FEATURE_PRODUCT_SYNC): ?>
                                        <span class="label label-success">Enabled</span>
                                    <?php else: ?>
                                        <span class="label label-default">Disabled</span>
                                    <?php endif; ?>
                                </td>
                                <td>Share products between Core 1 and Core 2</td>
                            </tr>
                            <tr>
                                <td><i class="fa fa-shopping-cart"></i> Order Visibility</td>
                                <td>
                                    <?php if(CoreBridgeConfig::FEATURE_ORDER_VISIBILITY): ?>
                                        <span class="label label-success">Enabled</span>
                                    <?php else: ?>
                                        <span class="label label-default">Disabled</span>
                                    <?php endif; ?>
                                </td>
                                <td>View orders from both cores in unified dashboard</td>
                            </tr>
                            <tr>
                                <td><i class="fa fa-users"></i> Customer Sync</td>
                                <td>
                                    <?php if(CoreBridgeConfig::FEATURE_CUSTOMER_SYNC): ?>
                                        <span class="label label-success">Enabled</span>
                                    <?php else: ?>
                                        <span class="label label-default">Disabled</span>
                                    <?php endif; ?>
                                </td>
                                <td>Share customer data between platforms</td>
                            </tr>
                            <tr>
                                <td><i class="fa fa-line-chart"></i> Analytics Aggregation</td>
                                <td>
                                    <?php if(CoreBridgeConfig::FEATURE_ANALYTICS_AGGREGATION): ?>
                                        <span class="label label-success">Enabled</span>
                                    <?php else: ?>
                                        <span class="label label-default">Disabled</span>
                                    <?php endif; ?>
                                </td>
                                <td>Combined analytics from both cores</td>
                            </tr>
                            <tr>
                                <td><i class="fa fa-cubes"></i> Inventory Sync</td>
                                <td>
                                    <?php if(CoreBridgeConfig::FEATURE_INVENTORY_SYNC): ?>
                                        <span class="label label-success">Enabled</span>
                                    <?php else: ?>
                                        <span class="label label-default">Disabled</span>
                                    <?php endif; ?>
                                </td>
                                <td>Synchronize stock levels across platforms</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sync Dashboard -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-sync"></i> Sync Dashboard</h3>
                    <div class="box-tools pull-right">
                        <button class="btn btn-success" onclick="syncAll()" id="syncAllBtn">
                            <i class="fa fa-refresh"></i> Sync All from Core 1
                        </button>
                    </div>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="info-box bg-blue">
                                <span class="info-box-icon"><i class="fa fa-shopping-bag"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Products</span>
                                    <span class="info-box-number" id="syncProductsCount">-</span>
                                    <span class="progress-description" id="syncProductsTime">Not synced yet</span>
                                    <button class="btn btn-xs btn-default" onclick="syncType('products')" style="margin-top:5px;">
                                        <i class="fa fa-refresh"></i> Sync Now
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box bg-yellow">
                                <span class="info-box-icon"><i class="fa fa-shopping-cart"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Orders</span>
                                    <span class="info-box-number" id="syncOrdersCount">-</span>
                                    <span class="progress-description" id="syncOrdersTime">Not synced yet</span>
                                    <button class="btn btn-xs btn-default" onclick="syncType('orders')" style="margin-top:5px;">
                                        <i class="fa fa-refresh"></i> Sync Now
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box bg-green">
                                <span class="info-box-icon"><i class="fa fa-users"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Customers</span>
                                    <span class="info-box-number" id="syncCustomersCount">-</span>
                                    <span class="progress-description" id="syncCustomersTime">Not synced yet</span>
                                    <button class="btn btn-xs btn-default" onclick="syncType('customers')" style="margin-top:5px;">
                                        <i class="fa fa-refresh"></i> Sync Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="alert alert-info" style="margin-top:10px;">
                        <i class="fa fa-info-circle"></i> 
                        <strong>Unified Views:</strong> 
                        View synced data on <a href="product.php">Products</a>, 
                        <a href="order.php">Orders</a>, and 
                        <a href="customer.php">Customers</a> pages (use the filter tabs).
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Load sync status on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadSyncStatus();
    });
    
    function loadSyncStatus() {
        fetch('sync-ajax.php?action=status')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data) {
                    data.data.forEach(item => {
                        const type = item.sync_type;
                        const count = item.records_synced || 0;
                        const time = item.last_sync || 'Never';
                        
                        if (type === 'products') {
                            document.getElementById('syncProductsCount').textContent = count + ' synced';
                            document.getElementById('syncProductsTime').textContent = time === 'Never' ? 'Never synced' : 'Last: ' + time;
                        } else if (type === 'orders') {
                            document.getElementById('syncOrdersCount').textContent = count + ' synced';
                            document.getElementById('syncOrdersTime').textContent = time === 'Never' ? 'Never synced' : 'Last: ' + time;
                        } else if (type === 'customers') {
                            document.getElementById('syncCustomersCount').textContent = count + ' synced';
                            document.getElementById('syncCustomersTime').textContent = time === 'Never' ? 'Never synced' : 'Last: ' + time;
                        }
                    });
                }
            })
            .catch(error => console.log('Could not load sync status:', error));
    }
    
    function syncAll() {
        const btn = document.getElementById('syncAllBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Syncing All...';
        
        fetch('sync-ajax.php?action=sync&type=all')
            .then(response => response.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-refresh"></i> Sync All from Core 1';
                
                if (data.success) {
                    let message = 'Sync completed!\n';
                    if (data.data.products) message += 'Products: ' + (data.data.products.synced || 0) + ' synced\n';
                    if (data.data.orders) message += 'Orders: ' + (data.data.orders.synced || 0) + ' synced\n';
                    if (data.data.customers) message += 'Customers: ' + (data.data.customers.synced || 0) + ' synced';
                    alert(message);
                    loadSyncStatus();
                } else {
                    alert('Sync failed: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-refresh"></i> Sync All from Core 1';
                alert('Sync error: ' + error.message);
            });
    }
    
    function syncType(type) {
        fetch('sync-ajax.php?action=sync&type=' + type)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(type.charAt(0).toUpperCase() + type.slice(1) + ' sync complete! ' + (data.data.synced || 0) + ' records synced.');
                    loadSyncStatus();
                } else {
                    alert('Sync failed: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => alert('Sync error: ' + error.message));
    }
    </script>

    <!-- Cross-Core Data Preview -->
    <div class="row">
        <div class="col-md-6">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-database"></i> Core 1 Data Preview</h3>
                    <div class="box-tools pull-right">
                        <button class="btn btn-xs btn-success" onclick="fetchCoreData('core1')">
                            <i class="fa fa-download"></i> Fetch
                        </button>
                    </div>
                </div>
                <div class="box-body">
                    <div id="core1-data">
                        <p class="text-muted text-center"><i class="fa fa-info-circle"></i> Click "Fetch" to load data from Core 1</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-database"></i> Core 2 Data Preview</h3>
                    <div class="box-tools pull-right">
                        <button class="btn btn-xs btn-success" onclick="fetchCoreData('core2')">
                            <i class="fa fa-download"></i> Fetch
                        </button>
                    </div>
                </div>
                <div class="box-body">
                    <div id="core2-data">
                        <p class="text-muted text-center"><i class="fa fa-info-circle"></i> Click "Fetch" to load data from Core 2</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Sync Section -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-shopping-bag"></i> Products from Other Core</h3>
                    <div class="box-tools pull-right">
                        <button class="btn btn-sm btn-primary" onclick="fetchProducts('core1')">
                            <i class="fa fa-cloud-download"></i> Fetch Core 1 Products
                        </button>
                        <button class="btn btn-sm btn-success" onclick="fetchProducts('core2')">
                            <i class="fa fa-cloud-download"></i> Fetch Core 2 Products
                        </button>
                    </div>
                </div>
                <div class="box-body">
                    <div id="products-container">
                        <p class="text-muted text-center"><i class="fa fa-info-circle"></i> Click a button above to fetch products from the connected core</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders from Other Core -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-warning">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-shopping-cart"></i> Orders from Other Core</h3>
                    <div class="box-tools pull-right">
                        <button class="btn btn-sm btn-primary" onclick="fetchOrders('core1')">
                            <i class="fa fa-cloud-download"></i> Fetch Core 1 Orders
                        </button>
                        <button class="btn btn-sm btn-success" onclick="fetchOrders('core2')">
                            <i class="fa fa-cloud-download"></i> Fetch Core 2 Orders
                        </button>
                    </div>
                </div>
                <div class="box-body">
                    <div id="orders-container">
                        <p class="text-muted text-center"><i class="fa fa-info-circle"></i> Click a button above to fetch orders from the connected core</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Customers from Other Core -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-users"></i> Customers from Other Core</h3>
                    <div class="box-tools pull-right">
                        <button class="btn btn-sm btn-primary" onclick="fetchCustomers('core1')">
                            <i class="fa fa-cloud-download"></i> Fetch Core 1 Customers
                        </button>
                        <button class="btn btn-sm btn-success" onclick="fetchCustomers('core2')">
                            <i class="fa fa-cloud-download"></i> Fetch Core 2 Customers
                        </button>
                    </div>
                </div>
                <div class="box-body">
                    <div id="customers-container">
                        <p class="text-muted text-center"><i class="fa fa-info-circle"></i> Click a button above to fetch customers from the connected core</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>

<script>
function fetchCoreData(core) {
    const container = document.getElementById(core + '-data');
    container.innerHTML = '<p class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</p>';
    
    fetch('core-integration-ajax.php?action=fetch_analytics&core=' + core)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let html = '<table class="table table-condensed">';
                html += '<tr><th>Products</th><td>' + (data.data.stats?.total_products || 'N/A') + '</td></tr>';
                html += '<tr><th>Orders</th><td>' + (data.data.stats?.total_orders || 'N/A') + '</td></tr>';
                html += '<tr><th>Customers</th><td>' + (data.data.stats?.total_customers || 'N/A') + '</td></tr>';
                html += '<tr><th>Revenue</th><td>₱' + (data.data.stats?.total_revenue?.toLocaleString() || '0') + '</td></tr>';
                html += '</table>';
                container.innerHTML = html;
            } else {
                container.innerHTML = '<div class="alert alert-danger"><i class="fa fa-times"></i> ' + (data.error || 'Failed to fetch data') + '</div>';
            }
        })
        .catch(error => {
            container.innerHTML = '<div class="alert alert-danger"><i class="fa fa-times"></i> Connection error: ' + error.message + '</div>';
        });
}

function fetchProducts(core) {
    const container = document.getElementById('products-container');
    container.innerHTML = '<p class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading products from ' + core.toUpperCase() + '...</p>';
    
    fetch('core-integration-ajax.php?action=fetch_products&core=' + core)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.products) {
                let products = data.data.products;
                let html = '<div class="alert alert-info"><i class="fa fa-info-circle"></i> Showing ' + products.length + ' products from ' + core.toUpperCase() + '</div>';
                html += '<div class="table-responsive"><table class="table table-bordered table-striped table-hover">';
                html += '<thead><tr><th>ID</th><th>Product Name</th><th>Price</th><th>Stock</th><th>Category</th><th>Status</th></tr></thead><tbody>';
                
                products.forEach(product => {
                    let statusText = (product.status || product.p_status);
                    let status = (statusText == 1 || statusText == 'published') ? '<span class=\"label label-success\">Active</span>' : '<span class=\"label label-danger\">Inactive</span>';
                    html += '<tr>';
                    html += '<td>' + (product.id || product.p_id || 'N/A') + '</td>';
                    html += '<td>' + (product.name || product.p_name || 'N/A') + '</td>';
                    html += '<td>₱' + parseFloat(product.price || product.p_current_price || 0).toLocaleString() + '</td>';
                    html += '<td>' + (product.stock || product.p_qty || 'N/A') + '</td>';
                    html += '<td>' + (product.category || product.category_name || product.ecat_name || 'N/A') + '</td>';
                    html += '<td>' + status + '</td>';
                    html += '</tr>';
                });
                
                html += '</tbody></table></div>';
                container.innerHTML = html;
            } else {
                container.innerHTML = '<div class="alert alert-danger"><i class="fa fa-times"></i> ' + (data.error || 'No products found or connection failed') + '</div>';
            }
        })
        .catch(error => {
            container.innerHTML = '<div class="alert alert-danger"><i class="fa fa-times"></i> Connection error: ' + error.message + '</div>';
        });
}

function fetchOrders(core) {
    const container = document.getElementById('orders-container');
    container.innerHTML = '<p class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading orders from ' + core.toUpperCase() + '...</p>';
    
    fetch('core-integration-ajax.php?action=fetch_orders&core=' + core)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.orders) {
                let orders = data.data.orders;
                let html = '<div class="alert alert-info"><i class="fa fa-info-circle"></i> Showing ' + orders.length + ' orders from ' + core.toUpperCase() + '</div>';
                html += '<div class="table-responsive"><table class="table table-bordered table-striped table-hover">';
                html += '<thead><tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead><tbody>';
                
                orders.forEach(order => {
                    html += '<tr>';
                    html += '<td>#' + (order.id || order.order_id || 'N/A') + '</td>';
                    html += '<td>' + (order.customer_name || order.cust_name || 'N/A') + '</td>';
                    html += '<td>₱' + parseFloat(order.total || order.paid_amount || 0).toLocaleString() + '</td>';
                    html += '<td><span class="label label-info">' + (order.status || order.order_status || 'N/A') + '</span></td>';
                    html += '<td>' + (order.created_at || order.order_date || 'N/A') + '</td>';
                    html += '</tr>';
                });
                
                html += '</tbody></table></div>';
                container.innerHTML = html;
            } else {
                container.innerHTML = '<div class="alert alert-danger"><i class="fa fa-times"></i> ' + (data.error || 'No orders found or connection failed') + '</div>';
            }
        })
        .catch(error => {
            container.innerHTML = '<div class="alert alert-danger"><i class="fa fa-times"></i> Connection error: ' + error.message + '</div>';
        });
}

function fetchCustomers(core) {
    const container = document.getElementById('customers-container');
    container.innerHTML = '<p class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading customers from ' + core.toUpperCase() + '...</p>';
    
    fetch('core-integration-ajax.php?action=fetch_customers&core=' + core)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.customers) {
                let customers = data.data.customers;
                let html = '<div class="alert alert-info"><i class="fa fa-info-circle"></i> Showing ' + customers.length + ' customers from ' + core.toUpperCase() + '</div>';
                html += '<div class="table-responsive"><table class="table table-bordered table-striped table-hover">';
                html += '<thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th></tr></thead><tbody>';
                
                customers.forEach(customer => {
                    html += '<tr>';
                    html += '<td>' + (customer.id || customer.cust_id || 'N/A') + '</td>';
                    html += '<td>' + (customer.name || customer.cust_name || 'N/A') + '</td>';
                    html += '<td>' + (customer.email || customer.cust_email || 'N/A') + '</td>';
                    html += '<td>' + (customer.phone || customer.cust_phone || 'N/A') + '</td>';
                    html += '<td>' + (customer.created_at || customer.cust_datetime || 'N/A') + '</td>';
                    html += '</tr>';
                });
                
                html += '</tbody></table></div>';
                container.innerHTML = html;
            } else {
                container.innerHTML = '<div class="alert alert-danger"><i class="fa fa-times"></i> ' + (data.error || 'No customers found or connection failed') + '</div>';
            }
        })
        .catch(error => {
            container.innerHTML = '<div class="alert alert-danger"><i class="fa fa-times"></i> Connection error: ' + error.message + '</div>';
        });
}

function copyApiKey() {
    var copyText = document.getElementById("newApiKey");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    document.execCommand("copy");
    alert("API Key copied to clipboard!");
}
</script>

<?php include('footer.php'); ?>
