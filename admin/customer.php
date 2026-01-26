<?php require_once('header.php'); ?>

<section class="content-header">
	<div class="content-header-left">
		<h1>View Customers</h1>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-body table-responsive">
					<table id="example1" class="table table-bordered table-hover table-striped">
						<thead>
							<tr>
								<th width="10">#</th>
								<th width="180">Name</th>
								<th width="150">Email Address</th>
								<th width="180">Country, City, State</th>
								<th>Status</th>
								<th width="100">Change Status</th>
								<th width="120">Details</th>
							</tr>
						</thead>
						<tbody>
							<?php
					$i=0;
					$statement = $pdo->prepare("SELECT * 
												FROM tbl_customer t1
												LEFT JOIN tbl_country t2
												ON t1.cust_country = t2.country_id
												");
					$statement->execute();
					$result = $statement->fetchAll(PDO::FETCH_ASSOC);							
					foreach ($result as $row) {
						$i++;
						?>
						<tr class="<?php if($row['cust_status']==1) {echo 'bg-g';}else {echo 'bg-r';} ?>">
							<td><?php echo $i; ?></td>
							<td><?php echo htmlspecialchars($row['cust_name']); ?></td>
							<td><?php echo htmlspecialchars($row['cust_email']); ?></td>
							<td>
								<?php echo htmlspecialchars($row['country_name'] ?? ''); ?><br>
								<?php echo htmlspecialchars($row['cust_city'] ?? ''); ?><br>
								<?php echo htmlspecialchars($row['cust_state'] ?? ''); ?>
							</td>
							<td><?php if($row['cust_status']==1) {echo 'Active';} else {echo 'Inactive';} ?></td>
							<td>
								<a href="customer-change-status.php?id=<?php echo $row['cust_id']; ?>" class="btn btn-success btn-xs">Change Status</a>
							</td>
							<td>
								<a href="customer-view.php?id=<?php echo $row['cust_id']; ?>" class="btn btn-info btn-xs"><i class="fa fa-eye"></i> View Details</a>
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


<?php require_once('footer.php'); ?>