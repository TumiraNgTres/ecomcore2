<?php require_once('header.php'); ?>

<?php
include("../admin/inc/NotificationManager.php");
$seller_id = $_SESSION['seller']['seller_id'];
$seller_name = $_SESSION['seller']['seller_name'] ?? 'Seller';

$error_message = '';
$success_message = '';

if(!isset($_GET['id'])) {
    header('location: return-refund-cancel.php');
    exit;
}

$request_id = $_GET['id'];

// Get request details
$statement = $pdo->prepare("SELECT rrc.*, tp.paid_amount, tp.customer_name, tp.customer_email,
                           tor.product_name, tor.size, tor.color, tor.quantity, tor.unit_price,
                           tpr.p_featured_photo
                           FROM tbl_return_refund_cancel rrc
                           JOIN tbl_payment tp ON rrc.payment_id = tp.payment_id
                           JOIN tbl_order tor ON rrc.payment_id = tor.payment_id AND rrc.product_id = tor.product_id
                           JOIN tbl_product tpr ON rrc.product_id = tpr.p_id
                           WHERE rrc.request_id = ? AND rrc.seller_id = ?");
$statement->execute(array($request_id, $seller_id));
$request = $statement->fetch(PDO::FETCH_ASSOC);

if(!$request) {
    header('location: return-refund-cancel.php');
    exit;
}

// Parse evidence files
$evidence_files = array();
if($request['evidence']) {
    $evidence_files = json_decode($request['evidence'], true);
    if(!is_array($evidence_files)) {
        $evidence_files = array();
    }
}

$old_status = $request['request_status'];

if(isset($_POST['form1'])) {
    $valid = 1;

    if(empty($_POST['request_status'])) {
        $valid = 0;
        $error_message .= 'Request status is required\n';
    }

    if($valid == 1) {
        // Handle new evidence upload
        if(isset($_FILES['evidence']['name']) && !empty($_FILES['evidence']['name'][0])) {
            $upload_dir = '../assets/uploads/return_evidence/';
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            foreach($_FILES['evidence']['name'] as $key => $filename) {
                if(!empty($filename)) {
                    $ext = pathinfo($filename, PATHINFO_EXTENSION);
                    if(in_array(strtolower($ext), array('jpg', 'jpeg', 'png', 'gif', 'pdf'))) {
                        $new_filename = 'evidence_' . time() . '_' . $key . '.' . $ext;
                        if(move_uploaded_file($_FILES['evidence']['tmp_name'][$key], $upload_dir . $new_filename)) {
                            $evidence_files[] = 'return_evidence/' . $new_filename;
                        }
                    }
                }
            }
        }

        // Handle evidence deletion
        if(isset($_POST['delete_evidence']) && is_array($_POST['delete_evidence'])) {
            foreach($_POST['delete_evidence'] as $file_to_delete) {
                $file_path = '../assets/uploads/' . $file_to_delete;
                if(file_exists($file_path)) {
                    unlink($file_path);
                }
                $evidence_files = array_filter($evidence_files, function($file) use ($file_to_delete) {
                    return $file != $file_to_delete;
                });
            }
            $evidence_files = array_values($evidence_files);
        }

        $evidence_json = !empty($evidence_files) ? json_encode($evidence_files) : null;

        // Update priority due date if provided
        $priority_due_date = $request['priority_due_date'];
        if(isset($_POST['priority_days']) && $_POST['priority_days'] > 0) {
            $priority_due_date = date('Y-m-d H:i:s', strtotime('+' . $_POST['priority_days'] . ' days'));
        }

        $new_status = $_POST['request_status'];

        // Update database
        $statement = $pdo->prepare("UPDATE tbl_return_refund_cancel SET
            request_status = ?,
            request_solution = ?,
            priority_due_date = ?,
            forward_logistic = ?,
            return_logistic = ?,
            return_tracking_number = ?,
            evidence = ?,
            notes = ?
            WHERE request_id = ? AND seller_id = ?");

        $statement->execute(array(
            $new_status,
            isset($_POST['request_solution']) ? $_POST['request_solution'] : $request['request_solution'],
            $priority_due_date,
            isset($_POST['forward_logistic']) ? $_POST['forward_logistic'] : $request['forward_logistic'],
            isset($_POST['return_logistic']) ? $_POST['return_logistic'] : $request['return_logistic'],
            isset($_POST['return_tracking_number']) ? $_POST['return_tracking_number'] : $request['return_tracking_number'],
            $evidence_json,
            isset($_POST['notes']) ? $_POST['notes'] : $request['notes'],
            $request_id,
            $seller_id
        ));

        // Send notifications if status changed
        if($old_status !== $new_status) {
            $notificationManager = new NotificationManager($pdo);
            $customer_id = $request['customer_id'];
            $request_type = $request['request_type'];
            $payment_id = $request['payment_id'];
            $product_name = $request['product_name'] ?? 'Product';

            // Get status-specific messages for customer
            $statusMessages = [
                'Under Review' => "Your $request_type request for order #$payment_id is now under review.",
                'Returning' => "Your $request_type request for order #$payment_id has been approved. Please return the item(s) as instructed.",
                'Refunded' => "Great news! Your $request_type request for order #$payment_id has been processed. Your refund is on the way.",
                'Disputed' => "There is a dispute regarding your $request_type request for order #$payment_id. Please check for seller messages.",
                'Rejected/Cancelled' => "Your $request_type request for order #$payment_id has been rejected. Please contact support if you have questions."
            ];

            $statusTitles = [
                'Under Review' => 'Request Under Review',
                'Returning' => 'Return Approved - Ship Item',
                'Refunded' => 'Refund Processed!',
                'Disputed' => 'Request Disputed',
                'Rejected/Cancelled' => 'Request Rejected'
            ];

            $notificationType = 'request_approved';
            if(in_array($new_status, ['Rejected/Cancelled', 'Disputed'])) {
                $notificationType = 'request_rejected';
            }

            // Notify customer about status change
            $notificationManager->createNotification(
                'customer',
                $customer_id,
                $notificationType,
                $statusTitles[$new_status] ?? "Request Status: $new_status",
                $statusMessages[$new_status] ?? "Your $request_type request status has been updated to: $new_status",
                "customer-order.php?type=return_refund",
                $request_id
            );

            // Notify admin about seller's status change
            $notificationManager->createNotification(
                'admin',
                1,
                'cancel_request',
                "$request_type Status Updated",
                "Seller $seller_name updated $request_type request #$request_id for order #$payment_id from '$old_status' to '$new_status'.",
                "return-refund-cancel.php?id=$request_id",
                $request_id
            );
        }

        $success_message = 'Request updated successfully!';
        header('location: return-refund-cancel.php');
        exit;
    }
}

// Re-fetch updated data
$statement = $pdo->prepare("SELECT rrc.*, tp.paid_amount, tp.customer_name, tp.customer_email,
                           tor.product_name, tor.size, tor.color, tor.quantity, tor.unit_price,
                           tpr.p_featured_photo
                           FROM tbl_return_refund_cancel rrc
                           JOIN tbl_payment tp ON rrc.payment_id = tp.payment_id
                           JOIN tbl_order tor ON rrc.payment_id = tor.payment_id AND rrc.product_id = tor.product_id
                           JOIN tbl_product tpr ON rrc.product_id = tpr.p_id
                           WHERE rrc.request_id = ? AND rrc.seller_id = ?");
$statement->execute(array($request_id, $seller_id));
$request = $statement->fetch(PDO::FETCH_ASSOC);

$evidence_files = array();
if($request['evidence']) {
    $evidence_files = json_decode($request['evidence'], true);
    if(!is_array($evidence_files)) {
        $evidence_files = array();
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
		<h1>Edit Return/Refund/Cancel Request</h1>
	</div>
	<div class="content-header-right">
		<a href="return-refund-cancel.php" class="btn btn-primary btn-sm">View All Requests</a>
	</div>
</section>

<section class="content">

	<div class="row">
		<div class="col-md-12">

			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Request Details</h3>
				</div>
				<div class="box-body">
					<div class="row">
						<div class="col-md-6">
							<table class="table table-bordered">
								<tr>
									<th>Request ID</th>
									<td>#<?php echo $request['request_id']; ?></td>
								</tr>
								<tr>
									<th>Request Type</th>
									<td><?php echo $request['request_type']; ?></td>
								</tr>
								<tr>
									<th>Payment ID</th>
									<td><?php echo $request['payment_id']; ?></td>
								</tr>
								<tr>
									<th>Customer</th>
									<td><?php echo $request['customer_name']; ?> (<?php echo $request['customer_email']; ?>)</td>
								</tr>
								<tr>
									<th>Product</th>
									<td>
										<?php if($request['p_featured_photo']): ?>
											<img src="../assets/uploads/<?php echo $request['p_featured_photo']; ?>" style="width:50px;height:50px;object-fit:cover;margin-right:10px;">
										<?php endif; ?>
										<strong><?php echo $request['product_name']; ?></strong><br>
										Size: <?php echo $request['size']; ?>, Color: <?php echo $request['color']; ?><br>
										Quantity: <?php echo $request['quantity']; ?> x P<?php echo $request['unit_price']; ?>
									</td>
								</tr>
								<tr>
									<th>Amount</th>
									<td>P<?php echo number_format($request['paid_amount'], 2); ?></td>
								</tr>
								<tr>
									<th>Request Reason</th>
									<td><?php echo nl2br($request['request_reason']); ?></td>
								</tr>
								<tr>
									<th>Created At</th>
									<td><?php echo date('M d, Y H:i:s', strtotime($request['created_at'])); ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
				<div class="box box-info">
					<div class="box-header with-border">
						<h3 class="box-title">Update Request</h3>
					</div>
					<div class="box-body">
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Request Status <span>*</span></label>
							<div class="col-sm-4">
								<select name="request_status" class="form-control" required>
									<option value="Under Review" <?php echo ($request['request_status'] == 'Under Review') ? 'selected' : ''; ?>>Under Review</option>
									<option value="Returning" <?php echo ($request['request_status'] == 'Returning') ? 'selected' : ''; ?>>Returning</option>
									<option value="Refunded" <?php echo ($request['request_status'] == 'Refunded') ? 'selected' : ''; ?>>Refunded</option>
									<option value="Disputed" <?php echo ($request['request_status'] == 'Disputed') ? 'selected' : ''; ?>>Disputed</option>
									<option value="Rejected/Cancelled" <?php echo ($request['request_status'] == 'Rejected/Cancelled') ? 'selected' : ''; ?>>Rejected/Cancelled</option>
								</select>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Request Solution</label>
							<div class="col-sm-4">
								<select name="request_solution" class="form-control">
									<option value="">Select Solution</option>
									<option value="Refund" <?php echo ($request['request_solution'] == 'Refund') ? 'selected' : ''; ?>>Refund</option>
									<option value="Replace" <?php echo ($request['request_solution'] == 'Replace') ? 'selected' : ''; ?>>Replace</option>
									<option value="Repair" <?php echo ($request['request_solution'] == 'Repair') ? 'selected' : ''; ?>>Repair</option>
									<option value="Store Credit" <?php echo ($request['request_solution'] == 'Store Credit') ? 'selected' : ''; ?>>Store Credit</option>
									<option value="Partial Refund" <?php echo ($request['request_solution'] == 'Partial Refund') ? 'selected' : ''; ?>>Partial Refund</option>
								</select>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Priority Due Date (Days)</label>
							<div class="col-sm-4">
								<?php if($request['priority_due_date']): ?>
									<p>Current: <?php echo date('M d, Y H:i', strtotime($request['priority_due_date'])); ?></p>
								<?php endif; ?>
								<input type="number" name="priority_days" class="form-control" min="1" max="30" placeholder="Set new due date (days from now)">
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Forward Logistic</label>
							<div class="col-sm-4">
								<input type="text" name="forward_logistic" class="form-control" value="<?php echo htmlspecialchars($request['forward_logistic'] ?? ''); ?>" placeholder="e.g., J&T Express, LBC">
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Return Logistic</label>
							<div class="col-sm-4">
								<input type="text" name="return_logistic" class="form-control" value="<?php echo htmlspecialchars($request['return_logistic'] ?? ''); ?>" placeholder="e.g., J&T Express, LBC">
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Return Tracking Number</label>
							<div class="col-sm-4">
								<input type="text" name="return_tracking_number" class="form-control" value="<?php echo htmlspecialchars($request['return_tracking_number'] ?? ''); ?>" placeholder="Tracking number for return">
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Current Evidence</label>
							<div class="col-sm-8">
								<?php if(!empty($evidence_files)): ?>
									<?php foreach($evidence_files as $file): ?>
										<div style="margin-bottom: 10px;">
											<?php if(preg_match('/\.(jpg|jpeg|png|gif)$/i', $file)): ?>
												<img src="../assets/uploads/<?php echo $file; ?>" style="max-width:200px;max-height:200px;margin-right:10px;">
											<?php endif; ?>
											<a href="../assets/uploads/<?php echo $file; ?>" target="_blank"><?php echo basename($file); ?></a>
											<label style="margin-left:10px;">
												<input type="checkbox" name="delete_evidence[]" value="<?php echo $file; ?>"> Delete
											</label>
										</div>
									<?php endforeach; ?>
								<?php else: ?>
									<p>No evidence files</p>
								<?php endif; ?>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Add Evidence (Files)</label>
							<div class="col-sm-4">
								<input type="file" name="evidence[]" class="form-control" multiple accept="image/*,.pdf">
								<small>You can upload multiple files (images or PDF)</small>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Notes</label>
							<div class="col-sm-8">
								<textarea name="notes" class="form-control" rows="3" placeholder="Internal notes (not visible to customer)"><?php echo htmlspecialchars($request['notes'] ?? ''); ?></textarea>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label"></label>
							<div class="col-sm-6">
								<button type="submit" class="btn btn-success pull-left" name="form1">Update</button>
								<a href="return-refund-cancel.php" class="btn btn-default pull-left" style="margin-left:10px;">Cancel</a>
							</div>
						</div>

					</div>
				</div>
			</form>

		</div>
	</div>

</section>

<?php require_once('footer.php'); ?>

