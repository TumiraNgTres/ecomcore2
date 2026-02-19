<?php
ob_start();
session_start();
include("../../admin/inc/config.php");
include("../../admin/inc/functions.php");
include("../../admin/inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();

require_once __DIR__ . '/../../vendor/autoload.php';


$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$paymongo_secret = $result[0]['paymongo_secret'];


if( !isset($_REQUEST['msg']) ) {
    $csrf->verifyRequest();

    $payment_date = date('Y-m-d H:i:s');
    $local_payment_id = time();

    // Get voucher info from SESSION
    $voucher_id = null;
    $voucher_discount = 0;
    
    if(isset($_SESSION['applied_voucher'])) {
        $voucher_id = $_SESSION['applied_voucher']['voucher_id'];
        $voucher_discount = $_SESSION['applied_voucher']['discount_amount'];
    }

    $statement = $pdo->prepare("INSERT INTO tbl_payment (
                            customer_id,
                            customer_name,
                            customer_email,
                            payment_date,
                            txnid,
                            paid_amount,
                            card_number,
                            card_cvv,
                            card_month,
                            card_year,
                            bank_transaction_info,
                            payment_method,
                            payment_status,
                            shipping_status,
                            payment_id,
                            voucher_id,
                            voucher_discount
                        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $statement->execute(array(
                            $_SESSION['customer']['cust_id'],
                            $_SESSION['customer']['cust_name'],
                            $_SESSION['customer']['cust_email'],
                            $payment_date,
                            '',
                            $_POST['amount'],
                            '', // card_number - not used for PayMongo hosted checkout
                            '', // card_cvv - not used for PayMongo hosted checkout
                            '', // card_month - not used for PayMongo hosted checkout
                            '', // card_year - not used for PayMongo hosted checkout
                            '', // bank_transaction_info - will be updated after payment confirmation
                            'PayMongo',
                            'Pending',
                            'Pending',
                            $local_payment_id,
                            $voucher_id,
                            $voucher_discount
                        ));

    // Update voucher usage if voucher was applied
    if($voucher_id) {
        try {
            // Update voucher used_count
            $stmt = $pdo->prepare("UPDATE tbl_vouchers SET used_count = used_count + 1 WHERE voucher_id = ?");
            $stmt->execute([$voucher_id]);
            
            // Update customer voucher times_used
            $stmt = $pdo->prepare("UPDATE tbl_customer_vouchers SET times_used = times_used + 1 WHERE cust_id = ? AND voucher_id = ?");
            $stmt->execute([$_SESSION['customer']['cust_id'], $voucher_id]);
            
            // Record voucher redemption
            $stmt = $pdo->prepare("INSERT INTO tbl_voucher_redemptions (voucher_id, cust_id, payment_id, discount_amount, redeemed_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->execute([$voucher_id, $_SESSION['customer']['cust_id'], $local_payment_id, $voucher_discount]);
            
            // Clear applied voucher from session
            unset($_SESSION['applied_voucher']);
        } catch(PDOException $e) {
            error_log('Voucher usage tracking error: ' . $e->getMessage());
        }
    }

    // Save cart items to tbl_order immediately (before PayMongo redirect)
    // This ensures order items are saved even if session is lost during external redirect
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
    $statement = $pdo->prepare("SELECT * FROM tbl_product");
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
    foreach ($result as $row) {
        $i++;
        $arr_p_id[$i] = $row['p_id'];
        $arr_p_qty[$i] = $row['p_qty'];
    }

    for($i=1;$i<=count($arr_cart_p_name);$i++) {
        $statement = $pdo->prepare("INSERT INTO tbl_order (
                        product_id,
                        product_name,
                        size, 
                        color,
                        quantity, 
                        unit_price, 
                        payment_id
                        ) 
                        VALUES (?,?,?,?,?,?,?)");
        $statement->execute(array(
                        $arr_cart_p_id[$i],
                        $arr_cart_p_name[$i],
                        $arr_cart_size_name[$i],
                        $arr_cart_color_name[$i],
                        $arr_cart_p_qty[$i],
                        $arr_cart_p_current_price[$i],
                        $local_payment_id
                    ));

        // Update the stock
        for($j=1;$j<=count($arr_p_id);$j++) {
            if($arr_p_id[$j] == $arr_cart_p_id[$i]) {
                $current_qty = $arr_p_qty[$j];
                break;
            }
        }
        $final_quantity = $current_qty - $arr_cart_p_qty[$i];
        $statement = $pdo->prepare("UPDATE tbl_product SET p_qty=? WHERE p_id=?");
        $statement->execute(array($final_quantity,$arr_cart_p_id[$i]));
    }

    // Send notifications for new orders
    try {
        include_once("../../admin/inc/NotificationManager.php");
        $notificationManager = new NotificationManager($pdo);
        
        // Get unique sellers from the ordered products
        $notifiedSellers = [];
        for($i=1;$i<=count($arr_cart_p_id);$i++) {
            // Get product seller
            $stmt = $pdo->prepare("SELECT p.seller_id, s.seller_name FROM tbl_product p 
                                   LEFT JOIN tbl_seller s ON p.seller_id = s.seller_id 
                                   WHERE p.p_id = ?");
            $stmt->execute([$arr_cart_p_id[$i]]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($product && $product['seller_id'] && !in_array($product['seller_id'], $notifiedSellers)) {
                $notificationManager->notifySellerNewOrder(
                    $product['seller_id'],
                    $local_payment_id,
                    $arr_cart_p_name[$i],
                    $arr_cart_p_qty[$i]
                );
                $notifiedSellers[] = $product['seller_id'];
            }
        }
        
        // Notify admin about new order
        $orderTotal = floatval($_POST['amount']);
        $notificationManager->notifyAdminHighValueOrder(
            $local_payment_id,
            $orderTotal,
            $_SESSION['customer']['cust_name']
        );
        
        // Notify customer about order confirmation
        $notificationManager->notifyOrderConfirmation(
            $_SESSION['customer']['cust_id'],
            $local_payment_id,
            $orderTotal
        );
    } catch (Exception $e) {
        error_log('Notification Error: ' . $e->getMessage());
    }

    // Clear cart session after orders are created (before PayMongo redirect)
    // This ensures cart is emptied even if session is lost during external redirect
    unset($_SESSION['cart_p_id']);
    unset($_SESSION['cart_size_id']);
    unset($_SESSION['cart_size_name']);
    unset($_SESSION['cart_color_id']);
    unset($_SESSION['cart_color_name']);
    unset($_SESSION['cart_p_qty']);
    unset($_SESSION['cart_p_current_price']);
    unset($_SESSION['cart_p_name']);
    unset($_SESSION['cart_p_featured_photo']);

    // Create PayMongo Link (hosted checkout)
    $amount = intval(floatval($_POST['amount']) * 100); // convert to centavos

    $client = new \Paymongo\PaymongoClient($paymongo_secret);
    $http = new \Paymongo\HttpClient($paymongo_secret);
    $url = $client->apiBaseUrl . '/' . $client->apiVersion . '/links';

    $payload = [
        'amount' => $amount,
        'currency' => 'PHP',
        'description' => 'Order #' . $local_payment_id,
        'checkout' => [
            'type' => 'redirect',
            'redirect' => [
                'success' => BASE_URL . 'payment_success.php',
                'failed' => BASE_URL . 'payment_cancel.php'
            ]
        ],
        'metadata' => [
            'local_payment_id' => $local_payment_id
        ]
    ];

    try {
        $apiResource = $http->request([
            'method' => 'POST',
            'url' => $url,
            'params' => $payload
        ]);

        $link_id = $apiResource->id;
        $attributes = $apiResource->attributes;
        $checkout_url = isset($attributes['checkout_url']) ? $attributes['checkout_url'] : null;

        if($link_id && $checkout_url) {
            // store mapping in session so return handler can verify
            $_SESSION['paymongo_link_id'] = $link_id;
            $_SESSION['paymongo_local_payment_id'] = $local_payment_id;

            header('Location: ' . $checkout_url);
            exit;
        } else {
            // fallback: redirect to failed
            header('Location: ' . BASE_URL . 'payment/paymongo/failed.php');
            exit;
        }

    } catch(Exception $e) {
        header('Location: ' . BASE_URL . 'payment/paymongo/failed.php');
        exit;
    }
}
?>
