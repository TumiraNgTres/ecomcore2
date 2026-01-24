<?php
session_start();
require_once('../admin/inc/config.php');
require_once('../admin/inc/MessageManager.php');

header('Content-Type: application/json');

if(!isset($_SESSION['seller'])) {
    echo json_encode(['count' => 0]);
    exit;
}

$messageManager = new MessageManager($pdo);
$sellerId = $_SESSION['seller']['seller_id'];

$unreadCount = $messageManager->getUnreadCount('seller', $sellerId);

echo json_encode(['count' => $unreadCount]);
