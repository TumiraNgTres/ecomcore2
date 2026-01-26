<?php require_once('header.php'); ?>

<?php
// Get customer ID from URL
if(!isset($_GET['id'])) {
    header('location: customer.php');
    exit;
}

$cust_id = (int)$_GET['id'];

// Get customer data with country name
$statement = $pdo->prepare("SELECT c.*, co.country_name, 
                            co2.country_name as billing_country_name,
                            co3.country_name as shipping_country_name
                            FROM tbl_customer c 
                            LEFT JOIN tbl_country co ON c.cust_country = co.country_id 
                            LEFT JOIN tbl_country co2 ON c.cust_b_country = co2.country_id
                            LEFT JOIN tbl_country co3 ON c.cust_s_country = co3.country_id
                            WHERE c.cust_id = ?");
$statement->execute(array($cust_id));
$customer = $statement->fetch(PDO::FETCH_ASSOC);

if(!$customer) {
    header('location: customer.php');
    exit;
}

// Get order statistics
$statement = $pdo->prepare("SELECT 
                            COUNT(DISTINCT p.payment_id) as total_orders,
                            SUM(o.unit_price * o.quantity) as total_spent,
                            MAX(p.payment_date) as last_order_date
                            FROM tbl_payment p
                            JOIN tbl_order o ON p.payment_id = o.payment_id 
                            WHERE p.customer_id = ?");
$statement->execute(array($cust_id));
$orderStats = $statement->fetch(PDO::FETCH_ASSOC);

// Get order breakdown by status
$statement = $pdo->prepare("SELECT payment_status, COUNT(*) as count 
                            FROM tbl_payment 
                            WHERE customer_id = ? 
                            GROUP BY payment_status");
$statement->execute(array($cust_id));
$orderBreakdown = $statement->fetchAll(PDO::FETCH_ASSOC);

// Get recent orders
$statement = $pdo->prepare("SELECT p.*, 
                            (SELECT GROUP_CONCAT(product_name SEPARATOR ', ') FROM tbl_order WHERE payment_id = p.payment_id LIMIT 3) as products,
                            (SELECT SUM(unit_price * quantity) FROM tbl_order WHERE payment_id = p.payment_id) as order_total
                            FROM tbl_payment p 
                            WHERE p.customer_id = ? 
                            ORDER BY p.payment_date DESC 
                            LIMIT 10");
$statement->execute(array($cust_id));
$recentOrders = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
.customer-view-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.customer-view-header h1 {
    margin: 0;
}

.profile-overview {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
    padding: 25px;
    color: #fff;
    margin-bottom: 20px;
}

.profile-overview-content {
    display: flex;
    align-items: center;
}

.profile-avatar {
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    font-weight: bold;
    margin-right: 25px;
    border: 3px solid rgba(255,255,255,0.5);
}

.profile-details h2 {
    margin: 0 0 5px 0;
    font-size: 22px;
}

.profile-details p {
    margin: 3px 0;
    opacity: 0.9;
}

.profile-status-badge {
    display: inline-block;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    margin-top: 10px;
}

.profile-status-badge.active {
    background: rgba(46, 204, 113, 0.3);
    color: #2ecc71;
}

.profile-status-badge.inactive {
    background: rgba(231, 76, 60, 0.3);
    color: #e74c3c;
}

.stats-boxes {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
}

.stat-box {
    flex: 1;
    background: #fff;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.stat-box .value {
    font-size: 28px;
    font-weight: 700;
    color: #2c3e50;
}

.stat-box .label {
    font-size: 13px;
    color: #7f8c8d;
    margin-top: 5px;
}

.stat-box.highlight {
    background: linear-gradient(135deg, #11998e, #38ef7d);
    color: #fff;
}

.stat-box.highlight .value,
.stat-box.highlight .label {
    color: #fff;
}

.info-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    margin-bottom: 20px;
}

.info-card-header {
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
}

.info-card-header i {
    font-size: 18px;
    color: #667eea;
    margin-right: 10px;
}

.info-card-header h4 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #2c3e50;
}

.info-card-body {
    padding: 20px;
}

.info-row {
    display: flex;
    padding: 10px 0;
    border-bottom: 1px solid #f5f5f5;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    width: 40%;
    color: #7f8c8d;
    font-size: 13px;
}

.info-value {
    width: 60%;
    color: #2c3e50;
    font-weight: 500;
    font-size: 13px;
}

.order-table {
    width: 100%;
    border-collapse: collapse;
}

.order-table th {
    background: #f8f9fa;
    padding: 12px 15px;
    text-align: left;
    font-size: 12px;
    color: #7f8c8d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

.order-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #f5f5f5;
    font-size: 13px;
    color: #2c3e50;
}

.order-table tr:hover {
    background: #fafafa;
}

.order-status {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 15px;
    font-size: 11px;
    font-weight: 600;
}

.order-status.completed {
    background: #d4edda;
    color: #155724;
}

.order-status.pending {
    background: #fff3cd;
    color: #856404;
}

.order-status.cancelled {
    background: #f8d7da;
    color: #721c24;
}

.order-breakdown {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.breakdown-item {
    background: #f8f9fa;
    padding: 8px 15px;
    border-radius: 6px;
    font-size: 13px;
}

.breakdown-item strong {
    color: #667eea;
}

.no-data {
    text-align: center;
    padding: 30px;
    color: #95a5a6;
}

.no-data i {
    font-size: 40px;
    margin-bottom: 10px;
    display: block;
}
</style>

<section class="content-header">
    <div class="customer-view-header">
        <h1>Customer Details</h1>
        <div>
            <a href="customer-change-status.php?id=<?php echo $cust_id; ?>" class="btn btn-warning">
                <i class="fa fa-exchange"></i> Change Status
            </a>
            <a href="customer.php" class="btn btn-default">
                <i class="fa fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
</section>

<section class="content">
    <!-- Profile Overview -->
    <div class="profile-overview">
        <div class="profile-overview-content">
            <?php if(!empty($customer['cust_photo'])): ?>
            <img src="../assets/uploads/<?php echo htmlspecialchars($customer['cust_photo']); ?>" alt="Profile Photo" class="profile-avatar" style="object-fit: cover;">
            <?php else: ?>
            <div class="profile-avatar">
                <?php echo strtoupper(substr($customer['cust_name'], 0, 1)); ?>
            </div>
            <?php endif; ?>
            <div class="profile-details">
                <h2><?php echo htmlspecialchars($customer['cust_name']); ?></h2>
                <p><i class="fa fa-envelope"></i> <?php echo htmlspecialchars($customer['cust_email']); ?></p>
                <?php if(!empty($customer['cust_phone'])): ?>
                <p><i class="fa fa-phone"></i> <?php echo htmlspecialchars($customer['cust_phone']); ?></p>
                <?php endif; ?>
                <?php if(!empty($customer['country_name'])): ?>
                <p><i class="fa fa-map-marker"></i> <?php echo htmlspecialchars($customer['cust_city'] . ', ' . $customer['country_name']); ?></p>
                <?php endif; ?>
                <span class="profile-status-badge <?php echo $customer['cust_status'] == 1 ? 'active' : 'inactive'; ?>">
                    <?php echo $customer['cust_status'] == 1 ? 'Active Account' : 'Inactive Account'; ?>
                </span>
            </div>
        </div>
    </div>
    
    <!-- Statistics -->
    <div class="stats-boxes">
        <div class="stat-box">
            <div class="value"><?php echo (int)$orderStats['total_orders']; ?></div>
            <div class="label">Total Orders</div>
        </div>
        <div class="stat-box highlight">
            <div class="value">P<?php echo number_format((float)$orderStats['total_spent'], 2); ?></div>
            <div class="label">Total Spent</div>
        </div>
        <div class="stat-box">
            <div class="value"><?php echo $orderStats['last_order_date'] ? date('M d, Y', strtotime($orderStats['last_order_date'])) : 'N/A'; ?></div>
            <div class="label">Last Order</div>
        </div>
    </div>
    
    <!-- Order Breakdown -->
    <?php if(count($orderBreakdown) > 0): ?>
    <div class="info-card">
        <div class="info-card-header">
            <i class="fa fa-pie-chart"></i>
            <h4>Order Breakdown</h4>
        </div>
        <div class="info-card-body">
            <div class="order-breakdown">
                <?php foreach($orderBreakdown as $breakdown): ?>
                <div class="breakdown-item">
                    <?php echo htmlspecialchars($breakdown['payment_status']); ?>: <strong><?php echo $breakdown['count']; ?></strong>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="row">
        <!-- Personal Information -->
        <div class="col-md-6">
            <div class="info-card">
                <div class="info-card-header">
                    <i class="fa fa-user"></i>
                    <h4>Personal Information</h4>
                </div>
                <div class="info-card-body">
                    <div class="info-row">
                        <div class="info-label">Full Name</div>
                        <div class="info-value"><?php echo htmlspecialchars($customer['cust_name']); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Company Name</div>
                        <div class="info-value"><?php echo !empty($customer['cust_cname']) ? htmlspecialchars($customer['cust_cname']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Email Address</div>
                        <div class="info-value"><?php echo htmlspecialchars($customer['cust_email']); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Phone Number</div>
                        <div class="info-value"><?php echo !empty($customer['cust_phone']) ? htmlspecialchars($customer['cust_phone']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Address</div>
                        <div class="info-value"><?php echo !empty($customer['cust_address']) ? htmlspecialchars($customer['cust_address']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Country</div>
                        <div class="info-value"><?php echo !empty($customer['country_name']) ? htmlspecialchars($customer['country_name']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">City</div>
                        <div class="info-value"><?php echo !empty($customer['cust_city']) ? htmlspecialchars($customer['cust_city']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">State/Province</div>
                        <div class="info-value"><?php echo !empty($customer['cust_state']) ? htmlspecialchars($customer['cust_state']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">ZIP/Postal Code</div>
                        <div class="info-value"><?php echo !empty($customer['cust_zip']) ? htmlspecialchars($customer['cust_zip']) : '-'; ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Billing & Shipping Information -->
        <div class="col-md-6">
            <!-- Billing Address -->
            <div class="info-card">
                <div class="info-card-header">
                    <i class="fa fa-credit-card"></i>
                    <h4>Billing Address</h4>
                </div>
                <div class="info-card-body">
                    <div class="info-row">
                        <div class="info-label">Name</div>
                        <div class="info-value"><?php echo !empty($customer['cust_b_name']) ? htmlspecialchars($customer['cust_b_name']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Company</div>
                        <div class="info-value"><?php echo !empty($customer['cust_b_cname']) ? htmlspecialchars($customer['cust_b_cname']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Phone</div>
                        <div class="info-value"><?php echo !empty($customer['cust_b_phone']) ? htmlspecialchars($customer['cust_b_phone']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Address</div>
                        <div class="info-value"><?php echo !empty($customer['cust_b_address']) ? htmlspecialchars($customer['cust_b_address']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Country</div>
                        <div class="info-value"><?php echo !empty($customer['billing_country_name']) ? htmlspecialchars($customer['billing_country_name']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">City, State, ZIP</div>
                        <div class="info-value">
                            <?php 
                            $billLocation = array_filter([
                                $customer['cust_b_city'] ?? '',
                                $customer['cust_b_state'] ?? '',
                                $customer['cust_b_zip'] ?? ''
                            ]);
                            echo count($billLocation) > 0 ? htmlspecialchars(implode(', ', $billLocation)) : '-';
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Shipping Address -->
            <div class="info-card">
                <div class="info-card-header">
                    <i class="fa fa-truck"></i>
                    <h4>Shipping Address</h4>
                </div>
                <div class="info-card-body">
                    <div class="info-row">
                        <div class="info-label">Name</div>
                        <div class="info-value"><?php echo !empty($customer['cust_s_name']) ? htmlspecialchars($customer['cust_s_name']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Company</div>
                        <div class="info-value"><?php echo !empty($customer['cust_s_cname']) ? htmlspecialchars($customer['cust_s_cname']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Phone</div>
                        <div class="info-value"><?php echo !empty($customer['cust_s_phone']) ? htmlspecialchars($customer['cust_s_phone']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Address</div>
                        <div class="info-value"><?php echo !empty($customer['cust_s_address']) ? htmlspecialchars($customer['cust_s_address']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Country</div>
                        <div class="info-value"><?php echo !empty($customer['shipping_country_name']) ? htmlspecialchars($customer['shipping_country_name']) : '-'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">City, State, ZIP</div>
                        <div class="info-value">
                            <?php 
                            $shipLocation = array_filter([
                                $customer['cust_s_city'] ?? '',
                                $customer['cust_s_state'] ?? '',
                                $customer['cust_s_zip'] ?? ''
                            ]);
                            echo count($shipLocation) > 0 ? htmlspecialchars(implode(', ', $shipLocation)) : '-';
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Orders -->
    <div class="info-card">
        <div class="info-card-header">
            <i class="fa fa-shopping-cart"></i>
            <h4>Recent Orders</h4>
        </div>
        <div class="info-card-body" style="padding: 0;">
            <?php if(count($recentOrders) > 0): ?>
            <table class="order-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Products</th>
                        <th>Total</th>
                        <th>Payment Method</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($recentOrders as $order): ?>
                    <tr>
                        <td><strong>#<?php echo $order['payment_id']; ?></strong></td>
                        <td><?php echo date('M d, Y', strtotime($order['payment_date'])); ?></td>
                        <td><?php echo htmlspecialchars(substr($order['products'], 0, 50)) . (strlen($order['products']) > 50 ? '...' : ''); ?></td>
                        <td><strong>P<?php echo number_format((float)$order['order_total'], 2); ?></strong></td>
                        <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                        <td>
                            <?php 
                            $statusClass = 'pending';
                            if($order['payment_status'] == 'Completed') $statusClass = 'completed';
                            if(in_array($order['payment_status'], ['Cancelled', 'Refunded'])) $statusClass = 'cancelled';
                            ?>
                            <span class="order-status <?php echo $statusClass; ?>">
                                <?php echo $order['payment_status']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="no-data">
                <i class="fa fa-shopping-cart"></i>
                <p>No orders found for this customer.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once('footer.php'); ?>
