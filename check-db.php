<?php
require_once('admin/inc/config.php');
echo "<h2>Database Triggers</h2>";
try {
    $stmt = $pdo->query("SHOW TRIGGERS");
    $triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($triggers);
    echo "</pre>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

echo "<h2>Table Schema: tbl_conversations</h2>";
$stmt = $pdo->query("DESCRIBE tbl_conversations");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));

echo "<h2>Table Schema: tbl_messages</h2>";
$stmt = $pdo->query("DESCRIBE tbl_messages");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
