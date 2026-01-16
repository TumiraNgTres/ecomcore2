<?php require_once('header.php'); ?>

<?php
// Verify CSRF token
if(!isset($_REQUEST['_csrf']) || !$csrf->isTokenValid($_REQUEST['_csrf'])) {
    header('location: seller-management.php');
    exit;
}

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
	// Get seller information
	foreach($result as $row) {
		$seller_photo = $row['seller_photo'];
	}
	
	// Delete seller photo if exists
	if($seller_photo != '' && file_exists('../assets/uploads/'.$seller_photo)) {
		unlink('../assets/uploads/'.$seller_photo);
	}
	
	// Delete shop if exists
	$statement = $pdo->prepare("SELECT * FROM tbl_shop WHERE seller_id=?");
	$statement->execute(array($_REQUEST['id']));
	$shop_result = $statement->fetchAll(PDO::FETCH_ASSOC);
	foreach($shop_result as $shop_row) {
		// Delete shop logo
		if($shop_row['shop_logo'] != '' && file_exists('../assets/uploads/'.$shop_row['shop_logo'])) {
			unlink('../assets/uploads/'.$shop_row['shop_logo']);
		}
		// Delete shop banner
		if($shop_row['shop_banner'] != '' && file_exists('../assets/uploads/'.$shop_row['shop_banner'])) {
			unlink('../assets/uploads/'.$shop_row['shop_banner']);
		}
	}
	
	// Delete shop from database
	$statement = $pdo->prepare("DELETE FROM tbl_shop WHERE seller_id=?");
	$statement->execute(array($_REQUEST['id']));
	
	// Set products seller_id to NULL (don't delete products, just unassign)
	$statement = $pdo->prepare("UPDATE tbl_product SET seller_id=NULL WHERE seller_id=?");
	$statement->execute(array($_REQUEST['id']));
	
	// Delete seller from database
	$statement = $pdo->prepare("DELETE FROM tbl_seller WHERE seller_id=?");
	$statement->execute(array($_REQUEST['id']));

	header('location: seller-management.php?success=deleted');
	exit;
?>
