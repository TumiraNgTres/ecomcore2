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
		// Check if archived column exists
		$check_column = $pdo->query("SHOW COLUMNS FROM tbl_seller LIKE 'archived'");
		if($check_column->rowCount() == 0) {
			// Column doesn't exist, add it
			$pdo->exec("ALTER TABLE tbl_seller ADD COLUMN archived INT(1) NOT NULL DEFAULT 0 AFTER seller_status");
			$pdo->exec("ALTER TABLE tbl_seller ADD INDEX idx_archived (archived)");
		}
		
		// Archive seller (soft delete - keep all data intact)
		$statement = $pdo->prepare("UPDATE tbl_seller SET archived=1 WHERE seller_id=?");
		$statement->execute(array($_REQUEST['id']));

		header('location: seller-management.php?success=archived');
	} catch(PDOException $e) {
		// Error occurred, redirect with error message
		header('location: seller-management.php?error=archive_failed');
	}
?>

