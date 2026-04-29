<?php require_once('header.php'); ?>

<?php
$seller_id = $_SESSION['seller']['seller_id'];

$error_message = '';
$success_message = '';

// Get seller's shipping settings
$stmt = $pdo->prepare("SELECT * FROM tbl_seller_shipping_settings WHERE seller_id = ?");
$stmt->execute([$seller_id]);
$shipping_settings = $stmt->fetch(PDO::FETCH_ASSOC);

// Default DTS if no settings exist
$default_dts = $shipping_settings ? $shipping_settings['days_to_ship'] : 3;

// Get shipping channels
$stmt = $pdo->prepare("SELECT sc.*, ssc.is_enabled, ssc.priority 
                       FROM tbl_shipping_channels sc 
                       LEFT JOIN tbl_seller_shipping_channels ssc ON sc.channel_id = ssc.channel_id AND ssc.seller_id = ?
                       WHERE sc.is_active = 1
                       ORDER BY COALESCE(ssc.priority, 999), sc.channel_name");
$stmt->execute([$seller_id]);
$shipping_channels = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get pending orders that need fulfillment
$stmt = $pdo->prepare("SELECT DISTINCT tp.*, 
                              GROUP_CONCAT(DISTINCT tor.product_name SEPARATOR ', ') as products,
                              COUNT(DISTINCT tor.id) as item_count,
                              SUM(tor.quantity) as total_quantity,
                              TIMESTAMPDIFF(HOUR, tp.payment_date, NOW()) as hours_since_order,
                              DATEDIFF(COALESCE(tp.ship_by_date, DATE_ADD(tp.payment_date, INTERVAL ? DAY)), NOW()) as days_until_deadline,
                              sc.channel_name as shipping_channel_name,
                              sc.channel_tracking_url
                       FROM tbl_payment tp
                       JOIN tbl_order tor ON tp.payment_id = tor.payment_id
                       JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                       LEFT JOIN tbl_shipping_channels sc ON tp.shipping_channel_id = sc.channel_id
                       WHERE tpr.seller_id = ? 
                       AND tp.payment_status = 'Completed'
                       AND (tp.fulfillment_status IS NULL OR tp.fulfillment_status IN ('pending', 'processing', 'packed'))
                       GROUP BY tp.id
                       ORDER BY tp.payment_date ASC");
$stmt->execute([$default_dts, $seller_id]);
$pending_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get recently shipped orders
$stmt = $pdo->prepare("SELECT DISTINCT tp.*, 
                              GROUP_CONCAT(DISTINCT tor.product_name SEPARATOR ', ') as products,
                              sc.channel_name as shipping_channel_name,
                              sc.channel_tracking_url
                       FROM tbl_payment tp
                       JOIN tbl_order tor ON tp.payment_id = tor.payment_id
                       JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                       LEFT JOIN tbl_shipping_channels sc ON tp.shipping_channel_id = sc.channel_id
                       WHERE tpr.seller_id = ? 
                       AND tp.fulfillment_status IN ('shipped', 'in_transit', 'out_for_delivery')
                       GROUP BY tp.id
                       ORDER BY tp.payment_date DESC
                       LIMIT 10");
$stmt->execute([$seller_id]);
$shipped_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count orders by status - using subquery to get distinct payment IDs first
$stmt = $pdo->prepare("SELECT 
    SUM(CASE WHEN tp.fulfillment_status IS NULL OR tp.fulfillment_status = 'pending' THEN 1 ELSE 0 END) as pending_count,
    SUM(CASE WHEN tp.fulfillment_status = 'processing' THEN 1 ELSE 0 END) as processing_count,
    SUM(CASE WHEN tp.fulfillment_status = 'packed' THEN 1 ELSE 0 END) as packed_count,
    SUM(CASE WHEN tp.fulfillment_status = 'shipped' THEN 1 ELSE 0 END) as shipped_count,
    SUM(CASE WHEN tp.is_late_shipment = 1 THEN 1 ELSE 0 END) as late_count
FROM tbl_payment tp
WHERE tp.payment_status = 'Completed'
AND tp.id IN (
    SELECT DISTINCT tp2.id FROM tbl_payment tp2
    JOIN tbl_order tor ON tp2.payment_id = tor.payment_id
    JOIN tbl_product tpr ON tor.product_id = tpr.p_id
    WHERE tpr.seller_id = ?
)");
$stmt->execute([$seller_id]);
$status_counts = $stmt->fetch(PDO::FETCH_ASSOC);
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
    padding: 15px 20px;
    flex: 1;
    min-width: 140px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    text-align: center;
}
.stat-card h3 {
    margin: 0 0 5px 0;
    font-size: 28px;
    font-weight: 700;
}
.stat-card p {
    margin: 0;
    color: #666;
    font-size: 13px;
}
.stat-pending h3 { color: #f0ad4e; }
.stat-processing h3 { color: #5bc0de; }
.stat-packed h3 { color: #337ab7; }
.stat-shipped h3 { color: #5cb85c; }
.stat-late h3 { color: #d9534f; }

.guide-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
    padding: 25px;
    color: #fff;
    margin-bottom: 25px;
}
.guide-section h3 {
    margin-top: 0;
    font-size: 20px;
}
.guide-steps {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    margin-top: 20px;
}
.guide-step {
    background: rgba(255,255,255,0.15);
    border-radius: 8px;
    padding: 15px;
    flex: 1;
    min-width: 200px;
}
.guide-step h4 {
    margin: 0 0 8px 0;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.guide-step h4 .step-num {
    background: #fff;
    color: #764ba2;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
}
.guide-step p {
    margin: 0;
    font-size: 13px;
    opacity: 0.9;
}

.order-card {
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    margin-bottom: 15px;
    overflow: hidden;
}
.order-card-header {
    background: #f8f9fa;
    padding: 12px 15px;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}
.order-card-body {
    padding: 15px;
}
.order-products {
    color: #333;
    font-size: 14px;
    margin-bottom: 10px;
}
.deadline-warning {
    background: #fff3cd;
    color: #856404;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 12px;
}
.deadline-danger {
    background: #f8d7da;
    color: #721c24;
}
.deadline-safe {
    background: #d4edda;
    color: #155724;
}
.status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}
.status-pending { background: #fff3cd; color: #856404; }
.status-processing { background: #cce5ff; color: #004085; }
.status-packed { background: #d1ecf1; color: #0c5460; }
.status-shipped { background: #d4edda; color: #155724; }
.status-late { background: #f8d7da; color: #721c24; }

.fulfillment-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 10px;
}
.awb-input-group {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}
.awb-input-group input {
    width: 200px;
}
.awb-input-group select {
    width: 180px;
}

/* Filter bar */
.fulfillment-filter-bar {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 14px 18px;
    margin-bottom: 18px;
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    align-items: center;
}
.fulfillment-filter-bar label {
    font-size: 12px;
    color: #666;
    margin: 0 0 3px 0;
    display: block;
}
.fulfillment-filter-bar .filter-group {
    display: flex;
    flex-direction: column;
    min-width: 160px;
}
.fulfillment-filter-bar .filter-group.search-group {
    flex: 1;
    min-width: 220px;
}
.fulfillment-filter-bar .filter-group .input-with-icon {
    position: relative;
}
.fulfillment-filter-bar .filter-group .input-with-icon i {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #aaa;
}
.fulfillment-filter-bar .filter-group .input-with-icon input {
    padding-left: 30px;
}
.filter-no-results {
    display: none;
    text-align: center;
    padding: 30px;
    color: #999;
}
.filter-result-count {
    font-size: 12px;
    color: #888;
    margin-left: auto;
    align-self: flex-end;
    padding-bottom: 4px;
}
</style>

<section class="content-header">
    <div class="content-header-left">
        <h1>Fulfillment Management</h1>
    </div>
    <div class="content-header-right">
        <a href="shipping-settings.php" class="btn btn-success btn-sm"><i class="fa fa-cog"></i> Shipping Settings</a>
        <a href="shipping-channels.php" class="btn btn-success btn-sm"><i class="fa fa-truck"></i> Shipping Channels</a>
    </div>
</section>

<section class="content">
    <?php if($error_message): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>
    <?php if($success_message): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
    <?php endif; ?>

    <!-- Fulfillment Guide -->
    <div class="guide-section">
        <h3><i class="fa fa-book"></i> Fulfilling Your First Order</h3>
        <p>Follow these steps to successfully fulfill customer orders:</p>
        <div class="guide-steps">
            <div class="guide-step">
                <h4><span class="step-num">1</span> Arrange Shipment</h4>
                <p>Review the order details and prepare items for shipping. Contact your courier if needed.</p>
            </div>
            <div class="guide-step">
                <h4><span class="step-num">2</span> Pack the Order</h4>
                <p>Securely pack items in appropriate packaging. Include invoice/packing slip if required.</p>
            </div>
            <div class="guide-step">
                <h4><span class="step-num">3</span> Label with AWB</h4>
                <p>Attach the Air Waybill (AWB) label from your courier on the package clearly.</p>
            </div>
            <div class="guide-step">
                <h4><span class="step-num">4</span> Ship via Courier</h4>
                <p>Hand over the package to your chosen logistics provider and enter the tracking number.</p>
            </div>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="fulfillment-stats">
        <div class="stat-card stat-pending">
            <h3><?php echo $status_counts['pending_count'] ?: 0; ?></h3>
            <p>Pending</p>
        </div>
        <div class="stat-card stat-processing">
            <h3><?php echo $status_counts['processing_count'] ?: 0; ?></h3>
            <p>Processing</p>
        </div>
        <div class="stat-card stat-packed">
            <h3><?php echo $status_counts['packed_count'] ?: 0; ?></h3>
            <p>Packed</p>
        </div>
        <div class="stat-card stat-shipped">
            <h3><?php echo $status_counts['shipped_count'] ?: 0; ?></h3>
            <p>Shipped</p>
        </div>
        <div class="stat-card stat-late">
            <h3><?php echo $status_counts['late_count'] ?: 0; ?></h3>
            <p>Late Shipments</p>
        </div>
    </div>

    <!-- Pending Orders -->
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-clock-o"></i> Orders Pending Fulfillment</h3>
            <span class="badge bg-yellow" id="pending-order-count"><?php echo count($pending_orders); ?> orders</span>
        </div>
        <div class="box-body">

        <?php if(!empty($pending_orders)): ?>
        <!-- Filter Bar -->
        <div class="fulfillment-filter-bar">
            <div class="filter-group search-group">
                <label><i class="fa fa-search"></i> Search</label>
                <div class="input-with-icon">
                    <i class="fa fa-search"></i>
                    <input type="text" id="filter-search" class="form-control input-sm" placeholder="Order ID or customer name...">
                </div>
            </div>
            <div class="filter-group">
                <label>Status</label>
                <select id="filter-status" class="form-control input-sm">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="packed">Packed</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Deadline</label>
                <select id="filter-deadline" class="form-control input-sm">
                    <option value="">All</option>
                    <option value="overdue">Overdue</option>
                    <option value="today">Ship Today</option>
                    <option value="urgent">1 Day Left</option>
                    <option value="safe">2+ Days Left</option>
                </select>
            </div>
            <button type="button" id="filter-reset" class="btn btn-default btn-sm" style="align-self:flex-end;">
                <i class="fa fa-times"></i> Reset
            </button>
            <span class="filter-result-count" id="filter-result-count"></span>
        </div>
        <div id="filter-no-results" class="filter-no-results">
            <i class="fa fa-search fa-2x"></i>
            <p style="margin-top:10px;">No orders match the selected filters.</p>
        </div>
        <?php endif; ?>
            <?php if(empty($pending_orders)): ?>
                <div class="alert alert-info text-center">
                    <h4><i class="fa fa-check-circle"></i> All Caught Up!</h4>
                    <p>No pending orders require fulfillment at this time.</p>
                </div>
            <?php else: ?>
                <?php foreach($pending_orders as $order): 
                    $status = $order['fulfillment_status'] ?: 'pending';
                    $days_left = $order['days_until_deadline'];
                    $deadline_class = 'deadline-safe';
                    if($days_left <= 0) {
                        $deadline_class = 'deadline-danger';
                    } elseif($days_left <= 1) {
                        $deadline_class = 'deadline-warning';
                    }
                ?>
                <div class="order-card" id="order-<?php echo $order['id']; ?>"
                     data-status="<?php echo $status; ?>"
                     data-days-left="<?php echo (int)$days_left; ?>"
                     data-search="<?php echo strtolower(htmlspecialchars($order['payment_id'] . ' ' . $order['customer_name'])); ?>">
                    <div class="order-card-header">
                        <div>
                            <strong>Order #<?php echo htmlspecialchars($order['payment_id']); ?></strong>
                            <span class="status-badge status-<?php echo $status; ?>"><?php echo ucfirst($status); ?></span>
                            <?php if($order['is_late_shipment']): ?>
                                <span class="status-badge status-late">LATE</span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <span class="<?php echo $deadline_class; ?>">
                                <?php if($days_left < 0): ?>
                                    ⚠️ Overdue by <?php echo abs($days_left); ?> day(s)
                                <?php elseif($days_left == 0): ?>
                                    ⚠️ Ship TODAY!
                                <?php else: ?>
                                    📦 Ship within <?php echo $days_left; ?> day(s)
                                <?php endif; ?>
                            </span>
                        </div>
                        <div>
                            <small class="text-muted">Ordered: <?php echo date('M d, Y g:i A', strtotime($order['payment_date'])); ?></small>
                        </div>
                    </div>
                    <div class="order-card-body">
                        <div class="order-products">
                            <strong>Items:</strong> <?php echo htmlspecialchars($order['products']); ?>
                            <span class="text-muted">(<?php echo $order['item_count']; ?> items, qty: <?php echo $order['total_quantity']; ?>)</span>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                                <p><strong>Address:</strong> <?php echo htmlspecialchars($order['shipping_address'] ?? 'N/A'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Amount:</strong> ₱<?php echo number_format($order['paid_amount'], 2); ?></p>
                                <?php if($order['awb_number']): ?>
                                    <p><strong>AWB:</strong> <?php echo htmlspecialchars($order['awb_number']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <form class="fulfillment-form" data-order-id="<?php echo $order['id']; ?>" data-payment-id="<?php echo $order['payment_id']; ?>">
                            <?php echo $csrf->get_token_field(); ?>
                            <div class="fulfillment-actions">
                                <?php if($status == 'pending'): ?>
                                    <button type="button" class="btn btn-info btn-sm btn-process" data-action="processing">
                                        <i class="fa fa-cogs"></i> Start Processing
                                    </button>
                                <?php endif; ?>
                                
                                <?php if($status == 'pending' || $status == 'processing'): ?>
                                    <button type="button" class="btn btn-primary btn-sm btn-process" data-action="packed">
                                        <i class="fa fa-archive"></i> Mark as Packed
                                    </button>
                                <?php endif; ?>
                                
                                <?php if($status == 'packed' || $status == 'processing'): ?>
                                    <div class="awb-input-group">
                                        <select name="shipping_channel" class="form-control input-sm" required>
                                            <option value="">Select Courier</option>
                                            <?php foreach($shipping_channels as $channel): ?>
                                                <?php if($channel['is_enabled'] || $channel['is_enabled'] === null): ?>
                                                <option value="<?php echo $channel['channel_id']; ?>" 
                                                    <?php echo ($order['shipping_channel_id'] == $channel['channel_id']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($channel['channel_name']); ?>
                                                </option>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </select>
                                        <input type="text" name="awb_number" class="form-control input-sm" 
                                               placeholder="Enter AWB/Tracking Number" 
                                               value="<?php echo htmlspecialchars($order['awb_number'] ?? ''); ?>" required>
                                        <button type="button" class="btn btn-success btn-sm btn-ship" data-action="shipped">
                                            <i class="fa fa-truck"></i> Ship Order
                                        </button>
                                    </div>
                                <?php endif; ?>
                                
                                <a href="order.php?id=<?php echo $order['id']; ?>" class="btn btn-default btn-sm">
                                    <i class="fa fa-eye"></i> View Details
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recently Shipped Orders -->
    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-truck"></i> Recently Shipped</h3>
        </div>
        <div class="box-body">
            <?php if(empty($shipped_orders)): ?>
                <p class="text-muted text-center">No recently shipped orders.</p>
            <?php else: ?>
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Products</th>
                            <th>Courier</th>
                            <th>AWB/Tracking</th>
                            <th>Shipped Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($shipped_orders as $order): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['payment_id']); ?></td>
                            <td><?php echo htmlspecialchars(substr($order['products'], 0, 50)); ?>...</td>
                            <td><?php echo htmlspecialchars($order['shipping_channel_name'] ?? 'N/A'); ?></td>
                            <td>
                                <?php if($order['awb_number']): ?>
                                    <code><?php echo htmlspecialchars($order['awb_number']); ?></code>
                                    <?php if($order['channel_tracking_url']): ?>
                                        <a href="<?php echo str_replace('{tracking_number}', urlencode($order['awb_number']), $order['channel_tracking_url']); ?>" 
                                           target="_blank" class="btn btn-xs btn-link"><i class="fa fa-external-link"></i></a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($order['payment_date'])); ?></td>
                            <td><span class="status-badge status-shipped"><?php echo ucfirst($order['fulfillment_status']); ?></span></td>
                            <td>
                                <a href="order.php?id=<?php echo $order['id']; ?>" class="btn btn-xs btn-default">View</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Shipping Tips -->
    <div class="box box-info">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-lightbulb-o"></i> Shipping Tips</h3>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-4">
                    <h4><i class="fa fa-clock-o text-warning"></i> Days To Ship (DTS)</h4>
                    <p>Your current DTS is <strong><?php echo $default_dts; ?> days</strong>. Ship orders before the deadline to maintain good seller ratings.</p>
                </div>
                <div class="col-md-4">
                    <h4><i class="fa fa-ban text-danger"></i> Auto Cancellation</h4>
                    <p>Orders not shipped within the deadline may be automatically cancelled. Check your <a href="shipping-settings.php">shipping settings</a>.</p>
                </div>
                <div class="col-md-4">
                    <h4><i class="fa fa-star text-success"></i> Best Practices</h4>
                    <p>Pack items securely, use appropriate box sizes, and always double-check the shipping address before sending.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Use a robust way to wait for jQuery
function initializeFulfillmentActions() {
    if (typeof jQuery === 'undefined') {
        setTimeout(initializeFulfillmentActions, 50);
        return;
    }

    $(document).ready(function() {
        console.log('Fulfillment actions initializing...');
        
        // Handle fulfillment status updates
        $(document).on('click', '.btn-process, .btn-ship', function(e) {
            e.preventDefault();
            
            var $btn = $(this);
            var $form = $btn.closest('.fulfillment-form');
            var action = $btn.data('action');
            var orderId = $form.data('order-id');
            var paymentId = $form.data('payment-id');
            var csrfToken = $form.find('input[name="csrf_token"]').val();
            
            console.log('Fulfillment action clicked:', action, 'Order ID:', orderId);
            
            var data = {
                order_id: orderId,
                payment_id: paymentId,
                action: action,
                csrf_token: csrfToken
            };
            
            // Add AWB and channel for ship action
            if(action === 'shipped') {
                var awb = $form.find('input[name="awb_number"]').val();
                var channel = $form.find('select[name="shipping_channel"]').val();
                
                if(!awb || !channel) {
                    alert('Please select a courier and enter the AWB/Tracking number.');
                    return;
                }
                
                data.awb_number = awb;
                data.shipping_channel = channel;
            }
            
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');
            
            $.ajax({
                url: 'fulfillment-process.php',
                type: 'POST',
                data: data,
                dataType: 'json',
                success: function(response) {
                    console.log('Fulfillment response:', response);
                    if(response.success) {
                        // Reload the page to show updated status
                        location.reload();
                    } else {
                        alert(response.message || 'An error occurred. Please try again.');
                        $btn.prop('disabled', false).html($btn.data('original-text'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Fulfillment AJAX error:', status, error);
                    console.log('Response Text:', xhr.responseText);
                    alert('An error occurred. Please try again.');
                    $btn.prop('disabled', false).html($btn.data('original-text'));
                }
            });
        });
        
        // Store original button text
        $('.btn-process, .btn-ship').each(function() {
            if (!$(this).data('original-text')) {
                $(this).data('original-text', $(this).html());
            }
        });
        
        console.log('Fulfillment actions initialized.');

        // ── Filter Logic ─────────────────────────────────────────────
        var $cards = $('.order-card');
        var totalOrders = $cards.length;

        function applyFilters() {
            var search   = ($('#filter-search').val() || '').toLowerCase().trim();
            var status   = $('#filter-status').val();
            var deadline = $('#filter-deadline').val();
            var visible  = 0;

            $cards.each(function() {
                var $card     = $(this);
                var cardSearch = $card.data('search') || '';
                var cardStatus = $card.data('status') || '';
                var daysLeft   = parseInt($card.data('days-left'), 10);

                var matchSearch = !search || cardSearch.indexOf(search) !== -1;
                var matchStatus = !status || cardStatus === status;
                var matchDeadline = true;
                if (deadline === 'overdue') {
                    matchDeadline = daysLeft < 0;
                } else if (deadline === 'today') {
                    matchDeadline = daysLeft === 0;
                } else if (deadline === 'urgent') {
                    matchDeadline = daysLeft === 1;
                } else if (deadline === 'safe') {
                    matchDeadline = daysLeft >= 2;
                }

                if (matchSearch && matchStatus && matchDeadline) {
                    $card.show();
                    visible++;
                } else {
                    $card.hide();
                }
            });

            var isFiltered = search || status || deadline;
            if (visible === 0 && totalOrders > 0) {
                $('#filter-no-results').show();
            } else {
                $('#filter-no-results').hide();
            }

            if (isFiltered) {
                $('#filter-result-count').text('Showing ' + visible + ' of ' + totalOrders + ' orders');
            } else {
                $('#filter-result-count').text('');
            }
        }

        $('#filter-search').on('input', applyFilters);
        $('#filter-status, #filter-deadline').on('change', applyFilters);
        $('#filter-reset').on('click', function() {
            $('#filter-search').val('');
            $('#filter-status').val('');
            $('#filter-deadline').val('');
            applyFilters();
        });
    });
}

// Start initialization
initializeFulfillmentActions();
</script>

<?php require_once('footer.php'); ?>
