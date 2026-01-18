<?php 
/**
 * Admin Return/Refund/Cancel Edit Page
 * 
 * View and edit details of a specific return/refund/cancel request.
 */
require_once('header.php'); 
require_once('inc/ReturnRefundCancelManager.php');
require_once('inc/NotificationManager.php');

$manager = new ReturnRefundCancelManager($pdo);

$error_message = '';
$success_message = '';

// Validate request ID
if(!isset($_GET['id'])) {
    header('location: return-refund-cancel.php');
    exit;
}

$request_id = intval($_GET['id']);
$request = $manager->getRequestById($request_id);

if(!$request) {
    header('location: return-refund-cancel.php');
    exit;
}

// Parse evidence files
$evidence_files = $manager->parseEvidence($request['evidence']);

// Store old status for notification comparison
$old_status = $request['request_status'];

// Handle form submission
if(isset($_POST['form1'])) {
    $csrf->verifyRequest();
    
    $valid = 1;
    if(empty($_POST['request_status'])) {
        $valid = 0;
        $error_message .= 'Status is required.\n';
    }
    
    if($valid == 1) {
        // Handle evidence file uploads
        if(isset($_FILES['evidence']['name']) && !empty($_FILES['evidence']['name'][0])) {
            $upload_dir = '../assets/uploads/return_evidence/';
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            foreach($_FILES['evidence']['name'] as $key => $filename) {
                if(!empty($filename) && $_FILES['evidence']['error'][$key] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'pdf'])) {
                        $new_filename = 'admin_evidence_' . time() . '_' . $key . '.' . $ext;
                        if(move_uploaded_file($_FILES['evidence']['tmp_name'][$key], $upload_dir . $new_filename)) {
                            $evidence_files[] = 'return_evidence/' . $new_filename;
                        }
                    }
                }
            }
        }
        
        // Handle evidence deletion
        if(isset($_POST['delete_evidence']) && is_array($_POST['delete_evidence'])) {
            foreach($_POST['delete_evidence'] as $file_to_delete) {
                $file_path = '../assets/uploads/' . $file_to_delete;
                if(file_exists($file_path)) {
                    @unlink($file_path);
                }
                $evidence_files = array_filter($evidence_files, function($f) use ($file_to_delete) {
                    return $f !== $file_to_delete;
                });
            }
            $evidence_files = array_values($evidence_files);
        }
        
        $new_status = $_POST['request_status'];
        
        // Prepare update data
        $updateData = [
            'request_status' => $new_status,
            'request_solution' => $_POST['request_solution'] ?? $request['request_solution'],
            'forward_logistic' => $_POST['forward_logistic'] ?? null,
            'return_logistic' => $_POST['return_logistic'] ?? null,
            'return_tracking_number' => $_POST['return_tracking_number'] ?? null,
            'evidence' => !empty($evidence_files) ? json_encode($evidence_files) : null,
            'notes' => $_POST['notes'] ?? null
        ];
        
        // Set priority due date if specified
        if(isset($_POST['priority_days']) && intval($_POST['priority_days']) > 0) {
            $updateData['priority_due_date'] = date('Y-m-d H:i:s', strtotime('+' . intval($_POST['priority_days']) . ' days'));
        }
        
        if($manager->updateRequest($request_id, $updateData)) {
            // Send notifications if status changed
            if($old_status !== $new_status) {
                $notificationManager = new NotificationManager($pdo);
                $customer_id = $request['customer_id'];
                $seller_id = $request['seller_id'];
                $request_type = $request['request_type'];
                $payment_id = $request['payment_id'];
                $product_name = $request['product_name'] ?? $request['product_display_name'] ?? 'Product';
                $customer_name = $request['customer_name'] ?? $request['customer_display_name'] ?? 'Customer';

                // Get status-specific messages for customer
                $statusMessages = [
                    'Under Review' => "Your $request_type request for order #$payment_id is now under review by the admin.",
                    'Returning' => "Your $request_type request for order #$payment_id has been approved. Please return the item(s) as instructed.",
                    'Refunded' => "Great news! Your $request_type request for order #$payment_id has been processed. Your refund is on the way.",
                    'Disputed' => "There is a dispute regarding your $request_type request for order #$payment_id. An admin is reviewing the case.",
                    'Rejected/Cancelled' => "Your $request_type request for order #$payment_id has been rejected by admin. Please contact support if you have questions."
                ];

                $statusTitles = [
                    'Under Review' => 'Request Under Review',
                    'Returning' => 'Return Approved - Ship Item',
                    'Refunded' => 'Refund Processed!',
                    'Disputed' => 'Request Disputed',
                    'Rejected/Cancelled' => 'Request Rejected'
                ];

                $notificationType = 'request_approved';
                if(in_array($new_status, ['Rejected/Cancelled', 'Disputed'])) {
                    $notificationType = 'request_rejected';
                }

                // Notify customer about status change
                $notificationManager->createNotification(
                    'customer',
                    $customer_id,
                    $notificationType,
                    $statusTitles[$new_status] ?? "Request Status: $new_status",
                    $statusMessages[$new_status] ?? "Your $request_type request status has been updated to: $new_status",
                    "customer-order.php?type=return_refund",
                    $request_id
                );

                // Notify seller about admin's status change
                if($seller_id) {
                    $sellerMessages = [
                        'Under Review' => "Admin has set request #$request_id for order #$payment_id to 'Under Review'.",
                        'Returning' => "Admin approved the return for request #$request_id (order #$payment_id). Customer will ship the item back.",
                        'Refunded' => "Admin processed refund for request #$request_id (order #$payment_id).",
                        'Disputed' => "Admin flagged request #$request_id (order #$payment_id) as disputed. Please review.",
                        'Rejected/Cancelled' => "Admin rejected request #$request_id (order #$payment_id)."
                    ];
                    
                    $notificationManager->createNotification(
                        'seller',
                        $seller_id,
                        'cancel_request',
                        "Admin Updated Request #$request_id",
                        $sellerMessages[$new_status] ?? "Admin updated $request_type request #$request_id to: $new_status",
                        "return-refund-cancel.php",
                        $request_id
                    );
                }
            }
            
            $success_message = 'Request updated successfully!';
            // Refresh data
            $request = $manager->getRequestById($request_id);
            $evidence_files = $manager->parseEvidence($request['evidence']);
        } else {
            $error_message = 'Failed to update request.';
        }
    }
}

$statusClass = $manager->getStatusBadgeClass($request['request_status']);
?>

<?php if($error_message): ?>
<script>alert('<?php echo addslashes($error_message); ?>');</script>
<?php endif; ?>
<?php if($success_message): ?>
<script>alert('<?php echo addslashes($success_message); ?>');</script>
<?php endif; ?>

<section class="content-header">
    <div class="content-header-left">
        <h1>View Request #<?php echo $request['request_id']; ?></h1>
    </div>
    <div class="content-header-right">
        <a href="return-refund-cancel.php" class="btn btn-primary btn-sm">Back to List</a>
    </div>
</section>

<section class="content">
    <div class="row">
        <!-- Request Details -->
        <div class="col-md-6">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Request Details</h3>
                    <span class="label label-<?php echo $statusClass; ?> pull-right">
                        <?php echo htmlspecialchars($request['request_status']); ?>
                    </span>
                </div>
                <div class="box-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="35%">Request ID</th>
                            <td>#<?php echo $request['request_id']; ?></td>
                        </tr>
                        <tr>
                            <th>Request Type</th>
                            <td><span class="label label-info"><?php echo htmlspecialchars($request['request_type']); ?></span></td>
                        </tr>
                        <tr>
                            <th>Payment ID</th>
                            <td><?php echo htmlspecialchars($request['payment_id']); ?></td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td><?php echo date('M d, Y H:i:s', strtotime($request['created_at'])); ?></td>
                        </tr>
                        <tr>
                            <th>Last Updated</th>
                            <td><?php echo date('M d, Y H:i:s', strtotime($request['updated_at'])); ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Customer Information</h3>
                </div>
                <div class="box-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="35%">Name</th>
                            <td><?php echo htmlspecialchars($request['customer_name'] ?? $request['customer_display_name'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?php echo htmlspecialchars($request['customer_email'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td><?php echo htmlspecialchars($request['cust_phone'] ?? 'N/A'); ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Seller Info -->
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Seller Information</h3>
                </div>
                <div class="box-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="35%">Seller Name</th>
                            <td><?php echo htmlspecialchars($request['seller_name'] ?? 'Platform Store'); ?></td>
                        </tr>
                        <tr>
                            <th>Seller Email</th>
                            <td><?php echo htmlspecialchars($request['seller_email'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Seller ID</th>
                            <td><?php echo $request['seller_id'] ?? 'N/A'; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Product & Request Reason -->
        <div class="col-md-6">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Product Information</h3>
                </div>
                <div class="box-body">
                    <?php if($request['p_featured_photo']): ?>
                        <img src="../assets/uploads/<?php echo $request['p_featured_photo']; ?>" 
                             style="width:100px;height:100px;object-fit:cover;margin-right:15px;float:left;border:1px solid #ddd;">
                    <?php endif; ?>
                    <table class="table table-bordered">
                        <tr>
                            <th>Product Name</th>
                            <td><?php echo htmlspecialchars($request['product_name'] ?? $request['product_display_name'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Size / Color</th>
                            <td><?php echo htmlspecialchars($request['size'] ?? 'N/A'); ?> / <?php echo htmlspecialchars($request['color'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Quantity × Price</th>
                            <td><?php echo $request['quantity'] ?? 0; ?> × P<?php echo number_format($request['unit_price'] ?? 0, 2); ?></td>
                        </tr>
                        <tr>
                            <th>Total Amount</th>
                            <td><strong>P<?php echo number_format($request['paid_amount'] ?? 0, 2); ?></strong></td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="box box-warning">
                <div class="box-header with-border">
                    <h3 class="box-title">Request Reason</h3>
                </div>
                <div class="box-body">
                    <p><?php echo nl2br(htmlspecialchars($request['request_reason'] ?? 'No reason provided')); ?></p>
                </div>
            </div>

            <!-- Evidence Files -->
            <?php if(!empty($evidence_files)): ?>
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Evidence Files</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <?php foreach($evidence_files as $file): ?>
                        <div class="col-md-4" style="margin-bottom:10px;">
                            <?php if(preg_match('/\.(jpg|jpeg|png|gif)$/i', $file)): ?>
                                <a href="../assets/uploads/<?php echo $file; ?>" target="_blank">
                                    <img src="../assets/uploads/<?php echo $file; ?>" style="max-width:100%;max-height:150px;border:1px solid #ddd;">
                                </a>
                            <?php else: ?>
                                <a href="../assets/uploads/<?php echo $file; ?>" target="_blank" class="btn btn-default btn-sm">
                                    <i class="fa fa-file"></i> <?php echo basename($file); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Logistics & Notes Info (Read-Only) -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Logistics Information</h3>
                </div>
                <div class="box-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="20%">Forward Logistic</th>
                            <td><?php echo htmlspecialchars($request['forward_logistic'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Return Logistic</th>
                            <td><?php echo htmlspecialchars($request['return_logistic'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Tracking Number</th>
                            <td><?php echo htmlspecialchars($request['return_tracking_number'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Priority Due Date</th>
                            <td><?php echo $request['priority_due_date'] ? date('M d, Y H:i', strtotime($request['priority_due_date'])) : 'N/A'; ?></td>
                        </tr>
                        <?php if(!empty($request['notes'])): ?>
                        <tr>
                            <th>Notes</th>
                            <td><?php echo nl2br(htmlspecialchars($request['notes'])); ?></td>
                        </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once('footer.php'); ?>
