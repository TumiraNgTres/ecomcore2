<?php require_once('header.php'); ?>

<?php
require_once('inc/CSRF_Protect.php');
require_once('inc/inventory-helpers.php');

$csrf = new CSRF_Protect();
$seller_id = $_SESSION['seller']['seller_id'];

$error_message = '';
$success_message = '';

// Get fulfillment centers
$fulfillment_centers = getFulfillmentCenters($pdo);

// Get seller's products with warehouse inventory
$statement = $pdo->prepare("SELECT 
    tp.p_id,
    tp.p_name,
    tp.p_featured_photo,
    tp.p_current_price,
    COALESCE(tsi.quantity, tp.p_qty, 0) as available_quantity
FROM tbl_product tp
LEFT JOIN tbl_seller_inventory tsi ON tp.p_id = tsi.product_id AND tsi.seller_id = ? AND tsi.location_type = ?
WHERE tp.seller_id = ? AND tp.p_is_active = 1
ORDER BY tp.p_name ASC");
$statement->execute(array($seller_id, LOCATION_SELLER_WAREHOUSE, $seller_id));
$products = $statement->fetchAll(PDO::FETCH_ASSOC);

// Pre-selected center from query string
$preselected_center = isset($_GET['center_id']) ? (int)$_GET['center_id'] : 0;

if(isset($_POST['form1'])) {
    // Validate CSRF token first
    if(!$csrf->validate_token()) {
        $error_message = 'Invalid security token. Please refresh and try again.';
    } else {
        $valid = 1;
        
        if(empty($_POST['fulfillment_center_id'])) {
            $valid = 0;
            $error_message .= 'Please select a fulfillment center<br>';
        }
        
        if(empty($_POST['shipment_date'])) {
            $valid = 0;
            $error_message .= 'Shipment date is required<br>';
        }
        
        if(!isset($_POST['product_id']) || count($_POST['product_id']) == 0) {
            $valid = 0;
            $error_message .= 'Please select at least one product<br>';
        } else {
            // Validate quantities (basic validation)
            foreach($_POST['product_id'] as $key => $product_id) {
                if(empty($_POST['quantity'][$key]) || $_POST['quantity'][$key] <= 0) {
                    $valid = 0;
                    $error_message .= 'Please enter valid quantities for all selected products<br>';
                    break;
                }
            }
            
            // Server-side inventory validation (prevents race conditions)
            if($valid == 1) {
                foreach($_POST['product_id'] as $key => $product_id) {
                    $quantity = (int)$_POST['quantity'][$key];
                    if($quantity > 0) {
                        $validation = validateInventoryTransfer($pdo, $seller_id, (int)$product_id, $quantity);
                        if(!$validation['valid']) {
                            $valid = 0;
                            // Get product name for better error message
                            $stmt = $pdo->prepare("SELECT p_name FROM tbl_product WHERE p_id = ?");
                            $stmt->execute([(int)$product_id]);
                            $prod = $stmt->fetch(PDO::FETCH_ASSOC);
                            $prodName = $prod ? $prod['p_name'] : "Product #$product_id";
                            $error_message .= htmlspecialchars($prodName) . ': ' . $validation['message'] . '<br>';
                        }
                    }
                }
            }
        }
    
    if($valid == 1) {
        try {
            $pdo->beginTransaction();
            
            // Create shipment
            $statement = $pdo->prepare("INSERT INTO tbl_fulfillment_shipment 
                (seller_id, fulfillment_center_id, shipment_date, expected_arrival_date, status, tracking_number, notes) 
                VALUES (?, ?, ?, ?, 'pending', ?, ?)");
            $statement->execute(array(
                $seller_id,
                $_POST['fulfillment_center_id'],
                $_POST['shipment_date'],
                !empty($_POST['expected_arrival_date']) ? $_POST['expected_arrival_date'] : null,
                !empty($_POST['tracking_number']) ? $_POST['tracking_number'] : null,
                !empty($_POST['notes']) ? $_POST['notes'] : null
            ));
            
            $shipment_id = $pdo->lastInsertId();
            
            // Add shipment items and deduct from warehouse inventory
            foreach($_POST['product_id'] as $key => $product_id) {
                $quantity = (int)$_POST['quantity'][$key];
                
                if($quantity > 0) {
                    // Insert shipment item
                    $statement = $pdo->prepare("INSERT INTO tbl_fulfillment_shipment_item 
                        (shipment_id, product_id, quantity) VALUES (?, ?, ?)");
                    $statement->execute(array($shipment_id, $product_id, $quantity));
                    
                    // Deduct from warehouse inventory immediately
                    // This prevents overselling stock that's in transit
                    updateInventoryQuantity(
                        $pdo,
                        $seller_id,
                        $product_id,
                        LOCATION_SELLER_WAREHOUSE,
                        null,
                        -$quantity  // Negative to deduct
                    );
                }
            }
            
            $pdo->commit();
            $success_message = 'Shipment created successfully!';
            header('location: inventory-shipment-view.php?id='.$shipment_id);
            exit;
            
        } catch(Exception $e) {
            $pdo->rollBack();
            $error_message = 'Error creating shipment: ' . $e->getMessage();
        }
    }
    } // End CSRF validation
}
?>

<?php
outputSafeAlert($error_message, 'error');
outputSafeAlert($success_message, 'success');
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Create New Shipment</h1>
	</div>
	<div class="content-header-right">
		<a href="inventory-shipment.php" class="btn btn-primary btn-sm">Back to Shipments</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Shipment Information</h3>
				</div>
				<form action="" method="post">
					<?php echo $csrf->get_token_field(); ?>
					<div class="box-body">
						<div class="form-group">
							<label for="fulfillment_center_id">Fulfillment Center <span class="text-danger">*</span></label>
							<select name="fulfillment_center_id" id="fulfillment_center_id" class="form-control select2" required>
								<option value="">Select Fulfillment Center</option>
								<?php foreach($fulfillment_centers as $center): ?>
									<option value="<?php echo $center['center_id']; ?>" <?php echo $preselected_center == $center['center_id'] ? 'selected' : ''; ?>>
										<?php echo htmlspecialchars($center['center_name']); ?> - <?php echo htmlspecialchars($center['center_city']); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
						
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="shipment_date">Shipment Date <span class="text-danger">*</span></label>
									<input type="date" name="shipment_date" id="shipment_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="expected_arrival_date">Expected Arrival Date</label>
									<input type="date" name="expected_arrival_date" id="expected_arrival_date" class="form-control">
								</div>
							</div>
						</div>
						
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="tracking_number">Tracking Number</label>
									<input type="text" name="tracking_number" id="tracking_number" class="form-control" placeholder="Enter tracking number">
								</div>
							</div>
						</div>
						
						<div class="form-group">
							<label for="notes">Notes</label>
							<textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Additional notes about this shipment"></textarea>
						</div>
						
						<hr>
						
						<div class="form-group">
						    <label for="quick-add-product">Quick-Add Product</label>
						    <select id="quick-add-product" class="form-control select2">
						        <option value="">Select a product to add</option>
						        <?php foreach($products as $product): ?>
						            <option value="<?php echo $product['p_id']; ?>">
						                <?php echo htmlspecialchars($product['p_name']); ?>
						            </option>
						        <?php endforeach; ?>
						    </select>
						</div>
						
						<div class="form-group">
						    <label for="barcode-input">Scan or Enter Barcode</label>
						    <div class="input-group">
						        <input type="text" id="barcode-input" class="form-control" placeholder="Scan a product barcode to add it to the shipment">
						        <span class="input-group-btn">
						            <button type="button" id="barcode-search-btn" class="btn btn-primary">Find Product</button>
						        </span>
						    </div>
						</div>						
						<h4>Products to Ship</h4>
						<div class="table-responsive">
						    <table class="table table-bordered" id="products-table">
						        <thead>
						            <tr>
						                <th width="50">Select</th>
						                <th>Product</th>
						                <th>Available</th>
						                <th width="150">Quantity</th>
						            </tr>
						        </thead>
						        <tbody>
						            <?php foreach($products as $product): ?>
						                <tr data-product-id="<?php echo $product['p_id']; ?>">
						                    <td>
						                        <input type="checkbox" name="product_selected[]" value="<?php echo $product['p_id']; ?>" class="product-checkbox" <?php if($product['available_quantity'] <= 0) echo 'disabled'; ?>>
						                    </td>
						                    <td>
						                        <input type="hidden" name="product_id[]" value="<?php echo $product['p_id']; ?>" class="product-id">
						                        <img src="../assets/uploads/<?php echo $product['p_featured_photo']; ?>" alt="<?php echo htmlspecialchars($product['p_name']); ?>" style="width:50px;height:50px;object-fit:cover;margin-right:10px;">
						                        <?php echo htmlspecialchars($product['p_name']); ?>
						                    </td>
						                    <td>
						                        <span class="available-qty" data-qty="<?php echo $product['available_quantity']; ?>">
						                            <?php echo number_format($product['available_quantity']); ?>
						                        </span>
						                    </td>
						                    <td>
						                        <input type="number" name="quantity[]" class="form-control quantity-input" min="1" value="0" disabled>
						                    </td>
						                </tr>
						            <?php endforeach; ?>
						        </tbody>
						    </table>
						</div>					</div>
					<div class="box-footer">
						<button type="submit" name="form1" class="btn btn-primary">Create Shipment</button>
						<a href="inventory-shipment.php" class="btn btn-default">Cancel</a>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>

<?php require_once('footer.php'); ?>

<script>
$(document).ready(function() {
	// Enable/disable quantity input based on checkbox
	$('.product-checkbox').on('change', function() {
		var row = $(this).closest('tr');
		var quantityInput = row.find('.quantity-input');
		
		if($(this).is(':checked')) {
			quantityInput.prop('disabled', false);
			if (quantityInput.val() <= 0) {
				quantityInput.val(1);
			}
			quantityInput.focus();
		} else {
			quantityInput.prop('disabled', true);
			quantityInput.val(0);
		}
	});
	
	// Validate quantity against available stock
	$('.quantity-input').on('input', function() {
		var row = $(this).closest('tr');
		var availableQty = parseInt(row.find('.available-qty').data('qty'), 10);
		var enteredQty = parseInt($(this).val(), 10);
		
		if (!isNaN(enteredQty)) {
			if(enteredQty > availableQty) {
				alert('Quantity to ship cannot exceed available stock: ' + availableQty);
				$(this).val(availableQty);
			}
		}
	});
	
	// Only submit selected products
	$('form').on('submit', function(e) {
		$('.product-checkbox').each(function() {
			if(!$(this).is(':checked')) {
				var row = $(this).closest('tr');
				row.find('.product-id').remove();
				row.find('.quantity-input').remove();
			}
		});
	});
});
</script>

<script>
$(document).ready(function() {
    function findAndAddProduct(barcode) {
        if (!barcode) {
            return;
        }

        $.ajax({
            url: 'get-product-by-barcode.php',
            type: 'GET',
            data: { barcode: barcode },
            dataType: 'json',
            success: function(response) {
                if (response.error) {
                    alert(response.error);
                    return;
                }

                var productRow = $('tr[data-product-id="' + response.p_id + '"]');

                if (productRow.length) {
                    var checkbox = productRow.find('.product-checkbox');
                    if (!checkbox.is(':checked')) {
                        checkbox.prop('checked', true).trigger('change');
                    }

                    var quantityInput = productRow.find('.quantity-input');
                    var newQuantity = parseInt(quantityInput.val()) + 1;
                    var availableQty = parseInt(productRow.find('.available-qty').data('qty'));

                    if (newQuantity <= availableQty) {
                        quantityInput.val(newQuantity);
                    } else {
                        alert('Quantity to ship cannot exceed available stock: ' + availableQty);
                    }
                } else {
                    alert('Product not found in the list.');
                }

                $('#barcode-input').val('').focus();
            },
            error: function() {
                alert('Error looking up product.');
                $('#barcode-input').val('').focus();
            }
        });
    }

    $('#barcode-search-btn').on('click', function() {
        findAndAddProduct($('#barcode-input').val());
    });

    $('#barcode-input').on('keypress', function(e) {
        if (e.which === 13) { // Enter key
            e.preventDefault();
            findAndAddProduct($(this).val());
        }
    });

    $('#quick-add-product').on('change', function() {
        var productId = $(this).val();
        if (!productId) {
            return;
        }

        var productRow = $('tr[data-product-id="' + productId + '"]');

        if (productRow.length) {
            var checkbox = productRow.find('.product-checkbox');
            if (!checkbox.is(':checked')) {
                checkbox.prop('checked', true).trigger('change');
            }

            var quantityInput = productRow.find('.quantity-input');
            if (parseInt(quantityInput.val()) === 0) {
                quantityInput.val(1);
            }
        }

        $(this).val('').trigger('change.select2');
    });
});
</script>

