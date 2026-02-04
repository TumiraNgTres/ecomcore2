<?php require_once('header.php'); ?>
<?php require_once(__DIR__ . '/../inc/CoreBridgeConfig.php'); ?>
<?php require_once(__DIR__ . '/../inc/CoreSyncManager.php'); ?>

<?php
// Get filter from URL
$filter = $_GET['filter'] ?? 'all';

// Get synced customers from Core 1
$core1Customers = [];
try {
    $core1Customers = CoreSyncManager::getSyncedCustomers($pdo, 'core1');
    $lastSync = CoreSyncManager::getLastSyncTime($pdo, 'customers', 'core1');
} catch (Exception $e) {
    $lastSync = null;
}

// Get Core 2 (local) customers
$statement = $pdo->prepare("SELECT * 
                            FROM tbl_customer t1
                            LEFT JOIN tbl_country t2
                            ON t1.cust_country = t2.country_id");
$statement->execute();
$core2Customers = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>View Customers <small>Unified View</small></h1>
    </div>
    <div class="content-header-right" style="float: right; margin-top: 5px;">
        <button class="btn btn-success btn-sm" onclick="syncCustomers()" id="syncBtn">
            <i class="fa fa-refresh"></i> Sync from Core 1
        </button>
        <?php if ($lastSync): ?>
            <small class="text-muted" id="lastSync">Last sync: <?php echo $lastSync; ?></small>
        <?php endif; ?>
    </div>
</section>

<section class="content">
    <!-- Filter Tabs -->
    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-tabs" style="margin-bottom: 15px;">
                <li class="<?php echo $filter == 'all' ? 'active' : ''; ?>">
                    <a href="?filter=all">
                        <i class="fa fa-globe"></i> All Customers 
                        <span class="badge"><?php echo count($core2Customers) + count($core1Customers); ?></span>
                    </a>
                </li>
                <li class="<?php echo $filter == 'core2' ? 'active' : ''; ?>">
                    <a href="?filter=core2">
                        <i class="fa fa-database"></i> Core 2 (Local) 
                        <span class="badge"><?php echo count($core2Customers); ?></span>
                    </a>
                </li>
                <li class="<?php echo $filter == 'core1' ? 'active' : ''; ?>">
                    <a href="?filter=core1">
                        <i class="fa fa-cloud"></i> Core 1 (Synced) 
                        <span class="badge"><?php echo count($core1Customers); ?></span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-body table-responsive">
                    <table id="example1" class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th width="10">#</th>
                                <th width="60">Source</th>
                                <th width="180">Name</th>
                                <th width="150">Email Address</th>
                                <th width="120">Phone</th>
                                <th>Status</th>
                                <th width="150">Joined</th>
                                <th width="100">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 0;
                            
                            // Show Core 2 customers (if filter allows)
                            if ($filter == 'all' || $filter == 'core2'):
                                foreach ($core2Customers as $row) {
                                    $i++;
                                    ?>
                                    <tr class="<?php if($row['cust_status']==1) {echo 'bg-g';}else {echo 'bg-r';} ?>">
                                        <td><?php echo $i; ?></td>
                                        <td><span class="label label-primary"><i class="fa fa-database"></i> Core 2</span></td>
                                        <td><?php echo htmlspecialchars($row['cust_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['cust_email']); ?></td>
                                        <td><?php echo htmlspecialchars($row['cust_phone'] ?? '-'); ?></td>
                                        <td><?php if($row['cust_status']==1) {echo '<span class="label label-success">Active</span>';} else {echo '<span class="label label-danger">Inactive</span>';} ?></td>
                                        <td><?php echo $row['cust_datetime'] ?? '-'; ?></td>
                                        <td>
                                            <a href="customer-view.php?id=<?php echo $row['cust_id']; ?>" class="btn btn-info btn-xs"><i class="fa fa-eye"></i> View</a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            endif;
                            
                            // Show Core 1 customers (if filter allows)
                            if ($filter == 'all' || $filter == 'core1'):
                                foreach ($core1Customers as $row) {
                                    $i++;
                                    ?>
                                    <tr class="info">
                                        <td><?php echo $i; ?></td>
                                        <td><span class="label label-success"><i class="fa fa-cloud"></i> Core 1</span></td>
                                        <td><?php echo htmlspecialchars($row['cust_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['cust_email']); ?></td>
                                        <td><?php echo htmlspecialchars($row['cust_phone'] ?? '-'); ?></td>
                                        <td>
                                            <?php if($row['cust_status'] == 'active' || $row['cust_status'] == 1): ?>
                                                <span class="label label-success">Active</span>
                                            <?php else: ?>
                                                <span class="label label-danger">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $row['cust_datetime'] ?? '-'; ?></td>
                                        <td>
                                            <span class="label label-default">Read-only</span>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            endif;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function syncCustomers() {
    const btn = document.getElementById('syncBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Syncing...';
    
    fetch('sync-ajax.php?action=sync&type=customers')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Sync complete! ' + (data.data.synced || 0) + ' customers synced.');
                location.reload();
            } else {
                alert('Sync failed: ' + (data.error || 'Unknown error'));
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-refresh"></i> Sync from Core 1';
            }
        })
        .catch(error => {
            alert('Sync error: ' + error.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-refresh"></i> Sync from Core 1';
        });
}
</script>

<?php require_once('footer.php'); ?>