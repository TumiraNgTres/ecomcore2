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
	$seller_rejection_reason = isset($row['seller_rejection_reason']) ? $row['seller_rejection_reason'] : '';
	$seller_rejected_at = isset($row['seller_rejected_at']) ? $row['seller_rejected_at'] : null;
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
// Handle BIR verification success message
if(isset($_GET['success']) && $_GET['success'] == 'bir_verified') {
    $success_message = 'BIR Certificate of Registration has been verified successfully. A confirmation email has been sent to the seller.';
}
if(isset($_GET['success']) && $_GET['success'] == 'bir_verified_no_email') {
    $success_message = 'BIR Certificate of Registration has been verified successfully. <strong>Note:</strong> Email notification could not be sent. Please inform the seller manually if needed.';
}

// Handle error messages
if(isset($_GET['error']) && $_GET['error'] == 'no_bir_document') {
    $error_message = 'Cannot verify BIR - No BIR Certificate of Registration document uploaded.';
}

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
											<?php elseif($seller_status == 2): ?>
												<span class="label label-danger">Rejected</span>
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
										<?php if($seller_status == 2 && $seller_rejection_reason): ?>
										<tr>
											<td><strong>Rejection Reason:</strong></td>
											<td>
												<div class="alert alert-danger" style="margin: 0;">
													<i class="fa fa-times-circle"></i> <?php echo nl2br(htmlspecialchars($seller_rejection_reason)); ?>
													<?php if($seller_rejected_at): ?>
													<br><small class="text-muted">Rejected on: <?php echo date('M j, Y g:i A', strtotime($seller_rejected_at)); ?></small>
													<?php endif; ?>
												</div>
											</td>
										</tr>
										<?php endif; ?>
									</table>
							
							<!-- Business Information Section -->
							<?php
							// Fetch business information
							$stmt_business = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_id = ?");
							$stmt_business->execute(array($_REQUEST['id']));
							$business_info = $stmt_business->fetch(PDO::FETCH_ASSOC);
							
							if($business_info && $business_info['business_info_complete'] == 1):
							?>
							<hr style="margin: 30px 0;">
							<h4 style="margin-bottom: 20px;"><i class="fa fa-briefcase"></i> Business Information</h4>
							
							<table class="table table-bordered">
								<tr class="bg-primary">
									<td colspan="2"><strong><i class="fa fa-building"></i> Entity Information</strong></td>
								</tr>
								<tr>
									<td width="40%"><strong>Seller Type:</strong></td>
									<td>
										<?php 
										if($business_info['seller_type'] == 'sole_proprietorship') echo 'Sole Proprietorship';
										elseif($business_info['seller_type'] == 'corporation_partnership_cooperative') echo 'Corporation / Partnership / Cooperative';
										elseif($business_info['seller_type'] == 'one_person_corporation') echo 'One Person Corporation';
										else echo 'N/A';
										?>
									</td>
								</tr>
								<?php if($business_info['seller_type'] == 'sole_proprietorship'): ?>
								<tr>
									<td><strong>Individual Name:</strong></td>
									<td><?php echo htmlspecialchars($business_info['individual_registered_name']); ?></td>
								</tr>
								<?php else: ?>
								<tr>
									<td><strong>Business Name:</strong></td>
									<td><?php echo htmlspecialchars($business_info['business_name_trade_name']); ?></td>
								</tr>
								<?php endif; ?>
								<tr>
									<td><strong>General Location:</strong></td>
									<td><?php echo htmlspecialchars($business_info['general_location']); ?></td>
								</tr>
								<tr>
									<td><strong>Registered Address:</strong></td>
									<td><?php echo htmlspecialchars($business_info['registered_address']); ?></td>
								</tr>
								<tr>
									<td><strong>Zip Code:</strong></td>
									<td><?php echo htmlspecialchars($business_info['zip_code']); ?></td>
								</tr>
								
								<tr class="bg-info">
									<td colspan="2"><strong><i class="fa fa-file-text"></i> Business Documents</strong></td>
								</tr>
								<tr>
									<td><strong>Primary Document Type:</strong></td>
									<td><?php echo htmlspecialchars($business_info['primary_business_document_type']); ?></td>
								</tr>
								<tr>
									<td><strong>Primary Document:</strong></td>
									<td>
										<?php if($business_info['primary_business_document']): ?>
											<a href="../assets/uploads/<?php echo htmlspecialchars($business_info['primary_business_document']); ?>" target="_blank" class="btn btn-xs btn-primary">
												<i class="fa fa-download"></i> View Document
											</a>
										<?php else: echo 'N/A'; endif; ?>
									</td>
								</tr>
								<tr>
									<td><strong>Government ID Type:</strong></td>
									<td><?php echo htmlspecialchars($business_info['government_id_type']); ?></td>
								</tr>
								<tr>
									<td><strong>Government ID (Front):</strong></td>
									<td>
										<?php if($business_info['government_id_front']): ?>
											<a href="../assets/uploads/<?php echo htmlspecialchars($business_info['government_id_front']); ?>" target="_blank" class="btn btn-xs btn-primary">
												<i class="fa fa-download"></i> View Document
											</a>
										<?php else: echo 'N/A'; endif; ?>
									</td>
								</tr>
								<tr>
									<td><strong>Government ID (Back):</strong></td>
									<td>
										<?php if($business_info['government_id_back']): ?>
											<a href="../assets/uploads/<?php echo htmlspecialchars($business_info['government_id_back']); ?>" target="_blank" class="btn btn-xs btn-primary">
												<i class="fa fa-download"></i> View Document
											</a>
										<?php else: echo 'N/A'; endif; ?>
									</td>
								</tr>
								
								<tr class="bg-success">
									<td colspan="2"><strong><i class="fa fa-envelope"></i> Contact Information</strong></td>
								</tr>
								<tr>
									<td><strong>Business Email:</strong></td>
									<td><a href="mailto:<?php echo htmlspecialchars($business_info['business_email']); ?>"><?php echo htmlspecialchars($business_info['business_email']); ?></a></td>
								</tr>
								<tr>
									<td><strong>Business Phone:</strong></td>
									<td><?php echo htmlspecialchars($business_info['business_phone']); ?></td>
								</tr>
								
								<tr class="bg-warning">
									<td colspan="2"><strong><i class="fa fa-calculator"></i> Tax Information (BIR)</strong></td>
								</tr>
								<tr>
									<td><strong>TIN:</strong></td>
									<td><?php echo htmlspecialchars($business_info['taxpayer_identification_number']); ?></td>
								</tr>
								<tr>
									<td><strong>VAT Status:</strong></td>
									<td>
										<?php 
										if($business_info['value_added_tax_status'] == 'vat_registered') echo '<span class="label label-success">VAT Registered</span>';
										elseif($business_info['value_added_tax_status'] == 'non_vat_registered') echo '<span class="label label-info">Non-VAT Registered</span>';
										elseif($business_info['value_added_tax_status'] == 'vat_required') echo '<span class="label label-warning">VAT Required</span>';
										else echo 'N/A';
										?>
									</td>
								</tr>
								<tr>
									<td><strong>BIR Certificate of Registration:</strong></td>
									<td>
										<?php if($business_info['bir_certificate_registration']): ?>
											<a href="../assets/uploads/<?php echo htmlspecialchars($business_info['bir_certificate_registration']); ?>" target="_blank" class="btn btn-xs btn-success">
												<i class="fa fa-download"></i> View BIR CoR
											</a>
											<?php if($business_info['bir_certificate_verified']): ?>
												<span class="label label-success">Verified</span>
											<?php else: ?>
												<span class="label label-warning">Pending Verification</span>
												<a href="seller-verify-bir.php?id=<?php echo $_REQUEST['id']; ?>" class="btn btn-xs btn-primary" onclick="return confirm('Verify this BIR Certificate of Registration?')" style="margin-left: 5px;">
													<i class="fa fa-check-circle"></i> Verify BIR
												</a>
											<?php endif; ?>
										<?php else: echo 'N/A'; endif; ?>
									</td>
								</tr>
								<tr>
									<td><strong>Sworn Declaration:</strong></td>
									<td><?php echo ($business_info['submit_sworn_declaration'] == 'yes') ? '<span class="label label-success">Yes</span>' : '<span class="label label-default">No</span>'; ?></td>
								</tr>
								<tr>
									<td><strong>Last Updated:</strong></td>
									<td><?php echo date('M j, Y g:i A', strtotime($business_info['updated_at'])); ?></td>
								</tr>
							</table>
							<?php else: ?>
							<hr style="margin: 30px 0;">
							<div class="alert alert-warning">
								<i class="fa fa-exclamation-triangle"></i> <strong>Business Information Incomplete</strong> - This seller has not completed their business information yet.
							</div>
							<?php endif; ?>

			<!-- Shop Details Section -->
			<?php
			// Fetch shop information
			$stmt_shop = $pdo->prepare("SELECT * FROM tbl_shop WHERE seller_id = ?");
			$stmt_shop->execute(array($_REQUEST['id']));
			$shop_info = $stmt_shop->fetch(PDO::FETCH_ASSOC);
			?>
			<hr style="margin: 30px 0;">
			<h4 style="margin-bottom: 20px;"><i class="fa fa-store"></i> Shop Details</h4>
			
			<?php if($shop_info): ?>
			<div class="row" style="margin-bottom: 20px;">
				<!-- Shop Banner Preview -->
				<?php if($shop_info['shop_banner']): ?>
				<div class="col-md-12" style="margin-bottom: 15px;">
					<div style="position: relative; border-radius: 8px; overflow: hidden; height: 150px;">
						<img src="../assets/uploads/<?php echo htmlspecialchars($shop_info['shop_banner']); ?>" alt="Shop Banner" style="width: 100%; height: 100%; object-fit: cover;">
						<div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 15px; background: linear-gradient(transparent, rgba(0,0,0,0.7));">
							<div style="display: flex; align-items: center;">
								<?php if($shop_info['shop_logo']): ?>
								<img src="../assets/uploads/<?php echo htmlspecialchars($shop_info['shop_logo']); ?>" alt="Shop Logo" style="width: 60px; height: 60px; border-radius: 8px; object-fit: cover; border: 3px solid white; margin-right: 15px;">
								<?php else: ?>
								<div style="width: 60px; height: 60px; border-radius: 8px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; border: 3px solid white; margin-right: 15px;">
									<i class="fa fa-store" style="color: white; font-size: 24px;"></i>
								</div>
								<?php endif; ?>
								<div>
									<h4 style="margin: 0; color: white; text-shadow: 1px 1px 2px rgba(0,0,0,0.5);"><?php echo htmlspecialchars($shop_info['shop_name']); ?></h4>
									<?php if($shop_info['shop_slug']): ?>
									<small style="color: #eee;"><i class="fa fa-link"></i> <?php echo $shop_info['shop_slug']; ?></small>
									<?php endif; ?>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php else: ?>
				<div class="col-md-12" style="margin-bottom: 15px;">
					<div style="display: flex; align-items: center; padding: 15px; background: #f5f5f5; border-radius: 8px;">
						<?php if($shop_info['shop_logo']): ?>
						<img src="../assets/uploads/<?php echo htmlspecialchars($shop_info['shop_logo']); ?>" alt="Shop Logo" style="width: 80px; height: 80px; border-radius: 8px; object-fit: cover; margin-right: 20px;">
						<?php else: ?>
						<div style="width: 80px; height: 80px; border-radius: 8px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; margin-right: 20px;">
							<i class="fa fa-store" style="color: white; font-size: 32px;"></i>
						</div>
						<?php endif; ?>
						<div>
							<h4 style="margin: 0 0 5px 0;"><?php echo htmlspecialchars($shop_info['shop_name']); ?></h4>
							<?php if($shop_info['shop_slug']): ?>
							<small class="text-muted"><i class="fa fa-link"></i> <?php echo $shop_info['shop_slug']; ?></small>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<?php endif; ?>
			</div>
			
			<table class="table table-bordered">
				<tr class="bg-purple" style="color: white;">
					<td colspan="2"><strong><i class="fa fa-store"></i> Shop Information</strong></td>
				</tr>
				<tr>
					<td width="40%"><strong>Shop Name:</strong></td>
					<td><?php echo htmlspecialchars($shop_info['shop_name']); ?></td>
				</tr>
				<tr>
					<td><strong>Shop Slug/URL:</strong></td>
					<td>
						<?php if($shop_info['shop_slug']): ?>
						<a href="../shop.php?slug=<?php echo urlencode($shop_info['shop_slug']); ?>" target="_blank">
							<?php echo htmlspecialchars($shop_info['shop_slug']); ?>
							<i class="fa fa-external-link"></i>
						</a>
						<?php else: ?>
						<span class="text-muted">N/A</span>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td><strong>Shop Description:</strong></td>
					<td>
						<?php if($shop_info['shop_description']): ?>
						<div style="max-height: 100px; overflow-y: auto;">
							<?php echo nl2br(htmlspecialchars($shop_info['shop_description'])); ?>
						</div>
						<?php else: ?>
						<span class="text-muted">No description provided</span>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td><strong>Shop Logo:</strong></td>
					<td>
						<?php if($shop_info['shop_logo']): ?>
						<a href="../assets/uploads/<?php echo htmlspecialchars($shop_info['shop_logo']); ?>" target="_blank" class="btn btn-xs btn-primary">
							<i class="fa fa-image"></i> View Logo
						</a>
						<?php else: ?>
						<span class="text-muted">No logo uploaded</span>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td><strong>Shop Banner:</strong></td>
					<td>
						<?php if($shop_info['shop_banner']): ?>
						<a href="../assets/uploads/<?php echo htmlspecialchars($shop_info['shop_banner']); ?>" target="_blank" class="btn btn-xs btn-primary">
							<i class="fa fa-image"></i> View Banner
						</a>
						<?php else: ?>
						<span class="text-muted">No banner uploaded</span>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td><strong>View Shop Page:</strong></td>
					<td>
						<?php if($shop_info['shop_slug']): ?>
						<a href="../shop.php?slug=<?php echo urlencode($shop_info['shop_slug']); ?>" target="_blank" class="btn btn-xs btn-success">
							<i class="fa fa-external-link"></i> Visit Shop
						</a>
						<?php else: ?>
						<span class="text-muted">Shop URL not configured</span>
						<?php endif; ?>
					</td>
				</tr>
			</table>
			<?php else: ?>
			<div class="alert alert-info">
				<i class="fa fa-info-circle"></i> <strong>No Shop Created</strong> - This seller has not set up their shop yet.
			</div>
			<?php endif; ?>

									
									<div class="text-center">
										<?php if($seller_status == 0 || $seller_status == 2): ?>
										<a href="#" class="btn btn-success" data-toggle="modal" data-target="#approve-seller-modal">
											<i class="fa fa-check"></i> Approve Seller
										</a>
											<?php if($seller_status == 0): ?>
											<a href="#" class="btn btn-danger" data-toggle="modal" data-target="#reject-seller-modal">
												<i class="fa fa-times"></i> Reject Seller
											</a>
											<?php endif; ?>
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

<!-- Approve Seller Modal with Checklist -->
<div class="modal fade" id="approve-seller-modal" tabindex="-1" role="dialog" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: #00a65a; color: white;">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" style="color: white;">&times;</button>
                <h4 class="modal-title" id="approveModalLabel"><i class="fa fa-check-circle"></i> Approve Seller Application</h4>
            </div>
            <div class="modal-body">
                <p>You are about to approve the seller: <strong><?php echo htmlspecialchars($seller_name); ?></strong></p>
                
                <div class="alert alert-warning">
                    <i class="fa fa-exclamation-triangle"></i> <strong>Important:</strong> Please verify that all the following criteria are met before approving this seller.
                </div>
                
                <h4><i class="fa fa-clipboard-check"></i> Approval Checklist</h4>
                <p class="text-muted">Check each item to confirm you have verified it:</p>
                
                <div class="panel panel-default">
                    <div class="panel-heading"><strong><i class="fa fa-id-card"></i> Identity Verification</strong></div>
                    <div class="panel-body">
                        <div class="checkbox">
                            <label><input type="checkbox" class="approval-check"> <strong>Government ID is valid</strong> - Front and back images are clear, not expired, and match the registered name</label>
                        </div>
                        <div class="checkbox">
                            <label><input type="checkbox" class="approval-check"> <strong>Name consistency</strong> - Seller name matches across all documents</label>
                        </div>
                    </div>
                </div>
                
                <div class="panel panel-default">
                    <div class="panel-heading"><strong><i class="fa fa-building"></i> Business Documents</strong></div>
                    <div class="panel-body">
                        <div class="checkbox">
                            <label><input type="checkbox" class="approval-check"> <strong>BIR Certificate of Registration</strong> - Valid, not expired, and taxpayer name matches</label>
                        </div>
                        <div class="checkbox">
                            <label><input type="checkbox" class="approval-check"> <strong>Primary Business Document</strong> - DTI/SEC/CDA registration or valid business permit is provided</label>
                        </div>
                        <div class="checkbox">
                            <label><input type="checkbox" class="approval-check"> <strong>TIN Verification</strong> - Taxpayer Identification Number format is correct</label>
                        </div>
                    </div>
                </div>
                
                <div class="panel panel-default">
                    <div class="panel-heading"><strong><i class="fa fa-info-circle"></i> Business Information</strong></div>
                    <div class="panel-body">
                        <div class="checkbox">
                            <label><input type="checkbox" class="approval-check"> <strong>Complete business details</strong> - Address, contact information, and location are filled</label>
                        </div>
                        <div class="checkbox">
                            <label><input type="checkbox" class="approval-check"> <strong>VAT Status declared</strong> - VAT registration status is specified</label>
                        </div>
                    </div>
                </div>
                
                <div class="panel panel-default">
                    <div class="panel-heading"><strong><i class="fa fa-shield"></i> Legitimacy Check</strong></div>
                    <div class="panel-body">
                        <div class="checkbox">
                            <label><input type="checkbox" class="approval-check"> <strong>No suspicious activity</strong> - Account shows no signs of fraud or suspicious behavior</label>
                        </div>
                        <div class="checkbox">
                            <label><input type="checkbox" class="approval-check"> <strong>Documents are authentic</strong> - All documents appear genuine and unaltered</label>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info" id="approval-status">
                    <i class="fa fa-info-circle"></i> Please check all items above to enable the Approve button.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a href="seller-approve.php?id=<?php echo $_REQUEST['id']; ?>" id="approve-seller-btn" class="btn btn-success disabled">
                    <i class="fa fa-check"></i> Approve Seller
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Reject Seller Modal -->
<div class="modal fade" id="reject-seller-modal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="seller-reject.php" method="POST">
                <div class="modal-header" style="background: #dd4b39; color: white;">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true" style="color: white;">&times;</button>
                    <h4 class="modal-title" id="rejectModalLabel"><i class="fa fa-times-circle"></i> Reject Seller Application</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="seller_id" value="<?php echo $_REQUEST['id']; ?>">
                    <p>You are about to reject the seller: <strong><?php echo htmlspecialchars($seller_name); ?></strong></p>
                    
                    <div class="form-group">
                        <label for="rejection_reason_select"><i class="fa fa-list"></i> Select Rejection Reason <span class="text-danger">*</span></label>
                        <select id="rejection_reason_select" class="form-control" onchange="updateRejectionReason(this)">
                            <option value="">-- Select a reason --</option>
                            <option value="incomplete_documents">Incomplete Business Documents</option>
                            <option value="invalid_bir">Invalid or Expired BIR Certificate</option>
                            <option value="invalid_gov_id">Invalid or Unreadable Government ID</option>
                            <option value="mismatch_info">Information Mismatch (Name/TIN/Documents don't match)</option>
                            <option value="unverifiable_business">Unable to Verify Business Legitimacy</option>
                            <option value="incomplete_business_info">Incomplete Business Information</option>
                            <option value="poor_document_quality">Poor Document Quality (Blurry/Unreadable)</option>
                            <option value="expired_documents">Expired Business Permits or Documents</option>
                            <option value="suspicious_activity">Suspicious Account Activity</option>
                            <option value="other">Other (Specify Below)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="rejection_reason"><i class="fa fa-comment"></i> Rejection Details <span class="text-danger">*</span></label>
                        <textarea name="rejection_reason" id="rejection_reason" class="form-control" rows="5" required placeholder="Please provide additional details about the rejection reason. This will be sent to the seller via email."></textarea>
                        <p class="help-block">Be specific about what documents are missing, incorrect, or why the seller doesn't meet requirements.</p>
                    </div>
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> The seller will receive an email with this rejection reason and instructions to resubmit their application.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="fa fa-times"></i> Reject Seller</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Predefined rejection reason messages
var rejectionReasons = {
    'incomplete_documents': 'Your seller application has been rejected due to incomplete business documents.\n\nRequired documents that are missing or incomplete:\n- [Specify missing documents]\n\nPlease upload all required documents and resubmit your application.',
    'invalid_bir': 'Your seller application has been rejected because the BIR Certificate of Registration you provided is either invalid, expired, or does not match your registered business name.\n\nPlease ensure your BIR Certificate is:\n- Current and not expired\n- Clearly readable\n- Matches your registered business name exactly',
    'invalid_gov_id': 'Your seller application has been rejected because the government ID you provided is either invalid, expired, or unreadable.\n\nPlease upload a clear, valid government ID with:\n- Front and back images\n- All text clearly visible\n- Current (not expired)',
    'mismatch_info': 'Your seller application has been rejected due to information mismatch between your submitted documents.\n\nWe found discrepancies in:\n- [Specify what doesn\'t match]\n\nPlease ensure all documents show consistent information.',
    'unverifiable_business': 'Your seller application has been rejected because we were unable to verify your business legitimacy.\n\nTo help us verify your business:\n- Ensure your business is registered with the appropriate government agencies\n- Provide valid and current business permits\n- Submit additional supporting documents if available',
    'incomplete_business_info': 'Your seller application has been rejected due to incomplete business information.\n\nThe following information is missing or incomplete:\n- [Specify missing fields]\n\nPlease complete all required fields in your business information.',
    'poor_document_quality': 'Your seller application has been rejected because the documents you submitted are of poor quality (blurry, unreadable, or partially cut off).\n\nPlease resubmit clear, high-quality images/scans of all required documents.',
    'expired_documents': 'Your seller application has been rejected because one or more of your business documents have expired.\n\nExpired documents:\n- [Specify expired documents]\n\nPlease renew and upload current versions of these documents.',
    'suspicious_activity': 'Your seller application has been rejected due to suspicious account activity detected during our verification process.\n\nIf you believe this is an error, please contact our support team with additional verification documents.',
    'other': ''
};

// Update rejection reason textarea based on dropdown selection
function updateRejectionReason(selectElement) {
    var selectedValue = selectElement.value;
    var textarea = document.getElementById('rejection_reason');
    
    if (selectedValue && rejectionReasons[selectedValue] !== undefined) {
        textarea.value = rejectionReasons[selectedValue];
        textarea.focus();
    }
}

// Track checkbox changes for approval
$(document).on('change', '.approval-check', function() {
    var totalChecks = $('.approval-check').length;
    var checkedCount = $('.approval-check:checked').length;
    
    if (checkedCount === totalChecks) {
        $('#approve-seller-btn').removeClass('disabled');
        $('#approval-status').html('<i class="fa fa-check-circle"></i> All items verified! You can now approve this seller.');
        $('#approval-status').removeClass('alert-info').addClass('alert-success');
    } else {
        $('#approve-seller-btn').addClass('disabled');
        $('#approval-status').html('<i class="fa fa-info-circle"></i> ' + checkedCount + ' of ' + totalChecks + ' items checked. Please verify all items.');
        $('#approval-status').removeClass('alert-success').addClass('alert-info');
    }
});

// Prevent clicking disabled approve button
$(document).on('click', '#approve-seller-btn', function(e) {
    if ($(this).hasClass('disabled')) {
        e.preventDefault();
        alert('Please check all verification items before approving.');
        return false;
    }
});

// Reset approval checkboxes when modal opens
$('#approve-seller-modal').on('show.bs.modal', function (event) {
    var modal = $(this);
    modal.find('.approval-check').prop('checked', false);
    modal.find('#approve-seller-btn').addClass('disabled');
    modal.find('#approval-status').html('<i class="fa fa-info-circle"></i> Please check all items above to enable the Approve button.');
    modal.find('#approval-status').removeClass('alert-success').addClass('alert-info');
});
</script>

<?php require_once('footer.php'); ?>
