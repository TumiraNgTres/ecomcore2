<?php require_once('header.php'); ?>

<?php
$seller_id = $_SESSION['seller']['seller_id'];

$error_message = '';
$success_message = '';

// Add new automation rule
if (isset($_POST['form_add'])) {
    $valid = 1;
    
    if (empty($_POST['rule_name'])) {
        $valid = 0;
        $error_message .= 'Rule name is required.<br>';
    }
    if (empty($_POST['metric_type'])) {
        $valid = 0;
        $error_message .= 'Metric type is required.<br>';
    }
    if (empty($_POST['condition'])) {
        $valid = 0;
        $error_message .= 'Condition is required.<br>';
    }
    if (empty($_POST['threshold_value'])) {
        $valid = 0;
        $error_message .= 'Threshold value is required.<br>';
    }
    if (empty($_POST['action_type'])) {
        $valid = 0;
        $error_message .= 'Action type is required.<br>';
    }
    
    if ($valid == 1) {
        $action_config = json_encode(array(
            'email' => isset($_POST['action_email']) ? $_POST['action_email'] : '',
            'message' => isset($_POST['action_message']) ? $_POST['action_message'] : ''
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
            $_POST['threshold_value'],
            $_POST['action_type'],
            $action_config,
            isset($_POST['is_active']) ? 1 : 0
        ));
        
        $success_message = 'Automation rule added successfully!';
    }
}

// Update rule status
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $statement = $pdo->prepare("SELECT is_active FROM tbl_automation_rules WHERE rule_id = ? AND seller_id = ?");
    $statement->execute(array($_GET['id'], $seller_id));
    $rule = $statement->fetch(PDO::FETCH_ASSOC);
    
    if ($rule) {
        $new_status = $rule['is_active'] ? 0 : 1;
        $statement = $pdo->prepare("UPDATE tbl_automation_rules SET is_active = ? WHERE rule_id = ? AND seller_id = ?");
        $statement->execute(array($new_status, $_GET['id'], $seller_id));
        header('location: dashboard-automation.php');
        exit;
    }
}

// Delete rule
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $statement = $pdo->prepare("DELETE FROM tbl_automation_rules WHERE rule_id = ? AND seller_id = ?");
    $statement->execute(array($_GET['id'], $seller_id));
    header('location: dashboard-automation.php');
    exit;
}

// Get all automation rules
$statement = $pdo->prepare("SELECT * FROM tbl_automation_rules WHERE seller_id = ? ORDER BY created_at DESC");
$statement->execute(array($seller_id));
$rules = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="content-header">
    <h1>Automation Rules</h1>
</section>

<section class="content">
    <?php if($error_message != ''): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <?php if($success_message != ''): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Add New Automation Rule</h3>
                </div>
                <div class="box-body">
                    <form action="" method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Rule Name *</label>
                                    <input type="text" name="rule_name" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Metric Type *</label>
                                    <select name="metric_type" class="form-control" required>
                                        <option value="">Select Metric</option>
                                        <option value="CAC">Customer Acquisition Cost (CAC)</option>
                                        <option value="CLV">Customer Lifetime Value (CLV)</option>
                                        <option value="conversion_rate">Conversion Rate</option>
                                        <option value="churn_rate">Churn Rate</option>
                                        <option value="abandoned_cart_rate">Abandoned Cart Rate</option>
                                        <option value="order_completion_rate">Order Completion Rate</option>
                                        <option value="customer_retention_rate">Customer Retention Rate</option>
                                        <option value="refund_return_rate">Refund/Return Rate</option>
                                        <option value="csat">CSAT Score</option>
                                        <option value="nps">NPS Score</option>
                                        <option value="revenue">Revenue</option>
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
                                        <option value="above">Above</option>
                                        <option value="below">Below</option>
                                        <option value="equals">Equals</option>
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
                                    <select name="action_type" class="form-control" required>
                                        <option value="">Select Action</option>
                                        <option value="email">Send Email Alert</option>
                                        <option value="notification">Show Notification</option>
                                        <option value="tag_customer">Tag Customers</option>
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
                                    <input type="text" name="action_message" class="form-control" placeholder="Alert message">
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
                                        <td><?php echo htmlspecialchars($rule['metric_type']); ?></td>
                                        <td><?php echo ucfirst($rule['condition']); ?></td>
                                        <td><?php echo htmlspecialchars($rule['threshold_value']); ?></td>
                                        <td><?php echo ucfirst(str_replace('_', ' ', $rule['action_type'])); ?></td>
                                        <td>
                                            <span class="label label-<?php echo $rule['is_active'] ? 'success' : 'default'; ?>">
                                                <?php echo $rule['is_active'] ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo $rule['last_triggered_at'] ? date('M d, Y H:i', strtotime($rule['last_triggered_at'])) : 'Never'; ?>
                                        </td>
                                        <td>
                                            <a href="?toggle=1&id=<?php echo $rule['rule_id']; ?>" class="btn btn-xs btn-default">
                                                <?php echo $rule['is_active'] ? 'Deactivate' : 'Activate'; ?>
                                            </a>
                                            <a href="?delete=1&id=<?php echo $rule['rule_id']; ?>" class="btn btn-xs btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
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



<?php require_once('footer.php'); ?>

