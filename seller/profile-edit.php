<?php require_once('header.php'); ?>

<?php
$error_message = '';
$success_message = '';

// Update profile information
if(isset($_POST['form1'])) {
	$valid = 1;
	if(empty($_POST['seller_name'])) {
		$valid = 0;
		$error_message .= 'Name cannot be empty\n';
	}
	if(empty($_POST['seller_email'])) {
		$valid = 0;
		$error_message .= 'Email cannot be empty\n';
	} else {
		// Check if email already exists for another seller
		$statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_email=? AND seller_id!=?");
		$statement->execute(array($_POST['seller_email'], $_SESSION['seller']['seller_id']));
		$total = $statement->rowCount();
		if($total) {
			$valid = 0;
			$error_message .= 'Email already exists\n';
		}
	}

	if($valid == 1) {
		$path = $_FILES['seller_photo']['name'];
		$path_tmp = $_FILES['seller_photo']['tmp_name'];

		if($path != '') {
			$ext = pathinfo($path, PATHINFO_EXTENSION);
			$file_name = basename($path, '.' . $ext);
			if($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
				$valid = 0;
				$error_message .= 'You must upload jpg, jpeg, gif or png file\n';
			}
		}

		if($valid == 1) {
			if($path != '') {
				// Remove old photo
				if($_SESSION['seller']['seller_photo'] != '' && file_exists('../assets/uploads/'.$_SESSION['seller']['seller_photo'])) {
					unlink('../assets/uploads/'.$_SESSION['seller']['seller_photo']);
				}
				
				$final_name = 'seller-'.$_SESSION['seller']['seller_id'].'.'.$ext;
				move_uploaded_file($path_tmp, '../assets/uploads/'.$final_name);

				$statement = $pdo->prepare("UPDATE tbl_seller SET seller_name=?, seller_email=?, seller_phone=?, seller_photo=? WHERE seller_id=?");
				$statement->execute(array($_POST['seller_name'], $_POST['seller_email'], $_POST['seller_phone'], $final_name, $_SESSION['seller']['seller_id']));
				
				$_SESSION['seller']['seller_photo'] = $final_name;
			} else {
				$statement = $pdo->prepare("UPDATE tbl_seller SET seller_name=?, seller_email=?, seller_phone=? WHERE seller_id=?");
				$statement->execute(array($_POST['seller_name'], $_POST['seller_email'], $_POST['seller_phone'], $_SESSION['seller']['seller_id']));
			}

			$_SESSION['seller']['seller_name'] = $_POST['seller_name'];
			$_SESSION['seller']['seller_email'] = $_POST['seller_email'];
			$_SESSION['seller']['seller_phone'] = $_POST['seller_phone'];

			$success_message = 'Profile updated successfully!';
		}
	}
}

// Update password
if(isset($_POST['form2'])) {
	$valid = 1;
	if(empty($_POST['password'])) {
		$valid = 0;
		$error_message .= 'Password cannot be empty\n';
	}
	if(empty($_POST['re_password'])) {
		$valid = 0;
		$error_message .= 'Confirm password cannot be empty\n';
	}
	if(!empty($_POST['password']) && !empty($_POST['re_password'])) {
		if($_POST['password'] != $_POST['re_password']) {
			$valid = 0;
			$error_message .= 'Passwords do not match\n';
		}
	}

	if($valid == 1) {
		$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
		$statement = $pdo->prepare("UPDATE tbl_seller SET seller_password=? WHERE seller_id=?");
		$statement->execute(array($password, $_SESSION['seller']['seller_id']));
		$success_message = 'Password updated successfully!';
	}
}
?>

<section class="content-header">
	<h1>Edit Profile</h1>
</section>

<?php
if($error_message != '') {
    echo "<div class='callout callout-danger'><p style='white-space:pre-line;'>".$error_message."</p></div>";
}
if($success_message != '') {
    echo "<div class='callout callout-success'><p>".$success_message."</p></div>";
}
?>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			
			<!-- Update Profile -->
			<div class="box box-info">
				<div class="box-body">
					<div class="box-header">
						<h3 class="box-title">Update Profile Information</h3>
					</div>
					<form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
						<div class="box-body">
							<div class="form-group">
								<label class="col-sm-2 control-label">Name <span>*</span></label>
								<div class="col-sm-6">
									<input type="text" class="form-control" name="seller_name" value="<?php echo $_SESSION['seller']['seller_name']; ?>">
								</div>
							</div>
							<div class="form-group">
								<label class="col-sm-2 control-label">Email <span>*</span></label>
								<div class="col-sm-6">
									<input type="email" class="form-control" name="seller_email" value="<?php echo $_SESSION['seller']['seller_email']; ?>">
								</div>
							</div>
							<div class="form-group">
								<label class="col-sm-2 control-label">Phone</label>
								<div class="col-sm-6">
									<input type="text" class="form-control" name="seller_phone" value="<?php echo $_SESSION['seller']['seller_phone']; ?>">
								</div>
							</div>
							<div class="form-group">
								<label class="col-sm-2 control-label">Current Photo</label>
								<div class="col-sm-6">
									<?php if(!empty($_SESSION['seller']['seller_photo'])): ?>
										<img src="../assets/uploads/<?php echo $_SESSION['seller']['seller_photo']; ?>" alt="Seller Photo" style="width:150px;">
									<?php else: ?>
										<p>No photo uploaded</p>
									<?php endif; ?>
								</div>
							</div>
							<div class="form-group">
								<label class="col-sm-2 control-label">Change Photo</label>
								<div class="col-sm-6">
									<input type="file" name="seller_photo">
								</div>
							</div>
							<div class="form-group">
								<label class="col-sm-2 control-label"></label>
								<div class="col-sm-6">
									<button type="submit" class="btn btn-success pull-left" name="form1">Update Profile</button>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>

			<!-- Business Information Link -->
			<div class="box box-warning">
				<div class="box-body">
					<div class="box-header">
						<h3 class="box-title"><i class="fa fa-briefcase"></i> Business Information</h3>
					</div>
					<div class="box-body">
						<p>Manage your business details, tax information, and required documents.</p>
						<?php
						// Check if business info is complete
						$stmt = $pdo->prepare("SELECT business_info_complete, bir_certificate_registration FROM tbl_seller WHERE seller_id = ?");
						$stmt->execute(array($_SESSION['seller']['seller_id']));
						$business_status = $stmt->fetch(PDO::FETCH_ASSOC);
						
						if($business_status && $business_status['business_info_complete'] == 1):
						?>
							<div class="alert alert-success">
								<i class="fa fa-check-circle"></i> <strong>Complete</strong> - Your business information has been submitted.
							</div>
						<?php else: ?>
							<div class="alert alert-warning">
								<i class="fa fa-exclamation-triangle"></i> <strong>Incomplete</strong> - Complete your business information to enable product management.
							</div>
						<?php endif; ?>
						<a href="business-information.php" class="btn btn-primary">
							<i class="fa fa-edit"></i> Manage Business Information
						</a>
					</div>
				</div>
			</div>

			<!-- Update Password -->
			<div class="box box-info">
				<div class="box-body">
					<div class="box-header">
						<h3 class="box-title">Update Password</h3>
					</div>
					<form class="form-horizontal" action="" method="post">
						<div class="box-body">
							<div class="form-group">
								<label class="col-sm-2 control-label">New Password <span>*</span></label>
								<div class="col-sm-6">
									<input type="password" class="form-control" name="password" placeholder="Enter new password">
								</div>
							</div>
							<div class="form-group">
								<label class="col-sm-2 control-label">Confirm Password <span>*</span></label>
								<div class="col-sm-6">
									<input type="password" class="form-control" name="re_password" placeholder="Confirm new password">
								</div>
							</div>
							<div class="form-group">
								<label class="col-sm-2 control-label"></label>
								<div class="col-sm-6">
									<button type="submit" class="btn btn-success pull-left" name="form2">Update Password</button>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>

		</div>
	</div>
</section>

<?php require_once('footer.php'); ?>
