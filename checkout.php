<?php require_once('header.php'); ?>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
foreach ($result as $row) {
    $banner_checkout = $row['banner_checkout'];
}
?>

<?php
if(!isset($_SESSION['cart_p_id'])) {
    header('location: cart.php');
    exit;
}
?>

<div class="page-banner" style="background-image: url(assets/uploads/<?php echo $banner_checkout; ?>)">
    <div class="overlay"></div>
    <div class="page-banner-inner">
        <h1><?php echo LANG_VALUE_22; ?></h1>
    </div>
</div>

<div class="page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                
                <?php if(!isset($_SESSION['customer'])): ?>
                    <p>
                        <a href="login.php" class="btn btn-md btn-danger"><?php echo LANG_VALUE_160; ?></a>
                    </p>
                <?php else: ?>

                <h3 class="special"><?php echo LANG_VALUE_26; ?></h3>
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

                        // Handle source_core if exists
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
                                <img src="assets/uploads/<?php echo $arr_cart_p_featured_photo[$i]; ?>" alt="">
                            </td>
                            <td><?php echo htmlspecialchars($arr_cart_p_name[$i]); ?></td>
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
                            <td><?php echo $arr_cart_p_qty[$i]; ?></td>
                            <td class="text-right">
                                <?php
                                $row_total_price = $arr_cart_p_current_price[$i]*$arr_cart_p_qty[$i];
                                $table_total_price = $table_total_price + $row_total_price;
                                ?>
                                P<?php echo $row_total_price; ?>
                            </td>
                        </tr>
                        <?php endfor; ?>           
                        <tr>
                            <th colspan="8" class="total-text"><?php echo LANG_VALUE_81; ?></th>
                            <th class="total-amount">P<?php echo number_format($table_total_price, 2); ?></th>
                        </tr>
                        <?php
                        $statement = $pdo->prepare("SELECT * FROM tbl_shipping_cost WHERE country_id=?");
                        $statement->execute(array($_SESSION['customer']['cust_country']));
                        $total = $statement->rowCount();
                        if($total) {
                            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($result as $row) {
                                $shipping_cost = $row['amount'];
                            }
                        } else {
                            $statement = $pdo->prepare("SELECT * FROM tbl_shipping_cost_all WHERE sca_id=1");
                            $statement->execute();
                            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($result as $row) {
                                $shipping_cost = $row['amount'];
                            }
                        }                        
                        ?>
                        <tr>
                            <td colspan="8" class="total-text"><?php echo LANG_VALUE_84; ?></td>
                            <td class="total-amount">P<?php echo number_format($shipping_cost, 2); ?></td>
                        </tr>
                        
                        <!-- Voucher Section -->
                        <?php
                        // Get customer's claimed vouchers
                        $cust_id = $_SESSION['customer']['cust_id'];
                        $now = date('Y-m-d H:i:s');
                        
                        // Get sellers from cart
                        $cart_seller_ids = [];
                        if(isset($_SESSION['cart_p_id'])) {
                            foreach($_SESSION['cart_p_id'] as $p_id) {
                                $stmt_seller = $pdo->prepare("SELECT seller_id FROM tbl_product WHERE p_id = ?");
                                $stmt_seller->execute([$p_id]);
                                $prod = $stmt_seller->fetch(PDO::FETCH_ASSOC);
                                if($prod && $prod['seller_id']) {
                                    $cart_seller_ids[] = $prod['seller_id'];
                                }
                            }
                        }
                        $cart_seller_ids = array_unique($cart_seller_ids);
                        $seller_ids_str = implode(',', array_map('intval', $cart_seller_ids));
                        
                        // Get available vouchers for products in cart
                        $available_vouchers = [];
                        $applied_voucher = isset($_SESSION['applied_voucher']) ? $_SESSION['applied_voucher'] : null;
                        
                        if(!empty($cart_seller_ids)) {
                            // Build placeholders for seller IDs (safe parameterized query)
                            $placeholders = implode(',', array_fill(0, count($cart_seller_ids), '?'));
                            $query_params = array_merge([$cust_id, $now, $now], array_values($cart_seller_ids));
                            
                            $stmt = $pdo->prepare("SELECT v.*, cv.times_used, sh.shop_name, s.seller_name
                                                   FROM tbl_customer_vouchers cv
                                                   JOIN tbl_vouchers v ON cv.voucher_id = v.voucher_id
                                                   LEFT JOIN tbl_seller s ON v.seller_id = s.seller_id
                                                   LEFT JOIN tbl_shop sh ON v.seller_id = sh.seller_id
                                                   WHERE cv.cust_id = ?
                                                   AND v.is_active = 1
                                                   AND v.start_date <= ?
                                                   AND v.end_date >= ?
                                                   AND (v.usage_limit IS NULL OR v.used_count < v.usage_limit)
                                                   AND cv.times_used < v.usage_limit_per_customer
                                                   AND v.seller_id IN ($placeholders)
                                                   ORDER BY v.discount_value DESC");
                            $stmt->execute($query_params);
                            $available_vouchers = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        }
                        ?>
                        <tr id="voucher-row">
                            <td colspan="8" class="total-text">
                                <i class="fa fa-ticket" style="color: #e53935;"></i> Voucher
                            </td>
                            <td>
                                <?php if(count($available_vouchers) > 0): ?>
                                    <?php if($applied_voucher): ?>
                                        <div id="applied-voucher-display">
                                            <span style="background: #4caf50; color: #fff; padding: 3px 8px; border-radius: 4px; font-size: 12px;">
                                                <i class="fa fa-check"></i> <?php echo htmlspecialchars($applied_voucher['voucher_code']); ?>
                                            </span>
                                            <button type="button" class="btn btn-xs btn-danger" id="remove-voucher-btn" style="margin-left: 5px;">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <select id="voucher-select" class="form-control" style="min-width: 150px; font-size: 12px;">
                                            <option value="">Select Voucher</option>
                                            <?php foreach($available_vouchers as $v): 
                                                $discount_text = $v['discount_type'] == 'percentage' 
                                                    ? $v['discount_value'] . '%' 
                                                    : '₱' . number_format($v['discount_value'], 0);
                                                $shop = $v['shop_name'] ?: $v['seller_name'];
                                            ?>
                                            <option value="<?php echo $v['voucher_id']; ?>" 
                                                    data-discount-type="<?php echo $v['discount_type']; ?>"
                                                    data-discount-value="<?php echo $v['discount_value']; ?>"
                                                    data-shop="<?php echo htmlspecialchars($shop); ?>">
                                                <?php echo $v['voucher_code']; ?> - <?php echo $discount_text; ?> OFF (<?php echo htmlspecialchars(substr($shop, 0, 15)); ?>)
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="button" class="btn btn-sm btn-primary" id="apply-voucher-btn" style="margin-top: 5px;">
                                            Apply
                                        </button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span style="color: #888; font-size: 12px;">No vouchers available</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        
                        <!-- Voucher Discount Row (hidden by default) -->
                        <tr id="voucher-discount-row" <?php if(!$applied_voucher): ?>style="display: none;"<?php endif; ?>>
                            <td colspan="8" class="total-text" style="color: #e53935;">
                                <i class="fa fa-minus-circle"></i> Voucher Discount
                                <span id="applied-voucher-name" style="font-size: 11px; color: #666;">
                                    <?php if($applied_voucher): ?>
                                        (<?php echo htmlspecialchars($applied_voucher['voucher_name']); ?>)
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td class="total-amount" style="color: #e53935;">
                                -<span id="voucher-discount-amount"><?php echo $applied_voucher ? 'P' . number_format($applied_voucher['discount_amount'], 2) : 'P0.00'; ?></span>
                            </td>
                        </tr>
                        
                        <input type="hidden" name="applied_voucher_id" id="applied_voucher_id" value="<?php echo $applied_voucher ? $applied_voucher['voucher_id'] : ''; ?>">
                        <input type="hidden" name="voucher_discount" id="voucher_discount_value" value="<?php echo $applied_voucher ? $applied_voucher['discount_amount'] : '0'; ?>">
                        
                        <tr>
                            <th colspan="8" class="total-text"><?php echo LANG_VALUE_82; ?></th>
                            <th class="total-amount">
                                <?php
                                $voucher_discount = $applied_voucher ? floatval($applied_voucher['discount_amount']) : 0;
                                $final_total = $table_total_price + $shipping_cost - $voucher_discount;
                                if($final_total < 0) $final_total = 0;
                                ?>
                                <span id="final-total-display">P<?php echo number_format($final_total, 2); ?></span>
                            </th>
                        </tr>
                    </table> 
                </div>

                

                <div class="billing-address">
                    <div class="row">
                        <div class="col-md-6">
                            <h3 class="special"><?php echo LANG_VALUE_161; ?></h3>
                            <table class="table table-responsive table-bordered table-hover table-striped bill-address">
                                <tr>
                                    <td><?php echo LANG_VALUE_102; ?></td>
                                    <td><?php echo $_SESSION['customer']['cust_b_name']; ?></p></td>
                                </tr>
                                <tr>
                                    <td><?php echo LANG_VALUE_103; ?></td>
                                    <td><?php echo $_SESSION['customer']['cust_b_cname']; ?></td>
                                </tr>
                                <tr>
                                    <td><?php echo LANG_VALUE_104; ?></td>
                                    <td><?php echo $_SESSION['customer']['cust_b_phone']; ?></td>
                                </tr>
                                <tr>
                                    <td><?php echo LANG_VALUE_106; ?></td>
                                    <td>
                                        <?php
                                        $statement = $pdo->prepare("SELECT * FROM tbl_country WHERE country_id=?");
                                        $statement->execute(array($_SESSION['customer']['cust_b_country']));
                                        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                                        foreach ($result as $row) {
                                            echo $row['country_name'];
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td><?php echo LANG_VALUE_105; ?></td>
                                    <td>
                                        <?php echo nl2br($_SESSION['customer']['cust_b_address']); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td><?php echo LANG_VALUE_107; ?></td>
                                    <td><?php echo $_SESSION['customer']['cust_b_city']; ?></td>
                                </tr>
                                <tr>
                                    <td><?php echo LANG_VALUE_108; ?></td>
                                    <td><?php echo $_SESSION['customer']['cust_b_state']; ?></td>
                                </tr>
                                <tr>
                                    <td><?php echo LANG_VALUE_109; ?></td>
                                    <td><?php echo $_SESSION['customer']['cust_b_zip']; ?></td>
                                </tr>                                
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h3 class="special"><?php echo LANG_VALUE_162; ?></h3>
                            <table class="table table-responsive table-bordered table-hover table-striped bill-address">
                                <tr>
                                    <td><?php echo LANG_VALUE_102; ?></td>
                                    <td><?php echo $_SESSION['customer']['cust_s_name']; ?></p></td>
                                </tr>
                                <tr>
                                    <td><?php echo LANG_VALUE_103; ?></td>
                                    <td><?php echo $_SESSION['customer']['cust_s_cname']; ?></td>
                                </tr>
                                <tr>
                                    <td><?php echo LANG_VALUE_104; ?></td>
                                    <td><?php echo $_SESSION['customer']['cust_s_phone']; ?></td>
                                </tr>
                                <tr>
                                    <td><?php echo LANG_VALUE_106; ?></td>
                                    <td>
                                        <?php
                                        $statement = $pdo->prepare("SELECT * FROM tbl_country WHERE country_id=?");
                                        $statement->execute(array($_SESSION['customer']['cust_s_country']));
                                        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                                        foreach ($result as $row) {
                                            echo $row['country_name'];
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td><?php echo LANG_VALUE_105; ?></td>
                                    <td>
                                        <?php echo nl2br($_SESSION['customer']['cust_s_address']); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td><?php echo LANG_VALUE_107; ?></td>
                                    <td><?php echo $_SESSION['customer']['cust_s_city']; ?></td>
                                </tr>
                                <tr>
                                    <td><?php echo LANG_VALUE_108; ?></td>
                                    <td><?php echo $_SESSION['customer']['cust_s_state']; ?></td>
                                </tr>
                                <tr>
                                    <td><?php echo LANG_VALUE_109; ?></td>
                                    <td><?php echo $_SESSION['customer']['cust_s_zip']; ?></td>
                                </tr> 
                            </table>
                        </div>
                    </div>                    
                </div>

                

                <div class="cart-buttons">
                    <ul>
                        <li><a href="cart.php" class="btn btn-primary"><?php echo LANG_VALUE_21; ?></a></li>
                    </ul>
                </div>

				<div class="clear"></div>
                <h3 class="special"><?php echo LANG_VALUE_33; ?></h3>
                <div class="row">
                    
                    	<?php
		                $checkout_access = 1;
		                if(
		                    ($_SESSION['customer']['cust_b_name']=='') ||
		                    ($_SESSION['customer']['cust_b_cname']=='') ||
		                    ($_SESSION['customer']['cust_b_phone']=='') ||
		                    ($_SESSION['customer']['cust_b_country']=='') ||
		                    ($_SESSION['customer']['cust_b_address']=='') ||
		                    ($_SESSION['customer']['cust_b_city']=='') ||
		                    ($_SESSION['customer']['cust_b_state']=='') ||
		                    ($_SESSION['customer']['cust_b_zip']=='') ||
		                    ($_SESSION['customer']['cust_s_name']=='') ||
		                    ($_SESSION['customer']['cust_s_cname']=='') ||
		                    ($_SESSION['customer']['cust_s_phone']=='') ||
		                    ($_SESSION['customer']['cust_s_country']=='') ||
		                    ($_SESSION['customer']['cust_s_address']=='') ||
		                    ($_SESSION['customer']['cust_s_city']=='') ||
		                    ($_SESSION['customer']['cust_s_state']=='') ||
		                    ($_SESSION['customer']['cust_s_zip']=='')
		                ) {
		                    $checkout_access = 0;
		                }
		                ?>
		                <?php if($checkout_access == 0): ?>
		                	<div class="col-md-12">
				                <div style="color:red;font-size:22px;margin-bottom:50px;">
			                        You must have to fill up all the billing and shipping information from your dashboard panel in order to checkout the order. Please fill up the information going to <a href="customer-billing-shipping-update.php" style="color:red;text-decoration:underline;">this link</a>.
			                    </div>
	                    	</div>
	                	<?php else: ?>
		                	<div class="col-md-4">
		                		
	                            <div class="row">

	                                <div class="col-md-12 form-group">
	                                    <label for="advFieldsStatus"><?php echo LANG_VALUE_34; ?> *</label>
                                        <select name="payment_method" class="form-control select2" id="advFieldsStatus">
                                            <option value=""><?php echo LANG_VALUE_35; ?></option>
                                            <option value="PayPal"><?php echo LANG_VALUE_36; ?></option>
                                            <option value="PayMongo">PayMongo (GCash/Paymaya)</option>
                                            <option value="Cash on Delivery"><?php echo LANG_VALUE_38; ?></option>
                                        </select>
	                                </div>

                                    <form class="paypal" action="<?php echo BASE_URL; ?>payment/paypal/payment_process.php" method="post" id="paypal_form" target="_blank">
                                        <input type="hidden" name="cmd" value="_xclick" />
                                        <input type="hidden" name="no_note" value="1" />
                                        <input type="hidden" name="lc" value="PH" />
                                        <input type="hidden" name="currency_code" value="PHP" />
                                        <input type="hidden" name="bn" value="PP-BuyNowBF:btn_buynow_LG.gif:NonHostedGuest" />

                                        <input type="hidden" name="final_total" value="<?php echo $final_total; ?>">
                                        <div class="col-md-12 form-group">
                                            <input type="submit" class="btn btn-primary" value="<?php echo LANG_VALUE_46; ?>" name="form1">
                                        </div>
                                    </form>



                                    <form action="payment/paymongo/confirm.php" method="post" id="paymongo_form" target="_blank">
                                    	<?php $csrf->echoInputField(); ?>
                                        <input type="hidden" name="amount" value="<?php echo $final_total; ?>">
                                        <div class="col-md-12 form-group">
                                            <input type="submit" class="btn btn-primary" value="<?php echo LANG_VALUE_46; ?>" name="form_paymongo">
                                        </div>
                                    </form>

                                    <form action="payment/cod/init.php" method="post" id="cod_form">
                                    	<?php $csrf->echoInputField(); ?>
                                        <input type="hidden" name="amount" value="<?php echo $final_total; ?>">
                                        <input type="hidden" name="voucher_id" id="cod_voucher_id" value="<?php echo $applied_voucher ? $applied_voucher['voucher_id'] : ''; ?>">
                                        <input type="hidden" name="voucher_discount" id="cod_voucher_discount" value="<?php echo $applied_voucher ? $applied_voucher['discount_amount'] : '0'; ?>">
                                        <div class="col-md-12 form-group">
                                            <p>Cash on Delivery: pay the courier when your order arrives.</p>
                                        </div>
                                        <div class="col-md-12 form-group">
                                            <input type="submit" class="btn btn-primary" value="<?php echo LANG_VALUE_46; ?>" name="form_cod">
                                        </div>
                                    </form>
	                                
	                            </div>
		                            
		                        
		                    </div>
		                <?php endif; ?>
                        
                </div>
                

                <?php endif; ?>

            </div>
        </div>
    </div>
</div>


<!-- Voucher Apply/Remove Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var subtotal = <?php echo $table_total_price; ?>;
    var shipping = <?php echo $shipping_cost; ?>;

    // Apply voucher button
    var applyBtn = document.getElementById('apply-voucher-btn');
    if(applyBtn) {
        applyBtn.addEventListener('click', function() {
            var voucherSelect = document.getElementById('voucher-select');
            var voucherId = voucherSelect ? voucherSelect.value : '';
            if(!voucherId) {
                alert('Please select a voucher');
                return;
            }

            applyBtn.disabled = true;
            applyBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Applying...';

            var formData = new FormData();
            formData.append('voucher_id', voucherId);

            fetch('ajax-apply-voucher.php', {
                method: 'POST',
                body: formData
            })
            .then(function(res) { return res.json(); })
            .then(function(response) {
                if(response.success) {
                    // Show discount row
                    var discountRow = document.getElementById('voucher-discount-row');
                    if(discountRow) discountRow.style.display = '';

                    var discountAmt = document.getElementById('voucher-discount-amount');
                    if(discountAmt) discountAmt.textContent = 'P' + response.discount_amount.toFixed(2);

                    var voucherName = document.getElementById('applied-voucher-name');
                    if(voucherName) voucherName.textContent = '(' + response.voucher.name + ')';

                    // Update final total display
                    var newTotal = subtotal + shipping - response.discount_amount;
                    if(newTotal < 0) newTotal = 0;
                    var finalDisplay = document.getElementById('final-total-display');
                    if(finalDisplay) finalDisplay.textContent = 'P' + newTotal.toFixed(2);

                    // Update hidden fields
                    var appliedVoucherId = document.getElementById('applied_voucher_id');
                    if(appliedVoucherId) appliedVoucherId.value = voucherId;
                    var voucherDiscountVal = document.getElementById('voucher_discount_value');
                    if(voucherDiscountVal) voucherDiscountVal.value = response.discount_amount;

                    // Update payment form amounts
                    var codVoucherId = document.getElementById('cod_voucher_id');
                    if(codVoucherId) codVoucherId.value = voucherId;
                    var codVoucherDiscount = document.getElementById('cod_voucher_discount');
                    if(codVoucherDiscount) codVoucherDiscount.value = response.discount_amount;
                    document.querySelectorAll('input[name="amount"]').forEach(function(el) { el.value = newTotal; });
                    document.querySelectorAll('input[name="final_total"]').forEach(function(el) { el.value = newTotal; });

                    // Reload page to show applied state
                    location.reload();
                } else {
                    alert(response.error || 'Failed to apply voucher.');
                    applyBtn.disabled = false;
                    applyBtn.innerHTML = 'Apply';
                }
            })
            .catch(function() {
                alert('An error occurred. Please try again.');
                applyBtn.disabled = false;
                applyBtn.innerHTML = 'Apply';
            });
        });
    }

    // Remove voucher button
    var removeBtn = document.getElementById('remove-voucher-btn');
    if(removeBtn) {
        removeBtn.addEventListener('click', function() {
            fetch('ajax-remove-voucher.php', { method: 'POST' })
            .then(function() { location.reload(); })
            .catch(function() { location.reload(); });
        });
    }
});
</script>

<?php require_once('footer.php'); ?>