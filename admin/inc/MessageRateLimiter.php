<?php
/**
 * Rate Limiter for Messaging System
 * Prevents spam and abuse by limiting message sending frequency
 */

class MessageRateLimiter {
    private $pdo;
    
    // Rate limit settings
    const MAX_MESSAGES_PER_MINUTE = 10;
    const MAX_MESSAGES_PER_HOUR = 50;
    const MAX_MESSAGES_PER_DAY = 200;
    const COOLDOWN_SECONDS = 3; // Minimum seconds between messages
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Check if user can send message
     */
    public function canSendMessage($userId, $userType) {
        // Check cooldown period
        if (!$this->checkCooldown($userId, $userType)) {
            return [
                'allowed' => false,
                'reason' => 'Please wait ' . self::COOLDOWN_SECONDS . ' seconds between messages'
            ];
        }
        
        // Check per-minute limit
        if (!$this->checkLimit($userId, $userType, 1, self::MAX_MESSAGES_PER_MINUTE)) {
            return [
                'allowed' => false,
                'reason' => 'Too many messages. Maximum ' . self::MAX_MESSAGES_PER_MINUTE . ' messages per minute'
            ];
        }
        
        // Check per-hour limit
        if (!$this->checkLimit($userId, $userType, 60, self::MAX_MESSAGES_PER_HOUR)) {
            return [
                'allowed' => false,
                'reason' => 'Too many messages. Maximum ' . self::MAX_MESSAGES_PER_HOUR . ' messages per hour'
            ];
        }
        
        // Check per-day limit
        if (!$this->checkLimit($userId, $userType, 1440, self::MAX_MESSAGES_PER_DAY)) {
            return [
                'allowed' => false,
                'reason' => 'Too many messages. Maximum ' . self::MAX_MESSAGES_PER_DAY . ' messages per day'
            ];
        }
        
        return ['allowed' => true];
    }
    
    /**
     * Check cooldown period between messages
     */
    private function checkCooldown($userId, $userType) {
        $column = $userType === 'customer' ? 'sender_id' : 'sender_id';
        
        $stmt = $this->pdo->prepare("
            SELECT created_at FROM tbl_messages
            WHERE sender_type = ? AND sender_id = ?
            ORDER BY created_at DESC
            LIMIT 1
        ");
        $stmt->execute([$userType, $userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$result) {
            return true; // First message
        }
        
        $lastMessageTime = strtotime($result['created_at']);
        $timeSince = time() - $lastMessageTime;
        
        return $timeSince >= self::COOLDOWN_SECONDS;
    }
    
    /**
     * Check rate limit for given time period
     */
    private function checkLimit($userId, $userType, $minutes, $maxMessages) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as count FROM tbl_messages
            WHERE sender_type = ? 
            AND sender_id = ?
            AND created_at >= DATE_SUB(NOW(), INTERVAL ? MINUTE)
        ");
        $stmt->execute([$userType, $userId, $minutes]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return (int)$result['count'] < $maxMessages;
    }
    
    /**
     * Record message send for rate limiting
     */
    public function recordMessage($userId, $userType) {
        // Message is already recorded in tbl_messages
        // This method can be used for additional logging if needed
        return true;
    }
    
    /**
     * Check if IP is blocked (for additional security)
     */
    public function isIPBlocked($ip) {
        // Could implement IP-based rate limiting here
        // For now, just return false
        return false;
    }
}
