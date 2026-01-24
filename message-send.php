<?php
session_start();
require_once('admin/inc/config.php');
require_once('admin/inc/MessageManager.php');
require_once('admin/inc/AIChatbotManager.php');
require_once('admin/inc/NotificationManager.php');
require_once('admin/inc/MessageRateLimiter.php');
require_once('admin/inc/CSRF_Protect.php');

header('Content-Type: application/json');

if(!isset($_SESSION['customer'])) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$csrf = new CSRF_Protect();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

$conversationId = isset($_POST['conversation_id']) ? (int)$_POST['conversation_id'] : 0;
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if (!$conversationId || !$message) {
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    exit;
}

// Validate message length
if (strlen($message) > 5000) {
    echo json_encode(['success' => false, 'error' => 'Message too long (max 5000 characters)']);
    exit;
}

$customerId = $_SESSION['customer']['cust_id'];

// Check rate limit
$rateLimiter = new MessageRateLimiter($pdo);
$rateCheck = $rateLimiter->canSendMessage($customerId, 'customer');
if (!$rateCheck['allowed']) {
    echo json_encode(['success' => false, 'error' => $rateCheck['reason']]);
    exit;
}

$messageManager = new MessageManager($pdo);
$aiChatbot = new AIChatbotManager($pdo);
$messageManager->setAIChatbot($aiChatbot);
$aiChatbot->setMessageManager($messageManager);

// Verify access
if (!$messageManager->hasAccess($conversationId, $customerId, 'customer')) {
    echo json_encode(['success' => false, 'error' => 'Access denied']);
    exit;
}

// Send message
$messageId = $messageManager->sendMessage($conversationId, 'customer', $customerId, $message);

if ($messageId) {
    // Send notification to seller
    $conversation = $messageManager->getConversationDetails($conversationId);
    if ($conversation && $conversation['seller_id']) {
        $notificationManager = new NotificationManager($pdo);
        $customerName = $_SESSION['customer']['cust_name'];
        $notificationManager->notifyNewMessage('seller', $conversation['seller_id'], $customerName, $conversationId);
    }
    
    echo json_encode([
        'success' => true,
        'message_id' => $messageId
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to send message']);
}
