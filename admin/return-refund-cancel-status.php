<?php
/**
 * Admin Return/Refund/Cancel Status Update
 * 
 * Quick status update endpoint for return/refund/cancel requests.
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

// Get parameters
$request_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$new_status = isset($_GET['status']) ? trim($_GET['status']) : '';

if(!$request_id || !$new_status) {
    header('location: return-refund-cancel.php');
    exit;
}

// Initialize manager
$manager = new ReturnRefundCancelManager($pdo);

// Validate status
$validStatuses = $manager->getRequestStatuses();
if(!in_array($new_status, $validStatuses)) {
    header('location: return-refund-cancel.php');
    exit;
}

// Verify request exists
$request = $manager->getRequestById($request_id);
if(!$request) {
    header('location: return-refund-cancel.php');
    exit;
}

// Update status with admin note
$adminNote = "Status changed to '$new_status' by admin";
$manager->updateStatus($request_id, $new_status, $adminNote);

header('location: return-refund-cancel.php');
exit;
