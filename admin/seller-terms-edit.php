<?php require_once('header.php'); ?>

<?php
$error_message = '';
$success_message = '';
$term = array();
$isEdit = false;

// Check if editing existing term or creating new one
if(isset($_GET['id'])) {
    $isEdit = true;
    $termsId = $_GET['id'];
    
    // Fetch term data
    $statement = $pdo->prepare("SELECT * FROM tbl_seller_terms WHERE terms_id = ?");
    $statement->execute(array($termsId));
    $term = $statement->fetch(PDO::FETCH_ASSOC);
    
    if(!$term) {
        header('location: seller-terms.php');
        exit;
    }
    
    // Cannot edit published terms
    if($term['is_published'] == 1) {
        $_SESSION['error_message'] = 'Cannot edit published terms. Please create a new version instead.';
        header('location: seller-terms.php');
        exit;
    }
}

// Handle form submission
if(isset($_POST['form_submit'])) {
    $valid = 1;
    
    if(empty($_POST['version_number'])) {
        $valid = 0;
        $error_message .= 'Version number is required.<br>';
    }
    
    if(empty($_POST['title'])) {
        $valid = 0;
        $error_message .= 'Title is required.<br>';
    }
    
    if(empty($_POST['content'])) {
        $valid = 0;
        $error_message .= 'Content is required.<br>';
    }
    
    if($valid == 1) {
        if($isEdit) {
            // Update existing draft
            $statement = $pdo->prepare("UPDATE tbl_seller_terms SET version_number=?, title=?, content=?, updated_at=NOW() WHERE terms_id=?");
            $statement->execute(array($_POST['version_number'], $_POST['title'], $_POST['content'], $termsId));
            
            $_SESSION['success_message'] = 'Terms version updated successfully.';
        } else {
            // Check if version number already exists
            $statement = $pdo->prepare("SELECT * FROM tbl_seller_terms WHERE version_number=?");
            $statement->execute(array($_POST['version_number']));
            if($statement->rowCount() > 0) {
                $error_message .= 'This version number already exists. Please use a different version number.<br>';
                $valid = 0;
            }
            
            if($valid == 1) {
                // Create new draft
                $statement = $pdo->prepare("INSERT INTO tbl_seller_terms (version_number, title, content, is_published, created_by) VALUES (?, ?, ?, 0, ?)");
                $statement->execute(array($_POST['version_number'], $_POST['title'], $_POST['content'], $_SESSION['admin']['id']));
                
                $_SESSION['success_message'] = 'New terms version created successfully.';
            }
        }
        
        if($valid == 1) {
            header('location: seller-terms.php');
            exit;
        }
    }
}
?>

<section class="content-header">
    <div class="content-header-left">
        <h1><?php echo $isEdit ? 'Edit' : 'Create New'; ?> Seller Terms Version</h1>
    </div>
    <div class="content-header-right">
        <a href="seller-terms.php" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left"></i> Back to List</a>
    </div>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            
            <?php if($error_message): ?>
            <div class="callout callout-danger">
                <p><?php echo $error_message; ?></p>
            </div>
            <?php endif; ?>

            <?php if($success_message): ?>
            <div class="callout callout-success">
                <p><?php echo $success_message; ?></p>
            </div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="box box-info">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="version_number">Version Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="version_number" name="version_number" placeholder="e.g., 1.0, 1.1, 2.0" value="<?php echo $isEdit ? htmlspecialchars($term['version_number']) : ''; ?>" required <?php echo $isEdit ? 'readonly' : ''; ?>>
                            <p class="help-block">Use semantic versioning (e.g., 1.0 for first version, 1.1 for minor updates, 2.0 for major changes)</p>
                        </div>

                        <div class="form-group">
                            <label for="title">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="e.g., Seller Terms and Conditions" value="<?php echo $isEdit ? htmlspecialchars($term['title']) : 'Seller Terms and Conditions'; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="content">Terms Content <span class="text-danger">*</span></label>
                            <textarea name="content" id="editor1" class="form-control" rows="20"><?php echo $isEdit ? htmlspecialchars($term['content']) : ''; ?></textarea>
                            <p class="help-block">Use the rich text editor to format your terms and conditions. Include all necessary legal information.</p>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="form_submit" class="btn btn-success"><i class="fa fa-save"></i> Save as Draft</button>
                        <a href="seller-terms.php" class="btn btn-default"><i class="fa fa-times"></i> Cancel</a>
                    </div>
                </div>
            </form>

            <?php if(!$isEdit): ?>
            <div class="box box-warning">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-lightbulb-o"></i> Default Template</h3>
                </div>
                <div class="box-body">
                    <p>Here's a suggested template for your seller terms and conditions. Click the button below to load it into the editor:</p>
                    <button type="button" class="btn btn-info" onclick="loadDefaultTemplate()"><i class="fa fa-download"></i> Load Default Template</button>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</section>

<script>
// Initialize CKEditor
CKEDITOR.replace('editor1', {
    height: 400,
    filebrowserBrowseUrl: false,
    filebrowserUploadUrl: false
});

// Load default template
function loadDefaultTemplate() {
    if(confirm('This will replace the current content. Continue?')) {
        var defaultContent = `<h2>Contract and Terms</h2>
<p>By creating an account and listing products, you agree to the following Terms of Service, which constitute a binding contract between you and our platform.</p>

<h3>1. Binding Contract</h3>
<p>By creating a seller account and listing products, you acknowledge that you have read, understood, and agree to be bound by these Terms of Service. This agreement is legally binding and enforceable.</p>

<h3>2. Nature of Contract</h3>
<p><strong>Intermediary Platform:</strong> This platform acts as an intermediary marketplace connecting Buyers and Sellers. The contract for sale is directly between the Buyer and the Seller. The platform is not a party to the product sale transaction.</p>

<h3>3. Commission & Fees</h3>
<p><strong>Registration:</strong> Registration as a seller is FREE.</p>
<p><strong>Transaction Fees:</strong> The platform charges commission fees, service fees, and transaction fees depending on your seller type (Marketplace or Mall).</p>

<h3>4. Compliance</h3>
<p><strong>Tax Compliance:</strong> You must comply with all Bureau of Internal Revenue (BIR) tax regulations.</p>
<p><strong>Product Compliance:</strong> You must comply with all prohibited and restricted item policies.</p>

<h3>5. Account Termination</h3>
<p>Violations of these terms may result in account suspension or termination, including fraudulent activity, prohibited items, non-compliance, customer complaints, and payment issues.</p>`;
        
        CKEDITOR.instances.editor1.setData(defaultContent);
    }
}
</script>

<?php require_once('footer.php'); ?>
