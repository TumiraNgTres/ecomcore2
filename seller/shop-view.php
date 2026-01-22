<?php require_once('header.php'); ?>

<?php
$seller_id = $_SESSION['seller']['seller_id'];

// Get shop information
$statement = $pdo->prepare("SELECT * FROM tbl_shop WHERE seller_id=?");
$statement->execute(array($seller_id));
$shop_exists = $statement->rowCount();

if($shop_exists == 0) {
    header('Location: shop.php');
    exit;
}

$shop_data = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach($shop_data as $row) {
    $shop_id = $row['shop_id'];
    $shop_name = $row['shop_name'];
    $shop_slug = $row['shop_slug'];
    $shop_description = $row['shop_description'];
    $shop_logo = $row['shop_logo'];
    $shop_banner = $row['shop_banner'];
    $shop_address = $row['shop_address'];
    $shop_city = $row['shop_city'];
    $shop_state = $row['shop_state'];
    $shop_zip = $row['shop_zip'];
    $shop_country = $row['shop_country'];
    $shop_phone = $row['shop_phone'];
    $shop_email = $row['shop_email'];
    $shop_website = $row['shop_website'];
    $shop_facebook = $row['shop_facebook'];
    $shop_twitter = $row['shop_twitter'];
    $shop_instagram = $row['shop_instagram'];
    $shop_youtube = $row['shop_youtube'];
    $shop_status = $row['shop_status'];
    $business_hours = $row['business_hours'];
    $return_policy = $row['return_policy'];
    $shipping_policy = $row['shipping_policy'];
    $meta_title = isset($row['meta_title']) ? $row['meta_title'] : '';
    $meta_description = isset($row['meta_description']) ? $row['meta_description'] : '';
    $meta_keywords = isset($row['meta_keywords']) ? $row['meta_keywords'] : '';
}

$business_hours_array = json_decode($business_hours, true);
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Shop Information</h1>
    </div>
    <div class="content-header-right">
        <a href="shop.php" class="btn btn-primary btn-sm">Edit Shop</a>
    </div>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            
            <!-- Shop Banner -->
            <?php if($shop_banner != '' && file_exists('../assets/uploads/'.$shop_banner)): ?>
            <div class="box">
                <div class="box-body" style="padding:0;">
                    <img src="../assets/uploads/<?php echo $shop_banner; ?>" alt="Shop Banner" style="width:100%;height:auto;">
                </div>
            </div>
            <?php endif; ?>

            <!-- Basic Info -->
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Basic Information</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <?php if($shop_logo != '' && file_exists('../assets/uploads/'.$shop_logo)): ?>
                                <img src="../assets/uploads/<?php echo $shop_logo; ?>" alt="Shop Logo" style="width:150px;height:150px;object-fit:cover;border-radius:5px;">
                            <?php else: ?>
                                <div style="width:150px;height:150px;background:#ddd;border-radius:5px;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                    <i class="fa fa-store" style="font-size:50px;color:#999;"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-9">
                            <h2><?php echo $shop_name; ?> 
                                <?php if($shop_status == 1): ?>
                                    <span class="label label-success">Open</span>
                                <?php else: ?>
                                    <span class="label label-danger">Closed</span>
                                <?php endif; ?>
                            </h2>
                            <p><strong>Shop URL:</strong> <?php echo BASE_URL; ?>shop/<?php echo $shop_slug; ?></p>
                            <?php if($shop_description): ?>
                            <p><?php echo nl2br($shop_description); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Contact Information</h3>
                </div>
                <div class="box-body">
                    <table class="table table-bordered">
                        <tr>
                            <td width="200"><strong>Address</strong></td>
                            <td>
                                <?php 
                                echo $shop_address;
                                if($shop_city) echo ', ' . $shop_city;
                                if($shop_state) echo ', ' . $shop_state;
                                if($shop_zip) echo ' ' . $shop_zip;
                                if($shop_country) echo '<br>' . $shop_country;
                                ?>
                            </td>
                        </tr>
                        <?php if($shop_phone): ?>
                        <tr>
                            <td><strong>Phone</strong></td>
                            <td><?php echo $shop_phone; ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if($shop_email): ?>
                        <tr>
                            <td><strong>Email</strong></td>
                            <td><?php echo $shop_email; ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if($shop_website): ?>
                        <tr>
                            <td><strong>Website</strong></td>
                            <td><a href="<?php echo $shop_website; ?>" target="_blank"><?php echo $shop_website; ?></a></td>
                        </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>

            <!-- Social Media -->
            <?php if($shop_facebook || $shop_twitter || $shop_instagram || $shop_youtube): ?>
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title">Social Media</h3>
                </div>
                <div class="box-body">
                    <?php if($shop_facebook): ?>
                    <p><i class="fa fa-facebook"></i> <a href="<?php echo $shop_facebook; ?>" target="_blank">Facebook</a></p>
                    <?php endif; ?>
                    <?php if($shop_twitter): ?>
                    <p><i class="fa fa-twitter"></i> <a href="<?php echo $shop_twitter; ?>" target="_blank">Twitter</a></p>
                    <?php endif; ?>
                    <?php if($shop_instagram): ?>
                    <p><i class="fa fa-instagram"></i> <a href="<?php echo $shop_instagram; ?>" target="_blank">Instagram</a></p>
                    <?php endif; ?>
                    <?php if($shop_youtube): ?>
                    <p><i class="fa fa-youtube"></i> <a href="<?php echo $shop_youtube; ?>" target="_blank">YouTube</a></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Business Hours -->
            <div class="box box-warning">
                <div class="box-header with-border">
                    <h3 class="box-title">Business Hours</h3>
                </div>
                <div class="box-body">
                    <table class="table table-striped">
                        <?php
                        $days = array(
                            'monday' => 'Monday',
                            'tuesday' => 'Tuesday',
                            'wednesday' => 'Wednesday',
                            'thursday' => 'Thursday',
                            'friday' => 'Friday',
                            'saturday' => 'Saturday',
                            'sunday' => 'Sunday'
                        );
                        foreach($days as $day_key => $day_name):
                            $day_data = $business_hours_array[$day_key];
                        ?>
                        <tr>
                            <td width="150"><strong><?php echo $day_name; ?></strong></td>
                            <td>
                                <?php if($day_data['is_open']): ?>
                                    <?php echo date('g:i A', strtotime($day_data['open'])); ?> - <?php echo date('g:i A', strtotime($day_data['close'])); ?>
                                <?php else: ?>
                                    <span class="text-muted">Closed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>

            <!-- Policies -->
            <?php if($return_policy || $shipping_policy): ?>
            <div class="box box-danger">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-file-text-o"></i> Shop Policies</h3>
                </div>
                <div class="box-body">
                    <?php if($return_policy): ?>
                    <h4><i class="fa fa-undo"></i> Return Policy</h4>
                    <div style="padding: 10px; background: #f9f9f9; border-radius: 5px; margin-bottom: 15px;"><?php echo $return_policy; ?></div>
                    <?php endif; ?>
                    
                    <?php if($shipping_policy): ?>
                    <h4><i class="fa fa-truck"></i> Shipping Policy</h4>
                    <div style="padding: 10px; background: #f9f9f9; border-radius: 5px;"><?php echo $shipping_policy; ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- SEO Settings -->
            <?php if($meta_title || $meta_description || $meta_keywords): ?>
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-search"></i> SEO Settings</h3>
                </div>
                <div class="box-body">
                    <table class="table table-bordered">
                        <?php if($meta_title): ?>
                        <tr>
                            <td width="200"><strong>Meta Title</strong></td>
                            <td><?php echo htmlspecialchars($meta_title); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if($meta_description): ?>
                        <tr>
                            <td><strong>Meta Description</strong></td>
                            <td><?php echo htmlspecialchars($meta_description); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if($meta_keywords): ?>
                        <tr>
                            <td><strong>Meta Keywords</strong></td>
                            <td><?php echo htmlspecialchars($meta_keywords); ?></td>
                        </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</section>

<?php require_once('footer.php'); ?>

