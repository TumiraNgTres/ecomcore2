<?php require_once('header.php'); ?>

<?php
require_once('inc/CSRF_Protect.php');
require_once('inc/inventory-helpers.php');

$csrf = new CSRF_Protect();
$seller_id = $_SESSION['seller']['seller_id'];

$error_message = '';

// Get product_id and optional inventory_id from query string
$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;

// Fetch the product (must belong to this seller)
$product = null;
if ($product_id > 0) {
    $stmt = $pdo->prepare("SELECT p_id, p_name, p_featured_photo, p_current_price, p_qty FROM tbl_product WHERE p_id = ? AND seller_id = ?");
    $stmt->execute([$product_id, $seller_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$product) {
    header('location: inventory-management.php');
    exit;
}

// Handle form submission
if (isset($_POST['form_restock'])) {
    if (!$csrf->validate_token()) {
        $error_message = 'Invalid security token. Please refresh and try again.';
    } else {
        $qty_to_add = isset($_POST['qty_to_add']) ? (int)$_POST['qty_to_add'] : 0;

        if ($qty_to_add <= 0) {
            $error_message = 'Please enter a valid quantity greater than 0.';
        } else {
            try {
                $pdo->beginTransaction();

                // Update/create warehouse inventory record
                updateInventoryQuantity(
                    $pdo,
                    $seller_id,
                    $product_id,
                    LOCATION_SELLER_WAREHOUSE,
                    null,
                    $qty_to_add
                );

                // Sync tbl_product.p_qty with the new warehouse total
                $stmt = $pdo->prepare("SELECT quantity FROM tbl_seller_inventory WHERE seller_id = ? AND product_id = ? AND location_type = ?");
                $stmt->execute([$seller_id, $product_id, LOCATION_SELLER_WAREHOUSE]);
                $newInventory = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($newInventory) {
                    $stmt2 = $pdo->prepare("UPDATE tbl_product SET p_qty = ? WHERE p_id = ? AND seller_id = ?");
                    $stmt2->execute([$newInventory['quantity'], $product_id, $seller_id]);
                }

                $pdo->commit();

                header('location: inventory-management.php?restock_success=1#low-stock');
                exit;

            } catch (Exception $e) {
                $pdo->rollBack();
                $error_message = 'Error updating inventory: ' . $e->getMessage();
            }
        }
    }
}

// Re-fetch inventory after any DB changes for display
$stmt = $pdo->prepare("SELECT * FROM tbl_seller_inventory WHERE seller_id = ? AND product_id = ? AND location_type = ?");
$stmt->execute([$seller_id, $product_id, LOCATION_SELLER_WAREHOUSE]);
$inventory = $stmt->fetch(PDO::FETCH_ASSOC);

$current_qty   = $inventory ? (int)$inventory['quantity'] : (int)$product['p_qty'];
$min_level     = $inventory ? (int)$inventory['min_stock_level'] : DEFAULT_MIN_STOCK_LEVEL;
$reorder_point = $inventory ? (int)$inventory['reorder_point'] : DEFAULT_REORDER_POINT;

// Suggest a reorder quantity: enough to reach 2× the reorder point
$suggested_qty = max(1, ($reorder_point * 2) - $current_qty);
?>

<?php outputSafeAlert($error_message, 'error'); ?>

<section class="content-header">
	<div class="content-header-left">
		<h1><i class="fa fa-refresh"></i> Restock Product</h1>
	</div>
	<div class="content-header-right">
		<a href="inventory-management.php" class="btn btn-default btn-sm"><i class="fa fa-arrow-left"></i> Back to Inventory</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<!-- Product Info Card -->
		<div class="col-md-4">
			<div class="box box-primary">
				<div class="box-header with-border">
					<h3 class="box-title">Product Details</h3>
				</div>
				<div class="box-body text-center">
					<img src="../assets/uploads/<?php echo htmlspecialchars($product['p_featured_photo']); ?>"
					     alt="<?php echo htmlspecialchars($product['p_name']); ?>"
					     style="width:120px;height:120px;object-fit:cover;border-radius:6px;margin-bottom:12px;">
					<h4><?php echo htmlspecialchars($product['p_name']); ?></h4>
					<p class="text-muted">Price: <strong>₱<?php echo number_format($product['p_current_price'], 2); ?></strong></p>
				</div>

				<div class="box-footer">
					<div class="row text-center">
						<div class="col-xs-4">
							<div class="description-block border-right">
								<span class="description-percentage <?php echo $current_qty <= 0 ? 'text-red' : ($current_qty <= $min_level ? 'text-yellow' : 'text-green'); ?>">
									<i class="fa fa-cubes"></i>
								</span>
								<h5 class="description-header"><?php echo number_format($current_qty); ?></h5>
								<span class="description-text">CURRENT</span>
							</div>
						</div>
						<div class="col-xs-4">
							<div class="description-block border-right">
								<span class="description-percentage text-yellow">
									<i class="fa fa-exclamation-triangle"></i>
								</span>
								<h5 class="description-header"><?php echo number_format($min_level); ?></h5>
								<span class="description-text">MIN LEVEL</span>
							</div>
						</div>
						<div class="col-xs-4">
							<div class="description-block">
								<span class="description-percentage text-blue">
									<i class="fa fa-refresh"></i>
								</span>
								<h5 class="description-header"><?php echo number_format($reorder_point); ?></h5>
								<span class="description-text">REORDER PT</span>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Stock Status Alert -->
			<?php if ($current_qty <= 0): ?>
			<div class="alert alert-danger">
				<i class="fa fa-times-circle"></i> <strong>Out of Stock!</strong> This product has no remaining inventory.
			</div>
			<?php elseif ($current_qty <= $min_level): ?>
			<div class="alert alert-warning">
				<i class="fa fa-exclamation-triangle"></i> <strong>Low Stock!</strong> Current stock is below the minimum level.
			</div>
			<?php elseif ($current_qty <= $reorder_point): ?>
			<div class="alert alert-info">
				<i class="fa fa-info-circle"></i> <strong>Reorder Soon.</strong> Stock is below the reorder point.
			</div>
			<?php endif; ?>
		</div>

		<!-- Restock Form -->
		<div class="col-md-8">
			<div class="box box-success">
				<div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-plus-circle"></i> Add Stock to Warehouse</h3>
				</div>
				<form action="" method="post">
					<?php echo $csrf->get_token_field(); ?>
					<div class="box-body">

						<div class="alert alert-info" style="margin-bottom:20px;">
							<i class="fa fa-info-circle"></i>
							Use this form when you have received new physical stock from your supplier and want to record it in the system.
							After restocking your warehouse, you can <a href="inventory-shipment-add.php?product_id=<?php echo $product_id; ?>">create a shipment</a> to send stock to a Fulfillment Center.
						</div>

						<div class="form-group">
							<label for="qty_to_add">Quantity Received <span class="text-danger">*</span></label>
							<div class="input-group">
								<span class="input-group-addon"><i class="fa fa-cubes"></i></span>
								<input type="number"
								       name="qty_to_add"
								       id="qty_to_add"
								       class="form-control input-lg"
								       min="1"
								       value="<?php echo $suggested_qty; ?>"
								       placeholder="Enter quantity to add"
								       required>
							</div>
							<p class="help-block">
								Suggested quantity: <strong><?php echo number_format($suggested_qty); ?></strong>
								(to reach 2× the reorder point of <?php echo number_format($reorder_point); ?>)
							</p>
						</div>



						<!-- Preview panel -->
						<div class="well well-sm" id="stock-preview">
							<strong>After restocking:</strong>
							Current: <strong><?php echo number_format($current_qty); ?></strong>
							+ Added: <strong id="preview-add"><?php echo number_format($suggested_qty); ?></strong>
							= <strong class="text-green" id="preview-total"><?php echo number_format($current_qty + $suggested_qty); ?></strong> units
						</div>

					</div>
					<div class="box-footer">
						<button type="submit" name="form_restock" class="btn btn-success btn-lg">
							<i class="fa fa-check"></i> Confirm Restock
						</button>
						<a href="inventory-management.php" class="btn btn-default btn-lg" style="margin-left:10px;">
							<i class="fa fa-times"></i> Cancel
						</a>
						<a href="inventory-shipment-add.php" class="btn btn-primary btn-lg pull-right">
							<i class="fa fa-truck"></i> Create Shipment to FC
						</a>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>

<script>
$(document).ready(function() {
    var currentQty = <?php echo $current_qty; ?>;

    $('#qty_to_add').on('input', function() {
        var added = parseInt($(this).val(), 10) || 0;
        var total = currentQty + added;
        $('#preview-add').text(added.toLocaleString());
        $('#preview-total').text(total.toLocaleString());
    });
});
</script>

<?php require_once('footer.php'); ?>
