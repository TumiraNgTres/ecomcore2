<?php require_once('header.php'); ?>

<div class="page">
    <div class="container">
        <div class="row">            
            <div class="col-md-12">
                <div class="user-content" style="text-align: center; padding: 50px 0;">
                    <div style="background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 30px; border-radius: 5px; margin-bottom: 20px;">
                        <i class="fa fa-times-circle" style="font-size: 60px; margin-bottom: 20px;"></i>
                        <h3 style="margin-top: 20px;">Payment Cancelled</h3>
                        <p style="font-size: 16px; margin-top: 15px;">
                            You have cancelled the payment process. No charges have been made to your account.
                        </p>
                    </div>
                    
                    <div style="margin-top: 30px;">
                        <a href="cart.php" class="btn btn-primary btn-lg" style="margin: 5px;">
                            <i class="fa fa-shopping-cart"></i> Return to Cart
                        </a>
                        <a href="index.php" class="btn btn-default btn-lg" style="margin: 5px;">
                            <i class="fa fa-home"></i> Continue Shopping
                        </a>
                    </div>
                    
                    <div style="margin-top: 30px;">
                        <p style="color: #666;">
                            Need help? <a href="contact.php">Contact our support team</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>
