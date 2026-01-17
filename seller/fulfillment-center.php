<?php require_once('header.php'); ?>

<?php
require_once('inc/CSRF_Protect.php');
require_once('inc/inventory-helpers.php');

$csrf = new CSRF_Protect();
$seller_id = $_SESSION['seller']['seller_id'];

$error_message = '';
$success_message = '';

// Get all fulfillment centers
$statement = $pdo->prepare("SELECT * FROM tbl_fulfillment_center WHERE center_status=1 ORDER BY center_name ASC");
$statement->execute();
$fulfillment_centers = $statement->fetchAll(PDO::FETCH_ASSOC);

// Get seller's inventory at each fulfillment center
$statement = $pdo->prepare("SELECT 
    tfc.center_id,
    tfc.center_name,
    COUNT(DISTINCT tsi.product_id) as product_count,
    SUM(tsi.quantity) as total_quantity
FROM tbl_fulfillment_center tfc
LEFT JOIN tbl_seller_inventory tsi ON tfc.center_id = tsi.location_id AND tsi.seller_id = ? AND tsi.location_type = 'fulfillment_center'
WHERE tfc.center_status = 1
GROUP BY tfc.center_id, tfc.center_name
ORDER BY tfc.center_name ASC");
$statement->execute(array($seller_id));
$center_inventory = $statement->fetchAll(PDO::FETCH_ASSOC);

// Create a lookup array for inventory data
$inventory_lookup = array();
foreach($center_inventory as $row) {
    $inventory_lookup[$row['center_id']] = $row;
}
?>

<?php
outputSafeAlert($error_message, 'error');
outputSafeAlert($success_message, 'success');
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Fulfillment Centers</h1>
	</div>
	<div class="content-header-right">
		<a href="inventory-shipment-add.php" class="btn btn-primary btn-sm">Create Shipment</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Available Fulfillment Centers</h3>
				</div>
				<div class="box-body">
					<?php if(count($fulfillment_centers) == 0): ?>
						<div class="alert alert-info text-center" style="margin: 20px;">
							<h4>No Fulfillment Centers Available</h4>
							<p>There are no active fulfillment centers at this time.</p>
						</div>
					<?php else: ?>
						<div class="row">
							<?php foreach($fulfillment_centers as $center): 
								$inventory_data = isset($inventory_lookup[$center['center_id']]) ? $inventory_lookup[$center['center_id']] : null;
							?>
								<div class="col-md-4">
									<div class="box box-primary">
										<div class="box-header with-border">
											<h3 class="box-title"><?php echo htmlspecialchars($center['center_name']); ?></h3>
										</div>
										<div class="box-body">
											<p><strong>Address:</strong><br>
											<?php echo htmlspecialchars($center['center_address']); ?><br>
											<?php echo htmlspecialchars($center['center_city']); ?>, <?php echo htmlspecialchars($center['center_state']); ?><br>
											<?php echo htmlspecialchars($center['center_country']); ?></p>
											
											<?php if($center['center_phone']): ?>
												<p><strong>Phone:</strong> <?php echo htmlspecialchars($center['center_phone']); ?></p>
											<?php endif; ?>
											
											<?php if($center['center_email']): ?>
												<p><strong>Email:</strong> <?php echo htmlspecialchars($center['center_email']); ?></p>
											<?php endif; ?>
											
											<hr>
											
											<h4>Your Inventory at This Center</h4>
											<?php if($inventory_data && $inventory_data['product_count'] > 0): ?>
												<p><strong>Products:</strong> <?php echo $inventory_data['product_count']; ?></p>
												<p><strong>Total Quantity:</strong> <?php echo number_format($inventory_data['total_quantity']); ?> units</p>
												<a href="inventory-management.php?center_id=<?php echo $center['center_id']; ?>" class="btn btn-info btn-sm">View Inventory</a>
											<?php else: ?>
												<p class="text-muted">No inventory at this center yet.</p>
												<a href="inventory-shipment-add.php?center_id=<?php echo $center['center_id']; ?>" class="btn btn-primary btn-sm">Send Inventory</a>
											<?php endif; ?>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php require_once('footer.php'); ?>

