<?php require_once('header.php'); ?>

<?php
if(!isset($_SESSION['customer'])) {
    header('location: '.BASE_URL.'logout.php');
    exit;
}

$payment_id = isset($_GET['payment_id']) ? trim($_GET['payment_id']) : '';
$seller_key = isset($_GET['seller_id']) ? trim($_GET['seller_id']) : '';

if($payment_id === '') {
    echo '<div class="container"><div class="alert alert-danger">Invalid payment reference.</div></div>';
    require_once('footer.php');
    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_payment WHERE payment_id=? AND customer_email=? LIMIT 1");
$statement->execute(array($payment_id, $_SESSION['customer']['cust_email']));
$payment = $statement->fetch(PDO::FETCH_ASSOC);

if(!$payment) {
    echo '<div class="container"><div class="alert alert-danger">Order not found.</div></div>';
    require_once('footer.php');
    exit;
}

$seller_condition = '';
$params = array($payment_id);
if($seller_key !== '' && $seller_key !== 'platform') {
    $seller_condition = ' AND seller_id = ?';
    $params[] = $seller_key;
}

$statement = $pdo->prepare("SELECT * FROM tbl_return_refund_cancel WHERE payment_id=? AND request_type='Cancellation' $seller_condition ORDER BY created_at DESC");
$statement->execute($params);
$requests = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page">
    <div class="container">
        <h3>Cancellation Details</h3>
        <p><strong>Order ID:</strong> <?php echo htmlspecialchars($payment_id); ?></p>
        <p><strong>Payment Status:</strong> <?php echo htmlspecialchars($payment['payment_status']); ?></p>
        <p><strong>Shipping Status:</strong> <?php echo htmlspecialchars($payment['shipping_status']); ?></p>
        <p><strong>Cancellation Reason (latest):</strong><br><?php echo $payment['cancellation_reason'] ? nl2br(htmlspecialchars($payment['cancellation_reason'])) : 'No reason provided.'; ?></p>

        <?php if(empty($requests)): ?>
            <div class="alert alert-info">No cancellation requests were recorded for this seller.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Request ID</th>
                            <th>Created At</th>
                            <th>Status</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $req): ?>
                            <tr>
                                <td><?php echo $req['request_id']; ?></td>
                                <td><?php echo date('M d, Y g:i A', strtotime($req['created_at'])); ?></td>
                                <td><?php echo htmlspecialchars($req['request_status']); ?></td>
                                <td><?php echo nl2br(htmlspecialchars($req['request_reason'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <a href="customer-order.php?type=cancelled" class="btn btn-default">Back to Orders</a>
    </div>
</div>

<?php require_once('footer.php'); ?>

