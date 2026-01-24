<?php
/**
 * Debug Quick Reply Matching
 */
require_once('admin/inc/config.php');

echo "<h1>🔍 Debug Quick Reply Matching</h1>";
echo "<style>body{font-family:Arial;max-width:900px;margin:20px auto;padding:20px;} .match{color:green;font-weight:bold;} .nomatch{color:#999;}</style>";

// Get test message
$testMessage = isset($_GET['msg']) ? $_GET['msg'] : 'shipping';

echo "<form method='GET'>";
echo "<input type='text' name='msg' value='" . htmlspecialchars($testMessage) . "' style='width:300px; padding:8px;'>";
echo " <button type='submit'>Test Message</button>";
echo "</form>";

echo "<h2>Testing: \"" . htmlspecialchars($testMessage) . "\"</h2>";

// Get all quick replies
$stmt = $pdo->query("SELECT * FROM tbl_quick_replies WHERE is_active = 1 ORDER BY reply_id");
$replies = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<p>Total quick replies in database: <strong>" . count($replies) . "</strong></p>";

$messageLower = strtolower($testMessage);
$matchFound = false;
$matchedReply = null;

echo "<h3>Checking all quick replies:</h3>";
echo "<table border='1' cellpadding='5' style='width:100%; border-collapse:collapse;'>";
echo "<tr style='background:#f0f0f0'><th>ID</th><th>Category</th><th>Keywords</th><th>Match?</th></tr>";

foreach ($replies as $reply) {
    $keywords = json_decode($reply['trigger_keywords'], true);
    $keywordStr = implode(', ', $keywords ?: []);
    
    $thisMatched = false;
    $matchedKeyword = '';
    
    if ($keywords) {
        foreach ($keywords as $keyword) {
            if (stripos($messageLower, strtolower($keyword)) !== false) {
                $thisMatched = true;
                $matchedKeyword = $keyword;
                if (!$matchFound) {
                    $matchFound = true;
                    $matchedReply = $reply;
                }
                break;
            }
        }
    }
    
    $matchClass = $thisMatched ? 'match' : 'nomatch';
    $matchText = $thisMatched ? "✓ MATCH ('{$matchedKeyword}')" : "No";
    
    echo "<tr class='$matchClass'>";
    echo "<td>{$reply['reply_id']}</td>";
    echo "<td>{$reply['category']}</td>";
    echo "<td><code style='font-size:11px;'>$keywordStr</code></td>";
    echo "<td>$matchText</td>";
    echo "</tr>";
}
echo "</table>";

if ($matchedReply) {
    echo "<h3 class='match'>✓ Would respond with:</h3>";
    echo "<div style='background:#d4edda; padding:15px; border-radius:8px; margin:10px 0;'>";
    echo "<strong>Category:</strong> " . $matchedReply['category'] . "<br><br>";
    echo nl2br(htmlspecialchars($matchedReply['reply_message']));
    echo "</div>";
} else {
    echo "<h3>No quick reply match - would try OpenAI</h3>";
}

// Check if shipping exists
echo "<h3>Quick Check: Does 'shipping' category exist?</h3>";
$stmt = $pdo->query("SELECT * FROM tbl_quick_replies WHERE category = 'shipping'");
$shipping = $stmt->fetch(PDO::FETCH_ASSOC);
if ($shipping) {
    echo "<p class='match'>✓ Yes! Shipping quick reply exists.</p>";
    echo "<p>Keywords: <code>" . $shipping['trigger_keywords'] . "</code></p>";
} else {
    echo "<p style='color:red;'>✗ NO! Shipping quick reply NOT in database.</p>";
    echo "<p><strong>Run <a href='add-quick-replies.php'>add-quick-replies.php</a> first!</strong></p>";
}
?>
