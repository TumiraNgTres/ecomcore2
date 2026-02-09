<?php require_once('header.php'); ?>

<?php
if(!isset($_SESSION['customer'])) {
    header('location: '.BASE_URL.'logout.php');
    exit;
}

// Helper function for product photos
function get_cart_photo($photo) {
    if($photo && file_exists('assets/uploads/'.$photo)) {
        return 'assets/uploads/'.$photo;
    }
    return 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==';
}

$payment_id = isset($_GET['payment_id']) ? $_GET['payment_id'] : '';
if(empty($payment_id)) {
    header('location: customer-order.php');
    exit;
}

$customer_email = $_SESSION['customer']['cust_email'];

// Get order/payment details
$order_stmt = $pdo->prepare("SELECT tp.*, 
        tc.cust_name, tc.cust_email, tc.cust_phone
    FROM tbl_payment tp
    LEFT JOIN tbl_customer tc ON tp.customer_email = tc.cust_email
    WHERE tp.payment_id = ? AND tp.customer_email = ?");
$order_stmt->execute([$payment_id, $customer_email]);
$order = $order_stmt->fetch(PDO::FETCH_ASSOC);

if(!$order) {
    echo '<div class="page"><div class="container"><div class="alert alert-danger">Order not found or access denied.</div></div></div>';
    require_once('footer.php');
    exit;
}

// Get order items - product data is stored directly in tbl_order
$items_stmt = $pdo->prepare("SELECT tor.*, 
        tpr.p_featured_photo, 
        COALESCE(sh.shop_name, ts.seller_name, 'Platform Store') as display_shop_name,
        sh.shop_slug
    FROM tbl_order tor
    LEFT JOIN tbl_product tpr ON tor.product_id = tpr.p_id
    LEFT JOIN tbl_seller ts ON tpr.seller_id = ts.seller_id
    LEFT JOIN tbl_shop sh ON tpr.seller_id = sh.seller_id
    WHERE tor.payment_id = ?
    ORDER BY tor.id ASC");
$items_stmt->execute([$payment_id]);
$items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);


// Calculate totals
$subtotal = 0;
foreach($items as $item) {
    $qty = $item['quantity'] ?? 1;
    $price = $item['unit_price'] ?? 0;
    $subtotal += $qty * $price;
}
$shipping_cost = $order['shipping_cost'] ?? 0;
$discount = $order['discount_amount'] ?? 0;
$total = $order['paid_amount'];

// Get site settings for invoice header
$stmt = $pdo->query("SELECT * FROM tbl_settings WHERE id = 1");
$settings = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<style>
@media print {
    .no-print { display: none !important; }
    .invoice-container { box-shadow: none !important; margin: 0 !important; }
    body { background: white !important; }
}

.invoice-container {
    max-width: 900px;
    margin: 30px auto;
    background: #fff;
    box-shadow: 0 2px 20px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
}

.invoice-header {
    background: linear-gradient(135deg, #f57224 0%, #e65100 100%);
    color: white;
    padding: 30px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.invoice-header h1 {
    margin: 0;
    font-size: 32px;
    font-weight: 700;
}

.invoice-logo {
    max-height: 60px;
}

.invoice-meta {
    text-align: right;
}

.invoice-meta p {
    margin: 5px 0;
    opacity: 0.9;
}

.invoice-body {
    padding: 40px;
}

.invoice-info {
    display: flex;
    justify-content: space-between;
    margin-bottom: 40px;
}

.invoice-info-box {
    flex: 1;
}

.invoice-info-box h4 {
    color: #f57224;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 15px;
    border-bottom: 2px solid #f57224;
    padding-bottom: 8px;
}

.invoice-info-box p {
    margin: 5px 0;
    color: #555;
}

.invoice-info-box strong {
    color: #333;
}

.invoice-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 30px;
}

.invoice-table thead {
    background: #f8f9fa;
}

.invoice-table th {
    padding: 15px;
    text-align: left;
    font-weight: 600;
    color: #333;
    border-bottom: 2px solid #eee;
}

.invoice-table td {
    padding: 15px;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

.invoice-table .product-img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
    margin-right: 15px;
}

.invoice-table .product-info {
    display: flex;
    align-items: center;
}

.invoice-table .product-name {
    font-weight: 600;
    color: #333;
}

.invoice-table .product-variant {
    font-size: 12px;
    color: #999;
    margin-top: 3px;
}

.invoice-table .text-right {
    text-align: right;
}

.invoice-totals {
    display: flex;
    justify-content: flex-end;
}

.invoice-totals-box {
    width: 300px;
}

.invoice-totals-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}

.invoice-totals-row.total {
    border-bottom: none;
    border-top: 2px solid #f57224;
    margin-top: 10px;
    padding-top: 15px;
    font-size: 18px;
    font-weight: 700;
    color: #f57224;
}

.invoice-footer {
    background: #f8f9fa;
    padding: 25px 40px;
    text-align: center;
    color: #666;
    font-size: 14px;
}

.invoice-status {
    display: inline-block;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-paid { background: #d4edda; color: #155724; }
.status-pending { background: #fff3cd; color: #856404; }
.status-cancelled { background: #f8d7da; color: #721c24; }

.print-actions {
    text-align: center;
    margin: 20px 0;
}

.print-actions .btn {
    margin: 0 10px;
}
</style>

<div class="page">
    <div class="container">
        <div class="print-actions no-print">
            <button onclick="downloadInvoice()" class="btn btn-primary btn-lg" id="download-btn">
                <i class="fa fa-download"></i> Download Invoice
            </button>
            <a href="customer-order.php" class="btn btn-default btn-lg">
                <i class="fa fa-arrow-left"></i> Back to Orders
            </a>
        </div>

        <div class="invoice-container" id="invoice-content">
            <div class="invoice-header">
                <div>
                    <h1><i class="fa fa-file-text-o"></i> E-Invoice</h1>
                    <p style="margin: 10px 0 0 0; font-size: 16px;">Invoice #<?php echo htmlspecialchars($payment_id); ?></p>
                </div>
                <div class="invoice-meta">
                    <?php if(isset($settings['logo']) && $settings['logo']): ?>
                        <img src="assets/uploads/<?php echo $settings['logo']; ?>" alt="Logo" class="invoice-logo">
                    <?php endif; ?>
                    <p><strong><?php echo htmlspecialchars($settings['footer'] ?? 'E-Commerce Store'); ?></strong></p>
                    <p>Date: <?php echo date('F d, Y', strtotime($order['payment_date'])); ?></p>
                </div>
            </div>

            <div class="invoice-body">
                <div class="invoice-info">
                    <div class="invoice-info-box">
                        <h4><i class="fa fa-user"></i> Bill To</h4>
                        <p><strong><?php echo htmlspecialchars($order['customer_name']); ?></strong></p>
                        <p><?php echo htmlspecialchars($order['customer_email']); ?></p>
                        <p><?php echo htmlspecialchars($order['customer_phone'] ?? ''); ?></p>
                    </div>
                    <div class="invoice-info-box">
                        <h4><i class="fa fa-truck"></i> Ship To</h4>
                        <p><strong><?php echo htmlspecialchars($order['customer_name']); ?></strong></p>
                        <p><?php echo htmlspecialchars($order['customer_address'] ?? ''); ?></p>
                        <p>
                            <?php echo htmlspecialchars($order['customer_city'] ?? ''); ?>
                            <?php if(!empty($order['customer_state'])): ?>, <?php echo htmlspecialchars($order['customer_state']); ?><?php endif; ?>
                            <?php if(!empty($order['customer_zip'])): ?> <?php echo htmlspecialchars($order['customer_zip']); ?><?php endif; ?>
                        </p>
                        <?php if(!empty($order['customer_country'])): ?>
                            <p><?php echo htmlspecialchars($order['customer_country']); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="invoice-info-box" style="text-align: right;">
                        <h4><i class="fa fa-info-circle"></i> Order Info</h4>
                        <p><strong>Order ID:</strong> <?php echo htmlspecialchars($payment_id); ?></p>
                        <p><strong>Date:</strong> <?php echo date('M d, Y g:i A', strtotime($order['payment_date'])); ?></p>
                        <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method'] ?? 'N/A'); ?></p>
                        <p>
                            <strong>Status:</strong>
                            <?php 
                            $statusClass = 'status-pending';
                            if($order['payment_status'] === 'Completed') $statusClass = 'status-paid';
                            elseif($order['payment_status'] === 'Cancelled') $statusClass = 'status-cancelled';
                            ?>
                            <span class="invoice-status <?php echo $statusClass; ?>"><?php echo htmlspecialchars($order['payment_status']); ?></span>
                        </p>
                    </div>
                </div>

                <table class="invoice-table">
                    <thead>
                        <tr>
                            <th style="width: 50%;">Product</th>
                            <th>Shop</th>
                            <th class="text-right">Price</th>
                            <th class="text-right">Qty</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($items as $item): 
                            $productName = $item['product_name'] ?? $item['p_name'] ?? 'Product';
                            $qty = $item['quantity'] ?? $item['qty'] ?? 1;
                            $price = $item['unit_price'] ?? $item['price'] ?? 0;
                            $itemTotal = $qty * $price;
                            $size = $item['size'] ?? '';
                            $color = $item['color'] ?? '';
                        ?>
                        <tr>
                            <td>
                                <div class="product-info">
                                    <img src="<?php echo get_cart_photo($item['p_featured_photo'] ?? ''); ?>" alt="" class="product-img">
                                    <div>
                                        <div class="product-name"><?php echo htmlspecialchars($productName); ?></div>
                                        <div class="product-variant">
                                            <?php if($size): ?>Size: <?php echo htmlspecialchars($size); ?><?php endif; ?>
                                            <?php if($color): ?> | Color: <?php echo htmlspecialchars($color); ?><?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <i class="fa fa-store" style="color:#f57224;"></i>
                                <?php echo htmlspecialchars($item['display_shop_name'] ?? $item['shop_name'] ?? $item['seller_name'] ?? 'Platform Store'); ?>
                            </td>
                            <td class="text-right">₱<?php echo number_format($price, 2); ?></td>
                            <td class="text-right"><?php echo $qty; ?></td>
                            <td class="text-right"><strong>₱<?php echo number_format($itemTotal, 2); ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="invoice-totals">
                    <div class="invoice-totals-box">
                        <div class="invoice-totals-row">
                            <span>Subtotal</span>
                            <span>₱<?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        <?php if($shipping_cost > 0): ?>
                        <div class="invoice-totals-row">
                            <span>Shipping</span>
                            <span>₱<?php echo number_format($shipping_cost, 2); ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if($discount > 0): ?>
                        <div class="invoice-totals-row">
                            <span>Discount</span>
                            <span style="color: #28a745;">-₱<?php echo number_format($discount, 2); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="invoice-totals-row total">
                            <span>Total Amount</span>
                            <span>₱<?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>
                </div>

                <?php if(!empty($order['awb_number'])): ?>
                <div style="margin-top: 30px; padding: 15px; background: #e3f2fd; border-radius: 6px;">
                    <h4 style="margin: 0 0 10px 0; color: #1565c0;"><i class="fa fa-truck"></i> Shipping Information</h4>
                    <p style="margin: 5px 0;"><strong>Tracking Number:</strong> <?php echo htmlspecialchars($order['awb_number']); ?></p>
                    <?php if(!empty($order['estimated_delivery_date'])): ?>
                    <p style="margin: 5px 0;"><strong>Estimated Delivery:</strong> <?php echo date('F d, Y', strtotime($order['estimated_delivery_date'])); ?></p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="invoice-footer">
                <p><strong>Thank you for shopping with us!</strong></p>
                <p>If you have any questions about this invoice, please contact our customer support.</p>
                <?php if(isset($settings['contact_email'])): ?>
                <p><i class="fa fa-envelope"></i> <?php echo htmlspecialchars($settings['contact_email']); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- html2pdf.js Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function downloadInvoice() {
    const element = document.getElementById('invoice-content');
    const downloadBtn = document.getElementById('download-btn');
    const originalText = downloadBtn.innerHTML;
    
    // Show loading state
    downloadBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Generating PDF...';
    downloadBtn.disabled = true;
    
    const opt = {
        margin: 10,
        filename: 'invoice-<?php echo $payment_id; ?>.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true, logging: false },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };
    
    html2pdf().set(opt).from(element).save().then(function() {
        // Restore button state
        downloadBtn.innerHTML = originalText;
        downloadBtn.disabled = false;
    }).catch(function(error) {
        console.error('PDF generation error:', error);
        downloadBtn.innerHTML = originalText;
        downloadBtn.disabled = false;
        alert('Error generating PDF. Please try again.');
    });
}
</script>

<?php require_once('footer.php'); ?>
