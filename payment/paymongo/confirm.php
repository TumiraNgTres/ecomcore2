<?php
ob_start();
session_start();
include("../../admin/inc/config.php");
include("../../admin/inc/functions.php");
include("../../admin/inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();

// Handle cancel action
if(isset($_GET['action']) && $_GET['action'] == 'cancel') {
    // Clear pending payment session data
    unset($_SESSION['paymongo_pending_amount']);
    unset($_SESSION['paymongo_link_id']);
    unset($_SESSION['paymongo_local_payment_id']);
    
    // Return JSON response for AJAX request
    if(isset($_GET['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Payment cancelled']);
        exit;
    }
    
    // Redirect to payment cancel page for non-AJAX request
    header('Location: ' . BASE_URL . 'payment_cancel.php');
    exit;
}

// Check if cart exists
if(!isset($_SESSION['cart_p_id']) || empty($_SESSION['cart_p_id'])) {
    header('Location: ' . BASE_URL . 'cart.php');
    exit;
}

// Check if customer is logged in
if(!isset($_SESSION['customer'])) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

// Get amount from POST or session
if(isset($_POST['amount'])) {
    $_SESSION['paymongo_pending_amount'] = floatval($_POST['amount']);
}

$amount = isset($_SESSION['paymongo_pending_amount']) ? $_SESSION['paymongo_pending_amount'] : 0;

if($amount <= 0) {
    header('Location: ' . BASE_URL . 'checkout.php');
    exit;
}

// Get cart data
$i=0;
foreach($_SESSION['cart_p_id'] as $key => $value) { $i++; $arr_cart_p_id[$i] = $value; }
$i=0;
foreach($_SESSION['cart_p_name'] as $key => $value) { $i++; $arr_cart_p_name[$i] = $value; }
$i=0;
foreach($_SESSION['cart_size_name'] as $key => $value) { $i++; $arr_cart_size_name[$i] = $value; }
$i=0;
foreach($_SESSION['cart_color_name'] as $key => $value) { $i++; $arr_cart_color_name[$i] = $value; }
$i=0;
foreach($_SESSION['cart_p_qty'] as $key => $value) { $i++; $arr_cart_p_qty[$i] = $value; }
$i=0;
foreach($_SESSION['cart_p_current_price'] as $key => $value) { $i++; $arr_cart_p_current_price[$i] = $value; }
$i=0;
foreach($_SESSION['cart_p_featured_photo'] as $key => $value) { $i++; $arr_cart_p_featured_photo[$i] = $value; }

// Get settings for styling
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$settings = $statement->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Your Order - PayMongo Payment</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .confirm-container {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            max-width: 700px;
            width: 100%;
            overflow: hidden;
            animation: slideUp 0.5s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .confirm-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .confirm-header h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .confirm-header p {
            opacity: 0.9;
            font-size: 14px;
        }
        
        .confirm-header .paymongo-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 50px;
            margin-top: 15px;
            font-size: 13px;
        }
        
        .confirm-body {
            padding: 30px;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .section-title i {
            color: #667eea;
        }
        
        .order-items {
            background: #f9fafb;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .order-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .order-item img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        
        .order-item-details {
            flex: 1;
        }
        
        .order-item-name {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
        }
        
        .order-item-meta {
            font-size: 13px;
            color: #6b7280;
        }
        
        .order-item-price {
            font-weight: 600;
            color: #1f2937;
            text-align: right;
        }
        
        .order-summary {
            background: linear-gradient(135deg, #f0f4ff 0%, #faf5ff 100%);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            color: #4b5563;
            font-size: 14px;
        }
        
        .summary-row.total {
            border-top: 2px solid #e5e7eb;
            margin-top: 10px;
            padding-top: 15px;
            font-size: 18px;
            font-weight: 700;
            color: #1f2937;
        }
        
        .customer-info {
            background: #f9fafb;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .customer-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        @media (max-width: 600px) {
            .customer-info-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .info-block {
            font-size: 14px;
        }
        
        .info-block label {
            color: #6b7280;
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-block span {
            color: #1f2937;
            font-weight: 500;
        }
        
        .confirm-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            flex: 1;
            padding: 16px 24px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            text-decoration: none;
        }
        
        .btn-cancel {
            background: #f3f4f6;
            color: #4b5563;
        }
        
        .btn-cancel:hover {
            background: #e5e7eb;
            color: #1f2937;
        }
        
        .btn-pay {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-pay:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-pay:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        
        .warning-note {
            background: #fef3c7;
            border: 1px solid #fcd34d;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        
        .warning-note i {
            color: #f59e0b;
            font-size: 18px;
            margin-top: 2px;
        }
        
        .warning-note-content {
            font-size: 13px;
            color: #92400e;
            line-height: 1.5;
        }
        
        .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .btn-pay.loading .spinner {
            display: inline-block;
        }
        
        .btn-pay.loading .btn-text {
            display: none;
        }
    </style>
</head>
<body>
    <div class="confirm-container">
        <div class="confirm-header">
            <h1><i class="fas fa-receipt"></i> Confirm Your Order</h1>
            <p>Please review your order before proceeding to payment</p>
            <div class="paymongo-badge">
                <i class="fas fa-shield-alt"></i>
                Secured by PayMongo
            </div>
        </div>
        
        <div class="confirm-body">
            <div class="warning-note">
                <i class="fas fa-info-circle"></i>
                <div class="warning-note-content">
                    <strong>Important:</strong> You will be redirected to PayMongo's secure payment page. 
                    Please do not close this window until the payment is complete.
                </div>
            </div>
            
            <h3 class="section-title"><i class="fas fa-shopping-bag"></i> Order Items</h3>
            <div class="order-items">
                <?php 
                $subtotal = 0;
                for($i=1; $i<=count($arr_cart_p_id); $i++): 
                    $item_total = $arr_cart_p_current_price[$i] * $arr_cart_p_qty[$i];
                    $subtotal += $item_total;
                ?>
                <div class="order-item">
                    <img src="<?php echo BASE_URL; ?>assets/uploads/<?php echo $arr_cart_p_featured_photo[$i]; ?>" 
                         alt="<?php echo htmlspecialchars($arr_cart_p_name[$i]); ?>">
                    <div class="order-item-details">
                        <div class="order-item-name"><?php echo htmlspecialchars($arr_cart_p_name[$i]); ?></div>
                        <div class="order-item-meta">
                            <?php if($arr_cart_size_name[$i]): ?>Size: <?php echo htmlspecialchars($arr_cart_size_name[$i]); ?><?php endif; ?>
                            <?php if($arr_cart_color_name[$i]): ?> | Color: <?php echo htmlspecialchars($arr_cart_color_name[$i]); ?><?php endif; ?>
                            | Qty: <?php echo $arr_cart_p_qty[$i]; ?>
                        </div>
                    </div>
                    <div class="order-item-price">₱<?php echo number_format($item_total, 2); ?></div>
                </div>
                <?php endfor; ?>
            </div>
            
            <h3 class="section-title"><i class="fas fa-calculator"></i> Order Summary</h3>
            <div class="order-summary">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>₱<?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span>₱<?php echo number_format($amount - $subtotal, 2); ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total Amount</span>
                    <span>₱<?php echo number_format($amount, 2); ?></span>
                </div>
            </div>
            
            <h3 class="section-title"><i class="fas fa-user"></i> Customer Information</h3>
            <div class="customer-info">
                <div class="customer-info-grid">
                    <div class="info-block">
                        <label>Name</label>
                        <span><?php echo htmlspecialchars($_SESSION['customer']['cust_name']); ?></span>
                    </div>
                    <div class="info-block">
                        <label>Email</label>
                        <span><?php echo htmlspecialchars($_SESSION['customer']['cust_email']); ?></span>
                    </div>
                    <div class="info-block">
                        <label>Shipping Address</label>
                        <span><?php echo htmlspecialchars($_SESSION['customer']['cust_s_address'] . ', ' . $_SESSION['customer']['cust_s_city']); ?></span>
                    </div>
                    <div class="info-block">
                        <label>Phone</label>
                        <span><?php echo htmlspecialchars($_SESSION['customer']['cust_s_phone']); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="confirm-actions">
                <button type="button" class="btn btn-cancel" id="cancelBtn" onclick="cancelPayment()">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <form action="<?php echo BASE_URL; ?>payment/paymongo/init.php" method="post" id="payNowForm" style="flex: 1; display: flex;">
                    <?php $csrf->echoInputField(); ?>
                    <input type="hidden" name="amount" value="<?php echo $amount; ?>">
                    <button type="submit" class="btn btn-pay" id="payNowBtn">
                        <span class="btn-text"><i class="fas fa-lock"></i> Pay Now - ₱<?php echo number_format($amount, 2); ?></span>
                        <span class="spinner"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        document.getElementById('payNowForm').addEventListener('submit', function(e) {
            var btn = document.getElementById('payNowBtn');
            btn.classList.add('loading');
            btn.disabled = true;
        });
        
        function cancelPayment() {
            var cancelBtn = document.getElementById('cancelBtn');
            cancelBtn.disabled = true;
            cancelBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Cancelling...';
            
            // Send AJAX request to cancel the payment
            fetch('<?php echo BASE_URL; ?>payment/paymongo/confirm.php?action=cancel&ajax=1', {
                method: 'GET',
                credentials: 'same-origin'
            })
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                if(data.success) {
                    // Redirect to payment cancel page
                    window.location.href = '<?php echo BASE_URL; ?>payment_cancel.php';
                }
            })
            .catch(function(error) {
                // On error, still redirect to cancel page
                window.location.href = '<?php echo BASE_URL; ?>payment_cancel.php';
            });
        }
    </script>
</body>
</html>
