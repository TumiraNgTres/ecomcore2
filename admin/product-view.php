<?php require_once('header.php'); ?>

<?php
if(!isset($_REQUEST['id'])) {
	header('location: product.php');
	exit;
} else {
	// Check the id is valid or not
	$statement = $pdo->prepare("SELECT * FROM tbl_product WHERE p_id=?");
	$statement->execute(array($_REQUEST['id']));
	$total = $statement->rowCount();
	$result = $statement->fetchAll(PDO::FETCH_ASSOC);
	if( $total == 0 ) {
		header('location: product.php');
		exit;
	}
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>View Product Details</h1>
	</div>
	<div class="content-header-right">
		<a href="product.php" class="btn btn-primary btn-sm">Back to Products</a>
	</div>
</section>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_product WHERE p_id=?");
$statement->execute(array($_REQUEST['id']));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
	$p_id = $row['p_id'];
	$p_name = $row['p_name'];
	$p_old_price = $row['p_old_price'];
	$p_current_price = $row['p_current_price'];
	$p_qty = $row['p_qty'];
	$p_featured_photo = $row['p_featured_photo'];
	$p_description = $row['p_description'];
	$p_short_description = $row['p_short_description'];
	$p_feature = $row['p_feature'];
	$p_condition = $row['p_condition'];
	$p_return_policy = $row['p_return_policy'];
	$p_is_featured = $row['p_is_featured'];
	$p_is_active = $row['p_is_active'];
	$ecat_id = $row['ecat_id'];
	$seller_id = $row['seller_id'];
	$p_total_view = $row['p_total_view'];
	$p_approval_status = $row['p_approval_status'] ?? 'approved';
	$p_rejection_reason = $row['p_rejection_reason'] ?? '';
	$p_approved_at = $row['p_approved_at'] ?? null;
}

// Get category information
$statement = $pdo->prepare("SELECT * 
                        FROM tbl_end_category t1
                        JOIN tbl_mid_category t2
                        ON t1.mcat_id = t2.mcat_id
                        JOIN tbl_top_category t3
                        ON t2.tcat_id = t3.tcat_id
                        WHERE t1.ecat_id=?");
$statement->execute(array($ecat_id));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
	$ecat_name = $row['ecat_name'];
    $mcat_id = $row['mcat_id'];
    $mcat_name = $row['mcat_name'];
    $tcat_id = $row['tcat_id'];
    $tcat_name = $row['tcat_name'];
}

// Get sizes with names
$statement = $pdo->prepare("SELECT t1.size_id, t2.size_name 
                            FROM tbl_product_size t1
                            JOIN tbl_size t2
                            ON t1.size_id = t2.size_id
                            WHERE t1.p_id=?");
$statement->execute(array($_REQUEST['id']));
$sizes = $statement->fetchAll(PDO::FETCH_ASSOC);
$size_names = array();
foreach ($sizes as $size) {
	$size_names[] = $size['size_name'];
}

// Get colors with names
$statement = $pdo->prepare("SELECT t1.color_id, t2.color_name 
                            FROM tbl_product_color t1
                            JOIN tbl_color t2
                            ON t1.color_id = t2.color_id
                            WHERE t1.p_id=?");
$statement->execute(array($_REQUEST['id']));
$colors = $statement->fetchAll(PDO::FETCH_ASSOC);
$color_names = array();
foreach ($colors as $color) {
	$color_names[] = $color['color_name'];
}

// Get other photos
$statement = $pdo->prepare("SELECT * FROM tbl_product_photo WHERE p_id=?");
$statement->execute(array($_REQUEST['id']));
$other_photos = $statement->fetchAll(PDO::FETCH_ASSOC);

// Get seller information
$seller_name = 'No Seller';
if($seller_id) {
	$statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_id=?");
	$statement->execute(array($seller_id));
	$seller_result = $statement->fetchAll(PDO::FETCH_ASSOC);
	if(count($seller_result) > 0) {
		$seller_name = $seller_result[0]['seller_name'];
	}
}
?>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-body">
					<div class="row">
						<div class="col-md-4">
							<h3 style="margin-top: 0;">Featured Photo</h3>
							<?php if($p_featured_photo): ?>
								<img src="../assets/uploads/<?php echo $p_featured_photo; ?>" alt="<?php echo htmlspecialchars($p_name); ?>" style="width:100%; max-width:300px; border:1px solid #ddd; padding:5px;">
							<?php else: ?>
								<p class="text-muted">No featured photo</p>
							<?php endif; ?>
							
							<?php if(count($other_photos) > 0): ?>
								<h3 style="margin-top: 20px;">Other Photos</h3>
								<div style="display: flex; flex-wrap: wrap; gap: 10px;">
									<?php foreach($other_photos as $photo): ?>
										<img src="../assets/uploads/product_photos/<?php echo $photo['photo']; ?>" alt="Product Photo" style="width:150px; height:150px; object-fit:cover; border:1px solid #ddd; padding:5px;">
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
						
						<div class="col-md-8">
							<table class="table table-bordered">
								<tr>
									<td width="200"><strong>Product ID:</strong></td>
									<td><?php echo $p_id; ?></td>
								</tr>
								<tr>
									<td><strong>Product Name:</strong></td>
									<td><?php echo htmlspecialchars($p_name); ?></td>
								</tr>
								<tr>
									<td><strong>Category:</strong></td>
									<td>
										<strong>Top:</strong> <?php echo htmlspecialchars($tcat_name); ?><br>
										<strong>Mid:</strong> <?php echo htmlspecialchars($mcat_name); ?><br>
										<strong>End:</strong> <?php echo htmlspecialchars($ecat_name); ?>
									</td>
								</tr>
								<tr>
									<td><strong>Old Price:</strong></td>
									<td>P<?php echo number_format($p_old_price, 2); ?></td>
								</tr>
								<tr>
									<td><strong>Current Price:</strong></td>
									<td>P<?php echo number_format($p_current_price, 2); ?></td>
								</tr>
								<tr>
									<td><strong>Quantity:</strong></td>
									<td><?php echo $p_qty; ?></td>
								</tr>
								<tr>
									<td><strong>Sizes:</strong></td>
									<td>
										<?php if(count($size_names) > 0): ?>
											<?php echo implode(', ', $size_names); ?>
										<?php else: ?>
											<span class="text-muted">No sizes specified</span>
										<?php endif; ?>
									</td>
								</tr>
								<tr>
									<td><strong>Colors:</strong></td>
									<td>
										<?php if(count($color_names) > 0): ?>
											<?php echo implode(', ', $color_names); ?>
										<?php else: ?>
											<span class="text-muted">No colors specified</span>
										<?php endif; ?>
									</td>
								</tr>
								<tr>
									<td><strong>Is Featured:</strong></td>
									<td>
										<?php if($p_is_featured == 1): ?>
											<span class="badge badge-success" style="background-color:green;">Yes</span>
										<?php else: ?>
											<span class="badge badge-success" style="background-color:red;">No</span>
										<?php endif; ?>
									</td>
								</tr>
								<tr>
									<td><strong>Is Active:</strong></td>
									<td>
										<?php if($p_is_active == 1): ?>
											<span class="badge badge-success" style="background-color:green;">Yes</span>
										<?php else: ?>
											<span class="badge badge-danger" style="background-color:red;">No</span>
										<?php endif; ?>
									</td>
								</tr>
								<tr>
									<td><strong>Total Views:</strong></td>
									<td><?php echo $p_total_view; ?></td>
								</tr>
								<tr>
									<td><strong>Seller:</strong></td>
									<td>
										<?php if($seller_id): ?>
											<b><?php echo htmlspecialchars($seller_name); ?></b><br>
											<small>ID: <?php echo $seller_id; ?></small>
										<?php else: ?>
											<span class="text-muted">No Seller</span>
										<?php endif; ?>
									</td>
								</tr>
								<tr>
									<td><strong>Approval Status:</strong></td>
									<td>
										<?php 
										if($p_approval_status == 'approved') {
											echo '<span class="badge" style="background-color:#28a745;font-size:14px;padding:8px 12px;"><i class="fa fa-check"></i> Approved</span>';
										} elseif($p_approval_status == 'pending') {
											echo '<span class="badge" style="background-color:#ffc107;color:#000;font-size:14px;padding:8px 12px;"><i class="fa fa-clock-o"></i> Pending Approval</span>';
										} else {
											echo '<span class="badge" style="background-color:#dc3545;font-size:14px;padding:8px 12px;"><i class="fa fa-times"></i> Rejected</span>';
										}
										?>
										<?php if($p_approved_at): ?>
											<br><small class="text-muted">on <?php echo date('M d, Y H:i', strtotime($p_approved_at)); ?></small>
										<?php endif; ?>
									</td>
								</tr>
								<?php if($p_approval_status == 'rejected' && !empty($p_rejection_reason)): ?>
								<tr>
									<td><strong>Rejection Reason:</strong></td>
									<td>
										<div class="alert alert-danger" style="margin:0;">
											<?php echo nl2br(htmlspecialchars($p_rejection_reason)); ?>
										</div>
									</td>
								</tr>
								<?php endif; ?>
								<?php if($p_approval_status == 'pending'): ?>
								<tr>
									<td><strong>Actions:</strong></td>
									<td>
								<button type="button" class="btn btn-success" data-toggle="modal" data-target="#approveModal">
									<i class="fa fa-check"></i> Approve Product
								</button>
								<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#rejectModal">
									<i class="fa fa-times"></i> Reject Product
								</button>
							</td>
								</tr>
								<?php endif; ?>
							</table>
						</div>
					</div>
					
					<?php if($p_short_description): ?>
					<div class="row" style="margin-top: 20px;">
						<div class="col-md-12">
							<h3>Short Description</h3>
							<textarea id="view-editor1" class="form-control"><?php echo $p_short_description; ?></textarea>
						</div>
					</div>
					<?php endif; ?>
					
					<?php if($p_description): ?>
					<div class="row" style="margin-top: 20px;">
						<div class="col-md-12">
							<h3>Description</h3>
							<textarea id="view-editor2" class="form-control"><?php echo $p_description; ?></textarea>
						</div>
					</div>
					<?php endif; ?>
					
					<?php if($p_feature): ?>
					<div class="row" style="margin-top: 20px;">
						<div class="col-md-12">
							<h3>Features</h3>
							<textarea id="view-editor3" class="form-control"><?php echo $p_feature; ?></textarea>
						</div>
					</div>
					<?php endif; ?>
					
					<?php if($p_condition): ?>
					<div class="row" style="margin-top: 20px;">
						<div class="col-md-12">
							<h3>Conditions</h3>
							<textarea id="view-editor4" class="form-control"><?php echo $p_condition; ?></textarea>
						</div>
					</div>
					<?php endif; ?>
					
					<?php if($p_return_policy): ?>
					<div class="row" style="margin-top: 20px;">
						<div class="col-md-12">
							<h3>Return Policy</h3>
							<textarea id="view-editor5" class="form-control"><?php echo $p_return_policy; ?></textarea>
						</div>
					</div>
					<?php endif; ?>
					
					<div class="row" style="margin-top: 30px;">
						<div class="col-md-12 text-center">
							<a href="product.php" class="btn btn-primary">Back to Products</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php require_once('footer.php'); ?>

<script>
	$(document).ready(function() {
		<?php if($p_short_description): ?>
		$('#view-editor1').summernote({
			height: 300,
			toolbar: [
				['style', ['style']],
				['font', ['bold', 'italic', 'underline', 'clear']],
				['fontname', ['fontname']],
				['fontsize', ['fontsize']],
				['color', ['color']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'picture', 'video']],
				['view', ['fullscreen', 'codeview', 'help']]
			]
		});
		$('#view-editor1').summernote('disable');
		<?php endif; ?>
		
		<?php if($p_description): ?>
		$('#view-editor2').summernote({
			height: 300,
			toolbar: [
				['style', ['style']],
				['font', ['bold', 'italic', 'underline', 'clear']],
				['fontname', ['fontname']],
				['fontsize', ['fontsize']],
				['color', ['color']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'picture', 'video']],
				['view', ['fullscreen', 'codeview', 'help']]
			]
		});
		$('#view-editor2').summernote('disable');
		<?php endif; ?>
		
		<?php if($p_feature): ?>
		$('#view-editor3').summernote({
			height: 300,
			toolbar: [
				['style', ['style']],
				['font', ['bold', 'italic', 'underline', 'clear']],
				['fontname', ['fontname']],
				['fontsize', ['fontsize']],
				['color', ['color']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'picture', 'video']],
				['view', ['fullscreen', 'codeview', 'help']]
			]
		});
		$('#view-editor3').summernote('disable');
		<?php endif; ?>
		
		<?php if($p_condition): ?>
		$('#view-editor4').summernote({
			height: 300,
			toolbar: [
				['style', ['style']],
				['font', ['bold', 'italic', 'underline', 'clear']],
				['fontname', ['fontname']],
				['fontsize', ['fontsize']],
				['color', ['color']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'picture', 'video']],
				['view', ['fullscreen', 'codeview', 'help']]
			]
		});
		$('#view-editor4').summernote('disable');
		<?php endif; ?>
		
		<?php if($p_return_policy): ?>
		$('#view-editor5').summernote({
			height: 300,
			toolbar: [
				['style', ['style']],
				['font', ['bold', 'italic', 'underline', 'clear']],
				['fontname', ['fontname']],
				['fontsize', ['fontsize']],
				['color', ['color']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'picture', 'video']],
				['view', ['fullscreen', 'codeview', 'help']]
			]
		});
		$('#view-editor5').summernote('disable');
		<?php endif; ?>
	});
</script>

<!-- Reject Modal with Predefined Criteria -->
<?php if($p_approval_status == 'pending'): ?>
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="product-reject.php" method="POST" id="rejectForm">
                <div class="modal-header" style="background-color:#dc3545;color:#fff;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff;opacity:1;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="rejectModalLabel"><i class="fa fa-times-circle"></i> Reject Product</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="product_id" value="<?php echo $p_id; ?>">
                    
                    <div class="alert alert-warning" style="margin-bottom:20px;">
                        <i class="fa fa-exclamation-triangle"></i> 
                        You are about to reject: <strong><?php echo htmlspecialchars($p_name); ?></strong>
                    </div>
                    
                    <!-- Rejection Category Tabs -->
                    <ul class="nav nav-tabs" id="rejectionTabs" style="margin-bottom:15px;">
                        <li class="active"><a data-toggle="tab" href="#tab-content"><i class="fa fa-file-text"></i> Content Issues</a></li>
                        <li><a data-toggle="tab" href="#tab-image"><i class="fa fa-image"></i> Image Issues</a></li>
                        <li><a data-toggle="tab" href="#tab-pricing"><i class="fa fa-money"></i> Pricing/Inventory</a></li>
                        <li><a data-toggle="tab" href="#tab-policy"><i class="fa fa-gavel"></i> Policy Violations</a></li>
                    </ul>
                    
                    <div class="tab-content" style="border:1px solid #ddd;border-top:none;padding:15px;border-radius:0 0 4px 4px;">
                        <!-- Content Issues -->
                        <div id="tab-content" class="tab-pane fade in active">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product title is incomplete or misleading"> Incomplete/misleading product title</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product description is missing or insufficient"> Missing/insufficient description</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product features are not properly specified"> Features not specified</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Short description is missing or too brief"> Missing short description</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product condition information is not provided"> Missing condition info</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Return policy is not specified"> Missing return policy</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Image Issues -->
                        <div id="tab-image" class="tab-pane fade">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product image is low quality or blurry"> Low quality/blurry image</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product image contains watermarks or logos"> Contains watermarks/logos</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product image is missing or placeholder"> Missing product image</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product image does not accurately represent the product"> Image doesn't match product</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Additional product photos are required"> Need additional photos</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Image contains inappropriate or offensive content"> Inappropriate content</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Pricing/Inventory Issues -->
                        <div id="tab-pricing" class="tab-pane fade">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product price is unreasonably high or suspicious"> Unreasonable pricing</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product pricing is inconsistent (old price lower than current)"> Inconsistent pricing</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product quantity/inventory information is invalid"> Invalid inventory</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Size or color options are not properly configured"> Size/color not configured</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product category is incorrectly assigned"> Wrong category</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product appears to be a duplicate listing"> Duplicate listing</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Policy Violations -->
                        <div id="tab-policy" class="tab-pane fade">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product is prohibited or restricted for sale"> Prohibited/restricted item</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product may be counterfeit or infringe on trademarks"> Suspected counterfeit</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product listing violates platform terms of service"> Terms of service violation</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product contains misleading or false claims"> False/misleading claims</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Product requires additional certifications or permits"> Missing certifications</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="rejection-reason" value="Seller account has compliance issues"> Seller compliance issues</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Selected Reasons Summary -->
                    <div class="form-group" style="margin-top:20px;">
                        <label>
                            <i class="fa fa-list"></i> Rejection Reasons 
                            <span class="badge" id="reasonCount" style="background-color:#dc3545;">0</span>
                            <span class="text-danger">*</span>
                        </label>
                        <textarea name="rejection_reason" id="rejection_reason" class="form-control" rows="5" required placeholder="Select reasons above or type custom reasons here..."></textarea>
                        <small class="text-muted"><i class="fa fa-info-circle"></i> This message will be sent to the seller via email and displayed in their dashboard.</small>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="btn-group btn-group-sm" style="margin-top:10px;">
                        <button type="button" class="btn btn-default" onclick="clearAllReasons()"><i class="fa fa-eraser"></i> Clear All</button>
                        <button type="button" class="btn btn-default" onclick="selectAllInTab()"><i class="fa fa-check-square"></i> Select All in Tab</button>
                    </div>
                </div>
                <div class="modal-footer" style="background-color:#f5f5f5;">
                    <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Cancel</button>
                    <button type="submit" class="btn btn-danger" id="submitReject"><i class="fa fa-times-circle"></i> Reject Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Update rejection reasons textarea based on selected checkboxes
function updateRejectionReasons() {
    const checkboxes = document.querySelectorAll('.rejection-reason:checked');
    const reasons = [];
    
    checkboxes.forEach(function(checkbox) {
        reasons.push('• ' + checkbox.value);
    });
    
    const textarea = document.getElementById('rejection_reason');
    const customText = textarea.getAttribute('data-custom-text') || '';
    
    if (reasons.length > 0) {
        textarea.value = reasons.join('\n') + (customText ? '\n\n' + customText : '');
    } else {
        textarea.value = customText;
    }
    
    // Update reason count badge
    document.getElementById('reasonCount').textContent = checkboxes.length;
}

// Clear all selected reasons
function clearAllReasons() {
    document.querySelectorAll('.rejection-reason').forEach(function(checkbox) {
        checkbox.checked = false;
    });
    document.getElementById('rejection_reason').value = '';
    document.getElementById('rejection_reason').setAttribute('data-custom-text', '');
    document.getElementById('reasonCount').textContent = '0';
}

// Select all checkboxes in current active tab
function selectAllInTab() {
    const activeTab = document.querySelector('.tab-pane.active');
    if (activeTab) {
        activeTab.querySelectorAll('.rejection-reason').forEach(function(checkbox) {
            checkbox.checked = true;
        });
        updateRejectionReasons();
    }
}

// Event listeners for checkboxes
$(document).ready(function() {
    $('.rejection-reason').on('change', updateRejectionReasons);
    
    // Reset modal when closed
    $('#rejectModal').on('hidden.bs.modal', function() {
        clearAllReasons();
    });
    
    // Event listeners for approval criteria checkboxes
    $('.approval-criteria').on('change', updateApprovalProgress);
    
    // Reset approval modal when closed
    $('#approveModal').on('hidden.bs.modal', function() {
        clearAllApprovalCriteria();
    });
});

// ===============================
// APPROVAL MODAL FUNCTIONS
// ===============================

// Update approval progress based on checked criteria
function updateApprovalProgress() {
    const totalCriteria = document.querySelectorAll('.approval-criteria').length;
    const checkedCriteria = document.querySelectorAll('.approval-criteria:checked').length;
    const percentage = totalCriteria > 0 ? Math.round((checkedCriteria / totalCriteria) * 100) : 0;
    
    const progressBar = document.getElementById('approvalProgress');
    const submitBtn = document.getElementById('submitApprove');
    const statusSpan = document.getElementById('approvalStatus');
    
    progressBar.style.width = percentage + '%';
    progressBar.textContent = checkedCriteria + ' / ' + totalCriteria + ' Criteria';
    
    // Change progress bar color based on completion
    progressBar.classList.remove('progress-bar-danger', 'progress-bar-warning', 'progress-bar-success');
    if (percentage < 50) {
        progressBar.classList.add('progress-bar-danger');
    } else if (percentage < 100) {
        progressBar.classList.add('progress-bar-warning');
    } else {
        progressBar.classList.add('progress-bar-success');
    }
    
    // Enable/disable submit button and update status
    if (checkedCriteria === totalCriteria) {
        submitBtn.disabled = false;
        statusSpan.innerHTML = '<i class="fa fa-check-circle text-success"></i> All criteria verified - Ready to approve';
    } else {
        submitBtn.disabled = true;
        const remaining = totalCriteria - checkedCriteria;
        statusSpan.innerHTML = '<i class="fa fa-exclamation-circle text-warning"></i> ' + remaining + ' criteria remaining';
    }
}

// Select all approval criteria
function selectAllApprovalCriteria() {
    document.querySelectorAll('.approval-criteria').forEach(function(checkbox) {
        checkbox.checked = true;
    });
    updateApprovalProgress();
}

// Clear all approval criteria
function clearAllApprovalCriteria() {
    document.querySelectorAll('.approval-criteria').forEach(function(checkbox) {
        checkbox.checked = false;
    });
    const notesField = document.getElementById('approval_notes');
    if (notesField) notesField.value = '';
    updateApprovalProgress();
}
</script>

<!-- Approve Modal with Verification Criteria -->
<div class="modal fade" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="product-approve.php" method="POST" id="approveForm">
                <div class="modal-header" style="background-color:#28a745;color:#fff;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff;opacity:1;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="approveModalLabel"><i class="fa fa-check-circle"></i> Approve Product</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="product_id" value="<?php echo $p_id; ?>">
                    
                    <div class="alert alert-info" style="margin-bottom:20px;">
                        <i class="fa fa-info-circle"></i> 
                        Verifying: <strong><?php echo htmlspecialchars($p_name); ?></strong>
                        <br><small>Please verify the following criteria before approving this product.</small>
                    </div>
                    
                    <!-- Approval Criteria Sections -->
                    <div class="panel panel-default">
                        <div class="panel-heading" style="background-color:#e8f5e9;">
                            <h4 class="panel-title"><i class="fa fa-file-text text-success"></i> Content Verification</h4>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="content"> Product title is clear and accurate</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="content"> Description is complete and detailed</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="content"> Features are properly listed</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="content"> Short description is provided</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="content"> Condition information is specified</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="content"> Return policy is clearly stated</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="panel panel-default">
                        <div class="panel-heading" style="background-color:#e3f2fd;">
                            <h4 class="panel-title"><i class="fa fa-image text-primary"></i> Image Verification</h4>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="image"> Main image is high quality</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="image"> Image accurately represents product</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="image"> No watermarks or unauthorized logos</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="image"> No inappropriate content</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="panel panel-default">
                        <div class="panel-heading" style="background-color:#fff3e0;">
                            <h4 class="panel-title"><i class="fa fa-money text-warning"></i> Pricing & Inventory Verification</h4>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="pricing"> Pricing is reasonable and accurate</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="pricing"> Category is correctly assigned</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="pricing"> Inventory quantity is valid</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="pricing"> Size/Color options properly configured</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="panel panel-default">
                        <div class="panel-heading" style="background-color:#fce4ec;">
                            <h4 class="panel-title"><i class="fa fa-gavel text-danger"></i> Compliance Verification</h4>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="compliance"> Product is not prohibited/restricted</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="compliance"> Not suspected counterfeit</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="compliance"> Complies with platform policies</label>
                                    </div>
                                    <div class="checkbox">
                                        <label><input type="checkbox" class="approval-criteria" data-category="compliance"> Seller account is in good standing</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Progress Indicator -->
                    <div class="well well-sm" style="margin-bottom:15px;background-color:#f9f9f9;">
                        <div class="row">
                            <div class="col-md-8">
                                <strong><i class="fa fa-tasks"></i> Verification Progress:</strong>
                                <div class="progress" style="margin:10px 0 0 0;height:25px;">
                                    <div class="progress-bar progress-bar-success" id="approvalProgress" role="progressbar" style="width:0%;line-height:25px;font-size:14px;">
                                        0 / 20 Criteria
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-right">
                                <button type="button" class="btn btn-default btn-sm" onclick="selectAllApprovalCriteria()"><i class="fa fa-check-square"></i> Check All</button>
                                <button type="button" class="btn btn-default btn-sm" onclick="clearAllApprovalCriteria()"><i class="fa fa-square-o"></i> Clear All</button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Admin Notes (Optional) -->
                    <div class="form-group">
                        <label><i class="fa fa-sticky-note"></i> Admin Notes (Optional)</label>
                        <textarea name="approval_notes" id="approval_notes" class="form-control" rows="2" placeholder="Add any internal notes about this approval..."></textarea>
                        <small class="text-muted">These notes are for internal records only and will not be shared with the seller.</small>
                    </div>
                </div>
                <div class="modal-footer" style="background-color:#f5f5f5;">
                    <div class="pull-left">
                        <span id="approvalStatus" class="text-muted"><i class="fa fa-exclamation-circle text-warning"></i> Please verify all criteria before approving</span>
                    </div>
                    <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Cancel</button>
                    <button type="submit" class="btn btn-success" id="submitApprove" disabled><i class="fa fa-check-circle"></i> Approve Product</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
