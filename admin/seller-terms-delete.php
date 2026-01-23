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

// Cannot delete published terms
if($term['is_published'] == 1) {
    $_SESSION['error_message'] = 'Cannot delete published terms. Please unpublish it first.';
    header('location: seller-terms.php');
    exit;
}

// Delete the term
$statement = $pdo->prepare("DELETE FROM tbl_seller_terms WHERE terms_id = ?");
$statement->execute(array($termsId));

$_SESSION['success_message'] = 'Draft version ' . $term['version_number'] . ' has been deleted successfully.';
header('location: seller-terms.php');
exit;
?>
