<?php require_once('header.php'); ?>

<?php
// Fetch all terms versions
$statement = $pdo->prepare("SELECT * FROM tbl_seller_terms ORDER BY terms_id DESC");
$statement->execute();
$terms_list = $statement->fetchAll(PDO::FETCH_ASSOC);

$success_message = '';
$error_message = '';

if(isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

if(isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Seller Terms & Conditions Management</h1>
    </div>
    <div class="content-header-right">
        <a href="seller-terms-edit.php?action=create" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Create New Version</a>
    </div>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            
            <?php if($error_message): ?>
            <div class="callout callout-danger">
                <p><?php echo $error_message; ?></p>
            </div>
            <?php endif; ?>

            <?php if($success_message): ?>
            <div class="callout callout-success">
                <p><?php echo $success_message; ?></p>
            </div>
            <?php endif; ?>

            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Terms Versions</h3>
                    <div class="box-tools pull-right">
                        <span class="label label-info">Total: <?php echo count($terms_list); ?> version(s)</span>
                    </div>
                </div>
                <div class="box-body">
                    <?php if(count($terms_list) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th width="10%">Version</th>
                                    <th width="25%">Title</th>
                                    <th width="15%">Status</th>
                                    <th width="15%">Created At</th>
                                    <th width="15%">Published At</th>
                                    <th width="20%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($terms_list as $term): ?>
                                <tr>
                                    <td><strong>v<?php echo htmlspecialchars($term['version_number']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($term['title']); ?></td>
                                    <td>
                                        <?php if($term['is_published'] == 1): ?>
                                            <span class="label label-success"><i class="fa fa-check-circle"></i> Published</span>
                                        <?php else: ?>
                                            <span class="label label-warning"><i class="fa fa-clock-o"></i> Draft</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($term['created_at'])); ?></td>
                                    <td>
                                        <?php 
                                        if($term['published_at']) {
                                            echo date('M d, Y', strtotime($term['published_at']));
                                        } else {
                                            echo '<em class="text-muted">Not published</em>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="#" class="btn btn-info btn-xs" data-toggle="modal" data-target="#previewModal<?php echo $term['terms_id']; ?>">
                                                <i class="fa fa-eye"></i> Preview
                                            </a>
                                            
                                            <?php if($term['is_published'] == 0): ?>
                                                <a href="seller-terms-edit.php?id=<?php echo $term['terms_id']; ?>" class="btn btn-warning btn-xs">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                <a href="seller-terms-publish.php?id=<?php echo $term['terms_id']; ?>" class="btn btn-success btn-xs" onclick="return confirm('Publish this version? This will unpublish any currently published version.');">
                                                    <i class="fa fa-upload"></i> Publish
                                                </a>
                                                <a href="seller-terms-delete.php?id=<?php echo $term['terms_id']; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete this draft version?');">
                                                    <i class="fa fa-trash"></i> Delete
                                                </a>
                                            <?php else: ?>
                                                <a href="seller-terms-unpublish.php?id=<?php echo $term['terms_id']; ?>" class="btn btn-default btn-xs" onclick="return confirm('Unpublish this version? Sellers will not be able to see terms until another version is published.');">
                                                    <i class="fa fa-ban"></i> Unpublish
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Preview Modal -->
                                <div class="modal fade" id="previewModal<?php echo $term['terms_id']; ?>" tabindex="-1" role="dialog">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                <h4 class="modal-title"><?php echo htmlspecialchars($term['title']); ?> - Version <?php echo htmlspecialchars($term['version_number']); ?></h4>
                                            </div>
                                            <div class="modal-body" style="max-height: 500px; overflow-y: auto;">
                                                <?php echo $term['content']; ?>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> No terms versions found. Create a new version to get started.
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="box box-warning">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-info-circle"></i> Information</h3>
                </div>
                <div class="box-body">
                    <h4>About Seller Terms & Conditions</h4>
                    <ul>
                        <li><strong>Version Control:</strong> Each version is tracked separately with a unique version number.</li>
                        <li><strong>Published Status:</strong> Only ONE version can be published at a time. This is the version that sellers will see during registration.</li>
                        <li><strong>Editing:</strong> You can only edit DRAFT versions. Published versions cannot be edited.</li>
                        <li><strong>Creating New Version:</strong> When you want to update terms, create a new version with a higher version number (e.g., 1.1, 2.0).</li>
                        <li><strong>Seller Acceptance Tracking:</strong> The system tracks which version each seller accepted during registration.</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once('footer.php'); ?>
