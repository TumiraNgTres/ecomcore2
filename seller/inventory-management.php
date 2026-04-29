<?php require_once('header.php'); ?>

<?php
require_once('inc/CSRF_Protect.php');
require_once('inc/inventory-helpers.php');

$csrf = new CSRF_Protect();
$seller_id = $_SESSION['seller']['seller_id'];
$center_id = isset($_GET['center_id']) ? (int)$_GET['center_id'] : 0;

$error_message = '';
$restock_success = isset($_GET['restock_success']) && $_GET['restock_success'] == 1;

// Get filter
$location_filter = isset($_GET['location']) ? $_GET['location'] : 'all';

// Get inventory summary
$statement = $pdo->prepare("SELECT 
    location_type,
    COUNT(DISTINCT product_id) as product_count,
    SUM(quantity) as total_quantity,
    SUM(reserved_quantity) as total_reserved,
    SUM(CASE WHEN quantity <= min_stock_level THEN 1 ELSE 0 END) as low_stock_count
FROM tbl_seller_inventory
WHERE seller_id = ?
GROUP BY location_type");
$statement->execute(array($seller_id));
$inventory_summary = $statement->fetchAll(PDO::FETCH_ASSOC);

$warehouse_summary = null;
$fulfillment_summary = null;
foreach($inventory_summary as $summary) {
    if($summary['location_type'] == LOCATION_SELLER_WAREHOUSE) {
        $warehouse_summary = $summary;
    } else {
        $fulfillment_summary = $summary;
    }
}

// Get low stock products
$statement = $pdo->prepare("SELECT 
    tsi.*,
    tp.p_name,
    tp.p_featured_photo,
    tp.p_current_price,
    tfc.center_name,
    CASE 
        WHEN tsi.location_type = ? THEN 'Seller Warehouse'
        ELSE CONCAT('FC: ', tfc.center_name)
    END as location_name
FROM tbl_seller_inventory tsi
JOIN tbl_product tp ON tsi.product_id = tp.p_id
LEFT JOIN tbl_fulfillment_center tfc ON tsi.location_id = tfc.center_id AND tsi.location_type = ?
WHERE tsi.seller_id = ? AND tsi.quantity <= tsi.min_stock_level
ORDER BY (tsi.quantity - tsi.min_stock_level) ASC, tp.p_name ASC");
$statement->execute(array(LOCATION_SELLER_WAREHOUSE, LOCATION_FULFILLMENT_CENTER, $seller_id));
$low_stock_products = $statement->fetchAll(PDO::FETCH_ASSOC);

// Get all inventory with filters
$sql = "SELECT 
    tsi.*,
    tp.p_name,
    tp.p_featured_photo,
    tp.p_current_price,
    tfc.center_name,
    CASE 
        WHEN tsi.location_type = ? THEN 'Seller Warehouse'
        ELSE CONCAT('FC: ', tfc.center_name)
    END as location_name
FROM tbl_seller_inventory tsi
JOIN tbl_product tp ON tsi.product_id = tp.p_id
LEFT JOIN tbl_fulfillment_center tfc ON tsi.location_id = tfc.center_id AND tsi.location_type = ?
WHERE tsi.seller_id = ?";

$params = array(LOCATION_SELLER_WAREHOUSE, LOCATION_FULFILLMENT_CENTER, $seller_id);

if($location_filter == 'warehouse') {
    $sql .= " AND tsi.location_type = ?";
    $params[] = LOCATION_SELLER_WAREHOUSE;
} elseif($location_filter == 'fulfillment') {
    $sql .= " AND tsi.location_type = ?";
    $params[] = LOCATION_FULFILLMENT_CENTER;
}

if($center_id > 0) {
    $sql .= " AND tsi.location_id = ? AND tsi.location_type = ?";
    $params[] = $center_id;
    $params[] = LOCATION_FULFILLMENT_CENTER;
}

$sql .= " ORDER BY tp.p_name ASC, tsi.location_type ASC";

$statement = $pdo->prepare($sql);
$statement->execute($params);
$inventory_list = $statement->fetchAll(PDO::FETCH_ASSOC);

// Get fulfillment centers for filter
$fulfillment_centers = getFulfillmentCenters($pdo);
?>

<?php outputSafeAlert($error_message, 'error'); ?>
<?php if ($restock_success): ?>
<div class="alert alert-success alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <i class="icon fa fa-check-circle"></i> <strong>Stock Updated!</strong> The warehouse inventory has been restocked successfully.
</div>
<?php endif; ?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Inventory Management</h1>
	</div>
	<div class="content-header-right">
		<a href="inventory-shipment-add.php" class="btn btn-primary btn-sm">Create Shipment</a>
	</div>
</section>

<section class="content">
	<!-- Summary Boxes -->
	<div class="row">
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-aqua">
				<div class="inner">
					<h3><?php echo $warehouse_summary ? number_format($warehouse_summary['total_quantity']) : '0'; ?></h3>
					<p>Warehouse Stock</p>
				</div>
				<div class="icon">
					<i class="ionicons ion-ios-box"></i>
				</div>
				<a href="inventory-management.php?location=warehouse" class="small-box-footer">View Details <i class="fa fa-arrow-circle-right"></i></a>
			</div>
		</div>
		
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-green">
				<div class="inner">
					<h3><?php echo $fulfillment_summary ? number_format($fulfillment_summary['total_quantity']) : '0'; ?></h3>
					<p>Fulfillment Centers</p>
				</div>
				<div class="icon">
					<i class="ionicons ion-ios-cart"></i>
				</div>
				<a href="inventory-management.php?location=fulfillment" class="small-box-footer">View Details <i class="fa fa-arrow-circle-right"></i></a>
			</div>
		</div>
		
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-yellow">
				<div class="inner">
					<h3><?php echo count($low_stock_products); ?></h3>
					<p>Low Stock Alerts</p>
				</div>
				<div class="icon">
					<i class="ionicons ion-alert-circled"></i>
				</div>
				<a href="#low-stock" class="small-box-footer">View Details <i class="fa fa-arrow-circle-right"></i></a>
			</div>
		</div>
		
		<div class="col-lg-3 col-xs-6">
			<div class="small-box bg-red">
				<div class="inner">
					<h3><?php echo $warehouse_summary ? number_format($warehouse_summary['total_reserved']) : '0'; ?></h3>
					<p>Reserved Quantity</p>
				</div>
				<div class="icon">
					<i class="ionicons ion-locked"></i>
				</div>
				<a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
			</div>
		</div>
	</div>

	<!-- Filters -->
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Filters</h3>
				</div>
				<div class="box-body">
					<form method="get" action="">
						<div class="row">
							<div class="col-md-4">
								<label>Location</label>
								<select name="location" class="form-control">
									<option value="all" <?php echo $location_filter == 'all' ? 'selected' : ''; ?>>All Locations</option>
									<option value="warehouse" <?php echo $location_filter == 'warehouse' ? 'selected' : ''; ?>>Seller Warehouse</option>
									<option value="fulfillment" <?php echo $location_filter == 'fulfillment' ? 'selected' : ''; ?>>Fulfillment Centers</option>
								</select>
							</div>
							<div class="col-md-4">
								<label>Fulfillment Center</label>
								<select name="center_id" class="form-control">
									<option value="">All Centers</option>
									<?php foreach($fulfillment_centers as $center): ?>
										<option value="<?php echo $center['center_id']; ?>" <?php echo $center_id == $center['center_id'] ? 'selected' : ''; ?>>
											<?php echo htmlspecialchars($center['center_name']); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="col-md-4">
								<label>&nbsp;</label><br>
								<button type="submit" class="btn btn-primary">Filter</button>
								<a href="inventory-management.php" class="btn btn-default">Reset</a>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<!-- Low Stock Alerts -->
	<?php if(count($low_stock_products) > 0): ?>
	<div class="row" id="low-stock">
		<div class="col-md-12">
			<div class="box box-warning">
				<div class="box-header with-border">
					<h3 class="box-title">Low Stock Alerts</h3>
				</div>
				<div class="box-body table-responsive">
					<table class="table table-bordered table-hover table-striped">
						<thead>
							<tr>
								<th>Product</th>
								<th>Location</th>
								<th>Current Stock</th>
								<th>Min Level</th>
								<th>Reorder Point</th>
								<th>Status</th>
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
									<td><?php echo htmlspecialchars($product['location_name']); ?></td>
									<td><span class="label label-danger"><?php echo $product['quantity']; ?></span></td>
									<td><?php echo $product['min_stock_level']; ?></td>
									<td><?php echo $product['reorder_point']; ?></td>
									<td>
										<?php if($product['quantity'] <= 0): ?>
											<span class="label label-danger">Out of Stock</span>
										<?php elseif($product['quantity'] < $product['reorder_point']): ?>
											<span class="label label-warning">Reorder Needed</span>
										<?php else: ?>
											<span class="label label-info">Low Stock</span>
										<?php endif; ?>
									</td>
									<td>
										<a href="reorder-stock.php?product_id=<?php echo $product['product_id']; ?>" class="btn btn-<?php echo $product['quantity'] <= 0 ? 'danger' : 'warning'; ?> btn-xs">
											<i class="fa fa-plus-circle"></i> Restock
										</a>
										<a href="inventory-shipment-add.php" class="btn btn-primary btn-xs" style="margin-top:3px;">
											<i class="fa fa-truck"></i> Ship to FC
										</a>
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

	<!-- Inventory List -->
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Inventory List</h3>
				</div>
				<div class="box-body table-responsive">
					<?php if(count($inventory_list) == 0): ?>
						<div class="alert alert-info text-center" style="margin: 20px;">
							<h4>No Inventory Found</h4>
							<p>You don't have any inventory tracked yet. Start by creating a shipment to a fulfillment center or adding products to your warehouse.</p>
							<a href="inventory-shipment-add.php" class="btn btn-primary">Create Shipment</a>
						</div>
					<?php else: ?>
						<table id="example1" class="table table-bordered table-hover table-striped">
							<thead>
								<tr>
									<th>#</th>
									<th>Product</th>
									<th>Location</th>
									<th>Available</th>
									<th>Reserved</th>
									<th>Total</th>
									<th>Min Level</th>
									<th>Reorder Point</th>
									<th>Status</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 0;
								foreach($inventory_list as $item):
									$i++;
									$available = $item['quantity'] - $item['reserved_quantity'];
								?>
									<tr>
										<td><?php echo $i; ?></td>
										<td>
											<img src="../assets/uploads/<?php echo $item['p_featured_photo']; ?>" alt="<?php echo htmlspecialchars($item['p_name']); ?>" style="width:50px;height:50px;object-fit:cover;margin-right:10px;">
											<?php echo htmlspecialchars($item['p_name']); ?>
										</td>
										<td><?php echo htmlspecialchars($item['location_name']); ?></td>
										<td><strong><?php echo number_format($available); ?></strong></td>
										<td><?php echo number_format($item['reserved_quantity']); ?></td>
										<td><?php echo number_format($item['quantity']); ?></td>
										<td><?php echo $item['min_stock_level']; ?></td>
										<td><?php echo $item['reorder_point']; ?></td>
										<td>
											<?php if($item['quantity'] <= 0): ?>
												<span class="label label-danger">Out of Stock</span>
											<?php elseif($item['quantity'] <= $item['min_stock_level']): ?>
												<span class="label label-warning">Low Stock</span>
											<?php elseif($item['quantity'] <= $item['reorder_point']): ?>
												<span class="label label-info">Reorder Soon</span>
											<?php else: ?>
												<span class="label label-success">In Stock</span>
											<?php endif; ?>
										</td>
										<td>
											<?php if($item['location_type'] == LOCATION_SELLER_WAREHOUSE): ?>
												<a href="reorder-stock.php?product_id=<?php echo $item['product_id']; ?>" class="btn btn-<?php echo $item['quantity'] <= $item['min_stock_level'] ? 'warning' : 'default'; ?> btn-xs">
													<i class="fa fa-plus-circle"></i> Restock
												</a>
											<?php else: ?>
												<a href="inventory-shipment-add.php" class="btn btn-primary btn-xs">
													<i class="fa fa-truck"></i> New Shipment
												</a>
											<?php endif; ?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php require_once('footer.php'); ?>

