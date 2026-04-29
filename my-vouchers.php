<?php require_once('header.php'); ?>

<?php
// Require login
if(!isset($_SESSION['customer'])) {
    header('location: '.BASE_URL.'login.php');
    exit;
}

$cust_id = $_SESSION['customer']['cust_id'];

// Get all claimed vouchers for this customer
$stmt = $pdo->prepare("SELECT cv.*, 
                        v.voucher_code, v.voucher_name, v.discount_type, v.discount_value, 
                        v.min_purchase, v.max_discount, v.start_date, v.end_date, 
                        v.is_active, v.used_count, v.usage_limit, v.usage_limit_per_customer,
                        v.seller_id, v.applies_to,
                        s.seller_name, sh.shop_name, sh.shop_slug, sh.shop_logo
                       FROM tbl_customer_vouchers cv
                       JOIN tbl_vouchers v ON cv.voucher_id = v.voucher_id
                       LEFT JOIN tbl_seller s ON v.seller_id = s.seller_id
                       LEFT JOIN tbl_shop sh ON v.seller_id = sh.seller_id
                       WHERE cv.cust_id = ?
                       ORDER BY cv.claimed_at DESC");
$stmt->execute([$cust_id]);
$claimed_vouchers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Categorize vouchers
$now = date('Y-m-d H:i:s');
$active_vouchers = [];
$used_vouchers = [];
$expired_vouchers = [];

foreach ($claimed_vouchers as $v) {
    $is_expired = ($v['end_date'] < $now) || !$v['is_active'];
    $is_fully_used = ($v['times_used'] >= $v['usage_limit_per_customer']);
    $limit_reached = ($v['usage_limit'] && $v['used_count'] >= $v['usage_limit']);
    
    if ($is_expired || $limit_reached) {
        $expired_vouchers[] = $v;
    } elseif ($is_fully_used) {
        $used_vouchers[] = $v;
    } else {
        $active_vouchers[] = $v;
    }
}
?>

<style>
.voucher-page {
    padding: 30px 0;
}
.voucher-tabs {
    display: flex;
    border-bottom: 2px solid #eee;
    margin-bottom: 25px;
}
.voucher-tab-btn {
    padding: 12px 25px;
    border: none;
    background: none;
    color: #888;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    border-bottom: 3px solid transparent;
    margin-bottom: -2px;
    transition: all 0.2s;
}
.voucher-tab-btn.active {
    color: #e53935;
    border-bottom-color: #e53935;
}
.voucher-tab-btn .badge-count {
    display: inline-block;
    background: #eee;
    color: #666;
    font-size: 11px;
    padding: 2px 7px;
    border-radius: 10px;
    margin-left: 6px;
}
.voucher-tab-btn.active .badge-count {
    background: #fde8e8;
    color: #e53935;
}
.voucher-panel { display: none; }
.voucher-panel.active { display: block; }

.voucher-card {
    display: flex;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.07);
    margin-bottom: 15px;
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
}
.voucher-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 18px rgba(0,0,0,0.12);
}
.voucher-card.expired, .voucher-card.used {
    opacity: 0.65;
    filter: grayscale(40%);
}
.voucher-left {
    width: 130px;
    min-width: 130px;
    background: linear-gradient(135deg, #e53935 0%, #ef5350 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px 10px;
    color: #fff;
    position: relative;
}
.voucher-left.used-bg { background: linear-gradient(135deg, #78909c 0%, #90a4ae 100%); }
.voucher-left.expired-bg { background: linear-gradient(135deg, #9e9e9e 0%, #bdbdbd 100%); }
.voucher-left::after {
    content: '';
    position: absolute;
    right: -10px;
    top: 50%;
    transform: translateY(-50%);
    width: 20px;
    height: 20px;
    background: #f5f5f5;
    border-radius: 50%;
}
.voucher-left::before {
    content: '';
    position: absolute;
    right: -10px;
    top: 0;
    bottom: 0;
    width: 1px;
    border-right: 2px dashed rgba(0,0,0,0.1);
}
.voucher-discount {
    font-size: 28px;
    font-weight: 900;
    line-height: 1;
    text-align: center;
}
.voucher-discount-label {
    font-size: 12px;
    opacity: 0.85;
    margin-top: 4px;
    text-align: center;
}
.voucher-right {
    flex: 1;
    padding: 15px 20px 15px 25px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}
.voucher-info h5 {
    margin: 0 0 5px;
    color: #333;
    font-size: 15px;
    font-weight: 600;
}
.voucher-meta {
    font-size: 12px;
    color: #888;
    margin-top: 4px;
}
.voucher-meta span { margin-right: 12px; }
.voucher-code-box {
    display: inline-flex;
    align-items: center;
    background: #fff8f8;
    border: 1px dashed #e53935;
    border-radius: 5px;
    padding: 4px 10px;
    font-family: monospace;
    font-size: 13px;
    color: #e53935;
    font-weight: bold;
    margin-top: 6px;
    cursor: pointer;
    user-select: all;
}
.voucher-status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
    text-align: center;
}
.status-active { background: #e8f5e9; color: #2e7d32; }
.status-used { background: #e3f2fd; color: #1565c0; }
.status-expired { background: #f5f5f5; color: #757575; }
.shop-link {
    font-size: 12px;
    color: #e53935;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 5px;
}
.shop-link:hover { text-decoration: underline; color: #b71c1c; }
.empty-state {
    text-align: center;
    padding: 50px 20px;
    color: #aaa;
}
.empty-state i { font-size: 50px; margin-bottom: 15px; display: block; }
.empty-state p { font-size: 16px; }
</style>

<div class="page voucher-page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <?php require_once('customer-sidebar.php'); ?>
            </div>
            <div class="col-md-12" style="margin-top: 20px;">
                <div style="background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 2px 15px rgba(0,0,0,0.08);">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px;">
                        <h3 style="margin: 0; color: #333; font-size: 22px;">
                            <i class="fa fa-ticket" style="color: #e53935; margin-right: 10px;"></i>My Vouchers
                        </h3>
                        <a href="<?php echo BASE_URL; ?>" class="btn btn-sm" style="background: #e53935; color: #fff; border-radius: 20px;">
                            <i class="fa fa-shopping-bag"></i> Browse Shops
                        </a>
                    </div>

                    <!-- Tabs -->
                    <div class="voucher-tabs">
                        <button class="voucher-tab-btn active" onclick="switchTab('active')">
                            Active <span class="badge-count"><?php echo count($active_vouchers); ?></span>
                        </button>
                        <button class="voucher-tab-btn" onclick="switchTab('used')">
                            Used <span class="badge-count"><?php echo count($used_vouchers); ?></span>
                        </button>
                        <button class="voucher-tab-btn" onclick="switchTab('expired')">
                            Expired <span class="badge-count"><?php echo count($expired_vouchers); ?></span>
                        </button>
                    </div>

                    <!-- Active Vouchers Panel -->
                    <div id="panel-active" class="voucher-panel active">
                        <?php if(count($active_vouchers) > 0): ?>
                            <?php foreach($active_vouchers as $v): 
                                $shop_display = $v['shop_name'] ?: $v['seller_name'];
                                $times_left = $v['usage_limit_per_customer'] - $v['times_used'];
                                if($v['discount_type'] == 'percentage') {
                                    $big_text = number_format($v['discount_value'], 0) . '%';
                                    $sub_text = 'OFF';
                                } else {
                                    $big_text = '₱' . number_format($v['discount_value'], 0);
                                    $sub_text = 'OFF';
                                }
                            ?>
                            <div class="voucher-card">
                                <div class="voucher-left">
                                    <div class="voucher-discount"><?php echo $big_text; ?></div>
                                    <div class="voucher-discount-label"><?php echo $sub_text; ?></div>
                                </div>
                                <div class="voucher-right">
                                    <div class="voucher-info">
                                        <h5><?php echo htmlspecialchars($v['voucher_name']); ?></h5>
                                        <div class="voucher-code-box" title="Click to copy" onclick="copyCode('<?php echo htmlspecialchars($v['voucher_code']); ?>')">
                                            <i class="fa fa-copy" style="margin-right:5px; font-size:11px;"></i>
                                            <?php echo htmlspecialchars($v['voucher_code']); ?>
                                        </div>
                                        <?php if($v['shop_slug']): ?>
                                        <a href="shop.php?slug=<?php echo htmlspecialchars($v['shop_slug']); ?>" class="shop-link">
                                            <i class="fa fa-store"></i> <?php echo htmlspecialchars($shop_display); ?>
                                        </a>
                                        <?php else: ?>
                                        <div style="font-size:12px; color:#888; margin-top:5px;">
                                            <i class="fa fa-store"></i> <?php echo htmlspecialchars($shop_display); ?>
                                        </div>
                                        <?php endif; ?>
                                        <div class="voucher-meta">
                                            <span><i class="fa fa-calendar"></i> Valid until <?php echo date('M d, Y', strtotime($v['end_date'])); ?></span>
                                            <?php if($v['min_purchase'] > 0): ?>
                                            <span><i class="fa fa-shopping-cart"></i> Min. ₱<?php echo number_format($v['min_purchase'], 0); ?></span>
                                            <?php endif; ?>
                                            <?php if($v['discount_type'] == 'percentage' && $v['max_discount']): ?>
                                            <span><i class="fa fa-tag"></i> Cap ₱<?php echo number_format($v['max_discount'], 0); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div style="text-align: center; min-width: 90px;">
                                        <div class="voucher-status-badge status-active">
                                            <i class="fa fa-check-circle"></i> Active
                                        </div>
                                        <div style="font-size: 11px; color: #888; margin-top: 8px;">
                                            <?php echo $times_left; ?> use<?php echo $times_left != 1 ? 's' : ''; ?> left
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <div style="font-size:12px; color:#888; margin-top:10px; text-align:right;">
                                <i class="fa fa-info-circle"></i> Use these vouchers at checkout when shopping
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fa fa-ticket"></i>
                                <p>No active vouchers yet.</p>
                                <a href="<?php echo BASE_URL; ?>" class="btn btn-sm" style="background:#e53935;color:#fff;border-radius:20px;">
                                    Browse Shops to Claim Vouchers
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Used Vouchers Panel -->
                    <div id="panel-used" class="voucher-panel">
                        <?php if(count($used_vouchers) > 0): ?>
                            <?php foreach($used_vouchers as $v): 
                                $shop_display = $v['shop_name'] ?: $v['seller_name'];
                                if($v['discount_type'] == 'percentage') {
                                    $big_text = number_format($v['discount_value'], 0) . '%';
                                    $sub_text = 'OFF';
                                } else {
                                    $big_text = '₱' . number_format($v['discount_value'], 0);
                                    $sub_text = 'OFF';
                                }
                            ?>
                            <div class="voucher-card used">
                                <div class="voucher-left used-bg">
                                    <div class="voucher-discount"><?php echo $big_text; ?></div>
                                    <div class="voucher-discount-label"><?php echo $sub_text; ?></div>
                                </div>
                                <div class="voucher-right">
                                    <div class="voucher-info">
                                        <h5><?php echo htmlspecialchars($v['voucher_name']); ?></h5>
                                        <div style="font-family:monospace; font-size:12px; color:#999; margin-top:5px;">
                                            <?php echo htmlspecialchars($v['voucher_code']); ?>
                                        </div>
                                        <div style="font-size:12px; color:#888; margin-top:4px;">
                                            <i class="fa fa-store"></i> <?php echo htmlspecialchars($shop_display); ?>
                                        </div>
                                        <div class="voucher-meta">
                                            <span><i class="fa fa-calendar"></i> Valid until <?php echo date('M d, Y', strtotime($v['end_date'])); ?></span>
                                        </div>
                                    </div>
                                    <div style="text-align: center; min-width: 90px;">
                                        <div class="voucher-status-badge status-used">
                                            <i class="fa fa-check"></i> Used
                                        </div>
                                        <div style="font-size: 11px; color: #888; margin-top: 8px;">
                                            Used <?php echo $v['times_used']; ?>x
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fa fa-check-circle"></i>
                                <p>No used vouchers.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Expired Vouchers Panel -->
                    <div id="panel-expired" class="voucher-panel">
                        <?php if(count($expired_vouchers) > 0): ?>
                            <?php foreach($expired_vouchers as $v): 
                                $shop_display = $v['shop_name'] ?: $v['seller_name'];
                                if($v['discount_type'] == 'percentage') {
                                    $big_text = number_format($v['discount_value'], 0) . '%';
                                    $sub_text = 'OFF';
                                } else {
                                    $big_text = '₱' . number_format($v['discount_value'], 0);
                                    $sub_text = 'OFF';
                                }
                                $expired_label = !$v['is_active'] ? 'Deactivated' : 'Expired';
                            ?>
                            <div class="voucher-card expired">
                                <div class="voucher-left expired-bg">
                                    <div class="voucher-discount"><?php echo $big_text; ?></div>
                                    <div class="voucher-discount-label"><?php echo $sub_text; ?></div>
                                </div>
                                <div class="voucher-right">
                                    <div class="voucher-info">
                                        <h5><?php echo htmlspecialchars($v['voucher_name']); ?></h5>
                                        <div style="font-family:monospace; font-size:12px; color:#bbb; margin-top:5px;">
                                            <?php echo htmlspecialchars($v['voucher_code']); ?>
                                        </div>
                                        <div style="font-size:12px; color:#aaa; margin-top:4px;">
                                            <i class="fa fa-store"></i> <?php echo htmlspecialchars($shop_display); ?>
                                        </div>
                                        <div class="voucher-meta" style="color:#bbb;">
                                            <span><i class="fa fa-calendar-times-o"></i> Expired <?php echo date('M d, Y', strtotime($v['end_date'])); ?></span>
                                        </div>
                                    </div>
                                    <div style="text-align: center; min-width: 90px;">
                                        <div class="voucher-status-badge status-expired">
                                            <i class="fa fa-times-circle"></i> <?php echo $expired_label; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fa fa-clock-o"></i>
                                <p>No expired vouchers.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
function switchTab(tab) {
    // Update buttons
    document.querySelectorAll('.voucher-tab-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Update panels
    document.querySelectorAll('.voucher-panel').forEach(p => p.classList.remove('active'));
    document.getElementById('panel-' + tab).classList.add('active');
}

function copyCode(code) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(code).then(() => {
            alert('Voucher code "' + code + '" copied to clipboard!');
        });
    } else {
        // Fallback
        var el = document.createElement('textarea');
        el.value = code;
        document.body.appendChild(el);
        el.select();
        document.execCommand('copy');
        document.body.removeChild(el);
        alert('Voucher code "' + code + '" copied!');
    }
}
</script>

<?php require_once('footer.php'); ?>
