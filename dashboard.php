<?php require_once('header.php'); ?>

<?php
// Check if the customer is logged in or not
if(!isset($_SESSION['customer'])) {
    header('location: '.BASE_URL.'logout.php');
    exit;
} else {
    // If customer is logged in, but admin make him inactive, then force logout this user.
    $statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_id=? AND cust_status=?");
    $statement->execute(array($_SESSION['customer']['cust_id'],0));
    $total = $statement->rowCount();
    if($total) {
        header('location: '.BASE_URL.'logout.php');
        exit;
    }
}

// Get full customer data with country name
$statement = $pdo->prepare("SELECT c.*, co.country_name 
                            FROM tbl_customer c 
                            LEFT JOIN tbl_country co ON c.cust_country = co.country_id 
                            WHERE c.cust_id = ?");
$statement->execute(array($_SESSION['customer']['cust_id']));
$customer = $statement->fetch(PDO::FETCH_ASSOC);

// Get order statistics
$statement = $pdo->prepare("SELECT 
                            COUNT(DISTINCT o.payment_id) as total_orders,
                            SUM(o.unit_price * o.quantity) as total_spent
                            FROM tbl_order o
                            JOIN tbl_payment p ON o.payment_id = p.payment_id
                            WHERE p.customer_id = ?");
$statement->execute(array($_SESSION['customer']['cust_id']));
$orderStats = $statement->fetch(PDO::FETCH_ASSOC);

// Get pending orders
$statement = $pdo->prepare("SELECT COUNT(DISTINCT o.payment_id) as pending_orders 
                            FROM tbl_order o
                            JOIN tbl_payment p ON o.payment_id = p.payment_id 
                            WHERE p.customer_id = ? AND p.payment_status IN ('Pending', 'Completed')");
$statement->execute(array($_SESSION['customer']['cust_id']));
$pendingOrders = $statement->fetch(PDO::FETCH_ASSOC);

// Get recent orders
$statement = $pdo->prepare("SELECT p.*, o.product_name, o.quantity, o.unit_price
                            FROM tbl_payment p 
                            JOIN tbl_order o ON p.payment_id = o.payment_id
                            WHERE p.customer_id = ? 
                            ORDER BY p.payment_date DESC 
                            LIMIT 5");
$statement->execute(array($_SESSION['customer']['cust_id']));
$recentOrders = $statement->fetchAll(PDO::FETCH_ASSOC);

// Get active claimed vouchers count
$now_dt = date('Y-m-d H:i:s');
$v_stmt = $pdo->prepare("SELECT COUNT(*) as active_vouchers
                          FROM tbl_customer_vouchers cv
                          JOIN tbl_vouchers v ON cv.voucher_id = v.voucher_id
                          WHERE cv.cust_id = ?
                          AND v.is_active = 1
                          AND v.end_date >= ?
                          AND cv.times_used < v.usage_limit_per_customer
                          AND (v.usage_limit IS NULL OR v.used_count < v.usage_limit)");
$v_stmt->execute([$_SESSION['customer']['cust_id'], $now_dt]);
$voucherStats = $v_stmt->fetch(PDO::FETCH_ASSOC);
?>

<style>
.dashboard-container {
    padding: 20px 0;
}

.profile-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 30px;
    color: #fff;
    margin-bottom: 30px;
    box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
}

.profile-header {
    display: flex;
    align-items: center;
    margin-bottom: 25px;
}

.profile-avatar {
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    font-weight: bold;
    margin-right: 20px;
    border: 3px solid rgba(255,255,255,0.5);
}

.profile-info h2 {
    margin: 0 0 5px 0;
    font-size: 24px;
}

.profile-info p {
    margin: 0;
    opacity: 0.9;
    font-size: 14px;
}

.profile-status {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    margin-top: 8px;
}

.profile-status.active {
    background: rgba(46, 204, 113, 0.3);
    color: #2ecc71;
}

.profile-status.inactive {
    background: rgba(231, 76, 60, 0.3);
    color: #e74c3c;
}

.stats-row {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 30px;
}

.stat-card {
    flex: 1;
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 24px;
}

.stat-icon.orders {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
}

.stat-icon.spent {
    background: linear-gradient(135deg, #11998e, #38ef7d);
    color: #fff;
}

.stat-icon.pending {
    background: linear-gradient(135deg, #f093fb, #f5576c);
    color: #fff;
}

.stat-icon.vouchers {
    background: linear-gradient(135deg, #f7971e, #ffd200);
    color: #fff;
}

.stat-value {
    font-size: 28px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 5px;
}

.stat-label {
    color: #95a5a6;
    font-size: 14px;
}

.info-section {
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.info-section h4 {
    font-size: 18px;
    font-weight: 600;
    color: #2c3e50;
    margin: 0 0 20px 0;
    padding-bottom: 15px;
    border-bottom: 2px solid #f1f1f1;
    display: flex;
    align-items: center;
}

.info-section h4 i {
    margin-right: 10px;
    color: #667eea;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.info-item {
    display: flex;
    flex-direction: column;
}

.info-item label {
    font-size: 12px;
    color: #95a5a6;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
}

.info-item span {
    font-size: 15px;
    color: #2c3e50;
    font-weight: 500;
}

.quick-actions {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.action-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px 15px;
    background: #fff;
    border-radius: 12px;
    text-decoration: none;
    color: #2c3e50;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.action-btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    text-decoration: none;
    color: #667eea;
}

.action-btn i {
    font-size: 28px;
    margin-bottom: 10px;
    color: #667eea;
}

.action-btn span {
    font-size: 13px;
    font-weight: 500;
}

.recent-orders-table {
    width: 100%;
    border-collapse: collapse;
}

.recent-orders-table th,
.recent-orders-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #f1f1f1;
}

.recent-orders-table th {
    background: #f8f9fa;
    color: #95a5a6;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

.recent-orders-table td {
    color: #2c3e50;
    font-size: 14px;
}

.recent-orders-table tr:hover {
    background: #f8f9fa;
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

@media (max-width: 768px) {
    .stats-row {
        flex-direction: column;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .quick-actions {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-avatar {
        margin-right: 0;
        margin-bottom: 15px;
    }
}
</style>

<div class="page">
    <div class="container dashboard-container">
        <div class="row">            
            <div class="col-md-12"> 
                <?php require_once('customer-sidebar.php'); ?>
            </div>
            
            <div class="col-md-12">
                <!-- Profile Card -->
                <div class="profile-card">
                    <div class="profile-header">
                        <?php if(!empty($customer['cust_photo'])): ?>
                        <img src="assets/uploads/<?php echo htmlspecialchars($customer['cust_photo']); ?>?v=<?php echo time(); ?>" alt="Profile Photo" class="profile-avatar" style="object-fit: cover;">
                        <?php else: ?>
                        <div class="profile-avatar">
                            <?php echo strtoupper(substr($customer['cust_name'], 0, 1)); ?>
                        </div>
                        <?php endif; ?>
                        <div class="profile-info">
                            <h2><?php echo htmlspecialchars($customer['cust_name']); ?></h2>
                            <p><i class="fa fa-envelope"></i> <?php echo htmlspecialchars($customer['cust_email']); ?></p>
                            <?php if(!empty($customer['cust_phone'])): ?>
                            <p><i class="fa fa-phone"></i> <?php echo htmlspecialchars($customer['cust_phone']); ?></p>
                            <?php endif; ?>
                            <span class="profile-status <?php echo $customer['cust_status'] == 1 ? 'active' : 'inactive'; ?>">
                                <?php echo $customer['cust_status'] == 1 ? 'Active Account' : 'Inactive Account'; ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Statistics -->
                <div class="stats-row">
                    <div class="stat-card">
                        <div class="stat-icon orders">
                            <i class="fa fa-shopping-cart"></i>
                        </div>
                        <div class="stat-value"><?php echo (int)$orderStats['total_orders']; ?></div>
                        <div class="stat-label">Total Orders</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon spent">
                            <i class="fa fa-money"></i>
                        </div>
                        <div class="stat-value">₱<?php echo number_format((float)$orderStats['total_spent'], 2); ?></div>
                        <div class="stat-label">Total Spent</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon pending">
                            <i class="fa fa-clock-o"></i>
                        </div>
                        <div class="stat-value"><?php echo (int)$pendingOrders['pending_orders']; ?></div>
                        <div class="stat-label">Active Orders</div>
                    </div>
                    <a href="my-vouchers.php" style="text-decoration:none;">
                    <div class="stat-card" style="cursor:pointer;">
                        <div class="stat-icon vouchers">
                            <i class="fa fa-ticket"></i>
                        </div>
                        <div class="stat-value"><?php echo (int)$voucherStats['active_vouchers']; ?></div>
                        <div class="stat-label">My Vouchers</div>
                    </div>
                    </a>
                </div>
                
                <div class="row">
                    <!-- Profile Details -->
                    <div class="col-md-6">
                        <div class="info-section">
                            <h4><i class="fa fa-user"></i> Profile Information</h4>
                            <div class="info-grid">
                                <div class="info-item">
                                    <label>Full Name</label>
                                    <span><?php echo htmlspecialchars($customer['cust_name']); ?></span>
                                </div>
                                <div class="info-item">
                                    <label>Company Name</label>
                                    <span><?php echo !empty($customer['cust_cname']) ? htmlspecialchars($customer['cust_cname']) : '-'; ?></span>
                                </div>
                                <div class="info-item">
                                    <label>Email Address</label>
                                    <span><?php echo htmlspecialchars($customer['cust_email']); ?></span>
                                </div>
                                <div class="info-item">
                                    <label>Phone Number</label>
                                    <span><?php echo !empty($customer['cust_phone']) ? htmlspecialchars($customer['cust_phone']) : '-'; ?></span>
                                </div>
                                <div class="info-item">
                                    <label>Country</label>
                                    <span><?php echo !empty($customer['country_name']) ? htmlspecialchars($customer['country_name']) : '-'; ?></span>
                                </div>
                                <div class="info-item">
                                    <label>City</label>
                                    <span><?php echo !empty($customer['cust_city']) ? htmlspecialchars($customer['cust_city']) : '-'; ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="info-section">
                            <h4><i class="fa fa-map-marker"></i> Address</h4>
                            <div class="info-grid">
                                <div class="info-item" style="grid-column: span 2;">
                                    <label>Street Address</label>
                                    <span><?php echo !empty($customer['cust_address']) ? htmlspecialchars($customer['cust_address']) : '-'; ?></span>
                                </div>
                                <div class="info-item">
                                    <label>State/Province</label>
                                    <span><?php echo !empty($customer['cust_state']) ? htmlspecialchars($customer['cust_state']) : '-'; ?></span>
                                </div>
                                <div class="info-item">
                                    <label>ZIP/Postal Code</label>
                                    <span><?php echo !empty($customer['cust_zip']) ? htmlspecialchars($customer['cust_zip']) : '-'; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions & Recent Orders -->
                    <div class="col-md-6">
                        <div class="info-section">
                            <h4><i class="fa fa-bolt"></i> Quick Actions</h4>
                            <div class="quick-actions">
                                <a href="customer-profile-update.php" class="action-btn">
                                    <i class="fa fa-edit"></i>
                                    <span>Edit Profile</span>
                                </a>
                                <a href="customer-billing-shipping-update.php" class="action-btn">
                                    <i class="fa fa-truck"></i>
                                    <span>Billing & Shipping</span>
                                </a>
                                <a href="customer-password-update.php" class="action-btn">
                                    <i class="fa fa-lock"></i>
                                    <span>Change Password</span>
                                </a>
                                <a href="customer-order.php" class="action-btn">
                                    <i class="fa fa-shopping-bag"></i>
                                    <span>My Orders</span>
                                </a>
                                <a href="<?php echo BASE_URL; ?>" class="action-btn">
                                    <i class="fa fa-home"></i>
                                    <span>Shop Now</span>
                                </a>
                                <a href="my-vouchers.php" class="action-btn">
                                    <i class="fa fa-ticket"></i>
                                    <span>My Vouchers</span>
                                </a>
                                <a href="logout.php" class="action-btn">
                                    <i class="fa fa-sign-out"></i>
                                    <span>Log Out</span>
                                </a>
                            </div>
                        </div>
                        
                        <div class="info-section">
                            <h4><i class="fa fa-history"></i> Recent Orders</h4>
                            <?php if(count($recentOrders) > 0): ?>
                            <table class="recent-orders-table">
                                <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Product</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($recentOrders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['payment_id']; ?></td>
                                        <td><?php echo htmlspecialchars(substr($order['product_name'], 0, 20)) . (strlen($order['product_name']) > 20 ? '...' : ''); ?></td>
                                        <td>₱<?php echo number_format($order['unit_price'] * $order['quantity'], 2); ?></td>
                                        <td>
                                            <?php 
                                            $statusClass = 'pending';
                                            if($order['payment_status'] == 'Completed') $statusClass = 'completed';
                                            if($order['payment_status'] == 'Cancelled') $statusClass = 'cancelled';
                                            ?>
                                            <span class="order-status <?php echo $statusClass; ?>">
                                                <?php echo $order['payment_status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <div style="text-align: center; margin-top: 15px;">
                                <a href="customer-order.php" class="btn btn-primary btn-sm">View All Orders</a>
                            </div>
                            <?php else: ?>
                            <p style="text-align: center; color: #95a5a6; padding: 30px 0;">
                                <i class="fa fa-shopping-cart" style="font-size: 40px; display: block; margin-bottom: 10px;"></i>
                                No orders yet. Start shopping now!
                            </p>
                            <div style="text-align: center;">
                                <a href="<?php echo BASE_URL; ?>" class="btn btn-primary">Browse Products</a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>