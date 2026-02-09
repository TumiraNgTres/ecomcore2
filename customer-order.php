<?php require_once('header.php'); ?>

<?php
if(!isset($_SESSION['customer'])) {
    header('location: '.BASE_URL.'logout.php');
    exit;
} else {
    $statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_id=? AND cust_status=?");
    $statement->execute(array($_SESSION['customer']['cust_id'],0));
    $total = $statement->rowCount();
    if($total) {
        header('location: '.BASE_URL.'logout.php');
        exit;
    }
}

function get_cart_photo($photo) {
    if($photo && file_exists('assets/uploads/'.$photo)) {
        return 'assets/uploads/'.$photo;
    }
    return 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==';
}

$allowed_tabs = array(
    'all' => 'All',
    'to_pay' => 'To Pay',
    'to_ship' => 'To Ship',
    'to_receive' => 'To Receive',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled',
    'return_refund' => 'Return Refund'
);

$current_tab = isset($_GET['type']) ? strtolower($_GET['type']) : 'all';
if(!array_key_exists($current_tab, $allowed_tabs)) {
    $current_tab = 'all';
}

            $limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) {
    $page = 1;
}
                $start = ($page - 1) * $limit;
$adjacents = 5;
$customer_email = $_SESSION['customer']['cust_email'];
$targetpage = BASE_URL.'customer-order.php';

$status_where = '';
$status_params = array();

switch ($current_tab) {
    case 'to_pay':
        $status_where = " AND payment_status = 'Pending'";
        break;
    case 'to_ship':
        $status_where = " AND payment_status = 'Completed' AND shipping_status = 'Pending'";
        break;
    case 'to_receive':
        $status_where = " AND payment_status = 'Completed' AND shipping_status = 'Completed' AND (delivery_status IS NULL OR delivery_status = 'Pending' OR delivery_status = 'Shipped')";
        break;
    case 'completed':
        $status_where = " AND delivery_status = 'Delivered'";
        break;
    case 'cancelled':
        $status_where = " AND payment_status = 'Cancelled'";
        break;
    default:
        $status_where = '';
}

$payments = array();
$pagination = "";
$return_requests = array();
$order_groups = array();
$cancellation_map = array();

if($current_tab === 'return_refund') {
    $count_stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_return_refund_cancel rrc JOIN tbl_payment tp ON rrc.payment_id = tp.payment_id WHERE tp.customer_email = ?");
    $count_stmt->execute(array($customer_email));
    $total_pages = (int)$count_stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $statement = $pdo->prepare("SELECT rrc.*, tp.payment_date, tp.payment_id as master_payment_id, tp.payment_status, tp.shipping_status, tp.delivery_status,
            tor.product_name, tor.size, tor.color, tor.quantity, tor.unit_price, tor.product_id,
            tpr.p_featured_photo, ts.seller_name, sh.shop_name, sh.shop_slug
        FROM tbl_return_refund_cancel rrc
        JOIN tbl_payment tp ON rrc.payment_id = tp.payment_id
        LEFT JOIN tbl_order tor ON rrc.payment_id = tor.payment_id AND rrc.product_id = tor.product_id
        LEFT JOIN tbl_product tpr ON tor.product_id = tpr.p_id
        LEFT JOIN tbl_seller ts ON rrc.seller_id = ts.seller_id
        LEFT JOIN tbl_shop sh ON rrc.seller_id = sh.seller_id
        WHERE tp.customer_email = ?
        ORDER BY rrc.created_at DESC
        LIMIT $start, $limit");
    $statement->execute(array($customer_email));
    $return_requests = $statement->fetchAll(PDO::FETCH_ASSOC);
} else {
    $count_stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_payment WHERE customer_email=? $status_where");
    $count_stmt->execute(array($customer_email));
    $count_row = $count_stmt->fetch(PDO::FETCH_ASSOC);
    $total_pages = $count_row ? (int)$count_row['total'] : 0;
    $statement = $pdo->prepare("SELECT * FROM tbl_payment WHERE customer_email=? $status_where ORDER BY id DESC LIMIT $start, $limit");
    $statement->execute(array($customer_email));
    $payments = $statement->fetchAll(PDO::FETCH_ASSOC);

    $payment_ids = array_map(function($row) {
        return $row['payment_id'];
    }, $payments);

    if(!empty($payment_ids)) {
        $placeholders = implode(',', array_fill(0, count($payment_ids), '?'));
        $order_stmt = $pdo->prepare("SELECT tor.*, tpr.p_id as product_ref_id, tpr.p_featured_photo, tpr.seller_id, tpr.p_qty AS product_stock,
                ts.seller_name, ts.seller_email, sh.shop_name, sh.shop_slug
            FROM tbl_order tor
            LEFT JOIN tbl_product tpr ON tor.product_id = tpr.p_id
            LEFT JOIN tbl_seller ts ON tpr.seller_id = ts.seller_id
            LEFT JOIN tbl_shop sh ON tpr.seller_id = sh.seller_id
            WHERE tor.payment_id IN ($placeholders)
            ORDER BY tor.id ASC");
        $order_stmt->execute($payment_ids);
        $orders = $order_stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($orders as $item) {
            $pid = $item['payment_id'];
            $sellerKey = $item['seller_id'] ? $item['seller_id'] : 'platform';
            if(!isset($order_groups[$pid])) {
                $order_groups[$pid] = array();
            }
            if(!isset($order_groups[$pid][$sellerKey])) {
                // Get shop rating
                $shopRating = 0;
                $ratingCount = 0;
                if($item['seller_id']) {
                    $ratingStmt = $pdo->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM tbl_seller_reviews WHERE seller_id = ? AND status = 'active'");
                    $ratingStmt->execute([$item['seller_id']]);
                    $ratingData = $ratingStmt->fetch(PDO::FETCH_ASSOC);
                    if($ratingData) {
                        $shopRating = round($ratingData['avg_rating'], 1);
                        $ratingCount = $ratingData['count'];
                    }
                }
                $order_groups[$pid][$sellerKey] = array(
                    'seller_id' => $item['seller_id'],
                    'seller_key' => $sellerKey,
                    'seller_name' => $item['seller_name'] ? $item['seller_name'] : 'Platform Store',
                    'shop_name' => $item['shop_name'] ? $item['shop_name'] : 'Platform Store',
                    'shop_slug' => $item['shop_slug'],
                    'seller_email' => $item['seller_email'],
                    'shop_rating' => $shopRating,
                    'rating_count' => $ratingCount,
                    'items' => array()
                );
            }
            $order_groups[$pid][$sellerKey]['items'][] = $item;
        }

        $cancel_stmt = $pdo->prepare("SELECT * FROM tbl_return_refund_cancel WHERE payment_id IN ($placeholders)");
        $cancel_stmt->execute($payment_ids);
        $cancel_rows = $cancel_stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($cancel_rows as $row) {
            $sellerKey = $row['seller_id'] ? $row['seller_id'] : 'platform';
            $key = $row['payment_id'].'_'.$sellerKey.'_'.$row['request_type'];
            if(!isset($cancellation_map[$key])) {
                $cancellation_map[$key] = array();
            }
            $cancellation_map[$key][] = $row;
        }
    }
}
            
            if ($page == 0) $page = 1;
            $prev = $page - 1;
            $next = $page + 1;
$lastpage = $limit > 0 ? ceil($total_pages/$limit) : 0;
            $lpm1 = $lastpage - 1;   
            $pagination = "";
            if($lastpage > 1)
            {   
                $pagination .= "<div class=\"pagination\">";
                if ($page > 1) 
        $pagination.= "<a href=\"$targetpage?type=$current_tab&page=$prev\">&#171; previous</a>";
                else
                    $pagination.= "<span class=\"disabled\">&#171; previous</span>";    
                if ($lastpage < 7 + ($adjacents * 2))
                {   
                    for ($counter = 1; $counter <= $lastpage; $counter++)
                    {
                        if ($counter == $page)
                            $pagination.= "<span class=\"current\">$counter</span>";
                        else
                $pagination.= "<a href=\"$targetpage?type=$current_tab&page=$counter\">$counter</a>";                 
                    }
                }
                elseif($lastpage > 5 + ($adjacents * 2))
                {
                    if($page < 1 + ($adjacents * 2))        
                    {
                        for ($counter = 1; $counter < 4 + ($adjacents * 2); $counter++)
                        {
                            if ($counter == $page)
                                $pagination.= "<span class=\"current\">$counter</span>";
                            else
                    $pagination.= "<a href=\"$targetpage?type=$current_tab&page=$counter\">$counter</a>";                 
                        }
                        $pagination.= "...";
            $pagination.= "<a href=\"$targetpage?type=$current_tab&page=$lpm1\">$lpm1</a>";
            $pagination.= "<a href=\"$targetpage?type=$current_tab&page=$lastpage\">$lastpage</a>";       
                    }
                    elseif($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2))
                    {
            $pagination.= "<a href=\"$targetpage?type=$current_tab&page=1\">1</a>";
            $pagination.= "<a href=\"$targetpage?type=$current_tab&page=2\">2</a>";
                        $pagination.= "...";
                        for ($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++)
                        {
                            if ($counter == $page)
                                $pagination.= "<span class=\"current\">$counter</span>";
                            else
                    $pagination.= "<a href=\"$targetpage?type=$current_tab&page=$counter\">$counter</a>";                 
                        }
                        $pagination.= "...";
            $pagination.= "<a href=\"$targetpage?type=$current_tab&page=$lpm1\">$lpm1</a>";
            $pagination.= "<a href=\"$targetpage?type=$current_tab&page=$lastpage\">$lastpage</a>";       
                    }
                    else
                    {
            $pagination.= "<a href=\"$targetpage?type=$current_tab&page=1\">1</a>";
            $pagination.= "<a href=\"$targetpage?type=$current_tab&page=2\">2</a>";
                        $pagination.= "...";
                        for ($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++)
                        {
                            if ($counter == $page)
                                $pagination.= "<span class=\"current\">$counter</span>";
                            else
                    $pagination.= "<a href=\"$targetpage?type=$current_tab&page=$counter\">$counter</a>";                 
                        }
                    }
                }
                if ($page < $counter - 1) 
        $pagination.= "<a href=\"$targetpage?type=$current_tab&page=$next\">next &#187;</a>";
                else
                    $pagination.= "<span class=\"disabled\">next &#187;</span>";
                $pagination.= "</div>\n";       
            } 

$tab_counts = array();
foreach ($allowed_tabs as $tab_key => $label) {
    if($tab_key === 'return_refund') {
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_return_refund_cancel rrc JOIN tbl_payment tp ON rrc.payment_id = tp.payment_id WHERE tp.customer_email=?");
        $stmt->execute(array($customer_email));
        $tab_counts[$tab_key] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    } else {
        $condition = '';
        switch ($tab_key) {
            case 'to_pay':
                $condition = " AND payment_status='Pending'";
                break;
            case 'to_ship':
                $condition = " AND payment_status='Completed' AND shipping_status='Pending'";
                break;
            case 'to_receive':
                $condition = " AND payment_status='Completed' AND shipping_status='Completed' AND (delivery_status IS NULL OR delivery_status='Pending' OR delivery_status='Shipped')";
                break;
            case 'completed':
                $condition = " AND delivery_status='Delivered'";
                break;
            case 'cancelled':
                $condition = " AND payment_status='Cancelled'";
                break;
            default:
                $condition = '';
        }
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_payment WHERE customer_email=? $condition");
        $stmt->execute(array($customer_email));
        $tab_counts[$tab_key] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
}

$flash_success = '';
$flash_error = '';
if(isset($_SESSION['order_flash_success'])) {
    $flash_success = $_SESSION['order_flash_success'];
    unset($_SESSION['order_flash_success']);
}
if(isset($_SESSION['order_flash_error'])) {
    $flash_error = $_SESSION['order_flash_error'];
    unset($_SESSION['order_flash_error']);
}
?>

<style>
.order-status-tabs {
    list-style: none;
    padding-left: 0;
    margin-bottom: 20px;
    border-bottom: 1px solid #eee;
}
.order-status-tabs li {
    display: inline-block;
    margin-right: 20px;
}
.order-status-tabs li a {
    padding: 10px 5px;
    display: inline-block;
    text-transform: uppercase;
    font-weight: 600;
    color: #555;
}
.order-status-tabs li.active a {
    border-bottom: 3px solid #f57224;
    color: #f57224;
}
.order-card {
    border: 1px solid #eee;
    border-radius: 6px;
    padding: 15px;
    margin-bottom: 20px;
    background: #fff;
}
.order-card + .order-card {
    margin-top: 25px;
}
.order-header {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    border-bottom: 1px solid #f0f0f0;
    padding-bottom: 10px;
}
.order-products .product-item {
    display: flex;
    border-bottom: 1px solid #f7f7f7;
    padding: 12px 0;
}
.order-products .product-item:last-child {
    border-bottom: none;
}
.order-products img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    margin-right: 15px;
    border: 1px solid #f0f0f0;
    border-radius: 4px;
}
.order-actions {
    margin-top: 10px;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.status-badge {
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
    margin-right: 5px;
}
.status-pay { background: #fff1e3; color: #f57224; }
.status-ship { background: #e8f6fe; color: #1d7dd7; }
.status-complete { background: #e7f8f1; color: #0b9a56; }
.status-cancel { background: #fdecea; color: #d93025; }
.status-refund { background: #f3e8ff; color: #7b1fa2; }
.inline-form { display: inline-block; }
.inline-form button { width: auto; }
.return-request-card {
    border: 1px solid #eaeaea;
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 20px;
    background: #fff;
}
.return-request-header {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    margin-bottom: 10px;
}
.return-request-body {
    display: flex;
    align-items: center;
}
.return-request-body img {
    width: 90px;
    height: 90px;
    object-fit: cover;
    margin-right: 15px;
    border-radius: 4px;
    border: 1px solid #f0f0f0;
}
.text-muted-small { font-size: 12px; color: #999; }
</style>

<div class="page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <?php require_once('customer-sidebar.php'); ?>
            </div>
            <div class="col-md-12">
                <div class="user-content">
                    <h3><?php echo LANG_VALUE_25; ?></h3>

                    <?php if($flash_success): ?>
                        <div class="alert alert-success"><?php echo $flash_success; ?></div>
                    <?php endif; ?>
                    <?php if($flash_error): ?>
                        <div class="alert alert-danger"><?php echo $flash_error; ?></div>
                    <?php endif; ?>

                    <ul class="order-status-tabs">
                        <?php foreach ($allowed_tabs as $tab_key => $label): ?>
                            <li class="<?php echo $tab_key === $current_tab ? 'active' : ''; ?>">
                                <a href="customer-order.php?type=<?php echo $tab_key; ?>">
                                    <?php echo $label; ?>
                                    <span class="badge"><?php echo isset($tab_counts[$tab_key]) ? $tab_counts[$tab_key] : 0; ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <?php if($current_tab === 'return_refund'): ?>
                        <?php if(empty($return_requests)): ?>
                            <p>No return or refund records found.</p>
                        <?php else: ?>
                            <?php foreach ($return_requests as $request): 
                                $statusLabel = 'Under Review';
                                $statusClass = 'status-refund';
                                $normalized = strtolower($request['request_status']);
                                if(in_array($normalized, array('refunded','refund completed','completed','approved'))) {
                                    $statusLabel = 'Refund Completed';
                                    $statusClass = 'status-complete';
                                } elseif(in_array($normalized, array('rejected/cancelled','request cancelled','cancelled'))) {
                                    $statusLabel = 'Request Cancelled';
                                    $statusClass = 'status-cancel';
                                } elseif(in_array($normalized, array('returning','under review','disputed'))) {
                                    $statusLabel = ucwords($request['request_status']);
                                    $statusClass = 'status-refund';
                                }
                                $quantity = $request['quantity'] ? $request['quantity'] : 1;
                                $unitPrice = $request['unit_price'] ? $request['unit_price'] : 0;
                                $totalRefund = $quantity * $unitPrice;
                            ?>
                                <div class="return-request-card">
                                    <div class="return-request-header">
                                        <div>
                                            <strong>Request #<?php echo $request['request_id']; ?></strong>
                                            <span class="text-muted-small"> | <?php echo date('M d, Y g:i A', strtotime($request['created_at'])); ?></span><br>
                                            <span class="text-muted-small">Payment ID: <?php echo $request['payment_id']; ?></span>
                                        </div>
                                        <div>
                                            <span class="status-badge <?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span>
                                        </div>
                                    </div>
                                    <div class="return-request-body">
                                        <a href="product.php?id=<?php echo $request['product_id']; ?>" style="text-decoration: none;">
                                            <img src="<?php echo get_cart_photo($request['p_featured_photo']); ?>" alt="<?php echo htmlspecialchars($request['product_name']); ?>" style="cursor: pointer;">
                                        </a>
                                        <div>
                                            <p><a href="product.php?id=<?php echo $request['product_id']; ?>" style="color: #333; text-decoration: none;"><strong><?php echo htmlspecialchars($request['product_name']); ?></strong></a></p>
                                            <p class="text-muted-small">
                                                Size: <?php echo $request['size'] ? htmlspecialchars($request['size']) : 'N/A'; ?> |
                                                Color: <?php echo $request['color'] ? htmlspecialchars($request['color']) : 'N/A'; ?> |
                                                Qty: <?php echo $quantity; ?>
                                            </p>
                                            <p>Product Price: <strong>P<?php echo number_format($unitPrice, 2); ?></strong></p>
                                            <p>Total Refund: <strong>P<?php echo number_format($totalRefund, 2); ?></strong></p>
                                            <p class="text-muted-small">
                                                <i class="fa fa-store"></i> Shop: <?php echo $request['shop_name'] ? htmlspecialchars($request['shop_name']) : 'Platform Store'; ?>
                                            </p>
                                            <p class="text-muted-small">
                                                Reason: <?php echo nl2br(htmlspecialchars($request['request_reason'])); ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    <?php else: ?>
                        <?php if(empty($payments)): ?>
                            <p>No orders found for this tab.</p>
                        <?php else: ?>
                            <?php foreach ($payments as $order): 
                                $paymentId = $order['payment_id'];
                                $statusBadges = array();
                                if($order['payment_status'] === 'Pending') {
                                    $statusBadges[] = '<span class="status-badge status-pay">Awaiting Payment</span>';
                                } elseif($order['payment_status'] === 'Completed') {
                                    $statusBadges[] = '<span class="status-badge status-complete">Paid</span>';
                                } elseif($order['payment_status'] === 'Cancelled') {
                                    $statusBadges[] = '<span class="status-badge status-cancel">Cancelled</span>';
                                }
                                if($order['shipping_status']) {
                                    if($order['shipping_status'] === 'Pending') {
                                        $statusBadges[] = '<span class="status-badge status-ship">To Ship</span>';
                                    } elseif($order['shipping_status'] === 'Completed') {
                                        $statusBadges[] = '<span class="status-badge status-ship">Shipped</span>';
                                    }
                                }
                                if($order['delivery_status'] === 'Delivered') {
                                    $statusBadges[] = '<span class="status-badge status-complete">Delivered</span>';
                                } elseif(in_array($order['delivery_status'], array('Pending','Shipped')) && $order['shipping_status'] === 'Completed') {
                                    $statusBadges[] = '<span class="status-badge status-ship">To Receive</span>';
                                }
                            ?>
                                <div class="order-card">
                                    <div class="order-header">
                                        <div>
                                            <strong>Order ID: <?php echo $paymentId; ?></strong><br>
                                            <small><?php echo date('M d, Y g:i A', strtotime($order['payment_date'])); ?></small>
                                        </div>
                                        <div>
                                            <?php echo implode(' ', $statusBadges); ?>
                                        </div>
                                        <div>
                                            <strong>Total: P<?php echo number_format($order['paid_amount'], 2); ?></strong>
                                        </div>
                                    </div>

                                    <!-- Delivery Address Section -->
                                    <?php if(!empty($order['customer_address']) || !empty($order['customer_city'])): ?>
                                    <div class="delivery-address-section" style="background: #fff8e1; padding: 12px 15px; border-radius: 6px; margin: 10px 0; border-left: 4px solid #f57224;">
                                        <h5 style="margin: 0 0 8px 0; font-size: 13px; color: #333;"><i class="fa fa-map-marker" style="color:#f57224;"></i> Delivery Address</h5>
                                        <p style="margin: 0; font-size: 13px; color: #555;">
                                            <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong><br>
                                            <?php echo htmlspecialchars($order['customer_phone'] ?? ''); ?><br>
                                            <?php echo htmlspecialchars($order['customer_address'] ?? ''); ?>
                                            <?php if(!empty($order['customer_city'])): ?>, <?php echo htmlspecialchars($order['customer_city']); ?><?php endif; ?>
                                            <?php if(!empty($order['customer_state'])): ?>, <?php echo htmlspecialchars($order['customer_state']); ?><?php endif; ?>
                                            <?php if(!empty($order['customer_country'])): ?>, <?php echo htmlspecialchars($order['customer_country']); ?><?php endif; ?>
                                            <?php if(!empty($order['customer_zip'])): ?> <?php echo htmlspecialchars($order['customer_zip']); ?><?php endif; ?>
                                        </p>
                                    </div>
                                    <?php endif; ?>

                                    <?php 
                                    // Shipping tracking info section
                                    $showTrackingInfo = !empty($order['awb_number']) || 
                                                        (!empty($order['fulfillment_status']) && $order['fulfillment_status'] != 'pending') ||
                                                        !empty($order['estimated_delivery_date']);
                                    
                                    if($showTrackingInfo): 
                                        // Get shipping channel info
                                        $shippingChannel = null;
                                        if(!empty($order['shipping_channel_id'])) {
                                            $channelStmt = $pdo->prepare("SELECT * FROM tbl_shipping_channels WHERE channel_id = ?");
                                            $channelStmt->execute([$order['shipping_channel_id']]);
                                            $shippingChannel = $channelStmt->fetch(PDO::FETCH_ASSOC);
                                        }
                                    ?>
                                    <div class="shipping-tracking-section" style="background: #f8f9fa; padding: 15px; border-radius: 6px; margin: 10px 0;">
                                        <h5 style="margin: 0 0 10px 0; font-size: 14px; color: #333;"><i class="fa fa-truck"></i> Shipping Information</h5>
                                        
                                        <div style="display: flex; flex-wrap: wrap; gap: 20px;">
                                            <?php if(!empty($order['awb_number'])): ?>
                                            <div>
                                                <strong style="font-size: 12px; color: #666;">Tracking Number (AWB)</strong><br>
                                                <code style="font-size: 14px; padding: 5px 10px; background: #fff; border: 1px solid #ddd; border-radius: 4px; display: inline-block; margin-top: 5px;">
                                                    <?php echo htmlspecialchars($order['awb_number']); ?>
                                                </code>
                                                <button type="button" class="btn btn-xs btn-default copy-awb-btn" 
                                                        data-awb="<?php echo htmlspecialchars($order['awb_number']); ?>"
                                                        style="margin-left: 5px;" title="Copy tracking number">
                                                    <i class="fa fa-copy"></i>
                                                </button>
                                                <?php if($shippingChannel && !empty($shippingChannel['channel_tracking_url'])): ?>
                                                    <a href="<?php echo str_replace('{tracking_number}', urlencode($order['awb_number']), $shippingChannel['channel_tracking_url']); ?>" 
                                                       target="_blank" class="btn btn-xs btn-info" style="margin-left: 5px;">
                                                        <i class="fa fa-external-link"></i> Track Package
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                            <?php endif; ?>
                                            
                                            <?php if($shippingChannel): ?>
                                            <div>
                                                <strong style="font-size: 12px; color: #666;">Courier</strong><br>
                                                <span style="font-size: 14px; margin-top: 5px; display: inline-block;">
                                                    <?php echo htmlspecialchars($shippingChannel['channel_name']); ?>
                                                </span>
                                            </div>
                                            <?php endif; ?>
                                            
                                            <?php if(!empty($order['estimated_delivery_date'])): ?>
                                            <div>
                                                <strong style="font-size: 12px; color: #666;">Estimated Delivery</strong><br>
                                                <span style="font-size: 14px; margin-top: 5px; display: inline-block; color: #28a745; font-weight: 600;">
                                                    <i class="fa fa-calendar"></i> <?php echo date('F d, Y', strtotime($order['estimated_delivery_date'])); ?>
                                                </span>
                                            </div>
                                            <?php endif; ?>
                                            
                                            <?php 
                                            $fulfillment_status = $order['fulfillment_status'] ?? 'pending';
                                            if($fulfillment_status != 'pending'):
                                            ?>
                                            <div>
                                                <strong style="font-size: 12px; color: #666;">Fulfillment Status</strong><br>
                                                <span class="status-badge status-<?php echo ($fulfillment_status == 'shipped' || $fulfillment_status == 'delivered') ? 'complete' : 'ship'; ?>" style="margin-top: 5px;">
                                                    <?php echo ucfirst($fulfillment_status); ?>
                                                </span>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                    <?php if(isset($order_groups[$paymentId])): ?>
                                        <?php foreach ($order_groups[$paymentId] as $sellerKey => $group): 
                                            $modalId = 'contactModal-'.$order['id'].'-'.$sellerKey;
                                            $returnModalId = 'returnModal-'.$order['id'].'-'.$sellerKey;
                                            $allowCancel = ($order['payment_status'] === 'Pending') || ($order['payment_status'] === 'Completed' && $order['shipping_status'] === 'Pending');
                                            $allowReturn = ($order['delivery_status'] === 'Delivered');
                                            $cancelKey = $paymentId.'_'.$group['seller_key'].'_Cancellation';
                                            $returnKey = $paymentId.'_'.$group['seller_key'].'_Return/Refund';
                                            $hasCancellation = isset($cancellation_map[$cancelKey]);
                                            $hasReturnRequest = isset($cancellation_map[$returnKey]);
                                        ?>
                                            <div class="seller-block">
                                                <div class="seller-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;padding:10px;background:#f8f9fa;border-radius:6px;">
                                                    <div>
                                                        <i class="fa fa-store" style="color:#f57224;"></i>
                                                        <?php if($group['shop_slug']): ?>
                                                            <a href="shop.php?slug=<?php echo htmlspecialchars($group['shop_slug']); ?>" style="color:#333;text-decoration:none;font-weight:bold;">
                                                                <?php echo htmlspecialchars($group['shop_name']); ?>
                                                            </a>
                                                        <?php else: ?>
                                                            <strong><?php echo htmlspecialchars($group['shop_name']); ?></strong>
                                                        <?php endif; ?>
                                                        <?php if($group['shop_rating'] > 0): ?>
                                                            <span style="margin-left:10px;color:#f1c40f;">
                                                                <?php for($i = 1; $i <= 5; $i++): ?>
                                                                    <i class="fa <?php echo $i <= round($group['shop_rating']) ? 'fa-star' : 'fa-star-o'; ?>"></i>
                                                                <?php endfor; ?>
                                                                <span style="color:#666;font-size:12px;">(<?php echo $group['shop_rating']; ?>/5 from <?php echo $group['rating_count']; ?> reviews)</span>
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if($group['shop_slug']): ?>
                                                        <a href="shop.php?slug=<?php echo htmlspecialchars($group['shop_slug']); ?>" class="btn btn-sm btn-default"><i class="fa fa-external-link"></i> View Shop</a>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="order-products">
                                                    <?php foreach ($group['items'] as $item): 
                                                        // Check if this product has been reviewed for this order
                                                        $productReviewCheck = $pdo->prepare("SELECT rt_id FROM tbl_rating WHERE p_id = ? AND cust_id = ? AND order_id = ?");
                                                        $productReviewCheck->execute([$item['product_id'], $_SESSION['customer']['cust_id'], $item['id']]);
                                                        $hasProductReview = $productReviewCheck->fetch();
                                                    ?>
                                                        <div class="product-item">
                                                            <a href="product.php?id=<?php echo $item['product_id']; ?>" style="text-decoration:none;">
                                                                <img src="<?php echo get_cart_photo($item['p_featured_photo']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" style="cursor:pointer;transition:opacity 0.2s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">
                                                            </a>
                                                            <div style="flex: 1;">
                                                                <p><a href="product.php?id=<?php echo $item['product_id']; ?>" style="color:#333;text-decoration:none;"><strong><?php echo htmlspecialchars($item['product_name']); ?></strong></a></p>
                                                                <p class="text-muted-small">
                                                                    Size: <?php echo $item['size'] ? htmlspecialchars($item['size']) : 'N/A'; ?> |
                                                                    Color: <?php echo $item['color'] ? htmlspecialchars($item['color']) : 'N/A'; ?>
                                                                </p>
                                                                <p>Qty: <?php echo $item['quantity']; ?> x P<?php echo number_format($item['unit_price'], 2); ?></p>
                                                                <?php if($current_tab === 'completed' || $order['delivery_status'] === 'Delivered'): ?>
                                                                    <?php if(!$hasProductReview): ?>
                                                                        <a href="customer-product-review.php?order_id=<?php echo $item['id']; ?>&product_id=<?php echo $item['product_id']; ?>" class="btn btn-warning btn-xs" style="margin-top: 5px;">
                                                                            <i class="fa fa-star"></i> Rate Product
                                                                        </a>
                                                                    <?php else: ?>
                                                                        <span class="btn btn-default btn-xs disabled" style="margin-top: 5px;"><i class="fa fa-check"></i> Reviewed</span>
                                                                    <?php endif; ?>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                                <div class="order-actions">
                                                    <?php if($current_tab === 'completed' || $order['delivery_status'] === 'Delivered'): ?>
                                                        <form method="post" action="customer-order-buy-again.php" class="inline-form">
                                                            <?php $csrf->echoInputField(); ?>
                                                            <input type="hidden" name="payment_id" value="<?php echo $paymentId; ?>">
                                                            <input type="hidden" name="seller_id" value="<?php echo $group['seller_key']; ?>">
                                                            <button type="submit" class="btn btn-primary btn-sm">Buy Again</button>
                                                        </form>
                                                        <?php 
                                                        // Check if already reviewed this seller for this order
                                                        $reviewCheck = $pdo->prepare("SELECT review_id FROM tbl_seller_reviews WHERE seller_id = ? AND cust_id = ? AND order_id = ?");
                                                        $reviewCheck->execute([$group['seller_id'], $_SESSION['customer']['cust_id'], $group['items'][0]['id'] ?? 0]);
                                                        $hasReviewed = $reviewCheck->fetch();
                                                        ?>
                                                        <?php if($group['seller_id'] && !$hasReviewed): ?>
                                                            <a href="customer-seller-review.php?order_id=<?php echo $group['items'][0]['id'] ?? 0; ?>&seller_id=<?php echo $group['seller_id']; ?>" class="btn btn-warning btn-sm">
                                                                <i class="fa fa-star"></i> Rate Seller
                                                            </a>
                                                        <?php elseif($hasReviewed): ?>
                                                            <span class="btn btn-default btn-sm disabled"><i class="fa fa-check"></i> Reviewed</span>
                                                        <?php endif; ?>
                                                        <a href="start-conversation.php?seller_id=<?php echo $group['seller_id']; ?>&order_id=<?php echo $paymentId; ?>" class="btn btn-default btn-sm"><i class="fa fa-comments"></i> Chat with Shop</a>
                                                        <a href="customer-invoice.php?payment_id=<?php echo $paymentId; ?>" class="btn btn-info btn-sm" target="_blank"><i class="fa fa-file-text-o"></i> E-Invoice</a>
                                                        <?php if($allowReturn && !$hasReturnRequest): ?>
                                                            <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#<?php echo $returnModalId; ?>">Request Return/Refund</button>
                                                        <?php elseif($hasReturnRequest): ?>
                                                            <span class="status-badge status-refund">Return Requested</span>
                                                        <?php endif; ?>
                                                        <?php if($group['seller_id']): ?>
                                                            <a href="customer-seller-complaint.php?seller_id=<?php echo $group['seller_id']; ?>&payment_id=<?php echo $paymentId; ?>" class="btn btn-outline-danger btn-sm" style="color: #dc3545; border-color: #dc3545;" title="Report this seller"><i class="fa fa-flag"></i> Report Seller</a>
                                                        <?php endif; ?>
                                                    <?php elseif($order['payment_status'] === 'Cancelled'): ?>
                                                        <form method="post" action="customer-order-buy-again.php" class="inline-form">
                                                            <?php $csrf->echoInputField(); ?>
                                                            <input type="hidden" name="payment_id" value="<?php echo $paymentId; ?>">
                                                            <input type="hidden" name="seller_id" value="<?php echo $group['seller_key']; ?>">
                                                            <button type="submit" class="btn btn-primary btn-sm">Buy Again</button>
                                                        </form>
                                                        <a href="customer-order-cancellation-details.php?payment_id=<?php echo $paymentId; ?>&seller_id=<?php echo $group['seller_key']; ?>" class="btn btn-default btn-sm" target="_blank">View Cancellation Details</a>
                                                        <a href="start-conversation.php?seller_id=<?php echo $group['seller_id']; ?>&order_id=<?php echo $paymentId; ?>" class="btn btn-default btn-sm"><i class="fa fa-comments"></i> Chat with Shop</a>
                                                        <a href="customer-invoice.php?payment_id=<?php echo $paymentId; ?>" class="btn btn-info btn-sm" target="_blank"><i class="fa fa-file-text-o"></i> E-Invoice</a>
                                                        <?php if($group['seller_id']): ?>
                                                            <a href="customer-seller-complaint.php?seller_id=<?php echo $group['seller_id']; ?>&payment_id=<?php echo $paymentId; ?>" class="btn btn-outline-danger btn-sm" style="color: #dc3545; border-color: #dc3545;" title="Report this seller"><i class="fa fa-flag"></i> Report Seller</a>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <a href="start-conversation.php?seller_id=<?php echo $group['seller_id']; ?>&order_id=<?php echo $paymentId; ?>" class="btn btn-default btn-sm"><i class="fa fa-comments"></i> Chat with Shop</a>
                                                        <a href="customer-invoice.php?payment_id=<?php echo $paymentId; ?>" class="btn btn-info btn-sm" target="_blank"><i class="fa fa-file-text-o"></i> E-Invoice</a>
                                                        <?php if($group['seller_id']): ?>
                                                            <a href="customer-seller-complaint.php?seller_id=<?php echo $group['seller_id']; ?>&payment_id=<?php echo $paymentId; ?>" class="btn btn-outline-danger btn-sm" style="color: #dc3545; border-color: #dc3545;" title="Report this seller"><i class="fa fa-flag"></i> Report Seller</a>
                                                        <?php endif; ?>
                                                        <?php if($allowCancel && !$hasCancellation): ?>
                                                            <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#cancelModal-<?php echo $order['id'].'-'.$sellerKey; ?>">Request Cancellation</button>
                                                        <?php elseif($hasCancellation): ?>
                                                            <span class="status-badge status-refund">Cancellation Requested</span>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>

                                                <!-- Contact Seller Modal -->
                                                <div id="<?php echo $modalId; ?>" class="modal fade" role="dialog">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                <h4 class="modal-title">Contact <?php echo htmlspecialchars($group['seller_name']); ?></h4>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form method="post" action="customer-order-contact-seller.php">
                                                                    <?php $csrf->echoInputField(); ?>
                                                                    <input type="hidden" name="payment_id" value="<?php echo $paymentId; ?>">
                                                                    <input type="hidden" name="seller_id" value="<?php echo $group['seller_key']; ?>">
                                                                    <div class="form-group">
                                                                        <label>Subject</label>
                                                                        <input type="text" name="subject" class="form-control" required>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Message</label>
                                                                        <textarea name="message" class="form-control" rows=5 required></textarea>
                                                                    </div>
                                                                    <button type="submit" class="btn btn-primary">Send Message</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Cancellation Modal -->
                                                <div id="cancelModal-<?php echo $order['id'].'-'.$sellerKey; ?>" class="modal fade" role="dialog">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                <h4 class="modal-title">Request Cancellation</h4>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form method="post" action="customer-order-cancel.php" enctype="multipart/form-data">
                                                                    <?php $csrf->echoInputField(); ?>
                                                                    <input type="hidden" name="payment_id" value="<?php echo $paymentId; ?>">
                                                                    <input type="hidden" name="seller_id" value="<?php echo $group['seller_key']; ?>">
                                                                    
                                                                    <div class="form-group">
                                                                        <label>Reason for Cancellation <span class="text-danger">*</span></label>
                                                                        <select name="reason" class="form-control" required>
                                                                            <option value="">-- Select Reason --</option>
                                                                            <option value="Changed my mind">Changed my mind</option>
                                                                            <option value="Found a better price elsewhere">Found a better price elsewhere</option>
                                                                            <option value="Ordered by mistake">Ordered by mistake</option>
                                                                            <option value="Delivery time too long">Delivery time too long</option>
                                                                            <option value="Duplicate order">Duplicate order</option>
                                                                            <option value="Payment issue">Payment issue</option>
                                                                            <option value="Wrong address/contact info">Wrong address/contact info</option>
                                                                            <option value="Product no longer needed">Product no longer needed</option>
                                                                            <option value="Other">Other</option>
                                                                        </select>
                                                                    </div>
                                                                    
                                                                    <div class="form-group">
                                                                        <label>Additional Details</label>
                                                                        <textarea name="reason_details" class="form-control" rows="3" placeholder="Please provide more details about your cancellation request (optional)..."></textarea>
                                                                    </div>
                                                                    
                                                                    <div class="form-group">
                                                                        <label>Evidence Photo (optional)</label>
                                                                        <input type="file" name="evidence" class="form-control" accept="image/*">
                                                                        <small class="text-muted">Upload a photo if relevant to your cancellation reason. Max 5MB.</small>
                                                                    </div>
                                                                    
                                                                    <div class="alert alert-warning">
                                                                        <strong>Note:</strong> Cancellation requests are subject to seller review. If approved, your order will be cancelled and any payment will be refunded.
                                                                    </div>
                                                                    
                                                                    <button type="submit" class="btn btn-danger">Submit Request</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Return/Refund Modal -->
                                                <div id="<?php echo $returnModalId; ?>" class="modal fade" role="dialog">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                <h4 class="modal-title">Request Return/Refund</h4>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form method="post" action="customer-order-return.php" enctype="multipart/form-data">
                                                                    <?php $csrf->echoInputField(); ?>
                                                                    <input type="hidden" name="payment_id" value="<?php echo $paymentId; ?>">
                                                                    <input type="hidden" name="seller_id" value="<?php echo $group['seller_key']; ?>">
                                                                    
                                                                    <div class="form-group">
                                                                        <label>Reason for Return/Refund <span class="text-danger">*</span></label>
                                                                        <select name="reason" class="form-control" required>
                                                                            <option value="">-- Select Reason --</option>
                                                                            <option value="Item arrived damaged">Item arrived damaged</option>
                                                                            <option value="Wrong item received">Wrong item received</option>
                                                                            <option value="Item not as described">Item not as described</option>
                                                                            <option value="Item defective/not working">Item defective/not working</option>
                                                                            <option value="Missing parts or accessories">Missing parts or accessories</option>
                                                                            <option value="Changed my mind">Changed my mind</option>
                                                                            <option value="Other">Other</option>
                                                                        </select>
                                                                    </div>
                                                                    
                                                                    <div class="form-group">
                                                                        <label>Additional Details</label>
                                                                        <textarea name="reason_details" class="form-control" rows="3" placeholder="Please provide more details about your issue..."></textarea>
                                                                    </div>
                                                                    
                                                                    <div class="form-group">
                                                                        <label>Preferred Solution <span class="text-danger">*</span></label>
                                                                        <select name="solution" class="form-control" required>
                                                                            <option value="Refund">Refund - Get my money back</option>
                                                                            <option value="Replace">Replace - Send me a new item</option>
                                                                        </select>
                                                                    </div>
                                                                    
                                                                    <div class="form-group">
                                                                        <label>Evidence Photos (optional)</label>
                                                                        <input type="file" name="evidence[]" class="form-control" multiple accept="image/*">
                                                                        <small class="text-muted">Upload photos of damaged/wrong items. Max 5 files, 5MB each.</small>
                                                                    </div>
                                                                    
                                                                    <div class="alert alert-info">
                                                                        <strong>Note:</strong> Return/refund requests must be submitted within 14 days of delivery. The seller will review your request within 7 days.
                                                                    </div>
                                                                    
                                                                    <button type="submit" class="btn btn-primary">Submit Request</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-muted">Product details unavailable for this order.</p>
                                    <?php endif; ?>

                                    <?php if($order['shipping_status'] === 'Completed' && $order['delivery_status'] !== 'Delivered'): ?>
                                        <form method="post" action="customer-order-confirm-receipt.php">
                                            <?php $csrf->echoInputField(); ?>
                                            <input type="hidden" name="payment_id" value="<?php echo $paymentId; ?>">
                                            <button type="submit" class="btn btn-success btn-sm" style="margin-top:10px;">Confirm Receipt</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    <?php endif; ?>

                        <div class="pagination" style="overflow: hidden;">
                        <?php echo $pagination; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Copy AWB tracking number functionality
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.copy-awb-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var awb = this.getAttribute('data-awb');
            if(navigator.clipboard) {
                navigator.clipboard.writeText(awb).then(function() {
                    alert('Tracking number copied to clipboard!');
                }).catch(function(err) {
                    console.error('Failed to copy: ', err);
                    // Fallback for older browsers
                    var textArea = document.createElement("textarea");
                    textArea.value = awb;
                    document.body.appendChild(textArea);
                    textArea.focus();
                    textArea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textArea);
                    alert('Tracking number copied to clipboard!');
                });
            } else {
                // Fallback for older browsers
                var textArea = document.createElement("textarea");
                textArea.value = awb;
                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                alert('Tracking number copied to clipboard!');
            }
        });
    });
});
</script>

<?php require_once('footer.php'); ?>