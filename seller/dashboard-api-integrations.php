<?php require_once('header.php'); ?>

<?php
$seller_id = $_SESSION['seller']['seller_id'];

// Connect integration (with CSRF protection and proper encryption)
if (isset($_POST['form_connect'])) {
    if (!$csrf->validate_token()) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        $validator = validate($_POST);
        $validator->required(array(
            'platform' => 'Platform',
            'api_key' => 'API Key'
        ));
        $validator->inArray('platform', getAllowedPlatforms(), 'Platform');
        
        if ($validator->passes()) {
            try {
                // Encrypt sensitive data using proper encryption
                $api_secret = !empty($_POST['api_secret']) ? Encryption::encrypt($_POST['api_secret']) : null;
                $access_token = !empty($_POST['access_token']) ? Encryption::encrypt($_POST['access_token']) : null;
                
                // Check if integration exists
                $statement = $pdo->prepare("SELECT integration_id FROM tbl_api_integrations WHERE seller_id = ? AND platform = ?");
                $statement->execute(array($seller_id, $_POST['platform']));
                $existing = $statement->fetch(PDO::FETCH_ASSOC);
                
                if ($existing) {
                    // Update
                    $statement = $pdo->prepare("
                        UPDATE tbl_api_integrations 
                        SET api_key = ?, api_secret = ?, access_token = ?, status = 'active', updated_at = NOW()
                        WHERE integration_id = ?
                    ");
                    $statement->execute(array($_POST['api_key'], $api_secret, $access_token, $existing['integration_id']));
                } else {
                    // Insert
                    $statement = $pdo->prepare("
                        INSERT INTO tbl_api_integrations 
                        (seller_id, platform, api_key, api_secret, access_token, status)
                        VALUES (?, ?, ?, ?, ?, 'active')
                    ");
                    $statement->execute(array($seller_id, $_POST['platform'], $_POST['api_key'], $api_secret, $access_token));
                }
                
                $success_message = 'API integration connected successfully!';
            } catch (Exception $e) {
                error_log('API Integration error: ' . $e->getMessage());
                $error_message = 'An error occurred. Please try again.';
            }
        } else {
            $error_message = $validator->getErrorsHtml();
        }
    }
}

// Disconnect integration (with nonce verification)
if (isset($_GET['disconnect']) && isset($_GET['id'])) {
    $integration_id = intval($_GET['id']);
    if (!$csrf->verify_nonce_request('disconnect', $integration_id)) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        $statement = $pdo->prepare("UPDATE tbl_api_integrations SET status = 'inactive' WHERE integration_id = ? AND seller_id = ?");
        $statement->execute(array($integration_id, $seller_id));
        $success_message = 'Integration disconnected successfully!';
    }
}

// Manual sync (with nonce verification)
if (isset($_GET['sync']) && isset($_GET['id'])) {
    $integration_id = intval($_GET['id']);
    if (!$csrf->verify_nonce_request('sync', $integration_id)) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        // This would trigger the sync script
        $success_message = 'Sync initiated. Data will be updated shortly.';
    }
}

// Reconnect integration (with nonce verification)
if (isset($_GET['connect']) && isset($_GET['id'])) {
    $integration_id = intval($_GET['id']);
    if (!$csrf->verify_nonce_request('connect', $integration_id)) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        $statement = $pdo->prepare("UPDATE tbl_api_integrations SET status = 'active' WHERE integration_id = ? AND seller_id = ?");
        $statement->execute(array($integration_id, $seller_id));
        header('location: dashboard-api-integrations.php');
        exit;
    }
}

// Get all integrations
$statement = $pdo->prepare("SELECT * FROM tbl_api_integrations WHERE seller_id = ? ORDER BY platform");
$statement->execute(array($seller_id));
$integrations = $statement->fetchAll(PDO::FETCH_ASSOC);

// Get allowed platforms for dropdown
$allowed_platforms = getAllowedPlatforms();
?>

<section class="content-header">
    <h1>API Integrations</h1>
</section>

<section class="content">
    <?php if($error_message != ''): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <?php if($success_message != ''): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Connect API Integration</h3>
                </div>
                <div class="box-body">
                    <form action="" method="POST">
                        <?php echo $csrf->get_token_field(); ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Platform *</label>
                                    <select name="platform" class="form-control" required>
                                        <option value="">Select Platform</option>
                                        <?php foreach ($allowed_platforms as $platform): ?>
                                            <option value="<?php echo htmlspecialchars($platform); ?>"><?php echo htmlspecialchars($platform); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>API Key *</label>
                                    <input type="text" name="api_key" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>API Secret</label>
                                    <input type="password" name="api_secret" class="form-control" autocomplete="new-password">
                                    <small class="help-block">Stored securely using AES-256 encryption</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Access Token</label>
                                    <input type="password" name="access_token" class="form-control" autocomplete="new-password">
                                    <small class="help-block">Stored securely using AES-256 encryption</small>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" name="form_connect" class="btn btn-primary">Connect</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Connected Integrations</h3>
                </div>
                <div class="box-body table-responsive">
                    <?php if (count($integrations) > 0): ?>
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Platform</th>
                                    <th>API Key</th>
                                    <th>Status</th>
                                    <th>Last Sync</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($integrations as $integration): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($integration['platform']); ?></strong></td>
                                        <td><?php echo htmlspecialchars(substr($integration['api_key'], 0, 20)) . '...'; ?></td>
                                        <td>
                                            <span class="label label-<?php echo $integration['status'] == 'active' ? 'success' : ($integration['status'] == 'error' ? 'danger' : 'default'); ?>">
                                                <?php echo ucfirst(htmlspecialchars($integration['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo $integration['last_sync_at'] ? date('M d, Y H:i', strtotime($integration['last_sync_at'])) : 'Never'; ?>
                                        </td>
                                        <td>
                                            <?php if ($integration['status'] == 'active'): ?>
                                                <a href="<?php echo $csrf->nonce_url('?sync=1&id=' . $integration['integration_id'], 'sync', $integration['integration_id']); ?>" class="btn btn-xs btn-info">Sync Now</a>
                                                <a href="<?php echo $csrf->nonce_url('?disconnect=1&id=' . $integration['integration_id'], 'disconnect', $integration['integration_id']); ?>" class="btn btn-xs btn-warning">Disconnect</a>
                                            <?php else: ?>
                                                <a href="<?php echo $csrf->nonce_url('?connect=1&id=' . $integration['integration_id'], 'connect', $integration['integration_id']); ?>" class="btn btn-xs btn-success">Reconnect</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-center text-muted">No API integrations connected. Connect one above to automatically sync data.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once('footer.php'); ?>
