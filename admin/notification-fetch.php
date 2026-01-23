<?php
/**
 * Admin Notification Fetch API
 * Returns notifications for the logged-in admin user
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

$action = $_GET['action'] ?? 'fetch';

switch ($action) {
    case 'fetch':
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
        $notifications = $notificationManager->getNotifications('admin', $adminId, $limit, $offset);
        $unreadCount = $notificationManager->getUnreadCount('admin', $adminId);
        
        // Format notifications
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
        $unreadCount = $notificationManager->getUnreadCount('admin', $adminId);
        echo json_encode([
            'success' => true,
            'unread_count' => $unreadCount
        ]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
