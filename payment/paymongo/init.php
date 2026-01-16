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

    // Insert a local payment record (pending) - orders will be created after successful paymongo confirmation
    $statement = $pdo->prepare("INSERT INTO tbl_payment (
                            customer_id,
                            customer_name,
                            customer_email,
                            payment_date,
                            txnid,
                            paid_amount,
                            payment_method,
                            payment_status,
                            shipping_status,
                            payment_id
                        ) VALUES (?,?,?,?,?,?,?,?,?,?)");
    $statement->execute(array(
                            $_SESSION['customer']['cust_id'],
                            $_SESSION['customer']['cust_name'],
                            $_SESSION['customer']['cust_email'],
                            $payment_date,
                            '',
                            $_POST['amount'],
                            'PayMongo',
                            'Pending',
                            'Pending',
                            $local_payment_id
                        ));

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
