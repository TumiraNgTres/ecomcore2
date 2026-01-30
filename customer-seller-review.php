<?php
/**
 * Customer Seller Review Form
 * Allows customers to rate and review sellers after completing an order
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

// Get order_id and seller_id from URL
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$seller_id = isset($_GET['seller_id']) ? (int)$_GET['seller_id'] : 0;

if (!$order_id || !$seller_id) {
    header('location: customer-order.php');
    exit;
}

// Verify this order belongs to this customer and is completed
$stmt = $pdo->prepare("
    SELECT o.*, p.seller_id, s.seller_name, sh.shop_name, pay.payment_status, pay.delivery_status
    FROM tbl_order o
    JOIN tbl_product p ON o.product_id = p.p_id
    JOIN tbl_seller s ON p.seller_id = s.seller_id
    JOIN tbl_payment pay ON o.payment_id = pay.payment_id
    LEFT JOIN tbl_shop sh ON s.seller_id = sh.seller_id
    WHERE o.id = ? AND pay.customer_id = ? AND p.seller_id = ?
    AND pay.delivery_status = 'Delivered'
");
$stmt->execute([$order_id, $cust_id, $seller_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    $_SESSION['error'] = "Invalid order or seller.";
    header('location: customer-order.php');
    exit;
}

// Check if already reviewed
$stmt = $pdo->prepare("SELECT * FROM tbl_seller_reviews WHERE seller_id = ? AND cust_id = ? AND order_id = ?");
$stmt->execute([$seller_id, $cust_id, $order_id]);
$existing_review = $stmt->fetch(PDO::FETCH_ASSOC);

if ($existing_review) {
    $error_message = "You have already submitted a review for this order.";
}

// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

// Handle form submission with CSRF validation
if (isset($_POST['submit_review']) && !$existing_review) {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error_message = "Invalid security token. Please try again.";
    } else {
        $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
        $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
        
        if ($rating < 1 || $rating > 5) {
            $error_message = "Please select a rating between 1 and 5 stars.";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO tbl_seller_reviews (seller_id, cust_id, order_id, rating, comment, status)
                VALUES (?, ?, ?, ?, ?, 'active')
            ");
            
            if ($stmt->execute([$seller_id, $cust_id, $order_id, $rating, $comment])) {
                // Invalidate AI summary cache
                require_once('admin/inc/AIReviewSummarizer.php');
                $summarizer = new AIReviewSummarizer($pdo);
                $summarizer->invalidateCache('seller', $seller_id);
                
                $success_message = "Thank you for your review!";
            } else {
                $error_message = "Failed to submit review. Please try again.";
            }
        }
    }
}

$shop_name = $order['shop_name'] ?: $order['seller_name'];
?>

<div class="page">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="breadcrumb mb_30">
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li>></li>
                        <li><a href="customer-order.php">My Orders</a></li>
                        <li>></li>
                        <li>Rate Seller</li>
                    </ul>
                </div>
                
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">
                            <i class="fa fa-star"></i> Rate Your Experience with <?php echo htmlspecialchars($shop_name); ?>
                        </h3>
                    </div>
                    <div class="panel-body">
                        <?php if ($error_message): ?>
                            <div class="alert alert-danger"><?php echo $error_message; ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success_message): ?>
                            <div class="alert alert-success">
                                <?php echo $success_message; ?>
                                <br><br>
                                <a href="customer-order.php" class="btn btn-primary">Back to My Orders</a>
                            </div>
                        <?php elseif (!$existing_review): ?>
                            <div class="order-info" style="background: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                                <p><strong>Order #:</strong> <?php echo $order_id; ?></p>
                                <p><strong>Shop:</strong> <?php echo htmlspecialchars($shop_name); ?></p>
                            </div>
                            
                            <form method="POST" action="">
                                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                <div class="form-group">
                                    <label>Your Rating <span class="text-danger">*</span></label>
                                    <div class="star-rating-input" style="font-size: 32px; color: #ffc107;">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <input type="radio" name="rating" value="<?php echo $i; ?>" id="star<?php echo $i; ?>" style="display: none;" <?php echo $i == 5 ? 'checked' : ''; ?>>
                                            <label for="star<?php echo $i; ?>" style="cursor: pointer; margin-right: 5px;">
                                                <i class="fa fa-star star-icon" data-rating="<?php echo $i; ?>"></i>
                                            </label>
                                        <?php endfor; ?>
                                    </div>
                                    <p class="help-block">Click to rate (1-5 stars)</p>
                                </div>
                                
                                <div class="form-group">
                                    <label>Your Review (Optional)</label>
                                    <textarea name="comment" class="form-control" rows="4" 
                                              placeholder="Share your experience with this seller..."></textarea>
                                </div>
                                
                                <button type="submit" name="submit_review" class="btn btn-primary btn-lg">
                                    <i class="fa fa-check"></i> Submit Review
                                </button>
                                <a href="customer-order.php" class="btn btn-default btn-lg">Cancel</a>
                            </form>
                            
                            <style>
                                .star-rating-input label:hover ~ label .star-icon,
                                .star-rating-input label:hover .star-icon {
                                    color: #ffc107;
                                }
                                .star-rating-input .star-icon {
                                    color: #ddd;
                                }
                                .star-rating-input label:hover .star-icon,
                                .star-rating-input label:hover ~ label .star-icon {
                                    color: #ddd;
                                }
                                /* Highlight stars up to the hovered one */
                                .star-rating-input label {
                                    display: inline-block;
                                }
                            </style>
                            
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    var labels = document.querySelectorAll('.star-rating-input label');
                                    var stars = document.querySelectorAll('.star-icon');
                                    
                                    // Function to highlight stars
                                    function highlightStars(rating) {
                                        stars.forEach(function(star) {
                                            var starRating = parseInt(star.dataset.rating);
                                            if (starRating <= rating) {
                                                star.classList.remove('fa-star-o');
                                                star.classList.add('fa-star');
                                            } else {
                                                star.classList.remove('fa-star');
                                                star.classList.add('fa-star-o');
                                            }
                                        });
                                    }
                                    
                                    // Click handler
                                    labels.forEach(function(label) {
                                        label.addEventListener('click', function() {
                                            var rating = this.querySelector('.star-icon').dataset.rating;
                                            highlightStars(parseInt(rating));
                                        });
                                    });
                                    
                                    // Hover handler
                                    labels.forEach(function(label) {
                                        label.addEventListener('mouseenter', function() {
                                            var rating = this.querySelector('.star-icon').dataset.rating;
                                            highlightStars(parseInt(rating));
                                        });
                                    });
                                    
                                    // Reset on mouse leave
                                    document.querySelector('.star-rating-input').addEventListener('mouseleave', function() {
                                        var checkedInput = document.querySelector('input[name="rating"]:checked');
                                        if (checkedInput) {
                                            highlightStars(parseInt(checkedInput.value));
                                        }
                                    });
                                    
                                    // Initialize with 5 stars selected
                                    highlightStars(5);
                                });
                            </script>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
