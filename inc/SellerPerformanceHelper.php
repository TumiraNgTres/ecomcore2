<?php
/**
 * Seller Performance Helper
 * 
 * Calculates seller performance scores and provides badge information
 * based on order completion rate, shop rating, response rate, and account age.
 */
class SellerPerformanceHelper {
    
    private $pdo;
    
    // Performance weights
    const WEIGHT_ORDER_COMPLETION = 40;
    const WEIGHT_SHOP_RATING = 30;
    const WEIGHT_RESPONSE_RATE = 20;
    const WEIGHT_ACCOUNT_AGE = 10;
    
    // Badge tiers
    const BADGE_TOP_SELLER = ['name' => 'Top Seller', 'min_score' => 90, 'color' => '#FFD700', 'bg' => 'linear-gradient(135deg, #FFD700 0%, #FFA500 100%)', 'icon' => 'fa-trophy'];
    const BADGE_EXCELLENT = ['name' => 'Excellent', 'min_score' => 80, 'color' => '#C0C0C0', 'bg' => 'linear-gradient(135deg, #C0C0C0 0%, #A0A0A0 100%)', 'icon' => 'fa-star'];
    const BADGE_GOOD = ['name' => 'Good', 'min_score' => 70, 'color' => '#CD7F32', 'bg' => 'linear-gradient(135deg, #CD7F32 0%, #8B4513 100%)', 'icon' => 'fa-thumbs-up'];
    const BADGE_STANDARD = ['name' => 'Standard', 'min_score' => 50, 'color' => '#666666', 'bg' => '#888888', 'icon' => 'fa-check'];
    const BADGE_NEEDS_IMPROVEMENT = ['name' => 'Needs Improvement', 'min_score' => 0, 'color' => '#e74c3c', 'bg' => '#e74c3c', 'icon' => 'fa-exclamation-triangle'];
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Calculate the overall performance score for a seller (0-100)
     */
    public function calculatePerformanceScore($seller_id) {
        $metrics = $this->getPerformanceMetrics($seller_id);
        
        $score = 0;
        $score += ($metrics['order_completion_rate'] / 100) * self::WEIGHT_ORDER_COMPLETION;
        $score += ($metrics['shop_rating'] / 5) * self::WEIGHT_SHOP_RATING;
        $score += ($metrics['response_rate'] / 100) * self::WEIGHT_RESPONSE_RATE;
        $score += ($metrics['account_age_factor'] / 100) * self::WEIGHT_ACCOUNT_AGE;
        
        return round($score, 1);
    }
    
    /**
     * Get detailed performance metrics for a seller
     */
    public function getPerformanceMetrics($seller_id) {
        return [
            'order_completion_rate' => $this->calculateOrderCompletionRate($seller_id),
            'shop_rating' => $this->calculateShopRating($seller_id),
            'response_rate' => $this->calculateResponseRate($seller_id),
            'account_age_factor' => $this->calculateAccountAgeFactor($seller_id),
            'total_orders' => $this->getTotalOrders($seller_id),
            'completed_orders' => $this->getCompletedOrders($seller_id),
            'cancelled_orders' => $this->getCancelledOrders($seller_id),
            'total_reviews' => $this->getTotalReviews($seller_id),
            'account_age_days' => $this->getAccountAgeDays($seller_id)
        ];
    }
    
    /**
     * Get the badge information based on score
     */
    public function getPerformanceBadge($score) {
        if ($score >= self::BADGE_TOP_SELLER['min_score']) {
            return self::BADGE_TOP_SELLER;
        } elseif ($score >= self::BADGE_EXCELLENT['min_score']) {
            return self::BADGE_EXCELLENT;
        } elseif ($score >= self::BADGE_GOOD['min_score']) {
            return self::BADGE_GOOD;
        } elseif ($score >= self::BADGE_STANDARD['min_score']) {
            return self::BADGE_STANDARD;
        } else {
            return self::BADGE_NEEDS_IMPROVEMENT;
        }
    }
    
    /**
     * Render HTML badge for display
     */
    public function renderBadge($seller_id, $size = 'normal') {
        $score = $this->calculatePerformanceScore($seller_id);
        $badge = $this->getPerformanceBadge($score);
        
        // Only show badges for Standard and above (score >= 50)
        if ($score < 50) {
            return '';
        }
        
        $padding = $size === 'small' ? '2px 8px' : '4px 12px';
        $fontSize = $size === 'small' ? '10px' : '12px';
        
        return sprintf(
            '<span class="seller-badge" style="display:inline-flex;align-items:center;gap:4px;background:%s;color:#fff;padding:%s;border-radius:12px;font-size:%s;font-weight:600;white-space:nowrap;" title="Performance Score: %s%%">
                <i class="fa %s"></i> %s
            </span>',
            $badge['bg'],
            $padding,
            $fontSize,
            $score,
            $badge['icon'],
            $badge['name']
        );
    }
    
    /**
     * Render detailed performance card for seller dashboard
     */
    public function renderPerformanceCard($seller_id) {
        $score = $this->calculatePerformanceScore($seller_id);
        $badge = $this->getPerformanceBadge($score);
        $metrics = $this->getPerformanceMetrics($seller_id);
        
        $html = '
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-trophy"></i> Your Performance Score</h3>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-4 text-center" style="border-right: 1px solid #eee;">
                        <div style="background: ' . $badge['bg'] . '; width: 120px; height: 120px; border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; flex-direction: column; color: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                            <div style="font-size: 32px; font-weight: bold;">' . $score . '</div>
                            <div style="font-size: 12px;">/ 100</div>
                        </div>
                        <div style="font-size: 18px; font-weight: 600; color: ' . $badge['color'] . ';">
                            <i class="fa ' . $badge['icon'] . '"></i> ' . $badge['name'] . '
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h4 style="margin-top:0;">Performance Breakdown</h4>
                        
                        <div style="margin-bottom: 15px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                <span><i class="fa fa-check-circle text-green"></i> Order Completion Rate</span>
                                <strong>' . round($metrics['order_completion_rate'], 1) . '%</strong>
                            </div>
                            <div class="progress" style="height: 8px; margin-bottom: 0;">
                                <div class="progress-bar progress-bar-success" style="width: ' . $metrics['order_completion_rate'] . '%;"></div>
                            </div>
                            <small class="text-muted">' . $metrics['completed_orders'] . ' completed / ' . $metrics['total_orders'] . ' total orders (Weight: 40%)</small>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                <span><i class="fa fa-star text-yellow"></i> Shop Rating</span>
                                <strong>' . round($metrics['shop_rating'], 1) . ' / 5.0</strong>
                            </div>
                            <div class="progress" style="height: 8px; margin-bottom: 0;">
                                <div class="progress-bar progress-bar-warning" style="width: ' . ($metrics['shop_rating'] / 5 * 100) . '%;"></div>
                            </div>
                            <small class="text-muted">Based on ' . $metrics['total_reviews'] . ' reviews (Weight: 30%)</small>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                <span><i class="fa fa-comments text-aqua"></i> Chat Response Rate</span>
                                <strong>' . round($metrics['response_rate'], 1) . '%</strong>
                            </div>
                            <div class="progress" style="height: 8px; margin-bottom: 0;">
                                <div class="progress-bar progress-bar-info" style="width: ' . $metrics['response_rate'] . '%;"></div>
                            </div>
                            <small class="text-muted">How often you respond to customer messages (Weight: 20%)</small>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                <span><i class="fa fa-calendar text-purple"></i> Account Age</span>
                                <strong>' . $this->formatAccountAge($metrics['account_age_days']) . '</strong>
                            </div>
                            <div class="progress" style="height: 8px; margin-bottom: 0;">
                                <div class="progress-bar progress-bar-purple" style="width: ' . $metrics['account_age_factor'] . '%; background-color: #605ca8;"></div>
                            </div>
                            <small class="text-muted">Longer account history builds trust (Weight: 10%)</small>
                        </div>
                    </div>
                </div>
                
                ' . $this->renderImprovementTips($metrics, $score) . '
            </div>
        </div>';
        
        return $html;
    }
    
    /**
     * Calculate order completion rate
     */
    private function calculateOrderCompletionRate($seller_id) {
        $total = $this->getTotalOrders($seller_id);
        if ($total == 0) {
            return 100; // New sellers start with 100%
        }
        
        $completed = $this->getCompletedOrders($seller_id);
        return min(100, ($completed / $total) * 100); // Cap at 100%
    }
    
    /**
     * Get total orders for seller
     */
    private function getTotalOrders($seller_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(DISTINCT tp.payment_id) as total
                FROM tbl_payment tp
                JOIN tbl_order tor ON tp.payment_id = tor.payment_id
                JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                WHERE tpr.seller_id = ?
            ");
            $stmt->execute([$seller_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        } catch (PDOException $e) {
            return 0;
        }
    }
    
    /**
     * Get completed orders for seller
     */
    private function getCompletedOrders($seller_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(DISTINCT tp.payment_id) as total
                FROM tbl_payment tp
                JOIN tbl_order tor ON tp.payment_id = tor.payment_id
                JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                WHERE tpr.seller_id = ? AND tp.payment_status = 'Completed'
            ");
            $stmt->execute([$seller_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        } catch (PDOException $e) {
            return 0;
        }
    }
    
    /**
     * Get cancelled/refunded orders for seller
     */
    private function getCancelledOrders($seller_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) as total
                FROM tbl_return_refund_cancel
                WHERE seller_id = ? AND request_status IN ('Refunded', 'Rejected/Cancelled')
            ");
            $stmt->execute([$seller_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        } catch (PDOException $e) {
            return 0;
        }
    }
    
    /**
     * Calculate shop rating from seller reviews
     */
    private function calculateShopRating($seller_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT COALESCE(AVG(rating), 5) as avg_rating
                FROM tbl_seller_reviews 
                WHERE seller_id = ? AND status = 'active'
            ");
            $stmt->execute([$seller_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['avg_rating'] ?? 5; // Default to 5 for new sellers
        } catch (PDOException $e) {
            return 5;
        }
    }
    
    /**
     * Get total reviews for seller
     */
    private function getTotalReviews($seller_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) as total
                FROM tbl_seller_reviews 
                WHERE seller_id = ? AND status = 'active'
            ");
            $stmt->execute([$seller_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        } catch (PDOException $e) {
            return 0;
        }
    }
    
    /**
     * Calculate response rate from messaging system
     */
    private function calculateResponseRate($seller_id) {
        try {
            // Get customer messages to seller
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) as total FROM tbl_messages m 
                JOIN tbl_conversations c ON m.conversation_id = c.conversation_id 
                WHERE c.seller_id = ? AND m.sender_type = 'customer'
            ");
            $stmt->execute([$seller_id]);
            $customer_msgs = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
            
            if ($customer_msgs == 0) {
                return 100; // No messages yet
            }
            
            // Get seller responses
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) as total FROM tbl_messages m 
                JOIN tbl_conversations c ON m.conversation_id = c.conversation_id 
                WHERE c.seller_id = ? AND m.sender_type = 'seller'
            ");
            $stmt->execute([$seller_id]);
            $seller_msgs = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
            
            return min(100, ($seller_msgs / $customer_msgs) * 100);
        } catch (PDOException $e) {
            return 100;
        }
    }
    
    /**
     * Calculate account age factor (0-100)
     * Reaches 100% at 365 days
     */
    private function calculateAccountAgeFactor($seller_id) {
        $days = $this->getAccountAgeDays($seller_id);
        return min(100, ($days / 365) * 100);
    }
    
    /**
     * Get account age in days
     */
    private function getAccountAgeDays($seller_id) {
        try {
            $stmt = $this->pdo->prepare("SELECT created_at FROM tbl_seller WHERE seller_id = ?");
            $stmt->execute([$seller_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result && $result['created_at']) {
                $created = new DateTime($result['created_at']);
                $now = new DateTime();
                return $now->diff($created)->days;
            }
            return 0;
        } catch (Exception $e) {
            return 0;
        }
    }
    
    /**
     * Format account age for display
     */
    private function formatAccountAge($days) {
        if ($days >= 365) {
            $years = floor($days / 365);
            return $years . ' year' . ($years > 1 ? 's' : '');
        } elseif ($days >= 30) {
            $months = floor($days / 30);
            return $months . ' month' . ($months > 1 ? 's' : '');
        } else {
            return $days . ' day' . ($days != 1 ? 's' : '');
        }
    }
    
    /**
     * Render improvement tips based on metrics
     */
    private function renderImprovementTips($metrics, $score) {
        $tips = [];
        
        if ($metrics['order_completion_rate'] < 90) {
            $tips[] = 'Improve order completion rate by ensuring timely fulfillment and reducing cancellations.';
        }
        if ($metrics['shop_rating'] < 4.5) {
            $tips[] = 'Boost your shop rating by providing excellent customer service and quality products.';
        }
        if ($metrics['response_rate'] < 90) {
            $tips[] = 'Respond to customer messages promptly to increase your response rate.';
        }
        if ($metrics['total_reviews'] < 10) {
            $tips[] = 'Encourage satisfied customers to leave reviews for your shop.';
        }
        
        if (empty($tips) && $score >= 90) {
            return '<div class="alert alert-success" style="margin-top:15px;margin-bottom:0;">
                <i class="fa fa-check-circle"></i> <strong>Excellent!</strong> You\'re a top performer. Keep up the great work!
            </div>';
        }
        
        if (empty($tips)) {
            return '';
        }
        
        $html = '<div class="alert alert-info" style="margin-top:15px;margin-bottom:0;">
            <strong><i class="fa fa-lightbulb-o"></i> Tips to Improve Your Score:</strong>
            <ul style="margin-bottom:0;margin-top:5px;">';
        
        foreach ($tips as $tip) {
            $html .= '<li>' . $tip . '</li>';
        }
        
        $html .= '</ul></div>';
        
        return $html;
    }
}
