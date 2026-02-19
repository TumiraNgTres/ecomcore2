<?php
session_start();
include('../admin/inc/config.php');
include('../admin/inc/functions.php');

// Check if seller is logged in
if(!isset($_SESSION['seller'])) {
    header('location: login.php');
    exit;
}

// Check if voucher ID is provided
if(!isset($_GET['id'])) {
    header('location: vouchers.php');
    exit;
}

$voucher_id = intval($_GET['id']);
$seller_id = $_SESSION['seller']['seller_id'];

// Verify voucher belongs to this seller
$stmt = $pdo->prepare("SELECT voucher_id, voucher_code, used_count FROM tbl_vouchers WHERE voucher_id = ? AND seller_id = ?");
$stmt->execute([$voucher_id, $seller_id]);
$voucher = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$voucher) {
    $_SESSION['voucher_error'] = 'Voucher not found or you do not have permission to delete it.';
    header('location: vouchers.php');
    exit;
}

// Delete the voucher
// First delete related customer claims
$stmt = $pdo->prepare("DELETE FROM tbl_customer_vouchers WHERE voucher_id = ?");
$stmt->execute([$voucher_id]);

// Then delete the voucher
$stmt = $pdo->prepare("DELETE FROM tbl_vouchers WHERE voucher_id = ? AND seller_id = ?");
$stmt->execute([$voucher_id, $seller_id]);

$_SESSION['voucher_success'] = 'Voucher "' . htmlspecialchars($voucher['voucher_code']) . '" has been deleted successfully.';
header('location: vouchers.php');
exit;
