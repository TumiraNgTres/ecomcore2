<?php
require_once('admin/inc/config.php');
$stmt = $pdo->query("SELECT reply_id, category, trigger_keywords FROM tbl_quick_replies");
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>";
print_r($results);
echo "</pre>";
?>
