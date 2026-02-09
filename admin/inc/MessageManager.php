<?php
/**
 * MessageManager - Handles all messaging operations
 * 
 * Manages conversations and messages between customers and sellers
 * Integrates with AI chatbot when enabled
 */
class MessageManager {
    private $pdo;
    private $aiChatbot;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Set AI Chatbot Manager instance
     */
    public function setAIChatbot($aiChatbot) {
        $this->aiChatbot = $aiChatbot;
    }
    
    /**
     * Create a new conversation
     */
    public function createConversation($customerId, $sellerId, $subject = null, $orderReference = null, $aiEnabled = true) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO tbl_conversations 
                (customer_id, seller_id, subject, order_reference, ai_enabled, status)
                VALUES (?, ?, ?, ?, ?, 'active')
            ");
            $stmt->execute([$customerId, $sellerId, $subject, $orderReference, $aiEnabled ? 1 : 0]);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Conversation creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get or create conversation between customer and seller
     */
    public function getOrCreateConversation($customerId, $sellerId, $orderReference = null) {
        try {
            // Check if active conversation exists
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
            return $this->createConversation($customerId, $sellerId, null, $orderReference);
        } catch (PDOException $e) {
            error_log("Get or create conversation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send a message (triggers AI if enabled)
     */
    public function sendMessage($conversationId, $senderType, $senderId, $messageContent) {
        try {
            // Insert the message
            $stmt = $this->pdo->prepare("
                INSERT INTO tbl_messages 
                (conversation_id, sender_type, sender_id, message_content, is_ai_generated)
                VALUES (?, ?, ?, ?, 0)
            ");
            $stmt->execute([$conversationId, $senderType, $senderId, $messageContent]);
            $messageId = $this->pdo->lastInsertId();
            
            // Check if AI should respond (if customer sent message and AI is enabled)
            if ($senderType === 'customer' && $this->isAIEnabled($conversationId)) {
                if ($this->aiChatbot) {
                    $this->aiChatbot->generateAutoResponse($conversationId, $messageContent);
                }
            }
            
            return $messageId;
        } catch (PDOException $e) {
            error_log("Send message error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Check if AI is enabled for conversation
     */
    public function isAIEnabled($conversationId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT ai_enabled FROM tbl_conversations WHERE conversation_id = ?
            ");
            $stmt->execute([$conversationId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result && $result['ai_enabled'] == 1;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * Get conversations for a user
     */
    public function getConversations($userType, $userId, $limit = 20, $offset = 0) {
        try {
            $column = $userType === 'customer' ? 'customer_id' : 'seller_id';
            // For unread count, we want messages NOT sent by this user type
            $oppositeType = $userType === 'customer' ? 'customer' : 'seller';
            
            $sql = "
                SELECT c.*, 
                       cu.cust_name as customer_name,
                       cu.cust_email as customer_email,
                       s.seller_name,
                       s.seller_email,
                       sh.shop_name,
                       (SELECT COUNT(*) FROM tbl_messages m 
                        WHERE m.conversation_id = c.conversation_id 
                        AND m.is_read = 0 
                        AND m.sender_type != :opposite_type) as unread_count,
                       (SELECT message_content FROM tbl_messages m2
                        WHERE m2.conversation_id = c.conversation_id
                        ORDER BY m2.created_at DESC LIMIT 1) as last_message
                FROM tbl_conversations c
                LEFT JOIN tbl_customer cu ON c.customer_id = cu.cust_id
                LEFT JOIN tbl_seller s ON c.seller_id = s.seller_id
                LEFT JOIN tbl_shop sh ON c.seller_id = sh.seller_id
                WHERE c.$column = :user_id
                ORDER BY c.last_message_at DESC
                LIMIT :limit OFFSET :offset
            ";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':opposite_type', $oppositeType, PDO::PARAM_STR);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Get conversations error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get messages in a conversation
     */
    public function getMessages($conversationId, $userId, $userType, $limit = 50, $offset = 0) {
        try {
            // Verify user has access to this conversation
            if (!$this->hasAccess($conversationId, $userId, $userType)) {
                error_log("getMessages: Access denied for conversation $conversationId, user $userId, type $userType");
                // Return empty array instead of false to prevent foreach errors
                return [];
            }
            
            $sql = "
                SELECT m.*,
                       CASE 
                           WHEN m.sender_type = 'customer' THEN cu.cust_name
                           WHEN m.sender_type = 'seller' THEN COALESCE(sh.shop_name, s.seller_name)
                           WHEN m.sender_type = 'ai_bot' THEN 'AI Assistant'
                           ELSE 'Admin'
                       END as sender_name
                FROM tbl_messages m
                LEFT JOIN tbl_customer cu ON m.sender_type = 'customer' AND m.sender_id = cu.cust_id
                LEFT JOIN tbl_seller s ON m.sender_type = 'seller' AND m.sender_id = s.seller_id
                LEFT JOIN tbl_shop sh ON m.sender_type = 'seller' AND m.sender_id = sh.seller_id
                WHERE m.conversation_id = :conv_id
                ORDER BY m.created_at ASC
                LIMIT :limit OFFSET :offset
            ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':conv_id', (int)$conversationId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Get messages error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Check if user has access to conversation
     */
    public function hasAccess($conversationId, $userId, $userType) {
        try {
            // For admin, always allow access
            if ($userType === 'admin') {
                return true;
            }
            
            $column = $userType === 'customer' ? 'customer_id' : 'seller_id';
            $sql = "SELECT conversation_id FROM tbl_conversations WHERE conversation_id = :conv_id AND $column = :user_id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':conv_id', (int)$conversationId, PDO::PARAM_INT);
            $stmt->bindValue(':user_id', (int)$userId, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result === false) {
                error_log("hasAccess: No access for conv $conversationId, user $userId ($userType), column $column");
            }
            
            return $result !== false;
        } catch (PDOException $e) {
            error_log("hasAccess error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mark messages as read
     */
    public function markAsRead($conversationId, $userId, $userType) {
        try {
            // Only mark messages sent BY other party as read
            $senderType = $userType === 'customer' ? ['seller', 'ai_bot', 'admin'] : ['customer'];
            $placeholders = implode(',', array_fill(0, count($senderType), '?'));
            
            $stmt = $this->pdo->prepare("
                UPDATE tbl_messages
                SET is_read = 1, read_at = NOW()
                WHERE conversation_id = ? AND sender_type IN ($placeholders) AND is_read = 0
            ");
            $params = array_merge([$conversationId], $senderType);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log("Mark as read error: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Get unread message count for user
     */
    public function getUnreadCount($userType, $userId) {
        try {
            $column = $userType === 'customer' ? 'customer_id' : 'seller_id';
            
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) as count
                FROM tbl_messages m
                INNER JOIN tbl_conversations c ON m.conversation_id = c.conversation_id
                WHERE c.$column = ? 
                AND m.is_read = 0 
                AND m.sender_type != ?
            ");
            $stmt->execute([$userId, $userType]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)$result['count'];
        } catch (PDOException $e) {
            error_log("Get unread count error: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Get conversation details
     */
    public function getConversationDetails($conversationId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT c.*,
                       cu.cust_name as customer_name,
                       cu.cust_email as customer_email,
                       s.seller_name,
                       s.seller_email,
                       s.seller_id,
                       sh.shop_name
                FROM tbl_conversations c
                LEFT JOIN tbl_customer cu ON c.customer_id = cu.cust_id
                LEFT JOIN tbl_seller s ON c.seller_id = s.seller_id
                LEFT JOIN tbl_shop sh ON c.seller_id = sh.seller_id
                WHERE c.conversation_id = ?
            ");
            $stmt->execute([$conversationId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Get conversation details error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Escalate conversation to human (disable AI)
     */
    public function escalateToHuman($conversationId, $reason = null) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE tbl_conversations
                SET ai_enabled = 0, status = 'escalated'
                WHERE conversation_id = ?
            ");
            $stmt->execute([$conversationId]);
            
            // Log system message
            $stmt = $this->pdo->prepare("
                INSERT INTO tbl_messages
                (conversation_id, sender_type, message_content, is_ai_generated)
                VALUES (?, 'ai_bot', ?, 0)
            ");
            $message = "This conversation has been transferred to a human representative." . 
                       ($reason ? " Reason: " . $reason : "");
            $stmt->execute([$conversationId, $message]);
            
            return true;
        } catch (PDOException $e) {
            error_log("Escalate to human error: " . $e->getMessage());
            return false;
        }
    }
}
