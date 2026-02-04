<?php
/**
 * Inventory Initialization Script
 * This script initializes inventory records for existing products
 * Allows sellers to select which products to initialize
 * 
 * Usage: Access via browser while logged in as seller
 */

require_once('header.php');
require_once('inc/CSRF_Protect.php');
require_once('inc/inventory-helpers.php');

$csrf = new CSRF_Protect();
$seller_id = $_SESSION['seller']['seller_id'];

$error_message = '';
$success_message = '';

if(isset($_POST['form_init'])) {
    // Validate CSRF token
    if(!$csrf->validate_token()) {
        $error_message = 'Invalid security token. Please refresh and try again.';
    } elseif(!isset($_POST['product_ids']) || empty($_POST['product_ids'])) {
        $error_message = 'Please select at least one product to initialize.';
    } else {
        try {
            $pdo->beginTransaction();
            
            // Get selected product IDs
            $selected_ids = array_map('intval', $_POST['product_ids']);
            
            // Verify these products belong to this seller and don't have inventory records
            $placeholders = implode(',', array_fill(0, count($selected_ids), '?'));
            $params = array_merge([$seller_id, LOCATION_SELLER_WAREHOUSE, $seller_id], $selected_ids);
            
            $statement = $pdo->prepare("SELECT tp.p_id, tp.p_qty 
            FROM tbl_product tp
            LEFT JOIN tbl_seller_inventory tsi ON tp.p_id = tsi.product_id AND tsi.seller_id = ? AND tsi.location_type = ?
            WHERE tp.seller_id = ? AND tsi.inventory_id IS NULL AND tp.p_approval_status = 'Approved' AND tp.p_id IN ($placeholders)");
            $statement->execute($params);
            $products = $statement->fetchAll(PDO::FETCH_ASSOC);
            
            $count = 0;
            foreach($products as $product) {
                // Create inventory record for seller warehouse using constants
                $statement = $pdo->prepare("INSERT INTO tbl_seller_inventory 
                    (seller_id, product_id, location_type, location_id, quantity, min_stock_level, reorder_point) 
                    VALUES (?, ?, ?, NULL, ?, ?, ?)");
                $statement->execute(array(
                    $seller_id, 
                    $product['p_id'], 
                    LOCATION_SELLER_WAREHOUSE,
                    $product['p_qty'],
                    DEFAULT_MIN_STOCK_LEVEL,
                    DEFAULT_REORDER_POINT
                ));
                $count++;
            }
            
            $pdo->commit();
            $success_message = "Successfully initialized inventory for {$count} product(s).";
            
        } catch(Exception $e) {
            $pdo->rollBack();
            $error_message = 'Error initializing inventory: ' . $e->getMessage();
        }
    }
}

// Get products that need initialization (with product details)
$statement = $pdo->prepare("SELECT tp.p_id, tp.p_name, tp.p_qty, tp.p_featured_photo, tp.p_current_price,
    tec.ecat_name as category_name
FROM tbl_product tp
LEFT JOIN tbl_seller_inventory tsi ON tp.p_id = tsi.product_id AND tsi.seller_id = ? AND tsi.location_type = ?
LEFT JOIN tbl_end_category tec ON tp.ecat_id = tec.ecat_id
WHERE tp.seller_id = ? AND tsi.inventory_id IS NULL AND tp.p_approval_status = 'Approved'
ORDER BY tp.p_name ASC");
$statement->execute(array($seller_id, LOCATION_SELLER_WAREHOUSE, $seller_id));
$products_to_init = $statement->fetchAll(PDO::FETCH_ASSOC);
$needs_init_count = count($products_to_init);
?>

<?php
outputSafeAlert($error_message, 'error');
outputSafeAlert($success_message, 'success');
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Initialize Inventory System</h1>
	</div>
	<div class="content-header-right">
		<a href="inventory-management.php" class="btn btn-primary btn-sm">View Inventory</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Select Products to Initialize</h3>
				</div>
				<div class="box-body">
					<?php if($needs_init_count > 0): ?>
						<div class="alert alert-warning">
							<h4><i class="icon fa fa-warning"></i> Inventory Initialization Required</h4>
							<p>You have <strong><?php echo $needs_init_count; ?></strong> product(s) that need inventory records initialized.</p>
							<p>Select the products you want to initialize and click the button below.</p>
							<p><strong>Note:</strong> This will use the current product quantity as the initial warehouse stock.</p>
						</div>
						
						<form method="post" action="" id="initForm">
							<?php echo $csrf->get_token_field(); ?>
							
							<div class="table-actions" style="margin-bottom: 15px;">
								<button type="button" class="btn btn-default btn-sm" id="selectAll">
									<i class="fa fa-check-square-o"></i> Select All
								</button>
								<button type="button" class="btn btn-default btn-sm" id="deselectAll">
									<i class="fa fa-square-o"></i> Deselect All
								</button>
								<span class="selected-count" style="margin-left: 15px;">
									<strong><span id="selectedCount">0</span></strong> product(s) selected
								</span>
							</div>
							
							<div class="table-responsive">
								<table id="productsTable" class="table table-bordered table-hover table-striped">
									<thead>
										<tr>
											<th style="width: 40px;">
												<input type="checkbox" id="checkAll" title="Select/Deselect All">
											</th>
											<th>Product</th>
											<th>Category</th>
											<th>Current Qty</th>
											<th>Price</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach($products_to_init as $product): ?>
											<tr>
												<td>
													<input type="checkbox" name="product_ids[]" 
														   value="<?php echo $product['p_id']; ?>" 
														   class="product-checkbox">
												</td>
												<td>
													<img src="../assets/uploads/<?php echo htmlspecialchars($product['p_featured_photo']); ?>" 
														 alt="" style="width:40px;height:40px;object-fit:cover;margin-right:10px;">
													<?php echo htmlspecialchars($product['p_name']); ?>
												</td>
												<td><?php echo htmlspecialchars($product['category_name'] ?? 'N/A'); ?></td>
												<td>
													<span class="label label-info"><?php echo $product['p_qty']; ?></span>
												</td>
												<td>₱<?php echo number_format($product['p_current_price'], 2); ?></td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
							
							<div style="margin-top: 20px;">
								<button type="submit" name="form_init" class="btn btn-primary btn-lg" id="initBtn" disabled>
									<i class="fa fa-database"></i> Initialize Selected Products
								</button>
							</div>
						</form>
					<?php else: ?>
						<div class="alert alert-success">
							<h4><i class="icon fa fa-check"></i> Inventory System Initialized</h4>
							<p>All your products have inventory records. The fulfillment system is ready to use!</p>
							<a href="inventory-management.php" class="btn btn-primary">Go to Inventory Management</a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php require_once('footer.php'); ?>

<script>
$(document).ready(function() {
	// Initialize DataTable and store reference
	var table = $('#productsTable').DataTable({
		"pageLength": 25,
		"order": [[1, "asc"]],
		"columnDefs": [
			{ "orderable": false, "targets": 0 }
		]
	});
	
	// Update selected count - count all checkboxes including hidden pages
	function updateSelectedCount() {
		var count = 0;
		table.$('.product-checkbox:checked').each(function() {
			count++;
		});
		$('#selectedCount').text(count);
		$('#initBtn').prop('disabled', count === 0);
		
		// Update button text
		if(count > 0) {
			$('#initBtn').html('<i class="fa fa-database"></i> Initialize ' + count + ' Selected Product(s)');
		} else {
			$('#initBtn').html('<i class="fa fa-database"></i> Initialize Selected Products');
		}
		
		// Update header checkbox state
		var total = table.$('.product-checkbox').length;
		$('#checkAll').prop('checked', total > 0 && count === total);
		$('#checkAll').prop('indeterminate', count > 0 && count < total);
	}
	
	// Use event delegation for checkbox changes (works with DataTable pagination)
	$('#productsTable tbody').on('change', '.product-checkbox', function() {
		updateSelectedCount();
	});
	
	// Check All checkbox in header
	$('#checkAll').on('change', function() {
		var isChecked = $(this).is(':checked');
		// Apply to ALL rows in the table, not just visible ones
		table.$('.product-checkbox').prop('checked', isChecked);
		updateSelectedCount();
	});
	
	// Select All button - selects ALL products across all pages
	$('#selectAll').on('click', function() {
		table.$('.product-checkbox').prop('checked', true);
		$('#checkAll').prop('checked', true);
		$('#checkAll').prop('indeterminate', false);
		updateSelectedCount();
	});
	
	// Deselect All button
	$('#deselectAll').on('click', function() {
		table.$('.product-checkbox').prop('checked', false);
		$('#checkAll').prop('checked', false);
		$('#checkAll').prop('indeterminate', false);
		updateSelectedCount();
	});
	
	// Form submit - collect all selected checkboxes including hidden pages
	$('#initForm').on('submit', function(e) {
		// Remove any previously added hidden inputs
		$(this).find('input.hidden-product-id').remove();
		
		// Get all checked checkboxes from all pages
		var selectedIds = [];
		table.$('.product-checkbox:checked').each(function() {
			selectedIds.push($(this).val());
		});
		
		if(selectedIds.length === 0) {
			e.preventDefault();
			alert('Please select at least one product to initialize.');
			return false;
		}
		
		if(!confirm('Are you sure you want to initialize inventory for ' + selectedIds.length + ' product(s)?')) {
			e.preventDefault();
			return false;
		}
		
		// Add hidden inputs for all selected products (including those on other pages)
		for(var i = 0; i < selectedIds.length; i++) {
			$('<input>').attr({
				type: 'hidden',
				class: 'hidden-product-id',
				name: 'product_ids[]',
				value: selectedIds[i]
			}).appendTo($(this));
		}
		
		return true;
	});
	
	// Update count on page draw (when navigating between pages)
	table.on('draw', function() {
		updateSelectedCount();
	});
});
</script>

<style>
.selected-count {
	color: #666;
}
#initBtn:disabled {
	opacity: 0.6;
	cursor: not-allowed;
}
.table-actions {
	padding: 10px;
	background: #f5f5f5;
	border-radius: 4px;
}
</style>

