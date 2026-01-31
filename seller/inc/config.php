<?php
// Error Reporting Turn On
ini_set('error_reporting', E_ALL);

// Setting up the time zone
date_default_timezone_set('Asia/Manila');

// ==========================================
// Security Headers
// ==========================================
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Permissions-Policy: geolocation=(), camera=(), microphone=()");

// Host Name
$dbhost = 'localhost';

// Database Name
$dbname = 'ecommerceweb';
// $dbname = 'core2_ecommerce';

// Database Username
$dbuser = 'root';
// $dbuser = 'core2_corelum1';

// Database Password
$dbpass = '';
// $dbpass = '@@sB!cj4rBGoAghI';

// Defining base url
define("BASE_URL", "http://localhost/ecomcore2/");
// Or your actual domain: "https://core2.lumino-ph.com/");

// Getting Seller url
define("SELLER_URL", BASE_URL . "seller" . "/");

// Admin email for notifications
define("ADMIN_EMAIL", "[EMAIL_ADDRESS]");

// ==========================================
// reCAPTCHA Configuration
// Get your keys from: https://www.google.com/recaptcha/admin
// ==========================================
define('RECAPTCHA_SITE_KEY', '6Ld-3VYsAAAAAKnaLnFixpFPjVWDQKOnxniqG2NU');
define('RECAPTCHA_SECRET_KEY', '6Ld-3VYsAAAAAFykTifQR8ogfTBNsq_94AwxjT0R');
define('RECAPTCHA_ENABLED', false); // Set to true once you have valid keys

// ==========================================
// Two-Factor Authentication (2FA) Settings
// ==========================================
define('TWO_FA_ENABLED', false);         // Enable/disable 2FA for seller
define('TWO_FA_CODE_LENGTH', 6);         // OTP code length
define('TWO_FA_CODE_EXPIRY', 300);        // OTP expiry in seconds (5 minutes)

// SMTP / Mail settings - update these with your SMTP provider credentials
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'yabaigaming@gmail.com');
define('SMTP_PASS', 'rnee zwsb eplg sjwd');
define('SMTP_PORT', 587);
// valid values: 'tls', 'ssl', or '' (empty string for no encryption)
define('SMTP_SECURE', 'tls');
define('MAIL_FROM', 'yabaigaming@gmail.com');
define('MAIL_FROM_NAME', 'ECommerceCore2');

try {
	$pdo = new PDO("mysql:host={$dbhost};dbname={$dbname};charset=utf8mb4", $dbuser, $dbpass);
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch( PDOException $exception ) {
	echo "Connection error :" . $exception->getMessage();
}
