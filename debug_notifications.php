<?php
/**
 * Debug script to check notifications for a customer
 */
session_start();
include("admin/inc/config.php");
include("admin/inc/NotificationManager.php");

echo "<h2>Notification Debug</h2>";

// Get all customers
$stmt = $pdo->prepare("SELECT cust_id, cust_name, cust_email, cust_status FROM tbl_customer ORDER BY cust_id DESC LIMIT 10");
$stmt->execute();
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>Recent Customers:</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Status</th></tr>";
foreach ($customers as $c) {
    echo "<tr>";
    echo "<td>{$c['cust_id']}</td>";
    echo "<td>{$c['cust_name']}</td>";
    echo "<td>{$c['cust_email']}</td>";
    echo "<td>" . ($c['cust_status'] == 1 ? 'Active' : 'Inactive') . "</td>";
    echo "</tr>";
}
echo "</table>";

// Get all notifications
$stmt = $pdo->prepare("SELECT * FROM tbl_notifications WHERE user_type='customer' ORDER BY notification_id DESC LIMIT 20");
$stmt->execute();
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>Recent Customer Notifications:</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>User ID</th><th>Type</th><th>Title</th><th>Message</th><th>Created At</th></tr>";
foreach ($notifications as $n) {
    echo "<tr>";
    echo "<td>{$n['notification_id']}</td>";
    echo "<td>{$n['user_id']}</td>";
    echo "<td>{$n['type']}</td>";
    echo "<td>{$n['title']}</td>";
    echo "<td>{$n['message']}</td>";
    echo "<td>{$n['created_at']}</td>";
    echo "</tr>";
}
echo "</table>";

// Test creating a notification manually
echo "<h3>Testing Manual Notification Creation:</h3>";
$testCustomerId = $customers[0]['cust_id'] ?? 1;
$testCustomerName = $customers[0]['cust_name'] ?? 'Test User';

$notificationManager = new NotificationManager($pdo);
$result = $notificationManager->notifyCustomerRegistrationApproved($testCustomerId, $testCustomerName);

if ($result) {
    echo "<p style='color: green;'>✓ Notification created successfully with ID: $result</p>";
} else {
    echo "<p style='color: red;'>✗ Failed to create notification</p>";
}

// Check the notification again
$stmt = $pdo->prepare("SELECT * FROM tbl_notifications WHERE notification_id = ?");
$stmt->execute([$result]);
$newNotif = $stmt->fetch(PDO::FETCH_ASSOC);

if ($newNotif) {
    echo "<p>New notification details:</p>";
    echo "<pre>" . print_r($newNotif, true) . "</pre>";
}

echo "<hr>";
echo "<p><strong>To test:</strong> Login as customer ID $testCustomerId ({$customers[0]['cust_email']}) and check the notification bell.</p>";
?>
