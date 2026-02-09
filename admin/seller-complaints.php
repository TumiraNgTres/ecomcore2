<?php 
/**
 * Admin Seller Complaints Management Page
 * 
 * View and manage all customer complaints about sellers
 * with filtering, search, and action management.
 */
require_once('header.php'); 

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'All';
$type_filter = isset($_GET['type']) ? $_GET['type'] : 'All';
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// Get complaint counts
$count_stmt = $pdo->query("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN complaint_status = 'pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN complaint_status = 'under_review' THEN 1 ELSE 0 END) as under_review,
    SUM(CASE WHEN complaint_status = 'resolved' THEN 1 ELSE 0 END) as resolved,
    SUM(CASE WHEN complaint_status = 'dismissed' THEN 1 ELSE 0 END) as dismissed
FROM tbl_seller_complaints");
$counts = $count_stmt->fetch(PDO::FETCH_ASSOC);

// Build query with filters
$where_conditions = [];
$params = [];

if($status_filter !== 'All') {
    $where_conditions[] = "sc.complaint_status = ?";
    $params[] = $status_filter;
}

if($type_filter !== 'All') {
    $where_conditions[] = "sc.complaint_type = ?";
    $params[] = $type_filter;
}

if(!empty($search_query)) {
    $where_conditions[] = "(sc.complaint_subject LIKE ? OR sc.complaint_description LIKE ? 
        OR tc.cust_name LIKE ? OR ts.seller_name LIKE ? OR sh.shop_name LIKE ?)";
    $search_like = "%$search_query%";
    $params = array_merge($params, [$search_like, $search_like, $search_like, $search_like, $search_like]);
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$query = "SELECT sc.*, 
    tc.cust_name as customer_name, tc.cust_email as customer_email,
    ts.seller_name, ts.seller_email,
    sh.shop_name
FROM tbl_seller_complaints sc
LEFT JOIN tbl_customer tc ON sc.customer_id = tc.cust_id
LEFT JOIN tbl_seller ts ON sc.seller_id = ts.seller_id
LEFT JOIN tbl_shop sh ON sc.seller_id = sh.seller_id
$where_clause
ORDER BY 
    CASE WHEN sc.complaint_status = 'pending' THEN 0 
         WHEN sc.complaint_status = 'under_review' THEN 1 
         ELSE 2 END,
    sc.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Status badge helper
if(!function_exists('getComplaintStatusClass')) {
    function getComplaintStatusClass($status) {
        switch($status) {
            case 'pending': return 'warning';
            case 'under_review': return 'info';
            case 'resolved': return 'success';
            case 'dismissed': return 'default';
            default: return 'default';
        }
    }
}

// Type label helper
if(!function_exists('getComplaintTypeLabel')) {
    function getComplaintTypeLabel($type) {
        $labels = [
            'fraud' => 'Fraud/Scam',
            'poor_service' => 'Poor Service',
            'non_delivery' => 'Non-Delivery',
            'counterfeit' => 'Counterfeit',
            'harassment' => 'Harassment',
            'other' => 'Other'
        ];
        return $labels[$type] ?? ucfirst($type);
    }
}
?>

<section class="content-header">
    <div class="content-header-left">
        <h1><i class="fa fa-flag"></i> Seller Complaints</h1>
    </div>
    <div class="content-header-right">
        <span class="label label-warning">Pending: <?php echo $counts['pending'] ?? 0; ?></span>
        <span class="label label-info">Under Review: <?php echo $counts['under_review'] ?? 0; ?></span>
    </div>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <!-- Statistics Panel -->
            <div class="row" style="margin-bottom: 20px;">
                <div class="col-lg-3 col-xs-6">
                    <div class="small-box bg-aqua">
                        <div class="inner">
                            <h3><?php echo $counts['total'] ?? 0; ?></h3>
                            <p>Total Complaints</p>
                        </div>
                        <div class="icon"><i class="ion ion-flag"></i></div>
                    </div>
                </div>
                <div class="col-lg-3 col-xs-6">
                    <div class="small-box bg-yellow">
                        <div class="inner">
                            <h3><?php echo $counts['pending'] ?? 0; ?></h3>
                            <p>Pending Review</p>
                        </div>
                        <div class="icon"><i class="ion ion-clock"></i></div>
                    </div>
                </div>
                <div class="col-lg-3 col-xs-6">
                    <div class="small-box bg-green">
                        <div class="inner">
                            <h3><?php echo $counts['resolved'] ?? 0; ?></h3>
                            <p>Resolved</p>
                        </div>
                        <div class="icon"><i class="ion ion-checkmark-circled"></i></div>
                    </div>
                </div>
                <div class="col-lg-3 col-xs-6">
                    <div class="small-box bg-gray">
                        <div class="inner">
                            <h3><?php echo $counts['dismissed'] ?? 0; ?></h3>
                            <p>Dismissed</p>
                        </div>
                        <div class="icon"><i class="ion ion-close-circled"></i></div>
                    </div>
                </div>
            </div>

            <div class="box box-info">
                <div class="box-header with-border">
                    <!-- Status Tabs -->
                    <ul class="nav nav-tabs" style="margin-bottom: 15px;">
                        <li class="<?php echo ($status_filter == 'All') ? 'active' : ''; ?>">
                            <a href="?status=All&type=<?php echo $type_filter; ?>">
                                All <span class="badge"><?php echo $counts['total'] ?? 0; ?></span>
                            </a>
                        </li>
                        <li class="<?php echo ($status_filter == 'pending') ? 'active' : ''; ?>">
                            <a href="?status=pending&type=<?php echo $type_filter; ?>">
                                Pending <span class="badge"><?php echo $counts['pending'] ?? 0; ?></span>
                            </a>
                        </li>
                        <li class="<?php echo ($status_filter == 'under_review') ? 'active' : ''; ?>">
                            <a href="?status=under_review&type=<?php echo $type_filter; ?>">
                                Under Review <span class="badge"><?php echo $counts['under_review'] ?? 0; ?></span>
                            </a>
                        </li>
                        <li class="<?php echo ($status_filter == 'resolved') ? 'active' : ''; ?>">
                            <a href="?status=resolved&type=<?php echo $type_filter; ?>">
                                Resolved <span class="badge"><?php echo $counts['resolved'] ?? 0; ?></span>
                            </a>
                        </li>
                        <li class="<?php echo ($status_filter == 'dismissed') ? 'active' : ''; ?>">
                            <a href="?status=dismissed&type=<?php echo $type_filter; ?>">
                                Dismissed <span class="badge"><?php echo $counts['dismissed'] ?? 0; ?></span>
                            </a>
                        </li>
                    </ul>

                    <!-- Type Filter Pills -->
                    <ul class="nav nav-pills" style="margin-bottom: 15px;">
                        <li class="<?php echo ($type_filter == 'All') ? 'active' : ''; ?>">
                            <a href="?status=<?php echo $status_filter; ?>&type=All">All Types</a>
                        </li>
                        <?php 
                        $types = ['fraud', 'poor_service', 'non_delivery', 'counterfeit', 'harassment', 'other'];
                        foreach($types as $type): ?>
                        <li class="<?php echo ($type_filter == $type) ? 'active' : ''; ?>">
                            <a href="?status=<?php echo $status_filter; ?>&type=<?php echo $type; ?>">
                                <?php echo getComplaintTypeLabel($type); ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>

                    <!-- Search Form -->
                    <form method="GET" action="" style="margin-bottom: 15px;">
                        <input type="hidden" name="status" value="<?php echo htmlspecialchars($status_filter); ?>">
                        <input type="hidden" name="type" value="<?php echo htmlspecialchars($type_filter); ?>">
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Search by subject, customer, or seller..." 
                                       value="<?php echo htmlspecialchars($search_query); ?>">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">Search</button>
                                <a href="seller-complaints.php" class="btn btn-default">Reset</a>
                            </div>
                        </div>
                    </form>

                    <div style="margin-bottom: 10px;">
                        <strong><?php echo count($complaints); ?> Complaints Found</strong>
                    </div>
                </div>

                <div class="box-body table-responsive">
                    <?php if(empty($complaints)): ?>
                        <div class="alert alert-info text-center" style="margin: 20px;">
                            <h4>No Complaints Found</h4>
                            <p>No seller complaints match your current filters.</p>
                        </div>
                    <?php else: ?>
                    <table id="example1" class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Seller/Shop</th>
                                <th>Type</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Action Taken</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 0;
                            foreach ($complaints as $row): 
                                $i++;
                                $statusClass = getComplaintStatusClass($row['complaint_status']);
                            ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['customer_name'] ?? 'N/A'); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['customer_email'] ?? ''); ?></small>
                                </td>
                                <td>
                                    <?php if($row['shop_name']): ?>
                                        <strong><?php echo htmlspecialchars($row['shop_name']); ?></strong><br>
                                    <?php endif; ?>
                                    <small><?php echo htmlspecialchars($row['seller_name'] ?? 'N/A'); ?></small><br>
                                    <small class="text-muted">ID: <?php echo $row['seller_id']; ?></small>
                                </td>
                                <td>
                                    <span class="label label-info"><?php echo getComplaintTypeLabel($row['complaint_type']); ?></span>
                                </td>
                                <td>
                                    <?php 
                                    $subject = $row['complaint_subject'];
                                    echo strlen($subject) > 40 ? htmlspecialchars(substr($subject, 0, 40)) . '...' : htmlspecialchars($subject); 
                                    ?>
                                    <?php if($row['payment_id']): ?>
                                        <br><small class="text-muted">Order: <?php echo htmlspecialchars($row['payment_id']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="label label-<?php echo $statusClass; ?>">
                                        <?php echo ucwords(str_replace('_', ' ', $row['complaint_status'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($row['action_taken'] === 'seller_suspended'): ?>
                                        <span class="label label-danger">Seller Suspended</span>
                                    <?php elseif($row['action_taken'] === 'warning_issued'): ?>
                                        <span class="label label-warning">Warning Issued</span>
                                    <?php else: ?>
                                        <span class="text-muted">None</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php echo date('M d, Y', strtotime($row['created_at'])); ?><br>
                                    <small class="text-muted"><?php echo date('g:i A', strtotime($row['created_at'])); ?></small>
                                </td>
                                <td>
                                    <a href="seller-complaint-view.php?id=<?php echo $row['complaint_id']; ?>" 
                                       class="btn btn-primary btn-xs" style="width:100%;">
                                       <i class="fa fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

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
    position: absolute;
    top: -10px;
    right: 10px;
    z-index: 0;
    font-size: 90px;
    color: rgba(0,0,0,0.15);
}
.bg-aqua { background-color: #00c0ef !important; }
.bg-green { background-color: #00a65a !important; }
.bg-yellow { background-color: #f39c12 !important; }
.bg-gray { background-color: #999 !important; }
</style>

<?php require_once('footer.php'); ?>
