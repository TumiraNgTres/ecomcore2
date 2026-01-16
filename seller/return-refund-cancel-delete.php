<?php
ob_start();
session_start();
include("inc/config.php");

// Check if the seller is logged in or not
if(!isset($_SESSION['seller'])) {
    header('location: login.php');
    exit;
}

$seller_id = $_SESSION['seller']['seller_id'];

if(!isset($_GET['id'])) {
    header('location: return-refund-cancel.php');
    exit;
}

$request_id = $_GET['id'];

// Verify this request belongs to the seller
$statement = $pdo->prepare("SELECT * FROM tbl_return_refund_cancel WHERE request_id = ? AND seller_id = ?");
$statement->execute(array($request_id, $seller_id));
$request = $statement->fetch(PDO::FETCH_ASSOC);

if(!$request) {
    header('location: return-refund-cancel.php');
    exit;
}

// Delete evidence files
if($request['evidence']) {
    $evidence_files = json_decode($request['evidence'], true);
    if(is_array($evidence_files)) {
        foreach($evidence_files as $file) {
            $file_path = '../assets/uploads/' . $file;
            if(file_exists($file_path)) {
                unlink($file_path);
            }
        }
    }
}

// Delete the request
$statement = $pdo->prepare("DELETE FROM tbl_return_refund_cancel WHERE request_id = ? AND seller_id = ?");
$statement->execute(array($request_id, $seller_id));

header('location: return-refund-cancel.php');
exit;
?>

