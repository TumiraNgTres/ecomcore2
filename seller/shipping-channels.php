<?php require_once('header.php'); ?>

<?php
$seller_id = $_SESSION['seller']['seller_id'];

$error_message = '';
$success_message = '';

// Handle channel update
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_channels'])) {
    if(!$csrf->validate_token()) {
        $error_message = 'Invalid security token. Please try again.';
    } else {
        try {
            $pdo->beginTransaction();
            
            // Get all active channels
            $stmt = $pdo->prepare("SELECT channel_id FROM tbl_shipping_channels WHERE is_active = 1");
            $stmt->execute();
            $all_channels = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            foreach($all_channels as $channel_id) {
                $is_enabled = isset($_POST['channel_enabled'][$channel_id]) ? 1 : 0;
                $priority = isset($_POST['channel_priority'][$channel_id]) ? intval($_POST['channel_priority'][$channel_id]) : 0;
                
                // Check if record exists
                $stmt = $pdo->prepare("SELECT id FROM tbl_seller_shipping_channels WHERE seller_id = ? AND channel_id = ?");
                $stmt->execute([$seller_id, $channel_id]);
                $existing = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if($existing) {
                    $stmt = $pdo->prepare("UPDATE tbl_seller_shipping_channels SET is_enabled = ?, priority = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$is_enabled, $priority, $existing['id']]);
                } else {
                    $stmt = $pdo->prepare("INSERT INTO tbl_seller_shipping_channels (seller_id, channel_id, is_enabled, priority) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$seller_id, $channel_id, $is_enabled, $priority]);
                }
            }
            
            // Update default channel
            if(isset($_POST['default_channel'])) {
                $default_channel = intval($_POST['default_channel']) ?: null;
                
                $stmt = $pdo->prepare("SELECT setting_id FROM tbl_seller_shipping_settings WHERE seller_id = ?");
                $stmt->execute([$seller_id]);
                $settings = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if($settings) {
                    $stmt = $pdo->prepare("UPDATE tbl_seller_shipping_settings SET default_shipping_channel_id = ? WHERE seller_id = ?");
                    $stmt->execute([$default_channel, $seller_id]);
                } else {
                    $stmt = $pdo->prepare("INSERT INTO tbl_seller_shipping_settings (seller_id, default_shipping_channel_id) VALUES (?, ?)");
                    $stmt->execute([$seller_id, $default_channel]);
                }
            }
            
            $pdo->commit();
            $success_message = 'Shipping channels updated successfully!';
        } catch (Exception $e) {
            $pdo->rollBack();
            $error_message = 'Error updating channels: ' . $e->getMessage();
        }
    }
}

// Get all shipping channels with seller settings
$stmt = $pdo->prepare("SELECT sc.*, 
                              COALESCE(ssc.is_enabled, 1) as is_enabled, 
                              COALESCE(ssc.priority, 0) as priority,
                              COALESCE(ssc.custom_rate, NULL) as custom_rate
                       FROM tbl_shipping_channels sc 
                       LEFT JOIN tbl_seller_shipping_channels ssc ON sc.channel_id = ssc.channel_id AND ssc.seller_id = ?
                       WHERE sc.is_active = 1
                       ORDER BY COALESCE(ssc.priority, 999), sc.channel_name");
$stmt->execute([$seller_id]);
$channels = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get seller's default channel
$stmt = $pdo->prepare("SELECT default_shipping_channel_id FROM tbl_seller_shipping_settings WHERE seller_id = ?");
$stmt->execute([$seller_id]);
$settings = $stmt->fetch(PDO::FETCH_ASSOC);
$default_channel_id = $settings ? $settings['default_shipping_channel_id'] : null;
?>

<style>
.channel-card {
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 20px;
    transition: all 0.2s ease;
}
.channel-card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.channel-card.disabled {
    opacity: 0.6;
    background: #f9f9f9;
}
.channel-logo {
    width: 80px;
    height: 50px;
    background: #f5f5f5;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: #667eea;
    font-size: 12px;
    text-align: center;
}
.channel-info {
    flex: 1;
}
.channel-info h4 {
    margin: 0 0 5px 0;
    font-size: 16px;
}
.channel-info p {
    margin: 0;
    color: #666;
    font-size: 13px;
}
.channel-controls {
    display: flex;
    align-items: center;
    gap: 20px;
}
.priority-input {
    width: 70px;
}
.toggle-checkbox {
    width: 50px;
    height: 26px;
    cursor: pointer;
}
.info-banner {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 25px;
}
.info-banner h3 {
    margin: 0 0 10px 0;
}
.info-banner p {
    margin: 0;
    opacity: 0.9;
}
.default-badge {
    background: #5cb85c;
    color: #fff;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 11px;
    margin-left: 10px;
}
</style>

<section class="content-header">
    <div class="content-header-left">
        <h1>Shipping Channels</h1>
    </div>
    <div class="content-header-right">
        <a href="fulfillment-management.php" class="btn btn-success btn-sm"><i class="fa fa-arrow-left"></i> Back to Fulfillment</a>
        <a href="shipping-settings.php" class="btn btn-success btn-sm"><i class="fa fa-cog"></i> Shipping Settings</a>
    </div>
</section>

<section class="content">
    <?php if($error_message): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>
    <?php if($success_message): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
    <?php endif; ?>

    <!-- Info Banner -->
    <div class="info-banner">
        <h3><i class="fa fa-truck"></i> Understanding Shipping Channels</h3>
        <p>Shipping channels are the logistics providers you use to deliver orders to customers. 
           Enable the channels you work with and set your preferred priority. 
           Your default channel will be pre-selected when fulfilling orders.</p>
    </div>

    <form method="post" action="">
        <?php echo $csrf->get_token_field(); ?>
        
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Available Shipping Channels</h3>
                <div class="box-tools">
                    <span class="badge bg-green"><?php echo count($channels); ?> channels</span>
                </div>
            </div>
            <div class="box-body">
                <!-- Default Channel Selection -->
                <div class="form-group" style="margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 6px;">
                    <label for="default_channel"><strong>Default Shipping Channel:</strong></label>
                    <select name="default_channel" id="default_channel" class="form-control" style="width: 300px; display: inline-block; margin-left: 10px;">
                        <option value="">-- None --</option>
                        <?php foreach($channels as $channel): ?>
                            <option value="<?php echo $channel['channel_id']; ?>" 
                                    <?php echo ($default_channel_id == $channel['channel_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($channel['channel_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="form-help" style="margin-left: 10px; color: #888;">This will be pre-selected when shipping orders.</span>
                </div>

                <!-- Channel List -->
                <?php foreach($channels as $channel): ?>
                <div class="channel-card <?php echo !$channel['is_enabled'] ? 'disabled' : ''; ?>">
                    <div class="channel-logo">
                        <?php 
                        // Simple logo placeholder using abbreviations
                        $words = explode(' ', $channel['channel_name']);
                        $abbr = '';
                        foreach($words as $word) {
                            $abbr .= strtoupper(substr($word, 0, 1));
                        }
                        echo $abbr;
                        ?>
                    </div>
                    <div class="channel-info">
                        <h4>
                            <?php echo htmlspecialchars($channel['channel_name']); ?>
                            <?php if($default_channel_id == $channel['channel_id']): ?>
                                <span class="default-badge">DEFAULT</span>
                            <?php endif; ?>
                        </h4>
                        <p><?php echo htmlspecialchars($channel['channel_description'] ?? 'No description available'); ?></p>
                        <?php if($channel['channel_tracking_url']): ?>
                            <small class="text-muted"><i class="fa fa-link"></i> Tracking URL available</small>
                        <?php endif; ?>
                    </div>
                    <div class="channel-controls">
                        <div>
                            <label class="small text-muted">Priority</label>
                            <input type="number" name="channel_priority[<?php echo $channel['channel_id']; ?>]" 
                                   class="form-control priority-input" 
                                   value="<?php echo $channel['priority']; ?>" 
                                   min="0" max="99">
                        </div>
                        <div>
                            <label class="small text-muted">Enabled</label>
                            <div>
                                <input type="checkbox" name="channel_enabled[<?php echo $channel['channel_id']; ?>]" 
                                       class="toggle-checkbox" 
                                       value="1" 
                                       <?php echo $channel['is_enabled'] ? 'checked' : ''; ?>>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="box-footer">
                <button type="submit" name="update_channels" class="btn btn-primary">
                    <i class="fa fa-save"></i> Save Channel Settings
                </button>
            </div>
        </div>
    </form>

    <!-- Tips Section -->
    <div class="box box-info">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-lightbulb-o"></i> Tips for Choosing Shipping Channels</h3>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fa fa-clock-o text-info"></i> Delivery Speed</h5>
                    <p class="text-muted small">Choose faster couriers for Metro Manila and nearby areas. Consider offering express options for urgent orders.</p>
                </div>
                <div class="col-md-4">
                    <h5><i class="fa fa-money text-success"></i> Shipping Costs</h5>
                    <p class="text-muted small">Compare rates between couriers. Some offer better rates for bulk shipments or specific destinations.</p>
                </div>
                <div class="col-md-4">
                    <h5><i class="fa fa-map-marker text-warning"></i> Coverage Area</h5>
                    <p class="text-muted small">Ensure your selected couriers can deliver to your target markets, especially for provincial or island destinations.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Wait for jQuery to be available
(function checkJQuery() {
    if (typeof jQuery === 'undefined') {
        setTimeout(checkJQuery, 50);
        return;
    }
    
    $(document).ready(function() {
        // Toggle card appearance based on checkbox
        $('.toggle-checkbox').on('change', function() {
            $(this).closest('.channel-card').toggleClass('disabled', !this.checked);
        });
    });
})();
</script>

<?php require_once('footer.php'); ?>
