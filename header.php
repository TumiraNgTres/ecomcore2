<?php
ob_start();
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once("admin/inc/config.php");
include_once("admin/inc/functions.php");
include_once("admin/inc/CSRF_Protect.php");
include_once("admin/inc/CaptchaVerify.php");
include_once("admin/inc/TwoFactorAuth.php");
if(!isset($csrf)) {
    $csrf = new CSRF_Protect();
}
$error_message = '';
$success_message = '';
$error_message1 = '';
$success_message1 = '';


// Getting all language variables into array as global variable
$i=1;
$statement = $pdo->prepare("SELECT * FROM tbl_language");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);							
foreach ($result as $row) {
	define('LANG_VALUE_'.$i,$row['lang_value']);
	$i++;
}

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row)
{
	$logo = $row['logo'];
	$favicon = $row['favicon'];
	$contact_email = $row['contact_email'];
	$contact_phone = $row['contact_phone'];
	$meta_title_home = $row['meta_title_home'];
    $meta_keyword_home = $row['meta_keyword_home'];
    $meta_description_home = $row['meta_description_home'];
    $before_head = $row['before_head'];
    $after_body = $row['after_body'];
}

// Checking the order table and removing the pending transaction that are 24 hours+ old. Very important
$current_date_time = date('Y-m-d H:i:s');
$statement = $pdo->prepare("SELECT * FROM tbl_payment WHERE payment_status=?");
$statement->execute(array('Pending'));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);							
foreach ($result as $row) {
	$ts1 = strtotime($row['payment_date']);
	$ts2 = strtotime($current_date_time);     
	$diff = $ts2 - $ts1;
	$time = $diff/(3600);
	if($time>24) {

		// Return back the stock amount
		$statement1 = $pdo->prepare("SELECT * FROM tbl_order WHERE payment_id=?");
		$statement1->execute(array($row['payment_id']));
		$result1 = $statement1->fetchAll(PDO::FETCH_ASSOC);
		foreach ($result1 as $row1) {
			$statement2 = $pdo->prepare("SELECT * FROM tbl_product WHERE p_id=?");
			$statement2->execute(array($row1['product_id']));
			$result2 = $statement2->fetchAll(PDO::FETCH_ASSOC);							
			foreach ($result2 as $row2) {
				$p_qty = $row2['p_qty'];
			}
			$final = $p_qty+$row1['quantity'];

			$statement = $pdo->prepare("UPDATE tbl_product SET p_qty=? WHERE p_id=?");
			$statement->execute(array($final,$row1['product_id']));
		}
		
		// Deleting data from table
		$statement1 = $pdo->prepare("DELETE FROM tbl_order WHERE payment_id=?");
		$statement1->execute(array($row['payment_id']));

		$statement1 = $pdo->prepare("DELETE FROM tbl_payment WHERE id=?");
		$statement1->execute(array($row['id']));
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>

	<!-- Meta Tags -->
	<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8"/>

	<!-- Favicon -->
	<link rel="icon" type="image/png" href="assets/uploads/<?php echo $favicon; ?>">

	<!-- Stylesheets -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/font-awesome.min.css">
	<link rel="stylesheet" href="assets/css/owl.carousel.min.css">
	<link rel="stylesheet" href="assets/css/owl.theme.default.min.css">
	<link rel="stylesheet" href="assets/css/jquery.bxslider.min.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/rating.css">
	<link rel="stylesheet" href="assets/css/spacing.css">
	<link rel="stylesheet" href="assets/css/bootstrap-touch-slider.css">
	<link rel="stylesheet" href="assets/css/animate.min.css">
	<link rel="stylesheet" href="assets/css/tree-menu.css">
	<link rel="stylesheet" href="assets/css/select2.min.css">
	<link rel="stylesheet" href="assets/css/main.css">
	<link rel="stylesheet" href="assets/css/responsive.css">

	<?php

	$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE id=1");
	$statement->execute();
	$result = $statement->fetchAll(PDO::FETCH_ASSOC);							
	foreach ($result as $row) {
		$about_meta_title = $row['about_meta_title'];
		$about_meta_keyword = $row['about_meta_keyword'];
		$about_meta_description = $row['about_meta_description'];
		$faq_meta_title = $row['faq_meta_title'];
		$faq_meta_keyword = $row['faq_meta_keyword'];
		$faq_meta_description = $row['faq_meta_description'];
		$blog_meta_title = $row['blog_meta_title'];
		$blog_meta_keyword = $row['blog_meta_keyword'];
		$blog_meta_description = $row['blog_meta_description'];
		$contact_meta_title = $row['contact_meta_title'];
		$contact_meta_keyword = $row['contact_meta_keyword'];
		$contact_meta_description = $row['contact_meta_description'];
		$pgallery_meta_title = $row['pgallery_meta_title'];
		$pgallery_meta_keyword = $row['pgallery_meta_keyword'];
		$pgallery_meta_description = $row['pgallery_meta_description'];
		$vgallery_meta_title = $row['vgallery_meta_title'];
		$vgallery_meta_keyword = $row['vgallery_meta_keyword'];
		$vgallery_meta_description = $row['vgallery_meta_description'];
	}

	$cur_page = substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1);
	
	if($cur_page == 'index.php' || $cur_page == 'login.php' || $cur_page == 'registration.php' || $cur_page == 'seller-login.php' || $cur_page == 'seller-registration.php' || $cur_page == 'cart.php' || $cur_page == 'checkout.php' || $cur_page == 'forget-password.php' || $cur_page == 'reset-password.php' || $cur_page == 'product-category.php' || $cur_page == 'product.php') {
		?>
		<title><?php echo $meta_title_home; ?></title>
		<meta name="keywords" content="<?php echo $meta_keyword_home; ?>">
		<meta name="description" content="<?php echo $meta_description_home; ?>">
		<?php
	}

	if($cur_page == 'about.php') {
		?>
		<title><?php echo $about_meta_title; ?></title>
		<meta name="keywords" content="<?php echo $about_meta_keyword; ?>">
		<meta name="description" content="<?php echo $about_meta_description; ?>">
		<?php
	}
	if($cur_page == 'faq.php') {
		?>
		<title><?php echo $faq_meta_title; ?></title>
		<meta name="keywords" content="<?php echo $faq_meta_keyword; ?>">
		<meta name="description" content="<?php echo $faq_meta_description; ?>">
		<?php
	}
	if($cur_page == 'contact.php') {
		?>
		<title><?php echo $contact_meta_title; ?></title>
		<meta name="keywords" content="<?php echo $contact_meta_keyword; ?>">
		<meta name="description" content="<?php echo $contact_meta_description; ?>">
		<?php
	}
	if($cur_page == 'product.php')
	{
		$statement = $pdo->prepare("SELECT * FROM tbl_product WHERE p_id=?");
		$statement->execute(array($_REQUEST['id']));
		$result = $statement->fetchAll(PDO::FETCH_ASSOC);							
		foreach ($result as $row) 
		{
		    $og_photo = $row['p_featured_photo'];
		    $og_title = $row['p_name'];
		    $og_slug = 'product.php?id='.$_REQUEST['id'];
			$og_description = substr(strip_tags($row['p_description']),0,200).'...';
		}
	}

	if($cur_page == 'dashboard.php') {
		?>
		<title>Dashboard - <?php echo $meta_title_home; ?></title>
		<meta name="keywords" content="<?php echo $meta_keyword_home; ?>">
		<meta name="description" content="<?php echo $meta_description_home; ?>">
		<?php
	}
	if($cur_page == 'customer-profile-update.php') {
		?>
		<title>Update Profile - <?php echo $meta_title_home; ?></title>
		<meta name="keywords" content="<?php echo $meta_keyword_home; ?>">
		<meta name="description" content="<?php echo $meta_description_home; ?>">
		<?php
	}
	if($cur_page == 'customer-billing-shipping-update.php') {
		?>
		<title>Update Billing and Shipping Info - <?php echo $meta_title_home; ?></title>
		<meta name="keywords" content="<?php echo $meta_keyword_home; ?>">
		<meta name="description" content="<?php echo $meta_description_home; ?>">
		<?php
	}
	if($cur_page == 'customer-password-update.php') {
		?>
		<title>Update Password - <?php echo $meta_title_home; ?></title>
		<meta name="keywords" content="<?php echo $meta_keyword_home; ?>">
		<meta name="description" content="<?php echo $meta_description_home; ?>">
		<?php
	}
	if($cur_page == 'customer-order.php') {
		?>
		<title>Orders - <?php echo $meta_title_home; ?></title>
		<meta name="keywords" content="<?php echo $meta_keyword_home; ?>">
		<meta name="description" content="<?php echo $meta_description_home; ?>">
		<?php
	}
	?>
	
	<?php if($cur_page == 'blog-single.php'): ?>
		<meta property="og:title" content="<?php echo $og_title; ?>">
		<meta property="og:type" content="website">
		<meta property="og:url" content="<?php echo BASE_URL.$og_slug; ?>">
		<meta property="og:description" content="<?php echo $og_description; ?>">
		<meta property="og:image" content="assets/uploads/<?php echo $og_photo; ?>">
	<?php endif; ?>

	<?php if($cur_page == 'product.php'): ?>
		<meta property="og:title" content="<?php echo $og_title; ?>">
		<meta property="og:type" content="website">
		<meta property="og:url" content="<?php echo BASE_URL.$og_slug; ?>">
		<meta property="og:description" content="<?php echo $og_description; ?>">
		<meta property="og:image" content="assets/uploads/<?php echo $og_photo; ?>">
	<?php endif; ?>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js"></script>

	<script type="text/javascript" src="//platform-api.sharethis.com/js/sharethis.js#property=5993ef01e2587a001253a261&product=inline-share-buttons"></script>

<?php echo $before_head; ?>

<style>
/* Seller Dropdown Menu */
.header .right ul li.seller-menu {
    position: relative;
}
.header .right ul li.seller-menu .dropdown-seller {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    background: #fff;
    border: 1px solid #ddd;
    min-width: 180px;
    z-index: 1000;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    padding: 0;
    margin: 0;
    list-style: none;
}
.header .right ul li.seller-menu:hover .dropdown-seller {
    display: block;
}
.header .right ul li.seller-menu .dropdown-seller li {
    display: block;
    border-bottom: 1px solid #f0f0f0;
}
.header .right ul li.seller-menu .dropdown-seller li:last-child {
    border-bottom: none;
}
.header .right ul li.seller-menu .dropdown-seller li a {
    display: block;
    padding: 10px 15px;
    color: #333;
    text-decoration: none;
    white-space: nowrap;
}
.header .right ul li.seller-menu .dropdown-seller li a:hover {
    background: #f8f8f8;
    color: #e74c3c;
}
</style>

</head>
<body>

<?php echo $after_body; ?>
<!--
<div id="preloader">
	<div id="status"></div>
</div>-->

<!-- top bar -->
<div class="top">
	<div class="container">
		<div class="row">
			<div class="col-md-6 col-sm-6 col-xs-12">
				<div class="left">
					<ul>
						<li><i class="fa fa-phone"></i> <?php echo $contact_phone; ?></li>
						<li><i class="fa fa-envelope-o"></i> <?php echo $contact_email; ?></li>
					</ul>
				</div>
			</div>
			<div class="col-md-6 col-sm-6 col-xs-12">
				<div class="right">
					<ul>
						<?php
						$statement = $pdo->prepare("SELECT * FROM tbl_social");
						$statement->execute();
						$result = $statement->fetchAll(PDO::FETCH_ASSOC);
						foreach ($result as $row) {
							?>
							<?php if($row['social_url'] != ''): ?>
							<li><a href="<?php echo $row['social_url']; ?>"><i class="<?php echo $row['social_icon']; ?>"></i></a></li>
							<?php endif; ?>
							<?php
						}
						?>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>


<div class="header">
	<div class="container">
		<div class="row inner">
			<div class="col-md-4 logo">
				<a href="index.php"><img src="assets/uploads/<?php echo $logo; ?>" alt="logo image"></a>
			</div>
			
			<div class="col-md-5 right">
				<ul>
					
					<?php
					if(isset($_SESSION['customer'])) {
						?>
						<li><i class="fa fa-user"></i><?php echo $_SESSION['customer']['cust_name']; ?></li>
						<li><a href="dashboard.php"><i class="fa fa-home"></i> <?php echo LANG_VALUE_89; ?></a></li>
						<?php
					} else {
						?>
						<li><a href="login.php"><i class="fa fa-sign-in"></i> <?php echo LANG_VALUE_9; ?></a></li>
						<li><a href="registration.php"><i class="fa fa-user-plus"></i> <?php echo LANG_VALUE_15; ?></a></li>
						<?php	
					}
					?>
					
					<!-- Seller Links -->
					<li class="seller-menu">
						<a href="#"><i class="fa fa-store"></i> Seller <i class="fa fa-angle-down"></i></a>
						<ul class="dropdown-seller">
							<li><a href="seller/login.php"><i class="fa fa-sign-in"></i> Seller Login</a></li>
							<li><a href="seller/register.php"><i class="fa fa-user-plus"></i> Become a Seller</a></li>
						</ul>
					</li>

					<li><a href="cart.php"><i class="fa fa-shopping-cart"></i> <?php echo LANG_VALUE_18; ?> (P<?php
					if(isset($_SESSION['cart_p_id'])) {
						$table_total_price = 0;
						$i=0;
	                    foreach($_SESSION['cart_p_qty'] as $key => $value) 
	                    {
	                        $i++;
	                        $arr_cart_p_qty[$i] = $value;
	                    }                    $i=0;
	                    foreach($_SESSION['cart_p_current_price'] as $key => $value) 
	                    {
	                        $i++;
	                        $arr_cart_p_current_price[$i] = $value;
	                    }
	                    for($i=1;$i<=count($arr_cart_p_qty);$i++) {
	                    	$row_total_price = $arr_cart_p_current_price[$i]*$arr_cart_p_qty[$i];
	                        $table_total_price = $table_total_price + $row_total_price;
	                    }
						echo $table_total_price;
					} else {
						echo '0.00';
					}
				?>)</a></li>
				</ul>
			</div>
			<div class="col-md-3 search-area">
				<div style="display: flex; align-items: center; justify-content: flex-end;">
				<form class="navbar-form navbar-left" role="search" action="search-result.php" method="get" style="margin: 0;">
					<div class="form-group">
						<input type="text" class="form-control search-top" placeholder="<?php echo LANG_VALUE_2; ?>" name="search_text">
					</div>
					<button type="submit" class="btn btn-danger"><?php echo LANG_VALUE_3; ?></button>
				</form>
				<?php if(isset($_SESSION['customer'])): ?>
				<!-- Notification Bell - Customer (right of search) -->
				<div class="customer-notification-wrapper" style="margin-left: 15px;">
					<div class="dropdown" id="customerNotificationDropdown">
						<a href="#" class="dropdown-toggle notification-bell-customer" data-toggle="dropdown" aria-expanded="false" style="color: #333; font-size: 20px; position: relative;">
							<i class="fa fa-bell"></i>
							<span class="notification-badge-customer" id="customerNotificationBadge" style="display:none;">0</span>
						</a>
						<ul class="dropdown-menu dropdown-menu-right notification-dropdown-customer" style="width: 320px; padding: 0;">
							<li class="dropdown-header" style="padding: 10px 15px; background: #f7f7f7; border-bottom: 1px solid #ddd; font-weight: bold; display: flex; justify-content: space-between; align-items: center;">
								<span>Notifications</span>
								<a href="#" id="customerMarkAllReadBtn" style="font-size: 12px; color: #e74c3c;">Mark all as read</a>
							</li>
							<li>
								<ul class="notification-list-customer" id="customerNotificationList" style="max-height: 300px; overflow-y: auto; padding: 0; margin: 0; list-style: none;">
									<li class="notification-empty-customer">
										<a href="#" style="display: block; padding: 15px; text-align: center; color: #999; font-style: italic;">No notifications</a>
									</li>
								</ul>
							</li>
							<li class="dropdown-footer" style="padding: 10px; text-align: center; border-top: 1px solid #ddd;">
								<a href="notifications.php" style="color: #e74c3c; font-weight: bold;">View all notifications</a>
							</li>
						</ul>
					</div>
				</div>
				<?php else: ?>
				<!-- Notification Bell - Guest user (login prompt) -->
				<div class="customer-notification-wrapper" style="margin-left: 15px;">
					<div class="dropdown" id="guestNotificationDropdown">
						<a href="#" class="dropdown-toggle notification-bell-customer" data-toggle="dropdown" aria-expanded="false" style="color: #333; font-size: 20px; position: relative;">
							<i class="fa fa-bell"></i>
						</a>
						<ul class="dropdown-menu dropdown-menu-right" style="width: 280px; padding: 0;">
							<li style="padding: 20px; text-align: center;">
								<i class="fa fa-bell-o" style="font-size: 40px; color: #ddd; margin-bottom: 10px; display: block;"></i>
								<p style="margin: 0 0 15px 0; color: #666;">Login to view your notifications</p>
								<a href="login.php" class="btn btn-danger btn-sm" style="margin-right: 5px;">Login</a>
								<a href="registration.php" class="btn btn-default btn-sm">Register</a>
							</li>
						</ul>
					</div>
				</div>
				<?php endif; ?>
				
				<?php if(isset($_SESSION['customer'])): ?>
				<!-- Messages Icon - Customer (right of notifications) -->
				<div class="customer-messages-wrapper" style="margin-left: 15px;">
					<a href="messages.php" style="color: #333; font-size: 20px; position: relative; display: block;">
						<i class="fa fa-comments"></i>
						<span class="message-badge-customer" id="customerMessageBadge" style="display:none; position: absolute; top: -8px; right: -10px; background: #e74c3c; color: white; border-radius: 10px; padding: 2px 6px; font-size: 11px; font-weight: bold;">0</span>
					</a>
				</div>
				<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="nav">
	<div class="container">
		<div class="row">
			<div class="col-md-12 pl_0 pr_0">
				<div class="menu-container">
					<div class="menu">
						<ul>
							<li><a href="index.php">Home</a></li>
							
							<!-- Collapsible Categories Menu -->
							<li class="categories-dropdown">
								<a href="#" class="categories-toggle" onclick="toggleCategories(event)">
									<i class="fa fa-bars"></i> Categories 
									<i class="fa fa-chevron-down toggle-icon"></i>
								</a>
								<div class="categories-mega-menu" id="categoriesMenu" style="display: none;">
									<div class="categories-container">
										<?php
										$statement = $pdo->prepare("SELECT * FROM tbl_top_category WHERE show_on_menu=1");
										$statement->execute();
										$result = $statement->fetchAll(PDO::FETCH_ASSOC);
										foreach ($result as $row) {
											?>
											<div class="category-item">
												<div class="category-header">
													<a href="product-category.php?id=<?php echo $row['tcat_id']; ?>&type=top-category" class="category-link"><?php echo $row['tcat_name']; ?></a>
													<button class="collapse-btn" onclick="toggleSubCategory('top-<?php echo $row['tcat_id']; ?>', event)">
														<i class="fa fa-plus"></i>
													</button>
												</div>
												<div class="subcategory-container" id="top-<?php echo $row['tcat_id']; ?>" style="display: none;">
													<?php
													$statement1 = $pdo->prepare("SELECT * FROM tbl_mid_category WHERE tcat_id=?");
													$statement1->execute(array($row['tcat_id']));
													$result1 = $statement1->fetchAll(PDO::FETCH_ASSOC);
													foreach ($result1 as $row1) {
														?>
														<div class="mid-category-item">
															<div class="mid-category-header">
																<a href="product-category.php?id=<?php echo $row1['mcat_id']; ?>&type=mid-category" class="mid-category-link"><?php echo $row1['mcat_name']; ?></a>
																<button class="collapse-btn mid-collapse-btn" onclick="toggleSubCategory('mid-<?php echo $row1['mcat_id']; ?>', event)">
																	<i class="fa fa-plus"></i>
																</button>
															</div>
															<div class="end-category-container" id="mid-<?php echo $row1['mcat_id']; ?>" style="display: none;">
																<?php
																$statement2 = $pdo->prepare("SELECT * FROM tbl_end_category WHERE mcat_id=?");
																$statement2->execute(array($row1['mcat_id']));
																$result2 = $statement2->fetchAll(PDO::FETCH_ASSOC);
																foreach ($result2 as $row2) {
																	?>
																	<div class="end-category-item">
																		<a href="product-category.php?id=<?php echo $row2['ecat_id']; ?>&type=end-category" class="end-category-link"><?php echo $row2['ecat_name']; ?></a>
																	</div>
																	<?php
																}
																?>
															</div>
														</div>
														<?php
													}
													?>
												</div>
											</div>
											<?php
										}
										?>
									</div>
								</div>
							</li>

							<?php
							$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE id=1");
							$statement->execute();
							$result = $statement->fetchAll(PDO::FETCH_ASSOC);		
							foreach ($result as $row) {
								$about_title = $row['about_title'];
								$faq_title = $row['faq_title'];
								$blog_title = $row['blog_title'];
								$contact_title = $row['contact_title'];
								$pgallery_title = $row['pgallery_title'];
								$vgallery_title = $row['vgallery_title'];
							}
							?>

							<li><a href="about.php"><?php echo $about_title; ?></a></li>
							<li><a href="faq.php"><?php echo $faq_title; ?></a></li>

							<li><a href="contact.php"><?php echo $contact_title; ?></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Categories Menu Styles and Script -->
<style>
.categories-dropdown {
    position: relative;
}

.categories-toggle {
    display: flex !important;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.toggle-icon {
    transition: transform 0.3s ease;
    font-size: 12px;
}

.categories-toggle.active .toggle-icon {
    transform: rotate(180deg);
}

.categories-mega-menu {
    position: absolute;
    top: 100%;
    left: 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    z-index: 1000;
    min-width: 400px;
    max-width: 500px;
    padding: 20px;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.categories-container {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.category-item {
    border-bottom: 1px solid rgba(255,255,255,0.2);
    padding-bottom: 5px;
    margin-bottom: 5px;
}

.category-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
}

.category-link {
    color: white;
    text-decoration: none;
    font-weight: bold;
    font-size: 16px;
    flex: 1;
}

.category-link:hover {
    color: #ffd700;
    text-decoration: none;
}

.collapse-btn {
    background: rgba(255,255,255,0.2);
    border: none;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-left: 10px;
}

.collapse-btn:hover {
    background: rgba(255,255,255,0.3);
    transform: scale(1.1);
}

.collapse-btn i {
    color: white;
    font-size: 12px;
    transition: transform 0.3s ease;
}

.collapse-btn.active i {
    transform: rotate(45deg);
}

.subcategory-container {
    padding-left: 20px;
    margin-top: 10px;
    border-left: 2px solid rgba(255,255,255,0.3);
    animation: slideDown 0.3s ease;
}

.mid-category-item {
    margin-bottom: 8px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    padding-bottom: 5px;
}

.mid-category-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px 0;
}

.mid-category-link {
    color: rgba(255,255,255,0.9);
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
    flex: 1;
}

.mid-category-link:hover {
    color: #ffd700;
    text-decoration: none;
}

.mid-collapse-btn {
    width: 20px;
    height: 20px;
    background: rgba(255,255,255,0.15);
}

.end-category-container {
    padding-left: 15px;
    margin-top: 8px;
    border-left: 1px solid rgba(255,255,255,0.2);
    animation: slideDown 0.3s ease;
}

.end-category-item {
    margin-bottom: 4px;
}

.end-category-link {
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    font-size: 13px;
    display: block;
    padding: 3px 0;
    transition: color 0.3s ease;
}

.end-category-link:hover {
    color: #ffd700;
    text-decoration: none;
    padding-left: 5px;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .categories-mega-menu {
        min-width: 300px;
        max-width: 90vw;
        left: -50px;
    }
    
    .categories-container {
        grid-template-columns: 1fr;
        gap: 15px;
    }
}

/* Close menu when clicking outside */
.categories-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 999;
    display: none;
}
</style>

<script>
function toggleCategories(event) {
    event.preventDefault();
    event.stopPropagation();
    
    const menu = document.getElementById('categoriesMenu');
    const toggle = document.querySelector('.categories-toggle');
    const overlay = document.querySelector('.categories-overlay') || createOverlay();
    
    if (menu.style.display === 'none' || menu.style.display === '') {
        // Show menu
        menu.style.display = 'block';
        toggle.classList.add('active');
        overlay.style.display = 'block';
    } else {
        // Hide menu
        menu.style.display = 'none';
        toggle.classList.remove('active');
        overlay.style.display = 'none';
        // Close all subcategories when main menu closes
        closeAllSubCategories();
    }
}

function toggleSubCategory(categoryId, event) {
    event.preventDefault();
    event.stopPropagation();
    
    const container = document.getElementById(categoryId);
    const button = event.target.closest('.collapse-btn');
    
    if (container.style.display === 'none' || container.style.display === '') {
        // Show subcategory
        container.style.display = 'block';
        button.classList.add('active');
    } else {
        // Hide subcategory
        container.style.display = 'none';
        button.classList.remove('active');
        // Close all nested subcategories
        closeNestedCategories(container);
    }
}

function closeNestedCategories(parentContainer) {
    const nestedContainers = parentContainer.querySelectorAll('.end-category-container, .subcategory-container');
    const nestedButtons = parentContainer.querySelectorAll('.collapse-btn');
    
    nestedContainers.forEach(container => {
        container.style.display = 'none';
    });
    
    nestedButtons.forEach(button => {
        button.classList.remove('active');
    });
}

function closeAllSubCategories() {
    const allContainers = document.querySelectorAll('.subcategory-container, .end-category-container');
    const allButtons = document.querySelectorAll('.collapse-btn');
    
    allContainers.forEach(container => {
        container.style.display = 'none';
    });
    
    allButtons.forEach(button => {
        button.classList.remove('active');
    });
}

function createOverlay() {
    const overlay = document.createElement('div');
    overlay.className = 'categories-overlay';
    overlay.onclick = function() {
        document.getElementById('categoriesMenu').style.display = 'none';
        document.querySelector('.categories-toggle').classList.remove('active');
        overlay.style.display = 'none';
        closeAllSubCategories();
    };
    document.body.appendChild(overlay);
    return overlay;
}

// Close menu when clicking outside
document.addEventListener('click', function(event) {
    const menu = document.getElementById('categoriesMenu');
    const toggle = document.querySelector('.categories-toggle');
    const dropdown = document.querySelector('.categories-dropdown');
    
    if (!dropdown.contains(event.target)) {
        menu.style.display = 'none';
        toggle.classList.remove('active');
        const overlay = document.querySelector('.categories-overlay');
        if (overlay) {
            overlay.style.display = 'none';
        }
        closeAllSubCategories();
    }
});

// Close menu on escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const menu = document.getElementById('categoriesMenu');
        const toggle = document.querySelector('.categories-toggle');
        menu.style.display = 'none';
        toggle.classList.remove('active');
        const overlay = document.querySelector('.categories-overlay');
        if (overlay) {
            overlay.style.display = 'none';
        }
        closeAllSubCategories();
    }
});
</script>