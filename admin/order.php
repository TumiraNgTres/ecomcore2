<?php require_once('header.php'); ?>
<?php require_once(__DIR__ . '/../inc/CoreBridgeConfig.php'); ?>
<?php require_once(__DIR__ . '/../inc/CoreSyncManager.php'); ?>

<?php
$error_message = '';
$success_message = '';

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if(isset($_POST['form1'])) {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error_message = 'Invalid request. Please try again.';
    } else {
        $valid = 1;
        if(empty($_POST['subject_text'])) {
            $valid = 0;
            $error_message .= 'Subject can not be empty\n';
        }
        if(empty($_POST['message_text'])) {
            $valid = 0;
            $error_message .= 'Message can not be empty\n';
        }
        if($valid == 1) {

            $subject_text = strip_tags($_POST['subject_text']);
            $message_text = strip_tags($_POST['message_text']);

            // Getting Customer Email Address
            $cust_email = '';
            $stmt_cust = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_id=?");
            $stmt_cust->execute(array($_POST['cust_id']));
            $cust_result = $stmt_cust->fetchAll(PDO::FETCH_ASSOC);                            
            foreach ($cust_result as $cust_row) {
                $cust_email = $cust_row['cust_email'];
            }
            
            // Validate customer exists
            if (empty($cust_email)) {
                $error_message = 'Customer not found.';
            } else {

        // Getting Admin Email Address
        $stmt_settings = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
        $stmt_settings->execute();
        $settings_result = $stmt_settings->fetchAll(PDO::FETCH_ASSOC);                            
        foreach ($settings_result as $settings_row) {
            $admin_email = $settings_row['contact_email'];
        }

        $order_detail = '';
        $stmt_pay = $pdo->prepare("SELECT * FROM tbl_payment WHERE payment_id=?");
        $stmt_pay->execute(array($_POST['payment_id']));
        $pay_result = $stmt_pay->fetchAll(PDO::FETCH_ASSOC);                            
        foreach ($pay_result as $pay_row) {
            $payment_details = '';
            
            if($pay_row['payment_method'] == 'PayPal'):
                $payment_details = '
Transaction Id: '.$pay_row['txnid'].'<br>
                ';
            elseif($pay_row['payment_method'] == 'Stripe'):
                $payment_details = '
Transaction Id: '.$pay_row['txnid'].'<br>
Card number: '.$pay_row['card_number'].'<br>
Card CVV: '.$pay_row['card_cvv'].'<br>
Card Month: '.$pay_row['card_month'].'<br>
Card Year: '.$pay_row['card_year'].'<br>
                ';
            elseif($pay_row['payment_method'] == 'Cash on Delivery'):
                $payment_details = 'Cash on Delivery';
            elseif($pay_row['payment_method'] == 'PayMongo'):
                $payment_details = '
Transaction Id: '.$pay_row['txnid'].'<br>
                ';
            else:
                $payment_details = 'Payment Method: '.$pay_row['payment_method'];
                if(!empty($pay_row['txnid'])) {
                    $payment_details .= '<br>Transaction Id: '.$pay_row['txnid'];
                }
                if(!empty($pay_row['bank_transaction_info'])) {
                    $payment_details .= '<br>Info: '.$pay_row['bank_transaction_info'];
                }
            endif;

            $order_detail .= '
Customer Name: '.$pay_row['customer_name'].'<br>
Customer Email: '.$pay_row['customer_email'].'<br>
Payment Method: '.$pay_row['payment_method'].'<br>
Payment Date: '.$pay_row['payment_date'].'<br>
Payment Details: <br>'.$payment_details.'<br>
Paid Amount: '.$pay_row['paid_amount'].'<br>
Payment Status: '.$pay_row['payment_status'].'<br>
Shipping Status: '.$pay_row['shipping_status'].'<br>
Payment Id: '.$pay_row['payment_id'].'<br>
            ';
        }

        $i=0;
        $stmt_ord = $pdo->prepare("SELECT * FROM tbl_order WHERE payment_id=?");
        $stmt_ord->execute(array($_POST['payment_id']));
        $ord_result = $stmt_ord->fetchAll(PDO::FETCH_ASSOC);                            
        foreach ($ord_result as $ord_row) {
            $i++;
            $order_detail .= '
<br><b><u>Product Item '.$i.'</u></b><br>
Product Name: '.$ord_row['product_name'].'<br>
Size: '.$ord_row['size'].'<br>
Color: '.$ord_row['color'].'<br>
Quantity: '.$ord_row['quantity'].'<br>
Unit Price: '.$ord_row['unit_price'].'<br>
            ';
        }

        $statement = $pdo->prepare("INSERT INTO tbl_customer_message (subject,message,order_detail,cust_id) VALUES (?,?,?,?)");
        $statement->execute(array($subject_text,$message_text,$order_detail,$_POST['cust_id']));

        // sending email using PHPMailer
        $to_customer = $cust_email;
        $message_body = '
<html><body>
<h3>Message: </h3>
'.$message_text.'
<h3>Order Details: </h3>
'.$order_detail.'
</body></html>
';

        // Use PHPMailer for SMTP
        require_once(__DIR__ . '/../vendor/autoload.php');
        
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        $email_sent = false;
        
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USER;
            $mail->Password   = SMTP_PASS;
            $mail->SMTPSecure = SMTP_SECURE;
            $mail->Port       = SMTP_PORT;
            
            // Recipients
            $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
            $mail->addAddress($to_customer);
            $mail->addReplyTo($admin_email);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject_text;
            $mail->Body    = $message_body;
            
            $mail->send();
            $email_sent = true;
        } catch (\Exception $e) {
            error_log("Admin order email failed: " . $mail->ErrorInfo);
        }
        
        if($email_sent) {
            $success_message = 'Your email to customer is sent successfully.';
        } else {
            $success_message = 'Message saved, but email notification could not be sent.';
        }

            } // end customer validation
        } // end valid check
    } // end CSRF validation
}
?>
<?php
if($error_message != '') {
    echo "<script>alert(" . json_encode($error_message) . ")</script>";
}
if($success_message != '') {
    echo "<script>alert(" . json_encode($success_message) . ")</script>";
}
?>

<?php
// Get filter from URL
$filter = $_GET['filter'] ?? 'all';

// Get synced orders from Core 1
$core1Orders = [];
try {
    $core1Orders = CoreSyncManager::getSyncedOrders($pdo, 'core1');
    $lastSync = CoreSyncManager::getLastSyncTime($pdo, 'orders', 'core1');
} catch (Exception $e) {
    $lastSync = null;
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>View Orders <small>Unified View</small></h1>
	</div>
	<div class="content-header-right" style="float: right; margin-top: 5px;">
        <button class="btn btn-success btn-sm" onclick="syncOrders()" id="syncBtn">
            <i class="fa fa-refresh"></i> Sync from Core 1
        </button>
        <?php if ($lastSync): ?>
            <small class="text-muted" id="lastSync">Last sync: <?php echo $lastSync; ?></small>
        <?php endif; ?>
    </div>
</section>


<section class="content">

    <!-- Filter Tabs -->
    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-tabs" style="margin-bottom: 15px;">
                <li class="<?php echo $filter == 'all' ? 'active' : ''; ?>">
                    <a href="?filter=all">
                        <i class="fa fa-globe"></i> All Orders
                    </a>
                </li>
                <li class="<?php echo $filter == 'core2' ? 'active' : ''; ?>">
                    <a href="?filter=core2">
                        <i class="fa fa-database"></i> Core 2 (Local)
                    </a>
                </li>
                <li class="<?php echo $filter == 'core1' ? 'active' : ''; ?>">
                    <a href="?filter=core1">
                        <i class="fa fa-cloud"></i> Core 1 (Synced)
                        <span class="badge"><?php echo count($core1Orders); ?></span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <?php if ($filter == 'all' || $filter == 'core1'): ?>
    <!-- Core 1 Orders Section -->
    <?php if (!empty($core1Orders)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-cloud"></i> Core 1 Orders (Synced)</h3>
                </div>
                <div class="box-body table-responsive">
                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Source</th>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment Method</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $j = 0; foreach ($core1Orders as $c1order): $j++; ?>
                            <tr class="info">
                                <td><?php echo $j; ?></td>
                                <td><span class="label label-success"><i class="fa fa-cloud"></i> Core 1</span></td>
                                <td>#<?php echo $c1order['source_id']; ?></td>
                                <td><?php echo htmlspecialchars($c1order['customer_name']); ?></td>
                                <td>₱<?php echo number_format($c1order['paid_amount'], 2); ?></td>
                                <td>
                                    <?php 
                                    $statusClass = 'default';
                                    switch($c1order['order_status']) {
                                        case 'pending': $statusClass = 'warning'; break;
                                        case 'processing': $statusClass = 'info'; break;
                                        case 'shipped': $statusClass = 'primary'; break;
                                        case 'delivered': $statusClass = 'success'; break;
                                        case 'cancelled': $statusClass = 'danger'; break;
                                    }
                                    ?>
                                    <span class="label label-<?php echo $statusClass; ?>"><?php echo ucfirst($c1order['order_status']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($c1order['payment_method']); ?></td>
                                <td><?php echo $c1order['order_date']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <?php if ($filter == 'all' || $filter == 'core2'): ?>


      <div class="box box-info">
        
        <div class="box-body table-responsive">
          <table id="example1" class="table table-bordered table-hover table-striped">
			<thead>
			    <tr>
			        <th>#</th>
                    <th>Customer</th>
			        <th>Product Details</th>
                    <th>Seller</th>
                    <th>
                    	Payment Information
                    </th>
                    <th>Paid Amount</th>
                    <th>Payment Status</th>
                    <th>Fulfillment</th>
                    <th>Shipping Status</th>
			        <th>Action</th>
			    </tr>
			</thead>
            <tbody>
            	<?php
            	$i=0;
            	$statement = $pdo->prepare("SELECT * FROM tbl_payment ORDER by id DESC");
            	$statement->execute();
            	$result = $statement->fetchAll(PDO::FETCH_ASSOC);							
            	foreach ($result as $row) {
            		$i++;
            		?>
					<tr class="<?php if($row['payment_status']=='Pending'){echo 'bg-r';}elseif($row['payment_status']=='Cancelled'){echo 'bg-o';}else{echo 'bg-g';} ?>">
	                    <td><?php echo $i; ?></td>
	                    <td>
                            <b>Id:</b> <?php echo $row['customer_id']; ?><br>
                            <b>Name:</b><br> <?php echo $row['customer_name']; ?><br>
                            <b>Email:</b><br> <?php echo $row['customer_email']; ?><br><br>
                            <a href="#" data-toggle="modal" data-target="#model-<?php echo $i; ?>"class="btn btn-warning btn-xs" style="width:100%;margin-bottom:4px;">Send Message</a>
                            <div id="model-<?php echo $i; ?>" class="modal fade" role="dialog">
								<div class="modal-dialog">
									<div class="modal-content">
										<div class="modal-header">
											<button type="button" class="close" data-dismiss="modal">&times;</button>
											<h4 class="modal-title" style="font-weight: bold;">Send Message</h4>
										</div>
										<div class="modal-body" style="font-size: 14px">
											<form action="" method="post">
                                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                                <input type="hidden" name="cust_id" value="<?php echo htmlspecialchars($row['customer_id']); ?>">
                                                <input type="hidden" name="payment_id" value="<?php echo htmlspecialchars($row['payment_id']); ?>">
												<table class="table table-bordered">
													<tr>
														<td>Subject</td>
														<td>
                                                            <input type="text" name="subject_text" class="form-control" style="width: 100%;">
														</td>
													</tr>
                                                    <tr>
                                                        <td>Message</td>
                                                        <td>
                                                            <textarea name="message_text" class="form-control" cols="30" rows="10" style="width:100%;height: 200px;"></textarea>
                                                        </td>
                                                    </tr>
													<tr>
														<td></td>
														<td><input type="submit" value="Send Message" name="form1"></td>
													</tr>
												</table>
											</form>
										</div>
										<div class="modal-footer">
											<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
										</div>
									</div>
								</div>
							</div>
                        </td>
                        <td>
                           <?php
                           $statement1 = $pdo->prepare("SELECT * FROM tbl_order WHERE payment_id=?");
                           $statement1->execute(array($row['payment_id']));
                           $result1 = $statement1->fetchAll(PDO::FETCH_ASSOC);
                           foreach ($result1 as $row1) {
                                echo '<b>Product:</b> '.$row1['product_name'];
                                echo '<br>(<b>Size:</b> '.$row1['size'];
                                echo ', <b>Color:</b> '.$row1['color'].')';
                                echo '<br>(<b>Quantity:</b> '.$row1['quantity'];
                                echo ', <b>Unit Price:</b> '.$row1['unit_price'].')';
                                echo '<br><br>';
                           }
                           ?>
                        </td>
                        <td>
                           <?php
                           // Get seller information for each product in this order
                           $sellers = array();
                           $statement2 = $pdo->prepare("SELECT DISTINCT t1.product_id, t2.seller_id, t3.seller_name 
                                                       FROM tbl_order t1 
                                                       JOIN tbl_product t2 ON t1.product_id = t2.p_id 
                                                       LEFT JOIN tbl_seller t3 ON t2.seller_id = t3.seller_id 
                                                       WHERE t1.payment_id=?");
                           $statement2->execute(array($row['payment_id']));
                           $result2 = $statement2->fetchAll(PDO::FETCH_ASSOC);
                           foreach ($result2 as $row2) {
                                if($row2['seller_name']) {
                                    echo '<b>'.$row2['seller_name'].'</b><br>';
                                    echo '<small>ID: '.$row2['seller_id'].'</small><br><br>';
                                } else {
                                    echo '<span class="text-muted">No Seller</span><br><br>';
                                }
                           }
                           ?>
                        </td>
                        <td>
                        	<?php if($row['payment_method'] == 'PayPal'): ?>
                        		<b>Payment Method:</b> <?php echo '<span style="color:red;"><b>'.$row['payment_method'].'</b></span>'; ?><br>
                        		<b>Payment Id:</b> <?php echo $row['payment_id']; ?><br>
                        		<b>Date:</b> <?php echo $row['payment_date']; ?><br>
                        		<b>Transaction Id:</b> <?php echo $row['txnid']; ?><br>
                        	<?php elseif($row['payment_method'] == 'Stripe'): ?>
                        		<b>Payment Method:</b> <?php echo '<span style="color:red;"><b>'.$row['payment_method'].'</b></span>'; ?><br>
                        		<b>Payment Id:</b> <?php echo $row['payment_id']; ?><br>
								<b>Date:</b> <?php echo $row['payment_date']; ?><br>
                        		<b>Transaction Id:</b> <?php echo $row['txnid']; ?><br>
                        		<b>Card Number:</b> <?php echo $row['card_number']; ?><br>
                        		<b>Card CVV:</b> <?php echo $row['card_cvv']; ?><br>
                        		<b>Expire Month:</b> <?php echo $row['card_month']; ?><br>
                        		<b>Expire Year:</b> <?php echo $row['card_year']; ?><br>
                         	<?php elseif($row['payment_method'] == 'Cash on Delivery'): ?>
                         		<b>Payment Method:</b> <?php echo '<span style="color:red;"><b>'.$row['payment_method'].'</b></span>'; ?><br>
                         		<b>Payment Id:</b> <?php echo $row['payment_id']; ?><br>
                                <b>Date:</b> <?php echo $row['payment_date']; ?><br>
                            <?php else: ?>
                                <b>Payment Method:</b> <?php echo '<span style="color:red;"><b>'.$row['payment_method'].'</b></span>'; ?><br>
                                <b>Payment Id:</b> <?php echo $row['payment_id']; ?><br>
                                <b>Date:</b> <?php echo $row['payment_date']; ?><br>
                                <?php if(!empty($row['bank_transaction_info'])): ?>
                                    <b>Transaction Information:</b> <br><?php echo $row['bank_transaction_info']; ?><br>
                                <?php endif; ?>
                        	<?php endif; ?>
                        </td>
                        <td>P<?php echo $row['paid_amount']; ?></td>
                        <td>
                            <?php echo $row['payment_status']; ?>
                            <br><br>
                            <?php
                                if($row['payment_status']=='Pending'){
                                    ?>
                                    <a href="order-change-status.php?id=<?php echo $row['id']; ?>&task=Completed" class="btn btn-success btn-xs" style="width:100%;margin-bottom:4px;">Mark Complete</a>
                                    <a href="order-change-status.php?id=<?php echo $row['id']; ?>&task=Cancelled" class="btn btn-danger btn-xs" style="width:100%;margin-bottom:4px;">Mark Cancelled</a>
                                    <?php
                                }
                            ?>
                        </td>
                        <td>
                            <?php 
                            // Fulfillment status display
                            $fulfillment_status = $row['fulfillment_status'] ?? 'pending';
                            $status_class = 'default';
                            $status_icon = 'clock-o';
                            
                            switch($fulfillment_status) {
                                case 'processing':
                                    $status_class = 'info';
                                    $status_icon = 'cogs';
                                    break;
                                case 'packed':
                                    $status_class = 'primary';
                                    $status_icon = 'archive';
                                    break;
                                case 'shipped':
                                    $status_class = 'success';
                                    $status_icon = 'truck';
                                    break;
                                case 'delivered':
                                    $status_class = 'success';
                                    $status_icon = 'check-circle';
                                    break;
                                default:
                                    $status_class = 'warning';
                                    $status_icon = 'clock-o';
                            }
                            ?>
                            <span class="label label-<?php echo $status_class; ?>">
                                <i class="fa fa-<?php echo $status_icon; ?>"></i> 
                                <?php echo ucfirst($fulfillment_status); ?>
                            </span>
                            <?php if(isset($row['is_late_shipment']) && $row['is_late_shipment']): ?>
                                <br><span class="label label-danger" style="margin-top:3px;">LATE</span>
                            <?php endif; ?>
                            
                            <?php if(!empty($row['awb_number'])): ?>
                                <br><small><strong>AWB:</strong> <?php echo htmlspecialchars($row['awb_number']); ?></small>
                            <?php endif; ?>
                            
                            <?php if(!empty($row['estimated_delivery_date'])): ?>
                                <br><small><strong>EDT:</strong> <?php echo date('M d', strtotime($row['estimated_delivery_date'])); ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php echo $row['shipping_status']; ?>
                            <br><br>
                            <?php
                            if($row['payment_status']=='Completed') {
                                if($row['shipping_status']=='Pending'){
                                    ?>
                                    <a href="shipping-change-status.php?id=<?php echo $row['id']; ?>&task=Completed" class="btn btn-warning btn-xs" style="width:100%;margin-bottom:4px;">Mark Complete</a>
                                    <?php
                                }
                            }
                            ?>
                        </td>
	                    <td>
                            <a href="#" class="btn btn-danger btn-xs" data-href="order-delete.php?id=<?php echo $row['id']; ?>" data-toggle="modal" data-target="#confirm-delete" style="width:100%;">Delete</a>
	                    </td>
	                </tr>
            		<?php
            	}
            	?>
            </tbody>
          </table>
        </div>
      </div>
  

</section>
<?php endif; ?>

<script>
function syncOrders() {
    const btn = document.getElementById('syncBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Syncing...';
    
    fetch('sync-ajax.php?action=sync&type=orders')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Sync complete! ' + (data.data.synced || 0) + ' orders synced.');
                location.reload();
            } else {
                alert('Sync failed: ' + (data.error || 'Unknown error'));
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-refresh"></i> Sync from Core 1';
            }
        })
        .catch(error => {
            alert('Sync error: ' + error.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-refresh"></i> Sync from Core 1';
        });
}
</script>


<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                Sure you want to delete this item?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a class="btn btn-danger btn-ok">Delete</a>
            </div>
        </div>
    </div>
</div>


<?php require_once('footer.php'); ?>