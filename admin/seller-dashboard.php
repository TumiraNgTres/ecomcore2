<?php require_once('header.php'); ?>
<?php require_once('../inc/SellerPerformanceHelper.php'); ?>

<?php
// Filters: default last 90 days, allow override via GET.
$statusFilter = isset($_GET['status']) && $_GET['status'] !== '' ? $_GET['status'] : '';
$range = isset($_GET['range']) && $_GET['range'] !== '' ? (int)$_GET['range'] : 90;
$range = $range > 0 ? $range : 90;

$dateTo = date('Y-m-d');
$dateFrom = date('Y-m-d', strtotime("-{$range} days"));

// Helper where clauses
$statusSql = '';
$statusParams = [];
if ($statusFilter !== '') {
    $statusSql = ' AND s.seller_status = ?';
    $statusParams[] = $statusFilter;
}

// Summary totals for cards
$statement = $pdo->prepare("
    SELECT 
        SUM(o.quantity * o.unit_price) AS gross_sales,
        COUNT(DISTINCT o.payment_id) AS orders_count,
        SUM(o.quantity) AS items_sold,
        COUNT(DISTINCT p.seller_id) AS active_sellers
    FROM tbl_payment pay
    JOIN tbl_order o ON pay.payment_id = o.payment_id
    JOIN tbl_product p ON o.product_id = p.p_id
    JOIN tbl_seller s ON p.seller_id = s.seller_id
    WHERE pay.payment_status = 'Completed'
      AND pay.payment_date BETWEEN ? AND ?
      {$statusSql}
");
$statement->execute(array_merge([$dateFrom, $dateTo], $statusParams));
$summary = $statement->fetch(PDO::FETCH_ASSOC);

// 30-day window for trend comparison
$trendFrom = date('Y-m-d', strtotime("-30 days"));
$trendStmt = $pdo->prepare("
    SELECT 
        SUM(o.quantity * o.unit_price) AS gross_sales_30,
        COUNT(DISTINCT o.payment_id) AS orders_30
    FROM tbl_payment pay
    JOIN tbl_order o ON pay.payment_id = o.payment_id
    JOIN tbl_product p ON o.product_id = p.p_id
    JOIN tbl_seller s ON p.seller_id = s.seller_id
    WHERE pay.payment_status = 'Completed'
      AND pay.payment_date BETWEEN ? AND ?
      {$statusSql}
");
$trendStmt->execute(array_merge([$trendFrom, $dateTo], $statusParams));
$trend = $trendStmt->fetch(PDO::FETCH_ASSOC);

// Per-seller metrics
$sellerStmt = $pdo->prepare("
    SELECT 
        s.seller_id,
        s.seller_name,
        s.seller_email,
        s.seller_status,
        s.created_at,
        SUM(o.quantity * o.unit_price) AS gross_sales,
        COUNT(DISTINCT o.payment_id) AS orders_count,
        SUM(o.quantity) AS items_sold,
        MAX(pay.payment_date) AS last_order_date,
        SUM(CASE WHEN pay.payment_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) THEN o.quantity * o.unit_price ELSE 0 END) AS gross_30,
        SUM(CASE WHEN pay.payment_date >= DATE_SUB(CURDATE(), INTERVAL 90 DAY) THEN o.quantity * o.unit_price ELSE 0 END) AS gross_90
    FROM tbl_payment pay
    JOIN tbl_order o ON pay.payment_id = o.payment_id
    JOIN tbl_product p ON o.product_id = p.p_id
    JOIN tbl_seller s ON p.seller_id = s.seller_id
    WHERE pay.payment_status = 'Completed'
      AND pay.payment_date BETWEEN ? AND ?
      {$statusSql}
    GROUP BY s.seller_id, s.seller_name, s.seller_email, s.seller_status, s.created_at
    ORDER BY gross_sales DESC
");
$sellerStmt->execute(array_merge([$dateFrom, $dateTo], $statusParams));
$sellers = $sellerStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Seller Performance</h1>
        <small>Performance and earnings dashboard (<?php echo htmlspecialchars($dateFrom); ?> to <?php echo htmlspecialchars($dateTo); ?>)</small>
    </div>
</section>

<section class="content">
    <div class="row" style="margin-bottom: 15px;">
        <div class="col-md-12">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Filters</h3>
                </div>
                <div class="box-body">
                    <form method="get" class="form-inline">
                        <div class="form-group">
                            <label for="range">Range (days)&nbsp;</label>
                            <select name="range" id="range" class="form-control">
                                <?php foreach ([30, 60, 90, 180, 365] as $opt): ?>
                                    <option value="<?php echo $opt; ?>" <?php if($range == $opt) echo 'selected'; ?>>Last <?php echo $opt; ?> days</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group" style="margin-left: 10px;">
                            <label for="status">Status&nbsp;</label>
                            <select name="status" id="status" class="form-control">
                                <option value="">All</option>
                                <option value="1" <?php if($statusFilter==='1') echo 'selected'; ?>>Active</option>
                                <option value="0" <?php if($statusFilter==='0') echo 'selected'; ?>>Pending</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary" style="margin-left: 10px;">Apply</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-green">
                <div class="inner">
                    <h3>P<?php echo number_format($summary['gross_sales'] ?: 0, 2); ?></h3>
                    <p>Gross Sales</p>
                </div>
                <div class="icon">
                    <i class="ionicons ion-cash"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-aqua">
                <div class="inner">
                    <h3><?php echo $summary['orders_count'] ?: 0; ?></h3>
                    <p>Completed Orders</p>
                </div>
                <div class="icon">
                    <i class="ionicons ion-clipboard"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h3><?php echo $summary['items_sold'] ?: 0; ?></h3>
                    <p>Items Sold</p>
                </div>
                <div class="icon">
                    <i class="ionicons ion-pricetags"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-purple">
                <div class="inner">
                    <?php
                        $aov = ($summary['orders_count'] ?: 0) > 0 ? ($summary['gross_sales'] / $summary['orders_count']) : 0;
                    ?>
                    <h3>P<?php echo number_format($aov, 2); ?></h3>
                    <p>Avg Order Value</p>
                </div>
                <div class="icon">
                    <i class="ionicons ion-podium"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Per Seller Performance</h3>
                </div>
                <div class="box-body table-responsive">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Seller</th>
                                <th>Status</th>
                                <th>Performance</th>
                                <th>Gross Sales</th>
                                <th>Orders</th>
                                <th>Items Sold</th>
                                <th>Avg Order Value</th>
                                <th>30d vs 90d</th>
                                <th>Last Order</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $perfHelper = new SellerPerformanceHelper($pdo); // Create once before loop
                            $i = 0; 
                            foreach ($sellers as $seller): $i++; 
                                $avg = ($seller['orders_count'] ?: 0) > 0 ? ($seller['gross_sales'] / $seller['orders_count']) : 0;
                                $trendText = '—';
                                if ($seller['gross_90'] > 0) {
                                    $trendVal = $seller['gross_30'] - ($seller['gross_90'] - $seller['gross_30']);
                                    $trendText = ($trendVal >= 0 ? '+' : '').number_format($trendVal, 2);
                                }
                            ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($seller['seller_name']); ?></strong><br>
                                    <small><?php echo htmlspecialchars($seller['seller_email']); ?></small><br>
                                    <small>ID: <?php echo $seller['seller_id']; ?></small>
                                </td>
                                <td>
                                    <?php if($seller['seller_status'] == 1): ?>
                                        <span class="label label-success">Active</span>
                                    <?php else: ?>
                                        <span class="label label-warning">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    $score = $perfHelper->calculatePerformanceScore($seller['seller_id']);
                                    $badge = $perfHelper->getPerformanceBadge($score);
                                    ?>
                                    <span class="label" style="background: <?php echo $badge['bg']; ?>; color: #fff;" title="Performance Score: <?php echo $score; ?>%">
                                        <i class="fa <?php echo $badge['icon']; ?>"></i> <?php echo $badge['name']; ?> (<?php echo $score; ?>%)
                                    </span>
                                </td>
                                <td>P<?php echo number_format($seller['gross_sales'], 2); ?></td>
                                <td><?php echo $seller['orders_count']; ?></td>
                                <td><?php echo $seller['items_sold']; ?></td>
                                <td>P<?php echo number_format($avg, 2); ?></td>
                                <td><?php echo $trendText; ?></td>
                                <td><?php echo $seller['last_order_date'] ? date('M j, Y', strtotime($seller['last_order_date'])) : '—'; ?></td>
                                <td>
                                    <a href="product.php?seller_id=<?php echo $seller['seller_id']; ?>" class="btn btn-xs btn-info" style="width:100%;margin-bottom:4px;">Products</a>
                                    <a href="order.php?seller_id=<?php echo $seller['seller_id']; ?>" class="btn btn-xs btn-primary" style="width:100%;">Orders</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once('footer.php'); ?>

