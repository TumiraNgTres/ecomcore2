<?php require_once('header.php'); ?>

<?php
/**
 * Admin Shipping Status Change Handler
 * Updates shipping status and syncs with fulfillment system
 */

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
	$order = $statement->fetch(PDO::FETCH_ASSOC);
}
?>

<?php
	$id = intval($_REQUEST['id']);
	$task = $_REQUEST['task'];
	
	// Update shipping status
	$statement = $pdo->prepare("UPDATE tbl_payment SET shipping_status=? WHERE id=?");
	$statement->execute(array($task, $id));
	
	// Sync fulfillment status
	if($task == 'Completed') {
		$statement = $pdo->prepare("UPDATE tbl_payment SET delivery_status='Shipped', fulfillment_status='shipped' WHERE id=? AND delivery_status <> 'Delivered'");
		$statement->execute(array($id));
	}
	
	// Log the fulfillment action
	try {
		$stmt = $pdo->prepare("INSERT INTO tbl_fulfillment_log 
							   (payment_id, seller_id, action, old_status, new_status, notes, performed_by, performed_by_id, created_at) 
							   VALUES (?, NULL, ?, ?, ?, ?, 'admin', ?, NOW())");
		$stmt->execute([
			$order['payment_id'],
			'shipping_status_change',
			$order['shipping_status'],
			$task,
			'Admin updated shipping status',
			$_SESSION['user']['id'] ?? 1
		]);
	} catch (Exception $e) {
		error_log('Fulfillment Log Error: ' . $e->getMessage());
	}
	
	// Notify customer about shipping status update
	try {
		include_once('inc/NotificationManager.php');
		$notificationManager = new NotificationManager($pdo);
		
		if($order['customer_id']) {
			$status_message = ($task == 'Completed') ? 'Your order has been shipped!' : 'Shipping status updated: ' . $task;
			$notificationManager->notifyOrderStatusUpdate(
				$order['customer_id'],
				$order['payment_id'],
				$status_message
			);
		}
	} catch (Exception $e) {
		error_log('Notification Error: ' . $e->getMessage());
	}

	header('location: order.php');
?>