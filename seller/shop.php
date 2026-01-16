<?php require_once('header.php'); ?>

<?php
$seller_id = $_SESSION['seller']['seller_id'];
$error_message = '';
$success_message = '';

// Check if shop exists for this seller
$statement = $pdo->prepare("SELECT * FROM tbl_shop WHERE seller_id=?");
$statement->execute(array($seller_id));
$shop_exists = $statement->rowCount();
$shop_data = $statement->fetchAll(PDO::FETCH_ASSOC);

if($shop_exists > 0) {
    foreach($shop_data as $row) {
        $shop_id = $row['shop_id'];
        $shop_name = $row['shop_name'];
        $shop_slug = $row['shop_slug'];
        $shop_description = $row['shop_description'];
        $shop_logo = $row['shop_logo'];
        $shop_banner = $row['shop_banner'];
        $shop_address = $row['shop_address'];
        $shop_city = $row['shop_city'];
        $shop_state = $row['shop_state'];
        $shop_zip = $row['shop_zip'];
        $shop_country = $row['shop_country'];
        $shop_phone = $row['shop_phone'];
        $shop_email = $row['shop_email'];
        $shop_website = $row['shop_website'];
        $shop_facebook = $row['shop_facebook'];
        $shop_twitter = $row['shop_twitter'];
        $shop_instagram = $row['shop_instagram'];
        $shop_youtube = $row['shop_youtube'];
        $shop_status = $row['shop_status'];
        $business_hours = $row['business_hours'];
        $return_policy = $row['return_policy'];
        $shipping_policy = $row['shipping_policy'];
        $meta_title = $row['meta_title'];
        $meta_description = $row['meta_description'];
        $meta_keywords = $row['meta_keywords'];
    }
} else {
    // Default values for new shop
    $shop_name = '';
    $shop_slug = '';
    $shop_description = '';
    $shop_logo = '';
    $shop_banner = '';
    $shop_address = '';
    $shop_city = '';
    $shop_state = '';
    $shop_zip = '';
    $shop_country = 'Philippines';
    $shop_phone = '';
    $shop_email = '';
    $shop_website = '';
    $shop_facebook = '';
    $shop_twitter = '';
    $shop_instagram = '';
    $shop_youtube = '';
    $shop_status = 1;
    $business_hours = '{"monday":{"open":"09:00","close":"18:00","is_open":true},"tuesday":{"open":"09:00","close":"18:00","is_open":true},"wednesday":{"open":"09:00","close":"18:00","is_open":true},"thursday":{"open":"09:00","close":"18:00","is_open":true},"friday":{"open":"09:00","close":"18:00","is_open":true},"saturday":{"open":"10:00","close":"16:00","is_open":true},"sunday":{"open":"00:00","close":"00:00","is_open":false}}';
    $return_policy = '';
    $shipping_policy = '';
    $meta_title = '';
    $meta_description = '';
    $meta_keywords = '';
}

// Decode business hours
$business_hours_array = json_decode($business_hours, true);

// Handle form submission
if(isset($_POST['form1'])) {
    $valid = 1;
    
    // Debug: Check if file was uploaded
    if(isset($_FILES['shop_logo']) && $_FILES['shop_logo']['name'] != '') {
        $error_message .= 'DEBUG: Logo file detected - ' . $_FILES['shop_logo']['name'] . ' (Size: ' . $_FILES['shop_logo']['size'] . ' bytes)<br>';
    }
    
    if(empty($_POST['shop_name'])) {
        $valid = 0;
        $error_message .= 'Shop name is required<br>';
    }
    
    if(empty($_POST['shop_slug'])) {
        $valid = 0;
        $error_message .= 'Shop slug is required<br>';
    } else {
        // Check if slug is unique (excluding current shop)
        if($shop_exists > 0) {
            $statement = $pdo->prepare("SELECT * FROM tbl_shop WHERE shop_slug=? AND seller_id!=?");
            $statement->execute(array($_POST['shop_slug'], $seller_id));
        } else {
            $statement = $pdo->prepare("SELECT * FROM tbl_shop WHERE shop_slug=?");
            $statement->execute(array($_POST['shop_slug']));
        }
        if($statement->rowCount() > 0) {
            $valid = 0;
            $error_message .= 'Shop slug already exists. Please choose another.<br>';
        }
    }
    
    if($valid == 1) {
        // Build business hours JSON
        $business_hours_data = array();
        $days = array('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday');
        foreach($days as $day) {
            $is_open = isset($_POST[$day.'_open']) ? true : false;
            $business_hours_data[$day] = array(
                'open' => $_POST[$day.'_open_time'],
                'close' => $_POST[$day.'_close_time'],
                'is_open' => $is_open
            );
        }
        $business_hours_json = json_encode($business_hours_data);
        
        // Handle logo upload
        $final_logo = $shop_logo;
        if(isset($_FILES['shop_logo']) && $_FILES['shop_logo']['name'] != '') {
            $path = $_FILES['shop_logo']['name'];
            $path_tmp = $_FILES['shop_logo']['tmp_name'];
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            
            $success_message .= 'DEBUG LOGO: File=' . $path . ', Ext=' . $ext . ', TmpPath=' . $path_tmp . '<br>';
            
            // Check for upload errors
            if($_FILES['shop_logo']['error'] !== UPLOAD_ERR_OK) {
                $valid = 0;
                $error_message .= 'Logo upload failed with error code: ' . $_FILES['shop_logo']['error'] . '<br>';
            } else {
                $error_message .= 'DEBUG LOGO: No upload errors detected<br>';
            }
            
            if($ext == 'jpg' || $ext == 'png' || $ext == 'jpeg' || $ext == 'gif') {
                $error_message .= 'DEBUG LOGO: File extension is valid<br>';
                
                // Check if upload directory exists and create if needed
                if(!is_dir('../assets/uploads/')) {
                    if(!mkdir('../assets/uploads/', 0755, true)) {
                        $valid = 0;
                        $error_message .= 'Failed to create upload directory<br>';
                    } else {
                        $error_message .= 'DEBUG LOGO: Created upload directory<br>';
                    }
                } else {
                    $error_message .= 'DEBUG LOGO: Upload directory exists<br>';
                }
                
                if($valid == 1) {
                    // Delete old logo
                    if($shop_logo != '' && file_exists('../assets/uploads/'.$shop_logo)) {
                        unlink('../assets/uploads/'.$shop_logo);
                        $error_message .= 'DEBUG LOGO: Deleted old logo: ' . $shop_logo . '<br>';
                    }
                    
                    $final_logo = 'shop-logo-'.$seller_id.'.'.$ext;
                    $error_message .= 'DEBUG LOGO: Attempting to move file to: ../assets/uploads/' . $final_logo . '<br>';
                    
                    if(move_uploaded_file($path_tmp, '../assets/uploads/'.$final_logo)) {
                        $success_message .= 'Logo uploaded successfully! ';
                        $error_message .= 'DEBUG LOGO: File moved successfully<br>';
                    } else {
                        $valid = 0;
                        $error_message .= 'Failed to move uploaded logo file<br>';
                        $error_message .= 'DEBUG LOGO: move_uploaded_file() failed. Check permissions on ../assets/uploads/<br>';
                        $final_logo = $shop_logo; // Keep old logo if upload failed
                    }
                } else {
                    $error_message .= 'DEBUG LOGO: Valid flag is 0, skipping upload<br>';
                }
            } else {
                $valid = 0;
                $error_message .= 'Logo must be jpg, jpeg, png or gif file (detected: ' . $ext . ')<br>';
            }
        } else {
            $error_message .= 'DEBUG LOGO: No logo file detected in upload<br>';
        }
        
        // Handle banner upload
        $final_banner = $shop_banner;
        if(isset($_FILES['shop_banner']) && $_FILES['shop_banner']['name'] != '') {
            $path = $_FILES['shop_banner']['name'];
            $path_tmp = $_FILES['shop_banner']['tmp_name'];
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            
            // Check for upload errors
            if($_FILES['shop_banner']['error'] !== UPLOAD_ERR_OK) {
                $valid = 0;
                $error_message .= 'Banner upload failed with error code: ' . $_FILES['shop_banner']['error'] . '<br>';
            }
            
            if($ext == 'jpg' || $ext == 'png' || $ext == 'jpeg' || $ext == 'gif') {
                // Check if upload directory exists and create if needed
                if(!is_dir('../assets/uploads/')) {
                    if(!mkdir('../assets/uploads/', 0755, true)) {
                        $valid = 0;
                        $error_message .= 'Failed to create upload directory<br>';
                    }
                }
                
                if($valid == 1) {
                    // Delete old banner
                    if($shop_banner != '' && file_exists('../assets/uploads/'.$shop_banner)) {
                        unlink('../assets/uploads/'.$shop_banner);
                    }
                    
                    $final_banner = 'shop-banner-'.$seller_id.'.'.$ext;
                    if(move_uploaded_file($path_tmp, '../assets/uploads/'.$final_banner)) {
                        $success_message .= 'Banner uploaded successfully! ';
                    } else {
                        $valid = 0;
                        $error_message .= 'Failed to move uploaded banner file<br>';
                        $final_banner = $shop_banner; // Keep old banner if upload failed
                    }
                }
            } else {
                $valid = 0;
                $error_message .= 'Banner must be jpg, jpeg, png or gif file<br>';
            }
        }
        
        if($shop_exists > 0) {
            // Update existing shop
            $statement = $pdo->prepare("UPDATE tbl_shop SET 
                shop_name=?,
                shop_slug=?,
                shop_description=?,
                shop_logo=?,
                shop_banner=?,
                shop_address=?,
                shop_city=?,
                shop_state=?,
                shop_zip=?,
                shop_country=?,
                shop_phone=?,
                shop_email=?,
                shop_website=?,
                shop_facebook=?,
                shop_twitter=?,
                shop_instagram=?,
                shop_youtube=?,
                shop_status=?,
                business_hours=?,
                return_policy=?,
                shipping_policy=?,
                meta_title=?,
                meta_description=?,
                meta_keywords=?
                WHERE seller_id=?");
            $statement->execute(array(
                $_POST['shop_name'],
                $_POST['shop_slug'],
                $_POST['shop_description'],
                $final_logo,
                $final_banner,
                $_POST['shop_address'],
                $_POST['shop_city'],
                $_POST['shop_state'],
                $_POST['shop_zip'],
                $_POST['shop_country'],
                $_POST['shop_phone'],
                $_POST['shop_email'],
                $_POST['shop_website'],
                $_POST['shop_facebook'],
                $_POST['shop_twitter'],
                $_POST['shop_instagram'],
                $_POST['shop_youtube'],
                $_POST['shop_status'],
                $business_hours_json,
                $_POST['return_policy'],
                $_POST['shipping_policy'],
                $_POST['meta_title'],
                $_POST['meta_description'],
                $_POST['meta_keywords'],
                $seller_id
            ));
            $success_message = 'Shop information updated successfully!';
        } else {
            // Create new shop
            $statement = $pdo->prepare("INSERT INTO tbl_shop (
                seller_id,
                shop_name,
                shop_slug,
                shop_description,
                shop_logo,
                shop_banner,
                shop_address,
                shop_city,
                shop_state,
                shop_zip,
                shop_country,
                shop_phone,
                shop_email,
                shop_website,
                shop_facebook,
                shop_twitter,
                shop_instagram,
                shop_youtube,
                shop_status,
                business_hours,
                return_policy,
                shipping_policy,
                meta_title,
                meta_description,
                meta_keywords
            ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $statement->execute(array(
                $seller_id,
                $_POST['shop_name'],
                $_POST['shop_slug'],
                $_POST['shop_description'],
                $final_logo,
                $final_banner,
                $_POST['shop_address'],
                $_POST['shop_city'],
                $_POST['shop_state'],
                $_POST['shop_zip'],
                $_POST['shop_country'],
                $_POST['shop_phone'],
                $_POST['shop_email'],
                $_POST['shop_website'],
                $_POST['shop_facebook'],
                $_POST['shop_twitter'],
                $_POST['shop_instagram'],
                $_POST['shop_youtube'],
                $_POST['shop_status'],
                $business_hours_json,
                $_POST['return_policy'],
                $_POST['shipping_policy'],
                $_POST['meta_title'],
                $_POST['meta_description'],
                $_POST['meta_keywords']
            ));
            $success_message = 'Shop created successfully!';
        }
        
        // Only redirect if there are no errors
        if($valid == 1) {
            // Refresh page to show updated data
            header('Location: shop.php?success=1');
            exit;
        }
    }
}

if(isset($_GET['success'])) {
    $success_message = 'Shop information saved successfully!';
}
?>

<section class="content-header">
    <h1>Shop Management</h1>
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

            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                
                <!-- Basic Information -->
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">Basic Information</h3>
                    </div>
                    <div class="box-body">
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Shop Name <span>*</span></label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="shop_name" value="<?php echo $shop_name; ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Shop Slug <span>*</span></label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="shop_slug" value="<?php echo $shop_slug; ?>" required>
                                <span class="help-block">URL-friendly name (e.g., my-awesome-shop)</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Description</label>
                            <div class="col-sm-8">
                                <textarea name="shop_description" class="form-control" rows="5"><?php echo $shop_description; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Shop Status</label>
                            <div class="col-sm-6">
                                <select name="shop_status" class="form-control" style="width:auto;">
                                    <option value="1" <?php if($shop_status == 1) echo 'selected'; ?>>Open</option>
                                    <option value="0" <?php if($shop_status == 0) echo 'selected'; ?>>Closed</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shop Images -->
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">Shop Images</h3>
                    </div>
                    <div class="box-body">
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Current Logo</label>
                            <div class="col-sm-6">
                                <?php if($shop_logo != '' && file_exists('../assets/uploads/'.$shop_logo)): ?>
                                    <img src="../assets/uploads/<?php echo $shop_logo; ?>" alt="Shop Logo" style="width:150px;">
                                <?php else: ?>
                                    <p>No logo uploaded</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Upload New Logo</label>
                            <div class="col-sm-6">
                                <input type="file" name="shop_logo">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Current Banner</label>
                            <div class="col-sm-6">
                                <?php if($shop_banner != '' && file_exists('../assets/uploads/'.$shop_banner)): ?>
                                    <img src="../assets/uploads/<?php echo $shop_banner; ?>" alt="Shop Banner" style="width:400px;">
                                <?php else: ?>
                                    <p>No banner uploaded</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Upload New Banner</label>
                            <div class="col-sm-6">
                                <input type="file" name="shop_banner">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">Contact Information</h3>
                    </div>
                    <div class="box-body">
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Address</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="shop_address" value="<?php echo $shop_address; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">City</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="shop_city" value="<?php echo $shop_city; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">State/Province</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="shop_state" value="<?php echo $shop_state; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">ZIP/Postal Code</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="shop_zip" value="<?php echo $shop_zip; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Country</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="shop_country" value="<?php echo $shop_country; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Phone</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="shop_phone" value="<?php echo $shop_phone; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Email</label>
                            <div class="col-sm-6">
                                <input type="email" class="form-control" name="shop_email" value="<?php echo $shop_email; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Website</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="shop_website" value="<?php echo $shop_website; ?>" placeholder="https://www.example.com">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">Social Media Links</h3>
                    </div>
                    <div class="box-body">
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Facebook</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="shop_facebook" value="<?php echo $shop_facebook; ?>" placeholder="https://www.facebook.com/yourpage">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Twitter</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="shop_twitter" value="<?php echo $shop_twitter; ?>" placeholder="https://twitter.com/youraccount">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Instagram</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="shop_instagram" value="<?php echo $shop_instagram; ?>" placeholder="https://www.instagram.com/youraccount">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">YouTube</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="shop_youtube" value="<?php echo $shop_youtube; ?>" placeholder="https://www.youtube.com/c/yourchannel">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Business Hours -->
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">Business Hours</h3>
                    </div>
                    <div class="box-body">
                        <?php
                        $days = array(
                            'monday' => 'Monday',
                            'tuesday' => 'Tuesday',
                            'wednesday' => 'Wednesday',
                            'thursday' => 'Thursday',
                            'friday' => 'Friday',
                            'saturday' => 'Saturday',
                            'sunday' => 'Sunday'
                        );
                        foreach($days as $day_key => $day_name):
                            $day_data = $business_hours_array[$day_key];
                        ?>
                        <div class="form-group">
                            <label class="col-sm-3 control-label"><?php echo $day_name; ?></label>
                            <div class="col-sm-7">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <label>
                                            <input type="checkbox" name="<?php echo $day_key; ?>_open" value="1" <?php if($day_data['is_open']) echo 'checked'; ?>> Open
                                        </label>
                                    </div>
                                    <div class="col-sm-3">
                                        <input type="time" class="form-control" name="<?php echo $day_key; ?>_open_time" value="<?php echo $day_data['open']; ?>">
                                    </div>
                                    <div class="col-sm-1" style="text-align:center;padding-top:7px;">to</div>
                                    <div class="col-sm-3">
                                        <input type="time" class="form-control" name="<?php echo $day_key; ?>_close_time" value="<?php echo $day_data['close']; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Policies -->
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">Shop Policies</h3>
                    </div>
                    <div class="box-body">
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Return Policy</label>
                            <div class="col-sm-8">
                                <textarea name="return_policy" class="form-control" rows="5" id="editor1"><?php echo $return_policy; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Shipping Policy</label>
                            <div class="col-sm-8">
                                <textarea name="shipping_policy" class="form-control" rows="5" id="editor2"><?php echo $shipping_policy; ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SEO Settings -->
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">SEO Settings</h3>
                    </div>
                    <div class="box-body">
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Meta Title</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="meta_title" value="<?php echo $meta_title; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Meta Description</label>
                            <div class="col-sm-8">
                                <textarea name="meta_description" class="form-control" rows="3"><?php echo $meta_description; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Meta Keywords</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="meta_keywords" value="<?php echo $meta_keywords; ?>">
                                <span class="help-block">Separate keywords with commas</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="box box-info">
                    <div class="box-body">
                        <div class="form-group">
                            <label class="col-sm-3 control-label"></label>
                            <div class="col-sm-6">
                                <button type="submit" class="btn btn-success btn-lg" name="form1">
                                    <i class="fa fa-save"></i> Save Shop Information
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </form>

        </div>
    </div>
</section>


<?php require_once('footer.php'); ?>
