<?php require_once('header.php'); ?>

<?php
if(isset($_POST['form1'])) {
	$valid = 1;
	
	if(empty($_POST['seller_name'])) {
        $valid = 0;
        $error_message .= 'Seller name cannot be empty.\n';
    }
    
    if(empty($_POST['seller_email'])) {
        $valid = 0;
        $error_message .= 'Email cannot be empty.\n';
    } else {
        if(!filter_var($_POST['seller_email'], FILTER_VALIDATE_EMAIL)) {
            $valid = 0;
            $error_message .= 'Email format is not valid.\n';
        } else {
            $statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_email=?");
            $statement->execute(array($_POST['seller_email']));
            $total = $statement->rowCount();
            if($total) {
                $valid = 0;
                $error_message .= 'Email already exists.\n';
            }
        }
    }
    
    if(empty($_POST['seller_password'])) {
        $valid = 0;
        $error_message .= 'Password cannot be empty.\n';
    } else {
        if(strlen($_POST['seller_password']) < 6) {
            $valid = 0;
            $error_message .= 'Password must be at least 6 characters long.\n';
        }
    }
    
    if($valid == 1) {
    	
    	$seller_name = strip_tags($_POST['seller_name']);
        $seller_email = strip_tags($_POST['seller_email']);
        $seller_password = password_hash($_POST['seller_password'], PASSWORD_DEFAULT);
        $seller_phone = strip_tags($_POST['seller_phone']);
        $seller_status = $_POST['seller_status'];
        
        // Insert new seller
        $statement = $pdo->prepare("INSERT INTO tbl_seller (seller_name, seller_email, seller_password, seller_phone, seller_status) VALUES (?, ?, ?, ?, ?)");
        $statement->execute(array($seller_name, $seller_email, $seller_password, $seller_phone, $seller_status));
        
        $success_message = 'Seller added successfully.';
        
        // Send welcome email if seller is approved
        if($seller_status == 1) {
            $to = $seller_email;
            $subject = 'Welcome to Our Marketplace - Your Seller Account is Ready!';
            $message = '
            <html>
            <body>
                <h2>Welcome to Our Marketplace!</h2>
                <p>Dear ' . $seller_name . ',</p>
                
                <p>Your seller account has been created and is now active!</p>
                
                <div style="background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0;">
                    <h3>Your Account Details:</h3>
                    <p><strong>Name:</strong> ' . $seller_name . '</p>
                    <p><strong>Email:</strong> ' . $seller_email . '</p>
                    <p><strong>Status:</strong> Active</p>
                </div>
                
                <h3>Getting Started:</h3>
                <p>1. <a href="' . BASE_URL . 'seller/login.php">Login to your seller panel</a></p>
                <p>2. Complete your shop profile</p>
                <p>3. Add your first products</p>
                <p>4. Start selling!</p>
                
                <p>If you have any questions, please contact our support team.</p>
                
                <p>Best regards,<br>
                The Marketplace Team</p>
            </body>
            </html>
            ';
            
            $headers = 'MIME-Version: 1.0' . "\r\n";
            $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
            $headers .= 'From: ' . ADMIN_EMAIL . "\r\n";
            
            mail($to, $subject, $message, $headers);
        }
    }
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Add New Seller</h1>
	</div>
	<div class="content-header-right">
		<a href="seller-management.php" class="btn btn-primary btn-sm">View All Sellers</a>
	</div>
</section>

<?php
if($error_message != '') {
    echo "<div class='alert alert-danger' style='margin-bottom:0;'>".$error_message."</div>";
}
if($success_message != '') {
    echo "<div class='alert alert-success' style='margin-bottom:0;'>".$success_message."</div>";
}
?>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-body">
					<div class="row">
						<div class="col-md-8">
							<form class="form-horizontal" action="" method="post">
								<div class="box-header">
									<h3 class="box-title">Seller Information</h3>
								</div>
								
								<div class="form-group">
									<label for="" class="col-sm-3 control-label">Full Name <span>*</span></label>
									<div class="col-sm-6">
										<input type="text" class="form-control" name="seller_name" value="<?php if(isset($_POST['seller_name'])) echo $_POST['seller_name']; ?>" required>
									</div>
								</div>
								
								<div class="form-group">
									<label for="" class="col-sm-3 control-label">Email Address <span>*</span></label>
									<div class="col-sm-6">
										<input type="email" class="form-control" name="seller_email" value="<?php if(isset($_POST['seller_email'])) echo $_POST['seller_email']; ?>" required>
									</div>
								</div>
								
								<div class="form-group">
									<label for="" class="col-sm-3 control-label">Phone Number</label>
									<div class="col-sm-6">
										<input type="text" class="form-control" name="seller_phone" value="<?php if(isset($_POST['seller_phone'])) echo $_POST['seller_phone']; ?>">
									</div>
								</div>
								
								<div class="form-group">
									<label for="" class="col-sm-3 control-label">Password <span>*</span></label>
									<div class="col-sm-6">
										<input type="password" class="form-control" name="seller_password" required>
										<small class="text-muted">Minimum 6 characters</small>
									</div>
								</div>
								
								<div class="form-group">
									<label for="" class="col-sm-3 control-label">Status <span>*</span></label>
									<div class="col-sm-6">
										<select name="seller_status" class="form-control">
											<option value="1">Active (Approved)</option>
											<option value="0">Pending Approval</option>
										</select>
										<small class="text-muted">Active sellers can immediately start selling</small>
									</div>
								</div>
								
								<div class="form-group">
									<label for="" class="col-sm-3 control-label"></label>
									<div class="col-sm-6">
										<button type="submit" class="btn btn-success pull-left" name="form1">Add Seller</button>
									</div>
								</div>
							</form>
						</div>
						
						<div class="col-md-4">
							<div class="box box-primary">
								<div class="box-header">
									<h3 class="box-title">Information</h3>
								</div>
								<div class="box-body">
									<div class="alert alert-info">
										<h4><i class="icon fa fa-info"></i> Adding Sellers</h4>
										<p>You can add sellers manually from the admin panel or let them register themselves through the seller registration page.</p>
									</div>
									
									<h5>Seller Registration Options:</h5>
									<ul>
										<li><strong>Manual Addition:</strong> Add sellers directly with immediate approval</li>
										<li><strong>Self Registration:</strong> Sellers register and wait for approval</li>
									</ul>
									
									<h5>Seller Status:</h5>
									<ul>
										<li><strong>Active:</strong> Can login and manage products/orders</li>
										<li><strong>Pending:</strong> Account created but needs approval</li>
									</ul>
									
									<div class="alert alert-warning">
										<h5><i class="icon fa fa-warning"></i> Note</h5>
										<p>If you set status to "Active", the seller will receive a welcome email with login instructions.</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php require_once('footer.php'); ?>
