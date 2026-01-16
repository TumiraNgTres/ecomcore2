<?php require_once('header.php'); ?>

<?php
$seller_id = $_SESSION['seller']['seller_id'];

$error_message = '';
$success_message = '';

if(!isset($_GET['id'])) {
    header('location: inventory-shipment.php');
    exit;
}

$shipment_id = (int)$_GET['id'];

// Get shipment details
$statement = $pdo->prepare("SELECT 
    tfs.*,
    tfc.center_name,
    tfc.center_address,
    tfc.center_city,
    tfc.center_state,
    tfc.center_country
FROM tbl_fulfillment_shipment tfs
JOIN tbl_fulfillment_center tfc ON tfs.fulfillment_center_id = tfc.center_id
WHERE tfs.shipment_id = ? AND tfs.seller_id = ?");
$statement->execute(array($shipment_id, $seller_id));
$shipment = $statement->fetch(PDO::FETCH_ASSOC);

if(!$shipment) {
    header('location: inventory-shipment.php');
    exit;
}

// Get shipment items
$statement = $pdo->prepare("SELECT 
    tfsi.*,
    tp.p_name,
    tp.p_featured_photo,
    tp.p_current_price
FROM tbl_fulfillment_shipment_item tfsi
JOIN tbl_product tp ON tfsi.product_id = tp.p_id
WHERE tfsi.shipment_id = ?
ORDER BY tp.p_name ASC");
$statement->execute(array($shipment_id));
$shipment_items = $statement->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission for receiving items
if(isset($_POST['form_receive'])) {
    $valid = 1;
    
    if(empty($_POST['received_quantities'])) {
        $valid = 0;
        $error_message .= 'Please enter received quantities<br>';
    }
    
    if($valid == 1) {
        try {
            $pdo->beginTransaction();
            
            $all_received = true;
            $total_received = 0;
            
            // Update received quantities
            foreach($_POST['received_quantities'] as $item_id => $received_qty) {
                $item_id = (int)$item_id;
                $received_qty = (int)$received_qty;
                
                // Get original quantity
                $statement = $pdo->prepare("SELECT quantity FROM tbl_fulfillment_shipment_item WHERE item_id = ?");
                $statement->execute(array($item_id));
                $item = $statement->fetch(PDO::FETCH_ASSOC);
                
                if($item && $received_qty <= $item['quantity']) {
                    $statement = $pdo->prepare("UPDATE tbl_fulfillment_shipment_item SET received_quantity = ? WHERE item_id = ?");
                    $statement->execute(array($received_qty, $item_id));
                    
                    $total_received += $received_qty;
                    
                    if($received_qty < $item['quantity']) {
                        $all_received = false;
                    }
                }
            }
            
            // Update shipment status
            if($all_received && $total_received > 0) {
                $statement = $pdo->prepare("UPDATE tbl_fulfillment_shipment SET status = 'received', arrival_date = CURDATE() WHERE shipment_id = ?");
                $statement->execute(array($shipment_id));
                
                // Update inventory at fulfillment center
                foreach($shipment_items as $item) {
                    $received_qty = isset($_POST['received_quantities'][$item['item_id']]) ? (int)$_POST['received_quantities'][$item['item_id']] : 0;
                    
                    if($received_qty > 0) {
                        // Check if inventory record exists
                        $statement = $pdo->prepare("SELECT * FROM tbl_seller_inventory 
                            WHERE seller_id = ? AND product_id = ? AND location_type = 'fulfillment_center' AND location_id = ?");
                        $statement->execute(array($seller_id, $item['product_id'], $shipment['fulfillment_center_id']));
                        
                        if($statement->rowCount() > 0) {
                            // Update existing inventory
                            $statement = $pdo->prepare("UPDATE tbl_seller_inventory 
                                SET quantity = quantity + ? 
                                WHERE seller_id = ? AND product_id = ? AND location_type = 'fulfillment_center' AND location_id = ?");
                            $statement->execute(array($received_qty, $seller_id, $item['product_id'], $shipment['fulfillment_center_id']));
                        } else {
                            // Create new inventory record
                            $statement = $pdo->prepare("INSERT INTO tbl_seller_inventory 
                                (seller_id, product_id, location_type, location_id, quantity, min_stock_level, reorder_point) 
                                VALUES (?, ?, 'fulfillment_center', ?, ?, 10, 20)");
                            $statement->execute(array($seller_id, $item['product_id'], $shipment['fulfillment_center_id'], $received_qty));
                        }
                        
                        // Deduct from seller warehouse inventory
                        $statement = $pdo->prepare("SELECT * FROM tbl_seller_inventory 
                            WHERE seller_id = ? AND product_id = ? AND location_type = 'seller_warehouse'");
                        $statement->execute(array($seller_id, $item['product_id']));
                        
                        if($statement->rowCount() > 0) {
                            $statement = $pdo->prepare("UPDATE tbl_seller_inventory 
                                SET quantity = GREATEST(0, quantity - ?) 
                                WHERE seller_id = ? AND product_id = ? AND location_type = 'seller_warehouse'");
                            $statement->execute(array($received_qty, $seller_id, $item['product_id']));
                        }
                    }
                }
            } else {
                $statement = $pdo->prepare("UPDATE tbl_fulfillment_shipment SET status = 'in_transit' WHERE shipment_id = ?");
                $statement->execute(array($shipment_id));
            }
            
            $pdo->commit();
            $success_message = 'Shipment items updated successfully!';
            header('location: inventory-shipment-view.php?id='.$shipment_id);
            exit;
            
        } catch(Exception $e) {
            $pdo->rollBack();
            $error_message = 'Error updating shipment: ' . $e->getMessage();
        }
    }
}

// Handle status update
if(isset($_POST['form_status'])) {
    $new_status = $_POST['status'];
    $statement = $pdo->prepare("UPDATE tbl_fulfillment_shipment SET status = ? WHERE shipment_id = ? AND seller_id = ?");
    $statement->execute(array($new_status, $shipment_id, $seller_id));
    
    if($new_status == 'received' && !$shipment['arrival_date']) {
        $statement = $pdo->prepare("UPDATE tbl_fulfillment_shipment SET arrival_date = CURDATE() WHERE shipment_id = ?");
        $statement->execute(array($shipment_id));
    }
    
    $success_message = 'Status updated successfully!';
    header('location: inventory-shipment-view.php?id='.$shipment_id);
    exit;
}
?>

<?php
if($error_message != '') {
    echo "<script>alert('".$error_message."')</script>";
}
if($success_message != '') {
    echo "<script>alert('".$success_message."')</script>";
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Shipment Details</h1>
	</div>
	<div class="content-header-right">
		<a href="inventory-shipment.php" class="btn btn-primary btn-sm">Back to Shipments</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Shipment Information</h3>
				</div>
				<div class="box-body">
					<div class="row">
						<div class="col-md-6">
							<table class="table table-bordered">
								<tr>
									<th width="200">Shipment ID</th>
									<td>#<?php echo $shipment['shipment_id']; ?></td>
								</tr>
								<tr>
									<th>Fulfillment Center</th>
									<td><?php echo htmlspecialchars($shipment['center_name']); ?></td>
								</tr>
								<tr>
									<th>Center Address</th>
									<td>
										<?php echo htmlspecialchars($shipment['center_address']); ?><br>
										<?php echo htmlspecialchars($shipment['center_city']); ?>, <?php echo htmlspecialchars($shipment['center_state']); ?><br>
										<?php echo htmlspecialchars($shipment['center_country']); ?>
									</td>
								</tr>
								<tr>
									<th>Shipment Date</th>
									<td><?php echo date('M d, Y', strtotime($shipment['shipment_date'])); ?></td>
								</tr>
								<tr>
									<th>Expected Arrival</th>
									<td>
										<?php if($shipment['expected_arrival_date']): ?>
											<?php echo date('M d, Y', strtotime($shipment['expected_arrival_date'])); ?>
										<?php else: ?>
											<span class="text-muted">Not set</span>
										<?php endif; ?>
									</td>
								</tr>
								<tr>
									<th>Arrival Date</th>
									<td>
										<?php if($shipment['arrival_date']): ?>
											<?php echo date('M d, Y', strtotime($shipment['arrival_date'])); ?>
										<?php else: ?>
											<span class="text-muted">Not received yet</span>
										<?php endif; ?>
									</td>
								</tr>
							</table>
						</div>
						<div class="col-md-6">
							<table class="table table-bordered">
								<tr>
									<th width="200">Status</th>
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
										<span class="<?php echo $status_class; ?>" style="font-size:14px;"><?php echo $status_text; ?></span>
									</td>
								</tr>
								<tr>
									<th>Tracking Number</th>
									<td>
										<?php if($shipment['tracking_number']): ?>
											<?php echo htmlspecialchars($shipment['tracking_number']); ?>
										<?php else: ?>
											<span class="text-muted">Not provided</span>
										<?php endif; ?>
									</td>
								</tr>
								<tr>
									<th>Notes</th>
									<td>
										<?php if($shipment['notes']): ?>
											<?php echo nl2br(htmlspecialchars($shipment['notes'])); ?>
										<?php else: ?>
											<span class="text-muted">No notes</span>
										<?php endif; ?>
									</td>
								</tr>
								<tr>
									<th>Update Status</th>
									<td>
										<form method="post" style="display:inline;">
											<select name="status" class="form-control" style="width:200px;display:inline-block;">
												<option value="pending" <?php echo $shipment['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
												<option value="in_transit" <?php echo $shipment['status'] == 'in_transit' ? 'selected' : ''; ?>>In Transit</option>
												<option value="received" <?php echo $shipment['status'] == 'received' ? 'selected' : ''; ?>>Received</option>
												<option value="cancelled" <?php echo $shipment['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
											</select>
											<button type="submit" name="form_status" class="btn btn-primary btn-sm">Update</button>
										</form>
									</td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Shipment Items</h3>
				</div>
				<form method="post" action="">
					<div class="box-body table-responsive">
						<table class="table table-bordered table-hover table-striped">
							<thead>
								<tr>
									<th>#</th>
									<th>Product</th>
									<th>Quantity Shipped</th>
									<th>Quantity Received</th>
									<th>Remaining</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 0;
								$total_shipped = 0;
								$total_received = 0;
								foreach($shipment_items as $item):
									$i++;
									$total_shipped += $item['quantity'];
									$total_received += $item['received_quantity'];
									$remaining = $item['quantity'] - $item['received_quantity'];
								?>
									<tr>
										<td><?php echo $i; ?></td>
										<td>
											<img src="../assets/uploads/<?php echo $item['p_featured_photo']; ?>" alt="<?php echo htmlspecialchars($item['p_name']); ?>" style="width:50px;height:50px;object-fit:cover;margin-right:10px;">
											<?php echo htmlspecialchars($item['p_name']); ?>
										</td>
										<td><strong><?php echo number_format($item['quantity']); ?></strong></td>
										<td>
											<?php if($shipment['status'] != 'received'): ?>
												<input type="number" name="received_quantities[<?php echo $item['item_id']; ?>]" 
													class="form-control" min="0" max="<?php echo $item['quantity']; ?>" 
													value="<?php echo $item['received_quantity']; ?>" style="width:100px;display:inline-block;">
											<?php else: ?>
												<strong><?php echo number_format($item['received_quantity']); ?></strong>
											<?php endif; ?>
										</td>
										<td><?php echo number_format($remaining); ?></td>
										<td>
											<?php if($item['received_quantity'] == 0): ?>
												<span class="label label-warning">Pending</span>
											<?php elseif($item['received_quantity'] < $item['quantity']): ?>
												<span class="label label-info">Partial</span>
											<?php else: ?>
												<span class="label label-success">Received</span>
											<?php endif; ?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
							<tfoot>
								<tr>
									<th colspan="2">Total</th>
									<th><?php echo number_format($total_shipped); ?></th>
									<th><?php echo number_format($total_received); ?></th>
									<th><?php echo number_format($total_shipped - $total_received); ?></th>
									<th></th>
								</tr>
							</tfoot>
						</table>
					</div>
					<?php if($shipment['status'] != 'received' && $shipment['status'] != 'cancelled'): ?>
					<div class="box-footer">
						<button type="submit" name="form_receive" class="btn btn-success">Update Received Quantities</button>
						<small class="text-muted">Note: Marking all items as received will automatically update inventory at the fulfillment center.</small>
					</div>
					<?php endif; ?>
				</form>
			</div>
		</div>
	</div>
</section>

<?php require_once('footer.php'); ?>

