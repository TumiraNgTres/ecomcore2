<?php require_once('header.php'); ?>

<?php
$error_message = '';
$success_message = '';

if(isset($_POST['form1'])) {
    $valid = 1;
    
    // Validation
    if(empty($_POST['voucher_code'])) {
        $valid = 0;
        $error_message .= "Voucher code is required<br>";
    }
    
    if(empty($_POST['voucher_name'])) {
        $valid = 0;
        $error_message .= "Voucher name is required<br>";
    }
    
    if(empty($_POST['discount_value']) || $_POST['discount_value'] <= 0) {
        $valid = 0;
        $error_message .= "Discount value must be greater than 0<br>";
    }
    
    if(empty($_POST['start_date']) || empty($_POST['end_date'])) {
        $valid = 0;
        $error_message .= "Start and end dates are required<br>";
    }
    
    if(!empty($_POST['start_date']) && !empty($_POST['end_date'])) {
        if(strtotime($_POST['end_date']) <= strtotime($_POST['start_date'])) {
            $valid = 0;
            $error_message .= "End date must be after start date<br>";
        }
    }
    
    // Percentage validation
    if($_POST['discount_type'] == 'percentage' && $_POST['discount_value'] > 100) {
        $valid = 0;
        $error_message .= "Percentage discount cannot exceed 100%<br>";
    }
    
    // Check if voucher code already exists for this seller
    if($valid == 1) {
        $seller_id = $_SESSION['seller']['seller_id'];
        $stmt = $pdo->prepare("SELECT voucher_id FROM tbl_vouchers WHERE seller_id = ? AND voucher_code = ?");
        $stmt->execute([$seller_id, strtoupper($_POST['voucher_code'])]);
        if($stmt->rowCount() > 0) {
            $valid = 0;
            $error_message .= "This voucher code already exists. Please use a different code.<br>";
        }
    }
    
    if($valid == 1) {
        $seller_id = $_SESSION['seller']['seller_id'];
        
        // Handle product selection
        $applies_to = $_POST['applies_to'];
        $product_ids = null;
        if($applies_to == 'specific_products' && !empty($_POST['product_ids'])) {
            $product_ids = json_encode($_POST['product_ids']);
        }
        
        $statement = $pdo->prepare("INSERT INTO tbl_vouchers (
            seller_id,
            voucher_code,
            voucher_name,
            discount_type,
            discount_value,
            min_purchase,
            max_discount,
            usage_limit,
            usage_limit_per_customer,
            start_date,
            end_date,
            applies_to,
            product_ids,
            is_active
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        
        $statement->execute([
            $seller_id,
            strtoupper($_POST['voucher_code']),
            $_POST['voucher_name'],
            $_POST['discount_type'],
            $_POST['discount_value'],
            !empty($_POST['min_purchase']) ? $_POST['min_purchase'] : 0,
            !empty($_POST['max_discount']) ? $_POST['max_discount'] : null,
            !empty($_POST['usage_limit']) ? $_POST['usage_limit'] : null,
            !empty($_POST['usage_limit_per_customer']) ? $_POST['usage_limit_per_customer'] : 1,
            $_POST['start_date'],
            $_POST['end_date'],
            $applies_to,
            $product_ids,
            isset($_POST['is_active']) ? 1 : 0
        ]);
        
        $_SESSION['voucher_success'] = 'Voucher created successfully!';
        header('location: vouchers.php');
        exit;
    }
}

// Generate random voucher code
function generateVoucherCode($length = 8) {
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $code = '';
    for($i = 0; $i < $length; $i++) {
        $code .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $code;
}
$suggested_code = generateVoucherCode();
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Create New Voucher</h1>
	</div>
	<div class="content-header-right">
		<a href="vouchers.php" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left"></i> Back to Vouchers</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">

			<?php if($error_message): ?>
			<div class="callout callout-danger">
				<p><?php echo $error_message; ?></p>
			</div>
			<?php endif; ?>

			<form class="form-horizontal" action="" method="post">
				<div class="box box-info">
					<div class="box-header with-border">
						<h3 class="box-title"><i class="fa fa-ticket"></i> Voucher Details</h3>
					</div>
					<div class="box-body">
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Voucher Code <span class="text-danger">*</span></label>
							<div class="col-sm-4">
								<div class="input-group">
									<input type="text" name="voucher_code" class="form-control" id="voucher_code" 
									       value="<?php echo isset($_POST['voucher_code']) ? htmlspecialchars($_POST['voucher_code']) : $suggested_code; ?>"
									       style="text-transform: uppercase;" placeholder="e.g., SAVE10">
									<span class="input-group-btn">
										<button type="button" class="btn btn-default" onclick="generateNewCode()">
											<i class="fa fa-refresh"></i> Generate
										</button>
									</span>
								</div>
								<small class="text-muted">Customers will enter this code to use the voucher</small>
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Voucher Name <span class="text-danger">*</span></label>
							<div class="col-sm-4">
								<input type="text" name="voucher_name" class="form-control" 
								       value="<?php echo isset($_POST['voucher_name']) ? htmlspecialchars($_POST['voucher_name']) : ''; ?>"
								       placeholder="e.g., 10% Off All Items">
								<small class="text-muted">Display name shown to customers</small>
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Discount Type <span class="text-danger">*</span></label>
							<div class="col-sm-4">
								<select name="discount_type" class="form-control" id="discount_type" onchange="toggleMaxDiscount()">
									<option value="percentage" <?php echo (isset($_POST['discount_type']) && $_POST['discount_type'] == 'percentage') ? 'selected' : ''; ?>>Percentage (%)</option>
									<option value="fixed" <?php echo (isset($_POST['discount_type']) && $_POST['discount_type'] == 'fixed') ? 'selected' : ''; ?>>Fixed Amount (₱)</option>
								</select>
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Discount Value <span class="text-danger">*</span></label>
							<div class="col-sm-4">
								<div class="input-group">
									<span class="input-group-addon" id="discount_addon">%</span>
									<input type="number" name="discount_value" class="form-control" step="0.01" min="0.01"
									       value="<?php echo isset($_POST['discount_value']) ? htmlspecialchars($_POST['discount_value']) : ''; ?>"
									       placeholder="10">
								</div>
							</div>
						</div>
						
						<div class="form-group" id="max_discount_group">
							<label for="" class="col-sm-3 control-label">Max Discount Cap</label>
							<div class="col-sm-4">
								<div class="input-group">
									<span class="input-group-addon">₱</span>
									<input type="number" name="max_discount" class="form-control" step="0.01" min="0"
									       value="<?php echo isset($_POST['max_discount']) ? htmlspecialchars($_POST['max_discount']) : ''; ?>"
									       placeholder="500">
								</div>
								<small class="text-muted">Maximum discount amount for percentage vouchers (optional)</small>
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Minimum Purchase</label>
							<div class="col-sm-4">
								<div class="input-group">
									<span class="input-group-addon">₱</span>
									<input type="number" name="min_purchase" class="form-control" step="0.01" min="0"
									       value="<?php echo isset($_POST['min_purchase']) ? htmlspecialchars($_POST['min_purchase']) : ''; ?>"
									       placeholder="100">
								</div>
								<small class="text-muted">Minimum order amount to use this voucher (optional)</small>
							</div>
						</div>
						
					</div>
				</div>
				
				<div class="box box-info">
					<div class="box-header with-border">
						<h3 class="box-title"><i class="fa fa-clock-o"></i> Validity & Usage</h3>
					</div>
					<div class="box-body">
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Valid From <span class="text-danger">*</span></label>
							<div class="col-sm-4">
								<input type="datetime-local" name="start_date" class="form-control"
								       value="<?php echo isset($_POST['start_date']) ? htmlspecialchars($_POST['start_date']) : date('Y-m-d\TH:i'); ?>">
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Valid Until <span class="text-danger">*</span></label>
							<div class="col-sm-4">
								<input type="datetime-local" name="end_date" class="form-control"
								       value="<?php echo isset($_POST['end_date']) ? htmlspecialchars($_POST['end_date']) : date('Y-m-d\TH:i', strtotime('+30 days')); ?>">
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Total Usage Limit</label>
							<div class="col-sm-4">
								<input type="number" name="usage_limit" class="form-control" min="1"
								       value="<?php echo isset($_POST['usage_limit']) ? htmlspecialchars($_POST['usage_limit']) : ''; ?>"
								       placeholder="Unlimited">
								<small class="text-muted">Total times this voucher can be used (leave blank for unlimited)</small>
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Uses Per Customer</label>
							<div class="col-sm-4">
								<input type="number" name="usage_limit_per_customer" class="form-control" min="1"
								       value="<?php echo isset($_POST['usage_limit_per_customer']) ? htmlspecialchars($_POST['usage_limit_per_customer']) : '1'; ?>"
								       placeholder="1">
								<small class="text-muted">How many times each customer can use this voucher</small>
							</div>
						</div>
						
					</div>
				</div>
				
				<div class="box box-info">
					<div class="box-header with-border">
						<h3 class="box-title"><i class="fa fa-shopping-bag"></i> Applicable Products</h3>
					</div>
					<div class="box-body">
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Applies To</label>
							<div class="col-sm-6">
								<label class="radio-inline">
									<input type="radio" name="applies_to" value="all_products" 
									       <?php echo (!isset($_POST['applies_to']) || $_POST['applies_to'] == 'all_products') ? 'checked' : ''; ?>
									       onchange="toggleProductSelect()"> All Products
								</label>
								<label class="radio-inline">
									<input type="radio" name="applies_to" value="specific_products"
									       <?php echo (isset($_POST['applies_to']) && $_POST['applies_to'] == 'specific_products') ? 'checked' : ''; ?>
									       onchange="toggleProductSelect()"> Specific Products
								</label>
							</div>
						</div>
						
						<div class="form-group" id="product_select_group" style="display: none;">
							<label for="" class="col-sm-3 control-label">Select Products</label>
							<div class="col-sm-6">
								<select name="product_ids[]" class="form-control select2" multiple="multiple" id="product_ids">
									<?php
									$seller_id = $_SESSION['seller']['seller_id'];
									$stmt = $pdo->prepare("SELECT p_id, p_name, p_current_price FROM tbl_product WHERE seller_id = ? AND p_is_active = 1 ORDER BY p_name ASC");
									$stmt->execute([$seller_id]);
									$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
									foreach($products as $product):
									?>
									<option value="<?php echo $product['p_id']; ?>"
									        <?php echo (isset($_POST['product_ids']) && in_array($product['p_id'], $_POST['product_ids'])) ? 'selected' : ''; ?>>
										<?php echo htmlspecialchars($product['p_name']); ?> (₱<?php echo number_format($product['p_current_price'], 2); ?>)
									</option>
									<?php endforeach; ?>
								</select>
								<small class="text-muted">Select which products this voucher can be applied to</small>
							</div>
						</div>
						
					</div>
				</div>
				
				<div class="box box-info">
					<div class="box-header with-border">
						<h3 class="box-title"><i class="fa fa-cog"></i> Voucher Status</h3>
					</div>
					<div class="box-body">
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Active</label>
							<div class="col-sm-6">
								<label class="checkbox-inline">
									<input type="checkbox" name="is_active" value="1" 
									       <?php echo (!isset($_POST['form1']) || isset($_POST['is_active'])) ? 'checked' : ''; ?>>
									Enable this voucher
								</label>
								<br><small class="text-muted">Inactive vouchers cannot be claimed or used by customers</small>
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label"></label>
							<div class="col-sm-6">
								<button type="submit" class="btn btn-success" name="form1">
									<i class="fa fa-check"></i> Create Voucher
								</button>
								<a href="vouchers.php" class="btn btn-default">Cancel</a>
							</div>
						</div>
						
					</div>
				</div>
				
			</form>

		</div>
	</div>
</section>

<script>
function generateNewCode() {
    var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    var code = '';
    for(var i = 0; i < 8; i++) {
        code += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    $('#voucher_code').val(code);
}

function toggleMaxDiscount() {
    var type = $('#discount_type').val();
    if(type == 'percentage') {
        $('#max_discount_group').show();
        $('#discount_addon').text('%');
    } else {
        $('#max_discount_group').hide();
        $('#discount_addon').text('₱');
    }
}

function toggleProductSelect() {
    var appliesTo = $('input[name="applies_to"]:checked').val();
    if(appliesTo == 'specific_products') {
        $('#product_select_group').show();
    } else {
        $('#product_select_group').hide();
    }
}

// Initialize on page load
$(document).ready(function() {
    toggleMaxDiscount();
    toggleProductSelect();
});
</script>

<?php require_once('footer.php'); ?>
