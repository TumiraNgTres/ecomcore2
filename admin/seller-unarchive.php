<?php require_once('header.php'); ?>

<?php
if(!isset($_REQUEST['id'])) {
	header('location: logout.php');
	exit;
} else {
	// Check the id is valid or not
	$statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_id=?");
	$statement->execute(array($_REQUEST['id']));
	$total = $statement->rowCount();
	$result = $statement->fetchAll(PDO::FETCH_ASSOC);
	if( $total == 0 ) {
		header('location: logout.php');
		exit;
	}
}
?>

<?php
	try {
		// Unarchive seller (set archived back to 0)
		$statement = $pdo->prepare("UPDATE tbl_seller SET archived=0 WHERE seller_id=?");
		$statement->execute(array($_REQUEST['id']));

		header('location: seller-management.php?success=unarchived');
	} catch(PDOException $e) {
		// Error occurred, redirect with error message
		header('location: seller-management.php?error=unarchive_failed');
	}
?>

