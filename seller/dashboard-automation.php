<?php require_once('header.php'); ?>

<?php
$seller_id = $_SESSION['seller']['seller_id'];

// Add new automation rule (with CSRF and validation)
if (isset($_POST['form_add'])) {
    if (!$csrf->validate_token()) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        $validator = validate($_POST);
        $validator->required(array(
            'rule_name' => 'Rule name',
            'metric_type' => 'Metric type',
            'condition' => 'Condition',
            'threshold_value' => 'Threshold value',
            'action_type' => 'Action type'
        ));
        $validator->numeric(array('threshold_value' => 'Threshold value'));
        $validator->inArray('metric_type', array_keys(getMetricTypes()), 'Metric type');
        $validator->inArray('condition', array_keys(getConditionTypes()), 'Condition');
        $validator->inArray('action_type', array_keys(getActionTypes()), 'Action type');
        
        if ($validator->passes()) {
            try {
                $action_config = json_encode(array(
                    'email' => isset($_POST['action_email']) ? filter_var($_POST['action_email'], FILTER_SANITIZE_EMAIL) : '',
                    'message' => isset($_POST['action_message']) ? htmlspecialchars($_POST['action_message']) : ''
                ));
                
                $statement = $pdo->prepare("
                    INSERT INTO tbl_automation_rules 
                    (seller_id, rule_name, metric_type, `condition`, threshold_value, action_type, action_config, is_active)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $statement->execute(array(
                    $seller_id,
                    $_POST['rule_name'],
                    $_POST['metric_type'],
                    $_POST['condition'],
                    floatval($_POST['threshold_value']),
                    $_POST['action_type'],
                    $action_config,
                    isset($_POST['is_active']) ? 1 : 0
                ));
                
                $success_message = 'Automation rule added successfully!';
            } catch (Exception $e) {
                error_log('Automation rule error: ' . $e->getMessage());
                $error_message = 'An error occurred. Please try again.';
            }
        } else {
            $error_message = $validator->getErrorsHtml();
        }
    }
}

// Update rule status (with nonce verification)
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $rule_id = intval($_GET['id']);
    if (!$csrf->verify_nonce_request('toggle', $rule_id)) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        $statement = $pdo->prepare("SELECT is_active FROM tbl_automation_rules WHERE rule_id = ? AND seller_id = ?");
        $statement->execute(array($rule_id, $seller_id));
        $rule = $statement->fetch(PDO::FETCH_ASSOC);
        
        if ($rule) {
            $new_status = $rule['is_active'] ? 0 : 1;
            $statement = $pdo->prepare("UPDATE tbl_automation_rules SET is_active = ? WHERE rule_id = ? AND seller_id = ?");
            $statement->execute(array($new_status, $rule_id, $seller_id));
            header('location: dashboard-automation.php');
            exit;
        }
    }
}

// Delete rule (with nonce verification)
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $rule_id = intval($_GET['id']);
    if (!$csrf->verify_nonce_request('delete', $rule_id)) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        $statement = $pdo->prepare("DELETE FROM tbl_automation_rules WHERE rule_id = ? AND seller_id = ?");
        $statement->execute(array($rule_id, $seller_id));
        header('location: dashboard-automation.php');
        exit;
    }
}

// Get all automation rules
$statement = $pdo->prepare("SELECT * FROM tbl_automation_rules WHERE seller_id = ? ORDER BY created_at DESC");
$statement->execute(array($seller_id));
$rules = $statement->fetchAll(PDO::FETCH_ASSOC);

// Get options from constants
$metric_types = getMetricTypes();
$condition_types = getConditionTypes();
$action_types = getActionTypes();
?>

<section class="content-header">
    <h1>Automation Rules</h1>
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
                    <h3 class="box-title">Add New Automation Rule</h3>
                </div>
                <div class="box-body">
                    <form action="" method="POST">
                        <?php echo $csrf->get_token_field(); ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Rule Name *</label>
                                    <input type="text" name="rule_name" class="form-control" required maxlength="100">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Metric Type *</label>
                                    <select name="metric_type" class="form-control" required>
                                        <option value="">Select Metric</option>
                                        <?php foreach ($metric_types as $key => $label): ?>
                                            <option value="<?php echo htmlspecialchars($key); ?>"><?php echo htmlspecialchars($label); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Condition *</label>
                                    <select name="condition" class="form-control" required>
                                        <option value="">Select Condition</option>
                                        <?php foreach ($condition_types as $key => $label): ?>
                                            <option value="<?php echo htmlspecialchars($key); ?>"><?php echo htmlspecialchars($label); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Threshold Value *</label>
                                    <input type="number" step="0.01" name="threshold_value" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Action Type *</label>
                                    <select name="action_type" id="action_type" class="form-control" required>
                                        <option value="">Select Action</option>
                                        <?php foreach ($action_types as $key => $label): ?>
                                            <option value="<?php echo htmlspecialchars($key); ?>"><?php echo htmlspecialchars($label); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row" id="emailActionConfig" style="display: none;">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" name="action_email" class="form-control" placeholder="your@email.com">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Message</label>
                                    <input type="text" name="action_message" class="form-control" placeholder="Alert message" maxlength="255">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="is_active" value="1" checked> Active
                            </label>
                        </div>
                        
                        <button type="submit" name="form_add" class="btn btn-primary">Add Rule</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Automation Rules</h3>
                </div>
                <div class="box-body table-responsive">
                    <?php if (count($rules) > 0): ?>
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Rule Name</th>
                                    <th>Metric</th>
                                    <th>Condition</th>
                                    <th>Threshold</th>
                                    <th>Action</th>
                                    <th>Status</th>
                                    <th>Last Triggered</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rules as $rule): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($rule['rule_name']); ?></td>
                                        <td><?php echo htmlspecialchars(isset($metric_types[$rule['metric_type']]) ? $metric_types[$rule['metric_type']] : $rule['metric_type']); ?></td>
                                        <td><?php echo ucfirst(htmlspecialchars($rule['condition'])); ?></td>
                                        <td><?php echo htmlspecialchars($rule['threshold_value']); ?></td>
                                        <td><?php echo ucfirst(str_replace('_', ' ', htmlspecialchars($rule['action_type']))); ?></td>
                                        <td>
                                            <span class="label label-<?php echo $rule['is_active'] ? 'success' : 'default'; ?>">
                                                <?php echo $rule['is_active'] ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo $rule['last_triggered_at'] ? date('M d, Y H:i', strtotime($rule['last_triggered_at'])) : 'Never'; ?>
                                        </td>
                                        <td>
                                            <a href="<?php echo $csrf->nonce_url('?toggle=1&id=' . $rule['rule_id'], 'toggle', $rule['rule_id']); ?>" class="btn btn-xs btn-default">
                                                <?php echo $rule['is_active'] ? 'Deactivate' : 'Activate'; ?>
                                            </a>
                                            <a href="<?php echo $csrf->nonce_url('?delete=1&id=' . $rule['rule_id'], 'delete', $rule['rule_id']); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Are you sure you want to delete this rule?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-center text-muted">No automation rules found. Create one above to get started.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('action_type').addEventListener('change', function() {
    document.getElementById('emailActionConfig').style.display = 
        this.value === 'email' ? 'block' : 'none';
});
</script>

<?php require_once('footer.php'); ?>
