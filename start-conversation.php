<?php
/**
 * Start Conversation Handler
 * Creates or finds an existing conversation between customer and seller
 * Redirects to the messages page with the conversation open
 */
session_start();
require_once('admin/inc/config.php');
require_once('admin/inc/MessageManager.php');
require_once('seller/inc/seller-customer-helper.php');

// Debug mode - show what's happening
$debug = isset($_GET['debug']);

// Check if customer is logged in
if (!isset($_SESSION['customer'])) {
    header('Location: login.php');
    exit;
}

$customerId = $_SESSION['customer']['cust_id'];
$sellerId = isset($_GET['seller_id']) ? (int)$_GET['seller_id'] : 0;
$productId = isset($_GET['product_id']) ? (int)$_GET['product_id'] : null;
$orderId = isset($_GET['order_id']) ? $_GET['order_id'] : null;

if ($debug) {
    echo "<h2>Debug Info</h2>";
    echo "<p>Customer ID: $customerId</p>";
    echo "<p>Seller ID: $sellerId</p>";
    echo "<p>Product ID: $productId</p>";
}

if (!$sellerId) {
    if ($debug) echo "<p style='color:red'>No seller ID provided!</p>";
    header('Location: index.php');
    exit;
}

// Check if customer is trying to chat with their own shop
if (isCustomerLinkedToSeller($pdo, $customerId, $sellerId)) {
    if ($debug) echo "<p style='color:red'>Cannot chat with your own shop!</p>";
    echo "<script>alert('You cannot chat with your own shop.'); window.history.back();</script>";
    exit;
}

// Verify seller exists
$stmt = $pdo->prepare("SELECT seller_id, seller_name FROM tbl_seller WHERE seller_id = ?");
$stmt->execute([$sellerId]);
$seller = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$seller) {
    if ($debug) echo "<p style='color:red'>Seller not found!</p>";
    header('Location: index.php');
    exit;
}

if ($debug) echo "<p style='color:green'>Seller found: {$seller['seller_name']}</p>";

// Get product name if product_id provided
$productName = null;
if ($productId) {
    $stmt = $pdo->prepare("SELECT p_name FROM tbl_product WHERE p_id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($product) {
        $productName = $product['p_name'];
        if ($debug) echo "<p style='color:green'>Product: {$productName}</p>";
    }
}

// Create or get existing conversation
$messageManager = new MessageManager($pdo);

try {
    // Try to find existing active conversation
    $stmt = $pdo->prepare("
        SELECT conversation_id FROM tbl_conversations
        WHERE customer_id = ? AND seller_id = ? AND status = 'active'
        ORDER BY last_message_at DESC
        LIMIT 1
    ");
    $stmt->execute([$customerId, $sellerId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result) {
        $conversationId = $result['conversation_id'];
        if ($debug) echo "<p style='color:blue'>Found existing conversation ID: $conversationId</p>";
    } else {
        // Create new conversation
        $subject = $productName ? "Inquiry about: " . $productName : 
                   ($orderId ? "Order #" . $orderId : "General Inquiry");
        
        if ($debug) echo "<p>Creating new conversation with subject: $subject</p>";
        
        $conversationId = $messageManager->createConversation(
            $customerId, 
            $sellerId, 
            $subject, 
            $orderId
        );
        
        if ($debug) echo "<p style='color:green'>Created conversation ID: $conversationId</p>";
    }
    
    if ($conversationId) {
        if ($debug) {
            echo "<p><a href='messages.php?conversation_id=$conversationId'>Go to Messages</a></p>";
            echo "<p><a href='debug-messaging.php'>View Debug Page</a></p>";
            exit;
        }
        header("Location: messages.php?conversation_id=" . $conversationId);
        exit;
    } else {
        // Error creating conversation
        echo "<h2>Error</h2><p>Could not create conversation. Please <a href='messages.php'>go to messages</a> and try again.</p>";
        echo "<p><a href='setup-messaging.php'>Run Database Setup</a></p>";
    }
    
} catch (PDOException $e) {
    error_log("Start conversation error: " . $e->getMessage());
    echo "<h2>Error</h2>";
    echo "<p>A database error occurred: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Please ensure the messaging system is properly set up. <a href='setup-messaging.php'>Run Setup</a></p>";
}
