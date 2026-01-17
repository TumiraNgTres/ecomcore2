<?php require_once('header.php'); ?>

<?php
require_once('inc/CSRF_Protect.php');
require_once('inc/inventory-helpers.php');

$csrf = new CSRF_Protect();
$seller_id = $_SESSION['seller']['seller_id'];

$error_message = '';
$success_message = '';

// Get all shipments for this seller
$statement = $pdo->prepare("SELECT 
    tfs.*,
    tfc.center_name,
    COUNT(tfsi.item_id) as item_count,
    SUM(tfsi.quantity) as total_quantity,
    SUM(tfsi.received_quantity) as total_received
FROM tbl_fulfillment_shipment tfs
JOIN tbl_fulfillment_center tfc ON tfs.fulfillment_center_id = tfc.center_id
LEFT JOIN tbl_fulfillment_shipment_item tfsi ON tfs.shipment_id = tfsi.shipment_id
WHERE tfs.seller_id = ?
GROUP BY tfs.shipment_id
ORDER BY tfs.shipment_date DESC, tfs.created_at DESC");
$statement->execute(array($seller_id));
$shipments = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<?php
outputSafeAlert($error_message, 'error');
outputSafeAlert($success_message, 'success');
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Shipments to Fulfillment Centers</h1>
	</div>
	<div class="content-header-right">
		<a href="inventory-shipment-add.php" class="btn btn-primary btn-sm">Create New Shipment</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-body table-responsive">
					<?php if(count($shipments) == 0): ?>
						<div class="alert alert-info text-center" style="margin: 20px;">
							<h4>No Shipments Found</h4>
							<p>You haven't created any shipments to fulfillment centers yet.</p>
							<a href="inventory-shipment-add.php" class="btn btn-primary">Create Your First Shipment</a>
						</div>
					<?php else: ?>
						<table id="example1" class="table table-bordered table-hover table-striped">
							<thead>
								<tr>
									<th>#</th>
									<th>Shipment Date</th>
									<th>Fulfillment Center</th>
									<th>Items</th>
									<th>Total Quantity</th>
									<th>Received</th>
									<th>Expected Arrival</th>
									<th>Status</th>
									<th>Tracking</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 0;
								foreach($shipments as $shipment):
									$i++;
									$received_percent = $shipment['total_quantity'] > 0 ? ($shipment['total_received'] / $shipment['total_quantity']) * 100 : 0;
								?>
									<tr>
										<td><?php echo $i; ?></td>
										<td><?php echo date('M d, Y', strtotime($shipment['shipment_date'])); ?></td>
										<td><?php echo htmlspecialchars($shipment['center_name']); ?></td>
										<td><?php echo $shipment['item_count']; ?> product(s)</td>
										<td><?php echo number_format($shipment['total_quantity']); ?></td>
										<td>
											<?php echo number_format($shipment['total_received']); ?> / <?php echo number_format($shipment['total_quantity']); ?>
											<div class="progress" style="margin-top:5px;height:20px;">
												<div class="progress-bar <?php 
													if($received_percent == 100) echo 'progress-bar-success';
													elseif($received_percent > 0) echo 'progress-bar-warning';
													else echo 'progress-bar-danger';
												?>" role="progressbar" style="width:<?php echo $received_percent; ?>%">
													<?php echo number_format($received_percent, 1); ?>%
												</div>
											</div>
										</td>
										<td>
											<?php if($shipment['expected_arrival_date']): ?>
												<?php echo date('M d, Y', strtotime($shipment['expected_arrival_date'])); ?>
											<?php else: ?>
												<span class="text-muted">Not set</span>
											<?php endif; ?>
										</td>
										<td>
											<?php
											$status_class = '';
											$status_text = ucfirst(str_replace('_', ' ', $shipment['status']));
											switch($shipment['status']) {
												case 'pending':
													$status_class = 'label label-warning';
													break;
												case 'in_transit':
													$status_class = 'label label-info';
													break;
												case 'received':
													$status_class = 'label label-success';
													break;
												case 'cancelled':
													$status_class = 'label label-danger';
													break;
												default:
													$status_class = 'label label-default';
											}
											?>
											<span class="<?php echo $status_class; ?>"><?php echo $status_text; ?></span>
										</td>
										<td>
											<?php if($shipment['tracking_number']): ?>
												<?php echo htmlspecialchars($shipment['tracking_number']); ?>
											<?php else: ?>
												<span class="text-muted">-</span>
											<?php endif; ?>
										</td>
										<td>
											<a href="inventory-shipment-view.php?id=<?php echo $shipment['shipment_id']; ?>" class="btn btn-primary btn-xs">View</a>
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

