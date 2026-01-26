<?php require_once('header.php'); ?>

<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
?>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
foreach ($result as $row) {
    $banner_registration = $row['banner_registration'];
}
?>

<?php
if (isset($_POST['form1'])) {

    // Verify CSRF token
    $csrf->verifyRequest();
    
    // Verify CAPTCHA first
    $captchaResult = CaptchaVerify::verify();
    if (!$captchaResult['success']) {
        $error_message = $captchaResult['message'];
        $valid = 0;
    } else {
        $valid = 1;

        if(empty($_POST['cust_name'])) {
            $valid = 0;
            $error_message .= LANG_VALUE_123."<br>";
        }

        if(empty($_POST['cust_email'])) {
            $valid = 0;
            $error_message .= LANG_VALUE_131."<br>";
        } else {
            if (filter_var($_POST['cust_email'], FILTER_VALIDATE_EMAIL) === false) {
                $valid = 0;
                $error_message .= LANG_VALUE_134."<br>";
            } else {
                $statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_email=?");
                $statement->execute(array($_POST['cust_email']));
                $total = $statement->rowCount();                            
                if($total) {
                    $valid = 0;
                    $error_message .= LANG_VALUE_147."<br>";
                }
            }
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

        if( empty($_POST['cust_password']) || empty($_POST['cust_re_password']) ) {
            $valid = 0;
            $error_message .= LANG_VALUE_138."<br>";
        }

        if( !empty($_POST['cust_password']) && !empty($_POST['cust_re_password']) ) {
            if($_POST['cust_password'] != $_POST['cust_re_password']) {
                $valid = 0;
                $error_message .= LANG_VALUE_139."<br>";
            }
        }
    }

    if($valid == 1) {

        $token = md5(time());
        $cust_datetime = date('Y-m-d h:i:s');
        $cust_timestamp = time();

        // saving into the database
        $insert_ok = false;
        try {
            $statement = $pdo->prepare("INSERT INTO tbl_customer (
                                        cust_name,
                                        cust_cname,
                                        cust_email,
                                        cust_phone,
                                        cust_country,
                                        cust_address,
                                        cust_city,
                                        cust_state,
                                        cust_zip,
                                        cust_b_name,
                                        cust_b_cname,
                                        cust_b_phone,
                                        cust_b_country,
                                        cust_b_address,
                                        cust_b_city,
                                        cust_b_state,
                                        cust_b_zip,
                                        cust_s_name,
                                        cust_s_cname,
                                        cust_s_phone,
                                        cust_s_country,
                                        cust_s_address,
                                        cust_s_city,
                                        cust_s_state,
                                        cust_s_zip,
                                        cust_password,
                                        cust_token,
                                        cust_datetime,
                                        cust_timestamp,
                                        cust_status
                                    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $statement->execute(array(
                                        strip_tags($_POST['cust_name']),
                                        strip_tags($_POST['cust_cname']),
                                        strip_tags($_POST['cust_email']),
                                        strip_tags($_POST['cust_phone']),
                                        strip_tags($_POST['cust_country']),
                                        strip_tags($_POST['cust_address']),
                                        strip_tags($_POST['cust_city']),
                                        strip_tags($_POST['cust_state']),
                                        strip_tags($_POST['cust_zip']),
                                        '',   // cust_b_name
                                        '',   // cust_b_cname
                                        '',   // cust_b_phone
                                        0,    // cust_b_country (int)
                                        '',   // cust_b_address
                                        '',   // cust_b_city
                                        '',   // cust_b_state
                                        '',   // cust_b_zip
                                        '',   // cust_s_name
                                        '',   // cust_s_cname
                                        '',   // cust_s_phone
                                        0,    // cust_s_country (int)
                                        '',   // cust_s_address
                                        '',   // cust_s_city
                                        '',   // cust_s_state
                                        '',   // cust_s_zip
                                        md5($_POST['cust_password']),
                                        $token,
                                        $cust_datetime,
                                        $cust_timestamp,
                                        0     // cust_status
                                    ));
            $insert_ok = true;
            
            // Notify admin about new customer registration
            try {
                include_once('admin/inc/NotificationManager.php');
                $notificationManager = new NotificationManager($pdo);
                $newCustomerId = $pdo->lastInsertId();
                $notificationManager->notifyAdminNewUser(
                    strip_tags($_POST['cust_name']),
                    $newCustomerId
                );
            } catch (Exception $e) {
                error_log('Notification Error: ' . $e->getMessage());
            }
            
        } catch (PDOException $e) {
            error_log('Registration DB Error: ' . $e->getMessage());
            $error_message .= 'Registration failed due to a server error. Please try again later.<br>';
            $insert_ok = false;
        }
        // Send email for confirmation of the account only if DB insert succeeded
        if ($insert_ok) {
            $to = $_POST['cust_email'];
        $subject = LANG_VALUE_150;
        $verify_link = BASE_URL.'verify.php?email='.$to.'&token='.$token;
        $message = '
'.LANG_VALUE_151.'<br><br>

<a href="'.$verify_link.'">'.$verify_link.'</a>';

        $email_sent = false;
        $email_error = '';

        try {
            $mail = new PHPMailer(true);
            
            // Server settings - use configured SMTP constants from admin/inc/config.php
            $mail->isSMTP();
            $mail->Host       = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = defined('SMTP_USER') ? SMTP_USER : 'your-email@gmail.com';
            $mail->Password   = defined('SMTP_PASS') ? SMTP_PASS : 'your-app-password';
            if(defined('SMTP_SECURE') && SMTP_SECURE === 'ssl'){
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif(defined('SMTP_SECURE') && SMTP_SECURE === 'tls'){
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->SMTPSecure = '';
            }
            $mail->Port       = defined('SMTP_PORT') ? SMTP_PORT : 587;
            $mail->SMTPDebug  = 0; // Disabled debug mode

            // Recipients
            $fromAddress = defined('MAIL_FROM') ? MAIL_FROM : 'noreply@yoursite.com';
            $fromName = defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : 'Your Site Name';
            $mail->setFrom($fromAddress, $fromName);
            $mail->addAddress($to);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $message;
            $mail->AltBody = strip_tags($message);
            
            $mail->send();
            $email_sent = true;
            
        } catch (Exception $e) {
            $email_error = $mail->ErrorInfo;
            error_log("Mailer Error: " . $email_error);
        }

            if ($email_sent) {
            unset($_POST['cust_name']);
            unset($_POST['cust_cname']);
            unset($_POST['cust_email']);
            unset($_POST['cust_phone']);
            unset($_POST['cust_address']);
            unset($_POST['cust_city']);
            unset($_POST['cust_state']);
            unset($_POST['cust_zip']);

            $success_message = 'Registration successful! <strong>Please check your email and click the verification link to activate your account before you can login.</strong>';
        } else {
            unset($_POST['cust_name']);
            unset($_POST['cust_cname']);
            unset($_POST['cust_email']);
            unset($_POST['cust_phone']);
            unset($_POST['cust_address']);
            unset($_POST['cust_city']);
            unset($_POST['cust_state']);
            unset($_POST['cust_zip']);
            
            $success_message = 'Registration successful! Please wait for admin approval to activate your account.';
        }
        }
    }
}
?>

<div class="page-banner" style="background-color:#444;background-image: url(assets/uploads/<?php echo $banner_registration; ?>);">
    <div class="inner">
        <h1><?php echo LANG_VALUE_16; ?></h1>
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
                            <div class="col-md-2"></div>
                            <div class="col-md-8">
                                
                                <?php
                                if($error_message != '') {
                                    echo "<div class='error' style='padding: 10px;background:#f1f1f1;margin-bottom:20px;'>".$error_message."</div>";
                                }
                                if($success_message != '') {
                                    echo "<div class='success' style='padding: 10px;background:#f1f1f1;margin-bottom:20px;'>".$success_message."</div>";
                                }
                                ?>

                                <div class="col-md-6 form-group">
                                    <label for=""><?php echo LANG_VALUE_102; ?> *</label>
                                    <input type="text" class="form-control" name="cust_name" value="<?php if(isset($_POST['cust_name'])){echo $_POST['cust_name'];} ?>">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for=""><?php echo LANG_VALUE_103; ?></label>
                                    <input type="text" class="form-control" name="cust_cname" value="<?php if(isset($_POST['cust_cname'])){echo $_POST['cust_cname'];} ?>">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for=""><?php echo LANG_VALUE_94; ?> *</label>
                                    <input type="email" class="form-control" name="cust_email" value="<?php if(isset($_POST['cust_email'])){echo $_POST['cust_email'];} ?>">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for=""><?php echo LANG_VALUE_104; ?> *</label>
                                    <input type="text" class="form-control" name="cust_phone" value="<?php if(isset($_POST['cust_phone'])){echo $_POST['cust_phone'];} ?>">
                                </div>
                                <div class="col-md-12 form-group">
                                    <label for=""><?php echo LANG_VALUE_105; ?> *</label>
                                    <textarea name="cust_address" class="form-control" cols="30" rows="10" style="height:70px;"><?php if(isset($_POST['cust_address'])){echo $_POST['cust_address'];} ?></textarea>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for=""><?php echo LANG_VALUE_106; ?> *</label>
                                    <select name="cust_country" class="form-control select2">
                                        <option value="">Select country</option>
                                    <?php
                                    $statement = $pdo->prepare("SELECT * FROM tbl_country ORDER BY country_name ASC");
                                    $statement->execute();
                                    $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
                                    foreach ($result as $row) {
                                        ?>
                                        <option value="<?php echo $row['country_id']; ?>"><?php echo $row['country_name']; ?></option>
                                        <?php
                                    }
                                    ?>    
                                    </select>                                    
                                </div>
                                
                                <div class="col-md-6 form-group">
                                    <label for=""><?php echo LANG_VALUE_107; ?> *</label>
                                    <input type="text" class="form-control" name="cust_city" value="<?php if(isset($_POST['cust_city'])){echo $_POST['cust_city'];} ?>">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for=""><?php echo LANG_VALUE_108; ?> *</label>
                                    <input type="text" class="form-control" name="cust_state" value="<?php if(isset($_POST['cust_state'])){echo $_POST['cust_state'];} ?>">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for=""><?php echo LANG_VALUE_109; ?> *</label>
                                    <input type="text" class="form-control" name="cust_zip" value="<?php if(isset($_POST['cust_zip'])){echo $_POST['cust_zip'];} ?>">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for=""><?php echo LANG_VALUE_96; ?> *</label>
                                    <input type="password" class="form-control" name="cust_password">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for=""><?php echo LANG_VALUE_98; ?> *</label>
                                    <input type="password" class="form-control" name="cust_re_password">
                                </div>
                                <div class="col-md-12 form-group">
                                    <?php echo CaptchaVerify::getWidget(); ?>
                                </div>
                                <div class="col-md-6 form-group" style="margin-top: 15px;">
                                    <label for=""></label>
                                    <input type="submit" class="btn btn-danger" value="<?php echo LANG_VALUE_15; ?>" name="form1">
                                    <a href="login.php" class="btn btn-default">Already have an account? Login</a>
                                </div>
                            </div>
                        </div>                        
                    </form>
                </div>                
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>