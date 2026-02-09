<?php
/**
 * Customer Seller Complaint Form
 * 
 * This file allows customers to file complaints about sellers to the admin.
 */
ob_start();
session_start();

// Use include_once to prevent duplicate includes when header.php also includes these
include_once('admin/inc/config.php');
include_once('admin/inc/functions.php');
include_once('admin/inc/CSRF_Protect.php');
include_once('admin/inc/NotificationManager.php');

// Initialize CSRF only if not already initialized
if(!isset($csrf)) {
    $csrf = new CSRF_Protect();
}

// Constants
if(!defined('MAX_EVIDENCE_FILES')) define('MAX_EVIDENCE_FILES', 5);
if(!defined('MAX_FILE_SIZE')) define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB per file

$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

// Authentication check
if(!isset($_SESSION['customer'])) {
    header('location: '.BASE_URL.'login.php');
    exit;
}

$customer_id = $_SESSION['customer']['cust_id'];
$customer_email = $_SESSION['customer']['cust_email'];
$customer_name = $_SESSION['customer']['cust_name'] ?? 'Customer';

$error_message = '';
$success_message = '';

// Pre-fill seller_id and order_id if passed via GET
$prefill_seller_id = isset($_GET['seller_id']) ? (int)$_GET['seller_id'] : '';
$prefill_payment_id = isset($_GET['payment_id']) ? trim($_GET['payment_id']) : '';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf->verifyRequest();
    
    $seller_id = isset($_POST['seller_id']) ? (int)$_POST['seller_id'] : 0;
    $payment_id = isset($_POST['payment_id']) ? trim($_POST['payment_id']) : '';
    $complaint_type = isset($_POST['complaint_type']) ? trim($_POST['complaint_type']) : 'other';
    $complaint_subject = isset($_POST['complaint_subject']) ? trim($_POST['complaint_subject']) : '';
    $complaint_description = isset($_POST['complaint_description']) ? trim($_POST['complaint_description']) : '';
    
    // Validate required fields
    if($seller_id <= 0) {
        $error_message = 'Please select a seller to report.';
    } elseif(empty($complaint_subject)) {
        $error_message = 'Please enter a complaint subject.';
    } elseif(empty($complaint_description)) {
        $error_message = 'Please describe your complaint.';
    } else {
        // Verify seller exists
        $stmt = $pdo->prepare("SELECT seller_id, seller_name FROM tbl_seller WHERE seller_id = ?");
        $stmt->execute([$seller_id]);
        $seller = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if(!$seller) {
            $error_message = 'Invalid seller selected.';
        } else {
            // Check for existing pending complaint against same seller
            $check = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_seller_complaints 
                WHERE customer_id = ? AND seller_id = ? AND complaint_status IN ('pending', 'under_review')");
            $check->execute([$customer_id, $seller_id]);
            $existing = $check->fetch(PDO::FETCH_ASSOC);
            
            if($existing && $existing['total'] > 0) {
                $error_message = 'You already have a pending complaint against this seller. Please wait for admin review.';
            } else {
                // Handle evidence file uploads
                $evidence_files = array();
                if(isset($_FILES['evidence']) && !empty($_FILES['evidence']['name'][0])) {
                    $upload_dir = 'assets/uploads/complaint_evidence/';
                    
                    if(!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    $file_count = count($_FILES['evidence']['name']);
                    $uploaded_count = 0;
                    
                    for($i = 0; $i < $file_count && $uploaded_count < MAX_EVIDENCE_FILES; $i++) {
                        if($_FILES['evidence']['error'][$i] === UPLOAD_ERR_OK) {
                            $tmp_name = $_FILES['evidence']['tmp_name'][$i];
                            $original_name = $_FILES['evidence']['name'][$i];
                            $file_size = $_FILES['evidence']['size'][$i];
                            
                            if($file_size > MAX_FILE_SIZE) continue;
                            
                            $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
                            if(!in_array($ext, $allowed_extensions)) continue;
                            
                            $new_filename = 'complaint_' . $customer_id . '_' . time() . '_' . $uploaded_count . '.' . $ext;
                            $destination = $upload_dir . $new_filename;
                            
                            if(move_uploaded_file($tmp_name, $destination)) {
                                $evidence_files[] = 'complaint_evidence/' . $new_filename;
                                $uploaded_count++;
                            }
                        }
                    }
                }
                
                $evidence_json = !empty($evidence_files) ? json_encode($evidence_files) : null;
                
                // Get order_id if payment_id provided
                $order_id = null;
                if(!empty($payment_id)) {
                    $orderStmt = $pdo->prepare("SELECT id FROM tbl_order WHERE payment_id = ? LIMIT 1");
                    $orderStmt->execute([$payment_id]);
                    $orderRow = $orderStmt->fetch(PDO::FETCH_ASSOC);
                    if($orderRow) {
                        $order_id = $orderRow['id'];
                    }
                }
                
                // Insert complaint
                $insert = $pdo->prepare("INSERT INTO tbl_seller_complaints 
                    (customer_id, seller_id, order_id, payment_id, complaint_type, complaint_subject, complaint_description, evidence, complaint_status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
                
                $insert->execute([
                    $customer_id,
                    $seller_id,
                    $order_id,
                    !empty($payment_id) ? $payment_id : null,
                    $complaint_type,
                    $complaint_subject,
                    $complaint_description,
                    $evidence_json
                ]);
                
                $complaint_id = $pdo->lastInsertId();
                
                // Send notification to admin
                $notificationManager = new NotificationManager($pdo);
                $notificationManager->createNotification(
                    'admin',
                    1,
                    'seller_complaint',
                    'New Seller Complaint',
                    "Customer $customer_name has filed a complaint against seller: {$seller['seller_name']}. Type: " . ucwords(str_replace('_', ' ', $complaint_type)) . ". Subject: $complaint_subject",
                    "seller-complaint-view.php?id=$complaint_id",
                    $complaint_id
                );
                
                $success_message = 'Your complaint has been submitted successfully. Our admin team will review it and take appropriate action.';
            }
        }
    }
}

// Get list of sellers customer has interacted with
$seller_stmt = $pdo->prepare("
    SELECT DISTINCT ts.seller_id, ts.seller_name, sh.shop_name
    FROM tbl_payment tp
    JOIN tbl_order tor ON tp.payment_id = tor.payment_id
    JOIN tbl_product tpr ON tor.product_id = tpr.p_id
    JOIN tbl_seller ts ON tpr.seller_id = ts.seller_id
    LEFT JOIN tbl_shop sh ON ts.seller_id = sh.seller_id
    WHERE tp.customer_email = ?
    ORDER BY sh.shop_name, ts.seller_name
");
$seller_stmt->execute([$customer_email]);
$customer_sellers = $seller_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get seller info if pre-filled
$prefill_seller = null;
if($prefill_seller_id) {
    foreach($customer_sellers as $s) {
        if($s['seller_id'] == $prefill_seller_id) {
            $prefill_seller = $s;
            break;
        }
    }
}

// Now include the header (which will output HTML)
require_once('header.php');
?>

<style>
.complaint-form-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 30px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
}
.complaint-form-container h2 {
    margin-bottom: 25px;
    color: #333;
    font-weight: 600;
}
.complaint-type-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 10px;
    margin-bottom: 20px;
}
.complaint-type-option {
    position: relative;
}
.complaint-type-option input[type="radio"] {
    position: absolute;
    opacity: 0;
}
.complaint-type-option label {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    text-align: center;
}
.complaint-type-option label:hover {
    border-color: #f57224;
    background: #fff8f4;
}
.complaint-type-option input:checked + label {
    border-color: #f57224;
    background: #fff8f4;
}
.complaint-type-option label i {
    font-size: 24px;
    margin-bottom: 8px;
    color: #666;
}
.complaint-type-option input:checked + label i {
    color: #f57224;
}
.form-section {
    margin-bottom: 25px;
}
.form-section label {
    font-weight: 600;
    margin-bottom: 8px;
    display: block;
    color: #333;
}
.evidence-upload-area {
    border: 2px dashed #ddd;
    border-radius: 8px;
    padding: 30px;
    text-align: center;
    background: #fafafa;
    transition: all 0.2s;
}
.evidence-upload-area:hover {
    border-color: #f57224;
    background: #fff8f4;
}
.evidence-upload-area i {
    font-size: 40px;
    color: #999;
    margin-bottom: 10px;
}
.alert-info-box {
    background: #e8f4fd;
    border: 1px solid #b3d4fc;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 20px;
}
.alert-info-box i {
    color: #0066cc;
    margin-right: 8px;
}
</style>

<div class="page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <?php require_once('customer-sidebar.php'); ?>
            </div>
            <div class="col-md-12">
                <div class="complaint-form-container">
                    <h2><i class="fa fa-flag" style="color: #dc3545;"></i> Report a Seller</h2>
                    
                    <?php if($error_message): ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    
                    <?php if($success_message): ?>
                        <div class="alert alert-success">
                            <i class="fa fa-check-circle"></i> <?php echo $success_message; ?>
                            <br><a href="customer-order.php" class="btn btn-default btn-sm" style="margin-top: 10px;">Back to My Orders</a>
                        </div>
                    <?php else: ?>
                    
                    <div class="alert-info-box">
                        <i class="fa fa-info-circle"></i>
                        <strong>Before filing a complaint:</strong> We recommend first contacting the seller directly to resolve your issue. 
                        If that doesn't work, our admin team will review your complaint and may take action including seller suspension.
                    </div>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <?php $csrf->echoInputField(); ?>
                        
                        <!-- Seller Selection -->
                        <div class="form-section">
                            <label><i class="fa fa-store"></i> Select Seller to Report <span class="text-danger">*</span></label>
                            <select name="seller_id" class="form-control" required>
                                <option value="">-- Select Seller --</option>
                                <?php foreach($customer_sellers as $s): ?>
                                    <option value="<?php echo $s['seller_id']; ?>" <?php echo $prefill_seller_id == $s['seller_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($s['shop_name'] ? $s['shop_name'] : $s['seller_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <?php if($prefill_payment_id): ?>
                            <input type="hidden" name="payment_id" value="<?php echo htmlspecialchars($prefill_payment_id); ?>">
                            <div class="alert alert-info">
                                <i class="fa fa-shopping-cart"></i> This complaint is related to Order #<?php echo htmlspecialchars($prefill_payment_id); ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Complaint Type -->
                        <div class="form-section">
                            <label><i class="fa fa-tag"></i> Complaint Type <span class="text-danger">*</span></label>
                            <div class="complaint-type-options">
                                <div class="complaint-type-option">
                                    <input type="radio" name="complaint_type" id="type_fraud" value="fraud" required>
                                    <label for="type_fraud">
                                        <i class="fa fa-exclamation-triangle"></i>
                                        Fraud/Scam
                                    </label>
                                </div>
                                <div class="complaint-type-option">
                                    <input type="radio" name="complaint_type" id="type_poor_service" value="poor_service">
                                    <label for="type_poor_service">
                                        <i class="fa fa-thumbs-down"></i>
                                        Poor Service
                                    </label>
                                </div>
                                <div class="complaint-type-option">
                                    <input type="radio" name="complaint_type" id="type_non_delivery" value="non_delivery">
                                    <label for="type_non_delivery">
                                        <i class="fa fa-truck"></i>
                                        Non-Delivery
                                    </label>
                                </div>
                                <div class="complaint-type-option">
                                    <input type="radio" name="complaint_type" id="type_counterfeit" value="counterfeit">
                                    <label for="type_counterfeit">
                                        <i class="fa fa-clone"></i>
                                        Counterfeit
                                    </label>
                                </div>
                                <div class="complaint-type-option">
                                    <input type="radio" name="complaint_type" id="type_harassment" value="harassment">
                                    <label for="type_harassment">
                                        <i class="fa fa-user-times"></i>
                                        Harassment
                                    </label>
                                </div>
                                <div class="complaint-type-option">
                                    <input type="radio" name="complaint_type" id="type_other" value="other" checked>
                                    <label for="type_other">
                                        <i class="fa fa-ellipsis-h"></i>
                                        Other
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Subject -->
                        <div class="form-section">
                            <label><i class="fa fa-heading"></i> Subject <span class="text-danger">*</span></label>
                            <input type="text" name="complaint_subject" class="form-control" required 
                                   placeholder="Brief summary of your complaint" maxlength="255">
                        </div>
                        
                        <!-- Description -->
                        <div class="form-section">
                            <label><i class="fa fa-align-left"></i> Describe Your Complaint <span class="text-danger">*</span></label>
                            <textarea name="complaint_description" class="form-control" rows="5" required
                                      placeholder="Please provide as much detail as possible about the issue you experienced..."></textarea>
                        </div>
                        
                        <!-- Evidence Upload -->
                        <div class="form-section">
                            <label><i class="fa fa-camera"></i> Evidence (Optional)</label>
                            <div class="evidence-upload-area">
                                <i class="fa fa-cloud-upload"></i>
                                <p>Upload screenshots, photos, or other evidence</p>
                                <input type="file" name="evidence[]" multiple accept="image/*" class="form-control">
                                <small class="text-muted">Max 5 files, 5MB each. Accepted formats: JPG, PNG, GIF, WebP</small>
                            </div>
                        </div>
                        
                        <!-- Submit -->
                        <div class="form-section" style="text-align: center;">
                            <button type="submit" class="btn btn-danger btn-lg">
                                <i class="fa fa-paper-plane"></i> Submit Complaint
                            </button>
                            <a href="customer-order.php" class="btn btn-default btn-lg" style="margin-left: 10px;">Cancel</a>
                        </div>
                    </form>
                    
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
