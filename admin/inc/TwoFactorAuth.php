<?php
/**
 * Two-Factor Authentication (2FA) Helper Class
 * Handles OTP generation, email delivery, and verification
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class TwoFactorAuth {
    private $pdo;
    private $codeLength;
    private $codeExpiry;
    
    /**
     * Constructor
     * @param PDO $pdo Database connection
     */
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->codeLength = defined('TWO_FA_CODE_LENGTH') ? TWO_FA_CODE_LENGTH : 6;
        $this->codeExpiry = defined('TWO_FA_CODE_EXPIRY') ? TWO_FA_CODE_EXPIRY : 300;
    }
    
    /**
     * Generate a random OTP code
     * @return string The generated OTP code
     */
    public function generateCode() {
        $min = pow(10, $this->codeLength - 1);
        $max = pow(10, $this->codeLength) - 1;
        return strval(random_int($min, $max));
    }
    
    /**
     * Store OTP in session for verification
     * @param string $code The OTP code
     * @param array $userData User data to store temporarily
     * @param string $userType Type of user (admin, seller, customer)
     */
    public function storeOTP($code, $userData, $userType = 'admin') {
        $_SESSION['otp_code'] = password_hash($code, PASSWORD_DEFAULT);
        $_SESSION['otp_expiry'] = time() + $this->codeExpiry;
        $_SESSION['otp_user'] = $userData;
        $_SESSION['otp_user_type'] = $userType;
        $_SESSION['otp_attempts'] = 0;
    }
    
    /**
     * Verify OTP code
     * @param string $inputCode The code entered by user
     * @return array ['valid' => bool, 'message' => string, 'userData' => array|null]
     */
    public function verifyOTP($inputCode) {
        // Check if OTP session exists
        if (!isset($_SESSION['otp_code']) || !isset($_SESSION['otp_expiry'])) {
            return [
                'valid' => false,
                'message' => 'No verification code found. Please login again.',
                'userData' => null
            ];
        }
        
        // Check expiry
        if (time() > $_SESSION['otp_expiry']) {
            $this->clearOTP();
            return [
                'valid' => false,
                'message' => 'Verification code has expired. Please login again.',
                'userData' => null
            ];
        }
        
        // Check attempts (max 5)
        $_SESSION['otp_attempts'] = isset($_SESSION['otp_attempts']) ? $_SESSION['otp_attempts'] + 1 : 1;
        if ($_SESSION['otp_attempts'] > 5) {
            $this->clearOTP();
            return [
                'valid' => false,
                'message' => 'Too many failed attempts. Please login again.',
                'userData' => null
            ];
        }
        
        // Verify code
        if (password_verify($inputCode, $_SESSION['otp_code'])) {
            $userData = $_SESSION['otp_user'];
            $userType = $_SESSION['otp_user_type'];
            $this->clearOTP();
            return [
                'valid' => true,
                'message' => 'Verification successful.',
                'userData' => $userData,
                'userType' => $userType
            ];
        }
        
        return [
            'valid' => false,
            'message' => 'Invalid verification code. Attempts remaining: ' . (5 - $_SESSION['otp_attempts']),
            'userData' => null
        ];
    }
    
    /**
     * Clear OTP session data
     */
    public function clearOTP() {
        unset($_SESSION['otp_code']);
        unset($_SESSION['otp_expiry']);
        unset($_SESSION['otp_user']);
        unset($_SESSION['otp_user_type']);
        unset($_SESSION['otp_attempts']);
    }
    
    /**
     * Send OTP via email
     * @param string $email Recipient email
     * @param string $code The OTP code
     * @param string $userName User's name for personalization
     * @return array ['success' => bool, 'message' => string]
     */
    public function sendOTPEmail($email, $code, $userName = 'User') {
        // Try multiple paths for vendor autoload (works from admin, seller, or root)
        $autoloadPaths = [
            dirname(__DIR__, 2) . '/vendor/autoload.php',  // From admin/inc
            dirname(__DIR__, 3) . '/vendor/autoload.php',  // If deeper
            __DIR__ . '/../../vendor/autoload.php',        // Alternative path
        ];
        
        $autoloadLoaded = false;
        foreach ($autoloadPaths as $path) {
            if (file_exists($path)) {
                require_once $path;
                $autoloadLoaded = true;
                break;
            }
        }
        
        if (!$autoloadLoaded) {
            error_log("2FA Email Error: Could not find vendor/autoload.php");
            return [
                'success' => false,
                'message' => 'Email system not properly configured.'
            ];
        }
        
        try {
            $mail = new PHPMailer(true);
            
            // Server settings
            $mail->isSMTP();
            $mail->Host       = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = defined('SMTP_USER') ? SMTP_USER : '';
            $mail->Password   = defined('SMTP_PASS') ? SMTP_PASS : '';
            
            if (defined('SMTP_SECURE') && SMTP_SECURE === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif (defined('SMTP_SECURE') && SMTP_SECURE === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            }
            
            $mail->Port = defined('SMTP_PORT') ? SMTP_PORT : 587;
            $mail->SMTPDebug = 0;
            
            // Recipients
            $fromAddress = defined('MAIL_FROM') ? MAIL_FROM : 'noreply@yoursite.com';
            $fromName = defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : 'ECommerceCore2';
            $mail->setFrom($fromAddress, $fromName);
            $mail->addAddress($email);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Your Login Verification Code';
            $mail->Body = $this->getEmailTemplate($code, $userName);
            $mail->AltBody = "Hello {$userName},\n\nYour verification code is: {$code}\n\nThis code will expire in " . ($this->codeExpiry / 60) . " minutes.\n\nIf you did not request this code, please ignore this email.";
            
            $mail->send();
            
            return [
                'success' => true,
                'message' => 'Verification code sent to your email.'
            ];
            
        } catch (Exception $e) {
            error_log("2FA Email Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to send verification code. Please try again.'
            ];
        }
    }
    
    /**
     * Get HTML email template for OTP
     * @param string $code The OTP code
     * @param string $userName User's name
     * @return string HTML email content
     */
    private function getEmailTemplate($code, $userName) {
        $expiryMinutes = $this->codeExpiry / 60;
        
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
                .code-box { background: #fff; border: 2px dashed #667eea; padding: 20px; text-align: center; margin: 20px 0; border-radius: 8px; }
                .code { font-size: 32px; font-weight: bold; letter-spacing: 8px; color: #667eea; }
                .warning { background: #fff3cd; border: 1px solid #ffc107; padding: 15px; border-radius: 5px; margin-top: 20px; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>🔐 Login Verification</h1>
                </div>
                <div class="content">
                    <p>Hello <strong>' . htmlspecialchars($userName) . '</strong>,</p>
                    <p>You are attempting to log in to your account. Please use the verification code below to complete your login:</p>
                    
                    <div class="code-box">
                        <div class="code">' . htmlspecialchars($code) . '</div>
                    </div>
                    
                    <p><strong>⏰ This code will expire in ' . $expiryMinutes . ' minutes.</strong></p>
                    
                    <div class="warning">
                        <strong>⚠️ Security Notice:</strong> If you did not attempt to log in, please ignore this email and consider changing your password.
                    </div>
                </div>
                <div class="footer">
                    <p>This is an automated message from ECommerceCore2. Please do not reply.</p>
                </div>
            </div>
        </body>
        </html>';
    }
    
    /**
     * Check if 2FA is enabled
     * @return bool
     */
    public static function isEnabled() {
        return defined('TWO_FA_ENABLED') && TWO_FA_ENABLED === true;
    }
    
    /**
     * Check if there's a pending OTP verification
     * @return bool
     */
    public function hasPendingOTP() {
        return isset($_SESSION['otp_code']) && isset($_SESSION['otp_expiry']) && time() <= $_SESSION['otp_expiry'];
    }
    
    /**
     * Get remaining time for OTP in seconds
     * @return int
     */
    public function getRemainingTime() {
        if (!isset($_SESSION['otp_expiry'])) {
            return 0;
        }
        $remaining = $_SESSION['otp_expiry'] - time();
        return max(0, $remaining);
    }
}
?>
