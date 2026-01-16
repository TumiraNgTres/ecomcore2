<?php require_once('header.php'); ?>

<?php
if(!isset($_REQUEST['id'])) {
	header('location: product.php');
	exit;
} else {
	// Check the id is valid or not
	$statement = $pdo->prepare("SELECT * FROM tbl_product WHERE p_id=?");
	$statement->execute(array($_REQUEST['id']));
	$total = $statement->rowCount();
	$result = $statement->fetchAll(PDO::FETCH_ASSOC);
	if( $total == 0 ) {
		header('location: product.php');
		exit;
	}
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>View Product Details</h1>
	</div>
	<div class="content-header-right">
		<a href="product.php" class="btn btn-primary btn-sm">Back to Products</a>
	</div>
</section>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_product WHERE p_id=?");
$statement->execute(array($_REQUEST['id']));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
	$p_id = $row['p_id'];
	$p_name = $row['p_name'];
	$p_old_price = $row['p_old_price'];
	$p_current_price = $row['p_current_price'];
	$p_qty = $row['p_qty'];
	$p_featured_photo = $row['p_featured_photo'];
	$p_description = $row['p_description'];
	$p_short_description = $row['p_short_description'];
	$p_feature = $row['p_feature'];
	$p_condition = $row['p_condition'];
	$p_return_policy = $row['p_return_policy'];
	$p_is_featured = $row['p_is_featured'];
	$p_is_active = $row['p_is_active'];
	$ecat_id = $row['ecat_id'];
	$seller_id = $row['seller_id'];
	$p_total_view = $row['p_total_view'];
}

// Get category information
$statement = $pdo->prepare("SELECT * 
                        FROM tbl_end_category t1
                        JOIN tbl_mid_category t2
                        ON t1.mcat_id = t2.mcat_id
                        JOIN tbl_top_category t3
                        ON t2.tcat_id = t3.tcat_id
                        WHERE t1.ecat_id=?");
$statement->execute(array($ecat_id));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
	$ecat_name = $row['ecat_name'];
    $mcat_id = $row['mcat_id'];
    $mcat_name = $row['mcat_name'];
    $tcat_id = $row['tcat_id'];
    $tcat_name = $row['tcat_name'];
}

// Get sizes with names
$statement = $pdo->prepare("SELECT t1.size_id, t2.size_name 
                            FROM tbl_product_size t1
                            JOIN tbl_size t2
                            ON t1.size_id = t2.size_id
                            WHERE t1.p_id=?");
$statement->execute(array($_REQUEST['id']));
$sizes = $statement->fetchAll(PDO::FETCH_ASSOC);
$size_names = array();
foreach ($sizes as $size) {
	$size_names[] = $size['size_name'];
}

// Get colors with names
$statement = $pdo->prepare("SELECT t1.color_id, t2.color_name 
                            FROM tbl_product_color t1
                            JOIN tbl_color t2
                            ON t1.color_id = t2.color_id
                            WHERE t1.p_id=?");
$statement->execute(array($_REQUEST['id']));
$colors = $statement->fetchAll(PDO::FETCH_ASSOC);
$color_names = array();
foreach ($colors as $color) {
	$color_names[] = $color['color_name'];
}

// Get other photos
$statement = $pdo->prepare("SELECT * FROM tbl_product_photo WHERE p_id=?");
$statement->execute(array($_REQUEST['id']));
$other_photos = $statement->fetchAll(PDO::FETCH_ASSOC);

// Get seller information
$seller_name = 'No Seller';
if($seller_id) {
	$statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_id=?");
	$statement->execute(array($seller_id));
	$seller_result = $statement->fetchAll(PDO::FETCH_ASSOC);
	if(count($seller_result) > 0) {
		$seller_name = $seller_result[0]['seller_name'];
	}
}
?>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-body">
					<div class="row">
						<div class="col-md-4">
							<h3 style="margin-top: 0;">Featured Photo</h3>
							<?php if($p_featured_photo): ?>
								<img src="../assets/uploads/<?php echo $p_featured_photo; ?>" alt="<?php echo htmlspecialchars($p_name); ?>" style="width:100%; max-width:300px; border:1px solid #ddd; padding:5px;">
							<?php else: ?>
								<p class="text-muted">No featured photo</p>
							<?php endif; ?>
							
							<?php if(count($other_photos) > 0): ?>
								<h3 style="margin-top: 20px;">Other Photos</h3>
								<div style="display: flex; flex-wrap: wrap; gap: 10px;">
									<?php foreach($other_photos as $photo): ?>
										<img src="../assets/uploads/product_photos/<?php echo $photo['photo']; ?>" alt="Product Photo" style="width:150px; height:150px; object-fit:cover; border:1px solid #ddd; padding:5px;">
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
						
						<div class="col-md-8">
							<table class="table table-bordered">
								<tr>
									<td width="200"><strong>Product ID:</strong></td>
									<td><?php echo $p_id; ?></td>
								</tr>
								<tr>
									<td><strong>Product Name:</strong></td>
									<td><?php echo htmlspecialchars($p_name); ?></td>
								</tr>
								<tr>
									<td><strong>Category:</strong></td>
									<td>
										<strong>Top:</strong> <?php echo htmlspecialchars($tcat_name); ?><br>
										<strong>Mid:</strong> <?php echo htmlspecialchars($mcat_name); ?><br>
										<strong>End:</strong> <?php echo htmlspecialchars($ecat_name); ?>
									</td>
								</tr>
								<tr>
									<td><strong>Old Price:</strong></td>
									<td>P<?php echo number_format($p_old_price, 2); ?></td>
								</tr>
								<tr>
									<td><strong>Current Price:</strong></td>
									<td>P<?php echo number_format($p_current_price, 2); ?></td>
								</tr>
								<tr>
									<td><strong>Quantity:</strong></td>
									<td><?php echo $p_qty; ?></td>
								</tr>
								<tr>
									<td><strong>Sizes:</strong></td>
									<td>
										<?php if(count($size_names) > 0): ?>
											<?php echo implode(', ', $size_names); ?>
										<?php else: ?>
											<span class="text-muted">No sizes specified</span>
										<?php endif; ?>
									</td>
								</tr>
								<tr>
									<td><strong>Colors:</strong></td>
									<td>
										<?php if(count($color_names) > 0): ?>
											<?php echo implode(', ', $color_names); ?>
										<?php else: ?>
											<span class="text-muted">No colors specified</span>
										<?php endif; ?>
									</td>
								</tr>
								<tr>
									<td><strong>Is Featured:</strong></td>
									<td>
										<?php if($p_is_featured == 1): ?>
											<span class="badge badge-success" style="background-color:green;">Yes</span>
										<?php else: ?>
											<span class="badge badge-success" style="background-color:red;">No</span>
										<?php endif; ?>
									</td>
								</tr>
								<tr>
									<td><strong>Is Active:</strong></td>
									<td>
										<?php if($p_is_active == 1): ?>
											<span class="badge badge-success" style="background-color:green;">Yes</span>
										<?php else: ?>
											<span class="badge badge-danger" style="background-color:red;">No</span>
										<?php endif; ?>
									</td>
								</tr>
								<tr>
									<td><strong>Total Views:</strong></td>
									<td><?php echo $p_total_view; ?></td>
								</tr>
								<tr>
									<td><strong>Seller:</strong></td>
									<td>
										<?php if($seller_id): ?>
											<b><?php echo htmlspecialchars($seller_name); ?></b><br>
											<small>ID: <?php echo $seller_id; ?></small>
										<?php else: ?>
											<span class="text-muted">No Seller</span>
										<?php endif; ?>
									</td>
								</tr>
							</table>
						</div>
					</div>
					
					<?php if($p_short_description): ?>
					<div class="row" style="margin-top: 20px;">
						<div class="col-md-12">
							<h3>Short Description</h3>
							<textarea id="view-editor1" class="form-control"><?php echo $p_short_description; ?></textarea>
						</div>
					</div>
					<?php endif; ?>
					
					<?php if($p_description): ?>
					<div class="row" style="margin-top: 20px;">
						<div class="col-md-12">
							<h3>Description</h3>
							<textarea id="view-editor2" class="form-control"><?php echo $p_description; ?></textarea>
						</div>
					</div>
					<?php endif; ?>
					
					<?php if($p_feature): ?>
					<div class="row" style="margin-top: 20px;">
						<div class="col-md-12">
							<h3>Features</h3>
							<textarea id="view-editor3" class="form-control"><?php echo $p_feature; ?></textarea>
						</div>
					</div>
					<?php endif; ?>
					
					<?php if($p_condition): ?>
					<div class="row" style="margin-top: 20px;">
						<div class="col-md-12">
							<h3>Conditions</h3>
							<textarea id="view-editor4" class="form-control"><?php echo $p_condition; ?></textarea>
						</div>
					</div>
					<?php endif; ?>
					
					<?php if($p_return_policy): ?>
					<div class="row" style="margin-top: 20px;">
						<div class="col-md-12">
							<h3>Return Policy</h3>
							<textarea id="view-editor5" class="form-control"><?php echo $p_return_policy; ?></textarea>
						</div>
					</div>
					<?php endif; ?>
					
					<div class="row" style="margin-top: 30px;">
						<div class="col-md-12 text-center">
							<a href="product.php" class="btn btn-primary">Back to Products</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php require_once('footer.php'); ?>

<script>
	$(document).ready(function() {
		<?php if($p_short_description): ?>
		$('#view-editor1').summernote({
			height: 300,
			toolbar: [
				['style', ['style']],
				['font', ['bold', 'italic', 'underline', 'clear']],
				['fontname', ['fontname']],
				['fontsize', ['fontsize']],
				['color', ['color']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'picture', 'video']],
				['view', ['fullscreen', 'codeview', 'help']]
			]
		});
		$('#view-editor1').summernote('disable');
		<?php endif; ?>
		
		<?php if($p_description): ?>
		$('#view-editor2').summernote({
			height: 300,
			toolbar: [
				['style', ['style']],
				['font', ['bold', 'italic', 'underline', 'clear']],
				['fontname', ['fontname']],
				['fontsize', ['fontsize']],
				['color', ['color']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'picture', 'video']],
				['view', ['fullscreen', 'codeview', 'help']]
			]
		});
		$('#view-editor2').summernote('disable');
		<?php endif; ?>
		
		<?php if($p_feature): ?>
		$('#view-editor3').summernote({
			height: 300,
			toolbar: [
				['style', ['style']],
				['font', ['bold', 'italic', 'underline', 'clear']],
				['fontname', ['fontname']],
				['fontsize', ['fontsize']],
				['color', ['color']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'picture', 'video']],
				['view', ['fullscreen', 'codeview', 'help']]
			]
		});
		$('#view-editor3').summernote('disable');
		<?php endif; ?>
		
		<?php if($p_condition): ?>
		$('#view-editor4').summernote({
			height: 300,
			toolbar: [
				['style', ['style']],
				['font', ['bold', 'italic', 'underline', 'clear']],
				['fontname', ['fontname']],
				['fontsize', ['fontsize']],
				['color', ['color']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'picture', 'video']],
				['view', ['fullscreen', 'codeview', 'help']]
			]
		});
		$('#view-editor4').summernote('disable');
		<?php endif; ?>
		
		<?php if($p_return_policy): ?>
		$('#view-editor5').summernote({
			height: 300,
			toolbar: [
				['style', ['style']],
				['font', ['bold', 'italic', 'underline', 'clear']],
				['fontname', ['fontname']],
				['fontsize', ['fontsize']],
				['color', ['color']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'picture', 'video']],
				['view', ['fullscreen', 'codeview', 'help']]
			]
		});
		$('#view-editor5').summernote('disable');
		<?php endif; ?>
	});
</script>

