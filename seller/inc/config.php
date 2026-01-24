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

// Database Username
$dbuser = 'root';

// Database Password
$dbpass = '';

// Defining base url
define("BASE_URL", "http://localhost/ecomcore2/");

// Getting Seller url
define("SELLER_URL", BASE_URL . "seller" . "/");

// Admin email for notifications
define("ADMIN_EMAIL", "admin@yourdomain.com");

// ==========================================
// reCAPTCHA Configuration
// Get your keys from: https://www.google.com/recaptcha/admin
// ==========================================
define('RECAPTCHA_SITE_KEY', 'your-site-key-here');
define('RECAPTCHA_SECRET_KEY', 'your-secret-key-here');
define('RECAPTCHA_ENABLED', false); // Set to true once you have valid keys

// ==========================================
// Two-Factor Authentication (2FA) Settings
// ==========================================
define('TWO_FA_ENABLED', true);         // Enable/disable 2FA for seller
define('TWO_FA_CODE_LENGTH', 6);         // OTP code length
define('TWO_FA_CODE_EXPIRY', 300);        // OTP expiry in seconds (5 minutes)

// SMTP / Mail settings
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('MAIL_FROM', 'noreply@yoursite.com');
define('MAIL_FROM_NAME', 'Your Site Name');

try {
	$pdo = new PDO("mysql:host={$dbhost};dbname={$dbname};charset=utf8mb4", $dbuser, $dbpass);
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch( PDOException $exception ) {
	echo "Connection error :" . $exception->getMessage();
}
