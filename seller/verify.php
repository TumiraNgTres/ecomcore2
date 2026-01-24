<?php
ob_start();
session_start();
include("inc/config.php");

$error_message = '';
$success_message = '';

if (isset($_GET['email']) && isset($_GET['token'])) {
    $email = $_GET['email'];
    $token = $_GET['token'];

    // Fetch the seller by email
    $statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_email = ?");
    $statement->execute(array($email));
    $row = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        $error_message = '<p style="color:red;">Invalid verification link. Seller account not found.</p>';
    } elseif (empty($row['seller_token'])) {
        // Token already cleared - account already verified
        $success_message = '<p style="color:green;">Your email has already been verified.</p><p><a href="login.php" style="color:#167ac6;font-weight:bold;">Click here to login</a></p>';
    } elseif ($token !== $row['seller_token']) {
        // Token doesn't match
        $error_message = '<p style="color:red;">Invalid verification token. Please check your verification link.</p>';
    } else {
        // Token matches — mark email as verified (clear token)
        // Note: seller_status remains 0 until admin approves
        $statement = $pdo->prepare("UPDATE tbl_seller SET seller_token = '' WHERE seller_email = ?");
        $statement->execute(array($email));

        $success_message = '<p style="color:green;"><strong>Your email has been verified successfully!</strong></p>
        <p>Your seller account is now pending admin approval. You will receive a notification once your account has been reviewed and approved.</p>
        <p style="margin-top: 20px;"><a href="login.php" class="btn btn-primary">Go to Login Page</a></p>';
    }
} else {
    $error_message = '<p style="color:red;">Invalid verification link. Missing required parameters.</p>';
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>ECommerceCore2 Seller - Email Verification</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    
    <link rel="stylesheet" href="../admin/css/bootstrap.min.css">
    <link rel="stylesheet" href="../admin/css/font-awesome.min.css">
    <link rel="stylesheet" href="../admin/css/AdminLTE.min.css">
    
    <style>
        .verify-box {
            margin: 10% auto;
            width: 450px;
        }
        .verify-logo {
            text-align: center;
            margin-bottom: 25px;
        }
        .verify-logo span {
            color: #444;
            font-size: 28px;
            font-weight: bold;
        }
        .verify-box-body {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        .verify-icon {
            font-size: 60px;
            margin-bottom: 20px;
        }
        .verify-icon.success {
            color: #00a65a;
        }
        .verify-icon.error {
            color: #dd4b39;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 10px 30px;
        }
    </style>
</head>

<body class="hold-transition login-page" style="background: #ecf0f5;">
    <div class="verify-box">
        <div class="verify-logo">
            <span><b>ECommerceCore2</b> Seller</span>
        </div>
        
        <div class="verify-box-body">
            <?php if ($success_message != ''): ?>
                <i class="fa fa-check-circle verify-icon success"></i>
                <h3>Email Verified!</h3>
                <?php echo $success_message; ?>
            <?php else: ?>
                <i class="fa fa-times-circle verify-icon error"></i>
                <h3>Verification Failed</h3>
                <?php echo $error_message; ?>
                <p style="margin-top: 20px;"><a href="register.php">Go back to Registration</a></p>
            <?php endif; ?>
        </div>
    </div>

    <script src="../admin/js/jquery-2.2.4.min.js"></script>
    <script src="../admin/js/bootstrap.min.js"></script>
</body>
</html>
