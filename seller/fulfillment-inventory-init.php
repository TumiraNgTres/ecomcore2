<?php
/**
 * Inventory Initialization Script
 * This script initializes inventory records for existing products
 * Run this once after setting up the fulfillment system
 * 
 * Usage: Access via browser while logged in as seller, or run via CLI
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
    } else {
        try {
            $pdo->beginTransaction();
            
            // Get all products for this seller that don't have inventory records
            $statement = $pdo->prepare("SELECT tp.p_id, tp.p_qty 
            FROM tbl_product tp
            LEFT JOIN tbl_seller_inventory tsi ON tp.p_id = tsi.product_id AND tsi.seller_id = ? AND tsi.location_type = ?
            WHERE tp.seller_id = ? AND tsi.inventory_id IS NULL");
            $statement->execute(array($seller_id, LOCATION_SELLER_WAREHOUSE, $seller_id));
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

// Check how many products need initialization
$statement = $pdo->prepare("SELECT COUNT(*) as count 
FROM tbl_product tp
LEFT JOIN tbl_seller_inventory tsi ON tp.p_id = tsi.product_id AND tsi.seller_id = ? AND tsi.location_type = ?
WHERE tp.seller_id = ? AND tsi.inventory_id IS NULL");
$statement->execute(array($seller_id, LOCATION_SELLER_WAREHOUSE, $seller_id));
$needs_init = $statement->fetch(PDO::FETCH_ASSOC);
?>

<?php
outputSafeAlert($error_message, 'error');
outputSafeAlert($success_message, 'success');
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Initialize Inventory System</h1>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Inventory Initialization</h3>
				</div>
				<div class="box-body">
					<?php if($needs_init['count'] > 0): ?>
						<div class="alert alert-warning">
							<h4><i class="icon fa fa-warning"></i> Inventory Initialization Required</h4>
							<p>You have <strong><?php echo $needs_init['count']; ?></strong> product(s) that need inventory records initialized.</p>
							<p>This will create inventory records in your seller warehouse for all products that don't have them yet.</p>
							<p><strong>Note:</strong> This will use the current product quantity (p_qty) as the initial warehouse stock.</p>
						</div>
						
						<form method="post" action="">
							<?php echo $csrf->get_token_field(); ?>
							<button type="submit" name="form_init" class="btn btn-primary btn-lg">
								<i class="fa fa-database"></i> Initialize Inventory for <?php echo $needs_init['count']; ?> Product(s)
							</button>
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

