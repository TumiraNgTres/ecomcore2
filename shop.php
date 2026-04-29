<?php require_once('header.php'); ?>
<?php require_once('inc/SellerPerformanceHelper.php'); ?>

<?php
if(!isset($_REQUEST['slug'])) {
    header('location: index.php');
    exit;
} else {
    // Check if shop exists
    $statement = $pdo->prepare("SELECT sh.*, s.seller_name, s.seller_email, s.seller_phone 
                               FROM tbl_shop sh 
                               LEFT JOIN tbl_seller s ON sh.seller_id = s.seller_id 
                               WHERE sh.shop_slug=? AND sh.shop_status=1");
    $statement->execute(array($_REQUEST['slug']));
    $total = $statement->rowCount();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    if( $total == 0 ) {
        header('location: index.php');
        exit;
    }
}

foreach($result as $row) {
    $shop_id = $row['shop_id'];
    $shop_name = $row['shop_name'];
    $shop_slug = $row['shop_slug'];
    $shop_description = $row['shop_description'];
    $shop_logo = $row['shop_logo'];
    $shop_banner = $row['shop_banner'];
    $shop_address = $row['shop_address'];
    $shop_city = $row['shop_city'];
    $shop_state = $row['shop_state'];
    $shop_country = $row['shop_country'];
    $shop_phone = $row['shop_phone'];
    $shop_email = $row['shop_email'];
    $shop_website = $row['shop_website'];
    $shop_facebook = $row['shop_facebook'];
    $shop_twitter = $row['shop_twitter'];
    $shop_instagram = $row['shop_instagram'];
    $shop_youtube = $row['shop_youtube'];
    $seller_id = $row['seller_id'];
    $seller_name = $row['seller_name'];
    $seller_email = $row['seller_email'];
    $seller_phone = $row['seller_phone'];
    $business_hours = $row['business_hours'];
    $return_policy = $row['return_policy'];
    $shipping_policy = $row['shipping_policy'];
}

// Decode business hours
$business_hours_array = json_decode($business_hours, true);

// ========== SELLER STATISTICS ==========

// 1. Get total product count for this seller
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_product WHERE seller_id = ? AND p_is_active = 1 AND (p_approval_status = 'approved' OR p_approval_status IS NULL)");
$stmt->execute([$seller_id]);
$total_products = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// 2. Get ratings from SHOP reviews (tbl_seller_reviews)
$stmt = $pdo->prepare("SELECT COUNT(*) as total, COALESCE(AVG(rating), 0) as avg_rating
                       FROM tbl_seller_reviews 
                       WHERE seller_id = ? AND status = 'active'");
$stmt->execute([$seller_id]);
$rating_data = $stmt->fetch(PDO::FETCH_ASSOC);
$total_ratings = $rating_data['total'];
$avg_rating = round($rating_data['avg_rating'], 1);

// 3. Get response rate and average response time (from messaging system)
$response_rate = 0;
$avg_response_time = 'N/A';
try {
    // Get total messages received by seller
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_messages m 
                           JOIN tbl_conversations c ON m.conversation_id = c.conversation_id 
                           WHERE c.seller_id = ? AND m.sender_type = 'customer'");
    $stmt->execute([$seller_id]);
    $customer_messages = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Get total responses from seller
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_messages m 
                           JOIN tbl_conversations c ON m.conversation_id = c.conversation_id 
                           WHERE c.seller_id = ? AND m.sender_type = 'seller'");
    $stmt->execute([$seller_id]);
    $seller_responses = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    if ($customer_messages > 0) {
        $response_rate = min(100, round(($seller_responses / $customer_messages) * 100));
    } else {
        $response_rate = 100; // No messages yet, assume 100%
    }
    
    // Calculate average response time
    $stmt = $pdo->prepare("
        SELECT AVG(TIMESTAMPDIFF(MINUTE, customer_msg.created_at, seller_msg.created_at)) as avg_mins
        FROM tbl_messages seller_msg
        JOIN tbl_messages customer_msg ON seller_msg.conversation_id = customer_msg.conversation_id
        JOIN tbl_conversations c ON seller_msg.conversation_id = c.conversation_id
        WHERE c.seller_id = ? 
        AND seller_msg.sender_type = 'seller'
        AND customer_msg.sender_type = 'customer'
        AND seller_msg.created_at > customer_msg.created_at
    ");
    $stmt->execute([$seller_id]);
    $response_time = $stmt->fetch(PDO::FETCH_ASSOC)['avg_mins'];
    
    if ($response_time !== null && $response_time > 0) {
        if ($response_time < 60) {
            $avg_response_time = 'within minutes';
        } elseif ($response_time < 1440) { // 24 hours
            $avg_response_time = 'within hours';
        } else {
            $avg_response_time = 'within days';
        }
    } else {
        $avg_response_time = 'within minutes';
    }
} catch (PDOException $e) {
    // Tables might not exist yet
    $response_rate = 100;
    $avg_response_time = 'within minutes';
}

// 4. Get when seller joined and check if seller is online
$joined_date = 'N/A';
$seller_is_online = false;
$stmt = $pdo->prepare("SELECT created_at, last_active FROM tbl_seller WHERE seller_id = ?");
$stmt->execute([$seller_id]);
$seller_data = $stmt->fetch(PDO::FETCH_ASSOC);
if ($seller_data) {
    // Check joined date
    if (isset($seller_data['created_at'])) {
        $joined_timestamp = strtotime($seller_data['created_at']);
        $now = time();
        $diff_years = floor(($now - $joined_timestamp) / (365 * 24 * 60 * 60));
        $diff_months = floor(($now - $joined_timestamp) / (30 * 24 * 60 * 60));
        
        if ($diff_years >= 1) {
            $joined_date = $diff_years . ' Year' . ($diff_years > 1 ? 's' : '') . ' Ago';
        } elseif ($diff_months >= 1) {
            $joined_date = $diff_months . ' Month' . ($diff_months > 1 ? 's' : '') . ' Ago';
        } else {
            $joined_date = 'Recently';
        }
    }
    
    // Check if seller is online (last active within 15 minutes)
    if (isset($seller_data['last_active']) && $seller_data['last_active']) {
        $last_active_time = strtotime($seller_data['last_active']);
        $seller_is_online = (time() - $last_active_time) < 900; // 15 minutes
    }
}

// 5. Get follower count
$total_followers = 0;
$is_following = false;
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_shop_followers WHERE shop_id = ?");
    $stmt->execute([$shop_id]);
    $total_followers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Check if current customer is following
    if (isset($_SESSION['customer'])) {
        $stmt = $pdo->prepare("SELECT follow_id FROM tbl_shop_followers WHERE shop_id = ? AND cust_id = ?");
        $stmt->execute([$shop_id, $_SESSION['customer']['cust_id']]);
        $is_following = $stmt->rowCount() > 0;
    }
} catch (PDOException $e) {
    // Table might not exist yet
    $total_followers = 0;
}

// Format large numbers
function formatNumber($num) {
    if ($num >= 1000000) {
        return round($num / 1000000, 1) . 'M';
    } elseif ($num >= 1000) {
        return round($num / 1000, 1) . 'K';
    }
    return $num;
}
?>

<div class="page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                
                <!-- Shopee-Style Shop Header -->
                <div class="shop-header-container" style="background: #fff; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); margin-bottom: 25px; overflow: hidden;">
                    <div style="display: flex; flex-wrap: wrap;">
                        <!-- Left Side: Banner with Logo Overlay -->
                        <div style="width: 280px; min-height: 160px; position: relative; background: linear-gradient(135deg, #ee4d2d 0%, #ff6633 100%);">
                            <?php if($shop_banner && file_exists('assets/uploads/'.$shop_banner)): ?>
                                <img src="assets/uploads/<?php echo $shop_banner; ?>" alt="<?php echo $shop_name; ?> Banner" style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0;">
                            <?php endif; ?>
                            <!-- Dark Overlay for readability -->
                            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.3);"></div>
                            
                            <!-- Shop Info Overlay -->
                            <div style="position: relative; z-index: 2; padding: 20px; height: 100%; display: flex; flex-direction: column; justify-content: center;">
                                <div style="display: flex; align-items: center; margin-bottom: 12px;">
                                    <?php if($shop_logo && file_exists('assets/uploads/'.$shop_logo)): ?>
                                        <img src="assets/uploads/<?php echo $shop_logo; ?>" alt="<?php echo $shop_name; ?>" style="width: 70px; height: 70px; border-radius: 50%; border: 3px solid #ee4d2d; object-fit: cover; background: #fff;">
                                    <?php else: ?>
                                        <div style="width: 70px; height: 70px; background-color: #fff; border-radius: 50%; border: 3px solid #ee4d2d; display: flex; align-items: center; justify-content: center;">
                                            <i class="fa fa-store" style="font-size: 28px; color: #ee4d2d;"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div style="margin-left: 12px; color: #fff;">
                                        <h3 style="margin: 0 0 4px 0; font-size: 18px; font-weight: bold; text-shadow: 0 1px 3px rgba(0,0,0,0.3);">
                                            <?php echo htmlspecialchars($shop_name); ?>
                                            <?php 
                                            $perfHelper = new SellerPerformanceHelper($pdo);
                                            echo $perfHelper->renderBadge($seller_id, 'small');
                                            ?>
                                        </h3>
                                        <span style="font-size: 12px;">
                                            <?php if($seller_is_online): ?>
                                                <i class="fa fa-circle" style="color: #4cff4c; font-size: 8px;"></i> <span style="color: #4cff4c;">Online</span>
                                            <?php else: ?>
                                                <i class="fa fa-circle" style="color: #ccc; font-size: 8px;"></i> <span style="opacity: 0.8;">Offline</span>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Transparent Action Buttons -->
                                <div style="display: flex; gap: 8px;">
                                    <button type="button" id="followBtn" 
                                            style="flex: 1; padding: 6px 12px; border-radius: 4px; font-size: 13px; font-weight: 500; cursor: pointer; background: transparent; color: #fff; border: 1px solid rgba(255,255,255,0.8); transition: all 0.2s;"
                                            data-shop-id="<?php echo $shop_id; ?>" 
                                            data-seller-id="<?php echo $seller_id; ?>"
                                            data-following="<?php echo $is_following ? '1' : '0'; ?>">
                                        <i class="fa <?php echo $is_following ? 'fa-check' : 'fa-plus'; ?>"></i> 
                                        <span id="followText"><?php echo $is_following ? 'Following' : 'Follow'; ?></span>
                                    </button>
                                    <?php if(isset($_SESSION['customer'])): ?>
                                        <a href="start-conversation.php?seller_id=<?php echo $seller_id; ?>" style="flex: 1; padding: 6px 12px; border-radius: 4px; font-size: 13px; font-weight: 500; text-align: center; text-decoration: none; background: transparent; color: #fff; border: 1px solid rgba(255,255,255,0.8); transition: all 0.2s;">
                                            <i class="fa fa-comments"></i> Chat
                                        </a>
                                    <?php else: ?>
                                        <a href="login.php" style="flex: 1; padding: 6px 12px; border-radius: 4px; font-size: 13px; font-weight: 500; text-align: center; text-decoration: none; background: transparent; color: #fff; border: 1px solid rgba(255,255,255,0.8); transition: all 0.2s;">
                                            <i class="fa fa-comments"></i> Chat
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Right Side: Statistics Grid -->
                        <div style="flex: 1; padding: 20px 25px; display: flex; flex-wrap: wrap; align-items: center;">
                            <!-- Products -->
                            <div style="width: 50%; padding: 8px 15px; display: flex; align-items: center;">
                                <i class="fa fa-shopping-bag" style="color: #ee4d2d; margin-right: 10px; font-size: 14px;"></i>
                                <span style="color: #888; font-size: 13px;">Products:</span>
                                <span style="color: #ee4d2d; font-weight: 500; margin-left: 5px;"><?php echo formatNumber($total_products); ?></span>
                            </div>
                            
                            <!-- Followers -->
                            <div style="width: 50%; padding: 8px 15px; display: flex; align-items: center;">
                                <i class="fa fa-users" style="color: #ee4d2d; margin-right: 10px; font-size: 14px;"></i>
                                <span style="color: #888; font-size: 13px;">Followers:</span>
                                <span style="color: #ee4d2d; font-weight: 500; margin-left: 5px;" id="followerCount"><?php echo formatNumber($total_followers); ?></span>
                            </div>
                            
                            <!-- Following (placeholder - you can add actual following count if needed) -->
                            <div style="width: 50%; padding: 8px 15px; display: flex; align-items: center;">
                                <i class="fa fa-user-plus" style="color: #ee4d2d; margin-right: 10px; font-size: 14px;"></i>
                                <span style="color: #888; font-size: 13px;">Following:</span>
                                <span style="color: #ee4d2d; font-weight: 500; margin-left: 5px;">0</span>
                            </div>
                            
                            <!-- Rating -->
                            <div style="width: 50%; padding: 8px 15px; display: flex; align-items: center;">
                                <i class="fa fa-star" style="color: #ee4d2d; margin-right: 10px; font-size: 14px;"></i>
                                <span style="color: #888; font-size: 13px;">Rating:</span>
                                <span style="color: #ee4d2d; font-weight: 500; margin-left: 5px;"><?php echo $avg_rating; ?> (<?php echo formatNumber($total_ratings); ?> Rating<?php echo $total_ratings != 1 ? 's' : ''; ?>)</span>
                            </div>
                            
                            <!-- Chat Performance -->
                            <div style="width: 50%; padding: 8px 15px; display: flex; align-items: center;">
                                <i class="fa fa-comments" style="color: #ee4d2d; margin-right: 10px; font-size: 14px;"></i>
                                <span style="color: #888; font-size: 13px;">Chat Performance:</span>
                                <span style="color: <?php echo $response_rate >= 80 ? '#27ae60' : ($response_rate >= 50 ? '#f39c12' : '#e74c3c'); ?>; font-weight: 500; margin-left: 5px;"><?php echo $response_rate; ?>%</span>
                                <span style="color: #888; font-size: 11px; margin-left: 3px;">(<?php echo $avg_response_time; ?>)</span>
                            </div>
                            
                            <!-- Joined -->
                            <div style="width: 50%; padding: 8px 15px; display: flex; align-items: center;">
                                <i class="fa fa-calendar" style="color: #ee4d2d; margin-right: 10px; font-size: 14px;"></i>
                                <span style="color: #888; font-size: 13px;">Joined:</span>
                                <span style="color: #ee4d2d; font-weight: 500; margin-left: 5px;"><?php echo $joined_date; ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shop Description (if exists) -->
                <?php if($shop_description): ?>
                <div style="background: #fff; border-radius: 8px; padding: 15px 20px; margin-bottom: 20px; box-shadow: 0 1px 4px rgba(0,0,0,0.08);">
                    <p style="color: #333; line-height: 1.6; margin: 0; font-size: 14px;">
                        <?php echo strlen($shop_description) > 300 ? htmlspecialchars(substr($shop_description, 0, 300)) . '...' : htmlspecialchars($shop_description); ?>
                    </p>
                </div>
                <?php endif; ?>
                
                <!-- Contact & Social Info Bar -->
                <div style="background: #fff; padding: 15px 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;">
                    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
                        <?php if($shop_address): ?>
                            <span style="color: #666; font-size: 13px;"><i class="fa fa-map-marker" style="color: #ee4d2d;"></i> <?php echo htmlspecialchars($shop_address); ?><?php if($shop_city) echo ', ' . htmlspecialchars($shop_city); ?></span>
                        <?php endif; ?>
                        <?php if($shop_phone): ?>
                            <span style="color: #666; font-size: 13px;"><i class="fa fa-phone" style="color: #ee4d2d;"></i> <?php echo htmlspecialchars($shop_phone); ?></span>
                        <?php endif; ?>
                        <?php if($shop_email): ?>
                            <span style="color: #666; font-size: 13px;"><i class="fa fa-envelope" style="color: #ee4d2d;"></i> <?php echo htmlspecialchars($shop_email); ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Social Media Links -->
                    <?php if($shop_facebook || $shop_twitter || $shop_instagram || $shop_youtube): ?>
                        <div class="social-links" style="display: flex; gap: 10px;">
                            <?php if($shop_facebook): ?>
                                <a href="<?php echo $shop_facebook; ?>" target="_blank" style="color: #3b5998;"><i class="fa fa-facebook fa-lg"></i></a>
                            <?php endif; ?>
                            <?php if($shop_twitter): ?>
                                <a href="<?php echo $shop_twitter; ?>" target="_blank" style="color: #1da1f2;"><i class="fa fa-twitter fa-lg"></i></a>
                            <?php endif; ?>
                            <?php if($shop_instagram): ?>
                                <a href="<?php echo $shop_instagram; ?>" target="_blank" style="color: #e4405f;"><i class="fa fa-instagram fa-lg"></i></a>
                            <?php endif; ?>
                            <?php if($shop_youtube): ?>
                                <a href="<?php echo $shop_youtube; ?>" target="_blank" style="color: #ff0000;"><i class="fa fa-youtube fa-lg"></i></a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Shop Vouchers Section -->
                <?php
                // Get active vouchers from this seller
                $now = date('Y-m-d H:i:s');
                $stmt = $pdo->prepare("SELECT v.*, 
                                       (SELECT COUNT(*) FROM tbl_customer_vouchers cv 
                                        WHERE cv.voucher_id = v.voucher_id AND cv.cust_id = ?) as is_claimed
                                       FROM tbl_vouchers v 
                                       WHERE v.seller_id = ? 
                                       AND v.is_active = 1 
                                       AND v.start_date <= ? 
                                       AND v.end_date >= ?
                                       AND (v.usage_limit IS NULL OR v.used_count < v.usage_limit)
                                       ORDER BY v.discount_value DESC
                                       LIMIT 6");
                $cust_id_for_vouchers = isset($_SESSION['customer']['cust_id']) ? $_SESSION['customer']['cust_id'] : 0;
                $stmt->execute([$cust_id_for_vouchers, $seller_id, $now, $now]);
                $shop_vouchers = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                // Check if customer is the owner of this shop (seller-customer link)
                $is_own_shop = false;
                if($cust_id_for_vouchers > 0) {
                    $stmt_own = $pdo->prepare("SELECT seller_id FROM tbl_seller WHERE customer_id = ?");
                    $stmt_own->execute([$cust_id_for_vouchers]);
                    $linked_seller = $stmt_own->fetch(PDO::FETCH_ASSOC);
                    if($linked_seller && $linked_seller['seller_id'] == $seller_id) {
                        $is_own_shop = true;
                    }
                }
                
                if(count($shop_vouchers) > 0 && !$is_own_shop):
                ?>
                <div style="background: linear-gradient(135deg, #fff5f5 0%, #fff 100%); border: 1px solid #ffcdd2; border-radius: 10px; padding: 20px; margin-bottom: 25px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                        <h4 style="margin: 0; color: #e53935; font-size: 18px;">
                            <i class="fa fa-ticket"></i> Shop Vouchers
                        </h4>
                        <span style="color: #888; font-size: 13px;"><?php echo count($shop_vouchers); ?> voucher<?php echo count($shop_vouchers) > 1 ? 's' : ''; ?> available</span>
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                        <?php foreach($shop_vouchers as $voucher): 
                        $discount_text = $voucher['discount_type'] == 'percentage' 
                            ? number_format($voucher['discount_value'], 0) . '% OFF'
                            : '₱' . number_format($voucher['discount_value'], 0) . ' OFF';
                        ?>
                        <div style="flex: 1; min-width: 280px; max-width: calc(33.33% - 10px); background: #fff; border: 1px dashed #e53935; border-radius: 8px; padding: 15px; display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px;">
                                    <span style="background: #e53935; color: #fff; padding: 4px 12px; border-radius: 4px; font-weight: bold; font-size: 13px;">
                                        <?php echo $discount_text; ?>
                                    </span>
                                </div>
                                <div style="font-weight: 500; color: #333; font-size: 14px; margin-bottom: 3px;">
                                    <?php echo htmlspecialchars($voucher['voucher_name']); ?>
                                </div>
                                <div style="font-size: 11px; color: #888;">
                                    <?php if($voucher['min_purchase'] > 0): ?>
                                        Min ₱<?php echo number_format($voucher['min_purchase'], 0); ?>
                                    <?php else: ?>
                                        No minimum
                                    <?php endif; ?>
                                    • Valid until <?php echo date('M d', strtotime($voucher['end_date'])); ?>
                                </div>
                            </div>
                            <div>
                                <?php if($voucher['is_claimed']): ?>
                                    <button class="btn btn-sm" style="background: #4caf50; color: #fff; border: none; cursor: default; border-radius: 20px; padding: 6px 15px;" disabled>
                                        <i class="fa fa-check"></i> Claimed
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-claim-voucher" 
                                            data-voucher-id="<?php echo $voucher['voucher_id']; ?>"
                                            style="background: #e53935; color: #fff; border: none; border-radius: 20px; padding: 6px 15px;">
                                        <i class="fa fa-hand-pointer-o"></i> Claim
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div style="font-size: 12px; color: #888; margin-top: 12px; text-align: center;">
                        <i class="fa fa-info-circle"></i> Claim vouchers and use them at checkout for discounts on this shop's products
                    </div>
                </div>
                <?php endif; ?>

                <!-- AI Shop Review Summary -->
                <?php
                // Get seller reviews from tbl_seller_reviews
                $reviewStmt = $pdo->prepare("SELECT * FROM tbl_seller_reviews WHERE seller_id = ? AND status = 'active' ORDER BY created_at DESC");
                $reviewStmt->execute([$seller_id]);
                $sellerReviews = $reviewStmt->fetchAll(PDO::FETCH_ASSOC);
                $reviewCount = count($sellerReviews);
                
                // Calculate average rating
                $avgRating = 0;
                if ($reviewCount > 0) {
                    $totalRating = array_sum(array_column($sellerReviews, 'rating'));
                    $avgRating = round($totalRating / $reviewCount, 1);
                }
                
                // Get AI Summary if exists
                $aiSummary = null;
                if ($reviewCount >= 3) {
                    require_once('admin/inc/AIReviewSummarizer.php');
                    $aiSummarizer = new AIReviewSummarizer($pdo);
                    $aiSummary = $aiSummarizer->getSellerSummary($seller_id);
                }
                ?>
                
                <div class="ai-review-section" style="background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); margin-bottom: 25px; overflow: hidden;">
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 15px 20px; display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; color: #fff;">
                            <i class="fa fa-magic" style="font-size: 20px; margin-right: 10px;"></i>
                            <span style="font-size: 16px; font-weight: 600;">AI Shop Review Summary</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="color: #fff; font-size: 14px;">
                                <i class="fa fa-star" style="color: #ffd700;"></i> 
                                <strong><?php echo $avgRating; ?></strong> 
                                <span style="opacity: 0.8;">(<?php echo $reviewCount; ?> reviews)</span>
                            </div>
                            <?php if ($reviewCount >= 3): ?>
                            <button type="button" id="generateAiSummaryBtn" class="btn btn-sm" 
                                    style="background: rgba(255,255,255,0.2); color: #fff; border: 1px solid rgba(255,255,255,0.4); border-radius: 20px; padding: 5px 15px; font-size: 12px;"
                                    data-seller-id="<?php echo $seller_id; ?>">
                                <i class="fa fa-refresh"></i> Generate
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div style="padding: 20px;">
                        <?php if ($reviewCount < 3): ?>
                            <div style="text-align: center; color: #888; padding: 30px;">
                                <i class="fa fa-info-circle" style="font-size: 32px; margin-bottom: 10px; color: #ddd;"></i>
                                <p style="margin: 0;">At least 3 shop reviews are needed to generate an AI summary.</p>
                                <p style="margin: 5px 0 0 0; font-size: 13px; color: #aaa;">Current reviews: <?php echo $reviewCount; ?></p>
                            </div>
                        <?php elseif ($aiSummary && !empty($aiSummary['summary_content'])): ?>
                            <div id="aiSummaryContent">
                                <?php 
                                $summaryData = json_decode($aiSummary['summary_content'], true);
                                if ($summaryData): 
                                ?>
                                    <!-- Sentiment & Overall -->
                                    <div style="display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 20px;">
                                        <div style="flex: 1; min-width: 200px; background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); border-radius: 8px; padding: 15px;">
                                            <div style="font-size: 12px; color: #388e3c; margin-bottom: 5px; font-weight: 600;">OVERALL SENTIMENT</div>
                                            <div style="font-size: 18px; color: #2e7d32; font-weight: bold;">
                                                <?php echo htmlspecialchars($summaryData['sentiment'] ?? 'Positive'); ?>
                                            </div>
                                        </div>
                                        <div style="flex: 2; min-width: 300px; background: #f8f9fa; border-radius: 8px; padding: 15px;">
                                            <div style="font-size: 12px; color: #666; margin-bottom: 5px; font-weight: 600;">SUMMARY</div>
                                            <div style="font-size: 14px; color: #333; line-height: 1.6;">
                                                <?php echo htmlspecialchars($summaryData['summary'] ?? $aiSummary['summary_content']); ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Pros & Cons -->
                                    <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                                        <?php if (!empty($summaryData['pros'])): ?>
                                        <div style="flex: 1; min-width: 200px; background: #e3f2fd; border-radius: 8px; padding: 15px;">
                                            <div style="font-size: 12px; color: #1565c0; margin-bottom: 10px; font-weight: 600;">
                                                <i class="fa fa-thumbs-up"></i> PROS
                                            </div>
                                            <ul style="margin: 0; padding-left: 18px; color: #333; font-size: 13px;">
                                                <?php foreach ((array)$summaryData['pros'] as $pro): ?>
                                                    <li style="margin-bottom: 5px;"><?php echo htmlspecialchars($pro); ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($summaryData['cons'])): ?>
                                        <div style="flex: 1; min-width: 200px; background: #fce4ec; border-radius: 8px; padding: 15px;">
                                            <div style="font-size: 12px; color: #c62828; margin-bottom: 10px; font-weight: 600;">
                                                <i class="fa fa-thumbs-down"></i> CONS
                                            </div>
                                            <ul style="margin: 0; padding-left: 18px; color: #333; font-size: 13px;">
                                                <?php foreach ((array)$summaryData['cons'] as $con): ?>
                                                    <li style="margin-bottom: 5px;"><?php echo htmlspecialchars($con); ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <!-- Plain text summary -->
                                    <div style="background: #f8f9fa; border-radius: 8px; padding: 20px; line-height: 1.7; color: #333;">
                                        <?php echo nl2br(htmlspecialchars($aiSummary['summary_content'])); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div id="aiSummaryContent" style="text-align: center; color: #888; padding: 30px;">
                                <i class="fa fa-magic" style="font-size: 32px; margin-bottom: 10px; color: #ddd;"></i>
                                <p style="margin: 0;">Click "Generate" to create an AI summary of shop reviews.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Shop Products -->
                <div class="shop-products">
                    <h2 style="margin-bottom: 30px; color: #333;">Our Products</h2>
                    
                    <!-- Product Categories Filter -->
                    <div class="category-filter" style="margin-bottom: 30px;">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-primary active" onclick="filterProducts('all')">All Products</button>
                            <?php
                            // Get categories for this shop's products
                            $statement = $pdo->prepare("SELECT DISTINCT t4.tcat_id, t4.tcat_name 
                                                       FROM tbl_product t1
                                                       JOIN tbl_end_category t2 ON t1.ecat_id = t2.ecat_id
                                                       JOIN tbl_mid_category t3 ON t2.mcat_id = t3.mcat_id
                                                       JOIN tbl_top_category t4 ON t3.tcat_id = t4.tcat_id
                                                       WHERE t1.seller_id = ? AND t1.p_is_active = 1 
                                                         AND (t1.p_approval_status = 'approved' OR t1.p_approval_status IS NULL)
                                                       ORDER BY t4.tcat_name");
                            $statement->execute(array($seller_id));
                            $categories = $statement->fetchAll(PDO::FETCH_ASSOC);
                            foreach($categories as $cat):
                            ?>
                                <button type="button" class="btn btn-outline-primary" onclick="filterProducts('<?php echo $cat['tcat_id']; ?>')"><?php echo htmlspecialchars($cat['tcat_name']); ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div class="row" id="products-container">
                        <?php
                        $statement = $pdo->prepare("SELECT p.*, t2.ecat_name, t3.mcat_name, t4.tcat_name, t4.tcat_id
                                                   FROM tbl_product p
                                                   JOIN tbl_end_category t2 ON p.ecat_id = t2.ecat_id
                                                   JOIN tbl_mid_category t3 ON t2.mcat_id = t3.mcat_id
                                                   JOIN tbl_top_category t4 ON t3.tcat_id = t4.tcat_id
                                                   WHERE p.seller_id = ? AND p.p_is_active = 1
                                                     AND (p.p_approval_status = 'approved' OR p.p_approval_status IS NULL)
                                                   ORDER BY p.p_id DESC");
                        $statement->execute(array($seller_id));
                        $products = $statement->fetchAll(PDO::FETCH_ASSOC);
                        
                        foreach($products as $product):
                        ?>
                        <div class="col-lg-2 col-md-3 col-sm-4 col-xs-6 product-item" data-category="<?php echo $product['tcat_id']; ?>" style="margin-bottom: 20px; padding: 8px;">
                            <div class="product" style="border: 1px solid #ddd; border-radius: 6px; overflow: hidden; transition: transform 0.3s;">
                                <div class="product-thumb-holder">
                                    <a href="product.php?id=<?php echo $product['p_id']; ?>">
                                        <img src="assets/uploads/<?php echo htmlspecialchars($product['p_featured_photo']); ?>" alt="<?php echo htmlspecialchars($product['p_name']); ?>" style="width: 100%; height: 150px; object-fit: cover;">
                                    </a>
                                </div>
                                <div class="product-content" style="padding: 10px;">
                                    <h3 style="font-size: 13px; margin-bottom: 5px; line-height: 1.3; height: 34px; overflow: hidden;">
                                        <a href="product.php?id=<?php echo $product['p_id']; ?>" style="color: #333; text-decoration: none;">
                                            <?php echo htmlspecialchars($product['p_name']); ?>
                                        </a>
                                    </h3>
                                    <div class="product-price" style="margin-bottom: 5px;">
                                        <?php if($product['p_old_price'] != ''): ?>
                                            <del style="color: #999; font-size: 11px;">P<?php echo number_format($product['p_old_price'], 2); ?></del>
                                        <?php endif; ?>
                                        <span style="color: #e74c3c; font-weight: bold; font-size: 14px;">P<?php echo number_format($product['p_current_price'], 2); ?></span>
                                    </div>
                                    <div class="product-category" style="color: #666; font-size: 10px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?php echo htmlspecialchars($product['tcat_name']); ?> &gt; <?php echo htmlspecialchars($product['mcat_name']); ?> &gt; <?php echo htmlspecialchars($product['ecat_name']); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if(empty($products)): ?>
                    <div class="text-center" style="padding: 50px;">
                        <h3 style="color: #999;">No products available in this shop yet.</h3>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Business Hours Section -->
                <?php if($business_hours_array): 
                    // Determine if currently open
                    $current_day = strtolower(date('l'));
                    $current_time = date('H:i');
                    $is_currently_open = false;
                    
                    if(isset($business_hours_array[$current_day]) && $business_hours_array[$current_day]['is_open']) {
                        $open_time = $business_hours_array[$current_day]['open'];
                        $close_time = $business_hours_array[$current_day]['close'];
                        if($current_time >= $open_time && $current_time <= $close_time) {
                            $is_currently_open = true;
                        }
                    }
                ?>
                <div class="shop-hours" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
                    <h3 style="margin-bottom: 20px; color: #333;">
                        <i class="fa fa-clock-o"></i> Business Hours
                        <?php if($is_currently_open): ?>
                            <span class="label" style="background: #27ae60; color: #fff; padding: 5px 10px; border-radius: 5px; font-size: 12px; margin-left: 10px;">Currently Open</span>
                        <?php else: ?>
                            <span class="label" style="background: #e74c3c; color: #fff; padding: 5px 10px; border-radius: 5px; font-size: 12px; margin-left: 10px;">Currently Closed</span>
                        <?php endif; ?>
                    </h3>
                    <div class="row">
                        <?php
                        $days = array('monday' => 'Monday', 'tuesday' => 'Tuesday', 'wednesday' => 'Wednesday', 'thursday' => 'Thursday', 'friday' => 'Friday', 'saturday' => 'Saturday', 'sunday' => 'Sunday');
                        foreach($days as $day_key => $day_name):
                            $day_data = isset($business_hours_array[$day_key]) ? $business_hours_array[$day_key] : null;
                            $is_today = ($day_key == $current_day);
                        ?>
                        <div class="col-md-6 col-lg-4" style="margin-bottom: 10px;">
                            <div style="padding: 10px; background: <?php echo $is_today ? '#e8f5e9' : '#f8f9fa'; ?>; border-radius: 5px; <?php echo $is_today ? 'border-left: 4px solid #27ae60;' : ''; ?>">
                                <strong><?php echo $day_name; ?><?php echo $is_today ? ' (Today)' : ''; ?></strong><br>
                                <?php if($day_data && $day_data['is_open']): ?>
                                    <span style="color: #27ae60;"><?php echo date('g:i A', strtotime($day_data['open'])); ?> - <?php echo date('g:i A', strtotime($day_data['close'])); ?></span>
                                <?php else: ?>
                                    <span style="color: #999;">Closed</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Shop Policies Section -->
                <?php if($return_policy || $shipping_policy): ?>
                <div class="shop-policies" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
                    <h3 style="margin-bottom: 20px; color: #333;"><i class="fa fa-file-text-o"></i> Shop Policies</h3>
                    
                    <?php if($return_policy): ?>
                    <div class="policy-section" style="margin-bottom: 25px;">
                        <h4 style="color: #555; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #eee;">
                            <i class="fa fa-undo"></i> Return Policy
                        </h4>
                        <div style="color: #666; line-height: 1.8;">
                            <?php echo $return_policy; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($shipping_policy): ?>
                    <div class="policy-section">
                        <h4 style="color: #555; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #eee;">
                            <i class="fa fa-truck"></i> Shipping Policy
                        </h4>
                        <div style="color: #666; line-height: 1.8;">
                            <?php echo $shipping_policy; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<script>
function filterProducts(category) {
    // Remove active class from all buttons
    document.querySelectorAll('.btn-group .btn').forEach(btn => {
        btn.classList.remove('active');
        btn.classList.add('btn-outline-primary');
        btn.classList.remove('btn-primary');
    });
    
    // Add active class to clicked button
    event.target.classList.add('active');
    event.target.classList.remove('btn-outline-primary');
    event.target.classList.add('btn-primary');
    
    // Show/hide products
    document.querySelectorAll('.product-item').forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Add hover effects
document.querySelectorAll('.product').forEach(product => {
    product.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px)';
        this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.2)';
    });
    
    product.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = 'none';
    });
});
</script>

<style>
.btn-group .btn {
    margin-right: 5px;
    margin-bottom: 5px;
}

.product-item {
    transition: all 0.3s ease;
}

.social-links a {
    transition: transform 0.3s ease;
}

.social-links a:hover {
    transform: scale(1.2);
}

#followBtn {
    transition: all 0.3s ease;
}

#followBtn:hover {
    transform: scale(1.02);
    opacity: 0.9;
}

.seller-stats {
    transition: all 0.3s ease;
}

@media (max-width: 768px) {
    .shop-header .col-md-4,
    .shop-header .col-md-8 {
        text-align: center;
        margin-bottom: 20px;
    }
    
    .shop-header .col-md-4 > div {
        flex-direction: column !important;
        text-align: center;
    }
    
    .shop-header .col-md-4 > div > div {
        margin-left: 0 !important;
        margin-top: 10px;
    }
    
    .seller-stats {
        flex-direction: column !important;
    }
    
    .seller-stats > div {
        border-left: none !important;
        border-bottom: 1px solid rgba(255,255,255,0.2);
        padding: 15px !important;
    }
    
    .seller-stats > div:last-child {
        border-bottom: none;
    }
    
    .category-filter {
        text-align: center;
    }
}
</style>

<script>
// Follow Button Functionality
document.addEventListener('DOMContentLoaded', function() {
    const followBtn = document.getElementById('followBtn');
    if (followBtn) {
        followBtn.addEventListener('click', function() {
            const shopId = this.dataset.shopId;
            const sellerId = this.dataset.sellerId;
            const isFollowing = this.dataset.following === '1';
            const action = isFollowing ? 'unfollow' : 'follow';
            
            // Disable button while processing
            this.disabled = true;
            
            fetch('ajax-follow-shop.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=${action}&shop_id=${shopId}&seller_id=${sellerId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update UI
                    if (data.is_following) {
                        followBtn.dataset.following = '1';
                        followBtn.innerHTML = '<i class="fa fa-check"></i> <span id="followText">Following</span>';
                        followBtn.style.background = '#fff';
                        followBtn.style.color = '#ee4d2d';
                    } else {
                        followBtn.dataset.following = '0';
                        followBtn.innerHTML = '<i class="fa fa-plus"></i> <span id="followText">Follow</span>';
                        followBtn.style.background = 'transparent';
                        followBtn.style.color = '#fff';
                    }
                    
                    // Update follower count
                    const followerCountEl = document.getElementById('followerCount');
                    if (followerCountEl) {
                        followerCountEl.textContent = formatNumber(data.follower_count);
                    }
                } else {
                    if (data.require_login) {
                        if (confirm('Please login to follow shops. Go to login page?')) {
                            window.location.href = 'login.php';
                        }
                    } else {
                        alert(data.message || 'An error occurred');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            })
            .finally(() => {
                followBtn.disabled = false;
            });
        });
    }
    
    function formatNumber(num) {
        if (num >= 1000000) {
            return (num / 1000000).toFixed(1) + 'M';
        } else if (num >= 1000) {
            return (num / 1000).toFixed(1) + 'K';
        }
        return num;
    }
    
    // Generate AI Summary button handler
    const generateBtn = document.getElementById('generateAiSummaryBtn');
    if (generateBtn) {
        generateBtn.addEventListener('click', function() {
            const sellerId = this.dataset.sellerId;
            const btn = this;
            const originalHtml = btn.innerHTML;
            
            // Show loading state
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Generating...';
            
            fetch('ajax-generate-seller-summary.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `seller_id=${sellerId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload page to show new summary
                    location.reload();
                } else {
                    alert(data.message || 'Failed to generate summary');
                    btn.innerHTML = originalHtml;
                    btn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            });
        });
    }
});
</script>

<!-- Voucher Claim Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-claim-voucher').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var voucherId = btn.getAttribute('data-voucher-id');
            var originalHtml = btn.innerHTML;

            // Show loading
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';

            var formData = new FormData();
            formData.append('voucher_id', voucherId);

            fetch('ajax-claim-voucher.php', {
                method: 'POST',
                body: formData
            })
            .then(function(res) { return res.json(); })
            .then(function(response) {
                if(response.success) {
                    btn.classList.remove('btn-claim-voucher');
                    btn.style.background = '#4caf50';
                    btn.innerHTML = '<i class="fa fa-check"></i> Claimed';
                    btn.disabled = true;
                    alert(response.message);
                } else {
                    if(response.require_login) {
                        if(confirm('Please login to claim vouchers. Go to login page?')) {
                            window.location.href = 'login.php';
                        } else {
                            btn.disabled = false;
                            btn.innerHTML = originalHtml;
                        }
                    } else if(response.already_claimed) {
                        btn.style.background = '#4caf50';
                        btn.innerHTML = '<i class="fa fa-check"></i> Claimed';
                        btn.disabled = true;
                    } else {
                        alert(response.error || 'An error occurred.');
                        btn.disabled = false;
                        btn.innerHTML = originalHtml;
                    }
                }
            })
            .catch(function() {
                alert('An error occurred. Please try again.');
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        });
    });
});
</script>

<?php require_once('footer.php'); ?>
