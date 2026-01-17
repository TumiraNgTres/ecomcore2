<?php require_once('header.php'); ?>

<?php
require_once('inc/CSRF_Protect.php');
require_once('inc/inventory-helpers.php');

$csrf = new CSRF_Protect();
$seller_id = $_SESSION['seller']['seller_id'];

$error_message = '';
$success_message = '';

// Get period filter
$period = isset($_GET['period']) ? $_GET['period'] : 'monthly';

// Calculate sales data for last 12 months
$statement = $pdo->prepare("SELECT 
    DATE_FORMAT(tp.payment_date, '%Y-%m') as month,
    COUNT(DISTINCT tp.payment_id) as order_count,
    SUM(tor.quantity) as total_quantity,
    SUM(tor.quantity * tor.unit_price) as total_revenue
FROM tbl_payment tp
JOIN tbl_order tor ON tp.payment_id = tor.payment_id
JOIN tbl_product tpr ON tor.product_id = tpr.p_id
WHERE tpr.seller_id = ? AND tp.payment_status = 'Completed'
AND tp.payment_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
GROUP BY DATE_FORMAT(tp.payment_date, '%Y-%m')
ORDER BY month ASC");
$statement->execute(array($seller_id));
$monthly_sales = $statement->fetchAll(PDO::FETCH_ASSOC);

// Get top selling products
$statement = $pdo->prepare("SELECT 
    tp.p_id,
    tp.p_name,
    tp.p_featured_photo,
    tp.p_current_price,
    SUM(tor.quantity) as total_sold,
    SUM(tor.quantity * tor.unit_price) as total_revenue,
    AVG(tor.quantity) as avg_order_quantity
FROM tbl_product tp
JOIN tbl_order tor ON tp.p_id = tor.product_id
JOIN tbl_payment tpay ON tor.payment_id = tpay.payment_id
WHERE tp.seller_id = ? AND tpay.payment_status = 'Completed'
AND tpay.payment_date >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
GROUP BY tp.p_id
ORDER BY total_sold DESC
LIMIT 10");
$statement->execute(array($seller_id));
$top_products = $statement->fetchAll(PDO::FETCH_ASSOC);

// Get products with inventory and sales data for forecasting
$statement = $pdo->prepare("SELECT 
    tp.p_id,
    tp.p_name,
    tp.p_featured_photo,
    COALESCE(tsi.quantity, tp.p_qty, 0) as current_stock,
    COALESCE(tsi.min_stock_level, 10) as min_stock_level,
    COALESCE(tsi.reorder_point, 20) as reorder_point,
    COALESCE(sales_data.total_sold_3m, 0) as total_sold_3m,
    COALESCE(sales_data.avg_monthly_sales, 0) as avg_monthly_sales,
    CASE 
        WHEN COALESCE(sales_data.avg_monthly_sales, 0) > 0 THEN 
            CEIL(COALESCE(tsi.quantity, tp.p_qty, 0) / COALESCE(sales_data.avg_monthly_sales, 1))
        ELSE 999
    END as months_of_stock
FROM tbl_product tp
LEFT JOIN tbl_seller_inventory tsi ON tp.p_id = tsi.product_id AND tsi.seller_id = ? AND tsi.location_type = 'seller_warehouse'
LEFT JOIN (
    SELECT 
        tor.product_id,
        SUM(tor.quantity) as total_sold_3m,
        AVG(monthly_sales.quantity) as avg_monthly_sales
    FROM tbl_order tor
    JOIN tbl_payment tpay ON tor.payment_id = tpay.payment_id
    JOIN (
        SELECT 
            product_id,
            DATE_FORMAT(tpay.payment_date, '%Y-%m') as month,
            SUM(quantity) as quantity
        FROM tbl_order tor2
        JOIN tbl_payment tpay ON tor2.payment_id = tpay.payment_id
        WHERE tpay.payment_status = 'Completed'
        AND tpay.payment_date >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
        GROUP BY product_id, DATE_FORMAT(tpay.payment_date, '%Y-%m')
    ) monthly_sales ON tor.product_id = monthly_sales.product_id
    WHERE tpay.payment_status = 'Completed'
    AND tpay.payment_date >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
    GROUP BY tor.product_id
) sales_data ON tp.p_id = sales_data.product_id
WHERE tp.seller_id = ? AND tp.p_is_active = 1
ORDER BY months_of_stock ASC, total_sold_3m DESC");
$statement->execute(array($seller_id, $seller_id));
$forecast_products = $statement->fetchAll(PDO::FETCH_ASSOC);

// Get low stock products needing reorder
$low_stock_products = array();
foreach($forecast_products as $product) {
    if($product['current_stock'] <= $product['reorder_point']) {
        $recommended_qty = max($product['reorder_point'] * 2, $product['avg_monthly_sales'] * 2);
        $product['recommended_order'] = $recommended_qty;
        $low_stock_products[] = $product;
    }
}
?>

<?php
outputSafeAlert($error_message, 'error');
outputSafeAlert($success_message, 'success');
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Sales Forecasting & Analytics</h1>
	</div>
</section>

<section class="content">
	<!-- Summary Cards -->
	<div class="row">
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-aqua">
				<div class="inner">
					<h3><?php echo count($monthly_sales); ?></h3>
					<p>Months of Data</p>
				</div>
				<div class="icon">
					<i class="ionicons ion-stats-bars"></i>
				</div>
			</div>
		</div>
		
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-green">
				<div class="inner">
					<h3><?php echo count($top_products); ?></h3>
					<p>Top Products</p>
				</div>
				<div class="icon">
					<i class="ionicons ion-ios-star"></i>
				</div>
			</div>
		</div>
		
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-yellow">
				<div class="inner">
					<h3><?php echo count($low_stock_products); ?></h3>
					<p>Reorder Needed</p>
				</div>
				<div class="icon">
					<i class="ionicons ion-alert-circled"></i>
				</div>
			</div>
		</div>
		
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-red">
				<div class="inner">
					<h3><?php 
						$total_revenue = 0;
						foreach($monthly_sales as $sale) {
							$total_revenue += $sale['total_revenue'];
						}
						echo 'P' . number_format($total_revenue, 2);
					?></h3>
					<p>12-Month Revenue</p>
				</div>
				<div class="icon">
					<i class="ionicons ion-cash"></i>
				</div>
			</div>
		</div>
	</div>

	<!-- Sales Trend Chart -->
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Sales Trend (Last 12 Months)</h3>
				</div>
				<div class="box-body">
					<?php if(count($monthly_sales) > 0): ?>
						<canvas id="salesChart" style="height:250px;"></canvas>
					<?php else: ?>
						<div class="alert alert-info text-center">
							<p>No sales data available for the last 12 months.</p>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<!-- Reorder Recommendations -->
	<?php if(count($low_stock_products) > 0): ?>
	<div class="row">
		<div class="col-md-12">
			<div class="box box-warning">
				<div class="box-header with-border">
					<h3 class="box-title">Reorder Recommendations</h3>
				</div>
				<div class="box-body table-responsive">
					<table class="table table-bordered table-hover table-striped">
						<thead>
							<tr>
								<th>Product</th>
								<th>Current Stock</th>
								<th>Avg Monthly Sales</th>
								<th>Months of Stock</th>
								<th>Reorder Point</th>
								<th>Recommended Order</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach($low_stock_products as $product): ?>
								<tr>
									<td>
										<img src="../assets/uploads/<?php echo $product['p_featured_photo']; ?>" alt="<?php echo htmlspecialchars($product['p_name']); ?>" style="width:50px;height:50px;object-fit:cover;margin-right:10px;">
										<?php echo htmlspecialchars($product['p_name']); ?>
									</td>
									<td><span class="label label-danger"><?php echo number_format($product['current_stock']); ?></span></td>
									<td><?php echo number_format($product['avg_monthly_sales'], 1); ?></td>
									<td>
										<?php 
										$months = $product['months_of_stock'];
										if($months < 1) {
											echo '<span class="label label-danger">Less than 1 month</span>';
										} elseif($months < 2) {
											echo '<span class="label label-warning">' . number_format($months, 1) . ' months</span>';
										} else {
											echo '<span class="label label-info">' . number_format($months, 1) . ' months</span>';
										}
										?>
									</td>
									<td><?php echo $product['reorder_point']; ?></td>
									<td><strong><?php echo number_format($product['recommended_order']); ?></strong></td>
									<td>
										<a href="inventory-shipment-add.php" class="btn btn-primary btn-xs">Create Shipment</a>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<!-- Top Selling Products -->
	<div class="row">
		<div class="col-md-12">
			<div class="box box-success">
				<div class="box-header with-border">
					<h3 class="box-title">Top Selling Products (Last 3 Months)</h3>
				</div>
				<div class="box-body table-responsive">
					<?php if(count($top_products) > 0): ?>
						<table class="table table-bordered table-hover table-striped">
							<thead>
								<tr>
									<th>#</th>
									<th>Product</th>
									<th>Total Sold</th>
									<th>Avg Order Qty</th>
									<th>Total Revenue</th>
									<th>Performance</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 0;
								foreach($top_products as $product):
									$i++;
								?>
									<tr>
										<td><?php echo $i; ?></td>
										<td>
											<img src="../assets/uploads/<?php echo $product['p_featured_photo']; ?>" alt="<?php echo htmlspecialchars($product['p_name']); ?>" style="width:50px;height:50px;object-fit:cover;margin-right:10px;">
											<?php echo htmlspecialchars($product['p_name']); ?>
										</td>
										<td><strong><?php echo number_format($product['total_sold']); ?></strong></td>
										<td><?php echo number_format($product['avg_order_quantity'], 1); ?></td>
										<td>P<?php echo number_format($product['total_revenue'], 2); ?></td>
										<td>
											<?php if($i <= 3): ?>
												<span class="label label-success">Top Performer</span>
											<?php elseif($i <= 5): ?>
												<span class="label label-info">Good</span>
											<?php else: ?>
												<span class="label label-default">Average</span>
											<?php endif; ?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					<?php else: ?>
						<div class="alert alert-info text-center">
							<p>No sales data available for the last 3 months.</p>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<!-- Inventory Forecast -->
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Inventory Forecast & Analysis</h3>
				</div>
				<div class="box-body table-responsive">
					<table id="example1" class="table table-bordered table-hover table-striped">
						<thead>
							<tr>
								<th>Product</th>
								<th>Current Stock</th>
								<th>Avg Monthly Sales</th>
								<th>Months of Stock</th>
								<th>Status</th>
								<th>Recommendation</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach($forecast_products as $product): ?>
								<tr>
									<td>
										<img src="../assets/uploads/<?php echo $product['p_featured_photo']; ?>" alt="<?php echo htmlspecialchars($product['p_name']); ?>" style="width:50px;height:50px;object-fit:cover;margin-right:10px;">
										<?php echo htmlspecialchars($product['p_name']); ?>
									</td>
									<td><?php echo number_format($product['current_stock']); ?></td>
									<td><?php echo number_format($product['avg_monthly_sales'], 1); ?></td>
									<td>
										<?php 
										$months = $product['months_of_stock'];
										if($months < 1) {
											echo '<span class="label label-danger">' . number_format($months, 1) . '</span>';
										} elseif($months < 2) {
											echo '<span class="label label-warning">' . number_format($months, 1) . '</span>';
										} elseif($months < 6) {
											echo '<span class="label label-info">' . number_format($months, 1) . '</span>';
										} else {
											echo '<span class="label label-success">' . number_format($months, 1) . '</span>';
										}
										?>
									</td>
									<td>
										<?php if($product['current_stock'] <= $product['min_stock_level']): ?>
											<span class="label label-danger">Critical</span>
										<?php elseif($product['current_stock'] <= $product['reorder_point']): ?>
											<span class="label label-warning">Reorder</span>
										<?php elseif($months < 2): ?>
											<span class="label label-info">Monitor</span>
										<?php else: ?>
											<span class="label label-success">Healthy</span>
										<?php endif; ?>
									</td>
									<td>
										<?php if($product['current_stock'] <= $product['reorder_point']): ?>
											<strong>Reorder Now</strong>
										<?php elseif($months < 2): ?>
											Plan reorder soon
										<?php else: ?>
											<span class="text-muted">Stock sufficient</span>
										<?php endif; ?>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if(count($monthly_sales) > 0): ?>
var ctx = document.getElementById('salesChart').getContext('2d');
var salesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: [<?php echo implode(',', array_map(function($sale) { return "'" . date('M Y', strtotime($sale['month'] . '-01')) . "'"; }, $monthly_sales)); ?>],
        datasets: [{
            label: 'Units Sold',
            data: [<?php echo implode(',', array_column($monthly_sales, 'total_quantity')); ?>],
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1
        }, {
            label: 'Orders',
            data: [<?php echo implode(',', array_column($monthly_sales, 'order_count')); ?>],
            borderColor: 'rgb(255, 99, 132)',
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
<?php endif; ?>
</script>

<?php require_once('footer.php'); ?>

