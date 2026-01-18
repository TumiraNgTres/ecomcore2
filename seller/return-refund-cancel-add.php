<?php require_once('header.php'); ?>

<?php
include("../admin/inc/NotificationManager.php");
$seller_id = $_SESSION['seller']['seller_id'];
$seller_name = $_SESSION['seller']['seller_name'] ?? 'Seller';

$error_message = '';
$success_message = '';

// Get pre-selected payment_id from URL if available
$preselected_payment_id = isset($_GET['payment_id']) ? $_GET['payment_id'] : '';

// Get seller's orders for dropdown
$statement = $pdo->prepare("SELECT DISTINCT tp.*, tor.product_id, tor.product_name, tor.size, tor.color, tor.quantity, tor.unit_price
                           FROM tbl_payment tp
                           JOIN tbl_order tor ON tp.payment_id = tor.payment_id
                           JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                           WHERE tpr.seller_id = ? AND tp.payment_status = 'Completed'
                           ORDER BY tp.id DESC");
$statement->execute(array($seller_id));
$orders = $statement->fetchAll(PDO::FETCH_ASSOC);

if(isset($_POST['form1'])) {
    $valid = 1;

    if(empty($_POST['payment_id'])) {
        $valid = 0;
        $error_message .= 'Payment ID is required\n';
    }
    if(empty($_POST['product_id'])) {
        $valid = 0;
        $error_message .= 'Product is required\n';
    }
    if(empty($_POST['request_type'])) {
        $valid = 0;
        $error_message .= 'Request type is required\n';
    }
    if(empty($_POST['request_reason'])) {
        $valid = 0;
        $error_message .= 'Request reason is required\n';
    }

    if($valid == 1) {
        // Verify the order belongs to this seller and get product name
        $statement = $pdo->prepare("SELECT tp.*, tor.product_id, tor.product_name, tpr.p_name
                                   FROM tbl_payment tp
                                   JOIN tbl_order tor ON tp.payment_id = tor.payment_id
                                   JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                                   WHERE tp.payment_id = ? AND tor.product_id = ? AND tpr.seller_id = ?
                                   LIMIT 1");
        $statement->execute(array($_POST['payment_id'], $_POST['product_id'], $seller_id));
        $order_data = $statement->fetch(PDO::FETCH_ASSOC);

        if(!$order_data) {
            $valid = 0;
            $error_message .= 'Invalid order or product selection\n';
        } else {
            // Calculate priority due date (default: 7 days from now)
            $priority_due_date = null;
            if(isset($_POST['priority_days']) && $_POST['priority_days'] > 0) {
                $priority_due_date = date('Y-m-d H:i:s', strtotime('+' . $_POST['priority_days'] . ' days'));
            }

            // Handle evidence upload
            $evidence_files = array();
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

            $evidence_json = !empty($evidence_files) ? json_encode($evidence_files) : null;

            // Insert into database
            $statement = $pdo->prepare("INSERT INTO tbl_return_refund_cancel (
                request_type, payment_id, product_id, customer_id, seller_id,
                request_reason, request_solution, request_status, priority_due_date,
                forward_logistic, return_logistic, return_tracking_number, evidence, notes
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

            $statement->execute(array(
                $_POST['request_type'],
                $_POST['payment_id'],
                $_POST['product_id'],
                $order_data['customer_id'],
                $seller_id,
                $_POST['request_reason'],
                isset($_POST['request_solution']) ? $_POST['request_solution'] : null,
                'Under Review',
                $priority_due_date,
                isset($_POST['forward_logistic']) ? $_POST['forward_logistic'] : null,
                isset($_POST['return_logistic']) ? $_POST['return_logistic'] : null,
                isset($_POST['return_tracking_number']) ? $_POST['return_tracking_number'] : null,
                $evidence_json,
                isset($_POST['notes']) ? $_POST['notes'] : null
            ));

            $request_id = $pdo->lastInsertId();
            $request_type = $_POST['request_type'];
            $payment_id = $_POST['payment_id'];
            $product_name = $order_data['product_name'] ?? $order_data['p_name'] ?? 'Product';
            $customer_id = $order_data['customer_id'];
            $customer_name = $order_data['customer_name'] ?? 'Customer';

            // Send notifications
            $notificationManager = new NotificationManager($pdo);

            // Notify customer about the request created by seller
            $notificationManager->createNotification(
                'customer',
                $customer_id,
                'cancel_request',
                "$request_type Request Created",
                "The seller has created a $request_type request for your order #$payment_id ($product_name). Please check your orders for more details.",
                "customer-order.php?type=return_refund",
                $request_id
            );

            // Notify admin about the seller-initiated request
            $notificationManager->createNotification(
                'admin',
                1,
                'cancel_request',
                "Seller Created $request_type Request",
                "Seller $seller_name created a $request_type request for order #$payment_id. Customer: $customer_name. Product: $product_name.",
                "return-refund-cancel.php?id=$request_id",
                $request_id
            );

            $success_message = 'Return/Refund/Cancel request created successfully!';
            header('location: return-refund-cancel.php');
            exit;
        }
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
		<h1>Add Return/Refund/Cancel Request</h1>
	</div>
	<div class="content-header-right">
		<a href="return-refund-cancel.php" class="btn btn-primary btn-sm">View All Requests</a>
	</div>
</section>

<section class="content">

	<div class="row">
		<div class="col-md-12">

			<form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
				<div class="box box-info">
					<div class="box-body">
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Select Order <span>*</span></label>
							<div class="col-sm-4">
								<select name="payment_id" id="payment_id" class="form-control select2" required onchange="loadOrderProducts(this.value)">
									<option value="">Select Order</option>
									<?php
									$payment_ids = array();
									foreach($orders as $order) {
										if(!in_array($order['payment_id'], $payment_ids)) {
											$payment_ids[] = $order['payment_id'];
											$selected = ($order['payment_id'] == $preselected_payment_id) ? 'selected' : '';
											echo '<option value="'.$order['payment_id'].'" '.$selected.'>Order #'.$order['payment_id'].' - '.$order['customer_name'].' - P'.number_format($order['paid_amount'], 2).'</option>';
										}
									}
									?>
								</select>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Select Product <span>*</span></label>
							<div class="col-sm-4">
								<select name="product_id" id="product_id" class="form-control select2" required>
									<option value="">Select Product</option>
								</select>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Request Type <span>*</span></label>
							<div class="col-sm-4">
								<select name="request_type" class="form-control" required>
									<option value="">Select Type</option>
									<option value="Return/Refund">Return/Refund</option>
									<option value="Cancellation">Cancellation</option>
									<option value="Failed Delivery">Failed Delivery</option>
								</select>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Request Reason <span>*</span></label>
							<div class="col-sm-8">
								<textarea name="request_reason" class="form-control" rows="5" required placeholder="Enter the reason for this request"></textarea>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Request Solution</label>
							<div class="col-sm-4">
								<select name="request_solution" class="form-control">
									<option value="">Select Solution</option>
									<option value="Refund">Refund</option>
									<option value="Replace">Replace</option>
									<option value="Repair">Repair</option>
									<option value="Store Credit">Store Credit</option>
									<option value="Partial Refund">Partial Refund</option>
								</select>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Priority Due Date (Days)</label>
							<div class="col-sm-4">
								<input type="number" name="priority_days" class="form-control" min="1" max="30" placeholder="e.g., 7 (for 7 days from now)">
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Forward Logistic</label>
							<div class="col-sm-4">
								<input type="text" name="forward_logistic" class="form-control" placeholder="e.g., J&T Express, LBC">
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Return Logistic</label>
							<div class="col-sm-4">
								<input type="text" name="return_logistic" class="form-control" placeholder="e.g., J&T Express, LBC">
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Return Tracking Number</label>
							<div class="col-sm-4">
								<input type="text" name="return_tracking_number" class="form-control" placeholder="Tracking number for return">
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Evidence (Files)</label>
							<div class="col-sm-4">
								<input type="file" name="evidence[]" class="form-control" multiple accept="image/*,.pdf">
								<small>You can upload multiple files (images or PDF)</small>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Notes</label>
							<div class="col-sm-8">
								<textarea name="notes" class="form-control" rows="3" placeholder="Internal notes (not visible to customer)"></textarea>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label"></label>
							<div class="col-sm-6">
								<button type="submit" class="btn btn-success pull-left" name="form1">Submit</button>
							</div>
						</div>

					</div>
				</div>
			</form>

		</div>
	</div>

</section>

<script>
function loadOrderProducts(paymentId) {
	if(paymentId == '') {
		document.getElementById('product_id').innerHTML = '<option value="">Select Product</option>';
		return;
	}

	var xhr = new XMLHttpRequest();
	xhr.open('POST', 'get-order-products.php', true);
	xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
	xhr.onreadystatechange = function() {
		if(xhr.readyState == 4 && xhr.status == 200) {
			document.getElementById('product_id').innerHTML = xhr.responseText;
		}
	};
	xhr.send('payment_id=' + paymentId + '&seller_id=<?php echo $seller_id; ?>');
}

// Auto-load products if payment_id is preselected
<?php if($preselected_payment_id): ?>
$(document).ready(function() {
	loadOrderProducts('<?php echo $preselected_payment_id; ?>');
});
<?php endif; ?>
</script>

<?php require_once('footer.php'); ?>

