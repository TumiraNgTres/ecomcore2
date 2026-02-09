<?php require_once('header.php'); ?>

<?php
// Include required classes
require_once('inc/MessageManager.php');
require_once('inc/AIChatbotManager.php');

$messageManager = new MessageManager($pdo);
$aiChatbot = new AIChatbotManager($pdo);

// Get filter parameters
$filterSeller = isset($_GET['seller_id']) ? (int)$_GET['seller_id'] : null;
$filterCustomer = isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : null;
$selectedConversationId = isset($_GET['conversation_id']) ? (int)$_GET['conversation_id'] : null;

// Get all conversations (admin can see all)
$sql = "SELECT c.*, 
           cu.cust_name as customer_name,
           cu.cust_email as customer_email,
           s.seller_name,
           s.seller_email,
           sh.shop_name,
           (SELECT COUNT(*) FROM tbl_messages m 
            WHERE m.conversation_id = c.conversation_id 
            AND m.is_read = 0) as unread_count,
           (SELECT message_content FROM tbl_messages m2
            WHERE m2.conversation_id = c.conversation_id
            ORDER BY m2.created_at DESC LIMIT 1) as last_message
    FROM tbl_conversations c
    LEFT JOIN tbl_customer cu ON c.customer_id = cu.cust_id
    LEFT JOIN tbl_seller s ON c.seller_id = s.seller_id
    LEFT JOIN tbl_shop sh ON c.seller_id = sh.seller_id
    WHERE 1=1";

if ($filterSeller) {
    $sql .= " AND c.seller_id = " . $filterSeller;
}
if ($filterCustomer) {
    $sql .= " AND c.customer_id = " . $filterCustomer;
}

$sql .= " ORDER BY c.last_message_at DESC LIMIT 50";

$stmt = $pdo->query($sql);
$conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get selected conversation details and messages
$selectedConversation = null;
$messages = [];
if ($selectedConversationId) {
    $selectedConversation = $messageManager->getConversationDetails($selectedConversationId);
    if ($selectedConversation) {
        // Admin can view all messages without access check
        $stmt = $pdo->prepare("
            SELECT m.*,
                   CASE 
                       WHEN m.sender_type = 'customer' THEN cu.cust_name
                       WHEN m.sender_type = 'seller' THEN COALESCE(sh.shop_name, s.seller_name)
                       WHEN m.sender_type = 'ai_bot' THEN 'AI Assistant'
                       ELSE 'Admin'
                   END as sender_name
            FROM tbl_messages m
            LEFT JOIN tbl_customer cu ON m.sender_type = 'customer' AND m.sender_id = cu.cust_id
            LEFT JOIN tbl_seller s ON m.sender_type = 'seller' AND m.sender_id = s.seller_id
            LEFT JOIN tbl_shop sh ON m.sender_type = 'seller' AND m.sender_id = sh.seller_id
            WHERE m.conversation_id = ?
            ORDER BY m.created_at ASC
        ");
        $stmt->execute([$selectedConversationId]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Get sellers for filter
$stmtSellers = $pdo->query("SELECT seller_id, seller_name FROM tbl_seller ORDER BY seller_name");
$sellers = $stmtSellers->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
.messages-container {
    display: flex;
    height: calc(100vh - 250px);
    min-height: 600px;
    border: 1px solid #ddd;
    border-radius: 4px;
    overflow: hidden;
    background: #fff;
}

.conversations-sidebar {
    width: 400px;
    border-right: 1px solid #ddd;
    display: flex;
    flex-direction: column;
}

.conversations-header {
    padding: 15px;
    background: #3c8dbc;
    color: white;
    border-bottom: 1px solid #357ca5;
}

.filter-section {
    padding: 15px;
    background: #f4f4f4;
    border-bottom: 1px solid #ddd;
}

.conversations-list {
    flex: 1;
    overflow-y: auto;
}

.conversation-item {
    padding: 12px 15px;
    border-bottom: 1px solid #f0f0f0;
    cursor: pointer;
    transition: background 0.2s;
}

.conversation-item:hover {
    background: #f8f9fa;
}

.conversation-item.active {
    background: #d9edf7;
    border-left: 3px solid #3c8dbc;
}

.conversation-item.unread {
    background: #fcf8e3;
}

.conversation-info {
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 3px;
}

.conversation-preview {
    color: #666;
    font-size: 12px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.conversation-meta {
    color: #999;
    font-size: 11px;
    margin-top: 3px;
}

.unread-badge {
    background: #dd4b39;
    color: white;
    border-radius: 10px;
    padding: 1px 6px;
    font-size: 10px;
    font-weight: bold;
    float: right;
}

.chat-area {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.chat-header {
    padding: 15px;
    background: #f4f4f4;
    border-bottom: 1px solid #ddd;
}

.chat-messages {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    background: #f9f9f9;
}

.message {
    margin-bottom: 12px;
    display: flex;
    align-items: flex-start;
}

.message.customer {
    justify-content: flex-end;
}

.message-bubble {
    max-width: 70%;
    padding: 10px 14px;
    border-radius: 12px;
    position: relative;
}

.message.customer .message-bubble {
    background: #3c8dbc;
    color: white;
}

.message.seller .message-bubble {
    background: #00a65a;
    color: white;
}

.message.ai_bot .message-bubble {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.message-sender {
    font-size: 10px;
    font-weight: 600;
    margin-bottom: 3px;
    opacity: 0.9;
}

.message-time {
    font-size: 9px;
    margin-top: 3px;
    opacity: 0.7;
}

.ai-badge {
    display: inline-block;
    background: rgba(255,255,255,0.3);
    padding: 1px 6px;
    border-radius: 8px;
    font-size: 9px;
    margin-left: 4px;
}

.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: #999;
}

.empty-state i {
    font-size: 48px;
    margin-bottom: 15px;
    opacity: 0.3;
}

.stats-box {
    background: #fff;
    padding: 10px;
    border-radius: 3px;
    margin-bottom: 10px;
}

.stats-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
    font-size: 12px;
}
</style>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-comments"></i> Message Monitoring</h3>
                </div>
                <div class="box-body" style="padding: 0;">
                    <div class="messages-container">
                        <!-- Conversations Sidebar -->
                        <div class="conversations-sidebar">
                            <div class="conversations-header">
                                <h4 style="margin: 0; font-size: 16px;">All Conversations</h4>
                            </div>
                            
                            <!-- Filters -->
                            <div class="filter-section">
                                <form method="GET" action="messages.php">
                                    <div class="form-group" style="margin-bottom: 10px;">
                                        <label style="font-size: 12px; margin-bottom: 3px;">Filter by Seller:</label>
                                        <select name="seller_id" class="form-control input-sm" onchange="this.form.submit()">
                                            <option value="">All Sellers</option>
                                            <?php foreach ($sellers as $seller): ?>
                                                <option value="<?php echo $seller['seller_id']; ?>" <?php echo $filterSeller == $seller['seller_id'] ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($seller['seller_name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </form>
                                
                                <div class="stats-box">
                                    <div class="stats-item">
                                        <span>Total Conversations:</span>
                                        <strong><?php echo count($conversations); ?></strong>
                                    </div>
                                    <div class="stats-item">
                                        <span>With AI:</span>
                                        <strong><?php echo count(array_filter($conversations, function($c) { return $c['ai_enabled']; })); ?></strong>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="conversations-list">
                                <?php if (empty($conversations)): ?>
                                    <div style="padding: 30px 15px; text-align: center; color: #999;">
                                        <i class="fa fa-inbox" style="font-size: 36px; opacity: 0.3; margin-bottom: 8px; display: block;"></i>
                                        <p style="margin: 0; font-size: 12px;">No conversations</p>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($conversations as $conv): ?>
                                        <div class="conversation-item <?php echo $conv['conversation_id'] == $selectedConversationId ? 'active' : ''; ?> <?php echo $conv['unread_count'] > 0 ? 'unread' : ''; ?>"
                                             onclick="window.location.href='messages.php?conversation_id=<?php echo $conv['conversation_id']; ?>'">
                                            <div class="conversation-info">
                                                <?php echo htmlspecialchars($conv['customer_name']); ?> → <?php echo htmlspecialchars($conv['shop_name'] ?: ($conv['seller_name'] ?: 'Support')); ?>
                                                <?php if ($conv['unread_count'] > 0): ?>
                                                    <span class="unread-badge"><?php echo $conv['unread_count']; ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="conversation-preview">
                                                <?php if ($conv['ai_enabled']): ?><i class="fa fa-robot" style="color: #667eea;"></i> <?php endif; ?>
                                                <?php echo htmlspecialchars(substr($conv['last_message'] ?: 'No messages', 0, 45)); ?>
                                            </div>
                                            <div class="conversation-meta">
                                                <?php echo date('M d, g:i A', strtotime($conv['last_message_at'])); ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Chat Area -->
                        <div class="chat-area">
                            <?php if ($selectedConversation): ?>
                                <!-- Chat Header -->
                                <div class="chat-header">
                                    <h4 style="margin: 0 0 5px 0; font-size: 15px;">
                                        <strong>Customer:</strong> <?php echo htmlspecialchars($selectedConversation['customer_name']); ?>
                                        <span style="margin: 0 10px;">→</span>
                                        <strong>Shop:</strong> <?php echo htmlspecialchars($selectedConversation['shop_name'] ?: ($selectedConversation['seller_name'] ?: 'Platform Support')); ?>
                                    </h4>
                                    <div style="font-size: 12px; color: #666;">
                                        <?php if ($selectedConversation['ai_enabled']): ?>
                                            <span class="label label-info"><i class="fa fa-robot"></i> AI Enabled</span>
                                        <?php else: ?>
                                            <span class="label label-default">AI Disabled</span>
                                        <?php endif; ?>
                                        <span class="label label-default">ID: #<?php echo $selectedConversationId; ?></span>
                                    </div>
                                </div>
                                
                                <!-- Messages -->
                                <div class="chat-messages" id="chatMessages">
                                    <?php foreach ($messages as $msg): ?>
                                        <div class="message <?php echo strtolower($msg['sender_type']); ?>">
                                            <div class="message-bubble">
                                                <div class="message-sender">
                                                    <?php echo htmlspecialchars($msg['sender_name']); ?>
                                                    <?php if ($msg['is_ai_generated']): ?>
                                                        <span class="ai-badge"><i class="fa fa-robot"></i> AI</span>
                                                    <?php endif; ?>
                                                </div>
                                                <div style="font-size: 13px;"><?php echo nl2br(htmlspecialchars($msg['message_content'])); ?></div>
                                                <div class="message-time">
                                                    <?php echo date('M d, Y g:i A', strtotime($msg['created_at'])); ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <!-- Empty State -->
                                <div class="empty-state">
                                    <i class="fa fa-comments"></i>
                                    <h4>Select a conversation</h4>
                                    <p>Choose a conversation to view messages</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Auto-scroll to bottom of messages
function scrollToBottom() {
    const chatMessages = document.getElementById('chatMessages');
    if (chatMessages) {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
}

scrollToBottom();
</script>

<?php require_once('footer.php'); ?>
