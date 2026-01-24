<?php
session_start();
require_once('../admin/inc/config.php');
require_once('../admin/inc/MessageManager.php');

header('Content-Type: application/json');

if(!isset($_SESSION['seller'])) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$conversationId = isset($_POST['conversation_id']) ? (int)$_POST['conversation_id'] : 0;

if (!$conversationId) {
    echo json_encode(['success' => false, 'error' => 'Invalid conversation']);
    exit;
}

$messageManager = new MessageManager($pdo);
$sellerId = $_SESSION['seller']['seller_id'];

// Verify access
if (!$messageManager->hasAccess($conversationId, $sellerId, 'seller')) {
    echo json_encode(['success' => false, 'error' => 'Access denied']);
    exit;
}

// Get current AI status
$conversation = $messageManager->getConversationDetails($conversationId);
$currentStatus = $conversation['ai_enabled'];

// Toggle AI status
try {
    $stmt = $pdo->prepare("UPDATE tbl_conversations SET ai_enabled = ? WHERE conversation_id = ?");
    $newStatus = $currentStatus ? 0 : 1;
    $stmt->execute([$newStatus, $conversationId]);
    
    // Add system message
    $systemMessage = $newStatus ? "AI chatbot has been enabled for this conversation." : "AI chatbot has been disabled. A human will handle this conversation.";
    $stmt = $pdo->prepare("
        INSERT INTO tbl_messages (conversation_id, sender_type, message_content, is_ai_generated)
        VALUES (?, 'ai_bot', ?, 0)
    ");
    $stmt->execute([$conversationId, $systemMessage]);
    
    echo json_encode(['success' => true, 'enabled' => $newStatus]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
