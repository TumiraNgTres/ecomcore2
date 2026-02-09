<?php 
/**
 * Admin Seller Complaint View/Edit Page
 * 
 * View complaint details and take action (dismiss, warn, or suspend seller)
 */
require_once('header.php');
require_once('inc/NotificationManager.php');

$notificationManager = new NotificationManager($pdo);

// Get complaint ID
$complaint_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if(!$complaint_id) {
    header('location: seller-complaints.php');
    exit;
}

// Handle form submissions
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if($action === 'update_status') {
        $new_status = isset($_POST['complaint_status']) ? $_POST['complaint_status'] : '';
        $admin_notes = isset($_POST['admin_notes']) ? trim($_POST['admin_notes']) : '';
        
        $stmt = $pdo->prepare("UPDATE tbl_seller_complaints 
            SET complaint_status = ?, admin_notes = ?, updated_at = NOW() 
            WHERE complaint_id = ?");
        $stmt->execute([$new_status, $admin_notes, $complaint_id]);
        
        // Send notification to seller when complaint is under review
        if($new_status === 'under_review') {
            $seller_stmt = $pdo->prepare("SELECT sc.seller_id, ts.seller_name, sc.complaint_subject, sc.complaint_type
                FROM tbl_seller_complaints sc 
                JOIN tbl_seller ts ON sc.seller_id = ts.seller_id 
                WHERE sc.complaint_id = ?");
            $seller_stmt->execute([$complaint_id]);
            $seller = $seller_stmt->fetch(PDO::FETCH_ASSOC);
            
            if($seller) {
                $complaint_type_label = ucwords(str_replace('_', ' ', $seller['complaint_type']));
                $notificationManager->createNotification(
                    'seller',
                    $seller['seller_id'],
                    'complaint_review',
                    'Complaint Under Review',
                    "A customer complaint against your account is being reviewed. Type: $complaint_type_label. Subject: " . $seller['complaint_subject'] . ". Please ensure you are following our seller policies.",
                    null,
                    $complaint_id
                );
            }
        }
        
        $_SESSION['success_message'] = 'Complaint status updated successfully.';
        header('location: seller-complaint-view.php?id=' . $complaint_id);
        exit;
    }
    
    if($action === 'dismiss') {
        $admin_notes = isset($_POST['admin_notes']) ? trim($_POST['admin_notes']) : '';
        
        $stmt = $pdo->prepare("UPDATE tbl_seller_complaints 
            SET complaint_status = 'dismissed', admin_notes = ?, action_taken = 'none', 
                resolved_at = NOW(), resolved_by = ?, updated_at = NOW() 
            WHERE complaint_id = ?");
        $stmt->execute([$admin_notes, $_SESSION['user']['u_id'], $complaint_id]);
        
        $_SESSION['success_message'] = 'Complaint has been dismissed.';
        header('location: seller-complaint-view.php?id=' . $complaint_id);
        exit;
    }
    
    if($action === 'issue_warning') {
        $admin_notes = isset($_POST['admin_notes']) ? trim($_POST['admin_notes']) : '';
        
        // Get seller info
        $seller_stmt = $pdo->prepare("SELECT sc.seller_id, ts.seller_name, ts.seller_email 
            FROM tbl_seller_complaints sc 
            JOIN tbl_seller ts ON sc.seller_id = ts.seller_id 
            WHERE sc.complaint_id = ?");
        $seller_stmt->execute([$complaint_id]);
        $seller = $seller_stmt->fetch(PDO::FETCH_ASSOC);
        
        $stmt = $pdo->prepare("UPDATE tbl_seller_complaints 
            SET complaint_status = 'resolved', admin_notes = ?, action_taken = 'warning_issued', 
                resolved_at = NOW(), resolved_by = ?, updated_at = NOW() 
            WHERE complaint_id = ?");
        $stmt->execute([$admin_notes, $_SESSION['user']['u_id'], $complaint_id]);
        
        // Notify seller about the warning
        if($seller) {
            $notificationManager->createNotification(
                'seller',
                $seller['seller_id'],
                'warning',
                'Warning Issued',
                "A customer complaint has resulted in a warning being issued to your account. Please review your practices to avoid further actions.",
                null,
                $complaint_id
            );
        }
        
        $_SESSION['success_message'] = 'Warning issued to seller and complaint resolved.';
        header('location: seller-complaint-view.php?id=' . $complaint_id);
        exit;
    }
    
    if($action === 'suspend_seller') {
        $admin_notes = isset($_POST['admin_notes']) ? trim($_POST['admin_notes']) : '';
        $suspension_reason = isset($_POST['suspension_reason']) ? $_POST['suspension_reason'] : 'Customer complaints';
        
        // Get seller info
        $seller_stmt = $pdo->prepare("SELECT sc.seller_id, ts.seller_name, ts.seller_email 
            FROM tbl_seller_complaints sc 
            JOIN tbl_seller ts ON sc.seller_id = ts.seller_id 
            WHERE sc.complaint_id = ?");
        $seller_stmt->execute([$complaint_id]);
        $seller = $seller_stmt->fetch(PDO::FETCH_ASSOC);
        
        if($seller) {
            // Update complaint
            $stmt = $pdo->prepare("UPDATE tbl_seller_complaints 
                SET complaint_status = 'resolved', admin_notes = ?, action_taken = 'seller_suspended', 
                    suspension_reason = ?, resolved_at = NOW(), resolved_by = ?, updated_at = NOW() 
                WHERE complaint_id = ?");
            $stmt->execute([$admin_notes, $suspension_reason, $_SESSION['user']['u_id'], $complaint_id]);
            
            // Suspend seller (set status to 0)
            $suspend_stmt = $pdo->prepare("UPDATE tbl_seller SET seller_status = 0 WHERE seller_id = ?");
            $suspend_stmt->execute([$seller['seller_id']]);
            
            // Send suspension email with reason
            $to = $seller['seller_email'];
            $subject = 'Seller Account Suspended - Action Required';
            $message = '
            <html>
            <body>
                <h2>Your Seller Account Has Been Suspended</h2>
                <p>Dear ' . htmlspecialchars($seller['seller_name']) . ',</p>
                
                <p>We regret to inform you that your seller account has been suspended due to the following reason:</p>
                
                <div style="background: #fff3cd; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #ffc107;">
                    <h3>Suspension Reason:</h3>
                    <p><strong>' . htmlspecialchars($suspension_reason) . '</strong></p>
                </div>
                
                <h3>What This Means:</h3>
                <ul>
                    <li>Your products are no longer visible to customers</li>
                    <li>You cannot process new orders</li>
                    <li>Your seller panel access is restricted</li>
                </ul>
                
                <h3>Next Steps:</h3>
                <p>If you believe this suspension was made in error, please contact our support team to appeal this decision.</p>
                
                <div style="background: #f8d7da; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #dc3545;">
                    <p><strong>Contact Support:</strong></p>
                    <p>Email: ' . ADMIN_EMAIL . '</p>
                </div>
                
                <p>Best regards,<br>The Marketplace Team</p>
            </body>
            </html>
            ';
            
            $headers = 'MIME-Version: 1.0' . "\r\n";
            $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
            $headers .= 'From: ' . ADMIN_EMAIL . "\r\n";
            
            mail($to, $subject, $message, $headers);
            
            // Send in-app notification to seller
            $notificationManager->createNotification(
                'seller',
                $seller['seller_id'],
                'suspension',
                'Account Suspended',
                "Your seller account has been suspended due to: " . $suspension_reason . ". Please contact support if you believe this is an error.",
                null,
                $complaint_id
            );
            
            $_SESSION['success_message'] = 'Seller has been suspended and complaint resolved.';
        } else {
            $_SESSION['error_message'] = 'Could not find seller information.';
        }
        
        header('location: seller-complaint-view.php?id=' . $complaint_id);
        exit;
    }
}

// Get complaint details
$stmt = $pdo->prepare("SELECT sc.*, 
    tc.cust_name as customer_name, tc.cust_email as customer_email, tc.cust_phone as customer_phone,
    ts.seller_name, ts.seller_email, ts.seller_phone, ts.seller_status,
    sh.shop_name, sh.shop_slug
FROM tbl_seller_complaints sc
LEFT JOIN tbl_customer tc ON sc.customer_id = tc.cust_id
LEFT JOIN tbl_seller ts ON sc.seller_id = ts.seller_id
LEFT JOIN tbl_shop sh ON sc.seller_id = sh.seller_id
WHERE sc.complaint_id = ?");
$stmt->execute([$complaint_id]);
$complaint = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$complaint) {
    $_SESSION['error_message'] = 'Complaint not found.';
    header('location: seller-complaints.php');
    exit;
}

// Get order details if available
$order_details = null;
if($complaint['payment_id']) {
    $order_stmt = $pdo->prepare("SELECT tp.*, COUNT(tor.id) as item_count 
        FROM tbl_payment tp 
        LEFT JOIN tbl_order tor ON tp.payment_id = tor.payment_id
        WHERE tp.payment_id = ?
        GROUP BY tp.payment_id");
    $order_stmt->execute([$complaint['payment_id']]);
    $order_details = $order_stmt->fetch(PDO::FETCH_ASSOC);
}

// Parse evidence files
$evidence_files = [];
if($complaint['evidence']) {
    $evidence_files = json_decode($complaint['evidence'], true) ?: [];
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

// Suspension reasons
$suspension_reasons = [
    'Multiple customer complaints' => 'Multiple customer complaints',
    'Policy violations' => 'Policy violations',
    'Fraudulent activities' => 'Fraudulent activities',
    'Counterfeit products' => 'Counterfeit products',
    'Poor seller performance' => 'Poor seller performance',
    'Non-compliance with requirements' => 'Non-compliance with requirements',
    'Harassment of customers' => 'Harassment of customers',
    'Other' => 'Other'
];

// Handle session messages
$success_message = '';
$error_message = '';
if(isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
if(isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}
?>

<section class="content-header">
    <div class="content-header-left">
        <h1><i class="fa fa-flag"></i> Complaint #<?php echo $complaint_id; ?></h1>
    </div>
    <div class="content-header-right">
        <a href="seller-complaints.php" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to Complaints</a>
    </div>
</section>

<?php if($success_message): ?>
    <div class="alert alert-success" style="margin: 0 15px;"><?php echo $success_message; ?></div>
<?php endif; ?>
<?php if($error_message): ?>
    <div class="alert alert-danger" style="margin: 0 15px;"><?php echo $error_message; ?></div>
<?php endif; ?>

<section class="content">
    <div class="row">
        <!-- Left Column: Complaint Details -->
        <div class="col-md-8">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-file-text"></i> Complaint Details</h3>
                    <div class="box-tools">
                        <?php 
                        $statusClass = [
                            'pending' => 'warning',
                            'under_review' => 'info', 
                            'resolved' => 'success',
                            'dismissed' => 'default'
                        ][$complaint['complaint_status']] ?? 'default';
                        ?>
                        <span class="label label-<?php echo $statusClass; ?>" style="font-size: 14px;">
                            <?php echo ucwords(str_replace('_', ' ', $complaint['complaint_status'])); ?>
                        </span>
                    </div>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Complaint Type:</strong></p>
                            <span class="label label-info" style="font-size: 12px;">
                                <?php echo getComplaintTypeLabel($complaint['complaint_type']); ?>
                            </span>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Created:</strong></p>
                            <?php echo date('F d, Y g:i A', strtotime($complaint['created_at'])); ?>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <p><strong>Subject:</strong></p>
                    <h4><?php echo htmlspecialchars($complaint['complaint_subject']); ?></h4>
                    
                    <hr>
                    
                    <p><strong>Description:</strong></p>
                    <div style="background: #f9f9f9; padding: 15px; border-radius: 5px; white-space: pre-wrap;">
                        <?php echo nl2br(htmlspecialchars($complaint['complaint_description'])); ?>
                    </div>
                    
                    <?php if(!empty($evidence_files)): ?>
                    <hr>
                    <p><strong>Evidence Uploaded:</strong></p>
                    <div class="row">
                        <?php foreach($evidence_files as $file): ?>
                        <div class="col-md-3" style="margin-bottom: 10px;">
                            <a href="../assets/uploads/<?php echo htmlspecialchars($file); ?>" target="_blank">
                                <img src="../assets/uploads/<?php echo htmlspecialchars($file); ?>" 
                                     alt="Evidence" style="width: 100%; height: 120px; object-fit: cover; border-radius: 5px;">
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($complaint['admin_notes']): ?>
                    <hr>
                    <p><strong>Admin Notes:</strong></p>
                    <div style="background: #fff3cd; padding: 15px; border-radius: 5px;">
                        <?php echo nl2br(htmlspecialchars($complaint['admin_notes'])); ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($complaint['action_taken'] !== 'none'): ?>
                    <hr>
                    <p><strong>Action Taken:</strong></p>
                    <?php if($complaint['action_taken'] === 'seller_suspended'): ?>
                        <span class="label label-danger" style="font-size: 14px;">Seller Suspended</span>
                        <?php if($complaint['suspension_reason']): ?>
                            <p style="margin-top: 10px;"><strong>Reason:</strong> <?php echo htmlspecialchars($complaint['suspension_reason']); ?></p>
                        <?php endif; ?>
                    <?php elseif($complaint['action_taken'] === 'warning_issued'): ?>
                        <span class="label label-warning" style="font-size: 14px;">Warning Issued</span>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if($order_details): ?>
            <!-- Order Information -->
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-shopping-cart"></i> Related Order</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-4">
                            <p><strong>Payment ID:</strong><br><?php echo htmlspecialchars($order_details['payment_id']); ?></p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Amount:</strong><br>₱<?php echo number_format($order_details['paid_amount'], 2); ?></p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Items:</strong><br><?php echo $order_details['item_count']; ?> item(s)</p>
                        </div>
                    </div>
                    <a href="order.php?search=<?php echo urlencode($order_details['payment_id']); ?>" class="btn btn-info btn-sm">
                        <i class="fa fa-external-link"></i> View Order
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Right Column: Customer, Seller Info & Actions -->
        <div class="col-md-4">
            <!-- Customer Info -->
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-user"></i> Customer</h3>
                </div>
                <div class="box-body">
                    <p><strong><?php echo htmlspecialchars($complaint['customer_name']); ?></strong></p>
                    <p><i class="fa fa-envelope"></i> <?php echo htmlspecialchars($complaint['customer_email']); ?></p>
                    <?php if($complaint['customer_phone']): ?>
                    <p><i class="fa fa-phone"></i> <?php echo htmlspecialchars($complaint['customer_phone']); ?></p>
                    <?php endif; ?>
                    <a href="customer-view.php?id=<?php echo $complaint['customer_id']; ?>" class="btn btn-default btn-sm">
                        View Customer
                    </a>
                </div>
            </div>
            
            <!-- Seller Info -->
            <div class="box box-warning">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-store"></i> Seller</h3>
                </div>
                <div class="box-body">
                    <?php if($complaint['shop_name']): ?>
                        <p><strong><?php echo htmlspecialchars($complaint['shop_name']); ?></strong></p>
                    <?php endif; ?>
                    <p><?php echo htmlspecialchars($complaint['seller_name']); ?></p>
                    <p><i class="fa fa-envelope"></i> <?php echo htmlspecialchars($complaint['seller_email']); ?></p>
                    <p>
                        <strong>Status:</strong> 
                        <?php if($complaint['seller_status'] == 1): ?>
                            <span class="label label-success">Active</span>
                        <?php elseif($complaint['seller_status'] == 0): ?>
                            <span class="label label-danger">Suspended</span>
                        <?php else: ?>
                            <span class="label label-warning">Pending</span>
                        <?php endif; ?>
                    </p>
                    <a href="seller-edit.php?id=<?php echo $complaint['seller_id']; ?>" class="btn btn-default btn-sm">
                        View Seller Details
                    </a>
                </div>
            </div>
            
            <!-- Actions Panel -->
            <?php if($complaint['complaint_status'] !== 'resolved' && $complaint['complaint_status'] !== 'dismissed'): ?>
            <div class="box box-danger">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-gavel"></i> Take Action</h3>
                </div>
                <div class="box-body">
                    <!-- Update Status Form -->
                    <form method="POST" style="margin-bottom: 15px;">
                        <input type="hidden" name="action" value="update_status">
                        <div class="form-group">
                            <label>Update Status</label>
                            <select name="complaint_status" class="form-control">
                                <option value="pending" <?php echo $complaint['complaint_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="under_review" <?php echo $complaint['complaint_status'] == 'under_review' ? 'selected' : ''; ?>>Under Review</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Admin Notes</label>
                            <textarea name="admin_notes" class="form-control" rows="2" placeholder="Internal notes..."><?php echo htmlspecialchars($complaint['admin_notes'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Update Status</button>
                    </form>
                    
                    <hr>
                    
                    <!-- Dismiss Button -->
                    <button type="button" class="btn btn-default btn-block" data-toggle="modal" data-target="#dismissModal">
                        <i class="fa fa-times"></i> Dismiss Complaint
                    </button>
                    
                    <!-- Issue Warning Button -->
                    <button type="button" class="btn btn-warning btn-block" data-toggle="modal" data-target="#warningModal">
                        <i class="fa fa-exclamation-triangle"></i> Issue Warning
                    </button>
                    
                    <!-- Suspend Seller Button -->
                    <?php if($complaint['seller_status'] == 1): ?>
                    <button type="button" class="btn btn-danger btn-block" data-toggle="modal" data-target="#suspendModal">
                        <i class="fa fa-ban"></i> Suspend Seller
                    </button>
                    <?php else: ?>
                    <button type="button" class="btn btn-danger btn-block" disabled>
                        <i class="fa fa-ban"></i> Seller Already Suspended
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Dismiss Modal -->
<div class="modal fade" id="dismissModal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="dismiss">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Dismiss Complaint</h4>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to dismiss this complaint?</p>
                    <div class="form-group">
                        <label>Reason for dismissal (optional)</label>
                        <textarea name="admin_notes" class="form-control" rows="3" placeholder="E.g., Insufficient evidence, false claim, etc."><?php echo htmlspecialchars($complaint['admin_notes'] ?? ''); ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-default">Dismiss Complaint</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Warning Modal -->
<div class="modal fade" id="warningModal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="issue_warning">
                <div class="modal-header" style="background: #f39c12; color: white;">
                    <button type="button" class="close" data-dismiss="modal" style="color: white;">&times;</button>
                    <h4 class="modal-title"><i class="fa fa-exclamation-triangle"></i> Issue Warning to Seller</h4>
                </div>
                <div class="modal-body">
                    <p>This will mark the complaint as resolved and send a warning notification to the seller.</p>
                    <div class="form-group">
                        <label>Admin Notes</label>
                        <textarea name="admin_notes" class="form-control" rows="3" placeholder="Details about the warning..."><?php echo htmlspecialchars($complaint['admin_notes'] ?? ''); ?></textarea>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fa fa-info-circle"></i> The seller will be notified about this warning.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Issue Warning</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Suspend Modal -->
<div class="modal fade" id="suspendModal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="suspend_seller">
                <div class="modal-header" style="background: #dc3545; color: white;">
                    <button type="button" class="close" data-dismiss="modal" style="color: white;">&times;</button>
                    <h4 class="modal-title"><i class="fa fa-ban"></i> Suspend Seller</h4>
                </div>
                <div class="modal-body">
                    <p>This will suspend the seller's account and mark the complaint as resolved.</p>
                    
                    <div class="form-group">
                        <label>Suspension Reason <span class="text-danger">*</span></label>
                        <select name="suspension_reason" class="form-control" required>
                            <?php foreach($suspension_reasons as $key => $label): ?>
                            <option value="<?php echo htmlspecialchars($key); ?>"><?php echo htmlspecialchars($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Admin Notes</label>
                        <textarea name="admin_notes" class="form-control" rows="3" placeholder="Additional details..."><?php echo htmlspecialchars($complaint['admin_notes'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="alert alert-danger">
                        <strong>Warning!</strong> This action will:
                        <ul>
                            <li>Immediately suspend the seller's account</li>
                            <li>Hide all their products from the store</li>
                            <li>Send an email notification to the seller</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Suspend Seller</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
