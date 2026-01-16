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

	header('location: order.php');
?>