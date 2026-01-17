<?php require_once('header.php'); ?>

<?php
$seller_id = $_SESSION['seller']['seller_id'];

// Add social media metric (with CSRF and validation)
if (isset($_POST['form_add'])) {
    if (!$csrf->validate_token()) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        $validator = validate($_POST);
        $validator->required(array(
            'platform' => 'Platform',
            'date' => 'Date'
        ));
        $validator->date(array('date' => 'Date'));
        $validator->inArray('platform', getAllowedSocialPlatforms(), 'Platform');
        
        if ($validator->passes()) {
            try {
                $statement = $pdo->prepare("
                    INSERT INTO tbl_social_media_metrics 
                    (seller_id, platform, followers, engagement, reach, impressions, clicks, date, source)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'manual')
                ");
                $statement->execute(array(
                    $seller_id,
                    $_POST['platform'],
                    isset($_POST['followers']) ? intval($_POST['followers']) : 0,
                    isset($_POST['engagement']) ? intval($_POST['engagement']) : 0,
                    isset($_POST['reach']) ? intval($_POST['reach']) : 0,
                    isset($_POST['impressions']) ? intval($_POST['impressions']) : 0,
                    isset($_POST['clicks']) ? intval($_POST['clicks']) : 0,
                    $_POST['date']
                ));
                
                $success_message = 'Social media metric added successfully!';
            } catch (Exception $e) {
                error_log('Social media metric error: ' . $e->getMessage());
                $error_message = 'An error occurred. Please try again.';
            }
        } else {
            $error_message = $validator->getErrorsHtml();
        }
    }
}

// Delete metric (with nonce verification)
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $metric_id = intval($_GET['id']);
    if (!$csrf->verify_nonce_request('delete', $metric_id)) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        $statement = $pdo->prepare("DELETE FROM tbl_social_media_metrics WHERE metric_id = ? AND seller_id = ?");
        $statement->execute(array($metric_id, $seller_id));
        header('location: dashboard-social-media.php');
        exit;
    }
}

// Get platform filter
$platform_filter = isset($_GET['platform']) ? $_GET['platform'] : 'all';
$where_clause = "WHERE seller_id = ?";
$params = array($seller_id);

if ($platform_filter != 'all') {
    $where_clause .= " AND platform = ?";
    $params[] = $platform_filter;
}

// Get all social media metrics
$statement = $pdo->prepare("
    SELECT * FROM tbl_social_media_metrics 
    " . $where_clause . "
    ORDER BY date DESC, created_at DESC
");
$statement->execute($params);
$metrics = $statement->fetchAll(PDO::FETCH_ASSOC);

// Get unique platforms for filter
$statement = $pdo->prepare("SELECT DISTINCT platform FROM tbl_social_media_metrics WHERE seller_id = ?");
$statement->execute(array($seller_id));
$platforms = $statement->fetchAll(PDO::FETCH_COLUMN);

// Get allowed platforms from constants
$allowed_platforms = getAllowedSocialPlatforms();
?>

<section class="content-header">
    <h1>Social Media Metrics</h1>
</section>

<section class="content">
    <?php if($error_message != ''): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <?php if($success_message != ''): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Add Social Media Metric</h3>
                </div>
                <div class="box-body">
                    <form action="" method="POST">
                        <?php echo $csrf->get_token_field(); ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Platform *</label>
                                    <select name="platform" class="form-control" required>
                                        <option value="">Select Platform</option>
                                        <?php foreach ($allowed_platforms as $platform): ?>
                                            <option value="<?php echo htmlspecialchars($platform); ?>"><?php echo htmlspecialchars($platform); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Date *</label>
                                    <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Followers</label>
                                    <input type="number" name="followers" class="form-control" value="0" min="0">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Engagement</label>
                                    <input type="number" name="engagement" class="form-control" value="0" min="0">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Reach</label>
                                    <input type="number" name="reach" class="form-control" value="0" min="0">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Impressions</label>
                                    <input type="number" name="impressions" class="form-control" value="0" min="0">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Clicks</label>
                                    <input type="number" name="clicks" class="form-control" value="0" min="0">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" name="form_add" class="btn btn-primary">Add Metric</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Social Media Metrics</h3>
                    <div class="box-tools pull-right">
                        <div class="btn-group">
                            <a href="?platform=all" class="btn btn-sm btn-default <?php echo $platform_filter == 'all' ? 'active' : ''; ?>">All</a>
                            <?php foreach ($platforms as $platform): ?>
                                <a href="?platform=<?php echo urlencode($platform); ?>" class="btn btn-sm btn-default <?php echo $platform_filter == $platform ? 'active' : ''; ?>"><?php echo htmlspecialchars($platform); ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="box-body table-responsive">
                    <?php if (count($metrics) > 0): ?>
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Platform</th>
                                    <th>Followers</th>
                                    <th>Engagement</th>
                                    <th>Reach</th>
                                    <th>Impressions</th>
                                    <th>Clicks</th>
                                    <th>Source</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($metrics as $metric): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($metric['date'])); ?></td>
                                        <td><?php echo htmlspecialchars($metric['platform']); ?></td>
                                        <td><?php echo number_format($metric['followers']); ?></td>
                                        <td><?php echo number_format($metric['engagement']); ?></td>
                                        <td><?php echo number_format($metric['reach']); ?></td>
                                        <td><?php echo number_format($metric['impressions']); ?></td>
                                        <td><?php echo number_format($metric['clicks']); ?></td>
                                        <td>
                                            <span class="label label-<?php echo $metric['source'] == 'api' ? 'success' : 'info'; ?>">
                                                <?php echo ucfirst(htmlspecialchars($metric['source'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="<?php echo $csrf->nonce_url('?delete=1&id=' . $metric['metric_id'], 'delete', $metric['metric_id']); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Are you sure you want to delete this entry?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-center text-muted">No social media metrics found. Add one above to track your social media performance.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once('footer.php'); ?>
