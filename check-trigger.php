<?php
require_once('admin/inc/config.php');
$stmt = $pdo->query("SHOW CREATE TRIGGER trg_update_conv");
print_r($stmt->fetch(PDO::FETCH_ASSOC));
?>
