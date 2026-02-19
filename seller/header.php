<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
include("inc/analytics-constants.php");
include("inc/encryption.php");
include("inc/validation.php");
$csrf = new CSRF_Protect();
$error_message = '';
$success_message = '';
$error_message1 = '';
$success_message1 = '';

// Check if the seller is logged in or not
if(!isset($_SESSION['seller'])) {
	header('location: login.php');
	exit;
}

// Update seller last_active for online status tracking
try {
    $updateActivity = $pdo->prepare("UPDATE tbl_seller SET last_active = NOW() WHERE seller_id = ?");
    $updateActivity->execute([$_SESSION['seller']['seller_id']]);
} catch (PDOException $e) {
    // Silently fail if column doesn't exist yet
}

// Check if business information is complete (except for logout, business-information, and terms pages)
$current_page = basename($_SERVER['PHP_SELF']);
$allowed_pages = array('logout.php', 'business-information.php', 'terms-and-conditions.php', 'profile-edit.php', 'upload-business-document.php');

// Redirect rejected sellers to business-information page
if(!in_array($current_page, $allowed_pages) && isset($_SESSION['seller']['seller_status']) && $_SESSION['seller']['seller_status'] == 2) {
    header('location: business-information.php');
    exit;
}

// Only redirect if business_info is incomplete AND they haven't chosen to skip it
if(!in_array($current_page, $allowed_pages) && isset($_SESSION['seller']['business_info_complete']) && $_SESSION['seller']['business_info_complete'] == 0 && !isset($_SESSION['business_info_skipped'])) {
    header('location: business-information.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Seller Panel</title>

	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

	<link rel="stylesheet" href="../admin/css/bootstrap.min.css">
	<link rel="stylesheet" href="../admin/css/font-awesome.min.css">
	<link rel="stylesheet" href="../admin/css/ionicons.min.css">
	<link rel="stylesheet" href="../admin/css/datepicker3.css">
	<link rel="stylesheet" href="../admin/css/all.css">
	<link rel="stylesheet" href="../admin/css/select2.min.css">
	<link rel="stylesheet" href="../admin/css/dataTables.bootstrap.css">
	<link rel="stylesheet" href="../admin/css/jquery.fancybox.css">
	<link rel="stylesheet" href="../admin/css/AdminLTE.min.css">
	<link rel="stylesheet" href="../admin/css/_all-skins.min.css">
	<link rel="stylesheet" href="../admin/css/on-off-switch.css"/>
	<link rel="stylesheet" href="../admin/css/summernote.css">
	<link rel="stylesheet" href="../admin/style.css">



	<style>
		.skin-blue .main-header .navbar {
			background-color: #008d4c;
		}
		.skin-blue .main-header .logo {
			background-color: #008d4c;
		}
		.skin-blue .main-header .logo:hover {
			background-color: #008d4c;
		}
		
		/* DataTables styling to match admin panel exactly */
		
		/* Override DataTables 2.0 wrapper layout */
		div.dt-container .dt-layout-row {
			display: flex;
			justify-content: space-between;
			align-items: center;
			width: 100%;
		}
		
		/* Top controls wrapper */
		div.dt-container .dt-layout-row:first-child {
			margin-bottom: 15px;
		}
		
		/* Entries per page on the left */
		div.dt-container .dt-length {
			float: left !important;
			text-align: left;
		}
		
		div.dt-container .dt-length label {
			font-weight: normal;
			margin-bottom: 0;
		}
		
		div.dt-container .dt-length select {
			display: inline-block;
			width: auto;
			padding: 4px 8px;
			border: 1px solid #ccc;
			border-radius: 3px;
		}
		
		/* Search box on the right - match admin panel style */
		div.dt-container .dt-search {
			float: right !important;
			text-align: right;
		}
		
		div.dt-container .dt-search label {
			font-weight: normal;
			margin-bottom: 0;
			white-space: nowrap;
		}
		
		/* Style the search input to match admin panel */
		div.dt-container .dt-search input[type="search"],
		div.dt-container .dt-search input[type="text"],
		div.dt-container .dt-search input {
			display: inline-block;
			width: auto;
			min-width: 200px;
			margin-left: 8px;
			padding: 6px 12px;
			font-size: 13px;
			line-height: 1.42857143;
			color: #555;
			background-color: #fff;
			background-image: none;
			border: 1px solid #ccc;
			border-radius: 4px;
			box-shadow: inset 0 1px 1px rgba(0,0,0,.075);
			transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
		}
		
		div.dt-container .dt-search input:focus {
			border-color: #66afe9;
			outline: 0;
			box-shadow: inset 0 1px 1px rgba(0,0,0,.075), 0 0 8px rgba(102,175,233,.6);
		}
		
		/* Bottom row: info on left, pagination on right */
		div.dt-container .dt-layout-row:last-child {
			margin-top: 15px;
		}
		
		/* Info text positioning */
		div.dt-container .dt-info {
			float: left;
			padding-top: 8px;
		}
		
		/* Pagination on the right */
		div.dt-container .dt-paging {
			float: right;
		}
		
		/* Table header styling */
		.table > thead > tr > th {
			background-color: #f5f5f5;
			border-bottom: 2px solid #ddd;
		}
		
		/* Clear floats */
		div.dt-container .dt-layout-row::after {
			content: "";
			display: table;
			clear: both;
		}
	</style>
</head>

<body class="hold-transition fixed skin-blue sidebar-mini">

	<div class="wrapper">

		<header class="main-header">

			<a href="index.php" class="logo">
				<span class="logo-lg">Lumino Core2</span>
			</a>

			<nav class="navbar navbar-static-top">
				
				<a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
					<span class="sr-only">Toggle navigation</span>
				</a>

				<span style="float:left;line-height:50px;color:#fff;padding-left:15px;font-size:18px;">Seller Panel</span>

				<div class="navbar-custom-menu">
					<ul class="nav navbar-nav">
						<!-- Notification Bell -->
						<li class="dropdown notifications-menu" id="notificationDropdown">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
								<i class="fa fa-bell"></i>
								<span class="label label-danger notification-badge" id="notificationBadge" style="display:none;">0</span>
							</a>
							<ul class="dropdown-menu notification-dropdown">
								<li class="header">
									<span>Notifications</span>
									<a href="#" id="markAllReadBtn" class="pull-right" style="font-size:12px;">Mark all as read</a>
								</li>
								<li>
									<ul class="menu notification-list" id="notificationList">
										<li class="notification-empty">
											<a href="#">No notifications</a>
										</li>
									</ul>
								</li>
								<li class="footer" style="border-top: 1px solid #ddd;">
									<a href="notifications.php" style="display: block; padding: 10px; text-align: center; color: #008d4c;">View all notifications</a>
								</li>
							</ul>
						</li>
						<!-- Spacer -->
						<li style="width: 15px;"></li>
						<!-- User Profile Dropdown -->
						<li class="dropdown user user-menu">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown">
								<img src="../assets/uploads/<?php echo !empty($_SESSION['seller']['seller_photo']) ? $_SESSION['seller']['seller_photo'] : 'default-avatar.png'; ?>" class="user-image" alt="User Image">
								<span class="hidden-xs"><?php echo $_SESSION['seller']['seller_name']; ?></span>
							</a>
							<ul class="dropdown-menu">
								<li class="user-footer">
									<div>
										<a href="profile-edit.php" class="btn btn-default btn-flat">Edit Profile</a>
									</div>
									<div>
										<a href="logout.php" class="btn btn-default btn-flat">Log out</a>
									</div>
								</li>
							</ul>
						</li>
					</ul>
				</div>

			</nav>
		</header>

  		<?php $cur_page = substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1); ?>

  		<aside class="main-sidebar">
    		<section class="sidebar">
      
      			<ul class="sidebar-menu">

			        <li class="treeview <?php if($cur_page == 'index.php') {echo 'active';} ?>">
			          <a href="index.php">
			            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
			          </a>
			        </li>

                    <li class="treeview <?php if( ($cur_page == 'shop.php') ) {echo 'active';} ?>">
                        <a href="shop.php">
                            <i class="fa fa-shopping-cart"></i> <span>Shop Management</span>
                        </a>
                    </li>

                    <li class="treeview <?php if( ($cur_page == 'product.php') || ($cur_page == 'product-add.php') || ($cur_page == 'product-edit.php') ) {echo 'active';} ?>">
                        <a href="product.php">
                            <i class="fa fa-shopping-bag"></i> <span>Product Management</span>
                        </a>
                    </li>

                    <li class="treeview <?php if( ($cur_page == 'order.php') ) {echo 'active';} ?>">
                        <a href="order.php">
                            <i class="fa fa-sticky-note"></i> <span>Order Management</span>
                        </a>
                    </li>

                    <li class="treeview <?php if( ($cur_page == 'vouchers.php') || ($cur_page == 'voucher-add.php') || ($cur_page == 'voucher-edit.php') ) {echo 'active';} ?>">
                        <a href="vouchers.php">
                            <i class="fa fa-ticket"></i> <span>Voucher Management</span>
                        </a>
                    </li>

                    <li class="treeview <?php if( ($cur_page == 'return-refund-cancel.php') || ($cur_page == 'return-refund-cancel-add.php') || ($cur_page == 'return-refund-cancel-edit.php') ) {echo 'active';} ?>">
                        <a href="return-refund-cancel.php">
                            <i class="fa fa-undo"></i> <span>Return/Refund/Cancel</span>
                        </a>
                    </li>

                    <li class="treeview <?php if( ($cur_page == 'messages.php') || ($cur_page == 'chatbot-settings.php') ) {echo 'active';} ?>">
                        <a href="#">
                            <i class="fa fa-comments"></i> <span>Messages</span>
                            <span class="pull-right-container">
                                <small class="label label-danger" id="sellerMessageBadge" style="display:none; margin-right: 5px;">0</small>
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li <?php if($cur_page == 'messages.php') {echo 'class="active"';} ?>>
                                <a href="messages.php"><i class="fa fa-circle-o"></i> All Messages</a>
                            </li>
                            <li <?php if($cur_page == 'chatbot-settings.php') {echo 'class="active"';} ?>>
                                <a href="chatbot-settings.php"><i class="fa fa-circle-o"></i> Chatbot Settings</a>
                            </li>
                        </ul>
                    </li>

                    <li class="treeview <?php if( ($cur_page == 'fulfillment-management.php') || ($cur_page == 'sales-forecast.php') || ($cur_page == 'shipping-settings.php') || ($cur_page == 'shipping-channels.php') || ($cur_page == 'fulfillment-center.php') || ($cur_page == 'fulfillment-inventory-init.php') || ($cur_page == 'inventory-management.php') ||($cur_page == 'inventory-shipment.php')) {echo 'active';} ?>">
                        <a href="#">
                            <i class="fa fa-truck"></i> <span>Fulfillment & Shipping</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li <?php if($cur_page == 'fulfillment-management.php') {echo 'class="active"';} ?>>
                                <a href="fulfillment-management.php"><i class="fa fa-circle-o"></i> Order Fulfillment</a>
                            </li>
                            <li <?php if($cur_page == 'shipping-settings.php') {echo 'class="active"';} ?>>
                                <a href="shipping-settings.php"><i class="fa fa-circle-o"></i> Shipping Settings (DTS)</a>
                            </li>
                            <li <?php if($cur_page == 'shipping-channels.php') {echo 'class="active"';} ?>>
                                <a href="shipping-channels.php"><i class="fa fa-circle-o"></i> Shipping Channels</a>
                            </li>
							<li <?php if($cur_page == 'fulfillment-center.php') {echo 'class="active"';} ?>>
                                <a href="fulfillment-center.php"><i class="fa fa-circle-o"></i> Fulfillment Center</a>
                            </li>	
							<li <?php if($cur_page == 'fulfillment-inventory-init.php') {echo 'class="active"';} ?>>
                                <a href="fulfillment-inventory-init.php"><i class="fa fa-circle-o"></i> Inventory Initialization</a>
                            </li>
							<li <?php if($cur_page == 'inventory-management.php') {echo 'class="active"';} ?>>
                                <a href="inventory-management.php"><i class="fa fa-circle-o"></i> Inventory Management</a>
                            </li>
							<li <?php if($cur_page == 'inventory-shipment.php') {echo 'class="active"';} ?>>
                                <a href="inventory-shipment.php"><i class="fa fa-circle-o"></i> Inventory Shipment</a>
                            </li>
                            <li <?php if($cur_page == 'sales-forecast.php') {echo 'class="active"';} ?>>
                                <a href="sales-forecast.php"><i class="fa fa-circle-o"></i> Sales Forecast</a>
                            </li>
                        </ul>
                    </li>

                    <li class="treeview <?php if( ($cur_page == 'dashboard-analytics.php') || ($cur_page == 'dashboard-ai-insights.php') || ($cur_page == 'dashboard-automation.php') || ($cur_page == 'dashboard-api-integrations.php') || ($cur_page == 'api-keys.php') || ($cur_page == 'dashboard-marketing-costs.php') || ($cur_page == 'dashboard-social-media.php') ) {echo 'active';} ?>">
                        <a href="#">
                            <i class="fa fa-line-chart"></i> <span>Analytics Dashboard</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li<?php if($cur_page == 'dashboard-analytics.php') {echo ' class="active"';} ?>>
                                <a href="dashboard-analytics.php"><i class="fa fa-circle-o"></i> Analytics Dashboard</a>
                            </li>
                            <li<?php if($cur_page == 'dashboard-ai-insights.php') {echo ' class="active"';} ?>>
                                <a href="dashboard-ai-insights.php"><i class="fa fa-circle-o"></i> AI Insights</a>
                            </li>
                            <li <?php if($cur_page == 'dashboard-automation.php') {echo 'class="active"';} ?>>
                                <a href="dashboard-automation.php"><i class="fa fa-circle-o"></i> Automation Rules</a>
                            </li>
                            <li <?php if($cur_page == 'dashboard-api-integrations.php') {echo 'class="active"';} ?>>
                                <a href="dashboard-api-integrations.php"><i class="fa fa-circle-o"></i> API Integrations</a>
                            </li>
                            <li <?php if($cur_page == 'api-keys.php') {echo 'class="active"';} ?>>
                                <a href="api-keys.php"><i class="fa fa-key"></i> API Keys</a>
                            </li>
                            <li <?php if($cur_page == 'dashboard-marketing-costs.php') {echo 'class="active"';} ?>>
                                <a href="dashboard-marketing-costs.php"><i class="fa fa-circle-o"></i> Marketing Costs</a>
                            </li>
                            <li <?php if($cur_page == 'dashboard-social-media.php') {echo 'class="active"';} ?>>
                                <a href="dashboard-social-media.php"><i class="fa fa-circle-o"></i> Social Media Metrics</a>
                            </li>
                        </ul>
                    </li>

                    <li class="treeview <?php if( ($cur_page == 'reviews.php') ) {echo 'active';} ?>">
                        <a href="reviews.php">
                            <i class="fa fa-star"></i> <span>Reviews Dashboard</span>
                        </a>
                    </li>

      			</ul>
    		</section>
  		</aside>

  		<div class="content-wrapper">
