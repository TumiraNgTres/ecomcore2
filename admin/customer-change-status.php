<?php require_once('header.php'); ?>

<?php
if(!isset($_REQUEST['id'])) {
	header('location: logout.php');
	exit;
} else {
	// Check the id is valid or not
	$statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_id=?");
	$statement->execute(array($_REQUEST['id']));
	$total = $statement->rowCount();
	if( $total == 0 ) {
		header('location: logout.php');
		exit;
	} else {
		$result = $statement->fetchAll(PDO::FETCH_ASSOC);							
		foreach ($result as $row) {
			$cust_status = $row['cust_status'];
		}
	}
}
?>

<?php
if($cust_status == 0) {$final = 1;} else {$final = 0;}
$statement = $pdo->prepare("UPDATE tbl_customer SET cust_status=? WHERE cust_id=?");
$statement->execute(array($final,$_REQUEST['id']));

// If status changed from inactive (0) to active (1), send registration approval notification
if($cust_status == 0 && $final == 1) {
	// Get customer name for notification
	$statement = $pdo->prepare("SELECT cust_name FROM tbl_customer WHERE cust_id=?");
	$statement->execute(array($_REQUEST['id']));
	$customer = $statement->fetch(PDO::FETCH_ASSOC);
	
	// Send notification to customer
	require_once('inc/NotificationManager.php');
	$notificationManager = new NotificationManager($pdo);
	$notificationManager->notifyCustomerRegistrationApproved($_REQUEST['id'], $customer['cust_name']);
}

header('location: customer.php');
?>