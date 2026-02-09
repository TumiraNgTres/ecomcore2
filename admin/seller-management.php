<?php require_once('header.php'); ?>

<?php
if(isset($_GET['success']) && $_GET['success'] == 'archived') {
    $success_message = 'Seller archived successfully.';
}

if(isset($_GET['success']) && $_GET['success'] == 'unarchived') {
    $success_message = 'Seller unarchived successfully.';
}

if(isset($_GET['success']) && $_GET['success'] == 'approved') {
    $success_message = 'Seller account has been approved successfully. An email notification has been sent to the seller.';
}

if(isset($_GET['success']) && $_GET['success'] == 'suspended') {
    $success_message = 'Seller account has been suspended successfully.';
}

if(isset($_GET['error']) && $_GET['error'] == 'archive_failed') {
    $error_message = 'Failed to archive seller. Please try again or contact support.';
}

if(isset($_GET['error']) && $_GET['error'] == 'unarchive_failed') {
    $error_message = 'Failed to unarchive seller. Please try again or contact support.';
}

// Handle rejection messages from session
if(isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
if(isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

if(isset($_POST['form1'])) {
    $valid = 1;
    
    if(empty($_POST['seller_name'])) {
        $valid = 0;
        $error_message .= 'Seller name cannot be empty.\n';
    }
    
    if(empty($_POST['seller_email'])) {
        $valid = 0;
        $error_message .= 'Email cannot be empty.\n';
    } else {
        if(!filter_var($_POST['seller_email'], FILTER_VALIDATE_EMAIL)) {
            $valid = 0;
            $error_message .= 'Email format is not valid.\n';
        } else {
            $statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_email=? AND seller_id!=?");
            $statement->execute(array($_POST['seller_email'], $_POST['seller_id']));
            $total = $statement->rowCount();
            if($total) {
                $valid = 0;
                $error_message .= 'Email already exists.\n';
            }
        }
    }
    
    if($valid == 1) {
        $statement = $pdo->prepare("UPDATE tbl_seller SET seller_name=?, seller_email=?, seller_phone=?, seller_status=? WHERE seller_id=?");
        $statement->execute(array($_POST['seller_name'], $_POST['seller_email'], $_POST['seller_phone'], $_POST['seller_status'], $_POST['seller_id']));
        
        $success_message = 'Seller information updated successfully.';
    }
}

?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Seller Management</h1>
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
                <div class="box-body table-responsive">
                    
                    <!-- Statistics Panel -->
                    <div class="row" style="margin-bottom: 20px;">
                        <?php
                        // Exclude archived sellers from statistics
                        $statement = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_seller WHERE archived = 0");
                        $statement->execute();
                        $total_sellers = $statement->fetchAll(PDO::FETCH_ASSOC)[0]['total'];
                        
                        $statement = $pdo->prepare("SELECT COUNT(*) as active FROM tbl_seller WHERE seller_status = 1 AND archived = 0");
                        $statement->execute();
                        $active_sellers = $statement->fetchAll(PDO::FETCH_ASSOC)[0]['active'];
                        
                        $statement = $pdo->prepare("SELECT COUNT(*) as pending FROM tbl_seller WHERE seller_status = 0 AND archived = 0");
                        $statement->execute();
                        $pending_sellers = $statement->fetchAll(PDO::FETCH_ASSOC)[0]['pending'];
                        
                        $statement = $pdo->prepare("SELECT COUNT(*) as rejected FROM tbl_seller WHERE seller_status = 2 AND archived = 0");
                        $statement->execute();
                        $rejected_sellers = $statement->fetchAll(PDO::FETCH_ASSOC)[0]['rejected'];
                        
                        $statement = $pdo->prepare("SELECT COUNT(*) as archived FROM tbl_seller WHERE archived = 1");
                        $statement->execute();
                        $archived_sellers = $statement->fetchAll(PDO::FETCH_ASSOC)[0]['archived'];
                        ?>
                        
                        <div class="col-lg-3 col-xs-6">
                            <div class="small-box bg-aqua">
                                <div class="inner">
                                    <h3><?php echo $total_sellers; ?></h3>
                                    <p>Total Sellers</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-bag"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-xs-6">
                            <div class="small-box bg-green">
                                <div class="inner">
                                    <h3><?php echo $active_sellers; ?></h3>
                                    <p>Active Sellers</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-stats-bars"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-xs-6">
                            <div class="small-box bg-yellow">
                                <div class="inner">
                                    <h3><?php echo $pending_sellers; ?></h3>
                                    <p>Pending Approval</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-person-add"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-xs-6">
                            <div class="small-box bg-red">
                                <div class="inner">
                                    <h3><?php echo $rejected_sellers; ?></h3>
                                    <p>Rejected Sellers</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-close-circled"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="30">#</th>
                                <th width="150">Seller Info</th>
                                <th width="150">Shop Details</th>
                                <th width="120">Contact</th>
                                <th width="100">Products</th>
                                <th width="80">Status</th>
                                <th width="100">Joined</th>
                                <th width="120">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        	<?php
                        	$i=0;
                        	// Include archived sellers in the listing with shop info
                        	$statement = $pdo->prepare("SELECT s.*, sh.shop_name, sh.shop_logo, sh.shop_slug, sh.shop_description,
                                                           COUNT(p.p_id) as product_count 
                                                    FROM tbl_seller s 
                                                    LEFT JOIN tbl_shop sh ON s.seller_id = sh.seller_id
                                                    LEFT JOIN tbl_product p ON s.seller_id = p.seller_id 
                                                    GROUP BY s.seller_id 
                                                    ORDER BY s.archived ASC, s.seller_id DESC");
                        	$statement->execute();
                        	$result = $statement->fetchAll(PDO::FETCH_ASSOC);
                        	foreach ($result as $row) {
                        		$i++;
                        		$is_archived = isset($row['archived']) && $row['archived'] == 1;
                        		?>
        					<tr <?php echo $is_archived ? 'style="opacity: 0.6; background-color: #f5f5f5;"' : ''; ?>>
        	                    <td><?php echo $i; ?></td>
        	                    <td>
        	                        <div style="display: flex; align-items: center;">
        	                            <?php if($row['seller_photo']): ?>
        	                                <img src="../assets/uploads/<?php echo $row['seller_photo']; ?>" alt="Photo" style="width: 40px; height: 40px; border-radius: 50%; margin-right: 10px;">
        	                            <?php else: ?>
        	                                <div style="width: 40px; height: 40px; border-radius: 50%; background: #ddd; display: flex; align-items: center; justify-content: center; margin-right: 10px;">
        	                                    <i class="fa fa-user"></i>
        	                                </div>
        	                            <?php endif; ?>
        	                            <div>
        	                                <strong><?php echo $row['seller_name']; ?></strong><br>
        	                                <small>ID: <?php echo $row['seller_id']; ?></small>
        	                            </div>
        	                        </div>
        	                    </td>
        	                    <td>
        	                        <?php if($row['shop_name']): ?>
        	                            <div style="display: flex; align-items: center;">
        	                                <?php if($row['shop_logo']): ?>
        	                                    <img src="../assets/uploads/<?php echo $row['shop_logo']; ?>" alt="Shop Logo" style="width: 35px; height: 35px; border-radius: 4px; margin-right: 8px; object-fit: cover;">
        	                                <?php else: ?>
        	                                    <div style="width: 35px; height: 35px; border-radius: 4px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; margin-right: 8px;">
        	                                        <i class="fa fa-store" style="color: white; font-size: 14px;"></i>
        	                                    </div>
        	                                <?php endif; ?>
        	                                <div>
        	                                    <strong><?php echo htmlspecialchars($row['shop_name']); ?></strong><br>
        	                                    <?php if($row['shop_slug']): ?>
        	                                        <small class="text-muted"><i class="fa fa-link"></i> <?php echo $row['shop_slug']; ?></small>
        	                                    <?php endif; ?>
        	                                </div>
        	                            </div>
        	                            <?php if($row['shop_description']): ?>
        	                                <div style="margin-top: 5px; font-size: 11px; color: #666; max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?php echo htmlspecialchars($row['shop_description']); ?>">
        	                                    <?php echo htmlspecialchars(substr($row['shop_description'], 0, 50)); ?><?php echo strlen($row['shop_description']) > 50 ? '...' : ''; ?>
        	                                </div>
        	                            <?php endif; ?>
        	                        <?php else: ?>
        	                            <span class="text-muted"><i class="fa fa-times-circle"></i> No shop setup</span>
        	                        <?php endif; ?>
        	                    </td>
        	                    <td>
        	                        <strong>Email:</strong><br>
        	                        <a href="mailto:<?php echo $row['seller_email']; ?>"><?php echo $row['seller_email']; ?></a><br>
        	                        <strong>Phone:</strong><br>
        	                        <?php echo $row['seller_phone'] ? $row['seller_phone'] : 'N/A'; ?>
        	                    </td>
        	                    <td>
        	                        <span class="badge bg-blue"><?php echo $row['product_count']; ?> Products</span>
        	                        <?php if($row['product_count'] > 0): ?>
        	                            <br><a href="product.php?seller_id=<?php echo $row['seller_id']; ?>" class="btn btn-xs btn-info" style="margin-top: 5px;">View Products</a>
        	                        <?php endif; ?>
        	                    </td>
        	                    <td>
        	                        <?php if(isset($row['archived']) && $row['archived'] == 1): ?>
        	                            <span class="label label-default">Archived</span><br>
        	                        <?php endif; ?>
        	                        <?php if($row['seller_status'] == 1): ?>
        	                            <span class="label label-success">Active</span>
        	                        <?php elseif($row['seller_status'] == 2): ?>
        	                            <span class="label label-danger">Rejected</span>
        	                        <?php else: ?>
        	                            <span class="label label-warning">Pending</span>
        	                        <?php endif; ?>
        	                    </td>
        	                    <td>
        	                        <?php echo date('M j, Y', strtotime($row['created_at'])); ?>
        	                    </td>
        	                    <td>
        	                        <div class="btn-group-vertical" style="width: 100%;">
        	                            <?php if($row['seller_status'] == 0 || $row['seller_status'] == 2): ?>
        	                                <a href="#" class="btn btn-success btn-xs" data-toggle="modal" data-target="#approve-seller-modal" data-seller-id="<?php echo $row['seller_id']; ?>" data-seller-name="<?php echo htmlspecialchars($row['seller_name']); ?>">
        	                                    <i class="fa fa-check"></i> Approve
        	                                </a>
        	                                <?php if($row['seller_status'] == 0): ?>
        	                                <a href="#" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#reject-seller-modal" data-seller-id="<?php echo $row['seller_id']; ?>" data-seller-name="<?php echo htmlspecialchars($row['seller_name']); ?>">
        	                                    <i class="fa fa-times"></i> Reject
        	                                </a>
        	                                <?php endif; ?>
        	                            <?php else: ?>
        	                                <a href="#" class="btn btn-warning btn-xs" data-toggle="modal" data-target="#suspend-seller-modal" data-seller-id="<?php echo $row['seller_id']; ?>" data-seller-name="<?php echo htmlspecialchars($row['seller_name']); ?>">
        	                                    <i class="fa fa-pause"></i> Suspend
        	                                </a>
        	                            <?php endif; ?>
        	                            
        	                            <a href="seller-edit.php?id=<?php echo $row['seller_id']; ?>" class="btn btn-primary btn-xs">
        	                                <i class="fa fa-info-circle"></i> Seller Details
        	                            </a>
        	                            
        	                            <?php if(!isset($row['archived']) || $row['archived'] == 0): ?>
        	                            <a href="#" class="btn btn-warning btn-xs" data-href="seller-archive.php?id=<?php echo $row['seller_id']; ?>" data-toggle="modal" data-target="#confirm-archive">
        	                                <i class="fa fa-archive"></i> Archive
        	                            </a>
        	                            <?php else: ?>
        	                            <a href="#" class="btn btn-success btn-xs" data-href="seller-unarchive.php?id=<?php echo $row['seller_id']; ?>" data-toggle="modal" data-target="#confirm-unarchive">
        	                                <i class="fa fa-undo"></i> Unarchive
        	                            </a>
        	                            <?php endif; ?>
        	                        </div>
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
                    <input type="hidden" name="seller_id" id="reject-seller-id" value="">
                    <p>You are about to reject the seller: <strong id="reject-seller-name"></strong></p>
                    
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

<!-- Approve Seller Modal with Checklist -->
<div class="modal fade" id="approve-seller-modal" tabindex="-1" role="dialog" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: #00a65a; color: white;">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" style="color: white;">&times;</button>
                <h4 class="modal-title" id="approveModalLabel"><i class="fa fa-check-circle"></i> Approve Seller Application</h4>
            </div>
            <div class="modal-body">
                <p>You are about to approve the seller: <strong id="approve-seller-name"></strong></p>
                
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
                <a href="#" id="approve-seller-btn" class="btn btn-success disabled">
                    <i class="fa fa-check"></i> Approve Seller
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Suspend Seller Modal -->
<div class="modal fade" id="suspend-seller-modal" tabindex="-1" role="dialog" aria-labelledby="suspendModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="seller-suspend.php">
                <div class="modal-header" style="background: #f39c12; color: white;">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true" style="color: white;">&times;</button>
                    <h4 class="modal-title" id="suspendModalLabel"><i class="fa fa-pause-circle"></i> Suspend Seller</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="seller_id" id="suspend-seller-id" value="">
                    
                    <p>You are about to suspend the seller: <strong id="suspend-seller-name-display"></strong></p>
                    
                    <div class="alert alert-warning">
                        <i class="fa fa-exclamation-triangle"></i> This action will immediately:
                        <ul style="margin-top: 10px;">
                            <li>Suspend the seller's account</li>
                            <li>Hide all their products from customers</li>
                            <li>Restrict their access to the seller panel</li>
                        </ul>
                    </div>
                    
                    <div class="form-group">
                        <label for="suspension_reason"><i class="fa fa-tag"></i> Suspension Reason <span class="text-danger">*</span></label>
                        <select name="suspension_reason" id="suspension_reason" class="form-control" required>
                            <option value="">-- Select Reason --</option>
                            <option value="Multiple customer complaints">Multiple customer complaints</option>
                            <option value="Policy violations">Policy violations</option>
                            <option value="Fraudulent activities">Fraudulent activities</option>
                            <option value="Counterfeit products">Counterfeit products</option>
                            <option value="Poor seller performance">Poor seller performance</option>
                            <option value="Non-compliance with requirements">Non-compliance with requirements</option>
                            <option value="Harassment of customers">Harassment of customers</option>
                            <option value="Other">Other (specify details below)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="suspension_details"><i class="fa fa-comment"></i> Additional Details (Optional)</label>
                        <textarea name="suspension_details" id="suspension_details" class="form-control" rows="3" placeholder="Provide additional context about this suspension..."></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> The seller will receive an email notification with the suspension reason.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning"><i class="fa fa-pause"></i> Suspend Seller</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.small-box {
    border-radius: 2px;
    position: relative;
    display: block;
    margin-bottom: 20px;
    box-shadow: 0 1px 1px rgba(0,0,0,0.1);
}
.small-box > .inner {
    padding: 10px;
}
.small-box > .small-box-footer {
    position: relative;
    text-align: center;
    padding: 3px 0;
    color: #fff;
    color: rgba(255,255,255,0.8);
    display: block;
    z-index: 10;
    background: rgba(0,0,0,0.1);
    text-decoration: none;
}
.small-box h3 {
    font-size: 38px;
    font-weight: bold;
    margin: 0 0 10px 0;
    white-space: nowrap;
    padding: 0;
    color: #fff;
}
.small-box p {
    font-size: 15px;
    color: #fff;
    color: rgba(255,255,255,0.8);
}
.small-box .icon {
    -webkit-transition: all .3s linear;
    -o-transition: all .3s linear;
    transition: all .3s linear;
    position: absolute;
    top: -10px;
    right: 10px;
    z-index: 0;
    font-size: 90px;
    color: rgba(0,0,0,0.15);
}
.bg-aqua {
    background-color: #00c0ef !important;
}
.bg-green {
    background-color: #00a65a !important;
}
.bg-yellow {
    background-color: #f39c12 !important;
}
.bg-red {
    background-color: #dd4b39 !important;
}
</style>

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

// Handle reject seller modal data binding
$('#reject-seller-modal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var sellerId = button.data('seller-id');
    var sellerName = button.data('seller-name');
    
    var modal = $(this);
    modal.find('#reject-seller-id').val(sellerId);
    modal.find('#reject-seller-name').text(sellerName);
    modal.find('#rejection_reason_select').val('');
    modal.find('#rejection_reason').val('');
});

// Handle approve seller modal data binding
$('#approve-seller-modal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var sellerId = button.data('seller-id');
    var sellerName = button.data('seller-name');
    
    var modal = $(this);
    modal.find('#approve-seller-name').text(sellerName);
    modal.find('#approve-seller-btn').attr('href', 'seller-approve.php?id=' + sellerId);
    
    // Reset all checkboxes
    modal.find('.approval-check').prop('checked', false);
    modal.find('#approve-seller-btn').addClass('disabled');
    modal.find('#approval-status').html('<i class="fa fa-info-circle"></i> Please check all items above to enable the Approve button.');
    modal.find('#approval-status').removeClass('alert-success').addClass('alert-info');
});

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

// Handle suspend seller modal
$('#suspend-seller-modal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var sellerId = button.data('seller-id');
    var sellerName = button.data('seller-name');
    
    var modal = $(this);
    modal.find('#suspend-seller-id').val(sellerId);
    modal.find('#suspend-seller-name-display').text(sellerName);
    
    // Reset form
    modal.find('#suspension_reason').val('');
    modal.find('#suspension_details').val('');
});
</script>

<?php require_once('footer.php'); ?>
