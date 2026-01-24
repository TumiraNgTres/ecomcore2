<?php
session_start();
require_once('../admin/inc/config.php');
require_once('../admin/inc/MessageManager.php');

header('Content-Type: application/json');

if(!isset($_SESSION['seller'])) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$conversationId = isset($_GET['conversation_id']) ? (int)$_GET['conversation_id'] : 0;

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

// Get latest message ID from session
$lastMessageId = isset($_SESSION['last_message_id_' . $conversationId]) ? (int)$_SESSION['last_message_id_' . $conversationId] : 0;

// Get latest messages
$stmt = $pdo->prepare("
    SELECT message_id FROM tbl_messages
    WHERE conversation_id = ?
    ORDER BY created_at DESC
    LIMIT 1
");
$stmt->execute([$conversationId]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

$currentLatestId = $result ? (int)$result['message_id'] : 0;
$newMessages = $currentLatestId > $lastMessageId ? ($currentLatestId - $lastMessageId) : 0;

$_SESSION['last_message_id_' . $conversationId] = $currentLatestId;

echo json_encode([
    'success' => true,
    'new_messages' => $newMessages,
    'latest_message_id' => $currentLatestId
]);
