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

// Unpublish the term
$statement = $pdo->prepare("UPDATE tbl_seller_terms SET is_published = 0, published_at = NULL WHERE terms_id = ?");
$statement->execute(array($termsId));

$_SESSION['success_message'] = 'Terms version has been unpublished successfully.';
header('location: seller-terms.php');
exit;
?>
