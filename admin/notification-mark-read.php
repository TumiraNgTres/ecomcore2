<?php
/**
 * Admin Notification Mark Read API
 */
session_start();
include("inc/config.php");
include("inc/NotificationManager.php");

header('Content-Type: application/json');

// Check if admin is logged in
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$adminId = $_SESSION['user']['id'] ?? 1;
$notificationManager = new NotificationManager($pdo);

$action = $_POST['action'] ?? $_GET['action'] ?? 'mark_read';

switch ($action) {
    case 'mark_read':
        $notificationId = isset($_POST['notification_id']) ? (int)$_POST['notification_id'] : 0;
        if ($notificationId > 0) {
            $success = $notificationManager->markAsRead($notificationId, 'admin', $adminId);
            echo json_encode(['success' => $success]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid notification ID']);
        }
        break;
        
    case 'mark_all_read':
        $count = $notificationManager->markAllAsRead('admin', $adminId);
        echo json_encode(['success' => true, 'marked_count' => $count]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
