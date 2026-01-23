<?php require_once('header.php'); ?>

<?php
// Fetch published terms
$statement = $pdo->prepare("SELECT * FROM tbl_seller_terms WHERE is_published = 1 LIMIT 1");
$statement->execute();
$terms = $statement->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Seller Terms and Conditions</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    
    <style>
        .terms-container {
            max-width: 900px;
            margin: 20px auto;
            padding: 30px;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        
        .terms-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #3c8dbc;
        }
        
        .terms-header h1 {
            margin: 0 0 10px 0;
            color: #333;
        }
        
        .version-info {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
        }
        
        .terms-content {
            line-height: 1.8;
            color: #333;
        }
        
        .terms-content h2 {
            color: #3c8dbc;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        
        .terms-content h3 {
            color: #555;
            margin-top: 20px;
            margin-bottom: 10px;
        }
        
        .terms-content ul, .terms-content ol {
            margin-left: 20px;
        }
        
        .print-button {
            margin: 20px 0;
            text-align: center;
        }
        
        @media print {
            .print-button {
                display: none;
            }
            .content-wrapper {
                margin: 0;
                padding: 0;
            }
        }
        
        .no-terms-message {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
</head>

<body class="hold-transition skin-blue sidebar-mini">

<section class="content-header">
    <div class="content-header-left">
        <h1>Seller Terms and Conditions</h1>
    </div>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            
            <?php if($terms): ?>
            <div class="print-button">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fa fa-print"></i> Print Terms
                </button>
            </div>
            
            <div class="terms-container">
                <div class="terms-header">
                    <h1><?php echo htmlspecialchars($terms['title']); ?></h1>
                    <div class="version-info">
                        <p><strong>Version:</strong> <?php  echo htmlspecialchars($terms['version_number']); ?></p>
                        <p><strong>Last Updated:</strong> <?php echo date('F d, Y', strtotime($terms['updated_at'])); ?></p>
                    </div>
                </div>
                
                <div class="terms-content">
                    <?php echo $terms['content']; ?>
                </div>
            </div>
            
            <?php else: ?>
            <div class="box box-warning">
                <div class="box-body">
                    <div class="no-terms-message">
                        <i class="fa fa-exclamation-triangle fa-3x" style="color: #f39c12;"></i>
                        <h3>No Terms Available</h3>
                        <p>Seller terms and conditions have not been published yet.</p>
                        <p>Please contact the administrator for more information.</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
        </div>
    </div>
</section>

</body>
</html>

<?php require_once('footer.php'); ?>
