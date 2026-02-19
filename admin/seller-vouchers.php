<?php require_once('header.php'); ?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Seller Vouchers</h1>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<!-- Filter by Seller -->
			<div class="box box-default collapsed-box">
				<div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-filter"></i> Filter by Seller</h3>
					<div class="box-tools pull-right">
						<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
					</div>
				</div>
				<div class="box-body">
					<form action="" method="get" class="form-inline">
						<div class="form-group">
							<label>Seller:</label>
							<select name="seller_id" class="form-control select2" style="width: 300px;">
								<option value="">All Sellers</option>
								<?php
								$stmt = $pdo->prepare("SELECT s.seller_id, s.seller_name, sh.shop_name 
								                       FROM tbl_seller s 
								                       LEFT JOIN tbl_shop sh ON s.seller_id = sh.seller_id
								                       ORDER BY s.seller_name ASC");
								$stmt->execute();
								$sellers = $stmt->fetchAll(PDO::FETCH_ASSOC);
								foreach($sellers as $seller):
									$display_name = $seller['shop_name'] ? $seller['shop_name'] . ' (' . $seller['seller_name'] . ')' : $seller['seller_name'];
								?>
								<option value="<?php echo $seller['seller_id']; ?>" 
								        <?php echo (isset($_GET['seller_id']) && $_GET['seller_id'] == $seller['seller_id']) ? 'selected' : ''; ?>>
									<?php echo htmlspecialchars($display_name); ?>
								</option>
								<?php endforeach; ?>
							</select>
						</div>
						<button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Filter</button>
						<a href="seller-vouchers.php" class="btn btn-default">Clear</a>
					</form>
				</div>
			</div>
			
			<div class="box box-info">
				<div class="box-header">
					<h3 class="box-title"><i class="fa fa-ticket"></i> All Vouchers</h3>
				</div>
				<div class="box-body table-responsive">
					<table id="example1" class="table table-bordered table-hover table-striped">
					<thead class="thead-dark">
						<tr>
							<th width="10">#</th>
							<th>Seller / Shop</th>
							<th>Code</th>
							<th>Name</th>
							<th>Discount</th>
							<th>Min Purchase</th>
							<th>Usage</th>
							<th>Valid Period</th>
							<th>Status</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$i = 0;
						$where_clause = "";
						$params = [];
						
						if(isset($_GET['seller_id']) && !empty($_GET['seller_id'])) {
							$where_clause = "WHERE v.seller_id = ?";
							$params[] = intval($_GET['seller_id']);
						}
						
						$sql = "SELECT v.*, s.seller_name, sh.shop_name 
						        FROM tbl_vouchers v 
						        LEFT JOIN tbl_seller s ON v.seller_id = s.seller_id
						        LEFT JOIN tbl_shop sh ON v.seller_id = sh.seller_id
						        $where_clause
						        ORDER BY v.created_at DESC";
						$stmt = $pdo->prepare($sql);
						$stmt->execute($params);
						$vouchers = $stmt->fetchAll(PDO::FETCH_ASSOC);
						
						foreach ($vouchers as $row) {
							$i++;
							$now = date('Y-m-d H:i:s');
							$is_expired = ($row['end_date'] < $now);
							$is_upcoming = ($row['start_date'] > $now);
							?>
							<tr>
								<td><?php echo $i; ?></td>
								<td>
									<?php if($row['shop_name']): ?>
										<strong><?php echo htmlspecialchars($row['shop_name']); ?></strong><br>
										<small class="text-muted"><?php echo htmlspecialchars($row['seller_name']); ?></small>
									<?php else: ?>
										<?php echo htmlspecialchars($row['seller_name']); ?>
									<?php endif; ?>
								</td>
								<td>
									<code style="font-size: 13px; background: #f0f0f0; padding: 3px 8px; border-radius: 3px;">
										<?php echo htmlspecialchars($row['voucher_code']); ?>
									</code>
								</td>
								<td><?php echo htmlspecialchars($row['voucher_name']); ?></td>
								<td>
									<?php if($row['discount_type'] == 'percentage'): ?>
										<span class="label label-info"><?php echo number_format($row['discount_value'], 0); ?>% OFF</span>
										<?php if($row['max_discount']): ?>
											<br><small class="text-muted">Max: ₱<?php echo number_format($row['max_discount'], 2); ?></small>
										<?php endif; ?>
									<?php else: ?>
										<span class="label label-success">₱<?php echo number_format($row['discount_value'], 2); ?> OFF</span>
									<?php endif; ?>
								</td>
								<td>
									<?php if($row['min_purchase'] > 0): ?>
										₱<?php echo number_format($row['min_purchase'], 2); ?>
									<?php else: ?>
										<span class="text-muted">No minimum</span>
									<?php endif; ?>
								</td>
								<td>
									<span class="badge" style="background: <?php echo ($row['usage_limit'] && $row['used_count'] >= $row['usage_limit']) ? '#e74c3c' : '#3498db'; ?>">
										<?php echo $row['used_count']; ?> / <?php echo $row['usage_limit'] ? $row['usage_limit'] : '∞'; ?>
									</span>
								</td>
								<td>
									<small>
										<?php echo date('M d, Y', strtotime($row['start_date'])); ?><br>
										to <?php echo date('M d, Y', strtotime($row['end_date'])); ?>
									</small>
								</td>
								<td>
									<?php if(!$row['is_active']): ?>
										<span class="label label-default"><i class="fa fa-pause"></i> Inactive</span>
									<?php elseif($is_expired): ?>
										<span class="label label-danger"><i class="fa fa-clock-o"></i> Expired</span>
									<?php elseif($is_upcoming): ?>
										<span class="label label-warning"><i class="fa fa-calendar"></i> Upcoming</span>
									<?php elseif($row['usage_limit'] && $row['used_count'] >= $row['usage_limit']): ?>
										<span class="label label-default"><i class="fa fa-ban"></i> Limit Reached</span>
									<?php else: ?>
										<span class="label label-success"><i class="fa fa-check"></i> Active</span>
									<?php endif; ?>
								</td>
							</tr>
							<?php
						}
						?>
						
							
					</tbody>
					</table>
				</div>
			</div>
			
			<!-- Statistics -->
			<div class="row">
				<?php
				// Get voucher statistics
				$stats_stmt = $pdo->prepare("SELECT 
				    COUNT(*) as total_vouchers,
				    SUM(CASE WHEN is_active = 1 AND end_date >= NOW() AND start_date <= NOW() THEN 1 ELSE 0 END) as active_vouchers,
				    SUM(used_count) as total_uses
				FROM tbl_vouchers");
				$stats_stmt->execute();
				$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);
				
				$claimed_stmt = $pdo->prepare("SELECT COUNT(*) as total_claims FROM tbl_customer_vouchers");
				$claimed_stmt->execute();
				$claims = $claimed_stmt->fetch(PDO::FETCH_ASSOC);
				?>
				<div class="col-md-3">
					<div class="info-box bg-aqua">
						<span class="info-box-icon"><i class="fa fa-ticket"></i></span>
						<div class="info-box-content">
							<span class="info-box-text">Total Vouchers</span>
							<span class="info-box-number"><?php echo $stats['total_vouchers'] ?? 0; ?></span>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="info-box bg-green">
						<span class="info-box-icon"><i class="fa fa-check"></i></span>
						<div class="info-box-content">
							<span class="info-box-text">Active Vouchers</span>
							<span class="info-box-number"><?php echo $stats['active_vouchers'] ?? 0; ?></span>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="info-box bg-yellow">
						<span class="info-box-icon"><i class="fa fa-hand-pointer-o"></i></span>
						<div class="info-box-content">
							<span class="info-box-text">Total Claims</span>
							<span class="info-box-number"><?php echo $claims['total_claims'] ?? 0; ?></span>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="info-box bg-red">
						<span class="info-box-icon"><i class="fa fa-shopping-cart"></i></span>
						<div class="info-box-content">
							<span class="info-box-text">Total Uses</span>
							<span class="info-box-number"><?php echo $stats['total_uses'] ?? 0; ?></span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php require_once('footer.php'); ?>
