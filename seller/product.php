<?php require_once('header.php'); ?>

<section class="content-header">
	<div class="content-header-left">
		<h1>View Products</h1>
	</div>
	<div class="content-header-right">
		<a href="product-add.php" class="btn btn-primary btn-sm">Add Product</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-body table-responsive">
					<table id="example1" class="table table-bordered table-hover table-striped">
					<thead class="thead-dark">
							<tr>
								<th width="10">#</th>
								<th>Photo</th>
								<th width="160">Product Name</th>
								<th width="60">Old Price</th>
								<th width="60">(C) Price</th>
								<th width="60">Quantity</th>
								<th>Featured?</th>
								<th>Active?</th>
								<th>Approval</th>
								<th>Category</th>
								<th width="80">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$seller_id = $_SESSION['seller']['seller_id'];
							$i=0;
							$statement = $pdo->prepare("SELECT
														
														t1.p_id,
														t1.p_name,
														t1.p_old_price,
														t1.p_current_price,
														t1.p_qty,
														t1.p_featured_photo,
														t1.p_is_featured,
														t1.p_is_active,
														t1.ecat_id,
														t1.p_approval_status,
														t1.p_rejection_reason,

														t2.ecat_id,
														t2.ecat_name,

														t3.mcat_id,
														t3.mcat_name,

														t4.tcat_id,
														t4.tcat_name

							                           	FROM tbl_product t1
							                           	JOIN tbl_end_category t2
							                           	ON t1.ecat_id = t2.ecat_id
							                           	JOIN tbl_mid_category t3
							                           	ON t2.mcat_id = t3.mcat_id
							                           	JOIN tbl_top_category t4
							                           	ON t3.tcat_id = t4.tcat_id
							                           	WHERE t1.seller_id = ?
							                           	ORDER BY t1.p_id DESC
							                           	");
							$statement->execute(array($seller_id));
							$result = $statement->fetchAll(PDO::FETCH_ASSOC);
							foreach ($result as $row) {
								$i++;
								?>
								<tr>
									<td><?php echo $i; ?></td>
									<td style="width:82px;"><img src="../assets/uploads/<?php echo $row['p_featured_photo']; ?>" alt="<?php echo $row['p_name']; ?>" style="width:80px;"></td>
									<td><?php echo $row['p_name']; ?></td>
									<td>P<?php echo $row['p_old_price']; ?></td>
									<td>P<?php echo $row['p_current_price']; ?></td>
									<td><?php echo $row['p_qty']; ?></td>
									<td>
										<?php if($row['p_is_featured'] == 1) {echo '<span class="badge badge-success" style="background-color:green;">Yes</span>';} else {echo '<span class="badge badge-success" style="background-color:red;">No</span>';} ?>
									</td>
									<td>
										<?php if($row['p_is_active'] == 1) {echo '<span class="badge badge-success" style="background-color:green;">Yes</span>';} else {echo '<span class="badge badge-danger" style="background-color:red;">No</span>';} ?>
									</td>
									<td>
										<?php 
										$approval_status = $row['p_approval_status'] ?? 'approved';
										if($approval_status == 'approved') {
											echo '<span class="badge" style="background-color:#28a745;"><i class="fa fa-check"></i> Approved</span>';
										} elseif($approval_status == 'pending') {
											echo '<span class="badge" style="background-color:#ffc107;color:#000;"><i class="fa fa-clock-o"></i> Pending</span>';
										} else {
									echo '<span class="badge" style="background-color:#dc3545;"><i class="fa fa-times"></i> Rejected</span>';
									if(!empty($row['p_rejection_reason'])) {
										echo '<br><a href="#" class="btn btn-xs btn-warning" style="margin-top:3px;" data-toggle="modal" data-target="#rejectionModal'.$row['p_id'].'"><i class="fa fa-info-circle"></i> View Reason</a>';
									}
								}
										?>
									</td>
									<td><?php echo $row['tcat_name']; ?><br><?php echo $row['mcat_name']; ?><br><?php echo $row['ecat_name']; ?></td>
									<td>										
										<a href="product-edit.php?id=<?php echo $row['p_id']; ?>" class="btn btn-primary btn-xs">Edit</a>
										<a href="#" class="btn btn-danger btn-xs" data-href="product-delete.php?id=<?php echo $row['p_id']; ?>" data-toggle="modal" data-target="#confirm-delete">Delete</a>  
									</td>
								</tr>
								<?php
							}
							?>							
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Rejection Reason Modals -->
<?php
// Re-fetch the products to generate modals for rejected ones
$statement = $pdo->prepare("SELECT p_id, p_name, p_approval_status, p_rejection_reason FROM tbl_product WHERE seller_id = ? AND p_approval_status = 'rejected' AND p_rejection_reason IS NOT NULL");
$statement->execute(array($seller_id));
$rejectedProducts = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($rejectedProducts as $rejProduct):
?>
<div class="modal fade" id="rejectionModal<?php echo $rejProduct['p_id']; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><i class="fa fa-exclamation-circle text-danger"></i> Product Rejection Reason</h4>
            </div>
            <div class="modal-body">
                <p><strong>Product:</strong> <?php echo htmlspecialchars($rejProduct['p_name']); ?></p>
                <hr>
                <div class="alert alert-danger">
                    <strong><i class="fa fa-info-circle"></i> Reason for rejection:</strong>
                    <p style="margin-top:10px;"><?php echo nl2br(htmlspecialchars($rejProduct['p_rejection_reason'])); ?></p>
                </div>
                <p class="text-muted"><small>Please edit your product to address these concerns and save it to resubmit for approval.</small></p>
            </div>
            <div class="modal-footer">
                <a href="product-edit.php?id=<?php echo $rejProduct['p_id']; ?>" class="btn btn-primary"><i class="fa fa-edit"></i> Edit Product</a>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>


<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure want to delete this item?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a class="btn btn-danger btn-ok">Delete</a>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
