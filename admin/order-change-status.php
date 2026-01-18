<?php require_once('header.php'); ?>

<?php
if( !isset($_REQUEST['id']) || !isset($_REQUEST['task']) ) {
	header('location: logout.php');
	exit;
} else {
	// Check the id is valid or not
	$statement = $pdo->prepare("SELECT * FROM tbl_payment WHERE id=?");
	$statement->execute(array($_REQUEST['id']));
	$total = $statement->rowCount();
	if( $total == 0 ) {
		header('location: logout.php');
		exit;
	}
}
?>

<?php
	// Get payment details before updating
	$statement = $pdo->prepare("SELECT * FROM tbl_payment WHERE id=?");
	$statement->execute(array($_REQUEST['id']));
	$payment = $statement->fetch(PDO::FETCH_ASSOC);
	$old_status = $payment['payment_status'];
	$payment_id = $payment['payment_id'];
	
	// Update payment status
	$statement = $pdo->prepare("UPDATE tbl_payment SET payment_status=? WHERE id=?");
	$statement->execute(array($_REQUEST['task'],$_REQUEST['id']));
	if($_REQUEST['task'] == 'Cancelled') {
		$statement = $pdo->prepare("UPDATE tbl_payment SET delivery_status='Cancelled', delivery_confirmed_at=NULL WHERE id=?");
		$statement->execute(array($_REQUEST['id']));
	}

	// If order is being cancelled and was previously Pending or Completed, restore stock
	if($_REQUEST['task'] == 'Cancelled' && ($old_status == 'Pending' || $old_status == 'Completed')) {
		// Get order items for this payment
		$statement = $pdo->prepare("SELECT * FROM tbl_order WHERE payment_id = ?");
		$statement->execute(array($payment_id));
		$order_items = $statement->fetchAll(PDO::FETCH_ASSOC);
		
		foreach ($order_items as $item) {
			// Restore product stock
			$statement = $pdo->prepare("UPDATE tbl_product SET p_qty = p_qty + ? WHERE p_id = ?");
			$statement->execute(array($item['quantity'], $item['product_id']));
		}
	}

	// Send notifications when order is cancelled
	if($_REQUEST['task'] == 'Cancelled') {
		try {
			include_once('inc/NotificationManager.php');
			$notificationManager = new NotificationManager($pdo);
			
			// Notify customer about cancellation
			$notificationManager->notifyOrderCancelled($payment['customer_id'], $payment_id, 'admin');
			
			// Get order items and notify sellers
			$statement = $pdo->prepare("SELECT o.*, p.seller_id, p.p_name 
			                           FROM tbl_order o 
			                           LEFT JOIN tbl_product p ON o.product_id = p.p_id 
			                           WHERE o.payment_id = ?");
			$statement->execute(array($payment_id));
			$order_items = $statement->fetchAll(PDO::FETCH_ASSOC);
			
			$notifiedSellers = [];
			foreach ($order_items as $item) {
				if($item['seller_id'] && !in_array($item['seller_id'], $notifiedSellers)) {
					$notificationManager->notifySellerOrderCancelled(
						$item['seller_id'],
						$payment_id,
						$item['product_name']
					);
					$notifiedSellers[] = $item['seller_id'];
				}
			}
		} catch (Exception $e) {
			error_log('Notification Error: ' . $e->getMessage());
		}
	}

	header('location: order.php');
?>