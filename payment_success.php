<?php 
require_once('header.php'); 


// PayMongo payment verification
if(isset($_SESSION['paymongo_link_id']) && isset($_SESSION['paymongo_local_payment_id'])) {
    require_once __DIR__ . '/vendor/autoload.php';


    $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    $paymongo_secret = $result[0]['paymongo_secret'];

    $link_id = $_SESSION['paymongo_link_id'];
    $local_payment_id = $_SESSION['paymongo_local_payment_id'];

    $client = new \Paymongo\PaymongoClient($paymongo_secret);
    $http = new \Paymongo\HttpClient($paymongo_secret);
    $url = $client->apiBaseUrl . '/' . $client->apiVersion . '/links/' . $link_id;

    try {
        $apiResource = $http->request([
            'method' => 'GET',
            'url' => $url
        ]);

        $attributes = $apiResource->attributes;
        $payments = isset($attributes['payments']) ? $attributes['payments'] : [];

        if(!empty($payments)) {
            $pay = $payments[0];
            $pay_id = isset($pay['id']) ? $pay['id'] : '';
            $status = isset($pay['status']) ? $pay['status'] : '';

            if(strtolower($status) == 'paid' || strtolower($status) == 'succeeded') {
                // Update local payment record
                $statement = $pdo->prepare("UPDATE tbl_payment SET txnid=?, payment_status=? WHERE payment_id=?");
                $statement->execute(array($pay_id, 'Completed', $local_payment_id));

                // Create orders and update stock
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
            }
        }

    } catch(Exception $e) {
        // Redirect to cancel page if there's an error verifying payment
        header('Location: ' . BASE_URL . 'payment_cancel.php');
        exit;
    }

    // Unset PayMongo session variables after processing
    unset($_SESSION['paymongo_link_id']);
    unset($_SESSION['paymongo_local_payment_id']);
}

require_once('seller/inc/cart-tracking.php');
$customer_id = isset($_SESSION['customer']['cust_id']) ? $_SESSION['customer']['cust_id'] : null;
recoverCart($pdo, session_id(), $customer_id);

// Clear cart after successful payment
if (isset($_SESSION['cart_p_id'])) {
    
    //
    $customer_data = null;
    if(isset($_SESSION['customer'])) {
        $customer_data = $_SESSION['customer'];
    }


    unset($_SESSION['cart_p_id']);
    unset($_SESSION['cart_size_id']);
    unset($_SESSION['cart_size_name']);
    unset($_SESSION['cart_color_id']);
    unset($_SESSION['cart_color_name']);
    unset($_SESSION['cart_p_qty']);
    unset($_SESSION['cart_p_current_price']);
    unset($_SESSION['cart_p_name']);
    unset($_SESSION['cart_p_featured_photo']);

    
    session_destroy();
    session_start();

    if($customer_data) {
        $_SESSION['customer'] = $customer_data;
    }
}
?>

<div class="page">
    <div class="container">
        <div class="row">            
            <div class="col-md-12">
                <div class="user-content" style="text-align: center; padding: 50px 0;">
                    <div style="background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 30px; border-radius: 5px; margin-bottom: 20px;">
                        <i class="fa fa-check-circle" style="font-size: 60px; margin-bottom: 20px;"></i>
                        <h3 style="margin-top:20px;"><?php echo LANG_VALUE_121; ?></h3>
                        <p style="font-size: 16px; margin-top: 15px;">
                            Thank you for your order! Your payment has been processed successfully.
                        </p>
                    </div>
                    
                    <div style="margin-top: 30px;">
                        <a href="dashboard.php" class="btn btn-success btn-lg" style="margin: 5px;">
                            <i class="fa fa-user"></i> <?php echo LANG_VALUE_91; ?>
                        </a>
                        <a href="index.php" class="btn btn-primary btn-lg" style="margin: 5px;">
                            <i class="fa fa-shopping-cart"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
