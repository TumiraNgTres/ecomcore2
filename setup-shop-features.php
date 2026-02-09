<?php
/**
 * Shop Features Database Setup
 * Creates followers table and updates schema for shop statistics
 */
require_once('admin/inc/config.php');

echo "<h1>🏪 Shop Features Database Setup</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 20px; }
    .success { color: green; }
    .error { color: red; }
    .info { color: blue; }
</style>";

$errors = [];
$success = [];

try {
    // 1. Create tbl_shop_followers table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `tbl_shop_followers` (
          `follow_id` int(11) NOT NULL AUTO_INCREMENT,
          `shop_id` int(11) NOT NULL,
          `seller_id` int(11) NOT NULL,
          `cust_id` int(11) NOT NULL,
          `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`follow_id`),
          UNIQUE KEY `unique_follow` (`shop_id`, `cust_id`),
          KEY `idx_shop` (`shop_id`),
          KEY `idx_seller` (`seller_id`),
          KEY `idx_customer` (`cust_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $success[] = "✓ Created tbl_shop_followers";

    // 2. Check if created_at column exists in tbl_seller, add if not
    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM tbl_seller LIKE 'created_at'");
        if ($stmt->rowCount() == 0) {
            $pdo->exec("ALTER TABLE tbl_seller ADD COLUMN `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP");
            $success[] = "✓ Added created_at column to tbl_seller";
        } else {
            $success[] = "✓ tbl_seller.created_at already exists";
        }
    } catch (PDOException $e) {
        $errors[] = "Could not check/add created_at to tbl_seller: " . $e->getMessage();
    }

    // 3. Check if last_active column exists in tbl_seller (for online status)
    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM tbl_seller LIKE 'last_active'");
        if ($stmt->rowCount() == 0) {
            $pdo->exec("ALTER TABLE tbl_seller ADD COLUMN `last_active` timestamp NULL DEFAULT NULL");
            $success[] = "✓ Added last_active column to tbl_seller";
        } else {
            $success[] = "✓ tbl_seller.last_active already exists";
        }
    } catch (PDOException $e) {
        $errors[] = "Could not check/add last_active to tbl_seller: " . $e->getMessage();
    }

    // 3. Check if created_at column exists in tbl_shop, add if not
    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM tbl_shop LIKE 'created_at'");
        if ($stmt->rowCount() == 0) {
            $pdo->exec("ALTER TABLE tbl_shop ADD COLUMN `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP");
            $success[] = "✓ Added created_at column to tbl_shop";
        } else {
            $success[] = "✓ tbl_shop.created_at already exists";
        }
    } catch (PDOException $e) {
        $errors[] = "Could not check/add created_at to tbl_shop: " . $e->getMessage();
    }

} catch (PDOException $e) {
    $errors[] = "Database Error: " . $e->getMessage();
}

// Display results
echo "<h2>Setup Results</h2>";

if (!empty($success)) {
    echo "<h3 class='success'>Successful Operations:</h3>";
    echo "<ul>";
    foreach ($success as $msg) {
        echo "<li class='success'>$msg</li>";
    }
    echo "</ul>";
}

if (!empty($errors)) {
    echo "<h3 class='error'>Errors:</h3>";
    echo "<ul>";
    foreach ($errors as $msg) {
        echo "<li class='error'>$msg</li>";
    }
    echo "</ul>";
} else {
    echo "<h3 class='success'>✅ All operations completed successfully!</h3>";
}

// Verify tables
echo "<h2>Table Verification</h2>";
echo "<ul>";

try {
    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM tbl_shop_followers");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<li class='success'>✓ tbl_shop_followers - OK ({$row['cnt']} rows)</li>";
} catch (PDOException $e) {
    echo "<li class='error'>✗ tbl_shop_followers - " . $e->getMessage() . "</li>";
}

echo "</ul>";

echo "<h2>Next Steps</h2>";
echo "<p>The shop pages now support:</p>";
echo "<ul>";
echo "<li>Seller statistics (ratings, products, response rate/time)</li>";
echo "<li>Follow/Unfollow functionality</li>";
echo "<li>Chat with seller button</li>";
echo "</ul>";
echo "<p><a href='index.php'>Return to Homepage</a></p>";
?>
