<?php
/**
 * Debug script for messaging system
 * Access this via browser to check if tables exist and test functionality
 */
session_start();
require_once('admin/inc/config.php');

echo "<h1>🔧 Messaging System Diagnostic</h1>";
echo "<style>
body { font-family: Arial, sans-serif; max-width: 1000px; margin: 20px auto; padding: 20px; }
.success { color: green; }
.error { color: red; }
.info { color: blue; }
table { border-collapse: collapse; width: 100%; margin: 10px 0; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background: #f5f5f5; }
</style>";

// Check if tables exist
$tables = [
    'tbl_conversations',
    'tbl_messages', 
    'tbl_ai_chatbot_settings',
    'tbl_ai_knowledge_base',
    'tbl_quick_replies'
];

echo "<h2>1. Database Tables Check</h2>";
echo "<ul>";
$allTablesExist = true;
foreach ($tables as $table) {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM $table");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<li class='success'>✓ $table - EXISTS ({$row['cnt']} rows)</li>";
    } catch (PDOException $e) {
        echo "<li class='error'>✗ $table - MISSING!</li>";
        $allTablesExist = false;
    }
}
echo "</ul>";

if (!$allTablesExist) {
    echo "<p class='error'><strong>⚠️ Some tables are missing. <a href='setup-messaging.php'>Run Setup First</a></strong></p>";
}

// Check session
echo "<h2>2. Session Check</h2>";
if (isset($_SESSION['customer'])) {
    echo "<p class='success'>✓ Customer logged in: <strong>" . htmlspecialchars($_SESSION['customer']['cust_name']) . "</strong> (ID: " . $_SESSION['customer']['cust_id'] . ")</p>";
    $customerId = $_SESSION['customer']['cust_id'];
} else {
    echo "<p class='error'>✗ No customer session. <a href='login.php'>Please login as a customer first.</a></p>";
    $customerId = null;
}

// Check sellers in database
echo "<h2>3. Available Sellers</h2>";
$sellers = [];
try {
    $stmt = $pdo->query("SELECT seller_id, seller_name, seller_email FROM tbl_seller WHERE seller_status = 1 LIMIT 10");
    $sellers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($sellers) {
        echo "<table><tr><th>ID</th><th>Name</th><th>Email</th><th>Action</th></tr>";
        foreach ($sellers as $s) {
            $testUrl = "start-conversation.php?seller_id={$s['seller_id']}&debug=1";
            echo "<tr>
                <td>{$s['seller_id']}</td>
                <td>{$s['seller_name']}</td>
                <td>{$s['seller_email']}</td>
                <td><a href='$testUrl'>Test Start Conversation</a></td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='info'>No active sellers found in database.</p>";
    }
} catch (PDOException $e) {
    echo "<p class='error'>Error: " . $e->getMessage() . "</p>";
}

// Show existing conversations
echo "<h2>4. All Conversations in Database</h2>";
try {
    $stmt = $pdo->query("SELECT c.*, cu.cust_name, s.seller_name 
                         FROM tbl_conversations c 
                         LEFT JOIN tbl_customer cu ON c.customer_id = cu.cust_id
                         LEFT JOIN tbl_seller s ON c.seller_id = s.seller_id
                         ORDER BY c.last_message_at DESC
                         LIMIT 20");
    $convs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($convs) {
        echo "<table><tr><th>ID</th><th>Customer</th><th>Seller</th><th>Subject</th><th>Status</th><th>AI</th><th>Last Message</th><th>View</th></tr>";
        foreach ($convs as $c) {
            $aiStatus = $c['ai_enabled'] ? '✓' : '✗';
            echo "<tr>
                <td>{$c['conversation_id']}</td>
                <td>{$c['cust_name']} (ID:{$c['customer_id']})</td>
                <td>{$c['seller_name']} (ID:{$c['seller_id']})</td>
                <td>" . htmlspecialchars($c['subject'] ?? '-') . "</td>
                <td>{$c['status']}</td>
                <td>$aiStatus</td>
                <td>{$c['last_message_at']}</td>
                <td><a href='messages.php?conversation_id={$c['conversation_id']}'>Customer View</a></td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='info'>No conversations found in database.</p>";
    }
} catch (PDOException $e) {
    echo "<p class='error'>Cannot query conversations: " . $e->getMessage() . "</p>";
}

// Show messages
echo "<h2>5. Recent Messages</h2>";
try {
    $stmt = $pdo->query("SELECT m.*, c.customer_id, c.seller_id 
                         FROM tbl_messages m
                         JOIN tbl_conversations c ON m.conversation_id = c.conversation_id
                         ORDER BY m.created_at DESC
                         LIMIT 20");
    $msgs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($msgs) {
        echo "<table><tr><th>ID</th><th>Conv ID</th><th>Sender</th><th>Content</th><th>AI?</th><th>Read?</th><th>Time</th></tr>";
        foreach ($msgs as $m) {
            $content = htmlspecialchars(substr($m['message_content'], 0, 50));
            if (strlen($m['message_content']) > 50) $content .= '...';
            $aiGen = $m['is_ai_generated'] ? '✓' : '';
            $isRead = $m['is_read'] ? '✓' : '';
            echo "<tr>
                <td>{$m['message_id']}</td>
                <td>{$m['conversation_id']}</td>
                <td>{$m['sender_type']} (ID:{$m['sender_id']})</td>
                <td>$content</td>
                <td>$aiGen</td>
                <td>$isRead</td>
                <td>{$m['created_at']}</td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='info'>No messages found in database.</p>";
    }
} catch (PDOException $e) {
    echo "<p class='error'>Cannot query messages: " . $e->getMessage() . "</p>";
}

// Test MessageManager if customer is logged in
if ($customerId && $allTablesExist) {
    echo "<h2>6. Test MessageManager</h2>";
    require_once('admin/inc/MessageManager.php');
    $mm = new MessageManager($pdo);
    
    echo "<h3>Conversations for Customer ID: $customerId</h3>";
    $convs = $mm->getConversations('customer', $customerId);
    if ($convs) {
        echo "<p class='success'>Found " . count($convs) . " conversations:</p>";
        echo "<pre>" . print_r($convs, true) . "</pre>";
    } else {
        echo "<p class='info'>No conversations found for this customer via MessageManager.</p>";
    }
}

// Quick actions
echo "<h2>7. Quick Actions</h2>";
echo "<ul>";
echo "<li><a href='setup-messaging.php'>Run Database Setup</a></li>";
echo "<li><a href='messages.php'>Go to Customer Messages</a></li>";
echo "<li><a href='seller/messages.php'>Go to Seller Messages</a> (need seller login)</li>";
echo "<li><a href='admin/messages.php'>Go to Admin Messages</a> (need admin login)</li>";
echo "</ul>";

// Manual create conversation
if ($customerId && !empty($sellers)) {
    echo "<h2>8. Manual Create Conversation Test</h2>";
    
    if (isset($_GET['create_conv']) && isset($_GET['to_seller'])) {
        $toSeller = (int)$_GET['to_seller'];
        require_once('admin/inc/MessageManager.php');
        $mm = new MessageManager($pdo);
        
        $convId = $mm->createConversation($customerId, $toSeller, "Test conversation from debug page");
        if ($convId) {
            echo "<p class='success'>✓ Created conversation ID: $convId</p>";
            echo "<p><a href='messages.php?conversation_id=$convId'>Open Conversation</a></p>";
        } else {
            echo "<p class='error'>✗ Failed to create conversation</p>";
        }
    }
    
    echo "<form method='get'>";
    echo "<input type='hidden' name='create_conv' value='1'>";
    echo "Create conversation with seller: <select name='to_seller'>";
    foreach ($sellers as $s) {
        echo "<option value='{$s['seller_id']}'>{$s['seller_name']}</option>";
    }
    echo "</select> ";
    echo "<button type='submit'>Create Conversation</button>";
    echo "</form>";
}
?>
