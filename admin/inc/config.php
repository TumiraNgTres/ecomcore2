<?php
// Error Reporting Turn On
ini_set('error_reporting', E_ALL);

// Setting up the time zone
date_default_timezone_set('Asia/Manila');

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
// Or your actual domain: "https://yourdomain.com/"

// Getting Admin url
define("ADMIN_URL", BASE_URL . "admin" . "/");

// Admin email for notifications
define("ADMIN_EMAIL", "admin@yourdomain.com");

// SMTP / Mail settings - update these with your SMTP provider credentials
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SMTP_PORT', 587);
// valid values: 'tls', 'ssl', or '' (empty string for no encryption)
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