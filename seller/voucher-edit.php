<?php require_once('header.php'); ?>

<?php
$error_message = '';
$success_message = '';

// Check if voucher ID is provided
if(!isset($_GET['id'])) {
    header('location: vouchers.php');
    exit;
}

$voucher_id = intval($_GET['id']);
$seller_id = $_SESSION['seller']['seller_id'];

// Get voucher data and verify ownership
$stmt = $pdo->prepare("SELECT * FROM tbl_vouchers WHERE voucher_id = ? AND seller_id = ?");
$stmt->execute([$voucher_id, $seller_id]);
$voucher = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$voucher) {
    $_SESSION['voucher_error'] = 'Voucher not found or you do not have permission to edit it.';
    header('location: vouchers.php');
    exit;
}

// Check if voucher has been used (to prevent code changes)
$has_been_used = $voucher['used_count'] > 0;

if(isset($_POST['form1'])) {
    $valid = 1;
    
    // Validation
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
    
    if($valid == 1) {
        // Handle product selection
        $applies_to = $_POST['applies_to'];
        $product_ids = null;
        if($applies_to == 'specific_products' && !empty($_POST['product_ids'])) {
            $product_ids = json_encode($_POST['product_ids']);
        }
        
        // Build update query - don't update code if voucher has been used
        if($has_been_used) {
            $statement = $pdo->prepare("UPDATE tbl_vouchers SET
                voucher_name = ?,
                discount_type = ?,
                discount_value = ?,
                min_purchase = ?,
                max_discount = ?,
                usage_limit = ?,
                usage_limit_per_customer = ?,
                start_date = ?,
                end_date = ?,
                applies_to = ?,
                product_ids = ?,
                is_active = ?
            WHERE voucher_id = ? AND seller_id = ?");
            
            $statement->execute([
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
                isset($_POST['is_active']) ? 1 : 0,
                $voucher_id,
                $seller_id
            ]);
        } else {
            // Check if new voucher code already exists
            $stmt = $pdo->prepare("SELECT voucher_id FROM tbl_vouchers WHERE seller_id = ? AND voucher_code = ? AND voucher_id != ?");
            $stmt->execute([$seller_id, strtoupper($_POST['voucher_code']), $voucher_id]);
            if($stmt->rowCount() > 0) {
                $valid = 0;
                $error_message .= "This voucher code already exists. Please use a different code.<br>";
            } else {
                $statement = $pdo->prepare("UPDATE tbl_vouchers SET
                    voucher_code = ?,
                    voucher_name = ?,
                    discount_type = ?,
                    discount_value = ?,
                    min_purchase = ?,
                    max_discount = ?,
                    usage_limit = ?,
                    usage_limit_per_customer = ?,
                    start_date = ?,
                    end_date = ?,
                    applies_to = ?,
                    product_ids = ?,
                    is_active = ?
                WHERE voucher_id = ? AND seller_id = ?");
                
                $statement->execute([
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
                    isset($_POST['is_active']) ? 1 : 0,
                    $voucher_id,
                    $seller_id
                ]);
            }
        }
        
        if($valid == 1) {
            $_SESSION['voucher_success'] = 'Voucher updated successfully!';
            header('location: vouchers.php');
            exit;
        }
    }
}

// Parse existing product IDs
$selected_products = [];
if($voucher['product_ids']) {
    $selected_products = json_decode($voucher['product_ids'], true) ?: [];
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Edit Voucher: <code><?php echo htmlspecialchars($voucher['voucher_code']); ?></code></h1>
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
			
			<?php if($has_been_used): ?>
			<div class="callout callout-warning">
				<h4><i class="fa fa-lock"></i> Voucher Code Locked</h4>
				<p>This voucher has already been used <?php echo $voucher['used_count']; ?> time(s). The voucher code cannot be changed, but you can modify other settings.</p>
			</div>
			<?php endif; ?>

			<form class="form-horizontal" action="" method="post">
				<div class="box box-info">
					<div class="box-header with-border">
						<h3 class="box-title"><i class="fa fa-ticket"></i> Voucher Details</h3>
						<div class="box-tools pull-right">
							<span class="label label-info">Used: <?php echo $voucher['used_count']; ?> times</span>
						</div>
					</div>
					<div class="box-body">
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Voucher Code <span class="text-danger">*</span></label>
							<div class="col-sm-4">
								<?php if($has_been_used): ?>
									<input type="text" class="form-control" value="<?php echo htmlspecialchars($voucher['voucher_code']); ?>" disabled>
									<input type="hidden" name="voucher_code" value="<?php echo htmlspecialchars($voucher['voucher_code']); ?>">
									<small class="text-muted"><i class="fa fa-lock"></i> Code locked (voucher has been used)</small>
								<?php else: ?>
									<input type="text" name="voucher_code" class="form-control" id="voucher_code" 
									       value="<?php echo htmlspecialchars($voucher['voucher_code']); ?>"
									       style="text-transform: uppercase;">
								<?php endif; ?>
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Voucher Name <span class="text-danger">*</span></label>
							<div class="col-sm-4">
								<input type="text" name="voucher_name" class="form-control" 
								       value="<?php echo htmlspecialchars($voucher['voucher_name']); ?>">
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Discount Type <span class="text-danger">*</span></label>
							<div class="col-sm-4">
								<select name="discount_type" class="form-control" id="discount_type" onchange="toggleMaxDiscount()">
									<option value="percentage" <?php echo $voucher['discount_type'] == 'percentage' ? 'selected' : ''; ?>>Percentage (%)</option>
									<option value="fixed" <?php echo $voucher['discount_type'] == 'fixed' ? 'selected' : ''; ?>>Fixed Amount (₱)</option>
								</select>
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Discount Value <span class="text-danger">*</span></label>
							<div class="col-sm-4">
								<div class="input-group">
									<span class="input-group-addon" id="discount_addon"><?php echo $voucher['discount_type'] == 'percentage' ? '%' : '₱'; ?></span>
									<input type="number" name="discount_value" class="form-control" step="0.01" min="0.01"
									       value="<?php echo htmlspecialchars($voucher['discount_value']); ?>">
								</div>
							</div>
						</div>
						
						<div class="form-group" id="max_discount_group" <?php echo $voucher['discount_type'] == 'fixed' ? 'style="display:none;"' : ''; ?>>
							<label for="" class="col-sm-3 control-label">Max Discount Cap</label>
							<div class="col-sm-4">
								<div class="input-group">
									<span class="input-group-addon">₱</span>
									<input type="number" name="max_discount" class="form-control" step="0.01" min="0"
									       value="<?php echo htmlspecialchars($voucher['max_discount']); ?>">
								</div>
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Minimum Purchase</label>
							<div class="col-sm-4">
								<div class="input-group">
									<span class="input-group-addon">₱</span>
									<input type="number" name="min_purchase" class="form-control" step="0.01" min="0"
									       value="<?php echo htmlspecialchars($voucher['min_purchase']); ?>">
								</div>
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
								       value="<?php echo date('Y-m-d\TH:i', strtotime($voucher['start_date'])); ?>">
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Valid Until <span class="text-danger">*</span></label>
							<div class="col-sm-4">
								<input type="datetime-local" name="end_date" class="form-control"
								       value="<?php echo date('Y-m-d\TH:i', strtotime($voucher['end_date'])); ?>">
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Total Usage Limit</label>
							<div class="col-sm-4">
								<input type="number" name="usage_limit" class="form-control" min="1"
								       value="<?php echo htmlspecialchars($voucher['usage_limit']); ?>"
								       placeholder="Unlimited">
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Uses Per Customer</label>
							<div class="col-sm-4">
								<input type="number" name="usage_limit_per_customer" class="form-control" min="1"
								       value="<?php echo htmlspecialchars($voucher['usage_limit_per_customer']); ?>">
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
									       <?php echo $voucher['applies_to'] == 'all_products' ? 'checked' : ''; ?>
									       onchange="toggleProductSelect()"> All Products
								</label>
								<label class="radio-inline">
									<input type="radio" name="applies_to" value="specific_products"
									       <?php echo $voucher['applies_to'] == 'specific_products' ? 'checked' : ''; ?>
									       onchange="toggleProductSelect()"> Specific Products
								</label>
							</div>
						</div>
						
						<div class="form-group" id="product_select_group" <?php echo $voucher['applies_to'] == 'all_products' ? 'style="display:none;"' : ''; ?>>
							<label for="" class="col-sm-3 control-label">Select Products</label>
							<div class="col-sm-6">
								<select name="product_ids[]" class="form-control select2" multiple="multiple" id="product_ids">
									<?php
									$stmt = $pdo->prepare("SELECT p_id, p_name, p_current_price FROM tbl_product WHERE seller_id = ? AND p_is_active = 1 ORDER BY p_name ASC");
									$stmt->execute([$seller_id]);
									$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
									foreach($products as $product):
									?>
									<option value="<?php echo $product['p_id']; ?>"
									        <?php echo in_array($product['p_id'], $selected_products) ? 'selected' : ''; ?>>
										<?php echo htmlspecialchars($product['p_name']); ?> (₱<?php echo number_format($product['p_current_price'], 2); ?>)
									</option>
									<?php endforeach; ?>
								</select>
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
									       <?php echo $voucher['is_active'] ? 'checked' : ''; ?>>
									Enable this voucher
								</label>
							</div>
						</div>
						
						<div class="form-group">
							<label for="" class="col-sm-3 control-label"></label>
							<div class="col-sm-6">
								<button type="submit" class="btn btn-success" name="form1">
									<i class="fa fa-save"></i> Save Changes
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
</script>

<?php require_once('footer.php'); ?>
