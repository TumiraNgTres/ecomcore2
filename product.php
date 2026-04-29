<?php require_once('header.php'); ?>
<?php require_once('seller/inc/cart-tracking.php'); ?>
<?php require_once('inc/SellerPerformanceHelper.php'); ?>
<?php require_once('seller/inc/seller-customer-helper.php'); ?>

<?php
if(!isset($_REQUEST['id'])) {
    header('location: index.php');
    exit;
} else {
    // Check the id is valid or not and get shop information
    $statement = $pdo->prepare("SELECT p.*, s.seller_name, sh.shop_name, sh.shop_logo, sh.shop_banner, sh.shop_slug, sh.shop_description 
                               FROM tbl_product p 
                               LEFT JOIN tbl_seller s ON p.seller_id = s.seller_id 
                               LEFT JOIN tbl_shop sh ON p.seller_id = sh.seller_id 
                               WHERE p.p_id=?");
    $statement->execute(array($_REQUEST['id']));
    $total = $statement->rowCount();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    if( $total == 0 ) {
        header('location: index.php');
        exit;
    }
    
    // Check if product is approved (NULL status means legacy product, also allowed)
    $product_data = $result[0];
    $approval_status = isset($product_data['p_approval_status']) ? $product_data['p_approval_status'] : null;
    
    // Only allow viewing if approved OR if status is NULL (legacy/Core 1 products)
    if ($approval_status !== null && $approval_status !== 'approved') {
        // Product is pending or rejected, redirect to home
        header('location: index.php');
        exit;
    }
}

foreach($result as $row) {
    $p_name = $row['p_name'];
    $p_old_price = $row['p_old_price'];
    $p_current_price = $row['p_current_price'];
    $p_qty = $row['p_qty'];
    $p_featured_photo = $row['p_featured_photo'];
    $p_description = $row['p_description'];
    $p_short_description = $row['p_short_description'];
    $p_feature = $row['p_feature'];
    $p_condition = $row['p_condition'];
    $p_return_policy = $row['p_return_policy'];
    $p_total_view = $row['p_total_view'];
    $p_is_featured = $row['p_is_featured'];
    $p_is_active = $row['p_is_active'];
    $ecat_id = $row['ecat_id'];
    $seller_id = $row['seller_id'];
    $seller_name = $row['seller_name'];
    $shop_name = $row['shop_name'];
    $shop_logo = $row['shop_logo'];
    $shop_banner = $row['shop_banner'];
    $shop_slug = $row['shop_slug'];
    $shop_description = $row['shop_description'];
}

// Check if current customer is the seller of this product (prevent self-buying)
$is_own_product = false;
if (isset($_SESSION['customer']) && $seller_id) {
    $is_own_product = isCustomerLinkedToSeller($pdo, $_SESSION['customer']['cust_id'], $seller_id);
}

// Getting all categories name for breadcrumb
$statement = $pdo->prepare("SELECT
                        t1.ecat_id,
                        t1.ecat_name,
                        t1.mcat_id,

                        t2.mcat_id,
                        t2.mcat_name,
                        t2.tcat_id,

                        t3.tcat_id,
                        t3.tcat_name

                        FROM tbl_end_category t1
                        JOIN tbl_mid_category t2
                        ON t1.mcat_id = t2.mcat_id
                        JOIN tbl_top_category t3
                        ON t2.tcat_id = t3.tcat_id
                        WHERE t1.ecat_id=?");
$statement->execute(array($ecat_id));
$total = $statement->rowCount();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
foreach ($result as $row) {
    $ecat_name = $row['ecat_name'];
    $mcat_id = $row['mcat_id'];
    $mcat_name = $row['mcat_name'];
    $tcat_id = $row['tcat_id'];
    $tcat_name = $row['tcat_name'];
}


$p_total_view = $p_total_view + 1;

$statement = $pdo->prepare("UPDATE tbl_product SET p_total_view=? WHERE p_id=?");
$statement->execute(array($p_total_view,$_REQUEST['id']));


$statement = $pdo->prepare("SELECT * FROM tbl_product_size WHERE p_id=?");
$statement->execute(array($_REQUEST['id']));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
foreach ($result as $row) {
    $size[] = $row['size_id'];
}

$statement = $pdo->prepare("SELECT * FROM tbl_product_color WHERE p_id=?");
$statement->execute(array($_REQUEST['id']));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
foreach ($result as $row) {
    $color[] = $row['color_id'];
}


if(isset($_POST['form_review'])) {
    
    $statement = $pdo->prepare("SELECT * FROM tbl_rating WHERE p_id=? AND cust_id=?");
    $statement->execute(array($_REQUEST['id'],$_SESSION['customer']['cust_id']));
    $total = $statement->rowCount();
    
    if($total) {
        $error_message = LANG_VALUE_68; 
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_rating (p_id,cust_id,comment,rating) VALUES (?,?,?,?)");
        $statement->execute(array($_REQUEST['id'],$_SESSION['customer']['cust_id'],$_POST['comment'],$_POST['rating']));
        $success_message = LANG_VALUE_163;    
    }
    
}

// Getting the average rating for this product
$t_rating = 0;
$statement = $pdo->prepare("SELECT * FROM tbl_rating WHERE p_id=?");
$statement->execute(array($_REQUEST['id']));
$tot_rating = $statement->rowCount();
if($tot_rating == 0) {
    $avg_rating = 0;
} else {
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
    foreach ($result as $row) {
        $t_rating = $t_rating + $row['rating'];
    }
    $avg_rating = $t_rating / $tot_rating;
}

if(isset($_POST['form_add_to_cart']) || isset($_POST['form_buy_now'])) {
    
    // Check if trying to buy own product
    if ($is_own_product) {
        $error_message1 = 'You cannot purchase your own products.';
    } else {
        // getting the currect stock of this product
        $statement = $pdo->prepare("SELECT * FROM tbl_product WHERE p_id=?");
        $statement->execute(array($_REQUEST['id']));
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);							
        foreach ($result as $row) {
            $current_p_qty = $row['p_qty'];
        }
        if($_POST['p_qty'] > $current_p_qty):
            $temp_msg = 'Sorry! There are only '.$current_p_qty.' item(s) in stock';
            ?>
            <script type="text/javascript">alert('<?php echo $temp_msg; ?>');</script>
            <?php
	else:
    if(isset($_SESSION['cart_p_id']))
    {
        $arr_cart_p_id = array();
        $arr_cart_size_id = array();
        $arr_cart_color_id = array();
        $arr_cart_p_qty = array();
        $arr_cart_p_current_price = array();

        $i=0;
        foreach($_SESSION['cart_p_id'] as $key => $value) 
        {
            $i++;
            $arr_cart_p_id[$i] = $value;
        }

        $i=0;
        foreach($_SESSION['cart_size_id'] as $key => $value) 
        {
            $i++;
            $arr_cart_size_id[$i] = $value;
        }

        $i=0;
        foreach($_SESSION['cart_color_id'] as $key => $value) 
        {
            $i++;
            $arr_cart_color_id[$i] = $value;
        }


        $added = 0;
        if(!isset($_POST['size_id'])) {
            $size_id = 0;
        } else {
            $size_id = $_POST['size_id'];
        }
        if(!isset($_POST['color_id'])) {
            $color_id = 0;
        } else {
            $color_id = $_POST['color_id'];
        }
        for($i=1;$i<=count($arr_cart_p_id);$i++) {
            if( ($arr_cart_p_id[$i]==$_REQUEST['id']) && ($arr_cart_size_id[$i]==$size_id) && ($arr_cart_color_id[$i]==$color_id) ) {
                $added = 1;
                break;
            }
        }
        if($added == 1) {
           $error_message1 = 'This product is already added to the shopping cart.';
        } else {

            $i=0;
            foreach($_SESSION['cart_p_id'] as $key => $res) 
            {
                $i++;
            }
            $new_key = $i+1;

            if(isset($_POST['size_id'])) {

                $size_id = $_POST['size_id'];

                $statement = $pdo->prepare("SELECT * FROM tbl_size WHERE size_id=?");
                $statement->execute(array($size_id));
                $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
                foreach ($result as $row) {
                    $size_name = $row['size_name'];
                }
            } else {
                $size_id = 0;
                $size_name = '';
            }
            
            if(isset($_POST['color_id'])) {
                $color_id = $_POST['color_id'];
                $statement = $pdo->prepare("SELECT * FROM tbl_color WHERE color_id=?");
                $statement->execute(array($color_id));
                $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
                foreach ($result as $row) {
                    $color_name = $row['color_name'];
                }
            } else {
                $color_id = 0;
                $color_name = '';
            }
          

            $_SESSION['cart_p_id'][$new_key] = $_REQUEST['id'];
            $_SESSION['cart_size_id'][$new_key] = $size_id;
            $_SESSION['cart_size_name'][$new_key] = $size_name;
            $_SESSION['cart_color_id'][$new_key] = $color_id;
            $_SESSION['cart_color_name'][$new_key] = $color_name;
            $_SESSION['cart_p_qty'][$new_key] = $_POST['p_qty'];
            $_SESSION['cart_p_current_price'][$new_key] = $_POST['p_current_price'];
            $_SESSION['cart_p_name'][$new_key] = $_POST['p_name'];
            $_SESSION['cart_p_featured_photo'][$new_key] = $_POST['p_featured_photo'];

            $success_message1 = 'Product is added to the cart successfully!';

            if (isset($_SESSION['cart_p_id'][$new_key])) {
                // Get seller_id for this product
                $statement = $pdo->prepare("SELECT seller_id FROM tbl_product WHERE p_id = ?");
                $statement->execute(array($_REQUEST['id']));
                $product_data = $statement->fetch(PDO::FETCH_ASSOC);
                $seller_id = $product_data['seller_id'] ? $product_data['seller_id'] : 0;
                
                $customer_id = isset($_SESSION['customer']['cust_id']) ? $_SESSION['customer']['cust_id'] : null;
                trackCartItem($pdo, $_REQUEST['id'], $seller_id, $customer_id, $_POST['p_qty'], $_POST['p_current_price'], session_id());
            }
        }
        
    }
    else
    {

        if(isset($_POST['size_id'])) {

            $size_id = $_POST['size_id'];

            $statement = $pdo->prepare("SELECT * FROM tbl_size WHERE size_id=?");
            $statement->execute(array($size_id));
            $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
            foreach ($result as $row) {
                $size_name = $row['size_name'];
            }
        } else {
            $size_id = 0;
            $size_name = '';
        }
        
        if(isset($_POST['color_id'])) {
            $color_id = $_POST['color_id'];
            $statement = $pdo->prepare("SELECT * FROM tbl_color WHERE color_id=?");
            $statement->execute(array($color_id));
            $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
            foreach ($result as $row) {
                $color_name = $row['color_name'];
            }
        } else {
            $color_id = 0;
            $color_name = '';
        }
        

        $_SESSION['cart_p_id'][1] = $_REQUEST['id'];
        $_SESSION['cart_size_id'][1] = $size_id;
        $_SESSION['cart_size_name'][1] = $size_name;
        $_SESSION['cart_color_id'][1] = $color_id;
        $_SESSION['cart_color_name'][1] = $color_name;
        $_SESSION['cart_p_qty'][1] = $_POST['p_qty'];
        $_SESSION['cart_p_current_price'][1] = $_POST['p_current_price'];
        $_SESSION['cart_p_name'][1] = $_POST['p_name'];
        $_SESSION['cart_p_featured_photo'][1] = $_POST['p_featured_photo'];

        $success_message1 = 'Product is added to the cart successfully!';

        if (isset($_SESSION['cart_p_id'][1])) {
            // Get seller_id for this product
            $statement = $pdo->prepare("SELECT seller_id FROM tbl_product WHERE p_id = ?");
            $statement->execute(array($_REQUEST['id']));
            $product_data = $statement->fetch(PDO::FETCH_ASSOC);
            $seller_id = $product_data['seller_id'] ? $product_data['seller_id'] : 0;
            
            $customer_id = isset($_SESSION['customer']['cust_id']) ? $_SESSION['customer']['cust_id'] : null;
            trackCartItem($pdo, $_REQUEST['id'], $seller_id, $customer_id, $_POST['p_qty'], $_POST['p_current_price'], session_id());
        }
    }
	endif;
    } // end if (!$is_own_product)
}
?>

<?php
if(isset($_POST['form_buy_now']) && $success_message1 != '') {
    header('location: checkout.php');
    exit;
}

if($error_message1 != '') {
    echo "<script>alert('".$error_message1."')</script>";
}
if($success_message1 != '') {
    echo "<script>alert('".$success_message1."')</script>";
    echo "<script>window.location.href='product.php?id=".$_REQUEST['id']."';</script>";
}
?>


<div class="page">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
                <div class="breadcrumb mb_30">
                    <ul>
                        <li><a href="<?php echo BASE_URL; ?>">Home</a></li>
                        <li>></li>
                        <li><a href="<?php echo BASE_URL.'product-category.php?id='.$tcat_id.'&type=top-category' ?>"><?php echo $tcat_name; ?></a></li>
                        <li>></li>
                        <li><a href="<?php echo BASE_URL.'product-category.php?id='.$mcat_id.'&type=mid-category' ?>"><?php echo $mcat_name; ?></a></li>
                        <li>></li>
                        <li><a href="<?php echo BASE_URL.'product-category.php?id='.$ecat_id.'&type=end-category' ?>"><?php echo $ecat_name; ?></a></li>
                        <li>></li>
                        <li><?php echo $p_name; ?></li>
                    </ul>
                </div>

				<div class="product">
					<div class="row">
						<div class="col-md-5">
							<ul class="prod-slider">
                                
								<li style="background-image: url(assets/uploads/<?php echo $p_featured_photo; ?>);">
                                    <a class="popup" href="assets/uploads/<?php echo $p_featured_photo; ?>"></a>
								</li>
                                <?php
                                $statement = $pdo->prepare("SELECT * FROM tbl_product_photo WHERE p_id=?");
                                $statement->execute(array($_REQUEST['id']));
                                $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                                foreach ($result as $row) {
                                    ?>
                                    <li style="background-image: url(assets/uploads/product_photos/<?php echo $row['photo']; ?>);">
                                        <a class="popup" href="assets/uploads/product_photos/<?php echo $row['photo']; ?>"></a>
                                    </li>
                                    <?php
                                }
                                ?>
							</ul>
							<div id="prod-pager">
								<a data-slide-index="0" href=""><div class="prod-pager-thumb" style="background-image: url(assets/uploads/<?php echo $p_featured_photo; ?>);"></div></a>
                                <?php
                                $i=1;
                                $statement = $pdo->prepare("SELECT * FROM tbl_product_photo WHERE p_id=?");
                                $statement->execute(array($_REQUEST['id']));
                                $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                                foreach ($result as $row) {
                                    ?>
                                    <a data-slide-index="<?php echo $i; ?>" href=""><div class="prod-pager-thumb" style="background-image: url(assets/uploads/product_photos/<?php echo $row['photo']; ?>);"></div></a>
                                    <?php
                                    $i++;
                                }
                                ?>
							</div>
						</div>
						<div class="col-md-7">
							<div class="p-title"><h2><?php echo $p_name; ?></h2></div>
							<div class="p-review">
								<div class="rating" style="display:inline-flex; align-items:center; gap:6px;">
                                    <?php
                                    if($avg_rating == 0) {
                                        echo '<span style="color:#999; font-size:13px;">No ratings yet</span>';
                                    }
                                    elseif($avg_rating == 1.5) {
                                        echo '
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                            <i class="fa fa-star-o"></i>
                                            <i class="fa fa-star-o"></i>
                                            <i class="fa fa-star-o"></i>
                                        ';
                                    } 
                                    elseif($avg_rating == 2.5) {
                                        echo '
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                            <i class="fa fa-star-o"></i>
                                            <i class="fa fa-star-o"></i>
                                        ';
                                    }
                                    elseif($avg_rating == 3.5) {
                                        echo '
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                            <i class="fa fa-star-o"></i>
                                        ';
                                    }
                                    elseif($avg_rating == 4.5) {
                                        echo '
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                        ';
                                    }
                                    else {
                                        for($i=1;$i<=5;$i++) {
                                            ?>
                                            <?php if($i>$avg_rating): ?>
                                                <i class="fa fa-star-o"></i>
                                            <?php else: ?>
                                                <i class="fa fa-star"></i>
                                            <?php endif; ?>
                                            <?php
                                        }
                                    }
                                    if($tot_rating > 0) {
                                        echo '<span style="color:#555; font-size:13px; margin-left:4px;">'
                                            . number_format($avg_rating, 1)
                                            . ' (' . $tot_rating . ' ' . ($tot_rating == 1 ? 'rating' : 'ratings') . ')</span>';
                                    }
                                    ?>
                                </div>
							</div>
							<div class="p-short-des">
								<p>
									<?php echo $p_short_description; ?>
								</p>
							</div>
                            <form action="" method="post">
                            <div class="p-quantity">
                                <div class="row">
                                    <?php if(isset($size)): ?>
                                    <div class="col-md-12 mb_20">
                                        <?php echo LANG_VALUE_52; ?> <br>
                                        <select name="size_id" class="form-control select2" style="width:auto;">
                                            <?php
                                            $statement = $pdo->prepare("SELECT * FROM tbl_size");
                                            $statement->execute();
                                            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                                            foreach ($result as $row) {
                                                if(in_array($row['size_id'],$size)) {
                                                    ?>
                                                    <option value="<?php echo $row['size_id']; ?>"><?php echo $row['size_name']; ?></option>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <?php endif; ?>

                                    <?php if(isset($color)): ?>
                                    <div class="col-md-12">
                                        <?php echo LANG_VALUE_53; ?> <br>
                                        <select name="color_id" class="form-control select2" style="width:auto;">
                                            <?php
                                            $statement = $pdo->prepare("SELECT * FROM tbl_color");
                                            $statement->execute();
                                            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                                            foreach ($result as $row) {
                                                if(in_array($row['color_id'],$color)) {
                                                    ?>
                                                    <option value="<?php echo $row['color_id']; ?>"><?php echo $row['color_name']; ?></option>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <?php endif; ?>

                                </div>
                                
                            </div>
							<div class="p-price">
                                <span style="font-size:14px;"><?php echo LANG_VALUE_54; ?></span><br>
                                <span>
                                    <?php if($p_old_price!=''): ?>
                                        <del>P<?php echo $p_old_price; ?></del>
                                    <?php endif; ?> 
                                        P<?php echo $p_current_price; ?>
                                </span>
                            </div>
                            <?php
                            // Get fulfillment center stock from tbl_seller_inventory (summed across all FCs)
                            $fc_stock = null;
                            try {
                                require_once('seller/inc/inventory-helpers.php');
                                $inv_stmt = $pdo->prepare("
                                    SELECT SUM(quantity - reserved_quantity) as available_stock,
                                           SUM(quantity) as total_stock
                                    FROM tbl_seller_inventory
                                    WHERE product_id = ? AND seller_id = ? AND location_type = '" . LOCATION_FULFILLMENT_CENTER . "'
                                ");
                                $inv_stmt->execute([$_REQUEST['id'], $seller_id]);
                                $fc_stock = $inv_stmt->fetch(PDO::FETCH_ASSOC);
                                // Treat a row with NULL sums (no FC records) as no FC stock
                                if ($fc_stock && $fc_stock['available_stock'] === null) {
                                    $fc_stock = null;
                                }
                            } catch (Exception $e) {
                                $fc_stock = null;
                            }
                            ?>
                            <?php $avail = $fc_stock ? max(0, (int)$fc_stock['available_stock']) : 0; ?>
                            <div class="p-stock" style="margin: 10px 0 8px 0;">
                                <span style="font-size:13px; color:#555;">
                                    <strong>Stock Available:</strong>
                                    <?php if($avail <= 0): ?>
                                        <span style="color:#c0392b; font-weight:600;">Out of Stock</span>
                                    <?php elseif($avail <= 10): ?>
                                        <span style="color:#e67e22; font-weight:600;"><?php echo $avail; ?> left</span>
                                        <span style="font-size:11px; color:#e67e22;"> (Low Stock)</span>
                                    <?php else: ?>
                                        <span style="color:#27ae60; font-weight:600;"><?php echo number_format($avail); ?> available</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <input type="hidden" name="p_current_price" value="<?php echo $p_current_price; ?>">
                            <input type="hidden" name="p_name" value="<?php echo $p_name; ?>">
                            <input type="hidden" name="p_featured_photo" value="<?php echo $p_featured_photo; ?>">
							<div class="p-quantity">
                                <?php echo LANG_VALUE_55; ?> <br>
								<input type="number" class="input-text qty" step="1" min="1" max="<?php echo $avail; ?>" name="p_qty" value="1" title="Qty" size="4" pattern="[0-9]*" inputmode="numeric">
							</div>
							<div class="btn-cart btn-cart1">
                                <input type="submit" value="<?php echo LANG_VALUE_154; ?>" name="form_add_to_cart">
                                <input type="submit" value="Buy Now" name="form_buy_now" style="margin-left: 5px;">
							</div>
                            </form>
							<div class="share">
                                <?php echo LANG_VALUE_58; ?> <br>
								<div class="sharethis-inline-share-buttons"></div>
							</div>
						</div>
					</div>

					<!-- Shop Information Section -->
					<?php if($shop_name): 
					// Get shop_id for this seller
					$stmt = $pdo->prepare("SELECT shop_id, created_at FROM tbl_shop WHERE seller_id = ?");
					$stmt->execute([$seller_id]);
					$shop_data = $stmt->fetch(PDO::FETCH_ASSOC);
					$shop_id = $shop_data ? $shop_data['shop_id'] : 0;
					
					// Get total product count
					$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_product WHERE seller_id = ? AND p_is_active = 1 AND (p_approval_status = 'approved' OR p_approval_status IS NULL)");
					$stmt->execute([$seller_id]);
					$seller_products = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
					
					// Get ratings from SHOP reviews (tbl_seller_reviews)
					$stmt = $pdo->prepare("SELECT COUNT(*) as total, COALESCE(AVG(rating), 0) as avg_rating
					                       FROM tbl_seller_reviews 
					                       WHERE seller_id = ? AND status = 'active'");
					$stmt->execute([$seller_id]);
					$seller_rating_data = $stmt->fetch(PDO::FETCH_ASSOC);
					$seller_total_ratings = $seller_rating_data['total'];
					$seller_avg_rating = round($seller_rating_data['avg_rating'], 1);
					
					// Get response rate and time
					$seller_response_rate = 100;
					$seller_response_time = 'within minutes';
					try {
					    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_messages m 
					                           JOIN tbl_conversations c ON m.conversation_id = c.conversation_id 
					                           WHERE c.seller_id = ? AND m.sender_type = 'customer'");
					    $stmt->execute([$seller_id]);
					    $cust_msgs = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
					    
					    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_messages m 
					                           JOIN tbl_conversations c ON m.conversation_id = c.conversation_id 
					                           WHERE c.seller_id = ? AND m.sender_type = 'seller'");
					    $stmt->execute([$seller_id]);
					    $sell_msgs = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
					    
					    if ($cust_msgs > 0) {
					        $seller_response_rate = min(100, round(($sell_msgs / $cust_msgs) * 100));
					    }
					} catch (PDOException $e) { }
					
					// Get when seller joined and check if online
					$seller_joined = 'N/A';
					$seller_is_online = false;
					$stmt = $pdo->prepare("SELECT created_at, last_active FROM tbl_seller WHERE seller_id = ?");
					$stmt->execute([$seller_id]);
					$sdata = $stmt->fetch(PDO::FETCH_ASSOC);
					if ($sdata) {
					    if (isset($sdata['created_at'])) {
					        $diff_years = floor((time() - strtotime($sdata['created_at'])) / (365 * 24 * 60 * 60));
					        $diff_months = floor((time() - strtotime($sdata['created_at'])) / (30 * 24 * 60 * 60));
					        if ($diff_years >= 1) {
					            $seller_joined = $diff_years . ' Year' . ($diff_years > 1 ? 's' : '') . ' Ago';
					        } elseif ($diff_months >= 1) {
					            $seller_joined = $diff_months . ' Month' . ($diff_months > 1 ? 's' : '') . ' Ago';
					        } else {
					            $seller_joined = 'Recently';
					        }
					    }
					    // Check if seller is online (last active within 15 minutes)
					    if (isset($sdata['last_active']) && $sdata['last_active']) {
					        $seller_is_online = (time() - strtotime($sdata['last_active'])) < 900;
					    }
					}
					
					// Get follower count
					$seller_followers = 0;
					try {
					    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tbl_shop_followers WHERE shop_id = ?");
					    $stmt->execute([$shop_id]);
					    $seller_followers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
					} catch (PDOException $e) { }
					
					// Format large numbers function
					if (!function_exists('formatNumShort')) {
					    function formatNumShort($num) {
					        if ($num >= 1000000) return round($num / 1000000, 1) . 'M';
					        elseif ($num >= 1000) return round($num / 1000, 1) . 'K';
					        return $num;
					    }
					}
					?>
					<div class="row" style="margin-top: 30px; margin-bottom: 30px;">
						<div class="col-md-12">
							<div class="shop-info-section" style="border: 1px solid #ddd; border-radius: 8px; padding: 20px; background-color: #fff;">
								<div class="row">
									<!-- Shop Logo & Name -->
									<div class="col-md-4 col-sm-12" style="display: flex; align-items: center; margin-bottom: 15px;">
										<?php if($shop_logo && file_exists('assets/uploads/'.$shop_logo)): ?>
											<img src="assets/uploads/<?php echo $shop_logo; ?>" alt="<?php echo htmlspecialchars($shop_name); ?>" style="width: 80px; height: 80px; border-radius: 50%; border: 2px solid #ee4d2d; object-fit: cover;">
										<?php else: ?>
											<div style="width: 80px; height: 80px; background-color: #eee; border-radius: 50%; border: 2px solid #ee4d2d; display: flex; align-items: center; justify-content: center;">
												<i class="fa fa-store" style="font-size: 32px; color: #999;"></i>
											</div>
										<?php endif; ?>
										<div style="margin-left: 15px;">
											<h4 style="margin: 0 0 5px 0; color: #333;">
												<?php echo htmlspecialchars($shop_name); ?>
												<?php 
												$perfHelper = new SellerPerformanceHelper($pdo);
												echo $perfHelper->renderBadge($seller_id, 'small');
												?>
											</h4>
											<span style="font-size: 12px;">
												<?php if($seller_is_online): ?>
													<i class="fa fa-circle" style="color: #27ae60; font-size: 8px;"></i> <span style="color: #27ae60;">Online</span>
												<?php else: ?>
													<i class="fa fa-circle" style="color: #ccc; font-size: 8px;"></i> <span style="color: #999;">Offline</span>
												<?php endif; ?>
											</span>
											<div style="margin-top: 10px;">
												<?php if(isset($_SESSION['customer']) && $seller_id): ?>
													<a href="start-conversation.php?seller_id=<?php echo $seller_id; ?>&product_id=<?php echo $_REQUEST['id']; ?>" class="btn btn-sm" style="background: #ee4d2d; color: #fff; border-radius: 3px; margin-right: 5px;"><i class="fa fa-comments"></i> Chat Now</a>
												<?php else: ?>
													<a href="login.php" class="btn btn-sm" style="background: #ee4d2d; color: #fff; border-radius: 3px; margin-right: 5px;"><i class="fa fa-comments"></i> Chat Now</a>
												<?php endif; ?>
												<a href="shop.php?slug=<?php echo $shop_slug; ?>" class="btn btn-sm" style="background: transparent; color: #555; border: 1px solid #555; border-radius: 3px;"><i class="fa fa-store"></i> View Shop</a>
											</div>
										</div>
									</div>
									
									<!-- Seller Statistics - 2 columns per row -->
									<div class="col-md-8 col-sm-12">
										<div style="display: flex; flex-wrap: wrap; border-left: 1px solid #eee; padding-left: 15px; height: 100%;">
											<!-- Row 1 -->
											<div style="width: 50%; padding: 5px 10px;">
												<span style="color: #999; font-size: 12px;"><i class="fa fa-star"></i> Ratings</span>
												<div style="color: #ee4d2d; font-size: 14px; font-weight: 500;"><?php echo formatNumShort($seller_total_ratings); ?></div>
											</div>
											<div style="width: 50%; padding: 5px 10px; border-left: 1px solid #eee;">
												<span style="color: #999; font-size: 12px;"><i class="fa fa-shopping-bag"></i> Products</span>
												<div style="color: #ee4d2d; font-size: 14px; font-weight: 500;"><?php echo formatNumShort($seller_products); ?></div>
											</div>
											<!-- Row 2 -->
											<div style="width: 50%; padding: 5px 10px;">
												<span style="color: #999; font-size: 12px;"><i class="fa fa-comments"></i> Response Rate</span>
												<div style="color: #ee4d2d; font-size: 14px; font-weight: 500;"><?php echo $seller_response_rate; ?>%</div>
											</div>
											<div style="width: 50%; padding: 5px 10px; border-left: 1px solid #eee;">
												<span style="color: #999; font-size: 12px;"><i class="fa fa-clock-o"></i> Response Time</span>
												<div style="color: #ee4d2d; font-size: 14px; font-weight: 500;"><?php echo $seller_response_time; ?></div>
											</div>
											<!-- Row 3 -->
											<div style="width: 50%; padding: 5px 10px;">
												<span style="color: #999; font-size: 12px;"><i class="fa fa-calendar"></i> Joined</span>
												<div style="color: #ee4d2d; font-size: 14px; font-weight: 500;"><?php echo $seller_joined; ?></div>
											</div>
											<div style="width: 50%; padding: 5px 10px; border-left: 1px solid #eee;">
												<span style="color: #999; font-size: 12px;"><i class="fa fa-users"></i> Followers</span>
												<div style="color: #ee4d2d; font-size: 14px; font-weight: 500;"><?php echo formatNumShort($seller_followers); ?></div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php endif; ?>

					<!-- Shop Vouchers Section -->
					<?php if($seller_id):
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
					                       AND (v.applies_to = 'all_products' 
					                            OR (v.applies_to = 'specific_products' AND JSON_CONTAINS(v.product_ids, ?)))
					                       ORDER BY v.discount_value DESC
					                       LIMIT 5");
				$cust_id = isset($_SESSION['customer']['cust_id']) ? $_SESSION['customer']['cust_id'] : 0;
					$stmt->execute([$cust_id, $seller_id, $now, $now, json_encode(strval($_REQUEST['id']))]);
					$vouchers = $stmt->fetchAll(PDO::FETCH_ASSOC);
					
					// Check if customer is the owner of this shop (seller-customer link)
					$is_own_shop = false;
					if($cust_id > 0) {
					    $stmt_own = $pdo->prepare("SELECT seller_id FROM tbl_seller WHERE customer_id = ?");
					    $stmt_own->execute([$cust_id]);
					    $linked_seller = $stmt_own->fetch(PDO::FETCH_ASSOC);
					    if($linked_seller && $linked_seller['seller_id'] == $seller_id) {
					        $is_own_shop = true;
					    }
					}
					
					if(count($vouchers) > 0 && !$is_own_shop):
					?>
					<div class="row" style="margin-top: 20px;">
						<div class="col-md-12">
							<div style="background: linear-gradient(135deg, #fff5f5 0%, #fff 100%); border: 1px solid #ffcdd2; border-radius: 8px; padding: 15px;">
								<h4 style="margin: 0 0 15px 0; color: #e53935; font-size: 16px;">
									<i class="fa fa-ticket"></i> Shop Vouchers
								</h4>
								<div class="voucher-list">
									<?php foreach($vouchers as $voucher): 
									$discount_text = $voucher['discount_type'] == 'percentage' 
										? number_format($voucher['discount_value'], 0) . '% OFF'
										: '₱' . number_format($voucher['discount_value'], 0) . ' OFF';
									?>
									<div class="voucher-item" style="display: flex; align-items: center; justify-content: space-between; background: #fff; border: 1px dashed #e53935; border-radius: 6px; padding: 12px 15px; margin-bottom: 10px;">
										<div style="flex: 1;">
											<div style="display: flex; align-items: center; gap: 10px;">
												<span style="background: #e53935; color: #fff; padding: 4px 10px; border-radius: 4px; font-weight: bold; font-size: 14px;">
													<?php echo $discount_text; ?>
												</span>
												<span style="font-weight: 500; color: #333;"><?php echo htmlspecialchars($voucher['voucher_name']); ?></span>
											</div>
											<div style="margin-top: 5px; font-size: 12px; color: #666;">
												<?php if($voucher['min_purchase'] > 0): ?>
													Min. spend ₱<?php echo number_format($voucher['min_purchase'], 0); ?>
												<?php else: ?>
													No minimum spend
												<?php endif; ?>
												<?php if($voucher['discount_type'] == 'percentage' && $voucher['max_discount']): ?>
													• Capped at ₱<?php echo number_format($voucher['max_discount'], 0); ?>
												<?php endif; ?>
												• Valid until <?php echo date('M d', strtotime($voucher['end_date'])); ?>
											</div>
										</div>
										<div>
											<?php if($voucher['is_claimed']): ?>
												<button class="btn btn-sm" style="background: #4caf50; color: #fff; border: none; cursor: default;" disabled>
													<i class="fa fa-check"></i> Claimed
												</button>
											<?php else: ?>
												<button class="btn btn-sm btn-claim-voucher" 
												        data-voucher-id="<?php echo $voucher['voucher_id']; ?>"
												        style="background: #e53935; color: #fff; border: none;">
													<i class="fa fa-hand-pointer-o"></i> Claim
												</button>
											<?php endif; ?>
										</div>
									</div>
									<?php endforeach; ?>
								</div>
								<div style="font-size: 12px; color: #888; margin-top: 10px;">
									<i class="fa fa-info-circle"></i> Claim vouchers and use them at checkout
								</div>
							</div>
						</div>
					</div>
					<?php endif; // vouchers count ?>
					<?php endif; // seller_id ?>

					<div class="row">
						<div class="col-md-12">
							<!-- Nav tabs -->
							<ul class="nav nav-tabs" role="tablist">
								<li role="presentation" class="active"><a href="#description" aria-controls="description" role="tab" data-toggle="tab"><?php echo LANG_VALUE_59; ?></a></li>
								<li role="presentation"><a href="#feature" aria-controls="feature" role="tab" data-toggle="tab"><?php echo LANG_VALUE_60; ?></a></li>
                                <li role="presentation"><a href="#condition" aria-controls="condition" role="tab" data-toggle="tab"><?php echo LANG_VALUE_61; ?></a></li>
                                <li role="presentation"><a href="#return_policy" aria-controls="return_policy" role="tab" data-toggle="tab"><?php echo LANG_VALUE_62; ?></a></li>
                               <li role="presentation"><a href="#review" aria-controls="review" role="tab" data-toggle="tab"><?php echo LANG_VALUE_63; ?></a></li>
							</ul>

							<!-- Tab panes -->
							<div class="tab-content">
								<div role="tabpanel" class="tab-pane active" id="description" style="margin-top: -30px;">
									<p>
                                        <?php
                                        if($p_description == '') {
                                            echo LANG_VALUE_70;
                                        } else {
                                            echo $p_description;
                                        }
                                        ?>
									</p>
								</div>
                                <div role="tabpanel" class="tab-pane" id="feature" style="margin-top: -30px;">
                                    <p>
                                        <?php
                                        if($p_feature == '') {
                                            echo LANG_VALUE_71;
                                        } else {
                                            echo $p_feature;
                                        }
                                        ?>
                                    </p>
                                </div>
                                <div role="tabpanel" class="tab-pane" id="condition" style="margin-top: -30px;">
                                    <p>
                                        <?php
                                        if($p_condition == '') {
                                            echo LANG_VALUE_72;
                                        } else {
                                            echo $p_condition;
                                        }
                                        ?>
                                    </p>
                                </div>
                                <div role="tabpanel" class="tab-pane" id="return_policy" style="margin-top: -30px;">
                                    <p>
                                        <?php
                                        if($p_return_policy == '') {
                                            echo LANG_VALUE_73;
                                        } else {
                                            echo $p_return_policy;
                                        }
                                        ?>
                                    </p>
                                </div>
								<div role="tabpanel" class="tab-pane" id="review" style="margin-top: -30px;">

                                    <div class="review-form">
                                        <?php
                                        $statement = $pdo->prepare("SELECT * 
                                                            FROM tbl_rating t1 
                                                            JOIN tbl_customer t2 
                                                            ON t1.cust_id = t2.cust_id 
                                                            WHERE t1.p_id=?");
                                        $statement->execute(array($_REQUEST['id']));
                                        $total = $statement->rowCount();
                                        
                                        // Get AI Summary for this product
                                        if ($total >= 3) {
                                            require_once('admin/inc/AIReviewSummarizer.php');
                                            $aiSummarizer = new AIReviewSummarizer($pdo);
                                            $aiSummary = $aiSummarizer->getProductSummary($_REQUEST['id']);
                                            
                                            if ($aiSummary) {
                                                // Count reviews with comments for AI summary
                                                $commentCountStmt = $pdo->prepare("SELECT COUNT(*) FROM tbl_rating WHERE p_id = ? AND (status IS NULL OR status = 'active') AND comment IS NOT NULL AND comment != ''");
                                                $commentCountStmt->execute([$_REQUEST['id']]);
                                                $reviewsWithComments = $commentCountStmt->fetchColumn();
                                                ?>
                                                <div class="ai-summary-card" id="aiSummaryCard" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; padding: 25px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); color: white;">
                                                    <div style="display: flex; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
                                                        <i class="fa fa-robot" style="font-size: 28px; margin-right: 12px;"></i>
                                                        <h3 style="margin: 0; font-weight: 600;">AI-Powered Review Analysis</h3>
                                                        <span style="margin-left: auto; background: rgba(255,255,255,0.2); padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;">
                                                            <i class="fa fa-comment"></i> <?php echo $reviewsWithComments; ?> Reviews with Comments
                                                        </span>
                                                        <?php if ($reviewsWithComments >= 3): ?>
                                                        <button type="button" id="generateProductSummaryBtn" 
                                                                style="background: rgba(255,255,255,0.2); color: #fff; border: 1px solid rgba(255,255,255,0.4); border-radius: 20px; padding: 5px 15px; font-size: 12px; cursor: pointer;"
                                                                data-product-id="<?php echo $_REQUEST['id']; ?>">
                                                            <i class="fa fa-refresh"></i> Generate
                                                        </button>
                                                        <?php endif; ?>
                                                    </div>
                                                    
                                                    <!-- Sentiment Badge -->
                                                    <div style="margin-bottom: 20px;">
                                                        <?php 
                                                        $sentiment = $aiSummary['sentiment'] ?? 'positive';
                                                        $sentimentColors = [
                                                            'positive' => ['bg' => '#10b981', 'icon' => 'fa-smile-o'],
                                                            'mixed' => ['bg' => '#f59e0b', 'icon' => 'fa-meh-o'],
                                                            'negative' => ['bg' => '#ef4444', 'icon' => 'fa-frown-o']
                                                        ];
                                                        $sentimentStyle = $sentimentColors[$sentiment] ?? $sentimentColors['positive'];
                                                        ?>
                                                        <div style="display: inline-block; background: <?php echo $sentimentStyle['bg']; ?>; padding: 8px 16px; border-radius: 25px; font-size: 14px; font-weight: 600;">
                                                            <i class="fa <?php echo $sentimentStyle['icon']; ?>"></i> 
                                                            Overall Sentiment: <?php echo ucfirst($sentiment); ?>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Summary Text -->
                                                    <div style="background: rgba(255,255,255,0.95); padding: 20px; border-radius: 10px; margin-bottom: 20px; color: #333;">
                                                        <p style="margin: 0; line-height: 1.7; font-size: 15px;">
                                                            <strong style="color: #667eea;"><i class="fa fa-quote-left"></i> Summary:</strong><br>
                                                            <?php echo htmlspecialchars($aiSummary['summary'] ?? $aiSummary['summary_content'] ?? 'No summary available'); ?>
                                                        </p>
                                                    </div>
                                                    
                                                    <!-- Pros and Cons -->
                                                    <div class="row" style="margin-bottom: 15px;">
                                                        <?php if (!empty($aiSummary['pros'])): ?>
                                                        <div class="col-md-6" style="margin-bottom: 15px;">
                                                            <div style="background: rgba(16, 185, 129, 0.15); padding: 15px; border-radius: 10px; border-left: 4px solid #10b981;">
                                                                <h5 style="margin: 0 0 12px 0; color: white; font-weight: 600;">
                                                                    <i class="fa fa-thumbs-up"></i> What Customers Love
                                                                </h5>
                                                                <ul style="margin: 0; padding-left: 20px; color: white;">
                                                                    <?php foreach ($aiSummary['pros'] as $pro): ?>
                                                                        <li style="margin-bottom: 8px; line-height: 1.5;"><?php echo htmlspecialchars($pro); ?></li>
                                                                    <?php endforeach; ?>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <?php endif; ?>
                                                        
                                                        <?php if (!empty($aiSummary['cons'])): ?>
                                                        <div class="col-md-6">
                                                            <div style="background: rgba(251, 191, 36, 0.15); padding: 15px; border-radius: 10px; border-left: 4px solid #f59e0b;">
                                                                <h5 style="margin: 0 0 12px 0; color: white; font-weight: 600;">
                                                                    <i class="fa fa-exclamation-triangle"></i> Areas to Consider
                                                                </h5>
                                                                <ul style="margin: 0; padding-left: 20px; color: white;">
                                                                    <?php foreach ($aiSummary['cons'] as $con): ?>
                                                                        <li style="margin-bottom: 8px; line-height: 1.5;"><?php echo htmlspecialchars($con); ?></li>
                                                                    <?php endforeach; ?>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    
                                                    <!-- Footer -->
                                                    <div style="display: flex; align-items: center; justify-content: space-between; font-size: 11px; opacity: 0.8; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 12px;">
                                                        <span>
                                                            <i class="fa fa-clock-o"></i> 
                                                            Last updated: <?php echo isset($aiSummary['updated_at']) ? date('M d, Y g:i A', strtotime($aiSummary['updated_at'])) : date('M d, Y', strtotime($aiSummary['created_at'] ?? 'now')); ?>
                                                        </span>
                                                        <span>
                                                            <i class="fa fa-magic"></i> Powered by AI
                                                        </span>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                        }
                                        ?>
                                        <h2><?php echo LANG_VALUE_63; ?> (<?php echo $total; ?>)</h2>
                                        <?php
                                        if($total) {
                                            $j=0;
                                            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                                            foreach ($result as $row) {
                                                $j++;
                                                // Get review media if exists
                                                $mediaStmt = $pdo->prepare("SELECT * FROM tbl_rating_media WHERE rating_id = ?");
                                                $mediaStmt->execute([$row['rt_id']]);
                                                $reviewMedia = $mediaStmt->fetchAll(PDO::FETCH_ASSOC);
                                                ?>
                                                <div class="review-card" style="background: #f9f9f9; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                                                        <div>
                                                            <strong style="font-size: 16px;"><?php echo htmlspecialchars($row['cust_name']); ?></strong>
                                                            <?php if(isset($row['order_id']) && $row['order_id']): ?>
                                                                <span style="background: #e8f5e9; color: #2e7d32; font-size: 11px; padding: 2px 8px; border-radius: 10px; margin-left: 8px;">
                                                                    <i class="fa fa-check-circle"></i> Verified Purchase
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div style="text-align: right;">
                                                            <div class="rating" style="color: #ffc107;">
                                                                <?php for($i=1;$i<=5;$i++): ?>
                                                                    <?php if($i>$row['rating']): ?>
                                                                        <i class="fa fa-star-o"></i>
                                                                    <?php else: ?>
                                                                        <i class="fa fa-star"></i>
                                                                    <?php endif; ?>
                                                                <?php endfor; ?>
                                                            </div>
                                                            <?php if(isset($row['shop_rating']) && $row['shop_rating']): ?>
                                                                <div style="font-size: 12px; color: #666; margin-top: 5px;">
                                                                    <i class="fa fa-store"></i> Shop: 
                                                                    <?php for($i=1;$i<=5;$i++): ?>
                                                                        <?php if($i>$row['shop_rating']): ?>
                                                                            <i class="fa fa-star-o" style="font-size: 10px;"></i>
                                                                        <?php else: ?>
                                                                            <i class="fa fa-star" style="font-size: 10px; color: #f57224;"></i>
                                                                        <?php endif; ?>
                                                                    <?php endfor; ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    
                                                    <?php if($row['comment']): ?>
                                                        <p style="margin: 0 0 15px 0; color: #333; line-height: 1.6;"><?php echo nl2br(htmlspecialchars($row['comment'])); ?></p>
                                                    <?php endif; ?>
                                                    
                                                    <?php if(!empty($reviewMedia)): ?>
                                                        <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
                                                            <?php foreach($reviewMedia as $media): ?>
                                                                <?php if($media['media_type'] === 'image'): ?>
                                                                    <a href="assets/uploads/review_media/<?php echo $media['media_path']; ?>" class="popup">
                                                                        <img src="assets/uploads/review_media/<?php echo $media['media_path']; ?>" 
                                                                             style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd;">
                                                                    </a>
                                                                <?php elseif($media['media_type'] === 'video'): ?>
                                                                    <video controls style="max-width: 200px; border-radius: 6px;">
                                                                        <source src="assets/uploads/review_media/<?php echo $media['media_path']; ?>" type="video/mp4">
                                                                    </video>
                                                                <?php endif; ?>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    
                                                    <?php if(isset($row['created_at']) && $row['created_at']): ?>
                                                        <div style="font-size: 12px; color: #999; margin-top: 10px;">
                                                            <i class="fa fa-clock-o"></i> <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <?php
                                            }
                                        } else {
                                            echo '<p style="color: #666;">' . LANG_VALUE_74 . '</p>';
                                        }
                                        ?>
                                        
                                        <h2><?php echo LANG_VALUE_65; ?></h2>
                                        
                                        <!-- Review from completed orders message -->
                                        <div style="background: linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%); border-radius: 10px; padding: 25px; border-left: 4px solid #f57224;">
                                            <h4 style="margin: 0 0 10px 0; color: #f57224;">
                                                <i class="fa fa-star"></i> Want to review this product?
                                            </h4>
                                            <p style="margin: 0 0 15px 0; color: #666;">
                                                To ensure authentic reviews, you can rate this product after purchasing and receiving it.
                                            </p>
                                            <?php if(isset($_SESSION['customer'])): ?>
                                                <a href="customer-order.php?type=completed" class="btn btn-primary">
                                                    <i class="fa fa-shopping-bag"></i> Go to My Completed Orders
                                                </a>
                                            <?php else: ?>
                                                <p style="margin: 0;">
                                                    <a href="login.php" style="color: #f57224; text-decoration: underline;">Login</a> to view your orders and submit reviews.
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>

								</div>
							</div>
						</div>
					</div>

				</div>

			</div>
		</div>
	</div>
</div>

<div class="product bg-gray pt_70 pb_70">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="headline">
                    <h2><?php echo LANG_VALUE_155; ?></h2>
                    <h3><?php echo LANG_VALUE_156; ?></h3>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">

                <div class="product-carousel">

                    <?php
                    $statement = $pdo->prepare("SELECT * FROM tbl_product WHERE ecat_id=? AND p_id!=?");
                    $statement->execute(array($ecat_id,$_REQUEST['id']));
                    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($result as $row) {
                        ?>
                        <div class="item">
                            <div class="thumb">
                                <div class="photo" style="background-image:url(assets/uploads/<?php echo $row['p_featured_photo']; ?>);"></div>
                                <div class="overlay"></div>
                            </div>
                            <div class="text">
                                <h3><a href="product.php?id=<?php echo $row['p_id']; ?>"><?php echo $row['p_name']; ?></a></h3>
                                <h4>
                                    P<?php echo $row['p_current_price']; ?> 
                                    <?php if($row['p_old_price'] != ''): ?>
                                    <del>
                                        P<?php echo $row['p_old_price']; ?>
                                    </del>
                                    <?php endif; ?>
                                </h4>
                                <div class="rating">
                                    <?php
                                    $t_rating = 0;
                                    $statement1 = $pdo->prepare("SELECT * FROM tbl_rating WHERE p_id=?");
                                    $statement1->execute(array($row['p_id']));
                                    $tot_rating = $statement1->rowCount();
                                    if($tot_rating == 0) {
                                        $avg_rating = 0;
                                    } else {
                                        $result1 = $statement1->fetchAll(PDO::FETCH_ASSOC);
                                        foreach ($result1 as $row1) {
                                            $t_rating = $t_rating + $row1['rating'];
                                        }
                                        $avg_rating = $t_rating / $tot_rating;
                                    }
                                    ?>
                                    <?php
                                    if($avg_rating == 0) {
                                        echo '';
                                    }
                                    elseif($avg_rating == 1.5) {
                                        echo '
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                            <i class="fa fa-star-o"></i>
                                            <i class="fa fa-star-o"></i>
                                            <i class="fa fa-star-o"></i>
                                        ';
                                    } 
                                    elseif($avg_rating == 2.5) {
                                        echo '
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                            <i class="fa fa-star-o"></i>
                                            <i class="fa fa-star-o"></i>
                                        ';
                                    }
                                    elseif($avg_rating == 3.5) {
                                        echo '
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                            <i class="fa fa-star-o"></i>
                                        ';
                                    }
                                    elseif($avg_rating == 4.5) {
                                        echo '
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                        ';
                                    }
                                    else {
                                        for($i=1;$i<=5;$i++) {
                                            ?>
                                            <?php if($i>$avg_rating): ?>
                                                <i class="fa fa-star-o"></i>
                                            <?php else: ?>
                                                <i class="fa fa-star"></i>
                                            <?php endif; ?>
                                            <?php
                                        }
                                    }
                                    ?>
                                </div>
                                <p><a href="product.php?id=<?php echo $row['p_id']; ?>"><?php echo LANG_VALUE_154; ?></a></p>
                            </div>
                        </div>
                        <?php
                    }
                    ?>

                </div>

            </div>
        </div>
    </div>
</div>

<!-- Generate Product AI Summary Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const generateBtn = document.getElementById('generateProductSummaryBtn');
    if (generateBtn) {
        generateBtn.addEventListener('click', function() {
            const productId = this.dataset.productId;
            const btn = this;
            const originalHtml = btn.innerHTML;
            
            // Show loading state
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Generating...';
            
            fetch('ajax-generate-product-summary.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'product_id=' + productId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('AI summary generated successfully! The page will refresh.');
                    location.reload();
                } else {
                    alert(data.message || 'Failed to generate summary');
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while generating the summary');
                btn.disabled = false;
                btn.innerHTML = originalHtml;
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

