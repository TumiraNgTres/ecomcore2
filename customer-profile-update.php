<?php require_once('header.php'); ?>

<?php
// Check if the customer is logged in or not
if(!isset($_SESSION['customer'])) {
    header('location: '.BASE_URL.'logout.php');
    exit;
} else {
    // If customer is logged in, but admin make him inactive, then force logout this user.
    $statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_id=? AND cust_status=?");
    $statement->execute(array($_SESSION['customer']['cust_id'],0));
    $total = $statement->rowCount();
    if($total) {
        header('location: '.BASE_URL.'logout.php');
        exit;
    }
}
?>

<?php
if (isset($_POST['form1'])) {

    $csrf->verifyRequest();

    $valid = 1;

    if(empty($_POST['cust_name'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_123."<br>";
    }

    if(empty($_POST['cust_phone'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_124."<br>";
    }

    if(empty($_POST['cust_address'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_125."<br>";
    }

    if(empty($_POST['cust_country'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_126."<br>";
    }

    if(empty($_POST['cust_city'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_127."<br>";
    }

    if(empty($_POST['cust_state'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_128."<br>";
    }

    if(empty($_POST['cust_zip'])) {
        $valid = 0;
        $error_message .= LANG_VALUE_129."<br>";
    }

    // Handle photo upload
    $photo_updated = false;
    $new_photo_name = '';
    
    if(isset($_FILES['cust_photo']) && $_FILES['cust_photo']['error'] == 0) {
        $allowed_types = array('image/jpeg', 'image/png', 'image/gif', 'image/webp');
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        $max_size = 2 * 1024 * 1024; // 2MB
        
        $file_type = $_FILES['cust_photo']['type'];
        $file_size = $_FILES['cust_photo']['size'];
        $ext = strtolower(pathinfo($_FILES['cust_photo']['name'], PATHINFO_EXTENSION));
        
        // Validate both MIME type and extension
        if(!in_array($file_type, $allowed_types) || !in_array($ext, $allowed_extensions)) {
            $valid = 0;
            $error_message .= "Profile photo must be JPG, PNG, GIF, or WebP format.<br>";
        } elseif($file_size > $max_size) {
            $valid = 0;
            $error_message .= "Profile photo must be less than 2MB.<br>";
        } else {
            // Generate unique filename with sanitized extension
            $safe_ext = preg_replace('/[^a-z]/', '', $ext); // Only allow lowercase letters
            $new_photo_name = 'customer_' . $_SESSION['customer']['cust_id'] . '_' . time() . '.' . $safe_ext;
            $upload_path = 'assets/uploads/' . $new_photo_name;
            
            if(move_uploaded_file($_FILES['cust_photo']['tmp_name'], $upload_path)) {
                $photo_updated = true;
                
                // Delete old photo if exists
                if(!empty($_SESSION['customer']['cust_photo'])) {
                    $old_photo_path = 'assets/uploads/' . $_SESSION['customer']['cust_photo'];
                    if(file_exists($old_photo_path) && is_file($old_photo_path)) {
                        unlink($old_photo_path);
                    }
                }
            } else {
                $valid = 0;
                $error_message .= "Failed to upload profile photo. Please try again.<br>";
            }
        }
    }

    if($valid == 1) {

        // Update data into the database
        if($photo_updated) {
            $statement = $pdo->prepare("UPDATE tbl_customer SET cust_name=?, cust_cname=?, cust_phone=?, cust_country=?, cust_address=?, cust_city=?, cust_state=?, cust_zip=?, cust_photo=? WHERE cust_id=?");
            $statement->execute(array(
                        strip_tags($_POST['cust_name']),
                        strip_tags($_POST['cust_cname']),
                        strip_tags($_POST['cust_phone']),
                        strip_tags($_POST['cust_country']),
                        strip_tags($_POST['cust_address']),
                        strip_tags($_POST['cust_city']),
                        strip_tags($_POST['cust_state']),
                        strip_tags($_POST['cust_zip']),
                        $new_photo_name,
                        $_SESSION['customer']['cust_id']
                    ));
        } else {
            $statement = $pdo->prepare("UPDATE tbl_customer SET cust_name=?, cust_cname=?, cust_phone=?, cust_country=?, cust_address=?, cust_city=?, cust_state=?, cust_zip=? WHERE cust_id=?");
            $statement->execute(array(
                        strip_tags($_POST['cust_name']),
                        strip_tags($_POST['cust_cname']),
                        strip_tags($_POST['cust_phone']),
                        strip_tags($_POST['cust_country']),
                        strip_tags($_POST['cust_address']),
                        strip_tags($_POST['cust_city']),
                        strip_tags($_POST['cust_state']),
                        strip_tags($_POST['cust_zip']),
                        $_SESSION['customer']['cust_id']
                    ));
        }
       
        // Refresh session data from database to ensure all fields are synced
        $statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_id=?");
        $statement->execute(array($_SESSION['customer']['cust_id']));
        $updated_customer = $statement->fetch(PDO::FETCH_ASSOC);
        
        // Update all session variables with fresh database data
        $_SESSION['customer']['cust_name'] = $updated_customer['cust_name'];
        $_SESSION['customer']['cust_cname'] = $updated_customer['cust_cname'];
        $_SESSION['customer']['cust_email'] = $updated_customer['cust_email'];
        $_SESSION['customer']['cust_phone'] = $updated_customer['cust_phone'];
        $_SESSION['customer']['cust_country'] = $updated_customer['cust_country'];
        $_SESSION['customer']['cust_address'] = $updated_customer['cust_address'];
        $_SESSION['customer']['cust_city'] = $updated_customer['cust_city'];
        $_SESSION['customer']['cust_state'] = $updated_customer['cust_state'];
        $_SESSION['customer']['cust_zip'] = $updated_customer['cust_zip'];
        $_SESSION['customer']['cust_photo'] = $updated_customer['cust_photo'];
        $_SESSION['customer']['cust_status'] = $updated_customer['cust_status'];
        
        $success_message = LANG_VALUE_130;
    }
}
?>

<style>
.photo-upload-section {
    text-align: center;
    margin-bottom: 30px;
    padding: 25px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    color: #fff;
}

.current-photo {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid rgba(255,255,255,0.5);
    margin-bottom: 15px;
    background: rgba(255,255,255,0.2);
}

.photo-placeholder {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 48px;
    font-weight: bold;
    border: 4px solid rgba(255,255,255,0.5);
}

.photo-upload-label {
    display: inline-block;
    padding: 10px 25px;
    background: rgba(255,255,255,0.2);
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 14px;
}

.photo-upload-label:hover {
    background: rgba(255,255,255,0.3);
}

.photo-upload-label i {
    margin-right: 8px;
}

.photo-upload-input {
    display: none;
}

.photo-hint {
    font-size: 12px;
    opacity: 0.8;
    margin-top: 10px;
}

.photo-preview-container {
    display: none;
    margin-top: 15px;
}

.photo-preview-container.show {
    display: block;
}

.photo-preview-name {
    background: rgba(255,255,255,0.2);
    padding: 8px 15px;
    border-radius: 5px;
    display: inline-block;
    font-size: 13px;
}
</style>

<div class="page">
    <div class="container">
        <div class="row">            
            <div class="col-md-12"> 
                <?php require_once('customer-sidebar.php'); ?>
            </div>
            <div class="col-md-12">
                <div class="user-content">
                    <h3>
                        <?php echo LANG_VALUE_117; ?>
                    </h3>
                    <?php
                    if($error_message != '') {
                        echo "<div class='error' style='padding: 10px;background:#f1f1f1;margin-bottom:20px;'>".$error_message."</div>";
                    }
                    if($success_message != '') {
                        echo "<div class='success' style='padding: 10px;background:#f1f1f1;margin-bottom:20px;'>".$success_message."</div>";
                    }
                    ?>
                    <form action="" method="post" enctype="multipart/form-data">
                        <?php $csrf->echoInputField(); ?>
                        
                        <!-- Photo Upload Section -->
                        <div class="photo-upload-section">
                            <?php if(!empty($_SESSION['customer']['cust_photo'])): ?>
                                <img src="assets/uploads/<?php echo htmlspecialchars($_SESSION['customer']['cust_photo']); ?>?v=<?php echo time(); ?>" 
                                     alt="Profile Photo" class="current-photo" id="photoPreview">
                            <?php else: ?>
                                <div class="photo-placeholder" id="photoPlaceholder">
                                    <?php echo strtoupper(substr($_SESSION['customer']['cust_name'], 0, 1)); ?>
                                </div>
                                <img src="" alt="Profile Photo" class="current-photo" id="photoPreview" style="display: none;">
                            <?php endif; ?>
                            
                            <div>
                                <label for="cust_photo" class="photo-upload-label">
                                    <i class="fa fa-camera"></i> 
                                    <?php echo !empty($_SESSION['customer']['cust_photo']) ? 'Change Photo' : 'Upload Photo'; ?>
                                </label>
                                <input type="file" name="cust_photo" id="cust_photo" class="photo-upload-input" 
                                       accept="image/jpeg,image/png,image/gif,image/webp">
                            </div>
                            
                            <div class="photo-preview-container" id="photoPreviewContainer">
                                <span class="photo-preview-name" id="photoFileName"></span>
                            </div>
                            
                            <p class="photo-hint">
                                <i class="fa fa-info-circle"></i> Max 2MB. Supported formats: JPG, PNG, GIF, WebP
                            </p>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for=""><?php echo LANG_VALUE_102; ?> *</label>
                                <input type="text" class="form-control" name="cust_name" value="<?php echo htmlspecialchars($_SESSION['customer']['cust_name']); ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for=""><?php echo LANG_VALUE_103; ?></label>
                                <input type="text" class="form-control" name="cust_cname" value="<?php echo htmlspecialchars($_SESSION['customer']['cust_cname'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for=""><?php echo LANG_VALUE_94; ?> *</label>
                                <input type="text" class="form-control" name="" value="<?php echo htmlspecialchars($_SESSION['customer']['cust_email']); ?>" disabled>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for=""><?php echo LANG_VALUE_104; ?> *</label>
                                <input type="text" class="form-control" name="cust_phone" value="<?php echo htmlspecialchars($_SESSION['customer']['cust_phone'] ?? ''); ?>">
                            </div>
                            <div class="col-md-12 form-group">
                                <label for=""><?php echo LANG_VALUE_105; ?> *</label>
                                <textarea name="cust_address" class="form-control" cols="30" rows="10" style="height:70px;"><?php echo htmlspecialchars($_SESSION['customer']['cust_address'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for=""><?php echo LANG_VALUE_106; ?> *</label>
                                <select name="cust_country" class="form-control">
                                <?php
                                $statement = $pdo->prepare("SELECT * FROM tbl_country ORDER BY country_name ASC");
                                $statement->execute();
                                $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                                foreach ($result as $row) {
                                    ?>
                                    <option value="<?php echo $row['country_id']; ?>" <?php if($row['country_id'] == $_SESSION['customer']['cust_country']) {echo 'selected';} ?>><?php echo $row['country_name']; ?></option>
                                    <?php
                                }
                                ?>
                                </select>                                    
                            </div>
                            
                            <div class="col-md-6 form-group">
                                <label for=""><?php echo LANG_VALUE_107; ?> *</label>
                                <input type="text" class="form-control" name="cust_city" value="<?php echo htmlspecialchars($_SESSION['customer']['cust_city'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for=""><?php echo LANG_VALUE_108; ?> *</label>
                                <input type="text" class="form-control" name="cust_state" value="<?php echo htmlspecialchars($_SESSION['customer']['cust_state'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for=""><?php echo LANG_VALUE_109; ?> *</label>
                                <input type="text" class="form-control" name="cust_zip" value="<?php echo htmlspecialchars($_SESSION['customer']['cust_zip'] ?? ''); ?>">
                            </div>
                        </div>
                        <input type="submit" class="btn btn-primary" value="<?php echo LANG_VALUE_5; ?>" name="form1">
                    </form>
                </div>                
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('cust_photo').addEventListener('change', function(e) {
    var file = e.target.files[0];
    if(file) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var preview = document.getElementById('photoPreview');
            var placeholder = document.getElementById('photoPlaceholder');
            preview.src = e.target.result;
            preview.style.display = 'block';
            if(placeholder) {
                placeholder.style.display = 'none';
            }
        }
        reader.readAsDataURL(file);
        
        document.getElementById('photoPreviewContainer').classList.add('show');
        document.getElementById('photoFileName').textContent = file.name;
    }
});
</script>

<?php require_once('footer.php'); ?>