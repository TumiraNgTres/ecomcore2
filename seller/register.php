<?php
ob_start();
session_start();
include("inc/config.php");
include("../admin/inc/CSRF_Protect.php");
include("../admin/inc/CaptchaVerify.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';

$csrf = new CSRF_Protect();
$error_message = '';
$success_message = '';

if(isset($_POST['form1'])) {
    $csrf->verifyRequest();
    
    // Verify CAPTCHA first
    $captchaResult = CaptchaVerify::verify();
    if (!$captchaResult['success']) {
        $error_message = $captchaResult['message'];
        $valid = 0;
    } else {
        $valid = 1;
        
        if(empty($_POST['seller_name'])) {
            $valid = 0;
            $error_message .= 'Name cannot be empty.\n';
        }

        if(empty($_POST['seller_email'])) {
            $valid = 0;
            $error_message .= 'Email cannot be empty.\n';
        } else {
            if(!filter_var($_POST['seller_email'], FILTER_VALIDATE_EMAIL)) {
                $valid = 0;
                $error_message .= 'Email format is not valid.\n';
            } else {
                // Check if email already exists
                $statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_email=?");
                $statement->execute(array($_POST['seller_email']));
                $total = $statement->rowCount();
                if($total) {
                    $valid = 0;
                    $error_message .= 'Email already exists. Please use a different email.\n';
                }
            }
        }
        
        if(empty($_POST['seller_password'])) {
            $valid = 0;
            $error_message .= 'Password cannot be empty.\n';
        } else {
            if(strlen($_POST['seller_password']) < 6) {
                $valid = 0;
                $error_message .= 'Password must be at least 6 characters long.\n';
            }
        }
        
        if(empty($_POST['seller_password_confirm'])) {
            $valid = 0;
            $error_message .= 'Please confirm your password.\n';
        } else {
            if($_POST['seller_password'] != $_POST['seller_password_confirm']) {
                $valid = 0;
                $error_message .= 'Passwords do not match.\n';
            }
        }
        
        if(empty($_POST['seller_phone'])) {
            $valid = 0;
            $error_message .= 'Phone number cannot be empty.\n';
        }
    }
    
    if($valid == 1) {
        
        $seller_name = strip_tags($_POST['seller_name']);
        $seller_email = strip_tags($_POST['seller_email']);
        $seller_password = password_hash($_POST['seller_password'], PASSWORD_DEFAULT);
        $seller_phone = strip_tags($_POST['seller_phone']);
        $seller_token = md5(time() . $seller_email . rand(1000, 9999));
        
        // Insert new seller (status = 0 for pending email verification)
        $statement = $pdo->prepare("INSERT INTO tbl_seller (seller_name, seller_email, seller_password, seller_phone, seller_status, seller_token) VALUES (?, ?, ?, ?, ?, ?)");
        $statement->execute(array($seller_name, $seller_email, $seller_password, $seller_phone, 0, $seller_token));
        
        $newSellerId = $pdo->lastInsertId();
        
        // Create linked customer account for the seller
        $customerId = null;
        try {
            // Check if customer already exists with same email
            $checkStmt = $pdo->prepare("SELECT cust_id FROM tbl_customer WHERE cust_email = ?");
            $checkStmt->execute([$seller_email]);
            $existingCustomer = $checkStmt->fetch(PDO::FETCH_ASSOC);
            
            if ($existingCustomer) {
                // Link to existing customer
                $customerId = $existingCustomer['cust_id'];
            } else {
                // Create new customer account with same credentials
                $cust_datetime = date('Y-m-d h:i:s');
                $cust_timestamp = time();
                
                $custStmt = $pdo->prepare("
                    INSERT INTO tbl_customer (
                        cust_name, cust_cname, cust_email, cust_phone,
                        cust_country, cust_address, cust_city, cust_state, cust_zip,
                        cust_b_name, cust_b_cname, cust_b_phone, cust_b_country, cust_b_address, cust_b_city, cust_b_state, cust_b_zip,
                        cust_s_name, cust_s_cname, cust_s_phone, cust_s_country, cust_s_address, cust_s_city, cust_s_state, cust_s_zip,
                        cust_password, cust_token, cust_datetime, cust_timestamp, cust_status
                    ) VALUES (
                        ?, '', ?, ?,
                        0, '', '', '', '',
                        '', '', '', 0, '', '', '', '',
                        '', '', '', 0, '', '', '', '',
                        ?, '', ?, ?, 1
                    )
                ");
                $custStmt->execute([
                    $seller_name,
                    $seller_email,
                    $seller_phone,
                    $seller_password, // Use same hashed password
                    $cust_datetime,
                    $cust_timestamp
                ]);
                $customerId = $pdo->lastInsertId();
            }
            
            // Link seller to customer
            if ($customerId) {
                $linkStmt = $pdo->prepare("UPDATE tbl_seller SET customer_id = ? WHERE seller_id = ?");
                $linkStmt->execute([$customerId, $newSellerId]);
            }
        } catch (Exception $e) {
            error_log('Customer Account Creation Error: ' . $e->getMessage());
            // Continue even if customer creation fails - seller account is still created
        }
        
        // Notify admin about new seller registration
        try {
            include_once('../admin/inc/NotificationManager.php');
            $notificationManager = new NotificationManager($pdo);
            $notificationManager->notifyAdminNewSeller($seller_name, $newSellerId);
        } catch (Exception $e) {
            error_log('Notification Error: ' . $e->getMessage());
        }
        
        // Send verification email
        $email_sent = false;
        $verify_link = BASE_URL . 'seller/verify.php?email=' . urlencode($seller_email) . '&token=' . $seller_token;
        
        try {
            $mail = new PHPMailer(true);
            
            // Server settings
            $mail->isSMTP();
            $mail->Host       = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = defined('SMTP_USER') ? SMTP_USER : '';
            $mail->Password   = defined('SMTP_PASS') ? SMTP_PASS : '';
            if(defined('SMTP_SECURE') && SMTP_SECURE === 'ssl'){
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif(defined('SMTP_SECURE') && SMTP_SECURE === 'tls'){
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            }
            $mail->Port = defined('SMTP_PORT') ? SMTP_PORT : 587;
            $mail->SMTPDebug = 0;
            
            // Recipients
            $fromAddress = defined('MAIL_FROM') ? MAIL_FROM : 'noreply@yoursite.com';
            $fromName = defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : 'Lumino Core2';
            $mail->setFrom($fromAddress, $fromName);
            $mail->addAddress($seller_email);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Verify Your Seller Account - Lumino Core2';
            $mail->Body = '
                <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center;">
                        <h1 style="margin: 0;">Welcome to Lumino Core2!</h1>
                    </div>
                    <div style="padding: 30px; background: #f9f9f9;">
                        <p>Hello <strong>' . htmlspecialchars($seller_name) . '</strong>,</p>
                        <p>Thank you for registering as a seller! To activate your account, please click the verification link below:</p>
                        <div style="text-align: center; margin: 30px 0;">
                            <a href="' . $verify_link . '" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block;">Verify My Account</a>
                        </div>
                        <p>Or copy and paste this link in your browser:</p>
                        <p style="background: #fff; padding: 10px; border: 1px solid #ddd; word-break: break-all;">' . $verify_link . '</p>
                        <p style="color: #666; margin-top: 30px;"><strong>Note:</strong> After email verification, your account will be reviewed by our team. You will be notified once approved.</p>
                    </div>
                    <div style="text-align: center; padding: 20px; color: #666; font-size: 12px;">
                        <p>This is an automated message. Please do not reply.</p>
                    </div>
                </div>';
            $mail->AltBody = "Hello {$seller_name},\n\nThank you for registering as a seller!\n\nPlease verify your email by clicking this link:\n{$verify_link}\n\nAfter email verification, your account will be reviewed by our team.";
            
            $mail->send();
            $email_sent = true;
            
        } catch (Exception $e) {
            error_log('Seller Verification Email Error: ' . $e->getMessage());
        }
        
        if ($email_sent) {
            $success_message = 'Registration successful! <strong>Please check your email and click the verification link to activate your account.</strong> After verification, your account will be reviewed by our team.';
        } else {
            $success_message = 'Registration successful! Your account is pending approval. You will be notified once approved.';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Lumino Core2 Seller - Register</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    
    <link rel="stylesheet" href="../admin/css/bootstrap.min.css">
    <link rel="stylesheet" href="../admin/css/font-awesome.min.css">
    <link rel="stylesheet" href="../admin/css/ionicons.min.css">
    <link rel="stylesheet" href="../admin/css/AdminLTE.min.css">
    <link rel="stylesheet" href="../admin/css/blue.css">
    <link rel="stylesheet" href="../admin/css/all.css">

    <style>
        .register-box {
            margin: 5% auto;
            width: 400px;
        }
        .register-logo a {
            color: #444;
            font-size: 30px;
            font-weight: bold;
        }
        .error-message {
            color: red;
            white-space: pre-line;
            background: #f2dede;
            border: 1px solid #ebccd1;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .success-message {
            color: green;
            white-space: pre-line;
            background: #dff0d8;
            border: 1px solid #d6e9c6;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .btn-register {
            background-color: #00a65a;
            border-color: #00a65a;
        }
        .btn-register:hover {
            background-color: #008d4c;
            border-color: #008d4c;
        }
    </style>
</head>

<body class="hold-transition register-page" style="background: #ecf0f5;">
    <div class="register-box">
        <div class="register-logo">
            <span><b>Lumino Core2 </b>Seller Registration</span>
        </div>
        
        <div class="register-box-body">
            <p class="login-box-msg">Register as a new seller</p>

            <?php 
            if($error_message != '') {
                echo "<div class='error-message'>".$error_message."</div>";
            }
            if($success_message != '') {
                echo "<div class='success-message'>".$success_message."</div>";
            }
            ?>

            <form action="" method="post">
                <?php $csrf->echoInputField(); ?>
                <div class="form-group has-feedback">
                    <input type="text" class="form-control" placeholder="Full Name" name="seller_name" value="<?php if(isset($_POST['seller_name'])) echo htmlspecialchars($_POST['seller_name']); ?>" required>
                    <span class="glyphicon glyphicon-user form-control-feedback"></span>
                </div>
                
                <div class="form-group has-feedback">
                    <input type="email" class="form-control" placeholder="Email Address" name="seller_email" value="<?php if(isset($_POST['seller_email'])) echo htmlspecialchars($_POST['seller_email']); ?>" required>
                    <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                </div>
                
                <div class="form-group has-feedback">
                    <input type="tel" class="form-control" placeholder="Phone Number" name="seller_phone" value="<?php if(isset($_POST['seller_phone'])) echo htmlspecialchars($_POST['seller_phone']); ?>" required>
                    <span class="glyphicon glyphicon-phone form-control-feedback"></span>
                </div>
                
                <div class="form-group has-feedback">
                    <input type="password" class="form-control" placeholder="Password (min 6 characters)" name="seller_password" required>
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                </div>
                
                <div class="form-group has-feedback">
                    <input type="password" class="form-control" placeholder="Confirm Password" name="seller_password_confirm" required>
                    <span class="glyphicon glyphicon-log-in form-control-feedback"></span>
                </div>
                
                <?php echo CaptchaVerify::getWidget(); ?>
                
                <div class="row" style="margin-top: 15px;">
                    <div class="col-xs-8">
                        <div class="checkbox icheck">
                            <label>
                                <input type="checkbox" required> I agree to the <a href="#" data-toggle="modal" data-target="#termsModal">terms and conditions</a>
                            </label>
                        </div>
                    </div>
                    <div class="col-xs-4">
                        <button type="submit" name="form1" class="btn btn-primary btn-block btn-flat btn-register">Register</button>
                    </div>
                </div>
            </form>

            <div class="social-auth-links text-center">
                <p>- OR -</p>
                <a href="login.php" class="btn btn-block btn-social btn-google btn-flat">
                    <i class="fa fa-sign-in"></i> Already have an account? Sign In
                </a>
            </div>
        </div>
    </div>

    <!-- Terms and Conditions Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">
                        <?php
                        // Fetch published terms from database
                        $stmt_terms = $pdo->prepare("SELECT * FROM tbl_seller_terms WHERE is_published = 1 LIMIT 1");
                        $stmt_terms->execute();
                        $published_terms = $stmt_terms->fetch(PDO::FETCH_ASSOC);
                        
                        if($published_terms) {
                            echo htmlspecialchars($published_terms['title']) . ' - Version ' . htmlspecialchars($published_terms['version_number']);
                        } else {
                            echo 'Terms and Conditions';
                        }
                        ?>
                    </h4>
                </div>
                <div class="modal-body" style="max-height: 500px; overflow-y: auto;">
                    <?php
                    if($published_terms) {
                        // Display published terms from database
                        echo $published_terms['content'];
                    } else {
                        // Fallback content if no terms are published
                        ?>
                        <div class="alert alert-warning">
                            <p><strong>Note:</strong> Detailed terms and conditions are being updated by the administration.</p>
                        </div>
                        <h5>Seller Agreement</h5>
                        <p>By registering as a seller on our platform, you agree to:</p>
                        <ul>
                            <li>Provide accurate and truthful information about your products</li>
                            <li>Maintain high quality standards for all products</li>
                            <li>Process orders promptly and professionally</li>
                            <li>Communicate effectively with customers</li>
                            <li>Comply with all applicable laws and regulations</li>
                            <li>Pay applicable fees and commissions</li>
                            <li>Respect intellectual property rights</li>
                        </ul>
                        <h5>Account Approval</h5>
                        <p>Your seller account will be reviewed by our team before approval. This process may take 1-3 business days.</p>
                        <h5>Platform Policies</h5>
                        <p>You agree to follow all platform policies regarding product listings, customer service, and business conduct.</p>
                        <?php
                    }
                    ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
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
