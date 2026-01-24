<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
include("inc/TwoFactorAuth.php");

$csrf = new CSRF_Protect();
$twoFA = new TwoFactorAuth($pdo);
$error_message = '';
$success_message = '';

// Check if there's a pending OTP verification
if (!$twoFA->hasPendingOTP()) {
    header("location: login.php");
    exit;
}

// Handle OTP verification
if (isset($_POST['verify_otp'])) {
    $csrf->verifyRequest();
    
    $inputCode = trim($_POST['otp_code'] ?? '');
    
    if (empty($inputCode)) {
        $error_message = 'Please enter the verification code.';
    } else {
        $result = $twoFA->verifyOTP($inputCode);
        
        if ($result['valid']) {
            // OTP verified, complete login
            session_regenerate_id(true);
            $_SESSION['user'] = $result['userData'];
            header("location: index.php");
            exit;
        } else {
            $error_message = $result['message'];
        }
    }
}

// Handle resend OTP
if (isset($_POST['resend_otp'])) {
    $csrf->verifyRequest();
    
    if (isset($_SESSION['otp_user'])) {
        $userData = $_SESSION['otp_user'];
        $code = $twoFA->generateCode();
        $email = $userData['email'];
        $name = $userData['name'] ?? 'Administrator';
        
        // Store new OTP
        $twoFA->storeOTP($code, $userData, 'admin');
        
        // Send new OTP
        $emailResult = $twoFA->sendOTPEmail($email, $code, $name);
        
        if ($emailResult['success']) {
            $success_message = 'A new verification code has been sent to your email.';
        } else {
            $error_message = $emailResult['message'];
        }
    } else {
        header("location: login.php");
        exit;
    }
}

// Handle cancel
if (isset($_POST['cancel_otp'])) {
    $twoFA->clearOTP();
    header("location: login.php");
    exit;
}

$remainingTime = $twoFA->getRemainingTime();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>ECommerceCore2 - Verify Login</title>
	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/AdminLTE.min.css">
	<link rel="stylesheet" href="style.css">
	<style>
		.otp-box {
			max-width: 420px;
			margin: 80px auto;
		}
		.otp-header {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			color: white;
			padding: 30px;
			text-align: center;
			border-radius: 10px 10px 0 0;
		}
		.otp-header i {
			font-size: 48px;
			margin-bottom: 15px;
		}
		.otp-body {
			background: #fff;
			padding: 30px;
			border: 1px solid #ddd;
			border-top: none;
			border-radius: 0 0 10px 10px;
		}
		.otp-input {
			font-size: 24px;
			letter-spacing: 8px;
			text-align: center;
			padding: 15px;
		}
		.timer {
			text-align: center;
			font-size: 14px;
			color: #666;
			margin-top: 15px;
		}
		.timer.expired {
			color: #dc3545;
		}
		.btn-verify {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			border: none;
			padding: 12px;
			font-size: 16px;
		}
		.btn-verify:hover {
			opacity: 0.9;
		}
		.action-links {
			display: flex;
			justify-content: space-between;
			margin-top: 20px;
		}
		.action-links button {
			background: none;
			border: none;
			color: #667eea;
			cursor: pointer;
			font-size: 14px;
		}
		.action-links button:hover {
			text-decoration: underline;
		}
		.error {
			background: #f8d7da;
			color: #721c24;
			padding: 12px;
			border-radius: 5px;
			margin-bottom: 20px;
		}
		.success {
			background: #d4edda;
			color: #155724;
			padding: 12px;
			border-radius: 5px;
			margin-bottom: 20px;
		}
	</style>
</head>
<body class="hold-transition login-page sidebar-mini" style="background: #f4f6f9;">

<div class="otp-box">
	<div class="otp-header">
		<i class="fa fa-shield"></i>
		<h3>Two-Factor Authentication</h3>
		<p style="margin: 0; opacity: 0.9;">Enter the verification code sent to your email</p>
	</div>
	<div class="otp-body">
		<?php if (!empty($error_message)): ?>
			<div class="error"><?php echo htmlspecialchars($error_message); ?></div>
		<?php endif; ?>
		
		<?php if (!empty($success_message)): ?>
			<div class="success"><?php echo htmlspecialchars($success_message); ?></div>
		<?php endif; ?>
		
		<form action="" method="post">
			<?php $csrf->echoInputField(); ?>
			<div class="form-group mb-3">
				<input type="text" 
					   class="form-control otp-input" 
					   name="otp_code" 
					   placeholder="000000"
					   maxlength="6"
					   pattern="[0-9]{6}"
					   inputmode="numeric"
					   autocomplete="one-time-code"
					   autofocus
					   required>
			</div>
			
			<div class="timer" id="timer">
				Code expires in: <span id="countdown"><?php echo gmdate("i:s", $remainingTime); ?></span>
			</div>
			
			<button type="submit" name="verify_otp" class="btn btn-primary btn-verify w-100 mt-3">
				<i class="fa fa-check"></i> Verify Code
			</button>
		</form>
		
		<div class="action-links">
			<form action="" method="post" style="display: inline;">
				<?php $csrf->echoInputField(); ?>
				<button type="submit" name="resend_otp">
					<i class="fa fa-refresh"></i> Resend Code
				</button>
			</form>
			<form action="" method="post" style="display: inline;">
				<?php $csrf->echoInputField(); ?>
				<button type="submit" name="cancel_otp">
					<i class="fa fa-times"></i> Cancel Login
				</button>
			</form>
		</div>
	</div>
</div>

<script>
// Countdown timer
var remainingSeconds = <?php echo $remainingTime; ?>;
var countdownEl = document.getElementById('countdown');
var timerEl = document.getElementById('timer');

function updateTimer() {
	if (remainingSeconds <= 0) {
		timerEl.innerHTML = '<span class="expired">Code has expired. Please request a new one.</span>';
		timerEl.classList.add('expired');
		return;
	}
	
	var minutes = Math.floor(remainingSeconds / 60);
	var seconds = remainingSeconds % 60;
	countdownEl.textContent = String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
	remainingSeconds--;
	setTimeout(updateTimer, 1000);
}

updateTimer();

// Auto-focus and format OTP input
document.querySelector('.otp-input').addEventListener('input', function(e) {
	this.value = this.value.replace(/[^0-9]/g, '');
});
</script>

</body>
</html>
