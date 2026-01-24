<?php
require_once('admin/inc/config.php');
echo "<h2>All Triggers</h2>";
try {
    $stmt = $pdo->query("SHOW TRIGGERS");
    $triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($triggers as $t) {
        echo "<h3>Trigger: {$t['Trigger']} (on {$t['Table']})</h3>";
        echo "<strong>Statement:</strong><pre>{$t['Statement']}</pre>";
        echo "<hr>";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
