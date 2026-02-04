<?php require_once('header.php'); ?>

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
?>

<div class="page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                
                <!-- Shop Header with Banner -->
                <?php if($shop_banner && file_exists('assets/uploads/'.$shop_banner)): ?>
                <div class="shop-banner" style="margin-bottom: 30px;">
                    <img src="assets/uploads/<?php echo $shop_banner; ?>" alt="<?php echo $shop_name; ?> Banner" style="width: 100%; max-height: 300px; object-fit: cover; border-radius: 10px;">
                </div>
                <?php endif; ?>

                <!-- Shop Information -->
                <div class="shop-header" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
                    <div class="row">
                        <div class="col-md-3">
                            <?php if($shop_logo && file_exists('assets/uploads/'.$shop_logo)): ?>
                                <img src="assets/uploads/<?php echo $shop_logo; ?>" alt="<?php echo $shop_name; ?>" style="width: 100%; max-width: 200px; border-radius: 10px;">
                            <?php else: ?>
                                <div style="width: 200px; height: 200px; background-color: #f0f0f0; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa fa-store" style="font-size: 64px; color: #ccc;"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-9">
                            <h1 style="color: #333; margin-bottom: 15px;"><?php echo $shop_name; ?></h1>
                            <?php if($seller_name): ?>
                                <p style="color: #666; font-size: 16px; margin-bottom: 10px;"><strong>Owner:</strong> <?php echo $seller_name; ?></p>
                            <?php endif; ?>
                            <?php if($shop_description): ?>
                                <p style="color: #666; line-height: 1.6; margin-bottom: 20px;"><?php echo $shop_description; ?></p>
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <?php if($shop_address): ?>
                                        <p><i class="fa fa-map-marker"></i> <strong>Address:</strong><br>
                                        <?php echo $shop_address; ?>
                                        <?php if($shop_city) echo ', '.$shop_city; ?>
                                        <?php if($shop_state) echo ', '.$shop_state; ?>
                                        <?php if($shop_country) echo ', '.$shop_country; ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <?php if($shop_phone): ?>
                                        <p><i class="fa fa-phone"></i> <strong>Phone:</strong> <?php echo $shop_phone; ?></p>
                                    <?php endif; ?>
                                    
                                    <?php if($shop_email): ?>
                                        <p><i class="fa fa-envelope"></i> <strong>Email:</strong> <?php echo $shop_email; ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <!-- Social Media Links -->
                                    <?php if($shop_facebook || $shop_twitter || $shop_instagram || $shop_youtube): ?>
                                        <p><strong>Follow Us:</strong></p>
                                        <div class="social-links">
                                            <?php if($shop_facebook): ?>
                                                <a href="<?php echo $shop_facebook; ?>" target="_blank" style="margin-right: 10px; color: #3b5998;"><i class="fa fa-facebook fa-2x"></i></a>
                                            <?php endif; ?>
                                            <?php if($shop_twitter): ?>
                                                <a href="<?php echo $shop_twitter; ?>" target="_blank" style="margin-right: 10px; color: #1da1f2;"><i class="fa fa-twitter fa-2x"></i></a>
                                            <?php endif; ?>
                                            <?php if($shop_instagram): ?>
                                                <a href="<?php echo $shop_instagram; ?>" target="_blank" style="margin-right: 10px; color: #e4405f;"><i class="fa fa-instagram fa-2x"></i></a>
                                            <?php endif; ?>
                                            <?php if($shop_youtube): ?>
                                                <a href="<?php echo $shop_youtube; ?>" target="_blank" style="margin-right: 10px; color: #ff0000;"><i class="fa fa-youtube fa-2x"></i></a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Seller Reviews Summary -->
                <?php
                // Get seller reviews
                $reviewStmt = $pdo->prepare("SELECT * FROM tbl_seller_reviews WHERE seller_id = ? AND status = 'active' ORDER BY created_at DESC");
                $reviewStmt->execute([$seller_id]);
                $sellerReviews = $reviewStmt->fetchAll(PDO::FETCH_ASSOC);
                $reviewCount = count($sellerReviews);
                
                if ($reviewCount > 0):
                    // Calculate average rating
                    $totalRating = array_sum(array_column($sellerReviews, 'rating'));
                    $avgRating = $reviewCount > 0 ? round($totalRating / $reviewCount, 1) : 0;
                    
                    // Get AI Summary
                    $aiSummary = null;
                    if ($reviewCount >= 3) {
                        require_once('admin/inc/AIReviewSummarizer.php');
                        $aiSummarizer = new AIReviewSummarizer($pdo);
                        $aiSummary = $aiSummarizer->getSellerSummary($seller_id);
                    }
                ?>
                <div class="seller-reviews-section" style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
                    <h3 style="margin-bottom: 20px; color: #333;"><i class="fa fa-star"></i> Seller Reviews</h3>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div style="text-align: center; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                                <div style="font-size: 48px; color: #f1c40f; font-weight: bold;"><?php echo $avgRating; ?></div>
                                <div style="color: #f1c40f; margin-bottom: 10px;">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fa <?php echo $i <= round($avgRating) ? 'fa-star' : 'fa-star-o'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <div style="color: #666;">Based on <?php echo $reviewCount; ?> reviews</div>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <?php if ($aiSummary && !empty($aiSummary['summary_content'])): ?>
                            <div class="ai-summary-card" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); border-radius: 12px; padding: 20px; margin-bottom: 15px;">
                                <div style="display: flex; align-items: center; margin-bottom: 10px;">
                                    <i class="fa fa-magic" style="font-size: 18px; color: #667eea; margin-right: 10px;"></i>
                                    <strong style="color: #333;">AI Review Summary</strong>
                                </div>
                                <div style="background: white; padding: 12px; border-radius: 8px; line-height: 1.6;">
                                    <?php echo nl2br(htmlspecialchars($aiSummary['summary_content'])); ?>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Recent Reviews -->
                            <div class="recent-reviews">
                                <strong>Recent Reviews:</strong>
                                <?php 
                                $displayReviews = array_slice($sellerReviews, 0, 3);
                                foreach ($displayReviews as $review):
                                    $custStmt = $pdo->prepare("SELECT cust_name FROM tbl_customer WHERE cust_id = ?");
                                    $custStmt->execute([$review['cust_id']]);
                                    $customer = $custStmt->fetch(PDO::FETCH_ASSOC);
                                ?>
                                <div style="background: #f8f9fa; padding: 12px; border-radius: 8px; margin: 10px 0;">
                                    <div style="color: #f1c40f; margin-bottom: 5px;">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fa <?php echo $i <= $review['rating'] ? 'fa-star' : 'fa-star-o'; ?>"></i>
                                        <?php endfor; ?>
                                        <span style="color: #999; font-size: 12px; margin-left: 10px;">
                                            by <?php echo htmlspecialchars($customer['cust_name'] ?? 'Customer'); ?>
                                        </span>
                                    </div>
                                    <div style="color: #666;"><?php echo htmlspecialchars($review['comment'] ?: 'No comment'); ?></div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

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
                        <div class="col-md-4 col-sm-6 product-item" data-category="<?php echo $product['tcat_id']; ?>" style="margin-bottom: 30px;">
                            <div class="product" style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden; transition: transform 0.3s;">
                                <div class="product-thumb-holder">
                                    <a href="product.php?id=<?php echo $product['p_id']; ?>">
                                        <img src="assets/uploads/<?php echo htmlspecialchars($product['p_featured_photo']); ?>" alt="<?php echo htmlspecialchars($product['p_name']); ?>" style="width: 100%; height: 250px; object-fit: cover;">
                                    </a>
                                </div>
                                <div class="product-content" style="padding: 15px;">
                                    <h3 style="font-size: 16px; margin-bottom: 10px;">
                                        <a href="product.php?id=<?php echo $product['p_id']; ?>" style="color: #333; text-decoration: none;">
                                            <?php echo htmlspecialchars($product['p_name']); ?>
                                        </a>
                                    </h3>
                                    <div class="product-price" style="margin-bottom: 10px;">
                                        <?php if($product['p_old_price'] != ''): ?>
                                            <del style="color: #999;">P<?php echo number_format($product['p_old_price'], 2); ?></del>
                                        <?php endif; ?>
                                        <span style="color: #e74c3c; font-weight: bold; font-size: 18px;">P<?php echo number_format($product['p_current_price'], 2); ?></span>
                                    </div>
                                    <div class="product-category" style="color: #666; font-size: 12px;">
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

@media (max-width: 768px) {
    .shop-header .col-md-3,
    .shop-header .col-md-9 {
        text-align: center;
        margin-bottom: 20px;
    }
    
    .category-filter {
        text-align: center;
    }
}
</style>

<?php require_once('footer.php'); ?>
