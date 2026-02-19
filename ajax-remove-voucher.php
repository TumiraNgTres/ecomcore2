<?php
/**
 * AJAX handler for removing applied voucher from checkout
 */
session_start();

header('Content-Type: application/json');

// Simply remove the applied voucher from session
if(isset($_SESSION['applied_voucher'])) {
    unset($_SESSION['applied_voucher']);
}

echo json_encode(['success' => true]);
