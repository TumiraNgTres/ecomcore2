<?php
/**
 * Customer Product Review Form
 * Allows customers to rate products after order is completed
 * Includes shop rating and media upload (images/videos)
 */
require_once('header.php');

// Must be logged in
if(!isset($_SESSION['customer'])) {
    header('location: login.php');
    exit;
}

$cust_id = $_SESSION['customer']['cust_id'];
$error_message = '';
$success_message = '';

// Get order_id and product_id from URL
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;

if (!$order_id || !$product_id) {
    header('location: customer-order.php?type=completed');
    exit;
}

// Verify this order belongs to this customer and is completed (Delivered)
$stmt = $pdo->prepare("
    SELECT o.*, p.p_id, p.p_name, p.p_featured_photo, p.seller_id,
           s.seller_name, sh.shop_name, sh.shop_logo,
           pay.payment_status, pay.delivery_status, pay.payment_id
    FROM tbl_order o
    JOIN tbl_product p ON o.product_id = p.p_id
    JOIN tbl_payment pay ON o.payment_id = pay.payment_id
    LEFT JOIN tbl_seller s ON p.seller_id = s.seller_id
    LEFT JOIN tbl_shop sh ON p.seller_id = sh.seller_id
    WHERE o.id = ? AND pay.customer_id = ? AND o.product_id = ?
    AND pay.delivery_status = 'Delivered'
");
$stmt->execute([$order_id, $cust_id, $product_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    $_SESSION['order_flash_error'] = "Invalid order, product, or order not yet completed.";
    header('location: customer-order.php?type=completed');
    exit;
}

// Check if already reviewed
$stmt = $pdo->prepare("SELECT * FROM tbl_rating WHERE p_id = ? AND cust_id = ? AND order_id = ?");
$stmt->execute([$product_id, $cust_id, $order_id]);
$existing_review = $stmt->fetch(PDO::FETCH_ASSOC);

if ($existing_review) {
    $error_message = "You have already submitted a review for this product from this order.";
}

// Handle form submission
if (isset($_POST['submit_review']) && !$existing_review) {
    // Validate CSRF
    if (!$csrf->isTokenValid($_POST['_csrf'] ?? '')) {
        $error_message = "Invalid security token. Please try again.";
    } else {
        $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
        // Handle shop_rating - only set if actually provided, not empty
        $shop_rating = null;
        if (isset($_POST['shop_rating']) && $_POST['shop_rating'] !== '') {
            $shop_rating = (int)$_POST['shop_rating'];
        }
        $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
        
        // Validate ratings
        if ($rating < 1 || $rating > 5) {
            $error_message = "Please select a product rating between 1 and 5 stars.";
        } elseif ($shop_rating !== null && ($shop_rating < 1 || $shop_rating > 5)) {
            $error_message = "Please select a shop rating between 1 and 5 stars.";
        } else {
            try {
                $pdo->beginTransaction();
                
                // Insert review into tbl_rating with order_id, seller_id, and shop_rating
                $stmt = $pdo->prepare("
                    INSERT INTO tbl_rating (p_id, cust_id, order_id, seller_id, comment, rating, shop_rating, status, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'active', NOW())
                ");
                $stmt->execute([$product_id, $cust_id, $order_id, $order['seller_id'], $comment, $rating, $shop_rating]);
                $rating_id = $pdo->lastInsertId();
                
                // Handle media uploads
                $upload_dir = 'assets/uploads/review_media/';
                $allowed_image_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                $allowed_video_types = ['video/mp4', 'video/webm', 'video/quicktime'];
                $max_file_size = 10 * 1024 * 1024; // 10MB
                $max_files = 5;
                
                if (isset($_FILES['media']) && !empty($_FILES['media']['name'][0])) {
                    $uploaded_count = 0;
                    
                    for ($i = 0; $i < count($_FILES['media']['name']) && $uploaded_count < $max_files; $i++) {
                        if ($_FILES['media']['error'][$i] === UPLOAD_ERR_OK) {
                            $tmp_name = $_FILES['media']['tmp_name'][$i];
                            $file_name = $_FILES['media']['name'][$i];
                            $file_size = $_FILES['media']['size'][$i];
                            $file_type = $_FILES['media']['type'][$i];
                            
                            // Validate file size
                            if ($file_size > $max_file_size) {
                                continue; // Skip files that are too large
                            }
                            
                            // Determine media type
                            $media_type = null;
                            if (in_array($file_type, $allowed_image_types)) {
                                $media_type = 'image';
                            } elseif (in_array($file_type, $allowed_video_types)) {
                                $media_type = 'video';
                            }
                            
                            if ($media_type) {
                                // Generate unique filename
                                $ext = pathinfo($file_name, PATHINFO_EXTENSION);
                                $new_filename = 'review_' . $rating_id . '_' . time() . '_' . $i . '.' . $ext;
                                $destination = $upload_dir . $new_filename;
                                
                                if (move_uploaded_file($tmp_name, $destination)) {
                                    // Insert media record
                                    $stmt = $pdo->prepare("
                                        INSERT INTO tbl_rating_media (rating_id, media_type, media_path, created_at)
                                        VALUES (?, ?, ?, NOW())
                                    ");
                                    $stmt->execute([$rating_id, $media_type, $new_filename]);
                                    $uploaded_count++;
                                }
                            }
                        }
                    }
                }
                
                // Also submit shop rating to tbl_seller_reviews if provided
                if ($shop_rating && $order['seller_id']) {
                    // Check if already reviewed seller for this order
                    $stmt = $pdo->prepare("SELECT review_id FROM tbl_seller_reviews WHERE seller_id = ? AND cust_id = ? AND order_id = ?");
                    $stmt->execute([$order['seller_id'], $cust_id, $order_id]);
                    if (!$stmt->fetch()) {
                        $stmt = $pdo->prepare("
                            INSERT INTO tbl_seller_reviews (seller_id, cust_id, order_id, rating, comment, status, created_at)
                            VALUES (?, ?, ?, ?, ?, 'active', NOW())
                        ");
                        $stmt->execute([$order['seller_id'], $cust_id, $order_id, $shop_rating, $comment]);
                    }
                }
                
                // Invalidate AI summary cache
                if (file_exists('admin/inc/AIReviewSummarizer.php')) {
                    require_once('admin/inc/AIReviewSummarizer.php');
                    $summarizer = new AIReviewSummarizer($pdo);
                    $summarizer->invalidateCache('product', $product_id);
                    if ($order['seller_id']) {
                        $summarizer->invalidateCache('seller', $order['seller_id']);
                    }
                }
                
                $pdo->commit();
                $success_message = "Thank you for your review!";
                
            } catch (Exception $e) {
                $pdo->rollBack();
                $error_message = "Failed to submit review. Please try again.";
            }
        }
    }
}

$shop_name = $order['shop_name'] ?: $order['seller_name'] ?: 'Platform Store';
?>

<style>
.review-form-container {
    background: #fff;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
}
.product-preview {
    display: flex;
    align-items: center;
    background: #f9f9f9;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 25px;
}
.product-preview img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 20px;
}
.star-rating-section {
    margin-bottom: 25px;
}
.star-rating-input {
    display: flex;
    gap: 5px;
    flex-direction: row-reverse;
    justify-content: flex-end;
}
.star-rating-input input {
    display: none;
}
.star-rating-input label {
    cursor: pointer;
    font-size: 32px;
    color: #ddd;
    transition: color 0.2s;
}
.star-rating-input label:hover,
.star-rating-input label:hover ~ label,
.star-rating-input input:checked ~ label {
    color: #ffc107;
}
.media-upload-area {
    border: 2px dashed #ddd;
    padding: 30px;
    text-align: center;
    border-radius: 8px;
    margin-bottom: 20px;
    cursor: pointer;
    transition: border-color 0.3s;
}
.media-upload-area:hover {
    border-color: #f57224;
}
.media-upload-area i {
    font-size: 48px;
    color: #ccc;
    margin-bottom: 10px;
}
.media-preview {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 15px;
}
.media-preview-item {
    width: 80px;
    height: 80px;
    border-radius: 8px;
    overflow: hidden;
    position: relative;
}
.media-preview-item img,
.media-preview-item video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.media-preview-item .remove-btn {
    position: absolute;
    top: 2px;
    right: 2px;
    background: rgba(0,0,0,0.6);
    color: #fff;
    border: none;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    font-size: 12px;
    cursor: pointer;
}
</style>

<div class="page">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="breadcrumb mb_30">
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li>></li>
                        <li><a href="customer-order.php?type=completed">My Orders</a></li>
                        <li>></li>
                        <li>Rate Product</li>
                    </ul>
                </div>
                
                <div class="review-form-container">
                    <h3 style="margin-bottom: 25px;"><i class="fa fa-star" style="color: #ffc107;"></i> Rate Your Purchase</h3>
                    
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success_message): ?>
                        <div class="alert alert-success">
                            <?php echo $success_message; ?>
                            <br><br>
                            <a href="customer-order.php?type=completed" class="btn btn-primary">Back to My Orders</a>
                            <a href="product.php?id=<?php echo $product_id; ?>" class="btn btn-default">View Product</a>
                        </div>
                    <?php elseif (!$existing_review): ?>
                        
                        <!-- Product Preview -->
                        <div class="product-preview">
                            <img src="assets/uploads/<?php echo $order['p_featured_photo']; ?>" alt="<?php echo htmlspecialchars($order['p_name']); ?>">
                            <div>
                                <h4 style="margin: 0 0 5px 0;"><?php echo htmlspecialchars($order['p_name']); ?></h4>
                                <p style="color: #666; margin: 0;">
                                    <i class="fa fa-store"></i> <?php echo htmlspecialchars($shop_name); ?>
                                </p>
                                <p style="color: #999; font-size: 12px; margin: 5px 0 0 0;">
                                    Order #<?php echo $order['payment_id']; ?>
                                </p>
                            </div>
                        </div>
                        
                        <form method="POST" action="" enctype="multipart/form-data">
                            <?php $csrf->echoInputField(); ?>
                            
                            <!-- Product Rating -->
                            <div class="star-rating-section">
                                <label><strong>Product Rating</strong> <span class="text-danger">*</span></label>
                                <div class="star-rating-input" id="productRating">
                                    <?php for($i = 5; $i >= 1; $i--): ?>
                                        <input type="radio" name="rating" value="<?php echo $i; ?>" id="pstar<?php echo $i; ?>" <?php echo $i == 5 ? 'checked' : ''; ?>>
                                        <label for="pstar<?php echo $i; ?>"><i class="fa fa-star"></i></label>
                                    <?php endfor; ?>
                                </div>
                                <small class="text-muted">How would you rate this product?</small>
                            </div>
                            
                            <!-- Shop Rating (Optional) -->
                            <?php if ($order['seller_id']): ?>
                            <div class="star-rating-section">
                                <label><strong>Shop Rating</strong> <span class="text-muted">(Optional)</span></label>
                                <div class="star-rating-input" id="shopRating">
                                    <?php for($i = 5; $i >= 1; $i--): ?>
                                        <input type="radio" name="shop_rating" value="<?php echo $i; ?>" id="sstar<?php echo $i; ?>">
                                        <label for="sstar<?php echo $i; ?>"><i class="fa fa-star"></i></label>
                                    <?php endfor; ?>
                                </div>
                                <small class="text-muted">Rate your experience with <?php echo htmlspecialchars($shop_name); ?></small>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Comment -->
                            <div class="form-group">
                                <label><strong>Your Review</strong> <span class="text-muted">(Optional)</span></label>
                                <textarea name="comment" class="form-control" rows="4" 
                                          placeholder="Share your experience with this product..."></textarea>
                            </div>
                            
                            <!-- Media Upload -->
                            <div class="form-group">
                                <label><strong>Add Photos or Video</strong> <span class="text-muted">(Optional)</span></label>
                                <div class="media-upload-area" onclick="document.getElementById('mediaInput').click();">
                                    <i class="fa fa-camera"></i>
                                    <p style="margin: 0; color: #666;">Click to upload images or video</p>
                                    <small class="text-muted">Max 5 files, 10MB each. Supported: JPG, PNG, GIF, MP4</small>
                                </div>
                                <input type="file" name="media[]" id="mediaInput" multiple 
                                       accept="image/jpeg,image/png,image/gif,image/webp,video/mp4,video/webm"
                                       style="display: none;" onchange="previewMedia(this);">
                                <div class="media-preview" id="mediaPreview"></div>
                            </div>
                            
                            <hr>
                            
                            <button type="submit" name="submit_review" class="btn btn-primary btn-lg">
                                <i class="fa fa-check"></i> Submit Review
                            </button>
                            <a href="customer-order.php?type=completed" class="btn btn-default btn-lg">Cancel</a>
                        </form>
                        
                        <script>
                        function previewMedia(input) {
                            var preview = document.getElementById('mediaPreview');
                            preview.innerHTML = '';
                            
                            if (input.files) {
                                var maxFiles = Math.min(input.files.length, 5);
                                for (var i = 0; i < maxFiles; i++) {
                                    var file = input.files[i];
                                    var reader = new FileReader();
                                    
                                    reader.onload = (function(file, index) {
                                        return function(e) {
                                            var div = document.createElement('div');
                                            div.className = 'media-preview-item';
                                            
                                            if (file.type.startsWith('video/')) {
                                                var video = document.createElement('video');
                                                video.src = e.target.result;
                                                div.appendChild(video);
                                            } else {
                                                var img = document.createElement('img');
                                                img.src = e.target.result;
                                                div.appendChild(img);
                                            }
                                            
                                            preview.appendChild(div);
                                        };
                                    })(file, i);
                                    
                                    reader.readAsDataURL(file);
                                }
                            }
                        }
                        </script>
                        
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
