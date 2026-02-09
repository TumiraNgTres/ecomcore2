<?php
/**
 * NotificationManager - Handles all notification operations
 * 
 * Provides methods for creating, fetching, and managing notifications
 * for admin, seller, and customer users.
 */
class NotificationManager {
    private $pdo;
    
    // Notification type constants
    const TYPE_ORDER_CONFIRMATION = 'order_confirmation';
    const TYPE_ORDER_SHIPPED = 'order_shipped';
    const TYPE_ORDER_DELIVERED = 'order_delivered';
    const TYPE_PAYMENT_SUCCESS = 'payment_success';
    const TYPE_PAYMENT_FAILED = 'payment_failed';
    const TYPE_CART_REMINDER = 'cart_reminder';
    const TYPE_RESTOCK_ALERT = 'restock_alert';
    const TYPE_PRICE_DROP = 'price_drop';
    const TYPE_REVIEW_REMINDER = 'review_reminder';
    const TYPE_NEW_ORDER = 'new_order';
    const TYPE_ORDER_CANCELLED = 'order_cancelled';
    const TYPE_LOW_INVENTORY = 'low_inventory';
    const TYPE_NEW_REVIEW = 'new_review';
    const TYPE_PAYOUT_PROCESSED = 'payout_processed';
    const TYPE_VERIFICATION_STATUS = 'verification_status';
    const TYPE_NEW_USER = 'new_user';
    const TYPE_NEW_SELLER = 'new_seller';
    const TYPE_HIGH_VALUE_ORDER = 'high_value_order';
    const TYPE_SYSTEM_ALERT = 'system_alert';
    const TYPE_REPORTED_CONTENT = 'reported_content';
    const TYPE_PAYMENT_ISSUE = 'payment_issue';
    const TYPE_RETURN_REQUEST = 'return_request';
    const TYPE_REFUND_REQUEST = 'refund_request';
    const TYPE_CANCEL_REQUEST = 'cancel_request';
    const TYPE_REQUEST_APPROVED = 'request_approved';
    const TYPE_REQUEST_REJECTED = 'request_rejected';
    const TYPE_REGISTRATION_APPROVED = 'registration_approved';
    const TYPE_NEW_MESSAGE = 'new_message';
    const TYPE_MESSAGE_REPLY = 'message_reply';
    const TYPE_SELLER_COMPLAINT = 'seller_complaint';
    const TYPE_SELLER_WARNING = 'seller_warning';
    const TYPE_SELLER_SUSPENDED = 'seller_suspended';
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Create a new notification
     */
    public function createNotification($userType, $userId, $type, $title, $message, $link = null, $referenceId = null) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO tbl_notifications 
                (user_type, user_id, type, title, message, link, reference_id, is_read, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, 0, NOW())
            ");
            $stmt->execute([$userType, $userId, $type, $title, $message, $link, $referenceId]);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Notification creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get unread notification count
     */
    public function getUnreadCount($userType, $userId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) as count 
                FROM tbl_notifications 
                WHERE user_type = ? AND user_id = ? AND is_read = 0
            ");
            $stmt->execute([$userType, $userId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)$result['count'];
        } catch (PDOException $e) {
            error_log("Notification count error: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Get notifications with pagination
     */
    public function getNotifications($userType, $userId, $limit = 10, $offset = 0, $unreadOnly = false) {
        try {
            $sql = "
                SELECT * FROM tbl_notifications 
                WHERE user_type = :user_type AND user_id = :user_id
            ";
            if ($unreadOnly) {
                $sql .= " AND is_read = 0";
            }
            $sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':user_type', $userType, PDO::PARAM_STR);
            $stmt->bindValue(':user_id', (int)$userId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Notification fetch error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Mark single notification as read
     */
    public function markAsRead($notificationId, $userType, $userId) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE tbl_notifications 
                SET is_read = 1 
                WHERE notification_id = ? AND user_type = ? AND user_id = ?
            ");
            $stmt->execute([$notificationId, $userType, $userId]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Notification mark read error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mark all notifications as read for a user
     */
    public function markAllAsRead($userType, $userId) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE tbl_notifications 
                SET is_read = 1 
                WHERE user_type = ? AND user_id = ? AND is_read = 0
            ");
            $stmt->execute([$userType, $userId]);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log("Notification mark all read error: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Delete old notifications (cleanup)
     */
    public function deleteOldNotifications($daysOld = 30) {
        try {
            $stmt = $this->pdo->prepare("
                DELETE FROM tbl_notifications 
                WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY) AND is_read = 1
            ");
            $stmt->execute([$daysOld]);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log("Notification cleanup error: " . $e->getMessage());
            return 0;
        }
    }
    
    // =========================================
    // Helper methods for specific notifications
    // =========================================
    
    /**
     * Notify customer about order confirmation
     */
    public function notifyOrderConfirmation($customerId, $orderId, $orderTotal) {
        return $this->createNotification(
            'customer',
            $customerId,
            self::TYPE_ORDER_CONFIRMATION,
            'Order Confirmed!',
            "Your order #$orderId for P$orderTotal has been confirmed.",
            "customer-order.php",
            $orderId
        );
    }
    
    /**
     * Notify customer about order status update
     */
    public function notifyOrderStatusUpdate($customerId, $orderId, $status) {
        $titles = [
            'Shipped' => 'Order Shipped!',
            'Delivered' => 'Order Delivered!',
            'Processing' => 'Order Being Processed'
        ];
        $title = $titles[$status] ?? "Order Update";
        
        return $this->createNotification(
            'customer',
            $customerId,
            $status === 'Shipped' ? self::TYPE_ORDER_SHIPPED : self::TYPE_ORDER_DELIVERED,
            $title,
            "Your order #$orderId status has been updated to: $status",
            "customer-order.php",
            $orderId
        );
    }
    
    /**
     * Notify seller about new order
     */
    public function notifySellerNewOrder($sellerId, $orderId, $productName, $quantity) {
        return $this->createNotification(
            'seller',
            $sellerId,
            self::TYPE_NEW_ORDER,
            'New Order Received!',
            "You have a new order for $quantity x $productName",
            "order.php",
            $orderId
        );
    }
    
    /**
     * Notify seller about low inventory
     */
    public function notifyLowInventory($sellerId, $productId, $productName, $currentStock) {
        return $this->createNotification(
            'seller',
            $sellerId,
            self::TYPE_LOW_INVENTORY,
            'Low Stock Alert!',
            "$productName is running low with only $currentStock units left.",
            "product-edit.php?id=$productId",
            $productId
        );
    }
    
    /**
     * Notify seller about return/refund/cancel request
     */
    public function notifySellerReturnRequest($sellerId, $requestId, $type, $orderId) {
        $typeLabels = [
            'return' => 'Return',
            'refund' => 'Refund', 
            'cancel' => 'Cancellation'
        ];
        $label = $typeLabels[$type] ?? 'Request';
        
        return $this->createNotification(
            'seller',
            $sellerId,
            constant("self::TYPE_" . strtoupper($type) . "_REQUEST"),
            "New $label Request",
            "A customer has requested a $label for order #$orderId",
            "return-refund-cancel.php",
            $requestId
        );
    }
    
    /**
     * Notify admin about new user registration
     */
    public function notifyAdminNewUser($customerName, $customerId) {
        // Notify all admins (user_id = 1 for primary admin)
        return $this->createNotification(
            'admin',
            1,
            self::TYPE_NEW_USER,
            'New User Registration',
            "New customer registered: $customerName",
            "customer.php",
            $customerId
        );
    }
    
    /**
     * Notify admin about new seller application
     */
    public function notifyAdminNewSeller($sellerName, $sellerId) {
        return $this->createNotification(
            'admin',
            1,
            self::TYPE_NEW_SELLER,
            'New Seller Application',
            "New seller application from: $sellerName",
            "seller-management.php",
            $sellerId
        );
    }
    
    /**
     * Notify admin about order
     */
    public function notifyAdminHighValueOrder($orderId, $total, $customerName) {
        return $this->createNotification(
            'admin',
            1,
            self::TYPE_HIGH_VALUE_ORDER,
            'Order Alert',
            "Order #$orderId worth P$total placed by $customerName",
            "order.php",
            $orderId
        );
    }
    
    /**
     * Notify customer about request status update
     */
    public function notifyCustomerRequestUpdate($customerId, $requestId, $type, $status) {
        $statusLabel = $status === 'Approved' ? 'approved' : 'rejected';
        $notifType = $status === 'Approved' ? self::TYPE_REQUEST_APPROVED : self::TYPE_REQUEST_REJECTED;
        
        return $this->createNotification(
            'customer',
            $customerId,
            $notifType,
            ucfirst($type) . " Request " . ucfirst($statusLabel),
            "Your $type request has been $statusLabel.",
            "customer-order.php",
            $requestId
        );
    }
    
    /**
     * Notify about order cancellation
     */
    public function notifyOrderCancelled($customerId, $orderId, $cancelledBy = 'admin') {
        // Notify customer
        $this->createNotification(
            'customer',
            $customerId,
            self::TYPE_ORDER_CANCELLED,
            'Order Cancelled',
            "Your order #$orderId has been cancelled.",
            "customer-order.php",
            $orderId
        );
        
        // Notify admin (if cancelled by seller or customer)
        if ($cancelledBy !== 'admin') {
            $this->createNotification(
                'admin',
                1,
                self::TYPE_ORDER_CANCELLED,
                'Order Cancelled',
                "Order #$orderId was cancelled by $cancelledBy.",
                "order.php",
                $orderId
            );
        }
        
        return true;
    }
    
    /**
     * Notify seller about order cancellation
     */
    public function notifySellerOrderCancelled($sellerId, $orderId, $productName) {
        return $this->createNotification(
            'seller',
            $sellerId,
            self::TYPE_ORDER_CANCELLED,
            'Order Cancelled',
            "Order #$orderId for $productName has been cancelled.",
            "order.php",
            $orderId
        );
    }
    
    /**
     * Notify customer that their registration has been approved
     */
    public function notifyCustomerRegistrationApproved($customerId, $customerName) {
        return $this->createNotification(
            'customer',
            $customerId,
            self::TYPE_REGISTRATION_APPROVED,
            'Registration Approved!',
            "Welcome $customerName! Your registration has been approved by the admin. You can now enjoy all features.",
            "dashboard.php",
            $customerId
        );
    }
    
    /**
     * Format time ago string
     */
    public static function timeAgo($datetime) {
        $now = new DateTime();
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);
        
        if ($diff->y > 0) return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
        if ($diff->m > 0) return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
        if ($diff->d > 0) return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
        if ($diff->h > 0) return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
        if ($diff->i > 0) return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
        return 'Just now';
    }
    
    /**
     * Get notification icon based on type
     */
    public static function getIcon($type) {
        $icons = [
            self::TYPE_ORDER_CONFIRMATION => 'fa-check-circle text-success',
            self::TYPE_ORDER_SHIPPED => 'fa-truck text-info',
            self::TYPE_ORDER_DELIVERED => 'fa-box text-success',
            self::TYPE_PAYMENT_SUCCESS => 'fa-credit-card text-success',
            self::TYPE_PAYMENT_FAILED => 'fa-exclamation-circle text-danger',
            self::TYPE_NEW_ORDER => 'fa-shopping-cart text-primary',
            self::TYPE_ORDER_CANCELLED => 'fa-times-circle text-warning',
            self::TYPE_LOW_INVENTORY => 'fa-exclamation-triangle text-warning',
            self::TYPE_NEW_REVIEW => 'fa-star text-warning',
            self::TYPE_NEW_USER => 'fa-user-plus text-info',
            self::TYPE_NEW_SELLER => 'fa-store text-primary',
            self::TYPE_HIGH_VALUE_ORDER => 'fa-dollar-sign text-success',
            self::TYPE_SYSTEM_ALERT => 'fa-cog text-secondary',
            self::TYPE_RETURN_REQUEST => 'fa-undo text-warning',
            self::TYPE_REFUND_REQUEST => 'fa-money-bill text-warning',
            self::TYPE_CANCEL_REQUEST => 'fa-ban text-danger',
            self::TYPE_REQUEST_APPROVED => 'fa-check text-success',
            self::TYPE_REQUEST_REJECTED => 'fa-times text-danger',
            self::TYPE_REGISTRATION_APPROVED => 'fa-user-check text-success',
            self::TYPE_NEW_MESSAGE => 'fa-envelope text-info',
            self::TYPE_MESSAGE_REPLY => 'fa-reply text-primary',
            self::TYPE_SELLER_COMPLAINT => 'fa-flag text-danger',
            self::TYPE_SELLER_WARNING => 'fa-exclamation-triangle text-warning',
            self::TYPE_SELLER_SUSPENDED => 'fa-ban text-danger',
        ];
        return $icons[$type] ?? 'fa-bell text-primary';
    }
    
    /**
     * Notify about new message
     */
    public function notifyNewMessage($recipientType, $recipientId, $senderName, $conversationId) {
        return $this->createNotification(
            $recipientType,
            $recipientId,
            self::TYPE_NEW_MESSAGE,
            'New Message',
            "You have a new message from $senderName",
            $recipientType === 'customer' ? 'messages.php?conversation_id=' . $conversationId : 'messages.php?conversation_id=' . $conversationId,
            $conversationId
        );
    }
    
    /**
     * Notify admin about new seller complaint
     */
    public function notifyAdminSellerComplaint($customerId, $customerName, $sellerId, $sellerName, $complaintId, $complaintType, $complaintSubject) {
        $typeLabel = ucwords(str_replace('_', ' ', $complaintType));
        return $this->createNotification(
            'admin',
            1,
            self::TYPE_SELLER_COMPLAINT,
            'New Seller Complaint',
            "Customer $customerName has filed a complaint against seller: $sellerName. Type: $typeLabel. Subject: $complaintSubject",
            "seller-complaint-view.php?id=$complaintId",
            $complaintId
        );
    }
    
    /**
     * Notify seller about warning issued
     */
    public function notifySellerWarning($sellerId, $reason, $complaintId = null) {
        return $this->createNotification(
            'seller',
            $sellerId,
            self::TYPE_SELLER_WARNING,
            'Account Warning',
            "A warning has been issued to your account. Reason: $reason. Please review our policies to avoid further action.",
            "index.php",
            $complaintId
        );
    }
    
    /**
     * Notify seller about account suspension
     */
    public function notifySellerSuspended($sellerId, $reason, $complaintId = null) {
        return $this->createNotification(
            'seller',
            $sellerId,
            self::TYPE_SELLER_SUSPENDED,
            'Account Suspended',
            "Your seller account has been suspended. Reason: $reason. Please contact support for more information.",
            "index.php",
            $complaintId
        );
    }
    
    /**
     * Notify customer about complaint status update
     */
    public function notifyCustomerComplaintUpdate($customerId, $complaintId, $status, $actionTaken = null) {
        $statusLabels = [
            'under_review' => 'is now under review',
            'resolved' => 'has been resolved',
            'dismissed' => 'has been dismissed'
        ];
        $statusText = $statusLabels[$status] ?? 'has been updated';
        
        $message = "Your complaint #$complaintId $statusText.";
        if ($actionTaken && $actionTaken !== 'none') {
            $actionLabels = [
                'warning_issued' => 'A warning has been issued to the seller.',
                'seller_suspended' => 'The seller has been suspended.'
            ];
            $message .= ' ' . ($actionLabels[$actionTaken] ?? '');
        }
        
        return $this->createNotification(
            'customer',
            $customerId,
            self::TYPE_SELLER_COMPLAINT,
            'Complaint Update',
            $message,
            "customer-complaints.php",
            $complaintId
        );
    }
}
