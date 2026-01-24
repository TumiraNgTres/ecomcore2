
<?php
/**
 * Fix AI Auto-Disable Issue
 * This script drops any triggers that might be interfering with the AI chatbot
 */
require_once('admin/inc/config.php');

echo "<h1>🚀 Fixing AI Auto-Disable</h1>";
echo "<style>body{font-family:Arial;max-width:800px;margin:40px auto;padding:20px;} .success{color:green} .info{color:blue}</style>";

try {
    // List triggers
    $stmt = $pdo->query("SHOW TRIGGERS LIKE 'tbl_messages'");
    $triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($triggers)) {
        echo "<p class='info'>No triggers found on tbl_messages.</p>";
    } else {
        foreach ($triggers as $t) {
            $name = $t['Trigger'];
            echo "<p>Found trigger: <strong>$name</strong></p>";
            
            // Drop the trigger
            $pdo->exec("DROP TRIGGER IF EXISTS `$name` ");
            echo "<p class='success'>✓ Successfully dropped trigger: $name</p>";
        }
    }
    
    echo "<h2>✅ Fix Applied!</h2>";
    echo "<p>The database triggers that were likely disabling your AI have been removed.</p>";
    echo "<p><strong>Now please test:</strong> Send a message as a customer and see if the AI responds and STAYS enabled.</p>";
    echo "<p><a href='messages.php'>Test in Messages</a></p>";

} catch (PDOException $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}
?>
