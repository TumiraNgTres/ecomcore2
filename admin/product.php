<?php require_once('header.php'); ?>
<?php require_once(__DIR__ . '/../inc/CoreBridgeConfig.php'); ?>
<?php require_once(__DIR__ . '/../inc/CoreSyncManager.php'); ?>

<?php
// Get filter from URL
$filter = $_GET['filter'] ?? 'all';

// Get synced products from Core 1
$core1Products = [];
try {
    $core1Products = CoreSyncManager::getSyncedProducts($pdo, 'core1');
    $lastSync = CoreSyncManager::getLastSyncTime($pdo, 'products', 'core1');
} catch (Exception $e) {
    $lastSync = null;
}

// Get Core 2 (local) products
$core2Products = [];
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
    t1.seller_id,
    t1.p_approval_status,
    t1.p_rejection_reason,
    t2.ecat_id,
    t2.ecat_name,
    t3.mcat_id,
    t3.mcat_name,
    t4.tcat_id,
    t4.tcat_name,
    t5.seller_id,
    t5.seller_name
FROM tbl_product t1
JOIN tbl_end_category t2 ON t1.ecat_id = t2.ecat_id
JOIN tbl_mid_category t3 ON t2.mcat_id = t3.mcat_id
JOIN tbl_top_category t4 ON t3.tcat_id = t4.tcat_id
LEFT JOIN tbl_seller t5 ON t1.seller_id = t5.seller_id
ORDER BY t1.p_id DESC");
$statement->execute();
$core2Products = $statement->fetchAll(PDO::FETCH_ASSOC);

// Count pending products
$pendingCount = 0;
foreach ($core2Products as $product) {
    if (($product['p_approval_status'] ?? 'approved') === 'pending') {
        $pendingCount++;
    }
}
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>View Products <small>Unified View</small></h1>
    </div>
    <div class="content-header-right" style="float: right; margin-top: 5px;">
        <button class="btn btn-success btn-sm" onclick="syncProducts()" id="syncBtn">
            <i class="fa fa-refresh"></i> Sync from Core 1
        </button>
        <?php if ($lastSync): ?>
            <small class="text-muted" id="lastSync">Last sync: <?php echo $lastSync; ?></small>
        <?php endif; ?>
    </div>
</section>

<section class="content">
    <?php 
    // Display session messages
    if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fa fa-check"></i> <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fa fa-exclamation-triangle"></i> <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>
    
    <!-- Filter Tabs -->
    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-tabs" style="margin-bottom: 15px;">
                <li class="<?php echo $filter == 'all' ? 'active' : ''; ?>">
                    <a href="?filter=all">
                        <i class="fa fa-globe"></i> All Products 
                        <span class="badge"><?php echo count($core2Products) + count($core1Products); ?></span>
                    </a>
                </li>
                <li class="<?php echo $filter == 'pending' ? 'active' : ''; ?>">
                    <a href="?filter=pending" style="<?php echo $pendingCount > 0 ? 'color:#c9302c;font-weight:bold;' : ''; ?>">
                        <i class="fa fa-clock-o"></i> Pending Approval 
                        <span class="badge" style="<?php echo $pendingCount > 0 ? 'background-color:#c9302c;' : ''; ?>"><?php echo $pendingCount; ?></span>
                    </a>
                </li>
                <li class="<?php echo $filter == 'core2' ? 'active' : ''; ?>">
                    <a href="?filter=core2">
                        <i class="fa fa-database"></i> Core 2 (Local) 
                        <span class="badge"><?php echo count($core2Products); ?></span>
                    </a>
                </li>
                <li class="<?php echo $filter == 'core1' ? 'active' : ''; ?>">
                    <a href="?filter=core1">
                        <i class="fa fa-cloud"></i> Core 1 (Synced) 
                        <span class="badge"><?php echo count($core1Products); ?></span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-body table-responsive">
                    <table id="example1" class="table table-bordered table-hover table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th width="10">#</th>
                            <th width="60">Source</th>
                            <th>Photo</th>
                            <th width="160">Product Name</th>
                            <th width="60">Old Price</th>
                            <th width="60">(C) Price</th>
                            <th width="60">Quantity</th>
                            <th>Active?</th>
                            <th>Approval</th>
                            <th>Category</th>
                            <th width="100">Seller</th>
                            <th width="130">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        
                        // Show Core 2 products (if filter allows)
                        if ($filter == 'all' || $filter == 'core2' || $filter == 'pending'):
                            foreach ($core2Products as $row) {
                                $approval_status = $row['p_approval_status'] ?? 'approved';
                                
                                // If filtering by pending, only show pending products
                                if ($filter == 'pending' && $approval_status !== 'pending') {
                                    continue;
                                }
                                
                                $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><span class="label label-primary"><i class="fa fa-database"></i> Core 2</span></td>
                                    <td style="width:82px;"><img src="../assets/uploads/<?php echo $row['p_featured_photo']; ?>" alt="<?php echo $row['p_name']; ?>" style="width:80px;"></td>
                                    <td><?php echo htmlspecialchars($row['p_name']); ?></td>
                                    <td>₱<?php echo number_format($row['p_old_price'], 2); ?></td>
                                    <td>₱<?php echo number_format($row['p_current_price'], 2); ?></td>
                                    <td><?php echo $row['p_qty']; ?></td>
                                    <td>
                                        <?php if($row['p_is_active'] == 1): ?>
                                            <span class="badge badge-success" style="background-color:green;">Yes</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger" style="background-color:red;">No</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                        if($approval_status == 'approved') {
                                            echo '<span class="badge" style="background-color:#28a745;"><i class="fa fa-check"></i> Approved</span>';
                                        } elseif($approval_status == 'pending') {
                                            echo '<span class="badge" style="background-color:#ffc107;color:#000;"><i class="fa fa-clock-o"></i> Pending</span>';
                                        } else {
                                            echo '<span class="badge" style="background-color:#dc3545;"><i class="fa fa-times"></i> Rejected</span>';
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo $row['tcat_name']; ?><br><?php echo $row['mcat_name']; ?><br><?php echo $row['ecat_name']; ?></td>
                                    <td>
                                        <?php if($row['seller_name']): ?>
                                            <b><?php echo $row['seller_name']; ?></b><br>
                                            <small>ID: <?php echo $row['seller_id']; ?></small>
                                        <?php else: ?>
                                            <span class="text-muted">No Seller</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="product-view.php?id=<?php echo $row['p_id']; ?>" class="btn btn-primary btn-xs">View</a>
                                        <?php if($approval_status == 'pending'): ?>
                                            <a href="#" class="btn btn-success btn-xs" data-toggle="modal" data-target="#approveModal" onclick="setApproveProduct(<?php echo $row['p_id']; ?>, '<?php echo htmlspecialchars($row['p_name'], ENT_QUOTES, 'UTF-8'); ?>');">
                                                <i class="fa fa-check"></i> Approve
                                            </a>
                                            <a href="#" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#rejectModal" onclick="setRejectProduct(<?php echo $row['p_id']; ?>, this.getAttribute('data-pname'));" data-pname="<?php echo htmlspecialchars($row['p_name'], ENT_QUOTES, 'UTF-8'); ?>">
                                                <i class="fa fa-times"></i> Reject
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        endif;
                        
                        // Show Core 1 products (if filter allows)
                        if ($filter == 'all' || $filter == 'core1'):
                            foreach ($core1Products as $row) {
                                $i++;
                                ?>
                                <tr class="info">
                                    <td><?php echo $i; ?></td>
                                    <td><span class="label label-success"><i class="fa fa-cloud"></i> Core 1</span></td>
                                    <td style="width:82px;">
                                        <?php if(!empty($row['p_featured_photo'])): ?>
                                            <img src="<?php echo $row['p_featured_photo']; ?>" style="width:80px;">
                                        <?php else: ?>
                                            <span class="text-muted"><i class="fa fa-image"></i></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['p_name']); ?></td>
                                    <td>₱<?php echo number_format($row['p_old_price'], 2); ?></td>
                                    <td>₱<?php echo number_format($row['p_current_price'], 2); ?></td>
                                    <td><?php echo $row['p_qty']; ?></td>
                                    <td>
                                        <?php if($row['p_status'] == 'published' || $row['p_status'] == 1): ?>
                                            <span class="badge badge-success" style="background-color:green;">Yes</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger" style="background-color:red;">No</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge" style="background-color:#28a745;"><i class="fa fa-check"></i> Approved</span>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['category_name'] ?? ''); ?></td>
                                    <td>
                                        <span class="text-muted">Core 1</span>
                                    </td>
                                    <td>
                                        <span class="label label-default">Read-only</span>
                                    </td>
                                </tr>
                                <?php
                            }
                        endif;
                        ?>
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Reject Modal with Predefined Criteria -->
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
                    <input type="hidden" name="product_id" id="rejectProductId">
                    
                    <div class="alert alert-warning" style="margin-bottom:20px;">
                        <i class="fa fa-exclamation-triangle"></i> 
                        You are about to reject: <strong id="rejectProductName"></strong>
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
                    <input type="hidden" name="product_id" id="approveProductId">
                    
                    <div class="alert alert-info" style="margin-bottom:20px;">
                        <i class="fa fa-info-circle"></i> 
                        Verifying: <strong id="approveProductName"></strong>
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

<script>
function syncProducts() {
    const btn = document.getElementById('syncBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Syncing...';
    
    fetch('sync-ajax.php?action=sync&type=products')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Sync complete! ' + (data.data.synced || 0) + ' products synced.');
                location.reload();
            } else {
                alert('Sync failed: ' + (data.error || 'Unknown error'));
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-refresh"></i> Sync from Core 1';
            }
        })
        .catch(error => {
            alert('Sync error: ' + error.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-refresh"></i> Sync from Core 1';
        });
}

// Function to set reject product details in modal
function setRejectProduct(productId, productName) {
    document.getElementById('rejectProductId').value = productId;
    document.getElementById('rejectProductName').textContent = productName;
    // Clear previous selections when opening modal
    clearAllReasons();
    console.log('Set reject product - ID:', productId, 'Name:', productName);
}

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

// ===============================
// APPROVAL MODAL FUNCTIONS
// ===============================

// Function to set approve product details in modal
function setApproveProduct(productId, productName) {
    document.getElementById('approveProductId').value = productId;
    document.getElementById('approveProductName').textContent = productName;
    // Clear previous selections when opening modal
    clearAllApprovalCriteria();
    console.log('Set approve product - ID:', productId, 'Name:', productName);
}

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
    document.getElementById('approval_notes').value = '';
    updateApprovalProgress();
}

// Event listeners for checkboxes
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.rejection-reason').forEach(function(checkbox) {
        checkbox.addEventListener('change', updateRejectionReasons);
    });
    
    // Track custom text entered by user
    const textarea = document.getElementById('rejection_reason');
    if (textarea) {
        textarea.addEventListener('input', function() {
            // Check if user is typing custom text (not from checkboxes)
            const checkboxReasons = [];
            document.querySelectorAll('.rejection-reason:checked').forEach(function(cb) {
                checkboxReasons.push('• ' + cb.value);
            });
            const generatedText = checkboxReasons.join('\n');
            
            // If textarea contains more than generated text, save the extra as custom
            const currentValue = textarea.value;
            if (currentValue.startsWith(generatedText)) {
                const customPart = currentValue.substring(generatedText.length).replace(/^\n*/, '');
                textarea.setAttribute('data-custom-text', customPart);
            }
        });
    }
    
    // Reset modal when closed
    $('#rejectModal').on('hidden.bs.modal', function() {
        clearAllReasons();
    });
    
    // Event listeners for approval criteria checkboxes
    document.querySelectorAll('.approval-criteria').forEach(function(checkbox) {
        checkbox.addEventListener('change', updateApprovalProgress);
    });
    
    // Reset approval modal when closed
    $('#approveModal').on('hidden.bs.modal', function() {
        clearAllApprovalCriteria();
    });
});
</script>

<?php require_once('footer.php'); ?>