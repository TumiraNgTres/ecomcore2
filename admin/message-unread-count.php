<?php
session_start();
require_once('inc/config.php');

header('Content-Type: application/json');

if(!isset($_SESSION['user'])) {
    echo json_encode(['count' => 0]);
    exit;
}

// Admin sees total unread count across all conversations
try {
    $stmt = $pdo->query("
        SELECT COUNT(*) as count
        FROM tbl_messages
        WHERE is_read = 0
    ");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode(['count' => (int)$result['count']]);
} catch (PDOException $e) {
    echo json_encode(['count' => 0]);
}
