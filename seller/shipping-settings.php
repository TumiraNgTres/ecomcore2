<?php require_once('header.php'); ?>

<?php
$seller_id = $_SESSION['seller']['seller_id'];

$error_message = '';
$success_message = '';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    if(!$csrf->validate_token()) {
        $error_message = 'Invalid security token. Please try again.';
    } else {
        try {
            // Validate inputs
            $days_to_ship = max(1, min(14, intval($_POST['days_to_ship'])));
            $extended_dts_enabled = isset($_POST['extended_dts_enabled']) ? 1 : 0;
            $extended_dts_days = max(1, min(30, intval($_POST['extended_dts_days'])));
            $auto_cancel_enabled = isset($_POST['auto_cancel_enabled']) ? 1 : 0;
            $auto_cancel_days = max(1, min(14, intval($_POST['auto_cancel_days'])));
            $grace_period_hours = max(0, min(72, intval($_POST['grace_period_hours'])));
            $edt_metro_manila = max(1, min(14, intval($_POST['edt_metro_manila'])));
            $edt_luzon = max(1, min(14, intval($_POST['edt_luzon'])));
            $edt_visayas = max(1, min(21, intval($_POST['edt_visayas'])));
            $edt_mindanao = max(1, min(21, intval($_POST['edt_mindanao'])));
            
            // Check if settings exist
            $stmt = $pdo->prepare("SELECT setting_id FROM tbl_seller_shipping_settings WHERE seller_id = ?");
            $stmt->execute([$seller_id]);
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($existing) {
                // Update existing settings
                $stmt = $pdo->prepare("UPDATE tbl_seller_shipping_settings SET 
                    days_to_ship = ?, extended_dts_enabled = ?, extended_dts_days = ?,
                    auto_cancel_enabled = ?, auto_cancel_days = ?, grace_period_hours = ?,
                    edt_metro_manila = ?, edt_luzon = ?, edt_visayas = ?, edt_mindanao = ?,
                    updated_at = NOW()
                    WHERE seller_id = ?");
                $stmt->execute([
                    $days_to_ship, $extended_dts_enabled, $extended_dts_days,
                    $auto_cancel_enabled, $auto_cancel_days, $grace_period_hours,
                    $edt_metro_manila, $edt_luzon, $edt_visayas, $edt_mindanao,
                    $seller_id
                ]);
            } else {
                // Insert new settings
                $stmt = $pdo->prepare("INSERT INTO tbl_seller_shipping_settings 
                    (seller_id, days_to_ship, extended_dts_enabled, extended_dts_days,
                     auto_cancel_enabled, auto_cancel_days, grace_period_hours,
                     edt_metro_manila, edt_luzon, edt_visayas, edt_mindanao)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $seller_id, $days_to_ship, $extended_dts_enabled, $extended_dts_days,
                    $auto_cancel_enabled, $auto_cancel_days, $grace_period_hours,
                    $edt_metro_manila, $edt_luzon, $edt_visayas, $edt_mindanao
                ]);
            }
            
            $success_message = 'Shipping settings saved successfully!';
        } catch (Exception $e) {
            $error_message = 'Error saving settings: ' . $e->getMessage();
        }
    }
}

// Get current settings
$stmt = $pdo->prepare("SELECT * FROM tbl_seller_shipping_settings WHERE seller_id = ?");
$stmt->execute([$seller_id]);
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

// Default values if no settings exist
if(!$settings) {
    $settings = [
        'days_to_ship' => 3,
        'extended_dts_enabled' => 0,
        'extended_dts_days' => 7,
        'auto_cancel_enabled' => 1,
        'auto_cancel_days' => 7,
        'grace_period_hours' => 24,
        'edt_metro_manila' => 3,
        'edt_luzon' => 5,
        'edt_visayas' => 7,
        'edt_mindanao' => 7
    ];
}
?>

<style>
.settings-section {
    background: #fff;
    border-radius: 8px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.settings-section h4 {
    margin-top: 0;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
    color: #333;
}
.settings-section h4 i {
    margin-right: 8px;
    color: #667eea;
}
.info-box {
    background: #e7f3ff;
    border-left: 4px solid #2196f3;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 0 4px 4px 0;
}
.info-box h5 {
    margin: 0 0 8px 0;
    color: #1976d2;
}
.info-box p {
    margin: 0;
    color: #555;
    font-size: 13px;
}
.warning-box {
    background: #fff8e1;
    border-left: 4px solid #ff9800;
}
.warning-box h5 {
    color: #f57c00;
}
.form-help {
    font-size: 12px;
    color: #888;
    margin-top: 5px;
}
.setting-row {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
    flex-wrap: wrap;
}
.setting-row label {
    min-width: 200px;
    font-weight: 600;
}
.setting-row .form-control {
    width: auto;
}
.edt-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}
.edt-item {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 6px;
}
.edt-item label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}
.toggle-switch {
    display: flex;
    align-items: center;
    gap: 10px;
}
.toggle-switch input[type="checkbox"] {
    width: 40px;
    height: 20px;
}
</style>

<section class="content-header">
    <div class="content-header-left">
        <h1>Shipping Settings</h1>
    </div>
    <div class="content-header-right">
        <a href="fulfillment-management.php" class="btn btn-success btn-sm"><i class="fa fa-arrow-left"></i> Back to Fulfillment</a>
    </div>
</section>

<section class="content">
    <?php if($error_message): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>
    <?php if($success_message): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <?php echo $csrf->get_token_field(); ?>
        
        <!-- Days To Ship Section -->
        <div class="settings-section">
            <h4><i class="fa fa-clock-o"></i> Days To Ship (DTS)</h4>
            
            <div class="info-box">
                <h5>About Shipping Deadlines</h5>
                <p>Days To Ship (DTS) is the maximum number of days you have to ship an order after payment is confirmed. 
                   Setting an accurate DTS helps set customer expectations and improves your seller rating.</p>
            </div>
            
            <div class="setting-row">
                <label for="days_to_ship">Default Days To Ship:</label>
                <select name="days_to_ship" id="days_to_ship" class="form-control">
                    <?php for($i = 1; $i <= 7; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($settings['days_to_ship'] == $i) ? 'selected' : ''; ?>>
                            <?php echo $i; ?> day<?php echo $i > 1 ? 's' : ''; ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <span class="form-help">The deadline for shipping orders after payment confirmation.</span>
            </div>
            
            <div class="setting-row">
                <label class="toggle-switch">
                    <input type="checkbox" name="extended_dts_enabled" <?php echo $settings['extended_dts_enabled'] ? 'checked' : ''; ?>>
                    <span>Enable Extended DTS for Pre-order/Made-to-order products</span>
                </label>
            </div>
            
            <div class="setting-row" id="extended_dts_row" style="<?php echo $settings['extended_dts_enabled'] ? '' : 'display:none;'; ?>">
                <label for="extended_dts_days">Extended DTS Days:</label>
                <select name="extended_dts_days" id="extended_dts_days" class="form-control">
                    <?php for($i = 7; $i <= 30; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($settings['extended_dts_days'] == $i) ? 'selected' : ''; ?>>
                            <?php echo $i; ?> days
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <!-- Estimated Delivery Time Section -->
        <div class="settings-section">
            <h4><i class="fa fa-calendar"></i> Estimated Delivery Time (EDT)</h4>
            
            <div class="info-box">
                <h5>About Estimated Delivery Time</h5>
                <p>EDT is the expected number of days for the package to reach the customer after shipping. 
                   Set realistic EDT based on your courier's typical delivery times to each region.</p>
            </div>
            
            <div class="edt-grid">
                <div class="edt-item">
                    <label for="edt_metro_manila">Metro Manila</label>
                    <select name="edt_metro_manila" id="edt_metro_manila" class="form-control">
                        <?php for($i = 1; $i <= 7; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($settings['edt_metro_manila'] == $i) ? 'selected' : ''; ?>>
                                <?php echo $i; ?> day<?php echo $i > 1 ? 's' : ''; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="edt-item">
                    <label for="edt_luzon">Luzon (Provincial)</label>
                    <select name="edt_luzon" id="edt_luzon" class="form-control">
                        <?php for($i = 2; $i <= 10; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($settings['edt_luzon'] == $i) ? 'selected' : ''; ?>>
                                <?php echo $i; ?> days
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="edt-item">
                    <label for="edt_visayas">Visayas</label>
                    <select name="edt_visayas" id="edt_visayas" class="form-control">
                        <?php for($i = 3; $i <= 14; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($settings['edt_visayas'] == $i) ? 'selected' : ''; ?>>
                                <?php echo $i; ?> days
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="edt-item">
                    <label for="edt_mindanao">Mindanao</label>
                    <select name="edt_mindanao" id="edt_mindanao" class="form-control">
                        <?php for($i = 3; $i <= 14; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($settings['edt_mindanao'] == $i) ? 'selected' : ''; ?>>
                                <?php echo $i; ?> days
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
        </div>

        <!-- Late Shipment & Auto-Cancellation Section -->
        <div class="settings-section">
            <h4><i class="fa fa-exclamation-triangle"></i> Late Shipment & Auto-Cancellation</h4>
            
            <div class="info-box warning-box">
                <h5>Understanding Late Shipment</h5>
                <p>A late shipment occurs when you fail to ship an order within your DTS deadline. 
                   Late shipments negatively affect your seller rating and may result in order cancellation.</p>
            </div>
            
            <div class="setting-row">
                <label for="grace_period_hours">Grace Period After Deadline:</label>
                <select name="grace_period_hours" id="grace_period_hours" class="form-control">
                    <option value="0" <?php echo ($settings['grace_period_hours'] == 0) ? 'selected' : ''; ?>>No grace period</option>
                    <option value="12" <?php echo ($settings['grace_period_hours'] == 12) ? 'selected' : ''; ?>>12 hours</option>
                    <option value="24" <?php echo ($settings['grace_period_hours'] == 24) ? 'selected' : ''; ?>>24 hours</option>
                    <option value="48" <?php echo ($settings['grace_period_hours'] == 48) ? 'selected' : ''; ?>>48 hours</option>
                    <option value="72" <?php echo ($settings['grace_period_hours'] == 72) ? 'selected' : ''; ?>>72 hours</option>
                </select>
                <span class="form-help">Additional time allowed after DTS deadline before marking as late.</span>
            </div>
            
            <hr>
            
            <div class="info-box warning-box">
                <h5>Understanding Auto-Cancellation</h5>
                <p>If enabled, orders that are not shipped within the specified days after the DTS deadline 
                   will be automatically cancelled. The customer will be notified and refunded.</p>
            </div>
            
            <div class="setting-row">
                <label class="toggle-switch">
                    <input type="checkbox" name="auto_cancel_enabled" id="auto_cancel_enabled" 
                           <?php echo $settings['auto_cancel_enabled'] ? 'checked' : ''; ?>>
                    <span>Enable Auto-Cancellation for overdue orders</span>
                </label>
            </div>
            
            <div class="setting-row" id="auto_cancel_row" style="<?php echo $settings['auto_cancel_enabled'] ? '' : 'display:none;'; ?>">
                <label for="auto_cancel_days">Auto-Cancel After:</label>
                <select name="auto_cancel_days" id="auto_cancel_days" class="form-control">
                    <?php for($i = 1; $i <= 14; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($settings['auto_cancel_days'] == $i) ? 'selected' : ''; ?>>
                            <?php echo $i; ?> day<?php echo $i > 1 ? 's' : ''; ?> after deadline
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <div class="text-center" style="margin-bottom: 30px;">
            <button type="submit" name="save_settings" class="btn btn-primary btn-lg">
                <i class="fa fa-save"></i> Save Shipping Settings
            </button>
        </div>
    </form>
</section>

<script>
// Wait for jQuery to be available
(function checkJQuery() {
    if (typeof jQuery === 'undefined') {
        setTimeout(checkJQuery, 50);
        return;
    }
    
    $(document).ready(function() {
        // Toggle extended DTS options
        $('input[name="extended_dts_enabled"]').on('change', function() {
            $('#extended_dts_row').toggle(this.checked);
        });
        
        // Toggle auto-cancel options
        $('#auto_cancel_enabled').on('change', function() {
            $('#auto_cancel_row').toggle(this.checked);
        });
    });
})();
</script>

<?php require_once('footer.php'); ?>
