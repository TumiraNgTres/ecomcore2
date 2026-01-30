<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
include("inc/CaptchaVerify.php");
include("inc/TwoFactorAuth.php");

$csrf = new CSRF_Protect();
$twoFA = new TwoFactorAuth($pdo);
$error_message = '';

if(isset($_POST['form1'])) {
    $csrf->verifyRequest();
    
    // Verify CAPTCHA first
    $captchaResult = CaptchaVerify::verify();
    if (!$captchaResult['success']) {
        $error_message = $captchaResult['message'];
    } elseif(empty($_POST['email']) || empty($_POST['password'])) {
        $error_message = 'Email and/or Password can not be empty<br>';
    } else {
		
		$email = strip_tags($_POST['email']);
		$password = strip_tags($_POST['password']);

    	$statement = $pdo->prepare("SELECT * FROM tbl_user WHERE email=? AND status=?");
    	$statement->execute(array($email,'Active'));
    	$total = $statement->rowCount();    
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);    
        if($total==0) {
            $error_message .= 'Email Address does not match<br>';
        } else {       
            foreach($result as $row) { 
                $row_password = $row['password'];
            }
        
            // Support both legacy MD5 and new bcrypt passwords during migration
            $password_valid = false;
            if(password_get_info($row_password)['algo'] !== null) {
                // New bcrypt format
                $password_valid = password_verify($password, $row_password);
            } else {
                // Legacy MD5 format - verify and upgrade
                if($row_password == md5($password)) {
                    $password_valid = true;
                    // Upgrade to bcrypt
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $update_stmt = $pdo->prepare("UPDATE tbl_user SET password=? WHERE email=?");
                    $update_stmt->execute(array($new_hash, $email));
                }
            }
            
            if(!$password_valid) {
                $error_message .= 'Password does not match<br>';
            } else {
                // Password verified, check if 2FA is enabled
                if (TwoFactorAuth::isEnabled()) {
                    // Generate OTP
                    $code = $twoFA->generateCode();
                    
                    // Store user data temporarily with OTP
                    $userData = $row;
                    $twoFA->storeOTP($code, $userData, 'admin');
                    
                    // Send OTP via email
                    $userName = $row['name'] ?? 'Administrator';
                    $emailResult = $twoFA->sendOTPEmail($email, $code, $userName);
                    
                    if ($emailResult['success']) {
                        // Redirect to OTP verification page
                        header("location: otp-verify.php");
                        exit;
                    } else {
                        // Email failed, fall back to direct login
                        error_log("2FA Email failed, allowing direct login: " . $emailResult['message']);
                        session_regenerate_id(true);
                        $_SESSION['user'] = $row;
                        header("location: index.php");
                        exit;
                    }
                } else {
                    // 2FA disabled, proceed with normal login
                    session_regenerate_id(true);
                    $_SESSION['user'] = $row;
                    header("location: index.php");
                    exit;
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
	<title>ECommerceCore2 - Admin Login</title>

	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/2.0.0/css/dataTables.bootstrap5.min.css">
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/ionicons.min.css">
	<link rel="stylesheet" href="css/datepicker3.css">
	<link rel="stylesheet" href="css/all.css">
	<link rel="stylesheet" href="css/select2.min.css">
	<link rel="stylesheet" href="css/AdminLTE.min.css">
	<link rel="stylesheet" href="css/_all-skins.min.css">

	<link rel="stylesheet" href="style.css">
</head>

<body class="hold-transition login-page sidebar-mini">

<div class="login-box">
	<div class="login-logo">
		<b>ECommerceCore2 - Admin Panel</b>
	</div>
  	<div class="login-box-body">
    	<p class="login-box-msg">Log in to access the admin</p>
    
	    <?php 
	    if( (isset($error_message)) && ($error_message!='') ):
	        echo '<div class="error">'.$error_message.'</div>';
	    endif;
	    ?>

		<form action="" method="post">
			<?php $csrf->echoInputField(); ?>
			<div class="form-group has-feedback" style="margin-bottom: 15px;">
				<input class="form-control" placeholder="Email address" name="email" type="email" autocomplete="off" autofocus>
			</div>
			<div class="form-group has-feedback" style="margin-bottom: 15px;">
				<input class="form-control" placeholder="Password" name="password" type="password" autocomplete="off" value="">
			</div>
			<?php echo CaptchaVerify::getWidget(); ?>
			<div class="row" style="margin-top: 15px;">
				<div class="col-xs-8"></div>
				<div class="col-xs-4">
					<input type="submit" class="btn btn-success btn-block btn-flat login-button" name="form1" value="Log In">
				</div>
			</div>
		</form>
	</div>
</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.0.0/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.0/js/dataTables.bootstrap5.min.js"></script>
<script src="js/select2.full.min.js"></script>
<script src="js/jquery.inputmask.js"></script>
<script src="js/jquery.inputmask.date.extensions.js"></script>
<script src="js/jquery.inputmask.extensions.js"></script>
<script src="js/moment.min.js"></script>
<script src="js/bootstrap-datepicker.js"></script>
<script src="js/icheck.min.js"></script>
<script src="js/fastclick.js"></script>
<script src="js/jquery.sparkline.min.js"></script>
<script src="js/jquery.slimscroll.min.js"></script>
<script>
// Ensure tooltip plugin exists for AdminLTE
if (!$.fn.tooltip) {
	if ($.fn.bootstrapTooltip) {
		$.fn.tooltip = $.fn.bootstrapTooltip;
	} else {
		$.fn.tooltip = function() { return this; };
	}
}
</script>
<script src="js/app.min.js"></script>
<!-- <script src="js/demo.js"></script> -->

<?php echo CaptchaVerify::getScript(); ?>
</body>
</html>