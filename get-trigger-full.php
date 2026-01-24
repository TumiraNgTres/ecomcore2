<?php
require_once('admin/inc/config.php');
$stmt = $pdo->prepare("SHOW CREATE TRIGGER trg_update_conv");
$stmt->execute();
$trigger = $stmt->fetch(PDO::FETCH_ASSOC);
if ($trigger) {
    file_put_contents('trigger_definition.txt', $trigger['SQL Original Statement']);
    echo "Trigger definition saved to trigger_definition.txt";
} else {
    echo "Trigger not found";
}
?>
