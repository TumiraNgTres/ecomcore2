<?php require_once('header.php'); ?>

<?php
/**
 * Admin Fulfillment Monitor
 * Overview of all orders by fulfillment status with seller performance metrics
 */

$error_message = '';
$success_message = '';

// Get fulfillment statistics
$stmt = $pdo->prepare("SELECT 
    COALESCE(tp.fulfillment_status, 'pending') as status,
    COUNT(*) as count
FROM tbl_payment tp
WHERE tp.payment_status = 'Completed'
GROUP BY COALESCE(tp.fulfillment_status, 'pending')");
$stmt->execute();
$status_counts = [];
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $status_counts[$row['status']] = $row['count'];
}

// Get late shipment count
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM tbl_payment WHERE is_late_shipment = 1 AND payment_status = 'Completed'");
$stmt->execute();
$late_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Get pending auto-cancellation count (orders past deadline)
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM tbl_payment 
                       WHERE payment_status = 'Completed' 
                       AND (fulfillment_status IS NULL OR fulfillment_status IN ('pending', 'processing', 'packed'))
                       AND ship_by_date IS NOT NULL 
                       AND ship_by_date < NOW()");
$stmt->execute();
$pending_cancel_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Get seller performance metrics
$stmt = $pdo->prepare("SELECT 
    ts.seller_id,
    ts.seller_name,
    COUNT(DISTINCT tp.id) as total_orders,
    SUM(CASE WHEN tp.fulfillment_status = 'shipped' OR tp.fulfillment_status = 'delivered' THEN 1 ELSE 0 END) as shipped_orders,
    SUM(CASE WHEN tp.is_late_shipment = 1 THEN 1 ELSE 0 END) as late_orders
FROM tbl_seller ts
LEFT JOIN tbl_product tpr ON ts.seller_id = tpr.seller_id
LEFT JOIN tbl_order tor ON tpr.p_id = tor.product_id
LEFT JOIN tbl_payment tp ON tor.payment_id = tp.payment_id AND tp.payment_status = 'Completed'
WHERE ts.seller_status = 1
GROUP BY ts.seller_id, ts.seller_name
HAVING total_orders > 0
ORDER BY total_orders DESC
LIMIT 20");
$stmt->execute();
$seller_metrics = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get recent orders with fulfillment issues
$stmt = $pdo->prepare("SELECT tp.*, 
                              GROUP_CONCAT(DISTINCT ts.seller_name SEPARATOR ', ') as seller_names,
                              GROUP_CONCAT(DISTINCT tor.product_name SEPARATOR ', ') as products,
                              sc.channel_name as shipping_channel_name,
                              DATEDIFF(NOW(), tp.ship_by_date) as days_overdue
                       FROM tbl_payment tp
                       LEFT JOIN tbl_order tor ON tp.payment_id = tor.payment_id
                       LEFT JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                       LEFT JOIN tbl_seller ts ON tpr.seller_id = ts.seller_id
                       LEFT JOIN tbl_shipping_channels sc ON tp.shipping_channel_id = sc.channel_id
                       WHERE tp.payment_status = 'Completed'
                       AND (tp.fulfillment_status IS NULL OR tp.fulfillment_status IN ('pending', 'processing', 'packed'))
                       GROUP BY tp.id
                       ORDER BY tp.payment_date ASC
                       LIMIT 50");
$stmt->execute();
$pending_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Filter tabs
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
?>

<style>
.fulfillment-stats {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}
.stat-card {
    background: #fff;
    border-radius: 8px;
    padding: 20px;
    flex: 1;
    min-width: 150px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    text-align: center;
    border-left: 4px solid #ddd;
}
.stat-card h3 {
    margin: 0 0 5px 0;
    font-size: 32px;
    font-weight: 700;
}
.stat-card p {
    margin: 0;
    color: #666;
    font-size: 13px;
}
.stat-pending { border-left-color: #f0ad4e; }
.stat-pending h3 { color: #f0ad4e; }
.stat-processing { border-left-color: #5bc0de; }
.stat-processing h3 { color: #5bc0de; }
.stat-packed { border-left-color: #337ab7; }
.stat-packed h3 { color: #337ab7; }
.stat-shipped { border-left-color: #5cb85c; }
.stat-shipped h3 { color: #5cb85c; }
.stat-late { border-left-color: #d9534f; }
.stat-late h3 { color: #d9534f; }

.performance-table th {
    background: #f8f9fa;
}
.performance-bar {
    background: #e9ecef;
    border-radius: 4px;
    height: 20px;
    overflow: hidden;
}
.performance-bar-fill {
    height: 100%;
    border-radius: 4px;
    transition: width 0.3s ease;
}
.performance-good { background: #28a745; }
.performance-warning { background: #ffc107; }
.performance-bad { background: #dc3545; }

.overdue-badge {
    background: #dc3545;
    color: #fff;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 11px;
}
.pending-badge {
    background: #ffc107;
    color: #333;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 11px;
}
</style>

<section class="content-header">
    <div class="content-header-left">
        <h1>Fulfillment Monitor</h1>
    </div>
    <div class="content-header-right">
        <a href="order.php" class="btn btn-primary btn-sm"><i class="fa fa-list"></i> All Orders</a>
    </div>
</section>

<section class="content">
    <?php if($error_message): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>
    <?php if($success_message): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
    <?php endif; ?>

    <!-- Stats Overview -->
    <div class="fulfillment-stats">
        <div class="stat-card stat-pending">
            <h3><?php echo $status_counts['pending'] ?? 0; ?></h3>
            <p>Pending Fulfillment</p>
        </div>
        <div class="stat-card stat-processing">
            <h3><?php echo $status_counts['processing'] ?? 0; ?></h3>
            <p>Processing</p>
        </div>
        <div class="stat-card stat-packed">
            <h3><?php echo $status_counts['packed'] ?? 0; ?></h3>
            <p>Packed & Ready</p>
        </div>
        <div class="stat-card stat-shipped">
            <h3><?php echo $status_counts['shipped'] ?? 0; ?></h3>
            <p>Shipped</p>
        </div>
        <div class="stat-card stat-late">
            <h3><?php echo $late_count; ?></h3>
            <p>Late Shipments</p>
        </div>
    </div>

    <?php if($pending_cancel_count > 0): ?>
    <div class="alert alert-warning">
        <strong><i class="fa fa-exclamation-triangle"></i> Attention:</strong> 
        <?php echo $pending_cancel_count; ?> order(s) have passed their shipping deadline and may be subject to auto-cancellation.
    </div>
    <?php endif; ?>

    <div class="row">
        <!-- Seller Performance -->
        <div class="col-md-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-bar-chart"></i> Seller Performance</h3>
                </div>
                <div class="box-body">
                    <?php if(empty($seller_metrics)): ?>
                        <p class="text-muted text-center">No seller order data available.</p>
                    <?php else: ?>
                        <table class="table table-striped performance-table">
                            <thead>
                                <tr>
                                    <th>Seller</th>
                                    <th>Orders</th>
                                    <th>On-Time Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($seller_metrics as $seller): 
                                    $on_time_rate = $seller['total_orders'] > 0 
                                        ? (($seller['total_orders'] - $seller['late_orders']) / $seller['total_orders']) * 100 
                                        : 0;
                                    $rate_class = $on_time_rate >= 90 ? 'performance-good' : ($on_time_rate >= 70 ? 'performance-warning' : 'performance-bad');
                                ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($seller['seller_name']); ?></strong>
                                        <br><small class="text-muted">ID: <?php echo $seller['seller_id']; ?></small>
                                    </td>
                                    <td>
                                        <?php echo $seller['total_orders']; ?>
                                        <?php if($seller['late_orders'] > 0): ?>
                                            <br><small class="text-danger"><?php echo $seller['late_orders']; ?> late</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="performance-bar">
                                            <div class="performance-bar-fill <?php echo $rate_class; ?>" style="width: <?php echo $on_time_rate; ?>%"></div>
                                        </div>
                                        <small><?php echo number_format($on_time_rate, 1); ?>%</small>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="col-md-6">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-info-circle"></i> Fulfillment Overview</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-xs-6">
                            <h4>Total Completed Orders</h4>
                            <p class="text-muted">With payment confirmed</p>
                        </div>
                        <div class="col-xs-6 text-right">
                            <h2><?php echo array_sum($status_counts); ?></h2>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-xs-6">
                            <h4>Awaiting Shipment</h4>
                            <p class="text-muted">pending + processing + packed</p>
                        </div>
                        <div class="col-xs-6 text-right">
                            <h2 class="text-warning">
                                <?php echo ($status_counts['pending'] ?? 0) + ($status_counts['processing'] ?? 0) + ($status_counts['packed'] ?? 0); ?>
                            </h2>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-xs-6">
                            <h4>Successfully Shipped</h4>
                            <p class="text-muted">shipped + delivered</p>
                        </div>
                        <div class="col-xs-6 text-right">
                            <h2 class="text-success">
                                <?php echo ($status_counts['shipped'] ?? 0) + ($status_counts['delivered'] ?? 0); ?>
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Orders Table -->
    <div class="box box-warning">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-clock-o"></i> Orders Pending Fulfillment</h3>
            <span class="badge bg-yellow"><?php echo count($pending_orders); ?> orders</span>
        </div>
        <div class="box-body table-responsive">
            <?php if(empty($pending_orders)): ?>
                <div class="alert alert-success text-center">
                    <h4><i class="fa fa-check-circle"></i> All Caught Up!</h4>
                    <p>No orders are currently pending fulfillment.</p>
                </div>
            <?php else: ?>
                <table class="table table-striped table-hover" id="pending-orders-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Products</th>
                            <th>Seller</th>
                            <th>Status</th>
                            <th>Order Date</th>
                            <th>Deadline</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($pending_orders as $order): 
                            $status = $order['fulfillment_status'] ?? 'pending';
                            $is_overdue = $order['ship_by_date'] && strtotime($order['ship_by_date']) < time();
                        ?>
                        <tr class="<?php echo $is_overdue ? 'danger' : ''; ?>">
                            <td>
                                <strong><?php echo htmlspecialchars($order['payment_id']); ?></strong>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($order['customer_name']); ?>
                                <br><small class="text-muted"><?php echo htmlspecialchars($order['customer_email']); ?></small>
                            </td>
                            <td>
                                <?php echo htmlspecialchars(substr($order['products'] ?? '', 0, 40)); ?>
                                <?php if(strlen($order['products'] ?? '') > 40): ?>...<?php endif; ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($order['seller_names'] ?? 'N/A'); ?>
                            </td>
                            <td>
                                <span class="label label-<?php 
                                    echo $status == 'packed' ? 'primary' : ($status == 'processing' ? 'info' : 'warning'); 
                                ?>">
                                    <?php echo ucfirst($status); ?>
                                </span>
                                <?php if($order['is_late_shipment']): ?>
                                    <span class="label label-danger">LATE</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php echo date('M d, Y', strtotime($order['payment_date'])); ?>
                                <br><small class="text-muted"><?php echo date('g:i A', strtotime($order['payment_date'])); ?></small>
                            </td>
                            <td>
                                <?php if($order['ship_by_date']): ?>
                                    <?php echo date('M d, Y', strtotime($order['ship_by_date'])); ?>
                                    <?php if($is_overdue): ?>
                                        <br><span class="overdue-badge"><?php echo $order['days_overdue']; ?> days overdue</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">Not set</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="order.php?search=<?php echo urlencode($order['payment_id']); ?>" class="btn btn-xs btn-default">
                                    <i class="fa fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    $('#pending-orders-table').DataTable({
        "order": [[6, "asc"]], // Sort by deadline
        "pageLength": 25
    });
});
</script>

<?php require_once('footer.php'); ?>
