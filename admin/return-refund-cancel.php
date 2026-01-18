<?php 
/**
 * Admin Return/Refund/Cancel Management Page
 * 
 * View and manage all return, refund, cancellation, and failed delivery requests
 * across all sellers with filtering, search, and status management.
 */
require_once('header.php'); 

// Include the OOP manager class
require_once('inc/ReturnRefundCancelManager.php');

// Initialize the manager
$manager = new ReturnRefundCancelManager($pdo);

// Get filter parameters
$type_filter = isset($_GET['type']) ? $_GET['type'] : 'All';
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'All';
$priority_filter = isset($_GET['priority']) ? $_GET['priority'] : 'All';
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// Get request counts for tabs
$counts = $manager->getRequestCounts();

// Get filtered requests
$filters = [
    'type' => $type_filter,
    'status' => $status_filter,
    'priority' => $priority_filter,
    'search' => $search_query
];
$requests = $manager->getRequests($filters);

// Get available options for filters
$requestTypes = $manager->getRequestTypes();
$requestStatuses = $manager->getRequestStatuses();
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Return/Refund/Cancel Management</h1>
    </div>
    <div class="content-header-right">
        <span class="label label-warning">Pending: <?php echo $counts['pending_review']; ?></span>
        <span class="label label-danger">Urgent: <?php echo $counts['urgent']; ?></span>
    </div>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <!-- Primary Type Tabs -->
                    <ul class="nav nav-tabs" style="margin-bottom: 15px;">
                        <li class="<?php echo ($type_filter == 'All') ? 'active' : ''; ?>">
                            <a href="?type=All&status=<?php echo $status_filter; ?>&priority=<?php echo $priority_filter; ?>">
                                All <span class="badge"><?php echo $counts['total']; ?></span>
                            </a>
                        </li>
                        <?php foreach ($requestTypes as $type): ?>
                        <li class="<?php echo ($type_filter == $type) ? 'active' : ''; ?>">
                            <a href="?type=<?php echo urlencode($type); ?>&status=<?php echo $status_filter; ?>&priority=<?php echo $priority_filter; ?>">
                                <?php echo htmlspecialchars($type); ?> 
                                <span class="badge"><?php echo $counts['by_type'][$type] ?? 0; ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>

                    <!-- Status Filters -->
                    <ul class="nav nav-pills" style="margin-bottom: 15px;">
                        <li class="<?php echo ($status_filter == 'All') ? 'active' : ''; ?>">
                            <a href="?type=<?php echo urlencode($type_filter); ?>&status=All&priority=<?php echo $priority_filter; ?>">All</a>
                        </li>
                        <?php foreach ($requestStatuses as $status): ?>
                        <li class="<?php echo ($status_filter == $status) ? 'active' : ''; ?>">
                            <a href="?type=<?php echo urlencode($type_filter); ?>&status=<?php echo urlencode($status); ?>&priority=<?php echo $priority_filter; ?>">
                                <?php echo htmlspecialchars($status); ?>
                                <span class="badge"><?php echo $counts['by_status'][$status] ?? 0; ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>

                    <!-- Priority Filters -->
                    <div class="btn-group" style="margin-bottom: 15px;">
                        <a href="?type=<?php echo urlencode($type_filter); ?>&status=<?php echo $status_filter; ?>&priority=All" 
                           class="btn btn-sm <?php echo ($priority_filter == 'All') ? 'btn-primary' : 'btn-default'; ?>">All</a>
                        <a href="?type=<?php echo urlencode($type_filter); ?>&status=<?php echo $status_filter; ?>&priority=Due in 1 day" 
                           class="btn btn-sm <?php echo ($priority_filter == 'Due in 1 day') ? 'btn-warning' : 'btn-default'; ?>">Due in 1 day</a>
                        <a href="?type=<?php echo urlencode($type_filter); ?>&status=<?php echo $status_filter; ?>&priority=Due in 2 days" 
                           class="btn btn-sm <?php echo ($priority_filter == 'Due in 2 days') ? 'btn-warning' : 'btn-default'; ?>">Due in 2 days</a>
                    </div>

                    <!-- Search Form -->
                    <form method="GET" action="" style="margin-bottom: 15px;">
                        <input type="hidden" name="type" value="<?php echo htmlspecialchars($type_filter); ?>">
                        <input type="hidden" name="status" value="<?php echo htmlspecialchars($status_filter); ?>">
                        <input type="hidden" name="priority" value="<?php echo htmlspecialchars($priority_filter); ?>">
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Search by Request ID, Order ID, Tracking Number, or Name" 
                                       value="<?php echo htmlspecialchars($search_query); ?>">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">Search</button>
                                <a href="return-refund-cancel.php" class="btn btn-default">Reset</a>
                            </div>
                        </div>
                    </form>

                    <div style="margin-bottom: 10px;">
                        <strong><?php echo count($requests); ?> Requests Found</strong>
                    </div>
                </div>

                <div class="box-body table-responsive">
                    <?php if(empty($requests)): ?>
                        <div class="alert alert-info text-center" style="margin: 20px;">
                            <h4>No Requests Found</h4>
                            <p>No return/refund/cancel requests match your current filters.</p>
                        </div>
                    <?php else: ?>
                    <table id="example1" class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Request ID</th>
                                <th>Seller</th>
                                <th>Product</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Reason</th>
                                <th>Solution</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 0;
                            foreach ($requests as $row): 
                                $i++;
                                $isUrgent = $manager->isUrgent($row['priority_due_date']);
                                $statusClass = $manager->getStatusBadgeClass($row['request_status']);
                            ?>
                            <tr class="<?php echo $isUrgent ? 'warning' : ''; ?>">
                                <td><?php echo $i; ?></td>
                                <td>
                                    <strong>#<?php echo $row['request_id']; ?></strong><br>
                                    <small>Order: <?php echo htmlspecialchars($row['payment_id']); ?></small><br>
                                    <small class="text-muted"><?php echo $row['request_type']; ?></small>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($row['seller_name'] ?? 'Platform'); ?><br>
                                    <small class="text-muted">ID: <?php echo $row['seller_id']; ?></small>
                                </td>
                                <td>
                                    <?php if($row['p_featured_photo']): ?>
                                        <img src="../assets/uploads/<?php echo $row['p_featured_photo']; ?>" 
                                             alt="<?php echo htmlspecialchars($row['product_name']); ?>" 
                                             style="width:40px;height:40px;object-fit:cover;margin-right:5px;float:left;">
                                    <?php endif; ?>
                                    <strong><?php echo htmlspecialchars($row['product_name'] ?? 'N/A'); ?></strong><br>
                                    <small>Size: <?php echo $row['size'] ?? 'N/A'; ?>, Color: <?php echo $row['color'] ?? 'N/A'; ?></small><br>
                                    <small>Qty: <?php echo $row['quantity'] ?? 0; ?> x P<?php echo number_format($row['unit_price'] ?? 0, 2); ?></small>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($row['customer_name'] ?? 'N/A'); ?><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['customer_email'] ?? ''); ?></small>
                                </td>
                                <td>P<?php echo number_format($row['paid_amount'] ?? 0, 2); ?></td>
                                <td>
                                    <?php 
                                    $reason = $row['request_reason'] ?? 'N/A';
                                    echo strlen($reason) > 40 ? htmlspecialchars(substr($reason, 0, 40)) . '...' : htmlspecialchars($reason); 
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['request_solution'] ?? 'N/A'); ?></td>
                                <td>
                                    <span class="label label-<?php echo $statusClass; ?>">
                                        <?php echo htmlspecialchars($row['request_status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($row['priority_due_date']): ?>
                                        <span class="<?php echo $isUrgent ? 'text-danger' : 'text-muted'; ?>">
                                            <?php echo date('M d, Y', strtotime($row['priority_due_date'])); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="return-refund-cancel-edit.php?id=<?php echo $row['request_id']; ?>" 
                                       class="btn btn-primary btn-xs" style="width:100%;">View</a>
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

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this request? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a class="btn btn-danger btn-ok">Delete</a>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
