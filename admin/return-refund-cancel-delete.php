<?php
/**
 * Admin Return/Refund/Cancel Delete
 * 
 * Delete endpoint for return/refund/cancel requests with evidence cleanup.
 */
ob_start();
session_start();
include("inc/config.php");
include("inc/CSRF_Protect.php");
include("inc/ReturnRefundCancelManager.php");

$csrf = new CSRF_Protect();

// Check if admin is logged in
if(!isset($_SESSION['admin'])) {
    header('location: login.php');
    exit;
}

// Get request ID - support both GET (with confirmation modal) and POST
$request_id = null;
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf->verifyRequest();
    $request_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
} else {
    $request_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
}

if(!$request_id) {
    header('location: return-refund-cancel.php');
    exit;
}

// Initialize manager
$manager = new ReturnRefundCancelManager($pdo);

// Verify request exists
$request = $manager->getRequestById($request_id);
if(!$request) {
    header('location: return-refund-cancel.php');
    exit;
}

// Delete with evidence cleanup
$uploadDir = '../assets/uploads/';
$manager->deleteRequest($request_id, $uploadDir);

header('location: return-refund-cancel.php');
exit;
