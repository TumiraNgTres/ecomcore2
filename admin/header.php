<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();
$error_message = '';
$success_message = '';
$error_message1 = '';
$success_message1 = '';

// Check if the user is logged in or not
if(!isset($_SESSION['user'])) {
	header('location: login.php');
	exit;
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Admin Panel</title>

	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/ionicons.min.css">
	<link rel="stylesheet" href="css/datepicker3.css">
	<link rel="stylesheet" href="css/all.css">
	<link rel="stylesheet" href="css/select2.min.css">
	<link rel="stylesheet" href="css/dataTables.bootstrap.css">
	<link rel="stylesheet" href="css/jquery.fancybox.css">
	<link rel="stylesheet" href="css/AdminLTE.min.css">
	<link rel="stylesheet" href="css/_all-skins.min.css">
	<link rel="stylesheet" href="css/on-off-switch.css"/>
	<link rel="stylesheet" href="css/summernote.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/iCheck/1.0.3/skins/minimal/blue.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/iCheck/1.0.3/skins/minimal/red.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/iCheck/1.0.3/skins/flat/green.css">
	<link rel="stylesheet" href="style.css">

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

				<span style="float:left;line-height:50px;color:#fff;padding-left:15px;font-size:18px;">Admin Panel</span>
    <!-- Top Bar ... User Inforamtion .. Login/Log out Area -->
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
									<a href="notifications.php" style="display: block; padding: 10px; text-align: center; color: #3c8dbc;">View all notifications</a>
								</li>
							</ul>
						</li>
						<!-- Messages Icon -->
						<li class="dropdown messages-menu" id="messagesDropdown">
							<a href="messages.php" title="Messages">
								<i class="fa fa-comments"></i>
								<span class="label label-success message-badge" id="adminMessageBadge" style="display:none;">0</span>
							</a>
						</li>
						<!-- Spacer -->
						<li style="width: 15px;"></li>
						<!-- User Profile Dropdown -->
						<li class="dropdown user user-menu">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown">
								<img src="../assets/uploads/<?php echo $_SESSION['user']['photo']; ?>" class="user-image" alt="User Image">
								<span class="hidden-xs"><?php echo $_SESSION['user']['full_name']; ?></span>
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
<!-- Side Bar to Manage Shop Activities -->
  		<aside class="main-sidebar">
    		<section class="sidebar">
      
      			<ul class="sidebar-menu">

			        <li class="treeview <?php if($cur_page == 'index.php') {echo 'active';} ?>">
			          <a href="index.php">
			            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
			          </a>
			        </li>

					
			        <li class="treeview <?php if( ($cur_page == 'settings.php') ) {echo 'active';} ?>">
			          <a href="settings.php">
			            <i class="fa fa-sliders"></i> <span>Website Settings</span>
			          </a>
			        </li>

                    <li class="treeview <?php if( ($cur_page == 'size.php') || ($cur_page == 'size-add.php') || ($cur_page == 'size-edit.php') || ($cur_page == 'color.php') || ($cur_page == 'color-add.php') || ($cur_page == 'color-edit.php') || ($cur_page == 'country.php') || ($cur_page == 'country-add.php') || ($cur_page == 'country-edit.php') || ($cur_page == 'shipping-cost.php') || ($cur_page == 'shipping-cost-edit.php') || ($cur_page == 'top-category.php') || ($cur_page == 'top-category-add.php') || ($cur_page == 'top-category-edit.php') || ($cur_page == 'mid-category.php') || ($cur_page == 'mid-category-add.php') || ($cur_page == 'mid-category-edit.php') || ($cur_page == 'end-category.php') || ($cur_page == 'end-category-add.php') || ($cur_page == 'end-category-edit.php') ) {echo 'active';} ?>">
                        <a href="#">
                            <i class="fa fa-cogs"></i>
                            <span>Shop Settings</span>
                            <span class="pull-right-container">
								<i class="fa fa-angle-left pull-right"></i>
							</span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="size.php"><i class="fa fa-circle-o"></i> Size</a></li>
                            <li><a href="color.php"><i class="fa fa-circle-o"></i> Color</a></li>
                            <li><a href="country.php"><i class="fa fa-circle-o"></i> Country</a></li>
                            <li><a href="shipping-cost.php"><i class="fa fa-circle-o"></i> Shipping Cost</a></li>
                            <li><a href="top-category.php"><i class="fa fa-circle-o"></i> Top Level Category</a></li>
                            <li><a href="mid-category.php"><i class="fa fa-circle-o"></i> Mid Level Category</a></li>
                            <li><a href="end-category.php"><i class="fa fa-circle-o"></i> End Level Category</a></li>
                        </ul>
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

                    <li class="treeview <?php if( ($cur_page == 'return-refund-cancel.php') || ($cur_page == 'return-refund-cancel-edit.php') ) {echo 'active';} ?>">
                        <a href="return-refund-cancel.php">
                            <i class="fa fa-undo"></i> <span>Return/Refund/Cancel</span>
                        </a>
                    </li>

                    <li class="treeview <?php if( ($cur_page == 'fulfillment-monitor.php') ) {echo 'active';} ?>">
                        <a href="fulfillment-monitor.php">
                            <i class="fa fa-truck"></i> <span>Fulfillment Monitor</span>
                        </a>
                    </li>

                    <li class="treeview <?php if( ($cur_page == 'seller-management.php') || ($cur_page == 'seller-edit.php') || ($cur_page == 'seller-add.php') ) {echo 'active';} ?>">
                        <a href="seller-management.php">
                            <i class="fa fa-users"></i> <span>Seller Management</span>
                        </a>
                    </li>
                    <li class="treeview <?php if( ($cur_page == 'seller-dashboard.php') ) {echo 'active';} ?>">
                        <a href="seller-dashboard.php">
                            <i class="fa fa-line-chart"></i> <span>Seller Performance</span>
                        </a>
                    </li>
                    
                    <li class="treeview <?php if( ($cur_page == 'seller-complaints.php') || ($cur_page == 'seller-complaint-view.php') ) {echo 'active';} ?>">
                        <a href="seller-complaints.php">
                            <i class="fa fa-flag"></i> <span>Seller Complaints</span>
                        </a>
                    </li>

                    <li class="treeview <?php if( ($cur_page == 'seller-terms.php') || ($cur_page == 'seller-terms-edit.php') ) {echo 'active';} ?>">
                        <a href="seller-terms.php">
                            <i class="fa fa-file-text"></i> <span>Seller Terms & Conditions</span>
                        </a>
                    </li>

                    <li class="treeview <?php if( ($cur_page == 'seller-vouchers.php') ) {echo 'active';} ?>">
                        <a href="seller-vouchers.php">
                            <i class="fa fa-ticket"></i> <span>Seller Vouchers</span>
                        </a>
                    </li>

                    <li class="treeview <?php if( ($cur_page == 'messages.php') || ($cur_page == 'chatbot-settings.php') ) {echo 'active';} ?>">
                        <a href="#">
                            <i class="fa fa-comments"></i>
                            <span>Messages & Chatbot</span>
                            <span class="pull-right-container">
								<i class="fa fa-angle-left pull-right"></i>
							</span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="messages.php"><i class="fa fa-circle-o"></i> All Messages</a></li>
                            <li><a href="chatbot-settings.php"><i class="fa fa-circle-o"></i> Chatbot Settings</a></li>
                        </ul>
                    </li>



                     <li class="treeview <?php if( ($cur_page == 'slider.php') ) {echo 'active';} ?>">
			          <a href="slider.php">
			            <i class="fa fa-picture-o"></i> <span>Manage Sliders</span>
			          </a>
			        </li>
                    <!-- Icons to be displayed on Shop -->
			        <li class="treeview <?php if( ($cur_page == 'service.php') ) {echo 'active';} ?>">
			          <a href="service.php">
			            <i class="fa fa-list-ol"></i> <span>Services</span>
			          </a>
			        </li>

			      			        <li class="treeview <?php if( ($cur_page == 'faq.php') ) {echo 'active';} ?>">
			          <a href="faq.php">
			            <i class="fa fa-question-circle"></i> <span>FAQ</span>
			          </a>
			        </li>

						<li class="treeview <?php if( ($cur_page == 'customer.php') || ($cur_page == 'customer-add.php') || ($cur_page == 'customer-edit.php') || ($cur_page == 'customer-view.php') ) {echo 'active';} ?>">
		          <a href="customer.php">
		            <i class="fa fa-user-plus"></i> <span>Registered Customer</span>
		          </a>
		        </li>

                    <li class="treeview <?php if( ($cur_page == 'review.php') ) {echo 'active';} ?>">
                        <a href="review.php">
                            <i class="fa fa-star"></i> <span>Review Management</span>
                        </a>
                    </li>

		        <li class="treeview <?php if( ($cur_page == 'page.php') ) {echo 'active';} ?>">
			          <a href="page.php">
			            <i class="fa fa-tasks"></i> <span>Page Settings</span>
			          </a>
			        </li>

			        <li class="treeview <?php if( ($cur_page == 'social-media.php') ) {echo 'active';} ?>">
			          <a href="social-media.php">
			            <i class="fa fa-globe"></i> <span>Social Media</span>
			          </a>
			        </li>

			        <li class="treeview <?php if( ($cur_page == 'subscriber.php')||($cur_page == 'subscriber.php') ) {echo 'active';} ?>">
			          <a href="subscriber.php">
			            <i class="fa fa-hand-o-right"></i> <span>Subscriber</span>
			          </a>
			        </li>

                    <li class="treeview <?php if( ($cur_page == 'core-integration.php') ) {echo 'active';} ?>">
                        <a href="core-integration.php">
                            <i class="fa fa-link"></i> <span>Core Integration</span>
                        </a>
                    </li>

      			</ul>
    		</section>
  		</aside>

  		<div class="content-wrapper">