<?php require_once('header.php'); ?>

<?php
$seller_id = $_SESSION['seller']['seller_id'];

$error_message = '';
$success_message = '';

// Get filter parameters
$request_type_filter = isset($_GET['type']) ? $_GET['type'] : 'All';
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'All';
$priority_filter = isset($_GET['priority']) ? $_GET['priority'] : 'All';
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query
$query = "SELECT rrc.*, tp.paid_amount, tp.payment_date, tp.customer_name, tp.customer_email, 
         tor.product_name, tor.size, tor.color, tor.quantity, tor.unit_price,
         tpr.p_featured_photo
         FROM tbl_return_refund_cancel rrc
         LEFT JOIN tbl_payment tp ON rrc.payment_id = tp.payment_id
         LEFT JOIN tbl_order tor ON rrc.payment_id = tor.payment_id AND rrc.product_id = tor.product_id
         LEFT JOIN tbl_product tpr ON rrc.product_id = tpr.p_id
         WHERE rrc.seller_id = ?";

$params = array($seller_id);

// Apply request type filter
if($request_type_filter != 'All') {
    $query .= " AND rrc.request_type = ?";
    $params[] = $request_type_filter;
}

// Apply status filter
if($status_filter != 'All') {
    $query .= " AND rrc.request_status = ?";
    $params[] = $status_filter;
}

// Apply priority filter
if($priority_filter == 'Due in 1 day') {
    $query .= " AND rrc.priority_due_date IS NOT NULL AND rrc.priority_due_date <= DATE_ADD(NOW(), INTERVAL 1 DAY) AND rrc.priority_due_date >= NOW()";
} elseif($priority_filter == 'Due in 2 days') {
    $query .= " AND rrc.priority_due_date IS NOT NULL AND rrc.priority_due_date <= DATE_ADD(NOW(), INTERVAL 2 DAY) AND rrc.priority_due_date >= NOW()";
}

// Apply search filter
if($search_query != '') {
    $query .= " AND (rrc.request_id LIKE ? OR rrc.payment_id LIKE ? OR rrc.return_tracking_number LIKE ? OR tp.customer_name LIKE ?)";
    $search_param = '%' . $search_query . '%';
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$query .= " GROUP BY rrc.request_id ORDER BY rrc.created_at DESC";

$statement = $pdo->prepare($query);
$statement->execute($params);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

// Get counts for tabs
$statement_all = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_return_refund_cancel WHERE seller_id = ?");
$statement_all->execute(array($seller_id));
$count_all = $statement_all->fetch(PDO::FETCH_ASSOC)['total'];

$statement_rr = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_return_refund_cancel WHERE seller_id = ? AND request_type = 'Return/Refund'");
$statement_rr->execute(array($seller_id));
$count_rr = $statement_rr->fetch(PDO::FETCH_ASSOC)['total'];

$statement_cancel = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_return_refund_cancel WHERE seller_id = ? AND request_type = 'Cancellation'");
$statement_cancel->execute(array($seller_id));
$count_cancel = $statement_cancel->fetch(PDO::FETCH_ASSOC)['total'];

$statement_failed = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_return_refund_cancel WHERE seller_id = ? AND request_type = 'Failed Delivery'");
$statement_failed->execute(array($seller_id));
$count_failed = $statement_failed->fetch(PDO::FETCH_ASSOC)['total'];

// Get counts for status tabs
$status_counts = array(
    'Under Review' => 0,
    'Returning' => 0,
    'Refunded' => 0,
    'Disputed' => 0,
    'Rejected/Cancelled' => 0
);
$stmt_status = $pdo->prepare("SELECT request_status, COUNT(*) as total FROM tbl_return_refund_cancel WHERE seller_id = ? GROUP BY request_status");
$stmt_status->execute(array($seller_id));
while($status_row = $stmt_status->fetch(PDO::FETCH_ASSOC)) {
    if(isset($status_counts[$status_row['request_status']])) {
        $status_counts[$status_row['request_status']] = $status_row['total'];
    }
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
		<h1>Return/Refund/Cancel</h1>
	</div>
	<div class="content-header-right">
		<a href="return-refund-cancel-add.php" class="btn btn-primary btn-sm">Add New Request</a>
	</div>
</section>

<section class="content">

	<div class="row">
		<div class="col-md-12">

			<div class="box box-info">
				<div class="box-header with-border">
					<!-- Primary Tabs -->
					<ul class="nav nav-tabs" style="margin-bottom: 15px;">
						<li class="<?php echo ($request_type_filter == 'All') ? 'active' : ''; ?>">
							<a href="?type=All&status=<?php echo $status_filter; ?>&priority=<?php echo $priority_filter; ?>">
								All <span class="badge"><?php echo $count_all; ?></span>
							</a>
						</li>
						<li class="<?php echo ($request_type_filter == 'Return/Refund') ? 'active' : ''; ?>">
							<a href="?type=Return/Refund&status=<?php echo $status_filter; ?>&priority=<?php echo $priority_filter; ?>">
								Return/Refund <span class="badge"><?php echo $count_rr; ?></span>
							</a>
						</li>
						<li class="<?php echo ($request_type_filter == 'Cancellation') ? 'active' : ''; ?>">
							<a href="?type=Cancellation&status=<?php echo $status_filter; ?>&priority=<?php echo $priority_filter; ?>">
								Cancellation <span class="badge"><?php echo $count_cancel; ?></span>
							</a>
						</li>
						<li class="<?php echo ($request_type_filter == 'Failed Delivery') ? 'active' : ''; ?>">
							<a href="?type=Failed Delivery&status=<?php echo $status_filter; ?>&priority=<?php echo $priority_filter; ?>">
								Failed Delivery <span class="badge"><?php echo $count_failed; ?></span>
							</a>
						</li>
					</ul>

					<!-- Secondary Status Filters -->
					<ul class="nav nav-pills" style="margin-bottom: 15px;">
						<li class="<?php echo ($status_filter == 'All') ? 'active' : ''; ?>">
							<a href="?type=<?php echo $request_type_filter; ?>&status=All&priority=<?php echo $priority_filter; ?>">All <span class="badge"><?php echo $count_all; ?></span></a>
						</li>
						<li class="<?php echo ($status_filter == 'Under Review') ? 'active' : ''; ?>">
							<a href="?type=<?php echo $request_type_filter; ?>&status=Under Review&priority=<?php echo $priority_filter; ?>">Under Review <span class="badge"><?php echo $status_counts['Under Review']; ?></span></a>
						</li>
						<li class="<?php echo ($status_filter == 'Returning') ? 'active' : ''; ?>">
							<a href="?type=<?php echo $request_type_filter; ?>&status=Returning&priority=<?php echo $priority_filter; ?>">Returning <span class="badge"><?php echo $status_counts['Returning']; ?></span></a>
						</li>
						<li class="<?php echo ($status_filter == 'Refunded') ? 'active' : ''; ?>">
							<a href="?type=<?php echo $request_type_filter; ?>&status=Refunded&priority=<?php echo $priority_filter; ?>">Refunded <span class="badge"><?php echo $status_counts['Refunded']; ?></span></a>
						</li>
						<li class="<?php echo ($status_filter == 'Disputed') ? 'active' : ''; ?>">
							<a href="?type=<?php echo $request_type_filter; ?>&status=Disputed&priority=<?php echo $priority_filter; ?>">Disputed <span class="badge"><?php echo $status_counts['Disputed']; ?></span></a>
						</li>
						<li class="<?php echo ($status_filter == 'Rejected/Cancelled') ? 'active' : ''; ?>">
							<a href="?type=<?php echo $request_type_filter; ?>&status=Rejected/Cancelled&priority=<?php echo $priority_filter; ?>">Rejected/Cancelled <span class="badge"><?php echo $status_counts['Rejected/Cancelled']; ?></span></a>
						</li>
					</ul>

					<!-- Priority Filters -->
					<div class="btn-group" style="margin-bottom: 15px;">
						<a href="?type=<?php echo $request_type_filter; ?>&status=<?php echo $status_filter; ?>&priority=All" class="btn btn-sm <?php echo ($priority_filter == 'All') ? 'btn-primary' : 'btn-default'; ?>">All</a>
						<a href="?type=<?php echo $request_type_filter; ?>&status=<?php echo $status_filter; ?>&priority=Due in 1 day" class="btn btn-sm <?php echo ($priority_filter == 'Due in 1 day') ? 'btn-warning' : 'btn-default'; ?>">Due in 1 day</a>
						<a href="?type=<?php echo $request_type_filter; ?>&status=<?php echo $status_filter; ?>&priority=Due in 2 days" class="btn btn-sm <?php echo ($priority_filter == 'Due in 2 days') ? 'btn-warning' : 'btn-default'; ?>">Due in 2 days</a>
					</div>

					<!-- Search and Action Bar -->
					<form method="GET" action="" style="margin-bottom: 15px;">
						<input type="hidden" name="type" value="<?php echo $request_type_filter; ?>">
						<input type="hidden" name="status" value="<?php echo $status_filter; ?>">
						<input type="hidden" name="priority" value="<?php echo $priority_filter; ?>">
						<div class="row">
							<div class="col-md-4">
								<input type="text" name="search" class="form-control" placeholder="Input Request ID, Order ID, Return Tracking Number, Buyer Name" value="<?php echo htmlspecialchars($search_query); ?>">
							</div>
							<div class="col-md-2">
								<button type="submit" class="btn btn-primary">Search</button>
								<a href="return-refund-cancel.php" class="btn btn-default">Reset</a>
							</div>
						</div>
					</form>

					<div style="margin-bottom: 10px;">
						<strong><?php echo count($result); ?> Requests</strong>
					</div>
				</div>

				<div class="box-body table-responsive">
					<?php if(count($result) == 0): ?>
						<div class="alert alert-info text-center" style="margin: 20px;">
							<h4>No Orders Found</h4>
							<p>No return/refund/cancel requests match your filters.</p>
						</div>
					<?php else: ?>
					<table id="example1" class="table table-bordered table-hover table-striped">
						<thead>
							<tr>
								<th>#</th>
								<th>Request ID</th>
								<th>Product(s)</th>
								<th>Amount</th>
								<th>Request Reason</th>
								<th>Request Solution</th>
								<th>Request Status</th>
								<th>Forward Logistic</th>
								<th>Return Logistic</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$i=0;
							$reply_modals = array(); // Store modals to render after table
							foreach ($result as $row) {
								$i++;
								$is_urgent = false;
								if($row['priority_due_date'] != null) {
									$due_date = strtotime($row['priority_due_date']);
									$now = time();
									$days_left = ($due_date - $now) / (60 * 60 * 24);
									if($days_left <= 2 && $days_left >= 0) {
										$is_urgent = true;
									}
								}
								?>
								<tr class="<?php echo $is_urgent ? 'warning' : ''; ?>">
									<td><?php echo $i; ?></td>
									<td>
										<strong>#<?php echo $row['request_id']; ?></strong><br>
										<small>Order: <?php echo $row['payment_id']; ?></small><br>
										<small>Type: <?php echo $row['request_type']; ?></small>
									</td>
									<td>
										<?php if($row['p_featured_photo'] != ''): ?>
											<img src="../assets/uploads/<?php echo $row['p_featured_photo']; ?>" alt="<?php echo $row['product_name']; ?>" style="width:50px;height:50px;object-fit:cover;margin-right:10px;float:left;">
										<?php endif; ?>
										<strong><?php echo $row['product_name']; ?></strong><br>
										<small>Size: <?php echo $row['size']; ?>, Color: <?php echo $row['color']; ?></small><br>
										<small>Qty: <?php echo $row['quantity']; ?> x P<?php echo $row['unit_price']; ?></small>
									</td>
									<td>P<?php echo number_format($row['paid_amount'] ?? 0, 2); ?></td>
									<td><?php echo $row['request_reason'] ? substr($row['request_reason'], 0, 50) . '...' : 'N/A'; ?></td>
									<td><?php echo $row['request_solution'] ? $row['request_solution'] : 'N/A'; ?></td>
									<td>
										<?php
										$status_class = 'default';
										if($row['request_status'] == 'Under Review') $status_class = 'warning';
										elseif($row['request_status'] == 'Returning') $status_class = 'info';
										elseif($row['request_status'] == 'Refunded') $status_class = 'success';
										elseif($row['request_status'] == 'Disputed') $status_class = 'danger';
										elseif($row['request_status'] == 'Rejected/Cancelled') $status_class = 'default';
										?>
										<span class="label label-<?php echo $status_class; ?>"><?php echo $row['request_status']; ?></span>
										<?php if($row['priority_due_date']): ?>
											<br><small>Due: <?php echo date('M d, Y', strtotime($row['priority_due_date'])); ?></small>
										<?php endif; ?>
									</td>
									<td><?php echo $row['forward_logistic'] ? $row['forward_logistic'] : 'N/A'; ?></td>
									<td>
										<?php echo $row['return_logistic'] ? $row['return_logistic'] : 'N/A'; ?>
										<?php if($row['return_tracking_number']): ?>
											<br><small>Tracking: <?php echo $row['return_tracking_number']; ?></small>
										<?php endif; ?>
									</td>
									<td>
										<a href="return-refund-cancel-edit.php?id=<?php echo $row['request_id']; ?>" class="btn btn-primary btn-xs" style="width:100%;margin-bottom:4px;">View/Edit</a>
										<a href="#" data-toggle="modal" data-target="#reply-modal-<?php echo $row['request_id']; ?>" class="btn btn-info btn-xs" style="width:100%;margin-bottom:4px;">Reply to Buyer</a>
										<?php if($row['request_status'] != 'Refunded' && $row['request_status'] != 'Rejected/Cancelled'): ?>
											<a href="return-refund-cancel-status-update.php?id=<?php echo $row['request_id']; ?>&status=Refunded" class="btn btn-success btn-xs" style="width:100%;margin-bottom:4px;" onclick="return confirm('Mark as Refunded?');">Mark Refunded</a>
										<?php endif; ?>
										<?php if($row['request_status'] != 'Refunded' && $row['request_status'] != 'Rejected/Cancelled'): ?>
										<a href="#" class="btn btn-danger btn-xs" style="width:100%;" data-toggle="modal" data-target="#confirm-reject" data-href="return-refund-cancel-rejected.php?id=<?php echo $row['request_id']; ?>">Reject</a>
										<?php endif; ?>
									</td>
								</tr>

								<?php
// Store reply modal HTML in array (will output after table for valid HTML)
$reply_modals[] = '<div id="reply-modal-'.$row['request_id'].'" class="modal fade" role="dialog">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal">&times;</button>
<h4 class="modal-title">Reply to Buyer</h4>
</div>
<form action="return-refund-cancel-reply.php" method="POST">
'.$csrf->get_token_field().'
<input type="hidden" name="request_id" value="'.$row['request_id'].'">
<input type="hidden" name="customer_id" value="'.$row['customer_id'].'">
<input type="hidden" name="payment_id" value="'.$row['payment_id'].'">
<div class="modal-body">
<div class="form-group">
<label>Subject</label>
<input type="text" name="subject" class="form-control" required>
</div>
<div class="form-group">
<label>Message</label>
<textarea name="message" class="form-control" rows="5" required></textarea>
</div>
</div>
<div class="modal-footer">
<button type="submit" class="btn btn-primary">Send</button>
<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
</div>
</form>
</div>
</div>
</div>';
}
?>
						</tbody>
					</table>
<?php 
// Output reply modals after table (valid HTML structure)
if(!empty($reply_modals)) {
	foreach($reply_modals as $modal) {
		echo $modal;
	}
}
endif; ?>
				</div>
			</div>

		</div>
	</div>

</section>

<div class="modal fade" id="confirm-reject" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title" id="myModalLabel">Reject Request Confirmation</h4>
			</div>
			<div class="modal-body">
				Are you sure you want to reject this request? This will change the status to "Rejected/Cancelled".
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<a class="btn btn-danger btn-ok">Reject</a>
			</div>
		</div>
	</div>
</div>

<?php require_once('footer.php'); ?>

