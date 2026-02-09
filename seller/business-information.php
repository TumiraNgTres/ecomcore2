<?php
/**
 * Seller Business Information Page
 * Allows sellers to complete their business information
 * Required before adding products
 */
require_once('header.php');
require_once('inc/business-info-validator.php');

$error_message = '';
$success_message = '';

// Fetch current seller business info
$sellerId = $_SESSION['seller']['seller_id'];
$statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_id = ?");
$statement->execute(array($sellerId));
$seller = $statement->fetch(PDO::FETCH_ASSOC);

// Check if seller was rejected
$is_rejected = ($seller['seller_status'] == 2);
$rejection_reason = isset($seller['seller_rejection_reason']) ? $seller['seller_rejection_reason'] : '';

// Process "Submit Later" - Skip business info for now
if(isset($_POST['form_submit_later'])) {
    // Set session flag to indicate they chose to submit later
    $_SESSION['business_info_skipped'] = true;
    // Redirect to dashboard, keep business_info_complete = 0
    header('location: index.php');
    exit;
}

// Process form submission
if(isset($_POST['form_submit'])) {
    $validator = new BusinessInfoValidator($pdo);
    $valid = 1;
    
    // Validate required fields based on seller type
    $sellerType = $_POST['seller_type'];
    
    $requiredData = array(
        'first_name' => $_POST['first_name'] ?? '',
        'last_name' => $_POST['last_name'] ?? '',
        'business_name_trade_name' => $_POST['business_name_trade_name'] ?? '',
        'general_location' => $_POST['general_location'] ?? '',
        'registered_address' => $_POST['registered_address'] ?? '',
        'zip_code' => $_POST['zip_code'] ?? ''
    );
    
    if(!$validator->validateRequiredFields($sellerType, $requiredData)) {
        $valid = 0;
    }
    
    // Validate TIN
    if(!$validator->validateTIN($_POST['taxpayer_identification_number'])) {
        $valid = 0;
    }
    
    // Validate business email
    if(!$validator->validateEmail($_POST['business_email'], 'Business Email')) {
        $valid = 0;
    }
    
    // Validate business phone
    if(!$validator->validatePhone($_POST['business_phone'], 'Business Phone')) {
        $valid = 0;
    }
    
    // Check if files need to be uploaded (only if not already uploaded)
    $uploadedFiles = array();
   
    if(isset($_POST['bir_certificate_path']) && !empty($_POST['bir_certificate_path'])) {
        $uploadedFiles['bir_certificate_registration'] = $_POST['bir_certificate_path'];
    } else if(empty($seller['bir_certificate_registration'])) {
        $valid = 0;
        $validator->errors[] = "BIR Certificate of Registration upload is required.";
    } else {
        $uploadedFiles['bir_certificate_registration'] = $seller['bir_certificate_registration'];
    }
    
    if(isset($_POST['gov_id_front_path']) && !empty($_POST['gov_id_front_path'])) {
        $uploadedFiles['government_id_front'] = $_POST['gov_id_front_path'];
    } else if(empty($seller['government_id_front'])) {
        $valid = 0;
        $validator->errors[] = "Government ID (Front) upload is required.";
    } else {
        $uploadedFiles['government_id_front'] = $seller['government_id_front'];
    }
    
    if(isset($_POST['gov_id_back_path']) && !empty($_POST['gov_id_back_path'])) {
        $uploadedFiles['government_id_back'] = $_POST['gov_id_back_path'];
    } else if(empty($seller['government_id_back'])) {
        $valid = 0;
        $validator->errors[] = "Government ID (Back) upload is required.";
    } else {
        $uploadedFiles['government_id_back'] = $seller['government_id_back'];
    }
    
    if(isset($_POST['business_doc_path']) && !empty($_POST['business_doc_path'])) {
        $uploadedFiles['primary_business_document'] = $_POST['business_doc_path'];
    } else if(empty($seller['primary_business_document'])) {
        $valid = 0;
        $validator->errors[] = "Primary Business Document upload is required.";
    } else {
        $uploadedFiles['primary_business_document'] = $seller['primary_business_document'];
    }
    
    // Get all errors
    if($validator->hasErrors()) {
        $error_message = $validator->getErrorString('<br>');
    }
    
    if($valid == 1) {
        // Generate individual_registered_name for display
        if($sellerType == 'sole_proprietorship') {
            $individualName = trim($_POST['first_name'] . ' ' . ($_POST['middle_name'] ?? '') . ' ' . $_POST['last_name'] . ' ' . ($_POST['suffix'] ?? ''));
        } else {
            $individualName = $_POST['business_name_trade_name'];
        }
        
        // Update seller information
        $statement = $pdo->prepare("UPDATE tbl_seller SET 
            seller_type = ?,
            individual_registered_name = ?,
            first_name = ?,
            last_name = ?,
            suffix = ?,
            middle_name = ?,
            business_name_trade_name = ?,
            general_location = ?,
            registered_address = ?,
            zip_code = ?,
            primary_business_document_type = ?,
            primary_business_document = ?,
            government_id_type = ?,
            government_id_front = ?,
            government_id_back = ?,
            business_email = ?,
            business_phone = ?,
            taxpayer_identification_number = ?,
            value_added_tax_status = ?,
            bir_certificate_registration = ?,
            submit_sworn_declaration = ?,
            business_info_complete = 1,
            seller_status = CASE WHEN seller_status = 2 THEN 0 ELSE seller_status END,
            seller_rejection_reason = NULL,
            seller_rejected_at = NULL,
            updated_at = NOW()
            WHERE seller_id = ?
        ");
        
        $statement->execute(array(
            $sellerType,
            $individualName,
            $_POST['first_name'] ?? null,
            $_POST['last_name'] ?? null,
            $_POST['suffix'] ?? null,
            $_POST['middle_name'] ?? null,
            $_POST['business_name_trade_name'] ?? null,
            $_POST['general_location'],
            $_POST['registered_address'],
            $_POST['zip_code'],
            $_POST['primary_business_document_type'],
            $uploadedFiles['primary_business_document'],
            $_POST['government_id_type'],
            $uploadedFiles['government_id_front'],
            $uploadedFiles['government_id_back'],
            $_POST['business_email'],
            $_POST['business_phone'],
            $_POST['taxpayer_identification_number'],
            $_POST['value_added_tax_status'],
            $uploadedFiles['bir_certificate_registration'],
            $_POST['submit_sworn_declaration'],
            $sellerId
        ));
        
        // Update session
        $_SESSION['seller']['business_info_complete'] = 1;
        
        // If seller was rejected, update session and show resubmission message
        if($is_rejected) {
            $_SESSION['seller']['seller_status'] = 0; // Reset to pending
            $_SESSION['seller']['seller_rejection_reason'] = null;
            $_SESSION['seller']['seller_rejected_at'] = null;
            $success_message = 'Your business information has been resubmitted successfully! Your application is now pending admin review. You will receive an email notification once approved.';
        } else {
            $success_message = 'Business information saved successfully! You can now add products.';
        }
        
        // Clear the skipped flag since they've now completed it
        if(isset($_SESSION['business_info_skipped'])) {
            unset($_SESSION['business_info_skipped']);
        }
        
        // Refresh seller data
        $statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_id = ?");
        $statement->execute(array($sellerId));
        $seller = $statement->fetch(PDO::FETCH_ASSOC);
    }
}
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Business Information</h1>
    </div>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            
            <?php if($error_message): ?>
            <div class="callout callout-danger">
                <h4><i class="icon fa fa-ban"></i> Error!</h4>
                <p><?php echo $error_message; ?></p>
            </div>
            <?php endif; ?>

            <?php if($success_message): ?>
            <div class="callout callout-success">
                <h4><i class="icon fa fa-check"></i> Success!</h4>
                <p><?php echo $success_message; ?></p>
            </div>
            <?php endif; ?>
            
            <?php if(!$seller['business_info_complete']): ?>
            <div class="callout callout-warning">
                <h4><i class="icon fa fa-exclamation-triangle"></i> Action Required</h4>
                <p>Please complete your business information to unlock product management features.</p>
                <p><strong>Note:</strong> You can click "Submit Later" if you need more time, but you won't be able to add products until this is completed.</p>
            </div>
            <?php endif; ?>
            
            <?php if($is_rejected && $rejection_reason): ?>
            <div class="callout callout-danger">
                <h4><i class="icon fa fa-times-circle"></i> Your Application Was Rejected</h4>
                <p><strong>Rejection Reason:</strong></p>
                <div style="background: #f8d7da; padding: 15px; border-radius: 5px; margin: 10px 0;">
                    <?php echo nl2br(htmlspecialchars($rejection_reason)); ?>
                </div>
                <p><strong>Please update your business information below to address the issues and resubmit for review.</strong></p>
                <p class="text-muted"><small>Once you submit the updated information, your status will be changed to "Pending" and our team will review your application again.</small></p>
            </div>
            <?php endif; ?>

            <form action="" method="post" enctype="multipart/form-data">
                
                <!-- Entity Information -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-building"></i> Entity Information</h3>
                    </div>
                    <div class="box-body">
                        
                        <div class="form-group">
                            <label>Seller Type <span class="text-danger">*</span></label>
                            <div class="radio">
                                <label>
                                    <input type="radio" name="seller_type" value="sole_proprietorship" <?php echo ($seller['seller_type'] == 'sole_proprietorship' || empty($seller['seller_type'])) ? 'checked' : ''; ?> onclick="toggleEntityFields()">
                                    Sole Proprietorship
                                </label>
                            </div>
                            <div class="radio">
                                <label>
                                    <input type="radio" name="seller_type" value="corporation_partnership_cooperative" <?php echo ($seller['seller_type'] == 'corporation_partnership_cooperative') ? 'checked' : ''; ?> onclick="toggleEntityFields()">
                                    Corporation / Partnership / Cooperative
                                </label>
                            </div>
                            <div class="radio">
                                <label>
                                    <input type="radio" name="seller_type" value="one_person_corporation" <?php echo ($seller['seller_type'] == 'one_person_corporation') ? 'checked' : ''; ?> onclick="toggleEntityFields()">
                                    One Person Corporation
                                </label>
                            </div>
                        </div>

                        <div id="individual_fields" style="display:none;">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>First Name <span class="text-danger">*</span></label>
                                        <input type="text" name="first_name" class="form-control" value="<?php echo htmlspecialchars($seller['first_name'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Last Name <span class="text-danger">*</span></label>
                                        <input type="text" name="last_name" class="form-control" value="<?php echo htmlspecialchars($seller['last_name'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Suffix</label>
                                        <input type="text" name="suffix" class="form-control" placeholder="Jr., Sr., III" value="<?php echo htmlspecialchars($seller['suffix'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Middle Name</label>
                                        <input type="text" name="middle_name" class="form-control" value="<?php echo htmlspecialchars($seller['middle_name'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="business_fields" style="display:none;">
                            <div class="form-group">
                                <label>Business Name / Trade Name <span class="text-danger">*</span></label>
                                <input type="text" name="business_name_trade_name" class="form-control" value="<?php echo htmlspecialchars($seller['business_name_trade_name'] ?? ''); ?>">
                                <p class="help-block">Registered business name or trade name</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>General Location <span class="text-danger">*</span></label>
                                    <select name="general_location" class="form-control">
                                        <option value="">Select Location</option>
                                        <option value="Metro Manila" <?php echo ($seller['general_location'] == 'Metro Manila') ? 'selected' : ''; ?>>Metro Manila</option>
                                        <option value="Mindanao" <?php echo ($seller['general_location'] == 'Mindanao') ? 'selected' : ''; ?>>Mindanao</option>
                                        <option value="Visayas" <?php echo ($seller['general_location'] == 'Visayas') ? 'selected' : ''; ?>>Visayas</option>
                                        <option value="Luzon" <?php echo ($seller['general_location'] == 'Luzon') ? 'selected' : ''; ?>>Luzon</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Zip Code <span class="text-danger">*</span></label>
                                    <input type="text" name="zip_code" class="form-control" value="<?php echo htmlspecialchars($seller['zip_code'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Registered Address <span class="text-danger">*</span></label>
                            <textarea name="registered_address" class="form-control" rows="3"><?php echo htmlspecialchars($seller['registered_address'] ?? ''); ?></textarea>
                        </div>

                    </div>
                </div>

                <!-- Business Documents -->
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-file-text"></i> Business Documents</h3>
                    </div>
                    <div class="box-body">
                        
                        <div class="form-group">
                            <label>Primary Business Document Type <span class="text-danger">*</span></label>
                            <select name="primary_business_document_type" class="form-control">
                                <option value="">Select Document Type</option>
                                <option value="TIN Certificate" <?php echo ($seller['primary_business_document_type'] == 'TIN Certificate') ? 'selected' : ''; ?>>TIN Certificate</option>
                                <option value="DTI Registration" <?php echo ($seller['primary_business_document_type'] == 'DTI Registration') ? 'selected' : ''; ?>>DTI Registration</option>
                                <option value="SEC Registration" <?php echo ($seller['primary_business_document_type'] == 'SEC Registration') ? 'selected' : ''; ?>>SEC Registration</option>
                                <option value="Mayor's Permit" <?php echo ($seller['primary_business_document_type'] == 'Mayor\'s Permit') ? 'selected' : ''; ?>>Mayor's Permit</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Upload Primary Business Document <span class="text-danger">*</span></label>
                            <?php if(!empty($seller['primary_business_document'])): ?>
                                <div class="alert alert-info">
                                    <i class="fa fa-check-circle"></i> Document already uploaded: <?php echo basename($seller['primary_business_document']); ?>
                                    <br><small>Upload a new file to replace</small>
                                </div>
                            <?php endif; ?>
                            <input type="file" id="business_doc_upload" accept=".pdf,.jpg,.jpeg,.png">
                            <input type="hidden" name="business_doc_path" id="business_doc_path" value="<?php echo htmlspecialchars($seller['primary_business_document'] ?? ''); ?>">
                            <p class="help-block">Accepted formats: PDF, JPG, PNG (Max 5MB)</p>
                            <div id="business_doc_preview"></div>
                        </div>

                        <div class="form-group">
                            <label>Government ID Type <span class="text-danger">*</span></label>
                            <select name="government_id_type" class="form-control">
                                <option value="">Select ID Type</option>
                                <option value="National ID" <?php echo ($seller['government_id_type'] == 'National ID') ? 'selected' : ''; ?>>National ID (PhilSys)</option>
                                <option value="Driver's License" <?php echo ($seller['government_id_type'] == "Driver's License") ? 'selected' : ''; ?>>Driver's License</option>
                                <option value="Passport" <?php echo ($seller['government_id_type'] == 'Passport') ? 'selected' : ''; ?>>Passport</option>
                                <option value="SSS ID" <?php echo ($seller['government_id_type'] == 'SSS ID') ? 'selected' : ''; ?>>SSS ID</option>
                                <option value="UMID" <?php echo ($seller['government_id_type'] == 'UMID') ? 'selected' : ''; ?>>UMID</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Government ID (Front) <span class="text-danger">*</span></label>
                                    <input type="file" id="gov_id_front_upload" accept=".jpg,.jpeg,.png">
                                    <input type="hidden" name="gov_id_front_path" id="gov_id_front_path" value="<?php echo htmlspecialchars($seller['government_id_front'] ?? ''); ?>">
                                    <p class="help-block">JPG, PNG only (Max 5MB)</p>
                                    <div id="gov_id_front_preview"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Government ID (Back) <span class="text-danger">*</span></label>
                                    <input type="file" id="gov_id_back_upload" accept=".jpg,.jpeg,.png">
                                    <input type="hidden" name="gov_id_back_path" id="gov_id_back_path" value="<?php echo htmlspecialchars($seller['government_id_back'] ?? ''); ?>">
                                    <p class="help-block">JPG, PNG only (Max 5MB)</p>
                                    <div id="gov_id_back_preview"></div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Contact Information -->
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-envelope"></i> Contact Information</h3>
                    </div>
                    <div class="box-body">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Business Email <span class="text-danger">*</span></label>
                                    <input type="email" name="business_email" class="form-control" value="<?php echo htmlspecialchars($seller['business_email'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Business Phone <span class="text-danger">*</span></label>
                                    <input type="tel" name="business_phone" class="form-control" placeholder="e.g., 09123456789" value="<?php echo htmlspecialchars($seller['business_phone'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Tax Information -->
                <div class="box box-warning">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-calculator"></i> Tax Information (BIR Requirements)</h3>
                    </div>
                    <div class="box-body">
                        
                        <div class="form-group">
                            <label>Taxpayer Identification Number (TIN) <span class="text-danger">*</span></label>
                            <input type="text" name="taxpayer_identification_number" class="form-control" placeholder="###-###-###-###" value="<?php echo htmlspecialchars($seller['taxpayer_identification_number'] ?? ''); ?>">
                            <p class="help-block">Format: ###-###-###-###</p>
                        </div>

                        <div class="form-group">
                            <label>Value Added Tax (VAT) Status <span class="text-danger">*</span></label>
                            <select name="value_added_tax_status" class="form-control">
                                <option value="">Select VAT Status</option>
                                <option value="vat_registered" <?php echo ($seller['value_added_tax_status'] == 'vat_registered') ? 'selected' : ''; ?>>VAT Registered</option>
                                <option value="non_vat_registered" <?php echo ($seller['value_added_tax_status'] == 'non_vat_registered') ? 'selected' : ''; ?>>Non-VAT Registered</option>
                                <option value="vat_required" <?php echo ($seller['value_added_tax_status'] == 'vat_required') ? 'selected' : ''; ?>>VAT Required</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>BIR Certificate of Registration (CoR) <span class="text-danger">*</span></label>
                            <?php if(!empty($seller['bir_certificate_registration'])): ?>
                                <div class="alert alert-info">
                                    <i class="fa fa-check-circle"></i> BIR CoR already uploaded: <?php echo basename($seller['bir_certificate_registration']); ?>
                                    <?php if($seller['bir_certificate_verified']): ?>
                                        <span class="badge bg-green">Verified</span>
                                    <?php else: ?>
                                        <span class="badge bg-orange">Pending Verification</span>
                                    <?php endif; ?>
                                    <br><small>Upload a new file to replace</small>
                                </div>
                            <?php endif; ?>
                            <input type="file" id="bir_cert_upload" accept=".pdf,.jpg,.jpeg,.png">
                            <input type="hidden" name="bir_certificate_path" id="bir_certificate_path" value="<?php echo htmlspecialchars($seller['bir_certificate_registration'] ?? ''); ?>">
                            <p class="help-block">Upload your valid BIR CoR (PDF, JPG, PNG - Max 5MB). <strong>Taxpayer name must match your registered name.</strong></p>
                            <div id="bir_cert_preview"></div>
                        </div>

                        <div class="form-group">
                            <label>Submit Sworn Declaration <span class="text-danger">*</span></label>
                            <div class="radio">
                                <label>
                                    <input type="radio" name="submit_sworn_declaration" value="yes" <?php echo ($seller['submit_sworn_declaration'] == 'yes') ? 'checked' : ''; ?>>
                                    Yes
                                </label>
                            </div>
                            <div class="radio">
                                <label>
                                    <input type="radio" name="submit_sworn_declaration" value="no" <?php echo ($seller['submit_sworn_declaration'] == 'no' || empty($seller['submit_sworn_declaration'])) ? 'checked' : ''; ?>>
                                    No
                                </label>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="box">
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" name="form_submit" class="btn btn-success btn-lg btn-block">
                                    <i class="fa fa-check"></i> Submit Now & Enable Product Addition
                                </button>
                                <p class="help-block text-center">
                                    <small>Complete all required information to unlock product management</small>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <button type="submit" name="form_submit_later" class="btn btn-warning btn-lg btn-block">
                                    <i class="fa fa-clock-o"></i> Submit Later
                                </button>
                                <p class="help-block text-center">
                                    <small>You can complete this information later, but you won't be able to add products until completed</small>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </form>

        </div>
    </div>
</section>

<script>
// Toggle entity fields based on seller type
function toggleEntityFields() {
    var sellerType = document.querySelector('input[name="seller_type"]:checked').value;
    var individualFields = document.getElementById('individual_fields');
    var businessFields = document.getElementById('business_fields');
    
    if(sellerType === 'sole_proprietorship') {
        individualFields.style.display = 'block';
        businessFields.style.display = 'none';
    } else {
        individualFields.style.display = 'none';
        businessFields.style.display = 'block';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleEntityFields();
});

// File upload handlers
function setupFileUpload(inputId, documentType, previewId, pathInputId) {
    document.getElementById(inputId).addEventListener('change', function() {
        var file = this.files[0];
        if(!file) return;
        
        var formData = new FormData();
        formData.append('file', file);
        formData.append('document_type', documentType);
        
        // Show uploading message
        document.getElementById(previewId).innerHTML = '<p class="text-info"><i class="fa fa-spin fa-spinner"></i> Uploading...</p>';
        
        fetch('upload-business-document.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                document.getElementById(pathInputId).value = data.file_path;
                document.getElementById(previewId).innerHTML = '<p class="text-success"><i class="fa fa-check"></i> ' + data.file_name + ' uploaded successfully!</p>';
            } else {
                document.getElementById(previewId).innerHTML = '<p class="text-danger"><i class="fa fa-times"></i> ' + data.message + '</p>';
            }
        })
        .catch(error => {
            document.getElementById(previewId).innerHTML = '<p class="text-danger"><i class="fa fa-times"></i> Upload failed. Please try again.</p>';
        });
    });
}

// Setup all file uploads
setupFileUpload('bir_cert_upload', 'bir_certificate', 'bir_cert_preview', 'bir_certificate_path');
setupFileUpload('gov_id_front_upload', 'government_id_front', 'gov_id_front_preview', 'gov_id_front_path');
setupFileUpload('gov_id_back_upload', 'government_id_back', 'gov_id_back_preview', 'gov_id_back_path');
setupFileUpload('business_doc_upload', 'business_document', 'business_doc_preview', 'business_doc_path');
</script>

<?php require_once('footer.php'); ?>
