<?php require_once('header.php'); ?>
<?php require_once(__DIR__ . '/inc/CoreBridgeConfig.php'); ?>
<?php require_once(__DIR__ . '/inc/CoreSyncManager.php'); ?>

<?php
// Validate product ID
if(!isset($_REQUEST['id']) || !is_numeric($_REQUEST['id'])) {
    header('location: index.php');
    exit;
}

$source_id = (int)$_REQUEST['id'];

// Get product from synced products table
try {
    $stmt = $pdo->prepare("SELECT * FROM tbl_synced_products WHERE source_id = ? AND source_core = 'core1'");
    $stmt->execute([$source_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$product) {
        header('location: index.php');
        exit;
    }
} catch (Exception $e) {
    header('location: index.php');
    exit;
}

// Handle Add to Cart
$error_message1 = '';
$success_message1 = '';

if(isset($_POST['form_add_to_cart']) || isset($_POST['form_buy_now'])) {
    // Verify CSRF token
    $csrf->verifyRequest();
    
    $qty = max(1, (int)$_POST['p_qty']);
    
    // Check stock
    if($qty > $product['p_qty']) {
        $error_message1 = 'Sorry! Only ' . $product['p_qty'] . ' item(s) in stock.';
    } else {
        // Add to cart with source_core flag
        if(isset($_SESSION['cart_p_id'])) {
            // Check if already in cart
            $already_in_cart = false;
            foreach($_SESSION['cart_p_id'] as $key => $pid) {
                if($pid == $source_id && isset($_SESSION['cart_source_core'][$key]) && $_SESSION['cart_source_core'][$key] == 'core1') {
                    $already_in_cart = true;
                    break;
                }
            }
            
            if($already_in_cart) {
                $error_message1 = 'This product is already in your cart.';
            } else {
                // Add new item
                $new_key = count($_SESSION['cart_p_id']) + 1;
                $_SESSION['cart_p_id'][$new_key] = $source_id;
                $_SESSION['cart_source_core'][$new_key] = 'core1';
                $_SESSION['cart_size_id'][$new_key] = 0;
                $_SESSION['cart_size_name'][$new_key] = '';
                $_SESSION['cart_color_id'][$new_key] = 0;
                $_SESSION['cart_color_name'][$new_key] = '';
                $_SESSION['cart_p_qty'][$new_key] = $qty;
                $_SESSION['cart_p_current_price'][$new_key] = $product['p_current_price'];
                $_SESSION['cart_p_name'][$new_key] = $product['p_name'];
                $_SESSION['cart_p_featured_photo'][$new_key] = $product['p_featured_photo'];
                $success_message1 = 'Product added to cart!';
            }
        } else {
            // First cart item
            $_SESSION['cart_p_id'][1] = $source_id;
            $_SESSION['cart_source_core'][1] = 'core1';
            $_SESSION['cart_size_id'][1] = 0;
            $_SESSION['cart_size_name'][1] = '';
            $_SESSION['cart_color_id'][1] = 0;
            $_SESSION['cart_color_name'][1] = '';
            $_SESSION['cart_p_qty'][1] = $qty;
            $_SESSION['cart_p_current_price'][1] = $product['p_current_price'];
            $_SESSION['cart_p_name'][1] = $product['p_name'];
            $_SESSION['cart_p_featured_photo'][1] = $product['p_featured_photo'];
            $success_message1 = 'Product added to cart!';
        }
        
        // Redirect to cart if buy now
        if(isset($_POST['form_buy_now']) && empty($error_message1)) {
            header('location: cart.php');
            exit;
        }
    }
}
?>

<!-- Banner -->
<div class="page-banner" style="background-color:#28a745;">
    <div class="inner">
        <h1><i class="fa fa-link"></i> Partner Store Product</h1>
    </div>
</div>

<div class="page">
    <div class="container">
        <!-- Breadcrumb -->
        <div class="row">
            <div class="col-md-12">
                <ul class="breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#core1-products">Partner Store</a></li>
                    <li class="active"><?php echo htmlspecialchars($product['p_name']); ?></li>
                </ul>
            </div>
        </div>

        <!-- Product Details -->
        <div class="row">
            <!-- Product Image -->
            <div class="col-md-5">
                <div class="product-photo-main">
                    <?php if(!empty($product['p_featured_photo'])): ?>
                        <img src="assets/uploads/<?php echo $product['p_featured_photo']; ?>" alt="<?php echo htmlspecialchars($product['p_name']); ?>" class="img-responsive">
                    <?php else: ?>
                        <div style="background:#f5f5f5;height:400px;display:flex;align-items:center;justify-content:center;">
                            <i class="fa fa-image" style="font-size:100px;color:#ccc;"></i>
                        </div>
                    <?php endif; ?>
                    <span class="badge" style="position:absolute;top:15px;left:15px;background:#28a745;color:#fff;padding:5px 12px;border-radius:4px;">
                        <i class="fa fa-link"></i> Partner Store
                    </span>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-md-7">
                <div class="product-details">
                    <h2><?php echo htmlspecialchars($product['p_name']); ?></h2>
                    
                    <div class="price" style="margin:20px 0;">
                        <span style="font-size:28px;color:#e4144d;font-weight:bold;">
                            ₱<?php echo number_format($product['p_current_price'], 2); ?>
                        </span>
                        <?php if($product['p_old_price'] > 0 && $product['p_old_price'] != $product['p_current_price']): ?>
                        <del style="margin-left:15px;color:#999;font-size:18px;">
                            ₱<?php echo number_format($product['p_old_price'], 2); ?>
                        </del>
                        <?php 
                            $discount = round((($product['p_old_price'] - $product['p_current_price']) / $product['p_old_price']) * 100);
                        ?>
                        <span class="badge" style="background:#ff6b6b;color:#fff;margin-left:10px;">
                            -<?php echo $discount; ?>% OFF
                        </span>
                        <?php endif; ?>
                    </div>

                    <?php if(!empty($product['category_name'])): ?>
                    <div class="category" style="margin-bottom:15px;">
                        <i class="fa fa-tag"></i> Category: <strong><?php echo htmlspecialchars($product['category_name']); ?></strong>
                    </div>
                    <?php endif; ?>

                    <div class="stock-status" style="margin-bottom:20px;">
                        <?php if($product['p_qty'] > 0): ?>
                            <span style="color:#28a745;"><i class="fa fa-check-circle"></i> In Stock (<?php echo $product['p_qty']; ?> available)</span>
                        <?php else: ?>
                            <span style="color:#dc3545;"><i class="fa fa-times-circle"></i> Out of Stock</span>
                        <?php endif; ?>
                    </div>

                    <?php if($error_message1): ?>
                        <div class="alert alert-danger"><?php echo $error_message1; ?></div>
                    <?php endif; ?>
                    
                    <?php if($success_message1): ?>
                        <div class="alert alert-success"><?php echo $success_message1; ?></div>
                    <?php endif; ?>

                    <?php if($product['p_qty'] > 0): ?>
                    <form action="" method="post">
                        <?php $csrf->echoInputField(); ?>
                        <input type="hidden" name="p_current_price" value="<?php echo $product['p_current_price']; ?>">
                        <input type="hidden" name="p_name" value="<?php echo htmlspecialchars($product['p_name']); ?>">
                        <input type="hidden" name="p_featured_photo" value="<?php echo $product['p_featured_photo']; ?>">
                        
                        <div class="form-group" style="margin-bottom:20px;">
                            <label>Quantity:</label>
                            <input type="number" name="p_qty" value="1" min="1" max="<?php echo $product['p_qty']; ?>" class="form-control" style="width:100px;display:inline-block;">
                        </div>
                        
                        <div class="btn-group">
                            <button type="submit" name="form_add_to_cart" class="btn btn-primary btn-lg">
                                <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                            <button type="submit" name="form_buy_now" class="btn btn-success btn-lg" style="margin-left:10px;">
                                <i class="fa fa-bolt"></i> Buy Now
                            </button>
                        </div>
                    </form>
                    <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fa fa-exclamation-triangle"></i> This product is currently out of stock.
                    </div>
                    <?php endif; ?>

                    <hr style="margin:30px 0;">

                    <div class="description">
                        <h4>Product Description</h4>
                        <div style="line-height:1.8;">
                            <?php echo !empty($product['p_description']) ? nl2br(htmlspecialchars($product['p_description'])) : '<em>No description available.</em>'; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Back to products -->
        <div class="row" style="margin-top:40px;">
            <div class="col-md-12">
                <a href="index.php" class="btn btn-default">
                    <i class="fa fa-arrow-left"></i> Continue Shopping
                </a>
                <a href="cart.php" class="btn btn-primary">
                    <i class="fa fa-shopping-cart"></i> View Cart
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
