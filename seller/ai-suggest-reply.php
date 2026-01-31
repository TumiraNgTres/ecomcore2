<?php
/**
 * AI Smart Reply - Generate Suggestion Endpoint
 * Returns an AI-generated reply suggestion for the seller to review/edit/send
 */
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Debug logging
error_log("AI Suggest Debug: Session ID: " . session_id());
error_log("AI Suggest Debug: Session Data: " . print_r($_SESSION, true));
error_log("AI Suggest Debug: Cookies: " . print_r($_COOKIE, true));

require_once('inc/config.php');
require_once('../admin/inc/AIChatbotManager.php');
require_once('../admin/inc/MessageManager.php');

header('Content-Type: application/json');

// TEMPORARY DEBUG: Output session info
$debug_info = [
    'session_id' => session_id(),
    'session_status' => session_status(),
    'has_seller_session' => isset($_SESSION['seller']),
    'session_keys' => array_keys($_SESSION ?? []),
    'cookie_names' => array_keys($_COOKIE ?? [])
];

// Check seller authentication (session already started in config.php)
if (!isset($_SESSION['seller'])) {
    echo json_encode([
        'success' => false, 
        'error' => 'Not authenticated',
        'debug' => $debug_info
    ]);
    exit;
}

$seller_id = $_SESSION['seller']['seller_id'];

// Validate request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

// Get conversation ID from request
$conversation_id = isset($_POST['conversation_id']) ? (int)$_POST['conversation_id'] : 0;

if (!$conversation_id) {
    echo json_encode(['success' => false, 'error' => 'Missing conversation ID']);
    exit;
}

// Verify this conversation belongs to this seller
$stmt = $pdo->prepare("SELECT * FROM tbl_conversations WHERE conversation_id = ? AND seller_id = ?");
$stmt->execute([$conversation_id, $seller_id]);
$conversation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$conversation) {
    echo json_encode(['success' => false, 'error' => 'Conversation not found']);
    exit;
}


try {
    $messageManager = new MessageManager($pdo);
    $aiManager = new AIChatbotManager($pdo, $messageManager);
    
    // IMPORTANT: Link the managers together (this was missing!)
    $messageManager->setAIChatbot($aiManager);
    $aiManager->setMessageManager($messageManager);
    
    $result = $aiManager->generateSuggestion($conversation_id);
    
    echo json_encode($result);
    
} catch (Exception $e) {
    error_log("AI suggestion endpoint error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Failed to generate suggestion: ' . $e->getMessage()]);
}

