<?php require_once('header.php'); ?>
<?php require_once('../inc/SellerPerformanceHelper.php'); ?>

<section class="content-header">
	<h1>Dashboard</h1>
</section>

<?php
$seller_id = $_SESSION['seller']['seller_id'];

// Get shop information
$statement = $pdo->prepare("SELECT * FROM tbl_shop WHERE seller_id=?");
$statement->execute(array($seller_id));
$shop_exists = $statement->rowCount();
if($shop_exists > 0) {
    $shop_data = $statement->fetchAll(PDO::FETCH_ASSOC);
    foreach($shop_data as $row) {
        $shop_name = $row['shop_name'];
        $shop_status = $row['shop_status'];
        $shop_logo = $row['shop_logo'];
    }
}

// Get total products for this seller
$statement = $pdo->prepare("SELECT * FROM tbl_product WHERE seller_id=?");
$statement->execute(array($seller_id));
$total_product = $statement->rowCount();

// Get pending orders for this seller's products
$statement = $pdo->prepare("SELECT DISTINCT tp.payment_id 
                           FROM tbl_payment tp
                           JOIN tbl_order tor ON tp.payment_id = tor.payment_id
                           JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                           WHERE tpr.seller_id=? AND tp.payment_status=?");
$statement->execute(array($seller_id, 'Pending'));
$total_order_pending = $statement->rowCount();

// Get completed orders for this seller's products
$statement = $pdo->prepare("SELECT DISTINCT tp.payment_id 
                           FROM tbl_payment tp
                           JOIN tbl_order tor ON tp.payment_id = tor.payment_id
                           JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                           WHERE tpr.seller_id=? AND tp.payment_status=?");
$statement->execute(array($seller_id, 'Completed'));
$total_order_completed = $statement->rowCount();

// Get completed shipping for this seller's products
$statement = $pdo->prepare("SELECT DISTINCT tp.payment_id 
                           FROM tbl_payment tp
                           JOIN tbl_order tor ON tp.payment_id = tor.payment_id
                           JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                           WHERE tpr.seller_id=? AND tp.shipping_status=?");
$statement->execute(array($seller_id, 'Completed'));
$total_shipping_completed = $statement->rowCount();

// Get pending shipping for this seller's products
$statement = $pdo->prepare("SELECT DISTINCT tp.payment_id 
                           FROM tbl_payment tp
                           JOIN tbl_order tor ON tp.payment_id = tor.payment_id
                           JOIN tbl_product tpr ON tor.product_id = tpr.p_id
                           WHERE tpr.seller_id=? AND tp.payment_status=? AND tp.shipping_status=?");
$statement->execute(array($seller_id, 'Completed', 'Pending'));
$total_order_complete_shipping_pending = $statement->rowCount();

// Fulfillment metrics
// Get inventory at fulfillment centers
$statement = $pdo->prepare("SELECT SUM(quantity) as total_quantity 
                           FROM tbl_seller_inventory 
                           WHERE seller_id=? AND location_type='fulfillment_center'");
$statement->execute(array($seller_id));
$fulfillment_inventory = $statement->fetch(PDO::FETCH_ASSOC);
$total_fulfillment_inventory = $fulfillment_inventory['total_quantity'] ? $fulfillment_inventory['total_quantity'] : 0;

// Get pending shipments
$statement = $pdo->prepare("SELECT COUNT(*) as count 
                           FROM tbl_fulfillment_shipment 
                           WHERE seller_id=? AND status IN ('pending', 'in_transit')");
$statement->execute(array($seller_id));
$pending_shipments = $statement->fetch(PDO::FETCH_ASSOC);
$total_pending_shipments = $pending_shipments['count'] ? $pending_shipments['count'] : 0;

// Get low stock products
$statement = $pdo->prepare("SELECT COUNT(DISTINCT product_id) as count 
                           FROM tbl_seller_inventory 
                           WHERE seller_id=? AND quantity <= min_stock_level");
$statement->execute(array($seller_id));
$low_stock = $statement->fetch(PDO::FETCH_ASSOC);
$total_low_stock = $low_stock['count'] ? $low_stock['count'] : 0;

// Get orders by fulfillment status
$statement = $pdo->prepare("SELECT 
    SUM(CASE WHEN tp.fulfillment_status IS NULL OR tp.fulfillment_status = 'pending' THEN 1 ELSE 0 END) as pending_fulfillment,
    SUM(CASE WHEN tp.fulfillment_status = 'processing' THEN 1 ELSE 0 END) as processing_orders,
    SUM(CASE WHEN tp.fulfillment_status = 'packed' THEN 1 ELSE 0 END) as packed_orders,
    SUM(CASE WHEN tp.fulfillment_status IN ('shipped', 'in_transit', 'out_for_delivery') THEN 1 ELSE 0 END) as shipped_orders,
    SUM(CASE WHEN tp.is_late_shipment = 1 THEN 1 ELSE 0 END) as late_shipments
FROM tbl_payment tp
JOIN tbl_order tor ON tp.payment_id = tor.payment_id
JOIN tbl_product tpr ON tor.product_id = tpr.p_id
WHERE tpr.seller_id = ? AND tp.payment_status = 'Completed' AND tp.fulfillment_status != 'delivered'
GROUP BY tpr.seller_id");
$statement->execute(array($seller_id));
$fulfillment_stats = $statement->fetch(PDO::FETCH_ASSOC);
$pending_fulfillment = $fulfillment_stats['pending_fulfillment'] ?? 0;
$processing_orders = $fulfillment_stats['processing_orders'] ?? 0;
$packed_orders = $fulfillment_stats['packed_orders'] ?? 0;
$shipped_orders = $fulfillment_stats['shipped_orders'] ?? 0;
$late_shipments = $fulfillment_stats['late_shipments'] ?? 0;

// Get today's shipments
$statement = $pdo->prepare("SELECT COUNT(DISTINCT tos.shipping_id) as count
FROM tbl_order_shipping tos
WHERE tos.seller_id = ? AND DATE(tos.shipped_at) = CURDATE()");
$statement->execute(array($seller_id));
$today_shipments = $statement->fetch(PDO::FETCH_ASSOC);
$total_today_shipments = $today_shipments['count'] ?? 0;
?>

<section class="content">

<!-- Shop Information Box -->
<?php if($shop_exists > 0): ?>
<div class="row">
    <div class="col-md-12">
        <div class="box box-success">
            <div class="box-header with-border">
                <h3 class="box-title">Your Shop</h3>
                <div class="box-tools pull-right">
                    <a href="shop.php" class="btn btn-box-tool"><i class="fa fa-edit"></i> Edit</a>
                    <a href="shop-view.php" class="btn btn-box-tool"><i class="fa fa-eye"></i> View</a>
                </div>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-2 text-center">
                        <?php if($shop_logo != '' && file_exists('../assets/uploads/'.$shop_logo)): ?>
                            <img src="../assets/uploads/<?php echo $shop_logo; ?>" alt="Shop Logo" style="width:100px;height:100px;object-fit:cover;border-radius:5px;">
                        <?php else: ?>
                            <div style="width:100px;height:100px;background:#ddd;border-radius:5px;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                <i class="fa fa-store" style="font-size:40px;color:#999;"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-10">
                        <h3 style="margin-top:0;"><?php echo $shop_name; ?> 
                            <?php if($shop_status == 1): ?>
                                <span class="label label-success">Open</span>
                            <?php else: ?>
                                <span class="label label-danger">Closed</span>
                            <?php endif; ?>
                        </h3>
                        <p><i class="fa fa-info-circle"></i> Manage your shop information, policies, and settings.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="row">
    <div class="col-md-12">
        <div class="callout callout-warning">
            <h4><i class="fa fa-warning"></i> No Shop Created Yet!</h4>
            <p>Create your shop to start selling products. <a href="shop.php" class="btn btn-sm btn-primary">Create Shop Now</a></p>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Seller Performance Score Card -->
<?php if($shop_exists > 0): ?>
<div class="row">
    <div class="col-md-12">
        <?php 
        $perfHelper = new SellerPerformanceHelper($pdo);
        echo $perfHelper->renderPerformanceCard($seller_id);
        ?>
    </div>
</div>
<?php endif; ?>

<!-- Statistics -->
<div class="row">
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-primary">
                <div class="inner">
                  <h3><?php echo $total_product; ?></h3>

                  <p>Total Products</p>
                </div>
                <div class="icon">
                  <i class="ionicons ion-android-cart"></i>
                </div>
                <a href="product.php" class="small-box-footer">View Products <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-maroon">
                <div class="inner">
                  <h3><?php echo $total_order_pending; ?></h3>

                  <p>Pending Orders</p>
                </div>
                <div class="icon">
                  <i class="ionicons ion-clipboard"></i>
                </div>
                <a href="order.php" class="small-box-footer">View Orders <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-green">
                <div class="inner">
                  <h3><?php echo $total_order_completed; ?></h3>

                  <p>Completed Orders</p>
                </div>
                <div class="icon">
                  <i class="ionicons ion-android-checkbox-outline"></i>
                </div>
                <a href="order.php" class="small-box-footer">View Orders <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-aqua">
                <div class="inner">
                  <h3><?php echo $total_shipping_completed; ?></h3>

                  <p>Completed Shipping</p>
                </div>
                <div class="icon">
                  <i class="ionicons ion-checkmark-circled"></i>
                </div>
                <a href="order.php" class="small-box-footer">View Orders <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div>
			<!-- ./col -->
			
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-orange">
				  <div class="inner">
					<h3><?php echo $total_order_complete_shipping_pending; ?></h3>
  
					<p>Pending Shippings</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-load-a"></i>
				  </div>
				  <a href="order.php" class="small-box-footer">View Orders <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			  </div>

		  </div>

		  <!-- Order Fulfillment Status -->
		  <div class="row">
			<div class="col-md-12">
				<h3 style="margin-top:20px;margin-bottom:15px;"><i class="fa fa-truck"></i> Order Fulfillment Status</h3>
			</div>
			
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-orange">
				  <div class="inner">
					<h3><?php echo $pending_fulfillment; ?></h3>
  
					<p>Pending Fulfillment</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-clock"></i>
				  </div>
				  <a href="fulfillment-management.php" class="small-box-footer">Process Orders <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			  </div>
			  
			  <div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-light-blue">
				  <div class="inner">
					<h3><?php echo $processing_orders; ?></h3>
  
					<p>Processing</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-gear-b"></i>
				  </div>
				  <a href="fulfillment-management.php" class="small-box-footer">View Details <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			  </div>
			  
			  <div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-navy">
				  <div class="inner">
					<h3><?php echo $packed_orders; ?></h3>
  
					<p>Packed & Ready</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-archive"></i>
				  </div>
				  <a href="fulfillment-management.php" class="small-box-footer">Ship Orders <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			  </div>
			  
			  <div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-green">
				  <div class="inner">
					<h3><?php echo $shipped_orders; ?></h3>
  
					<p>In Transit</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-plane"></i>
				  </div>
				  <a href="fulfillment-management.php" class="small-box-footer">Track Shipments <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			  </div>

		  </div>

		  <!-- Performance & Inventory -->
		  <div class="row">
			<div class="col-md-12">
				<h3 style="margin-top:20px;margin-bottom:15px;"><i class="fa fa-dashboard"></i> Performance & Inventory</h3>
			</div>
			
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-red">
				  <div class="inner">
					<h3><?php echo $late_shipments; ?></h3>
  
					<p>Late Shipments</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-alert"></i>
				  </div>
				  <a href="fulfillment-management.php" class="small-box-footer">Take Action <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			  </div>
			  
			  <div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-purple">
				  <div class="inner">
					<h3><?php echo $total_today_shipments; ?></h3>
  
					<p>Shipped Today</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-checkmark-circled"></i>
				  </div>
				  <a href="fulfillment-management.php" class="small-box-footer">View Reports <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			  </div>
			
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-teal">
				  <div class="inner">
					<h3><?php echo number_format($total_fulfillment_inventory); ?></h3>
  
					<p>FC Inventory Units</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-ios-cart"></i>
				  </div>
				  <a href="inventory-management.php" class="small-box-footer">Manage Inventory <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			  </div>
			  
			  <div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-purple">
				  <div class="inner">
					<h3><?php echo $total_pending_shipments; ?></h3>
  
					<p>Pending Shipments</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-paper-airplane"></i>
				  </div>
				  <a href="inventory-shipment.php" class="small-box-footer">View Shipments <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			  </div>
			  
			  <div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-yellow">
				  <div class="inner">
					<h3><?php echo $total_low_stock; ?></h3>
  
					<p>Low Stock Alerts</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-alert-circled"></i>
				  </div>
				  <a href="inventory-management.php#low-stock" class="small-box-footer">Restock Now <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			  </div>
			  
			  <div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-blue">
				  <div class="inner">
					<h3><i class="fa fa-line-chart"></i></h3>
  
					<p>Sales Forecast</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-stats-bars"></i>
				  </div>
				  <a href="sales-forecast.php" class="small-box-footer">View Forecast <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			  </div>

		  </div>

		  <!-- Fulfillment Tools -->
		  <div class="row">
			<div class="col-md-12">
				<h3 style="margin-top:20px;margin-bottom:15px;"><i class="fa fa-cogs"></i> Fulfillment Tools</h3>
			</div>
			
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-aqua">
				  <div class="inner">
					<h3><?php echo $total_pending_shipments; ?></h3>
  
					<p>Inbound Shipments</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-paper-airplane"></i>
				  </div>
				  <a href="inventory-shipment.php" class="small-box-footer">Manage Shipments <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			  </div>
			  
			  <div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-maroon">
				  <div class="inner">
					<h3><i class="fa fa-truck"></i></h3>
  
					<p>Shipping Channels</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-android-bus"></i>
				  </div>
				  <a href="shipping-channels.php" class="small-box-footer">Configure <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			  </div>
			  
			  <div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-olive">
				  <div class="inner">
					<h3><i class="fa fa-cog"></i></h3>
  
					<p>Shipping Settings</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-settings"></i>
				  </div>
				  <a href="shipping-settings.php" class="small-box-footer">Manage Settings <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			  </div>
			  
			  <div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-blue">
				  <div class="inner">
					<h3><i class="fa fa-line-chart"></i></h3>
  
					<p>Sales Forecast</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-stats-bars"></i>
				  </div>
				  <a href="sales-forecast.php" class="small-box-footer">View Forecast <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			  </div>

		  </div>

		  <!-- Analytics Dashboard Link -->
		  <div class="row">
			<div class="col-md-12">
				<div class="box box-info">
					<div class="box-header with-border">
						<h3 class="box-title">Performance & Earnings Dashboard</h3>
						<div class="box-tools pull-right">
							<a href="dashboard-analytics.php" class="btn btn-sm btn-primary">
								<i class="fa fa-line-chart"></i> View Analytics Dashboard
							</a>
						</div>
					</div>
					<div class="box-body">
						<p>Track your business performance with comprehensive analytics including:</p>
						<ul>
							<li>Customer Acquisition Cost (CAC) and Customer Lifetime Value (CLV)</li>
							<li>Conversion rates, churn rates, and retention metrics</li>
							<li>Social media performance and marketing costs</li>
							<li>AI-powered insights and automated alerts</li>
						</ul>
						<a href="dashboard-analytics.php" class="btn btn-primary">
							<i class="fa fa-arrow-circle-right"></i> Go to Analytics Dashboard
						</a>
					</div>
				</div>
			</div>
		  </div>
		  
</section>

<?php require_once('footer.php'); ?>
