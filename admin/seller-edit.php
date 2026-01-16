<?php require_once('header.php'); ?>

<?php
if(!isset($_REQUEST['id'])) {
	header('location: seller-management.php');
	exit;
} else {
	// Check the id is valid or not
	$statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_id=?");
	$statement->execute(array($_REQUEST['id']));
	$total = $statement->rowCount();
	$result = $statement->fetchAll(PDO::FETCH_ASSOC);
	if( $total == 0 ) {
		header('location: seller-management.php');
		exit;
	}
}

?>

<?php
foreach($result as $row) {
	$seller_name = $row['seller_name'];
	$seller_email = $row['seller_email'];
	$seller_phone = $row['seller_phone'];
	$seller_status = $row['seller_status'];
	$seller_photo = $row['seller_photo'];
	$created_at = $row['created_at'];
	$seller_archived = isset($row['archived']) ? $row['archived'] : 0;
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Seller Details</h1>
	</div>
	<div class="content-header-right">
		<a href="seller-management.php" class="btn btn-primary btn-sm">View All Sellers</a>
	</div>
</section>

<?php
if($error_message != '') {
    echo "<div class='alert alert-danger' style='margin-bottom:0;'>".$error_message."</div>";
}
if($success_message != '') {
    echo "<div class='alert alert-success' style='margin-bottom:0;'>".$success_message."</div>";
}
?>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-body">
					<div class="row">
						<div class="col-md-8 col-md-offset-2">
							<div class="box box-primary">
								<div class="box-header">
									<h3 class="box-title">Seller Details</h3>
								</div>
								<div class="box-body">
									<div class="text-center" style="margin-bottom: 20px;">
										<?php if($seller_photo): ?>
											<img src="../assets/uploads/<?php echo $seller_photo; ?>" alt="Seller Photo" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover;">
										<?php else: ?>
											<div style="width: 120px; height: 120px; border-radius: 50%; background: #ddd; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
												<i class="fa fa-user" style="font-size: 40px; color: #999;"></i>
											</div>
										<?php endif; ?>
									</div>
									
									<table class="table table-bordered">
										<tr>
											<td><strong>Seller ID:</strong></td>
											<td><?php echo $_REQUEST['id']; ?></td>
										</tr>
										<tr>
											<td><strong>Full Name:</strong></td>
											<td><?php echo htmlspecialchars($seller_name); ?></td>
										</tr>
										<tr>
											<td><strong>Email Address:</strong></td>
											<td><a href="mailto:<?php echo htmlspecialchars($seller_email); ?>"><?php echo htmlspecialchars($seller_email); ?></a></td>
										</tr>
										<tr>
											<td><strong>Phone Number:</strong></td>
											<td><?php echo $seller_phone ? htmlspecialchars($seller_phone) : 'N/A'; ?></td>
										</tr>
										<tr>
											<td><strong>Status:</strong></td>
											<td>
												<?php if($seller_archived == 1): ?>
													<span class="label label-default">Archived</span><br>
												<?php endif; ?>
												<?php if($seller_status == 1): ?>
													<span class="label label-success">Active</span>
												<?php else: ?>
													<span class="label label-warning">Pending/Inactive</span>
												<?php endif; ?>
											</td>
										</tr>
										<tr>
											<td><strong>Joined:</strong></td>
											<td><?php echo date('M j, Y', strtotime($created_at)); ?></td>
										</tr>
										<tr>
											<td><strong>Products:</strong></td>
											<td>
												<?php
												$statement = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_product WHERE seller_id=?");
												$statement->execute(array($_REQUEST['id']));
												$product_count = $statement->fetchAll(PDO::FETCH_ASSOC)[0]['total'];
												echo $product_count . ' products';
												?>
											</td>
										</tr>
									</table>
									
									<div class="text-center">
										<?php if($seller_status == 0): ?>
											<a href="seller-approve.php?id=<?php echo $_REQUEST['id']; ?>" class="btn btn-success" onclick="return confirm('Approve this seller?')">
												<i class="fa fa-check"></i> Approve Seller
											</a>
										<?php else: ?>
											<a href="seller-suspend.php?id=<?php echo $_REQUEST['id']; ?>" class="btn btn-warning" onclick="return confirm('Suspend this seller?')">
												<i class="fa fa-pause"></i> Suspend Seller
											</a>
										<?php endif; ?>
										
										<br><br>
										
										<?php if($seller_archived == 0): ?>
										<a href="#" class="btn btn-warning" data-href="seller-archive.php?id=<?php echo $_REQUEST['id']; ?>" data-toggle="modal" data-target="#confirm-archive">
											<i class="fa fa-archive"></i> Archive Seller
										</a>
										<?php else: ?>
										<a href="#" class="btn btn-success" data-href="seller-unarchive.php?id=<?php echo $_REQUEST['id']; ?>" data-toggle="modal" data-target="#confirm-unarchive">
											<i class="fa fa-undo"></i> Unarchive Seller
										</a>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Archive Confirmation Modal -->
<div class="modal fade" id="confirm-archive" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Archive Confirmation</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure want to archive this seller?</p>
                <p style="color:orange;"><strong>Note:</strong> This will mark the seller as archived. All data will be preserved, but the seller will be hidden from active listings.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a class="btn btn-warning btn-ok">Archive</a>
            </div>
        </div>
    </div>
</div>

<!-- Unarchive Confirmation Modal -->
<div class="modal fade" id="confirm-unarchive" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Unarchive Confirmation</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure want to unarchive this seller?</p>
                <p style="color:green;"><strong>Note:</strong> This will restore the seller to active listings. The seller will be visible again in the system.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a class="btn btn-success btn-ok">Unarchive</a>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
