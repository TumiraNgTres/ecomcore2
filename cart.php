<?php require_once('header.php'); ?>
<?php require_once(__DIR__ . '/inc/CoreBridgeConfig.php'); ?>
<?php require_once(__DIR__ . '/inc/CoreSyncManager.php'); ?>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
foreach ($result as $row) {
    $banner_cart = $row['banner_cart'];
}
?>

<?php
$error_message = '';
if(isset($_POST['form1'])) {

    $csrf->verifyRequest();

    // Load Core 2 products
    $table_product_id = [];
    $table_quantity = [];
    $statement = $pdo->prepare("SELECT p_id, p_qty FROM tbl_product");
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    foreach ($result as $row) {
        $table_product_id[$row['p_id']] = $row['p_id'];
        $table_quantity[$row['p_id']] = $row['p_qty'];
    }
    
    // Load Core 1 synced products
    $core1_product_qty = [];
    try {
        $stmt = $pdo->prepare("SELECT source_id, p_qty FROM tbl_synced_products WHERE source_core = 'core1'");
        $stmt->execute();
        $core1Products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($core1Products as $p) {
            $core1_product_qty[$p['source_id']] = $p['p_qty'];
        }
    } catch (Exception $e) {
        // Table may not exist
    }

    // Build arrays from POST
    $arr1 = [];  // product_id
    $arr2 = [];  // quantity
    $arr3 = [];  // product_name
    $arr4 = [];  // source_core (if provided)
    
    $i = 0;
    foreach($_POST['product_id'] as $val) {
        $i++;
        $arr1[$i] = $val;
    }
    $i = 0;
    foreach($_POST['quantity'] as $val) {
        $i++;
        $arr2[$i] = $val;
    }
    $i = 0;
    foreach($_POST['product_name'] as $val) {
        $i++;
        $arr3[$i] = $val;
    }
    // Get source_core if available
    if (isset($_POST['source_core'])) {
        $i = 0;
        foreach($_POST['source_core'] as $val) {
            $i++;
            $arr4[$i] = $val;
        }
    }
    
    $allow_update = 1;
    for($i = 1; $i <= count($arr1); $i++) {
        $product_id = $arr1[$i];
        $requested_qty = $arr2[$i];
        $product_name = $arr3[$i];
        $source = isset($arr4[$i]) ? $arr4[$i] : 'core2';
        
        // Check stock based on source
        $max_qty = 0;
        if ($source == 'core1' && isset($core1_product_qty[$product_id])) {
            $max_qty = $core1_product_qty[$product_id];
        } elseif (isset($table_quantity[$product_id])) {
            $max_qty = $table_quantity[$product_id];
        }
        
        if ($max_qty < $requested_qty) {
            $allow_update = 0;
            $error_message .= '"' . $requested_qty . '" items are not available for "' . $product_name . '"\n';
        } else {
            $_SESSION['cart_p_qty'][$i] = $requested_qty;
        }
    }
    if ($allow_update == 0) {
        $error_message .= '\nOther items quantity are updated successfully!';
    }
    ?>
    
    <?php if($allow_update == 0): ?>
    	<script>alert('<?php echo $error_message; ?>');</script>
	<?php else: ?>
		<script>alert('All Items Quantity Update is Successful!');</script>
	<?php endif; ?>
    <?php

}
?>

<div class="page-banner" style="background-image: url(assets/uploads/<?php echo $banner_cart; ?>)">
    <div class="overlay"></div>
    <div class="page-banner-inner">
        <h1><?php echo LANG_VALUE_18; ?></h1>
    </div>
</div>

<div class="page">
	<div class="container">
		<div class="row">
			<div class="col-md-12">

                <?php if(!isset($_SESSION['cart_p_id'])): ?>
                    <?php echo '<h2 class="text-center">Cart is Empty!!</h2></br>'; ?>
                    <?php echo '<h4 class="text-center">Add products to the cart in order to view it here.</h4>'; ?>
                <?php else: ?>
                <form action="" method="post">
                    <?php $csrf->echoInputField(); ?>
				<div class="cart">
                    <table class="table table-responsive table-hover table-bordered">
                        <tr>
                            <th><?php echo '#' ?></th>
                            <th><?php echo LANG_VALUE_8; ?></th>
                            <th><?php echo LANG_VALUE_47; ?></th>
                            <th>Source</th>
                            <th><?php echo LANG_VALUE_157; ?></th>
                            <th><?php echo LANG_VALUE_158; ?></th>
                            <th><?php echo LANG_VALUE_159; ?></th>
                            <th><?php echo LANG_VALUE_55; ?></th>
                            <th class="text-right"><?php echo LANG_VALUE_82; ?></th>
                            <th class="text-center" style="width: 100px;"><?php echo LANG_VALUE_83; ?></th>
                        </tr>
                        <?php
                        $table_total_price = 0;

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
                        foreach($_SESSION['cart_size_name'] as $key => $value) 
                        {
                            $i++;
                            $arr_cart_size_name[$i] = $value;
                        }

                        $i=0;
                        foreach($_SESSION['cart_color_id'] as $key => $value) 
                        {
                            $i++;
                            $arr_cart_color_id[$i] = $value;
                        }

                        $i=0;
                        foreach($_SESSION['cart_color_name'] as $key => $value) 
                        {
                            $i++;
                            $arr_cart_color_name[$i] = $value;
                        }

                        $i=0;
                        foreach($_SESSION['cart_p_qty'] as $key => $value) 
                        {
                            $i++;
                            $arr_cart_p_qty[$i] = $value;
                        }

                        $i=0;
                        foreach($_SESSION['cart_p_current_price'] as $key => $value) 
                        {
                            $i++;
                            $arr_cart_p_current_price[$i] = $value;
                        }

                        $i=0;
                        foreach($_SESSION['cart_p_name'] as $key => $value) 
                        {
                            $i++;
                            $arr_cart_p_name[$i] = $value;
                        }

                        $i=0;
                        foreach($_SESSION['cart_p_featured_photo'] as $key => $value) 
                        {
                            $i++;
                            $arr_cart_p_featured_photo[$i] = $value;
                        }

                        // Get source_core for each item (default to 'core2' for older items)
                        $arr_cart_source_core = [];
                        if(isset($_SESSION['cart_source_core'])) {
                            $i=0;
                            foreach($_SESSION['cart_source_core'] as $key => $value) 
                            {
                                $i++;
                                $arr_cart_source_core[$i] = $value;
                            }
                        }
                        ?>
                        <?php for($i=1;$i<=count($arr_cart_p_id);$i++): ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td>
                                <?php
                                $photo_name = $arr_cart_p_featured_photo[$i];
                                $photo_path = $photo_name ? 'assets/uploads/'.$photo_name : '';
                                if($photo_path === '' || !file_exists($photo_path)) {
                                    $photo_path = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==';
                                }
                                ?>
                                <img src="<?php echo $photo_path; ?>" alt="">
                            </td>
                            <td>
                                <?php echo htmlspecialchars($arr_cart_p_name[$i]); ?>
                            </td>
                            <td>
                                <?php 
                                $item_source = isset($arr_cart_source_core[$i]) ? $arr_cart_source_core[$i] : 'core2';
                                if($item_source == 'core1'): ?>
                                    <span class="label label-success"><i class="fa fa-link"></i> Partner</span>
                                <?php else: ?>
                                    <span class="label label-primary">Local</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $arr_cart_size_name[$i]; ?></td>
                            <td><?php echo $arr_cart_color_name[$i]; ?></td>
                            <td>P<?php echo $arr_cart_p_current_price[$i]; ?></td>
                            <td>
                                <input type="hidden" name="product_id[]" value="<?php echo $arr_cart_p_id[$i]; ?>">
                                <input type="hidden" name="product_name[]" value="<?php echo htmlspecialchars($arr_cart_p_name[$i]); ?>">
                                <input type="hidden" name="source_core[]" value="<?php echo $item_source; ?>">
                                <input type="number" class="input-text qty text" step="1" min="1" max="" name="quantity[]" value="<?php echo $arr_cart_p_qty[$i]; ?>" title="Qty" size="4" pattern="[0-9]*" inputmode="numeric">
                            </td>
                            <td class="text-right">
                                <?php
                                $row_total_price = $arr_cart_p_current_price[$i]*$arr_cart_p_qty[$i];
                                $table_total_price = $table_total_price + $row_total_price;
                                ?>
                                P<?php echo $row_total_price; ?>
                            </td>
                            <td class="text-center">
    <button type="button" class="trash" style="border:none;background:none;" onclick="confirm_delete(<?php echo $arr_cart_p_id[$i]; ?>, <?php echo $arr_cart_size_id[$i]; ?>, <?php echo $arr_cart_color_id[$i]; ?>)">
        <i class="fa fa-trash" style="color:red;"></i>
    </button>
</td>
                        </tr>
                        <?php endfor; ?>
                        <tr>
                            <th colspan="8" class="total-text">Total</th>
                            <th class="total-amount">P<?php echo number_format($table_total_price, 2); ?></th>
                            <th></th>
                        </tr>
                    </table> 
                </div>

                <div class="cart-buttons">
                    <ul>
                        <li><input type="submit" value="<?php echo LANG_VALUE_20; ?>" class="btn btn-primary" name="form1"></li>
                        <li><a href="index.php" class="btn btn-primary"><?php echo LANG_VALUE_85; ?></a></li>
                        <li><a href="checkout.php" class="btn btn-primary"><?php echo LANG_VALUE_23; ?></a></li>
                    </ul>
                </div>
                </form>
                
                <form action="cart-item-delete.php" method="post" id="delete_form" style="display: none;">
                    <input type="hidden" name="id" id="delete_id">
                    <input type="hidden" name="size" id="delete_size">
                    <input type="hidden" name="color" id="delete_color">
                    <?php $csrf->echoInputField(); ?>
                </form>

                <?php endif; ?>

			</div>
		</div>
	</div>
</div>

<script>
function confirm_delete(id, size, color) {
    if (confirm("Sure you want to delete this item?")) {
        document.getElementById('delete_id').value = id;
        document.getElementById('delete_size').value = size;
        document.getElementById('delete_color').value = color;
        document.getElementById('delete_form').submit();
    }
}
</script>
<?php require_once('footer.php'); ?>
