<?php
ob_start();
require_once('header.php');
require_once('admin/inc/TwoFactorAuth.php');
require_once(__DIR__ . '/seller/inc/seller-customer-helper.php');

$twoFA = new TwoFactorAuth($pdo);
$error_message = '';
$success_message = '';

// Check if there's a pending OTP verification
if (!$twoFA->hasPendingOTP()) {
    header("location: " . BASE_URL . "login.php");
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
            $_SESSION['customer'] = $result['userData'];
            loadLinkedSellerSession($pdo, $result['userData']); // Also set seller session if linked
            header("location: " . BASE_URL . "dashboard.php");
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
        $email = $userData['cust_email'];
        $name = $userData['cust_name'] ?? 'Customer';
        
        // Store new OTP
        $twoFA->storeOTP($code, $userData, 'customer');
        
        // Send new OTP
        $emailResult = $twoFA->sendOTPEmail($email, $code, $name);
        
        if ($emailResult['success']) {
            $success_message = 'A new verification code has been sent to your email.';
        } else {
            $error_message = $emailResult['message'];
        }
    } else {
        header("location: " . BASE_URL . "login.php");
        exit;
    }
}

// Handle cancel
if (isset($_POST['cancel_otp'])) {
    $twoFA->clearOTP();
    header("location: " . BASE_URL . "login.php");
    exit;
}

$remainingTime = $twoFA->getRemainingTime();

// Get banner from settings
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$banner_login = '';
foreach ($result as $row) {
    $banner_login = $row['banner_login'];
}
?>

<div class="page-banner" style="background-color:#444;background-image: url(assets/uploads/<?php echo $banner_login; ?>);">
    <div class="inner">
        <h1>Verify Login</h1>
    </div>
</div>

<div class="page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="user-content">
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <div class="otp-box" style="margin: 20px 0;">
                                <div class="otp-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
                                    <i class="fa fa-shield" style="font-size: 48px; margin-bottom: 15px;"></i>
                                    <h3 style="margin: 0;">Two-Factor Authentication</h3>
                                    <p style="margin: 10px 0 0 0; opacity: 0.9;">Enter the verification code sent to your email</p>
                                </div>
                                <div class="otp-body" style="background: #fff; padding: 30px; border: 1px solid #ddd; border-top: none; border-radius: 0 0 10px 10px;">
                                    <?php if (!empty($error_message)): ?>
                                        <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 5px; margin-bottom: 20px;">
                                            <?php echo htmlspecialchars($error_message); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($success_message)): ?>
                                        <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 12px; border-radius: 5px; margin-bottom: 20px;">
                                            <?php echo htmlspecialchars($success_message); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <form action="" method="post">
                                        <?php $csrf->echoInputField(); ?>
                                        <div class="form-group" style="margin-bottom: 15px;">
                                            <input type="text" 
                                                   class="form-control otp-input" 
                                                   name="otp_code" 
                                                   placeholder="000000"
                                                   maxlength="6"
                                                   pattern="[0-9]{6}"
                                                   inputmode="numeric"
                                                   autocomplete="one-time-code"
                                                   autofocus
                                                   required
                                                   style="font-size: 24px; letter-spacing: 8px; text-align: center; padding: 15px;">
                                        </div>
                                        
                                        <div class="timer" id="timer" style="text-align: center; font-size: 14px; color: #666; margin-top: 15px;">
                                            Code expires in: <span id="countdown"><?php echo gmdate("i:s", $remainingTime); ?></span>
                                        </div>
                                        
                                        <button type="submit" name="verify_otp" class="btn btn-primary w-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 12px; font-size: 16px; margin-top: 15px; width: 100%;">
                                            <i class="fa fa-check"></i> Verify Code
                                        </button>
                                    </form>
                                    
                                    <div class="action-links" style="display: flex; justify-content: space-between; margin-top: 20px;">
                                        <form action="" method="post" style="display: inline;">
                                            <?php $csrf->echoInputField(); ?>
                                            <button type="submit" name="resend_otp" style="background: none; border: none; color: #667eea; cursor: pointer; font-size: 14px;">
                                                <i class="fa fa-refresh"></i> Resend Code
                                            </button>
                                        </form>
                                        <form action="" method="post" style="display: inline;">
                                            <?php $csrf->echoInputField(); ?>
                                            <button type="submit" name="cancel_otp" style="background: none; border: none; color: #667eea; cursor: pointer; font-size: 14px;">
                                                <i class="fa fa-times"></i> Cancel Login
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
        timerEl.innerHTML = '<span style="color: #dc3545;">Code has expired. Please request a new one.</span>';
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

<?php require_once('footer.php'); ?>
