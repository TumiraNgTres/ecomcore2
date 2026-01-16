<?php
// Database test script
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ecommerceweb', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo 'Database connection: SUCCESS' . PHP_EOL . PHP_EOL;

    // Check if tables exist
    $tables = ['tbl_top_category', 'tbl_mid_category', 'tbl_end_category'];
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->prepare('SELECT 1 FROM ' . $table . ' LIMIT 1');
            $stmt->execute();
            echo $table . ': EXISTS' . PHP_EOL;
        } catch (Exception $e) {
            echo $table . ': DOES NOT EXIST - ' . $e->getMessage() . PHP_EOL;
        }
    }

    echo PHP_EOL . 'Testing category data...' . PHP_EOL;

    // Test top categories
    $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM tbl_top_category');
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo 'Top categories: ' . $result['count'] . PHP_EOL;

    if ($result['count'] > 0) {
        $stmt = $pdo->prepare('SELECT * FROM tbl_top_category LIMIT 3');
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo PHP_EOL . 'Sample top categories:' . PHP_EOL;
        foreach ($results as $row) {
            echo $row['tcat_id'] . ' - ' . $row['tcat_name'] . PHP_EOL;
        }

        // Test mid categories for first top category
        $first_tcat = $results[0]['tcat_id'];
        $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM tbl_mid_category WHERE tcat_id = ?');
        $stmt->execute([$first_tcat]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo PHP_EOL . 'Mid categories for tcat_id=' . $first_tcat . ': ' . $result['count'] . PHP_EOL;

        if ($result['count'] > 0) {
            $stmt = $pdo->prepare('SELECT * FROM tbl_mid_category WHERE tcat_id = ? LIMIT 3');
            $stmt->execute([$first_tcat]);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($results as $row) {
                echo '  ' . $row['mcat_id'] . ' - ' . $row['mcat_name'] . PHP_EOL;
            }
        }
    }

    echo PHP_EOL . 'Testing AJAX file...' . PHP_EOL;
    $_POST['id'] = $first_tcat ?? 1;
    ob_start();
    include 'seller/get-mid-category.php';
    $output = ob_get_clean();
    echo 'AJAX output: ' . $output . PHP_EOL;

} catch (Exception $e) {
    echo 'Database error: ' . $e->getMessage() . PHP_EOL;
}
?>
