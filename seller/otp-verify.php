<?php
ob_start();
session_start();
include("inc/config.php");
include("../admin/inc/CSRF_Protect.php");
include("../admin/inc/TwoFactorAuth.php");
include("inc/seller-customer-helper.php");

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
            $_SESSION['seller'] = $result['userData'];
            loadLinkedCustomerSession($pdo, $result['userData']); // Also set customer session
            
            // Check if business information is complete
            if(isset($result['userData']['business_info_complete']) && $result['userData']['business_info_complete'] == 0) {
                header("location: business-information.php");
            } else {
                header("location: index.php");
            }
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
        $email = $userData['seller_email'];
        $name = $userData['seller_name'] ?? 'Seller';
        
        // Store new OTP
        $twoFA->storeOTP($code, $userData, 'seller');
        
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
    <title>Lumino Core2 Seller - Verify Login</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="../admin/css/bootstrap.min.css">
    <link rel="stylesheet" href="../admin/css/font-awesome.min.css">
    <link rel="stylesheet" href="../admin/css/AdminLTE.min.css">
    <style>
        .otp-box {
            max-width: 420px;
            margin: 80px auto;
        }
        .otp-header {
            background: linear-gradient(135deg, #00a65a 0%, #008d4c 100%);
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
            background: linear-gradient(135deg, #00a65a 0%, #008d4c 100%);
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
            color: #00a65a;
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
<body class="hold-transition login-page" style="background: #ecf0f5;">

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
            
            <button type="submit" name="verify_otp" class="btn btn-success btn-verify w-100 mt-3">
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

<script src="../admin/js/jquery-2.2.4.min.js"></script>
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
