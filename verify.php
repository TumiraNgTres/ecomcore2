<?php require_once('header.php'); ?>

<?php
if (isset($_GET['email']) && isset($_GET['token'])) {
    $email = $_GET['email'];
    $token = $_GET['token'];

    // fetch the customer by email
    $statement = $pdo->prepare("SELECT * FROM tbl_customer WHERE cust_email = ?");
    $statement->execute(array($email));
    $row = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        header('Location: '.BASE_URL);
        exit;
    }

    // validate token
    if ($token !== $row['cust_token']) {
        header('Location: '.BASE_URL);
        exit;
    }

    // token matches — activate account
    $statement = $pdo->prepare("UPDATE tbl_customer SET cust_token = ?, cust_status = ? WHERE cust_email = ?");
    $statement->execute(array('', 1, $email));

    $success_message = '<p style="color:green;">Your email is verified successfully. You can now login to our website.</p><p><a href="'.BASE_URL.'login.php" style="color:#167ac6;font-weight:bold;">Click here to login</a></p>';
}
?>

<div class="page-banner" style="background-color:#444;">
    <div class="inner">
        <h1>Registration Successful</h1>
    </div>
</div>

<div class="page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="user-content">
                    <?php 
                        echo $error_message;
                        echo $success_message;
                    ?>
                </div>                
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>