<?php
// Quick fix script to add missing shop_slug column
require_once('inc/config.php');

echo "<h2>🔧 Fixing Shop Slug Column</h2>";

try {
    // Check if shop_slug column exists
    $statement = $pdo->prepare("SHOW COLUMNS FROM tbl_shop LIKE 'shop_slug'");
    $statement->execute();
    $column_exists = $statement->rowCount() > 0;
    
    if(!$column_exists) {
        echo "<p>❌ shop_slug column not found. Adding it now...</p>";
        
        // Add shop_slug column
        $pdo->exec("ALTER TABLE `tbl_shop` ADD COLUMN `shop_slug` varchar(255) DEFAULT NULL AFTER `shop_name`");
        echo "<p>✅ Added shop_slug column</p>";
        
        // Add unique index
        $pdo->exec("ALTER TABLE `tbl_shop` ADD UNIQUE KEY `shop_slug` (`shop_slug`)");
        echo "<p>✅ Added unique index for shop_slug</p>";
        
        // Update existing shops with default slugs
        $pdo->exec("UPDATE `tbl_shop` SET `shop_slug` = LOWER(REPLACE(REPLACE(shop_name, ' ', '-'), '--', '-')) WHERE `shop_slug` IS NULL");
        echo "<p>✅ Updated existing shops with default slugs</p>";
        
        echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
        echo "<h3>✅ Fix Complete!</h3>";
        echo "<p>The shop_slug column has been added successfully. You can now use the shop management system without errors.</p>";
        echo "</div>";
        
    } else {
        echo "<p>✅ shop_slug column already exists. No fix needed.</p>";
    }
    
    // Show current shop data
    echo "<h3>📊 Current Shop Data:</h3>";
    $statement = $pdo->prepare("SELECT shop_id, seller_id, shop_name, shop_slug FROM tbl_shop");
    $statement->execute();
    $shops = $statement->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($shops) > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Shop ID</th><th>Seller ID</th><th>Shop Name</th><th>Shop Slug</th></tr>";
        foreach($shops as $shop) {
            echo "<tr>";
            echo "<td>" . $shop['shop_id'] . "</td>";
            echo "<td>" . $shop['seller_id'] . "</td>";
            echo "<td>" . $shop['shop_name'] . "</td>";
            echo "<td>" . ($shop['shop_slug'] ? $shop['shop_slug'] : '<em>NULL</em>') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No shops found in database.</p>";
    }
    
} catch(Exception $e) {
    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h3>❌ Error:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "<hr>";
echo "<p><a href='shop.php'>← Back to Shop Management</a></p>";
echo "<p><strong>Note:</strong> You can delete this file after the fix is complete.</p>";
?>
