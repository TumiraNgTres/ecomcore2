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
	$statement = $pdo->prepare("UPDATE tbl_payment SET shipping_status=? WHERE id=?");
	$statement->execute(array($_REQUEST['task'],$_REQUEST['id']));
	if($_REQUEST['task'] == 'Completed') {
		$statement = $pdo->prepare("UPDATE tbl_payment SET delivery_status='Shipped' WHERE id=? AND delivery_status <> 'Delivered'");
		$statement->execute(array($_REQUEST['id']));
	}

	header('location: order.php');
?>