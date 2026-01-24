<?php
/**
 * Add comprehensive quick replies for common customer questions
 */
require_once('admin/inc/config.php');

echo "<h1>📝 Adding Quick Replies</h1>";
echo "<style>body{font-family:Arial;max-width:800px;margin:40px auto;padding:20px;} .success{color:green}</style>";

$quickReplies = [
    // Shipping
    [
        'category' => 'shipping',
        'keywords' => '["shipping", "ship", "delivery", "deliver", "how long", "when will", "arrive", "eta"]',
        'message' => "Thank you for asking about shipping! 📦\n\nWe typically process orders within 1-2 business days. Standard shipping takes 3-7 business days, depending on your location.\n\nFor specific delivery times, please check your order confirmation email or visit your order history. Is there anything else I can help you with?"
    ],
    [
        'category' => 'shipping_cost',
        'keywords' => '["shipping cost", "shipping fee", "delivery fee", "free shipping", "how much shipping"]',
        'message' => "Great question about shipping costs! 🚚\n\nShipping fees depend on your location and order size. Many sellers offer free shipping on orders over a certain amount.\n\nYou can see the exact shipping cost at checkout before completing your purchase. Would you like help with anything else?"
    ],
    
    // Returns & Refunds
    [
        'category' => 'returns',
        'keywords' => '["return", "refund", "money back", "send back", "exchange", "return policy"]',
        'message' => "I understand you have questions about returns! 🔄\n\nMost items can be returned within 30 days of delivery if they're in original condition. To start a return:\n\n1. Go to your Order History\n2. Select the order\n3. Click 'Request Return/Refund'\n\nRefunds are typically processed within 5-7 business days after we receive the item. Can I help with anything specific?"
    ],
    [
        'category' => 'damaged',
        'keywords' => '["damaged", "broken", "defective", "wrong item", "not working", "issue with order"]',
        'message' => "I'm sorry to hear there's an issue with your order! 😟\n\nPlease don't worry - we'll help you resolve this. Here's what to do:\n\n1. Take photos of the damage/issue\n2. Go to your Order History\n3. Select the order and click 'Request Return/Refund'\n4. Upload the photos and describe the issue\n\nWe'll review and respond as quickly as possible. A human representative will assist you with this."
    ],
    
    // Order Status
    [
        'category' => 'order_status',
        'keywords' => '["order status", "where is my order", "track", "tracking", "my order", "order update"]',
        'message' => "I'd be happy to help you check your order! 📋\n\nTo track your order:\n1. Log in to your account\n2. Go to 'My Orders' or 'Order History'\n3. Click on your order to see the latest status and tracking info\n\nIf you have the tracking number, you can also track directly on the courier's website. Need anything else?"
    ],
    
    // Payment
    [
        'category' => 'payment',
        'keywords' => '["payment", "pay", "payment method", "credit card", "debit", "gcash", "paymongo"]',
        'message' => "Thanks for your payment question! 💳\n\nWe accept various payment methods including:\n• Credit/Debit Cards\n• GCash\n• PayMongo\n• Cash on Delivery (where available)\n\nAll payments are processed securely. Is there a specific payment method you'd like to know more about?"
    ],
    [
        'category' => 'payment_failed',
        'keywords' => '["payment failed", "payment declined", "cannot pay", "payment error", "transaction failed"]',
        'message' => "I'm sorry you're having payment issues! 😕\n\nHere are some things to try:\n1. Check that your card details are correct\n2. Ensure you have sufficient funds\n3. Try a different payment method\n4. Clear your browser cache\n\nIf the problem persists, please contact your bank or try our Cash on Delivery option. Would you like to speak with a human representative?"
    ],
    
    // Products
    [
        'category' => 'product_info',
        'keywords' => '["product", "item", "stock", "available", "size", "color", "specification"]',
        'message' => "Thanks for your product inquiry! 🛍️\n\nFor detailed product information including specifications, sizes, and colors, please check the product page. Stock availability is shown there as well.\n\nIf you need specific details not listed on the product page, feel free to ask - I'll do my best to help!"
    ],
    [
        'category' => 'price',
        'keywords' => '["price", "cost", "how much", "discount", "sale", "promo", "coupon"]',
        'message' => "Great question about pricing! 💰\n\nPrices are listed on each product page. Look out for:\n• Sale badges for discounted items\n• Voucher codes at checkout\n• Bundle deals for extra savings\n\nPrices may vary by seller. Is there a specific product you're interested in?"
    ],
    
    // Account
    [
        'category' => 'account',
        'keywords' => '["account", "login", "password", "sign up", "register", "forgot password"]',
        'message' => "I can help with account questions! 👤\n\n• To create an account: Click 'Sign Up' and fill in your details\n• Forgot password: Click 'Forgot Password' on the login page\n• Account issues: Make sure you're using the correct email\n\nFor security reasons, password resets are sent to your registered email. Need more help?"
    ],
    
    // Contact
    [
        'category' => 'contact_seller',
        'keywords' => '["contact", "speak to", "talk to", "human", "real person", "representative", "agent"]',
        'message' => "I understand you'd like to speak with someone directly! 👋\n\nYou're in the right place - just type your question and our seller will respond as soon as possible. Most sellers respond within a few hours during business hours.\n\nIn the meantime, is there anything I can help you with?"
    ],
    
    // Positive responses
    [
        'category' => 'positive',
        'keywords' => '["okay", "ok", "great", "perfect", "nice", "good", "awesome", "cool"]',
        'message' => "Glad I could help! 😊 Is there anything else you'd like to know?"
    ],
    [
        'category' => 'bye',
        'keywords' => '["bye", "goodbye", "see you", "take care", "later"]',
        'message' => "Thank you for chatting with us! 👋 Have a great day! Feel free to message anytime if you need assistance."
    ],
    
    // Negative/Help
    [
        'category' => 'help',
        'keywords' => '["help", "need help", "assist", "support", "problem", "issue", "question"]',
        'message' => "I'm here to help! 🙋\n\nI can assist you with:\n• Order status & tracking\n• Shipping information\n• Returns & refunds\n• Product questions\n• Payment issues\n• Account help\n\nJust tell me what you need, or type your question!"
    ]
];

$inserted = 0;
$skipped = 0;

foreach ($quickReplies as $reply) {
    // Check if similar reply exists
    $stmt = $pdo->prepare("SELECT reply_id FROM tbl_quick_replies WHERE category = ? AND seller_id IS NULL");
    $stmt->execute([$reply['category']]);
    
    if ($stmt->fetch()) {
        $skipped++;
        continue;
    }
    
    // Insert new reply
    $stmt = $pdo->prepare("INSERT INTO tbl_quick_replies (seller_id, category, trigger_keywords, reply_message, is_active) VALUES (NULL, ?, ?, ?, 1)");
    $stmt->execute([$reply['category'], $reply['keywords'], $reply['message']]);
    $inserted++;
}

echo "<p class='success'>✓ Added $inserted new quick replies</p>";
if ($skipped > 0) {
    echo "<p>Skipped $skipped (already exist)</p>";
}

// Show all quick replies
echo "<h2>All Active Quick Replies</h2>";
$stmt = $pdo->query("SELECT * FROM tbl_quick_replies WHERE is_active = 1 ORDER BY category");
$all = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='8' style='width:100%; border-collapse:collapse;'>";
echo "<tr style='background:#f0f0f0'><th>Category</th><th>Trigger Keywords</th><th>Response Preview</th></tr>";
foreach ($all as $r) {
    $keywords = implode(', ', json_decode($r['trigger_keywords'], true) ?: []);
    echo "<tr>
        <td><strong>{$r['category']}</strong></td>
        <td><code>$keywords</code></td>
        <td>" . nl2br(htmlspecialchars(substr($r['reply_message'], 0, 80))) . "...</td>
    </tr>";
}
echo "</table>";

echo "<h2>✅ Done!</h2>";
echo "<p>Now when customers ask about shipping, returns, orders, etc., they'll get helpful automatic responses!</p>";
echo "<p><a href='messages.php'>Test in Messages</a></p>";
?>
