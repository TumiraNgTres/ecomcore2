<?php 
session_start();
require_once('inc/config.php');

if(!isset($_SESSION['admin'])) {
    header('location: login.php');
    exit;
}

if(!isset($_GET['id'])) {
    header('location: seller-terms.php');
    exit;
}

$termsId = $_GET['id'];

// Fetch term
$statement = $pdo->prepare("SELECT * FROM tbl_seller_terms WHERE terms_id = ?");
$statement->execute(array($termsId));
$term = $statement->fetch(PDO::FETCH_ASSOC);

if(!$term) {
    $_SESSION['error_message'] = 'Terms version not found.';
    header('location: seller-terms.php');
    exit;
}

// Cannot publish an already published term (shouldn't happen but just in case)
if($term['is_published'] == 1) {
    $_SESSION['error_message'] = 'This version is already published.';
    header('location: seller-terms.php');
    exit;
}

// Unpublish all other versions
$statement = $pdo->prepare("UPDATE tbl_seller_terms SET is_published = 0, published_at = NULL WHERE is_published = 1");
$statement->execute();

// Publish this version
$statement = $pdo->prepare("UPDATE tbl_seller_terms SET is_published = 1, published_at = NOW() WHERE terms_id = ?");
$statement->execute(array($termsId));

$_SESSION['success_message'] = 'Terms version ' . $term['version_number'] . ' has been published successfully.';
header('location: seller-terms.php');
exit;
?>
