<?php
/**
 * Messaging Integration Helper
 * Provides easy integration of messaging into existing pages
 */

class MessagingIntegration {
    private $pdo;
    private $messageManager;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        require_once('admin/inc/MessageManager.php');
        $this->messageManager = new MessageManager($pdo);
    }
    
    /**
     * Generate "Contact Seller" button for product pages
     */
    public function getContactSellerButton($sellerId, $sellerName, $productId = null, $productName = null) {
        if (!isset($_SESSION['customer'])) {
            return '<a href="login.php" class="btn btn-info"><i class="fa fa-envelope"></i> Login to Message Seller</a>';
        }
        
        $customerId = $_SESSION['customer']['cust_id'];
        
        // Check if conversation exists
        $conversationId = $this->getOrCreateConversation($customerId, $sellerId, $productId, $productName);
        
        return '
        <a href="messages.php?conversation_id=' . $conversationId . '" class="btn btn-primary" style="margin-top: 10px;">
            <i class="fa fa-envelope"></i> Contact Seller
        </a>';
    }
    
    /**
     * Generate "Contact Seller About Order" button
     */
    public function getOrderContactButton($sellerId, $sellerName, $orderId, $paymentId) {
        if (!isset($_SESSION['customer'])) {
            return '';
        }
        
        $customerId = $_SESSION['customer']['cust_id'];
        
        // Check if conversation exists
        $conversationId = $this->getOrCreateConversation($customerId, $sellerId, null, null, $paymentId);
        
        return '
        <a href="messages.php?conversation_id=' . $conversationId . '" class="btn btn-sm btn-info">
            <i class="fa fa-envelope"></i> Contact Seller
        </a>';
    }
    
    /**
     * Get or create conversation
     */
    private function getOrCreateConversation($customerId, $sellerId, $productId = null, $productName = null, $orderRef = null) {
        // Try to find existing conversation
        $stmt = $this->pdo->prepare("
            SELECT conversation_id FROM tbl_conversations
            WHERE customer_id = ? AND seller_id = ? AND status = 'active'
            ORDER BY last_message_at DESC
            LIMIT 1
        ");
        $stmt->execute([$customerId, $sellerId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            return $result['conversation_id'];
        }
        
        // Create new conversation
        $subject = $productName ? "Inquiry about: " . $productName : 
                   ($orderRef ? "Order #" . $orderRef : "General Inquiry");
        
        return $this->messageManager->createConversation($customerId, $sellerId, $subject, $orderRef);
    }
    
    /**
     * Get conversation count for customer
     */
    public function getConversationCount($customerId) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as count FROM tbl_conversations
            WHERE customer_id = ? AND status = 'active'
        ");
        $stmt->execute([$customerId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['count'];
    }
}
