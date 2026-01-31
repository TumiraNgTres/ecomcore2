<?php require_once('header.php'); ?>

<?php
/**
 * Admin Review Management
 * View and moderate all product and seller reviews
 */

// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$review_type = isset($_GET['type']) ? $_GET['type'] : 'product';
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Handle actions with CSRF validation
if (isset($_POST['action']) && isset($_POST['review_id'])) {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error_message = "Invalid security token. Please try again.";
    } else {
        $action = $_POST['action'];
        $review_id = (int)$_POST['review_id'];
        $type = $_POST['type'];
        
        // Validate type to prevent SQL injection
        if (!in_array($type, ['seller', 'product'])) {
            $error_message = "Invalid review type.";
        } else {
            $table = $type === 'seller' ? 'tbl_seller_reviews' : 'tbl_rating';
            $id_col = $type === 'seller' ? 'review_id' : 'rt_id';
            
            if ($action === 'hide') {
                $stmt = $pdo->prepare("UPDATE $table SET status = 'hidden' WHERE $id_col = ?");
                $stmt->execute([$review_id]);
                $success_message = "Review hidden successfully.";
            } elseif ($action === 'unhide') {
                $stmt = $pdo->prepare("UPDATE $table SET status = 'active' WHERE $id_col = ?");
                $stmt->execute([$review_id]);
                $success_message = "Review restored successfully.";
            } elseif ($action === 'flag') {
                $stmt = $pdo->prepare("UPDATE $table SET status = 'flagged' WHERE $id_col = ?");
                $stmt->execute([$review_id]);
                $success_message = "Review flagged for review.";
            }
        }
    }
}

// Build query based on type
if ($review_type === 'seller') {
    $base_query = "
        FROM tbl_seller_reviews r
        LEFT JOIN tbl_customer c ON r.cust_id = c.cust_id
        LEFT JOIN tbl_seller s ON r.seller_id = s.seller_id
        LEFT JOIN tbl_shop sh ON s.seller_id = sh.seller_id
        WHERE 1=1
    ";
    $select = "SELECT r.*, c.cust_name, c.cust_email, s.seller_name, sh.shop_name";
} else {
    $base_query = "
        FROM tbl_rating r
        LEFT JOIN tbl_customer c ON r.cust_id = c.cust_id
        LEFT JOIN tbl_product p ON r.p_id = p.p_id
        LEFT JOIN tbl_seller s ON p.seller_id = s.seller_id
        WHERE 1=1
    ";
    $select = "SELECT r.*, c.cust_name, c.cust_email, p.p_name, s.seller_name";
}

$params = [];

if ($status_filter !== 'all') {
    $base_query .= " AND r.status = ?";
    $params[] = $status_filter;
}

if ($search) {
    $base_query .= " AND (c.cust_name LIKE ? OR r.comment LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Get counts
$count_query = "SELECT COUNT(*) " . $base_query;
$stmt = $pdo->prepare($count_query);
$stmt->execute($params);
$total_reviews = $stmt->fetchColumn();

// Pagination
$per_page = 20;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;
$total_pages = ceil($total_reviews / $per_page);

// Get reviews
$order_col = $review_type === 'seller' ? 'r.review_id' : 'r.rt_id';
$final_query = $select . $base_query . " ORDER BY $order_col DESC LIMIT $offset, $per_page";
$stmt = $pdo->prepare($final_query);
$stmt->execute($params);
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get stats
$stmt = $pdo->query("SELECT COUNT(*) FROM tbl_rating WHERE status IS NULL OR status = 'active'");
$product_active = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM tbl_seller_reviews WHERE status = 'active'");
$seller_active = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM tbl_rating WHERE status = 'flagged'");
$product_flagged = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM tbl_seller_reviews WHERE status = 'flagged'");
$seller_flagged = $stmt->fetchColumn();
?>

<section class="content-header">
    <h1><i class="fa fa-star"></i> Review Management</h1>
</section>

<section class="content">
    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <?php echo $success_message; ?>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <?php echo $error_message; ?>
        </div>
    <?php endif; ?>
    
    <!-- Stats -->
    <div class="row">
        <div class="col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-aqua"><i class="fa fa-box"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Product Reviews</span>
                    <span class="info-box-number"><?php echo $product_active; ?></span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-green"><i class="fa fa-store"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Seller Reviews</span>
                    <span class="info-box-number"><?php echo $seller_active; ?></span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-yellow"><i class="fa fa-flag"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Flagged</span>
                    <span class="info-box-number"><?php echo $product_flagged + $seller_flagged; ?></span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">All Reviews</h3>
            
            <!-- Filters -->
            <div class="box-tools">
                <form method="GET" class="form-inline" style="display: inline;">
                    <div class="btn-group" style="margin-right: 10px;">
                        <a href="?type=product" class="btn btn-sm <?php echo $review_type === 'product' ? 'btn-primary' : 'btn-default'; ?>">
                            <i class="fa fa-box"></i> Product Reviews
                        </a>
                        <a href="?type=seller" class="btn btn-sm <?php echo $review_type === 'seller' ? 'btn-primary' : 'btn-default'; ?>">
                            <i class="fa fa-store"></i> Seller Reviews
                        </a>
                    </div>
                    
                    <input type="hidden" name="type" value="<?php echo $review_type; ?>">
                    <select name="status" class="form-control input-sm" onchange="this.form.submit()">
                        <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All Status</option>
                        <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="hidden" <?php echo $status_filter === 'hidden' ? 'selected' : ''; ?>>Hidden</option>
                        <option value="flagged" <?php echo $status_filter === 'flagged' ? 'selected' : ''; ?>>Flagged</option>
                    </select>
                    
                    <input type="text" name="search" class="form-control input-sm" placeholder="Search..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-sm btn-default"><i class="fa fa-search"></i></button>
                </form>
            </div>
        </div>
        
        <div class="box-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th width="50"><i class="fa fa-hashtag"></i> ID</th>
                        <th><i class="fa fa-star"></i> Rating</th>
                        <th><i class="fa fa-cube"></i> <?php echo $review_type === 'seller' ? 'Shop' : 'Product'; ?></th>
                        <th><i class="fa fa-comment"></i> Comment</th>
                        <th><i class="fa fa-user"></i> Customer</th>
                        <th><i class="fa fa-info-circle"></i> Status</th>
                        <th width="150"><i class="fa fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reviews)): ?>
                        <tr><td colspan="7" class="text-center text-muted">No reviews found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($reviews as $review): ?>
                            <?php
                            $id = $review_type === 'seller' ? $review['review_id'] : $review['rt_id'];
                            $status = $review['status'] ?? 'active';
                            ?>
                            <tr class="<?php echo $status === 'flagged' ? 'warning' : ($status === 'hidden' ? 'danger' : ''); ?>">
                                <td><?php echo $id; ?></td>
                                <td style="color: #ffc107;">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fa <?php echo $i <= $review['rating'] ? 'fa-star' : 'fa-star-o'; ?>"></i>
                                    <?php endfor; ?>
                                </td>
                                <td>
                                    <?php 
                                    if ($review_type === 'seller') {
                                        echo htmlspecialchars($review['shop_name'] ?: $review['seller_name']);
                                    } else {
                                        echo htmlspecialchars(substr($review['p_name'], 0, 40));
                                    }
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars(substr($review['comment'] ?: '(No comment)', 0, 80)); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($review['cust_name']); ?>
                                    <br><small class="text-muted"><?php echo htmlspecialchars($review['cust_email']); ?></small>
                                </td>
                                <td>
                                    <?php if ($status === 'active'): ?>
                                        <span class="label label-success">Active</span>
                                    <?php elseif ($status === 'hidden'): ?>
                                        <span class="label label-danger">Hidden</span>
                                    <?php else: ?>
                                        <span class="label label-warning">Flagged</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <!-- View Modal Trigger -->
                                    <button type="button" class="btn btn-xs btn-info" data-toggle="modal" 
                                            data-target="#viewModal<?php echo $id; ?>">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    
                                    <?php if ($status === 'active'): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                            <input type="hidden" name="review_id" value="<?php echo $id; ?>">
                                            <input type="hidden" name="type" value="<?php echo $review_type; ?>">
                                            <button type="submit" name="action" value="hide" class="btn btn-xs btn-warning" 
                                                    onclick="return confirm('Hide this review?')">
                                                <i class="fa fa-eye-slash"></i>
                                            </button>
                                            <button type="submit" name="action" value="flag" class="btn btn-xs btn-danger"
                                                    onclick="return confirm('Flag this review?')">
                                                <i class="fa fa-flag"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                            <input type="hidden" name="review_id" value="<?php echo $id; ?>">
                                            <input type="hidden" name="type" value="<?php echo $review_type; ?>">
                                            <button type="submit" name="action" value="unhide" class="btn btn-xs btn-success">
                                                <i class="fa fa-check"></i> Restore
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <!-- View Modal -->
                                    <div class="modal fade" id="viewModal<?php echo $id; ?>">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    <h4 class="modal-title">Review Details</h4>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>Rating:</strong>
                                                        <span style="color: #ffc107;">
                                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                                <i class="fa <?php echo $i <= $review['rating'] ? 'fa-star' : 'fa-star-o'; ?>"></i>
                                                            <?php endfor; ?>
                                                        </span>
                                                    </p>
                                                    <p><strong><?php echo $review_type === 'seller' ? 'Shop' : 'Product'; ?>:</strong>
                                                        <?php echo htmlspecialchars($review_type === 'seller' ? ($review['shop_name'] ?: $review['seller_name']) : $review['p_name']); ?>
                                                    </p>
                                                    <p><strong><i class="fa fa-user"></i> Customer:</strong> <?php echo htmlspecialchars($review['cust_name']); ?></p>
                                                    <p><strong><i class="fa fa-comment"></i> Comment:</strong></p>
                                                    <div style="background: #f5f5f5; padding: 10px; border-radius: 5px;">
                                                        <?php echo nl2br(htmlspecialchars($review['comment'] ?: '(No comment)')); ?>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="text-center">
                    <ul class="pagination">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="<?php echo $i === $page ? 'active' : ''; ?>">
                                <a href="?type=<?php echo $review_type; ?>&status=<?php echo $status_filter; ?>&page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once('footer.php'); ?>
