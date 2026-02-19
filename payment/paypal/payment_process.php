<?php
ob_start();
session_start();
require_once('../../admin/inc/config.php');

$error_message = '';

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
	$paypal_email = $row['paypal_email'];
}

$return_url = BASE_URL . 'payment_success.php';
$cancel_url = BASE_URL . 'payment_cancel.php';
$notify_url = BASE_URL . 'payment/paypal/verify_process.php';

$item_name = 'Product Item(s)';
$item_amount = $_POST['final_total'];
$item_number = time();

$payment_date = date('Y-m-d H:i:s');

// Check if paypal request or response
if (!isset($_POST["txn_id"]) && !isset($_POST["txn_type"])){
	$querystring = '';
	
	// Firstly Append paypal account to querystring
	$querystring .= "?business=".urlencode($paypal_email)."&";
	$querystring .= "cmd=_xclick&";
	
	// Append amount& currency (PHP) to quersytring so it cannot be edited in html
	
	//The item name and amount can be brought in dynamically by querying the $_POST['item_number'] variable.
	$querystring .= "item_name=".urlencode($item_name)."&";
	$querystring .= "amount=".urlencode($item_amount)."&";
	$querystring .= "item_number=".urlencode($item_number)."&";
	$querystring .= "currency_code=PHP&";
	
	//loop for posted values and append to querystring
	foreach($_POST as $key => $value){
		$value = urlencode(stripslashes($value));
		$querystring .= "$key=$value&";
	}
	
	// Append paypal return addresses
	$querystring .= "return=".urlencode(stripslashes($return_url))."&";
	$querystring .= "cancel_return=".urlencode(stripslashes($cancel_url))."&";
	$querystring .= "notify_url=".urlencode($notify_url);
	
	// Append querystring with custom field
	//$querystring .= "&custom=".USERID;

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
                        cancellation_reason,
                        delivery_status,
                        delivery_confirmed_at,
						payment_id,
                        voucher_id,
                        voucher_discount
						) 
						VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
	$sql = $statement->execute(array(
						$_SESSION['customer']['cust_id'],
						$_SESSION['customer']['cust_name'],
						$_SESSION['customer']['cust_email'],
						$payment_date,
						'',
						$item_amount,
						'',
						'',
						'',
						'',
						'',
						'PayPal',
						'Pending',
						'Pending',
                        null,
                        'Pending',
                        null,
						$item_number,
                        $voucher_id,
                        $voucher_discount
					));

    // Update voucher usage if voucher was applied
    if($voucher_id && $sql) {
        try {
            // Update voucher used_count
            $stmt = $pdo->prepare("UPDATE tbl_vouchers SET used_count = used_count + 1 WHERE voucher_id = ?");
            $stmt->execute([$voucher_id]);
            
            // Update customer voucher times_used
            $stmt = $pdo->prepare("UPDATE tbl_customer_vouchers SET times_used = times_used + 1 WHERE cust_id = ? AND voucher_id = ?");
            $stmt->execute([$_SESSION['customer']['cust_id'], $voucher_id]);
            
            // Record voucher redemption
            $stmt = $pdo->prepare("INSERT INTO tbl_voucher_redemptions (voucher_id, cust_id, payment_id, discount_amount, redeemed_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->execute([$voucher_id, $_SESSION['customer']['cust_id'], $item_number, $voucher_discount]);
            
            // Clear applied voucher from session
            unset($_SESSION['applied_voucher']);
        } catch(PDOException $e) {
            error_log('Voucher usage tracking error: ' . $e->getMessage());
        }
    }

	if($sql){
		// Redirect to paypal
		header('Location: ' . $paypal_url . $querystring);
		exit();
	}

	$i=0;
    foreach($_SESSION['cart_p_id'] as $key => $value) 
    {
        $i++;
        $arr_cart_p_id[$i] = $value;
    }

	$i=0;
    foreach($_SESSION['cart_p_name'] as $key => $value) 
    {
        $i++;
        $arr_cart_p_name[$i] = $value;
    }

    $i=0;
    foreach($_SESSION['cart_size_name'] as $key => $value) 
    {
        $i++;
        $arr_cart_size_name[$i] = $value;
    }

   	$i=0;
    foreach($_SESSION['cart_color_name'] as $key => $value) 
    {
        $i++;
        $arr_cart_color_name[$i] = $value;
    }

    $i=0;
    foreach($_SESSION['cart_p_qty'] as $key => $value) 
    {
        $i++;
        $arr_cart_p_qty[$i] = $value;
    }

    $i=0;
    foreach($_SESSION['cart_p_current_price'] as $key => $value) 
    {
        $i++;
        $arr_cart_p_current_price[$i] = $value;
    }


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
		$sql = $statement->execute(array(
						$arr_cart_p_id[$i],
						$arr_cart_p_name[$i],
						$arr_cart_size_name[$i],
						$arr_cart_color_name[$i],
						$arr_cart_p_qty[$i],
						$arr_cart_p_current_price[$i],
						$item_number
					));

		// DO NOT update stock here - wait for PayPal confirmation
		// Stock will be updated in verify_process.php after payment is verified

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
                    $item_number,
                    $arr_cart_p_name[$i],
                    $arr_cart_p_qty[$i]
                );
                $notifiedSellers[] = $product['seller_id'];
            }
        }
        
        // Notify admin for high-value orders (≥5000)
        $orderTotal = floatval($item_amount);
        $notificationManager->notifyAdminHighValueOrder(
            $item_number,
            $orderTotal,
            $_SESSION['customer']['cust_name']
        );
        
        // Notify customer about order confirmation
        $notificationManager->notifyOrderConfirmation(
            $_SESSION['customer']['cust_id'],
            $item_number,
            $orderTotal
        );
    } catch (Exception $e) {
        error_log('Notification Error: ' . $e->getMessage());
    }

	// PayPal URL - use sandbox for testing
	$paypal_url = 'https://www.sandbox.paypal.com/cgi-bin/webscr';
	// For live: $paypal_url = 'https://www.paypal.com/cgi-bin/webscr';
	
	if($sql){
		// Redirect to paypal
		header('Location: ' . $paypal_url . $querystring);
		exit();
	}
	
} else {

	// Response from Paypal

	// read the post from PayPal system and add 'cmd'
	$req = 'cmd=_notify-validate';
	foreach ($_POST as $key => $value) {
		$value = urlencode(stripslashes($value));
		$value = preg_replace('/(.*[^%^0^D])(%0A)(.*)/i','${1}%0D%0A${3}',$value);// IPN fix
		$req .= "&$key=$value";
	}
	
	// assign posted variables to local variables
	$data['item_name']			= $_POST['item_name'];
	$data['item_number'] 		= $_POST['item_number'];
	$data['payment_status'] 	= $_POST['payment_status'];
	$data['payment_amount'] 	= $_POST['mc_gross'];
	$data['payment_currency']	= $_POST['mc_currency'];
	$data['txn_id']			    = $_POST['txn_id'];
	$data['receiver_email'] 	= $_POST['receiver_email'];
	$data['payer_email'] 		= $_POST['payer_email'];
	$data['custom'] 			= $_POST['custom'];
		
	// post back to PayPal system to validate
	$header = "POST /cgi-bin/webscr HTTP/1.0\r\n";
	$header .= "Content-Type: application/x-www-form-urlencoded\r\n";
	$header .= "Content-Length: " . strlen($req) . "\r\n\r\n";
	
	$fp = fsockopen ('ssl://www.paypal.com', 443, $errno, $errstr, 30);
	
	if (!$fp) {
		// HTTP ERROR
		
	} else {
		fputs($fp, $header . $req);
		while (!feof($fp)) {
			$res = fgets ($fp, 1024);
			if (strcmp($res, "VERIFIED") == 0) {
				
				// Used for debugging
				// mail('user@domain.com', 'PAYPAL POST - VERIFIED RESPONSE', print_r($post, true));
				
			
			} else if (strcmp ($res, "INVALID") == 0) {
			

				// PAYMENT INVALID & INVESTIGATE MANUALY!
				// E-mail admin or alert user
				
				// Used for debugging
				//@mail("user@domain.com", "PAYPAL DEBUGGING", "Invalid Response<br />data = <pre>".print_r($post, true)."</pre>");
			}
		}
	fclose ($fp);
	}
}