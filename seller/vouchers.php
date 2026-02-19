<?php require_once('header.php'); ?>

<section class="content-header">
	<div class="content-header-left">
		<h1>My Vouchers</h1>
	</div>
	<div class="content-header-right">
		<a href="voucher-add.php" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Create Voucher</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<?php if(isset($_SESSION['voucher_success'])): ?>
				<div class="alert alert-success alert-dismissible">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					<?php echo $_SESSION['voucher_success']; unset($_SESSION['voucher_success']); ?>
				</div>
			<?php endif; ?>
			
			<?php if(isset($_SESSION['voucher_error'])): ?>
				<div class="alert alert-danger alert-dismissible">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					<?php echo $_SESSION['voucher_error']; unset($_SESSION['voucher_error']); ?>
				</div>
			<?php endif; ?>
			
			<div class="box box-info">
				<div class="box-body table-responsive">
					<table id="example1" class="table table-bordered table-hover table-striped">
					<thead class="thead-dark">
						<tr>
							<th width="10">#</th>
							<th>Code</th>
							<th>Name</th>
							<th>Discount</th>
							<th>Min Purchase</th>
							<th>Usage</th>
							<th>Valid Period</th>
							<th>Status</th>
							<th width="100">Action</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$seller_id = $_SESSION['seller']['seller_id'];
						$i = 0;
						$statement = $pdo->prepare("SELECT * FROM tbl_vouchers WHERE seller_id = ? ORDER BY created_at DESC");
						$statement->execute(array($seller_id));
						$result = $statement->fetchAll(PDO::FETCH_ASSOC);
						foreach ($result as $row) {
							$i++;
							$now = date('Y-m-d H:i:s');
							$is_expired = ($row['end_date'] < $now);
							$is_upcoming = ($row['start_date'] > $now);
							?>
							<tr>
								<td><?php echo $i; ?></td>
								<td>
									<code style="font-size: 14px; background: #f0f0f0; padding: 3px 8px; border-radius: 3px;">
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
								<td>								
									<a href="voucher-edit.php?id=<?php echo $row['voucher_id']; ?>" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i> Edit</a>
									<a href="#" class="btn btn-danger btn-xs" data-href="voucher-delete.php?id=<?php echo $row['voucher_id']; ?>" data-toggle="modal" data-target="#confirm-delete"><i class="fa fa-trash"></i></a>
								</td>
							</tr>
							<?php
						}
						?>							
					</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Voucher Tips -->
<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="callout callout-info">
				<h4><i class="fa fa-lightbulb-o"></i> Voucher Tips</h4>
				<ul style="margin-top: 10px;">
					<li><strong>Percentage Vouchers:</strong> Set a max discount cap to protect your margins on high-value orders.</li>
					<li><strong>Usage Limits:</strong> Control how many times a voucher can be used in total, or per customer.</li>
					<li><strong>Product-Specific:</strong> Create targeted vouchers that only apply to certain products.</li>
					<li><strong>Customers must claim:</strong> Shoppers need to claim your voucher on your product or shop page before they can use it at checkout.</li>
				</ul>
			</div>
		</div>
	</div>
</section>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this voucher?</p>
                <p class="text-muted"><small>This action cannot be undone. Customers who have claimed this voucher will no longer be able to use it.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a class="btn btn-danger btn-ok">Delete</a>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
