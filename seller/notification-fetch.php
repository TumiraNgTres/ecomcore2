<?php
/**
 * Seller Notification Fetch API
 */
session_start();
include("inc/config.php");
include("../admin/inc/NotificationManager.php");

header('Content-Type: application/json');

// Check if seller is logged in
if (!isset($_SESSION['seller'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$sellerId = $_SESSION['seller']['seller_id'];
$notificationManager = new NotificationManager($pdo);

$action = $_GET['action'] ?? 'fetch';

switch ($action) {
    case 'fetch':
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
        $notifications = $notificationManager->getNotifications('seller', $sellerId, $limit, $offset);
        $unreadCount = $notificationManager->getUnreadCount('seller', $sellerId);
        
        $formattedNotifications = array_map(function($notif) {
            return [
                'id' => $notif['notification_id'],
                'type' => $notif['type'],
                'title' => htmlspecialchars($notif['title']),
                'message' => htmlspecialchars($notif['message']),
                'link' => $notif['link'],
                'is_read' => (bool)$notif['is_read'],
                'time_ago' => NotificationManager::timeAgo($notif['created_at']),
                'icon' => NotificationManager::getIcon($notif['type']),
                'created_at' => $notif['created_at']
            ];
        }, $notifications);
        
        echo json_encode([
            'success' => true,
            'notifications' => $formattedNotifications,
            'unread_count' => $unreadCount
        ]);
        break;
        
    case 'count':
        $unreadCount = $notificationManager->getUnreadCount('seller', $sellerId);
        echo json_encode([
            'success' => true,
            'unread_count' => $unreadCount
        ]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
