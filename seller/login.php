<?php
ob_start();
session_start();
include("inc/config.php");
include("../admin/inc/CSRF_Protect.php");
include("../admin/inc/CaptchaVerify.php");
include("../admin/inc/TwoFactorAuth.php");
include("inc/seller-customer-helper.php");

$csrf = new CSRF_Protect();
$twoFA = new TwoFactorAuth($pdo);
$error_message = '';

if(isset($_POST['form1'])) {
    $csrf->verifyRequest();
    
    // Verify CAPTCHA first
    $captchaResult = CaptchaVerify::verify();
    if (!$captchaResult['success']) {
        $error_message = $captchaResult['message'];
    } elseif(empty($_POST['seller_email'])) {
        $error_message .= 'Email cannot be empty.';
    } elseif(empty($_POST['seller_password'])) {
        $error_message .= 'Password cannot be empty.';
    } else {
        
        $seller_email = strip_tags($_POST['seller_email']);
        $seller_password = strip_tags($_POST['seller_password']);
        
        $statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_email=?");
        $statement->execute(array($seller_email));
        $total = $statement->rowCount();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        
        if($total == 0) {
            $error_message .= 'Email does not match.';
        } else {
            foreach($result as $row) {
                $seller_status = $row['seller_status'];
                $row_password = $row['seller_password'];
            }
            
            if(isset($row['seller_token']) && !empty($row['seller_token'])) {
                $error_message .= 'Please verify your email first. Check your inbox for the verification link.';
            } elseif($seller_status == 0) {
                $error_message .= 'Your account is pending admin approval. Please wait for approval notification.';
            } elseif($seller_status == 2) {
                // Seller has been rejected - allow login but redirect to business info page
                if(password_verify($seller_password, $row_password)) {
                    session_regenerate_id(true);
                    $_SESSION['seller'] = $row;
                    $_SESSION['seller_rejected_notice'] = true; // Flag to show notice on business info page
                    loadLinkedCustomerSession($pdo, $row); // Also set customer session
                    header("location: business-information.php");
                    exit;
                } else {
                    $error_message .= 'Password does not match.';
                }
            } else {
                if(password_verify($seller_password, $row_password)) {
                    // Password verified, check if 2FA is enabled
                    if (TwoFactorAuth::isEnabled()) {
                        // Generate OTP
                        $code = $twoFA->generateCode();
                        
                        // Store user data temporarily with OTP
                        $userData = $row;
                        $twoFA->storeOTP($code, $userData, 'seller');
                        
                        // Send OTP via email
                        $userName = $row['seller_name'] ?? 'Seller';
                        $emailResult = $twoFA->sendOTPEmail($seller_email, $code, $userName);
                        
                        if ($emailResult['success']) {
                            // Redirect to OTP verification page
                            header("location: otp-verify.php");
                            exit;
                        } else {
                            // Email failed, fall back to direct login
                            error_log("2FA Email failed, allowing direct login: " . $emailResult['message']);
                            session_regenerate_id(true);
                            $_SESSION['seller'] = $row;
                            loadLinkedCustomerSession($pdo, $row); // Also set customer session
                            
                            // Check if business information is complete
                            if(isset($row['business_info_complete']) && $row['business_info_complete'] == 0) {
                                header("location: business-information.php");
                            } else {
                                header("location: index.php");
                            }
                            exit;
                        }
                    } else {
                        // 2FA disabled, proceed with normal login
                        session_regenerate_id(true);
                        $_SESSION['seller'] = $row;
                        loadLinkedCustomerSession($pdo, $row); // Also set customer session
                        
                        // Check if business information is complete
                        if(isset($row['business_info_complete']) && $row['business_info_complete'] == 0) {
                            header("location: business-information.php");
                        } else {
                            header("location: index.php");
                        }
                        exit;
                    }
                } else {
                    $error_message .= 'Password does not match.';
                }
            }
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Lumino Core2 Seller - Login</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    
    <link rel="stylesheet" href="../admin/css/bootstrap.min.css">
    <link rel="stylesheet" href="../admin/css/font-awesome.min.css">
    <link rel="stylesheet" href="../admin/css/ionicons.min.css">
    <link rel="stylesheet" href="../admin/css/AdminLTE.min.css">
    <link rel="stylesheet" href="../admin/css/blue.css">
    <link rel="stylesheet" href="../admin/css/all.css">

    <style>
        .login-box {
            margin: 7% auto;
        }
        .login-logo a {
            color: #444;
            font-size: 30px;
            font-weight: bold;
        }
        .error-message {
            color: red;
            white-space: pre-line;
        }
    </style>
</head>

<body class="hold-transition login-page" style="background: #ecf0f5;">
    <div class="login-box">
        <div class="login-logo">
            <span><b>Lumino Core2 Seller</b> - Login</span>
        </div>
        
        <div class="login-box-body">
            <p class="login-box-msg">Sign in to start your session</p>

            <?php 
            if($error_message != '') {
                echo "<div class='error-message'>".$error_message."</div>";
            }
            ?>

            <form action="" method="post">
                <?php $csrf->echoInputField(); ?>
                <div class="form-group has-feedback">
                    <input type="email" class="form-control" placeholder="Email Address" name="seller_email" value="<?php if(isset($_POST['seller_email'])) echo htmlspecialchars($_POST['seller_email']); ?>" required>
                    <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                </div>
                <div class="form-group has-feedback">
                    <input type="password" class="form-control" placeholder="Password" name="seller_password" required>
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                </div>
                <?php echo CaptchaVerify::getWidget(); ?>
                <div class="row" style="margin-top: 15px;">
                    <div class="col-xs-8">
                        <div class="checkbox icheck">
                            <label>
                                <input type="checkbox" name="remember_me"> Remember Me
                            </label>
                        </div>
                    </div>
                    <div class="col-xs-4">
                        <button type="submit" name="form1" class="btn btn-primary btn-block btn-flat">Sign In</button>
                    </div>
                </div>
            </form>

            <div class="social-auth-links text-center">
                <p>- OR -</p>
                <a href="register.php" class="btn btn-block btn-social btn-google btn-flat" style="background-color: #00a65a; border-color: #00a65a;">
                    <i class="fa fa-user-plus"></i> New Seller? Register Here
                </a>
            </div>
        </div>
    </div>

    <script src="../admin/js/jquery-2.2.4.min.js"></script>
    <script src="../admin/js/bootstrap.min.js"></script>
    <script src="../admin/js/icheck.min.js"></script>
    
    <script>
        $(function () {
            $('input').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue',
                increaseArea: '20%'
            });
        });
    </script>
<?php echo CaptchaVerify::getScript(); ?>
</body>
</html>
