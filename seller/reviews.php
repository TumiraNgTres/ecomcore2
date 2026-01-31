<?php require_once('header.php'); ?>

<?php
/**
 * Seller Reviews Dashboard
 * Shows all reviews for this seller's products and shop
 */

require_once('../admin/inc/AIReviewSummarizer.php');

$seller_id = $_SESSION['seller']['seller_id'];
$summarizer = new AIReviewSummarizer($pdo);

// Get overall seller stats
$stmt = $pdo->prepare("
    SELECT 
        COUNT(*) as total_reviews,
        AVG(rating) as avg_rating,
        SUM(CASE WHEN rating >= 4 THEN 1 ELSE 0 END) as positive_reviews
    FROM tbl_seller_reviews
    WHERE seller_id = ? AND status = 'active'
");
$stmt->execute([$seller_id]);
$seller_stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Get product review stats
$stmt = $pdo->prepare("
    SELECT 
        COUNT(r.rt_id) as total_reviews,
        AVG(r.rating) as avg_rating
    FROM tbl_rating r
    JOIN tbl_product p ON r.p_id = p.p_id
    WHERE p.seller_id = ? AND (r.status IS NULL OR r.status = 'active')
");
$stmt->execute([$seller_id]);
$product_stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Get AI summary for seller
$seller_summary = $summarizer->getSummary('seller', $seller_id);

// Get recent seller reviews
$stmt = $pdo->prepare("
    SELECT r.*, c.cust_name
    FROM tbl_seller_reviews r
    LEFT JOIN tbl_customer c ON r.cust_id = c.cust_id
    WHERE r.seller_id = ? AND r.status = 'active'
    ORDER BY r.created_at DESC
    LIMIT 20
");
$stmt->execute([$seller_id]);
$seller_reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get recent product reviews
$stmt = $pdo->prepare("
    SELECT r.*, c.cust_name, p.p_name
    FROM tbl_rating r
    JOIN tbl_product p ON r.p_id = p.p_id
    LEFT JOIN tbl_customer c ON r.cust_id = c.cust_id
    WHERE p.seller_id = ? AND (r.status IS NULL OR r.status = 'active')
    ORDER BY r.rt_id DESC
    LIMIT 20
");
$stmt->execute([$seller_id]);
$product_reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="content-header">
    <h1><i class="fa fa-star"></i> Reviews Dashboard</h1>
</section>

<section class="content">
    <!-- Stats Boxes -->
    <div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="info-box bg-green">
                <span class="info-box-icon"><i class="fa fa-store"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Shop Rating</span>
                    <span class="info-box-number">
                        <?php echo number_format($seller_stats['avg_rating'] ?: 0, 1); ?> / 5
                    </span>
                    <span class="progress-description">
                        <?php echo $seller_stats['total_reviews'] ?: 0; ?> reviews
                    </span>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6">
            <div class="info-box bg-aqua">
                <span class="info-box-icon"><i class="fa fa-box"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Product Rating</span>
                    <span class="info-box-number">
                        <?php echo number_format($product_stats['avg_rating'] ?: 0, 1); ?> / 5
                    </span>
                    <span class="progress-description">
                        <?php echo $product_stats['total_reviews'] ?: 0; ?> reviews
                    </span>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6">
            <div class="info-box bg-yellow">
                <span class="info-box-icon"><i class="fa fa-thumbs-up"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Positive Reviews</span>
                    <span class="info-box-number">
                        <?php 
                        $total = ($seller_stats['total_reviews'] ?: 0) + ($product_stats['total_reviews'] ?: 0);
                        $positive_pct = $total > 0 ? (($seller_stats['positive_reviews'] ?: 0) / $total) * 100 : 0;
                        echo number_format($positive_pct, 0); 
                        ?>%
                    </span>
                    <span class="progress-description">4+ star ratings</span>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6">
            <div class="info-box bg-purple">
                <span class="info-box-icon"><i class="fa fa-robot"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">AI Sentiment</span>
                    <span class="info-box-number">
                        <?php echo ucfirst($seller_summary['sentiment'] ?? 'N/A'); ?>
                    </span>
                    <span class="progress-description">Based on analysis</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- AI Summary Card -->
    <?php if ($seller_summary): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="box" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <div class="box-header">
                    <h3 class="box-title"><i class="fa fa-robot"></i> AI Review Summary</h3>
                </div>
                <div class="box-body">
                    <p style="font-size: 16px;"><?php echo htmlspecialchars($seller_summary['summary']); ?></p>
                    
                    <div class="row" style="margin-top: 15px;">
                        <?php if (!empty($seller_summary['pros'])): ?>
                        <div class="col-md-6">
                            <h4><i class="fa fa-check-circle"></i> What Customers Love</h4>
                            <ul>
                                <?php foreach ($seller_summary['pros'] as $pro): ?>
                                    <li><?php echo htmlspecialchars($pro); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($seller_summary['cons'])): ?>
                        <div class="col-md-6">
                            <h4><i class="fa fa-exclamation-circle"></i> Areas to Improve</h4>
                            <ul>
                                <?php foreach ($seller_summary['cons'] as $con): ?>
                                    <li><?php echo htmlspecialchars($con); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="row">
        <!-- Shop Reviews -->
        <div class="col-md-6">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-store"></i> Shop Reviews</h3>
                </div>
                <div class="box-body" style="max-height: 500px; overflow-y: auto;">
                    <?php if (empty($seller_reviews)): ?>
                        <p class="text-muted text-center">No shop reviews yet.</p>
                    <?php else: ?>
                        <?php foreach ($seller_reviews as $review): ?>
                            <div class="review-item" style="border-bottom: 1px solid #eee; padding: 10px 0;">
                                <div class="rating" style="color: #ffc107;">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fa <?php echo $i <= $review['rating'] ? 'fa-star' : 'fa-star-o'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <p style="margin: 5px 0;">
                                    <?php echo htmlspecialchars($review['comment'] ?: '(No comment)'); ?>
                                </p>
                                <small class="text-muted">
                                    <i class="fa fa-user"></i> <?php echo htmlspecialchars($review['cust_name']); ?> 
                                    • <i class="fa fa-clock-o"></i> <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
                                </small>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Product Reviews -->
        <div class="col-md-6">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-box"></i> Product Reviews</h3>
                </div>
                <div class="box-body" style="max-height: 500px; overflow-y: auto;">
                    <?php if (empty($product_reviews)): ?>
                        <p class="text-muted text-center">No product reviews yet.</p>
                    <?php else: ?>
                        <?php foreach ($product_reviews as $review): ?>
                            <div class="review-item" style="border-bottom: 1px solid #eee; padding: 10px 0;">
                                <div class="rating" style="color: #ffc107;">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fa <?php echo $i <= $review['rating'] ? 'fa-star' : 'fa-star-o'; ?>"></i>
                                    <?php endfor; ?>
                                    <span class="label label-info" style="margin-left: 10px;">
                                        <?php echo htmlspecialchars(substr($review['p_name'], 0, 30)); ?>
                                    </span>
                                </div>
                                <p style="margin: 5px 0;">
                                    <?php echo htmlspecialchars($review['comment'] ?: '(No comment)'); ?>
                                </p>
                                <small class="text-muted">
                                    <i class="fa fa-user"></i> <?php echo htmlspecialchars($review['cust_name']); ?>
                                </small>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once('footer.php'); ?>
