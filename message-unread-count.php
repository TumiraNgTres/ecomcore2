<?php
session_start();
require_once('admin/inc/config.php');
require_once('admin/inc/MessageManager.php');

header('Content-Type: application/json');

if(!isset($_SESSION['customer'])) {
    echo json_encode(['count' => 0]);
    exit;
}

$messageManager = new MessageManager($pdo);
$customerId = $_SESSION['customer']['cust_id'];

$unreadCount = $messageManager->getUnreadCount('customer', $customerId);

echo json_encode(['count' => $unreadCount]);
