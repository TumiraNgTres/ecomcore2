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
                                    <h3><?php echo $archived_sellers; ?></h3>
                                    <p>Archived Sellers</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-archive"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="30">#</th>
                                <th width="150">Seller Info</th>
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
                        	// Include archived sellers in the listing
                        	$statement = $pdo->prepare("SELECT s.*, COUNT(p.p_id) as product_count 
                        	                           FROM tbl_seller s 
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
        	                        <?php else: ?>
        	                            <span class="label label-warning">Pending</span>
        	                        <?php endif; ?>
        	                    </td>
        	                    <td>
        	                        <?php echo date('M j, Y', strtotime($row['created_at'])); ?>
        	                    </td>
        	                    <td>
        	                        <div class="btn-group-vertical" style="width: 100%;">
        	                            <?php if($row['seller_status'] == 0): ?>
        	                                <a href="seller-approve.php?id=<?php echo $row['seller_id']; ?>" class="btn btn-success btn-xs" onclick="return confirm('Approve this seller?')">
        	                                    <i class="fa fa-check"></i> Approve
        	                                </a>
        	                            <?php else: ?>
        	                                <a href="seller-suspend.php?id=<?php echo $row['seller_id']; ?>" class="btn btn-warning btn-xs" onclick="return confirm('Suspend this seller?')">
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

<?php require_once('footer.php'); ?>
