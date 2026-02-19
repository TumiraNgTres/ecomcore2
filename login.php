<?php require_once('header.php'); ?>
<?php
// Include 2FA class
require_once('admin/inc/TwoFactorAuth.php');
$twoFA = new TwoFactorAuth($pdo);

// Include Core Bridge for cross-core login
require_once(__DIR__ . '/inc/CoreBridgeConfig.php');
require_once(__DIR__ . '/inc/CoreBridgeClient.php');

// Include seller-customer helper for auto-login
require_once(__DIR__ . '/seller/inc/seller-customer-helper.php');
?>
<!-- fetching row banner login -->
<?php
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
foreach ($result as $row) {
    $banner_login = $row['banner_login'];
}
?>
<!-- login form -->
<?php
if(isset($_POST['form1'])) {
    $csrf->verifyRequest();
    
    // Verify CAPTCHA first
    $captchaResult = CaptchaVerify::verify();
    if (!$captchaResult['success']) {
        $error_message = $captchaResult['message'];
    } elseif(empty($_POST['cust_email']) || empty($_POST['cust_password'])) {
        $error_message = LANG_VALUE_132.'<br>';
    } else {
        
        $cust_email = strip_tags($_POST['cust_email']);
        $cust_password = strip_tags($_POST['cust_password']);

        $statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_email=?");
        $statement->execute(array($cust_email));
        $total = $statement->rowCount();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        foreach($result as $row) {
            $cust_status = $row['cust_status'];
            $row_password = $row['cust_password'];
        }

        $login_success = false;
        $is_core1_user = false;
        
        if($total==0) {
            // Local user not found - try Core 1 authentication
            try {
                $bridgeClient = new CoreBridgeClient('core1');
                $authResponse = $bridgeClient->verifyAuth($cust_email, $cust_password);
                
                if ($authResponse && isset($authResponse['success']) && $authResponse['success']) {
                    $data = $authResponse['data'] ?? $authResponse;
                    if (isset($data['verified']) && $data['verified'] === true && isset($data['user'])) {
                        // Core 1 login successful - create session
                        $core1User = $data['user'];
                        $login_success = true;
                        $is_core1_user = true;
                        
                        // Create local session with Core 1 user data
                        session_regenerate_id(true);
                        $_SESSION['customer'] = [
                            'cust_id' => 'C1_' . $core1User['id'],  // Prefix to identify Core 1 user
                            'cust_name' => $core1User['name'],
                            'cust_email' => $core1User['email'],
                            'source_core' => 'core1',
                            'cust_status' => 1,
                            // Set default billing/shipping fields to prevent checkout errors
                            'cust_b_name' => '', 'cust_b_cname' => '', 'cust_b_phone' => '',
                            'cust_b_country' => '', 'cust_b_address' => '', 'cust_b_city' => '',
                            'cust_b_state' => '', 'cust_b_zip' => '',
                            'cust_s_name' => '', 'cust_s_cname' => '', 'cust_s_phone' => '',
                            'cust_s_country' => '', 'cust_s_address' => '', 'cust_s_city' => '',
                            'cust_s_state' => '', 'cust_s_zip' => ''
                        ];
                    }
                }
            } catch (Exception $e) {
                // Core 1 auth failed - continue with local error
                error_log("Core 1 auth failed: " . $e->getMessage());
            }
            
            if (!$login_success) {
                $error_message .= LANG_VALUE_133.'<br>';
            }
        } else {
            // Local user found - verify password
            // Support both legacy MD5 and new bcrypt passwords during migration
            $password_valid = false;
            if(password_get_info($row_password)['algo'] !== null) {
                // New bcrypt format
                $password_valid = password_verify($cust_password, $row_password);
            } else {
                // Legacy MD5 format - verify and upgrade
                if($row_password == md5($cust_password)) {
                    $password_valid = true;
                    // Upgrade to bcrypt
                    $new_hash = password_hash($cust_password, PASSWORD_DEFAULT);
                    $update_stmt = $pdo->prepare("UPDATE tbl_customer SET cust_password=? WHERE cust_email=?");
                    $update_stmt->execute(array($new_hash, $cust_email));
                }
            }
            
            if(!$password_valid) {
                $error_message .= LANG_VALUE_139.'<br>';
            } else {
                if($cust_status == 0) {
                    $error_message .= LANG_VALUE_148.'<br>';
                } else {
                    $login_success = true;
                }
            }
        }
        
        // Handle successful login (both local and Core 1)
        if ($login_success && !$is_core1_user) {
            // Password verified, check if 2FA is enabled
            if (TwoFactorAuth::isEnabled()) {
                // Generate OTP
                $code = $twoFA->generateCode();
                
                // Store user data temporarily with OTP
                $userData = $row;
                $twoFA->storeOTP($code, $userData, 'customer');
                
                // Send OTP via email
                $userName = $row['cust_name'] ?? 'Customer';
                $emailResult = $twoFA->sendOTPEmail($cust_email, $code, $userName);
                
                if ($emailResult['success']) {
                    // Redirect to OTP verification page
                    header("location: " . BASE_URL . "otp-verify.php");
                    exit;
                } else {
                    // Email failed, fall back to direct login
                    error_log("2FA Email failed for customer, allowing direct login: " . $emailResult['message']);
                    session_regenerate_id(true);
                    $_SESSION['customer'] = $row;
                    loadLinkedSellerSession($pdo, $row); // Also set seller session if linked
                    header("location: " . BASE_URL . "dashboard.php");
                    exit;
                }
            } else {
                // 2FA disabled, proceed with normal login
                session_regenerate_id(true);
                $_SESSION['customer'] = $row;
                loadLinkedSellerSession($pdo, $row); // Also set seller session if linked
                header("location: " . BASE_URL . "dashboard.php");
                exit;
            }
        } elseif ($login_success && $is_core1_user) {
            // Core 1 user - try to load linked seller session
            loadLinkedSellerSession($pdo, $_SESSION['customer']);
            // Redirect to dashboard with notice to complete profile
            header("location: " . BASE_URL . "dashboard.php");
            exit;
        }
    }
}
?>


<div class="page-banner" style="background-color:#444;background-image: url(assets/uploads/<?php echo $banner_login; ?>);">
    <div class="inner">
        <h1><?php echo LANG_VALUE_10; ?></h1>
    </div>
</div>

<div class="page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="user-content">

                    
                    <form action="" method="post">
                        <?php $csrf->echoInputField(); ?>                  
                        <div class="row">
                            <div class="col-md-4"></div>
                            <div class="col-md-4">
                                <?php
                                if($error_message != '') {
                                    echo "<div class='error' style='padding: 10px;background:#f1f1f1;margin-bottom:20px;'>".$error_message."</div>";
                                }
                                if($success_message != '') {
                                    echo "<div class='success' style='padding: 10px;background:#f1f1f1;margin-bottom:20px;'>".$success_message."</div>";
                                }
                                ?>
                                <div class="form-group">
                                    <label for=""><?php echo LANG_VALUE_94; ?> *</label>
                                    <input type="email" class="form-control" name="cust_email">
                                </div>
                                <div class="form-group">
                                    <label for=""><?php echo LANG_VALUE_96; ?> *</label>
                                    <input type="password" class="form-control" name="cust_password">
                                </div>
                                <?php echo CaptchaVerify::getWidget(); ?>
                                <div class="form-group" style="margin-top: 15px;">
                                    <label for=""></label>
                                    <input type="submit" class="btn btn-success" value="<?php echo LANG_VALUE_4; ?>" name="form1">
                                    <a href="registration.php" class="btn btn-default">Don't have an account? Register</a>
                                </div>
                                <a href="forget-password.php" style="color:#e4144d;"><?php echo LANG_VALUE_97; ?>?</a>
                            </div>
                        </div>                        
                    </form>
                </div>                
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>