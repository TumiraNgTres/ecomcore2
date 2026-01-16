<?php require_once('header.php'); ?>

<?php
$seller_id = $_SESSION['seller']['seller_id'];

$error_message = '';
$success_message = '';

// Add marketing cost
if (isset($_POST['form_add'])) {
    $valid = 1;
    
    if (empty($_POST['campaign_name'])) {
        $valid = 0;
        $error_message .= 'Campaign name is required.<br>';
    }
    if (empty($_POST['channel'])) {
        $valid = 0;
        $error_message .= 'Channel is required.<br>';
    }
    if (empty($_POST['amount']) || !is_numeric($_POST['amount'])) {
        $valid = 0;
        $error_message .= 'Valid amount is required.<br>';
    }
    if (empty($_POST['date'])) {
        $valid = 0;
        $error_message .= 'Date is required.<br>';
    }
    
    if ($valid == 1) {
        $statement = $pdo->prepare("
            INSERT INTO tbl_marketing_costs 
            (seller_id, campaign_name, channel, amount, date, conversions, source)
            VALUES (?, ?, ?, ?, ?, ?, 'manual')
        ");
        $statement->execute(array(
            $seller_id,
            $_POST['campaign_name'],
            $_POST['channel'],
            $_POST['amount'],
            $_POST['date'],
            isset($_POST['conversions']) ? intval($_POST['conversions']) : 0
        ));
        
        $success_message = 'Marketing cost added successfully!';
    }
}

// Delete cost
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $statement = $pdo->prepare("DELETE FROM tbl_marketing_costs WHERE cost_id = ? AND seller_id = ?");
    $statement->execute(array($_GET['id'], $seller_id));
    header('location: dashboard-marketing-costs.php');
    exit;
}

// Get date filter
$date_filter = isset($_GET['date_filter']) ? $_GET['date_filter'] : 'all';
$where_clause = "WHERE seller_id = ?";
$params = array($seller_id);

if ($date_filter == 'this_month') {
    $where_clause .= " AND date >= DATE_FORMAT(CURDATE(), '%Y-%m-01')";
} elseif ($date_filter == 'last_month') {
    $where_clause .= " AND date >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-01') AND date < DATE_FORMAT(CURDATE(), '%Y-%m-01')";
} elseif ($date_filter == 'this_year') {
    $where_clause .= " AND date >= DATE_FORMAT(CURDATE(), '%Y-01-01')";
}

// Get all marketing costs
$statement = $pdo->prepare("
    SELECT * FROM tbl_marketing_costs 
    " . $where_clause . "
    ORDER BY date DESC, created_at DESC
");
$statement->execute($params);
$costs = $statement->fetchAll(PDO::FETCH_ASSOC);

// Calculate totals
$total_costs = 0;
$total_conversions = 0;
foreach ($costs as $cost) {
    $total_costs += $cost['amount'];
    $total_conversions += $cost['conversions'];
}
?>

<section class="content-header">
    <h1>Marketing Costs</h1>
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
                    <h3 class="box-title">Add Marketing Cost</h3>
                </div>
                <div class="box-body">
                    <form action="" method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Campaign Name *</label>
                                    <input type="text" name="campaign_name" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Channel *</label>
                                    <select name="channel" class="form-control" required>
                                        <option value="">Select Channel</option>
                                        <option value="Facebook">Facebook</option>
                                        <option value="Google">Google Ads</option>
                                        <option value="Instagram">Instagram</option>
                                        <option value="Twitter">Twitter</option>
                                        <option value="YouTube">YouTube</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Amount (₱) *</label>
                                    <input type="number" step="0.01" name="amount" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Date *</label>
                                    <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Conversions</label>
                                    <input type="number" name="conversions" class="form-control" value="0">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" name="form_add" class="btn btn-primary">Add Cost</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-red"><i class="ionicons ion-cash"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Marketing Costs</span>
                    <span class="info-box-number">₱<?php echo number_format($total_costs, 2); ?></span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-green"><i class="ionicons ion-person-add"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Conversions</span>
                    <span class="info-box-number"><?php echo number_format($total_conversions); ?></span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-blue"><i class="ionicons ion-calculator"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Cost per Conversion</span>
                    <span class="info-box-number">₱<?php echo $total_conversions > 0 ? number_format($total_costs / $total_conversions, 2) : '0.00'; ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Marketing Costs</h3>
                    <div class="box-tools pull-right">
                        <div class="btn-group">
                            <a href="?date_filter=all" class="btn btn-sm btn-default <?php echo $date_filter == 'all' ? 'active' : ''; ?>">All</a>
                            <a href="?date_filter=this_month" class="btn btn-sm btn-default <?php echo $date_filter == 'this_month' ? 'active' : ''; ?>">This Month</a>
                            <a href="?date_filter=last_month" class="btn btn-sm btn-default <?php echo $date_filter == 'last_month' ? 'active' : ''; ?>">Last Month</a>
                            <a href="?date_filter=this_year" class="btn btn-sm btn-default <?php echo $date_filter == 'this_year' ? 'active' : ''; ?>">This Year</a>
                        </div>
                    </div>
                </div>
                <div class="box-body table-responsive">
                    <?php if (count($costs) > 0): ?>
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Campaign</th>
                                    <th>Channel</th>
                                    <th>Amount</th>
                                    <th>Conversions</th>
                                    <th>Source</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($costs as $cost): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($cost['date'])); ?></td>
                                        <td><?php echo htmlspecialchars($cost['campaign_name']); ?></td>
                                        <td><?php echo htmlspecialchars($cost['channel']); ?></td>
                                        <td>₱<?php echo number_format($cost['amount'], 2); ?></td>
                                        <td><?php echo $cost['conversions']; ?></td>
                                        <td>
                                            <span class="label label-<?php echo $cost['source'] == 'api' ? 'success' : 'info'; ?>">
                                                <?php echo ucfirst($cost['source']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="?delete=1&id=<?php echo $cost['cost_id']; ?>" class="btn btn-xs btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-center text-muted">No marketing costs found. Add one above to track your marketing expenses.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once('footer.php'); ?>

